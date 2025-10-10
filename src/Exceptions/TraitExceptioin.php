<?php


namespace App\Exceptions;

trait TraitException {
    public function init(string $message, int $code)
    {
        $this->message = $message;
        $this->code = $code;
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