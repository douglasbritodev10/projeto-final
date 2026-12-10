<?php

namespace App\Controller\Loja;

use App\Service\CarrinhoService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CheckoutController extends AbstractController
{
    public function __construct(
        private CarrinhoService $carrinho,
    ) {
    }

    #[Route('/checkout', name: 'loja_checkout', methods: 'GET')]
    public function show(Request $request): Response
    {
        $linhas = $this->carrinho->listar();

        if ($linhas === []) {
            $this->addFlash('warning', 'Seu carrinho está vazio.');

            return $this->redirectToRoute('loja_carrinho');
        }

        // Se o Finalizar devolveu um erro, os dados digitados voltam preenchidos
        $dados = $request->getSession()->get('checkout_dados', []);
        $request->getSession()->remove('checkout_dados');

        return $this->render('loja/checkout.html.twig', [
            'linhas' => $linhas,
            'total' => $this->carrinho->total(),
            'dados' => $dados,
        ]);
    }
}
