<?php
namespace includes;

class Validator
{
    public static function validate($value, $callback)
    {
        return $callback($value);
    }

    public static function isValidUsername($name)
    {
        return strlen($name) >= 3;
    }

    public static function isValidEmail($email)
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function isStrongPassword($pwd)
    {
        return preg_match('/[A-Za-z]/', $pwd) &&
               preg_match('/[0-9]/', $pwd) &&
               preg_match('/[\W]/', $pwd) &&
               strlen($pwd) >= 6;
    }
}
