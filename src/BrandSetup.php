<?php

namespace Criarenet\Cielo;

//use Cielo\API30\Ecommerce\CreditCard;

class   BrandSetup{

    public function setup($brand)
    {
        switch($brand){
            /**
             * Bandeira Visa
             */
            case 'VISA' : 
                return 'Visa';
                break;

            /**
             * Bandeira Mastercard
             */
            case 'MASTERCARD' :
                return 'Mastercard';
                break;

            /**
             * Bandeira American Express
             */
            case 'AMEX' : 
                return 'Amex';
                break;
            /**
             * Bandeira ELO
             */
            case 'ELO' : 
                return 'Elo';
                break;

            /**
             * Bandeira Aura
             */
            case 'AURA' : 
                return 'Aura';
                break;
            /**
             * Bandeira JCB
             */
            case 'JCB' : 
                return 'JCB';
                break;

            /**
             * Bandeira Diners
             */
            case 'DINERS' : 
                return 'Diners';
                break;

            /**
             * Bandeira Discover
             */
            case 'DISCOVER' : 
                return 'Discover';
                break;

            /**
             * Bandeira Hipercard
             */
            case 'HIPERCARD' : 
                return 'Hipercard';
                break;

                 /**
             * Bandeira Hiper
             */
            case 'HIPER' : 
                return 'Hiper';
                break;
        }
        
    }

}