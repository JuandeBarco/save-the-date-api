<?php

namespace App\Enums;

enum PlanEnum: int
{
    case BASIC = 1;
    case PRO = 2;
    case PLANNER = 3;

    public function name(): string
    {
        return match ($this) {
            self::BASIC => 'Básico',
            self::PRO => 'Pro',
            self::PLANNER => 'Planner',
        };
    }
}
