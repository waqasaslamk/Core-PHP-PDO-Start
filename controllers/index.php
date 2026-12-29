<?php

// CONTROLLER for the Home page (/): gets the posts, then loads the view.

// The Database class, which connects to MySQL and runs queries.
require 'Database.php';

// config.php returns an array with the connection details and login.
$config = require 'config.php';

// Create the object. This opens the connection to MySQL.
$db = new Database($config['database'], $config['username'], $config['password']);

// Run the SQL, then fetchAll() returns every row as an array.
// To look at the raw data while testing, add this on the next line: dd($posts);
$posts = $db->query("select * from posts")->fetchAll();

// banner.php prints this as the page title.
$heading = "Home";

// The view contains the HTML and can use the variables above.
require "views/index.view.php";
