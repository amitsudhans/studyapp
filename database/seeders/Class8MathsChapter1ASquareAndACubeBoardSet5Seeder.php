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

class Class8MathsChapter1ASquareAndACubeBoardSet5Seeder extends Seeder
{
    public function run(): void
    {
        $admin = User::whereHas('profile', fn ($q) => $q->where('type', 3))->first()
            ?? User::find(2);

        if (! $admin) {
            return;
        }

        $syllabus = Syllabus::firstOrCreate(['name' => 'CBSE/NCERT']);
        $standard = Standard::firstOrCreate(
            ['name' => 'Class 8', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Chapter 1: A Square and A Cube', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
            ['syllabus_id' => $syllabus->id]
        );

        $secA = 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)';
        $secB = 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)';
        $secC = 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)';
        $secD = 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)';
        $secE = 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)';

        $questionsData = [
            // Section A: 18 MCQs + 2 Assertion-Reason
            [
                'name' => '[Board S5] Q1. Which of the following numbers is a perfect square?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['729', true],
                    ['728', false],
                    ['722', false],
                    ['723', false],
                ],
                'solution' => "Step 1: 729 = 27² (and also 9³), whereas 728, 722, 723 end in 8, 2, 3.\nAnswer: 729",
            ],
            [
                'name' => '[Board S5] Q2. What is 29²?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['841', true],
                    ['784', false],
                    ['900', false],
                    ['861', false],
                ],
                'solution' => "Step 1: 29 × 29 = 841.\nAnswer: 841",
            ],
            [
                'name' => '[Board S5] Q3. What is 13³?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2197', true],
                    ['1728', false],
                    ['2744', false],
                    ['1331', false],
                ],
                'solution' => "Step 1: 13 × 13 × 13 = 169 × 13 = 2197.\nAnswer: 2197",
            ],
            [
                'name' => '[Board S5] Q4. What is the units digit of 56²?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6', true],
                    ['4', false],
                    ['2', false],
                    ['8', false],
                ],
                'solution' => "Step 1: 6² = 36, so 56² ends in 6.\nAnswer: 6",
            ],
            [
                'name' => '[Board S5] Q5. What is ∛343?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7', true],
                    ['9', false],
                    ['3', false],
                    ['13', false],
                ],
                'solution' => "Step 1: 7 × 7 × 7 = 343, so ∛343 = 7.\nAnswer: 7",
            ],
            [
                'name' => '[Board S5] Q6. Which of the following numbers is both a perfect square and a perfect cube?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['64 (8² and 4³)', true],
                    ['27 (3³ only)', false],
                    ['16 (4² only)', false],
                    ['125 (5³ only)', false],
                ],
                'solution' => "Step 1: 64 = 8² = 4³, so 64 is both a perfect square and a perfect cube.\nAnswer: 64 (8² and 4³)",
            ],
            [
                'name' => '[Board S5] Q7. How many natural numbers lie between 10² and 11²?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['20', true],
                    ['21', false],
                    ['19', false],
                    ['10', false],
                ],
                'solution' => "Step 1: 2 × 10 = 20 numbers (101 to 120).\nAnswer: 20",
            ],
            [
                'name' => '[Board S5] Q8. What is the sum of the first 12 odd natural numbers?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['144', true],
                    ['121', false],
                    ['169', false],
                    ['78', false],
                ],
                'solution' => "Step 1: Sum of first 12 odd numbers = 12² = 144.\nAnswer: 144",
            ],
            [
                'name' => '[Board S5] Q9. If a number ends in 7, what is the units digit of its cube?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3', true],
                    ['7', false],
                    ['9', false],
                    ['1', false],
                ],
                'solution' => "Step 1: 7³ = 343, which ends in 3.\nAnswer: 3",
            ],
            [
                'name' => '[Board S5] Q10. If a number ends in 2, what is the units digit of its cube?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8', true],
                    ['4', false],
                    ['2', false],
                    ['6', false],
                ],
                'solution' => "Step 1: 2³ = 8.\nAnswer: 8",
            ],
            [
                'name' => '[Board S5] Q11. What is (−5)³?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['−125', true],
                    ['125', false],
                    ['−25', false],
                    ['−15', false],
                ],
                'solution' => "Step 1: (−5) × (−5) × (−5) = −125.\nAnswer: −125",
            ],
            [
                'name' => '[Board S5] Q12. What is the square root of 6.25?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2.5', true],
                    ['0.25', false],
                    ['25', false],
                    ['1.5', false],
                ],
                'solution' => "Step 1: 2.5 × 2.5 = 6.25, so √6.25 = 2.5.\nAnswer: 2.5",
            ],
            [
                'name' => '[Board S5] Q13. In the 100-locker puzzle, how many times is locker #12 toggled?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6 times (factors: 1, 2, 3, 4, 6, 12 — ends closed)', true],
                    ['4 times', false],
                    ['5 times', false],
                    ['12 times', false],
                ],
                'solution' => "Step 1: Factors of 12 are 1, 2, 3, 4, 6, 12 (6 factors).\nStep 2: Since 6 is even, locker #12 ends closed.\nAnswer: 6 times (factors: 1, 2, 3, 4, 6, 12 — ends closed)",
            ],
            [
                'name' => '[Board S5] Q14. What is the smallest number by which 128 must be divided to make it a perfect cube?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', true],
                    ['4', false],
                    ['8', false],
                    ['16', false],
                ],
                'solution' => "Step 1: 128 = 2⁷ = 2⁶ × 2 = (2²)³ × 2.\nStep 2: Divide by 2 to get 64 = 4³.\nAnswer: 2",
            ],
            [
                'name' => '[Board S5] Q15. What is ∛(8 × 27)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6', true],
                    ['35', false],
                    ['216', false],
                    ['12', false],
                ],
                'solution' => "Step 1: ∛(8 × 27) = ∛8 × ∛27 = 2 × 3 = 6.\nAnswer: 6",
            ],
            [
                'name' => '[Board S5] Q16. Which of the following is the 5th triangular number?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['15', true],
                    ['10', false],
                    ['21', false],
                    ['25', false],
                ],
                'solution' => "Step 1: Triangular numbers: 1, 3, 6, 10, 15, ...\nStep 2: The 5th triangular number is 15.\nAnswer: 15",
            ],
            [
                'name' => '[Board S5] Q17. What is (1/2)³?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/8', true],
                    ['1/6', false],
                    ['3/2', false],
                    ['1/4', false],
                ],
                'solution' => "Step 1: (1/2)³ = 1³/2³ = 1/8.\nAnswer: 1/8",
            ],
            [
                'name' => '[Board S5] Q18. What is the constant difference at Level 2 for consecutive perfect squares?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', true],
                    ['4', false],
                    ['6', false],
                    ['1', false],
                ],
                'solution' => "Step 1: Level 1 differences of squares are 3, 5, 7, 9, 11...\nStep 2: Level 2 differences are all 2, 2, 2, 2...\nAnswer: 2",
            ],
            [
                'name' => '[Board S5] Q19. Assertion (A): Every square number can only have an even number of trailing zeros. Reason (R): If a number ends in k zeros, its square ends in 2k zeros, which is always even.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A.', true],
                    ['Both A and R are true but R is not the correct explanation of A.', false],
                    ['A is true but R is false.', false],
                    ['A is false but R is true.', false],
                ],
                'solution' => "Step 1: Squaring doubles the number of trailing zeros (2k is always even).\nAnswer: Both A and R are true and R is the correct explanation of A.",
            ],
            [
                'name' => '[Board S5] Q20. Assertion (A): 43³ − 42³ is greater than 67² − 66². Reason (R): 43³ − 42³ = 5419 while 67² − 66² = 133.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A.', true],
                    ['Both A and R are true but R is not the correct explanation of A.', false],
                    ['A is true but R is false.', false],
                    ['A is false but R is true.', false],
                ],
                'solution' => "Step 1: 43³ − 42³ = 79507 − 74088 = 5419, and 67² − 66² = 67 + 66 = 133.\nStep 2: 5419 > 133.\nAnswer: Both A and R are true and R is the correct explanation of A.",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S5] Q21. Write the squares of: 11, 12, 15, 20.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['121, 144, 225, 400', true],
                    ['121, 144, 215, 400', false],
                    ['111, 144, 225, 400', false],
                    ['121, 169, 225, 400', false],
                ],
                'solution' => "Step 1: 11² = 121, 12² = 144, 15² = 225, 20² = 400.\nAnswer: 121, 144, 225, 400",
            ],
            [
                'name' => '[Board S5] Q22. Find the square root of 900 and the cube root of 216.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['√900 = 30 and ∛216 = 6', true],
                    ['√900 = 300 and ∛216 = 6', false],
                    ['√900 = 30 and ∛216 = 16', false],
                    ['√900 = 90 and ∛216 = 6', false],
                ],
                'solution' => "Step 1: 30² = 900 -> √900 = 30.\nStep 2: 6³ = 216 -> ∛216 = 6.\nAnswer: √900 = 30 and ∛216 = 6",
            ],
            [
                'name' => '[Board S5] Q23. Given 40² = 1600, find 41² using the odd-number pattern.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['1681 (1600 + 81)', true],
                    ['1641 (1600 + 41)', false],
                    ['1680 (1600 + 80)', false],
                    ['1640 (1600 + 40)', false],
                ],
                'solution' => "Step 1: The 41st odd number is 2(41) − 1 = 81 (also 40 + 41 = 81).\nStep 2: 41² = 1600 + 81 = 1681.\nAnswer: 1681 (1600 + 81)",
            ],
            [
                'name' => '[Board S5] Q24. What is the smallest number by which 135 must be divided to make it a perfect cube?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['5 (giving 27 = 3³)', true],
                    ['3 (giving 45)', false],
                    ['9 (giving 15)', false],
                    ['15 (giving 9)', false],
                ],
                'solution' => "Step 1: 135 = 3 × 3 × 3 × 5 = 3³ × 5.\nStep 2: Divide by 5 to get 27 = 3³.\nAnswer: 5 (giving 27 = 3³)",
            ],
            [
                'name' => '[Board S5] Q25. State Aryabhata’s (499 CE) definition of varga.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['A square figure of four equal sides and the number representing its area; also the product of two equal quantities.', true],
                    ['A cube of six faces and its volume.', false],
                    ['The root of a square.', false],
                    ['The fourth power of a number.', false],
                ],
                'solution' => "Step 1: Aryabhata (499 CE) wrote: 'A square figure of four equal sides and the number representing its area are called varga. The product of two equal quantities is also called varga.'\nAnswer: A square figure of four equal sides, its area, and the product of two equal quantities.",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S5] Q26. Find the square root of 3136 by prime factorisation.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['56', true],
                    ['54', false],
                    ['46', false],
                    ['64', false],
                ],
                'solution' => "Step 1: 3136 = 2⁶ × 7² = (2³ × 7)² = (8 × 7)² = 56².\nStep 2: √3136 = 56.\nAnswer: 56",
            ],
            [
                'name' => '[Board S5] Q27. Find the cube root of 17576 by prime factorisation (or estimation + check).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['26', true],
                    ['24', false],
                    ['36', false],
                    ['16', false],
                ],
                'solution' => "Step 1: 17576 = 2³ × 13³ = 26³.\nStep 2: ∛17576 = 26 (check: 20³ = 8000 < 17576 < 27000 = 30³, ends in 6 -> 26).\nAnswer: 26",
            ],
            [
                'name' => '[Board S5] Q28. Check whether 49 is a perfect square using repeated subtraction of odd numbers starting from 1.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Yes; subtracting 1, 3, 5, 7, 9, 11, 13 reaches 0 in 7 steps, so √49 = 7.', true],
                    ['No; it crosses 0.', false],
                    ['Yes; it reaches 0 in 6 steps.', false],
                    ['Yes; it reaches 0 in 8 steps.', false],
                ],
                'solution' => "Step 1: 49−1=48, 48−3=45, 45−5=40, 40−7=33, 33−9=24, 24−11=13, 13−13=0.\nStep 2: 0 is reached at the 7th step, so √49 = 7.\nAnswer: Yes; 7 steps, so √49 = 7.",
            ],
            [
                'name' => '[Board S5] Q29. Find the smallest square number divisible by 3, 4, and 5, and find its square root.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['900; square root = 30', true],
                    ['60; square root = 7.75', false],
                    ['3600; square root = 60', false],
                    ['1800; square root = 42.4', false],
                ],
                'solution' => "Step 1: LCM(3, 4, 5) = 60 = 2² × 3 × 5.\nStep 2: Unpaired factors are 3 and 5, so multiply by 3 × 5 = 15.\nStep 3: 60 × 15 = 900 = 30² -> Square root = 30.\nAnswer: 900; square root = 30",
            ],
            [
                'name' => '[Board S5] Q30. Write the cubes of 11, 13, 15, 17, 19, and observe their units digits.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1331, 2197, 3375, 4913, 6859 (all cubes of odd numbers are odd).', true],
                    ['1331, 2197, 3375, 4913, 5832.', false],
                    ['1331, 2744, 3375, 4913, 6859.', false],
                    ['1221, 2197, 3375, 4913, 6859.', false],
                ],
                'solution' => "Step 1: 11³ = 1331, 13³ = 2197, 15³ = 3375, 17³ = 4913, 19³ = 6859.\nStep 2: Every cube of an odd number is odd.\nAnswer: 1331, 2197, 3375, 4913, 6859 (all odd).",
            ],
            [
                'name' => '[Board S5] Q31. Estimate √3000 between two consecutive integers and determine which one it is closer to.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Between 54 and 55 (54² = 2916, 55² = 3025); closer to 55 (25 away vs 84 away).', true],
                    ['Between 54 and 55; closer to 54.', false],
                    ['Between 55 and 56; closer to 56.', false],
                    ['Between 50 and 51; closer to 50.', false],
                ],
                'solution' => "Step 1: 54² = 2916 and 55² = 3025, so 54 < √3000 < 55.\nStep 2: 3025 − 3000 = 25, while 3000 − 2916 = 84.\nStep 3: Thus √3000 is much closer to 55.\nAnswer: Between 54 and 55; closer to 55.",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S5] Q32. A cuboid has dimensions 5 cm × 2 cm × 5 cm. How many such cuboids are needed to form the smallest possible cube? Find the edge length of that cube.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['20 cuboids; cube edge = 10 cm (volume = 1000 cm³).', true],
                    ['10 cuboids; cube edge = 10 cm.', false],
                    ['25 cuboids; cube edge = 15 cm.', false],
                    ['50 cuboids; cube edge = 20 cm.', false],
                ],
                'solution' => "Step 1: Volume of 1 cuboid = 5 × 2 × 5 = 2 × 5² = 50 cm³.\nStep 2: To form a perfect cube, we need 2² × 5 = 20 more factors -> 20 cuboids.\nStep 3: Cube volume = 50 × 20 = 1000 cm³ = 10³.\nStep 4: Edge of the cube = 10 cm.\nAnswer: 20 cuboids; cube edge = 10 cm.",
            ],
            [
                'name' => '[Board S5] Q33. Find the smallest number by which 1188 must be multiplied to make it a perfect cube, and find the cube root of the resulting cube.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Multiply by 2 × 11² = 242; cube root = 66 (287496 = 66³).', true],
                    ['Multiply by 11; cube root = 22.', false],
                    ['Multiply by 22; cube root = 33.', false],
                    ['Multiply by 121; cube root = 44.', false],
                ],
                'solution' => "Step 1: Prime factorise 1188: 1188 = 2² × 3³ × 11.\nStep 2: To complete triplets for 2 and 11, multiply by 2 × 11² = 2 × 121 = 242.\nStep 3: Resulting cube = 2³ × 3³ × 11³ = (2 × 3 × 11)³ = 66³.\nStep 4: Cube root = 66.\nAnswer: Multiply by 242; cube root = 66.",
            ],
            [
                'name' => '[Board S5] Q34. Find the square root of 6084 by prime factorisation, and check using estimation.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['78', true],
                    ['72', false],
                    ['82', false],
                    ['68', false],
                ],
                'solution' => "Step 1: Prime factorise 6084: 6084 = 2² × 3² × 13² = (2 × 3 × 13)² = 78².\nStep 2: √6084 = 78.\nStep 3: Estimation check: 70² = 4900 < 6084 < 6400 = 80², 75² = 5625 < 6084, ends in 4 -> 78.\nAnswer: 78",
            ],
            [
                'name' => '[Board S5] Q35. Using the pattern 1³ = 1, 2³ = 3 + 5, 3³ = 7 + 9 + 11, ..., write 9³ = 729 and 10³ = 1000 as sums of consecutive odd numbers, and find how many odd numbers are in the 10th row.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['9³ = 73 + 75 + 77 + 79 + 81 + 83 + 85 + 87 + 89 (9 terms); 10³ = 91 + 93 + ... + 109 (10 terms).', true],
                    ['9³ = 71 + 73 + ... + 87; 10³ = 89 + ... + 107.', false],
                    ['10³ has 9 terms.', false],
                    ['9³ = 65 + 67 + ... + 81.', false],
                ],
                'solution' => "Step 1: The k-th cube uses k consecutive odd numbers.\nStep 2: 8³ ends at 71, so 9³ uses 9 odd numbers from 73 to 89: 73+75+77+79+81+83+85+87+89 = 729.\nStep 3: 10³ uses 10 odd numbers from 91 to 109: 91+93+95+97+99+101+103+105+107+109 = 1000.\nAnswer: 9³ = 73..89 (9 terms); 10³ = 91..109 (10 terms).",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => '[Board S5] Q36. Case Study (Square Pairs Circle, Page 18): In the Square Pairs puzzle, numbers are placed so every adjacent pair adds up to a square. Check the circular loop: 1, 8, 28, 21, 4, 12, 13, 3. Do all adjacent pairs in 1, 8, 28, 21, 4, 12, 13, 3 (and 3 + 1) sum to perfect squares?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Yes; the sums are 9, 36, 49, 25, 16, 25, 16, and 4 (all perfect squares).', true],
                    ['No; 28 + 21 = 49 is not a square.', false],
                    ['No; 3 + 1 = 4 is not a square.', false],
                    ['No; 4 + 12 = 16 is not a square.', false],
                ],
                'solution' => "Step 1: 1+8=9 (3²), 8+28=36 (6²), 28+21=49 (7²), 21+4=25 (5²), 4+12=16 (4²), 12+13=25 (5²), 13+3=16 (4²), and wrap-around 3+1=4 (2²).\nStep 2: All 8 adjacent sums are perfect squares.\nAnswer: Yes; 9, 36, 49, 25, 16, 25, 16, and 4 are all perfect squares.",
            ],
            [
                'name' => '[Board S5] Q37. Case Study (Locker Factors): In the 100-locker puzzle, locker #16 is toggled by Persons 1, 2, 4, 8, 16 (5 times -> open), whereas locker #24 is toggled by Persons 1, 2, 3, 4, 6, 8, 12, 24 (8 times -> closed). Which locker between 1 and 100 is toggled the most times among {36, 64, 100}?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['36 and 100 each have 9 factors (toggled 9 times); 64 has 7 factors (toggled 7 times), so 36 and 100 tie for most.', true],
                    ['100 has 10 factors and 36 has 9 factors.', false],
                    ['64 has the most factors (8 factors).', false],
                    ['All three have 6 factors.', false],
                ],
                'solution' => "Step 1: Factors of 36: 1, 2, 3, 4, 6, 9, 12, 18, 36 (9 factors).\nStep 2: Factors of 64: 1, 2, 4, 8, 16, 32, 64 (7 factors).\nStep 3: Factors of 100: 1, 2, 4, 5, 10, 20, 25, 50, 100 (9 factors).\nStep 4: Thus 36 and 100 are toggled 9 times (more than 64's 7 times).\nAnswer: 36 and 100 tie with 9 factors (9 toggles).",
            ],
            [
                'name' => '[Board S5] Q38. Case Study (Successive Differences): A student computes Level 1 differences of consecutive squares: 3, 5, 7, 9, 11... and Level 1 differences of consecutive cubes: 7, 19, 37, 61, 91... Why do the Level 2 differences of squares stay constant at 2, while cubes need Level 3 to become constant at 6?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Because consecutive odd numbers increase by 2 at each step (Level 2 = 2), whereas cube differences increase by 12, 18, 24, 30... (which increase by 6 at Level 3).', true],
                    ['Because squares have 2 digits and cubes have 3 digits.', false],
                    ['Because 2 + 4 = 6.', false],
                    ['Because cubes only have even differences.', false],
                ],
                'solution' => "Step 1: For squares, Level 1 is the odd-number sequence (3, 5, 7, 9, 11), whose consecutive differences are all 2 (Level 2).\nStep 2: For cubes, Level 1 (7, 19, 37, 61, 91) has Level 2 differences (12, 18, 24, 30), whose consecutive differences are all 6 (Level 3).\nAnswer: Square differences step by +2 (Level 2), while cube differences step by +6 at Level 3.",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'A Square and A Cube, Board Set-5',
            $questionsData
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
