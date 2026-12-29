<?php

// Copy this file to config.php and type your own MySQL login there.
// config.php is ignored by Git, so your password is never uploaded.

return [
    // These keys become the PDO connection string (DSN) in Database.php,
    // so their names must be the ones MySQL's PDO driver expects.
    'database' => [
        'host' => 'localhost',   // where MySQL is running
        'port' => 3306,          // MySQL's default port
        'dbname' => 'myapp',     // setup-database.php creates this database
        'charset' => 'utf8mb4'   // supports all languages and emoji
    ],

    // MySQL login. Type your password between the quotes on the 'password' line.
    // If it contains ' or \ put a \ before that character.
    'username' => 'root',
    'password' => '',

    // Settings for other services can be added here later.
];
