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

class Class5Chapter8DecisionOfThePanchayatSeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("The Decision of the Panchayat, Assessment") under CBSE/NCERT -> Class 5 -> English -> Chapter 8: The Decision of the Panchayat.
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
            ['name' => 'Class 5', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(
            ['name' => 'English', 'syllabus_id' => $syllabus->id]
        );
        $chapter = Chapter::firstOrCreate(
            [
                'name' => 'Chapter 8: The Decision of the Panchayat',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'A hardworking orchard owner bought a small plot with an old stone well so his fruit trees could stay watered through dry weeks. '
            .'Soon a tricky neighbour claimed that although the well had been sold, the water inside still belonged to him and blocked the path. '
            .'Village elders met beneath a wide banyan tree, listened calmly to both sides, and ruled that whoever owned the water had to clear or use it all up at once—otherwise it belonged with the well.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'A useful tree grows beside many homes, lanes, and school yards, and people value almost every part of it. '
            .'People clean teeth with its slender twigs, burn dried leaves to keep mosquitoes away, and tuck dried leaves among winter clothes and grain bins to keep insects and pests out.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Why did the orchard owner buy the small plot with an old stone well?',
                'description' => $passage1,
                'solution' => 'He bought it so his fruit trees could stay watered through dry weeks.',
                'options' => [
                    ['So his fruit trees could stay watered through dry weeks', true],
                    ['To build a concrete shopping mall', false],
                    ['To park large buses and trains', false],
                    ['To hide golden coins underground', false],
                ],
            ],
            [
                'name' => 'What tricky claim did the neighbour make?',
                'description' => $passage1,
                'solution' => 'The neighbour claimed that although the well had been sold, the water inside still belonged to him.',
                'options' => [
                    ['That although the well was sold, the water inside still belonged to him', true],
                    ['That all the fruit trees belonged to his cousin', false],
                    ['That the stone well was made of cardboard', false],
                    ['That he had never lived in the village', false],
                ],
            ],
            [
                'name' => 'Where did village elders meet to listen to both sides?',
                'description' => $passage1,
                'solution' => 'The village elders met beneath a wide banyan tree.',
                'options' => [
                    ['Beneath a wide banyan tree', true],
                    ['Inside a noisy railway station', false],
                    ['On top of a school roof', false],
                    ['In a dark basement', false],
                ],
            ],
            [
                'name' => 'What choice did the elders give regarding the water?',
                'description' => $passage1,
                'solution' => 'Whoever owned the water had to clear or use it all up at once—otherwise it belonged with the well.',
                'options' => [
                    ['Clear or use it all up at once, otherwise it belonged with the well', true],
                    ['Freeze the water into giant ice cubes for winter', false],
                    ['Pour salt into the well and close it forever', false],
                    ['Sell the trees and move to another country', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Village elders met beneath a wide _______ tree.',
                'description' => $passage1,
                'solution' => 'The passage states: "Village elders met beneath a wide banyan tree".',
                'options' => [
                    ['banyan', true],
                    ['coconut', false],
                    ['pine', false],
                    ['bamboo', false],
                ],
            ],
            [
                'name' => 'True or False: The elders decided the water could stay locked inside forever without being used or cleared.',
                'description' => $passage1,
                'solution' => 'False. They ruled that the water had to be cleared or used up at once, or else it belonged with the well.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'Where does the useful tree grow according to the passage?',
                'description' => $passage2,
                'solution' => 'The useful tree grows beside many homes, lanes, and school yards.',
                'options' => [
                    ['Beside many homes, lanes, and school yards', true],
                    ['Deep under the ocean floor', false],
                    ['Inside closed wooden cupboards', false],
                    ['Only on snowy mountaintops', false],
                ],
            ],
            [
                'name' => 'How do people use the slender twigs of the tree?',
                'description' => $passage2,
                'solution' => 'People clean teeth with its slender twigs.',
                'options' => [
                    ['To clean teeth', true],
                    ['To build iron bridges', false],
                    ['To make glass bottles', false],
                    ['To sew winter coats', false],
                ],
            ],
            [
                'name' => 'What happens when dried leaves are burned?',
                'description' => $passage2,
                'solution' => 'Burning dried leaves helps keep mosquitoes away.',
                'options' => [
                    ['It keeps mosquitoes away', true],
                    ['It turns the sky bright pink', false],
                    ['It freezes pond water into ice', false],
                    ['It grows silver coins on branches', false],
                ],
            ],
            [
                'name' => 'Why do people tuck dried leaves among winter clothes and grain bins?',
                'description' => $passage2,
                'solution' => 'People tuck dried leaves there to keep insects and pests out.',
                'options' => [
                    ['To keep insects and pests out', true],
                    ['To make clothes wet and muddy', false],
                    ['To attract hungry goats', false],
                    ['To dye the grain dark blue', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: Why is the tree described as so helpful in the passage?',
                'description' => $passage2,
                'solution' => 'Almost every part of the tree has practical uses.',
                'options' => [
                    ['Because almost every part has practical uses', true],
                    ['Because its leaves turn into coins', false],
                    ['Because it cannot grow near roads or schools', false],
                    ['Because it produces plastic bottles', false],
                ],
            ],
            [
                'name' => 'True or False: Dried leaves help keep insects and pests away from stored grain and winter clothes.',
                'description' => $passage2,
                'solution' => 'True. The passage states dried leaves are tucked among winter clothes and grain bins to keep insects and pests out.',
                'options' => [
                    ['True', true],
                    ['False', false],
                ],
            ],

            // Section B — Prepositions (Q13-Q20)
            [
                'name' => 'Fill in the blank (in / at / by / after / before / under / with / to / for): The farmer went _______ the village chief to explain his problem.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions (in / at / by / after / before / under / with / to / for)',
                'solution' => '"to" shows movement/direction toward the village chief.',
                'options' => [
                    ['to', true],
                    ['under', false],
                    ['after', false],
                    ['for', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: The neighbour stood _______ the well, blocking the way.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions',
                'solution' => '"by" (or "at") shows standing right next to/at the well.',
                'options' => [
                    ['by', true],
                    ['under', false],
                    ['after', false],
                    ['for', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: The villagers tried to reason _______ the cunning man.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions',
                'solution' => 'We say "reason with" someone when trying to persuade them calmly.',
                'options' => [
                    ['with', true],
                    ['under', false],
                    ['after', false],
                    ['at', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: The decision was made _______ careful consideration of both sides.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions',
                'solution' => '"after" shows that the decision came following careful consideration.',
                'options' => [
                    ['after', true],
                    ['under', false],
                    ['at', false],
                    ['to', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: There lived a farmer _______ a small village.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions',
                'solution' => '"in" is used for living inside a village.',
                'options' => [
                    ['in', true],
                    ['under', false],
                    ['to', false],
                    ['after', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: The members listened to both sides _______ coming to a decision.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions',
                'solution' => '"before" shows listening first prior to coming to a decision.',
                'options' => [
                    ['before', true],
                    ['under', false],
                    ['at', false],
                    ['with', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: The villagers gathered _______ the banyan tree.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions',
                'solution' => '"under" shows gathering beneath the shade of the banyan tree.',
                'options' => [
                    ['under', true],
                    ['after', false],
                    ['for', false],
                    ['to', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: The neighbour was punished _______ his dishonesty.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions',
                'solution' => '"for" gives the reason why someone was punished ("punished for").',
                'options' => [
                    ['for', true],
                    ['under', false],
                    ['in', false],
                    ['to', false],
                ],
            ],

            // Section B — Suffix -less & Vocabulary Matching (Q21-Q28)
            [
                'name' => 'Add -less to "use" (meaning without use / not useful):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Suffix -less & Vocabulary',
                'solution' => 'Adding "-less" to "use" gives "useless".',
                'options' => [
                    ['useless', true],
                    ['useful', false],
                    ['unuse', false],
                    ['re-use', false],
                ],
            ],
            [
                'name' => 'Add -less to "care" (meaning not taking care):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Suffix -less',
                'solution' => 'Adding "-less" to "care" gives "careless".',
                'options' => [
                    ['careless', true],
                    ['careful', false],
                    ['uncare', false],
                    ['caring', false],
                ],
            ],
            [
                'name' => 'Add -less to "hope" (meaning without hope):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Suffix -less',
                'solution' => 'Adding "-less" to "hope" gives "hopeless".',
                'options' => [
                    ['hopeless', true],
                    ['hopeful', false],
                    ['unhope', false],
                    ['hoping', false],
                ],
            ],
            [
                'name' => 'Add -less to "fear" (meaning without fear):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Suffix -less',
                'solution' => 'Adding "-less" to "fear" gives "fearless".',
                'options' => [
                    ['fearless', true],
                    ['fearful', false],
                    ['unfear', false],
                    ['fearing', false],
                ],
            ],
            [
                'name' => 'Add -less to "colour" (meaning without colour):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Suffix -less',
                'solution' => 'Adding "-less" to "colour" gives "colourless".',
                'options' => [
                    ['colourless', true],
                    ['colourful', false],
                    ['uncolour', false],
                    ['recolour', false],
                ],
            ],
            [
                'name' => 'What does "prospered" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => '"prospered" means grew wealthy, successful, or flourished.',
                'options' => [
                    ['Grew wealthy or successful', true],
                    ['Fell fast asleep', false],
                    ['Lost everything in a flood', false],
                    ['Ran away in fear', false],
                ],
            ],
            [
                'name' => 'What does "cunning" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => '"cunning" means clever in a tricky, sly, or deceitful way.',
                'options' => [
                    ['Clever in a tricky or sly way', true],
                    ['Very tall and green', false],
                    ['Honest and kind-hearted', false],
                    ['Quiet and sleepy', false],
                ],
            ],
            [
                'name' => 'What does "adamant" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => '"adamant" means firm and refusing to change one\'s mind.',
                'options' => [
                    ["Refusing to change one's mind", true],
                    ['Melting like ice', false],
                    ['Agreeing immediately with everyone', false],
                    ['Soft and gentle', false],
                ],
            ],

            // Section B — More Prepositions, Word Meanings & Facts (Q29-Q36)
            [
                'name' => 'Fill in the blank: The chief listened carefully _______ both the farmer and the neighbour.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions & Word Meanings',
                'solution' => 'We use "listened to" when paying attention to someone speaking.',
                'options' => [
                    ['to', true],
                    ['under', false],
                    ['between', false],
                    ['after', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: They agreed to meet _______ a later time.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions',
                'solution' => 'We say "at a later time" to indicate a point in time.',
                'options' => [
                    ['at', true],
                    ['under', false],
                    ['with', false],
                    ['between', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: The farmer bought the well _______ buying his third field.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions',
                'solution' => '"after" (or "before") connects two events in time; here "after buying his third field" fits the sequence cleanly.',
                'options' => [
                    ['after', true],
                    ['under', false],
                    ['with', false],
                    ['to', false],
                ],
            ],
            [
                'name' => 'What does "summon" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Word Meanings',
                'solution' => '"summon" means to officially order or call someone to come.',
                'options' => [
                    ['Officially order someone to come', true],
                    ['Paint a wooden fence', false],
                    ['Climb a tall tree', false],
                    ['Hide inside a house', false],
                ],
            ],
            [
                'name' => 'What does "judgment" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Word Meanings',
                'solution' => '"judgment" is a decision made carefully after considering the facts.',
                'options' => [
                    ['A decision made after considering facts', true],
                    ['A heavy iron bucket', false],
                    ['A loud drumbeat', false],
                    ['A row of fruit trees', false],
                ],
            ],
            [
                'name' => 'In the passage about useful trees, which word means "vanish"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Word Meanings',
                'solution' => '"disappear" means vanish or go out of sight.',
                'options' => [
                    ['disappear', true],
                    ['grow', false],
                    ['value', false],
                    ['burn', false],
                ],
            ],
            [
                'name' => 'In the passage about useful trees, which word means "a short stick"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Word Meanings',
                'solution' => 'A "twig" is a small, thin branch or short stick from a tree.',
                'options' => [
                    ['twig', true],
                    ['roof', false],
                    ['bin', false],
                    ['lane', false],
                ],
            ],
            [
                'name' => "Which tree is India's national tree, known for living over 200 years with aerial roots forming new trunks?",
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Nature Facts',
                'solution' => "The banyan tree is India's national tree, famous for aerial roots that grow down to form new trunks.",
                'options' => [
                    ['banyan tree', true],
                    ['cactus', false],
                    ['banana plant', false],
                    ['tulsi', false],
                ],
            ],

            // Section B — Event Order & Wise Teachers (Q37-Q42)
            [
                'name' => 'Put these three events in order (1st, 2nd, 3rd): (A) Sam rested beside a stream. (B) Sam decided to walk in the forest. (C) Sam felt grateful for nature.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Event Order & Wise Teachers',
                'solution' => 'First he decided to walk in the forest (B), then rested beside a stream (A), and finally felt grateful for nature (C).',
                'options' => [
                    ['1st: (B), 2nd: (A), 3rd: (C)', true],
                    ['1st: (C), 2nd: (B), 3rd: (A)', false],
                    ['1st: (A), 2nd: (C), 3rd: (B)', false],
                    ['1st: (B), 2nd: (C), 3rd: (A)', false],
                ],
            ],
            [
                'name' => 'In the listening passage, where did Sri Ramakrishna Paramahamsa live?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Wise Teachers',
                'solution' => 'Sri Ramakrishna Paramahamsa lived in a small village in West Bengal.',
                'options' => [
                    ['A small village in West Bengal', true],
                    ['A desert island', false],
                    ['A snowy peak in Europe', false],
                    ['Inside a ship on the ocean', false],
                ],
            ],
            [
                'name' => 'Who was the curious young boy who became his disciple and later famous as Swami Vivekananda?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Wise Teachers',
                'solution' => 'Naren (Narendranath Datta) became his disciple and later famous as Swami Vivekananda.',
                'options' => [
                    ['Naren', true],
                    ['Akbar', false],
                    ['Kabir', false],
                    ['Birbal', false],
                ],
            ],
            [
                'name' => 'What did Sri Ramakrishna compare religions to?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Wise Teachers',
                'solution' => 'He compared religions to different rivers flowing toward the same ocean.',
                'options' => [
                    ['Rivers flowing to the ocean', true],
                    ['Stones on a road', false],
                    ['Locked iron boxes', false],
                    ['Broken branches in mud', false],
                ],
            ],
            [
                'name' => 'What does "apologise" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => '"apologise" means to say sorry for a mistake or wrong done to someone.',
                'options' => [
                    ['Say sorry for a mistake or wrong', true],
                    ['Throw a ball over a gate', false],
                    ['Laugh at a friend', false],
                    ['Run away quietly', false],
                ],
            ],
            [
                'name' => 'What does "wisdom" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => '"wisdom" means good sense, knowledge, and sound judgment.',
                'options' => [
                    ['Good sense, knowledge, and sound judgment', true],
                    ['Loud shouting in class', false],
                    ['Collecting plastic toys', false],
                    ['Sleeping all afternoon', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => "Letter to a Friend: Which short letter best tells a friend about the well dispute and the Panchayat's fair decision?",
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Questions 43–50)',
                'solution' => 'It clearly narrates buying the well, the neighbour’s tricky claim, and the Panchayat’s wise ruling.',
                'options' => [
                    ['Dear Friend, I bought a well for my crops, but my cunning neighbour claimed the water inside. Under the banyan tree, the Panchayat ordered him to empty it at once or leave it for me. Justice won!', true],
                    ['Well water neighbour tree.', false],
                    ['Dear Friend, I threw away all my fruit trees yesterday.', false],
                    ['Panchayat meetings happen inside swimming pools.', false],
                ],
            ],
            [
                'name' => 'Fairness Between Friends: Which three-sentence response explains how you would fairly share one extra painting box between two friends who both want it?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Fairness Between Friends',
                'solution' => 'It suggests a fair, friendly solution so both friends enjoy painting together.',
                'options' => [
                    ['If both of my friends wanted the extra painting box, I would suggest sharing it together at one desk. They could also take turns keeping it on alternate weekends for home art projects. Sharing fairly keeps everyone happy and avoids arguments.', true],
                    ['I would break the painting box into two pieces.', false],
                    ['Paint brush desk friend.', false],
                    ['Give the box to neither friend and hide it forever.', false],
                ],
            ],
            [
                'name' => 'Who Said It?: Who said "I sold only the well, not the water" and who said "Remove the water or use it all up immediately" in the story?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Story Dialogue',
                'solution' => 'The cunning neighbour claimed he sold only the well, and the wise Panchayat chief ordered him to remove or use the water immediately.',
                'options' => [
                    ['The cunning neighbour said, "I sold only the well, not the water." The wise Panchayat chief ruled, "Remove the water or use it all up immediately."', true],
                    ['The farmer said both lines to his fruit trees.', false],
                    ['A parrot and a frog said both lines.', false],
                    ['Nobody spoke during the village meeting.', false],
                ],
            ],
            [
                'name' => 'Using -less Words in Sentences: Which pair of sentences correctly uses any two -less words (such as priceless, fearless, careless, or useless)?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Using -less Words',
                'solution' => 'Both sentences use "-less" words ("fearless" and "careless") accurately in clear contexts.',
                'options' => [
                    ['1. The fearless mountain guide led hikers safely across the ridge. 2. Being careless with water wastes many precious litres.', true],
                    ['1. Fearless is a fruit. 2. Careless ate lunch.', false],
                    ['1. Priceless careless box. 2. Useless table.', false],
                    ['1. The careless pencil danced. 2. Useless sky.', false],
                ],
            ],
            [
                'name' => 'Ending a Courtyard Story: Which three-sentence ending best fits a village courtyard where a child spins a top, a woman dries chillies, and clothes dry on a line?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Ending a Courtyard Story',
                'solution' => 'It naturally continues the warm village courtyard scene with family, play, and helpfulness.',
                'options' => [
                    ['Just then, a cool breeze rustled the drying clothes while the wooden top spun in circles. The mother asked the child to help gather the red chillies before dusk. Afterwards, they sat under the neem tree sipping buttermilk.', true],
                    ['Courtyard chilli top basket.', false],
                    ['A giant spaceship landed on the clothesline and ate the chillies.', false],
                    ['Nobody lives in village courtyards.', false],
                ],
            ],
            [
                'name' => 'Spotting Differences in Two Pictures: Which two-sentence response explains how comparing two similar pictures carefully helps spot small changes?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Observation Skills',
                'solution' => 'It explains scanning systematically (top to bottom / left to right) to catch subtle differences in colour, count, or position.',
                'options' => [
                    ['When comparing two similar pictures, looking slowly from top to bottom and left to right helps catch small changes. Checking shapes, colours, and missing objects sharpens our focus and observation skills.', true],
                    ['Closing both eyes is the best way to spot differences.', false],
                    ['Picture shape colour left.', false],
                    ['Two pictures can never have any differences.', false],
                ],
            ],
            [
                'name' => "A Wise Teacher's Lesson: Which three-sentence response writes about courage, kindness, or inner peace that a wise teacher shares with students?",
                'description' => "SECTION C – CREATIVE & FUNCTIONAL WRITING: A Wise Teacher's Lesson",
                'solution' => 'It shares a thoughtful lesson on courage, kindness, and truthfulness in three clear sentences.',
                'options' => [
                    ['A wise teacher reminds students that courage means standing up for truth even when it is hard. Kindness toward others brings peace to our hearts. Staying honest and calm inspires everyone around us.', true],
                    ['Courage kindness truth peace.', false],
                    ['Wise teachers tell students never to help anyone.', false],
                    ['Inner peace comes from shouting loudly in hallways.', false],
                ],
            ],
            [
                'name' => 'Why Trees Matter: Which three-sentence response writes about how trees—like neem or banyan—help people and nature?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Why Trees Matter',
                'solution' => 'It highlights oxygen/shade, medicinal/pest-repelling uses of neem, and shelter for birds and people.',
                'options' => [
                    ['Trees like neem and banyan give cool shade, fresh oxygen, and safe shelter for birds and squirrels. Neem twigs and dried leaves also protect our teeth and stored grains naturally. Caring for trees keeps both people and nature healthy.', true],
                    ['Neem banyan shade bird.', false],
                    ['Trees are useless and should all be cut down.', false],
                    ['Banyan trees grow plastic bags instead of leaves.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'The Decision of the Panchayat, Assessment',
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
