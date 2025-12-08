<?php

namespace Database\Seeders;

use App\Enums\PlanEnum;
use App\Models\PlanPrice;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PlanPriceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $planPrice = new PlanPrice();
        $planPrice->plan_id = PlanEnum::BASIC->value;
        $planPrice->price = 0.00;
        $planPrice->currency = 'MXN';
        $planPrice->save();

        $planPrice = new PlanPrice();
        $planPrice->plan_id = PlanEnum::PRO->value;
        $planPrice->price = 199.00;
        $planPrice->currency = 'MXN';
        $planPrice->save();

        $planPrice = new PlanPrice();
        $planPrice->plan_id = PlanEnum::PLANNER->value;
        $planPrice->save();
    }
}
