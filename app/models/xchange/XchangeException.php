<?php

namespace App\Xchange\Model;

final class XchangeException extends \RuntimeException
{
    public static function connectionFailed(string $wsdl, \Throwable $previous = null): self
    {
        return new self(
            'Unable to connect to Xchange API. ' . self::describe($previous),
            0,
            $previous
        );
    }

    public static function soapCallFailed(string $operation, \Throwable $previous = null): self
    {
        return new self(
            sprintf('Xchange API call (%s) failed. %s', $operation, self::describe($previous)),
            0,
            $previous
        );
    }

    private static function describe(?\Throwable $previous): string
    {
        if ($previous === null) {
            return 'Check the WSDL URL and credentials in config.local.neon.';
        }

        $message = $previous->getMessage();

        if (stripos($message, '404') !== false) {
            return 'WSDL URL does not exist (HTTP 404) – check the host in config.local.neon.';
        }

        if (stripos($message, 'failed to open stream') !== false) {
            return 'WSDL is unavailable – check the network, URL, and service availability.';
        }

        if (stripos($message, 'Could not connect') !== false) {
            return 'Xchange server is not responding.';
        }

        return 'Check the configuration. Details: ' . $message;
    }
}
