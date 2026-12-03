<?php

namespace App\Controller\Loja;

use App\Repository\CategoriaRepository;
use App\Repository\ProdutoRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;

class VitrineController extends AbstractController
{
    public function __construct(
        private ProdutoRepository $produtoRepository,
        private CategoriaRepository $categoriaRepository,
    ) {
    }

    #[Route('/', name: 'loja_vitrine', methods: 'GET')]
    public function show(#[MapQueryParameter] ?int $categoria = null): Response
    {
        $categoriaSelecionada = $categoria
            ? $this->categoriaRepository->find($categoria)
            : null;

        $produtos = $this->produtoRepository->buscarParaVitrine($categoriaSelecionada);

        return $this->render('loja/vitrine.html.twig', [
            'produtos' => $produtos,
            'categorias' => $this->categoriaRepository->findBy([], ['nome' => 'ASC']),
            'categoriaSelecionada' => $categoriaSelecionada,
        ]);
    }
}