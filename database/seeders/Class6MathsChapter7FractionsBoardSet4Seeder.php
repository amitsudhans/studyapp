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

class Class6MathsChapter7FractionsBoardSet4Seeder extends Seeder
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
            ['name' => 'Chapter 7: Fractions', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => '[Board S4] Q1. When 1 roti is divided equally among 4 children, each child gets:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/4 roti', true],
                    ['1/2 roti', false],
                    ['4 rotis', false],
                    ['3/4 roti', false],
                ],
                'solution' => "Step 1: 1 roti ÷ 4 children = 1/4 roti each.\nAnswer: 1/4 roti",
            ],
            [
                'name' => '[Board S4] Q2. Fractions with 1 in the numerator, such as 1/2, 1/3, 1/4, 1/5, are called:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Fractional units (or unit fractions)', true],
                    ['Mixed fractions', false],
                    ['Improper fractions', false],
                    ['Whole numbers', false],
                ],
                'solution' => "Step 1: When 1 unit is divided into equal parts, each part is a fractional unit (unit fraction).\nAnswer: Fractional units (or unit fractions)",
            ],
            [
                'name' => '[Board S4] Q3. Reading 3/4 as "3 times 1/4" helps us see that:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['The fractional unit is 1/4 and there are 3 such units', true],
                    ['The fractional unit is 3 and there are 4 such units', false],
                    ['3 is the denominator and 4 is the numerator', false],
                    ['It is greater than 1', false],
                ],
                'solution' => "Step 1: 3/4 = 3 × (1/4), showing 3 copies of the fractional unit 1/4.\nAnswer: The fractional unit is 1/4 and there are 3 such units",
            ],
            [
                'name' => '[Board S4] Q4. On page 155, a chikki piece (g) is 1/24 of the whole chikki. How many such pieces make 1 whole chikki?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['24 pieces', true],
                    ['12 pieces', false],
                    ['8 pieces', false],
                    ['6 pieces', false],
                ],
                'solution' => "Step 1: 24 × (1/24) = 24/24 = 1 whole chikki.\nAnswer: 24 pieces",
            ],
            [
                'name' => '[Board S4] Q5. On a number line divided into 5 equal parts per unit, what fraction is 2 parts from 0?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2/5', true],
                    ['1/5', false],
                    ['3/5', false],
                    ['5/2', false],
                ],
                'solution' => "Step 1: 2 parts of 1/5 = 2/5.\nAnswer: 2/5",
            ],
            [
                'name' => '[Board S4] Q6. Which of the following fractions is LESS than 1 unit?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4/5', true],
                    ['3/2', false],
                    ['6/5', false],
                    ['9/4', false],
                ],
                'solution' => "Step 1: Fractions less than 1 have numerator < denominator, which holds for 4/5.\nAnswer: 4/5",
            ],
            [
                'name' => '[Board S4] Q7. How many whole units are in 9/4?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 whole units', true],
                    ['1 whole unit', false],
                    ['3 whole units', false],
                    ['4 whole units', false],
                ],
                'solution' => "Step 1: 9/4 = 2 + 1/4, so 2 whole units.\nAnswer: 2 whole units",
            ],
            [
                'name' => '[Board S4] Q8. Write 19/6 as a mixed fraction.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3 1/6', true],
                    ['2 7/6', false],
                    ['3 2/6', false],
                    ['4 1/6', false],
                ],
                'solution' => "Step 1: 19 ÷ 6 = 3 remainder 1 ⇒ 3 1/6.\nAnswer: 3 1/6",
            ],
            [
                'name' => '[Board S4] Q9. Convert 3 1/6 into a regular fraction.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['19/6', true],
                    ['18/6', false],
                    ['10/6', false],
                    ['13/6', false],
                ],
                'solution' => "Step 1: (3 × 6 + 1)/6 = 19/6.\nAnswer: 19/6",
            ],
            [
                'name' => '[Board S4] Q10. Are 2/3 and 4/6 equivalent fractions?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Yes, because both represent the exact same length/share', true],
                    ['No, because 4 > 2 and 6 > 3', false],
                    ['No, because 4/6 is larger', false],
                    ['Only when denominators are added', false],
                ],
                'solution' => "Step 1: (2×2)/(3×2) = 4/6, so they represent the same share.\nAnswer: Yes, because both represent the exact same length/share",
            ],
            [
                'name' => '[Board S4] Q11. Express 17/51 in lowest terms.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/3', true],
                    ['1/4', false],
                    ['3/17', false],
                    ['17/51', false],
                ],
                'solution' => "Step 1: 51 = 17 × 3, so dividing by 17 gives 1/3.\nAnswer: 1/3",
            ],
            [
                'name' => '[Board S4] Q12. Compare 7/10 and 9/14.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7/10 > 9/14', true],
                    ['7/10 < 9/14', false],
                    ['7/10 = 9/14', false],
                    ['Cannot be compared', false],
                ],
                'solution' => "Step 1: Common denominator 70: 7/10 = 49/70, 9/14 = 45/70.\nStep 2: 49/70 > 45/70.\nAnswer: 7/10 > 9/14",
            ],
            [
                'name' => '[Board S4] Q13. Which is greater: 1/2 or 5/8?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5/8', true],
                    ['1/2', false],
                    ['Both are equal', false],
                    ['Cannot be determined', false],
                ],
                'solution' => "Step 1: 1/2 = 4/8, and 4/8 < 5/8.\nAnswer: 5/8",
            ],
            [
                'name' => '[Board S4] Q14. Find 2/3 + 5/6 in lowest terms.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3/2 (1 1/2)', true],
                    ['7/9', false],
                    ['7/6', false],
                    ['5/3', false],
                ],
                'solution' => "Step 1: 4/6 + 5/6 = 9/6 = 3/2.\nAnswer: 3/2 (1 1/2)",
            ],
            [
                'name' => '[Board S4] Q15. Find 2/5 − 4/15.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2/15', true],
                    ['2/10', false],
                    ['6/15', false],
                    ['1/15', false],
                ],
                'solution' => "Step 1: 2/5 = 6/15; 6/15 − 4/15 = 2/15.\nAnswer: 2/15",
            ],
            [
                'name' => '[Board S4] Q16. Find 10/27 − 1/27 in lowest terms.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/3', true],
                    ['9/27', false],
                    ['1/9', false],
                    ['11/27', false],
                ],
                'solution' => "Step 1: 10/27 − 1/27 = 9/27 = 1/3.\nAnswer: 1/3",
            ],
            [
                'name' => '[Board S4] Q17. Which ancient Indian treatise shows that rules for operations with fractions were known even in Vedic times?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Sulba-sutras', true],
                    ['Elements', false],
                    ['Arthashastra', false],
                    ['Principia', false],
                ],
                'solution' => "Step 1: The Sulba-sutras show that Indians discovered rules for fraction operations during Vedic times.\nAnswer: Sulba-sutras",
            ],
            [
                'name' => '[Board S4] Q18. How many solutions exist for writing 1 as the sum of FOUR different fractional units (unit fractions)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6 solutions', true],
                    ['1 solution', false],
                    ['0 solutions', false],
                    ['2 solutions', false],
                ],
                'solution' => "Step 1: As noted on page 185, there are 6 solutions for 4 different unit fractions adding up to 1.\nAnswer: 6 solutions",
            ],
            [
                'name' => "[Board S4] Q19. Assertion (A): 3/6, 4/8, and 5/10 are equivalent fractions.\nReason (R): Each of them simplifies to 1/2 and covers the same length on the fraction wall.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 3/6 = 4/8 = 5/10 = 1/2.\nAnswer: Both A and R are true, and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S4] Q20. Assertion (A): To add 2/3 and 1/5, we can directly add numerators and denominators to get 3/8.\nReason (R): Fractions with different denominators must first be converted to equivalent fractions with a common denominator.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'solution' => "Step 1: Adding numerators and denominators directly gives 3/8 which is incorrect (2/3 + 1/5 = 13/15), so A is false and R is true.\nAnswer: A is false, but R is true",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S4] Q21. Write 9/5 and 47/9 as mixed fractions.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['1 4/5 and 5 2/9', true],
                    ['1 3/5 and 5 3/9', false],
                    ['2 1/5 and 4 11/9', false],
                    ['1 4/5 and 6 2/9', false],
                ],
                'solution' => "Step 1: 9/5 = 1 4/5; 47/9 = 5 2/9.\nAnswer: 1 4/5 and 5 2/9",
            ],
            [
                'name' => '[Board S4] Q22. Convert 7 2/3 and 9 4/9 into regular fractions.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['23/3 and 85/9', true],
                    ['21/3 and 81/9', false],
                    ['23/3 and 40/9', false],
                    ['14/3 and 85/9', false],
                ],
                'solution' => "Step 1: 7 2/3 = 23/3; 9 4/9 = 85/9.\nAnswer: 23/3 and 85/9",
            ],
            [
                'name' => '[Board S4] Q23. Find the missing number: 4 kg of potatoes divided equally in 3 bags is the same as 12 kg divided equally in ___ bags (4/3 = 12/?).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['9 bags', true],
                    ['6 bags', false],
                    ['12 bags', false],
                    ['15 bags', false],
                ],
                'solution' => "Step 1: 4 × 3 = 12, so 3 × 3 = 9 bags.\nAnswer: 9 bags",
            ],
            [
                'name' => '[Board S4] Q24. Subtract: (a) 2/3 − 1/2 and (b) 8/15 − 3/15.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 1/6, (b) 1/3', true],
                    ['(a) 1/6, (b) 5/15', false],
                    ['(a) 1/3, (b) 1/5', false],
                    ['(a) 1/12, (b) 1/3', false],
                ],
                'solution' => "Step 1: 2/3 − 1/2 = 4/6 − 3/6 = 1/6.\nStep 2: 8/15 − 3/15 = 5/15 = 1/3.\nAnswer: (a) 1/6, (b) 1/3",
            ],
            [
                'name' => '[Board S4] Q25. Compare 4/9 and 3/7 by converting to a common denominator.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['4/9 > 3/7 (28/63 > 27/63)', true],
                    ['4/9 < 3/7 (28/63 < 27/63)', false],
                    ['4/9 = 3/7', false],
                    ['4/9 > 3/7 (24/63 > 21/63)', false],
                ],
                'solution' => "Step 1: 4/9 = 28/63; 3/7 = 27/63.\nStep 2: 28/63 > 27/63.\nAnswer: 4/9 > 3/7 (28/63 > 27/63)",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S4] Q26. Create a table for 1/4 from 1 time quarter to 4 times quarter, and also write 5 times 1/4 and 9 times 1/4 as improper and mixed fractions.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1/4, 2/4, 3/4, 4/4(=1); 5×1/4 = 5/4 (1 1/4); 9×1/4 = 9/4 (2 1/4)', true],
                    ['1/4, 2/4, 3/4, 4/4; 5×1/4 = 4/5; 9×1/4 = 4/9', false],
                    ['1/4, 1/2, 3/4, 1; 5×1/4 = 1 1/2; 9×1/4 = 2 1/2', false],
                    ['1/4, 2/8, 3/12, 4/16; 5×1/4 = 5/20', false],
                ],
                'solution' => "Step 1: 1/4, 2/4, 3/4, 4/4 = 1.\nStep 2: 5 × 1/4 = 5/4 = 1 1/4; 9 × 1/4 = 9/4 = 2 1/4.\nAnswer: 1/4, 2/4, 3/4, 4/4(=1); 5×1/4 = 5/4 (1 1/4); 9×1/4 = 9/4 (2 1/4)",
            ],
            [
                'name' => '[Board S4] Q27. Find equivalent fractions with the same denominator for: (a) 3/4 and 3/5, (b) 8/3 and 11/4, (c) 9/4 and 5/2.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 15/20 & 12/20; (b) 32/12 & 33/12; (c) 9/4 & 10/4', true],
                    ['(a) 12/20 & 15/20; (b) 24/12 & 33/12; (c) 9/4 & 8/4', false],
                    ['(a) 15/20 & 12/20; (b) 32/12 & 44/12; (c) 18/8 & 10/8', false],
                    ['(a) 3/20 & 3/20; (b) 8/12 & 11/12; (c) 9/4 & 5/4', false],
                ],
                'solution' => "Step 1: (a) 15/20, 12/20; (b) 32/12, 33/12; (c) 9/4, 10/4.\nAnswer: (a) 15/20 & 12/20; (b) 32/12 & 33/12; (c) 9/4 & 10/4",
            ],
            [
                'name' => '[Board S4] Q28. Express in lowest terms: (a) 16/20, (b) 36/60, (c) 525/112.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 4/5, (b) 3/5, (c) 75/16', true],
                    ['(a) 8/10, (b) 9/15, (c) 75/16', false],
                    ['(a) 4/5, (b) 6/10, (c) 25/8', false],
                    ['(a) 2/5, (b) 3/5, (c) 75/32', false],
                ],
                'solution' => "Step 1: 16/20 = 4/5 (÷4); 36/60 = 3/5 (÷12); 525/112 = 75/16 (÷7).\nAnswer: (a) 4/5, (b) 3/5, (c) 75/16",
            ],
            [
                'name' => '[Board S4] Q29. Add using Brahmagupta’s method: (a) 2/3 + 4/5, (b) 4/5 + 2/3, (c) 8/3 + 2/7.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 22/15, (b) 22/15, (c) 62/21', true],
                    ['(a) 6/8, (b) 6/8, (c) 10/10', false],
                    ['(a) 22/15, (b) 18/15, (c) 60/21', false],
                    ['(a) 14/15, (b) 14/15, (c) 62/21', false],
                ],
                'solution' => "Step 1: 2/3 + 4/5 = 10/15 + 12/15 = 22/15 (same for 4/5 + 2/3).\nStep 2: 8/3 + 2/7 = 56/21 + 6/21 = 62/21.\nAnswer: (a) 22/15, (b) 22/15, (c) 62/21",
            ],
            [
                'name' => '[Board S4] Q30. Write 19/24, 5/6, and 7/12 in ascending order, and find the difference between the largest and smallest of these three fractions.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['7/12 < 19/24 < 5/6; Difference = 1/4 (6/24)', true],
                    ['19/24 < 7/12 < 5/6; Difference = 1/6', false],
                    ['7/12 < 5/6 < 19/24; Difference = 1/12', false],
                    ['5/6 < 19/24 < 7/12; Difference = 1/4', false],
                ],
                'solution' => "Step 1: 14/24 < 19/24 < 20/24 ⇒ 7/12 < 19/24 < 5/6.\nStep 2: 20/24 − 14/24 = 6/24 = 1/4.\nAnswer: 7/12 < 19/24 < 5/6; Difference = 1/4 (6/24)",
            ],
            [
                'name' => '[Board S4] Q31. On page 155, chikki piece (a) is 1/12, (b) is 1/4, and (h) is 1/24. Find the total fraction of a whole chikki formed by (a) + (b) + (h).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['9/24 = 3/8', true],
                    ['3/40', false],
                    ['1/3', false],
                    ['7/24', false],
                ],
                'solution' => "Step 1: 1/12 + 1/4 + 1/24 = 2/24 + 6/24 + 1/24 = 9/24 = 3/8.\nAnswer: 9/24 = 3/8",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S4] Q32. Compare the two sharing situations (page 169): (i) 1 chikki divided between 2 children vs 5 chikkis among 8 children; (ii) 1 chikki between 2 children vs 4 chikkis among 7 children. State which group gets more in each case with justification.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) 5/8 > 1/2 (= 4/8), so 5 chikkis among 8 gets more; (ii) 4/7 > 4/8 (= 1/2), so 4 chikkis among 7 gets more', true],
                    ['(i) 1/2 > 5/8; (ii) 1/2 > 4/7', false],
                    ['(i) 5/8 > 1/2; (ii) 1/2 > 4/7', false],
                    ['Both groups get equal shares in both cases', false],
                ],
                'solution' => "Step 1: 1/2 = 4/8 < 5/8.\nStep 2: 4/7 > 4/8 = 1/2 (fewer children sharing 4 chikkis).\nAnswer: (i) 5/8 > 1/2 (= 4/8), so 5 chikkis among 8 gets more; (ii) 4/7 > 4/8 (= 1/2), so 4 chikkis among 7 gets more",
            ],
            [
                'name' => '[Board S4] Q33. Add using Brahmagupta’s method: (a) 3/4 + 1/3 + 1/5, (b) 2/3 + 4/5 + 3/7, and (c) 9/2 + 5/4 + 7/6.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 77/60; (b) 199/105; (c) 83/12', true],
                    ['(a) 73/60; (b) 199/105; (c) 81/12', false],
                    ['(a) 77/60; (b) 189/105; (c) 83/12', false],
                    ['(a) 5/12; (b) 9/15; (c) 21/12', false],
                ],
                'solution' => "Step 1: (a) 45/60+20/60+12/60 = 77/60.\nStep 2: (b) 70/105+84/105+45/105 = 199/105.\nStep 3: (c) 54/12+15/12+14/12 = 83/12.\nAnswer: (a) 77/60; (b) 199/105; (c) 83/12",
            ],
            [
                'name' => '[Board S4] Q34. Write the fractions 25/16, 7/8, 13/4, and 17/32 in descending order, and also subtract the smallest from the largest.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['13/4 > 25/16 > 7/8 > 17/32; Difference = 87/32 (2 23/32)', true],
                    ['13/4 > 7/8 > 25/16 > 17/32; Difference = 87/32', false],
                    ['13/4 > 25/16 > 7/8 > 17/32; Difference = 4/28', false],
                    ['25/16 > 13/4 > 7/8 > 17/32; Difference = 33/32', false],
                ],
                'solution' => "Step 1: 104/32 > 50/32 > 28/32 > 17/32.\nStep 2: 104/32 − 17/32 = 87/32 = 2 23/32.\nAnswer: 13/4 > 25/16 > 7/8 > 17/32; Difference = 87/32 (2 23/32)",
            ],
            [
                'name' => '[Board S4] Q35. Solve all three: (a) Subtract 13/4 from 10/3, (b) Subtract 18/5 from 23/3, and (c) Subtract 29/7 from 45/7.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 1/12; (b) 61/15; (c) 16/7', true],
                    ['(a) 3/12; (b) 5/2; (c) 16/7', false],
                    ['(a) 1/12; (b) 61/15; (c) 74/7', false],
                    ['(a) 1/7; (b) 59/15; (c) 15/7', false],
                ],
                'solution' => "Step 1: (a) 40/12 − 39/12 = 1/12.\nStep 2: (b) 115/15 − 54/15 = 61/15.\nStep 3: (c) 45/7 − 29/7 = 16/7.\nAnswer: (a) 1/12; (b) 61/15; (c) 16/7",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S4] Q36. Case Study 1 — Lace for a Tablecloth (Page 179, Q3):\nGeeta bought 2/5 m of lace and Shamim bought 3/4 m of the same lace to border a tablecloth of perimeter 1 m.\n(i) Convert 2/5 and 3/4 to a common denominator 20.\n(ii) Will the combined lace cover the 1 m border completely?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 8/20 m and 15/20 m (total 23/20 m); (ii) Yes, 1 3/20 m > 1 m', true],
                    ['(i) 4/20 m and 15/20 m (total 19/20 m); (ii) No, 1/20 m short', false],
                    ['(i) 8/20 m and 12/20 m (total 20/20 m); (ii) Yes, exact fit', false],
                    ['(i) 10/20 m and 15/20 m; (ii) Yes', false],
                ],
                'solution' => "Step 1: 2/5 = 8/20, 3/4 = 15/20, sum = 23/20 = 1 3/20 m.\nStep 2: 1 3/20 m > 1 m, so yes.\nAnswer: (i) 8/20 m and 15/20 m (total 23/20 m); (ii) Yes, 1 3/20 m > 1 m",
            ],
            [
                'name' => "[Board S4] Q37. Case Study 2 — Number Line Fractions (Page 160):\nA student marks 1/10, 3/10, and 4/5 on a number line from 0 to 1.\n(i) Write 4/5 as an equivalent fraction with denominator 10.\n(ii) Arrange 1/10, 3/10, and 4/5 in order from left to right on the number line.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 8/10; (ii) 1/10 < 3/10 < 4/5', true],
                    ['(i) 4/10; (ii) 1/10 < 3/10 < 4/5', false],
                    ['(i) 8/10; (ii) 4/5 < 3/10 < 1/10', false],
                    ['(i) 5/10; (ii) 1/10 < 4/5 < 3/10', false],
                ],
                'solution' => "Step 1: 4/5 = (4×2)/(5×2) = 8/10.\nStep 2: 1/10 < 3/10 < 8/10 (= 4/5).\nAnswer: (i) 8/10; (ii) 1/10 < 3/10 < 4/5",
            ],
            [
                'name' => "[Board S4] Q38. Case Study 3 — Mixed Fractions & Improper Fractions (Page 163):\nJaya converts 3 3/4 into an improper fraction by writing 3 = 1 + 1 + 1 and replacing each 1 with 4/4.\n(i) How many fourths are in 3 whole units?\n(ii) What improper fraction does 3 3/4 equal?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 12 fourths (12/4); (ii) 15/4', true],
                    ['(i) 9 fourths (9/4); (ii) 12/4', false],
                    ['(i) 4 fourths; (ii) 7/4', false],
                    ['(i) 12 fourths; (ii) 13/4', false],
                ],
                'solution' => "Step 1: Each 1 = 4/4, so 3 wholes = 3 × 4 = 12 fourths.\nStep 2: 12/4 + 3/4 = 15/4.\nAnswer: (i) 12 fourths (12/4); (ii) 15/4",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Fractions, Board Set-4',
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
