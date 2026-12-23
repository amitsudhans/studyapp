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

class Class4MathsChapter10ElephantsTigersAndLeopardsBoardSet3Seeder extends Seeder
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
                'name' => 'Q1. In the NIM Game (target 10, adding 1 or 2 each turn), which number is a losing position if the other player leaves it for you?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'If the other player reaches 7, you can only reach 8 or 9, so the other player wins on the next turn.',
                'options' => [
                    ['7', true],
                    ['6', false],
                    ['8', false],
                    ['9', false],
                ],
            ],
            [
                'name' => 'Q2. In the Addition Chart (page 150), what is the sum of the two numbers in the top row of the red window frame (10 and 11)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 + 11 = 21.',
                'options' => [
                    ['21', true],
                    ['22', false],
                    ['23', false],
                    ['20', false],
                ],
            ],
            [
                'name' => 'Q3. What fraction of the Asiatic elephant population is in India (page 152)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 152 states that 3/5 of the Asiatic elephant population is in India.',
                'options' => [
                    ['3/5', true],
                    ['3/4', false],
                    ['2/5', false],
                    ['1/5', false],
                ],
            ],
            [
                'name' => 'Q4. What is the next number in the sequence: 7645, 7670, ____?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Each step adds 25: 7670 + 25 = 7695.',
                'options' => [
                    ['7695', true],
                    ['7685', false],
                    ['7700', false],
                    ['7720', false],
                ],
            ],
            [
                'name' => 'Q5. In place-value regrouping, 10 Hundreds (10 H) equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 H = 1 Th (1 Thousand).',
                'options' => [
                    ['1 Thousand (1 Th)', true],
                    ['1 Ten (1 T)', false],
                    ['100 Tens', false],
                    ['10 Ones', false],
                ],
            ],
            [
                'name' => 'Q6. Maharashtra has 444 tigers, Madhya Pradesh has 785 tigers, and Uttarakhand has 560 tigers. How many tigers are there in all three states?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '444 + 785 + 560 = 1789 tigers.',
                'options' => [
                    ['1789', true],
                    ['1689', false],
                    ['1779', false],
                    ['1345', false],
                ],
            ],
            [
                'name' => 'Q7. In a juice factory, orange juice (3364 bottles) is 1257 more than guava juice (2107 bottles) and 1417 less than passion fruit juice. How many bottles of passion fruit juice are made?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3364 + 1417 = 4781 bottles.',
                'options' => [
                    ['4781', true],
                    ['4681', false],
                    ['4881', false],
                    ['1947', false],
                ],
            ],
            [
                'name' => 'Q8. In 2022, a town had 6557 buses and 5247 fewer tractors than buses. How many tractors were there?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6557 − 5247 = 1310 tractors.',
                'options' => [
                    ['1310', true],
                    ['1320', false],
                    ['1210', false],
                    ['1410', false],
                ],
            ],
            [
                'name' => 'Q9. What is 4285 + 2132?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4285 + 2132 = 6417.',
                'options' => [
                    ['6417', true],
                    ['6317', false],
                    ['6407', false],
                    ['6517', false],
                ],
            ],
            [
                'name' => 'Q10. What is 7293 − 2819?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '7293 − 2819 = 4474.',
                'options' => [
                    ['4474', true],
                    ['4484', false],
                    ['4574', false],
                    ['4374', false],
                ],
            ],
            [
                'name' => 'Q11. What is 8263 + 3737?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8263 + 3737 = 12,000.',
                'options' => [
                    ['12,000', true],
                    ['11,900', false],
                    ['11,000', false],
                    ['12,100', false],
                ],
            ],
            [
                'name' => 'Q12. What is 4011 − 3666?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4011 − 3666 = 345.',
                'options' => [
                    ['345', true],
                    ['445', false],
                    ['355', false],
                    ['335', false],
                ],
            ],
            [
                'name' => 'Q13. What is 4596 + 104?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4596 + 4 + 100 = 4700.',
                'options' => [
                    ['4700', true],
                    ['4690', false],
                    ['4600', false],
                    ['4710', false],
                ],
            ],
            [
                'name' => 'Q14. What is 3999 + 290?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4000 + 290 − 1 = 4289.',
                'options' => [
                    ['4289', true],
                    ['4299', false],
                    ['4189', false],
                    ['4279', false],
                ],
            ],
            [
                'name' => 'Q15. Compare without calculating: 76 + 85 ____ 80 + 86.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '76 < 80 and 85 < 86, so 76 + 85 < 80 + 86.',
                'options' => [
                    ['<', true],
                    ['>', false],
                    ['=', false],
                    ['Cannot be compared', false],
                ],
            ],
            [
                'name' => 'Q16. Given 845 − 394 = 451, what is 845 − 395?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Subtracting 1 more reduces the difference by 1: 451 − 1 = 450.',
                'options' => [
                    ['450', true],
                    ['452', false],
                    ['440', false],
                    ['460', false],
                ],
            ],
            [
                'name' => 'Q17. What is 5005 + 4895?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5005 + 4895 = 9900.',
                'options' => [
                    ['9900', true],
                    ['9800', false],
                    ['9910', false],
                    ['8900', false],
                ],
            ],
            [
                'name' => 'Q18. What is 3444 − 2555?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3444 − 2555 = 889.',
                'options' => [
                    ['889', true],
                    ['989', false],
                    ['899', false],
                    ['789', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 76 + 85 is less than 80 + 86. Reason (R): Both 76 < 80 and 85 < 86.',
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
                'name' => 'Q20. Assertion (A): We can fill a 3 × 3 grid with 1–9 so that every pair of neighbouring squares has an EVEN difference. Reason (R): The difference between an odd number and an even number is always odd.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (an all-even difference grid is impossible), while R is true.',
                'options' => [
                    ['A is false, but R is true', true],
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                ],
            ],

            // Section B: Very Short Answer (Q21–Q25)
            [
                'name' => 'Q21. In the Addition Chart (page 150), how many times does 9 appear, and why do no rows contain only even numbers?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '9 appears 10 times. No row has only even numbers because consecutive numbers 0, 1, 2, ... alternate between even and odd.',
                'options' => [
                    ['10 times; consecutive sums alternate between even and odd', true],
                    ['9 times; every row has only even numbers', false],
                    ['12 times; consecutive sums alternate between even and odd', false],
                    ['10 times; row 0 has only even numbers', false],
                ],
            ],
            [
                'name' => 'Q22. Solve: (a) 8787 − 99 and (b) 1575 − 125.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 8688; (b) 1450.',
                'options' => [
                    ['(a) 8688, (b) 1450', true],
                    ['(a) 8686, (b) 1450', false],
                    ['(a) 8688, (b) 1350', false],
                    ['(a) 8698, (b) 1425', false],
                ],
            ],
            [
                'name' => 'Q23. Solve: (a) 3695 + 4208 and (b) 2507 + 6847.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 7903; (b) 9354.',
                'options' => [
                    ['(a) 7903, (b) 9354', true],
                    ['(a) 7803, (b) 9354', false],
                    ['(a) 7903, (b) 9254', false],
                    ['(a) 7913, (b) 9344', false],
                ],
            ],
            [
                'name' => 'Q24. Find: (a) 139 + 175 = 314, so 314 − 175 = ____; (b) 354 + 167 = 521, so 354 + 168 = ____.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 139; (b) 522.',
                'options' => [
                    ['(a) 139, (b) 522', true],
                    ['(a) 175, (b) 522', false],
                    ['(a) 139, (b) 520', false],
                    ['(a) 149, (b) 521', false],
                ],
            ],
            [
                'name' => 'Q25. How many more elephants are in Karnataka (6049) than in Kerala (3054)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '6049 − 3054 = 2995 elephants.',
                'options' => [
                    ['2995', true],
                    ['3005', false],
                    ['2985', false],
                    ['3995', false],
                ],
            ],

            // Section C: Short Answer (Q26–Q31)
            [
                'name' => 'Q26. Solve: (a) 3158 + 1052, (b) 3863 + 4188, and (c) 5000 − 4124.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 4210; (b) 8051; (c) 876.',
                'options' => [
                    ['(a) 4210, (b) 8051, (c) 876', true],
                    ['(a) 4200, (b) 8051, (c) 876', false],
                    ['(a) 4210, (b) 7951, (c) 976', false],
                    ['(a) 4210, (b) 8051, (c) 886', false],
                ],
            ],
            [
                'name' => 'Q27. Solve: (a) 8006 − 5567 and (b) 9018 − 487.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 2439; (b) 8531.',
                'options' => [
                    ['(a) 2439, (b) 8531', true],
                    ['(a) 2539, (b) 8531', false],
                    ['(a) 2439, (b) 8631', false],
                    ['(a) 2449, (b) 8521', false],
                ],
            ],
            [
                'name' => 'Q28. Look at the blue window frame on the Addition Chart (page 150) containing 7, 8, 9 (row 0), 8, 9, 10 (row 1), and 9, 10, 11 (row 2). Find: (a) the sum of the middle row (8+9+10), (b) the sum of the middle column (8+9+10), and (c) the sum of the main diagonal (7+9+11).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 8 + 9 + 10 = 27; (b) 8 + 9 + 10 = 27; (c) 7 + 9 + 11 = 27 (all equal 3 × 9 = 27).',
                'options' => [
                    ['(a) 27, (b) 27, (c) 27', true],
                    ['(a) 24, (b) 27, (c) 30', false],
                    ['(a) 27, (b) 24, (c) 27', false],
                    ['(a) 28, (b) 28, (c) 28', false],
                ],
            ],
            [
                'name' => 'Q29. Solve: (a) 2783 + 378, (b) 4999 + 3888, and (c) 5768 + 4053.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 3161; (b) 8887; (c) 9821.',
                'options' => [
                    ['(a) 3161, (b) 8887, (c) 9821', true],
                    ['(a) 3151, (b) 8887, (c) 9821', false],
                    ['(a) 3161, (b) 8877, (c) 9721', false],
                    ['(a) 3161, (b) 8887, (c) 9811', false],
                ],
            ],
            [
                'name' => 'Q30. Solve: (a) 4456 − 2768 and (b) 3400 − 897.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 1688; (b) 2503.',
                'options' => [
                    ['(a) 1688, (b) 2503', true],
                    ['(a) 1788, (b) 2503', false],
                    ['(a) 1688, (b) 2603', false],
                    ['(a) 1698, (b) 2513', false],
                ],
            ],
            [
                'name' => 'Q31. Compare without calculating using <, =, or >: (a) 54 + 97 ____ 54 + 90; (b) 84 − 68 ____ 90 − 68; (c) 73 − 54 ____ 73 − 56.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) >; (b) <; (c) >.',
                'options' => [
                    ['(a) >, (b) <, (c) >', true],
                    ['(a) >, (b) >, (c) >', false],
                    ['(a) <, (b) <, (c) <', false],
                    ['(a) >, (b) <, (c) <', false],
                ],
            ],

            // Section D: Long Answer (Q32–Q35)
            [
                'name' => 'Q32. Solve: (a) 1465 + 632, (b) 3567 + 77, (c) 8263 + 3737, and (d) 5429 + 3287.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 2097; (b) 3644; (c) 12000; (d) 8716.',
                'options' => [
                    ['(a) 2097, (b) 3644, (c) 12000, (d) 8716', true],
                    ['(a) 2087, (b) 3644, (c) 12000, (d) 8716', false],
                    ['(a) 2097, (b) 3634, (c) 11900, (d) 8616', false],
                    ['(a) 2097, (b) 3644, (c) 12000, (d) 8706', false],
                ],
            ],
            [
                'name' => 'Q33. Solve: (a) 3683 − 971, (b) 8432 − 46, (c) 4011 − 3666, and (d) 5203 − 2745.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 2712; (b) 8386; (c) 345; (d) 2458.',
                'options' => [
                    ['(a) 2712, (b) 8386, (c) 345, (d) 2458', true],
                    ['(a) 2712, (b) 8396, (c) 345, (d) 2458', false],
                    ['(a) 2612, (b) 8386, (c) 445, (d) 2558', false],
                    ['(a) 2712, (b) 8386, (c) 355, (d) 2448', false],
                ],
            ],
            [
                'name' => 'Q34. Solve: (a) 8948 + 97, (b) 6062 + 3809, (c) 8004 − 3107, and (d) 7561 − 2933.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 9045; (b) 9871; (c) 4897; (d) 4628.',
                'options' => [
                    ['(a) 9045, (b) 9871, (c) 4897, (d) 4628', true],
                    ['(a) 9035, (b) 9871, (c) 4897, (d) 4628', false],
                    ['(a) 9045, (b) 9771, (c) 4997, (d) 4638', false],
                    ['(a) 9045, (b) 9871, (c) 4887, (d) 4528', false],
                ],
            ],
            [
                'name' => 'Q35. Roja wants to deposit ₹1240 and Rani wants to deposit ₹3578 in the School Panchayat Bank using notes of ₹500, ₹100, ₹50, ₹10 and coins of ₹5, ₹2, ₹1. (a) Find the total money both deposit together. (b) Find a combination of notes for Roja\'s ₹1240 using the fewest notes. (c) How much more does Rani deposit than Raju (₹2045)?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 1240 + 3578 = ₹4818. (b) 2×500 (1000) + 2×100 (200) + 4×10 (40) = ₹1240 (8 notes). (c) 3578 − 2045 = ₹1533.',
                'options' => [
                    ['(a) ₹4818, (b) 2×500 + 2×100 + 4×10, (c) ₹1533', true],
                    ['(a) ₹4818, (b) 2×500 + 2×100 + 4×10, (c) ₹1433', false],
                    ['(a) ₹4718, (b) 2×500 + 1×100 + 4×10, (c) ₹1533', false],
                    ['(a) ₹4818, (b) 1×500 + 7×100 + 4×10, (c) ₹1523', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Juice Factory Comparison): In a month, a juice factory makes 1348 bottles of pineapple juice, 2107 of guava, 3364 of orange, and 4781 of passion fruit. Answer: (i) Total bottles of pineapple and guava together? (ii) Difference between passion fruit and orange juice bottles? (iii) Total bottles of all four juices?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 1348 + 2107 = 3455. (ii) 4781 − 3364 = 1417. (iii) 3455 + 3364 + 4781 = 11,600.',
                'options' => [
                    ['(i) 3455, (ii) 1417, (iii) 11,600', true],
                    ['(i) 3455, (ii) 1417, (iii) 11,500', false],
                    ['(i) 3355, (ii) 1317, (iii) 11,600', false],
                    ['(i) 3455, (ii) 1517, (iii) 10,600', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Elephant & Tiger Totals): Karnataka has 6049 elephants, Kerala has 3054, Assam has 5719, and Meghalaya has 1754. Maharashtra has 444 tigers, Madhya Pradesh has 785, and Uttarakhand has 560. Answer: (i) Total elephants across these 4 states? (ii) Total tigers across these 3 states? (iii) How many more elephants than tigers are there across these listed states?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 6049 + 3054 + 5719 + 1754 = 9103 + 7473 = 16,576. (ii) 444 + 785 + 560 = 1789. (iii) 16,576 − 1789 = 14,787.',
                'options' => [
                    ['(i) 16,576, (ii) 1789, (iii) 14,787', true],
                    ['(i) 16,576, (ii) 1789, (iii) 14,687', false],
                    ['(i) 16,476, (ii) 1789, (iii) 14,687', false],
                    ['(i) 16,576, (ii) 1689, (iii) 14,887', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Mental Math Shortcuts): Students use shortcuts: (i) 8787 − 99 = 8787 − 100 + 1; (ii) 4990 + 310 = 5000 + 300; (iii) 456 + 209 = 665, so 446 + 219 = 665. Answer: (i) Value of 8787 − 99? (ii) Value of 4990 + 310? (iii) Value of 3999 + 290 using the same idea (4000 + 290 − 1)?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 8688. (ii) 5300. (iii) 4289.',
                'options' => [
                    ['(i) 8688, (ii) 5300, (iii) 4289', true],
                    ['(i) 8686, (ii) 5300, (iii) 4289', false],
                    ['(i) 8688, (ii) 5200, (iii) 4299', false],
                    ['(i) 8688, (ii) 5300, (iii) 4189', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Elephants, Tigers, and Leopards, Board Set-3', $questions);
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
