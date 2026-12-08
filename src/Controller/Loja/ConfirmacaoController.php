<?php

namespace App\Controller\Loja;

use App\Entity\Pedido;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ConfirmacaoController extends AbstractController
{
    #[Route('/pedido/{id}/confirmacao', name: 'loja_pedido_confirmacao', requirements: ['id' => '\d+'], methods: 'GET')]
    public function show(Pedido $pedido): Response
    {
        return $this->render('loja/confirmacao.html.twig', [
            'pedido' => $pedido,
        ]);
    }
}
