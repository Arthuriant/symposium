<?php

namespace App\Enums;

enum Talktype: string
{
    case LIGHTNING = 'lightning';
    case STANDARD = 'standard';
    case KEYNOTE = 'keynote';
}