<?php
namespace Lopescte\BB;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

class BBCobranca
{
    private $token;
    private $ambiente;
    private $client;
    private $appKey;

    private function requestError(RequestException $exception): \Exception
    {
        if (!$exception->hasResponse()) {
            return new \Exception($exception->getMessage(), (int) $exception->getCode(), $exception);
        }

        $response = $exception->getResponse();
        $body = trim((string) $response->getBody());
        $data = json_decode($body, true);
        $messages = [];

        if (is_array($data)) {
            foreach ((array) ($data['erros'] ?? []) as $error) {
                if (!is_array($error)) {
                    continue;
                }
                foreach (['mensagem', 'providencia'] as $field) {
                    if (is_string($error[$field] ?? null) && trim($error[$field]) !== '') {
                        $messages[] = trim($error[$field]);
                    }
                }
            }
            foreach ((array) ($data['errors'] ?? []) as $error) {
                if (!is_array($error)) {
                    $messages[] = (string) $error;
                    continue;
                }
                $message = $error['messageAndAction'] ?? $error['mensagem'] ?? $error['message'] ?? $error['detail'] ?? null;
                $code = $error['code'] ?? $error['codigo'] ?? null;
                if ($message) {
                    $messages[] = ($code ? "Código {$code} - " : '') . $message;
                }
            }

            $message = $data['messageAndAction'] ?? $data['mensagem'] ?? $data['message'] ?? $data['detail'] ?? $data['error_description'] ?? null;
            $code = $data['code'] ?? $data['codigo'] ?? $data['error'] ?? null;
            if (is_string($message) && $message !== '') {
                $messages[] = ($code && is_scalar($code) ? "Código {$code} - " : '') . $message;
            } elseif (is_string($data['error'] ?? null)) {
                $messages[] = $data['error'];
            }
        }

        if (!$messages && $body !== '' && json_last_error() !== JSON_ERROR_NONE) {
            $messages[] = $body;
        }
        if (!$messages) {
            $messages[] = 'O Banco do Brasil retornou HTTP ' . $response->getStatusCode() . ' sem detalhar o erro.';
        }

        return new \Exception(implode(' ', array_unique($messages)), $response->getStatusCode(), $exception);
    }

    public function __construct(string $token, int $ambiente = BBConfig::AMBIENTE_PRODUCAO, string $appKey = '')
    {
        $this->token = $token;
        $this->ambiente = $ambiente;
        $this->appKey = $appKey;

        $this->client = new Client([
            'base_uri' => BBConfig::getCobrancaUri($ambiente),
            'headers' => [
                'Accept' => 'application/json',
                'Authorization' => "Bearer {$this->token}",
                'Content-Type'  => 'application/json'
            ],
            'debug' => false
        ]);
    }
    
    /**
     *
     *
     **/
    public function criarCobranca(array $dados): array
    {
        try {
            $parametroAppKey = $this->ambiente === BBConfig::AMBIENTE_SANDBOX
                ? 'gw-dev-app-key'
                : 'gw-app-key';
    
            $response = $this->client->post("/cobrancas/v2/boletos?{$parametroAppKey}={$this->appKey}", [
                'json' => $dados
            ]);
            
            return json_decode((string) $response->getBody(), true);
        } catch (RequestException $e) {
            throw $this->requestError($e);
        }
    }
    
    /**
     *
     *
     **/
    public function listarCobrancas(array $dados): array|null
    {
        try {
            $parametroAppKey = $this->ambiente === BBConfig::AMBIENTE_SANDBOX
                ? 'gw-dev-app-key'
                : 'gw-app-key';
    
            $dados[$parametroAppKey] = $this->appKey;
            $response = $this->client->get("/cobrancas/v2/boletos", [
                'query' => $dados
            ]);
            return json_decode((string) $response->getBody(), true);
        } catch (RequestException $e) {
            throw $this->requestError($e);
        }
    }
    
    /**
     *
     *
     **/
    public function consultarCobranca(string $id, string $convenio): array|null
    {
        try {
            $parametroAppKey = $this->ambiente === BBConfig::AMBIENTE_SANDBOX
                ? 'gw-dev-app-key'
                : 'gw-app-key';
    
            $dados[$parametroAppKey] = $this->appKey;
            $dados['numeroConvenio'] = $convenio;
            $response = $this->client->get("/cobrancas/v2/boletos/{$id}", [
                'query' => $dados
            ]);
            return json_decode((string) $response->getBody(), true);
        } catch (RequestException $e) {
            throw $this->requestError($e);
        }
    }
    
    /**
     *
     *
     **/
    public function baixarCobranca(string $id, string $convenio): array|null
    {
        try {
            $parametroAppKey = $this->ambiente === BBConfig::AMBIENTE_SANDBOX
                ? 'gw-dev-app-key'
                : 'gw-app-key';
    
            $response = $this->client->post("/cobrancas/v2/boletos/{$id}/baixar?{$parametroAppKey}={$this->appKey}", [
                'json' => ['numeroConvenio' => (int) $convenio]
            ]);
            return json_decode((string) $response->getBody(), true);
        } catch (RequestException $e) {
            throw $this->requestError($e);
        }
    }
}
