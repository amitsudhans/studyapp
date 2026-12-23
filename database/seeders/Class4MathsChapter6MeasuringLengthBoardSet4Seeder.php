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

class Class4MathsChapter6MeasuringLengthBoardSet4Seeder extends Seeder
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
            ['name' => 'Chapter 6: Measuring Length', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => 'Q1. Which of these refers to length measurement?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Breadth (along with height, width, depth) refers to length.',
                'options' => [
                    ['Breadth', true],
                    ['Weight', false],
                    ['Temperature', false],
                    ['Time', false],
                ],
            ],
            [
                'name' => 'Q2. What is 1/2 m + 1/2 m equal to?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/2 m + 1/2 m = 1 m (100 cm).',
                'options' => [
                    ['1 m', true],
                    ['1/4 m', false],
                    ['2 m', false],
                    ['1/2 m', false],
                ],
            ],
            [
                'name' => 'Q3. How many 1/4 m ropes are equal to 1/2 m?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/4 m + 1/4 m = 1/2 m (2 ropes).',
                'options' => [
                    ['2', true],
                    ['4', false],
                    ['3', false],
                    ['1', false],
                ],
            ],
            [
                'name' => 'Q4. On page 83, if two ostriches (3 m each) stand one above the other, their combined height is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 m + 3 m = 6 m.',
                'options' => [
                    ['6 m', true],
                    ['3 m', false],
                    ['9 m', false],
                    ['12 m', false],
                ],
            ],
            [
                'name' => 'Q5. On page 83, a blue whale is about 30 m long. How many cricket bats (1 m each) equal the whale\'s length?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '30 ÷ 1 = 30 cricket bats.',
                'options' => [
                    ['30', true],
                    ['15', false],
                    ['6', false],
                    ['5', false],
                ],
            ],
            [
                'name' => 'Q6. On a standard 1-metre scale, the distance between two consecutive centimetre marks (like 6 and 7) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 centimetre (1 cm).',
                'options' => [
                    ['1 cm', true],
                    ['1 m', false],
                    ['10 cm', false],
                    ['100 cm', false],
                ],
            ],
            [
                'name' => 'Q7. Which of these items is MORE than 1 cm long?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'An eraser (typically 3–5 cm) is more than 1 cm long.',
                'options' => [
                    ['An eraser', true],
                    ['An ant', false],
                    ['A grain of wheat', false],
                    ['A tiny seed', false],
                ],
            ],
            [
                'name' => 'Q8. On page 88 (Q7), what is the length of the blue snowflake card measured from 8 cm to 14 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '14 − 8 = 6 cm.',
                'options' => [
                    ['6 cm', true],
                    ['5 cm', false],
                    ['7 cm', false],
                    ['8 cm', false],
                ],
            ],
            [
                'name' => 'Q9. What is 1/4 m in centimetres?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '100 ÷ 4 = 25 cm.',
                'options' => [
                    ['25 cm', true],
                    ['50 cm', false],
                    ['75 cm', false],
                    ['20 cm', false],
                ],
            ],
            [
                'name' => 'Q10. What is 8 m in centimetres?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8 × 100 = 800 cm.',
                'options' => [
                    ['800 cm', true],
                    ['80 cm', false],
                    ['8000 cm', false],
                    ['180 cm', false],
                ],
            ],
            [
                'name' => 'Q11. Which of these is equal to 460 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '460 cm = 4 m 60 cm.',
                'options' => [
                    ['4 m 60 cm', true],
                    ['4 m 6 cm', false],
                    ['46 m', false],
                    ['40 m 6 cm', false],
                ],
            ],
            [
                'name' => 'Q12. Which of these is equal to 2 m 30 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '200 + 30 = 230 cm.',
                'options' => [
                    ['230 cm', true],
                    ['203 cm', false],
                    ['320 cm', false],
                    ['23 cm', false],
                ],
            ],
            [
                'name' => 'Q13. How many 20 cm stickers are needed to cover a 1 m (100 cm) strip?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '100 ÷ 20 = 5 stickers.',
                'options' => [
                    ['5 stickers', true],
                    ['10 stickers', false],
                    ['20 stickers', false],
                    ['2 stickers', false],
                ],
            ],
            [
                'name' => 'Q14. On page 92 (Q2), which shape has the SHORTEST perimeter (8 cm)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The 2 cm × 2 cm square (Shape 3) has perimeter 8 cm.',
                'options' => [
                    ['The 2 cm × 2 cm square', true],
                    ['The 4 cm × 1 cm rectangle', false],
                    ['The stepped 16 cm shape', false],
                    ['The 14 cm L-shape', false],
                ],
            ],
            [
                'name' => 'Q15. On page 93 (Q3), what is the perimeter of shape C?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Shape C has perimeter 12 cm.',
                'options' => [
                    ['12 cm', true],
                    ['10 cm', false],
                    ['14 cm', false],
                    ['8 cm', false],
                ],
            ],
            [
                'name' => 'Q16. On page 93 (Q3), what is the perimeter of shape E?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 + 4 + 1 + 3 + 2 + 1 = 14 cm.',
                'options' => [
                    ['14 cm', true],
                    ['12 cm', false],
                    ['10 cm', false],
                    ['16 cm', false],
                ],
            ],
            [
                'name' => 'Q17. What is the perimeter of a square of side 5 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5 + 5 + 5 + 5 = 20 cm.',
                'options' => [
                    ['20 cm', true],
                    ['25 cm', false],
                    ['10 cm', false],
                    ['15 cm', false],
                ],
            ],
            [
                'name' => 'Q18. Which unit would you use to measure the perimeter of a classroom floor?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Metres (m) is best for a large classroom floor.',
                'options' => [
                    ['Metres (m)', true],
                    ['Centimetres only for tiny grains', false],
                    ['Grams (g)', false],
                    ['Degrees Celsius', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): Four quarter-metre (1/4 m) ropes joined end-to-end make 1 metre. Reason (R): 1/4 m = 25 cm, and 4 × 25 cm = 100 cm = 1 m.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R correctly explains A.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', true],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', false],
                ],
            ],
            [
                'name' => 'Q20. Assertion (A): Perimeter means the number of tiles inside a room. Reason (R): Perimeter is the length of the outer boundary of a closed shape.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Assertion A is false (that is area, not perimeter), while Reason R is true.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', false],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', true],
                ],
            ],

            // Section B: VSA (Q21–Q25)
            [
                'name' => 'Q21. State how many centimetres make: (a) 1 m, (b) 3/4 m.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 100 cm, (b) 75 cm.',
                'options' => [
                    ['(a) 100 cm, (b) 75 cm', true],
                    ['(a) 100 cm, (b) 50 cm', false],
                    ['(a) 10 cm, (b) 75 cm', false],
                    ['(a) 1000 cm, (b) 25 cm', false],
                ],
            ],
            [
                'name' => 'Q22. Convert: (a) 1 m 40 cm into cm, (b) 550 cm into m and cm.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 140 cm, (b) 5 m 50 cm.',
                'options' => [
                    ['(a) 140 cm, (b) 5 m 50 cm', true],
                    ['(a) 104 cm, (b) 55 m', false],
                    ['(a) 140 cm, (b) 5 m 5 cm', false],
                    ['(a) 410 cm, (b) 5 m 50 cm', false],
                ],
            ],
            [
                'name' => 'Q23. An object is placed on a broken ruler from 11 cm to 16 cm. What is its length?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '16 − 11 = 5 cm.',
                'options' => [
                    ['5 cm', true],
                    ['16 cm', false],
                    ['11 cm', false],
                    ['27 cm', false],
                ],
            ],
            [
                'name' => 'Q24. Find the perimeter of a 4 cm × 1 cm rectangle.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '4 + 1 + 4 + 1 = 10 cm.',
                'options' => [
                    ['10 cm', true],
                    ['5 cm', false],
                    ['8 cm', false],
                    ['4 cm', false],
                ],
            ],
            [
                'name' => 'Q25. On page 83, how many crocodiles (6 m each) equal the length of a 30 m blue whale?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '30 ÷ 6 = 5 crocodiles.',
                'options' => [
                    ['5 crocodiles', true],
                    ['6 crocodiles', false],
                    ['4 crocodiles', false],
                    ['10 crocodiles', false],
                ],
            ],

            // Section C: SA (Q26–Q31)
            [
                'name' => 'Q26. Explain how 10 cm bars make 1 metre, and convert: (a) 1/2 m, (b) 1/4 m, (c) 3/4 m into centimetres.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Ten 10 cm bars = 100 cm = 1 m. (a) 50 cm, (b) 25 cm, (c) 75 cm.',
                'options' => [
                    ['10 bars of 10 cm = 100 cm = 1 m; (a) 50 cm, (b) 25 cm, (c) 75 cm', true],
                    ['100 bars of 10 cm = 1 m; (a) 25 cm, (b) 50 cm, (c) 75 cm', false],
                    ['(a) 50 cm, (b) 40 cm, (c) 60 cm', false],
                    ['(a) 20 cm, (b) 25 cm, (c) 75 cm', false],
                ],
            ],
            [
                'name' => 'Q27. Convert all three well depths: (a) 4 m into cm, (b) 600 cm into m, (c) 4 m 60 cm into cm.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 400 cm, (b) 6 m, (c) 460 cm.',
                'options' => [
                    ['(a) 400 cm, (b) 6 m, (c) 460 cm', true],
                    ['(a) 40 cm, (b) 60 m, (c) 406 cm', false],
                    ['(a) 400 cm, (b) 6 m, (c) 46 cm', false],
                    ['(a) 4000 cm, (b) 6 m, (c) 460 cm', false],
                ],
            ],
            [
                'name' => 'Q28. Ramu reads his height as 120 cm and Shamu reads it as 1 m 20 cm. Explain why Pinki says both are correct, and write 1 m 45 cm in centimetres.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '1 m = 100 cm, so 1 m 20 cm = 100 + 20 = 120 cm (same height). 1 m 45 cm = 145 cm.',
                'options' => [
                    ['1 m = 100 cm so 1 m 20 cm = 120 cm (both right); 1 m 45 cm = 145 cm', true],
                    ['Only Ramu is right; 1 m 45 cm = 1045 cm', false],
                    ['Only Shamu is right; 1 m 45 cm = 55 cm', false],
                    ['1 m 45 cm = 1450 cm', false],
                ],
            ],
            [
                'name' => 'Q29. On page 93 (Q3), find the perimeters of shapes B (2×3 rectangle), D (4×3 rectangle), and F (L-shape), and state which two are different from A (12 cm).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'B = 10 cm, D = 14 cm, F = 12 cm. B (10 cm) and D (14 cm) are different from A (12 cm), while F equals A.',
                'options' => [
                    ['B = 10 cm, D = 14 cm, F = 12 cm; B and D differ from A (12 cm)', true],
                    ['B = 12 cm, D = 14 cm, F = 10 cm', false],
                    ['All three equal 12 cm', false],
                    ['B = 6 cm, D = 12 cm, F = 12 cm', false],
                ],
            ],
            [
                'name' => 'Q30. Look at page 85 (Measure each object using a scale). If an eraser is 4 cm, a pencil is 12 cm, a comb is 10 cm, and a tall box is 15 cm, arrange them in INCREASING order of length.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Eraser (4 cm) < Comb (10 cm) < Pencil (12 cm) < Tall box (15 cm).',
                'options' => [
                    ['Eraser < Comb < Pencil < Tall box', true],
                    ['Tall box < Pencil < Comb < Eraser', false],
                    ['Pencil < Eraser < Comb < Tall box', false],
                    ['Comb < Eraser < Pencil < Tall box', false],
                ],
            ],
            [
                'name' => 'Q31. Give two examples of shapes with perimeter 20 cm and explain how you check the perimeter of any polygon on a 1 cm dot grid.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Examples: 5×5 square (20 cm) and 6×4 rectangle (20 cm). On a 1 cm dot grid, count every 1 cm step along the entire outer boundary around the shape.',
                'options' => [
                    ['5×5 square and 6×4 rectangle; count every 1 cm segment around the entire outer boundary', true],
                    ['4×4 square and 5×4 rectangle; multiply length by breadth', false],
                    ['Count only the dots inside the shape', false],
                    ['Add only two sides of the shape', false],
                ],
            ],

            // Section D: LA (Q32–Q35)
            [
                'name' => 'Q32. Solve all 5 "Guess the Length" questions (page 83) and explain your calculation for each: (1) Bus length, (2) Cricket bat length, (3) Buses for 2 whales, (4) Cricket bats for 1 whale, (5) Crocodiles for 1 whale.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(1) 30 ÷ 2 = 15 m. (2) 6 ÷ 6 = 1 m. (3) 60 ÷ 15 = 4 buses. (4) 30 ÷ 1 = 30 bats. (5) 30 ÷ 6 = 5 crocodiles.',
                'options' => [
                    ['(1) 15 m, (2) 1 m, (3) 4 buses, (4) 30 bats, (5) 5 crocodiles', true],
                    ['(1) 30 m, (2) 6 m, (3) 2 buses, (4) 6 bats, (5) 10 crocodiles', false],
                    ['(1) 15 m, (2) 1 m, (3) 2 buses, (4) 15 bats, (5) 6 crocodiles', false],
                    ['(1) 10 m, (2) 2 m, (3) 6 buses, (4) 30 bats, (5) 5 crocodiles', false],
                ],
            ],
            [
                'name' => 'Q33. Explain how to use a broken scale (page 88) and solve: (a) 8 cm to 14 cm, (b) 11 cm to 16 cm, (c) 4 cm to 19 cm, and (d) find the total length of all three objects.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Subtract the starting mark from the ending mark: (a) 14 − 8 = 6 cm, (b) 16 − 11 = 5 cm, (c) 19 − 4 = 15 cm. Total = 6 + 5 + 15 = 26 cm.',
                'options' => [
                    ['(a) 6 cm, (b) 5 cm, (c) 15 cm; Total = 26 cm', true],
                    ['(a) 14 cm, (b) 16 cm, (c) 19 cm; Total = 49 cm', false],
                    ['(a) 6 cm, (b) 5 cm, (c) 14 cm; Total = 25 cm', false],
                    ['(a) 7 cm, (b) 6 cm, (c) 15 cm; Total = 28 cm', false],
                ],
            ],
            [
                'name' => 'Q34. Complete all well-depth conversions and matchings from page 90: (i) 2 m = __ cm, (ii) __ m = 400 cm, (iii) 6 m = __ cm, (iv) __ m = 800 cm; and match 1 m 40 cm, 4 m 60 cm, 2 m 30 cm, 5 m 50 cm.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(i) 200 cm, (ii) 4 m, (iii) 600 cm, (iv) 8 m. Matches: 1 m 40 cm = 140 cm, 4 m 60 cm = 460 cm, 2 m 30 cm = 230 cm, 5 m 50 cm = 550 cm.',
                'options' => [
                    ['(i) 200 cm, (ii) 4 m, (iii) 600 cm, (iv) 8 m; 140 cm, 460 cm, 230 cm, 550 cm', true],
                    ['(i) 20 cm, (ii) 40 m, (iii) 60 cm, (iv) 80 m', false],
                    ['(i) 200 cm, (ii) 4 m, (iii) 600 cm, (iv) 8 m; 410 cm, 640 cm, 320 cm, 505 cm', false],
                    ['1 m = 1000 cm', false],
                ],
            ],
            [
                'name' => 'Q35. Find the perimeters of all 6 shapes (A–F) on page 93 (Q3) and all 5 shapes on page 92 (Q2), and list the shapes with perimeter 10 cm, 12 cm, and 14 cm.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '10 cm: Q2 Shapes 1 & 2, Q3 Shape B. 12 cm: Q3 Shapes A, C, F. 14 cm: Q2 Shape 4, Q3 Shapes D & E. (Q2 Shape 3 = 8 cm, Q2 Shape 5 = 16 cm).',
                'options' => [
                    ['10 cm: Q2(1,2) & Q3(B); 12 cm: Q3(A,C,F); 14 cm: Q2(4) & Q3(D,E)', true],
                    ['10 cm: Q3(A,B); 12 cm: Q3(D,E); 14 cm: Q3(F)', false],
                    ['All shapes have perimeter 12 cm', false],
                    ['10 cm: Q2(3); 16 cm: Q3(B)', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Plant Growth): Chutki tracks her plant\'s height using a cm measuring tape (page 84). Week 1: 12 cm, Week 2: 19 cm, Week 3: 25 cm (1/4 m). Answer: (i) How many cm did the plant grow from Week 1 to Week 2? (ii) What fraction of a metre is 25 cm? (iii) How many more cm must it grow from 25 cm to reach 1/2 m?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 19 − 12 = 7 cm. (ii) 1/4 m. (iii) 50 − 25 = 25 cm.',
                'options' => [
                    ['(i) 7 cm, (ii) 1/4 m, (iii) 25 cm', true],
                    ['(i) 6 cm, (ii) 1/2 m, (iii) 50 cm', false],
                    ['(i) 7 cm, (ii) 1/4 m, (iii) 75 cm', false],
                    ['(i) 8 cm, (ii) 3/4 m, (iii) 25 cm', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (School Health Check): Four students have heights: Anu = 1 m 18 cm, Ravi = 125 cm, Meera = 96 cm, Kabir = 1 m 30 cm. Answer: (i) Who is the tallest? (ii) Who is shorter than 1 metre? (iii) Write Kabir\'s height in cm.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Kabir (130 cm). (ii) Meera (96 cm < 100 cm). (iii) 130 cm.',
                'options' => [
                    ['(i) Kabir, (ii) Meera, (iii) 130 cm', true],
                    ['(i) Ravi, (ii) Anu, (iii) 103 cm', false],
                    ['(i) Kabir, (ii) None, (iii) 130 cm', false],
                    ['(i) Anu, (ii) Meera, (iii) 13 cm', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Garden Fencing): Bhola compares three gardens on page 93 (Q4): Garden 1 (4×5 rectangle, perimeter 18), Garden 2 (U-shape, perimeter 22), and Garden 3 (stepped, perimeter 20). Answer: (i) Which garden needs the fewest bricks for its boundary? (ii) How many units of boundary does Garden 2 have? (iii) What is the difference in perimeter between Garden 2 and Garden 1?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Garden 1 (18 units). (ii) 22 units. (iii) 22 − 18 = 4 units.',
                'options' => [
                    ['(i) Garden 1, (ii) 22 units, (iii) 4 units', true],
                    ['(i) Garden 2, (ii) 18 units, (iii) 2 units', false],
                    ['(i) Garden 3, (ii) 20 units, (iii) 4 units', false],
                    ['(i) Garden 1, (ii) 22 units, (iii) 6 units', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Measuring Length, Board Set-4', $questions);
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
