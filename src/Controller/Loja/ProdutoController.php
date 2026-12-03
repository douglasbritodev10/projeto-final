<?php

namespace App\Controller\Loja;

use App\Entity\Produto;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ProdutoController extends AbstractController
{
    #[Route('/produto/{id}', name: 'loja_produto', requirements: ['id' => '\d+'], methods: 'GET')]
    public function show(Produto $produto): Response
    {
        return $this->render('loja/produto.html.twig', [
            'produto' => $produto,
        ]);
    }
}
