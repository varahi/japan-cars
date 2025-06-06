<?php

namespace App\Enums;

enum EntityType: string
{
    case INDIVIDUAL = 'individual';
    case LEGAL = 'legal';

    //  case ENTREPRENEUR = 'entrepreneur';
    // Добавьте дополнительные типы по мере необходимости
}
