<?php

namespace PortalJuridico\Infra;

use ReflectionClass;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

readonly class ExceptionResponseFormatter
{
    public function toJsonResponse(
        \Throwable $throwable,
        int $statusCode = Response::HTTP_INTERNAL_SERVER_ERROR,
    ): JsonResponse {
        $statusCode = $throwable->getCode() ?: $statusCode;
        if ($statusCode > 599) {
            $statusCode = Response::HTTP_INTERNAL_SERVER_ERROR;
        }

        $error = new ReflectionClass($throwable)->getShortName()
            |> (static fn (string $nome): string => (string) preg_replace('/(?<!^)[A-Z]/', '-$0', $nome))
            |> strtolower(...);

        return new JsonResponse(
            data: [
                'message' => $throwable->getMessage(),
                'error' => $error,
                'status' => $statusCode,
            ],
            status: $statusCode,
        );
    }
}
