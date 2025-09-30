<?php

namespace Criarenet\Cielo;


use Criarenet\Cielo\EnvironmentSetup;
use Criarenet\Cielo\SendRequest;


class SingleCreditCardPayment {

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
     * Método responsável por efetuar uma transação simples cartão de crédito
     *
     * @param array $dataTransaction
     *
     * @return array $response
     *
     */

    public function singleTransaction($dataTransaction)
    {
        $environment = $this->environmentSetup->setup();
        $url = $environment['transactional'].'/1/sales/';

        $credentials = [
            'MerchantId' => $dataTransaction['merchant_id'],
            'MerchantKey' => $dataTransaction['merchant_key']
        ];

        $body = $this->makeQueryBody($dataTransaction);

        $response = $this->sendRequest->send('POST', $url, $credentials, $body);

        return $response;
    }

    public function makeQueryBody($dataTransaction){

        $brand  = ucfirst(strtolower($dataTransaction['brand']));

        if (isset($dataTransaction['amount'])){
            if ($dataTransaction['amount'] <> '' && $dataTransaction['amount'] > 0 ){
                $paymentAmount = intval($dataTransaction['amount'] * 100);
            }else{
                $paymentAmount = -1;
            }
        }else{
            $paymentAmount = -1;
        }

        //Número de parcelas. Se a transação for uma recorrência, o número de parcelas será 1. Para transações parceladas, o número de parcelas será sempre maior que 1
        $installments = isset($dataTransaction['numero_parcelas']) ? $dataTransaction['numero_parcelas'] : 1;

        //Booleano que identifica que a autorização deve ser com captura automática (true) ou não (false) / default (false)
        $capture = isset($dataTransaction['capture']) ? $dataTransaction['capture'] : true;

        $dataBody = [
            'MerchantOrderId' => $dataTransaction['merchant_order_id'],
            'Payment' => [
              'Type' => "CreditCard",
              'Amount' => $paymentAmount,
              'Installments' => $installments,
              'Capture'=> $capture,
              'CreditCard' => [
                  'CardNumber' => $dataTransaction['card_number'],
                  'Holder' => $dataTransaction['holder_name'],
                  'ExpirationDate' => $dataTransaction['expiration_date'],
                  'SecurityCode' => $dataTransaction['security_code'],
                  'Brand' => $brand
                ]
            ]
        ];
        return $dataBody;
    }

}
