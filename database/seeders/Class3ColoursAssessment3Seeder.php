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

class Class3ColoursAssessment3Seeder extends Seeder
{
    /**
     * Seed the 40-mark (36 questions across Sections A, B, C, D) CBSE assessment
     * ("Colours, Assessment-3") for Class 3 English Chapter 1: Colours.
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
            ['name' => 'Chapter 1: Colours', 'subject_id' => $subject->id],
            ['standard_id' => $standard->id, 'syllabus_id' => $syllabus->id]
        );

        $questionsData = [
            // SECTION A – READING COMPREHENSION (8 Marks)
            // Q1. Picture story about the duck and hen (4 x 1 = 4)
            [
                'name' => 'Where did the duck invite the hen to go?',
                'description' => 'SECTION A – READING COMPREHENSION (Q1: Picture Story — Fun with Friends)',
                'marks' => 1,
                'solution' => 'The duck said: "Come dear hen, let us go to the village fair."',
                'options' => [
                    ['To the city park', false],
                    ['To the village fair', true],
                    ['To the school', false],
                    ['To the forest', false],
                ],
            ],
            [
                'name' => 'Who did the hen want to bring along?',
                'description' => 'SECTION A – READING COMPREHENSION (Q1: Picture Story — Fun with Friends)',
                'marks' => 1,
                'solution' => 'The hen said: "All right. Let me bring my chicks."',
                'options' => [
                    ['Her puppies', false],
                    ['Her kittens', false],
                    ['Her chicks', true],
                    ['Her friends', false],
                ],
            ],
            [
                'name' => 'What did the hen say when they reached the stream?',
                'description' => 'SECTION A – READING COMPREHENSION (Q1: Picture Story — Fun with Friends)',
                'marks' => 1,
                'solution' => 'The hen said: "I cannot swim. How shall we cross the stream?"',
                'options' => [
                    ['Let us jump into the water', false],
                    ['I cannot swim. How shall we cross the stream?', true],
                    ['Let us go back home', false],
                    ['I love swimming in streams', false],
                ],
            ],
            [
                'name' => 'Who had a plan to cross the stream?',
                'description' => 'SECTION A – READING COMPREHENSION (Q1: Picture Story — Fun with Friends)',
                'marks' => 1,
                'solution' => 'The duck said: "I have a plan..." and carried the hen across.',
                'options' => [
                    ['The hen', false],
                    ['The chicks', false],
                    ['The duck', true],
                    ['The frog', false],
                ],
            ],

            // Q2. Poem 'Colours' (4 x 1 = 4)
            [
                'name' => 'Which of these are two colours mentioned in the poem "Colours"?',
                'description' => 'SECTION A – READING COMPREHENSION (Q2: Poem — Colours)',
                'marks' => 1,
                'solution' => 'The poem mentions red, yellow, blue, green, purple, and black.',
                'options' => [
                    ['Red and yellow', true],
                    ['Pink and silver', false],
                    ['White and grey', false],
                    ['Orange and gold', false],
                ],
            ],
            [
                'name' => 'How many children are there in the poem "Colours"?',
                'description' => 'SECTION A – READING COMPREHENSION (Q2: Poem — Colours)',
                'marks' => 1,
                'solution' => 'There are two children ("I" and "you") sharing crayons in the poem.',
                'options' => [
                    ['One', false],
                    ['Two', true],
                    ['Three', false],
                    ['Four', false],
                ],
            ],
            [
                'name' => 'Which colour does one child need in the poem "Colours"?',
                'description' => 'SECTION A – READING COMPREHENSION (Q2: Poem — Colours)',
                'marks' => 1,
                'solution' => 'The poem says: "I need the red and you need the black."',
                'options' => [
                    ['Red', true],
                    ['White', false],
                    ['Orange', false],
                    ['Brown', false],
                ],
            ],
            [
                'name' => 'What happens when the children share their crayons?',
                'description' => 'SECTION A – READING COMPREHENSION (Q2: Poem — Colours)',
                'marks' => 1,
                'solution' => 'The poem says: "If we share our crayons, we have a full pack!"',
                'options' => [
                    ['They lose their crayons', false],
                    ['They have a full pack', true],
                    ['They stop drawing', false],
                    ['They break the crayons', false],
                ],
            ],

            // SECTION B – VOCABULARY (8 Marks)
            // Q3. Rearrange the letters to find the names of colours (5 x 1 = 5)
            [
                'name' => 'Rearrange the letters to find the colour: LEBU – __________',
                'description' => 'SECTION B – VOCABULARY (Q3: Rearrange Letters)',
                'marks' => 1,
                'solution' => 'L-E-B-U rearranges to BLUE.',
                'options' => [
                    ['BELL', false],
                    ['BLUE', true],
                    ['LUBE', false],
                    ['BULL', false],
                ],
            ],
            [
                'name' => 'Rearrange the letters to find the colour: LYLEWO – __________',
                'description' => 'SECTION B – VOCABULARY (Q3: Rearrange Letters)',
                'marks' => 1,
                'solution' => 'L-Y-L-E-W-O rearranges to YELLOW.',
                'options' => [
                    ['YELLOW', true],
                    ['WILLOW', false],
                    ['FOLLOW', false],
                    ['HOLLOW', false],
                ],
            ],
            [
                'name' => 'Rearrange the letters to find the colour: RENEG – __________',
                'description' => 'SECTION B – VOCABULARY (Q3: Rearrange Letters)',
                'marks' => 1,
                'solution' => 'R-E-N-E-G rearranges to GREEN.',
                'options' => [
                    ['GRAIN', false],
                    ['GREEN', true],
                    ['GREAT', false],
                    ['GRAPE', false],
                ],
            ],
            [
                'name' => 'Rearrange the letters to find the colour: RUPPEL – __________',
                'description' => 'SECTION B – VOCABULARY (Q3: Rearrange Letters)',
                'marks' => 1,
                'solution' => 'R-U-P-P-E-L rearranges to PURPLE.',
                'options' => [
                    ['PEOPLE', false],
                    ['PURPLE', true],
                    ['PUPPET', false],
                    ['PEBBLE', false],
                ],
            ],
            [
                'name' => 'Rearrange the letters to find the colour: NROBW – __________',
                'description' => 'SECTION B – VOCABULARY (Q3: Rearrange Letters)',
                'marks' => 1,
                'solution' => 'N-R-O-B-W rearranges to BROWN.',
                'options' => [
                    ['CROWN', false],
                    ['DROWN', false],
                    ['BROWN', true],
                    ['FROWN', false],
                ],
            ],

            // Q4. Match the animals with their young ones (3 x 1 = 3)
            [
                'name' => 'Match the animal with its young one: Duck → __________',
                'description' => 'SECTION B – VOCABULARY (Q4: Animals and Young Ones)',
                'marks' => 1,
                'solution' => 'The young one of a duck is a Duckling.',
                'options' => [
                    ['Puppy', false],
                    ['Duckling', true],
                    ['Kitten', false],
                    ['Calf', false],
                ],
            ],
            [
                'name' => 'Match the animal with its young one: Cat → __________',
                'description' => 'SECTION B – VOCABULARY (Q4: Animals and Young Ones)',
                'marks' => 1,
                'solution' => 'The young one of a cat is a Kitten.',
                'options' => [
                    ['Puppy', false],
                    ['Duckling', false],
                    ['Kitten', true],
                    ['Chick', false],
                ],
            ],
            [
                'name' => 'Match the animal with its young one: Dog → __________',
                'description' => 'SECTION B – VOCABULARY (Q4: Animals and Young Ones)',
                'marks' => 1,
                'solution' => 'The young one of a dog is a Puppy.',
                'options' => [
                    ['Puppy', true],
                    ['Duckling', false],
                    ['Kitten', false],
                    ['Calf', false],
                ],
            ],

            // SECTION C – GRAMMAR (12 Marks)
            // Q5. Circle the action words in the following sentences (4 x 1 = 4)
            [
                'name' => 'Identify the action word in: "The children laugh loudly."',
                'description' => 'SECTION C – GRAMMAR (Q5: Action Words)',
                'marks' => 1,
                'solution' => '"Laugh" is the action word (verb) in the sentence.',
                'options' => [
                    ['The', false],
                    ['children', false],
                    ['laugh', true],
                    ['loudly', false],
                ],
            ],
            [
                'name' => 'Identify the action word in: "Birds fly in the sky."',
                'description' => 'SECTION C – GRAMMAR (Q5: Action Words)',
                'marks' => 1,
                'solution' => '"Fly" is the action word (verb) in the sentence.',
                'options' => [
                    ['Birds', false],
                    ['fly', true],
                    ['in', false],
                    ['sky', false],
                ],
            ],
            [
                'name' => 'Identify the action word in: "I eat an apple."',
                'description' => 'SECTION C – GRAMMAR (Q5: Action Words)',
                'marks' => 1,
                'solution' => '"Eat" is the action word (verb) in the sentence.',
                'options' => [
                    ['I', false],
                    ['eat', true],
                    ['an', false],
                    ['apple', false],
                ],
            ],
            [
                'name' => 'Identify the action word in: "The boy runs fast."',
                'description' => 'SECTION C – GRAMMAR (Q5: Action Words)',
                'marks' => 1,
                'solution' => '"Runs" is the action word (verb) in the sentence.',
                'options' => [
                    ['The', false],
                    ['boy', false],
                    ['runs', true],
                    ['fast', false],
                ],
            ],

            // Q6. Fill in the blanks with suitable words (4 x 1 = 4)
            [
                'name' => 'Fill in the blank with a suitable word: Anu eats an __________.',
                'description' => 'SECTION C – GRAMMAR (Q6: Fill in the Blanks)',
                'marks' => 1,
                'solution' => 'From Page 8 of the textbook: "Anu eats an apple."',
                'options' => [
                    ['apple', true],
                    ['ball', false],
                    ['ribbon', false],
                    ['van', false],
                ],
            ],
            [
                'name' => 'Fill in the blank with a suitable word: Usha uses an __________.',
                'description' => 'SECTION C – GRAMMAR (Q6: Fill in the Blanks)',
                'marks' => 1,
                'solution' => 'From Page 12 of the textbook: "Usha uses an umbrella."',
                'options' => [
                    ['pencil', false],
                    ['umbrella', true],
                    ['box', false],
                    ['sack', false],
                ],
            ],
            [
                'name' => 'Fill in the blank with a suitable word: The teacher tells a __________.',
                'description' => 'SECTION C – GRAMMAR (Q6: Fill in the Blanks)',
                'marks' => 1,
                'solution' => 'From Page 11 of the textbook: "The teacher tells a tale."',
                'options' => [
                    ['tale', true],
                    ['fish', false],
                    ['wall', false],
                    ['kite', false],
                ],
            ],
            [
                'name' => 'Fill in the blank with a suitable word: Zebras graze in the __________.',
                'description' => 'SECTION C – GRAMMAR (Q6: Fill in the Blanks)',
                'marks' => 1,
                'solution' => 'From Page 12 of the textbook: "Zebras graze in the zoo."',
                'options' => [
                    ['pocket', false],
                    ['zoo', true],
                    ['box', false],
                    ['glass', false],
                ],
            ],

            // Q7. Arrange the following words in alphabetical order (4 x 1 = 4)
            [
                'name' => 'Arrange in alphabetical order: Yellow, Blue, Purple, Green, Red',
                'description' => 'SECTION C – GRAMMAR (Q7: Alphabetical Order)',
                'marks' => 1,
                'solution' => 'B → G → P → R → Y gives: Blue, Green, Purple, Red, Yellow.',
                'options' => [
                    ['Blue, Green, Purple, Red, Yellow', true],
                    ['Blue, Purple, Green, Red, Yellow', false],
                    ['Green, Blue, Red, Purple, Yellow', false],
                    ['Yellow, Red, Purple, Green, Blue', false],
                ],
            ],
            [
                'name' => 'Arrange in alphabetical order: Mango, Apple, Banana, Orange',
                'description' => 'SECTION C – GRAMMAR (Q7: Alphabetical Order)',
                'marks' => 1,
                'solution' => 'A → B → M → O gives: Apple, Banana, Mango, Orange.',
                'options' => [
                    ['Apple, Banana, Orange, Mango', false],
                    ['Apple, Banana, Mango, Orange', true],
                    ['Banana, Apple, Mango, Orange', false],
                    ['Mango, Orange, Apple, Banana', false],
                ],
            ],
            [
                'name' => 'Arrange in alphabetical order: Dog, Cat, Hen, Duck',
                'description' => 'SECTION C – GRAMMAR (Q7: Alphabetical Order)',
                'marks' => 1,
                'solution' => 'C → Do → Du → H gives: Cat, Dog, Duck, Hen.',
                'options' => [
                    ['Cat, Duck, Dog, Hen', false],
                    ['Cat, Dog, Duck, Hen', true],
                    ['Dog, Cat, Duck, Hen', false],
                    ['Hen, Duck, Dog, Cat', false],
                ],
            ],
            [
                'name' => 'Arrange in alphabetical order: Grapes, Cherry, Apple, Banana',
                'description' => 'SECTION C – GRAMMAR (Q7: Alphabetical Order)',
                'marks' => 1,
                'solution' => 'A → B → C → G gives: Apple, Banana, Cherry, Grapes.',
                'options' => [
                    ['Apple, Banana, Cherry, Grapes', true],
                    ['Apple, Cherry, Banana, Grapes', false],
                    ['Banana, Apple, Cherry, Grapes', false],
                    ['Cherry, Apple, Banana, Grapes', false],
                ],
            ],

            // SECTION D – TEXTBOOK AND LANGUAGE SKILLS (12 Marks)
            // Q8. Answer the following questions (4 x 2 = 8)
            [
                'name' => 'Why did the children want to share their crayons? (2 Marks)',
                'description' => 'SECTION D – TEXTBOOK AND LANGUAGE SKILLS (Q8: Short Answer)',
                'marks' => 2,
                'solution' => 'One child needed the red crayon and the other needed the black crayon, so they wanted to share to have all colours.',
                'options' => [
                    ['Because one needed red and the other needed black to have all colours', true],
                    ['Because their crayons were broken', false],
                    ['Because they wanted to throw them away', false],
                    ['Because they only liked black colour', false],
                ],
            ],
            [
                'name' => 'How can the children have a full pack of crayons? (2 Marks)',
                'description' => 'SECTION D – TEXTBOOK AND LANGUAGE SKILLS (Q8: Short Answer)',
                'marks' => 2,
                'solution' => 'The children can have a full pack of crayons by sharing their crayons with each other.',
                'options' => [
                    ['By hiding their crayons in a bag', false],
                    ['By sharing their crayons with each other', true],
                    ['By using only one colour', false],
                    ['By leaving them in the playground', false],
                ],
            ],
            [
                'name' => 'How did the duck help the hen and the chicks? (2 Marks)',
                'description' => 'SECTION D – TEXTBOOK AND LANGUAGE SKILLS (Q8: Short Answer)',
                'marks' => 2,
                'solution' => 'The duck carried the hen on her back and the ducklings carried the chicks safely across the stream.',
                'options' => [
                    ['The duck built a boat out of paper', false],
                    ['The duck carried the hen on her back and the ducklings carried the chicks across the stream', true],
                    ['The duck asked them to stay at home', false],
                    ['The duck gave them umbrellas', false],
                ],
            ],
            [
                'name' => 'What do you understand from the story "Fun with Friends"? (2 Marks)',
                'description' => 'SECTION D – TEXTBOOK AND LANGUAGE SKILLS (Q8: Short Answer)',
                'marks' => 2,
                'solution' => 'The story teaches us that friends help each other in need and enjoy going places together.',
                'options' => [
                    ['Friends should never go out together', false],
                    ['Friends help each other and have fun together', true],
                    ['Only ducks can go to the village fair', false],
                    ['We should not talk to others', false],
                ],
            ],

            // Q9. Make meaningful words by joining the word pairs (4 x 1 = 4)
            [
                'name' => 'Make a meaningful word by joining: Rain + Bow = ____________',
                'description' => 'SECTION D – TEXTBOOK AND LANGUAGE SKILLS (Q9: Word Pairs)',
                'marks' => 1,
                'solution' => 'Rain + Bow = Rainbow.',
                'options' => [
                    ['Rainbow', true],
                    ['Raindrop', false],
                    ['Raincoat', false],
                    ['Bowrain', false],
                ],
            ],
            [
                'name' => 'Make a meaningful word by joining: Blue + Berry = ____________',
                'description' => 'SECTION D – TEXTBOOK AND LANGUAGE SKILLS (Q9: Word Pairs)',
                'marks' => 1,
                'solution' => 'Blue + Berry = Blueberry.',
                'options' => [
                    ['Blackberry', false],
                    ['Blueberry', true],
                    ['Strawberry', false],
                    ['Berryblue', false],
                ],
            ],
            [
                'name' => 'Make a meaningful word by joining: News + Paper = ____________',
                'description' => 'SECTION D – TEXTBOOK AND LANGUAGE SKILLS (Q9: Word Pairs)',
                'marks' => 1,
                'solution' => 'News + Paper = Newspaper.',
                'options' => [
                    ['Notebook', false],
                    ['Newspaper', true],
                    ['Papernews', false],
                    ['Newsbook', false],
                ],
            ],
            [
                'name' => 'Make a meaningful word by joining: Basket + Ball = ____________',
                'description' => 'SECTION D – TEXTBOOK AND LANGUAGE SKILLS (Q9: Word Pairs)',
                'marks' => 1,
                'solution' => 'Basket + Ball = Basketball.',
                'options' => [
                    ['Football', false],
                    ['Basketball', true],
                    ['Volleyball', false],
                    ['Ballbasket', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData) {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Colours, Assessment-3',
                    'syllabus_id' => $syllabus->id,
                    'standard_id' => $standard->id,
                    'subject_id' => $subject->id,
                    'chapter_id' => $chapter->id,
                ],
                [
                    'created_by' => $admin->id,
                    'type' => 2, // Non-Timed CBSE Assessment
                    'duration' => null,
                    'status' => 1,
                    'total_mark' => 40,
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
                        'type' => 1, // MCQ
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
