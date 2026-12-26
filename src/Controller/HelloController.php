<?php

namespace App\Controller;

// use Symfony\Component\Routing\Annotation\Route;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use function Symfony\Component\String\u;

class HelloController extends AbstractController

{
    // #[Route('/')]
    // public function index(): Response
    // {
    //     return new Response('Seu gay de pantufa!');
    // }

    #[Route('/julita')]
    public function julita(): Response
    {

        $users = [
            ['name' => 'Fabíola Fidelis', 'vontade' => 'Chupar essa buceta rosinha'],
            ['name' => 'Vanessa Cavalcante', 'vontade' => 'Meter a macaxeira só pela tesa'],
            ['name' => 'Joyce Cris', 'vontade' => 'Comer aquele cu no pelo só de vingança'],
        ];

        // dump($users);
        // exit;

        return $this->render('hello/hello.html.twig', [
            'title' => 'Meu CU',
            'users' => $users,
        ]);
    }
    
    #[Route('/tanga')]
    public function tanga(): Response
    {
        return new Response('Seu gay de tanga!');
    }

    #[Route('/zumira')]
    public function zumira(): Response
    {
        return new Response('Dá-lhe,Zumira!');
    }

    // #[Route('/peia')]
    // public function peia(): Response
    // {
    //     return new Response('Toma minha peia, murrinha!');
    // }

    #[Route('/tranca')]
    public function tranca(): Response
    {
        return new Response('Tranca rua, chega!');
    }

    #[Route('/jaca')]
    public function jaca(): Response
    {
        return new Response('Chupa essa jaca!');
    }

    #[Route('/tetas')]
    public function tetas(): Response
    {
        return new Response('Mama minha tetinha, otário!');
    }

    #[Route('/tumbalacatumba')]
    public function tumbalacatumba(): Response
    {
        return new Response('Tumbalacatumba tumba tá!');
    }

    #[Route('/coringa/{slug}')]
    public function rotaCoringa(?string $slug = null): Response
    {
        $novoSlug = str_replace('-', ' ', $slug ?? '');
        $novoSlug = u($novoSlug)->title(true);
        return new Response('Pode se chegar, ' . $novoSlug);
    }
}