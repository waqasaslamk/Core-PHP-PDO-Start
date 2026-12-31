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

    // :id is a placeholder. The real value is sent separately, which
    // protects the query from SQL injection.
    $id = $_GET['id'];
    $query = "select * from posts where id = :id";

    // fetch() returns one row, or false if there is no post with this id.
    $posts = $db->query($query, [':id' => $id])->fetch();

    dd($posts);
} else {
    // No id: the router opens the normal website pages.
    require 'router.php';
}
