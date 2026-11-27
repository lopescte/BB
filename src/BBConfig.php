<?php
namespace Lopescte\BB;

class BBConfig
{
    public const AMBIENTE_PRODUCAO = 1;
    public const AMBIENTE_SANDBOX = 2;

    public static function getBaseUri(int $ambiente): string
    {
        return $ambiente === self::AMBIENTE_SANDBOX
            ? 'https://api.sandbox.bb.com.br'
            : 'https://api.bb.com.br';
    }

    public static function getOauthUri(int $ambiente): string
    {
        return $ambiente === self::AMBIENTE_SANDBOX
            ? 'https://oauth.sandbox.bb.com.br'
            : 'https://oauth.bb.com.br';
    }
    
    public static function getCobrancaUri(int $ambiente): string
    {
        return $ambiente === self::AMBIENTE_SANDBOX
            ? 'https://api.hm.bb.com.br'
            : 'https://api.bb.com.br';
    }
}
