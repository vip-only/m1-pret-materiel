<?php
namespace App\Core;
class Request{
    public function methode(): string
    {
        return $_SERVER['REQUEST_METHOD'] ?? 'GET';
    }
    public function chemin(): string
    {
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $path = parse_url((string) $uri, PHP_URL_PATH);

        if (!is_string($path) || $path === '') {
            return '/';
        }

        $normalized = rtrim($path, '/');

        return $normalized === '' ? '/' : $normalized;
    }
    public function get(string $cle, ?string $defaut = null): ?string
    {
        return trim($this->extraire($_GET, $cle, $defaut));
    }

    public function post(string $cle, ?string $defaut = null): ?string
    {
        return trim($this->extraire($_POST, $cle, $defaut));
    }
    private function extraire(array $tableau, string $cle, ?string $defaut = null): ?string
    {
        return trim($tableau[$cle] ?? $defaut);
    }
}