// Requires a separately hosted disposable synthetic attempt; never use owner data.
const fs = require('node:fs');
const path = require('node:path');
const assert = require('node:assert/strict');
const { chromium } = require(
    process.env.KEYSTONE_PLAYWRIGHT_MODULE || 'playwright',
);

(async () => {
    const root = process.env.KEYSTONE_SUBMISSION_QA_ROOT;
    assert(
        root,
        'Set KEYSTONE_SUBMISSION_QA_ROOT to the isolated reproduction folder.',
    );
    const base =
        process.env.KEYSTONE_SUBMISSION_QA_URL || 'http://127.0.0.1:8154';
    assert.equal(new URL(base).hostname, '127.0.0.1');
    assert.equal(
        new URL(base).port,
        '8154',
        'Never run against the owner or theory-selection preview.',
    );
    const browser = await chromium.launch({
        channel: 'chrome',
        headless: true,
    });
    const evidence = {
        network: [],
        consoleErrors: [],
        idbErrors: [],
        receipt: null,
    };
    try {
        const page = await browser.newPage();
        page.on('pageerror', (error) =>
            evidence.consoleErrors.push(error.message),
        );
        page.on('response', (response) => {
            const url = new URL(response.url());
            if (url.pathname.includes('/examinations/'))
                evidence.network.push({
                    path: url.pathname,
                    method: response.request().method(),
                    status: response.status(),
                });
        });
        await page.addInitScript(() => {
            window.__idbErrors = [];
            const original = Object.getOwnPropertyDescriptor(
                IDBObjectStore.prototype,
                'put',
            ).value;
            IDBObjectStore.prototype.put = function (...args) {
                try {
                    return original.apply(this, args);
                } catch (error) {
                    window.__idbErrors.push({
                        name: error.name,
                        message: error.message,
                        store: this.name,
                    });
                    throw error;
                }
            };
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
        await page.goto(base + '/student/examinations/attempts/1');
        await page
            .getByText('Offline readiness confirmed', { exact: true })
            .waitFor();
        // Waiting matters: early clicks use HTTP and hid the IndexedDB defect.
        for (let index = 1; index <= 3; index++) {
            const acknowledged = page.waitForResponse(async (response) => {
                if (
                    !response.url().endsWith('/offline/synchronize') ||
                    response.status() !== 200
                )
                    return false;
                const payload = await response.json();
                return payload.operations?.some(
                    (operation) =>
                        operation.question_index === index &&
                        operation.state === 'acknowledged',
                );
            });
            await page.getByRole('radio').first().check();
            await acknowledged;
            if (index < 3)
                await page
                    .getByRole('button', { name: 'Next', exact: true })
                    .click();
        }
        evidence.idbErrors = await page.evaluate(() => window.__idbErrors);
        assert.deepEqual(evidence.idbErrors, []);
        await page
            .getByRole('button', { name: 'Submit examination', exact: true })
            .click();
        await page
            .getByRole('button', {
                name: 'Confirm final submission',
                exact: true,
            })
            .click();
        await page
            .getByText('Your objective examination is submitted.', {
                exact: true,
            })
            .waitFor();
        const receiptText = await page.locator('body').innerText();
        evidence.receipt = receiptText.match(
            /\b[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}\b/i,
        )?.[0];
        assert(evidence.receipt, 'A server-issued receipt must be visible.');
        assert(
            evidence.network.some(
                (entry) =>
                    entry.path.endsWith('/submit') &&
                    entry.method === 'POST' &&
                    [302, 303].includes(entry.status),
            ),
        );
        const cookies = await page.context().cookies(base);
        const csrf = decodeURIComponent(
            cookies.find((cookie) => cookie.name === 'XSRF-TOKEN').value,
        );
        const repeated = await page.request.post(
            base + '/student/examinations/attempts/1/submit',
            {
                data: { confirmed: true },
                headers: { 'X-XSRF-TOKEN': csrf, Accept: 'text/html' },
            },
        );
        assert.equal(repeated.status(), 200);
        assert(
            (await repeated.text()).includes(evidence.receipt),
            'Idempotent resubmission must return the same receipt.',
        );
        assert.deepEqual(evidence.consoleErrors, []);
        await page.screenshot({
            path: path.join(root, 'submission-receipt-after.png'),
            fullPage: true,
        });
        fs.writeFileSync(
            path.join(root, 'reproduction-after.json'),
            JSON.stringify(evidence, null, 2),
        );
        console.log(
            JSON.stringify({
                result: 'passed',
                receipt: evidence.receipt,
                objectiveAnswersAcknowledged: 3,
                duplicateReceiptUnchanged: true,
                idbErrors: 0,
                consoleErrors: 0,
            }),
        );
    } finally {
        await browser.close();
    }
})().catch((error) => {
    console.error(error);
    process.exitCode = 1;
});
