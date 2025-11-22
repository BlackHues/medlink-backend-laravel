<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            ['name' => 'Dermatology', 'slug' => 'dermatology', 'description' => 'Skin and related diseases'],
            ['name' => 'Orthology', 'slug' => 'orthology', 'description' => 'Bone and joint disorders'],
            ['name' => 'Dentistry', 'slug' => 'dentistry', 'description' => 'Oral health and dental care'],
            ['name' => 'Cardiology', 'slug' => 'cardiology', 'description' => 'Heart and cardiovascular system'],
            ['name' => 'Neurology', 'slug' => 'neurology', 'description' => 'Nervous system disorders'],
            ['name' => 'Pediatrics', 'slug' => 'pediatrics', 'description' => 'Child healthcare'],
            ['name' => 'Gynecology', 'slug' => 'gynecology', 'description' => 'Women\'s reproductive health'],
            ['name' => 'Orthopedics', 'slug' => 'orthopedics', 'description' => 'Musculoskeletal system'],
            ['name' => 'Ophthalmology', 'slug' => 'ophthalmology', 'description' => 'Eye care and vision'],
            ['name' => 'ENT', 'slug' => 'ent', 'description' => 'Ear, Nose, and Throat'],
            ['name' => 'Psychiatry', 'slug' => 'psychiatry', 'description' => 'Mental health'],
            ['name' => 'Emergency Medicine', 'slug' => 'emergency-medicine', 'description' => 'Emergency and trauma care'],
            ['name' => 'General Medicine', 'slug' => 'general-medicine', 'description' => 'General practice and internal medicine'],
            ['name' => 'Surgery', 'slug' => 'surgery', 'description' => 'Surgical procedures'],
            ['name' => 'Anesthesiology', 'slug' => 'anesthesiology', 'description' => 'Anesthesia and pain management'],
            ['name' => 'Radiology', 'slug' => 'radiology', 'description' => 'Medical imaging'],
            ['name' => 'Pathology', 'slug' => 'pathology', 'description' => 'Disease diagnosis'],
            ['name' => 'Oncology', 'slug' => 'oncology', 'description' => 'Cancer treatment'],
            ['name' => 'Urology', 'slug' => 'urology', 'description' => 'Urinary system'],
            ['name' => 'Gastroenterology', 'slug' => 'gastroenterology', 'description' => 'Digestive system'],
        ];

        foreach ($departments as $department) {
            DB::table('departments')->insert([
                'name' => $department['name'],
                'slug' => $department['slug'],
                'description' => $department['description'],
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}


