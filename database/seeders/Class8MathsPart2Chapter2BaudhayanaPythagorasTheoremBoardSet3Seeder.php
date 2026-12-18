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

class Class8MathsPart2Chapter2BaudhayanaPythagorasTheoremBoardSet3Seeder extends Seeder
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
                'name' => '[Board S3] Q1. Approximately when did Baudhāyana compose his Śulba-Sūtra?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['c. 800 BCE', true],
                    ['c. 300 BCE', false],
                    ['c. 500 BCE', false],
                    ['17th century CE', false],
                ],
                'solution' => "Step 1: Baudhāyana’s Śulba-Sūtra dates to c. 800 BCE, about a couple hundred years before Pythagoras.\nAnswer: c. 800 BCE",
            ],
            [
                'name' => '[Board S3] Q2. A square has area 36 sq. units. What is the area of the square constructed on its diagonal?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['72 sq. units', true],
                    ['144 sq. units', false],
                    ['18 sq. units', false],
                    ['54 sq. units', false],
                ],
                'solution' => "Step 1: The square on the diagonal has double the area of the original square: 2 × 36 = 72 sq. units.\nAnswer: 72 sq. units",
            ],
            [
                'name' => '[Board S3] Q3. If a square has area 50 sq. units, what is the area of a square whose area is half of it?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['25 sq. units', true],
                    ['12.5 sq. units', false],
                    ['100 sq. units', false],
                    ['10 sq. units', false],
                ],
                'solution' => "Step 1: Half of 50 sq. units = 25 sq. units.\nAnswer: 25 sq. units",
            ],
            [
                'name' => '[Board S3] Q4. What is the value of √2 correct to 3 decimal places (lower bound)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1.414', true],
                    ['1.415', false],
                    ['1.412', false],
                    ['1.420', false],
                ],
                'solution' => "Step 1: 1.414 < √2 < 1.415, since √2 = 1.41421356...\nAnswer: 1.414",
            ],
            [
                'name' => '[Board S3] Q5. In an isosceles right triangle, if the equal sides have length a and the hypotenuse has length c, which relation holds?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['c² = 2a²', true],
                    ['c² = a²', false],
                    ['c = 2a', false],
                    ['a² = 2c²', false],
                ],
                'solution' => "Step 1: By Baudhāyana’s Theorem, c² = a² + a² = 2a².\nAnswer: c² = 2a²",
            ],
            [
                'name' => '[Board S3] Q6. If an isosceles right triangle has hypotenuse c = √200 units, what is the length of each equal side?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10 units', true],
                    ['20 units', false],
                    ['100 units', false],
                    ['√1000 units', false],
                ],
                'solution' => "Step 1: c² = 2a² ⇒ 200 = 2a² ⇒ a² = 100 ⇒ a = 10 units.\nAnswer: 10 units",
            ],
            [
                'name' => '[Board S3] Q7. Which of the following is a Baudhāyana triple listed in Śulba-Sūtra Verse 1.13?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['(15, 36, 39)', true],
                    ['(14, 36, 39)', false],
                    ['(15, 35, 39)', false],
                    ['(12, 35, 39)', false],
                ],
                'solution' => "Step 1: 15² + 36² = 225 + 1296 = 1521 = 39².\nAnswer: (15, 36, 39)",
            ],
            [
                'name' => '[Board S3] Q8. What is the hypotenuse of a right-angled triangle with shorter sides 6 cm and 8 cm?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10 cm', true],
                    ['14 cm', false],
                    ['12 cm', false],
                    ['√28 cm', false],
                ],
                'solution' => "Step 1: c² = 6² + 8² = 36 + 64 = 100 ⇒ c = 10 cm.\nAnswer: 10 cm",
            ],
            [
                'name' => '[Board S3] Q9. If (a, b, c) is a Baudhāyana triple and k = 10, which of the following is also a Baudhāyana triple?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['(10a, 10b, 10c)', true],
                    ['(a + 10, b + 10, c + 10)', false],
                    ['(10a, 10b, c)', false],
                    ['(a², b², c²)', false],
                ],
                'solution' => "Step 1: Multiplying all three terms of a Baudhāyana triple by a positive integer k gives (ka, kb, kc), which is also a Baudhāyana triple.\nAnswer: (10a, 10b, 10c)",
            ],
            [
                'name' => '[Board S3] Q10. How many primitive Baudhāyana triples have all numbers less than or equal to 20?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3', true],
                    ['6', false],
                    ['4', false],
                    ['2', false],
                ],
                'solution' => "Step 1: All Baudhāyana triples ≤ 20 are (3,4,5), (6,8,10), (9,12,15), (12,16,20), (5,12,13), and (8,15,17).\nStep 2: Of these, the primitive ones are (3,4,5), (5,12,13), and (8,15,17) — 3 in total.\nAnswer: 3",
            ],
            [
                'name' => '[Board S3] Q11. In the equation 1 + 3 + 5 + ... + (2n − 3) + (2n − 1) = n², what is the sum of the first (n − 1) odd numbers?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['(n − 1)²', true],
                    ['(n + 1)²', false],
                    ['n² − 1', false],
                    ['2n − 3', false],
                ],
                'solution' => "Step 1: The sum of the first k odd numbers is k², so for k = n − 1, the sum is (n − 1)².\nAnswer: (n − 1)²",
            ],
            [
                'name' => '[Board S3] Q12. Which odd square gives the Baudhāyana triple (3, 4, 5) via the identity (n − 1)² + (2n − 1) = n²?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9 (with n = 5)', true],
                    ['25 (with n = 13)', false],
                    ['1 (with n = 1)', false],
                    ['49 (with n = 25)', false],
                ],
                'solution' => "Step 1: 2n − 1 = 9 ⇒ n = 5, giving (5 − 1)² + 9 = 5², i.e., 4² + 3² = 5².\nAnswer: 9 (with n = 5)",
            ],
            [
                'name' => '[Board S3] Q13. Which of the following primitive triples CANNOT be generated by the odd-square method (n − 1)² + (2n − 1) = n²?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['(8, 15, 17)', true],
                    ['(3, 4, 5)', false],
                    ['(5, 12, 13)', false],
                    ['(7, 24, 25)', false],
                ],
                'solution' => "Step 1: The odd-square method always produces a leg equal to n − 1, which is 1 less than the hypotenuse n.\nStep 2: In (8, 15, 17), neither 8 nor 15 is 1 less than 17.\nAnswer: (8, 15, 17)",
            ],
            [
                'name' => '[Board S3] Q14. In which classical Indian mathematical text does the ‘lotus in a lake’ problem appear?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Bhāskarāchārya’s Līlāvatī', true],
                    ['Euclid’s Elements', false],
                    ['Baudhāyana’s Śulba-Sūtra', false],
                    ['Fermat’s Margin Notes', false],
                ],
                'solution' => "Step 1: The lotus problem is translated from Bhāskarāchārya’s (Bhāskara II) Līlāvatī.\nAnswer: Bhāskarāchārya’s Līlāvatī",
            ],
            [
                'name' => '[Board S3] Q15. If a square has side length 1 unit, its diagonal is √2 units. What is the diagonal of a square of side length 7 units?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7√2 units', true],
                    ['14 units', false],
                    ['√14 units', false],
                    ['49 units', false],
                ],
                'solution' => "Step 1: Diagonal² = 7² + 7² = 2 × 49 = 98 ⇒ Diagonal = √98 = 7√2 units.\nAnswer: 7√2 units",
            ],
            [
                'name' => '[Board S3] Q16. Can a square of area 2 sq. units be constructed using the dots of a unit square grid as vertices?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Yes, using diagonal steps of 1 unit horizontally and 1 unit vertically', true],
                    ['No, only perfect square areas can be formed', false],
                    ['Yes, using sides of length 2 units', false],
                    ['No, √2 cannot be drawn on a dot grid', false],
                ],
                'solution' => "Step 1: Connecting dots 1 unit apart horizontally and 1 unit apart vertically gives side length √(1² + 1²) = √2 units and area 2 sq. units.\nAnswer: Yes, using diagonal steps of 1 unit horizontally and 1 unit vertically",
            ],
            [
                'name' => '[Board S3] Q17. In a right-angled triangle, if a = 12 and b = 12, then c = √288 lies between which two consecutive integers?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['16 and 17', true],
                    ['15 and 16', false],
                    ['17 and 18', false],
                    ['14 and 15', false],
                ],
                'solution' => "Step 1: 16² = 256 < 288 and 17² = 289 > 288.\nStep 2: Thus 16 < √288 < 17.\nAnswer: 16 and 17",
            ],
            [
                'name' => '[Board S3] Q18. Every Baudhāyana triple is either a primitive triple or:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A scaled version of a primitive triple', true],
                    ['Generated by the odd-square method', false],
                    ['Made of three prime numbers', false],
                    ['Made of three even numbers', false],
                ],
                'solution' => "Step 1: If a triple is not primitive, its terms have a greatest common factor f > 1; dividing by f gives a primitive triple, so the original is a scaled version of it.\nAnswer: A scaled version of a primitive triple",
            ],
            [
                'name' => "[Board S3] Q19. Assertion (A): The hypotenuse is always the longest side of a right-angled triangle.\nReason (R): In a right-angled triangle with legs a, b and hypotenuse c, we have c² = a² + b², and since a² > 0 and b² > 0, c² is greater than both a² and b².",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', false],
                ],
                'solution' => "Step 1: Both A and R are true, and c² > a², c² > b² directly implies c > a and c > b since side lengths are positive.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S3] Q20. Assertion (A): If a square has side length 10 cm, then a square with side length 5 cm has half its area.\nReason (R): Halving the side length of a square divides its area by 4.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', true],
                ],
                'solution' => "Step 1: A is false because a 5 cm square has area 25 sq. cm, which is one-fourth (not half) of 100 sq. cm.\nStep 2: R is true: (s/2)² = s²/4.\nAnswer: A is false but R is true",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S3] Q21. Find the length of the hypotenuse of an isosceles right triangle whose equal sides have length 12 units.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['√288 units (approx. 16.97 units)', true],
                    ['√144 units (12 units)', false],
                    ['24 units', false],
                    ['√72 units (approx. 8.49 units)', false],
                ],
                'solution' => "Step 1: c² = 2a² = 2 × 12² = 2 × 144 = 288.\nStep 2: c = √288 units.\nAnswer: √288 units (approx. 16.97 units)",
            ],
            [
                'name' => '[Board S3] Q22. A right-angled triangle has legs 10 units and 24 units. Find the length of its hypotenuse.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['26 units', true],
                    ['25 units', false],
                    ['34 units', false],
                    ['28 units', false],
                ],
                'solution' => "Step 1: c² = 10² + 24² = 100 + 576 = 676.\nStep 2: c = √676 = 26 units (which is 2 × (5, 12, 13)).\nAnswer: 26 units",
            ],
            [
                'name' => '[Board S3] Q23. Show that (30, 40, 50) is a Baudhāyana triple.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['30² + 40² = 900 + 1600 = 2500 = 50²', true],
                    ['30 + 40 = 70 > 50', false],
                    ['30² + 40² = 1200 + 1600 = 2800 ≠ 50²', false],
                    ['30 × 40 = 1200 = 24 × 50', false],
                ],
                'solution' => "Step 1: LHS = 30² + 40² = 900 + 1600 = 2500.\nStep 2: RHS = 50² = 2500. Since LHS = RHS, (30, 40, 50) is a Baudhāyana triple.\nAnswer: 30² + 40² = 900 + 1600 = 2500 = 50²",
            ],
            [
                'name' => '[Board S3] Q24. Find the diagonal of a rectangle whose sides are 15 cm and 20 cm.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['25 cm', true],
                    ['35 cm', false],
                    ['30 cm', false],
                    ['√175 cm', false],
                ],
                'solution' => "Step 1: Diagonal² = 15² + 20² = 225 + 400 = 625.\nStep 2: Diagonal = √625 = 25 cm.\nAnswer: 25 cm",
            ],
            [
                'name' => '[Board S3] Q25. Using the identity (n − 1)² + (2n − 1) = n², find the Baudhāyana triple when n = 41 (corresponding to odd square 81).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(9, 40, 41)', true],
                    ['(9, 41, 42)', false],
                    ['(40, 81, 41)', false],
                    ['(8, 40, 41)', false],
                ],
                'solution' => "Step 1: Substitute n = 41: (41 − 1)² + (2×41 − 1) = 41² ⇒ 40² + 81 = 41² ⇒ 40² + 9² = 41².\nAnswer: (9, 40, 41)",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S3] Q26. Find the length of the hypotenuse of an isosceles right triangle with equal sides 4 units, and find bounds with one digit after the decimal point.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['√32 units; 5.6 < √32 < 5.7', true],
                    ['√32 units; 5.5 < √32 < 5.6', false],
                    ['√16 units; equals 4', false],
                    ['√32 units; 5.7 < √32 < 5.8', false],
                ],
                'solution' => "Step 1: c² = 2 × 4² = 32 ⇒ c = √32 units.\nStep 2: 5.6² = 31.36 < 32 and 5.7² = 32.49 > 32.\nStep 3: Thus 5.6 < √32 < 5.7.\nAnswer: √32 units; 5.6 < √32 < 5.7",
            ],
            [
                'name' => '[Board S3] Q27. In a lake, a lotus stem sticks 2 units above the water surface. When swayed by a breeze, its tip touches the water 6 units away from its original upright position. Find the depth of the lake.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['8 units', true],
                    ['6 units', false],
                    ['10 units', false],
                    ['4 units', false],
                ],
                'solution' => "Step 1: Let depth be x, so total stem length = x + 2.\nStep 2: 6² + x² = (x + 2)² ⇒ 36 + x² = x² + 4x + 4.\nStep 3: 32 = 4x ⇒ x = 8 units.\nAnswer: 8 units",
            ],
            [
                'name' => '[Board S3] Q28. Check whether (15, 36, 39) is a primitive triple. If not, find its primitive triple and verify it.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Not primitive; dividing by 3 gives primitive triple (5, 12, 13)', true],
                    ['It is primitive; no common factor greater than 1', false],
                    ['Not primitive; dividing by 5 gives primitive triple (3, 7, 8)', false],
                    ['Not a Baudhāyana triple', false],
                ],
                'solution' => "Step 1: gcd(15, 36, 39) = 3 > 1, so it is not primitive.\nStep 2: Dividing by 3 gives (5, 12, 13), where 5² + 12² = 25 + 144 = 169 = 13².\nAnswer: Not primitive; dividing by 3 gives primitive triple (5, 12, 13)",
            ],
            [
                'name' => '[Board S3] Q29. A 17 m ladder is placed against a vertical wall such that its foot is 8 m away from the wall. How high up the wall does the ladder reach?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['15 m', true],
                    ['9 m', false],
                    ['12 m', false],
                    ['16 m', false],
                ],
                'solution' => "Step 1: Wall height h satisfies h² + 8² = 17² ⇒ h² + 64 = 289.\nStep 2: h² = 225 ⇒ h = 15 m.\nAnswer: 15 m",
            ],
            [
                'name' => '[Board S3] Q30. On an infinite unit dot grid, find the side length and area of a square whose vertices are separated by 2 units horizontally and 3 units vertically. Can a square of area 6 sq. units be formed on this grid?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Side = √13 units, Area = 13 sq. units; Area 6 sq. units cannot be formed', true],
                    ['Side = 5 units, Area = 25 sq. units; Area 6 sq. units can be formed', false],
                    ['Side = √13 units, Area = 13 sq. units; Area 6 = 1² + 5 is possible', false],
                    ['Side = √5 units, Area = 5 sq. units; Area 6 cannot be formed', false],
                ],
                'solution' => "Step 1: Area = 2² + 3² = 4 + 9 = 13 sq. units, so side = √13 units.\nStep 2: No integers a, b satisfy a² + b² = 6 (since squares ≤ 6 are 0, 1, 4, and no two sum to 6), so area 6 sq. units cannot be formed.\nAnswer: Side = √13 units, Area = 13 sq. units; Area 6 sq. units cannot be formed",
            ],
            [
                'name' => '[Board S3] Q31. Find the area of an equilateral triangle of side length 8 cm.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['16√3 sq. cm', true],
                    ['32√3 sq. cm', false],
                    ['8√3 sq. cm', false],
                    ['16 sq. cm', false],
                ],
                'solution' => "Step 1: Altitude bisects the base of 8 cm into 4 cm and 4 cm.\nStep 2: Height h = √(8² − 4²) = √(64 − 16) = √48 = 4√3 cm.\nStep 3: Area = (1/2) × 8 × 4√3 = 16√3 sq. cm.\nAnswer: 16√3 sq. cm",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S3] Q32. Using Baudhāyana’s method of combining two squares (sides a and b), prove that the 4-sided figure formed over the hypotenuse has equal sides and right angles, and apply it to combine squares of sides 9 cm and 12 cm.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['All 4 sides equal hypotenuse c; each angle is x + (90 − x) = 90°; combined square has side 15 cm and area 225 sq. cm', true],
                    ['All 4 sides equal a + b; each angle is 90°; combined square has side 21 cm and area 441 sq. cm', false],
                    ['All 4 sides equal c; each angle is 2x = 90°; combined square has side 15 cm and area 144 sq. cm', false],
                    ['Combined square has side √63 cm and area 63 sq. cm', false],
                ],
                'solution' => "Step 1: The four right triangles T, U, W, X are congruent (legs a and b), so all 4 sides of the new figure equal their hypotenuse c.\nStep 2: At each vertex, the two acute angles x° and (90 − x)° sum to 90°, so all four interior angles are 90°, proving it is a square of area c² = a² + b².\nStep 3: For a = 9 cm, b = 12 cm: c² = 9² + 12² = 81 + 144 = 225 sq. cm, so side c = 15 cm.\nAnswer: All 4 sides equal hypotenuse c; each angle is x + (90 − x) = 90°; combined square has side 15 cm and area 225 sq. cm",
            ],
            [
                'name' => '[Board S3] Q33. Using the identity (n − 1)² + (2n − 1) = n², generate 4 Baudhāyana triples starting from the odd squares 9, 25, 49, and 81, and state why every triple produced by this method is primitive.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(3,4,5), (5,12,13), (7,24,25), (9,40,41); primitive because two terms (n − 1 and n) are consecutive integers with gcd = 1', true],
                    ['(3,4,5), (5,12,13), (7,24,25), (9,40,41); non-primitive because all terms are odd', false],
                    ['(4,5,6), (12,13,14), (24,25,26), (40,41,42); primitive because n is prime', false],
                    ['(3,4,5), (6,8,10), (9,12,15), (12,16,20); primitive because gcd = 1', false],
                ],
                'solution' => "Step 1: 9 (n=5) → (3, 4, 5); 25 (n=13) → (5, 12, 13); 49 (n=25) → (7, 24, 25); 81 (n=41) → (9, 40, 41).\nStep 2: In each triple, the leg (n − 1) and hypotenuse n are consecutive integers, so their greatest common factor is 1; hence the triple has no common factor > 1 and is always primitive.\nAnswer: (3,4,5), (5,12,13), (7,24,25), (9,40,41); primitive because two terms (n − 1 and n) are consecutive integers with gcd = 1",
            ],
            [
                'name' => '[Board S3] Q34. Two identical square sheets of paper are each cut along one diagonal into 2 right triangles (pieces 1, 2 and 3, 4). Explain how to arrange these 4 pieces to form a single square of double area, and find the side and area if each original square had side 10 cm.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Place the 4 right-angled corners at the centre with legs touching; new square has area 200 sq. cm and side √200 cm', true],
                    ['Place the 4 hypotenuses at the centre; new square has area 400 sq. cm and side 20 cm', false],
                    ['Place the 4 triangles in a line; new square has area 200 sq. cm and side 20 cm', false],
                    ['New square has area 100 sq. cm and side 10 cm', false],
                ],
                'solution' => "Step 1: Each piece is an isosceles right triangle with legs 10 cm and hypotenuse √200 cm.\nStep 2: Place the four 90° vertices together at the centre (since 4 × 90° = 360°) with equal legs touching; the four hypotenuses form the outer boundary of a square.\nStep 3: Area = 2 × 10² = 200 sq. cm, and side = √200 cm.\nAnswer: Place the 4 right-angled corners at the centre with legs touching; new square has area 200 sq. cm and side √200 cm",
            ],
            [
                'name' => '[Board S3] Q35. Show why √2 lies between 1.41 and 1.42, and explain why no terminating decimal can ever equal √2.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['1.41² = 1.9881 < 2 < 2.0164 = 1.42²; any terminating decimal ending in a non-zero digit squares to a non-zero last digit, never 2.000...', true],
                    ['1.41² = 1.9881 < 2 < 2.0164 = 1.42²; terminating decimals always square to odd numbers', false],
                    ['1.41² = 1.9981 < 2 < 2.0164 = 1.42²; √2 = 1.414 exactly', false],
                    ['1.41² = 1.96 < 2 < 2.25 = 1.42²; √2 is a fraction 7/5', false],
                ],
                'solution' => "Step 1: 1.41² = 1.9881 < 2 and 1.42² = 2.0164 > 2, so 1.41 < √2 < 1.42.\nStep 2: If a terminating decimal had square 2, its last non-zero digit d (1 to 9) would produce a non-zero last digit d² mod 10 in its square, so it can never equal 2.000...\nAnswer: 1.41² = 1.9881 < 2 < 2.0164 = 1.42²; any terminating decimal ending in a non-zero digit squares to a non-zero last digit, never 2.000...",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => "[Board S3] Q36. Case Study (Rhombus Garden Design):\nA gardener designs a rhombus-shaped flower bed whose diagonals measure 16 m and 30 m.\n(a) What are the lengths of the two half-diagonals?\n(b) What is the side length and perimeter of the rhombus flower bed?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Half-diagonals: 8 m and 15 m; Side = 17 m, Perimeter = 68 m', true],
                    ['Half-diagonals: 8 m and 15 m; Side = 23 m, Perimeter = 92 m', false],
                    ['Half-diagonals: 16 m and 30 m; Side = 34 m, Perimeter = 136 m', false],
                    ['Half-diagonals: 8 m and 15 m; Side = 17 m, Perimeter = 51 m', false],
                ],
                'solution' => "Step 1: Half-diagonals = 16/2 = 8 m and 30/2 = 15 m.\nStep 2: Side = √(8² + 15²) = √(64 + 225) = √289 = 17 m.\nStep 3: Perimeter = 4 × 17 = 68 m.\nAnswer: Half-diagonals: 8 m and 15 m; Side = 17 m, Perimeter = 68 m",
            ],
            [
                'name' => "[Board S3] Q37. Case Study (Constructing Squares of Multiple Areas):\nStarting from a unit square of side 1 unit, a student constructs a sequence of squares using Baudhāyana’s Theorem.\n(a) What is the side length of a square with area 2 sq. units, and what is the side length of a square with area 3 sq. units?\n(b) What is the side length of a square whose area equals the sum of areas of squares of sides 3 units and 4 units?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Area 2: side √2, Area 3: side √3; Combined (3 and 4): side 5 units', true],
                    ['Area 2: side 2, Area 3: side 3; Combined (3 and 4): side 7 units', false],
                    ['Area 2: side √2, Area 3: side √3; Combined (3 and 4): side √7 units', false],
                    ['Area 2: side 1.4, Area 3: side 1.7; Combined (3 and 4): side 12 units', false],
                ],
                'solution' => "Step 1: Square of area 2 has side √2; square of area 3 has side √3 (from right triangle with legs 1 and √2).\nStep 2: Combined area = 3² + 4² = 9 + 16 = 25, so side = √25 = 5 units.\nAnswer: Area 2: side √2, Area 3: side √3; Combined (3 and 4): side 5 units",
            ],
            [
                'name' => "[Board S3] Q38. Case Study (Right-Angled Triangle Park Paths):\nA triangular park has a right angle at corner B, with AB = 12 m and BC = 35 m. A straight walking path runs along the hypotenuse AC.\n(a) Find the length of the walking path AC.\n(b) Is (12, 35, AC) a primitive Baudhāyana triple? How much shorter is walking directly along AC than walking along AB + BC?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['AC = 37 m; Yes, primitive; 10 m shorter', true],
                    ['AC = 37 m; No, non-primitive; 10 m shorter', false],
                    ['AC = 39 m; Yes, primitive; 8 m shorter', false],
                    ['AC = 37 m; Yes, primitive; 12 m shorter', false],
                ],
                'solution' => "Step 1: AC = √(12² + 35²) = √(144 + 1225) = √1369 = 37 m.\nStep 2: gcd(12, 35, 37) = 1, so (12, 35, 37) is primitive.\nStep 3: AB + BC = 12 + 35 = 47 m; difference = 47 − 37 = 10 m shorter.\nAnswer: AC = 37 m; Yes, primitive; 10 m shorter",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'The Baudhāyana-Pythagoras Theorem, Board Set-3',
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
