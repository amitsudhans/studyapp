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

class Class4MathsChapter9EqualGroupsBoardSet5Seeder extends Seeder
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
                'name' => 'Q1. A frog jumps 3 steps at a time starting from 0. Which of these numbers will it touch?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '18 = 3 × 6, so 18 is a multiple of 3.',
                'options' => [
                    ['18', true],
                    ['17', false],
                    ['22', false],
                    ['67', false],
                ],
            ],
            [
                'name' => 'Q2. How many times does the rabbit (6 steps per jump) jump to reach 48?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '48 ÷ 6 = 8 jumps.',
                'options' => [
                    ['8 jumps', true],
                    ['6 jumps', false],
                    ['12 jumps', false],
                    ['4 jumps', false],
                ],
            ],
            [
                'name' => 'Q3. Which of the following is a common multiple of 3, 4, and 6?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '12 is divisible by 3, 4, and 6.',
                'options' => [
                    ['12', true],
                    ['18', false],
                    ['16', false],
                    ['20', false],
                ],
            ],
            [
                'name' => 'Q4. What is the product of 10 × 3?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 × 3 = 30.',
                'options' => [
                    ['30', true],
                    ['13', false],
                    ['300', false],
                    ['60', false],
                ],
            ],
            [
                'name' => 'Q5. How many cupcakes can Radha bake in one tray of 18 cupcakes? If she bakes 108 cupcakes, how many trays did she use?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '108 ÷ 18 = 6 trays.',
                'options' => [
                    ['6 trays', true],
                    ['4 trays', false],
                    ['5 trays', false],
                    ['9 trays', false],
                ],
            ],
            [
                'name' => 'Q6. Double of 150 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '150 × 2 = 300.',
                'options' => [
                    ['300', true],
                    ['250', false],
                    ['200', false],
                    ['350', false],
                ],
            ],
            [
                'name' => 'Q7. If doubled flowers are 500, how many flowers were there before doubling?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '500 ÷ 2 = 250.',
                'options' => [
                    ['250', true],
                    ['1000', false],
                    ['200', false],
                    ['150', false],
                ],
            ],
            [
                'name' => 'Q8. What is the ones digit of 11 × 8, 12 × 8, and 13 × 8 respectively?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '11×8 = 88 (8), 12×8 = 96 (6), 13×8 = 104 (4).',
                'options' => [
                    ['8, 6, 4', true],
                    ['6, 4, 2', false],
                    ['8, 4, 2', false],
                    ['4, 6, 8', false],
                ],
            ],
            [
                'name' => 'Q9. What is 200 × 3?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 × 3 = 6, so 200 × 3 = 600.',
                'options' => [
                    ['600', true],
                    ['60', false],
                    ['203', false],
                    ['6000', false],
                ],
            ],
            [
                'name' => 'Q10. What is 400 × 2?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '400 × 2 = 800.',
                'options' => [
                    ['800', true],
                    ['80', false],
                    ['402', false],
                    ['200', false],
                ],
            ],
            [
                'name' => 'Q11. How many legs do 25 geese and 12 sheep have together?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(25 × 2) + (12 × 4) = 50 + 48 = 98 legs.',
                'options' => [
                    ['98', true],
                    ['74', false],
                    ['88', false],
                    ['96', false],
                ],
            ],
            [
                'name' => 'Q12. What is 75 × 5?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(70 × 5) + (5 × 5) = 350 + 25 = 375.',
                'options' => [
                    ['375', true],
                    ['355', false],
                    ['365', false],
                    ['385', false],
                ],
            ],
            [
                'name' => 'Q13. What is 623 × 7?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(600 × 7) + (20 × 7) + (3 × 7) = 4200 + 140 + 21 = 4361.',
                'options' => [
                    ['4361', true],
                    ['4351', false],
                    ['4261', false],
                    ['4461', false],
                ],
            ],
            [
                'name' => 'Q14. What is 800 ÷ 4?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '800 ÷ 4 = 200.',
                'options' => [
                    ['200', true],
                    ['20', false],
                    ['400', false],
                    ['100', false],
                ],
            ],
            [
                'name' => 'Q15. What is 100 ÷ 2?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '100 ÷ 2 = 50.',
                'options' => [
                    ['50', true],
                    ['20', false],
                    ['25', false],
                    ['10', false],
                ],
            ],
            [
                'name' => 'Q16. Anu saves ₹270 in 6 months. If she distributes ₹270 equally among 3 friends, how much does each get?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '270 ÷ 3 = ₹90.',
                'options' => [
                    ['₹90', true],
                    ['₹45', false],
                    ['₹30', false],
                    ['₹60', false],
                ],
            ],
            [
                'name' => 'Q17. What is 635 ÷ 5?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '635 ÷ 5 = 127.',
                'options' => [
                    ['127', true],
                    ['125', false],
                    ['137', false],
                    ['117', false],
                ],
            ],
            [
                'name' => 'Q18. Which statement is SOMETIMES TRUE?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Multiplying a number by 5 gives 5 in the ones digit for odd numbers (5×3=15) and 0 for even numbers (5×2=10), so it is sometimes true.',
                'options' => [
                    ['Multiplying a number by 5 gives a number with 5 in the ones digit', true],
                    ['Multiplying by 10 gives 0 in the ones digit', false],
                    ['Multiplying a number by 2 gives an odd number', false],
                    ['Adding 0 to a number increases the number by 1', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 900 shared equally among 3 children gives ₹300 each. Reason (R): 9 ÷ 3 = 3, so 900 ÷ 3 = 300.',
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
                'name' => 'Q20. Assertion (A): 50 shuttlecocks can be packed completely into boxes of 4 with none left over. Reason (R): 4 × 12 = 48, leaving 2 shuttlecocks.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (2 shuttlecocks are left over), while R is true.',
                'options' => [
                    ['A is false, but R is true', true],
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                ],
            ],

            // Section B: Very Short Answer (Q21–Q25)
            [
                'name' => 'Q21. Will a frog jumping 3 steps at a time from 0 touch 67? Give a reason.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'No, because 67 is not a multiple of 3 (3 × 22 = 66 and 3 × 23 = 69).',
                'options' => [
                    ['No, because 67 is not a multiple of 3 (66 and 69 are touched)', true],
                    ['Yes, after 22 jumps', false],
                    ['Yes, because 67 ends in 7', false],
                    ['No, because the frog stops at 18', false],
                ],
            ],
            [
                'name' => 'Q22. Double: (a) 199 and (b) 500.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 199 × 2 = 398; (b) 500 × 2 = 1000.',
                'options' => [
                    ['(a) 398, (b) 1000', true],
                    ['(a) 388, (b) 1000', false],
                    ['(a) 398, (b) 250', false],
                    ['(a) 298, (b) 5000', false],
                ],
            ],
            [
                'name' => 'Q23. Solve: (a) 100 × 2, (b) 200 × 2, and (c) 100 × 4.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 200, (b) 400, (c) 400.',
                'options' => [
                    ['(a) 200, (b) 400, (c) 400', true],
                    ['(a) 20, (b) 40, (c) 40', false],
                    ['(a) 200, (b) 200, (c) 400', false],
                    ['(a) 102, (b) 202, (c) 104', false],
                ],
            ],
            [
                'name' => 'Q24. Divide: (a) 600 ÷ 6 and (b) 259 ÷ 7.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 100; (b) 37.',
                'options' => [
                    ['(a) 100, (b) 37', true],
                    ['(a) 10, (b) 37', false],
                    ['(a) 100, (b) 35', false],
                    ['(a) 60, (b) 36', false],
                ],
            ],
            [
                'name' => 'Q25. Raju makes 8 auto trips in a day. Which of these can be calculated from this fact alone: (a) trips in 7 days, or (b) time taken for one trip?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Only (a) trips in 7 days (8 × 7 = 56 trips) can be calculated; time per trip is not given.',
                'options' => [
                    ['(a) Trips in 7 days (56 trips) can be calculated; (b) cannot', true],
                    ['Both (a) and (b) can be calculated', false],
                    ['Only (b) can be calculated', false],
                    ['Neither (a) nor (b) can be calculated', false],
                ],
            ],

            // Section C: Short Answer (Q26–Q31)
            [
                'name' => 'Q26. How many times does each animal jump to reach 48: (a) Squirrel (4 steps), (b) Rabbit (6 steps), (c) Kangaroo (8 steps)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 48 ÷ 4 = 12 jumps; (b) 48 ÷ 6 = 8 jumps; (c) 48 ÷ 8 = 6 jumps.',
                'options' => [
                    ['(a) 12, (b) 8, (c) 6', true],
                    ['(a) 12, (b) 6, (c) 8', false],
                    ['(a) 16, (b) 8, (c) 6', false],
                    ['(a) 10, (b) 8, (c) 4', false],
                ],
            ],
            [
                'name' => 'Q27. Solve using 100s, 10s, and 1s: 174 × 6.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '100 × 6 = 600; 70 × 6 = 420; 4 × 6 = 24; Total = 600 + 420 + 24 = 1044.',
                'options' => [
                    ['600 + 420 + 24 = 1044', true],
                    ['600 + 420 + 16 = 1036', false],
                    ['600 + 350 + 24 = 974', false],
                    ['100 + 70 + 24 = 194', false],
                ],
            ],
            [
                'name' => 'Q28. Solve: (a) 396 × 4 and (b) 94 × 5.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 396 × 4 = 1584; (b) 94 × 5 = 470.',
                'options' => [
                    ['(a) 1584, (b) 470', true],
                    ['(a) 1564, (b) 470', false],
                    ['(a) 1584, (b) 450', false],
                    ['(a) 1484, (b) 460', false],
                ],
            ],
            [
                'name' => 'Q29. Divide: (a) 93 ÷ 6 and (b) 83 ÷ 3 (write quotient and remainder for each).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 93 ÷ 6 = 15 R 3; (b) 83 ÷ 3 = 27 R 2.',
                'options' => [
                    ['(a) 15 R 3, (b) 27 R 2', true],
                    ['(a) 15 R 2, (b) 27 R 3', false],
                    ['(a) 14 R 9, (b) 27 R 2', false],
                    ['(a) 16 R 3, (b) 28 R 1', false],
                ],
            ],
            [
                'name' => 'Q30. Solve: (a) 3 × 4, 30 × 4, 300 × 4; (b) 3 × 5, 30 × 5, 300 × 5.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 12, 120, 1200; (b) 15, 150, 1500.',
                'options' => [
                    ['(a) 12, 120, 1200; (b) 15, 150, 1500', true],
                    ['(a) 12, 120, 1200; (b) 15, 105, 1005', false],
                    ['(a) 7, 70, 700; (b) 8, 80, 800', false],
                    ['(a) 12, 102, 1002; (b) 15, 150, 1500', false],
                ],
            ],
            [
                'name' => 'Q31. Explain why row 7 and column 7 of the 10 × 10 multiplication chart have the exact same numbers.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Because multiplication is commutative: 7 × n equals n × 7 for every number n from 1 to 10.',
                'options' => [
                    ['Because 7 × n = n × 7 (order of multiplication does not change the product)', true],
                    ['Because 7 is an even number', false],
                    ['Because all numbers in row 7 are odd', false],
                    ['Because 7 + n = n × 7', false],
                ],
            ],

            // Section D: Long Answer (Q32–Q35)
            [
                'name' => 'Q32. Solve the following: (a) 514 × 8, (b) 356 × 5, (c) 623 × 7, and (d) 439 × 4.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 4112; (b) 1780; (c) 4361; (d) 1756.',
                'options' => [
                    ['(a) 4112, (b) 1780, (c) 4361, (d) 1756', true],
                    ['(a) 4102, (b) 1780, (c) 4361, (d) 1746', false],
                    ['(a) 4112, (b) 1680, (c) 4261, (d) 1756', false],
                    ['(a) 4112, (b) 1780, (c) 4351, (d) 1656', false],
                ],
            ],
            [
                'name' => 'Q33. Solve: (a) 245 ÷ 7, (b) 259 ÷ 7, (c) 635 ÷ 5, and (d) 778 ÷ 6 (with remainder).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 35; (b) 37; (c) 127; (d) 129 R 4.',
                'options' => [
                    ['(a) 35, (b) 37, (c) 127, (d) 129 R 4', true],
                    ['(a) 35, (b) 36, (c) 127, (d) 129 R 4', false],
                    ['(a) 34, (b) 37, (c) 125, (d) 129 R 4', false],
                    ['(a) 35, (b) 37, (c) 127, (d) 128 R 10', false],
                ],
            ],
            [
                'name' => 'Q34. Use the partial quotient method to divide: (a) 58 ÷ 3 (tempo wheels) and (b) 88 ÷ 4 (cow legs).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 58 ÷ 3: 10+5+3+1 = 19 tempos, 1 wheel left. (b) 88 ÷ 4: 10+10+2 = 22 cows, 0 legs left.',
                'options' => [
                    ['(a) 19 tempos, 1 wheel left; (b) 22 cows, 0 legs left', true],
                    ['(a) 18 tempos, 4 wheels left; (b) 22 cows, 0 legs left', false],
                    ['(a) 19 tempos, 1 wheel left; (b) 20 cows, 8 legs left', false],
                    ['(a) 20 tempos, 2 wheels left; (b) 21 cows, 4 legs left', false],
                ],
            ],
            [
                'name' => 'Q35. A school organises two activities: (1) 465 students receive 2 pencils each, and (2) 234 students contribute ₹5 each for a mela. (a) Find the total pencils bought. (b) Find the total money collected. (c) If 108 cupcakes are baked in trays of 18 for the mela, how many trays are baked?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 465 × 2 = 930 pencils. (b) 234 × 5 = ₹1170. (c) 108 ÷ 18 = 6 trays.',
                'options' => [
                    ['(a) 930 pencils, (b) ₹1170, (c) 6 trays', true],
                    ['(a) 920 pencils, (b) ₹1170, (c) 6 trays', false],
                    ['(a) 930 pencils, (b) ₹1070, (c) 5 trays', false],
                    ['(a) 930 pencils, (b) ₹1170, (c) 8 trays', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Equal Sharing of Money): ₹30 is shared equally among 3 children, and ₹900 is shared equally among 3 children. Later, Anu saves ₹45 per month for 6 months and shares it equally among 6 friends. Answer: (i) How much does each child get from ₹30? (ii) How much does each child get from ₹900? (iii) How much does each of Anu\'s 6 friends get?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 30 ÷ 3 = ₹10. (ii) 900 ÷ 3 = ₹300. (iii) (45 × 6) ÷ 6 = ₹45.',
                'options' => [
                    ['(i) ₹10, (ii) ₹300, (iii) ₹45', true],
                    ['(i) ₹10, (ii) ₹30, (iii) ₹45', false],
                    ['(i) ₹15, (ii) ₹300, (iii) ₹90', false],
                    ['(i) ₹10, (ii) ₹300, (iii) ₹270', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Rows & Piles): In an auditorium, 8 children sit in each of 15 rows. In a book shop, 9 books are in each of 14 piles. In Rakul Chachi\'s farm, 75 rose saplings are planted with 5 in each row. Answer: (i) How many children are in the auditorium? (ii) How many books are in the book shop? (iii) How many rows of rose saplings did Rakul Chachi plant?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 15 × 8 = 120 children. (ii) 14 × 9 = 126 books. (iii) 75 ÷ 5 = 15 rows.',
                'options' => [
                    ['(i) 120 children, (ii) 126 books, (iii) 15 rows', true],
                    ['(i) 120 children, (ii) 116 books, (iii) 15 rows', false],
                    ['(i) 112 children, (ii) 126 books, (iii) 14 rows', false],
                    ['(i) 120 children, (ii) 126 books, (iii) 25 rows', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (River & Road Travel): 108 people cross the Cauvery River in 9 equal boats. 245 school children travel in 7 equal buses. 125 autorickshaws carry 8 passengers each. Answer: (i) How many people sit in each boat? (ii) How many children sit in each bus? (iii) How many passengers can 125 autorickshaws carry?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 108 ÷ 9 = 12 people/boat. (ii) 245 ÷ 7 = 35 children/bus. (iii) 125 × 8 = 1000 passengers.',
                'options' => [
                    ['(i) 12 people, (ii) 35 children, (iii) 1000 passengers', true],
                    ['(i) 12 people, (ii) 34 children, (iii) 1000 passengers', false],
                    ['(i) 10 people, (ii) 35 children, (iii) 800 passengers', false],
                    ['(i) 12 people, (ii) 35 children, (iii) 960 passengers', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Equal Groups, Board Set-5', $questions);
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
