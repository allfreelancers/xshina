<?php

declare(strict_types=1);

namespace App\Controller\Api\ProductType;

use App\Controller\Api\BaseController;
use App\Entity\ProductType;
use App\Repository\ProductRepository;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class GetProductsByTypeController extends BaseController
{
    #[Route('/api/get-products-by-type/{productType}/')]
    public function __invoke(
        #[MapEntity(mapping: ['productType' => 'id'])] ProductType $productType,
        ProductRepository $repository
    ): Response
    {
        $qb = $repository->createQueryBuilder('p');
        $qb->innerJoin('p.model', 'm');
        $qb->andWhere($qb->expr()->eq('m.productType', ':productType'))->setParameter('productType', $productType);
        $qb->groupBy('p.id');

        $products = $qb->getQuery()->getArrayResult();

        return new JsonResponse($products, Response::HTTP_OK);
    }
}
