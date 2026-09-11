<?php

declare(strict_types=1);

namespace App\Core\Middleware;

use App\Core\Request;
use Closure;
use RuntimeException;

class Pipeline
{
    private array $middleware = [];

    /**
     * Pass an array of middleware class names or instances.
     */
    public function through(array $middleware): self
    {
        $this->middleware = $middleware;
        return $this;
    }

    /**
     * Run the pipeline with a final destination closure.
     */
    public function then(Request $request, Closure $destination): mixed
    {
        $pipeline = array_reduce(
            array_reverse($this->middleware),
            function ($next, $pipe) {
                return function (Request $req) use ($next, $pipe) {
                    if (is_string($pipe)) {
                        if (!class_exists($pipe)) {
                            throw new RuntimeException("Middleware class not found: [{$pipe}]");
                        }
                        $instance = new $pipe();
                        if (!$instance instanceof MiddlewareInterface) {
                            throw new RuntimeException("Class [{$pipe}] must implement MiddlewareInterface");
                        }
                        return $instance->handle($req, $next);
                    }

                    if ($pipe instanceof MiddlewareInterface) {
                        return $pipe->handle($req, $next);
                    }

                    if (is_callable($pipe)) {
                        return $pipe($req, $next);
                    }

                    throw new RuntimeException("Invalid middleware supplied in pipeline");
                };
            },
            $destination
        );

        return $pipeline($request);
    }
}
