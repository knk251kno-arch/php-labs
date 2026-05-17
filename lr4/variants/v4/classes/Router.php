<?php
class Router 
{
    private array $routes = [
        '/' => 'IndexController',
        '/regform' => 'RegformController',
        '/reqview' => 'ReqviewController',
        '/settings' => 'SettingsController'
    ];

    public function resolve(Request $request): string 
    {
        $uri = $request->getUri();
        return $this->routes[$uri] ?? 'IndexController';
    }
}
