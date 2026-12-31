<?php

// ENTRY POINT: the browser request starts here, and this file loads the rest.

// Helper functions: dd() and urlIs().
require 'functions.php';

// !empty() also checks that the id exists, so there is no warning without one.
// is_numeric() accepts only numbers, so ?id=abc opens the normal website.
if (!empty($_GET['id']) AND is_numeric($_GET['id'])) {
    // There is an id in the URL, for example /?id=1: show that one post.

    // Load the database only here. The Home controller loads it for itself,
    // and PHP stops with an error if the same class is loaded twice.
    require 'Database.php';

    $config = require('config.php');
    $db = new Database($config['database'], $config['username'], $config['password']);

    // SQL INJECTION VULNERABILITIES EXPLAINED
    //
    // SQL injection happens when a visitor's input becomes part of the SQL code.
    //
    // UNSAFE, never do this:
    //     $query = "select * from posts where id = $id";
    //
    // A visitor could open /?id=1 OR 1=1 and the SQL would become:
    //     select * from posts where id = 1 OR 1=1
    // 1=1 is always true, so the query matches every post, not just one.
    // On a real website, this can expose private data such as users.
    //
    // SAFE, what we do below:
    // 1. Write the placeholder :id in the SQL, not the real value.
    // 2. Send the real value separately, when the query runs.
    // MySQL then treats the input only as a value, never as SQL code.
    //
    // is_numeric() above is an extra check. The placeholder is the real protection.
    $id = $_GET['id'];
    $query = "select * from posts where id = :id";

    // fetch() returns one row, or false if there is no post with this id.
    $posts = $db->query($query, [':id' => $id])->fetch();

    dd($posts);
} else {
    // No id: the router opens the normal website pages.
    require 'router.php';
}
