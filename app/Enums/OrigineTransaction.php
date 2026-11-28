<?php

namespace App\Enums;

enum OrigineTransaction: string
{
    case MANUELLE = 'manuelle';
    case OBJECTIF_EPARGNE = 'objectif_epargne';
}
