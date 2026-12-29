<?php

namespace App\Enums;

enum ConsentTypeEnum: string
{
    case HealthDataProcessing = 'health_data_processing';
    case NutritionistAccess = 'nutritionist_access';
}
