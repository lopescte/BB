<?php
namespace Lopescte\BB\Auth;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Lopescte\BB\BBConfig;
use Lopescte\BB\BBCobranca;
use Lopescte\BB\Cache\BBTokenCache;

class BBClient
{
    private $clientId;
    private $clientSecret;
    private $scope;
    private $client;
    private $ambiente;
    private $token;
    private $cache;
    private $appKey;

    public function __construct(
        string $clientId,
        string $clientSecret,
        int $ambiente = BBConfig::AMBIENTE_SANDBOX,
        string $scope = 'cobrancas.boletos-info cobrancas.boletos-requisicao',
        ?BBTokenCache $cache = null,
        ?string $appKey = null
    ) {
        $this->clientId = $clientId;
        $this->clientSecret = $clientSecret;
        $this->scope = $scope;
        $this->ambiente = $ambiente;
        $cacheKey = hash('sha256', serialize([$ambiente, $clientId, $clientSecret, $scope, $appKey]));
        $this->cache = $cache ?? new BBTokenCache(sys_get_temp_dir() . '/bb_token_' . $cacheKey . '.json');
        $this->appKey = $appKey;

        $this->client = new Client([
            'base_uri' => BBConfig::getOauthUri($ambiente),
            'headers' => [
                'Content-Type' => 'application/x-www-form-urlencoded',
                'Authorization' => 'Basic ' . base64_encode("{$clientId}:{$clientSecret}")
            ]
        ]);
    }

    public function getToken(): string
    {
        try
        {
            // Verifica cache primeiro
            $cached = $this->cache->obterToken();
            if ($cached) {
                $this->token = $cached;
                return $this->token;
            }
    
            // Caso não tenha cache ou esteja expirado, autentica
            $response = $this->client->post('/oauth/token', [
                'form_params' => [
                    'grant_type' => 'client_credentials',
                    'scope' => $this->scope
                ]
            ]);
    
            $dados = json_decode((string) $response->getBody(), true);
            $this->token = $dados['access_token'] ?? throw new \RuntimeException('Token de acesso não retornado');
    
            $this->cache->salvarToken($this->token, $dados['expires_in'] ?? 300);
            return $this->token;
        }
        catch (RequestException $e) 
        {
    	    if ($e->hasResponse()) {
    	        $msg = NULL;
        		$errors = json_decode($e->getResponse()->getBody(), TRUE);
        		foreach($errors['erros'] as $error)
        		{
                    $msg .= ($error['mensagemComProvidencia']) ? $error['mensagemComProvidencia'] : $error['mensagem'];
                    $msg .= '<br>';
                }
                throw new \Exception($msg);
    	    }
    	    throw new \Exception($e->getMessage());
        }
    }

    public function criarCobranca(array $dados): array
    {
        try
        {
            if (!$this->token) {
                $this->getToken();
            }
    
            if (!$this->appKey) {
                throw new \RuntimeException('AppKey não foi definida para a chamada da API de cobrança.');
            }
    
            $cliente = new BBCobranca($this->token, $this->ambiente, $this->appKey);
    
            return $cliente->criarCobranca($dados);
        }
        catch (RequestException $e) 
        {
    	    if ($e->hasResponse()) {
    	        $msg = NULL;
        		$errors = json_decode($e->getResponse()->getBody(), TRUE);
        		foreach($errors['erros'] as $error)
        		{
                    $msg .= ($error['mensagemComProvidencia']) ? $error['mensagemComProvidencia'] : $error['mensagem'];
                    $msg .= '<br>';
                }
                throw new \Exception($msg);
    	    }
    	    throw new \Exception($e->getMessage());
        }
    }
    
    public function listarCobrancas(array $dados): array|null
    {
        try
        {
            if (!$this->token) {
                $this->getToken();
            }
    
            if (!$this->appKey) {
                throw new \RuntimeException('AppKey não foi definida para a chamada da API de cobrança.');
            }
    
            $cliente = new BBCobranca($this->token, $this->ambiente, $this->appKey);
    
            return $cliente->listarCobrancas($dados);
        }
        catch (RequestException $e) 
        {
    	    if ($e->hasResponse()) {
    	        $msg = NULL;
        		$errors = json_decode($e->getResponse()->getBody(), TRUE);
        		foreach($errors['erros'] as $error)
        		{
                    $msg .= ($error['mensagemComProvidencia']) ? $error['mensagemComProvidencia'] : $error['mensagem'];
                    $msg .= '<br>';
                }
                throw new \Exception($msg);
    	    }
    	    throw new \Exception($e->getMessage());
        }
    }
    
    public function consultarCobranca(string $id, string $convenio): array|null
    {
        try
        {
            if (!$this->token) {
                $this->getToken();
            }
    
            if (!$this->appKey) {
                throw new \RuntimeException('AppKey não foi definida para a chamada da API de cobrança.');
            }
    
            $cliente = new BBCobranca($this->token, $this->ambiente, $this->appKey);
    
            return $cliente->consultarCobranca($id, $convenio);
        }
        catch (RequestException $e) 
        {
    	    if ($e->hasResponse()) {
    	        $msg = NULL;
        		$errors = json_decode($e->getResponse()->getBody(), TRUE);
        		foreach($errors['erros'] as $error)
        		{
                    $msg .= ($error['mensagemComProvidencia']) ? $error['mensagemComProvidencia'] : $error['mensagem'];
                    $msg .= '<br>';
                }
                throw new \Exception($msg);
    	    }
    	    throw new \Exception($e->getMessage());
        }
    }
    
    public function baixarCobranca(string $id, string $convenio): array|null
    {
        try
        {
            if (!$this->token) {
                $this->getToken();
            }
    
            if (!$this->appKey) {
                throw new \RuntimeException('AppKey não foi definida para a chamada da API de cobrança.');
            }
    
            $cliente = new BBCobranca($this->token, $this->ambiente, $this->appKey);
    
            return $cliente->baixarCobranca($id, $convenio);
        }
        catch (RequestException $e) 
        {
    	    if ($e->hasResponse()) {
    	        $msg = NULL;
        		$errors = json_decode($e->getResponse()->getBody(), TRUE);
        		foreach($errors['erros'] as $error)
        		{
                    $msg .= ($error['mensagemComProvidencia']) ? $error['mensagemComProvidencia'] : $error['mensagem'];
                    $msg .= '<br>';
                }
                throw new \Exception($msg);
    	    }
    	    throw new \Exception($e->getMessage());
        }
    }
}
