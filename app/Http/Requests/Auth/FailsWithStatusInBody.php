<?php

declare(strict_types=1);

namespace App\Http\Requests\Auth;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\JsonResponse;

/** Erreur de validation au format « statut dans le corps » (code HTTP 200, écart E-12). */
trait FailsWithStatusInBody
{
    protected function failedValidation(Validator $validator): never
    {
        throw new HttpResponseException(
            new JsonResponse(['status' => 400, 'message' => $validator->errors()->first(), 'data' => []]),
        );
    }
}
