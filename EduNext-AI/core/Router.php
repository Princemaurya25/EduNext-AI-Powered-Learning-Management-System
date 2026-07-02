<?php

class Router {
    private $routes = [];

    /**
     * Register a GET route
     */
    public function get($path, $handler) {
        $this->routes['GET'][$this->formatPath($path)] = $handler;
    }

    /**
     * Register a POST route
     */
    public function post($path, $handler) {
        $this->routes['POST'][$this->formatPath($path)] = $handler;
    }

    /**
     * Dispatches the incoming request
     */
    public function dispatch($uri, $method) {
        $uri = $this->formatPath(parse_url($uri, PHP_URL_PATH));
        
        // Remove project subfolder prefix if present in local setups
        // Example: /EduNext-AI/dashboard -> /dashboard
        $subfolder = '/EduNext-AI';
        if (strpos($uri, $subfolder) === 0) {
            $uri = substr($uri, strlen($subfolder));
        }
        $uri = $this->formatPath($uri);

        if (isset($this->routes[$method][$uri])) {
            $handler = $this->routes[$method][$uri];
            $this->executeHandler($handler);
            return;
        }

        // Check for parameterized routes (e.g. /course/view/{id} or /quiz/take/{id})
        foreach ($this->routes[$method] ?? [] as $route => $handler) {
            $pattern = preg_replace('/\{[a-zA-Z0-9_]+\}/', '([a-zA-Z0-9_]+)', $route);
            $pattern = '@^' . $pattern . '$@';
            
            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches); // Remove full match
                $this->executeHandler($handler, $matches);
                return;
            }
        }

        // Route not found
        http_response_code(404);
        require_once dirname(__DIR__) . '/views/error.php';
    }

    private function formatPath($path) {
        return '/' . trim($path, '/');
    }

    private function executeHandler($handler, $params = []) {
        if (is_callable($handler)) {
            call_user_func_array($handler, $params);
            return;
        }

        if (is_string($handler)) {
            list($controllerName, $action) = explode('@', $handler);
            
            $controllerFile = dirname(__DIR__) . '/controllers/' . $controllerName . '.php';
            if (file_exists($controllerFile)) {
                require_once $controllerFile;
                
                if (class_exists($controllerName)) {
                    $controllerInstance = new $controllerName();
                    
                    if (method_exists($controllerInstance, $action)) {
                        call_user_func_array([$controllerInstance, $action], $params);
                        return;
                    }
                }
            }
        }

        // Execution failed
        http_response_code(500);
        die("Invalid route handler: " . print_r($handler, true));
    }
}
?>
