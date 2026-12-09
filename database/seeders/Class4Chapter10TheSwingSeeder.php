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

class Class4Chapter10TheSwingSeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("The Swing, Assessment") under CBSE/NCERT -> Class 4 -> English -> Chapter 10: The Swing.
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
            ['name' => 'Chapter 10: The Swing', 'subject_id' => $subject->id],
            ['standard_id' => $standard->id, 'syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            ."In the late afternoon breeze, Meera loves riding the wooden swing tied to a sturdy branch in her grandparents' yard. "
            .'Each time she pushes forward, she rises high above the garden fence and spots winding streams, green fields, and grazing cows across the valley. '
            .'When she glides back down, she sees the tiled roof of the house and smiles as the cool air rushes past her face.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'Near two terracotta flower pots in the sunny courtyard, small creatures and garden helpers were busy. '
            .'A bright ladybug sat right between the two pots, while a yellow butterfly fluttered above the blossoms. '
            .'A honeybee rested on a petal, a little ant walked under a fallen leaf, and a blue watering can stood beside one pot.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => "Where is the wooden swing tied in Meera's grandparents' yard?",
                'description' => $passage1,
                'solution' => "The wooden swing is tied to a sturdy branch in her grandparents' yard.",
                'options' => [
                    ['To a sturdy branch', true],
                    ['To a plastic pole', false],
                    ['Inside a classroom', false],
                    ['Near a bus stop', false],
                ],
            ],
            [
                'name' => 'What does Meera see across the valley when she rises high above the garden fence?',
                'description' => 'Section A — Passage 1',
                'solution' => 'She spots winding streams, green fields, and grazing cows across the valley.',
                'options' => [
                    ['Winding streams, green fields, and grazing cows', true],
                    ['Tall buildings and traffic lights', false],
                    ['Snowy mountains and igloos', false],
                    ['Ships and lighthouses', false],
                ],
            ],
            [
                'name' => 'What does she see when she glides back down?',
                'description' => 'Section A — Passage 1',
                'solution' => 'When she glides back down, she sees the tiled roof of the house.',
                'options' => [
                    ['The tiled roof of the house', true],
                    ['A wooden bridge over a lake', false],
                    ['A train at the station', false],
                    ['A flock of wild ducks', false],
                ],
            ],
            [
                'name' => 'How does Meera feel as the cool air rushes past her face?',
                'description' => 'Section A — Passage 1',
                'solution' => 'She smiles happily as the cool air rushes past her face.',
                'options' => [
                    ['Happy (she smiles)', true],
                    ['Scared and dizzy', false],
                    ['Angry and bored', false],
                    ['Sleepy and cold', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: She spots winding streams, green fields, and grazing _______ across the valley.',
                'description' => 'Section A — Passage 1',
                'solution' => 'She spots grazing cows across the valley.',
                'options' => [
                    ['cows', true],
                    ['lions', false],
                    ['zebras', false],
                    ['elephants', false],
                ],
            ],
            [
                'name' => 'True or False: Meera never sees the roof of the house when she swings.',
                'description' => 'Section A — Passage 1',
                'solution' => 'False — when she glides back down, she sees the tiled roof of the house.',
                'options' => [
                    ['True', false],
                    ['False (she sees the tiled roof when gliding back down)', true],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'Where was the bright ladybug sitting?',
                'description' => $passage2,
                'solution' => 'A bright ladybug sat right between the two flower pots.',
                'options' => [
                    ['Between the two flower pots', true],
                    ['On top of the watering can', false],
                    ['Under a stone bench', false],
                    ['Inside the house', false],
                ],
            ],
            [
                'name' => 'What was the yellow butterfly doing above the blossoms?',
                'description' => 'Section A — Passage 2',
                'solution' => 'The yellow butterfly fluttered above the blossoms.',
                'options' => [
                    ['Fluttering above the blossoms', true],
                    ['Sleeping on a leaf', false],
                    ['Digging in the soil', false],
                    ['Drinking from the watering can', false],
                ],
            ],
            [
                'name' => 'Where was the little ant walking?',
                'description' => 'Section A — Passage 2',
                'solution' => 'The little ant walked under a fallen leaf.',
                'options' => [
                    ['Under a fallen leaf', true],
                    ['On a wooden roof', false],
                    ['Inside a glass jar', false],
                    ['Across a river', false],
                ],
            ],
            [
                'name' => 'What stood beside one of the flower pots?',
                'description' => 'Section A — Passage 2',
                'solution' => 'A blue watering can stood beside one pot.',
                'options' => [
                    ['A blue watering can', true],
                    ['A red bicycle', false],
                    ['A wooden chair', false],
                    ['A cricket bat', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: Where was the honeybee resting?',
                'description' => 'Section A — Passage 2',
                'solution' => 'The honeybee rested on a petal.',
                'options' => [
                    ['On a petal', true],
                    ['Inside a closed box', false],
                    ['On top of a bicycle', false],
                ],
            ],
            [
                'name' => 'True or False: There were no flower pots or insects in the courtyard.',
                'description' => 'Section A — Passage 2',
                'solution' => 'False — there were two terracotta flower pots, a ladybug, butterfly, honeybee, and ant.',
                'options' => [
                    ['True', false],
                    ['False (there were two pots and several insects)', true],
                ],
            ],

            // Section B — Prepositions of Place (Q13-Q20)
            [
                'name' => 'Prepositions of Place: Fill in the blank: A bright ladybug sat _______ the two flower pots.',
                'description' => 'Section B — Prepositions of Place',
                'solution' => 'In the middle of two pots uses "between".',
                'options' => [
                    ['between', true],
                    ['above', false],
                    ['under', false],
                    ['into', false],
                ],
            ],
            [
                'name' => 'Prepositions of Place: Fill in the blank: A yellow butterfly fluttered _______ the blooming flowers.',
                'description' => 'Section B — Prepositions of Place',
                'solution' => 'Higher than the flowers uses "above".',
                'options' => [
                    ['under', false],
                    ['above', true],
                    ['between', false],
                    ['behind', false],
                ],
            ],
            [
                'name' => 'Prepositions of Place: Fill in the blank: A honeybee rested _______ the bright yellow flower.',
                'description' => 'Section B — Prepositions of Place',
                'solution' => 'Resting on top of a surface uses "on".',
                'options' => [
                    ['on', true],
                    ['under', false],
                    ['between', false],
                    ['behind', false],
                ],
            ],
            [
                'name' => 'Prepositions of Place: Fill in the blank: The blue watering can stood _______ the flower pot.',
                'description' => 'Section B — Prepositions of Place',
                'solution' => 'Next to the flower pot uses "beside".',
                'options' => [
                    ['beside', true],
                    ['above', false],
                    ['between', false],
                    ['under', false],
                ],
            ],
            [
                'name' => 'Prepositions of Place: Fill in the blank: A tiny ant walked _______ a fallen green leaf.',
                'description' => 'Section B — Prepositions of Place',
                'solution' => 'Beneath a fallen leaf uses "under".',
                'options' => [
                    ['above', false],
                    ['under', true],
                    ['between', false],
                    ['beside', false],
                ],
            ],
            [
                'name' => 'Prepositions of Place: Fill in the blank: A green caterpillar crawled _______ the garden soil.',
                'description' => 'Section B — Prepositions of Place',
                'solution' => 'Crawling on top of the garden soil uses "on".',
                'options' => [
                    ['on', true],
                    ['above', false],
                    ['between', false],
                    ['behind', false],
                ],
            ],
            [
                'name' => 'Prepositions of Place: Fill in the blank: A shady bush grew _______ the low compound wall.',
                'description' => 'Section B — Prepositions of Place',
                'solution' => 'At the back of the compound wall uses "behind".',
                'options' => [
                    ['behind', true],
                    ['above', false],
                    ['between', false],
                    ['on', false],
                ],
            ],
            [
                'name' => 'Prepositions of Place: Fill in the blank: The children stood _______ the garden gate waiting to enter.',
                'description' => 'Section B — Prepositions of Place',
                'solution' => 'Facing/outside the gate uses "in front of".',
                'options' => [
                    ['in front of', true],
                    ['above', false],
                    ['between', false],
                    ['under', false],
                ],
            ],

            // Section B — Words Used as Both Nouns and Verbs (Q21-Q28)
            [
                'name' => 'Noun or Verb: Identify "dance" in: The school dance begins at ten o\'clock.',
                'description' => 'Section B — Nouns and Verbs',
                'solution' => 'Here "dance" names an event, so it is a Noun.',
                'options' => [
                    ['Noun', true],
                    ['Verb', false],
                ],
            ],
            [
                'name' => 'Noun or Verb: Identify "dance" in: We dance happily during harvest celebrations.',
                'description' => 'Section B — Nouns and Verbs',
                'solution' => 'Here "dance" shows an action, so it is a Verb.',
                'options' => [
                    ['Noun', false],
                    ['Verb', true],
                ],
            ],
            [
                'name' => 'Noun or Verb: Identify "play" in: The children like to play kho-kho in the evening.',
                'description' => 'Section B — Nouns and Verbs',
                'solution' => 'Here "play" is an action word, so it is a Verb.',
                'options' => [
                    ['Noun', false],
                    ['Verb', true],
                ],
            ],
            [
                'name' => 'Noun or Verb: Identify "play" in: Class 4 will perform a short play tomorrow.',
                'description' => 'Section B — Nouns and Verbs',
                'solution' => 'Here "play" names a drama/stage performance, so it is a Noun.',
                'options' => [
                    ['Noun', true],
                    ['Verb', false],
                ],
            ],
            [
                'name' => 'Noun or Verb: Identify "fly" in: A tiny fly landed near the windowsill.',
                'description' => 'Section B — Nouns and Verbs',
                'solution' => 'Here "fly" names an insect, so it is a Noun.',
                'options' => [
                    ['Noun', true],
                    ['Verb', false],
                ],
            ],
            [
                'name' => 'Noun or Verb: Identify "fly" in: Children fly colourful kites on windy days.',
                'description' => 'Section B — Nouns and Verbs',
                'solution' => 'Here "fly" shows an action, so it is a Verb.',
                'options' => [
                    ['Noun', false],
                    ['Verb', true],
                ],
            ],
            [
                'name' => 'Noun or Verb: Identify "answer" in: Please answer the questions in neat handwriting.',
                'description' => 'Section B — Nouns and Verbs',
                'solution' => 'Here "answer" is an action word, so it is a Verb.',
                'options' => [
                    ['Noun', false],
                    ['Verb', true],
                ],
            ],
            [
                'name' => 'Noun or Verb: Identify "answer" in: Do you know the right answer to this puzzle?',
                'description' => 'Section B — Nouns and Verbs',
                'solution' => 'Here "answer" names a reply/solution, so it is a Noun.',
                'options' => [
                    ['Noun', true],
                    ['Verb', false],
                ],
            ],

            // Section B — Vocabulary, Rhyming Words & Pronunciation (Q29-Q37)
            [
                'name' => 'Vocabulary: What does "pleasantest" mean?',
                'description' => 'Section B — Vocabulary & Rhyming',
                'solution' => '"Pleasantest" means most enjoyable or delightful.',
                'options' => [
                    ['most enjoyable or delightful', true],
                    ['most difficult and heavy', false],
                ],
            ],
            [
                'name' => 'Vocabulary: What is "cattle"?',
                'description' => 'Section B — Vocabulary & Rhyming',
                'solution' => '"Cattle" means cows, bulls, and similar farm animals.',
                'options' => [
                    ['cows, bulls, and similar farm animals', true],
                    ['wooden fences', false],
                ],
            ],
            [
                'name' => 'Vocabulary: What does "countryside" mean?',
                'description' => 'Section B — Vocabulary & Rhyming',
                'solution' => '"Countryside" means open rural land with fields, trees, and villages.',
                'options' => [
                    ['open rural land with fields, trees, and villages', true],
                    ['a busy airport', false],
                ],
            ],
            [
                'name' => 'Rhyming Words: Choose a word that rhymes with "swing".',
                'description' => 'Section B — Vocabulary & Rhyming',
                'solution' => '"Thing" (and "ring", "sing") rhymes with "swing".',
                'options' => [
                    ['thing', true],
                    ['wall', false],
                    ['roof', false],
                    ['tree', false],
                ],
            ],
            [
                'name' => 'Rhyming Words: Choose a word that rhymes with "wide".',
                'description' => 'Section B — Vocabulary & Rhyming',
                'solution' => '"Side" (and "ride") rhymes with "wide".',
                'options' => [
                    ['side', true],
                    ['high', false],
                    ['down', false],
                    ['blue', false],
                ],
            ],
            [
                'name' => 'Rhyming Words: Choose a word that rhymes with "green".',
                'description' => 'Section B — Vocabulary & Rhyming',
                'solution' => '"Seen" (and "queen") rhymes with "green".',
                'options' => [
                    ['seen', true],
                    ['grass', false],
                    ['brown', false],
                    ['sky', false],
                ],
            ],
            [
                'name' => 'Rhyming Words: Choose a word that rhymes with "brown".',
                'description' => 'Section B — Vocabulary & Rhyming',
                'solution' => '"Down" (and "town") rhymes with "brown".',
                'options' => [
                    ['down', true],
                    ['red', false],
                    ['blue', false],
                    ['air', false],
                ],
            ],
            [
                'name' => 'Pronunciation: Which word starts with a /w/ sound made with rounded lips? (white / vine)',
                'description' => 'Section B — Pronunciation',
                'solution' => '"White" begins with the /w/ sound made with rounded lips.',
                'options' => [
                    ['white', true],
                    ['vine', false],
                ],
            ],
            [
                'name' => 'Pronunciation: Which word starts with a /w/ sound? (wise / vet)',
                'description' => 'Section B — Pronunciation',
                'solution' => '"Wise" begins with the /w/ sound.',
                'options' => [
                    ['wise', true],
                    ['vet', false],
                ],
            ],

            // Section B — Sentence Stringing (Q38-Q42)
            [
                'name' => 'Sentence Stringing: Which sentence expands one step from "Rohan waited."?',
                'description' => 'Section B — Sentence Stringing',
                'solution' => '"Rohan waited at the gate." adds where he waited.',
                'options' => [
                    ['Rohan waited at the gate.', true],
                    ['Rohan.', false],
                    ['Waited.', false],
                    ['The gate.', false],
                ],
            ],
            [
                'name' => 'Sentence Stringing: Which sentence expands "Rohan waited at the gate." by adding when or why?',
                'description' => 'Section B — Sentence Stringing',
                'solution' => '"Rohan waited at the gate every morning for the school bus." adds when and why.',
                'options' => [
                    ['Rohan waited at the gate every morning for the school bus.', true],
                    ['Rohan waited.', false],
                    ['At the gate.', false],
                    ['Waited Rohan.', false],
                ],
            ],
            [
                'name' => 'Sentence Stringing: Which sentence expands one step from "Meera sang."?',
                'description' => 'Section B — Sentence Stringing',
                'solution' => '"Meera sang a sweet song." adds what she sang.',
                'options' => [
                    ['Meera sang a sweet song.', true],
                    ['Meera.', false],
                    ['Sang.', false],
                    ['Song.', false],
                ],
            ],
            [
                'name' => 'Identify the Subject in: "Fatima writes a letter."',
                'description' => 'Section B — Subject & Object',
                'solution' => '"Fatima" is the doer of the action (Subject).',
                'options' => [
                    ['Fatima', true],
                    ['writes', false],
                    ['a letter', false],
                    ['a', false],
                ],
            ],
            [
                'name' => 'Identify the Object in: "Fatima writes a letter."',
                'description' => 'Section B — Subject & Object',
                'solution' => '"a letter" receives the action (Object).',
                'options' => [
                    ['Fatima', false],
                    ['writes', false],
                    ['a letter', true],
                    ['Fatima writes', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Free-Time Hobbies (Q43): Choose the best 4–5 sentences about two or three activities you enjoy in your free time.',
                'description' => 'Section C — Creative & Functional Writing',
                'solution' => 'The paragraph clearly describes free-time hobbies and why they are enjoyable.',
                'options' => [
                    ['In my free time, I love reading adventure storybooks and drawing colourful pictures. Sometimes I also ride the swing in our garden or help water the plants. These hobbies keep my mind fresh and make me feel cheerful.', true],
                    ['My pencil box is blue and yellow. I keep two pencils and an eraser inside it.', false],
                    ['A train runs on iron tracks. A bus has four wheels. Boats sail on water.', false],
                    ['Monday, Tuesday, Wednesday, Thursday. Apple, banana, orange, mango.', false],
                ],
            ],
            [
                'name' => 'Stringing Sentences Together (Q44): Choose the sequence of three sentences where each sentence adds more detail than the one before.',
                'description' => 'Section C — Creative & Functional Writing',
                'solution' => 'Each sentence cleanly adds more detail (action -> object -> place/time).',
                'options' => [
                    ['1. Birds fly. 2. Little birds fly high. 3. Little birds fly high across the blue morning sky.', true],
                    ['1. Apples are red. 2. Trains are fast. 3. Shoes are brown.', false],
                    ['1. I went to school. 2. I ate lunch. 3. I slept at night.', false],
                    ['1. Sun. 2. Moon. 3. Star.', false],
                ],
            ],
            [
                'name' => 'Swings of Imagination — Where It Goes (Q45): Choose the best two sentences telling where a magical swing takes you.',
                'description' => 'Section C — Creative & Functional Writing',
                'solution' => 'The two sentences clearly describe an imaginative place the magical swing reaches.',
                'options' => [
                    ['When I push my magical swing high into the clouds, it carries me straight into outer space. Soon, I am gliding past glowing planets and twinkling silver stars!', true],
                    ['My school uniform is neat and clean. I polish my shoes every morning.', false],
                    ['Yesterday we bought potatoes and carrots from the market.', false],
                    ['A hen lays eggs and a cow gives us milk.', false],
                ],
            ],
            [
                'name' => 'Swings of Imagination — The Adventure (Q46): Choose the best three sentences describing what you see and do on your magical swing adventure.',
                'description' => 'Section C — Creative & Functional Writing',
                'solution' => 'The three sentences vividly describe sights and actions during the magical swing adventure.',
                'options' => [
                    ['I wave at friendly astronauts floating beside a bright space station. From up there, Earth looks like a beautiful blue-and-green marble. Before dinner, my swing swoops gently back down into our garden!', true],
                    ['I keep my ruler, eraser, and pencil neatly inside my pouch.', false],
                    ['A bus stops near the gate and drops children off at school.', false],
                    ['Monday, Tuesday, Wednesday, Thursday, Friday.', false],
                ],
            ],
            [
                'name' => 'A Swing I Have Seen (Q47): Choose the best 3–4 sentences describing a swing—where it was, what it was made of, and how it felt.',
                'description' => 'Section C — Creative & Functional Writing',
                'solution' => 'The paragraph clearly states the swing’s location, material, and feeling of riding it.',
                'options' => [
                    ['There is a sturdy wooden swing tied with thick ropes to a big mango tree in our park. Its seat is smooth and painted bright yellow. Riding it high into the cool breeze feels joyful and free.', true],
                    ['Yesterday we ate hot rice and dal for lunch with grandfather.', false],
                    ['A lion roars in the forest and zebras graze in the zoo.', false],
                    ['Please write your answers neatly in your English notebook.', false],
                ],
            ],
            [
                'name' => 'Festivals & Swinging Traditions (Q48): Choose the best 3–4 sentences about a festival or season when people enjoy swinging outdoors.',
                'description' => 'Section C — Creative & Functional Writing',
                'solution' => 'The paragraph clearly describes traditional monsoon/Teej/Onam outdoor swinging celebrations.',
                'options' => [
                    ['During the monsoon festival of Teej and Onam, families tie flower-decorated swings to tall trees. Children and elders wear bright clothes, sing traditional songs, and take turns swinging high. The cool breeze makes everyone smile.', true],
                    ['My pencil box is red and keeps two sharp pencils.', false],
                    ['A bus has four wheels and trains run on iron tracks.', false],
                    ['I wake up at six o clock and pack my school bag.', false],
                ],
            ],
            [
                'name' => 'Using a Word as Noun and Verb (Q49): Which option uses the word "waves" once as a noun and once as a verb?',
                'description' => 'Section C — Creative & Functional Writing',
                'solution' => 'In "Tall waves...", "waves" is a noun (ocean waves); in "She waves...", "waves" is a verb (action).',
                'options' => [
                    ['Noun: Tall waves splashed on the sandy shore. Verb: Meera waves cheerfully to her friend.', true],
                    ['Noun: I like mangoes. Verb: I like apples.', false],
                    ['Noun: The sky is blue. Verb: The grass is green.', false],
                    ['Noun: Open the door. Verb: Close the window.', false],
                ],
            ],
            [
                'name' => 'View from High Above (Q50): Choose the best 3–4 sentences describing what you would like to see when high up in the air.',
                'description' => 'Section C — Creative & Functional Writing',
                'solution' => 'The paragraph vividly describes a bird’s-eye view of fields, rivers, rooftops, and trees.',
                'options' => [
                    ['From high up in the air, I would love to see winding silver rivers shining in the sun. Green fields would look like a neat patchwork quilt below. Tiny houses, colourful rooftops, and little birds flying nearby would make the view magical.', true],
                    ['My pencil box is blue and yellow. I keep two pencils and an eraser inside it.', false],
                    ['Yesterday we visited our uncle farm and saw golden grain stacked near the barn.', false],
                    ['Monday, Tuesday, Wednesday, Thursday. Apple, banana, orange, mango.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData) {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'The Swing, Assessment',
                    'syllabus_id' => $syllabus->id,
                    'standard_id' => $standard->id,
                    'subject_id' => $subject->id,
                    'chapter_id' => $chapter->id,
                ],
                [
                    'created_by' => $admin->id,
                    'type' => 1, // Timed: 1 Hour 30 Minutes (90 mins)
                    'duration' => 90,
                    'status' => 1,
                    'total_mark' => 50,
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
        });
    }
}
