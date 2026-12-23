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

class Class4MathsChapter13TheTransportMuseumBoardSet5Seeder extends Seeder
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
            ['name' => 'Chapter 13: The Transport Museum', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => 'Q1. What is 10 × 10 equal to?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 × 10 = 100.',
                'options' => [
                    ['100', true],
                    ['20', false],
                    ['1000', false],
                    ['10', false],
                ],
            ],
            [
                'name' => 'Q2. What is 8 × 15 in the Times-15 table?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(8 × 10) + (8 × 5) = 80 + 40 = 120.',
                'options' => [
                    ['120', true],
                    ['105', false],
                    ['135', false],
                    ['110', false],
                ],
            ],
            [
                'name' => 'Q3. What is 16 × 10?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '16 × 10 = 160.',
                'options' => [
                    ['160', true],
                    ['16', false],
                    ['1600', false],
                    ['26', false],
                ],
            ],
            [
                'name' => 'Q4. What is 70 × 10?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '70 × 10 = 700.',
                'options' => [
                    ['700', true],
                    ['70', false],
                    ['7000', false],
                    ['80', false],
                ],
            ],
            [
                'name' => 'Q5. What is 43 × 60?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '43 × 60 = 2580.',
                'options' => [
                    ['2580', true],
                    ['2480', false],
                    ['258', false],
                    ['2680', false],
                ],
            ],
            [
                'name' => 'Q6. What is 15 × 14?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '15 × 14 = 210.',
                'options' => [
                    ['210', true],
                    ['190', false],
                    ['200', false],
                    ['224', false],
                ],
            ],
            [
                'name' => 'Q7. What is 25 × 34?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '25 × 34 = 850.',
                'options' => [
                    ['850', true],
                    ['840', false],
                    ['750', false],
                    ['950', false],
                ],
            ],
            [
                'name' => 'Q8. What is 68 × 12?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '68 × 12 = 816.',
                'options' => [
                    ['816', true],
                    ['806', false],
                    ['826', false],
                    ['716', false],
                ],
            ],
            [
                'name' => 'Q9. What is 8 × 100?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8 × 100 = 800.',
                'options' => [
                    ['800', true],
                    ['80', false],
                    ['8000', false],
                    ['108', false],
                ],
            ],
            [
                'name' => 'Q10. What is 18 × 100?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '18 × 100 = 1800.',
                'options' => [
                    ['1800', true],
                    ['180', false],
                    ['18,000', false],
                    ['1080', false],
                ],
            ],
            [
                'name' => 'Q11. What is 4 × 400?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 × 400 = 1600.',
                'options' => [
                    ['1600', true],
                    ['160', false],
                    ['400', false],
                    ['1200', false],
                ],
            ],
            [
                'name' => 'Q12. What is 64 × 152 (Vande Bharat Mission passengers)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '64 × 152 = 9728.',
                'options' => [
                    ['9728', true],
                    ['9628', false],
                    ['9708', false],
                    ['8728', false],
                ],
            ],
            [
                'name' => 'Q13. What is 960 ÷ 64?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '960 ÷ 64 = 15.',
                'options' => [
                    ['15', true],
                    ['12', false],
                    ['10', false],
                    ['20', false],
                ],
            ],
            [
                'name' => 'Q14. What is 400 ÷ 10?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '400 ÷ 10 = 40.',
                'options' => [
                    ['40', true],
                    ['4', false],
                    ['400', false],
                    ['20', false],
                ],
            ],
            [
                'name' => 'Q15. What is 525 ÷ 5?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '525 ÷ 5 = 105.',
                'options' => [
                    ['105', true],
                    ['15', false],
                    ['115', false],
                    ['100', false],
                ],
            ],
            [
                'name' => 'Q16. What is 498 × 9?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(500 × 9) − (2 × 9) = 4500 − 18 = 4482.',
                'options' => [
                    ['4482', true],
                    ['4492', false],
                    ['4382', false],
                    ['4582', false],
                ],
            ],
            [
                'name' => 'Q17. How many ₹2 coins does Sansu need to pay ₹750 for an amusement park ticket?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '750 ÷ 2 = 375 coins.',
                'options' => [
                    ['375 coins', true],
                    ['150 coins', false],
                    ['350 coins', false],
                    ['275 coins', false],
                ],
            ],
            [
                'name' => 'Q18. On page 202, how many people can travel on 75 Cycles (1 person per cycle)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '75 × 1 = 75 people.',
                'options' => [
                    ['75', true],
                    ['150', false],
                    ['156', false],
                    ['400', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 14 × 500 = 7000 and 7 × 500 = 3500. Reason (R): Halving 14 to 7 halves the product from 7000 to 3500.',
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
                'name' => 'Q20. Assertion (A): 94 ÷ 11 gives quotient 9 and remainder 5. Reason (R): 11 × 8 = 88, so 94 − 88 = 6 is the remainder.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (94 ÷ 11 gives quotient 8 and remainder 6), while R is true.',
                'options' => [
                    ['A is false, but R is true', true],
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                ],
            ],

            // Section B: Very Short Answer (Q21–Q25)
            [
                'name' => 'Q21. Solve: (a) 6 × 14 and (b) 5 × 15.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 84; (b) 75.',
                'options' => [
                    ['(a) 84, (b) 75', true],
                    ['(a) 42, (b) 75', false],
                    ['(a) 84, (b) 65', false],
                    ['(a) 74, (b) 85', false],
                ],
            ],
            [
                'name' => 'Q22. Solve: (a) 26 × 10 and (b) 87 × 10.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 260; (b) 870.',
                'options' => [
                    ['(a) 260, (b) 870', true],
                    ['(a) 26, (b) 87', false],
                    ['(a) 2600, (b) 8700', false],
                    ['(a) 206, (b) 807', false],
                ],
            ],
            [
                'name' => 'Q23. Solve: (a) 80 × 50 and (b) 40 × 50.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 4000; (b) 2000.',
                'options' => [
                    ['(a) 4000, (b) 2000', true],
                    ['(a) 400, (b) 200', false],
                    ['(a) 4000, (b) 1000', false],
                    ['(a) 8000, (b) 4000', false],
                ],
            ],
            [
                'name' => 'Q24. Solve: (a) 870 ÷ 10 and (b) 1000 ÷ 10.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 87; (b) 100.',
                'options' => [
                    ['(a) 87, (b) 100', true],
                    ['(a) 870, (b) 10', false],
                    ['(a) 87, (b) 10', false],
                    ['(a) 78, (b) 100', false],
                ],
            ],
            [
                'name' => 'Q25. How many passengers travelled in each of the 3 coaches of the Punjab Mail on 12 October 1912 if there were 96 passengers in all?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '96 ÷ 3 = 32 passengers per coach.',
                'options' => [
                    ['32 passengers', true],
                    ['24 passengers', false],
                    ['30 passengers', false],
                    ['48 passengers', false],
                ],
            ],

            // Section C: Short Answer (Q26–Q31)
            [
                'name' => 'Q26. Solve: (a) 16 × 43, (b) 39 × 13, and (c) 68 × 12.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 688; (b) 507; (c) 816.',
                'options' => [
                    ['(a) 688, (b) 507, (c) 816', true],
                    ['(a) 678, (b) 507, (c) 816', false],
                    ['(a) 688, (b) 497, (c) 806', false],
                    ['(a) 588, (b) 517, (c) 816', false],
                ],
            ],
            [
                'name' => 'Q27. Divide and state quotient and remainder: (a) 508 ÷ 18 and (b) 440 ÷ 22.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 28 R 4; (b) 20 R 0.',
                'options' => [
                    ['(a) 28 R 4, (b) 20 R 0', true],
                    ['(a) 27 R 22, (b) 20 R 0', false],
                    ['(a) 28 R 4, (b) 22 R 0', false],
                    ['(a) 28 R 2, (b) 20 R 2', false],
                ],
            ],
            [
                'name' => 'Q28. Solve: (a) 11 × 200, (b) 14 × 300, and (c) 7 × 800.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 2200; (b) 4200; (c) 5600.',
                'options' => [
                    ['(a) 2200, (b) 4200, (c) 5600', true],
                    ['(a) 220, (b) 420, (c) 560', false],
                    ['(a) 2200, (b) 3200, (c) 5600', false],
                    ['(a) 1100, (b) 4200, (c) 4900', false],
                ],
            ],
            [
                'name' => 'Q29. Solve: (a) 89 × 42 and (b) 704 × 11.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 3738; (b) 7744.',
                'options' => [
                    ['(a) 3738, (b) 7744', true],
                    ['(a) 3638, (b) 7744', false],
                    ['(a) 3738, (b) 7044', false],
                    ['(a) 3728, (b) 7704', false],
                ],
            ],
            [
                'name' => 'Q30. Solve: (a) 459 ÷ 3 and (b) 900 ÷ 15.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 153; (b) 60.',
                'options' => [
                    ['(a) 153, (b) 60', true],
                    ['(a) 143, (b) 60', false],
                    ['(a) 153, (b) 50', false],
                    ['(a) 163, (b) 45', false],
                ],
            ],
            [
                'name' => 'Q31. In Set C (page 195), explain why 44 × 10 = 22 × 20 and 16 × 100 = 4 × 400.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '44 × 10 = 440 and 22 × 20 = 440 (halving one factor and doubling the other keeps the product equal). Similarly, 16 × 100 = 1600 and 4 × 400 = 1600 (dividing one by 4 and multiplying the other by 4 keeps the product equal).',
                'options' => [
                    ['44×10 = 22×20 = 440 (halve & double); 16×100 = 4×400 = 1600 (divide by 4 & multiply by 4)', true],
                    ['44×10 = 440 and 22×20 = 220; they are not equal', false],
                    ['16×100 = 160 and 4×400 = 1600', false],
                    ['Only addition keeps products equal', false],
                ],
            ],

            // Section D: Long Answer (Q32–Q35)
            [
                'name' => 'Q32. Solve: (a) 237 × 28, (b) 140 × 16, (c) 389 × 57, and (d) 319 × 26.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 6636; (b) 2240; (c) 22173; (d) 8294.',
                'options' => [
                    ['(a) 6636, (b) 2240, (c) 22173, (d) 8294', true],
                    ['(a) 6536, (b) 2240, (c) 22173, (d) 8194', false],
                    ['(a) 6636, (b) 2140, (c) 22073, (d) 8294', false],
                    ['(a) 6636, (b) 2240, (c) 21173, (d) 8284', false],
                ],
            ],
            [
                'name' => 'Q33. Solve: (a) 807 ÷ 24, (b) 692 ÷ 33, (c) 996 ÷ 45, and (d) 864 ÷ 26 (state quotient and remainder for each).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 33 R 15; (b) 20 R 32; (c) 22 R 6; (d) 33 R 6.',
                'options' => [
                    ['(a) 33 R 15, (b) 20 R 32, (c) 22 R 6, (d) 33 R 6', true],
                    ['(a) 32 R 39, (b) 20 R 32, (c) 22 R 6, (d) 33 R 6', false],
                    ['(a) 33 R 15, (b) 21 R 1, (c) 21 R 51, (d) 33 R 6', false],
                    ['(a) 33 R 15, (b) 20 R 32, (c) 22 R 6, (d) 32 R 32', false],
                ],
            ],
            [
                'name' => 'Q34. Solve from page 200: (a) 35 × 76, (b) 267 × 38, (c) 55 × 23, and (d) 345 × 17.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 2660; (b) 10146; (c) 1265; (d) 5865.',
                'options' => [
                    ['(a) 2660, (b) 10146, (c) 1265, (d) 5865', true],
                    ['(a) 2560, (b) 10146, (c) 1265, (d) 5865', false],
                    ['(a) 2660, (b) 10046, (c) 1255, (d) 5765', false],
                    ['(a) 2660, (b) 10146, (c) 1265, (d) 5855', false],
                ],
            ],
            [
                'name' => 'Q35. Solve from page 200: (a) 774 ÷ 18, (b) 304 ÷ 12, (c) 670 ÷ 9, (d) 584 ÷ 25, and (e) 974 ÷ 9 (with remainders where applicable).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 43; (b) 25 R 4; (c) 74 R 4; (d) 23 R 9; (e) 108 R 2.',
                'options' => [
                    ['(a) 43, (b) 25 R 4, (c) 74 R 4, (d) 23 R 9, (e) 108 R 2', true],
                    ['(a) 43, (b) 24 R 16, (c) 74 R 4, (d) 23 R 9, (e) 108 R 2', false],
                    ['(a) 42, (b) 25 R 4, (c) 73 R 13, (d) 23 R 9, (e) 108 R 2', false],
                    ['(a) 43, (b) 25 R 4, (c) 74 R 4, (d) 22 R 34, (e) 107 R 11', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Kedar\'s Brick Kiln): Kedar\'s kiln makes 125 bricks per day and sells each brick for ₹9 (page 199). Answer: (i) How many bricks are made in 10 days? (ii) How many bricks are made in a 30-day month? (iii) How much money is earned in a 30-day month?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 125 × 10 = 1250 bricks. (ii) 125 × 30 = 3750 bricks. (iii) 3750 × 9 = ₹33,750.',
                'options' => [
                    ['(i) 1250, (ii) 3750, (iii) ₹33,750', true],
                    ['(i) 1250, (ii) 3650, (iii) ₹32,850', false],
                    ['(i) 125, (ii) 3750, (iii) ₹33,250', false],
                    ['(i) 1250, (ii) 3750, (iii) ₹30,750', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Chinnu\'s Coins): Five friends buy tickets costing ₹750 each using different notes/coins (page 201). Munna brings ₹50 notes, Chinnu brings ₹5 coins, and Sansu brings ₹2 coins. Answer: (i) How many ₹50 notes does Munna bring? (ii) How many ₹5 coins does Chinnu bring? (iii) How many ₹2 coins does Sansu bring?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 750 ÷ 50 = 15 notes. (ii) 750 ÷ 5 = 150 coins. (iii) 750 ÷ 2 = 375 coins.',
                'options' => [
                    ['(i) 15 notes, (ii) 150 coins, (iii) 375 coins', true],
                    ['(i) 15 notes, (ii) 125 coins, (iii) 350 coins', false],
                    ['(i) 20 notes, (ii) 150 coins, (iii) 375 coins', false],
                    ['(i) 15 notes, (ii) 150 coins, (iii) 275 coins', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Transport Vehicles): On page 202, students match vehicles with passenger capacities: 52 Autos (3 each), 103 Cars (4 each), and 20 Minibuses (20 each). Answer: (i) Total passengers in 52 Autos? (ii) Total passengers in 103 Cars? (iii) Total passengers in 20 Minibuses?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 52 × 3 = 156. (ii) 103 × 4 = 412. (iii) 20 × 20 = 400.',
                'options' => [
                    ['(i) 156, (ii) 412, (iii) 400', true],
                    ['(i) 156, (ii) 400, (iii) 412', false],
                    ['(i) 150, (ii) 412, (iii) 200', false],
                    ['(i) 75, (ii) 412, (iii) 400', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'The Transport Museum, Board Set-5', $questions);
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
