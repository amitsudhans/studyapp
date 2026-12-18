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

class Class8MathsChapter6WeDistributeYetThingsMultiplyBoardSet1Seeder extends Seeder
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
            ['name' => 'Class 8', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Chapter 6: We Distribute, Yet Things Multiply', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => '[Board S1] Q1. If the product ab has both a and b increased by 1, by how much does the product increase?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['a + b + 1', true],
                    ['a + b', false],
                    ['ab + 1', false],
                    ['2(a + b)', false],
                ],
                'solution' => "Step 1: Expand (a + 1)(b + 1) = ab + a + b + 1.\nStep 2: Subtract ab: increase = a + b + 1.\nAnswer: a + b + 1",
            ],
            [
                'name' => '[Board S1] Q2. Using Identity 1, what is the expansion of (a + m)(b + n)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['ab + mb + an + mn', true],
                    ['ab + mn', false],
                    ['ab + ma + nb + mn', false],
                    ['ab + m + n', false],
                ],
                'solution' => "Step 1: (a + m)(b + n) = (a + m)b + (a + m)n = ab + mb + an + mn.\nAnswer: ab + mb + an + mn",
            ],
            [
                'name' => '[Board S1] Q3. Who gave the first explicit statement of the distributive property in Brāhmasphuṭasiddhānta (Verse 12.55), calling it khaṇḍa-guṇanam?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Brahmagupta', true],
                    ['Aryabhata', false],
                    ['Sridharacharya', false],
                    ['Bhaskaracharya', false],
                ],
                'solution' => "Step 1: Brahmagupta explicitly stated the distributive law in Brāhmasphuṭasiddhānta (Verse 12.55) as khaṇḍa-guṇanam (multiplication by parts).\nAnswer: Brahmagupta",
            ],
            [
                'name' => '[Board S1] Q4. Expand: (3a/2)(a − b + 1/5).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['(3/2)a^2 − (3/2)ab + (3/10)a', true],
                    ['(3/2)a^2 − b + 1/5', false],
                    ['(3/2)a^2 + (3/2)ab + (3/10)a', false],
                    ['(3/2)a − (3/2)ab + 3/10', false],
                ],
                'solution' => "Step 1: Multiply (3a/2) by each term: (3/2)a^2 − (3/2)ab + (3/10)a.\nAnswer: (3/2)a^2 − (3/2)ab + (3/10)a",
            ],
            [
                'name' => '[Board S1] Q5. What is 3874 × 11?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['42,614', true],
                    ['41,614', false],
                    ['42,514', false],
                    ['38,741', false],
                ],
                'solution' => "Step 1: 3874 × 11 = 38740 + 3874 = 42,614.\nAnswer: 42,614",
            ],
            [
                'name' => '[Board S1] Q6. Using Identity 1A, what is the expansion of (6x + 5)^2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['36x^2 + 60x + 25', true],
                    ['36x^2 + 25', false],
                    ['36x^2 + 30x + 25', false],
                    ['12x^2 + 60x + 25', false],
                ],
                'solution' => "Step 1: (6x)^2 + 2(6x)(5) + 5^2 = 36x^2 + 60x + 25.\nAnswer: 36x^2 + 60x + 25",
            ],
            [
                'name' => '[Board S1] Q7. Using Identity 1B, what is the value of 99^2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9801', true],
                    ['9899', false],
                    ['9901', false],
                    ['9701', false],
                ],
                'solution' => "Step 1: 99^2 = (100 − 1)^2 = 10000 − 200 + 1 = 9801.\nAnswer: 9801",
            ],
            [
                'name' => '[Board S1] Q8. Using Identity 1C, what is 45 × 55?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2475', true],
                    ['2525', false],
                    ['2425', false],
                    ['2500', false],
                ],
                'solution' => "Step 1: 45 × 55 = (50 − 5)(50 + 5) = 50^2 − 5^2 = 2500 − 25 = 2475.\nAnswer: 2475",
            ],
            [
                'name' => '[Board S1] Q9. Which is greater: (a − b)^2 or (b − a)^2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both are always equal', true],
                    ['(a − b)^2 is always greater', false],
                    ['(b − a)^2 is always greater', false],
                    ['Depends on whether a > b', false],
                ],
                'solution' => "Step 1: (a − b)^2 = a^2 − 2ab + b^2 and (b − a)^2 = b^2 − 2ba + a^2, which are identical.\nAnswer: Both are always equal",
            ],
            [
                'name' => '[Board S1] Q10. Express 100 as the difference of two squares.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['26^2 − 24^2', true],
                    ['25^2 − 15^2', false],
                    ['15^2 − 10^2', false],
                    ['20^2 − 10^2', false],
                ],
                'solution' => "Step 1: 26^2 − 24^2 = 676 − 576 = 100.\nAnswer: 26^2 − 24^2",
            ],
            [
                'name' => '[Board S1] Q11. Which of the following simplifications from Section 6.3 is CORRECT?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['(−q + 2)^2 = q^2 − 4q + 4', true],
                    ['(5m + 6n)^2 = 25m^2 + 36n^2', false],
                    ['5w^2 + 6w = 11w^2', false],
                    ['(a + 2)(b + 4) = ab + 8', false],
                ],
                'solution' => "Step 1: (−q + 2)^2 = (2 − q)^2 = 4 − 4q + q^2 = q^2 − 4q + 4 (correct).\nStep 2: The others omit the 2ab term, add unlike terms, or omit cross terms.\nAnswer: (−q + 2)^2 = q^2 − 4q + 4",
            ],
            [
                'name' => '[Board S1] Q12. In the circle pattern on p. 150–152 where Step k has k^2 + 2k circles, how many circles are in Step 15?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['255', true],
                    ['225', false],
                    ['240', false],
                    ['120', false],
                ],
                'solution' => "Step 1: Substitute k = 15 into k^2 + 2k: 15^2 + 2(15) = 225 + 30 = 255.\nAnswer: 255",
            ],
            [
                'name' => '[Board S1] Q13. Expand: (3a − 9b)(3a + 9b).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9a^2 − 81b^2', true],
                    ['9a^2 + 81b^2', false],
                    ['3a^2 − 9b^2', false],
                    ['9a^2 − 54ab + 81b^2', false],
                ],
                'solution' => "Step 1: Use (x − y)(x + y) = x^2 − y^2: (3a)^2 − (9b)^2 = 9a^2 − 81b^2.\nAnswer: 9a^2 − 81b^2",
            ],
            [
                'name' => '[Board S1] Q14. Which algebraic expression represents "The sum of the squares of two consecutive numbers"?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['m^2 + (m + 1)^2', true],
                    ['(m + (m + 1))^2', false],
                    ['m^2 + 1', false],
                    ['(m + n)^2', false],
                ],
                'solution' => "Step 1: Two consecutive numbers are m and m + 1; the sum of their squares is m^2 + (m + 1)^2.\nAnswer: m^2 + (m + 1)^2",
            ],
            [
                'name' => '[Board S1] Q15. In any 2 × 2 square on a calendar (a, a+1, a+7, a+8), what is the constant difference between the two diagonal products?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7', true],
                    ['1', false],
                    ['8', false],
                    ['14', false],
                ],
                'solution' => "Step 1: (a + 7)(a + 1) − a(a + 8) = (a^2 + 8a + 7) − (a^2 + 8a) = 7.\nAnswer: 7",
            ],
            [
                'name' => '[Board S1] Q16. Choose any three consecutive numbers, square the middle one, and subtract the product of the other two: n^2 − (n − 1)(n + 1). What is the result?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Always 1', true],
                    ['Always 0', false],
                    ['Always n', false],
                    ['Always −1', false],
                ],
                'solution' => "Step 1: n^2 − (n^2 − 1) = n^2 − n^2 + 1 = 1.\nAnswer: Always 1",
            ],
            [
                'name' => '[Board S1] Q17. Without fully computing, which is larger: 14 × 26 or 16 × 24?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['16 × 24 (larger by 20)', true],
                    ['14 × 26 (larger by 20)', false],
                    ['Both are equal', false],
                    ['16 × 24 (larger by 4)', false],
                ],
                'solution' => "Step 1: 14 × 26 = (16 − 2)(24 + 2) = 16×24 + 32 − 48 − 4 = 16×24 − 20.\nStep 2: Thus 16 × 24 is larger by 20.\nAnswer: 16 × 24 (larger by 20)",
            ],
            [
                'name' => '[Board S1] Q18. What is the next identity in the pattern: (a−b)(a+b) = a^2−b^2, (a−b)(a^2+ab+b^2) = a^3−b^3, (a−b)(a^3+a^2b+ab^2+b^3) = a^4−b^4?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['(a − b)(a^4 + a^3b + a^2b^2 + ab^3 + b^4) = a^5 − b^5', true],
                    ['(a − b)(a^4 + b^4) = a^5 − b^5', false],
                    ['(a + b)(a^4 + a^3b + a^2b^2 + ab^3 + b^4) = a^5 + b^5', false],
                    ['(a − b)^5 = a^5 − b^5', false],
                ],
                'solution' => "Step 1: Continuing the pattern increases each degree by 1: (a − b)(a^4 + a^3b + a^2b^2 + ab^3 + b^4) = a^5 − b^5.\nAnswer: (a − b)(a^4 + a^3b + a^2b^2 + ab^3 + b^4) = a^5 − b^5",
            ],
            [
                'name' => '[Board S1] Q19. Assertion (A): For any two numbers a and b, 2(a^2 + b^2) = (a + b)^2 + (a − b)^2. Reason (R): Expanding both squares gives (a^2 + 2ab + b^2) + (a^2 − 2ab + b^2) = 2a^2 + 2b^2.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', true],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is true but Reason (R) is false.', false],
                    ['Assertion (A) is false but Reason (R) is true.', false],
                ],
                'solution' => "Step 1: The +2ab and −2ab terms cancel, leaving 2a^2 + 2b^2 = 2(a^2 + b^2).\nStep 2: Both A and R are true and R explains A.\nAnswer: Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).",
            ],
            [
                'name' => '[Board S1] Q20. Assertion (A): (a + b)^2 is ALWAYS strictly greater than a^2 + b^2 for any two integers a and b. Reason (R): (a + b)^2 − (a^2 + b^2) = 2ab.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', false],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is true but Reason (R) is false.', false],
                    ['Assertion (A) is false but Reason (R) is true.', true],
                ],
                'solution' => "Step 1: If a = 0 or b = 0, 2ab = 0 (equal); if a and b have opposite signs, 2ab < 0 (so (a+b)^2 < a^2+b^2). Thus Assertion (A) is false.\nStep 2: Reason (R) is true.\nAnswer: Assertion (A) is false but Reason (R) is true.",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S1] Q21. Use Identity 1 to expand: (i) (a − 2)(b + 3) and (ii) (a − 3)(b − 4).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(i) ab + 3a − 2b − 6; (ii) ab − 4a − 3b + 12', true],
                    ['(i) ab − 3a + 2b − 6; (ii) ab − 4a − 3b − 12', false],
                    ['(i) ab + 3a − 2b + 6; (ii) ab + 4a + 3b + 12', false],
                    ['(i) ab − 6; (ii) ab + 12', false],
                ],
                'solution' => "Step 1: (a − 2)(b + 3) = ab + 3a − 2b − 6.\nStep 2: (a − 3)(b − 4) = ab − 4a − 3b + 12.\nAnswer: (i) ab + 3a − 2b − 6; (ii) ab − 4a − 3b + 12",
            ],
            [
                'name' => '[Board S1] Q22. Find 3 pairs of integers (a, b) where the product ab remains unchanged when a is increased by 2 and b is decreased by 4.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(1, 6), (2, 8), (3, 10) (satisfying b = 2a + 4)', true],
                    ['(1, 4), (2, 6), (3, 8)', false],
                    ['(2, 4), (4, 8), (6, 12)', false],
                    ['(1, 2), (2, 4), (3, 6)', false],
                ],
                'solution' => "Step 1: Set (a + 2)(b − 4) = ab -> ab − 4a + 2b − 8 = ab -> 2b = 4a + 8 -> b = 2a + 4.\nStep 2: Taking a = 1, 2, 3 gives (1, 6), (2, 8), (3, 10).\nAnswer: (1, 6), (2, 8), (3, 10) (satisfying b = 2a + 4)",
            ],
            [
                'name' => '[Board S1] Q23. Evaluate in one line using fast multiplication: (i) 495 × 11 and (ii) 9734 × 99.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(i) 5445, (ii) 963,666', true],
                    ['(i) 5435, (ii) 963,666', false],
                    ['(i) 5445, (ii) 973,301', false],
                    ['(i) 4995, (ii) 962,666', false],
                ],
                'solution' => "Step 1: 495 × 11 = 4950 + 495 = 5445.\nStep 2: 9734 × 99 = 9734(100 − 1) = 973400 − 9734 = 963,666.\nAnswer: (i) 5445, (ii) 963,666",
            ],
            [
                'name' => '[Board S1] Q24. Using Sridharacharya’s method a^2 = (a + b)(a − b) + b^2, compute 31^2 and 197^2.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['31^2 = 961 and 197^2 = 38,809', true],
                    ['31^2 = 960 and 197^2 = 38,800', false],
                    ['31^2 = 961 and 197^2 = 39,809', false],
                    ['31^2 = 931 and 197^2 = 38,809', false],
                ],
                'solution' => "Step 1: 31^2 = (31 + 1)(31 − 1) + 1^2 = 32 × 30 + 1 = 961.\nStep 2: 197^2 = (197 + 3)(197 − 3) + 3^2 = 200 × 194 + 9 = 38,809.\nAnswer: 31^2 = 961 and 197^2 = 38,809",
            ],
            [
                'name' => '[Board S1] Q25. Spot the mistakes in Box 4 and Box 6 on p. 150: (i) (5m + 6n)^2 = 25m^2 + 36n^2 and (ii) 3a(2b × 3c) = 6ab × 9ac = 54a^2bc. Write the correct expressions.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(i) 25m^2 + 60mn + 36n^2; (ii) 18abc', true],
                    ['(i) 25m^2 + 30mn + 36n^2; (ii) 18abc', false],
                    ['(i) 25m^2 + 60mn + 36n^2; (ii) 54abc', false],
                    ['(i) 5m^2 + 60mn + 6n^2; (ii) 18a^2bc', false],
                ],
                'solution' => "Step 1: (5m + 6n)^2 = 25m^2 + 2(5m)(6n) + 36n^2 = 25m^2 + 60mn + 36n^2.\nStep 2: Multiplication does not distribute over multiplication: 3a(2b × 3c) = 3a(6bc) = 18abc.\nAnswer: (i) 25m^2 + 60mn + 36n^2; (ii) 18abc",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S1] Q26. Expand and simplify: (i) (a + ab − 3b^2)(4 + b) and (ii) (4y + 7)(y + 11z − 3).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) 4a + 5ab + ab^2 − 12b^2 − 3b^3; (ii) 4y^2 + 44yz + 77z − 5y − 21', true],
                    ['(i) 4a + 4ab + ab^2 − 12b^2 − 3b^3; (ii) 4y^2 + 44yz + 77z + 5y − 21', false],
                    ['(i) 4a + 5ab − 12b^2 − 3b^3; (ii) 4y^2 + 44yz − 5y − 21', false],
                    ['(i) 4a + 5ab + ab^2 + 12b^2 − 3b^3; (ii) 4y^2 + 44yz + 77z − 19y − 21', false],
                ],
                'solution' => "Step 1: (i) 4(a + ab − 3b^2) + b(a + ab − 3b^2) = 4a + 4ab − 12b^2 + ab + ab^2 − 3b^3 = 4a + 5ab + ab^2 − 12b^2 − 3b^3.\nStep 2: (ii) 4y(y + 11z − 3) + 7(y + 11z − 3) = 4y^2 + 44yz − 12y + 7y + 77z − 21 = 4y^2 + 44yz + 77z − 5y − 21.\nAnswer: (i) 4a + 5ab + ab^2 − 12b^2 − 3b^3; (ii) 4y^2 + 44yz + 77z − 5y − 21",
            ],
            [
                'name' => '[Board S1] Q27. Compute using the suggested identity: (i) 46^2 (Identity 1A), (ii) 397 × 403 (Identity 1C), (iii) 91^2 (Identity 1B).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) 2116, (ii) 159,991, (iii) 8281', true],
                    ['(i) 2116, (ii) 160,009, (iii) 8281', false],
                    ['(i) 2016, (ii) 159,991, (iii) 8181', false],
                    ['(i) 2116, (ii) 159,991, (iii) 8291', false],
                ],
                'solution' => "Step 1: (i) (40 + 6)^2 = 1600 + 480 + 36 = 2116.\nStep 2: (ii) (400 − 3)(400 + 3) = 160000 − 9 = 159,991.\nStep 3: (iii) (100 − 9)^2 = 10000 − 1800 + 81 = 8281.\nAnswer: (i) 2116, (ii) 159,991, (iii) 8281",
            ],
            [
                'name' => '[Board S1] Q28. Find each product: (i) (p − 1)(p + 11), (ii) −(2y + 5)(3y + 4), and (iii) (2x − 1/2)^2.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) p^2 + 10p − 11; (ii) −6y^2 − 23y − 20; (iii) 4x^2 − 2x + 1/4', true],
                    ['(i) p^2 − 10p − 11; (ii) −6y^2 + 23y + 20; (iii) 4x^2 − x + 1/4', false],
                    ['(i) p^2 + 10p − 11; (ii) −6y^2 − 23y + 20; (iii) 4x^2 − 2x − 1/4', false],
                    ['(i) p^2 + 12p − 11; (ii) −6y^2 − 7y − 20; (iii) 4x^2 − 2x + 1/4', false],
                ],
                'solution' => "Step 1: (i) p^2 + 11p − p − 11 = p^2 + 10p − 11.\nStep 2: (ii) −(6y^2 + 8y + 15y + 20) = −6y^2 − 23y − 20.\nStep 3: (iii) (2x)^2 − 2(2x)(1/2) + (1/2)^2 = 4x^2 − 2x + 1/4.\nAnswer: (i) p^2 + 10p − 11; (ii) −6y^2 − 23y − 20; (iii) 4x^2 − 2x + 1/4",
            ],
            [
                'name' => '[Board S1] Q29. Expand: (i) (7y − 3/(4z))^2 and (ii) (a + b)(a^2 + 2ab + b^2).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) 49y^2 − 21y/(2z) + 9/(16z^2); (ii) a^3 + 3a^2b + 3ab^2 + b^3', true],
                    ['(i) 49y^2 − 21y/(4z) + 9/(16z^2); (ii) a^3 + b^3', false],
                    ['(i) 49y^2 + 21y/(2z) + 9/(16z^2); (ii) a^3 + 2a^2b + 2ab^2 + b^3', false],
                    ['(i) 7y^2 − 21y/(2z) + 9/(4z^2); (ii) a^3 + 3a^2b + 3ab^2 + b^3', false],
                ],
                'solution' => "Step 1: (i) (7y)^2 − 2(7y)(3/(4z)) + (3/(4z))^2 = 49y^2 − 21y/(2z) + 9/(16z^2).\nStep 2: (ii) a(a^2+2ab+b^2) + b(a^2+2ab+b^2) = a^3 + 3a^2b + 3ab^2 + b^3.\nAnswer: (i) 49y^2 − 21y/(2z) + 9/(16z^2); (ii) a^3 + 3a^2b + 3ab^2 + b^3",
            ],
            [
                'name' => '[Board S1] Q30. A number n1 leaves remainder 3 when divided by 7, and n2 leaves remainder 5 when divided by 7. Find the remainders when (i) n1 + n2, (ii) n2 − n1, and (iii) n1 × n2 are divided by 7.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) 1, (ii) 2, (iii) 1', true],
                    ['(i) 8, (ii) 2, (iii) 15', false],
                    ['(i) 1, (ii) 5, (iii) 1', false],
                    ['(i) 2, (ii) 1, (iii) 3', false],
                ],
                'solution' => "Step 1: Let n1 = 7a + 3 and n2 = 7b + 5.\nStep 2: (i) n1 + n2 = 7(a + b) + 8 = 7(a + b + 1) + 1 -> remainder 1.\nStep 3: (ii) n2 − n1 = 7(b − a) + 2 -> remainder 2.\nStep 4: (iii) n1 × n2 = (7a + 3)(7b + 5) = 7(7ab + 5a + 3b) + 15 = 7(...) + 1 -> remainder 1.\nAnswer: (i) 1, (ii) 2, (iii) 1",
            ],
            [
                'name' => '[Board S1] Q31. What is the algebraic expression for: "Add any two numbers a and b, and multiply this by half of their sum"? Prove it equals half of the square of their sum.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a + b) × (1/2)(a + b) = (1/2)(a + b)^2', true],
                    ['(a + b) + (1/2)(a + b) = (3/2)(a + b)', false],
                    ['(a × b) × (1/2)(a + b)', false],
                    ['(1/2)(a^2 + b^2)', false],
                ],
                'solution' => "Step 1: Sum = a + b; half of sum = (1/2)(a + b).\nStep 2: Product = (a + b) × (1/2)(a + b) = (1/2)(a + b)^2.\nAnswer: (a + b) × (1/2)(a + b) = (1/2)(a + b)^2",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S1] Q32. Verify which of the four statements in Figure it Out Q5 (p. 155) are True or False: (i) (k+1)(k+2)−(k+3) is always 2; (ii) (2q+1)(2q−3) is a multiple of 4; (iii) Squares of even numbers are multiples of 4, and squares of odd numbers are 1 more than multiples of 8; (iv) (6n+2)^2−(4n+3)^2 is 5 less than a square number.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) False, (ii) False, (iii) True, (iv) False', true],
                    ['(i) False, (ii) True, (iii) True, (iv) False', false],
                    ['(i) True, (ii) False, (iii) True, (iv) False', false],
                    ['(i) False, (ii) False, (iii) False, (iv) True', false],
                ],
                'solution' => "Step 1: (i) (k+1)(k+2)−(k+3) = k^2+2k−1 (False, e.g., at k=2 it is 7).\nStep 2: (ii) (2q+1)(2q−3) = 4q^2−4q−3 (odd, so False).\nStep 3: (iii) (2n)^2 = 4n^2 (mult of 4) and (2n+1)^2 = 4n(n+1)+1 = 8k+1 (since n(n+1) is even) -> True.\nStep 4: (iv) (6n+2)^2−(4n+3)^2 = 20n^2−5 (at n=1, 15 is 1 less than 16, not 5 less than a square; 20n^2 is not always a square) -> False.\nAnswer: (i) False, (ii) False, (iii) True, (iv) False",
            ],
            [
                'name' => '[Board S1] Q33. In the 3 × 3 multiplication grid around pq (p. 142, Q1), write all 9 entries in terms of p and q, and also compute the 5 squares in Figure it Out Q3 (p. 149): 406^2, 72^2, 145^2, 1097^2, 124^2.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Grid: (p−1)(q−1),(p−1)q,(p−1)(q+1) / p(q−1),pq,p(q+1) / (p+1)(q−1),(p+1)q,(p+1)(q+1); Squares: 164836, 5184, 21025, 1203409, 15376', true],
                    ['Squares: 164836, 5184, 21025, 1203409, 15374', false],
                    ['Squares: 164836, 5084, 21025, 1203409, 15376', false],
                    ['Grid middle row: p−1, pq, p+1', false],
                ],
                'solution' => "Step 1: Rows are p−1, p, p+1 and columns are q−1, q, q+1.\nStep 2: 406^2 = (400+6)^2 = 164,836; 72^2 = (70+2)^2 = 5,184; 145^2 = (140+5)^2 = 21,025; 1097^2 = (1100−3)^2 = 1,203,409; 124^2 = (120+4)^2 = 15,376.\nAnswer: Grid: (p−1)(q−1),(p−1)q,(p−1)(q+1) / p(q−1),pq,p(q+1) / (p+1)(q−1),(p+1)q,(p+1)(q+1); Squares: 164836, 5184, 21025, 1203409, 15376",
            ],
            [
                'name' => '[Board S1] Q34. For the three rectangles of dimensions x by y in Fig. 1 (p. 153–154), verify that Anusha’s method (x^2 − xy), Vaishnavi’s method (x(x + 2y) − 3xy), and Aditya’s method (2x((x − y)/2)) all simplify to the same expression, and evaluate the area when x = 8 and y = 3.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['All three simplify to x^2 − xy = x(x − y); for x = 8, y = 3, Area = 40 sq. units', true],
                    ['All three simplify to x^2 + xy; Area = 88 sq. units', false],
                    ['Vaishnavi’s method gives x^2 − 2xy; Area = 16 sq. units', false],
                    ['All three simplify to x^2 − xy; Area = 55 sq. units', false],
                ],
                'solution' => "Step 1: Anusha: x^2 − xy.\nStep 2: Vaishnavi: x(x + 2y) − 3xy = x^2 + 2xy − 3xy = x^2 − xy.\nStep 3: Aditya: 2x((x − y)/2) = x(x − y) = x^2 − xy.\nStep 4: At x = 8, y = 3: 8(8 − 3) = 8 × 5 = 40 sq. units.\nAnswer: All three simplify to x^2 − xy = x(x − y); for x = 8, y = 3, Area = 40 sq. units",
            ],
            [
                'name' => '[Board S1] Q35. Prove Tadang’s and Yusuf’s identity (m + n)^2 − 4mn = (n − m)^2 by expanding both sides, and also expand the dashed L-shaped region’s area (p − r)(s − r) on p. 154, calculating its value for p = 6, r = 3.5, s = 9.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Both sides equal m^2 − 2mn + n^2; L-region = ps − pr − sr + r^2 = 13.75 sq. units', true],
                    ['Both sides equal m^2 + 2mn + n^2; L-region = 27.5 sq. units', false],
                    ['(m+n)^2 − 4mn = m^2 − n^2; L-region = 13.75 sq. units', false],
                    ['L-region = ps − pr − sr − r^2 = 10.25 sq. units', false],
                ],
                'solution' => "Step 1: (m + n)^2 − 4mn = m^2 + 2mn + n^2 − 4mn = m^2 − 2mn + n^2 = (n − m)^2.\nStep 2: Dashed region = (p − r)(s − r) = ps − pr − sr + r^2.\nStep 3: At p = 6, r = 3.5, s = 9: (6 − 3.5)(9 − 3.5) = 2.5 × 5.5 = 13.75 sq. units.\nAnswer: Both sides equal m^2 − 2mn + n^2; L-region = ps − pr − sr + r^2 = 13.75 sq. units",
            ],

            // Section E: 3 Case Study Questions (4 marks each)
            [
                'name' => '[Board S1] Q36. Case Study — Dhauli Park Walking Path (p. 156, Q10): A rectangular park in Dhauli contains two square green plots each of area g^2 sq. ft., surrounded by a walking path of uniform width w ft. (including between the two plots? Note: length = w + g + 2w + g + w = 2g + 4w, breadth = g + 2w). Find the simplified algebraic expression for the tiled walking path area.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['8w(w + g) sq. ft.', true],
                    ['4w(w + g) sq. ft.', false],
                    ['2g^2 + 8w^2 sq. ft.', false],
                    ['8w^2 + 4wg sq. ft.', false],
                ],
                'solution' => "Step 1: Area of park = (2g + 4w)(g + 2w) = 2g^2 + 8wg + 8w^2.\nStep 2: Subtract the two square plots (2g^2): Area to be tiled = 8w^2 + 8wg = 8w(w + g) sq. ft.\nAnswer: 8w(w + g) sq. ft.",
            ],
            [
                'name' => '[Board S1] Q37. Case Study — Square Tile Border Pattern (p. 152–153): A square border of tiles has 8 tiles in Step 1 (3^2 − 1^2), 12 in Step 2 (4^2 − 2^2), and 16 in Step 3 (5^2 − 3^2). Find the number of tiles in Step 10 and the general formula for Step n.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Step 10 = 44 tiles (12^2 − 10^2); Step n = (n + 2)^2 − n^2 = 4n + 4', true],
                    ['Step 10 = 40 tiles; Step n = 4n', false],
                    ['Step 10 = 100 tiles; Step n = n^2', false],
                    ['Step 10 = 48 tiles; Step n = (n + 2)^2', false],
                ],
                'solution' => "Step 1: At Step n, outer square is (n + 2)^2 and inner hole is n^2, so tiles = (n + 2)^2 − n^2 = 4n + 4.\nStep 2: At Step 10: 12^2 − 10^2 = 144 − 100 = 44 tiles (or 4×10 + 4 = 44).\nAnswer: Step 10 = 44 tiles (12^2 − 10^2); Step n = (n + 2)^2 − n^2 = 4n + 4",
            ],
            [
                'name' => '[Board S1] Q38. Case Study — Growing Dot/Unit Patterns (p. 156, Q11): Two sequences of unit squares are given: Pattern (a) has 9, 16, 25 units in Steps 1, 2, 3; Pattern (b) has 5, 11, 19 units in Steps 1, 2, 3. Find the formulas for Step y and the counts at Step 10.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) (y + 2)^2, Step 10 = 144; (b) (y + 1)^2 + y, Step 10 = 131', true],
                    ['(a) (y + 1)^2, Step 10 = 121; (b) y^2 + y, Step 10 = 110', false],
                    ['(a) (y + 2)^2, Step 10 = 100; (b) (y + 1)^2 + y, Step 10 = 121', false],
                    ['(a) y^2 + 8, Step 10 = 108; (b) (y + 1)^2 + 1, Step 10 = 122', false],
                ],
                'solution' => "Step 1: Pattern (a): 3^2, 4^2, 5^2 -> (y + 2)^2; at y = 10, 12^2 = 144.\nStep 2: Pattern (b): 2^2+1, 3^2+2, 4^2+3 -> (y + 1)^2 + y; at y = 10, 11^2 + 10 = 131.\nAnswer: (a) (y + 2)^2, Step 10 = 144; (b) (y + 1)^2 + y, Step 10 = 131",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'We Distribute, Yet Things Multiply, Board Set-1',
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
