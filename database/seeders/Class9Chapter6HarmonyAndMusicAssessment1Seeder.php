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

class Class9Chapter6HarmonyAndMusicAssessment1Seeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Harmony and Music, Assessment-1") under CBSE/NCERT -> Class 9 -> English -> Chapter 6: Harmony and Music.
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
                'name' => 'Chapter 6: Harmony and Music',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'In a coastal town where discarded metal cans and wooden crates often piled up near the dockyard, a music teacher showed students how to craft violins, drums, and flutes from salvaged materials. '
            .'Neighbours initially doubted whether instruments built from scrap could ever stay in tune. '
            .'When the youth ensemble performed at the town square, their crisp rhythm and teamwork proved that dedication matters far more than expensive gear.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'At dusk, when rain tapped steadily against the library window, Kavya put on her headphones and listened to an instrumental cello piece. '
            .'Within minutes, the steady rise and fall of the melody eased her tiredness after a long afternoon of classes. '
            .'Even without lyrics, the music felt like a quiet conversation that understood her mood.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Where did the music teacher show students how to craft instruments, and what materials were used?',
                'description' => $passage1,
                'solution' => 'In a coastal town near a dockyard, they crafted instruments from salvaged materials like discarded metal cans and wooden crates.',
                'options' => [
                    ['In a coastal town; salvaged materials such as discarded metal cans and wooden crates', true],
                    ['In a mountain forest; bamboo sticks and dry leaves', false],
                    ['In a city museum; silver wires and polished glass', false],
                    ['In a bakery; clay pots and woven baskets', false],
                ],
            ],
            [
                'name' => 'What did neighbours initially doubt about the salvaged instruments?',
                'description' => $passage1,
                'solution' => 'Neighbours initially doubted whether instruments built from scrap could ever stay in tune.',
                'options' => [
                    ['Whether instruments built from scrap could ever stay in tune', true],
                    ['Whether the students knew how to read music books', false],
                    ['Whether the town square was large enough for a stage', false],
                    ['Whether metal cans would melt in the afternoon sun', false],
                ],
            ],
            [
                'name' => 'What did the youth ensemble prove when they performed at the town square?',
                'description' => $passage1,
                'solution' => 'Their crisp rhythm and teamwork proved that dedication matters far more than expensive gear.',
                'options' => [
                    ['That dedication matters far more than expensive gear', true],
                    ['That only imported instruments sound musical', false],
                    ['That wooden crates cannot produce any rhythm', false],
                    ['That practising together is unnecessary before a show', false],
                ],
            ],
            [
                'name' => 'Name two instruments mentioned in the passage that students crafted:',
                'description' => $passage1,
                'solution' => 'The passage mentions violins, drums, and flutes.',
                'options' => [
                    ['Violins and drums (or flutes)', true],
                    ['Keyboards and trumpets', false],
                    ['Pianos and saxophones', false],
                    ['Harps and accordions', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Their crisp _______ and teamwork proved that dedication matters far more than expensive gear.',
                'description' => $passage1,
                'solution' => 'The passage states: "their crisp rhythm and teamwork".',
                'options' => [
                    ['rhythm', true],
                    ['silence', false],
                    ['costume', false],
                    ['volume', false],
                ],
            ],
            [
                'name' => 'True or False: The students refused to perform at the town square because their instruments were broken.',
                'description' => $passage1,
                'solution' => 'False. The youth ensemble performed at the town square with crisp rhythm and teamwork.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'What was the weather like at dusk, and what did Kavya listen to?',
                'description' => $passage2,
                'solution' => 'Rain tapped steadily against the library window, and Kavya listened to an instrumental cello piece.',
                'options' => [
                    ['Rain tapped steadily against the window; an instrumental cello piece', true],
                    ['Bright sunshine warmed the room; a noisy brass band', false],
                    ['Heavy snow fell outside; a spoken news broadcast', false],
                    ['Strong winds rattled the door; a drum solo', false],
                ],
            ],
            [
                'name' => 'How did the instrumental cello piece affect Kavya within minutes?',
                'description' => $passage2,
                'solution' => 'The steady rise and fall of the melody eased her tiredness after a long afternoon of classes.',
                'options' => [
                    ['The steady rise and fall of the melody eased her tiredness', true],
                    ['It made her feel more restless and stressed', false],
                    ['It reminded her of unfinished homework', false],
                    ['It caused her to leave the library immediately', false],
                ],
            ],
            [
                'name' => 'What did the music feel like to Kavya even without lyrics?',
                'description' => $passage2,
                'solution' => 'Even without lyrics, the music felt like a quiet conversation that understood her mood.',
                'options' => [
                    ['Like a quiet conversation that understood her mood', true],
                    ['Like an empty room with no sound', false],
                    ['Like a loud argument in a busy market', false],
                    ['Like a strict lecture from a teacher', false],
                ],
            ],
            [
                'name' => 'Why was Kavya tired before putting on her headphones?',
                'description' => $passage2,
                'solution' => 'She was tired after a long afternoon of classes.',
                'options' => [
                    ['After a long afternoon of classes', true],
                    ['After running a marathon on the track', false],
                    ['After carrying wooden crates near the dockyard', false],
                    ['After rehearsing a play until midnight', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What is the central idea of this passage?',
                'description' => $passage2,
                'solution' => 'Instrumental music can soothe fatigue and offer quiet emotional comfort without words.',
                'options' => [
                    ['Instrumental music can soothe fatigue and offer quiet emotional comfort without words', true],
                    ['Libraries ban headphones during rainy evenings', false],
                    ['Cello music can only be heard outdoors', false],
                    ['Songs without lyrics have no emotional meaning', false],
                ],
            ],
            [
                'name' => 'True or False: Kavya felt more exhausted after listening to the cello piece.',
                'description' => $passage2,
                'solution' => 'False. The melody eased her tiredness within minutes.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (Q13-Q42)
            [
                'name' => 'Match "bring it up" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: IDIOMS, MUSICAL TERMS & PHRASAL VERBS',
                'solution' => '"Bring it up" means to mention or introduce a topic (often sensitive) in conversation.',
                'options' => [
                    ['mention or introduce a sensitive topic in conversation', true],
                    ['hide something under a table', false],
                    ['lift a heavy instrument', false],
                    ['cancel a rehearsal', false],
                ],
            ],
            [
                'name' => 'Match "winding up" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: IDIOMS, MUSICAL TERMS & PHRASAL VERBS',
                'solution' => '"Winding up" means bringing an activity, meeting, or session to a close.',
                'options' => [
                    ['bringing an activity or session to a close', true],
                    ['starting from scratch', false],
                    ['tuning a guitar string tightly', false],
                    ['walking up a steep hill', false],
                ],
            ],
            [
                'name' => 'Match "go down the drain" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: IDIOMS, MUSICAL TERMS & PHRASAL VERBS',
                'solution' => '"Go down the drain" means to be wasted or come to nothing.',
                'options' => [
                    ['be wasted or come to nothing', true],
                    ['succeed brilliantly', false],
                    ['flow swiftly after rain', false],
                    ['clean a kitchen sink', false],
                ],
            ],
            [
                'name' => 'Match "tempo" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: IDIOMS, MUSICAL TERMS & PHRASAL VERBS',
                'solution' => 'In music, "tempo" is the speed or pace at which a piece is played.',
                'options' => [
                    ['the speed or pace at which a piece of music is played', true],
                    ['the lowest note on a scale', false],
                    ['a wooden music stand', false],
                    ['a type of drumstick', false],
                ],
            ],
            [
                'name' => 'Match "rhythm" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: IDIOMS, MUSICAL TERMS & PHRASAL VERBS',
                'solution' => '"Rhythm" is the regular pattern of beats, stresses, or time intervals in music.',
                'options' => [
                    ['the pattern of beats or time intervals in music', true],
                    ['a loud, unpleasant noise', false],
                    ['a silent pause between acts', false],
                    ['the colour of a violin', false],
                ],
            ],
            [
                'name' => 'Choose the emotion word for great joy and celebration:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: IDIOMS, MUSICAL TERMS & PHRASAL VERBS',
                'solution' => '"Jubilant" means feeling or expressing great happiness, triumph, and celebration.',
                'options' => [
                    ['jubilant', true],
                    ['despondence', false],
                    ['melancholy', false],
                    ['sorrow', false],
                ],
            ],
            [
                'name' => 'Match "move on" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: IDIOMS, MUSICAL TERMS & PHRASAL VERBS',
                'solution' => '"Move on" means to leave behind a past stage or topic and start something new.',
                'options' => [
                    ['leave behind a past stage and start something new', true],
                    ['stay in the same spot forever', false],
                    ['pack furniture into a truck', false],
                    ['return to an old house', false],
                ],
            ],
            [
                'name' => 'Match "move over" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: IDIOMS, MUSICAL TERMS & PHRASAL VERBS',
                'solution' => '"Move over" means to shift one\'s position to make space for someone else.',
                'options' => [
                    ['shift position to make space for someone', true],
                    ['leave town permanently', false],
                    ['climb onto a high roof', false],
                    ['stop playing an instrument', false],
                ],
            ],

            // Exclamatory Sentences, Dramatic Devices & Reported Speech (Q21-Q28)
            [
                'name' => 'Convert this exclamatory line into reported speech: "Wah, how soulful! You all have done a wonderful job!" -> Nabin exclaimed with delight that it was very soulful and that they all _______ a wonderful job.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: EXCLAMATORY SENTENCES, DRAMA & REPORTED SPEECH',
                'solution' => 'Present Perfect ("have done") backshifts to Past Perfect ("had done") in reported speech.',
                'options' => [
                    ['had done', true],
                    ['have done', false],
                    ['are doing', false],
                    ['will do', false],
                ],
            ],
            [
                'name' => 'Identify the punctuation mark (...) used in scripts to show hesitation or a dramatic pause:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: EXCLAMATORY SENTENCES, DRAMA & REPORTED SPEECH',
                'solution' => 'Three dots (...) form an "ellipsis", indicating hesitation, trailing off, or a pause.',
                'options' => [
                    ['ellipsis', true],
                    ['semicolon', false],
                    ['apostrophe', false],
                    ['hyphen', false],
                ],
            ],
            [
                'name' => 'In a play script, dialogue is introduced after a speaker\'s name using a _______ instead of inverted commas:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: EXCLAMATORY SENTENCES, DRAMA & REPORTED SPEECH',
                'solution' => 'Play scripts place a colon (:) after the speaker\'s name before their dialogue.',
                'options' => [
                    ['colon (:)', true],
                    ['question mark (?)', false],
                    ['exclamation mark (!)', false],
                    ['slash (/)', false],
                ],
            ],
            [
                'name' => 'Which non-lexical filler expresses relief?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: EXCLAMATORY SENTENCES, DRAMA & REPORTED SPEECH',
                'solution' => '"Whew!" (like "Phew!") expresses sudden relief, whereas "arrgh" expresses frustration or annoyance.',
                'options' => [
                    ['whew', true],
                    ['arrgh', false],
                    ['oops', false],
                    ['er', false],
                ],
            ],
            [
                'name' => 'Convert to Reported Speech: Iqbal said, "What an incredible achievement! I can\'t believe we pulled it off!" -> Iqbal exclaimed that it was an incredible achievement and that he _______ believe they had pulled it off.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: EXCLAMATORY SENTENCES, DRAMA & REPORTED SPEECH',
                'solution' => '"Can\'t" backshifts to "couldn\'t" after the past reporting verb "exclaimed".',
                'options' => [
                    ['couldn\'t', true],
                    ['can\'t', false],
                    ['won\'t', false],
                    ['isn\'t', false],
                ],
            ],
            [
                'name' => 'Convert to Reported Speech: Shruti\'s mother said, "The performance was flawless!" -> Shruti\'s mother applauded that the performance _______ flawless.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: EXCLAMATORY SENTENCES, DRAMA & REPORTED SPEECH',
                'solution' => 'Simple Past "was" backshifts to Past Perfect "had been" in reported speech.',
                'options' => [
                    ['had been', true],
                    ['is being', false],
                    ['will be', false],
                    ['are', false],
                ],
            ],
            [
                'name' => 'Convert to Reported Speech: Asma said, "The painting now looks better than my original plan!" -> Asma replied that the painting then _______ better than her original plan.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: EXCLAMATORY SENTENCES, DRAMA & REPORTED SPEECH',
                'solution' => 'Simple Present "looks" backshifts to Simple Past "looked", and "now" shifts to "then".',
                'options' => [
                    ['looked', true],
                    ['looks', false],
                    ['looking', false],
                    ['will look', false],
                ],
            ],
            [
                'name' => 'Convert to Reported Speech: Deepa said, "That\'s incredible!" -> Deepa exclaimed that it _______ incredible.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: EXCLAMATORY SENTENCES, DRAMA & REPORTED SPEECH',
                'solution' => '"That\'s" (That is) shifts to "it was" in reported speech.',
                'options' => [
                    ['was', true],
                    ['is', false],
                    ['were', false],
                    ['will be', false],
                ],
            ],

            // Unit Knowledge & Poetic Devices Checks (Q29-Q42)
            [
                'name' => 'In "Twin Melodies", what does the proverb "After all, each bay, its own wind" mean in Nabin\'s closing speech?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'It means each individual or artist has their own unique path, conditions, and creative style.',
                'options' => [
                    ['Each individual or artist has their own unique path, conditions, and creative style', true],
                    ['Every boat sails in the exact same direction', false],
                    ['Coastal towns always have strong storms', false],
                    ['Musicians must never play fusion pieces', false],
                ],
            ],
            [
                'name' => 'Which two famous Indian flautists are shown on posters in Iqbal\'s room in "Twin Melodies"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Posters of Pandit Hariprasad Chaurasia and Shashank Subramanyam hang in Iqbal\'s room.',
                'options' => [
                    ['Pandit Hariprasad Chaurasia and Shashank Subramanyam', true],
                    ['Ustad Zakir Hussain and Ravi Shankar', false],
                    ['Tansen and Amir Khusrau', false],
                    ['Bismillah Khan and Lata Mangeshkar', false],
                ],
            ],
            [
                'name' => 'What ancient stringed instrument from Tamil tradition is described in Listen and Respond?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'The ancient Tamil harp-like stringed instrument is the "yazh" (yāl).',
                'options' => [
                    ['The yazh (yāl)', true],
                    ['The piano', false],
                    ['The cello', false],
                    ['The accordion', false],
                ],
            ],
            [
                'name' => 'Where was the Recycled Orchestra of Cateura formed in 2012?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'The Recycled Orchestra of Cateura was formed in Paraguay.',
                'options' => [
                    ['Paraguay', true],
                    ['Norway', false],
                    ['Japan', false],
                    ['Australia', false],
                ],
            ],
            [
                'name' => 'In "A Friend Found in Music", what does the poet call music in Stanza 2?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'In Stanza 2, the poet calls music "the therapy / I need when I feel blue".',
                'options' => [
                    ['"the therapy / I need when I feel blue"', true],
                    ['"a loud storm in the sky"', false],
                    ['"a strict teacher in class"', false],
                    ['"a heavy stone on the shore"', false],
                ],
            ],
            [
                'name' => 'When no one seems to care, what role does music play in Stanza 3 of "A Friend Found in Music"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'In Stanza 3, music becomes "the needed friend" when no one seems to care.',
                'options' => [
                    ['"the needed friend"', true],
                    ['"a strict judge"', false],
                    ['"a silent stranger"', false],
                    ['"a passing train"', false],
                ],
            ],
            [
                'name' => 'Identify the poetic device in: "Music is the ocean / That pulls me to the shore."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Comparing music directly to the ocean without "like" or "as" is a metaphor.',
                'options' => [
                    ['Metaphor', true],
                    ['Alliteration', false],
                    ['Onomatopoeia', false],
                    ['Simile', false],
                ],
            ],
            [
                'name' => 'Which ancient Indian text elaborates on the healing properties of music?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'The "Raga Chikitsa" elaborates on the therapeutic and healing properties of musical ragas.',
                'options' => [
                    ['Raga Chikitsa', true],
                    ['Arthashastra', false],
                    ['Panchatantra', false],
                    ['Kashi Yatre', false],
                ],
            ],
            [
                'name' => 'What does "drown your individual style" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'It means to lose your unique artistic voice by blending blindly into loud trends or other styles.',
                'options' => [
                    ['Lose your unique artistic voice by blending blindly into loud trends', true],
                    ['Perform solo on a quiet stage', false],
                    ['Drop an instrument into deep water', false],
                    ['Practise scales every morning', false],
                ],
            ],
            [
                'name' => 'What does "sense of musicality" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'A "sense of musicality" means natural sensitivity, skill, and understanding of music.',
                'options' => [
                    ['Natural sensitivity, skill, and understanding of music', true],
                    ['Inability to hear melodies', false],
                    ['Owning expensive concert tickets', false],
                    ['Memorising names of cities', false],
                ],
            ],
            [
                'name' => 'What does "baritone" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'A "baritone" is a male singing voice lying between the tenor (higher) and bass (lower) ranges.',
                'options' => [
                    ['A male singing voice between tenor and bass ranges', true],
                    ['A percussion drum played with sticks', false],
                    ['A stringed Tamil harp', false],
                    ['A fast tempo in classical dance', false],
                ],
            ],
            [
                'name' => 'What does "pitch" mean in music?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Pitch" is the perceived highness or lowness of a musical sound.',
                'options' => [
                    ['The perceived highness or lowness of a sound', true],
                    ['The length of a song in minutes', false],
                    ['The number of musicians on stage', false],
                    ['The wooden case of a violin', false],
                ],
            ],
            [
                'name' => 'What does "scale" mean in music?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'A musical "scale" is a series of notes ordered upwards or downwards in pitch.',
                'options' => [
                    ['A series of musical notes moving upwards or downwards in pitch', true],
                    ['A weighing machine in a market', false],
                    ['A stage curtain', false],
                    ['A brass trumpet', false],
                ],
            ],
            [
                'name' => 'What does "therapy" mean in the poem "A Friend Found in Music"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'In the poem, "therapy" means something that heals, comforts, and restores emotional well-being.',
                'options' => [
                    ['Something that heals, comforts, and restores emotional well-being', true],
                    ['A musical instrument made of wood', false],
                    ['A formal exam in a classroom', false],
                    ['A loud crowd in a town square', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Play Script Scene: Which option correctly formats a dramatic dialogue resolving a music disagreement with stage cues and an aside?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Script, Invitation Letter, Idioms, Phrasal Verbs, Speech, Emotions & Heritage)',
                'solution' => 'A well-written script uses speaker colons, bracketed stage cues, an aside, and shows respectful resolution.',
                'options' => [
                    ['MENTOR: (frowning) Classical rules matter! | STUDENT: (Aside) He loves music too. | (Aloud) Let us blend both! | MENTOR: (smiling) Well said!', true],
                    ['The mentor and student talked about music.', false],
                    ['Dear Diary, I listened to a cello piece today.', false],
                    ['Tempo, pitch, scale, baritone.', false],
                ],
            ],
            [
                'name' => 'Informal Invitation Letter: Which option warmly invites grandparents to a World Music Day concert on 21 June?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Script, Invitation Letter, Idioms, Phrasal Verbs, Speech, Emotions & Heritage)',
                'solution' => 'A warm invitation letter shares event details clearly and expresses how much their presence means.',
                'options' => [
                    ['Dear Grandma and Grandpa, Our school\'s World Music Day concert is on 21 June at 6 PM. Hearing my recital with you in the front row would mean so much! Love, Kavya.', true],
                    ['NOTICE: All grandparents must attend on 21 June.', false],
                    ['To The Municipal Officer, Fix the street lights.', false],
                    ['21 June, 6 PM, concert.', false],
                ],
            ],
            [
                'name' => 'Phrases & Idioms in Context: Which option uses Unit 6 idioms ("bite the bullet", "come around", "lost in thought") accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Script, Invitation Letter, Idioms, Phrasal Verbs, Speech, Emotions & Heritage)',
                'solution' => '"Lost in thought", "bite the bullet", and "come around" are all used naturally and accurately.',
                'options' => [
                    ['Lost in thought before the recital, Shruti decided to bite the bullet and speak honestly, hoping her father would come around.', true],
                    ['He bit the bullet with a flute and went down the drain.', false],
                    ['She was winding up her headphones in circles.', false],
                    ['Sweating on means playing a violin.', false],
                ],
            ],
            [
                'name' => 'Phrasal Verbs: Which option uses phrasal verbs with put, get, look, or break (put off, get through, look forward to, break into) accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Script, Invitation Letter, Idioms, Phrasal Verbs, Speech, Emotions & Heritage)',
                'solution' => '"Put off", "get through", and "look forward to" are all used accurately in context.',
                'options' => [
                    ['Do not put off your practice! Steady effort helps us get through nerves, and we look forward to the concert.', true],
                    ['She putted off her violin and looked forward the stage.', false],
                    ['They broke into the rhythm with a hammer.', false],
                    ['He getted through the song yesterday.', false],
                ],
            ],
            [
                'name' => 'Reported Speech Conversion: Which option accurately converts rehearsal conversation lines into reported speech?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Script, Invitation Letter, Idioms, Phrasal Verbs, Speech, Emotions & Heritage)',
                'solution' => 'Pronouns and tenses shift cleanly ("had tuned", "would perform") after past reporting verbs.',
                'options' => [
                    ['Kavya said that she had tuned the violin. The teacher added that the ensemble would perform at the square the next day.', true],
                    ['Kavya said that I tuned the violin tomorrow.', false],
                    ['The teacher added that they will perform yesterday.', false],
                    ['Kavya told that she tuning the violin.', false],
                ],
            ],
            [
                'name' => 'Emotion Vocabulary: Which option accurately uses Unit 6 emotion words (nostalgia, melancholy, jubilant, euphoric)?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Script, Invitation Letter, Idioms, Phrasal Verbs, Speech, Emotions & Heritage)',
                'solution' => '"Melancholy", "nostalgia", and "jubilant" are used accurately to show emotional shifts.',
                'options' => [
                    ['A slow raga stirred gentle nostalgia and brief melancholy, yet the final crescendo left the hall jubilant.', true],
                    ['She ate jubilant nostalgia with a wooden spoon.', false],
                    ['The euphoric melancholy was completely silent and angry.', false],
                    ['Despondence means great celebration.', false],
                ],
            ],
            [
                'name' => 'Indigenous & Recycled Instruments: Which option explains how crafting instruments from natural or recycled materials shows creativity and care?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Script, Invitation Letter, Idioms, Phrasal Verbs, Speech, Emotions & Heritage)',
                'solution' => 'Turning salvaged cans, crates, or local bamboo into tuned instruments reduces waste, honours heritage, and makes music accessible.',
                'options' => [
                    ['Turning salvaged cans, crates, or bamboo into working instruments reduces waste, celebrates ingenuity, and makes music accessible to everyone.', true],
                    ['Recycled instruments can never stay in tune or produce rhythm.', false],
                    ['Throwing away metal cans is better than reusing them.', false],
                    ['Only expensive factory instruments show creativity.', false],
                ],
            ],
            [
                'name' => 'Music Across Generations: Which option reflects on how sharing different genres of music bridges generation gaps within families?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Script, Invitation Letter, Idioms, Phrasal Verbs, Speech, Emotions & Heritage)',
                'solution' => 'Listening to both classical traditions and modern styles helps parents and children appreciate each other\'s worlds and grow closer.',
                'options' => [
                    ['When elders and youth listen to each other\'s favourite songs with open minds, classical roots and fresh melodies unite families warmly.', true],
                    ['Generations should never share music with one another.', false],
                    ['Modern genres erase all respect for classical musicians.', false],
                    ['Only one genre of music deserves to exist in a home.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Harmony and Music, Assessment-1',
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
