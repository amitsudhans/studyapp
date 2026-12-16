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

class Class9MathsChapter4AlgebraicIdentitiesBoardSet1Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 1 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 4: Exploring Algebraic Identities.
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
                'name' => '[Board S1] For any three consecutive square numbers (n − 1)², n², and (n + 1)², what is [(n − 1)² + (n + 1)²] − 2n² (Example 1)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(n² − 2n + 1 + n² + 2n + 1) − 2n² = (2n² + 2) − 2n² = 2.',
                'options' => [
                    ['2', true],
                    ['1', false],
                    ['4', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the key difference between an algebraic identity and an equation?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 4.2: An identity is true for all values of the variables, whereas an equation need not be true for all values.',
                'options' => [
                    ['An identity holds for all values of its variables', true],
                    ['An equation holds for all values of its variables', false],
                    ['An identity has no variables', false],
                    ['An equation always has two solutions', false],
                ],
            ],
            [
                'name' => '[Board S1] Which of the following is an equation and NOT an identity (Section 4.2)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x² − 1 = 24 holds only for x = 5 or x = −5, so it is an equation, not an identity.',
                'options' => [
                    ['x² − 1 = 24', true],
                    ['(x + y)² = x² + 2xy + y²', false],
                    ['(a − b)² = a² − 2ab + b²', false],
                    ['(a + b)(a − b) = a² − b²', false],
                ],
            ],
            [
                'name' => '[Board S1] Expand (5x + 2y)² using the identity (a + b)² (Example 3).',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(5x)² + 2(5x)(2y) + (2y)² = 25x² + 20xy + 4y².',
                'options' => [
                    ['25x² + 20xy + 4y²', true],
                    ['25x² + 10xy + 4y²', false],
                    ['25x² + 4y²', false],
                    ['10x² + 20xy + 4y²', false],
                ],
            ],
            [
                'name' => '[Board S1] Using (a + b)², what is the value of 43² (Example 4)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(40 + 3)² = 1600 + 240 + 9 = 1849.',
                'options' => [
                    ['1849', true],
                    ['1609', false],
                    ['1729', false],
                    ['1859', false],
                ],
            ],
            [
                'name' => '[Board S1] When will (a + b)² be equal to a² + b² (Think and Reflect p. 71)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(a + b)² = a² + 2ab + b² equals a² + b² precisely when 2ab = 0, i.e. a = 0 or b = 0.',
                'options' => [
                    ['When ab = 0 (a = 0 or b = 0)', true],
                    ['When a = b', false],
                    ['When ab > 0', false],
                    ['When ab < 0', false],
                ],
            ],
            [
                'name' => '[Board S1] Factor x² + 4x + 4 (Example 5).',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x² + 2(x)(2) + 2² = (x + 2)².',
                'options' => [
                    ['(x + 2)²', true],
                    ['(x − 2)²', false],
                    ['(x + 4)(x + 1)', false],
                    ['(x + 2)(x − 2)', false],
                ],
            ],
            [
                'name' => '[Board S1] Factor 36x² + 12x + 1 (Example 6).',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(6x)² + 2(6x)(1) + 1² = (6x + 1)².',
                'options' => [
                    ['(6x + 1)²', true],
                    ['(6x − 1)²', false],
                    ['(3x + 1)²', false],
                    ['(6x + 1)(6x − 1)', false],
                ],
            ],
            [
                'name' => '[Board S1] Using (a − b)², what is the value of 29² (Example 8)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(30 − 1)² = 900 − 60 + 1 = 841.',
                'options' => [
                    ['841', true],
                    ['899', false],
                    ['861', false],
                    ['784', false],
                ],
            ],
            [
                'name' => '[Board S1] Which Indian mathematician proposed a² = (a + b)(a − b) + b² in 750 CE for quick squaring?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 4.4: Śhrīdharāchārya proposed this identity in 750 CE.',
                'options' => [
                    ['Śhrīdharāchārya', true],
                    ['Brahmagupta', false],
                    ['Āryabhaṭa', false],
                    ['Mādhava', false],
                ],
            ],
            [
                'name' => '[Board S1] Using Śhrīdharāchārya’s identity, 55² = (55 + 5)(55 − 5) + 5² equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '60 × 50 + 25 = 3000 + 25 = 3025.',
                'options' => [
                    ['3025', true],
                    ['2525', false],
                    ['3005', false],
                    ['3125', false],
                ],
            ],
            [
                'name' => '[Board S1] Expand (x + a)(x + b):',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(x + a)(x + b) = x² + (a + b)x + ab.',
                'options' => [
                    ['x² + (a + b)x + ab', true],
                    ['x² + abx + (a + b)', false],
                    ['x² − (a + b)x + ab', false],
                    ['x² + (a − b)x + ab', false],
                ],
            ],
            [
                'name' => '[Board S1] Factor x² − 5x + 6 (Example 12).',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a + b = −5 and ab = 6 ⇒ a = −2, b = −3 ⇒ (x − 2)(x − 3).',
                'options' => [
                    ['(x − 2)(x − 3)', true],
                    ['(x + 2)(x + 3)', false],
                    ['(x − 6)(x + 1)', false],
                    ['(x + 6)(x − 1)', false],
                ],
            ],
            [
                'name' => '[Board S1] In the geometrical model of (a + b)³ (Fig. 4.10), how many smaller cubes and cuboids form the cube of edge (a + b)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 4.7: 2 cubes (a³ and b³) and 6 cuboids (three a²b and three ab²).',
                'options' => [
                    ['2 cubes and 6 cuboids', true],
                    ['2 cubes and 4 cuboids', false],
                    ['3 cubes and 3 cuboids', false],
                    ['4 cubes and 4 cuboids', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the identity for (x − y)(x² + xy + y²)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 4.7: (x − y)(x² + xy + y²) = x³ − y³.',
                'options' => [
                    ['x³ − y³', true],
                    ['x³ + y³', false],
                    ['(x − y)³', false],
                    ['x³ − 3x²y + 3xy² − y³', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the side of a cube whose volume is p³ + 6p²q + 12pq² + 8q³ (Example 13)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'p³ + 3(p)²(2q) + 3(p)(2q)² + (2q)³ = (p + 2q)³ ⇒ side is p + 2q units.',
                'options' => [
                    ['p + 2q', true],
                    ['p − 2q', false],
                    ['2p + q', false],
                    ['p + 4q', false],
                ],
            ],
            [
                'name' => '[Board S1] Expand (x + y)(x² − xy + y²):',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Chapter Summary: x³ + y³ = (x + y)(x² − xy + y²).',
                'options' => [
                    ['x³ + y³', true],
                    ['x³ − y³', false],
                    ['(x + y)³', false],
                    ['x² + y²', false],
                ],
            ],
            [
                'name' => '[Board S1] Fill in the blank: (px + a)(qx + b) = (pq)x² + (____)x + ab (Section 4.5).',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'By distributivity, the middle coefficient is pb + qa.',
                'options' => [
                    ['pb + qa', true],
                    ['pa + qb', false],
                    ['pq + ab', false],
                    ['p + q + a + b', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): (a − b)² = a² − 2ab + b² is an algebraic identity. Reason (R): Replacing b with −b in (a + b)² = a² + 2ab + b² gives a² − 2ab + b² for all values of a and b.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains A (Section 4.3).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S1] Assertion (A): (a + b)² is always strictly greater than a² + b² for all real numbers a and b. Reason (R): (a + b)² − (a² + b²) = 2ab.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (if ab ≤ 0, then (a + b)² ≤ a² + b²). R is true (Think and Reflect p. 71).',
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
                'name' => '[Board S1] Expand (7x + 4y)² using (a + b)² (Ex Set 4.1 Q1i).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(7x)² + 2(7x)(4y) + (4y)² = 49x² + 56xy + 16y².',
                'options' => [
                    ['49x² + 56xy + 16y²', true],
                    ['49x² + 28xy + 16y²', false],
                    ['49x² + 56xy + 8y²', false],
                    ['14x² + 56xy + 16y²', false],
                ],
            ],
            [
                'name' => '[Board S1] Find (105)² using the identity (a + b)² (Ex Set 4.1 Q2ii).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(100 + 5)² = 10000 + 1000 + 25 = 11025.',
                'options' => [
                    ['11025', true],
                    ['10025', false],
                    ['10525', false],
                    ['11225', false],
                ],
            ],
            [
                'name' => '[Board S1] Factor completely: 50p² + 60pq + 18q² (Example 7).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2(25p² + 30pq + 9q²) = 2(5p + 3q)².',
                'options' => [
                    ['2(5p + 3q)²', true],
                    ['(5p + 3q)²', false],
                    ['2(5p − 3q)²', false],
                    ['2(25p + 9q)²', false],
                ],
            ],
            [
                'name' => '[Board S1] Find (79)² using the identity (a − b)² (Ex Set 4.2 Q2i).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(80 − 1)² = 6400 − 160 + 1 = 6241.',
                'options' => [
                    ['6241', true],
                    ['6399', false],
                    ['6251', false],
                    ['6321', false],
                ],
            ],
            [
                'name' => '[Board S1] Evaluate 104 × 96 using a suitable identity (End-of-Chapter Ex Q2ii).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(100 + 4)(100 − 4) = 10000 − 16 = 9984.',
                'options' => [
                    ['9984', true],
                    ['9996', false],
                    ['9968', false],
                    ['10016', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S1] Expand (2.5p + 1.5q)² using (a + b)² (Ex Set 4.1 Q1iii).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '6.25p² + 2(2.5)(1.5)pq + 2.25q² = 6.25p² + 7.5pq + 2.25q².',
                'options' => [
                    ['6.25p² + 7.5pq + 2.25q²', true],
                    ['6.25p² + 3.75pq + 2.25q²', false],
                    ['5p² + 7.5pq + 3q²', false],
                    ['6.25p² + 7.5pq + 1.5q²', false],
                ],
            ],
            [
                'name' => '[Board S1] Factor completely: 9x² + 24xy + 16y² (Ex Set 4.2 Q1i).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(3x)² + 2(3x)(4y) + (4y)² = (3x + 4y)².',
                'options' => [
                    ['(3x + 4y)²', true],
                    ['(3x − 4y)²', false],
                    ['(9x + 4y)²', false],
                    ['(3x + 8y)²', false],
                ],
            ],
            [
                'name' => '[Board S1] Expand (p + 3q + 7r)² (Ex Set 4.3 Q3i).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'p² + 9q² + 49r² + 6pq + 42qr + 14pr.',
                'options' => [
                    ['p² + 9q² + 49r² + 6pq + 42qr + 14pr', true],
                    ['p² + 9q² + 49r² + 3pq + 21qr + 7pr', false],
                    ['p² + 9q² + 49r² + 6pq + 21qr + 14pr', false],
                    ['p² + 3q² + 7r² + 6pq + 42qr + 14pr', false],
                ],
            ],
            [
                'name' => '[Board S1] Factor 8n³ − 60n²m + 150nm² − 125m³ into the form (a − b)³ (Example 14).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(2n)³ − 3(2n)²(5m) + 3(2n)(5m)² − (5m)³ = (2n − 5m)³.',
                'options' => [
                    ['(2n − 5m)³', true],
                    ['(2n + 5m)³', false],
                    ['(4n − 5m)³', false],
                    ['(2n − 25m)³', false],
                ],
            ],
            [
                'name' => '[Board S1] Simplify the rational expression (x² − 7x + 12) / (5x² + 5x − 100), assuming denominator ≠ 0 (Example 16).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '[(x − 4)(x − 3)] / [5(x − 4)(x + 5)] = (x − 3) / [5(x + 5)].',
                'options' => [
                    ['(x − 3) / [5(x + 5)]', true],
                    ['(x + 3) / [5(x + 5)]', false],
                    ['(x − 3) / (x + 5)', false],
                    ['(x − 4) / [5(x + 5)]', false],
                ],
            ],
            [
                'name' => '[Board S1] Factor x² + 11x + 30 (Example 11).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'a + b = 11 and ab = 30 ⇒ a = 5, b = 6 ⇒ (x + 5)(x + 6).',
                'options' => [
                    ['(x + 5)(x + 6)', true],
                    ['(x + 3)(x + 10)', false],
                    ['(x + 2)(x + 15)', false],
                    ['(x − 5)(x − 6)', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S1] The sum of three numbers is 10, their product is 25, and the sum of their squares is 38 (Example 15). Find the sum of their cubes x³ + y³ + z³.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'From (x+y+z)² = 100 = 38 + 2(xy+yz+zx), we get xy+yz+zx = 31. Then x³+y³+z³ = 3(25) + 10(38 − 31) = 75 + 70 = 145.',
                'options' => [
                    ['145', true],
                    ['125', false],
                    ['175', false],
                    ['105', false],
                ],
            ],
            [
                'name' => '[Board S1] If a + b + c = 5 and ab + bc + ca = 10, find the value of a³ + b³ + c³ − 3abc (End-of-Chapter Ex Q11).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'a²+b²+c² = 5² − 2(10) = 5. Then a³+b³+c³−3abc = (5)(5 − 10) = −25.',
                'options' => [
                    ['−25', true],
                    ['25', false],
                    ['−75', false],
                    ['15', false],
                ],
            ],
            [
                'name' => '[Board S1] Simplify (3p² − 3pq − 18q²) / (p² + 3pq − 10q²), assuming denominator ≠ 0 (Ex Set 4.5 Q1i).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Numerator = 3(p² − pq − 6q²) = 3(p − 3q)(p + 2q). Denominator = (p + 5q)(p − 2q). There are no common factors between numerator and denominator.',
                'options' => [
                    ['3(p − 3q)(p + 2q) / [(p + 5q)(p − 2q)]', true],
                    ['3(p − 3q) / (p + 5q)', false],
                    ['3(p + 3q) / (p − 5q)', false],
                    ['3(p − 2q) / (p + 5q)', false],
                ],
            ],
            [
                'name' => '[Board S1] If both x − 2 and x − 1/2 are factors of px² + 5x + r (End-of-Chapter Ex Q10), find the relation between p and r and their exact values.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'At x = 2: 4p + 10 + r = 0. At x = 1/2: p/4 + 5/2 + r = 0 ⇒ p + 10 + 4r = 0. Subtract: 3p − 3r = 0 ⇒ p = r (and both equal −2).',
                'options' => [
                    ['p = r (specifically p = r = −2)', true],
                    ['p = −r (specifically p = 2, r = −2)', false],
                    ['p = 2r', false],
                    ['p + r = 5', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S1] Case Study 1 (Saira’s Algebra Tiles Rectangle, Example 17): Saira arranges one x²-tile, 8 rectangular x-tiles, and 15 unit tiles into a rectangle. Find the length and breadth in terms of x.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Area = x² + 8x + 15 = (x + 5)(x + 3). Dimensions are (x + 5) units and (x + 3) units.',
                'options' => [
                    ['(x + 5) units and (x + 3) units', true],
                    ['(x + 15) units and (x + 1) units', false],
                    ['(x + 4) units and (x + 4) units', false],
                    ['(x − 5) units and (x − 3) units', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 2 (Rectangular Pool, Example 18): A rectangular pool has breadth 4 m less than its length and area 96 sq. m. Find its length and breadth.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'x(x − 4) = 96 ⇒ x² − 4x − 96 = 0 ⇒ (x − 12)(x + 8) = 0. Reject negative x = −8 ⇒ length = 12 m, breadth = 8 m.',
                'options' => [
                    ['Length = 12 m, Breadth = 8 m', true],
                    ['Length = 16 m, Breadth = 6 m', false],
                    ['Length = 14 m, Breadth = 10 m', false],
                    ['Length = 10 m, Breadth = 6 m', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 3 (Village Playground Path, End-of-Chapter Ex Q7): A square playground of side 40 m has a walking path of width s m all around it. Find the area of the path in terms of s.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Outer side = 40 + 2s. Area of path = (40 + 2s)² − 40² = (1600 + 160s + 4s²) − 1600 = 4s² + 160s sq. m.',
                'options' => [
                    ['4s² + 160s sq. m', true],
                    ['s² + 80s sq. m', false],
                    ['4s² + 80s sq. m', false],
                    ['2s² + 160s sq. m', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Exploring Algebraic Identities, Board Set-1', $questionsData);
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
