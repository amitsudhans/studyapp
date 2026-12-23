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

class Class4MathsChapter10ElephantsTigersAndLeopardsBoardSet1Seeder extends Seeder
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
            ['name' => 'Chapter 10: Elephants, Tigers, and Leopards', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => 'Q1. In the NIM Game (target 10, adding 1 or 2 each turn), if the other player has reached 8 and it is your turn, who wins?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'You can add 2 to 8 and immediately reach 10, so you win.',
                'options' => [
                    ['You win (by adding 2 to reach 10)', true],
                    ['The other player wins', false],
                    ['The game ends in a draw', false],
                    ['Neither player can reach 10', false],
                ],
            ],
            [
                'name' => 'Q2. In the Addition Chart (0 to 12 on page 150), how many times does the number 9 appear inside the table?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '9 appears for 0+9, 1+8, 2+7, ..., 9+0, which is 10 times.',
                'options' => [
                    ['10 times', true],
                    ['9 times', false],
                    ['8 times', false],
                    ['12 times', false],
                ],
            ],
            [
                'name' => 'Q3. In the red window frame on the Addition Chart containing 10, 11 (top row) and 11, 12 (bottom row), what is the sum of each diagonal?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 + 12 = 22 and 11 + 11 = 22; both diagonals have a sum of 22.',
                'options' => [
                    ['22', true],
                    ['21', false],
                    ['23', false],
                    ['44', false],
                ],
            ],
            [
                'name' => 'Q4. Take the 2-digit number 27, reverse its digits to 72, and add them. What is the sum?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '27 + 72 = 99.',
                'options' => [
                    ['99', true],
                    ['89', false],
                    ['109', false],
                    ['45', false],
                ],
            ],
            [
                'name' => 'Q5. Complete the number pattern on page 151: 2540, 2590, ____, 2690.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Each step adds 50: 2590 + 50 = 2640.',
                'options' => [
                    ['2640', true],
                    ['2600', false],
                    ['2650', false],
                    ['2740', false],
                ],
            ],
            [
                'name' => 'Q6. Karnataka has 6049 elephants and Kerala has 3054 elephants. How many elephants are there in total in these two states?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6049 + 3054 = 9103 elephants.',
                'options' => [
                    ['9103', true],
                    ['9093', false],
                    ['9113', false],
                    ['8103', false],
                ],
            ],
            [
                'name' => 'Q7. Gujarat has 1355 leopards, Karnataka has 1131, and Madhya Pradesh has 1817. How many leopards are there in all three states?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1355 + 1131 + 1817 = 4303 leopards.',
                'options' => [
                    ['4303', true],
                    ['4203', false],
                    ['4313', false],
                    ['4403', false],
                ],
            ],
            [
                'name' => 'Q8. Maharashtra has 444 tigers, and Madhya Pradesh has 341 more tigers than Maharashtra. How many tigers does Madhya Pradesh have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '444 + 341 = 785 tigers.',
                'options' => [
                    ['785', true],
                    ['685', false],
                    ['775', false],
                    ['103', false],
                ],
            ],
            [
                'name' => 'Q9. Assam has 5719 elephants, which is 3965 more than Meghalaya. How many elephants are in Meghalaya?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5719 − 3965 = 1754 elephants.',
                'options' => [
                    ['1754', true],
                    ['1854', false],
                    ['2754', false],
                    ['1764', false],
                ],
            ],
            [
                'name' => 'Q10. The 2022 leopard census in Central India and Eastern Ghats was 8820, an increase of 749 from 2018. How many leopards were there in 2018?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8820 − 749 = 8071 leopards.',
                'options' => [
                    ['8071', true],
                    ['8171', false],
                    ['8081', false],
                    ['9569', false],
                ],
            ],
            [
                'name' => 'Q11. Kaziranga National Park had 8591 visitors in December and 6415 in November. How many more visitors came in December than in November?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8591 − 6415 = 2176 more visitors.',
                'options' => [
                    ['2176', true],
                    ['2186', false],
                    ['2076', false],
                    ['1176', false],
                ],
            ],
            [
                'name' => 'Q12. A factory packs 1348 bottles of pineapple juice in a month. Guava juice is 759 bottles more than pineapple juice. How many bottles of guava juice are packed?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1348 + 759 = 2107 bottles.',
                'options' => [
                    ['2107', true],
                    ['2007', false],
                    ['2117', false],
                    ['1997', false],
                ],
            ],
            [
                'name' => 'Q13. What is 1459 + 476?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1459 + 476 = 1935.',
                'options' => [
                    ['1935', true],
                    ['1835', false],
                    ['1925', false],
                    ['1945', false],
                ],
            ],
            [
                'name' => 'Q14. What is 5000 − 4124?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5000 − 4124 = 876.',
                'options' => [
                    ['876', true],
                    ['976', false],
                    ['886', false],
                    ['776', false],
                ],
            ],
            [
                'name' => 'Q15. What is 3695 + 4208?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3695 + 4208 = 7903.',
                'options' => [
                    ['7903', true],
                    ['7803', false],
                    ['7893', false],
                    ['7913', false],
                ],
            ],
            [
                'name' => 'Q16. Using an easy mental strategy, what is 8787 − 99?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Subtract 100 (8687), then add 1 = 8688.',
                'options' => [
                    ['8688', true],
                    ['8686', false],
                    ['8698', false],
                    ['8788', false],
                ],
            ],
            [
                'name' => 'Q17. Compare without calculating: 54 + 97 ____ 54 + 90.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both add to 54, and 97 > 90, so 54 + 97 > 54 + 90.',
                'options' => [
                    ['>', true],
                    ['<', false],
                    ['=', false],
                    ['Cannot be compared', false],
                ],
            ],
            [
                'name' => 'Q18. Given 139 + 175 = 314, what is 314 − 175?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'By inverse relation of addition and subtraction, 314 − 175 = 139.',
                'options' => [
                    ['139', true],
                    ['175', false],
                    ['149', false],
                    ['489', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): In the NIM game (target 10), if the other player reaches 7 on their turn, the other player can win. Reason (R): From 7, you can only reach 8 or 9, allowing the other player to reach 10 next.',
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
                'name' => 'Q20. Assertion (A): 73 − 54 is smaller than 73 − 56. Reason (R): Subtracting a larger number from the same number leaves a smaller result.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (73 − 54 = 19 > 73 − 56 = 17), while R is true.',
                'options' => [
                    ['A is false, but R is true', true],
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                ],
            ],

            // Section B: Very Short Answer (Q21–Q25)
            [
                'name' => 'Q21. List all 2-digit numbers that give a sum of 55 when added to their reverse.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '14 + 41 = 55, 23 + 32 = 55, 32 + 23 = 55, 41 + 14 = 55 (numbers: 14, 23, 32, 41).',
                'options' => [
                    ['14, 23, 32, 41', true],
                    ['15, 24, 33, 42', false],
                    ['14, 24, 34, 44', false],
                    ['13, 22, 31, 40', false],
                ],
            ],
            [
                'name' => 'Q22. Fill in the missing numbers in the milestone sequence (page 151): 354, 1354, ____, ____, 4354.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Each step increases by 1000: 2354, 3354.',
                'options' => [
                    ['2354, 3354', true],
                    ['1454, 1554', false],
                    ['2354, 3454', false],
                    ['2054, 3054', false],
                ],
            ],
            [
                'name' => 'Q23. Solve: (a) 4596 + 104 and (b) 260 + 240.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 4700; (b) 500.',
                'options' => [
                    ['(a) 4700, (b) 500', true],
                    ['(a) 4690, (b) 500', false],
                    ['(a) 4700, (b) 400', false],
                    ['(a) 4600, (b) 520', false],
                ],
            ],
            [
                'name' => 'Q24. Given 354 + 167 = 521 and 845 − 394 = 451, find: (a) 354 + 168 and (b) 845 − 395.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 521 + 1 = 522; (b) 451 − 1 = 450.',
                'options' => [
                    ['(a) 522, (b) 450', true],
                    ['(a) 520, (b) 452', false],
                    ['(a) 522, (b) 452', false],
                    ['(a) 531, (b) 441', false],
                ],
            ],
            [
                'name' => 'Q25. Compare using <, =, or >: (a) 84 − 68 ____ 90 − 68; (b) 76 + 85 ____ 80 + 86.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 84 − 68 < 90 − 68; (b) 76 + 85 < 80 + 86.',
                'options' => [
                    ['(a) <, (b) <', true],
                    ['(a) >, (b) <', false],
                    ['(a) <, (b) >', false],
                    ['(a) =, (b) <', false],
                ],
            ],

            // Section C: Short Answer (Q26–Q31)
            [
                'name' => 'Q26. Maharashtra has 444 tigers, Madhya Pradesh has 341 more than Maharashtra, and Uttarakhand has 116 more than Maharashtra. Find: (a) tigers in Madhya Pradesh, (b) tigers in Uttarakhand, and (c) total tigers in all three states.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 444 + 341 = 785; (b) 444 + 116 = 560; (c) 444 + 785 + 560 = 1789.',
                'options' => [
                    ['(a) 785, (b) 560, (c) 1789', true],
                    ['(a) 785, (b) 550, (c) 1779', false],
                    ['(a) 775, (b) 560, (c) 1779', false],
                    ['(a) 785, (b) 560, (c) 1345', false],
                ],
            ],
            [
                'name' => 'Q27. Solve: (a) 3863 + 4188 and (b) 7293 − 2819.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 8051; (b) 4474.',
                'options' => [
                    ['(a) 8051, (b) 4474', true],
                    ['(a) 7951, (b) 4474', false],
                    ['(a) 8051, (b) 4484', false],
                    ['(a) 8041, (b) 4374', false],
                ],
            ],
            [
                'name' => 'Q28. Solve: (a) 6352 − 3521 and (b) 8803 − 5726.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 2831; (b) 3077.',
                'options' => [
                    ['(a) 2831, (b) 3077', true],
                    ['(a) 2831, (b) 3177', false],
                    ['(a) 2731, (b) 3077', false],
                    ['(a) 2841, (b) 3087', false],
                ],
            ],
            [
                'name' => 'Q29. Complete the number line sequence (page 151): 7645, 7670, ____, ____, 7745, ____.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Each jump adds 25: 7695, 7720, (7745), 7770.',
                'options' => [
                    ['7695, 7720, 7770', true],
                    ['7685, 7705, 7765', false],
                    ['7695, 7715, 7775', false],
                    ['7690, 7715, 7770', false],
                ],
            ],
            [
                'name' => 'Q30. Solve: (a) 8263 + 3737 and (b) 4011 − 3666.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 12000; (b) 345.',
                'options' => [
                    ['(a) 12000, (b) 345', true],
                    ['(a) 11900, (b) 345', false],
                    ['(a) 12000, (b) 445', false],
                    ['(a) 11000, (b) 355', false],
                ],
            ],
            [
                'name' => 'Q31. Solve using mental shortcuts: (a) 1575 − 125, (b) 3999 + 290, and (c) 5010 + 95.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 1450; (b) 4289; (c) 5105.',
                'options' => [
                    ['(a) 1450, (b) 4289, (c) 5105', true],
                    ['(a) 1450, (b) 4299, (c) 5105', false],
                    ['(a) 1350, (b) 4289, (c) 5095', false],
                    ['(a) 1450, (b) 4289, (c) 5195', false],
                ],
            ],

            // Section D: Long Answer (Q32–Q35)
            [
                'name' => 'Q32. In a small town in 2022, there were 6304 jeeps. Buses are 253 more than jeeps, tractors are 5247 less than buses, and taxis are 1579 more than tractors. Find the number of: (a) buses, (b) tractors, (c) taxis, and (d) arrange all four vehicles from lowest to highest.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Buses = 6304 + 253 = 6557; (b) Tractors = 6557 − 5247 = 1310; (c) Taxis = 1310 + 1579 = 2889; (d) Tractors (1310), Taxis (2889), Jeeps (6304), Buses (6557).',
                'options' => [
                    ['Buses: 6557, Tractors: 1310, Taxis: 2889; Order: Tractors, Taxis, Jeeps, Buses', true],
                    ['Buses: 6557, Tractors: 1310, Taxis: 2889; Order: Jeeps, Buses, Tractors, Taxis', false],
                    ['Buses: 6547, Tractors: 1300, Taxis: 2879; Order: Tractors, Taxis, Jeeps, Buses', false],
                    ['Buses: 6051, Tractors: 804, Taxis: 2383; Order: Tractors, Taxis, Jeeps, Buses', false],
                ],
            ],
            [
                'name' => 'Q33. Solve: (a) 2783 + 378, (b) 4999 + 3888, (c) 4456 − 2768, and (d) 8004 − 3107.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 3161; (b) 8887; (c) 1688; (d) 4897.',
                'options' => [
                    ['(a) 3161, (b) 8887, (c) 1688, (d) 4897', true],
                    ['(a) 3151, (b) 8887, (c) 1688, (d) 4997', false],
                    ['(a) 3161, (b) 8877, (c) 1788, (d) 4897', false],
                    ['(a) 3161, (b) 8887, (c) 1698, (d) 4887', false],
                ],
            ],
            [
                'name' => 'Q34. Solve: (a) 5005 + 4895, (b) 5768 + 4053, (c) 9382 − 4857, and (d) 3444 − 2555.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 9900; (b) 9821; (c) 4525; (d) 889.',
                'options' => [
                    ['(a) 9900, (b) 9821, (c) 4525, (d) 889', true],
                    ['(a) 9800, (b) 9821, (c) 4525, (d) 889', false],
                    ['(a) 9900, (b) 9721, (c) 4535, (d) 899', false],
                    ['(a) 9900, (b) 9821, (c) 4425, (d) 989', false],
                ],
            ],
            [
                'name' => 'Q35. Complete Raju\'s Deposit Slip for ₹2045 (page 159) where he has: 3 notes of ₹500 (₹1500), 3 notes of ₹100 (₹300), 2 notes of ₹50, 14 notes of ₹10, and 1 coin of ₹5. Find: (a) amount from ₹50 notes, (b) amount from ₹10 notes, (c) amount from ₹5 coin, and (d) total number of notes/coins.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 2 × 50 = ₹100; (b) 14 × 10 = ₹140; (c) 1 × 5 = ₹5; (d) 3 + 3 + 2 + 14 + 1 = 23 notes/coins.',
                'options' => [
                    ['(a) ₹100, (b) ₹140, (c) ₹5, (d) 23 notes/coins', true],
                    ['(a) ₹100, (b) ₹140, (c) ₹5, (d) 20 notes/coins', false],
                    ['(a) ₹50, (b) ₹140, (c) ₹5, (d) 23 notes/coins', false],
                    ['(a) ₹100, (b) ₹100, (c) ₹5, (d) 22 notes/coins', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Juice Making Factory): A factory packs 1348 bottles of pineapple juice and 4781 bottles of passion fruit juice in a month. Guava juice is 759 bottles more than pineapple juice, and orange juice is 1257 bottles more than guava juice. Answer: (i) How many bottles of guava juice are made? (ii) How many bottles of orange juice are made? (iii) By how much is (guava + orange) more or less than passion fruit?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 1348 + 759 = 2107. (ii) 2107 + 1257 = 3364. (iii) 2107 + 3364 = 5471, which is 690 more than 4781.',
                'options' => [
                    ['(i) 2107, (ii) 3364, (iii) 690 more', true],
                    ['(i) 2107, (ii) 3364, (iii) 690 less', false],
                    ['(i) 2007, (ii) 3264, (iii) 590 more', false],
                    ['(i) 2107, (ii) 3464, (iii) 790 more', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Kaziranga National Park Visitors): The ticket board shows 8591 visitors in December and 6415 in November. November had 1587 more visitors than October. Answer: (i) How many more visitors came in December than November? (ii) How many visitors came in October? (iii) How many visitors came in November and December together?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 8591 − 6415 = 2176. (ii) 6415 − 1587 = 4828. (iii) 8591 + 6415 = 15,006.',
                'options' => [
                    ['(i) 2176, (ii) 4828, (iii) 15,006', true],
                    ['(i) 2176, (ii) 4838, (iii) 15,006', false],
                    ['(i) 2076, (ii) 4828, (iii) 14,906', false],
                    ['(i) 2176, (ii) 8002, (iii) 15,006', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Wildlife Census in India): India has 6049 elephants in Karnataka, 3054 in Kerala, 5719 in Assam, and 1754 in Meghalaya. Answer: (i) Total elephants in Karnataka and Kerala? (ii) Total elephants in Assam and Meghalaya? (iii) How many more elephants are in Karnataka and Kerala together than in Assam and Meghalaya together?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 6049 + 3054 = 9103. (ii) 5719 + 1754 = 7473. (iii) 9103 − 7473 = 1630.',
                'options' => [
                    ['(i) 9103, (ii) 7473, (iii) 1630', true],
                    ['(i) 9103, (ii) 7473, (iii) 1530', false],
                    ['(i) 9003, (ii) 7473, (iii) 1530', false],
                    ['(i) 9103, (ii) 7573, (iii) 1530', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Elephants, Tigers, and Leopards, Board Set-1', $questions);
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
