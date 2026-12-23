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

class Class4MathsChapter8WeighItPourItBoardSet2Seeder extends Seeder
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
            ['name' => 'Chapter 8: Weigh It, Pour It', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => 'Q1. Which short form is commonly written for kilogram?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 116 notes: "We often write kg for kilogram and g for gram."',
                'options' => [
                    ['kg', true],
                    ['km', false],
                    ['kl', false],
                    ['mg', false],
                ],
            ],
            [
                'name' => 'Q2. What fraction of 1 kg is 500 g?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 packets of 500 g = 1000 g = 1 kg, so 500 g = 1/2 kg.',
                'options' => [
                    ['1/2 kg', true],
                    ['1/4 kg', false],
                    ['1/5 kg', false],
                    ['1/10 kg', false],
                ],
            ],
            [
                'name' => 'Q3. How many 250 g packets of Jeera are needed to weigh 1 kg?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 × 250 g = 1000 g = 1 kg.',
                'options' => [
                    ['4 packets', true],
                    ['2 packets', false],
                    ['8 packets', false],
                    ['10 packets', false],
                ],
            ],
            [
                'name' => 'Q4. If a whole pumpkin weighs 1 kg, what will be the weight of a half pumpkin?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Half of 1 kg (1000 g) is 500 g (or 1/2 kg).',
                'options' => [
                    ['500 g (or 1/2 kg)', true],
                    ['250 g (or 1/4 kg)', false],
                    ['100 g', false],
                    ['2 kg', false],
                ],
            ],
            [
                'name' => 'Q5. On a pan balance, the left pan has 5 chocolates of 100 g each and the right pan has 1 kg of salt. Which side tilts down?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5 × 100 g = 500 g, which is lighter than 1 kg (1000 g), so the right pan tilts down.',
                'options' => [
                    ['Right pan (1000 g > 500 g)', true],
                    ['Left pan (500 g > 1000 g)', false],
                    ['Both stay equal', false],
                    ['Left pan tilts up only halfway', false],
                ],
            ],
            [
                'name' => 'Q6. Which of these items is most conveniently measured in grams (g)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A wristwatch is light and conveniently measured in grams (g).',
                'options' => [
                    ['A wristwatch', true],
                    ['A refrigerator', false],
                    ['A wooden table', false],
                    ['A human baby', false],
                ],
            ],
            [
                'name' => 'Q7. Each eraser weighs 10 g. How many erasers weigh the same as a 100 g soap bar?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '100 g ÷ 10 g = 10 erasers.',
                'options' => [
                    ['10 erasers', true],
                    ['5 erasers', false],
                    ['20 erasers', false],
                    ['25 erasers', false],
                ],
            ],
            [
                'name' => 'Q8. Mrs Fernandes wants 1 kg of Kaju-katli in boxes weighing 250 g each. How many boxes are needed?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1000 g ÷ 250 g = 4 boxes.',
                'options' => [
                    ['4 boxes', true],
                    ['2 boxes', false],
                    ['8 boxes', false],
                    ['10 boxes', false],
                ],
            ],
            [
                'name' => 'Q9. How many 1 kg packets make 50 kg?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '50 kg ÷ 1 kg = 50 packets.',
                'options' => [
                    ['50 packets', true],
                    ['5 packets', false],
                    ['10 packets', false],
                    ['100 packets', false],
                ],
            ],
            [
                'name' => 'Q10. According to page 121, what is the estimated weight of a cat?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A cat is matched with 3 kg to 5 kg on page 121.',
                'options' => [
                    ['3 kg to 5 kg', true],
                    ['150 kg to 300 kg', false],
                    ['10 g to 15 g', false],
                    ['1 g to 5 g', false],
                ],
            ],
            [
                'name' => 'Q11. In which event did Mirabai Chanu win the silver medal at the 2020 Tokyo Olympics?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'She won the silver medal in the Women\'s 49 kg weightlifting event.',
                'options' => [
                    ['Women\'s 49 kg weightlifting', true],
                    ['Women\'s 64 kg weightlifting', false],
                    ['Women\'s 55 kg weightlifting', false],
                    ['Women\'s 75 kg weightlifting', false],
                ],
            ],
            [
                'name' => 'Q12. How many 500 ml bottles are needed to fill a 1 l bottle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '500 ml + 500 ml = 1000 ml = 1 l (2 bottles).',
                'options' => [
                    ['2 bottles', true],
                    ['4 bottles', false],
                    ['5 bottles', false],
                    ['10 bottles', false],
                ],
            ],
            [
                'name' => 'Q13. What fraction of 1 litre is 250 ml?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 × 250 ml = 1000 ml = 1 l, so 250 ml = 1/4 l.',
                'options' => [
                    ['1/4 l', true],
                    ['1/2 l', false],
                    ['1/5 l', false],
                    ['1/10 l', false],
                ],
            ],
            [
                'name' => 'Q14. How many 100 ml measures are in 1/2 litre?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/2 litre = 500 ml, and 500 ml ÷ 100 ml = 5.',
                'options' => [
                    ['5', true],
                    ['2', false],
                    ['8', false],
                    ['10', false],
                ],
            ],
            [
                'name' => 'Q15. How many 10 ml dosing cups will fill a 1 l bottle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 l = 1000 ml, and 1000 ml ÷ 10 ml = 100 dosing cups.',
                'options' => [
                    ['100', true],
                    ['10', false],
                    ['50', false],
                    ['25', false],
                ],
            ],
            [
                'name' => 'Q16. Ms Kannan wants 1 l of perfumed oil in bottles of 50 ml each. How many bottles will she receive?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1000 ml ÷ 50 ml = 20 bottles.',
                'options' => [
                    ['20 bottles', true],
                    ['10 bottles', false],
                    ['5 bottles', false],
                    ['50 bottles', false],
                ],
            ],
            [
                'name' => 'Q17. Which of the following containers typically holds MORE than 1 litre of water?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A bucket holds several litres, which is more than 1 litre.',
                'options' => [
                    ['A bucket', true],
                    ['A teaspoon', false],
                    ['A 250 ml glass', false],
                    ['A 10 ml dosing cup', false],
                ],
            ],
            [
                'name' => 'Q18. Which short form is commonly written for millilitre?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 122 states: "We often write l for litre and ml for millilitre."',
                'options' => [
                    ['ml', true],
                    ['mm', false],
                    ['mg', false],
                    ['m', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): A 1 litre filled water bottle weighs around 800 g to 1000 g. Reason (R): 1 litre of water weighs close to 1 kg (1000 g).',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true and R is the correct explanation of A.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
            ],
            [
                'name' => 'Q20. Assertion (A): Ten 100 ml bottles are needed to fill a 1 l bottle. Reason (R): 1 l = 500 ml.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is true (10 × 100 ml = 1000 ml = 1 l), but R is false because 1 l = 1000 ml.',
                'options' => [
                    ['A is true, but R is false', true],
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is false, but R is true', false],
                ],
            ],

            // Section B: Very Short Answer (Q21–Q25)
            [
                'name' => 'Q21. Write the number of 250 g packets needed to make: (a) 500 g and (b) 1 kg.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 2 packets; (b) 4 packets.',
                'options' => [
                    ['(a) 2 packets, (b) 4 packets', true],
                    ['(a) 4 packets, (b) 8 packets', false],
                    ['(a) 1 packet, (b) 2 packets', false],
                    ['(a) 5 packets, (b) 10 packets', false],
                ],
            ],
            [
                'name' => 'Q22. How many 10 g erasers will weigh the same as 250 g of sugar?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '250 g ÷ 10 g = 25 erasers.',
                'options' => [
                    ['25 erasers', true],
                    ['10 erasers', false],
                    ['20 erasers', false],
                    ['50 erasers', false],
                ],
            ],
            [
                'name' => 'Q23. Name any four measuring cans used for measuring milk as shown on page 127.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'The milk measuring cans shown are 50 ml, 100 ml, 200 ml, 500 ml, and 1000 ml (any four).',
                'options' => [
                    ['50 ml, 100 ml, 200 ml, 500 ml (also 1000 ml)', true],
                    ['15 ml, 30 ml, 45 ml, 60 ml', false],
                    ['2 kg, 5 kg, 10 kg, 20 kg', false],
                    ['300 ml, 600 ml, 700 ml, 900 ml', false],
                ],
            ],
            [
                'name' => 'Q24. How many 250 ml measures are there in: (a) 1/2 l and (b) 750 ml?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 500 ÷ 250 = 2; (b) 750 ÷ 250 = 3.',
                'options' => [
                    ['(a) 2, (b) 3', true],
                    ['(a) 3, (b) 4', false],
                    ['(a) 2, (b) 4', false],
                    ['(a) 4, (b) 3', false],
                ],
            ],
            [
                'name' => 'Q25. How many 1 kg packets are in: (a) 20 kg and (b) 50 kg?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 20 packets; (b) 50 packets.',
                'options' => [
                    ['(a) 20 packets, (b) 50 packets', true],
                    ['(a) 10 packets, (b) 25 packets', false],
                    ['(a) 2 packets, (b) 5 packets', false],
                    ['(a) 200 packets, (b) 500 packets', false],
                ],
            ],

            // Section C: Short Answer (Q26–Q31)
            [
                'name' => 'Q26. How many packets of each weight are needed to make 1 kg: (a) 500 g, (b) 250 g, and (c) 100 g?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 2 packets of 500 g; (b) 4 packets of 250 g; (c) 10 packets of 100 g.',
                'options' => [
                    ['(a) 2, (b) 4, (c) 10', true],
                    ['(a) 4, (b) 2, (c) 10', false],
                    ['(a) 2, (b) 5, (c) 20', false],
                    ['(a) 5, (b) 4, (c) 10', false],
                ],
            ],
            [
                'name' => 'Q27. State the convenient unit (Kilograms or Grams) for each object: (a) A wooden table, (b) A pushpin (thumbtack), (c) A pen, (d) A baby, (e) A paperclip, (f) A refrigerator.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Kilograms: wooden table, baby, refrigerator. Grams: pushpin, pen, paperclip.',
                'options' => [
                    ['Kilograms: table, baby, refrigerator; Grams: pushpin, pen, paperclip', true],
                    ['Kilograms: pushpin, baby, refrigerator; Grams: table, pen, paperclip', false],
                    ['Kilograms: table, pen, refrigerator; Grams: pushpin, baby, paperclip', false],
                    ['Kilograms: table, baby; Grams: refrigerator, pushpin, pen, paperclip', false],
                ],
            ],
            [
                'name' => 'Q28. Find how many 10 ml dosing cups fill: (a) a 100 ml bottle, (b) a 250 ml glass, and (c) a 500 ml vessel.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 100 ÷ 10 = 10; (b) 250 ÷ 10 = 25; (c) 500 ÷ 10 = 50.',
                'options' => [
                    ['(a) 10, (b) 25, (c) 50', true],
                    ['(a) 10, (b) 20, (c) 50', false],
                    ['(a) 5, (b) 25, (c) 100', false],
                    ['(a) 10, (b) 50, (c) 100', false],
                ],
            ],
            [
                'name' => 'Q29. Match these objects with their estimated weights (page 121): (a) A pen, (b) A wooden chair, (c) A tiger.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) A pen: 10 g to 15 g; (b) A wooden chair: 6 kg to 10 kg; (c) A tiger: 150 kg to 300 kg.',
                'options' => [
                    ['(a) 10 g to 15 g, (b) 6 kg to 10 kg, (c) 150 kg to 300 kg', true],
                    ['(a) 1 g to 5 g, (b) 3 kg to 5 kg, (c) >1000 kg', false],
                    ['(a) 10 g to 15 g, (b) 15 kg, (c) 6 kg to 10 kg', false],
                    ['(a) 800 g to 1000 g, (b) 6 kg to 10 kg, (c) 150 kg to 300 kg', false],
                ],
            ],
            [
                'name' => 'Q30. A customer buys 1 l of perfumed oil from Mr Krishna. How many bottles will she get if each bottle holds: (a) 500 ml, (b) 200 ml, or (c) 100 ml?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 1000 ÷ 500 = 2; (b) 1000 ÷ 200 = 5; (c) 1000 ÷ 100 = 10.',
                'options' => [
                    ['(a) 2 bottles, (b) 5 bottles, (c) 10 bottles', true],
                    ['(a) 2 bottles, (b) 4 bottles, (c) 10 bottles', false],
                    ['(a) 4 bottles, (b) 5 bottles, (c) 20 bottles', false],
                    ['(a) 2 bottles, (b) 10 bottles, (c) 20 bottles', false],
                ],
            ],
            [
                'name' => 'Q31. A bucket has 2 l of water. If 250 ml of water is poured out 3 times, how much water is left in the bucket in ml and in litres/ml?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '3 × 250 ml = 750 ml poured out. Remaining = 2000 ml − 750 ml = 1250 ml = 1 l 250 ml.',
                'options' => [
                    ['1250 ml (1 l 250 ml)', true],
                    ['1750 ml (1 l 750 ml)', false],
                    ['1500 ml (1 l 500 ml)', false],
                    ['750 ml', false],
                ],
            ],

            // Section D: Long Answer (Q32–Q35)
            [
                'name' => 'Q32. Convert and solve: (a) 2 kg 500 g into grams; (b) 1 kg 250 g into grams; (c) How many 250 g packets are needed to make 2 kg?; (d) How many 500 g packets are needed to make 3 kg?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 2500 g; (b) 1250 g; (c) 2000 ÷ 250 = 8 packets; (d) 3000 ÷ 500 = 6 packets.',
                'options' => [
                    ['(a) 2500 g, (b) 1250 g, (c) 8 packets, (d) 6 packets', true],
                    ['(a) 2050 g, (b) 1025 g, (c) 4 packets, (d) 3 packets', false],
                    ['(a) 2500 g, (b) 1250 g, (c) 10 packets, (d) 6 packets', false],
                    ['(a) 250 g, (b) 125 g, (c) 8 packets, (d) 12 packets', false],
                ],
            ],
            [
                'name' => 'Q33. Find the number of bottles needed to fill 1 l (1000 ml) using each bottle size: (a) 500 ml, (b) 250 ml, (c) 100 ml, (d) 50 ml, and (e) 10 ml.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 2; (b) 4; (c) 10; (d) 20; (e) 100.',
                'options' => [
                    ['(a) 2, (b) 4, (c) 10, (d) 20, (e) 100', true],
                    ['(a) 2, (b) 5, (c) 10, (d) 20, (e) 50', false],
                    ['(a) 4, (b) 8, (c) 10, (d) 25, (e) 100', false],
                    ['(a) 2, (b) 4, (c) 20, (d) 40, (e) 100', false],
                ],
            ],
            [
                'name' => 'Q34. On a pan balance (page 118), compare: (i) Left pan: 6 soap bars of 200 g each vs Right pan: 1 kg salt; (ii) Left pan: 5 chocolates of 100 g each vs Right pan: 1 kg salt; (iii) Left pan: 3 tea-leaf packets of 250 g each vs Right pan: 1 kg salt. State the weight on each left pan and which way each balance tilts.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(i) Left = 1200 g > 1000 g (tilts left); (ii) Left = 500 g < 1000 g (tilts right); (iii) Left = 750 g < 1000 g (tilts right).',
                'options' => [
                    ['(i) 1200 g, tilts left; (ii) 500 g, tilts right; (iii) 750 g, tilts right', true],
                    ['(i) 1000 g, balanced; (ii) 500 g, tilts left; (iii) 750 g, tilts right', false],
                    ['(i) 1200 g, tilts right; (ii) 500 g, tilts right; (iii) 750 g, tilts left', false],
                    ['(i) 1200 g, tilts left; (ii) 600 g, tilts right; (iii) 1000 g, balanced', false],
                ],
            ],
            [
                'name' => 'Q35. A family consumes 12 kg atta, 8 kg rice, 3 kg pulses, and 2 kg sugar in a month. (a) Find the total monthly consumption of all four items in kg. (b) Convert the total into grams. (c) How much more atta than pulses does the family consume?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 12 + 8 + 3 + 2 = 25 kg. (b) 25 × 1000 = 25,000 g. (c) 12 − 3 = 9 kg.',
                'options' => [
                    ['(a) 25 kg, (b) 25,000 g, (c) 9 kg', true],
                    ['(a) 24 kg, (b) 24,000 g, (c) 9 kg', false],
                    ['(a) 25 kg, (b) 2,500 g, (c) 5 kg', false],
                    ['(a) 23 kg, (b) 23,000 g, (c) 4 kg', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Sweet Shop Orders): Mr Shrinathan packs 1 kg of Kaju-katli into boxes for two customers: Mrs Khan wants 100 g boxes and Mr Patel wants 50 g boxes. Answer: (i) How many boxes does Mrs Khan get? (ii) How many boxes does Mr Patel get? (iii) How many more boxes does Mr Patel get than Mrs Khan?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 1000 ÷ 100 = 10 boxes. (ii) 1000 ÷ 50 = 20 boxes. (iii) 20 − 10 = 10 more boxes.',
                'options' => [
                    ['(i) 10 boxes, (ii) 20 boxes, (iii) 10 more boxes', true],
                    ['(i) 5 boxes, (ii) 10 boxes, (iii) 5 more boxes', false],
                    ['(i) 10 boxes, (ii) 25 boxes, (iii) 15 more boxes', false],
                    ['(i) 20 boxes, (ii) 10 boxes, (iii) 10 more boxes', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Milk Measuring Cans): A milkman uses 500 ml, 200 ml, 100 ml, and 50 ml cans to measure milk. Answer: (i) If a customer wants 700 ml of milk using the fewest cans, which two cans should he use? (ii) How many times must he use a 200 ml can to measure 1 l of milk? (iii) How many 50 ml cans make 250 ml?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 500 ml + 200 ml = 700 ml. (ii) 1000 ÷ 200 = 5 times. (iii) 250 ÷ 50 = 5 cans.',
                'options' => [
                    ['(i) 500 ml and 200 ml, (ii) 5 times, (iii) 5 cans', true],
                    ['(i) 500 ml and 100 ml, (ii) 4 times, (iii) 5 cans', false],
                    ['(i) 500 ml and 200 ml, (ii) 5 times, (iii) 10 cans', false],
                    ['(i) 200 ml and 100 ml, (ii) 10 times, (iii) 4 cans', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Dosing Cup & Dropper): A child uses a 1 ml dropper and a 10 ml dosing cup for medicine. Answer: (i) How many 1 ml droppers fill one 10 ml dosing cup? (ii) How many 10 ml dosing cups fill a 100 ml medicine bottle? (iii) If a dose is 5 ml twice a day, how many ml of medicine is taken in 1 day?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 10 droppers. (ii) 100 ÷ 10 = 10 cups. (iii) 5 ml × 2 = 10 ml.',
                'options' => [
                    ['(i) 10 droppers, (ii) 10 cups, (iii) 10 ml', true],
                    ['(i) 5 droppers, (ii) 10 cups, (iii) 5 ml', false],
                    ['(i) 10 droppers, (ii) 25 cups, (iii) 15 ml', false],
                    ['(i) 100 droppers, (ii) 10 cups, (iii) 10 ml', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Weigh It, Pour It, Board Set-2', $questions);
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
