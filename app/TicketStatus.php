<?php

namespace App;

enum TicketStatus :int
{
    CASE Closed = 0;
    CASE Open = 1;
    CASE Answered = 2;
}
