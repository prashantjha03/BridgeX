<?php

namespace App\Enums;

enum CollaborationStatus: string
{
    case DISCOVERY = 'discovery';
    case ACTIVE = 'active';
    case COMPLETED = 'completed';
    case PAUSED = 'paused';
}
