<?php
declare(strict_types=1);

namespace App\Core;

class View
{
    private static array $globals = [];

    public static function init(array $globals = []): void
    {
        self::$globals = $globals;
    }

    public static function render(string $view, array $data = []): void
    {
        extract(self::$globals);
        extract($data);

        $viewFile = __DIR__ . '/../../views/' . $view . '.php';
        if (!file_exists($viewFile)) {
            http_response_code(500);
            echo "View not found.";
            return;
        }

        require $viewFile;
    }

    public static function partial(string $partial, array $data = []): void
    {
        extract(self::$globals);
        extract($data);

        $file = __DIR__ . '/../../views/partials/' . $partial . '.php';
        if (file_exists($file)) {
            require $file;
        }
    }
}
