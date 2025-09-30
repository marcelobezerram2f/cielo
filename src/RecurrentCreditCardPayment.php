<?php

namespace Criarenet\Cielo;

use Criarenet\Cielo\EnvironmentSetup;
use Criarenet\Cielo\SendRequest;
use Criarenet\Cielo\TransactionConsulting;

class RecurrentCreditCardPayment{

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

    private $transactionConsulting;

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
        $this->transactionConsulting = new TransactionConsulting();
    }


    /**
     * Método responsável por efetuar uma transação recorente cartão de crédito
     *
     * @param array $dataTransaction
     *
     * @return array $response
     *
     */


    public function recurrentTransaction($dataTransaction)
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

        //Intervalo da recorrência
        $interval = $this->recurrentSetup($dataTransaction['recurrence']);

        //Número de parcelas. Se a transação for uma recorrência, o número de parcelas será 1.
        $installments = 1;

        //Booleano que identifica que a autorização deve ser com captura automática (true) ou não (false) / default (false)
        $capture = isset($dataTransaction['capture']) ? $dataTransaction['capture'] : true;

        $dataBody = [
            'MerchantOrderId' => $dataTransaction['merchant_order_id'],
            'Payment' => [
            'Type' => "CreditCard",
            'Amount' => $paymentAmount,
            'Installments' => $installments,
            'Capture'=> $capture,
            'RecurrentPayment'=> [
                'AuthorizeNow' => true,
                'Interval' => $interval
            ],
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

    /**
     * Método responsável por desabilitar uma recurrência de cartão de crédito
     *
     * @param array $dataTransaction
     *
     * @return array $response
     *
     */

     public function recurrentTransactionDeactivate($dataTransaction)
     {
         $environment = $this->environmentSetup->setup();
         $url = $environment['transactional'].'/1/RecurrentPayment/'. $dataTransaction['recurrentPaymentId'] . '/Deactivate';

         $credentials = [
             'MerchantId' => $dataTransaction['merchant_id'],
             'MerchantKey' => $dataTransaction['merchant_key']
         ];


         $responseUpdate = $this->sendRequest->send('PUT', $url, $credentials);

         if (is_array($responseUpdate)){
             if ($responseUpdate['statusUpdateRecurrence']){
                 //Retorna a consulta da recurrência
                 $dataConsultingTransaction = [
                     'merchant_id' => $dataTransaction['merchant_id'],
                     'merchant_key'=> $dataTransaction['merchant_key'],
                     'recurrentPaymentId' => $dataTransaction['recurrentPaymentId']
                 ];
                 $response = $this->transactionConsulting->callbackRecurrentTransaction($dataConsultingTransaction);
             }
         }else{
             $response = $responseUpdate;
         }
         return $response;
     }


    /**
     * Método responsável por reabilitar uma recurrência de cartão de crédito
     *
     * @param array $dataTransaction
     *
     * @return array $response
     *
     */

     public function recurrentTransactionReactivate($dataTransaction)
     {
         $environment = $this->environmentSetup->setup();
         $url = $environment['transactional'].'/1/RecurrentPayment/'. $dataTransaction['recurrentPaymentId'] . '/Reactivate';

         $credentials = [
             'MerchantId' => $dataTransaction['merchant_id'],
             'MerchantKey' => $dataTransaction['merchant_key']
         ];


         $responseUpdate = $this->sendRequest->send('PUT', $url, $credentials);

         if (is_array($responseUpdate)){
             if ($responseUpdate['statusUpdateRecurrence']){
                 //Retorna a consulta da recurrência
                 $dataConsultingTransaction = [
                     'merchant_id' => $dataTransaction['merchant_id'],
                     'merchant_key'=> $dataTransaction['merchant_key'],
                     'recurrentPaymentId' => $dataTransaction['recurrentPaymentId']
                 ];
                 $response = $this->transactionConsulting->callbackRecurrentTransaction($dataConsultingTransaction);
             }
         }else{
             $response = $responseUpdate;
         }
         return $response;
     }



    public function recurrentSetup($recurrence)
    {
        switch($recurrence){

            case 1:
                return 'Monthly';
                break;

            case 2:
                return 'Bimonthly';
                break;

            case 3:
                return 'Quarterly';
                break;

            case 6:
                return 'SemiAnnual';
                break;

            case 12:
                return 'Annual';
                break;

        }
    }

}
