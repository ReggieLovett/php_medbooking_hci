<?php
/**
 * Read a private setting without keeping its value in the code.
 * Looks for an environment variable first, then config.local.php, then the default.
 */
function app_setting(string $key, string $default = ''): string {
    static $local = null;

    if ($local === null) {
        $file = __DIR__ . '/config.local.php';
        $loaded = is_file($file) ? require $file : [];
        $local = is_array($loaded) ? $loaded : [];
    }

    $fromEnv = getenv($key);
    if ($fromEnv !== false && $fromEnv !== '') {
        return $fromEnv;
    }

    return (string) ($local[$key] ?? $default);
}
