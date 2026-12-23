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

class Class4MathsChapter10ElephantsTigersAndLeopardsBoardSet2Seeder extends Seeder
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
                'name' => 'Q1. In the NIM Game (target 10, adding 1 or 2), if the other player has reached 6 and it is your turn, what should you add to guarantee a win?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Add 1 to reach 7. Then the other player can only reach 8 or 9, and you will reach 10 on your next turn.',
                'options' => [
                    ['Add 1 (to reach 7)', true],
                    ['Add 2 (to reach 8)', false],
                    ['Skip your turn', false],
                    ['Subtract 1', false],
                ],
            ],
            [
                'name' => 'Q2. In the Addition Chart (page 150), do any rows or columns contain ONLY even numbers or ONLY odd numbers?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'No, because adding consecutive numbers 0, 1, 2, 3, ... alternates between even and odd sums.',
                'options' => [
                    ['No, every row and column alternates even and odd', true],
                    ['Yes, row 2 has only even numbers', false],
                    ['Yes, column 1 has only odd numbers', false],
                    ['Yes, row 0 has only even numbers', false],
                ],
            ],
            [
                'name' => 'Q3. What is the smallest 3-digit sum you can get when adding a 2-digit number with its reverse?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'For example, 19 + 91 = 110 (or 28 + 82 = 110), so 110 is the smallest 3-digit sum.',
                'options' => [
                    ['110', true],
                    ['100', false],
                    ['101', false],
                    ['121', false],
                ],
            ],
            [
                'name' => 'Q4. What fraction of the world\'s tiger population is in India (page 152)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 152 states: "3/4 of the world\'s tiger population and 3/5 of the Asiatic elephant population is in India."',
                'options' => [
                    ['3/4', true],
                    ['3/5', false],
                    ['1/2', false],
                    ['1/4', false],
                ],
            ],
            [
                'name' => 'Q5. Uttarakhand has 116 more tigers than Maharashtra (444 tigers). How many tigers are in Uttarakhand?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '444 + 116 = 560 tigers.',
                'options' => [
                    ['560', true],
                    ['550', false],
                    ['570', false],
                    ['328', false],
                ],
            ],
            [
                'name' => 'Q6. In place-value regrouping (page 152), 10 Tens (10 T) equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 T = 1 H (1 Hundred).',
                'options' => [
                    ['1 Hundred (1 H)', true],
                    ['10 Hundreds (10 H)', false],
                    ['1 Thousand (1 Th)', false],
                    ['1 One (1 O)', false],
                ],
            ],
            [
                'name' => 'Q7. Kaziranga National Park had 6415 visitors in November, which was 1587 more than October. How many visitors came in October?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6415 − 1587 = 4828 visitors.',
                'options' => [
                    ['4828', true],
                    ['4838', false],
                    ['4928', false],
                    ['8002', false],
                ],
            ],
            [
                'name' => 'Q8. In 2022, a town had 6304 jeeps and 253 more buses than jeeps. How many buses were there?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6304 + 253 = 6557 buses.',
                'options' => [
                    ['6557', true],
                    ['6547', false],
                    ['6051', false],
                    ['6657', false],
                ],
            ],
            [
                'name' => 'Q9. What is 5017 + 899?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5017 + 899 = 5916.',
                'options' => [
                    ['5916', true],
                    ['5906', false],
                    ['5816', false],
                    ['6016', false],
                ],
            ],
            [
                'name' => 'Q10. What is 8006 − 5567?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8006 − 5567 = 2439.',
                'options' => [
                    ['2439', true],
                    ['2539', false],
                    ['2449', false],
                    ['3439', false],
                ],
            ],
            [
                'name' => 'Q11. What is 2507 + 6847?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2507 + 6847 = 9354.',
                'options' => [
                    ['9354', true],
                    ['9344', false],
                    ['9254', false],
                    ['8354', false],
                ],
            ],
            [
                'name' => 'Q12. What is 3683 − 971?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3683 − 971 = 2712.',
                'options' => [
                    ['2712', true],
                    ['2722', false],
                    ['2612', false],
                    ['2812', false],
                ],
            ],
            [
                'name' => 'Q13. What is 4990 + 310?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4990 + 10 + 300 = 5000 + 300 = 5300.',
                'options' => [
                    ['5300', true],
                    ['5200', false],
                    ['5310', false],
                    ['5290', false],
                ],
            ],
            [
                'name' => 'Q14. Given 456 + 209 = 665, what is 446 + 219?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '456 decreased by 10 (446) and 209 increased by 10 (219), so the sum stays 665.',
                'options' => [
                    ['665', true],
                    ['655', false],
                    ['675', false],
                    ['685', false],
                ],
            ],
            [
                'name' => 'Q15. What is 8948 + 97?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8948 + 100 − 3 = 9045.',
                'options' => [
                    ['9045', true],
                    ['9035', false],
                    ['8945', false],
                    ['9055', false],
                ],
            ],
            [
                'name' => 'Q16. What is 5300 − 467?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5300 − 467 = 4833.',
                'options' => [
                    ['4833', true],
                    ['4843', false],
                    ['4933', false],
                    ['4733', false],
                ],
            ],
            [
                'name' => 'Q17. Compare without calculating: 73 − 54 ____ 73 − 56.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Subtracting a smaller number (54) leaves a larger result, so 73 − 54 > 73 − 56.',
                'options' => [
                    ['>', true],
                    ['<', false],
                    ['=', false],
                    ['Cannot be compared', false],
                ],
            ],
            [
                'name' => 'Q18. Can you fill a 3 × 3 grid with numbers 1–9 so that the difference between EVERY pair of neighbouring squares is EVEN?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'No, because an even difference requires all connected squares to have the same parity (all odd or all even), which is impossible with 1–9.',
                'options' => [
                    ['No, it is impossible', true],
                    ['Yes, in many ways', false],
                    ['Yes, if 5 is in the centre', false],
                    ['Yes, if 9 is in a corner', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 446 + 219 has the same sum as 456 + 209. Reason (R): Decreasing one addend by 10 and increasing the other addend by 10 keeps the sum unchanged.',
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
                'name' => 'Q20. Assertion (A): In the red window frame of the Addition Chart, the two row sums are equal. Reason (R): In the red frame (10, 11 and 11, 12), 10 + 11 = 21 and 11 + 12 = 23.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (the row sums are 21 and 23, not equal), while R is true.',
                'options' => [
                    ['A is false, but R is true', true],
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                ],
            ],

            // Section B: Very Short Answer (Q21–Q25)
            [
                'name' => 'Q21. List all 2-digit numbers that give 88 when added to their reverse.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '17, 26, 35, 44, 53, 62, 71 (each pair of digits sums to 8).',
                'options' => [
                    ['17, 26, 35, 44, 53, 62, 71', true],
                    ['18, 27, 36, 45, 54, 63, 72', false],
                    ['17, 26, 35, 44 only', false],
                    ['16, 25, 34, 43, 52, 61', false],
                ],
            ],
            [
                'name' => 'Q22. Complete the sequence (page 151): 2540, 2590, ____, ____, ____, 2790.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Adding 50 each time: 2640, 2690, 2740.',
                'options' => [
                    ['2640, 2690, 2740', true],
                    ['2600, 2650, 2700', false],
                    ['2640, 2680, 2720', false],
                    ['2650, 2700, 2750', false],
                ],
            ],
            [
                'name' => 'Q23. Solve: (a) 3459 + 21 and (b) 7844 − 15.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 3480; (b) 7829.',
                'options' => [
                    ['(a) 3480, (b) 7829', true],
                    ['(a) 3470, (b) 7829', false],
                    ['(a) 3480, (b) 7839', false],
                    ['(a) 3490, (b) 7819', false],
                ],
            ],
            [
                'name' => 'Q24. Solve: (a) 1465 + 632 and (b) 8432 − 46.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 2097; (b) 8386.',
                'options' => [
                    ['(a) 2097, (b) 8386', true],
                    ['(a) 2087, (b) 8386', false],
                    ['(a) 2097, (b) 8396', false],
                    ['(a) 2197, (b) 8376', false],
                ],
            ],
            [
                'name' => 'Q25. What fraction of the world\'s tiger population and Asiatic elephant population is in India?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '3/4 of the world\'s tiger population and 3/5 of the Asiatic elephant population.',
                'options' => [
                    ['3/4 of tigers and 3/5 of Asiatic elephants', true],
                    ['3/5 of tigers and 3/4 of Asiatic elephants', false],
                    ['1/2 of tigers and 1/2 of Asiatic elephants', false],
                    ['1/4 of tigers and 2/5 of Asiatic elephants', false],
                ],
            ],

            // Section C: Short Answer (Q26–Q31)
            [
                'name' => 'Q26. Solve: (a) 4285 + 2132, (b) 3158 + 1052, and (c) 3105 − 1223.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 6417; (b) 4210; (c) 1882.',
                'options' => [
                    ['(a) 6417, (b) 4210, (c) 1882', true],
                    ['(a) 6417, (b) 4200, (c) 1882', false],
                    ['(a) 6317, (b) 4210, (c) 1982', false],
                    ['(a) 6417, (b) 4210, (c) 1782', false],
                ],
            ],
            [
                'name' => 'Q27. Solve: (a) 9018 − 487 and (b) 5203 − 2745.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 8531; (b) 2458.',
                'options' => [
                    ['(a) 8531, (b) 2458', true],
                    ['(a) 8531, (b) 2558', false],
                    ['(a) 8631, (b) 2458', false],
                    ['(a) 8521, (b) 2448', false],
                ],
            ],
            [
                'name' => 'Q28. Solve: (a) 3567 + 77 and (b) 5429 + 3287.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 3644; (b) 8716.',
                'options' => [
                    ['(a) 3644, (b) 8716', true],
                    ['(a) 3634, (b) 8716', false],
                    ['(a) 3644, (b) 8616', false],
                    ['(a) 3654, (b) 8706', false],
                ],
            ],
            [
                'name' => 'Q29. In the NIM game (target 10, adding 1 or 2), explain who wins in each case when it is your turn and the other player has reached: (a) 6, (b) 7, (c) 8.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) From 6, you add 1 to reach 7 and win next turn; (b) From 7, you can only reach 8 or 9, so the other player wins; (c) From 8, you add 2 to reach 10 and win.',
                'options' => [
                    ['(a) You win, (b) Other player wins, (c) You win', true],
                    ['(a) Other player wins, (b) You win, (c) You win', false],
                    ['(a) You win, (b) You win, (c) Other player wins', false],
                    ['(a) Other player wins, (b) Other player wins, (c) You win', false],
                ],
            ],
            [
                'name' => 'Q30. Solve: (a) 7006 + 367, (b) 8009 + 485, and (c) 3480 + 479.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 7373; (b) 8494; (c) 3959.',
                'options' => [
                    ['(a) 7373, (b) 8494, (c) 3959', true],
                    ['(a) 7363, (b) 8494, (c) 3959', false],
                    ['(a) 7373, (b) 8484, (c) 3859', false],
                    ['(a) 7473, (b) 8494, (c) 3969', false],
                ],
            ],
            [
                'name' => 'Q31. Solve: (a) 8067 − 4546 and (b) 5302 − 1034.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 3521; (b) 4268.',
                'options' => [
                    ['(a) 3521, (b) 4268', true],
                    ['(a) 3521, (b) 4368', false],
                    ['(a) 3421, (b) 4268', false],
                    ['(a) 3531, (b) 4278', false],
                ],
            ],

            // Section D: Long Answer (Q32–Q35)
            [
                'name' => 'Q32. Solve: (a) 6062 + 3809, (b) 3792 + 2688, (c) 3400 − 897, and (d) 6478 − 5986.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 9871; (b) 6480; (c) 2503; (d) 492.',
                'options' => [
                    ['(a) 9871, (b) 6480, (c) 2503, (d) 492', true],
                    ['(a) 9861, (b) 6480, (c) 2503, (d) 492', false],
                    ['(a) 9871, (b) 6470, (c) 2603, (d) 592', false],
                    ['(a) 9771, (b) 6480, (c) 2513, (d) 482', false],
                ],
            ],
            [
                'name' => 'Q33. Solve: (a) 7561 − 2933, (b) 9382 − 4857, (c) 5005 + 4895, and (d) 5768 + 4053.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 4628; (b) 4525; (c) 9900; (d) 9821.',
                'options' => [
                    ['(a) 4628, (b) 4525, (c) 9900, (d) 9821', true],
                    ['(a) 4628, (b) 4535, (c) 9900, (d) 9821', false],
                    ['(a) 4638, (b) 4525, (c) 9800, (d) 9721', false],
                    ['(a) 4528, (b) 4525, (c) 9900, (d) 9811', false],
                ],
            ],
            [
                'name' => 'Q34. In a school in Chittoor, Raju has ₹2045, Rani has ₹3578, and Roja has ₹1240. (a) Find the total money raised by all three children. (b) How much more money does Rani have than Roja? (c) Give one valid combination of ₹500, ₹100, ₹50, ₹10 notes and ₹5, ₹2, ₹1 coins that makes Rani\'s ₹3578.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 2045 + 3578 + 1240 = ₹6863. (b) 3578 − 1240 = ₹2338. (c) e.g., 7×500 (3500) + 1×50 (50) + 2×10 (20) + 1×5 (5) + 1×2 (2) + 1×1 (1) = ₹3578.',
                'options' => [
                    ['(a) ₹6863, (b) ₹2338, (c) 7×500 + 1×50 + 2×10 + 1×5 + 1×2 + 1×1', true],
                    ['(a) ₹6853, (b) ₹2338, (c) 7×500 + 1×50 + 2×10 + 1×5 + 1×2 + 1×1', false],
                    ['(a) ₹6863, (b) ₹2238, (c) 6×500 + 1×50 + 2×10 + 1×5 + 1×2 + 1×1', false],
                    ['(a) ₹6763, (b) ₹2338, (c) 7×500 + 1×100 + 1×5 + 1×2 + 1×1', false],
                ],
            ],
            [
                'name' => 'Q35. Fill a 3 × 3 grid with the numbers 1–9 so that the difference between any two neighbouring squares (horizontally or vertically connected) is ODD. Explain why odds and evens must alternate, and why an all-EVEN difference is impossible.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Odd ± Even = Odd, so odd numbers (1,3,5,7,9) go in the 4 corners and centre, while even numbers (2,4,6,8) go in the 4 edge-middles. An all-even difference would require all 9 numbers to be either all odd or all even, which is impossible.',
                'options' => [
                    ['Odds (1,3,5,7,9) in corners & centre, Evens (2,4,6,8) in edge-middles; even-only impossible as parities differ', true],
                    ['Evens in corners & centre, Odds in edge-middles; even-only is possible', false],
                    ['1–3 in top row, 4–6 in middle row, 7–9 in bottom row', false],
                    ['All-odd difference is impossible, all-even difference is possible', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Leopard Census): Gujarat has 1355 leopards, Karnataka has 1131, and Madhya Pradesh has 1817. In Central India & Eastern Ghats, the 2022 census counted 8820 leopards (749 more than 2018). Answer: (i) Total leopards in Gujarat, Karnataka, and Madhya Pradesh? (ii) How many leopards were in Central India & Eastern Ghats in 2018? (iii) How many more leopards does Madhya Pradesh have than Karnataka?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 1355 + 1131 + 1817 = 4303. (ii) 8820 − 749 = 8071. (iii) 1817 − 1131 = 686.',
                'options' => [
                    ['(i) 4303, (ii) 8071, (iii) 686', true],
                    ['(i) 4303, (ii) 8071, (iii) 586', false],
                    ['(i) 4203, (ii) 8171, (iii) 686', false],
                    ['(i) 4303, (ii) 9569, (iii) 686', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Town Vehicles 2022): A town registered 6304 jeeps. Buses are 253 more than jeeps, tractors are 5247 less than buses, and taxis are 1579 more than tractors. Answer: (i) Number of buses? (ii) Number of tractors? (iii) Number of taxis?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 6304 + 253 = 6557 buses. (ii) 6557 − 5247 = 1310 tractors. (iii) 1310 + 1579 = 2889 taxis.',
                'options' => [
                    ['(i) 6557, (ii) 1310, (iii) 2889', true],
                    ['(i) 6557, (ii) 1310, (iii) 2789', false],
                    ['(i) 6051, (ii) 804, (iii) 2383', false],
                    ['(i) 6547, (ii) 1300, (iii) 2879', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Tiger Conservation): Maharashtra has 444 tigers, Madhya Pradesh has 341 more than Maharashtra, and Uttarakhand has 116 more than Maharashtra. Answer: (i) Tigers in Madhya Pradesh? (ii) Tigers in Uttarakhand? (iii) Tigers in Madhya Pradesh and Uttarakhand together?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 444 + 341 = 785. (ii) 444 + 116 = 560. (iii) 785 + 560 = 1345.',
                'options' => [
                    ['(i) 785, (ii) 560, (iii) 1345', true],
                    ['(i) 785, (ii) 560, (iii) 1789', false],
                    ['(i) 775, (ii) 550, (iii) 1325', false],
                    ['(i) 785, (ii) 570, (iii) 1355', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Elephants, Tigers, and Leopards, Board Set-2', $questions);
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
