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

class Class5MathsChapter9CoconutFarmBoardSet2Seeder extends Seeder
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
                'name' => 'Q1. In a coconut array with 4 rows and 7 columns, what is the multiplication fact?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 rows × 7 columns = 28 coconuts.',
                'options' => [
                    ['4 × 7 = 28', true],
                    ['4 + 7 = 11', false],
                    ['5 × 7 = 35', false],
                    ['4 × 6 = 24', false],
                ],
            ],
            [
                'name' => 'Q2. What is 15 × 60?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '15 × 60 = 900.',
                'options' => [
                    ['900', true],
                    ['90', false],
                    ['9,000', false],
                    ['750', false],
                ],
            ],
            [
                'name' => 'Q3. What is 200 × 16?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '200 × 16 = 3,200.',
                'options' => [
                    ['3,200', true],
                    ['320', false],
                    ['1,600', false],
                    ['3,600', false],
                ],
            ],
            [
                'name' => 'Q4. What is the quotient of 500 ÷ 50?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '50 × 10 = 500, so 500 ÷ 50 = 10.',
                'options' => [
                    ['10', true],
                    ['100', false],
                    ['50', false],
                    ['5', false],
                ],
            ],
            [
                'name' => 'Q5. What is 3,300 ÷ 300?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '300 × 11 = 3,300, so 3,300 ÷ 300 = 11.',
                'options' => [
                    ['11', true],
                    ['110', false],
                    ['1,100', false],
                    ['10', false],
                ],
            ],
            [
                'name' => 'Q6. What is 2,200 ÷ 20?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2,200 ÷ 20 = 110.',
                'options' => [
                    ['110', true],
                    ['11', false],
                    ['1,100', false],
                    ['220', false],
                ],
            ],
            [
                'name' => 'Q7. Fill in the blank: _____ ÷ 10 = 610.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '610 × 10 = 6,100.',
                'options' => [
                    ['6,100', true],
                    ['61', false],
                    ['61,000', false],
                    ['600', false],
                ],
            ],
            [
                'name' => 'Q8. Fill in the blank: 870 ÷ _____ = 87.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '870 ÷ 10 = 87.',
                'options' => [
                    ['10', true],
                    ['100', false],
                    ['87', false],
                    ['1', false],
                ],
            ],
            [
                'name' => 'Q9. Solve mentally: 265 ÷ 5.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '265 = 250 + 15. 250 ÷ 5 = 50 and 15 ÷ 5 = 3. Total = 53.',
                'options' => [
                    ['53', true],
                    ['55', false],
                    ['51', false],
                    ['43', false],
                ],
            ],
            [
                'name' => 'Q10. Solve mentally by halving thrice: 168 ÷ 8.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '168 → 84 → 42 → 21.',
                'options' => [
                    ['21', true],
                    ['42', false],
                    ['24', false],
                    ['18', false],
                ],
            ],
            [
                'name' => 'Q11. Each bag holds 25 coconuts. How many bags are needed to pack 97 coconuts?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 bags hold 75 coconuts, and 1 more bag is needed for the remaining 22 coconuts. Total = 4 bags.',
                'options' => [
                    ['4 bags', true],
                    ['3 bags', false],
                    ['5 bags', false],
                    ['2 bags', false],
                ],
            ],
            [
                'name' => 'Q12. Find the remainder when 902 is divided by 16 (given 16 × 56 = 896).',
                'description' => $secA,
                'marks' => 1,
                'solution' => '902 − 896 = 6.',
                'options' => [
                    ['6', true],
                    ['4', false],
                    ['8', false],
                    ['10', false],
                ],
            ],
            [
                'name' => 'Q13. What is the quotient of 3,005 ÷ 5?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3,000 ÷ 5 = 600 and 5 ÷ 5 = 1, so 3,005 ÷ 5 = 601.',
                'options' => [
                    ['601', true],
                    ['61', false],
                    ['610', false],
                    ['6,001', false],
                ],
            ],
            [
                'name' => 'Q14. What are the quotient and remainder of 2,874 ÷ 14?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2,800 ÷ 14 = 200; 74 ÷ 14 = 5 R 4. So Q = 205, R = 4.',
                'options' => [
                    ['Q = 205, R = 4', true],
                    ['Q = 25, R = 4', false],
                    ['Q = 205, R = 14', false],
                    ['Q = 204, R = 18', false],
                ],
            ],
            [
                'name' => 'Q15. If 192 ÷ 4 = 48, what is 384 ÷ 4?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Doubling the dividend (192 to 384) with the same divisor doubles the quotient (48 to 96).',
                'options' => [
                    ['96', true],
                    ['24', false],
                    ['48', false],
                    ['192', false],
                ],
            ],
            [
                'name' => 'Q16. In 352 ÷ 11 = 32, what is 704 ÷ 22?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Doubling both dividend and divisor keeps the quotient unchanged at 32.',
                'options' => [
                    ['32', true],
                    ['64', false],
                    ['16', false],
                    ['128', false],
                ],
            ],
            [
                'name' => 'Q17. Complete the true statement: 63 + _____ = 74 − 4.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '74 − 4 = 70, and 63 + 7 = 70.',
                'options' => [
                    ['7', true],
                    ['11', false],
                    ['17', false],
                    ['6', false],
                ],
            ],
            [
                'name' => 'Q18. "In multiplication, doubling one number and halving the other keeps the product the same." This statement is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'For example, 15 × 60 = 30 × 30 = 900. This property is Always True.',
                'options' => [
                    ['Always True', true],
                    ['Sometimes True', false],
                    ['Never True', false],
                    ['False for even numbers', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 48 ÷ 3 = 4 × 4 is a true mathematical statement. Reason (R): Both sides evaluate to 16.',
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
                'name' => 'Q20. Assertion (A): Halving a number always leads to an even number. Reason (R): Half of 10 is 5, which is odd.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (it is only sometimes true), and R is true as a counterexample.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', true],
                ],
            ],

            // Section B: Very Short Answer (VSA) (Q21-Q25)
            [
                'name' => 'Q21. Write two division facts for 400 × 8 = 3,200.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '3,200 ÷ 8 = 400 and 3,200 ÷ 400 = 8.',
                'options' => [
                    ['3,200 ÷ 8 = 400 and 3,200 ÷ 400 = 8', true],
                    ['3,200 ÷ 40 = 80 and 3,200 ÷ 80 = 40', false],
                    ['400 ÷ 8 = 50 and 400 ÷ 50 = 8', false],
                    ['320 ÷ 8 = 40 and 320 ÷ 40 = 8', false],
                ],
            ],
            [
                'name' => 'Q22. Solve 4,824 ÷ 24 by splitting into convenient parts.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '4,824 = 4,800 + 24. 4,800 ÷ 24 = 200 and 24 ÷ 24 = 1. Total = 201.',
                'options' => [
                    ['201', true],
                    ['210', false],
                    ['21', false],
                    ['202', false],
                ],
            ],
            [
                'name' => 'Q23. Divide 75 by 8 and state the quotient and remainder.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '8 × 9 = 72, and 75 − 72 = 3. So Q = 9, R = 3.',
                'options' => [
                    ['Q = 9, R = 3', true],
                    ['Q = 8, R = 11', false],
                    ['Q = 9, R = 5', false],
                    ['Q = 10, R = 5', false],
                ],
            ],
            [
                'name' => 'Q24. Find 775 ÷ 25 and 796 ÷ 4.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '775 ÷ 25 = 31; 796 ÷ 4 = (800 − 4) ÷ 4 = 200 − 1 = 199.',
                'options' => [
                    ['31 and 199', true],
                    ['31 and 194', false],
                    ['35 and 199', false],
                    ['29 and 199', false],
                ],
            ],
            [
                'name' => 'Q25. Complete: _____ ÷ 9 = 16 ÷ 2.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '16 ÷ 2 = 8, and 72 ÷ 9 = 8.',
                'options' => [
                    ['72', true],
                    ['64', false],
                    ['81', false],
                    ['18', false],
                ],
            ],

            // Section C: Short Answer (SA) (Q26-Q31)
            [
                'name' => 'Q26. Divide 136 into 6 equal parts using place value and state the quotient and remainder.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '1 Hundred = 10 Tens; 10 + 3 = 13 Tens. 13 Tens ÷ 6 = 2 Tens (12 Tens), 1 Ten left = 10 Ones + 6 = 16 Ones. 16 ÷ 6 = 2 Ones, R = 4. Answer: Q = 22, R = 4.',
                'options' => [
                    ['Q = 22, R = 4', true],
                    ['Q = 22, R = 2', false],
                    ['Q = 23, R = 2', false],
                    ['Q = 21, R = 10', false],
                ],
            ],
            [
                'name' => 'Q27. Solve 9,805 ÷ 32 and verify using N = D × Q + R.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '9,805 ÷ 32 gives Q = 306 and R = 13. Check: 32 × 306 + 13 = 9,792 + 13 = 9,805.',
                'options' => [
                    ['Q = 306, R = 13', true],
                    ['Q = 36, R = 13', false],
                    ['Q = 306, R = 3', false],
                    ['Q = 305, R = 45', false],
                ],
            ],
            [
                'name' => 'Q28. Divide 767 by 26 and verify using N = D × Q + R.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '767 ÷ 26 gives Q = 29 and R = 13. Check: 26 × 29 + 13 = 754 + 13 = 767.',
                'options' => [
                    ['Q = 29, R = 13', true],
                    ['Q = 29, R = 3', false],
                    ['Q = 28, R = 39', false],
                    ['Q = 30, R = 13', false],
                ],
            ],
            [
                'name' => 'Q29. Using 192 ÷ 4 = 48, find (i) 192 ÷ 8, (ii) 384 ÷ 8, and (iii) 86 ÷ 2.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '192 ÷ 8 = 24; 384 ÷ 8 = 48; 86 ÷ 2 = 43.',
                'options' => [
                    ['(i) 24, (ii) 48, (iii) 43', true],
                    ['(i) 96, (ii) 48, (iii) 43', false],
                    ['(i) 24, (ii) 96, (iii) 42', false],
                    ['(i) 24, (ii) 48, (iii) 44', false],
                ],
            ],
            [
                'name' => 'Q30. Divide 934 by 12 and 829 by 23. State both quotients and remainders.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '934 ÷ 12 = 77 R 10 (12 × 77 + 10 = 934). 829 ÷ 23 = 36 R 1 (23 × 36 + 1 = 829).',
                'options' => [
                    ['77 R 10 and 36 R 1', true],
                    ['77 R 8 and 36 R 1', false],
                    ['78 R 2 and 35 R 24', false],
                    ['77 R 10 and 35 R 1', false],
                ],
            ],
            [
                'name' => 'Q31. Classify each statement as Always True, Sometimes True, or Never True: (i) Multiplication by an odd number gives an even number, (ii) Multiplying a number by 5 leads to 0 in the Ones place.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(i) Sometimes True (3 × 2 = 6 is even, 3 × 5 = 15 is odd). (ii) Sometimes True (5 × 4 = 20 ends in 0, 5 × 3 = 15 ends in 5).',
                'options' => [
                    ['(i) Sometimes True, (ii) Sometimes True', true],
                    ['(i) Always True, (ii) Always True', false],
                    ['(i) Never True, (ii) Sometimes True', false],
                    ['(i) Sometimes True, (ii) Never True', false],
                ],
            ],

            // Section D: Long Answer (LA) (Q32-Q35)
            [
                'name' => 'Q32. Rani expects 250 guests and wants to serve 1 samosa to each guest. Samosas come in packs of 6 or 8. How many packs of 6 are needed, how many packs of 8 are needed, and how many extra samosas remain in each option?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Packs of 6: 250 ÷ 6 = 41 R 4 → 42 packs = 252 samosas (2 extra). Packs of 8: 250 ÷ 8 = 31 R 2 → 32 packs = 256 samosas (6 extra).',
                'options' => [
                    ['42 packs of 6 (2 extra) or 32 packs of 8 (6 extra)', true],
                    ['41 packs of 6 (4 extra) or 31 packs of 8 (2 extra)', false],
                    ['42 packs of 6 (4 extra) or 32 packs of 8 (2 extra)', false],
                    ['40 packs of 6 (10 extra) or 30 packs of 8 (10 extra)', false],
                ],
            ],
            [
                'name' => 'Q33. Sofia has only ₹50 and ₹20 notes and needs to pay ₹520. Find how many possible combinations of (₹50 notes, ₹20 notes) make ₹520, and list the combinations with the maximum and minimum ₹50 notes.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Combinations of (₹50, ₹20): (10, 1), (8, 6), (6, 11), (4, 16), (2, 21), (0, 26) — 6 combinations total. Max ₹50 notes: 10 (with 1 ₹20); Min ₹50 notes: 0 (with 26 ₹20).',
                'options' => [
                    ['6 combinations; max (10, 1) and min (0, 26)', true],
                    ['5 combinations; max (10, 1) and min (2, 21)', false],
                    ['6 combinations; max (9, 3) and min (0, 26)', false],
                    ['4 combinations; max (8, 6) and min (2, 21)', false],
                ],
            ],
            [
                'name' => 'Q34. Solve and check using N = D × Q + R: (a) 8,900 ÷ 15, and (b) 9,876 ÷ 32.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 8,900 ÷ 15 = 593 R 5 (15 × 593 + 5 = 8,900). (b) 9,876 ÷ 32 = 308 R 20 (32 × 308 + 20 = 9,876).',
                'options' => [
                    ['(a) 593 R 5; (b) 308 R 20', true],
                    ['(a) 593 R 10; (b) 308 R 20', false],
                    ['(a) 592 R 20; (b) 308 R 12', false],
                    ['(a) 593 R 5; (b) 307 R 20', false],
                ],
            ],
            [
                'name' => 'Q35. To make 1 bookshelf, a carpenter needs 4 long panels, 8 short panels, 16 small clips, 4 large clips, and 32 screws. He has 264 long panels, 306 short panels, 2,400 small clips, 120 large clips, and 2,800 screws. How many complete bookshelves can he make, and which item limits him?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Long panels: 264 ÷ 4 = 66; Short panels: 306 ÷ 8 = 38 R 2; Small clips: 2,400 ÷ 16 = 150; Large clips: 120 ÷ 4 = 30; Screws: 2,800 ÷ 32 = 87 R 16. The smallest count is 30, limited by large clips.',
                'options' => [
                    ['30 bookshelves; limited by large clips', true],
                    ['38 bookshelves; limited by short panels', false],
                    ['66 bookshelves; limited by long panels', false],
                    ['87 bookshelves; limited by screws', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36-Q38)
            [
                'name' => 'Q36. Case Study 1 (Place Value Chart Patterns): Study the divisions: 40 ÷ 10 = 4, 400 ÷ 10 = 40, 4,000 ÷ 10 = 400, 1,400 ÷ 100 = 14, 440 ÷ 22 = 20. Answer: (i) What is 700 ÷ 70? (ii) What is 8,800 ÷ 88? (iii) What is 2,400 ÷ 24?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 700 ÷ 70 = 10; (ii) 8,800 ÷ 88 = 100; (iii) 2,400 ÷ 24 = 100.',
                'options' => [
                    ['(i) 10, (ii) 100, (iii) 100', true],
                    ['(i) 100, (ii) 10, (iii) 100', false],
                    ['(i) 10, (ii) 10, (iii) 10', false],
                    ['(i) 70, (ii) 100, (iii) 24', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Division Patterns): Given 340 ÷ 34 = 10, find: (i) 680 ÷ 17, (ii) 680 ÷ 34, (iii) 680 ÷ 68.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '680 ÷ 17 = 40; 680 ÷ 34 = 20; 680 ÷ 68 = 10.',
                'options' => [
                    ['(i) 40, (ii) 20, (iii) 10', true],
                    ['(i) 20, (ii) 40, (iii) 10', false],
                    ['(i) 40, (ii) 10, (iii) 20', false],
                    ['(i) 30, (ii) 20, (iii) 10', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Missing Information Problems): Identify the missing information or solve: (i) A fruit vendor sells 6 baskets of 12 mangoes each. What is missing to find total earnings? (ii) A school has 8 classrooms with equal desks. What is missing to find desks per classroom? (iii) A restaurant earns ₹6,250 from 125 plates of idlis. What does 6,250 ÷ 125 give?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Price per mango/basket; (ii) Total number of desks in the school; (iii) Cost of 1 plate of idlis (₹50), not idlis per plate.',
                'options' => [
                    ['(i) Price per mango/basket, (ii) Total desks, (iii) Cost per plate (₹50)', true],
                    ['(i) Number of mangoes, (ii) Number of classrooms, (iii) Number of idlis', false],
                    ['(i) Price per mango, (ii) Total students, (iii) Idlis per plate', false],
                    ['(i) Number of baskets, (ii) Total desks, (iii) Cost per plate (₹50)', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Coconut Farm, Board Set-2', $questions);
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
