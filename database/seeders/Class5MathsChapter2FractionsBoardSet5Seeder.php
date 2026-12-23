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

class Class5MathsChapter2FractionsBoardSet5Seeder extends Seeder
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
                'name' => '[Board S5] Q1. In a 6×8 grid of 48 squares, how many squares make 1/8 of the grid?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4', false],
                    ['6', true],
                    ['8', false],
                    ['12', false],
                ],
                'solution' => "Step 1: 48 ÷ 8 = 6 squares.\nAnswer: 6",
            ],
            [
                'name' => '[Board S5] Q2. What word is used for fractions that show the same part of a whole with different names (like 1/3 and 2/6)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Improper fractions', false],
                    ['Equivalent fractions', true],
                    ['Unlike fractions', false],
                    ['Whole numbers', false],
                ],
                'solution' => "Step 1: Fractions representing the same part of a whole are called equivalent fractions.\nAnswer: Equivalent fractions",
            ],
            [
                'name' => '[Board S5] Q3. How many 1/12 pieces make 1/6?',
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
                'name' => '[Board S5] Q4. How many 1/6 pieces make 1/3?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1', false],
                    ['2', true],
                    ['3', false],
                    ['6', false],
                ],
                'solution' => "Step 1: 2/6 = 1/3.\nAnswer: 2",
            ],
            [
                'name' => '[Board S5] Q5. Fill in the blank: 5/9 = 25/___.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['35', false],
                    ['45', true],
                    ['50', false],
                    ['54', false],
                ],
                'solution' => "Step 1: 5 × 5 = 25, so 9 × 5 = 45.\nAnswer: 45",
            ],
            [
                'name' => '[Board S5] Q6. Which fraction is equivalent to 1/3?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8/24', true],
                    ['8/16', false],
                    ['6/12', false],
                    ['4/16', false],
                ],
                'solution' => "Step 1: 8/24 = 1/3.\nAnswer: 8/24",
            ],
            [
                'name' => '[Board S5] Q7. Compare 2/6 and 1/6.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2/6 < 1/6', false],
                    ['2/6 > 1/6', true],
                    ['2/6 = 1/6', false],
                    ['2/6 = 1', false],
                ],
                'solution' => "Step 1: Same denominator 6; 2 > 1 so 2/6 > 1/6.\nAnswer: 2/6 > 1/6",
            ],
            [
                'name' => '[Board S5] Q8. Compare 5/7 and 5/6.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5/7 > 5/6', false],
                    ['5/7 < 5/6', true],
                    ['5/7 = 5/6', false],
                    ['5/7 > 1', false],
                ],
                'solution' => "Step 1: Same numerator 5; 1/7 < 1/6 so 5/7 < 5/6.\nAnswer: 5/7 < 5/6",
            ],
            [
                'name' => '[Board S5] Q9. On a number line, how many 1/2 pieces equal 2 whole parathas?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', false],
                    ['4', true],
                    ['5', false],
                    ['6', false],
                ],
                'solution' => "Step 1: 4/2 = 2.\nAnswer: 4",
            ],
            [
                'name' => '[Board S5] Q10. 3 pieces of 1/3 pizza equal:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/3 pizza', false],
                    ['1 whole pizza (3/3)', true],
                    ['2 pizzas', false],
                    ['3 pizzas', false],
                ],
                'solution' => "Step 1: 1/3 + 1/3 + 1/3 = 3/3 = 1 whole.\nAnswer: 1 whole pizza (3/3)",
            ],
            [
                'name' => '[Board S5] Q11. Which fraction is greater than 1?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7/9', false],
                    ['3/9', false],
                    ['12/5', true],
                    ['4/9', false],
                ],
                'solution' => "Step 1: 12 > 5, so 12/5 > 1.\nAnswer: 12/5",
            ],
            [
                'name' => '[Board S5] Q12. Compare 15/5 and 16/4.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['15/5 > 16/4', false],
                    ['15/5 < 16/4', true],
                    ['15/5 = 16/4', false],
                    ['Cannot compare', false],
                ],
                'solution' => "Step 1: 15/5 = 3 and 16/4 = 4, so 15/5 < 16/4.\nAnswer: 15/5 < 16/4",
            ],
            [
                'name' => '[Board S5] Q13. Which fraction is equal to 1/2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3/6', true],
                    ['3/9', false],
                    ['5/9', false],
                    ['6/8', false],
                ],
                'solution' => "Step 1: 3 is half of 6, so 3/6 = 1/2.\nAnswer: 3/6",
            ],
            [
                'name' => '[Board S5] Q14. Which fraction is LESS than 1/2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['11/12', false],
                    ['8/15', false],
                    ['3/9', true],
                    ['7/11', false],
                ],
                'solution' => "Step 1: 3/9 = 1/3 < 1/2.\nAnswer: 3/9",
            ],
            [
                'name' => '[Board S5] Q15. Compare 3/9 and 4/7 using 1/2 as a reference.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3/9 > 4/7', false],
                    ['3/9 < 4/7', true],
                    ['3/9 = 4/7', false],
                    ['Both equal 1/2', false],
                ],
                'solution' => "Step 1: 3/9 < 1/2 and 4/7 > 1/2, so 3/9 < 4/7.\nAnswer: 3/9 < 4/7",
            ],
            [
                'name' => '[Board S5] Q16. If 1 ant is 1/4 cm long, how many ants make 1 cm?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', false],
                    ['4', true],
                    ['8', false],
                    ['16', false],
                ],
                'solution' => "Step 1: 4 × 1/4 = 4/4 = 1 cm.\nAnswer: 4",
            ],
            [
                'name' => '[Board S5] Q17. What is 7/3 written as a mixed number?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 1/3', false],
                    ['2 1/3', true],
                    ['2 2/3', false],
                    ['3 1/3', false],
                ],
                'solution' => "Step 1: 7/3 = 6/3 + 1/3 = 2 1/3.\nAnswer: 2 1/3",
            ],
            [
                'name' => '[Board S5] Q18. Which fraction is greater: 5/8 or 3/6?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3/6', false],
                    ['5/8', true],
                    ['Both are equal', false],
                    ['Cannot compare', false],
                ],
                'solution' => "Step 1: 3/6 = 1/2, while 5/8 > 4/8 = 1/2.\nAnswer: 5/8",
            ],
            [
                'name' => '[Board S5] Q19. Assertion (A): 9/4 is greater than 1.\nReason (R): 9/4 equals 2 + 1/4, because 4 fourths make 1 whole.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 9/4 = 2 1/4 > 1.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => '[Board S5] Q20. Assertion (A): 7/12 is greater than 3/11.\nReason (R): 7/12 is more than 1/2, whereas 3/11 is less than 1/2.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 7/12 > 6/12 = 1/2 and 3/11 < 5.5/11 = 1/2.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S5] Q21. Write two equivalent fractions each for: (a) 1/5; and (b) 3/4.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 2/10, 3/15; (b) 6/8, 9/12', true],
                    ['(a) 2/5, 3/5; (b) 6/4, 9/4', false],
                    ['(a) 1/10, 1/15; (b) 3/8, 3/12', false],
                    ['(a) 2/10, 4/15; (b) 6/8, 12/12', false],
                ],
                'solution' => "Step 1: Multiply numerator and denominator by 2 and 3.\nAnswer: (a) 2/10, 3/15; (b) 6/8, 9/12",
            ],
            [
                'name' => '[Board S5] Q22. How many 1/8 pieces make 1 whole, and how many make 1/2?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['8 pieces make 1 whole; 4 pieces make 1/2', true],
                    ['4 pieces make 1 whole; 2 pieces make 1/2', false],
                    ['8 pieces make 1 whole; 2 pieces make 1/2', false],
                    ['6 pieces make 1 whole; 3 pieces make 1/2', false],
                ],
                'solution' => "Step 1: 8/8 = 1 whole; 4/8 = 1/2.\nAnswer: 8 pieces make 1 whole; 4 pieces make 1/2",
            ],
            [
                'name' => '[Board S5] Q23. Compare using < or >: (a) 3/5 ___ 4/5; (b) 6/9 ___ 6/10.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) < ; (b) >', true],
                    ['(a) > ; (b) <', false],
                    ['(a) < ; (b) <', false],
                    ['(a) > ; (b) >', false],
                ],
                'solution' => "Step 1: 3/5 < 4/5 (same denominator); 6/9 > 6/10 (same numerator).\nAnswer: (a) < ; (b) >",
            ],
            [
                'name' => '[Board S5] Q24. Write 12/5 and 13/11 as mixed numbers.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['2 2/5 and 1 2/11', true],
                    ['2 1/5 and 1 1/11', false],
                    ['1 2/5 and 2 2/11', false],
                    ['3 2/5 and 1 2/11', false],
                ],
                'solution' => "Step 1: 12/5 = 2 2/5; 13/11 = 1 2/11.\nAnswer: 2 2/5 and 1 2/11",
            ],
            [
                'name' => '[Board S5] Q25. Compare 1/3 and 5/9 using 1/2 as a reference.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['1/3 < 5/9 (since 1/3 < 1/2 and 5/9 > 1/2)', true],
                    ['1/3 > 5/9', false],
                    ['1/3 = 5/9', false],
                    ['Both are less than 1/2', false],
                ],
                'solution' => "Step 1: 1/3 < 1/2 < 5/9.\nAnswer: 1/3 < 5/9 (since 1/3 < 1/2 and 5/9 > 1/2)",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S5] Q26. Fill in the boxes: (a) 2/5 = ___/10; (b) 3/4 = ___/16; (c) 4/7 = 8/___.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 4; (b) 12; (c) 14', true],
                    ['(a) 4; (b) 9; (c) 14', false],
                    ['(a) 2; (b) 12; (c) 21', false],
                    ['(a) 4; (b) 12; (c) 10', false],
                ],
                'solution' => "Step 1: 4/10, 12/16, 8/14.\nAnswer: (a) 4; (b) 12; (c) 14",
            ],
            [
                'name' => '[Board S5] Q27. Make 1 whole using: (a) any 7 equal pieces; and (b) one 1/2 piece, one 1/4 piece, and 1/12 pieces.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) Seven 1/7 pieces; (b) One 1/2 + one 1/4 + three 1/12 pieces', true],
                    ['(a) Seven 1/6 pieces; (b) One 1/2 + one 1/4 + two 1/12 pieces', false],
                    ['(a) Seven 1/8 pieces; (b) One 1/2 + one 1/4 + four 1/12 pieces', false],
                    ['(a) Seven 1/5 pieces; (b) One 1/2 + one 1/4 + six 1/12 pieces', false],
                ],
                'solution' => "Step 1: 7 × 1/7 = 1; 1/2 + 1/4 + 3/12 = 12/12 = 1.\nAnswer: (a) Seven 1/7 pieces; (b) One 1/2 + one 1/4 + three 1/12 pieces",
            ],
            [
                'name' => '[Board S5] Q28. Express the following paratha shares in whole/mixed numbers: (a) 5 pieces of 1/2; (b) 6 pieces of 1/2; (c) 7 pieces of 1/2.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 2 1/2; (b) 3; (c) 3 1/2', true],
                    ['(a) 2; (b) 3; (c) 4', false],
                    ['(a) 1 1/2; (b) 2; (c) 2 1/2', false],
                    ['(a) 2 1/2; (b) 3 1/2; (c) 4', false],
                ],
                'solution' => "Step 1: 5/2 = 2 1/2; 6/2 = 3; 7/2 = 3 1/2.\nAnswer: (a) 2 1/2; (b) 3; (c) 3 1/2",
            ],
            [
                'name' => '[Board S5] Q29. Compare using 1 as a reference: (a) 8/7 ___ 9/15; (b) 7/6 ___ 8/8; (c) 15/5 ___ 16/4.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) > ; (b) > ; (c) <', true],
                    ['(a) < ; (b) > ; (c) <', false],
                    ['(a) > ; (b) < ; (c) >', false],
                    ['(a) < ; (b) < ; (c) <', false],
                ],
                'solution' => "Step 1: 8/7 > 1 > 9/15; 7/6 > 1 = 8/8; 15/5 = 3 < 4 = 16/4.\nAnswer: (a) > ; (b) > ; (c) <",
            ],
            [
                'name' => '[Board S5] Q30. From [3/9, 4/8, 1/3, 7/11, 11/16, 15/31, 6/18, 3/15], select all fractions that are strictly LESS than 1/2.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['3/9, 1/3, 15/31, 6/18, 3/15', true],
                    ['4/8, 7/11, 11/16', false],
                    ['3/9, 4/8, 1/3, 6/18', false],
                    ['1/3, 7/11, 15/31, 3/15', false],
                ],
                'solution' => "Step 1: Numerator < half of denominator → 3/9, 1/3, 15/31, 6/18, 3/15.\nAnswer: 3/9, 1/3, 15/31, 6/18, 3/15",
            ],
            [
                'name' => '[Board S5] Q31. On a number line, 16 ants of length 1/4 cm each walk in a line. What is the total length of 4 ants, 10 ants, and 16 ants?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['4 ants = 1 cm; 10 ants = 2 1/2 cm; 16 ants = 4 cm', true],
                    ['4 ants = 2 cm; 10 ants = 5 cm; 16 ants = 8 cm', false],
                    ['4 ants = 1 cm; 10 ants = 2 cm; 16 ants = 4 cm', false],
                    ['4 ants = 1/4 cm; 10 ants = 10/4 cm; 16 ants = 16 cm', false],
                ],
                'solution' => "Step 1: 4/4 = 1 cm; 10/4 = 2 1/2 cm; 16/4 = 4 cm.\nAnswer: 4 ants = 1 cm; 10 ants = 2 1/2 cm; 16 ants = 4 cm",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S5] Q32. Complete both equivalent fraction chains from page 21: (a) 1/3 = 2/6 = 3/9 = 4/12 = ___/15 = ___/24 = ___/36; and (b) 2/5 = 4/10 = ___/15 = ___/50 = ___/100.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 5/15, 8/24, 12/36; (b) 6/15, 20/50, 40/100', true],
                    ['(a) 5/15, 6/24, 9/36; (b) 6/15, 10/50, 20/100', false],
                    ['(a) 6/15, 8/24, 12/36; (b) 8/15, 25/50, 50/100', false],
                    ['(a) 5/15, 12/24, 18/36; (b) 6/15, 20/50, 45/100', false],
                ],
                'solution' => "Step 1: 1/3 = 5/15 = 8/24 = 12/36.\nStep 2: 2/5 = 6/15 = 20/50 = 40/100.\nAnswer: (a) 5/15, 8/24, 12/36; (b) 6/15, 20/50, 40/100",
            ],
            [
                'name' => '[Board S5] Q33. On a day when parathas are cut into 1/4 pieces: Raman eats 7, Radhika 6, Maa 8, Dadiji 10, and Baba 12 pieces. Write each share as an improper fraction AND a mixed/whole number.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Raman 7/4 = 1 3/4; Radhika 6/4 = 1 1/2; Maa 8/4 = 2; Dadiji 10/4 = 2 1/2; Baba 12/4 = 3', true],
                    ['Raman 7/4 = 1 1/4; Radhika 6/4 = 1 1/2; Maa 8/4 = 2; Dadiji 10/4 = 2 1/4; Baba 12/4 = 3', false],
                    ['Raman 7/2 = 3 1/2; Radhika 6/2 = 3; Maa 8/2 = 4; Dadiji 10/2 = 5; Baba 12/2 = 6', false],
                    ['Raman 7/4 = 2 3/4; Radhika 6/4 = 2 1/2; Maa 8/4 = 2; Dadiji 10/4 = 3 1/2; Baba 12/4 = 4', false],
                ],
                'solution' => "Step 1: Divide each numerator by 4.\nAnswer: Raman 7/4 = 1 3/4; Radhika 6/4 = 1 1/2; Maa 8/4 = 2; Dadiji 10/4 = 2 1/2; Baba 12/4 = 3",
            ],
            [
                'name' => '[Board S5] Q34. Explain how the 2 pizzas (each cut into 3 equal slices) were shared among the 6 family members (Raman, Radhika, Maa, Baba, Dadaji, Dadiji), and how Radhika ended up with 1 1/3 pizza.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Each got 1/3; Dadaji+Dadiji gave theirs to Raman (3/3 = 1); Maa+Baba gave theirs to Radhika (3/3 = 1); Raman gave 1 slice (1/3) to Radhika → 4/3 = 1 1/3', true],
                    ['Each got 1/2; Raman gave 2 slices to Radhika → 1 1/2', false],
                    ['Radhika took all 6 slices = 2 whole pizzas', false],
                    ['Each got 1/3; Raman ate all 3 slices and Radhika got 2/3', false],
                ],
                'solution' => "Step 1: 1/3 + 1/3 + 1/3 = 3/3 = 1 for Raman and 1 for Radhika.\nStep 2: Raman gives 1/3 to Radhika → 3/3 + 1/3 = 4/3 = 1 1/3.\nAnswer: Each got 1/3; Dadaji+Dadiji gave theirs to Raman (3/3 = 1); Maa+Baba gave theirs to Radhika (3/3 = 1); Raman gave 1 slice (1/3) to Radhika → 4/3 = 1 1/3",
            ],
            [
                'name' => '[Board S5] Q35. Compare all 8 pairs from page 31 using < or >: (a) 2/9 ___ 4/7; (b) 11/14 ___ 7/20; (c) 5/7 ___ 3/9; (d) 6/7 ___ 4/10; (e) 9/17 ___ 3/15; (f) 7/12 ___ 3/11; (g) 1/3 ___ 5/9; (h) 3/9 ___ 4/7.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) <, (b) >, (c) >, (d) >, (e) >, (f) >, (g) <, (h) <', true],
                    ['(a) >, (b) <, (c) >, (d) >, (e) >, (f) >, (g) <, (h) <', false],
                    ['(a) <, (b) >, (c) <, (d) <, (e) >, (f) <, (g) >, (h) <', false],
                    ['(a) <, (b) <, (c) <, (d) >, (e) <, (f) >, (g) <, (h) >', false],
                ],
                'solution' => "Step 1: Compare each fraction with 1/2.\nAnswer: (a) <, (b) >, (c) >, (d) >, (e) >, (f) >, (g) <, (h) <",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S5] Q36. Case Study 1 — Tamanna’s Chocolate Rule (Page 17):\nTamanna compares 1/3 of a big 12-square chocolate with 1/2 of a small 4-square chocolate.\n(i) How many squares is each piece?\n(ii) What rule must be followed to compare two fractions of two wholes?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 4 squares and 2 squares; (ii) The wholes from which the fractions are derived must be the same', true],
                    ['(i) 3 squares and 2 squares; (ii) Denominators must be equal', false],
                    ['(i) 4 squares and 4 squares; (ii) Wholes can be different', false],
                    ['(i) 6 squares and 2 squares; (ii) Numerators must be equal', false],
                ],
                'solution' => "Step 1: 1/3 of 12 = 4; 1/2 of 4 = 2.\nStep 2: Wholes must be the same.\nAnswer: (i) 4 squares and 2 squares; (ii) The wholes from which the fractions are derived must be the same",
            ],
            [
                'name' => "[Board S5] Q37. Case Study 2 — Equivalent Fractions in Grids (Page 17):\nIn Grid A (6×8 = 48 squares), a student shades 16 squares to show 1/3.\n(i) Write two equivalent fractions for 16/48.\n(ii) How many squares represent 1/12 of this 48-square grid?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 1/3 and 2/6 (or 4/12, 8/24); (ii) 4 squares', true],
                    ['(i) 1/2 and 2/4; (ii) 6 squares', false],
                    ['(i) 1/4 and 2/8; (ii) 8 squares', false],
                    ['(i) 1/3 and 3/6; (ii) 12 squares', false],
                ],
                'solution' => "Step 1: 16/48 = 1/3 = 2/6 = 4/12.\nStep 2: 48 ÷ 12 = 4 squares.\nAnswer: (i) 1/3 and 2/6 (or 4/12, 8/24); (ii) 4 squares",
            ],
            [
                'name' => "[Board S5] Q38. Case Study 3 — Parathas & Benchmarks (Pages 29–30):\nSevi ate 7/8 paratha on Monday and 5/8 paratha on Tuesday. Shami ate 8/6 paratha on Monday and 3/6 paratha on Tuesday.\n(i) Using 1 as a reference, who ate more on Monday?\n(ii) Using 1/2 as a reference, who ate more on Tuesday?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Shami (8/6 > 1 > 7/8); (ii) Sevi (5/8 > 1/2 = 3/6)', true],
                    ['(i) Sevi; (ii) Shami', false],
                    ['(i) Shami; (ii) Shami', false],
                    ['(i) Sevi; (ii) Sevi', false],
                ],
                'solution' => "Step 1: Monday: 8/6 > 1 > 7/8 → Shami.\nStep 2: Tuesday: 5/8 > 1/2 = 3/6 → Sevi.\nAnswer: (i) Shami (8/6 > 1 > 7/8); (ii) Sevi (5/8 > 1/2 = 3/6)",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Fractions, Board Set-5',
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
