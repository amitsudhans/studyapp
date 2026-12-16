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

class Class9MathsChapter8SequencesBoardSet3Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 3 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 8: Predicting What Comes Next: Exploring Sequences and Progressions.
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
                'name' => '[Board S3] What is the 8th triangular number t₈ (Section 8.1)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 't₈ = 8 × 9 / 2 = 36.',
                'options' => [
                    ['36', true],
                    ['28', false],
                    ['45', false],
                    ['32', false],
                ],
            ],
            [
                'name' => '[Board S3] What are the partial sums of the sequence 1, 4, 7, 10, … (p.176)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1, 1+4=5, 5+7=12, 12+10=22, …',
                'options' => [
                    ['1, 5, 12, 22, …', true],
                    ['1, 4, 12, 22, …', false],
                    ['1, 5, 11, 21, …', false],
                    ['4, 11, 21, 34, …', false],
                ],
            ],
            [
                'name' => '[Board S3] For the explicit rule uₙ = 2n − 1, what is u₁₀₈ (Example 1)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'u₁₀₈ = 2(108) − 1 = 216 − 1 = 215.',
                'options' => [
                    ['215', true],
                    ['217', false],
                    ['214', false],
                    ['213', false],
                ],
            ],
            [
                'name' => '[Board S3] For the explicit rule sₙ = 5n − 2, what is s₁₀₀₀ (Example 2)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 's₁₀₀₀ = 5(1000) − 2 = 4998.',
                'options' => [
                    ['4998', true],
                    ['5002', false],
                    ['4995', false],
                    ['5000', false],
                ],
            ],
            [
                'name' => '[Board S3] In the sequence tₙ = 3n − 7, what is t₅₀?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 't₅₀ = 3(50) − 7 = 150 − 7 = 143.',
                'options' => [
                    ['143', true],
                    ['157', false],
                    ['147', false],
                    ['140', false],
                ],
            ],
            [
                'name' => '[Board S3] Which term follows 21 in the Virahānka–Fibonacci sequence 1, 2, 3, 5, 8, 13, 21, …?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '13 + 21 = 34.',
                'options' => [
                    ['34', true],
                    ['32', false],
                    ['35', false],
                    ['55', false],
                ],
            ],
            [
                'name' => '[Board S3] Which recursive rule defines the sequence 1, 4, 7, 10, 13, …?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'First term is 1 and each subsequent term adds 3: t₁ = 1, tₙ = tₙ₋₁ + 3.',
                'options' => [
                    ['t₁ = 1, tₙ = tₙ₋₁ + 3 (n ≥ 2)', true],
                    ['t₁ = 3, tₙ = tₙ₋₁ + 1 (n ≥ 2)', false],
                    ['t₁ = 1, tₙ = 3tₙ₋₁ (n ≥ 2)', false],
                    ['t₁ = 1, tₙ = tₙ₋₁ + 4 (n ≥ 2)', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the explicit rule for the AP −5, −1, 3, 7, … (p.182)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a = −5, d = 4 ⇒ tₙ = −5 + 4(n − 1) = 4n − 9.',
                'options' => [
                    ['tₙ = 4n − 9', true],
                    ['tₙ = 4n − 5', false],
                    ['tₙ = 4n − 1', false],
                    ['tₙ = −4n − 1', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the explicit rule for the AP 1.5, 3.5, 5.5, 7.5, … (p.182)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a = 1.5, d = 2 ⇒ tₙ = 1.5 + 2(n − 1) = 2n − 0.5.',
                'options' => [
                    ['tₙ = 2n − 0.5', true],
                    ['tₙ = 2n + 0.5', false],
                    ['tₙ = 2n − 1.5', false],
                    ['tₙ = 1.5n + 2', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the sum of the first 50 natural numbers, S₅₀?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'S₅₀ = 50 × 51 / 2 = 25 × 51 = 1275.',
                'options' => [
                    ['1275', true],
                    ['1250', false],
                    ['1300', false],
                    ['1225', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the sum of the first 100 natural numbers, S₁₀₀?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'S₁₀₀ = 100 × 101 / 2 = 5050.',
                'options' => [
                    ['5050', true],
                    ['5000', false],
                    ['4950', false],
                    ['5150', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the general (n-th) term formula for a Geometric Progression with first term a and common ratio r?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 8.6: tₙ = a·rⁿ⁻¹.',
                'options' => [
                    ['tₙ = a·rⁿ⁻¹', true],
                    ['tₙ = a·rⁿ', false],
                    ['tₙ = a + (n − 1)r', false],
                    ['tₙ = r·aⁿ⁻¹', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the common ratio r of the GP 5, 15/4, 45/16, 135/64, … (Example 9)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'r = (15/4) ÷ 5 = 3/4.',
                'options' => [
                    ['3/4', true],
                    ['4/3', false],
                    ['3/5', false],
                    ['15/4', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the explicit rule for the GP 2, 10, 50, 250, … (p.188)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a = 2, r = 5 ⇒ tₙ = 2 × 5ⁿ⁻¹.',
                'options' => [
                    ['tₙ = 2 × 5ⁿ⁻¹', true],
                    ['tₙ = 5 × 2ⁿ⁻¹', false],
                    ['tₙ = 2 × 5ⁿ', false],
                    ['tₙ = 10ⁿ⁻¹', false],
                ],
            ],
            [
                'name' => '[Board S3] Who introduced the Sierpiński triangle fractal in 1915?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Polish mathematician Wacław Sierpiński (1882–1969).',
                'options' => [
                    ['Wacław Sierpiński', true],
                    ['Leonardo Fibonacci', false],
                    ['Carl Friedrich Gauss', false],
                    ['Āryabhaṭa', false],
                ],
            ],
            [
                'name' => '[Board S3] In the Sierpiński triangle, how many black triangles are present at stage 5?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3⁵ = 243 black triangles.',
                'options' => [
                    ['243', true],
                    ['81', false],
                    ['729', false],
                    ['125', false],
                ],
            ],
            [
                'name' => '[Board S3] Is 133 a term of the sequence u₁ = 1, uₙ = 2uₙ₋₁ + 3 (Example 3)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The terms are 1, 5, 13, 29, 61, 125, 253, … Since 125 < 133 < 253, 133 is not a term.',
                'options' => [
                    ['No', true],
                    ['Yes, 6th term', false],
                    ['Yes, 7th term', false],
                    ['Yes, 8th term', false],
                ],
            ],
            [
                'name' => '[Board S3] For the sequence P₁ = 1, P₂ = 2, Pₙ = P₁ + P₂ + … + Pₙ₋₁ + 1 (End-of-Chapter Ex Q14), what is P₅?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'P₁=1, P₂=2, P₃=4, P₄=8, P₅=16 (i.e., Pₙ = 2ⁿ⁻¹).',
                'options' => [
                    ['16', true],
                    ['15', false],
                    ['8', false],
                    ['32', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): Every constant sequence like 5, 5, 5, 5, … is both an AP and a GP. Reason (R): It has a constant common difference d = 0 and a constant common ratio r = 1.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R correctly explains A.',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): The 10th term of the AP 3, 8, 13, … is 48. Reason (R): For an AP with first term a and common difference d, tₙ = a + nd.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is true (3 + 9×5 = 48). R is false because the formula is tₙ = a + (n − 1)d.',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', true],
                    ['A is false, but R is true.', false],
                ],
            ],

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S3] Write the first 5 terms of the sequence defined by tₙ = n² − 2n + 3 (Ex Set 8.1 Q1iii).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'n=1: 2; n=2: 3; n=3: 6; n=4: 11; n=5: 18.',
                'options' => [
                    ['2, 3, 6, 11, 18', true],
                    ['2, 4, 6, 10, 16', false],
                    ['3, 6, 11, 18, 27', false],
                    ['1, 3, 6, 10, 15', false],
                ],
            ],
            [
                'name' => '[Board S3] Compute u₁₁₇₀ for the sequence of odd numbers uₙ = 2n − 1 (Example 1).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'u₁₁₇₀ = 2(1170) − 1 = 2340 − 1 = 2339.',
                'options' => [
                    ['2339', true],
                    ['2341', false],
                    ['2338', false],
                    ['2340', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the 18th term of the sequence tₙ = 3n − 7 (p.178).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 't₁₈ = 3(18) − 7 = 54 − 7 = 47.',
                'options' => [
                    ['47', true],
                    ['49', false],
                    ['45', false],
                    ['51', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the sum of the first 1000 natural numbers, S₁₀₀₀.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'S₁₀₀₀ = 1000 × 1001 / 2 = 500500.',
                'options' => [
                    ['500500', true],
                    ['500000', false],
                    ['505000', false],
                    ['499500', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the 5th term of the GP 5, 15/4, 45/16, 135/64, … (Example 9).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 't₅ = 5 × (3/4)⁴ = 5 × 81/256 = 405/256.',
                'options' => [
                    ['405/256', true],
                    ['135/256', false],
                    ['405/64', false],
                    ['81/256', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S3] How many multiples of 4 lie between 10 and 250 (End-of-Chapter Ex Q4)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Multiples of 4: 12, 16, 20, …, 248. n = (248 − 12)/4 + 1 = 236/4 + 1 = 59 + 1 = 60.',
                'options' => [
                    ['60', true],
                    ['59', false],
                    ['61', false],
                    ['62', false],
                ],
            ],
            [
                'name' => '[Board S3] In the sequence W₁ = 1, W₂ = 2, Wₙ = W₁ + W₂ + … + Wₙ₋₂ + 2 for n ≥ 3 (End-of-Chapter Ex Q15), find the first 6 terms.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'W₃ = 1 + 2 = 3; W₄ = 1 + 2 + 2 = 5; W₅ = 1 + 2 + 3 + 2 = 8; W₆ = 1 + 2 + 3 + 5 + 2 = 13. This is the Virahānka–Fibonacci sequence.',
                'options' => [
                    ['1, 2, 3, 5, 8, 13', true],
                    ['1, 2, 4, 8, 16, 32', false],
                    ['1, 2, 3, 6, 11, 20', false],
                    ['1, 2, 4, 7, 13, 24', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the 1st term and 10th term of the GP whose 8th term is 192 and common ratio is 2.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'a·2⁷ = 192 ⇒ a = 192/128 = 3/2. And t₁₀ = t₈ × 2² = 192 × 4 = 768.',
                'options' => [
                    ['a = 3/2 and t₁₀ = 768', true],
                    ['a = 3 and t₁₀ = 768', false],
                    ['a = 3/2 and t₁₀ = 384', false],
                    ['a = 3/4 and t₁₀ = 768', false],
                ],
            ],
            [
                'name' => '[Board S3] Evaluate the sum 11 + 12 + 13 + … + 40 using Sₙ = n(n + 1)/2.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'S₄₀ − S₁₀ = (40×41)/2 − (10×11)/2 = 820 − 55 = 765.',
                'options' => [
                    ['765', true],
                    ['775', false],
                    ['755', false],
                    ['820', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the first 6 terms of the sequence P₁ = 1, P₂ = 2, Pₙ = P₁ + … + Pₙ₋₁ + 1 (Ex Q14), and state its explicit formula.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'P₁=1, P₂=2, P₃=4, P₄=8, P₅=16, P₆=32. Explicit formula: Pₙ = 2ⁿ⁻¹.',
                'options' => [
                    ['1, 2, 4, 8, 16, 32; Pₙ = 2ⁿ⁻¹', true],
                    ['1, 2, 4, 8, 16, 32; Pₙ = 2ⁿ', false],
                    ['1, 2, 3, 5, 8, 13; Pₙ = 2ⁿ⁻¹', false],
                    ['1, 2, 4, 7, 13, 24; Pₙ = 2ⁿ⁻¹', false],
                ],
            ],
            [
                'name' => '[Board S3] Which terms of the AP 5, 11, 17, 23, … equal 59 and 125?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'tₙ = 6n − 1. 6n − 1 = 59 ⇒ n = 10. 6n − 1 = 125 ⇒ n = 21.',
                'options' => [
                    ['10th and 21st terms', true],
                    ['9th and 20th terms', false],
                    ['10th and 22nd terms', false],
                    ['11th and 21st terms', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S3] The sum of the first three terms of a GP is 13/12 and their product is −1. Find the three terms (End-of-Chapter Ex Q11).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Let terms be a/r, a, ar. Product = a³ = −1 ⇒ a = −1. Sum: −1/r − 1 − r = 13/12 ⇒ 1/r + r = −25/12 ⇒ r = −3/4 or −4/3. Terms: 4/3, −1, 3/4 (or reverse).',
                'options' => [
                    ['4/3, −1, 3/4 (or 3/4, −1, 4/3)', true],
                    ['3/2, −1, 2/3', false],
                    ['4/3, 1, 3/4', false],
                    ['2, −1, 1/2', false],
                ],
            ],
            [
                'name' => '[Board S3] In how many ways can 100 be written as the sum of two or more consecutive natural numbers (End-of-Chapter Ex Q6)?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'There are 2 ways: 18 + 19 + 20 + 21 + 22 = 100 (5 terms) and 9 + 10 + 11 + 12 + 13 + 14 + 15 + 16 = 100 (8 terms).',
                'options' => [
                    ['2 ways: (18+…+22) and (9+…+16)', true],
                    ['1 way: (18+…+22) only', false],
                    ['3 ways', false],
                    ['2 ways: (19+…+23) and (10+…+17)', false],
                ],
            ],
            [
                'name' => '[Board S3] In the AP 15, 22, 29, …, find the 20th term and check whether 300 is a term of this AP.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'a = 15, d = 7 ⇒ t₂₀ = 15 + 19(7) = 148. For 300: 15 + 7(n − 1) = 300 ⇒ 7(n − 1) = 285, not divisible by 7, so 300 is NOT a term.',
                'options' => [
                    ['t₂₀ = 148; 300 is not a term', true],
                    ['t₂₀ = 148; 300 is the 42nd term', false],
                    ['t₂₀ = 155; 300 is not a term', false],
                    ['t₂₀ = 141; 300 is the 41st term', false],
                ],
            ],
            [
                'name' => '[Board S3] A GP has first term 2 and common ratio 3. Find its 6th term and the sum of its first 6 terms.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 't₆ = 2 × 3⁵ = 486. Terms: 2, 6, 18, 54, 162, 486. Sum = 2 + 6 + 18 + 54 + 162 + 486 = 728.',
                'options' => [
                    ['t₆ = 486; sum = 728', true],
                    ['t₆ = 486; sum = 726', false],
                    ['t₆ = 162; sum = 242', false],
                    ['t₆ = 1458; sum = 2186', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S3] Case Study 1 (Marble Pyramid, Ex Set 8.2 Q7): A child arranges marbles in rows such that row 1 has 1 marble, row 2 has 2, row 3 has 3, and so on up to 25 rows. How many marbles are used in total?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Total = 1 + 2 + 3 + … + 25 = 25 × 26 / 2 = 325 marbles.',
                'options' => [
                    ['325 marbles', true],
                    ['300 marbles', false],
                    ['350 marbles', false],
                    ['275 marbles', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 2 (Bouncing Ball Total Distance, Ex Set 8.3 Q5ii): A ball is dropped from 80 m and rebounds to 60% of its previous height on each bounce. What is the total vertical distance travelled until it hits the ground for the 6th time?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Distance = 80 + 2(80×0.6 + 80×0.6² + 80×0.6³ + 80×0.6⁴ + 80×0.6⁵) = 80 + 2(48 + 28.8 + 17.28 + 10.368 + 6.2208) = 80 + 2(110.6688) = 301.3376 m.',
                'options' => [
                    ['301.3376 m', true],
                    ['221.3376 m', false],
                    ['190.6688 m', false],
                    ['313.7792 m', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 3 (Sierpiński Square Carpet, Ex Set 8.3 Q7): At stage n of the Sierpiński square carpet, the number of red squares is 8ⁿ. At stage 4, how many red squares are there and what fraction of the original area remains red?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Red squares = 8⁴ = 4096. Remaining area fraction = (8/9)⁴ = 4096/6561.',
                'options' => [
                    ['4096 squares; fraction 4096/6561', true],
                    ['512 squares; fraction 512/729', false],
                    ['4096 squares; fraction 512/6561', false],
                    ['32768 squares; fraction (8/9)⁵', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Predicting What Comes Next: Exploring Sequences and Progressions, Board Set-3', $questionsData);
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
