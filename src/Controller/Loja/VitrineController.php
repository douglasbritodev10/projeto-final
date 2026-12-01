<?php

namespace App\Controller\Loja;

use App\Repository\ProdutoRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class VitrineController extends AbstractController
{
    public function __construct(
        private ProdutoRepository $produtoRepository,
    ) {
    }

    #[Route('/', name: 'loja_vitrine', methods: 'GET')]
    public function show(): Response
    {
        return $this->render('loja/vitrine.html.twig', [
            'produtos' => $this->produtoRepository->findAll(),
        ]);
    }
}