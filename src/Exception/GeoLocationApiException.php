<?php

namespace App\Exception;

class GeoLocationApiException extends ApiException
{
    public function __construct(
        string $message = 'Le service de localisation est momentanément indisponible.',
        ?\Throwable $previous = null
    ) {
        parent::__construct(
            $message,
            0,
            $previous
        );
    }
}

