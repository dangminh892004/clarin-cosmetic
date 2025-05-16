<?php

use Src\Controller\{BrandController, CategoryController, OrderController, ProductController, ReviewController, UserController, UserCredentialController};
use Src\Controller\ContactUsController;
use Src\DAO\{BrandDAO, CategoryDAO, ContactUsDAO, OrderDAO, ProductDAO, ReviewDAO, UserDAO};
use Src\Utils\Router;

require dirname(__DIR__, 2) . "/bootstrap.php";

global $db_connection;
$router = new Router();

$method = $_SERVER['REQUEST_METHOD'];
$uri = $_SERVER['REQUEST_URI'];

// Define routes
// User routes
$userDAO = new UserDAO($db_connection);
$userController = new UserController($userDAO);

$router->add("GET", "/users", fn() => $userController->getAll());
$router->add("GET", "/users/{id}", fn($id) => $userController->getById($id));
$router->add("POST", "/users", fn() => $userController->create());
$router->add("POST", "/users/password-confirmation", fn() => $userController->oldPasswordConfirmation());
$router->add("PATCH", "/users/{id}", fn($id) => $userController->patch($id));
$router->add("DELETE", "/users/{id}", fn($id) => $userController->delete($id));

$userCredentialController = new UserCredentialController($userDAO);
$router->add("POST", "/users/login", fn() => $userCredentialController->login());
$router->add("POST", "/users/register", fn() => $userCredentialController->register());
$router->add("POST", "/users/forgot-password", fn() => $userCredentialController->forgotPassword());
// $router->add("POST", "/users/verify-email", fn() => $userCredentialController->verifyEmail());



// Product routes
$productDAO = new ProductDAO($db_connection);
$productController = new ProductController($productDAO);
$router->add("GET", "/products", fn() => $productController->getAll());
$router->add("GET", "/products/active", fn() => $productController->getAllActive());
$router->add("GET", "/products/top-selling", fn() => $productController->getTopSelling());
$router->add("GET", "/products/{id}", fn($id) => $productController->getById($id));
$router->add("GET", "/products/category/{categoryId}", fn($categoryId) => $productController->getByCategory($categoryId));
$router->add("GET", "/products/brand/{brandId}", fn($brandId) => $productController->getByBrand($brandId));
$router->add("POST", "/products", fn() => $productController->create());
$router->add("PATCH", "/products/{id}", fn($id) => $productController->update($id));
$router->add("DELETE", "/products/{id}", fn($id) => $productController->delete($id));



// Category routes
$categoryDAO = new CategoryDAO($db_connection);
$categoryController = new CategoryController($categoryDAO);
$router->add("GET", "/categories", fn() => $categoryController->getAll());
$router->add("GET", "/categories/active", fn() => $categoryController->getAllActive());


$router->add("DELETE", "/categories/{id}", fn($id) => $categoryController->delete($id));

// Brand routes
$brandDAO = new BrandDAO($db_connection);
$brandController = new BrandController($brandDAO);
$router->add("GET", "/brands", fn() => $brandController->getAll());
$router->add("GET", "/brands/active", fn() => $brandController->getAllActive());

// // Order routes (Exception unhandled)
$orderDAO = new OrderDAO($db_connection);
$orderController = new OrderController($orderDAO);
$router->add("GET", "/orders", fn() => $orderController->getAll());


// Review routes
$reviewDAO = new ReviewDAO($db_connection);
$reviewController = new ReviewController($reviewDAO);
$router->add("GET", "/reviews", fn() => $reviewController->getAll());
$router->add("GET", "/reviews/rating", fn() => $reviewController->getRatingOfAllProducts());
$router->add("GET", "/reviews/rating/{pid}", fn($pid) => $reviewController->getRatingOfOneProduct($pid));

// Contact us routes
$contactUsDAO = new ContactUsDAO($db_connection);
$contactUsController = new ContactUsController($contactUsDAO);
$router->add("GET", "/contact-us", fn() => $contactUsController->getAll());
// $router->add("GET", "/contact-us/{id}", fn($id) => $contactUsController->getById($id));
$router->add("POST", "/contact-us", fn() => $contactUsController->create());

$router->dispatch($uri, $method);
