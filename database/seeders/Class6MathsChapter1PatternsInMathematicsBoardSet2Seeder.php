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

class Class6MathsChapter1PatternsInMathematicsBoardSet2Seeder extends Seeder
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
                'name' => '[Board S2] Q1. Mathematics is often described as both an art and a science because:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Searching for patterns and explaining why they exist is both creative and logical', true],
                    ['It only involves painting triangles', false],
                    ['It has no rules or explanations', false],
                    ['It never uses numbers', false],
                ],
                'solution' => "Step 1: Discovering patterns and explaining why they exist combines creativity (art) and rigorous reasoning (science).\nAnswer: Searching for patterns and explaining why they exist is both creative and logical",
            ],
            [
                'name' => '[Board S2] Q2. Which sequence is formed by Odd numbers?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1, 3, 5, 7, 9, 11, 13, ...', true],
                    ['2, 4, 6, 8, 10, 12, ...', false],
                    ['1, 2, 3, 5, 8, 13, ...', false],
                    ['1, 3, 6, 10, 15, ...', false],
                ],
                'solution' => "Step 1: Odd numbers start at 1 and increase by 2 each time: 1, 3, 5, 7, 9, 11, 13, ...\nAnswer: 1, 3, 5, 7, 9, 11, 13, ...",
            ],
            [
                'name' => '[Board S2] Q3. What is the 7th even number in 2, 4, 6, 8, 10, 12, ___?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['14', true],
                    ['13', false],
                    ['16', false],
                    ['12', false],
                ],
                'solution' => "Step 1: 7 × 2 = 14.\nAnswer: 14",
            ],
            [
                'name' => '[Board S2] Q4. What is the 4th triangular number?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10', true],
                    ['6', false],
                    ['15', false],
                    ['16', false],
                ],
                'solution' => "Step 1: 1 + 2 + 3 + 4 = 10.\nAnswer: 10",
            ],
            [
                'name' => '[Board S2] Q5. What is the 7th square number?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['49', true],
                    ['36', false],
                    ['64', false],
                    ['28', false],
                ],
                'solution' => "Step 1: 7² = 49.\nAnswer: 49",
            ],
            [
                'name' => '[Board S2] Q6. What is the 6th cube number?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['216', true],
                    ['125', false],
                    ['36', false],
                    ['343', false],
                ],
                'solution' => "Step 1: 6³ = 6 × 6 × 6 = 216.\nAnswer: 216",
            ],
            [
                'name' => '[Board S2] Q7. In the Powers of 2 sequence (1, 2, 4, 8, 16, ...), what is the 6th term?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['32', true],
                    ['16', false],
                    ['64', false],
                    ['12', false],
                ],
                'solution' => "Step 1: 1, 2, 4, 8, 16, 32 → the 6th term is 32.\nAnswer: 32",
            ],
            [
                'name' => '[Board S2] Q8. What is the 4th term in the Powers of 3 sequence: 1, 3, 9, ___?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['27', true],
                    ['18', false],
                    ['81', false],
                    ['12', false],
                ],
                'solution' => "Step 1: 9 × 3 = 27.\nAnswer: 27",
            ],
            [
                'name' => '[Board S2] Q9. In the Virahāṅka-Fibonacci sequence 1, 2, 3, 5, 8, 13, 21, 34, 55, what is the next term?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['89', true],
                    ['76', false],
                    ['88', false],
                    ['90', false],
                ],
                'solution' => "Step 1: 34 + 55 = 89.\nAnswer: 89",
            ],
            [
                'name' => '[Board S2] Q10. What is 1 + 3 + 5 + 7 + 9 + 11?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['36', true],
                    ['25', false],
                    ['49', false],
                    ['30', false],
                ],
                'solution' => "Step 1: Sum of the first 6 odd numbers = 6² = 36.\nAnswer: 36",
            ],
            [
                'name' => '[Board S2] Q11. What is 1 + 2 + 3 + 4 + 5 + 6 + 5 + 4 + 3 + 2 + 1?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['36', true],
                    ['25', false],
                    ['42', false],
                    ['30', false],
                ],
                'solution' => "Step 1: Adding counting numbers up to 6 and back down to 1 gives 6² = 36.\nAnswer: 36",
            ],
            [
                'name' => '[Board S2] Q12. What is the value of 1 + 2 + 4 + 8 + 16 + 1?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['32', true],
                    ['31', false],
                    ['16', false],
                    ['64', false],
                ],
                'solution' => "Step 1: 1 + 2 + 4 + 8 + 16 = 31; 31 + 1 = 32.\nAnswer: 32",
            ],
            [
                'name' => '[Board S2] Q13. What is (10 × 6) + 1 (where 10 is the 4th triangular number)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['61 (the 5th hexagonal number)', true],
                    ['37', false],
                    ['19', false],
                    ['91', false],
                ],
                'solution' => "Step 1: 60 + 1 = 61, which is the 5th hexagonal number (1, 7, 19, 37, 61).\nAnswer: 61 (the 5th hexagonal number)",
            ],
            [
                'name' => '[Board S2] Q14. A regular polygon with 7 sides is called a:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Heptagon', true],
                    ['Hexagon', false],
                    ['Octagon', false],
                    ['Nonagon', false],
                ],
                'solution' => "Step 1: A 7-sided polygon is called a heptagon.\nAnswer: Heptagon",
            ],
            [
                'name' => '[Board S2] Q15. A regular polygon with 9 sides is called a:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Nonagon', true],
                    ['Octagon', false],
                    ['Decagon', false],
                    ['Heptagon', false],
                ],
                'solution' => "Step 1: A 9-sided polygon is called a nonagon.\nAnswer: Nonagon",
            ],
            [
                'name' => '[Board S2] Q16. How many lines are in the Complete Graph K5?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10', true],
                    ['6', false],
                    ['15', false],
                    ['5', false],
                ],
                'solution' => "Step 1: K2=1, K3=3, K4=6, K5=10 lines.\nAnswer: 10",
            ],
            [
                'name' => '[Board S2] Q17. In the Koch Snowflake sequence, how many total line segments are in the 5th shape (after 4 replacements)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['768', true],
                    ['192', false],
                    ['256', false],
                    ['1024', false],
                ],
                'solution' => "Step 1: 3, 12, 48, 192, 768 (192 × 4 = 768).\nAnswer: 768",
            ],
            [
                'name' => '[Board S2] Q18. What is the 6th hexagonal number after 1, 7, 19, 37, 61, ___?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['91', true],
                    ['85', false],
                    ['97', false],
                    ['81', false],
                ],
                'solution' => "Step 1: (15 × 6) + 1 = 91 (or 61 + 30 = 91).\nAnswer: 91",
            ],
            [
                'name' => "[Board S2] Q19. Assertion (A): In the sequence of Complete Graphs K2, K3, K4, K5, ..., the number of lines forms the Triangular numbers sequence.\nReason (R): Adding the nth vertex connects it to all (n − 1) previous vertices, adding (n − 1) new lines each time.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Total lines in Kₙ is 1 + 2 + ... + (n − 1), which is the (n − 1)th triangular number.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S2] Q20. Assertion (A): The number 36 can be represented as a square, but NOT as a triangle.\nReason (R): 36 = 6 × 6 and 36 = 1 + 2 + 3 + 4 + 5 + 6 + 7 + 8.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'solution' => "Step 1: A is false because 36 is BOTH a square number and a triangular number (as shown in R).\nAnswer: A is false, but R is true",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S2] Q21. Write the next three numbers in the Triangular numbers sequence: 1, 3, 6, 10, 15, 21, 28, ___, ___, ___.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['36, 45, 55', true],
                    ['35, 42, 49', false],
                    ['36, 44, 52', false],
                    ['34, 43, 53', false],
                ],
                'solution' => "Step 1: 28+8 = 36, 36+9 = 45, 45+10 = 55.\nAnswer: 36, 45, 55",
            ],
            [
                'name' => '[Board S2] Q22. Write the next three numbers in the Cubes sequence: 1, 8, 27, 64, 125, 216, ___, ___, ___.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['343, 512, 729', true],
                    ['256, 512, 1024', false],
                    ['343, 484, 625', false],
                    ['300, 400, 500', false],
                ],
                'solution' => "Step 1: 7³ = 343, 8³ = 512, 9³ = 729.\nAnswer: 343, 512, 729",
            ],
            [
                'name' => '[Board S2] Q23. Find the value of 1 + 2 + 3 + ... + 19 + 20 + 19 + ... + 3 + 2 + 1.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['400', true],
                    ['200', false],
                    ['420', false],
                    ['361', false],
                ],
                'solution' => "Step 1: Adding up to 20 and down to 1 gives 20² = 400.\nAnswer: 400",
            ],
            [
                'name' => '[Board S2] Q24. What is the 6th hexagonal number after 1, 7, 19, 37, 61, ___? Explain the difference pattern.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['91 (differences increase by 6 each time: +6, +12, +18, +24, +30)', true],
                    ['85 (add 24 again)', false],
                    ['97 (add 36)', false],
                    ['81 (next square number)', false],
                ],
                'solution' => "Step 1: Differences are 6, 12, 18, 24, so the next difference is 30: 61 + 30 = 91.\nAnswer: 91 (differences increase by 6 each time: +6, +12, +18, +24, +30)",
            ],
            [
                'name' => '[Board S2] Q25. Name the regular polygons with 3, 4, 5, 6, 8, and 10 sides.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Triangle, Square (Quadrilateral), Pentagon, Hexagon, Octagon, Decagon', true],
                    ['Triangle, Rectangle, Heptagon, Hexagon, Nonagon, Decagon', false],
                    ['Triangle, Square, Hexagon, Pentagon, Octagon, Nonagon', false],
                    ['Triangle, Square, Pentagon, Heptagon, Octagon, Decagon', false],
                ],
                'solution' => "Step 1: 3: Triangle, 4: Quadrilateral (Square), 5: Pentagon, 6: Hexagon, 8: Octagon, 10: Decagon.\nAnswer: Triangle, Square (Quadrilateral), Pentagon, Hexagon, Octagon, Decagon",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S2] Q26. Show how to visualise Powers of 2 (1, 2, 4, 8, 16) geometrically using dots, line segments, squares, and cubes.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1: a single dot; 2: a line segment (2 endpoints); 4: a square (4 vertices); 8: a cube (8 vertices); 16: two connected cubes (16 vertices)', true],
                    ['1: a circle; 2: a triangle; 4: a pentagon; 8: an octagon', false],
                    ['1: 1 cube; 2: 2 cubes; 4: 4 cubes; 8: 8 cubes', false],
                    ['Powers of 2 cannot be visualised geometrically', false],
                ],
                'solution' => "Step 1: Starting from 1 dot (0D), each step duplicates the previous shape and connects corresponding vertices: segment (2), square (4), cube (8), hypercube projection (16).\nAnswer: 1: a single dot; 2: a line segment (2 endpoints); 4: a square (4 vertices); 8: a cube (8 vertices); 16: two connected cubes (16 vertices)",
            ],
            [
                'name' => '[Board S2] Q27. How can you visualise Powers of 3 (1, 3, 9, 27) pictorially?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1: 1 dot; 3: a triangle (3 vertices); 9: 3 connected triangles (9 vertices); 27: 3 copies of the 9-vertex shape connected (27 vertices)', true],
                    ['1: 1 dot; 3: 3 squares; 9: 9 cubes', false],
                    ['1: 1 circle; 3: 3 circles; 9: 9 circles', false],
                    ['Powers of 3 form only straight lines', false],
                ],
                'solution' => "Step 1: Start with 1 dot; tripling into a triangle gives 3 vertices; tripling and connecting 3 triangles gives 9 vertices; tripling that gives 27 vertices.\nAnswer: 1: 1 dot; 3: a triangle (3 vertices); 9: 3 connected triangles (9 vertices); 27: 3 copies of the 9-vertex shape connected (27 vertices)",
            ],
            [
                'name' => '[Board S2] Q28. Verify the relation between triangular numbers and squares for the first 4 pairs: 1+3, 3+6, 6+10, 10+15.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1+3 = 4 (2²), 3+6 = 9 (3²), 6+10 = 16 (4²), 10+15 = 25 (5²) — consecutive triangular numbers sum to square numbers', true],
                    ['1+3 = 4, 3+6 = 9, 6+10 = 16, 10+15 = 24', false],
                    ['Consecutive triangular numbers sum to cube numbers', false],
                    ['Consecutive triangular numbers sum to prime numbers', false],
                ],
                'solution' => "Step 1: 1+3 = 4 = 2²; 3+6 = 9 = 3²; 6+10 = 16 = 4²; 10+15 = 25 = 5².\nAnswer: 1+3 = 4 (2²), 3+6 = 9 (3²), 6+10 = 16 (4²), 10+15 = 25 (5²) — consecutive triangular numbers sum to square numbers",
            ],
            [
                'name' => '[Board S2] Q29. Verify the relation between hexagonal numbers and cubes for: 1, 1+7, 1+7+19, 1+7+19+37.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1 = 1³, 1+7 = 8 = 2³, 1+7+19 = 27 = 3³, 1+7+19+37 = 64 = 4³ — cumulative sums of hexagonal numbers give cube numbers', true],
                    ['1, 8, 27, 64 are square numbers', false],
                    ['1+7 = 8, 1+7+19 = 26, 1+7+19+37 = 63', false],
                    ['Cumulative sums of hexagonal numbers give triangular numbers', false],
                ],
                'solution' => "Step 1: 1 = 1³, 1+7 = 8 = 2³, 8+19 = 27 = 3³, 27+37 = 64 = 4³.\nAnswer: 1 = 1³, 1+7 = 8 = 2³, 1+7+19 = 27 = 3³, 1+7+19+37 = 64 = 4³ — cumulative sums of hexagonal numbers give cube numbers",
            ],
            [
                'name' => '[Board S2] Q30. Count the number of little squares in the first 5 shapes of Stacked Squares and explain why they match the sequence of Squares.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1, 4, 9, 16, 25; each shape is a k × k square grid of unit squares', true],
                    ['1, 3, 6, 10, 15; each shape is a triangle', false],
                    ['2, 4, 6, 8, 10; each shape adds 2 squares', false],
                    ['1, 8, 27, 64, 125; each shape is a 3D cube', false],
                ],
                'solution' => "Step 1: The 1st to 5th stacked squares are 1×1, 2×2, 3×3, 4×4, 5×5 grids containing 1, 4, 9, 16, 25 unit squares.\nAnswer: 1, 4, 9, 16, 25; each shape is a k × k square grid of unit squares",
            ],
            [
                'name' => '[Board S2] Q31. In the Koch Snowflake sequence, write the first 5 terms of the number of line segments both as numbers and as ‘3 times Powers of 4’.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Numbers: 3, 12, 48, 192, 768; As 3 × Powers of 4: 3, 3×4, 3×4×4, 3×4×4×4, 3×4×4×4×4', true],
                    ['Numbers: 3, 9, 27, 81, 243; As 3 × Powers of 3', false],
                    ['Numbers: 3, 6, 12, 24, 48; As 3 × Powers of 2', false],
                    ['Numbers: 1, 4, 16, 64, 256; As Powers of 4', false],
                ],
                'solution' => "Step 1: Each segment is replaced by 4 segments, multiplying the count by 4 at each step.\nStep 2: 3, 12 (3×4), 48 (3×4²), 192 (3×4³), 768 (3×4⁴).\nAnswer: Numbers: 3, 12, 48, 192, 768; As 3 × Powers of 4: 3, 3×4, 3×4×4, 3×4×4×4, 3×4×4×4×4",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S2] Q32. List all 10 number sequences in Table 1 along with their names and the next two terms after the last shown term.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['All 1’s (1,1); Counting (8,9); Odd (15,17); Even (16,18); Triangular (36,45); Squares (64,81); Cubes (343,512); Virahāṅka (34,55); Powers of 2 (128,256); Powers of 3 (2187,6561)', true],
                    ['Triangular (35,42); Squares (60,75); Cubes (300,400); Virahāṅka (33,54)', false],
                    ['Powers of 2 (100,200); Powers of 3 (1000,3000)', false],
                    ['Odd (14,16); Even (15,17); Triangular (36,49)', false],
                ],
                'solution' => "Step 1: All 1’s: 1, 1. Counting: 8, 9. Odd: 15, 17. Even: 16, 18. Triangular: 36, 45. Squares: 64, 81. Cubes: 343, 512. Virahāṅka: 34, 55. Powers of 2: 128, 256. Powers of 3: 2187, 6561.\nAnswer: All 1’s (1,1); Counting (8,9); Odd (15,17); Even (16,18); Triangular (36,45); Squares (64,81); Cubes (343,512); Virahāṅka (34,55); Powers of 2 (128,256); Powers of 3 (2187,6561)",
            ],
            [
                'name' => '[Board S2] Q33. Explain why adding counting numbers up and down (1, 1+2+1, 1+2+3+2+1, ...) gives square numbers, and use this pattern to find: (i) 1+2+...+15+...+2+1 and (ii) 1+2+...+50+...+2+1.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['A tilted n × n square grid has diagonal slices of 1, 2, ..., n, ..., 2, 1 dots; (i) 15² = 225; (ii) 50² = 2,500', true],
                    ['(i) 150; (ii) 1,250', false],
                    ['(i) 255; (ii) 2,550', false],
                    ['(i) 120; (ii) 1,275', false],
                ],
                'solution' => "Step 1: Arranging dots in a diamond/tilted n × n grid shows columns of 1, 2, ..., n, ..., 2, 1 dots, totalling n².\nStep 2: (i) n = 15 ⇒ 15² = 225.\nStep 3: (ii) n = 50 ⇒ 50² = 2,500.\nAnswer: A tilted n × n square grid has diagonal slices of 1, 2, ..., n, ..., 2, 1 dots; (i) 15² = 225; (ii) 50² = 2,500",
            ],
            [
                'name' => '[Board S2] Q34. Explain the relationship between Stacked Triangles (Table 3) and odd/square numbers by counting the triangles in each row of the first 4 shapes.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Shape 1: 1 = 1; Shape 2: 1+3 = 4; Shape 3: 1+3+5 = 9; Shape 4: 1+3+5+7 = 16 — each new bottom row adds the next odd number of triangles, giving Square numbers', true],
                    ['Shape 1: 1; Shape 2: 2; Shape 3: 3; Shape 4: 4 — Counting numbers', false],
                    ['Shape 1: 1; Shape 2: 3; Shape 3: 6; Shape 4: 10 — Triangular numbers', false],
                    ['Shape 1: 1; Shape 2: 8; Shape 3: 27; Shape 4: 64 — Cube numbers', false],
                ],
                'solution' => "Step 1: Row 1 has 1 triangle, Row 2 has 3 triangles, Row 3 has 5 triangles, Row 4 has 7 triangles.\nStep 2: Total triangles in Shape n = 1 + 3 + 5 + ... + (2n−1) = n² (Square numbers).\nAnswer: Shape 1: 1 = 1; Shape 2: 1+3 = 4; Shape 3: 1+3+5 = 9; Shape 4: 1+3+5+7 = 16 — each new bottom row adds the next odd number of triangles, giving Square numbers",
            ],
            [
                'name' => '[Board S2] Q35. Explain how mathematics helps in everyday life and how discovering patterns has propelled humanity forward (giving at least 3 concrete examples from Section 1.1).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Everyday: shopping, cooking, calculating speed/area; Propelled humanity: gravitation theory (satellites, Moon/Mars rockets), genome patterns (diagnosing/curing diseases), and building bridges/computers/clocks', true],
                    ['Mathematics is used only in school exams and nowhere else', false],
                    ['Mathematics only studies 2D polygons', false],
                    ['Patterns in nature cannot be used in science or medicine', false],
                ],
                'solution' => "Step 1: Everyday uses: shopping bills, cooking proportions, speed/area calculations, games.\nStep 2: Scientific breakthroughs: planetary motion patterns → gravitation & spaceflight; genome patterns → disease diagnosis/cure; engineering → bridges, computers, planes, clocks.\nAnswer: Everyday: shopping, cooking, calculating speed/area; Propelled humanity: gravitation theory (satellites, Moon/Mars rockets), genome patterns (diagnosing/curing diseases), and building bridges/computers/clocks",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => "[Board S2] Q36. Case Study 1 — Hexagonal Numbers & Cubes:\nA student arranges red dots in concentric hexagonal rings: 1, 7, 19, 37.\n(i) How many dots are in the 5th hexagonal number?\n(ii) What do you get when you add the first 4 hexagonal numbers: 1 + 7 + 19 + 37?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 61 dots; (ii) 64 (which is 4³)', true],
                    ['(i) 55 dots; (ii) 60', false],
                    ['(i) 61 dots; (ii) 36 (which is 6²)', false],
                    ['(i) 49 dots; (ii) 64', false],
                ],
                'solution' => "Step 1: 37 + 24 = 61 dots.\nStep 2: 1 + 7 + 19 + 37 = 64 = 4³.\nAnswer: (i) 61 dots; (ii) 64 (which is 4³)",
            ],
            [
                'name' => "[Board S2] Q37. Case Study 2 — Number 36 in Two Contexts:\nThe textbook notes that 36 is both a triangular number and a square number.\n(i) Write 36 as a sum of consecutive counting numbers starting from 1.\n(ii) Write 36 as a sum of consecutive odd numbers starting from 1.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 1 + 2 + 3 + 4 + 5 + 6 + 7 + 8 = 36; (ii) 1 + 3 + 5 + 7 + 9 + 11 = 36', true],
                    ['(i) 1 + 2 + 3 + 4 + 5 + 6 = 36; (ii) 1 + 3 + 5 + 7 + 9 = 36', false],
                    ['(i) 1 + 2 + 3 + 4 + 5 + 6 + 7 = 36; (ii) 2 + 4 + 6 + 8 + 16 = 36', false],
                    ['(i) 6 × 6 = 36; (ii) 3 × 12 = 36', false],
                ],
                'solution' => "Step 1: Triangular: 1+2+3+4+5+6+7+8 = 36 (8th triangular number).\nStep 2: Square (odd sum): 1+3+5+7+9+11 = 36 (6²).\nAnswer: (i) 1 + 2 + 3 + 4 + 5 + 6 + 7 + 8 = 36; (ii) 1 + 3 + 5 + 7 + 9 + 11 = 36",
            ],
            [
                'name' => "[Board S2] Q38. Case Study 3 — Powers of 2 Cumulative Sums:\nA student computes cumulative sums of Powers of 2 starting from 1: S₁ = 1, S₂ = 1 + 2, S₃ = 1 + 2 + 4, S₄ = 1 + 2 + 4 + 8.\n(i) Evaluate S₁, S₂, S₃, S₄.\n(ii) What pattern appears when you add 1 to each of S₁, S₂, S₃, S₄?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 1, 3, 7, 15; (ii) 2, 4, 8, 16 (the next Power of 2)', true],
                    ['(i) 1, 3, 6, 10; (ii) 2, 4, 7, 11', false],
                    ['(i) 1, 4, 9, 16; (ii) 2, 5, 10, 17', false],
                    ['(i) 2, 4, 8, 16; (ii) 3, 5, 9, 17', false],
                ],
                'solution' => "Step 1: S₁ = 1, S₂ = 3, S₃ = 7, S₄ = 15.\nStep 2: Adding 1 gives 2, 4, 8, 16 (Powers of 2).\nAnswer: (i) 1, 3, 7, 15; (ii) 2, 4, 8, 16 (the next Power of 2)",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Patterns in Mathematics, Board Set-2',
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
