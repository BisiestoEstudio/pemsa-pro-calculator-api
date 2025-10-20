<?php

namespace App\Enum;

enum CablesPlacement: string
{
    case WithSeparation = 'conSep';
    case WithoutSeparation = 'sinSep';
    case WithLayer = 'conCapa';
}
