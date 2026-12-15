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

class Class10Chapter9TheProposalAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("The Proposal, Assessment-1") under CBSE/NCERT -> Class 10 -> English -> Chapter 9: The Proposal.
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
                'name' => 'Chapter 9: The Proposal',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'At a neighbourhood chess club, two regular players spent nearly twenty minutes arguing over whether a wooden clock had been set five seconds late before the match even started. '
            .'A third member quietly moved the king to begin play, and both opponents leaned over the board with complete focus. '
            .'By the end of the game they were discussing tactics warmly over tea.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'While preparing a school drama rehearsal, two classmates disagreed over whether a cardboard crown looked shinier in afternoon sunlight or under stage lamps. '
            .'Their director suggested testing both under the actual lights so they could see clearly. '
            .'Once the lamp shone on the crown, the disagreement ended in laughter and rehearsal moved smoothly ahead.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'What did two regular players argue over for nearly twenty minutes at a neighbourhood chess club?',
                'description' => $passage1,
                'solution' => 'They argued over whether a wooden clock had been set five seconds late before the match even started.',
                'options' => [
                    ['Whether a wooden clock had been set five seconds late before the match started', true],
                    ['Which opponent should pour the evening tea', false],
                    ['Who owned the wooden chess table outside', false],
                    ['Whether a knight could jump across two boards', false],
                ],
            ],
            [
                'name' => 'Who quietly moved the king to begin play, and what did both opponents do next?',
                'description' => $passage1,
                'solution' => 'A third member quietly moved the king, and both opponents leaned over the board with complete focus.',
                'options' => [
                    ['A third member; both opponents leaned over the board with complete focus', true],
                    ['The club janitor; both opponents left the room angrily', false],
                    ['A passing child; both opponents threw the pieces away', false],
                    ['The club treasurer; both opponents slept on the bench', false],
                ],
            ],
            [
                'name' => 'How were the two players speaking by the end of the game?',
                'description' => $passage1,
                'solution' => 'They were discussing tactics warmly over tea.',
                'options' => [
                    ['Discussing tactics warmly over tea', true],
                    ['Shouting insults across the doorway', false],
                    ['Refusing to look at each other ever again', false],
                    ['Complaining silently to the club secretary', false],
                ],
            ],
            [
                'name' => 'What kind of club was it?',
                'description' => $passage1,
                'solution' => 'The opening sentence calls it "a neighbourhood chess club".',
                'options' => [
                    ['A neighbourhood chess club', true],
                    ['A school science club', false],
                    ['A coastal rowing club', false],
                    ['An evening reading circle', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Both opponents leaned over the board with complete _______.',
                'description' => $passage1,
                'solution' => 'The passage says: "leaned over the board with complete focus."',
                'options' => [
                    ['focus', true],
                    ['anger', false],
                    ['panic', false],
                    ['boredom', false],
                ],
            ],
            [
                'name' => 'True or False: The chess match never started because the argument lasted all evening.',
                'description' => $passage1,
                'solution' => 'False. A third member quietly moved the king to begin play, and they finished the game warmly over tea.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'What did two classmates disagree over while preparing a school drama rehearsal?',
                'description' => $passage2,
                'solution' => 'They disagreed over whether a cardboard crown looked shinier in afternoon sunlight or under stage lamps.',
                'options' => [
                    ['Whether a cardboard crown looked shinier in afternoon sunlight or under stage lamps', true],
                    ['Whether the hero should ride a bicycle onto the stage', false],
                    ['Who should rewrite the final scene of the play', false],
                    ['How many chairs to arrange in the front row', false],
                ],
            ],
            [
                'name' => 'What did their director suggest so they could see clearly?',
                'description' => $passage2,
                'solution' => 'Their director suggested testing both under the actual lights so they could see clearly.',
                'options' => [
                    ['Testing both under the actual lights so they could see clearly', true],
                    ['Cancelling the rehearsal until next month', false],
                    ['Throwing the cardboard crown into the dustbin', false],
                    ['Painting the entire stage bright yellow', false],
                ],
            ],
            [
                'name' => 'What happened once the lamp shone on the crown?',
                'description' => $passage2,
                'solution' => 'The disagreement ended in laughter and rehearsal moved smoothly ahead.',
                'options' => [
                    ['The disagreement ended in laughter and rehearsal moved smoothly ahead', true],
                    ['The lamp shattered and ended the rehearsal early', false],
                    ['Both classmates argued even louder than before', false],
                    ['The director refused to continue the play', false],
                ],
            ],
            [
                'name' => 'What material was the crown made of?',
                'description' => $passage2,
                'solution' => 'The passage says: "a cardboard crown".',
                'options' => [
                    ['Cardboard', true],
                    ['Brass', false],
                    ['Silver', false],
                    ['Plastic', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What is the main message of this passage?',
                'description' => $passage2,
                'solution' => 'Testing ideas calmly and keeping a light mood resolves minor disputes quickly.',
                'options' => [
                    ['Testing ideas calmly and keeping a light mood resolves minor disputes quickly', true],
                    ['Cardboard crowns shine brightly without any light', false],
                    ['Drama rehearsals always stop over lighting', false],
                ],
            ],
            [
                'name' => 'True or False: The director scolded both classmates loudly instead of testing the crown.',
                'description' => $passage2,
                'solution' => 'False. The director calmly suggested testing both under the actual lights.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Vocabulary, Idioms & Heteronyms (Q13-Q20)
            [
                'name' => 'Match "implore" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Heteronyms)',
                'solution' => '"Implore" means beg or plead earnestly.',
                'options' => [
                    ['beg or plead earnestly', true],
                    ['refuse to listen', false],
                    ['shout angrily', false],
                    ['walk away quietly', false],
                ],
            ],
            [
                'name' => 'Match "interfere" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Heteronyms)',
                'solution' => '"Interfere" means meddle or get involved where not wanted.',
                'options' => [
                    ['meddle or get involved where not wanted', true],
                    ['step back quietly', false],
                    ['agree immediately', false],
                    ['apologise politely', false],
                ],
            ],
            [
                'name' => 'Match "thoroughbred" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Heteronyms)',
                'solution' => '"Thoroughbred" means bred from pure or well-known stock, especially horses or dogs.',
                'options' => [
                    ['bred from pure or well-known stock, especially horses or dogs', true],
                    ['mixed and unknown', false],
                    ['wild and untamed', false],
                    ['slow and clumsy', false],
                ],
            ],
            [
                'name' => 'Match "misfortune" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Heteronyms)',
                'solution' => '"Misfortune" means bad luck or an unfortunate event.',
                'options' => [
                    ['bad luck or an unfortunate event', true],
                    ['great wealth', false],
                    ['sudden celebration', false],
                    ['good timing', false],
                ],
            ],
            [
                'name' => 'Match "malicious" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Heteronyms)',
                'solution' => '"Malicious" means intending or showing spite or harm.',
                'options' => [
                    ['intending or showing spite or harm', true],
                    ['kind and forgiving', false],
                    ['cheerful and honest', false],
                    ['gentle and patient', false],
                ],
            ],
            [
                'name' => 'Match "accustomed" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Heteronyms)',
                'solution' => '"Accustomed" means used to or familiar with something.',
                'options' => [
                    ['used to or familiar with something', true],
                    ['shocked by', false],
                    ['afraid of', false],
                    ['careless about', false],
                ],
            ],
            [
                'name' => 'In "They were too close to the door to close it", which word is pronounced with a /z/ sound?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Heteronyms)',
                'solution' => 'The verb "close" (meaning shut) ends with a /z/ sound, whereas the adjective "close" (meaning near) ends with /s/.',
                'options' => [
                    ['close (verb)', true],
                    ['close (adjective)', false],
                ],
            ],
            [
                'name' => 'In "Since there is no time like the present, she thought it was time to present the present", which word has stress on the second syllable?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Heteronyms)',
                'solution' => 'The verb "present" (meaning offer/give formally) is stressed on the second syllable (pre-SENT).',
                'options' => [
                    ['present (verb)', true],
                    ['present (noun—gift)', false],
                ],
            ],

            // Section B — Phrases, Reported Speech & Play Details (Q21-Q28)
            [
                'name' => 'In reported speech, to report a question, we commonly use the reporting verb "asked"; to report a statement, we use verbs like "said / declared / told"—true or false?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Phrases, Reported Speech & Play Details)',
                'solution' => 'True. Questions use reporting verbs like "asked/inquired", while statements use "said/declared/told".',
                'options' => [
                    ['True', true],
                    ['False', false],
                ],
            ],
            [
                'name' => 'When a present continuous verb like "am getting" in direct speech shifts to past continuous in reported speech, what does it become?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Phrases, Reported Speech & Play Details)',
                'solution' => 'Present continuous "am getting" backshifts to past continuous "was getting" (with third-person subject).',
                'options' => [
                    ['was getting', true],
                    ['is gotten', false],
                    ['will get', false],
                    ['has got', false],
                ],
            ],
            [
                'name' => 'When a present tense verb in direct speech shifts to past tense in reported speech, what tense change occurs?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Phrases, Reported Speech & Play Details)',
                'solution' => 'The verb backshifts from present to past tense.',
                'options' => [
                    ['present to past', true],
                    ['future to present', false],
                    ['past to future', false],
                    ['no change is ever allowed', false],
                ],
            ],
            [
                'name' => 'In reported speech, first-person pronouns like I, me, our, and mine change according to whom?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Phrases, Reported Speech & Play Details)',
                'solution' => 'They change according to the subject or speaker referenced in the reporting clause.',
                'options' => [
                    ['the subject or object of the reporting verb', true],
                    ['remain unchanged', false],
                    ['always become "they"', false],
                    ['always become "it"', false],
                ],
            ],
            [
                'name' => 'In "The Proposal", what did Lomov say about how his aunt\'s grandmother had granted Oxen Meadows?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Phrases, Reported Speech & Play Details)',
                'solution' => 'She gave free use of the Meadows in perpetuity to the peasants of Chubukov\'s father\'s grandfather in return for making bricks.',
                'options' => [
                    ['Free use in perpetuity to Chubukov\'s ancestors\' peasants in return for making bricks', true],
                    ['Sold them to Chubukov for three hundred silver coins', false],
                    ['Lost them in a card game last winter', false],
                    ['Donated them permanently to the town council', false],
                ],
            ],
            [
                'name' => 'Why did Natalya wail and ask her father to fetch Lomov back after he left?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Phrases, Reported Speech & Play Details)',
                'solution' => 'Because Chubukov told her Lomov had come to propose to her in marriage.',
                'options' => [
                    ['Because Chubukov told her Lomov had come to propose to her in marriage', true],
                    ['Because she realised Lomov had borrowed her umbrella', false],
                    ['Because she wanted to apologise for Squeezer running away', false],
                    ['Because her aunt was arriving from South Street', false],
                ],
            ],
            [
                'name' => 'What did Chubukov threaten to do when he felt overwhelmed by joy or exasperation during the play?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Phrases, Reported Speech & Play Details)',
                'solution' => 'He cried he would shoot himself, hang himself, or cut his throat—and then hurried to get them married and have champagne.',
                'options' => [
                    ['He cried he\'d shoot, hang, or cut his throat, then hurried to bless them and call for champagne', true],
                    ['He calmly walked out of the house to read a book', false],
                    ['He threatened to sell both farms and move to Moscow', false],
                    ['He demanded Lomov sign a deed before drinking tea', false],
                ],
            ],
            [
                'name' => 'How did Natalya excuse her appearance when she first entered to greet Lomov?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Phrases, Reported Speech & Play Details)',
                'solution' => 'She said to excuse her apron and neglige because they were shelling peas for drying.',
                'options' => [
                    ['She said to excuse her apron and neglige because they were shelling peas for drying', true],
                    ['She explained she had just returned from a horseback hunt', false],
                    ['She said she was painting the courtyard fence', false],
                    ['She claimed her tailor lost her evening gown', false],
                ],
            ],

            // Section B — Unit Knowledge Checks (Q29-Q42)
            [
                'name' => 'What does "neglige" mean in Natalya\'s opening lines?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge Checks)',
                'solution' => '"Neglige" refers to informal or casual home attire.',
                'options' => [
                    ['informal or casual home attire', true],
                    ['formal evening gown', false],
                    ['riding boots', false],
                    ['winter fur coat', false],
                ],
            ],
            [
                'name' => 'Why did Lomov say he hesitated to look for "an ideal, or for real love" before proposing?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge Checks)',
                'solution' => 'He felt if he waited for an ideal he would never marry, whereas Natalya was a good housekeeper, not bad-looking, and well-educated.',
                'options' => [
                    ['He feared he\'d never marry; Natalya was a good housekeeper, not bad-looking, and well-educated', true],
                    ['He disliked speaking to strangers in the village', false],
                    ['He believed love existed only in ballads and plays', false],
                    ['He planned to marry someone from another country next year', false],
                ],
            ],
            [
                'name' => 'What did Chubukov say about Natalya\'s feelings toward Lomov when Lomov asked about her consent?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge Checks)',
                'solution' => 'He claimed she was in love and like a lovesick cat.',
                'options' => [
                    ['He claimed she was in love and like a lovesick cat', true],
                    ['He warned Lomov that Natalya despised him', false],
                    ['He said Natalya was already engaged to someone else', false],
                    ['He insisted Natalya wanted to move to London', false],
                ],
            ],
            [
                'name' => 'What insults did Lomov, Natalya, and Chubukov hurl at each other\'s families and characters during their quarrel?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge Checks)',
                'solution' => 'They called each other grabbers, pettifoggers, intriguers, milksops, fools, and insulted past relatives\' habits and health.',
                'options' => [
                    ['Grabbers, pettifoggers, intriguers, milksops, fools, and insults about relatives\' habits and health', true],
                    ['Poets, scholars, heroes, and loyal friends', false],
                    ['Lazy fishermen and clumsy sailors', false],
                    ['They politely complimented each other\'s ancestors', false],
                ],
            ],
            [
                'name' => 'According to the Russian wedding passage, what happens to the bride and the bride\'s shoe at the reception?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge Checks)',
                'solution' => 'The bride gets "stolen" (by the groom\'s friends) and the groom must pay a fee to find her, plus pay the bride\'s friends for her stolen shoe.',
                'options' => [
                    ['The bride is "stolen" and her shoe taken; the groom must pay a fee to find her and recover the shoe', true],
                    ['Both are locked inside a carriage until midnight', false],
                    ['The bride races the groom around the city square', false],
                    ['Guests hide the wedding cake behind the door', false],
                ],
            ],
            [
                'name' => 'How long does a Russian wedding usually last according to the passage, and what precedes the reception?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge Checks)',
                'solution' => 'It lasts two days (sometimes up to a week), preceded by a car procession, registration, and a two- or three-hour tour of city sights.',
                'options' => [
                    ['Two days (sometimes a week); car procession, registration, and a tour of city sights', true],
                    ['One hour only; a silent walk around the park', false],
                    ['Ten days; a river voyage across the sea', false],
                    ['One morning; a formal horse race', false],
                ],
            ],
            [
                'name' => 'What happens during a wedding toast in a Russian reception?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge Checks)',
                'solution' => 'A close friend or relative wishes the couple, everyone raises a glass and drinks together, and the groom is asked to kiss the bride.',
                'options' => [
                    ['A friend/relative wishes the couple, all raise glasses together, and the groom is asked to kiss the bride', true],
                    ['Guests sit silently without speaking for an hour', false],
                    ['Only the bride speaks while everyone leaves the hall', false],
                    ['Musicians stop playing for the rest of the night', false],
                ],
            ],
            [
                'name' => 'Where does the main stress fall in dictionary syllable-stress words like "palpitations", "pedigree", "principle", and "evidence"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge Checks)',
                'solution' => 'Primary stress falls on the main stressed syllable as marked in a dictionary (e.g., PED-i-gree, PRIN-ci-ple, EV-i-dence, pal-pi-TA-tions).',
                'options' => [
                    ['On the primary stressed syllable marked in a dictionary (e.g., PED-i-gree, pal-pi-TA-tions)', true],
                    ['Always on the very last letter of every word', false],
                    ['Equally with zero stress on every syllable', false],
                    ['Always on silent letters only', false],
                ],
            ],
            [
                'name' => 'What does "wizen-faced" mean in Chubukov\'s exclamation?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge Checks)',
                'solution' => '"Wizen-faced" means having a shrivelled, wrinkled, or dried-up face.',
                'options' => [
                    ['having a shrivelled, wrinkled, or dried-up face', true],
                    ['bright and rosy', false],
                    ['young and smooth', false],
                    ['calm and smiling', false],
                ],
            ],
            [
                'name' => 'What does "frump" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge Checks)',
                'solution' => '"Frump" means a dowdy, unattractive, or dull-looking woman.',
                'options' => [
                    ['a dowdy, unattractive, or dull-looking woman', true],
                    ['a royal princess', false],
                    ['a famous actress', false],
                    ['a clever lawyer', false],
                ],
            ],
            [
                'name' => 'What does "intriguer" mean when Lomov calls Chubukov an intriguer?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge Checks)',
                'solution' => '"Intriguer" means a schemer or plotter.',
                'options' => [
                    ['a schemer or plotter', true],
                    ['a peaceful judge', false],
                    ['a generous neighbour', false],
                    ['an honest farmer', false],
                ],
            ],
            [
                'name' => 'What does "threshing-machine" refer to in Natalya\'s speech?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge Checks)',
                'solution' => 'It is a machine used to separate grain from stalks/husks, which they had lent to Lomov.',
                'options' => [
                    ['a machine used to separate grain from stalks/husks, lent to Lomov', true],
                    ['a wooden sled used in winter', false],
                    ['a water pump for the garden', false],
                    ['a horse-drawn wedding carriage', false],
                ],
            ],
            [
                'name' => 'What does "blackcock" mean when Lomov talks about hunting after the harvest?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge Checks)',
                'solution' => '"Blackcock" is a type of game bird.',
                'options' => [
                    ['a type of game bird', true],
                    ['a black horse', false],
                    ['a hunting dog', false],
                    ['a leather boot', false],
                ],
            ],
            [
                'name' => 'Why does the play end with Chubukov calling for champagne while Natalya and Lomov keep shouting "Worse!" and "Better!"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge Checks)',
                'solution' => 'It serves as a final comic twist showing that even after agreeing to marry, their quarrelling habit continues.',
                'options' => [
                    ['As a final comic twist showing that even after agreeing to marry, their quarrelling habit continues', true],
                    ['To prove they have completely settled every argument forever', false],
                    ['Because Chubukov forgot they were engaged', false],
                    ['To signal that a fire broke out in the parlour', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Five-Line Play Scene: Which option best demonstrates dramatic dialogue with stage directions showing two characters disagreeing and making up?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Drama, Reflection, Reported Speech & Culture)',
                'solution' => 'Effective dramatic dialogue includes character labels, bracketed stage directions, a minor clash, and a warm resolution.',
                'options' => [
                    ['A (holding a banner): "The north gate!" B (pointing): "No, the south!" [Both pause, smile.] A: "Fine—let\'s tie it together."', true],
                    ['They talked about banners for a while and then went home.', false],
                    ['A banner is made of cloth and rope.', false],
                    ['Please hang banners carefully during festivals.', false],
                ],
            ],
            [
                'name' => 'Temper & Calm Reflection: Which option best reflects how quick anger clouds judgement and staying composed helps solve problems?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Drama, Reflection, Reported Speech & Culture)',
                'solution' => 'Quick anger escalates trivial issues, while composure keeps focus on practical solutions and mutual respect.',
                'options' => [
                    ['Anger magnifies minor faults and blocks listening; staying composed keeps attention on fair, practical solutions.', true],
                    ['Losing one\'s temper immediately makes every argument disappear.', false],
                    ['Staying calm prevents people from solving any real problem.', false],
                    ['Shouting is the clearest sign of careful judgement.', false],
                ],
            ],
            [
                'name' => "Phrases from 'The Proposal' in Sentences: Which option uses 'You may take it that', 'He seems to be coming round', or 'My foot's gone to sleep' accurately?",
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Drama, Reflection, Reported Speech & Culture)',
                'solution' => 'Each phrase matches its idiomatic sense: assume, recovering/calming, and numb/tingling foot.',
                'options' => [
                    ['You may take it that the rehearsal starts at four; he seems to be coming round after resting, while my foot\'s gone to sleep.', true],
                    ['He seems to be coming round means he bought a square clock.', false],
                    ['My foot\'s gone to sleep so I put it under a blanket with a pillow.', false],
                    ['You may take it that means leave the parcel outside.', false],
                ],
            ],
            [
                'name' => 'Direct Speech to Reported Speech: Convert LOMOV: "Honoured Stepan Stepanovitch, do you think I may count on her consent?"',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Drama, Reflection, Reported Speech & Culture)',
                'solution' => '"Honoured" becomes "respectfully"; yes/no question uses "if/whether"; "do you think" -> "he thought"; "may" -> "might".',
                'options' => [
                    ['Lomov respectfully asked Stepan Stepanovitch if he thought he might count on her consent.', true],
                    ['Lomov shouted at Stepan Stepanovitch do you think I may count on her consent.', false],
                    ['Lomov said that he counts on her consent yesterday.', false],
                    ['Lomov asked honoured Stepan whether I can count on your consent.', false],
                ],
            ],
            [
                'name' => 'Heteronyms in Sentences: Which option correctly uses "close" or "present" with two contrasting meanings?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Drama, Reflection, Reported Speech & Culture)',
                'solution' => 'Heteronyms share spelling while differing in meaning and pronunciation (e.g., present = gift vs. present = offer formally).',
                'options' => [
                    ['She stepped forward to present the birthday present at the present moment.', true],
                    ['She opened the window and then opened the door.', false],
                    ['The player moved the clock and then stopped the clock.', false],
                    ['He walked quickly and spoke quickly.', false],
                ],
            ],
            [
                'name' => "Characters in 'The Proposal': Which option best describes how Lomov, Natalya, and Chubukov each act stubbornly over minor matters?",
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Drama, Reflection, Reported Speech & Culture)',
                'solution' => 'Lomov insists on legal rights, Natalya fiercely defends pride and possessions, and Chubukov escalates quarrels with loud insults.',
                'options' => [
                    ['Lomov clings to petty land rights, Natalya guards pride over meadows and dogs, and Chubukov fuels the shouting with insults.', true],
                    ['All three quietly yield their opinions to avoid upsetting one another.', false],
                    ['Natalya refuses to discuss Oxen Meadows or hunting dogs.', false],
                    ['Chubukov acts as a silent, neutral referee throughout the play.', false],
                ],
            ],
            [
                'name' => "Romantic Comedy & Farce Elements: Which option best explains why 'The Proposal' feels like a lively, exaggerated farce?",
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Drama, Reflection, Reported Speech & Culture)',
                'solution' => 'Fainting spells, rapid mood swings, absurd insults, and resuming arguments after engagement create lively farce.',
                'options' => [
                    ['Rapid mood swings, dramatic fainting, absurd insults, and quarrelling even during engagement turn the proposal into farce.', true],
                    ['Solemn speeches and tragic losses give the play a bleak tone.', false],
                    ['Slow, quiet dialogue keeps the characters calm from start to finish.', false],
                    ['The play avoids humour and teaches farming techniques only.', false],
                ],
            ],
            [
                'name' => 'Wedding Traditions & Celebrations: Which option accurately notes a similarity and a difference between Russian wedding customs and Indian celebrations?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Drama, Reflection, Reported Speech & Culture)',
                'solution' => 'Both feature playful games and family joy (e.g., shoe-stealing rituals), while differing in specific customs like city tours and wine toasts.',
                'options' => [
                    ['Both feature playful shoe-stealing games and lively family joy, while Russian receptions include city tours and wine toasts.', true],
                    ['Neither culture invites friends or relatives to wedding celebrations.', false],
                    ['Indian weddings forbid music while Russian weddings forbid toasts.', false],
                    ['Both traditions end strictly in thirty minutes without food.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'The Proposal, Assessment-1',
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
