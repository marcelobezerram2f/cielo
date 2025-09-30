O módulo do gateway de pagamento por cartão de crédito Cielo foi implementado através de sistema de pacote para implementar esse módulo é necessário seguir os passos abaixo:

no arquivo ***composer.json*** insira:
```
"repositories": [
       {
           "type": "composer",
           "url": "https://nexus.criarenet.com/repository/composer",
           "options" : {
            "ssl" : {
              "cafile" : "/etc/ssl/certs/cacert.pem"
            }
          }
       }
   ],
   "require": {
       ...
       "criarenet/cielo": "^1.0"
   }
```

na linha de comando digite:

`composer require criarenet/cielo`

Após a baixa do pacote, é necessáŕio incluir o service provider do pacote para que os métodos de controller e, ou repositories possam acessar as funcionalidades do pacote.

**config/app.php**

```
   'providers' => [

        /*
         * Laravel Framework Service Providers...
         */
         
         ...
        \Criarenet\Cielo\CieloServiceProvider::class,

         ...
```

É necessáŕio incluir no arquivo .env para acessar as funcionalidades do pacote:

**Variáveis: ambiente e url´s da cielo**

```

  ENVIROMENT_CIELO=SANDBOX
  URL_TRANSACTIONAL="https://apisandbox.cieloecommerce.cielo.com.br"
  URL_CONSULTING="https://apiquerysandbox.cieloecommerce.cielo.com.br"

  ENVIROMENT_CIELO=PRODUCTION
  URL_TRANSACTIONAL="https://api.cieloecommerce.cielo.com.br"
  URL_CONSULTING="https://apiquery.cieloecommerce.cielo.com.br"

```


Certifique-se que a classe que invocará o pacote esteja com os imports invocados.

```
use Criarenet\Cielo\SingleCreditCardPayment;
use Criarenet\Cielo\RecurrentCreditCardPayment;
use Criarenet\Cielo\TransactionConsulting;
use Criarenet\Cielo\TransactionCancel;
use Criarenet\Cielo\TransactionUpdate;


``` 
**Gerando uma cobrança simples**

```
$dataTransaction['brand']             = "Bandeira do cartão";
$dataTransaction['merchant_id']       = "Id de identificação do vendedor";
$dataTransaction['merchant_key']      = "Chave de identificação do vendedor";
$dataTransaction['merchant_order_id'] = "Número que identificação o pedido";
$dataTransaction['client_name']       = "Nome do comprador";
$dataTransaction['amount']            = "Valor da transação";
$dataTransaction['security_code']     = "CVV";
$dataTransaction['expiration_date']   = "Data de vencimento do cartão"
$dataTransaction['card_number']       = "Número do cartão"
$dataTransaction['holder_name']       = "Nome impresso do cartão";
$dataTransaction['numero_parcelas']   = "Número de parcelas (Default 1)";

$singleCreditCardPayment = new SingleCreditCardPayment();

$singleCreditCardPayment->singleTransaction($dataTransaction);

```

**Gerando uma cobrança recorrente**


```
$dataTransaction['brand']             = "Bandeira do cartão";
$dataTransaction['merchant_id']       = "Id de identificação do vendedor";
$dataTransaction['merchant_key']      = "Chave de identificação do vendedor";
$dataTransaction['merchant_order_id'] = "Número que identifica o pedido";
$dataTransaction['client_name']       = "Nome do comprador";
$dataTransaction['amount']            = "Valor da transação";
$dataTransaction['security_code']     = "CVV";
$dataTransaction['expiration_date']   = "Data de vencimento do cartão"
$dataTransaction['card_number']       = "Numero do cartão"
$dataTransaction['holder_name']       = "Nome impresso do cartão";
$dataTransaction['recurrence']        = // 1 - mensal, 2 - bimestral, 3 - trimestral, 6 - semestral ou 12 - anual

$recurrentCreditCardPayment = new RecurrentCreditCardPayment();

$recurrentCreditCardPayment->recurrentTransaction($dataTransaction);
```

**Para capturar uma transação simples/recorrente**

```
$dataTransaction['merchant_id']  = "Id de identificação do vendedor";
$dataTransaction['merchant_key'] = "Chave de identificação do vendedor";
$dataTransaction['paymentId']    =  "Id de pagamento que retorna no registro da transação";

$transactionCapture = new TransactionCapture();
$transactionCapture->captureTransaction($dataTransaction);

RECORRENTE

$dataTransaction['merchant_id']        = "Id de identificação do vendedor";
$dataTransaction['merchant_key']       = "Chave de identificação do vendedor";
$dataTransaction['recurrentPaymentId'] = "Id de pagamento que retorna no registro da transação";

$transactionConsulting = new TransactionConsulting();

$transactionConsulting->callbackRecurrentTransaction($dataTransaction);

```

**Para consultar o status de uma transação simples/recorrente**

```
SIMPLES

$dataTransaction['merchant_id']  = "Id de identificação do vendedor";
$dataTransaction['merchant_key'] = "Chave de identificação do vendedor";
$dataTransaction['paymentId']    =  "Id de pagamento que retorna no registro da transação";

$transactionConsulting = new TransactionConsulting();
$transactionConsulting->callbackSingleTransaction($dataTransaction);

RECORRENTE

$dataTransaction['merchant_id']        = "Id de identificação do vendedor";
$dataTransaction['merchant_key']       = "Chave de identificação do vendedor";
$dataTransaction['recurrentPaymentId'] = "Id de pagamento que retorna no registro da transação";

$transactionConsulting = new TransactionConsulting();

$transactionConsulting->callbackRecurrentTransaction($dataTransaction);

```

**Para cancelar o status de uma transação simples/recorrente**

```
$dataTransaction['merchant_id']  = "Id de identificação do vendedor";
$dataTransaction['merchant_key'] = "Chave de identificação do vendedor";
$dataTransaction['paymentId']    =  "Id de pagamento que retorna no registro da transação";

$transactionCancel = new TransactionCancel();

$transactionCancel->cancelTransaction($dataTransaction);
```

**Para alterar a data final de uma transação recorrente**

```
$dataTransaction['merchant_id']        = "Id de identificação do vendedor";
$dataTransaction['merchant_key']       = "Chave de identificação do vendedor";
$dataTransaction['recurrentPaymentId'] = "Id de pagamento que retorna no registro da transação";
$dataTransaction['end_date']           = "Data para termino da recorrência";

$this->updateTransaction = new TransactionUpdate();

$updateTransaction->updateEndDateRecurrentTransaction($dataTransaction);
```

**Para alterar o intervalo de uma transação recorrente**

```
$dataTransaction['merchant_id']        = "Id de identificação do vendedor";
$dataTransaction['merchant_key']       = "Chave de identificação do vendedor";
$dataTransaction['recurrentPaymentId'] = "Id de pagamento que retorna no registro da transação;
$dataTransaction['recurrence']         = // 1 - mensal, 2 - bimestral, 3 - trimestral, 6 - semestral ou 12 - anual;

$this->updateTransaction = new TransactionUpdate();

$updateTransaction->updateIntervalRecurrentTransaction($dataTransaction);
```

**Para alterar o dia de uma transação recorrente**

```
$dataTransaction['merchant_id']        = "Id de identificação do vendedor";
$dataTransaction['merchant_key']       = "Chave de identificação do vendedor";
$dataTransaction['recurrentPaymentId'] = "Id de pagamento que retorna no registro da transação;
$dataTransaction['recurrence_day']     = "Dia da Recorrência // 1 a 31";

$this->updateTransaction = new TransactionUpdate();

$updateTransaction->updateDayRecurrentTransaction($dataTransaction);
```

**Para alterar o valor de uma transação recorrente**

```
$dataTransaction['merchant_id']        = "Id de identificação do vendedor";
$dataTransaction['merchant_key']       = "Chave de identificação do vendedor";
$dataTransaction['recurrentPaymentId'] = "Id de pagamento que retorna no registro da transação;
$dataTransaction['amount']             = "Valor da transação";

$this->updateTransaction = new TransactionUpdate();

$updateTransaction->updateAmountRecurrentTransaction($dataTransaction);
```

**Para alterar a próxima data de pagamento de uma transação recorrente**

```
$dataTransaction['merchant_id']        = "Id de identificação do vendedor";
$dataTransaction['merchant_key']       = "Chave de identificação do vendedor";
$dataTransaction['recurrentPaymentId'] = "Id de pagamento que retorna no registro da transação;
$dataTransaction['next_payment_date']  = "Data de pagamento da próxima recorrência // yyyy-mm-dd";

$this->updateTransaction = new TransactionUpdate();

$updateTransaction->updateNextPaymentDateRecurrentTransaction($dataTransaction);
```

**Para desabilitar uma transação recorrente**

```
$dataTransaction['merchant_id']        = "Id de identificação do vendedor";
$dataTransaction['merchant_key']       = "Chave de identificação do vendedor";
$dataTransaction['recurrentPaymentId'] = "Id de pagamento que retorna no registro da transação;

$recurrentCreditCardPayment = new RecurrentCreditCardPayment();

$recurrentCreditCardPayment->recurrentTransactionDeactivate($dataTransaction);
```

**Para reabilitar uma transação recorrente**

```
$dataTransaction['merchant_id']        = "Id de identificação do vendedor";
$dataTransaction['merchant_key']       = "Chave de identificação do vendedor";
$dataTransaction['recurrentPaymentId'] = "Id de pagamento que retorna no registro da transação;

$recurrentCreditCardPayment = new RecurrentCreditCardPayment();

$recurrentCreditCardPayment->recurrentTransactionReactivate($dataTransaction);
```
