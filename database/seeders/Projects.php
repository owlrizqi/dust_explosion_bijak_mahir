<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class Projects extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $projects = [
            [
                'name' => 'Alpha Corn Small Explosion',
                'users_id' => 1,
                'company_name' => 'TechSolutions',
                'location' => 'Main Office Alpha Corn',
                'city' => 'Pekan',
                'state' => 'Pahang',
                'description' => 'Initial phase of Project Alpha',
                'date' => Carbon::createFromDate(2024, rand(1, 12), rand(1, 28))->format('Y-m-d'),
                'time' => sprintf('%02d:%02d', rand(0, 23), rand(0, 59)), // Random time in H:i format
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Show Room Beta',
                'users_id' => 3,
                'company_name' => 'TechSolutions',
                'location' => 'Pusat Persembahan Beta',
                'city' => 'Seremban',
                'state' => 'Negeri Sembilan',
                'description' => 'Explosion occur during closing ceremony on Project Beta',
                'date' => Carbon::createFromDate(2024, rand(1, 12), rand(1, 28))->format('Y-m-d'),
                'time' => sprintf('%02d:%02d', rand(0, 23), rand(0, 59)), // Random time in H:i format
                'created_at' => now(),
                'updated_at' => now(),
            ],[
                'name' => 'Beta System Failure',
                'users_id' => 1,
                'company_name' => 'InnoTech',
                'location' => 'Branch Office Beta',
                'city' => 'Kuantan',
                'state' => 'Pahang',
                'description' => 'Failure of the Beta system in production.',
                'date' => Carbon::createFromDate(2024, rand(1, 12), rand(1, 28))->format('Y-m-d'),
                'time' => sprintf('%02d:%02d', rand(0, 23), rand(0, 59)),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Gamma Server Outage',
                'users_id' => 1,
                'company_name' => 'FutureSoft',
                'location' => 'Main Office Gamma',
                'city' => 'Temerloh',
                'state' => 'Pahang',
                'description' => 'Server outage affecting multiple users.',
                'date' => Carbon::createFromDate(2024, rand(1, 12), rand(1, 28))->format('Y-m-d'),
                'time' => sprintf('%02d:%02d', rand(0, 23), rand(0, 59)),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Delta Database Corruption',
                'users_id' => 1,
                'company_name' => 'Tech Innovations',
                'location' => 'Backup Office Delta',
                'city' => 'Bera',
                'state' => 'Pahang',
                'description' => 'Database corruption detected in Delta server.',
                'date' => Carbon::createFromDate(2024, rand(1, 12), rand(1, 28))->format('Y-m-d'),
                'time' => sprintf('%02d:%02d', rand(0, 23), rand(0, 59)),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Epsilon Network Disruption',
                'users_id' => 1,
                'company_name' => 'DataLink',
                'location' => 'Main Office Epsilon',
                'city' => 'Maran',
                'state' => 'Pahang',
                'description' => 'Network disruption affecting remote access.',
                'date' => Carbon::createFromDate(2024, rand(1, 12), rand(1, 28))->format('Y-m-d'),
                'time' => sprintf('%02d:%02d', rand(0, 23), rand(0, 59)),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Zeta Power Outage',
                'users_id' => 1,
                'company_name' => 'Synergy Corp',
                'location' => 'Main Office Zeta',
                'city' => 'Pekan',
                'state' => 'Pahang',
                'description' => 'Power outage affecting critical systems.',
                'date' => Carbon::createFromDate(2024, rand(1, 12), rand(1, 28))->format('Y-m-d'),
                'time' => sprintf('%02d:%02d', rand(0, 23), rand(0, 59)),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Eta Hardware Failure',
                'users_id' => 1,
                'company_name' => 'Alpha Industries',
                'location' => 'Main Office Eta',
                'city' => 'Kuantan',
                'state' => 'Pahang',
                'description' => 'Critical hardware failure in main server.',
                'date' => Carbon::createFromDate(2024, rand(1, 12), rand(1, 28))->format('Y-m-d'),
                'time' => sprintf('%02d:%02d', rand(0, 23), rand(0, 59)),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Theta Security Breach',
                'users_id' => 1,
                'company_name' => 'CyberNet Solutions',
                'location' => 'Main Office Theta',
                'city' => 'Temerloh',
                'state' => 'Pahang',
                'description' => 'Security breach detected in the system.',
                'date' => Carbon::createFromDate(2024, rand(1, 12), rand(1, 28))->format('Y-m-d'),
                'time' => sprintf('%02d:%02d', rand(0, 23), rand(0, 59)),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Iota Backup Failure',
                'users_id' => 1,
                'company_name' => 'DataSafe',
                'location' => 'Backup Office Iota',
                'city' => 'Bera',
                'state' => 'Pahang',
                'description' => 'Backup process failed unexpectedly.',
                'date' => Carbon::createFromDate(2024, rand(1, 12), rand(1, 28))->format('Y-m-d'),
                'time' => sprintf('%02d:%02d', rand(0, 23), rand(0, 59)),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Kappa System Upgrade Failure',
                'users_id' => 1,
                'company_name' => 'TechForward',
                'location' => 'Main Office Kappa',
                'city' => 'Maran',
                'state' => 'Pahang',
                'description' => 'Upgrade of the Kappa system failed.',
                'date' => Carbon::createFromDate(2024, rand(1, 12), rand(1, 28))->format('Y-m-d'),
                'time' => sprintf('%02d:%02d', rand(0, 23), rand(0, 59)),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Lambda Incident Response Drill',
                'users_id' => 1,
                'company_name' => 'SecureTech',
                'location' => 'Main Office Lambda',
                'city' => 'Pekan',
                'state' => 'Pahang',
                'description' => 'Conducting a drill for incident response.',
                'date' => Carbon::createFromDate(2024, rand(1, 12), rand(1, 28))->format('Y-m-d'),
                'time' => sprintf('%02d:%02d', rand(0, 23), rand(0, 59)),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('projects')->insert($projects);

        // Insert project assets
        foreach ($projects as $project) {
            $companyName = DB::table('users')->where('id', $project['users_id'])->value('company_name');
            $date = $project['date'];

            DB::table('project_assets')->insert([
                'img_name' => json_encode(['image1.jpg', 'image2.jpg', 'image3.jpg']),
                'doc_name' => json_encode(['doc1.pdf', 'doc2.pdf', 'doc3.pdf']),
                'img_path' => 'images/CompanyExample/dates',
                'doc_path' => 'documents/CompanyExample/dates',
                'projects_id' => DB::table('projects')->where('name', $project['name'])->value('id'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
