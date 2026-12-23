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

class Class5MathsChapter2FractionsBoardSet2Seeder extends Seeder
{
    public function run(): void
    {
        $admin = User::whereHas('profile', fn ($q) => $q->where('type', 3))->first()
            ?? User::find(2);
        $syllabus = Syllabus::firstOrCreate(['name' => 'CBSE/NCERT']);
        $standard = Standard::firstOrCreate(
            ['name' => 'Class 5', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Chapter 2: Fractions', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
            ['syllabus_id' => $syllabus->id]
        );

        $secA = 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)';
        $secB = 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)';
        $secC = 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)';
        $secD = 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)';
        $secE = 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)';

        $questions = [
            // Section A: 18 MCQs + 2 Assertion–Reason (1 mark each)
            [
                'name' => '[Board S2] Q1. When is 1/2 of something guaranteed to be greater than 1/3 of something?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Whenever the two wholes are of different sizes', false],
                    ['When both fractions are taken from the same whole', true],
                    ['Only for chocolates', false],
                    ['Never', false],
                ],
                'solution' => "Step 1: From the same whole, 1/2 is larger than 1/3.\nAnswer: When both fractions are taken from the same whole",
            ],
            [
                'name' => '[Board S2] Q2. In Gurpreet’s fraction kit, one 1/2 piece and how many 1/4 pieces make 1 whole?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1', false],
                    ['2', true],
                    ['3', false],
                    ['4', false],
                ],
                'solution' => "Step 1: 1/2 + 1/4 + 1/4 = 1 whole.\nAnswer: 2",
            ],
            [
                'name' => '[Board S2] Q3. How many 1/6 pieces fit into 1/3?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1', false],
                    ['2', true],
                    ['3', false],
                    ['6', false],
                ],
                'solution' => "Step 1: 2/6 = 1/3, so 2 pieces of 1/6 fit into 1/3.\nAnswer: 2",
            ],
            [
                'name' => '[Board S2] Q4. How many 1/8 pieces make 1/2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', false],
                    ['4', true],
                    ['6', false],
                    ['8', false],
                ],
                'solution' => "Step 1: 4/8 = 1/2.\nAnswer: 4",
            ],
            [
                'name' => '[Board S2] Q5. How many 1/12 pieces make 1/6?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', true],
                    ['3', false],
                    ['4', false],
                    ['6', false],
                ],
                'solution' => "Step 1: 2/12 = 1/6.\nAnswer: 2",
            ],
            [
                'name' => '[Board S2] Q6. Which fraction is equivalent to 4/12?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2/6', true],
                    ['3/4', false],
                    ['2/3', false],
                    ['1/4', false],
                ],
                'solution' => "Step 1: 4/12 = 1/3 and 2/6 = 1/3.\nAnswer: 2/6",
            ],
            [
                'name' => '[Board S2] Q7. Fill in the missing denominator: 5/9 = 25/___.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['36', false],
                    ['45', true],
                    ['54', false],
                    ['27', false],
                ],
                'solution' => "Step 1: 5 × 5 = 25, so 9 × 5 = 45.\nAnswer: 45",
            ],
            [
                'name' => '[Board S2] Q8. Compare 5/7 and 2/7.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5/7 < 2/7', false],
                    ['5/7 > 2/7', true],
                    ['5/7 = 2/7', false],
                    ['Cannot compare', false],
                ],
                'solution' => "Step 1: Same denominator 7; 5 > 2, so 5/7 > 2/7.\nAnswer: 5/7 > 2/7",
            ],
            [
                'name' => '[Board S2] Q9. Compare 2/7 and 2/5.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2/7 > 2/5', false],
                    ['2/7 < 2/5', true],
                    ['2/7 = 2/5', false],
                    ['2/7 = 1', false],
                ],
                'solution' => "Step 1: Same numerator 2; 1/7 < 1/5, so 2/7 < 2/5.\nAnswer: 2/7 < 2/5",
            ],
            [
                'name' => '[Board S2] Q10. On a number line, 5/2 equals which mixed number?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 1/2', false],
                    ['2 1/2', true],
                    ['3 1/2', false],
                    ['5 1/2', false],
                ],
                'solution' => "Step 1: 5/2 = 4/2 + 1/2 = 2 1/2.\nAnswer: 2 1/2",
            ],
            [
                'name' => '[Board S2] Q11. Baba ate 5 pieces of 1/2 paratha. How many parathas did Baba eat?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 parathas', false],
                    ['2 1/2 parathas', true],
                    ['3 parathas', false],
                    ['3 1/2 parathas', false],
                ],
                'solution' => "Step 1: 5/2 = 2 1/2 parathas.\nAnswer: 2 1/2 parathas",
            ],
            [
                'name' => '[Board S2] Q12. Raman ate 7 pieces of 1/4 paratha. How many parathas did he eat?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 1/4', false],
                    ['1 3/4', true],
                    ['2 1/4', false],
                    ['7/2', false],
                ],
                'solution' => "Step 1: 7/4 = 1 + 3/4 = 1 3/4 parathas.\nAnswer: 1 3/4",
            ],
            [
                'name' => '[Board S2] Q13. Which fraction is LESS than 1 (one whole)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9/4', false],
                    ['13/11', false],
                    ['12/8', false],
                    ['7/11', true],
                ],
                'solution' => "Step 1: 7 < 11, so 7/11 < 1.\nAnswer: 7/11",
            ],
            [
                'name' => '[Board S2] Q14. Compare 13/20 and 17/15 using 1 as a reference.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['13/20 > 17/15', false],
                    ['13/20 < 17/15', true],
                    ['13/20 = 17/15', false],
                    ['Both are greater than 1', false],
                ],
                'solution' => "Step 1: 13/20 < 1 and 17/15 > 1, so 13/20 < 17/15.\nAnswer: 13/20 < 17/15",
            ],
            [
                'name' => '[Board S2] Q15. Which of the following is NOT equal to 1/2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2/4', false],
                    ['6/12', false],
                    ['8/16', false],
                    ['5/7', true],
                ],
                'solution' => "Step 1: 2/4 = 6/12 = 8/16 = 1/2, while 5/7 > 1/2.\nAnswer: 5/7",
            ],
            [
                'name' => '[Board S2] Q16. Compare 1/3 and 5/9 using 1/2 as a reference.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/3 > 5/9', false],
                    ['1/3 < 5/9', true],
                    ['1/3 = 5/9', false],
                    ['Both equal 1/2', false],
                ],
                'solution' => "Step 1: 1/3 < 1/2 and 5/9 > 1/2, so 1/3 < 5/9.\nAnswer: 1/3 < 5/9",
            ],
            [
                'name' => '[Board S2] Q17. Sameer drew horizontal lines on a 1/3 shaded rectangle to divide it into 12 equal parts. How many parts are shaded now?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', false],
                    ['3', false],
                    ['4', true],
                    ['6', false],
                ],
                'solution' => "Step 1: 1/3 = 4/12, so 4 parts are shaded.\nAnswer: 4",
            ],
            [
                'name' => '[Board S2] Q18. Baba ate 12 pieces of 1/4 paratha. How many whole parathas did Baba eat?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', false],
                    ['3', true],
                    ['4', false],
                    ['6', false],
                ],
                'solution' => "Step 1: 12/4 = 3 whole parathas.\nAnswer: 3",
            ],
            [
                'name' => '[Board S2] Q19. Assertion (A): 12/9 is greater than 4/5.\nReason (R): 12/9 is greater than 1, while 4/5 is less than 1.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 12/9 > 1 > 4/5.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => '[Board S2] Q20. Assertion (A): 3/6 and 4/8 are both equal to 1/2.\nReason (R): In both fractions, the denominator is double the numerator.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 6 = 2×3 and 8 = 2×4, so both equal 1/2.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S2] Q21. Write two equivalent fractions each for: (a) 1/7; and (b) 3/5.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 2/14, 3/21; (b) 6/10, 9/15', true],
                    ['(a) 2/7, 3/7; (b) 6/5, 9/5', false],
                    ['(a) 1/14, 1/21; (b) 3/10, 3/15', false],
                    ['(a) 2/14, 4/21; (b) 6/10, 12/15', false],
                ],
                'solution' => "Step 1: Multiply numerator and denominator by 2 and 3.\nAnswer: (a) 2/14, 3/21; (b) 6/10, 9/15",
            ],
            [
                'name' => '[Board S2] Q22. How many 1/8 pieces make: (a) 1/4; and (b) 1/2?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 2; (b) 4', true],
                    ['(a) 4; (b) 2', false],
                    ['(a) 1; (b) 2', false],
                    ['(a) 2; (b) 8', false],
                ],
                'solution' => "Step 1: 2/8 = 1/4 and 4/8 = 1/2.\nAnswer: (a) 2; (b) 4",
            ],
            [
                'name' => '[Board S2] Q23. Compare using < or >: (a) 5/10 ___ 6/10; (b) 5/7 ___ 5/6.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) < ; (b) <', true],
                    ['(a) > ; (b) >', false],
                    ['(a) < ; (b) >', false],
                    ['(a) > ; (b) <', false],
                ],
                'solution' => "Step 1: 5/10 < 6/10 (same denominator); 5/7 < 5/6 (same numerator, 1/7 < 1/6).\nAnswer: (a) < ; (b) <",
            ],
            [
                'name' => '[Board S2] Q24. Write 4/3 as a mixed number using whole + fraction form.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['1 + 1/3 = 1 1/3', true],
                    ['1 + 2/3 = 1 2/3', false],
                    ['2 + 1/3 = 2 1/3', false],
                    ['3 + 1/4 = 3 1/4', false],
                ],
                'solution' => "Step 1: 4/3 = 3/3 + 1/3 = 1 + 1/3 = 1 1/3.\nAnswer: 1 + 1/3 = 1 1/3",
            ],
            [
                'name' => '[Board S2] Q25. Which is greater: 9/17 or 3/15? Explain using 1/2.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['9/17 > 3/15 (9/17 > 1/2 and 3/15 < 1/2)', true],
                    ['9/17 < 3/15 (17 > 15)', false],
                    ['9/17 = 3/15', false],
                    ['3/15 > 9/17 (3/15 > 1/2)', false],
                ],
                'solution' => "Step 1: 9/17 > 8.5/17 = 1/2; 3/15 < 7.5/15 = 1/2.\nAnswer: 9/17 > 3/15 (9/17 > 1/2 and 3/15 < 1/2)",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S2] Q26. State whether each pair is equivalent (Yes/No): (a) 2/3 and 3/4; (b) 3/5 and 6/10; (c) 6/9 and 1/3.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) No; (b) Yes; (c) No', true],
                    ['(a) Yes; (b) Yes; (c) No', false],
                    ['(a) No; (b) Yes; (c) Yes', false],
                    ['(a) No; (b) No; (c) Yes', false],
                ],
                'solution' => "Step 1: 3/5 = 6/10 (Yes). 2/3 != 3/4 (No). 6/9 = 2/3 != 1/3 (No).\nAnswer: (a) No; (b) Yes; (c) No",
            ],
            [
                'name' => '[Board S2] Q27. Fill in the missing boxes: (a) 2/5 = ___/10; (b) 3/4 = ___/16; (c) 5/9 = 25/___.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 4; (b) 12; (c) 45', true],
                    ['(a) 4; (b) 8; (c) 45', false],
                    ['(a) 2; (b) 12; (c) 36', false],
                    ['(a) 4; (b) 12; (c) 30', false],
                ],
                'solution' => "Step 1: 4/10, 12/16, 25/45.\nAnswer: (a) 4; (b) 12; (c) 45",
            ],
            [
                'name' => '[Board S2] Q28. Sevi ate 4/6 paratha and Shami ate 4/5 paratha. Who ate more, and why?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Shami ate more, because 1/5 piece is larger than 1/6 piece so 4/5 > 4/6', true],
                    ['Sevi ate more, because 6 > 5', false],
                    ['Both ate equal amounts', false],
                    ['Sevi ate more, because 4/6 > 4/5', false],
                ],
                'solution' => "Step 1: Same numerator 4: fifths are larger pieces than sixths, so 4/5 > 4/6.\nAnswer: Shami ate more, because 1/5 piece is larger than 1/6 piece so 4/5 > 4/6",
            ],
            [
                'name' => '[Board S2] Q29. Raman ate 6 pieces of 1/2 paratha, Dadaji ate 7 pieces of 1/2 paratha, and Baba ate 5 pieces of 1/2 paratha. Find each person’s parathas and total parathas.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Raman 3, Dadaji 3 1/2, Baba 2 1/2; Total = 9 parathas', true],
                    ['Raman 3, Dadaji 3, Baba 2; Total = 8 parathas', false],
                    ['Raman 6, Dadaji 7, Baba 5; Total = 18 parathas', false],
                    ['Raman 3, Dadaji 3 1/2, Baba 2; Total = 8 1/2 parathas', false],
                ],
                'solution' => "Step 1: 6/2 = 3, 7/2 = 3 1/2, 5/2 = 2 1/2. Sum = 18/2 = 9 parathas.\nAnswer: Raman 3, Dadaji 3 1/2, Baba 2 1/2; Total = 9 parathas",
            ],
            [
                'name' => '[Board S2] Q30. Compare using 1/2 as a reference: (a) 5/7 ___ 3/9; (b) 7/12 ___ 3/11; (c) 3/9 ___ 4/7.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) > ; (b) > ; (c) <', true],
                    ['(a) < ; (b) > ; (c) <', false],
                    ['(a) > ; (b) < ; (c) >', false],
                    ['(a) < ; (b) < ; (c) >', false],
                ],
                'solution' => "Step 1: 5/7 > 1/2 > 3/9; 7/12 > 1/2 > 3/11; 3/9 < 1/2 < 4/7.\nAnswer: (a) > ; (b) > ; (c) <",
            ],
            [
                'name' => '[Board S2] Q31. On a number line from 0 to 4, 16 ants of length 1/4 cm each walk in a line. How many ants reach 1 cm, 2 cm, and 4 cm?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['4 ants reach 1 cm, 8 ants reach 2 cm, and 16 ants reach 4 cm', true],
                    ['2 ants reach 1 cm, 4 ants reach 2 cm, and 8 ants reach 4 cm', false],
                    ['4 ants reach 1 cm, 12 ants reach 2 cm, and 16 ants reach 4 cm', false],
                    ['1 ant reaches 1 cm, 2 ants reach 2 cm, and 4 ants reach 4 cm', false],
                ],
                'solution' => "Step 1: 4 × (1/4) = 1 cm, 8 × (1/4) = 2 cm, 16 × (1/4) = 4 cm.\nAnswer: 4 ants reach 1 cm, 8 ants reach 2 cm, and 16 ants reach 4 cm",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S2] Q32. Using the fraction kit (1/2, 1/4, 1/6, 1/12 pieces), explain how to make 1 whole in two ways: (a) using only 1/6 and 1/12 pieces; and (b) using 1/12, 1/4, and 1/2 pieces.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) e.g. four 1/6 + four 1/12 = 1; (b) one 1/2 + one 1/4 + three 1/12 = 1', true],
                    ['(a) two 1/6 + two 1/12 = 1; (b) one 1/2 + one 1/4 + one 1/12 = 1', false],
                    ['(a) five 1/6 + one 1/12 = 1; (b) one 1/2 + two 1/4 + three 1/12 = 1', false],
                    ['(a) one 1/6 + one 1/12 = 1; (b) one 1/2 + one 1/4 + six 1/12 = 1', false],
                ],
                'solution' => "Step 1: 4/6 + 4/12 = 8/12 + 4/12 = 1.\nStep 2: 1/2 + 1/4 + 3/12 = 6/12 + 3/12 + 3/12 = 1.\nAnswer: (a) e.g. four 1/6 + four 1/12 = 1; (b) one 1/2 + one 1/4 + three 1/12 = 1",
            ],
            [
                'name' => '[Board S2] Q33. Write 5 equivalent fractions for 1/3 and 5 equivalent fractions for 2/5, and explain the rule for generating equivalent fractions.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Multiply numerator and denominator by the same non-zero number: 1/3 = 2/6 = 3/9 = 4/12 = 5/15 = 6/18; 2/5 = 4/10 = 6/15 = 8/20 = 10/25 = 12/30', true],
                    ['Add 1 to numerator and denominator: 1/3 = 2/4 = 3/5; 2/5 = 3/6 = 4/7', false],
                    ['Multiply only the denominator: 1/3 = 1/6 = 1/9; 2/5 = 2/10 = 2/15', false],
                    ['Multiply only the numerator: 1/3 = 2/3 = 3/3; 2/5 = 4/5 = 6/5', false],
                ],
                'solution' => "Step 1: Multiplying both numerator and denominator by the same whole number keeps the fraction value unchanged.\nAnswer: Multiply numerator and denominator by the same non-zero number: 1/3 = 2/6 = 3/9 = 4/12 = 5/15 = 6/18; 2/5 = 4/10 = 6/15 = 8/20 = 10/25 = 12/30",
            ],
            [
                'name' => '[Board S2] Q34. Sort all fractions from page 28 into (i) less than 1, and (ii) greater than 1: [7/9, 5/4, 2/5, 3/9, 7/3, 7/11, 13/11, 5/7, 9/4, 4/9, 12/5, 12/8].',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) <1: 7/9, 2/5, 3/9, 7/11, 5/7, 4/9; (ii) >1: 5/4, 7/3, 13/11, 9/4, 12/5, 12/8', true],
                    ['(i) <1: 7/9, 5/4, 2/5, 3/9; (ii) >1: 7/3, 7/11, 13/11, 5/7, 9/4, 4/9, 12/5, 12/8', false],
                    ['(i) <1: 7/9, 2/5, 3/9, 13/11; (ii) >1: 5/4, 7/3, 7/11, 5/7, 9/4, 4/9, 12/5, 12/8', false],
                    ['(i) <1: 5/4, 7/3, 9/4, 12/5; (ii) >1: 7/9, 2/5, 3/9, 7/11, 5/7, 4/9', false],
                ],
                'solution' => "Step 1: Compare numerator and denominator for each fraction.\nAnswer: (i) <1: 7/9, 2/5, 3/9, 7/11, 5/7, 4/9; (ii) >1: 5/4, 7/3, 13/11, 9/4, 12/5, 12/8",
            ],
            [
                'name' => '[Board S2] Q35. Compare all 6 pairs (page 23): (a) 3/8 ___ 3/7; (b) 4/9 ___ 4/10; (c) 2/7 ___ 2/5; (d) 5/7 ___ 5/6; (e) 6/9 ___ 6/10; (f) 7/9 ___ 7/11, and state the rule for comparing fractions with the same numerator.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) <, (b) >, (c) <, (d) <, (e) >, (f) >; Rule: With the same numerator, the fraction with the smaller denominator is larger', true],
                    ['(a) >, (b) <, (c) >, (d) >, (e) <, (f) <; Rule: Larger denominator is always larger', false],
                    ['(a) <, (b) <, (c) <, (d) <, (e) <, (f) <; Rule: Compare numerators only', false],
                    ['(a) >, (b) >, (c) >, (d) >, (e) >, (f) >; Rule: Larger denominator is larger', false],
                ],
                'solution' => "Step 1: Same numerator → smaller denominator gives larger pieces.\nAnswer: (a) <, (b) >, (c) <, (d) <, (e) >, (f) >; Rule: With the same numerator, the fraction with the smaller denominator is larger",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S2] Q36. Case Study 1 — Parathas in Halves (Pages 24–25):\nRaman’s father cuts parathas into halves (1/2). Maa eats 5 pieces, Radhika eats 6 pieces, and Dadiji eats 7 pieces.\n(i) How many parathas did Radhika and Dadiji each eat?\n(ii) How many whole parathas in total did Maa, Radhika, and Dadiji eat together?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Radhika 3, Dadiji 3 1/2; (ii) 9 parathas', true],
                    ['(i) Radhika 2 1/2, Dadiji 3; (ii) 8 parathas', false],
                    ['(i) Radhika 3, Dadiji 3 1/2; (ii) 18 parathas', false],
                    ['(i) Radhika 6, Dadiji 7; (ii) 9 parathas', false],
                ],
                'solution' => "Step 1: 5/2 + 6/2 + 7/2 = 18/2 = 9 parathas.\nAnswer: (i) Radhika 3, Dadiji 3 1/2; (ii) 9 parathas",
            ],
            [
                'name' => "[Board S2] Q37. Case Study 2 — Comparing Around Half (Page 30):\nSevi ate 5/8 of a paratha and Shami ate 3/6 of an identical paratha.\n(i) Which fraction is equal to 1/2?\n(ii) Who ate more paratha?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 3/6 = 1/2; (ii) Sevi (5/8 > 3/6)', true],
                    ['(i) 5/8 = 1/2; (ii) Shami', false],
                    ['(i) 3/6 = 1/2; (ii) Both ate equal amounts', false],
                    ['(i) Neither equals 1/2; (ii) Shami', false],
                ],
                'solution' => "Step 1: 3/6 = 1/2, while 5/8 > 4/8 = 1/2.\nAnswer: (i) 3/6 = 1/2; (ii) Sevi (5/8 > 3/6)",
            ],
            [
                'name' => "[Board S2] Q38. Case Study 3 — Grid Shading (Page 17):\nA 6×8 grid has 48 equal squares.\n(i) How many squares must be shaded to show 1/8 of the grid in red?\n(ii) How many squares must be shaded to show 1/6 of the grid in blue?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 6 squares; (ii) 8 squares', true],
                    ['(i) 8 squares; (ii) 6 squares', false],
                    ['(i) 4 squares; (ii) 12 squares', false],
                    ['(i) 12 squares; (ii) 16 squares', false],
                ],
                'solution' => "Step 1: 1/8 of 48 = 6; 1/6 of 48 = 8.\nAnswer: (i) 6 squares; (ii) 8 squares",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Fractions, Board Set-2',
            $questions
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
