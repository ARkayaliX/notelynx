<?php

namespace App;

enum ArticleStatus :int
{
    CASE Reviewing = 0;
    CASE Published = 2;
    CASE Draft = 3;
    CASE Declined = 4;
}
