<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. The portfolio OWNER (this is me)
        $owner = User::create([
            'name' => 'Sophie P. Rutol',
            'email' => 'owner@srutol.test',
            'password' => 'pass12345',        // the password is hashed automatically
        ]);
        $owner->is_owner = true;              // mark as the owner
        $owner->email_verified_at = now();    // skip email verification
        $owner->save();

        // 2. A normal user (NOT the owner) to test "access denied"
        $visitor = User::create([
            'name' => 'Visitor Account',
            'email' => 'visitor@srutol.test',
            'password' => 'password',
        ]);
        $visitor->email_verified_at = now();
        $visitor->save();

        // 3. Two sample projects so the portfolio is not empty
        Project::create([
            'title' => 'ROTC Attendance System',
            'description' => 'A system that records and organizes the attendance of ROTC cadets, made to replace manual checking. Not yet published.',
            'category' => 'School Project',
            'project_url' => 'https://drive.google.com/file/d/1zlz4Z37L2VbMLja1AKbxoHvCd3vZg2-X/view',
        ]);

        Project::create([
            'title' => 'Lupong Tagapamayapa System',
            'description' => 'Our thesis project for Barangay Baan KM 3, Butuan City. It gives the Lupon a digital system to help manage barangay cases and records.',
            'category' => 'Thesis',
            'project_url' => 'https://lupong-front.vercel.app/',
        ]);

        Project::create([
            'title' => 'My Basic Portfolio',
            'description' => 'My first simple portfolio website, made to practice web design. Not yet published.',
            'category' => 'Web',
        ]);

        Project::create([
            'title' => 'Enhancing the 7-Eleven CLiQQ App',
            'description' => 'A school redesign concept that improves the 7-Eleven CLiQQ app to make it easier to use. Not published.',
            'category' => 'App Redesign',
        ]);
    }
}
