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

class Class4Chapter6BrailleAssessment1Seeder extends Seeder
{
    /**
     * Seed the 30-mark (24 questions across Sections A, B, C) CBSE assessment
     * ("Braille, Assessment-1") under CBSE/NCERT -> Class 4 -> English -> Chapter 6: Braille.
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
            ['name' => 'Chapter 6: Braille', 'subject_id' => $subject->id],
            ['standard_id' => $standard->id, 'syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (5 Marks)\n"
            .'Long ago, a system of raised dots and dashes was tried for reading in the dark, but it felt too hard for everyday use. '
            .'Later, a thoughtful learner made the pattern simpler and clearer so fingers could read letters smoothly. '
            .'Today, people around the world use raised-dot scripts to enjoy books, school lessons, and stories.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (5 Marks)\n"
            .'Yesterday afternoon, Kabir was drawing a neat map while his little sister was colouring a picture beside him. '
            .'Their mother was preparing fresh fruit juice in the kitchen, and their father was reading a newspaper on the sofa. '
            .'Everyone was busy and happy in their own corner of the house.';

        $questionsData = [
            // Section A — Passage 1 (5 x 1 = 5)
            [
                'name' => 'Why was the early system of raised dots and dashes not easy for everyday use?',
                'description' => $passage1,
                'marks' => 1,
                'solution' => 'It felt too hard for everyday use.',
                'options' => [
                    ['Because it felt too hard for everyday use', true],
                    ['Because paper was not invented yet', false],
                    ['Because it had too many colours', false],
                    ['Because it could only be read outdoors', false],
                ],
            ],
            [
                'name' => 'How did the learner improve the system?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'He made the pattern simpler and clearer so fingers could read letters smoothly.',
                'options' => [
                    ['He made the pattern simpler and clearer', true],
                    ['He removed all the dots completely', false],
                    ['He wrote with bright yellow paint', false],
                    ['He made the books smaller', false],
                ],
            ],
            [
                'name' => 'What do people use raised-dot scripts for today?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'People around the world use raised-dot scripts to enjoy books, school lessons, and stories.',
                'options' => [
                    ['To enjoy books, school lessons, and stories', true],
                    ['To build wooden houses', false],
                    ['To cook festive meals', false],
                    ['To fly kites in the park', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Fingers could read letters _______ after the pattern was simplified.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'Fingers could read letters smoothly after the pattern was simplified.',
                'options' => [
                    ['smoothly', true],
                    ['loudly', false],
                    ['angrily', false],
                    ['slowly', false],
                ],
            ],
            [
                'name' => 'State True or False: Raised-dot reading is only used by soldiers and nobody else.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'False — today, people around the world use raised-dot scripts for books, lessons, and stories.',
                'options' => [
                    ['True', false],
                    ['False (people around the world use raised-dot scripts)', true],
                ],
            ],

            // Section A — Passage 2 (5 x 1 = 5)
            [
                'name' => 'What was Kabir doing yesterday afternoon?',
                'description' => $passage2,
                'marks' => 1,
                'solution' => 'Kabir was drawing a neat map yesterday afternoon.',
                'options' => [
                    ['Drawing a neat map', true],
                    ['Watering the garden', false],
                    ['Playing football', false],
                    ['Making fruit juice', false],
                ],
            ],
            [
                'name' => 'Who was colouring a picture beside Kabir?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'His little sister was colouring a picture beside him.',
                'options' => [
                    ['His little sister', true],
                    ['His grandfather', false],
                    ['His friend Rohan', false],
                    ['His mother', false],
                ],
            ],
            [
                'name' => 'Where was their mother preparing fresh fruit juice?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Their mother was preparing fresh fruit juice in the kitchen.',
                'options' => [
                    ['In the kitchen', true],
                    ['On the terrace', false],
                    ['In the courtyard', false],
                    ['Near the gate', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Their father was reading a _______ on the sofa.',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Their father was reading a newspaper on the sofa.',
                'options' => [
                    ['newspaper', true],
                    ['menu', false],
                    ['poster', false],
                    ['letter', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: How were the family members feeling?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Everyone was busy and happy in their own corner of the house.',
                'options' => [
                    ['Busy and happy', true],
                    ['Lost in a forest', false],
                    ['Angry at each other', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (12 x 1 = 12)
            [
                'name' => 'Past Continuous (was/were + action word + -ing): Change to past: She is singing a song. → She _______ a song.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"She" takes "was" + "singing".',
                'options' => [
                    ['was singing', true],
                    ['were singing', false],
                    ['is singing', false],
                    ['are singing', false],
                ],
            ],
            [
                'name' => 'Past Continuous: Change to past: We are walking to school. → We _______ to school.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"We" takes "were" + "walking".',
                'options' => [
                    ['was walking', false],
                    ['were walking', true],
                    ['are walking', false],
                    ['is walking', false],
                ],
            ],
            [
                'name' => 'Past Continuous: Change to past: Grandfather is searching for his glasses. → Grandfather _______ for his glasses.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Grandfather" (singular) takes "was" + "searching".',
                'options' => [
                    ['was searching', true],
                    ['were searching', false],
                    ['is searching', false],
                    ['are searching', false],
                ],
            ],
            [
                'name' => 'Past Continuous: Change to past: The sparrows are chirping on the tree. → The sparrows _______ on the tree.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"The sparrows" (plural) takes "were" + "chirping".',
                'options' => [
                    ['was chirping', false],
                    ['were chirping', true],
                    ['is chirping', false],
                    ['are chirping', false],
                ],
            ],
            [
                'name' => 'Consonant Cluster (spl): Fill in the blank (splinter, spoon, speak): Be careful not to get a wooden _______ in your finger.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'A small sharp piece of wood is a "splinter".',
                'options' => [
                    ['splinter', true],
                    ['spoon', false],
                    ['speak', false],
                    ['splash', false],
                ],
            ],
            [
                'name' => 'Consonant Cluster (spl): Fill in the blank (split, splash, splendid): Please _______ the apple neatly into two halves.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Split" starts with "spl" and means divide into parts.',
                'options' => [
                    ['split', true],
                    ['splash', false],
                    ['splendid', false],
                    ['spoon', false],
                ],
            ],
            [
                'name' => 'Consonant Cluster (sp): Fill in the blank (speak, spoon, splash): Let us _______ politely and clearly in class.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Speak" starts with "sp" and fits talking politely in class.',
                'options' => [
                    ['speak', true],
                    ['spoon', false],
                    ['splash', false],
                    ['split', false],
                ],
            ],
            [
                'name' => 'Vocabulary: What does "blind" mean?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Blind" means unable to see.',
                'options' => [
                    ['unable to see', true],
                    ['unable to hear', false],
                ],
            ],
            [
                'name' => 'Braille: Can a person who can see also learn Braille?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Yes — anyone can learn Braille by sight or touch.',
                'options' => [
                    ['Yes', true],
                    ['No', false],
                ],
            ],
            [
                'name' => 'Touch & Shape: If you close your eyes and feel a smooth, round ball in your hand, what is its shape?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'A ball is round (sphere) in shape.',
                'options' => [
                    ['Round', true],
                    ['Square', false],
                    ['Triangle', false],
                    ['Flat rectangle', false],
                ],
            ],
            [
                'name' => 'Eye Safety: Why is it important to protect our eyes from sharp objects and sparks?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Eyes are delicate and help us see, so sharp objects or sparks can injure them.',
                'options' => [
                    ['Because eyes are delicate and help us see safely', true],
                    ['Because eyes are made of iron', false],
                    ['Because sharp objects clean our eyes', false],
                    ['Because sparks make our eyesight stronger', false],
                ],
            ],
            [
                'name' => 'Punctuation: Add a full stop (.) or question mark (?) at the end: Louis Braille made reading possible through touch',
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
                'name' => 'Supporting a Friend with Low Vision (4 Marks): Choose the best 4–5 sentences about how you can be a helpful friend to someone with low vision.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The paragraph clearly describes thoughtful ways to support a friend who wears thick glasses or holds books close.',
                'options' => [
                    ['If my friend has low vision, I will sit near them in class and share clear notes. I can read blackboard words aloud slowly when needed. During recess, I will walk beside them on stairs. Being patient and kind makes school happy for everyone.', true],
                    ['My pencil box is blue and yellow. I keep two pencils and an eraser inside it.', false],
                    ['A train runs on iron tracks. A bus has four wheels. Boats sail on water.', false],
                    ['Monday, Tuesday, Wednesday, Thursday. Apple, banana, orange, mango.', false],
                ],
            ],
            [
                'name' => 'Eye Protection & Care (4 Marks): Choose the best four short sentences about how children can keep their eyes safe at home, school, and during celebrations.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The paragraph clearly covers eye safety at home, school, and during festivals.',
                'options' => [
                    ['At home, we should read in good light and limit screen time. At school, we must never run with sharp pencils or rulers. During festivals, we should stay far from firecrackers and sparklers. Eating carrots and green vegetables also keeps our eyes healthy.', true],
                    ['Yesterday we visited our uncle farm and saw golden grain stacked near the barn.', false],
                    ['A hen lays eggs and a cow gives us milk. A dog guards our home.', false],
                    ['I wake up early, brush my teeth, and drink a glass of warm milk before school.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData) {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Braille, Assessment-1',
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
