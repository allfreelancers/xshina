<?php

namespace App\Controller\Api\Model;

use App\Controller\Api\BaseController;
use App\Entity\Brand;
use App\Entity\Model;
use App\Entity\ProductType;
use App\Repository\ModelRepository;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Constraints\Collection;
use Symfony\Component\Validator\Constraints as Assert;

class CreateModelController extends BaseController
{
    #[Route('/api/model/create/{brand}/{type}/', name: 'api_model_create', methods: ['POST'])]
    public function __invoke(
        Request                                             $request,
        #[MapEntity] Brand                                  $brand,
        #[MapEntity(mapping: ['type' => 'id'])] ProductType $productType,
        ModelRepository                                     $repository,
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

        $isModelExist = $repository->findOneBy([
            'name' => $data['name'],
            'brand' => $brand,
            'productType' => $productType
        ]);

        if ($isModelExist) {
            return new JsonResponse([], Response::HTTP_FOUND);
        }

        $model = new Model($data['name'], $brand, $productType);
        $repository->add($model, true);

        return new JsonResponse([], Response::HTTP_CREATED);
    }
}
