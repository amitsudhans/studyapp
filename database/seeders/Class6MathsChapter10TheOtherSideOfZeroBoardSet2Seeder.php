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

class Class6MathsChapter10TheOtherSideOfZeroBoardSet2Seeder extends Seeder
{
    public function run(): void
    {
        $admin = User::whereHas('profile', fn ($q) => $q->where('type', 3))->first()
            ?? User::find(2);

        if (! $admin) {
            return;
        }

        $syllabus = Syllabus::firstOrCreate(['name' => 'CBSE/NCERT']);
        $standard = Standard::firstOrCreate(
            ['name' => 'Class 6', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Chapter 10: The Other Side of Zero', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
            ['syllabus_id' => $syllabus->id]
        );

        $secA = 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)';
        $secB = 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)';
        $secC = 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)';
        $secD = 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)';
        $secE = 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)';

        $questionsData = [
            // Section A: 18 MCQs + 2 Assertion-Reason
            [
                'name' => '[Board S2] Q1. In Bela’s Building of Fun (page 243–244), what button presses take you from the Welcome Hall (0) to four floors up and three floors down?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['++++ (+4) and ––– (–3)', true],
                    ['––– (–3) and ++++ (+4)', false],
                    ['+++ (+3) and –––– (–4)', false],
                    ['++ (+2) and –– (–2)', false],
                ],
                'solution' => "Step 1: 4 floors up = ++++ or +4; 3 floors down = ––– or –3.\nAnswer: ++++ (+4) and ––– (–3)",
            ],
            [
                'name' => '[Board S2] Q2. Who is on the lowest floor among Jay (Art Centre, +2), Asin (Sports Centre, +5), Binnu (Cinema Centre, –3), and Aman (Toy Store, –1)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Binnu (Floor –3)', true],
                    ['Aman (Floor –1)', false],
                    ['Jay (Floor +2)', false],
                    ['Asin (Floor +5)', false],
                ],
                'solution' => "Step 1: –3 < –1 < +2 < +5, so Binnu is on the lowest floor.\nAnswer: Binnu (Floor –3)",
            ],
            [
                'name' => '[Board S2] Q3. On the ground floor, Basant presses +3 by mistake. What single button press cancels it back to 0?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–3 (the inverse of +3)', true],
                    ['+3', false],
                    ['0', false],
                    ['–6', false],
                ],
                'solution' => "Step 1: (+3) + (–3) = 0.\nAnswer: –3 (the inverse of +3)",
            ],
            [
                'name' => '[Board S2] Q4. Which symbol correctly fills the box: –5 [ ] –3?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['<', true],
                    ['>', false],
                    ['=', false],
                    ['≥', false],
                ],
                'solution' => "Step 1: Floor –5 is lower than Floor –3, so –5 < –3.\nAnswer: <",
            ],
            [
                'name' => '[Board S2] Q5. Evaluate: (–1) + (+2) + (–3).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–2', true],
                    ['+2', false],
                    ['–4', false],
                    ['0', false],
                ],
                'solution' => "Step 1: –1 + 2 = +1; +1 + (–3) = –2.\nAnswer: –2",
            ],
            [
                'name' => '[Board S2] Q6. Evaluate: (–1) – (+3) (Target Floor –1, Starting Floor +3, page 249).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–4', true],
                    ['+4', false],
                    ['+2', false],
                    ['–2', false],
                ],
                'solution' => "Step 1: From +3 to –1 requires going 4 floors down: –4.\nAnswer: –4",
            ],
            [
                'name' => '[Board S2] Q7. Evaluate: (+1500) – (–1500) (page 251).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['+3000', true],
                    ['0', false],
                    ['–3000', false],
                    ['+1500', false],
                ],
                'solution' => "Step 1: 1500 + 1500 = +3000.\nAnswer: +3000",
            ],
            [
                'name' => '[Board S2] Q8. On a number line, how many steps and in which direction must you move to go from 3 to –2 (page 253)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5 steps backward (–5)', true],
                    ['5 steps forward (+5)', false],
                    ['1 step backward (–1)', false],
                    ['6 steps backward (–6)', false],
                ],
                'solution' => "Step 1: –2 – 3 = –5 (5 steps to the left).\nAnswer: 5 steps backward (–5)",
            ],
            [
                'name' => '[Board S2] Q9. Evaluate using the unmarked number line (page 254): (–100) – (+250).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–350', true],
                    ['+150', false],
                    ['–150', false],
                    ['+350', false],
                ],
                'solution' => "Step 1: 250 + ? = –100 ⇒ ? = –350.\nAnswer: –350",
            ],
            [
                'name' => '[Board S2] Q10. Evaluate using tokens (page 258): +4 – (–6).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['+10', true],
                    ['–2', false],
                    ['+2', false],
                    ['–10', false],
                ],
                'solution' => "Step 1: Adding 6 zero pairs and removing 6 negatives leaves 4 + 6 = +10.\nAnswer: +10",
            ],
            [
                'name' => '[Board S2] Q11. Evaluate: (+8) – (–7) (page 259, Q2b).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['+15', true],
                    ['+1', false],
                    ['–1', false],
                    ['–15', false],
                ],
                'solution' => "Step 1: (+8) + (+7) = +15.\nAnswer: +15",
            ],
            [
                'name' => '[Board S2] Q12. What is the height of Mount Everest above sea level (Solution page 10)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['+8,848 m', true],
                    ['+10,994 m', false],
                    ['+1,500 m', false],
                    ['–8,848 m', false],
                ],
                'solution' => "Step 1: Mount Everest is 8,848 m above sea level.\nAnswer: +8,848 m",
            ],
            [
                'name' => '[Board S2] Q13. In the blue amazing grid on page 265 (top row –11, –10, –9, –8), what is the constant sum of any 4 circled numbers (one per row and column)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–14', true],
                    ['–8', false],
                    ['–1', false],
                    ['0', false],
                ],
                'solution' => "Step 1: Solutions page 12 gives –14 for the second grid on page 265 (e.g. –11 + (–6) + (–1) + 4 = –14).\nAnswer: –14",
            ],
            [
                'name' => '[Board S2] Q14. Complete the alternating sequence (page 266, Q6b): 3, 4, 2, 5, 1, 6, 0, 7, ___, ___, ___.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–1, 8, –2', true],
                    ['–1, 7, –2', false],
                    ['1, 8, 2', false],
                    ['–2, 8, –3', false],
                ],
                'solution' => "Step 1: Odd positions decrease by 1 (3,2,1,0,–1,–2); even positions increase by 1 (4,5,6,7,8).\nAnswer: –1, 8, –2",
            ],
            [
                'name' => '[Board S2] Q15. What is ALWAYS the sign of (positive integer) – (negative integer) (page 266, Q8a)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Always positive', true],
                    ['Always negative', false],
                    ['Can be positive or negative', false],
                    ['Always zero', false],
                ],
                'solution' => "Step 1: (positive) – (negative) = (positive) + (positive), which is always positive.\nAnswer: Always positive",
            ],
            [
                'name' => '[Board S2] Q16. In ancient China’s Nine Chapters on Mathematical Art (Jiuzhang Suanshu), positive and negative numbers were represented using:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Red and black rods', true],
                    ['Blue and yellow tiles', false],
                    ['Roman numerals only', false],
                    ['Decimal points', false],
                ],
                'solution' => "Step 1: Positive and negative numbers were represented using red and black counting rods.\nAnswer: Red and black rods",
            ],
            [
                'name' => '[Board S2] Q17. Who wrote about credits, debits, and negative account balances in the Arthaśhāstra (c. 300 BCE)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Kautilya', true],
                    ['Brahmagupta', false],
                    ['Lazare Carnot', false],
                    ['Aryabhata', false],
                ],
                'solution' => "Step 1: Kautilya wrote extensively on credit, debit, and negative balances in the Arthashastra.\nAnswer: Kautilya",
            ],
            [
                'name' => '[Board S2] Q18. In the Integers Snakes and Ladders game (page 271), each player starts at 0 and can win by reaching:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Either –50 or +50', true],
                    ['+100 only', false],
                    ['+50 only', false],
                    ['–100 only', false],
                ],
                'solution' => "Step 1: Players can reach either –50 or +50 to win.\nAnswer: Either –50 or +50",
            ],
            [
                'name' => "[Board S2] Q19. Assertion (A): The sum of a number and its additive inverse is always 0.\nReason (R): Moving +k steps and then –k steps brings you back to the starting position.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: k + (–k) = 0, returning to the starting point.\nAnswer: Both A and R are true, and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S2] Q20. Assertion (A): (negative integer) – (negative integer) is ALWAYS negative.\nReason (R): Subtracting –2 from –5 gives –3 (negative), whereas subtracting –5 from –2 gives +3 (positive).",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'solution' => "Step 1: (negative) – (negative) can be positive, negative, or zero (A is false, R is true).\nAnswer: A is false, but R is true",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S2] Q21. Write three different starting-floor and movement expressions that reach Floor –5 (page 245, Q3).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(+2)+(–7)=–5, (+1)+(–6)=–5, and 0+(–5)=–5 (or (–2)+(–3)=–5)', true],
                    ['(+2)+(+7)=–5, (+1)+(+6)=–5, 0+(+5)=–5', false],
                    ['(–5)+(–2)=–5, (–5)+(–1)=–5', false],
                    ['(+5)+(–5)=–5', false],
                ],
                'solution' => "Step 1: Starting Floor + Movement = –5: (+2)+(–7)=–5, (+1)+(–6)=–5, 0+(–5)=–5.\nAnswer: (+2)+(–7)=–5, (+1)+(–6)=–5, and 0+(–5)=–5 (or (–2)+(–3)=–5)",
            ],
            [
                'name' => '[Board S2] Q22. Compare using < or >: (a) +17 [ ] –10, (b) 0 [ ] –20, (c) –25 [ ] –7, (d) +15 [ ] –17.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) >, (b) >, (c) <, (d) >', true],
                    ['(a) >, (b) <, (c) >, (d) >', false],
                    ['(a) <, (b) >, (c) <, (d) <', false],
                    ['(a) >, (b) >, (c) >, (d) <', false],
                ],
                'solution' => "Step 1: +17 > –10; 0 > –20; –25 < –7; +15 > –17.\nAnswer: (a) >, (b) >, (c) <, (d) >",
            ],
            [
                'name' => '[Board S2] Q23. Evaluate: (a) –5 + 0, (b) 7 + (–7), (c) –10 + 20, (d) 10 – 20.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) –5, (b) 0, (c) +10, (d) –10', true],
                    ['(a) 0, (b) 14, (c) +10, (d) +10', false],
                    ['(a) –5, (b) 0, (c) –10, (d) +10', false],
                    ['(a) +5, (b) 0, (c) +30, (d) –10', false],
                ],
                'solution' => "Step 1: –5+0=–5; 7+(–7)=0; –10+20=10; 10–20=–10.\nAnswer: (a) –5, (b) 0, (c) +10, (d) –10",
            ],
            [
                'name' => '[Board S2] Q24. Give three integers whose sum is –8 (page 265, Q2).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['–5, +7, –10 (since –5 + 7 – 10 = –8)', true],
                    ['–5, +7, +10', false],
                    ['–2, –3, –4', false],
                    ['+5, +3, 0', false],
                ],
                'solution' => "Step 1: (–5) + (+7) + (–10) = 2 – 10 = –8.\nAnswer: –5, +7, –10 (since –5 + 7 – 10 = –8)",
            ],
            [
                'name' => '[Board S2] Q25. Why is 0°C important on a Celsius thermometer, and what do negative temperatures mean?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['0°C is the freezing point of water; negative temperatures represent temperatures colder than (below) the freezing point', true],
                    ['0°C is the boiling point of water; negative temperatures are hotter', false],
                    ['0°C is the coldest possible temperature', false],
                    ['Negative temperatures do not exist on thermometers', false],
                ],
                'solution' => "Step 1: 0°C marks the freezing point of water; temperatures below freezing are negative.\nAnswer: 0°C is the freezing point of water; negative temperatures represent temperatures colder than (below) the freezing point",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S2] Q26. Evaluate using the Building of Fun / subtraction as movement (page 249): (a) (+1) – (+4), (b) (0) – (–2), (c) (–4) – (–3), (d) (–2) – (–2), (e) (+3) – (–3).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) –3, (b) +2, (c) –1, (d) 0, (e) +6', true],
                    ['(a) +3, (b) –2, (c) –7, (d) –4, (e) 0', false],
                    ['(a) –3, (b) –2, (c) +1, (d) 0, (e) +6', false],
                    ['(a) –5, (b) +2, (c) –1, (d) 0, (e) 0', false],
                ],
                'solution' => "Step 1: (a) 1–4=–3; (b) 0+2=+2; (c) –4+3=–1; (d) –2+2=0; (e) 3+3=+6.\nAnswer: (a) –3, (b) +2, (c) –1, (d) 0, (e) +6",
            ],
            [
                'name' => '[Board S2] Q27. Evaluate using unmarked number lines (page 255): (a) +105 – (–55), (b) +80 – (–150), and (c) –99 + (+200).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) +160, (b) +230, (c) +101', true],
                    ['(a) +50, (b) –70, (c) –299', false],
                    ['(a) +160, (b) +70, (c) +101', false],
                    ['(a) +150, (b) +230, (c) +99', false],
                ],
                'solution' => "Step 1: 105+55=160; 80+150=230; –99+200=101.\nAnswer: (a) +160, (b) +230, (c) +101",
            ],
            [
                'name' => '[Board S2] Q28. Complete the subtractions using tokens (page 258, Q2): (a) (–5) – (–7), (b) (+10) – (+13), (c) (–7) – (–9), (d) (+3) – (+8), (e) (+3) – (+15).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) +2, (b) –3, (c) +2, (d) –5, (e) –12', true],
                    ['(a) –2, (b) +3, (c) –2, (d) +5, (e) +12', false],
                    ['(a) +2, (b) –3, (c) –16, (d) –5, (e) –12', false],
                    ['(a) –12, (b) –3, (c) +2, (d) –5, (e) –18', false],
                ],
                'solution' => "Step 1: (a) –5+7=+2; (b) 10–13=–3; (c) –7+9=+2; (d) 3–8=–5; (e) 3–15=–12.\nAnswer: (a) +2, (b) –3, (c) +2, (d) –5, (e) –12",
            ],
            [
                'name' => '[Board S2] Q29. Explain why it is generally better to maintain a positive bank balance, and give one situation where a temporary negative balance might be worthwhile (page 259–260).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Negative balances incur extra bank interest/fees; temporary negative balance can be worthwhile for a strategic business purchase that earns more profit (e.g. ₹150 purchase enabling ₹200 earnings)', true],
                    ['Banks pay you bonus money when your balance is negative', false],
                    ['Positive balances always incur interest penalties', false],
                    ['Negative balances cannot be repaid', false],
                ],
                'solution' => "Step 1: Banks charge interest/fees on negative balances, so positive is better; however, a strategic investment yielding higher returns can justify a brief negative balance.\nAnswer: Negative balances incur extra bank interest/fees; temporary negative balance can be worthwhile for a strategic business purchase that earns more profit (e.g. ₹150 purchase enabling ₹200 earnings)",
            ],
            [
                'name' => '[Board S2] Q30. Write all integers between the given pairs in increasing order (page 265, Q1): (a) 0 and –7, (b) –4 and 4, (c) –30 and –23.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) –6,–5,–4,–3,–2,–1; (b) –3,–2,–1,0,1,2,3; (c) –29,–28,–27,–26,–25,–24', true],
                    ['(a) –1,–2,–3,–4,–5,–6; (b) 3,2,1,0,–1,–2,–3; (c) –24,–25,–26,–27,–28,–29', false],
                    ['(a) –7 to 0 inclusive; (b) –4 to 4 inclusive; (c) –30 to –23 inclusive', false],
                    ['(a) –6,–5,–4,–3,–2; (b) –3,–2,–1,1,2,3; (c) –29,–28,–27,–26', false],
                ],
                'solution' => "Step 1: Strictly between the endpoints in increasing order (left to right on the number line).\nAnswer: (a) –6,–5,–4,–3,–2,–1; (b) –3,–2,–1,0,1,2,3; (c) –29,–28,–27,–26,–25,–24",
            ],
            [
                'name' => '[Board S2] Q31. Why did the Bakshali manuscript (c. 300 CE) mark a milestone in negative numbers, and how did negative numbers later reach Europe (page 267–268)?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Bakshali manuscript used negative numbers explicitly in accounting (with a symbol after the number); Indian rules spread to the Arab world by the 9th century and to Europe by the 13th century', true],
                    ['Bakshali manuscript was written in Europe in the 18th century', false],
                    ['Negative numbers were invented by Lazare Carnot', false],
                    ['Negative numbers were never used in India', false],
                ],
                'solution' => "Step 1: Bakshali manuscript (c. 300 CE) used a trailing symbol for negatives; Brahmagupta's work reached Arabs (9th c.) and Europe (13th c.).\nAnswer: Bakshali manuscript used negative numbers explicitly in accounting (with a symbol after the number); Indian rules spread to the Arab world by the 9th century and to Europe by the 13th century",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S2] Q32. Evaluate all six token subtraction problems (page 259, Q2): (a) (–3)–(+10), (b) (+8)–(–7), (c) (–5)–(+9), (d) (–9)–(+10), (e) (+6)–(–4), (f) (–2)–(+7).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) –13, (b) +15, (c) –14, (d) –19, (e) +10, (f) –9', true],
                    ['(a) +7, (b) +1, (c) +4, (d) +1, (e) +2, (f) +5', false],
                    ['(a) –13, (b) –15, (c) –14, (d) –19, (e) –10, (f) –9', false],
                    ['(a) –7, (b) +15, (c) –4, (d) –19, (e) +10, (f) –5', false],
                ],
                'solution' => "Step 1: (a) –3–10=–13; (b) 8+7=15; (c) –5–9=–14; (d) –9–10=–19; (e) 6+4=10; (f) –2–7=–9.\nAnswer: (a) –13, (b) +15, (c) –14, (d) –19, (e) +10, (f) –9",
            ],
            [
                'name' => '[Board S2] Q33. State Brahmagupta’s 5 Rules for Subtraction (page 268, 18.31–18.32) with an example for each.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(1) larger pos – smaller pos = pos (3–2=1); (2) smaller pos – larger pos = neg (2–3=–1); (3) subtracting neg = adding pos (2–(–3)=2+3); (4) number – itself = 0 (–2–(–2)=0); (5) number – 0 = same number (–2–0=–2) & 0 – number = inverse (0–(–2)=2)', true],
                    ['(1) smaller – larger = 0; (2) 0 – number = 0', false],
                    ['Subtracting a negative always gives a negative', false],
                    ['Only positive numbers can be subtracted', false],
                ],
                'solution' => "Step 1: All 5 rules from Brahmasphutasiddhanta 18.31–18.32 match modern integer subtraction.\nAnswer: (1) larger pos – smaller pos = pos (3–2=1); (2) smaller pos – larger pos = neg (2–3=–1); (3) subtracting neg = adding pos (2–(–3)=2+3); (4) number – itself = 0 (–2–(–2)=0); (5) number – 0 = same number (–2–0=–2) & 0 – number = inverse (0–(–2)=2)",
            ],
            [
                'name' => '[Board S2] Q34. Classify the sign of each expression (page 266, Q8): (a) (pos)–(neg), (b) (pos)+(neg), (c) (neg)+(neg), (d) (neg)–(neg), (e) (neg)–(pos), (f) (neg)+(pos) as "always positive", "always negative", or "can be positive, negative, or zero".',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) always positive; (b) can be pos/neg/0; (c) always negative; (d) can be pos/neg/0; (e) always negative; (f) can be pos/neg/0', true],
                    ['(a) always positive; (b) always positive; (c) always negative; (d) always negative; (e) always negative; (f) always positive', false],
                    ['All six can be positive or negative', false],
                    ['(a) always negative; (c) always positive; (e) always positive', false],
                ],
                'solution' => "Step 1: (a) pos–neg = pos+pos > 0; (c) neg+neg < 0; (e) neg–pos = neg+neg < 0; (b, d, f) depend on magnitudes.\nAnswer: (a) always positive; (b) can be pos/neg/0; (c) always negative; (d) can be pos/neg/0; (e) always negative; (f) can be pos/neg/0",
            ],
            [
                'name' => '[Board S2] Q35. Complete Grid 1 (border sum +4: top-left –10, bottom-left 9, right-mid –5) and Grid 3 (border sum –4: top-left 7, right-mid –5) from page 264 (Solutions page 11), and explain why Grid 3 has more than one valid solution.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Grid 1: top row (–10, 10, 4), bottom row (9, –10, 5), left-mid 5; Grid 3: e.g. top row (7, –2, –9), bottom row (–8, –6, 10), left-mid –3; multiple solutions exist because empty corner/edge cells can trade off values', true],
                    ['Grid 1 and Grid 3 each have only one unique solution', false],
                    ['Grid 1 border sum is –4 and Grid 3 is +4', false],
                    ['No integer values can satisfy Grid 3', false],
                ],
                'solution' => "Step 1: Solutions page 11 gives Grid 1: (–10,10,4; 5,_,–5; 9,–10,5) and Grid 3: (7,–2,–9; –3,_,–5; –8,–6,10).\nStep 2: Changing one corner by +k and adjusting adjacent mid-cells by –k preserves all 4 border sums.\nAnswer: Grid 1: top row (–10, 10, 4), bottom row (9, –10, 5), left-mid 5; Grid 3: e.g. top row (7, –2, –9), bottom row (–8, –6, 10), left-mid –3; multiple solutions exist because empty corner/edge cells can trade off values",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S2] Q36. Case Study 1 — Token String Pattern (Page 266, Q9):\nA string of 100 tokens repeats the pattern (+, +, +, –, –) from left to right.\n(i) How many tokens are in one repeating block, and what is the net value of one block?\n(ii) How many complete blocks are in 100 tokens, and what is the total value of the string?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 5 tokens per block, net value = +1; (ii) 20 blocks, total value = +20', true],
                    ['(i) 5 tokens per block, net value = +5; (ii) 20 blocks, total = +100', false],
                    ['(i) 4 tokens per block, net value = +2; (ii) 25 blocks, total = +50', false],
                    ['(i) 5 tokens per block, net value = –1; (ii) 20 blocks, total = –20', false],
                ],
                'solution' => "Step 1: (+ + + – –) has 5 tokens with value 3 − 2 = +1.\nStep 2: 100 ÷ 5 = 20 blocks ⇒ 20 × 1 = +20.\nAnswer: (i) 5 tokens per block, net value = +1; (ii) 20 blocks, total value = +20",
            ],
            [
                'name' => "[Board S2] Q37. Case Study 2 — Mineshaft Lift (Page 250):\nA mineshaft lift moves above ground (+) and below ground (–), with ground level at 0 m.\n(i) Starting at +40 m, the lift moves +60 m. What level does it reach?\n(ii) To go from –50 m to +40 m, what movement must be made?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) +100 m; (ii) +90 m ((+40) – (–50) = +90)', true],
                    ['(i) +20 m; (ii) –10 m', false],
                    ['(i) +100 m; (ii) –90 m', false],
                    ['(i) –100 m; (ii) +10 m', false],
                ],
                'solution' => "Step 1: (+40) + (+60) = +100 m.\nStep 2: Target – Start = (+40) – (–50) = +90 m.\nAnswer: (i) +100 m; (ii) +90 m ((+40) – (–50) = +90)",
            ],
            [
                'name' => "[Board S2] Q38. Case Study 3 — Year Timeline Without Year 0 (Page 265–266, Q5):\nOn the historical calendar timeline, there is NO year 0 between 1 BCE and 1 CE.\n(i) If the present year is 2026 CE, which year was it 150 years ago?\n(ii) Which year was it 2,200 years ago from 2026 CE (remembering there was no year 0)?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 1876 CE; (ii) 175 BCE (2200 – 2026 = 174, plus 1 since no year 0)', true],
                    ['(i) 1876 CE; (ii) 174 BCE', false],
                    ['(i) 2176 CE; (ii) 175 CE', false],
                    ['(i) 1876 BCE; (ii) 200 BCE', false],
                ],
                'solution' => "Step 1: 2026 − 150 = 1876 CE.\nStep 2: Going back 2,025 years from 2026 CE reaches 1 CE; 1 more year back reaches 1 BCE, so 2200 − 2026 + 1 = 175 BCE.\nAnswer: (i) 1876 CE; (ii) 175 BCE (2200 – 2026 = 174, plus 1 since no year 0)",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'The Other Side of Zero, Board Set-2',
            $questionsData
        );
    }

    private function seedExam(
        Syllabus $syllabus,
        Standard $standard,
        Subject $subject,
        Chapter $chapter,
        User $admin,
        string $examName,
        array $questionsData
    ): void {
        DB::transaction(function () use ($syllabus, $standard, $subject, $chapter, $admin, $examName, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => $examName,
                    'subject_id' => $subject->id,
                    'chapter_id' => $chapter->id,
                ],
                [
                    'syllabus_id' => $syllabus->id,
                    'standard_id' => $standard->id,
                    'type' => 1,
                    'duration' => 180,
                    'status' => 1,
                    'created_by' => $admin->id,
                    'total_mark' => 80,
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
                        'marks' => $qData['marks'],
                        'status' => 1,
                        'created_by' => $admin->id,
                        'solution' => $qData['solution'],
                    ]
                );

                $options = $qData['options'];
                if (empty($qData['preserve_order'])) {
                    shuffle($options);
                }

                $question->answers()->delete();
                foreach ($options as [$optText, $isCorrect]) {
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
