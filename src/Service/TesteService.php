<?php

namespace App\Service;

use Psr\Cache\CacheItemInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\Cache\CacheInterface;
// use Symfony\Component\DependencyInjection\Attribute\Autowire;

class TesteService
{
    // private $httpClient;
    // public function __construct(HttpClientInterface $httpClient)
    // {
    //     $this->httpClient = $httpClient;
    // }

    public function __construct(
        private HttpClientInterface $httpClient,
        private CacheInterface $cache,
        // #[Autowire('%kernel.debug%')]
        private bool $isDebug,
        )
    {
        
    }

    public function getAcunha() {
        // dd($this->isDebug);
        
        $peidorreiro = $this->cache->get('peidorreiro', function (CacheItemInterface $cacheItem) {
            $cacheItem->expiresAfter($this->isDebug ? 5 : 60);

            // if($this->isDebug) {
            //     $cacheItem->expiresAfter(5);
            // } else {
            //     $cacheItem->expiresAfter(60);
            // }

            // $cacheItem->expiresAfter(60);

            $url = "https://davidbarreto.com.br/educacao/educacao.json";
            $html = $this->httpClient->request('GET', $url);
            $acunha = $html->toArray();
            return $acunha;
        });

        return $peidorreiro;
    }
}