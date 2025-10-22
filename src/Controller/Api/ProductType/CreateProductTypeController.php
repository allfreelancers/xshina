<?php

namespace App\Controller\Api\ProductType;

use App\Controller\Api\BaseController;
use App\Entity\ProductType;
use App\Repository\ProductTypeRepository;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Constraints\Collection;

class CreateProductTypeController extends BaseController
{
    #[Route('/api/product-type/create/', name: 'api_product_type_create', methods: ['POST'])]
    public function __invoke(
        Request               $request,
        ProductTypeRepository $repository
    ): JsonResponse
    {
        $data = $this->getJsonContent($request);
        $constraints = new Collection([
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

        $isExist = $repository->findOneBy(['name' => $data['name']]);
        if (null !== $isExist) {
            return new JsonResponse([], Response::HTTP_FOUND);
        }

        $productType = new ProductType($data['name']);
        $repository->add($productType, true);

        return new JsonResponse([], Response::HTTP_CREATED);
    }
}
