<?php

namespace App\Enums;

enum SituationHandicap: string
{
    case AUCUN   = 'Aucun';
    case AUDITIF = 'Auditif';
    case AUTRE   = 'Autre';
    case MOTEUR  = 'Moteur';
    case VISUEL  = 'Visuel';
}