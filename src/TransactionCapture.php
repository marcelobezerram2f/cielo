<?php

namespace Criarenet\Cielo;

use Criarenet\Cielo\EnvironmentSetup;
use Criarenet\Cielo\SendRequest;


class TransactionCapture{
    //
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
     * Método responsável por fazer a captura transação de cartão de crédito
     *
     * @param array $dataTransaction
     *
     * @return array $response
     *
     */

    public function captureTransaction($dataTransaction)
    {
        $environment = $this->environmentSetup->setup();
        $url = $environment['transactional'].'/1/sales/'. $dataTransaction['paymentId'] . '/Capture';

        $credentials = [
            'MerchantId' => $dataTransaction['merchant_id'],
            'MerchantKey' => $dataTransaction['merchant_key']
        ];

        $response = $this->sendRequest->send('PUT', $url, $credentials);

        //if (is_array($responseUpdate)){
        //    if ($responseUpdate['statusUpdateRecurrence']){
        //        //Retorna a consulta da recurrência
        //        $dataConsultingTransaction = [
        //            'merchant_id' => $dataTransaction['merchant_id'],
	    //            'merchant_key'=> $dataTransaction['merchant_key'],
        //            'recurrentPaymentId' => $dataTransaction['recurrentPaymentId']
        //        ];
        //        $response = $this->transactionConsulting->callbackRecurrentTransaction($dataConsultingTransaction);
        //    }
        //}else{
        //    $response = $responseUpdate;
        //}
        return $response;
    }

}
