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

class Class4Chapter10TheSwingAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("The Swing, Assessment-1") under CBSE/NCERT -> Class 4 -> English -> Chapter 10: The Swing.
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
            .'On a breezy Sunday morning, Kabir sat on a rope swing hanging beneath a large banyan tree in the park. '
            .'Every time he soared upward, he felt as if he could touch the clear blue sky and look out over neighbouring rooftops and shady lanes. '
            .'When the swing slowed down, his friends took turns pushing him gently while laughing together.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'In the school garden, two clay pots held bright marigolds and green leaves. '
            .'A small green caterpillar moved slowly along the ground near the pots, while a red-and-black beetle stayed close to the base of the first pot. '
            .'A tin watering can rested beside the second pot, ready for evening watering.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => "Where was Kabir's rope swing hanging?",
                'description' => $passage1,
                'solution' => "Kabir's rope swing was hanging beneath a large banyan tree in the park.",
                'options' => [
                    ['Beneath a large banyan tree in the park', true],
                    ['Inside a dark classroom', false],
                    ['Above a busy railway bridge', false],
                    ['Behind a closed brick shop', false],
                ],
            ],
            [
                'name' => 'What did Kabir feel he could almost touch when he soared upward?',
                'description' => $passage1,
                'solution' => 'He felt as if he could touch the clear blue sky.',
                'options' => [
                    ['The clear blue sky', true],
                    ['The bottom of a deep well', false],
                    ['A wooden kitchen table', false],
                    ['The floor of the school hall', false],
                ],
            ],
            [
                'name' => 'What could Kabir look out over from high up?',
                'description' => $passage1,
                'solution' => 'He could look out over neighbouring rooftops and shady lanes.',
                'options' => [
                    ['Neighbouring rooftops and shady lanes', true],
                    ['Snowy mountain caves and glaciers', false],
                    ['Underground train tunnels', false],
                    ['Empty desert sand dunes', false],
                ],
            ],
            [
                'name' => "How did Kabir's friends help when the swing slowed down?",
                'description' => $passage1,
                'solution' => 'His friends took turns pushing him gently while laughing together.',
                'options' => [
                    ['They took turns pushing him gently', true],
                    ['They untied the rope and went home', false],
                    ['They hid behind the banyan tree in silence', false],
                    ['They asked him to stop swinging immediately', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: His friends took turns pushing him _______ while laughing together.',
                'description' => $passage1,
                'solution' => 'The passage states: "his friends took turns pushing him gently while laughing together."',
                'options' => [
                    ['gently', true],
                    ['angrily', false],
                    ['sleepily', false],
                    ['noisily', false],
                ],
            ],
            [
                'name' => 'True or False: Kabir swung all alone and nobody pushed him or took turns.',
                'description' => $passage1,
                'solution' => 'False. His friends were with him and took turns pushing him gently.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'What were the two clay pots holding in the school garden?',
                'description' => $passage2,
                'solution' => 'The two clay pots held bright marigolds and green leaves.',
                'options' => [
                    ['Bright marigolds and green leaves', true],
                    ['Dry stones and broken pencils', false],
                    ['White snowballs and ice cubes', false],
                    ['Toy boats and paper planes', false],
                ],
            ],
            [
                'name' => 'How did the small green caterpillar move along the ground?',
                'description' => $passage2,
                'solution' => 'The small green caterpillar moved slowly along the ground near the pots.',
                'options' => [
                    ['Slowly', true],
                    ['Swiftly like a race car', false],
                    ['By flying high in the clouds', false],
                    ['By hopping over the roof', false],
                ],
            ],
            [
                'name' => 'Where did the red-and-black beetle stay?',
                'description' => $passage2,
                'solution' => 'The red-and-black beetle stayed close to the base of the first pot.',
                'options' => [
                    ['Close to the base of the first pot', true],
                    ['Inside the watering can spout', false],
                    ['High on top of the school roof', false],
                    ['Far away from the garden', false],
                ],
            ],
            [
                'name' => 'What stood beside the second pot?',
                'description' => $passage2,
                'solution' => 'A tin watering can rested beside the second pot.',
                'options' => [
                    ['A tin watering can', true],
                    ['A wooden cricket bat', false],
                    ['A large iron bicycle', false],
                    ['A stack of library books', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: When was the watering can ready to be used?',
                'description' => $passage2,
                'solution' => 'The tin watering can rested beside the second pot, ready for evening watering.',
                'options' => [
                    ['For evening watering', true],
                    ['For building a snowman', false],
                    ['For flying in the clouds', false],
                    ['For painting the classroom wall', false],
                ],
            ],
            [
                'name' => 'True or False: There were no plants or garden insects near the pots.',
                'description' => $passage2,
                'solution' => 'False. The pots held marigolds and green leaves, and a caterpillar and a beetle were nearby.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Prepositions of Place (Q13-Q20)
            [
                'name' => 'Fill in the blank: The beetle rested _______ the two flower pots.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions of Place (on, beside, between, above, in front of, behind, under)',
                'solution' => '"between" shows position in the space separating two objects (the two flower pots).',
                'options' => [
                    ['between', true],
                    ['above', false],
                    ['under', false],
                    ['behind', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Birds flew high _______ the green treetops.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions of Place',
                'solution' => '"above" shows a higher position over the treetops.',
                'options' => [
                    ['above', true],
                    ['under', false],
                    ['between', false],
                    ['beside', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: A little bee sat _______ the yellow flower.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions of Place',
                'solution' => '"on" shows resting directly upon the surface of the flower.',
                'options' => [
                    ['on', true],
                    ['under', false],
                    ['between', false],
                    ['behind', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: The watering can was kept _______ the small pot.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions of Place',
                'solution' => '"beside" means next to the small pot.',
                'options' => [
                    ['beside', true],
                    ['above', false],
                    ['between', false],
                    ['on', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: The puppy slept _______ the shady bench.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions of Place',
                'solution' => '"under" shows the puppy is beneath the shady bench.',
                'options' => [
                    ['under', true],
                    ['above', false],
                    ['on', false],
                    ['between', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: A stone lay _______ the path and the grass.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions of Place',
                'solution' => '"between" is used when something is in the middle of two things (the path and the grass).',
                'options' => [
                    ['between', true],
                    ['above', false],
                    ['under', false],
                    ['on', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: The cat sat _______ the door in the warm sun.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions of Place',
                'solution' => '"in front of" fits naturally for sitting just outside/before the door.',
                'options' => [
                    ['in front of', true],
                    ['between', false],
                    ['above', false],
                    ['under', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: A tall tree stood _______ the garden shed.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions of Place',
                'solution' => '"behind" shows the tall tree is at the back of the garden shed.',
                'options' => [
                    ['behind', true],
                    ['on', false],
                    ['between', false],
                    ['under', false],
                ],
            ],

            // Section B — Words Used as Both Nouns and Verbs (Q21-Q28)
            [
                'name' => 'Identify whether "waves" is a Noun or a Verb: Gentle waves touched the sandy shore.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Words Used as Both Nouns and Verbs',
                'solution' => '"waves" names the moving ridges of water (a thing), so it is a Noun.',
                'options' => [
                    ['Noun', true],
                    ['Verb', false],
                    ['Preposition', false],
                    ['Pronoun', false],
                ],
            ],
            [
                'name' => 'Identify whether "waves" is a Noun or a Verb: Arjun waves cheerfully to his grandfather at the gate.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Words Used as Both Nouns and Verbs',
                'solution' => '"waves" shows the action Arjun is doing, so it is a Verb.',
                'options' => [
                    ['Verb', true],
                    ['Noun', false],
                    ['Adjective', false],
                    ['Conjunction', false],
                ],
            ],
            [
                'name' => 'Identify whether "fly" is a Noun or a Verb: Swallows fly swiftly across the evening sky.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Words Used as Both Nouns and Verbs',
                'solution' => '"fly" shows the action of the swallows, so it is a Verb.',
                'options' => [
                    ['Verb', true],
                    ['Noun', false],
                    ['Adverb', false],
                    ['Preposition', false],
                ],
            ],
            [
                'name' => 'Identify whether "fly" is a Noun or a Verb: There is a tiny fly on the windowpane.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Words Used as Both Nouns and Verbs',
                'solution' => '"fly" names an insect, so it is a Noun.',
                'options' => [
                    ['Noun', true],
                    ['Verb', false],
                    ['Preposition', false],
                    ['Adverb', false],
                ],
            ],
            [
                'name' => "Identify whether \"answer\" is a Noun or a Verb: She gave a clear answer to the teacher's question.",
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Words Used as Both Nouns and Verbs',
                'solution' => '"answer" is a thing that she gave (preceded by "a clear"), so it is a Noun.',
                'options' => [
                    ['Noun', true],
                    ['Verb', false],
                    ['Pronoun', false],
                    ['Conjunction', false],
                ],
            ],
            [
                'name' => 'Identify whether "answer" is a Noun or a Verb: Please answer the telephone politely.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Words Used as Both Nouns and Verbs',
                'solution' => '"answer" tells the action to do, so it is a Verb.',
                'options' => [
                    ['Verb', true],
                    ['Noun', false],
                    ['Adjective', false],
                    ['Preposition', false],
                ],
            ],
            [
                'name' => 'Identify whether "play" is a Noun or a Verb: We watched a funny play in the school hall.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Words Used as Both Nouns and Verbs',
                'solution' => '"play" names a stage performance that we watched, so it is a Noun.',
                'options' => [
                    ['Noun', true],
                    ['Verb', false],
                    ['Adverb', false],
                    ['Preposition', false],
                ],
            ],
            [
                'name' => 'Identify whether "play" is a Noun or a Verb: Let us play chess after finishing our homework.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Words Used as Both Nouns and Verbs',
                'solution' => '"play" expresses the action of playing a game, so it is a Verb.',
                'options' => [
                    ['Verb', true],
                    ['Noun', false],
                    ['Pronoun', false],
                    ['Adjective', false],
                ],
            ],

            // Section B — Vocabulary, Rhyming Words & Pronunciation (Q29-Q37)
            [
                'name' => 'Choose the meaning of "pleasantest": most cheerful and enjoyable or most noisy and stormy.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary, Rhyming Words & Pronunciation',
                'solution' => '"pleasantest" means most cheerful, pleasing, and enjoyable.',
                'options' => [
                    ['Most cheerful and enjoyable', true],
                    ['Most noisy and stormy', false],
                    ['Most bitter and sour', false],
                    ['Most dark and frightening', false],
                ],
            ],
            [
                'name' => 'Choose the meaning of "cattle": grazing farm animals like cows and oxen or tall glass windows.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary, Rhyming Words & Pronunciation',
                'solution' => '"cattle" refers to grazing farm animals such as cows and oxen.',
                'options' => [
                    ['Grazing farm animals like cows and oxen', true],
                    ['Tall glass windows', false],
                    ['Wooden boats on a river', false],
                    ['Colourful kites in the sky', false],
                ],
            ],
            [
                'name' => 'Choose the meaning of "countryside": fields, trees, and villages outside a big city or an underground train.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary, Rhyming Words & Pronunciation',
                'solution' => '"countryside" means open land with fields, trees, and villages outside a big city.',
                'options' => [
                    ['Fields, trees, and villages outside a big city', true],
                    ['An underground train', false],
                    ['A crowded shopping mall', false],
                    ['A concrete airport runway', false],
                ],
            ],
            [
                'name' => 'Choose a word that rhymes with "swing" (for example: sing, king).',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Rhyming Words',
                'solution' => '"ring" ends with the same "-ing" sound and rhymes with "swing".',
                'options' => [
                    ['ring', true],
                    ['swam', false],
                    ['song', false],
                    ['tree', false],
                ],
            ],
            [
                'name' => 'Choose a word that rhymes with "blue" (for example: flew, new).',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Rhyming Words',
                'solution' => '"true" ends with the same "/uː/" sound and rhymes with "blue".',
                'options' => [
                    ['true', true],
                    ['blow', false],
                    ['ball', false],
                    ['black', false],
                ],
            ],
            [
                'name' => 'Choose a word that rhymes with "all" (for example: wall, tall).',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Rhyming Words',
                'solution' => '"call" shares the "-all" ending sound and rhymes with "all".',
                'options' => [
                    ['call', true],
                    ['ant', false],
                    ['owl', false],
                    ['ill', false],
                ],
            ],
            [
                'name' => 'Choose a word that rhymes with "tree" (for example: free, see).',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Rhyming Words',
                'solution' => '"bee" ends with the same "-ee" sound and rhymes with "tree".',
                'options' => [
                    ['bee', true],
                    ['try', false],
                    ['top', false],
                    ['train', false],
                ],
            ],
            [
                'name' => 'Which word starts with a /w/ sound made with rounded lips: wait / vet?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Pronunciation',
                'solution' => '"wait" starts with the /w/ sound made with rounded lips ("vet" starts with /v/).',
                'options' => [
                    ['wait', true],
                    ['vet', false],
                ],
            ],
            [
                'name' => 'Which word starts with a /w/ sound: wet / valley?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Pronunciation',
                'solution' => '"wet" starts with the /w/ sound ("valley" starts with /v/).',
                'options' => [
                    ['wet', true],
                    ['valley', false],
                ],
            ],

            // Section B — Sentence Stringing (Q38-Q42)
            [
                'name' => 'Which sentence expands one step from "Tara walked." (e.g., showing where)?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sentence Stringing (Expanding a Sentence Step by Step)',
                'solution' => '"Tara walked to the park." adds one clear detail (where she walked).',
                'options' => [
                    ['Tara walked to the park.', true],
                    ['Walked.', false],
                    ['Tara.', false],
                    ['The park.', false],
                ],
            ],
            [
                'name' => 'Which sentence expands another step by adding when or with whom to "Tara walked to the park."?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sentence Stringing (Expanding a Sentence Step by Step)',
                'solution' => '"Tara walked to the park with her sister in the evening." adds both with whom and when.',
                'options' => [
                    ['Tara walked to the park with her sister in the evening.', true],
                    ['Tara walked.', false],
                    ['Park evening.', false],
                    ['Walked sister.', false],
                ],
            ],
            [
                'name' => 'Which sentence expands one step from "Birds sang." (e.g., showing when)?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sentence Stringing (Expanding a Sentence Step by Step)',
                'solution' => '"Birds sang in the morning." expands "Birds sang." by adding when.',
                'options' => [
                    ['Birds sang in the morning.', true],
                    ['Birds.', false],
                    ['Sang.', false],
                    ['Morning.', false],
                ],
            ],
            [
                'name' => 'Identify the Subject in "Neha reads a storybook."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sentence Structure',
                'solution' => '"Neha" is the person doing the action, so Neha is the Subject.',
                'options' => [
                    ['Neha', true],
                    ['reads', false],
                    ['a storybook', false],
                    ['a', false],
                ],
            ],
            [
                'name' => 'Identify the Object in "Neha reads a storybook."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sentence Structure',
                'solution' => '"a storybook" receives the action of reading, so it is the Object.',
                'options' => [
                    ['a storybook', true],
                    ['Neha', false],
                    ['reads', false],
                    ['Neha reads', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Enjoyable Free-Time Activities: Which short paragraph best describes what you like to do in your free time after school or on weekends?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Questions 43–50)',
                'solution' => 'A strong Grade 4 paragraph stays on topic, uses clear sentences, and shares real free-time activities.',
                'options' => [
                    ['After school, I finish my homework and go to the park. I love riding my bicycle with my friends. On weekends, I enjoy painting pictures and reading comic books. Free time helps me relax and stay happy.', true],
                    ['Free time is Tuesday and chair. Pencils sleep under the roof.', false],
                    ['Do not play or read books on weekends because clocks are blue.', false],
                    ['Homework park bicycle weekend.', false],
                ],
            ],
            [
                'name' => 'Building Longer Sentences: Which set shows three sentences in order, making each sentence slightly longer and more detailed than the previous one?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Building Longer Sentences',
                'solution' => 'Each sentence grows step by step by adding clear details (what, where, and when).',
                'options' => [
                    ['1. Riya plays. 2. Riya plays on the swing. 3. Riya plays on the wooden swing in the park every evening.', true],
                    ['1. Riya plays on the wooden swing in the park every evening. 2. Riya plays. 3. Plays.', false],
                    ['1. Swing park. 2. Park tree. 3. Tree.', false],
                    ['1. Riya runs. 2. Birds fly. 3. Cats sleep.', false],
                ],
            ],
            [
                'name' => 'Imaginary Swing — Setting Out: Which two-sentence response best describes a special swing and the magical place it carries you to?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Imaginary Swing',
                'solution' => 'It clearly describes a special swing and the magical destination it reaches in two well-formed sentences.',
                'options' => [
                    ['My silver starlight swing hangs from a glowing rainbow cloud. With one gentle push, it carries me to a candy garden where chocolate rivers flow beside singing flowers.', true],
                    ['I have a chair in the kitchen. The chair does not move.', false],
                    ['Magic swing fast sky cloud candy.', false],
                    ['Yesterday I forgot my ruler at school.', false],
                ],
            ],
            [
                'name' => 'Imaginary Swing — What Happens Next: Which three-sentence response best tells what you discover and how you feel during the trip?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Imaginary Swing',
                'solution' => 'It uses three clear sentences to describe exciting discoveries and joyful feelings.',
                'options' => [
                    ['In the sky garden, I discover friendly talking butterflies and trees with glowing golden fruit. A tiny bluebird guides me over twinkling waterfalls. I feel amazed and joyful as the cool breeze carries me safely home.', true],
                    ['I stayed inside my room and closed the curtains. Nothing happened all day.', false],
                    ['Butterflies fruit waterfalls home.', false],
                    ['The swing broke before I could sit on it.', false],
                ],
            ],
            [
                'name' => 'Remembering a Swing: Which short paragraph best describes a swing you have seen or played on, mentioning its material and location?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Remembering a Swing',
                'solution' => 'It clearly mentions both the material (strong ropes and a smooth wooden seat) and location (under a mango tree in Grandma\'s courtyard).',
                'options' => [
                    ["Last summer, I played on a swing made of thick ropes and a smooth wooden seat. It hung from a strong branch of a mango tree in my grandmother's courtyard. Every afternoon, my cousins and I took turns swinging high in the shade.", true],
                    ['I saw a bus on the highway last Monday.', false],
                    ['Swings are never made of wood or rope.', false],
                    ['Tree rope seat summer.', false],
                ],
            ],
            [
                'name' => 'Seasons, Months & Swings: Which short paragraph best writes about a month or festival when swinging or outdoor fun is special in your area?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Seasons, Months & Swings',
                'solution' => 'It names the season/month and festival (monsoon/August, Teej/Onam) and explains why swinging outdoors is special then.',
                'options' => [
                    ['In August, during the monsoon festival of Teej, swings are tied to tall green trees. The cool breeze makes outdoor swinging extra joyful. Children and families gather outside to sing songs and enjoy the pleasant weather.', true],
                    ['January is a number in a maths book.', false],
                    ['Nobody goes outside during any festival in India.', false],
                    ['August monsoon swing song.', false],
                ],
            ],
            [
                'name' => 'Using a Word as Noun and Verb: Which pair of sentences uses the word "swing" once as a verb and once as a noun?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Dual-Use Words',
                'solution' => 'In "Children swing high...", "swing" is an action (Verb); in "The wooden swing...", "swing" is a thing (Noun).',
                'options' => [
                    ['Verb: Children swing high above the grass. Noun: The wooden swing hangs from a sturdy branch.', true],
                    ['Verb: The swing is red. Noun: The swing is tall.', false],
                    ['Verb: I saw a swing. Noun: Look at that swing.', false],
                    ['Verb: Swing rope. Noun: Tree branch.', false],
                ],
            ],
            [
                'name' => 'Looking Down from Above: Which short paragraph best describes sights from nature or a town that you enjoy seeing from a high place?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Looking Down from Above',
                'solution' => 'It vividly describes natural and town sights seen from above in 3–4 clear, complete sentences.',
                'options' => [
                    ['From a high hill or swing, the town below looks like a neat toy village. I love spotting winding rivers, green fields, and tiny red rooftops among the trees. White clouds drifting above distant hills make the view unforgettable.', true],
                    ['Looking down at the floor shows only my shoes.', false],
                    ['High place town river cloud.', false],
                    ['There is nothing to see from a hilltop.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'The Swing, Assessment-1',
                    'standard_id' => $standard->id,
                    'subject_id' => $subject->id,
                    'chapter_id' => $chapter->id,
                ],
                [
                    'syllabus_id' => $syllabus->id,
                    'type' => 1,
                    'duration' => 90,
                    'status' => 1,
                    'created_by' => $admin->id,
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
