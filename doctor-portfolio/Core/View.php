<?php

namespace Core;

class View
{
    public static function render(string $templatePath, array $params = []): void
    {
        $viewFile = __DIR__ . '/../app/Views/' . ltrim($templatePath, '/');
        if (substr($viewFile, -4) !== '.php') {
            $viewFile .= '.php';
        }
        extract($params, EXTR_SKIP);
        require $viewFile;
    }
}