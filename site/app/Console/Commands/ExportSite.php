<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Symfony\Component\Process\Process;

class ExportSite extends Command
{
    protected $signature = 'site:export {--skip-build : Skip the npm run build step}';

    protected $description = 'Rebuild assets and export every public route to static files in site/dist';

    private const ROUTES = [
        '/',
        '/courses',
        '/courses/class-a',
        '/courses/class-b',
        '/courses/class-c',
        '/courses/class-d',
        '/fees',
        '/endorsement',
        '/fleet',
        '/enrol',
        '/faq',
        '/contact',
        '/sitemap.xml',
    ];

    private const STATIC_FILES = [
        'favicon.ico',
        'favicon-16x16.png',
        'favicon-32x32.png',
        'favicon-48x48.png',
        'apple-touch-icon.png',
    ];

    public function handle(): int
    {
        $exportUrl = rtrim((string) config('export.url', env('EXPORT_URL')), '/');
        if ($exportUrl === '') {
            $this->error('EXPORT_URL is not set. Add it to site/.env (e.g. EXPORT_URL=https://shujaa-driving-school.karurikenga.workers.dev).');

            return self::FAILURE;
        }

        $this->info("Export URL: {$exportUrl}");

        if (! $this->option('skip-build')) {
            $this->info('Running npm run build...');
            $process = Process::fromShellCommandline('npm run build', base_path());
            $process->setTimeout(300)->run();
            $this->line($process->getOutput());
            $this->line($process->getErrorOutput());
            if (! $process->isSuccessful()) {
                $this->error('npm run build failed.');

                return self::FAILURE;
            }
        }

        // Make sure @vite uses the built manifest, never the dev server.
        $hot = public_path('hot');
        if (File::exists($hot)) {
            File::delete($hot);
        }

        $dist = base_path('dist');
        File::deleteDirectory($dist);
        File::ensureDirectoryExists($dist);

        // Render every route against the export URL so canonical, OG, JSON-LD,
        // asset() and route() links all use EXPORT_URL — never localhost.
        config(['app.url' => $exportUrl]);

        $kernel = app(Kernel::class);

        foreach (self::ROUTES as $route) {
            $request = Request::create($exportUrl.$route, 'GET');
            $response = $kernel->handle($request);
            $kernel->terminate($request, $response);

            if ($response->getStatusCode() !== 200) {
                $this->warn("  {$route} returned HTTP {$response->getStatusCode()}");
            }

            $relative = trim($route, '/');
            $target = $relative === ''
                ? $dist.DIRECTORY_SEPARATOR.'index.html'
                : $dist.DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, $relative).DIRECTORY_SEPARATOR.'index.html';

            if (str_ends_with($route, '.xml')) {
                $target = $dist.DIRECTORY_SEPARATOR.'sitemap.xml';
            }

            File::ensureDirectoryExists(dirname($target));
            $content = $response->getContent();
            if (! str_ends_with($route, '.xml')) {
                $content = $this->makeAssetUrlsRelative($content, $exportUrl);
            }
            File::put($target, $content);
            $this->line("  wrote {$route} -> ".str_replace(base_path().DIRECTORY_SEPARATOR, '', $target));
        }

        // Branded 404 for not_found_handling = "404-page".
        $request = Request::create($exportUrl.'/this-page-does-not-exist', 'GET');
        $response = $kernel->handle($request);
        $kernel->terminate($request, $response);
        File::put($dist.DIRECTORY_SEPARATOR.'404.html', $this->makeAssetUrlsRelative($response->getContent(), $exportUrl));
        $this->line('  wrote 404.html');

        $this->copyDirectory(public_path('build'), $dist.DIRECTORY_SEPARATOR.'build');
        $this->copyDirectory(public_path('images'), $dist.DIRECTORY_SEPARATOR.'images');
        foreach (self::STATIC_FILES as $file) {
            $src = public_path($file);
            if (File::exists($src)) {
                File::copy($src, $dist.DIRECTORY_SEPARATOR.$file);
            }
        }
        $this->info('Copied build/, images/ and favicons.');

        if (config('export.noindex')) {
            File::put($dist.DIRECTORY_SEPARATOR.'_headers', "/*\n  X-Robots-Tag: noindex, nofollow\n");
            File::put($dist.DIRECTORY_SEPARATOR.'robots.txt', "User-agent: *\nDisallow: /\n");
            $this->info('Draft protection enabled: _headers + robots.txt disallow-all + meta noindex.');
        } else {
            File::delete($dist.DIRECTORY_SEPARATOR.'_headers');
            File::put($dist.DIRECTORY_SEPARATOR.'robots.txt', "User-agent: *\nAllow: /\nSitemap: {$exportUrl}/sitemap.xml\n");
            $this->info('Draft protection disabled: robots.txt allows crawling.');
        }

        $this->info("Export complete: {$dist}");
        $this->warnIfFilesUntracked($dist);

        return self::SUCCESS;
    }

    /**
     * Compare files on disk under site/dist with `git ls-files` and warn about
     * anything git does not track (e.g. silently ignored by a .gitignore rule).
     */
    private function warnIfFilesUntracked(string $dist): void
    {
        $repoRoot = dirname(base_path());

        $diskFiles = [];
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($dist, \FilesystemIterator::SKIP_DOTS)
        );
        foreach ($iterator as $item) {
            if ($item->isFile()) {
                $diskFiles[] = 'site/dist/'.str_replace('\\', '/', substr($item->getPathname(), strlen($dist) + 1));
            }
        }
        sort($diskFiles);

        $process = Process::fromShellCommandline('git ls-files site/dist', $repoRoot);
        $process->setTimeout(60)->run();
        if (! $process->isSuccessful()) {
            $this->warn('Could not run git ls-files; skipping untracked-file check.');

            return;
        }

        $tracked = array_values(array_filter(array_map('trim', explode("\n", $process->getOutput()))));
        $untracked = array_values(array_diff($diskFiles, $tracked));

        if ($untracked === []) {
            $this->info('All exported files are tracked by git.');

            return;
        }

        $this->warn(count($untracked).' exported file(s) are NOT tracked by git (ignored or not yet added):');
        foreach (array_slice($untracked, 0, 20) as $file) {
            $this->line("  - {$file}");
        }
        if (count($untracked) > 20) {
            $this->line('  ... and '.(count($untracked) - 20).' more');
        }
        $this->line('Run: git add site/dist');
    }

    /**
     * Rewrite same-site asset/link URLs to root-relative so the export works on any
     * host. Canonical, Open Graph, JSON-LD and sitemap stay absolute on EXPORT_URL.
     */
    private function makeAssetUrlsRelative(string $html, string $exportUrl): string
    {
        // Protect the canonical link — it must stay absolute.
        $html = preg_replace(
            '/<link rel="canonical" href="'.preg_quote($exportUrl, '/').'/',
            '<link rel="canonical" href="§CANON§',
            $html
        );

        $html = str_replace('href="'.$exportUrl.'"', 'href="/"', $html);
        $html = str_replace('href="'.$exportUrl.'/', 'href="/', $html);
        $html = str_replace('src="'.$exportUrl.'/', 'src="/', $html);
        $html = str_replace('srcset="'.$exportUrl.'/', 'srcset="/', $html);
        $html = str_replace('imagesrcset="'.$exportUrl.'/', 'imagesrcset="/', $html);
        $html = str_replace(', '.$exportUrl.'/', ', /', $html);

        return str_replace('§CANON§', $exportUrl, $html);
    }

    private function copyDirectory(string $source, string $target): void
    {
        if (! is_dir($source)) {
            return;
        }

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($source, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::SELF_FIRST
        );

        foreach ($iterator as $item) {
            $destination = $target.DIRECTORY_SEPARATOR.substr($item->getPathname(), strlen($source) + 1);
            if ($item->isDir()) {
                File::ensureDirectoryExists($destination);
            } else {
                File::ensureDirectoryExists(dirname($destination));
                File::copy($item->getPathname(), $destination);
            }
        }
    }
}
