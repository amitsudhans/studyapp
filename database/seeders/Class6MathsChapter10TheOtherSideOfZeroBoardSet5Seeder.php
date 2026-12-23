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

class Class6MathsChapter10TheOtherSideOfZeroBoardSet5Seeder extends Seeder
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
                'name' => '[Board S5] Q1. Before negative numbers were introduced, 0, 1, 2, 3, ... on a line starting at 0 formed a:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Number ray (going only to the right of 0)', true],
                    ['Full number line extending both ways', false],
                    ['Closed circle', false],
                    ['Hollow grid', false],
                ],
                'solution' => "Step 1: Page 242 explains that starting at 0 and going forever right is only a number ray; negative numbers complete it into a number line.\nAnswer: Number ray (going only to the right of 0)",
            ],
            [
                'name' => '[Board S5] Q2. In Bela’s Building of Fun (page 244), how many floors are numbered from –5 to +6 (including Floor 0)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12 floors', true],
                    ['11 floors', false],
                    ['10 floors', false],
                    ['13 floors', false],
                ],
                'solution' => "Step 1: 6 positive floors + Floor 0 + 5 negative floors = 12 floors.\nAnswer: 12 floors",
            ],
            [
                'name' => '[Board S5] Q3. What is the additive inverse of +7?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–7', true],
                    ['+7', false],
                    ['0', false],
                    ['1/7', false],
                ],
                'solution' => "Step 1: (+7) + (–7) = 0, so the additive inverse of +7 is –7.\nAnswer: –7",
            ],
            [
                'name' => '[Board S5] Q4. Evaluate: (+1) + (+4) and (+4) + (–3).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['+5 and +1', true],
                    ['+5 and +7', false],
                    ['+3 and +1', false],
                    ['–5 and –1', false],
                ],
                'solution' => "Step 1: 1+4 = +5; 4+(–3) = +1.\nAnswer: +5 and +1",
            ],
            [
                'name' => '[Board S5] Q5. Evaluate: (0) – (+2) and (0) – (–2) (page 249).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–2 and +2', true],
                    ['+2 and –2', false],
                    ['0 and 0', false],
                    ['–2 and –2', false],
                ],
                'solution' => "Step 1: 0–(+2) = –2; 0–(–2) = +2.\nAnswer: –2 and +2",
            ],
            [
                'name' => '[Board S5] Q6. In the mineshaft (page 251), complete: (+40) + ___ = +200.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['+160', true],
                    ['+240', false],
                    ['–160', false],
                    ['–240', false],
                ],
                'solution' => "Step 1: (+200) – (+40) = +160.\nAnswer: +160",
            ],
            [
                'name' => '[Board S5] Q7. On a number line, if you move 4 steps forward from 5 (page 252–253), where do you land?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9', true],
                    ['1', false],
                    ['–9', false],
                    ['–1', false],
                ],
                'solution' => "Step 1: 5 + 4 = 9.\nAnswer: 9",
            ],
            [
                'name' => '[Board S5] Q8. Evaluate: –10 + 20 and 10 – 20 (page 254, Q4).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['+10 and –10', true],
                    ['–30 and +30', false],
                    ['–10 and +10', false],
                    ['+10 and +10', false],
                ],
                'solution' => "Step 1: –10+20 = +10; 10–20 = –10.\nAnswer: +10 and –10",
            ],
            [
                'name' => '[Board S5] Q9. Using tokens (page 257), evaluate: (–7) – (–5).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–2', true],
                    ['–12', false],
                    ['+2', false],
                    ['+12', false],
                ],
                'solution' => "Step 1: Taking 5 negative tokens away from 7 negative tokens leaves 2 negative tokens (–2).\nAnswer: –2",
            ],
            [
                'name' => '[Board S5] Q10. Evaluate: (–9) – (–4) (page 258, Q1c).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–5', true],
                    ['–13', false],
                    ['+5', false],
                    ['+13', false],
                ],
                'solution' => "Step 1: –9 + 4 = –5.\nAnswer: –5",
            ],
            [
                'name' => '[Board S5] Q11. Evaluate: (+6) – (–4) (page 259, Q2e).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['+10', true],
                    ['+2', false],
                    ['–2', false],
                    ['–10', false],
                ],
                'solution' => "Step 1: 6 + 4 = +10.\nAnswer: +10",
            ],
            [
                'name' => '[Board S5] Q12. When measuring heights of mountains and ocean depths from "sea level", what integer represents sea level itself?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0 m', true],
                    ['+1 m', false],
                    ['–1 m', false],
                    ['+100 m', false],
                ],
                'solution' => "Step 1: Page 260 states the height at sea level is 0 m.\nAnswer: 0 m",
            ],
            [
                'name' => '[Board S5] Q13. In the geographical cross section (page 261), what are the heights of A, C, and F?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A = +1500 m, C = +300 m, F = –200 m', true],
                    ['A = +1200 m, C = +500 m, F = –500 m', false],
                    ['A = –1500 m, C = –300 m, F = +200 m', false],
                    ['A = +1500 m, C = +100 m, F = –1200 m', false],
                ],
                'solution' => "Step 1: Solutions page 10 gives A = +1500 m, C = +300 m, F = –200 m.\nAnswer: A = +1500 m, C = +300 m, F = –200 m",
            ],
            [
                'name' => '[Board S5] Q14. Evaluate: (–13) – (–8) and (–13) + (–8) (page 265, Q4).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–5 and –21', true],
                    ['–21 and –5', false],
                    ['+5 and –21', false],
                    ['–5 and +21', false],
                ],
                'solution' => "Step 1: –13+8 = –5; –13–8 = –21.\nAnswer: –5 and –21",
            ],
            [
                'name' => '[Board S5] Q15. Which of the following sums CANNOT be obtained when rolling two dice with faces –1, 2, –3, 4, –5, 6 (page 265, Q3)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['+11', true],
                    ['+12', false],
                    ['–10', false],
                    ['+1', false],
                ],
                'solution' => "Step 1: Unreachable sums are –9, –7, –5, 0, 2, 7, 9, 11 (since +5 is not on the dice, 6+5=11 is impossible).\nAnswer: +11",
            ],
            [
                'name' => '[Board S5] Q16. What is ALWAYS the sign of (positive integer) + (negative integer) (page 266, Q8b)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Can be positive, negative, or zero', true],
                    ['Always positive', false],
                    ['Always negative', false],
                    ['Always zero', false],
                ],
                'solution' => "Step 1: e.g. 5+(–3)=+2, 3+(–5)=–2, 3+(–3)=0.\nAnswer: Can be positive, negative, or zero",
            ],
            [
                'name' => '[Board S5] Q17. Evaluate: –2 – (–2) using Brahmagupta’s Rule 4 for subtraction (page 268).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0', true],
                    ['–4', false],
                    ['+4', false],
                    ['–2', false],
                ],
                'solution' => "Step 1: Subtracting any number from itself gives 0.\nAnswer: 0",
            ],
            [
                'name' => '[Board S5] Q18. By which century did zero and negative numbers reach Europe after spreading through the Arab world (page 268)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['13th century', true],
                    ['1st century BCE', false],
                    ['6th century CE', false],
                    ['20th century', false],
                ],
                'solution' => "Step 1: Page 268 states they reached the Arab world by the 9th century and Europe by the 13th century.\nAnswer: 13th century",
            ],
            [
                'name' => "[Board S5] Q19. Assertion (A): Subtracting an integer is the same as adding its additive inverse.\nReason (R): For any integers a and b, a – b = a + (–b), for example (+8) – (–2) = (+8) + (+2) = +10.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Both statements are true and R accurately illustrates A.\nAnswer: Both A and R are true, and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S5] Q20. Assertion (A): Zero is a positive integer because it has no minus sign.\nReason (R): Positive integers are 1, 2, 3, ... and negative integers are ..., –3, –2, –1, while 0 is neither positive nor negative.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'solution' => "Step 1: Zero is neither positive nor negative (A is false, R is true).\nAnswer: A is false, but R is true",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S5] Q21. In Bela’s Building of Fun, list the floor numbers of: Art Centre, Sports Centre, Cinema Centre, and Toy Store.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Art Centre: +2, Sports Centre: +5, Cinema Centre: –3, Toy Store: –1', true],
                    ['Art Centre: +1, Sports Centre: +3, Cinema Centre: –2, Toy Store: –1', false],
                    ['Art Centre: +2, Sports Centre: +4, Cinema Centre: –3, Toy Store: –2', false],
                    ['Art Centre: +3, Sports Centre: +5, Cinema Centre: –1, Toy Store: –3', false],
                ],
                'solution' => "Step 1: From Solutions page 3: Art Centre = +2, Sports Centre = +5, Cinema = –3, Toy Store = –1.\nAnswer: Art Centre: +2, Sports Centre: +5, Cinema Centre: –3, Toy Store: –1",
            ],
            [
                'name' => '[Board S5] Q22. Evaluate: (a) (+4) – (+1) and (b) (–1) – (+1) (page 249).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) +3; (b) –2', true],
                    ['(a) +5; (b) 0', false],
                    ['(a) –3; (b) +2', false],
                    ['(a) +3; (b) 0', false],
                ],
                'solution' => "Step 1: 4–1 = +3; –1–1 = –2.\nAnswer: (a) +3; (b) –2",
            ],
            [
                'name' => '[Board S5] Q23. Write all integers between –4 and 4 in increasing order.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['–3, –2, –1, 0, 1, 2, 3', true],
                    ['–4, –3, –2, –1, 0, 1, 2, 3, 4', false],
                    ['3, 2, 1, 0, –1, –2, –3', false],
                    ['–3, –2, –1, 1, 2, 3', false],
                ],
                'solution' => "Step 1: Strictly between –4 and 4: –3, –2, –1, 0, 1, 2, 3.\nAnswer: –3, –2, –1, 0, 1, 2, 3",
            ],
            [
                'name' => '[Board S5] Q24. Evaluate: (a) (–5) + (–2) + (–9) and (b) 13 – (–8).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) –16; (b) +21', true],
                    ['(a) –12; (b) +5', false],
                    ['(a) +16; (b) +21', false],
                    ['(a) –16; (b) –5', false],
                ],
                'solution' => "Step 1: –5–2–9 = –16; 13+8 = +21.\nAnswer: (a) –16; (b) +21",
            ],
            [
                'name' => '[Board S5] Q25. Compare using < or >: (a) –10 [ ] –12, (b) +9 [ ] –9, (c) –5 [ ] –3, (d) 0 [ ] +4.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) >, (b) >, (c) <, (d) <', true],
                    ['(a) <, (b) >, (c) <, (d) <', false],
                    ['(a) >, (b) <, (c) >, (d) >', false],
                    ['(a) >, (b) >, (c) >, (d) <', false],
                ],
                'solution' => "Step 1: –10 > –12; +9 > –9; –5 < –3; 0 < +4.\nAnswer: (a) >, (b) >, (c) <, (d) <",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S5] Q26. Evaluate using the Token Model (page 258, Q2): (a) (–5)–(–7), (b) (+10)–(+13), (c) (–2)–(–7), (d) (+3)–(+8).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) +2, (b) –3, (c) +5, (d) –5', true],
                    ['(a) –2, (b) +3, (c) –5, (d) +5', false],
                    ['(a) +2, (b) –3, (c) –9, (d) –5', false],
                    ['(a) –12, (b) –3, (c) +5, (d) +11', false],
                ],
                'solution' => "Step 1: –5+7=+2; 10–13=–3; –2+7=+5; 3–8=–5.\nAnswer: (a) +2, (b) –3, (c) +5, (d) –5",
            ],
            [
                'name' => '[Board S5] Q27. Using the mineshaft (page 251), find the missing movements: (a) (+40)+___=–200, (b) (–50)+___=–200, (c) (–200)–(–40)=___.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) –240, (b) –150, (c) –160', true],
                    ['(a) –160, (b) –250, (c) –240', false],
                    ['(a) +240, (b) +150, (c) +160', false],
                    ['(a) –240, (b) –150, (c) +160', false],
                ],
                'solution' => "Step 1: –200–40=–240; –200–(–50)=–150; –200+40=–160.\nAnswer: (a) –240, (b) –150, (c) –160",
            ],
            [
                'name' => '[Board S5] Q28. Evaluate using unmarked number lines (page 255): (a) –125 + (–30), (b) +105 – (–55), (c) +80 – (–150), (d) –99 – (–200).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) –155, (b) +160, (c) +230, (d) +101', true],
                    ['(a) –95, (b) +50, (c) –70, (d) –299', false],
                    ['(a) –155, (b) +160, (c) +230, (d) –101', false],
                    ['(a) +155, (b) +160, (c) +70, (d) +101', false],
                ],
                'solution' => "Step 1: –125–30=–155; 105+55=160; 80+150=230; –99+200=101.\nAnswer: (a) –155, (b) +160, (c) +230, (d) +101",
            ],
            [
                'name' => '[Board S5] Q29. Explain how the "infinite lift" (page 251–252) becomes the integer number line when rotated by 90°, and how direction relates to < and >.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Rotating the vertical lift 90° places 0 at the centre, positives to the right, and negatives to the left; numbers on the left are smaller (<) and on the right are larger (>)', true],
                    ['Negatives go to the right and positives to the left', false],
                    ['Numbers on the left are always larger than numbers on the right', false],
                    ['Zero is placed at the far left end', false],
                ],
                'solution' => "Step 1: Horizontal orientation puts negatives left of 0 and positives right of 0, preserving order (left < right).\nAnswer: Rotating the vertical lift 90° places 0 at the centre, positives to the right, and negatives to the left; numbers on the left are smaller (<) and on the right are larger (>)",
            ],
            [
                'name' => '[Board S5] Q30. In the bank account problem (page 260, Q1 & Q2): find the final balance for (1) starting ₹0 with credits ₹30, ₹40, ₹50 and debits ₹40, ₹50, ₹60; and (2) starting ₹0 with debits ₹1, 2, 4, 8, 16, 32, 64, 128 and credit ₹256.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(1) –₹30; (2) +₹1', true],
                    ['(1) +₹30; (2) –₹1', false],
                    ['(1) ₹0; (2) ₹0', false],
                    ['(1) –₹30; (2) +₹256', false],
                ],
                'solution' => "Step 1: 120 − 150 = –₹30.\nStep 2: –255 + 256 = +₹1.\nAnswer: (1) –₹30; (2) +₹1",
            ],
            [
                'name' => '[Board S5] Q31. On page 266 (Q9), explain how to find the value of a 100-token string repeating (+, +, +, –, –) without counting all 100 tokens one by one.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Group into 20 repeating blocks of 5 tokens (+ + + – –); each block has value 3 – 2 = +1, so 20 × (+1) = +20', true],
                    ['Count only the + tokens and ignore – tokens', false],
                    ['Each block of 5 has value +5, so 20 × 5 = 100', false],
                    ['Divide 100 by 2 to get 50', false],
                ],
                'solution' => "Step 1: Period = 5 tokens, block sum = +1, number of blocks = 100 ÷ 5 = 20 ⇒ 20 × 1 = +20.\nAnswer: Group into 20 repeating blocks of 5 tokens (+ + + – –); each block has value 3 – 2 = +1, so 20 × (+1) = +20",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S5] Q32. Using the vertical building line on page 247 (Q3 & Q4, where A = –12, D = –1, E = +1), find the floor numbers of B, C, F, G, H, and explain the relative positions of –7, –4, +3, and –10.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['B = –9, C = –6, F = +2, G = +6, H = +11; in increasing order from bottom to top: –10 < –7 < –4 < +3', true],
                    ['B = –10, C = –5, F = +2, G = +5, H = +10; –4 < –7 < –10 < +3', false],
                    ['B = –9, C = –6, F = +3, G = +7, H = +11', false],
                    ['B = –8, C = –4, F = +2, G = +6, H = +11', false],
                ],
                'solution' => "Step 1: Solutions page 4 gives B=–9, C=–6, F=+2, G=+6, H=+11.\nStep 2: Bottom-to-top order: –10 < –7 < –4 < +3.\nAnswer: B = –9, C = –6, F = +2, G = +6, H = +11; in increasing order from bottom to top: –10 < –7 < –4 < +3",
            ],
            [
                'name' => '[Board S5] Q33. Evaluate all six token subtraction problems (page 259, Q2): (a) (–3)–(+10), (b) (+8)–(–7), (c) (–5)–(+9), (d) (–9)–(+10), (e) (+6)–(–4), (f) (–2)–(+7), and verify each by converting subtraction to addition.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) –3+(–10)=–13; (b) 8+7=+15; (c) –5+(–9)=–14; (d) –9+(–10)=–19; (e) 6+4=+10; (f) –2+(–7)=–9', true],
                    ['(a) +7; (b) +1; (c) +4; (d) +1; (e) +2; (f) +5', false],
                    ['(a) –13; (b) –15; (c) –14; (d) –19; (e) –10; (f) –9', false],
                    ['(a) –7; (b) +15; (c) –4; (d) –19; (e) +10; (f) –5', false],
                ],
                'solution' => "Step 1: Replace each subtracted integer with its additive inverse and add.\nAnswer: (a) –3+(–10)=–13; (b) 8+7=+15; (c) –5+(–9)=–14; (d) –9+(–10)=–19; (e) 6+4=+10; (f) –2+(–7)=–9",
            ],
            [
                'name' => '[Board S5] Q34. Explain the "two-part journey" method on page 255 to show why –3 – 2 = –3 + (–2) = –5 when moving from 2 to –3 on the number line, and apply this rule to simplify: (a) (+7)–(+5), (b) (–3)–(+8), (c) (+8)–(–2), (d) (+6)–(–9).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Split 2→–3 at 0: 2→0 is –2 and 0→–3 is –3, total = –3+(–2)=–5; (a) +2, (b) –11, (c) +10, (d) +15', true],
                    ['Split at 1; (a) +12, (b) +5, (c) +6, (d) –3', false],
                    ['(a) –2, (b) +11, (c) –10, (d) –15', false],
                    ['(a) +2, (b) –5, (c) +6, (d) +15', false],
                ],
                'solution' => "Step 1: Movement from 2 to 0 is –2, from 0 to –3 is –3, so total = –3 + (–2) = –5.\nStep 2: (a) 7–5=2; (b) –3–8=–11; (c) 8+2=10; (d) 6+9=15.\nAnswer: Split 2→–3 at 0: 2→0 is –2 and 0→–3 is –3, total = –3+(–2)=–5; (a) +2, (b) –11, (c) +10, (d) +15",
            ],
            [
                'name' => '[Board S5] Q35. Compare the highest and lowest geographical points on Earth (page 261, Q4–5) with the cross section on page 261: state Mount Everest’s height, Challenger Deep’s depth, and find the total vertical distance between them.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Mount Everest: +8,848 m; Challenger Deep: –10,994 m; Total vertical difference = 8,848 – (–10,994) = 19,842 m', true],
                    ['Mount Everest: +8,848 m; Challenger Deep: –10,994 m; Difference = 2,146 m', false],
                    ['Mount Everest: +10,994 m; Challenger Deep: –8,848 m; Difference = 19,842 m', false],
                    ['Mount Everest: +1,500 m; Challenger Deep: –1,200 m; Difference = 2,700 m', false],
                ],
                'solution' => "Step 1: Everest = +8,848 m, Challenger Deep = –10,994 m.\nStep 2: 8,848 – (–10,994) = 8,848 + 10,994 = 19,842 m.\nAnswer: Mount Everest: +8,848 m; Challenger Deep: –10,994 m; Total vertical difference = 8,848 – (–10,994) = 19,842 m",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S5] Q36. Case Study 1 — Amazing Grids (Page 265, Q2):\nTwo 4×4 amazing grids are given: the yellow grid (top row 7, 10, 13, 16) and the blue grid (top row –11, –10, –9, –8).\n(i) What is the constant sum of any 4 circled numbers (one per row and column) in the yellow grid?\n(ii) What is the constant sum in the blue grid?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) –8 in the yellow grid; (ii) –14 in the blue grid', true],
                    ['(i) –14 in the yellow grid; (ii) –8 in the blue grid', false],
                    ['(i) –1 in both grids', false],
                    ['(i) +8 in the yellow grid; (ii) +14 in the blue grid', false],
                ],
                'solution' => "Step 1: Solutions page 12 gives –8 for the yellow grid and –14 for the blue grid.\nAnswer: (i) –8 in the yellow grid; (ii) –14 in the blue grid",
            ],
            [
                'name' => "[Board S5] Q37. Case Study 2 — Integer Dice Game (Page 265, Q3):\nTwo dice have faces –1, 2, –3, 4, –5, 6. A player rolls both dice and adds the two numbers.\n(i) How do you get the smallest possible sum (–10) and the largest possible sum (+12)?\n(ii) Name any three numbers between –10 and +12 that are impossible to get.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) (–5)+(–5) = –10 and (+6)+(+6) = +12; (ii) e.g. –9, 0, and +11 (full list: –9,–7,–5,0,2,7,9,11)', true],
                    ['(i) (–1)+(–1) = –2 and 4+4 = 8; (ii) 1, 3, 5', false],
                    ['(i) (–5)+6 = +1; (ii) 4, 6, 8', false],
                    ['(i) –10 and +12; (ii) –2, 4, 8', false],
                ],
                'solution' => "Step 1: Min = (–5)+(–5)=–10; Max = 6+6=12.\nStep 2: Impossible sums: –9, –7, –5, 0, 2, 7, 9, 11.\nAnswer: (i) (–5)+(–5) = –10 and (+6)+(+6) = +12; (ii) e.g. –9, 0, and +11 (full list: –9,–7,–5,0,2,7,9,11)",
            ],
            [
                'name' => "[Board S5] Q38. Case Study 3 — Brahmagupta’s Rules in Action (Page 267–268):\nBrahmagupta (628 CE) treated positive numbers, negative numbers, and zero on equal footing.\n(i) Using Rule 3 for Addition, compute –5 + 3 and –3 + 5.\n(ii) Using Rule 5 for Subtraction, compute –2 – 0 and 0 – (–2).",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) –5 + 3 = –2 and –3 + 5 = +2; (ii) –2 – 0 = –2 and 0 – (–2) = +2', true],
                    ['(i) –8 and +8; (ii) 0 and –2', false],
                    ['(i) +2 and –2; (ii) –2 and –2', false],
                    ['(i) –2 and +2; (ii) 0 and +2', false],
                ],
                'solution' => "Step 1: –5+3 = –2; –3+5 = +2.\nStep 2: –2–0 = –2; 0–(–2) = +2.\nAnswer: (i) –5 + 3 = –2 and –3 + 5 = +2; (ii) –2 – 0 = –2 and 0 – (–2) = +2",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'The Other Side of Zero, Board Set-5',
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
