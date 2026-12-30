<?php

namespace App\Controller;

// use Symfony\Component\Routing\Annotation\Route;
// use App\Service\StringManipulationService;

use App\Service\TesteService;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
// use Symfony\Component\DependencyInjection\Attribute\Autowire;
// use Symfony\Contracts\HttpClient\HttpClientInterface;

class HomeController extends AbstractController

{

    // public function __construct(
    //     #[Autowire('%kernel.debug%')]
    //     private bool $isDebug,
    // )
    // {
        
    // }

    #[Route('/', name: 'app_webness_home')]
    public function index(): Response
    {
        // dd($this->isDebug);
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

    // dd($this->getParameter('kernel.project_dir'));
    // dd($this->getParameter('images_directory'));
    // dd($this->getParameter('principal_img'));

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
            'usuarios' => $this->getUsers(),
            // 'urlLogo' => $this->getParameter('principal_img'),
        ]);
    }

    #[Route('/peia', name: 'app_webness_peia')]
    public function peia(TesteService $testeService): Response
    {
        
        $atola = 'Atola';
        return $this->render('peia/peia.html.twig', [
            'title' => 'Agora vai',
            'Atola' => $atola,
            'Acunha' => $testeService->getAcunha()
        ]);
    }
    
    

    public function getUsers() {
        $usuarios = [
            [
                "titulo" => "Malavéia se foi",
                "descricao" => "murriu apoi vorta",
                "imagem" => "https://exemplo.com/imagem01.jpg",
                "criacao" => new \DateTime("2026-12-25 19:08")
            ],

            [
                "titulo" => "Madagastar olodum",
                "descricao" => "É uma pleura mesmo",
                "imagem" => "https://exemplo.com/imagem02.jpg",
                "criacao" => new \DateTime("2026-12-25 19:09")
            ],

            [
                "titulo" => "Donde tu reeeim, hein?",
                "descricao" => "Tu sabes que o que tu queres tá guardado, né?",
                "imagem" => "https://exemplo.com/imagem03.jpg",
                "criacao" => new \DateTime("2026-12-25 19:10")
            ],
        ];

        return $usuarios;
    }

    #[Route('/mijo', name: 'app_webness_mijo')]
    public function mijo(Request $request): Response
    {
        $nome = "";
        $sobrenome = "";

        if ($request->query->get('nome')) {
            $nome = $request->query->get('nome');
        }

        if ($request->query->get('sobrenome')) {
            $sobrenome = $request->query->get('sobrenome');
        }

        $mijei = 'Mijei';
        // dd($slug);
        // dump($slug);
        dump($nome);
        dump($sobrenome);
        return $this->render('mijo/mijo.html.twig', [
            'title' => 'Um xero',
            'Mijei' => $mijei,
            'Nome' => $nome,
            'Sobrenome' => $sobrenome,
        ]);
    }
}