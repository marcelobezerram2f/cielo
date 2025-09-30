<?php

namespace Criarenet\Cielo;


class   ReturnCodeCare{


    /**
     * Método responsável por selecionar o código de retorno da transação
     *
     * @param array $sale
     *
     * @return array $response
     *
     */

    public function messageCode($sale)
    {
        if (isset($sale['Payment']['ReturnCode'])) {
            if (($sale['Payment']['Status'] <> 10) && ($sale['Payment']['Status'] <> 11)  && ($sale['Payment']['Status'] <> 13)){
                $response = $this->returnStatusOk($sale['Payment']['ReturnCode'], $sale);
                return $response;
            }
        } else {
            //Consulta
            if(isset($sale['RecurrentPayment']['Status'])  || isset($sale['Payment']['Status'])){
                $message  = 'Consulta pagamento Cartão de Crédito';
                $response  = $this->responseMessage($sale, $message);
                return $response;

            } else {
                //Cancelamento
                if (($sale['Status'] == 10) || ($sale['Status'] == 11) || ($sale['Status'] == 13)){
                    $response = $this->returnStatusCancel($sale['ReturnCode'], $sale);
                    return $response;
                }else{
                    $response = $this->returnStatusOk($sale['ReturnCode'], $sale);
                    return $response;
                }
            }
        }
    }



    public function returnStatusOk($returnCode, $sale){
        switch($returnCode){
            case 4:
            case 6:
                $message  = 'Operação realizada com sucesso';
                $response  = $this->responseMessage($sale, $message);
                return $response;
            break;
            case 5:
                $message  = 'Não autorizado pela operadora';
                $response  = $this->responseMessage($sale, $message);
                return $response;
            break;
            case 57:
                $message  = 'Cartão Expirado';
                $response  = $this->responseMessage($sale, $message);
                return $response;
            break;
            case 78:
                $message  = 'Cartão Bloqueado';
                $response  = $this->responseMessage($sale, $message);
                return $response;
                break;
            case 99:
                $message  = 'Tempo de Transação Excedido';
                $response  = $this->responseMessage($sale, $message);
                return $response;
            break;
            case 77:
                $message  = 'Cartão Cancelado';
                $response  = $this->responseMessage($sale, $message);
                return $response;
            break;
            case 70:
                $message  = 'Problemas com o Cartão de Crédito';
                $response  = $this->responseMessage($sale, $message);
                return $response;
            break;
        }
    }

    public function returnStatusCancel($returnCode, $sale){
        switch($returnCode){
            case 6:
                $message = 'Solicitação de cancelamento parcial aprovada com sucesso';
                $response  = $this->responseMessage($sale, $message);
                return $response;
            break;
            case 77:
                $message = 'Venda original não encontrada para cancelamento';
                $response  = $this->responseMessage($sale, $message);
                return $response;
            break;
            case 0:
            case 9:
                $message  = 'Solicitação de cancelamento total aprovada com sucesso';
                $response  = $this->responseMessage($sale, $message);
                return $response;
            break;
            case 72:
                $message  = 'Saldo do lojista insuficiente para cancelamento de venda';
                $response  = $this->responseMessage($sale, $message);
                return $response;
            break;
            case 100:
                $message  = 'Forma de pagamento e/ou Bandeira não permitem cancelamento';
                $response  = $this->responseMessage($sale, $message);
                return $response;
            break;
            case 101:
                $message  = 'Valor de cancelamento solicitado acima do prazo permitido para cancelar';
                $response  = $this->responseMessage($sale, $message);
                return $response;
            break;
            case 102:
                $message  = 'Cancelamento solicitado acima do valor da transação original';
                $response  = $this->responseMessage($sale, $message);
                return $response;
            break;
            case 103:
            case 104:
            case 105:
            case 106:
            case 107:
                $message  = 'Restrição Cadastral. Cancelamento não permitido. Entre em contato com a Central de Cancelamento';
                $response  = $this->responseMessage($sale, $message);
                return $response;
            break;
            case 475:
                $message  = 'Falha no processamento. Por favor, tente novamente';
                $response  = $this->responseMessage($sale, $message);
                return $response;
            break;
        }
    }

    /**
     * Método responsável por gerar o array de responsta para controller
     *
     * @param array $sale
     * @param string $message
     *
     * @return array $respoanse
     *
     */

    public function responseMessage($sale, $message)
    {

        if(isset($sale['Payment'])){
            //Retorno simple transaction
            if (!isset($sale['Payment']['RecurrentPayment'])){
                $response =  [
                    "code" => $sale['Payment']['Tid'],
                    "paymentId" => $sale['Payment']['PaymentId'],
                    "payment_type" => $sale['Payment']['Type'],
                    "status" => $sale['Payment']['Status'],
                    "value" => $sale['Payment']['Amount']/100,
                    "returnMessage" => $message,
                    "transaction_date" => $sale['Payment']['ReceivedDate'],
                    "merchant_order_id" => $sale['MerchantOrderId'],
                    "automatic_capture" => $sale['Payment']['Capture']
                ];

                //Se existe código de retorno
                if (isset($sale['Payment']['ReturnCode'])){
                    $response['returnStatus'] = $sale['Payment']['ReturnCode'];
                }

                //Se existe parcelamento
                if (isset($sale['Payment']['Installments']) && $sale['Payment']['Installments'] > 1){
                    $response['numero_parcelas'] = $sale['Payment']['Installments'];
                }

                //Retorna só na consulta
                if (isset($sale['Payment']['AuthorizationCode'])){
                    $response['authorization_code'] = $sale['Payment']['AuthorizationCode'];
                }
            }else{

                //Retorno recurrent transaction
                $recurrentSale = $sale['Payment']['RecurrentPayment'];
                $response =  [
                    "code" => $sale['Payment']['Tid'],
                    "paymentId" => $sale['Payment']['PaymentId'],
                    "payment_type" => $sale['Payment']['Type'],
                    "status" => $sale['Payment']['Status'],
                    "value" => $sale['Payment']['Amount']/100,
                    "returnStatus" => $sale['Payment']['ReturnCode'],
                    "returnMessage" => $message,
                    "transaction_date" => $sale['Payment']['ReceivedDate']
                ];

                $message = $this->reasonCodeMessage($recurrentSale['ReasonCode']);

                $response['recurrentPayment'] = array(
                    "recurrentPaymentId" =>$recurrentSale['RecurrentPaymentId'],
                    "nextRecurrency" =>$recurrentSale['NextRecurrency'],
                    "interval"=>$recurrentSale['Interval'],
                    "recurrence" => $recurrentSale['Interval'],
                    "reasonCode" => $recurrentSale['ReasonCode'],
                    "reasonMessage" => $message
                );
            }

        } else {

            //Retorno consulta - recurrent transaction
            if (isset($sale['RecurrentPayment'])){
                $recurrentSale = $sale['RecurrentPayment'];
                $statusRecurrentSale = '';
                if (isset($recurrentSale['Status'])) {
                    switch($recurrentSale['Status']){
                        case 1:
                            $statusRecurrentSale = 'Ativa';
                            break;
                        case 2:
                            $statusRecurrentSale = 'Finalizada';
                            break;
                        case 3:
                            $statusRecurrentSale = 'Desativada pelo Lojista';
                            break;
                        case 4:
                            $statusRecurrentSale = 'Desativada por numero de retentativas';
                            break;
                        case 5:
                            $statusRecurrentSale = 'Desativada por cartão de crédito vencido';
                            break;
                        }

                    $response['recurrentPayment'] = array(
                        "recurrentPaymentId" => $recurrentSale['RecurrentPaymentId'],
                        "startDate" => $recurrentSale['StartDate'],
                        "nextRecurrency" => $recurrentSale['NextRecurrency'],
                        "interval"=> $recurrentSale['Interval'],
                        "value" => $recurrentSale['Amount']/100,
                        "merchant_order_id" => $recurrentSale['OrderNumber'],
                        "recurrenceStatus" => $statusRecurrentSale,
                        'recurrenceDay' => $recurrentSale['RecurrencyDay'],
                        "recurrencesQuantity" => $recurrentSale['SuccessfulRecurrences'],
                        "paymentId" => $recurrentSale['RecurrentTransactions'][0]['PaymentId'],
                        "returnMessage" => $message,
                        "recurrenceEndDate" => isset($recurrentSale['EndDate']) ? $recurrentSale['EndDate'] : ''
                    );

                }else{
                    //Retorno consulta sem status - recurrent transaction
                    $response['recurrentPayment'] = array(
                        "recurrentPaymentId" =>$recurrentSale['RecurrentPaymentId'],
                        "nextRecurrency" =>$recurrentSale['NextRecurrency'],
                        "interval"=>$recurrentSale['Interval'],
                        "returnMessage" => $message,
                    );
                }
            }else{
                //Retorno cancelamento
                $response =  [
                    "code" => $sale['Tid'],
                    "authorization_code" => $sale['AuthorizationCode'],
                    "proof_of_sale" => $sale['ProofOfSale'],
                    "returnMessage" => $message,
                ];
            }
        }

    return $response;

    }


    /**
     * Método responsável por selecionar o código de motivos de retornos
     *
     * @param string $erro
     *
     * @return array $response
     *
     */

     public function reasonCodeMessage($reasonCode)
     {

        if (isset($reasonCode)){
            switch($reasonCode){
                case 0:
                    $message = 'Sucesso';
                    return $message;
                break;
                case 1:
                    $message = 'Afiliação não encontrada';
                    return $message;
                break;
                case 2:
                    $message = 'Fundos insuficientes';
                    return $message;
                break;
                case 3:
                    $message = 'Não foi possível obter cartão de crédito';
                    return $message;
                break;
                case 4:
                    $message = 'Falha na conexão com o adquirente';
                    return $message;
                break;
                case 5:
                    $message = 'Tipo de transação inválido';
                    return $message;
                break;
                case 6:
                    $message = 'Plano de pagamento inválido';
                    return $message;
                break;
                case 7:
                    $message = 'Negada';
                    return $message;
                break;
                case 8:
                    $message = 'Agendada';
                    return $message;
                break;
                case 9:
                    $message = 'Esperando';
                    return $message;
                break;
                case 10:
                    $message = 'Autenticado';
                    return $message;
                break;
                case 11:
                    $message = 'Não autenticado';
                    return $message;
                break;
                case 12:
                    $message = 'Problemas com cartão de crédito';
                    return $message;
                break;
                case 13:
                    $message = 'Cartão cancelado';
                    return $message;
                case 14:
                    $message = 'Cartão de crédito bloqueado';
                    return $message;
                break;
                case 15:
                    $message = 'Cartão expirado';
                    return $message;
                break;
                case 16:
                    $message = 'Abortado por Fraude';
                    return $message;
                break;
                case 17:
                    $message = 'Não poderia ser antifraude';
                    return $message;
                break;
                case 18:
                    $message = 'Tente novamente';
                    return $message;
                break;
                case 19:
                    $message = 'Valor inválido';
                    return $message;
                break;
                case 20:
                    $message = 'Problemas com o emissor';
                    return $message;
                break;
                case 21:
                    $message = 'Número de cartão inválido';
                    return $message;
                break;
                case 22:
                    $message = 'Tempo esgotado';
                    return $message;
                break;
                case 23:
                    $message = 'Cartão protegido não está habilitado';
                    return $message;
                break;
                case 24:
                    $message = 'A forma de pagamento não está habilitada';
                    return $message;
                break;
                case 98:
                    $message = 'Recurso não encontrado';
                    return $message;
                break;
                case 99:
                    $message = 'Erro interno';
                    return $message;
                break;
            }
        } else {
            $message = 'Mensagem vazio';
            return $message;
        }
     }

}
