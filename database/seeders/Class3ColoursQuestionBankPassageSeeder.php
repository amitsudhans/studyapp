<?php

namespace Database\Seeders;

use App\Models\Answer;
use App\Models\Chapter;
use App\Models\Question;
use App\Models\Standard;
use App\Models\Subject;
use App\Models\Syllabus;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Class3ColoursQuestionBankPassageSeeder extends Seeder
{
    /**
     * Seed a sample Type 9 (Case-Based / Reading Passage) question with 5 sub-questions
     * into the Question Bank for Class 3 English Chapter 1: Colours.
     */
    public function run(): void
    {
        $admin = User::whereHas('profile', fn ($q) => $q->where('type', 3))->first()
            ?? User::find(2);

        if (! $admin) {
            return;
        }

        $syllabus = Syllabus::firstOrCreate(['name' => 'CBSE/NCERT']);
        $standard = Standard::firstOrCreate(
            ['name' => 'Class 3', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(
            ['name' => 'English', 'syllabus_id' => $syllabus->id]
        );
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Chapter 1: Colours', 'subject_id' => $subject->id],
            ['standard_id' => $standard->id, 'syllabus_id' => $syllabus->id]
        );

        $passagePrompt = "Read the passage carefully and answer the questions below:\n\n"
            .'Riya has five bright crayons on her desk: yellow, blue, purple, green and red. '
            .'Her teacher asks the class to arrange the five colour names in alphabetical order. '
            .'Riya looks at the first letter of each word carefully. She puts Blue first, then Green, then Purple, then Red, and Yellow at the end. '
            .'Her teacher smiles and gives Riya a gold star!';

        $subQuestions = [
            [
                'prompt' => 'How many crayons does Riya have on her desk?',
                'correct' => 'Five',
                'options' => ['Three', 'Four', 'Five', 'Six'],
            ],
            [
                'prompt' => 'What does Riya\'s teacher ask the class to do?',
                'correct' => 'Arrange the colour names in alphabetical order',
                'options' => [
                    'Draw a picture of a zoo',
                    'Arrange the colour names in alphabetical order',
                    'Count the benches in class',
                    'Sing a poem aloud',
                ],
            ],
            [
                'prompt' => 'Which colour comes FIRST in alphabetical order?',
                'correct' => 'Blue',
                'options' => ['Yellow', 'Red', 'Blue', 'Green'],
            ],
            [
                'prompt' => 'Which colour comes LAST in alphabetical order?',
                'correct' => 'Yellow',
                'options' => ['Purple', 'Green', 'Red', 'Yellow'],
            ],
            [
                'prompt' => 'What does the teacher give Riya for doing it right?',
                'correct' => 'A gold star',
                'options' => ['A gold star', 'A red ribbon', 'A blue umbrella', 'A storybook'],
            ],
        ];

        DB::transaction(function () use ($admin, $standard, $subject, $chapter, $passagePrompt, $subQuestions) {
            $question = Question::updateOrCreate(
                [
                    'name' => $passagePrompt,
                    'standard_id' => $standard->id,
                    'subject_id' => $subject->id,
                    'chapter_id' => $chapter->id,
                    'type' => 9,
                ],
                [
                    'description' => 'CBSE Section A – Reading Passage (Class 3 English, Chapter 1: Colours)',
                    'marks' => count($subQuestions),
                    'status' => 1,
                    'created_by' => $admin->id,
                    'solution' => 'Alphabetical order of the five colours is: Blue, Green, Purple, Red, Yellow.',
                ]
            );

            $question->answers()->delete();

            foreach ($subQuestions as $sub) {
                $casePayload = [
                    'prompt' => $sub['prompt'],
                    'options' => $sub['options'],
                ];

                Answer::create([
                    'question_id' => $question->id,
                    'name' => $sub['correct'],
                    'match_answer' => json_encode($casePayload),
                    'is_correct' => 1,
                    'status' => 1,
                ]);
            }
        });
    }
}
