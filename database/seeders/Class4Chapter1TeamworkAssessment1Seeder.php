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

class Class4Chapter1TeamworkAssessment1Seeder extends Seeder
{
    /**
     * Seed the 30-mark (24 questions across Sections A, B, C) CBSE assessment
     * ("Teamwork and Unity, Assessment-1") under CBSE/NCERT -> Class 4 -> English -> Chapter 1: Teamwork and Unity.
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
            ['name' => 'Chapter 1: Teamwork and Unity', 'subject_id' => $subject->id],
            ['standard_id' => $standard->id, 'syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (5 Marks)\n"
            .'When a sudden rain shower started near the school gate, Tarun shared his large umbrella with two classmates who had forgotten theirs. '
            .'Walking slowly together, they reached the veranda dry and cheerful. '
            .'Later, the three friends worked on a science chart and divided the drawing and writing tasks fairly.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (5 Marks)\n"
            .'In a quiet village, a group of wolves moved together through the forest edge while a herd of cattle grazed near the open field. '
            .'Nearby, children walked past a grove of trees on their way to school, waving at a friendly farmer. '
            .'Everyone in the village cared for one another and celebrated festivals with joy.';

        $questionsData = [
            // Section A — Passage 1 (5 x 1 = 5)
            [
                'name' => 'When did Tarun share his umbrella?',
                'description' => $passage1,
                'marks' => 1,
                'solution' => 'Tarun shared his umbrella when a sudden rain shower started near the school gate.',
                'options' => [
                    ['During a sunny afternoon', false],
                    ['When a sudden rain shower started near the school gate', true],
                    ['Late at night at home', false],
                    ['Inside the school library', false],
                ],
            ],
            [
                'name' => "How many classmates shared Tarun's umbrella?",
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'Tarun shared his large umbrella with two classmates.',
                'options' => [
                    ['One classmate', false],
                    ['Two classmates', true],
                    ['Four classmates', false],
                    ['Five classmates', false],
                ],
            ],
            [
                'name' => 'How did the three friends divide the work on their science chart?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'They divided the drawing and writing tasks fairly.',
                'options' => [
                    ['Only one friend did everything', false],
                    ['They divided the drawing and writing tasks fairly', true],
                    ['They left the chart unfinished', false],
                    ['They asked the bus driver to draw it', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Walking slowly together, they reached the veranda dry and _______.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'They reached the veranda dry and cheerful.',
                'options' => [
                    ['cheerful', true],
                    ['angry', false],
                    ['muddy', false],
                    ['sleepy', false],
                ],
            ],
            [
                'name' => 'State True or False: Tarun kept the umbrella only for himself in the rain.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'False — Tarun shared his large umbrella with two classmates.',
                'options' => [
                    ['True', false],
                    ['False (he shared his large umbrella with two classmates)', true],
                ],
            ],

            // Section A — Passage 2 (5 x 1 = 5)
            [
                'name' => 'Where did the group of wolves move through?',
                'description' => $passage2,
                'marks' => 1,
                'solution' => 'The group of wolves moved together through the forest edge.',
                'options' => [
                    ['Through the forest edge', true],
                    ['Across the school playground', false],
                    ['Inside the village market', false],
                    ['Along a railway bridge', false],
                ],
            ],
            [
                'name' => 'What were the children walking past on their way to school?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'The children walked past a grove of trees on their way to school.',
                'options' => [
                    ['A busy bus stand', false],
                    ['A grove of trees', true],
                    ['A toy shop', false],
                    ['A cricket stadium', false],
                ],
            ],
            [
                'name' => 'Who did the children wave at?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'They waved at a friendly farmer.',
                'options' => [
                    ['A shopkeeper', false],
                    ['A friendly farmer', true],
                    ['A postman', false],
                    ['A bus conductor', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Everyone in the village cared for one another and celebrated _______ with joy.',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Everyone in the village celebrated festivals with joy.',
                'options' => [
                    ['festivals', true],
                    ['exams', false],
                    ['storms', false],
                    ['quarrels', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What were the cattle doing near the open field?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'A herd of cattle grazed near the open field.',
                'options' => [
                    ['Grazing', true],
                    ['Swimming in a lake', false],
                    ['Sleeping on rooftops', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (12 x 1 = 12)
            [
                'name' => 'Collective Nouns: Fill in the blank (pack, bunch, choir): A _______ of wolves walked quietly through the woods.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'A group of wolves is called a "pack".',
                'options' => [
                    ['pack', true],
                    ['bunch', false],
                    ['choir', false],
                    ['bouquet', false],
                ],
            ],
            [
                'name' => 'Collective Nouns: Fill in the blank (bunch, swarm, herd): Ananya picked a _______ of grapes from the bowl.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'A group of grapes is called a "bunch".',
                'options' => [
                    ['bunch', true],
                    ['swarm', false],
                    ['herd', false],
                    ['pack', false],
                ],
            ],
            [
                'name' => 'Collective Nouns: Fill in the blank (choir, grove, pack): The school _______ sang a cheerful song at assembly.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'A group of singers is called a "choir".',
                'options' => [
                    ['choir', true],
                    ['grove', false],
                    ['pack', false],
                    ['herd', false],
                ],
            ],
            [
                'name' => 'Collective Nouns: Fill in the blank (herd, bouquet, bunch): A _______ of elephants walked slowly near the river.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'A group of elephants is called a "herd".',
                'options' => [
                    ['herd', true],
                    ['bouquet', false],
                    ['bunch', false],
                    ['choir', false],
                ],
            ],
            [
                'name' => 'Prepositions of Place: Fill in the blank: The park lies _______ the book store and the lane.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Two places joined by "and" take "between".',
                'options' => [
                    ['between', true],
                    ['behind', false],
                    ['under', false],
                    ['into', false],
                ],
            ],
            [
                'name' => 'Prepositions of Place: Fill in the blank: A small garden is located _______ the post office.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Near" shows the garden is close to the post office.',
                'options' => [
                    ['near', true],
                    ['into', false],
                    ['above', false],
                    ['among', false],
                ],
            ],
            [
                'name' => 'Prepositions of Place: Fill in the blank: The bus stopped _______ the school building.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"In front of" shows the bus stopped right outside the front of the school building.',
                'options' => [
                    ['in front of', true],
                    ['into', false],
                    ['under', false],
                    ['through', false],
                ],
            ],
            [
                'name' => 'Prepositions of Place: Fill in the blank: A shaded bench sits _______ the tall trees.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Behind" shows the bench is situated at the back of the tall trees.',
                'options' => [
                    ['behind', true],
                    ['into', false],
                    ['upon', false],
                    ['through', false],
                ],
            ],
            [
                'name' => "Using 'will' (Future Action): Complete the sentence: I am folding the paper now; next I _______ cut along the pencil line.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'We use "will" for an action that happens next in the future.',
                'options' => [
                    ['will', true],
                    ['was', false],
                    ['were', false],
                    ['did', false],
                ],
            ],
            [
                'name' => "Using 'will' (Future Action): Complete the sentence: Anita is holding the old lady's hand; next they _______ cross the road safely.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'We use "will" for the upcoming action.',
                'options' => [
                    ['will', true],
                    ['was', false],
                    ['is', false],
                    ['had', false],
                ],
            ],
            [
                'name' => 'Word Meaning: What does "team spirit" mean?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Team spirit" means working together happily as a team.',
                'options' => [
                    ['working together happily as a team', true],
                    ['refusing to share', false],
                ],
            ],
            [
                'name' => 'Punctuation: Add a full stop (.) or question mark (?) at the end: We always help our friends when they need support',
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
                'name' => 'Short Paragraph — A Festival or Tradition We Enjoy (4 Marks): Choose the best 4–5 sentence paragraph about your favourite festival or food tradition and how people celebrate together.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The paragraph clearly describes the festival, food tradition, and how people celebrate together.',
                'options' => [
                    ['Diwali is my favourite festival. Families clean homes, light earthen diyas, and draw bright rangolis. My mother makes sweet laddoos to share with neighbours. Everyone celebrates together with joy.', true],
                    ['My pencil box is red and blue. I keep two sharp pencils and an eraser inside it.', false],
                    ['A train runs on iron tracks. A bus has four wheels. Boats sail on the pond.', false],
                    ['Monday, Tuesday, Wednesday, Thursday. Apple, banana, orange, mango.', false],
                ],
            ],
            [
                'name' => 'Step-by-Step Instructions (4 Marks): Choose the best four sentences in order describing how to make a paper cut-out chain or team symbol.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The instructions clearly explain folding paper, drawing the figure, cutting carefully, and unfolding/decorating.',
                'options' => [
                    ['First, fold a strip of coloured paper like a fan. Next, draw a paper doll or star shape on top. Then, cut along the outline without cutting the joined edges. Finally, open the strip to see a chain of friends!', true],
                    ['Yesterday we visited our uncle farm and saw golden grain stacked near the barn.', false],
                    ['A hen lays eggs and a cow gives us milk. A dog guards our home.', false],
                    ['I wake up early, brush my teeth, and drink a glass of warm milk before school.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData) {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Teamwork and Unity, Assessment-1',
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
