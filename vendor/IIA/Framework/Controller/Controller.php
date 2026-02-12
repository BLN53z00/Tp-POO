<?php

namespace IIA\Framework\Controller;

use IIA\Framework\Database\Database;

class Controller
{
    protected string $viewPath;
    protected string $template;
    private Database $database;

    protected function render(string $view, array $variables = []): void
    {
        ob_start(); // Start buffering the output
        extract($variables); // Convert array to variables
        require($this->viewPath . $view . '.html.php');
        $content = ob_get_clean(); // Store the output in a variable
        require($this->viewPath . $this->template . '.html.php');
    }

    public function getDatabase(): Database
    {
        return $this->database;
    }

    public function setDatabase(Database $database): void
    {
        $this->database = $database;
    }
}

//méthode redirect
protected function redirect(string $url): Response
{
    $response = new Response();
    $response->setStatusCode(302);
    header("Location: $url");
    return $response;
}

//flash message
public function addFlash(string $type, string $message): void
{
    $_SESSION['flashes'][$type][] = $message;
}

public function getFlashes(?string $type = null): array
{
    $flashes = $_SESSION['flashes'] ?? [];

    if ($type) {
        $messages = $flashes[$type] ?? [];
        unset($_SESSION['flashes'][$type]);
        return $messages;
    }

    unset($_SESSION['flashes']);
    return $flashes;
}
