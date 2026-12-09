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

class Class4Chapter5OldStagAssessment1Seeder extends Seeder
{
    /**
     * Seed the 30-mark (24 questions across Sections A, B, C) CBSE assessment
     * ("The Old Stag, Assessment-1") under CBSE/NCERT -> Class 4 -> English -> Chapter 5: The Old Stag.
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
            ['name' => 'Class 4', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(
            ['name' => 'English', 'syllabus_id' => $syllabus->id]
        );
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Chapter 5: The Old Stag', 'subject_id' => $subject->id],
            ['standard_id' => $standard->id, 'syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (5 Marks)\n"
            .'On a green hillock in a peaceful valley lived an old stag who cared for every creature around him. '
            .'When he fell sick, he stayed on the hillock to eat tender grass and rest. '
            .'His friends came to visit him, and at first they ate the fresh grass so eagerly that very little was left for him. '
            .'Seeing him grow weak, they promised to find food elsewhere in the valley and brought him fresh leaves until the rain helped new grass grow.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (5 Marks)\n"
            .'During a picnic in the park, a group of friends shared a big bowl of warm snacks. '
            .'At first, everyone reached out quickly, until someone reminded the group to leave enough for those who had not eaten yet. '
            .'They passed the bowl politely, smiled together, and enjoyed their afternoon without anyone feeling left out.';

        $questionsData = [
            // Section A — Passage 1 (5 x 1 = 5)
            [
                'name' => 'Where did the old stag live?',
                'description' => $passage1,
                'marks' => 1,
                'solution' => 'The old stag lived on a green hillock in a peaceful valley.',
                'options' => [
                    ['On a green hillock in a peaceful valley', true],
                    ['Inside a noisy city park', false],
                    ['On a sandy seashore', false],
                    ['Behind a railway station', false],
                ],
            ],
            [
                'name' => 'Why did the old stag stay on the hillock when he fell sick?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'He stayed on the hillock to eat tender grass and rest.',
                'options' => [
                    ['To eat tender grass and rest', true],
                    ['To hide from his friends', false],
                    ['To watch passing trains', false],
                    ['To build a wooden fence', false],
                ],
            ],
            [
                'name' => 'What did the friends do when they saw him growing weak?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'They promised to find food elsewhere in the valley and brought him fresh leaves.',
                'options' => [
                    ['They promised to find food elsewhere and brought him fresh leaves', true],
                    ['They ran away and never returned', false],
                    ['They ate the remaining grass quickly', false],
                    ['They told him to leave the valley', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Until the _______ helped new grass grow, they brought him fresh leaves.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'Until the rain helped new grass grow, they brought him fresh leaves.',
                'options' => [
                    ['rain', true],
                    ['wind', false],
                    ['snow', false],
                    ['frost', false],
                ],
            ],
            [
                'name' => 'State True or False: The friends kept eating all the grass on the hillock and never helped the stag.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'False — they found food elsewhere and brought him fresh leaves until new grass grew.',
                'options' => [
                    ['True', false],
                    ['False (they found food elsewhere and brought him fresh leaves)', true],
                ],
            ],

            // Section A — Passage 2 (5 x 1 = 5)
            [
                'name' => 'Where did the group of friends have a picnic?',
                'description' => $passage2,
                'marks' => 1,
                'solution' => 'They had a picnic in the park.',
                'options' => [
                    ['In the park', true],
                    ['Inside a classroom', false],
                    ['At the bus stand', false],
                    ['On a rooftop', false],
                ],
            ],
            [
                'name' => 'What reminder did someone give the group?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Someone reminded the group to leave enough for those who had not eaten yet.',
                'options' => [
                    ['To leave enough for those who had not eaten yet', true],
                    ['To eat everything as fast as possible', false],
                    ['To throw away the bowl', false],
                    ['To go home before noon', false],
                ],
            ],
            [
                'name' => 'How did the friends pass the bowl?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'They passed the bowl politely.',
                'options' => [
                    ['Politely', true],
                    ['Angrily', false],
                    ['Carelessly', false],
                    ['Loudly', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: They enjoyed their afternoon without anyone feeling _______ out.',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'They enjoyed their afternoon without anyone feeling left out.',
                'options' => [
                    ['left', true],
                    ['pushed', false],
                    ['turned', false],
                    ['locked', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: Why did the friends share carefully?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'They shared carefully so everyone could enjoy enough snacks.',
                'options' => [
                    ['So everyone could enjoy enough snacks', true],
                    ['Because they disliked the snacks', false],
                    ['To hide the bowl in the dark', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (12 x 1 = 12)
            [
                'name' => 'Choose Meaning: What does "shaded spot" mean?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Shaded spot" means a cool resting place sheltered from bright sun.',
                'options' => [
                    ['a cool resting place', true],
                    ['a noisy railway station', false],
                ],
            ],
            [
                'name' => 'Choose Meaning: What does "healthy food" mean?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Healthy food" means nourishing wholesome food.',
                'options' => [
                    ['nourishing wholesome food', true],
                    ['stale crumbs', false],
                ],
            ],
            [
                'name' => 'Choose Meaning: What does "lush" mean in describing a forest?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Lush" means green and dense.',
                'options' => [
                    ['green and dense', true],
                    ['empty and bare', false],
                ],
            ],
            [
                'name' => 'Descriptive Phrase: Fill in the blank (friendly, tender, lush): The old stag loved eating _______ grass on the hillock.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Tender" describes soft, young grass.',
                'options' => [
                    ['friendly', false],
                    ['tender', true],
                    ['lush', false],
                    ['loud', false],
                ],
            ],
            [
                'name' => 'Descriptive Phrase: Fill in the blank (friendly, tender, lush): Birds and deer lived happily in the _______ forest.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Lush" describes a green, dense forest.',
                'options' => [
                    ['friendly', false],
                    ['tender', false],
                    ['lush', true],
                    ['salty', false],
                ],
            ],
            [
                'name' => 'Adverbs of Manner: Identify the adverb that tells how: Each day, he warmly greeted his friends.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Warmly" tells us how he greeted his friends.',
                'options' => [
                    ['day', false],
                    ['warmly', true],
                    ['greeted', false],
                    ['friends', false],
                ],
            ],
            [
                'name' => 'Adverbs of Manner: Choose the adverb of manner from the group: quietly, late, tomorrow.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Quietly" tells how an action is done; late and tomorrow tell when.',
                'options' => [
                    ['quietly', true],
                    ['late', false],
                    ['tomorrow', false],
                ],
            ],
            [
                'name' => 'Adverbs of Manner: Choose the adverb of manner from the group: loudly, soon, early.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Loudly" tells how an action is done; soon and early tell when.',
                'options' => [
                    ['loudly', true],
                    ['soon', false],
                    ['early', false],
                ],
            ],
            [
                'name' => 'Personal Pronouns: Fill in the blank (He, She, They): Kabir loves playing football. _______ practices every evening.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Kabir is a boy, so we use "He".',
                'options' => [
                    ['He', true],
                    ['She', false],
                    ['They', false],
                    ['It', false],
                ],
            ],
            [
                'name' => 'Personal Pronouns: Fill in the blank (his, her, our): Nature gives us many gifts, and we must care for _______ surroundings.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"We" takes the possessive pronoun "our".',
                'options' => [
                    ['his', false],
                    ['her', false],
                    ['our', true],
                    ['its', false],
                ],
            ],
            [
                'name' => 'Lesson Takeaway: What lesson do we learn from sharing fairly and not being greedy?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Sharing fairly and using resources wisely ensures everyone has enough.',
                'options' => [
                    ['Sharing fairly ensures everyone has enough and stays happy', true],
                    ['Taking everything for ourselves is always best', false],
                    ['We should never help sick friends', false],
                    ['Nature does not need our care', false],
                ],
            ],
            [
                'name' => 'Punctuation: Add a full stop (.) or question mark (?) at the end: The old stag thanked his friends for their care',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'It is a statement, so it ends with a full stop (.).',
                'options' => [
                    ['.', true],
                    ['?', false],
                    [',', false],
                    [':', false],
                ],
            ],

            // Section C — Creative & Functional Writing (2 x 4 = 8)
            [
                'name' => 'Gratitude Card Note (4 Marks): Choose the best 4–5 short sentences from a grateful friend or animal thanking others for kindness and support.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The gratitude note warmly thanks others for kindness, care, and sharing.',
                'options' => [
                    ['Dear Friends, thank you for bringing me fresh leaves when I was too weak to walk. You cared for the meadow and gave the grass time to grow back. Your kindness helped me heal quickly. I am grateful to have such thoughtful friends!', true],
                    ['My pencil box is blue and yellow. I keep two pencils and an eraser inside it.', false],
                    ['A train runs on iron tracks. A bus has four wheels. Boats sail on water.', false],
                    ['Monday, Tuesday, Wednesday, Thursday. Apple, banana, orange, mango.', false],
                ],
            ],
            [
                'name' => 'My Best Friend Paragraph (4 Marks): Choose the best 4–5 sentences describing your best friend—what they like, what you do together, and why they are special.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The paragraph clearly describes the friend’s likes, shared activities, and why they are special.',
                'options' => [
                    ['My best friend is Diya, and she loves reading and gardening. After school, we study together and play in the park. She shares snacks fairly and speaks politely. She is special to me because she is kind.', true],
                    ['Yesterday we visited our uncle farm and saw golden grain stacked near the barn.', false],
                    ['A hen lays eggs and a cow gives us milk. A dog guards our home.', false],
                    ['I wake up early, brush my teeth, and drink a glass of warm milk before school.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData) {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'The Old Stag, Assessment-1',
                    'syllabus_id' => $syllabus->id,
                    'standard_id' => $standard->id,
                    'subject_id' => $subject->id,
                    'chapter_id' => $chapter->id,
                ],
                [
                    'created_by' => $admin->id,
                    'type' => 1, // Timed: 1 Hour (60 mins)
                    'duration' => 60,
                    'status' => 1,
                    'total_mark' => 30,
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
                        'marks' => $qData['marks'],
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
