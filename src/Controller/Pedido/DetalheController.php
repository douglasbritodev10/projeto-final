<?php

namespace App\Controller\Pedido;

use App\Entity\Pedido;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DetalheController extends AbstractController
{
    #[Route('/app/pedidos/{id}', name: 'detalhe_pedido', requirements: ['id' => '\d+'], methods: 'GET')]
    public function show(Pedido $pedido): Response
    {
        return $this->render('app/pedido/detalhe.html.twig', [
            'pedido' => $pedido,
        ]);
    }
}
