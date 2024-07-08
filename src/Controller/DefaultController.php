<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Routing\Route as RouteType;
use Symfony\Component\Routing\RouterInterface;

class DefaultController extends AppController
{
    private array $unauthorized = [
        'error_controller',
        'App/Controller/DefaultController',
        'api_platform.action.documentation',
        'api_platform.action.not_exposed',
        'api_platform.action.entrypoint',
        'api_platform.jsonld.action.context',
        'api_platform.action.placeholder', 'Default',
    ];
    #[Route('/', name: 'app_documentation')]
    public function index(RouterInterface $router): JsonResponse
    {
        $collection = $router->getRouteCollection();
        $allRoutes = $collection->all();
        $routes = [];
        foreach ($allRoutes as $params) {
            $defaults = $params->getDefaults();
            if (isset($defaults['_controller'])) {
                $controllerAction = explode(':', $defaults['_controller']);
                $controller = $controllerAction[0];
                if (! in_array($controller, $this->unauthorized)) {
                    $controllerCensored = $this->cleanRoute($controller);
                    $routes[$controllerCensored][] = $this->getDoc($params);
                }
            }
        }
        return $this->json($routes);
    }

    private function cleanRoute(string $controller): string
    {
        $length = count(explode('\\', $controller)) - 1;
        $controllerCensored = explode('\\', $controller)[$length];
        $controllerCensored = str_replace('Api', '', $controllerCensored);
        return str_replace('Controller', '', $controllerCensored);
    }

    private function getDoc(RouteType $params): array
    {
        $infos = [
            'path' => $params->getPath(),
        ];
        if ($params->getMethods()) {
            $infos['method'] = $params->getMethods();
        }
        if ($params->getOption('params')) {
            $infos['params'] = $params->getOption('params');
        }
        if ($params->getOption('security')) {
            $infos['security'] = $params->getOption('security');
        }
        if ($params->getOption('data')) {
            $infos['data'] = $params->getOption('data');
        }
        if ($params->getOption('description')) {
            $infos['description'] = $params->getOption('description');
        }
        return $infos;
    }
}
