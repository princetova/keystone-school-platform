const fs = require('node:fs');
const path = require('node:path');
const assert = require('node:assert/strict');
const { chromium } = require(
    process.env.KEYSTONE_PLAYWRIGHT_MODULE || 'playwright',
);

(async () => {
    const root = process.env.KEYSTONE_SUBMISSION_QA_ROOT;
    assert(root, 'Set the isolated submission QA root.');
    const base = 'http://127.0.0.1:8154';
    const browser = await chromium.launch({
        channel: 'chrome',
        headless: true,
    });
    try {
        const page = await browser.newPage();
        await page.route('**/student/examinations/**', (route) => {
            const request = route.request();
            if (
                request.method() !== 'GET' &&
                !request.url().endsWith('/offline/prepare')
            )
                return route.abort();
            return route.continue();
        });
        const account = JSON.parse(
            fs.readFileSync(path.join(root, 'runtime/private/accounts.json')),
        ).student;
        await page.goto(base + '/login');
        await page
            .locator('#keystone-email')
            .fill(account.registration_number || account.email);
        await page.locator('#keystone-password').fill(account.password);
        await page.locator('#keystone-password').press('Enter');
        await page.waitForURL((url) => !url.pathname.includes('login'));
        const results = [];
        for (const [width, height] of [
            [1440, 900],
            [1366, 768],
            [1280, 600],
            [390, 844],
        ]) {
            await page.setViewportSize({ width, height });
            await page.goto(base + '/student/examinations/attempts/1');
            const button = page.getByRole('button', {
                name: 'Submit examination',
                exact: true,
            });
            await page
                .locator('.kcbt-question')
                .evaluate(
                    (element) => (element.scrollTop = element.scrollHeight),
                );
            if (width <= 900) await button.scrollIntoViewIfNeeded();
            const bounds = await button.boundingBox();
            assert(
                bounds && bounds.y >= 0 && bounds.y + bounds.height <= height,
                `Submit must be reachable at ${width}x${height}`,
            );
            assert(await button.isEnabled());
            const point = await button.evaluate((element) => {
                const bounds = element.getBoundingClientRect();
                return element.contains(
                    document.elementFromPoint(
                        bounds.x + bounds.width / 2,
                        bounds.y + bounds.height / 2,
                    ),
                );
            });
            assert(point, 'Submit must not be clipped or covered.');
            await button.focus();
            await page.keyboard.press('Enter');
            await page.getByRole('dialog').waitFor({ state: 'visible' });
            await page
                .getByRole('button', {
                    name: 'Continue reviewing',
                    exact: true,
                })
                .click();
            results.push({
                width,
                height,
                bounds,
                enabled: true,
                keyboardDialogOpened: true,
            });
            await page.screenshot({
                path: path.join(root, `submit-visible-${width}-${height}.png`),
            });
        }
        fs.writeFileSync(
            path.join(root, 'layout-after.json'),
            JSON.stringify(results, null, 2),
        );
        console.log(
            JSON.stringify({
                result: 'passed',
                viewportCases: results.length,
                keyboardDialog: 'passed',
                clipping: 'none',
            }),
        );
    } finally {
        await browser.close();
    }
})().catch((error) => {
    console.error(error);
    process.exitCode = 1;
});
