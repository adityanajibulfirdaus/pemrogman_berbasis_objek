<?php

namespace Pbo\Marketplace;

require_once('./propertyconstant.php');
require_once('./payment.php');

use Pbo\Marketplace\produk;
use pbo\markeplace\payment;

class jasa {

    use produk;

    public function payment(payment $payment) {

   return $payment->pay();
    }

}