<?php

declare(strict_types=1);

/**
 * Migration v14: Event source link (Idol Track)
 *
 * Schema changes:
 *   + events.idoltrack_id   INTEGER NULL — id of the Idol Track event this row was imported from
 *   + events.idoltrack_slug TEXT    NULL — its slug, for the link back to
 *                                         https://idoltrack.thaicyberpoint.com/event/{slug}
 *
 * Both are optional provenance only: nothing joins on them except the import
 * picker on events.php, which uses idoltrack_id to mark events as "already added".
 * No UNIQUE index — splitting one Idol Track event into several local events is
 * legitimate, so the UI warns instead of the database refusing.
 *
 * Idempotency: each ADD COLUMN is skipped if the column already exists.
 */

function runMigrationV14(PDO $pdo): void
{
    autoBackupBeforeMigration(14);

    $pdo->beginTransaction();
    try {
        $cols = $pdo->query("PRAGMA table_info(events)")->fetchAll(PDO::FETCH_COLUMN, 1);
        if (!in_array('idoltrack_id', $cols, true)) {
            $pdo->exec("ALTER TABLE events ADD COLUMN idoltrack_id INTEGER");
        }
        if (!in_array('idoltrack_slug', $cols, true)) {
            $pdo->exec("ALTER TABLE events ADD COLUMN idoltrack_slug TEXT");
        }
        $pdo->exec("CREATE INDEX IF NOT EXISTS idx_events_idoltrack_id ON events(idoltrack_id)");

        setSchemaVersion($pdo, 14);
        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw new RuntimeException("Migration v14 failed: " . $e->getMessage(), 0, $e);
    }
}
