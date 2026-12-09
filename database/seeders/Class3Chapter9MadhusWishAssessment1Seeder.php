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

class Class3Chapter9MadhusWishAssessment1Seeder extends Seeder
{
    /**
     * Seed the 30-mark (24 questions across Sections A, B, C) CBSE assessment
     * ("Madhu's Wish, Assessment-1") under CBSE/NCERT -> Class 3 -> English -> Chapter 9: Madhu's Wish.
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
            ['name' => "Chapter 9: Madhu's Wish", 'subject_id' => $subject->id],
            ['standard_id' => $standard->id, 'syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (5 Marks)\n"
            .'Leela sat near a shady banyan tree with her lunchbox when an old man walked by slowly. '
            .'Leela noticed he looked tired and shared her rotis and fruit with him. '
            .'Pleased by her thoughtfulness, the old man smiled and told her that a friendly spirit in the tree would grant her one special wish. '
            .'Leela thought carefully before speaking so she would not forget anything important.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (5 Marks)\n"
            .'At a family picnic, baskets held sweet laddoos, ripe bananas and melons, and crisp potato chips and vadas. '
            .'After eating salty snacks, Kabir felt very thirsty and reached for a jug of water. '
            .'Having water right away kept him fresh while everyone played games in the garden.';

        $questionsData = [
            // Section A — Passage 1 (5 x 1 = 5)
            [
                'name' => 'Where was Leela sitting with her lunchbox?',
                'description' => $passage1,
                'marks' => 1,
                'solution' => 'Leela sat near a shady banyan tree with her lunchbox.',
                'options' => [
                    ['Near a shady banyan tree', true],
                    ['Inside a busy market', false],
                    ['On a school bench', false],
                    ['Beside a railway track', false],
                ],
            ],
            [
                'name' => 'What did Leela share with the old man?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'Leela shared her rotis and fruit with him.',
                'options' => [
                    ['Her crayons and notebook', false],
                    ['Her rotis and fruit', true],
                    ['Her toy train', false],
                    ['Her blue umbrella', false],
                ],
            ],
            [
                'name' => 'Why did the old man say her wish would be granted?',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'The old man was pleased by her thoughtfulness in sharing her food.',
                'options' => [
                    ['Because she sang loudly', false],
                    ['Because he was pleased by her thoughtfulness', true],
                    ['Because she ran fast', false],
                    ['Because she drew a picture', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Leela thought _______ before speaking.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'Leela thought carefully before speaking.',
                'options' => [
                    ['carelessly', false],
                    ['carefully', true],
                    ['angrily', false],
                    ['loudly', false],
                ],
            ],
            [
                'name' => 'State True or False: Leela was unkind to the tired old man.',
                'description' => 'Section A — Passage 1',
                'marks' => 1,
                'solution' => 'False — Leela was thoughtful and shared her rotis and fruit with him.',
                'options' => [
                    ['True', false],
                    ['False (she shared her rotis and fruit kindly)', true],
                ],
            ],

            // Section A — Passage 2 (5 x 1 = 5)
            [
                'name' => 'Which fruits were in the baskets at the picnic?',
                'description' => $passage2,
                'marks' => 1,
                'solution' => 'The baskets held ripe bananas and melons.',
                'options' => [
                    ['Apples and cherries', false],
                    ['Ripe bananas and melons', true],
                    ['Oranges and plums', false],
                    ['Guavas and pears', false],
                ],
            ],
            [
                'name' => 'Name two salty snacks mentioned in the passage.',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'The passage mentions crisp potato chips and vadas.',
                'options' => [
                    ['Laddoos and kheer', false],
                    ['Potato chips and vadas', true],
                    ['Bananas and melons', false],
                    ['Rotis and fruit', false],
                ],
            ],
            [
                'name' => 'What did Kabir reach for after eating salty snacks?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Kabir reached for a jug of water.',
                'options' => [
                    ['A tin of sweets', false],
                    ['A jug of water', true],
                    ['A cricket bat', false],
                    ['A paper kite', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Having water right away kept him _______ while playing games.',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Having water right away kept him fresh while playing games.',
                'options' => [
                    ['tired', false],
                    ['fresh', true],
                    ['sleepy', false],
                    ['hungry', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: Where did everyone play games?',
                'description' => 'Section A — Passage 2',
                'marks' => 1,
                'solution' => 'Everyone played games in the garden.',
                'options' => [
                    ['In the garden', true],
                    ['Inside a cupboard', false],
                    ['On a train roof', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (12 x 1 = 12)
            [
                'name' => 'Food Sorting (Fruit): Which item belongs in the Fruits basket? (banana, potato chips, laddoo)',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Banana is a fruit, potato chips are a salty snack, and laddoo is a sweet.',
                'options' => [
                    ['banana', true],
                    ['potato chips', false],
                    ['laddoo', false],
                    ['vada', false],
                ],
            ],
            [
                'name' => 'Food Sorting (Sweet): Which item belongs in the Sweets basket? (laddoo, jackfruit, kachori)',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Laddoo is a sweet, jackfruit is a fruit, and kachori is a salty snack.',
                'options' => [
                    ['laddoo', true],
                    ['jackfruit', false],
                    ['kachori', false],
                    ['samosa', false],
                ],
            ],
            [
                'name' => 'Character Words: Fill in the blank (selfish, brave, polite, kind): The boy helped his grandmother cross the lane. He is _______.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Helping his grandmother shows the boy is "kind".',
                'options' => [
                    ['selfish', false],
                    ['kind', true],
                    ['greedy', false],
                    ['lazy', false],
                ],
            ],
            [
                'name' => 'Character Words: Fill in the blank (selfish, brave, polite, kind): The girl rescued the kitten from danger. She is _______.',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Rescuing a kitten from danger shows the girl is "brave".',
                'options' => [
                    ['brave', true],
                    ['selfish', false],
                    ['lazy', false],
                    ['greedy', false],
                ],
            ],
            [
                'name' => "Joining with 'and': Combine using and: Rina draws pictures. Rina colours them.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Rina draws pictures and colours them.',
                'options' => [
                    ['Rina draws pictures and colours them.', true],
                    ['Rina draws pictures but colours them.', false],
                    ['Rina draws pictures because colours them.', false],
                    ['Rina draws pictures or colours them.', false],
                ],
            ],
            [
                'name' => "Joining with 'but': Combine using but: Suresh likes sweets. His sister does not.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Suresh likes sweets, but his sister does not.',
                'options' => [
                    ['Suresh likes sweets, but his sister does not.', true],
                    ['Suresh likes sweets because his sister does not.', false],
                    ['Suresh likes sweets and his sister does not.', false],
                    ['Suresh likes sweets or his sister does not.', false],
                ],
            ],
            [
                'name' => "Joining with 'but': Combine using but: Anu wants a new toy. She has no money today.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Anu wants a new toy, but she has no money today.',
                'options' => [
                    ['Anu wants a new toy, but she has no money today.', true],
                    ['Anu wants a new toy because she has no money today.', false],
                    ['Anu wants a new toy and she has no money today.', false],
                    ['Anu wants a new toy or she has no money today.', false],
                ],
            ],
            [
                'name' => "Using 'because': Complete the sentence: The old man thanked the child because _______.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Because" explains the reason: she shared her food with him.',
                'options' => [
                    ['she shared her food with him', true],
                    ['the sky was cloudy', false],
                    ['a bus drove past', false],
                    ['two yellow balloons', false],
                ],
            ],
            [
                'name' => "Using 'because': Complete the sentence: Aarav drank water because _______.",
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => '"Because" explains the reason: he felt thirsty.',
                'options' => [
                    ['he felt very thirsty', true],
                    ['his kite was red', false],
                    ['birds were singing', false],
                    ['the grass was green', false],
                ],
            ],
            [
                'name' => 'Same Starting Letter: Complete the alliteration pattern with words starting with P: Peas / Pick Peas / _______',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Every word starts with "P": "Parrots Pick Peas" (or "Pandas Pick Peas").',
                'options' => [
                    ['Parrots Pick Peas', true],
                    ['Monkeys Eat Bananas', false],
                    ['Cows Drink Water', false],
                    ['Cats Chase Mice', false],
                ],
            ],
            [
                'name' => 'Same Starting Letter: What is the first letter of every word in "Sita Sings Songs"?',
                'description' => 'Section B — Grammar & Vocabulary',
                'marks' => 1,
                'solution' => 'Sita, Sings, and Songs all begin with the letter S.',
                'options' => [
                    ['S', true],
                    ['P', false],
                    ['B', false],
                    ['M', false],
                ],
            ],
            [
                'name' => 'Punctuation: Add a full stop (.) or question mark (?) at the end: Water is very important for us',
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
                'name' => 'Story Completion (4 Marks): Choose the best 4–5 sentence story about a helpful child who meets a friend or elder near trees or fields.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The paragraph clearly continues a story about a helpful child meeting an elder near trees/fields.',
                'options' => [
                    ['Meera was walking past green fields when she saw an old farmer carrying a heavy sack. She ran to help him carry some mangoes to his cart. The farmer smiled warmly and blessed her. Meera felt happy to help.', true],
                    ['My pencil box is blue and has an eraser. I keep two sharp pencils inside it.', false],
                    ['A train runs on iron tracks. A bus has four wheels. Ships sail on the sea.', false],
                    ['Monday, Tuesday, Wednesday, Thursday. Apple, banana, orange, mango.', false],
                ],
            ],
            [
                'name' => 'Craft Steps — Making a Paper Mat (4 Marks): Choose the best four-sentence sequence showing how to decorate a paper sheet to make a table mat.',
                'description' => 'Section C — Creative & Functional Writing (4 Marks)',
                'marks' => 4,
                'solution' => 'The sequence clearly shows how to draw, tear/cut coloured paper, stick pieces, and finish the paper mat.',
                'options' => [
                    ['First, take a clean chart paper sheet and draw a neat border. Next, tear or cut coloured paper into small fruit shapes. Then, paste the bright cut-outs neatly onto the sheet with glue. Finally, let it dry and use it as a table mat!', true],
                    ['Yesterday it rained heavily in the afternoon, so we played carrom indoors.', false],
                    ['Lions roar in the forest. Zebras graze in the zoo. Ducks swim in the pond.', false],
                    ['I wake up early, brush my teeth, and drink a glass of warm milk before school.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData) {
            $exam = Exam::updateOrCreate(
                [
                    'name' => "Madhu's Wish, Assessment-1",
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
