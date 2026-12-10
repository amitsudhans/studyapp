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

class Class6Chapter2UnlikelyBestFriendsAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("The Unlikely Best Friends, Assessment-1") under CBSE/NCERT -> Class 6 -> English -> Chapter 2: The Unlikely Best Friends.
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
            ['name' => 'Class 6', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(
            ['name' => 'English', 'syllabus_id' => $syllabus->id]
        );
        $chapter = Chapter::firstOrCreate(
            [
                'name' => 'Chapter 2: The Unlikely Best Friends',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'At a wildlife shelter, a gentle calf and a stray pup shared a quiet corner near the feeding shed. '
            .'Every morning the pup waited beside the fence until the calf walked over, and the two spent hours resting in the shade. '
            .'Even when the pup grew bigger and moved to a wider yard, it trotted back each evening to greet its gentle companion.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'Nikhil wanted to prove he had plenty of loyal friends in his class, so he asked his grandfather for advice. '
            .'His grandfather handed him a puzzle box and told him to watch who stayed patient when things went wrong during a group project. '
            .'When the model broke ten minutes before the show, most group members blamed one another, while Tara and Kabir stayed calm and helped Nikhil fix the base.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Where did the calf and the pup share a quiet corner?',
                'description' => $passage1,
                'solution' => 'They shared a quiet corner near the feeding shed at a wildlife shelter.',
                'options' => [
                    ['Near the feeding shed at a wildlife shelter', true],
                    ['Inside a noisy city classroom', false],
                    ['On top of a brick chimney', false],
                    ['Under a railway bridge', false],
                ],
            ],
            [
                'name' => 'What did the pup do every morning?',
                'description' => $passage1,
                'solution' => 'Every morning the pup waited beside the fence until the calf walked over.',
                'options' => [
                    ['Waited beside the fence until the calf walked over', true],
                    ['Chased butterflies across the highway', false],
                    ['Slept inside a wooden cupboard all day', false],
                    ['Barking loudly at passing trains', false],
                ],
            ],
            [
                'name' => 'How did the two spend their time together?',
                'description' => $passage1,
                'solution' => 'The two spent hours resting in the shade together.',
                'options' => [
                    ['Resting in the shade together', true],
                    ['Swimming across a deep ocean', false],
                    ['Climbing up tall mango trees', false],
                    ['Hiding from the feeding shed', false],
                ],
            ],
            [
                'name' => 'What did the pup do each evening after moving to a wider yard?',
                'description' => $passage1,
                'solution' => 'It trotted back each evening to greet its gentle companion.',
                'options' => [
                    ['It trotted back each evening to greet its gentle companion', true],
                    ['It forgot the calf completely', false],
                    ['It jumped over the outer wall and ran away', false],
                    ['It stayed inside the yard without visiting', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: The two spent hours resting in the _______.',
                'description' => $passage1,
                'solution' => 'The passage states: "the two spent hours resting in the shade."',
                'options' => [
                    ['shade', true],
                    ['water', false],
                    ['attic', false],
                    ['snow', false],
                ],
            ],
            [
                'name' => 'True or False: The pup stopped visiting once it moved to a wider yard.',
                'description' => $passage1,
                'solution' => 'False. Even when it moved to a wider yard, it trotted back each evening to greet its companion.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'What did Nikhil want to prove to himself?',
                'description' => $passage2,
                'solution' => 'Nikhil wanted to prove he had plenty of loyal friends in his class.',
                'options' => [
                    ['That he had plenty of loyal friends in his class', true],
                    ['That he could run faster than a cheetah', false],
                    ['That he knew how to bake sweet laddus', false],
                    ['That he never needed any help from anyone', false],
                ],
            ],
            [
                'name' => "What did Nikhil's grandfather ask him to watch during the group project?",
                'description' => $passage2,
                'solution' => 'His grandfather told him to watch who stayed patient when things went wrong.',
                'options' => [
                    ['Who stayed patient when things went wrong', true],
                    ['Who wore the brightest red shirt', false],
                    ['Who finished eating lunch first', false],
                    ['Who brought the biggest schoolbag', false],
                ],
            ],
            [
                'name' => 'What went wrong ten minutes before the show?',
                'description' => $passage2,
                'solution' => 'The model broke ten minutes before the show.',
                'options' => [
                    ['The model broke', true],
                    ['The school bell rang twice', false],
                    ['Rain flooded the science hall', false],
                    ['Everyone forgot their notebooks', false],
                ],
            ],
            [
                'name' => 'How did Tara and Kabir act when the model broke?',
                'description' => $passage2,
                'solution' => 'Tara and Kabir stayed calm and helped Nikhil fix the base.',
                'options' => [
                    ['They stayed calm and helped Nikhil fix the base', true],
                    ['They blamed Nikhil and walked out', false],
                    ['They laughed loudly at the broken pieces', false],
                    ['They hid behind the classroom door', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What lesson does Nikhil learn from the group project?',
                'description' => $passage2,
                'solution' => 'Nikhil learns that real friends stay supportive when plans hit trouble.',
                'options' => [
                    ['Real friends stay supportive when plans hit trouble', true],
                    ['Friends only matter when winning a prize', false],
                    ['Blaming others fixes a broken model faster', false],
                    ['Group projects never need teamwork', false],
                ],
            ],
            [
                'name' => 'True or False: Everyone in the group helped fix the broken model.',
                'description' => $passage2,
                'solution' => 'False. Most group members blamed one another; only Tara and Kabir stayed calm and helped fix the base.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Opposites, Prefixes & Friendship Vocabulary (Q13-Q20)
            [
                'name' => "Write the opposite of \"sad\" (from the unit's word pairs):",
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Opposites, Prefixes & Friendship Vocabulary',
                'solution' => 'The opposite of "sad" is "happy".',
                'options' => [
                    ['happy', true],
                    ['angry', false],
                    ['gloomy', false],
                    ['tearful', false],
                ],
            ],
            [
                'name' => 'Write the opposite of "hate":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Opposites',
                'solution' => 'The opposite of "hate" is "love".',
                'options' => [
                    ['love', true],
                    ['fear', false],
                    ['anger', false],
                    ['envy', false],
                ],
            ],
            [
                'name' => 'Add a prefix (un-, in-, dis-, or mis-) to form the opposite of "happy":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prefixes',
                'solution' => 'Adding "un-" to "happy" forms its opposite "unhappy".',
                'options' => [
                    ['unhappy', true],
                    ['inhappy', false],
                    ['dishappy', false],
                    ['mishappy', false],
                ],
            ],
            [
                'name' => 'Add a prefix (un-, in-, dis-, or mis-) to form the opposite of "connect":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prefixes',
                'solution' => 'Adding "dis-" to "connect" forms its opposite "disconnect".',
                'options' => [
                    ['disconnect', true],
                    ['unconnect', false],
                    ['inconnect', false],
                    ['misconnect', false],
                ],
            ],
            [
                'name' => 'Fill in the missing letter for a friend quality: k _ n d → _______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Friendship Vocabulary',
                'solution' => 'Filling in "i" gives the quality "kind".',
                'options' => [
                    ['kind', true],
                    ['keen', false],
                    ['king', false],
                    ['kite', false],
                ],
            ],
            [
                'name' => 'Fill in the missing letters for a friend quality: h _ n _ s t → _______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Friendship Vocabulary',
                'solution' => 'Filling in "o" and "e" gives the quality "honest".',
                'options' => [
                    ['honest', true],
                    ['humble', false],
                    ['hungry', false],
                    ['hollow', false],
                ],
            ],
            [
                'name' => 'Choose the word closest in meaning to "blessed" (grateful / noisy):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Friendship Vocabulary',
                'solution' => '"grateful" is closest in meaning to feeling "blessed".',
                'options' => [
                    ['grateful', true],
                    ['noisy', false],
                    ['careless', false],
                    ['selfish', false],
                ],
            ],
            [
                'name' => 'What does "attic" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => 'An "attic" is a space or room just under the roof of a house.',
                'options' => [
                    ['A space just under the roof', true],
                    ['A deep village well', false],
                    ['A garden flowerbed', false],
                    ['A wooden fence', false],
                ],
            ],

            // Section B — Past Tenses (Q21-Q28)
            [
                'name' => 'Identify the tense: "The students had practiced their lines before the bell rang."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Past Tenses (Simple Past, Past Progressive, Past Perfect)',
                'solution' => '"had practiced" uses "had + past participle", which is Past Perfect tense.',
                'options' => [
                    ['Past Perfect', true],
                    ['Past Progressive', false],
                    ['Present Progressive', false],
                    ['Simple Future', false],
                ],
            ],
            [
                'name' => 'Identify the tense: "Tara and Kabir were fixing the model base."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Past Tenses',
                'solution' => '"were fixing" uses "were + verb-ing", which is Past Progressive tense.',
                'options' => [
                    ['Past Progressive', true],
                    ['Past Perfect', false],
                    ['Simple Past', false],
                    ['Simple Present', false],
                ],
            ],
            [
                'name' => 'Choose the right past verb form: Last evening, the pup _______ (run / ran / had run) back to the shed.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Past Tenses',
                'solution' => 'A completed action last evening uses Simple Past -> "ran".',
                'options' => [
                    ['ran', true],
                    ['run', false],
                    ['was run', false],
                    ['running', false],
                ],
            ],
            [
                'name' => 'Choose the right past verb form: Before the rain started, we _______ (reach / reached / had reached) home.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Past Tenses',
                'solution' => 'An action completed before another past action ("started") uses Past Perfect -> "had reached".',
                'options' => [
                    ['had reached', true],
                    ['reach', false],
                    ['reaches', false],
                    ['was reaching', false],
                ],
            ],
            [
                'name' => 'Choose the right past verb form: At that moment, Nikhil _______ (try / tried / was trying) to steady the model.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Past Tenses',
                'solution' => 'An ongoing action at a specific past moment ("At that moment") uses Past Progressive -> "was trying".',
                'options' => [
                    ['was trying', true],
                    ['try', false],
                    ['tries', false],
                    ['had try', false],
                ],
            ],
            [
                'name' => 'Rewrite in Simple Past: "She shares her notes with me."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Past Tenses',
                'solution' => 'The Simple Past form of "shares" is "shared" -> "She shared her notes with me."',
                'options' => [
                    ['She shared her notes with me.', true],
                    ['She was sharing her notes with me.', false],
                    ['She had shared her notes with me.', false],
                    ['She is sharing her notes with me.', false],
                ],
            ],
            [
                'name' => 'Rewrite in Past Progressive: "We cycle around the park."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Past Tenses',
                'solution' => 'With plural "We", Past Progressive uses "were + -ing" -> "We were cycling around the park."',
                'options' => [
                    ['We were cycling around the park.', true],
                    ['We cycled around the park.', false],
                    ['We had cycled around the park.', false],
                    ['We are cycling around the park.', false],
                ],
            ],
            [
                'name' => 'Rewrite in Past Perfect: "They finished their lunch."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Past Tenses',
                'solution' => 'Past Perfect uses "had + past participle" -> "They had finished their lunch."',
                'options' => [
                    ['They had finished their lunch.', true],
                    ['They were finishing their lunch.', false],
                    ['They have finished their lunch.', false],
                    ['They finish their lunch.', false],
                ],
            ],

            // Section B — Neither...Nor, Either...Or, Suffixes & Adjective-Noun Pairs (Q29-Q36)
            [
                'name' => 'Join using "neither...nor": Ritu did not see the notice. Arun did not see the notice.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Neither...Nor & Either...Or',
                'solution' => '"Neither Ritu nor Arun saw the notice." combines both negative statements cleanly.',
                'options' => [
                    ['Neither Ritu nor Arun saw the notice.', true],
                    ['Either Ritu or Arun saw the notice.', false],
                    ['Neither Ritu nor Arun did not see the notice.', false],
                    ['Ritu neither or Arun saw the notice.', false],
                ],
            ],
            [
                'name' => 'Join using "either...or": You can have a mango. You can have a banana.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Neither...Nor & Either...Or',
                'solution' => '"You can have either a mango or a banana." expresses a clear choice.',
                'options' => [
                    ['You can have either a mango or a banana.', true],
                    ['You can have neither a mango nor a banana.', false],
                    ['Either you can have a mango nor a banana.', false],
                    ['You can have neither a mango or a banana.', false],
                ],
            ],
            [
                'name' => 'Split into root word + suffix: "talked"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Suffixes',
                'solution' => '"talked" splits into root word "talk" + suffix "-ed".',
                'options' => [
                    ['talk + ed', true],
                    ['tal + ked', false],
                    ['talke + d', false],
                    ['ta + lked', false],
                ],
            ],
            [
                'name' => 'Split into root word + suffix: "showed"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Suffixes',
                'solution' => '"showed" splits into root word "show" + suffix "-ed".',
                'options' => [
                    ['show + ed', true],
                    ['sho + wed', false],
                    ['showe + d', false],
                    ['sh + owed', false],
                ],
            ],
            [
                'name' => 'Form a word with root "laugh" + -ter:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Suffixes',
                'solution' => 'Adding "-ter" to "laugh" forms "laughter".',
                'options' => [
                    ['laughter', true],
                    ['laughful', false],
                    ['laughless', false],
                    ['laughtion', false],
                ],
            ],
            [
                'name' => 'Form a word with root "courage" + -ous:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Suffixes',
                'solution' => 'Adding "-ous" to "courage" forms "courageous".',
                'options' => [
                    ['courageous', true],
                    ['courageful', false],
                    ['couragetion', false],
                    ['courageed', false],
                ],
            ],
            [
                'name' => 'Pair a suitable adjective from (brave, clever, tasty, heavy) with "soldier":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Adjective–Noun Pairs',
                'solution' => '"brave soldier" is a natural adjective–noun collocation.',
                'options' => [
                    ['brave', true],
                    ['tasty', false],
                    ['heavy', false],
                    ['sweet', false],
                ],
            ],
            [
                'name' => 'Pair a suitable adjective from (brave, clever, tasty, heavy) with "cold" (as in a severe cold):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Adjective–Noun Pairs',
                'solution' => '"heavy cold" is a common collocation for a bad cold.',
                'options' => [
                    ['heavy', true],
                    ['tasty', false],
                    ['clever', false],
                    ['brave', false],
                ],
            ],

            // Section B — More Vocabulary, Tenses & Sentence Checks (Q37-Q42)
            [
                'name' => "Write the opposite of \"appeared\" (from the unit's opposite pairs):",
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary & Opposites',
                'solution' => 'The opposite of "appeared" is "disappeared".',
                'options' => [
                    ['disappeared', true],
                    ['noticed', false],
                    ['arrived', false],
                    ['stayed', false],
                ],
            ],
            [
                'name' => 'Choose the right past verb form: The calf _______ (walk / walked / was walking) over to the fence.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Past Tenses',
                'solution' => 'A simple completed past action uses Simple Past -> "walked".',
                'options' => [
                    ['walked', true],
                    ['walk', false],
                    ['walks', false],
                    ['is walking', false],
                ],
            ],
            [
                'name' => 'Join using "either...or": He will buy a storybook. He will buy a puzzle.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Either...Or',
                'solution' => '"He will buy either a storybook or a puzzle." offers a choice between two items.',
                'options' => [
                    ['He will buy either a storybook or a puzzle.', true],
                    ['He will buy neither a storybook nor a puzzle.', false],
                    ['Either he will buy a storybook nor a puzzle.', false],
                    ['He will buy either a storybook and a puzzle.', false],
                ],
            ],
            [
                'name' => 'Split into root word + suffix: "called"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Suffixes',
                'solution' => '"called" splits into root word "call" + suffix "-ed".',
                'options' => [
                    ['call + ed', true],
                    ['cal + led', false],
                    ['calle + d', false],
                    ['ca + lled', false],
                ],
            ],
            [
                'name' => 'Pair a suitable adjective from (true, happy, old, amazing) with "friends":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Adjective–Noun Pairs',
                'solution' => '"true friends" matches the central theme of the chapter.',
                'options' => [
                    ['true', true],
                    ['heavy', false],
                    ['tasty', false],
                    ['noisy', false],
                ],
            ],
            [
                'name' => 'What does "realise" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => '"realise" means to understand clearly or become aware of something.',
                'options' => [
                    ['Understand clearly', true],
                    ['Forget completely', false],
                    ['Run away quickly', false],
                    ['Hide behind a wall', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'What Makes a Good Friend: Which short paragraph describes what you do with your friends and how they make you feel?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Questions 43–50)',
                'solution' => 'It shares shared activities, mutual support, and warm feelings in 3–4 clear sentences.',
                'options' => [
                    ['With my friends, I enjoy playing badminton, sharing lunch boxes, and studying for quizzes together. Whenever I feel worried, they listen patiently and cheer me up. Being around good friends makes me feel happy, confident, and cared for.', true],
                    ['Badminton lunch quiz chair.', false],
                    ['Good friends never listen or share anything.', false],
                    ['Yesterday I sharpened two red pencils.', false],
                ],
            ],
            [
                'name' => 'Unlikely Companions: Which three-sentence response explains why friendship between two very different creatures or people can be special?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Unlikely Companions',
                'solution' => 'It shows how differences help companions learn from each other and care beyond appearances.',
                'options' => [
                    ['Friendship between two very different creatures or people is special because kindness matters more than size or habits. Differences allow friends to learn new things and help each other in unique ways. Their bond proves that care unites everyone.', true],
                    ['Different creatures can never be friends anywhere.', false],
                    ['Size habit kindness bond.', false],
                    ['Elephants and dogs hate each other in all stories.', false],
                ],
            ],
            [
                'name' => 'Wishing Well for a Friend: Which four-sentence response expresses good wishes and care for a friend?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Wishing Well for a Friend',
                'solution' => 'It uses four warm, clear sentences wishing health, joy, strength, and lasting friendship.',
                'options' => [
                    ['I wish you bright days filled with good health and laughter. May you stay brave and calm whenever challenges appear. I hope all your hard work brings you success and joy. Know that I will always cheer for you!', true],
                    ['Health laughter joy day.', false],
                    ['I wish your model breaks right before the school show.', false],
                    ['Good wishes are only written on broken chalkboards.', false],
                ],
            ],
            [
                'name' => 'How We Became Friends: Which short paragraph explains when, where, and how you and a friend grew close?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: How We Became Friends',
                'solution' => 'It clearly narrates when, where, and how the friendship began and grew.',
                'options' => [
                    ['Neha and I became friends two years ago during art class in Grade 4. I had forgotten my green crayon, and she kindly shared hers without hesitating. Later we worked on a poster together and have been close friends ever since.', true],
                    ['Crayon poster class grade.', false],
                    ['We became friends by throwing sand at each other.', false],
                    ['Art classes never have crayons or posters.', false],
                ],
            ],
            [
                'name' => 'Spotting True Friends: Which three-sentence response explains what shows that someone is a dependable friend?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Spotting True Friends',
                'solution' => 'It highlights honesty, steady support during hard times, and keeping promises.',
                'options' => [
                    ['A dependable friend keeps promises and speaks kindly even when others disagree. When something goes wrong, they stay calm and help instead of blaming you. Their steady support in tough moments shows true loyalty.', true],
                    ['Dependable friends run away as soon as rain falls.', false],
                    ['Promise blame support loyalty.', false],
                    ['Loud boasting proves someone is a dependable friend.', false],
                ],
            ],
            [
                'name' => 'Four Qualities in a Friend: Which response gives four short sentences, each naming a positive quality and why it matters?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Four Qualities in a Friend',
                'solution' => 'It lists four clear qualities (honesty, kindness, patience, courage) and explains why each matters.',
                'options' => [
                    ['1. Honesty builds lasting trust. 2. Kindness comforts friends when they feel upset. 3. Patience helps us listen without anger. 4. Courage helps friends stand up for what is fair.', true],
                    ['1. Greed. 2. Boasting. 3. Rudeness. 4. Laziness.', false],
                    ['Honesty kindness patience courage.', false],
                    ['Positive qualities are unnecessary in friendship.', false],
                ],
            ],
            [
                'name' => 'Thank-You Note to a Friend: Which short message best thanks a friend who helped you when things were tough?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Thank-You Note to a Friend',
                'solution' => 'It expresses sincere gratitude for specific help during a difficult moment.',
                'options' => [
                    ['Dear Kabir, thank you for staying calm and helping me fix our broken model right before the show! Your steady help turned my worry into confidence. I am lucky to have a loyal friend like you.', true],
                    ['Dear Kabir, model base show.', false],
                    ['Dear Kabir, next time please blame someone else.', false],
                    ['Thank-you notes never mention what helped.', false],
                ],
            ],
            [
                'name' => 'Friendship Acrostic: Which 6-line acrostic spelling F - R - I - E - N - D best expresses good friendship?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Friendship Acrostic',
                'solution' => 'Each line begins in order with F, R, I, E, N, D and highlights caring friendship traits.',
                'options' => [
                    ['F - Faithful in every season, R - Respectful and ready to listen, I - Interested in sharing joy, E - Encouraging when work feels hard, N - Nice and thoughtful every day, D - Dedicated through thick and thin.', true],
                    ['F - Forget, R - Refuse, I - Ignore, E - Escape, N - Nag, D - Doubt.', false],
                    ['C - Cat, A - Apple, T - Tree, S - Sun, D - Dog, O - Owl.', false],
                    ['Friend season joy hard day.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'The Unlikely Best Friends, Assessment-1',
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
