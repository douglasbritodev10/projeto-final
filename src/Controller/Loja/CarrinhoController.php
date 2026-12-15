<?php

namespace App\Controller\Loja;

use App\Entity\Produto;
use App\Service\CarrinhoService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CarrinhoController extends AbstractController
{
    public function __construct(
        private CarrinhoService $carrinho,
    ) {
    }

    #[Route('/carrinho', name: 'loja_carrinho', methods: 'GET')]
    public function listar(): Response
    {
        return $this->render('loja/carrinho.html.twig', [
            'linhas' => $this->carrinho->listar(),
            'total' => $this->carrinho->total(),
        ]);
    }


    #[Route('/carrinho/adicionar/{id}', name: 'loja_carrinho_adicionar', requirements: ['id' => '\d+'], methods: 'POST')]
    public function adicionar(Produto $produto, Request $request): Response
    {
        if (!$produto->isDisponivel()) {
            $this->addFlash('danger', 'Produto "' . $produto->getNome() . '" esgotado!');
        } elseif ($this->carrinho->adicionar($produto, $request->request->getInt('quantidade', 1)) === 0) {
            $this->addFlash('warning', 'Você já tem todo o estoque de "' . $produto->getNome() . '" no carrinho.');
        } else {
            $this->addFlash('success', '"' . $produto->getNome() . '" adicionado ao carrinho!');
        }

        return $this->redirect($request->headers->get('referer') ?: $this->generateUrl('loja_vitrine'));
    }

    #[Route('/carrinho/{id}/alterar', name: 'loja_carrinho_alterar', requirements: ['id' => '\d+'], methods: 'POST')]
    public function alterar(Produto $produto, Request $request): Response
    {
        $this->carrinho->alterar($produto, $request->request->getInt('quantidade'));

        return $this->redirectToRoute('loja_carrinho');
    }

    #[Route('/carrinho/{id}/remover', name: 'loja_carrinho_remover', requirements: ['id' => '\d+'], methods: 'POST')]
    public function remover(Produto $produto): Response
    {
        $this->carrinho->remover($produto);
        $this->addFlash('success', '"' . $produto->getNome() . '" removido do carrinho.');

        return $this->redirectToRoute('loja_carrinho');
    }
}