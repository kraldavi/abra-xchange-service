<?php
namespace App\Model;

use Nette;
use AbraApi;

final class SuppliersModel
{
    use Nette\SmartObject;

    /** @var AbraApi\AbraApi */
    private $abraApi;

    public function __construct(AbraApi\AbraApi $abraApi)
    {
        $this->abraApi = $abraApi;
    }

    public function getFirmId(string $id): string
    {
        $url = $this->abraApi->getUri() . "storecards/suppliers/" . $id;

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_HTTPHEADER, [
            "Authorization: Basic " . $this->abraApi->getCredentials(),
        ]);

        $result = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        if ($httpCode === 200 && $result) {
            $data = json_decode($result);
            return (string) ($data->firm_id ?? '');
        }

        return '';
    }

    public function getById(string $id): \stdClass
    {
        return $this->abraApi->get()
            ->class("suppliers")
            ->where("id eq ?", $id)
            ->fetch();
    }
}
