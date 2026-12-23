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

class Class5MathsChapter6TheDairyFarmBoardSet1Seeder extends Seeder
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
            ['name' => 'Chapter 6: The Dairy Farm', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
            ['syllabus_id' => $syllabus->id]
        );

        $secA = 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)';
        $secB = 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)';
        $secC = 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)';
        $secD = 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)';
        $secE = 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)';

        $questions = [
            // Section A: 18 MCQs + 2 Assertion–Reason (1 mark each)
            [
                'name' => '[Board S1] Q1. Place the digits 2, 5, and 3 into a 2-digit × 1-digit multiplication (once each) to get a product closest to 100.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['35 × 2 = 70', false],
                    ['53 × 2 = 106', true],
                    ['52 × 3 = 156', false],
                    ['25 × 3 = 75', false],
                ],
                'solution' => "Step 1: 53 × 2 = 106 is only 6 away from 100.\nAnswer: 53 × 2 = 106",
            ],
            [
                'name' => '[Board S1] Q2. If 6 × 13 = 78, what is 13 × 6?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['68', false],
                    ['78', true],
                    ['88', false],
                    ['96', false],
                ],
                'solution' => "Step 1: Interchanging the order of numbers in multiplication keeps the product the same.\nAnswer: 78",
            ],
            [
                'name' => '[Board S1] Q3. Find the product: 60 × 50.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['300', false],
                    ['3,000', true],
                    ['30,000', false],
                    ['1,100', false],
                ],
                'solution' => "Step 1: 6 × 5 = 30, followed by two zeros = 3,000.\nAnswer: 3,000",
            ],
            [
                'name' => '[Board S1] Q4. Using doubling and halving, 3 × 18 equals:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6 × 9 = 54', true],
                    ['6 × 18 = 108', false],
                    ['3 × 9 = 27', false],
                    ['9 × 9 = 81', false],
                ],
                'solution' => "Step 1: Double 3 → 6 and halve 18 → 9: 6 × 9 = 54.\nAnswer: 6 × 9 = 54",
            ],
            [
                'name' => '[Board S1] Q5. Using the nearest multiple strategy, 4 × 19 equals:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4 × 20 − 4 = 76', true],
                    ['4 × 20 + 4 = 84', false],
                    ['4 × 10 − 4 = 36', false],
                    ['4 × 20 − 1 = 79', false],
                ],
                'solution' => "Step 1: 4 × 19 = 4 × (20 − 1) = 80 − 4 = 76.\nAnswer: 4 × 20 − 4 = 76",
            ],
            [
                'name' => '[Board S1] Q6. A school auditorium has 35 rows with 42 seats in each row. How many people can sit in it?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1,370', false],
                    ['1,470', true],
                    ['1,570', false],
                    ['1,270', false],
                ],
                'solution' => "Step 1: 35 × 42 = 70 × 21 = 1,470.\nAnswer: 1,470",
            ],
            [
                'name' => '[Board S1] Q7. Gollappa has 29 cows and each cow gives 5 litres of milk per day. How much milk do they produce per day?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['135 litres', false],
                    ['145 litres', true],
                    ['155 litres', false],
                    ['125 litres', false],
                ],
                'solution' => "Step 1: 29 × 5 = 30×5 − 5 = 145 litres.\nAnswer: 145 litres",
            ],
            [
                'name' => '[Board S1] Q8. A family produces 35 kg of kitchen waste per month. How much waste is produced in 12 months?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['360 kg', false],
                    ['420 kg', true],
                    ['450 kg', false],
                    ['350 kg', false],
                ],
                'solution' => "Step 1: 12 × 35 = 6 × 70 = 420 kg.\nAnswer: 420 kg",
            ],
            [
                'name' => '[Board S1] Q9. A dairy cooperative gets milk from 268 villagers, each with at least 4 cows. What is the minimum number of cows?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1,062', false],
                    ['1,072', true],
                    ['1,172', false],
                    ['872', false],
                ],
                'solution' => "Step 1: 268 × 4 = 800 + 240 + 32 = 1,072 cows.\nAnswer: 1,072",
            ],
            [
                'name' => '[Board S1] Q10. There are 453 Gir cows, each giving 13 litres of milk daily. How much milk is received daily?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5,789 litres', false],
                    ['5,889 litres', true],
                    ['5,989 litres', false],
                    ['4,889 litres', false],
                ],
                'solution' => "Step 1: 453 × 13 = 1,359 + 4,530 = 5,889 litres.\nAnswer: 5,889 litres",
            ],
            [
                'name' => '[Board S1] Q11. Which expression has the SAME value as 12 × 17?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['11 × 18', false],
                    ['6 × 34', true],
                    ['12 × 10 + 7', false],
                    ['10 × 17 + 17', false],
                ],
                'solution' => "Step 1: Halve 12 → 6 and double 17 → 34: 6 × 34 = 12 × 17.\nAnswer: 6 × 34",
            ],
            [
                'name' => '[Board S1] Q12. Using 17 × 23 = 391, what is 17 × 24?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['391 + 23 = 414', false],
                    ['391 + 17 = 408', true],
                    ['391 − 17 = 374', false],
                    ['391 + 24 = 415', false],
                ],
                'solution' => "Step 1: Increasing 23 to 24 adds one group of 17: 391 + 17 = 408.\nAnswer: 391 + 17 = 408",
            ],
            [
                'name' => '[Board S1] Q13. What is the product of 16 × 25?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['300', false],
                    ['400', true],
                    ['500', false],
                    ['250', false],
                ],
                'solution' => "Step 1: 16 × 25 = 8 × 50 = 4 × 100 = 400.\nAnswer: 400",
            ],
            [
                'name' => '[Board S1] Q14. Estimate 248 × 49 by rounding to nearby easy numbers.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2,600', false],
                    ['12,500', true],
                    ['1,000', false],
                    ['750', false],
                ],
                'solution' => "Step 1: 250 × 50 = 12,500.\nAnswer: 12,500",
            ],
            [
                'name' => '[Board S1] Q15. Complete the pattern: 1 × 1 = 1, 11 × 11 = 121, 111 × 111 = 12,321, 1111 × 1111 = ___.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['123,321', false],
                    ['1,234,321', true],
                    ['1,234,432', false],
                    ['111,111', false],
                ],
                'solution' => "Step 1: Digits ascend to 4 and descend back to 1: 1,234,321.\nAnswer: 1,234,321",
            ],
            [
                'name' => '[Board S1] Q16. Complete the pattern: 1 × 9 + 1 = 10, 12 × 9 + 2 = 110, 123 × 9 + 3 = 1,110, 1,234 × 9 + 4 = ___.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['11,100', false],
                    ['11,110', true],
                    ['11,111', false],
                    ['1,114', false],
                ],
                'solution' => "Step 1: Four 1s followed by a 0 = 11,110.\nAnswer: 11,110",
            ],
            [
                'name' => '[Board S1] Q17. If 67 × 67 = 4,489, what is 67 × 68 without direct multiplication?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4,556', true],
                    ['4,557', false],
                    ['4,422', false],
                    ['4,589', false],
                ],
                'solution' => "Step 1: 4,489 + 67 = 4,556.\nAnswer: 4,556",
            ],
            [
                'name' => '[Board S1] Q18. If 99 × 100 = 9,900, what is 99 × 99 without direct multiplication?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9,800', false],
                    ['9,801', true],
                    ['9,999', false],
                    ['9,701', false],
                ],
                'solution' => "Step 1: 9,900 − 99 = 9,801.\nAnswer: 9,801",
            ],
            [
                'name' => '[Board S1] Q19. Assertion (A): 22 × 5 = 11 × 10 = 110.\nReason (R): Halving one factor and doubling the other factor keeps the product unchanged.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 22÷2 = 11 and 5×2 = 10, so 11×10 = 110.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => '[Board S1] Q20. Assertion (A): 9 × 0 = 0 × 9 = 0.\nReason (R): Multiplying any number by 0 gives 0.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Zero groups of 9 or 9 groups of zero both equal 0.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S1] Q21. Find the products: (a) 20 × 50; and (b) 700 × 8.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 1,000; (b) 5,600', true],
                    ['(a) 100; (b) 560', false],
                    ['(a) 1,000; (b) 56,000', false],
                    ['(a) 2,500; (b) 5,600', false],
                ],
                'solution' => "Step 1: 20×50 = 1,000; 700×8 = 5,600.\nAnswer: (a) 1,000; (b) 5,600",
            ],
            [
                'name' => '[Board S1] Q22. Solve by doubling and halving: (a) 14 × 3; and (b) 38 × 5.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 7 × 6 = 42; (b) 19 × 10 = 190', true],
                    ['(a) 28 × 6 = 168; (b) 19 × 5 = 95', false],
                    ['(a) 7 × 3 = 21; (b) 38 × 10 = 380', false],
                    ['(a) 7 × 6 = 48; (b) 19 × 10 = 190', false],
                ],
                'solution' => "Step 1: 14÷2=7, 3×2=6 → 42; 38÷2=19, 5×2=10 → 190.\nAnswer: (a) 7 × 6 = 42; (b) 19 × 10 = 190",
            ],
            [
                'name' => '[Board S1] Q23. Priya jogs 4 km every day. How many km will she jog in 31 days?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['124 km', true],
                    ['120 km', false],
                    ['134 km', false],
                    ['114 km', false],
                ],
                'solution' => "Step 1: 4 × 31 = 124 km.\nAnswer: 124 km",
            ],
            [
                'name' => '[Board S1] Q24. Multiply: (a) 32 × 8; and (b) 78 × 4.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 256; (b) 312', true],
                    ['(a) 246; (b) 302', false],
                    ['(a) 256; (b) 322', false],
                    ['(a) 266; (b) 312', false],
                ],
                'solution' => "Step 1: 32×8=256; 78×4=312.\nAnswer: (a) 256; (b) 312",
            ],
            [
                'name' => '[Board S1] Q25. Complete the pattern: 45 × 45 = ___ and 55 × 55 = ___.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['2,025 and 3,025', true],
                    ['2,525 and 3,525', false],
                    ['1,625 and 2,525', false],
                    ['2,025 and 3,525', false],
                ],
                'solution' => "Step 1: 4×5=20 → 2,025; 5×6=30 → 3,025.\nAnswer: 2,025 and 3,025",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S1] Q26. A family gets 150 kg of compost a year, worth ₹24 per kg. How much money does the family save in a year?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['₹3,600', true],
                    ['₹3,400', false],
                    ['₹2,400', false],
                    ['₹3,800', false],
                ],
                'solution' => "Step 1: 150 × 24 = 300 × 12 = ₹3,600.\nAnswer: ₹3,600",
            ],
            [
                'name' => '[Board S1] Q27. Maska Cow Farm has 297 cows, each needing 18 kg of fodder per day. How much fodder is needed every day?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['5,346 kg', true],
                    ['5,246 kg', false],
                    ['5,446 kg', false],
                    ['4,346 kg', false],
                ],
                'solution' => "Step 1: 297 × 18 = (300 − 3) × 18 = 5,400 − 54 = 5,346 kg.\nAnswer: 5,346 kg",
            ],
            [
                'name' => '[Board S1] Q28. Multiply: (a) 69 × 45; (b) 67 × 28; and (c) 53 × 37.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 3,105; (b) 1,876; (c) 1,961', true],
                    ['(a) 3,105; (b) 1,866; (c) 1,961', false],
                    ['(a) 3,005; (b) 1,876; (c) 1,861', false],
                    ['(a) 3,115; (b) 1,776; (c) 1,961', false],
                ],
                'solution' => "Step 1: 69×45=3,105; 67×28=1,876; 53×37=1,961.\nAnswer: (a) 3,105; (b) 1,876; (c) 1,961",
            ],
            [
                'name' => '[Board S1] Q29. Find easy ways to solve: (a) 12 × 125; (b) 24 × 250; and (c) 199 × 63.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 1,500; (b) 6,000; (c) 12,537', true],
                    ['(a) 1,250; (b) 6,000; (c) 12,637', false],
                    ['(a) 1,500; (b) 5,000; (c) 12,537', false],
                    ['(a) 1,500; (b) 6,000; (c) 12,437', false],
                ],
                'solution' => "Step 1: 6×250=1,500; 6×1,000=6,000; 200×63 − 63 = 12,600 − 63 = 12,537.\nAnswer: (a) 1,500; (b) 6,000; (c) 12,537",
            ],
            [
                'name' => '[Board S1] Q30. A shopkeeper sold 28 bags of rice at ₹350 each. How much money did he earn?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['₹9,800', true],
                    ['₹9,600', false],
                    ['₹8,800', false],
                    ['₹10,800', false],
                ],
                'solution' => "Step 1: 28 × 350 = 14 × 700 = ₹9,800.\nAnswer: ₹9,800",
            ],
            [
                'name' => '[Board S1] Q31. A school library has 86 shelves with 162 books on each shelf. Find the total number of books.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['13,932 books', true],
                    ['13,832 books', false],
                    ['14,932 books', false],
                    ['12,932 books', false],
                ],
                'solution' => "Step 1: 86 × 162 = 13,932 books.\nAnswer: 13,932 books",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S1] Q32. A dairy cooperative sells 1 kg cow ghee for ₹574 and produces 125 kg in a month. Show how to find the monthly earnings using expanded multiplication (500+70+4) × (100+20+5).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['5×574 = 2,870; 20×574 = 11,480; 100×574 = 57,400; Total = ₹71,750', true],
                    ['5×574 = 2,870; 20×574 = 1,148; 100×574 = 5,740; Total = ₹9,758', false],
                    ['Total = ₹70,750', false],
                    ['Total = ₹72,750', false],
                ],
                'solution' => "Step 1: 2,870 + 11,480 + 57,400 = ₹71,750.\nAnswer: 5×574 = 2,870; 20×574 = 11,480; 100×574 = 57,400; Total = ₹71,750",
            ],
            [
                'name' => '[Board S1] Q33. In a test match (page 80), India hit twenty-four 4s, eighteen 6s, ran 234 runs between the wickets, and got 23 extras. Find runs from 4s, runs from 6s, and total runs.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['4s: 96 runs; 6s: 108 runs; Total = 461 runs', true],
                    ['4s: 96 runs; 6s: 108 runs; Total = 438 runs', false],
                    ['4s: 86 runs; 6s: 108 runs; Total = 451 runs', false],
                    ['4s: 96 runs; 6s: 98 runs; Total = 451 runs', false],
                ],
                'solution' => "Step 1: 24×4=96; 18×6=108; 96+108+234+23 = 461 runs.\nAnswer: 4s: 96 runs; 6s: 108 runs; Total = 461 runs",
            ],
            [
                'name' => '[Board S1] Q34. Ananya watches Republic Day celebrations (page 91). There are 12 rows in front of her and 17 rows behind her, plus 18 students to her right and 22 students to her left. Find: (a) total rows; (b) students in Ananya’s row; and (c) total students.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 30 rows; (b) 41 students; (c) 1,230 students', true],
                    ['(a) 29 rows; (b) 40 students; (c) 1,160 students', false],
                    ['(a) 30 rows; (b) 40 students; (c) 1,200 students', false],
                    ['(a) 29 rows; (b) 41 students; (c) 1,189 students', false],
                ],
                'solution' => "Step 1: Rows = 12+1+17 = 30. Row size = 18+1+22 = 41. Total = 30×41 = 1,230.\nAnswer: (a) 30 rows; (b) 41 students; (c) 1,230 students",
            ],
            [
                'name' => '[Board S1] Q35. Given 16 × 44 = 704 and 12 × 32 = 384 (page 89), predict: (a) 16 × 22; (b) 32 × 44; (c) 6 × 16; and (d) 24 × 64.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 352; (b) 1,408; (c) 96; (d) 1,536', true],
                    ['(a) 352; (b) 1,408; (c) 192; (d) 768', false],
                    ['(a) 176; (b) 1,408; (c) 96; (d) 1,536', false],
                    ['(a) 352; (b) 704; (c) 96; (d) 1,536', false],
                ],
                'solution' => "Step 1: Halving one factor halves product; doubling one doubles product; doubling both quadruples product.\nAnswer: (a) 352; (b) 1,408; (c) 96; (d) 1,536",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S1] Q36. Case Study 1 — The King’s Reward (Pages 88–89):\nA king offers 3 choices for 7 days: Choice 1 (5 coins, double daily), Choice 2 (3 coins, triple daily), Choice 3 (1 coin, ×5 daily).\n(i) How many gold coins does Choice 1 give after 7 days?\n(ii) Who receives the most gold coins after 7 days?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 640 coins; (ii) Minister 3 (Choice 3: 78,125 coins)', true],
                    ['(i) 320 coins; (ii) Minister 1', false],
                    ['(i) 640 coins; (ii) Minister 2 (6,561 coins)', false],
                    ['(i) 70 coins; (ii) Minister 1', false],
                ],
                'solution' => "Step 1: 5 × 2^7 = 5 × 128 = 640.\nStep 2: Choice 2 = 3 × 3^7 = 6,561; Choice 3 = 1 × 5^7 = 78,125.\nAnswer: (i) 640 coins; (ii) Minister 3 (Choice 3: 78,125 coins)",
            ],
            [
                'name' => "[Board S1] Q37. Case Study 2 — Mala’s Book Exhibition (Page 91):\nMala bought 18 books at a shop selling 3 books for ₹150. After buying them, she had ₹20 left.\n(i) How much did 1 book cost, and what was the total cost of 18 books?\n(ii) How much money did Mala have at the beginning?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) ₹50 per book, ₹900 total; (ii) ₹920', true],
                    ['(i) ₹50 per book, ₹800 total; (ii) ₹820', false],
                    ['(i) ₹150 per book, ₹2,700 total; (ii) ₹2,720', false],
                    ['(i) ₹50 per book, ₹900 total; (ii) ₹880', false],
                ],
                'solution' => "Step 1: 150 ÷ 3 = ₹50/book; 18 × 50 = ₹900.\nStep 2: 900 + 20 = ₹920.\nAnswer: (i) ₹50 per book, ₹900 total; (ii) ₹920",
            ],
            [
                'name' => "[Board S1] Q38. Case Study 3 — Movie Theater & Electricals (Page 80):\nA movie theater has 8 rows with 12 seats per row.\n(i) If half the seats are filled, how many people are watching?\n(ii) If 3 more rows get filled, how many total people will be there?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 48 people; (ii) 84 people', true],
                    ['(i) 48 people; (ii) 96 people', false],
                    ['(i) 36 people; (ii) 72 people', false],
                    ['(i) 48 people; (ii) 60 people', false],
                ],
                'solution' => "Step 1: 8 × 12 = 96 seats; half = 48 people.\nStep 2: 3 more rows = 36 people → 48 + 36 = 84 people.\nAnswer: (i) 48 people; (ii) 84 people",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'The Dairy Farm, Board Set-1',
            $questions
        );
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
                [
                    'name' => $examName,
                    'subject_id' => $subject->id,
                    'chapter_id' => $chapter->id,
                ],
                [
                    'syllabus_id' => $syllabus->id,
                    'standard_id' => $standard->id,
                    'type' => 1,
                    'duration' => 180,
                    'status' => 1,
                    'created_by' => $admin->id,
                    'total_mark' => 80,
                ]
            );

            $questionSync = [];

            foreach ($questionsData as $qData) {
                $question = Question::updateOrCreate(
                    [
                        'name' => $qData['name'],
                        'standard_id' => $standard->id,
                        'subject_id' => $subject->id,
                        'chapter_id' => $chapter->id,
                    ],
                    [
                        'description' => $qData['description'],
                        'type' => 1,
                        'marks' => $qData['marks'],
                        'status' => 1,
                        'created_by' => $admin->id,
                        'solution' => $qData['solution'],
                    ]
                );

                $options = $qData['options'];
                if (empty($qData['preserve_order'])) {
                    shuffle($options);
                }

                $question->answers()->delete();
                foreach ($options as [$optText, $isCorrect]) {
                    Answer::create([
                        'question_id' => $question->id,
                        'name' => $optText,
                        'is_correct' => $isCorrect ? 1 : 0,
                        'status' => 1,
                    ]);
                }

                $questionSync[$question->id] = ['status' => 1];
            }

            $exam->questions()->sync($questionSync);
            $exam->standards()->sync([$standard->id => ['status' => 1]]);
            $exam->recalculateTotalMarks();
        });
    }
}
