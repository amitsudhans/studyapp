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

class Class5MathsChapter2FractionsBoardSet1Seeder extends Seeder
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
                'name' => '[Board S1] Q1. To compare two fractions of two wholes fairly, what must be true about the two wholes?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['They must be different sizes', false],
                    ['They must be the same', true],
                    ['One must be a circle and the other a square', false],
                    ['Their denominators must be 10', false],
                ],
                'solution' => "Step 1: As stated in Chapter 2, to compare two fractions of two wholes, the wholes from which the fractions are derived must be the same.\nAnswer: They must be the same",
            ],
            [
                'name' => '[Board S1] Q2. How many 1/5 pieces are needed to make 1 whole?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4', false],
                    ['5', true],
                    ['6', false],
                    ['10', false],
                ],
                'solution' => "Step 1: 5 pieces of 1/5 make 5/5 = 1 whole.\nAnswer: 5",
            ],
            [
                'name' => '[Board S1] Q3. Which fraction is equivalent to 1/3?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2/6', true],
                    ['2/5', false],
                    ['3/6', false],
                    ['1/6', false],
                ],
                'solution' => "Step 1: Multiplying numerator and denominator of 1/3 by 2 gives 2/6.\nAnswer: 2/6",
            ],
            [
                'name' => '[Board S1] Q4. How many 1/4 pieces make 1/2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1', false],
                    ['2', true],
                    ['3', false],
                    ['4', false],
                ],
                'solution' => "Step 1: 1/4 + 1/4 = 2/4 = 1/2.\nAnswer: 2",
            ],
            [
                'name' => '[Board S1] Q5. How many 1/12 pieces make 1/3?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', false],
                    ['3', false],
                    ['4', true],
                    ['6', false],
                ],
                'solution' => "Step 1: 4/12 = 1/3, so 4 pieces of 1/12 make 1/3.\nAnswer: 4",
            ],
            [
                'name' => '[Board S1] Q6. Fill in the missing numerator: 2/5 = ___/10.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', false],
                    ['4', true],
                    ['5', false],
                    ['8', false],
                ],
                'solution' => "Step 1: 5 × 2 = 10, so 2 × 2 = 4.\nAnswer: 4",
            ],
            [
                'name' => '[Board S1] Q7. Which pair of fractions is equivalent?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2/3 and 3/4', false],
                    ['3/5 and 6/10', true],
                    ['6/9 and 1/3', false],
                    ['3/4 and 4/3', false],
                ],
                'solution' => "Step 1: 3/5 = (3×2)/(5×2) = 6/10.\nAnswer: 3/5 and 6/10",
            ],
            [
                'name' => '[Board S1] Q8. Sevi ate 1/3 of a chikki and Shami ate 2/3 of the same chikki. Who ate more?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Sevi', false],
                    ['Shami', true],
                    ['Both ate equal amounts', false],
                    ['Cannot be decided', false],
                ],
                'solution' => "Step 1: With same denominator 3, 2/3 > 1/3.\nAnswer: Shami",
            ],
            [
                'name' => '[Board S1] Q9. Which sign correctly compares 4/6 and 4/5?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['>', false],
                    ['<', true],
                    ['=', false],
                    ['None of these', false],
                ],
                'solution' => "Step 1: A 1/6 piece is smaller than a 1/5 piece, so 4/6 < 4/5.\nAnswer: <",
            ],
            [
                'name' => '[Board S1] Q10. Maa took 5 pieces of 1/2 paratha. How many parathas did she eat?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 parathas', false],
                    ['2 1/2 parathas', true],
                    ['3 parathas', false],
                    ['5 parathas', false],
                ],
                'solution' => "Step 1: 5 × (1/2) = 5/2 = 2 + 1/2 = 2 1/2 parathas.\nAnswer: 2 1/2 parathas",
            ],
            [
                'name' => '[Board S1] Q11. Dadiji had 7 pieces of 1/2 paratha. Written as a mixed number, how many parathas did she eat?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 1/2', false],
                    ['3', false],
                    ['3 1/2', true],
                    ['4', false],
                ],
                'solution' => "Step 1: 7/2 = 3 + 1/2 = 3 1/2 parathas.\nAnswer: 3 1/2",
            ],
            [
                'name' => '[Board S1] Q12. Dadaji took 9 pieces of 1/4 paratha. How many parathas did he eat?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', false],
                    ['2 1/4', true],
                    ['2 1/2', false],
                    ['3 1/4', false],
                ],
                'solution' => "Step 1: 9/4 = 2 + 1/4 = 2 1/4 parathas.\nAnswer: 2 1/4",
            ],
            [
                'name' => '[Board S1] Q13. Which of the following fractions is greater than 1 (one whole)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7/9', false],
                    ['2/5', false],
                    ['5/4', true],
                    ['7/11', false],
                ],
                'solution' => "Step 1: A fraction is greater than 1 when its numerator is greater than its denominator. Here 5 > 4.\nAnswer: 5/4",
            ],
            [
                'name' => '[Board S1] Q14. Compare 7/8 and 8/6 using 1 as a reference.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7/8 > 8/6', false],
                    ['7/8 < 8/6', true],
                    ['7/8 = 8/6', false],
                    ['Both equal 1', false],
                ],
                'solution' => "Step 1: 7/8 < 1 and 8/6 > 1, so 7/8 < 8/6.\nAnswer: 7/8 < 8/6",
            ],
            [
                'name' => '[Board S1] Q15. Which of the following fractions is equal to 1/2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3/5', false],
                    ['5/9', false],
                    ['7/14', true],
                    ['6/8', false],
                ],
                'solution' => "Step 1: 7 is half of 14, so 7/14 = 1/2.\nAnswer: 7/14",
            ],
            [
                'name' => '[Board S1] Q16. Which fraction is LESS than 1/2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2/4', false],
                    ['12/15', false],
                    ['11/16', false],
                    ['15/31', true],
                ],
                'solution' => "Step 1: Half of 31 is 15.5, and 15 < 15.5, so 15/31 < 1/2.\nAnswer: 15/31",
            ],
            [
                'name' => '[Board S1] Q17. If the length of 1 ant is 1/4 cm, what is the total length of 16 such ants walking in a line?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 cm', false],
                    ['4 cm', true],
                    ['8 cm', false],
                    ['16 cm', false],
                ],
                'solution' => "Step 1: 16 × (1/4) = 16/4 = 4 cm.\nAnswer: 4 cm",
            ],
            [
                'name' => '[Board S1] Q18. On a number line, how many equal parts is the distance between 0 and 1 divided into to show 1/4?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 equal parts', false],
                    ['3 equal parts', false],
                    ['4 equal parts', true],
                    ['8 equal parts', false],
                ],
                'solution' => "Step 1: The denominator 4 shows 1 whole is divided into 4 equal parts.\nAnswer: 4 equal parts",
            ],
            [
                'name' => '[Board S1] Q19. Assertion (A): 5/8 is greater than 3/6.\nReason (R): 3/6 is equal to 1/2, whereas 5/8 is greater than 1/2 (4/8).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Comparing with 1/2: 3/6 = 1/2 and 5/8 > 4/8 = 1/2, so 5/8 > 3/6.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => '[Board S1] Q20. Assertion (A): 1/3 of a big chocolate can be larger than 1/2 of a small chocolate.\nReason (R): Two fractions can only be compared directly by their values when they come from the same whole.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Different-sized wholes mean 1/3 of a large whole can exceed 1/2 of a small whole.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S1] Q21. Fill in the boxes to make equivalent fractions: (a) 3/4 = ___/16; (b) 4/7 = 8/___.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 12; (b) 14', true],
                    ['(a) 9; (b) 11', false],
                    ['(a) 12; (b) 21', false],
                    ['(a) 16; (b) 14', false],
                ],
                'solution' => "Step 1: 3/4 = (3×4)/(4×4) = 12/16.\nStep 2: 4/7 = (4×2)/(7×2) = 8/14.\nAnswer: (a) 12; (b) 14",
            ],
            [
                'name' => '[Board S1] Q22. How many 1/12 pieces make: (a) 1/2; and (b) 1/4?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 6; (b) 3', true],
                    ['(a) 4; (b) 2', false],
                    ['(a) 6; (b) 4', false],
                    ['(a) 3; (b) 6', false],
                ],
                'solution' => "Step 1: 6/12 = 1/2 and 3/12 = 1/4.\nAnswer: (a) 6; (b) 3",
            ],
            [
                'name' => '[Board S1] Q23. Compare using < or >: (a) 1/4 ___ 3/4; (b) 7/8 ___ 3/8.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) < ; (b) >', true],
                    ['(a) > ; (b) <', false],
                    ['(a) < ; (b) <', false],
                    ['(a) > ; (b) >', false],
                ],
                'solution' => "Step 1: Same denominator: 1 < 3 so 1/4 < 3/4; 7 > 3 so 7/8 > 3/8.\nAnswer: (a) < ; (b) >",
            ],
            [
                'name' => '[Board S1] Q24. Raman’s sister Radhika took 6 pieces of 1/2 paratha. How many whole parathas did she eat?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['3 parathas', true],
                    ['2 1/2 parathas', false],
                    ['3 1/2 parathas', false],
                    ['6 parathas', false],
                ],
                'solution' => "Step 1: 6/2 = 3 whole parathas.\nAnswer: 3 parathas",
            ],
            [
                'name' => '[Board S1] Q25. Compare 15/5 and 16/4 using whole numbers.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['15/5 < 16/4 (since 3 < 4)', true],
                    ['15/5 > 16/4', false],
                    ['15/5 = 16/4', false],
                    ['15/5 < 16/4 (since 5 > 4)', false],
                ],
                'solution' => "Step 1: 15/5 = 3 and 16/4 = 4, so 15/5 < 16/4.\nAnswer: 15/5 < 16/4 (since 3 < 4)",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S1] Q26. Write three fractions equivalent to 1/3 with denominators 24 and 36 included: 1/3 = 2/6 = ___ = ___/24 = ___/36.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['3/9 (or 4/12), 8/24, and 12/36', true],
                    ['3/6, 6/24, and 9/36', false],
                    ['4/9, 8/24, and 10/36', false],
                    ['3/9, 12/24, and 18/36', false],
                ],
                'solution' => "Step 1: 1/3 = 3/9 = 8/24 = 12/36.\nAnswer: 3/9 (or 4/12), 8/24, and 12/36",
            ],
            [
                'name' => '[Board S1] Q27. Find the missing numbers to make equivalent fractions to 2/5: 2/5 = 4/10 = ___/15 = ___/50 = ___/100.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['6/15, 20/50, and 40/100', true],
                    ['6/15, 10/50, and 20/100', false],
                    ['8/15, 20/50, and 40/100', false],
                    ['6/15, 25/50, and 50/100', false],
                ],
                'solution' => "Step 1: 2×3/5×3 = 6/15; 2×10/5×10 = 20/50; 2×20/5×20 = 40/100.\nAnswer: 6/15, 20/50, and 40/100",
            ],
            [
                'name' => '[Board S1] Q28. Compare the following fractions using < or >: (a) 3/8 ___ 3/7; (b) 4/9 ___ 4/10; (c) 7/9 ___ 7/11.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) < ; (b) > ; (c) >', true],
                    ['(a) > ; (b) < ; (c) <', false],
                    ['(a) < ; (b) < ; (c) >', false],
                    ['(a) > ; (b) > ; (c) >', false],
                ],
                'solution' => "Step 1: For equal numerators, a smaller denominator means a larger fraction: 3/8 < 3/7, 4/9 > 4/10, 7/9 > 7/11.\nAnswer: (a) < ; (b) > ; (c) >",
            ],
            [
                'name' => '[Board S1] Q29. Identify which fractions are greater than 1 from the list: 7/9, 5/4, 2/5, 7/3, 13/11, 4/9, 12/5.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['5/4, 7/3, 13/11, 12/5', true],
                    ['7/9, 2/5, 4/9', false],
                    ['5/4, 7/3, 4/9', false],
                    ['7/9, 13/11, 12/5', false],
                ],
                'solution' => "Step 1: Numerator > denominator gives a fraction > 1: 5/4, 7/3, 13/11, 12/5.\nAnswer: 5/4, 7/3, 13/11, 12/5",
            ],
            [
                'name' => '[Board S1] Q30. Compare using 1/2 as a reference: (a) 2/9 ___ 4/7; (b) 11/14 ___ 7/20; (c) 6/7 ___ 4/10.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 2/9 < 4/7; (b) 11/14 > 7/20; (c) 6/7 > 4/10', true],
                    ['(a) 2/9 > 4/7; (b) 11/14 < 7/20; (c) 6/7 > 4/10', false],
                    ['(a) 2/9 < 4/7; (b) 11/14 < 7/20; (c) 6/7 < 4/10', false],
                    ['(a) 2/9 > 4/7; (b) 11/14 > 7/20; (c) 6/7 < 4/10', false],
                ],
                'solution' => "Step 1: 2/9 < 1/2 < 4/7; 11/14 > 1/2 > 7/20; 6/7 > 1/2 > 4/10.\nAnswer: (a) 2/9 < 4/7; (b) 11/14 > 7/20; (c) 6/7 > 4/10",
            ],
            [
                'name' => '[Board S1] Q31. Answer the riddle from the chapter: "If the only brother of your father’s sister had a child, what would be the child’s relationship with you?"',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Yourself or your sibling (brother/sister)', true],
                    ['Your cousin', false],
                    ['Your uncle', false],
                    ['Your nephew', false],
                ],
                'solution' => "Step 1: The only brother of your father’s sister is your father.\nStep 2: Your father’s child is either you or your brother/sister.\nAnswer: Yourself or your sibling (brother/sister)",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S1] Q32. A grid has 48 equal squares (6 rows × 8 columns). Find how many squares represent: (a) 1/8 of the grid; (b) 1/6 of the grid; (c) 1/12 of the grid; and (d) 1/3 of the grid.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 6 squares; (b) 8 squares; (c) 4 squares; (d) 16 squares', true],
                    ['(a) 8 squares; (b) 6 squares; (c) 4 squares; (d) 12 squares', false],
                    ['(a) 6 squares; (b) 8 squares; (c) 12 squares; (d) 16 squares', false],
                    ['(a) 4 squares; (b) 6 squares; (c) 8 squares; (d) 24 squares', false],
                ],
                'solution' => "Step 1: 48 ÷ 8 = 6; 48 ÷ 6 = 8; 48 ÷ 12 = 4; 48 ÷ 3 = 16.\nAnswer: (a) 6 squares; (b) 8 squares; (c) 4 squares; (d) 16 squares",
            ],
            [
                'name' => '[Board S1] Q33. On a day when parathas are cut into 1/4 pieces: Raman ate 7 pieces, Radhika ate 6 pieces, Maa ate 8 pieces, Dadiji ate 10 pieces, and Baba ate 12 pieces. Express each person’s share in parathas and find the total eaten.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Raman 1 3/4, Radhika 1 1/2, Maa 2, Dadiji 2 1/2, Baba 3; Total = 10 3/4 parathas', true],
                    ['Raman 1 1/4, Radhika 1 1/2, Maa 2, Dadiji 2 1/4, Baba 3; Total = 10 parathas', false],
                    ['Raman 7, Radhika 6, Maa 8, Dadiji 10, Baba 12; Total = 43 parathas', false],
                    ['Raman 1 3/4, Radhika 1 1/4, Maa 2, Dadiji 2 1/2, Baba 3; Total = 10 1/2 parathas', false],
                ],
                'solution' => "Step 1: 7/4=1 3/4, 6/4=1 1/2, 8/4=2, 10/4=2 1/2, 12/4=3.\nStep 2: Sum = 43/4 = 10 3/4 parathas.\nAnswer: Raman 1 3/4, Radhika 1 1/2, Maa 2, Dadiji 2 1/2, Baba 3; Total = 10 3/4 parathas",
            ],
            [
                'name' => '[Board S1] Q34. Compare all 6 pairs using 1 as a reference: (a) 8/7 ___ 9/15; (b) 13/20 ___ 17/15; (c) 7/6 ___ 8/8; (d) 6/6 ___ 19/12; (e) 12/9 ___ 4/5; (f) 15/5 ___ 16/4.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) > ; (b) < ; (c) > ; (d) < ; (e) > ; (f) <', true],
                    ['(a) < ; (b) > ; (c) > ; (d) < ; (e) > ; (f) <', false],
                    ['(a) > ; (b) < ; (c) < ; (d) > ; (e) > ; (f) <', false],
                    ['(a) > ; (b) < ; (c) > ; (d) < ; (e) < ; (f) >', false],
                ],
                'solution' => "Step 1: (a) >1 vs <1; (b) <1 vs >1; (c) >1 vs =1; (d) =1 vs >1; (e) >1 vs <1; (f) 3 vs 4.\nAnswer: (a) > ; (b) < ; (c) > ; (d) < ; (e) > ; (f) <",
            ],
            [
                'name' => '[Board S1] Q35. From the list [3/9, 2/4, 12/15, 8/15, 11/12, 3/15, 4/8, 1/3, 7/11, 11/16, 15/31, 6/18], identify: (i) fractions equal to 1/2; and (ii) fractions less than 1/2.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) 2/4, 4/8; (ii) 3/9, 3/15, 1/3, 15/31, 6/18', true],
                    ['(i) 2/4, 4/8, 3/9; (ii) 12/15, 8/15, 1/3', false],
                    ['(i) 2/4, 8/15; (ii) 3/9, 11/16, 6/18', false],
                    ['(i) 4/8, 11/12; (ii) 3/9, 3/15, 7/11', false],
                ],
                'solution' => "Step 1: Numerator = half of denominator → 2/4, 4/8.\nStep 2: Numerator < half of denominator → 3/9, 3/15, 1/3, 15/31, 6/18.\nAnswer: (i) 2/4, 4/8; (ii) 3/9, 3/15, 1/3, 15/31, 6/18",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S1] Q36. Case Study 1 — Tamanna’s Chocolates (Page 17):\nTamanna has a small chocolate (2×2 = 4 squares) and a big chocolate (3×4 = 12 squares).\n(i) How many squares make 1/2 of the small chocolate vs 1/3 of the big chocolate?\n(ii) Why is 1/3 of the big chocolate larger than 1/2 of the small chocolate here?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 2 squares vs 4 squares; (ii) Because the two chocolates (wholes) are of different sizes', true],
                    ['(i) 4 squares vs 2 squares; (ii) Because 1/3 > 1/2 always', false],
                    ['(i) 2 squares vs 3 squares; (ii) Because 12 is odd', false],
                    ['(i) 1 square vs 4 squares; (ii) Wholes do not matter', false],
                ],
                'solution' => "Step 1: 1/2 of 4 = 2 squares; 1/3 of 12 = 4 squares.\nStep 2: Different-sized wholes.\nAnswer: (i) 2 squares vs 4 squares; (ii) Because the two chocolates (wholes) are of different sizes",
            ],
            [
                'name' => "[Board S1] Q37. Case Study 2 — Pizza Sharing (Pages 27–28):\nRaman’s family of 6 ordered 2 pizzas and cut each into 3 equal slices (1/3 each). Dadiji and Dadaji gave their slices to Raman; Maa and Baba gave theirs to Radhika. Later, Raman gave 1 slice to Radhika.\n(i) How much pizza did Raman have before giving 1 slice?\n(ii) How much pizza does Radhika have at the end?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 3/3 = 1 whole pizza; (ii) 4/3 = 1 1/3 pizzas', true],
                    ['(i) 2/3 pizza; (ii) 1 whole pizza', false],
                    ['(i) 1 whole pizza; (ii) 2/3 pizza', false],
                    ['(i) 4/3 pizza; (ii) 1 whole pizza', false],
                ],
                'solution' => "Step 1: 3 slices of 1/3 = 3/3 = 1.\nStep 2: Radhika gets 3/3 + 1/3 = 4/3 = 1 1/3.\nAnswer: (i) 3/3 = 1 whole pizza; (ii) 4/3 = 1 1/3 pizzas",
            ],
            [
                'name' => "[Board S1] Q38. Case Study 3 — Fraction Kit Combinations (Page 20):\nGurpreet uses fraction pieces from his kit to make 1 whole.\n(i) How many 1/6 pieces and 1/12 pieces can make a whole (if using two 1/6 pieces plus 1/12 pieces)?\n(ii) If he uses one 1/2 piece and one 1/4 piece, how many 1/12 pieces are still needed to complete 1 whole?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Two 1/6 pieces and eight 1/12 pieces; (ii) Three 1/12 pieces', true],
                    ['(i) Two 1/6 pieces and four 1/12 pieces; (ii) Two 1/12 pieces', false],
                    ['(i) Three 1/6 pieces and three 1/12 pieces; (ii) Six 1/12 pieces', false],
                    ['(i) One 1/6 piece and six 1/12 pieces; (ii) Four 1/12 pieces', false],
                ],
                'solution' => "Step 1: 2/6 + 8/12 = 4/12 + 8/12 = 12/12 = 1.\nStep 2: 1/2 + 1/4 = 6/12 + 3/12 = 9/12, leaving 3/12 (three 1/12 pieces).\nAnswer: (i) Two 1/6 pieces and eight 1/12 pieces; (ii) Three 1/12 pieces",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Fractions, Board Set-1',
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
