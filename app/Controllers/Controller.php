<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Response;
use App\Core\View;

abstract class Controller
{
    /**
     * Render a view response.
     */
    protected function view(string $template, array $data = [], ?string $layout = null): Response
    {
        if ($layout === null) {
            $layout = str_starts_with($template, 'admin/') ? 'layouts/admin' : 'layouts/main';
        } elseif ($layout === '' || $layout === 'none' || $layout === 'blank') {
            $layout = null;
        }
        $html = View::render($template, $data, $layout);
        return Response::html($html);
    }

    /**
     * Return a JSON response.
     */
    protected function json(mixed $data, int $statusCode = 200, array $headers = []): Response
    {
        return Response::json($data, $statusCode, $headers);
    }

    /**
     * Redirect to another URL.
     */
    protected function redirect(string $url, int $statusCode = 302): Response
    {
        return Response::redirect($url, $statusCode);
    }
}
