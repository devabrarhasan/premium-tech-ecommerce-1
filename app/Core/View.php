<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;

class View
{
    /**
     * Render a view file with extracted variables and optional layout wrapping.
     */
    public static function render(string $template, array $data = [], ?string $layout = null): string
    {
        $templatePath = ROOT_PATH . '/resources/views/' . str_replace('.', '/', $template) . '.php';

        if (!file_exists($templatePath)) {
            throw new RuntimeException("View template not found: [{$template}] at {$templatePath}");
        }

        // Render template content
        $content = self::evaluateTemplate($templatePath, $data);

        // If layout is specified, wrap content within layout
        if ($layout !== null) {
            $layoutPath = ROOT_PATH . '/resources/views/' . str_replace('.', '/', $layout) . '.php';
            if (!file_exists($layoutPath)) {
                throw new RuntimeException("Layout template not found: [{$layout}] at {$layoutPath}");
            }
            $layoutData = array_merge($data, ['content' => $content, 'slot' => $content]);
            return self::evaluateTemplate($layoutPath, $layoutData);
        }

        return $content;
    }

    /**
     * Render a view partial.
     */
    public static function partial(string $partial, array $data = []): string
    {
        return self::render($partial, $data, null);
    }

    /**
     * Escape output safely.
     */
    public static function e(mixed $value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Generate CSRF hidden input field helper for views.
     */
    public static function csrfField(): string
    {
        return function_exists('csrf_field') ? csrf_field() : '';
    }

    /**
     * Alias for CSRF hidden input field helper.
     */
    public static function csrf(): string
    {
        return function_exists('csrf_field') ? csrf_field() : '';
    }

    /**
     * Evaluate a PHP template within an isolated scope.
     */
    private static function evaluateTemplate(string $filePath, array $data): string
    {
        extract($data, EXTR_SKIP);
        ob_start();

        try {
            include $filePath;
        } catch (\Throwable $e) {
            ob_end_clean();
            throw $e;
        }

        return (string) ob_get_clean();
    }
}
