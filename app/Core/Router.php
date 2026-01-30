<?php
namespace App\Core;

class Router {
    protected $routes = [];

    // =========================
    // Đăng ký route GET
    // =========================
    public function get($uri, $action) {
        $this->routes['GET'][$uri] = $action;
    }
// =========================
// Đăng ký route POST
// =========================
public function post($uri, $action) {
    $this->routes['POST'][$uri] = $action;
}

    // =========================
    // Xử lý request
    // =========================
    public function dispatch() {
        $method = $_SERVER['REQUEST_METHOD'];

        // 1. Lấy URI từ trình duyệt
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // 2. Xác định thư mục public (vd: /bds/public)
        $scriptName = dirname($_SERVER['SCRIPT_NAME']);

        // 3. Cắt bỏ phần thư mục public
        if (strpos($uri, $scriptName) === 0) {
            $uri = substr($uri, strlen($scriptName));
        }

        // 4. Chuẩn hoá URI: luôn có dạng /xxx
        $uri = '/' . trim($uri, '/');

        // =========================
        // A. MATCH ROUTE CÓ THAM SỐ
        // =========================
        if (isset($this->routes[$method])) {
            foreach ($this->routes[$method] as $route => $action) {

                // Chuyển /property/{slug} → regex
                $pattern = preg_replace('#\{[^/]+\}#', '([^/]+)', $route);
                $pattern = '#^' . $pattern . '$#';

                if (preg_match($pattern, $uri, $matches)) {
                    array_shift($matches); // bỏ phần match đầy đủ

                    [$controller, $methodAction] = explode('@', $action);
                    $controller = 'App\\Controllers\\' . $controller;

                    if (!class_exists($controller)) {
                        echo "Controller $controller không tồn tại";
                        return;
                    }

                    $instance = new $controller;
                    call_user_func_array([$instance, $methodAction], $matches);
                    return;
                }
            }
        }

        // =========================
        // B. MATCH ROUTE THƯỜNG
        // =========================
        if (isset($this->routes[$method][$uri])) {
            [$controller, $methodAction] = explode('@', $this->routes[$method][$uri]);
            $controller = 'App\\Controllers\\' . $controller;

            if (!class_exists($controller)) {
                echo "Controller $controller không tồn tại";
                return;
            }

            $instance = new $controller;
            $instance->$methodAction();
            return;
        }

        // =========================
        // C. KHÔNG MATCH → 404
        // =========================
        http_response_code(404);
        echo "404 Not Found - URI: " . htmlspecialchars($uri);
    }
}
