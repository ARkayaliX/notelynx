<?php

namespace App;

enum WithdrawalStatus :int
{
    CASE Pending = 0;
    CASE Paid = 1;
    CASE Decliend = 2;
}
