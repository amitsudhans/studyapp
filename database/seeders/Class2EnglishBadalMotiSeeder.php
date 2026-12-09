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

class Class2EnglishBadalMotiSeeder extends Seeder
{
    /**
     * Seed 3 Grammar Practice Assessments (10 questions each, 30 total)
     * under CBSE/NCERT -> Class 2 -> English -> Badal and Moti.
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
            ['name' => 'Badal and Moti', 'subject_id' => $subject->id],
            ['standard_id' => $standard->id, 'syllabus_id' => $syllabus->id]
        );
        $chapter->update([
            'name' => 'Chapter 2: Badal and Moti',
            'standard_id' => $standard->id,
        ]);

        $sets = [
            "Badal and Moti — Set 1: Past Tense ('-ed' Verbs) & Verb Identification, Assessment" => [
                [
                    'name' => "Rewrite the action word in brackets in its past-tense form ending in '-ed': Badal _______ (walk) home slowly in the cold.",
                    'description' => "Set 1: Past Tense ('-ed' Verbs) & Verb Identification",
                    'solution' => 'Adding "-ed" to "walk" gives the past tense "walked".',
                    'options' => [
                        ['walks', false],
                        ['walked', true],
                        ['walking', false],
                        ['walk', false],
                    ],
                ],
                [
                    'name' => "Rewrite the action word in brackets in its past-tense form ending in '-ed': The neighbours _______ (gather) when Badal did not return.",
                    'description' => "Set 1: Past Tense ('-ed' Verbs) & Verb Identification",
                    'solution' => 'Adding "-ed" to "gather" gives the past tense "gathered".',
                    'options' => [
                        ['gathers', false],
                        ['gathering', false],
                        ['gathered', true],
                        ['gather', false],
                    ],
                ],
                [
                    'name' => "Rewrite the action word in brackets in its past-tense form ending in '-ed': Badal _______ (thank) Moti for saving his life.",
                    'description' => "Set 1: Past Tense ('-ed' Verbs) & Verb Identification",
                    'solution' => 'Adding "-ed" to "thank" gives the past tense "thanked".',
                    'options' => [
                        ['thanked', true],
                        ['thanks', false],
                        ['thanking', false],
                        ['thank', false],
                    ],
                ],
                [
                    'name' => 'Identify the action word in the sentence: Moti followed the scent near the pit.',
                    'description' => "Set 1: Past Tense ('-ed' Verbs) & Verb Identification",
                    'solution' => '"Followed" is the action word (verb) in the sentence.',
                    'options' => [
                        ['Moti', false],
                        ['followed', true],
                        ['scent', false],
                        ['pit', false],
                    ],
                ],
                [
                    'name' => "Identify the action word in the sentence: Badal's mother asked him a question.",
                    'description' => "Set 1: Past Tense ('-ed' Verbs) & Verb Identification",
                    'solution' => '"Asked" is the action word (verb) in the sentence.',
                    'options' => [
                        ['mother', false],
                        ['asked', true],
                        ['him', false],
                        ['question', false],
                    ],
                ],
                [
                    'name' => 'Spot the odd one out (which word is not an action word?): talk, ask, rope, touch',
                    'description' => "Set 1: Past Tense ('-ed' Verbs) & Verb Identification",
                    'solution' => '"Rope" is a naming word (noun), while talk, ask, and touch are action words.',
                    'options' => [
                        ['talk', false],
                        ['ask', false],
                        ['rope', true],
                        ['touch', false],
                    ],
                ],
                [
                    'name' => "Spot the odd one out (which word is not a past-tense verb ending in '-ed'?): lived, loved, pit, played",
                    'description' => "Set 1: Past Tense ('-ed' Verbs) & Verb Identification",
                    'solution' => '"Pit" is a noun, whereas lived, loved, and played are past-tense verbs ending in "-ed".',
                    'options' => [
                        ['lived', false],
                        ['loved', false],
                        ['pit', true],
                        ['played', false],
                    ],
                ],
                [
                    'name' => 'Complete the sentence using the past-tense form of live: Badal and his mother _______ happily in a village.',
                    'description' => "Set 1: Past Tense ('-ed' Verbs) & Verb Identification",
                    'solution' => 'The past-tense form of "live" is "lived".',
                    'options' => [
                        ['lives', false],
                        ['living', false],
                        ['lived', true],
                        ['live', false],
                    ],
                ],
                [
                    'name' => 'Complete the sentence using the past-tense form of hug: Badal _______ Moti tightly after coming out of the pit.',
                    'description' => "Set 1: Past Tense ('-ed' Verbs) & Verb Identification",
                    'solution' => 'The past-tense form of "hug" is "hugged".',
                    'options' => [
                        ['hugged', true],
                        ['hugs', false],
                        ['hugging', false],
                        ['hug', false],
                    ],
                ],
                [
                    'name' => 'Fill in the blank with the right form of play: Every evening, Badal and Moti _______ their favourite games together.',
                    'description' => "Set 1: Past Tense ('-ed' Verbs) & Verb Identification",
                    'solution' => 'The past-tense form of "play" is "played".',
                    'options' => [
                        ['plays', false],
                        ['played', true],
                        ['playing', false],
                        ['playes', false],
                    ],
                ],
            ],

            'Badal and Moti — Set 2: Statements vs. Questions, Punctuation & Question Words, Assessment' => [
                [
                    'name' => 'Punctuate the sentence correctly and state whether it is a statement or a question: The puppy was shivering in the cold',
                    'description' => 'Set 2: Statements vs. Questions, Punctuation & Question Words',
                    'solution' => 'It tells us something, so it ends with a full stop (.) and is a Statement.',
                    'options' => [
                        ['. — Statement', true],
                        ['? — Question', false],
                        ['! — Statement', false],
                        [', — Question', false],
                    ],
                ],
                [
                    'name' => 'Punctuate the sentence correctly and state whether it is a statement or a question: Can this puppy stay with us, Maa',
                    'description' => 'Set 2: Statements vs. Questions, Punctuation & Question Words',
                    'solution' => 'It asks something, so it ends with a question mark (?) and is a Question.',
                    'options' => [
                        ['. — Statement', false],
                        ['? — Question', true],
                        ['. — Question', false],
                        ['? — Statement', false],
                    ],
                ],
                [
                    'name' => 'Punctuate the sentence correctly and state whether it is a statement or a question: What is your name',
                    'description' => 'Set 2: Statements vs. Questions, Punctuation & Question Words',
                    'solution' => 'It begins with "What" and asks a question, so it ends with (?) — Question.',
                    'options' => [
                        ['. — Statement', false],
                        ['? — Question', true],
                        ['! — Statement', false],
                        ['. — Question', false],
                    ],
                ],
                [
                    'name' => 'Punctuate the sentence correctly and state whether it is a statement or a question: Brinda and Namrata are good friends',
                    'description' => 'Set 2: Statements vs. Questions, Punctuation & Question Words',
                    'solution' => 'It states a fact, so it ends with a full stop (.) — Statement.',
                    'options' => [
                        ['. — Statement', true],
                        ['? — Question', false],
                        ['? — Statement', false],
                        ['! — Question', false],
                    ],
                ],
                [
                    'name' => 'Choose the correct question word to complete the question: _______ shoes are these? (Whose / Who)',
                    'description' => 'Set 2: Statements vs. Questions, Punctuation & Question Words',
                    'solution' => '"Whose" is used to ask who something belongs to.',
                    'options' => [
                        ['Whose', true],
                        ['Who', false],
                        ['Where', false],
                        ['Why', false],
                    ],
                ],
                [
                    'name' => 'Choose the correct question word to complete the question: _______ class are you in? (Which / What)',
                    'description' => 'Set 2: Statements vs. Questions, Punctuation & Question Words',
                    'solution' => '"Which" is used here: "Which class are you in?"',
                    'options' => [
                        ['Which', true],
                        ['What', false],
                        ['Who', false],
                        ['Where', false],
                    ],
                ],
                [
                    'name' => 'Choose the correct question word to complete the question: _______ do you live? (Where / Why)',
                    'description' => 'Set 2: Statements vs. Questions, Punctuation & Question Words',
                    'solution' => '"Where" asks about a place.',
                    'options' => [
                        ['Where', true],
                        ['Why', false],
                        ['Whose', false],
                        ['Which', false],
                    ],
                ],
                [
                    'name' => 'True or False: "I like to eat mangoes." is a question because it has a full stop at the end.',
                    'description' => 'Set 2: Statements vs. Questions, Punctuation & Question Words',
                    'solution' => 'False — sentences ending with a full stop that tell us something are statements, not questions.',
                    'options' => [
                        ['True', false],
                        ['False (it is a statement)', true],
                    ],
                ],
                [
                    'name' => 'Add the missing end mark and identify the sentence type: May I borrow your English textbook',
                    'description' => 'Set 2: Statements vs. Questions, Punctuation & Question Words',
                    'solution' => 'It is a polite request/question, so it ends with a question mark (?) — Question.',
                    'options' => [
                        ['. — Statement', false],
                        ['? — Question', true],
                        ['! — Statement', false],
                        [', — Question', false],
                    ],
                ],
                [
                    'name' => 'Add the missing end mark and identify the sentence type: The sun rises in the east',
                    'description' => 'Set 2: Statements vs. Questions, Punctuation & Question Words',
                    'solution' => 'It states a general fact, so it ends with a full stop (.) — Statement.',
                    'options' => [
                        ['. — Statement', true],
                        ['? — Question', false],
                        ['? — Statement', false],
                        ['! — Question', false],
                    ],
                ],
            ],

            "Badal and Moti — Set 3: Conjunctions ('and'), Verb Choice & Sentence Grammar, Assessment" => [
                [
                    'name' => 'Join the two words using "and" to make a pair from the lesson: needle / thread',
                    'description' => "Set 3: Conjunctions ('and'), Verb Choice & Sentence Grammar",
                    'solution' => 'Joining them with "and" gives: needle and thread.',
                    'options' => [
                        ['needle and thread', true],
                        ['needle or thread', false],
                        ['needle but thread', false],
                        ['needle in thread', false],
                    ],
                ],
                [
                    'name' => 'Join the two words using "and" to make a pair from the lesson: lock / key',
                    'description' => "Set 3: Conjunctions ('and'), Verb Choice & Sentence Grammar",
                    'solution' => 'Joining them with "and" gives: lock and key.',
                    'options' => [
                        ['lock or key', false],
                        ['lock and key', true],
                        ['lock but key', false],
                        ['lock on key', false],
                    ],
                ],
                [
                    'name' => 'Join the two words using "and" to make a pair from the lesson: idli / sambar',
                    'description' => "Set 3: Conjunctions ('and'), Verb Choice & Sentence Grammar",
                    'solution' => 'Joining them with "and" gives: idli and sambar.',
                    'options' => [
                        ['idli and sambar', true],
                        ['idli but sambar', false],
                        ['idli or sambar', false],
                        ['idli with sambar', false],
                    ],
                ],
                [
                    'name' => 'Join the two words using "and" to make a pair from the lesson: bat / ball',
                    'description' => "Set 3: Conjunctions ('and'), Verb Choice & Sentence Grammar",
                    'solution' => 'Joining them with "and" gives: bat and ball.',
                    'options' => [
                        ['bat or ball', false],
                        ['bat but ball', false],
                        ['bat and ball', true],
                        ['bat in ball', false],
                    ],
                ],
                [
                    'name' => 'Choose the more suitable verb from the story: The dove _______ on a branch of a tree. (rested / bit)',
                    'description' => "Set 3: Conjunctions ('and'), Verb Choice & Sentence Grammar",
                    'solution' => 'The dove rested on a branch of a tree.',
                    'options' => [
                        ['rested', true],
                        ['bit', false],
                        ['barked', false],
                        ['dug', false],
                    ],
                ],
                [
                    'name' => 'Choose the more suitable verb from the story: The ant _______ for help when it fell into the stream. (cried / flew)',
                    'description' => "Set 3: Conjunctions ('and'), Verb Choice & Sentence Grammar",
                    'solution' => 'The ant cried for help when it fell into the stream.',
                    'options' => [
                        ['flew', false],
                        ['cried', true],
                        ['barked', false],
                        ['slept', false],
                    ],
                ],
                [
                    'name' => 'Choose the more suitable verb from the story: The hunter was _______ at the dove. (aiming / barking)',
                    'description' => "Set 3: Conjunctions ('and'), Verb Choice & Sentence Grammar",
                    'solution' => 'The hunter was aiming at the dove.',
                    'options' => [
                        ['aiming', true],
                        ['barking', false],
                        ['swimming', false],
                        ['cooking', false],
                    ],
                ],
                [
                    'name' => "Odd one out based on the story's action words: barked, bit, flew, umbrella",
                    'description' => "Set 3: Conjunctions ('and'), Verb Choice & Sentence Grammar",
                    'solution' => '"Umbrella" is a naming word (noun), while barked, bit, and flew are action words.',
                    'options' => [
                        ['barked', false],
                        ['bit', false],
                        ['flew', false],
                        ['umbrella', true],
                    ],
                ],
                [
                    'name' => 'Fill in the blank to complete the conversation grammatically: Nice meeting you! See you _______ school tomorrow. (in / on)',
                    'description' => "Set 3: Conjunctions ('and'), Verb Choice & Sentence Grammar",
                    'solution' => '"See you in school tomorrow."',
                    'options' => [
                        ['in', true],
                        ['on', false],
                        ['under', false],
                        ['between', false],
                    ],
                ],
                [
                    'name' => 'Fix the missing end punctuation in this sentence from the story: He tried hard, but could not come out of the pit',
                    'description' => "Set 3: Conjunctions ('and'), Verb Choice & Sentence Grammar",
                    'solution' => 'It is a statement, so it ends with a full stop (.): "He tried hard, but could not come out of the pit."',
                    'options' => [
                        ['He tried hard, but could not come out of the pit.', true],
                        ['He tried hard, but could not come out of the pit?', false],
                        ['He tried hard, but could not come out of the pit,', false],
                        ['He tried hard, but could not come out of the pit:', false],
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
                        'chapter_id' => $chapter->id,
                    ],
                    [
                        'standard_id' => $standard->id,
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
                            'chapter_id' => $chapter->id,
                        ],
                        [
                            'standard_id' => $standard->id,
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
