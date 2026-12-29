<?php

// ROUTER: matches the URL to the controller that handles it.

// Take only the path from the URL: "/about?id=5" becomes "/about".
$uri = parse_url($_SERVER['REQUEST_URI'])['path'];

// The list of pages: URL => controller file.
// To add a page, add a line here, then create its controller and view.
$routes = [
    '/' => 'controllers/index.php',
    '/about' => 'controllers/about.php',
    '/contact' => 'controllers/contact.php',
];

// Loads the matching controller, or shows the 404 page if the URL is not listed.
function routeToController($uri, $routes) {
    if (array_key_exists($uri, $routes)) {
        require $routes[$uri];
    } else {
        abort();
    }
}

// Shows an error page and stops. The default is 404 (page not found).
function abort($code = 404) {
    // Send the real status code to the browser and search engines.
    http_response_code($code);

    // The file name comes from the code: 404 loads views/404.php.
    require "views/{$code}.php";

    die();
}

// Everything above only prepares. This line starts the routing.
routeToController($uri, $routes);
