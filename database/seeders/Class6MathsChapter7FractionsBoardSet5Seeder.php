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

class Class6MathsChapter7FractionsBoardSet5Seeder extends Seeder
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
                'name' => '[Board S5] Q1. If 1 roti is divided equally between 2 children, each child gets:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/2 roti', true],
                    ['1/4 roti', false],
                    ['2 rotis', false],
                    ['1/3 roti', false],
                ],
                'solution' => "Step 1: 1 ÷ 2 = 1/2 roti.\nAnswer: 1/2 roti",
            ],
            [
                'name' => '[Board S5] Q2. Which is smaller: 1/9 or 1/5?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/9', true],
                    ['1/5', false],
                    ['Both are equal', false],
                    ['Cannot be compared', false],
                ],
                'solution' => "Step 1: Sharing among 9 children gives smaller shares than among 5 children, so 1/9 < 1/5.\nAnswer: 1/9",
            ],
            [
                'name' => '[Board S5] Q3. A whole chikki is broken into 3 equal pieces. Each piece is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/3 chikki', true],
                    ['1/4 chikki', false],
                    ['1/6 chikki', false],
                    ['3 chikkis', false],
                ],
                'solution' => "Step 1: Dividing 1 whole into 3 equal parts gives 1/3 per piece.\nAnswer: 1/3 chikki",
            ],
            [
                'name' => '[Board S5] Q4. On a paper strip folded into 8 equal parts, what is 8 times 1/8?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8/8 = 1 whole', true],
                    ['1/8', false],
                    ['8/16', false],
                    ['8', false],
                ],
                'solution' => "Step 1: 8 × (1/8) = 8/8 = 1 whole.\nAnswer: 8/8 = 1 whole",
            ],
            [
                'name' => '[Board S5] Q5. On a number line divided into 8 equal parts per unit, the first three marks after 0 are:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/8, 2/8, 3/8', true],
                    ['1/3, 2/3, 3/3', false],
                    ['8/1, 8/2, 8/3', false],
                    ['1/4, 2/4, 3/4', false],
                ],
                'solution' => "Step 1: Each step is 1/8, so the first three marks are 1/8, 2/8, 3/8.\nAnswer: 1/8, 2/8, 3/8",
            ],
            [
                'name' => '[Board S5] Q6. Which of the following fractions is GREATER than 1?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4/3', true],
                    ['3/4', false],
                    ['2/5', false],
                    ['5/6', false],
                ],
                'solution' => "Step 1: 4/3 = 1 + 1/3 > 1 because numerator > denominator.\nAnswer: 4/3",
            ],
            [
                'name' => '[Board S5] Q7. Write 9/2 as a mixed fraction.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4 1/2', true],
                    ['3 3/2', false],
                    ['4 2/2', false],
                    ['5 1/2', false],
                ],
                'solution' => "Step 1: 9 ÷ 2 = 4 remainder 1 ⇒ 4 1/2.\nAnswer: 4 1/2",
            ],
            [
                'name' => '[Board S5] Q8. Convert 3 1/4 into a regular fraction.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['13/4', true],
                    ['12/4', false],
                    ['7/4', false],
                    ['15/4', false],
                ],
                'solution' => "Step 1: (3 × 4 + 1)/4 = 13/4.\nAnswer: 13/4",
            ],
            [
                'name' => '[Board S5] Q9. Which set shows three equivalent fractions for 1/2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2/4, 3/6, 4/8', true],
                    ['2/3, 3/4, 4/5', false],
                    ['1/4, 1/6, 1/8', false],
                    ['2/4, 3/9, 4/10', false],
                ],
                'solution' => "Step 1: 1/2 = 2/4 = 3/6 = 4/8.\nAnswer: 2/4, 3/6, 4/8",
            ],
            [
                'name' => '[Board S5] Q10. What is the simplest form of 126/147?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6/7', true],
                    ['18/21', false],
                    ['3/7', false],
                    ['12/14', false],
                ],
                'solution' => "Step 1: Divide numerator and denominator by HCF 21: 126÷21 = 6, 147÷21 = 7.\nAnswer: 6/7",
            ],
            [
                'name' => '[Board S5] Q11. When comparing fractions, if a fraction’s numerator and denominator have no common factor other than 1, it is in:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Lowest terms (simplest form)', true],
                    ['Mixed form', false],
                    ['Egyptian form', false],
                    ['Improper form', false],
                ],
                'solution' => "Step 1: Having HCF = 1 between numerator and denominator defines lowest terms (simplest form).\nAnswer: Lowest terms (simplest form)",
            ],
            [
                'name' => '[Board S5] Q12. Compare 8/3 and 5/2.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8/3 > 5/2', true],
                    ['8/3 < 5/2', false],
                    ['8/3 = 5/2', false],
                    ['Cannot be compared', false],
                ],
                'solution' => "Step 1: 8/3 = 16/6 and 5/2 = 15/6, so 8/3 > 5/2.\nAnswer: 8/3 > 5/2",
            ],
            [
                'name' => '[Board S5] Q13. Find 3/4 + 1/3.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['13/12', true],
                    ['4/7', false],
                    ['11/12', false],
                    ['7/12', false],
                ],
                'solution' => "Step 1: 9/12 + 4/12 = 13/12.\nAnswer: 13/12",
            ],
            [
                'name' => '[Board S5] Q14. Find 9/2 + 5/4.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['23/4', true],
                    ['14/6', false],
                    ['19/4', false],
                    ['21/4', false],
                ],
                'solution' => "Step 1: 18/4 + 5/4 = 23/4.\nAnswer: 23/4",
            ],
            [
                'name' => '[Board S5] Q15. Subtract 29/7 from 45/7.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['16/7', true],
                    ['74/7', false],
                    ['14/7', false],
                    ['18/7', false],
                ],
                'solution' => "Step 1: (45 − 29)/7 = 16/7.\nAnswer: 16/7",
            ],
            [
                'name' => '[Board S5] Q16. Subtract 4/9 from 5/6.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7/18', true],
                    ['1/3', false],
                    ['5/18', false],
                    ['1/18', false],
                ],
                'solution' => "Step 1: 15/18 − 8/18 = 7/18.\nAnswer: 7/18",
            ],
            [
                'name' => '[Board S5] Q17. In which year did Brahmagupta write Brahmasphutasiddhanta, codifying rules for adding and subtracting fractions?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['628 CE', true],
                    ['300 CE', false],
                    ['499 CE', false],
                    ['850 CE', false],
                ],
                'solution' => "Step 1: Brahmagupta wrote Brahmasphutasiddhanta in 628 CE.\nAnswer: 628 CE",
            ],
            [
                'name' => '[Board S5] Q18. Which of the following is a valid 4-term unit-fraction sum equal to 1?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/2 + 1/3 + 1/7 + 1/42', true],
                    ['1/2 + 1/3 + 1/4 + 1/6', false],
                    ['1/2 + 1/3 + 1/5 + 1/10', false],
                    ['1/3 + 1/4 + 1/5 + 1/6', false],
                ],
                'solution' => "Step 1: 1/2 + 1/3 + 1/7 + 1/42 = (21 + 14 + 6 + 1)/42 = 42/42 = 1.\nAnswer: 1/2 + 1/3 + 1/7 + 1/42",
            ],
            [
                'name' => "[Board S5] Q19. Assertion (A): 1/2 + 1/3 + 1/6 = 1.\nReason (R): Converting to denominator 6 gives 3/6 + 2/6 + 1/6 = 6/6 = 1.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 3/6 + 2/6 + 1/6 = 6/6 = 1.\nAnswer: Both A and R are true, and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S5] Q20. Assertion (A): 13/4 is greater than 10/3.\nReason (R): 13/4 = 39/12 and 10/3 = 40/12.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'solution' => "Step 1: 39/12 < 40/12, so 13/4 < 10/3. Thus A is false and R is true.\nAnswer: A is false, but R is true",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S5] Q21. Write 8/3, 11/5, and 9/4 as mixed fractions.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['2 2/3, 2 1/5, and 2 1/4', true],
                    ['2 1/3, 2 2/5, and 2 1/4', false],
                    ['3 2/3, 2 1/5, and 1 5/4', false],
                    ['2 2/3, 3 1/5, and 2 1/4', false],
                ],
                'solution' => "Step 1: 8/3 = 2 2/3; 11/5 = 2 1/5; 9/4 = 2 1/4.\nAnswer: 2 2/3, 2 1/5, and 2 1/4",
            ],
            [
                'name' => '[Board S5] Q22. Convert 2 3/11 and 3 9/10 into regular fractions.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['25/11 and 39/10', true],
                    ['22/11 and 30/10', false],
                    ['16/11 and 22/10', false],
                    ['25/11 and 29/10', false],
                ],
                'solution' => "Step 1: 2 3/11 = 25/11; 3 9/10 = 39/10.\nAnswer: 25/11 and 39/10",
            ],
            [
                'name' => '[Board S5] Q23. Find 2/3 + 2/7 using Brahmagupta’s method.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['20/21', true],
                    ['4/10', false],
                    ['18/21', false],
                    ['8/21', false],
                ],
                'solution' => "Step 1: 14/21 + 6/21 = 20/21.\nAnswer: 20/21",
            ],
            [
                'name' => '[Board S5] Q24. Express 64/144 in lowest terms.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['4/9', true],
                    ['8/18', false],
                    ['16/36', false],
                    ['2/9', false],
                ],
                'solution' => "Step 1: Divide numerator and denominator by 16: 64÷16 = 4, 144÷16 = 9.\nAnswer: 4/9",
            ],
            [
                'name' => '[Board S5] Q25. Compare 12/5 and 8/5, and find their sum.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['12/5 > 8/5; Sum = 20/5 = 4', true],
                    ['8/5 > 12/5; Sum = 20/10 = 2', false],
                    ['12/5 > 8/5; Sum = 4/5', false],
                    ['12/5 > 8/5; Sum = 16/5', false],
                ],
                'solution' => "Step 1: 12/5 > 8/5.\nStep 2: 12/5 + 8/5 = 20/5 = 4.\nAnswer: 12/5 > 8/5; Sum = 20/5 = 4",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S5] Q26. Find equivalent fractions with the same denominator for: (a) 7/2 and 3/5, (b) 1/10 and 2/9, (c) 13/6 and 1/9.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 35/10 & 6/10; (b) 9/90 & 20/90; (c) 39/18 & 2/18', true],
                    ['(a) 35/10 & 3/10; (b) 1/90 & 2/90; (c) 13/18 & 1/18', false],
                    ['(a) 14/10 & 6/10; (b) 9/90 & 18/90; (c) 26/18 & 2/18', false],
                    ['(a) 35/10 & 6/10; (b) 9/90 & 20/90; (c) 39/18 & 3/18', false],
                ],
                'solution' => "Step 1: (a) 35/10, 6/10; (b) 9/90, 20/90; (c) 39/18, 2/18.\nAnswer: (a) 35/10 & 6/10; (b) 9/90 & 20/90; (c) 39/18 & 2/18",
            ],
            [
                'name' => '[Board S5] Q27. Write 7/10, 11/15, and 2/5 in ascending order, and also write 19/24, 5/6, and 7/12 in ascending order.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['2/5 < 7/10 < 11/15 and 7/12 < 19/24 < 5/6', true],
                    ['7/10 < 2/5 < 11/15 and 7/12 < 19/24 < 5/6', false],
                    ['2/5 < 7/10 < 11/15 and 19/24 < 7/12 < 5/6', false],
                    ['11/15 < 7/10 < 2/5 and 5/6 < 19/24 < 7/12', false],
                ],
                'solution' => "Step 1: 12/30 < 21/30 < 22/30 ⇒ 2/5 < 7/10 < 11/15.\nStep 2: 14/24 < 19/24 < 20/24 ⇒ 7/12 < 19/24 < 5/6.\nAnswer: 2/5 < 7/10 < 11/15 and 7/12 < 19/24 < 5/6",
            ],
            [
                'name' => '[Board S5] Q28. Add: (a) 2/7 + 5/7 + 6/7, (b) 3/5 + 5/8, (c) 9/2 + 5/4.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 13/7, (b) 49/40, (c) 23/4', true],
                    ['(a) 13/21, (b) 8/13, (c) 14/6', false],
                    ['(a) 13/7, (b) 47/40, (c) 21/4', false],
                    ['(a) 11/7, (b) 49/40, (c) 23/4', false],
                ],
                'solution' => "Step 1: (a) 13/7; (b) 24/40+25/40=49/40; (c) 18/4+5/4=23/4.\nAnswer: (a) 13/7, (b) 49/40, (c) 23/4",
            ],
            [
                'name' => '[Board S5] Q29. Subtract: (a) 5/8 − 3/8, (b) 2/5 − 4/15, (c) 2/3 − 1/2.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 1/4, (b) 2/15, (c) 1/6', true],
                    ['(a) 1/2, (b) 2/15, (c) 1/6', false],
                    ['(a) 1/4, (b) 2/10, (c) 1/3', false],
                    ['(a) 2/8, (b) 4/15, (c) 1/6', false],
                ],
                'solution' => "Step 1: (a) 2/8 = 1/4; (b) 6/15 − 4/15 = 2/15; (c) 4/6 − 3/6 = 1/6.\nAnswer: (a) 1/4, (b) 2/15, (c) 1/6",
            ],
            [
                'name' => '[Board S5] Q30. Write 19/24 as an Egyptian fraction (sum of three unit fractions) as shown in Section 7.9, and verify your answer.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1/2 + 1/6 + 1/8 = 12/24 + 4/24 + 3/24 = 19/24', true],
                    ['1/2 + 1/4 + 1/8 = 19/24', false],
                    ['1/3 + 1/4 + 1/6 = 19/24', false],
                    ['1/2 + 1/5 + 1/8 = 19/24', false],
                ],
                'solution' => "Step 1: 1/2 = 12/24, 1/6 = 4/24, 1/8 = 3/24.\nStep 2: 12/24 + 4/24 + 3/24 = 19/24.\nAnswer: 1/2 + 1/6 + 1/8 = 12/24 + 4/24 + 3/24 = 19/24",
            ],
            [
                'name' => '[Board S5] Q31. On page 155, chikki pieces (b) 1/4, (c) 1/8, and (g) 1/24 are combined. What fraction of a whole chikki do they form together?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['5/12 (10/24)', true],
                    ['3/36', false],
                    ['1/3', false],
                    ['11/24', false],
                ],
                'solution' => "Step 1: 1/4 + 1/8 + 1/24 = 6/24 + 3/24 + 1/24 = 10/24 = 5/12.\nAnswer: 5/12 (10/24)",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S5] Q32. Compare 3/4 and 7/10, and also compare 4/5 and 7/9, showing all steps of Brahmagupta’s common-denominator method.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['3/4 > 7/10 (15/20 > 14/20) and 4/5 > 7/9 (36/45 > 35/45)', true],
                    ['3/4 < 7/10 and 4/5 > 7/9', false],
                    ['3/4 > 7/10 and 4/5 < 7/9', false],
                    ['Both pairs are equal', false],
                ],
                'solution' => "Step 1: 3/4 = 15/20 > 14/20 = 7/10.\nStep 2: 4/5 = 36/45 > 35/45 = 7/9.\nAnswer: 3/4 > 7/10 (15/20 > 14/20) and 4/5 > 7/9 (36/45 > 35/45)",
            ],
            [
                'name' => '[Board S5] Q33. Compute: (a) 3/4 + 1/3 + 1/5, (b) 2/3 + 4/5 + 3/7, and (c) 9/2 + 5/4 + 7/6. Express each answer as a mixed fraction.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 1 17/60; (b) 1 94/105; (c) 6 11/12', true],
                    ['(a) 1 13/60; (b) 1 94/105; (c) 6 11/12', false],
                    ['(a) 1 17/60; (b) 1 84/105; (c) 6 7/12', false],
                    ['(a) 2 17/60; (b) 2 94/105; (c) 7 11/12', false],
                ],
                'solution' => "Step 1: 77/60 = 1 17/60; 199/105 = 1 94/105; 83/12 = 6 11/12.\nAnswer: (a) 1 17/60; (b) 1 94/105; (c) 6 11/12",
            ],
            [
                'name' => '[Board S5] Q34. Write (a) 25/16, 7/8, 13/4, 17/32 and (b) 3/4, 12/5, 7/12, 5/4 in descending order.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 13/4 > 25/16 > 7/8 > 17/32; (b) 12/5 > 5/4 > 3/4 > 7/12', true],
                    ['(a) 13/4 > 7/8 > 25/16 > 17/32; (b) 12/5 > 5/4 > 3/4 > 7/12', false],
                    ['(a) 13/4 > 25/16 > 7/8 > 17/32; (b) 5/4 > 12/5 > 3/4 > 7/12', false],
                    ['(a) 25/16 > 13/4 > 7/8 > 17/32; (b) 12/5 > 3/4 > 5/4 > 7/12', false],
                ],
                'solution' => "Step 1: (a) 104/32 > 50/32 > 28/32 > 17/32.\nStep 2: (b) 144/60 > 75/60 > 45/60 > 35/60.\nAnswer: (a) 13/4 > 25/16 > 7/8 > 17/32; (b) 12/5 > 5/4 > 3/4 > 7/12",
            ],
            [
                'name' => '[Board S5] Q35. Solve the following word problems: (a) Rahim mixes 2/3 L yellow paint and 3/4 L blue paint—find the total volume; (b) Jaya’s school is 7/10 km away, she takes an auto for 1/2 km—find how far she walks.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 1 5/12 litres (17/12 L); (b) 1/5 km', true],
                    ['(a) 1 1/12 litres; (b) 2/5 km', false],
                    ['(a) 1 5/12 litres; (b) 3/10 km', false],
                    ['(a) 5/7 litres; (b) 1/5 km', false],
                ],
                'solution' => "Step 1: 2/3 + 3/4 = 8/12 + 9/12 = 17/12 = 1 5/12 L.\nStep 2: 7/10 − 1/2 = 7/10 − 5/10 = 2/10 = 1/5 km.\nAnswer: (a) 1 5/12 litres (17/12 L); (b) 1/5 km",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S5] Q36. Case Study 1 — Park Running Race (Page 182, Q3b):\nJeevika takes 10/3 minutes and Namit takes 13/4 minutes to run one complete round of a park.\n(i) Express both times as mixed fractions.\n(ii) Who completes the round faster and by what fraction of a minute?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Jeevika: 3 1/3 min, Namit: 3 1/4 min; (ii) Namit is faster by 1/12 minute', true],
                    ['(i) Jeevika: 3 1/3 min, Namit: 3 1/4 min; (ii) Jeevika is faster by 1/12 minute', false],
                    ['(i) Jeevika: 3 2/3 min, Namit: 3 1/4 min; (ii) Namit is faster by 5/12 minute', false],
                    ['Both finish in the exact same time', false],
                ],
                'solution' => "Step 1: 10/3 = 3 1/3 min; 13/4 = 3 1/4 min.\nStep 2: 10/3 − 13/4 = 40/12 − 39/12 = 1/12 min.\nAnswer: (i) Jeevika: 3 1/3 min, Namit: 3 1/4 min; (ii) Namit is faster by 1/12 minute",
            ],
            [
                'name' => "[Board S5] Q37. Case Study 2 — Equivalent Sharing of Rotis (Page 168):\n2 rotis are divided equally among 3 children, 4 rotis among 6 children, and 6 rotis among 9 children.\n(i) What is each child’s share in all three situations?\n(ii) What is the simplest form of 4/6 and 6/9?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 2/3, 4/6, and 6/9 (all equal); (ii) 2/3', true],
                    ['(i) 3/2, 6/4, and 9/6; (ii) 3/2', false],
                    ['(i) 2/3, 4/6, and 6/9; (ii) 1/3', false],
                    ['(i) 1/3, 1/6, and 1/9; (ii) 1/3', false],
                ],
                'solution' => "Step 1: Shares are 2/3, 4/6, and 6/9.\nStep 2: Simplest form of both 4/6 and 6/9 is 2/3.\nAnswer: (i) 2/3, 4/6, and 6/9 (all equal); (ii) 2/3",
            ],
            [
                'name' => "[Board S5] Q38. Case Study 3 — Unit Fraction Puzzle (Page 184–185):\nStudents find ways to write 1 as a sum of different unit fractions.\n(i) What is the only 3-term solution?\n(ii) Verify that 1/2 + 1/4 + 1/5 + 1/20 = 1.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 1/2 + 1/3 + 1/6 = 1; (ii) 10/20 + 5/20 + 4/20 + 1/20 = 20/20 = 1', true],
                    ['(i) 1/2 + 1/4 + 1/4 = 1; (ii) 10/20 + 4/20 + 4/20 + 1/20 = 19/20', false],
                    ['(i) 1/3 + 1/3 + 1/3 = 1; (ii) 1/20 + 1/5 = 1/4', false],
                    ['(i) 1/2 + 1/3 + 1/8 = 1; (ii) 20/20 = 1', false],
                ],
                'solution' => "Step 1: Unique 3-term solution is 1/2 + 1/3 + 1/6 = 1.\nStep 2: Common denominator 20 gives (10 + 5 + 4 + 1)/20 = 20/20 = 1.\nAnswer: (i) 1/2 + 1/3 + 1/6 = 1; (ii) 10/20 + 5/20 + 4/20 + 1/20 = 20/20 = 1",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Fractions, Board Set-5',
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
