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

class Class6MathsChapter7FractionsBoardSet2Seeder extends Seeder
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
                'name' => '[Board S2] Q1. A wholesale merchant packed 1 kg of rice in 4 packets of equal weight. Each packet weighs:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/4 kg', true],
                    ['4 kg', false],
                    ['1/2 kg', false],
                    ['3/4 kg', false],
                ],
                'solution' => "Step 1: 1 kg divided equally into 4 packets = 1/4 kg per packet.\nAnswer: 1/4 kg",
            ],
            [
                'name' => '[Board S2] Q2. In the Rig Veda, the fraction 3/4 is referred to as:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Tri-pada', true],
                    ['Bhinna', false],
                    ['Ansha', false],
                    ['Bhaga', false],
                ],
                'solution' => "Step 1: In the Rig Veda, 3/4 is referred to as 'tri-pada'.\nAnswer: Tri-pada",
            ],
            [
                'name' => '[Board S2] Q3. A whole chikki is broken into two pieces: a smaller 1/4 piece and a bigger piece. What fraction of the whole chikki is the bigger piece?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3/4', true],
                    ['1/2', false],
                    ['2/3', false],
                    ['1/4', false],
                ],
                'solution' => "Step 1: The bigger piece contains 3 units of 1/4, so it is 3/4.\nAnswer: 3/4",
            ],
            [
                'name' => '[Board S2] Q4. On page 155, a chikki piece (a) is 1/12 of the whole and piece (b) is 1/4 of the whole. How many pieces of size (a) make piece (b)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3 pieces', true],
                    ['4 pieces', false],
                    ['2 pieces', false],
                    ['6 pieces', false],
                ],
                'solution' => "Step 1: 1/4 = 3/12 = 3 × (1/12).\nAnswer: 3 pieces",
            ],
            [
                'name' => '[Board S2] Q5. When a 1-unit paper strip is folded in half three times, how many equal parts are formed?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8 equal parts (each 1/8)', true],
                    ['6 equal parts (each 1/6)', false],
                    ['4 equal parts (each 1/4)', false],
                    ['3 equal parts (each 1/3)', false],
                ],
                'solution' => "Step 1: Fold 1 → 2 parts; Fold 2 → 4 parts; Fold 3 → 8 parts.\nAnswer: 8 equal parts (each 1/8)",
            ],
            [
                'name' => '[Board S2] Q6. What is the value of 9 times 1/4?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9/4 (or 2 1/4)', true],
                    ['4/9', false],
                    ['9/16', false],
                    ['1 1/4', false],
                ],
                'solution' => "Step 1: 9 × 1/4 = 9/4 = 2 + 1/4 = 2 1/4.\nAnswer: 9/4 (or 2 1/4)",
            ],
            [
                'name' => '[Board S2] Q7. In all fractions greater than 1 unit (such as 3/2, 5/2, 7/2), how does the numerator compare with the denominator?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Numerator is larger than denominator', true],
                    ['Numerator is smaller than denominator', false],
                    ['Numerator equals denominator', false],
                    ['Denominator is always 1', false],
                ],
                'solution' => "Step 1: Fractions greater than 1 have numerator > denominator.\nAnswer: Numerator is larger than denominator",
            ],
            [
                'name' => '[Board S2] Q8. How many whole units are in 4/3 and in 7/3 respectively?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 whole unit in 4/3 and 2 whole units in 7/3', true],
                    ['2 whole units in 4/3 and 1 whole unit in 7/3', false],
                    ['4 whole units in 4/3 and 7 whole units in 7/3', false],
                    ['0 whole units in both', false],
                ],
                'solution' => "Step 1: 4/3 = 1 + 1/3 (1 whole); 7/3 = 2 + 1/3 (2 wholes).\nAnswer: 1 whole unit in 4/3 and 2 whole units in 7/3",
            ],
            [
                'name' => '[Board S2] Q9. Write 7 2/3 as a regular fraction.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['23/3', true],
                    ['21/3', false],
                    ['14/3', false],
                    ['25/3', false],
                ],
                'solution' => "Step 1: (7 × 3 + 2)/3 = 23/3.\nAnswer: 23/3",
            ],
            [
                'name' => '[Board S2] Q10. Which of the following is NOT equivalent to 3/6?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3/8', true],
                    ['4/8', false],
                    ['5/10', false],
                    ['1/2', false],
                ],
                'solution' => "Step 1: 3/6 = 4/8 = 5/10 = 1/2, whereas 3/8 ≠ 1/2.\nAnswer: 3/8",
            ],
            [
                'name' => '[Board S2] Q11. Find the missing denominator in 4/3 = 12/?.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9', true],
                    ['6', false],
                    ['12', false],
                    ['15', false],
                ],
                'solution' => "Step 1: 4 × 3 = 12, so 3 × 3 = 9.\nAnswer: 9",
            ],
            [
                'name' => '[Board S2] Q12. Compare 7/9 and 17/21.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7/9 < 17/21', true],
                    ['7/9 > 17/21', false],
                    ['7/9 = 17/21', false],
                    ['Cannot be compared', false],
                ],
                'solution' => "Step 1: Common denominator 63: 7/9 = 49/63 and 17/21 = 51/63.\nStep 2: 49/63 < 51/63.\nAnswer: 7/9 < 17/21",
            ],
            [
                'name' => '[Board S2] Q13. Express 525/112 in lowest terms.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['75/16', true],
                    ['25/8', false],
                    ['75/32', false],
                    ['105/16', false],
                ],
                'solution' => "Step 1: Divide numerator and denominator by 7: 525÷7 = 75, 112÷7 = 16.\nAnswer: 75/16",
            ],
            [
                'name' => '[Board S2] Q14. Find the sum: 4/7 + 6/7.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10/7 (or 1 3/7)', true],
                    ['10/14', false],
                    ['2/7', false],
                    ['24/49', false],
                ],
                'solution' => "Step 1: (4 + 6)/7 = 10/7 = 1 3/7.\nAnswer: 10/7 (or 1 3/7)",
            ],
            [
                'name' => '[Board S2] Q15. Using Brahmagupta’s method, find 2/3 + 1/5.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['13/15', true],
                    ['3/8', false],
                    ['11/15', false],
                    ['7/15', false],
                ],
                'solution' => "Step 1: 2/3 = 10/15, 1/5 = 3/15.\nStep 2: 10/15 + 3/15 = 13/15.\nAnswer: 13/15",
            ],
            [
                'name' => '[Board S2] Q16. Subtract 13/4 from 10/3.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/12', true],
                    ['3/12', false],
                    ['79/12', false],
                    ['1/7', false],
                ],
                'solution' => "Step 1: 10/3 − 13/4 = 40/12 − 39/12 = 1/12.\nAnswer: 1/12",
            ],
            [
                'name' => '[Board S2] Q17. Who introduced the horizontal line segment between the numerator and denominator in the 12th century?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Al-Hassar', true],
                    ['Aryabhata', false],
                    ['Brahmagupta', false],
                    ['Mahaviracharya', false],
                ],
                'solution' => "Step 1: Moroccan mathematician Al-Hassar introduced the fraction bar in the 12th century.\nAnswer: Al-Hassar",
            ],
            [
                'name' => '[Board S2] Q18. Which Egyptian fraction sum equals 19/24?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/2 + 1/6 + 1/8', true],
                    ['1/2 + 1/4 + 1/8', false],
                    ['1/3 + 1/6 + 1/8', false],
                    ['1/2 + 1/3 + 1/12', false],
                ],
                'solution' => "Step 1: 1/2 + 1/6 + 1/8 = 12/24 + 4/24 + 3/24 = 19/24.\nAnswer: 1/2 + 1/6 + 1/8",
            ],
            [
                'name' => "[Board S2] Q19. Assertion (A): 4/7 > 1/2.\nReason (R): 1/2 = 4/8, and when 4 chikkis are shared among 7 children each gets more than when shared among 8 children.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 4/7 > 4/8 and 4/8 = 1/2, so 4/7 > 1/2.\nAnswer: Both A and R are true, and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S2] Q20. Assertion (A): Every fraction greater than 1 can be written as a mixed number with both a whole part and a non-zero fractional part.\nReason (R): 8/4 is greater than 1 and equals the whole number 2.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'solution' => "Step 1: 8/4 = 2 is greater than 1 but is an exact whole number (not a mixed number with a fractional part), so A is false and R is true.\nAnswer: A is false, but R is true",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S2] Q21. Write the next two steps in the 1/2 table: 6 times 1/2 and 7 times 1/2 as sums and fractions.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['6/2 (= 3) and 7/2 (= 3 1/2)', true],
                    ['6/4 and 7/4', false],
                    ['1/12 and 1/14', false],
                    ['5/2 and 6/2', false],
                ],
                'solution' => "Step 1: 6 times 1/2 = 6/2 = 3.\nStep 2: 7 times 1/2 = 7/2 = 3 1/2.\nAnswer: 6/2 (= 3) and 7/2 (= 3 1/2)",
            ],
            [
                'name' => '[Board S2] Q22. Convert the mixed numbers 9 4/9 and 2 3/11 into regular fractions.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['85/9 and 25/11', true],
                    ['81/9 and 22/11', false],
                    ['40/9 and 16/11', false],
                    ['85/9 and 24/11', false],
                ],
                'solution' => "Step 1: 9 4/9 = (9×9+4)/9 = 85/9.\nStep 2: 2 3/11 = (2×11+3)/11 = 25/11.\nAnswer: 85/9 and 25/11",
            ],
            [
                'name' => '[Board S2] Q23. Write two equivalent fractions for 2/6.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['1/3 and 3/9 (or 4/12)', true],
                    ['1/2 and 2/3', false],
                    ['2/3 and 4/6', false],
                    ['1/6 and 3/6', false],
                ],
                'solution' => "Step 1: 2/6 ÷ 2 = 1/3; 1/3 × 3 = 3/9.\nAnswer: 1/3 and 3/9 (or 4/12)",
            ],
            [
                'name' => '[Board S2] Q24. Simplify: (a) 5/8 − 3/8 and (b) 10/27 − 1/27 in lowest terms.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 1/4, (b) 1/3', true],
                    ['(a) 2/8, (b) 9/27', false],
                    ['(a) 1/2, (b) 1/9', false],
                    ['(a) 1/4, (b) 1/9', false],
                ],
                'solution' => "Step 1: 5/8 − 3/8 = 2/8 = 1/4.\nStep 2: 10/27 − 1/27 = 9/27 = 1/3.\nAnswer: (a) 1/4, (b) 1/3",
            ],
            [
                'name' => '[Board S2] Q25. Write 21/19 and 19/6 as mixed fractions.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['1 2/19 and 3 1/6', true],
                    ['1 1/19 and 3 2/6', false],
                    ['2 2/19 and 2 7/6', false],
                    ['1 2/19 and 4 1/6', false],
                ],
                'solution' => "Step 1: 21 ÷ 19 = 1 R 2 ⇒ 1 2/19.\nStep 2: 19 ÷ 6 = 3 R 1 ⇒ 3 1/6.\nAnswer: 1 2/19 and 3 1/6",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S2] Q26. Two rotis are shared equally by 4 children. Write the share of each child in simplest form, along with the division fact, addition fact, and multiplication fact.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Share: 1/2; Div: 2÷4=2/4=1/2; Add: 2=1/2+1/2+1/2+1/2; Mul: 2=4×1/2', true],
                    ['Share: 1/4; Div: 1÷4=1/4; Add: 1=1/4+1/4+1/4+1/4; Mul: 1=4×1/4', false],
                    ['Share: 2/4; Div: 4÷2=2; Add: 4=2+2; Mul: 4=2×2', false],
                    ['Share: 1/2; Div: 2÷4=1/2; Add: 2=1/2+1/2; Mul: 2=2×1/2', false],
                ],
                'solution' => "Step 1: 2 ÷ 4 = 2/4 = 1/2 roti each.\nStep 2: 2 = 1/2 + 1/2 + 1/2 + 1/2 and 2 = 4 × 1/2.\nAnswer: Share: 1/2; Div: 2÷4=2/4=1/2; Add: 2=1/2+1/2+1/2+1/2; Mul: 2=4×1/2",
            ],
            [
                'name' => '[Board S2] Q27. Find equivalent fractions with the same denominator for each pair: (a) 7/2 and 3/5, (b) 8/3 and 5/6, (c) 13/6 and 1/9.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 35/10 & 6/10; (b) 16/6 & 5/6; (c) 39/18 & 2/18', true],
                    ['(a) 14/10 & 6/10; (b) 8/6 & 5/6; (c) 13/18 & 1/18', false],
                    ['(a) 35/10 & 3/10; (b) 16/6 & 10/6; (c) 26/18 & 2/18', false],
                    ['(a) 7/10 & 3/10; (b) 16/6 & 5/6; (c) 39/18 & 3/18', false],
                ],
                'solution' => "Step 1: (a) ×5, ×2 → 35/10, 6/10.\nStep 2: (b) ×2, ×1 → 16/6, 5/6.\nStep 3: (c) ×3, ×2 → 39/18, 2/18.\nAnswer: (a) 35/10 & 6/10; (b) 16/6 & 5/6; (c) 39/18 & 2/18",
            ],
            [
                'name' => '[Board S2] Q28. Write 19/24, 5/6, and 7/12 in ascending order.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['7/12 < 19/24 < 5/6', true],
                    ['19/24 < 7/12 < 5/6', false],
                    ['5/6 < 19/24 < 7/12', false],
                    ['7/12 < 5/6 < 19/24', false],
                ],
                'solution' => "Step 1: Common denominator 24: 7/12 = 14/24, 19/24 = 19/24, 5/6 = 20/24.\nStep 2: 14/24 < 19/24 < 20/24.\nAnswer: 7/12 < 19/24 < 5/6",
            ],
            [
                'name' => '[Board S2] Q29. Carry out the following subtractions using Brahmagupta’s method: (a) 2/5 − 4/15, (b) 5/6 − 4/9, (c) 2/3 − 1/2.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 2/15, (b) 7/18, (c) 1/6', true],
                    ['(a) 2/10, (b) 1/3, (c) 1/6', false],
                    ['(a) 2/15, (b) 5/18, (c) 1/3', false],
                    ['(a) 4/15, (b) 7/18, (c) 1/6', false],
                ],
                'solution' => "Step 1: (a) 6/15 − 4/15 = 2/15.\nStep 2: (b) 15/18 − 8/18 = 7/18.\nStep 3: (c) 4/6 − 3/6 = 1/6.\nAnswer: (a) 2/15, (b) 7/18, (c) 1/6",
            ],
            [
                'name' => '[Board S2] Q30. Add using Brahmagupta’s method: (a) 2/3 + 5/6 and (b) 9/2 + 5/4 (express in lowest terms).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 3/2 (1 1/2), (b) 23/4 (5 3/4)', true],
                    ['(a) 7/9, (b) 14/6', false],
                    ['(a) 3/2, (b) 19/4', false],
                    ['(a) 4/3, (b) 23/4', false],
                ],
                'solution' => "Step 1: (a) 4/6 + 5/6 = 9/6 = 3/2.\nStep 2: (b) 18/4 + 5/4 = 23/4.\nAnswer: (a) 3/2 (1 1/2), (b) 23/4 (5 3/4)",
            ],
            [
                'name' => '[Board S2] Q31. On a number line where 1 unit is divided into 5 equal parts, what fractions correspond to the black bars beyond 1 (at 1, 2, 3, and 4 fifths past 1)?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['6/5, 7/5, 8/5, 9/5', true],
                    ['1/5, 2/5, 3/5, 4/5', false],
                    ['5/6, 5/7, 5/8, 5/9', false],
                    ['6/10, 7/10, 8/10, 9/10', false],
                ],
                'solution' => "Step 1: 1 = 5/5, so each fifth past 1 adds 1/5: 6/5, 7/5, 8/5, 9/5.\nAnswer: 6/5, 7/5, 8/5, 9/5",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S2] Q32. Compare the following pairs of fractions and justify your answers: (a) 8/3, 5/2; (b) 4/9, 3/7; (c) 7/10, 9/14; (d) 12/5, 8/5; (e) 9/4, 5/2.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 8/3 > 5/2; (b) 4/9 > 3/7; (c) 7/10 > 9/14; (d) 12/5 > 8/5; (e) 9/4 < 5/2', true],
                    ['(a) 8/3 < 5/2; (b) 4/9 > 3/7; (c) 7/10 > 9/14; (d) 12/5 > 8/5; (e) 9/4 > 5/2', false],
                    ['(a) 8/3 > 5/2; (b) 4/9 < 3/7; (c) 7/10 < 9/14; (d) 12/5 > 8/5; (e) 9/4 < 5/2', false],
                    ['(a) 8/3 > 5/2; (b) 4/9 > 3/7; (c) 7/10 > 9/14; (d) 12/5 < 8/5; (e) 9/4 < 5/2', false],
                ],
                'solution' => "Step 1: (a) 16/6 > 15/6; (b) 28/63 > 27/63; (c) 49/70 > 45/70; (d) 12/5 > 8/5; (e) 9/4 < 10/4.\nAnswer: (a) 8/3 > 5/2; (b) 4/9 > 3/7; (c) 7/10 > 9/14; (d) 12/5 > 8/5; (e) 9/4 < 5/2",
            ],
            [
                'name' => '[Board S2] Q33. Subtract as indicated: (a) 18/5 from 23/3, and (b) 29/7 from 45/7. Express both results as improper fractions and mixed fractions.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 61/15 (4 1/15); (b) 16/7 (2 2/7)', true],
                    ['(a) 5/2 (2 1/2); (b) 16/7 (2 2/7)', false],
                    ['(a) 61/15 (4 1/15); (b) 74/7 (10 4/7)', false],
                    ['(a) 59/15 (3 14/15); (b) 15/7 (2 1/7)', false],
                ],
                'solution' => "Step 1: (a) 23/3 − 18/5 = 115/15 − 54/15 = 61/15 = 4 1/15.\nStep 2: (b) 45/7 − 29/7 = 16/7 = 2 2/7.\nAnswer: (a) 61/15 (4 1/15); (b) 16/7 (2 2/7)",
            ],
            [
                'name' => '[Board S2] Q34. Write the fractions 3/4, 12/5, 7/12, and 5/4 in descending order using a common denominator.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['12/5 > 5/4 > 3/4 > 7/12', true],
                    ['5/4 > 12/5 > 3/4 > 7/12', false],
                    ['12/5 > 3/4 > 5/4 > 7/12', false],
                    ['7/12 > 3/4 > 5/4 > 12/5', false],
                ],
                'solution' => "Step 1: Common denominator 60: 12/5 = 144/60, 5/4 = 75/60, 3/4 = 45/60, 7/12 = 35/60.\nStep 2: 144/60 > 75/60 > 45/60 > 35/60.\nAnswer: 12/5 > 5/4 > 3/4 > 7/12",
            ],
            [
                'name' => '[Board S2] Q35. State Brahmagupta’s 3-step method for adding fractions with different denominators, and use it to compute 9/2 + 5/4 + 7/6.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['83/12 (6 11/12)', true],
                    ['21/12 (1 3/4)', false],
                    ['79/12 (6 7/12)', false],
                    ['85/12 (7 1/12)', false],
                ],
                'solution' => "Step 1: Common denominator 12: 9/2 = 54/12, 5/4 = 15/12, 7/6 = 14/12.\nStep 2: (54 + 15 + 14)/12 = 83/12 = 6 11/12.\nAnswer: 83/12 (6 11/12)",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S2] Q36. Case Study 1 — Chikki Fractional Pieces (Page 155):\nA whole chikki is cut into pieces of different shapes: piece (b) is 1/4, piece (c) is 1/8, piece (d) is 1/6, and piece (g) is 1/24.\n(i) Which is the largest piece and which is the smallest piece among these four?\n(ii) How many pieces of (g) equal one piece of (c)?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Largest: (b) 1/4, Smallest: (g) 1/24; (ii) 3 pieces of 1/24 equal 1/8', true],
                    ['(i) Largest: (g) 1/24, Smallest: (b) 1/4; (ii) 4 pieces', false],
                    ['(i) Largest: (b) 1/4, Smallest: (c) 1/8; (ii) 2 pieces', false],
                    ['(i) Largest: (d) 1/6, Smallest: (g) 1/24; (ii) 6 pieces', false],
                ],
                'solution' => "Step 1: 1/4 > 1/6 > 1/8 > 1/24.\nStep 2: 1/8 = 3/24 = 3 × (1/24).\nAnswer: (i) Largest: (b) 1/4, Smallest: (g) 1/24; (ii) 3 pieces of 1/24 equal 1/8",
            ],
            [
                'name' => "[Board S2] Q37. Case Study 2 — Unit Fraction Puzzle (Page 184–185):\nStudents try to write 1 as a sum of different unit fractions (fractional units).\n(i) Why can 1 NOT be written as the sum of two different unit fractions?\n(ii) Give one valid solution for writing 1 as the sum of four different unit fractions.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 1/2 is the largest unit fraction and 1/2+1/2=1, so replacing one makes sum < 1; (ii) 1/2 + 1/4 + 1/6 + 1/12 = 1', true],
                    ['(i) Because 1/2 + 1/3 = 1; (ii) 1/2 + 1/3 + 1/4 + 1/5 = 1', false],
                    ['(i) Because unit fractions cannot be added; (ii) 1/4 + 1/4 + 1/4 + 1/4 = 1', false],
                    ['(i) Because 1/3 is the largest unit fraction; (ii) 1/2 + 1/4 + 1/8 + 1/16 = 1', false],
                ],
                'solution' => "Step 1: Any unit fraction smaller than 1/2 makes 1/2 + (smaller) < 1.\nStep 2: 1/2 + 1/4 + 1/6 + 1/12 = 6/12 + 3/12 + 2/12 + 1/12 = 12/12 = 1.\nAnswer: (i) 1/2 is the largest unit fraction and 1/2+1/2=1, so replacing one makes sum < 1; (ii) 1/2 + 1/4 + 1/6 + 1/12 = 1",
            ],
            [
                'name' => "[Board S2] Q38. Case Study 3 — Historical Roots of Fractions (Page 182–183):\nAncient Indian texts such as the Bakshali manuscript (300 CE) and Brahmagupta’s Brahmasphutasiddhanta (628 CE) developed general fractions and their arithmetic rules.\n(i) What did ancient Egyptian fractions primarily use in their numerators?\n(ii) Which Indian mathematician formally codified general rules for adding and subtracting fractions in 628 CE?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 1 in the numerator (unit fractions); (ii) Brahmagupta', true],
                    ['(i) 10 in the numerator; (ii) Al-Hassar', false],
                    ['(i) Only mixed numbers; (ii) Aryabhata in 628 CE', false],
                    ['(i) Zero in the numerator; (ii) Bhaskara', false],
                ],
                'solution' => "Step 1: Ancient Egyptians primarily used unit fractions (1 in numerator).\nStep 2: Brahmagupta formally codified fraction addition/subtraction in 628 CE.\nAnswer: (i) 1 in the numerator (unit fractions); (ii) Brahmagupta",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Fractions, Board Set-2',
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
