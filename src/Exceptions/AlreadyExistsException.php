<?php

namespace App\Exceptions;

use Exception;

class AlreadyExistsException extends Exception {

    use TraitException;
    protected string $message;
    protected int $code = 409;

    public function __construct(string $message)
    {
        $this->init(($message), $this->code);
    }



}