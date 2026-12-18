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

class Class6MathsChapter1PatternsInMathematicsBoardSet5Seeder extends Seeder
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
                'name' => '[Board S5] Q1. According to Chapter 1, mathematics may be viewed as the search for:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Patterns and the explanations for why they exist', true],
                    ['Only memorizing multiplication tables', false],
                    ['Drawing random lines without rules', false],
                    ['Guessing numbers without checking', false],
                ],
                'solution' => "Step 1: Mathematics is the search for patterns and explanations for why they exist.\nAnswer: Patterns and the explanations for why they exist",
            ],
            [
                'name' => '[Board S5] Q2. Which sequence is formed by 1, 1, 1, 1, 1, 1, 1, ...?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ["All 1's", true],
                    ['Counting numbers', false],
                    ['Odd numbers', false],
                    ['Virahāṅka numbers', false],
                ],
                'solution' => "Step 1: The constant sequence of 1s is listed as \"All 1's\" in Table 1.\nAnswer: All 1's",
            ],
            [
                'name' => '[Board S5] Q3. What is the 8th Odd number (starting from 1)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['15', true],
                    ['13', false],
                    ['17', false],
                    ['16', false],
                ],
                'solution' => "Step 1: 1, 3, 5, 7, 9, 11, 13, 15.\nAnswer: 15",
            ],
            [
                'name' => '[Board S5] Q4. What is the 8th Even number (starting from 2)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['16', true],
                    ['14', false],
                    ['18', false],
                    ['15', false],
                ],
                'solution' => "Step 1: 2, 4, 6, 8, 10, 12, 14, 16.\nAnswer: 16",
            ],
            [
                'name' => '[Board S5] Q5. Which of the following is the 7th Triangular number?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['28', true],
                    ['21', false],
                    ['36', false],
                    ['25', false],
                ],
                'solution' => "Step 1: 1, 3, 6, 10, 15, 21, 28.\nAnswer: 28",
            ],
            [
                'name' => '[Board S5] Q6. Which number is the 8th Square number?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['64', true],
                    ['49', false],
                    ['81', false],
                    ['56', false],
                ],
                'solution' => "Step 1: 8 × 8 = 64.\nAnswer: 64",
            ],
            [
                'name' => '[Board S5] Q7. What is the 7th Cube number (1, 8, 27, 64, 125, 216, ...)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['343', true],
                    ['256', false],
                    ['512', false],
                    ['243', false],
                ],
                'solution' => "Step 1: 7 × 7 × 7 = 343.\nAnswer: 343",
            ],
            [
                'name' => '[Board S5] Q8. In the Virahāṅka sequence 1, 2, 3, 5, 8, 13, 21, 34, 55, ..., what is the 10th term?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['89', true],
                    ['76', false],
                    ['84', false],
                    ['99', false],
                ],
                'solution' => "Step 1: 34 + 55 = 89.\nAnswer: 89",
            ],
            [
                'name' => '[Board S5] Q9. What is the 8th term in Powers of 2 (starting at 1)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['128', true],
                    ['64', false],
                    ['256', false],
                    ['96', false],
                ],
                'solution' => "Step 1: 1, 2, 4, 8, 16, 32, 64, 128.\nAnswer: 128",
            ],
            [
                'name' => '[Board S5] Q10. What is the 7th term in Powers of 3 (starting at 1)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['729', true],
                    ['243', false],
                    ['486', false],
                    ['999', false],
                ],
                'solution' => "Step 1: 1, 3, 9, 27, 81, 243, 729.\nAnswer: 729",
            ],
            [
                'name' => '[Board S5] Q11. What is the 6th Hexagonal number in 1, 7, 19, 37, 61, ...?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['91', true],
                    ['81', false],
                    ['97', false],
                    ['127', false],
                ],
                'solution' => "Step 1: 61 + 30 = 91.\nAnswer: 91",
            ],
            [
                'name' => '[Board S5] Q12. What is the sum of the first 12 odd numbers (1 + 3 + ... + 23)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['144', true],
                    ['121', false],
                    ['169', false],
                    ['132', false],
                ],
                'solution' => "Step 1: 12² = 144.\nAnswer: 144",
            ],
            [
                'name' => '[Board S5] Q13. What is 1 + 2 + 3 + 4 + 5 + 6 + 7 + 6 + 5 + 4 + 3 + 2 + 1?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['49', true],
                    ['36', false],
                    ['64', false],
                    ['42', false],
                ],
                'solution' => "Step 1: 7² = 49.\nAnswer: 49",
            ],
            [
                'name' => '[Board S5] Q14. What is the sum of the first 5 Hexagonal numbers (1 + 7 + 19 + 37 + 61)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['125', true],
                    ['64', false],
                    ['100', false],
                    ['216', false],
                ],
                'solution' => "Step 1: Cumulative sums of hexagonal numbers give cubes: 125 = 5³.\nAnswer: 125",
            ],
            [
                'name' => '[Board S5] Q15. How many sides does a regular nonagon have?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9', true],
                    ['7', false],
                    ['8', false],
                    ['10', false],
                ],
                'solution' => "Step 1: A nonagon has 9 sides.\nAnswer: 9",
            ],
            [
                'name' => '[Board S5] Q16. In the Complete Graphs sequence, K7 has how many line segments?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['21', true],
                    ['15', false],
                    ['28', false],
                    ['14', false],
                ],
                'solution' => "Step 1: K6 = 15; K7 = 15 + 6 = 21.\nAnswer: 21",
            ],
            [
                'name' => '[Board S5] Q17. In Stacked Squares, how many unit squares are in the 6th shape?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['36', true],
                    ['25', false],
                    ['49', false],
                    ['24', false],
                ],
                'solution' => "Step 1: 6th Stacked Square has 6² = 36 unit squares.\nAnswer: 36",
            ],
            [
                'name' => '[Board S5] Q18. In the Koch Snowflake, each step multiplies the number of line segments by:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['3', false],
                    ['6', false],
                ],
                'solution' => "Step 1: Every segment is replaced by 4 smaller segments.\nAnswer: 4",
            ],
            [
                'name' => "[Board S5] Q19. Assertion (A): Both Stacked Squares and Stacked Triangles produce the Square number sequence (1, 4, 9, 16, 25, ...).\nReason (R): Adding consecutive odd layers of unit squares or unit triangles builds 1, 1+3=4, 4+5=9, 9+7=16, 16+9=25.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', true],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', false],
                ],
                'solution' => "Step 1: Both shape sequences add consecutive odd numbers of unit shapes: 1, 4, 9, 16, 25.\nAnswer: (a) Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S5] Q20. Assertion (A): In the sequence 1, 2, 4, 8, 16, 32, each term is obtained by adding 2 to the previous term.\nReason (R): This sequence is Powers of 2, where each term is twice the previous term.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', false],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', true],
                ],
                'solution' => "Step 1: Powers of 2 multiply by 2, not add 2 (A is false, R is true).\nAnswer: (d) A is false, but R is true",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S5] Q21. Write the first 6 Cube numbers.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['1, 8, 27, 64, 125, 216', true],
                    ['1, 4, 9, 16, 25, 36', false],
                    ['1, 3, 6, 10, 15, 21', false],
                    ['1, 3, 9, 27, 81, 243', false],
                ],
                'solution' => "Step 1: 1³=1, 2³=8, 3³=27, 4³=64, 5³=125, 6³=216.\nAnswer: 1, 8, 27, 64, 125, 216",
            ],
            [
                'name' => '[Board S5] Q22. Find the sum: 1 + 2 + 3 + 4 + 5 + 6 + 7 + 8 + 7 + 6 + 5 + 4 + 3 + 2 + 1.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['64 (8²)', true],
                    ['49 (7²)', false],
                    ['81 (9²)', false],
                    ['56', false],
                ],
                'solution' => "Step 1: Peak is 8, so the sum is 8² = 64.\nAnswer: 64 (8²)",
            ],
            [
                'name' => '[Board S5] Q23. Which number between 30 and 40 is both a Triangular number and a Square number?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['36', true],
                    ['32', false],
                    ['35', false],
                    ['39', false],
                ],
                'solution' => "Step 1: 36 is 6² and 1+2+3+4+5+6+7+8 = 36.\nAnswer: 36",
            ],
            [
                'name' => '[Board S5] Q24. Name the polygons with 7, 8, 9, and 10 sides.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Heptagon (7), Octagon (8), Nonagon (9), Decagon (10)', true],
                    ['Hexagon (7), Heptagon (8), Octagon (9), Nonagon (10)', false],
                    ['Pentagon (7), Hexagon (8), Octagon (9), Decagon (10)', false],
                    ['Heptagon (7), Nonagon (8), Octagon (9), Decagon (10)', false],
                ],
                'solution' => "Step 1: 7=Heptagon, 8=Octagon, 9=Nonagon, 10=Decagon.\nAnswer: Heptagon (7), Octagon (8), Nonagon (9), Decagon (10)",
            ],
            [
                'name' => '[Board S5] Q25. What is (1 + 2 + 4 + 8 + 16 + 32) + 1?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['64 (since 63 + 1 = 64)', true],
                    ['63 (since sum is 63)', false],
                    ['32 (since 31 + 1 = 32)', false],
                    ['128', false],
                ],
                'solution' => "Step 1: 1+2+4+8+16+32 = 63; 63 + 1 = 64.\nAnswer: 64 (since 63 + 1 = 64)",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S5] Q26. Explain why the sum of the first n odd numbers equals n², illustrating with n = 5.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Each odd number 1, 3, 5, 7, 9 forms an L-shaped layer around the previous square, building a 5×5 square of 25 dots', true],
                    ['Because odd numbers are multiplied by 5', false],
                    ['Because 1+3+5+7+9 = 15', false],
                    ['Because L-shapes contain even numbers of dots', false],
                ],
                'solution' => "Step 1: 1 + 3 + 5 + 7 + 9 = 25 = 5²; each term adds an L-shaped border to grow the square.\nAnswer: Each odd number 1, 3, 5, 7, 9 forms an L-shaped layer around the previous square, building a 5×5 square of 25 dots",
            ],
            [
                'name' => '[Board S5] Q27. Verify that adding two consecutive Triangular numbers gives a Square number for T4 + T5 and T5 + T6.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['T4 + T5 = 10 + 15 = 25 = 5²; T5 + T6 = 15 + 21 = 36 = 6²', true],
                    ['T4 + T5 = 10 + 15 = 25; T5 + T6 = 15 + 20 = 35', false],
                    ['T4 + T5 = 6 + 10 = 16; T5 + T6 = 10 + 15 = 25', false],
                    ['T4 + T5 = 16 + 25 = 41', false],
                ],
                'solution' => "Step 1: T4=10, T5=15, T6=21.\nStep 2: 10+15=25=5² and 15+21=36=6².\nAnswer: T4 + T5 = 10 + 15 = 25 = 5²; T5 + T6 = 15 + 21 = 36 = 6²",
            ],
            [
                'name' => '[Board S5] Q28. Write the first 6 Hexagonal numbers and show how multiplying Triangular numbers by 6 and adding 1 generates them.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1, 7, 19, 37, 61, 91; generated by 0×6+1=1, 1×6+1=7, 3×6+1=19, 6×6+1=37, 10×6+1=61, 15×6+1=91', true],
                    ['1, 6, 12, 18, 24, 30; generated by multiples of 6', false],
                    ['1, 7, 19, 37, 61, 91; generated by multiplying Cubes by 6', false],
                    ['1, 4, 9, 16, 25, 36; generated by squaring', false],
                ],
                'solution' => "Step 1: Triangular numbers 0, 1, 3, 6, 10, 15 multiplied by 6 plus 1 give 1, 7, 19, 37, 61, 91.\nAnswer: 1, 7, 19, 37, 61, 91; generated by 0×6+1=1, 1×6+1=7, 3×6+1=19, 6×6+1=37, 10×6+1=61, 15×6+1=91",
            ],
            [
                'name' => '[Board S5] Q29. Show that the cumulative sums of the first 6 Hexagonal numbers produce the first 6 Cube numbers.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1=1³, 1+7=8=2³, +19=27=3³, +37=64=4³, +61=125=5³, +91=216=6³', true],
                    ['1=1², 1+7=8, +19=27, +37=64=8², +61=125, +91=216', false],
                    ['1+7+19 = 27 and 37+61+91 = 189', false],
                    ['1, 7, 19, 37, 61, 91 are themselves cube numbers', false],
                ],
                'solution' => "Step 1: Adding 1, 7, 19, 37, 61, 91 cumulatively gives 1, 8, 27, 64, 125, 216.\nAnswer: 1=1³, 1+7=8=2³, +19=27=3³, +37=64=4³, +61=125=5³, +91=216=6³",
            ],
            [
                'name' => '[Board S5] Q30. Explain why Complete Graphs K2, K3, K4, K5, K6 have 1, 3, 6, 10, 15 lines respectively.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Each new vertex connects to all existing vertices, adding 1, 2, 3, 4, 5 lines: 1, 1+2=3, 3+3=6, 6+4=10, 10+5=15', true],
                    ['Each vertex adds 3 lines every time', false],
                    ['Lines equal twice the number of vertices', false],
                    ['Lines equal the square of vertices', false],
                ],
                'solution' => "Step 1: With 2 vertices there is 1 line. Adding a 3rd vertex adds 2 lines; 4th adds 3; 5th adds 4; 6th adds 5.\nAnswer: Each new vertex connects to all existing vertices, adding 1, 2, 3, 4, 5 lines: 1, 1+2=3, 3+3=6, 6+4=10, 10+5=15",
            ],
            [
                'name' => '[Board S5] Q31. In the Koch Snowflake, calculate the number of segments at Steps 1, 2, 3, and 4, and explain the rule.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['3, 12, 48, 192; each step replaces every straight segment with 4 segments', true],
                    ['3, 6, 12, 24; each step doubles segments', false],
                    ['3, 9, 27, 81; each step triples segments', false],
                    ['4, 16, 64, 256; starting from a square', false],
                ],
                'solution' => "Step 1: Start with 3 segments (triangle) and multiply by 4 each step: 3, 12, 48, 192.\nAnswer: 3, 12, 48, 192; each step replaces every straight segment with 4 segments",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S5] Q32. Summarize the pattern rule and first 6 terms for each of these sequences: (a) Virahāṅka, (b) Powers of 2, (c) Powers of 3, (d) Triangular, (e) Cubes.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) Sum of previous two: 1,2,3,5,8,13; (b) ×2: 1,2,4,8,16,32; (c) ×3: 1,3,9,27,81,243; (d) +2,+3,+4...: 1,3,6,10,15,21; (e) n³: 1,8,27,64,125,216', true],
                    ['(a) +2: 1,3,5,7,9,11; (b) ×2: 2,4,8,16,32,64; (c) ×3: 3,9,27,81,243,729; (d) n²; (e) n³', false],
                    ['(a) 1,2,3,5,8,13; (b) 1,4,9,16,25,36; (c) 1,7,19,37,61,91; (d) 1,3,6,10,15,21; (e) 1,8,27,64,125,216', false],
                    ['All five sequences multiply the previous term by 2', false],
                ],
                'solution' => "Step 1: State the exact rule and first 6 terms for each of the five sequences from Table 1.\nAnswer: (a) Sum of previous two: 1,2,3,5,8,13; (b) ×2: 1,2,4,8,16,32; (c) ×3: 1,3,9,27,81,243; (d) +2,+3,+4...: 1,3,6,10,15,21; (e) n³: 1,8,27,64,125,216",
            ],
            [
                'name' => '[Board S5] Q33. Explain how starting from All 1\'s (1, 1, 1, ...) and taking cumulative sums or up-and-down sums connects to Counting numbers, Odd numbers, Triangular numbers, and Square numbers.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Cumulative sums of All 1\'s give Counting numbers; up-and-down sums of All 1\'s give Odd numbers; cumulative sums of Counting numbers give Triangular numbers; cumulative sums of Odd numbers or up-and-down Counting numbers give Squares', true],
                    ['Cumulative sums of All 1\'s give Cubes; up-and-down sums give Powers of 3', false],
                    ['Cumulative sums of Counting numbers give Virahāṅka numbers', false],
                    ['None of these sequences are related by addition', false],
                ],
                'solution' => "Step 1: All 1's → Counting (cumulative) & Odd (up-and-down).\nStep 2: Counting → Triangular (cumulative) & Squares (up-and-down); Odd → Squares (cumulative).\nAnswer: Cumulative sums of All 1's give Counting numbers; up-and-down sums of All 1's give Odd numbers; cumulative sums of Counting numbers give Triangular numbers; cumulative sums of Odd numbers or up-and-down Counting numbers give Squares",
            ],
            [
                'name' => '[Board S5] Q34. Explain pictorially why Stacked Squares and Stacked Triangles both give 1, 4, 9, 16, 25, and why 1 + 2 + 3 + ... + n + ... + 2 + 1 = n² appears in both.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Both add odd layers 1, +3, +5, +7, +9 to reach 1, 4, 9, 16, 25, and slanted/diagonal counting in an n×n square or size-n stacked triangle gives 1+2+...+n+...+2+1 = n²', true],
                    ['Both add 4 shapes at every step', false],
                    ['Stacked Triangles actually give 1, 3, 6, 10, 15, not 1, 4, 9, 16, 25', false],
                    ['Stacked Squares give Cubes 1, 8, 27, 64, 125', false],
                ],
                'solution' => "Step 1: Both grow by odd layers (+3, +5, +7, +9) to yield 1, 4, 9, 16, 25.\nStep 2: Counting along diagonal/slanted rows gives 1+2+...+n+...+2+1 = n².\nAnswer: Both add odd layers 1, +3, +5, +7, +9 to reach 1, 4, 9, 16, 25, and slanted/diagonal counting in an n×n square or size-n stacked triangle gives 1+2+...+n+...+2+1 = n²",
            ],
            [
                'name' => '[Board S5] Q35. Explain how to find the 10th term of: (a) Odd numbers, (b) Triangular numbers, (c) Square numbers, (d) Cube numbers, and (e) Powers of 2.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 19; (b) 55; (c) 100; (d) 1000; (e) 512', true],
                    ['(a) 20; (b) 45; (c) 100; (d) 1000; (e) 1024', false],
                    ['(a) 19; (b) 55; (c) 81; (d) 729; (e) 512', false],
                    ['(a) 21; (b) 66; (c) 100; (d) 1000; (e) 256', false],
                ],
                'solution' => "Step 1: 10th Odd = 2(10)−1 = 19.\nStep 2: 10th Triangular = 1+2+...+10 = 55.\nStep 3: 10th Square = 10² = 100.\nStep 4: 10th Cube = 10³ = 1000.\nStep 5: 10th Power of 2 (starting at 1 = 2^0) is 2^9 = 512.\nAnswer: (a) 19; (b) 55; (c) 100; (d) 1000; (e) 512",
            ],

            // Section E: 3 Case Study-Based Questions (4 marks each)
            [
                'name' => "[Board S5] Q36. Case Study 1 — Triangular to Square Bridge:\nMeera arranges triangular dot patterns of sizes 1, 3, 6, 10, 15, 21.\n(i) What square number is formed by combining the 5th and 6th triangular patterns (15 and 21)?\n(ii) What square number is formed by combining the 6th and 7th triangular patterns (21 and 28)?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 36 (6²); (ii) 49 (7²)', true],
                    ['(i) 25 (5²); (ii) 36 (6²)', false],
                    ['(i) 49 (7²); (ii) 64 (8²)', false],
                    ['(i) 35; (ii) 48', false],
                ],
                'solution' => "Step 1: 15 + 21 = 36 = 6².\nStep 2: 21 + 28 = 49 = 7².\nAnswer: (i) 36 (6²); (ii) 49 (7²)",
            ],
            [
                'name' => "[Board S5] Q37. Case Study 2 — Regular Polygon Sequence:\nA geometry kit has regular polygons with 3, 4, 5, 6, 7, 8, 9, and 10 sides.\n(i) Which number sequence do their numbers of sides and corners follow?\n(ii) What two conditions must a polygon satisfy to be called regular?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Counting numbers (starting at 3); (ii) All sides equal in length and all angles equal in measure', true],
                    ['(i) Odd numbers; (ii) Only opposite sides equal', false],
                    ['(i) Square numbers; (ii) Curved sides allowed', false],
                    ['(i) Powers of 2; (ii) Unequal angles', false],
                ],
                'solution' => "Step 1: 3, 4, 5, 6, 7, 8, 9, 10 are Counting numbers starting from 3.\nStep 2: Regular means equal sides and equal angles.\nAnswer: (i) Counting numbers (starting at 3); (ii) All sides equal in length and all angles equal in measure",
            ],
            [
                'name' => "[Board S5] Q38. Case Study 3 — Koch Snowflake Segments:\nA designer draws the Koch Snowflake starting from an equilateral triangle (3 line segments) and applies the replacement rule 3 times.\n(i) Write the segment counts from start through 3 replacements.\n(ii) Explain why these counts equal 3 × Powers of 4.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 3, 12, 48, 192; (ii) Starting with 3 segments, each segment is replaced by 4 segments at every step', true],
                    ['(i) 3, 6, 12, 24; (ii) Each segment is replaced by 2 segments', false],
                    ['(i) 3, 9, 27, 81; (ii) Each segment is replaced by 3 segments', false],
                    ['(i) 4, 16, 64, 256; (ii) Starting with 4 segments', false],
                ],
                'solution' => "Step 1: 3, 12, 48, 192.\nStep 2: Each segment becomes 4 segments per step, multiplying total segments by 4 each time.\nAnswer: (i) 3, 12, 48, 192; (ii) Starting with 3 segments, each segment is replaced by 4 segments at every step",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Patterns in Mathematics, Board Set-5',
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
