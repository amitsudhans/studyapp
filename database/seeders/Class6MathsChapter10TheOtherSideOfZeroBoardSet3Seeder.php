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

class Class6MathsChapter10TheOtherSideOfZeroBoardSet3Seeder extends Seeder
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
                'name' => '[Board S3] Q1. In Bela’s Building of Fun (page 244), which shop is on Floor +3 and which is on Floor –2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['+3: Book Store, –2: Video Games', true],
                    ['+3: Art Centre, –2: Toy Store', false],
                    ['+3: Food Court, –2: Cinema', false],
                    ['+3: Sports, –2: Welcome Hall', false],
                ],
                'solution' => "Step 1: From Solutions page 1: +3 is Book Store and –2 is Video Games.\nAnswer: +3: Book Store, –2: Video Games",
            ],
            [
                'name' => '[Board S3] Q2. What is the collection of numbers …, –4, –3, –2, –1, 0, 1, 2, 3, 4, … called?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Integers', true],
                    ['Counting numbers only', false],
                    ['Fractions', false],
                    ['Unit fractions', false],
                ],
                'solution' => "Step 1: Positive numbers, negative numbers, and zero together form the integers.\nAnswer: Integers",
            ],
            [
                'name' => '[Board S3] Q3. What is the additive inverse of 0?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0', true],
                    ['+1', false],
                    ['–1', false],
                    ['Does not exist', false],
                ],
                'solution' => "Step 1: 0 + 0 = 0, so the additive inverse of 0 is 0.\nAnswer: 0",
            ],
            [
                'name' => '[Board S3] Q4. Evaluate: (–1) + (+1).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0', true],
                    ['+2', false],
                    ['–2', false],
                    ['–1', false],
                ],
                'solution' => "Step 1: A number plus its additive inverse equals 0.\nAnswer: 0",
            ],
            [
                'name' => '[Board S3] Q5. Which expression represents "Target Floor +2 from Starting Floor –2" (page 249)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['(+2) – (–2) = +4', true],
                    ['(–2) – (+2) = –4', false],
                    ['(+2) + (–2) = 0', false],
                    ['(–2) + (–2) = –4', false],
                ],
                'solution' => "Step 1: Target – Starting = (+2) – (–2) = +4.\nAnswer: (+2) – (–2) = +4",
            ],
            [
                'name' => '[Board S3] Q6. Evaluate: (–90) + (–55) (page 250).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–145', true],
                    ['–35', false],
                    ['+145', false],
                    ['+35', false],
                ],
                'solution' => "Step 1: Add magnitudes 90 + 55 = 145 and keep minus sign: –145.\nAnswer: –145",
            ],
            [
                'name' => '[Board S3] Q7. Evaluate: (–90) – (+40) (page 250).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–130', true],
                    ['–50', false],
                    ['+130', false],
                    ['+50', false],
                ],
                'solution' => "Step 1: –90 – 40 = –130.\nAnswer: –130",
            ],
            [
                'name' => '[Board S3] Q8. On a number line, how far must you travel from 9 to reach 3 (page 253)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6 steps backward (–6)', true],
                    ['6 steps forward (+6)', false],
                    ['3 steps backward (–3)', false],
                    ['12 steps forward (+12)', false],
                ],
                'solution' => "Step 1: 3 – 9 = –6 (6 steps backward).\nAnswer: 6 steps backward (–6)",
            ],
            [
                'name' => '[Board S3] Q9. Converting subtraction to addition (page 255): (–3) – (+8) is the same as:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['(–3) + (–8) = –11', true],
                    ['(–3) + (+8) = +5', false],
                    ['(+3) + (–8) = –5', false],
                    ['(+3) + (+8) = +11', false],
                ],
                'solution' => "Step 1: Replace subtracted +8 with its inverse –8 and add: (–3) + (–8) = –11.\nAnswer: (–3) + (–8) = –11",
            ],
            [
                'name' => '[Board S3] Q10. Evaluate using tokens: (+5) + (–8) (page 256–257).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–3', true],
                    ['+3', false],
                    ['–13', false],
                    ['+13', false],
                ],
                'solution' => "Step 1: 5 zero pairs cancel out, leaving 3 negative tokens (–3).\nAnswer: –3",
            ],
            [
                'name' => '[Board S3] Q11. Evaluate: (–2) – (–6) (page 258, Q1f).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['+4', true],
                    ['–8', false],
                    ['–4', false],
                    ['+8', false],
                ],
                'solution' => "Step 1: (–2) + (+6) = +4.\nAnswer: +4",
            ],
            [
                'name' => '[Board S3] Q12. In the bank passbook example (page 259–260), after reaching –₹20, you earn ₹200 at your business the next day. What is your new balance?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['+₹180', true],
                    ['+₹220', false],
                    ['–₹180', false],
                    ['+₹200', false],
                ],
                'solution' => "Step 1: –20 + 200 = +₹180.\nAnswer: +₹180",
            ],
            [
                'name' => '[Board S3] Q13. In the geographical cross section on page 261, what are the heights of B and E?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['B = –500 m, E = +1200 m', true],
                    ['B = +500 m, E = –1200 m', false],
                    ['B = –1200 m, E = +1500 m', false],
                    ['B = –200 m, E = +300 m', false],
                ],
                'solution' => "Step 1: Solutions page 10 gives B = –500 m and E = +1200 m.\nAnswer: B = –500 m, E = +1200 m",
            ],
            [
                'name' => '[Board S3] Q14. In the yellow amazing grid on page 265 (top row: 7, 10, 13, 16), what is the constant sum of any 4 circled numbers (one per row and column)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['–8', true],
                    ['–14', false],
                    ['–1', false],
                    ['+8', false],
                ],
                'solution' => "Step 1: Solutions page 12 gives –8 (e.g. 7 + 1 + (–5) + (–11) = –8).\nAnswer: –8",
            ],
            [
                'name' => '[Board S3] Q15. Complete the sequence (page 266, Q6c): ___, ___, 12, 6, 1, (–3), (–6), ___, ___, ___.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['27, 19, ..., –8, –9, –9', true],
                    ['24, 18, ..., –9, –12, –15', false],
                    ['25, 18, ..., –7, –8, –9', false],
                    ['30, 20, ..., –9, –10, –11', false],
                ],
                'solution' => "Step 1: Differences change by +1 each step (–8, –7, –6, –5, –4, –3, –2, –1, 0): 27, 19, 12, 6, 1, –3, –6, –8, –9, –9.\nAnswer: 27, 19, ..., –8, –9, –9",
            ],
            [
                'name' => '[Board S3] Q16. What is ALWAYS the sign of (negative integer) + (negative integer) (page 266, Q8c)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Always negative', true],
                    ['Always positive', false],
                    ['Can be positive or negative', false],
                    ['Always zero', false],
                ],
                'solution' => "Step 1: Adding two negative integers always gives a negative integer.\nAnswer: Always negative",
            ],
            [
                'name' => '[Board S3] Q17. Which 18th-century French mathematician called negative numbers "absurd" (page 269)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Lazare Carnot', true],
                    ['Brahmagupta', false],
                    ['Kautilya', false],
                    ['Gauss', false],
                ],
                'solution' => "Step 1: Lazare Carnot called negative numbers 'absurd' in the 18th century.\nAnswer: Lazare Carnot",
            ],
            [
                'name' => '[Board S3] Q18. Evaluate: 0 – (–2) using Brahmagupta’s Rule 5 for subtraction (page 268).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['+2', true],
                    ['–2', false],
                    ['0', false],
                    ['–4', false],
                ],
                'solution' => "Step 1: Subtracting a number from 0 gives its additive inverse: 0 – (–2) = +2.\nAnswer: +2",
            ],
            [
                'name' => "[Board S3] Q19. Assertion (A): 2 > –3 and –2 < 3.\nReason (R): On a horizontal number line, numbers to the right are always greater than numbers to the left.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 2 is to the right of –3, and –2 is to the left of 3.\nAnswer: Both A and R are true, and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S3] Q20. Assertion (A): Subtracting zero from –2 gives 0.\nReason (R): Subtracting zero from any number leaves the number unchanged.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'solution' => "Step 1: –2 – 0 = –2 (not 0), so A is false and R is true.\nAnswer: A is false, but R is true",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S3] Q21. Write the expression and target floor if you start at Floor +1 and press +2, and if you start at Floor +4 and press –3.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(+1) + (+2) = +3 (Book Store) and (+4) + (–3) = +1 (Food Court)', true],
                    ['(+1) + (+2) = +3 and (+4) + (–3) = –1', false],
                    ['(+1) – (+2) = –1 and (+4) – (–3) = +7', false],
                    ['(+1) + (+2) = +2 and (+4) + (–3) = +3', false],
                ],
                'solution' => "Step 1: (+1) + (+2) = +3; (+4) + (–3) = +1.\nAnswer: (+1) + (+2) = +3 (Book Store) and (+4) + (–3) = +1 (Food Court)",
            ],
            [
                'name' => '[Board S3] Q22. Convert each subtraction to addition: (a) (+7) – (+5), (b) (+8) – (–2), (c) (+6) – (–9).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) (+7)+(–5) = +2; (b) (+8)+(+2) = +10; (c) (+6)+(+9) = +15', true],
                    ['(a) (+7)+(+5) = +12; (b) (+8)+(–2) = +6; (c) (+6)+(–9) = –3', false],
                    ['(a) (+7)+(–5) = –2; (b) (+8)+(+2) = +6; (c) (+6)+(+9) = +15', false],
                    ['(a) (–7)+(+5); (b) (–8)+(+2); (c) (–6)+(+9)', false],
                ],
                'solution' => "Step 1: Replace subtracted number by its inverse and add.\nAnswer: (a) (+7)+(–5) = +2; (b) (+8)+(+2) = +10; (c) (+6)+(+9) = +15",
            ],
            [
                'name' => '[Board S3] Q23. Evaluate using tokens: (a) (+6) + (+4), (b) (–3) + (–2), (c) (+5) + (–7), (d) (–2) + (+6).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) +10, (b) –5, (c) –2, (d) +4', true],
                    ['(a) +10, (b) +5, (c) +2, (d) –4', false],
                    ['(a) +2, (b) –1, (c) –12, (d) +8', false],
                    ['(a) +10, (b) –5, (c) +2, (d) +4', false],
                ],
                'solution' => "Step 1: 6+4=10; –3–2=–5; 5–7=–2; –2+6=4.\nAnswer: (a) +10, (b) –5, (c) –2, (d) +4",
            ],
            [
                'name' => '[Board S3] Q24. Write all integers between –30 and –23 in increasing order.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['–29, –28, –27, –26, –25, –24', true],
                    ['–24, –25, –26, –27, –28, –29', false],
                    ['–30, –29, –28, –27, –26, –25, –24, –23', false],
                    ['–29, –28, –27, –26, –25', false],
                ],
                'solution' => "Step 1: Strictly between –30 and –23 from smallest to largest: –29, –28, –27, –26, –25, –24.\nAnswer: –29, –28, –27, –26, –25, –24",
            ],
            [
                'name' => '[Board S3] Q25. Compare using < or >: (a) –2 [ ] +5, (b) –5 [ ] +4, (c) +6 [ ] –6, (d) 0 [ ] –4.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) <, (b) <, (c) >, (d) >', true],
                    ['(a) >, (b) <, (c) >, (d) <', false],
                    ['(a) <, (b) >, (c) <, (d) >', false],
                    ['(a) <, (b) <, (c) <, (d) <', false],
                ],
                'solution' => "Step 1: –2 < +5; –5 < +4; +6 > –6; 0 > –4.\nAnswer: (a) <, (b) <, (c) >, (d) >",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S3] Q26. Evaluate: (a) (–1) + (+2), (b) 0 + (–2), (c) (+1) – (+4), (d) (0) – (–2), (e) (+3) – (–3).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) +1, (b) –2, (c) –3, (d) +2, (e) +6', true],
                    ['(a) –1, (b) +2, (c) +3, (d) –2, (e) 0', false],
                    ['(a) +1, (b) –2, (c) +3, (d) +2, (e) 0', false],
                    ['(a) +3, (b) –2, (c) –3, (d) –2, (e) +6', false],
                ],
                'solution' => "Step 1: –1+2=+1; 0–2=–2; 1–4=–3; 0+2=+2; 3+3=+6.\nAnswer: (a) +1, (b) –2, (c) –3, (d) +2, (e) +6",
            ],
            [
                'name' => '[Board S3] Q27. Using the infinite lift / mineshaft (page 251), evaluate: (a) –125 + (–30), (b) +105 – (–55), (c) +80 – (–150), (d) –99 – (–200).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) –155, (b) +160, (c) +230, (d) +101', true],
                    ['(a) –95, (b) +50, (c) –70, (d) –299', false],
                    ['(a) –155, (b) +160, (c) +70, (d) –101', false],
                    ['(a) +155, (b) +160, (c) +230, (d) +101', false],
                ],
                'solution' => "Step 1: –125–30=–155; 105+55=160; 80+150=230; –99+200=101.\nAnswer: (a) –155, (b) +160, (c) +230, (d) +101",
            ],
            [
                'name' => '[Board S3] Q28. Explain how to subtract (+5) – (+6) and +4 – (–6) using the Token Model with zero pairs (page 257–258).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['For (+5)–(+6), put 5 positives + 1 zero pair and remove 6 positives, leaving –1; for +4–(–6), put 4 positives + 6 zero pairs and remove 6 negatives, leaving +10', true],
                    ['Remove 5 positives and add 6 negatives to get –11', false],
                    ['Zero pairs change the value of the set of tokens', false],
                    ['Both give 0', false],
                ],
                'solution' => "Step 1: Adding zero pairs (+1 and –1) does not change the value, allowing required tokens to be removed.\nAnswer: For (+5)–(+6), put 5 positives + 1 zero pair and remove 6 positives, leaving –1; for +4–(–6), put 4 positives + 6 zero pairs and remove 6 negatives, leaving +10",
            ],
            [
                'name' => '[Board S3] Q29. Evaluate: (a) 7 – (–7), (b) –8 – (–10), (c) (–3) – (+10), (d) (–9) – (+10).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) +14, (b) +2, (c) –13, (d) –19', true],
                    ['(a) 0, (b) –18, (c) +7, (d) +1', false],
                    ['(a) +14, (b) –2, (c) –13, (d) –1', false],
                    ['(a) 0, (b) +2, (c) –13, (d) –19', false],
                ],
                'solution' => "Step 1: 7+7=14; –8+10=2; –3–10=–13; –9–10=–19.\nAnswer: (a) +14, (b) +2, (c) –13, (d) –19",
            ],
            [
                'name' => '[Board S3] Q30. In the geographical cross section (page 261), heights are A=+1500 m, B=–500 m, C=+300 m, D=–1200 m, E=+1200 m, F=–200 m, G=+100 m. Find the height difference between (i) A and D, and (ii) E and B.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) 2,700 m (1500 – (–1200)); (ii) 1,700 m (1200 – (–500))', true],
                    ['(i) 300 m; (ii) 700 m', false],
                    ['(i) 2,700 m; (ii) 700 m', false],
                    ['(i) 1,500 m; (ii) 1,200 m', false],
                ],
                'solution' => "Step 1: 1500 – (–1200) = 2,700 m.\nStep 2: 1200 – (–500) = 1,700 m.\nAnswer: (i) 2,700 m (1500 – (–1200)); (ii) 1,700 m (1200 – (–500))",
            ],
            [
                'name' => '[Board S3] Q31. Explain why a 4×4 "amazing grid" (like page 264) gives the same sum regardless of which 4 unstruck numbers are chosen (one from each row and column).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Each entry is the sum of a row value and a column value, so picking one entry from every row and column adds all 4 row values + all 4 column values every time', true],
                    ['Because all 16 numbers in the grid are equal', false],
                    ['Because only the main diagonal works', false],
                    ['It happens by pure coincidence', false],
                ],
                'solution' => "Step 1: The grid is an addition table of 4 row numbers and 4 column numbers, so every valid selection sums all 8 base numbers.\nAnswer: Each entry is the sum of a row value and a column value, so picking one entry from every row and column adds all 4 row values + all 4 column values every time",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S3] Q32. Explain the two interpretations of subtraction in Chapter 10: (i) "take away" and (ii) "making equal / finding the missing number to be added" (Target Floor – Starting Floor = Movement needed), with examples 15–5, 100–10, and (–1)–(–2).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Take-away removes items (10–4=6); missing-addend asks what must be added to reach the target (5+?=15 ⇒ 10; 10+?=100 ⇒ 90; –2+?=–1 ⇒ +1)', true],
                    ['Both mean only removing positive items', false],
                    ['Missing-addend cannot work for negative numbers', false],
                    ['(–1)–(–2) equals –3', false],
                ],
                'solution' => "Step 1: Missing-addend works seamlessly for all integers via Starting + Movement = Target.\nAnswer: Take-away removes items (10–4=6); missing-addend asks what must be added to reach the target (5+?=15 ⇒ 10; 10+?=100 ⇒ 90; –2+?=–1 ⇒ +1)",
            ],
            [
                'name' => '[Board S3] Q33. Evaluate all six token differences on page 258 (Q1): (a) (+10)–(+7), (b) (–8)–(–4), (c) (–9)–(–4), (d) (+9)–(+12), (e) (–5)–(–7), (f) (–2)–(–6).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) +3, (b) –4, (c) –5, (d) –3, (e) +2, (f) +4', true],
                    ['(a) +3, (b) –12, (c) –13, (d) +3, (e) –12, (f) –8', false],
                    ['(a) –3, (b) +4, (c) +5, (d) +3, (e) –2, (f) –4', false],
                    ['(a) +3, (b) –4, (c) –5, (d) –3, (e) –2, (f) +4', false],
                ],
                'solution' => "Step 1: 10–7=3; –8+4=–4; –9+4=–5; 9–12=–3; –5+7=2; –2+6=4.\nAnswer: (a) +3, (b) –4, (c) –5, (d) –3, (e) +2, (f) +4",
            ],
            [
                'name' => '[Board S3] Q34. Complete the mineshaft table (page 251) and verify each: (a) (+40)+___=+200, (b) (+40)+___=–200, (c) (–50)+___=+200, (d) (–50)+___=–200, (e) (–200)–(–40), (f) (+200)–(+40), (g) (–200)–(+40).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) +160, (b) –240, (c) +250, (d) –150, (e) –160, (f) +160, (g) –240', true],
                    ['(a) +240, (b) –160, (c) +150, (d) –250, (e) –240, (f) +160, (g) –160', false],
                    ['(a) +160, (b) –240, (c) +250, (d) –150, (e) +160, (f) –160, (g) +240', false],
                    ['(a) +160, (b) –160, (c) +250, (d) –150, (e) –160, (f) +160, (g) –240', false],
                ],
                'solution' => "Step 1: Solutions page 5 confirms: +160, –240, +250, –150, –160, +160, –240.\nAnswer: (a) +160, (b) –240, (c) +250, (d) –150, (e) –160, (f) +160, (g) –240",
            ],
            [
                'name' => '[Board S3] Q35. Trace the history of zero and negative numbers (Section 10.5, pages 266–269): mention China’s Jiuzhang Suanshu, Kautilya’s Arthashastra, the Bakshali manuscript, Brahmagupta’s Brahma-sphuta-siddhanta (628 CE), and Europe’s eventual adoption.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['China (1st–2nd c. CE) used red/black rods; Kautilya (c. 300 BCE) wrote on credits/debits; Bakshali (c. 300 CE) used trailing symbol; Brahmagupta (628 CE) gave full arithmetic rules for +, –, 0; spread via Arabs (9th c.) to Europe (13th c.+)', true],
                    ['Negative numbers were first invented in Europe in the 18th century', false],
                    ['Brahmagupta lived in 300 BCE and rejected zero', false],
                    ['Only positive integers were known in Asia before 1900', false],
                ],
                'solution' => "Step 1: Chronological summary from Section 10.5 covering China, India (Kautilya, Bakshali, Brahmagupta), Arab world, and Europe.\nAnswer: China (1st–2nd c. CE) used red/black rods; Kautilya (c. 300 BCE) wrote on credits/debits; Bakshali (c. 300 CE) used trailing symbol; Brahmagupta (628 CE) gave full arithmetic rules for +, –, 0; spread via Arabs (9th c.) to Europe (13th c.+)",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S3] Q36. Case Study 1 — Integers: Snakes and Ladders (Page 271):\nTwo players start at 0 with two dice: Die 1 has +1 to +6, Die 2 has –1 to –6. Players can add or subtract the two dice values in any order.\n(i) If you roll +4 and –2, what are two different moves you can make by adding or subtracting?\n(ii) What are the two winning target squares on this board?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) (+4)+(–2) = +2, (+4)–(–2) = +6, or (–2)–(+4) = –6; (ii) +50 or –50', true],
                    ['(i) Only +2; (ii) +100 only', false],
                    ['(i) +8 or –8; (ii) +50 only', false],
                    ['(i) +2 or –2 only; (ii) +50 or –50', false],
                ],
                'solution' => "Step 1: (+4)+(–2)=+2; (+4)–(–2)=+6; (–2)–(+4)=–6.\nStep 2: Win by reaching either –50 or +50.\nAnswer: (i) (+4)+(–2) = +2, (+4)–(–2) = +6, or (–2)–(+4) = –6; (ii) +50 or –50",
            ],
            [
                'name' => "[Board S3] Q37. Case Study 2 — Hollow Integer Grid (Page 263):\nThe first hollow grid has top row (4, –1, –3), left column (4, –3, –1), bottom row (–1, –1, 2), and right column (–3, 1, 2).\n(i) Verify the border sum of this first grid.\n(ii) If we add +5 to every cell of this grid, what will the new border sum be?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Border sum = 0; (ii) New border sum = +15 (3 cells × +5)', true],
                    ['(i) Border sum = +2; (ii) New border sum = +5', false],
                    ['(i) Border sum = 0; (ii) New border sum = +5', false],
                    ['(i) Border sum = –3; (ii) New border sum = +12', false],
                ],
                'solution' => "Step 1: 4+(–1)+(–3) = 0.\nStep 2: Each border has 3 numbers, so adding +5 to each adds 3 × 5 = +15.\nAnswer: (i) Border sum = 0; (ii) New border sum = +15 (3 cells × +5)",
            ],
            [
                'name' => "[Board S3] Q38. Case Study 3 — Unmarked Number Line (Page 254):\nA student uses an unmarked number line (showing only 0) to solve 85 + (–60) and (–100) – (+250).\n(i) In 85 + (–60), which direction do you move from +85, and where do you land?\n(ii) In (–100) – (+250), what is the missing addend in 250 + ? = –100?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Move 60 units left, landing on +25; (ii) ? = –350', true],
                    ['(i) Move 60 units right, landing on +145; (ii) ? = –150', false],
                    ['(i) Move 60 units left, landing on –25; (ii) ? = +350', false],
                    ['(i) Land on +25; (ii) ? = –150', false],
                ],
                'solution' => "Step 1: +85 − 60 = +25 (moving left).\nStep 2: –100 – 250 = –350.\nAnswer: (i) Move 60 units left, landing on +25; (ii) ? = –350",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'The Other Side of Zero, Board Set-3',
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
