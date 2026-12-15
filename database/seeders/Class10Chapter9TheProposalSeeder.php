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

class Class10Chapter9TheProposalSeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("The Proposal, Assessment") under CBSE/NCERT -> Class 10 -> English -> Chapter 9: The Proposal.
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
            .'Two neighbouring farmers, Harish and Mohan, had planned to discuss sharing a new irrigation pump, yet within ten minutes they were arguing loudly over whether a narrow footpath belonged to the orchard or the grain field. '
            .'Neither noticed that the sun was setting until Harish\'s youngest son reminded them that the pump still needed water pipes before morning. '
            .'Laughing at how quickly a small disagreement had taken over, the two men shook hands and walked back together.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'Before a town festival, cousins Priya and Kabir spent half an hour debating whether the main banner should hang above the north gate or the south archway. '
            .'Their aunt walked past carrying marigold garlands and asked gently whether they wanted the banner up in time for the procession. '
            .'Both cousins smiled, agreed on the south archway, and tied the garlands together in minutes.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'What had Harish and Mohan planned to discuss, and what did they argue over instead within ten minutes?',
                'description' => $passage1,
                'solution' => 'They planned to discuss sharing a new irrigation pump, but argued over whether a narrow footpath belonged to the orchard or the grain field.',
                'options' => [
                    ['Sharing a new irrigation pump; whether a narrow footpath belonged to the orchard or grain field', true],
                    ['Buying new bullocks; the colour of the farmhouse roof', false],
                    ['Planting mango trees; who owned the village well', false],
                    ['Repairing a tractor; how to sell grain in town', false],
                ],
            ],
            [
                'name' => 'Who reminded them that the pump still needed water pipes before morning, and what was happening outside?',
                'description' => $passage1,
                'solution' => 'Harish\'s youngest son reminded them, while outside the sun was setting.',
                'options' => [
                    ['Harish\'s youngest son; the sun was setting', true],
                    ['Mohan\'s elder brother; heavy snow was falling', false],
                    ['A village elder; the morning train was arriving', false],
                    ['The local postman; thick mist was rolling over the harbour', false],
                ],
            ],
            [
                'name' => 'How did the two men react once they realised what had happened?',
                'description' => $passage1,
                'solution' => 'Laughing at how quickly a small disagreement had taken over, the two men shook hands and walked back together.',
                'options' => [
                    ['They laughed, shook hands, and walked back together', true],
                    ['They stormed off in opposite directions without speaking', false],
                    ['They filed a lawsuit at the town hall', false],
                    ['They threw the water pipes into the orchard ditch', false],
                ],
            ],
            [
                'name' => 'What kind of farmers were Harish and Mohan?',
                'description' => $passage1,
                'solution' => 'The opening sentence calls them "two neighbouring farmers".',
                'options' => [
                    ['Neighbouring farmers', true],
                    ['Coastal fishermen', false],
                    ['Retired teachers', false],
                    ['Travelling merchants', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Neither noticed that the sun was setting until Harish\'s youngest son _______ them.',
                'description' => $passage1,
                'solution' => 'The passage says: "until Harish\'s youngest son reminded them".',
                'options' => [
                    ['reminded', true],
                    ['ignored', false],
                    ['scolded', false],
                    ['chased', false],
                ],
            ],
            [
                'name' => 'True or False: Harish and Mohan parted in anger without speaking again that evening.',
                'description' => $passage1,
                'solution' => 'False. They laughed, shook hands, and walked back together.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'What did cousins Priya and Kabir debate before the town festival?',
                'description' => $passage2,
                'solution' => 'They debated whether the main banner should hang above the north gate or the south archway.',
                'options' => [
                    ['Whether the main banner should hang above the north gate or the south archway', true],
                    ['Whether to serve sweets or soup at the town fair', false],
                    ['Which musician should lead the morning parade', false],
                    ['How much rent to charge for festival stalls', false],
                ],
            ],
            [
                'name' => 'What did their aunt ask gently as she walked past carrying marigold garlands?',
                'description' => $passage2,
                'solution' => 'She asked gently whether they wanted the banner up in time for the procession.',
                'options' => [
                    ['Whether they wanted the banner up in time for the procession', true],
                    ['Whether they had finished painting the north gate', false],
                    ['Where she could buy more marigold seeds', false],
                    ['Why the town festival had been cancelled', false],
                ],
            ],
            [
                'name' => 'What did both cousins do after their aunt spoke?',
                'description' => $passage2,
                'solution' => 'Both cousins smiled, agreed on the south archway, and tied the garlands together in minutes.',
                'options' => [
                    ['Smiled, agreed on the south archway, and tied the garlands together in minutes', true],
                    ['Continued arguing loudly until midnight', false],
                    ['Left the banner on the ground and walked away', false],
                    ['Asked their aunt to carry the banner alone', false],
                ],
            ],
            [
                'name' => 'Which flowers did their aunt carry?',
                'description' => $passage2,
                'solution' => 'The passage says she was "carrying marigold garlands".',
                'options' => [
                    ['Marigold', true],
                    ['Jasmine', false],
                    ['Lotus', false],
                    ['Rose', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What is the main lesson of this passage?',
                'description' => $passage2,
                'solution' => 'Getting stuck on minor arguments delays practical goals until someone brings back perspective.',
                'options' => [
                    ['Getting stuck on minor arguments delays practical goals until someone brings back perspective', true],
                    ['Marigold garlands cannot be hung near south archways', false],
                    ['Town festivals never have processions', false],
                ],
            ],
            [
                'name' => 'True or False: Priya and Kabir left the banner on the ground and walked away.',
                'description' => $passage2,
                'solution' => 'False. They agreed on the south archway and tied the garlands together in minutes.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Vocabulary, Idioms & Heteronyms (Q13-Q20)
            [
                'name' => 'Match "palpitations" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Heteronyms)',
                'solution' => '"Palpitations" means noticeably rapid, strong, or irregular heartbeats.',
                'options' => [
                    ['noticeably rapid, strong, or irregular heartbeats', true],
                    ['steady breathing', false],
                    ['calm sleep', false],
                    ['gentle laughter', false],
                ],
            ],
            [
                'name' => 'Match "in perpetuity" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Heteronyms)',
                'solution' => '"In perpetuity" means forever or for an unlimited time.',
                'options' => [
                    ['forever or for an unlimited time', true],
                    ['for one afternoon', false],
                    ['only during harvest', false],
                    ['until next Tuesday', false],
                ],
            ],
            [
                'name' => 'Match "impudent" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Heteronyms)',
                'solution' => '"Impudent" means not showing due respect for another person; bold or saucy.',
                'options' => [
                    ['not showing due respect for another person; bold/saucy', true],
                    ['very shy', false],
                    ['warm and polite', false],
                    ['quiet and humble', false],
                ],
            ],
            [
                'name' => 'Match "pettifogger" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Heteronyms)',
                'solution' => '"Pettifogger" means someone who quibbles over petty details or legalistic points.',
                'options' => [
                    ['someone who quibbles over petty details or legalistic points', true],
                    ['a generous donor', false],
                    ['a skilled carpenter', false],
                    ['a trusted judge', false],
                ],
            ],
            [
                'name' => 'Match "embezzlement" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Heteronyms)',
                'solution' => '"Embezzlement" means theft or misappropriation of funds placed in one\'s trust.',
                'options' => [
                    ['theft or misappropriation of funds placed in one\'s trust', true],
                    ['honest charity', false],
                    ['careful budgeting', false],
                    ['fair property exchange', false],
                ],
            ],
            [
                'name' => 'Match "intriguer" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Heteronyms)',
                'solution' => '"Intriguer" means someone who plots or schemes secretly.',
                'options' => [
                    ['someone who plots or schemes secretly', true],
                    ['a straightforward speaker', false],
                    ['a loyal neighbour', false],
                    ['a cheerful host', false],
                ],
            ],
            [
                'name' => 'In "They were too close to the door to close it", identify the two meanings:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Heteronyms)',
                'solution' => 'First "close" means near in distance; second "close" means shut or move together.',
                'options' => [
                    ['near in distance; shut or move together', true],
                    ['open wide; far away', false],
                    ['locked tightly; painted bright', false],
                    ['hidden behind; pushed aside', false],
                ],
            ],
            [
                'name' => 'In "Since there is no time like the present, she thought it was time to present the present", identify the three meanings:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Vocabulary, Idioms & Heteronyms)',
                'solution' => 'The three meanings are: now/current moment; give/offer formally; a gift.',
                'options' => [
                    ['now/current moment; give/offer formally; a gift', true],
                    ['past time; hide; a medal', false],
                    ['future date; buy; a ticket', false],
                    ['old rule; lose; a ring', false],
                ],
            ],

            // Section B — Phrases, Reported Speech & Play Details (Q21-Q28)
            [
                'name' => 'Match "You may take it that" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Phrases, Reported Speech & Play Details)',
                'solution' => '"You may take it that" means "You can assume or understand that".',
                'options' => [
                    ['You can assume or understand that', true],
                    ['You must throw that away', false],
                    ['You should hide that quickly', false],
                    ['You cannot believe that', false],
                ],
            ],
            [
                'name' => 'Match "He seems to be coming round" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Phrases, Reported Speech & Play Details)',
                'solution' => '"He seems to be coming round" means "He appears to be recovering consciousness or calming down".',
                'options' => [
                    ['He appears to be recovering consciousness or calming down', true],
                    ['He is walking in circles', false],
                    ['He is leaving the village', false],
                    ['He is shouting louder', false],
                ],
            ],
            [
                'name' => 'Match "My foot\'s gone to sleep" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Phrases, Reported Speech & Play Details)',
                'solution' => '"My foot\'s gone to sleep" means "My foot feels numb or tingles from poor circulation".',
                'options' => [
                    ['My foot feels numb or tingles from poor circulation', true],
                    ['My foot is resting on a pillow', false],
                    ['My shoe is missing', false],
                    ['My leg is broken in two places', false],
                ],
            ],
            [
                'name' => 'Convert to reported speech: LOMOV: "I\'m getting a noise in my ears from excitement." → Lomov said that _______ getting a noise in his ears from excitement.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Phrases, Reported Speech & Play Details)',
                'solution' => 'Pronoun "I" shifts to "he" and present continuous "am getting" backshifts to "was getting".',
                'options' => [
                    ['he was', true],
                    ['I am', false],
                    ['he will be', false],
                    ['they were', false],
                ],
            ],
            [
                'name' => 'Convert to reported speech: NATALYA: "My mowers will be there this very day!" → Natalya declared that her mowers would be there _______ very day.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Phrases, Reported Speech & Play Details)',
                'solution' => 'In reported speech, the demonstrative "this" shifts to "that".',
                'options' => [
                    ['that', true],
                    ['these', false],
                    ['those', false],
                    ['here', false],
                ],
            ],
            [
                'name' => 'In reported speech, when a direct statement has a word of respect like "Honoured Stepan Stepanovitch", what adverb is added in the reporting clause?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Phrases, Reported Speech & Play Details)',
                'solution' => 'Expressions of honour or respect are conveyed in reported speech using "respectfully".',
                'options' => [
                    ['respectfully', true],
                    ['angrily', false],
                    ['carelessly', false],
                    ['secretly', false],
                ],
            ],
            [
                'name' => 'In reported speech, what does the adverb of place "here" usually change to?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Phrases, Reported Speech & Play Details)',
                'solution' => 'In reported speech, "here" usually backshifts to "there".',
                'options' => [
                    ['there', true],
                    ['everywhere', false],
                    ['nowhere', false],
                    ['nearby', false],
                ],
            ],
            [
                'name' => 'Match "milksop" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Phrases, Reported Speech & Play Details)',
                'solution' => '"Milksop" means a weak, timid, or unmanly person.',
                'options' => [
                    ['a weak, timid, or unmanly person', true],
                    ['a milk seller', false],
                    ['a wealthy landowner', false],
                    ['a fierce hunter', false],
                ],
            ],

            // Section B — Unit Knowledge Checks (Q29-Q42)
            [
                'name' => 'In "The Proposal", who are the three characters, and what does Ivan Lomov wear when he arrives?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge Checks)',
                'solution' => 'Stepan Stepanovitch Chubukov, his 25-year-old daughter Natalya Stepanovna, and neighbour Ivan Vassilevitch Lomov; Lomov wears a dress-jacket and white gloves.',
                'options' => [
                    ['Chubukov, his daughter Natalya, and neighbour Lomov; Lomov wears a dress-jacket and white gloves', true],
                    ['A judge, a baker, and a soldier; Lomov wears a raincoat and mud boots', false],
                    ['Two brothers and their aunt; Lomov wears a sailor uniform', false],
                    ['A landlord, a teacher, and a clerk; Lomov wears riding breeches only', false],
                ],
            ],
            [
                'name' => 'What did Chubukov first suspect Lomov had come for, and what did Lomov actually ask for?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge Checks)',
                'solution' => 'Chubukov suspected Lomov had come to borrow money; Lomov actually asked for Natalya\'s hand in marriage.',
                'options' => [
                    ['Suspected he came to borrow money; Lomov asked for Natalya\'s hand in marriage', true],
                    ['Suspected he came to buy a horse; Lomov asked to sell Oxen Meadows', false],
                    ['Suspected he came to complain about dogs; Lomov asked for a job', false],
                    ['Suspected he came for dinner; Lomov asked to rent a room', false],
                ],
            ],
            [
                'name' => 'What piece of land did Lomov and Natalya quarrel over first, and how much did Natalya say it was worth?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge Checks)',
                'solution' => 'Oxen Meadows, wedged between birchwoods and Burnt Marsh; Natalya said it was about five dessiatins, worth three hundred roubles.',
                'options' => [
                    ['Oxen Meadows (between birchwoods and Burnt Marsh); about five dessiatins, worth three hundred roubles', true],
                    ['Green Valley; twenty acres worth ten thousand roubles', false],
                    ['Birchwood Estate; fifty dessiatins worth five hundred roubles', false],
                    ['Burnt Marsh Pond; one acre worth fifty roubles', false],
                ],
            ],
            [
                'name' => 'Why did Lomov feel he had to marry at age thirty-five, and what physical symptoms did he complain about?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge Checks)',
                'solution' => 'Thirty-five is a critical age and he wanted a quiet, regular life; he complained of palpitations, trembling lips, twitching eyebrow, sleeplessness, and a foot going to sleep.',
                'options' => [
                    ['35 is a critical age needing a quiet life; palpitations, trembling lips, twitching eyebrow, sleeplessness, numb foot', true],
                    ['He wanted to travel abroad; broken ankle and severe fever', false],
                    ['His father ordered him to marry; toothache and weak eyesight', false],
                    ['He felt lonely after selling his farm; sore throat and cough', false],
                ],
            ],
            [
                'name' => 'What two hunting dogs did Lomov and Natalya argue over after making up about the meadows, and how much had each cost?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge Checks)',
                'solution' => 'Lomov\'s dog Guess (bought for 125 roubles) and Chubukov\'s dog Squeezer (bought for 85 roubles).',
                'options' => [
                    ['Guess (125 roubles) and Squeezer (85 roubles)', true],
                    ['Rex (50 roubles) and Bruno (90 roubles)', false],
                    ['Volt (200 roubles) and Dash (150 roubles)', false],
                    ['Rover (100 roubles) and Spot (60 roubles)', false],
                ],
            ],
            [
                'name' => 'What flaw did Lomov claim Squeezer had, and what defects did Chubukov point out in Guess?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge Checks)',
                'solution' => 'Lomov claimed Squeezer was overshot; Chubukov said Guess was old and short in the muzzle.',
                'options' => [
                    ['Squeezer was overshot; Guess was old and short in the muzzle', true],
                    ['Squeezer was blind; Guess had a broken tail', false],
                    ['Squeezer was too tall; Guess refused to bark', false],
                    ['Squeezer was lazy; Guess feared rabbits', false],
                ],
            ],
            [
                'name' => "How did the play's ending turn comical and ironic right after Lomov fainted/collapsed and was revived?",
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge Checks)',
                'solution' => 'Chubukov hurriedly joined their hands and told them to kiss, yet Natalya and Lomov immediately resumed arguing over Squeezer vs. Guess.',
                'options' => [
                    ['Chubukov joined their hands to bless the match, yet they instantly resumed arguing over Squeezer vs. Guess', true],
                    ['Lomov apologised humbly and swore never to own another dog', false],
                    ['Natalya tore up the marriage agreement and called the police', false],
                    ['Both families moved peacefully to Oxen Meadows without another word', false],
                ],
            ],
            [
                'name' => 'According to the Russian wedding article in Before You Read, what happens at apartment landings when the groom comes to fetch the bride?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge Checks)',
                'solution' => 'The groom must answer difficult questions or riddles from the bride\'s friends—or pay cash if wrong—to move up.',
                'options' => [
                    ['He must answer difficult questions or riddles from the bride\'s friends—or pay cash if wrong—to move up', true],
                    ['He must paint the apartment door before entering', false],
                    ['He must climb a ladder through the balcony window', false],
                    ['He must bring a hunting dog as proof of wealth', false],
                ],
            ],
            [
                'name' => 'What does "hysterics" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge Checks)',
                'solution' => '"Hysterics" means uncontrollable fits of emotion, crying, or excitement.',
                'options' => [
                    ['uncontrollable fits of emotion, crying, or excitement', true],
                    ['calm silence', false],
                    ['quiet sleep', false],
                    ['careful logic', false],
                ],
            ],
            [
                'name' => 'What does "overshot" mean when describing a dog\'s jaw?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge Checks)',
                'solution' => '"Overshot" means having the upper jaw projecting past the lower jaw.',
                'options' => [
                    ['having the upper jaw projecting past the lower jaw', true],
                    ['running too fast', false],
                    ['missing a front tooth', false],
                    ['barking too loudly', false],
                ],
            ],
            [
                'name' => 'What does "pedigree" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge Checks)',
                'solution' => '"Pedigree" means the recorded line of descent of an animal or person.',
                'options' => [
                    ['the recorded line of descent of an animal or person', true],
                    ['a tree trunk', false],
                    ['a leather leash', false],
                    ['a land deed', false],
                ],
            ],
            [
                'name' => 'What does "muzzle" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge Checks)',
                'solution' => '"Muzzle" means the projecting nose and mouth of an animal.',
                'options' => [
                    ['the projecting nose and mouth of an animal', true],
                    ['a heavy chain', false],
                    ['a soft collar', false],
                    ['a wooden kennel', false],
                ],
            ],
            [
                'name' => 'What does "verst" mean in the text?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge Checks)',
                'solution' => '"Verst" is a former Russian unit of distance.',
                'options' => [
                    ['a former Russian unit of distance', true],
                    ['a type of bird', false],
                    ['a silver coin', false],
                    ['a farm tool', false],
                ],
            ],
            [
                'name' => 'What genre is Anton Chekhov\'s "The Proposal" described as?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY (Unit Knowledge Checks)',
                'solution' => '"The Proposal" is a one-act play and a farce.',
                'options' => [
                    ['a one-act play and a farce', true],
                    ['a historical tragedy', false],
                    ['an epic ballad', false],
                    ['a scientific treatise', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Anger Management Reflection: Which option best states ill effects of losing one\'s temper and practical ways to stay calm?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Reflection, Grammar, Farce & Culture)',
                'solution' => 'Quick anger clouds judgement, strains relationships, and harms health; pausing to breathe deeply and listening calmly restore perspective.',
                'options' => [
                    ['Losing temper clouds judgement, hurts relationships, and spikes stress; deep breathing and pausing before replying help restore calm.', true],
                    ['Shouting louder always resolves petty disagreements immediately.', false],
                    ['Anger has no effect on health, speech, or friendships.', false],
                    ['Ignoring everyone forever is the only way to handle tense moments.', false],
                ],
            ],
            [
                'name' => 'Qualities in a Life Partner: Which option best highlights qualities that sustain a healthy partnership?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Reflection, Grammar, Farce & Culture)',
                'solution' => 'Kindness, mutual respect, shared values, patience, and a sense of humour build lasting partnerships.',
                'options' => [
                    ['Mutual respect, kindness, shared values, patience, and humour help partners navigate disagreements gracefully.', true],
                    ['Winning arguments about land boundaries matters most in marriage.', false],
                    ['Comparing prices of hunting dogs builds lasting affection.', false],
                    ['Shouting insults proves deep commitment to a partner.', false],
                ],
            ],
            [
                'name' => "Phrases from 'The Proposal' in Sentences: Which option uses 'You may take it that', 'He seems to be coming round', or 'My foot's gone to sleep' accurately?",
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Reflection, Grammar, Farce & Culture)',
                'solution' => 'Each idiomatic expression carries its natural conversational meaning.',
                'options' => [
                    ['You may take it that the meeting is confirmed; he seems to be coming round after resting, though my foot\'s gone to sleep from sitting still.', true],
                    ['My foot\'s gone to sleep so I asked it to wake up with tea.', false],
                    ['You may take it that means you should throw the letter away.', false],
                    ['He seems to be coming round means he walked around the pond twice.', false],
                ],
            ],
            [
                'name' => 'Direct to Reported Speech: Which option accurately rewrites (i) NATALYA: "Why haven\'t you been here for such a long time?" and (ii) CHUBUKOV: "What\'s the matter?"',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Reflection, Grammar, Farce & Culture)',
                'solution' => 'Tense backshifts and pronouns shift: "here" -> "there", "haven\'t" -> "hadn\'t", "is" -> "was".',
                'options' => [
                    ['(i) Natalya asked why he hadn\'t been there for such a long time; (ii) Chubukov asked what the matter was.', true],
                    ['(i) Natalya asked why you haven\'t been here; (ii) Chubukov asked what is the matter.', false],
                    ['(i) Natalya said he didn\'t come; (ii) Chubukov ordered him to explain.', false],
                    ['(i) Natalya wondered where he will go; (ii) Chubukov shouted at the matter.', false],
                ],
            ],
            [
                'name' => 'Heteronyms in Sentences: Which pair of sentences uses "close" or "present" with two distinct meanings?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Reflection, Grammar, Farce & Culture)',
                'solution' => 'Heteronyms share spelling but differ in pronunciation and meaning (e.g., "close" = near vs. shut).',
                'options' => [
                    ['Stand close to the window so you can close it before the rain starts.', true],
                    ['She opened the door and then opened the gate.', false],
                    ['The dog barked loudly and then barked softly.', false],
                    ['He bought a book and read the same book.', false],
                ],
            ],
            [
                'name' => "Farce & Quarrelling in 'The Proposal': Which option best explains how petty arguments repeatedly interrupt a serious marriage proposal?",
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Reflection, Grammar, Farce & Culture)',
                'solution' => 'Lomov and Natalya derail the proposal over Oxen Meadows and their dogs, turning romance into absurd farce.',
                'options' => [
                    ['Trivial disputes over Oxen Meadows and hunting dogs keep hijacking the proposal, exposing pride and turning romance into farce.', true],
                    ['Calm discussions about poetry prevent any disagreement in the play.', false],
                    ['The proposal ends smoothly in the opening two minutes with zero conflict.', false],
                    ['Chubukov bans everyone from speaking about land or pets.', false],
                ],
            ],
            [
                'name' => 'Economic Motives Behind the Match: Which option best explains how property, land, and practical calculations shape the characters\' behaviour?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Reflection, Grammar, Farce & Culture)',
                'solution' => 'Wealth, neighbouring estates, age, and social convenience drive the match far more than romance.',
                'options' => [
                    ['Concerns over merging estates, land value, age, and practical comfort outweigh genuine affection in motivating the match.', true],
                    ['None of the characters care about roubles, land, or social standing.', false],
                    ['Lomov wants to give away all his property before marrying.', false],
                    ['Chubukov rejects Lomov because he lives too close to his farm.', false],
                ],
            ],
            [
                'name' => 'Russian vs. Indian Wedding Customs: Which option best compares a Russian wedding custom (such as landing riddles or toasts) with Indian wedding traditions?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Reflection, Grammar, Farce & Culture)',
                'solution' => 'Playful Russian landing riddles where the groom answers questions or pays resemble lighthearted Indian rituals like joota chupai.',
                'options' => [
                    ['Russian landing riddles—where the groom pays or answers teasing questions—mirror playful Indian customs like hiding the groom\'s shoes.', true],
                    ['Russian weddings ban guests, music, and family humour completely.', false],
                    ['Indian weddings never involve games, teasing, or blessings from elders.', false],
                    ['Both traditions require the groom to solve algebra proofs alone.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'The Proposal, Assessment',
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
