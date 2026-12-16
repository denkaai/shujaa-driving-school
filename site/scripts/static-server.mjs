// Plain static file server for site/dist (no PHP). Used to verify the export.
// Usage: node scripts/static-server.mjs [port] [dir]
import { createServer } from 'node:http';
import { readFile } from 'node:fs/promises';
import { existsSync, statSync } from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const ROOT = path.resolve(process.argv[3] || path.join(__dirname, '..', 'dist'));
const PORT = Number(process.argv[2] || 8900);

const TYPES = {
    '.html': 'text/html; charset=utf-8',
    '.css': 'text/css; charset=utf-8',
    '.js': 'text/javascript; charset=utf-8',
    '.json': 'application/json',
    '.webp': 'image/webp',
    '.png': 'image/png',
    '.jpg': 'image/jpeg',
    '.jpeg': 'image/jpeg',
    '.ico': 'image/x-icon',
    '.svg': 'image/svg+xml',
    '.xml': 'application/xml',
    '.txt': 'text/plain; charset=utf-8',
    '.woff': 'font/woff',
    '.woff2': 'font/woff2',
};

function resolveFile(urlPath) {
    const clean = decodeURIComponent(urlPath.split('?')[0]);
    let file = path.join(ROOT, clean);
    if (!file.startsWith(ROOT)) return null;

    const candidates = [file];
    if (clean.endsWith('/')) candidates.push(path.join(file, 'index.html'));
    else {
        candidates.push(file);
        candidates.push(file + '.html');
        candidates.push(path.join(file, 'index.html'));
    }

    for (const c of candidates) {
        if (existsSync(c) && statSync(c).isFile()) return c;
    }
    return path.join(ROOT, '404.html');
}

createServer(async (req, res) => {
    const file = resolveFile(req.url || '/');
    try {
        const body = await readFile(file);
        const ext = path.extname(file).toLowerCase();
        res.writeHead(file.endsWith('404.html') ? 404 : 200, {
            'Content-Type': TYPES[ext] || 'application/octet-stream',
        });
        res.end(body);
    } catch {
        res.writeHead(500);
        res.end('error');
    }
}).listen(PORT, () => console.log(`Serving ${ROOT} at http://127.0.0.1:${PORT}`));
