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

class Class4MathsChapter6MeasuringLengthBoardSet3Seeder extends Seeder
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
                'name' => 'Q1. Which tool is used in the "School Health Programme" picture (page 80) to measure a student\'s height?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A vertical measuring scale / height chart (or measuring tape) is used to measure height.',
                'options' => [
                    ['A vertical measuring scale / tape', true],
                    ['A weighing machine', false],
                    ['A thermometer', false],
                    ['A compass', false],
                ],
            ],
            [
                'name' => 'Q2. Which of these is equal to 1/2 m + 1/4 m + 1/4 m?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/2 m + 1/2 m = 1 metre (100 cm).',
                'options' => [
                    ['1 metre (100 cm)', true],
                    ['1/2 metre (50 cm)', false],
                    ['3/4 metre (75 cm)', false],
                    ['2 metres (200 cm)', false],
                ],
            ],
            [
                'name' => 'Q3. How many 1/2 m ropes are needed to make a 5 m line?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 half-metres = 1 m, so 5 × 2 = 10 half-metre ropes.',
                'options' => [
                    ['10', true],
                    ['5', false],
                    ['2', false],
                    ['20', false],
                ],
            ],
            [
                'name' => 'Q4. On page 83, if 1 crocodile is 6 m long, what is the total length of 5 crocodiles placed end-to-end?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5 × 6 = 30 metres (equal to 1 blue whale).',
                'options' => [
                    ['30 m', true],
                    ['11 m', false],
                    ['24 m', false],
                    ['36 m', false],
                ],
            ],
            [
                'name' => 'Q5. On page 83, how tall is the tub in which the giraffe is standing?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The tub is marked as 4 m.',
                'options' => [
                    ['4 m', true],
                    ['3 m', false],
                    ['6 m', false],
                    ['30 m', false],
                ],
            ],
            [
                'name' => 'Q6. Which of these items is usually LESS than 1 cm in length (page 86)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A grain of wheat (or an ant) is less than 1 cm long.',
                'options' => [
                    ['A grain of wheat', true],
                    ['An eraser', false],
                    ['A pencil', false],
                    ['A comb', false],
                ],
            ],
            [
                'name' => 'Q7. On page 85, which of these objects is the SHORTEST when measured with a cm scale?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The eraser is the shortest among eraser, pencil, comb, and tall box.',
                'options' => [
                    ['Eraser', true],
                    ['Pencil', false],
                    ['Comb', false],
                    ['Tall green box', false],
                ],
            ],
            [
                'name' => 'Q8. What is the length of a ribbon measured on a broken scale from 5 cm to 13 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '13 − 5 = 8 cm.',
                'options' => [
                    ['8 cm', true],
                    ['13 cm', false],
                    ['5 cm', false],
                    ['18 cm', false],
                ],
            ],
            [
                'name' => 'Q9. What is 3/4 of a metre in centimetres?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3/4 of 100 cm = 75 cm.',
                'options' => [
                    ['75 cm', true],
                    ['25 cm', false],
                    ['50 cm', false],
                    ['100 cm', false],
                ],
            ],
            [
                'name' => 'Q10. Which of these is equal to 400 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '400 cm = 4 m.',
                'options' => [
                    ['4 m', true],
                    ['40 m', false],
                    ['400 m', false],
                    ['2 m', false],
                ],
            ],
            [
                'name' => 'Q11. Convert 1 m 40 cm into centimetres:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '100 + 40 = 140 cm.',
                'options' => [
                    ['140 cm', true],
                    ['104 cm', false],
                    ['410 cm', false],
                    ['14 cm', false],
                ],
            ],
            [
                'name' => 'Q12. Which height is the TALLEST: 1 m 20 cm, 135 cm, 1 m 5 cm, or 98 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '135 cm is the tallest (120 cm, 135 cm, 105 cm, 98 cm).',
                'options' => [
                    ['135 cm', true],
                    ['1 m 20 cm', false],
                    ['1 m 5 cm', false],
                    ['98 cm', false],
                ],
            ],
            [
                'name' => 'Q13. How many 25 cm pieces fit in 1 metre (100 cm)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '100 ÷ 25 = 4 pieces.',
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['5', false],
                    ['10', false],
                ],
            ],
            [
                'name' => 'Q14. On page 92 (Q2), what is the perimeter of the longest shape (bottom-right stepped shape)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5 + 1 + 1 + 2 + 3 + 2 + 1 + 1 = 16 cm.',
                'options' => [
                    ['16 cm', true],
                    ['10 cm', false],
                    ['8 cm', false],
                    ['14 cm', false],
                ],
            ],
            [
                'name' => 'Q15. On page 93 (Q3), what is the perimeter of shape A?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 + 1 + 1 + 1 + 3 + 2 = 12 cm.',
                'options' => [
                    ['12 cm', true],
                    ['10 cm', false],
                    ['14 cm', false],
                    ['8 cm', false],
                ],
            ],
            [
                'name' => 'Q16. On page 93 (Q3), what is the perimeter of shape F?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 + 3 + 2 + 1 + 1 + 2 = 12 cm.',
                'options' => [
                    ['12 cm', true],
                    ['10 cm', false],
                    ['14 cm', false],
                    ['16 cm', false],
                ],
            ],
            [
                'name' => 'Q17. If a rectangle has length 7 cm and breadth 3 cm, what is its perimeter?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '7 + 3 + 7 + 3 = 20 cm.',
                'options' => [
                    ['20 cm', true],
                    ['10 cm', false],
                    ['21 cm', false],
                    ['14 cm', false],
                ],
            ],
            [
                'name' => 'Q18. On page 87 (Treasure Hunt), each square tile has side length 1 cm. If a route passes along 18 tile-steps, what is its length?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '18 × 1 cm = 18 cm.',
                'options' => [
                    ['18 cm', true],
                    ['9 cm', false],
                    ['36 cm', false],
                    ['18 m', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): A 6 cm × 4 cm rectangle and a 5 cm × 5 cm square have the same perimeter. Reason (R): 6 + 4 + 6 + 4 = 20 cm and 5 + 5 + 5 + 5 = 20 cm.',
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
                'name' => 'Q20. Assertion (A): 4 m 60 cm is equal to 406 cm. Reason (R): 4 m = 400 cm, so 4 m 60 cm = 400 cm + 60 cm = 460 cm.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Assertion A is false (4 m 60 cm = 460 cm, not 406 cm), while Reason R is true.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', false],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', true],
                ],
            ],

            // Section B: VSA (Q21–Q25)
            [
                'name' => 'Q21. How many centimetres are in: (a) 1/4 m, (b) 1/2 m?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 25 cm, (b) 50 cm.',
                'options' => [
                    ['(a) 25 cm, (b) 50 cm', true],
                    ['(a) 50 cm, (b) 25 cm', false],
                    ['(a) 10 cm, (b) 20 cm', false],
                    ['(a) 75 cm, (b) 100 cm', false],
                ],
            ],
            [
                'name' => 'Q22. Write in centimetres: (a) 2 m 30 cm, (b) 5 m 50 cm.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 230 cm, (b) 550 cm.',
                'options' => [
                    ['(a) 230 cm, (b) 550 cm', true],
                    ['(a) 203 cm, (b) 505 cm', false],
                    ['(a) 23 cm, (b) 55 cm', false],
                    ['(a) 320 cm, (b) 550 cm', false],
                ],
            ],
            [
                'name' => 'Q23. If a pencil is placed on a broken scale from 3 cm to 15 cm, what is its length?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '15 − 3 = 12 cm.',
                'options' => [
                    ['12 cm', true],
                    ['15 cm', false],
                    ['18 cm', false],
                    ['3 cm', false],
                ],
            ],
            [
                'name' => 'Q24. Find the perimeter of a square whose each side is 4 cm.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '4 + 4 + 4 + 4 = 16 cm.',
                'options' => [
                    ['16 cm', true],
                    ['8 cm', false],
                    ['12 cm', false],
                    ['20 cm', false],
                ],
            ],
            [
                'name' => 'Q25. On page 83, if 1 bus is 15 m long, what is the total length of 3 buses?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '3 × 15 = 45 metres.',
                'options' => [
                    ['45 m', true],
                    ['30 m', false],
                    ['18 m', false],
                    ['60 m', false],
                ],
            ],

            // Section C: SA (Q26–Q31)
            [
                'name' => 'Q26. Explain how to make lines of 1 m, 5 m, and 10 m on the floor using 1 m, 1/2 m, and 1/4 m ropes.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Use the 1 m rope once for 1 m; lay the 1 m rope end-to-end 5 times for 5 m; lay the 1 m rope end-to-end 10 times for 10 m (or combine two 1/2 m ropes to make each 1 m).',
                'options' => [
                    ['Lay 1 m rope once for 1 m, 5 times end-to-end for 5 m, and 10 times end-to-end for 10 m', true],
                    ['Use 1/4 m rope twice for 5 m', false],
                    ['Guess without using any rope', false],
                    ['Lay 1 m rope 2 times for 10 m', false],
                ],
            ],
            [
                'name' => 'Q27. Convert: (a) 1 m 20 cm to cm; (b) 460 cm to m and cm; (c) 8 m to cm.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 120 cm; (b) 4 m 60 cm; (c) 800 cm.',
                'options' => [
                    ['(a) 120 cm, (b) 4 m 60 cm, (c) 800 cm', true],
                    ['(a) 102 cm, (b) 46 m, (c) 80 cm', false],
                    ['(a) 120 cm, (b) 4 m 6 cm, (c) 8000 cm', false],
                    ['(a) 210 cm, (b) 4 m 60 cm, (c) 800 cm', false],
                ],
            ],
            [
                'name' => 'Q28. Compare the heights of 4 students: 120 cm, 1 m 35 cm, 98 cm, and 1 m 10 cm. Find: (a) tallest child, (b) shortest child, (c) how many are more than 1 m tall.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 1 m 35 cm (135 cm); (b) 98 cm; (c) 3 children (120 cm, 135 cm, 110 cm).',
                'options' => [
                    ['(a) 1 m 35 cm, (b) 98 cm, (c) 3 children', true],
                    ['(a) 120 cm, (b) 1 m 10 cm, (c) 2 children', false],
                    ['(a) 1 m 35 cm, (b) 1 m 10 cm, (c) 4 children', false],
                    ['(a) 98 cm, (b) 120 cm, (c) 1 child', false],
                ],
            ],
            [
                'name' => 'Q29. Find the perimeter of each shape in Question 2 on page 92: Shape 2 (4×1 rectangle), Shape 3 (2×2 square), and Shape 4 (bottom-middle L-step).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Shape 2 = 10 cm, Shape 3 = 8 cm, Shape 4 = 14 cm.',
                'options' => [
                    ['Shape 2 = 10 cm, Shape 3 = 8 cm, Shape 4 = 14 cm', true],
                    ['Shape 2 = 8 cm, Shape 3 = 10 cm, Shape 4 = 16 cm', false],
                    ['Shape 2 = 5 cm, Shape 3 = 4 cm, Shape 4 = 12 cm', false],
                    ['All three have perimeter 10 cm', false],
                ],
            ],
            [
                'name' => 'Q30. Why does a centimetre (cm) scale divide 1 metre into 100 equal parts, and why is it better than handspans for measuring small objects?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Each 1 cm division is a fixed, standard unit (100 cm = 1 m), whereas handspans vary from person to person and are too large for tiny items like erasers or wheat grains.',
                'options' => [
                    ['1 cm is a fixed standard unit (100 cm = 1 m) suitable for small items, whereas handspans differ from person to person', true],
                    ['Handspans are always exact and equal for everyone', false],
                    ['1 metre has 10 cm parts only', false],
                    ['A cm scale cannot measure erasers', false],
                ],
            ],
            [
                'name' => 'Q31. On page 89 (Q9), if Sonu\'s board was 3 metres long instead of 2 metres, how many 20 cm border stickers would be needed?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '3 m = 300 cm; 300 ÷ 20 = 15 stickers.',
                'options' => [
                    ['15 stickers', true],
                    ['10 stickers', false],
                    ['20 stickers', false],
                    ['30 stickers', false],
                ],
            ],

            // Section D: LA (Q32–Q35)
            [
                'name' => 'Q32. Explain the difference between measuring with non-formal units (handspans, footsteps, bricks) and formal units (cm, m with scale/tape), with two examples of each from Chapter 6.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Non-formal units (handspans on p.88, footsteps on p.82, bricks on p.91) give approximate measurements that vary by person or brick size. Formal units (centimetres on a scale, metres on a measuring tape) are standard and give the exact same measurement for everyone.',
                'options' => [
                    ['Non-formal (handspans, footsteps, bricks) are approximate and vary; formal (cm scale, m tape) are standard and accurate', true],
                    ['Non-formal units are more accurate than formal units', false],
                    ['Centimetre and metre are non-formal units', false],
                    ['Every person has the exact same handspan', false],
                ],
            ],
            [
                'name' => 'Q33. Solve all parts of Question 8 and Question 9 on page 89: (a) number line blanks (25 cm = __ m, __ cm = 1/2 m, __ cm = 3/4 m), (b) stickers for a 2 m board at 20 cm each, and (c) Ramu (120 cm) vs Shamu (1 m 20 cm).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 25 cm = 1/4 m, 50 cm = 1/2 m, 75 cm = 3/4 m. (b) 200 ÷ 20 = 10 stickers. (c) Both Ramu and Shamu are correct because 1 m 20 cm = 120 cm.',
                'options' => [
                    ['(a) 1/4 m, 50 cm, 75 cm; (b) 10 stickers; (c) Both are correct (1 m 20 cm = 120 cm)', true],
                    ['(a) 1/2 m, 40 cm, 80 cm; (b) 5 stickers; (c) Only Ramu is correct', false],
                    ['(a) 1/4 m, 50 cm, 75 cm; (b) 20 stickers; (c) Only Shamu is correct', false],
                    ['(a) 1/4 m, 60 cm, 70 cm; (b) 10 stickers', false],
                ],
            ],
            [
                'name' => 'Q34. Calculate the perimeters of all 6 shapes on page 93 (Q3: A, B, C, D, E, F) and compare the three gardens in Q4 (left 4×5 rectangle, middle U-shape, right stepped shape) to explain which has the minimum perimeter.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Q3: A=12 cm, B=10 cm, C=12 cm, D=14 cm, E=14 cm, F=12 cm ({A,C,F}=12, {D,E}=14). Q4: Left 4×5 rectangle has perimeter 18 units, which is less than the U-shape (22) and stepped garden (20), so the leftmost 4×5 garden has the minimum perimeter.',
                'options' => [
                    ['Q3: A=12, B=10, C=12, D=14, E=14, F=12; Q4: Leftmost 4×5 garden (18 units) has minimum perimeter', true],
                    ['Q3: A=10, B=12, C=14, D=14, E=12, F=10; Q4: U-shape has minimum perimeter', false],
                    ['Q4: All three gardens have perimeter 18 units', false],
                    ['Q3: None of the shapes have equal perimeter', false],
                ],
            ],
            [
                'name' => 'Q35. Draw/describe three different shapes with perimeter 20 cm on a 1 cm dot grid (page 94 Q6), including at least one L-shape or stepped shape along with rectangles/squares.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(1) 5×5 square: 5+5+5+5 = 20 cm. (2) 6×4 rectangle: 6+4+6+4 = 20 cm. (3) L-shape made inside a 6×4 bounding box (e.g., sides 6, 4, 3, 2, 3, 2 → 6+4+3+2+3+2 = 20 cm).',
                'options' => [
                    ['5×5 square (20 cm), 6×4 rectangle (20 cm), and L-shape with sides 6, 4, 3, 2, 3, 2 (20 cm)', true],
                    ['4×4 square (16 cm), 3×2 rectangle (10 cm)', false],
                    ['10×10 square (40 cm)', false],
                    ['An L-shape cannot have perimeter 20 cm', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Rope Measurement): Students use three ropes of lengths 1 m, 1/2 m, and 1/4 m for a Long Jump competition (pages 81–82). Answer: (i) If Aarav jumps 1 m + 1/2 m, how many centimetres is that? (ii) If Diya jumps 1 m + 1/4 m, how many centimetres is that? (iii) Who jumped farther, and by how many cm?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 100 + 50 = 150 cm. (ii) 100 + 25 = 125 cm. (iii) Aarav jumped farther by 150 − 125 = 25 cm.',
                'options' => [
                    ['(i) 150 cm, (ii) 125 cm, (iii) Aarav by 25 cm', true],
                    ['(i) 125 cm, (ii) 150 cm, (iii) Diya by 25 cm', false],
                    ['(i) 150 cm, (ii) 125 cm, (iii) Aarav by 50 cm', false],
                    ['(i) 105 cm, (ii) 102 cm, (iii) Aarav by 3 cm', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Toy Car Ramp): Three toy cars roll down a ramp (page 86 Q3): Car 1 goes 1 m 20 cm, Car 2 goes 95 cm, Car 3 goes 145 cm. Answer: (i) Convert Car 1\'s distance to cm. (ii) Which car gets Rank 1 (farthest)? (iii) Which car gets Rank 3 (shortest)?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 120 cm. (ii) Car 3 (145 cm). (iii) Car 2 (95 cm).',
                'options' => [
                    ['(i) 120 cm, (ii) Car 3, (iii) Car 2', true],
                    ['(i) 102 cm, (ii) Car 1, (iii) Car 2', false],
                    ['(i) 120 cm, (ii) Car 2, (iii) Car 1', false],
                    ['(i) 210 cm, (ii) Car 1, (iii) Car 3', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Sarpanch\'s Wells): Four village wells have depths: Well 1 = 2 m, Well 2 = 400 cm, Well 3 = 6 m, Well 4 = 800 cm (page 90). Answer: (i) What is Well 1\'s depth in cm? (ii) What is Well 2\'s depth in metres? (iii) How much deeper is Well 4 than Well 1 (in metres)?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 200 cm. (ii) 4 m. (iii) 8 m − 2 m = 6 m.',
                'options' => [
                    ['(i) 200 cm, (ii) 4 m, (iii) 6 m', true],
                    ['(i) 20 cm, (ii) 40 m, (iii) 4 m', false],
                    ['(i) 200 cm, (ii) 4 m, (iii) 8 m', false],
                    ['(i) 2000 cm, (ii) 4 m, (iii) 6 m', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Measuring Length, Board Set-3', $questions);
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
