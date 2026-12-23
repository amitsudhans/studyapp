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

class Class5MathsChapter6TheDairyFarmBoardSet4Seeder extends Seeder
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
                'name' => '[Board S4] Q1. Daljeet Kaur arranged butter packets as 5 × 8 and 8 × 5. Both arrangements have:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['35 packets', false],
                    ['40 packets', true],
                    ['45 packets', false],
                    ['13 packets', false],
                ],
                'solution' => "Step 1: 5 × 8 = 8 × 5 = 40.\nAnswer: 40 packets",
            ],
            [
                'name' => '[Board S4] Q2. Find: 100 × 90.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['900', false],
                    ['9,000', true],
                    ['90,000', false],
                    ['190', false],
                ],
                'solution' => "Step 1: 1 × 9 = 9 with three zeros = 9,000.\nAnswer: 9,000",
            ],
            [
                'name' => '[Board S4] Q3. Find: 3 × 5,000.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1,500', false],
                    ['15,000', true],
                    ['150,000', false],
                    ['8,000', false],
                ],
                'solution' => "Step 1: 3 × 5 thousands = 15 thousands = 15,000.\nAnswer: 15,000",
            ],
            [
                'name' => '[Board S4] Q4. Using doubling and halving, 50 × 28 equals:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['100 × 14 = 1,400', true],
                    ['100 × 28 = 2,800', false],
                    ['50 × 14 = 700', false],
                    ['25 × 14 = 350', false],
                ],
                'solution' => "Step 1: Double 50 → 100, halve 28 → 14: 100 × 14 = 1,400.\nAnswer: 100 × 14 = 1,400",
            ],
            [
                'name' => '[Board S4] Q5. Find 99 × 15 using the nearest multiple strategy.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['100 × 15 − 15 = 1,485', true],
                    ['100 × 15 + 15 = 1,515', false],
                    ['100 × 15 − 99 = 1,401', false],
                    ['90 × 15 = 1,350', false],
                ],
                'solution' => "Step 1: 100 × 15 − 15 = 1,500 − 15 = 1,485.\nAnswer: 100 × 15 − 15 = 1,485",
            ],
            [
                'name' => '[Board S4] Q6. Find: 78 × 4.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['302', false],
                    ['312', true],
                    ['322', false],
                    ['292', false],
                ],
                'solution' => "Step 1: 70×4 + 8×4 = 280 + 32 = 312.\nAnswer: 312",
            ],
            [
                'name' => '[Board S4] Q7. Find: 455 × 26.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['11,730', false],
                    ['11,830', true],
                    ['11,930', false],
                    ['10,830', false],
                ],
                'solution' => "Step 1: 455 × 26 = 910 × 13 = 11,830.\nAnswer: 11,830",
            ],
            [
                'name' => '[Board S4] Q8. Find: 450 × 38.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['16,100', false],
                    ['17,100', true],
                    ['17,000', false],
                    ['18,100', false],
                ],
                'solution' => "Step 1: 450 × 38 = 900 × 19 = 17,100.\nAnswer: 17,100",
            ],
            [
                'name' => '[Board S4] Q9. Which expression has the SAME value as 18 × 4?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9 × 8 only', false],
                    ['20 × 4 − 8 only', false],
                    ['Both 9 × 8 and 20 × 4 − 8', true],
                    ['Neither of them', false],
                ],
                'solution' => "Step 1: 18×4 = 72; 9×8 = 72; 20×4 − 8 = 80 − 8 = 72.\nAnswer: Both 9 × 8 and 20 × 4 − 8",
            ],
            [
                'name' => '[Board S4] Q10. Using 8 × 9 = 72, what is 108 × 9?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['962', false],
                    ['972', true],
                    ['982', false],
                    ['872', false],
                ],
                'solution' => "Step 1: 100×9 + 8×9 = 900 + 72 = 972.\nAnswer: 972",
            ],
            [
                'name' => '[Board S4] Q11. What is 199 × 63?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12,437', false],
                    ['12,537', true],
                    ['12,637', false],
                    ['12,600', false],
                ],
                'solution' => "Step 1: 200×63 − 63 = 12,600 − 63 = 12,537.\nAnswer: 12,537",
            ],
            [
                'name' => '[Board S4] Q12. Estimate 101 × 11 using page 88’s matching numbers.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['300', false],
                    ['750', false],
                    ['1,000', true],
                    ['2,600', false],
                ],
                'solution' => "Step 1: 100 × 10 = 1,000.\nAnswer: 1,000",
            ],
            [
                'name' => '[Board S4] Q13. In "The King’s Reward" (page 89), Minister 1 takes 5 coins and doubles daily for 7 days. How many coins does Minister 1 get?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['320', false],
                    ['640', true],
                    ['1,280', false],
                    ['70', false],
                ],
                'solution' => "Step 1: 5 × 2^7 = 5 × 128 = 640 coins.\nAnswer: 640",
            ],
            [
                'name' => '[Board S4] Q14. In "The King’s Reward" (page 89), Minister 2 takes 3 coins and triples daily for 7 days. How many coins does Minister 2 get?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2,187', false],
                    ['6,561', true],
                    ['640', false],
                    ['78,125', false],
                ],
                'solution' => "Step 1: 3 × 3^7 = 3 × 2,187 = 6,561 coins.\nAnswer: 6,561",
            ],
            [
                'name' => '[Board S4] Q15. Given 12 × 32 = 384 (page 89), what is 24 × 64?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['768', false],
                    ['1,536', true],
                    ['384', false],
                    ['192', false],
                ],
                'solution' => "Step 1: Doubling both factors multiplies the product by 4: 384 × 4 = 1,536.\nAnswer: 1,536",
            ],
            [
                'name' => '[Board S4] Q16. Complete the pattern (page 90): 5×5=25, 15×15=225, 25×25=625, 35×35=1,225, 45×45 = ___.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1,625', false],
                    ['2,025', true],
                    ['2,525', false],
                    ['2,050', false],
                ],
                'solution' => "Step 1: 4 × 5 = 20, followed by 25 → 2,025.\nAnswer: 2,025",
            ],
            [
                'name' => '[Board S4] Q17. Find: 34 × 56.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1,804', false],
                    ['1,904', true],
                    ['1,914', false],
                    ['2,004', false],
                ],
                'solution' => "Step 1: 34 × 56 = 1,904.\nAnswer: 1,904",
            ],
            [
                'name' => '[Board S4] Q18. Find: 432 × 107.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['45,224', false],
                    ['46,224', true],
                    ['46,324', false],
                    ['43,224', false],
                ],
                'solution' => "Step 1: 432×100 + 432×7 = 43,200 + 3,024 = 46,224.\nAnswer: 46,224",
            ],
            [
                'name' => '[Board S4] Q19. Assertion (A): 17 × 22 = 374 when 17 × 23 = 391.\nReason (R): Decreasing 23 to 22 subtracts 17 from 391, and 391 − 17 = 374.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 391 − 17 = 374.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => '[Board S4] Q20. Assertion (A): 26 × 11 equals both (26 × 10 + 26 × 1) and (20 × 11 + 6 × 11).\nReason (R): Splitting either 11 into 10+1 or 26 into 20+6 gives the same total product 286.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Both decompositions equal 286.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S4] Q21. Find: (a) 220 × 20; and (b) 80 × 90.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 4,400; (b) 7,200', true],
                    ['(a) 440; (b) 720', false],
                    ['(a) 4,400; (b) 72,000', false],
                    ['(a) 2,400; (b) 7,200', false],
                ],
                'solution' => "Step 1: 220×20=4,400; 80×90=7,200.\nAnswer: (a) 4,400; (b) 7,200",
            ],
            [
                'name' => '[Board S4] Q22. Find: (a) 15 × 22; and (b) 25 × 12 by halving and doubling.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 30 × 11 = 330; (b) 50 × 6 = 300', true],
                    ['(a) 30 × 22 = 660; (b) 50 × 12 = 600', false],
                    ['(a) 15 × 11 = 165; (b) 25 × 6 = 150', false],
                    ['(a) 30 × 11 = 330; (b) 50 × 6 = 250', false],
                ],
                'solution' => "Step 1: 30×11=330; 50×6=300.\nAnswer: (a) 30 × 11 = 330; (b) 50 × 6 = 300",
            ],
            [
                'name' => '[Board S4] Q23. Multiply: (a) 507 × 23; and (b) 190 × 65.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 11,661; (b) 12,350', true],
                    ['(a) 11,561; (b) 12,350', false],
                    ['(a) 11,661; (b) 12,250', false],
                    ['(a) 10,661; (b) 11,350', false],
                ],
                'solution' => "Step 1: 507×23=11,661; 190×65=12,350.\nAnswer: (a) 11,661; (b) 12,350",
            ],
            [
                'name' => '[Board S4] Q24. Given 16 × 44 = 704, find: (a) 8 × 22; and (b) 32 × 44.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 176; (b) 1,408', true],
                    ['(a) 352; (b) 1,408', false],
                    ['(a) 176; (b) 704', false],
                    ['(a) 88; (b) 2,816', false],
                ],
                'solution' => "Step 1: Halving both divides by 4: 704÷4 = 176; doubling one doubles: 704×2 = 1,408.\nAnswer: (a) 176; (b) 1,408",
            ],
            [
                'name' => '[Board S4] Q25. Find: (a) 67 × 78; and (b) 310 × 120.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 5,226; (b) 37,200', true],
                    ['(a) 5,126; (b) 37,200', false],
                    ['(a) 5,226; (b) 3,720', false],
                    ['(a) 5,326; (b) 36,200', false],
                ],
                'solution' => "Step 1: 67×78=5,226; 310×120=37,200.\nAnswer: (a) 5,226; (b) 37,200",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S4] Q26. Find: (a) 8 × 3,000; (b) 5 × 7,000; and (c) 600 × 30.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 24,000; (b) 35,000; (c) 18,000', true],
                    ['(a) 2,400; (b) 3,500; (c) 1,800', false],
                    ['(a) 24,000; (b) 35,000; (c) 180,000', false],
                    ['(a) 240,000; (b) 35,000; (c) 18,000', false],
                ],
                'solution' => "Step 1: 24,000; 35,000; 18,000.\nAnswer: (a) 24,000; (b) 35,000; (c) 18,000",
            ],
            [
                'name' => '[Board S4] Q27. Find: (a) 143 × 28; (b) 604 × 54; and (c) 237 × 19.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 4,004; (b) 32,616; (c) 4,503', true],
                    ['(a) 3,904; (b) 32,616; (c) 4,503', false],
                    ['(a) 4,004; (b) 31,616; (c) 4,403', false],
                    ['(a) 4,040; (b) 32,516; (c) 4,503', false],
                ],
                'solution' => "Step 1: 143×28=4,004; 604×54=32,616; 237×19=4,503.\nAnswer: (a) 4,004; (b) 32,616; (c) 4,503",
            ],
            [
                'name' => '[Board S4] Q28. Explain why Asher’s solution for 626 × 323 = 5,018 (page 85) is wrong, and find the correct product.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['He omitted 0 in the tens row (should be 12,520) and 00 in the hundreds row (should be 187,800); correct product = 202,198', true],
                    ['He added instead of multiplying; correct product = 949', false],
                    ['He multiplied 6×3 wrong; correct product = 201,198', false],
                    ['Asher’s solution 5,018 is actually correct', false],
                ],
                'solution' => "Step 1: 1,878 + 12,520 + 187,800 = 202,198.\nAnswer: He omitted 0 in the tens row (should be 12,520) and 00 in the hundreds row (should be 187,800); correct product = 202,198",
            ],
            [
                'name' => '[Board S4] Q29. Solve using easy ways: (a) 24 × 250; (b) 36 × 25; and (c) 50 × 78.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 6,000; (b) 900; (c) 3,900', true],
                    ['(a) 5,000; (b) 800; (c) 3,900', false],
                    ['(a) 6,000; (b) 900; (c) 3,800', false],
                    ['(a) 600; (b) 90; (c) 390', false],
                ],
                'solution' => "Step 1: 6×1,000=6,000; 9×100=900; 100×39=3,900.\nAnswer: (a) 6,000; (b) 900; (c) 3,900",
            ],
            [
                'name' => '[Board S4] Q30. Solve: (a) 45 × 263; and (b) 86 × 542.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 11,835; (b) 46,612', true],
                    ['(a) 11,735; (b) 46,612', false],
                    ['(a) 11,835; (b) 46,512', false],
                    ['(a) 10,835; (b) 45,612', false],
                ],
                'solution' => "Step 1: 45×263=11,835; 86×542=46,612.\nAnswer: (a) 11,835; (b) 46,612",
            ],
            [
                'name' => '[Board S4] Q31. In the 3×3 grid on page 90 ([8,35,75], [32,62,13], [66,11,14]), find the smallest and largest products of two adjacent numbers.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Smallest: 11 × 14 = 154; Largest: 35 × 75 = 2,625', true],
                    ['Smallest: 8 × 32 = 256; Largest: 35 × 62 = 2,170', false],
                    ['Smallest: 13 × 14 = 182; Largest: 66 × 32 = 2,112', false],
                    ['Smallest: 11 × 14 = 154; Largest: 66 × 11 = 726', false],
                ],
                'solution' => "Step 1: 11×14 = 154 (smallest); 35×75 = 2,625 (largest).\nAnswer: Smallest: 11 × 14 = 154; Largest: 35 × 75 = 2,625",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S4] Q32. Solve all 5 word problems from page 77: (a) 35 rows × 42 seats; (b) 4 km × 31 days; (c) 36 boxes × 48 books; (d) 16 m for 4 kurtas → cloth for 8 kurtas; and (e) 29 cows × 5 litres.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 1,470; (b) 124 km; (c) 1,728 books; (d) 32 m; (e) 145 litres', true],
                    ['(a) 1,370; (b) 124 km; (c) 1,628 books; (d) 32 m; (e) 135 litres', false],
                    ['(a) 1,470; (b) 120 km; (c) 1,728 books; (d) 24 m; (e) 145 litres', false],
                    ['(a) 1,470; (b) 124 km; (c) 1,728 books; (d) 64 m; (e) 155 litres', false],
                ],
                'solution' => "Step 1: 35×42=1,470; 4×31=124; 36×48=1,728; 16×2=32; 29×5=145.\nAnswer: (a) 1,470; (b) 124 km; (c) 1,728 books; (d) 32 m; (e) 145 litres",
            ],
            [
                'name' => '[Board S4] Q33. Solve all 4 parts of "Multiplication Patterns" (page 89): given 12 × 32 = 384, find (a) 6 × 16; (b) 24 × 16; (c) 24 × 64; and (d) 12 × 16.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 96; (b) 384; (c) 1,536; (d) 192', true],
                    ['(a) 192; (b) 384; (c) 768; (d) 96', false],
                    ['(a) 96; (b) 768; (c) 1,536; (d) 192', false],
                    ['(a) 48; (b) 384; (c) 1,536; (d) 192', false],
                ],
                'solution' => "Step 1: 6×16 = 384÷4 = 96; 24×16 = 384; 24×64 = 384×4 = 1,536; 12×16 = 384÷2 = 192.\nAnswer: (a) 96; (b) 384; (c) 1,536; (d) 192",
            ],
            [
                'name' => '[Board S4] Q34. Solve all 5 problems from page 83 Q1: (a) 548 × 6; (b) 682 × 3; (c) 324 × 18; (d) 507 × 23; and (e) 190 × 65.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 3,288; (b) 2,046; (c) 5,832; (d) 11,661; (e) 12,350', true],
                    ['(a) 3,288; (b) 2,036; (c) 5,832; (d) 11,561; (e) 12,350', false],
                    ['(a) 3,188; (b) 2,046; (c) 5,732; (d) 11,661; (e) 12,250', false],
                    ['(a) 3,288; (b) 2,046; (c) 5,832; (d) 11,661; (e) 11,350', false],
                ],
                'solution' => "Step 1: Compute each product using Nida’s box method.\nAnswer: (a) 3,288; (b) 2,046; (c) 5,832; (d) 11,661; (e) 12,350",
            ],
            [
                'name' => '[Board S4] Q35. Answer all parts of page 87 Q4: given 17 × 23 = 391 and 8 × 9 = 72, find: (a) 17 × 24; (b) 17 × 22; (c) 16 × 23; (d) 18 × 23; and (e) 18 × 9 and 28 × 9.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 408; (b) 374; (c) 368; (d) 414; (e) 162 and 252', true],
                    ['(a) 414; (b) 368; (c) 374; (d) 408; (e) 162 and 252', false],
                    ['(a) 408; (b) 374; (c) 368; (d) 414; (e) 152 and 242', false],
                    ['(a) 401; (b) 374; (c) 368; (d) 414; (e) 162 and 262', false],
                ],
                'solution' => "Step 1: Adjust by ±17, ±23, and +90.\nAnswer: (a) 408; (b) 374; (c) 368; (d) 414; (e) 162 and 252",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S4] Q36. Case Study 1 — Cricket Test Match (Page 80):\nIn a test match against West Indies, India hit twenty-four 4s, eighteen 6s, ran 234 runs between the wickets, and got 23 extras.\n(i) How many runs were scored in 4s and in 6s?\n(ii) What was India’s total score?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 96 runs in 4s and 108 runs in 6s; (ii) 461 runs', true],
                    ['(i) 96 runs in 4s and 108 runs in 6s; (ii) 438 runs', false],
                    ['(i) 86 runs in 4s and 108 runs in 6s; (ii) 451 runs', false],
                    ['(i) 96 runs in 4s and 98 runs in 6s; (ii) 451 runs', false],
                ],
                'solution' => "Step 1: 24×4=96, 18×6=108.\nStep 2: 96+108+234+23 = 461.\nAnswer: (i) 96 runs in 4s and 108 runs in 6s; (ii) 461 runs",
            ],
            [
                'name' => "[Board S4] Q37. Case Study 2 — Sudha Electricals & Rice Shop (Page 80):\nAnjali buys 15 bulbs at ₹25 each and 12 tube lights at ₹34 each. Nearby, a shopkeeper sells 28 rice bags at ₹350 each.\n(i) How much should Anjali pay?\n(ii) How much did the rice shopkeeper earn?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) ₹783; (ii) ₹9,800', true],
                    ['(i) ₹773; (ii) ₹9,800', false],
                    ['(i) ₹783; (ii) ₹9,600', false],
                    ['(i) ₹793; (ii) ₹8,800', false],
                ],
                'solution' => "Step 1: 15×25 + 12×34 = 375 + 408 = ₹783.\nStep 2: 28 × 350 = ₹9,800.\nAnswer: (i) ₹783; (ii) ₹9,800",
            ],
            [
                'name' => "[Board S4] Q38. Case Study 3 — Dairy Farm & Ghee (Pages 81–83):\nA dairy cooperative receives 5,889 litres of milk daily from 453 Gir cows (13 litres each) and sells 125 kg of cow ghee at ₹574 per kg.\n(i) How much milk does 1 Gir cow give daily?\n(ii) How much does the cooperative earn from 125 kg of ghee?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 13 litres; (ii) ₹71,750', true],
                    ['(i) 13 litres; (ii) ₹70,750', false],
                    ['(i) 14 litres; (ii) ₹71,750', false],
                    ['(i) 13 litres; (ii) ₹72,750', false],
                ],
                'solution' => "Step 1: 13 litres per cow.\nStep 2: 125 × 574 = ₹71,750.\nAnswer: (i) 13 litres; (ii) ₹71,750",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'The Dairy Farm, Board Set-4',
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
