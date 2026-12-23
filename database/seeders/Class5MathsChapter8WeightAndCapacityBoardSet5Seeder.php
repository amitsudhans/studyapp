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

class Class5MathsChapter8WeightAndCapacityBoardSet5Seeder extends Seeder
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

        $questions = [
            // Section A: MCQs (Q1-Q18) & Assertion-Reason (Q19-Q20)
            [
                'name' => 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)',
                'description' => 'Q1. Which of the following items from the "Check! Check!" table has a realistic weight?',
                'marks' => 1,
                'solution' => 'A water bottle weighing 650 g (or Bed 60 kg, Rice Bag 5 kg) is realistic, whereas 40 g for an iron almirah, 30 g for a sofa, and 50 g for a refrigerator are too small.',
                'options' => [
                    ['Water Bottle: 650 g', true],
                    ['Iron Almirah: 40 g', false],
                    ['Sofa: 30 g', false],
                    ['Refrigerator: 50 g', false],
                ],
            ],
            [
                'name' => 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)',
                'description' => 'Q2. How many grams are equal to 30 kg?',
                'marks' => 1,
                'solution' => '1 kg = 1,000 g, so 30 kg = 30 × 1,000 g = 30,000 g.',
                'options' => [
                    ['30,000 g', true],
                    ['3,000 g', false],
                    ['300 g', false],
                    ['3,00,000 g', false],
                ],
            ],
            [
                'name' => 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)',
                'description' => 'Q3. Convert 3 kg 300 g into grams.',
                'marks' => 1,
                'solution' => '3 kg 300 g = 3,000 g + 300 g = 3,300 g.',
                'options' => [
                    ['3,300 g', true],
                    ['3,030 g', false],
                    ['330 g', false],
                    ['30,300 g', false],
                ],
            ],
            [
                'name' => 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)',
                'description' => 'Q4. Which comparison is correct?',
                'marks' => 1,
                'solution' => '5 kg 50 g = 5,050 g and 4 kg 500 g = 4,500 g. Clearly, 5,050 g > 4,500 g.',
                'options' => [
                    ['5 kg 50 g > 4 kg 500 g', true],
                    ['1 kg 600 g < 1 kg 60 g', false],
                    ['2 kg 500 g < 1 kg 600 g', false],
                    ['10 kg 35 g > 10,035 g', false],
                ],
            ],
            [
                'name' => 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)',
                'description' => 'Q5. The approximate weight of an ant is about:',
                'marks' => 1,
                'solution' => 'Very light objects like ants weigh around 1–5 mg.',
                'options' => [
                    ['1–5 mg', true],
                    ['1–5 g', false],
                    ['1–5 kg', false],
                    ['1–5 quintals', false],
                ],
            ],
            [
                'name' => 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)',
                'description' => 'Q6. Convert 31 g into milligrams.',
                'marks' => 1,
                'solution' => '1 g = 1,000 mg, so 31 g = 31 × 1,000 mg = 31,000 mg.',
                'options' => [
                    ['31,000 mg', true],
                    ['3,100 mg', false],
                    ['310 mg', false],
                    ['3,10,000 mg', false],
                ],
            ],
            [
                'name' => 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)',
                'description' => 'Q7. Which comparison is correct?',
                'marks' => 1,
                'solution' => '2,010 mg < 2 g 100 mg (since 2 g 100 mg = 2,100 mg).',
                'options' => [
                    ['2,010 mg < 2 g 100 mg', true],
                    ['9,000 mg > 90 g', false],
                    ['5,000 g > 7,500 g', false],
                    ['16 g 50 mg > 50 g 16 mg', false],
                ],
            ],
            [
                'name' => 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)',
                'description' => 'Q8. How many tonnes equal 8,000 kg?',
                'marks' => 1,
                'solution' => '1 tonne = 1,000 kg, so 8,000 kg = 8 tonnes.',
                'options' => [
                    ['8 tonnes', true],
                    ['80 tonnes', false],
                    ['800 tonnes', false],
                    ['0.8 tonnes', false],
                ],
            ],
            [
                'name' => 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)',
                'description' => 'Q9. What is the sum of 2 kg 100 g and 3 kg 950 g?',
                'marks' => 1,
                'solution' => '2 kg + 3 kg = 5 kg; 100 g + 950 g = 1,050 g = 1 kg 50 g. Total = 6 kg 50 g.',
                'options' => [
                    ['6 kg 50 g', true],
                    ['5 kg 50 g', false],
                    ['6 kg 500 g', false],
                    ['5 kg 950 g', false],
                ],
            ],
            [
                'name' => 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)',
                'description' => 'Q10. A box of books weighs 14 kg 750 g. If 10 kg 500 g of books are removed, what weight remains?',
                'marks' => 1,
                'solution' => '14 kg 750 g − 10 kg 500 g = 4 kg 250 g.',
                'options' => [
                    ['4 kg 250 g', true],
                    ['4 kg 750 g', false],
                    ['3 kg 250 g', false],
                    ['25 kg 250 g', false],
                ],
            ],
            [
                'name' => 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)',
                'description' => 'Q11. A recipe for 4 people needs 500 g of a dish ingredient. How much is needed for 8 people?',
                'marks' => 1,
                'solution' => '8 people is twice 4 people, so 2 × 500 g = 1,000 g (or 1 kg).',
                'options' => [
                    ['1,000 g', true],
                    ['750 g', false],
                    ['1,500 g', false],
                    ['2,000 g', false],
                ],
            ],
            [
                'name' => 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)',
                'description' => 'Q12. Ramiz pours two 500 ml bottles of water into a jug. How much water is in the jug?',
                'marks' => 1,
                'solution' => '500 ml + 500 ml = 1,000 ml = 1 l.',
                'options' => [
                    ['1,000 ml (1 l)', true],
                    ['500 ml', false],
                    ['1,500 ml', false],
                    ['2,000 ml', false],
                ],
            ],
            [
                'name' => 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)',
                'description' => 'Q13. Dev drinks 1 l of water in the morning and 500 ml in the afternoon on Sunday. How much water does he drink in millilitres?',
                'marks' => 1,
                'solution' => '1 l + 500 ml = 1,000 ml + 500 ml = 1,500 ml.',
                'options' => [
                    ['1,500 ml', true],
                    ['1,050 ml', false],
                    ['501 ml', false],
                    ['2,000 ml', false],
                ],
            ],
            [
                'name' => 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)',
                'description' => 'Q14. Convert 3 l 8 ml into millilitres.',
                'marks' => 1,
                'solution' => '3 l 8 ml = 3,000 ml + 8 ml = 3,008 ml.',
                'options' => [
                    ['3,008 ml', true],
                    ['3,080 ml', false],
                    ['3,800 ml', false],
                    ['308 ml', false],
                ],
            ],
            [
                'name' => 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)',
                'description' => 'Q15. Convert 8 l 86 ml into millilitres.',
                'marks' => 1,
                'solution' => '8 l 86 ml = 8,000 ml + 86 ml = 8,086 ml.',
                'options' => [
                    ['8,086 ml', true],
                    ['8,860 ml', false],
                    ['886 ml', false],
                    ['80,086 ml', false],
                ],
            ],
            [
                'name' => 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)',
                'description' => 'Q16. Which capacity comparison is true?',
                'marks' => 1,
                'solution' => '5 l 600 ml = 5,600 ml, which is greater than 5,400 ml.',
                'options' => [
                    ['5 l 600 ml > 5,400 ml', true],
                    ['10 l 100 ml < 1 l 600 ml', false],
                    ['4 l 50 ml > 4 l 500 ml', false],
                    ['3 l 600 ml > 3,600 ml', false],
                ],
            ],
            [
                'name' => 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)',
                'description' => 'Q17. A 3 l milk vessel is filled using 8 full pours of a 360 ml bottle plus a little extra milk. How much extra milk is needed to reach 3 l?',
                'marks' => 1,
                'solution' => '8 × 360 ml = 2,880 ml. Extra needed = 3,000 ml − 2,880 ml = 120 ml.',
                'options' => [
                    ['120 ml', true],
                    ['220 ml', false],
                    ['180 ml', false],
                    ['80 ml', false],
                ],
            ],
            [
                'name' => 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)',
                'description' => 'Q18. 8 packets of buttermilk each contain 1 l 75 ml. What is the total quantity of buttermilk?',
                'marks' => 1,
                'solution' => '8 × 1 l = 8 l; 8 × 75 ml = 600 ml. Total = 8 l 600 ml.',
                'options' => [
                    ['8 l 600 ml', true],
                    ['8 l 75 ml', false],
                    ['8 l 60 ml', false],
                    ['9 l 600 ml', false],
                ],
            ],
            [
                'name' => 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)',
                'description' => 'Q19. Assertion (A): 800 mg + 88 mg is equal to 880 mg + 8 mg. Reason (R): Both expressions add up to 888 mg.',
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R explains A because 800 + 88 = 888 and 880 + 8 = 888.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', false],
                ],
            ],
            [
                'name' => 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)',
                'description' => 'Q20. Assertion (A): 100 kg equals 1 tonne. Reason (R): 1 quintal equals 100 kg, and 10 quintals equal 1 tonne.',
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (100 kg = 1 quintal, while 1,000 kg = 1 tonne), and R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', true],
                ],
            ],

            // Section B: Very Short Answer (VSA) (Q21-Q25)
            [
                'name' => 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)',
                'description' => 'Q21. Convert 3 kg 500 g and 2 kg 250 g into grams.',
                'marks' => 2,
                'solution' => '3 kg 500 g = 3,500 g; 2 kg 250 g = 2,250 g.',
                'options' => [
                    ['3,500 g and 2,250 g', true],
                    ['3,050 g and 2,025 g', false],
                    ['350 g and 225 g', false],
                    ['3,500 g and 2,520 g', false],
                ],
            ],
            [
                'name' => 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)',
                'description' => 'Q22. Convert 12 g and 20 g into milligrams.',
                'marks' => 2,
                'solution' => '12 g = 12,000 mg; 20 g = 20,000 mg.',
                'options' => [
                    ['12,000 mg and 20,000 mg', true],
                    ['1,200 mg and 2,000 mg', false],
                    ['120 mg and 200 mg', false],
                    ['12,000 mg and 2,000 mg', false],
                ],
            ],
            [
                'name' => 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)',
                'description' => 'Q23. Compare: (i) 10 kg 35 g ___ 10,035 g, and (ii) 1 kg 600 g ___ 1,700 g.',
                'marks' => 2,
                'solution' => '10 kg 35 g = 10,035 g (=); 1 kg 600 g = 1,600 g < 1,700 g (<).',
                'options' => [
                    ['(i) =, (ii) <', true],
                    ['(i) >, (ii) <', false],
                    ['(i) =, (ii) >', false],
                    ['(i) <, (ii) =', false],
                ],
            ],
            [
                'name' => 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)',
                'description' => 'Q24. Add 17 kg 900 g and 12 kg 700 g.',
                'marks' => 2,
                'solution' => '17 kg + 12 kg = 29 kg; 900 g + 700 g = 1,600 g = 1 kg 600 g. Total = 30 kg 600 g.',
                'options' => [
                    ['30 kg 600 g', true],
                    ['29 kg 600 g', false],
                    ['30 kg 200 g', false],
                    ['29 kg 160 g', false],
                ],
            ],
            [
                'name' => 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)',
                'description' => 'Q25. Convert 12,000 ml into litres and 25 l into millilitres.',
                'marks' => 2,
                'solution' => '12,000 ml = 12 l; 25 l = 25,000 ml.',
                'options' => [
                    ['12 l and 25,000 ml', true],
                    ['120 l and 2,500 ml', false],
                    ['1.2 l and 25,000 ml', false],
                    ['12 l and 2,500 ml', false],
                ],
            ],

            // Section C: Short Answer (SA) (Q26-Q31)
            [
                'name' => 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)',
                'description' => 'Q26. Arrange the picnic fruits in descending order of weight: Apples (1 kg 250 g), Watermelon (3 kg), Pineapple (1 kg 750 g), Mangoes (2 kg).',
                'marks' => 3,
                'solution' => 'Descending order (heaviest to lightest): Watermelon (3 kg), Mangoes (2 kg), Pineapple (1 kg 750 g), Apples (1 kg 250 g).',
                'options' => [
                    ['Watermelon, Mangoes, Pineapple, Apples', true],
                    ['Apples, Pineapple, Mangoes, Watermelon', false],
                    ['Watermelon, Pineapple, Mangoes, Apples', false],
                    ['Mangoes, Watermelon, Pineapple, Apples', false],
                ],
            ],
            [
                'name' => 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)',
                'description' => 'Q27. Rathna bought 2 kg 500 g of vegetables and 1 kg 750 g of fruits. Find the total weight she carried and how much more the vegetables weighed than the fruits.',
                'marks' => 3,
                'solution' => 'Total = 2 kg 500 g + 1 kg 750 g = 4 kg 250 g. Difference = 2,500 g − 1,750 g = 750 g.',
                'options' => [
                    ['Total: 4 kg 250 g; Difference: 750 g', true],
                    ['Total: 3 kg 250 g; Difference: 750 g', false],
                    ['Total: 4 kg 250 g; Difference: 1 kg 250 g', false],
                    ['Total: 4 kg 750 g; Difference: 250 g', false],
                ],
            ],
            [
                'name' => 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)',
                'description' => 'Q28. If 1 g = 1,000 mg, convert 5 g and 25 g into milligrams, and compare 16 g 50 mg with 50 g 16 mg.',
                'marks' => 3,
                'solution' => '5 g = 5,000 mg; 25 g = 25,000 mg. Comparing 16 g 50 mg and 50 g 16 mg: 16 g 50 mg < 50 g 16 mg.',
                'options' => [
                    ['5,000 mg, 25,000 mg; 16 g 50 mg < 50 g 16 mg', true],
                    ['500 mg, 2,500 mg; 16 g 50 mg < 50 g 16 mg', false],
                    ['5,000 mg, 25,000 mg; 16 g 50 mg > 50 g 16 mg', false],
                    ['5,000 mg, 25,000 mg; 16 g 50 mg = 50 g 16 mg', false],
                ],
            ],
            [
                'name' => 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)',
                'description' => 'Q29. Convert 4,080 g into kilograms and grams, and 12,042 g into kilograms and grams.',
                'marks' => 3,
                'solution' => '4,080 g = 4 kg 80 g; 12,042 g = 12 kg 42 g.',
                'options' => [
                    ['4 kg 80 g and 12 kg 42 g', true],
                    ['4 kg 800 g and 12 kg 420 g', false],
                    ['40 kg 80 g and 120 kg 42 g', false],
                    ['4 kg 8 g and 12 kg 42 g', false],
                ],
            ],
            [
                'name' => 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)',
                'description' => 'Q30. Compare the capacities: (i) 10 l 100 ml ___ 1 l 600 ml, (ii) 3 l 600 ml ___ 3,600 ml, (iii) 4 l 50 ml ___ 4 l 500 ml.',
                'marks' => 3,
                'solution' => '(i) 10,100 ml > 1,600 ml (>); (ii) 3,600 ml = 3,600 ml (=); (iii) 4,050 ml < 4,500 ml (<).',
                'options' => [
                    ['(i) >, (ii) =, (iii) <', true],
                    ['(i) <, (ii) =, (iii) >', false],
                    ['(i) >, (ii) >, (iii) <', false],
                    ['(i) >, (ii) =, (iii) >', false],
                ],
            ],
            [
                'name' => 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)',
                'description' => 'Q31. A 3 l milk vessel needs 8 pours of a 360 ml bottle plus 120 ml extra to fill completely. If 3 l of milk costs ₹120, what is the cost of 1 l of milk and how much milk do 8 pours hold?',
                'marks' => 3,
                'solution' => '8 pours = 8 × 360 ml = 2,880 ml (2 l 880 ml). Cost of 1 l = ₹120 ÷ 3 = ₹40.',
                'options' => [
                    ['8 pours = 2,880 ml; 1 l costs ₹40', true],
                    ['8 pours = 2,800 ml; 1 l costs ₹40', false],
                    ['8 pours = 2,880 ml; 1 l costs ₹30', false],
                    ['8 pours = 2,980 ml; 1 l costs ₹45', false],
                ],
            ],

            // Section D: Long Answer (LA) (Q32-Q35)
            [
                'name' => 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)',
                'description' => 'Q32. Complete the conversions: (a) 5 kg = ___ g, (b) 10 kg = ___ g, (c) 6 kg = ___ g, (d) 5,000 kg = ___ quintals = ___ tonnes.',
                'marks' => 5,
                'solution' => '5 kg = 5,000 g; 10 kg = 10,000 g; 6 kg = 6,000 g; 5,000 kg = 50 quintals = 5 tonnes.',
                'options' => [
                    ['5,000 g; 10,000 g; 6,000 g; 50 quintals; 5 tonnes', true],
                    ['500 g; 1,000 g; 600 g; 5 quintals; 50 tonnes', false],
                    ['5,000 g; 10,000 g; 6,000 g; 500 quintals; 5 tonnes', false],
                    ['5,000 g; 10,000 g; 60,000 g; 50 quintals; 50 tonnes', false],
                ],
            ],
            [
                'name' => 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)',
                'description' => 'Q33. A shopkeeper has 65 kg of atta, uses 42 kg 275 g for langar, and receives 52 kg 500 g more. How much atta was left right after langar, and how much is there after the donation?',
                'marks' => 5,
                'solution' => 'After langar: 65 kg − 42 kg 275 g = 22 kg 725 g. After donation: 22 kg 725 g + 52 kg 500 g = 75 kg 225 g.',
                'options' => [
                    ['22 kg 725 g after langar; 75 kg 225 g after donation', true],
                    ['23 kg 725 g after langar; 76 kg 225 g after donation', false],
                    ['22 kg 275 g after langar; 74 kg 775 g after donation', false],
                    ['22 kg 725 g after langar; 74 kg 225 g after donation', false],
                ],
            ],
            [
                'name' => 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)',
                'description' => 'Q34. A farmer packs 4 sacks of potatoes weighing 10 kg 500 g each, and another farmer divides 4 kg 800 g of nuts equally into 4 packets. Find the total weight of the potato sacks and the weight of each nut packet.',
                'marks' => 5,
                'solution' => 'Potato sacks: 4 × 10 kg 500 g = 42 kg. Nut packet: 4,800 g ÷ 4 = 1,200 g = 1 kg 200 g.',
                'options' => [
                    ['Potato sacks: 42 kg; Each nut packet: 1 kg 200 g', true],
                    ['Potato sacks: 40 kg 500 g; Each nut packet: 1 kg 200 g', false],
                    ['Potato sacks: 42 kg; Each nut packet: 1 kg 400 g', false],
                    ['Potato sacks: 44 kg; Each nut packet: 1 kg 200 g', false],
                ],
            ],
            [
                'name' => 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)',
                'description' => 'Q35. A juice seller has 5 l of juice and fills 250 ml glasses at ₹25 each. How many glasses does 5 l fill? If 10 glasses remain unsold, how many glasses were sold, how much money was collected from sold glasses, and how much juice is left?',
                'marks' => 5,
                'solution' => 'Total glasses = 5,000 ÷ 250 = 20. Glasses sold = 20 − 10 = 10. Money collected = 10 × ₹25 = ₹250. Juice left = 10 × 250 ml = 2,500 ml = 2 l 500 ml.',
                'options' => [
                    ['20 glasses total; 10 sold for ₹250; 2 l 500 ml left', true],
                    ['20 glasses total; 10 sold for ₹500; 2 l 500 ml left', false],
                    ['25 glasses total; 15 sold for ₹375; 2 l 500 ml left', false],
                    ['20 glasses total; 10 sold for ₹250; 2 l left', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36-Q38)
            [
                'name' => 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)',
                'description' => 'Q36. Case Study 1 (Check! Check! Unit Audit): A list shows: Bed 60 kg, Iron Almirah 40 g, Rice Bag 5 kg, Sofa 30 g, Refrigerator 50 g, Bucket 1 kg 800 g, Water Bottle 650 g. Answer: (i) How many items have incorrect units?, (ii) Which three items have incorrect units?, (iii) What unit should replace g for those three items?',
                'marks' => 4,
                'solution' => '(i) 3 items have incorrect units. (ii) Iron Almirah, Sofa, and Refrigerator. (iii) kg should replace g.',
                'options' => [
                    ['(i) 3, (ii) Iron Almirah, Sofa, Refrigerator, (iii) kg', true],
                    ['(i) 2, (ii) Bed, Rice Bag, (iii) kg', false],
                    ['(i) 4, (ii) Bucket, Sofa, Refrigerator, Bed, (iii) mg', false],
                    ['(i) 3, (ii) Water Bottle, Bucket, Rice Bag, (iii) kg', false],
                ],
            ],
            [
                'name' => 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)',
                'description' => 'Q37. Case Study 2 (Scrap & Grocery): Nitesh earns ₹128 from 16 kg paper, ₹400 from 20 kg iron, and ₹60 from 10 kg plastic. Separately, a family buys Sugar ₹225 and Jaggery ₹70. Answer: (i) Nitesh’s total earnings, (ii) Difference between iron and plastic earnings, (iii) Combined cost of Sugar and Jaggery.',
                'marks' => 4,
                'solution' => '(i) ₹128 + ₹400 + ₹60 = ₹588. (ii) ₹400 − ₹60 = ₹340. (iii) ₹225 + ₹70 = ₹295.',
                'options' => [
                    ['(i) ₹588, (ii) ₹340, (iii) ₹295', true],
                    ['(i) ₹528, (ii) ₹340, (iii) ₹295', false],
                    ['(i) ₹588, (ii) ₹272, (iii) ₹285', false],
                    ['(i) ₹588, (ii) ₹340, (iii) ₹305', false],
                ],
            ],
            [
                'name' => 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)',
                'description' => 'Q38. Case Study 3 (Petrol Pump & Oil Bottles): At Kiran Petrol Pump, Truck filled 1,500 l, Bus 1,800 l, Car 500 l, Auto 96 l, Two-wheeler 125 l. Meanwhile, a shopkeeper divides 8 l 400 ml of oil into 7 equal bottles. Answer: (i) Difference between Bus and Truck fuel, (ii) Total fuel of Truck and Bus, (iii) Oil in each bottle.',
                'marks' => 4,
                'solution' => '(i) 1,800 − 1,500 = 300 l. (ii) 1,500 + 1,800 = 3,300 l. (iii) 8,400 ml ÷ 7 = 1,200 ml = 1 l 200 ml.',
                'options' => [
                    ['(i) 300 l, (ii) 3,300 l, (iii) 1 l 200 ml', true],
                    ['(i) 300 l, (ii) 3,200 l, (iii) 1 l 200 ml', false],
                    ['(i) 200 l, (ii) 3,300 l, (iii) 1 l 400 ml', false],
                    ['(i) 300 l, (ii) 3,300 l, (iii) 1 l 20 ml', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Weight and Capacity, Board Set-5', $questions);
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
                    ['name' => $qData['description'], 'standard_id' => $standard->id, 'subject_id' => $subject->id, 'chapter_id' => $chapter->id],
                    ['description' => $qData['name'], 'type' => 1, 'marks' => $qData['marks'], 'status' => 1, 'created_by' => $admin->id, 'solution' => $qData['solution']]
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
