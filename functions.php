<?php

// HELPER FUNCTIONS: small functions used across the project.

// "Dump and die": prints a value, then stops the script. Use it for debugging.
function dd($value)
{
    // <pre> keeps the line breaks, so the output is easy to read.
    echo "<pre>";
    var_dump($value);
    echo "</pre>";

    // Nothing after this line runs.
    die();
}

// Returns true when the visitor is on the given URL.
// nav.php uses it to highlight the current page's link.
function urlIs($value) {
    return $_SERVER['REQUEST_URI'] === $value;
}
