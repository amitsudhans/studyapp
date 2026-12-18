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

class Class8MathsPart2Chapter2BaudhayanaPythagorasTheoremBoardSet4Seeder extends Seeder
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
            ['name' => 'Part-II Chapter 2: The Baudhāyana-Pythagoras Theorem', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => '[Board S4] Q1. A square has side length 7 cm. What is the area of the square constructed on its diagonal?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['98 sq. cm', true],
                    ['49 sq. cm', false],
                    ['196 sq. cm', false],
                    ['28 sq. cm', false],
                ],
                'solution' => "Step 1: Area of original square = 7² = 49 sq. cm.\nStep 2: Area of square on diagonal = 2 × 49 = 98 sq. cm.\nAnswer: 98 sq. cm",
            ],
            [
                'name' => '[Board S4] Q2. If a square of area 128 sq. cm is halved by folding its corners inward to the centre, what is the area of the resulting square?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['64 sq. cm', true],
                    ['32 sq. cm', false],
                    ['16 sq. cm', false],
                    ['256 sq. cm', false],
                ],
                'solution' => "Step 1: Halving the area gives 128 / 2 = 64 sq. cm.\nAnswer: 64 sq. cm",
            ],
            [
                'name' => '[Board S4] Q3. Which of the following is true about √2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['It cannot be written as a terminating decimal or a fraction m/n', true],
                    ['It is equal to 1.414 exactly', false],
                    ['It is equal to 7/5', false],
                    ['It lies between 1.5 and 1.6', false],
                ],
                'solution' => "Step 1: √2 has a non-terminating decimal expansion (1.41421356...) and cannot be expressed as a fraction m/n of counting numbers.\nAnswer: It cannot be written as a terminating decimal or a fraction m/n",
            ],
            [
                'name' => '[Board S4] Q4. What is 1.415²?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2.002225', true],
                    ['1.999396', false],
                    ['2.0164', false],
                    ['1.9881', false],
                ],
                'solution' => "Step 1: 1.415 × 1.415 = 2.002225 (> 2).\nAnswer: 2.002225",
            ],
            [
                'name' => '[Board S4] Q5. In an isosceles right triangle, if each equal side is 9 units, what is the length of the hypotenuse?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['√162 units', true],
                    ['√81 units', false],
                    ['18 units', false],
                    ['√18 units', false],
                ],
                'solution' => "Step 1: c² = 2 × 9² = 2 × 81 = 162 ⇒ c = √162 units.\nAnswer: √162 units",
            ],
            [
                'name' => '[Board S4] Q6. Which of the following triples satisfies a² + b² = c²?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['(9, 12, 15)', true],
                    ['(4, 6, 8)', false],
                    ['(5, 11, 13)', false],
                    ['(7, 23, 25)', false],
                ],
                'solution' => "Step 1: 9² + 12² = 81 + 144 = 225 = 15².\nAnswer: (9, 12, 15)",
            ],
            [
                'name' => '[Board S4] Q7. In Baudhāyana’s geometric construction (Śulba-Sūtra Verse 2.1) for combining squares of sides a and b (b > a), what is the side length of the central square V?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['b − a', true],
                    ['a + b', false],
                    ['a', false],
                    ['b', false],
                ],
                'solution' => "Step 1: Marking a length a from the larger square of side b leaves a central square V of side (b − a).\nAnswer: b − a",
            ],
            [
                'name' => '[Board S4] Q8. A right-angled triangle has legs 12 cm and 16 cm. Find its hypotenuse.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['20 cm', true],
                    ['28 cm', false],
                    ['18 cm', false],
                    ['24 cm', false],
                ],
                'solution' => "Step 1: c² = 12² + 16² = 144 + 256 = 400 ⇒ c = 20 cm.\nAnswer: 20 cm",
            ],
            [
                'name' => '[Board S4] Q9. If (8, 15, 17) is scaled by k = 2, the resulting Baudhāyana triple is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['(16, 30, 34)', true],
                    ['(10, 17, 19)', false],
                    ['(16, 30, 32)', false],
                    ['(24, 45, 51)', false],
                ],
                'solution' => "Step 1: Multiply each term by 2: (2×8, 2×15, 2×17) = (16, 30, 34).\nAnswer: (16, 30, 34)",
            ],
            [
                'name' => '[Board S4] Q10. What is the 10th odd number?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['19', true],
                    ['21', false],
                    ['17', false],
                    ['20', false],
                ],
                'solution' => "Step 1: The nth odd number is 2n − 1. For n = 10: 2(10) − 1 = 19.\nAnswer: 19",
            ],
            [
                'name' => '[Board S4] Q11. Using (n − 1)² + (2n − 1) = n², if 2n − 1 = 121, what is n?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['61', true],
                    ['60', false],
                    ['11', false],
                    ['121', false],
                ],
                'solution' => "Step 1: 2n − 1 = 121 ⇒ 2n = 122 ⇒ n = 61.\nAnswer: 61",
            ],
            [
                'name' => '[Board S4] Q12. Which of the following statements is TRUE?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['There are infinitely many Baudhāyana triples', true],
                    ['There are only 6 Baudhāyana triples', false],
                    ['All Baudhāyana triples are primitive', false],
                    ['Fermat’s Last Theorem has solutions for n = 3', false],
                ],
                'solution' => "Step 1: Since (3k, 4k, 5k) is a Baudhāyana triple for every positive integer k, there are infinitely many Baudhāyana triples.\nAnswer: There are infinitely many Baudhāyana triples",
            ],
            [
                'name' => '[Board S4] Q13. In Fermat’s Last Theorem, xⁿ + yⁿ = zⁿ has solutions in natural numbers ONLY when:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['n = 1 or n = 2', true],
                    ['n = 3', false],
                    ['n = 4', false],
                    ['n > 2', false],
                ],
                'solution' => "Step 1: Fermat’s Last Theorem states there are no natural number solutions for n > 2; solutions exist for n = 1 and n = 2.\nAnswer: n = 1 or n = 2",
            ],
            [
                'name' => '[Board S4] Q14. A square on a unit dot grid has area 10 sq. units. Which horizontal and vertical integer offsets (a, b) produce it?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 and 3', true],
                    ['2 and 3', false],
                    ['2 and 2', false],
                    ['1 and 2', false],
                ],
                'solution' => "Step 1: 1² + 3² = 1 + 9 = 10 sq. units.\nAnswer: 1 and 3",
            ],
            [
                'name' => '[Board S4] Q15. If a right triangle has sides 2.5 cm, 6 cm, and 6.5 cm, which side is the hypotenuse?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6.5 cm', true],
                    ['6 cm', false],
                    ['2.5 cm', false],
                    ['Cannot be determined', false],
                ],
                'solution' => "Step 1: The hypotenuse is the longest side, which is 6.5 cm (also 2.5² + 6² = 6.25 + 36 = 42.25 = 6.5²).\nAnswer: 6.5 cm",
            ],
            [
                'name' => '[Board S4] Q16. A rhombus has diagonals 12 cm and 16 cm. What is its side length?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10 cm', true],
                    ['20 cm', false],
                    ['14 cm', false],
                    ['28 cm', false],
                ],
                'solution' => "Step 1: Half-diagonals are 6 cm and 8 cm.\nStep 2: Side = √(6² + 8²) = √100 = 10 cm.\nAnswer: 10 cm",
            ],
            [
                'name' => '[Board S4] Q17. What is the side length of a square whose area is equal to the sum of the areas of squares of sides 8 cm and 15 cm?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['17 cm', true],
                    ['23 cm', false],
                    ['13 cm', false],
                    ['19 cm', false],
                ],
                'solution' => "Step 1: Area = 8² + 15² = 64 + 225 = 289 sq. cm ⇒ Side = √289 = 17 cm.\nAnswer: 17 cm",
            ],
            [
                'name' => '[Board S4] Q18. An equilateral triangle has side 4 cm. What is its height?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2√3 cm', true],
                    ['4√3 cm', false],
                    ['2√2 cm', false],
                    ['2 cm', false],
                ],
                'solution' => "Step 1: Half of base = 2 cm. Height = √(4² − 2²) = √(16 − 4) = √12 = 2√3 cm.\nAnswer: 2√3 cm",
            ],
            [
                'name' => "[Board S4] Q19. Assertion (A): The number √2 cannot be expressed as a fraction m/n where m and n are counting numbers.\nReason (R): In the prime factorization of any square number, every prime factor occurs an even number of times, so 2n² = m² is impossible.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', false],
                ],
                'solution' => "Step 1: Both A and R are true, and R is Euclid’s exact proof of A: in 2n² = m², the prime 2 occurs an odd number of times on the left and an even number of times on the right.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S4] Q20. Assertion (A): (15, 36, 39) is a non-primitive Baudhāyana triple.\nReason (R): 15, 36, and 39 have a common factor 3 greater than 1.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', false],
                ],
                'solution' => "Step 1: 15² + 36² = 39² and gcd(15, 36, 39) = 3 > 1, so (15, 36, 39) is indeed a non-primitive Baudhāyana triple.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S4] Q21. Find the missing hypotenuse of a right triangle with shorter sides a = 1.5 and b = 3.5.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['√14.5 units', true],
                    ['√10 units', false],
                    ['5 units', false],
                    ['√12.5 units', false],
                ],
                'solution' => "Step 1: c² = 1.5² + 3.5² = 2.25 + 12.25 = 14.5.\nStep 2: c = √14.5 units.\nAnswer: √14.5 units",
            ],
            [
                'name' => '[Board S4] Q22. A square has side length 12 cm. Find the length of its diagonal.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['√288 cm (or 12√2 cm)', true],
                    ['24 cm', false],
                    ['√144 cm (12 cm)', false],
                    ['√72 cm', false],
                ],
                'solution' => "Step 1: Diagonal² = 12² + 12² = 144 + 144 = 288 ⇒ Diagonal = √288 cm (12√2 cm).\nAnswer: √288 cm (or 12√2 cm)",
            ],
            [
                'name' => '[Board S4] Q23. Check whether (18, 24, 30) is a Baudhāyana triple and express it as a scaled version of a primitive triple.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Yes; 6 × (3, 4, 5)', true],
                    ['Yes; 3 × (6, 8, 10) which is primitive', false],
                    ['No; 18² + 24² ≠ 30²', false],
                    ['Yes; 2 × (9, 12, 16)', false],
                ],
                'solution' => "Step 1: 18² + 24² = 324 + 576 = 900 = 30².\nStep 2: Dividing by gcd = 6 gives (3, 4, 5), so (18, 24, 30) = 6 × (3, 4, 5).\nAnswer: Yes; 6 × (3, 4, 5)",
            ],
            [
                'name' => '[Board S4] Q24. Find the hypotenuse of an isosceles right triangle whose equal sides have length 9 units, and state the two consecutive integers between which it lies.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['√162 units; between 12 and 13', true],
                    ['√162 units; between 11 and 12', false],
                    ['√162 units; between 13 and 14', false],
                    ['√81 units; equals 9', false],
                ],
                'solution' => "Step 1: c = √(2 × 9²) = √162 units.\nStep 2: 12² = 144 < 162 < 169 = 13², so it lies between 12 and 13.\nAnswer: √162 units; between 12 and 13",
            ],
            [
                'name' => '[Board S4] Q25. Write 2 examples of rectangles whose side lengths and diagonals are all integers (other than 3 × 4).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['5 × 12 (diagonal 13) and 8 × 15 (diagonal 17)', true],
                    ['5 × 10 (diagonal 15) and 6 × 8 (diagonal 14)', false],
                    ['7 × 24 (diagonal 26) and 8 × 15 (diagonal 17)', false],
                    ['4 × 5 (diagonal 6) and 5 × 12 (diagonal 13)', false],
                ],
                'solution' => "Step 1: From primitive triples (5, 12, 13) and (8, 15, 17), we get rectangles 5 × 12 (diagonal 13) and 8 × 15 (diagonal 17).\nAnswer: 5 × 12 (diagonal 13) and 8 × 15 (diagonal 17)",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S4] Q26. Find one-decimal-place bounds for the hypotenuse of an isosceles right triangle whose equal sides measure 8 units.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['11.3 < √128 < 11.4', true],
                    ['11.2 < √128 < 11.3', false],
                    ['11.4 < √128 < 11.5', false],
                    ['11.1 < √128 < 11.2', false],
                ],
                'solution' => "Step 1: c² = 2 × 8² = 128 ⇒ c = √128.\nStep 2: 11.3² = 127.69 < 128 and 11.4² = 129.96 > 128.\nStep 3: Therefore, 11.3 < √128 < 11.4.\nAnswer: 11.3 < √128 < 11.4",
            ],
            [
                'name' => '[Board S4] Q27. In a lake, a lotus flower’s tip is 3 units above the water. When blown by a breeze, the tip touches the water 9 units away from its original position. Find the depth of the lake.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['12 units', true],
                    ['15 units', false],
                    ['9 units', false],
                    ['6 units', false],
                ],
                'solution' => "Step 1: Let depth = x, total stem = x + 3.\nStep 2: 9² + x² = (x + 3)² ⇒ 81 + x² = x² + 6x + 9.\nStep 3: 72 = 6x ⇒ x = 12 units.\nAnswer: 12 units",
            ],
            [
                'name' => '[Board S4] Q28. Generate the Baudhāyana triple corresponding to the odd square 225 using (n − 1)² + (2n − 1) = n².',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(15, 112, 113)', true],
                    ['(15, 113, 114)', false],
                    ['(15, 224, 225)', false],
                    ['(14, 112, 113)', false],
                ],
                'solution' => "Step 1: Set 2n − 1 = 225 ⇒ 2n = 226 ⇒ n = 113.\nStep 2: Substitute n = 113: (113 − 1)² + 225 = 113² ⇒ 112² + 15² = 113².\nAnswer: (15, 112, 113)",
            ],
            [
                'name' => '[Board S4] Q29. A rhombus has side length 13 cm and one diagonal of length 10 cm. Find the length of its second diagonal.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['24 cm', true],
                    ['12 cm', false],
                    ['20 cm', false],
                    ['26 cm', false],
                ],
                'solution' => "Step 1: Half of the given diagonal = 10/2 = 5 cm.\nStep 2: Half of the second diagonal x satisfies 5² + x² = 13² ⇒ x² = 169 − 25 = 144 ⇒ x = 12 cm.\nStep 3: Second diagonal = 2 × 12 = 24 cm.\nAnswer: 24 cm",
            ],
            [
                'name' => '[Board S4] Q30. Construct (describe) a square whose area is equal to the difference of the areas of squares of side lengths 5 units and 13 units, and find its side length.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Right triangle with hypotenuse 13 and one leg 5 gives other leg 12 units; area = 144 sq. units', true],
                    ['Right triangle with legs 5 and 13 gives hypotenuse √194 units', false],
                    ['Side length = 13 − 5 = 8 units; area = 64 sq. units', false],
                    ['Side length = √144 = 12 units; area = 12 sq. units', false],
                ],
                'solution' => "Step 1: Difference of areas = 13² − 5² = 169 − 25 = 144 sq. units.\nStep 2: Construct a right triangle with hypotenuse 13 units and one leg 5 units; the remaining leg is √(13² − 5²) = 12 units, and the square on it has area 144 sq. units.\nAnswer: Right triangle with hypotenuse 13 and one leg 5 gives other leg 12 units; area = 144 sq. units",
            ],
            [
                'name' => '[Board S4] Q31. Find the area of an equilateral triangle with side length 12 units.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['36√3 sq. units', true],
                    ['72√3 sq. units', false],
                    ['18√3 sq. units', false],
                    ['36 sq. units', false],
                ],
                'solution' => "Step 1: Half-base = 6 units. Height h = √(12² − 6²) = √(144 − 36) = √108 = 6√3 units.\nStep 2: Area = (1/2) × 12 × 6√3 = 36√3 sq. units.\nAnswer: 36√3 sq. units",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S4] Q32. Using Baudhāyana’s geometric method (east-west and north-south lines), explain why the square constructed on the diagonal of a given square has double its area, and why the extensions of the original square’s sides pass through the vertices of the diagonal square.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Original square = 2 congruent triangles, diagonal square = 4 congruent triangles; side extensions bisect the 90° corners of the diagonal square at 45° and pass through opposite vertices', true],
                    ['Original square = 4 triangles, diagonal square = 2 triangles; side extensions are parallel to the diagonal square', false],
                    ['Original square = 2 triangles, diagonal square = 8 triangles; side extensions meet at 60°', false],
                    ['Diagonal square has 4 times the area because its side is doubled', false],
                ],
                'solution' => "Step 1: Extending the vertical and horizontal sides of the original square creates lines making 45° with the sides of the dotted diagonal square, bisecting its right angles; by the diagonal property of a square, an angle bisector passes through the opposite vertex.\nStep 2: These lines divide the original square into 2 congruent right triangles and the diagonal square into 4 congruent right triangles.\nStep 3: Since 4 = 2 × 2, the diagonal square has double the area of the original square.\nAnswer: Original square = 2 congruent triangles, diagonal square = 4 congruent triangles; side extensions bisect the 90° corners of the diagonal square at 45° and pass through opposite vertices",
            ],
            [
                'name' => '[Board S4] Q33. Prove that if (a, b, c) is a non-primitive Baudhāyana triple with common factor f > 1, then (a/f, b/f, c/f) is also a Baudhāyana triple. Apply this to (21, 72, 75) and (24, 45, 51) to find their primitive triples.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a/f)² + (b/f)² = (c/f)²; primitive triples are (7, 24, 25) and (8, 15, 17)', true],
                    ['(a/f)² + (b/f)² = (c/f)²; primitive triples are (3, 4, 5) and (5, 12, 13)', false],
                    ['(a/f)² + (b/f)² = c²/f; primitive triples are (7, 24, 25) and (8, 15, 17)', false],
                    ['Primitive triples are (7, 24, 25) and (12, 15, 17)', false],
                ],
                'solution' => "Step 1: Since a² + b² = c², dividing by f² gives (a/f)² + (b/f)² = (a² + b²)/f² = c²/f² = (c/f)².\nStep 2: For (21, 72, 75), f = 3 ⇒ (7, 24, 25).\nStep 3: For (24, 45, 51), f = 3 ⇒ (8, 15, 17).\nAnswer: (a/f)² + (b/f)² = (c/f)²; primitive triples are (7, 24, 25) and (8, 15, 17)",
            ],
            [
                'name' => '[Board S4] Q34. Explain why the hypotenuse is always the longest side of a right triangle. Then, given a right triangle with hypotenuse 25 cm and one shorter side 7 cm, find the other shorter side and the area of the triangle.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['c² = a² + b² > a², b² ⇒ c > a, b; other side = 24 cm; area = 84 sq. cm', true],
                    ['c² = a² + b² > a², b² ⇒ c > a, b; other side = 24 cm; area = 168 sq. cm', false],
                    ['c = a + b > a, b; other side = 18 cm; area = 63 sq. cm', false],
                    ['c² = a² + b²; other side = 24 cm; area = 300 sq. cm', false],
                ],
                'solution' => "Step 1: Since side lengths a, b > 0, a² > 0 and b² > 0. Thus c² = a² + b² > a² and c² > b², so c > a and c > b.\nStep 2: Other side b = √(25² − 7²) = √(625 − 49) = √576 = 24 cm.\nStep 3: Area = (1/2) × 7 × 24 = 84 sq. cm.\nAnswer: c² = a² + b² > a², b² ⇒ c > a, b; other side = 24 cm; area = 84 sq. cm",
            ],
            [
                'name' => '[Board S4] Q35. On an infinite unit dot grid, list all possible integer areas ≤ 10 sq. units that can be formed as squares with grid dots as vertices, and show the integer offsets (a, b) for each.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['1 (1,0), 2 (1,1), 4 (2,0), 5 (1,2), 8 (2,2), 9 (3,0), 10 (1,3)', true],
                    ['1, 2, 3, 4, 5, 6, 7, 8, 9, 10 are all possible', false],
                    ['1 (1,0), 4 (2,0), 9 (3,0) only', false],
                    ['1 (1,0), 2 (1,1), 4 (2,0), 5 (1,2), 6 (1,2), 8 (2,2), 9 (3,0), 10 (1,3)', false],
                ],
                'solution' => "Step 1: Area of a grid square = a² + b² for non-negative integers a, b (not both 0).\nStep 2: Possible sums ≤ 10: 1 = 1²+0², 2 = 1²+1², 4 = 2²+0², 5 = 1²+2², 8 = 2²+2², 9 = 3²+0², 10 = 1²+3².\nStep 3: 3, 6, and 7 cannot be written as a² + b².\nAnswer: 1 (1,0), 2 (1,1), 4 (2,0), 5 (1,2), 8 (2,2), 9 (3,0), 10 (1,3)",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => "[Board S4] Q36. Case Study (Combining Two Different Square Plots):\nA farmer owns two square plots of land with side lengths 7 m and 24 m. He wants to exchange them for a single square plot having the same total area.\n(a) What is the total area of the two square plots?\n(b) What should be the side length of the single new square plot?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Total area = 625 sq. m; Side length = 25 m', true],
                    ['Total area = 961 sq. m; Side length = 31 m', false],
                    ['Total area = 576 sq. m; Side length = 24 m', false],
                    ['Total area = 625 sq. m; Side length = 31 m', false],
                ],
                'solution' => "Step 1: Total area = 7² + 24² = 49 + 576 = 625 sq. m.\nStep 2: Side length of new square = √625 = 25 m.\nAnswer: Total area = 625 sq. m; Side length = 25 m",
            ],
            [
                'name' => "[Board S4] Q37. Case Study (Decimal Approximation of √2):\nStudents in a math lab approximate √2 by squaring decimals:\n1.41² = 1.9881, 1.42² = 2.0164, 1.414² = 1.999396, 1.415² = 2.002225.\n(a) Which of 1.414 and 1.415 is closer to √2?\n(b) If a student claims √2 = 1.4142, what is the last digit of (1.4142)² and why does this disprove √2 = 1.4142?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['1.414 is closer to √2; (1.4142)² ends in 4 (not 0), so it cannot equal 2', true],
                    ['1.415 is closer to √2; (1.4142)² ends in 2 (not 0)', false],
                    ['1.414 is closer to √2; (1.4142)² ends in 0, so it equals 2', false],
                    ['Both are equidistant; (1.4142)² ends in 4', false],
                ],
                'solution' => "Step 1: |2 − 1.999396| = 0.000604 while |2.002225 − 2| = 0.002225, so 1.414 is closer.\nStep 2: 2 × 2 = 4, so (1.4142)² ends in 4 (non-zero), proving it cannot be 2.00000000.\nAnswer: 1.414 is closer to √2; (1.4142)² ends in 4 (not 0), so it cannot equal 2",
            ],
            [
                'name' => "[Board S4] Q38. Case Study (History of Fermat’s Last Theorem):\nPierre de Fermat wrote in the margin of a book that xⁿ + yⁿ = zⁿ has no natural number solution for n > 2, adding that the margin was too small to contain his proof.\n(a) For how many years did Fermat’s Last Theorem remain unproven after his death (roughly)?\n(b) Who proved it in 1994, and at what age did he first read about it in 1963?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['More than 300 years; Andrew Wiles, who read about it at age 10', true],
                    ['About 50 years; Euclid, who read about it at age 10', false],
                    ['More than 300 years; Eric Bell, who read about it at age 15', false],
                    ['About 100 years; Andrew Wiles, who read about it at age 20', false],
                ],
                'solution' => "Step 1: There followed more than 300 years of failed attempts after Fermat’s death.\nStep 2: Andrew Wiles read Eric Bell’s book at age 10 in 1963 and eventually proved the theorem in 1994.\nAnswer: More than 300 years; Andrew Wiles, who read about it at age 10",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'The Baudhāyana-Pythagoras Theorem, Board Set-4',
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
