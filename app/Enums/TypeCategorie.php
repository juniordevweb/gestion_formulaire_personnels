<?php

namespace App\Enums;

enum TypeCategorie: string
{
    case REFERENT_NUMERIQUE      = 'Référent numérique';
    case CHEF_ETABLISSEMENT      = 'Chef établissement';
    case CORRESPONDANT_NUMERIQUE = 'Correspondant numérique';
    case IAN                     = 'IAN';
    case INSPECTEUR              = 'Inspecteur';
    case MAN                     = 'MAN';
    case PERSONNEL_ADMINISTRATIF = 'Personnel administratif';
}