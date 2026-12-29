<?php

namespace App\Enums;

enum AssetCondition: string
{
    case Good = 'Baik';
    case MinorDamage = 'Rusak Ringan';
    case MajorDamage = 'Rusak Berat';
}
