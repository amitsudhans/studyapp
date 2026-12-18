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

class Class8MathsPart2Chapter2BaudhayanaPythagorasTheoremBoardSet1Seeder extends Seeder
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
                'name' => '[Board S1] Q1. If the side length of a square is doubled, how many times does its area increase compared to the original square?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4 times', true],
                    ['2 times', false],
                    ['8 times', false],
                    ['3 times', false],
                ],
                'solution' => "Step 1: Let the original side be s, so original area = s².\nStep 2: Doubling the side gives 2s, so new area = (2s)² = 4s².\nAnswer: 4 times",
            ],
            [
                'name' => '[Board S1] Q2. According to Baudhāyana’s Śulba-Sūtra (Verse 1.9), a square with double the area of a given square is constructed on its:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Diagonal', true],
                    ['Half-side', false],
                    ['Perimeter', false],
                    ['Double-side', false],
                ],
                'solution' => "Step 1: Baudhāyana’s Śulba-Sūtra (Verse 1.9) states that the diagonal of a square produces a square of double the area of the original square.\nAnswer: Diagonal",
            ],
            [
                'name' => '[Board S1] Q3. If a square of side 1 unit is divided into 2 congruent isosceles right triangles, how many such triangles make up the square constructed on its diagonal?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['6', false],
                    ['8', false],
                ],
                'solution' => "Step 1: The original square has 2 congruent triangles.\nStep 2: The square on its diagonal has double the area, so it is made of 2 × 2 = 4 such triangles.\nAnswer: 4",
            ],
            [
                'name' => '[Board S1] Q4. A square has side length 10 cm. What is the area of a square whose side length is half of 10 cm?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['25 sq. cm', true],
                    ['50 sq. cm', false],
                    ['20 sq. cm', false],
                    ['75 sq. cm', false],
                ],
                'solution' => "Step 1: Half of 10 cm = 5 cm.\nStep 2: Area = 5² = 25 sq. cm (which is 1/4 of 100 sq. cm).\nAnswer: 25 sq. cm",
            ],
            [
                'name' => '[Board S1] Q5. In a right-angled triangle, the side opposite to the right angle is called the:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Hypotenuse', true],
                    ['Altitude', false],
                    ['Median', false],
                    ['Base', false],
                ],
                'solution' => "Step 1: By definition, in a right-angled triangle, the side opposite the 90° angle is called the hypotenuse.\nAnswer: Hypotenuse",
            ],
            [
                'name' => '[Board S1] Q6. What is the length of the hypotenuse of an isosceles right-angled triangle whose equal sides each measure 1 unit?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['√2 units', true],
                    ['2 units', false],
                    ['1 unit', false],
                    ['√3 units', false],
                ],
                'solution' => "Step 1: Using c² = 2a² with a = 1: c² = 2(1)² = 2.\nStep 2: Therefore, c = √2 units.\nAnswer: √2 units",
            ],
            [
                'name' => '[Board S1] Q7. Between which two numbers with two decimal places does √2 lie?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1.41 and 1.42', true],
                    ['1.40 and 1.41', false],
                    ['1.42 and 1.43', false],
                    ['1.44 and 1.45', false],
                ],
                'solution' => "Step 1: 1.41² = 1.9881 < 2 and 1.42² = 2.0164 > 2.\nStep 2: Hence 1.41 < √2 < 1.42.\nAnswer: 1.41 and 1.42",
            ],
            [
                'name' => '[Board S1] Q8. Which ancient mathematician gave the proof that √2 cannot be expressed as a fraction m/n of counting numbers?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Euclid', true],
                    ['Fermat', false],
                    ['Andrew Wiles', false],
                    ['Bhāskarāchārya', false],
                ],
                'solution' => "Step 1: Euclid proved in his book Elements (c. 300 BCE) that √2 cannot be expressed as a fraction m/n.\nAnswer: Euclid",
            ],
            [
                'name' => '[Board S1] Q9. In an isosceles right triangle, if the equal sides are a = 6 units, what is the square of the hypotenuse c²?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['72', true],
                    ['36', false],
                    ['18', false],
                    ['144', false],
                ],
                'solution' => "Step 1: For an isosceles right triangle, c² = 2a².\nStep 2: Substituting a = 6 gives c² = 2 × 6² = 2 × 36 = 72.\nAnswer: 72",
            ],
            [
                'name' => '[Board S1] Q10. If the hypotenuse of an isosceles right triangle is √72 units, what is the length of each of its equal sides?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6 units', true],
                    ['8 units', false],
                    ['12 units', false],
                    ['36 units', false],
                ],
                'solution' => "Step 1: c² = 2a² ⇒ (√72)² = 2a² ⇒ 72 = 2a².\nStep 2: a² = 36 ⇒ a = 6 units.\nAnswer: 6 units",
            ],
            [
                'name' => '[Board S1] Q11. According to Baudhāyana’s Theorem, if a right-angled triangle has shorter sides a = 3 cm and b = 4 cm, the hypotenuse c is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5 cm', true],
                    ['7 cm', false],
                    ['6 cm', false],
                    ['25 cm', false],
                ],
                'solution' => "Step 1: c² = a² + b² = 3² + 4² = 9 + 16 = 25.\nStep 2: c = √25 = 5 cm.\nAnswer: 5 cm",
            ],
            [
                'name' => '[Board S1] Q12. Which of the following is NOT a Baudhāyana (Pythagorean) triple?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['(4, 5, 6)', true],
                    ['(3, 4, 5)', false],
                    ['(5, 12, 13)', false],
                    ['(8, 15, 17)', false],
                ],
                'solution' => "Step 1: Check 4² + 5² = 16 + 25 = 41 ≠ 6² (36).\nStep 2: All other triples satisfy a² + b² = c².\nAnswer: (4, 5, 6)",
            ],
            [
                'name' => '[Board S1] Q13. Which of the following is a primitive Baudhāyana triple?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['(5, 12, 13)', true],
                    ['(6, 8, 10)', false],
                    ['(9, 12, 15)', false],
                    ['(15, 36, 39)', false],
                ],
                'solution' => "Step 1: A primitive triple has no common factor greater than 1.\nStep 2: gcd(5, 12, 13) = 1, whereas (6,8,10), (9,12,15), and (15,36,39) have common factors 2, 3, and 3 respectively.\nAnswer: (5, 12, 13)",
            ],
            [
                'name' => '[Board S1] Q14. If (3, 4, 5) is scaled by k = 4, which Baudhāyana triple is obtained?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['(12, 16, 20)', true],
                    ['(7, 8, 9)', false],
                    ['(9, 12, 15)', false],
                    ['(12, 16, 25)', false],
                ],
                'solution' => "Step 1: Multiply each term of (3, 4, 5) by 4: (4×3, 4×4, 4×5) = (12, 16, 20).\nAnswer: (12, 16, 20)",
            ],
            [
                'name' => '[Board S1] Q15. What is the sum of the first 5 odd numbers: 1 + 3 + 5 + 7 + 9?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['25', true],
                    ['16', false],
                    ['20', false],
                    ['36', false],
                ],
                'solution' => "Step 1: The sum of the first n odd numbers is n².\nStep 2: For n = 5, sum = 5² = 25.\nAnswer: 25",
            ],
            [
                'name' => '[Board S1] Q16. Fermat’s Last Theorem states that the equation xⁿ + yⁿ = zⁿ has no solution in natural numbers when:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['n > 2', true],
                    ['n = 2', false],
                    ['n = 1', false],
                    ['n < 2', false],
                ],
                'solution' => "Step 1: Fermat’s Last Theorem states that xⁿ + yⁿ = zⁿ has no positive integer solutions for n > 2.\nAnswer: n > 2",
            ],
            [
                'name' => '[Board S1] Q17. Who finally proved Fermat’s Last Theorem in 1994?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Andrew Wiles', true],
                    ['Pierre de Fermat', false],
                    ['Baudhāyana', false],
                    ['Pythagoras', false],
                ],
                'solution' => "Step 1: After more than 300 years of failed attempts, Andrew Wiles proved Fermat’s Last Theorem in 1994.\nAnswer: Andrew Wiles",
            ],
            [
                'name' => '[Board S1] Q18. What is the length of the diagonal of a square with side length 5 cm?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['√50 cm', true],
                    ['√25 cm', false],
                    ['10 cm', false],
                    ['√10 cm', false],
                ],
                'solution' => "Step 1: Diagonal d satisfies d² = 5² + 5² = 25 + 25 = 50.\nStep 2: d = √50 cm (or 5√2 cm).\nAnswer: √50 cm",
            ],
            [
                'name' => "[Board S1] Q19. Assertion (A): The decimal expansion of √2 is non-terminating.\nReason (R): Any terminating decimal with a non-zero last digit, when squared, produces a decimal with a non-zero last digit and therefore cannot equal 2.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', false],
                ],
                'solution' => "Step 1: A is true because √2 = 1.41421356... does not terminate.\nStep 2: R is true and explains why: squaring a terminating decimal ending in a non-zero digit (1–9) always ends in a non-zero digit, so it can never be 2.000...\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S1] Q20. Assertion (A): The triple (9, 12, 15) is a primitive Baudhāyana triple.\nReason (R): A Baudhāyana triple (a, b, c) is called primitive if a, b, and c have no common factor greater than 1.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', true],
                ],
                'solution' => "Step 1: A is false because 9, 12, and 15 share a common factor 3 (> 1), so (9, 12, 15) is non-primitive (a scaled version of (3, 4, 5)).\nStep 2: R is the true definition of a primitive Baudhāyana triple.\nAnswer: A is false but R is true",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S1] Q21. If a right-angled triangle has shorter sides of lengths 5 cm and 12 cm, find the length of its hypotenuse.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['13 cm', true],
                    ['17 cm', false],
                    ['11 cm', false],
                    ['15 cm', false],
                ],
                'solution' => "Step 1: By Baudhāyana’s Theorem, c² = a² + b² = 5² + 12² = 25 + 144 = 169.\nStep 2: c = √169 = 13 cm.\nAnswer: 13 cm",
            ],
            [
                'name' => '[Board S1] Q22. A right-angled triangle has a short side of length 8 cm and hypotenuse of length 17 cm. Find the length of the third side.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['15 cm', true],
                    ['9 cm', false],
                    ['12 cm', false],
                    ['16 cm', false],
                ],
                'solution' => "Step 1: a² + b² = c² ⇒ 8² + b² = 17² ⇒ 64 + b² = 289.\nStep 2: b² = 289 − 64 = 225 ⇒ b = √225 = 15 cm.\nAnswer: 15 cm",
            ],
            [
                'name' => '[Board S1] Q23. Find the missing hypotenuse (in radical form) of a right-angled triangle whose shorter sides are 7 units and 9 units.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['√130 units', true],
                    ['√32 units', false],
                    ['16 units', false],
                    ['√128 units', false],
                ],
                'solution' => "Step 1: c² = 7² + 9² = 49 + 81 = 130.\nStep 2: c = √130 units.\nAnswer: √130 units",
            ],
            [
                'name' => '[Board S1] Q24. Find the equal side lengths of an isosceles right triangle whose hypotenuse is 10 units.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['√50 units', true],
                    ['5 units', false],
                    ['√200 units', false],
                    ['10 units', false],
                ],
                'solution' => "Step 1: For an isosceles right triangle, c² = 2a².\nStep 2: 10² = 2a² ⇒ 100 = 2a² ⇒ a² = 50 ⇒ a = √50 units (approx. 7.07 units).\nAnswer: √50 units",
            ],
            [
                'name' => '[Board S1] Q25. List all Baudhāyana triples whose numbers are all less than or equal to 20.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(3, 4, 5), (6, 8, 10), (9, 12, 15), (12, 16, 20), (5, 12, 13), (8, 15, 17)', true],
                    ['(3, 4, 5), (5, 12, 13), (7, 24, 25), (8, 15, 17)', false],
                    ['(3, 4, 5), (6, 8, 10), (9, 12, 15), (12, 16, 20)', false],
                    ['(3, 4, 5), (6, 8, 10), (10, 12, 14), (5, 12, 13)', false],
                ],
                'solution' => "Step 1: Scaled versions of (3, 4, 5) up to 20: (3, 4, 5), (6, 8, 10), (9, 12, 15), (12, 16, 20).\nStep 2: Other primitive triples up to 20: (5, 12, 13) and (8, 15, 17).\nAnswer: (3, 4, 5), (6, 8, 10), (9, 12, 15), (12, 16, 20), (5, 12, 13), (8, 15, 17)",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S1] Q26. Find the hypotenuse of an isosceles right triangle with equal sides of length 3 units, and give one-decimal-place bounds for its length.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['√18 units; lies between 4.2 and 4.3', true],
                    ['√18 units; lies between 4.1 and 4.2', false],
                    ['√9 units; lies between 2.9 and 3.1', false],
                    ['√12 units; lies between 3.4 and 3.5', false],
                ],
                'solution' => "Step 1: c² = 2a² = 2(3²) = 18 ⇒ c = √18 units.\nStep 2: Check squares: 4.2² = 17.64 < 18 and 4.3² = 18.49 > 18.\nStep 3: Thus 4.2 < √18 < 4.3.\nAnswer: √18 units; lies between 4.2 and 4.3",
            ],
            [
                'name' => '[Board S1] Q27. In a right triangle with hypotenuse c, find the missing side length when: (i) a = 9, c = 15 and (ii) a = 7, b = 12.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) b = 12, (ii) c = √193', true],
                    ['(i) b = 10, (ii) c = √193', false],
                    ['(i) b = 12, (ii) c = √95', false],
                    ['(i) b = 6, (ii) c = 19', false],
                ],
                'solution' => "Step 1: For (i), b² = 15² − 9² = 225 − 81 = 144 ⇒ b = 12.\nStep 2: For (ii), c² = 7² + 12² = 49 + 144 = 193 ⇒ c = √193.\nAnswer: (i) b = 12, (ii) c = √193",
            ],
            [
                'name' => '[Board S1] Q28. Using the odd-square identity (n − 1)² + (2n − 1) = n², generate the Baudhāyana triple corresponding to the odd square 49.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(7, 24, 25)', true],
                    ['(7, 25, 26)', false],
                    ['(49, 48, 50)', false],
                    ['(9, 40, 41)', false],
                ],
                'solution' => "Step 1: Set 2n − 1 = 49 ⇒ 2n = 50 ⇒ n = 25.\nStep 2: Substitute n = 25 into (n − 1)² + (2n − 1) = n²:\n24² + 49 = 25² ⇒ 24² + 7² = 25².\nAnswer: (7, 24, 25)",
            ],
            [
                'name' => '[Board S1] Q29. Find the side length of a rhombus whose diagonals are of length 24 units and 70 units.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['37 units', true],
                    ['35 units', false],
                    ['47 units', false],
                    ['74 units', false],
                ],
                'solution' => "Step 1: The diagonals of a rhombus bisect each other at 90°.\nStep 2: Half-diagonals are 24/2 = 12 units and 70/2 = 35 units.\nStep 3: Side² = 12² + 35² = 144 + 1225 = 1369 ⇒ Side = √1369 = 37 units.\nAnswer: 37 units",
            ],
            [
                'name' => '[Board S1] Q30. Using the dots of a square grid as vertices, which of the following areas CANNOT be created as a square on the grid: 2 sq. units, 3 sq. units, 4 sq. units, or 5 sq. units? Why?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['3 sq. units, because 3 cannot be written as a² + b² for integers a and b', true],
                    ['2 sq. units, because 2 is not a perfect square', false],
                    ['5 sq. units, because 5 cannot be written as a² + b² for integers a and b', false],
                    ['4 sq. units, because grid squares cannot be tilted', false],
                ],
                'solution' => "Step 1: A grid square’s side connects two grid points separated by integers a horizontally and b vertically, so its area is a² + b².\nStep 2: 2 = 1² + 1², 4 = 2² + 0², and 5 = 1² + 2² are all possible.\nStep 3: No integers a, b satisfy a² + b² = 3, so 3 sq. units cannot be created.\nAnswer: 3 sq. units, because 3 cannot be written as a² + b² for integers a and b",
            ],
            [
                'name' => '[Board S1] Q31. Find the area of an equilateral triangle with side length 6 units.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['9√3 sq. units', true],
                    ['18√3 sq. units', false],
                    ['6√3 sq. units', false],
                    ['18 sq. units', false],
                ],
                'solution' => "Step 1: Draw an altitude from one vertex to the opposite side; it bisects the base of 6 units into two halves of 3 units each.\nStep 2: Height h = √(6² − 3²) = √(36 − 9) = √27 = 3√3 units.\nStep 3: Area = (1/2) × base × height = (1/2) × 6 × 3√3 = 9√3 sq. units.\nAnswer: 9√3 sq. units",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S1] Q32. In Baudhāyana’s proof of combining two squares of sides a and b (with b > a), four congruent right triangles T, U, W, X and a central square V of side (b − a) are arranged. If the acute angles of each triangle are x° and (90 − x)°, explain why all angles of the new figure (T + U + V) are 90° and verify its area when a = 6 and b = 8.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Each corner angle is x + (90 − x) = 90°; new square side = 10, area = 100 sq. units', true],
                    ['Each corner angle is 180 − 2x = 90°; new square side = 14, area = 196 sq. units', false],
                    ['Each corner angle is x + (90 − x) = 90°; new square side = 10, area = 64 sq. units', false],
                    ['Each corner angle is 90 − x = 90°; new square side = 8, area = 64 sq. units', false],
                ],
                'solution' => "Step 1: At each vertex of the new 4-sided figure (T + U + V), two acute angles of congruent right triangles meet: x° + (90 − x)° = 90°, so all four angles are right angles and all sides equal the hypotenuse c, making it a square.\nStep 2: Area(T + U + V) = Area(V + W + X) = a² + b².\nStep 3: For a = 6, b = 8: c² = 6² + 8² = 36 + 64 = 100, so side c = 10 and area = 100 sq. units.\nAnswer: Each corner angle is x + (90 − x) = 90°; new square side = 10, area = 100 sq. units",
            ],
            [
                'name' => '[Board S1] Q33. Using Baudhāyana’s Śulba-Sūtra constructions (Verse 1.10), how can you construct a square whose area is (i) 3 times and (ii) 5 times the area of a given square of side 1 unit? Also state the side length of each constructed square.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) Right triangle with sides 1 and √2 gives hypotenuse √3 (area 3); (ii) Right triangle with sides 1 and 2 gives hypotenuse √5 (area 5)', true],
                    ['(i) Triple the side to 3 (area 3); (ii) Multiply side by 5 (area 5)', false],
                    ['(i) Right triangle with sides 1 and 2 gives hypotenuse √5 (area 3); (ii) Right triangle with sides 2 and 3 gives hypotenuse √13 (area 5)', false],
                    ['(i) Right triangle with sides 1 and 1 gives hypotenuse √2 (area 3); (ii) Right triangle with sides 2 and 2 gives hypotenuse √8 (area 5)', false],
                ],
                'solution' => "Step 1: For triple area (3 sq. units): First construct a square of double area (side √2) on the diagonal of the unit square. Then form a right triangle with shorter sides 1 and √2; its hypotenuse c satisfies c² = 1² + (√2)² = 1 + 2 = 3, so the square on it has area 3 sq. units and side √3.\nStep 2: For 5 times area (5 sq. units): Form a right triangle with shorter sides 1 and 2 (a rectangle of 1 × 2); its hypotenuse satisfies c² = 1² + 2² = 1 + 4 = 5, so the square on it has area 5 sq. units and side √5.\nAnswer: (i) Right triangle with sides 1 and √2 gives hypotenuse √3 (area 3); (ii) Right triangle with sides 1 and 2 gives hypotenuse √5 (area 5)",
            ],
            [
                'name' => '[Board S1] Q34. Show that if (a, b, c) is a Baudhāyana triple with a common factor f > 1, then (a/f, b/f, c/f) is also a Baudhāyana triple. Apply this to (15, 36, 39) to find its primitive triple and verify it.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a/f)² + (b/f)² = (a² + b²)/f² = c²/f² = (c/f)²; dividing (15, 36, 39) by f = 3 gives (5, 12, 13)', true],
                    ['(a/f)² + (b/f)² = c²; dividing (15, 36, 39) by f = 5 gives (3, 7, 8)', false],
                    ['(a/f)² + (b/f)² = (a² + b²)/f; dividing (15, 36, 39) by f = 3 gives (5, 12, 13)', false],
                    ['Dividing (15, 36, 39) by f = 3 gives (5, 12, 13), which is not a Baudhāyana triple', false],
                ],
                'solution' => "Step 1: Since a² + b² = c², dividing both sides by f² gives (a/f)² + (b/f)² = (a² + b²)/f² = c²/f² = (c/f)².\nStep 2: For (15, 36, 39), the greatest common factor is f = 3.\nStep 3: Dividing by 3 yields (15/3, 36/3, 39/3) = (5, 12, 13).\nStep 4: Verification: 5² + 12² = 25 + 144 = 169 = 13².\nAnswer: (a/f)² + (b/f)² = (a² + b²)/f² = c²/f² = (c/f)²; dividing (15, 36, 39) by f = 3 gives (5, 12, 13)",
            ],
            [
                'name' => '[Board S1] Q35. Explain Euclid’s reasoning for why √2 cannot be written as a fraction m/n of counting numbers, and find the bounds of √288 (the hypotenuse of an isosceles right triangle with equal sides 12) between two consecutive integers.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['2n² = m² makes prime 2 occur an odd number of times on LHS and even on RHS (impossible); √288 lies between 16 and 17', true],
                    ['2n² = m² makes prime 2 occur an even number of times on LHS and odd on RHS; √288 lies between 17 and 18', false],
                    ['2n = m makes m even and n odd; √288 lies between 15 and 16', false],
                    ['2n² = m² is impossible because n > m; √288 lies between 16 and 17', false],
                ],
                'solution' => "Step 1: If √2 = m/n, then 2 = m²/n², so 2n² = m².\nStep 2: In the prime factorization of any square number, every prime occurs an even number of times. Thus 2 occurs an even number of times in m² and in n², so 2 occurs an odd number of times in 2n² (LHS) and an even number of times in m² (RHS)—a contradiction.\nStep 3: For a = 12, c² = 2 × 12² = 288 ⇒ c = √288.\nStep 4: Since 16² = 256 and 17² = 289, √288 lies between 16 and 17.\nAnswer: 2n² = m² makes prime 2 occur an odd number of times on LHS and even on RHS (impossible); √288 lies between 16 and 17",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => "[Board S1] Q36. Case Study (Bhāskarāchārya’s Līlāvatī — Lotus in a Lake):\nIn a lake, a lotus flower peeps out of the water with the tip of its stem 1 unit above the water surface. On being swayed by a gentle breeze, the tip touches the water 3 units away from its original position (assuming the stem was initially perpendicular to the water surface).\n(a) If x is the depth of the lake, what is the total length of the stem?\n(b) What is the depth of the lake?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Total stem length = x + 1 units; Depth of lake x = 4 units', true],
                    ['Total stem length = x + 1 units; Depth of lake x = 5 units', false],
                    ['Total stem length = x − 1 units; Depth of lake x = 3 units', false],
                    ['Total stem length = x + 3 units; Depth of lake x = 4 units', false],
                ],
                'solution' => "Step 1: Total length of the stem = x + 1 units.\nStep 2: The water surface, submerged stem, and tilted stem form a right triangle with sides 3, x, and hypotenuse (x + 1).\nStep 3: By Baudhāyana’s Theorem: 3² + x² = (x + 1)² ⇒ 9 + x² = x² + 2x + 1 ⇒ 9 = 2x + 1 ⇒ 2x = 8 ⇒ x = 4 units.\nAnswer: Total stem length = x + 1 units; Depth of lake x = 4 units",
            ],
            [
                'name' => "[Board S1] Q37. Case Study (Paper Folding — Halving a Square):\nA student cuts out a square piece of paper of side 8 cm and folds all four corners inward so that the crease lines pass through the midpoints of the sides, forming a tilted inner square PQRS.\n(a) What is the area of the original square and the area of the inner square PQRS?\n(b) What is the side length of the inner square PQRS?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Original area = 64 sq. cm, PQRS area = 32 sq. cm; Side of PQRS = √32 cm', true],
                    ['Original area = 64 sq. cm, PQRS area = 16 sq. cm; Side of PQRS = 4 cm', false],
                    ['Original area = 64 sq. cm, PQRS area = 32 sq. cm; Side of PQRS = 4 cm', false],
                    ['Original area = 32 sq. cm, PQRS area = 16 sq. cm; Side of PQRS = √16 cm', false],
                ],
                'solution' => "Step 1: Original square area = 8 × 8 = 64 sq. cm.\nStep 2: By symmetry (4 congruent triangles inside PQRS and 4 outside), PQRS has half the area of the original square = 64 / 2 = 32 sq. cm.\nStep 3: Each side of PQRS is the hypotenuse of a right triangle with legs 4 cm and 4 cm: c² = 4² + 4² = 32 ⇒ c = √32 cm.\nAnswer: Original area = 64 sq. cm, PQRS area = 32 sq. cm; Side of PQRS = √32 cm",
            ],
            [
                'name' => "[Board S1] Q38. Case Study (Designing Integer-Diagonal Rectangular Tiles):\nA tile manufacturer wants to design rectangular tiles whose side lengths a, b and diagonal c are all integers (in cm), using Baudhāyana triples.\n(a) If a tile has sides 9 cm and 12 cm, what is its diagonal?\n(b) Using the odd-square method with 2n − 1 = 81, which rectangular tile dimensions (a × b) and diagonal c are generated?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Diagonal = 15 cm; Tile 9 cm × 40 cm with diagonal 41 cm', true],
                    ['Diagonal = 15 cm; Tile 9 cm × 41 cm with diagonal 42 cm', false],
                    ['Diagonal = 21 cm; Tile 9 cm × 40 cm with diagonal 41 cm', false],
                    ['Diagonal = 15 cm; Tile 8 cm × 40 cm with diagonal 41 cm', false],
                ],
                'solution' => "Step 1: For sides 9 cm and 12 cm: c = √(9² + 12²) = √(81 + 144) = √225 = 15 cm.\nStep 2: For 2n − 1 = 81: 2n = 82 ⇒ n = 41.\nStep 3: Using (n − 1)² + (2n − 1) = n² gives 40² + 9² = 41², so the tile has sides 9 cm × 40 cm and diagonal 41 cm.\nAnswer: Diagonal = 15 cm; Tile 9 cm × 40 cm with diagonal 41 cm",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'The Baudhāyana-Pythagoras Theorem, Board Set-1',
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
