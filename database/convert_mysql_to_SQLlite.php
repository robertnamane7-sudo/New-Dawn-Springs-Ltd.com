<?php
// Run this ONCE to convert your MySQL database to SQLite
// Access: http://localhost/new-dawn-springs/database/convert_mysql_to_sqlite.php

$mysql = mysqli_connect('localhost', 'root', '', 'new_dawn_springs');
if (!$mysql) die("MySQL connection failed: " . mysqli_connect_error());

$sqlite_file = __DIR__ . '/new_dawn_springs.sqlite';
if (file_exists($sqlite_file)) unlink($sqlite_file);

$sqlite = new PDO("sqlite:$sqlite_file");
$sqlite->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$sqlite->exec("PRAGMA foreign_keys = ON");

$tables = mysqli_query($mysql, "SHOW TABLES");
while ($row = mysqli_fetch_row($tables)) {
    $table = $row[0];
    echo "Converting table: $table<br>";

    $create_result = mysqli_query($mysql, "SHOW CREATE TABLE $table");
    $create_row = mysqli_fetch_assoc($create_result);
    $create_sql = $create_row['Create Table'];

    // Convert MySQL syntax to SQLite
    $create_sql = preg_replace('/AUTO_INCREMENT/i', 'AUTOINCREMENT', $create_sql);
    $create_sql = preg_replace('/ENGINE=\w+/i', '', $create_sql);
    $create_sql = preg_replace('/DEFAULT CHARSET=\w+/i', '', $create_sql);
    $create_sql = preg_replace('/UNSIGNED/i', '', $create_sql);
    $create_sql = preg_replace('/`/', '', $create_sql);
    $create_sql = str_replace('"', '', $create_sql);
    $create_sql = preg_replace('/primary key/i', 'PRIMARY KEY', $create_sql);

    $sqlite->exec($create_sql);

    $data = mysqli_query($mysql, "SELECT * FROM $table");
    $columns = [];
    while ($col = mysqli_fetch_field($data)) {
        $columns[] = $col->name;
    }
    $placeholders = rtrim(str_repeat('?,', count($columns)), ',');
    $insert_sql = "INSERT INTO \"$table\" (" . implode(',', $columns) . ") VALUES ($placeholders)";
    $stmt = $sqlite->prepare($insert_sql);

    while ($row_data = mysqli_fetch_assoc($data)) {
        $values = array_values($row_data);
        $stmt->execute($values);
    }
}

echo "<h3>✅ Conversion complete! SQLite database saved at: $sqlite_file</h3>";
echo "<p>Now delete this script and test your site.</p>";
?>