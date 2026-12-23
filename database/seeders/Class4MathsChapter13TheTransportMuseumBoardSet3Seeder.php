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

class Class4MathsChapter13TheTransportMuseumBoardSet3Seeder extends Seeder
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
                'name' => 'Q1. What is 8 × 10?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8 × 10 = 8 Tens = 80.',
                'options' => [
                    ['80', true],
                    ['18', false],
                    ['800', false],
                    ['40', false],
                ],
            ],
            [
                'name' => 'Q2. What is 9 × 15 in the Times-15 table?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(9 × 10) + (9 × 5) = 90 + 45 = 135.',
                'options' => [
                    ['135', true],
                    ['125', false],
                    ['145', false],
                    ['130', false],
                ],
            ],
            [
                'name' => 'Q3. What is 14 × 10 (14 Tens on page 188)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 Tens + 4 Tens = 100 + 40 = 140.',
                'options' => [
                    ['140', true],
                    ['104', false],
                    ['1400', false],
                    ['24', false],
                ],
            ],
            [
                'name' => 'Q4. What is 65 × 10?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '65 × 10 = 650.',
                'options' => [
                    ['650', true],
                    ['65', false],
                    ['605', false],
                    ['6500', false],
                ],
            ],
            [
                'name' => 'Q5. What is 87 × 10?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '87 × 10 = 870.',
                'options' => [
                    ['870', true],
                    ['87', false],
                    ['807', false],
                    ['8700', false],
                ],
            ],
            [
                'name' => 'Q6. What is 12 × 20?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '12 × 2 Tens = 24 Tens = 240.',
                'options' => [
                    ['240', true],
                    ['120', false],
                    ['220', false],
                    ['24', false],
                ],
            ],
            [
                'name' => 'Q7. What is 24 × 40?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '24 × 4 = 96, so 24 × 40 = 960.',
                'options' => [
                    ['960', true],
                    ['860', false],
                    ['96', false],
                    ['940', false],
                ],
            ],
            [
                'name' => 'Q8. What is 16 × 43?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '16 × 40 + 16 × 3 = 640 + 48 = 688.',
                'options' => [
                    ['688', true],
                    ['678', false],
                    ['698', false],
                    ['588', false],
                ],
            ],
            [
                'name' => 'Q9. What is 53 × 100?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '53 × 100 = 5300.',
                'options' => [
                    ['5300', true],
                    ['530', false],
                    ['5030', false],
                    ['53,000', false],
                ],
            ],
            [
                'name' => 'Q10. What is 22 × 200 (page 194)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '22 × 2 = 44, so 22 × 200 = 4400.',
                'options' => [
                    ['4400', true],
                    ['2200', false],
                    ['440', false],
                    ['4000', false],
                ],
            ],
            [
                'name' => 'Q11. What is 23 × 200?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '23 × 2 = 46, so 23 × 200 = 4600.',
                'options' => [
                    ['4600', true],
                    ['460', false],
                    ['2300', false],
                    ['4200', false],
                ],
            ],
            [
                'name' => 'Q12. What is 30 × 200?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '30 × 200 = 6000.',
                'options' => [
                    ['6000', true],
                    ['600', false],
                    ['3200', false],
                    ['60,000', false],
                ],
            ],
            [
                'name' => 'Q13. What is 140 × 16?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '14 × 16 = 224, so 140 × 16 = 2240.',
                'options' => [
                    ['2240', true],
                    ['2140', false],
                    ['224', false],
                    ['2340', false],
                ],
            ],
            [
                'name' => 'Q14. What is 60 ÷ 10?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '60 ÷ 10 = 6.',
                'options' => [
                    ['6', true],
                    ['60', false],
                    ['10', false],
                    ['1', false],
                ],
            ],
            [
                'name' => 'Q15. What is 459 ÷ 3?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '459 ÷ 3 = 153.',
                'options' => [
                    ['153', true],
                    ['143', false],
                    ['163', false],
                    ['150', false],
                ],
            ],
            [
                'name' => 'Q16. What is 319 × 26?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '319 × 26 = 8294.',
                'options' => [
                    ['8294', true],
                    ['8194', false],
                    ['8284', false],
                    ['8394', false],
                ],
            ],
            [
                'name' => 'Q17. Balu brings ₹20 notes to buy a ₹750 ticket. How many ₹20 notes must he give the cashier?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '37 × 20 = ₹740 (not enough), so he needs 38 notes (₹760) and receives ₹10 change.',
                'options' => [
                    ['38 notes (₹760, gets ₹10 change)', true],
                    ['37 notes (exact ₹750)', false],
                    ['35 notes (₹700)', false],
                    ['40 notes (₹800)', false],
                ],
            ],
            [
                'name' => 'Q18. If 1 Minibus carries 20 people, how many people can travel in 20 Minibuses (page 202)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '20 × 20 = 400 people.',
                'options' => [
                    ['400', true],
                    ['200', false],
                    ['40', false],
                    ['412', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 11 × 100 = 1100 and 11 × 200 = 2200. Reason (R): Doubling the group size from 100 to 200 doubles the product from 1100 to 2200.',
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
                'name' => 'Q20. Assertion (A): In 508 ÷ 18, the remainder is 0. Reason (R): 18 × 28 = 504, so 4 is left over.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (the remainder is 4, not 0), while R is true.',
                'options' => [
                    ['A is false, but R is true', true],
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                ],
            ],

            // Section B: Very Short Answer (Q21–Q25)
            [
                'name' => 'Q21. Solve: (a) 21 × 10 and (b) 42 × 10.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 210; (b) 420.',
                'options' => [
                    ['(a) 210, (b) 420', true],
                    ['(a) 21, (b) 42', false],
                    ['(a) 2100, (b) 4200', false],
                    ['(a) 31, (b) 52', false],
                ],
            ],
            [
                'name' => 'Q22. Solve: (a) 5 × 500 and (b) 15 × 100.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 2500; (b) 1500.',
                'options' => [
                    ['(a) 2500, (b) 1500', true],
                    ['(a) 250, (b) 150', false],
                    ['(a) 2500, (b) 150', false],
                    ['(a) 5000, (b) 1500', false],
                ],
            ],
            [
                'name' => 'Q23. Solve: (a) 4 ÷ 2 and (b) 40 ÷ 20.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 2; (b) 2.',
                'options' => [
                    ['(a) 2, (b) 2', true],
                    ['(a) 2, (b) 20', false],
                    ['(a) 4, (b) 2', false],
                    ['(a) 20, (b) 20', false],
                ],
            ],
            [
                'name' => 'Q24. Using the pattern on page 201 (12 × 13 = 156, 13 × 13 = 169), find 12 × 14.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '10s digit = 1, middle digit = 2 + 4 = 6, ones digit = 2 × 4 = 8, so 12 × 14 = 168.',
                'options' => [
                    ['168', true],
                    ['158', false],
                    ['178', false],
                    ['164', false],
                ],
            ],
            [
                'name' => 'Q25. Find the quotient and remainder of 125 ÷ 15.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Quotient = 8, Remainder = 5 (15 × 8 + 5 = 125).',
                'options' => [
                    ['Quotient = 8, Remainder = 5', true],
                    ['Quotient = 7, Remainder = 20', false],
                    ['Quotient = 8, Remainder = 0', false],
                    ['Quotient = 9, Remainder = 5', false],
                ],
            ],

            // Section C: Short Answer (Q26–Q31)
            [
                'name' => 'Q26. Solve: (a) 35 × 76, (b) 498 × 9, and (c) 89 × 42.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 2660; (b) 4482; (c) 3738.',
                'options' => [
                    ['(a) 2660, (b) 4482, (c) 3738', true],
                    ['(a) 2560, (b) 4482, (c) 3738', false],
                    ['(a) 2660, (b) 4492, (c) 3638', false],
                    ['(a) 2660, (b) 4382, (c) 3728', false],
                ],
            ],
            [
                'name' => 'Q27. Divide and state quotient and remainder: (a) 658 ÷ 32 and (b) 974 ÷ 9.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 658 ÷ 32 = 20 R 18; (b) 974 ÷ 9 = 108 R 2.',
                'options' => [
                    ['(a) 20 R 18, (b) 108 R 2', true],
                    ['(a) 20 R 8, (b) 108 R 2', false],
                    ['(a) 21 R 14, (b) 108 R 2', false],
                    ['(a) 20 R 18, (b) 107 R 11', false],
                ],
            ],
            [
                'name' => 'Q28. Solve from Set A & B (page 195): (a) 14 × 50, (b) 7 × 25, and (c) 15 × 20.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 700; (b) 175; (c) 300.',
                'options' => [
                    ['(a) 700, (b) 175, (c) 300', true],
                    ['(a) 70, (b) 175, (c) 300', false],
                    ['(a) 700, (b) 165, (c) 250', false],
                    ['(a) 750, (b) 175, (c) 300', false],
                ],
            ],
            [
                'name' => 'Q29. Use the partial quotient method to solve 960 ÷ 64 (snake-boat race participants, page 197).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '10 boats = 640 participants (320 left); 5 boats = 320 participants (0 left). Total = 10 + 5 = 15 boats.',
                'options' => [
                    ['10 + 5 = 15 boats', true],
                    ['10 + 4 = 14 boats', false],
                    ['10 + 6 = 16 boats', false],
                    ['20 − 4 = 16 boats', false],
                ],
            ],
            [
                'name' => 'Q30. Solve: (a) 870 ÷ 10 (Manku\'s banana bunches), (b) 1000 ÷ 10 (Rukhma Bi\'s grandchildren), and (c) 400 ÷ 20.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 87 bunches; (b) ₹100; (c) 20.',
                'options' => [
                    ['(a) 87, (b) ₹100, (c) 20', true],
                    ['(a) 870, (b) ₹10, (c) 20', false],
                    ['(a) 87, (b) ₹100, (c) 200', false],
                    ['(a) 78, (b) ₹100, (c) 2', false],
                ],
            ],
            [
                'name' => 'Q31. Show three different ways to calculate 12 × 20 (page 189).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Way 1: (10×20) + (2×20) = 200 + 40 = 240. Way 2: (12×10) + (12×10) = 120 + 120 = 240. Way 3: 12 × 2 Tens = 24 Tens = 240.',
                'options' => [
                    ['200+40=240; 120+120=240; 12×2 Tens = 24 Tens = 240', true],
                    ['100+20=120; 60+60=120; 12×1 Ten = 120', false],
                    ['200+20=220; 110+110=220; 22 Tens = 220', false],
                    ['240+40=280; 140+140=280; 28 Tens = 280', false],
                ],
            ],

            // Section D: Long Answer (Q32–Q35)
            [
                'name' => 'Q32. Solve using splitting: (a) 15 × 14 (toy train), (b) 237 × 28, and (c) 389 × 57.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 210; (b) 6636; (c) 22173.',
                'options' => [
                    ['(a) 210, (b) 6636, (c) 22173', true],
                    ['(a) 210, (b) 6536, (c) 22173', false],
                    ['(a) 200, (b) 6636, (c) 22073', false],
                    ['(a) 210, (b) 6636, (c) 21173', false],
                ],
            ],
            [
                'name' => 'Q33. Solve from page 200: (a) 267 × 38, (b) 55 × 23, (c) 345 × 17, and (d) 704 × 11.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 10146; (b) 1265; (c) 5865; (d) 7744.',
                'options' => [
                    ['(a) 10146, (b) 1265, (c) 5865, (d) 7744', true],
                    ['(a) 10046, (b) 1265, (c) 5865, (d) 7744', false],
                    ['(a) 10146, (b) 1255, (c) 5765, (d) 7704', false],
                    ['(a) 10146, (b) 1265, (c) 5855, (d) 7044', false],
                ],
            ],
            [
                'name' => 'Q34. Solve from page 200: (a) 459 ÷ 3, (b) 774 ÷ 18, (c) 900 ÷ 15, and (d) 584 ÷ 25 (with remainder).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 153; (b) 43; (c) 60; (d) 23 R 9.',
                'options' => [
                    ['(a) 153, (b) 43, (c) 60, (d) 23 R 9', true],
                    ['(a) 153, (b) 42, (c) 60, (d) 23 R 9', false],
                    ['(a) 143, (b) 43, (c) 50, (d) 23 R 4', false],
                    ['(a) 153, (b) 43, (c) 60, (d) 22 R 34', false],
                ],
            ],
            [
                'name' => 'Q35. Complete the Mystery Matrix on page 184 (top-right 4×4 grid): Row 1 Col 1 = 32, Row 2 Col 3 = 42, Row 3 Col 2 = 45, Row 4 Col 3 = 21. Find the row headers (4, 6, 9, 3) and column headers (8, 5, 7) and find the missing product in Row 1 Col 2 and Row 2 Col 1.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Row headers: 4, 6, 9, 3. Column headers: 8, 5, 7. Row 1 Col 2 = 4 × 5 = 20; Row 2 Col 1 = 6 × 8 = 48.',
                'options' => [
                    ['Row 1 Col 2 = 20 (4×5); Row 2 Col 1 = 48 (6×8)', true],
                    ['Row 1 Col 2 = 24 (4×6); Row 2 Col 1 = 42 (6×7)', false],
                    ['Row 1 Col 2 = 28 (4×7); Row 2 Col 1 = 30 (6×5)', false],
                    ['Row 1 Col 2 = 15 (3×5); Row 2 Col 1 = 40 (5×8)', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Goa Sightseeing Trip): Amala and 35 classmates (36 children) plus 6 teachers take a double-decker bus with 25 seats (2 people per seat). Ticket price: Adult ₹899, Children ₹359. Answer: (i) Total people going on the trip? (ii) Total ticket cost for 6 teachers? (iii) Total ticket cost for 36 children?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 36 + 6 = 42 people. (ii) 6 × 899 = ₹5394. (iii) 36 × 359 = ₹12,924.',
                'options' => [
                    ['(i) 42 people, (ii) ₹5394, (iii) ₹12,924', true],
                    ['(i) 41 people, (ii) ₹5394, (iii) ₹12,565', false],
                    ['(i) 42 people, (ii) ₹5400, (iii) ₹12,924', false],
                    ['(i) 42 people, (ii) ₹4394, (iii) ₹11,924', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Amusement Park Coins): For a ₹750 ticket, Bujji brings ₹200 notes, Balu brings ₹20 notes, and Sansu brings ₹2 coins (page 201). Answer: (i) How many ₹200 notes must Bujji give and how much change does he get? (ii) How many ₹20 notes must Balu give and how much change does he get? (iii) How many ₹2 coins does Sansu give?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 4 notes (₹800), ₹50 change. (ii) 38 notes (₹760), ₹10 change. (iii) 750 ÷ 2 = 375 coins.',
                'options' => [
                    ['(i) 4 notes, ₹50 change; (ii) 38 notes, ₹10 change; (iii) 375 coins', true],
                    ['(i) 3 notes, ₹150 change; (ii) 37 notes, ₹10 change; (iii) 375 coins', false],
                    ['(i) 4 notes, ₹50 change; (ii) 38 notes, ₹10 change; (iii) 150 coins', false],
                    ['(i) 4 notes, ₹0 change; (ii) 37 notes, ₹0 change; (iii) 375 coins', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Multiples of 100): A student compares 30 × 100, 50 × 100, 80 × 100, and 80 × 50 (page 193). Answer: (i) What is 30 × 100? (ii) What is 50 × 100? (iii) Using 80 × 100 = 8000, what is 80 × 50?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 3000. (ii) 5000. (iii) 4000.',
                'options' => [
                    ['(i) 3000, (ii) 5000, (iii) 4000', true],
                    ['(i) 300, (ii) 500, (iii) 400', false],
                    ['(i) 3000, (ii) 5000, (iii) 2000', false],
                    ['(i) 3000, (ii) 5000, (iii) 8000', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'The Transport Museum, Board Set-3', $questions);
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
