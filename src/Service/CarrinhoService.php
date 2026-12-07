<?php

namespace App\Service;

use App\Entity\Produto;
use App\Repository\ProdutoRepository;
use Symfony\Component\HttpFoundation\RequestStack;

class CarrinhoService
{
    private const CHAVE = 'carrinho';

    public function __construct(
        private RequestStack $requestStack,
        private ProdutoRepository $produtoRepository,
    ) {
    }

    public function adicionar(Produto $produto, int $quantidade = 1): int
    {
        $itens = $this->itens();
        $atual = $itens[$produto->getId()] ?? 0;
        $nova = min($atual + max($quantidade, 1), $produto->getQuantidadeDisponivel());

        if ($nova > 0) {
            $itens[$produto->getId()] = $nova;
            $this->salvar($itens);
        }

        return max($nova - $atual, 0);
    }

    public function alterar(Produto $produto, int $quantidade): void
    {
        if ($quantidade <= 0) {
            $this->remover($produto);

            return;
        }

        $itens = $this->itens();
        $itens[$produto->getId()] = min($quantidade, $produto->getQuantidadeDisponivel());
        $this->salvar($itens);
    }

    public function remover(Produto $produto): void
    {
        $itens = $this->itens();
        unset($itens[$produto->getId()]);
        $this->salvar($itens);
    }

    public function limpar(): void
    {
        $this->requestStack->getSession()->remove(self::CHAVE);
    }

    /** @return array<int, int> idDoProduto => quantidade */
    public function itens(): array
    {
        return $this->requestStack->getSession()->get(self::CHAVE, []);
    }

    /** Soma das quantidades (é o número mostrado no cabeçalho). */
    public function totalItens(): int
    {
        return array_sum($this->itens());
    }

    /**
     * Linhas do carrinho para a tela de listagem.
     *
     * @return list<array{produto: Produto, quantidade: int, subtotal: float}>
     */
    public function listar(): array
    {
        $itens = $this->itens();

        if ($itens === []) {
            return [];
        }

        $linhas = [];
        foreach ($this->produtoRepository->findBy(['id' => array_keys($itens)]) as $produto) {
            $quantidade = $itens[$produto->getId()];
            $linhas[] = [
                'produto' => $produto,
                'quantidade' => $quantidade,
                'subtotal' => round((float) $produto->getValor() * $quantidade, 2),
            ];
        }

        return $linhas;
    }

    public function total(): float
    {
        return array_sum(array_column($this->listar(), 'subtotal'));
    }

    /** @param array<int, int> $itens */
    private function salvar(array $itens): void
    {
        $this->requestStack->getSession()->set(self::CHAVE, $itens);
    }
}