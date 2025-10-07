<?php

namespace App\Exceptions;

use Exception;

class AlreadyExistsException extends Exception {
    protected $message = "";
    protected $code = 409;

    public function __construct(string $message)
    {
        $this->message = $message;
    }

    public function Message()
    {
        return $this->message;
    }

    public function statusHttp()
    {
        return ($this->code);
    }


}