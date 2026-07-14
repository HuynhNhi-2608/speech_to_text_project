<?php
class Router {
    private $routes = [];

    // Thêm một route vào hệ thống
    public function add($method, $route, $handler) {
        $this->routes[] = [
            'method' => $method,
            'route' => $route,
            'handler' => $handler
        ];
    }

    // Xử lý request hiện tại
    public function dispatch() {
        $url = isset($_GET['url']) ? '/' . rtrim($_GET['url'], '/') : '/';
        $method = $_SERVER['REQUEST_METHOD'];

        foreach ($this->routes as $route) {
            if ($route['method'] === $method && $route['route'] === $url) {
                // Tách Controller và Action (VD: LectureController@processAudio)
                $parts = explode('@', $route['handler']);
                $controllerName = $parts[0];
                $action = $parts[1];

                // Gọi file Controller tương ứng
                $controllerFile = __DIR__ . '/../app/Controllers/' . $controllerName . '.php';
                if (file_exists($controllerFile)) {
                    require_once $controllerFile;
                    $controller = new $controllerName();
                    $controller->$action();
                    return;
                }
            }
        }

        // Nếu không khớp route nào
        header("HTTP/1.0 404 Not Found");
        echo "404 - Không tìm thấy trang!";
    }
}
?>