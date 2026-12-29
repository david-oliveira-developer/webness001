<?php

namespace App\Service;

use Psr\Cache\CacheItemInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\Cache\CacheInterface;

class TesteService
{
    // private $httpClient;
    // public function __construct(HttpClientInterface $httpClient)
    // {
    //     $this->httpClient = $httpClient;
    // }

    public function __construct(
        private HttpClientInterface $httpClient,
        private CacheInterface $cache
        )
    {
        
    }

    public function getAcunha() {
        $peidorreiro = $this->cache->get('peidorreiro', function (CacheItemInterface $cacheItem) {
            $cacheItem->expiresAfter(60);
            $url = "https://davidbarreto.com.br/educacao/educacao.json";
            $html = $this->httpClient->request('GET', $url);
            $acunha = $html->toArray();
            return $acunha;
        });

        return $peidorreiro;
    }
}