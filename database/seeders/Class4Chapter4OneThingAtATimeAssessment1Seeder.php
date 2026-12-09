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

class Class4Chapter4OneThingAtATimeAssessment1Seeder extends Seeder
{
    /**
     * Seed the 30-mark (24 questions across Sections A, B, C) CBSE assessment
     * ("One Thing at a Time, Assessment-1") under CBSE/NCERT -> Class 4 -> English -> Chapter 4: One Thing at a Time.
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
            ['name' => 'Chapter 4: One Thing at a Time', 'subject_id' => $subject->id],
            ['standard_id' => $standard->id, 'syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (5 Marks)\n"
            .'Rohan wanted to draw a neat map of his neighbourhood. Instead of rushing through it in five minutes, he took short, calm steps and coloured each part carefully. '
            .'When he finished, his map was clean and clear, and he had plenty of time left to read a story before dinner.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (5 Marks)\n"
            .'In the school courtyard during recess, some students are playing hopscotch while others are sitting under a shady tree sharing snacks. '
            .'Near the garden bench, a boy is watering a small sapling, and two girls are talking about their favourite books. '
            .'Everyone looks cheerful and active.';

        $questionsData = [
            // Section A — Passage 1 (5 x 1 = 5)
            [
                'name' => 'What did Rohan want to draw?',
                'description' => $passage1,
                'marks' => 1,
                'solution' => 'Rohan wanted to draw a neat map of his neighbourhood.',
                'options' => [
                    ['A neat map of his neighbourhood', true],
                    ['A giant rocket', false],
                    ['A bowl of fruits', false],
                    ['A train on a bridge', false],
                ],
            ],
            [
                'name' => 'How did Rohan colour each part of his drawing?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'He took short, calm steps and coloured each part carefully.',
                'options' => [
                    ['Carefully', true],
                    ['In five minutes without looking', false],
                    ['Only with black ink', false],
                    ['While running outside', false],
                ],
            ],
            [
                'name' => 'What did Rohan have time to do before dinner after finishing?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'He had plenty of time left to read a story before dinner.',
                'options' => [
                    ['Read a story', true],
                    ['Wash his bicycle', false],
                    ['Bake a cake', false],
                    ['Fly a kite at night', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: When he finished, his map was clean and _______.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'His map was clean and clear.',
                'options' => [
                    ['clear', true],
                    ['torn', false],
                    ['muddy', false],
                    ['empty', false],
                ],
            ],
            [
                'name' => 'State True or False: Rohan rushed carelessly and spoiled his drawing.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'False — instead of rushing, he took calm steps and made a clean, clear map.',
                'options' => [
                    ['True', false],
                    ['False (he took calm steps and made a clean, clear map)', true],
                ],
            ],

            // Section A — Passage 2 (5 x 1 = 5)
            [
                'name' => 'Where are some students playing hopscotch?',
                'description' => $passage2,
                'marks' => 1,
                'solution' => 'Some students are playing hopscotch in the school courtyard.',
                'options' => [
                    ['In the school courtyard', true],
                    ['Inside the library', false],
                    ['On the rooftop', false],
                    ['At the bus stand', false],
                ],
            ],
            [
                'name' => 'What are the students under the shady tree doing?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'They are sitting under a shady tree sharing snacks.',
                'options' => [
                    ['Sharing snacks', true],
                    ['Sleeping on benches', false],
                    ['Painting posters', false],
                    ['Counting stars', false],
                ],
            ],
            [
                'name' => 'What is the boy near the garden bench doing?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Near the garden bench, a boy is watering a small sapling.',
                'options' => [
                    ['Watering a small sapling', true],
                    ['Flying a paper kite', false],
                    ['Riding a bicycle', false],
                    ['Playing carrom', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Two girls are talking about their favourite _______.',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Two girls are talking about their favourite books.',
                'options' => [
                    ['books', true],
                    ['shoes', false],
                    ['umbrellas', false],
                    ['trains', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: How does everyone in the passage look?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Everyone looks cheerful and active.',
                'options' => [
                    ['Cheerful and active', true],
                    ['Angry and tired', false],
                    ['Lost in a forest', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (12 x 1 = 12)
            [
                'name' => 'Rhyming Words: Which word rhymes with "play"?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Day" (and "way") rhymes with "play".',
                'options' => [
                    ['day', true],
                    ['book', false],
                    ['park', false],
                    ['tree', false],
                ],
            ],
            [
                'name' => 'Rhyming Words: Which word rhymes with "well"?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Tell" (and "bell") rhymes with "well".',
                'options' => [
                    ['tell', true],
                    ['work', false],
                    ['sing', false],
                    ['kite', false],
                ],
            ],
            [
                'name' => 'Word Meaning: What does "trifle away" mean?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Trifle away" means to waste time or moments carelessly.',
                'options' => [
                    ['waste time or moments carelessly', true],
                    ['build a brick wall', false],
                ],
            ],
            [
                'name' => 'Present Continuous (is/are + action word + -ing): Frame a complete sentence using: a girl / is / singing a song.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"A girl is singing a song." is in Present Continuous tense.',
                'options' => [
                    ['A girl is singing a song.', true],
                    ['A girl are singing a song.', false],
                    ['A girl sing a song now.', false],
                    ['A girl singing is a song.', false],
                ],
            ],
            [
                'name' => 'Present Continuous (is/are + action word + -ing): Frame a complete sentence using: the birds / are / flying in the sky.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"The birds are flying in the sky." uses "are" + "flying".',
                'options' => [
                    ['The birds are flying in the sky.', true],
                    ['The birds is flying in the sky.', false],
                    ['The birds are fly in the sky.', false],
                    ['The birds flew in the sky.', false],
                ],
            ],
            [
                'name' => "Silent 'l' Words: Which word has a silent 'l'? (talk, lamp, fill)",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'In "talk", the "l" is silent.',
                'options' => [
                    ['talk', true],
                    ['lamp', false],
                    ['fill', false],
                    ['leaf', false],
                ],
            ],
            [
                'name' => "Silent 'l' Words: Which word has a silent 'l'? (calf, hill, milk)",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'In "calf", the "l" is silent.',
                'options' => [
                    ['calf', true],
                    ['hill', false],
                    ['milk', false],
                    ['plum', false],
                ],
            ],
            [
                'name' => "Silent 'l' Words: Which word has a silent 'l'? (balm, bell, gold)",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'In "balm", the "l" is silent.',
                'options' => [
                    ['balm', true],
                    ['bell', false],
                    ['gold', false],
                    ['blue', false],
                ],
            ],
            [
                'name' => 'Work or Play: Classify "arranging your school books for tomorrow" as Work or Play.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Arranging your school books is Work.',
                'options' => [
                    ['Work', true],
                    ['Play', false],
                ],
            ],
            [
                'name' => 'Work or Play: Classify "running a race with classmates" as Work or Play.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Running a race with classmates is Play.',
                'options' => [
                    ['Work', false],
                    ['Play', true],
                ],
            ],
            [
                'name' => 'Riddle: I am a tall white stick with a yellow top and a red tip; the longer I burn or stand, the shorter I grow. Who am I?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'A candle grows shorter as it burns.',
                'options' => [
                    ['Candle', true],
                    ['Umbrella', false],
                    ['Pencil box', false],
                    ['Coconut', false],
                ],
            ],
            [
                'name' => 'Punctuation: Add a full stop (.) or question mark (?) at the end: Work while you work and play while you play',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'It is a statement / advice, so it ends with a full stop (.).',
                'options' => [
                    ['.', true],
                    ['?', false],
                    [',', false],
                    [':', false],
                ],
            ],

            // Section C — Creative & Functional Writing (2 x 4 = 8)
            [
                'name' => 'My Daily Routine (4 Marks): Choose the best 4–5 sentence paragraph describing what you do in the morning, at school, and in the evening.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The paragraph clearly covers morning, school, and evening routines.',
                'options' => [
                    ['In the morning, I wake up early, brush my teeth, and eat a healthy breakfast. At school, I listen carefully in class and enjoy recess with my friends. In the evening, I finish my homework first and then play outside.', true],
                    ['My pencil box is red and yellow. I keep two erasers and a sharpener inside it.', false],
                    ['A train runs on iron tracks. A bus has four wheels. Boats sail on water.', false],
                    ['Monday, Tuesday, Wednesday, Thursday. Apple, banana, orange, mango.', false],
                ],
            ],
            [
                'name' => 'Holiday Fun & Riddles (4 Marks): Choose the best four short sentences about what you enjoy doing during holidays.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The paragraph clearly describes enjoyable holiday activities in four neat sentences.',
                'options' => [
                    ['During holidays, I wake up late and read my favourite adventure storybooks. In the afternoon, I play ludo and carrom with my cousins. Sometimes we make colourful paper boats and puppets together. Holidays give us time to learn and have fun.', true],
                    ['Yesterday we saw a traffic police officer standing near the busy crossing.', false],
                    ['A hen lays eggs and a cow gives us milk. A dog guards our home.', false],
                    ['Red, blue, green, yellow, purple. Circle, square, triangle, star.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData) {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'One Thing at a Time, Assessment-1',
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
