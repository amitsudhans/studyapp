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

class Class5MathsChapter9CoconutFarmBoardSet4Seeder extends Seeder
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
                'name' => 'Q1. If 4 × 7 = 28, which of the following is NOT a related division fact?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'From 4 × 7 = 28, the related division facts are 28 ÷ 4 = 7 and 28 ÷ 7 = 4. So 28 ÷ 2 = 14 is not from 4 × 7 = 28.',
                'options' => [
                    ['28 ÷ 2 = 14', true],
                    ['28 ÷ 4 = 7', false],
                    ['28 ÷ 7 = 4', false],
                    ['Both 28 ÷ 4 = 7 and 28 ÷ 7 = 4 are related', false],
                ],
            ],
            [
                'name' => 'Q2. What is 500 ÷ 5?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5 × 100 = 500, so 500 ÷ 5 = 100.',
                'options' => [
                    ['100', true],
                    ['10', false],
                    ['50', false],
                    ['1,000', false],
                ],
            ],
            [
                'name' => 'Q3. What is 2,000 ÷ 20?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2,000 ÷ 20 = 100.',
                'options' => [
                    ['100', true],
                    ['10', false],
                    ['1,000', false],
                    ['200', false],
                ],
            ],
            [
                'name' => 'Q4. What is 630 ÷ 63?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '63 × 10 = 630, so 630 ÷ 63 = 10.',
                'options' => [
                    ['10', true],
                    ['100', false],
                    ['1', false],
                    ['63', false],
                ],
            ],
            [
                'name' => 'Q5. What is 7,500 ÷ 750?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '750 × 10 = 7,500, so 7,500 ÷ 750 = 10.',
                'options' => [
                    ['10', true],
                    ['100', false],
                    ['1', false],
                    ['75', false],
                ],
            ],
            [
                'name' => 'Q6. Fill in the blank: _____ ÷ 100 = 70.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '70 × 100 = 7,000.',
                'options' => [
                    ['7,000', true],
                    ['700', false],
                    ['70,000', false],
                    ['70', false],
                ],
            ],
            [
                'name' => 'Q7. Using repeated halving, what is 144 ÷ 4?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Half of 144 is 72; half of 72 is 36.',
                'options' => [
                    ['36', true],
                    ['72', false],
                    ['18', false],
                    ['32', false],
                ],
            ],
            [
                'name' => 'Q8. Using place value, 535 ÷ 25 gives quotient 21 and remainder 10. How many bags of capacity 25 coconuts are needed to pack all 535 coconuts?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '21 full bags hold 525 coconuts, and 1 more bag is needed for the remaining 10 coconuts. Total = 22 bags.',
                'options' => [
                    ['22 bags', true],
                    ['21 bags', false],
                    ['20 bags', false],
                    ['25 bags', false],
                ],
            ],
            [
                'name' => 'Q9. In 726 ÷ 4 = 181 R 2, which number is the Divisor (D)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '726 is the Dividend (N), 4 is the Divisor (D), 181 is the Quotient (Q), and 2 is the Remainder (R).',
                'options' => [
                    ['4', true],
                    ['726', false],
                    ['181', false],
                    ['2', false],
                ],
            ],
            [
                'name' => 'Q10. How many litres of oil can be extracted from 4,376 coconuts if 8 coconuts give 1 l of oil?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4,376 ÷ 8 = 547 l.',
                'options' => [
                    ['547 l', true],
                    ['542 l', false],
                    ['557 l', false],
                    ['447 l', false],
                ],
            ],
            [
                'name' => 'Q11. At ₹23 per kg, how many kilograms of coconut husk give ₹9,913?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '9,913 ÷ 23 = 431 kg.',
                'options' => [
                    ['431 kg', true],
                    ['421 kg', false],
                    ['413 kg', false],
                    ['331 kg', false],
                ],
            ],
            [
                'name' => 'Q12. What is 9,324 ÷ 4?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '9,324 ÷ 4 = 2,331.',
                'options' => [
                    ['2,331', true],
                    ['2,321', false],
                    ['2,334', false],
                    ['2,131', false],
                ],
            ],
            [
                'name' => 'Q13. What is the remainder when 934 is divided by 12?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '12 × 77 = 924; 934 − 924 = 10.',
                'options' => [
                    ['10', true],
                    ['8', false],
                    ['6', false],
                    ['4', false],
                ],
            ],
            [
                'name' => 'Q14. If 680 ÷ 17 = 40, what is 680 ÷ 34?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Doubling the divisor from 17 to 34 halves the quotient from 40 to 20.',
                'options' => [
                    ['20', true],
                    ['80', false],
                    ['40', false],
                    ['10', false],
                ],
            ],
            [
                'name' => 'Q15. A cycle rally covers 576 km evenly in 12 days. How many kilometres are covered per day?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '576 ÷ 12 = 48 km per day.',
                'options' => [
                    ['48 km', true],
                    ['46 km', false],
                    ['52 km', false],
                    ['58 km', false],
                ],
            ],
            [
                'name' => 'Q16. In Munshi Lal’s table, Green peas cost ₹3,125 for 125 kg. What is the cost of 1 kg of green peas?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3,125 ÷ 125 = ₹25 per kg.',
                'options' => [
                    ['₹25', true],
                    ['₹20', false],
                    ['₹30', false],
                    ['₹35', false],
                ],
            ],
            [
                'name' => 'Q17. Which number completes the true statement: 7 × 6 = _____ + 17?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '7 × 6 = 42, and 25 + 17 = 42.',
                'options' => [
                    ['25', true],
                    ['24', false],
                    ['15', false],
                    ['35', false],
                ],
            ],
            [
                'name' => 'Q18. "Changing the order of two different numbers in subtraction makes no difference." This statement is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'For any two different numbers (e.g., 10 − 3 = 7 ≠ 3 − 10), changing order changes the result. So it is Never True.',
                'options' => [
                    ['Never True', true],
                    ['Always True', false],
                    ['Sometimes True', false],
                    ['True for all odd numbers', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 3,005 ÷ 5 = 601. Reason (R): 3,000 ÷ 5 = 600 and 5 ÷ 5 = 1, and 600 + 1 = 601.',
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
                'name' => 'Q20. Assertion (A): 20 − 6 = 7 × 3 is a true statement. Reason (R): 20 − 6 = 14 and 7 × 3 = 21.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (14 ≠ 21), and R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', true],
                ],
            ],

            // Section B: Very Short Answer (VSA) (Q21-Q25)
            [
                'name' => 'Q21. Find 1,000 ÷ 10 and 1,000 ÷ 100.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '1,000 ÷ 10 = 100; 1,000 ÷ 100 = 10.',
                'options' => [
                    ['100 and 10', true],
                    ['10 and 100', false],
                    ['100 and 1', false],
                    ['1,000 and 10', false],
                ],
            ],
            [
                'name' => 'Q22. Solve 4,000 ÷ 40 and 440 ÷ 44.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '4,000 ÷ 40 = 100; 440 ÷ 44 = 10.',
                'options' => [
                    ['100 and 10', true],
                    ['10 and 10', false],
                    ['100 and 100', false],
                    ['40 and 44', false],
                ],
            ],
            [
                'name' => 'Q23. Find 110 ÷ 11 and 860 ÷ 86.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '110 ÷ 11 = 10; 860 ÷ 86 = 10.',
                'options' => [
                    ['10 and 10', true],
                    ['11 and 86', false],
                    ['100 and 100', false],
                    ['1 and 1', false],
                ],
            ],
            [
                'name' => 'Q24. Find 300 ÷ 100 and 3,300 ÷ 3.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '300 ÷ 100 = 3; 3,300 ÷ 3 = 1,100.',
                'options' => [
                    ['3 and 1,100', true],
                    ['30 and 1,100', false],
                    ['3 and 110', false],
                    ['30 and 110', false],
                ],
            ],
            [
                'name' => 'Q25. Complete the true statement: 87 + 6 = _____ × 31.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '87 + 6 = 93, and 93 ÷ 31 = 3.',
                'options' => [
                    ['3', true],
                    ['4', false],
                    ['2', false],
                    ['31', false],
                ],
            ],

            // Section C: Short Answer (SA) (Q26-Q31)
            [
                'name' => 'Q26. Write 15 × 60 = 900 and its two related division statements.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '15 × 60 = 900; 900 ÷ 15 = 60 and 900 ÷ 60 = 15.',
                'options' => [
                    ['900; 900 ÷ 15 = 60 and 900 ÷ 60 = 15', true],
                    ['900; 900 ÷ 30 = 30 and 900 ÷ 90 = 10', false],
                    ['800; 800 ÷ 15 = 60 and 800 ÷ 60 = 15', false],
                    ['900; 15 ÷ 900 = 60 and 60 ÷ 900 = 15', false],
                ],
            ],
            [
                'name' => 'Q27. Solve 1,248 ÷ 6 and 265 ÷ 5 using mental splitting.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '1,248 ÷ 6 = 200 + 8 = 208; 265 ÷ 5 = 50 + 3 = 53.',
                'options' => [
                    ['208 and 53', true],
                    ['208 and 55', false],
                    ['28 and 53', false],
                    ['218 and 53', false],
                ],
            ],
            [
                'name' => 'Q28. Divide 324 by 3 using place value and explain why 0 appears in the Tens place.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '3 Hundreds ÷ 3 = 1 Hundred; 2 Tens ÷ 3 gives 0 Tens (regrouped to 20 Ones + 4 Ones = 24 Ones); 24 Ones ÷ 3 = 8 Ones. Quotient = 108.',
                'options' => [
                    ['Quotient = 108; 2 Tens cannot be split into 3 equal groups without regrouping', true],
                    ['Quotient = 18; 2 Tens is ignored', false],
                    ['Quotient = 108; 3 Hundreds gives 0', false],
                    ['Quotient = 180; 4 Ones cannot be divided', false],
                ],
            ],
            [
                'name' => 'Q29. Divide 2,504 by 7 and 8,900 by 15, and state both quotients and remainders.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '2,504 ÷ 7 = 357 R 5; 8,900 ÷ 15 = 593 R 5.',
                'options' => [
                    ['357 R 5 and 593 R 5', true],
                    ['357 R 3 and 593 R 5', false],
                    ['357 R 5 and 593 R 10', false],
                    ['356 R 12 and 593 R 5', false],
                ],
            ],
            [
                'name' => 'Q30. Divide 9,876 by 32 and verify using N = D × Q + R.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '9,876 ÷ 32 = 308 R 20. Check: 32 × 308 + 20 = 9,856 + 20 = 9,876.',
                'options' => [
                    ['Q = 308, R = 20; 32 × 308 + 20 = 9,876', true],
                    ['Q = 308, R = 12; 32 × 308 + 12 = 9,868', false],
                    ['Q = 38, R = 20; 32 × 38 + 20 = 1,236', false],
                    ['Q = 309, R = 12; 32 × 309 + 12 = 9,900', false],
                ],
            ],
            [
                'name' => 'Q31. Divide 7,506 by 24 and 6,790 by 45.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '7,506 ÷ 24 = 312 R 18; 6,790 ÷ 45 = 150 R 40.',
                'options' => [
                    ['312 R 18 and 150 R 40', true],
                    ['312 R 12 and 150 R 40', false],
                    ['312 R 18 and 150 R 30', false],
                    ['313 R 6 and 150 R 40', false],
                ],
            ],

            // Section D: Long Answer (LA) (Q32-Q35)
            [
                'name' => 'Q32. Compare Susie’s partial quotients (200+200+100+40+7) and Sunitha’s optimal partial quotients (500+40+7) for 4,376 ÷ 8. Find the quotient and total earnings if each litre of oil sells at ₹175.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Both methods give 547 l of oil. Sunitha’s method takes fewer steps by choosing the largest hundred (500 × 8 = 4,000). Earnings = 547 × ₹175 = ₹95,725.',
                'options' => [
                    ['Quotient = 547 l; Earnings = ₹95,725', true],
                    ['Quotient = 547 l; Earnings = ₹95,625', false],
                    ['Quotient = 542 l; Earnings = ₹94,850', false],
                    ['Quotient = 557 l; Earnings = ₹97,475', false],
                ],
            ],
            [
                'name' => 'Q33. A school takes 342 students to Science Park in buses holding 41 students each. Separately, 475 people buy tickets for a puppet show seating 45 per show (2 shows/day). Find the buses needed, shows needed, and days needed.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Buses: 342 ÷ 41 = 8 R 14 → 9 buses. Shows: 475 ÷ 45 = 10 R 25 → 11 shows. Days: 11 ÷ 2 = 5 R 1 → 6 days.',
                'options' => [
                    ['9 buses; 11 shows; 6 days', true],
                    ['8 buses; 10 shows; 5 days', false],
                    ['9 buses; 11 shows; 5 days', false],
                    ['9 buses; 10 shows; 6 days', false],
                ],
            ],
            [
                'name' => 'Q34. Naina buys 5 kg of ice cream for 23 friends (400 g left). Megha packs 15 packets of 8 biscuits each for 6 people over 4 days. Find each friend’s ice cream share and each person’s daily biscuit share.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Ice cream: (5,000 − 400) ÷ 23 = 4,600 ÷ 23 = 200 g each. Biscuits: (15 × 8) ÷ (4 × 6) = 120 ÷ 24 = 5 biscuits/person/day.',
                'options' => [
                    ['200 g ice cream each; 5 biscuits per person per day', true],
                    ['250 g ice cream each; 5 biscuits per person per day', false],
                    ['200 g ice cream each; 4 biscuits per person per day', false],
                    ['180 g ice cream each; 6 biscuits per person per day', false],
                ],
            ],
            [
                'name' => 'Q35. Complete Munshi Lal’s table and find total earnings: Radish ₹26 × 78 kg; Potato ₹20 × ___ kg = ₹2,240; Cabbage ₹32 × 56 kg; Green peas ___ × 125 kg = ₹3,125.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Radish ₹2,028; Potato 112 kg; Cabbage ₹1,792; Green peas ₹25/kg; Total = ₹9,185.',
                'options' => [
                    ['Radish ₹2,028, Potato 112 kg, Cabbage ₹1,792, Peas ₹25; Total ₹9,185', true],
                    ['Radish ₹2,028, Potato 112 kg, Cabbage ₹1,792, Peas ₹25; Total ₹9,285', false],
                    ['Radish ₹2,008, Potato 112 kg, Cabbage ₹1,792, Peas ₹25; Total ₹9,165', false],
                    ['Radish ₹2,028, Potato 122 kg, Cabbage ₹1,792, Peas ₹25; Total ₹9,185', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36-Q38)
            [
                'name' => 'Q36. Case Study 1 (Bookshelf Workshop): A carpenter needs 4 long panels, 8 short panels, 16 small clips, 4 large clips, and 32 screws per bookshelf. Stock: 264 long panels, 306 short panels, 2,400 small clips, 120 large clips, 2,800 screws. Answer: (i) Bookshelves possible from long panels alone, (ii) Bookshelves possible from large clips alone, (iii) Maximum complete bookshelves he can build.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 264 ÷ 4 = 66; (ii) 120 ÷ 4 = 30; (iii) Minimum across all parts = 30 bookshelves.',
                'options' => [
                    ['(i) 66, (ii) 30, (iii) 30 bookshelves', true],
                    ['(i) 66, (ii) 30, (iii) 38 bookshelves', false],
                    ['(i) 64, (ii) 30, (iii) 30 bookshelves', false],
                    ['(i) 66, (ii) 40, (iii) 38 bookshelves', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Cycle Rally to Goa): Mumbai to Goa is 576 km; Ratnagiri to Goa is 232 km. Answer: (i) Distance from Mumbai to Ratnagiri, (ii) Daily distance if 576 km is covered evenly in 12 days, (iii) Daily distance from Ratnagiri to Goa in 4 days.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 576 − 232 = 344 km; (ii) 576 ÷ 12 = 48 km/day; (iii) 232 ÷ 4 = 58 km/day.',
                'options' => [
                    ['(i) 344 km, (ii) 48 km/day, (iii) 58 km/day', true],
                    ['(i) 344 km, (ii) 46 km/day, (iii) 58 km/day', false],
                    ['(i) 334 km, (ii) 48 km/day, (iii) 56 km/day', false],
                    ['(i) 344 km, (ii) 48 km/day, (iii) 68 km/day', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Picnic Cost Sharing): Three friends spend ₹157 on snacks/sweets, ₹124 on juice/fruits, and ₹136 on pulav/paratha. Answer: (i) Total amount spent, (ii) Each friend’s equal share, (iii) Remainder when ₹417 is divided by 3.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 157 + 124 + 136 = ₹417; (ii) 417 ÷ 3 = ₹139; (iii) Remainder = 0.',
                'options' => [
                    ['(i) ₹417, (ii) ₹139, (iii) 0', true],
                    ['(i) ₹417, (ii) ₹137, (iii) 0', false],
                    ['(i) ₹407, (ii) ₹139, (iii) 1', false],
                    ['(i) ₹427, (ii) ₹142, (iii) 1', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Coconut Farm, Board Set-4', $questions);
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
