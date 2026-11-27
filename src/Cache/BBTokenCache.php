<?php
namespace Lopescte\BB\Cache;

class BBTokenCache
{
    private $path;

    public function __construct(?string $path = null)
    {
        $this->path = $path ?? sys_get_temp_dir() . '/bb_token_cache.json';
    }

    public function salvarToken(string $token, int $expiresIn): void
    {
        $data = [
            'access_token' => $token,
            'expires_at' => time() + $expiresIn - 60 // margem de 1 minuto
        ];

        file_put_contents($this->path, json_encode($data));
    }

    public function obterToken(): ?string
    {
        if (!file_exists($this->path)) {
            return null;
        }

        $data = json_decode(file_get_contents($this->path), true);
        if (isset($data['access_token'], $data['expires_at']) && $data['expires_at'] > time()) {
            return $data['access_token'];
        }

        return null;
    }
}

