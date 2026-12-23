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

class Class4MathsChapter10ElephantsTigersAndLeopardsBoardSet4Seeder extends Seeder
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
                'name' => 'Q1. In the NIM Game (target 10, adding 1 or 2), what are the winning numbers to reach on your turn to guarantee reaching 10?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Working backwards from 10 in steps of 3: 10, 7, 4, 1.',
                'options' => [
                    ['1, 4, 7, 10', true],
                    ['2, 5, 8, 10', false],
                    ['3, 6, 9, 10', false],
                    ['2, 4, 6, 8', false],
                ],
            ],
            [
                'name' => 'Q2. In the Addition Chart (page 150), what is the sum of the numbers in the bottom row of the red window frame (11 and 12)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '11 + 12 = 23.',
                'options' => [
                    ['23', true],
                    ['21', false],
                    ['22', false],
                    ['24', false],
                ],
            ],
            [
                'name' => 'Q3. Which of these 2-digit numbers gives 55 when added to its reverse?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '23 + 32 = 55.',
                'options' => [
                    ['23', true],
                    ['24', false],
                    ['35', false],
                    ['17', false],
                ],
            ],
            [
                'name' => 'Q4. What is the missing number in the sequence: 354, 1354, ____, 3354?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Each step adds 1000: 1354 + 1000 = 2354.',
                'options' => [
                    ['2354', true],
                    ['1454', false],
                    ['2054', false],
                    ['2454', false],
                ],
            ],
            [
                'name' => 'Q5. In place-value regrouping, 10 Ones (10 O) equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 O = 1 T (1 Ten).',
                'options' => [
                    ['1 Ten (1 T)', true],
                    ['1 Hundred (1 H)', false],
                    ['1 Thousand (1 Th)', false],
                    ['10 Tens', false],
                ],
            ],
            [
                'name' => 'Q6. What is the sum of 1355 + 1131 + 1817 (leopards in Gujarat, Karnataka, and Madhya Pradesh)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1355 + 1131 + 1817 = 4303.',
                'options' => [
                    ['4303', true],
                    ['4203', false],
                    ['4313', false],
                    ['4403', false],
                ],
            ],
            [
                'name' => 'Q7. In 2022, a town had 1310 tractors and 1579 more taxis than tractors. How many taxis were there?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1310 + 1579 = 2889 taxis.',
                'options' => [
                    ['2889', true],
                    ['2789', false],
                    ['2899', false],
                    ['2989', false],
                ],
            ],
            [
                'name' => 'Q8. Raju has ₹2045, Rani has ₹3578, and Roja has ₹1240. Who has the most money?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Rani has ₹3578, which is greater than ₹2045 and ₹1240.',
                'options' => [
                    ['Rani', true],
                    ['Raju', false],
                    ['Roja', false],
                    ['All have equal money', false],
                ],
            ],
            [
                'name' => 'Q9. What is 6352 − 3521?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6352 − 3521 = 2831.',
                'options' => [
                    ['2831', true],
                    ['2731', false],
                    ['2841', false],
                    ['3831', false],
                ],
            ],
            [
                'name' => 'Q10. What is 8803 − 5726?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8803 − 5726 = 3077.',
                'options' => [
                    ['3077', true],
                    ['3177', false],
                    ['3087', false],
                    ['2977', false],
                ],
            ],
            [
                'name' => 'Q11. What is 5429 + 3287?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5429 + 3287 = 8716.',
                'options' => [
                    ['8716', true],
                    ['8616', false],
                    ['8706', false],
                    ['8816', false],
                ],
            ],
            [
                'name' => 'Q12. What is 5203 − 2745?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5203 − 2745 = 2458.',
                'options' => [
                    ['2458', true],
                    ['2558', false],
                    ['2448', false],
                    ['2358', false],
                ],
            ],
            [
                'name' => 'Q13. What is 260 + 240?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '260 + 240 = 500.',
                'options' => [
                    ['500', true],
                    ['400', false],
                    ['480', false],
                    ['520', false],
                ],
            ],
            [
                'name' => 'Q14. What is 5010 + 95?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5010 + 95 = 5105.',
                'options' => [
                    ['5105', true],
                    ['5095', false],
                    ['5195', false],
                    ['5005', false],
                ],
            ],
            [
                'name' => 'Q15. Compare without calculating: 84 − 68 ____ 90 − 68.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '68 is subtracted from both; since 84 < 90, 84 − 68 < 90 − 68.',
                'options' => [
                    ['<', true],
                    ['>', false],
                    ['=', false],
                    ['Cannot be compared', false],
                ],
            ],
            [
                'name' => 'Q16. What is 4456 − 2768?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4456 − 2768 = 1688.',
                'options' => [
                    ['1688', true],
                    ['1788', false],
                    ['1698', false],
                    ['1588', false],
                ],
            ],
            [
                'name' => 'Q17. What is 9382 − 4857?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '9382 − 4857 = 4525.',
                'options' => [
                    ['4525', true],
                    ['4535', false],
                    ['4425', false],
                    ['4625', false],
                ],
            ],
            [
                'name' => 'Q18. What is 6478 − 5986?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6478 − 5986 = 492.',
                'options' => [
                    ['492', true],
                    ['592', false],
                    ['482', false],
                    ['392', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 84 − 68 is smaller than 90 − 68. Reason (R): When the same number (68) is subtracted from a smaller number (84) and a larger number (90), the smaller starting number leaves a smaller result.',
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
                'name' => 'Q20. Assertion (A): 27 + 72 = 99 is the largest 2-digit sum possible in Reverse and Add. Reason (R): Adding 19 + 91 gives 110, which is a 3-digit number.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true and R is the correct explanation of A (99 is the largest 2-digit sum; any larger sum is 110 or more).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
            ],

            // Section B: Very Short Answer (Q21–Q25)
            [
                'name' => 'Q21. State the sum of: (a) 6049 + 3054 and (b) 5719 − 3965.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 9103; (b) 1754.',
                'options' => [
                    ['(a) 9103, (b) 1754', true],
                    ['(a) 9093, (b) 1754', false],
                    ['(a) 9103, (b) 1854', false],
                    ['(a) 8103, (b) 1764', false],
                ],
            ],
            [
                'name' => 'Q22. Solve: (a) 1459 + 476 and (b) 5017 + 899.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 1935; (b) 5916.',
                'options' => [
                    ['(a) 1935, (b) 5916', true],
                    ['(a) 1835, (b) 5916', false],
                    ['(a) 1935, (b) 5906', false],
                    ['(a) 1945, (b) 5816', false],
                ],
            ],
            [
                'name' => 'Q23. Solve: (a) 3459 + 21 and (b) 4990 + 310.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 3480; (b) 5300.',
                'options' => [
                    ['(a) 3480, (b) 5300', true],
                    ['(a) 3470, (b) 5300', false],
                    ['(a) 3480, (b) 5200', false],
                    ['(a) 3480, (b) 5310', false],
                ],
            ],
            [
                'name' => 'Q24. Find: (a) 845 − 394 = 451, so 845 − 395 = ____; (b) 456 + 209 = 665, so 446 + 219 = ____.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 450; (b) 665.',
                'options' => [
                    ['(a) 450, (b) 665', true],
                    ['(a) 452, (b) 665', false],
                    ['(a) 450, (b) 655', false],
                    ['(a) 449, (b) 675', false],
                ],
            ],
            [
                'name' => 'Q25. Solve: (a) 3567 + 77 and (b) 1465 + 632.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 3644; (b) 2097.',
                'options' => [
                    ['(a) 3644, (b) 2097', true],
                    ['(a) 3634, (b) 2097', false],
                    ['(a) 3644, (b) 2087', false],
                    ['(a) 3654, (b) 2197', false],
                ],
            ],

            // Section C: Short Answer (Q26–Q31)
            [
                'name' => 'Q26. Solve: (a) 3105 − 1223, (b) 8006 − 5567, and (c) 5000 − 4124.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 1882; (b) 2439; (c) 876.',
                'options' => [
                    ['(a) 1882, (b) 2439, (c) 876', true],
                    ['(a) 1882, (b) 2539, (c) 876', false],
                    ['(a) 1982, (b) 2439, (c) 976', false],
                    ['(a) 1882, (b) 2449, (c) 776', false],
                ],
            ],
            [
                'name' => 'Q27. Solve: (a) 7006 + 367, (b) 8009 + 485, and (c) 8948 + 97.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 7373; (b) 8494; (c) 9045.',
                'options' => [
                    ['(a) 7373, (b) 8494, (c) 9045', true],
                    ['(a) 7373, (b) 8484, (c) 9035', false],
                    ['(a) 7363, (b) 8494, (c) 9045', false],
                    ['(a) 7373, (b) 8494, (c) 8945', false],
                ],
            ],
            [
                'name' => 'Q28. Solve: (a) 5300 − 467 and (b) 8067 − 4546.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 4833; (b) 3521.',
                'options' => [
                    ['(a) 4833, (b) 3521', true],
                    ['(a) 4843, (b) 3521', false],
                    ['(a) 4833, (b) 3421', false],
                    ['(a) 4933, (b) 3531', false],
                ],
            ],
            [
                'name' => 'Q29. Solve: (a) 5302 − 1034 and (b) 3480 + 479.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 4268; (b) 3959.',
                'options' => [
                    ['(a) 4268, (b) 3959', true],
                    ['(a) 4368, (b) 3959', false],
                    ['(a) 4268, (b) 3859', false],
                    ['(a) 4278, (b) 3969', false],
                ],
            ],
            [
                'name' => 'Q30. Find the missing numbers in: (a) 7645, 7670, ____, ____, 7745, ____, ____, 7820.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Adding 25 each step: 7695, 7720, (7745), 7770, 7795.',
                'options' => [
                    ['7695, 7720, 7770, 7795', true],
                    ['7695, 7720, 7765, 7790', false],
                    ['7685, 7710, 7770, 7795', false],
                    ['7695, 7715, 7770, 7800', false],
                ],
            ],
            [
                'name' => 'Q31. Solve: (a) 6352 − 3521, (b) 8803 − 5726, and (c) 3695 + 4208.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 2831; (b) 3077; (c) 7903.',
                'options' => [
                    ['(a) 2831, (b) 3077, (c) 7903', true],
                    ['(a) 2831, (b) 3177, (c) 7903', false],
                    ['(a) 2731, (b) 3077, (c) 7803', false],
                    ['(a) 2831, (b) 3087, (c) 7913', false],
                ],
            ],

            // Section D: Long Answer (Q32–Q35)
            [
                'name' => 'Q32. Solve: (a) 2783 + 378, (b) 6062 + 3809, (c) 3792 + 2688, and (d) 4999 + 3888.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 3161; (b) 9871; (c) 6480; (d) 8887.',
                'options' => [
                    ['(a) 3161, (b) 9871, (c) 6480, (d) 8887', true],
                    ['(a) 3151, (b) 9871, (c) 6480, (d) 8887', false],
                    ['(a) 3161, (b) 9771, (c) 6470, (d) 8887', false],
                    ['(a) 3161, (b) 9871, (c) 6480, (d) 8787', false],
                ],
            ],
            [
                'name' => 'Q33. Solve: (a) 4456 − 2768, (b) 8004 − 3107, (c) 3400 − 897, and (d) 7561 − 2933.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 1688; (b) 4897; (c) 2503; (d) 4628.',
                'options' => [
                    ['(a) 1688, (b) 4897, (c) 2503, (d) 4628', true],
                    ['(a) 1788, (b) 4897, (c) 2503, (d) 4628', false],
                    ['(a) 1688, (b) 4997, (c) 2603, (d) 4638', false],
                    ['(a) 1688, (b) 4897, (c) 2513, (d) 4528', false],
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
                'name' => 'Q35. Explain the patterns in the red window frame (10, 11 / 11, 12) on the Addition Chart (page 150): (a) row sums, (b) column sums, (c) diagonal sums, and (d) what happens if you move the 2 × 2 red frame anywhere else on the chart.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Row sums: 21 and 23 (differ by 2); (b) Column sums: 21 and 23 (differ by 2); (c) Diagonal sums: 10+12 = 22 and 11+11 = 22 (equal); (d) Anywhere on the chart, the two diagonal sums of a 2 × 2 frame are always equal, and consecutive rows/columns differ by 2.',
                'options' => [
                    ['Row sums: 21, 23; Column sums: 21, 23; Diagonals: both 22; Diagonal sums are always equal anywhere', true],
                    ['Row sums: 22, 22; Column sums: 22, 22; Diagonals: 21, 23', false],
                    ['Row sums: 21, 23; Column sums: 22, 24; Diagonals: 20, 24', false],
                    ['Row sums and diagonal sums are all 21', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (School Panchayat Bank): Raju deposits ₹2045, Rani deposits ₹3578, and Roja deposits ₹1240. Answer: (i) How much more does Raju deposit than Roja? (ii) How much more does Rani deposit than Raju? (iii) What is the total amount deposited by Raju and Roja together?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 2045 − 1240 = ₹805. (ii) 3578 − 2045 = ₹1533. (iii) 2045 + 1240 = ₹3285.',
                'options' => [
                    ['(i) ₹805, (ii) ₹1533, (iii) ₹3285', true],
                    ['(i) ₹805, (ii) ₹1433, (iii) ₹3285', false],
                    ['(i) ₹705, (ii) ₹1533, (iii) ₹3185', false],
                    ['(i) ₹805, (ii) ₹1533, (iii) ₹3385', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Kaziranga Visitors): Visitors in December were 8591, in November 6415, and in October 4828. Answer: (i) Total visitors in all three months? (ii) Difference between December and October visitors? (iii) Difference between December and November visitors?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 8591 + 6415 + 4828 = 19,834. (ii) 8591 − 4828 = 3763. (iii) 8591 − 6415 = 2176.',
                'options' => [
                    ['(i) 19,834, (ii) 3763, (iii) 2176', true],
                    ['(i) 19,734, (ii) 3763, (iii) 2176', false],
                    ['(i) 19,834, (ii) 3663, (iii) 2076', false],
                    ['(i) 18,834, (ii) 3763, (iii) 2176', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Town Vehicles 2022): A town has 1310 tractors, 2889 taxis, 6304 jeeps, and 6557 buses. Answer: (i) Total number of tractors and taxis? (ii) Total number of jeeps and buses? (iii) How many more jeeps + buses are there than tractors + taxis?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 1310 + 2889 = 4199. (ii) 6304 + 6557 = 12,861. (iii) 12,861 − 4199 = 8662.',
                'options' => [
                    ['(i) 4199, (ii) 12,861, (iii) 8662', true],
                    ['(i) 4199, (ii) 12,761, (iii) 8562', false],
                    ['(i) 4099, (ii) 12,861, (iii) 8762', false],
                    ['(i) 4199, (ii) 12,861, (iii) 8652', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Elephants, Tigers, and Leopards, Board Set-4', $questions);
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
