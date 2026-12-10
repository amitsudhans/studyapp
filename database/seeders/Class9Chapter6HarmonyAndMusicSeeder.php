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

class Class9Chapter6HarmonyAndMusicSeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Harmony and Music, Assessment") under CBSE/NCERT -> Class 9 -> English -> Chapter 6: Harmony and Music.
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
            .'In a quiet corner of the community hall, four young musicians gathered every evening to blend classical sitar ragas with soft acoustic guitar chords. '
            .'At first, older listeners wondered whether two distinct musical traditions could sound natural together without losing their identity. '
            .'Yet once the recital began, the gentle dialogue between strings and rhythm won warm applause from everyone in the room.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'Whenever exams felt overwhelming, Aarav picked up his bamboo flute and stepped onto the quiet terrace for fifteen minutes. '
            .'Playing slow, steady notes calmed his racing thoughts and restored his focus before he returned to his desk. '
            .'Over time, he realised that music was more than a hobby—it was a reliable companion during stressful days.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Where did the four young musicians gather every evening, and what did they blend?',
                'description' => $passage1,
                'solution' => 'They gathered in a quiet corner of the community hall to blend classical sitar ragas with soft acoustic guitar chords.',
                'options' => [
                    ['In a quiet corner of the community hall; classical sitar ragas with soft acoustic guitar chords', true],
                    ['In a school library; brass trumpets with heavy drums', false],
                    ['On a train platform; folk songs with whistle blasts', false],
                    ['Inside a science laboratory; recorded birdcalls with radio static', false],
                ],
            ],
            [
                'name' => 'What did older listeners wonder at first about combining the two musical traditions?',
                'description' => $passage1,
                'solution' => 'They wondered whether two distinct musical traditions could sound natural together without losing their identity.',
                'options' => [
                    ['Whether two distinct musical traditions could sound natural together without losing their identity', true],
                    ['Whether the musicians had tuned their drums properly', false],
                    ['Whether the community hall would stay open until midnight', false],
                    ['Whether tickets were too expensive for students', false],
                ],
            ],
            [
                'name' => 'What won warm applause from everyone once the recital began?',
                'description' => $passage1,
                'solution' => 'The gentle dialogue between strings and rhythm won warm applause from everyone in the room.',
                'options' => [
                    ['The gentle dialogue between strings and rhythm', true],
                    ['A loud speech before the concert started', false],
                    ['An exhibition of clay pots and hand fans', false],
                    ['A sudden rainstorm outside the hall', false],
                ],
            ],
            [
                'name' => 'How many young musicians met in the community hall?',
                'description' => $passage1,
                'solution' => 'The passage states "four young musicians gathered every evening".',
                'options' => [
                    ['Four', true],
                    ['Two', false],
                    ['Six', false],
                    ['Nine', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: They gathered every evening to blend classical sitar ragas with soft acoustic _______ chords.',
                'description' => $passage1,
                'solution' => 'The passage states: "blend classical sitar ragas with soft acoustic guitar chords."',
                'options' => [
                    ['guitar', true],
                    ['violin', false],
                    ['piano', false],
                    ['flute', false],
                ],
            ],
            [
                'name' => 'True or False: The audience disliked the recital and walked out of the community hall.',
                'description' => $passage1,
                'solution' => 'False. Once the recital began, it won warm applause from everyone in the room.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'When did Aarav pick up his bamboo flute, and where did he go?',
                'description' => $passage2,
                'solution' => 'Whenever exams felt overwhelming, Aarav picked up his bamboo flute and stepped onto the quiet terrace.',
                'options' => [
                    ['Whenever exams felt overwhelming; onto the quiet terrace', true],
                    ['Every morning before breakfast; to the town market', false],
                    ['Only during summer holidays; to a coastal jetty', false],
                    ['Late at midnight; to the school auditorium', false],
                ],
            ],
            [
                'name' => 'How did playing slow, steady notes help Aarav before returning to his desk?',
                'description' => $passage2,
                'solution' => 'Playing slow, steady notes calmed his racing thoughts and restored his focus.',
                'options' => [
                    ['It calmed his racing thoughts and restored his focus', true],
                    ['It made him forget his exam syllabus completely', false],
                    ['It caused him to fall asleep on the terrace', false],
                    ['It distracted him from returning to his desk', false],
                ],
            ],
            [
                'name' => 'What did Aarav realise about music over time?',
                'description' => $passage2,
                'solution' => 'He realised that music was more than a hobby—it was a reliable companion during stressful days.',
                'options' => [
                    ['It was more than a hobby—it was a reliable companion during stressful days', true],
                    ['It should only be played in large concert halls', false],
                    ['It took too much time away from studying', false],
                    ['Only classical violins could calm racing thoughts', false],
                ],
            ],
            [
                'name' => 'How long did Aarav spend playing his flute on the terrace?',
                'description' => $passage2,
                'solution' => 'The passage states he stepped onto the quiet terrace for fifteen minutes.',
                'options' => [
                    ['Fifteen minutes', true],
                    ['Two hours', false],
                    ['Five seconds', false],
                    ['An entire afternoon', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What is the main theme of this passage?',
                'description' => $passage2,
                'solution' => 'Music acts as a calming companion that restores emotional balance during stressful moments.',
                'options' => [
                    ['Music acts as a calming companion that restores emotional balance during stressful moments', true],
                    ['Bamboo flutes can only be played outdoors at midnight', false],
                    ['Aarav stopped studying once he learned to play the flute', false],
                    ['Exams never cause stress for students', false],
                ],
            ],
            [
                'name' => 'True or False: Aarav felt more anxious after playing slow, steady notes on his flute.',
                'description' => $passage2,
                'solution' => 'False. Playing slow, steady notes calmed his racing thoughts and restored his focus.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (Q13-Q42)
            [
                'name' => 'Match "bite the bullet" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: IDIOMS, MUSICAL TERMS & PHRASAL VERBS',
                'solution' => '"Bite the bullet" means to face and deal with a difficult or unpleasant situation courageously.',
                'options' => [
                    ['deal with a difficult situation courageously', true],
                    ['avoid speaking to anyone', false],
                    ['chew hard food quickly', false],
                    ['quit before trying', false],
                ],
            ],
            [
                'name' => 'Match "come around" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: IDIOMS, MUSICAL TERMS & PHRASAL VERBS',
                'solution' => '"Come around" means to change one\'s mind and agree eventually.',
                'options' => [
                    ['change one\'s mind and agree eventually', true],
                    ['walk in circles outdoors', false],
                    ['forget an invitation', false],
                    ['leave a concert early', false],
                ],
            ],
            [
                'name' => 'Match "worked his fingers to the bone" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: IDIOMS, MUSICAL TERMS & PHRASAL VERBS',
                'solution' => '"Worked his fingers to the bone" means worked extremely hard.',
                'options' => [
                    ['worked extremely hard', true],
                    ['played without stopping for fun', false],
                    ['injured his hand on a violin', false],
                    ['rested all afternoon', false],
                ],
            ],
            [
                'name' => 'Match "crescendo" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: IDIOMS, MUSICAL TERMS & PHRASAL VERBS',
                'solution' => 'In music, a "crescendo" is a passage or gradual increase in loudness.',
                'options' => [
                    ['a piece or passage of music that gets louder and louder', true],
                    ['a sudden complete silence', false],
                    ['a soft bedtime lullaby', false],
                    ['a broken guitar string', false],
                ],
            ],
            [
                'name' => 'Match "cacophony" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: IDIOMS, MUSICAL TERMS & PHRASAL VERBS',
                'solution' => '"Cacophony" means a harsh, jarring mixture of loud, unpleasant sounds.',
                'options' => [
                    ['a mixture of loud, unpleasant sounds', true],
                    ['a soft lullaby', false],
                    ['a peaceful morning breeze', false],
                    ['a gentle violin solo', false],
                ],
            ],
            [
                'name' => 'Choose the emotion word for sadness or sorrow:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: IDIOMS, MUSICAL TERMS & PHRASAL VERBS',
                'solution' => '"Melancholy" means a deep feeling of thoughtful sadness or sorrow.',
                'options' => [
                    ['melancholy', true],
                    ['elation', false],
                    ['jubilation', false],
                    ['delight', false],
                ],
            ],
            [
                'name' => 'Identify the meaning of "pull through" in "To make sure I pull through":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: IDIOMS, MUSICAL TERMS & PHRASAL VERBS',
                'solution' => '"Pull through" means to succeed in getting through a difficult situation, illness, or crisis.',
                'options' => [
                    ['succeed in getting through a difficult time', true],
                    ['open a heavy door', false],
                    ['tug on a guitar string', false],
                    ['walk backward slowly', false],
                ],
            ],
            [
                'name' => 'Match "move out" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: IDIOMS, MUSICAL TERMS & PHRASAL VERBS',
                'solution' => '"Move out" means to leave a house, room, or place where one has been living.',
                'options' => [
                    ['leave a place where one has been living', true],
                    ['start a new job immediately', false],
                    ['step onto a concert stage', false],
                    ['buy a new musical instrument', false],
                ],
            ],

            // Exclamatory Sentences, Dramatic Devices & Reported Speech (Q21-Q28)
            [
                'name' => 'Identify the sentence type: "Oh, how much I enjoy performing this piece!"',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: EXCLAMATORY SENTENCES, DRAMA & REPORTED SPEECH',
                'solution' => 'It begins with an interjection and "how", expressing strong emotion with an exclamation mark: Exclamatory sentence.',
                'options' => [
                    ['Exclamatory', true],
                    ['Imperative', false],
                    ['Interrogative', false],
                    ['Negative', false],
                ],
            ],
            [
                'name' => 'Identify the non-lexical filler used when hesitating or thinking:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: EXCLAMATORY SENTENCES, DRAMA & REPORTED SPEECH',
                'solution' => '"Er" (like "um" or "uh") is a non-lexical filler showing hesitation or thinking.',
                'options' => [
                    ['er', true],
                    ['bravo', false],
                    ['encore', false],
                    ['hurrah', false],
                ],
            ],
            [
                'name' => 'In a play script, what is an "aside"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: EXCLAMATORY SENTENCES, DRAMA & REPORTED SPEECH',
                'solution' => 'An aside is a short remark spoken by a character directly to the audience that other characters on stage are not meant to hear.',
                'options' => [
                    ['A remark spoken to the audience that other characters on stage do not hear', true],
                    ['A heavy velvet stage curtain', false],
                    ['A list of musical instruments at the end', false],
                    ['The final applause after Act III', false],
                ],
            ],
            [
                'name' => 'Why are brackets (parentheses) used next to a character\'s name in a play script?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: EXCLAMATORY SENTENCES, DRAMA & REPORTED SPEECH',
                'solution' => 'Brackets enclose stage directions showing tone, emotion, or physical action not spoken aloud.',
                'options' => [
                    ['To show tone, action, or stage directions not spoken aloud', true],
                    ['To mark rhyming words in a poem', false],
                    ['To list ticket prices for the audience', false],
                    ['To separate chapters in a novel', false],
                ],
            ],
            [
                'name' => 'Convert to Reported Speech: Avinash said, "You are a sensation now!" -> Avinash exclaimed with wonder that Shruti _______ a sensation then.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: EXCLAMATORY SENTENCES, DRAMA & REPORTED SPEECH',
                'solution' => 'With past reporting verb "exclaimed", "are" backshifts to "was" and "now" becomes "then".',
                'options' => [
                    ['was', true],
                    ['is', false],
                    ['will be', false],
                    ['were', false],
                ],
            ],
            [
                'name' => 'Convert to Reported Speech: Iqbal said, "I basically have a little bit of scolding for breakfast every day!" -> Iqbal joked that he basically _______ a little bit of scolding for breakfast every day.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: EXCLAMATORY SENTENCES, DRAMA & REPORTED SPEECH',
                'solution' => 'With past reporting verb "joked", "have" backshifts to "had".',
                'options' => [
                    ['had', true],
                    ['has', false],
                    ['having', false],
                    ['will have', false],
                ],
            ],
            [
                'name' => 'Convert to Reported Speech: Shruti said, "I won\'t hide from you again." -> Shruti promised that she _______ hide from her mother again.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: EXCLAMATORY SENTENCES, DRAMA & REPORTED SPEECH',
                'solution' => '"Won\'t" (will not) backshifts to "wouldn\'t" (would not) in reported speech.',
                'options' => [
                    ['wouldn\'t', true],
                    ['won\'t', false],
                    ['didn\'t', false],
                    ['isn\'t', false],
                ],
            ],
            [
                'name' => 'Convert to Reported Speech: Asma said, "I accidentally spilled paint all over my canvas." -> Asma said that she _______ paint all over her canvas.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: EXCLAMATORY SENTENCES, DRAMA & REPORTED SPEECH',
                'solution' => 'Simple Past ("accidentally spilled") backshifts to Past Perfect ("had accidentally spilled").',
                'options' => [
                    ['had accidentally spilled', true],
                    ['accidentally spilling', false],
                    ['will accidentally spill', false],
                    ['is accidentally spilling', false],
                ],
            ],

            // Unit Knowledge & Poetic Devices Checks (Q29-Q42)
            [
                'name' => 'In "Twin Melodies", which instruments do Shruti, Iqbal, Avinash, and Peter play?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Shruti plays the violin, Iqbal plays the flute, Avinash plays the tabla, and Peter plays the keyboard.',
                'options' => [
                    ['Shruti: violin, Iqbal: flute, Avinash: tabla, Peter: keyboard', true],
                    ['All four play the sitar together', false],
                    ['Shruti: tabla, Iqbal: violin, Avinash: guitar, Peter: drums', false],
                    ['All four sing without any instruments', false],
                ],
            ],
            [
                'name' => 'Why is Shruti hesitant to tell her father, Nabin Sharma, about the upcoming concert?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Nabin Sharma is a strict Hindustani classical violinist who disapproves of Indo-Western fusion music.',
                'options' => [
                    ['Because he is a strict Hindustani classical violinist who disapproves of Indo-Western fusion music', true],
                    ['Because she forgot the date of the concert', false],
                    ['Because her violin was broken beyond repair', false],
                    ['Because Nabin disliked all forms of music', false],
                ],
            ],
            [
                'name' => 'What surprising truth about Nabin\'s own past does Leela reveal to Shruti in Act III?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Leela reveals that Nabin himself went against his family of traditional vocalists to play the violin.',
                'options' => [
                    ['Nabin himself went against his family of traditional vocalists to play the violin', true],
                    ['Nabin never learned to play any instrument', false],
                    ['Nabin secretly played the keyboard in a rock band', false],
                    ['Nabin used to be a cricket umpire', false],
                ],
            ],
            [
                'name' => 'How does Nabin support the group at the end of Act III in "Twin Melodies"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'He applauds proudly, offers them his music room with equipment, and promises to root for them.',
                'options' => [
                    ['He applauds proudly, offers them his music room with equipment, and promises to root for them', true],
                    ['He cancels the concert and locks the music room', false],
                    ['He walks out of the hall without speaking', false],
                    ['He asks them to switch to solo singing only', false],
                ],
            ],
            [
                'name' => 'Who is the poet of "A Friend Found in Music"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Bryanna T. Perkins wrote the poem "A Friend Found in Music".',
                'options' => [
                    ['Bryanna T. Perkins', true],
                    ['Walter de la Mare', false],
                    ['David Roth', false],
                    ['Maya Anthony', false],
                ],
            ],
            [
                'name' => 'Complete the metaphor from Stanza 1 of "A Friend Found in Music": "Music is the _______ / That pulls me to the shore."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'The opening metaphor compares music to "the anchor" (or "anchor") that pulls the speaker safely to shore.',
                'options' => [
                    ['anchor', true],
                    ['storm', false],
                    ['shadow', false],
                    ['cloud', false],
                ],
            ],
            [
                'name' => 'What does the idiom "feel blue" mean in Stanza 2 of "A Friend Found in Music"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Feel blue" means to feel sad, down, or low-spirited.',
                'options' => [
                    ['Feel sad, down, or low-spirited', true],
                    ['Wear blue clothes on stage', false],
                    ['Paint the walls sky blue', false],
                    ['Feel energetic and excited', false],
                ],
            ],
            [
                'name' => 'What is the rhyme scheme of each four-line stanza in "A Friend Found in Music"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'Lines 2 and 4 rhyme in each four-line stanza, giving an ABCB rhyme scheme.',
                'options' => [
                    ['ABCB', true],
                    ['AABB', false],
                    ['AAAA', false],
                    ['ABBA', false],
                ],
            ],
            [
                'name' => 'What does "desecration" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Desecration" means disrespect, irreverence, or damage toward something regarded as sacred.',
                'options' => [
                    ['Disrespect or irreverence toward something regarded as sacred', true],
                    ['A joyful musical celebration', false],
                    ['Careful restoration of an instrument', false],
                    ['Warm applause from an audience', false],
                ],
            ],
            [
                'name' => 'What does "contempt" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Contempt" means a strong feeling of dislike, scorn, and disrespect.',
                'options' => [
                    ['A strong feeling of dislike and disrespect', true],
                    ['Deep admiration and pride', false],
                    ['Quiet patience', false],
                    ['Playful curiosity', false],
                ],
            ],
            [
                'name' => 'What does "hubbub" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Hubbub" means a loud, confused noise, uproar, or commotion.',
                'options' => [
                    ['A loud, confused noise or commotion', true],
                    ['Complete quiet and stillness', false],
                    ['A slow flute melody', false],
                    ['A small wooden stage', false],
                ],
            ],
            [
                'name' => 'What does "iterated" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Iterated" means repeated or stated again for emphasis or clarity.',
                'options' => [
                    ['Repeated or stated again', true],
                    ['Forgotten immediately', false],
                    ['Hidden in brackets', false],
                    ['Played softly once', false],
                ],
            ],
            [
                'name' => 'What does "painstakingly" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => '"Painstakingly" means done with great care, thoroughness, and steady effort.',
                'options' => [
                    ['Done with great care, thoroughness, and effort', true],
                    ['Done carelessly in a rush', false],
                    ['Done without any planning', false],
                    ['Done loudly and angrily', false],
                ],
            ],
            [
                'name' => 'What does "root (for someone)" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & POETIC DEVICES',
                'solution' => 'To "root for" someone means to cheer them on and show support and encouragement.',
                'options' => [
                    ['Show support and encouragement', true],
                    ['Criticise harshly', false],
                    ['Ignore completely', false],
                    ['Plant a tree nearby', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Play Script Scene: Which option uses proper script format (speaker colon, stage directions in brackets, aside, and filler)?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Play Script, Invitation Letter, Idioms, Move Verbs, Speech, Metaphors & Music)',
                'solution' => 'A well-formatted script uses colons after speaker names, bracketed stage cues, an aside to the audience, and natural fillers.',
                'options' => [
                    ['ANURADHA: (sighing softly) Er... I love playing the tabla! | (Aside to audience) How do I tell Father? | MOTHER: (smiling) Follow your passion.', true],
                    ['Anuradha told her mother that she loved playing the tabla.', false],
                    ['Dear Diary, Today I played the tabla for an hour.', false],
                    ['Sitar, guitar, flute, tabla.', false],
                ],
            ],
            [
                'name' => 'Informal Invitation Letter: Which option includes warm greeting, World Music Day recital details, and affectionate close?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Play Script, Invitation Letter, Idioms, Move Verbs, Speech, Metaphors & Music)',
                'solution' => 'A warm invitation letter asks about grandparents\' well-being, gives the exact date/time/venue, invites them warmly, and closes affectionately.',
                'options' => [
                    ['Dear Grandpa and Grandma, Hope you are well! Please attend my Sitar recital on 21 June at 5 PM in the School Hall. Yours lovingly, Aarav.', true],
                    ['NOTICE: World Music Day is on 21 June.', false],
                    ['To The Editor, Please publish my music review.', false],
                    ['Come to school on 21 June.', false],
                ],
            ],
            [
                'name' => 'Phrases & Idioms in Context: Which option uses Unit 6 idioms ("bite the bullet", "bring it up", "through thick and thin") accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Play Script, Invitation Letter, Idioms, Move Verbs, Speech, Metaphors & Music)',
                'solution' => '"Bite the bullet", "bring it up", and "through thick and thin" are all used naturally.',
                'options' => [
                    ['Shruti decided to bite the bullet and bring it up with her father. Her friends stood by her through thick and thin.', true],
                    ['She bit the bullet with her teeth during the violin recital.', false],
                    ['All their practice went down the drain into a flute.', false],
                    ['He came around in circles on the terrace.', false],
                ],
            ],
            [
                'name' => 'Phrasal Verbs with "Move": Which option uses phrasal verbs with "move" (move in, move out, move on) accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Play Script, Invitation Letter, Idioms, Move Verbs, Speech, Metaphors & Music)',
                'solution' => '"Move in", "move out", and "move on" are all used accurately in context.',
                'options' => [
                    ['New neighbours will move in next week after the old tenants move out. Let us move on to the next song!', true],
                    ['Please move out the flute inside the case.', false],
                    ['They moved on the stage curtain with a hammer.', false],
                    ['She moved in the guitar chords quickly.', false],
                ],
            ],
            [
                'name' => 'Reported Speech with Exclamations: Which option accurately converts an exclamatory musical remark into reported speech?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Play Script, Invitation Letter, Idioms, Move Verbs, Speech, Metaphors & Music)',
                'solution' => 'Exclamations shift to "exclaimed with joy/wonder that..." with past tense backshift.',
                'options' => [
                    ['The listener exclaimed with delight that the blend of sitar and guitar was magical.', true],
                    ['The listener exclaimed how magical is the blend!', false],
                    ['The listener said that what a magical blend.', false],
                    ['The listener asked if was the blend magical.', false],
                ],
            ],
            [
                'name' => 'Metaphors & Similes for Music: Which option compares music to natural elements or companionship using a metaphor or simile?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Play Script, Invitation Letter, Idioms, Move Verbs, Speech, Metaphors & Music)',
                'solution' => 'Calling music "a steady anchor" (metaphor) or "like a cool stream" (simile) creates vivid imagery.',
                'options' => [
                    ['Music is a steady anchor in stormy weeks, flowing like a cool mountain stream that calms racing thoughts.', true],
                    ['Music consists of notes, scales, and rhythms.', false],
                    ['Aarav played his flute for fifteen minutes.', false],
                    ['Brackets show stage directions.', false],
                ],
            ],
            [
                'name' => 'Tradition & Innovation in Art: Which option explains how respecting classical roots while exploring new styles enriches music?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Play Script, Invitation Letter, Idioms, Move Verbs, Speech, Metaphors & Music)',
                'solution' => 'Classical roots give discipline and depth, while thoughtful fusion sparks fresh dialogue and connects diverse listeners.',
                'options' => [
                    ['Classical training gives depth and discipline, while blending new styles creates fresh dialogue that honours tradition and inspires new audiences.', true],
                    ['Exploring new musical styles always destroys classical roots.', false],
                    ['Traditional musicians should never listen to other instruments.', false],
                    ['Fusion music has no rhythm or melody.', false],
                ],
            ],
            [
                'name' => 'Music as Emotional Support: Which option reflects on how music helps people manage stress, celebrate joy, and feel understood?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Play Script, Invitation Letter, Idioms, Move Verbs, Speech, Metaphors & Music)',
                'solution' => 'Music soothes anxiety, expresses celebration, and offers comforting companionship when words fall short.',
                'options' => [
                    ['Music calms racing thoughts during stress, amplifies shared joy in celebrations, and acts like a loyal friend when we feel lonely.', true],
                    ['Music increases exam anxiety and ruins focus.', false],
                    ['Songs have no connection to human emotions.', false],
                    ['Only silence can help people celebrate festivals.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Harmony and Music, Assessment',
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
