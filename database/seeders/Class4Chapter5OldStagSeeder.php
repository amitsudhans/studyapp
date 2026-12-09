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

class Class4Chapter5OldStagSeeder extends Seeder
{
    /**
     * Seed the 30-mark (24 questions across Sections A, B, C) CBSE assessment
     * ("The Old Stag, Assessment") under CBSE/NCERT -> Class 4 -> English -> Chapter 5: The Old Stag.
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
            .'Beside a calm river lay a small green meadow where an old deer rested under the shade of tall trees. '
            .'He was gentle and always greeted every bird and animal that passed by. '
            .'When he caught a fever, he stayed near his resting spot to eat soft grass and rest. '
            .'Hearing that he was unwell, his friends visited him, and at first they grazed on so much grass that little remained for him. '
            .'Soon, they felt sorry, gathered fresh leaves from nearby bushes for him, and left the meadow grass to grow back.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (5 Marks)\n"
            .'One afternoon, a group of monkeys promised not to eat any fruit until the sun went down. '
            .'They sat together on thick branches watching the golden sky. '
            .'After a while, one monkey looked at a ripe banana and took just one tiny bite, while another wished he could wait patiently. '
            .'By evening, they laughed at how tricky it is to keep a promise when you feel hungry.';

        $questionsData = [
            // Section A — Passage 1 (5 x 1 = 5)
            [
                'name' => 'Where did the old deer rest under the shade of tall trees?',
                'description' => $passage1,
                'marks' => 1,
                'solution' => 'The old deer rested in a small green meadow beside a calm river.',
                'options' => [
                    ['In a small green meadow beside a calm river', true],
                    ['Inside a busy village market', false],
                    ['On a rocky mountain peak', false],
                    ['In a school courtyard', false],
                ],
            ],
            [
                'name' => 'How did the old deer treat every bird and animal that passed by?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'He was gentle and always greeted every bird and animal that passed by.',
                'options' => [
                    ['He chased them away', false],
                    ['He was gentle and always greeted them', true],
                    ['He ignored all of them', false],
                    ['He hid behind the bushes', false],
                ],
            ],
            [
                'name' => 'What did his friends do after feeling sorry for eating too much grass?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'They gathered fresh leaves from nearby bushes for him and left the meadow grass to grow back.',
                'options' => [
                    ['They gathered fresh leaves for him and left the meadow grass to grow back', true],
                    ['They ran away into another forest', false],
                    ['They ate all the remaining leaves too', false],
                    ['They went to sleep by the river', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Hearing that he was unwell, his friends _______ him.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'Hearing that he was unwell, his friends visited him.',
                'options' => [
                    ['visited', true],
                    ['scolded', false],
                    ['forgot', false],
                    ['pushed', false],
                ],
            ],
            [
                'name' => 'State True or False: The friends refused to bring any fresh leaves for the sick deer.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'False — they felt sorry and gathered fresh leaves from nearby bushes for him.',
                'options' => [
                    ['True', false],
                    ['False (they gathered fresh leaves from nearby bushes for him)', true],
                ],
            ],

            // Section A — Passage 2 (5 x 1 = 5)
            [
                'name' => 'What did the group of monkeys promise not to eat until sunset?',
                'description' => $passage2,
                'marks' => 1,
                'solution' => 'They promised not to eat any fruit until the sun went down.',
                'options' => [
                    ['Any fruit', true],
                    ['Green leaves', false],
                    ['Sweet laddoos', false],
                    ['Fresh vegetables', false],
                ],
            ],
            [
                'name' => 'Where did the monkeys sit together?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'They sat together on thick branches watching the golden sky.',
                'options' => [
                    ['On thick branches', true],
                    ['On a wooden bench', false],
                    ['Beside a river', false],
                    ['Inside a cave', false],
                ],
            ],
            [
                'name' => 'What did one monkey do after a while?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'One monkey looked at a ripe banana and took just one tiny bite.',
                'options' => [
                    ['He took just one tiny bite of a ripe banana', true],
                    ['He fell asleep on the branch', false],
                    ['He threw all the fruits away', false],
                    ['He climbed down to drink water', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: By evening, they laughed at how tricky it is to keep a promise when you feel _______.',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'They laughed at how tricky it is to keep a promise when you feel hungry.',
                'options' => [
                    ['hungry', true],
                    ['sleepy', false],
                    ['angry', false],
                    ['cold', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: When did the monkeys say they would eat?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'They promised not to eat until after the sun went down.',
                'options' => [
                    ['After the sun went down', true],
                    ['In the middle of the night', false],
                    ['Before waking up', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (12 x 1 = 12)
            [
                'name' => 'Choose Meaning: What does "lush forest" mean?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Lush forest" means green and dense woods.',
                'options' => [
                    ['green and dense woods', true],
                    ['a dry sandy desert', false],
                ],
            ],
            [
                'name' => 'Choose Meaning: What does "tender grass" mean?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Tender grass" means delicate young grass.',
                'options' => [
                    ['delicate young grass', true],
                    ['hard dry stones', false],
                ],
            ],
            [
                'name' => 'Choose Meaning: What does "speedy recovery" mean?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Speedy recovery" means quick healing.',
                'options' => [
                    ['quick healing', true],
                    ['slow walking', false],
                ],
            ],
            [
                'name' => 'Descriptive Phrase: Fill in the blank (shaded, friendly, healthy): We ate _______ food to stay strong.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Healthy" describes food that keeps us strong.',
                'options' => [
                    ['shaded', false],
                    ['friendly', false],
                    ['healthy', true],
                    ['noisy', false],
                ],
            ],
            [
                'name' => 'Descriptive Phrase: Fill in the blank (shaded, friendly, healthy): The travellers rested in a cool, _______ spot.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Shaded" describes a cool spot sheltered from the sun.',
                'options' => [
                    ['shaded', true],
                    ['friendly', false],
                    ['healthy', false],
                    ['salty', false],
                ],
            ],
            [
                'name' => 'Adverbs of Manner: Identify the adverb that tells how: The old stag slowly recovered.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Slowly" tells us how the old stag recovered.',
                'options' => [
                    ['old', false],
                    ['stag', false],
                    ['slowly', true],
                    ['recovered', false],
                ],
            ],
            [
                'name' => 'Adverbs of Manner: Identify the adverb that tells how: The rabbit quickly ate the carrots.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Quickly" tells us how the rabbit ate the carrots.',
                'options' => [
                    ['rabbit', false],
                    ['quickly', true],
                    ['ate', false],
                    ['carrots', false],
                ],
            ],
            [
                'name' => 'Adverbs of Manner: Choose the adverb of manner from the group: cheerfully, soon, early.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Cheerfully" tells us how an action is done (adverb of manner), while soon and early tell when.',
                'options' => [
                    ['cheerfully', true],
                    ['soon', false],
                    ['early', false],
                ],
            ],
            [
                'name' => 'Personal Pronouns: Fill in the blank (he, she, they): Riya is my best friend. _______ likes painting and reading.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Riya is a girl, so we use "She".',
                'options' => [
                    ['He', false],
                    ['She', true],
                    ['They', false],
                    ['It', false],
                ],
            ],
            [
                'name' => 'Personal Pronouns: Fill in the blank (his, her, their): The animals realised _______ mistake and helped their friend.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"The animals" is plural, so we use "their".',
                'options' => [
                    ['his', false],
                    ['her', false],
                    ['their', true],
                    ['its', false],
                ],
            ],
            [
                'name' => 'Sharing & Fairness: If a bowl of sweet jalebis is shared in class, why is it unfair for one person to take most of them?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'If one person takes most of them, others will not get a fair share.',
                'options' => [
                    ['Because others will not get a fair share', true],
                    ['Because jalebis are salty', false],
                    ['Because bowls cannot hold sweets', false],
                    ['Because sweets should be hidden', false],
                ],
            ],
            [
                'name' => 'Punctuation: Add a full stop (.) or question mark (?) at the end: Why should we use natural resources wisely',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Why should we use natural resources wisely?" is a question, so it ends with (?).',
                'options' => [
                    ['.', false],
                    ['?', true],
                    [',', false],
                    [':', false],
                ],
            ],

            // Section C — Creative & Functional Writing (2 x 4 = 8)
            [
                'name' => 'Thank-You Card Message (4 Marks): Choose the best 4–5 short sentences thanking helpful friends or family members for caring for you.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The thank-you card message warmly expresses gratitude to friends/family for caring.',
                'options' => [
                    ['Dear Friends, thank you so much for caring for me when I had a fever. Your visits, kind notes, and fresh fruits made me smile every day. I am feeling healthy again because of your care. You are the best friends ever!', true],
                    ['My pencil box is blue and yellow. I keep two pencils and an eraser inside it.', false],
                    ['A train runs on iron tracks. A bus has four wheels. Boats sail on water.', false],
                    ['Monday, Tuesday, Wednesday, Thursday. Apple, banana, orange, mango.', false],
                ],
            ],
            [
                'name' => 'About My Best Friend (4 Marks): Choose the best 4–5 sentences about your best friend—name, age, hobbies, and why you enjoy spending time together.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The paragraph clearly covers the friend’s name, age, hobbies, and why time together is enjoyable.',
                'options' => [
                    ['My best friend is Aarav, and he is nine years old. His favourite hobbies are drawing, reading storybooks, and playing badminton. We sit together in class and help each other with homework. I enjoy spending time with him because he is kind and cheerful.', true],
                    ['Yesterday we visited our uncle farm and saw golden grain stacked near the barn.', false],
                    ['A hen lays eggs and a cow gives us milk. A dog guards our home.', false],
                    ['I wake up early, brush my teeth, and drink a glass of warm milk before school.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData) {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'The Old Stag, Assessment',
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
