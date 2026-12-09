<?php

namespace App;

enum PaymentMethods :int
{
    CASE PayPal = 1;
    CASE Stripe = 2;
}
