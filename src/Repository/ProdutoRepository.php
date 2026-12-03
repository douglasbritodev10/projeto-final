<?php

namespace App\Repository;

use App\Entity\Categoria;
use App\Entity\Produto;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;


/**
 * @extends ServiceEntityRepository<Produto>
 */
class ProdutoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Produto::class);
    }

    public function salvar(Produto $produto): void
    {
        $this->getEntityManager()->persist($produto);
        $this->getEntityManager()->flush();
    }

    public function remover(Produto $produto): void
    {
        $this->getEntityManager()->remove($produto);
        $this->getEntityManager()->flush();
    }

    //   /** @return Produto[] */
    public function buscarParaVitrine(?Categoria $categoria = null): array
    {
        $qb = $this->createQueryBuilder('p')
            ->orderBy('p.nome', 'ASC');

        if ($categoria !== null) {
            $qb->andWhere('p.categoria = :categoria')
                ->setParameter('categoria', $categoria);
        }

        return $qb->getQuery()->getResult();
    }

    //    public function findOneBySomeField($value): ?Produto
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
