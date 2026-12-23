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

class Class4MathsChapter10ElephantsTigersAndLeopardsBoardSet5Seeder extends Seeder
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
                'name' => 'Q1. In the NIM Game (target 10, adding 1 or 2), if the other player has reached 7 and it is your turn, who wins?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'From 7, you can only reach 8 or 9, so the other player reaches 10 and wins.',
                'options' => [
                    ['The other player wins', true],
                    ['You win', false],
                    ['It is a tie', false],
                    ['Both reach 10 together', false],
                ],
            ],
            [
                'name' => 'Q2. In the Addition Chart (page 150), what is the largest number in the table (12 + 12)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '12 + 12 = 24.',
                'options' => [
                    ['24', true],
                    ['22', false],
                    ['20', false],
                    ['12', false],
                ],
            ],
            [
                'name' => 'Q3. Which of these 2-digit numbers gives 88 when added to its reverse?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '35 + 53 = 88.',
                'options' => [
                    ['35', true],
                    ['23', false],
                    ['45', false],
                    ['27', false],
                ],
            ],
            [
                'name' => 'Q4. Complete the sequence: 2540, 2590, 2640, 2690, ____.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2690 + 50 = 2740.',
                'options' => [
                    ['2740', true],
                    ['2790', false],
                    ['2700', false],
                    ['2750', false],
                ],
            ],
            [
                'name' => 'Q5. What is 6049 + 3054?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6049 + 3054 = 9103.',
                'options' => [
                    ['9103', true],
                    ['9003', false],
                    ['9113', false],
                    ['9093', false],
                ],
            ],
            [
                'name' => 'Q6. What is 5719 − 3965?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5719 − 3965 = 1754.',
                'options' => [
                    ['1754', true],
                    ['1854', false],
                    ['1764', false],
                    ['1654', false],
                ],
            ],
            [
                'name' => 'Q7. What is 8820 − 749?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8820 − 749 = 8071.',
                'options' => [
                    ['8071', true],
                    ['8171', false],
                    ['8081', false],
                    ['7071', false],
                ],
            ],
            [
                'name' => 'Q8. In a juice factory, guava juice is 2107 bottles and orange juice is 1257 more than guava. How many bottles of orange juice are made?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2107 + 1257 = 3364 bottles.',
                'options' => [
                    ['3364', true],
                    ['3264', false],
                    ['3464', false],
                    ['3354', false],
                ],
            ],
            [
                'name' => 'Q9. What is 3863 + 4188?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3863 + 4188 = 8051.',
                'options' => [
                    ['8051', true],
                    ['7951', false],
                    ['8041', false],
                    ['8151', false],
                ],
            ],
            [
                'name' => 'Q10. What is 3105 − 1223?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3105 − 1223 = 1882.',
                'options' => [
                    ['1882', true],
                    ['1982', false],
                    ['1872', false],
                    ['1782', false],
                ],
            ],
            [
                'name' => 'Q11. What is 1465 + 632?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1465 + 632 = 2097.',
                'options' => [
                    ['2097', true],
                    ['2087', false],
                    ['2197', false],
                    ['1997', false],
                ],
            ],
            [
                'name' => 'Q12. What is 8432 − 46?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8432 − 46 = 8386.',
                'options' => [
                    ['8386', true],
                    ['8396', false],
                    ['8486', false],
                    ['8286', false],
                ],
            ],
            [
                'name' => 'Q13. What is 7844 − 15?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '7844 − 15 = 7829.',
                'options' => [
                    ['7829', true],
                    ['7839', false],
                    ['7819', false],
                    ['7859', false],
                ],
            ],
            [
                'name' => 'Q14. What is 1575 − 125?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1575 − 125 = 1450.',
                'options' => [
                    ['1450', true],
                    ['1440', false],
                    ['1350', false],
                    ['1425', false],
                ],
            ],
            [
                'name' => 'Q15. What is 8009 + 485?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8009 + 485 = 8494.',
                'options' => [
                    ['8494', true],
                    ['8484', false],
                    ['8594', false],
                    ['8394', false],
                ],
            ],
            [
                'name' => 'Q16. What is 8004 − 3107?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8004 − 3107 = 4897.',
                'options' => [
                    ['4897', true],
                    ['4997', false],
                    ['4887', false],
                    ['4797', false],
                ],
            ],
            [
                'name' => 'Q17. What is 7561 − 2933?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '7561 − 2933 = 4628.',
                'options' => [
                    ['4628', true],
                    ['4638', false],
                    ['4528', false],
                    ['4728', false],
                ],
            ],
            [
                'name' => 'Q18. What is 4999 + 3888?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5000 + 3888 − 1 = 8887.',
                'options' => [
                    ['8887', true],
                    ['8877', false],
                    ['8897', false],
                    ['8787', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): In 354 + 167 = 521, increasing 167 by 1 gives 354 + 168 = 522. Reason (R): Increasing one addend by 1 increases the sum by 1.',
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
                'name' => 'Q20. Assertion (A): In the NIM game (target 10), if the other player reaches 6 on their turn, you are guaranteed to lose. Reason (R): From 6, you can add 1 to reach 7, which puts the other player in a losing position.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (you are guaranteed to win from 6 by reaching 7), while R is true.',
                'options' => [
                    ['A is false, but R is true', true],
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                ],
            ],

            // Section B: Very Short Answer (Q21–Q25)
            [
                'name' => 'Q21. Take 27, reverse its digits, and add them. Also write the smallest 3-digit sum possible in Reverse and Add.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '27 + 72 = 99; smallest 3-digit sum is 110 (e.g., 19 + 91 = 110).',
                'options' => [
                    ['99; smallest 3-digit sum = 110', true],
                    ['99; smallest 3-digit sum = 101', false],
                    ['89; smallest 3-digit sum = 110', false],
                    ['99; smallest 3-digit sum = 121', false],
                ],
            ],
            [
                'name' => 'Q22. Solve: (a) 3158 + 1052 and (b) 5000 − 4124.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 4210; (b) 876.',
                'options' => [
                    ['(a) 4210, (b) 876', true],
                    ['(a) 4200, (b) 876', false],
                    ['(a) 4210, (b) 976', false],
                    ['(a) 4110, (b) 886', false],
                ],
            ],
            [
                'name' => 'Q23. Solve: (a) 8787 − 99 and (b) 3999 + 290.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 8688; (b) 4289.',
                'options' => [
                    ['(a) 8688, (b) 4289', true],
                    ['(a) 8686, (b) 4289', false],
                    ['(a) 8688, (b) 4299', false],
                    ['(a) 8698, (b) 4189', false],
                ],
            ],
            [
                'name' => 'Q24. How many tigers are in Madhya Pradesh (444 + 341) and Uttarakhand (444 + 116)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Madhya Pradesh: 785; Uttarakhand: 560.',
                'options' => [
                    ['Madhya Pradesh: 785, Uttarakhand: 560', true],
                    ['Madhya Pradesh: 775, Uttarakhand: 560', false],
                    ['Madhya Pradesh: 785, Uttarakhand: 550', false],
                    ['Madhya Pradesh: 795, Uttarakhand: 570', false],
                ],
            ],
            [
                'name' => 'Q25. Solve: (a) 3400 − 897 and (b) 6478 − 5986.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 2503; (b) 492.',
                'options' => [
                    ['(a) 2503, (b) 492', true],
                    ['(a) 2603, (b) 492', false],
                    ['(a) 2503, (b) 592', false],
                    ['(a) 2513, (b) 482', false],
                ],
            ],

            // Section C: Short Answer (Q26–Q31)
            [
                'name' => 'Q26. Solve: (a) 1459 + 476, (b) 5017 + 899, and (c) 4285 + 2132.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 1935; (b) 5916; (c) 6417.',
                'options' => [
                    ['(a) 1935, (b) 5916, (c) 6417', true],
                    ['(a) 1835, (b) 5916, (c) 6417', false],
                    ['(a) 1935, (b) 5906, (c) 6317', false],
                    ['(a) 1945, (b) 5916, (c) 6407', false],
                ],
            ],
            [
                'name' => 'Q27. Solve: (a) 7293 − 2819, (b) 8006 − 5567, and (c) 9018 − 487.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 4474; (b) 2439; (c) 8531.',
                'options' => [
                    ['(a) 4474, (b) 2439, (c) 8531', true],
                    ['(a) 4474, (b) 2539, (c) 8531', false],
                    ['(a) 4484, (b) 2439, (c) 8631', false],
                    ['(a) 4374, (b) 2439, (c) 8521', false],
                ],
            ],
            [
                'name' => 'Q28. Solve: (a) 3683 − 971, (b) 4011 − 3666, and (c) 5203 − 2745.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 2712; (b) 345; (c) 2458.',
                'options' => [
                    ['(a) 2712, (b) 345, (c) 2458', true],
                    ['(a) 2712, (b) 445, (c) 2458', false],
                    ['(a) 2612, (b) 345, (c) 2558', false],
                    ['(a) 2712, (b) 355, (c) 2448', false],
                ],
            ],
            [
                'name' => 'Q29. Solve: (a) 8263 + 3737 and (b) 5429 + 3287.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 12000; (b) 8716.',
                'options' => [
                    ['(a) 12000, (b) 8716', true],
                    ['(a) 11900, (b) 8716', false],
                    ['(a) 12000, (b) 8616', false],
                    ['(a) 11000, (b) 8706', false],
                ],
            ],
            [
                'name' => 'Q30. Solve: (a) 2783 + 378, (b) 8948 + 97, and (c) 7006 + 367.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 3161; (b) 9045; (c) 7373.',
                'options' => [
                    ['(a) 3161, (b) 9045, (c) 7373', true],
                    ['(a) 3151, (b) 9035, (c) 7373', false],
                    ['(a) 3161, (b) 9045, (c) 7363', false],
                    ['(a) 3161, (b) 8945, (c) 7473', false],
                ],
            ],
            [
                'name' => 'Q31. Solve: (a) 5300 − 467, (b) 8067 − 4546, and (c) 5302 − 1034.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 4833; (b) 3521; (c) 4268.',
                'options' => [
                    ['(a) 4833, (b) 3521, (c) 4268', true],
                    ['(a) 4843, (b) 3521, (c) 4268', false],
                    ['(a) 4833, (b) 3421, (c) 4368', false],
                    ['(a) 4933, (b) 3521, (c) 4278', false],
                ],
            ],

            // Section D: Long Answer (Q32–Q35)
            [
                'name' => 'Q32. Solve: (a) 3695 + 4208, (b) 2507 + 6847, (c) 6352 − 3521, and (d) 8803 − 5726.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 7903; (b) 9354; (c) 2831; (d) 3077.',
                'options' => [
                    ['(a) 7903, (b) 9354, (c) 2831, (d) 3077', true],
                    ['(a) 7803, (b) 9354, (c) 2831, (d) 3077', false],
                    ['(a) 7903, (b) 9254, (c) 2731, (d) 3177', false],
                    ['(a) 7913, (b) 9354, (c) 2841, (d) 3087', false],
                ],
            ],
            [
                'name' => 'Q33. Solve: (a) 6062 + 3809, (b) 3792 + 2688, (c) 5005 + 4895, and (d) 5768 + 4053.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 9871; (b) 6480; (c) 9900; (d) 9821.',
                'options' => [
                    ['(a) 9871, (b) 6480, (c) 9900, (d) 9821', true],
                    ['(a) 9861, (b) 6480, (c) 9900, (d) 9821', false],
                    ['(a) 9871, (b) 6470, (c) 9800, (d) 9721', false],
                    ['(a) 9771, (b) 6480, (c) 9900, (d) 9811', false],
                ],
            ],
            [
                'name' => 'Q34. Solve: (a) 4456 − 2768, (b) 9382 − 4857, (c) 3444 − 2555, and (d) 3480 + 479.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 1688; (b) 4525; (c) 889; (d) 3959.',
                'options' => [
                    ['(a) 1688, (b) 4525, (c) 889, (d) 3959', true],
                    ['(a) 1788, (b) 4525, (c) 889, (d) 3959', false],
                    ['(a) 1688, (b) 4535, (c) 989, (d) 3859', false],
                    ['(a) 1688, (b) 4425, (c) 899, (d) 3969', false],
                ],
            ],
            [
                'name' => 'Q35. Complete all three number sequences from page 151: (a) 2540, 2590, ____, ____, ____, 2790; (b) 354, 1354, ____, ____, 4354; (c) 7645, 7670, ____, ____, 7745.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) +50: 2640, 2690, 2740; (b) +1000: 2354, 3354; (c) +25: 7695, 7720.',
                'options' => [
                    ['(a) 2640, 2690, 2740; (b) 2354, 3354; (c) 7695, 7720', true],
                    ['(a) 2600, 2650, 2700; (b) 2354, 3354; (c) 7695, 7720', false],
                    ['(a) 2640, 2690, 2740; (b) 1454, 1554; (c) 7685, 7705', false],
                    ['(a) 2640, 2690, 2740; (b) 2354, 3354; (c) 7690, 7715', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Wildlife Census Summary): In India, Karnataka has 6049 elephants and Kerala has 3054. Gujarat has 1355 leopards, Karnataka 1131, and Madhya Pradesh 1817. Answer: (i) Total elephants in Karnataka and Kerala? (ii) Total leopards in Gujarat, Karnataka, and Madhya Pradesh? (iii) How many more elephants (Karnataka + Kerala) are there than leopards (in those 3 states)?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 6049 + 3054 = 9103. (ii) 1355 + 1131 + 1817 = 4303. (iii) 9103 − 4303 = 4800.',
                'options' => [
                    ['(i) 9103, (ii) 4303, (iii) 4800', true],
                    ['(i) 9103, (ii) 4303, (iii) 4700', false],
                    ['(i) 9003, (ii) 4203, (iii) 4800', false],
                    ['(i) 9103, (ii) 4403, (iii) 4700', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (School Panchayat Bank): Raju deposits ₹2045, Rani deposits ₹3578, and Roja deposits ₹1240. Answer: (i) Total money deposited by Rani and Roja together? (ii) Total money deposited by all three children? (iii) If they spend ₹4500 on Baal Mela arrangements, how much money is left?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 3578 + 1240 = ₹4818. (ii) 4818 + 2045 = ₹6863. (iii) 6863 − 4500 = ₹2363.',
                'options' => [
                    ['(i) ₹4818, (ii) ₹6863, (iii) ₹2363', true],
                    ['(i) ₹4818, (ii) ₹6863, (iii) ₹2463', false],
                    ['(i) ₹4718, (ii) ₹6763, (iii) ₹2263', false],
                    ['(i) ₹4818, (ii) ₹6853, (iii) ₹2353', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Juice Factory & Park): A juice factory packs 1348 pineapple and 4781 passion fruit bottles. Kaziranga National Park had 8591 visitors in December and 6415 in November. Answer: (i) Difference between passion fruit and pineapple bottles? (ii) Total visitors in December and November? (iii) How many more visitors came in December than in November?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 4781 − 1348 = 3433. (ii) 8591 + 6415 = 15,006. (iii) 8591 − 6415 = 2176.',
                'options' => [
                    ['(i) 3433, (ii) 15,006, (iii) 2176', true],
                    ['(i) 3433, (ii) 14,906, (iii) 2176', false],
                    ['(i) 3333, (ii) 15,006, (iii) 2076', false],
                    ['(i) 3433, (ii) 15,006, (iii) 2276', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Elephants, Tigers, and Leopards, Board Set-5', $questions);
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
