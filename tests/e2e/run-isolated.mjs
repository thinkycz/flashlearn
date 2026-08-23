import { closeSync, mkdtempSync, openSync, rmSync, writeFileSync } from 'node:fs';
import { createServer } from 'node:net';
import { tmpdir } from 'node:os';
import { join, resolve } from 'node:path';
import { spawn, spawnSync } from 'node:child_process';

const projectRoot = resolve(import.meta.dirname, '../..');
const temporaryRoot = mkdtempSync(join(tmpdir(), 'flashlearn-e2e-'));
const databasePath = join(temporaryRoot, 'database.sqlite');
const serverLogPath = join(temporaryRoot, 'server.log');
const serverLog = openSync(serverLogPath, 'w');

writeFileSync(databasePath, '');

const port = await new Promise((resolvePort, reject) => {
    const probe = createServer();

    probe.once('error', reject);
    probe.listen(0, '127.0.0.1', () => {
        const address = probe.address();
        const selectedPort = typeof address === 'object' && address ? address.port : null;

        probe.close((error) => {
            if (error || selectedPort === null) {
                reject(error ?? new Error('Unable to select an E2E server port.'));
                return;
            }

            resolvePort(selectedPort);
        });
    });
});

const baseUrl = `http://127.0.0.1:${port}`;
const isolatedEnvironment = {
    ...process.env,
    APP_ENV: 'e2e',
    APP_URL: baseUrl,
    CACHE_STORE: 'array',
    DB_CONNECTION: 'sqlite',
    DB_DATABASE: databasePath,
    E2E_ARTIFACT_DIR: join(temporaryRoot, 'artifacts'),
    E2E_BASE_URL: baseUrl,
    MAIL_MAILER: 'array',
    QUEUE_CONNECTION: 'sync',
    SESSION_DRIVER: 'file',
};

const run = (command, arguments_) => {
    const result = spawnSync(command, arguments_, {
        cwd: projectRoot,
        env: isolatedEnvironment,
        stdio: 'inherit',
    });

    if (result.error) {
        throw result.error;
    }

    if (result.status !== 0) {
        throw new Error(`${command} exited with status ${result.status}.`);
    }
};

let applicationServer;

try {
    run('php', ['artisan', 'migrate:fresh', '--seed', '--force']);

    applicationServer = spawn(
        'php',
        ['artisan', 'serve', '--host=127.0.0.1', `--port=${port}`, '--no-reload'],
        {
            cwd: projectRoot,
            env: isolatedEnvironment,
            stdio: ['ignore', serverLog, serverLog],
        },
    );

    await new Promise((resolveReady, rejectReady) => {
        const deadline = Date.now() + 20_000;

        const check = async () => {
            if (applicationServer.exitCode !== null) {
                rejectReady(new Error(`The E2E server stopped early. See ${serverLogPath}.`));
                return;
            }

            try {
                const response = await fetch(baseUrl, { redirect: 'manual' });
                if (response.status < 500) {
                    resolveReady();
                    return;
                }
            } catch {
                // The server may still be binding the port.
            }

            if (Date.now() >= deadline) {
                rejectReady(new Error(`The E2E server did not become ready. See ${serverLogPath}.`));
                return;
            }

            setTimeout(check, 200);
        };

        check();
    });

    run('npx', ['playwright', 'test', '--config=playwright.config.js']);
} finally {
    if (applicationServer?.exitCode === null) {
        applicationServer.kill('SIGTERM');
    }

    closeSync(serverLog);
    rmSync(temporaryRoot, { recursive: true, force: true });
}
