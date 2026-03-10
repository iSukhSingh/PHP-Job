<?php 
  

class Router {
    protected $routes = [];

    public function registerRoute($method, $uri, $controller) {
        $this->routes[] = [
            'method' => $method,
            'uri' => $uri,
            'controller' => $controller
        ];
        
    }
/**
 * load the error page
 */
public function error($httpCode = 404){
    http_response_code($httpCode);
    loadView("error/{$httpCode}");
    exit;

}

    /**
     * adding get routes
     * string uri 
     * string controlle
     * return void
     */
    public function get($uri, $controller) {
        $this->registerRoute('GET', $uri, $controller);
    }
    /**
     * adding get routes
     * string uri 
     * string controlle
     * return void
     */
    public function post($uri, $controller) {
        $this->registerRoute('POST', $uri, $controller);

    }
    /**
     * adding get routes
     * string uri 
     * string controlle
     * return void
     */
    public function put($uri, $controller) {
        $this->registerRoute('put', $uri, $controller);

    }
    /**
     * adding get routes
     * string uri 
     * string controlle
     * return void
     */
    public function delete($uri, $controller) {
        $this->registerRoute('delete', $uri, $controller);

    }

/**
 * route the request
 * 
 */
public function route($uri, $method) {
    foreach($this->routes as $route) {
        if($route['uri'] === $uri && $route['method'] === $method) {
            require basePath($route['controller']);
            return;
        }
    }
$this->error();
}
}