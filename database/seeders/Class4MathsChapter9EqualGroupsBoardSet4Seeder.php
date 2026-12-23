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

class Class4MathsChapter9EqualGroupsBoardSet4Seeder extends Seeder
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
                'name' => 'Q1. A squirrel jumps 4 steps at a time. Which of these numbers will it touch?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 × 15 = 60, so 60 is a multiple of 4.',
                'options' => [
                    ['60', true],
                    ['38', false],
                    ['42', false],
                    ['50', false],
                ],
            ],
            [
                'name' => 'Q2. Which of the following is NOT a common multiple of 6 and 8?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '24, 48, and 72 are multiples of both 6 and 8; 36 is a multiple of 6 but not 8.',
                'options' => [
                    ['36', true],
                    ['24', false],
                    ['48', false],
                    ['72', false],
                ],
            ],
            [
                'name' => 'Q3. In 12 × 3 = 36, what is 36 called?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '36 is the Product.',
                'options' => [
                    ['Product', true],
                    ['Multiplier', false],
                    ['Multiplicand', false],
                    ['Quotient', false],
                ],
            ],
            [
                'name' => 'Q4. Radha packs 18 boxes of cupcakes with 4 cupcakes in each box. How many cupcakes are packed?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '18 × 4 = 72 cupcakes.',
                'options' => [
                    ['72 cupcakes', true],
                    ['64 cupcakes', false],
                    ['80 cupcakes', false],
                    ['48 cupcakes', false],
                ],
            ],
            [
                'name' => 'Q5. What is double of 17?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '17 × 2 = 34.',
                'options' => [
                    ['34', true],
                    ['24', false],
                    ['32', false],
                    ['37', false],
                ],
            ],
            [
                'name' => 'Q6. What is the ones digit when 45 is doubled?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '45 × 2 = 90, so the ones digit is 0.',
                'options' => [
                    ['0', true],
                    ['5', false],
                    ['2', false],
                    ['4', false],
                ],
            ],
            [
                'name' => 'Q7. In the 10 × 10 multiplication chart, is there any row whose products are ALL odd numbers?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'No, because multiplying any row number by 2, 4, 6, 8, or 10 gives an even number.',
                'options' => [
                    ['No, every row has even numbers too', true],
                    ['Yes, row 1', false],
                    ['Yes, row 5', false],
                    ['Yes, rows 1, 3, 5, 7, 9', false],
                ],
            ],
            [
                'name' => 'Q8. What is the ones digit of 11 × 8?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '11 × 8 = 88, so the ones digit is 8.',
                'options' => [
                    ['8', true],
                    ['6', false],
                    ['4', false],
                    ['0', false],
                ],
            ],
            [
                'name' => 'Q9. What is 60 × 8?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6 × 8 = 48, so 60 × 8 = 480.',
                'options' => [
                    ['480', true],
                    ['48', false],
                    ['408', false],
                    ['680', false],
                ],
            ],
            [
                'name' => 'Q10. What is 46 × 6?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '46 × 6 = (40 × 6) + (6 × 6) = 240 + 36 = 276.',
                'options' => [
                    ['276', true],
                    ['266', false],
                    ['286', false],
                    ['246', false],
                ],
            ],
            [
                'name' => 'Q11. Chippi sees 88 cow legs in a dairy farm. How many cows are there?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '88 ÷ 4 = 22 cows.',
                'options' => [
                    ['22 cows', true],
                    ['20 cows', false],
                    ['24 cows', false],
                    ['11 cows', false],
                ],
            ],
            [
                'name' => 'Q12. A fancy shop packs 800 rubber bands into packets of 4 rubber bands each. How many packets does it have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '800 ÷ 4 = 200 packets.',
                'options' => [
                    ['200 packets', true],
                    ['20 packets', false],
                    ['400 packets', false],
                    ['100 packets', false],
                ],
            ],
            [
                'name' => 'Q13. What is 300 × 9?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 × 9 = 27, so 300 × 9 = 2700.',
                'options' => [
                    ['2700', true],
                    ['270', false],
                    ['3900', false],
                    ['2100', false],
                ],
            ],
            [
                'name' => 'Q14. What is 356 × 5?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '356 × 5 = 1780.',
                'options' => [
                    ['1780', true],
                    ['1680', false],
                    ['1750', false],
                    ['1880', false],
                ],
            ],
            [
                'name' => 'Q15. What is 900 ÷ 3?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '900 ÷ 3 = 300.',
                'options' => [
                    ['300', true],
                    ['30', false],
                    ['3', false],
                    ['100', false],
                ],
            ],
            [
                'name' => 'Q16. Anu saves ₹45 every month. How much does she save in 6 months?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '45 × 6 = ₹270.',
                'options' => [
                    ['₹270', true],
                    ['₹240', false],
                    ['₹260', false],
                    ['₹300', false],
                ],
            ],
            [
                'name' => 'Q17. What is 507 × 7?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(500 × 7) + (7 × 7) = 3500 + 49 = 3549.',
                'options' => [
                    ['3549', true],
                    ['3509', false],
                    ['3547', false],
                    ['3449', false],
                ],
            ],
            [
                'name' => 'Q18. Which statement is NEVER TRUE?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Multiplying a whole number by 2 always gives an even number, so it never gives an odd number.',
                'options' => [
                    ['Multiplying a whole number by 2 gives an odd number', true],
                    ['Multiplying by 10 gives 0 in the ones digit', false],
                    ['The number immediately after an odd number is even', false],
                    ['Halving a number gives an even number', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 40 × 6 is ten times 4 × 6. Reason (R): 4 × 6 = 24 and 40 × 6 = 240.',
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
                'name' => 'Q20. Assertion (A): A frog jumping 3 steps from 0 will land on 67. Reason (R): 67 is not a multiple of 3.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (it will not land on 67), while R is true.',
                'options' => [
                    ['A is false, but R is true', true],
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                ],
            ],

            // Section B: Very Short Answer (Q21–Q25)
            [
                'name' => 'Q21. Find the smallest 3-digit multiple of 6 and state how many jumps of 6 steps reach it from 0.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Smallest 3-digit multiple of 6 is 102; 102 ÷ 6 = 17 jumps.',
                'options' => [
                    ['102; 17 jumps', true],
                    ['100; 16 jumps', false],
                    ['108; 18 jumps', false],
                    ['102; 16 jumps', false],
                ],
            ],
            [
                'name' => 'Q22. Double the numbers: (a) 32 and (b) 425.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 32 × 2 = 64; (b) 425 × 2 = 850.',
                'options' => [
                    ['(a) 64, (b) 850', true],
                    ['(a) 62, (b) 825', false],
                    ['(a) 64, (b) 800', false],
                    ['(a) 34, (b) 427', false],
                ],
            ],
            [
                'name' => 'Q23. Solve: (a) 5 × 4, (b) 50 × 4, and (c) 500 × 4.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 20, (b) 200, (c) 2000.',
                'options' => [
                    ['(a) 20, (b) 200, (c) 2000', true],
                    ['(a) 20, (b) 200, (c) 2500', false],
                    ['(a) 25, (b) 250, (c) 2500', false],
                    ['(a) 20, (b) 240, (c) 2400', false],
                ],
            ],
            [
                'name' => 'Q24. Divide: (a) 300 ÷ 3 and (b) 800 ÷ 4.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 100; (b) 200.',
                'options' => [
                    ['(a) 100, (b) 200', true],
                    ['(a) 10, (b) 20', false],
                    ['(a) 300, (b) 400', false],
                    ['(a) 100, (b) 400', false],
                ],
            ],
            [
                'name' => 'Q25. Solve: 45 × 9.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '45 × 9 = 405.',
                'options' => [
                    ['405', true],
                    ['395', false],
                    ['415', false],
                    ['450', false],
                ],
            ],

            // Section C: Short Answer (Q26–Q31)
            [
                'name' => 'Q26. "Dailyfresh" supermarket has strawberry boxes in 12 columns with 5 boxes in each column. Write the mathematical statement and total number of boxes. If 2 such trays are kept, how many boxes will there be?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '12 × 5 = 60 boxes in 1 tray; 2 × 60 = 120 boxes in 2 trays.',
                'options' => [
                    ['12 × 5 = 60 boxes; 120 boxes in 2 trays', true],
                    ['10 × 5 = 50 boxes; 100 boxes in 2 trays', false],
                    ['12 × 6 = 72 boxes; 144 boxes in 2 trays', false],
                    ['12 × 5 = 60 boxes; 90 boxes in 2 trays', false],
                ],
            ],
            [
                'name' => 'Q27. Solve: (a) 34 × 3, (b) 75 × 5, and (c) 50 × 9.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 102, (b) 375, (c) 450.',
                'options' => [
                    ['(a) 102, (b) 375, (c) 450', true],
                    ['(a) 92, (b) 375, (c) 450', false],
                    ['(a) 102, (b) 365, (c) 405', false],
                    ['(a) 112, (b) 375, (c) 490', false],
                ],
            ],
            [
                'name' => 'Q28. Complete the division patterns: (a) 3 ÷ 3, 30 ÷ 3, 300 ÷ 3; (b) 5 ÷ 5, 50 ÷ 5, 500 ÷ 5.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 1, 10, 100; (b) 1, 10, 100.',
                'options' => [
                    ['(a) 1, 10, 100; (b) 1, 10, 100', true],
                    ['(a) 3, 30, 300; (b) 5, 50, 500', false],
                    ['(a) 1, 10, 100; (b) 5, 10, 100', false],
                    ['(a) 0, 10, 100; (b) 0, 10, 100', false],
                ],
            ],
            [
                'name' => 'Q29. Divide 778 by 6 and state the quotient and remainder.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '778 ÷ 6 = 129 with remainder 4 (6 × 129 + 4 = 778).',
                'options' => [
                    ['Quotient = 129, Remainder = 4', true],
                    ['Quotient = 128, Remainder = 4', false],
                    ['Quotient = 129, Remainder = 2', false],
                    ['Quotient = 126, Remainder = 2', false],
                ],
            ],
            [
                'name' => 'Q30. A school has 465 students and gives 2 pencils each. Another school has 234 students who each contribute ₹5 for a mela. Find: (a) total pencils and (b) total money collected.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 465 × 2 = 930 pencils; (b) 234 × 5 = ₹1170.',
                'options' => [
                    ['(a) 930 pencils, (b) ₹1170', true],
                    ['(a) 920 pencils, (b) ₹1170', false],
                    ['(a) 930 pencils, (b) ₹1070', false],
                    ['(a) 830 pencils, (b) ₹1150', false],
                ],
            ],
            [
                'name' => 'Q31. Why can we get 0, 2, 4, 6, 8 in the ones place after doubling a whole number, but never 3, 5, 7, 9? Give two examples.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Doubling means multiplying by 2, which always produces an even number ending in 0, 2, 4, 6, or 8 (e.g., 15 × 2 = 30, 17 × 2 = 34).',
                'options' => [
                    ['Doubling multiplies by 2, always giving an even number (e.g., 15×2=30, 17×2=34)', true],
                    ['Doubling adds 2, which always gives an odd number', false],
                    ['Doubling only works for even numbers', false],
                    ['Doubling sometimes gives 5 in the ones place (e.g., 5×2=5)', false],
                ],
            ],

            // Section D: Long Answer (Q32–Q35)
            [
                'name' => 'Q32. Solve using the 100s, 10s, and 1s method: (a) 125 × 8 and (b) 174 × 6.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) (100×8) + (20×8) + (5×8) = 800 + 160 + 40 = 1000. (b) (100×6) + (70×6) + (4×6) = 600 + 420 + 24 = 1044.',
                'options' => [
                    ['(a) 1000, (b) 1044', true],
                    ['(a) 960, (b) 1044', false],
                    ['(a) 1000, (b) 1024', false],
                    ['(a) 1080, (b) 1064', false],
                ],
            ],
            [
                'name' => 'Q33. Solve: (a) 396 × 4, (b) 623 × 7, (c) 84 ÷ 7, and (d) 69 ÷ 3.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 1584; (b) 4361; (c) 12; (d) 23.',
                'options' => [
                    ['(a) 1584, (b) 4361, (c) 12, (d) 23', true],
                    ['(a) 1564, (b) 4361, (c) 12, (d) 23', false],
                    ['(a) 1584, (b) 4261, (c) 14, (d) 23', false],
                    ['(a) 1484, (b) 4361, (c) 12, (d) 21', false],
                ],
            ],
            [
                'name' => 'Q34. Solve the following division problems: (a) 245 children in 7 buses; (b) 259 people in rafts of 7; (c) 108 people in 9 boats; (d) 72 octopus legs (8 legs each).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 245 ÷ 7 = 35 children/bus; (b) 259 ÷ 7 = 37 rafts; (c) 108 ÷ 9 = 12 people/boat; (d) 72 ÷ 8 = 9 octopuses.',
                'options' => [
                    ['(a) 35, (b) 37, (c) 12, (d) 9', true],
                    ['(a) 34, (b) 37, (c) 12, (d) 8', false],
                    ['(a) 35, (b) 36, (c) 14, (d) 9', false],
                    ['(a) 35, (b) 37, (c) 9, (d) 12', false],
                ],
            ],
            [
                'name' => 'Q35. Explain the patterns in the 10 × 10 multiplication chart: (a) Why are row 7 and column 7 identical? (b) Which rows contain only even numbers? (c) How many even and odd numbers are in the entire 100-square chart?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Multiplication is commutative (7×n = n×7). (b) Even rows 2, 4, 6, 8, 10. (c) 75 even numbers and 25 odd numbers (only odd × odd gives odd).',
                'options' => [
                    ['(a) Order doesn\'t change product; (b) Rows 2, 4, 6, 8, 10; (c) 75 even, 25 odd', true],
                    ['(a) Order doesn\'t change product; (b) Rows 1, 3, 5, 7, 9; (c) 50 even, 50 odd', false],
                    ['(a) Addition is commutative; (b) Rows 2, 4, 6, 8, 10; (c) 80 even, 20 odd', false],
                    ['(a) Order doesn\'t change product; (b) Row 10 only; (c) 75 even, 25 odd', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Cat and Rat Chase): On a number track, the cat is at 6 and jumps 3 steps forward each turn, while the rat is at 12 and jumps 2 steps forward each turn. Answer: (i) Where are the cat and rat after 2 jumps? (ii) Where are they after 4 jumps? (iii) At which number and after how many jumps does the cat catch the rat?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) After 2 jumps: Cat at 12, Rat at 16. (ii) After 4 jumps: Cat at 18, Rat at 20. (iii) After 6 jumps, both are at 24.',
                'options' => [
                    ['(i) Cat 12, Rat 16; (ii) Cat 18, Rat 20; (iii) At 24 after 6 jumps', true],
                    ['(i) Cat 9, Rat 14; (ii) Cat 15, Rat 18; (iii) At 24 after 6 jumps', false],
                    ['(i) Cat 12, Rat 16; (ii) Cat 18, Rat 20; (iii) At 18 after 4 jumps', false],
                    ['(i) Cat 12, Rat 14; (ii) Cat 18, Rat 18; (iii) At 18 after 4 jumps', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Factory & Sports Packaging): A factory has 58 wheels for 3-wheeled tempos, and a sports store has 50 shuttlecocks packed 4 per box. Answer: (i) How many tempos can the factory make? (ii) How many full boxes of shuttlecocks can the store pack? (iii) How many wheels and shuttlecocks are left over altogether?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 58 ÷ 3 = 19 tempos (1 wheel left). (ii) 50 ÷ 4 = 12 boxes (2 shuttlecocks left). (iii) 1 wheel + 2 shuttlecocks = 3 items left.',
                'options' => [
                    ['(i) 19 tempos, (ii) 12 boxes, (iii) 1 wheel and 2 shuttlecocks (3 items)', true],
                    ['(i) 19 tempos, (ii) 12 boxes, (iii) 0 items left', false],
                    ['(i) 18 tempos, (ii) 12 boxes, (iii) 4 wheels and 2 shuttlecocks', false],
                    ['(i) 20 tempos, (ii) 13 boxes, (iii) 2 items', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Farm & Garden): Chippi counts 25 geese (2 legs each) and 12 sheep (4 legs each) near a pond, and 88 cow legs in a dairy farm. Answer: (i) How many legs do the 25 geese have? (ii) How many legs do the 12 sheep have? (iii) How many cows are in the dairy farm?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 25 × 2 = 50 legs. (ii) 12 × 4 = 48 legs. (iii) 88 ÷ 4 = 22 cows.',
                'options' => [
                    ['(i) 50 legs, (ii) 48 legs, (iii) 22 cows', true],
                    ['(i) 50 legs, (ii) 24 legs, (iii) 22 cows', false],
                    ['(i) 25 legs, (ii) 48 legs, (iii) 20 cows', false],
                    ['(i) 50 legs, (ii) 48 legs, (iii) 24 cows', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Equal Groups, Board Set-4', $questions);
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
