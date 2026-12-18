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

class Class6MathsChapter1PatternsInMathematicsBoardSet4Seeder extends Seeder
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
            ['name' => 'Class 6', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Chapter 1: Patterns in Mathematics', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => '[Board S4] Q1. Which branch of mathematics studies patterns in shapes?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Geometry', true],
                    ['Number theory', false],
                    ['Statistics', false],
                    ['Arithmetic only', false],
                ],
                'solution' => "Step 1: Geometry is the branch of mathematics that studies patterns in shapes.\nAnswer: Geometry",
            ],
            [
                'name' => '[Board S4] Q2. What is the 7th term in the sequence of Odd numbers (1, 3, 5, 7, 9, 11, ...)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['13', true],
                    ['11', false],
                    ['15', false],
                    ['14', false],
                ],
                'solution' => "Step 1: 1, 3, 5, 7, 9, 11, 13.\nAnswer: 13",
            ],
            [
                'name' => '[Board S4] Q3. What is the 7th term in the sequence of Even numbers (2, 4, 6, 8, 10, 12, ...)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['14', true],
                    ['12', false],
                    ['16', false],
                    ['13', false],
                ],
                'solution' => "Step 1: 2, 4, 6, 8, 10, 12, 14.\nAnswer: 14",
            ],
            [
                'name' => '[Board S4] Q4. What is the 6th Triangular number (1, 3, 6, 10, 15, ...)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['21', true],
                    ['18', false],
                    ['25', false],
                    ['28', false],
                ],
                'solution' => "Step 1: 15 + 6 = 21.\nAnswer: 21",
            ],
            [
                'name' => '[Board S4] Q5. Which of the following is NOT a Square number?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['28', true],
                    ['16', false],
                    ['36', false],
                    ['49', false],
                ],
                'solution' => "Step 1: 28 is a Triangular number, not a Square number (squares are 1, 4, 9, 16, 25, 36, 49).\nAnswer: 28",
            ],
            [
                'name' => '[Board S4] Q6. Which number is the 6th Cube number (1, 8, 27, 64, 125, ...)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['216', true],
                    ['150', false],
                    ['256', false],
                    ['343', false],
                ],
                'solution' => "Step 1: 6 × 6 × 6 = 216.\nAnswer: 216",
            ],
            [
                'name' => '[Board S4] Q7. In the Virahāṅka sequence 1, 2, 3, 5, 8, 13, 21, 34, ..., what is the next term?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['55', true],
                    ['47', false],
                    ['50', false],
                    ['68', false],
                ],
                'solution' => "Step 1: 21 + 34 = 55.\nAnswer: 55",
            ],
            [
                'name' => '[Board S4] Q8. What is the 7th term in Powers of 2 (1, 2, 4, 8, 16, 32, ...)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['64', true],
                    ['48', false],
                    ['128', false],
                    ['36', false],
                ],
                'solution' => "Step 1: 1, 2, 4, 8, 16, 32, 64.\nAnswer: 64",
            ],
            [
                'name' => '[Board S4] Q9. What is the 6th term in Powers of 3 (1, 3, 9, 27, 81, ...)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['243', true],
                    ['162', false],
                    ['324', false],
                    ['729', false],
                ],
                'solution' => "Step 1: 81 × 3 = 243.\nAnswer: 243",
            ],
            [
                'name' => '[Board S4] Q10. What is the 5th Hexagonal number in the sequence 1, 7, 19, 37, ...?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['61', true],
                    ['49', false],
                    ['55', false],
                    ['91', false],
                ],
                'solution' => "Step 1: 37 + 24 = 61 (or 10 × 6 + 1 = 61).\nAnswer: 61",
            ],
            [
                'name' => '[Board S4] Q11. What is the sum of the first 10 odd numbers (1 + 3 + ... + 19)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['100', true],
                    ['81', false],
                    ['121', false],
                    ['90', false],
                ],
                'solution' => "Step 1: Sum of the first 10 odd numbers = 10² = 100.\nAnswer: 100",
            ],
            [
                'name' => '[Board S4] Q12. What is 1 + 2 + 3 + 4 + 5 + 6 + 5 + 4 + 3 + 2 + 1?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['36', true],
                    ['25', false],
                    ['49', false],
                    ['30', false],
                ],
                'solution' => "Step 1: Adding counting numbers up to 6 and back down gives 6² = 36.\nAnswer: 36",
            ],
            [
                'name' => '[Board S4] Q13. Adding consecutive Triangular numbers 15 + 21 equals:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['36 (6²)', true],
                    ['25 (5²)', false],
                    ['49 (7²)', false],
                    ['28', false],
                ],
                'solution' => "Step 1: 15 + 21 = 36 = 6².\nAnswer: 36 (6²)",
            ],
            [
                'name' => '[Board S4] Q14. What is the value of (1 + 2 + 4 + 8 + 16) + 1?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['32', true],
                    ['16', false],
                    ['31', false],
                    ['64', false],
                ],
                'solution' => "Step 1: 1 + 2 + 4 + 8 + 16 = 31; 31 + 1 = 32.\nAnswer: 32",
            ],
            [
                'name' => '[Board S4] Q15. How many sides does a regular decagon have?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10', true],
                    ['8', false],
                    ['9', false],
                    ['12', false],
                ],
                'solution' => "Step 1: A decagon has 10 sides and 10 corners.\nAnswer: 10",
            ],
            [
                'name' => '[Board S4] Q16. In the Complete Graph K6 (6 vertices, every pair connected), how many lines are drawn?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['15', true],
                    ['10', false],
                    ['12', false],
                    ['21', false],
                ],
                'solution' => "Step 1: K2=1, K3=3, K4=6, K5=10, K6=15.\nAnswer: 15",
            ],
            [
                'name' => '[Board S4] Q17. In Stacked Triangles, how many small triangles are in the 4th shape?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['16', true],
                    ['9', false],
                    ['10', false],
                    ['25', false],
                ],
                'solution' => "Step 1: Stacked triangles follow square numbers: 1, 4, 9, 16, 25.\nAnswer: 16",
            ],
            [
                'name' => '[Board S4] Q18. In the Koch Snowflake sequence, how many segments are in the 5th shape (3, 12, 48, 192, ...)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['768', true],
                    ['384', false],
                    ['576', false],
                    ['1024', false],
                ],
                'solution' => "Step 1: 192 × 4 = 768.\nAnswer: 768",
            ],
            [
                'name' => "[Board S4] Q19. Assertion (A): The number 1 is both a Triangular number and a Square number.\nReason (R): 1 appears as the first term in both the Triangular sequence (1, 3, 6, 10, ...) and Square sequence (1, 4, 9, 16, ...).",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', true],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', false],
                ],
                'solution' => "Step 1: 1 is the 1st triangular number and 1 = 1² is the 1st square number.\nAnswer: (a) Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S4] Q20. Assertion (A): Multiplying every Triangular number by 6 and adding 1 gives a Square number.\nReason (R): 1×6+1 = 7, 3×6+1 = 19, 6×6+1 = 37, which are Hexagonal numbers.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', false],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', true],
                ],
                'solution' => "Step 1: (Triangular × 6) + 1 gives Hexagonal numbers (7, 19, 37, ...), not Square numbers.\nAnswer: (d) A is false, but R is true",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S4] Q21. Write the next two terms of the Virahāṅka sequence: 1, 2, 3, 5, 8, 13, __, __.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['21, 34', true],
                    ['20, 33', false],
                    ['21, 29', false],
                    ['26, 39', false],
                ],
                'solution' => "Step 1: 8 + 13 = 21; 13 + 21 = 34.\nAnswer: 21, 34",
            ],
            [
                'name' => '[Board S4] Q22. Find the sum of the first 6 odd numbers using the square-number pattern.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['1 + 3 + 5 + 7 + 9 + 11 = 6² = 36', true],
                    ['1 + 3 + 5 + 7 + 9 + 11 = 5² = 25', false],
                    ['1 + 3 + 5 + 7 + 9 + 11 = 7² = 49', false],
                    ['1 + 3 + 5 + 7 + 9 + 11 = 30', false],
                ],
                'solution' => "Step 1: Sum of first 6 odd numbers = 6² = 36.\nAnswer: 1 + 3 + 5 + 7 + 9 + 11 = 6² = 36",
            ],
            [
                'name' => '[Board S4] Q23. Which two consecutive Triangular numbers add up to 49?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['21 and 28 (since 21 + 28 = 49 = 7²)', true],
                    ['15 and 21 (since 15 + 21 = 36)', false],
                    ['10 and 15 (since 10 + 15 = 25)', false],
                    ['28 and 36 (since 28 + 36 = 64)', false],
                ],
                'solution' => "Step 1: Triangular numbers are 1, 3, 6, 10, 15, 21, 28, 36.\nStep 2: 21 + 28 = 49.\nAnswer: 21 and 28 (since 21 + 28 = 49 = 7²)",
            ],
            [
                'name' => '[Board S4] Q24. State what "regular" means in "Regular Polygons" and give two examples.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['All sides have equal length and all angles are equal; e.g., equilateral triangle, square', true],
                    ['All sides are curved; e.g., circle, oval', false],
                    ['Only opposite sides are equal; e.g., rectangle, kite', false],
                    ['Any polygon with more than 5 sides; e.g., hexagon, octagon', false],
                ],
                'solution' => "Step 1: Regular means equal sides and equal angles.\nStep 2: Examples: equilateral triangle (3 sides) and square (4 sides).\nAnswer: All sides have equal length and all angles are equal; e.g., equilateral triangle, square",
            ],
            [
                'name' => '[Board S4] Q25. How many lines are in K4 and K5 in the Complete Graphs sequence?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['K4 has 6 lines and K5 has 10 lines', true],
                    ['K4 has 4 lines and K5 has 5 lines', false],
                    ['K4 has 8 lines and K5 has 12 lines', false],
                    ['K4 has 3 lines and K5 has 6 lines', false],
                ],
                'solution' => "Step 1: Complete graph line counts are Triangular numbers: K2=1, K3=3, K4=6, K5=10.\nAnswer: K4 has 6 lines and K5 has 10 lines",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S4] Q26. Explain why 1 + 2 + 3 + ... + 9 + 10 + 9 + ... + 3 + 2 + 1 equals 100.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Adding counting numbers up to n and back down equals n²; here n = 10, so the sum is 10² = 100', true],
                    ['Because there are 100 terms in the sum', false],
                    ['Because 10 × 2 = 20 and 20 × 5 = 100', false],
                    ['Because adding counting numbers always gives 100', false],
                ],
                'solution' => "Step 1: Using the tilted square grid pattern, 1+2+...+n+...+2+1 = n².\nStep 2: For n = 10, 10² = 100.\nAnswer: Adding counting numbers up to n and back down equals n²; here n = 10, so the sum is 10² = 100",
            ],
            [
                'name' => '[Board S4] Q27. Verify the pattern connecting Hexagonal numbers and Cubes for the first four terms (1, 7, 19, 37).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1 = 1³; 1+7 = 8 = 2³; 1+7+19 = 27 = 3³; 1+7+19+37 = 64 = 4³', true],
                    ['1×7 = 7; 7×19 = 133; 19×37 = 703', false],
                    ['1+6 = 7; 7+6 = 13; 13+6 = 19; 19+6 = 25', false],
                    ['1 = 1²; 1+7 = 8; 1+7+19 = 27; 1+7+19+37 = 64 = 8²', false],
                ],
                'solution' => "Step 1: Cumulative sums of 1, 7, 19, 37 give 1, 8, 27, 64, which are 1³, 2³, 3³, 4³.\nAnswer: 1 = 1³; 1+7 = 8 = 2³; 1+7+19 = 27 = 3³; 1+7+19+37 = 64 = 4³",
            ],
            [
                'name' => '[Board S4] Q28. Show how the 6th Hexagonal number (91) is obtained using both (a) the Triangular-number formula and (b) adding multiples of 6.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 15 × 6 + 1 = 91 (using 5th triangular number 15); (b) 61 + 30 = 91', true],
                    ['(a) 10 × 6 + 1 = 61; (b) 37 + 24 = 61', false],
                    ['(a) 21 × 6 + 1 = 127; (b) 61 + 36 = 97', false],
                    ['(a) 15 × 4 + 1 = 61; (b) 61 + 18 = 79', false],
                ],
                'solution' => "Step 1: 5th Triangular number is 15, so 15 × 6 + 1 = 91.\nStep 2: Differences of Hexagonal numbers are +6, +12, +18, +24, +30, so 61 + 30 = 91.\nAnswer: (a) 15 × 6 + 1 = 91 (using 5th triangular number 15); (b) 61 + 30 = 91",
            ],
            [
                'name' => '[Board S4] Q29. Describe the pictorial representation of Powers of 2 and Powers of 3 shown in Table 2.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Powers of 2 double the number of blocks/dots at each step (1, 2, 4, 8, 16); Powers of 3 triple them (1, 3, 9, 27, 81)', true],
                    ['Powers of 2 form pentagons; Powers of 3 form heptagons', false],
                    ['Both Powers of 2 and Powers of 3 add 1 dot at each step', false],
                    ['Powers of 2 form triangles; Powers of 3 form circles', false],
                ],
                'solution' => "Step 1: Table 2 shows Powers of 2 doubling (1, 2, 4, 8, 16) and Powers of 3 tripling (1, 3, 9, 27, 81).\nAnswer: Powers of 2 double the number of blocks/dots at each step (1, 2, 4, 8, 16); Powers of 3 triple them (1, 3, 9, 27, 81)",
            ],
            [
                'name' => '[Board S4] Q30. List the number of sides for the Regular Polygons from Triangle up to Decagon.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['3 (Triangle), 4 (Square), 5 (Pentagon), 6 (Hexagon), 7 (Heptagon), 8 (Octagon), 9 (Nonagon), 10 (Decagon)', true],
                    ['3, 4, 5, 6, 8, 10, 12, 14', false],
                    ['2, 3, 4, 5, 6, 7, 8, 9', false],
                    ['3, 5, 7, 9, 11, 13, 15, 17', false],
                ],
                'solution' => "Step 1: Regular polygons follow the Counting numbers starting from 3: 3, 4, 5, 6, 7, 8, 9, 10.\nAnswer: 3 (Triangle), 4 (Square), 5 (Pentagon), 6 (Hexagon), 7 (Heptagon), 8 (Octagon), 9 (Nonagon), 10 (Decagon)",
            ],
            [
                'name' => '[Board S4] Q31. Explain how Stacked Triangles (1, 4, 9, 16, 25) can also be counted row-by-row to show 1 + 2 + 3 + ... + n + ... + 2 + 1 = n².',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Counting upright and inverted triangles by diagonal/slanted strips gives 1+2+...+n+...+2+1, matching n²', true],
                    ['Counting only the outer boundary gives n²', false],
                    ['Counting vertices gives n²', false],
                    ['Stacked triangles cannot be related to n²', false],
                ],
                'solution' => "Step 1: In Stacked Triangles of size n, counting along slanted strips gives 1 + 2 + ... + n + ... + 2 + 1 = n².\nAnswer: Counting upright and inverted triangles by diagonal/slanted strips gives 1+2+...+n+...+2+1, matching n²",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S4] Q32. Compare Triangular numbers (1, 3, 6, 10, 15, 21, 28, 36) and Square numbers (1, 4, 9, 16, 25, 36, 49): explain how each is formed pictorially, and give two ways they are connected.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Triangular numbers stack rows of 1, 2, 3,... dots; Square numbers form n×n dot grids; two consecutive Triangular numbers add to a Square, and 1 and 36 belong to both', true],
                    ['Triangular numbers form circles; Square numbers form cubes; they share no numbers', false],
                    ['Triangular numbers multiply by 2; Square numbers multiply by 3; their difference is always 1', false],
                    ['Both sequences have only prime numbers', false],
                ],
                'solution' => "Step 1: Triangular numbers form dot triangles (1+2+...+n); Squares form n×n grids.\nStep 2: Connections: T_n + T_{n+1} = (n+1)², and numbers like 1 and 36 appear in both.\nAnswer: Triangular numbers stack rows of 1, 2, 3,... dots; Square numbers form n×n dot grids; two consecutive Triangular numbers add to a Square, and 1 and 36 belong to both",
            ],
            [
                'name' => '[Board S4] Q33. Explain how adding cumulative sums of Powers of 2 produces 1, 3, 7, 15, 31, 63, and why adding 1 to each gives 2, 4, 8, 16, 32, 64.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['1=1 (1+1=2); 1+2=3 (3+1=4); 1+2+4=7 (7+1=8); 1+2+4+8=15 (15+1=16); 1+2+4+8+16=31 (31+1=32); +32=63 (63+1=64)', true],
                    ['1=1; 1+2=3; 3+3=6; 6+4=10; 10+5=15; 15+6=21', false],
                    ['2=2; 2+4=6; 6+8=14; 14+16=30', false],
                    ['1+3=4; 4+9=13; 13+27=40', false],
                ],
                'solution' => "Step 1: Cumulative sums of 1, 2, 4, 8, 16, 32 are 1, 3, 7, 15, 31, 63.\nStep 2: Each is 1 less than the next power of 2: 2, 4, 8, 16, 32, 64.\nAnswer: 1=1 (1+1=2); 1+2=3 (3+1=4); 1+2+4=7 (7+1=8); 1+2+4+8=15 (15+1=16); 1+2+4+8+16=31 (31+1=32); +32=63 (63+1=64)",
            ],
            [
                'name' => '[Board S4] Q34. Explain the Koch Snowflake construction step-by-step from Step 1 (3 segments) to Step 5 (768 segments), and state the pattern rule.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Start with an equilateral triangle (3 segments); each step replaces every segment with a 4-segment "speed bump" shape, giving 3, 12, 48, 192, 768 = 3 × Powers of 4', true],
                    ['Start with a square (4 segments); each step doubles segments to 4, 8, 16, 32, 64', false],
                    ['Start with a hexagon (6 segments); each step adds 6 segments: 6, 12, 18, 24, 30', false],
                    ['Start with a triangle (3 segments); each step divides by 2', false],
                ],
                'solution' => "Step 1: Replace each straight segment with 4 smaller segments (middle third replaced by two sides of a smaller triangle).\nStep 2: Segment counts: 3, 12, 48, 192, 768 = 3 × 4^0, 3 × 4^1, 3 × 4^2, 3 × 4^3, 3 × 4^4.\nAnswer: Start with an equilateral triangle (3 segments); each step replaces every segment with a 4-segment \"speed bump\" shape, giving 3, 12, 48, 192, 768 = 3 × Powers of 4",
            ],
            [
                'name' => '[Board S4] Q35. Describe all five shape sequences in Table 3 of the chapter and name the number sequence associated with each.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Regular Polygons → Counting (3,4,5,...); Complete Graphs → Triangular (1,3,6,10,15); Stacked Squares → Squares (1,4,9,16,25); Stacked Triangles → Squares (1,4,9,16,25); Koch Snowflake → 3 × Powers of 4 (3,12,48,192,768)', true],
                    ['Regular Polygons → Odd; Complete Graphs → Cubes; Stacked Squares → Virahāṅka; Stacked Triangles → Hexagonal; Koch Snowflake → Powers of 2', false],
                    ['All five shape sequences follow the Counting numbers 1, 2, 3, 4, 5', false],
                    ['Regular Polygons → Squares; Complete Graphs → Powers of 3; Stacked Squares → Cubes', false],
                ],
                'solution' => "Step 1: Match each shape sequence in Table 3 to its exact number sequence.\nAnswer: Regular Polygons → Counting (3,4,5,...); Complete Graphs → Triangular (1,3,6,10,15); Stacked Squares → Squares (1,4,9,16,25); Stacked Triangles → Squares (1,4,9,16,25); Koch Snowflake → 3 × Powers of 4 (3,12,48,192,768)",
            ],

            // Section E: 3 Case Study-Based Questions (4 marks each)
            [
                'name' => "[Board S4] Q36. Case Study 1 — Adding Counting Numbers:\nRiya starts with the Counting numbers 1, 2, 3, 4, 5, 6, ...\n(i) What sequence does she get by taking cumulative sums 1, 1+2, 1+2+3, 1+2+3+4, ...?\n(ii) What sequence does she get by taking up-and-down sums 1, 1+2+1, 1+2+3+2+1, ...?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Triangular numbers (1, 3, 6, 10, ...); (ii) Square numbers (1, 4, 9, 16, ...)', true],
                    ['(i) Odd numbers; (ii) Cube numbers', false],
                    ['(i) Powers of 2; (ii) Hexagonal numbers', false],
                    ['(i) Virahāṅka numbers; (ii) Powers of 3', false],
                ],
                'solution' => "Step 1: Cumulative sums of Counting numbers give Triangular numbers.\nStep 2: Up-and-down sums give Square numbers.\nAnswer: (i) Triangular numbers (1, 3, 6, 10, ...); (ii) Square numbers (1, 4, 9, 16, ...)",
            ],
            [
                'name' => "[Board S4] Q37. Case Study 2 — Hexagon Dot Rings:\nA tile artist arranges dots in centred hexagonal rings: 1 dot in the centre, then a ring of 6 dots (total 7), then a ring of 12 dots (total 19), then a ring of 18 dots (total 37).\n(i) How many dots are in the next ring, and what is the new total?\n(ii) What is the sum of the first 4 totals (1 + 7 + 19 + 37)?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Next ring has 24 dots, new total = 61; (ii) 64 (which is 4³)', true],
                    ['(i) Next ring has 20 dots, new total = 57; (ii) 60', false],
                    ['(i) Next ring has 24 dots, new total = 61; (ii) 36 (which is 6²)', false],
                    ['(i) Next ring has 30 dots, new total = 67; (ii) 125', false],
                ],
                'solution' => "Step 1: Rings grow by +6: 6, 12, 18, 24; 37 + 24 = 61.\nStep 2: 1 + 7 + 19 + 37 = 64 = 4³.\nAnswer: (i) Next ring has 24 dots, new total = 61; (ii) 64 (which is 4³)",
            ],
            [
                'name' => "[Board S4] Q38. Case Study 3 — Complete Graph Handshakes:\nAt a chess club, players are represented as vertices and each match between two players is drawn as a line segment.\n(i) If 5 players each play every other player once (K5), how many matches are played?\n(ii) If a 6th player joins and plays everyone (K6), how many total matches are played?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 10 matches; (ii) 15 matches', true],
                    ['(i) 5 matches; (ii) 6 matches', false],
                    ['(i) 8 matches; (ii) 12 matches', false],
                    ['(i) 15 matches; (ii) 21 matches', false],
                ],
                'solution' => "Step 1: K5 has 10 lines; adding a 6th vertex adds 5 new lines: 10 + 5 = 15.\nAnswer: (i) 10 matches; (ii) 15 matches",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Patterns in Mathematics, Board Set-4',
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
