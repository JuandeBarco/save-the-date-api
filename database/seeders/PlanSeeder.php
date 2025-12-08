<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $plan = new Plan();
        $plan->slug = 'basic';
        $plan->name = 'Básico';
        $plan->description = 'Ideal para la administración de eventos pequeños';
        $plan->button_text = 'Crear cuenta gratis';
        $plan->save();

        $plan = new Plan();
        $plan->slug = 'pro';
        $plan->name = 'Pro';
        $plan->description = 'Todo incluido para el gran día';
        $plan->button_text = '¡Lo quiero!';
        $plan->isPopular = 1;
        $plan->save();

        $plan = new Plan();
        $plan->slug = 'planner';
        $plan->name = 'Planner';
        $plan->description = 'Exclusivo para organizadores de eventos';
        $plan->button_text = 'Contactar a ventas';
        $plan->save();
    }
}
