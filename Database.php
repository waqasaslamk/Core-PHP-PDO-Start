<?php

// DATABASE CLASS: keeps all the connection code in one place.
// It uses PDO (PHP Data Objects), PHP's built-in way to talk to databases.

class Database
{
    // Holds the open PDO connection so query() can use it.
    public $connection;

    // Runs automatically on "new Database(...)".
    // The username and password come from config.php. The defaults (root, empty
    // password) are for a local computer only. Never use them on a live website.
    // #[\SensitiveParameter] hides the password if PHP shows an error message.
    public function __construct($config, $username = 'root', #[\SensitiveParameter] $password = '')
    {
        // The DSN tells PDO where the database is. http_build_query() joins the array:
        // mysql:host=localhost;port=3306;dbname=myapp;charset=utf8mb4
        $dsn = 'mysql:' . http_build_query($config, '', ';');

        // Connect. FETCH_ASSOC returns each row with column names as keys,
        // for example $post['title'].
        $this->connection = new PDO($dsn, $username, $password, [
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
    }

    // Runs an SQL query and returns the statement, so the caller can choose
    // fetch() for one row or fetchAll() for every row.
    //
    // SECURITY: never put user input (from a form or URL) directly into $query.
    // That allows SQL injection. Write a placeholder such as :id in the SQL and
    // send the real value in $params, for example:
    // query("select * from posts where id = :id", [':id' => $id])
    public function query($query, $params = [])
    {
        // Step 1: prepare the SQL.
        $statement = $this->connection->prepare($query);

        // Step 2: run it. The values in $params replace the placeholders safely.
        $statement->execute($params);

        // Step 3: give the result back to the caller.
        return $statement;
    }
}
