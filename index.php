<?php

session_start();

require_once 'controllers/BookController.php';
require_once 'controllers/HomeController.php';
require_once 'controllers/AuthController.php';

$server = $_SERVER["REQUEST_URI"];

if ($server == "/") {
    HomeController::index();
    exit;
}

if ($server == "/dashboard") {
    HomeController::home();
    exit;
}

if ($server == "/book") {
    BookController::index();
    exit;
}

if ($server == "/create-book") {
    if ($_SERVER["REQUEST_METHOD"] == "GET") {
        BookController::create();
    } else {
        BookController::store();
    }
    exit;
}

if (strpos($server, '/update-book/') === 0) {
    $parts = explode('/', $server);
    $id = end($parts);
    
    if (is_numeric($id)) {
        if ($_SERVER["REQUEST_METHOD"] == "GET") {
            BookController::edit($id);
        } else {
            BookController::update($id);
        }
        exit;
    }
}


if (strpos($server, '/delete-book/') === 0) {
    $parts = explode('/', $server);
    $id = end($parts);
    
    if (is_numeric($id)) {
        BookController::destroy($id);
        exit;
    }
}

if ($server == "/create-member") {
    $method = $_SERVER["REQUEST_METHOD"];

    if ($method == "GET") {
        AuthController::register();
    } else {
        AuthController::store();
    }
    exit;
}

if ($server == "/logout") {
    AuthController::destroy();
    exit;
}

if ($server == "/auth") {
    $method = $_SERVER["REQUEST_METHOD"];

    if ($method == "GET") {
        AuthController::index();
    } else {
        AuthController::auth();
    }
    exit;
}


http_response_code(404);
echo "Page not found";
exit;