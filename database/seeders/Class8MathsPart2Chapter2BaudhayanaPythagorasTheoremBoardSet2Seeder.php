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

class Class8MathsPart2Chapter2BaudhayanaPythagorasTheoremBoardSet2Seeder extends Seeder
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
                'name' => '[Board S2] Q1. In Baudhāyana’s Śulba-Sūtra, what are ‘east-west’ and ‘north-south’ lines?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Horizontal and vertical lines perpendicular to each other', true],
                    ['Parallel diagonal lines', false],
                    ['Lines meeting at 45°', false],
                    ['Curved arcs of a circle', false],
                ],
                'solution' => "Step 1: Baudhāyana refers to horizontal and vertical perpendicular lines as ‘east-west’ and ‘north-south’ lines.\nAnswer: Horizontal and vertical lines perpendicular to each other",
            ],
            [
                'name' => '[Board S2] Q2. A sequence of squares is formed where each square is constructed on the diagonal of the previous square. If the first square has area 2 small triangles, how many small triangles are in the third square?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8', true],
                    ['4', false],
                    ['6', false],
                    ['16', false],
                ],
                'solution' => "Step 1: First square = 2 triangles, second square = 4 triangles, third square = 2 × 4 = 8 triangles.\nAnswer: 8",
            ],
            [
                'name' => '[Board S2] Q3. How many squares of half the side length of a given square are needed to completely fill the original square?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['3', false],
                    ['8', false],
                ],
                'solution' => "Step 1: A square with half the side length has (1/2)² = 1/4 of the original area.\nStep 2: Therefore, 4 such squares fill the original square.\nAnswer: 4",
            ],
            [
                'name' => '[Board S2] Q4. Which of the following is the correct one-decimal-place bound for √2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1.4 < √2 < 1.5', true],
                    ['1.3 < √2 < 1.4', false],
                    ['1.5 < √2 < 1.6', false],
                    ['1.2 < √2 < 1.3', false],
                ],
                'solution' => "Step 1: 1.4² = 1.96 < 2 and 1.5² = 2.25 > 2.\nStep 2: So 1.4 < √2 < 1.5.\nAnswer: 1.4 < √2 < 1.5",
            ],
            [
                'name' => '[Board S2] Q5. If a terminating decimal ends with the digit 4 (e.g., 1.414...4), what is the last digit of its square?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6', true],
                    ['0', false],
                    ['2', false],
                    ['4', false],
                ],
                'solution' => "Step 1: 4 × 4 = 16, which ends in 6.\nStep 2: Therefore, the square of any terminating decimal ending in 4 ends in 6, never 0.\nAnswer: 6",
            ],
            [
                'name' => '[Board S2] Q6. Which of the following triples of side lengths forms a right-angled triangle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['(7, 24, 25)', true],
                    ['(6, 7, 10)', false],
                    ['(5, 10, 12)', false],
                    ['(8, 12, 15)', false],
                ],
                'solution' => "Step 1: Check 7² + 24² = 49 + 576 = 625 = 25².\nAnswer: (7, 24, 25)",
            ],
            [
                'name' => '[Board S2] Q7. In an isosceles right triangle, if the equal sides are a = 4 units, what is the length of the hypotenuse?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['√32 units', true],
                    ['√16 units', false],
                    ['√8 units', false],
                    ['8 units', false],
                ],
                'solution' => "Step 1: c² = 2a² = 2 × 4² = 32 ⇒ c = √32 units.\nAnswer: √32 units",
            ],
            [
                'name' => '[Board S2] Q8. A right-angled triangle has shorter sides 8 cm and 12 cm. The square of its hypotenuse is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['208', true],
                    ['200', false],
                    ['80', false],
                    ['400', false],
                ],
                'solution' => "Step 1: c² = 8² + 12² = 64 + 144 = 208.\nAnswer: 208",
            ],
            [
                'name' => '[Board S2] Q9. Which of the following is the missing side a in a right-angled triangle with b = 40 and hypotenuse c = 41?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9', true],
                    ['11', false],
                    ['10', false],
                    ['7', false],
                ],
                'solution' => "Step 1: a² = c² − b² = 41² − 40² = 1681 − 1600 = 81.\nStep 2: a = √81 = 9.\nAnswer: 9",
            ],
            [
                'name' => '[Board S2] Q10. Who was the Greek philosopher-mathematician who lived a couple of hundred years after Baudhāyana and studied the same theorem?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Pythagoras (c. 500 BCE)', true],
                    ['Euclid (c. 300 BCE)', false],
                    ['Fermat (17th century)', false],
                    ['Bhāskarāchārya', false],
                ],
                'solution' => "Step 1: Pythagoras (c. 500 BCE) lived a couple of hundred years after Baudhāyana (c. 800 BCE).\nAnswer: Pythagoras (c. 500 BCE)",
            ],
            [
                'name' => '[Board S2] Q11. Which of the following is a scaled version of the primitive triple (5, 12, 13)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['(15, 36, 39)', true],
                    ['(10, 24, 25)', false],
                    ['(12, 35, 37)', false],
                    ['(15, 20, 25)', false],
                ],
                'solution' => "Step 1: Multiplying (5, 12, 13) by 3 gives (15, 36, 39).\nAnswer: (15, 36, 39)",
            ],
            [
                'name' => '[Board S2] Q12. In the formula (n − 1)² + (2n − 1) = n², what value of n corresponds to the odd square 25?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['13', true],
                    ['12', false],
                    ['25', false],
                    ['5', false],
                ],
                'solution' => "Step 1: 2n − 1 = 25 ⇒ 2n = 26 ⇒ n = 13.\nAnswer: 13",
            ],
            [
                'name' => '[Board S2] Q13. Which side of a right-angled triangle is ALWAYS the longest side?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Hypotenuse', true],
                    ['Base', false],
                    ['Perpendicular', false],
                    ['Any of the three sides', false],
                ],
                'solution' => "Step 1: Since c² = a² + b² and a², b² > 0, we have c² > a² and c² > b², so c > a and c > b.\nAnswer: Hypotenuse",
            ],
            [
                'name' => '[Board S2] Q14. A right-angled triangle has legs 10 units and x units, and hypotenuse √150 units. What is x?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['√50 units', true],
                    ['√250 units', false],
                    ['50 units', false],
                    ['5 units', false],
                ],
                'solution' => "Step 1: 10² + x² = (√150)² ⇒ 100 + x² = 150 ⇒ x² = 50 ⇒ x = √50 units.\nAnswer: √50 units",
            ],
            [
                'name' => '[Board S2] Q15. If (3k, 4k, 5k) is a Baudhāyana triple for any positive integer k, what is (3k)² + (4k)² equal to?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['25k²', true],
                    ['7k²', false],
                    ['12k²', false],
                    ['25k', false],
                ],
                'solution' => "Step 1: (3k)² + (4k)² = 9k² + 16k² = 25k² = (5k)².\nAnswer: 25k²",
            ],
            [
                'name' => '[Board S2] Q16. A square is constructed on a grid with vertices separated by 1 unit horizontally and 2 units vertically. What is its area?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5 sq. units', true],
                    ['3 sq. units', false],
                    ['4 sq. units', false],
                    ['9 sq. units', false],
                ],
                'solution' => "Step 1: Side² = 1² + 2² = 1 + 4 = 5 sq. units.\nAnswer: 5 sq. units",
            ],
            [
                'name' => '[Board S2] Q17. What is the name of the book by Eric Bell that inspired 10-year-old Andrew Wiles in 1963 to prove Fermat’s Last Theorem?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['The Last Problem', true],
                    ['Elements', false],
                    ['Śulba-Sūtra', false],
                    ['Līlāvatī', false],
                ],
                'solution' => "Step 1: In 1963, 10-year-old Andrew Wiles read Eric Bell’s book ‘The Last Problem’.\nAnswer: The Last Problem",
            ],
            [
                'name' => '[Board S2] Q18. For a right-angled triangle with legs 1.5 and 3.5, what is the square of the hypotenuse?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['14.5', true],
                    ['12.5', false],
                    ['10', false],
                    ['25', false],
                ],
                'solution' => "Step 1: c² = 1.5² + 3.5² = 2.25 + 12.25 = 14.5.\nAnswer: 14.5",
            ],
            [
                'name' => "[Board S2] Q19. Assertion (A): A square drawn inside a larger square by joining the midpoints of its sides has half the area of the larger square.\nReason (R): Adding east-west and north-south lines divides the larger square into 8 congruent triangles, of which 4 form the inner square.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', false],
                ],
                'solution' => "Step 1: Both A and R are true. Since 4 out of 8 congruent triangles form the inner square, its area is 4/8 = 1/2 of the outer square.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S2] Q20. Assertion (A): Every Baudhāyana triple can be generated using the odd-square method (n − 1)² + (2n − 1) = n².\nReason (R): In every triple generated by the odd-square method, one of the smaller side lengths differs from the hypotenuse by 1.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', true],
                ],
                'solution' => "Step 1: A is false because primitive triples like (8, 15, 17) cannot be generated by the odd-square method.\nStep 2: R is true because (n − 1) and n differ by 1.\nAnswer: A is false but R is true",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S2] Q21. Find the missing hypotenuse of a right-angled triangle with shorter sides 4 units and 10 units.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['√116 units', true],
                    ['√84 units', false],
                    ['14 units', false],
                    ['√104 units', false],
                ],
                'solution' => "Step 1: c² = 4² + 10² = 16 + 100 = 116.\nStep 2: c = √116 units.\nAnswer: √116 units",
            ],
            [
                'name' => '[Board S2] Q22. Find the missing shorter side of a right-angled triangle whose other shorter side is 27 units and hypotenuse is 45 units.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['36 units', true],
                    ['18 units', false],
                    ['32 units', false],
                    ['35 units', false],
                ],
                'solution' => "Step 1: b² = 45² − 27² = 2025 − 729 = 1296.\nStep 2: b = √1296 = 36 units (note: 3 × (9, 12, 15) = (27, 36, 45)).\nAnswer: 36 units",
            ],
            [
                'name' => '[Board S2] Q23. Find the length of the hypotenuse of an isosceles right triangle whose equal sides each measure 8 units, and state the two consecutive integers between which it lies.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['√128 units; between 11 and 12', true],
                    ['√128 units; between 10 and 11', false],
                    ['√64 units; equals 8', false],
                    ['√128 units; between 12 and 13', false],
                ],
                'solution' => "Step 1: c² = 2 × 8² = 128 ⇒ c = √128 units.\nStep 2: 11² = 121 and 12² = 144, so √128 lies between 11 and 12.\nAnswer: √128 units; between 11 and 12",
            ],
            [
                'name' => '[Board S2] Q24. Check whether (12, 35, 37) is a Baudhāyana triple and state whether it is primitive.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Yes, it is a primitive Baudhāyana triple', true],
                    ['Yes, it is a non-primitive Baudhāyana triple', false],
                    ['No, 12² + 35² ≠ 37²', false],
                    ['Yes, it is a scaled version of (3, 4, 5)', false],
                ],
                'solution' => "Step 1: 12² + 35² = 144 + 1225 = 1369 = 37².\nStep 2: gcd(12, 35, 37) = 1, so it is a primitive Baudhāyana triple.\nAnswer: Yes, it is a primitive Baudhāyana triple",
            ],
            [
                'name' => '[Board S2] Q25. Give the side length of a square whose area equals the difference of the areas of squares of side lengths 5 units and 7 units.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['√24 units', true],
                    ['2 units', false],
                    ['√74 units', false],
                    ['12 units', false],
                ],
                'solution' => "Step 1: Difference of areas = 7² − 5² = 49 − 25 = 24 sq. units.\nStep 2: Side length of the square = √24 units.\nAnswer: √24 units",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S2] Q26. Find the length of the hypotenuse of an isosceles right triangle with equal sides 6 units, and find one-decimal-place bounds for it.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['√72 units; 8.4 < √72 < 8.5', true],
                    ['√72 units; 8.5 < √72 < 8.6', false],
                    ['√36 units; equals 6', false],
                    ['√72 units; 8.3 < √72 < 8.4', false],
                ],
                'solution' => "Step 1: c² = 2 × 6² = 72 ⇒ c = √72 units.\nStep 2: 8.4² = 70.56 < 72 and 8.5² = 72.25 > 72.\nStep 3: Thus 8.4 < √72 < 8.5.\nAnswer: √72 units; 8.4 < √72 < 8.5",
            ],
            [
                'name' => '[Board S2] Q27. Verify that 1.414 < √2 < 1.415 by computing the squares of 1.414 and 1.415.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1.414² = 1.999396 < 2 and 1.415² = 2.002225 > 2', true],
                    ['1.414² = 1.998396 < 2 and 1.415² = 2.001225 > 2', false],
                    ['1.414² = 1.999396 < 2 and 1.415² = 2.000225 > 2', false],
                    ['1.414² = 2.000396 > 2 and 1.415² = 2.002225 > 2', false],
                ],
                'solution' => "Step 1: 1.414² = 1.999396, which is less than 2.\nStep 2: 1.415² = 2.002225, which is greater than 2.\nStep 3: Therefore, 1.414 < √2 < 1.415.\nAnswer: 1.414² = 1.999396 < 2 and 1.415² = 2.002225 > 2",
            ],
            [
                'name' => '[Board S2] Q28. Using the odd-square method (n − 1)² + (2n − 1) = n², find the Baudhāyana triples corresponding to the odd squares 121 and 169.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(11, 60, 61) and (13, 84, 85)', true],
                    ['(11, 61, 62) and (13, 85, 86)', false],
                    ['(11, 120, 121) and (13, 168, 169)', false],
                    ['(10, 60, 61) and (12, 84, 85)', false],
                ],
                'solution' => "Step 1: For 121: 2n − 1 = 121 ⇒ n = 61, giving 60² + 11² = 61² ⇒ (11, 60, 61).\nStep 2: For 169: 2n − 1 = 169 ⇒ n = 85, giving 84² + 13² = 85² ⇒ (13, 84, 85).\nAnswer: (11, 60, 61) and (13, 84, 85)",
            ],
            [
                'name' => '[Board S2] Q29. Find the missing side length in each right triangle (hypotenuse c): (i) a = 5, b = 7 and (ii) a = 8, b = 12.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) c = √74, (ii) c = √208', true],
                    ['(i) c = √24, (ii) c = √80', false],
                    ['(i) c = 12, (ii) c = 20', false],
                    ['(i) c = √74, (ii) c = √193', false],
                ],
                'solution' => "Step 1: For (i), c² = 5² + 7² = 25 + 49 = 74 ⇒ c = √74.\nStep 2: For (ii), c² = 8² + 12² = 64 + 144 = 208 ⇒ c = √208.\nAnswer: (i) c = √74, (ii) c = √208",
            ],
            [
                'name' => '[Board S2] Q30. A rhombus has side length 25 units and one diagonal of length 14 units. Find the length of its other diagonal.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['48 units', true],
                    ['24 units', false],
                    ['36 units', false],
                    ['50 units', false],
                ],
                'solution' => "Step 1: Half of the given diagonal = 14/2 = 7 units.\nStep 2: Let half of the other diagonal be x. Since diagonals bisect at 90°: 7² + x² = 25² ⇒ 49 + x² = 625 ⇒ x² = 576 ⇒ x = 24.\nStep 3: Full length of the other diagonal = 2 × 24 = 48 units.\nAnswer: 48 units",
            ],
            [
                'name' => '[Board S2] Q31. Give 3 examples of rectangles whose side lengths and diagonals are all integers, using distinct primitive Baudhāyana triples.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['3 × 4 (diag 5), 5 × 12 (diag 13), 8 × 15 (diag 17)', true],
                    ['3 × 4 (diag 5), 6 × 8 (diag 10), 9 × 12 (diag 15)', false],
                    ['2 × 3 (diag 5), 4 × 5 (diag 9), 5 × 12 (diag 13)', false],
                    ['3 × 5 (diag 4), 5 × 13 (diag 12), 8 × 17 (diag 15)', false],
                ],
                'solution' => "Step 1: The sides and diagonal of a rectangle form a right triangle.\nStep 2: Distinct primitive triples give: 3 × 4 (diagonal 5), 5 × 12 (diagonal 13), and 8 × 15 (diagonal 17).\nAnswer: 3 × 4 (diag 5), 5 × 12 (diag 13), 8 × 15 (diag 17)",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S2] Q32. Explain Baudhāyana’s paper-cutting method (Śulba-Sūtra Verse 2.1) for combining two different-sized squares of sides a and b (b > a) into a single square using only two cuts and three pieces. Verify the area for a = 5 cm and b = 12 cm.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Cut along two diagonals of rectangles of size a × b to form 3 pieces; rearranging gives a square of side c = 13 cm and area 169 sq. cm', true],
                    ['Cut both squares into 4 triangles each; rearranging gives a square of side 17 cm and area 289 sq. cm', false],
                    ['Cut along the midpoints of both squares; rearranging gives a square of side 13 cm and area 144 sq. cm', false],
                    ['Cut along one diagonal only; rearranging gives a rectangle of area 169 sq. cm', false],
                ],
                'solution' => "Step 1: Place the two squares of sides a and b side by side. Mark a distance a from the left of the larger square (leaving b − a).\nStep 2: Make two cuts of length c (the diagonal of an a × b rectangle) to split the combined shape into 3 pieces.\nStep 3: Rearranging these 3 pieces forms a single square of side c, whose area is a² + b².\nStep 4: For a = 5 cm, b = 12 cm: c² = 5² + 12² = 25 + 144 = 169 sq. cm, so c = 13 cm.\nAnswer: Cut along two diagonals of rectangles of size a × b to form 3 pieces; rearranging gives a square of side c = 13 cm and area 169 sq. cm",
            ],
            [
                'name' => '[Board S2] Q33. Prove algebraically that if (a, b, c) is a Baudhāyana triple, then (ka, kb, kc) is also a Baudhāyana triple for any positive integer k. Using this, generate 3 scaled versions of (5, 12, 13) and state whether they are primitive.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(ka)² + (kb)² = k²(a² + b²) = k²c² = (kc)²; scaled versions (10,24,26), (15,36,39), (20,48,52) are non-primitive', true],
                    ['(ka)² + (kb)² = k(a² + b²) = kc²; scaled versions (10,24,26), (15,36,39), (20,48,52) are primitive', false],
                    ['(ka)² + (kb)² = k²(a² + b²) = (kc)²; scaled versions (10,24,26), (15,36,39), (20,48,52) are primitive', false],
                    ['(ka)² + (kb)² = (k+a)² + (k+b)²; scaled versions are non-primitive', false],
                ],
                'solution' => "Step 1: Since (a, b, c) is a Baudhāyana triple, a² + b² = c².\nStep 2: (ka)² + (kb)² = k²a² + k²b² = k²(a² + b²) = k²c² = (kc)².\nStep 3: For k = 2, 3, 4 on (5, 12, 13): (10, 24, 26), (15, 36, 39), (20, 48, 52).\nStep 4: None of these are primitive because each has common factor k > 1.\nAnswer: (ka)² + (kb)² = k²(a² + b²) = k²c² = (kc)²; scaled versions (10,24,26), (15,36,39), (20,48,52) are non-primitive",
            ],
            [
                'name' => '[Board S2] Q34. Explain why √2 cannot be a terminating decimal, and find the bounds of the hypotenuse of an isosceles right triangle with equal sides 9 units up to one decimal place.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Squaring a terminating decimal with a non-zero last digit gives a non-zero last digit, never 2.000...; hypotenuse √162 lies between 12.7 and 12.8', true],
                    ['Squaring any decimal always ends in 2; hypotenuse √162 lies between 12.6 and 12.7', false],
                    ['√2 is a fraction 1414/1000; hypotenuse √162 lies between 12.7 and 12.8', false],
                    ['Squaring a terminating decimal gives 2.000...; hypotenuse √81 equals 9', false],
                ],
                'solution' => "Step 1: If a terminating decimal has a non-zero last digit d (1 to 9), then d² ends in a non-zero digit (1, 4, 9, 6, 5, 6, 9, 4, 1), so its square cannot be 2.000...\nStep 2: For a = 9, c = √(2 × 9²) = √162.\nStep 3: 12.7² = 161.29 < 162 and 12.8² = 163.84 > 162, so 12.7 < √162 < 12.8.\nAnswer: Squaring a terminating decimal with a non-zero last digit gives a non-zero last digit, never 2.000...; hypotenuse √162 lies between 12.7 and 12.8",
            ],
            [
                'name' => '[Board S2] Q35. An equilateral triangle has side length 10 units. Show how its altitude divides it into two congruent right triangles, find the exact height, and calculate the area of the equilateral triangle.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Altitude bisects the base into 5 and 5; height = 5√3 units; area = 25√3 sq. units', true],
                    ['Altitude bisects the base into 5 and 5; height = 5√2 units; area = 25√2 sq. units', false],
                    ['Altitude bisects the base into 4 and 6; height = 8 units; area = 40 sq. units', false],
                    ['Altitude bisects the base into 5 and 5; height = 10√3 units; area = 50√3 sq. units', false],
                ],
                'solution' => "Step 1: The altitude from a vertex to the opposite side forms two right triangles with hypotenuse 10 and shared leg h, so by RHS congruence they are congruent and the base is bisected into 5 units each.\nStep 2: h² + 5² = 10² ⇒ h² = 100 − 25 = 75 ⇒ h = √75 = 5√3 units.\nStep 3: Area = (1/2) × 10 × 5√3 = 25√3 sq. units.\nAnswer: Altitude bisects the base into 5 and 5; height = 5√3 units; area = 25√3 sq. units",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => "[Board S2] Q36. Case Study (Doubling a Square Using Paper):\nRiya cuts out two identical paper squares, Square 1 and Square 2, each of side 6 cm. She cuts Square 2 along both diagonals into 4 congruent triangles (pieces 5, 6, 7, 8) and arranges them around Square 1 to form a larger square.\n(a) What is the area of the new larger square?\n(b) What is the side length of the new larger square?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Area = 72 sq. cm; Side length = √72 cm (approx. 8.49 cm)', true],
                    ['Area = 144 sq. cm; Side length = 12 cm', false],
                    ['Area = 36 sq. cm; Side length = 6 cm', false],
                    ['Area = 72 sq. cm; Side length = 12 cm', false],
                ],
                'solution' => "Step 1: Area of Square 1 = 6² = 36 sq. cm.\nStep 2: Adding Square 2 (36 sq. cm) doubles the area: 36 + 36 = 72 sq. cm.\nStep 3: Side length of the larger square = √72 cm (which is the diagonal of a 6 cm square).\nAnswer: Area = 72 sq. cm; Side length = √72 cm (approx. 8.49 cm)",
            ],
            [
                'name' => "[Board S2] Q37. Case Study (Infinite Dot Grid Squares):\nOn an infinite square dot grid where adjacent horizontal or vertical dots are 1 unit apart, students construct tilted and upright squares using grid dots as vertices.\n(a) Which of the following integer areas can be formed: 8 sq. units, 10 sq. units, 11 sq. units, 13 sq. units?\n(b) For a square of area 13 sq. units, what are the horizontal and vertical dot offsets (a, b)?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['8, 10, and 13 can be formed (11 cannot); offsets for 13 are (2, 3)', true],
                    ['8, 10, 11, and 13 can all be formed; offsets for 13 are (1, 12)', false],
                    ['Only 8 and 10 can be formed; offsets for 13 are (3, 4)', false],
                    ['8 and 13 can be formed (10 and 11 cannot); offsets for 13 are (2, 3)', false],
                ],
                'solution' => "Step 1: 8 = 2² + 2², 10 = 1² + 3², 13 = 2² + 3² are sums of two squares.\nStep 2: 11 cannot be written as a² + b² for integers a, b.\nStep 3: For area 13, the offsets are 2 and 3 (since 2² + 3² = 4 + 9 = 13).\nAnswer: 8, 10, and 13 can be formed (11 cannot); offsets for 13 are (2, 3)",
            ],
            [
                'name' => "[Board S2] Q38. Case Study (Fermat’s Last Theorem & Baudhāyana Triples):\nIn class, students compare Baudhāyana’s equation a² + b² = c² with Fermat’s equation xⁿ + yⁿ = zⁿ.\n(a) How many integer solutions exist for a² + b² = c²?\n(b) How many natural number solutions exist for x³ + y³ = z³ and x⁴ + y⁴ = z⁴?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Infinitely many for a² + b² = c²; Zero solutions for n = 3 and n = 4', true],
                    ['Only 6 solutions for a² + b² = c²; Infinitely many for n = 3 and n = 4', false],
                    ['Infinitely many for a² + b² = c²; 1 solution each for n = 3 and n = 4', false],
                    ['Zero solutions for a² + b² = c²; Zero solutions for n = 3 and n = 4', false],
                ],
                'solution' => "Step 1: Since (3k, 4k, 5k) is a Baudhāyana triple for every positive integer k, there are infinitely many solutions to a² + b² = c².\nStep 2: By Fermat’s Last Theorem (proved by Andrew Wiles in 1994), xⁿ + yⁿ = zⁿ has no natural number solutions for any n > 2, including n = 3 and n = 4.\nAnswer: Infinitely many for a² + b² = c²; Zero solutions for n = 3 and n = 4",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'The Baudhāyana-Pythagoras Theorem, Board Set-2',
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
