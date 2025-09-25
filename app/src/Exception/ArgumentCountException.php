<?php

namespace App\Exception;

class ArgumentCountException extends OptionException
{
    public function __construct(string $name)
    {
        $message = sprintf("Option has wrong number of arguments: %s", $name);

        parent::__construct($message);
    }
}
