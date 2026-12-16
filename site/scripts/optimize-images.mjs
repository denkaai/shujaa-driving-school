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

const WIDTHS = [960, 1920];
const QUALITY = 84;
const EFFORT = 6;

// Exact source filename in assets/ -> clean public/images output slug(s).
// Anything not listed here must never reach site/public/images.
const SOURCE_MAP = [
    { source: 'shujaa-logo.png', outputs: [{ group: 'brand', slug: 'logo', kind: 'logo' }] },
    { source: 'shujaa-favicon.png', outputs: [{ group: 'brand', slug: 'favicon', kind: 'favicon' }] },
    { source: 'ntsa-certified.jpg', outputs: [{ group: 'brand', slug: 'ntsa-certified' }], optional: true },

    { source: 'theory-board.jpg', outputs: [{ group: 'training', slug: 'theory-board' }] },
    { source: 'driving-simulator.jpg', outputs: [{ group: 'training', slug: 'driving-simulator' }] },

    { source: 'Motorbike-clean-hero.png', outputs: [{ group: 'hero', slug: 'motorbike-clean-hero' }] },
    { source: 'toyota-axio-hero.png', outputs: [{ group: 'hero', slug: 'toyota-axio-hero' }] },
    { source: 'Isuzu FSR Truck.png', outputs: [
        { group: 'hero', slug: 'isuzu-fsr' },
        { group: 'trucks', slug: 'isuzu-fsr' },
    ] },
    { source: 'Toyota-hiace -hero.png', outputs: [{ group: 'hero', slug: 'toyota-hiace-hero' }] },
    { source: 'Mazda-demio - hero.png', outputs: [{ group: 'hero', slug: 'mazda-demio-hero' }] },

    { source: 'toyota-axio.png', outputs: [{ group: 'cars', slug: 'toyota-axio' }] },
    { source: 'Toyota-corolla.png', outputs: [{ group: 'cars', slug: 'toyota-corolla' }] },
    { source: 'toyota-feilder.png', outputs: [{ group: 'cars', slug: 'toyota-fielder' }] },
    { source: 'Mazda-demio.png', outputs: [{ group: 'cars', slug: 'mazda-demio' }] },
    { source: 'Toyota-hiace.png', outputs: [{ group: 'minivans', slug: 'toyota-hiace' }] },
    { source: 'Toyota-noah.png', outputs: [{ group: 'minivans', slug: 'toyota-noah' }] },

    // Human-approved page banner photos (assets/hero-courses-3/4/5, hero-enrol-1/2/3).
    { source: 'hero-courses-3.png', outputs: [{ group: 'banners', slug: 'hero-courses-3' }] },
    { source: 'hero-courses-4.png', outputs: [{ group: 'banners', slug: 'hero-courses-4' }] },
    { source: 'hero-courses-5.png', outputs: [{ group: 'banners', slug: 'hero-courses-5' }] },
    { source: 'hero-enrol-1.png', outputs: [{ group: 'banners', slug: 'hero-enrol-1' }] },
    { source: 'hero-enrol-2.png', outputs: [{ group: 'banners', slug: 'hero-enrol-2' }] },
    { source: 'hero-enrol-3.png', outputs: [{ group: 'banners', slug: 'hero-enrol-3' }] },

    // Fleet collage crops (human-approved for small fleet-grid cells only, never banners).
    // hero-fleet-1.png is 1536x1024: TL Isuzu, TR Canter, BL Dyna, BR Hino 300.
    { source: 'hero-fleet-1.png', outputs: [
        { group: 'fleet', slug: 'isuzu', crop: { left: 0, top: 0, width: 768, height: 512 } },
        { group: 'fleet', slug: 'mitsubishi-canter', crop: { left: 768, top: 0, width: 768, height: 512 } },
        { group: 'fleet', slug: 'toyota-dyna', crop: { left: 0, top: 512, width: 768, height: 512 } },
        { group: 'fleet', slug: 'hino-300', crop: { left: 768, top: 512, width: 768, height: 512 } },
    ] },
];

function ensureDir(dir) {
    fs.mkdirSync(dir, { recursive: true });
}

function buildIco(pngBuffers) {
    const count = pngBuffers.length;
    const header = Buffer.alloc(6);
    header.writeUInt16LE(0, 0);
    header.writeUInt16LE(1, 2);
    header.writeUInt16LE(count, 4);

    const dirEntries = [];
    let offset = 6 + count * 16;

    for (const { size, buffer } of pngBuffers) {
        const entry = Buffer.alloc(16);
        entry.writeUInt8(size >= 256 ? 0 : size, 0);
        entry.writeUInt8(size >= 256 ? 0 : size, 1);
        entry.writeUInt8(0, 2);
        entry.writeUInt8(0, 3);
        entry.writeUInt16LE(1, 4);
        entry.writeUInt16LE(32, 6);
        entry.writeUInt32LE(buffer.length, 8);
        entry.writeUInt32LE(offset, 12);
        dirEntries.push(entry);
        offset += buffer.length;
    }

    return Buffer.concat([header, ...dirEntries, ...pngBuffers.map((p) => p.buffer)]);
}

async function writeWebpWidths(input, outDir, slug, widths = WIDTHS, crop = null) {
    ensureDir(outDir);
    const outputs = [];
    for (const width of widths) {
        const outPath = path.join(outDir, `${slug}-${width}.webp`);
        let pipeline = input.clone();
        if (crop) {
            pipeline = pipeline.extract(crop);
        }
        const info = await pipeline
            .resize({ width, withoutEnlargement: true })
            .webp({ quality: QUALITY, effort: EFFORT })
            .toFile(outPath);
        outputs.push(path.relative(SITE_DIR, outPath).replace(/\\/g, '/'));
        console.log(`     -> ${outputs[outputs.length - 1]} (${info.width}x${info.height})`);
    }
    return outputs;
}

async function processFavicon(input) {
    const icoSizes = [16, 32, 48];
    const pngBuffers = [];
    for (const size of icoSizes) {
        const buf = await input.clone().resize(size, size, { fit: 'contain', background: { r: 255, g: 255, b: 255, alpha: 0 } }).png().toBuffer();
        pngBuffers.push({ size, buffer: buf });
        const pngOut = path.join(PUBLIC_DIR, `favicon-${size}x${size}.png`);
        fs.writeFileSync(pngOut, buf);
        console.log(`     -> public/favicon-${size}x${size}.png (${size}x${size})`);
    }

    const applePath = path.join(PUBLIC_DIR, 'apple-touch-icon.png');
    await input.clone().resize(180, 180, { fit: 'contain', background: { r: 255, g: 255, b: 255, alpha: 0 } }).png().toFile(applePath);
    console.log('     -> public/apple-touch-icon.png (180x180)');

    const icoPath = path.join(PUBLIC_DIR, 'favicon.ico');
    fs.writeFileSync(icoPath, buildIco(pngBuffers));
    console.log('     -> public/favicon.ico (48x48)');
}

async function main() {
    if (!fs.existsSync(ASSETS_DIR)) {
        console.error(`Assets directory not found: ${ASSETS_DIR}`);
        process.exit(1);
    }

    const allowedFiles = new Set();
    const missing = [];
    const sourceFiles = fs.readdirSync(ASSETS_DIR, { withFileTypes: true })
        .filter((entry) => entry.isFile())
        .map((entry) => entry.name);
    const sourceSet = new Set(sourceFiles);

    console.log('=== SHUJAA IMAGE PIPELINE (explicit map) ===');
    console.log(`Assets directory: ${ASSETS_DIR}`);
    console.log(`Mapped sources: ${SOURCE_MAP.length}\n`);

    for (const item of SOURCE_MAP) {
        if (!sourceSet.has(item.source)) {
            missing.push(item.source);
            console.log(`[MISSING${item.optional ? ' (optional)' : ''}] ${item.source}`);
            continue;
        }

        const srcPath = path.join(ASSETS_DIR, item.source);
        const img = sharp(srcPath);
        const meta = await img.metadata();
        console.log(`[OK] ${item.source} (${meta.width}x${meta.height})`);

        for (const output of item.outputs) {
            const outDir = path.join(PUBLIC_IMAGES_DIR, output.group);
            if (output.kind === 'favicon') {
                await processFavicon(img);
                continue;
            }

            if (output.kind === 'logo') {
                await writeWebpWidths(img, outDir, output.slug);
                allowedFiles.add(`images/${output.group}/${output.slug}-960.webp`);
                allowedFiles.add(`images/${output.group}/${output.slug}-1920.webp`);

                const trimmedWebp = path.join(outDir, 'logo-trimmed.webp');
                const trimmedInfo = await img.clone().trim({ threshold: 15 }).webp({ quality: 90, effort: EFFORT }).toFile(trimmedWebp);
                console.log(`     -> ${path.relative(SITE_DIR, trimmedWebp).replace(/\\/g, '/')} (${trimmedInfo.width}x${trimmedInfo.height})`);
                allowedFiles.add('images/brand/logo-trimmed.webp');
                continue;
            }

            await writeWebpWidths(img, outDir, output.slug, WIDTHS, output.crop ?? null);
            allowedFiles.add(`images/${output.group}/${output.slug}-960.webp`);
            allowedFiles.add(`images/${output.group}/${output.slug}-1920.webp`);
        }
    }

    // Remove any generated file that is not on the explicit allowed list.
    if (fs.existsSync(PUBLIC_IMAGES_DIR)) {
        const removeFile = (filePath) => {
            const rel = path.relative(path.join(SITE_DIR, 'public'), filePath).replace(/\\/g, '/');
            if (!allowedFiles.has(rel)) {
                fs.rmSync(filePath, { force: true });
                console.log(`[DELETE] ${rel}`);
            }
        };
        const walk = (dir) => {
            for (const entry of fs.readdirSync(dir, { withFileTypes: true })) {
                const full = path.join(dir, entry.name);
                if (entry.isDirectory()) walk(full);
                else if (entry.isFile()) removeFile(full);
            }
        };
        walk(PUBLIC_IMAGES_DIR);

        // Remove now-empty directories.
        const removeEmptyDirs = (dir) => {
            for (const entry of fs.readdirSync(dir, { withFileTypes: true })) {
                if (entry.isDirectory()) {
                    const full = path.join(dir, entry.name);
                    removeEmptyDirs(full);
                    if (fs.readdirSync(full).length === 0) fs.rmdirSync(full);
                }
            }
        };
        removeEmptyDirs(PUBLIC_IMAGES_DIR);
    }

    console.log('\n=== MISSING SUMMARY ===');
    if (missing.length === 0) {
        console.log('None.');
    } else {
        for (const name of missing) console.log(`- ${name}`);
    }
}

main().catch((err) => {
    console.error(err);
    process.exit(1);
});
