<?php

namespace App\Controller\Api\Product;

use App\Controller\Api\BaseController;
use App\Entity\Model;
use App\Entity\Product;
use App\Repository\ProductRepository;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Constraints\Collection;

class CreateProductController extends BaseController
{
    #[Route('/api/product/create/{model}/', name: 'api_product_create', methods: ['POST'])]
    public function __invoke(
        Request                                        $request,
        #[MapEntity(mapping: ['model' => 'id'])] Model $model,
        ProductRepository                              $repository,
    ): JsonResponse
    {
        $data = $this->getJsonContent($request);
        $constraints = new Collection([
            'cost' => [
                new Assert\NotBlank(),
                new Assert\Type(['number'])
            ],
            'name' => [
                new Assert\NotBlank(),
                new Assert\Type(['string']),
                new Assert\Length(
                    min: 5,
                    max: 150,
                    minMessage: 'Необходимо ввести не менее 5 символов',
                    maxMessage: 'Необходимо ввести не больше 150 символов'
                ),
            ],
        ]);

        $errors = $this->validator->validate($data, $constraints);
        if ($errors->count() > 0) {
            $aResult['message'] = 'Заполните все поля';
            $aResult['messages'] = $this->constraintViolationListCustom->getErrorList($errors);

            return new JsonResponse($aResult, Response::HTTP_BAD_REQUEST);
        }

        $isProductExit = $repository->findOneBy(['name' => $data['name'], 'model' => $model]);
        if ($isProductExit) {
            return new JsonResponse([], Response::HTTP_FOUND);
        }

        $product = new Product($data['name'], $data['cost'], $model);
        $repository->add($product, true);

        return new JsonResponse([], Response::HTTP_CREATED);
    }
}
