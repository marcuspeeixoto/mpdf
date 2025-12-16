<?php

namespace App\Domain\Patrimonial\Licitacao\Exceptions;

use Exception;


class LicitarDigitalException extends Exception
{
    protected $status;
    protected $errors;
    protected $statusCode;

    public function __construct($message, $status = null, array $errors = [], $statusCode = 500)
    {
        parent::__construct($message);
        $this->status = $status;
        $this->errors = $this->normalizeErrors($errors);
        $this->statusCode = $statusCode; // Default to 500 if not provided
    }

    public function getStatus()
    {
        return $this->status;
    }

    public function getErrors()
    {
        return $this->errors;
    }

    public function getStatusCode()
    {
        return $this->statusCode;
    }

    private function normalizeErrors($response)
    {
        $messages = ['LicitarDigital:'];

        foreach ($response as $chave => $error) {

            if (!array_key_exists('key', $error)) {
                foreach ($error as $chave => $valor) {
                    if (isset($error[$chave])) {
                        $messages[] = $chave . ': ' . $valor;
                    }
                }
            }

            if (isset($error['key'])) {
                $firstValue = is_array($error['values']) ? reset($error['values']) : $error['values'];
                $messages[] = $error['key'] . ': ' . $firstValue;
            }
        }

        if (count($messages) === 1) {
            $messages[] = $this->getMessage();
        }
        return $messages;
    }
}
