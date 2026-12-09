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

class Class4Chapter6BrailleSeeder extends Seeder
{
    /**
     * Seed the 30-mark (24 questions across Sections A, B, C) CBSE assessment
     * ("Braille, Assessment") under CBSE/NCERT -> Class 4 -> English -> Chapter 6: Braille.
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
            .'Years ago in a small town, a young boy who had lost his sight loved learning with his fingertips. '
            .'A teacher showed him how raised dots on paper could stand for letters and words. '
            .'With steady practice, the boy began reading storybooks by moving his fingers gently across each line. '
            .'Soon, he could read and write on his own, opening a whole new world of ideas.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (5 Marks)\n"
            .'During a bright morning in the courtyard, Neha was scattering grains for sparrows while her grandfather was hanging clean clothes on a line. '
            .'Suddenly, a strong gust of wind began to blow across the yard. '
            ."Neha's grandfather went inside to fetch clothespins, and when he came back, he saw Neha smiling as she placed a fresh bowl of water near the shade for the birds.";

        $questionsData = [
            // Section A — Passage 1 (5 x 1 = 5)
            [
                'name' => 'How did the young boy read storybooks?',
                'description' => $passage1,
                'marks' => 1,
                'solution' => 'He read storybooks by moving his fingers gently across each line of raised dots.',
                'options' => [
                    ['By moving his fingers gently across each line of raised dots', true],
                    ['By listening to a radio', false],
                    ['By looking through a telescope', false],
                    ['By using a magnifying glass', false],
                ],
            ],
            [
                'name' => 'What did the teacher show him stood for letters and words?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'A teacher showed him how raised dots on paper could stand for letters and words.',
                'options' => [
                    ['Coloured ribbons on a board', false],
                    ['Raised dots on paper', true],
                    ['Small pebbles in a bowl', false],
                    ['Lines drawn in sand', false],
                ],
            ],
            [
                'name' => 'What was the boy able to do after steady practice?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'After steady practice, he could read and write on his own.',
                'options' => [
                    ['Read and write on his own', true],
                    ['Fly a kite over the town', false],
                    ['Build a wooden boat', false],
                    ['Play the flute loudly', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: He moved his fingers _______ across each line.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'He moved his fingers gently across each line.',
                'options' => [
                    ['gently', true],
                    ['roughly', false],
                    ['angrily', false],
                    ['noisily', false],
                ],
            ],
            [
                'name' => 'State True or False: The boy gave up learning and never read a book.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'False — with steady practice, he read storybooks and learned to read and write on his own.',
                'options' => [
                    ['True', false],
                    ['False (he practised steadily and learned to read and write)', true],
                ],
            ],

            // Section A — Passage 2 (5 x 1 = 5)
            [
                'name' => 'What was Neha doing in the courtyard during the morning?',
                'description' => $passage2,
                'marks' => 1,
                'solution' => 'Neha was scattering grains for sparrows in the courtyard.',
                'options' => [
                    ['Scattering grains for sparrows', true],
                    ['Painting a wooden bench', false],
                    ['Reading a thick notebook', false],
                    ['Washing the school bus', false],
                ],
            ],
            [
                'name' => 'What was her grandfather doing?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Her grandfather was hanging clean clothes on a line.',
                'options' => [
                    ['Watering the mango trees', false],
                    ['Hanging clean clothes on a line', true],
                    ['Sweeping the street', false],
                    ['Cooking rice indoors', false],
                ],
            ],
            [
                'name' => 'Why did her grandfather go inside?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'He went inside to fetch clothespins when a strong gust of wind began to blow.',
                'options' => [
                    ['To fetch clothespins', true],
                    ['To drink a glass of milk', false],
                    ['To take a short nap', false],
                    ['To look for his spectacles', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Neha placed a fresh bowl of _______ near the shade for the birds.',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Neha placed a fresh bowl of water near the shade for the birds.',
                'options' => [
                    ['water', true],
                    ['soup', false],
                    ['juice', false],
                    ['milk', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What suddenly began to blow across the yard?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Suddenly, a strong gust of wind began to blow across the yard.',
                'options' => [
                    ['A strong gust of wind', true],
                    ['A heavy snowstorm', false],
                    ['A loud train whistle', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (12 x 1 = 12)
            [
                'name' => 'Past Continuous (was/were + action word + -ing): Change to past: I am reading a story. → I _______ a story.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"I" takes "was" + "reading" in Past Continuous tense.',
                'options' => [
                    ['was reading', true],
                    ['were reading', false],
                    ['am reading', false],
                    ['had read', false],
                ],
            ],
            [
                'name' => 'Past Continuous: Change to past: The children are playing in the garden. → The children _______ in the garden.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"The children" (plural) takes "were" + "playing".',
                'options' => [
                    ['was playing', false],
                    ['were playing', true],
                    ['are playing', false],
                    ['is playing', false],
                ],
            ],
            [
                'name' => 'Past Continuous: Change to past: A bird is sitting on the branch. → A bird _______ on the branch.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"A bird" (singular) takes "was" + "sitting".',
                'options' => [
                    ['was sitting', true],
                    ['were sitting', false],
                    ['is sitting', false],
                    ['are sitting', false],
                ],
            ],
            [
                'name' => 'Past Continuous: Change to past: The dogs are barking at the gate. → The dogs _______ at the gate.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"The dogs" (plural) takes "were" + "barking".',
                'options' => [
                    ['was barking', false],
                    ['were barking', true],
                    ['is barking', false],
                    ['are barking', false],
                ],
            ],
            [
                'name' => 'Consonant Cluster (spl / sp): Fill in the blank (spoon, splash, split): The stone made a cool _______ in the water.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Splash" starts with "spl" and fits water.',
                'options' => [
                    ['spoon', false],
                    ['splash', true],
                    ['split', false],
                    ['speak', false],
                ],
            ],
            [
                'name' => 'Consonant Cluster (sp): Fill in the blank (spoon, splash, split): Please stir the warm soup with a _______.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Spoon" starts with "sp" and is used to stir soup.',
                'options' => [
                    ['spoon', true],
                    ['splash', false],
                    ['split', false],
                    ['splendid', false],
                ],
            ],
            [
                'name' => 'Consonant Cluster (spl): Fill in the blank (splash, splendid, speak): We saw a _______ rainbow after the rain.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Splendid" starts with "spl" and means wonderful/magnificent.',
                'options' => [
                    ['splash', false],
                    ['splendid', true],
                    ['speak', false],
                    ['split', false],
                ],
            ],
            [
                'name' => 'Vocabulary: What does "invented" mean?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Invented" means created or designed something new.',
                'options' => [
                    ['created or designed something new', true],
                    ['washed clothes in a tub', false],
                ],
            ],
            [
                'name' => 'Vocabulary: What is a "blacksmith"?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'A blacksmith is a person who makes and repairs metal objects and tools.',
                'options' => [
                    ['a person who makes and repairs metal objects/tools', true],
                    ['a pilot', false],
                ],
            ],
            [
                'name' => 'Braille & Reading: Why are Braille books thicker than ordinary printed books?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Braille books use thick paper with raised dots that take more space than flat printed ink.',
                'options' => [
                    ['Because they use thick paper with raised dots that take more space', true],
                    ['Because they have heavy metal covers', false],
                    ['Because they are filled with pictures only', false],
                    ['Because they are soaked in water', false],
                ],
            ],
            [
                'name' => 'Eye Safety: Which precaution should you take near firecrackers or sparklers to protect your eyes?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Keep a safe distance and have an adult nearby; never hold sparklers close to your face.',
                'options' => [
                    ['Keep a safe distance and never hold sparklers close to your face', true],
                    ['Rub your eyes with dusty hands', false],
                    ['Look directly into burning crackers up close', false],
                    ['Run with lit sparklers indoors', false],
                ],
            ],
            [
                'name' => 'Punctuation: Add a full stop (.) or question mark (?) at the end: How does Braille help people read by touch',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"How does Braille help people read by touch?" asks a question, so it ends with (?).',
                'options' => [
                    ['.', false],
                    ['?', true],
                    [',', false],
                    [':', false],
                ],
            ],

            // Section C — Creative & Functional Writing (2 x 4 = 8)
            [
                'name' => 'Helping Classmates with Low Vision (4 Marks): Choose the best 4–5 sentences explaining how a caring classmate can help a friend who has low vision.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The paragraph clearly suggests helpful ways such as large-print text, good lighting, clear reading, and keeping paths clutter-free.',
                'options' => [
                    ['A caring classmate can help a friend with low vision in simple ways. We can share large-print notes and sit near good lighting. Reading blackboard points aloud clearly also helps. Keeping bags off the aisle makes walking safe.', true],
                    ['My pencil box is blue and yellow. I keep two pencils and an eraser inside it.', false],
                    ['A train runs on iron tracks. A bus has four wheels. Boats sail on water.', false],
                    ['Monday, Tuesday, Wednesday, Thursday. Apple, banana, orange, mango.', false],
                ],
            ],
            [
                'name' => 'Eye Safety & Precautions (4 Marks): Choose the best four short sentences listing safe habits to protect your eyes during play, festivals, or reading.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The paragraph clearly lists four practical eye safety habits for reading, play, and festivals.',
                'options' => [
                    ['Always read in bright light at a comfortable distance. Wash your eyes gently with clean water if dust gets in, without rubbing. Stay far from firecrackers during festivals. Rest your eyes between study or screen time.', true],
                    ['Yesterday we visited our uncle farm and saw golden grain stacked near the barn.', false],
                    ['A hen lays eggs and a cow gives us milk. A dog guards our home.', false],
                    ['I wake up early, brush my teeth, and drink a glass of warm milk before school.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData) {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Braille, Assessment',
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
