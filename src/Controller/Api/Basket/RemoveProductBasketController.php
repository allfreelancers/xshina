<?php

declare(strict_types=1);

namespace App\Controller\Api\Basket;

use App\Entity\Product;
use App\Repository\BasketRepository;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class RemoveProductBasketController
{
    #[Route('/api/remove-product-basket/{id}/', methods: ['DELETE'])]
    public function __invoke(
        #[MapEntity] Product $product,
        BasketRepository $repository,
    ): Response
    {
        $session = 'session-or-user-id';

        $inBasket = $repository->findOneBy(['session' => $session, 'product' => $product]);

        if (null === $inBasket) {
            return new JsonResponse([], Response::HTTP_NOT_FOUND);
        }

        $repository->remove($inBasket);

        return new JsonResponse([], Response::HTTP_OK);
    }
}
