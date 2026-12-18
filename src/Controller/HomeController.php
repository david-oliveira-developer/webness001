<?php

namespace App\Controller;

// use Symfony\Component\Routing\Annotation\Route;

// use App\Service\StringManipulationService;

use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController

{
    #[Route('/', name: 'app_webness_home')]
    public function index(): Response
    {
        $murrinha = 'Murrinha';
        // dd($slug);
        // dump($slug);
        return $this->render('home/home.html.twig', [
            'title' => 'Arrudêia',
            'Murrinha' => $murrinha,
        ]);
    }

    #[Route('/category', name: 'app_webness_category')]
    // public function category(StringManipulationService $stringManipulationService): Response
    // public function category(): Response
    public function category(LoggerInterface $logger): Response
    {

    $logger->info('Acessou esta bosta!');
    $logger->error('Deu ruim, viu?');
    $logger->warning('Cuidado, zé ruela!');

        // $teste = "estou-testando-os-hífens";

        // dd($stringManipulationService->removeHifen($teste));

        $users = [
            ['name' => 'Fabíola Fidelis', 'vontade' => 'Chupar essa buceta rosinha'],
            ['name' => 'Vanessa Cavalcante', 'vontade' => 'Meter a macaxeira só pela tesa'],
            ['name' => 'Joyce Cris', 'vontade' => 'Comer aquele cu no pelo só de vingança'],
        ];

        $malaveia = 'Malaveia';
        // dd($slug);
        // dump($slug);
        return $this->render('category/category.html.twig', [
            'title' => 'Um xero',
            'Malaveia' => $malaveia,
            'users' => $users,
        ]);
    }
}