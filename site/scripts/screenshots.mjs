import puppeteer from 'puppeteer-core';
import { mkdirSync } from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const OUT = path.resolve(__dirname, '..', '..', 'screenshots');
const BASE = process.env.BASE_URL || 'http://127.0.0.1:8899';
const CHROME = process.env.CHROME_PATH || 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';

const pages = [
    ['home', '/'],
    ['courses', '/courses'],
    ['class-a', '/courses/class-a'],
    ['fees', '/fees'],
    ['endorsement', '/endorsement'],
    ['fleet', '/fleet'],
    ['enrol', '/enrol'],
    ['faq', '/faq'],
    ['contact', '/contact'],
];
const viewports = [
    ['1366', { width: 1366, height: 900 }],
    ['375', { width: 375, height: 812 }],
];

mkdirSync(OUT, { recursive: true });

const browser = await puppeteer.launch({
    executablePath: CHROME,
    headless: true,
    args: ['--hide-scrollbars', '--force-device-scale-factor=1'],
});

for (const [vpName, viewport] of viewports) {
    const page = await browser.newPage();
    await page.setViewport(viewport);
    for (const [name, route] of pages) {
        await page.goto(BASE + route, { waitUntil: 'networkidle0', timeout: 60000 });
        await new Promise((r) => setTimeout(r, 1200));
        const file = path.join(OUT, `${name}-${vpName}.png`);
        await page.screenshot({ path: file, fullPage: true });
        console.log(file);
    }
    await page.close();
}

await browser.close();
