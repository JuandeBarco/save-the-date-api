<?php

namespace Database\Seeders;

use App\Enums\PlanEnum;
use App\Models\PlanFeature;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PlanFeatureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /* Basic features */
        $planFeature = new PlanFeature();
        $planFeature->plan_id = PlanEnum::BASIC->value;
        $planFeature->text = 'Un solo evento';
        $planFeature->icon = 'mdi-calendar-outline';
        $planFeature->save();

        $planFeature = new PlanFeature();
        $planFeature->plan_id = PlanEnum::BASIC->value;
        $planFeature->text = 'Máximo 100 invitados';
        $planFeature->icon = 'mdi-account-group-outline';
        $planFeature->save();

        $planFeature = new PlanFeature();
        $planFeature->plan_id = PlanEnum::BASIC->value;
        $planFeature->text = 'Gestión de invitados básica';
        $planFeature->icon = 'mdi-cog-outline';
        $planFeature->save();

        /* Pro features */
        $planFeature = new PlanFeature();
        $planFeature->plan_id = PlanEnum::PRO->value;
        $planFeature->text = 'Gestión de invitados completa';
        $planFeature->icon = 'mdi-check-decagram';
        $planFeature->highlight = true;
        $planFeature->save();

        $planFeature = new PlanFeature();
        $planFeature->plan_id = PlanEnum::PRO->value;
        $planFeature->text = 'Invitados ilimitados';
        $planFeature->icon = 'mdi-infinity';
        $planFeature->save();

        $planFeature = new PlanFeature();
        $planFeature->plan_id = PlanEnum::PRO->value;
        $planFeature->text = 'Envío de invitaciones por WhatsApp';
        $planFeature->icon = 'mdi-whatsapp';
        $planFeature->save();

        $planFeature = new PlanFeature();
        $planFeature->plan_id = PlanEnum::PRO->value;
        $planFeature->text = 'Confirmaciones de asistencia';
        $planFeature->icon = 'mdi-email-check-outline';
        $planFeature->save();

        $planFeature = new PlanFeature();
        $planFeature->plan_id = PlanEnum::PRO->value;
        $planFeature->text = 'Check-in con QR y App';
        $planFeature->icon = 'mdi-qrcode-scan';
        $planFeature->save();

        $planFeature = new PlanFeature();
        $planFeature->plan_id = PlanEnum::PRO->value;
        $planFeature->text = 'Administración de Mesas';
        $planFeature->icon = 'mdi-table-chair';
        $planFeature->save();

        /* Planner features */
        $planFeature = new PlanFeature();
        $planFeature->plan_id = PlanEnum::PLANNER->value;
        $planFeature->text = 'Gestiona múltiples eventos';
        $planFeature->icon = 'mdi-calendar-multiple';
        $planFeature->save();

        $planFeature = new PlanFeature();
        $planFeature->plan_id = PlanEnum::PLANNER->value;
        $planFeature->text = 'Demo de la plataforma';
        $planFeature->icon = 'mdi-presentation';
        $planFeature->save();

        $planFeature = new PlanFeature();
        $planFeature->plan_id = PlanEnum::PLANNER->value;
        $planFeature->text = 'Descuento en el plan PRO para tus clientes';
        $planFeature->icon = 'mdi-cash-multiple';
        $planFeature->save();

        $planFeature = new PlanFeature();
        $planFeature->plan_id = PlanEnum::PLANNER->value;
        $planFeature->text = 'Soporte por WhatsApp';
        $planFeature->icon = 'mdi-whatsapp';
        $planFeature->save();
    }
}
