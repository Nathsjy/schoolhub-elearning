<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class ProductionSeeder extends Seeder
{
    /**
     * Seed only production-safe baseline roles and initial academic year.
     */
    public function run(): void
    {
        foreach (['admin', 'teacher', 'student'] as $roleName) {
            Role::firstOrCreate([
                'name' => $roleName,
                'guard_name' => 'web',
            ]);
        }

        if (! AcademicYear::exists()) {
            $now = Carbon::now();
            $startYear = $now->month >= 7 ? $now->year : $now->year - 1;
            $semester = $now->month >= 7 ? 'Ganjil' : 'Genap';

            AcademicYear::create([
                'name' => "{$startYear}/".($startYear + 1),
                'semester' => $semester,
                'is_active' => true,
                'start_date' => Carbon::create($startYear, 7, 1),
                'end_date' => Carbon::create($startYear + 1, 6, 30),
            ]);
        }
    }
}
