<?php

namespace App\Entity;

use App\Repository\PedidoRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PedidoRepository::class)]
class Pedido
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'pedidos')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Cliente $cliente = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Endereco $endereco = null;

    #[ORM\Column(length: 20)]
    private ?string $formaPagamento = null;

    #[ORM\Column]
    private ?int $valorTotal = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $criadoEm = null;

    /**
     * @var Collection<int, ItemPedido>
     */
    #[ORM\OneToMany(targetEntity: ItemPedido::class, mappedBy: 'pedido', orphanRemoval: true)]
    private Collection $itens;

    public function __construct()
    {
        $this->itens = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCliente(): ?Cliente
    {
        return $this->cliente;
    }

    public function setCliente(?Cliente $cliente): static
    {
        $this->cliente = $cliente;

        return $this;
    }

    public function getEndereco(): ?Endereco
    {
        return $this->endereco;
    }

    public function setEndereco(?Endereco $endereco): static
    {
        $this->endereco = $endereco;

        return $this;
    }

    public function getFormaPagamento(): ?string
    {
        return $this->formaPagamento;
    }

    public function setFormaPagamento(string $formaPagamento): static
    {
        $this->formaPagamento = $formaPagamento;

        return $this;
    }

    public function getValorTotal(): ?int
    {
        return $this->valorTotal;
    }

    public function setValorTotal(int $valorTotal): static
    {
        $this->valorTotal = $valorTotal;

        return $this;
    }

    public function getCriadoEm(): ?\DateTimeImmutable
    {
        return $this->criadoEm;
    }

    public function setCriadoEm(\DateTimeImmutable $criadoEm): static
    {
        $this->criadoEm = $criadoEm;

        return $this;
    }

    /**
     * @return Collection<int, ItemPedido>
     */
    public function getItens(): Collection
    {
        return $this->itens;
    }

    public function addItem(ItemPedido $item): static
    {
        if (!$this->itens->contains($item)) {
            $this->itens->add($item);
            $item->setPedido($this);
        }

        return $this;
    }

    public function removeItem(ItemPedido $item): static
    {
        if ($this->itens->removeElement($item)) {
            // set the owning side to null (unless already changed)
            if ($item->getPedido() === $this) {
                $item->setPedido(null);
            }
        }

        return $this;
    }
}
