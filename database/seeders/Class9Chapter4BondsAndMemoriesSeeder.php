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

class Class9Chapter4BondsAndMemoriesSeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Bonds and Memories, Assessment") under CBSE/NCERT -> Class 9 -> English -> Chapter 4: Bonds and Memories.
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
            ['name' => 'Class 9', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(
            ['name' => 'English', 'syllabus_id' => $syllabus->id]
        );
        $chapter = Chapter::firstOrCreate(
            [
                'name' => 'Chapter 4: Bonds and Memories',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'Every Sunday afternoon, Grandfather sat by the verandah railing with a small notebook and a wooden walking stick, watching sparrows hop across the courtyard wall. '
            .'Although his steps were slower than before, his mind stayed sharp whenever he told stories about his early years as a schoolteacher. '
            .'Young Kiran loved listening to those tales, realising that patience and quiet observation held wisdom no textbook could match.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'At the edge of a crowded village fair, a young boy paused near a stall selling bright clay whistles and sugar toys. '
            .'For a moment, the colourful sights held his attention, yet his gaze kept returning to the crowd to make sure his parents were right beside him. '
            .'When he caught sight of his mother\'s familiar shawl, his worry melted into relief and he hurried to hold her hand.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Where did Grandfather sit every Sunday afternoon, and what did he watch?',
                'description' => $passage1,
                'solution' => 'He sat by the verandah railing and watched sparrows hop across the courtyard wall.',
                'options' => [
                    ['By the verandah railing; watching sparrows hop across the courtyard wall', true],
                    ['In a busy market; watching trains pass a stone bridge', false],
                    ['Inside a dark library; reading old newspapers', false],
                    ['On a rocky ridge; watching eagles glide overhead', false],
                ],
            ],
            [
                'name' => 'How did Grandfather\'s physical pace compare with his mind while telling stories?',
                'description' => $passage1,
                'solution' => 'Although his steps were slower than before, his mind stayed sharp whenever he told stories.',
                'options' => [
                    ['His steps were slower, yet his mind stayed sharp', true],
                    ['Both his steps and his mind were slow and confused', false],
                    ['He ran briskly around the courtyard while speaking', false],
                    ['He could not remember any details of his past', false],
                ],
            ],
            [
                'name' => 'What did Young Kiran realise from listening to Grandfather\'s tales?',
                'description' => $passage1,
                'solution' => 'Kiran realised that patience and quiet observation held wisdom no textbook could match.',
                'options' => [
                    ['Patience and quiet observation held wisdom no textbook could match', true],
                    ['Textbooks are the only source of wisdom', false],
                    ['Listening to elders is a waste of Sunday afternoons', false],
                    ['Sparrows only visit gardens during monsoon', false],
                ],
            ],
            [
                'name' => 'What was Grandfather\'s earlier profession according to the passage?',
                'description' => $passage1,
                'solution' => 'The passage states he told stories about his early years as a schoolteacher.',
                'options' => [
                    ['A schoolteacher', true],
                    ['A potter', false],
                    ['A clockmaker', false],
                    ['A sailor', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Grandfather sat by the verandah railing with a small notebook and a wooden _______.',
                'description' => $passage1,
                'solution' => 'The passage states: "with a small notebook and a wooden walking stick".',
                'options' => [
                    ['walking stick', true],
                    ['paintbrush', false],
                    ['telescope', false],
                    ['umbrella', false],
                ],
            ],
            [
                'name' => 'True or False: Grandfather had forgotten everything about his past and could not share stories.',
                'description' => $passage1,
                'solution' => 'False. His mind stayed sharp whenever he told stories about his early years.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'What items were sold at the stall near the fair\'s edge?',
                'description' => $passage2,
                'solution' => 'The stall sold bright clay whistles and sugar toys.',
                'options' => [
                    ['Bright clay whistles and sugar toys', true],
                    ['Brass lamps and woollen shawls', false],
                    ['Notebooks and fountain pens', false],
                    ['Marigolds and jasmine bushes', false],
                ],
            ],
            [
                'name' => 'What did the boy\'s gaze keep returning to check despite the colourful sights?',
                'description' => $passage2,
                'solution' => 'His gaze kept returning to the crowd to make sure his parents were right beside him.',
                'options' => [
                    ['To make sure his parents were right beside him', true],
                    ['To count how many balloons were flying', false],
                    ['To check the time on a clock tower', false],
                    ['To find a dropped coin on the ground', false],
                ],
            ],
            [
                'name' => 'What brought relief to the boy when he saw it?',
                'description' => $passage2,
                'solution' => 'Catching sight of his mother\'s familiar shawl melted his worry into relief.',
                'options' => [
                    ['His mother\'s familiar shawl', true],
                    ['A giant carousel ride', false],
                    ['A basket of sweet mangoes', false],
                    ['A stray puppy near the gate', false],
                ],
            ],
            [
                'name' => 'How did the boy react once he spotted his mother\'s shawl?',
                'description' => $passage2,
                'solution' => 'His worry melted into relief and he hurried to hold her hand.',
                'options' => [
                    ['His worry melted into relief and he hurried to hold her hand', true],
                    ['He hid behind a tent and cried', false],
                    ['He bought five clay whistles instead', false],
                    ['He walked away toward the exit alone', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What is the main theme of this passage?',
                'description' => $passage2,
                'solution' => 'A child\'s sense of security and joy comes from staying close to caring parents.',
                'options' => [
                    ['A child\'s sense of security and joy comes from staying close to caring parents', true],
                    ['Clay whistles are more important than family members', false],
                    ['Village fairs are completely empty in the afternoon', false],
                    ['Children prefer wandering alone in crowds', false],
                ],
            ],
            [
                'name' => 'True or False: The boy ignored his parents completely and walked away alone.',
                'description' => $passage2,
                'solution' => 'False. His gaze kept returning to check for his parents, and he hurried to hold his mother\'s hand.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (Q13-Q42)
            [
                'name' => 'Match "frail" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, SENSORY WORDS & MOVEMENT/SOUND VERBS',
                'solution' => '"Frail" means physically weak and delicate.',
                'options' => [
                    ['weak and delicate', true],
                    ['strong and noisy', false],
                    ['proud and loud', false],
                    ['fast and steady', false],
                ],
            ],
            [
                'name' => 'Match "pottering" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, SENSORY WORDS & MOVEMENT/SOUND VERBS',
                'solution' => '"Pottering" means occupying oneself with small tasks in an unhurried, casual way.',
                'options' => [
                    ['doing small tasks in an unhurried, casual way', true],
                    ['running fast in a race', false],
                    ['shouting angrily at neighbours', false],
                    ['sleeping deeply all afternoon', false],
                ],
            ],
            [
                'name' => 'Match "jauntily" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, SENSORY WORDS & MOVEMENT/SOUND VERBS',
                'solution' => '"Jauntily" means in a lively, cheerful, and brisk manner.',
                'options' => [
                    ['happily and briskly', true],
                    ['gloomily and slowly', false],
                    ['quietly and fearfully', false],
                    ['clumsily and sadly', false],
                ],
            ],
            [
                'name' => 'Give a synonym for "dilemma":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, SENSORY WORDS & MOVEMENT/SOUND VERBS',
                'solution' => '"Quandary" means a state of perplexity or uncertainty over a difficult choice, just like "dilemma".',
                'options' => [
                    ['quandary', true],
                    ['certainty', false],
                    ['solution', false],
                    ['celebration', false],
                ],
            ],
            [
                'name' => 'Classify "sprinting" as a Movement Word or Sound Word:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, SENSORY WORDS & MOVEMENT/SOUND VERBS',
                'solution' => '"Sprinting" (running at full speed) describes physical motion, so it is a Movement Word.',
                'options' => [
                    ['Movement Word', true],
                    ['Sound Word', false],
                ],
            ],
            [
                'name' => 'Classify "snoring" as a Movement Word or Sound Word:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, SENSORY WORDS & MOVEMENT/SOUND VERBS',
                'solution' => '"Snoring" describes the noisy breathing sound made during sleep, so it is a Sound Word.',
                'options' => [
                    ['Sound Word', true],
                    ['Movement Word', false],
                ],
            ],
            [
                'name' => 'Classify "aroma" as an Olfactory or Tactile sensory word:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, SENSORY WORDS & MOVEMENT/SOUND VERBS',
                'solution' => '"Aroma" refers to a pleasant smell, so it is an Olfactory sensory word.',
                'options' => [
                    ['Olfactory', true],
                    ['Tactile', false],
                ],
            ],
            [
                'name' => 'Classify "chilled" as an Olfactory or Tactile sensory word:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, SENSORY WORDS & MOVEMENT/SOUND VERBS',
                'solution' => '"Chilled" describes cold temperature felt through touch, so it is a Tactile sensory word.',
                'options' => [
                    ['Tactile', true],
                    ['Olfactory', false],
                ],
            ],

            // Prepositions & Direct / Indirect Speech (Q21-Q28)
            [
                'name' => 'Choose the suitable preposition (across / under): Grandpa walked _______ the room to his rocking chair.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PREPOSITIONS & DIRECT / INDIRECT SPEECH',
                'solution' => '"Across" shows movement from one side of the room to the other.',
                'options' => [
                    ['across', true],
                    ['under', false],
                    ['between', false],
                    ['among', false],
                ],
            ],
            [
                'name' => 'Choose the suitable preposition (over / behind): Ravi hid _______ a large bush in the park.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PREPOSITIONS & DIRECT / INDIRECT SPEECH',
                'solution' => '"Behind" means at the back of the bush, out of sight.',
                'options' => [
                    ['behind', true],
                    ['over', false],
                    ['into', false],
                    ['across', false],
                ],
            ],
            [
                'name' => 'Choose the suitable preposition (in / into): He looked out of the window and gazed _______ the blue sky.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PREPOSITIONS & DIRECT / INDIRECT SPEECH',
                'solution' => '"Gazed into" is the natural directional preposition phrase for looking deep into the sky.',
                'options' => [
                    ['into', true],
                    ['in', false],
                    ['under', false],
                    ['beside', false],
                ],
            ],
            [
                'name' => 'Choose the suitable preposition (beside / among): A small bench stood _______ the garden path.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PREPOSITIONS & DIRECT / INDIRECT SPEECH',
                'solution' => '"Beside" means next to or at the side of the garden path.',
                'options' => [
                    ['beside', true],
                    ['among', false],
                    ['into', false],
                    ['across', false],
                ],
            ],
            [
                'name' => 'Convert this Yes/No question into Indirect Speech: Arvind asked Priya, "Do you help your grandparents?"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PREPOSITIONS & DIRECT / INDIRECT SPEECH',
                'solution' => 'Simple Present ("Do you help") shifts to Simple Past ("she helped") with statement word order after "if".',
                'options' => [
                    ['Arvind asked Priya if she helped her grandparents.', true],
                    ['Arvind asked Priya if did she help her grandparents.', false],
                    ['Arvind asked Priya that she helps her grandparents.', false],
                    ['Arvind told Priya if you help your grandparents.', false],
                ],
            ],
            [
                'name' => 'Convert this Wh- question into Indirect Speech: Mother asked, "What did you both do today?"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PREPOSITIONS & DIRECT / INDIRECT SPEECH',
                'solution' => 'Simple Past ("did...do") shifts to Past Perfect ("had done"), and "today" shifts to "that day".',
                'options' => [
                    ['Mother asked what they both had done that day.', true],
                    ['Mother asked what did they both do today.', false],
                    ['Mother asked that what they both doing that day.', false],
                    ['Mother told what they both had done today.', false],
                ],
            ],
            [
                'name' => 'Identify the type of question: "Have you forgotten?"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PREPOSITIONS & DIRECT / INDIRECT SPEECH',
                'solution' => '"Have you forgotten?" is answered with Yes or No, so it is a Yes/No interrogative.',
                'options' => [
                    ['Yes/No interrogative', true],
                    ['Wh- interrogative', false],
                ],
            ],
            [
                'name' => 'Identify the type of question: "Who are you?"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PREPOSITIONS & DIRECT / INDIRECT SPEECH',
                'solution' => '"Who are you?" begins with a Wh- question word and asks for specific information, so it is a Wh- interrogative.',
                'options' => [
                    ['Wh- interrogative', true],
                    ['Yes/No interrogative', false],
                ],
            ],

            // Unit Knowledge & Poetic Devices Checks (Q29-Q42)
            [
                'name' => 'In "Vitamin-M", why does Ravi\'s mother wish for a fictional memory pill called "Vitamin-M"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'She worries about Grandpa\'s forgetfulness and safety whenever he goes out alone.',
                'options' => [
                    ['Because she worries about Grandpa\'s forgetfulness and safety', true],
                    ['Because she wants to open a pharmacy shop', false],
                    ['Because Ravi keeps forgetting his chess rules', false],
                    ['Because Grandpa asked for sweet medicine', false],
                ],
            ],
            [
                'name' => 'Despite forgetting everyday names or details, what does Grandpa remember remarkably well in "Vitamin-M"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Grandpa remembers thousands of historic chess games and famous players like Karpov and Bobby Fischer.',
                'options' => [
                    ['Thousands of historic chess games and players like Karpov and Bobby Fischer', true],
                    ['His bank PIN and shopping receipts', false],
                    ['Every train timetable in the country', false],
                    ['All birthdays of his neighbours', false],
                ],
            ],
            [
                'name' => 'Why does Grandpa give gifts to everyone—including Ravi, his mother, and his father—on his own birthday?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'He does so to show generosity and affection, lovingly treating his grown children as his "babies".',
                'options' => [
                    ['To show generosity and affection, treating his grown children as his "babies"', true],
                    ['Because he forgot whose birthday it was', false],
                    ['Because he wanted to empty his closet', false],
                    ['Because his friends told him to', false],
                ],
            ],
            [
                'name' => 'What gift does Grandpa give Ravi, and what does it hint at?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Grandpa gives Ravi a book of detective stories, playfully hinting that he noticed Ravi following him.',
                'options' => [
                    ['A book of detective stories, hinting that Grandpa noticed Ravi following him', true],
                    ['A brand-new bicycle for racing', false],
                    ['A wooden chessboard with silver pieces', false],
                    ['A pair of sunglasses for summer', false],
                ],
            ],
            [
                'name' => 'In "The Lost Child", what does the child cry for once separated from his parents in the fair?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Once separated, the child cries only for his mother and father, rejecting sweets, garlands, balloons, and rides.',
                'options' => [
                    ['Only his mother and father, rejecting sweets, garlands, balloons, and rides', true],
                    ['Only colourful balloons and sweet burfi', false],
                    ['A ride on the roundabout', false],
                    ['A flute played by the snake charmer', false],
                ],
            ],
            [
                'name' => 'Who is the poet of "I Cannot Remember My Mother"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Rabindranath Tagore wrote the poignant poem "I Cannot Remember My Mother".',
                'options' => [
                    ['Rabindranath Tagore', true],
                    ['Mulk Raj Anand', false],
                    ['Subramania Bharati', false],
                    ['Maya Anthony', false],
                ],
            ],
            [
                'name' => 'What is a "refrain" in poetry, and which line acts as the refrain in Tagore\'s poem?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'A refrain is a repeated line or group of lines; in Tagore\'s poem, "I cannot remember my mother" is the refrain.',
                'options' => [
                    ['A repeated line or group of lines; "I cannot remember my mother"', true],
                    ['A rhyming couplet at the end; "Shades of green"', false],
                    ['A list of adjectives; "Bright clay whistles"', false],
                    ['A sudden exclamation; "Phew!"', false],
                ],
            ],
            [
                'name' => 'Which flower and temple ritual remind the poet of his mother in the second stanza of "I Cannot Remember My Mother"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'The scent of shiuli flowers and the scent of the morning service in the temple remind him of her.',
                'options' => [
                    ['Shiuli flowers and the scent of the morning service', true],
                    ['Red roses and evening bells', false],
                    ['Marigolds and afternoon fireworks', false],
                    ['Jasmine garlands and drumbeats', false],
                ],
            ],
            [
                'name' => 'What does "shuddered" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Shuddered" means trembled or shook suddenly from fear, cold, disgust, or distress.',
                'options' => [
                    ['Trembled or shook from fear, disgust, or distress', true],
                    ['Laughed loudly in joy', false],
                    ['Walked briskly and happily', false],
                    ['Whispered softly', false],
                ],
            ],
            [
                'name' => 'What does "forbid" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Forbid" means to command or order someone not to do something.',
                'options' => [
                    ['To command not to do something', true],
                    ['To allow freely', false],
                    ['To forget quickly', false],
                    ['To encourage warmly', false],
                ],
            ],
            [
                'name' => 'What does "frantic" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Frantic" means wildly anxious, hurried, or distraught with fear.',
                'options' => [
                    ['Wildly anxious, hurried, or frightened', true],
                    ['Calm and sleepy', false],
                    ['Slow and patient', false],
                    ['Cheerful and relaxed', false],
                ],
            ],
            [
                'name' => 'What does "hover" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Hover" means to linger or remain near a place, or stay suspended/floating in the air.',
                'options' => [
                    ['To linger or remain near a place or float gently', true],
                    ['To sink rapidly underwater', false],
                    ['To sprint down a track', false],
                    ['To lock a door tightly', false],
                ],
            ],
            [
                'name' => 'What does "cradle" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'A "cradle" is a small bed or rocking bed for a baby.',
                'options' => [
                    ['A small bed or rocking bed for a baby', true],
                    ['A tall wooden bookshelf', false],
                    ['A brass kitchen vessel', false],
                    ['A stone garden bench', false],
                ],
            ],
            [
                'name' => 'What does "gaze" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Gaze" means to look steadily and intently at something for a long time.',
                'options' => [
                    ['To look steadily and intently for a long time', true],
                    ['To glance away quickly', false],
                    ['To close one\'s eyes tightly', false],
                    ['To listen carefully', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'School Magazine Article: Which option best fits the opening and structure of "Our Inspiring Elderly"?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Article, Diary, Movement/Sound Verbs, Sensory Words, Prepositions, Speech & Empathy)',
                'solution' => 'A well-structured magazine article includes a clear title, byline, warm introduction, inspiring examples, and thoughtful conclusion.',
                'options' => [
                    ['Our Inspiring Elderly | By Kiran, Grade 9 — Older family members carry lifetimes of patience and quiet wisdom that guide us through daily challenges.', true],
                    ['Dear Diary, I watched sparrows today.', false],
                    ['To The Editor, Please fix the street lights.', false],
                    ['Grandfather, chair, stick, notebook.', false],
                ],
            ],
            [
                'name' => 'Sensory Diary Entry: Which option best describes a scenic trip appealing to sight, sound, smell, and touch?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Article, Diary, Movement/Sound Verbs, Sensory Words, Prepositions, Speech & Empathy)',
                'solution' => 'A vivid sensory diary entry includes day/date/time, first-person voice, sensory details, and personal reflection.',
                'options' => [
                    ['Sunday, 14 Dec | 8:00 PM — Dear Diary, Cool breeze brushed my face as waves boomed softly, wet sand felt smooth, and jasmine aroma filled the dusk.', true],
                    ['We went on a trip and came home at night.', false],
                    ['NOTICE: All students must attend assembly.', false],
                    ['Sight, sound, smell, touch.', false],
                ],
            ],
            [
                'name' => 'Movement & Sound Verbs: Which option accurately uses movement or sound verbs from Unit 4?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Article, Diary, Movement/Sound Verbs, Sensory Words, Prepositions, Speech & Empathy)',
                'solution' => '"Sprinting", "zigzagging", and "boomed" are all used naturally and accurately.',
                'options' => [
                    ['The children went sprinting across the field, zigzagging past benches while distant thunder boomed above.', true],
                    ['The quiet sparrow boomed loudly in silence.', false],
                    ['He went snoring quickly across the garden path.', false],
                    ['The chilled aroma sprinted over the chair.', false],
                ],
            ],
            [
                'name' => 'Sensory Words in Sentences: Which option clearly uses visual, auditory, olfactory, or tactile sensory words?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Article, Diary, Movement/Sound Verbs, Sensory Words, Prepositions, Speech & Empathy)',
                'solution' => '"Crimson", "rustle", "fragrant", and "smooth" appeal clearly to sight, sound, smell, and touch.',
                'options' => [
                    ['Crimson petals fell with a soft rustle as fragrant tea warmed our hands inside smooth clay cups.', true],
                    ['The smooth aroma sounded crimson in the quiet room.', false],
                    ['She heard a fragrant colour on the wooden stick.', false],
                    ['Prepositions show place and direction.', false],
                ],
            ],
            [
                'name' => 'Prepositions of Place & Direction: Which option accurately uses prepositions (across, behind, beside, into) to describe a scene?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Article, Diary, Movement/Sound Verbs, Sensory Words, Prepositions, Speech & Empathy)',
                'solution' => '"Across the courtyard", "behind the neem tree", "beside the path", and "into the sky" are all accurate.',
                'options' => [
                    ['We walked across the courtyard, paused beside the stone bench, and gazed into the clear morning sky.', true],
                    ['We walked under the sky into the bench.', false],
                    ['Ravi hid across a large bush among the chair.', false],
                    ['Grandpa sat behind the notebook over his stick.', false],
                ],
            ],
            [
                'name' => 'Direct to Indirect Speech: Which option accurately converts a Yes/No question and a Wh- question into indirect speech?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Article, Diary, Movement/Sound Verbs, Sensory Words, Prepositions, Speech & Empathy)',
                'solution' => 'Yes/No questions use "if/whether" with backshifted tense, and Wh- questions keep statement word order.',
                'options' => [
                    ['Meera asked if I had visited the fair. The teacher asked where we had placed the notebooks.', true],
                    ['Meera asked if did I visit the fair.', false],
                    ['The teacher asked where did we place the notebooks?', false],
                    ['Meera told that I visited the fair yesterday.', false],
                ],
            ],
            [
                'name' => 'Symbolism & Memory: Which option best explains how a scent, song, flower, or sky can evoke cherished memories of a loved one?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Article, Diary, Movement/Sound Verbs, Sensory Words, Prepositions, Speech & Empathy)',
                'solution' => 'Familiar sensory impressions—like shiuli flowers or an evening tune—connect deeply with emotion and recall loved ones warmly.',
                'options' => [
                    ['A familiar scent, gentle song, or morning sky carries emotional echoes of moments shared together, keeping a loved one\'s warmth alive in memory.', true],
                    ['Flowers and skies have no connection to human feelings.', false],
                    ['Only photographs can ever remind us of family members.', false],
                    ['Sensory details make memories fade faster.', false],
                ],
            ],
            [
                'name' => 'Empathy Across Generations: Which option best reflects on how patience, respect, and listening strengthen family bonds?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Article, Diary, Movement/Sound Verbs, Sensory Words, Prepositions, Speech & Empathy)',
                'solution' => 'Listening patiently and showing respect helps younger and older generations learn from each other and stay closely bonded.',
                'options' => [
                    ['When younger members listen with patience and respect, elders feel valued, and shared stories bridge generations with warmth and understanding.', true],
                    ['Younger and older family members have nothing to learn from each other.', false],
                    ['Impatience helps solve misunderstandings quickly.', false],
                    ['Textbooks always replace the wisdom of elders.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Bonds and Memories, Assessment',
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
