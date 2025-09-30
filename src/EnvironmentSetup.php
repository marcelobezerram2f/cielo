<?php

namespace Criarenet\Cielo;

class EnvironmentSetup {

    public function setup()
    {
        $setDotEnv = env("ENVIROMENT_CIELO");
        if($setDotEnv == "SANDBOX") {
            return [
                //'transactional' => 'https://apisandbox.cieloecommerce.cielo.com.br'
                //'consulting' => 'https://apiquerysandbox.cieloecommerce.cielo.com.br'
                'transactional' => env("URL_TRANSACTIONAL"), 
                'consulting' => env("URL_CONSULTING")
            ];
        }
        if ($setDotEnv == "PRODUCTION") {
            return [
                //'transactional' => 'https://api.cieloecommerce.cielo.com.br/'
                //'consulting' => 'https://apiquery.cieloecommerce.cielo.com.br/'
                'transactional' => env("URL_TRANSACTIONAL"), 
                'consulting' => env("URL_CONSULTING")
            ];
        }
    }
}