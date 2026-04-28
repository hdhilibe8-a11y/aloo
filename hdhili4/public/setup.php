<?php
// One-time installer for local dev.
// Visit: http://localhost/HDHILI4/public/setup.php
// Then DELETE this file.

require_once __DIR__ . '/../backend/db.php';

header('Content-Type: text/plain; charset=utf-8');

$schemaPath = realpath(__DIR__ . '/../sql/schema.sql');
if (!$schemaPath || !file_exists($schemaPath)) {
    http_response_code(500);
    echo "schema.sql not found.\n";
    exit;
}

$sql = file_get_contents($schemaPath);
if ($sql === false || trim($sql) === '') {
    http_response_code(500);
    echo "schema.sql is empty or unreadable.\n";
    exit;
}

// Basic splitting on semicolons is enough for our schema.sql (no $$ blocks).
$statements = array_values(array_filter(array_map('trim', preg_split('/;\s*(\r?\n|$)/', $sql)), function ($s) {
    return $s !== '' && !str_starts_with($s, '--');
}));

try {
    $pdo = db();
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $count = 0;
    foreach ($statements as $stmt) {
        // Skip pure comment lines that survived trim
        $lines = preg_split('/\r?\n/', $stmt);
        $lines = array_values(array_filter($lines, fn($l) => trim($l) !== '' && !str_starts_with(trim($l), '--')));
        if (!$lines) continue;

        $pdo->exec(implode("\n", $lines) . ';');
        $count++;
    }

    echo "OK. Executed {$count} statements.\n";
    echo "Now open: /HDHILI4/public/ (or your configured base path)\n";
    echo "IMPORTANT: delete public/setup.php after success.\n";
} catch (Throwable $e) {
    http_response_code(500);
    echo "FAILED: " . $e->getMessage() . "\n";
    echo "Check backend/config.php DB credentials and that PostgreSQL is running.\n";
}

