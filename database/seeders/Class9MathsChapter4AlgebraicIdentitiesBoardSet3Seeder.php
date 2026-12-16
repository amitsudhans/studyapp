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

class Class9MathsChapter4AlgebraicIdentitiesBoardSet3Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 3 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 4: Exploring Algebraic Identities.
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
                'name' => 'Chapter 4: Exploring Algebraic Identities',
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
                'name' => '[Board S3] For the consecutive square numbers 9, 16, 25, what is (9 + 25) − (2 × 16) (Example 1)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '34 − 32 = 2.',
                'options' => [
                    ['2', true],
                    ['0', false],
                    ['4', false],
                    ['6', false],
                ],
            ],
            [
                'name' => '[Board S3] In Example 2, for a = −2/3 and b = 3/4, what is the value of (a + b)²?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a + b = −8/12 + 9/12 = 1/12 ⇒ (a + b)² = 1/144.',
                'options' => [
                    ['1/144', true],
                    ['1/12', false],
                    ['25/144', false],
                    ['−1/144', false],
                ],
            ],
            [
                'name' => '[Board S3] If a = 10 and b = 2, compare (a + b)² and a² + b² (Section 4.2).',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(10 + 2)² = 144 and 10² + 2² = 104, so (a + b)² > a² + b².',
                'options' => [
                    ['144 > 104, so (a + b)² > a² + b²', true],
                    ['104 > 144, so a² + b² > (a + b)²', false],
                    ['Both equal 144', false],
                    ['Both equal 104', false],
                ],
            ],
            [
                'name' => '[Board S3] In Fig. 4.3, a square of side a units is partitioned to visualise (a − b)². The areas subtracted from a² are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 4.3: (a − b)² = a² − ab − b(a − b) = a² − 2ab + b².',
                'options' => [
                    ['ab and b(a − b)', true],
                    ['2ab and b²', false],
                    ['a² and b²', false],
                    ['a(a − b) and b²', false],
                ],
            ],
            [
                'name' => '[Board S3] Evaluate (193)² using (a − b)² (Ex Set 4.2 Q2ii).',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(200 − 7)² = 40000 − 2800 + 49 = 37249.',
                'options' => [
                    ['37249', true],
                    ['37209', false],
                    ['39249', false],
                    ['38249', false],
                ],
            ],
            [
                'name' => '[Board S3] Using a suitable identity, find 117² (Ex Set 4.3 Q1i).',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(100 + 17)² = 10000 + 3400 + 289 = 13689.',
                'options' => [
                    ['13689', true],
                    ['13489', false],
                    ['13669', false],
                    ['12689', false],
                ],
            ],
            [
                'name' => '[Board S3] Using (a − b)², find 78² (Ex Set 4.3 Q1ii).',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(80 − 2)² = 6400 − 320 + 4 = 6084.',
                'options' => [
                    ['6084', true],
                    ['6080', false],
                    ['6184', false],
                    ['6724', false],
                ],
            ],
            [
                'name' => '[Board S3] Using (a − b)², find 198² (Ex Set 4.3 Q1iii).',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(200 − 2)² = 40000 − 800 + 4 = 39204.',
                'options' => [
                    ['39204', true],
                    ['39200', false],
                    ['39604', false],
                    ['40804', false],
                ],
            ],
            [
                'name' => '[Board S3] Evaluate 35² using Śhrīdharāchārya’s identity (Think and Reflect p. 78).',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(35 + 5)(35 − 5) + 5² = 40 × 30 + 25 = 1225.',
                'options' => [
                    ['1225', true],
                    ['1205', false],
                    ['925', false],
                    ['1625', false],
                ],
            ],
            [
                'name' => '[Board S3] Evaluate 65² using Śhrīdharāchārya’s identity (Think and Reflect p. 78).',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(65 + 5)(65 − 5) + 5² = 70 × 60 + 25 = 4225.',
                'options' => [
                    ['4225', true],
                    ['3625', false],
                    ['4205', false],
                    ['4925', false],
                ],
            ],
            [
                'name' => '[Board S3] Evaluate 85² using Śhrīdharāchārya’s identity (Think and Reflect p. 78).',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(85 + 5)(85 − 5) + 5² = 90 × 80 + 25 = 7225.',
                'options' => [
                    ['7225', true],
                    ['6425', false],
                    ['7205', false],
                    ['8125', false],
                ],
            ],
            [
                'name' => '[Board S3] Factor 16s² + 25t² − 40st (Ex Set 4.4 Q3ii).',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(4s)² − 2(4s)(5t) + (5t)² = (4s − 5t)².',
                'options' => [
                    ['(4s − 5t)²', true],
                    ['(4s + 5t)²', false],
                    ['(4s − 5t)(4s + 5t)', false],
                    ['(16s − 5t)²', false],
                ],
            ],
            [
                'name' => '[Board S3] Factor 49g² + 14gh + h² (Ex Set 4.4 Q3iv).',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(7g)² + 2(7g)(h) + h² = (7g + h)².',
                'options' => [
                    ['(7g + h)²', true],
                    ['(7g − h)²', false],
                    ['(7g + h)(7g − h)', false],
                    ['(49g + h)²', false],
                ],
            ],
            [
                'name' => '[Board S3] Expand (2n + 7)(2n − 7) (End-of-Chapter Ex Q1iv).',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(2n)² − 7² = 4n² − 49.',
                'options' => [
                    ['4n² − 49', true],
                    ['4n² + 49', false],
                    ['2n² − 49', false],
                    ['4n² − 14n − 49', false],
                ],
            ],
            [
                'name' => '[Board S3] Expand (s − 2t)(s² + 2st + 4t²) (End-of-Chapter Ex Q1v).',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'By (x − y)(x² + xy + y²) = x³ − y³: s³ − (2t)³ = s³ − 8t³.',
                'options' => [
                    ['s³ − 8t³', true],
                    ['s³ + 8t³', false],
                    ['s³ − 2t³', false],
                    ['(s − 2t)³', false],
                ],
            ],
            [
                'name' => '[Board S3] Evaluate 23 × 17 using a suitable identity (Ex Set 4.4 Q2iii).',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(20 + 3)(20 − 3) = 400 − 9 = 391.',
                'options' => [
                    ['391', true],
                    ['409', false],
                    ['381', false],
                    ['397', false],
                ],
            ],
            [
                'name' => '[Board S3] Evaluate (97)² using a suitable identity (Ex Set 4.4 Q2v).',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(100 − 3)² = 10000 − 600 + 9 = 9409.',
                'options' => [
                    ['9409', true],
                    ['9403', false],
                    ['9709', false],
                    ['9609', false],
                ],
            ],
            [
                'name' => '[Board S3] Factor 9m² − 1/(25n²) (End-of-Chapter Ex Q3ii).',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(3m)² − (1/(5n))² = (3m + 1/(5n))(3m − 1/(5n)).',
                'options' => [
                    ['(3m + 1/(5n))(3m − 1/(5n))', true],
                    ['(3m − 1/(5n))²', false],
                    ['(9m + 1/(25n))(m − 1/n)', false],
                    ['(3m + 1/(25n))(3m − 1/n)', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): (x − y) is a factor of x⁴ − y⁴. Reason (R): x⁴ − y⁴ = (x² − y²)(x² + y²) = (x − y)(x + y)(x² + y²).',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains A (Think and Reflect p. 85).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S3] Assertion (A): The expression (a + b − c)² + (a − b + c)² + (a − b − c)² is identically equal to 2a² + 2b² + 2c². Reason (R): Each squared term contributes a² + b² + c², so the sum contains 3a² + 3b² + 3c².',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (it does NOT equal 2a² + 2b² + 2c²; e.g. at a=1,b=0,c=0 LHS=3 ≠ RHS=2). R is true (Ex Set 4.3 Q4).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'preserve_order' => true,
            ],

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S3] Expand (3s/4 + 8t)² (Ex Set 4.1 Q1iv).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '9s²/16 + 2(3s/4)(8t) + 64t² = 9s²/16 + 12st + 64t².',
                'options' => [
                    ['9s²/16 + 12st + 64t²', true],
                    ['9s²/16 + 6st + 64t²', false],
                    ['9s²/16 + 24st + 64t²', false],
                    ['3s²/4 + 12st + 64t²', false],
                ],
            ],
            [
                'name' => '[Board S3] Factor (9/4)s² + 6st + 4t² (Ex Set 4.3 Q2ii).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(3s/2)² + 2(3s/2)(2t) + (2t)² = (3s/2 + 2t)².',
                'options' => [
                    ['(3s/2 + 2t)²', true],
                    ['(3s/2 − 2t)²', false],
                    ['(3s/4 + 2t)²', false],
                    ['(9s/4 + 4t)²', false],
                ],
            ],
            [
                'name' => '[Board S3] Factor p²/16 − 2 + 16/p² (Ex Set 4.3 Q2iv).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(p/4)² − 2(p/4)(4/p) + (4/p)² = (p/4 − 4/p)².',
                'options' => [
                    ['(p/4 − 4/p)²', true],
                    ['(p/4 + 4/p)²', false],
                    ['(p/4 − 4/p)(p/4 + 4/p)', false],
                    ['(p/16 − 16/p)²', false],
                ],
            ],
            [
                'name' => '[Board S3] Find (41)² and (27)² using algebraic identities (Ex Set 4.4 Q2i & ii).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '41² = (40 + 1)² = 1681; 27² = (30 − 3)² = 729.',
                'options' => [
                    ['1681 and 729', true],
                    ['1601 and 729', false],
                    ['1681 and 629', false],
                    ['1761 and 729', false],
                ],
            ],
            [
                'name' => '[Board S3] Find possible dimensions of a rectangle whose area is 25a² − 30ab + 9b² (End-of-Chapter Ex Q5i).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(5a − 3b)² = (5a − 3b)(5a − 3b).',
                'options' => [
                    ['(5a − 3b) and (5a − 3b)', true],
                    ['(5a + 3b) and (5a + 3b)', false],
                    ['(5a + 3b) and (5a − 3b)', false],
                    ['(25a − 3b) and (a − 3b)', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S3] Factor completely: 3a² + 4ab + (4/3)b² (Ex Set 4.2 Q1v).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Factor out 1/3: (1/3)(9a² + 12ab + 4b²) = (1/3)(3a + 2b)².',
                'options' => [
                    ['(1/3)(3a + 2b)²', true],
                    ['(3a + 2b)²', false],
                    ['(1/3)(3a − 2b)²', false],
                    ['3(a + 2b/3)²', false],
                ],
            ],
            [
                'name' => '[Board S3] Expand (3x − 2y + 4z)² (Ex Set 4.3 Q3ii).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '9x² + 4y² + 16z² − 12xy − 16yz + 24xz.',
                'options' => [
                    ['9x² + 4y² + 16z² − 12xy − 16yz + 24xz', true],
                    ['9x² + 4y² + 16z² + 12xy + 16yz + 24xz', false],
                    ['9x² + 4y² + 16z² − 12xy + 16yz − 24xz', false],
                    ['9x² − 4y² + 16z² − 12xy − 16yz + 24xz', false],
                ],
            ],
            [
                'name' => '[Board S3] Complete the identity: 10x² − 11x − 6 = (2x − __)(__ + 2) (Ex Set 4.4 Q1iii).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(2x − 3)(5x + 2) = 10x² + 4x − 15x − 6 = 10x² − 11x − 6.',
                'options' => [
                    ['3 and 5x', true],
                    ['2 and 5x', false],
                    ['3 and 2x', false],
                    ['6 and 5x', false],
                ],
            ],
            [
                'name' => '[Board S3] Simplify (n³ − 3n²m + 3nm² − m³) / (5m² − 10mn + 5n²), assuming denominator ≠ 0 (Ex Set 4.5 Q1ii).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(n − m)³ / [5(n − m)²] = (n − m) / 5.',
                'options' => [
                    ['(n − m) / 5', true],
                    ['(m − n) / 5', false],
                    ['(n − m)² / 5', false],
                    ['(n + m) / 5', false],
                ],
            ],
            [
                'name' => '[Board S3] Simplify (4y² − 20yz + 25z²) / (25z² − 4y²), assuming denominator ≠ 0 (Ex Set 4.5 Q1iv).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(5z − 2y)² / [(5z − 2y)(5z + 2y)] = (5z − 2y) / (5z + 2y).',
                'options' => [
                    ['(5z − 2y) / (5z + 2y)', true],
                    ['(2y − 5z) / (2y + 5z)', false],
                    ['(5z + 2y) / (5z − 2y)', false],
                    ['(2y − 5z) / (5z + 2y)', false],
                ],
            ],
            [
                'name' => '[Board S3] Factor 64y³ + (1/125)z³ (End-of-Chapter Ex Q3vi).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(4y)³ + (z/5)³ = (4y + z/5)(16y² − 4yz/5 + z²/25).',
                'options' => [
                    ['(4y + z/5)(16y² − 4yz/5 + z²/25)', true],
                    ['(4y + z/5)(16y² + 4yz/5 + z²/25)', false],
                    ['(4y − z/5)(16y² + 4yz/5 + z²/25)', false],
                    ['(4y + z/5)³', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S3] Expand (x − y/3)³ (End-of-Chapter Ex Q1viii).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'x³ − 3x²(y/3) + 3x(y²/9) − y³/27 = x³ − x²y + xy²/3 − y³/27.',
                'options' => [
                    ['x³ − x²y + xy²/3 − y³/27', true],
                    ['x³ + x²y + xy²/3 + y³/27', false],
                    ['x³ − 3x²y + xy²/3 − y³/27', false],
                    ['x³ − x²y + xy²/9 − y³/27', false],
                ],
            ],
            [
                'name' => '[Board S3] Evaluate (−107)³ using a suitable identity (End-of-Chapter Ex Q2vii).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '−(100 + 7)³ = −[1000000 + 3(10000)(7) + 3(100)(49) + 343] = −[1000000 + 210000 + 14700 + 343] = −1225043.',
                'options' => [
                    ['−1225043', true],
                    ['1225043', false],
                    ['−1224043', false],
                    ['−1215043', false],
                ],
            ],
            [
                'name' => '[Board S3] Factor p³ + 27q³ + r³ − 9pqr (End-of-Chapter Ex Q3vii).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'p³ + (3q)³ + r³ − 3(p)(3q)(r) = (p + 3q + r)(p² + 9q² + r² − 3pq − 3qr − pr).',
                'options' => [
                    ['(p + 3q + r)(p² + 9q² + r² − 3pq − 3qr − pr)', true],
                    ['(p + 3q + r)(p² + 9q² + r² + 3pq + 3qr + pr)', false],
                    ['(p − 3q + r)(p² + 9q² + r² + 3pq + 3qr − pr)', false],
                    ['(p + 3q + r)³', false],
                ],
            ],
            [
                'name' => '[Board S3] Simplify (s³ + 125t³) / (s² − 2st − 35t²), assuming the denominator is not equal to zero (End-of-Chapter Ex Q4iii).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Numerator = (s + 5t)(s² − 5st + 25t²). Denominator = (s − 7t)(s + 5t). Cancelling (s + 5t) gives (s² − 5st + 25t²) / (s − 7t).',
                'options' => [
                    ['(s² − 5st + 25t²) / (s − 7t)', true],
                    ['(s² + 5st + 25t²) / (s − 7t)', false],
                    ['(s² − 5st + 25t²) / (s + 7t)', false],
                    ['(s + 5t) / (s − 7t)', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S3] Case Study 1 (Cuboid Volume Factorisation, End-of-Chapter Ex Q6i): A cuboid has volume 6a² − 24b² cubic units. Find possible expressions for its length, breadth, and height.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '6a² − 24b² = 6(a² − 4b²) = 6(a + 2b)(a − 2b). Dimensions: 6, (a + 2b), (a − 2b).',
                'options' => [
                    ['6, (a + 2b), and (a − 2b)', true],
                    ['6, (a − 2b), and (a − 2b)', false],
                    ['3, (2a + 4b), and (a − 2b)', false],
                    ['6, (a + 4b), and (a − 4b)', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 2 (Simplifying Rational Expression, Think and Reflect p. 87): Simplify (36s² − 12st + t²) / (t² + 2ts − 48s²), assuming denominator ≠ 0.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Numerator = (6s − t)² = (t − 6s)². Denominator = (t + 8s)(t − 6s). Cancelling (t − 6s) gives (t − 6s) / (t + 8s).',
                'options' => [
                    ['(t − 6s) / (t + 8s)', true],
                    ['(6s − t) / (t + 8s)', false],
                    ['(t + 6s) / (t + 8s)', false],
                    ['(t − 6s) / (t − 8s)', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 3 (Algebra Tiles Generalisation, Think and Reflect p. 79): Find the product of (x + 2) and (x + 3) using algebra tiles and list the counts of x²-tiles, x-tiles, and unit tiles.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(x + 2)(x + 3) = x² + 5x + 6 → 1 x²-tile, 5 x-tiles, and 6 unit tiles.',
                'options' => [
                    ['1 x²-tile, 5 x-tiles, 6 unit tiles', true],
                    ['1 x²-tile, 6 x-tiles, 5 unit tiles', false],
                    ['1 x²-tile, 5 x-tiles, 5 unit tiles', false],
                    ['2 x²-tiles, 5 x-tiles, 6 unit tiles', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Exploring Algebraic Identities, Board Set-3', $questionsData);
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
