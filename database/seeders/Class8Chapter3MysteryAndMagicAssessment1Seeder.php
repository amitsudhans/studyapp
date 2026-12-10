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

class Class8Chapter3MysteryAndMagicAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Mystery and Magic, Assessment-1") under CBSE/NCERT -> Class 8 -> English -> Chapter 3: Mystery and Magic.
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
            .'A school library noticed that several storybooks were being returned with folded corners, even though the reading log showed only two students had borrowed them that week. '
            .'The librarian checked the shelf near the window and saw a gusty breeze blowing pages against the wooden ledge whenever the latch was left unhooked. '
            .'Latching the window solved the mystery without blaming anyone unfairly.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'In a coastal town, fishermen weave sturdy bamboo traps and repair nets together before sunrise so everyone can head out safely when the morning tide turns. '
            .'Over generations, their shared knowledge of winds, currents, and weather has helped the community stay safe at sea. '
            .'Visitors watching from the jetty admire both the skill of their hands and the calm respect they show the ocean.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'What problem did the school library notice with returned storybooks?',
                'description' => $passage1,
                'solution' => 'Several storybooks were being returned with folded corners.',
                'options' => [
                    ['Several storybooks had folded corners', true],
                    ['All the book covers were missing', false],
                    ['Pages were soaked with rainwater', false],
                    ['Bookmarks were glued to the shelves', false],
                ],
            ],
            [
                'name' => 'Why did the reading log make the mystery puzzling at first?',
                'description' => $passage1,
                'solution' => 'The reading log showed only two students had borrowed those books that week, yet several books had folded corners.',
                'options' => [
                    ['Only two students had borrowed them that week, yet several books had folded corners', true],
                    ['The reading log had been lost in a storm', false],
                    ['Hundreds of students had signed out the same book', false],
                    ['Nobody was allowed to enter the library', false],
                ],
            ],
            [
                'name' => 'What did the librarian discover near the window?',
                'description' => $passage1,
                'solution' => 'She saw a gusty breeze blowing pages against the wooden ledge whenever the latch was left unhooked.',
                'options' => [
                    ['A gusty breeze blowing pages against the wooden ledge when the latch was unhooked', true],
                    ['A stray cat sleeping on top of the reading log', false],
                    ['Two students folding book corners on purpose', false],
                    ['A leaking roof dripping onto the desk', false],
                ],
            ],
            [
                'name' => 'How was the problem solved fairly?',
                'description' => $passage1,
                'solution' => 'Latching the window solved the mystery without blaming anyone unfairly.',
                'options' => [
                    ['By latching the window without blaming anyone unfairly', true],
                    ['By banning the two students from borrowing books', false],
                    ['By removing all storybooks from the shelves', false],
                    ['By locking the library permanently', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: A gusty breeze blew pages against the wooden ledge when the window _______ was left unhooked.',
                'description' => $passage1,
                'solution' => 'The passage states: "whenever the latch was left unhooked."',
                'options' => [
                    ['latch', true],
                    ['curtain', false],
                    ['frame', false],
                    ['handle', false],
                ],
            ],
            [
                'name' => 'True or False: The librarian punished the students before checking the window.',
                'description' => $passage1,
                'solution' => 'False. The librarian checked the shelf near the window and solved the mystery without blaming anyone unfairly.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'What tasks do the fishermen do together before sunrise?',
                'description' => $passage2,
                'solution' => 'They weave sturdy bamboo traps and repair nets together before sunrise.',
                'options' => [
                    ['Weave sturdy bamboo traps and repair nets', true],
                    ['Paint wooden houses and build bridges', false],
                    ['Sell dried fruit at the town market', false],
                    ['Read maps inside a quiet library', false],
                ],
            ],
            [
                'name' => 'How has shared local knowledge helped the fishing community over generations?',
                'description' => $passage2,
                'solution' => 'Their shared knowledge of winds, currents, and weather has helped the community stay safe at sea.',
                'options' => [
                    ['Knowledge of winds, currents, and weather has helped them stay safe at sea', true],
                    ['It helped them build tall glass skyscrapers', false],
                    ['It allowed them to fish without boats or nets', false],
                    ['It kept them indoors throughout the year', false],
                ],
            ],
            [
                'name' => 'What do visitors watching from the jetty admire?',
                'description' => $passage2,
                'solution' => 'Visitors admire both the skill of their hands and the calm respect they show the ocean.',
                'options' => [
                    ['Both the skill of their hands and the calm respect they show the ocean', true],
                    ['Only the bright neon lights on the pier', false],
                    ['Loud races between tourist speedboats', false],
                    ['Empty beaches with no boats in sight', false],
                ],
            ],
            [
                'name' => 'When do the fishermen head out to sea?',
                'description' => $passage2,
                'solution' => 'They head out when the morning tide turns.',
                'options' => [
                    ['When the morning tide turns', true],
                    ['At midnight during heavy storms', false],
                    ['Late in the afternoon after sunset', false],
                    ['Only once a month on holidays', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What does this passage highlight about the coastal community?',
                'description' => $passage2,
                'solution' => 'Practical skill, teamwork, and respect for sea conditions guide their daily work.',
                'options' => [
                    ['Practical skill, teamwork, and respect for sea conditions guide their daily work', true],
                    ['Fishermen ignore wind and tide patterns completely', false],
                    ['Nets and traps are woven only during storms', false],
                    ['Visitors are never allowed near the jetty', false],
                ],
            ],
            [
                'name' => 'True or False: The passage states that visitors watch from the jetty at midnight.',
                'description' => $passage2,
                'solution' => 'False. The passage describes work before sunrise and heading out when the morning tide turns; it does not say visitors watch at midnight.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (Q13-Q42)
            [
                'name' => 'Rearrange the letters of "flow" to form another English word:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ANAGRAMS, PHRASAL VERBS & WORD PAIRS',
                'solution' => '"Wolf" is an anagram of "flow" (w-o-l-f).',
                'options' => [
                    ['wolf', true],
                    ['flowe', false],
                    ['glow', false],
                    ['slow', false],
                ],
            ],
            [
                'name' => 'Rearrange the letters of "notes" to form another English word:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ANAGRAMS, PHRASAL VERBS & WORD PAIRS',
                'solution' => '"Stone" is an anagram of "notes" (s-t-o-n-e).',
                'options' => [
                    ['stone', true],
                    ['snore', false],
                    ['store', false],
                    ['stole', false],
                ],
            ],
            [
                'name' => 'Fill in the phrasal verb meaning became calm or normal: After the excitement _______, the class began its quiz.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ANAGRAMS, PHRASAL VERBS & WORD PAIRS',
                'solution' => '"Cooled down" means became calmer or less excited.',
                'options' => [
                    ['cooled down', true],
                    ['put on', false],
                    ['turned up', false],
                    ['figured out', false],
                ],
            ],
            [
                'name' => 'Fill in the phrasal verb meaning escaped without punishment: Nobody _______ breaking the rules unnoticed for long.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ANAGRAMS, PHRASAL VERBS & WORD PAIRS',
                'solution' => '"Got away with" means escaped punishment or blame for doing something wrong.',
                'options' => [
                    ['got away with', true],
                    ['figure out', false],
                    ['put on', false],
                    ['cooled down', false],
                ],
            ],
            [
                'name' => 'Choose the correct word pair (fore / four): There are _______ seasons in a typical calendar year.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ANAGRAMS, PHRASAL VERBS & WORD PAIRS',
                'solution' => '"Four" is the number 4, whereas "fore" means in front.',
                'options' => [
                    ['four', true],
                    ['fore', false],
                    ['for', false],
                    ['far', false],
                ],
            ],
            [
                'name' => 'Choose the correct word pair (peace / piece): We all hope for lasting _______ and harmony.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ANAGRAMS, PHRASAL VERBS & WORD PAIRS',
                'solution' => '"Peace" means calm and freedom from conflict.',
                'options' => [
                    ['peace', true],
                    ['piece', false],
                    ['pace', false],
                    ['peel', false],
                ],
            ],
            [
                'name' => 'Choose the correct word pair (week / weak): The annual sports meet begins next _______.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ANAGRAMS, PHRASAL VERBS & WORD PAIRS',
                'solution' => '"Week" refers to a period of seven days.',
                'options' => [
                    ['week', true],
                    ['weak', false],
                    ['wake', false],
                    ['wick', false],
                ],
            ],
            [
                'name' => 'Choose the correct word pair (break / brake): Let\'s take a short _______ after completing this section.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: ANAGRAMS, PHRASAL VERBS & WORD PAIRS',
                'solution' => '"Break" means a short pause or rest.',
                'options' => [
                    ['break', true],
                    ['brake', false],
                    ['brick', false],
                    ['brook', false],
                ],
            ],

            // Spoonerisms, Clauses, Reported Speech & Binomials (Q21-Q26)
            [
                'name' => 'Unscramble the spoonerism "plaster man" to its intended phrase:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SPOONERISMS, CLAUSES & REPORTED SPEECH',
                'solution' => 'Swapping the initial sounds of "plaster man" gives "master plan".',
                'options' => [
                    ['master plan', true],
                    ['faster pan', false],
                    ['castle fan', false],
                    ['plastic can', false],
                ],
            ],
            [
                'name' => 'Unscramble the spoonerism "shake a tower" to its intended phrase:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SPOONERISMS, CLAUSES & REPORTED SPEECH',
                'solution' => 'Swapping the initial consonant sounds of "shake a tower" gives "take a shower".',
                'options' => [
                    ['take a shower', true],
                    ['make a flower', false],
                    ['bake a power', false],
                    ['wake a hour', false],
                ],
            ],
            [
                'name' => 'Fill in the blank with the right connector: The missing notebook belonged to the student _______ bag lay near the door.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SPOONERISMS, CLAUSES & REPORTED SPEECH',
                'solution' => '"Whose" is the possessive relative pronoun showing that the bag belonged to the student.',
                'options' => [
                    ['whose', true],
                    ['where', false],
                    ['because', false],
                    ['when', false],
                ],
            ],
            [
                'name' => 'Fill in the blank with the right connector: _______ the riddle looked tricky at first, the clue made it clear.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SPOONERISMS, CLAUSES & REPORTED SPEECH',
                'solution' => '"Though" introduces a contrast between looking tricky and becoming clear.',
                'options' => [
                    ['Though', true],
                    ['Because', false],
                    ['Where', false],
                    ['Since', false],
                ],
            ],
            [
                'name' => 'Change to reported speech: Mother asked, "When will you finish reading?"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SPOONERISMS, CLAUSES & REPORTED SPEECH',
                'solution' => 'In reported speech, "will" shifts to "would" and the question becomes statement order: "Mother asked when I would finish reading."',
                'options' => [
                    ['Mother asked when I would finish reading.', true],
                    ['Mother asked when will you finish reading?', false],
                    ['Mother asked that when I finish reading.', false],
                    ['Mother told when would I finish reading.', false],
                ],
            ],
            [
                'name' => 'Change to reported speech: He asked, "Is there a shortcut to the park?"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: SPOONERISMS, CLAUSES & REPORTED SPEECH',
                'solution' => 'Yes/No questions use "whether/if" with statement order and "is" shifting to "was": "He asked whether there was a shortcut to the park."',
                'options' => [
                    ['He asked whether there was a shortcut to the park.', true],
                    ['He asked is there a shortcut to the park?', false],
                    ['He asked whether was there a shortcut.', false],
                    ['He said if there is a shortcut.', false],
                ],
            ],

            // Participles, Gerunds, Sudden Reactions & Unit Knowledge Checks (Q27-Q42)
            [
                'name' => 'Identify "painting" in "Painting the mural took the art club three days" as a Gerund or Participle:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PARTICIPLES, GERUNDS, REACTIONS & UNIT KNOWLEDGE',
                'solution' => '"Painting the mural" functions as a noun (the subject of "took"), so "Painting" is a Gerund.',
                'options' => [
                    ['Gerund', true],
                    ['Participle', false],
                ],
            ],
            [
                'name' => 'Identify "glowing" in "The glowing lantern lit up the garden path" as a Gerund or Participle:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PARTICIPLES, GERUNDS, REACTIONS & UNIT KNOWLEDGE',
                'solution' => '"Glowing" modifies the noun "lantern" like an adjective, so it is a Participle.',
                'options' => [
                    ['Participle', true],
                    ['Gerund', false],
                ],
            ],
            [
                'name' => 'Combine using a gerund: Read daily. It improves vocabulary.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PARTICIPLES, GERUNDS, REACTIONS & UNIT KNOWLEDGE',
                'solution' => '"Reading daily improves vocabulary." uses the gerund "Reading" as the subject.',
                'options' => [
                    ['Reading daily improves vocabulary.', true],
                    ['Read daily, it is improving vocabulary.', false],
                    ['To read daily is it improves vocabulary.', false],
                    ['Having read daily, vocabulary improves.', false],
                ],
            ],
            [
                'name' => 'Match the sudden reaction "Yippee!" with what it expresses:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PARTICIPLES, GERUNDS, REACTIONS & UNIT KNOWLEDGE',
                'solution' => '"Yippee!" is an exclamation of joy or delight.',
                'options' => [
                    ['Joy or delight', true],
                    ['Mild pain', false],
                    ['Sadness', false],
                    ['Fear', false],
                ],
            ],
            [
                'name' => 'Match the sudden reaction "Whoa!" with what it expresses:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PARTICIPLES, GERUNDS, REACTIONS & UNIT KNOWLEDGE',
                'solution' => '"Whoa!" expresses surprise, amazement, or wonder.',
                'options' => [
                    ['Surprise or wonder', true],
                    ['Forgetting something', false],
                    ['Sleepiness', false],
                    ['Boredom', false],
                ],
            ],
            [
                'name' => 'Complete the binomial: on and _______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PARTICIPLES, GERUNDS, REACTIONS & UNIT KNOWLEDGE',
                'solution' => '"On and off" is a common binomial meaning intermittently.',
                'options' => [
                    ['off', true],
                    ['out', false],
                    ['under', false],
                    ['over', false],
                ],
            ],
            [
                'name' => 'Complete the binomial: leaps and _______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PARTICIPLES, GERUNDS, REACTIONS & UNIT KNOWLEDGE',
                'solution' => 'The fixed binomial expression is "leaps and bounds", meaning very rapidly.',
                'options' => [
                    ['bounds', true],
                    ['leaves', false],
                    ['stones', false],
                    ['drops', false],
                ],
            ],
            [
                'name' => 'In "The Case of the Fifth Word", which famous jewellery shop had been robbed five years earlier?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PARTICIPLES, GERUNDS, REACTIONS & UNIT KNOWLEDGE',
                'solution' => 'Diamond Mart on Sixth Avenue had been robbed five years earlier.',
                'options' => [
                    ['Diamond Mart on Sixth Avenue', true],
                    ['Golden Crown Arcade', false],
                    ['Silver Star Market', false],
                    ['Emerald Palace Store', false],
                ],
            ],
            [
                'name' => 'How did Leroy deduce that there was a young fir tree in Nolan\'s nursery?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PARTICIPLES, GERUNDS, REACTIONS & UNIT KNOWLEDGE',
                'solution' => 'From the unwritten fifth word "Fir" (standing for Friday) in the day-of-the-week code.',
                'options' => [
                    ['From the unwritten fifth word "Fir" (Friday) in the day-of-the-week code', true],
                    ['From a treasure map hanging on the wall', false],
                    ['From a receipt inside Nolan\'s pocket', false],
                    ['From a photograph in the newspaper', false],
                ],
            ],
            [
                'name' => 'In "The Magic Brush of Dreams", what did Gopi paint for the villagers first inside her house?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PARTICIPLES, GERUNDS, REACTIONS & UNIT KNOWLEDGE',
                'solution' => 'Inside her house, Gopi first painted a steaming bowl of khichdi for the hungry villagers.',
                'options' => [
                    ['A bowl of khichdi', true],
                    ['A palace of gold', false],
                    ['A fleet of warships', false],
                    ['A mountain of diamonds', false],
                ],
            ],
            [
                'name' => 'What contrast drives the moral of "The Magic Brush of Dreams"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PARTICIPLES, GERUNDS, REACTIONS & UNIT KNOWLEDGE',
                'solution' => 'Gopi uses the magic brush generously to help the needy, while the greedy Zamindar only wants wealth and power.',
                'options' => [
                    ['Gopi uses the brush to help the needy while the Zamindar wants wealth and power', true],
                    ['Gopi hides the brush in a cave and refuses to help anyone', false],
                    ['The Zamindar paints food for poor villagers every night', false],
                    ['Both Gopi and the Zamindar throw the brush into the river', false],
                ],
            ],
            [
                'name' => 'In "Spectacular Wonders", how are the living root bridges in Meghalaya formed?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PARTICIPLES, GERUNDS, REACTIONS & UNIT KNOWLEDGE',
                'solution' => 'Indigenous communities carefully guide and intertwine living aerial tree roots across streams over many years.',
                'options' => [
                    ['By indigenous people intertwining living tree roots across waterways over time', true],
                    ['By welding heavy iron girders above waterfalls', false],
                    ['By stacking concrete blocks during winter', false],
                    ['By tying bamboo mats together for one week', false],
                ],
            ],
            [
                'name' => 'Where is the Lonar Crater Lake situated and what formed it?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PARTICIPLES, GERUNDS, REACTIONS & UNIT KNOWLEDGE',
                'solution' => 'Lonar Crater Lake is situated in Buldhana district, Maharashtra, and was formed by a meteorite impact.',
                'options' => [
                    ['Buldhana district, Maharashtra; a meteorite impact', true],
                    ['Shimla, Himachal Pradesh; a glacier', false],
                    ['Balasore, Odisha; a sea tide', false],
                    ['Kumbalangi, Kerala; a volcano', false],
                ],
            ],
            [
                'name' => 'What creates the unusual rolling sensation at Magnetic Hill near Leh?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PARTICIPLES, GERUNDS, REACTIONS & UNIT KNOWLEDGE',
                'solution' => 'It is an optical illusion caused by the surrounding slopes and the horizon line.',
                'options' => [
                    ['An optical illusion caused by surrounding slopes and the horizon line', true],
                    ['A giant magnet buried beneath the road', false],
                    ['Strong ocean tides pushing cars uphill', false],
                    ['Underground wind tunnels under the gravel', false],
                ],
            ],
            [
                'name' => 'What does "serene" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PARTICIPLES, GERUNDS, REACTIONS & UNIT KNOWLEDGE',
                'solution' => '"Serene" means calm, peaceful, and untroubled.',
                'options' => [
                    ['Calm, peaceful, and tranquil', true],
                    ['Stormy and loud', false],
                    ['Crowded and hurried', false],
                    ['Dark and frightening', false],
                ],
            ],
            [
                'name' => 'What does "spectacular" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PARTICIPLES, GERUNDS, REACTIONS & UNIT KNOWLEDGE',
                'solution' => '"Spectacular" means remarkably striking, breath-taking, and awe-inspiring.',
                'options' => [
                    ['Breath-taking and awe-inspiring', true],
                    ['Dull and ordinary', false],
                    ['Tiny and unnoticed', false],
                    ['Confusing and messy', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Event Report: Which option follows proper report structure with past/passive verbs for a School Exhibition or Nature Walk?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Event Report, Imaginative Essay, Nature Description, Grammar & Observation)',
                'solution' => 'A good report includes a headline, byline, date/venue, key activities, and past/passive verb forms.',
                'options' => [
                    ['Nature Walk Inspires Grade 8 — By Kabir | On 14 Dec, students walked the Botanical Trail, samples were observed, and prizes were distributed.', true],
                    ['Dear Diary, Today we walked in a park.', false],
                    ['Please bring water bottles tomorrow!', false],
                    ['Trees, birds, trails, snacks.', false],
                ],
            ],
            [
                'name' => 'Imaginative Essay: Which option best opens an imaginative essay on "A Scarf Carried Away by the Wind" or "A Magical Notebook"?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Event Report, Imaginative Essay, Nature Description, Grammar & Observation)',
                'solution' => 'Strong imaginative writing establishes a clear voice, sensory details, and a sense of wonder.',
                'options' => [
                    ['As the gust lifted my crimson scarf above the rooftops, I soared past chattering sparrows and silver clouds before settling softly on a lighthouse balcony.', true],
                    ['A scarf is made of wool. Wind blows in winter.', false],
                    ['To The Librarian, My book has a folded corner.', false],
                    ['Step 1: Open notebook. Step 2: Write date.', false],
                ],
            ],
            [
                'name' => 'Descriptive Essay on Nature: Which option gives the strongest descriptive paragraph about a memorable river, hill, or garden?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Event Report, Imaginative Essay, Nature Description, Grammar & Observation)',
                'solution' => 'Effective nature description appeals to sight, sound, and atmosphere.',
                'options' => [
                    ['Title: Dawn by the Backwaters — Cool mist drifted over glassy water while bamboo traps bobbed gently and palm leaves rustled in the morning breeze.', true],
                    ['The river has water and fish.', false],
                    ['We took a bus and reached at noon.', false],
                    ['Gerunds end in -ing.', false],
                ],
            ],
            [
                'name' => 'Phrasal Verbs & Word Pairs: Which option uses phrasal verbs and word pairs accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Event Report, Imaginative Essay, Nature Description, Grammar & Observation)',
                'solution' => '"Turned up", "figure out", "four", and "peace" are all used accurately.',
                'options' => [
                    ['Only four clues turned up on the desk, yet we managed to figure out the puzzle in peace.', true],
                    ['Only fore clues turned up and we got a piece of quiet.', false],
                    ['She cooled down her coat before stepping outside.', false],
                    ['The week student took a brake after four hours.', false],
                ],
            ],
            [
                'name' => 'Reported Speech — Questions: Which option accurately converts both Wh- and Yes/No direct questions into reported speech?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Event Report, Imaginative Essay, Nature Description, Grammar & Observation)',
                'solution' => 'Word order becomes statement order, pronouns shift, and tenses backshift properly.',
                'options' => [
                    ['The librarian asked why the window latch was open. She also asked if anyone had seen the breeze.', true],
                    ['The librarian asked why was the window latch open?', false],
                    ['She asked did anyone see the breeze.', false],
                    ['The librarian told if the latch was open.', false],
                ],
            ],
            [
                'name' => 'Gerunds vs. Participles: Which option correctly uses one gerund as a subject/object and one participle as a modifier?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Event Report, Imaginative Essay, Nature Description, Grammar & Observation)',
                'solution' => '"Weaving" acts as a noun subject (gerund), while "flickering" modifies "lanterns" (participle).',
                'options' => [
                    ['Gerund: Weaving bamboo traps takes patience. | Participle: The flickering lanterns guided the boats safely.', true],
                    ['Gerund: The flickering lantern shone brightly. | Participle: Weaving takes patience.', false],
                    ['Both sentences contain no -ing words at all.', false],
                    ['Participles can only be used as subjects.', false],
                ],
            ],
            [
                'name' => 'Binomials & Sudden Reactions: Which option uses a binomial and a sudden reaction exclamation naturally?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Event Report, Imaginative Essay, Nature Description, Grammar & Observation)',
                'solution' => '"Whoa!" expresses wonder and "part and parcel" / "sooner or later" are used naturally.',
                'options' => [
                    ['Whoa! Look at the glowing waves! Careful teamwork is part and parcel of every discovery, and sooner or later we find the answer.', true],
                    ['Ouch! What a delicious plate of hot khichdi!', false],
                    ['Mix and pencil, we walked on and out.', false],
                    ['Phew, I dropped the glass and broke it!', false],
                ],
            ],
            [
                'name' => 'Curiosity & Careful Observation: Which option best explains how slowing down, asking questions, and observing small details solve mysteries?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Event Report, Imaginative Essay, Nature Description, Grammar & Observation)',
                'solution' => 'Slowing down and checking small clues prevents unfair assumptions and reveals the real cause.',
                'options' => [
                    ['Slowing down to ask thoughtful questions and inspect small clues prevents unfair blame and reveals the true cause behind any mystery.', true],
                    ['Blaming someone immediately is faster than checking clues.', false],
                    ['Small details are never useful in solving problems.', false],
                    ['Mysteries can only be solved by guessing blindly.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Mystery and Magic, Assessment-1',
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
