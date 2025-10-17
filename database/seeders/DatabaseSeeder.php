<?php

namespace Database\Seeders;

use App\Models\Period;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            QuestionsSeeder::class
        ]);

        DB::table('opds')->insert([
            [
                'name' => 'Dinas Pendidikan',
                'address' => 'Jl. Merdeka No. 1, Jakarta',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Dinas Kesehatan',
                'address' => 'Jl. Sudirman No. 25, Bandung',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Dinas Perhubungan',
                'address' => 'Jl. Gatot Subroto No. 12, Surabaya',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Dinas Sosial',
                'address' => 'Jl. Ahmad Yani No. 8, Yogyakarta',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Dinas Pariwisata',
                'address' => 'Jl. Diponegoro No. 30, Denpasar',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        DB::table('users')->insert([
            [
                'username'   => 'superadmin',
                'email'      => 'superadmin@gmail.com',
                'password'   => Hash::make('123'),
                'role'       => 'Super Admin',
                'opd_id'     => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'username'   => 'admin',
                'email'      => 'admin1@gmail.com',
                'password'   => Hash::make('123'),
                'role'       => 'Admin',
                'opd_id'     => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'username'   => 'supervisor',
                'email'      => 'supervisor1@gmail.com',
                'password'   => Hash::make('123'),
                'role'       => 'Supervisor',
                'opd_id'     => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'username'   => 'user',
                'email'      => 'user@gmail.com',
                'password'   => Hash::make('123'),
                'role'       => 'User',
                'opd_id'     => 1, // Dinas Pendidikan
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'username'   => 'user1',
                'email'      => 'user1@gmail.com',
                'password'   => Hash::make('123'),
                'role'       => 'User',
                'opd_id'     => 2, // Dinas Kesehatan
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'username'   => 'user2',
                'email'      => 'user2@gmail.com',
                'password'   => Hash::make('123'),
                'role'       => 'User',
                'opd_id'     => 3, // Dinas Perhubungan
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'username'   => 'user3',
                'email'      => 'user3@gmail.com',
                'password'   => Hash::make('123'),
                'role'       => 'User',
                'opd_id'     => 4, // Dinas Sosial
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);

        
        // $answers = [];

        // $questionis = DB::table('questions')->get();

        // $users = DB::table('users')
        //     ->where('role', 'User')
        //     ->pluck('id');

        // // Draft
        // foreach ($users as $userId) {
        //     foreach ($questionis as $question) {
        //         $answers[] = [
        //             'user_id' => $userId,
        //             'question_id' => $question->id,
        //             'answer_text' => rand(0, 1) ? 'Ya' : 'Tidak',
        //             'status_user' => 'draft',
        //             'status_sp' => '',
        //             'url_link' => 'https://scholar.google.com/',
        //             'created_at' => Carbon::now(),
        //             'updated_at' => Carbon::now(),
        //         ];
        //     }
        // }

        // Submitted
        // foreach ($users as $userId) {
        //     foreach ($questionis as $question) {
        //         $answers[] = [
        //             'user_id' => $userId,
        //             'question_id' => $question->id,
        //             'answer_text' => rand(0, 1) ? 'Ya' : 'Tidak',
        //             'status_user' => 'submitted',
        //             'status_sp' => '',
        //             'url_link' => 'https://scholar.google.com/',
        //             'created_at' => Carbon::now(),
        //             'updated_at' => Carbon::now(),
        //         ];
        //     }
        // }

        // Score
        // foreach ($users as $userId) {
        //     foreach ($questionis as $question) {
        //         $answers[] = [
        //             'user_id' => $userId,
        //             'question_id' => $question->id,
        //             'answer_text' => rand(0, 1) ? 'Ya' : 'Tidak',
        //             'status_user' => 'submitted',
        //             'status_sp' => 'accepted',
        //             'score' => 5,
        //             'url_link' => 'https://scholar.google.com/',
        //             'created_at' => Carbon::now(),
        //             'updated_at' => Carbon::now(),
        //         ];
        //     }
        // }

        // DB::table('answers')->insert($answers);

        // 1. Period sekarang sampai 1 bulan ke depan (active)
        Period::create([
            'name' => 'Periode Sekarang',
            'start_date' => Carbon::now()->format('Y-m-d'),
            'end_date' => Carbon::now()->addMonth()->format('Y-m-d'),
            'status' => 'active',
        ]);

        // 2. Period 2 bulan lalu sampai 1 bulan lalu (active)
        // Period::create([
        //     'name' => 'Periode Lalu',
        //     'start_date' => Carbon::now()->subMonths(2)->format('Y-m-d'),
        //     'end_date' => Carbon::now()->subMonth()->format('Y-m-d'),
        //     'status' => 'active',
        // ]);
    }
}
