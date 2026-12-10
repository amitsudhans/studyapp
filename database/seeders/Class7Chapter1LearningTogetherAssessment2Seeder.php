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

class Class7Chapter1LearningTogetherAssessment2Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Learning Together, Assessment-2") under CBSE/NCERT -> Class 7 -> English -> Chapter 1: Learning Together.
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
            ['name' => 'Class 7', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(
            ['name' => 'English', 'syllabus_id' => $syllabus->id]
        );
        $chapter = Chapter::firstOrCreate(
            [
                'name' => 'Chapter 1: Learning Together',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'Meera sat on a flat stone beside a gentle stream where dragonflies hovered over green reeds and small fish darted through clear water. '
            .'She wished she could join the afternoon science club in her school, yet she worried that speaking aloud might make her voice shake. '
            .'After her older brother reminded her how clearly she explained nature facts at home, Meera walked up to the classroom door, listened to a lesson on plants, and smiled when the teacher invited her to stay.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'Faris wanted to carve a small wooden boat from a soft block of timber, but his first two attempts ended with uneven edges and a snapped piece. '
            .'Feeling discouraged for a few minutes, he watched a weaver bird build a neat nest twig by twig despite brisk breezes. '
            .'Taking a steady breath, Faris worked slowly with care and finished a smooth boat he was proud to show his classmates.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Where did Meera sit at the beginning of the passage, and what did she see there?',
                'description' => $passage1,
                'solution' => 'Meera sat on a flat stone beside a gentle stream, where dragonflies hovered over green reeds and small fish darted through clear water.',
                'options' => [
                    ['On a flat stone beside a stream; she saw dragonflies over reeds and fish in clear water', true],
                    ['Inside a library; she saw stacks of dusty encyclopaedias', false],
                    ['On a park swing; she saw hot-air balloons in the clouds', false],
                    ['At a bus stand; she saw red buses driving past', false],
                ],
            ],
            [
                'name' => 'Why was Meera hesitant about joining the afternoon science club?',
                'description' => $passage1,
                'solution' => 'She worried that speaking aloud might make her voice shake.',
                'options' => [
                    ['She worried that speaking aloud might make her voice shake', true],
                    ['She disliked learning about plants and nature', false],
                    ['Her brother told her the club was closed', false],
                    ['She had to catch a train every afternoon', false],
                ],
            ],
            [
                'name' => 'How did her older brother encourage her?',
                'description' => $passage1,
                'solution' => 'Her older brother reminded her how clearly she explained nature facts at home.',
                'options' => [
                    ['He reminded her how clearly she explained nature facts at home', true],
                    ['He promised to do all her club assignments for her', false],
                    ['He bought her a brand-new microscope', false],
                    ['He asked the teacher to cancel speaking activities', false],
                ],
            ],
            [
                'name' => 'What happened when Meera reached the classroom door?',
                'description' => $passage1,
                'solution' => 'She listened to a lesson on plants and smiled when the teacher invited her to stay.',
                'options' => [
                    ['She listened to a lesson on plants and smiled when invited to stay', true],
                    ['She found the door locked and walked back to the stream', false],
                    ['She forgot her notebook and ran home crying', false],
                    ['She fell asleep standing outside the hallway', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Small fish darted through clear water while dragonflies hovered over green _______.',
                'description' => $passage1,
                'solution' => 'The passage states: "dragonflies hovered over green reeds".',
                'options' => [
                    ['reeds', true],
                    ['stones', false],
                    ['clouds', false],
                    ['benches', false],
                ],
            ],
            [
                'name' => 'True or False: Meera decided to stay away because the teacher refused to let her listen.',
                'description' => $passage1,
                'solution' => 'False. She listened to a lesson on plants, and the teacher warmly invited her to stay.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'What was Faris trying to make from a block of timber?',
                'description' => $passage2,
                'solution' => 'Faris wanted to carve a small wooden boat from a soft block of timber.',
                'options' => [
                    ['A small wooden boat', true],
                    ['A clay flowerpot', false],
                    ['A bamboo kite', false],
                    ['A wooden spoon', false],
                ],
            ],
            [
                'name' => 'What happened during his first two attempts?',
                'description' => $passage2,
                'solution' => 'His first two attempts ended with uneven edges and a snapped piece.',
                'options' => [
                    ['They ended with uneven edges and a snapped piece', true],
                    ['They floated across the village pond immediately', false],
                    ['They won first prize at the school exhibition', false],
                    ['They turned into smooth toy cars', false],
                ],
            ],
            [
                'name' => 'What did Faris watch outdoors, and how did it inspire him?',
                'description' => $passage2,
                'solution' => 'He watched a weaver bird build a neat nest twig by twig despite brisk breezes, inspiring steady, patient work.',
                'options' => [
                    ['A weaver bird building a nest twig by twig despite breezes, inspiring patience', true],
                    ['Ants carrying sugar cubes into a kitchen jar', false],
                    ['Squirrels chasing each other up a mango tree', false],
                    ['Fishermen pulling empty nets onto the shore', false],
                ],
            ],
            [
                'name' => 'How did Faris complete his project in the end?',
                'description' => $passage2,
                'solution' => 'Taking a steady breath, he worked slowly with care and finished a smooth boat.',
                'options' => [
                    ['He worked slowly with care and finished a smooth boat', true],
                    ['He asked a carpenter to carve it while he watched', false],
                    ['He glued broken paper scraps together instead', false],
                    ['He left the timber block unfinished in the yard', false],
                ],
            ],
            [
                'name' => "Multiple Choice: What message does Faris's experience highlight?",
                'description' => $passage2,
                'solution' => 'Patience and steady effort help you overcome setbacks.',
                'options' => [
                    ['Patience and steady effort help you overcome setbacks', true],
                    ['Giving up after two tries saves time', false],
                    ['Birds never face wind while building nests', false],
                    ['Soft timber cannot be carved into anything', false],
                ],
            ],
            [
                'name' => 'True or False: Faris felt proud of his finished boat.',
                'description' => $passage2,
                'solution' => 'True. He finished a smooth boat he was proud to show his classmates.',
                'options' => [
                    ['True', true],
                    ['False', false],
                ],
            ],

            // Section B — Sound Words, Boats, Distance Words & Sensory Vocabulary (Q13-Q20)
            [
                'name' => 'Choose the sound word for a soft, low voice or murmur:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sound Words, Boats, Distance & Sensory Vocabulary',
                'solution' => '"murmuring" means speaking or sounding in a soft, low voice.',
                'options' => [
                    ['murmuring', true],
                    ['shrieked', false],
                    ['crashed', false],
                    ['boomed', false],
                ],
            ],
            [
                'name' => 'Choose the sound word for a sudden high-pitched cry:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sound Words',
                'solution' => '"shrieked" means let out a sudden sharp, high-pitched cry.',
                'options' => [
                    ['shrieked', true],
                    ['slithered', false],
                    ['murmured', false],
                    ['rustled', false],
                ],
            ],
            [
                'name' => 'Which water craft is a traditional boat made of tied logs/wood?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Boats Vocabulary',
                'solution' => 'A "catamaran" (from Tamil kattumaram, meaning tied logs) is a traditional boat made of tied logs/twin hulls.',
                'options' => [
                    ['catamaran', true],
                    ['train', false],
                    ['bicycle', false],
                    ['helicopter', false],
                ],
            ],
            [
                'name' => 'Which water craft is a small, narrow boat paddled with a single or double blade?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Boats Vocabulary',
                'solution' => 'A "canoe" is a small, narrow boat moved with a single- or double-bladed paddle.',
                'options' => [
                    ['canoe', true],
                    ['bus', false],
                    ['tractor', false],
                    ['aeroplane', false],
                ],
            ],
            [
                'name' => 'Classify "adjacent" or "proximity" as showing near or far distance:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Distance Words',
                'solution' => 'Both "adjacent" (next to) and "proximity" (closeness) indicate near distance.',
                'options' => [
                    ['Near distance', true],
                    ['Far distance', false],
                ],
            ],
            [
                'name' => 'Classify "yonder" or "light year" as showing near or far distance:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Distance Words',
                'solution' => 'Both "yonder" (over there in the distance) and "light year" indicate far distance.',
                'options' => [
                    ['Far distance', true],
                    ['Near distance', false],
                ],
            ],
            [
                'name' => 'Which sense is connected with "glimpse" and "panorama"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sensory Vocabulary',
                'solution' => 'Both "glimpse" and "panorama" are connected with the sense of sight.',
                'options' => [
                    ['Sight', true],
                    ['Taste', false],
                    ['Hearing', false],
                    ['Touch', false],
                ],
            ],
            [
                'name' => 'Which sense is connected with "strains" (tunes) and "song"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sensory Vocabulary',
                'solution' => 'Both "strains" (musical tunes) and "song" are connected with the sense of hearing.',
                'options' => [
                    ['Hearing', true],
                    ['Touch', false],
                    ['Smell', false],
                    ['Sight', false],
                ],
            ],

            // Section B — Prepositions vs. Adverbs & Modal Verbs (Q21-Q26)
            [
                'name' => 'Identify whether "up" is a preposition or adverb: She walked up the steps to the school gate.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions vs. Adverbs',
                'solution' => '"up" has an object ("the steps"), so it functions as a Preposition.',
                'options' => [
                    ['Preposition', true],
                    ['Adverb', false],
                ],
            ],
            [
                'name' => 'Identify whether "down" is a preposition or adverb: The bird swooped down over the water.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions vs. Adverbs',
                'solution' => '"down" modifies the verb "swooped" without taking an object, so it is an Adverb.',
                'options' => [
                    ['Adverb', true],
                    ['Preposition', false],
                ],
            ],
            [
                'name' => 'Fill in a suitable preposition: The student sat _______ two friends in the back row. (between / among)',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions',
                'solution' => '"between" is used when referring to two people ("two friends").',
                'options' => [
                    ['between', true],
                    ['among', false],
                    ['above', false],
                    ['under', false],
                ],
            ],
            [
                'name' => 'Fill in a suitable preposition: They walked _______ the bridge toward the village. (over / from)',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions',
                'solution' => '"over" shows crossing across the bridge toward the village.',
                'options' => [
                    ['over', true],
                    ['from', false],
                    ['between', false],
                    ['among', false],
                ],
            ],
            [
                'name' => 'Identify the modal verb and its function: "You can learn many new skills with practice."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Modal Verbs',
                'solution' => '"can" is the modal verb expressing ability.',
                'options' => [
                    ['Modal: can | Function: Ability', true],
                    ['Modal: learn | Function: Compulsion', false],
                    ['Modal: skills | Function: Permission', false],
                    ['Modal: many | Function: Past habit', false],
                ],
            ],
            [
                'name' => 'Identify the modal verb and its function: "It might rain before evening, so take an umbrella."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Modal Verbs',
                'solution' => '"might" is the modal verb expressing possibility.',
                'options' => [
                    ['Modal: might | Function: Possibility', true],
                    ['Modal: take | Function: Ability', false],
                    ['Modal: before | Function: Permission', false],
                    ['Modal: rain | Function: Obligation', false],
                ],
            ],

            // Section B — Similes, Metaphors & Word Meanings (Q27-Q34)
            [
                'name' => 'Identify Simile or Metaphor: "The quiet river was a silver ribbon in the valley."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Similes, Metaphors & Word Meanings',
                'solution' => 'It directly equates "the quiet river" with "a silver ribbon" without "like" or "as", so it is a Metaphor.',
                'options' => [
                    ['Metaphor', true],
                    ['Simile', false],
                ],
            ],
            [
                'name' => 'Identify Simile or Metaphor: "The child ran as fast as a deer across the meadow."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Similes & Metaphors',
                'solution' => 'It compares the child to a deer using "as ... as", so it is a Simile.',
                'options' => [
                    ['Simile', true],
                    ['Metaphor', false],
                ],
            ],
            [
                'name' => 'Rewrite this simile as a metaphor: "Her kindness was like warm sunlight on a winter morning."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Transforming Figurative Language',
                'solution' => 'Removing "like" turns it into a direct metaphor: "Her kindness was warm sunlight on a winter morning."',
                'options' => [
                    ['Her kindness was warm sunlight on a winter morning.', true],
                    ['Her kindness was as warm as winter sunlight.', false],
                    ['She felt warm sunlight on a winter morning.', false],
                    ['Sunlight is kind in winter.', false],
                ],
            ],
            [
                'name' => 'Rewrite this metaphor as a simile: "The room was a busy beehive before the play."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Transforming Figurative Language',
                'solution' => 'Adding "like" turns the metaphor into a simile: "The room was like a busy beehive before the play."',
                'options' => [
                    ['The room was like a busy beehive before the play.', true],
                    ['Bees lived inside the room before the play.', false],
                    ['A busy beehive is a classroom.', false],
                    ['The room was noisy before the play.', false],
                ],
            ],
            [
                'name' => 'Choose the meaning of "toil":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Word Meanings',
                'solution' => '"toil" means to work very hard and steadily.',
                'options' => [
                    ['To work very hard and steadily', true],
                    ['To whisper a secret', false],
                    ['To rest in the shade', false],
                    ['To drop a wooden tool', false],
                ],
            ],
            [
                'name' => 'Choose the meaning of "pondered" (thought deeply over something / jumped high in the air):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Word Meanings',
                'solution' => '"pondered" means thought deeply or carefully over something.',
                'options' => [
                    ['Thought deeply over something', true],
                    ['Jumped high in the air', false],
                    ['Laughed loudly in class', false],
                    ['Ran down the road', false],
                ],
            ],
            [
                'name' => 'Write the opposite of "succeed":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Opposites',
                'solution' => 'The opposite of "succeed" is "fail".',
                'options' => [
                    ['fail', true],
                    ['win', false],
                    ['strive', false],
                    ['improve', false],
                ],
            ],
            [
                'name' => 'Write the opposite of "glad" (sad / cheerful):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Opposites',
                'solution' => 'The opposite of "glad" is "sad".',
                'options' => [
                    ['sad', true],
                    ['cheerful', false],
                    ['joyful', false],
                    ['happy', false],
                ],
            ],

            // Section B — Extra Grammar, Tactile/Inclusive Concepts & Language Checks (Q35-Q42)
            [
                'name' => 'Fill in the modal verb showing necessity: We _______ treat every learner with fairness and respect. (must / might)',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Modal Verbs & Language Checks',
                'solution' => '"must" expresses strong moral necessity and duty.',
                'options' => [
                    ['must', true],
                    ['might', false],
                    ['could', false],
                    ['may', false],
                ],
            ],
            [
                'name' => 'Fill in the modal verb showing polite request: _______ you help me carry these books, please? (Would / Must)',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Modal Verbs',
                'solution' => '"Would" makes a polite request ("Would you help me...").',
                'options' => [
                    ['Would', true],
                    ['Must', false],
                ],
            ],
            [
                'name' => 'Fill in the modal verb showing moral obligation/advice: You _______ say sorry when you make a mistake. (ought to / could)',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Modal Verbs',
                'solution' => '"ought to" expresses moral obligation or strong advice.',
                'options' => [
                    ['ought to', true],
                    ['could', false],
                    ['might', false],
                    ['will', false],
                ],
            ],
            [
                'name' => 'Choose the right preposition: He arrived _______ the classroom just as the bell rang. (at / on)',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Prepositions',
                'solution' => 'We say "arrived at" for a specific location like a classroom.',
                'options' => [
                    ['at', true],
                    ['on', false],
                    ['between', false],
                    ['under', false],
                ],
            ],
            [
                'name' => 'Who created the raised-dot tactile reading system called Braille?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Inclusive Concepts',
                'solution' => 'Louis Braille created the raised-dot tactile reading and writing system.',
                'options' => [
                    ['Louis Braille', true],
                    ['Graham Bell', false],
                    ['Thomas Edison', false],
                    ['M. Visvesvaraya', false],
                ],
            ],
            [
                'name' => 'Which word means relating to the sense of touch?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Sensory Vocabulary',
                'solution' => '"tactile" means relating to the sense of touch.',
                'options' => [
                    ['tactile', true],
                    ['visible', false],
                    ['audible', false],
                    ['fragrant', false],
                ],
            ],
            [
                'name' => 'What does "symmetry" mean (balanced, matching proportions or rough and uneven surfaces)?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Vocabulary',
                'solution' => '"symmetry" means balanced, matching proportions on opposite sides.',
                'options' => [
                    ['Balanced, matching proportions', true],
                    ['Rough and uneven surfaces', false],
                    ['Loud echoing sounds', false],
                    ['Broken wooden planks', false],
                ],
            ],
            [
                'name' => 'Why does the author write "River" with a capital letter in the story?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: Literary Conventions',
                'solution' => 'Because the River speaks and acts like a named, personified character in the story.',
                'options' => [
                    ['Because the River speaks and acts like a character', true],
                    ['Because all common nouns are capitalised', false],
                    ['Because water words always use capital letters', false],
                    ['Because it appears at the end of every line', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Descriptive Paragraph — A Place You Visited: Which five-sentence paragraph with a title best describes a place you visited recently using sensory details and a simile or metaphor?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Questions 43–50)',
                'solution' => 'It includes a title, clear sensory details (cool breeze, sound, smell, sight), and a simile ("like crystal").',
                'options' => [
                    ['Title: Beside the Hill Stream. Cool water splashed over smooth stones as birds sang in pine trees. The crisp air smelled of fresh leaves, and the stream sparkled like crystal in the sun. Sitting there filled me with calm.', true],
                    ['Stream stone bird pine.', false],
                    ['Streams have no water, sounds, or cool breezes.', false],
                    ['Yesterday I bought three black pens.', false],
                ],
            ],
            [
                'name' => 'Asking for & Giving Advice: Which four-line exchange clearly asks for advice about a study or school difficulty and gives helpful advice?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Asking for & Giving Advice',
                'solution' => 'It asks politely for advice and responds with practical, encouraging suggestions.',
                'options' => [
                    ['Faris: "I keep rushing my maths sums and making silly slips. What can I do?" Sister: "I think you should read each question twice slowly before solving. Why don\'t you also check every answer once at the end?"', true],
                    ['Faris: "Maths is hard." Sister: "Stop opening your maths book."', false],
                    ['Maths sum question end.', false],
                    ['Checking answers never helps anyone.', false],
                ],
            ],
            [
                'name' => 'Letter Encouraging Perseverance: Which short letter to a cousin shares how to face a tough challenge step by step (First, Next, Then, Finally) without giving up?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Letter Encouraging Perseverance',
                'solution' => 'It uses warm encouragement and clear transition words (First, Next, Then, Finally).',
                'options' => [
                    ['Dear Cousin, never feel upset if swimming feels tricky at first! First, get comfortable floating calmly. Next, practise steady kicking by the pool edge. Then, add gentle arm strokes. Finally, celebrate your steady progress!', true],
                    ['Dear Cousin, swim hard quit.', false],
                    ['Dear Cousin, throw away your goggles and walk home.', false],
                    ['Cousins never encourage each other in letters.', false],
                ],
            ],
            [
                'name' => 'Personal Story of Determination: Which four-sentence story recounts a moment when you felt like giving up, found motivation, and kept trying until you succeeded?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Personal Story of Determination',
                'solution' => 'It follows a clear arc from frustration to motivation, steady effort, and proud success.',
                'options' => [
                    ['When I began calligraphy, my strokes looked crooked. Feeling discouraged, I almost quit until I saw a weaver bird mend its nest calmly. I practised one stroke a day all week. By Friday, my lettering looked neat and smooth!', true],
                    ['Calligraphy ink bird Friday.', false],
                    ['I threw my pen out the window on the first day.', false],
                    ['No one ever succeeds after a messy start.', false],
                ],
            ],
            [
                'name' => 'Valuing Everyday Senses: Which four-sentence response explains which sense you value most and how noticing everyday details helps us show empathy toward others?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Valuing Everyday Senses',
                'solution' => 'It expresses gratitude for sensory awareness and connects noticing everyday details to kindness and empathy.',
                'options' => [
                    ['I value hearing because it lets me enjoy music, rain on roofs, and friends’ laughter. Noticing soft footsteps and spoken feelings teaches us to listen closely. Paying attention builds empathy for people who rely on touch or sound.', true],
                    ['Hearing music rain friend.', false],
                    ['Paying attention to voices never helps build empathy.', false],
                    ['Everyday sounds and textures are completely useless.', false],
                ],
            ],
            [
                'name' => 'Transforming Figurative Language: Which pair changes a simile into a metaphor and a metaphor into a simile accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Transforming Figurative Language',
                'solution' => 'Pair 1 removes "as...as" to make a metaphor; Pair 2 adds "like" to make a simile.',
                'options' => [
                    ['1. Metaphor (from "bright as a star"): Her idea was a bright star. 2. Simile (from "a gentle breeze is a lullaby"): The gentle breeze was like a lullaby.', true],
                    ['1. Her idea was bright. 2. The breeze blew gently.', false],
                    ['1. Bright star idea. 2. Breeze lullaby.', false],
                    ['1. Her idea was like a star. 2. The breeze was a lullaby.', false],
                ],
            ],
            [
                'name' => 'Preposition vs. Adverb Pair: Which pair uses a word such as "on", "off", "in", or "around" once as a preposition and once as an adverb?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Preposition vs. Adverb',
                'solution' => 'In "walked in the room", "in" takes an object ("the room") as a Preposition; in "stepped in", "in" modifies the verb without an object as an Adverb.',
                'options' => [
                    ['Preposition: Meera walked in the science room quietly. Adverb: Seeing the open door, she stepped in.', true],
                    ['Preposition: Step in. Adverb: Sit down.', false],
                    ['Preposition: Science room quiet. Adverb: Open door.', false],
                    ['Preposition: Walk on. Adverb: Put it off.', false],
                ],
            ],
            [
                'name' => 'Learning Together & Inclusion: Which three-sentence response explains why supporting one another and valuing equal opportunities makes schools and communities stronger?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING: Learning Together & Inclusion',
                'solution' => 'It connects equal learning access, mutual respect, and teamwork to stronger, happier schools and communities.',
                'options' => [
                    ['Supporting one another ensures every learner gets an equal chance to grow. Tactile materials, clear speech, and patient help let everyone join in confidently. Kindness and inclusion make our school and community stronger.', true],
                    ['Learner speech school community.', false],
                    ['Communities grow stronger when only a few children study.', false],
                    ['Equal opportunities are unnecessary in classrooms.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Learning Together, Assessment-2',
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
