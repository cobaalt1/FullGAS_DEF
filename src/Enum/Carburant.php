<?php

namespace App\Enum;

enum Carburant: string
{
    case ESSENCE = 'essence';
    case DIESEL = 'diesel';
    case ELECTRIQUE = 'electrique';
    case HYBRIDE = 'hybride';
}