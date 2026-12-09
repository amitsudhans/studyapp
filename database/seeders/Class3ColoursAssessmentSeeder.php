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

class Class3ColoursAssessmentSeeder extends Seeder
{
    /**
     * Seed the 15-question CBSE assessment for Class 3 English Chapter 1: Colours.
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
            [
                'name' => 'In the picture story "Fun with Friends", where were the duck and the hen going?',
                'description' => 'CBSE Reading Comprehension — Unit 1 Picture Story',
                'solution' => 'The duck invited the hen and her chicks to go to the village fair together.',
                'options' => [
                    ['To the city zoo', false],
                    ['To the village fair', true],
                    ['To the mountain peak', false],
                    ['To the railway station', false],
                ],
            ],
            [
                'name' => 'How did the hen and her chicks cross the stream safely?',
                'description' => 'CBSE Reading Comprehension — Problem Solving & Teamwork',
                'solution' => 'Because the hen and chicks could not swim, the hen rode on the duck\'s back and the chicks rode on the ducklings\' backs.',
                'options' => [
                    ['They built a wooden bridge', false],
                    ['They swam across by themselves', false],
                    ['The hen rode on the duck and chicks rode on the ducklings', true],
                    ['They crossed on a paper boat', false],
                ],
            ],
            [
                'name' => 'Match the animal with its correct young one: Duck → ______, Hen → ______.',
                'description' => 'CBSE Vocabulary — Animals and Young Ones',
                'solution' => 'The young one of a duck is a duckling, and the young one of a hen is a chick.',
                'options' => [
                    ['Kitten, Calf', false],
                    ['Duckling, Chick', true],
                    ['Puppy, Cub', false],
                    ['Calf, Duckling', false],
                ],
            ],
            [
                'name' => 'Which pair of animal and young one is INCORRECT?',
                'description' => 'CBSE Vocabulary — Animals and Young Ones',
                'solution' => 'A cow\'s young one is a calf, while a dog\'s young one is a puppy.',
                'options' => [
                    ['Cow — Calf', false],
                    ['Cat — Kitten', false],
                    ['Dog — Puppy', false],
                    ['Cow — Kitten', true],
                ],
            ],
            [
                'name' => 'In the poem "Colours", how can the two children have a full pack of crayons?',
                'description' => 'CBSE Poetry Comprehension — Chapter 1: Colours',
                'solution' => 'By sharing their crayons with each other, both children get all the colours they need.',
                'options' => [
                    ['By hiding their crayons', false],
                    ['By sharing their crayons together', true],
                    ['By throwing away broken crayons', false],
                    ['By using only black crayons', false],
                ],
            ],
            [
                'name' => 'Which two colours did the children specifically need from each other in the poem?',
                'description' => 'CBSE Poetry Extract — Chapter 1: Colours',
                'solution' => 'The poem says: "I need the red and you need the black."',
                'options' => [
                    ['Red and Black', true],
                    ['Pink and White', false],
                    ['Orange and Brown', false],
                    ['Grey and Silver', false],
                ],
            ],
            [
                'name' => 'Rearrange the jumbled letters "LYLEWO" and "RUPPEL" to find the hidden colours:',
                'description' => 'CBSE Word Building — Colour Name Anagrams',
                'solution' => 'LYLEWO rearranges to YELLOW, and RUPPEL rearranges to PURPLE.',
                'options' => [
                    ['BLUE and GREEN', false],
                    ['YELLOW and PURPLE', true],
                    ['BROWN and ORANGE', false],
                    ['YELLOW and PINK', false],
                ],
            ],
            [
                'name' => 'Which consonant blend begins ALL of these words: "crab, crane, crow, cradle"?',
                'description' => 'CBSE Phonics — Consonant Blends',
                'solution' => 'All four words begin with the consonant blend "cr-".',
                'options' => [
                    ['gr-', false],
                    ['cr-', true],
                    ['dr-', false],
                    ['pr-', false],
                ],
            ],
            [
                'name' => 'Which group of words begins with the "pr-" consonant blend?',
                'description' => 'CBSE Phonics — Consonant Blends',
                'solution' => 'Prince, princess, prize, pray, and present all begin with "pr-".',
                'options' => [
                    ['green, grey, grass, grapes', false],
                    ['draw, drum, dress, drop', false],
                    ['prince, princess, prize, present', true],
                    ['crayon, crab, crow, crane', false],
                ],
            ],
            [
                'name' => 'In the Stroop Colour-Naming Game, if the word "YELLOW" is printed in GREEN ink, what should you say aloud?',
                'description' => 'CBSE Critical Thinking — Colour Recognition',
                'solution' => 'In the game, you must read out the INK colour (GREEN), not the written word.',
                'options' => [
                    ['YELLOW', false],
                    ['GREEN', true],
                    ['BLUE', false],
                    ['ORANGE', false],
                ],
            ],
            [
                'name' => 'Which set contains ONLY Action Words (Verbs)?',
                'description' => 'CBSE Grammar — Action Words / Verbs',
                'solution' => 'Laugh, dance, swim, and jump are all action words (verbs). Carrot, potato, book, and face are naming words.',
                'options' => [
                    ['carrot, leg, book, cat', false],
                    ['laugh, dance, swim, jump', true],
                    ['potato, sleep, sun, face', false],
                    ['run, book, smile, tree', false],
                ],
            ],
            [
                'name' => 'Arrange these five colours in correct A–Z alphabetical order: YELLOW, BLUE, PURPLE, GREEN, RED.',
                'description' => 'CBSE Grammar — Alphabetical Ordering',
                'solution' => 'Looking at the first letters (B, G, P, R, Y): BLUE, GREEN, PURPLE, RED, YELLOW.',
                'options' => [
                    ['BLUE, GREEN, PURPLE, RED, YELLOW', true],
                    ['BLUE, PURPLE, GREEN, RED, YELLOW', false],
                    ['GREEN, BLUE, PURPLE, YELLOW, RED', false],
                    ['RED, BLUE, GREEN, PURPLE, YELLOW', false],
                ],
            ],
            [
                'name' => 'Arrange these five fruits in alphabetical order: CHERRY, APPLE, GRAPES, BANANA, ORANGE.',
                'description' => 'CBSE Grammar — Alphabetical Ordering',
                'solution' => 'Looking at A, B, C, G, O: APPLE, BANANA, CHERRY, GRAPES, ORANGE.',
                'options' => [
                    ['APPLE, CHERRY, BANANA, GRAPES, ORANGE', false],
                    ['APPLE, BANANA, CHERRY, GRAPES, ORANGE', true],
                    ['BANANA, APPLE, CHERRY, ORANGE, GRAPES', false],
                    ['CHERRY, APPLE, BANANA, GRAPES, ORANGE', false],
                ],
            ],
            [
                'name' => 'Which of these is a correct Compound Word ("friend-word") formed from "earth" + "worm" and "news" + "paper"?',
                'description' => 'CBSE Vocabulary — Compound Words',
                'solution' => 'Joining "earth + worm" gives earthworm, and "news + paper" gives newspaper.',
                'options' => [
                    ['wormearth and papernews', false],
                    ['earthworm and newspaper', true],
                    ['earthbow and newsball', false],
                    ['blueberry and rainbow', false],
                ],
            ],
            [
                'name' => 'Assertion (A): Joining "blue" + "berry" and "basket" + "ball" forms compound words. | Reason (R): Compound words combine two meaningful words to create a new word.',
                'description' => 'CBSE Assertion & Reason — Compound Words',
                'solution' => 'Both Assertion (A) and Reason (R) are true, and (R) correctly explains (A).',
                'options' => [
                    ['Both (A) and (R) are true, and (R) explains (A)', true],
                    ['(A) is true, but (R) is false', false],
                    ['(A) is false, but (R) is true', false],
                    ['Both (A) and (R) are false', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData) {
            $exam = Exam::firstOrCreate(
                [
                    'name' => 'Colours, Assessment',
                    'syllabus_id' => $syllabus->id,
                    'standard_id' => $standard->id,
                    'subject_id' => $subject->id,
                    'chapter_id' => $chapter->id,
                ],
                [
                    'created_by' => $admin->id,
                    'type' => 1,
                    'duration' => 20,
                    'status' => 1,
                    'total_mark' => 15,
                ]
            );

            $exam->standards()->syncWithoutDetaching([$standard->id => ['status' => 1]]);

            if ($exam->questions()->count() === 0) {
                $questionIds = [];
                foreach ($questionsData as $qData) {
                    $question = Question::create([
                        'name' => $qData['name'],
                        'description' => $qData['description'],
                        'solution' => $qData['solution'],
                        'standard_id' => $standard->id,
                        'subject_id' => $subject->id,
                        'chapter_id' => $chapter->id,
                        'type' => 1,
                        'created_by' => $admin->id,
                        'marks' => 1,
                        'status' => 1,
                    ]);

                    foreach ($qData['options'] as [$optText, $isCorrect]) {
                        Answer::create([
                            'name' => $optText,
                            'question_id' => $question->id,
                            'is_correct' => $isCorrect ? 1 : 0,
                            'status' => 1,
                        ]);
                    }

                    $questionIds[$question->id] = ['status' => 1];
                }

                $exam->questions()->syncWithoutDetaching($questionIds);
            }
        });
    }
}
