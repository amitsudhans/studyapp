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

class Class4MathsChapter6MeasuringLengthBoardSet2Seeder extends Seeder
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
                'name' => 'Q1. Which of these words does NOT refer to length measurement?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Temperature measures hotness/coldness, whereas height, depth, and breadth all denote length.',
                'options' => [
                    ['Temperature', true],
                    ['Height', false],
                    ['Depth', false],
                    ['Breadth', false],
                ],
            ],
            [
                'name' => 'Q2. How many half-metre (1/2 m) ropes joined together make 1 metre?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/2 m + 1/2 m = 1 m (2 ropes).',
                'options' => [
                    ['2', true],
                    ['4', false],
                    ['1', false],
                    ['3', false],
                ],
            ],
            [
                'name' => 'Q3. How many 1 m ropes laid end-to-end make a 10 m line?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 ropes of 1 m make 10 m.',
                'options' => [
                    ['10', true],
                    ['5', false],
                    ['2', false],
                    ['20', false],
                ],
            ],
            [
                'name' => 'Q4. On page 83, if a blue whale is about 30 m long and 1 bus is 15 m long, how many buses equal ONE blue whale?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '30 ÷ 15 = 2 buses.',
                'options' => [
                    ['2 buses', true],
                    ['4 buses', false],
                    ['3 buses', false],
                    ['5 buses', false],
                ],
            ],
            [
                'name' => 'Q5. On page 83, what is the height of an ostrich as marked in the picture?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The ostrich is marked as 3 m tall.',
                'options' => [
                    ['3 m', true],
                    ['4 m', false],
                    ['6 m', false],
                    ['1 m', false],
                ],
            ],
            [
                'name' => 'Q6. Which unit is best for measuring a small item like a rice grain or an eraser?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Centimetre (cm) is used to measure small items.',
                'options' => [
                    ['Centimetre (cm)', true],
                    ['Metre (m)', false],
                    ['Kilometre (km)', false],
                    ['Kilogram (kg)', false],
                ],
            ],
            [
                'name' => 'Q7. A 10 cm red bar repeated how many times gives a 1 metre (100 cm) scale?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 cm × 10 = 100 cm = 1 m (10 times).',
                'options' => [
                    ['10 times', true],
                    ['100 times', false],
                    ['5 times', false],
                    ['20 times', false],
                ],
            ],
            [
                'name' => 'Q8. On page 88 (Q7), Ashwin measures a holly-patterned card from 11 cm to 16 cm on a broken scale. What is its length?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '16 − 11 = 5 cm.',
                'options' => [
                    ['5 cm', true],
                    ['6 cm', false],
                    ['16 cm', false],
                    ['11 cm', false],
                ],
            ],
            [
                'name' => 'Q9. On page 89 (Q8), what fraction of a metre is equal to 25 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '25 cm = 1/4 m.',
                'options' => [
                    ['1/4 m', true],
                    ['1/2 m', false],
                    ['3/4 m', false],
                    ['1 m', false],
                ],
            ],
            [
                'name' => 'Q10. On page 89 (Q8), what centimetre mark sits halfway between 40 cm and 60 cm (above 1/2 m)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/2 m = 50 cm.',
                'options' => [
                    ['50 cm', true],
                    ['45 cm', false],
                    ['55 cm', false],
                    ['75 cm', false],
                ],
            ],
            [
                'name' => 'Q11. How many centimetres are equal to 6 metres (6 m)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6 × 100 = 600 cm.',
                'options' => [
                    ['600 cm', true],
                    ['60 cm', false],
                    ['6000 cm', false],
                    ['160 cm', false],
                ],
            ],
            [
                'name' => 'Q12. Convert 2 m 30 cm into centimetres:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '200 + 30 = 230 cm.',
                'options' => [
                    ['230 cm', true],
                    ['203 cm', false],
                    ['23 cm', false],
                    ['320 cm', false],
                ],
            ],
            [
                'name' => 'Q13. Convert 140 cm into metres and centimetres:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '140 cm = 1 m 40 cm.',
                'options' => [
                    ['1 m 40 cm', true],
                    ['14 m', false],
                    ['1 m 4 cm', false],
                    ['4 m 10 cm', false],
                ],
            ],
            [
                'name' => 'Q14. What is the perimeter of a 4 cm × 1 cm rectangle on a 1 cm dot grid (page 92)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 + 1 + 4 + 1 = 10 cm.',
                'options' => [
                    ['10 cm', true],
                    ['5 cm', false],
                    ['8 cm', false],
                    ['4 cm', false],
                ],
            ],
            [
                'name' => 'Q15. On page 93 (Q3), what is the perimeter of rectangle D (4 cm wide by 3 cm tall)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 + 3 + 4 + 3 = 14 cm.',
                'options' => [
                    ['14 cm', true],
                    ['12 cm', false],
                    ['7 cm', false],
                    ['10 cm', false],
                ],
            ],
            [
                'name' => 'Q16. On page 93 (Q3), which shape has the SAME perimeter as shape D (14 cm)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Shape E has perimeter 3 + 4 + 1 + 3 + 2 + 1 = 14 cm.',
                'options' => [
                    ['Shape E', true],
                    ['Shape B', false],
                    ['Shape A', false],
                    ['Shape C', false],
                ],
            ],
            [
                'name' => 'Q17. On page 93 (Q4), which garden has the MINIMUM perimeter?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The 4×5 rectangular garden (leftmost) has perimeter 18 units, which is smaller than the U-shaped (22) and stepped (20) gardens.',
                'options' => [
                    ['The 4×5 rectangular garden (leftmost)', true],
                    ['The U-shaped garden (middle)', false],
                    ['The stepped garden (rightmost)', false],
                    ['All three have the exact same perimeter', false],
                ],
            ],
            [
                'name' => 'Q18. Which of these shapes has a perimeter of 20 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A 6 cm × 4 cm rectangle has perimeter 6 + 4 + 6 + 4 = 20 cm.',
                'options' => [
                    ['A 6 cm × 4 cm rectangle', true],
                    ['A 4 cm × 4 cm square', false],
                    ['A 5 cm × 3 cm rectangle', false],
                    ['A 2 cm × 2 cm square', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 1/2 m equals 50 cm and 1/4 m equals 25 cm. Reason (R): 1 m = 100 cm, so half of 100 is 50 and one-fourth of 100 is 25.',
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
                'name' => 'Q20. Assertion (A): On a broken scale from 8 cm to 14 cm, the card is 14 cm long. Reason (R): When measuring from 8 cm instead of 0 cm, you must subtract 8 from 14 to get 6 cm.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Assertion A is false (the card is 6 cm, not 14 cm), while Reason R is true.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', false],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', true],
                ],
            ],

            // Section B: VSA (Q21–Q25)
            [
                'name' => 'Q21. Compare the 1-metre rope with a tailor\'s measuring tape: are their lengths the same or different? How many 1 cm marks are in 1 metre?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'A 1-metre rope and a 1-metre section of measuring tape have the same length (100 cm). There are 100 centimetres in 1 metre.',
                'options' => [
                    ['Same 1 m length; 100 cm in 1 metre', true],
                    ['Different lengths; 10 cm in 1 metre', false],
                    ['Tailor\'s tape is 50 cm; 50 cm in 1 metre', false],
                    ['Same length; 1000 cm in 1 metre', false],
                ],
            ],
            [
                'name' => 'Q22. Write the missing values: (a) 1 m = ___ half-metres, (b) 1/2 m = ___ quarter-metres.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 2 half-metres; (b) 2 quarter-metres.',
                'options' => [
                    ['(a) 2, (b) 2', true],
                    ['(a) 4, (b) 2', false],
                    ['(a) 2, (b) 4', false],
                    ['(a) 1, (b) 1', false],
                ],
            ],
            [
                'name' => 'Q23. Convert into centimetres: (a) 2 m, (b) 4 m 60 cm.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 200 cm, (b) 460 cm.',
                'options' => [
                    ['(a) 200 cm, (b) 460 cm', true],
                    ['(a) 20 cm, (b) 406 cm', false],
                    ['(a) 2000 cm, (b) 460 cm', false],
                    ['(a) 200 cm, (b) 46 cm', false],
                ],
            ],
            [
                'name' => 'Q24. Find the length of a 2 m board in centimetres, and calculate how many 20 cm stickers fit along it.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2 m = 200 cm; 200 ÷ 20 = 10 stickers.',
                'options' => [
                    ['200 cm; 10 stickers', true],
                    ['20 cm; 1 sticker', false],
                    ['200 cm; 20 stickers', false],
                    ['100 cm; 5 stickers', false],
                ],
            ],
            [
                'name' => 'Q25. Find the perimeter of a rectangle of length 5 cm and breadth 5 cm (a square of side 5 cm).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '5 + 5 + 5 + 5 = 20 cm.',
                'options' => [
                    ['20 cm', true],
                    ['10 cm', false],
                    ['25 cm', false],
                    ['15 cm', false],
                ],
            ],

            // Section C: SA (Q26–Q31)
            [
                'name' => 'Q26. State whether each classroom statement on page 80 is Correct or Incorrect: (a) Height of most Grade 4 students > 1 m; (b) Length of arm < 1 m; (c) Height of classroom door < 1 m; (d) Breadth of blackboard > 1 m.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) Correct, (b) Correct, (c) Incorrect, (d) Correct.',
                'options' => [
                    ['(a) Correct, (b) Correct, (c) Incorrect, (d) Correct', true],
                    ['(a) Incorrect, (b) Incorrect, (c) Correct, (d) Incorrect', false],
                    ['All four statements are Correct', false],
                    ['(a) Correct, (b) Incorrect, (c) Incorrect, (d) Correct', false],
                ],
            ],
            [
                'name' => 'Q27. Convert: (a) 400 cm into metres, (b) 800 cm into metres, (c) 5 m 50 cm into centimetres.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 4 m, (b) 8 m, (c) 550 cm.',
                'options' => [
                    ['(a) 4 m, (b) 8 m, (c) 550 cm', true],
                    ['(a) 40 m, (b) 80 m, (c) 505 cm', false],
                    ['(a) 4 m, (b) 8 m, (c) 55 cm', false],
                    ['(a) 400 m, (b) 800 m, (c) 550 cm', false],
                ],
            ],
            [
                'name' => 'Q28. Fill in all 3 blanks on the number line (page 89 Q8): (a) below 25 cm, (b) above 1/2 m, and (c) above 3/4 m.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 1/4 m, (b) 50 cm, (c) 75 cm.',
                'options' => [
                    ['(a) 1/4 m, (b) 50 cm, (c) 75 cm', true],
                    ['(a) 1/2 m, (b) 25 cm, (c) 75 cm', false],
                    ['(a) 1/4 m, (b) 40 cm, (c) 80 cm', false],
                    ['(a) 1/8 m, (b) 50 cm, (c) 70 cm', false],
                ],
            ],
            [
                'name' => 'Q29. On page 88 (Q7), Ashwin measures two cards on broken scales: Card 1 from 8 cm to 14 cm, and Card 2 from 11 cm to 16 cm. Find both lengths and state which card is longer.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Card 1 = 14 − 8 = 6 cm; Card 2 = 16 − 11 = 5 cm. Card 1 is longer by 1 cm.',
                'options' => [
                    ['Card 1 = 6 cm, Card 2 = 5 cm; Card 1 is longer', true],
                    ['Card 1 = 14 cm, Card 2 = 16 cm; Card 2 is longer', false],
                    ['Card 1 = 5 cm, Card 2 = 6 cm; Card 2 is longer', false],
                    ['Both cards are 6 cm long', false],
                ],
            ],
            [
                'name' => 'Q30. On page 93 (Q3), calculate the perimeters of shapes D, E, and F on the 1 cm dot grid.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'D = 14 cm, E = 14 cm, F = 12 cm.',
                'options' => [
                    ['D = 14 cm, E = 14 cm, F = 12 cm', true],
                    ['D = 12 cm, E = 12 cm, F = 14 cm', false],
                    ['D = 14 cm, E = 12 cm, F = 10 cm', false],
                    ['D = 10 cm, E = 14 cm, F = 12 cm', false],
                ],
            ],
            [
                'name' => 'Q31. Explain why Bhola\'s 4×5 rectangular garden (page 93 Q4) has a smaller perimeter than the U-shaped garden of the same outer width and height.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'The 4×5 rectangular garden has a straight boundary of 4 + 5 + 4 + 5 = 18 units, whereas the U-shaped garden has an inward cut-out that adds extra boundary walls (22 units).',
                'options' => [
                    ['The straight rectangle has 18 units, while the U-shape\'s inward cut-out adds extra boundary length (22 units)', true],
                    ['The U-shape has a smaller perimeter than the rectangle', false],
                    ['Both gardens have the exact same perimeter', false],
                    ['Perimeter only counts two sides of a garden', false],
                ],
            ],

            // Section D: LA (Q32–Q35)
            [
                'name' => 'Q32. Explain the relationship between metres and centimetres, and solve all 8 conversions from page 90: (a) 2 m = __ cm, (b) __ m = 400 cm, (c) 6 m = __ cm, (d) __ m = 800 cm, (e) 1 m 40 cm, (f) 4 m 60 cm, (g) 2 m 30 cm, (h) 5 m 50 cm.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '1 m = 100 cm. (a) 200 cm, (b) 4 m, (c) 600 cm, (d) 8 m, (e) 140 cm, (f) 460 cm, (g) 230 cm, (h) 550 cm.',
                'options' => [
                    ['1 m=100 cm; (a) 200 cm, (b) 4 m, (c) 600 cm, (d) 8 m, (e) 140 cm, (f) 460 cm, (g) 230 cm, (h) 550 cm', true],
                    ['(a) 20 cm, (b) 40 m, (c) 60 cm, (d) 80 m, (e) 104 cm', false],
                    ['(a) 200 cm, (b) 4 m, (c) 600 cm, (d) 8 m, (e) 410 cm, (f) 640 cm', false],
                    ['1 m = 1000 cm', false],
                ],
            ],
            [
                'name' => 'Q33. Find the perimeters of all 5 shapes on page 92 (Q2) on the 1 cm dot grid: Shape 1 (given), Shape 2 (4×1 rectangle), Shape 3 (2×2 square), Shape 4 (bottom-middle L-step), Shape 5 (bottom-right step), and identify longest, shortest, and equal-perimeter shapes.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Shape 1 = 10 cm, Shape 2 = 10 cm, Shape 3 = 8 cm, Shape 4 = 14 cm, Shape 5 = 16 cm. Longest: Shape 5 (16 cm); Shortest: Shape 3 (8 cm); Equal: Shape 1 and Shape 2 (10 cm).',
                'options' => [
                    ['Perimeters: 10, 10, 8, 14, 16 cm; Longest: Shape 5 (16 cm); Shortest: Shape 3 (8 cm); Same: Shape 1 & Shape 2', true],
                    ['Perimeters: 10, 8, 8, 12, 14 cm; Longest: Shape 4', false],
                    ['Perimeters: 10, 10, 4, 14, 16 cm', false],
                    ['All five shapes have perimeter 10 cm', false],
                ],
            ],
            [
                'name' => 'Q34. Describe how to use 1 m, 1/2 m, and 1/4 m ropes to measure lines of 1 m, 5 m, and 10 m and a Long Jump competition (pages 81–82), and explain why a measuring tape with cm marks is more accurate for small lengths.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Lay the 1 m rope end-to-end 5 times for 5 m and 10 times for 10 m. Combine 1 m, 1/2 m, and 1/4 m ropes to measure long jumps. A cm measuring tape divides each metre into 100 equal 1 cm parts, allowing exact measurements to the nearest centimetre.',
                'options' => [
                    ['Repeat 1 m rope 5 and 10 times; combine 1 m, 1/2 m, 1/4 m ropes for jumps; cm tape has 100 equal 1 cm divisions for higher accuracy', true],
                    ['Use only a 10 m rope for an eraser', false],
                    ['1 m rope has 10 cm divisions only', false],
                    ['Ropes are more accurate than a cm scale for rice grains', false],
                ],
            ],
            [
                'name' => 'Q35. Draw/describe three different shapes with perimeter 20 cm on a 1 cm dot grid (page 94 Q6), and verify that adding all side lengths gives 20 cm in each case.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(1) Square of side 5 cm: 5+5+5+5 = 20 cm; (2) Rectangle 6 cm × 4 cm: 6+4+6+4 = 20 cm; (3) Rectangle 8 cm × 2 cm: 8+2+8+2 = 20 cm.',
                'options' => [
                    ['5×5 square (5+5+5+5=20), 6×4 rectangle (6+4+6+4=20), and 8×2 rectangle (8+2+8+2=20)', true],
                    ['5×4 rectangle (20 cm), 10×2 rectangle (20 cm)', false],
                    ['10×10 square (20 cm)', false],
                    ['All rectangles have perimeter 10 cm', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Guess the Length): On page 83, a blue whale is 30 m, 2 buses equal 1 whale, 6 cricket bats equal 1 crocodile (6 m), and an ostrich is 3 m tall. Answer: (i) Length of 1 bus? (ii) Length of 1 cricket bat? (iii) How many crocodiles equal 1 blue whale?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 15 m. (ii) 1 m. (iii) 30 ÷ 6 = 5 crocodiles.',
                'options' => [
                    ['(i) 15 m, (ii) 1 m, (iii) 5 crocodiles', true],
                    ['(i) 30 m, (ii) 6 m, (iii) 10 crocodiles', false],
                    ['(i) 10 m, (ii) 1 m, (iii) 6 crocodiles', false],
                    ['(i) 15 m, (ii) 2 m, (iii) 4 crocodiles', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Broken Scale Measurement): Ashwin\'s ruler is broken so 0 cm is missing (page 88). He places a blue card from 8 cm to 14 cm, and a holly card from 11 cm to 16 cm. Answer: (i) Length of the blue card? (ii) Length of the holly card? (iii) Total length if both cards are placed end-to-end?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 6 cm. (ii) 5 cm. (iii) 6 + 5 = 11 cm.',
                'options' => [
                    ['(i) 6 cm, (ii) 5 cm, (iii) 11 cm', true],
                    ['(i) 14 cm, (ii) 16 cm, (iii) 30 cm', false],
                    ['(i) 7 cm, (ii) 6 cm, (iii) 13 cm', false],
                    ['(i) 6 cm, (ii) 5 cm, (iii) 1 cm', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Decorative Stickers): Sonu has a 2 m long classroom board and 20 cm long decorative stickers (page 89). Answer: (i) What is 2 m in centimetres? (ii) How many 20 cm stickers cover 1 metre? (iii) How many stickers cover the full 2 m board?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 200 cm. (ii) 100 ÷ 20 = 5 stickers. (iii) 200 ÷ 20 = 10 stickers.',
                'options' => [
                    ['(i) 200 cm, (ii) 5 stickers, (iii) 10 stickers', true],
                    ['(i) 20 cm, (ii) 1 sticker, (iii) 2 stickers', false],
                    ['(i) 200 cm, (ii) 10 stickers, (iii) 20 stickers', false],
                    ['(i) 100 cm, (ii) 5 stickers, (iii) 10 stickers', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Measuring Length, Board Set-2', $questions);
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
