<?php

namespace App\Controller\Loja;

use App\Entity\Cliente;
use App\Entity\Endereco;
use App\Entity\ItemPedido;
use App\Entity\Pedido;
use App\Service\CarrinhoService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class FinalizarController extends AbstractController
{
    private const FORMAS_PAGAMENTO = ['pix', 'cartao', 'boleto'];

    public function __construct(
        private CarrinhoService $carrinho,
        private EntityManagerInterface $entityManager,
    ) {
    }

    #[Route('/checkout/finalizar', name: 'loja_checkout_finalizar', methods: 'POST')]
    public function finalizar(Request $request): Response
    {
        $linhas = $this->carrinho->listar();

        if ($linhas === []) {
            $this->addFlash('warning', 'Seu carrinho está vazio.');

            return $this->redirectToRoute('loja_carrinho');
        }

        // Dados digitados no formulário do checkout
        $dados = [];
        foreach (['nome', 'email', 'telefone', 'cep', 'logradouro', 'numero', 'complemento', 'bairro', 'cidade', 'estado', 'forma_pagamento'] as $campo) {
            $dados[$campo] = trim($request->request->getString($campo));
        }
        $dados['estado'] = mb_strtoupper($dados['estado']);

        $erro = $this->validar($dados);
        if ($erro !== null) {
            $this->addFlash('danger', $erro);
            $request->getSession()->set('checkout_dados', $dados);

            return $this->redirectToRoute('loja_checkout');
        }

        // 1. Conferir se ainda tem estoque de todos os itens
        foreach ($linhas as $linha) {
            if ($linha['quantidade'] > $linha['produto']->getQuantidadeDisponivel()) {
                $this->addFlash('danger', 'Estoque insuficiente de "' . $linha['produto']->getNome() . '". Ajuste a quantidade no carrinho.');

                return $this->redirectToRoute('loja_carrinho');
            }
        }

        // 2. Cliente e endereço
        $cliente = new Cliente();
        $cliente->setNome($dados['nome']);
        $cliente->setEmail($dados['email']);
        $cliente->setTelefone($dados['telefone'] ?: null);
        $cliente->setDataCadastro(new \DateTimeImmutable());

        $endereco = new Endereco();
        $endereco->setCep($dados['cep']);
        $endereco->setLogradouro($dados['logradouro']);
        $endereco->setNumero($dados['numero']);
        $endereco->setComplemento($dados['complemento'] ?: null);
        $endereco->setBairro($dados['bairro']);
        $endereco->setCidade($dados['cidade']);
        $endereco->setEstado($dados['estado']);
        $cliente->addEndereco($endereco);

        // 3. Pedido e itens (preço atual em centavos) + 4. baixar estoque
        $pedido = new Pedido();
        $pedido->setCliente($cliente);
        $pedido->setEndereco($endereco);
        $pedido->setFormaPagamento($dados['forma_pagamento']);
        $pedido->setCriadoEm(new \DateTimeImmutable());

        $total = 0;
        foreach ($linhas as $linha) {
            $produto = $linha['produto'];
            $valorEmCentavos = (int) round((float) $produto->getValor() * 100);

            $item = new ItemPedido();
            $item->setProduto($produto);
            $item->setQuantidade($linha['quantidade']);
            $item->setValorUnitario($valorEmCentavos);
            $pedido->addItem($item);

            $total += $valorEmCentavos * $linha['quantidade'];

            $produto->setQuantidadeDisponivel($produto->getQuantidadeDisponivel() - $linha['quantidade']);
        }
        $pedido->setValorTotal($total);

        // Um único flush grava tudo de uma vez (ou nada, se der erro)
        $this->entityManager->persist($cliente);
        $this->entityManager->persist($endereco);
        $this->entityManager->persist($pedido);
        foreach ($pedido->getItens() as $item) {
            $this->entityManager->persist($item);
        }
        $this->entityManager->flush();

        // 5. Esvaziar o carrinho
        $this->carrinho->limpar();

        // 6. Confirmação
        return $this->redirectToRoute('loja_pedido_confirmacao', ['id' => $pedido->getId()]);
    }

    /** Devolve a mensagem do primeiro erro encontrado, ou null se estiver tudo certo. */
    private function validar(array $dados): ?string
    {
        $obrigatorios = [
            'nome' => ['Nome', 100],
            'email' => ['E-mail', 255],
            'cep' => ['CEP', 9],
            'logradouro' => ['Logradouro', 150],
            'numero' => ['Número', 10],
            'bairro' => ['Bairro', 100],
            'cidade' => ['Cidade', 100],
        ];

        foreach ($obrigatorios as $campo => [$rotulo, $maximo]) {
            if ($dados[$campo] === '' || mb_strlen($dados[$campo]) > $maximo) {
                return "Informe o campo \"$rotulo\" (até $maximo caracteres).";
            }
        }

        if (!filter_var($dados['email'], FILTER_VALIDATE_EMAIL)) {
            return 'Informe um e-mail válido.';
        }

        if (mb_strlen($dados['telefone']) > 20 || mb_strlen($dados['complemento']) > 100) {
            return 'Telefone ou complemento muito longo.';
        }

        if (!preg_match('/^[A-Z]{2}$/', $dados['estado'])) {
            return 'Informe a UF com 2 letras (ex.: ES).';
        }

        if (!in_array($dados['forma_pagamento'], self::FORMAS_PAGAMENTO, true)) {
            return 'Escolha uma forma de pagamento.';
        }

        return null;
    }
}
