<?php

// SETUP: creates the database and the posts and users tables, then adds two sample posts.
// Run it once in the terminal: php setup-database.php
// It is safe to run again: it never deletes or replaces existing data.
// It does the same job as importing myapp.sql in phpMyAdmin, so you need only one of them.

// Only allow the terminal, so website visitors cannot run this file.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    die();
}

require __DIR__ . '/Database.php';

$config = require __DIR__ . '/config.php';

try {
    // Connect without a database name, because the database may not exist yet.
    $settings = $config['database'];
    $dbname = $settings['dbname'];
    unset($settings['dbname']);

    $server = new Database($settings, $config['username'], $config['password']);
    $server->query("CREATE DATABASE IF NOT EXISTS `{$dbname}` CHARACTER SET utf8mb4");

    // Connect again, this time to the database itself.
    $db = new Database($config['database'], $config['username'], $config['password']);

    $db->query("CREATE TABLE IF NOT EXISTS posts (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL
    )");

    // The users table. "admin" is 0 for a normal user and 1 for an admin.
    // AUTO_INCREMENT=4 means the first new user gets id 4.
    $db->query("CREATE TABLE IF NOT EXISTS `users` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `username` varchar(100) NOT NULL,
        `admin` tinyint(2) NOT NULL DEFAULT '0',
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8");

    // Add the sample posts only when the table is empty.
    if ($db->query("SELECT COUNT(*) FROM posts")->fetchColumn() == 0) {
        $db->query("INSERT INTO posts (title) VALUES ('First Post'), ('Second Post')");
    }

    $count = $db->query("SELECT COUNT(*) FROM posts")->fetchColumn();
    echo "Connected to '{$dbname}'. The posts table has {$count} posts.\n";
} catch (PDOException $e) {
    echo "Something went wrong: {$e->getMessage()}\n";
    echo "Check that MySQL is running and that the login in config.php is correct.\n";
    exit(1);
}
