<?php
class Request 
{
    public function getMethod(): string 
    {
        return $_SERVER['REQUEST_METHOD'];
    }

    public function getUri(): string 
    {
        $uri = $_SERVER['REQUEST_URI'];
        // Відсікаємо шлях до папки варіанту, залишаючи чистий маршрут
        $scriptPath = dirname($_SERVER['SCRIPT_NAME']);
        if (strpos($uri, $scriptPath) === 0) {
            $uri = substr($uri, strlen($scriptPath));
        }
        return '/' . trim(explode('?', $uri)[0], '/');
    }

    public function getParam(string $key, $default = null) 
    {
        return $_GET[$key] ?? $_POST[$key] ?? $default;
    }

    public function getAllGet(): array 
    {
        return $_GET;
    }

    public function getAllPost(): array 
    {
        return $_POST;
    }
}
