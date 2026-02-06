<?php
require_once __DIR__ . '/DB.php';

$sqlitePath = __DIR__ . '/dendadb.sqlite';
if (!file_exists($sqlitePath)) {
    die("SQLite DB not found at $sqlitePath");
}

try {
    $sqlite = new PDO("sqlite:" . $sqlitePath);
    $sqlite->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $mysql = DB::connect();
} catch (Exception $e) {
    die("Connection failed: " . $e->getMessage());
}

// Tables to migrate
// Order matters for Foreign Keys if checks are on, but we disable them.
$tables = ['kategoriak', 'gitarrak', 'mezuak', 'eskariak', 'eskaria_detaileak'];

$mysql->exec("SET FOREIGN_KEY_CHECKS=0");

foreach ($tables as $table) {
    echo "Migrating $table...\n";
    try {
        // Check if table exists in SQLite
        // SQLite tables check
        $check = $sqlite->query("SELECT name FROM sqlite_master WHERE type='table' AND name='$table'")->fetch();
        if (!$check) {
            echo "  Table $table not found in SQLite.\n";
            continue;
        }

        $rows = $sqlite->query("SELECT * FROM $table")->fetchAll(PDO::FETCH_ASSOC);

        if (empty($rows)) {
            echo "  No data.\n";
            continue;
        }

        // Truncate MySQL table to avoid duplicates if re-running
        $mysql->exec("TRUNCATE TABLE $table");

        // Build INSERT statement
        $columns = array_keys($rows[0]);
        // Sanitize column names (backticks)
        $colsStr = implode(',', array_map(function ($c) {
            return "`$c`"; }, $columns));
        $placeholders = implode(',', array_fill(0, count($columns), '?'));

        $sql = "INSERT INTO $table ($colsStr) VALUES ($placeholders)";
        $stmt = $mysql->prepare($sql);

        foreach ($rows as $row) {
            $stmt->execute(array_values($row));
        }
        echo "  Done. " . count($rows) . " rows inserted.\n";

    } catch (Exception $e) {
        echo "  Error migrating $table: " . $e->getMessage() . "\n";
    }
}

$mysql->exec("SET FOREIGN_KEY_CHECKS=1");
echo "Migration complete.\n";
?>