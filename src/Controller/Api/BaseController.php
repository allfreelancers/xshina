<?php

namespace App\Controller\Api;

use App\Service\Validator\ConstraintViolationListCustom;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class BaseController
{
    const RESULT_SUCCESS = 'success';
    const RESULT_ERROR = 'error';


    public function __construct(
        protected readonly ValidatorInterface            $validator,
        protected readonly ConstraintViolationListCustom $constraintViolationListCustom
    )
    {
    }

    protected function getJsonContent(Request $request): array
    {
        $data = json_decode($request->getContent(), true);

        if (!is_array($data)) {
            throw new BadRequestHttpException('Bad request');
        }

        return $data;
    }
}
