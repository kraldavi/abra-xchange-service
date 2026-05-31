<?php

namespace App\Xchange\Model;

use Nette;
use SoapClient;

class XchangeExtends
{
    use Nette\SmartObject;

    protected $userName;
    protected $host;
    protected $password;

    /** @var SoapClient|null */
    private $soapClient;

    public function __construct(array $xchangeConnection)
    {
        $this->host = $xchangeConnection['host'];
        $this->userName = $xchangeConnection['userName'];
        $this->password = $xchangeConnection['password'];
    }

    protected function getSoapClient(): SoapClient
    {
        if ($this->soapClient instanceof SoapClient) {
            return $this->soapClient;
        }

        set_error_handler(static function (int $severity, string $message): bool {
            throw new \ErrorException($message, 0, $severity);
        });

        try {
            $this->soapClient = new SoapClient($this->host, [
                'trace' => true,
                'exceptions' => true,
                'connection_timeout' => 15,
            ]);
        } catch (\Throwable $e) {
            throw XchangeException::connectionFailed($this->host, $e);
        } finally {
            restore_error_handler();
        }

        return $this->soapClient;
    }

    /**
     * @return mixed
     */
    protected function callSoap(string $operation, array $arguments = [])
    {
        set_error_handler(static function (int $severity, string $message): bool {
            throw new \ErrorException($message, 0, $severity);
        });

        try {
            return $this->getSoapClient()->__soapCall($operation, $arguments);
        } catch (XchangeException $e) {
            throw $e;
        } catch (\SoapFault $e) {
            throw XchangeException::soapCallFailed($operation, $e);
        } catch (\Throwable $e) {
            throw XchangeException::soapCallFailed($operation, $e);
        } finally {
            restore_error_handler();
        }
    }
}
