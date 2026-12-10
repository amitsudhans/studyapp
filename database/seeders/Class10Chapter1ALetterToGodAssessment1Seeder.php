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

class Class10Chapter1ALetterToGodAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("A Letter to God, Assessment-1") under CBSE/NCERT -> Class 10 -> English -> Chapter 1: A Letter to God.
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
            ['name' => 'Class 10', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(
            ['name' => 'English', 'syllabus_id' => $syllabus->id]
        );
        $chapter = Chapter::firstOrCreate(
            [
                'name' => 'Chapter 1: A Letter to God',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'At a small hill-town post office, clerks noticed an envelope addressed simply to "The Rainmaker" from an elderly orchard grower whose apple trees had been ruined by frost. '
            .'Moved by his sincere plea for saplings, the staff quietly contributed from their own pockets and arranged for a nursery delivery without revealing their names. '
            .'When the grower assumed the saplings came directly from the sky, the clerks smiled at his trust while wishing he had appreciated human kindness too.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'In a literature discussion on extreme emotions, students compared unchecked greed to a wildfire that consumes everything in its path, and cold indifference to winter frost that freezes sympathy. '
            .'Both forces, they concluded, can quietly destroy friendships and communities if left unchecked. '
            .'Choosing patience and warmth, on the other hand, keeps human bonds alive.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Whom was the envelope addressed to, and why had the elderly orchard grower written it?',
                'description' => $passage1,
                'solution' => 'The envelope was addressed to "The Rainmaker", written as a sincere plea for saplings after frost ruined his apple trees.',
                'options' => [
                    ['To "The Rainmaker"; to plead for saplings after frost ruined his apple trees', true],
                    ['To the town mayor; to request a new wooden fence', false],
                    ['To a city bank; to withdraw savings for a trip', false],
                    ['To a nursery owner; to sell fresh apples', false],
                ],
            ],
            [
                'name' => 'What did the post office staff do after reading his plea?',
                'description' => $passage1,
                'solution' => 'Moved by his plea, the staff quietly contributed from their own pockets and arranged for a nursery delivery without revealing their names.',
                'options' => [
                    ['They contributed from their own pockets and arranged a nursery delivery anonymously', true],
                    ['They returned the letter marked "address unknown"', false],
                    ['They laughed loudly and threw the envelope away', false],
                    ['They asked the grower to pay delivery charges first', false],
                ],
            ],
            [
                'name' => 'What did the grower assume when the saplings arrived, and how did the clerks react?',
                'description' => $passage1,
                'solution' => 'He assumed the saplings came directly from the sky; the clerks smiled at his trust while wishing he had appreciated human kindness too.',
                'options' => [
                    ['He assumed they came from the sky; the clerks smiled at his trust while wishing he appreciated human kindness', true],
                    ['He thanked the clerks personally; the clerks felt embarrassed', false],
                    ['He refused to plant the saplings; the clerks grew angry', false],
                    ['He accused the nursery of sending the wrong trees', false],
                ],
            ],
            [
                'name' => 'What had ruined the elderly grower\'s apple trees?',
                'description' => $passage1,
                'solution' => 'The passage states his apple trees had been ruined by frost.',
                'options' => [
                    ['Frost', true],
                    ['Locusts', false],
                    ['A wildfire', false],
                    ['Dry summer heat', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: The staff quietly contributed from their own pockets and arranged for a _______ delivery without revealing their names.',
                'description' => $passage1,
                'solution' => 'The passage states: "arranged for a nursery delivery without revealing their names."',
                'options' => [
                    ['nursery', true],
                    ['grocery', false],
                    ['furniture', false],
                    ['stationery', false],
                ],
            ],
            [
                'name' => 'True or False: The post office clerks kept the grower\'s letter and refused to help him.',
                'description' => $passage1,
                'solution' => 'False. Moved by his sincere plea, they contributed from their own pockets and arranged for saplings.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'To what did students compare unchecked greed and cold indifference?',
                'description' => $passage2,
                'solution' => 'They compared unchecked greed to a wildfire and cold indifference to winter frost.',
                'options' => [
                    ['Unchecked greed to a wildfire, and cold indifference to winter frost', true],
                    ['Unchecked greed to a calm river, and indifference to spring rain', false],
                    ['Both emotions to sunny summer mornings', false],
                    ['Greed to winter frost, and indifference to a wildfire', false],
                ],
            ],
            [
                'name' => 'What did they conclude both forces can do if left unchecked?',
                'description' => $passage2,
                'solution' => 'They concluded both forces can quietly destroy friendships and communities if left unchecked.',
                'options' => [
                    ['Quietly destroy friendships and communities', true],
                    ['Strengthen teamwork across villages', false],
                    ['Help saplings grow faster in orchards', false],
                    ['Turn winter frost into warm rain', false],
                ],
            ],
            [
                'name' => 'What keeps human bonds alive according to the passage?',
                'description' => $passage2,
                'solution' => 'Choosing patience and warmth keeps human bonds alive.',
                'options' => [
                    ['Choosing patience and warmth', true],
                    ['Ignoring neighbours during hard times', false],
                    ['Competing fiercely for personal wealth', false],
                    ['Avoiding all literature discussions', false],
                ],
            ],
            [
                'name' => 'What kind of discussion were the students having?',
                'description' => $passage2,
                'solution' => 'They were having a literature discussion on extreme emotions.',
                'options' => [
                    ['A literature discussion on extreme emotions', true],
                    ['A science debate on weather forecasts', false],
                    ['A meeting about school sports trials', false],
                    ['A postal workshop on money orders', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What is the central idea of this passage?',
                'description' => $passage2,
                'solution' => 'Both fiery greed and icy indifference can destroy relationships, whereas patience and warmth sustain them.',
                'options' => [
                    ['Both fiery greed and icy indifference can destroy relationships, whereas patience and warmth sustain them', true],
                    ['Wildfires and winter frost only occur in forests', false],
                    ['Cold indifference strengthens friendships', false],
                    ['Extreme emotions never affect communities', false],
                ],
            ],
            [
                'name' => 'True or False: The students concluded that patience and warmth help keep human bonds alive.',
                'description' => $passage2,
                'solution' => 'True. The final sentence states that choosing patience and warmth keeps human bonds alive.',
                'options' => [
                    ['True', true],
                    ['False', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (Q13-Q42)
            [
                'name' => 'Name the storm: An extremely strong wind (g _ _ _):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: STORM NAMES & WORD USAGE (HOPE)',
                'solution' => 'A "gale" is a very strong wind.',
                'options' => [
                    ['gale', true],
                    ['gust', false],
                    ['breeze', false],
                    ['mist', false],
                ],
            ],
            [
                'name' => 'Name the storm: A violent tropical storm with very strong winds in the western Pacific (_ _ _ p _ _ _ _):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: STORM NAMES & WORD USAGE (HOPE)',
                'solution' => 'A "typhoon" is a violent tropical storm in the western Pacific or Indian seas.',
                'options' => [
                    ['typhoon', true],
                    ['tornado', false],
                    ['gale', false],
                    ['drizzle', false],
                ],
            ],
            [
                'name' => 'Name the storm: A violent storm with very strong winds, especially in the western Atlantic Ocean (_ _ r _ _ _ _ _ _):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: STORM NAMES & WORD USAGE (HOPE)',
                'solution' => 'A "hurricane" is a severe tropical storm, especially in the western Atlantic Ocean.',
                'options' => [
                    ['hurricane', true],
                    ['whirlwind', false],
                    ['cyclone', false],
                    ['monsoon', false],
                ],
            ],
            [
                'name' => 'Name the storm: A very strong wind that moves very fast in a spinning movement and causes a lot of damage (_ _ _ _ _ w _ _ _):',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: STORM NAMES & WORD USAGE (HOPE)',
                'solution' => 'A "whirlwind" is a column of air moving rapidly in a spinning movement.',
                'options' => [
                    ['whirlwind', true],
                    ['hurricane', false],
                    ['typhoon', false],
                    ['shower', false],
                ],
            ],
            [
                'name' => 'Match "I hope you don\'t mind my saying this..." with the meaning of "hope":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: STORM NAMES & WORD USAGE (HOPE)',
                'solution' => 'Here "I hope you don\'t mind..." is a polite way of speaking that shows concern not to offend.',
                'options' => [
                    ['showing concern not to offend; a polite way of speaking', true],
                    ['stopped believing', false],
                    ['wishing for something impossible', false],
                    ['demanding an immediate apology', false],
                ],
            ],
            [
                'name' => 'Match "Just when everybody had given up hope..." with the meaning of "hope":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: STORM NAMES & WORD USAGE (HOPE)',
                'solution' => '"Given up hope" means stopped believing that this good thing would happen.',
                'options' => [
                    ['stopped believing that this good thing would happen', true],
                    ['wanting something politely', false],
                    ['expecting something with certainty', false],
                    ['starting a new plan', false],
                ],
            ],
            [
                'name' => 'Match "hoping against hope" with the meaning of "hope":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: STORM NAMES & WORD USAGE (HOPE)',
                'solution' => '"Hoping against hope" means wishing for something to happen even though it is very unlikely.',
                'options' => [
                    ['wishing for something to happen although it is very unlikely', true],
                    ['certain to happen soon', false],
                    ['refusing to think about the future', false],
                    ['asking politely for permission', false],
                ],
            ],
            [
                'name' => 'Identify whether "hope" is used as a verb or a noun in: "I hope it passes quickly."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: STORM NAMES & WORD USAGE (HOPE)',
                'solution' => 'Following the subject "I", "hope" expresses the action/state of wishing, so it is a Verb.',
                'options' => [
                    ['Verb', true],
                    ['Noun', false],
                ],
            ],

            // Non-Defining Relative Clauses, Negatives for Emphasis & Metaphors (Q21-Q28)
            [
                'name' => 'Join using "whose": These sportspersons, _______ performance has been excellent, are going to meet the President.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: RELATIVE CLAUSES, NEGATIVES & METAPHORS',
                'solution' => '"Whose" shows possession ("their performance").',
                'options' => [
                    ['whose', true],
                    ['who', false],
                    ['which', false],
                    ['whom', false],
                ],
            ],
            [
                'name' => 'Rewrite using a relative pronoun: The house, _______ was the only one in the entire valley, sat on the crest of a low hill.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: RELATIVE CLAUSES, NEGATIVES & METAPHORS',
                'solution' => 'For a non-defining relative clause referring to a thing ("The house"), use "which" after a comma.',
                'options' => [
                    ['which', true],
                    ['who', false],
                    ['whom', false],
                    ['whose', false],
                ],
            ],
            [
                'name' => 'Identify the emphatic negative sentence in "A Letter to God" meaning "The letter was addressed to God himself":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: RELATIVE CLAUSES, NEGATIVES & METAPHORS',
                'solution' => '"Nothing less than a letter to God" uses "Nothing less than" to emphasise how extraordinary the letter was.',
                'options' => [
                    ['It was nothing less than a letter to God.', true],
                    ['He wrote a letter to the postmaster.', false],
                    ['There was no stamp on the envelope.', false],
                    ['He did not know where the post office stood.', false],
                ],
            ],
            [
                'name' => 'Identify the emphatic negative sentence in "A Letter to God" meaning "The postman saw this address for the first time in his career":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: RELATIVE CLAUSES, NEGATIVES & METAPHORS',
                'solution' => '"Never in his career as a postman had he known that address" uses "Never in his career" for strong emphasis.',
                'options' => [
                    ['Never in his career as a postman had he known that address.', true],
                    ['He always delivered letters to that address.', false],
                    ['He looked at the envelope quietly.', false],
                    ['No postman worked in that town.', false],
                ],
            ],
            [
                'name' => 'Identify the metaphor used for huge clouds in "A Letter to God":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: RELATIVE CLAUSES, NEGATIVES & METAPHORS',
                'solution' => 'In the story, massive approaching clouds are described metaphorically as "huge mountains of clouds".',
                'options' => [
                    ['"huge mountains of clouds"', true],
                    ['"soft pillows of cotton"', false],
                    ['"silver birds in the sky"', false],
                    ['"quiet pools of water"', false],
                ],
            ],
            [
                'name' => 'Identify the metaphor used for locusts in "A Letter to God":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: RELATIVE CLAUSES, NEGATIVES & METAPHORS',
                'solution' => 'In the story, locusts are referred to as "a plague of locusts" to convey widespread destruction.',
                'options' => [
                    ['"a plague of locusts"', true],
                    ['"a gentle breeze"', false],
                    ['"a flock of sparrows"', false],
                    ['"a shower of blossoms"', false],
                ],
            ],
            [
                'name' => 'Identify the poetic device in "Dust of Snow" where a crow and hemlock tree represent sorrow or gloom:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: RELATIVE CLAUSES, NEGATIVES & METAPHORS',
                'solution' => 'Using concrete images (a crow and a hemlock tree) to represent abstract ideas like gloom or ill omen is Symbolism.',
                'options' => [
                    ['Symbolism', true],
                    ['Hyperbole', false],
                    ['Onomatopoeia', false],
                    ['Acrostic', false],
                ],
            ],
            [
                'name' => 'What is the rhyme scheme of Robert Frost\'s "Fire and Ice"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: RELATIVE CLAUSES, NEGATIVES & METAPHORS',
                'solution' => '"Fire and Ice" follows the interlocking nine-line rhyme scheme ABA ABC BCB.',
                'options' => [
                    ['ABA ABC BCB', true],
                    ['AABB CCDD', false],
                    ['AAAA BBBB', false],
                    ['ABBA CDDC', false],
                ],
            ],

            // Unit Knowledge & Poetic Devices Checks (Q29-Q42)
            [
                'name' => 'In "A Letter to God", what was the only thing Lencho\'s ripe cornfield needed at the start of the story?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'The earth needed only "a downpour or at least a shower".',
                'options' => [
                    ['A downpour or at least a shower', true],
                    ['A heavy snowstorm', false],
                    ['A high stone wall', false],
                    ['A flock of sheep', false],
                ],
            ],
            [
                'name' => 'Why did Lencho compare the large raindrops to ten-cent pieces and little ones to fives?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Because timely rain meant a rich harvest and prosperity, just like money.',
                'options' => [
                    ['Because timely rain meant a rich harvest and prosperity, just like money', true],
                    ['Because the raindrops were literally made of metal', false],
                    ['Because he wanted to buy silver coins', false],
                    ['Because his children collected coins in the rain', false],
                ],
            ],
            [
                'name' => 'How did the postmaster gather the seventy pesos sent to Lencho?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'He contributed part of his own salary, collected money from post office employees, and asked several friends to give for an act of charity.',
                'options' => [
                    ['He gave part of his salary, collected from employees, and asked friends to give for charity', true],
                    ['He withdrew the money from Lencho\'s own bank account', false],
                    ['He borrowed gold coins from the village mayor', false],
                    ['He sold old stamps at a market fair', false],
                ],
            ],
            [
                'name' => 'Which adjectives best describe Lencho in "A Letter to God"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Lencho is unquestioning and naive in his faith, yet ungrateful toward the postal workers who helped him.',
                'options' => [
                    ['Unquestioning, naive, and ungrateful toward the postal workers', true],
                    ['Greedy, lazy, and dishonest', false],
                    ['Fearful, timid, and silent', false],
                    ['Cynical and faithless', false],
                ],
            ],
            [
                'name' => 'In "Dust of Snow", how much of the day was saved by the falling dust of snow?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'The poem states it saved "some part / Of a day I had rued".',
                'options' => [
                    ['"some part / Of a day I had rued"', true],
                    ['"none of the day"', false],
                    ['"an entire week"', false],
                    ['"only five seconds"', false],
                ],
            ],
            [
                'name' => 'Why did Robert Frost choose a crow and a hemlock tree instead of a songbird and an oak in "Dust of Snow"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'To show that even aspects of nature usually linked with gloom or ill omen can spark unexpected joy and renewal.',
                'options' => [
                    ['To show that even elements linked with gloom or ill omen can spark unexpected joy and renewal', true],
                    ['Because he disliked songbirds and oak trees', false],
                    ['Because crows only sit on hemlock trees in winter', false],
                    ['To warn readers never to walk outdoors', false],
                ],
            ],
            [
                'name' => 'In "Fire and Ice", which element does the speaker initially favour, and why?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'He initially favours fire, because from what he has "tasted of desire" he knows how destructive passion and greed can be.',
                'options' => [
                    ['Fire, because from what he has "tasted of desire" he knows how destructive passion and greed are', true],
                    ['Ice, because he enjoys cold winter weather', false],
                    ['Neither element, because the world lasts forever', false],
                    ['Fire, because it warms cold houses', false],
                ],
            ],
            [
                'name' => 'Why does the speaker in "Fire and Ice" say ice "Is also great / And would suffice" if the world had to perish twice?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Because cold hatred, indifference, and intolerance are equally powerful forces of destruction.',
                'options' => [
                    ['Because cold hatred, indifference, and intolerance are equally powerful forces of destruction', true],
                    ['Because ice melts quickly into water', false],
                    ['Because winter is longer than summer', false],
                    ['Because frost ruins apple orchards only', false],
                ],
            ],
            [
                'name' => 'What does "intimately" mean in "Lencho, who knew his fields intimately"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Intimately" means closely, thoroughly, and deeply.',
                'options' => [
                    ['Closely, thoroughly, and deeply', true],
                    ['Barely or vaguely', false],
                    ['From a great distance', false],
                    ['Carelessly', false],
                ],
            ],
            [
                'name' => 'What does "solitary" mean in "that solitary house in the middle of the valley"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Solitary" means single, lonely, and isolated.',
                'options' => [
                    ['Single, lonely, and isolated', true],
                    ['Crowded and noisy', false],
                    ['Brightly painted', false],
                    ['Wooden and small', false],
                ],
            ],
            [
                'name' => 'What does "resolution" mean in "he stuck to his resolution"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Resolution" means a firm decision to do or not do something.',
                'options' => [
                    ['A firm decision to do something', true],
                    ['Sudden hesitation', false],
                    ['An angry argument', false],
                    ['A postal stamp', false],
                ],
            ],
            [
                'name' => 'What does "affixed" mean in "affixed to the envelope"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Affixed" means stuck, attached, or fastened.',
                'options' => [
                    ['Stuck, attached, or fastened', true],
                    ['Torn off quickly', false],
                    ['Hidden inside', false],
                    ['Erased completely', false],
                ],
            ],
            [
                'name' => 'What does "counterfoil" mean in the Money Order activity?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'A "counterfoil" is the detachable part of a receipt or form kept by the sender as a record.',
                'options' => [
                    ['The detachable part of a receipt or form kept by the sender as a record', true],
                    ['A stamp pad at the post office', false],
                    ['A metal coin worth ten cents', false],
                    ['A sealed envelope flap', false],
                ],
            ],
            [
                'name' => 'On a Money Order form, who signs the form besides the sender?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Besides the sender, the payee (receiver) signs, along with a witness/identifier and the paying official.',
                'options' => [
                    ['The payee (receiver), and a witness/identifier and paying official', true],
                    ['Nobody else signs the form', false],
                    ['Only the town mayor', false],
                    ['Only the train guard', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Water-Harvesting Poster: Which option presents a clear public awareness poster on summer conservation and rainwater harvesting?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Poster, Character Contrast, Vocabulary, Clauses, Negatives, Hope & Frost)',
                'solution' => 'An effective poster includes a strong headline, practical tips, a memorable slogan, and an issuer line.',
                'options' => [
                    ['HARVEST RAIN, SAVE SUMMER! | Collect rooftop runoff, mulch garden soil, and close dripping taps. | "Save Water Today, Secure Tomorrow!" | Civic Youth Forum.', true],
                    ['Dear Diary, Frost ruined the apple trees.', false],
                    ['To The Postmaster, Send a nursery delivery.', false],
                    ['Gale, typhoon, hurricane, whirlwind.', false],
                ],
            ],
            [
                'name' => 'Character Contrast Paragraph: Which option best compares Lencho with the Postmaster?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Poster, Character Contrast, Vocabulary, Clauses, Negatives, Hope & Frost)',
                'solution' => 'A strong comparison highlights Lencho\'s unquestioning faith yet quick suspicion alongside the Postmaster\'s empathy, generosity, and care.',
                'options' => [
                    ['While Lencho shows unquestioning faith in God, he ironically suspects the kind humans who helped him. In contrast, the Postmaster acts with empathy and generosity to preserve Lencho\'s faith.', true],
                    ['Lencho and the Postmaster both hated farming and mail.', false],
                    ['The Postmaster stole 30 pesos from Lencho\'s envelope.', false],
                    ['Lencho thanked every postal clerk warmly.', false],
                ],
            ],
            [
                'name' => 'Vocabulary & Storm Words: Which option uses Unit 1 words (intimately, solitary, hurricane, tornado) accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Poster, Character Contrast, Vocabulary, Clauses, Negatives, Hope & Frost)',
                'solution' => '"Solitary", "intimately", and "hurricane" / "tornado" are used accurately in context.',
                'options' => [
                    ['The grower knew his solitary orchard intimately, watching the sky anxiously when a distant hurricane threatened the coast.', true],
                    ['She ate a solitary tornado with warm tea.', false],
                    ['He intimately forgot every tree in his garden.', false],
                    ['A hurricane is a gentle spring shower.', false],
                ],
            ],
            [
                'name' => 'Non-Defining Relative Clauses: Which option combines facts accurately using non-defining relative clauses (who, whom, whose, which)?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Poster, Character Contrast, Vocabulary, Clauses, Negatives, Hope & Frost)',
                'solution' => 'Non-defining clauses use commas and match the antecedent ("sportspersons, whose...", "valley, which...", "grower, whom...").',
                'options' => [
                    ['The orchard, which lay on a quiet hill, bloomed again. The clerks, whom the grower never met, smiled warmly.', true],
                    ['The orchard, who lay on a hill, bloomed again.', false],
                    ['The clerks, which smiled warmly, helped him.', false],
                    ['The grower, whose planted apples, was elderly.', false],
                ],
            ],
            [
                'name' => 'Negatives for Emphasis: Which option uses negative words (no, not, nothing, never) to emphasise surprise or focus?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Poster, Character Contrast, Vocabulary, Clauses, Negatives, Hope & Frost)',
                'solution' => '"Never had the clerks seen...", "nothing less than...", and "not a single..." use negatives emphatically.',
                'options' => [
                    ['Never had the clerks seen such an address—it was nothing less than a plea to "The Rainmaker", and not a single clerk hesitated to help.', true],
                    ['The clerks had no envelopes in the drawer.', false],
                    ['He did not walk to the post office on Sunday.', false],
                    ['There is no apple tree in that town.', false],
                ],
            ],
            [
                'name' => 'Different Uses of "Hope": Which option uses "hope" as a verb, as a noun, and politely to soften a remark?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Poster, Character Contrast, Vocabulary, Clauses, Negatives, Hope & Frost)',
                'solution' => '"I hope it rains" (verb), "a ray of hope" (noun), and "I hope you don\'t mind" (polite softening) show all three uses.',
                'options' => [
                    ['I hope the saplings grow (verb). Their kindness brought a ray of hope (noun). I hope you don\'t mind my asking (polite).', true],
                    ['Hope is a four-letter word in English.', false],
                    ['She hoped the hope with hoping.', false],
                    ['They hope yesterday that frost stopped.', false],
                ],
            ],
            [
                'name' => 'Small Moments & Big Shifts: Which option reflects on how a tiny, unexpected moment in nature shifts mood from regret to gratitude?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Poster, Character Contrast, Vocabulary, Clauses, Negatives, Hope & Frost)',
                'solution' => 'Just like Frost\'s dust of snow, a brief natural sight can interrupt gloomy thoughts and restore gratitude.',
                'options' => [
                    ['A brief, unexpected moment—such as snow falling from a branch or blossoms in a breeze—can break a cycle of regret and restore gratitude for the day.', true],
                    ['Only major festivals can change a person\'s gloomy mood.', false],
                    ['Crows and hemlock trees always make people sadder.', false],
                    ['Nature never notices human emotions.', false],
                ],
            ],
            [
                'name' => 'Desire, Hatred & Self-Control: Which option explains what Frost\'s "Fire and Ice" teaches about controlling destructive emotions?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Poster, Character Contrast, Vocabulary, Clauses, Negatives, Hope & Frost)',
                'solution' => 'Unchecked desire/greed (fire) and cold hatred/indifference (ice) destroy relationships and the world; self-control and warmth protect peace.',
                'options' => [
                    ['"Fire and Ice" warns that unchecked greed (fire) and cold hatred (ice) are equally destructive, urging us to practise self-control, patience, and empathy.', true],
                    ['"Fire and Ice" teaches that hatred is harmless.', false],
                    ['Greed helps communities grow stronger and kinder.', false],
                    ['Only physical volcanoes can harm human relationships.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'A Letter to God, Assessment-1',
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
