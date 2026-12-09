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

class Class4Chapter9HekkoSeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Hekko, Assessment") under CBSE/NCERT -> Class 4 -> English -> Chapter 9: Hekko.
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
            ['name' => 'Chapter 9: Hekko', 'subject_id' => $subject->id],
            ['standard_id' => $standard->id, 'syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'In the green hills of northeast India, children gather in open grounds to play energetic team games rooted in local stories. '
            .'In one popular circle game, one group forms a steady ring in the middle while another group tries to move inside and tag players before surrendering. '
            .'Teams cheer loudly, watch the time closely, and celebrate strong runners and brave players at the end.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'Last Sunday, Anita visited the neighbourhood ground with her brother and cousins. '
            .'First, two teams played a stone-stacking match where players knocked down seven flat stones with a soft ball and hurried to rebuild the stack while dodging throws. '
            .'Later, children spun wooden tops, jumped rope, and played a rhythmic arch game as the sun dipped low.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Where do children gather in the passage to play energetic team games?',
                'description' => $passage1,
                'solution' => 'Children gather in open grounds in the green hills of northeast India.',
                'options' => [
                    ['In open grounds in the green hills of northeast India', true],
                    ['Inside a quiet library', false],
                    ['On a busy railway platform', false],
                    ['In a dark basement', false],
                ],
            ],
            [
                'name' => 'What does the group in the middle try to do during the game?',
                'description' => 'Section A — Passage 1',
                'solution' => 'One group forms a steady ring in the middle while the other tries to move inside and tag players before surrendering.',
                'options' => [
                    ['Form a steady ring in the middle', true],
                    ['Hide behind tall trees', false],
                    ['Sit down and read books', false],
                    ['Throw stones at windows', false],
                ],
            ],
            [
                'name' => 'What does a tagged player say before being released?',
                'description' => 'Section A — Passage 1',
                'solution' => 'In the circle game (Hekko), a tagged player surrenders (says they surrender / admits defeat) before being released.',
                'options' => [
                    ['They surrender (admit defeat)', true],
                    ['They shout "Goal!"', false],
                    ['They sing a lullaby', false],
                    ['They ask for lunch', false],
                ],
            ],
            [
                'name' => 'Who are celebrated at the end of the game?',
                'description' => 'Section A — Passage 1',
                'solution' => 'Strong runners and brave players are celebrated at the end of the game.',
                'options' => [
                    ['Strong runners and brave players', true],
                    ['Only the spectators', false],
                    ['Players who left early', false],
                    ['People watching from windows', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Teams cheer loudly and watch the _______ closely.',
                'description' => 'Section A — Passage 1',
                'solution' => 'Teams cheer loudly and watch the time closely.',
                'options' => [
                    ['time', true],
                    ['clouds', false],
                    ['shoes', false],
                    ['trees', false],
                ],
            ],
            [
                'name' => 'True or False: Players in this game ignore the time and never cheer for one another.',
                'description' => 'Section A — Passage 1',
                'solution' => 'False — teams cheer loudly and watch the time closely.',
                'options' => [
                    ['True', false],
                    ['False (teams cheer loudly and watch the time closely)', true],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'Who visited the neighbourhood ground with Anita last Sunday?',
                'description' => $passage2,
                'solution' => 'Anita visited the neighbourhood ground with her brother and cousins.',
                'options' => [
                    ['Her brother and cousins', true],
                    ['Her grandfather and teacher', false],
                    ['Only her pet dog', false],
                    ['Two shopkeepers', false],
                ],
            ],
            [
                'name' => 'How many flat stones were stacked in the stone-stacking match?',
                'description' => 'Section A — Passage 2',
                'solution' => 'Seven flat stones were stacked in the stone-stacking match.',
                'options' => [
                    ['Five', false],
                    ['Seven', true],
                    ['Nine', false],
                    ['Ten', false],
                ],
            ],
            [
                'name' => 'What did the players do while dodging throws from the other team?',
                'description' => 'Section A — Passage 2',
                'solution' => 'They hurried to rebuild the stack while dodging throws.',
                'options' => [
                    ['They hurried to rebuild the stack', true],
                    ['They sat down to eat snacks', false],
                    ['They walked off the ground', false],
                    ['They hid the soft ball', false],
                ],
            ],
            [
                'name' => 'Name two other games children played later in the passage.',
                'description' => 'Section A — Passage 2',
                'solution' => 'Children spun wooden tops, jumped rope, and played a rhythmic arch game.',
                'options' => [
                    ['Spinning wooden tops and jumping rope', true],
                    ['Chess and ludo', false],
                    ['Video racing and puzzles', false],
                    ['Swimming and skating', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: How did the day end in the ground?',
                'description' => 'Section A — Passage 2',
                'solution' => 'Children spun tops, jumped rope, and played a rhythmic arch game as the sun dipped low.',
                'options' => [
                    ['Children played games as the sun dipped low', true],
                    ['It snowed heavily in the morning', false],
                    ['Everyone went to sleep at noon', false],
                ],
            ],
            [
                'name' => 'True or False: Nobody dodged the ball during the stone-stacking match.',
                'description' => 'Section A — Passage 2',
                'solution' => 'False — players hurried to rebuild the stack while dodging throws.',
                'options' => [
                    ['True', false],
                    ['False (players dodged throws while rebuilding the stack)', true],
                ],
            ],

            // Section B — Homophones (Q13-Q22)
            [
                'name' => 'Homophones — Fill in the blank (there / their): _______ is a wide playground near our school.',
                'description' => 'Section B — Homophones',
                'solution' => '"There" is used to show a place or existence ("There is...").',
                'options' => [
                    ['There', true],
                    ['Their', false],
                ],
            ],
            [
                'name' => 'Homophones — Fill in the blank (there / their): Both teams finished _______ warm-up exercises on time.',
                'description' => 'Section B — Homophones',
                'solution' => '"Their" shows belonging to both teams.',
                'options' => [
                    ['there', false],
                    ['their', true],
                ],
            ],
            [
                'name' => 'Homophones — Fill in the blank (two / too): _______ players from the outside team entered the circle first.',
                'description' => 'Section B — Homophones',
                'solution' => '"Two" is the number (2).',
                'options' => [
                    ['Two', true],
                    ['Too', false],
                ],
            ],
            [
                'name' => 'Homophones — Fill in the blank (two / too): The sun felt a bit _______ hot in the afternoon.',
                'description' => 'Section B — Homophones',
                'solution' => '"Too" means more than enough / very.',
                'options' => [
                    ['two', false],
                    ['too', true],
                ],
            ],
            [
                'name' => 'Homophones — Fill in the blank (threw / through): The fielder _______ the ball accurately toward the stumps.',
                'description' => 'Section B — Homophones',
                'solution' => '"Threw" is the past tense of throw.',
                'options' => [
                    ['threw', true],
                    ['through', false],
                ],
            ],
            [
                'name' => 'Homophones — Fill in the blank (threw / through): Morning sunlight streamed _______ the classroom window.',
                'description' => 'Section B — Homophones',
                'solution' => '"Through" means passing from one side to the other.',
                'options' => [
                    ['threw', false],
                    ['through', true],
                ],
            ],
            [
                'name' => 'Homophones — Fill in the blank (cot / caught): The wicketkeeper _______ the ball cleanly behind the stumps.',
                'description' => 'Section B — Homophones',
                'solution' => '"Caught" is the past tense of catch.',
                'options' => [
                    ['cot', false],
                    ['caught', true],
                ],
            ],
            [
                'name' => 'Homophones — Fill in the blank (cot / caught): After a long day, the baby slept peacefully on a small _______.',
                'description' => 'Section B — Homophones',
                'solution' => 'A "cot" is a small bed.',
                'options' => [
                    ['cot', true],
                    ['caught', false],
                ],
            ],
            [
                'name' => 'Homophones — Fill in the blank (right / write): Always look to your _______, then left, then right again before crossing.',
                'description' => 'Section B — Homophones',
                'solution' => '"Right" refers to direction.',
                'options' => [
                    ['right', true],
                    ['write', false],
                ],
            ],
            [
                'name' => 'Homophones — Fill in the blank (right / write): Please _______ your answers neatly in your notebook.',
                'description' => 'Section B — Homophones',
                'solution' => '"Write" is the action of writing with a pen or pencil.',
                'options' => [
                    ['right', false],
                    ['write', true],
                ],
            ],

            // Section B — Animal Sounds & Vocabulary (Q23-Q32)
            [
                'name' => 'Animal Sounds: What sound does a tiger make? (roars / neighs / bleats)',
                'description' => 'Section B — Animal Sounds & Vocabulary',
                'solution' => 'A tiger roars.',
                'options' => [
                    ['roars', true],
                    ['neighs', false],
                    ['bleats', false],
                    ['coos', false],
                ],
            ],
            [
                'name' => 'Animal Sounds: What sound does a horse make? (neighs / trumpets / coos)',
                'description' => 'Section B — Animal Sounds & Vocabulary',
                'solution' => 'A horse neighs.',
                'options' => [
                    ['neighs', true],
                    ['trumpets', false],
                    ['coos', false],
                    ['roars', false],
                ],
            ],
            [
                'name' => 'Animal Sounds: What sound does an elephant make? (trumpets / whoops / roars)',
                'description' => 'Section B — Animal Sounds & Vocabulary',
                'solution' => 'An elephant trumpets.',
                'options' => [
                    ['trumpets', true],
                    ['whoops', false],
                    ['roars', false],
                    ['bleats', false],
                ],
            ],
            [
                'name' => 'Animal Sounds: What sound does a dove make? (coos / bleats / neighs)',
                'description' => 'Section B — Animal Sounds & Vocabulary',
                'solution' => 'A dove coos.',
                'options' => [
                    ['coos', true],
                    ['bleats', false],
                    ['neighs', false],
                    ['trumpets', false],
                ],
            ],
            [
                'name' => 'Animal Sounds: What sound does a goat make? (bleats / roars / trumpets)',
                'description' => 'Section B — Animal Sounds & Vocabulary',
                'solution' => 'A goat bleats.',
                'options' => [
                    ['bleats', true],
                    ['roars', false],
                    ['trumpets', false],
                    ['whoops', false],
                ],
            ],
            [
                'name' => 'Animal Sounds: What sound does a monkey make? (whoops / coos / neighs)',
                'description' => 'Section B — Animal Sounds & Vocabulary',
                'solution' => 'A monkey whoops (or chatters).',
                'options' => [
                    ['whoops', true],
                    ['coos', false],
                    ['neighs', false],
                    ['bleats', false],
                ],
            ],
            [
                'name' => 'Vocabulary: What does "disagreement" mean?',
                'description' => 'Section B — Animal Sounds & Vocabulary',
                'solution' => '"Disagreement" means a difference of opinion or argument.',
                'options' => [
                    ['a difference of opinion or argument', true],
                    ['a sweet mango', false],
                ],
            ],
            [
                'name' => 'Vocabulary: What does "surrender" mean?',
                'description' => 'Section B — Animal Sounds & Vocabulary',
                'solution' => '"Surrender" means to give up or admit defeat.',
                'options' => [
                    ['give up or admit defeat', true],
                    ['paint a picture', false],
                ],
            ],
            [
                'name' => 'Vocabulary: What does "superiority" mean?',
                'description' => 'Section B — Animal Sounds & Vocabulary',
                'solution' => '"Superiority" means being higher in rank, power, or strength.',
                'options' => [
                    ['being higher in rank, power, or strength', true],
                    ['a wooden stick', false],
                ],
            ],
            [
                'name' => 'Unscramble V A E W (hint: move your hand back and forth to greet someone).',
                'description' => 'Section B — Animal Sounds & Vocabulary',
                'solution' => 'V-A-E-W unscrambles to WAVE.',
                'options' => [
                    ['WAVE', true],
                    ['WEAV', false],
                    ['VAW', false],
                    ['WAVEH', false],
                ],
            ],

            // Section B — Simple Past Tense (Q33-Q40)
            [
                'name' => 'Add -ed to visit: Last week, we _______ the village park.',
                'description' => 'Section B — Simple Past Tense',
                'solution' => 'visit + ed = visited.',
                'options' => [
                    ['visited', true],
                    ['visiting', false],
                    ['visits', false],
                    ['visit', false],
                ],
            ],
            [
                'name' => 'Add -ed to jump: My little sister _______ over the puddle happily.',
                'description' => 'Section B — Simple Past Tense',
                'solution' => 'jump + ed = jumped.',
                'options' => [
                    ['jumped', true],
                    ['jumping', false],
                    ['jumps', false],
                    ['jump', false],
                ],
            ],
            [
                'name' => 'Add -ed to enjoy: Everyone _______ the outdoor games in the evening.',
                'description' => 'Section B — Simple Past Tense',
                'solution' => 'enjoy + ed = enjoyed.',
                'options' => [
                    ['enjoyed', true],
                    ['enjoying', false],
                    ['enjoys', false],
                    ['enjoy', false],
                ],
            ],
            [
                'name' => 'Add -ed to decide: We _______ to stay and watch the final match.',
                'description' => 'Section B — Simple Past Tense',
                'solution' => 'decide + d = decided.',
                'options' => [
                    ['decided', true],
                    ['deciding', false],
                    ['decides', false],
                    ['decide', false],
                ],
            ],
            [
                'name' => 'Add -ed to spot: I _______ a colourful butterfly near the bushes.',
                'description' => 'Section B — Simple Past Tense',
                'solution' => 'spot doubles the t before -ed: spotted.',
                'options' => [
                    ['spotted', true],
                    ['spoting', false],
                    ['spots', false],
                    ['spot', false],
                ],
            ],
            [
                'name' => 'Choose the irregular past tense of "come": (came / comed)',
                'description' => 'Section B — Simple Past Tense',
                'solution' => 'The irregular past tense of "come" is "came".',
                'options' => [
                    ['came', true],
                    ['comed', false],
                ],
            ],
            [
                'name' => 'Choose the irregular past tense of "see": (seed / saw)',
                'description' => 'Section B — Simple Past Tense',
                'solution' => 'The irregular past tense of "see" is "saw".',
                'options' => [
                    ['seed', false],
                    ['saw', true],
                ],
            ],
            [
                'name' => 'Choose the irregular past tense of "drink": (drinked / drank)',
                'description' => 'Section B — Simple Past Tense',
                'solution' => 'The irregular past tense of "drink" is "drank".',
                'options' => [
                    ['drinked', false],
                    ['drank', true],
                ],
            ],

            // Section B — Sentences, Questions & Traditional Games (Q41-Q42)
            [
                'name' => 'Identify as Sentence or Question: What is the name of this traditional game?',
                'description' => 'Section B — Sentences & Questions',
                'solution' => 'It asks for a name and ends with (?), so it is a Question.',
                'options' => [
                    ['Sentence', false],
                    ['Question', true],
                ],
            ],
            [
                'name' => 'Identify as Sentence or Question: The players stood inside the circle.',
                'description' => 'Section B — Sentences & Questions',
                'solution' => 'It states a fact and ends with (.), so it is a Sentence.',
                'options' => [
                    ['Sentence', true],
                    ['Question', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Rule Book — Invent a Game (Q43): Which option clearly gives a Name of the Game and Number of Players?',
                'description' => 'Section C — Creative & Functional Writing',
                'solution' => 'A good rule book entry states a clear game name and exact number of players.',
                'options' => [
                    ['Name: Ring Relay | Players: 10 players (two teams of 5 each)', true],
                    ['Yesterday we ate mangoes and bananas at home.', false],
                    ['The sky is blue and clouds are white.', false],
                    ['Monday, Tuesday, Wednesday, Thursday.', false],
                ],
            ],
            [
                'name' => 'Rule Book — Time & Materials (Q44): Which option clearly lists the Time Needed and Materials Needed for an invented outdoor game?',
                'description' => 'Section C — Creative & Functional Writing',
                'solution' => 'It clearly specifies both the time limit and the materials needed.',
                'options' => [
                    ['Time: 15 minutes | Materials: A soft cloth ball, chalk to draw a circle, and a whistle', true],
                    ['My pencil box is red and keeps two erasers.', false],
                    ['Lions roar in the forest and cows eat grass.', false],
                    ['Books, notebooks, and rulers are on the shelf.', false],
                ],
            ],
            [
                'name' => 'Rule Book — Main Rules (Q45): Choose the best two clear rules explaining how to play an invented team game.',
                'description' => 'Section C — Creative & Functional Writing',
                'solution' => 'The two rules explain clearly how points are scored and how players take turns.',
                'options' => [
                    ['Rule 1: Pass the soft ball around the ring without dropping it. Rule 2: Each team scores one point for every full lap completed before the whistle blows.', true],
                    ['Rule 1: Apples are red. Rule 2: Trains run on tracks.', false],
                    ['Rule 1: Sleep early at night. Rule 2: Brush your teeth.', false],
                    ['Rule 1: Blue sky. Rule 2: Green grass.', false],
                ],
            ],
            [
                'name' => 'Rule Book — Foul / Penalty (Q46): Choose the clearest example of a foul and its penalty in a team game.',
                'description' => 'Section C — Creative & Functional Writing',
                'solution' => 'A clear foul states what is not allowed and the fair penalty.',
                'options' => [
                    ['Foul: Stepping outside the chalk line while holding the ball. Penalty: The ball passes to the other team.', true],
                    ['Foul: Smiling at your friends. Penalty: Everyone goes home.', false],
                    ['Foul: Wearing clean shoes. Penalty: Drink a glass of water.', false],
                    ['Foul: Listening to the referee. Penalty: Sing a song.', false],
                ],
            ],
            [
                'name' => 'Traditional Game Description (Q47): Identify the game where a player crosses into the opposite side while chanting a word continuously without taking a breath.',
                'description' => 'Section C — Creative & Functional Writing',
                'solution' => 'In Kabaddi, a raider enters the opponent’s half chanting "Kabaddi, Kabaddi" without taking a breath.',
                'options' => [
                    ['Kabaddi', true],
                    ['Chess', false],
                    ['Carrom', false],
                    ['Ludo', false],
                ],
            ],
            [
                'name' => 'Traditional Game Description (Q48): Identify the game played with two wooden sticks—a shorter stick and a longer stick.',
                'description' => 'Section C — Creative & Functional Writing',
                'solution' => 'Gilli Danda is played with a shorter wooden stick (gilli) and a longer stick (danda).',
                'options' => [
                    ['Gilli Danda', true],
                    ['Badminton', false],
                    ['Table Tennis', false],
                    ['Basketball', false],
                ],
            ],
            [
                'name' => 'Short Paragraph — Why Traditional Games Matter (Q49): Choose the best 4–5 sentences on the physical and team benefits of traditional games.',
                'description' => 'Section C — Creative & Functional Writing',
                'solution' => 'The paragraph clearly explains physical fitness, teamwork, and friendship from traditional games.',
                'options' => [
                    ['Traditional games like Hekko, Lagori, and Kho-Kho keep our bodies active and strong. Running and dodging improve our speed and balance. Playing in teams teaches us cooperation, fairness, and patience. They also connect us with our culture.', true],
                    ['My school bag is blue and yellow. I keep two pencils and an eraser inside it.', false],
                    ['A train runs on iron tracks. A bus has four wheels. Boats sail on water.', false],
                    ['Monday, Tuesday, Wednesday, Thursday. Apple, banana, orange, mango.', false],
                ],
            ],
            [
                'name' => 'Cultural Note — Festivals & Sports (Q50): Choose the best 3–4 sentences about how local sports and cultural festivals bring people together in a community.',
                'description' => 'Section C — Creative & Functional Writing',
                'solution' => 'The note clearly explains how local sports and festivals unite neighbours and families.',
                'options' => [
                    ['Local sports and cultural festivals bring neighbours, elders, and children together in one joyful space. Families cheer for players, share festive snacks, and celebrate local traditions. Such events build friendship and unity across the whole community.', true],
                    ['Yesterday I bought a ruler and two notebooks from the stationery shop.', false],
                    ['A hen lays eggs and a cow gives us milk. A dog guards our home.', false],
                    ['I wake up early, brush my teeth, and drink a glass of warm milk before school.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData) {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Hekko, Assessment',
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
