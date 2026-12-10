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

class Class9Chapter4BondsAndMemoriesAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Bonds and Memories, Assessment-1") under CBSE/NCERT -> Class 9 -> English -> Chapter 4: Bonds and Memories.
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
            .'In an old house with tall wooden windows, Meera loved helping her grandmother sort dried herbs and folded letters kept inside a cedar box. '
            .'Whenever the afternoon breeze stirred the curtains, the room filled with the mild scent of dried lavender and old paper. '
            .'Through those quiet hours, Meera learned how small everyday routines keep family history alive.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'Walking home from school along the canal path, Kabir stopped to watch dragonflies skimming above the water and boats gliding past the stone steps. '
            .'Though the bright afternoon sun tempted him to linger, he remembered his promise to reach home before dusk. '
            .'Reaching the gate on time made him feel both responsible and cheerful.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Where did Meera help her grandmother, and what did they sort?',
                'description' => $passage1,
                'solution' => 'In an old house with tall wooden windows, they sorted dried herbs and folded letters.',
                'options' => [
                    ['In an old house with tall wooden windows; dried herbs and folded letters', true],
                    ['In a busy town library; new science textbooks', false],
                    ['In a courtyard shed; clay pots and bamboo sticks', false],
                    ['At a village fair; bright clay whistles and balloons', false],
                ],
            ],
            [
                'name' => 'What filled the room when the afternoon breeze stirred the curtains?',
                'description' => $passage1,
                'solution' => 'The room filled with the mild scent of dried lavender and old paper.',
                'options' => [
                    ['The mild scent of dried lavender and old paper', true],
                    ['The smell of roasted coffee and wet paint', false],
                    ['Thick smoke from a nearby chimney', false],
                    ['Loud street noises and traffic horns', false],
                ],
            ],
            [
                'name' => 'What lesson did Meera learn during those quiet hours?',
                'description' => $passage1,
                'solution' => 'Meera learned how small everyday routines keep family history alive.',
                'options' => [
                    ['How small everyday routines keep family history alive', true],
                    ['That old letters should be thrown away quickly', false],
                    ['That wooden windows should always stay shut', false],
                    ['That herbs only grow inside cedar boxes', false],
                ],
            ],
            [
                'name' => 'Where were the dried herbs and folded letters kept?',
                'description' => $passage1,
                'solution' => 'They were kept inside a cedar box.',
                'options' => [
                    ['Inside a cedar box', true],
                    ['Under a stone garden bench', false],
                    ['Inside a brass kitchen pot', false],
                    ['On top of a bookshelf in school', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Meera loved helping her grandmother sort dried herbs and folded _______ kept inside a cedar box.',
                'description' => $passage1,
                'solution' => 'The passage states: "sort dried herbs and folded letters kept inside a cedar box."',
                'options' => [
                    ['letters', true],
                    ['newspapers', false],
                    ['handkerchiefs', false],
                    ['photographs', false],
                ],
            ],
            [
                'name' => 'True or False: The afternoon breeze brought the smell of roasted coffee and wet paint into the room.',
                'description' => $passage1,
                'solution' => 'False. It filled the room with the mild scent of dried lavender and old paper.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'Where was Kabir walking, and what did he stop to watch?',
                'description' => $passage2,
                'solution' => 'Walking home along the canal path, he stopped to watch dragonflies skimming above the water and boats gliding past.',
                'options' => [
                    ['Along the canal path; dragonflies skimming above water and boats gliding past', true],
                    ['Across a desert trail; camels resting under palm trees', false],
                    ['Through a snowy valley; mountain goats leaping on rocks', false],
                    ['Around a school track; runners sprinting toward the finish', false],
                ],
            ],
            [
                'name' => 'What tempted Kabir to linger along the canal path?',
                'description' => $passage2,
                'solution' => 'The bright afternoon sun tempted him to linger.',
                'options' => [
                    ['The bright afternoon sun', true],
                    ['A sudden monsoon downpour', false],
                    ['A stall selling sugar toys', false],
                    ['A friend asking to play chess', false],
                ],
            ],
            [
                'name' => 'What promise did Kabir remember before heading on?',
                'description' => $passage2,
                'solution' => 'He remembered his promise to reach home before dusk.',
                'options' => [
                    ['His promise to reach home before dusk', true],
                    ['His promise to bring clay whistles for dinner', false],
                    ['His promise to finish a painting at midnight', false],
                    ['His promise to stay by the canal until dark', false],
                ],
            ],
            [
                'name' => 'How did Kabir feel after reaching the gate on time?',
                'description' => $passage2,
                'solution' => 'Reaching the gate on time made him feel both responsible and cheerful.',
                'options' => [
                    ['Both responsible and cheerful', true],
                    ['Tired and disappointed', false],
                    ['Angry and hurried', false],
                    ['Bored and sleepy', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What is the main idea of this passage?',
                'description' => $passage2,
                'solution' => 'Enjoying simple outdoor sights while keeping one\'s promise brings a sense of responsibility and joy.',
                'options' => [
                    ['Enjoying simple outdoor sights while keeping one\'s promise brings responsibility and joy', true],
                    ['Walking along a canal path is impossible in the afternoon', false],
                    ['Kabir forgot his promise and arrived late at night', false],
                    ['Dragonflies never fly near stone steps', false],
                ],
            ],
            [
                'name' => 'True or False: Kabir watched dragonflies skimming above the water along the canal path.',
                'description' => $passage2,
                'solution' => 'True. The passage states he stopped to watch dragonflies skimming above the water.',
                'options' => [
                    ['True', true],
                    ['False', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (Q13-Q42)
            [
                'name' => 'Match "poky" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, SENSORY WORDS & MOVEMENT/SOUND VERBS',
                'solution' => '"Poky" (or pokey) means small, cramped, and narrow.',
                'options' => [
                    ['small, cramped, and narrow', true],
                    ['wide and spacious', false],
                    ['bright and sunny', false],
                    ['tall and grand', false],
                ],
            ],
            [
                'name' => 'Match "winced" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, SENSORY WORDS & MOVEMENT/SOUND VERBS',
                'solution' => '"Winced" means made a slight involuntary grimace showing embarrassment, pain, or flinching.',
                'options' => [
                    ['showed embarrassment, pain, or flinching', true],
                    ['cheered loudly in excitement', false],
                    ['laughed without stopping', false],
                    ['walked proudly across a stage', false],
                ],
            ],
            [
                'name' => 'Match "solemnly" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, SENSORY WORDS & MOVEMENT/SOUND VERBS',
                'solution' => '"Solemnly" means in a formal, dignified, serious, and grave manner.',
                'options' => [
                    ['seriously and gravely', true],
                    ['playfully and jokingly', false],
                    ['carelessly and hastily', false],
                    ['noisily and cheerfully', false],
                ],
            ],
            [
                'name' => 'Give a synonym for "dilemma":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, SENSORY WORDS & MOVEMENT/SOUND VERBS',
                'solution' => '"Predicament" means a difficult, unpleasant, or perplexing situation, just like "dilemma".',
                'options' => [
                    ['predicament', true],
                    ['agreement', false],
                    ['certainty', false],
                    ['delight', false],
                ],
            ],
            [
                'name' => 'Classify "zigzagging" as a Movement Word or Sound Word:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, SENSORY WORDS & MOVEMENT/SOUND VERBS',
                'solution' => '"Zigzagging" describes moving in sharp turns from side to side, so it is a Movement Word.',
                'options' => [
                    ['Movement Word', true],
                    ['Sound Word', false],
                ],
            ],
            [
                'name' => 'Classify "shrieks" as a Movement Word or Sound Word:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, SENSORY WORDS & MOVEMENT/SOUND VERBS',
                'solution' => '"Shrieks" describes high-pitched piercing cries, so it is a Sound Word.',
                'options' => [
                    ['Sound Word', true],
                    ['Movement Word', false],
                ],
            ],
            [
                'name' => 'Classify "glowing" as a Visual or Auditory sensory word:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, SENSORY WORDS & MOVEMENT/SOUND VERBS',
                'solution' => '"Glowing" describes shining light seen with the eyes, so it is a Visual sensory word.',
                'options' => [
                    ['Visual', true],
                    ['Auditory', false],
                ],
            ],
            [
                'name' => 'Classify "deafening" as a Visual or Auditory sensory word:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, SENSORY WORDS & MOVEMENT/SOUND VERBS',
                'solution' => '"Deafening" describes an extremely loud noise heard by the ears, so it is an Auditory sensory word.',
                'options' => [
                    ['Auditory', true],
                    ['Visual', false],
                ],
            ],

            // Prepositions & Direct / Indirect Speech (Q21-Q28)
            [
                'name' => 'Choose the suitable preposition (over / through): They crossed the small bridge _______ the stream.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PREPOSITIONS & DIRECT / INDIRECT SPEECH',
                'solution' => 'A bridge passes "over" a stream.',
                'options' => [
                    ['over', true],
                    ['through', false],
                    ['under', false],
                    ['into', false],
                ],
            ],
            [
                'name' => 'Choose the suitable preposition (in / at): Grandpa sat peacefully _______ the garden bench.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PREPOSITIONS & DIRECT / INDIRECT SPEECH',
                'solution' => 'We sit "on" or "at" a bench; between (in / at), "at" fits sitting at the garden bench.',
                'options' => [
                    ['at', true],
                    ['in', false],
                    ['into', false],
                    ['through', false],
                ],
            ],
            [
                'name' => 'Choose the suitable preposition (towards / against): The path led _______ the quiet riverbank.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PREPOSITIONS & DIRECT / INDIRECT SPEECH',
                'solution' => '"Towards" indicates direction moving in the direction of the riverbank.',
                'options' => [
                    ['towards', true],
                    ['against', false],
                    ['between', false],
                    ['under', false],
                ],
            ],
            [
                'name' => 'Choose the suitable preposition (among / between): The cottage stood _______ tall trees.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PREPOSITIONS & DIRECT / INDIRECT SPEECH',
                'solution' => '"Among" is used when surrounded by more than two items ("tall trees").',
                'options' => [
                    ['among', true],
                    ['between', false],
                    ['across', false],
                    ['onto', false],
                ],
            ],
            [
                'name' => 'Convert this Yes/No question into Indirect Speech: The child asked, "Are you playing hide and seek?"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PREPOSITIONS & DIRECT / INDIRECT SPEECH',
                'solution' => 'Present Continuous ("Are you playing") shifts to Past Continuous ("they were playing") after "if".',
                'options' => [
                    ['The child asked if they were playing hide and seek.', true],
                    ['The child asked if were they playing hide and seek.', false],
                    ['The child asked that are they playing hide and seek.', false],
                    ['The child told if they playing hide and seek.', false],
                ],
            ],
            [
                'name' => 'Convert this Wh- question into Indirect Speech: The lady asked, "Who are you?"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PREPOSITIONS & DIRECT / INDIRECT SPEECH',
                'solution' => 'In indirect speech, the Wh- question uses statement word order and past tense: "The lady asked who I was" (or "who he/she was").',
                'options' => [
                    ['The lady asked who I was.', true],
                    ['The lady asked who was I?', false],
                    ['The lady asked that who am I.', false],
                    ['The lady told who I am.', false],
                ],
            ],
            [
                'name' => 'Identify the type of question: "Shall we play chess?"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PREPOSITIONS & DIRECT / INDIRECT SPEECH',
                'solution' => '"Shall we play chess?" invites a Yes or No answer, so it is a Yes/No interrogative.',
                'options' => [
                    ['Yes/No interrogative', true],
                    ['Wh- interrogative', false],
                ],
            ],
            [
                'name' => 'Identify the type of question: "What did you both do?"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PREPOSITIONS & DIRECT / INDIRECT SPEECH',
                'solution' => '"What did you both do?" starts with a Wh- word and expects a specific answer, so it is a Wh- interrogative.',
                'options' => [
                    ['Wh- interrogative', true],
                    ['Yes/No interrogative', false],
                ],
            ],

            // Unit Knowledge & Poetic Devices Checks (Q29-Q42)
            [
                'name' => 'In "Vitamin-M", why did Vidya bring Grandpa to live with them in the city?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Vidya brought Grandpa to live with them because he had become too old to live alone after falling in the garden at night.',
                'options' => [
                    ['Because he had become too old to live alone after falling in the garden at night', true],
                    ['Because he wanted to work in a city office', false],
                    ['Because he sold his village house to travel abroad', false],
                    ['Because Ravi needed a new bicycle', false],
                ],
            ],
            [
                'name' => 'Whose yellow cap with a coffee stain did Ravi spot on the bus, and why was a stranger wearing it?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'It was Grandpa\'s yellow cap; Grandpa had generously given it to the stranger on a hot day.',
                'options' => [
                    ['Grandpa\'s cap; Grandpa had generously given it to the stranger on a hot day', true],
                    ['Ravi\'s cap; a thief had stolen it from school', false],
                    ['Father\'s cap; it blew out of a train window', false],
                    ['The bus driver\'s cap; he bought it at a fair', false],
                ],
            ],
            [
                'name' => 'How did Ravi feel when he first came home and heard Grandpa snoring peacefully?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Ravi felt relieved, affectionate, and warm toward his grandfather.',
                'options' => [
                    ['Relieved, affectionate, and warm toward his grandfather', true],
                    ['Angry and annoyed at the noise', false],
                    ['Frightened and ready to run outside', false],
                    ['Disappointed that Grandpa was awake', false],
                ],
            ],
            [
                'name' => 'How does Grandpa playfully turn the table on Ravi\'s mother at the end of "Vitamin-M"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Grandpa playfully points out that she forgot his own birthday gift while questioning Ravi\'s gift.',
                'options' => [
                    ['By pointing out that she forgot his own birthday gift while questioning Ravi\'s gift', true],
                    ['By hiding all the calendars in the house', false],
                    ['By refusing to play chess with Ravi', false],
                    ['By packing his bags to leave the city', false],
                ],
            ],
            [
                'name' => 'In "The Lost Child", what happens to the child\'s attraction to toys, sweets, balloons, and rides once he is lost?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'All attractions lose their appeal because he only wants his mother and father.',
                'options' => [
                    ['All attractions lose their appeal because he only wants his parents', true],
                    ['He buys everything with coins from his pocket', false],
                    ['He forgets his parents and rides the roundabout', false],
                    ['He asks for more garlands and burfi', false],
                ],
            ],
            [
                'name' => 'In "I Cannot Remember My Mother", when does the poet sense a tune hovering over his playthings?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Sometimes in the midst of his play, a tune hovers over his playthings, reminding him of the song she hummed while rocking his cradle.',
                'options' => [
                    ['Sometimes in the midst of his play, recalling the song she hummed while rocking his cradle', true],
                    ['Every midnight during heavy thunderstorms', false],
                    ['Only when visiting a crowded village fair', false],
                    ['While walking to school along a canal', false],
                ],
            ],
            [
                'name' => 'In the third stanza of "I Cannot Remember My Mother", where does the poet look, and what does he feel?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'He looks into the blue of the distant sky from his bedroom window and feels the stillness of his mother\'s gaze spread across it.',
                'options' => [
                    ['Into the blue of the distant sky from his bedroom window, feeling the stillness of his mother\'s gaze', true],
                    ['Into a silver mirror on the verandah wall', false],
                    ['Into a cedar box filled with dried herbs', false],
                    ['Down at a chessboard on the floor', false],
                ],
            ],
            [
                'name' => 'What is "symbolism" in literature?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Symbolism uses a tangible object, scene, or phenomenon to represent a deeper emotional or abstract meaning.',
                'options' => [
                    ['Using a tangible object, scene, or phenomenon to represent a deeper emotional or abstract meaning', true],
                    ['Listing only historical dates in order', false],
                    ['Writing a formal notice for a school board', false],
                    ['Repeating the exact same rhyme at every line', false],
                ],
            ],
            [
                'name' => 'What does "bustle" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Bustle" means busy, energetic activity or noisy movement.',
                'options' => [
                    ['Busy, energetic activity or movement', true],
                    ['Total stillness and silence', false],
                    ['A quiet afternoon nap', false],
                    ['A narrow wooden window', false],
                ],
            ],
            [
                'name' => 'What does "creases" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Creases" means lines, folds, or wrinkles on cloth, paper, or skin.',
                'options' => [
                    ['Lines, folds, or wrinkles', true],
                    ['Smooth, flat surfaces', false],
                    ['Bright morning beams', false],
                    ['Loud cries of surprise', false],
                ],
            ],
            [
                'name' => 'What does "trailing" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Trailing" means following behind or tracking someone or something.',
                'options' => [
                    ['Following or tracking someone or something', true],
                    ['Leading a noisy parade', false],
                    ['Sprinting far ahead', false],
                    ['Flying high in the sky', false],
                ],
            ],
            [
                'name' => 'What does "countered" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Countered" means replied to an argument, remark, or move with an opposing point.',
                'options' => [
                    ['Replied to an argument or remark', true],
                    ['Remained completely silent', false],
                    ['Agreed without thinking', false],
                    ['Walked out of the room', false],
                ],
            ],
            [
                'name' => 'What does "flushed" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Flushed" means became red in the face from emotion, heat, or embarrassment.',
                'options' => [
                    ['Became red in the face from emotion, heat, or embarrassment', true],
                    ['Turned completely pale and cold', false],
                    ['Fell fast asleep', false],
                    ['Spoke in a flat whisper', false],
                ],
            ],
            [
                'name' => 'What does "stricken" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Stricken" means severely affected by a strong or unpleasant feeling, grief, or trouble.',
                'options' => [
                    ['Severely affected by a strong or unpleasant feeling', true],
                    ['Completely untouched and calm', false],
                    ['Filled with playful laughter', false],
                    ['Moving swiftly and lightly', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'School Magazine Article: Which option follows the four-paragraph structure for "Our Inspiring Elderly"?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Article, Diary, Verbs, Sensory Words, Prepositions, Speech & Caring)',
                'solution' => 'A strong magazine article includes title, byline, introduction, examples/lessons, overcoming challenges, and conclusion.',
                'options' => [
                    ['Our Inspiring Elderly | By Meera, Grade 9 — Elders teach us patience and humour. Even when health slows their steps, their stories inspire resilience.', true],
                    ['Dear Diary, I sorted dried lavender today.', false],
                    ['To The Principal, Grant me leave for one day.', false],
                    ['Lavender, cedar, canal, dragonflies.', false],
                ],
            ],
            [
                'name' => 'Sensory Diary Entry: Which option weaves sights, sounds, smells, and textures into a first-person outing entry?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Article, Diary, Verbs, Sensory Words, Prepositions, Speech & Caring)',
                'solution' => 'A sensory diary entry includes day/date/time, first-person voice, vivid multi-sensory details, and personal reflection.',
                'options' => [
                    ['Saturday, 15 Dec | 7:30 PM — Dear Diary, Along the canal, golden light danced on cool water, reeds rustled, and earthy breeze felt soothing.', true],
                    ['I walked home from school on Saturday.', false],
                    ['NOTICE: Keep the canal path clean.', false],
                    ['Visual, auditory, olfactory, tactile.', false],
                ],
            ],
            [
                'name' => 'Movement & Sound Verbs: Which option uses movement or sound verbs (darted, crawled, thudded, boomed) accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Article, Diary, Verbs, Sensory Words, Prepositions, Speech & Caring)',
                'solution' => '"Darted", "thudded", and "boomed" describe clear motion and sound naturally.',
                'options' => [
                    ['Dragonflies darted over the canal while a wooden crate thudded on the jetty and distant thunder boomed.', true],
                    ['The quiet letter boomed loudly inside the cedar box.', false],
                    ['Grandpa darted snoring peacefully on the bench.', false],
                    ['The lavender scent thudded across the room.', false],
                ],
            ],
            [
                'name' => 'Sensory Words in Sentences: Which option uses sensory words across different senses accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Article, Diary, Verbs, Sensory Words, Prepositions, Speech & Caring)',
                'solution' => '"Vibrant", "hiss", "scent", and "rough" appeal cleanly to sight, sound, smell, and touch.',
                'options' => [
                    ['Vibrant flowers lined the path where the rough bark met a soft breeze, carrying the sweet scent of lavender and a gentle hiss of leaves.', true],
                    ['The rough scent sounded vibrant and loud.', false],
                    ['She tasted the deafening colour of the canal.', false],
                    ['Prepositions show direction.', false],
                ],
            ],
            [
                'name' => 'Prepositions in Context: Which option uses prepositions (through, beside, among, over, towards) accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Article, Diary, Verbs, Sensory Words, Prepositions, Speech & Caring)',
                'solution' => '"Over the stream", "among tall trees", and "towards the gate" are all used accurately.',
                'options' => [
                    ['Kabir walked over the small bridge, strolled among tall trees, and hurried towards the garden gate before dusk.', true],
                    ['Kabir walked against the bridge between the tree.', false],
                    ['The cottage stood over a single bench.', false],
                    ['She sorted letters into the ceiling.', false],
                ],
            ],
            [
                'name' => 'Direct to Indirect Speech: Which option accurately transforms direct questions into indirect speech?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Article, Diary, Verbs, Sensory Words, Prepositions, Speech & Caring)',
                'solution' => 'Both Yes/No and Wh- questions shift to statement word order with backshifted tenses and updated pronouns.',
                'options' => [
                    ['Grandmother asked what Meera had found in the box. Kabir asked if the boats had passed the bridge.', true],
                    ['Grandmother asked what did Meera find in the box?', false],
                    ['Kabir asked if did the boats pass the bridge.', false],
                    ['Grandmother told that what Meera found.', false],
                ],
            ],
            [
                'name' => 'Memory & Nature Imagery: Which option connects natural sights, morning light, or gentle sounds with warm childhood memories?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Article, Diary, Verbs, Sensory Words, Prepositions, Speech & Caring)',
                'solution' => 'Sensory impressions in nature—such as morning sunlight, water, or birdsong—gently recall cherished childhood moments.',
                'options' => [
                    ['Soft morning light on courtyard leaves and the gentle hum of a familiar tune instantly bring back the warmth of childhood afternoons.', true],
                    ['Childhood memories disappear completely whenever sunlight shines.', false],
                    ['Nature sights have nothing to do with human feelings.', false],
                    ['Only heavy textbooks preserve warm memories.', false],
                ],
            ],
            [
                'name' => 'Growing Up & Caring: Which option shares what young people learn about responsibility, humour, and care from spending time with elders?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Article, Diary, Verbs, Sensory Words, Prepositions, Speech & Caring)',
                'solution' => 'Spending time with elders teaches patience, cheerful humour during challenges, and thoughtful responsibility toward family.',
                'options' => [
                    ['Spending time with elders teaches young people to keep promises with responsibility, face forgetfulness with gentle humour, and care with patience.', true],
                    ['Elders only tell stories that have no connection to daily life.', false],
                    ['Young people learn responsibility best by ignoring family routines.', false],
                    ['Humour has no place in caring for older family members.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Bonds and Memories, Assessment-1',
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
