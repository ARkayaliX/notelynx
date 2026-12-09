<?php

namespace App;

enum TicketReason :int
{
    CASE Report_a_bug = 1;
    CASE Report_a_violation = 2;
    CASE Suggestion = 3;
    CASE Advertisement = 4;
}
