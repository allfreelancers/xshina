<?php

declare(strict_types=1);

namespace App\Controller\Api\Basket;

use App\Controller\Api\BaseController;
use App\Entity\Basket;
use App\Entity\Product;
use App\Repository\BasketRepository;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AddToBasketController extends BaseController
{
    #[Route('/api/add-to-basket/{id}/', name: 'api_add_to_basket', methods: ['POST'])]
    public function __invoke(Product $product, BasketRepository $repository): Response
    {
        $session = 'session-or-user-id';

        $inBasket = $repository->findOneBy(['session' => $session, 'product' => $product->getId()]);

        if (null !== $inBasket) {
            return new JsonResponse([], Response::HTTP_FOUND);
        }

        $basket = new Basket($session, $product);
        $repository->add($basket, true);

        return new JsonResponse([], Response::HTTP_CREATED);
    }
}
