<?php

declare(strict_types=1);

// echo "METHOD: " . $_SERVER["REQUEST_METHOD"];

use Src\Controller\ContactUsController;
use Src\Controller\UserController;
use Src\Controller\UserCredentialController;
use Src\DAO\ContactUsDAO;
use Src\Utils\ErrorHandler;
use Src\DAO\UserDAO;
use Src\Utils\Router;

require __DIR__ . "/bootstrap.php";

spl_autoload_register(function ($class) {
    // project-specific namespace prefix
    $prefix = 'Src\\';

    // base directory for the namespace prefix
    $base_dir = __DIR__ . '/src/';

    // does the class use the namespace prefix?
    if (str_starts_with($class, $prefix)) {
        // get the relative class name
        $relative_class = str_replace('\\', '/', substr($class, strlen($prefix)));

        // replace the namespace prefix with the base directory, replace namespace separators with directory separators in the relative class name
        $file = $base_dir . $relative_class . '.php';

        // if the file exists, require it
        if (file_exists($file)) {
            require $file;
        }
    }
});

set_exception_handler([ErrorHandler::class, 'handle_exception']);


header("Access-Control-Allow-Origin: http://localhost:5173");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, PATCH, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Access-Control-Allow-Credentials: true");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$request_method = $_SERVER["REQUEST_METHOD"];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri_arr = explode('/', trim($uri, '/'));

// All of our endpoints start with /api
// Everything else results in a 404 Not Found
if ($uri_arr[0] !== 'api') {
    http_response_code(404);
    header("Content-Type: text/html; charset=UTF-8");
    require_once __DIR__ . "/src/Utils/404.php";
    exit();
}

$resource = $uri_arr[1] ?? null;

// The id is, of course, optional and must be a number:
$id = (int)end($uri_arr) ?? null;

$criteria = $uri_arr[2] ?? null;

// switch ($resource) {
//     case 'users':
//         $dao = new UserDAO($db_connection);
//         if (in_array($criteria, ["login", "register", "forgot-password"], true)) {
//             $controller = new UserCredentialController($dao);
//             $controller->process_request($request_method, $criteria);
//             break;
//         }
//         $controller = new UserController($dao);
//         $controller->process_request($request_method, $id);
//         break;
//     case 'contact-us': // Might have exceptions
//         $dao = new ContactUsDAO($db_connection);
//         $controller = new ContactUsController($dao);
//         if ($criteria === "email" || $criteria === "name") {
//             $controller->process_request($request_method, $criteria);
//         } else if (gettype($id) === "integer" || $id === null) {
//             $controller->process_request($request_method, $id);
//         } else {
//             http_response_code(404);
//             header("Content-Type: text/html; charset=UTF-8");
//             require_once __DIR__ . "/src/Utils/404.php";
//             exit();
//         }

//         break;
//     case 'products':
//         // $controller = new ProductController($db_connection);
//         // $controller->process_request($request_method, $id);
//         break;
//     default:
//         http_response_code(404);
//         header("Content-Type: text/html; charset=UTF-8");
//         require_once __DIR__ . "/src/Utils/404.php";
//         break;
// }

require_once __DIR__ . "/src/Utils/Routes.php";
