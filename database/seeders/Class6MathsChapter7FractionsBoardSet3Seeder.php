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

class Class6MathsChapter7FractionsBoardSet3Seeder extends Seeder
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
                'name' => '[Board S3] Q1. Which fractional unit is the largest among 1/3, 1/5, 1/6, and 1/8?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/3', true],
                    ['1/5', false],
                    ['1/6', false],
                    ['1/8', false],
                ],
                'solution' => "Step 1: Fewer equal parts means a larger share, so 1/3 is the largest.\nAnswer: 1/3",
            ],
            [
                'name' => '[Board S3] Q2. If 1 whole unit is divided into 5 equal parts, what is the length of 4 such parts?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4/5', true],
                    ['1/5', false],
                    ['5/4', false],
                    ['4/10', false],
                ],
                'solution' => "Step 1: 4 × 1/5 = 4/5.\nAnswer: 4/5",
            ],
            [
                'name' => '[Board S3] Q3. On a chikki divided into 6 equal parts in two different shapes (rectangle vs triangle), are the two 1/6 pieces of the same size (area)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Yes, both have the same size (1/6 of the whole)', true],
                    ['No, triangles are always smaller', false],
                    ['No, rectangles are always smaller', false],
                    ['Only if cut horizontally', false],
                ],
                'solution' => "Step 1: Equal division of the same whole chikki into 6 equal parts gives pieces of equal size.\nAnswer: Yes, both have the same size (1/6 of the whole)",
            ],
            [
                'name' => '[Board S3] Q4. What fraction of a whole chikki is 5 times 1/4 of a roti?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5/4 (or 1 1/4)', true],
                    ['4/5', false],
                    ['1/20', false],
                    ['5/16', false],
                ],
                'solution' => "Step 1: 1/4 + 1/4 + 1/4 + 1/4 + 1/4 = 5/4 = 1 1/4.\nAnswer: 5/4 (or 1 1/4)",
            ],
            [
                'name' => '[Board S3] Q5. On a number line, 1 unit is divided into 2 equal parts. The black bar extends one half-unit past 1. What fraction does it represent?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3/2', true],
                    ['1/2', false],
                    ['2/3', false],
                    ['4/2', false],
                ],
                'solution' => "Step 1: 1 + 1/2 = 3/2.\nAnswer: 3/2",
            ],
            [
                'name' => '[Board S3] Q6. How many whole units are in 11/5?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 whole units', true],
                    ['1 whole unit', false],
                    ['3 whole units', false],
                    ['5 whole units', false],
                ],
                'solution' => "Step 1: 11/5 = 2 + 1/5, so it has 2 whole units.\nAnswer: 2 whole units",
            ],
            [
                'name' => '[Board S3] Q7. Write 9/5 as a mixed fraction.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 4/5', true],
                    ['2 1/5', false],
                    ['1 3/5', false],
                    ['4 1/5', false],
                ],
                'solution' => "Step 1: 9 ÷ 5 = 1 remainder 4 ⇒ 1 4/5.\nAnswer: 1 4/5",
            ],
            [
                'name' => '[Board S3] Q8. Convert 3 9/10 into a regular fraction.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['39/10', true],
                    ['29/10', false],
                    ['30/10', false],
                    ['19/10', false],
                ],
                'solution' => "Step 1: (3 × 10 + 9)/10 = 39/10.\nAnswer: 39/10",
            ],
            [
                'name' => '[Board S3] Q9. How many pieces of length 1/6 make a length of 1/3?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 pieces', true],
                    ['3 pieces', false],
                    ['4 pieces', false],
                    ['6 pieces', false],
                ],
                'solution' => "Step 1: 1/3 = 2/6 = 2 × (1/6).\nAnswer: 2 pieces",
            ],
            [
                'name' => '[Board S3] Q10. Which pair of fractions has the SAME fractional unit (same denominator) and is equivalent to 3/4 and 3/5?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['15/20 and 12/20', true],
                    ['12/20 and 15/20', false],
                    ['6/8 and 6/10', false],
                    ['9/12 and 9/15', false],
                ],
                'solution' => "Step 1: 3/4 = 15/20 and 3/5 = 12/20.\nAnswer: 15/20 and 12/20",
            ],
            [
                'name' => '[Board S3] Q11. What is the lowest form of 64/144?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4/9', true],
                    ['8/18', false],
                    ['16/36', false],
                    ['2/9', false],
                ],
                'solution' => "Step 1: Divide numerator and denominator by 16: 64÷16 = 4, 144÷16 = 9.\nAnswer: 4/9",
            ],
            [
                'name' => '[Board S3] Q12. Which is greater: 9/4 or 5/2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5/2', true],
                    ['9/4', false],
                    ['Both are equal', false],
                    ['Cannot be compared', false],
                ],
                'solution' => "Step 1: 5/2 = 10/4, and 10/4 > 9/4.\nAnswer: 5/2",
            ],
            [
                'name' => '[Board S3] Q13. Find 1/6 + 1/3 in lowest terms.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/2', true],
                    ['2/9', false],
                    ['3/6', false],
                    ['1/3', false],
                ],
                'solution' => "Step 1: 1/6 + 2/6 = 3/6 = 1/2.\nAnswer: 1/2",
            ],
            [
                'name' => '[Board S3] Q14. Find 2/7 + 5/7 + 6/7.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['13/7', true],
                    ['13/21', false],
                    ['11/7', false],
                    ['12/7', false],
                ],
                'solution' => "Step 1: (2 + 5 + 6)/7 = 13/7.\nAnswer: 13/7",
            ],
            [
                'name' => '[Board S3] Q15. Find 8/15 − 3/15 in lowest terms.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/3', true],
                    ['5/15', false],
                    ['1/5', false],
                    ['11/15', false],
                ],
                'solution' => "Step 1: 8/15 − 3/15 = 5/15 = 1/3.\nAnswer: 1/3",
            ],
            [
                'name' => '[Board S3] Q16. Compare 4/5 and 2/3 when added: 4/5 + 2/3 = ?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['22/15', true],
                    ['6/8', false],
                    ['14/15', false],
                    ['2/15', false],
                ],
                'solution' => "Step 1: 12/15 + 10/15 = 22/15.\nAnswer: 22/15",
            ],
            [
                'name' => '[Board S3] Q17. In the Bakshali manuscript (c. 300 CE), fractions were written:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['With one number above the other, very similar to today (without the bar)', true],
                    ['Only as decimals', false],
                    ['Only as words in Greek', false],
                    ['With denominator on top', false],
                ],
                'solution' => "Step 1: The Bakshali manuscript wrote fractions with numerator above denominator, without the horizontal bar later added by Al-Hassar.\nAnswer: With one number above the other, very similar to today (without the bar)",
            ],
            [
                'name' => '[Board S3] Q18. If 7 rotis are divided equally among 5 children, which is an equivalent sharing?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['14 rotis divided among 10 children', true],
                    ['14 rotis divided among 5 children', false],
                    ['7 rotis divided among 10 children', false],
                    ['21 rotis divided among 10 children', false],
                ],
                'solution' => "Step 1: 7/5 = (7×2)/(5×2) = 14/10.\nAnswer: 14 rotis divided among 10 children",
            ],
            [
                'name' => "[Board S3] Q19. Assertion (A): 1/5 < 2/5 and 3/7 < 4/7.\nReason (R): When the number of children (denominator) is the same, increasing the number of units shared (numerator) gives a larger share.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Same denominator means equal fractional units, so more units (larger numerator) means a larger fraction.\nAnswer: Both A and R are true, and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S3] Q20. Assertion (A): 126/147 is already in its lowest terms.\nReason (R): 21 is a common factor of both 126 and 147.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'solution' => "Step 1: 126 = 6 × 21 and 147 = 7 × 21, so 126/147 = 6/7 (not in lowest terms). Thus A is false and R is true.\nAnswer: A is false, but R is true",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S3] Q21. Write 12/11 and 9/2 as mixed fractions.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['1 1/11 and 4 1/2', true],
                    ['1 2/11 and 4 1/2', false],
                    ['2 1/11 and 3 1/2', false],
                    ['1 1/11 and 5 1/2', false],
                ],
                'solution' => "Step 1: 12/11 = 1 1/11; 9/2 = 4 1/2.\nAnswer: 1 1/11 and 4 1/2",
            ],
            [
                'name' => '[Board S3] Q22. Convert 3 1/4 and 3 1/6 into regular fractions.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['13/4 and 19/6', true],
                    ['12/4 and 18/6', false],
                    ['15/4 and 19/6', false],
                    ['13/4 and 17/6', false],
                ],
                'solution' => "Step 1: 3 1/4 = 13/4; 3 1/6 = 19/6.\nAnswer: 13/4 and 19/6",
            ],
            [
                'name' => '[Board S3] Q23. Write four equivalent fractions for 4/6.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['2/3, 6/9, 8/12, 10/15', true],
                    ['1/3, 6/9, 8/12, 12/15', false],
                    ['2/3, 4/9, 8/12, 10/15', false],
                    ['2/3, 6/9, 8/10, 10/15', false],
                ],
                'solution' => "Step 1: 4/6 = 2/3 = 6/9 = 8/12 = 10/15.\nAnswer: 2/3, 6/9, 8/12, 10/15",
            ],
            [
                'name' => '[Board S3] Q24. Find 3/5 + 5/8 using Brahmagupta’s method.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['49/40 (1 9/40)', true],
                    ['8/13', false],
                    ['45/40', false],
                    ['51/40', false],
                ],
                'solution' => "Step 1: 24/40 + 25/40 = 49/40 = 1 9/40.\nAnswer: 49/40 (1 9/40)",
            ],
            [
                'name' => '[Board S3] Q25. Compare 12/5 and 8/5, and find their difference.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['12/5 > 8/5; Difference = 4/5', true],
                    ['8/5 > 12/5; Difference = 4/5', false],
                    ['12/5 > 8/5; Difference = 20/5', false],
                    ['12/5 > 8/5; Difference = 2/5', false],
                ],
                'solution' => "Step 1: 12/5 > 8/5 since 12 > 8.\nStep 2: 12/5 − 8/5 = 4/5.\nAnswer: 12/5 > 8/5; Difference = 4/5",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S3] Q26. Find equivalent fractions with the same denominator for: (a) 6/7 and 8/5, (b) 9/4 and 5/2, (c) 1/10 and 2/9.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 30/35 & 56/35; (b) 9/4 & 10/4; (c) 9/90 & 20/90', true],
                    ['(a) 30/35 & 40/35; (b) 9/4 & 5/4; (c) 10/90 & 20/90', false],
                    ['(a) 6/35 & 8/35; (b) 18/8 & 20/8; (c) 9/90 & 18/90', false],
                    ['(a) 30/35 & 56/35; (b) 9/4 & 8/4; (c) 9/90 & 2/90', false],
                ],
                'solution' => "Step 1: (a) 30/35, 56/35; (b) 9/4, 10/4; (c) 9/90, 20/90.\nAnswer: (a) 30/35 & 56/35; (b) 9/4 & 10/4; (c) 9/90 & 20/90",
            ],
            [
                'name' => '[Board S3] Q27. In Group 1, 4 glasses of sugarcane juice are divided equally among 7 children. In Group 2, 5 glasses are divided equally among 7 children. Which group gets a larger share, and why was this comparison easy?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Group 2 (5/7 > 4/7); easy because both groups have the same number of children (denominator 7)', true],
                    ['Group 1 (4/7 > 5/7); easy because numerators are consecutive', false],
                    ['Both get equal shares', false],
                    ['Group 2 (5/7 > 4/7); easy because 5 > 4 and denominators differ', false],
                ],
                'solution' => "Step 1: Group 1 gets 4/7, Group 2 gets 5/7; 5/7 > 4/7.\nStep 2: Same denominator (7 children) makes direct comparison of numerators easy.\nAnswer: Group 2 (5/7 > 4/7); easy because both groups have the same number of children (denominator 7)",
            ],
            [
                'name' => '[Board S3] Q28. Add: (a) 3/4 + 1/3, (b) 2/3 + 2/7, (c) 8/3 + 2/7.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 13/12, (b) 20/21, (c) 62/21', true],
                    ['(a) 4/7, (b) 4/10, (c) 10/10', false],
                    ['(a) 13/12, (b) 18/21, (c) 60/21', false],
                    ['(a) 11/12, (b) 20/21, (c) 62/21', false],
                ],
                'solution' => "Step 1: (a) 9/12+4/12=13/12; (b) 14/21+6/21=20/21; (c) 56/21+6/21=62/21.\nAnswer: (a) 13/12, (b) 20/21, (c) 62/21",
            ],
            [
                'name' => '[Board S3] Q29. Subtract: (a) 7/9 − 5/9, (b) 5/6 − 4/9, (c) 13/4 from 10/3.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 2/9, (b) 7/18, (c) 1/12', true],
                    ['(a) 2/9, (b) 1/3, (c) 1/12', false],
                    ['(a) 12/9, (b) 7/18, (c) 3/12', false],
                    ['(a) 2/9, (b) 5/18, (c) 1/12', false],
                ],
                'solution' => "Step 1: (a) 2/9; (b) 15/18 − 8/18 = 7/18; (c) 40/12 − 39/12 = 1/12.\nAnswer: (a) 2/9, (b) 7/18, (c) 1/12",
            ],
            [
                'name' => '[Board S3] Q30. Explain how to show 4/7 + 6/7 = 10/7 = 1 3/7 on a number line.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Divide each unit into 7 equal parts; start at 4/7 and jump 6 steps of 1/7 to reach 10/7 (3/7 past 1)', true],
                    ['Divide each unit into 10 equal parts and jump 4 steps', false],
                    ['Start at 1 and jump backwards 4/7', false],
                    ['Divide into 14 parts and stop at 10/14', false],
                ],
                'solution' => "Step 1: Mark 1/7 intervals from 0 to 2.\nStep 2: From 4/7, move 6 intervals right to land on 10/7 = 1 3/7.\nAnswer: Divide each unit into 7 equal parts; start at 4/7 and jump 6 steps of 1/7 to reach 10/7 (3/7 past 1)",
            ],
            [
                'name' => '[Board S3] Q31. On page 155, chikki pieces (c) 1/8, (d) 1/6, (e) 1/8, (f) 1/6 are shown. Find the sum of pieces (c), (d), (e), and (f).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['7/12', true],
                    ['4/28', false],
                    ['1/2', false],
                    ['5/12', false],
                ],
                'solution' => "Step 1: (1/8 + 1/8) + (1/6 + 1/6) = 2/8 + 2/6 = 1/4 + 1/3 = 3/12 + 4/12 = 7/12.\nAnswer: 7/12",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S3] Q32. Using the 1/10 fraction wall (page 165), answer: (i) Are 3/6, 4/8, and 5/10 equivalent? Why? (ii) Write two equivalent fractions for 2/6. (iii) How many 1/10 pieces equal 1/2?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) Yes, all equal 1/2 (same length on wall); (ii) 1/3 and 3/9; (iii) 5 pieces', true],
                    ['(i) No, denominators differ; (ii) 1/2 and 2/3; (iii) 2 pieces', false],
                    ['(i) Yes; (ii) 1/3 and 3/9; (iii) 10 pieces', false],
                    ['(i) Only 3/6 and 4/8 are equal; (ii) 1/6 and 3/6; (iii) 5 pieces', false],
                ],
                'solution' => "Step 1: 3/6 = 4/8 = 5/10 = 1/2.\nStep 2: 2/6 = 1/3 = 3/9.\nStep 3: 5 × (1/10) = 5/10 = 1/2.\nAnswer: (i) Yes, all equal 1/2 (same length on wall); (ii) 1/3 and 3/9; (iii) 5 pieces",
            ],
            [
                'name' => '[Board S3] Q33. Solve and express in lowest terms / mixed form: (a) 23/3 − 18/5, (b) 45/7 − 29/7, and (c) 9/2 + 5/4 + 7/6.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 61/15 (4 1/15); (b) 16/7 (2 2/7); (c) 83/12 (6 11/12)', true],
                    ['(a) 59/15; (b) 16/7; (c) 83/12', false],
                    ['(a) 61/15; (b) 14/7; (c) 79/12', false],
                    ['(a) 61/15; (b) 16/7; (c) 21/12', false],
                ],
                'solution' => "Step 1: (a) 115/15 − 54/15 = 61/15 = 4 1/15.\nStep 2: (b) 16/7 = 2 2/7.\nStep 3: (c) 54/12 + 15/12 + 14/12 = 83/12 = 6 11/12.\nAnswer: (a) 61/15 (4 1/15); (b) 16/7 (2 2/7); (c) 83/12 (6 11/12)",
            ],
            [
                'name' => '[Board S3] Q34. Explain why 1 cannot be written as the sum of 2 different unit fractions, derive the unique 3-unit-fraction solution, and verify two 4-unit-fraction solutions.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['2 units: max is 1/2+1/2=1 so different units < 1; 3 units: 1/2+1/3+1/6=1; 4 units: e.g. 1/2+1/4+1/6+1/12=1 and 1/2+1/4+1/5+1/20=1', true],
                    ['2 units: 1/2+1/3=1; 3 units: 1/2+1/4+1/4=1; 4 units: 1/4+1/4+1/4+1/4=1', false],
                    ['3 units: 1/3+1/3+1/3=1; 4 units: 1/2+1/3+1/4+1/5=1', false],
                    ['2 units: 1/2+1/4=1; 3 units: 1/2+1/3+1/8=1', false],
                ],
                'solution' => "Step 1: 1/2 is the largest unit fraction, so two different ones sum to < 1.\nStep 2: 1/2 + 1/3 + 1/6 = 1.\nStep 3: 1/2+1/4+1/6+1/12 = 1 and 1/2+1/4+1/5+1/20 = 1.\nAnswer: 2 units: max is 1/2+1/2=1 so different units < 1; 3 units: 1/2+1/3+1/6=1; 4 units: e.g. 1/2+1/4+1/6+1/12=1 and 1/2+1/4+1/5+1/20=1",
            ],
            [
                'name' => '[Board S3] Q35. Arrange (a) 7/10, 11/15, 2/5 in ascending order, and (b) 3/4, 12/5, 7/12, 5/4 in descending order.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 2/5 < 7/10 < 11/15; (b) 12/5 > 5/4 > 3/4 > 7/12', true],
                    ['(a) 7/10 < 2/5 < 11/15; (b) 12/5 > 5/4 > 7/12 > 3/4', false],
                    ['(a) 2/5 < 11/15 < 7/10; (b) 5/4 > 12/5 > 3/4 > 7/12', false],
                    ['(a) 11/15 < 7/10 < 2/5; (b) 7/12 > 3/4 > 5/4 > 12/5', false],
                ],
                'solution' => "Step 1: (a) 12/30 < 21/30 < 22/30.\nStep 2: (b) 144/60 > 75/60 > 45/60 > 35/60.\nAnswer: (a) 2/5 < 7/10 < 11/15; (b) 12/5 > 5/4 > 3/4 > 7/12",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S3] Q36. Case Study 1 — Paint Mixing (Page 179, Q2):\nRahim mixes 2/3 L of yellow paint with 3/4 L of blue paint to make green paint.\n(i) Convert 2/3 and 3/4 to equivalent fractions with denominator 12.\n(ii) Find the total volume of green paint and express it as a mixed fraction.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 8/12 and 9/12; (ii) 17/12 L = 1 5/12 L', true],
                    ['(i) 6/12 and 9/12; (ii) 15/12 L = 1 1/4 L', false],
                    ['(i) 8/12 and 8/12; (ii) 16/12 L = 1 1/3 L', false],
                    ['(i) 4/12 and 9/12; (ii) 13/12 L = 1 1/12 L', false],
                ],
                'solution' => "Step 1: 2/3 = 8/12, 3/4 = 9/12.\nStep 2: Total = 17/12 = 1 5/12 L.\nAnswer: (i) 8/12 and 9/12; (ii) 17/12 L = 1 5/12 L",
            ],
            [
                'name' => "[Board S3] Q37. Case Study 2 — Commute to School (Page 182, Q3a):\nJaya’s school is 7/10 km from her home. She takes an auto for 1/2 km and walks the rest.\n(i) Write 1/2 as an equivalent fraction with denominator 10.\n(ii) How far does Jaya walk daily (in lowest terms)?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 5/10; (ii) 2/10 = 1/5 km', true],
                    ['(i) 2/10; (ii) 5/10 = 1/2 km', false],
                    ['(i) 5/10; (ii) 3/10 km', false],
                    ['(i) 4/10; (ii) 3/10 km', false],
                ],
                'solution' => "Step 1: 1/2 = 5/10.\nStep 2: 7/10 − 5/10 = 2/10 = 1/5 km.\nAnswer: (i) 5/10; (ii) 2/10 = 1/5 km",
            ],
            [
                'name' => "[Board S3] Q38. Case Study 3 — Sharing Rotis (Page 167):\nThree situations are compared: 1 roti between 2 children, 2 rotis among 4 children, and 3 rotis among 6 children.\n(i) Write the fraction of a roti each child gets in the three situations.\n(ii) Why do all children get the same amount in all three situations?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 1/2, 2/4, 3/6; (ii) They are equivalent fractions representing the same share', true],
                    ['(i) 2/1, 4/2, 6/3; (ii) Because rotis are whole numbers', false],
                    ['(i) 1/2, 1/4, 1/6; (ii) Shares decrease as children increase', false],
                    ['(i) 1/2, 2/4, 3/6; (ii) Because 3/6 is larger than 1/2', false],
                ],
                'solution' => "Step 1: Shares are 1/2, 2/4, and 3/6.\nStep 2: 1/2 = 2/4 = 3/6 are equivalent fractions.\nAnswer: (i) 1/2, 2/4, 3/6; (ii) They are equivalent fractions representing the same share",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Fractions, Board Set-3',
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
