<?php
class Router 
{
    private array $routes = [
        '/' => 'IndexController',
        '/guestbook' => 'GuestbookController',
        '/upload' => 'UploadController',
        '/folder' => 'FolderController',
        '/recipe' => 'RecipeController', // Для CRUD Піци (в демо це Рецепти)
        '/auth' => 'AuthController',
        '/settings' => 'SettingsController'
    ];

    public function resolve(Request $request): string 
    {
        $uri = $request->getUri();
        return $this->routes[$uri] ?? 'IndexController';
    }
}
