<?php

namespace Database\Seeders;

use App\Models\Intake;
use App\Models\PaymentItem;
use App\Models\Programme;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@miu.ac.ug'],
            [
                'name'     => 'Admissions Officer',
                'email'    => 'admin@miu.ac.ug',
                'password' => Hash::make('password'),
                'role'     => 'ADMISSION_OFFICER',
            ]
        );

        $programmes = [
            [
                'programme_name'         => 'Bachelor of Science in Computer Science',
                'faculty'                => 'Faculty of Computing & Technology',
                'duration_years'         => 3,
                'study_session'          => 'DAY',
                'campus'                 => 'Main Campus',
                'programme_level'        => 'DEGREE',
                'entry_requirements'     => 'Uganda Certificate of Education (UCE) with at least 5 passes including Mathematics and English.',
                'academic_qualification' => 'A-Level',
                'minimum_grades'         => 'Mathematics: B, Physics: C',
            ],
            [
                'programme_name'         => 'Diploma in Business Administration',
                'faculty'                => 'Faculty of Business',
                'duration_years'         => 2,
                'study_session'          => 'EVENING',
                'campus'                 => 'Main Campus',
                'programme_level'        => 'DIPLOMA',
                'entry_requirements'     => 'Uganda Certificate of Education with at least 5 passes.',
                'academic_qualification' => 'O-Level',
                'minimum_grades'         => 'English: C, Mathematics: D',
            ],
            [
                'programme_name'         => 'Certificate in Information Technology',
                'faculty'                => 'Faculty of Computing & Technology',
                'duration_years'         => 1,
                'study_session'          => 'WEEKEND',
                'campus'                 => 'City Campus',
                'programme_level'        => 'CERTIFICATE',
                'entry_requirements'     => 'Uganda Certificate of Education with at least 3 passes.',
                'academic_qualification' => 'O-Level',
                'minimum_grades'         => null,
            ],
        ];

        foreach ($programmes as $data) {
            Programme::firstOrCreate(['programme_name' => $data['programme_name']], $data);
        }

        $intakes = [
            ['name' => 'January 2025 Intake',   'semester_start_date' => '2025-01-13'],
            ['name' => 'May 2025 Intake',        'semester_start_date' => '2025-05-05'],
            ['name' => 'September 2025 Intake',  'semester_start_date' => '2025-09-08'],
        ];

        foreach ($intakes as $data) {
            Intake::firstOrCreate(['name' => $data['name']], $data);
        }

        $paymentItems = [
            ['name' => 'Tuition Fee',          'default_amount' => 1500000, 'frequency' => 'PER_SEMESTER', 'is_mandatory' => true],
            ['name' => 'Registration Fee',     'default_amount' => 50000,   'frequency' => 'ONCE',         'is_mandatory' => true],
            ['name' => 'Library Fee',          'default_amount' => 30000,   'frequency' => 'ANNUAL',       'is_mandatory' => true],
            ['name' => 'Medical/Health Fee',   'default_amount' => 25000,   'frequency' => 'ANNUAL',       'is_mandatory' => false],
            ['name' => 'ICT/Computer Lab Fee', 'default_amount' => 40000,   'frequency' => 'PER_SEMESTER', 'is_mandatory' => false],
        ];

        foreach ($paymentItems as $data) {
            PaymentItem::firstOrCreate(['name' => $data['name']], $data);
        }
    }
}
