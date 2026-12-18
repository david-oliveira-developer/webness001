<?php

namespace App\Controller;

// use Symfony\Component\Routing\Annotation\Route;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class NewsController extends AbstractController

{
    
    #[Route('/api/news/{id}', name: 'app_webness_news')]
    public function news(?int $id = null): Response
    {
        // $tropeira = 'Tropeira';
        // dd('Rota: ' . $id);

        // TODO - Criar uma Query real
        $new = [
            [
                "id" => $id,
                "titulo" => "Artista brasileiro é premiado em festival internacional",
                "categoria" => "Cultura",
                "descricao" => "Um artista brasileiro recebeu o prêmio de melhor apresentação em um festival internacional de arte contemporânea.",
                "data" => "2026-12-01",
                "imagem" => "https://exemplo.com/imagem/arte.jpg"
            ],
            [
                "id" => $id,
                "titulo" => "Nova tecnologia promete revolucionar o mercado digital",
                "categoria" => "Tecnologia",
                "descricao" => "Pesquisadores desenvolveram uma tecnologia capaz de melhorar o desempenho de aplicações digitais.",
                "data" => "2026-12-02",
                "imagem" => "https://exemplo.com/imagem/tecnologia.jpg"
            ],
            [
                "id" => $id,
                "titulo" => "Recife recebe evento de inovação tecnológica",
                "categoria" => "Tecnologia",
                "descricao" => "O evento reúne profissionais, estudantes e empresas para apresentar soluções inovadoras.",
                "data" => "2026-12-03",
                "imagem" => "https://exemplo.com/imagem/inovacao.jpg"
            ],
            [
                "id" => $id,
                "titulo" => "Universidades investem em novas metodologias de ensino",
                "categoria" => "Educação",
                "descricao" => "Instituições de ensino superior estão adotando metodologias ativas para melhorar a aprendizagem dos estudantes.",
                "data" => "2026-12-04",
                "imagem" => "https://exemplo.com/imagem/educacao.jpg"
            ],
            [
                "id" => $id,
                "titulo" => "Cientistas descobrem novo planeta",
                "categoria" => "Ciência",
                "descricao" => "Uma equipe internacional de astrônomos identificou um planeta localizado fora do sistema solar.",
                "data" => "2026-12-05",
                "imagem" => "https://exemplo.com/imagem/planeta.jpg"
            ],
            [
                "id" => $id,
                "titulo" => "Mercado de jogos digitais apresenta crescimento",
                "categoria" => "Economia",
                "descricao" => "A indústria de jogos digitais registra crescimento impulsionado pelo aumento do consumo de entretenimento eletrônico.",
                "data" => "2026-12-06",
                "imagem" => "https://exemplo.com/imagem/games.jpg"
            ],
            [
                "id" => $id,
                "titulo" => "Novo aplicativo facilita o transporte urbano",
                "categoria" => "Tecnologia",
                "descricao" => "Uma nova aplicação permite consultar itinerários e acompanhar veículos do transporte público.",
                "data" => "2026-12-07",
                "imagem" => "https://exemplo.com/imagem/transporte.jpg"
            ],
            [
                "id" => $id,
                "titulo" => "Pesquisadores desenvolvem alternativas de energia sustentável",
                "categoria" => "Meio Ambiente",
                "descricao" => "O projeto busca reduzir os impactos ambientais por meio de fontes renováveis de energia.",
                "data" => "2026-12-08",
                "imagem" => "https://exemplo.com/imagem/energia.jpg"
            ],
            [
                "id" => $id,
                "titulo" => "Festival de música reúne artistas nacionais",
                "categoria" => "Cultura",
                "descricao" => "O festival apresenta atrações de diferentes estilos musicais e promove a cultura brasileira.",
                "data" => "2026-12-09",
                "imagem" => "https://exemplo.com/imagem/musica.jpg"
            ],
            [
                "id" => $id,
                "titulo" => "Empresas ampliam investimentos em segurança digital",
                "categoria" => "Tecnologia",
                "descricao" => "Organizações estão investindo em ferramentas de proteção de dados e prevenção de ataques cibernéticos.",
                "data" => "2026-12-10",
                "imagem" => "https://exemplo.com/imagem/seguranca.jpg"
            ],
            [
                "id" => $id,
                "titulo" => "Projeto educacional utiliza jogos no ensino superior",
                "categoria" => "Educação",
                "descricao" => "Pesquisadores investigam a utilização de jogos digitais como ferramenta de ensino e aprendizagem.",
                "data" => "2026-12-11",
                "imagem" => "https://exemplo.com/imagem/jogos-educacionais.jpg"
            ],
            [
                "id" => $id,
                "titulo" => "Avanços na robótica impulsionam a indústria",
                "categoria" => "Ciência",
                "descricao" => "Novos sistemas robóticos permitem automatizar processos e aumentar a produtividade industrial.",
                "data" => "2026-12-12",
                "imagem" => "https://exemplo.com/imagem/robotica.jpg"
            ],
            [
                "id" => $id,
                "titulo" => "Atletas brasileiros conquistam medalhas em competição",
                "categoria" => "Esportes",
                "descricao" => "A delegação brasileira conquistou importantes resultados em uma competição internacional.",
                "data" => "2026-12-13",
                "imagem" => "https://exemplo.com/imagem/esportes.jpg"
            ],
            [
                "id" => $id,
                "titulo" => "Campanha incentiva a prática de atividades físicas",
                "categoria" => "Saúde",
                "descricao" => "A iniciativa promove hábitos saudáveis e destaca os benefícios da prática regular de exercícios físicos.",
                "data" => "2026-12-14",
                "imagem" => "https://exemplo.com/imagem/saude.jpg"
            ],
            [
                "id" => $id,
                "titulo" => "Novas ferramentas facilitam o desenvolvimento de aplicações web",
                "categoria" => "Tecnologia",
                "descricao" => "Frameworks como Symfony auxiliam desenvolvedores na construção de aplicações web organizadas, seguras e escaláveis.",
                "data" => "2026-12-15",
                "imagem" => "https://exemplo.com/imagem/desenvolvimento.jpg"
            ]
        ];
        return new JsonResponse($new);
        // dump('Rota');
        // return $this->render('news/news.html.twig', [
        //     'title' => 'Novidades',
        //     'Tropeira' => $tropeira,
        // ]);
    }

    // #[Route('/news/{id}', name: 'app_webness_news')]
    // public function news2(?int $id = null, HttpClientInterface $httpClientInterface)
    // {        
    //     $response = $httpClientInterface->request('GET', 'http://127.0.0.1:8000/api/news/' . $id);
    //     dump($response->toArray());
    //     exit;
    // }
}