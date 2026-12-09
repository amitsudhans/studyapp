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

class Class3Chapter3BestFriendsSeeder extends Seeder
{
    /**
     * Seed 3 Grammar Practice Assessments (10 questions each, 30 total)
     * under CBSE/NCERT -> Class 3 -> English -> Chapter 3: Best Friends.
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
            ['name' => 'Chapter 3: Best Friends', 'subject_id' => $subject->id],
            ['standard_id' => $standard->id, 'syllabus_id' => $syllabus->id]
        );

        $sets = [
            "Best Friends — Set 1: Articles ('a' and 'an'), Assessment" => [
                [
                    'name' => 'Fill in the blank with a or an: _______ dog is barking at the postman.',
                    'description' => "Set 1: Articles ('a' and 'an')",
                    'solution' => '"Dog" starts with a consonant sound ("d"), so we use "A".',
                    'options' => [
                        ['A', true],
                        ['An', false],
                        ['Are', false],
                        ['Am', false],
                    ],
                ],
                [
                    'name' => 'Fill in the blank with a or an: My mother gives chapattis to _______ cow everyday.',
                    'description' => "Set 1: Articles ('a' and 'an')",
                    'solution' => '"Cow" starts with a consonant sound ("c"), so we use "a".',
                    'options' => [
                        ['a', true],
                        ['an', false],
                        ['are', false],
                        ['two', false],
                    ],
                ],
                [
                    'name' => 'Fill in the blank with a or an: In summers, _______ sparrow builds its nest on the mango tree.',
                    'description' => "Set 1: Articles ('a' and 'an')",
                    'solution' => '"Sparrow" starts with a consonant sound ("s"), so we use "a".',
                    'options' => [
                        ['a', true],
                        ['an', false],
                        ['is', false],
                        ['were', false],
                    ],
                ],
                [
                    'name' => 'Fill in the blank with a or an: I saw _______ eagle yesterday.',
                    'description' => "Set 1: Articles ('a' and 'an')",
                    'solution' => '"Eagle" starts with a vowel sound ("e"), so we use "an".',
                    'options' => [
                        ['a', false],
                        ['an', true],
                        ['the', false],
                        ['two', false],
                    ],
                ],
                [
                    'name' => 'Fill in the blank with a or an: Maya bought _______ umbrella for the monsoon.',
                    'description' => "Set 1: Articles ('a' and 'an')",
                    'solution' => '"Umbrella" starts with a vowel sound ("u"), so we use "an".',
                    'options' => [
                        ['a', false],
                        ['an', true],
                        ['is', false],
                        ['are', false],
                    ],
                ],
                [
                    'name' => 'Fill in the blank with a or an: _______ ice-cream man brings his cart in the evenings.',
                    'description' => "Set 1: Articles ('a' and 'an')",
                    'solution' => '"Ice-cream" starts with a vowel sound ("i"), so we use "An".',
                    'options' => [
                        ['A', false],
                        ['An', true],
                        ['Are', false],
                        ['Am', false],
                    ],
                ],
                [
                    'name' => 'Fill in the blank with a or an: _______ brown hen laid _______ egg.',
                    'description' => "Set 1: Articles ('a' and 'an')",
                    'solution' => '"Brown" starts with a consonant sound (A) and "egg" starts with a vowel sound (an).',
                    'options' => [
                        ['A, an', true],
                        ['An, a', false],
                        ['A, a', false],
                        ['An, an', false],
                    ],
                ],
                [
                    'name' => 'Fill in the blank with a or an: _______ eagle sat on _______ building.',
                    'description' => "Set 1: Articles ('a' and 'an')",
                    'solution' => '"Eagle" starts with a vowel sound (An) and "building" starts with a consonant sound (a).',
                    'options' => [
                        ['A, an', false],
                        ['An, a', true],
                        ['A, a', false],
                        ['An, an', false],
                    ],
                ],
                [
                    'name' => 'Fill in the blank with a or an: Mary ate _______ apricot, chikoo and _______ orange.',
                    'description' => "Set 1: Articles ('a' and 'an')",
                    'solution' => 'Both "apricot" and "orange" start with vowel sounds, so we use "an, an".',
                    'options' => [
                        ['a, an', false],
                        ['an, a', false],
                        ['a, a', false],
                        ['an, an', true],
                    ],
                ],
                [
                    'name' => 'Spot the error in the article usage: "A pigeon and a ant became friends." Rewrite it correctly.',
                    'description' => "Set 1: Articles ('a' and 'an')",
                    'solution' => '"Ant" starts with a vowel sound ("a"), so it should be "an ant".',
                    'options' => [
                        ['A pigeon and an ant became friends.', true],
                        ['An pigeon and a ant became friends.', false],
                        ['An pigeon and an ant became friends.', false],
                        ['A pigeon and a ant became friends.', false],
                    ],
                ],
            ],

            'Best Friends — Set 2: Action Words (Verbs) & Animal Actions, Assessment' => [
                [
                    'name' => 'Identify the two action words in the line: We chirp and sing.',
                    'description' => 'Set 2: Action Words (Verbs) & Animal Actions',
                    'solution' => '"Chirp" and "sing" are the two action words.',
                    'options' => [
                        ['We and and', false],
                        ['chirp and sing', true],
                        ['We and chirp', false],
                        ['and and sing', false],
                    ],
                ],
                [
                    'name' => 'Identify the two action words in the line: We run and bark.',
                    'description' => 'Set 2: Action Words (Verbs) & Animal Actions',
                    'solution' => '"Run" and "bark" are the two action words.',
                    'options' => [
                        ['run and bark', true],
                        ['We and run', false],
                        ['We and and', false],
                        ['and and bark', false],
                    ],
                ],
                [
                    'name' => 'Identify the two action words in the line: We jump and swing.',
                    'description' => 'Set 2: Action Words (Verbs) & Animal Actions',
                    'solution' => '"Jump" and "swing" are the two action words.',
                    'options' => [
                        ['We and jump', false],
                        ['jump and swing', true],
                        ['We and swing', false],
                        ['and and swing', false],
                    ],
                ],
                [
                    'name' => 'Identify the two action words in the line: We roar and hunt.',
                    'description' => 'Set 2: Action Words (Verbs) & Animal Actions',
                    'solution' => '"Roar" and "hunt" are the two action words.',
                    'options' => [
                        ['roar and hunt', true],
                        ['We and roar', false],
                        ['We and hunt', false],
                        ['We and and', false],
                    ],
                ],
                [
                    'name' => 'Complete the sentence with a suitable action word: Cats _______ in the dark.',
                    'description' => 'Set 2: Action Words (Verbs) & Animal Actions',
                    'solution' => 'Cats can see in the dark.',
                    'options' => [
                        ['see', true],
                        ['bark', false],
                        ['chirp', false],
                        ['roar', false],
                    ],
                ],
                [
                    'name' => 'Complete the sentence with a suitable action word: Elephants _______ their trunks.',
                    'description' => 'Set 2: Action Words (Verbs) & Animal Actions',
                    'solution' => 'Elephants raise (lift) their trunks.',
                    'options' => [
                        ['raise', true],
                        ['chirp', false],
                        ['mew', false],
                        ['fly', false],
                    ],
                ],
                [
                    'name' => 'Odd one out (which word is not an action word?): chirp, sing, eagle, bark',
                    'description' => 'Set 2: Action Words (Verbs) & Animal Actions',
                    'solution' => '"Eagle" is a naming word (bird), while chirp, sing, and bark are action words.',
                    'options' => [
                        ['chirp', false],
                        ['sing', false],
                        ['eagle', true],
                        ['bark', false],
                    ],
                ],
                [
                    'name' => 'Odd one out (which word is not an action word?): swing, hunt, nest, roar',
                    'description' => 'Set 2: Action Words (Verbs) & Animal Actions',
                    'solution' => '"Nest" is a naming word (noun), while swing, hunt, and roar are action words.',
                    'options' => [
                        ['swing', false],
                        ['hunt', false],
                        ['nest', true],
                        ['roar', false],
                    ],
                ],
                [
                    'name' => 'Choose the correct action word: The friends _______ each other that they would never fight again. (promised / square)',
                    'description' => 'Set 2: Action Words (Verbs) & Animal Actions',
                    'solution' => '"Promised" is the action word; "square" is a shape (noun).',
                    'options' => [
                        ['promised', true],
                        ['square', false],
                        ['circle', false],
                        ['triangle', false],
                    ],
                ],
                [
                    'name' => 'Choose the correct action word: The star _______ for a while before speaking. (thought / triangle)',
                    'description' => 'Set 2: Action Words (Verbs) & Animal Actions',
                    'solution' => '"Thought" is the action word; "triangle" is a shape (noun).',
                    'options' => [
                        ['thought', true],
                        ['triangle', false],
                        ['circle', false],
                        ['square', false],
                    ],
                ],
            ],

            'Best Friends — Set 3: Pronouns, Plurals & Sentence Grammar, Assessment' => [
                [
                    'name' => 'Choose the correct pronoun: Circle said, "_______ have no sharp edges." (I / He)',
                    'description' => 'Set 3: Pronouns, Plurals & Sentence Grammar',
                    'solution' => 'When speaking about oneself, we use the pronoun "I".',
                    'options' => [
                        ['I', true],
                        ['He', false],
                        ['She', false],
                        ['They', false],
                    ],
                ],
                [
                    'name' => 'Choose the correct pronoun: The star was wise. _______ looked at all of them. (She / It)',
                    'description' => 'Set 3: Pronouns, Plurals & Sentence Grammar',
                    'solution' => '"It" is used for a non-living object/shape like a star.',
                    'options' => [
                        ['She', false],
                        ['It', true],
                        ['We', false],
                        ['They', false],
                    ],
                ],
                [
                    'name' => 'Choose the correct pronoun: The friends realised their mistake. _______ promised to be best friends forever. (They / We)',
                    'description' => 'Set 3: Pronouns, Plurals & Sentence Grammar',
                    'solution' => '"They" refers to "the friends" (plural).',
                    'options' => [
                        ['They', true],
                        ['We', false],
                        ['It', false],
                        ['He', false],
                    ],
                ],
                [
                    'name' => 'Fill in the blank with the right pronoun from the rhyme: _______ are birds. We chirp and sing.',
                    'description' => 'Set 3: Pronouns, Plurals & Sentence Grammar',
                    'solution' => '"We are birds. We chirp and sing."',
                    'options' => [
                        ['We', true],
                        ['He', false],
                        ['She', false],
                        ['It', false],
                    ],
                ],
                [
                    'name' => 'Fill in the blank with the right pronoun from the rhyme: _______ are lions. We roar and hunt.',
                    'description' => 'Set 3: Pronouns, Plurals & Sentence Grammar',
                    'solution' => '"We are lions. We roar and hunt."',
                    'options' => [
                        ['We', true],
                        ['He', false],
                        ['She', false],
                        ['It', false],
                    ],
                ],
                [
                    'name' => 'Change the singular noun into plural: friend → _______',
                    'description' => 'Set 3: Pronouns, Plurals & Sentence Grammar',
                    'solution' => 'Adding "-s" to "friend" gives the plural "friends".',
                    'options' => [
                        ['friends', true],
                        ['friendes', false],
                        ['friendies', false],
                        ['friend', false],
                    ],
                ],
                [
                    'name' => 'Change the singular noun into plural: mango → _______',
                    'description' => 'Set 3: Pronouns, Plurals & Sentence Grammar',
                    'solution' => 'Adding "-es" to "mango" gives the plural "mangoes".',
                    'options' => [
                        ['mangos', false],
                        ['mangoes', true],
                        ['mango', false],
                        ['mangoies', false],
                    ],
                ],
                [
                    'name' => 'Change the singular noun into plural: shape → _______',
                    'description' => 'Set 3: Pronouns, Plurals & Sentence Grammar',
                    'solution' => 'Adding "-s" to "shape" gives the plural "shapes".',
                    'options' => [
                        ['shapes', true],
                        ['shapees', false],
                        ['shapies', false],
                        ['shape', false],
                    ],
                ],
                [
                    'name' => 'Complete the question using the right question word: _______ are you? We are monkeys.',
                    'description' => 'Set 3: Pronouns, Plurals & Sentence Grammar',
                    'solution' => '"Who are you? We are monkeys."',
                    'options' => [
                        ['Who', true],
                        ['Where', false],
                        ['When', false],
                        ['Whose', false],
                    ],
                ],
                [
                    'name' => 'Complete the question using the right question word: _______ do you do? We are dogs. We run and bark.',
                    'description' => 'Set 3: Pronouns, Plurals & Sentence Grammar',
                    'solution' => '"What do you do?" asks about actions.',
                    'options' => [
                        ['What', true],
                        ['Who', false],
                        ['Where', false],
                        ['Whose', false],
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
                        'standard_id' => $standard->id,
                        'subject_id' => $subject->id,
                        'chapter_id' => $chapter->id,
                    ],
                    [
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
                            'standard_id' => $standard->id,
                            'subject_id' => $subject->id,
                            'chapter_id' => $chapter->id,
                        ],
                        [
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
