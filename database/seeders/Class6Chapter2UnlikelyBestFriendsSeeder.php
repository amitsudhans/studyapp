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

class Class6Chapter2UnlikelyBestFriendsSeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("The Unlikely Best Friends, Assessment") under CBSE/NCERT -> Class 6 -> English -> Chapter 2: The Unlikely Best Friends.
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
            .'Raghav had a quiet pet tortoise named Tara in his courtyard. '
            .'Every afternoon, a young squirrel hopped over the garden wall and shared bite-sized grains with her. '
            .'Soon the two spent hours basking in the sun and strolling along the stone path together. '
            .'When Raghav visited his grandparents for a week, Tara refused her treats until the squirrel returned to keep her company.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'Kavita always boasted about having dozens of close companions at school, yet she rarely noticed who truly stood by her. '
            ."During a sudden downpour on sports day, most of the crowd rushed off laughing when Kavita slipped on the wet track, while Meera and Farhan hurried back to help her up and walk her to the nurse's room. "
            .'Later that evening, Kavita thanked them warmly, realising that real friendship shines in difficult moments.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Where did Raghav keep his pet tortoise Tara?',
                'description' => $passage1,
                'solution' => 'Raghav kept his pet tortoise Tara in his courtyard.',
                'options' => [
                    ['In his courtyard', true],
                    ['Inside a dark attic', false],
                    ['In a river boat', false],
                    ['On a school roof', false],
                ],
            ],
            [
                'name' => 'Who hopped over the garden wall every afternoon?',
                'description' => $passage1,
                'solution' => 'A young squirrel hopped over the garden wall every afternoon.',
                'options' => [
                    ['A young squirrel', true],
                    ['A stray goat', false],
                    ['A green parrot', false],
                    ['A baby elephant', false],
                ],
            ],
            [
                'name' => 'What did the two friends do together in the afternoon?',
                'description' => $passage1,
                'solution' => 'They spent hours basking in the sun and strolling along the stone path together.',
                'options' => [
                    ['They basked in the sun and strolled along the stone path together', true],
                    ['They swam across a deep ocean together', false],
                    ['They climbed to the top of a church bell', false],
                    ['They hid inside a wooden cupboard', false],
                ],
            ],
            [
                'name' => 'Why did Tara refuse her treats when Raghav was away?',
                'description' => $passage1,
                'solution' => 'Tara missed her friend and refused her treats until the squirrel returned to keep her company.',
                'options' => [
                    ['Because she missed her squirrel friend until it returned to keep her company', true],
                    ['Because the treats were made of stones and sand', false],
                    ['Because she wanted to fly away into the sky', false],
                    ['Because it was snowing inside the courtyard', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: The squirrel shared bite-sized _______ with Tara.',
                'description' => $passage1,
                'solution' => 'The passage states: "shared bite-sized grains with her."',
                'options' => [
                    ['grains', true],
                    ['pencils', false],
                    ['pebbles', false],
                    ['coins', false],
                ],
            ],
            [
                'name' => 'True or False: The tortoise and the squirrel avoided each other in the courtyard.',
                'description' => $passage1,
                'solution' => 'False. They became close friends, sharing grains, basking in the sun, and strolling together.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'What did Kavita often boast about at school?',
                'description' => $passage2,
                'solution' => 'Kavita always boasted about having dozens of close companions at school.',
                'options' => [
                    ['Having dozens of close companions', true],
                    ['Owning a golden bicycle', false],
                    ['Winning ten swimming cups', false],
                    ['Knowing every riddle in town', false],
                ],
            ],
            [
                'name' => 'What happened when Kavita slipped on the wet track during a downpour?',
                'description' => $passage2,
                'solution' => 'Most of the crowd rushed off laughing, while Meera and Farhan hurried back to help her up.',
                'options' => [
                    ['Most of the crowd rushed off laughing while Meera and Farhan helped her', true],
                    ['Everyone stopped running to hold umbrellas over her', false],
                    ['The track froze into solid ice immediately', false],
                    ['She flew across the finish line on a swing', false],
                ],
            ],
            [
                'name' => "Which two classmates helped Kavita up and walked her to the nurse's room?",
                'description' => $passage2,
                'solution' => "Meera and Farhan hurried back to help her up and walk her to the nurse's room.",
                'options' => [
                    ['Meera and Farhan', true],
                    ['Raghav and Tara', false],
                    ['Ravi and Ananya', false],
                    ['Kabir and Rohan', false],
                ],
            ],
            [
                'name' => 'What did Kavita realise later that evening?',
                'description' => $passage2,
                'solution' => 'She realised that real friendship shines in difficult moments.',
                'options' => [
                    ['That real friendship shines in difficult moments', true],
                    ['That running on wet tracks is always safe', false],
                    ['That laughing at others makes more friends', false],
                    ['That nobody ever needs help at school', false],
                ],
            ],
            [
                'name' => "Multiple Choice: What do Meera and Farhan's actions show?",
                'description' => $passage2,
                'solution' => 'Their kindness shows that true friends care and help during trouble.',
                'options' => [
                    ['True friends care and help during trouble', true],
                    ['True friends only appear when there is a prize', false],
                    ['True friends laugh whenever someone slips', false],
                    ['True friends run away in heavy rain', false],
                ],
            ],
            [
                'name' => 'True or False: Everyone in the crowd stayed behind to help Kavita.',
                'description' => $passage2,
                'solution' => 'False. Most of the crowd rushed off laughing; only Meera and Farhan hurried back to help.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Opposites, Prefixes & Friendship Vocabulary (Q13-Q20)
            [
                'name' => 'Write the opposite of "unkind" (from the friendship unit):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Opposites, Prefixes & Friendship Vocabulary',
                'solution' => 'The opposite of "unkind" is "kind".',
                'options' => [
                    ['kind', true],
                    ['cruel', false],
                    ['harsh', false],
                    ['angry', false],
                ],
            ],
            [
                'name' => 'Write the opposite of "awake":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Opposites',
                'solution' => 'The opposite of "awake" is "asleep".',
                'options' => [
                    ['asleep', true],
                    ['alert', false],
                    ['active', false],
                    ['alive', false],
                ],
            ],
            [
                'name' => 'Add a prefix (un-, in-, dis-, or mis-) to form the opposite of "appear":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prefixes',
                'solution' => 'Adding "dis-" to "appear" forms its opposite "disappear".',
                'options' => [
                    ['disappear', true],
                    ['unappear', false],
                    ['inappear', false],
                    ['misappear', false],
                ],
            ],
            [
                'name' => 'Add a prefix (un-, in-, dis-, or mis-) to form the opposite of "correct":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prefixes',
                'solution' => 'Adding "in-" to "correct" forms its opposite "incorrect".',
                'options' => [
                    ['incorrect', true],
                    ['uncorrect', false],
                    ['discorrect', false],
                    ['miscorrect', false],
                ],
            ],
            [
                'name' => 'Fill in the missing letters for a friend quality: h _ l p f _ l → _______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Friendship Vocabulary',
                'solution' => 'Filling in "e" and "u" gives the quality "helpful".',
                'options' => [
                    ['helpful', true],
                    ['hopeful', false],
                    ['harmful', false],
                    ['handful', false],
                ],
            ],
            [
                'name' => 'Fill in the missing letters for a friend quality: c _ r _ n g → _______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Friendship Vocabulary',
                'solution' => 'Filling in "a" and "i" gives the quality "caring".',
                'options' => [
                    ['caring', true],
                    ['crying', false],
                    ['coming', false],
                    ['coding', false],
                ],
            ],
            [
                'name' => 'Choose the word closest in meaning to "blessed":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Friendship Vocabulary',
                'solution' => 'In "A Friend\'s Prayer", feeling "blessed" is closest to feeling thankful or fortunate.',
                'options' => [
                    ['thankful', true],
                    ['angry', false],
                    ['lonely', false],
                    ['careless', false],
                ],
            ],
            [
                'name' => 'What does "determined" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => '"determined" means firm in decision and not giving up easily.',
                'options' => [
                    ['Firm in decision', true],
                    ['Fast asleep', false],
                    ['Easily frightened', false],
                    ['Forgotten completely', false],
                ],
            ],

            // Section B — Past Tenses (Q21-Q28)
            [
                'name' => 'Identify the tense: "Raghav had packed his bag before the bus arrived."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Past Tenses (Simple Past, Past Progressive, Past Perfect)',
                'solution' => '"had packed" uses "had + past participle", which is Past Perfect tense.',
                'options' => [
                    ['Past Perfect', true],
                    ['Past Progressive', false],
                    ['Present Progressive', false],
                    ['Simple Future', false],
                ],
            ],
            [
                'name' => 'Identify the tense: "The children were playing in the park at noon."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Past Tenses',
                'solution' => '"were playing" uses "were + verb-ing", which is Past Progressive (Past Continuous) tense.',
                'options' => [
                    ['Past Progressive', true],
                    ['Past Perfect', false],
                    ['Simple Past', false],
                    ['Simple Present', false],
                ],
            ],
            [
                'name' => 'Choose the right past verb form: Yesterday, Meera _______ (help / helped / was helping) Kavita.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Past Tenses',
                'solution' => 'A completed action yesterday uses Simple Past -> "helped".',
                'options' => [
                    ['helped', true],
                    ['help', false],
                    ['was helping', false],
                    ['has help', false],
                ],
            ],
            [
                'name' => 'Choose the right past verb form: By the time I reached home, my brother _______ (finished / had finished / was finishing) his homework.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Past Tenses',
                'solution' => 'An action completed before another past action ("reached") uses Past Perfect -> "had finished".',
                'options' => [
                    ['had finished', true],
                    ['finished', false],
                    ['was finishing', false],
                    ['finishes', false],
                ],
            ],
            [
                'name' => "Choose the right past verb form: At five o'clock, the puppy _______ (wag / wagged / was wagging) its tail happily.",
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Past Tenses',
                'solution' => 'An ongoing action at a specific past time ("At five o\'clock") uses Past Progressive -> "was wagging".',
                'options' => [
                    ['was wagging', true],
                    ['wag', false],
                    ['wagged', false],
                    ['has wag', false],
                ],
            ],
            [
                'name' => 'Rewrite in Simple Past: "He opens the gate every morning."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Past Tenses',
                'solution' => 'The Simple Past form of "opens" is "opened" -> "He opened the gate."',
                'options' => [
                    ['He opened the gate.', true],
                    ['He was opening the gate.', false],
                    ['He had opened the gate.', false],
                    ['He is opening the gate.', false],
                ],
            ],
            [
                'name' => 'Rewrite in Past Progressive: "They walk along the river."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Past Tenses',
                'solution' => 'With plural "They", Past Progressive uses "were + -ing" -> "They were walking along the river."',
                'options' => [
                    ['They were walking along the river.', true],
                    ['They walked along the river.', false],
                    ['They had walked along the river.', false],
                    ['They are walking along the river.', false],
                ],
            ],
            [
                'name' => 'Rewrite in Past Perfect: "She wrote a short note."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Past Tenses',
                'solution' => 'Past Perfect uses "had + past participle (written)" -> "She had written a short note."',
                'options' => [
                    ['She had written a short note.', true],
                    ['She was writing a short note.', false],
                    ['She has written a short note.', false],
                    ['She writes a short note.', false],
                ],
            ],

            // Section B — Neither...Nor, Either...Or, Suffixes & Adjective-Noun Pairs (Q29-Q36)
            [
                'name' => 'Join using "neither...nor": Rohan does not like spicy food. Kabir does not like spicy food.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Neither...Nor & Either...Or',
                'solution' => '"Neither Rohan nor Kabir likes spicy food." expresses that both do not like it.',
                'options' => [
                    ['Neither Rohan nor Kabir likes spicy food.', true],
                    ['Either Rohan or Kabir likes spicy food.', false],
                    ['Neither Rohan or Kabir does not like spicy food.', false],
                    ['Rohan nor Kabir neither like spicy food.', false],
                ],
            ],
            [
                'name' => 'Join using "either...or": We can read a story. We can draw a picture.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Neither...Nor & Either...Or',
                'solution' => '"We can either read a story or draw a picture." offers a clear choice between two activities.',
                'options' => [
                    ['We can either read a story or draw a picture.', true],
                    ['We can neither read a story nor draw a picture.', false],
                    ['Either we can read a story nor draw a picture.', false],
                    ['We can either read a story and draw a picture.', false],
                ],
            ],
            [
                'name' => 'Split into root word + suffix: "suddenly"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Suffixes',
                'solution' => '"suddenly" splits into root word "sudden" + suffix "-ly".',
                'options' => [
                    ['sudden + ly', true],
                    ['sud + denly', false],
                    ['suddenl + y', false],
                    ['sudd + enly', false],
                ],
            ],
            [
                'name' => 'Split into root word + suffix: "carrying"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Suffixes',
                'solution' => '"carrying" splits into root word "carry" + suffix "-ing".',
                'options' => [
                    ['carry + ing', true],
                    ['car + rying', false],
                    ['carr + ying', false],
                    ['carryi + ng', false],
                ],
            ],
            [
                'name' => 'Form a word with root "care" + -ful:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Suffixes',
                'solution' => 'Adding "-ful" to "care" forms "careful".',
                'options' => [
                    ['careful', true],
                    ['careless', false],
                    ['carfull', false],
                    ['caringly', false],
                ],
            ],
            [
                'name' => 'Form a word with root "celebrate" + -tion:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Suffixes',
                'solution' => 'Dropping the final silent "e" in "celebrate" and adding "-tion" forms "celebration".',
                'options' => [
                    ['celebration', true],
                    ['celebratetion', false],
                    ['celebrateion', false],
                    ['celebratness', false],
                ],
            ],
            [
                'name' => 'Pair a suitable adjective from (brave, clever, tasty, heavy) with "rain":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Adjective–Noun Pairs',
                'solution' => '"heavy rain" is a natural adjective–noun collocation.',
                'options' => [
                    ['heavy', true],
                    ['tasty', false],
                    ['clever', false],
                    ['brave', false],
                ],
            ],
            [
                'name' => 'Pair a suitable adjective from (brave, clever, tasty, heavy) with "plan":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Adjective–Noun Pairs',
                'solution' => '"clever plan" is a natural adjective–noun collocation.',
                'options' => [
                    ['clever', true],
                    ['heavy', false],
                    ['tasty', false],
                    ['wet', false],
                ],
            ],

            // Section B — More Vocabulary, Tenses & Sentence Checks (Q37-Q42)
            [
                'name' => 'Write the opposite of "missing" (as a word pair in the unit):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary & Opposites',
                'solution' => 'The opposite of "missing" is "found" (or "present").',
                'options' => [
                    ['found', true],
                    ['lost', false],
                    ['hidden', false],
                    ['absent', false],
                ],
            ],
            [
                'name' => 'Choose the right past verb form: The squirrel _______ (hop / hopped / had hopped) over the wall earlier.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Past Tenses',
                'solution' => 'A simple completed action earlier takes Simple Past -> "hopped".',
                'options' => [
                    ['hopped', true],
                    ['hop', false],
                    ['is hopping', false],
                    ['hops', false],
                ],
            ],
            [
                'name' => 'Join using "neither...nor": Sana did not attend the picnic. Dev did not attend the picnic.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Neither...Nor',
                'solution' => '"Neither Sana nor Dev attended the picnic." accurately combines the two negative statements.',
                'options' => [
                    ['Neither Sana nor Dev attended the picnic.', true],
                    ['Either Sana or Dev attended the picnic.', false],
                    ['Neither Sana nor Dev did not attend the picnic.', false],
                    ['Sana neither or Dev attended the picnic.', false],
                ],
            ],
            [
                'name' => 'Split into root word + suffix: "friendly"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Suffixes',
                'solution' => '"friendly" splits into root word "friend" + suffix "-ly".',
                'options' => [
                    ['friend + ly', true],
                    ['frie + ndly', false],
                    ['friendl + y', false],
                    ['fri + endly', false],
                ],
            ],
            [
                'name' => 'Pair a suitable adjective from (brave, clever, tasty, heavy) with "peanuts":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Adjective–Noun Pairs',
                'solution' => '"tasty peanuts" is a natural adjective–noun collocation.',
                'options' => [
                    ['tasty', true],
                    ['brave', false],
                    ['clever', false],
                    ['heavy', false],
                ],
            ],
            [
                'name' => 'What does "invisible" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => '"invisible" means impossible to see (not visible).',
                'options' => [
                    ['Impossible to see', true],
                    ['Made of iron', false],
                    ['Bright and colourful', false],
                    ['Very loud', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Why Friends Matter: Which short paragraph explains why friends are important in daily life and what you enjoy doing together?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Questions 43–50)',
                'solution' => 'It clearly explains emotional support, shared joy, and everyday activities enjoyed with friends.',
                'options' => [
                    ['Friends make life brighter because they share our joys and support us in hard times. Together, I enjoy cycling in the park, solving puzzles, and helping each other with schoolwork. True friendship builds kindness and trust.', true],
                    ['Park puzzle bike project.', false],
                    ['Nobody ever needs friends or kindness in life.', false],
                    ['Yesterday I dropped my pencil under a chair.', false],
                ],
            ],
            [
                'name' => 'Caretaker vs. Friend: Which three-sentence response explains the difference between a helpful caretaker and a close friend?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Caretaker vs. Friend',
                'solution' => 'It contrasts a caretaker’s duty of looking after needs with a friend’s equal bond of companionship and shared feelings.',
                'options' => [
                    ['A caretaker looks after daily needs like food, safety, and health as a duty. A close friend shares games, laughter, and company on equal terms. Both bring warmth, though friendship grows from mutual affection and choice.', true],
                    ['Caretakers and friends are both made of glass.', false],
                    ['Caretaker food laugh choice.', false],
                    ['Friends are only paid workers who clean courtyards.', false],
                ],
            ],
            [
                'name' => 'A Prayer for a Friend: Which four-sentence wish best expresses good health, courage, and happiness for a friend?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: A Prayer for a Friend',
                'solution' => 'It warmly wishes good health, steady courage, and lasting happiness for a friend.',
                'options' => [
                    ['May you always enjoy good health and bright mornings full of energy. May courage guide your heart whenever you face hard choices. May kindness surround you in every step you take. Above all, may true happiness stay with you always!', true],
                    ['Health morning choice step.', false],
                    ['May you slip on wet tracks and lose all your snacks.', false],
                    ['Wishes should never be kind or helpful.', false],
                ],
            ],
            [
                'name' => 'Starting a Friendship: Which short paragraph describes when, where, and how a friendship began?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Starting a Friendship',
                'solution' => 'It includes clear details of when, where, and how two people became friends.',
                'options' => [
                    ['My friendship with Aman began one rainy morning near the school library. When I dropped my umbrella and books, he helped me gather everything safely. We chatted about adventure stories and have been best friends since.', true],
                    ['Rain umbrella library story.', false],
                    ['Friendships begin when two people shout angrily and walk away.', false],
                    ['Libraries never have books or students.', false],
                ],
            ],
            [
                'name' => 'Testing True Friends: Which three-sentence response shares your view on how to tell whether someone is a true friend?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Testing True Friends',
                'solution' => 'It highlights loyalty during hard moments, honesty, and genuine care rather than fair-weather company.',
                'options' => [
                    ['You can tell someone is a true friend by watching how they act when things go wrong. A real friend stands beside you, offers honest help, and never laughs when you make a mistake. True friendship is proven by steady kindness, not empty boasting.', true],
                    ['True friends disappear as soon as trouble starts.', false],
                    ['Mistake help kindness boast.', false],
                    ['Only people with dozens of toys can be friends.', false],
                ],
            ],
            [
                'name' => 'Friend Qualities: Which response gives three short sentences naming three qualities you value in a friend and why each matters?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Friend Qualities',
                'solution' => 'It names three clear qualities (honesty, kindness, patience) and explains why each matters.',
                'options' => [
                    ['1. I value honesty because trust keeps a friendship strong. 2. I value kindness because caring words comfort us when we feel sad. 3. I value patience because good friends listen calmly and forgive small mistakes.', true],
                    ['1. Selfishness. 2. Anger. 3. Boasting.', false],
                    ['Honesty kindness patience.', false],
                    ['Friends never need to listen or forgive.', false],
                ],
            ],
            [
                'name' => 'Short Note to a Friend: Which short message best thanks a friend for standing by you?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Short Note to a Friend',
                'solution' => 'It uses a warm, personal tone to thank a friend specifically for standing by during a difficult time.',
                'options' => [
                    ['Dear Meera, thank you so much for staying by my side when I slipped on sports day! While others rushed away, your kindness and care helped me feel safe and brave. I am truly grateful to have a true friend like you.', true],
                    ['Dear Meera, sports day wet.', false],
                    ['Dear Meera, please stop helping people in the rain.', false],
                    ['Thank-you notes never mention why we are grateful.', false],
                ],
            ],
            [
                'name' => 'Friendship Acrostic: Which 6-line acrostic using F - R - I - E - N - D best describes good friendship?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Friendship Acrostic',
                'solution' => 'Each line starts in order with F, R, I, E, N, D and describes positive qualities of friendship.',
                'options' => [
                    ['F - Fair and faithful in every game, R - Ready to help when days feel tough, I - Inspiring smiles with kind words, E - Encouraging courage every day, N - Never leaving anyone behind, D - Dependable through rain or shine.', true],
                    ['A - Apple, B - Ball, C - Cat, D - Dog, E - Egg, F - Fish.', false],
                    ['F - Forgetful, R - Rude, I - Idle, E - Empty, N - Noisy, D - Dull.', false],
                    ['Friend acrostic letter word poem.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'The Unlikely Best Friends, Assessment',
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
