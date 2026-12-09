<?php

namespace App;

enum VoteStatus :int
{
    CASE Null = 0;
    CASE Downvote = 2;
    CASE Upvote = 1;
}
