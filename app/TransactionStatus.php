<?php

namespace App;

enum TransactionStatus :int
{
    CASE Pending = 0;
    CASE Paid = 1;
    CASE Declined = 2;
}
