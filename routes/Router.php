<?php
if (!defined('BASEPATH')) {
    die('you dont defined BASEPATH');
}

class Router
{
    private $request;
    private $supportedHttpMethods = array(
        "GET",
        "POST"
    );

    function __construct(IRequest $request)
    {
        $this->request = $request;
    }

    function __call($name, $args)
    {
        list($route, $method) = $args;

        if (!in_array(strtoupper($name), $this->supportedHttpMethods)) {
            $this->invalidMethodHandler();
        }

        $this->{strtolower($name)}[$this->formatRoute($route)] = $method;
    }

    /**
     * Removes trailing forward slashes from the right of the route.
     * @param route (string)
     */
    private function formatRoute($route)
    {
        $result = rtrim($route, '/');

        if ($result === '') {
            return '/';
        }
        elseif ($result==='/admin'){
            return $result.'/';
        }
        return $result;
    }

    /**
     * Removes trailing forward slashes from the right of the route.
     * @param route (string)
     */
    private function formatCommingRoute($route)
    {
        $route=parse_url($route)['path'];
        $result = rtrim($route, '/');
        $result = str_replace(BASEPATH, '', $result);
        if ($result === '') {
            return '/';
        }
        elseif ($result==='/admin'){
            return $result.'/';
        }

        return $result;
    }

    private function invalidMethodHandler()
    {
        header("{$this->request->serverProtocol} 405 Method Not Allowed");
    }

    private function defaultRequestHandler()
    {
        header("{$this->request->serverProtocol} 404 Not Found");
    }

    /**
     * Resolves a route
     */
    function resolve()
    {
        $methodDictionary = $this->{strtolower($this->request->requestMethod)};
        $formatedRoute = $this->formatCommingRoute($this->request->requestUri);

        if (!isset($methodDictionary[$formatedRoute])) $formatedRoute = '/notfound';
        $method = $methodDictionary[$formatedRoute];

        if (is_null($method)) {
            $this->defaultRequestHandler();
            return;
        }

        echo call_user_func_array($method, array($this->request));
    }

    function __destruct()
    {
        $this->resolve();
    }
}