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

class Class5MathsChapter2FractionsBoardSet4Seeder extends Seeder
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
                'name' => '[Board S4] Q1. In a 6×8 grid of 48 squares, how many squares make 1/6 of the grid?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6', false],
                    ['8', true],
                    ['12', false],
                    ['16', false],
                ],
                'solution' => "Step 1: 48 ÷ 6 = 8 squares.\nAnswer: 8",
            ],
            [
                'name' => '[Board S4] Q2. When a 1/2 piece is broken into 2 equal parts, each part is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/3', false],
                    ['1/4', true],
                    ['1/6', false],
                    ['1/8', false],
                ],
                'solution' => "Step 1: Half of 1/2 is 1/4.\nAnswer: 1/4",
            ],
            [
                'name' => '[Board S4] Q3. Which of the following is NOT equivalent to 1/3?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2/6', false],
                    ['3/9', false],
                    ['4/12', false],
                    ['6/9', true],
                ],
                'solution' => "Step 1: 6/9 = 2/3, whereas 2/6 = 3/9 = 4/12 = 1/3.\nAnswer: 6/9",
            ],
            [
                'name' => '[Board S4] Q4. How many 1/12 pieces make 1/4?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', false],
                    ['3', true],
                    ['4', false],
                    ['6', false],
                ],
                'solution' => "Step 1: 3/12 = 1/4.\nAnswer: 3",
            ],
            [
                'name' => '[Board S4] Q5. Fill in the blank: 3/4 = ___/16.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9', false],
                    ['12', true],
                    ['15', false],
                    ['8', false],
                ],
                'solution' => "Step 1: 4 × 4 = 16, so 3 × 4 = 12.\nAnswer: 12",
            ],
            [
                'name' => '[Board S4] Q6. Which fraction is equivalent to 2/5 with denominator 100?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['20/100', false],
                    ['40/100', true],
                    ['50/100', false],
                    ['25/100', false],
                ],
                'solution' => "Step 1: (2×20)/(5×20) = 40/100.\nAnswer: 40/100",
            ],
            [
                'name' => '[Board S4] Q7. Compare 7/8 and 3/8.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7/8 < 3/8', false],
                    ['7/8 > 3/8', true],
                    ['7/8 = 3/8', false],
                    ['7/8 > 1', false],
                ],
                'solution' => "Step 1: Same denominator 8; 7 > 3 so 7/8 > 3/8.\nAnswer: 7/8 > 3/8",
            ],
            [
                'name' => '[Board S4] Q8. Compare 3/8 and 3/7.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3/8 > 3/7', false],
                    ['3/8 < 3/7', true],
                    ['3/8 = 3/7', false],
                    ['3/8 = 1', false],
                ],
                'solution' => "Step 1: Same numerator 3; 1/8 < 1/7 so 3/8 < 3/7.\nAnswer: 3/8 < 3/7",
            ],
            [
                'name' => '[Board S4] Q9. On a number line from 0 to 2, where does 4/2 lie?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['At 1', false],
                    ['At 2', true],
                    ['At 3', false],
                    ['Between 0 and 1', false],
                ],
                'solution' => "Step 1: 4/2 = 2.\nAnswer: At 2",
            ],
            [
                'name' => '[Board S4] Q10. Raman ate 6 pieces of 1/2 paratha. How many parathas did he eat?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', false],
                    ['3', true],
                    ['4', false],
                    ['6', false],
                ],
                'solution' => "Step 1: 6/2 = 3 parathas.\nAnswer: 3",
            ],
            [
                'name' => '[Board S4] Q11. In the pizza story, Raman had 3 slices of 1/3 pizza and gave 1 slice to Radhika, who already had 3 slices of 1/3. How much pizza did Radhika have then?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 whole pizza', false],
                    ['4/3 (or 1 1/3) pizzas', true],
                    ['2/3 pizza', false],
                    ['2 whole pizzas', false],
                ],
                'solution' => "Step 1: 3/3 + 1/3 = 4/3 = 1 1/3 pizzas.\nAnswer: 4/3 (or 1 1/3) pizzas",
            ],
            [
                'name' => '[Board S4] Q12. Which of the following fractions is greater than 1?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2/3', false],
                    ['7/11', false],
                    ['12/8', true],
                    ['5/7', false],
                ],
                'solution' => "Step 1: 12 > 8, so 12/8 > 1.\nAnswer: 12/8",
            ],
            [
                'name' => '[Board S4] Q13. Compare 8/7 and 9/15 using 1 as a reference.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8/7 < 9/15', false],
                    ['8/7 > 9/15', true],
                    ['8/7 = 9/15', false],
                    ['Both are less than 1', false],
                ],
                'solution' => "Step 1: 8/7 > 1 and 9/15 < 1, so 8/7 > 9/15.\nAnswer: 8/7 > 9/15",
            ],
            [
                'name' => '[Board S4] Q14. Which fraction equals 1/2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10/20', true],
                    ['10/25', false],
                    ['5/9', false],
                    ['6/8', false],
                ],
                'solution' => "Step 1: 10 is half of 20, so 10/20 = 1/2.\nAnswer: 10/20",
            ],
            [
                'name' => '[Board S4] Q15. Which fraction is LESS than 1/2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7/11', false],
                    ['11/16', false],
                    ['3/15', true],
                    ['12/15', false],
                ],
                'solution' => "Step 1: Half of 15 is 7.5; 3 < 7.5 so 3/15 < 1/2.\nAnswer: 3/15",
            ],
            [
                'name' => '[Board S4] Q16. Compare 6/7 and 4/10 using 1/2 as a reference.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6/7 < 4/10', false],
                    ['6/7 > 4/10', true],
                    ['6/7 = 4/10', false],
                    ['Cannot compare', false],
                ],
                'solution' => "Step 1: 6/7 > 1/2 and 4/10 < 1/2, so 6/7 > 4/10.\nAnswer: 6/7 > 4/10",
            ],
            [
                'name' => '[Board S4] Q17. What is the length of 8 ants in a line if each ant is 1/4 cm long?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 cm', false],
                    ['2 cm', true],
                    ['4 cm', false],
                    ['8 cm', false],
                ],
                'solution' => "Step 1: 8 × (1/4) = 8/4 = 2 cm.\nAnswer: 2 cm",
            ],
            [
                'name' => '[Board S4] Q18. How many equal parts are between 0 and 1 on a number line used to show 1/3 and 4/3?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', false],
                    ['3', true],
                    ['4', false],
                    ['6', false],
                ],
                'solution' => "Step 1: Denominator 3 means 3 equal parts between 0 and 1.\nAnswer: 3",
            ],
            [
                'name' => '[Board S4] Q19. Assertion (A): 15/5 is less than 16/4.\nReason (R): 15/5 equals 3 whole units and 16/4 equals 4 whole units.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 15/5 = 3 and 16/4 = 4, and 3 < 4.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => '[Board S4] Q20. Assertion (A): 2/6 and 4/12 are equivalent fractions.\nReason (R): Both simplify to 1/3 and represent the same part of a whole.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 2/6 = 1/3 and 4/12 = 1/3.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S4] Q21. Write two equivalent fractions each for: (a) 1/6; and (b) 3/5.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 2/12, 3/18; (b) 6/10, 9/15', true],
                    ['(a) 2/6, 3/6; (b) 6/5, 9/5', false],
                    ['(a) 1/12, 1/18; (b) 3/10, 3/15', false],
                    ['(a) 2/12, 4/18; (b) 6/10, 12/15', false],
                ],
                'solution' => "Step 1: Multiply numerator and denominator by 2 and 3.\nAnswer: (a) 2/12, 3/18; (b) 6/10, 9/15",
            ],
            [
                'name' => '[Board S4] Q22. How many 1/12 pieces make: (a) 1/2; and (b) 1/3?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 6; (b) 4', true],
                    ['(a) 4; (b) 6', false],
                    ['(a) 3; (b) 2', false],
                    ['(a) 6; (b) 3', false],
                ],
                'solution' => "Step 1: 6/12 = 1/2 and 4/12 = 1/3.\nAnswer: (a) 6; (b) 4",
            ],
            [
                'name' => '[Board S4] Q23. Compare using < or >: (a) 4/9 ___ 4/10; (b) 5/10 ___ 6/10.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) > ; (b) <', true],
                    ['(a) < ; (b) >', false],
                    ['(a) > ; (b) >', false],
                    ['(a) < ; (b) <', false],
                ],
                'solution' => "Step 1: 4/9 > 4/10 (same numerator); 5/10 < 6/10 (same denominator).\nAnswer: (a) > ; (b) <",
            ],
            [
                'name' => '[Board S4] Q24. Express 5/2 and 7/2 as mixed numbers.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['2 1/2 and 3 1/2', true],
                    ['1 1/2 and 2 1/2', false],
                    ['2 1/2 and 4 1/2', false],
                    ['3 1/2 and 2 1/2', false],
                ],
                'solution' => "Step 1: 5/2 = 2 1/2; 7/2 = 3 1/2.\nAnswer: 2 1/2 and 3 1/2",
            ],
            [
                'name' => '[Board S4] Q25. Which of these are greater than 1: 7/9, 7/3, 4/9, 9/4?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['7/3 and 9/4', true],
                    ['7/9 and 4/9', false],
                    ['7/3 and 4/9', false],
                    ['7/9 and 9/4', false],
                ],
                'solution' => "Step 1: Numerator > denominator → 7/3 and 9/4.\nAnswer: 7/3 and 9/4",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S4] Q26. Check whether each pair is equivalent: (a) 4/12 and 2/6; (b) 6/9 and 1/3; (c) 3/5 and 6/10.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) Yes; (b) No; (c) Yes', true],
                    ['(a) No; (b) Yes; (c) Yes', false],
                    ['(a) Yes; (b) Yes; (c) No', false],
                    ['(a) No; (b) No; (c) Yes', false],
                ],
                'solution' => "Step 1: 4/12 = 1/3 = 2/6 (Yes); 6/9 = 2/3 != 1/3 (No); 3/5 = 6/10 (Yes).\nAnswer: (a) Yes; (b) No; (c) Yes",
            ],
            [
                'name' => '[Board S4] Q27. Fill in the missing numbers: 1/2 = 2/4 = ___/6 = ___/8 = ___/10.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['3/6, 4/8, and 5/10', true],
                    ['2/6, 3/8, and 4/10', false],
                    ['3/6, 6/8, and 5/10', false],
                    ['4/6, 4/8, and 6/10', false],
                ],
                'solution' => "Step 1: Half of 6 is 3, half of 8 is 4, half of 10 is 5.\nAnswer: 3/6, 4/8, and 5/10",
            ],
            [
                'name' => '[Board S4] Q28. Make 1 whole in two ways using Gurpreet’s fraction kit: (a) using any 5 pieces of the same size; and (b) using 1 piece of 1/2 and some 1/8 pieces.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) Five 1/5 pieces; (b) One 1/2 piece + four 1/8 pieces', true],
                    ['(a) Five 1/4 pieces; (b) One 1/2 piece + two 1/8 pieces', false],
                    ['(a) Five 1/6 pieces; (b) One 1/2 piece + six 1/8 pieces', false],
                    ['(a) Five 1/10 pieces; (b) One 1/2 piece + eight 1/8 pieces', false],
                ],
                'solution' => "Step 1: 5 × 1/5 = 1; 1/2 + 4/8 = 1/2 + 1/2 = 1.\nAnswer: (a) Five 1/5 pieces; (b) One 1/2 piece + four 1/8 pieces",
            ],
            [
                'name' => '[Board S4] Q29. Compare using 1 as a reference: (a) 13/20 ___ 17/15; (b) 12/9 ___ 4/5; (c) 6/6 ___ 19/12.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) < ; (b) > ; (c) <', true],
                    ['(a) > ; (b) < ; (c) >', false],
                    ['(a) < ; (b) < ; (c) <', false],
                    ['(a) > ; (b) > ; (c) <', false],
                ],
                'solution' => "Step 1: 13/20 < 1 < 17/15; 12/9 > 1 > 4/5; 6/6 = 1 < 19/12.\nAnswer: (a) < ; (b) > ; (c) <",
            ],
            [
                'name' => '[Board S4] Q30. Compare using 1/2 as a reference: (a) 2/9 ___ 4/7; (b) 9/17 ___ 3/15; (c) 1/3 ___ 5/9.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) < ; (b) > ; (c) <', true],
                    ['(a) > ; (b) < ; (c) >', false],
                    ['(a) < ; (b) < ; (c) <', false],
                    ['(a) > ; (b) > ; (c) <', false],
                ],
                'solution' => "Step 1: 2/9 < 1/2 < 4/7; 9/17 > 1/2 > 3/15; 1/3 < 1/2 < 5/9.\nAnswer: (a) < ; (b) > ; (c) <",
            ],
            [
                'name' => '[Board S4] Q31. On a 48-square grid (6×8), how many squares represent 1/3 of the grid, and how many 1/12 pieces (4 squares each) fit inside 1/3?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['16 squares; 4 pieces of 1/12 fit inside 1/3', true],
                    ['12 squares; 3 pieces of 1/12 fit inside 1/3', false],
                    ['24 squares; 6 pieces of 1/12 fit inside 1/3', false],
                    ['8 squares; 2 pieces of 1/12 fit inside 1/3', false],
                ],
                'solution' => "Step 1: 48 ÷ 3 = 16 squares. 16 ÷ 4 = 4 pieces of 1/12.\nAnswer: 16 squares; 4 pieces of 1/12 fit inside 1/3",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S4] Q32. Using the 6×8 grid (48 squares), find the square counts for: (a) 1/8; (b) 1/6; (c) 1/12; (d) 1/3; and (e) 1/2.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 6; (b) 8; (c) 4; (d) 16; (e) 24', true],
                    ['(a) 8; (b) 6; (c) 4; (d) 12; (e) 24', false],
                    ['(a) 6; (b) 8; (c) 12; (d) 16; (e) 24', false],
                    ['(a) 4; (b) 6; (c) 8; (d) 16; (e) 32', false],
                ],
                'solution' => "Step 1: Divide 48 by 8, 6, 12, 3, and 2.\nAnswer: (a) 6; (b) 8; (c) 4; (d) 16; (e) 24",
            ],
            [
                'name' => '[Board S4] Q33. On a day when parathas are cut into 1/4 pieces: Raman ate 7, Radhika 6, Maa 8, Dadiji 10, and Baba 12 pieces. Find how many whole parathas at minimum had to be made for everyone to eat these pieces.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Total eaten = 43/4 = 10 3/4 parathas, so at least 11 parathas were made (with 1/4 left over)', true],
                    ['Total eaten = 40/4 = 10 parathas, so 10 parathas were made', false],
                    ['Total eaten = 43 parathas', false],
                    ['Total eaten = 11 1/4 parathas, so 12 parathas were made', false],
                ],
                'solution' => "Step 1: 7+6+8+10+12 = 43 quarter pieces = 43/4 = 10 3/4 parathas.\nStep 2: Whole parathas made must be at least 11 (44 quarters).\nAnswer: Total eaten = 43/4 = 10 3/4 parathas, so at least 11 parathas were made (with 1/4 left over)",
            ],
            [
                'name' => '[Board S4] Q34. Identify all fractions equal to 1/2 from [2/4, 3/5, 5/7, 7/14, 5/10, 8/16, 5/9, 6/12, 10/20, 6/8], and explain how to test if any fraction equals 1/2.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Equal to 1/2: 2/4, 7/14, 5/10, 8/16, 6/12, 10/20; Test: denominator = 2 × numerator', true],
                    ['Equal to 1/2: 2/4, 3/5, 7/14, 6/8; Test: numerator + 2 = denominator', false],
                    ['Equal to 1/2: 2/4, 5/9, 6/12; Test: numerator is odd', false],
                    ['Equal to 1/2: 3/5, 5/7, 5/9, 6/8; Test: denominator is even', false],
                ],
                'solution' => "Step 1: A fraction is 1/2 when the whole is split into 2 equal halves, i.e., denominator = 2 × numerator.\nAnswer: Equal to 1/2: 2/4, 7/14, 5/10, 8/16, 6/12, 10/20; Test: denominator = 2 × numerator",
            ],
            [
                'name' => '[Board S4] Q35. Explain the three comparison strategies taught in Chapter 2: (1) Same denominator; (2) Same numerator; and (3) Comparing with benchmarks 1/2 and 1, with one example of each.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(1) Larger numerator is bigger (2/3 > 1/3); (2) Smaller denominator is bigger (4/5 > 4/6); (3) Use 1/2 or 1 as reference (5/8 > 1/2 = 3/6; 8/6 > 1 > 7/8)', true],
                    ['(1) Smaller numerator is bigger; (2) Larger denominator is bigger; (3) Always add 1', false],
                    ['(1) Compare denominators only; (2) Compare numerators only; (3) Benchmarks never work', false],
                    ['All fractions are equal if they have different denominators', false],
                ],
                'solution' => "Step 1: Same denominator → compare numerators; Same numerator → smaller denominator means larger pieces; Benchmarks 1/2 and 1 simplify cross-denominator comparisons.\nAnswer: (1) Larger numerator is bigger (2/3 > 1/3); (2) Smaller denominator is bigger (4/5 > 4/6); (3) Use 1/2 or 1 as reference (5/8 > 1/2 = 3/6; 8/6 > 1 > 7/8)",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S4] Q36. Case Study 1 — Chikki & Paratha Comparison (Pages 22–23):\nSevi ate 1/3 of a chikki and Shami ate 2/3 of the same chikki. Later, Sevi ate 4/6 of a paratha and Shami ate 4/5 of an identical paratha.\n(i) Who ate more chikki?\n(ii) Who ate more paratha?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Shami (2/3 > 1/3); (ii) Shami (4/5 > 4/6)', true],
                    ['(i) Sevi; (ii) Shami', false],
                    ['(i) Shami; (ii) Sevi', false],
                    ['(i) Sevi; (ii) Sevi', false],
                ],
                'solution' => "Step 1: 2/3 > 1/3 (same denominator). 4/5 > 4/6 (same numerator).\nAnswer: (i) Shami (2/3 > 1/3); (ii) Shami (4/5 > 4/6)",
            ],
            [
                'name' => "[Board S4] Q37. Case Study 2 — Number Line Jumps (Pages 24 & 26):\nOn a number line, each step from 0 to 1 is divided into halves (1/2) or quarters (1/4).\n(i) How many 1/2 jumps take you from 0 to 5/2?\n(ii) How many 1/4 jumps take you from 0 to 9/4?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 5 jumps; (ii) 9 jumps', true],
                    ['(i) 2 jumps; (ii) 4 jumps', false],
                    ['(i) 3 jumps; (ii) 2 jumps', false],
                    ['(i) 10 jumps; (ii) 18 jumps', false],
                ],
                'solution' => "Step 1: 5/2 is 5 jumps of 1/2; 9/4 is 9 jumps of 1/4.\nAnswer: (i) 5 jumps; (ii) 9 jumps",
            ],
            [
                'name' => "[Board S4] Q38. Case Study 3 — Family Riddle & Fractions (Page 31):\nTwo puzzles appear at the end of Chapter 2: an ant line of 1/4 cm ants and a family relation riddle.\n(i) How many 1/4 cm ants are needed to make a 3 cm line?\n(ii) In \"the only brother of your father’s sister\", who is that person?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 12 ants; (ii) Your father', true],
                    ['(i) 16 ants; (ii) Your uncle', false],
                    ['(i) 4 ants; (ii) Your brother', false],
                    ['(i) 8 ants; (ii) Your cousin', false],
                ],
                'solution' => "Step 1: 3 ÷ (1/4) = 12 ants.\nStep 2: Only brother of father’s sister = father.\nAnswer: (i) 12 ants; (ii) Your father",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Fractions, Board Set-4',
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
