import assert from 'node:assert/strict';
import { mkdir } from 'node:fs/promises';
import { chromium } from 'playwright';

const url = process.env.SMOKE_URL || 'http://127.0.0.1:18080';
const screenshotDir = process.env.SMOKE_SCREENSHOTS || 'screenshots';
assert.ok(process.env.SMOKE_PASSWORD, 'Missing isolated test account password');
await mkdir(screenshotDir, { recursive: true });
const browser = await chromium.launch({ headless: true });
const page = await browser.newPage({ viewport: { width: 1440, height: 900 } });
const direction = async (lang, dir) => {
    await page.waitForFunction(([expectedLang, expectedDir]) =>
        document.documentElement.lang === expectedLang && document.documentElement.dir === expectedDir, [lang, dir]);
};
const choose = async (locale, lang, dir) => {
    await Promise.all([
        page.waitForNavigation({ waitUntil: 'domcontentloaded' }),
        page.locator('button[name="locale"][value="' + locale + '"]').first().click(),
    ]);
    await direction(lang, dir);
};
try {
    await page.goto(url + '/getting-started');
    await direction('fa', 'rtl');
    assert.match(await page.locator('h1').innerText(), /شروع کار/u);
    await page.screenshot({ path: screenshotDir + '/onboarding-desktop-fa.png', fullPage: true });

    await page.setViewportSize({ width: 390, height: 844 });
    assert.ok(await page.evaluate(() => document.documentElement.scrollWidth <= window.innerWidth + 2), 'Mobile onboarding overflows');
    await page.screenshot({ path: screenshotDir + '/onboarding-mobile-fa.png', fullPage: true });
    await choose('en', 'en', 'ltr');
    assert.match(await page.locator('h1').innerText(), /Getting Started/);
    await choose('fa', 'fa', 'rtl');

    await page.setViewportSize({ width: 1440, height: 900 });
    await page.goto(url + '/admin/login');
    await direction('fa', 'rtl');
    await page.locator('input[type=email]').fill('persian-smoke@example.invalid');
    await page.locator('input[type=password]').fill(process.env.SMOKE_PASSWORD);
    await page.locator('form').filter({ has: page.locator('input[type=password]') }).locator('button[type=submit]').click();
    await page.waitForURL(u => /^\/admin\/?$/.test(u.pathname), { timeout: 30000 });
    await direction('fa', 'rtl');
    await page.locator('button[name="locale"][value=en]').first().waitFor({ state: 'visible' });
    await page.screenshot({ path: screenshotDir + '/admin-desktop-fa.png', fullPage: true });

    await choose('en', 'en', 'ltr');
    await choose('fa', 'fa', 'rtl');
    await page.setViewportSize({ width: 390, height: 844 });
    await page.screenshot({ path: screenshotDir + '/admin-mobile-fa.png', fullPage: true });
    console.log('Persian browser smoke passed: onboarding, mobile layout, login, admin, language switching.');
} finally {
    await browser.close();
}
