<?php

namespace App\Exception;

final class OverpassApiException extends ApiException
{
    public function __construct(
        string $message = 'Le service de points d’intérêt est momentanément indisponible.',
        ?\Throwable $previous = null,
    ) {
        parent::__construct(
            $message,
            0,
            $previous
        );
    }
}