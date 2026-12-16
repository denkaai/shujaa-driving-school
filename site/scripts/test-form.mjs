import puppeteer from 'puppeteer-core';

const BASE = process.env.BASE_URL || 'http://127.0.0.1:8900';
const CHROME = process.env.CHROME_PATH || 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';

const browser = await puppeteer.launch({ executablePath: CHROME, headless: true });
const page = await browser.newPage();
await page.setViewport({ width: 1366, height: 900 });

await page.evaluateOnNewDocument(() => {
    window.__opened = [];
    window.open = (u) => { window.__opened.push(u); return null; };
});

await page.goto(BASE + '/enrol', { waitUntil: 'networkidle0' });
await page.type('#full_name', 'Test User');
await page.type('#phone', '0712345678');
await page.select('#course_class', 'C');
await page.type('#message', 'Test enquiry message');
await page.click('input[name="consent"]');

const state1 = await page.evaluate(() => {
    const form = document.querySelector('form[x-data]');
    const d = window.Alpine?.$data ? window.Alpine.$data(form) : null;
    return d ? { name: d.full_name, phone: d.phone, cls: d.course_class, consent: d.consent, msg: d.message } : 'NO_ALPINE_DATA';
});
console.log('STATE_BEFORE_SUBMIT:', JSON.stringify(state1));

await page.click('button[type="submit"]');
await new Promise((r) => setTimeout(r, 800));

const result = await page.evaluate(() => {
    const form = document.querySelector('form[x-data]');
    const d = window.Alpine?.$data ? window.Alpine.$data(form) : null;
    return { opened: window.__opened, sent: d?.sent, errors: d?.errors };
});
console.log('RESULT:', JSON.stringify(result));
if (result.opened?.[0]) {
    const decoded = decodeURIComponent(result.opened[0]);
    console.log('HAS_WA_ME:', result.opened[0].startsWith('https://wa.me/254713636664'));
    console.log('HAS_NAME:', decoded.includes('Test User'));
    console.log('HAS_CLASS:', decoded.includes('Class C'));
    console.log('HAS_MESSAGE:', decoded.includes('Test enquiry message'));
}
await browser.close();
