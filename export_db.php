<?php
// usage: php export_db.php [host] [user] [pass] [dbname]

$host = $argv[1] ?? '127.0.0.1';
$user = $argv[2] ?? 'root';
$pass = $argv[3] ?? '';
$name = $argv[4] ?? 'acelle_mail';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$name;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    fwrite(STDERR, "Connection failed: " . $e->getMessage() . "\n");
    exit(1);
}

// Disable foreign keys check
echo "SET FOREIGN_KEY_CHECKS=0;\n";
echo "SET SQL_MODE = \"NO_AUTO_VALUE_ON_ZERO\";\n";
echo "SET time_zone = \"+00:00\";\n\n";

// Get Tables
$tables = [];
$stmt = $pdo->query("SHOW FULL TABLES WHERE Table_type = 'BASE TABLE'");
while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
    $tables[] = $row[0];
}

foreach ($tables as $table) {
    // Drop
    echo "DROP TABLE IF EXISTS `$table`;\n";

    // Create
    $row = $pdo->query("SHOW CREATE TABLE `$table`")->fetch(PDO::FETCH_NUM);
    echo $row[1] . ";\n\n";

    // Data
    // Use unbuffered query for large tables
    $pdo->setAttribute(PDO::MYSQL_ATTR_USE_BUFFERED_QUERY, false);
    $rows = $pdo->query("SELECT * FROM `$table`");

    $batchSize = 100;
    $count = 0;
    $buffer = [];

    foreach ($rows as $row) {
        $values = [];
        foreach ($row as $value) {
            if ($value === null) {
                $values[] = "NULL";
            } else {
                $values[] = $pdo->quote($value);
            }
        }
        $buffer[] = "(" . implode(", ", $values) . ")";
        $count++;

        if ($count >= $batchSize) {
            echo "INSERT INTO `$table` VALUES " . implode(",\n", $buffer) . ";\n";
            $buffer = [];
            $count = 0;
        }
    }

    // Remaining
    if (!empty($buffer)) {
        echo "INSERT INTO `$table` VALUES " . implode(",\n", $buffer) . ";\n";
    }

    echo "\n";
    $pdo->setAttribute(PDO::MYSQL_ATTR_USE_BUFFERED_QUERY, true); // Reset
}

echo "SET FOREIGN_KEY_CHECKS=1;\n";
