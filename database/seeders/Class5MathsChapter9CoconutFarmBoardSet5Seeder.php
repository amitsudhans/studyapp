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

class Class5MathsChapter9CoconutFarmBoardSet5Seeder extends Seeder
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
                'name' => 'Q1. In 35 ÷ 5 = 7, what is 35 called?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'In 35 ÷ 5 = 7, 35 is the Dividend (N), 5 is the Divisor (D), and 7 is the Quotient (Q).',
                'options' => [
                    ['Dividend', true],
                    ['Divisor', false],
                    ['Quotient', false],
                    ['Remainder', false],
                ],
            ],
            [
                'name' => 'Q2. Which pair of numbers has a product of 60?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '12 × 5 = 60.',
                'options' => [
                    ['12 and 5', true],
                    ['12 and 4', false],
                    ['15 and 3', false],
                    ['20 and 2', false],
                ],
            ],
            [
                'name' => 'Q3. What is 100 ÷ 10?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '100 ÷ 10 = 10.',
                'options' => [
                    ['10', true],
                    ['1', false],
                    ['100', false],
                    ['0', false],
                ],
            ],
            [
                'name' => 'Q4. What is 2,000 ÷ 2?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2,000 ÷ 2 = 1,000.',
                'options' => [
                    ['1,000', true],
                    ['100', false],
                    ['200', false],
                    ['4,000', false],
                ],
            ],
            [
                'name' => 'Q5. What is 1,400 ÷ 100?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1,400 ÷ 100 = 14.',
                'options' => [
                    ['14', true],
                    ['140', false],
                    ['1,400', false],
                    ['4', false],
                ],
            ],
            [
                'name' => 'Q6. What is 220 ÷ 20?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '220 ÷ 20 = 11.',
                'options' => [
                    ['11', true],
                    ['110', false],
                    ['22', false],
                    ['10', false],
                ],
            ],
            [
                'name' => 'Q7. What is 440 ÷ 22?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '22 × 20 = 440, so 440 ÷ 22 = 20.',
                'options' => [
                    ['20', true],
                    ['2', false],
                    ['200', false],
                    ['22', false],
                ],
            ],
            [
                'name' => 'Q8. How much money does an owner need to distribute ₹1,100 each to 10 employees?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 × ₹1,100 = ₹11,000.',
                'options' => [
                    ['₹11,000', true],
                    ['₹5,500', false],
                    ['₹1,100', false],
                    ['₹10,000', false],
                ],
            ],
            [
                'name' => 'Q9. What is 545 ÷ 5?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '500 ÷ 5 = 100 and 45 ÷ 5 = 9, so 545 ÷ 5 = 109.',
                'options' => [
                    ['109', true],
                    ['19', false],
                    ['119', false],
                    ['190', false],
                ],
            ],
            [
                'name' => 'Q10. Susie and Sunitha harvested 1,117 coconuts and sold 582 coconuts. How many coconuts remained?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1,117 − 582 = 535 coconuts.',
                'options' => [
                    ['535', true],
                    ['545', false],
                    ['635', false],
                    ['525', false],
                ],
            ],
            [
                'name' => 'Q11. In 475 ÷ 45 = 10 R 25, how many puppet shows are needed to seat all 475 people?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 full shows seat 450 people, and 1 more show is needed for the remaining 25 people. Total = 11 shows.',
                'options' => [
                    ['11 shows', true],
                    ['10 shows', false],
                    ['12 shows', false],
                    ['9 shows', false],
                ],
            ],
            [
                'name' => 'Q12. What is 1,034 ÷ 4?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 × 258 = 1,032; 1,034 − 1,032 = 2. So Q = 258, R = 2.',
                'options' => [
                    ['Q = 258, R = 2', true],
                    ['Q = 258, R = 0', false],
                    ['Q = 256, R = 2', false],
                    ['Q = 259, R = 0', false],
                ],
            ],
            [
                'name' => 'Q13. What is 86 ÷ 2?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '86 ÷ 2 = 43.',
                'options' => [
                    ['43', true],
                    ['42', false],
                    ['44', false],
                    ['48', false],
                ],
            ],
            [
                'name' => 'Q14. What are the quotient and remainder of 5,074 ÷ 21?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '21 × 241 = 5,061; 5,074 − 5,061 = 13. So Q = 241, R = 13.',
                'options' => [
                    ['Q = 241, R = 13', true],
                    ['Q = 241, R = 3', false],
                    ['Q = 240, R = 13', false],
                    ['Q = 242, R = 13', false],
                ],
            ],
            [
                'name' => 'Q15. What is 547 × 175?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '547 × 175 = 95,725.',
                'options' => [
                    ['95,725', true],
                    ['95,625', false],
                    ['94,725', false],
                    ['96,725', false],
                ],
            ],
            [
                'name' => 'Q16. In Munshi Lal’s table, Potato costs ₹20/kg and total amount is ₹2,240. How many kg of potatoes were supplied?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2,240 ÷ 20 = 112 kg.',
                'options' => [
                    ['112 kg', true],
                    ['110 kg', false],
                    ['122 kg', false],
                    ['102 kg', false],
                ],
            ],
            [
                'name' => 'Q17. Which number completes the true statement: 63 + _____ = 74 − 4?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '74 − 4 = 70, and 63 + 7 = 70.',
                'options' => [
                    ['7', true],
                    ['11', false],
                    ['10', false],
                    ['6', false],
                ],
            ],
            [
                'name' => 'Q18. Which 3-digit number gives 42 when divided by 5 and 420 when multiplied by 2?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '42 × 5 = 210, and 210 × 2 = 420.',
                'options' => [
                    ['210', true],
                    ['205', false],
                    ['420', false],
                    ['120', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 8,704 ÷ 32 = 272 with remainder 0. Reason (R): 32 × 272 = 8,704.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R explains A.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', false],
                ],
            ],
            [
                'name' => 'Q20. Assertion (A): Multiplying a number by 5 always gives 0 in the Ones place. Reason (R): 5 × 3 = 15 has 5 in the Ones place.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (it is only sometimes true, for even numbers), and R is true as a counterexample.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', true],
                ],
            ],

            // Section B: Very Short Answer (VSA) (Q21-Q25)
            [
                'name' => 'Q21. Find 40 ÷ 10, 400 ÷ 10, and 4,000 ÷ 10.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '40 ÷ 10 = 4; 400 ÷ 10 = 40; 4,000 ÷ 10 = 400.',
                'options' => [
                    ['4, 40, and 400', true],
                    ['4, 400, and 4,000', false],
                    ['40, 400, and 4,000', false],
                    ['4, 4, and 4', false],
                ],
            ],
            [
                'name' => 'Q22. Solve mentally: 256 ÷ 4 and 144 ÷ 4.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '256 ÷ 4 = 64; 144 ÷ 4 = 36.',
                'options' => [
                    ['64 and 36', true],
                    ['64 and 32', false],
                    ['54 and 36', false],
                    ['68 and 36', false],
                ],
            ],
            [
                'name' => 'Q23. Fill in the blanks: (a) 870 ÷ _____ = 87, (b) 200 ÷ _____ = 2.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 10; (b) 100.',
                'options' => [
                    ['(a) 10, (b) 100', true],
                    ['(a) 100, (b) 10', false],
                    ['(a) 10, (b) 10', false],
                    ['(a) 100, (b) 100', false],
                ],
            ],
            [
                'name' => 'Q24. Find 9,045 ÷ 5 and 876 ÷ 6.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '9,045 ÷ 5 = 1,809; 876 ÷ 6 = 146.',
                'options' => [
                    ['1,809 and 146', true],
                    ['1,890 and 146', false],
                    ['1,809 and 136', false],
                    ['1,801 and 146', false],
                ],
            ],
            [
                'name' => 'Q25. State whether 8 × 9 = 70 + 2 and 89 − 9 = 90 + 0 are True or False.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '8 × 9 = 70 + 2 is True (72 = 72); 89 − 9 = 90 + 0 is False (80 ≠ 90).',
                'options' => [
                    ['True and False', true],
                    ['True and True', false],
                    ['False and True', false],
                    ['False and False', false],
                ],
            ],

            // Section C: Short Answer (SA) (Q26-Q31)
            [
                'name' => 'Q26. Write two division facts for 200 × 16 = 3,200, and also find 7,008 ÷ 3.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '3,200 ÷ 16 = 200 and 3,200 ÷ 200 = 16; 7,008 ÷ 3 = 2,336.',
                'options' => [
                    ['3,200 ÷ 16 = 200, 3,200 ÷ 200 = 16; 2,336', true],
                    ['3,200 ÷ 16 = 20, 3,200 ÷ 200 = 16; 2,336', false],
                    ['3,200 ÷ 16 = 200, 3,200 ÷ 200 = 16; 2,306', false],
                    ['3,200 ÷ 8 = 400, 3,200 ÷ 400 = 8; 2,336', false],
                ],
            ],
            [
                'name' => 'Q27. Solve 1,560 ÷ 8 and 4,824 ÷ 24 using mental strategies.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '1,560 ÷ 8 = (1,600 − 40) ÷ 8 = 200 − 5 = 195; 4,824 ÷ 24 = (4,800 + 24) ÷ 24 = 200 + 1 = 201.',
                'options' => [
                    ['195 and 201', true],
                    ['205 and 201', false],
                    ['195 and 21', false],
                    ['185 and 201', false],
                ],
            ],
            [
                'name' => 'Q28. Divide 767 by 26 and 530 by 41. State both quotients and remainders.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '767 ÷ 26 = 29 R 13; 530 ÷ 41 = 12 R 38.',
                'options' => [
                    ['29 R 13 and 12 R 38', true],
                    ['29 R 3 and 12 R 38', false],
                    ['29 R 13 and 13 R 3', false],
                    ['28 R 39 and 12 R 28', false],
                ],
            ],
            [
                'name' => 'Q29. Divide 7,032 by 6 and 2,874 by 14.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '7,032 ÷ 6 = 1,172 R 0; 2,874 ÷ 14 = 205 R 4.',
                'options' => [
                    ['1,172 and 205 R 4', true],
                    ['1,072 and 205 R 4', false],
                    ['1,172 and 25 R 4', false],
                    ['1,172 and 205 R 14', false],
                ],
            ],
            [
                'name' => 'Q30. Divide 9,805 by 32 and verify using N = D × Q + R.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '9,805 ÷ 32 = 306 R 13. Check: 32 × 306 + 13 = 9,792 + 13 = 9,805.',
                'options' => [
                    ['Q = 306, R = 13; 32 × 306 + 13 = 9,805', true],
                    ['Q = 306, R = 3; 32 × 306 + 3 = 9,795', false],
                    ['Q = 36, R = 13; 32 × 36 + 13 = 1,165', false],
                    ['Q = 305, R = 45; 32 × 305 + 45 = 9,805', false],
                ],
            ],
            [
                'name' => 'Q31. Divide 829 by 23 and 705 by 18.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '829 ÷ 23 = 36 R 1; 705 ÷ 18 = 39 R 3.',
                'options' => [
                    ['36 R 1 and 39 R 3', true],
                    ['36 R 3 and 39 R 3', false],
                    ['35 R 24 and 39 R 3', false],
                    ['36 R 1 and 38 R 21', false],
                ],
            ],

            // Section D: Long Answer (LA) (Q32-Q35)
            [
                'name' => 'Q32. Susie and Sunitha harvested 1,117 coconuts, sold 582 equally to 6 customers, and packed the remaining coconuts in bags of 25. Also, they sold coconut husk at ₹23/kg for ₹9,913. Find each customer’s coconuts, bags needed for remaining coconuts, and kg of husk sold.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Customer share: 582 ÷ 6 = 97. Remaining: 1,117 − 582 = 535 → 535 ÷ 25 = 21 R 10 → 22 bags. Husk: 9,913 ÷ 23 = 431 kg.',
                'options' => [
                    ['97 coconuts; 22 bags; 431 kg husk', true],
                    ['97 coconuts; 21 bags; 431 kg husk', false],
                    ['95 coconuts; 22 bags; 421 kg husk', false],
                    ['97 coconuts; 22 bags; 413 kg husk', false],
                ],
            ],
            [
                'name' => 'Q33. Ibrahim buys tender coconuts at ₹20 each and sells them at ₹35 each, earning ₹8,890 in a week. Find the number of coconuts sold, total buying cost, and extra profit earned.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Coconuts sold = 8,890 ÷ 35 = 254. Cost = 254 × ₹20 = ₹5,080. Extra earned = ₹8,890 − ₹5,080 = ₹3,810.',
                'options' => [
                    ['254 coconuts; Cost ₹5,080; Extra ₹3,810', true],
                    ['254 coconuts; Cost ₹5,080; Extra ₹3,710', false],
                    ['244 coconuts; Cost ₹4,880; Extra ₹4,010', false],
                    ['254 coconuts; Cost ₹5,180; Extra ₹3,710', false],
                ],
            ],
            [
                'name' => 'Q34. Solve and verify with N = D × Q + R: (a) 888 ÷ 67, (b) 9,876 ÷ 32, (c) 6,790 ÷ 45.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 13 R 17 (67 × 13 + 17 = 888); (b) 308 R 20 (32 × 308 + 20 = 9,876); (c) 150 R 40 (45 × 150 + 40 = 6,790).',
                'options' => [
                    ['(a) 13 R 17, (b) 308 R 20, (c) 150 R 40', true],
                    ['(a) 13 R 7, (b) 308 R 20, (c) 150 R 40', false],
                    ['(a) 13 R 17, (b) 308 R 12, (c) 150 R 30', false],
                    ['(a) 14 R 17, (b) 308 R 20, (c) 150 R 40', false],
                ],
            ],
            [
                'name' => 'Q35. Classify as Always True, Sometimes True, or Never True: (a) When two odd numbers are added, the sum is even; (b) Multiplying a number by 2 gives an odd number; (c) Halving a number leads to an even number; (d) In multiplication, doubling one number and halving the other keeps the product the same.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Always True; (b) Never True; (c) Sometimes True; (d) Always True.',
                'options' => [
                    ['(a) Always True, (b) Never True, (c) Sometimes True, (d) Always True', true],
                    ['(a) Always True, (b) Sometimes True, (c) Sometimes True, (d) Always True', false],
                    ['(a) Sometimes True, (b) Never True, (c) Never True, (d) Always True', false],
                    ['(a) Always True, (b) Never True, (c) Always True, (d) Sometimes True', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36-Q38)
            [
                'name' => 'Q36. Case Study 1 (Vegetable Market): Munshi Lal supplies Radish (₹26/kg, 78 kg), Potato (₹20/kg, ₹2,240), Cabbage (₹32/kg, 56 kg), and Green peas (125 kg, ₹3,125). Answer: (i) Amount for Radish, (ii) Amount for Cabbage, (iii) Total money earned from all four vegetables.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 26 × 78 = ₹2,028; (ii) 32 × 56 = ₹1,792; (iii) 2,028 + 2,240 + 1,792 + 3,125 = ₹9,185.',
                'options' => [
                    ['(i) ₹2,028, (ii) ₹1,792, (iii) ₹9,185', true],
                    ['(i) ₹2,028, (ii) ₹1,692, (iii) ₹9,085', false],
                    ['(i) ₹1,928, (ii) ₹1,792, (iii) ₹9,085', false],
                    ['(i) ₹2,028, (ii) ₹1,792, (iii) ₹9,285', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (School Trip & Puppet Show): 342 students travel in buses of capacity 41 each. Later, 475 people attend a puppet show seating 45 per show (2 shows/day). Answer: (i) Buses needed, (ii) Shows needed, (iii) Days needed.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 342 ÷ 41 = 8 R 14 → 9 buses; (ii) 475 ÷ 45 = 10 R 25 → 11 shows; (iii) 11 ÷ 2 = 5 R 1 → 6 days.',
                'options' => [
                    ['(i) 9 buses, (ii) 11 shows, (iii) 6 days', true],
                    ['(i) 8 buses, (ii) 11 shows, (iii) 6 days', false],
                    ['(i) 9 buses, (ii) 10 shows, (iii) 5 days', false],
                    ['(i) 9 buses, (ii) 11 shows, (iii) 5 days', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Birthday Treat & Biscuits): Naina’s 23 friends eat 4,600 g of ice cream equally. Megha packs 120 biscuits for 6 people over 4 days. Answer: (i) Ice cream per friend, (ii) Biscuits per person per day, (iii) Total ice cream Naina bought if 400 g was left.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 4,600 ÷ 23 = 200 g; (ii) 120 ÷ (6 × 4) = 5 biscuits; (iii) 4,600 + 400 = 5,000 g = 5 kg.',
                'options' => [
                    ['(i) 200 g, (ii) 5 biscuits, (iii) 5 kg', true],
                    ['(i) 250 g, (ii) 5 biscuits, (iii) 5 kg', false],
                    ['(i) 200 g, (ii) 4 biscuits, (iii) 4.6 kg', false],
                    ['(i) 200 g, (ii) 6 biscuits, (iii) 5 kg', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Coconut Farm, Board Set-5', $questions);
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
