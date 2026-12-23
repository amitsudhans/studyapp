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

class Class4MathsChapter6MeasuringLengthBoardSet5Seeder extends Seeder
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
                'name' => 'Q1. Which of these measurements is NOT shown in the School Health Programme picture (page 80)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Depth is not being measured in the School Health Programme picture (only height and weight are shown).',
                'options' => [
                    ['Depth', true],
                    ['Height', false],
                    ['Weight', false],
                    ['None — both height and weight are shown', false],
                ],
            ],
            [
                'name' => 'Q2. What is 1/4 m + 1/4 m + 1/4 m equal to in centimetres?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3/4 m = 75 cm.',
                'options' => [
                    ['75 cm', true],
                    ['50 cm', false],
                    ['25 cm', false],
                    ['100 cm', false],
                ],
            ],
            [
                'name' => 'Q3. How many 1/4 m ropes are needed to make 2 metres?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 quarters = 1 m, so 8 quarters = 2 m.',
                'options' => [
                    ['8', true],
                    ['4', false],
                    ['2', false],
                    ['10', false],
                ],
            ],
            [
                'name' => 'Q4. On page 83, if 1 bus is 15 m long and 1 crocodile is 6 m long, how much longer is 1 bus than 1 crocodile?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '15 − 6 = 9 m.',
                'options' => [
                    ['9 m', true],
                    ['21 m', false],
                    ['6 m', false],
                    ['10 m', false],
                ],
            ],
            [
                'name' => 'Q5. On page 83, two blue whales placed head-to-tail are about how many metres long?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '30 + 30 = 60 metres.',
                'options' => [
                    ['60 m', true],
                    ['30 m', false],
                    ['45 m', false],
                    ['15 m', false],
                ],
            ],
            [
                'name' => 'Q6. How many equal 1 cm parts are on a 1-metre scale?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '100 equal parts of 1 cm.',
                'options' => [
                    ['100', true],
                    ['10', false],
                    ['50', false],
                    ['1000', false],
                ],
            ],
            [
                'name' => 'Q7. Which item on page 86 is approximately EQUAL to 1 cm in width?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A fingernail is about 1 cm wide.',
                'options' => [
                    ['A fingernail', true],
                    ['A classroom door', false],
                    ['A blackboard', false],
                    ['A bus', false],
                ],
            ],
            [
                'name' => 'Q8. On a broken scale, a pencil starts at 7 cm and ends at 19 cm. How long is the pencil?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '19 − 7 = 12 cm.',
                'options' => [
                    ['12 cm', true],
                    ['19 cm', false],
                    ['7 cm', false],
                    ['26 cm', false],
                ],
            ],
            [
                'name' => 'Q9. Which centimetre value equals 1/2 m?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/2 m = 50 cm.',
                'options' => [
                    ['50 cm', true],
                    ['25 cm', false],
                    ['75 cm', false],
                    ['100 cm', false],
                ],
            ],
            [
                'name' => 'Q10. Convert 5 m 50 cm into centimetres:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '500 + 50 = 550 cm.',
                'options' => [
                    ['550 cm', true],
                    ['505 cm', false],
                    ['55 cm', false],
                    ['5500 cm', false],
                ],
            ],
            [
                'name' => 'Q11. Convert 230 cm into metres and centimetres:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '230 cm = 2 m 30 cm.',
                'options' => [
                    ['2 m 30 cm', true],
                    ['23 m', false],
                    ['2 m 3 cm', false],
                    ['3 m 20 cm', false],
                ],
            ],
            [
                'name' => 'Q12. How many 20 cm stickers are needed to cover a 2 m (200 cm) board?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '200 ÷ 20 = 10 stickers.',
                'options' => [
                    ['10', true],
                    ['5', false],
                    ['20', false],
                    ['8', false],
                ],
            ],
            [
                'name' => 'Q13. Which is LONGER: 1 m 40 cm or 135 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 m 40 cm = 140 cm, which is longer than 135 cm.',
                'options' => [
                    ['1 m 40 cm (140 cm)', true],
                    ['135 cm', false],
                    ['Both are equal', false],
                    ['Cannot compare', false],
                ],
            ],
            [
                'name' => 'Q14. What is the perimeter of a rectangle with length 6 cm and breadth 4 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6 + 4 + 6 + 4 = 20 cm.',
                'options' => [
                    ['20 cm', true],
                    ['10 cm', false],
                    ['24 cm', false],
                    ['16 cm', false],
                ],
            ],
            [
                'name' => 'Q15. On page 93 (Q3), which three shapes have the SAME perimeter of 12 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Shapes A, C, and F all have perimeter 12 cm.',
                'options' => [
                    ['A, C, and F', true],
                    ['B, D, and E', false],
                    ['A, B, and D', false],
                    ['C, D, and E', false],
                ],
            ],
            [
                'name' => 'Q16. On page 93 (Q3), which two shapes have the SAME perimeter of 14 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Shapes D and E both have perimeter 14 cm.',
                'options' => [
                    ['D and E', true],
                    ['A and C', false],
                    ['B and F', false],
                    ['A and B', false],
                ],
            ],
            [
                'name' => 'Q17. On page 92 (Q2), what is the perimeter of the 2 cm × 2 cm square?',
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
                'name' => 'Q18. If Bhola places bricks along all 4 edges of a rectangular garden, the total length of the brick boundary is called:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The total length of the boundary is called the perimeter.',
                'options' => [
                    ['Perimeter', true],
                    ['Depth', false],
                    ['Weight', false],
                    ['Temperature', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 1 m 40 cm and 140 cm are the same length. Reason (R): 1 metre = 100 centimetres, so 100 cm + 40 cm = 140 cm.',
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
                'name' => 'Q20. Assertion (A): A classroom door is less than 1 metre tall. Reason (R): Most classroom doors are around 2 metres (200 cm) tall, which is more than 1 metre.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Assertion A is false (a door is more than 1 metre tall), while Reason R is true.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', false],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', true],
                ],
            ],

            // Section B: VSA (Q21–Q25)
            [
                'name' => 'Q21. Fill in the blanks: (a) 1 m = ___ cm, (b) 1/2 m = ___ cm, (c) 1/4 m = ___ cm.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 100 cm, (b) 50 cm, (c) 25 cm.',
                'options' => [
                    ['(a) 100 cm, (b) 50 cm, (c) 25 cm', true],
                    ['(a) 100 cm, (b) 25 cm, (c) 50 cm', false],
                    ['(a) 10 cm, (b) 5 cm, (c) 2 cm', false],
                    ['(a) 1000 cm, (b) 500 cm, (c) 250 cm', false],
                ],
            ],
            [
                'name' => 'Q22. Convert: (a) 6 m into cm, (b) 400 cm into m.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 600 cm, (b) 4 m.',
                'options' => [
                    ['(a) 600 cm, (b) 4 m', true],
                    ['(a) 60 cm, (b) 40 m', false],
                    ['(a) 600 cm, (b) 40 m', false],
                    ['(a) 6000 cm, (b) 4 m', false],
                ],
            ],
            [
                'name' => 'Q23. Using Ashwin\'s broken scale method (page 88), find the length of a ribbon placed from 8 cm to 14 cm.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '14 − 8 = 6 cm.',
                'options' => [
                    ['6 cm', true],
                    ['14 cm', false],
                    ['8 cm', false],
                    ['22 cm', false],
                ],
            ],
            [
                'name' => 'Q24. Find the perimeter of a 2 cm × 3 cm rectangle.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2 + 3 + 2 + 3 = 10 cm.',
                'options' => [
                    ['10 cm', true],
                    ['5 cm', false],
                    ['6 cm', false],
                    ['12 cm', false],
                ],
            ],
            [
                'name' => 'Q25. How many 20 cm stickers are needed to cover a 2 m long board?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '200 ÷ 20 = 10 stickers.',
                'options' => [
                    ['10 stickers', true],
                    ['5 stickers', false],
                    ['20 stickers', false],
                    ['40 stickers', false],
                ],
            ],

            // Section C: SA (Q26–Q31)
            [
                'name' => 'Q26. On page 83, a blue whale is 30 m long, a bus is 15 m long, a crocodile is 6 m long, and a cricket bat is 1 m long. Find: (a) how many buses equal 2 whales, (b) how many bats equal 1 whale, and (c) how many crocodiles equal 1 whale.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 4 buses, (b) 30 cricket bats, (c) 5 crocodiles.',
                'options' => [
                    ['(a) 4 buses, (b) 30 bats, (c) 5 crocodiles', true],
                    ['(a) 2 buses, (b) 15 bats, (c) 6 crocodiles', false],
                    ['(a) 4 buses, (b) 6 bats, (c) 10 crocodiles', false],
                    ['(a) 6 buses, (b) 30 bats, (c) 4 crocodiles', false],
                ],
            ],
            [
                'name' => 'Q27. Match the well depths (page 90): 1 m 40 cm, 4 m 60 cm, 2 m 30 cm, 5 m 50 cm with 550 cm, 140 cm, 460 cm, 230 cm.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '1 m 40 cm = 140 cm; 4 m 60 cm = 460 cm; 2 m 30 cm = 230 cm; 5 m 50 cm = 550 cm.',
                'options' => [
                    ['1 m 40 cm → 140 cm; 4 m 60 cm → 460 cm; 2 m 30 cm → 230 cm; 5 m 50 cm → 550 cm', true],
                    ['1 m 40 cm → 460 cm; 4 m 60 cm → 140 cm', false],
                    ['2 m 30 cm → 550 cm; 5 m 50 cm → 230 cm', false],
                    ['None of them match', false],
                ],
            ],
            [
                'name' => 'Q28. Explain why Pinki says both Ramu (120 cm) and Shamu (1 m 20 cm) are correct on page 89, and convert 1 m 75 cm into centimetres.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Since 1 m = 100 cm, 1 m 20 cm = 100 + 20 = 120 cm, so both readings show the same height. 1 m 75 cm = 175 cm.',
                'options' => [
                    ['1 m = 100 cm so 1 m 20 cm = 120 cm; 1 m 75 cm = 175 cm', true],
                    ['Only 120 cm is right; 1 m 75 cm = 1075 cm', false],
                    ['1 m 20 cm = 1200 cm; 1 m 75 cm = 1750 cm', false],
                    ['1 m = 10 cm', false],
                ],
            ],
            [
                'name' => 'Q29. Find the perimeters of shapes A, B, C, D, E, and F on page 93 (Q3) and list which shapes have perimeter 12 cm.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'A=12 cm, B=10 cm, C=12 cm, D=14 cm, E=14 cm, F=12 cm. Shapes with 12 cm: A, C, and F.',
                'options' => [
                    ['A=12, B=10, C=12, D=14, E=14, F=12; 12 cm shapes: A, C, F', true],
                    ['A=10, B=12, C=14, D=12, E=14, F=10; 12 cm shapes: B, D', false],
                    ['All shapes have perimeter 12 cm', false],
                    ['12 cm shapes: D and E only', false],
                ],
            ],
            [
                'name' => 'Q30. Look at page 92 (Q2). Find the perimeter of the 4×1 rectangle, the 2×2 square, and the stepped 16 cm shape, and state which has the longest and shortest boundary.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '4×1 rectangle = 10 cm; 2×2 square = 8 cm; stepped shape = 16 cm. Longest: stepped shape (16 cm); Shortest: 2×2 square (8 cm).',
                'options' => [
                    ['10 cm, 8 cm, 16 cm; Longest: 16 cm stepped shape; Shortest: 8 cm square', true],
                    ['5 cm, 4 cm, 16 cm; Shortest: 5 cm rectangle', false],
                    ['10 cm, 8 cm, 14 cm', false],
                    ['Longest: 10 cm rectangle; Shortest: 8 cm square', false],
                ],
            ],
            [
                'name' => 'Q31. Why is it important to write the unit (cm or m) next to a length measurement? Give an example from the chapter.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Writing the unit tells us the actual size: 1 m (100 cm) is 100 times longer than 1 cm! For example, an ant is less than 1 cm, while a cricket bat is 1 m.',
                'options' => [
                    ['The unit shows the actual scale (1 m = 100 cm): e.g., an ant is < 1 cm while a cricket bat is 1 m', true],
                    ['Units do not matter because 1 cm and 1 m are the same', false],
                    ['Only 1 cm exists in length measurement', false],
                    ['Metre is smaller than centimetre', false],
                ],
            ],

            // Section D: LA (Q32–Q35)
            [
                'name' => 'Q32. Explain how 1 m, 1/2 m, and 1/4 m ropes work (page 81), write their lengths in cm (along with 3/4 m), and fill in the number line blanks from page 89 (Q8): 25 cm = __ m, __ cm = 1/2 m, __ cm = 3/4 m.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '1 m = 1/2 m + 1/2 m = four 1/4 m pieces; 1/2 m = two 1/4 m pieces. In cm: 1 m = 100 cm, 1/2 m = 50 cm, 1/4 m = 25 cm, 3/4 m = 75 cm. Number line: 25 cm = 1/4 m, 50 cm = 1/2 m, 75 cm = 3/4 m.',
                'options' => [
                    ['1 m=100 cm, 1/2 m=50 cm, 1/4 m=25 cm, 3/4 m=75 cm; Number line: 1/4 m, 50 cm, 75 cm', true],
                    ['1 m=10 cm, 1/2 m=5 cm; Number line: 1/2 m, 40 cm, 80 cm', false],
                    ['1/4 m = 20 cm, 3/4 m = 60 cm', false],
                    ['Number line: 1/8 m, 50 cm, 70 cm', false],
                ],
            ],
            [
                'name' => 'Q33. Solve all conversions on page 90 (Well depths) and answer: (a) Which well is deepest among 2 m, 1 m 40 cm, 4 m 60 cm, 2 m 30 cm, 5 m 50 cm, and 8 m? (b) Which well is shallowest?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'In cm: 200, 140, 460, 230, 550, 800 cm. Deepest: 8 m (800 cm). Shallowest: 1 m 40 cm (140 cm).',
                'options' => [
                    ['200, 140, 460, 230, 550, 800 cm; Deepest: 8 m (800 cm); Shallowest: 1 m 40 cm (140 cm)', true],
                    ['Deepest: 5 m 50 cm; Shallowest: 2 m', false],
                    ['Deepest: 4 m 60 cm; Shallowest: 2 m 30 cm', false],
                    ['1 m 40 cm = 104 cm', false],
                ],
            ],
            [
                'name' => 'Q34. Explain how to measure objects using a broken scale (page 88), find the lengths of the two cards (8–14 cm and 11–16 cm), and also explain how to estimate length using handspans before checking with a cm scale.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Place one end on a clear cm mark and subtract start from end: 14 − 8 = 6 cm and 16 − 11 = 5 cm. Measure your own handspan in cm first, count how many handspans fit along an object (like a textbook or desk) to estimate, then verify accurately with a cm scale.',
                'options' => [
                    ['Subtract start from end (14−8=6 cm, 16−11=5 cm); multiply handspans by your handspan length in cm to estimate, then verify with a scale', true],
                    ['Add start and end marks on a broken scale', false],
                    ['Never use a scale to verify handspan estimates', false],
                    ['Card 1 is 14 cm and Card 2 is 16 cm', false],
                ],
            ],
            [
                'name' => 'Q35. Define perimeter (page 91), find the perimeters of all 6 shapes in Q3 (page 93), and give 3 different shapes with a perimeter of 20 cm (page 94 Q6).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Perimeter = length of boundary. Q3: A=12, B=10, C=12, D=14, E=14, F=12 cm. Three shapes of perimeter 20 cm: 5×5 square, 6×4 rectangle, 7×3 rectangle (or 8×2 rectangle).',
                'options' => [
                    ['Perimeter = boundary length; A=12, B=10, C=12, D=14, E=14, F=12 cm; 20 cm shapes: 5×5, 6×4, 7×3', true],
                    ['Perimeter = inside area; A=10, B=12, C=14', false],
                    ['20 cm shapes: 4×5 rectangle, 3×3 square', false],
                    ['All 6 shapes have perimeter 14 cm', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Long Jump & Footsteps): In a Grade 4 Long Jump activity (page 82), three friends jump: Kabir = 1 m 10 cm, Meera = 95 cm, Ravi = 1 m 35 cm. Answer: (i) Who jumped LESS than 1 m? (ii) Who jumped the longest distance? (iii) How many cm farther did Ravi jump than Kabir?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Meera (95 cm < 100 cm). (ii) Ravi (135 cm). (iii) 135 − 110 = 25 cm.',
                'options' => [
                    ['(i) Meera, (ii) Ravi, (iii) 25 cm', true],
                    ['(i) Kabir, (ii) Ravi, (iii) 35 cm', false],
                    ['(i) Meera, (ii) Kabir, (iii) 15 cm', false],
                    ['(i) None, (ii) Ravi, (iii) 25 cm', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Animal Lengths): On page 83, a blue whale is 30 m, 2 buses equal 1 whale, and 6 cricket bats equal 1 crocodile (6 m). Answer: (i) Length of 1 bus? (ii) Length of 1 crocodile in centimetres? (iii) How many buses equal 2 blue whales?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 15 m. (ii) 6 × 100 = 600 cm. (iii) 4 buses.',
                'options' => [
                    ['(i) 15 m, (ii) 600 cm, (iii) 4 buses', true],
                    ['(i) 30 m, (ii) 60 cm, (iii) 2 buses', false],
                    ['(i) 15 m, (ii) 6000 cm, (iii) 4 buses', false],
                    ['(i) 10 m, (ii) 600 cm, (iii) 6 buses', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Dot Grid Shapes): On page 93 (Q3), shapes D (4×3 rectangle) and E (L-shape) each have a perimeter of 14 cm, while B (2×3 rectangle) has 10 cm. Answer: (i) What is the perimeter of D? (ii) Which two shapes have equal perimeter 14 cm? (iii) How much longer is D\'s perimeter than B\'s?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 14 cm. (ii) D and E. (iii) 14 − 10 = 4 cm.',
                'options' => [
                    ['(i) 14 cm, (ii) D and E, (iii) 4 cm', true],
                    ['(i) 12 cm, (ii) A and C, (iii) 2 cm', false],
                    ['(i) 14 cm, (ii) B and D, (iii) 6 cm', false],
                    ['(i) 10 cm, (ii) D and E, (iii) 4 cm', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Measuring Length, Board Set-5', $questions);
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
