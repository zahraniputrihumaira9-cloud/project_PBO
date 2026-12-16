<?php
// Dikerjakan oleh: Acha
// Materi Praktikum: Custom Exception

namespace KasKu\Exceptions;

use Exception;

class KasKuException extends Exception
{
    public function __construct(string $message, int $code = 400)
    {
        parent::__construct($message, $code);
    }
}
