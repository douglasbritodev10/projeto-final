<?php

namespace App\Controller\Pedido;

use App\Repository\PedidoRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ListarController extends AbstractController
{
    public function __construct(
        private PedidoRepository $pedidoRepository,
    ) {
    }

    #[Route('/app/pedidos', name: 'listar_pedidos', methods: 'GET')]
    public function show(): Response
    {
        return $this->render('app/pedido/listar.html.twig', [
            'pedidos' => $this->pedidoRepository->findBy([], ['id' => 'DESC']),
        ]);
    }
}
