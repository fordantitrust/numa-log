<?php

declare(strict_types=1);

/**
 * Migration v15: App settings
 *
 * Schema changes:
 *   + app_settings (key TEXT PK, value TEXT) — installation-wide options managed on
 *     settings.php (admin only). Read via getAppSetting(); a missing key means
 *     "use the default", so no rows are seeded. First key: idoltrack_enabled.
 *
 * Idempotency: CREATE TABLE IF NOT EXISTS; wrapped in a transaction.
 */

function runMigrationV15(PDO $pdo): void
{
    autoBackupBeforeMigration(15);

    $pdo->beginTransaction();
    try {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS app_settings (
                key        TEXT PRIMARY KEY,
                value      TEXT NOT NULL,
                updated_at TEXT DEFAULT (datetime('now','localtime'))
            )
        ");

        setSchemaVersion($pdo, 15);
        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw new RuntimeException("Migration v15 failed: " . $e->getMessage(), 0, $e);
    }
}
