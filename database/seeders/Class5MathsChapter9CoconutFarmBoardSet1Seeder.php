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

class Class5MathsChapter9CoconutFarmBoardSet1Seeder extends Seeder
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
                'name' => 'Q1. What is the value of 35 ÷ 1?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Any number divided by 1 gives the number itself: 35 ÷ 1 = 35.',
                'options' => [
                    ['35', true],
                    ['1', false],
                    ['0', false],
                    ['34', false],
                ],
            ],
            [
                'name' => 'Q2. Which two division facts follow from the multiplication fact 5 × 7 = 35?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'From 5 × 7 = 35, dividing 35 by 7 gives 5 and dividing 35 by 5 gives 7.',
                'options' => [
                    ['35 ÷ 7 = 5 and 35 ÷ 5 = 7', true],
                    ['35 ÷ 1 = 35 and 35 ÷ 35 = 1', false],
                    ['7 ÷ 5 = 35 and 5 ÷ 7 = 35', false],
                    ['35 ÷ 7 = 7 and 35 ÷ 5 = 5', false],
                ],
            ],
            [
                'name' => 'Q3. What is the product 400 × 8?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '400 × 8 = 3,200.',
                'options' => [
                    ['3,200', true],
                    ['320', false],
                    ['32,000', false],
                    ['408', false],
                ],
            ],
            [
                'name' => 'Q4. What is the quotient of 150 ÷ 3?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Since 50 × 3 = 150, 150 ÷ 3 = 50.',
                'options' => [
                    ['50', true],
                    ['30', false],
                    ['15', false],
                    ['500', false],
                ],
            ],
            [
                'name' => 'Q5. What is 4,000 ÷ 10?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Dividing 4,000 by 10 shifts digits one place right, giving 400.',
                'options' => [
                    ['400', true],
                    ['40', false],
                    ['4', false],
                    ['4,000', false],
                ],
            ],
            [
                'name' => 'Q6. Sabina cycles 160 km in 20 days, covering the same distance each day. How many kilometres does she cycle each day?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '160 ÷ 20 = 8 km per day.',
                'options' => [
                    ['8 km', true],
                    ['10 km', false],
                    ['16 km', false],
                    ['20 km', false],
                ],
            ],
            [
                'name' => 'Q7. How many ₹100 notes does Seema need to pay ₹4,200?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4,200 ÷ 100 = 42 notes.',
                'options' => [
                    ['42 notes', true],
                    ['420 notes', false],
                    ['4 notes', false],
                    ['402 notes', false],
                ],
            ],
            [
                'name' => 'Q8. Fill in the blank: _____ ÷ 18 = 100.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Dividend = Divisor × Quotient = 18 × 100 = 1,800.',
                'options' => [
                    ['1,800', true],
                    ['180', false],
                    ['18,000', false],
                    ['118', false],
                ],
            ],
            [
                'name' => 'Q9. Using mental splitting 1,248 = 1,200 + 48, what is 1,248 ÷ 6?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1,200 ÷ 6 = 200 and 48 ÷ 6 = 8, so 200 + 8 = 208.',
                'options' => [
                    ['208', true],
                    ['280', false],
                    ['28', false],
                    ['218', false],
                ],
            ],
            [
                'name' => 'Q10. To divide 128 by 4 mentally, we can halve twice. What is 128 ÷ 4?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Half of 128 is 64; half of 64 is 32.',
                'options' => [
                    ['32', true],
                    ['64', false],
                    ['16', false],
                    ['24', false],
                ],
            ],
            [
                'name' => 'Q11. Susie and Sunitha sold 582 coconuts equally to 6 regular customers. How many coconuts did each customer get?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '582 ÷ 6 = 97 coconuts per customer.',
                'options' => [
                    ['97 coconuts', true],
                    ['92 coconuts', false],
                    ['87 coconuts', false],
                    ['107 coconuts', false],
                ],
            ],
            [
                'name' => 'Q12. Which relationship always holds between Dividend (N), Divisor (D), Quotient (Q), and Remainder (R)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The division check formula is N = D × Q + R.',
                'options' => [
                    ['N = D × Q + R', true],
                    ['N = D + Q × R', false],
                    ['N = Q × R − D', false],
                    ['D = N × Q + R', false],
                ],
            ],
            [
                'name' => 'Q13. In 324 ÷ 3 using place value, why do we write 0 in the Tens place of the quotient (108)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 Tens cannot be divided into 3 equal parts without regrouping, so each part gets 0 Tens before regrouping 2 Tens + 4 Ones = 24 Ones.',
                'options' => [
                    ['2 Tens cannot be divided into 3 equal parts without regrouping', true],
                    ['3 Hundreds cannot be divided by 3', false],
                    ['24 Ones is smaller than 3', false],
                    ['There is a remainder of 2', false],
                ],
            ],
            [
                'name' => 'Q14. What is the quotient when 7,032 is divided by 6?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '7,032 ÷ 6 = 1,172.',
                'options' => [
                    ['1,172', true],
                    ['1,072', false],
                    ['1,170', false],
                    ['1,272', false],
                ],
            ],
            [
                'name' => 'Q15. If 340 ÷ 34 = 10, what is 340 ÷ 17?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Halving the divisor (34 to 17) doubles the quotient (10 to 20).',
                'options' => [
                    ['20', true],
                    ['5', false],
                    ['10', false],
                    ['40', false],
                ],
            ],
            [
                'name' => 'Q16. Rahul buys 5 cricket bats for ₹3,500. How much does one bat cost?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3,500 ÷ 5 = ₹700 per bat.',
                'options' => [
                    ['₹700', true],
                    ['₹70', false],
                    ['₹500', false],
                    ['₹750', false],
                ],
            ],
            [
                'name' => 'Q17. Which of the following mathematical statements is True?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8 × 9 = 72 and 70 + 2 = 72, so both sides are equal.',
                'options' => [
                    ['8 × 9 = 70 + 2', true],
                    ['20 − 6 = 7 × 3', false],
                    ['89 − 9 = 90 + 0', false],
                    ['25 + 10 = 45 − 5', false],
                ],
            ],
            [
                'name' => 'Q18. "When two odd numbers are added, the sum is even." This statement is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Adding any two odd numbers always produces an even sum (e.g., 3 + 5 = 8).',
                'options' => [
                    ['Always True', true],
                    ['Sometimes True', false],
                    ['Never True', false],
                    ['Cannot be determined', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 726 = 4 × 181 + 2. Reason (R): When 726 is divided by 4, the quotient is 181 and the remainder is 2.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R explains A using N = D × Q + R.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', false],
                ],
            ],
            [
                'name' => 'Q20. Assertion (A): Multiplying any whole number by 2 can give an odd number. Reason (R): Every multiple of 2 is an even number.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (multiplying a whole number by 2 never gives an odd number), and R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', true],
                ],
            ],

            // Section B: Very Short Answer (VSA) (Q21-Q25)
            [
                'name' => 'Q21. Find 30 × 30 and write the related division statement.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '30 × 30 = 900; related division statement: 900 ÷ 30 = 30.',
                'options' => [
                    ['900; 900 ÷ 30 = 30', true],
                    ['90; 90 ÷ 30 = 3', false],
                    ['9,000; 9,000 ÷ 30 = 300', false],
                    ['600; 600 ÷ 30 = 20', false],
                ],
            ],
            [
                'name' => 'Q22. Solve mentally by splitting: 1,992 ÷ 4.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '1,992 = 2,000 − 8. 2,000 ÷ 4 = 500 and 8 ÷ 4 = 2. So 500 − 2 = 498.',
                'options' => [
                    ['498', true],
                    ['502', false],
                    ['496', false],
                    ['488', false],
                ],
            ],
            [
                'name' => 'Q23. Find the quotient and remainder when 62 is divided by 5.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '62 = 5 × 12 + 2, so Quotient = 12 and Remainder = 2.',
                'options' => [
                    ['Quotient = 12, Remainder = 2', true],
                    ['Quotient = 12, Remainder = 0', false],
                    ['Quotient = 11, Remainder = 7', false],
                    ['Quotient = 13, Remainder = 2', false],
                ],
            ],
            [
                'name' => 'Q24. Complete the true statements: (a) 7 × 6 = ___ + 17, (b) 87 + 6 = ___ × 31.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 42 − 17 = 25; (b) 93 ÷ 31 = 3.',
                'options' => [
                    ['(a) 25, (b) 3', true],
                    ['(a) 15, (b) 3', false],
                    ['(a) 25, (b) 4', false],
                    ['(a) 24, (b) 2', false],
                ],
            ],
            [
                'name' => 'Q25. I am a 3-digit number. If you divide me by 5, you get 42. If you multiply me by 2, you get 420. What number am I?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '42 × 5 = 210, and 210 × 2 = 420. So the number is 210.',
                'options' => [
                    ['210', true],
                    ['420', false],
                    ['105', false],
                    ['205', false],
                ],
            ],

            // Section C: Short Answer (SA) (Q26-Q31)
            [
                'name' => 'Q26. The owner of an electric store distributes ₹5,500 equally among 5 employees. How much does each get? What will each get if distributed among 10 employees?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Among 5 employees: 5,500 ÷ 5 = ₹1,100 each. Among 10 employees: 5,500 ÷ 10 = ₹550 each (less).',
                'options' => [
                    ['₹1,100 each for 5; ₹550 each for 10', true],
                    ['₹1,100 each for 5; ₹1,100 each for 10', false],
                    ['₹1,000 each for 5; ₹500 each for 10', false],
                    ['₹1,150 each for 5; ₹575 each for 10', false],
                ],
            ],
            [
                'name' => 'Q27. 342 students go on a trip to Science Park. Each bus carries a maximum of 41 students. How many buses must the school arrange?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '342 ÷ 41 = 8 with remainder 14. To seat the remaining 14 students, 1 extra bus is needed, so 9 buses.',
                'options' => [
                    ['9 buses', true],
                    ['8 buses', false],
                    ['10 buses', false],
                    ['7 buses', false],
                ],
            ],
            [
                'name' => 'Q28. Three friends spend ₹157 on snacks, ₹124 on juice/fruits, and ₹136 on pulav/paratha. If they split the total equally, how much should each pay?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Total = 157 + 124 + 136 = ₹417. Each pays 417 ÷ 3 = ₹139.',
                'options' => [
                    ['₹139', true],
                    ['₹137', false],
                    ['₹141', false],
                    ['₹129', false],
                ],
            ],
            [
                'name' => 'Q29. Divide 887 by 3 and verify using N = D × Q + R.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '887 ÷ 3 gives Q = 295 and R = 2. Check: 3 × 295 + 2 = 885 + 2 = 887.',
                'options' => [
                    ['Q = 295, R = 2; 3 × 295 + 2 = 887', true],
                    ['Q = 295, R = 1; 3 × 295 + 1 = 886', false],
                    ['Q = 296, R = 0; 3 × 296 + 0 = 888', false],
                    ['Q = 285, R = 2; 3 × 285 + 2 = 857', false],
                ],
            ],
            [
                'name' => 'Q30. Susie and Sunitha sell coconut husk at ₹23 per kg and earn ₹9,913 in May. What quantity of husk did they sell?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '9,913 ÷ 23 = 400 + 30 + 1 = 431 kg.',
                'options' => [
                    ['431 kg', true],
                    ['421 kg', false],
                    ['435 kg', false],
                    ['331 kg', false],
                ],
            ],
            [
                'name' => 'Q31. Naina bought 5 kg of ice cream for her 23 friends. After everyone had an equal share, 400 g was left. How much ice cream did each friend eat?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '5 kg = 5,000 g. Ice cream eaten = 5,000 − 400 = 4,600 g. Share per friend = 4,600 ÷ 23 = 200 g.',
                'options' => [
                    ['200 g', true],
                    ['250 g', false],
                    ['180 g', false],
                    ['400 g', false],
                ],
            ],

            // Section D: Long Answer (LA) (Q32-Q35)
            [
                'name' => 'Q32. Susie and Sunitha harvested 1,117 coconuts in April. They sold 582 coconuts to 6 customers equally and packed the remaining coconuts in bags of 25 each. How many coconuts did each customer get, and how many bags were needed for the remaining coconuts?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Each customer got 582 ÷ 6 = 97 coconuts. Remaining coconuts = 1,117 − 582 = 535. 535 ÷ 25 = 21 full bags + 10 remaining = 22 bags.',
                'options' => [
                    ['97 coconuts per customer; 22 bags needed', true],
                    ['97 coconuts per customer; 21 bags needed', false],
                    ['95 coconuts per customer; 22 bags needed', false],
                    ['97 coconuts per customer; 25 bags needed', false],
                ],
            ],
            [
                'name' => 'Q33. Susie and Sunitha extracted 1 l of coconut oil from 8 coconuts using 4,376 coconuts in a year. How many litres of oil did they extract, and how much would they earn selling it at ₹175 per litre?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Oil extracted = 4,376 ÷ 8 = 547 l. Earnings = 547 × ₹175 = ₹95,725.',
                'options' => [
                    ['547 l of oil; ₹95,725 earned', true],
                    ['547 l of oil; ₹95,625 earned', false],
                    ['542 l of oil; ₹94,850 earned', false],
                    ['547 l of oil; ₹96,725 earned', false],
                ],
            ],
            [
                'name' => 'Q34. Ibrahim sells tender coconuts at ₹35 each and earns ₹8,890 in a week. If he bought each coconut for ₹20, how many coconuts did he sell, what was his total cost, and how much extra money did he earn?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Coconuts sold = 8,890 ÷ 35 = 254. Total cost = 254 × ₹20 = ₹5,080. Extra earned = ₹8,890 − ₹5,080 = ₹3,810.',
                'options' => [
                    ['254 coconuts; Cost ₹5,080; Extra ₹3,810', true],
                    ['254 coconuts; Cost ₹5,080; Extra ₹3,910', false],
                    ['244 coconuts; Cost ₹4,880; Extra ₹4,010', false],
                    ['254 coconuts; Cost ₹5,180; Extra ₹3,710', false],
                ],
            ],
            [
                'name' => 'Q35. Munshi Lal’s Saturday record: Radish ₹26/kg for 78 kg; Potato ₹20/kg for total ₹2,240; Cabbage ₹32/kg for 56 kg; Green peas 125 kg for total ₹3,125. Find the missing values and total money earned.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Radish = 26 × 78 = ₹2,028; Potato qty = 2,240 ÷ 20 = 112 kg; Cabbage = 32 × 56 = ₹1,792; Green peas rate = 3,125 ÷ 125 = ₹25/kg. Total = 2,028 + 2,240 + 1,792 + 3,125 = ₹9,185.',
                'options' => [
                    ['Radish ₹2,028, Potato 112 kg, Cabbage ₹1,792, Peas ₹25/kg; Total ₹9,185', true],
                    ['Radish ₹2,028, Potato 112 kg, Cabbage ₹1,792, Peas ₹25/kg; Total ₹9,085', false],
                    ['Radish ₹1,928, Potato 112 kg, Cabbage ₹1,792, Peas ₹25/kg; Total ₹9,085', false],
                    ['Radish ₹2,028, Potato 110 kg, Cabbage ₹1,692, Peas ₹25/kg; Total ₹8,985', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36-Q38)
            [
                'name' => 'Q36. Case Study 1 (Puppet Show): A theatre accommodates 45 people per show. 475 people bought tickets, and there are 2 shows in a day. Answer: (i) How many shows are needed? (ii) How many people sit in the last show? (iii) How many days are needed?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 475 ÷ 45 = 10 R 25 → 11 shows needed. (ii) 25 people in the 11th show. (iii) At 2 shows/day, 11 ÷ 2 = 5 R 1 → 6 days.',
                'options' => [
                    ['(i) 11 shows, (ii) 25 people, (iii) 6 days', true],
                    ['(i) 10 shows, (ii) 25 people, (iii) 5 days', false],
                    ['(i) 11 shows, (ii) 20 people, (iii) 6 days', false],
                    ['(i) 11 shows, (ii) 25 people, (iii) 5 days', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Group Trip Biscuits): Megha packs 15 packets of ragi-oats biscuits for a 4-day trip. Each packet has 8 biscuits, and there are 6 people. Answer: (i) Total biscuits packed, (ii) Biscuits available per day, (iii) Biscuits each person gets per day.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 15 × 8 = 120 biscuits. (ii) 120 ÷ 4 = 30 biscuits/day. (iii) 30 ÷ 6 = 5 biscuits/person/day.',
                'options' => [
                    ['(i) 120, (ii) 30, (iii) 5', true],
                    ['(i) 120, (ii) 24, (iii) 4', false],
                    ['(i) 112, (ii) 28, (iii) 5', false],
                    ['(i) 120, (ii) 30, (iii) 6', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Cycle Rally): A rally covers 576 km from Mumbai to Goa in 12 days. After reaching Ratnagiri, 232 km remains to Goa, covered evenly in 4 days. Answer: (i) Daily distance for full 576 km in 12 days, (ii) Distance from Mumbai to Ratnagiri, (iii) Daily distance from Ratnagiri to Goa in 4 days.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 576 ÷ 12 = 48 km/day. (ii) 576 − 232 = 344 km. (iii) 232 ÷ 4 = 58 km/day.',
                'options' => [
                    ['(i) 48 km/day, (ii) 344 km, (iii) 58 km/day', true],
                    ['(i) 48 km/day, (ii) 334 km, (iii) 58 km/day', false],
                    ['(i) 46 km/day, (ii) 344 km, (iii) 56 km/day', false],
                    ['(i) 48 km/day, (ii) 344 km, (iii) 68 km/day', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Coconut Farm, Board Set-1', $questions);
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
