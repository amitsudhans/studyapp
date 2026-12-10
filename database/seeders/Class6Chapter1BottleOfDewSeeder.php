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

class Class6Chapter1BottleOfDewSeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("A Bottle of Dew, Assessment") under CBSE/NCERT -> Class 6 -> English -> Chapter 1: A Bottle of Dew.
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
                'name' => 'Chapter 1: A Bottle of Dew',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'For years, a young landowner chased rumours of a secret elixir that could turn ordinary metal into gold, ignoring his wide, neglected fields while clever tricksters drained his savings. '
            .'A wise elder finally advised him to plant rows of orchard trees, tend them with his own hands, and gather morning drops from the leaves. '
            .'As the seasons passed, the trees grew strong and bore plentiful fruit that his partner sold at the market, earning real wealth through steady effort rather than magic.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'One quiet night, a couple heard faint footsteps near their courtyard and suspected a burglar had slipped inside. '
            .'Instead of panicking, they spoke calmly about calling out loudly to their neighbour—who happened to be the village watch officer—in case danger was near. '
            .'Hearing his name called out clearly, the officer hurried over, caught the intruder red-handed, and kept the family safe.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'What did the young landowner ignore while chasing rumours of a secret elixir?',
                'description' => $passage1,
                'solution' => 'He ignored his wide, neglected fields while chasing rumours of a secret elixir.',
                'options' => [
                    ['His wide, neglected fields', true],
                    ['His bicycle and cricket bat', false],
                    ['A bottle of fresh mango juice', false],
                    ['His school notebooks', false],
                ],
            ],
            [
                'name' => 'What did the wise elder advise him to plant and tend?',
                'description' => $passage1,
                'solution' => 'The wise elder advised him to plant rows of orchard trees and tend them with his own hands.',
                'options' => [
                    ['Rows of orchard trees', true],
                    ['Plastic flowers in pots', false],
                    ['Dry desert cacti', false],
                    ['Silver coins in boxes', false],
                ],
            ],
            [
                'name' => 'How did real wealth grow over the seasons?',
                'description' => $passage1,
                'solution' => 'The trees grew strong and bore plentiful fruit that his partner sold at the market.',
                'options' => [
                    ['The trees bore plentiful fruit that his partner sold at the market', true],
                    ['A magic potion turned iron spoons into gold overnight', false],
                    ['Clever tricksters returned all his spent money', false],
                    ['He found a buried chest under the courtyard wall', false],
                ],
            ],
            [
                'name' => 'What lesson did the story reveal about wealth?',
                'description' => $passage1,
                'solution' => 'Real wealth comes through steady hard work and effort rather than magic.',
                'options' => [
                    ['Real wealth comes through steady effort rather than magic', true],
                    ['Magic potions always make people rich without work', false],
                    ['Neglecting fields is the fastest way to prosper', false],
                    ['Giving money to tricksters guarantees success', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Real wealth came through steady _______ rather than magic.',
                'description' => $passage1,
                'solution' => 'The passage states: "earning real wealth through steady effort rather than magic."',
                'options' => [
                    ['effort', true],
                    ['rumours', false],
                    ['magic', false],
                    ['idleness', false],
                ],
            ],
            [
                'name' => 'True or False: The tricksters gave the young landowner free gold without taking his money.',
                'description' => $passage1,
                'solution' => 'False. Clever tricksters drained his savings while he chased rumours.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'What did the couple hear near their courtyard one quiet night?',
                'description' => $passage2,
                'solution' => 'They heard faint footsteps near their courtyard.',
                'options' => [
                    ['Faint footsteps', true],
                    ['A loud brass band', false],
                    ['Thunder and heavy hail', false],
                    ['A train whistle', false],
                ],
            ],
            [
                'name' => 'How did the couple react instead of panicking?',
                'description' => $passage2,
                'solution' => 'They spoke calmly about calling out loudly to their neighbour, the village watch officer.',
                'options' => [
                    ['They spoke calmly about calling out loudly to their neighbour', true],
                    ['They ran into the forest without locking the door', false],
                    ['They invited the burglar in for dinner', false],
                    ['They stayed silent and fell back asleep', false],
                ],
            ],
            [
                'name' => 'Who was the village watch officer?',
                'description' => $passage2,
                'solution' => 'Their neighbour happened to be the village watch officer.',
                'options' => [
                    ['Their neighbour', true],
                    ['A travelling merchant', false],
                    ['The school principal', false],
                    ['A stranger from another town', false],
                ],
            ],
            [
                'name' => 'What did the officer do after hearing his name called out?',
                'description' => $passage2,
                'solution' => 'He hurried over, caught the intruder red-handed, and kept the family safe.',
                'options' => [
                    ['He hurried over, caught the intruder red-handed, and kept the family safe', true],
                    ['He ignored the call and went to sleep', false],
                    ['He walked away toward the market', false],
                    ['He asked the intruder to guard the street', false],
                ],
            ],
            [
                'name' => "Multiple Choice: Why did the couple's plan work well?",
                'description' => $passage2,
                'solution' => 'It alerted the village watch officer quickly without losing calm.',
                'options' => [
                    ['It alerted the village watch officer quickly without losing calm', true],
                    ['It invited the burglar to take all their savings', false],
                    ['It put the entire village to sleep for a week', false],
                    ['It scared the officer away from the courtyard', false],
                ],
            ],
            [
                'name' => 'True or False: The watch officer arrived and helped catch the intruder.',
                'description' => $passage2,
                'solution' => 'True. Hearing his name called out, the officer hurried over and caught the intruder red-handed.',
                'options' => [
                    ['True', true],
                    ['False', false],
                ],
            ],

            // Section B — Homophones, Connectors & /s/ vs. /z/ Sounds (Q13-Q20)
            [
                'name' => 'Choose the right homophone: The morning _______ (dew / due) glistened on the green leaves.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Homophones, Connectors & /s/ vs. /z/ Sounds',
                'solution' => '"dew" refers to tiny drops of morning moisture on leaves.',
                'options' => [
                    ['dew', true],
                    ['due', false],
                ],
            ],
            [
                'name' => 'Choose the right homophone: Our team _______ (one / won) the friendly match.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Homophones',
                'solution' => '"won" is the past tense of win.',
                'options' => [
                    ['won', true],
                    ['one', false],
                ],
            ],
            [
                'name' => 'Choose the right homophone: She _______ (ate / eight) fresh mangoes after lunch.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Homophones',
                'solution' => '"ate" is the past tense of eat.',
                'options' => [
                    ['ate', true],
                    ['eight', false],
                ],
            ],
            [
                'name' => 'Choose the right homophones: We can _______ (see / sea) fishing boats out on the _______ (see / sea).',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Homophones',
                'solution' => '"see" means look with eyes, and "sea" is the large body of salt water.',
                'options' => [
                    ['see; sea', true],
                    ['sea; see', false],
                    ['see; see', false],
                    ['sea; sea', false],
                ],
            ],
            [
                'name' => 'Join with "because" or "as soon as": We ran indoors _______ the rain started.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Connectors',
                'solution' => '"as soon as" shows that running indoors happened immediately when the rain started.',
                'options' => [
                    ['as soon as', true],
                    ['before', false],
                    ['but', false],
                    ['or', false],
                ],
            ],
            [
                'name' => 'Join with "before" or "because": He skipped the ride _______ he felt dizzy.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Connectors',
                'solution' => '"because" gives the reason why he skipped the ride.',
                'options' => [
                    ['because', true],
                    ['before', false],
                    ['and', false],
                    ['or', false],
                ],
            ],
            [
                'name' => 'In the word "wisdom", does the letter "s" sound like /s/ or /z/?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: /s/ vs. /z/ Sounds',
                'solution' => 'In "wisdom" (/ˈwɪzdəm/), the letter "s" makes a voiced /z/ sound.',
                'options' => [
                    ['/z/', true],
                    ['/s/', false],
                ],
            ],
            [
                'name' => 'In the word "sand", does the letter "s" sound like /s/ or /z/?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: /s/ vs. /z/ Sounds',
                'solution' => 'In "sand" (/sænd/), the letter "s" makes a voiceless /s/ sound.',
                'options' => [
                    ['/s/', true],
                    ['/z/', false],
                ],
            ],

            // Section B — Contractions, Present Progressive & Sentence Types (Q21-Q28)
            [
                'name' => 'Write the expanded form of "I\'m":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Contractions',
                'solution' => '"I\'m" is the contracted form of "I am".',
                'options' => [
                    ['I am', true],
                    ['I was', false],
                    ['I have', false],
                    ['I will', false],
                ],
            ],
            [
                'name' => 'Write the expanded form of "they\'re":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Contractions',
                'solution' => '"they\'re" is the contracted form of "they are".',
                'options' => [
                    ['they are', true],
                    ['they were', false],
                    ['they have', false],
                    ['there is', false],
                ],
            ],
            [
                'name' => 'Write the contracted form of "what is":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Contractions',
                'solution' => 'The contracted form of "what is" is "what\'s".',
                'options' => [
                    ["what's", true],
                    ["whats'", false],
                    ["what're", false],
                    ["who's", false],
                ],
            ],
            [
                'name' => 'Write the contracted form of "do not":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Contractions',
                'solution' => 'The contracted form of "do not" is "don\'t".',
                'options' => [
                    ["don't", true],
                    ["do'nt", false],
                    ["didn't", false],
                    ["doesn't", false],
                ],
            ],
            [
                'name' => 'Fill in the present progressive verb: Right now, I _______ (study) in Grade 6.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Present Progressive Tense',
                'solution' => 'Present progressive with "I" uses "am + -ing" -> "am studying".',
                'options' => [
                    ['am studying', true],
                    ['is studying', false],
                    ['was studying', false],
                    ['studied', false],
                ],
            ],
            [
                'name' => 'Fill in the present progressive verb: The birds _______ (fly) across the blue sky.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Present Progressive Tense',
                'solution' => 'Present progressive with plural "The birds" uses "are + -ing" -> "are flying".',
                'options' => [
                    ['are flying', true],
                    ['is flying', false],
                    ['was flying', false],
                    ['flew', false],
                ],
            ],
            [
                'name' => 'Punctuate and identify (Exclamatory or Interrogative): "What a clever plan that was"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sentence Types',
                'solution' => 'It expresses strong admiration and ends with "!" -> "What a clever plan that was!" (Exclamatory).',
                'options' => [
                    ['What a clever plan that was! (Exclamatory)', true],
                    ['What a clever plan that was? (Interrogative)', false],
                    ['What a clever plan that was. (Interrogative)', false],
                    ['What a clever plan that was, (Exclamatory)', false],
                ],
            ],
            [
                'name' => 'Punctuate and identify (Exclamatory or Interrogative): "Do you enjoy reading folk tales"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sentence Types',
                'solution' => 'It asks a direct question and ends with "?" -> "Do you enjoy reading folk tales?" (Interrogative).',
                'options' => [
                    ['Do you enjoy reading folk tales? (Interrogative)', true],
                    ['Do you enjoy reading folk tales! (Exclamatory)', false],
                    ['Do you enjoy reading folk tales. (Exclamatory)', false],
                    ['Do you enjoy reading folk tales, (Interrogative)', false],
                ],
            ],

            // Section B — Opposites, Adverbs & Story Vocabulary (Q29-Q36)
            [
                'name' => 'Choose the opposite of "foolish":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Opposites, Adverbs & Story Vocabulary',
                'solution' => 'The opposite of "foolish" is "wise".',
                'options' => [
                    ['wise', true],
                    ['silly', false],
                    ['careless', false],
                    ['noisy', false],
                ],
            ],
            [
                'name' => 'Choose the opposite of "pride":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Opposites',
                'solution' => 'The opposite of "pride" is "humility".',
                'options' => [
                    ['humility', true],
                    ['noise', false],
                    ['boasting', false],
                    ['vanity', false],
                ],
            ],
            [
                'name' => 'Choose the opposite of "forgot":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Opposites',
                'solution' => 'The opposite of "forgot" is "remembered".',
                'options' => [
                    ['remembered', true],
                    ['flew', false],
                    ['missed', false],
                    ['dropped', false],
                ],
            ],
            [
                'name' => 'Choose the opposite of "ignore":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Opposites',
                'solution' => 'The opposite of "ignore" is "notice".',
                'options' => [
                    ['notice', true],
                    ['drop', false],
                    ['avoid', false],
                    ['hide', false],
                ],
            ],
            [
                'name' => 'Fill in a suitable adverb (quickly / softly / loudly / peacefully): The villagers lived _______ in the quiet valley.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Adverbs',
                'solution' => '"peacefully" fits living calmly in a quiet valley.',
                'options' => [
                    ['peacefully', true],
                    ['loudly', false],
                    ['angrily', false],
                    ['noisily', false],
                ],
            ],
            [
                'name' => 'Fill in a suitable adverb (quickly / softly / loudly / peacefully): She spoke _______ so the sleeping baby would not wake.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Adverbs',
                'solution' => '"softly" means quietly so the sleeping baby is not disturbed.',
                'options' => [
                    ['softly', true],
                    ['loudly', false],
                    ['noisily', false],
                    ['harshly', false],
                ],
            ],
            [
                'name' => 'What does "morsel" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Story Vocabulary',
                'solution' => 'A "morsel" is a small piece or bite of food.',
                'options' => [
                    ['A small piece of food', true],
                    ['A tall wooden tower', false],
                    ['A bottle of morning dew', false],
                    ['A loud bell', false],
                ],
            ],
            [
                'name' => 'What does "perched" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Story Vocabulary',
                'solution' => '"perched" means sat or rested on a branch or high spot.',
                'options' => [
                    ['Sat on a branch or high spot', true],
                    ['Dug a deep hole', false],
                    ['Swam underwater', false],
                    ['Ran down a lane', false],
                ],
            ],

            // Section B — More Grammar, Sounds & Fable Checks (Q37-Q42)
            [
                'name' => 'In the word "trees", does the final "s" sound like /s/ or /z/?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sounds & Grammar Checks',
                'solution' => 'In "trees" (/triːz/), the final "s" makes a voiced /z/ sound.',
                'options' => [
                    ['/z/', true],
                    ['/s/', false],
                ],
            ],
            [
                'name' => 'Write the expanded form of "we\'ll":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Contractions',
                'solution' => '"we\'ll" is the contracted form of "we will" (or "we shall").',
                'options' => [
                    ['we will', true],
                    ['we were', false],
                    ['we are', false],
                    ['we have', false],
                ],
            ],
            [
                'name' => 'Fill in the present progressive verb: Mother _______ (cook) dinner in the kitchen.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Present Progressive Tense',
                'solution' => 'With singular subject "Mother", use "is + -ing" -> "is cooking".',
                'options' => [
                    ['is cooking', true],
                    ['are cooking', false],
                    ['am cooking', false],
                    ['cooked', false],
                ],
            ],
            [
                'name' => 'Punctuate and identify (Exclamatory or Interrogative): "How tall that banyan tree is"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sentence Types',
                'solution' => 'It expresses wonder/amazement and ends with "!" -> "How tall that banyan tree is!" (Exclamatory).',
                'options' => [
                    ['How tall that banyan tree is! (Exclamatory)', true],
                    ['How tall that banyan tree is? (Interrogative)', false],
                    ['How tall that banyan tree is. (Interrogative)', false],
                    ['How tall that banyan tree is, (Exclamatory)', false],
                ],
            ],
            [
                'name' => 'What does "chatter" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Story Vocabulary',
                'solution' => '"chatter" means quick, idle, or continuous talk.',
                'options' => [
                    ['Quick, idle talk', true],
                    ['Heavy winter snow', false],
                    ['Deep silence', false],
                    ['A wooden spade', false],
                ],
            ],
            [
                'name' => 'What does "rescue" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Story Vocabulary',
                'solution' => '"rescue" means to save someone from danger or trouble.',
                'options' => [
                    ['Save someone from danger or trouble', true],
                    ['Hide a book', false],
                    ['Sleep until noon', false],
                    ['Forget a promise', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Hard Work vs. Magic: Which short paragraph explains why steady hard work brings lasting success compared to wishing for quick shortcuts?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Questions 43–50)',
                'solution' => 'It contrasts unreliable shortcuts with the lasting rewards, skills, and pride earned through steady effort.',
                'options' => [
                    ['Steady hard work builds real skills, confidence, and lasting success step by step. Wishing for magic shortcuts wastes time and often ends in disappointment. Like planting and tending trees, patient effort brings rewards that stay with us.', true],
                    ['Work shortcut magic tree.', false],
                    ['Magic potions always turn every stone into gold without work.', false],
                    ['Hard work never helps anyone achieve anything.', false],
                ],
            ],
            [
                'name' => 'Describing a Banana: Which four-sentence response describes a banana using clues of colour, touch, taste, smell, or health benefits?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Sensory Description',
                'solution' => 'It uses clear sensory details (yellow peel, soft texture, sweet taste, healthy energy).',
                'options' => [
                    ['A ripe banana wears a bright yellow peel that is smooth to touch. Inside, the pale cream fruit feels soft and smells gently sweet. One bite tastes creamy and delicious. Eating bananas gives quick energy and keeps our bodies healthy.', true],
                    ['Banana yellow soft energy.', false],
                    ['A banana is a square iron rock that tastes salty.', false],
                    ['Bananas grow inside deep ocean trenches.', false],
                ],
            ],
            [
                'name' => 'Flattery & Pride in Fables: Which three-sentence response explains why believing sweet flattery or acting with too much pride can get someone into trouble?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Flattery & Pride in Fables',
                'solution' => 'It clearly explains how flattery clouds judgment and pride leads to careless mistakes (as in "The Raven and the Fox").',
                'options' => [
                    ['Sweet flattery often hides a selfish trick rather than true praise. When someone lets pride cloud their thinking, they stop being careful and make foolish mistakes. Staying humble and alert helps us see through false praise.', true],
                    ['Flattery trick pride mistake.', false],
                    ['Believing every sly flatterer always brings free prizes.', false],
                    ['Pride helps crows hold onto cheese while singing loudly.', false],
                ],
            ],
            [
                'name' => 'Fable Dialogue / Conversation: Which four-line dialogue best shows a conversation between a clever animal and a bird in the woods?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Fable Dialogue',
                'solution' => 'It uses natural, lively four-line dialogue showing wit and caution between a clever fox and a wise bird.',
                'options' => [
                    ['Fox: "Good morning, Crow! Your feathers shine brighter than gold." Crow: "Thank you, Fox, though I know you are eyeing my snack." Fox: "Won\'t you sing one sweet note?" Crow: "First I shall swallow my food safely, then I will sing!"', true],
                    ['Fox crow gold snack.', false],
                    ['Fox: "Moo." Crow: "Meow." Fox: "Quack." Crow: "Baa."', false],
                    ['Animals and birds never talk in fables.', false],
                ],
            ],
            [
                'name' => 'Telling a Neighbour What Happened: Which short paragraph as the householder tells a neighbour about a night-time scare and how clever thinking helped?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Narrative Account',
                'solution' => 'It narrates the night-time scare clearly from the householder’s point of view and highlights calm, clever action.',
                'options' => [
                    ['Dear Neighbour, last night we heard footsteps near our courtyard and guessed a thief was inside. Instead of panicking, we spoke loudly about calling our watch-officer neighbour. When we shouted his name, he rushed over and caught the intruder!', true],
                    ['Neighbour thief footsteps courtyard.', false],
                    ['Last night we invited the thief to take our television.', false],
                    ['Nothing ever happens in quiet neighbourhoods.', false],
                ],
            ],
            [
                'name' => 'Home & Neighbourhood Safety: Which three-sentence response shares three practical safety habits for keeping a home or neighbourhood safe?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Home & Neighbourhood Safety',
                'solution' => 'It states three clear, practical safety habits (locking gates, good outdoor lighting, watching out for neighbours).',
                'options' => [
                    ['To keep a home safe, lock main doors and gates properly before sleeping at night. Keeping porch lights on and storing spare keys safely prevents easy entry. Staying friendly with neighbours helps everyone alert each other quickly.', true],
                    ['Lock door light neighbour.', false],
                    ['Leave all doors wide open at midnight for fresh air.', false],
                    ['Never talk to neighbours or notice strangers.', false],
                ],
            ],
            [
                'name' => 'Whom to Call in Trouble: Which response correctly states whom you would inform or call if you saw (a) a fire, (b) an injured animal, or (c) a lost child?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Whom to Call in Trouble',
                'solution' => 'It matches each emergency with the right helper/service (fire brigade, vet/animal rescue, police/trusted elders).',
                'options' => [
                    ['(a) Fire: Alert nearby elders and call the Fire Brigade. (b) Injured animal: Inform an adult and contact a local vet or animal rescue centre. (c) Lost child: Stay with the child safely and inform police or a trusted official.', true],
                    ['(a) Fire: Run inside to watch. (b) Animal: Throw stones. (c) Child: Walk away.', false],
                    ['Fire brigade vet police child.', false],
                    ['Call a baker for fires and a painter for lost children.', false],
                ],
            ],
            [
                'name' => 'Creating a Tongue Twister: Which sentence is an alliterative tongue twister where most words begin with the same consonant sound?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Creating a Tongue Twister',
                'solution' => '"Clever crows carefully carry crisp corn cobs." repeats the /k/ consonant sound across almost every word.',
                'options' => [
                    ['Clever crows carefully carry crisp corn cobs.', true],
                    ['The tall giraffe ate green leaves near the river.', false],
                    ['I like reading books and playing football after school.', false],
                    ['A bright rainbow appeared above the hill.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'A Bottle of Dew, Assessment',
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
