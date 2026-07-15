<?php

namespace App\Exception;

class WeatherApiException extends ApiException
{
    public function __construct(
        string $message = 'Le service météo est momentanément indisponible.',
        ?\Throwable $previous = null
    ) {
        parent::__construct(
            $message,
            0,
            $previous
        );
    }
}