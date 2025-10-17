<?php

namespace Database\Seeders;

use App\Models\Questions;
use Illuminate\Database\Seeder;

class QuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $questions = [
            // Cluster 1: Perencanaan
            [
                'question_text' => 'Bagaimana kualitas perencanaan program yang telah dibuat?',
                'cluster' => 1,
            ],
            [
                'question_text' => 'Apakah terdapat analisis kebutuhan yang mendalam?',
                'cluster' => 1,
            ],
            
            // Cluster 2: Implementasi
            [
                'question_text' => 'Seberapa efektif implementasi program yang dijalankan?',
                'cluster' => 2,
            ],
            [
                'question_text' => 'Bagaimana tingkat keterlibatan stakeholder dalam implementasi?',
                'cluster' => 2,
            ],
            
            // Cluster 3: Evaluasi
            [
                'question_text' => 'Apakah hasil evaluasi menunjukkan pencapaian target?',
                'cluster' => 3,
            ],
            [
                'question_text' => 'Bagaimana dampak program terhadap target audience?',
                'cluster' => 3,
                
            ]
        ];

        foreach ($questions as $question) {
            Questions::create($question);
        }
    }
}