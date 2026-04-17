<?php

namespace App\Enum;

enum Status: string
{
    case INVALID = "invalidated";
    case VALID = " validated";
}
