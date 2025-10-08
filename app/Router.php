<?php
declare(strict_types=1);

final class Router
{
    /**
     * Visszaadja:
     *  - controller: string (pl. 'betoltophpneve' → BetoltoPhpNeveController)
     *  - params:     assoc tömb a /key/value párokból
     */
    public static function parse(string $requestUri, string $basePath = ''): array
    {
        // Query string lecsapása
        $path = parse_url($requestUri, PHP_URL_PATH) ?? '/';

        // Ha az app nem domain gyökérben fut, vágjuk le a basePath-t (pl. /app)
        if ($basePath && str_starts_with($path, $basePath)) {
            $path = substr($path, strlen($basePath));
        }

        $path = trim($path, '/');

        if ($path === '' || $path === false) {
            return ['controller' => 'landing', 'params' => []];
        }

        $segments = array_values(array_filter(explode('/', $path), 'strlen'));

        // Az első a "betoltophpneve" rész
        $controllerSlug = strtolower(preg_replace('~[^a-z0-9_-]+~i', '', $segments[0] ?? 'home'));
        if ($controllerSlug === '') {
            $controllerSlug = 'home';
        }

        // A maradékból párok: /key/value/key2/value2/...
        $params = [];
        $pairs  = array_slice($segments, 1);

        for ($i = 0; $i < count($pairs); $i += 2) {
            $k = $pairs[$i] ?? null;
            $v = $pairs[$i + 1] ?? null;

            if ($k === null) {
                break;
            }
            $key = preg_replace('~[^a-z0-9_-]+~i', '', $k);
            if ($key === '') {
                continue;
            }
            // Ha páratlan számú szegmens volt, az utolsót "id"/"value" néven is elfogadhatod:
            $params[$key] = $v !== null ? urldecode($v) : true; // ha nincs value, legyen true
        }

        return [
            'controller' => $controllerSlug,
            'params'     => $params,
        ];
    }

    /**
     * Slug → Controller osztálynév (BetoltoPhpNeveController)
     */
    public static function toControllerClass(string $slug): string
    {
        // kebab_case → PascalCase
        $parts = preg_split('~[-_]+~', $slug);
        $camel = implode('', array_map(fn($p) => ucfirst(strtolower($p)), $parts));
        return $camel . 'Controller';
    }
}
