<?php

namespace App\Enums;

enum LinkRequestStatusEnum: string
{
    case Pending = 'pending';
    case Accepted = 'accepted';
    case Declined = 'declined';
    case Expired = 'expired';
}
