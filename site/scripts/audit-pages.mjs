import puppeteer from 'puppeteer-core';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const BASE = process.env.BASE_URL || 'http://127.0.0.1:8899';
const CHROME = process.env.CHROME_PATH || 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';

const pages = [
    ['home', '/'],
    ['courses', '/courses'],
    ['class-a', '/courses/class-a'],
    ['class-b', '/courses/class-b'],
    ['class-c', '/courses/class-c'],
    ['class-d', '/courses/class-d'],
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

const browser = await puppeteer.launch({ executablePath: CHROME, headless: true });

for (const [vpName, viewport] of viewports) {
    const page = await browser.newPage();
    await page.setViewport(viewport);
    const failed = [];
    page.on('requestfailed', (r) => failed.push(r.url()));
    page.on('response', (r) => { if (r.status() >= 400) failed.push(`${r.status()} ${r.url()}`); });

    for (const [name, route] of pages) {
        failed.length = 0;
        await page.goto(BASE + route, { waitUntil: 'networkidle0', timeout: 60000 });
        await new Promise((r) => setTimeout(r, 800));
        const info = await page.evaluate(() => {
            const docEl = document.documentElement;
            const imgs = [...document.images];
            return {
                title: document.title,
                h1: document.querySelector('h1')?.textContent?.trim() ?? '',
                overflowX: docEl.scrollWidth > docEl.clientWidth + 1,
                imgsTotal: imgs.length,
                imgsNoAlt: imgs.filter((i) => !i.hasAttribute('alt')).length,
                imgsBroken: imgs.filter((i) => i.complete && i.naturalWidth === 0).length,
                anchorHrefs: [...document.querySelectorAll('a[href^="#"]')].map((a) => a.getAttribute('href')),
                localhostLinks: [...document.querySelectorAll('a[href], link[href], script[src]')]
                    .map((e) => e.getAttribute('href') || e.getAttribute('src'))
                    .filter((u) => u && u.includes('localhost')),
                canonical: document.querySelector('link[rel="canonical"]')?.href ?? '',
            };
        });
        console.log(JSON.stringify({ page: name, vp: vpName, ...info, failed }));
    }
    await page.close();
}
await browser.close();
