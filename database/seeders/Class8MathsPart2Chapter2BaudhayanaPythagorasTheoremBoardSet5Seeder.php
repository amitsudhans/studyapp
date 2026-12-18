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

class Class8MathsPart2Chapter2BaudhayanaPythagorasTheoremBoardSet5Seeder extends Seeder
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
                'name' => '[Board S5] Q1. Which verse of Baudhāyana’s Śulba-Sūtra states that the diagonal of a square produces a square of double the area?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Verse 1.9', true],
                    ['Verse 1.12', false],
                    ['Verse 1.13', false],
                    ['Verse 2.1', false],
                ],
                'solution' => "Step 1: Baudhāyana’s Śulba-Sūtra Verse 1.9 states: “The diagonal of a square produces a square of double the area of the original square.”\nAnswer: Verse 1.9",
            ],
            [
                'name' => '[Board S5] Q2. If a square has area 18 sq. units, what is the area of the square constructed on its diagonal?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['36 sq. units', true],
                    ['9 sq. units', false],
                    ['72 sq. units', false],
                    ['27 sq. units', false],
                ],
                'solution' => "Step 1: Double the area of 18 sq. units = 2 × 18 = 36 sq. units.\nAnswer: 36 sq. units",
            ],
            [
                'name' => '[Board S5] Q3. If a square of side 1 unit is folded inward through the midpoints of its sides to form square PQRS, what is the area of PQRS?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/2 sq. unit', true],
                    ['1/4 sq. unit', false],
                    ['2 sq. units', false],
                    ['√2 sq. units', false],
                ],
                'solution' => "Step 1: The folded inner square PQRS has half the area of the original unit square, which is 1/2 sq. unit.\nAnswer: 1/2 sq. unit",
            ],
            [
                'name' => '[Board S5] Q4. What is the square of 1.414?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1.999396', true],
                    ['2.002225', false],
                    ['1.9881', false],
                    ['1.96', false],
                ],
                'solution' => "Step 1: 1.414 × 1.414 = 1.999396 (< 2).\nAnswer: 1.999396",
            ],
            [
                'name' => '[Board S5] Q5. In the proof that √2 cannot be written as m/n, we obtain 2n² = m². Why is this impossible?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Prime 2 occurs an odd number of times on the left and an even number of times on the right', true],
                    ['m² is always odd while 2n² is even', false],
                    ['n² cannot divide m²', false],
                    ['2n² is always a prime number', false],
                ],
                'solution' => "Step 1: In the prime factorization of a square, every prime occurs an even number of times. Thus 2 occurs an odd number of times in 2n² and an even number of times in m², which is impossible.\nAnswer: Prime 2 occurs an odd number of times on the left and an even number of times on the right",
            ],
            [
                'name' => '[Board S5] Q6. What is the hypotenuse of an isosceles right triangle whose equal sides each measure 7 units?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['√98 units', true],
                    ['√49 units', false],
                    ['14 units', false],
                    ['√14 units', false],
                ],
                'solution' => "Step 1: c² = 2 × 7² = 2 × 49 = 98 ⇒ c = √98 units.\nAnswer: √98 units",
            ],
            [
                'name' => '[Board S5] Q7. If an isosceles right triangle has hypotenuse c = √50 units, what is the length of each equal side?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5 units', true],
                    ['10 units', false],
                    ['25 units', false],
                    ['√25 units', false],
                ],
                'solution' => "Step 1: 50 = 2a² ⇒ a² = 25 ⇒ a = 5 units.\nAnswer: 5 units",
            ],
            [
                'name' => '[Board S5] Q8. According to Baudhāyana’s Theorem, if a right triangle has legs a and b and hypotenuse c, then:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['a² + b² = c²', true],
                    ['a + b = c', false],
                    ['a² − b² = c²', false],
                    ['2ab = c²', false],
                ],
                'solution' => "Step 1: Baudhāyana’s Theorem states that a² + b² = c², where c is the hypotenuse.\nAnswer: a² + b² = c²",
            ],
            [
                'name' => '[Board S5] Q9. Which of the following is a primitive Baudhāyana triple?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['(8, 15, 17)', true],
                    ['(12, 16, 20)', false],
                    ['(10, 24, 26)', false],
                    ['(15, 36, 39)', false],
                ],
                'solution' => "Step 1: gcd(8, 15, 17) = 1, whereas the others have common factors 4, 2, and 3.\nAnswer: (8, 15, 17)",
            ],
            [
                'name' => '[Board S5] Q10. If (7, 24, 25) is scaled by k = 2, which Baudhāyana triple is obtained?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['(14, 48, 50)', true],
                    ['(9, 26, 27)', false],
                    ['(14, 24, 50)', false],
                    ['(21, 72, 75)', false],
                ],
                'solution' => "Step 1: Multiply each term by 2: (2×7, 2×24, 2×25) = (14, 48, 50).\nAnswer: (14, 48, 50)",
            ],
            [
                'name' => '[Board S5] Q11. What is the 15th odd number?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['29', true],
                    ['31', false],
                    ['27', false],
                    ['30', false],
                ],
                'solution' => "Step 1: The nth odd number is 2n − 1. For n = 15: 2(15) − 1 = 29.\nAnswer: 29",
            ],
            [
                'name' => '[Board S5] Q12. In the equation (n − 1)² + (2n − 1) = n², if n = 25, which Baudhāyana triple is obtained?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['(7, 24, 25)', true],
                    ['(5, 24, 25)', false],
                    ['(24, 25, 49)', false],
                    ['(9, 40, 41)', false],
                ],
                'solution' => "Step 1: (25 − 1)² + (2×25 − 1) = 25² ⇒ 24² + 49 = 25² ⇒ 24² + 7² = 25².\nAnswer: (7, 24, 25)",
            ],
            [
                'name' => '[Board S5] Q13. In a right-angled triangle, if the hypotenuse is 13 cm and one leg is 5 cm, the other leg is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12 cm', true],
                    ['8 cm', false],
                    ['10 cm', false],
                    ['18 cm', false],
                ],
                'solution' => "Step 1: b² = 13² − 5² = 169 − 25 = 144 ⇒ b = 12 cm.\nAnswer: 12 cm",
            ],
            [
                'name' => '[Board S5] Q14. A rectangle has sides 6 cm and 8 cm. What is the length of its diagonal?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10 cm', true],
                    ['14 cm', false],
                    ['7 cm', false],
                    ['48 cm', false],
                ],
                'solution' => "Step 1: Diagonal = √(6² + 8²) = √(36 + 64) = √100 = 10 cm.\nAnswer: 10 cm",
            ],
            [
                'name' => '[Board S5] Q15. Which of the following integer areas CANNOT be formed as a square on an infinite unit dot grid?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7 sq. units', true],
                    ['8 sq. units', false],
                    ['10 sq. units', false],
                    ['5 sq. units', false],
                ],
                'solution' => "Step 1: 8 = 2²+2², 10 = 1²+3², 5 = 1²+2², whereas 7 cannot be written as a² + b² for integers a, b.\nAnswer: 7 sq. units",
            ],
            [
                'name' => '[Board S5] Q16. What is the side length of a square whose area equals the sum of the areas of squares of sides 1 unit and 2 units?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['√5 units', true],
                    ['3 units', false],
                    ['√3 units', false],
                    ['5 units', false],
                ],
                'solution' => "Step 1: Area = 1² + 2² = 5 sq. units ⇒ Side = √5 units.\nAnswer: √5 units",
            ],
            [
                'name' => '[Board S5] Q17. In which year did Andrew Wiles finally prove Fermat’s Last Theorem?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1994', true],
                    ['1963', false],
                    ['1665', false],
                    ['1894', false],
                ],
                'solution' => "Step 1: Andrew Wiles proved Fermat’s Last Theorem in 1994.\nAnswer: 1994",
            ],
            [
                'name' => '[Board S5] Q18. What is the area of an equilateral triangle of side length 2 units?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['√3 sq. units', true],
                    ['2√3 sq. units', false],
                    ['4√3 sq. units', false],
                    ['2 sq. units', false],
                ],
                'solution' => "Step 1: Half-base = 1, height = √(2² − 1²) = √3.\nStep 2: Area = (1/2) × 2 × √3 = √3 sq. units.\nAnswer: √3 sq. units",
            ],
            [
                'name' => "[Board S5] Q19. Assertion (A): The triple (30, 40, 50) is a Baudhāyana triple.\nReason (R): If (a, b, c) is a Baudhāyana triple and k is any positive integer, then (ka, kb, kc) is also a Baudhāyana triple.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', false],
                ],
                'solution' => "Step 1: (30, 40, 50) = 10 × (3, 4, 5), and since (3, 4, 5) is a Baudhāyana triple, scaling by k = 10 gives a Baudhāyana triple.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S5] Q20. Assertion (A): A square of area 3 sq. units can be formed using the dots of a unit square grid as its vertices.\nReason (R): Every square formed on a unit dot grid has area a² + b² for some integers a and b.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', true],
                ],
                'solution' => "Step 1: A is false because 3 cannot be written as a² + b² for integers a and b.\nStep 2: R is true because the side of any grid square connects points with integer offsets a and b, so its area is a² + b².\nAnswer: A is false but R is true",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S5] Q21. Find the length of the diagonal of a square whose side length is 9 cm.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['√162 cm (or 9√2 cm)', true],
                    ['18 cm', false],
                    ['81 cm', false],
                    ['√18 cm', false],
                ],
                'solution' => "Step 1: Diagonal² = 9² + 9² = 81 + 81 = 162 ⇒ Diagonal = √162 cm (9√2 cm).\nAnswer: √162 cm (or 9√2 cm)",
            ],
            [
                'name' => '[Board S5] Q22. A right-angled triangle has legs 12 cm and 35 cm. Find its hypotenuse.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['37 cm', true],
                    ['39 cm', false],
                    ['47 cm', false],
                    ['33 cm', false],
                ],
                'solution' => "Step 1: c² = 12² + 35² = 144 + 1225 = 1369 ⇒ c = √1369 = 37 cm.\nAnswer: 37 cm",
            ],
            [
                'name' => '[Board S5] Q23. Find the missing shorter side of a right triangle whose hypotenuse is 25 cm and one shorter side is 24 cm.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['7 cm', true],
                    ['1 cm', false],
                    ['12 cm', false],
                    ['5 cm', false],
                ],
                'solution' => "Step 1: a² = 25² − 24² = 625 − 576 = 49 ⇒ a = 7 cm.\nAnswer: 7 cm",
            ],
            [
                'name' => '[Board S5] Q24. Write the Baudhāyana triple generated by the odd square 9, and write 2 scaled versions of it.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(3, 4, 5); scaled versions: (6, 8, 10) and (9, 12, 15)', true],
                    ['(3, 4, 5); scaled versions: (4, 5, 6) and (5, 6, 7)', false],
                    ['(5, 12, 13); scaled versions: (10, 24, 26) and (15, 36, 39)', false],
                    ['(3, 4, 5); scaled versions: (9, 16, 25) and (27, 64, 125)', false],
                ],
                'solution' => "Step 1: Odd square 9 gives n = 5, triple (3, 4, 5).\nStep 2: Scaling by k = 2 and k = 3 gives (6, 8, 10) and (9, 12, 15).\nAnswer: (3, 4, 5); scaled versions: (6, 8, 10) and (9, 12, 15)",
            ],
            [
                'name' => '[Board S5] Q25. Find the side length of a square whose area equals the difference of the areas of squares of side lengths 6 units and 10 units.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['8 units', true],
                    ['4 units', false],
                    ['√136 units', false],
                    ['16 units', false],
                ],
                'solution' => "Step 1: Difference of areas = 10² − 6² = 100 − 36 = 64 sq. units.\nStep 2: Side length = √64 = 8 units.\nAnswer: 8 units",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S5] Q26. Find the length of the hypotenuse of an isosceles right triangle with equal sides 5 units, and find one-decimal-place bounds for its length.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['√50 units; 7.0 < √50 < 7.1', true],
                    ['√50 units; 7.1 < √50 < 7.2', false],
                    ['√25 units; equals 5', false],
                    ['√50 units; 6.9 < √50 < 7.0', false],
                ],
                'solution' => "Step 1: c² = 2 × 5² = 50 ⇒ c = √50 units.\nStep 2: 7.0² = 49 < 50 and 7.1² = 50.41 > 50, so 7.0 < √50 < 7.1.\nAnswer: √50 units; 7.0 < √50 < 7.1",
            ],
            [
                'name' => '[Board S5] Q27. In a lake, a lotus stem sticks 1.5 units above the water surface. When swayed by a breeze, its tip touches the water 4.5 units away from its original position. Find the depth of the lake.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['6 units', true],
                    ['4.5 units', false],
                    ['7.5 units', false],
                    ['5 units', false],
                ],
                'solution' => "Step 1: Let depth = x, total stem = x + 1.5.\nStep 2: 4.5² + x² = (x + 1.5)² ⇒ 20.25 + x² = x² + 3x + 2.25.\nStep 3: 18 = 3x ⇒ x = 6 units.\nAnswer: 6 units",
            ],
            [
                'name' => '[Board S5] Q28. Using the odd-square identity (n − 1)² + (2n − 1) = n², find the Baudhāyana triple corresponding to the odd square 289.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(17, 144, 145)', true],
                    ['(17, 145, 146)', false],
                    ['(17, 288, 289)', false],
                    ['(15, 144, 145)', false],
                ],
                'solution' => "Step 1: 2n − 1 = 289 ⇒ 2n = 290 ⇒ n = 145.\nStep 2: Substitute n = 145: 144² + 289 = 145² ⇒ 144² + 17² = 145².\nAnswer: (17, 144, 145)",
            ],
            [
                'name' => '[Board S5] Q29. A rhombus has diagonals of length 10 cm and 24 cm. Find its side length and perimeter.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Side = 13 cm, Perimeter = 52 cm', true],
                    ['Side = 17 cm, Perimeter = 68 cm', false],
                    ['Side = 26 cm, Perimeter = 104 cm', false],
                    ['Side = 13 cm, Perimeter = 26 cm', false],
                ],
                'solution' => "Step 1: Half-diagonals = 5 cm and 12 cm.\nStep 2: Side = √(5² + 12²) = √169 = 13 cm.\nStep 3: Perimeter = 4 × 13 = 52 cm.\nAnswer: Side = 13 cm, Perimeter = 52 cm",
            ],
            [
                'name' => '[Board S5] Q30. Verify that (20, 21, 29) is a primitive Baudhāyana triple, and check if it can be obtained by the odd-square method (n − 1)² + (2n − 1) = n².',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Yes, 20² + 21² = 29² and gcd = 1; No, because neither 20 nor 21 is 29 − 1', true],
                    ['Yes, 20² + 21² = 29²; Yes, using n = 29', false],
                    ['No, 20² + 21² ≠ 29²', false],
                    ['Yes, it is non-primitive with common factor 3', false],
                ],
                'solution' => "Step 1: 20² + 21² = 400 + 441 = 841 = 29², and gcd(20, 21, 29) = 1, so it is a primitive Baudhāyana triple.\nStep 2: In the odd-square method, one leg equals n − 1 (1 less than the hypotenuse n). Here 29 − 21 = 8 ≠ 1, so it cannot be obtained by the odd-square method.\nAnswer: Yes, 20² + 21² = 29² and gcd = 1; No, because neither 20 nor 21 is 29 − 1",
            ],
            [
                'name' => '[Board S5] Q31. Find the area of an equilateral triangle with side length 14 cm.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['49√3 sq. cm', true],
                    ['98√3 sq. cm', false],
                    ['21√3 sq. cm', false],
                    ['49 sq. cm', false],
                ],
                'solution' => "Step 1: Half-base = 7 cm. Height h = √(14² − 7²) = √(196 − 49) = √147 = 7√3 cm.\nStep 2: Area = (1/2) × 14 × 7√3 = 49√3 sq. cm.\nAnswer: 49√3 sq. cm",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S5] Q32. State Baudhāyana’s Theorem on right-angled triangles (Śulba-Sūtra Verse 1.12) and demonstrate how it is used to combine two squares of sides 8 cm and 15 cm into a single square. What is the side length and area of the combined square?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['a² + b² = c²; construct right triangle with legs 8 cm and 15 cm; hypotenuse = 17 cm, area = 289 sq. cm', true],
                    ['a + b = c; construct right triangle with legs 8 cm and 15 cm; hypotenuse = 23 cm, area = 529 sq. cm', false],
                    ['a² + b² = c²; hypotenuse = 16 cm, area = 256 sq. cm', false],
                    ['a² + b² = c²; hypotenuse = 17 cm, area = 225 sq. cm', false],
                ],
                'solution' => "Step 1: Baudhāyana’s Theorem states that in a right-angled triangle with shorter sides a, b and hypotenuse c, the area of the square on the hypotenuse equals the sum of the areas of the squares on the two sides: a² + b² = c².\nStep 2: Form a right triangle with perpendicular sides 8 cm and 15 cm.\nStep 3: c² = 8² + 15² = 64 + 225 = 289 sq. cm ⇒ c = √289 = 17 cm.\nAnswer: a² + b² = c²; construct right triangle with legs 8 cm and 15 cm; hypotenuse = 17 cm, area = 289 sq. cm",
            ],
            [
                'name' => '[Board S5] Q33. Prove Euclid’s result that √2 cannot be expressed as a fraction m/n of counting numbers, and find the bounds of √2 up to three decimal places.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['2n² = m² makes prime 2 occur odd times on LHS and even times on RHS (impossible); 1.414 < √2 < 1.415', true],
                    ['2n² = m² makes prime 2 occur even times on both sides; 1.41 < √2 < 1.42', false],
                    ['m/n = 1.414 exactly; 1.413 < √2 < 1.414', false],
                    ['2n² = m² is possible when m is even and n is odd; 1.414 < √2 < 1.415', false],
                ],
                'solution' => "Step 1: Assume √2 = m/n for counting numbers m, n. Squaring gives 2 = m²/n², so 2n² = m².\nStep 2: In the prime factorization of any square number, each prime occurs an even number of times. Thus 2 occurs an odd number of times in 2n² (LHS) and an even number of times in m² (RHS), a contradiction.\nStep 3: Since 1.414² = 1.999396 < 2 and 1.415² = 2.002225 > 2, we have 1.414 < √2 < 1.415.\nAnswer: 2n² = m² makes prime 2 occur odd times on LHS and even times on RHS (impossible); 1.414 < √2 < 1.415",
            ],
            [
                'name' => '[Board S5] Q34. Explain why the odd-square identity (n − 1)² + (2n − 1) = n² is true algebraically, and use it to generate 3 Baudhāyana triples from the odd squares 25, 49, and 81.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(n − 1)² + (2n − 1) = n² − 2n + 1 + 2n − 1 = n²; triples are (5,12,13), (7,24,25), (9,40,41)', true],
                    ['(n − 1)² + (2n − 1) = n² − 1 + 2n = n²; triples are (3,4,5), (5,12,13), (7,24,25)', false],
                    ['(n − 1)² + (2n − 1) = n² − 2n + 1 + 2n − 1 = n²; triples are (5,24,25), (7,48,49), (9,80,81)', false],
                    ['(n − 1)² + (2n − 1) = n² + 2n; triples are (5,12,13), (7,24,25), (9,40,41)', false],
                ],
                'solution' => "Step 1: Expanding (n − 1)² + (2n − 1) = (n² − 2n + 1) + (2n − 1) = n².\nStep 2: For 2n − 1 = 25 (n = 13): 12² + 5² = 13² ⇒ (5, 12, 13).\nStep 3: For 2n − 1 = 49 (n = 25): 24² + 7² = 25² ⇒ (7, 24, 25).\nStep 4: For 2n − 1 = 81 (n = 41): 40² + 9² = 41² ⇒ (9, 40, 41).\nAnswer: (n − 1)² + (2n − 1) = n² − 2n + 1 + 2n − 1 = n²; triples are (5,12,13), (7,24,25), (9,40,41)",
            ],
            [
                'name' => '[Board S5] Q35. A rectangular field is 40 m long and 9 m wide. Find the length of its diagonal, the area of the square constructed on its diagonal, and verify that this area equals the sum of the areas of squares on its length and width.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Diagonal = 41 m; Area on diagonal = 1681 sq. m; 40² + 9² = 1600 + 81 = 1681 sq. m', true],
                    ['Diagonal = 49 m; Area on diagonal = 2401 sq. m; 40² + 9² = 1681 sq. m', false],
                    ['Diagonal = 41 m; Area on diagonal = 1600 sq. m; 40² − 9² = 1519 sq. m', false],
                    ['Diagonal = 39 m; Area on diagonal = 1521 sq. m; 40² + 9² = 1681 sq. m', false],
                ],
                'solution' => "Step 1: Diagonal c = √(40² + 9²) = √(1600 + 81) = √1681 = 41 m.\nStep 2: Area of square on diagonal = 41² = 1681 sq. m.\nStep 3: Sum of areas of squares on length and width = 40² + 9² = 1600 + 81 = 1681 sq. m, which matches.\nAnswer: Diagonal = 41 m; Area on diagonal = 1681 sq. m; 40² + 9² = 1600 + 81 = 1681 sq. m",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => "[Board S5] Q36. Case Study (Sequence of Doubled Squares):\nStarting with Square A of side 4 cm, a student constructs Square B on the diagonal of Square A, and Square C on the diagonal of Square B.\n(a) What are the areas of Square A, Square B, and Square C?\n(b) What are the side lengths of Square B and Square C?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Areas: A = 16, B = 32, C = 64 sq. cm; Sides: B = √32 cm, C = 8 cm', true],
                    ['Areas: A = 16, B = 64, C = 256 sq. cm; Sides: B = 8 cm, C = 16 cm', false],
                    ['Areas: A = 16, B = 32, C = 48 sq. cm; Sides: B = √32 cm, C = √48 cm', false],
                    ['Areas: A = 16, B = 32, C = 64 sq. cm; Sides: B = 8 cm, C = 16 cm', false],
                ],
                'solution' => "Step 1: Area of A = 4² = 16 sq. cm.\nStep 2: Area of B = 2 × 16 = 32 sq. cm ⇒ side of B = √32 cm.\nStep 3: Area of C = 2 × 32 = 64 sq. cm ⇒ side of C = √64 = 8 cm.\nAnswer: Areas: A = 16, B = 32, C = 64 sq. cm; Sides: B = √32 cm, C = 8 cm",
            ],
            [
                'name' => "[Board S5] Q37. Case Study (Equilateral Triangle Craft):\nAn art student cuts out an equilateral triangle of side 10 cm and draws its altitude to the base.\n(a) Into what lengths does the altitude divide the base, and what is the height of the triangle?\n(b) What is the area of the equilateral triangle?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Base divided into 5 cm and 5 cm, Height = 5√3 cm; Area = 25√3 sq. cm', true],
                    ['Base divided into 5 cm and 5 cm, Height = 5√2 cm; Area = 25√2 sq. cm', false],
                    ['Base divided into 4 cm and 6 cm, Height = 8 cm; Area = 40 sq. cm', false],
                    ['Base divided into 5 cm and 5 cm, Height = 10√3 cm; Area = 50√3 sq. cm', false],
                ],
                'solution' => "Step 1: The altitude bisects the 10 cm base into 5 cm and 5 cm.\nStep 2: Height h = √(10² − 5²) = √75 = 5√3 cm.\nStep 3: Area = (1/2) × 10 × 5√3 = 25√3 sq. cm.\nAnswer: Base divided into 5 cm and 5 cm, Height = 5√3 cm; Area = 25√3 sq. cm",
            ],
            [
                'name' => "[Board S5] Q38. Case Study (Baudhāyana Triples in Carpentry):\nA carpenter checks if corners of wooden frames are right-angled (90°) by measuring triangle sides in cm.\n(a) A frame corner has sides 15 cm and 36 cm, and diagonal 39 cm. Is the corner a right angle?\n(b) Another frame has sides 10 cm and 24 cm. What should its diagonal measure for the corner to be 90°?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Yes, 15² + 36² = 1521 = 39²; Second frame diagonal = 26 cm', true],
                    ['No, 15² + 36² ≠ 39²; Second frame diagonal = 25 cm', false],
                    ['Yes, 15² + 36² = 39²; Second frame diagonal = 34 cm', false],
                    ['Yes, 15² + 36² = 39²; Second frame diagonal = 28 cm', false],
                ],
                'solution' => "Step 1: 15² + 36² = 225 + 1296 = 1521 = 39², so the first corner is a right angle.\nStep 2: For sides 10 cm and 24 cm: c = √(10² + 24²) = √(100 + 576) = √676 = 26 cm.\nAnswer: Yes, 15² + 36² = 1521 = 39²; Second frame diagonal = 26 cm",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'The Baudhāyana-Pythagoras Theorem, Board Set-5',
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
