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

class Class6MathsChapter1PatternsInMathematicsBoardSet3Seeder extends Seeder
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
                'name' => '[Board S3] Q1. Which branch of mathematics primarily studies patterns in whole numbers?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Number theory', true],
                    ['Geometry', false],
                    ['Mensuration', false],
                    ['Probability', false],
                ],
                'solution' => "Step 1: Studying whole-number sequences and relationships is called number theory.\nAnswer: Number theory",
            ],
            [
                'name' => '[Board S3] Q2. What is the 7th term in the sequence of Counting numbers (1, 2, 3, ...)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7', true],
                    ['6', false],
                    ['8', false],
                    ['14', false],
                ],
                'solution' => "Step 1: Counting numbers are 1, 2, 3, 4, 5, 6, 7, ...\nAnswer: 7",
            ],
            [
                'name' => '[Board S3] Q3. What is the 6th odd number in the sequence 1, 3, 5, 7, 9, ...?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['11', true],
                    ['9', false],
                    ['13', false],
                    ['12', false],
                ],
                'solution' => "Step 1: The first six odd numbers are 1, 3, 5, 7, 9, 11.\nAnswer: 11",
            ],
            [
                'name' => '[Board S3] Q4. What is the 6th even number in the sequence 2, 4, 6, 8, 10, ...?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12', true],
                    ['10', false],
                    ['14', false],
                    ['11', false],
                ],
                'solution' => "Step 1: The first six even numbers are 2, 4, 6, 8, 10, 12.\nAnswer: 12",
            ],
            [
                'name' => '[Board S3] Q5. Which number is the 5th Triangular number (1, 3, 6, 10, ...)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['15', true],
                    ['14', false],
                    ['21', false],
                    ['12', false],
                ],
                'solution' => "Step 1: 1 + 2 + 3 + 4 + 5 = 15.\nAnswer: 15",
            ],
            [
                'name' => '[Board S3] Q6. Which number is the 7th Square number (1, 4, 9, 16, 25, 36, ...)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['49', true],
                    ['42', false],
                    ['64', false],
                    ['36', false],
                ],
                'solution' => "Step 1: 7 × 7 = 49.\nAnswer: 49",
            ],
            [
                'name' => '[Board S3] Q7. What is the 5th Cube number (1, 8, 27, 64, ...)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['125', true],
                    ['100', false],
                    ['216', false],
                    ['81', false],
                ],
                'solution' => "Step 1: 5 × 5 × 5 = 125.\nAnswer: 125",
            ],
            [
                'name' => '[Board S3] Q8. In the Virahāṅka sequence 1, 2, 3, 5, 8, 13, 21, ..., what is the next term after 21?',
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
                'name' => '[Board S3] Q9. What is the next term in Powers of 2: 1, 2, 4, 8, 16, 32, ...?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['64', true],
                    ['48', false],
                    ['56', false],
                    ['128', false],
                ],
                'solution' => "Step 1: 32 × 2 = 64.\nAnswer: 64",
            ],
            [
                'name' => '[Board S3] Q10. What is the 5th term in Powers of 3: 1, 3, 9, 27, ...?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['81', true],
                    ['54', false],
                    ['90', false],
                    ['243', false],
                ],
                'solution' => "Step 1: 27 × 3 = 81.\nAnswer: 81",
            ],
            [
                'name' => '[Board S3] Q11. Which number in Table 2 is simultaneously a Triangular number and a Square number?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['36', true],
                    ['25', false],
                    ['15', false],
                    ['28', false],
                ],
                'solution' => "Step 1: 36 = 1+2+...+8 (8th triangular) and 36 = 6 × 6 (6th square).\nAnswer: 36",
            ],
            [
                'name' => '[Board S3] Q12. What is the 4th Hexagonal number in the sequence 1, 7, 19, ...?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['37', true],
                    ['27', false],
                    ['31', false],
                    ['61', false],
                ],
                'solution' => "Step 1: Differences are +6, +12, +18, so 19 + 18 = 37.\nAnswer: 37",
            ],
            [
                'name' => '[Board S3] Q13. What is the sum of the first 9 odd numbers (1 + 3 + 5 + ... + 17)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['81', true],
                    ['64', false],
                    ['100', false],
                    ['72', false],
                ],
                'solution' => "Step 1: Sum of the first n odd numbers is n² = 9² = 81.\nAnswer: 81",
            ],
            [
                'name' => '[Board S3] Q14. What is the value of 1 + 2 + 3 + 4 + 5 + 4 + 3 + 2 + 1?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['25', true],
                    ['20', false],
                    ['30', false],
                    ['36', false],
                ],
                'solution' => "Step 1: Adding counting numbers up to 5 and back down gives 5² = 25.\nAnswer: 25",
            ],
            [
                'name' => '[Board S3] Q15. Adding consecutive Triangular numbers 10 + 15 gives which Square number?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['25', true],
                    ['21', false],
                    ['36', false],
                    ['16', false],
                ],
                'solution' => "Step 1: 10 + 15 = 25 = 5².\nAnswer: 25",
            ],
            [
                'name' => '[Board S3] Q16. A regular hexagon has how many equal sides and equal angles?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6 equal sides and 6 equal angles', true],
                    ['5 equal sides and 5 equal angles', false],
                    ['7 equal sides and 7 equal angles', false],
                    ['8 equal sides and 8 equal angles', false],
                ],
                'solution' => "Step 1: A hexagon has 6 sides and 6 corners; being regular means all 6 sides and 6 angles are equal.\nAnswer: 6 equal sides and 6 equal angles",
            ],
            [
                'name' => '[Board S3] Q17. In Complete Graphs K2, K3, K4, K5, K6, how many lines are there in K5?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10', true],
                    ['6', false],
                    ['15', false],
                    ['5', false],
                ],
                'solution' => "Step 1: K2=1, K3=3, K4=6, K5=10 (Triangular numbers).\nAnswer: 10",
            ],
            [
                'name' => '[Board S3] Q18. In the Koch Snowflake sequence, how many line segments are in the 4th shape (after 3 replacements from a triangle)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['192', true],
                    ['48', false],
                    ['64', false],
                    ['768', false],
                ],
                'solution' => "Step 1: Segments multiply by 4 each step: 3, 12, 48, 192.\nAnswer: 192",
            ],
            [
                'name' => "[Board S3] Q19. Assertion (A): Adding 1 + 7 + 19 gives 27, which is a cube number.\nReason (R): Adding cumulative Hexagonal numbers starting from 1 always yields Cube numbers.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', true],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', false],
                ],
                'solution' => "Step 1: 1 = 1³, 1+7 = 8 = 2³, 1+7+19 = 27 = 3³.\nAnswer: (a) Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S3] Q20. Assertion (A): A triangle with 3 equal sides but unequal angles is called a regular polygon.\nReason (R): A regular polygon must have all sides equal in length and all angles equal in measure.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', false],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', true],
                ],
                'solution' => "Step 1: A regular polygon requires both equal sides and equal angles (A is false, R is true).\nAnswer: (d) A is false, but R is true",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S3] Q21. Write the first six terms of the sequence "All 1\'s" and explain what happens when you take its cumulative sums.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['All 1\'s: 1, 1, 1, 1, 1, 1; cumulative sums give Counting numbers 1, 2, 3, 4, 5, 6', true],
                    ['All 1\'s: 1, 2, 3, 4, 5, 6; cumulative sums give Square numbers', false],
                    ['All 1\'s: 1, 1, 1, 1, 1, 1; cumulative sums give Powers of 2', false],
                    ['All 1\'s: 2, 2, 2, 2, 2, 2; cumulative sums give Odd numbers', false],
                ],
                'solution' => "Step 1: All 1's is 1, 1, 1, 1, 1, 1.\nStep 2: Adding them cumulatively gives 1, 1+1=2, 1+1+1=3, ... (Counting numbers).\nAnswer: All 1's: 1, 1, 1, 1, 1, 1; cumulative sums give Counting numbers 1, 2, 3, 4, 5, 6",
            ],
            [
                'name' => '[Board S3] Q22. Find the next two terms in the sequence: 1, 3, 9, 27, __, __ and name the sequence.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['81, 243; Powers of 3', true],
                    ['54, 108; Powers of 2', false],
                    ['36, 49; Square numbers', false],
                    ['64, 125; Cube numbers', false],
                ],
                'solution' => "Step 1: Multiply each term by 3: 27 × 3 = 81, 81 × 3 = 243.\nAnswer: 81, 243; Powers of 3",
            ],
            [
                'name' => '[Board S3] Q23. Calculate 1 + 3 + 5 + 7 + 9 + 11 + 13 without adding term by term, stating the pattern used.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['49, because the sum of the first 7 odd numbers is 7² = 49', true],
                    ['36, because the sum of the first 6 odd numbers is 6² = 36', false],
                    ['64, because 8² = 64', false],
                    ['42, because 6 × 7 = 42', false],
                ],
                'solution' => "Step 1: There are 7 odd numbers from 1 to 13.\nStep 2: Sum of first n odd numbers = n² = 7² = 49.\nAnswer: 49, because the sum of the first 7 odd numbers is 7² = 49",
            ],
            [
                'name' => '[Board S3] Q24. Name the first four Regular Polygons in order of increasing number of sides.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Triangle (3), Quadrilateral/Square (4), Pentagon (5), Hexagon (6)', true],
                    ['Square (4), Pentagon (5), Hexagon (6), Heptagon (7)', false],
                    ['Circle (0), Triangle (3), Square (4), Pentagon (5)', false],
                    ['Pentagon (5), Hexagon (6), Heptagon (7), Octagon (8)', false],
                ],
                'solution' => "Step 1: Regular polygons start at 3 sides: Triangle, Square, Pentagon, Hexagon.\nAnswer: Triangle (3), Quadrilateral/Square (4), Pentagon (5), Hexagon (6)",
            ],
            [
                'name' => '[Board S3] Q25. Explain how adding Powers of 2 (1 + 2 + 4 + 8 + ...) relates to the next Power of 2.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Adding 1 to each cumulative sum of Powers of 2 gives the next Power of 2 (e.g., 1+2+4 = 7, and 7+1 = 8)', true],
                    ['Subtracting 1 from each sum gives the next Square number', false],
                    ['Multiplying each sum by 3 gives a Cube number', false],
                    ['The cumulative sums are always Odd numbers with no relation to Powers of 2', false],
                ],
                'solution' => "Step 1: 1 = 2−1, 1+2 = 3 = 4−1, 1+2+4 = 7 = 8−1, 1+2+4+8 = 15 = 16−1.\nAnswer: Adding 1 to each cumulative sum of Powers of 2 gives the next Power of 2 (e.g., 1+2+4 = 7, and 7+1 = 8)",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S3] Q26. Show how the Triangular numbers 1, 3, 6, 10, 15 are formed by adding Counting numbers, and find the 7th Triangular number.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1, 1+2=3, 1+2+3=6, 1+2+3+4=10, 1+2+3+4+5=15; 7th Triangular number = 28', true],
                    ['1, 1+3=4, 1+3+5=9, 1+3+5+7=16; 7th Triangular number = 49', false],
                    ['1, 2, 4, 8, 16; 7th Triangular number = 64', false],
                    ['1, 1+2=3, 1+2+3=6, 1+2+3+4=10, 1+2+3+4+5=15; 7th Triangular number = 21', false],
                ],
                'solution' => "Step 1: Triangular numbers are partial sums of counting numbers: 1, 3, 6, 10, 15, 21, 28.\nStep 2: 7th Triangular number = 1+2+3+4+5+6+7 = 28.\nAnswer: 1, 1+2=3, 1+2+3=6, 1+2+3+4=10, 1+2+3+4+5=15; 7th Triangular number = 28",
            ],
            [
                'name' => '[Board S3] Q27. Verify for the first four pairs of consecutive Triangular numbers that adding any two consecutive Triangular numbers produces a Square number.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1+3=4 (2²), 3+6=9 (3²), 6+10=16 (4²), 10+15=25 (5²)', true],
                    ['1+2=3, 2+3=5, 3+5=8, 5+8=13', false],
                    ['1+4=5, 4+9=13, 9+16=25, 16+25=41', false],
                    ['1+3=4, 3+5=8, 5+7=12, 7+9=16', false],
                ],
                'solution' => "Step 1: Triangular numbers are 1, 3, 6, 10, 15.\nStep 2: 1+3=4=2², 3+6=9=3², 6+10=16=4², 10+15=25=5².\nAnswer: 1+3=4 (2²), 3+6=9 (3²), 6+10=16 (4²), 10+15=25 (5²)",
            ],
            [
                'name' => '[Board S3] Q28. Describe the dot-grid partition that explains why 1 + 2 + 3 + 4 + 3 + 2 + 1 = 4².',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['A 4×4 square grid of 16 dots split along diagonal rows contains 1, 2, 3, 4, 3, 2, 1 dots', true],
                    ['A 4×4 grid split into four L-shapes contains 1, 3, 5, 7 dots', false],
                    ['A triangle of 10 dots combined with 6 dots makes 16', false],
                    ['Two rectangles of 8 dots each give 16', false],
                ],
                'solution' => "Step 1: Arrange 16 dots in a tilted 4×4 square grid.\nStep 2: Counting dots row-by-row from top corner to bottom corner gives 1+2+3+4+3+2+1 = 4².\nAnswer: A 4×4 square grid of 16 dots split along diagonal rows contains 1, 2, 3, 4, 3, 2, 1 dots",
            ],
            [
                'name' => '[Board S3] Q29. Explain how Hexagonal numbers (1, 7, 19, 37, 61, ...) are obtained by multiplying Triangular numbers by 6 and adding 1.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1; 1×6+1=7; 3×6+1=19; 6×6+1=37; 10×6+1=61', true],
                    ['1×6=6; 3×6=18; 6×6=36; 10×6=60', false],
                    ['1×2+1=3; 3×2+1=7; 6×2+1=13; 10×2+1=21', false],
                    ['1×4+1=5; 3×4+1=13; 6×4+1=25; 10×4+1=41', false],
                ],
                'solution' => "Step 1: Multiply triangular numbers 1, 3, 6, 10 by 6 and add 1: 7, 19, 37, 61 (preceded by 0×6+1 = 1).\nAnswer: 1; 1×6+1=7; 3×6+1=19; 6×6+1=37; 10×6+1=61",
            ],
            [
                'name' => '[Board S3] Q30. In Stacked Triangles (1, 4, 9, 16, 25 small triangles), explain why the counts follow the Square numbers.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Each new bottom row adds the next odd number of small triangles (1, +3, +5, +7, +9), giving 1, 4, 9, 16, 25', true],
                    ['Each row doubles the previous number of triangles', false],
                    ['Each row adds 2 triangles only', false],
                    ['Each new row adds a cube number of triangles', false],
                ],
                'solution' => "Step 1: Row counts from top to bottom are 1, then +3 (4), +5 (9), +7 (16), +9 (25).\nStep 2: Sum of consecutive odd numbers yields squares.\nAnswer: Each new bottom row adds the next odd number of small triangles (1, +3, +5, +7, +9), giving 1, 4, 9, 16, 25",
            ],
            [
                'name' => '[Board S3] Q31. What happens to the number of line segments in each step of the Koch Snowflake, and how does it relate to Powers of 4?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Each segment is replaced by 4 segments, so counts are 3, 12, 48, 192, 768 — equal to 3 × Powers of 4', true],
                    ['Each segment is replaced by 2 segments, giving 3 × Powers of 2', false],
                    ['Each segment is replaced by 3 segments, giving 3 × Powers of 3', false],
                    ['The number of segments stays constant at 3', false],
                ],
                'solution' => "Step 1: Starting with 3 segments (triangle), each segment becomes 4 segments per step: 3×1, 3×4, 3×16, 3×64, 3×256.\nAnswer: Each segment is replaced by 4 segments, so counts are 3, 12, 48, 192, 768 — equal to 3 × Powers of 4",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S3] Q32. Write the first 7 terms of each of these five sequences from Table 1: (a) Counting numbers, (b) Odd numbers, (c) Triangular numbers, (d) Square numbers, (e) Cube numbers.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 1..7; (b) 1,3,5,7,9,11,13; (c) 1,3,6,10,15,21,28; (d) 1,4,9,16,25,36,49; (e) 1,8,27,64,125,216,343', true],
                    ['(a) 1..7; (b) 2,4,6,8,10,12,14; (c) 1,3,6,10,15,21,28; (d) 1,4,9,16,25,36,49; (e) 1,2,4,8,16,32,64', false],
                    ['(a) 0..6; (b) 1,3,5,7,9,11,13; (c) 1,7,19,37,61,91,127; (d) 1,4,9,16,25,36,49; (e) 1,8,27,64,125,216,343', false],
                    ['(a) 1..7; (b) 1,3,5,7,9,11,13; (c) 1,2,3,5,8,13,21; (d) 1,4,9,16,25,36,49; (e) 1,3,9,27,81,243,729', false],
                ],
                'solution' => "Step 1: List the first 7 terms for each sequence accurately.\nAnswer: (a) 1..7; (b) 1,3,5,7,9,11,13; (c) 1,3,6,10,15,21,28; (d) 1,4,9,16,25,36,49; (e) 1,8,27,64,125,216,343",
            ],
            [
                'name' => '[Board S3] Q33. Explain both pictorial methods for Square numbers: (a) adding odd numbers via L-shaped dot layers, and (b) adding counting numbers up and down via tilted square dot grids.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) L-shaped layers add 1, 3, 5, 7, ... dots to build 1×1, 2×2, 3×3, 4×4 squares; (b) Tilted n×n grids split diagonally into 1+2+...+n+...+2+1', true],
                    ['(a) Hexagonal rings add 6 dots each; (b) Complete graphs connect vertices with lines', false],
                    ['(a) Triangles double in size; (b) Cubes stack in 3D layers only', false],
                    ['(a) Even layers add 2, 4, 6 dots; (b) Virahāṅka sums add two previous terms', false],
                ],
                'solution' => "Step 1: Method (a) wraps L-shaped layers of 1, 3, 5, 7, ... dots around a corner to form n×n squares.\nStep 2: Method (b) views an n×n grid diagonally as 1 + 2 + ... + n + ... + 2 + 1 = n².\nAnswer: (a) L-shaped layers add 1, 3, 5, 7, ... dots to build 1×1, 2×2, 3×3, 4×4 squares; (b) Tilted n×n grids split diagonally into 1+2+...+n+...+2+1",
            ],
            [
                'name' => '[Board S3] Q34. Explain the relationship between Hexagonal numbers (1, 7, 19, 37, 61, ...) and Cube numbers (1, 8, 27, 64, 125, ...), verifying the first 5 cumulative sums.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['1 = 1³; 1+7 = 8 = 2³; 1+7+19 = 27 = 3³; 1+7+19+37 = 64 = 4³; 1+7+19+37+61 = 125 = 5³', true],
                    ['1 = 1²; 1+7 = 8; 1+7+19 = 27; 1+7+19+37 = 64 = 8²; 1+7+19+37+61 = 125', false],
                    ['1+6 = 7; 7+12 = 19; 19+18 = 37; 37+24 = 61 (not related to cubes)', false],
                    ['1×7 = 7; 7×19 = 133; 19×37 = 703', false],
                ],
                'solution' => "Step 1: Hexagonal numbers are 1, 7, 19, 37, 61.\nStep 2: Their cumulative sums are 1=1³, 8=2³, 27=3³, 64=4³, 125=5³.\nAnswer: 1 = 1³; 1+7 = 8 = 2³; 1+7+19 = 27 = 3³; 1+7+19+37 = 64 = 4³; 1+7+19+37+61 = 125 = 5³",
            ],
            [
                'name' => '[Board S3] Q35. Explain how Complete Graphs (K2 to K6) generate Triangular numbers, and calculate the number of lines in K7 and K8.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Adding vertex k adds k−1 new lines (1, +2=3, +3=6, +4=10, +5=15); K7 = 21 lines, K8 = 28 lines', true],
                    ['Each vertex doubles the lines (1, 2, 4, 8, 16); K7 = 32 lines, K8 = 64 lines', false],
                    ['Lines equal vertices squared (4, 9, 16, 25, 36); K7 = 49, K8 = 64', false],
                    ['Adding vertex k adds k lines; K7 = 28, K8 = 36', false],
                ],
                'solution' => "Step 1: K2 has 1 line. Adding a 3rd vertex adds 2 lines (3); 4th adds 3 (6); 5th adds 4 (10); 6th adds 5 (15).\nStep 2: K7 = 15 + 6 = 21; K8 = 21 + 7 = 28.\nAnswer: Adding vertex k adds k−1 new lines (1, +2=3, +3=6, +4=10, +5=15); K7 = 21 lines, K8 = 28 lines",
            ],

            // Section E: 3 Case Study-Based Questions (4 marks each)
            [
                'name' => "[Board S3] Q36. Case Study 1 — All 1's to Odd Numbers:\nA student writes the sequence of All 1's: 1, 1, 1, 1, 1, ... and experiments with adding them up and down.\n(i) What sequence is formed by adding All 1's cumulatively (1, 1+1, 1+1+1, ...)?\n(ii) What sequence is formed by adding All 1's up and down (1, 1+1+1, 1+1+1+1+1, ...)?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Counting numbers (1, 2, 3, 4, ...); (ii) Odd numbers (1, 3, 5, 7, ...)', true],
                    ['(i) Even numbers; (ii) Square numbers', false],
                    ['(i) Triangular numbers; (ii) Cube numbers', false],
                    ['(i) Powers of 2; (ii) Virahāṅka numbers', false],
                ],
                'solution' => "Step 1: Cumulative sums of 1s give 1, 2, 3, 4, ... (Counting numbers).\nStep 2: Up-and-down sums of 1s give 1, 3, 5, 7, ... (Odd numbers).\nAnswer: (i) Counting numbers (1, 2, 3, 4, ...); (ii) Odd numbers (1, 3, 5, 7, ...)",
            ],
            [
                'name' => "[Board S3] Q37. Case Study 2 — Stacked Squares Pattern:\nIn Table 3, Stacked Squares are shown as 1×1, 2×2, 3×3, 4×4, and 5×5 grids of unit squares.\n(i) Write the number of unit squares in the first 5 Stacked Squares.\n(ii) How many unit squares are in the 8th Stacked Square?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 1, 4, 9, 16, 25; (ii) 64 unit squares', true],
                    ['(i) 1, 3, 6, 10, 15; (ii) 36 unit squares', false],
                    ['(i) 1, 8, 27, 64, 125; (ii) 512 unit squares', false],
                    ['(i) 4, 8, 12, 16, 20; (ii) 32 unit squares', false],
                ],
                'solution' => "Step 1: First 5 Stacked Squares have 1², 2², 3², 4², 5² = 1, 4, 9, 16, 25 unit squares.\nStep 2: 8th Stacked Square has 8² = 64 unit squares.\nAnswer: (i) 1, 4, 9, 16, 25; (ii) 64 unit squares",
            ],
            [
                'name' => "[Board S3] Q38. Case Study 3 — Patterns in Science:\nIn Section 1.1, mathematics is described as the search for patterns and explanations for why they exist.\n(i) Give one example from astronomy where studying patterns led to a major scientific discovery.\n(ii) Give one example from biology/medicine where understanding patterns has helped humans.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Motion of stars/planets led to the theory of gravitation and space rockets; (ii) Patterns in genomes help diagnose and cure diseases', true],
                    ['(i) Counting sheep led to submarines; (ii) Triangle drawings cured all fevers', false],
                    ['(i) Regular octagons stopped eclipses; (ii) Powers of 3 replaced doctors', false],
                    ['(i) Hexagons created gravity; (ii) Cubes formed DNA', false],
                ],
                'solution' => "Step 1: Celestial motion patterns led to gravitation and space exploration (satellites, Moon/Mars rockets).\nStep 2: Genome patterns help diagnose and cure diseases.\nAnswer: (i) Motion of stars/planets led to the theory of gravitation and space rockets; (ii) Patterns in genomes help diagnose and cure diseases",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Patterns in Mathematics, Board Set-3',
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
