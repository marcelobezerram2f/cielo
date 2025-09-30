<?php

namespace Criarenet\Cielo;


use Criarenet\Cielo\ReturnCodeCare;
use Criarenet\Cielo\ReturnErrorCare;

class SendRequest {

    /**
     * @var $returnCodeCare
     * para instancia o objeto ReturnCodeCare
     *
     */

    private $returnCodeCare;

    /**
     * @var $returnCodeCare
     * para instancia o objeto ReturnCodeCare
     *
     */

    private $returnErrorCare;


    public function __construct()
    {
        $this->returnCodeCare = new ReturnCodeCare();
        $this->returnErrorCare = new ReturnErrorCare();
    }

    public function send($method, $url, $credentials, $content = null)
    {

        $headers = [
            'Accept: application/json',
            'Content-Type: application/json',
            'MerchantId: ' . $credentials['MerchantId'],
            'MerchantKey: ' . $credentials['MerchantKey']
        ];

        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

        switch ($method) {
            case 'GET':
                    break;
            case 'POST':
                curl_setopt($curl, CURLOPT_POST, true);
                break;
            default:
                curl_setopt($curl, CURLOPT_CUSTOMREQUEST, $method);
        }

        if ($content !== null) {
            curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($content));
        }

        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

        $response   = curl_exec($curl);
        $statusCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $responseBody = json_decode($response, true);
        //return $statusCode;
        //return $responseBody;
        curl_close($curl);

        return $this->readResponse($statusCode, $responseBody);

    }


    public function readResponse($statusCode, $responseBody)
    {
        $response = null;

        switch ($statusCode) {
            case 200:
            case 201:
                if (isset($responseBody)){
                    $response = $this->returnCodeCare->messageCode($responseBody);
                }else{
                    $response = ['statusUpdateRecurrence' => true];
                    return $response;
                }
                break;
            case 400:
                $arrayError = array();

                if (isset($responseBody)){
                    $is_array = is_array($responseBody);
                    if ($is_array == false){
                        $responseBody = json_decode($responseBody, true);
                    }

                    foreach ($responseBody as $key => $error) {
                        $dataError = $this->returnErrorCare->messageErro($responseBody[$key]);
                        array_push($arrayError, $dataError);
                    }
                    $response = $arrayError;
                }else{
                    $response = ['statusUpdateRecurrence' => false];
                    return $response;
                }
                break;
            case 404:
                $response = ["code" => $statusCode, "returnMessage" => 'Recurso não encontrado'];
            default:
                $response = ["code" => $statusCode, "returnMessage" => 'Status desconhecido'];
        }

        return response()->json($response,$statusCode);
    }

}
