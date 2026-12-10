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

class Class8Chapter3MysteryAndMagicSeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Mystery and Magic, Assessment") under CBSE/NCERT -> Class 8 -> English -> Chapter 3: Mystery and Magic.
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
            ['name' => 'Class 8', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(
            ['name' => 'English', 'syllabus_id' => $syllabus->id]
        );
        $chapter = Chapter::firstOrCreate(
            [
                'name' => 'Chapter 3: Mystery and Magic',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'During a school science fair, a locked display box containing a small brass compass suddenly went missing just before judges arrived. '
            .'Instead of panicking, Rohan checked the nearby table where a tray of magnets had been placed earlier and noticed faint scratch marks leading toward a stack of notebooks. '
            .'He soon found the compass hidden inside an empty hollow book, allowing the display to be set up right on time.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'High on a rocky plateau, a mountain spring feeds a clear pool surrounded by moss-covered boulders and wild ferns. '
            .'Even during dry spells, cool water seeps gently through layers of stone, keeping the pool refreshing for birds and small animals. '
            .'Visitors who walk quietly along the ridge often spot bright dragonflies skimming above the surface.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'What item went missing from the display box before the judges arrived?',
                'description' => $passage1,
                'solution' => 'A small brass compass went missing from the locked display box.',
                'options' => [
                    ['A small brass compass', true],
                    ['A tray of silver coins', false],
                    ['A stack of notebooks', false],
                    ['A wooden telescope', false],
                ],
            ],
            [
                'name' => 'What clues did Rohan notice near the table?',
                'description' => $passage1,
                'solution' => 'Rohan noticed faint scratch marks leading toward a stack of notebooks.',
                'options' => [
                    ['Faint scratch marks leading toward a stack of notebooks', true],
                    ['Muddy footprints near the auditorium door', false],
                    ['A torn piece of red ribbon on the floor', false],
                    ['Spilled paint beside a science poster', false],
                ],
            ],
            [
                'name' => 'Where did Rohan find the missing item?',
                'description' => $passage1,
                'solution' => 'He found the compass hidden inside an empty hollow book.',
                'options' => [
                    ['Inside an empty hollow book', true],
                    ['Underneath a tray of magnets', false],
                    ['Inside a locked desk drawer', false],
                    ['Outside near the school gate', false],
                ],
            ],
            [
                'name' => 'How did Rohan\'s observation help the team before the judging began?',
                'description' => $passage1,
                'solution' => 'Finding the compass in time allowed the display to be set up right on time.',
                'options' => [
                    ['It allowed the display to be set up right on time', true],
                    ['It convinced the judges to cancel the science fair', false],
                    ['It helped the team build a brand-new compass', false],
                    ['It delayed the judging until the next morning', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Rohan noticed faint _______ marks leading toward a stack of notebooks.',
                'description' => $passage1,
                'solution' => 'The passage states: "noticed faint scratch marks leading toward a stack of notebooks."',
                'options' => [
                    ['scratch', true],
                    ['chalk', false],
                    ['water', false],
                    ['ink', false],
                ],
            ],
            [
                'name' => 'True or False: Rohan panicked and gave up looking for the missing compass.',
                'description' => $passage1,
                'solution' => 'False. Instead of panicking, Rohan checked the nearby table, followed the clues, and found the compass.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'Where is the clear pool located, and what surrounds it?',
                'description' => $passage2,
                'solution' => 'High on a rocky plateau, it is surrounded by moss-covered boulders and wild ferns.',
                'options' => [
                    ['High on a rocky plateau, surrounded by moss-covered boulders and wild ferns', true],
                    ['Inside a city park, surrounded by concrete tiles', false],
                    ['In a sandy desert, surrounded by tall cacti', false],
                    ['Beside a noisy highway, surrounded by brick walls', false],
                ],
            ],
            [
                'name' => 'How does the pool stay supplied with water even during dry spells?',
                'description' => $passage2,
                'solution' => 'Cool water seeps gently through layers of stone to keep the pool supplied.',
                'options' => [
                    ['Cool water seeps gently through layers of stone', true],
                    ['Volunteers carry buckets of water up the plateau', false],
                    ['Artificial pipes pump water from a town reservoir', false],
                    ['Snowstorms melt inside the pool every afternoon', false],
                ],
            ],
            [
                'name' => 'Which creatures benefit from the pool or are spotted near it?',
                'description' => $passage2,
                'solution' => 'Birds and small animals drink from it, and bright dragonflies skim above the surface.',
                'options' => [
                    ['Birds, small animals, and bright dragonflies', true],
                    ['Polar bears and penguins only', false],
                    ['Desert camels and scorpions only', false],
                    ['No living creatures visit the pool', false],
                ],
            ],
            [
                'name' => 'Why do visitors need to walk quietly along the ridge?',
                'description' => $passage2,
                'solution' => 'Walking quietly helps visitors spot bright dragonflies skimming above the surface without disturbing wildlife.',
                'options' => [
                    ['To avoid disturbing wildlife and spot bright dragonflies skimming above the water', true],
                    ['Because loud footsteps break the concrete tiles', false],
                    ['Because the plateau is an indoor library', false],
                    ['To keep the mountain spring from freezing', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What makes this natural spot remarkable in the passage?',
                'description' => $passage2,
                'solution' => 'Water continues seeping through stone even in dry weather, supporting local life.',
                'options' => [
                    ['Water continues seeping through stone even in dry weather, supporting local life', true],
                    ['It is an artificial swimming pool built with concrete tiles', false],
                    ['No living creatures ever visit the area', false],
                    ['The pool turns into solid glass every summer', false],
                ],
            ],
            [
                'name' => 'True or False: The water in the pool disappears completely during dry spells.',
                'description' => $passage2,
                'solution' => 'False. Even during dry spells, cool water seeps gently through layers of stone.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (Q13-Q42)
            [
                'name' => 'Rearrange the letters of "listen" to form an anagram:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ANAGRAMS, PHRASAL VERBS & WORD PAIRS',
                'solution' => '"Silent" uses the exact same letters as "listen" (s-i-l-e-n-t).',
                'options' => [
                    ['silent', true],
                    ['tinsel', false],
                    ['stencil', false],
                    ['signal', false],
                ],
            ],
            [
                'name' => 'Rearrange the letters of "heart" to form another English word:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ANAGRAMS, PHRASAL VERBS & WORD PAIRS',
                'solution' => '"Earth" is an anagram of "heart" (e-a-r-t-h).',
                'options' => [
                    ['earth', true],
                    ['theatre', false],
                    ['hearth', false],
                    ['heater', false],
                ],
            ],
            [
                'name' => 'Fill in the phrasal verb meaning wear clothes or a hat: She _______ her warm coat before stepping out.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ANAGRAMS, PHRASAL VERBS & WORD PAIRS',
                'solution' => '"Put on" means to dress oneself in clothing or accessories.',
                'options' => [
                    ['put on', true],
                    ['cooled down', false],
                    ['turned up', false],
                    ['gave away', false],
                ],
            ],
            [
                'name' => 'Fill in the phrasal verb meaning solve or understand a problem: It took him ten minutes to _______ the riddle.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ANAGRAMS, PHRASAL VERBS & WORD PAIRS',
                'solution' => '"Figure out" means to solve or understand something after thinking.',
                'options' => [
                    ['figure out', true],
                    ['got away with', false],
                    ['put on', false],
                    ['cooled down', false],
                ],
            ],
            [
                'name' => 'Choose the correct word pair (week / weak): After a long illness, he still felt a little _______.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ANAGRAMS, PHRASAL VERBS & WORD PAIRS',
                'solution' => '"Weak" means lacking physical strength, whereas "week" is seven days.',
                'options' => [
                    ['weak', true],
                    ['week', false],
                    ['wake', false],
                    ['wick', false],
                ],
            ],
            [
                'name' => 'Choose the correct word pair (peace / piece): Please pass me a _______ of chart paper.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ANAGRAMS, PHRASAL VERBS & WORD PAIRS',
                'solution' => '"Piece" means a portion or sheet of something, whereas "peace" means calm/harmony.',
                'options' => [
                    ['piece', true],
                    ['peace', false],
                    ['pace', false],
                    ['pease', false],
                ],
            ],
            [
                'name' => 'Choose the correct word pair (break / brake): Press the _______ gently when stopping on a slope.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ANAGRAMS, PHRASAL VERBS & WORD PAIRS',
                'solution' => '"Brake" is the device used to slow or stop a vehicle.',
                'options' => [
                    ['brake', true],
                    ['break', false],
                    ['brick', false],
                    ['brook', false],
                ],
            ],
            [
                'name' => 'Choose the correct word pair (dying / dyeing): She is _______ cotton cloth with natural indigo.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ANAGRAMS, PHRASAL VERBS & WORD PAIRS',
                'solution' => '"Dyeing" (from dye) means colouring fabric or hair.',
                'options' => [
                    ['dyeing', true],
                    ['dying', false],
                    ['drying', false],
                    ['digging', false],
                ],
            ],

            // Spoonerisms, Clauses, Reported Speech & Binomials (Q21-Q26)
            [
                'name' => 'Unscramble the spoonerism "wrong load" to its intended phrase:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SPOONERISMS, CLAUSES & REPORTED SPEECH',
                'solution' => 'Swapping the initial consonant sounds of "wrong load" gives "long road".',
                'options' => [
                    ['long road', true],
                    ['strong loan', false],
                    ['short toad', false],
                    ['bright coat', false],
                ],
            ],
            [
                'name' => 'Unscramble the spoonerism "round of mice" to its intended phrase:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SPOONERISMS, CLAUSES & REPORTED SPEECH',
                'solution' => 'Swapping the initial sounds of "round of mice" gives "mound of rice".',
                'options' => [
                    ['mound of rice', true],
                    ['sound of ice', false],
                    ['pound of spice', false],
                    ['cloud of dice', false],
                ],
            ],
            [
                'name' => 'Fill in the blank with the right connector: The detective spoke to the witness _______ had seen the van.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SPOONERISMS, CLAUSES & REPORTED SPEECH',
                'solution' => 'Use the relative pronoun "who" to refer to a person ("the witness").',
                'options' => [
                    ['who', true],
                    ['where', false],
                    ['when', false],
                    ['which', false],
                ],
            ],
            [
                'name' => 'Fill in the blank with the right connector: They visited the coastal village _______ bioluminescence glows at night.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SPOONERISMS, CLAUSES & REPORTED SPEECH',
                'solution' => 'Use "where" to refer to a place ("the coastal village").',
                'options' => [
                    ['where', true],
                    ['because', false],
                    ['though', false],
                    ['whom', false],
                ],
            ],
            [
                'name' => 'Change to reported speech: Rohan asked, "Why did you leave early?"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SPOONERISMS, CLAUSES & REPORTED SPEECH',
                'solution' => 'In reported speech, the Wh- question becomes statement word order and Simple Past shifts to Past Perfect: "Rohan asked why I/she had left early."',
                'options' => [
                    ['Rohan asked why I had left early.', true],
                    ['Rohan asked why did you leave early?', false],
                    ['Rohan asked that why I leave early.', false],
                    ['Rohan told why had I left early.', false],
                ],
            ],
            [
                'name' => 'Change to reported speech: Ananya asked, "Did you solve the puzzle?"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SPOONERISMS, CLAUSES & REPORTED SPEECH',
                'solution' => 'Yes/No questions use "if/whether" with statement word order and tense shift: "Ananya asked if I had solved the puzzle."',
                'options' => [
                    ['Ananya asked if I had solved the puzzle.', true],
                    ['Ananya asked did you solve the puzzle.', false],
                    ['Ananya asked that I solved the puzzle?', false],
                    ['Ananya said if I solving the puzzle.', false],
                ],
            ],

            // Participles, Gerunds, Sudden Reactions & Unit Knowledge Checks (Q27-Q42)
            [
                'name' => 'Identify "walking" in "Walking along the river bank calms the mind" as a Gerund or Participle:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PARTICIPLES, GERUNDS, REACTIONS & UNIT KNOWLEDGE',
                'solution' => '"Walking" acts as a noun (the subject of the verb "calms"), so it is a Gerund.',
                'options' => [
                    ['Gerund', true],
                    ['Participle', false],
                ],
            ],
            [
                'name' => 'Identify "falling" in "We watched the falling leaves drift across the path" as a Gerund or Participle:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PARTICIPLES, GERUNDS, REACTIONS & UNIT KNOWLEDGE',
                'solution' => '"Falling" describes the noun "leaves" like an adjective, so it is a Participle.',
                'options' => [
                    ['Participle', true],
                    ['Gerund', false],
                ],
            ],
            [
                'name' => 'Combine using a participle: Meera finished her homework. She went out to play.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PARTICIPLES, GERUNDS, REACTIONS & UNIT KNOWLEDGE',
                'solution' => '"Having finished her homework, Meera went out to play." uses a perfect participle phrase cleanly.',
                'options' => [
                    ['Having finished her homework, Meera went out to play.', true],
                    ['Meera went out to play and homework finished.', false],
                    ['Finishing her homework, the playground went out.', false],
                    ['Because she finished, to play went Meera.', false],
                ],
            ],
            [
                'name' => 'Match the sudden reaction "Phew!" with what it expresses:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PARTICIPLES, GERUNDS, REACTIONS & UNIT KNOWLEDGE',
                'solution' => '"Phew!" expresses relief after worry, effort, or heat.',
                'options' => [
                    ['Relief', true],
                    ['Sharp pain', false],
                    ['Anger', false],
                    ['Boredom', false],
                ],
            ],
            [
                'name' => 'Match the sudden reaction "Oops!" with what it expresses:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PARTICIPLES, GERUNDS, REACTIONS & UNIT KNOWLEDGE',
                'solution' => '"Oops!" is used when someone makes a small mistake or minor accident.',
                'options' => [
                    ['A small mistake', true],
                    ['Loud applause', false],
                    ['Deep sorrow', false],
                    ['Great victory', false],
                ],
            ],
            [
                'name' => 'Complete the binomial: odds and _______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PARTICIPLES, GERUNDS, REACTIONS & UNIT KNOWLEDGE',
                'solution' => 'The standard binomial pair is "odds and ends".',
                'options' => [
                    ['ends', true],
                    ['stones', false],
                    ['clouds', false],
                    ['rivers', false],
                ],
            ],
            [
                'name' => 'Complete the binomial: part and _______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PARTICIPLES, GERUNDS, REACTIONS & UNIT KNOWLEDGE',
                'solution' => 'The fixed binomial expression is "part and parcel", meaning an essential part.',
                'options' => [
                    ['parcel', true],
                    ['pencil', false],
                    ['paper', false],
                    ['pocket', false],
                ],
            ],
            [
                'name' => 'In "The Case of the Fifth Word", what is Encyclopedia Brown\'s real name?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PARTICIPLES, GERUNDS, REACTIONS & UNIT KNOWLEDGE',
                'solution' => 'Encyclopedia Brown\'s real first name is Leroy.',
                'options' => [
                    ['Leroy', true],
                    ['Daniel', false],
                    ['Rohan', false],
                    ['Arthur', false],
                ],
            ],
            [
                'name' => 'In "The Case of the Fifth Word", what did the four coded words on the calendar sheet stand for?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PARTICIPLES, GERUNDS, REACTIONS & UNIT KNOWLEDGE',
                'solution' => 'The coded words ("Nom", "Tears", "Weggs", "Fires") stood for days of the week (Sunday, Monday, Tuesday, Wednesday, etc. — calendar days).',
                'options' => [
                    ['Days of the week', true],
                    ['Months of the year', false],
                    ['Names of planets', false],
                    ['Types of spices', false],
                ],
            ],
            [
                'name' => 'In "The Magic Brush of Dreams", who gave Gopi the magic paintbrush and for whom was she told to paint?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PARTICIPLES, GERUNDS, REACTIONS & UNIT KNOWLEDGE',
                'solution' => 'An old man sitting on a stone gave Gopi the magic paintbrush and told her to paint only for the poor.',
                'options' => [
                    ['A man on a stone; only for the poor', true],
                    ['The Zamindar; only for himself', false],
                    ['A merchant; only for rich kings', false],
                    ['Her teacher; only for school fairs', false],
                ],
            ],
            [
                'name' => 'How did Gopi escape from the Zamindar\'s prison and stop her pursuers?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PARTICIPLES, GERUNDS, REACTIONS & UNIT KNOWLEDGE',
                'solution' => 'Gopi painted a winding road, a horse to ride away, and a wide river to block the Zamindar and his men.',
                'options' => [
                    ['By painting a winding road, a horse, and a wide river', true],
                    ['By flying away on a magic carpet', false],
                    ['By digging a tunnel with a wooden spoon', false],
                    ['By hiding inside a hollow tree trunk', false],
                ],
            ],
            [
                'name' => 'In "Spectacular Wonders", where is the Valley of Flowers located?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PARTICIPLES, GERUNDS, REACTIONS & UNIT KNOWLEDGE',
                'solution' => 'The Valley of Flowers National Park is located in Chamoli district, Uttarakhand.',
                'options' => [
                    ['Chamoli district, Uttarakhand', true],
                    ['Balasore district, Odisha', false],
                    ['Kochi, Kerala', false],
                    ['Patan, Gujarat', false],
                ],
            ],
            [
                'name' => 'What causes the glowing waters in Kerala\'s Kumbalangi backwaters?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PARTICIPLES, GERUNDS, REACTIONS & UNIT KNOWLEDGE',
                'solution' => 'Bioluminescence from micro-planktons causes the water to glow softly at night.',
                'options' => [
                    ['Bioluminescence from micro-planktons', true],
                    ['Electric lamps placed under water', false],
                    ['Reflections from passing trains', false],
                    ['Floating candles from festivals', false],
                ],
            ],
            [
                'name' => 'What happens at Chandipur Beach in Odisha during ebb tide and high tide?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PARTICIPLES, GERUNDS, REACTIONS & UNIT KNOWLEDGE',
                'solution' => 'At Chandipur Beach, the sea water retreats by 2–5 km during low/ebb tide and returns during high tide.',
                'options' => [
                    ['The sea water retreats by 2–5 km and returns with the tide', true],
                    ['The sand turns into solid glass every afternoon', false],
                    ['Waterfalls flow upward into the clouds', false],
                    ['The beach freezes into ice all year round', false],
                ],
            ],
            [
                'name' => 'What does "enigmatic" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PARTICIPLES, GERUNDS, REACTIONS & UNIT KNOWLEDGE',
                'solution' => '"Enigmatic" means mysterious, puzzling, and difficult to interpret.',
                'options' => [
                    ['Mysterious and puzzling', true],
                    ['Noisy and crowded', false],
                    ['Plain and obvious', false],
                    ['Tiny and fragile', false],
                ],
            ],
            [
                'name' => 'What does "colossal" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PARTICIPLES, GERUNDS, REACTIONS & UNIT KNOWLEDGE',
                'solution' => '"Colossal" means extremely large or huge.',
                'options' => [
                    ['Extremely large or huge', true],
                    ['Tiny and fragile', false],
                    ['Silent and invisible', false],
                    ['Short and temporary', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Event Report: Which option includes the essential elements of a school magazine report on a Science & Mystery Club Fest?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Event Report, Imaginative Essay, Nature Description, Grammar & Science)',
                'solution' => 'A good report includes a title, byline, date/venue, sequence of events, prize/closing remarks, and past/passive phrasing.',
                'options' => [
                    ['Mystery Club Fest Thrills School — By Riya, Grade 8 | Held on 12 Dec in the Hall, puzzle stalls were set up, winners were awarded, and the Principal praised teamwork.', true],
                    ['Dear Diary, I woke up late today.', false],
                    ['Hey friends, come to the hall tomorrow!', false],
                    ['Science, puzzles, prizes.', false],
                ],
            ],
            [
                'name' => 'Imaginative Essay: Which option best opens an imaginative essay on "If I Found a Doorway to a Secret Botanical Garden"?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Event Report, Imaginative Essay, Nature Description, Grammar & Science)',
                'solution' => 'An engaging imaginative essay uses vivid sensory imagery to draw the reader into the magical setting.',
                'options' => [
                    ['Behind the ivy-covered stone wall, a tiny brass door clicked open to reveal glowing ferns, humming crystal streams, and blossoms chiming softly in the breeze.', true],
                    ['Botanical gardens have plants. Some plants are green.', false],
                    ['To The Principal, Grant me leave for three days.', false],
                    ['Step 1: Open door. Step 2: Close door.', false],
                ],
            ],
            [
                'name' => 'Descriptive Essay on Nature: Which option shows well-structured descriptive writing about a natural wonder or coastal spot?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Event Report, Imaginative Essay, Nature Description, Grammar & Science)',
                'solution' => 'Strong descriptive writing uses a catchy title and vivid sensory details of light, sound, and movement.',
                'options' => [
                    ['Title: Silver Waters at Dusk — As cool ripples shimmered with blue bioluminescence along the Kumbalangi shore, fishermen glided silently beneath starlit palms.', true],
                    ['Nature has trees and water. We went there and came back.', false],
                    ['Put on your coat before stepping out.', false],
                    ['The Valley of Flowers is a national park.', false],
                ],
            ],
            [
                'name' => 'Phrasal Verbs & Word Pairs: Which option uses phrasal verbs and word pairs accurately in natural sentences?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Event Report, Imaginative Essay, Nature Description, Grammar & Science)',
                'solution' => '"Put on", "figure out", "weak", and "brake" are all used accurately in context.',
                'options' => [
                    ['She put on her raincoat and tried to figure out the clue. Though he felt weak after fever, he pressed the bicycle brake safely.', true],
                    ['She putted on her coat and felt week after fever.', false],
                    ['Press the break gently to get a peace of cake.', false],
                    ['He is dying his shirt with indigo while figure outing the riddle.', false],
                ],
            ],
            [
                'name' => 'Reported Speech — Questions: Which option accurately converts both Wh- and Yes/No questions into reported speech?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Event Report, Imaginative Essay, Nature Description, Grammar & Science)',
                'solution' => 'Both questions shift into statement word order with proper tense and pronoun changes.',
                'options' => [
                    ['Meera asked where I had found the compass. Dev asked if the science fair had started on time.', true],
                    ['Meera asked where did I find the compass?', false],
                    ['Dev asked that did the fair start on time.', false],
                    ['Meera told where had I found the compass.', false],
                ],
            ],
            [
                'name' => 'Gerunds vs. Participles: Which option correctly pairs one sentence using a gerund and one using a participle?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Event Report, Imaginative Essay, Nature Description, Grammar & Science)',
                'solution' => '"Solving puzzles" acts as a noun subject (gerund), while "Sparkling under the moon" describes "waters" (participle).',
                'options' => [
                    ['Gerund: Solving puzzles sharpens observation. | Participle: Sparkling under the moon, the backwaters amazed every visitor.', true],
                    ['Gerund: The sparkling water amazed us. | Participle: Solving puzzles is fun.', false],
                    ['Both sentences only use finite past tense verbs.', false],
                    ['Gerunds and participles can never end in -ing.', false],
                ],
            ],
            [
                'name' => 'Binomials & Sudden Reactions: Which option naturally combines a binomial and a sudden reaction word?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Event Report, Imaginative Essay, Nature Description, Grammar & Science)',
                'solution' => '"Phew!" expresses relief and "odds and ends" / "leaps and bounds" are used naturally.',
                'options' => [
                    ['Phew! We finally sorted all the odds and ends before the fair! Our mystery club grew by leaps and bounds.', true],
                    ['Oops! I won first prize with great leaps and pieces!', false],
                    ['Part and pencil, we solved the riddle with loud phew.', false],
                    ['Odds and stones fell from the sky.', false],
                ],
            ],
            [
                'name' => 'Science vs. Wonder in Nature: Which option best explains how learning science adds to our sense of wonder in nature?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Event Report, Imaginative Essay, Nature Description, Grammar & Science)',
                'solution' => 'Understanding how tides, micro-planktons, or root bridges work deepens appreciation for nature\'s intricate beauty.',
                'options' => [
                    ['Knowing that tiny planktons create glowing waves or that tides shift coastlines by kilometres makes nature\'s beauty seem even more extraordinary.', true],
                    ['Learning science ruins all enjoyment of rivers, stars, and flowers.', false],
                    ['Natural wonders have no scientific explanations at all.', false],
                    ['Only magic brushes can explain how tides rise and fall.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Mystery and Magic, Assessment',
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
