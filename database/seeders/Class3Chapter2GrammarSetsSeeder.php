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

class Class3Chapter2GrammarSetsSeeder extends Seeder
{
    /**
     * Seed 3 Grammar Practice Assessments (10 questions each, 30 total)
     * under CBSE/NCERT -> Class 3 -> English -> Chapter 2.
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

        $sets = [
            'Grammar Set 1: Action Words, Assessment' => [
                [
                    'name' => 'Identify the action word in the sentence: Anu eats an apple.',
                    'description' => 'Set 1: Action Words',
                    'solution' => '"Eats" shows the action done by Anu.',
                    'options' => [
                        ['Anu', false],
                        ['eats', true],
                        ['an', false],
                        ['apple', false],
                    ],
                ],
                [
                    'name' => 'Identify the action word in the sentence: Dinesh dances day and night.',
                    'description' => 'Set 1: Action Words',
                    'solution' => '"Dances" is the action word in the sentence.',
                    'options' => [
                        ['Dinesh', false],
                        ['dances', true],
                        ['day', false],
                        ['night', false],
                    ],
                ],
                [
                    'name' => 'Identify the action word in the sentence: Six sparrows sit on a sack.',
                    'description' => 'Set 1: Action Words',
                    'solution' => '"Sit" is the action word in the sentence.',
                    'options' => [
                        ['sparrows', false],
                        ['sit', true],
                        ['on', false],
                        ['sack', false],
                    ],
                ],
                [
                    'name' => 'Identify the action word in the sentence: Zebras graze in the zoo.',
                    'description' => 'Set 1: Action Words',
                    'solution' => '"Graze" is the action word showing what the zebras do.',
                    'options' => [
                        ['Zebras', false],
                        ['graze', true],
                        ['in', false],
                        ['zoo', false],
                    ],
                ],
                [
                    'name' => 'Which of the following is an action word? (carrot / swim / leg / book)',
                    'description' => 'Set 1: Action Words',
                    'solution' => '"Swim" is an action word; carrot, leg, and book are naming words.',
                    'options' => [
                        ['carrot', false],
                        ['swim', true],
                        ['leg', false],
                        ['book', false],
                    ],
                ],
                [
                    'name' => 'Which of the following is an action word? (potato / cat / write / face)',
                    'description' => 'Set 1: Action Words',
                    'solution' => '"Write" is an action word; potato, cat, and face are naming words.',
                    'options' => [
                        ['potato', false],
                        ['cat', false],
                        ['write', true],
                        ['face', false],
                    ],
                ],
                [
                    'name' => 'Complete the sentence with a suitable action word from the lesson: Kavita _______ the kittens on her knees.',
                    'description' => 'Set 1: Action Words',
                    'solution' => 'From Page 10: "Kavita keeps the kittens on her knees."',
                    'options' => [
                        ['keeps', true],
                        ['flies', false],
                        ['drives', false],
                        ['cooks', false],
                    ],
                ],
                [
                    'name' => 'Complete the sentence with a suitable action word from the lesson: Om _______ a box of oranges.',
                    'description' => 'Set 1: Action Words',
                    'solution' => 'From Page 11: "Om opens a box of oranges."',
                    'options' => [
                        ['sleeps', false],
                        ['opens', true],
                        ['swims', false],
                        ['sings', false],
                    ],
                ],
                [
                    'name' => 'Complete the sentence with a suitable action word from the lesson: Prema _______ a pencil in her pocket.',
                    'description' => 'Set 1: Action Words',
                    'solution' => 'From Page 11: "Prema puts a pencil in her pocket."',
                    'options' => [
                        ['puts', true],
                        ['jumps', false],
                        ['barks', false],
                        ['grows', false],
                    ],
                ],
                [
                    'name' => 'Identify the two action words in this group: jump, apple, sleep, table.',
                    'description' => 'Set 1: Action Words',
                    'solution' => '"Jump" and "sleep" are action words; apple and table are naming words.',
                    'options' => [
                        ['apple and table', false],
                        ['jump and apple', false],
                        ['jump and sleep', true],
                        ['sleep and table', false],
                    ],
                ],
            ],

            'Grammar Set 2: Alphabetical Order, Compound Words & Young Ones, Assessment' => [
                [
                    'name' => 'Arrange these three colour names in alphabetical order: RED, BLUE, GREEN.',
                    'description' => 'Set 2: Alphabetical Order, Compound Words & Young Ones',
                    'solution' => 'B comes before G, and G comes before R: BLUE, GREEN, RED.',
                    'options' => [
                        ['RED, BLUE, GREEN', false],
                        ['BLUE, GREEN, RED', true],
                        ['GREEN, BLUE, RED', false],
                        ['BLUE, RED, GREEN', false],
                    ],
                ],
                [
                    'name' => 'Arrange these three words in alphabetical order: APPLE, CHERRY, BANANA.',
                    'description' => 'Set 2: Alphabetical Order, Compound Words & Young Ones',
                    'solution' => 'A → B → C gives: APPLE, BANANA, CHERRY.',
                    'options' => [
                        ['APPLE, CHERRY, BANANA', false],
                        ['BANANA, APPLE, CHERRY', false],
                        ['APPLE, BANANA, CHERRY', true],
                        ['CHERRY, BANANA, APPLE', false],
                    ],
                ],
                [
                    'name' => 'Which word comes first in alphabetical order: cabbage, carrots, cow?',
                    'description' => 'Set 2: Alphabetical Order, Compound Words & Young Ones',
                    'solution' => 'All start with "c", so compare the second/third letters: cab... comes before car... and co..., so "cabbage" is first.',
                    'options' => [
                        ['cabbage', true],
                        ['carrots', false],
                        ['cow', false],
                        ['None of these', false],
                    ],
                ],
                [
                    'name' => 'Which word comes last in alphabetical order: umbrella, van, zoo?',
                    'description' => 'Set 2: Alphabetical Order, Compound Words & Young Ones',
                    'solution' => 'U → V → Z, so "zoo" comes last.',
                    'options' => [
                        ['umbrella', false],
                        ['van', false],
                        ['zoo', true],
                        ['All are equal', false],
                    ],
                ],
                [
                    'name' => 'Join the two friend-words to make a new (compound) word: rain + bow = _______',
                    'description' => 'Set 2: Alphabetical Order, Compound Words & Young Ones',
                    'solution' => 'rain + bow = rainbow.',
                    'options' => [
                        ['raincoat', false],
                        ['rainbow', true],
                        ['raindrop', false],
                        ['rainfall', false],
                    ],
                ],
                [
                    'name' => 'Join the two friend-words to make a new (compound) word: blue + berry = _______',
                    'description' => 'Set 2: Alphabetical Order, Compound Words & Young Ones',
                    'solution' => 'blue + berry = blueberry.',
                    'options' => [
                        ['blackberry', false],
                        ['blueberry', true],
                        ['strawberry', false],
                        ['raspberry', false],
                    ],
                ],
                [
                    'name' => 'Join the two friend-words to make a new (compound) word: basket + ball = _______',
                    'description' => 'Set 2: Alphabetical Order, Compound Words & Young Ones',
                    'solution' => 'basket + ball = basketball.',
                    'options' => [
                        ['football', false],
                        ['basketball', true],
                        ['volleyball', false],
                        ['baseball', false],
                    ],
                ],
                [
                    'name' => 'Join the two friend-words to make a new (compound) word: news + paper = _______',
                    'description' => 'Set 2: Alphabetical Order, Compound Words & Young Ones',
                    'solution' => 'news + paper = newspaper.',
                    'options' => [
                        ['notebook', false],
                        ['newspaper', true],
                        ['papernews', false],
                        ['newsbook', false],
                    ],
                ],
                [
                    'name' => 'Write the young one of a duck.',
                    'description' => 'Set 2: Alphabetical Order, Compound Words & Young Ones',
                    'solution' => 'The young one of a duck is a duckling.',
                    'options' => [
                        ['chick', false],
                        ['duckling', true],
                        ['kitten', false],
                        ['puppy', false],
                    ],
                ],
                [
                    'name' => 'Write the young one of a hen.',
                    'description' => 'Set 2: Alphabetical Order, Compound Words & Young Ones',
                    'solution' => 'The young one of a hen is a chick.',
                    'options' => [
                        ['duckling', false],
                        ['chick', true],
                        ['calf', false],
                        ['kitten', false],
                    ],
                ],
            ],

            'Grammar Set 3: Mixed CBSE Grammar Practice, Assessment' => [
                [
                    'name' => 'Singular / Plural: Change "duckling" into plural (more than one).',
                    'description' => 'Set 3: Mixed CBSE Grammar Practice',
                    'solution' => 'Adding "-s" to "duckling" gives "ducklings".',
                    'options' => [
                        ['ducklinges', false],
                        ['ducklings', true],
                        ['duckling', false],
                        ['ducklingies', false],
                    ],
                ],
                [
                    'name' => 'Singular / Plural: Change "chick" into plural (more than one).',
                    'description' => 'Set 3: Mixed CBSE Grammar Practice',
                    'solution' => 'Adding "-s" to "chick" gives "chicks".',
                    'options' => [
                        ['chickes', false],
                        ['chicks', true],
                        ['chick', false],
                        ['chickies', false],
                    ],
                ],
                [
                    'name' => 'Articles (a / an): Fill in the blank: I like to eat _______ ice-cream.',
                    'description' => 'Set 3: Mixed CBSE Grammar Practice',
                    'solution' => '"Ice-cream" starts with a vowel sound ("i"), so we use "an".',
                    'options' => [
                        ['a', false],
                        ['an', true],
                        ['are', false],
                        ['two', false],
                    ],
                ],
                [
                    'name' => 'Articles (a / an): Fill in the blank: Usha uses _______ umbrella.',
                    'description' => 'Set 3: Mixed CBSE Grammar Practice',
                    'solution' => '"Umbrella" starts with a vowel sound ("u"), so we use "an".',
                    'options' => [
                        ['a', false],
                        ['an', true],
                        ['is', false],
                        ['are', false],
                    ],
                ],
                [
                    'name' => 'Articles (a / an): Fill in the blank: Basu has _______ bat and _______ ball.',
                    'description' => 'Set 3: Mixed CBSE Grammar Practice',
                    'solution' => 'Both "bat" and "ball" start with consonant sounds, so we use "a, a".',
                    'options' => [
                        ['a, a', true],
                        ['an, a', false],
                        ['a, an', false],
                        ['an, an', false],
                    ],
                ],
                [
                    'name' => 'Fill in the blank from the sentence: Navneet writes his name on _______ notebooks.',
                    'description' => 'Set 3: Mixed CBSE Grammar Practice',
                    'solution' => 'From Page 10: "Navneet writes his name on new notebooks."',
                    'options' => [
                        ['new', true],
                        ['old', false],
                        ['wet', false],
                        ['broken', false],
                    ],
                ],
                [
                    'name' => 'Pronouns: Fill in the blank: Yasmeen and Yana are friends. _______ play together.',
                    'description' => 'Set 3: Mixed CBSE Grammar Practice',
                    'solution' => 'Yasmeen and Yana are two people (plural), so we use the pronoun "They".',
                    'options' => [
                        ['They', true],
                        ['It', false],
                        ['He', false],
                        ['She', false],
                    ],
                ],
                [
                    'name' => 'Sentence Completion (Grammar): Complete the question properly: How _______ we cross the stream?',
                    'description' => 'Set 3: Mixed CBSE Grammar Practice',
                    'solution' => 'From Page 2: "I cannot swim. How shall we cross the stream?"',
                    'options' => [
                        ['shall', true],
                        ['is', false],
                        ['am', false],
                        ['was', false],
                    ],
                ],
                [
                    'name' => 'Spelling & Word Formation: Unscramble the letters to form a colour word: E L U B',
                    'description' => 'Set 3: Mixed CBSE Grammar Practice',
                    'solution' => 'E-L-U-B unscrambles to BLUE.',
                    'options' => [
                        ['BELL', false],
                        ['BLUE', true],
                        ['BULL', false],
                        ['LUBE', false],
                    ],
                ],
                [
                    'name' => 'Spelling & Word Formation: Unscramble the letters to form a colour word: N E R E G',
                    'description' => 'Set 3: Mixed CBSE Grammar Practice',
                    'solution' => 'N-E-R-E-G unscrambles to GREEN.',
                    'options' => [
                        ['GRAIN', false],
                        ['GREEN', true],
                        ['GREAT', false],
                        ['GRAPE', false],
                    ],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $sets) {
            foreach ($sets as $examName => $questionsData) {
                $exam = Exam::updateOrCreate(
                    [
                        'name' => $examName,
                        'syllabus_id' => $syllabus->id,
                        'subject_id' => $subject->id,
                    ],
                    [
                        'standard_id' => $standard->id,
                        'chapter_id' => $chapter->id,
                        'created_by' => $admin->id,
                        'type' => 2,
                        'duration' => null,
                        'status' => 1,
                        'total_mark' => count($questionsData),
                    ]
                );

                $questionSync = [];

                foreach ($questionsData as $qData) {
                    $question = Question::updateOrCreate(
                        [
                            'name' => $qData['name'],
                            'subject_id' => $subject->id,
                        ],
                        [
                            'standard_id' => $standard->id,
                            'chapter_id' => $chapter->id,
                            'description' => $qData['description'],
                            'type' => 1,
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
            }
        });
    }
}
