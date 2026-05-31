<?php

namespace App\Xchange\Model;

use stdClass;

final class PingModel extends XchangeExtends
{
    public function ping(): stdClass
    {
        return $this->callSoap('U_Ping', [[
            'UserName' => $this->userName,
            'Password' => $this->password,
        ]]);
    }

    public function isConnectionValid(): bool
    {
        return $this->getPingInfo()['ok'];
    }

    /**
     * @return array{ok: bool, message: string}
     */
    public function getPingInfo(): array
    {
        try {
            return PingResultParser::parse($this->ping()->U_PingResult ?? '');
        } catch (XchangeException $e) {
            return [
                'ok' => false,
                'message' => $e->getMessage(),
            ];
        } catch (\Throwable $e) {
            return [
                'ok' => false,
                'message' => 'Xchange API error: ' . $e->getMessage(),
            ];
        }
    }
}
