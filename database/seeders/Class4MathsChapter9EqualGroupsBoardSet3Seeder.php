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

class Class4MathsChapter9EqualGroupsBoardSet3Seeder extends Seeder
{
    public function run(): void
    {
        $admin = User::whereHas('profile', fn ($q) => $q->where('type', 3))->first()
            ?? User::find(2);

        $syllabus = Syllabus::firstOrCreate(['name' => 'CBSE/NCERT']);
        $standard = Standard::firstOrCreate(
            ['name' => 'Class 4', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Chapter 9: Equal Groups', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
            ['syllabus_id' => $syllabus->id]
        );

        $secA = 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)';
        $secB = 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)';
        $secC = 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)';
        $secD = 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)';
        $secE = 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)';

        $questions = [
            // Section A: MCQs (Q1–Q18) & Assertion–Reason (Q19–Q20)
            [
                'name' => 'Q1. A frog jumps 3 steps at a time. How many jumps does it take to reach 60?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '60 ÷ 3 = 20 jumps.',
                'options' => [
                    ['20 jumps', true],
                    ['10 jumps', false],
                    ['15 jumps', false],
                    ['30 jumps', false],
                ],
            ],
            [
                'name' => 'Q2. Which of the following numbers is a multiple of 8?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '48 = 8 × 6, so 48 is a multiple of 8.',
                'options' => [
                    ['48', true],
                    ['44', false],
                    ['50', false],
                    ['60', false],
                ],
            ],
            [
                'name' => 'Q3. In the cat-and-rat chase (cat at 6 jumping 3 steps, rat at 12 jumping 2 steps), at which number does the cat catch the rat?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'After 6 jumps, both land on 24 (6 + 18 = 24, 12 + 12 = 24).',
                'options' => [
                    ['24', true],
                    ['18', false],
                    ['21', false],
                    ['30', false],
                ],
            ],
            [
                'name' => 'Q4. In 12 × 3 = 36, what is 3 called?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 131 labels 3 as "Group size (Multiplicand)".',
                'options' => [
                    ['Group size (Multiplicand)', true],
                    ['No. of groups (Multiplier)', false],
                    ['Product', false],
                    ['Divisor', false],
                ],
            ],
            [
                'name' => 'Q5. Gulabo plants marigold saplings in 3 rows with 10 saplings in each row. How many saplings has she planted?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 × 10 = 30 saplings.',
                'options' => [
                    ['30', true],
                    ['13', false],
                    ['20', false],
                    ['40', false],
                ],
            ],
            [
                'name' => 'Q6. What is double of 26?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '26 × 2 = 52.',
                'options' => [
                    ['52', true],
                    ['42', false],
                    ['46', false],
                    ['56', false],
                ],
            ],
            [
                'name' => 'Q7. If Anvi\'s magic doubles the number of flowers to 222, how many flowers were there before the magic?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Half of 222 = 222 ÷ 2 = 111 flowers.',
                'options' => [
                    ['111', true],
                    ['444', false],
                    ['112', false],
                    ['200', false],
                ],
            ],
            [
                'name' => 'Q8. In the 10 × 10 multiplication chart, what is the repeating pattern of ones digits in row 5?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Row 5 is 5, 10, 15, 20, ..., 50, so the ones digits alternate as 5, 0, 5, 0, ...',
                'options' => [
                    ['5, 0, 5, 0, ...', true],
                    ['5, 5, 5, 5, ...', false],
                    ['0, 2, 4, 6, 8', false],
                    ['1, 2, 3, 4, 5', false],
                ],
            ],
            [
                'name' => 'Q9. What is the ones digit of 13 × 8?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '13 × 8 = 104, so the ones digit is 4.',
                'options' => [
                    ['4', true],
                    ['8', false],
                    ['6', false],
                    ['2', false],
                ],
            ],
            [
                'name' => 'Q10. How many wheels are there in 20 tricycles with 3 wheels each?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '20 × 3 = 30 + 30 = 60 wheels.',
                'options' => [
                    ['60 wheels', true],
                    ['30 wheels', false],
                    ['23 wheels', false],
                    ['90 wheels', false],
                ],
            ],
            [
                'name' => 'Q11. In an auditorium, 8 children sit in each row and there are 15 rows. How many children are in the auditorium?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '15 × 8 = 120 children.',
                'options' => [
                    ['120', true],
                    ['112', false],
                    ['128', false],
                    ['80', false],
                ],
            ],
            [
                'name' => 'Q12. A book shop keeps 9 books in each pile and has 14 piles. How many books does the shop have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '14 × 9 = 126 books.',
                'options' => [
                    ['126', true],
                    ['116', false],
                    ['136', false],
                    ['140', false],
                ],
            ],
            [
                'name' => 'Q13. What is 300 × 5?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 × 5 = 15, so 300 × 5 = 1500.',
                'options' => [
                    ['1500', true],
                    ['150', false],
                    ['350', false],
                    ['15000', false],
                ],
            ],
            [
                'name' => 'Q14. Kahlu and Rabia pack 6 kulhads per box in 174 boxes. How many kulhads do they make in all?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '174 × 6 = 600 + 420 + 24 = 1044 kulhads.',
                'options' => [
                    ['1044', true],
                    ['1024', false],
                    ['944', false],
                    ['1144', false],
                ],
            ],
            [
                'name' => 'Q15. What is 500 ÷ 5?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '500 ÷ 5 = 100.',
                'options' => [
                    ['100', true],
                    ['10', false],
                    ['50', false],
                    ['1', false],
                ],
            ],
            [
                'name' => 'Q16. VentureOut took 259 people for river rafting, with 7 people per raft. How many rafts were used?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '259 ÷ 7 = 37 rafts.',
                'options' => [
                    ['37 rafts', true],
                    ['35 rafts', false],
                    ['36 rafts', false],
                    ['39 rafts', false],
                ],
            ],
            [
                'name' => 'Q17. What is 94 × 5?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '94 × 5 = 470.',
                'options' => [
                    ['470', true],
                    ['450', false],
                    ['460', false],
                    ['490', false],
                ],
            ],
            [
                'name' => 'Q18. Which statement is ALWAYS TRUE?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The number immediately after an odd number is always an even number.',
                'options' => [
                    ['The number immediately after an odd number is an even number', true],
                    ['Multiplying a number by 2 gives an odd number', false],
                    ['Halving any number gives an even number', false],
                    ['Adding 0 to a number increases the number by 1', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 125 × 8 = 1000. Reason (R): 125 × 8 can be broken into (100 × 8) + (20 × 8) + (5 × 8) = 800 + 160 + 40 = 1000.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true and R is the correct explanation of A.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
            ],
            [
                'name' => 'Q20. Assertion (A): Halving any number always gives an even number. Reason (R): Half of 6 is 3, which is an odd number.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (it is only sometimes true), and R is true as a counterexample.',
                'options' => [
                    ['A is false, but R is true', true],
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                ],
            ],

            // Section B: Very Short Answer (Q21–Q25)
            [
                'name' => 'Q21. Write the next four numbers touched by a kangaroo jumping 8 steps at a time after 0, 8, 16.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '24, 32, 40, 48.',
                'options' => [
                    ['24, 32, 40, 48', true],
                    ['22, 28, 34, 40', false],
                    ['24, 30, 36, 42', false],
                    ['20, 24, 28, 32', false],
                ],
            ],
            [
                'name' => 'Q22. Find the number before doubling if the doubled result is: (a) 410 and (b) 500.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 410 ÷ 2 = 205; (b) 500 ÷ 2 = 250.',
                'options' => [
                    ['(a) 205, (b) 250', true],
                    ['(a) 820, (b) 1000', false],
                    ['(a) 210, (b) 250', false],
                    ['(a) 205, (b) 200', false],
                ],
            ],
            [
                'name' => 'Q23. Solve: (a) 10 × 6, (b) 10 × 8, (c) 6 × 8, and (d) 4 × 6.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 60, (b) 80, (c) 48, (d) 24.',
                'options' => [
                    ['(a) 60, (b) 80, (c) 48, (d) 24', true],
                    ['(a) 60, (b) 80, (c) 42, (d) 24', false],
                    ['(a) 16, (b) 18, (c) 48, (d) 24', false],
                    ['(a) 60, (b) 80, (c) 54, (d) 28', false],
                ],
            ],
            [
                'name' => 'Q24. A load-carrying truck has 6 tyres. Chippi sees 60 tyres. How many trucks are there?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '60 ÷ 6 = 10 trucks.',
                'options' => [
                    ['10 trucks', true],
                    ['6 trucks', false],
                    ['12 trucks', false],
                    ['30 trucks', false],
                ],
            ],
            [
                'name' => 'Q25. Divide 83 by 3 and state the quotient and remainder.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '83 ÷ 3 = 27 with remainder 2 (27 × 3 + 2 = 83).',
                'options' => [
                    ['Quotient = 27, Remainder = 2', true],
                    ['Quotient = 26, Remainder = 5', false],
                    ['Quotient = 28, Remainder = 1', false],
                    ['Quotient = 27, Remainder = 0', false],
                ],
            ],

            // Section C: Short Answer (Q26–Q31)
            [
                'name' => 'Q26. Complete the doubling magic table for flowers before magic: (a) 10, (b) 51, and (c) 150.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 10 × 2 = 20; (b) 51 × 2 = 102; (c) 150 × 2 = 300.',
                'options' => [
                    ['(a) 20, (b) 102, (c) 300', true],
                    ['(a) 20, (b) 100, (c) 250', false],
                    ['(a) 12, (b) 53, (c) 152', false],
                    ['(a) 20, (b) 102, (c) 350', false],
                ],
            ],
            [
                'name' => 'Q27. A school hires 7 buses to take 245 children equally to the transport museum. How many children travel in each bus?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '245 ÷ 7 = 35 children in each bus.',
                'options' => [
                    ['35 children', true],
                    ['30 children', false],
                    ['34 children', false],
                    ['45 children', false],
                ],
            ],
            [
                'name' => 'Q28. Solve the multiplication patterns: (a) 4 × 3, 40 × 3, 400 × 3; (b) 8 × 1, 80 × 1, 800 × 1.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 12, 120, 1200; (b) 8, 80, 800.',
                'options' => [
                    ['(a) 12, 120, 1200; (b) 8, 80, 800', true],
                    ['(a) 12, 102, 1002; (b) 8, 80, 800', false],
                    ['(a) 12, 120, 1200; (b) 8, 18, 108', false],
                    ['(a) 7, 70, 700; (b) 8, 80, 800', false],
                ],
            ],
            [
                'name' => 'Q29. Divide 94 by 4 and state the quotient and remainder.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '94 ÷ 4 = 23 with remainder 2 (23 × 4 + 2 = 94).',
                'options' => [
                    ['Quotient = 23, Remainder = 2', true],
                    ['Quotient = 22, Remainder = 6', false],
                    ['Quotient = 24, Remainder = 2', false],
                    ['Quotient = 23, Remainder = 1', false],
                ],
            ],
            [
                'name' => 'Q30. Solve: (a) 15 ÷ 3, 150 ÷ 3, 300 ÷ 3; (b) 4 ÷ 2, 20 ÷ 2, 100 ÷ 2.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 5, 50, 100; (b) 2, 10, 50.',
                'options' => [
                    ['(a) 5, 50, 100; (b) 2, 10, 50', true],
                    ['(a) 5, 50, 500; (b) 2, 10, 50', false],
                    ['(a) 5, 50, 100; (b) 2, 20, 100', false],
                    ['(a) 3, 30, 100; (b) 2, 10, 25', false],
                ],
            ],
            [
                'name' => 'Q31. In the 10 × 10 multiplication chart, find: (a) Which rows have 0 as a ones digit only once? (b) Which digits do NOT appear as ones digits in row 8?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) Rows 1, 3, 7, and 9 have 0 only once (at × 10). (b) Row 8 has ones digits 8, 6, 4, 2, 0; so 1, 3, 5, 7, 9 do not appear.',
                'options' => [
                    ['(a) Rows 1, 3, 7, 9; (b) 1, 3, 5, 7, 9', true],
                    ['(a) Rows 2, 4, 6, 8; (b) 0, 2, 4, 6, 8', false],
                    ['(a) Row 5 only; (b) 1, 3, 5, 7, 9', false],
                    ['(a) Rows 1, 3, 7, 9; (b) 1, 2, 3, 4, 5', false],
                ],
            ],

            // Section D: Long Answer (Q32–Q35)
            [
                'name' => 'Q32. Solve the following multiplication problems by breaking into 100s, 10s, and 1s: (a) 439 × 4 and (b) 514 × 8.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) (400×4) + (30×4) + (9×4) = 1600 + 120 + 36 = 1756. (b) (500×8) + (10×8) + (4×8) = 4000 + 80 + 32 = 4112.',
                'options' => [
                    ['(a) 1756, (b) 4112', true],
                    ['(a) 1746, (b) 4112', false],
                    ['(a) 1756, (b) 4092', false],
                    ['(a) 1656, (b) 4122', false],
                ],
            ],
            [
                'name' => 'Q33. Solve: (a) 778 ÷ 6 (quotient and remainder) and (b) 635 ÷ 5.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 778 ÷ 6 = 129 with remainder 4 (6 × 129 + 4 = 778). (b) 635 ÷ 5 = 127.',
                'options' => [
                    ['(a) Quotient 129, Remainder 4; (b) 127', true],
                    ['(a) Quotient 128, Remainder 10; (b) 127', false],
                    ['(a) Quotient 129, Remainder 4; (b) 125', false],
                    ['(a) Quotient 130, Remainder 2; (b) 127', false],
                ],
            ],
            [
                'name' => 'Q34. Solve these four word problems from the chapter: (a) 15 rows of 8 children in an auditorium; (b) 14 piles of 9 books in a book shop; (c) 75 rose saplings with 5 per row; (d) 600 ant legs with 6 legs per ant.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 15 × 8 = 120 children; (b) 14 × 9 = 126 books; (c) 75 ÷ 5 = 15 rows; (d) 600 ÷ 6 = 100 ants.',
                'options' => [
                    ['(a) 120 children, (b) 126 books, (c) 15 rows, (d) 100 ants', true],
                    ['(a) 120 children, (b) 116 books, (c) 15 rows, (d) 10 ants', false],
                    ['(a) 112 children, (b) 126 books, (c) 14 rows, (d) 100 ants', false],
                    ['(a) 120 children, (b) 126 books, (c) 25 rows, (d) 60 ants', false],
                ],
            ],
            [
                'name' => 'Q35. Write all ways of arranging 24 cupcakes in equal rows and columns (e.g., 1 × 24, 2 × 12, ...), and also find how many trays of 18 cupcakes Radha needs for 108 cupcakes.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Arrangements for 24: 1×24, 2×12, 3×8, 4×6, 6×4, 8×3, 12×2, 24×1 (8 ways). For 108 cupcakes: 108 ÷ 18 = 6 trays.',
                'options' => [
                    ['24 ways: 1×24, 2×12, 3×8, 4×6 (and reversed); 108 ÷ 18 = 6 trays', true],
                    ['24 ways: 2×12, 3×8 only; 108 ÷ 18 = 5 trays', false],
                    ['24 ways: 4×6, 5×5; 108 ÷ 18 = 6 trays', false],
                    ['24 ways: 1×24, 2×12, 3×8, 4×6; 108 ÷ 18 = 8 trays', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Gulabo\'s Garden): Gulabo has lily flowers (3 petals each), hibiscus flowers (5 petals each), and marigold saplings (3 rows of 10 saplings). Answer: (i) How many petals are in 12 lily flowers? (ii) How many hibiscus flowers have 80 petals in total? (iii) How many marigold saplings are in the box?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 12 × 3 = 36 petals. (ii) 80 ÷ 5 = 16 flowers. (iii) 3 × 10 = 30 saplings.',
                'options' => [
                    ['(i) 36 petals, (ii) 16 flowers, (iii) 30 saplings', true],
                    ['(i) 36 petals, (ii) 15 flowers, (iii) 30 saplings', false],
                    ['(i) 30 petals, (ii) 16 flowers, (iii) 20 saplings', false],
                    ['(i) 36 petals, (ii) 20 flowers, (iii) 40 saplings', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Transport & Vehicles): 100 bikes carry 2 people each, 100 cars carry 4 people each, and 125 electric autorickshaws carry 8 passengers each. Answer: (i) How many people are on 100 bikes? (ii) How many people are in 100 cars? (iii) How many passengers can travel in 125 autorickshaws?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 100 × 2 = 200 people. (ii) 100 × 4 = 400 people. (iii) 125 × 8 = 1000 passengers.',
                'options' => [
                    ['(i) 200, (ii) 400, (iii) 1000', true],
                    ['(i) 200, (ii) 400, (iii) 800', false],
                    ['(i) 102, (ii) 104, (iii) 1000', false],
                    ['(i) 400, (ii) 800, (iii) 1000', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Darjeeling Toy Train & Auto Trips): The Toy Train runs 88 km daily. Raju drives an auto making 8 trips a day. Answer: (i) How far does the Toy Train travel in 7 days? (ii) How many trips does Raju make in 7 days? (iii) How many trips does Raju make in 4 weeks (28 days)?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 88 × 7 = 616 km. (ii) 8 × 7 = 56 trips. (iii) 8 × 28 = 224 trips.',
                'options' => [
                    ['(i) 616 km, (ii) 56 trips, (iii) 224 trips', true],
                    ['(i) 606 km, (ii) 56 trips, (iii) 224 trips', false],
                    ['(i) 616 km, (ii) 48 trips, (iii) 192 trips', false],
                    ['(i) 616 km, (ii) 56 trips, (iii) 32 trips', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Equal Groups, Board Set-3', $questions);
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
                ['name' => $examName, 'subject_id' => $subject->id, 'chapter_id' => $chapter->id],
                ['syllabus_id' => $syllabus->id, 'standard_id' => $standard->id, 'type' => 1, 'duration' => 180, 'status' => 1, 'created_by' => $admin->id, 'total_mark' => 80]
            );

            $questionSync = [];
            foreach ($questionsData as $qData) {
                $question = Question::updateOrCreate(
                    ['name' => $qData['name'], 'standard_id' => $standard->id, 'subject_id' => $subject->id, 'chapter_id' => $chapter->id],
                    ['description' => $qData['description'], 'type' => 1, 'marks' => $qData['marks'], 'status' => 1, 'created_by' => $admin->id, 'solution' => $qData['solution']]
                );

                $options = $qData['options'];
                if (empty($qData['preserve_order'])) {
                    shuffle($options);
                }

                $question->answers()->delete();
                foreach ($options as [$optText, $isCorrect]) {
                    Answer::create(['question_id' => $question->id, 'name' => $optText, 'is_correct' => $isCorrect ? 1 : 0, 'status' => 1]);
                }

                $questionSync[$question->id] = ['status' => 1];
            }

            $exam->questions()->sync($questionSync);
            $exam->standards()->sync([$standard->id => ['status' => 1]]);
            $exam->recalculateTotalMarks();
        });
    }
}
