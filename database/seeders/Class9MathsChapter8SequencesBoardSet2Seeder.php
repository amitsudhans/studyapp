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

class Class9MathsChapter8SequencesBoardSet2Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 2 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 8: Predicting What Comes Next: Exploring Sequences and Progressions.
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
                'name' => '[Board S2] What is the 7th triangular number t₇ (Section 8.1)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 't₇ = 7 × 8 / 2 = 28.',
                'options' => [
                    ['28', true],
                    ['21', false],
                    ['36', false],
                    ['15', false],
                ],
            ],
            [
                'name' => '[Board S2] For the sequence of unit fractions 1, 1/2, 1/3, 1/4, …, what is the 10th term?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The explicit rule is tₙ = 1/n, so t₁₀ = 1/10.',
                'options' => [
                    ['1/10', true],
                    ['1/9', false],
                    ['1/11', false],
                    ['10', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the common difference of the sequence −7, −3, 1, 5, 9, …?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'd = −3 − (−7) = 4.',
                'options' => [
                    ['4', true],
                    ['−4', false],
                    ['3', false],
                    ['5', false],
                ],
            ],
            [
                'name' => '[Board S2] For the explicit rule uₙ = 2n − 1, which term is equal to 137 (Example 1)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2n − 1 = 137 ⇒ 2n = 138 ⇒ n = 69.',
                'options' => [
                    ['69th term', true],
                    ['68th term', false],
                    ['70th term', false],
                    ['67th term', false],
                ],
            ],
            [
                'name' => '[Board S2] For the sequence sₙ = 5n − 2, what is s₁₀₀ (Example 2)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 's₁₀₀ = 5(100) − 2 = 498.',
                'options' => [
                    ['498', true],
                    ['502', false],
                    ['500', false],
                    ['495', false],
                ],
            ],
            [
                'name' => '[Board S2] In the sequence tₙ = 3n − 7, what is t₁₂?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 't₁₂ = 3(12) − 7 = 36 − 7 = 29.',
                'options' => [
                    ['29', true],
                    ['31', false],
                    ['27', false],
                    ['43', false],
                ],
            ],
            [
                'name' => '[Board S2] For the explicit rule tₙ = 5n − 3 (Ex Set 8.1 Q2), what is t₁₅?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 't₁₅ = 5(15) − 3 = 75 − 3 = 72.',
                'options' => [
                    ['72', true],
                    ['75', false],
                    ['78', false],
                    ['69', false],
                ],
            ],
            [
                'name' => '[Board S2] Which term of the sequence tₙ = 5n − 3 is equal to 607 (Ex Set 8.1 Q4)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5n − 3 = 607 ⇒ 5n = 610 ⇒ n = 122.',
                'options' => [
                    ['122nd term', true],
                    ['121st term', false],
                    ['120th term', false],
                    ['123rd term', false],
                ],
            ],
            [
                'name' => '[Board S2] In the Tribonacci sequence T₁ = 1, T₂ = 2, T₃ = 4, Tₙ = Tₙ₋₁ + Tₙ₋₂ + Tₙ₋₃ (Ex Set 8.1 Q6), what is T₅?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'T₄ = 1+2+4 = 7, T₅ = 2+4+7 = 13.',
                'options' => [
                    ['13', true],
                    ['11', false],
                    ['15', false],
                    ['24', false],
                ],
            ],
            [
                'name' => '[Board S2] For the growing squares pattern 1, 5, 9, 13, 17, 21, … (Fig. 8.3), what is the explicit rule?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a = 1, d = 4 ⇒ tₙ = 1 + 4(n − 1) = 4n − 3.',
                'options' => [
                    ['tₙ = 4n − 3', true],
                    ['tₙ = 4n + 1', false],
                    ['tₙ = 4n − 1', false],
                    ['tₙ = n²', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the value of S₂₀, the sum of the first 20 natural numbers?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'S₂₀ = 20 × 21 / 2 = 210.',
                'options' => [
                    ['210', true],
                    ['200', false],
                    ['190', false],
                    ['220', false],
                ],
            ],
            [
                'name' => '[Board S2] The formula for the sum of the first n natural numbers appears in which chapter and verse of Āryabhaṭa’s Āryabhaṭīya?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 8.5 notes it appears in Chapter 2, Verse 19 of Āryabhaṭa’s Āryabhaṭīya.',
                'options' => [
                    ['Chapter 2, Verse 19', true],
                    ['Chapter 1, Verse 10', false],
                    ['Chapter 3, Verse 5', false],
                    ['Chapter 4, Verse 12', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the 26th term of the AP 3, 8, 13, 18, … (Ex Set 8.2 Q1)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 't₂₆ = 3 + 25(5) = 3 + 125 = 128.',
                'options' => [
                    ['128', true],
                    ['133', false],
                    ['123', false],
                    ['130', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the 10th term of the GP 5, 25, 125, … (Ex Set 8.3 Q2)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a = 5, r = 5 ⇒ t₁₀ = 5 × 5⁹ = 5¹⁰.',
                'options' => [
                    ['5¹⁰', true],
                    ['5⁹', false],
                    ['5¹¹', false],
                    ['25¹⁰', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the common ratio r of the GP 4, 8/3, 16/9, 32/27, … (p.188)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'r = (8/3) ÷ 4 = 2/3.',
                'options' => [
                    ['2/3', true],
                    ['3/2', false],
                    ['4/3', false],
                    ['1/3', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the recursive definition of the GP tₙ = 3 × 10ⁿ⁻¹?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 't₁ = 3 × 10⁰ = 3, and each term is 10 times the previous: tₙ = 10tₙ₋₁.',
                'options' => [
                    ['t₁ = 3, tₙ = 10tₙ₋₁', true],
                    ['t₁ = 10, tₙ = 3tₙ₋₁', false],
                    ['t₁ = 3, tₙ = tₙ₋₁ + 10', false],
                    ['t₁ = 30, tₙ = 10tₙ₋₁', false],
                ],
            ],
            [
                'name' => '[Board S2] In the Sierpiński triangle (Table 1), what fraction of the original area remains shaded at stage 2?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'At stage n, shaded area = (3/4)ⁿ. For n = 2, (3/4)² = 9/16.',
                'options' => [
                    ['9/16', true],
                    ['3/4', false],
                    ['27/64', false],
                    ['1/4', false],
                ],
            ],
            [
                'name' => '[Board S2] For the sequence u₁ = 1, uₙ = 2uₙ₋₁ + 3 (Example 3), what is u₄?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'u₁=1, u₂=5, u₃=13, u₄=29.',
                'options' => [
                    ['29', true],
                    ['27', false],
                    ['13', false],
                    ['61', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): The sequence 1, 2, 3, 5, 8, 13, … is not an arithmetic progression. Reason (R): The difference between consecutive terms is not constant.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Differences are 1, 1, 2, 3, 5, … (not constant). Both A and R are true, and R correctly explains A.',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): As the stage n of the Sierpiński triangle grows infinitely large, its shaded area approaches 0. Reason (R): At each stage, the shaded area is multiplied by 3/4, which is less than 1.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Since 0 < 3/4 < 1, (3/4)ⁿ → 0 as n → ∞. Both A and R are true, and R explains A.',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S2] Write the first 5 terms of the sequence defined by tₙ = 2 − 5n (Ex Set 8.1 Q1ii).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'For n = 1, 2, 3, 4, 5: −3, −8, −13, −18, −23.',
                'options' => [
                    ['−3, −8, −13, −18, −23', true],
                    ['−3, −7, −11, −15, −19', false],
                    ['2, −3, −8, −13, −18', false],
                    ['3, 8, 13, 18, 23', false],
                ],
            ],
            [
                'name' => '[Board S2] Determine whether 97 and 172 are terms of the sequence tₙ = 5n − 3 (Ex Set 8.1 Q3).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '5n − 3 = 97 ⇒ n = 20. 5n − 3 = 172 ⇒ n = 35. Both are terms (20th and 35th).',
                'options' => [
                    ['Both are terms (n = 20 and n = 35)', true],
                    ['Only 97 is a term', false],
                    ['Only 172 is a term', false],
                    ['Neither is a term', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the explicit rule for the AP 1/2, 5/2, 9/2, 13/2, … (p.182).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'a = 1/2, d = 2 ⇒ tₙ = 1/2 + 2(n − 1) = 2n − 3/2.',
                'options' => [
                    ['tₙ = 2n − 3/2', true],
                    ['tₙ = 2n + 1/2', false],
                    ['tₙ = n − 1/2', false],
                    ['tₙ = 2n − 1/2', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the 17th triangular number t₁₇ and the 80th triangular number t₈₀ (Section 8.5).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 't₁₇ = 17×18/2 = 153. t₈₀ = 80×81/2 = 3240.',
                'options' => [
                    ['153 and 3240', true],
                    ['136 and 3240', false],
                    ['153 and 3160', false],
                    ['171 and 3240', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the explicit rule for the GP 3, −3/2, 3/4, −3/8, … (p.188).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'a = 3, r = −1/2 ⇒ tₙ = 3 × (−1/2)ⁿ⁻¹.',
                'options' => [
                    ['tₙ = 3(−1/2)ⁿ⁻¹', true],
                    ['tₙ = 3(1/2)ⁿ⁻¹', false],
                    ['tₙ = (−1/2) × 3ⁿ⁻¹', false],
                    ['tₙ = 3(−1/2)ⁿ', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S2] Write the first 8 terms of the Tribonacci sequence T₁ = 1, T₂ = 2, T₃ = 4, Tₙ = Tₙ₋₁ + Tₙ₋₂ + Tₙ₋₃ (Ex Set 8.1 Q6).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'T₄=7, T₅=13, T₆=24, T₇=44, T₈=81. So: 1, 2, 4, 7, 13, 24, 44, 81.',
                'options' => [
                    ['1, 2, 4, 7, 13, 24, 44, 81', true],
                    ['1, 2, 4, 7, 13, 24, 44, 80', false],
                    ['1, 2, 4, 7, 12, 23, 42, 77', false],
                    ['1, 2, 4, 8, 14, 26, 48, 88', false],
                ],
            ],
            [
                'name' => '[Board S2] In the AP 21, 18, 15, …, which term is −81 (Ex Set 8.2 Q2)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '21 + (n − 1)(−3) = −81 ⇒ −3(n − 1) = −102 ⇒ n − 1 = 34 ⇒ n = 35.',
                'options' => [
                    ['35th term', true],
                    ['34th term', false],
                    ['36th term', false],
                    ['33rd term', false],
                ],
            ],
            [
                'name' => '[Board S2] Write both the explicit and recursive definitions for the AP 11, 8, 5, 2, … (Ex Set 8.2 Q3).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'a = 11, d = −3. Explicit: tₙ = 11 − 3(n − 1) = 14 − 3n. Recursive: t₁ = 11, tₙ = tₙ₋₁ − 3.',
                'options' => [
                    ['tₙ = 14 − 3n; t₁ = 11, tₙ = tₙ₋₁ − 3', true],
                    ['tₙ = 11 − 3n; t₁ = 11, tₙ = tₙ₋₁ − 3', false],
                    ['tₙ = 14 − 3n; t₁ = 11, tₙ = tₙ₋₁ + 3', false],
                    ['tₙ = 8 − 3n; t₁ = 11, tₙ = tₙ₋₁ − 3', false],
                ],
            ],
            [
                'name' => '[Board S2] For the recursive sequence t₁ = 2, tₙ₊₁ = 3tₙ − 2, which term is equal to 730 (Ex Set 8.3 Q3)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Terms: t₁=2, t₂=4, t₃=10, t₄=28, t₅=82, t₆=244, t₇=730 (7th term).',
                'options' => [
                    ['7th term', true],
                    ['6th term', false],
                    ['8th term', false],
                    ['5th term', false],
                ],
            ],
            [
                'name' => '[Board S2] Which term of the GP 2, 8, 32, … is 131072 (End-of-Chapter Ex Q10)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'a = 2, r = 4. 2 × 4ⁿ⁻¹ = 131072 ⇒ 4ⁿ⁻¹ = 65536 = 4⁸ ⇒ n = 9.',
                'options' => [
                    ['9th term', true],
                    ['8th term', false],
                    ['10th term', false],
                    ['7th term', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the first 4 terms of the AP whose 3rd term is 16 and whose 7th term exceeds the 5th term by 12 (End-of-Chapter Ex Q2).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 't₇ − t₅ = 2d = 12 ⇒ d = 6. t₃ = a + 2(6) = 16 ⇒ a = 4. AP: 4, 10, 16, 22, …',
                'options' => [
                    ['4, 10, 16, 22', true],
                    ['4, 12, 20, 28', false],
                    ['2, 8, 14, 20', false],
                    ['6, 12, 18, 24', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S2] How many three-digit numbers are divisible by 7 (End-of-Chapter Ex Q3)?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'First = 105, last = 994, d = 7. n = (994 − 105)/7 + 1 = 889/7 + 1 = 127 + 1 = 128.',
                'options' => [
                    ['128', true],
                    ['127', false],
                    ['129', false],
                    ['130', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the smallest natural number n such that the sum of the first n natural numbers exceeds 1000 (End-of-Chapter Ex Q9).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'For n = 44: 44×45/2 = 990 ≤ 1000. For n = 45: 45×46/2 = 1035 > 1000. So n = 45.',
                'options' => [
                    ['n = 45', true],
                    ['n = 44', false],
                    ['n = 46', false],
                    ['n = 43', false],
                ],
            ],
            [
                'name' => '[Board S2] The sum of the first two terms of a GP is −4 and the 5th term is 4 times the 3rd term. Find the possible values of the common ratio r and the first term a (End-of-Chapter Ex Q5).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'ar⁴ = 4ar² ⇒ r² = 4 ⇒ r = ±2. Since a(1 + r) = −4: if r = 2, a = −4/3; if r = −2, a = 4.',
                'options' => [
                    ['(r = 2, a = −4/3) or (r = −2, a = 4)', true],
                    ['(r = 2, a = 4/3) or (r = −2, a = −4)', false],
                    ['(r = 4, a = −4/5) only', false],
                    ['(r = 2, a = −4/3) only', false],
                ],
            ],
            [
                'name' => '[Board S2] If the 4th, 10th, and 16th terms of a GP are x, y, and z respectively, which relationship always holds (End-of-Chapter Ex Q12)?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'x = ar³, y = ar⁹, z = ar¹⁵. Then y² = a²r¹⁸ = (ar³)(ar¹⁵) = xz, so x, y, z are in GP.',
                'options' => [
                    ['y² = xz (so x, y, z are in GP)', true],
                    ['2y = x + z (so x, y, z are in AP)', false],
                    ['x² = yz', false],
                    ['z² = xy', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S2] Case Study 1 (Salary Increment, Ex Set 8.2 Q6): Harish starts work at an annual salary of ₹5,00,000 and receives an increment of ₹20,000 each year. In which year of service does his salary reach ₹7,00,000?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'tₙ = 500000 + (n − 1)(20000) = 700000 ⇒ 20000(n − 1) = 200000 ⇒ n − 1 = 10 ⇒ n = 11 (after 10 increments, in the 11th year).',
                'options' => [
                    ['11th year (after 10 years of increments)', true],
                    ['10th year', false],
                    ['12th year', false],
                    ['9th year', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 2 (Bacteria Growth, End-of-Chapter Ex Q7): A culture initially contains 30 bacteria and doubles every hour. How many bacteria are present after 2 hours, 4 hours, and n hours?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'After 1 hr: 60; 2 hrs: 30×2² = 120; 4 hrs: 30×2⁴ = 480; n hrs: 30×2ⁿ.',
                'options' => [
                    ['120, 480, and 30 × 2ⁿ', true],
                    ['60, 240, and 30 × 2ⁿ⁻¹', false],
                    ['120, 360, and 30 × 2ⁿ', false],
                    ['90, 270, and 30 × 3ⁿ', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 3 (Bouncing Ball Distance, Ex Set 8.3 Q5): A ball is dropped from 80 m and rebounds to 60% of its previous height on each bounce. What height does it reach after the 5th bounce?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'After 5th bounce: h₅ = 80 × (0.6)⁵ = 80 × 0.07776 = 6.2208 m.',
                'options' => [
                    ['6.2208 m', true],
                    ['10.368 m', false],
                    ['3.7325 m', false],
                    ['17.28 m', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Predicting What Comes Next: Exploring Sequences and Progressions, Board Set-2', $questionsData);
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
