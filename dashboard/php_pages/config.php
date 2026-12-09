<?php
// config.php - Compatible PHP 7.4 / 8.0+ / 8.1 / 8.2 / 8.3
declare(strict_types=1);

define('DB_PATH', '/opt/pysfreflector/collector3.db');
define('REFRESH_MAIN', 5);
define('REFRESH_LINKED', 60);
define('REFRESH_BLOCKED', 60);
define('ROWS_MAIN', 30);

/**
 * Abre la BD SQLite con manejo de errores uniforme.
 * @return SQLite3|null
 */
function openDb(): ?SQLite3
{
    try {
        $db = new SQLite3(DB_PATH, SQLITE3_OPEN_READONLY);
        $db->enableExceptions(true);
        return $db;
    } catch (Throwable $e) {
        error_log('openDb: ' . $e->getMessage());
        return null;
    }
}

/**
 * Ejecuta una consulta y devuelve el SQLite3Result o null.
 */
function runQuery(SQLite3 $db, string $sql): ?SQLite3Result
{
    try {
        $res = $db->query($sql);
        return $res instanceof SQLite3Result ? $res : null;
    } catch (Throwable $e) {
        error_log('runQuery: ' . $e->getMessage());
        return null;
    }
}

/** Escapa para HTML de forma segura con null. */
function h($v): string
{
    return htmlspecialchars((string)($v ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Convierte a int de forma segura. */
function i($v): int
{
    return (int)($v ?? 0);
}

/** Render del footer común (Reflector info). */
function renderFooter(SQLite3 $db): void
{
    $res = runQuery($db, 'SELECT * FROM reflector LIMIT 1');
    $row = $res ? $res->fetchArray(SQLITE3_ASSOC) : false;
    if ($res instanceof SQLite3Result) {
        $res->finalize();
    }

    if (!$row) {
        echo '<div class="text-center p-3" style="background-color: rgba(0,0,0,0.2);">';
        echo '<b>Reflector:</b> no data';
        echo '</div>';
        return;
    }

    echo '<div class="text-center p-3" style="background-color: rgba(0,0,0,0.2);">';
    echo '<b>Reflector:</b>#' . h($row['REF_ID'] ?? '') . ' ';
    echo '<b>Ver:</b> ' . h($row['ver'] ?? '') . ' ';
    echo '<b>Description:</b>' . h($row['REF_DESC'] ?? '') . ' ';
    echo '<b>Aprs:</b>' . h($row['APRS_EN'] ?? '') . ' ';
    echo '<b>Active streams:</b>' . h($row['dgid_list'] ?? '') . ' ';
    echo '<b>Default stream:</b>' . h($row['dgid_def'] ?? '') . ' ';
    echo '<b>Local stream:</b>' . h($row['dgid_loc'] ?? '');
    echo '<br>';
    $web = (string)($row['web'] ?? '');
    $mail = (string)($row['contact'] ?? '');
    if ($web !== '') {
        echo '<a class="text-dark" href="' . h('http://' . $web) . '"><button type="button" class="btn btn-primary">web site</button></a> ';
    }
    if ($mail !== '') {
        echo '<a class="text-dark" href="' . h('mailto:' . $mail) . '"><button type="button" class="btn btn-primary">@</button></a>';
    }
    echo '</div>';
}