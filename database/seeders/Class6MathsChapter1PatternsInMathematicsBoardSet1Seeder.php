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

class Class6MathsChapter1PatternsInMathematicsBoardSet1Seeder extends Seeder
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
                'name' => '[Board S1] Q1. Which branch of Mathematics studies patterns in whole numbers?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Number theory', true],
                    ['Geometry', false],
                    ['Statistics', false],
                    ['Trigonometry', false],
                ],
                'solution' => "Step 1: The branch of Mathematics that studies patterns in whole numbers is called number theory.\nAnswer: Number theory",
            ],
            [
                'name' => '[Board S1] Q2. Which branch of Mathematics studies patterns in shapes (1D, 2D, or 3D)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Geometry', true],
                    ['Number theory', false],
                    ['Algebra', false],
                    ['Arithmetic', false],
                ],
                'solution' => "Step 1: The branch of Mathematics that studies patterns in shapes is called geometry.\nAnswer: Geometry",
            ],
            [
                'name' => '[Board S1] Q3. What is the next number in the Triangular numbers sequence: 1, 3, 6, 10, 15, 21, 28, ___?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['36', true],
                    ['35', false],
                    ['34', false],
                    ['42', false],
                ],
                'solution' => "Step 1: Add the next counting number 8: 28 + 8 = 36.\nAnswer: 36",
            ],
            [
                'name' => '[Board S1] Q4. What is the 6th number in the sequence of Squares: 1, 4, 9, 16, 25, ___?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['36', true],
                    ['30', false],
                    ['32', false],
                    ['49', false],
                ],
                'solution' => "Step 1: 6² = 6 × 6 = 36.\nAnswer: 36",
            ],
            [
                'name' => '[Board S1] Q5. What is the 5th number in the sequence of Cubes: 1, 8, 27, 64, ___?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['125', true],
                    ['100', false],
                    ['81', false],
                    ['216', false],
                ],
                'solution' => "Step 1: 5³ = 5 × 5 × 5 = 125.\nAnswer: 125",
            ],
            [
                'name' => '[Board S1] Q6. In the Virahāṅka-Fibonacci sequence 1, 2, 3, 5, 8, 13, 21, ___, what is the next term?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['34', true],
                    ['29', false],
                    ['32', false],
                    ['42', false],
                ],
                'solution' => "Step 1: Each term is the sum of the two previous terms: 13 + 21 = 34.\nAnswer: 34",
            ],
            [
                'name' => '[Board S1] Q7. What is the next term in the Powers of 2 sequence: 1, 2, 4, 8, 16, 32, 64, ___?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['128', true],
                    ['96', false],
                    ['120', false],
                    ['256', false],
                ],
                'solution' => "Step 1: Multiply by 2: 64 × 2 = 128.\nAnswer: 128",
            ],
            [
                'name' => '[Board S1] Q8. What is the next term in the Powers of 3 sequence: 1, 3, 9, 27, 81, 243, 729, ___?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2187', true],
                    ['1458', false],
                    ['2100', false],
                    ['972', false],
                ],
                'solution' => "Step 1: Multiply by 3: 729 × 3 = 2187.\nAnswer: 2187",
            ],
            [
                'name' => '[Board S1] Q9. Which number is BOTH a triangular number and a square number (as highlighted in Section 1.3)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['36', true],
                    ['25', false],
                    ['15', false],
                    ['10', false],
                ],
                'solution' => "Step 1: 36 dots can be arranged both as a 6 × 6 square and as a 1+2+3+4+5+6+7+8 triangle.\nAnswer: 36",
            ],
            [
                'name' => '[Board S1] Q10. What is the next number in the hexagonal numbers sequence: 1, 7, 19, 37, ___?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['61', true],
                    ['55', false],
                    ['63', false],
                    ['59', false],
                ],
                'solution' => "Step 1: Differences are 6, 12, 18, so the next difference is 24: 37 + 24 = 61.\nAnswer: 61",
            ],
            [
                'name' => '[Board S1] Q11. What is the sum of the first 10 odd numbers (1 + 3 + 5 + ... + 19)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['100', true],
                    ['50', false],
                    ['81', false],
                    ['121', false],
                ],
                'solution' => "Step 1: Adding the first n odd numbers gives n². For n = 10, 10² = 100.\nAnswer: 100",
            ],
            [
                'name' => '[Board S1] Q12. What is the value of 1 + 2 + 3 + ... + 99 + 100 + 99 + ... + 3 + 2 + 1?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10,000', true],
                    ['1,000', false],
                    ['5,050', false],
                    ['100', false],
                ],
                'solution' => "Step 1: Adding counting numbers up to n and back down to 1 gives n². Here n = 100, so 100² = 10,000.\nAnswer: 10,000",
            ],
            [
                'name' => '[Board S1] Q13. When you add pairs of consecutive triangular numbers (1 + 3, 3 + 6, 6 + 10, 10 + 15, ...), which sequence do you get?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Square numbers (4, 9, 16, 25, ...)', true],
                    ['Cube numbers (1, 8, 27, 64, ...)', false],
                    ['Powers of 2 (1, 2, 4, 8, ...)', false],
                    ['Odd numbers (1, 3, 5, 7, ...)', false],
                ],
                'solution' => "Step 1: 1+3=4, 3+6=9, 6+10=16, 10+15=25 — these are Square numbers.\nAnswer: Square numbers (4, 9, 16, 25, ...)",
            ],
            [
                'name' => '[Board S1] Q14. When you start adding up hexagonal numbers (1, 1 + 7, 1 + 7 + 19, 1 + 7 + 19 + 37, ...), which sequence do you get?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Cube numbers (1, 8, 27, 64, ...)', true],
                    ['Square numbers (1, 4, 9, 16, ...)', false],
                    ['Triangular numbers (1, 3, 6, 10, ...)', false],
                    ['Even numbers (2, 4, 6, 8, ...)', false],
                ],
                'solution' => "Step 1: 1 = 1, 1+7 = 8, 1+7+19 = 27, 1+7+19+37 = 64 — these are Cube numbers.\nAnswer: Cube numbers (1, 8, 27, 64, ...)",
            ],
            [
                'name' => '[Board S1] Q15. In the sequence of Regular Polygons (Triangle, Quadrilateral, Pentagon, Hexagon, ...), what is the number sequence of sides?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3, 4, 5, 6, 7, 8, 9, 10, ...', true],
                    ['1, 3, 6, 10, 15, ...', false],
                    ['1, 4, 9, 16, 25, ...', false],
                    ['2, 4, 6, 8, 10, ...', false],
                ],
                'solution' => "Step 1: Regular polygons start with 3 sides (triangle) and increase by 1 side each step.\nAnswer: 3, 4, 5, 6, 7, 8, 9, 10, ...",
            ],
            [
                'name' => '[Board S1] Q16. How many lines (edges) are in each shape of the Complete Graphs sequence (K2, K3, K4, K5, K6)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1, 3, 6, 10, 15 (Triangular numbers)', true],
                    ['1, 4, 9, 16, 25 (Square numbers)', false],
                    ['2, 3, 4, 5, 6 (Counting numbers)', false],
                    ['1, 2, 4, 8, 16 (Powers of 2)', false],
                ],
                'solution' => "Step 1: K2 has 1 line, K3 has 3, K4 has 6, K5 has 10, K6 has 15 — forming the Triangular numbers.\nAnswer: 1, 3, 6, 10, 15 (Triangular numbers)",
            ],
            [
                'name' => '[Board S1] Q17. How many little triangles are in each shape of the Stacked Triangles sequence (first 5 shapes)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1, 4, 9, 16, 25 (Square numbers)', true],
                    ['1, 3, 6, 10, 15 (Triangular numbers)', false],
                    ['1, 8, 27, 64, 125 (Cube numbers)', false],
                    ['3, 12, 48, 192, 768', false],
                ],
                'solution' => "Step 1: Counting triangles row by row gives 1, 1+3=4, 1+3+5=9, 1+3+5+7=16, 1+3+5+7+9=25 (Square numbers).\nAnswer: 1, 4, 9, 16, 25 (Square numbers)",
            ],
            [
                'name' => '[Board S1] Q18. In the Koch Snowflake sequence, each line segment is replaced by a ‘speed bump’ of 4 smaller segments. What is the number of segments in the first 4 shapes?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3, 12, 48, 192', true],
                    ['3, 6, 12, 24', false],
                    ['3, 9, 27, 81', false],
                    ['1, 4, 16, 64', false],
                ],
                'solution' => "Step 1: Starting with 3 segments and multiplying by 4 each step gives 3, 12, 48, 192.\nAnswer: 3, 12, 48, 192",
            ],
            [
                'name' => "[Board S1] Q19. Assertion (A): Adding up odd numbers starting from 1 (1, 1 + 3, 1 + 3 + 5, ...) always gives square numbers.\nReason (R): A square grid of dots can be partitioned into L-shaped layers containing 1, 3, 5, 7, ... dots.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Both A and R are true, and partitioning a square grid into L-shaped layers visually proves why sums of consecutive odd numbers give squares.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S1] Q20. Assertion (A): A regular polygon always has equal-length sides, though its corners can have different angles.\nReason (R): The word ‘regular’ means the shape has equal-length sides and equal angles.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'solution' => "Step 1: A is false because a regular polygon must have BOTH equal sides and equal angles. R is true.\nAnswer: A is false, but R is true",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S1] Q21. Write the next three numbers in the sequence of Powers of 2: 1, 2, 4, 8, 16, 32, 64, ___, ___, ___.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['128, 256, 512', true],
                    ['96, 128, 160', false],
                    ['128, 192, 256', false],
                    ['100, 200, 400', false],
                ],
                'solution' => "Step 1: Multiply each term by 2: 64×2 = 128, 128×2 = 256, 256×2 = 512.\nAnswer: 128, 256, 512",
            ],
            [
                'name' => '[Board S1] Q22. Write the next three numbers in the Virahāṅka numbers sequence: 1, 2, 3, 5, 8, 13, 21, ___, ___, ___.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['34, 55, 89', true],
                    ['34, 47, 68', false],
                    ['29, 42, 63', false],
                    ['34, 54, 88', false],
                ],
                'solution' => "Step 1: 13+21 = 34; 21+34 = 55; 34+55 = 89.\nAnswer: 34, 55, 89",
            ],
            [
                'name' => '[Board S1] Q23. What is the sum of the first 100 odd numbers?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['10,000', true],
                    ['1,000', false],
                    ['200', false],
                    ['100', false],
                ],
                'solution' => "Step 1: Sum of the first n odd numbers = n² = 100² = 10,000.\nAnswer: 10,000",
            ],
            [
                'name' => '[Board S1] Q24. What sequence do you get when you start adding the Counting numbers up (1, 1 + 2, 1 + 2 + 3, 1 + 2 + 3 + 4, ...)?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Triangular numbers (1, 3, 6, 10, 15, ...)', true],
                    ['Square numbers (1, 4, 9, 16, 25, ...)', false],
                    ['Cube numbers (1, 8, 27, 64, ...)', false],
                    ['Powers of 2 (1, 2, 4, 8, ...)', false],
                ],
                'solution' => "Step 1: 1, 1+2=3, 1+2+3=6, 1+2+3+4=10, ... is the Triangular numbers sequence.\nAnswer: Triangular numbers (1, 3, 6, 10, 15, ...)",
            ],
            [
                'name' => '[Board S1] Q25. Count the number of sides and number of corners in a Pentagon, Hexagon, and Octagon. Why are the two sequences always identical?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['5, 6, 8 for both sides and corners; in any closed polygon, number of sides equals number of corners (vertices)', true],
                    ['5, 6, 8 sides and 4, 5, 7 corners', false],
                    ['4, 5, 7 for both sides and corners', false],
                    ['6, 7, 8 sides and 5, 6, 7 corners', false],
                ],
                'solution' => "Step 1: Pentagon = 5, Hexagon = 6, Octagon = 8 for both sides and corners.\nStep 2: In any closed polygon, each corner joins two sides and each side joins two corners, so sides = corners.\nAnswer: 5, 6, 8 for both sides and corners; in any closed polygon, number of sides equals number of corners (vertices)",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S1] Q26. Why are 1, 3, 6, 10, 15, ... called triangular numbers, 1, 4, 9, 16, 25, ... called square numbers, and 1, 8, 27, 64, 125, ... called cubes?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Their dot/unit-cube counts can be arranged neatly into triangles, squares, and 3D cubes respectively', true],
                    ['Because they are all prime numbers', false],
                    ['Because they only appear in division tables', false],
                    ['Because they are all multiples of 3, 4, and 8', false],
                ],
                'solution' => "Step 1: 1, 3, 6, 10, 15 dots form equilateral triangles; 1, 4, 9, 16, 25 dots form square grids; 1, 8, 27, 64, 125 unit cubes build 1×1×1, 2×2×2, 3×3×3, ... cubes.\nAnswer: Their dot/unit-cube counts can be arranged neatly into triangles, squares, and 3D cubes respectively",
            ],
            [
                'name' => '[Board S1] Q27. What happens when you start adding up powers of 2 starting with 1 (1, 1 + 2, 1 + 2 + 4, 1 + 2 + 4 + 8, ...) and then add 1 to each sum?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Partial sums are 1, 3, 7, 15, 31, ...; adding 1 to each gives 2, 4, 8, 16, 32, ... (the next Powers of 2)', true],
                    ['Partial sums are 2, 4, 8, 16; adding 1 gives odd numbers', false],
                    ['Partial sums are 1, 4, 9, 16; adding 1 gives prime numbers', false],
                    ['Partial sums are 1, 3, 6, 10; adding 1 gives cubes', false],
                ],
                'solution' => "Step 1: Sums: 1, 3, 7, 15, 31, ...\nStep 2: Adding 1 to each gives 2, 4, 8, 16, 32, ..., which are the Powers of 2.\nAnswer: Partial sums are 1, 3, 7, 15, 31, ...; adding 1 to each gives 2, 4, 8, 16, 32, ... (the next Powers of 2)",
            ],
            [
                'name' => '[Board S1] Q28. What happens when you multiply the triangular numbers (1, 3, 6, 10, 15, ...) by 6 and add 1?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['7, 19, 37, 61, 91, ... — the hexagonal numbers (after 1)', true],
                    ['6, 18, 36, 60, 90, ... — multiples of 6', false],
                    ['1, 4, 9, 16, 25, ... — square numbers', false],
                    ['1, 8, 27, 64, 125, ... — cube numbers', false],
                ],
                'solution' => "Step 1: (1×6)+1 = 7, (3×6)+1 = 19, (6×6)+1 = 37, (10×6)+1 = 61, (15×6)+1 = 91.\nStep 2: This produces the hexagonal numbers (6 triangles around 1 central dot).\nAnswer: 7, 19, 37, 61, 91, ... — the hexagonal numbers (after 1)",
            ],
            [
                'name' => '[Board S1] Q29. What sequences do you get when you (i) add the All 1’s sequence up (1, 1+1, 1+1+1, ...), and (ii) add the All 1’s sequence up and down (1, 1+1+1, 1+1+1+1+1, ...)?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) Counting numbers (1, 2, 3, 4, ...); (ii) Odd numbers (1, 3, 5, 7, ...)', true],
                    ['(i) Even numbers; (ii) Square numbers', false],
                    ['(i) Triangular numbers; (ii) Cube numbers', false],
                    ['(i) Powers of 2; (ii) Powers of 3', false],
                ],
                'solution' => "Step 1: Adding 1’s up gives 1, 2, 3, 4, ... (Counting numbers).\nStep 2: Adding 1’s up and down gives 1, 3, 5, 7, ... (Odd numbers).\nAnswer: (i) Counting numbers (1, 2, 3, 4, ...); (ii) Odd numbers (1, 3, 5, 7, ...)",
            ],
            [
                'name' => '[Board S1] Q30. Explain why the sequence of Stacked Squares (Fig. Table 3) gives the square numbers 1, 4, 9, 16, 25, ...',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['The nth stacked square has n rows and n columns of unit squares, so it contains n × n = n² little squares', true],
                    ['Each stacked square adds 2 more squares than the previous one', false],
                    ['Each stacked square has n + 1 little squares', false],
                    ['Each stacked square has 2ⁿ little squares', false],
                ],
                'solution' => "Step 1: A 1×1 grid has 1 square, 2×2 has 4, 3×3 has 9, 4×4 has 16, 5×5 has 25.\nAnswer: The nth stacked square has n rows and n columns of unit squares, so it contains n × n = n² little squares",
            ],
            [
                'name' => '[Board S1] Q31. Explain how the number of little triangles in the Stacked Triangles sequence (1, 4, 9, 16, 25) relates to the “adding up and down” pattern.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Counting upright triangles row by row from top to bottom and inverted triangles between them gives 1, 1+2+1=4, 1+2+3+2+1=9, ..., or odd sums 1+3+5+...', true],
                    ['Each row has 2 triangles only', false],
                    ['It relates to Powers of 2 (1, 2, 4, 8, 16)', false],
                    ['It gives the triangular numbers 1, 3, 6, 10, 15', false],
                ],
                'solution' => "Step 1: In the nth stacked triangle, the rows contain 1, 3, 5, ..., (2n−1) small triangles (sum = n²), which also splits into upright triangles (1+2+...+n) plus inverted triangles (1+2+...+(n−1)).\nAnswer: Counting upright triangles row by row from top to bottom and inverted triangles between them gives 1, 1+2+1=4, 1+2+3+2+1=9, ..., or odd sums 1+3+5+...",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S1] Q32. Explain with a pictorial dot-grid argument why adding consecutive odd numbers starting from 1 always produces square numbers, and why adding counting numbers up and down (1, 1+2+1, 1+2+3+2+1, ...) also produces square numbers.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['L-shaped layers around a 1×1 dot have 1, 3, 5, 7, ... dots forming a square; diagonal slices of the same square grid have 1, 2, ..., n, ..., 2, 1 dots (adding up and down)', true],
                    ['Odd numbers only form triangles, never squares', false],
                    ['Adding up and down gives cube numbers, not square numbers', false],
                    ['Only the first 6 odd numbers form a square', false],
                ],
                'solution' => "Step 1: Partitioning an n × n square grid of dots by L-shaped borders around the bottom-left corner gives 1 + 3 + 5 + ... + (2n − 1) = n².\nStep 2: Partitioning the same n × n tilted/diamond grid along vertical/diagonal columns gives 1 + 2 + ... + n + ... + 2 + 1 = n².\nAnswer: L-shaped layers around a 1×1 dot have 1, 3, 5, 7, ... dots forming a square; diagonal slices of the same square grid have 1, 2, ..., n, ..., 2, 1 dots (adding up and down)",
            ],
            [
                'name' => '[Board S1] Q33. Describe the 5 shape sequences in Table 3 (Regular Polygons, Complete Graphs, Stacked Squares, Stacked Triangles, Koch Snowflake) and write the first 5 terms of the number sequence associated with each.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Polygons (sides): 3,4,5,6,7; Complete Graphs (lines): 1,3,6,10,15; Stacked Squares: 1,4,9,16,25; Stacked Triangles: 1,4,9,16,25; Koch Snowflake (segments): 3,12,48,192,768', true],
                    ['Polygons: 1,2,3,4,5; Complete Graphs: 2,4,6,8,10; Koch: 3,6,9,12,15', false],
                    ['All five sequences produce 1, 4, 9, 16, 25', false],
                    ['Complete Graphs: 1,4,9,16,25; Stacked Triangles: 1,3,6,10,15', false],
                ],
                'solution' => "Step 1: Regular Polygons (sides): 3, 4, 5, 6, 7.\nStep 2: Complete Graphs K2–K6 (lines): 1, 3, 6, 10, 15.\nStep 3: Stacked Squares: 1, 4, 9, 16, 25.\nStep 4: Stacked Triangles: 1, 4, 9, 16, 25.\nStep 5: Koch Snowflake (segments): 3, 12, 48, 192, 768.\nAnswer: Polygons (sides): 3,4,5,6,7; Complete Graphs (lines): 1,3,6,10,15; Stacked Squares: 1,4,9,16,25; Stacked Triangles: 1,4,9,16,25; Koch Snowflake (segments): 3,12,48,192,768",
            ],
            [
                'name' => '[Board S1] Q34. Explain why adding consecutive triangular numbers (1+3, 3+6, 6+10, 10+15, ...) gives square numbers, and how adding hexagonal numbers (1, 1+7, 1+7+19, 1+7+19+37, ...) gives cube numbers.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Two consecutive triangular dot arrays fit together along their hypotenuse to form an n × n square; concentric hexagonal layers (1, 7, 19, 37, ...) match the visible outer shell layers added when building 1³, 2³, 3³, 4³ cubes', true],
                    ['Two triangular arrays form a cube; hexagonal layers form a flat square', false],
                    ['Adding triangular numbers gives Powers of 2; adding hexagonal numbers gives Powers of 3', false],
                    ['The patterns only work up to the 3rd term', false],
                ],
                'solution' => "Step 1: Placing the (n−1)th triangular array next to the nth triangular array forms an n × n square grid of n² dots.\nStep 2: Adding a layer of 7, 19, 37, ... unit cubes on the three visible faces of an n × n × n cube builds the (n+1) × (n+1) × (n+1) cube, so cumulative sums of hexagonal numbers equal 1³, 2³, 3³, 4³, ...\nAnswer: Two consecutive triangular dot arrays fit together along their hypotenuse to form an n × n square; concentric hexagonal layers (1, 7, 19, 37, ...) match the visible outer shell layers added when building 1³, 2³, 3³, 4³ cubes",
            ],
            [
                'name' => '[Board S1] Q35. Write the next 3 terms and state the rule in words for each of these sequences from Table 1: (i) 1, 3, 6, 10, 15, 21, 28; (ii) 1, 2, 3, 5, 8, 13, 21; (iii) 1, 3, 9, 27, 81, 243, 729.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) 36, 45, 55 (add consecutive counting numbers); (ii) 34, 55, 89 (add previous two terms); (iii) 2187, 6561, 19683 (multiply by 3)', true],
                    ['(i) 35, 42, 49; (ii) 29, 37, 45; (iii) 1458, 2916, 5832', false],
                    ['(i) 36, 45, 55; (ii) 34, 55, 89; (iii) 1000, 2000, 3000', false],
                    ['(i) 36, 49, 64; (ii) 34, 55, 89; (iii) 2187, 6561, 19683', false],
                ],
                'solution' => "Step 1: Triangular numbers: 28+8=36, 36+9=45, 45+10=55.\nStep 2: Virahāṅka numbers: 13+21=34, 21+34=55, 34+55=89.\nStep 3: Powers of 3: 729×3=2187, 2187×3=6561, 6561×3=19683.\nAnswer: (i) 36, 45, 55 (add consecutive counting numbers); (ii) 34, 55, 89 (add previous two terms); (iii) 2187, 6561, 19683 (multiply by 3)",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => "[Board S1] Q36. Case Study 1 — Koch Snowflake Segments:\nIn the Koch Snowflake sequence, we start with an equilateral triangle (3 line segments). At each step, every line segment ‘—’ is replaced by a ‘speed bump’ of 4 smaller segments.\n(i) How many line segments are in the 1st, 2nd, 3rd, and 4th shapes?\n(ii) Write the sequence in terms of ‘3 times Powers of 4’.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 3, 12, 48, 192; (ii) 3, 3×4, 3×4×4, 3×4×4×4, ...', true],
                    ['(i) 3, 9, 27, 81; (ii) 3, 3×3, 3×3×3, ...', false],
                    ['(i) 3, 6, 12, 24; (ii) 3, 3×2, 3×2×2, ...', false],
                    ['(i) 4, 16, 64, 256; (ii) 4, 4×4, 4×4×4, ...', false],
                ],
                'solution' => "Step 1: Multiplying by 4 each step gives 3, 12, 48, 192.\nStep 2: Expressed as 3 times Powers of 4: 3, 3×4, 3×4×4, 3×4×4×4, ...\nAnswer: (i) 3, 12, 48, 192; (ii) 3, 3×4, 3×4×4, 3×4×4×4, ...",
            ],
            [
                'name' => "[Board S1] Q37. Case Study 2 — Complete Graphs & Handshakes:\nIn Table 3, Complete Graphs K2, K3, K4, K5, K6 connect every pair of vertices with a line segment.\n(i) How many line segments are in K2, K3, K4, K5, and K6?\n(ii) How many line segments will be in K7?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 1, 3, 6, 10, 15; (ii) 21 line segments', true],
                    ['(i) 2, 4, 6, 8, 10; (ii) 12 line segments', false],
                    ['(i) 1, 4, 9, 16, 25; (ii) 36 line segments', false],
                    ['(i) 1, 3, 6, 10, 15; (ii) 28 line segments', false],
                ],
                'solution' => "Step 1: K2 to K6 have 1, 3, 6, 10, 15 lines (Triangular numbers).\nStep 2: Adding a 7th vertex adds 6 new lines: 15 + 6 = 21.\nAnswer: (i) 1, 3, 6, 10, 15; (ii) 21 line segments",
            ],
            [
                'name' => "[Board S1] Q38. Case Study 3 — Mathematics in Nature & Technology:\nPatterns in mathematics appear in the motion of planets, genomes, weather, and everyday technology.\n(i) How did understanding patterns in the motion of stars, planets, and satellites help humankind?\n(ii) How has understanding patterns in genomes helped humanity?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Led to the theory of gravitation, satellites, and rockets to the Moon and Mars; (ii) Helped in diagnosing and curing diseases', true],
                    ['(i) Helped only in cooking; (ii) Helped only in building bicycles', false],
                    ['(i) Stopped planetary motion; (ii) Removed all weather patterns', false],
                    ['(i) Created regular polygons; (ii) Created clocks only', false],
                ],
                'solution' => "Step 1: Celestial motion patterns led to the theory of gravitation and space exploration (satellites, Moon/Mars rockets).\nStep 2: Genome patterns have helped diagnose and cure diseases.\nAnswer: (i) Led to the theory of gravitation, satellites, and rockets to the Moon and Mars; (ii) Helped in diagnosing and curing diseases",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Patterns in Mathematics, Board Set-1',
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
