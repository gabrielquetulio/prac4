<?php

namespace Database\Seeders;

use App\Models\MuralInspection;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Dedicated administrator account
        $admin = User::updateOrCreate(
            ['username' => 'admin'],
            ['name' => 'Arts Office Administrator', 'email' => 'admin@example.com', 'password' => 'Admin@12345']
        );

        $rows = [
            ['MUR-001', 'Rivers of Home', 'Park', '2026-11-02', 'Good', 0, 'Paint is intact; colors vivid and no cracks observed.'],
            ['MUR-001', 'Rivers of Home', 'Park', '2026-11-16', 'Peeling', 55, 'Large sections of paint peeling along the lower half after heavy rain.'],
            ['MUR-002', 'The Reading Tree', 'School', '2026-11-03', 'Faded', 19, 'Mild fading on the upper branches from direct sun exposure.'],
            ['MUR-003', 'Market Morning', 'Public Market', '2026-11-04', 'Faded', 20, 'Noticeable fading near the stalls; some grime buildup.'],
            ['MUR-004', 'Hands of the Community', 'Community Center', '2026-11-05', 'Damaged', 8, 'Impact damage and a gouge near the center figure.'],
            ['MUR-005', 'Birds Over Davao', 'Park', '2026-11-06', 'Faded', 50, 'Half of the mural has lost color intensity.'],
            ['MUR-006', 'Our Shared Garden', 'School', '2026-11-09', 'Peeling', 12, 'Small peeling patches near the corners.'],
            ['MUR-007', 'Colors of the Coast', 'Public Market', '2026-11-10', 'Good', 0, 'Mural is clean and in excellent condition.'],
        ];

        foreach ($rows as [$code, $name, $site, $date, $cond, $area, $notes]) {
            $admin->muralInspections()->updateOrCreate(
                ['mural_code' => $code, 'inspection_date' => $date],
                [
                    'mural_name' => $name, 'site_type' => $site, 'condition' => $cond,
                    'affected_area_percent' => $area, 'inspection_notes' => $notes,
                    'follow_up_priority' => MuralInspection::calculatePriority($cond, $area),
                ]
            );
        }
    }
}