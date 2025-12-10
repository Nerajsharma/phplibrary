<?php
namespace App\Services;
class Route{
    private static $routes=[];
    private static $controllerNamespace='App\Controllers\\';
    public static function add($url,$controller,$action,$method='GET',$middleware=[]){
        self::$routes[]=[
            'url'=>$url,
            'controller'=>$controller,
            'action'=>$action,
            'method'=>$method,
            'middleware'=>$middleware
        ];
    }
    public static function handle(){
        $requestURL = $_SERVER['REQUEST_URI'];
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        foreach (self::$routes as $route) {
            if ($route['url'] === $requestURL && $route['method'] === $requestMethod) {
                $controllerClass = self::$controllerNamespace . $route['controller'];
                $action = $route['action'];
                $controller = new $controllerClass();
                $controller->$action();
                return;
            }
        }
        echo "No route found for this URL and method.";
    }
}