<?php

namespace Criarenet\Cielo;


class   ReturnErrorCare{


    /**
     * Método responsável por selecionar o código de retorno do erro da transação
     *
     * @param string $erro
     *
     * @return array $response
     *
     */

    public function messageErro($erro)
    {

        if (isset($erro['Code'])){
            switch($erro['Code']){
                case 0:
                    $message = 'Erro interno';
                    $response  = $this->responseErro($erro['Code'], $message);
                    return $response;
                break;
                case 100:
                    $message = 'RequestId é obrigatório';
                    $response  = $this->responseErro($erro['Code'], $message);
                    return $response;
                break;
                case 101:
                    $message = 'MerchantId é obrigatório';
                    $response  = $this->responseErro($erro['Code'], $message);
                    return $response;
                break;
                case 102:
                    $message = 'O tipo de pagamento é obrigatório';
                    $response  = $this->responseErro($erro['Code'], $message);
                    return $response;
                break;
                case 103:
                    $message = 'Caracteres especiais não permitidos no tipo de pagamento';
                    $response  = $this->responseErro($erro['Code'], $message);
                    return $response;
                break;
                case 105:
                    $message = 'Nome do cliente é obrigatório';
                    $response  = $this->responseErro($erro['Code'], $message);
                    return $response;
                break;
                case 106:
                    $message = 'O Id da transação é obrigatório';
                    $response  = $this->responseErro($erro['Code'], $message);
                    return $response;
                break;
                case 108:
                    $message = 'O valor deve ser maior a zero';
                    $response  = $this->responseErro($erro['Code'], $message);
                    return $response;
                break;
                case 113:
                case 999:
                    $message = 'Código de Pagamento Inválido';
                    $response  = $this->responseErro($erro['Code'], $message);
                    return $response;
                break;
                case 114:
                    $message = 'O MerchantId fornecido não está no formato correto';
                    $response  = $this->responseErro($erro['Code'], $message);
                    return $response;
                break;
                case 115:
                case 300:
                    $message = 'O MerchantId fornecido não foi encontrado';
                    $response  = $this->responseErro($erro['Code'], $message);
                    return $response;
                break;
                case 116:
                case 306:
                    $message = 'O MerchantId fornecido está bloqueado';
                    $response  = $this->responseErro($erro['Code'], $message);
                    return $response;
                break;
                case 117:
                    $message = 'O titular do cartão de crédito é obrigatório';
                    $response  = $this->responseErro($erro['Code'], $message);
                    return $response;
                break;
                case 118:
                case 122:
                    $message = 'O número de identificação do pedido MerchantOrderId, é obrigatório';
                    $response  = $this->responseErro($erro['Code'], $message);
                    return $response;
                case 124:
                case 127:
                case 174:
                    $message = 'O número do cartão de crédito é obrigatório';
                    $response  = $this->responseErro($erro['Code'], $message);
                    return $response;
                break;
                case 120:
                    $message = 'IP bloqueado por questões de segurança';
                    $response  = $this->responseErro($erro['Code'], $message);
                    return $response;
                break;
                case 125:
                    $message = 'A data de validade do cartão de crédito é obrigatória';
                    $response  = $this->responseErro($erro['Code'], $message);
                    return $response;
                break;
                case 126:
                    $message = 'A data de validade do cartão de crédito é inválida';
                    $response  = $this->responseErro($erro['Code'], $message);
                    return $response;
                break;
                case 128:
                    $message = 'Comprimento do número do cartão excedido';
                    $response  = $this->responseErro($erro['Code'], $message);
                    return $response;
                break;
                case 131:
                    $message = 'MerchantKey é obrigatório';
                    $response  = $this->responseErro($erro['Code'], $message);
                    return $response;
                break;
                case 132:
                    $message = 'MerchantKey é inválido';
                    $response  = $this->responseErro($erro['Code'], $message);
                    return $response;
                break;
                case 146:
                    $message = 'Comprimento do SecurityCode excedido';
                    $response  = $this->responseErro($erro['Code'], $message);
                    return $response;
                break;
                case 168:
                case 313:
                    $message = 'Pagamento recorrente não encontrado';
                    $response  = $this->responseErro($erro['Code'], $message);
                    return $response;
                break;
                case 169:
                    $message = 'Recorrência não está ativa. Execução paralizada';
                    $response  = $this->responseErro($erro['Code'], $message);
                    return $response;
                break;
                case 171:
                    $message = 'Falha no processamento do pedido - Entre em contato com o suporte Cielo';
                    $response  = $this->responseErro($erro['Code'], $message);
                    return $response;
                break;
                case 172:
                    $message = 'Falha na validação das credenciadas enviadas';
                    $response  = $this->responseErro($erro['Code'], $message);
                    return $response;
                break;
                case 182:
                    $message = 'Bandeira é obrigatória';
                    $response  = $this->responseErro($erro['Code'], $message);
                    return $response;
                break;
                case 213:
                    $message = 'O número do cartão de crédito é inválido';
                    $response  = $this->responseErro($erro['Code'], $message);
                    return $response;
                break;
                case 307:
                case 308:
                case 309:
                case 312:
                    $message = 'Transação não encontrada ou não disponível';
                    $response  = $this->responseErro($erro['Code'], $message);
                    return $response;
                break;
                default:
                    $response  = $this->responseErro($erro['Code'], $erro['Message']);
                    return $response;
                    break;
            }
        } else {
            $message = 'Array vazio';
            $response  = $this->responseErro('00', $message);
            return $response;
        }
    }

    /**
     * Método responsável por gerar o array de responsta para controller
     *
     * @param string $erro
     *
     * @param string $message
     *
     * @return array $respoanse
     *
     */

    public function responseErro($erro, $message){
        $response =  [
            "code" => $erro,
            "returnMessage" => $message,
        ];
        return $response;
    }



}
