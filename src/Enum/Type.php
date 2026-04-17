<?php

namespace App\Enum;

enum Type: string
{
    case FEEDBACK = 'feedback';
    case ISSUE_REPORT = 'issue_report';
    case SUGGESTION = 'suggestion';
}
