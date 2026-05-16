<?php

class Router {
    private static array $map = [
        'auth'      => 'AuthController',
        'seeker'    => 'SeekerController',
        'employer'  => 'EmployerController',
        'recruiter' => 'RecruiterController',
        'admin'     => 'AdminController',
    ];

    public static function dispatch(): void {
        $uri    = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
        // Strip base path (job-portal/) when running in a subdirectory
        $base   = trim(dirname($_SERVER['SCRIPT_NAME']), '/');
        if ($base && str_starts_with($uri, $base)) {
            $uri = ltrim(substr($uri, strlen($base)), '/');
        }

        $parts      = explode('/', $uri);
        $segment    = $parts[0] ?? '';
        $action     = $parts[1] ?? 'index';
        $param      = $parts[2] ?? null;

        $controllerName = self::$map[$segment] ?? 'AuthController';
        $method         = lcfirst(str_replace('-', '', ucwords($action, '-')));

        $controller = new $controllerName();
        if (method_exists($controller, $method)) {
            $controller->$method($param);
        } else {
            http_response_code(404);
            echo '404 Not Found';
        }
    }
}
