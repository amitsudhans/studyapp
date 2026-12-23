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

class Class5MathsChapter9CoconutFarmBoardSet3Seeder extends Seeder
{
    public function run(): void
    {
        $admin = User::whereHas('profile', fn ($q) => $q->where('type', 3))->first()
            ?? User::find(2);

        $syllabus = Syllabus::firstOrCreate(['name' => 'CBSE/NCERT']);
        $standard = Standard::firstOrCreate(
            ['name' => 'Class 5', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Chapter 9: Coconut Farm', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
            ['syllabus_id' => $syllabus->id]
        );

        $secA = 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)';
        $secB = 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)';
        $secC = 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)';
        $secD = 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)';
        $secE = 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)';

        $questions = [
            // Section A: MCQs (Q1-Q18) & Assertion-Reason (Q19-Q20)
            [
                'name' => 'Q1. If 36 × 2 = 72, which division fact is true?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'From 36 × 2 = 72, we get 72 ÷ 2 = 36 and 72 ÷ 36 = 2.',
                'options' => [
                    ['72 ÷ 2 = 36', true],
                    ['72 ÷ 3 = 36', false],
                    ['36 ÷ 2 = 72', false],
                    ['72 ÷ 36 = 3', false],
                ],
            ],
            [
                'name' => 'Q2. What is 80 ÷ 4?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '80 ÷ 4 = 20.',
                'options' => [
                    ['20', true],
                    ['40', false],
                    ['10', false],
                    ['200', false],
                ],
            ],
            [
                'name' => 'Q3. What is 1,600 ÷ 4?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '16 ÷ 4 = 4, so 1,600 ÷ 4 = 400.',
                'options' => [
                    ['400', true],
                    ['40', false],
                    ['4', false],
                    ['4,000', false],
                ],
            ],
            [
                'name' => 'Q4. What is 3,700 ÷ 37?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '37 × 100 = 3,700, so 3,700 ÷ 37 = 100.',
                'options' => [
                    ['100', true],
                    ['10', false],
                    ['1,000', false],
                    ['37', false],
                ],
            ],
            [
                'name' => 'Q5. Fill in the blank: _____ ÷ 100 = 72.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '72 × 100 = 7,200.',
                'options' => [
                    ['7,200', true],
                    ['720', false],
                    ['72,000', false],
                    ['702', false],
                ],
            ],
            [
                'name' => 'Q6. Fill in the blank: 200 ÷ _____ = 2.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '200 ÷ 100 = 2.',
                'options' => [
                    ['100', true],
                    ['10', false],
                    ['20', false],
                    ['1,000', false],
                ],
            ],
            [
                'name' => 'Q7. Solve mentally using 1,560 = 1,600 − 40: what is 1,560 ÷ 8?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1,600 ÷ 8 = 200 and 40 ÷ 8 = 5. So 200 − 5 = 195.',
                'options' => [
                    ['195', true],
                    ['205', false],
                    ['185', false],
                    ['190', false],
                ],
            ],
            [
                'name' => 'Q8. What is 64 ÷ 4?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Half of 64 is 32; half of 32 is 16.',
                'options' => [
                    ['16', true],
                    ['32', false],
                    ['8', false],
                    ['14', false],
                ],
            ],
            [
                'name' => 'Q9. What is 1,212 ÷ 6?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1,200 ÷ 6 = 200 and 12 ÷ 6 = 2, so 1,212 ÷ 6 = 202.',
                'options' => [
                    ['202', true],
                    ['22', false],
                    ['220', false],
                    ['201', false],
                ],
            ],
            [
                'name' => 'Q10. What is 9,648 ÷ 48?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '9,600 ÷ 48 = 200 and 48 ÷ 48 = 1, so 9,648 ÷ 48 = 201.',
                'options' => [
                    ['201', true],
                    ['21', false],
                    ['210', false],
                    ['202', false],
                ],
            ],
            [
                'name' => 'Q11. What is the remainder when 8,900 is divided by 15?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '15 × 593 = 8,895; 8,900 − 8,895 = 5.',
                'options' => [
                    ['5', true],
                    ['10', false],
                    ['0', false],
                    ['3', false],
                ],
            ],
            [
                'name' => 'Q12. What is 9,045 ÷ 5?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '9,000 ÷ 5 = 1,800 and 45 ÷ 5 = 9, so 1,809.',
                'options' => [
                    ['1,809', true],
                    ['1,890', false],
                    ['189', false],
                    ['1,801', false],
                ],
            ],
            [
                'name' => 'Q13. What is 7,008 ÷ 3?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '7,008 ÷ 3 = 2,336.',
                'options' => [
                    ['2,336', true],
                    ['2,306', false],
                    ['2,332', false],
                    ['2,036', false],
                ],
            ],
            [
                'name' => 'Q14. What is 8,704 ÷ 32?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '32 × 272 = 8,704, so quotient is 272 with remainder 0.',
                'options' => [
                    ['272', true],
                    ['262', false],
                    ['274', false],
                    ['282', false],
                ],
            ],
            [
                'name' => 'Q15. If 352 ÷ 11 = 32, what is 1,408 ÷ 44?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both dividend and divisor are multiplied by 4, so the quotient stays 32.',
                'options' => [
                    ['32', true],
                    ['64', false],
                    ['128', false],
                    ['16', false],
                ],
            ],
            [
                'name' => 'Q16. In Munshi Lal’s table, Radish costs ₹26 per kg and 78 kg is supplied. What is the total amount?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '26 × 78 = ₹2,028.',
                'options' => [
                    ['₹2,028', true],
                    ['₹2,008', false],
                    ['₹1,928', false],
                    ['₹2,128', false],
                ],
            ],
            [
                'name' => 'Q17. Which statement is False?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '89 − 9 = 80, whereas 90 + 0 = 90. Since 80 ≠ 90, 89 − 9 = 90 + 0 is False.',
                'options' => [
                    ['89 − 9 = 90 + 0', true],
                    ['8 × 9 = 70 + 2', false],
                    ['48 ÷ 3 = 4 × 4', false],
                    ['25 + 10 = 45 − 10', false],
                ],
            ],
            [
                'name' => 'Q18. "Adding 10 to a number gives a multiple of ten." This statement is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'It is true if the number is a multiple of 10 (e.g., 20 + 10 = 30), but false otherwise (e.g., 15 + 10 = 25). So it is Sometimes True.',
                'options' => [
                    ['Sometimes True', true],
                    ['Always True', false],
                    ['Never True', false],
                    ['Always False', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 9,324 ÷ 4 = 2,331 with remainder 0. Reason (R): 4 × 2,331 = 9,324.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R correctly explains A.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', false],
                ],
            ],
            [
                'name' => 'Q20. Assertion (A): 25 + 10 = 45 − 10 is a false statement. Reason (R): Both sides equal 35.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (since 35 = 35, the statement is true), and R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', true],
                ],
            ],

            // Section B: Very Short Answer (VSA) (Q21-Q25)
            [
                'name' => 'Q21. Find 256 ÷ 4 and 545 ÷ 5.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '256 ÷ 4 = 64; 545 ÷ 5 = 109.',
                'options' => [
                    ['64 and 109', true],
                    ['64 and 19', false],
                    ['54 and 109', false],
                    ['62 and 109', false],
                ],
            ],
            [
                'name' => 'Q22. Fill in the blanks: (a) _____ ÷ 100 = 10, (b) 130 ÷ _____ = 13.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 1,000 ÷ 100 = 10; (b) 130 ÷ 10 = 13.',
                'options' => [
                    ['(a) 1,000, (b) 10', true],
                    ['(a) 100, (b) 10', false],
                    ['(a) 1,000, (b) 100', false],
                    ['(a) 10,000, (b) 10', false],
                ],
            ],
            [
                'name' => 'Q23. Find 147 ÷ 7 and 648 ÷ 12.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '147 ÷ 7 = 21; 648 ÷ 12 = 54.',
                'options' => [
                    ['21 and 54', true],
                    ['21 and 52', false],
                    ['27 and 54', false],
                    ['21 and 44', false],
                ],
            ],
            [
                'name' => 'Q24. Divide 506 by 5 and identify the quotient and remainder.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '506 = 5 × 101 + 1, so Q = 101, R = 1.',
                'options' => [
                    ['Q = 101, R = 1', true],
                    ['Q = 11, R = 1', false],
                    ['Q = 101, R = 0', false],
                    ['Q = 100, R = 6', false],
                ],
            ],
            [
                'name' => 'Q25. Divide 876 by 6.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '876 ÷ 6 = 146.',
                'options' => [
                    ['146', true],
                    ['144', false],
                    ['136', false],
                    ['156', false],
                ],
            ],

            // Section C: Short Answer (SA) (Q26-Q31)
            [
                'name' => 'Q26. Divide 283 by 8 and 745 by 5, and state both quotients and remainders.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '283 ÷ 8 = 35 R 3 (8 × 35 + 3 = 283); 745 ÷ 5 = 149 R 0.',
                'options' => [
                    ['35 R 3 and 149 R 0', true],
                    ['35 R 5 and 149 R 0', false],
                    ['34 R 11 and 149 R 0', false],
                    ['35 R 3 and 148 R 5', false],
                ],
            ],
            [
                'name' => 'Q27. Divide 530 by 41 and verify using N = D × Q + R.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '530 ÷ 41 gives Q = 12, R = 38. Check: 41 × 12 + 38 = 492 + 38 = 530.',
                'options' => [
                    ['Q = 12, R = 38', true],
                    ['Q = 13, R = 3', false],
                    ['Q = 12, R = 28', false],
                    ['Q = 11, R = 79', false],
                ],
            ],
            [
                'name' => 'Q28. Divide 1,034 by 4 and 2,504 by 7. State both quotients and remainders.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '1,034 ÷ 4 = 258 R 2; 2,504 ÷ 7 = 357 R 5.',
                'options' => [
                    ['258 R 2 and 357 R 5', true],
                    ['258 R 2 and 357 R 3', false],
                    ['256 R 2 and 357 R 5', false],
                    ['258 R 0 and 357 R 5', false],
                ],
            ],
            [
                'name' => 'Q29. Divide 7,506 by 24 and check with N = D × Q + R.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '7,506 ÷ 24 = 312 R 18. Check: 24 × 312 + 18 = 7,488 + 18 = 7,506.',
                'options' => [
                    ['Q = 312, R = 18', true],
                    ['Q = 312, R = 12', false],
                    ['Q = 313, R = 6', false],
                    ['Q = 302, R = 18', false],
                ],
            ],
            [
                'name' => 'Q30. Divide 918 by 8 and 8,126 by 7.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '918 ÷ 8 = 114 R 6; 8,126 ÷ 7 = 1,160 R 6.',
                'options' => [
                    ['114 R 6 and 1,160 R 6', true],
                    ['114 R 4 and 1,160 R 6', false],
                    ['114 R 6 and 1,160 R 2', false],
                    ['115 R 2 and 1,160 R 6', false],
                ],
            ],
            [
                'name' => 'Q31. Divide 705 by 18 and 5,074 by 21.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '705 ÷ 18 = 39 R 3; 5,074 ÷ 21 = 241 R 13.',
                'options' => [
                    ['39 R 3 and 241 R 13', true],
                    ['39 R 5 and 241 R 13', false],
                    ['39 R 3 and 241 R 3', false],
                    ['38 R 21 and 241 R 13', false],
                ],
            ],

            // Section D: Long Answer (LA) (Q32-Q35)
            [
                'name' => 'Q32. Complete the division patterns: (a) 170 ÷ 17, (b) 384 ÷ 8 (given 192 ÷ 4 = 48), (c) 704 ÷ 11 (given 352 ÷ 11 = 32), (d) 352 ÷ 22.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '170 ÷ 17 = 10; 384 ÷ 8 = 48; 704 ÷ 11 = 64; 352 ÷ 22 = 16.',
                'options' => [
                    ['(a) 10, (b) 48, (c) 64, (d) 16', true],
                    ['(a) 10, (b) 24, (c) 64, (d) 16', false],
                    ['(a) 10, (b) 48, (c) 32, (d) 16', false],
                    ['(a) 10, (b) 48, (c) 64, (d) 32', false],
                ],
            ],
            [
                'name' => 'Q33. Divide 6,790 by 45 and 888 by 67, and check both using N = D × Q + R.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '6,790 ÷ 45 = 150 R 40 (45 × 150 + 40 = 6,790). 888 ÷ 67 = 13 R 17 (67 × 13 + 17 = 888).',
                'options' => [
                    ['150 R 40 and 13 R 17', true],
                    ['150 R 40 and 13 R 7', false],
                    ['150 R 30 and 13 R 17', false],
                    ['151 R 5 and 13 R 17', false],
                ],
            ],
            [
                'name' => 'Q34. In Munshi Lal’s vegetable record, Cabbage costs ₹32/kg for 56 kg, Potato costs ₹20/kg for ₹2,240, and Green peas total ₹3,125 for 125 kg. Find the Cabbage amount, Potato quantity, and Green peas rate per kg.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Cabbage = 32 × 56 = ₹1,792; Potato qty = 2,240 ÷ 20 = 112 kg; Green peas rate = 3,125 ÷ 125 = ₹25/kg.',
                'options' => [
                    ['Cabbage ₹1,792; Potato 112 kg; Peas ₹25/kg', true],
                    ['Cabbage ₹1,692; Potato 112 kg; Peas ₹25/kg', false],
                    ['Cabbage ₹1,792; Potato 110 kg; Peas ₹25/kg', false],
                    ['Cabbage ₹1,792; Potato 112 kg; Peas ₹35/kg', false],
                ],
            ],
            [
                'name' => 'Q35. Evaluate: (a) 8 × 9 = 70 + 2, (b) 20 − 6 = 7 × 3, (c) 48 ÷ 3 = 4 × 4, (d) 89 − 9 = 90 + 0, (e) 25 + 10 = 45 − 10 as True (T) or False (F).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 72 = 72 (T), (b) 14 ≠ 21 (F), (c) 16 = 16 (T), (d) 80 ≠ 90 (F), (e) 35 = 35 (T).',
                'options' => [
                    ['(a) T, (b) F, (c) T, (d) F, (e) T', true],
                    ['(a) T, (b) T, (c) T, (d) F, (e) T', false],
                    ['(a) T, (b) F, (c) F, (d) F, (e) T', false],
                    ['(a) F, (b) F, (c) T, (d) F, (e) T', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36-Q38)
            [
                'name' => 'Q36. Case Study 1 (Susie & Sunitha’s Oil Mill): Using 4,376 coconuts, they extract 1 l of oil from 8 coconuts. Answer: (i) How many litres of oil do they extract? (ii) What is 547 × 175 if sold at ₹175/l? (iii) How many coconuts are needed for 100 l of oil?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 4,376 ÷ 8 = 547 l; (ii) ₹95,725; (iii) 100 × 8 = 800 coconuts.',
                'options' => [
                    ['(i) 547 l, (ii) ₹95,725, (iii) 800 coconuts', true],
                    ['(i) 547 l, (ii) ₹95,625, (iii) 800 coconuts', false],
                    ['(i) 542 l, (ii) ₹94,850, (iii) 800 coconuts', false],
                    ['(i) 547 l, (ii) ₹95,725, (iii) 400 coconuts', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Ibrahim’s Coconut Stall): Ibrahim sells tender coconuts at ₹35 each for total ₹8,890, having bought them at ₹20 each. Answer: (i) How many coconuts did he sell? (ii) What was his buying cost? (iii) What was his profit/extra money?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 8,890 ÷ 35 = 254; (ii) 254 × 20 = ₹5,080; (iii) 8,890 − 5,080 = ₹3,810.',
                'options' => [
                    ['(i) 254, (ii) ₹5,080, (iii) ₹3,810', true],
                    ['(i) 254, (ii) ₹5,080, (iii) ₹3,910', false],
                    ['(i) 244, (ii) ₹4,880, (iii) ₹4,010', false],
                    ['(i) 254, (ii) ₹5,180, (iii) ₹3,710', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Diwali Gift Distribution): An electric store owner distributes ₹5,500 equally among 5 employees. Answer: (i) How much does each of the 5 employees get? (ii) If distributed among 10 employees, how much does each get? (iii) Total money needed if 10 employees must each get the original share.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 5,500 ÷ 5 = ₹1,100; (ii) 5,500 ÷ 10 = ₹550; (iii) 10 × 1,100 = ₹11,000.',
                'options' => [
                    ['(i) ₹1,100, (ii) ₹550, (iii) ₹11,000', true],
                    ['(i) ₹1,100, (ii) ₹500, (iii) ₹10,000', false],
                    ['(i) ₹1,000, (ii) ₹550, (iii) ₹11,000', false],
                    ['(i) ₹1,100, (ii) ₹550, (iii) ₹5,500', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Coconut Farm, Board Set-3', $questions);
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
