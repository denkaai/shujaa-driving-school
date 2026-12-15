import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import sharp from 'sharp';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

const SITE_DIR = path.resolve(__dirname, '..');
const ASSETS_DIR = path.resolve(SITE_DIR, '..', 'assets');
const PUBLIC_IMAGES_DIR = path.join(SITE_DIR, 'public', 'images');
const PUBLIC_DIR = path.join(SITE_DIR, 'public');

const IMAGE_EXTS = new Set(['.png', '.jpg', '.jpeg', '.webp']);

function normalizeName(filename) {
    return filename
        .toLowerCase()
        .replace(/\.(png|jpe?g|webp)$/i, '')
        .replace(/[\s_-]+/g, '-')
        .replace(/^-|-$/g, '');
}

function ensureDir(dir) {
    fs.mkdirSync(dir, { recursive: true });
}

/**
 * Build a valid multi-resolution .ico buffer from PNG buffers.
 */
function buildIco(pngBuffers) {
    const count = pngBuffers.length;
    const header = Buffer.alloc(6);
    header.writeUInt16LE(0, 0); // reserved
    header.writeUInt16LE(1, 2); // type: icon
    header.writeUInt16LE(count, 4);

    const dirEntries = [];
    let offset = 6 + count * 16;

    for (const { size, buffer } of pngBuffers) {
        const entry = Buffer.alloc(16);
        entry.writeUInt8(size >= 256 ? 0 : size, 0);
        entry.writeUInt8(size >= 256 ? 0 : size, 1);
        entry.writeUInt8(0, 2); // color palette
        entry.writeUInt8(0, 3); // reserved
        entry.writeUInt16LE(1, 4); // color planes
        entry.writeUInt16LE(32, 6); // bits per pixel
        entry.writeUInt32LE(buffer.length, 8);
        entry.writeUInt32LE(offset, 12);
        dirEntries.push(entry);
        offset += buffer.length;
    }

    return Buffer.concat([header, ...dirEntries, ...pngBuffers.map((p) => p.buffer)]);
}

async function writeWebpWidths(input, outDir, slug, widths, quality = 80) {
    ensureDir(outDir);
    const outputs = [];
    for (const width of widths) {
        const outPath = path.join(outDir, `${slug}-${width}.webp`);
        const info = await input
            .clone()
            .resize({ width, withoutEnlargement: true })
            .webp({ quality })
            .toFile(outPath);
        outputs.push({
            file: path.relative(SITE_DIR, outPath).replace(/\\/g, '/'),
            width: info.width,
            height: info.height,
        });
    }
    return outputs;
}

const EXPECTED_SINGLE = [
    // Brand
    { sourceKey: 'shujaa-logo', group: 'brand', slug: 'logo', isLogo: true },
    { sourceKey: 'shujaa-favicon', group: 'brand', slug: 'favicon', isFavicon: true },
    { sourceKey: 'ntsa-certified', group: 'brand', slug: 'ntsa-certified', optional: true },

    // Training & support visuals
    { sourceKey: 'theory-board', group: 'training', slug: 'theory-board', optional: true },
    { sourceKey: 'driving-simulator', group: 'training', slug: 'driving-simulator', optional: true },
    { sourceKey: 'defensive-driving', group: 'training', slug: 'defensive-driving', optional: true },

    // Hero (1920, 960, 1600, 800)
    { sourceKey: 'toyota-axio-hero', group: 'hero', slug: 'toyota-axio-hero', isHero: true },
    { sourceKey: 'toyota-hiace-hero', group: 'hero', slug: 'toyota-hiace-hero', isHero: true },
    { sourceKey: 'toyota-noah-hero', group: 'hero', slug: 'toyota-noah-hero', isHero: true },
    { sourceKey: 'mazda-demio-hero', group: 'hero', slug: 'toyota-vitz-hero', isHero: true },
    { sourceKey: 'isuzu-fsr-truck', group: 'hero', slug: 'isuzu-fsr', isHero: true },
    { sourceKey: 'motorbike-clean-hero', group: 'hero', slug: 'motorbike-clean-hero', isHero: true },
    { sourceKey: 'hero-courses', group: 'hero', slug: 'hero-courses', isHero: true, optional: true },
    { sourceKey: 'hero-fees', group: 'hero', slug: 'hero-fees', isHero: true, optional: true },
    { sourceKey: 'hero-endorsement', group: 'hero', slug: 'hero-endorsement', isHero: true, optional: true },
    { sourceKey: 'hero-fleet', group: 'hero', slug: 'hero-fleet', isHero: true, optional: true },
    { sourceKey: 'hero-enrol', group: 'hero', slug: 'hero-enrol', isHero: true, optional: true },
    { sourceKey: 'hero-faq', group: 'hero', slug: 'hero-faq', isHero: true, optional: true },
    { sourceKey: 'hero-contact', group: 'hero', slug: 'hero-contact', isHero: true, optional: true },

    // Fleet - Cars
    { sourceKey: 'toyota-axio', group: 'cars', slug: 'toyota-axio' },
    { sourceKey: 'toyota-corolla', group: 'cars', slug: 'toyota-corolla' },
    { sourceKey: 'toyota-feilder', group: 'cars', slug: 'toyota-fielder' },
    { sourceKey: 'mazda-demio', group: 'cars', slug: 'toyota-vitz' },

    // Fleet - Minivans
    { sourceKey: 'toyota-hiace', group: 'minivans', slug: 'toyota-hiace' },
    { sourceKey: 'toyota-noah', group: 'minivans', slug: 'toyota-noah' },

    // Fleet - Mini lorries
    { sourceKey: 'isuzu-npr-box-truck', group: 'mini-lorries', slug: 'isuzu-nkr' },

    // Fleet - Trucks
    { sourceKey: 'isuzu-fsr-truck', group: 'trucks', slug: 'isuzu-fsr' },
    { sourceKey: 'isuzu-fvr-8-tonne-truck', group: 'trucks', slug: 'isuzu-fvr-tipper' },
    { sourceKey: 'mitsubishi-fuso-fighter', group: 'trucks', slug: 'mitsubishi-fuso-fighter' },

    // Fleet - Motorbikes
    { sourceKey: 'tvs-hlx-150', group: 'motorbikes', slug: 'tvs-hlx-150' },
    { sourceKey: 'bajaj-boxer-150', group: 'motorbikes', slug: 'motorbikes-group' },

    // Fleet - Tuk-tuks
    { sourceKey: 'shujaa-driving-school-tuk-tuk', group: 'tuk-tuks', slug: 'tuk-tuk' },
    { sourceKey: 'electric-tuk-tuk-at-driving-school', group: 'tuk-tuks', slug: 'tuk-tuk-electric' },
];

const COLLAGES = [
    { sourceKey: 'gallery-2', suffix: '' },
    { sourceKey: 'gallery-1', suffix: '-b' },
];

const QUADRANT_SLUGS = [
    { name: 'top-left', slug: 'isuzu-nkr-caution', row: 0, col: 0 },
    { name: 'top-right', slug: 'mitsubishi-canter', row: 0, col: 1 },
    { name: 'bottom-left', slug: 'toyota-dyna', row: 1, col: 0 },
    { name: 'bottom-right', slug: 'hino-300', row: 1, col: 1 },
];

async function main() {
    if (!fs.existsSync(ASSETS_DIR)) {
        console.error(`Assets directory not found: ${ASSETS_DIR}`);
        process.exit(1);
    }

    const entries = fs.readdirSync(ASSETS_DIR, { withFileTypes: true });
    const fileIndex = new Map();
    const posterFiles = [];

    for (const entry of entries) {
        if (!entry.isFile()) continue;
        const ext = path.extname(entry.name).toLowerCase();
        if (!IMAGE_EXTS.has(ext)) continue;

        if (/^whatsapp\s+image/i.test(entry.name)) {
            posterFiles.push(entry.name);
            continue;
        }

        const key = normalizeName(entry.name);
        fileIndex.set(key, entry.name);
    }

    console.log('=== SHUJAA IMAGE PIPELINE REPORT ===');
    console.log(`Assets directory: ${ASSETS_DIR}`);
    console.log(`Source image files found: ${fileIndex.size + posterFiles.length}\n`);

    const missing = [];
    const heroDimensions = [];

    // Copy WhatsApp reference posters if present
    if (posterFiles.length > 0) {
        const postersDir = path.join(PUBLIC_IMAGES_DIR, 'brand', 'posters');
        ensureDir(postersDir);
        for (const poster of posterFiles) {
            fs.copyFileSync(path.join(ASSETS_DIR, poster), path.join(postersDir, poster));
            console.log(`[POSTER] ${poster} -> public/images/brand/posters/${poster}`);
        }
    } else {
        console.log('[POSTERS] No "WhatsApp Image ..." poster files found in assets/ (skipped).');
    }

    // Process single images
    for (const item of EXPECTED_SINGLE) {
        const filename = fileIndex.get(item.sourceKey);
        if (!filename) {
            missing.push({ key: item.sourceKey, slug: `${item.group}/${item.slug}`, optional: Boolean(item.optional) });
            console.log(`[MISSING${item.optional ? ' (optional)' : ''}] Expected "${item.sourceKey}" -> ${item.group}/${item.slug}`);
            continue;
        }

        const srcPath = path.join(ASSETS_DIR, filename);
        const img = sharp(srcPath);
        const meta = await img.metadata();
        const outDir = path.join(PUBLIC_IMAGES_DIR, item.group);

        let outputs = [];
        if (item.isHero) {
            outputs = [
                ...(await writeWebpWidths(img, outDir, item.slug, [1920, 960], 78)),
                ...(await writeWebpWidths(img, outDir, item.slug, [1600, 800], 80)),
            ];
            heroDimensions.push({
                slug: item.slug,
                source: filename,
                width: meta.width,
                height: meta.height,
            });
        } else {
            outputs = await writeWebpWidths(img, outDir, item.slug, [1600, 800], 80);
        }

        if (item.isLogo) {
            // Check corner pixel & alpha channel to see if logo has solid white background
            const { data, info } = await img.clone().ensureAlpha().raw().toBuffer({ resolveWithObject: true });
            const topLeftAlpha = data[3];
            const isTransparentBg = meta.hasAlpha && topLeftAlpha < 250;
            console.log(`[LOGO CHECK] ${filename}: hasAlpha=${meta.hasAlpha}, topLeftRGBA=(${data[0]},${data[1]},${data[2]},${data[3]}), transparentBg=${isTransparentBg}`);

            // Always create a trimmed logo version in brand/
            const trimmedPath = path.join(outDir, 'logo-trimmed.png');
            const trimmedWebpPath = path.join(outDir, 'logo-trimmed.webp');
            await img.clone().trim({ threshold: 15 }).png().toFile(trimmedPath);
            const trimmedInfo = await img.clone().trim({ threshold: 15 }).webp({ quality: 90 }).toFile(trimmedWebpPath);
            outputs.push({
                file: path.relative(SITE_DIR, trimmedWebpPath).replace(/\\/g, '/'),
                width: trimmedInfo.width,
                height: trimmedInfo.height,
            });
        }

        if (item.isFavicon) {
            const icoSizes = [16, 32, 48];
            const pngBuffers = [];
            for (const size of icoSizes) {
                const buf = await img.clone().resize(size, size, { fit: 'contain', background: { r: 255, g: 255, b: 255, alpha: 0 } }).png().toBuffer();
                pngBuffers.push({ size, buffer: buf });
                const pngOut = path.join(PUBLIC_DIR, `favicon-${size}x${size}.png`);
                fs.writeFileSync(pngOut, buf);
                outputs.push({ file: `public/favicon-${size}x${size}.png`, width: size, height: size });
            }
            const applePath = path.join(PUBLIC_DIR, 'apple-touch-icon.png');
            await img.clone().resize(180, 180, { fit: 'contain', background: { r: 255, g: 255, b: 255, alpha: 0 } }).png().toFile(applePath);
            outputs.push({ file: 'public/apple-touch-icon.png', width: 180, height: 180 });

            const icoPath = path.join(PUBLIC_DIR, 'favicon.ico');
            fs.writeFileSync(icoPath, buildIco(pngBuffers));
            outputs.push({ file: 'public/favicon.ico', width: 48, height: 48 });
        }

        console.log(`[OK] ${filename} (${meta.width}x${meta.height})`);
        for (const out of outputs) {
            console.log(`     -> ${out.file} (${out.width}x${out.height})`);
        }
    }

    // Process 2x2 collages
    for (const collage of COLLAGES) {
        const filename = fileIndex.get(collage.sourceKey);
        if (!filename) {
            missing.push({ key: collage.sourceKey, slug: `mini-lorries/*${collage.suffix}`, optional: false });
            console.log(`[MISSING] Expected collage "${collage.sourceKey}"`);
            continue;
        }

        const srcPath = path.join(ASSETS_DIR, filename);
        const img = sharp(srcPath);
        const meta = await img.metadata();
        const halfW = Math.floor(meta.width / 2);
        const halfH = Math.floor(meta.height / 2);
        const inset = 10; // inset to avoid center white divider lines

        console.log(`[COLLAGE] ${filename} (${meta.width}x${meta.height})`);
        const outDir = path.join(PUBLIC_IMAGES_DIR, 'mini-lorries');

        for (const q of QUADRANT_SLUGS) {
            const left = q.col === 0 ? 0 : halfW + inset;
            const top = q.row === 0 ? 0 : halfH + inset;
            const width = q.col === 0 ? halfW - inset : meta.width - (halfW + inset);
            const height = q.row === 0 ? halfH - inset : meta.height - (halfH + inset);

            const cropped = img.clone().extract({ left, top, width, height });
            const slug = `${q.slug}${collage.suffix}`;
            const outputs = await writeWebpWidths(cropped, outDir, slug, [1600, 800], 80);
            for (const out of outputs) {
                console.log(`     -> ${out.file} (${out.width}x${out.height})`);
            }
        }
    }

    console.log('\n=== HERO SOURCE DIMENSIONS ===');
    for (const h of heroDimensions) {
        console.log(`${h.slug}: ${h.width}x${h.height} (source: ${h.source})`);
    }

    console.log('\n=== MISSING SUMMARY ===');
    if (missing.length === 0) {
        console.log('None.');
    } else {
        for (const m of missing) {
            console.log(`- ${m.key} (${m.slug})${m.optional ? ' [optional/disabled]' : ''}`);
        }
    }
}

main().catch((err) => {
    console.error(err);
    process.exit(1);
});
