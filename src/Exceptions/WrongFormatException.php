<?php

namespace App\Exceptions;

class WrongFormatException extends \Exception {
    
    use TraitException;
    protected string $message;
    protected int $code = 400;


    public function __construct(string $message)
    {
        $this->init(($message), $this->code);
    }

    
}
