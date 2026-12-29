<?php

// ENTRY POINT: the browser request starts here, and this file loads the rest.

// Helper functions: dd() and urlIs().
require 'functions.php';

// The router chooses which page to show, based on the URL.
// Each controller loads what its page needs. For example, the Home
// controller (controllers/index.php) connects to the database.
require 'router.php';
