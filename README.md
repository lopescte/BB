# lopescte/bb-api-php

Integração PHP com a API de cobrança do Banco do Brasil usando Guzzle.

## Instalação

```bash
composer require lopescte/bb-api-php
```

## Autenticação

```php
use Lopescte\BB\Auth\BBClient;
use Lopescte\BB\BBConfig;

$bb = new BBClient(
    'seu_client_id',
    'seu_client_secret',
    BBConfig::AMBIENTE_SANDBOX,
    appKey: 'sua_app_key'
);
```

## Criar Cobrança

```php
$resposta = $bb->criarCobranca([
    'numeroConvenio' => 1234567,
    'numeroCarteira' => 17,
    'numeroVariacaoCarteira' => 35,
    'codigoModalidade' => 1,
    'dataEmissao' => '2025-05-27',
    'dataVencimento' => '2025-06-15',
    'valorOriginal' => 100.00,
    'numeroTituloCliente' => '123456789012',
]);
```

## Testes

```bash
vendor/bin/phpunit
```
