<?php 

namespace Criarenet\Cielo;

use Illuminate\Support\ServiceProvider;

class CieloServiceProvider extends ServiceProvider 
{

    public function boot()
    {

    }

    public function register()
    {
        $this->app->bind('singlePayment', function () {
            return new SingleCreditCardPayment();
        });

        $this->app->bind('recurrentPayment', function () {
            return new RecurrentCreditCardPayment();
        });

        $this->app->bind('transactionConsulting', function () {
            return new TransactionConsulting();
        });

        $this->app->bind('transactionCancel', function () {
            return new TransactionCancel();
        });
    }
}       