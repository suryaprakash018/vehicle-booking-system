<?php
declare(strict_types=1);

const ROOT_PATH = __DIR__;

spl_autoload_register(static function (string $className): void {
    $prefix = 'App\\';

    if (!str_starts_with($className, $prefix)) {
        return;
    }

    $relativeClass = substr($className, strlen($prefix));
    $filePath = ROOT_PATH . '/app/' . str_replace('\\', '/', $relativeClass) . '.php';

    if (is_file($filePath)) {
        require_once $filePath;
    }
});

$appConfig = require ROOT_PATH . '/config/app.php';
$appConfig['base_url'] = detect_base_url(ROOT_PATH);

date_default_timezone_set((string) ($appConfig['timezone'] ?? 'Asia/Kolkata'));

$dbConfig = require ROOT_PATH . '/config/database.php';
$routes = array_merge(
    require ROOT_PATH . '/routes/web.php',
    require ROOT_PATH . '/routes/admin.php'
);

require_once ROOT_PATH . '/app/Core/helpers.php';

$app = new App\Core\Application($appConfig, $dbConfig, $routes);
$GLOBALS['appInstance'] = $app;

return $app;

function detect_base_url(string $rootPath): string
{
    $documentRoot = $_SERVER['DOCUMENT_ROOT'] ?? '';

    if ($documentRoot === '') {
        return '';
    }

    $normalizedRoot = str_replace('\\', '/', (string) realpath($rootPath));
    $normalizedDocumentRoot = str_replace('\\', '/', (string) realpath($documentRoot));

    if ($normalizedRoot === '' || $normalizedDocumentRoot === '' || !str_starts_with($normalizedRoot, $normalizedDocumentRoot)) {
        return '';
    }

    $baseUrl = substr($normalizedRoot, strlen($normalizedDocumentRoot));
    $baseUrl = '/' . trim((string) $baseUrl, '/');

    return $baseUrl === '/' ? '' : $baseUrl;
}
