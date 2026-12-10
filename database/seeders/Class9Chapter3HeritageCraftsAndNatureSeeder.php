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

class Class9Chapter3HeritageCraftsAndNatureSeeder extends Seeder
{
    /**
     * Seed the 50-question (50 Marks) CBSE assessment
     * ("Heritage Crafts and Nature, Assessment") under CBSE/NCERT -> Class 9 -> English -> Chapter 3: Heritage Crafts and Nature.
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
                'name' => 'Chapter 3: Heritage Crafts and Nature',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $passage1 = "SECTION A – READING COMPREHENSION: PASSAGE 1 (Questions 1–6)\n"
            .'At a regional handicrafts fair, artisans from coastal and desert towns arranged handwoven baskets, carved wooden combs, and braided palm-leaf fans across open stalls. '
            .'Visitors paused to admire how local reeds, natural dyes, and fine stitching turned everyday household items into works of regional art. '
            .'Organisers also hosted live demonstrations so young learners could see how patient handwork keeps heritage traditions alive.';

        $passage2 = "SECTION A – READING COMPREHENSION: PASSAGE 2 (Questions 7–12)\n"
            .'In a community courtyard garden, volunteers planted rows of marigolds, jasmine bushes, and leafy herbs in rich dark soil after the first monsoon showers. '
            .'Within weeks, shades of emerald, crimson, and golden yellow brightened the once bare corner of the neighbourhood. '
            .'Early each morning, residents walked along the brick border, watching butterflies hover over the fresh blossoms.';

        $questionsData = [
            // Section A — Passage 1 (Q1-Q6)
            [
                'name' => 'Where did the artisans come from, and what items did they display at the fair?',
                'description' => $passage1,
                'solution' => 'Artisans from coastal and desert towns displayed handwoven baskets, carved wooden combs, and braided palm-leaf fans.',
                'options' => [
                    ['From coastal and desert towns; handwoven baskets, carved wooden combs, and braided palm-leaf fans', true],
                    ['From mountain cities; plastic toys and steel utensils', false],
                    ['From foreign ports; glass globes and clocks', false],
                    ['From nearby factories; machine-printed posters', false],
                ],
            ],
            [
                'name' => 'What materials and techniques turned everyday items into regional art?',
                'description' => $passage1,
                'solution' => 'Local reeds, natural dyes, and fine stitching turned everyday household items into works of regional art.',
                'options' => [
                    ['Local reeds, natural dyes, and fine stitching', true],
                    ['Synthetic glue and neon spray paint', false],
                    ['Heavy iron bolts and concrete moulds', false],
                    ['Electric motors and plastic sheets', false],
                ],
            ],
            [
                'name' => 'Why did organisers host live demonstrations at the fair?',
                'description' => $passage1,
                'solution' => 'Organisers hosted live demonstrations so young learners could see how patient handwork keeps heritage traditions alive.',
                'options' => [
                    ['So young learners could see how patient handwork keeps heritage traditions alive', true],
                    ['To replace all artisans with automated machines', false],
                    ['To keep visitors away from the open stalls', false],
                    ['To sell fast food near the entrance', false],
                ],
            ],
            [
                'name' => 'What does the passage suggest about the value of traditional handwork?',
                'description' => $passage1,
                'solution' => 'It transforms everyday items into regional art and keeps cultural heritage traditions alive.',
                'options' => [
                    ['It turns everyday objects into regional art and keeps heritage traditions alive', true],
                    ['It is only useful for museum storage rooms', false],
                    ['It has no appeal for visitors or young learners', false],
                    ['It can only be done without natural materials', false],
                ],
            ],
            [
                'name' => 'Fill in the blank: Artisans arranged handwoven baskets, carved wooden combs, and _______ palm-leaf fans across open stalls.',
                'description' => $passage1,
                'solution' => 'The passage states: "and braided palm-leaf fans across open stalls."',
                'options' => [
                    ['braided', true],
                    ['melted', false],
                    ['broken', false],
                    ['hidden', false],
                ],
            ],
            [
                'name' => 'True or False: Visitors showed no interest in how the traditional items were crafted.',
                'description' => $passage1,
                'solution' => 'False. Visitors paused to admire how local reeds, natural dyes, and fine stitching shaped the items.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section A — Passage 2 (Q7-Q12)
            [
                'name' => 'What did volunteers plant in the community courtyard garden, and when?',
                'description' => $passage2,
                'solution' => 'They planted rows of marigolds, jasmine bushes, and leafy herbs after the first monsoon showers.',
                'options' => [
                    ['Rows of marigolds, jasmine bushes, and leafy herbs, after the first monsoon showers', true],
                    ['Tall pine trees and cactus plants, during midwinter snow', false],
                    ['Wheat and barley crops, before summer heat', false],
                    ['Only artificial plastic flowers, in autumn', false],
                ],
            ],
            [
                'name' => 'How did the garden change within a few weeks?',
                'description' => $passage2,
                'solution' => 'Shades of emerald, crimson, and golden yellow brightened the once bare corner of the neighbourhood.',
                'options' => [
                    ['Shades of emerald, crimson, and golden yellow brightened the once bare corner', true],
                    ['The soil dried into cracks and nothing sprouted', false],
                    ['Heavy storms washed away the brick border', false],
                    ['The courtyard stayed completely bare and grey', false],
                ],
            ],
            [
                'name' => 'What did residents observe each morning along the brick border?',
                'description' => $passage2,
                'solution' => 'They watched butterflies hover over the fresh blossoms.',
                'options' => [
                    ['Butterflies hovering over the fresh blossoms', true],
                    ['Stray cattle trampling the jasmine bushes', false],
                    ['Delivery trucks unloading wooden crates', false],
                    ['Frost covering the dark soil', false],
                ],
            ],
            [
                'name' => 'What colours are mentioned in the passage to describe the blooming garden?',
                'description' => $passage2,
                'solution' => 'The passage names emerald, crimson, and golden yellow.',
                'options' => [
                    ['Emerald, crimson, and golden yellow', true],
                    ['Silver, charcoal, and navy blue', false],
                    ['Violet, brown, and pale grey', false],
                    ['Black and white only', false],
                ],
            ],
            [
                'name' => 'Multiple Choice: What is the main theme of this passage?',
                'description' => $passage2,
                'solution' => 'Care and planting transform plain soil into a vibrant, living space of colour.',
                'options' => [
                    ['Care and planting transform plain soil into a vibrant, living space of colour', true],
                    ['Gardens grow only without water or tending', false],
                    ['Butterflies avoid flowering plants in the morning', false],
                    ['Brick borders prevent plants from blooming', false],
                ],
            ],
            [
                'name' => 'True or False: The courtyard corner remained completely bare even after the monsoon showers.',
                'description' => $passage2,
                'solution' => 'False. Within weeks, shades of emerald, crimson, and golden yellow brightened the corner.',
                'options' => [
                    ['False', true],
                    ['True', false],
                ],
            ],

            // Section B — Grammar & Vocabulary (Q13-Q42)
            [
                'name' => 'Match "indigenous" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, FIXED EXPRESSIONS & COLLOCATIONS',
                'solution' => '"Indigenous" means local—originating or occurring naturally in a particular place.',
                'options' => [
                    ['local—from where it originated', true],
                    ['new and original', false],
                    ['imported from abroad', false],
                    ['temporary and fragile', false],
                ],
            ],
            [
                'name' => 'Match "industrious" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, FIXED EXPRESSIONS & COLLOCATIONS',
                'solution' => '"Industrious" means diligent and hardworking.',
                'options' => [
                    ['hardworking', true],
                    ['elaborate', false],
                    ['careless', false],
                    ['lazy', false],
                ],
            ],
            [
                'name' => 'Match "intricate" with its meaning:',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, FIXED EXPRESSIONS & COLLOCATIONS',
                'solution' => '"Intricate" means very complicated, elaborate, and finely detailed.',
                'options' => [
                    ['elaborate and detailed', true],
                    ['brought out', false],
                    ['plain and simple', false],
                    ['unfinished', false],
                ],
            ],
            [
                'name' => 'Form a fixed expression with "and": wear and _______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, FIXED EXPRESSIONS & COLLOCATIONS',
                'solution' => '"Wear and tear" is a fixed binomial expression meaning damage from everyday use.',
                'options' => [
                    ['tear', true],
                    ['mend', false],
                    ['fold', false],
                    ['paint', false],
                ],
            ],
            [
                'name' => 'Form a fixed expression with "and": fact and _______',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, FIXED EXPRESSIONS & COLLOCATIONS',
                'solution' => '"Facts and figures" (or "fact and figures") is a standard fixed expression referring to accurate details and numbers.',
                'options' => [
                    ['figures', true],
                    ['fables', false],
                    ['feathers', false],
                    ['flowers', false],
                ],
            ],
            [
                'name' => 'Choose the matching meaning for "all and sundry":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, FIXED EXPRESSIONS & COLLOCATIONS',
                'solution' => '"All and sundry" means everyone, without distinction or exclusion.',
                'options' => [
                    ['everyone, not just a few special people', true],
                    ['a sudden escape', false],
                    ['only close family members', false],
                    ['nobody at all', false],
                ],
            ],
            [
                'name' => 'Choose the right collocation: The students have to _______ the English exam tomorrow.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, FIXED EXPRESSIONS & COLLOCATIONS',
                'solution' => 'In standard English collocation, students "take" an exam (teachers "give" an exam).',
                'options' => [
                    ['take', true],
                    ['give', false],
                    ['make', false],
                    ['do', false],
                ],
            ],
            [
                'name' => 'Choose the right collocation: I must _______ responsibility for my work.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: VOCABULARY, FIXED EXPRESSIONS & COLLOCATIONS',
                'solution' => 'The natural collocation is "take responsibility".',
                'options' => [
                    ['take', true],
                    ['own', false],
                    ['borrow', false],
                    ['break', false],
                ],
            ],

            // Present Perfect Tense, Painting Vocabulary & Colour Shades (Q21-Q28)
            [
                'name' => 'Fill in the Present Perfect form of "create": Puppeteers _______ intricate characters over the years.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRESENT PERFECT, PAINTING VOCABULARY & COLOURS',
                'solution' => 'Plural subject "Puppeteers" takes "have created" in Present Perfect.',
                'options' => [
                    ['have created', true],
                    ['has created', false],
                    ['are create', false],
                    ['created', false],
                ],
            ],
            [
                'name' => 'Fill in the Present Perfect form of "evolve": Traditional craft _______ using new ideas while keeping old skills.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRESENT PERFECT, PAINTING VOCABULARY & COLOURS',
                'solution' => 'Singular subject "Traditional craft" takes "has evolved" in Present Perfect.',
                'options' => [
                    ['has evolved', true],
                    ['have evolved', false],
                    ['is evolve', false],
                    ['evolving', false],
                ],
            ],
            [
                'name' => 'Fill in the Present Perfect form of "pass": Many artisans _______ down their craft through generations.',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRESENT PERFECT, PAINTING VOCABULARY & COLOURS',
                'solution' => 'Plural subject "Many artisans" takes "have passed" in Present Perfect.',
                'options' => [
                    ['have passed', true],
                    ['has passed', false],
                    ['was passed', false],
                    ['passing', false],
                ],
            ],
            [
                'name' => 'Identify the Present Perfect verb in: "Gujarat\'s women workers have worked tirelessly in pankha-making."',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRESENT PERFECT, PAINTING VOCABULARY & COLOURS',
                'solution' => '"Have worked" uses "have + past participle", which is the Present Perfect verb.',
                'options' => [
                    ['have worked', true],
                    ['tirelessly', false],
                    ['women workers', false],
                    ['pankha-making', false],
                ],
            ],
            [
                'name' => 'Which painting word means a picture of someone\'s face or features?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRESENT PERFECT, PAINTING VOCABULARY & COLOURS',
                'solution' => 'A "portrait" is a painting, drawing, or photograph depicting a person, especially their face.',
                'options' => [
                    ['portrait', true],
                    ['mural', false],
                    ['easel', false],
                    ['palette', false],
                ],
            ],
            [
                'name' => 'Which painting word means a large painting applied directly onto a wall?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRESENT PERFECT, PAINTING VOCABULARY & COLOURS',
                'solution' => 'A "mural" is a large artwork painted or applied directly onto a wall or ceiling.',
                'options' => [
                    ['mural', true],
                    ['easel', false],
                    ['portrait', false],
                    ['sketchbook', false],
                ],
            ],
            [
                'name' => 'Which shade belongs to the green family?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRESENT PERFECT, PAINTING VOCABULARY & COLOURS',
                'solution' => 'Jade is a rich shade of green, whereas Vermilion is red and Indigo is deep blue.',
                'options' => [
                    ['Jade', true],
                    ['Vermilion', false],
                    ['Indigo', false],
                    ['Crimson', false],
                ],
            ],
            [
                'name' => 'Which shade belongs to the blue family?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: PRESENT PERFECT, PAINTING VOCABULARY & COLOURS',
                'solution' => 'Cobalt blue belongs to the blue family (Salmon is pink-orange; Olive is green).',
                'options' => [
                    ['Cobalt blue', true],
                    ['Salmon', false],
                    ['Olive', false],
                    ['Vermilion', false],
                ],
            ],

            // Unit Knowledge & Literary Devices Checks (Q29-Q42)
            [
                'name' => 'In "Winds of Change", from which word does "punkha" or "pankha" originate?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => '"Pankha" originates from the word "pankh", meaning the feather or wing of a bird.',
                'options' => [
                    ['"pankh", meaning feather of a bird', true],
                    ['"pani", meaning water', false],
                    ['"pathar", meaning stone', false],
                    ['"phool", meaning flower', false],
                ],
            ],
            [
                'name' => 'Where can ancient evidence of the small plumed "pankhi" be found?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => 'Ancient evidence appears in the 2nd-century CE Buddhist wall paintings at Ajanta.',
                'options' => [
                    ['In 2nd-century CE Buddhist wall paintings at Ajanta', true],
                    ['In modern airport lounges', false],
                    ['On 20th-century plastic packaging', false],
                    ['Inside underground coal mines', false],
                ],
            ],
            [
                'name' => 'Which state is famous for appliqué and zardozi hand fans?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => 'Rajasthan is celebrated for exquisite appliqué and zardozi hand fans.',
                'options' => [
                    ['Rajasthan', true],
                    ['Kerala', false],
                    ['Assam', false],
                    ['Goa', false],
                ],
            ],
            [
                'name' => 'Which state is known as a centre for bead craft and mirror-work hand fans?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => 'Gujarat is famous as a centre for bead craft and mirror-work hand fans.',
                'options' => [
                    ['Gujarat', true],
                    ['Punjab', false],
                    ['Sikkim', false],
                    ['Manipur', false],
                ],
            ],
            [
                'name' => 'What are Bengal\'s palm-leaf hand fans locally called?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => 'Bengal\'s traditional palm-leaf hand fans are locally called "Tal Patar Pankha".',
                'options' => [
                    ['Tal Patar Pankha', true],
                    ['Phadh', false],
                    ['Zardozi', false],
                    ['Kalamkari', false],
                ],
            ],
            [
                'name' => 'How do workshops and exhibitions help preserve pankha-making?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => 'They let artisans demonstrate their craft, raise awareness, and build sustainable livelihoods.',
                'options' => [
                    ['They let artisans demonstrate their craft, raise awareness, and build sustainable livelihoods', true],
                    ['They replace hand fans with plastic fans', false],
                    ['They hide artisans\' work from the public', false],
                    ['They ban traditional reeds and palm leaves', false],
                ],
            ],
            [
                'name' => 'Who is the poet of "Canvas of Soil"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => 'Maya Anthony wrote the poem "Canvas of Soil".',
                'options' => [
                    ['Maya Anthony', true],
                    ['Toru Dutt', false],
                    ['Subramania Bharati', false],
                    ['Sarojini Naidu', false],
                ],
            ],
            [
                'name' => 'What is the rhyme scheme of each stanza in "Canvas of Soil"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => 'Each stanza of "Canvas of Soil" follows an AABB rhyme scheme.',
                'options' => [
                    ['AABB', true],
                    ['ABAB', false],
                    ['ABBA', false],
                    ['AAAA', false],
                ],
            ],
            [
                'name' => 'Identify an example of alliteration from "Canvas of Soil":',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => '"Blossoms bloom" repeats the initial /b/ consonant sound, demonstrating alliteration.',
                'options' => [
                    ['Blossoms bloom', true],
                    ['ever new', false],
                    ['plot wide', false],
                    ['red and blue', false],
                ],
            ],
            [
                'name' => 'What literary device is used when seeds are called "Brushstrokes of seeds" and each plot is called "a canvas wide"?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => 'Calling seeds "brushstrokes" and a plot "a canvas" directly without "like" or "as" is a metaphor.',
                'options' => [
                    ['Metaphor', true],
                    ['Simile', false],
                    ['Onomatopoeia', false],
                    ['Spoonerism', false],
                ],
            ],
            [
                'name' => 'What is an "allegory" as explained in Unit 3?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => 'An allegory operates on both surface and deeper symbolic levels, such as a garden representing life\'s growth and diversity.',
                'options' => [
                    ['A device operating on surface and deeper symbolic levels (e.g., a garden representing life)', true],
                    ['An alphabetical list of dictionary meanings', false],
                    ['A humorous five-line poem', false],
                    ['A formal letter to a municipal officer', false],
                ],
            ],
            [
                'name' => 'What does "encrusted" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => '"Encrusted" means covered or decorated with a crust or layer of ornamental work.',
                'options' => [
                    ['Covered or decorated with a layer of ornamental work', true],
                    ['Completely plain and bare', false],
                    ['Soft and liquid', false],
                    ['Folded inside a drawer', false],
                ],
            ],
            [
                'name' => 'What does "perpetually" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => '"Perpetually" means constantly, continuously, or without interruption.',
                'options' => [
                    ['Constantly or continuously', true],
                    ['Rarely or never', false],
                    ['Once a decade', false],
                    ['Quickly for one second', false],
                ],
            ],
            [
                'name' => 'What does "advent" mean?',
                'description' => 'SECTION B – GRAMMAR & VOCABULARY: UNIT KNOWLEDGE & LITERARY DEVICES',
                'solution' => '"Advent" means the arrival or coming into view of a notable person, thing, or event.',
                'options' => [
                    ['Arrival or coming into view', true],
                    ['Departure or disappearance', false],
                    ['Sudden failure', false],
                    ['Silent sleep', false],
                ],
            ],

            // Section C — Creative & Functional Writing (Q43-Q50)
            [
                'name' => 'Factual Description of an Artefact: Which option gives an objective factual description of a traditional hand fan without personal opinion?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Factual Description, Garden Description, Expressions, Collocations, Present Perfect & Heritage)',
                'solution' => 'A factual description states appearance, shape, materials, region, and traditional use objectively without opinions.',
                'options' => [
                    ['The Tal Patar Pankha is a circular palm-leaf hand fan from Bengal. Woven from dried palmyra leaves with a bamboo handle, it is used for cooling.', true],
                    ['I think hand fans are the prettiest things ever made!', false],
                    ['Dear Diary, I bought a fan at the fair today.', false],
                    ['Fans, baskets, combs, dyes.', false],
                ],
            ],
            [
                'name' => 'Descriptive Garden Piece: Which option vividly highlights colour shades, petal textures, leaf tones, and sunlight?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Factual Description, Garden Description, Expressions, Collocations, Present Perfect & Heritage)',
                'solution' => 'Rich descriptive writing blends specific colour shades (crimson, emerald, cobalt), textures, and light.',
                'options' => [
                    ['Morning sunlight gilded the emerald herb leaves while velvety crimson roses and cobalt bluebells glowed beside the brick border.', true],
                    ['The garden had plants and flowers in dirt.', false],
                    ['Take responsibility for your work.', false],
                    ['All and sundry visited the courtyard.', false],
                ],
            ],
            [
                'name' => 'Fixed Expressions in Sentences: Which option uses fixed expressions with "and" accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Factual Description, Garden Description, Expressions, Collocations, Present Perfect & Heritage)',
                'solution' => '"Wear and tear", "thick and thin", and "all and sundry" are used accurately in context.',
                'options' => [
                    ['Good bamboo resists wear and tear. The artisans stood together through thick and thin, welcoming all and sundry to their fair.', true],
                    ['Good bamboo resists wear and fold through thick and dry.', false],
                    ['Time and under, all and few visited the stall.', false],
                    ['Fact and feathers proved the story.', false],
                ],
            ],
            [
                'name' => 'Collocations in Sentences: Which option uses natural English collocations accurately?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Factual Description, Garden Description, Expressions, Collocations, Present Perfect & Heritage)',
                'solution' => '"Sustainable livelihood", "take responsibility", and "take the exam" are natural collocations.',
                'options' => [
                    ['Exhibitions support a sustainable livelihood for weavers. Students must take responsibility and prepare before they take the exam.', true],
                    ['Students must own responsibility before they give the exam.', false],
                    ['She took a seat and drank a heavy melody.', false],
                    ['Artisans improve grammar on palm leaves.', false],
                ],
            ],
            [
                'name' => 'Present Perfect Tense: Which option uses Present Perfect (has/have + past participle) to describe how crafts have evolved?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Factual Description, Garden Description, Expressions, Collocations, Present Perfect & Heritage)',
                'solution' => '"Have passed", "has evolved", and "have created" correctly use Present Perfect.',
                'options' => [
                    ['Artisans have passed down weaving skills for centuries. Craft has evolved with new dyes, and puppeteers have created fresh designs.', true],
                    ['Artisans has passed down skills and craft have evolved.', false],
                    ['Puppeteers creating intricate characters yesterday.', false],
                    ['Traditional craft will evolved last year.', false],
                ],
            ],
            [
                'name' => 'Colour & Art Vocabulary: Which option accurately uses painting and colour words (palette, hue, canvas, portrait, mural, crimson, indigo)?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Factual Description, Garden Description, Expressions, Collocations, Present Perfect & Heritage)',
                'solution' => '"Palette", "mural", "crimson", and "indigo" are used accurately in an artistic context.',
                'options' => [
                    ['Mixing crimson and indigo on her palette, the artist painted a vibrant wall mural beside a quiet portrait.', true],
                    ['She cooked an indigo easel in a crimson kitchen.', false],
                    ['The mural portrait ate a palette of canvas.', false],
                    ['Cobalt blue is a type of wooden comb.', false],
                ],
            ],
            [
                'name' => 'Metaphor & Imagery: Which option uses metaphor or visual imagery to compare a garden or craft to a work of art?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Factual Description, Garden Description, Expressions, Collocations, Present Perfect & Heritage)',
                'solution' => 'Calling the garden "a living canvas" and petals "strokes of gold" creates vivid metaphor and visual imagery.',
                'options' => [
                    ['The morning garden became a living canvas where marigold petals shone like brushstrokes of gold across rich dark soil.', true],
                    ['The garden has twenty marigolds and four jasmine bushes.', false],
                    ['Present Perfect uses has or have.', false],
                    ['Rajasthan is famous for hand fans.', false],
                ],
            ],
            [
                'name' => 'Preserving Heritage Crafts: Which option best explains how balancing traditional skills with modern awareness keeps heritage crafts alive?',
                'description' => 'SECTION C – CREATIVE & FUNCTIONAL WRITING (Factual Description, Garden Description, Expressions, Collocations, Present Perfect & Heritage)',
                'solution' => 'Preserving authentic handwork while using fairs, workshops, and modern outreach helps artisans earn fair livelihoods and pass skills on.',
                'options' => [
                    ['Keeping authentic handwork alive while using exhibitions, workshops, and modern outreach helps artisans earn fair livelihoods and inspire young learners.', true],
                    ['Artisans should stop demonstrating their crafts to young people.', false],
                    ['Modern awareness always destroys traditional handwork.', false],
                    ['Plastic factory items preserve regional heritage best.', false],
                ],
            ],
        ];

        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => 'Heritage Crafts and Nature, Assessment',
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
