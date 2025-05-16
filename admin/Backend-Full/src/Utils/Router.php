<?php

namespace Src\Utils;

// class Router
// {
//     private array $routes = [];

//     public function add(string $method, string $path, callable $handler): void
//     {
//         $this->routes[] = [
//             'method' => strtoupper($method),
//             'path' => $this->parsePath($path),
//             'handler' => $handler,
//         ];
//     }

//     public function dispatch(string $uri, string $method): void
//     {
//         // Chuyển đổi URI thành đường dẫn tương đối
//         // Ví dụ: http://localhost:8000/api/users/1 -> /api/users/1
//         $uri = '/' . trim(parse_url($uri, PHP_URL_PATH), '/');

//         // Kiểm tra xem đường dẫn có bắt đầu bằng /api không
//         if (strpos($uri, '/api') !== 0) {
//             http_response_code(404);
//             header("Content-Type: text/html; charset=UTF-8");
//             require_once __DIR__ . "/404.php";
//             exit();
//         }

//         foreach ($this->routes as $route) {
//             if ($route['method'] !== strtoupper($method)) {
//                 continue;
//             }

//             $pattern = "@^" . preg_replace('/\\\{([^\/]+)\\\}/', '([^/]+)', preg_quote($route['path'], '@')) . "$@";

//             if (preg_match($pattern, $uri, $matches)) {
//                 array_shift($matches); // remove full match

//                 [$controller_name, $action] = explode('@', $route['controllerMethod']);
//                 $controller_class = "Src\\Controller\\" . $controller_name;

//                 if (!class_exists($controller_class)) {
//                     http_response_code(500);
//                     echo setUnescapedAndPrettyJsonFlags(["error" => "Controller '$controller_class' not found"]);
//                     return;
//                 }

//                 $controller = new $controller_class();

//                 if (!method_exists($controller, $action)) {
//                     http_response_code(500);
//                     echo setUnescapedAndPrettyJsonFlags(["error" => "Method '$action' not found in $controller_class"]);
//                     return;
//                 }

//                 // Gọi controller->action($param1, $param2,...)
//                 call_user_func_array([$controller, $action], $matches);
//                 return;
//             }
//         }

//         http_response_code(404);
//         echo setUnescapedAndPrettyJsonFlags(['error' => 'Route not found']);
//     }

//     private function parsePath(string $path): string
//     {
//         return '/' . trim($path, '/');
//     }
// }
class Router
{
    private array $routes = [];
    private $notFoundHandler;

    public function add(string $method, string $path, callable $handler): void
    {
        if (!in_array(strtoupper($method), ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'])) {
            http_response_code(405);
            header("Allow: GET, POST, PUT, PATCH, DELETE");
            echo setUnescapedAndPrettyJsonFlags([
                "message" => "Method not allowed. Allowed methods: GET, POST, PUT, PATCH, DELETE"
            ]);
            return;
        }

        if ($method !== "POST" && preg_match('/login|register|forgot-password/', $path)) {
            http_response_code(405);
            header("Content-Type: application/json; charset=UTF-8");
            header("Allow: POST");
            echo setUnescapedAndPrettyJsonFlags(["message" => "Method not allowed. Allowed methods: POST"]);
            exit;
        }

        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => $this->parsePath($path),
            'handler' => $handler,
        ];
    }

    public function setNotFoundHandler(callable $handler): void
    {
        $this->notFoundHandler = $handler;
    }

    public function dispatch(string $uri, string $method): void
    {
        // Chuyển đổi URI thành đường dẫn tương đối
        $uri = '/' . trim(parse_url($uri, PHP_URL_PATH), '/');

        // Kiểm tra xem đường dẫn có bắt đầu bằng /api không
        // Nếu có, loại bỏ /api khỏi đường dẫn
        // Nếu không, trả về lỗi 404
        if (str_starts_with($uri, '/api')) {
            $uri = substr($uri, 4);
            $uri = $uri === '' ? '/' : $uri;
        } else {
            http_response_code(404);
            header("Content-Type: text/html; charset=UTF-8");
            require_once __DIR__ . "/404.php";
            exit();
        }

        // Kiểm tra xem phương thức có hợp lệ không
        foreach ($this->routes as $route) {
            if ($route['method'] !== strtoupper($method)) {
                continue;
            }

            // Tạo regex pattern để match route
            // Chuyển đổi {param} thành regex pattern
            $pattern = "@^" . preg_replace('/\\\{([^\/]+)\\\}/', '([^/]+)', preg_quote($route['path'], '@')) . "$@";
            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches); // remove full match
                call_user_func_array($route['handler'], $matches);
                $this->log_to_file($this->routes);
                return;
            }
        }


        // Nếu không tìm thấy route
        // Kiểm tra xem có handler cho 404 không
        // Nếu có, gọi handler
        // Nếu không, trả về lỗi 404
        if ($this->notFoundHandler) {
            call_user_func($this->notFoundHandler);
        } else {
            http_response_code(404);
            header("Content-Type: text/html; charset=UTF-8");
            require_once __DIR__ . "/404.php";
        }
    }

    private function parsePath(string $path): string
    {
        return '/' . trim($path, '/');
    }

    public static function log_to_file(array $routes): void
    {
        $log_dir = dirname(__DIR__, 2) . '/routes';
        if (!is_dir($log_dir)) {
            mkdir($log_dir, 0777, true); // Tạo folder nếu chưa có
        }

        $log_file = "$log_dir/routes.json";
        file_put_contents($log_file, "");
        $log_entry = json_encode($routes, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        file_put_contents($log_file, $log_entry, FILE_APPEND);
    }
}


// class Router
// {
//     private array $routes = [];

//     // Thêm route mới
//     public function add(string $method, string $path, string $controllerMethod): void
//     {
//         $this->routes[] = [
//             'method' => strtoupper($method),
//             'path' => $this->normalizePath($path),
//             'controllerMethod' => $controllerMethod,
//         ];
//     }

//     // Xử lý request
//     public function dispatch(string $requestUri, string $requestMethod): void
//     {
//         $requestUri = $this->normalizePath(parse_url($requestUri, PHP_URL_PATH));
//         $requestMethod = strtoupper($requestMethod);

//         foreach ($this->routes as $route) {
//             // Kiểm tra method
//             if ($route['method'] !== $requestMethod) {
//                 continue;
//             }

//             // Tạo regex pattern để match route
//             $pattern = $this->buildRoutePattern($route['path']);

//             if (preg_match($pattern, $requestUri, $matches)) {
//                 array_shift($matches); // Bỏ phần tử đầu tiên (full match)

//                 // Tách controller và method
//                 [$controllerName, $methodName] = explode('@', $route['controllerMethod']);
//                 $controllerClass = "Src\\Controller\\" . $controllerName;

//                 // Kiểm tra và gọi controller
//                 $this->callController($controllerClass, $methodName, $matches);
//                 return;
//             }
//         }

//         // Không tìm thấy route
//         $this->sendJsonResponse(404, ['error' => 'Route not found']);
//     }

//     private function normalizePath(string $path): string
//     {
//         return '/' . trim($path, '/');
//     }

//     private function buildRoutePattern(string $path): string
//     {
//         // Chuyển đổi {param} thành regex pattern
//         return '@^' . preg_replace('/\{([^\/]+)\}/', '([^/]+)', preg_quote($path, '@')) . '$@';
//     }

//     private function callController(string $controllerClass, string $methodName, array $params): void
//     {
//         if (!class_exists($controllerClass)) {
//             $this->sendJsonResponse(500, ['error' => "Controller $controllerClass not found"]);
//             return;
//         }

//         if (!method_exists($controllerClass, $methodName)) {
//             $this->sendJsonResponse(500, ['error' => "Method $methodName not found in $controllerClass"]);
//             return;
//         }

//         $controller = new $controllerClass();
//         call_user_func_array([$controller, $methodName], $params);
//     }

//     private function sendJsonResponse(int $statusCode, array $data): void
//     {
//         http_response_code($statusCode);
//         header('Content-Type: application/json');
//         echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
//     }
// }
