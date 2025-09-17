<?php

namespace YourVendor\KeycloakApiClient\Exception;

use RuntimeException;
use Throwable;

class BaseException extends RuntimeException
{
    protected string $data;

    public function __construct($message = '', string $data = '', $code = 0, Throwable $previous = null)
    {
        $this->data = $data;

        // make sure everything is assigned properly
        parent::__construct($message, $code, $previous);
    }

    public function getData(): string
    {
        return $this->data;
    }
}
