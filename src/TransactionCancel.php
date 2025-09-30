<?php

namespace Criarenet\Cielo;


use Criarenet\Cielo\EnvironmentSetup;
use Criarenet\Cielo\SendRequest;

class TransactionCancel
{
     /**
     * @var $environmentSetup
     * para instancia o objeto EnvironmentSetup
     *
     */

    private $environmentSetup;

     /**
     * @var $sendRequest
     * para instancia o objeto SendRequest
     *
     */

    private $sendRequest;

    /**
     * metodo construtor
     *
     * @return void
     *
     */

    public function __construct()

    {
        $this->environmentSetup = new EnvironmentSetup();
        $this->sendRequest      = new SendRequest();
    }

    /**
     * Método responsável por efetuar um cancelamento de transação de cartão de crédito
     *
     * @param array $dataTransaction
     *
     * @return array $response
     *
     */

    public function cancelTransaction($dataTransaction)
    {
        $environment = $this->environmentSetup->setup();
        $url = $environment['transactional'].'/1/sales/'. $dataTransaction['paymentId'] . '/void';

        $credentials = [
            'MerchantId' => $dataTransaction['merchant_id'],
            'MerchantKey' => $dataTransaction['merchant_key']
        ];

        $response = $this->sendRequest->send('PUT', $url, $credentials);

        return $response;
    }

}
