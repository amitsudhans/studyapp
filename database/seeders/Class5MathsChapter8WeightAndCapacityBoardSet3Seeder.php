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

class Class5MathsChapter8WeightAndCapacityBoardSet3Seeder extends Seeder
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
            ['name' => 'Chapter 8: Weight and Capacity', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => '[Board S3] Q1. On page 105, which weight in grams is equal to 25 kg?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2,500 g', false],
                    ['25,000 g', true],
                    ['250 g', false],
                    ['2,50,000 g', false],
                ],
                'solution' => "Step 1: 25 × 1,000 = 25,000 g.\nAnswer: 25,000 g",
            ],
            [
                'name' => '[Board S3] Q2. On the kg–g double number line (page 105), 15,000 g equals:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1.5 kg', false],
                    ['15 kg', true],
                    ['150 kg', false],
                    ['1,500 kg', false],
                ],
                'solution' => "Step 1: 15,000 ÷ 1,000 = 15 kg.\nAnswer: 15 kg",
            ],
            [
                'name' => '[Board S3] Q3. Convert 10,760 g into kilograms and grams.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 kg 760 g', false],
                    ['10 kg 760 g', true],
                    ['107 kg 60 g', false],
                    ['10 kg 76 g', false],
                ],
                'solution' => "Step 1: 10,000 g + 760 g = 10 kg 760 g.\nAnswer: 10 kg 760 g",
            ],
            [
                'name' => '[Board S3] Q4. Compare: 1 kg 600 g ___ 2 kg 500 g.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['>', false],
                    ['<', true],
                    ['=', false],
                    ['Cannot compare', false],
                ],
                'solution' => "Step 1: 1,600 g < 2,500 g.\nAnswer: <",
            ],
            [
                'name' => '[Board S3] Q5. If a sugar sachet weighs 5 g, what is its weight in milligrams?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['50 mg', false],
                    ['500 mg', false],
                    ['5,000 mg', true],
                    ['50,000 mg', false],
                ],
                'solution' => "Step 1: 5 × 1,000 = 5,000 mg.\nAnswer: 5,000 mg",
            ],
            [
                'name' => '[Board S3] Q6. Compare: 16 g 50 mg ___ 50 g 16 mg.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['>', false],
                    ['<', true],
                    ['=', false],
                    ['Cannot compare', false],
                ],
                'solution' => "Step 1: 16 g < 50 g, so 16 g 50 mg < 50 g 16 mg.\nAnswer: <",
            ],
            [
                'name' => '[Board S3] Q7. How many quintals equal 9,000 kg?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9 quintals', false],
                    ['90 quintals', true],
                    ['900 quintals', false],
                    ['9,000 quintals', false],
                ],
                'solution' => "Step 1: 9,000 ÷ 100 = 90 quintals.\nAnswer: 90 quintals",
            ],
            [
                'name' => '[Board S3] Q8. On page 109, the king donated 780 kg of wheat last year (10 times his weight) and 800 kg this year. How much weight did he gain?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['20 kg', false],
                    ['2 kg', true],
                    ['10 kg', false],
                    ['1 kg', false],
                ],
                'solution' => "Step 1: 80 kg − 78 kg = 2 kg.\nAnswer: 2 kg",
            ],
            [
                'name' => '[Board S3] Q9. Aarav lifts two baskets of apples weighing 2 kg 100 g and 3 kg 950 g. What is their total weight?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5 kg 50 g', false],
                    ['6 kg 50 g', true],
                    ['6 kg 500 g', false],
                    ['5 kg 950 g', false],
                ],
                'solution' => "Step 1: 2,100 g + 3,950 g = 6,050 g = 6 kg 50 g.\nAnswer: 6 kg 50 g",
            ],
            [
                'name' => '[Board S3] Q10. A delivery truck delivered 17 kg 900 g in the morning and 12 kg 700 g in the afternoon. What was the total weight delivered?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['29 kg 600 g', false],
                    ['30 kg 600 g', true],
                    ['30 kg 200 g', false],
                    ['29 kg 200 g', false],
                ],
                'solution' => "Step 1: 17,900 + 12,700 = 30,600 g = 30 kg 600 g.\nAnswer: 30 kg 600 g",
            ],
            [
                'name' => '[Board S3] Q11. In the grocery table (page 112), Besan costs ₹60/kg. What is the cost of 4 kg of besan?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['₹180', false],
                    ['₹240', true],
                    ['₹250', false],
                    ['₹300', false],
                ],
                'solution' => "Step 1: 4 × ₹60 = ₹240.\nAnswer: ₹240",
            ],
            [
                'name' => '[Board S3] Q12. Nitesh paid ₹8 per kg for 16 kg of old newspaper. How much did he pay?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['₹118', false],
                    ['₹128', true],
                    ['₹138', false],
                    ['₹148', false],
                ],
                'solution' => "Step 1: 16 × 8 = ₹128.\nAnswer: ₹128",
            ],
            [
                'name' => '[Board S3] Q13. Bhalerao’s family orders 2 l of milk every day. What mark corresponds to 2 l on a ml-only vessel?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['200 ml', false],
                    ['2,000 ml', true],
                    ['20,000 ml', false],
                    ['20 ml', false],
                ],
                'solution' => "Step 1: 2 × 1,000 = 2,000 ml.\nAnswer: 2,000 ml",
            ],
            [
                'name' => '[Board S3] Q14. On Khayal chacha’s weekly milk delivery table (page 114), Shrivastava’s family gets 12,000 ml. How many litres is this?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1.2 l', false],
                    ['12 l', true],
                    ['120 l', false],
                    ['24 l', false],
                ],
                'solution' => "Step 1: 12,000 ÷ 1,000 = 12 l.\nAnswer: 12 l",
            ],
            [
                'name' => '[Board S3] Q15. Convert 9 l 90 ml into millilitres.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['990 ml', false],
                    ['9,090 ml', true],
                    ['9,900 ml', false],
                    ['90,090 ml', false],
                ],
                'solution' => "Step 1: 9,000 + 90 = 9,090 ml.\nAnswer: 9,090 ml",
            ],
            [
                'name' => '[Board S3] Q16. Compare: 3 l 600 ml ___ 3,600 ml.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['<', false],
                    ['>', false],
                    ['=', true],
                    ['Cannot compare', false],
                ],
                'solution' => "Step 1: 3 l 600 ml = 3,600 ml.\nAnswer: =",
            ],
            [
                'name' => '[Board S3] Q17. A juice vendor has 5 l of orange juice and serves 250 ml per glass. How many full glasses can he serve?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10', false],
                    ['15', false],
                    ['20', true],
                    ['25', false],
                ],
                'solution' => "Step 1: 5,000 ÷ 250 = 20 glasses.\nAnswer: 20",
            ],
            [
                'name' => '[Board S3] Q18. A bottle of milk fills 8 glasses of 360 ml each, leaving 120 ml in the bottle. How much milk was in the bottle initially?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2,880 ml', false],
                    ['3,000 ml (3 l)', true],
                    ['3,120 ml', false],
                    ['2,760 ml', false],
                ],
                'solution' => "Step 1: 8 × 360 + 120 = 2,880 + 120 = 3,000 ml = 3 l.\nAnswer: 3,000 ml (3 l)",
            ],
            [
                'name' => '[Board S3] Q19. Assertion (A): 100 kg = 1 quintal and 1,000 kg = 1 tonne.\nReason (R): 10 quintals make 1 tonne, and 10 × 100 kg = 1,000 kg.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 10 × 100 kg = 1,000 kg = 1 tonne.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => '[Board S3] Q20. Assertion (A): 4 l 50 ml is less than 4 l 500 ml.\nReason (R): 4 l 50 ml = 4,050 ml, while 4 l 500 ml = 4,500 ml.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 4,050 ml < 4,500 ml.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S3] Q21. Convert: (a) 7 kg 67 g into g; and (b) 8 kg 69 g into g.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 7,067 g; (b) 8,069 g', true],
                    ['(a) 767 g; (b) 869 g', false],
                    ['(a) 7,670 g; (b) 8,690 g', false],
                    ['(a) 7,067 g; (b) 8,690 g', false],
                ],
                'solution' => "Step 1: 7,067 g and 8,069 g.\nAnswer: (a) 7,067 g; (b) 8,069 g",
            ],
            [
                'name' => '[Board S3] Q22. Convert: (a) 10 g 500 mg into mg; and (b) 4 g 100 mg into mg.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 10,500 mg; (b) 4,100 mg', true],
                    ['(a) 1,050 mg; (b) 410 mg', false],
                    ['(a) 10,050 mg; (b) 4,010 mg', false],
                    ['(a) 15,000 mg; (b) 4,100 mg', false],
                ],
                'solution' => "Step 1: 10,500 mg and 4,100 mg.\nAnswer: (a) 10,500 mg; (b) 4,100 mg",
            ],
            [
                'name' => '[Board S3] Q23. Find: (a) 4 × 10 kg 500 g; and (b) 4 kg 800 g ÷ 4.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 42 kg; (b) 1 kg 200 g (1,200 g)', true],
                    ['(a) 40 kg 500 g; (b) 1 kg 20 g', false],
                    ['(a) 42 kg; (b) 1 kg 400 g', false],
                    ['(a) 41 kg; (b) 1 kg 200 g', false],
                ],
                'solution' => "Step 1: 42 kg and 1 kg 200 g.\nAnswer: (a) 42 kg; (b) 1 kg 200 g (1,200 g)",
            ],
            [
                'name' => '[Board S3] Q24. Find: (a) 8 l 400 ml ÷ 7; and (b) 8 × 1 l 75 ml.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 1 l 200 ml; (b) 8 l 600 ml', true],
                    ['(a) 1 l 20 ml; (b) 8 l 75 ml', false],
                    ['(a) 1 l 400 ml; (b) 8 l 750 ml', false],
                    ['(a) 1 l 200 ml; (b) 9 l 600 ml', false],
                ],
                'solution' => "Step 1: 8,400÷7 = 1,200 ml; 8×1,075 = 8,600 ml.\nAnswer: (a) 1 l 200 ml; (b) 8 l 600 ml",
            ],
            [
                'name' => '[Board S3] Q25. Compare using <, =, >: (a) 10 l 100 ml ___ 1 l 600 ml; (b) 190 ml + 800 ml ___ 800 ml + 109 ml.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) > ; (b) >', true],
                    ['(a) < ; (b) <', false],
                    ['(a) > ; (b) <', false],
                    ['(a) = ; (b) >', false],
                ],
                'solution' => "Step 1: 10,100 > 1,600; 990 > 909.\nAnswer: (a) > ; (b) >",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S3] Q26. Complete the kg–g double number line (page 105): 1 kg = 1,000 g, 3 kg = ___ g, 8 kg = ___ g, ___ kg = 15,000 g, 20 kg = ___ g, ___ kg = 25,000 g.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['3,000 g, 8,000 g, 15 kg, 20,000 g, 25 kg', true],
                    ['300 g, 800 g, 15 kg, 2,000 g, 25 kg', false],
                    ['3,000 g, 8,000 g, 1.5 kg, 20,000 g, 2.5 kg', false],
                    ['3,000 g, 8,000 g, 150 kg, 20,000 g, 250 kg', false],
                ],
                'solution' => "Step 1: Multiply kg by 1,000 to get g.\nAnswer: 3,000 g, 8,000 g, 15 kg, 20,000 g, 25 kg",
            ],
            [
                'name' => '[Board S3] Q27. Find: (a) total weight of onions 5 kg 200 g + 8 kg 900 g + 12 kg 600 g; and (b) weight of books removed from 14 kg 750 g leaving 10 kg 500 g.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 26 kg 700 g; (b) 4 kg 250 g', true],
                    ['(a) 25 kg 700 g; (b) 4 kg 250 g', false],
                    ['(a) 26 kg 700 g; (b) 4 kg 750 g', false],
                    ['(a) 27 kg 700 g; (b) 3 kg 250 g', false],
                ],
                'solution' => "Step 1: 26,700 g and 4,250 g.\nAnswer: (a) 26 kg 700 g; (b) 4 kg 250 g",
            ],
            [
                'name' => '[Board S3] Q28. Find the cost of: (a) Rice: 12 kg 500 g at ₹60/kg; (b) Sugar: 5 kg at ₹45/kg; and (c) 10 kg tomatoes when 5 kg cost ₹73.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) ₹750; (b) ₹225; (c) ₹146', true],
                    ['(a) ₹720; (b) ₹225; (c) ₹146', false],
                    ['(a) ₹750; (b) ₹200; (c) ₹143', false],
                    ['(a) ₹780; (b) ₹225; (c) ₹156', false],
                ],
                'solution' => "Step 1: 750, 225, 146.\nAnswer: (a) ₹750; (b) ₹225; (c) ₹146",
            ],
            [
                'name' => '[Board S3] Q29. Complete the l–ml double number line (page 114): 6 l = ___ ml, 8 l = ___ ml, ___ l = 12,000 ml, 14 l = ___ ml, ___ l = 20,000 ml, ___ l = 25,000 ml.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['6,000 ml, 8,000 ml, 12 l, 14,000 ml, 20 l, 25 l', true],
                    ['600 ml, 800 ml, 12 l, 1,400 ml, 20 l, 25 l', false],
                    ['6,000 ml, 8,000 ml, 1.2 l, 14,000 ml, 2 l, 2.5 l', false],
                    ['6,000 ml, 8,000 ml, 120 l, 14,000 ml, 200 l, 250 l', false],
                ],
                'solution' => "Step 1: Multiply litres by 1,000 to get ml.\nAnswer: 6,000 ml, 8,000 ml, 12 l, 14,000 ml, 20 l, 25 l",
            ],
            [
                'name' => '[Board S3] Q30. Explain why 500 ml of water is enough for 2 cups of tea while 1 l is too much, and why a bucket’s capacity cannot be 20 ml (page 113).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['2 cups of tea need ~300–400 ml (less than 500 ml), whereas a bucket holds ~20 litres (20,000 ml), not 20 ml', true],
                    ['2 cups of tea need 20 litres; a bucket holds 20 ml', false],
                    ['1 ml is larger than 1 litre', false],
                    ['Buckets are measured in milligrams', false],
                ],
                'solution' => "Step 1: Compare real-life volumes with ml (small) vs l (large).\nAnswer: 2 cups of tea need ~300–400 ml (less than 500 ml), whereas a bucket holds ~20 litres (20,000 ml), not 20 ml",
            ],
            [
                'name' => '[Board S3] Q31. Who is right on page 115: Mary (1 l 400 ml = 1,400 ml) or Daisy (1,040 ml)? Explain why.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Mary is right, because 1 l = 1,000 ml and 1,000 ml + 400 ml = 1,400 ml (1,040 ml is 1 l 40 ml)', true],
                    ['Daisy is right, because 400 ml = 40 ml', false],
                    ['Both are right', false],
                    ['Neither is right', false],
                ],
                'solution' => "Step 1: 1,000 + 400 = 1,400 ml.\nAnswer: Mary is right, because 1 l = 1,000 ml and 1,000 ml + 400 ml = 1,400 ml (1,040 ml is 1 l 40 ml)",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S3] Q32. Solve all 6 conversions on page 106 Q2: (a) 7 kg 67 g; (b) 3 kg 300 g; (c) 8 kg 69 g; (d) 10,760 g; (e) 4,080 g; and (f) 12,042 g.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 7,067 g; (b) 3,300 g; (c) 8,069 g; (d) 10 kg 760 g; (e) 4 kg 80 g; (f) 12 kg 42 g', true],
                    ['(a) 767 g; (b) 3,030 g; (c) 869 g; (d) 1 kg 760 g; (e) 4 kg 800 g; (f) 12 kg 420 g', false],
                    ['(a) 7,067 g; (b) 3,300 g; (c) 8,690 g; (d) 10 kg 76 g; (e) 40 kg 80 g; (f) 12 kg 42 g', false],
                    ['(a) 7,670 g; (b) 3,300 g; (c) 8,069 g; (d) 10 kg 760 g; (e) 4 kg 80 g; (f) 120 kg 42 g', false],
                ],
                'solution' => "Step 1: Use 1 kg = 1,000 g.\nAnswer: (a) 7,067 g; (b) 3,300 g; (c) 8,069 g; (d) 10 kg 760 g; (e) 4 kg 80 g; (f) 12 kg 42 g",
            ],
            [
                'name' => '[Board S3] Q33. Compare all 6 pairs on page 109 Q5: (a) 20 g ___ 200 mg; (b) 16 g 50 mg ___ 50 g 16 mg; (c) 2,010 mg ___ 2 g 100 mg; (d) 9,000 mg ___ 90 g; (e) 5,000 g ___ 7,500 g; (f) 800 mg + 88 mg ___ 880 mg + 8 mg.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) > ; (b) < ; (c) < ; (d) < ; (e) < ; (f) =', true],
                    ['(a) < ; (b) < ; (c) < ; (d) > ; (e) < ; (f) =', false],
                    ['(a) > ; (b) > ; (c) > ; (d) < ; (e) < ; (f) =', false],
                    ['(a) > ; (b) < ; (c) < ; (d) < ; (e) > ; (f) <', false],
                ],
                'solution' => "Step 1: Convert to mg/g and compare.\nAnswer: (a) > ; (b) < ; (c) < ; (d) < ; (e) < ; (f) =",
            ],
            [
                'name' => '[Board S3] Q34. Solve all 3 parts of Nitesh the scrap dealer (page 113 Q4): (a) 16 kg newspaper @ ₹8/kg; (b) 20 kg iron @ ₹200 per 10 kg; (c) 10 kg plastic @ ₹30 per 5 kg; and find the total amount Nitesh paid.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) ₹128; (b) ₹400; (c) ₹60; Total = ₹588', true],
                    ['(a) ₹128; (b) ₹200; (c) ₹30; Total = ₹358', false],
                    ['(a) ₹118; (b) ₹400; (c) ₹60; Total = ₹578', false],
                    ['(a) ₹128; (b) ₹400; (c) ₹90; Total = ₹618', false],
                ],
                'solution' => "Step 1: 128 + 400 + 60 = ₹588.\nAnswer: (a) ₹128; (b) ₹400; (c) ₹60; Total = ₹588",
            ],
            [
                'name' => '[Board S3] Q35. Solve all 3 parts of page 118 Q2 & Q3: (a) milk bottle filling 8 glasses of 360 ml with 120 ml left → initial milk; (b) cost of 3 l milk @ ₹40/l; (c) full 250 ml glasses from 5 l juice; and (d) earnings at ₹25 per 250 ml glass.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 3 l (3,000 ml); (b) ₹120; (c) 20 glasses; (d) ₹500', true],
                    ['(a) 2 l 880 ml; (b) ₹120; (c) 20 glasses; (d) ₹250', false],
                    ['(a) 3 l; (b) ₹80; (c) 10 glasses; (d) ₹500', false],
                    ['(a) 3 l; (b) ₹160; (c) 25 glasses; (d) ₹625', false],
                ],
                'solution' => "Step 1: 2,880+120=3,000 ml; 3×40=₹120; 5,000÷250=20; 20×25=₹500.\nAnswer: (a) 3 l (3,000 ml); (b) ₹120; (c) 20 glasses; (d) ₹500",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S3] Q36. Case Study 1 — Gurdwara Community Kitchen (Page 111 Q7):\nA Gurdwara purchased 65 kg of flour, used 42 kg 275 g for langar, and then bought 52 kg 500 g more.\n(i) How much flour remained after preparing langar?\n(ii) What is the total flour available in the kitchen store now?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 22 kg 725 g; (ii) 75 kg 225 g', true],
                    ['(i) 23 kg 725 g; (ii) 76 kg 225 g', false],
                    ['(i) 22 kg 275 g; (ii) 74 kg 775 g', false],
                    ['(i) 22 kg 725 g; (ii) 75 kg 725 g', false],
                ],
                'solution' => "Step 1: 65,000 − 42,275 = 22,725 g = 22 kg 725 g.\nStep 2: 22,725 + 52,500 = 75,225 g = 75 kg 225 g.\nAnswer: (i) 22 kg 725 g; (ii) 75 kg 225 g",
            ],
            [
                'name' => "[Board S3] Q37. Case Study 2 — Rathna’s Pongal Rice (Pages 110–111):\nRathna bought 2 kg 500 g rice for daily use and 1 kg 750 g for the Pongal festival.\n(i) How much total rice did she buy?\n(ii) How much extra rice did she buy for daily use than for Pongal?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 4 kg 250 g; (ii) 750 g', true],
                    ['(i) 3 kg 250 g; (ii) 750 g', false],
                    ['(i) 4 kg 250 g; (ii) 250 g', false],
                    ['(i) 4 kg 500 g; (ii) 500 g', false],
                ],
                'solution' => "Step 1: 2,500 + 1,750 = 4,250 g = 4 kg 250 g.\nStep 2: 2,500 − 1,750 = 750 g.\nAnswer: (i) 4 kg 250 g; (ii) 750 g",
            ],
            [
                'name' => "[Board S3] Q38. Case Study 3 — Water & Buttermilk (Pages 113 & 118):\nMuskaan drinks 3 l of water daily using a 500 ml bottle. A dairy container holds 1 l 75 ml of buttermilk.\n(i) How many times does Muskaan refill her 500 ml bottle in a day?\n(ii) How much buttermilk is in 8 such containers?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 6 times; (ii) 8 l 600 ml', true],
                    ['(i) 5 times; (ii) 8 l 75 ml', false],
                    ['(i) 6 times; (ii) 8 l 750 ml', false],
                    ['(i) 3 times; (ii) 8 l 600 ml', false],
                ],
                'solution' => "Step 1: 3,000 ÷ 500 = 6.\nStep 2: 8 × 1,075 ml = 8,600 ml = 8 l 600 ml.\nAnswer: (i) 6 times; (ii) 8 l 600 ml",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Weight and Capacity, Board Set-3',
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
