<?php

namespace Database\Seeders;

use App\Models\Answer;
use App\Models\Chapter;
use App\Models\Exam;
use App\Models\Question;
use App\Models\Standard;
use App\Models\Subject;
use App\Models\Syllabus;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Class3ColoursAssessment2Seeder extends Seeder
{
    /**
     * Seed the 20-question Grammar & Vocabulary CBSE assessment ("Colours, Assessment-2")
     * for Class 3 English Unit 1 / Chapter 1: Colours.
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

        $questionsData = [
            // Compound Words (Page 14: Friend-Words)
            [
                'name' => 'Join the friend-words to make a compound word: rain + bow = ____________',
                'description' => 'SECTION C – GRAMMAR (Compound Words — Page 14)',
                'solution' => 'Joining "rain" and "bow" forms the compound word "rainbow".',
                'options' => [
                    ['raincoat', false],
                    ['rainbow', true],
                    ['raindrop', false],
                    ['rainfall', false],
                ],
            ],
            [
                'name' => 'Join the friend-words to make a compound word: news + paper = ____________',
                'description' => 'SECTION C – GRAMMAR (Compound Words — Page 14)',
                'solution' => 'Joining "news" and "paper" forms "newspaper".',
                'options' => [
                    ['notebook', false],
                    ['newspaper', true],
                    ['newsbox', false],
                    ['newspage', false],
                ],
            ],
            [
                'name' => 'Join the friend-words to make a compound word: blue + berry = ____________',
                'description' => 'SECTION C – GRAMMAR (Compound Words — Page 14)',
                'solution' => 'Joining "blue" and "berry" forms "blueberry".',
                'options' => [
                    ['blackberry', false],
                    ['blueberry', true],
                    ['strawberry', false],
                    ['blueball', false],
                ],
            ],
            [
                'name' => 'Join the friend-words to make a compound word: basket + ball = ____________',
                'description' => 'SECTION C – GRAMMAR (Compound Words — Page 14)',
                'solution' => 'Joining "basket" and "ball" forms "basketball".',
                'options' => [
                    ['football', false],
                    ['basketball', true],
                    ['volleyball', false],
                    ['baseball', false],
                ],
            ],
            [
                'name' => 'Join the friend-words to make a compound word: earth + worm = ____________',
                'description' => 'SECTION C – GRAMMAR (Compound Words — Page 14)',
                'solution' => 'Joining "earth" and "worm" forms "earthworm".',
                'options' => [
                    ['earthball', false],
                    ['earthworm', true],
                    ['silkworm', false],
                    ['bookworm', false],
                ],
            ],

            // Articles: a / an (Pages 8-12)
            [
                'name' => 'Fill in the blank using a/an: Anu eats _____ apple.',
                'description' => 'SECTION C – GRAMMAR (Articles a/an — Page 8)',
                'solution' => '"Apple" begins with a vowel sound ("a"), so we use "an".',
                'options' => [
                    ['a', false],
                    ['an', true],
                    ['are', false],
                    ['two', false],
                ],
            ],
            [
                'name' => 'Fill in the blank using a/an: Usha uses _____ umbrella.',
                'description' => 'SECTION C – GRAMMAR (Articles a/an — Page 12)',
                'solution' => '"Umbrella" begins with a vowel sound ("u"), so we use "an".',
                'options' => [
                    ['a', false],
                    ['an', true],
                    ['is', false],
                    ['are', false],
                ],
            ],
            [
                'name' => 'Fill in the blank using a/an: Esha enjoys _____ elephant ride.',
                'description' => 'SECTION C – GRAMMAR (Articles a/an — Page 9)',
                'solution' => '"Elephant" begins with a vowel sound ("e"), so we use "an".',
                'options' => [
                    ['a', false],
                    ['an', true],
                    ['is', false],
                    ['those', false],
                ],
            ],
            [
                'name' => 'Fill in the blank using a/an: Prema puts _____ pencil in her pocket.',
                'description' => 'SECTION C – GRAMMAR (Articles a/an — Page 11)',
                'solution' => '"Pencil" begins with a consonant sound ("p"), so we use "a".',
                'options' => [
                    ['a', true],
                    ['an', false],
                    ['are', false],
                    ['were', false],
                ],
            ],

            // Subject-Verb Agreement: is / are (Pages 6, 11, 12)
            [
                'name' => 'Fill in the blank using is/are: Six sparrows _____ sitting on a sack.',
                'description' => 'SECTION C – GRAMMAR (is / are — Page 11)',
                'solution' => '"Six sparrows" is plural, so we use "are".',
                'options' => [
                    ['is', false],
                    ['am', false],
                    ['are', true],
                    ['was', false],
                ],
            ],
            [
                'name' => 'Fill in the blank using is/are: Zebras _____ grazing in the zoo.',
                'description' => 'SECTION C – GRAMMAR (is / are — Page 12)',
                'solution' => '"Zebras" is plural, so we use "are".',
                'options' => [
                    ['is', false],
                    ['are', true],
                    ['am', false],
                    ['has', false],
                ],
            ],
            [
                'name' => 'Fill in the blank using is/are: This _____ a green crayon.',
                'description' => 'SECTION C – GRAMMAR (is / are — Page 6)',
                'solution' => '"This" is singular, so we use "is".',
                'options' => [
                    ['is', true],
                    ['are', false],
                    ['am', false],
                    ['were', false],
                ],
            ],

            // Describing Words & Action Words & Naming Words (Pages 4, 7, 8, 11)
            [
                'name' => 'Identify the describing word (adjective) in the sentence: "Radha rolls the red ribbon."',
                'description' => 'SECTION C – GRAMMAR (Describing Words — Page 11)',
                'solution' => '"Red" describes the colour of the ribbon, so it is the describing word.',
                'options' => [
                    ['Radha', false],
                    ['rolls', false],
                    ['red', true],
                    ['ribbon', false],
                ],
            ],
            [
                'name' => 'Which of the following is an action word (verb) from "Let us learn"?',
                'description' => 'SECTION C – GRAMMAR (Action Words — Page 7)',
                'solution' => '"Jump" shows an action, while carrot, potato, and book are naming words.',
                'options' => [
                    ['carrot', false],
                    ['potato', false],
                    ['jump', true],
                    ['book', false],
                ],
            ],
            [
                'name' => 'Identify the action word (verb) from the given words:',
                'description' => 'SECTION C – GRAMMAR (Action Words — Page 7)',
                'solution' => '"Laugh" is an action word; leg, sun, and face are naming words.',
                'options' => [
                    ['leg', false],
                    ['sun', false],
                    ['laugh', true],
                    ['face', false],
                ],
            ],
            [
                'name' => 'Find the naming word (noun) in the sentence: "The little dog is running."',
                'description' => 'SECTION C – GRAMMAR (Naming Words — Page 4)',
                'solution' => '"Dog" is the name of an animal, so it is the naming word (noun).',
                'options' => [
                    ['little', false],
                    ['is', false],
                    ['running', false],
                    ['dog', true],
                ],
            ],

            // Plurals & Jumbled Words (Pages 4, 6, 12)
            [
                'name' => 'Write the plural of "crayon": ____________',
                'description' => 'SECTION C – GRAMMAR (Singular & Plural — Page 4)',
                'solution' => 'Adding "-s" to "crayon" gives the plural "crayons".',
                'options' => [
                    ['crayones', false],
                    ['crayons', true],
                    ['crayon', false],
                    ['crayonies', false],
                ],
            ],
            [
                'name' => 'Write the plural of "box" (from "ox, fox and box"): ____________',
                'description' => 'SECTION C – GRAMMAR (Singular & Plural — Page 12)',
                'solution' => 'Words ending in "-x" take "-es" in the plural: "boxes".',
                'options' => [
                    ['boxs', false],
                    ['boxes', true],
                    ['boxies', false],
                    ['box', false],
                ],
            ],
            [
                'name' => 'Rearrange the letters to find the hidden colour: LEBU – ____________',
                'description' => 'SECTION C – GRAMMAR (Jumbled Letters — Page 6)',
                'solution' => 'Rearranging L-E-B-U gives the colour word "BLUE".',
                'options' => [
                    ['BELL', false],
                    ['BLUE', true],
                    ['LUBE', false],
                    ['BULL', false],
                ],
            ],
            [
                'name' => 'Rearrange the letters to find the hidden colour: RENEG – ____________',
                'description' => 'SECTION C – GRAMMAR (Jumbled Letters — Page 6)',
                'solution' => 'Rearranging R-E-N-E-G gives the colour word "GREEN".',
                'options' => [
                    ['GRAIN', false],
                    ['GREEN', true],
                    ['GREAT', false],
                    ['GRAPE', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData) {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Colours, Assessment-2',
                    'syllabus_id' => $syllabus->id,
                    'standard_id' => $standard->id,
                    'subject_id' => $subject->id,
                    'chapter_id' => $chapter->id,
                ],
                [
                    'created_by' => $admin->id,
                    'type' => 2, // Non-Timed CBSE Assessment
                    'duration' => null,
                    'status' => 1,
                    'total_mark' => 20,
                ]
            );

            $questionSync = [];

            foreach ($questionsData as $qData) {
                $question = Question::updateOrCreate(
                    [
                        'name' => $qData['name'],
                        'standard_id' => $standard->id,
                        'subject_id' => $subject->id,
                        'chapter_id' => $chapter->id,
                    ],
                    [
                        'description' => $qData['description'],
                        'type' => 1, // MCQ
                        'marks' => 1,
                        'status' => 1,
                        'created_by' => $admin->id,
                        'solution' => $qData['solution'],
                    ]
                );

                $question->answers()->delete();
                foreach ($qData['options'] as [$optText, $isCorrect]) {
                    Answer::create([
                        'question_id' => $question->id,
                        'name' => $optText,
                        'is_correct' => $isCorrect ? 1 : 0,
                        'status' => 1,
                    ]);
                }

                $questionSync[$question->id] = ['status' => 1];
            }

            $exam->questions()->sync($questionSync);
            $exam->standards()->sync([$standard->id => ['status' => 1]]);
            $exam->recalculateTotalMarks();
        });
    }
}
