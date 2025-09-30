<?php

namespace Criarenet\Cielo;


use Criarenet\Cielo\EnvironmentSetup;
use Criarenet\Cielo\SendRequest;

class TransactionConsulting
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
     * Método responsável por efetuar uma consulta de transação de cartão de crédito
     *
     * @param array $dataTransaction
     *
     * @return array $response
     *
     */

    public function callbackSingleTransaction($dataTransaction)
    {
        $environment = $this->environmentSetup->setup();
        if (isset($dataTransaction['paymentId']) && $dataTransaction['paymentId'] <> ''){
            $url = $environment['consulting'].'/1/sales/'. $dataTransaction['paymentId'];
        }else{
            $response =  [
                "code" => 400,
                "returnMessage" => 'Parâmetro paymentId não pode ser nulo ou vazio',
            ];
            return $response;
        }

        $credentials = [
            'MerchantId' => $dataTransaction['merchant_id'],
            'MerchantKey' => $dataTransaction['merchant_key']
        ];

        $response = $this->sendRequest->send('GET', $url, $credentials);

        return $response;
    }



      /**
     * Método responsável por efetuar uma consulta de transação de cartão de crédito
     *
     * @param array $dataTransaction
     *
     * @return array $response
     *
     */

    public function callbackRecurrentTransaction($dataTransaction)
    {
        $environment = $this->environmentSetup->setup();
        if (isset($dataTransaction['recurrentPaymentId']) && $dataTransaction['recurrentPaymentId'] <> ''){
            $url = $environment['consulting'].'/1/RecurrentPayment/' . $dataTransaction['recurrentPaymentId'];
        }else{
            $response =  [
                "code" => 400,
                "returnMessage" => 'Parâmetro recurrentPaymentId não pode ser nulo ou vazio',
            ];
            return $response;
        }

        $credentials = [
            'MerchantId' => $dataTransaction['merchant_id'],
            'MerchantKey' => $dataTransaction['merchant_key']
        ];

        $response = $this->sendRequest->send('GET', $url, $credentials);

        return $response;
    }
}
