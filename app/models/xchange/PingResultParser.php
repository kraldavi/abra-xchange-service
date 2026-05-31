<?php

namespace App\Xchange\Model;

final class PingResultParser
{
    /**
     * @param mixed $raw
     * @return array{ok: bool, message: string}
     */
    public static function parse($raw): array
    {
        if (is_object($raw)) {
            $status = (string) ($raw->Status ?? '');
            $message = $status !== ''
                ? 'Status: ' . $status
                : json_encode($raw, JSON_UNESCAPED_UNICODE);

            return [
                'ok' => $status === '0',
                'message' => $message,
            ];
        }

        $message = (string) $raw;
        $status = trim(substr($message, 0, 1));

        return [
            'ok' => $status === '0',
            'message' => $message,
        ];
    }
}
