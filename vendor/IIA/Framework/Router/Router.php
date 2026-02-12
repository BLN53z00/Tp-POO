<?php

namespace IIA\Framework\Router;

class Router
{
    /** @var Route[] */
    private array $routes = [];

    public function addRoute(Route $route): void
    {
        $this->routes[] = $route;
    }

    public function get(string $path, string $controller, string $method): void
    {
        $this->addRoute(new Route($path, $controller, $method, 'GET'));
    }

    public function post(string $path, string $controller, string $method): void
    {
        $this->addRoute(new Route($path, $controller, $method, 'POST'));
    }

    private function callController(Route $route): void
    {
        $controllerName = $route->getController();
        $methodName = $route->getMethod();

        if (!class_exists($controllerName)) {
            throw new \Exception("Le contrôleur $controllerName n'existe pas");
        }

        $controller = new $controllerName();

        if (!method_exists($controller, $methodName)) {
            throw new \Exception("La méthode $methodName n'existe pas");
        }

        $controller->$methodName();
    }

    public function dispatch(string $uri, string $httpMethod): void
    {
        foreach ($this->routes as $route) {
            if ($route->matches($uri, $httpMethod)) {
                $this->callController($route);
                return;
            }
        }
    }
}

//Personaliser 404
return new Response('Page non trouvée.', 404);

protected function render(string $view, array $data = []): Response
{
    $viewPath = "../views/$view.php";

    if (!file_exists($viewPath)) {
        return new Response("La vue $view n'existe pas.", 500);
    }

    extract($data);
    ob_start();
    require $viewPath;
    $content = ob_get_clean();

    return new Response($content, 200);
}