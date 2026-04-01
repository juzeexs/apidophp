<?php

// =============================================================
//  app/core/Router.php  –  Roteador HTTP simples
// =============================================================

class Router
{
    private array $routes = [];

    // Registra uma rota: método HTTP + URI pattern
    public function add(string $method, string $pattern, callable $handler): void
    {
        $this->routes[] = [
            'method'  => strtoupper($method),
            'pattern' => $this->buildRegex($pattern),
            'handler' => $handler,
        ];
    }

    // Atalhos semânticos
    public function get(string $pattern, callable $handler): void    { $this->add('GET',    $pattern, $handler); }
    public function post(string $pattern, callable $handler): void   { $this->add('POST',   $pattern, $handler); }
    public function put(string $pattern, callable $handler): void    { $this->add('PUT',    $pattern, $handler); }
    public function delete(string $pattern, callable $handler): void { $this->add('DELETE', $pattern, $handler); }

    // Despacha a requisição atual
    public function dispatch(): void
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD']);
        $uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $uri    = '/' . trim($uri, '/');

        // Preflight CORS já respondido pelo .htaccess, mas garantia extra
        if ($method === 'OPTIONS') {
            http_response_code(200);
            exit;
        }

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) continue;

            if (preg_match($route['pattern'], $uri, $matches)) {
                // Remove o match completo, mantém só grupos nomeados
                $params = array_filter(
                    $matches,
                    fn($k) => !is_int($k),
                    ARRAY_FILTER_USE_KEY
                );
                call_user_func($route['handler'], $params);
                return;
            }
        }

        // Nenhuma rota encontrada
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'Rota não encontrada.']);
    }

    // Converte /perfil/:id  →  regex com grupo nomeado (?P<id>[^/]+)
    private function buildRegex(string $pattern): string
    {
        $regex = preg_replace('/:([a-zA-Z_][a-zA-Z0-9_]*)/', '(?P<$1>[^/]+)', $pattern);
        return '#^' . $regex . '$#';
    }
}
