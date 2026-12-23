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

class Class6MathsChapter10TheOtherSideOfZeroBoardSet4Seeder extends Seeder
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
                'name' => '[Board S4] Q1. A number line completed on both sides of 0 has negative numbers to the:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Left of 0', true],
                    ['Right of 0', false],
                    ['Same position as +1', false],
                    ['Between 0 and 1 only', false],
                ],
                'solution' => "Step 1: Negative numbers –1, –2, –3, ... lie to the left of 0.\nAnswer: Left of 0",
            ],
            [
                'name' => '[Board S4] Q2. In Bela’s Building of Fun (page 244), what is the ground floor (Welcome Hall) numbered as?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0 (without any + or – sign)', true],
                    ['+1', false],
                    ['–1', false],
                    ['+0', false],
                ],
                'solution' => "Step 1: The Welcome Hall is Floor 0 (neither positive nor negative).\nAnswer: 0 (without any + or – sign)",
            ],
            [
                'name' => '[Board S4] Q3. Evaluate: (+4) + (–3) + (–2) (page 246).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–1', true],
                    ['+1', false],
                    ['–5', false],
                    ['+9', false],
                ],
                'solution' => "Step 1: 4 − 3 − 2 = –1.\nAnswer: –1",
            ],
            [
                'name' => '[Board S4] Q4. Which symbol correctly fills the box: –25 [ ] –7?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['<', true],
                    ['>', false],
                    ['=', false],
                    ['≥', false],
                ],
                'solution' => "Step 1: –25 is further left than –7, so –25 < –7.\nAnswer: <",
            ],
            [
                'name' => '[Board S4] Q5. Evaluate: (–4) – (–3) (page 249, f).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–1', true],
                    ['–7', false],
                    ['+1', false],
                    ['+7', false],
                ],
                'solution' => "Step 1: (–4) + (+3) = –1.\nAnswer: –1",
            ],
            [
                'name' => '[Board S4] Q6. Evaluate: (+40) – (–50) (page 250).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['+90', true],
                    ['–10', false],
                    ['+10', false],
                    ['–90', false],
                ],
                'solution' => "Step 1: 40 + 50 = +90.\nAnswer: +90",
            ],
            [
                'name' => '[Board S4] Q7. In the mineshaft (page 251), what is (+200) – (+40)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['+160', true],
                    ['+240', false],
                    ['–160', false],
                    ['–240', false],
                ],
                'solution' => "Step 1: 200 − 40 = +160.\nAnswer: +160",
            ],
            [
                'name' => '[Board S4] Q8. Evaluate: 7 – (–7) (page 254, Q4e).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['+14', true],
                    ['0', false],
                    ['–14', false],
                    ['+7', false],
                ],
                'solution' => "Step 1: 7 + 7 = +14.\nAnswer: +14",
            ],
            [
                'name' => '[Board S4] Q9. Using tokens (page 257): (+5) – (+6) = ?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–1', true],
                    ['+1', false],
                    ['–11', false],
                    ['+11', false],
                ],
                'solution' => "Step 1: Add 1 zero pair to 5 positives and remove 6 positives, leaving –1.\nAnswer: –1",
            ],
            [
                'name' => '[Board S4] Q10. Evaluate: (–5) – (–7) (page 258, Q2a).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['+2', true],
                    ['–2', false],
                    ['–12', false],
                    ['+12', false],
                ],
                'solution' => "Step 1: –5 + 7 = +2.\nAnswer: +2",
            ],
            [
                'name' => '[Board S4] Q11. Evaluate: (+3) – (+15) (page 258, Q2f).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–12', true],
                    ['+12', false],
                    ['+18', false],
                    ['–18', false],
                ],
                'solution' => "Step 1: 3 − 15 = –12.\nAnswer: –12",
            ],
            [
                'name' => '[Board S4] Q12. In a bank passbook, a deposit is recorded as a _____ (positive) and a withdrawal/bill payment is recorded as a _____ (negative).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Credit; Debit', true],
                    ['Debit; Credit', false],
                    ['Loss; Gain', false],
                    ['Zero; Inverse', false],
                ],
                'solution' => "Step 1: Credits are positive numbers (+), debits are negative numbers (–).\nAnswer: Credit; Debit",
            ],
            [
                'name' => '[Board S4] Q13. In the geographical cross section (page 261), what are the heights of D and G?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['D = –1200 m, G = +100 m', true],
                    ['D = +1200 m, G = –100 m', false],
                    ['D = –500 m, G = +300 m', false],
                    ['D = –1500 m, G = +500 m', false],
                ],
                'solution' => "Step 1: Solutions page 10 gives D = –1200 m and G = +100 m.\nAnswer: D = –1200 m, G = +100 m",
            ],
            [
                'name' => '[Board S4] Q14. On a thermometer in Leh (Ladakh, page 262), which temperature would occur at 02:00 a.m. (coldest time)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–4°C', true],
                    ['14°C', false],
                    ['8°C', false],
                    ['–2°C', false],
                ],
                'solution' => "Step 1: –4°C < –2°C < 8°C < 14°C, so –4°C is the coldest (02:00 a.m.).\nAnswer: –4°C",
            ],
            [
                'name' => '[Board S4] Q15. Evaluate: (–8) – (–13) (page 265, Q4).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['+5', true],
                    ['–21', false],
                    ['–5', false],
                    ['+21', false],
                ],
                'solution' => "Step 1: –8 + 13 = +5.\nAnswer: +5",
            ],
            [
                'name' => '[Board S4] Q16. Which of the following sums CANNOT be obtained when rolling two dice with faces –1, 2, –3, 4, –5, 6 (page 265, Q3)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0', true],
                    ['+1', false],
                    ['–2', false],
                    ['+8', false],
                ],
                'solution' => "Step 1: Impossible sums are –9, –7, –5, 0, 2, 7, 9, 11 (because negative faces are all odd and positive faces are all even, so no pair sums to 0).\nAnswer: 0",
            ],
            [
                'name' => '[Board S4] Q17. In the Bakshali manuscript (c. 300 CE), how was a negative number written?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Using a special symbol placed after the number', true],
                    ['Using a red minus sign before the number', false],
                    ['Using brackets around the number', false],
                    ['By writing zero twice', false],
                ],
                'solution' => "Step 1: Page 267 notes the Bakshali manuscript placed a special symbol after the number.\nAnswer: Using a special symbol placed after the number",
            ],
            [
                'name' => '[Board S4] Q18. What is ALWAYS the sign of (negative integer) + (positive integer) (page 266, Q8f)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Can be positive, negative, or zero', true],
                    ['Always positive', false],
                    ['Always negative', false],
                    ['Always zero', false],
                ],
                'solution' => "Step 1: e.g. –5 + 3 = –2 (negative), –3 + 5 = +2 (positive), –3 + 3 = 0.\nAnswer: Can be positive, negative, or zero",
            ],
            [
                'name' => "[Board S4] Q19. Assertion (A): All negative integers are less than 0, and all positive integers are greater than 0.\nReason (R): In the Building of Fun, negative floors are below Floor 0 and positive floors are above Floor 0.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Negative floors are below 0 (< 0) and positive floors are above 0 (> 0).\nAnswer: Both A and R are true, and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S4] Q20. Assertion (A): In the 100-token string (+ + + – – ...), the total value is +40.\nReason (R): Every 5 tokens (+ + + – –) have a net value of +1, and 100 tokens contain 20 such groups.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'solution' => "Step 1: 20 groups × (+1) = +20 (not +40), so A is false and R is true.\nAnswer: A is false, but R is true",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S4] Q21. Write the expression for: (a) Starting at Floor +2 and pressing –3; (b) Combining +4, –3, and –2.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) (+2) + (–3) = –1 (Toy Store); (b) (+4) + (–3) + (–2) = –1', true],
                    ['(a) (+2) + (–3) = +1; (b) (+4) + (–3) + (–2) = +1', false],
                    ['(a) (+2) – (–3) = +5; (b) –1', false],
                    ['(a) –1; (b) +3', false],
                ],
                'solution' => "Step 1: (+2)+(–3)=–1; (+4)+(–3)+(–2)=–1.\nAnswer: (a) (+2) + (–3) = –1 (Toy Store); (b) (+4) + (–3) + (–2) = –1",
            ],
            [
                'name' => '[Board S4] Q22. Evaluate: (a) (–1) – (+2) and (b) (+3) – (–3) (page 249).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) –3; (b) +6', true],
                    ['(a) +1; (b) 0', false],
                    ['(a) –3; (b) 0', false],
                    ['(a) +3; (b) +6', false],
                ],
                'solution' => "Step 1: –1–2 = –3; 3+3 = +6.\nAnswer: (a) –3; (b) +6",
            ],
            [
                'name' => '[Board S4] Q23. Write all integers between 0 and –7 in increasing order.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['–6, –5, –4, –3, –2, –1', true],
                    ['–1, –2, –3, –4, –5, –6', false],
                    ['–7, –6, –5, –4, –3, –2, –1, 0', false],
                    ['–6, –5, –4, –3, –2', false],
                ],
                'solution' => "Step 1: Increasing order from left to right: –6, –5, –4, –3, –2, –1.\nAnswer: –6, –5, –4, –3, –2, –1",
            ],
            [
                'name' => '[Board S4] Q24. Convert addition to subtraction and subtraction to addition (page 255): (a) (+8) – (–2) and (b) (+7) + (–5).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) (+8) + (+2) = +10; (b) (+7) – (+5) = +2', true],
                    ['(a) (+8) + (–2) = +6; (b) (+7) – (–5) = +12', false],
                    ['(a) (–8) + (+2) = –6; (b) (+7) – (+5) = +2', false],
                    ['(a) +6; (b) +12', false],
                ],
                'solution' => "Step 1: (+8)–(–2) = (+8)+(+2) = 10; (+7)+(–5) = (+7)–(+5) = 2.\nAnswer: (a) (+8) + (+2) = +10; (b) (+7) – (+5) = +2",
            ],
            [
                'name' => '[Board S4] Q25. In the second hollow integer grid on page 263 (top row: 5, –3, –5; left col: 5, 0, –8; bottom row: –8, –2, 7; right col: –5, –5, 7), calculate all four border sums.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['All four borders sum to –3', true],
                    ['All four borders sum to 0', false],
                    ['Top row is –3, bottom row is +3', false],
                    ['All four borders sum to +3', false],
                ],
                'solution' => "Step 1: 5–3–5=–3; –8–2+7=–3; 5+0–8=–3; –5–5+7=–3.\nAnswer: All four borders sum to –3",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S4] Q26. Evaluate using the Building of Fun (page 245, Q2): (a) (+1)+(+4), (b) (+4)+(–3), (c) (–1)+(+2), (d) (–1)+(+1), (e) 0+(–2).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) +5, (b) +1, (c) +1, (d) 0, (e) –2', true],
                    ['(a) +5, (b) +7, (c) –3, (d) 0, (e) +2', false],
                    ['(a) +5, (b) +1, (c) –1, (d) +2, (e) –2', false],
                    ['(a) +4, (b) +1, (c) +1, (d) 0, (e) –2', false],
                ],
                'solution' => "Step 1: 1+4=5; 4–3=1; –1+2=1; –1+1=0; 0–2=–2.\nAnswer: (a) +5, (b) +1, (c) +1, (d) 0, (e) –2",
            ],
            [
                'name' => '[Board S4] Q27. Evaluate: (a) (+105) – (–55), (b) (+80) + (+150), and (c) (+1500) – (–1500) (page 251).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) +160, (b) +230, (c) +3000', true],
                    ['(a) +50, (b) +230, (c) 0', false],
                    ['(a) +160, (b) +70, (c) +3000', false],
                    ['(a) –160, (b) +230, (c) –3000', false],
                ],
                'solution' => "Step 1: 105+55=160; 80+150=230; 1500+1500=3000.\nAnswer: (a) +160, (b) +230, (c) +3000",
            ],
            [
                'name' => '[Board S4] Q28. Using the Token Model (page 259, Q1–2), evaluate: (a) –3 – (+5), (b) (+6) – (–4), and (c) (–2) – (+7). State how many zero pairs are needed for (a).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) –8 (5 zero pairs needed); (b) +10; (c) –9', true],
                    ['(a) +2 (3 zero pairs); (b) +2; (c) +5', false],
                    ['(a) –8 (3 zero pairs); (b) +10; (c) –9', false],
                    ['(a) –8 (5 zero pairs); (b) –10; (c) –5', false],
                ],
                'solution' => "Step 1: –3–(+5)=–8 (add 5 zero pairs to remove +5). 6+4=+10; –2–7=–9.\nAnswer: (a) –8 (5 zero pairs needed); (b) +10; (c) –9",
            ],
            [
                'name' => '[Board S4] Q29. Complete the sequences (page 266, Q6a & b): (a) (–40), (–34), (–28), (–22), ___, ___, ___; (b) 3, 4, 2, 5, 1, 6, 0, 7, ___, ___, ___.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) –16, –10, –4; (b) –1, 8, –2', true],
                    ['(a) –16, –12, –8; (b) –1, 8, –2', false],
                    ['(a) –16, –10, –4; (b) 1, 8, 2', false],
                    ['(a) –28, –34, –40; (b) –1, 7, –2', false],
                ],
                'solution' => "Step 1: (a) +6 each step: –16, –10, –4.\nStep 2: (b) interleaved (3,2,1,0,–1,–2) and (4,5,6,7,8).\nAnswer: (a) –16, –10, –4; (b) –1, 8, –2",
            ],
            [
                'name' => '[Board S4] Q30. In the geographical cross section (page 261), write the 7 points A (+1500), B (–500), C (+300), D (–1200), E (+1200), F (–200), G (+100) in: (i) decreasing order and (ii) increasing order.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) A, E, C, G, F, B, D; (ii) D, B, F, G, C, E, A', true],
                    ['(i) A, E, G, C, F, B, D; (ii) D, B, F, C, G, E, A', false],
                    ['(i) D, B, F, G, C, E, A; (ii) A, E, C, G, F, B, D', false],
                    ['(i) A, C, E, G, B, F, D; (ii) D, F, B, G, E, C, A', false],
                ],
                'solution' => "Step 1: +1500 > +1200 > +300 > +100 > –200 > –500 > –1200.\nAnswer: (i) A, E, C, G, F, B, D; (ii) D, B, F, G, C, E, A",
            ],
            [
                'name' => '[Board S4] Q31. Explain why there are 8 unreachable sums (–9, –7, –5, 0, 2, 7, 9, 11) between –10 and +12 when adding two dice with faces –1, 2, –3, 4, –5, 6 (page 265, Q3). Give the reason for 0 and 11.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['All negative faces (–1,–3,–5) are odd and all positive faces (2,4,6) are even: odd+even is always odd (never 0), and max odd+even sum is 6+(–1) or wait: 11 needs 5+6 or 6+5, but 5 is –5 (not +5)', true],
                    ['Because 0 and 11 are not integers', false],
                    ['Because 6 + 6 = 11', false],
                    ['Because –1 + 1 = 0 is on the dice', false],
                ],
                'solution' => "Step 1: Negatives are odd (–1,–3,–5) and positives are even (2,4,6).\nStep 2: 0 needs opposite equal numbers (impossible since odd ≠ even); 11 needs 5+6 (impossible since +5 is not on the dice).\nAnswer: All negative faces (–1,–3,–5) are odd and all positive faces (2,4,6) are even: odd+even is always odd (never 0), and max odd+even sum is 6+(–1) or wait: 11 needs 5+6 or 6+5, but 5 is –5 (not +5)",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S4] Q32. Solve all eight expressions in Q4 on page 265 and group them by their values: 8–13, (–8)–(13), (–13)–(–8), (–13)+(–8), 8+(–13), (–8)–(–13), (13)–8, 13–(–8).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Value –5: 8–13, (–13)–(–8), 8+(–13); Value –21: (–8)–13, (–13)+(–8); Value +5: (–8)–(–13), 13–8; Value +21: 13–(–8)', true],
                    ['All eight equal –5 or +5', false],
                    ['Value –21: 8–13; Value +21: (–8)–(–13)', false],
                    ['Value –5: (–8)–(–13); Value +5: 8+(–13)', false],
                ],
                'solution' => "Step 1: 8–13 = (–13)–(–8) = 8+(–13) = –5; (–8)–13 = (–13)+(–8) = –21; (–8)–(–13) = 13–8 = +5; 13–(–8) = +21.\nAnswer: Value –5: 8–13, (–13)–(–8), 8+(–13); Value –21: (–8)–13, (–13)+(–8); Value +5: (–8)–(–13), 13–8; Value +21: 13–(–8)",
            ],
            [
                'name' => '[Board S4] Q33. Using the unmarked number line (page 254–255), explain how to solve: (a) 85 + (–60), (b) (–100) – (+250), (c) –125 + (–30), and (d) +80 – (–150).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) Start +85, move 60 left → +25; (b) Missing addend 250 + ? = –100 → –350; (c) Start –125, move 30 left → –155; (d) Start +80, add +150 right → +230', true],
                    ['(a) +145; (b) +150; (c) –95; (d) –70', false],
                    ['(a) +25; (b) –150; (c) –155; (d) +70', false],
                    ['(a) –25; (b) –350; (c) +155; (d) +230', false],
                ],
                'solution' => "Step 1: (a) 85–60=25; (b) –100–250=–350; (c) –125–30=–155; (d) 80+150=230.\nAnswer: (a) Start +85, move 60 left → +25; (b) Missing addend 250 + ? = –100 → –350; (c) Start –125, move 30 left → –155; (d) Start +80, add +150 right → +230",
            ],
            [
                'name' => '[Board S4] Q34. Explain Brahmagupta’s Rules for Addition (18.30) and Subtraction (18.31–18.32) in terms of Bela’s Building of Fun (page 268, Q1). Give examples for negative + negative, positive + negative, and subtracting a negative.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['neg+neg = going down twice ((–2)+(–3)=–5); pos+neg = going up then down (–5+3=–2); subtracting a negative = finding upward movement from a lower floor (2–(–3)=2+3=+5)', true],
                    ['neg+neg = going up; subtracting a negative = going down', false],
                    ['Building of Fun cannot model subtraction', false],
                    ['All movements start at Floor +10', false],
                ],
                'solution' => "Step 1: Floors represent integers and button presses represent movements, directly illustrating all of Brahmagupta's rules.\nAnswer: neg+neg = going down twice ((–2)+(–3)=–5); pos+neg = going up then down (–5+3=–2); subtracting a negative = finding upward movement from a lower floor (2–(–3)=2+3=+5)",
            ],
            [
                'name' => '[Board S4] Q35. Compare the three hollow integer grids on page 264 (Solutions page 11): Grid 1 (border sum +4), Grid 2 (border sum –2), and Grid 3 (border sum –4). Verify all four border sums for Grid 1: top (–10, 10, 4), mid (5, _, –5), bottom (9, –10, 5).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Top: –10+10+4=+4; Bottom: 9+(–10)+5=+4; Left: –10+5+9=+4; Right: 4+(–5)+5=+4 (all equal +4)', true],
                    ['Top is +4, Bottom is –4', false],
                    ['Left is +4, Right is 0', false],
                    ['All four borders sum to –4', false],
                ],
                'solution' => "Step 1: Top: –10+10+4=4; Bottom: 9–10+5=4; Left: –10+5+9=4; Right: 4–5+5=4.\nAnswer: Top: –10+10+4=+4; Bottom: 9+(–10)+5=+4; Left: –10+5+9=+4; Right: 4+(–5)+5=+4 (all equal +4)",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S4] Q36. Case Study 1 — Bank Account Ledger (Page 259–260):\nYou start with ₹100, deposit ₹60 (credit), pay a ₹30 electric bill (debit), make a ₹150 business purchase (debit), and then earn ₹200 (credit).\n(i) What is your balance right after the ₹150 purchase?\n(ii) What is your final balance after earning ₹200?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) –₹20; (ii) +₹180', true],
                    ['(i) +₹20; (ii) +₹220', false],
                    ['(i) –₹50; (ii) +₹150', false],
                    ['(i) ₹0; (ii) +₹200', false],
                ],
                'solution' => "Step 1: 100 + 60 − 30 − 150 = –₹20.\nStep 2: –20 + 200 = +₹180.\nAnswer: (i) –₹20; (ii) +₹180",
            ],
            [
                'name' => "[Board S4] Q37. Case Study 2 — Leh Winter Temperatures (Page 262):\nIn Leh (Ladakh), temperatures recorded on a November day are 14°C, 8°C, –2°C, and –4°C.\n(i) What is the difference between the highest temperature (14°C) and the lowest temperature (–4°C)?\n(ii) Which temperature is colder: –2°C or –4°C?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 18°C (14 – (–4) = 18); (ii) –4°C is colder', true],
                    ['(i) 10°C; (ii) –2°C is colder', false],
                    ['(i) 18°C; (ii) –2°C is colder', false],
                    ['(i) 12°C; (ii) –4°C is colder', false],
                ],
                'solution' => "Step 1: 14 – (–4) = 14 + 4 = 18°C.\nStep 2: –4 < –2, so –4°C is colder.\nAnswer: (i) 18°C (14 – (–4) = 18); (ii) –4°C is colder",
            ],
            [
                'name' => "[Board S4] Q38. Case Study 3 — Amazing 4×4 Grid (Page 264):\nA student plays the circle-and-strikeout game on the 4×4 grid on page 264 (rows: [3,4,0,9], [–2,–1,–5,4], [1,2,–2,7], [–7,–6,–10,–1]).\n(i) If the student picks –1, 9, –7, and –2 (one per row and column), what is their sum?\n(ii) If the student picks 3, –1, –2, and –1 instead? Wait—check 3 (R1C1), –5 (R2C3), 2 (R3C2), –1 (R4C4): what is their sum?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) –1; (ii) –1 (every valid selection gives the exact same sum –1)', true],
                    ['(i) –1; (ii) +1', false],
                    ['(i) 0; (ii) –1', false],
                    ['(i) –8; (ii) –14', false],
                ],
                'solution' => "Step 1: –1 + 9 + (–7) + (–2) = –1.\nStep 2: 3 + (–5) + 2 + (–1) = –1.\nAnswer: (i) –1; (ii) –1 (every valid selection gives the exact same sum –1)",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'The Other Side of Zero, Board Set-4',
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
