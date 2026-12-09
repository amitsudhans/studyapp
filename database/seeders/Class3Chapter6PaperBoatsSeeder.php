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

class Class3Chapter6PaperBoatsSeeder extends Seeder
{
    /**
     * Seed the 30-mark (24 questions across Sections A, B, C) CBSE assessment
     * ("Paper Boats, Assessment") under CBSE/NCERT -> Class 3 -> English -> Chapter 6: Paper Boats.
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
            ['name' => 'Chapter 6: Paper Boats', 'subject_id' => $subject->id],
            ['standard_id' => $standard->id, 'syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (5 Marks)\n"
            .'After school, Kavya went to the pond behind her house with a few sheets of blue and yellow paper. '
            .'She folded them carefully and made four little paper boats. When she placed them on the calm water, they floated slowly towards the other side. '
            .'A small boy sitting on a rock watched her boats and wanted to make one too, so Kavya gave him a yellow sheet and showed him how to fold it. '
            .'Soon, both children smiled as their boats sailed together on the pond.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (5 Marks)\n"
            .'One afternoon, Tarun walked past a shallow ditch near the garden path and spotted a tiny green caterpillar struggling in a puddle. '
            .'Tarun knelt down gently, picked up a broad leaf, and let the caterpillar climb onto it. '
            .'He placed the leaf safely on the dry grass near a bush. '
            .'The caterpillar crawled away happily, and Tarun continued his walk home feeling glad that he had helped a small creature.';

        $questionsData = [
            // Section A — Passage 1 (5 x 1 = 5)
            [
                'name' => 'Where did Kavya go after school?',
                'description' => $passage1,
                'marks' => 1,
                'solution' => 'Kavya went to the pond behind her house after school.',
                'options' => [
                    ['To the market', false],
                    ['To the pond behind her house', true],
                    ['To the library', false],
                    ['To the playground', false],
                ],
            ],
            [
                'name' => 'What colours of paper did Kavya bring with her?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'Kavya brought blue and yellow paper.',
                'options' => [
                    ['Red and green', false],
                    ['Blue and yellow', true],
                    ['Orange and purple', false],
                    ['Black and white', false],
                ],
            ],
            [
                'name' => 'How did Kavya help the boy sitting on the rock?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'Kavya gave him a yellow sheet and showed him how to fold it.',
                'options' => [
                    ['She gave him a toy train', false],
                    ['She gave him a yellow sheet and showed him how to fold it', true],
                    ['She asked him to go home', false],
                    ['She drew a picture for him', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Both children smiled as their boats _______ together on the pond.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'Both children smiled as their boats sailed together on the pond.',
                'options' => [
                    ['sank', false],
                    ['sailed', true],
                    ['jumped', false],
                    ['slept', false],
                ],
            ],
            [
                'name' => 'State True or False: Kavya refused to share her paper with the boy.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'False — Kavya happily gave him a yellow sheet and showed him how to fold it.',
                'options' => [
                    ['True', false],
                    ['False (she gave him a yellow sheet and showed him how to fold it)', true],
                ],
            ],

            // Section A — Passage 2 (5 x 1 = 5)
            [
                'name' => 'Where did Tarun spot the tiny green caterpillar?',
                'description' => $passage2,
                'marks' => 1,
                'solution' => 'Tarun spotted the tiny green caterpillar in a puddle near the garden path.',
                'options' => [
                    ['On a classroom desk', false],
                    ['In a puddle near the garden path', true],
                    ['Inside a school bag', false],
                    ['On a wooden bench', false],
                ],
            ],
            [
                'name' => 'What did Tarun use to lift the caterpillar out of the puddle?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Tarun picked up a broad leaf and let the caterpillar climb onto it.',
                'options' => [
                    ['A plastic spoon', false],
                    ['A broad leaf', true],
                    ['A paper boat', false],
                    ['A wooden stick', false],
                ],
            ],
            [
                'name' => 'Where did Tarun place the leaf?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Tarun placed the leaf safely on the dry grass near a bush.',
                'options' => [
                    ['Back into the puddle', false],
                    ['On the dry grass near a bush', true],
                    ['Inside his pocket', false],
                    ['On a rock in the pond', false],
                ],
            ],
            [
                'name' => 'How did Tarun feel as he walked home?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Tarun felt glad that he had helped a small creature.',
                'options' => [
                    ['Angry and tired', false],
                    ['Glad that he had helped a small creature', true],
                    ['Scared of the dark', false],
                    ['Sad and lonely', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: Why did Tarun kneel down near the ditch?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Tarun knelt down to help a tiny caterpillar out of a puddle.',
                'options' => [
                    ['To tie his shoelaces', false],
                    ['To help a tiny caterpillar out of a puddle', true],
                    ['To hide his school bag', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (12 x 1 = 12)
            [
                'name' => "Pronouns ('he' / 'she'): Fill in the blank: Riya made two paper boats. _______ put them in the water.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Riya is a girl, so we use "She".',
                'options' => [
                    ['He', false],
                    ['She', true],
                    ['It', false],
                    ['They', false],
                ],
            ],
            [
                'name' => "Pronouns ('he' / 'she'): Fill in the blank: Aarav saw a small ant near the stream. _______ helped it climb onto a leaf.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Aarav is a boy, so we use "He".',
                'options' => [
                    ['He', true],
                    ['She', false],
                    ['It', false],
                    ['We', false],
                ],
            ],
            [
                'name' => "Pronouns ('he' / 'she'): Fill in the blank: Nandini likes drawing rangolis. _______ colours them with bright powder.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Nandini is a girl, so we use "She".',
                'options' => [
                    ['He', false],
                    ['She', true],
                    ['It', false],
                    ['They', false],
                ],
            ],
            [
                'name' => "Pronouns ('he' / 'she'): Fill in the blank: Dev has a new kite. _______ flies it in the park every evening.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Dev is a boy, so we use "He".',
                'options' => [
                    ['He', true],
                    ['She', false],
                    ['It', false],
                    ['We', false],
                ],
            ],
            [
                'name' => 'Prepositions (in / on / under): Fill in the blank: The book is _______ the table.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'A book rests on top of a table, so we use "on".',
                'options' => [
                    ['in', false],
                    ['on', true],
                    ['under', false],
                    ['between', false],
                ],
            ],
            [
                'name' => 'Prepositions (in / on / under): Fill in the blank: The puppy is sleeping _______ the bed.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'We use "under" when something is beneath the bed.',
                'options' => [
                    ['in', false],
                    ['under', true],
                    ['between', false],
                    ['into', false],
                ],
            ],
            [
                'name' => 'Prepositions (in / on / under): Fill in the blank: The marbles are _______ the box.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Marbles kept inside a box use "in".',
                'options' => [
                    ['in', true],
                    ['on', false],
                    ['under', false],
                    ['above', false],
                ],
            ],
            [
                'name' => 'Prepositions (in / on / under): Fill in the blank: The school bag is _______ the chair.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'A bag placed beneath a chair uses "under".',
                'options' => [
                    ['in', false],
                    ['under', true],
                    ['into', false],
                    ['between', false],
                ],
            ],
            [
                'name' => 'Prepositions (in / on / under): Fill in the blank: The storybooks are _______ the shelf.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Books placed on a shelf use "on".',
                'options' => [
                    ['in', false],
                    ['on', true],
                    ['under', false],
                    ['into', false],
                ],
            ],
            [
                'name' => 'Odd One Out (Pronouns vs. Naming Words): Which word is not a pronoun? he, she, stream, they',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Stream" is a naming word (noun), while he, she, and they are pronouns.',
                'options' => [
                    ['he', false],
                    ['she', false],
                    ['stream', true],
                    ['they', false],
                ],
            ],
            [
                'name' => 'Verb Choice: Choose the right word: The paper boat _______ smoothly on the water. (sailed / barked)',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'A paper boat "sailed" on the water.',
                'options' => [
                    ['sailed', true],
                    ['barked', false],
                    ['climbed', false],
                    ['roared', false],
                ],
            ],
            [
                'name' => 'Punctuation: Add a full stop (.) or question mark (?) at the end: Can you help me fold a paper boat',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Can you help me fold a paper boat?" is a question, so it ends with (?).',
                'options' => [
                    ['.', false],
                    ['?', true],
                    [',', false],
                    [':', false],
                ],
            ],

            // Section C — Creative & Functional Writing (2 x 4 = 8)
            [
                'name' => 'Describing a Place / Picture (4 Marks): Choose the best four-sentence description of what children do in a park using clues (park, swing, slide, happy).',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The paragraph uses all four clues (park, swing, slide, happy) in clear, simple sentences.',
                'options' => [
                    ['Children go to the green park every evening to play. Some children sit on the swing and go high up in the air. Others climb the ladder and enjoy coming down the slide. Everyone laughs and feels very happy together.', true],
                    ['I have a blue pencil and a sharp eraser. My notebook is kept inside my school bag. I write neatly in class.', false],
                    ['Yesterday we went to a vegetable shop. We bought fresh potatoes, carrots, and cabbages for dinner.', false],
                    ['A lion roars loudly in the forest. Zebras graze in the zoo. Six sparrows sit on a sack.', false],
                ],
            ],
            [
                'name' => 'Short Paragraph — Helping a Friend (4 Marks): Choose the best 4–5 sentence paragraph about helping a friend or classmate.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The paragraph clearly describes a real-life moment of helping a classmate.',
                'options' => [
                    ['Yesterday, my friend Aarav dropped his pencil box in the corridor. All his pencils and erasers rolled across the floor. I quickly knelt down and helped him pick everything up. Aarav smiled and thanked me warmly, and I felt happy to help a friend.', true],
                    ['My favourite colour is yellow. I have five crayons in my box. I draw a big sun in my drawing book.', false],
                    ['A bus has four wheels and a steering wheel. Trains run on iron tracks. Aeroplanes fly in the sky.', false],
                    ['On Sunday morning, we drank hot milk and ate idli and sambar for breakfast.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData) {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Paper Boats, Assessment',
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
