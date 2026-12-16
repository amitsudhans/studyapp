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

class Class9MathsChapter8SequencesBoardSet1Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 1 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 8: Predicting What Comes Next: Exploring Sequences and Progressions.
     */
    public function run(): void
    {
        $admin = User::whereHas('profile', fn ($q) => $q->where('type', 3))->first()
            ?? User::find(2);

        if (! $admin) {
            return;
        }

        $syllabus = Syllabus::firstOrCreate(['name' => 'CBSE/NCERT']);
        $standard = Standard::firstOrCreate(
            ['name' => 'Class 9', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(
            ['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]
        );
        $chapter = Chapter::firstOrCreate(
            [
                'name' => 'Chapter 8: Predicting What Comes Next: Exploring Sequences and Progressions',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $secA = 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)';
        $secB = 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)';
        $secC = 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)';
        $secD = 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)';
        $secE = 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)';

        $questionsData = [
            // Section A: 18 MCQs + 2 Assertion–Reason (1 Mark each = 20 Marks)
            [
                'name' => '[Board S1] Which of the following is the sequence of triangular numbers (Section 8.1)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Triangular numbers are the sums of the first n natural numbers: 1, 1+2=3, 1+2+3=6, 1+2+3+4=10, 15, 21, …',
                'options' => [
                    ['1, 3, 6, 10, 15, …', true],
                    ['1, 3, 5, 7, 9, …', false],
                    ['1, 4, 9, 16, 25, …', false],
                    ['1, 2, 4, 8, 16, …', false],
                ],
            ],
            [
                'name' => '[Board S1] The sum of the first n odd natural numbers forms the sequence of (Fig. 8.2):',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 = 1², 1+3 = 4 = 2², 1+3+5 = 9 = 3², … which gives the square numbers.',
                'options' => [
                    ['Square numbers', true],
                    ['Triangular numbers', false],
                    ['Virahānka–Fibonacci numbers', false],
                    ['Prime numbers', false],
                ],
            ],
            [
                'name' => '[Board S1] For the sequence 1, 4, 7, 10, 13, …, what is the 6th term?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Each term increases by 3. So the 6th term is 13 + 3 = 16.',
                'options' => [
                    ['16', true],
                    ['15', false],
                    ['17', false],
                    ['19', false],
                ],
            ],
            [
                'name' => '[Board S1] Which of the following is a finite sequence?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6, 12, 24, 48, 96 has exactly 5 terms, so it is a finite sequence.',
                'options' => [
                    ['6, 12, 24, 48, 96', true],
                    ['1, 2, 3, 4, 5, …', false],
                    ['1, 1/2, 1/3, 1/4, …', false],
                    ['1, 3, 5, 7, 9, …', false],
                ],
            ],
            [
                'name' => '[Board S1] For the explicit rule uₙ = 2n − 1 (odd numbers), what is u₅₃ (Example 1)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'u₅₃ = 2(53) − 1 = 106 − 1 = 105.',
                'options' => [
                    ['105', true],
                    ['107', false],
                    ['103', false],
                    ['106', false],
                ],
            ],
            [
                'name' => '[Board S1] For the sequence sₙ = 5n − 2, which term is 308 (Example 2)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5n − 2 = 308 ⇒ 5n = 310 ⇒ n = 62.',
                'options' => [
                    ['62nd term', true],
                    ['60th term', false],
                    ['61st term', false],
                    ['63rd term', false],
                ],
            ],
            [
                'name' => '[Board S1] In the sequence tₙ = 3n − 7, what is the first term t₁?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 't₁ = 3(1) − 7 = −4.',
                'options' => [
                    ['−4', true],
                    ['−1', false],
                    ['4', false],
                    ['−10', false],
                ],
            ],
            [
                'name' => '[Board S1] For the explicit rule tₙ = 5n − 3 (Ex Set 8.1 Q2), what is t₁₀?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 't₁₀ = 5(10) − 3 = 50 − 3 = 47.',
                'options' => [
                    ['47', true],
                    ['53', false],
                    ['45', false],
                    ['50', false],
                ],
            ],
            [
                'name' => '[Board S1] The Virahānka–Fibonacci sequence starts with V₁ = 1, V₂ = 2 and satisfies Vₙ = Vₙ₋₁ + Vₙ₋₂. What is V₆?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'V₁=1, V₂=2, V₃=3, V₄=5, V₅=8, V₆=13.',
                'options' => [
                    ['13', true],
                    ['8', false],
                    ['21', false],
                    ['11', false],
                ],
            ],
            [
                'name' => '[Board S1] Which ancient Indian text by Virahānka (7th century CE) studied the sequence 1, 2, 3, 5, 8, 13, … in the context of Prakrit meter?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Virahānka described the sequence in Vṛttajātisamuchaya (7th century CE).',
                'options' => [
                    ['Vṛttajātisamuchaya', true],
                    ['Āryabhaṭīya', false],
                    ['Līlāvatī', false],
                    ['Brāhmasphuṭasiddhānta', false],
                ],
            ],
            [
                'name' => '[Board S1] When the terms (n, tₙ) of an Arithmetic Progression (AP) are plotted on a coordinate plane (Fig. 8.4), they lie on a:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Because tₙ = a + (n − 1)d is linear in n, the points (n, tₙ) lie on a straight line.',
                'options' => [
                    ['Straight line', true],
                    ['Circle', false],
                    ['Parabola', false],
                    ['Zigzag curve', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the common difference d of the AP 11, 7, 3, −1, −5, …?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'd = 7 − 11 = −4.',
                'options' => [
                    ['−4', true],
                    ['4', false],
                    ['−3', false],
                    ['3', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the general (n-th) term formula for an Arithmetic Progression with first term a and common difference d?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 8.4: tₙ = a + (n − 1)d.',
                'options' => [
                    ['tₙ = a + (n − 1)d', true],
                    ['tₙ = a + nd', false],
                    ['tₙ = a·dⁿ⁻¹', false],
                    ['tₙ = n(n + 1)/2', false],
                ],
            ],
            [
                'name' => '[Board S1] The formula Sₙ = n(n + 1)/2 for the sum of the first n natural numbers gives S₁₀ equal to:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'S₁₀ = 10 × 11 / 2 = 55.',
                'options' => [
                    ['55', true],
                    ['50', false],
                    ['65', false],
                    ['45', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the 10th term of the AP 3, 8, 13, 18, … (Ex Set 8.2 Q1)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a = 3, d = 5 ⇒ t₁₀ = 3 + 9(5) = 48.',
                'options' => [
                    ['48', true],
                    ['53', false],
                    ['43', false],
                    ['50', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the common ratio r of the Geometric Progression 1, −1, 1, −1, 1, … (Example 8)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'r = (−1)/1 = −1.',
                'options' => [
                    ['−1', true],
                    ['1', false],
                    ['0', false],
                    ['2', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the explicit formula for the GP 3, 6, 12, 24, 48, …?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Here a = 3 and r = 2, so tₙ = 3 × 2ⁿ⁻¹.',
                'options' => [
                    ['tₙ = 3 × 2ⁿ⁻¹', true],
                    ['tₙ = 2 × 3ⁿ⁻¹', false],
                    ['tₙ = 3 × 2ⁿ', false],
                    ['tₙ = 3 + 2(n − 1)', false],
                ],
            ],
            [
                'name' => '[Board S1] In the Sierpiński triangle (Section 8.6.1), if stage 0 has 1 black triangle, how many black triangles are there at stage 3?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'At stage n there are 3ⁿ black triangles. For n = 3, 3³ = 27.',
                'options' => [
                    ['27', true],
                    ['9', false],
                    ['81', false],
                    ['18', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): 471 is not a term of the sequence sₙ = 5n − 2. Reason (R): Solving 5n − 2 = 471 gives n = 94.6, which is not a natural number.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R correctly explains A (Example 2).',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): When plotted on a graph, the terms of a GP always lie on a straight line. Reason (R): In a GP, the ratio of consecutive terms is constant.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (GP graphs curve exponentially, not linearly; Fig. 8.9–8.10). R is true.',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S1] Write the first 5 terms of the sequence defined by tₙ = 3n − 4 (Ex Set 8.1 Q1i).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'For n = 1, 2, 3, 4, 5: t₁=−1, t₂=2, t₃=5, t₄=8, t₅=11.',
                'options' => [
                    ['−1, 2, 5, 8, 11', true],
                    ['−1, 3, 7, 11, 15', false],
                    ['−4, −1, 2, 5, 8', false],
                    ['2, 5, 8, 11, 14', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the first 4 terms of the recursive sequence s₁ = 3, sₙ = sₙ₋₁(sₙ₋₁ − 1) (Example 4).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 's₁ = 3, s₂ = 3×2 = 6, s₃ = 6×5 = 30, s₄ = 30×29 = 870.',
                'options' => [
                    ['3, 6, 30, 870', true],
                    ['3, 6, 18, 54', false],
                    ['3, 9, 27, 81', false],
                    ['3, 6, 24, 120', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the explicit rule for the AP 2, 5, 8, 11, … (p.182).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'a = 2, d = 3 ⇒ tₙ = 2 + (n − 1)(3) = 3n − 1.',
                'options' => [
                    ['tₙ = 3n − 1', true],
                    ['tₙ = 3n + 1', false],
                    ['tₙ = 2n + 3', false],
                    ['tₙ = 3n − 2', false],
                ],
            ],
            [
                'name' => '[Board S1] In the AP 21, 18, 15, …, which term is 0 (Ex Set 8.2 Q2)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'a = 21, d = −3 ⇒ 21 + (n − 1)(−3) = 0 ⇒ n − 1 = 7 ⇒ n = 8.',
                'options' => [
                    ['8th term', true],
                    ['7th term', false],
                    ['9th term', false],
                    ['6th term', false],
                ],
            ],
            [
                'name' => '[Board S1] In a GP, the common ratio is r = 2 and the 8th term is t₈ = 192. Find the 12th term t₁₂ (Ex Set 8.3 Q1).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 't₁₂ = t₈ × r⁴ = 192 × 2⁴ = 192 × 16 = 3072.',
                'options' => [
                    ['3072', true],
                    ['1536', false],
                    ['6144', false],
                    ['768', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S1] For the sequence tₙ = 3n − 7, determine whether 332 and 557 are terms of the sequence, and if so, find their positions.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '3n − 7 = 332 ⇒ 3n = 339 ⇒ n = 113. 3n − 7 = 557 ⇒ 3n = 564 ⇒ n = 188. Both are terms: 113th and 188th.',
                'options' => [
                    ['Both; 113th and 188th terms', true],
                    ['Only 332 (113th term)', false],
                    ['Only 557 (188th term)', false],
                    ['Both; 112th and 187th terms', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the first 5 terms of the sequence t₁ = −5, tₙ₊₁ = tₙ + 3, and determine which term is 52 (Ex Set 8.1 Q5).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'First 5 terms: −5, −2, 1, 4, 7. Also tₙ = −5 + 3(n − 1) = 3n − 8. Setting 3n − 8 = 52 ⇒ 3n = 60 ⇒ n = 20.',
                'options' => [
                    ['−5, −2, 1, 4, 7; 20th term', true],
                    ['−5, −2, 1, 4, 7; 19th term', false],
                    ['−5, −3, −1, 1, 3; 20th term', false],
                    ['−5, −2, 1, 4, 7; 21st term', false],
                ],
            ],
            [
                'name' => '[Board S1] An AP consists of 50 terms, of which the 3rd term is 12 and the last (50th) term is 106. Find the 29th term (Ex Set 8.2 Q4).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 't₅₀ − t₃ = 47d = 106 − 12 = 94 ⇒ d = 2. Then a = 12 − 2(2) = 8. So t₂₉ = 8 + 28(2) = 64.',
                'options' => [
                    ['64', true],
                    ['62', false],
                    ['66', false],
                    ['60', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the sum 25 + 26 + 27 + … + 58 using the formula Sₙ = n(n + 1)/2 (Section 8.5).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'S₅₈ − S₂₄ = (58×59)/2 − (24×25)/2 = 1711 − 300 = 1411.',
                'options' => [
                    ['1411', true],
                    ['1436', false],
                    ['1386', false],
                    ['1450', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the explicit formula and the position of the term 4374 in the GP 2, 6, 18, … (Ex Set 8.3 Q4).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'a = 2, r = 3 ⇒ tₙ = 2 × 3ⁿ⁻¹. Setting 2 × 3ⁿ⁻¹ = 4374 ⇒ 3ⁿ⁻¹ = 2187 = 3⁷ ⇒ n − 1 = 7 ⇒ n = 8.',
                'options' => [
                    ['tₙ = 2 × 3ⁿ⁻¹; 8th term', true],
                    ['tₙ = 2 × 3ⁿ⁻¹; 7th term', false],
                    ['tₙ = 3 × 2ⁿ⁻¹; 8th term', false],
                    ['tₙ = 2 × 3ⁿ; 8th term', false],
                ],
            ],
            [
                'name' => '[Board S1] Which term of the GP 2, 2√2, 4, … is 128 (Ex Set 8.3 Q6)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'a = 2, r = √2. 2 × (√2)ⁿ⁻¹ = 128 ⇒ (√2)ⁿ⁻¹ = 64 = 2⁶ = (√2)¹² ⇒ n − 1 = 12 ⇒ n = 13.',
                'options' => [
                    ['13th term', true],
                    ['12th term', false],
                    ['14th term', false],
                    ['7th term', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S1] Find the 31st term of an AP whose 11th term is 38 and 16th term is 73 (End-of-Chapter Ex Q1).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '5d = 73 − 38 = 35 ⇒ d = 7. Then a = 38 − 10(7) = −32. So t₃₁ = −32 + 30(7) = −32 + 210 = 178.',
                'options' => [
                    ['178', true],
                    ['185', false],
                    ['171', false],
                    ['168', false],
                ],
            ],
            [
                'name' => '[Board S1] How many two-digit numbers are divisible by 3, and what is their sum (Ex Set 8.2 Q5)?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'AP: 12, 15, …, 99. Number of terms n = (99 − 12)/3 + 1 = 30. Sum = 30 × (12 + 99)/2 = 15 × 111 = 1665.',
                'options' => [
                    ['30 numbers; sum = 1665', true],
                    ['30 numbers; sum = 1565', false],
                    ['29 numbers; sum = 1665', false],
                    ['31 numbers; sum = 1764', false],
                ],
            ],
            [
                'name' => '[Board S1] The sum of the 4th and 8th terms of an AP is 24, and the sum of the 6th and 10th terms is 44. Find the first three terms of the AP (End-of-Chapter Ex Q8).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a+3d)+(a+7d) = 2a+10d = 24; (a+5d)+(a+9d) = 2a+14d = 44. Subtracting: 4d = 20 ⇒ d = 5. Then 2a + 50 = 24 ⇒ a = −13. First three terms: −13, −8, −3.',
                'options' => [
                    ['−13, −8, −3', true],
                    ['−13, −9, −5', false],
                    ['−12, −7, −2', false],
                    ['−10, −5, 0', false],
                ],
            ],
            [
                'name' => '[Board S1] The sum of three numbers in a GP is 26 and the sum of their squares is 364. Find the numbers (End-of-Chapter Ex Q13).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Try 2, 6, 18: 2 + 6 + 18 = 26, and 2² + 6² + 18² = 4 + 36 + 324 = 364. Ratio r = 3 (or 1/3 giving 18, 6, 2).',
                'options' => [
                    ['2, 6, 18 (or 18, 6, 2)', true],
                    ['1, 5, 25', false],
                    ['3, 6, 12', false],
                    ['4, 8, 16', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S1] Case Study 1 (Taxi Fare, Example 5): A taxi charges ₹200 fixed for booking plus ₹40 per km. Write the formula for total fare after n km and find the fare for a 10 km journey.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Fares form an AP: 240, 280, 320, … with formula tₙ = 200 + 40n. For n = 10: t₁₀ = 200 + 400 = ₹600.',
                'options' => [
                    ['tₙ = 200 + 40n; ₹600', true],
                    ['tₙ = 200 + 40(n − 1); ₹560', false],
                    ['tₙ = 240n; ₹2400', false],
                    ['tₙ = 200n + 40; ₹2040', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 2 (Bouncing Ball, Example 10): A ball is dropped from a height of 24 ft and rebounds to 3/4 of its previous height on each bounce. After which bounce does its rebound height first drop below 4 ft (24/6)?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Rebound heights: 18, 13.5, 10.125, 7.59375, 5.6953, 4.2715, 3.2036. After the 7th bounce, the height (≈3.20 ft) is first below 4 ft.',
                'options' => [
                    ['7th bounce', true],
                    ['6th bounce', false],
                    ['5th bounce', false],
                    ['8th bounce', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 3 (Sierpiński Square Carpet, Ex Set 8.3 Q7): Starting with a unit square of area 1, at each stage every red square is divided into 9 equal sub-squares and the middle one is removed. What are the number of red squares and total remaining red area at stage 3?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'At stage n, red squares = 8ⁿ and remaining area = (8/9)ⁿ. For n = 3: 8³ = 512 squares, area = (8/9)³ = 512/729.',
                'options' => [
                    ['512 red squares; area 512/729', true],
                    ['64 red squares; area 64/81', false],
                    ['512 red squares; area 64/729', false],
                    ['4096 red squares; area (8/9)⁴', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Predicting What Comes Next: Exploring Sequences and Progressions, Board Set-1', $questionsData);
    }

    /**
     * Persist the exam and questions with shuffled MCQ options.
     *
     * @param  array<int, array<string, mixed>>  $questionsData
     */
    private function seedExam(User $admin, Syllabus $syllabus, Standard $standard, Subject $subject, Chapter $chapter, string $examName, array $questionsData): void
    {
        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $examName, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => $examName,
                    'standard_id' => $standard->id,
                    'subject_id' => $subject->id,
                    'chapter_id' => $chapter->id,
                ],
                [
                    'syllabus_id' => $syllabus->id,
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
