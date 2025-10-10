<?php

namespace App\Utils;

use App\Exceptions\WrongFormatException;

class Validator {

    public static function validate(array $fields)
    {
        foreach( $fields as $field => $value){
                if(empty(trim($value)) && $field !== 'is_admin') {
                    throw new \Exception("The field {$field} is required.");
                }
            }
        return $fields;
    }
    public static function email( string $email, string $fieldName = 'email')
    {
        if (filter_var(trim($email), FILTER_VALIDATE_EMAIL,FILTER_FLAG_EMAIL_UNICODE) === false) {
            throw new WrongFormatException("The field {$fieldName} must be a valid email address.");
        }
        return true;
    }

}