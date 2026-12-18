<?php

namespace Pbo\Marketplace;

require_once('./payment.php');

use Pbo\Marketplace\payment;

class virtualaccount extends payment {

    public function pay() {
        return "bayar via va";
    }

}