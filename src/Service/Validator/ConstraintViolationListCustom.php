<?php

declare(strict_types=1);
namespace App\Service\Validator;

use Symfony\Component\Validator\ConstraintViolation;
use Symfony\Component\Validator\ConstraintViolationListInterface;


class ConstraintViolationListCustom
{
    public function getErrorList(ConstraintViolationListInterface $validator): array
    {
        $errorList = [];

        foreach ($validator as $violation) {
            /** @var ConstraintViolation $violation */
            $errorList[$violation->getPropertyPath()] = $violation->getMessage();
        }

        return $errorList;
    }

//    private function clearField(string $field): string
//    {
//        return str_replace(['[', ']'], '', $field);
//    }
}
