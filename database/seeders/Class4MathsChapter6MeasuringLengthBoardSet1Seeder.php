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

class Class4MathsChapter6MeasuringLengthBoardSet1Seeder extends Seeder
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
                'name' => 'Q1. In the "School Health Programme" picture (page 80), which two measurements are the students taking?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The students are measuring Height and Weight.',
                'options' => [
                    ['Height and Weight', true],
                    ['Depth and Breadth', false],
                    ['Temperature and Depth', false],
                    ['Only Breadth', false],
                ],
            ],
            [
                'name' => 'Q2. Which of the following statements about your classroom is INCORRECT?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A classroom door is about 2 metres tall, so saying it is "less than a metre" is incorrect.',
                'options' => [
                    ['The height of the classroom door is less than a metre', true],
                    ['The length of a Grade 4 child\'s arm is less than a metre', false],
                    ['The height of most Grade 4 students is more than a metre', false],
                    ['The breadth of the blackboard is more than a metre', false],
                ],
            ],
            [
                'name' => 'Q3. How many quarter-metre (1/4 m) ropes joined end-to-end make 1 metre (1 m)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/4 m + 1/4 m + 1/4 m + 1/4 m = 1 m (4 pieces).',
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['3', false],
                    ['8', false],
                ],
            ],
            [
                'name' => 'Q4. How many quarter-metre (1/4 m) ropes make half a metre (1/2 m)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/4 m + 1/4 m = 1/2 m (2 pieces).',
                'options' => [
                    ['2', true],
                    ['4', false],
                    ['1', false],
                    ['3', false],
                ],
            ],
            [
                'name' => 'Q5. On page 83, two identical buses placed end-to-end equal the length of one blue whale (about 30 m). What is the length of ONE bus?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '30 m ÷ 2 = 15 metres.',
                'options' => [
                    ['15 metres', true],
                    ['30 metres', false],
                    ['10 metres', false],
                    ['6 metres', false],
                ],
            ],
            [
                'name' => 'Q6. Six cricket bats placed end-to-end equal the length of one crocodile (about 6 m). What is the length of ONE cricket bat?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6 m ÷ 6 = 1 metre.',
                'options' => [
                    ['1 metre', true],
                    ['6 metres', false],
                    ['2 metres', false],
                    ['3 metres', false],
                ],
            ],
            [
                'name' => 'Q7. How many crocodiles (each 6 m long) equal the length of one blue whale (30 m)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '30 ÷ 6 = 5 crocodiles.',
                'options' => [
                    ['5', true],
                    ['4', false],
                    ['6', false],
                    ['10', false],
                ],
            ],
            [
                'name' => 'Q8. How many centimetres (cm) are in 1 metre (m)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 metre = 100 centimetres.',
                'options' => [
                    ['100 cm', true],
                    ['10 cm', false],
                    ['50 cm', false],
                    ['1000 cm', false],
                ],
            ],
            [
                'name' => 'Q9. How many centimetres are equal to 1/2 m and 1/4 m respectively?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/2 m = 50 cm and 1/4 m = 25 cm.',
                'options' => [
                    ['50 cm and 25 cm', true],
                    ['25 cm and 50 cm', false],
                    ['50 cm and 75 cm', false],
                    ['10 cm and 5 cm', false],
                ],
            ],
            [
                'name' => 'Q10. On page 88, Ashwin measures a blue card with a broken scale starting at 8 cm and ending at 14 cm. What is the length of the card?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '14 − 8 = 6 cm.',
                'options' => [
                    ['6 cm', true],
                    ['14 cm', false],
                    ['8 cm', false],
                    ['22 cm', false],
                ],
            ],
            [
                'name' => 'Q11. On page 89 (Q8), what centimetre value corresponds to 3/4 m on the number line?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3/4 of 100 cm = 75 cm.',
                'options' => [
                    ['75 cm', true],
                    ['25 cm', false],
                    ['50 cm', false],
                    ['80 cm', false],
                ],
            ],
            [
                'name' => 'Q12. A board is 2 metres long. How many 20 cm border stickers are needed to cover its full length (page 89 Q9)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 m = 200 cm; 200 ÷ 20 = 10 stickers.',
                'options' => [
                    ['10 stickers', true],
                    ['5 stickers', false],
                    ['20 stickers', false],
                    ['12 stickers', false],
                ],
            ],
            [
                'name' => 'Q13. Ramu reads his height as 120 cm and Shamu reads it as 1 m 20 cm. Who is correct?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both are correct because 1 m 20 cm = 100 cm + 20 cm = 120 cm.',
                'options' => [
                    ['Both are correct', true],
                    ['Only Ramu is correct', false],
                    ['Only Shamu is correct', false],
                    ['Neither is correct', false],
                ],
            ],
            [
                'name' => 'Q14. Convert 4 m 60 cm into centimetres:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '400 cm + 60 cm = 460 cm.',
                'options' => [
                    ['460 cm', true],
                    ['406 cm', false],
                    ['46 cm', false],
                    ['100 cm', false],
                ],
            ],
            [
                'name' => 'Q15. Convert 550 cm into metres and centimetres:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '550 cm = 500 cm + 50 cm = 5 m 50 cm.',
                'options' => [
                    ['5 m 50 cm', true],
                    ['55 m', false],
                    ['5 m 5 cm', false],
                    ['50 m 5 cm', false],
                ],
            ],
            [
                'name' => 'Q16. The length of the boundary of a closed object or shape is called its:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'As defined on page 91, the length of the boundary of an object or shape is called perimeter.',
                'options' => [
                    ['Perimeter', true],
                    ['Weight', false],
                    ['Temperature', false],
                    ['Depth', false],
                ],
            ],
            [
                'name' => 'Q17. On a 1 cm dot grid (page 92), what is the perimeter of a 2 cm × 2 cm square?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 + 2 + 2 + 2 = 8 cm.',
                'options' => [
                    ['8 cm', true],
                    ['4 cm', false],
                    ['6 cm', false],
                    ['10 cm', false],
                ],
            ],
            [
                'name' => 'Q18. On page 93 (Q3), what is the perimeter of rectangle B (2 cm wide by 3 cm tall)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 + 3 + 2 + 3 = 10 cm.',
                'options' => [
                    ['10 cm', true],
                    ['6 cm', false],
                    ['12 cm', false],
                    ['8 cm', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 120 cm and 1 m 20 cm represent the exact same height. Reason (R): 1 metre equals 100 centimetres, so 1 m 20 cm = 100 cm + 20 cm = 120 cm.',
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
                'name' => 'Q20. Assertion (A): An ant is usually more than 10 cm long. Reason (R): Small items like an ant or a grain of wheat are less than 1 cm long.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Assertion A is false (an ant is less than 1 cm long), while Reason R is true.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', false],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', true],
                ],
            ],

            // Section B: VSA (Q21–Q25)
            [
                'name' => 'Q21. Name four words from page 80 that all refer to length measurement.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Height, width, depth, and breadth (also tall, wide, short, long).',
                'options' => [
                    ['Height, width, depth, breadth', true],
                    ['Weight, temperature, mass, time', false],
                    ['Litre, kilogram, second, degree', false],
                    ['Only weight and temperature', false],
                ],
            ],
            [
                'name' => 'Q22. Fill in the blanks: (a) 1/2 m = ___ cm, (b) 3/4 m = ___ cm.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 50 cm, (b) 75 cm.',
                'options' => [
                    ['(a) 50 cm, (b) 75 cm', true],
                    ['(a) 25 cm, (b) 50 cm', false],
                    ['(a) 50 cm, (b) 25 cm', false],
                    ['(a) 100 cm, (b) 75 cm', false],
                ],
            ],
            [
                'name' => 'Q23. Ashwin measures a holly-patterned card on a broken scale from 11 cm to 16 cm (page 88). Find the length of the card.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '16 − 11 = 5 cm.',
                'options' => [
                    ['5 cm', true],
                    ['16 cm', false],
                    ['11 cm', false],
                    ['6 cm', false],
                ],
            ],
            [
                'name' => 'Q24. Fill in the blanks for the depths of wells (page 90): (a) ___ m = 400 cm, (b) 6 m = ___ cm.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 4 m = 400 cm; (b) 6 m = 600 cm.',
                'options' => [
                    ['(a) 4 m, (b) 600 cm', true],
                    ['(a) 40 m, (b) 60 cm', false],
                    ['(a) 4 m, (b) 60 cm', false],
                    ['(a) 400 m, (b) 6000 cm', false],
                ],
            ],
            [
                'name' => 'Q25. Define "perimeter" in one sentence.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Perimeter is the length of the boundary of a closed object or shape.',
                'options' => [
                    ['The length of the boundary of a closed object or shape', true],
                    ['The weight of an object', false],
                    ['The height of a person only', false],
                    ['The number of squares inside a cube', false],
                ],
            ],

            // Section C: SA (Q26–Q31)
            [
                'name' => 'Q26. Answer based on page 83 ("Guess the Length"): (a) How many buses (15 m each) equal two blue whales (30 m each)? (b) How many cricket bats (1 m each) measure one whale (30 m)? (c) Two ostriches (3 m each) standing one above another equal the length of which animal?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 60 ÷ 15 = 4 buses. (b) 30 cricket bats. (c) 3 + 3 = 6 m, equal to the length of one crocodile (6 m).',
                'options' => [
                    ['(a) 4 buses, (b) 30 cricket bats, (c) One crocodile (6 m)', true],
                    ['(a) 2 buses, (b) 15 cricket bats, (c) One blue whale', false],
                    ['(a) 6 buses, (b) 60 cricket bats, (c) One giraffe', false],
                    ['(a) 4 buses, (b) 6 cricket bats, (c) One bus', false],
                ],
            ],
            [
                'name' => 'Q27. Explain how Ashwin can measure lengths accurately using a broken scale (like 8 cm to 14 cm and 11 cm to 16 cm on page 88).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Align one end of the object with a clear centimetre mark (e.g., 8 cm or 11 cm), read the mark at the other end (14 cm or 16 cm), and subtract the starting reading from the ending reading: 14 − 8 = 6 cm and 16 − 11 = 5 cm.',
                'options' => [
                    ['Subtract the starting mark from the ending mark: 14 − 8 = 6 cm and 16 − 11 = 5 cm', true],
                    ['Read only the ending mark (14 cm and 16 cm)', false],
                    ['Add the two readings together (8 + 14 = 22 cm)', false],
                    ['A broken scale cannot measure any length', false],
                ],
            ],
            [
                'name' => 'Q28. Match the equivalent well depths (page 90): 1 m 40 cm, 4 m 60 cm, 2 m 30 cm, 5 m 50 cm.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '1 m 40 cm = 140 cm; 4 m 60 cm = 460 cm; 2 m 30 cm = 230 cm; 5 m 50 cm = 550 cm.',
                'options' => [
                    ['1 m 40 cm = 140 cm, 4 m 60 cm = 460 cm, 2 m 30 cm = 230 cm, 5 m 50 cm = 550 cm', true],
                    ['1 m 40 cm = 410 cm, 4 m 60 cm = 640 cm', false],
                    ['1 m 40 cm = 1400 cm, 2 m 30 cm = 2300 cm', false],
                    ['5 m 50 cm = 505 cm', false],
                ],
            ],
            [
                'name' => 'Q29. Sort these items from page 86 into "Less than 1 cm", "Equal to 1 cm", and "More than 1 cm": a grain of wheat, an ant, a fingernail width, an eraser.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Less than 1 cm: grain of wheat, ant; Equal to (about) 1 cm: fingernail width; More than 1 cm: eraser.',
                'options' => [
                    ['Less than 1 cm: grain of wheat, ant; About 1 cm: fingernail; More than 1 cm: eraser', true],
                    ['More than 1 cm: ant, grain of wheat; Less than 1 cm: eraser', false],
                    ['All four items are equal to 1 cm', false],
                    ['All four items are more than 10 cm', false],
                ],
            ],
            [
                'name' => 'Q30. Find the perimeter of a 4 cm × 1 cm rectangle and a 2 cm × 2 cm square on a 1 cm dot grid (page 92), and state which is shorter.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '4×1 rectangle: 4 + 1 + 4 + 1 = 10 cm. 2×2 square: 2 + 2 + 2 + 2 = 8 cm. The square\'s perimeter (8 cm) is shorter.',
                'options' => [
                    ['Rectangle = 10 cm, Square = 8 cm; Square is shorter', true],
                    ['Rectangle = 5 cm, Square = 4 cm; Square is shorter', false],
                    ['Rectangle = 8 cm, Square = 10 cm; Rectangle is shorter', false],
                    ['Both have perimeter 10 cm', false],
                ],
            ],
            [
                'name' => 'Q31. On page 93 (Q3), find the perimeters of shapes A, B, and C on the 1 cm dot grid, and state which two have the same perimeter.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'A = 12 cm, B = 10 cm, C = 12 cm. Shapes A and C have the same perimeter (12 cm).',
                'options' => [
                    ['A = 12 cm, B = 10 cm, C = 12 cm; A and C have the same perimeter', true],
                    ['A = 10 cm, B = 10 cm, C = 14 cm; A and B have the same perimeter', false],
                    ['A = 14 cm, B = 12 cm, C = 12 cm; B and C have the same perimeter', false],
                    ['All three have perimeter 12 cm', false],
                ],
            ],

            // Section D: LA (Q32–Q35)
            [
                'name' => 'Q32. Explain how 1 m, 1/2 m, and 1/4 m ropes are related, convert 1 m, 1/2 m, 1/4 m, 3/4 m, and 2 m into centimetres, and show how Sonu covers a 2 m board with 20 cm stickers.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '1 m = 1/2 m + 1/2 m = four 1/4 m pieces. In cm: 1 m = 100 cm, 1/2 m = 50 cm, 1/4 m = 25 cm, 3/4 m = 75 cm, 2 m = 200 cm. Stickers needed: 200 ÷ 20 = 10 stickers.',
                'options' => [
                    ['1 m=100 cm, 1/2 m=50 cm, 1/4 m=25 cm, 3/4 m=75 cm, 2 m=200 cm; 200 ÷ 20 = 10 stickers', true],
                    ['1 m=10 cm, 1/2 m=5 cm; 200 ÷ 20 = 20 stickers', false],
                    ['3/4 m = 60 cm; 2 m = 200 cm; 5 stickers', false],
                    ['1/4 m = 40 cm; 1/2 m = 50 cm', false],
                ],
            ],
            [
                'name' => 'Q33. Find the perimeters of all 6 shapes (A, B, C, D, E, F) in Question 3 on page 93, and group the shapes that have equal perimeters.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'A = 12 cm, B = 10 cm, C = 12 cm, D = 14 cm, E = 14 cm, F = 12 cm. Equal groups: {A, C, F} all have 12 cm; {D, E} both have 14 cm.',
                'options' => [
                    ['A=12, B=10, C=12, D=14, E=14, F=12; Equal: {A, C, F} = 12 cm and {D, E} = 14 cm', true],
                    ['A=10, B=10, C=12, D=12, E=14, F=14', false],
                    ['All six shapes have perimeter 12 cm', false],
                    ['B=12, D=10, E=12, F=14', false],
                ],
            ],
            [
                'name' => 'Q34. Describe how to draw three DIFFERENT shapes on a 1 cm dot grid each having a perimeter of 20 cm (page 94 Q6), giving the side lengths of each shape.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Shape 1: 5 cm × 5 cm square (5+5+5+5 = 20 cm). Shape 2: 6 cm × 4 cm rectangle (6+4+6+4 = 20 cm). Shape 3: 7 cm × 3 cm rectangle (7+3+7+3 = 20 cm) or 8 cm × 2 cm rectangle (8+2+8+2 = 20 cm).',
                'options' => [
                    ['5×5 square, 6×4 rectangle, and 7×3 rectangle (or 8×2 rectangle) — each has perimeter 20 cm', true],
                    ['4×5 rectangle (18 cm), 5×4 rectangle (18 cm), 3×3 square (12 cm)', false],
                    ['10×10 square, 20×1 rectangle, 5×4 rectangle', false],
                    ['Only 1 shape can have perimeter 20 cm', false],
                ],
            ],
            [
                'name' => 'Q35. Solve all 5 "Guess the Length" questions from page 83: (1) Length of 1 bus and 1 cricket bat, (2) Buses for 2 blue whales, (3) Cricket bats for 1 whale, (4) Height of 2 ostriches stacked, (5) Crocodiles for 1 whale.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(1) 1 bus = 15 m, 1 cricket bat = 1 m. (2) 4 buses. (3) 30 cricket bats. (4) 6 m (1 crocodile\'s length). (5) 5 crocodiles.',
                'options' => [
                    ['(1) 15 m, 1 m; (2) 4 buses; (3) 30 bats; (4) 6 m (1 crocodile); (5) 5 crocodiles', true],
                    ['(1) 30 m, 6 m; (2) 2 buses; (3) 6 bats; (4) 3 m; (5) 10 crocodiles', false],
                    ['(1) 15 m, 2 m; (2) 4 buses; (3) 15 bats; (4) 8 m; (5) 6 crocodiles', false],
                    ['(1) 10 m, 1 m; (2) 6 buses; (3) 30 bats; (4) 6 m; (5) 5 crocodiles', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Village Well Depths): The Village Sarpanch gets well depths measured by two teams (page 90): Well A = 2 m, Well B = 1 m 40 cm, Well C = 2 m 30 cm, Well D = 5 m 50 cm. Answer: (i) Write Well A\'s depth in cm. (ii) Write Well B\'s depth in cm. (iii) Which well is deepest, and what is its depth in cm?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 200 cm. (ii) 140 cm. (iii) Well D (550 cm).',
                'options' => [
                    ['(i) 200 cm, (ii) 140 cm, (iii) Well D (550 cm)', true],
                    ['(i) 20 cm, (ii) 14 cm, (iii) Well C (230 cm)', false],
                    ['(i) 200 cm, (ii) 410 cm, (iii) Well D (505 cm)', false],
                    ['(i) 2000 cm, (ii) 140 cm, (iii) Well B (140 cm)', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Classroom Height Check): Ramu measures 120 cm and Shamu reads it as 1 m 20 cm. Meanwhile, Pinki draws a bar showing 100 cm + 20 cm = 1 m + 20 cm (page 89). Answer: (i) Is Ramu\'s height more than 1 metre? (ii) By how many cm is 120 cm more than 1 metre? (iii) If another student is 1 m 35 cm tall, what is their height in cm?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Yes (120 cm > 100 cm). (ii) 20 cm. (iii) 135 cm.',
                'options' => [
                    ['(i) Yes, (ii) 20 cm, (iii) 135 cm', true],
                    ['(i) No, (ii) 20 cm, (iii) 135 cm', false],
                    ['(i) Yes, (ii) 120 cm, (iii) 1035 cm', false],
                    ['(i) Yes, (ii) 80 cm, (iii) 45 cm', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Dot Grid Perimeters): On page 92 (Q2), Bhola finds perimeters of shapes on a 1 cm dot grid: Shape 1 = 10 cm, Shape 2 (4×1 rectangle) = 10 cm, Shape 3 (2×2 square) = 8 cm, Shape 5 (stepped shape) = 16 cm. Answer: (i) Which two shapes have the same perimeter? (ii) Which shape has the shortest perimeter? (iii) What is the difference between the longest (16 cm) and shortest (8 cm) perimeters?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Shape 1 and Shape 2 (both 10 cm). (ii) Shape 3 (8 cm). (iii) 16 − 8 = 8 cm.',
                'options' => [
                    ['(i) Shape 1 & Shape 2, (ii) Shape 3 (8 cm), (iii) 8 cm', true],
                    ['(i) Shape 2 & Shape 3, (ii) Shape 1 (10 cm), (iii) 6 cm', false],
                    ['(i) Shape 1 & Shape 5, (ii) Shape 3 (8 cm), (iii) 10 cm', false],
                    ['(i) Shape 1 & Shape 2, (ii) Shape 5 (16 cm), (iii) 8 cm', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Measuring Length, Board Set-1', $questions);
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
