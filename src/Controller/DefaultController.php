<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DefaultController
{
    // NÃO FUNCIONA A PARTIR DO SYMFONY 6
    // Cria o bloco de comentário de anotação
    /**
     * @Route("/", methods={"POST","GET"})
     */

    // Cria uma anotação na versão atual
    #[Route('/', methods: ['POST', 'GET'])]
    public function index(Request $request): Response
    {
        $resp = new Response();
        $resp->setContent(
            json_encode(
                [
                    "recebido" => $request->query->get('nome'),
                    "ip" => $request->getClientIp()
                ]
            )
        );       
        $resp->setStatusCode(
            200,
            "Operação realizada com sucesso!"
        );
        
        return $resp;
    }
}