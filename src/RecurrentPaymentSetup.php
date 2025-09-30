<?php

namespace Criarenet\Cielo;

//use Cielo\API30\Ecommerce\RecurrentPayment;


class RecurrentPaymentSetup{

    public function setup($recurrence)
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
                return 'Semiannual';
                break;
        
            case 12:
                return 'Annual';
                break;

        }
    }

}