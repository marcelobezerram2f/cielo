<?php

namespace Criarenet\Cielo;

use Criarenet\Cielo\EnvironmentSetup;
use Criarenet\Cielo\SendRequest;
use Criarenet\Cielo\TransactionConsulting;


class TransactionUpdate{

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
     * @var $transactionConsulting
     * para instancia o objeto TransactionConsulting
     *
     */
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
     * Método responsável por alterar a data final de uma recurrência de cartão de crédito
     *
     * @param array $dataTransaction
     *
     * @return array $response
     *
     */

    public function updateEndDateRecurrentTransaction($dataTransaction)
    {
        $environment = $this->environmentSetup->setup();
        $url = $environment['transactional'].'/1/RecurrentPayment/'. $dataTransaction['recurrentPaymentId'] . '/EndDate';

        $credentials = [
            'MerchantId' => $dataTransaction['merchant_id'],
            'MerchantKey' => $dataTransaction['merchant_key']
        ];

        $body = $dataTransaction['end_date'];

        $responseUpdate = $this->sendRequest->send('PUT', $url, $credentials, $body);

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
     * Método responsável por alterar o intervalo de uma recurrência de cartão de crédito
     *
     * @param array $dataTransaction
     *
     * @return array $response
     *
     */

     public function updateIntervalRecurrentTransaction($dataTransaction)
     {
         $environment = $this->environmentSetup->setup();
         $url = $environment['transactional'].'/1/RecurrentPayment/'. $dataTransaction['recurrentPaymentId'] . '/Interval';

         $credentials = [
             'MerchantId' => $dataTransaction['merchant_id'],
             'MerchantKey' => $dataTransaction['merchant_key']
         ];

         $body = $dataTransaction['recurrence'];

         $responseUpdate = $this->sendRequest->send('PUT', $url, $credentials, $body);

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
     * Método responsável por alterar o dia de uma recurrência de cartão de crédito
     *
     * @param array $dataTransaction
     *
     * @return array $response
     *
     */

     public function updateDayRecurrentTransaction($dataTransaction)
     {
         $environment = $this->environmentSetup->setup();
         $url = $environment['transactional'].'/1/RecurrentPayment/'. $dataTransaction['recurrentPaymentId'] . '/RecurrencyDay';

         $credentials = [
             'MerchantId' => $dataTransaction['merchant_id'],
             'MerchantKey' => $dataTransaction['merchant_key']
         ];

         $body = $dataTransaction['recurrence_day'];

         $responseUpdate = $this->sendRequest->send('PUT', $url, $credentials, $body);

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
     * Método responsável por alterar o dia de uma recurrência de cartão de crédito
     *
     * @param array $dataTransaction
     *
     * @return array $response
     *
     */

     public function updateAmountRecurrentTransaction($dataTransaction)
     {
         $environment = $this->environmentSetup->setup();
         $url = $environment['transactional'].'/1/RecurrentPayment/'. $dataTransaction['recurrentPaymentId'] . '/Amount';

         $credentials = [
             'MerchantId' => $dataTransaction['merchant_id'],
             'MerchantKey' => $dataTransaction['merchant_key']
         ];

         if (isset($dataTransaction['amount'])){
            if ($dataTransaction['amount'] <> '' && $dataTransaction['amount'] > 0 ){
                $paymentAmount = intval($dataTransaction['amount'] * 100);
            }else{
                $paymentAmount = -1;
            }
        }else{
            $paymentAmount = -1;
        }

        $body = $paymentAmount;

         $responseUpdate = $this->sendRequest->send('PUT', $url, $credentials, $body);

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
     * Método responsável por alterar a data do próximo pagamento de uma recurrência de cartão de crédito
     *
     * @param array $dataTransaction
     *
     * @return array $response
     *
     */

     public function updateNextPaymentDateRecurrentTransaction($dataTransaction)
     {
         $environment = $this->environmentSetup->setup();
         $url = $environment['transactional'].'/1/RecurrentPayment/'. $dataTransaction['recurrentPaymentId'] . '/NextPaymentDate';

         $credentials = [
             'MerchantId' => $dataTransaction['merchant_id'],
             'MerchantKey' => $dataTransaction['merchant_key']
         ];

         $body = $dataTransaction['next_payment_date'];

         $responseUpdate = $this->sendRequest->send('PUT', $url, $credentials, $body);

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
     * Método responsável por alterar os dados de uma recurrência de cartão de crédito
     *
     * @param array $dataTransaction
     *
     * @return array $response
     *
     */

     public function updateDataRecurrentTransaction($dataTransaction)
     {
         $environment = $this->environmentSetup->setup();
         $url = $environment['transactional'].'/1/RecurrentPayment/'. $dataTransaction['recurrentPaymentId'] . '/Payment';

         $credentials = [
             'MerchantId' => $dataTransaction['merchant_id'],
             'MerchantKey' => $dataTransaction['merchant_key']
         ];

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

         $body = [
            'Type' => "CreditCard",
            'Amount' => $paymentAmount,
            'Installments' => 1,
            'CreditCard' => [
                  'CardNumber' => $dataTransaction['card_number'],
                  'Holder' => $dataTransaction['holder_name'],
                  'ExpirationDate' => $dataTransaction['expiration_date'],
                  'Brand' => $brand
                ]
        ];

        $responseUpdate = $this->sendRequest->send('PUT', $url, $credentials, $body);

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

}
