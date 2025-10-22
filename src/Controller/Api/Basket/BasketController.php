<?php

declare(strict_types=1);

namespace App\Controller\Api\Basket;

use App\Repository\BasketRepository;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

class BasketController
{
    #[Route('/api/basket/', name: 'api_basket_index', methods: ['GET'])]
    public function __invoke(
        SerializerInterface $serializer,
        BasketRepository $repository
    ): Response
    {
        $session = 'session-or-user-id';

        $items = $repository->findBy(['session' => $session]);

        $jsonContent = $serializer->serialize($items, 'json');

        $totalCost = 0;
        foreach ($items as $item) {
            $totalCost += $item->getProduct()->getCost();
        }

        return new JsonResponse([
            'products' => $jsonContent,
            'total' => \count($items),
            'totalCost' => $totalCost
        ], Response::HTTP_OK);
    }
}
