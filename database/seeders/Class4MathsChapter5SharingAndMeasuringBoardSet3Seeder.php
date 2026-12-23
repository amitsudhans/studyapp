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

class Class4MathsChapter5SharingAndMeasuringBoardSet3Seeder extends Seeder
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
            ['name' => 'Chapter 5: Sharing and Measuring', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => 'Q1. What fraction of a drawing sheet is equal to 2/4?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2/4 = 1/2 (one half).',
                'options' => [
                    ['1/2', true],
                    ['1/4', false],
                    ['1/3', false],
                    ['3/4', false],
                ],
            ],
            [
                'name' => 'Q2. How many quarters make 1 whole?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 quarters (4/4) make 1 whole.',
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['3', false],
                    ['5', false],
                ],
            ],
            [
                'name' => 'Q3. How many pieces of 1/5 make 1 whole dhokla?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5 pieces of 1/5 make 5/5 = 1 whole.',
                'options' => [
                    ['5', true],
                    ['4', false],
                    ['6', false],
                    ['3', false],
                ],
            ],
            [
                'name' => 'Q4. If both Idha and Vinayak give their 1/5 shares of dhokla to Sumedha (who also has 1/5), what is Sumedha\'s total share?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/5 + 1/5 + 1/5 = 3/5.',
                'options' => [
                    ['3/5', true],
                    ['2/5', false],
                    ['4/5', false],
                    ['1/5', false],
                ],
            ],
            [
                'name' => 'Q5. When 1 whole dhokla is shared equally among 8 people, each person gets:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Each person gets 1/8.',
                'options' => [
                    ['1/8', true],
                    ['1/6', false],
                    ['1/4', false],
                    ['1/9', false],
                ],
            ],
            [
                'name' => 'Q6. Which is SMALLER: 1/8 or 1/6?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/8 < 1/6.',
                'options' => [
                    ['1/8', true],
                    ['1/6', false],
                    ['Both are equal', false],
                    ['Cannot compare', false],
                ],
            ],
            [
                'name' => 'Q7. In a 7-part flower garden, Mogra is planted in 5/7 and Hibiscus in the rest. What fraction is Hibiscus?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '7/7 − 5/7 = 2/7.',
                'options' => [
                    ['2/7', true],
                    ['5/7', false],
                    ['1/7', false],
                    ['3/7', false],
                ],
            ],
            [
                'name' => 'Q8. A dosa is ordered with 2/3 Spicy onion and the rest Classic potato. What fraction is Classic potato?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3/3 − 2/3 = 1/3.',
                'options' => [
                    ['1/3', true],
                    ['2/3', false],
                    ['1/2', false],
                    ['1/4', false],
                ],
            ],
            [
                'name' => 'Q9. Meena has 8 diyas. If she colours 1/2 of them red, how many diyas are red?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/2 of 8 = 8 ÷ 2 = 4 diyas.',
                'options' => [
                    ['4 diyas', true],
                    ['2 diyas', false],
                    ['6 diyas', false],
                    ['8 diyas', false],
                ],
            ],
            [
                'name' => 'Q10. There are 12 cookies shared equally among 4 children. How many cookies does each child get?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '12 ÷ 4 = 3 cookies.',
                'options' => [
                    ['3 cookies', true],
                    ['4 cookies', false],
                    ['2 cookies', false],
                    ['6 cookies', false],
                ],
            ],
            [
                'name' => 'Q11. There are 16 barfis in a box. How many barfis are in 1/4 of the box?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '16 ÷ 4 = 4 barfis.',
                'options' => [
                    ['4 barfis', true],
                    ['8 barfis', false],
                    ['2 barfis', false],
                    ['16 barfis', false],
                ],
            ],
            [
                'name' => 'Q12. If Mohan\'s ribbon is 3 cm long and it is 1/4 as long as Rohan\'s ribbon, how long is Rohan\'s ribbon?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 × 3 cm = 12 cm.',
                'options' => [
                    ['12 cm', true],
                    ['6 cm', false],
                    ['9 cm', false],
                    ['15 cm', false],
                ],
            ],
            [
                'name' => 'Q13. Which fraction is equivalent to 1/3?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/3 = 2/6.',
                'options' => [
                    ['2/6', true],
                    ['2/4', false],
                    ['3/6', false],
                    ['1/6', false],
                ],
            ],
            [
                'name' => 'Q14. How many pieces of 1/10 make 1 complete whole?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 pieces of 1/10 make 10/10 = 1 whole.',
                'options' => [
                    ['10', true],
                    ['5', false],
                    ['8', false],
                    ['20', false],
                ],
            ],
            [
                'name' => 'Q15. On page 78 (Q2), Kishore says the shaded triangle in the diamond is 1/4 while Ameena says 1/3. Who is correct?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Kishore (1/4) is correct because the shaded triangle is 1 of 4 equal triangles in the diamond.',
                'options' => [
                    ['Kishore (1/4)', true],
                    ['Ameena (1/3)', false],
                    ['Both are correct', false],
                    ['Neither is correct', false],
                ],
            ],
            [
                'name' => 'Q16. On page 79 (Q3), in the middle 3×3 grid, 3 out of 9 equal squares are shaded green. What fraction is shaded?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3/9 = 1/3.',
                'options' => [
                    ['3/9 (or 1/3)', true],
                    ['1/2', false],
                    ['1/6', false],
                    ['2/3', false],
                ],
            ],
            [
                'name' => 'Q17. On page 79 (Q4), a chevron design has 6 blue tiles and 3 green tiles (9 equal tiles total). What fraction is blue?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6/9 = 2/3.',
                'options' => [
                    ['6/9 (or 2/3)', true],
                    ['3/9 (or 1/3)', false],
                    ['1/2', false],
                    ['4/9', false],
                ],
            ],
            [
                'name' => 'Q18. Which fraction of a circle is shaded if you divide it into 6 equal parts and shade 4 parts?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 out of 6 equal parts = 4/6 (or 2/3).',
                'options' => [
                    ['4/6 (or 2/3)', true],
                    ['2/6', false],
                    ['4/8', false],
                    ['6/4', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 2/3 is greater than 1/2. Reason (R): On the fraction chart, two 1/3 pieces together are longer than one 1/2 piece.',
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
                'name' => 'Q20. Assertion (A): If 12 cookies are shared among 6 children, each gets 1/2 of the cookies. Reason (R): Sharing 12 cookies equally among 6 children gives 1/6 of the cookies (2 cookies) to each child.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Assertion A is false (each gets 1/6, not 1/2), while Reason R is true.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', false],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', true],
                ],
            ],

            // Section B: VSA (Q21–Q25)
            [
                'name' => 'Q21. Write the fraction for each part when an object is divided equally into: (a) 4 parts, (b) 5 parts.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 1/4 (quarter); (b) 1/5 (one-fifth).',
                'options' => [
                    ['(a) 1/4, (b) 1/5', true],
                    ['(a) 4/1, (b) 5/1', false],
                    ['(a) 1/2, (b) 1/3', false],
                    ['(a) 1/4, (b) 1/6', false],
                ],
            ],
            [
                'name' => 'Q22. How many pieces of 1/6 make a complete dhokla? What fraction is 3 pieces of 1/6?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '6 pieces of 1/6 make 1 whole. 3 pieces of 1/6 = 3/6 = 1/2.',
                'options' => [
                    ['6 pieces make 1 whole; 3 pieces = 3/6 (or 1/2)', true],
                    ['3 pieces make 1 whole; 3 pieces = 1/6', false],
                    ['6 pieces make 1 whole; 3 pieces = 1/3', false],
                    ['8 pieces make 1 whole; 3 pieces = 3/8', false],
                ],
            ],
            [
                'name' => 'Q23. Find: (a) 1/5 of 15 pots, (b) 1/4 of 16 barfis.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 3 pots; (b) 4 barfis.',
                'options' => [
                    ['(a) 3 pots, (b) 4 barfis', true],
                    ['(a) 5 pots, (b) 4 barfis', false],
                    ['(a) 3 pots, (b) 8 barfis', false],
                    ['(a) 1 pot, (b) 1 barfi', false],
                ],
            ],
            [
                'name' => 'Q24. Write two fractions equivalent to 1/3 and two fractions equivalent to 1/2.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '1/3 = 2/6 = 4/12; 1/2 = 2/4 = 4/8.',
                'options' => [
                    ['1/3 = 2/6 = 4/12; 1/2 = 2/4 = 4/8', true],
                    ['1/3 = 2/3 = 3/3; 1/2 = 2/2 = 3/2', false],
                    ['1/3 = 1/6 = 1/12; 1/2 = 1/4 = 1/8', false],
                    ['1/3 = 2/4 = 4/8; 1/2 = 2/6 = 4/12', false],
                ],
            ],
            [
                'name' => 'Q25. On page 78 (Q1), Bablu\'s 1st square has 4 equal wavy vertical strips with 1 shaded, and his 4th square has 4 equal triangles with 1 shaded. Write the shaded fraction for both.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Both have 1 out of 4 equal parts shaded, so both are 1/4.',
                'options' => [
                    ['1/4 and 1/4', true],
                    ['1/3 and 1/4', false],
                    ['1/2 and 1/4', false],
                    ['1/4 and 1/2', false],
                ],
            ],

            // Section C: SA (Q26–Q31)
            [
                'name' => 'Q26. Explain why 1/2 and 2/4 of the same paper are equal, and name two other fractions equal to 1/2 from the Fraction Chart.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Splitting each half into 2 equal quarters makes 2 quarters cover the exact same area as 1 half (1/2 = 2/4). Other equivalent fractions: 3/6, 4/8, 5/10.',
                'options' => [
                    ['2 quarters cover the same area as 1 half (1/2 = 2/4); other examples: 3/6, 4/8, 5/10', true],
                    ['2/4 is bigger than 1/2; examples: 2/3, 3/4', false],
                    ['1/2 is equal to 1/4 and 1/8', false],
                    ['Only 2/4 is equal to 1/2', false],
                ],
            ],
            [
                'name' => 'Q27. Compare these fraction pairs using < or > and explain why: (a) 1/4 ___ 1/5, (b) 1/6 ___ 1/8, (c) 1/9 ___ 1/6.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 1/4 > 1/5, (b) 1/6 > 1/8, (c) 1/9 < 1/6. Reason: For the same whole, dividing into fewer equal parts gives larger pieces.',
                'options' => [
                    ['(a) >, (b) >, (c) <; fewer equal parts give larger pieces', true],
                    ['(a) <, (b) <, (c) >; more parts give larger pieces', false],
                    ['(a) >, (b) <, (c) <', false],
                    ['(a) =, (b) =, (c) =', false],
                ],
            ],
            [
                'name' => 'Q28. In Idha\'s 5-part garden, write the Rose fraction as she replaces Lily, then Mogra, then Jasmine, and finally Marigold with Rose.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '1/5 (start) → 2/5 (replaces Lily) → 3/5 (replaces Mogra) → 4/5 (replaces Jasmine) → 5/5 (complete garden).',
                'options' => [
                    ['1/5 → 2/5 → 3/5 → 4/5 → 5/5 (complete garden)', true],
                    ['1/5 → 1/4 → 1/3 → 1/2 → 1/1', false],
                    ['1/5 → 2/10 → 3/15 → 4/20 → 5/25', false],
                    ['2/5 → 4/5 → 6/5', false],
                ],
            ],
            [
                'name' => 'Q29. For the 4-topping dosa (1/4 each: Classic potato, Spicy onion, Chilly paneer, Tangy tomato) and the 8-slice dosa with 2 slices Tangy tomato, 3 slices Classic potato, 3 slices Spicy onion, write the fractions.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '4-topping dosa: 1/4 each. 8-slice dosa: Tangy tomato = 2/8 (1/4), Classic potato = 3/8, Spicy onion = 3/8.',
                'options' => [
                    ['4-topping: 1/4 each; 8-slice: Tangy tomato 2/8 (1/4), Classic potato 3/8, Spicy onion 3/8', true],
                    ['4-topping: 1/2 each; 8-slice: 1/8, 3/8, 4/8', false],
                    ['8-slice: 2/6, 3/6, 1/6', false],
                    ['All toppings are 1/8', false],
                ],
            ],
            [
                'name' => 'Q30. Solve: (a) 1/4 of 8 diyas, (b) 1/3 of 9 friends, (c) 1/5 of 15 flower pots, (d) 1/4 of 16 barfis.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 2 diyas, (b) 3 friends, (c) 3 pots, (d) 4 barfis.',
                'options' => [
                    ['(a) 2 diyas, (b) 3 friends, (c) 3 pots, (d) 4 barfis', true],
                    ['(a) 4 diyas, (b) 3 friends, (c) 5 pots, (d) 8 barfis', false],
                    ['(a) 2 diyas, (b) 6 friends, (c) 3 pots, (d) 4 barfis', false],
                    ['(a) 1 diya, (b) 1 friend, (c) 1 pot, (d) 1 barfi', false],
                ],
            ],
            [
                'name' => 'Q31. Explain how to find out if 3 pieces of 1/6 equal 2 pieces of 1/8 using the Fraction Chart on page 77.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'On the Fraction Chart, 3 pieces of 1/6 align with 1/2, while 2 pieces of 1/8 align with 1/4. Since 1/2 > 1/4, they are NOT equal.',
                'options' => [
                    ['3 pieces of 1/6 equal 1/2, while 2 pieces of 1/8 equal 1/4; since 1/2 > 1/4, the statement is false', true],
                    ['3 pieces of 1/6 equal 2 pieces of 1/8 because both are 1/2', false],
                    ['2 pieces of 1/8 equal 1/2', false],
                    ['3 pieces of 1/6 equal 1/3', false],
                ],
            ],

            // Section D: LA (Q32–Q35)
            [
                'name' => 'Q32. Look at the 3 figures in Q2 on page 78: (1) Diamond (Ameena 1/3, Kishore 1/4), (2) Circle with horizontal strips (Perry 1/6, Kunj 1/3), (3) Triangle (Balu 1/5, Gita 1/4). Explain which claims are correct and how additional lines prove it.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(1) Drawing the horizontal line across the right half of the diamond creates 4 equal triangles, proving Kishore (1/4) is right. (2) Horizontal strips of a circle have unequal areas, so neither Perry nor Kunj is right. (3) Dividing the triangle into 8 smallest equal right triangles (4 in the middle rectangle, 2 in the top triangle, 1 each on the sides) shows the shaded triangle has 2/8 = 1/4, proving Gita (1/4) is right.',
                'options' => [
                    ['Kishore (1/4) and Gita (1/4) are correct; in the circle, horizontal strips are unequal so neither Perry nor Kunj is correct', true],
                    ['Ameena (1/3), Perry (1/6), and Balu (1/5) are correct', false],
                    ['All three figures are divided into equal parts already', false],
                    ['Only Perry (1/6) is correct', false],
                ],
            ],
            [
                'name' => 'Q33. Explain how to find fractions of a collection with four examples from the chapter: 12 cookies (for 2, 3, 4, 6 children), 8 diyas (1/4), 9 friends (1/3), and 15 pots (1/5).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'To find 1/n of a collection, divide the total items into n equal groups: 12 cookies → 6 (1/2), 4 (1/3), 3 (1/4), 2 (1/6); 1/4 of 8 diyas = 2; 1/3 of 9 friends = 3; 1/5 of 15 pots = 3.',
                'options' => [
                    ['Divide total by the denominator: cookies 6, 4, 3, 2; diyas = 2; friends = 3; pots = 3', true],
                    ['Multiply total by the denominator: diyas = 32, friends = 27', false],
                    ['Cookies: 2, 3, 4, 6; diyas = 4; friends = 6; pots = 5', false],
                    ['Fractions only apply to single shapes, not collections', false],
                ],
            ],
            [
                'name' => 'Q34. Describe how paper folding shows equivalent fractions (1/3 = 2/6 = 4/12 = 8/24 and 1/2 = 2/4 = 4/8 = 8/16), and verify using the Fraction Chart on page 77.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Folding a 1/3 shaded strip in half splits every third into 2 sixths, so 1 shaded third becomes 2/6; folding in half again makes 4/12, and again makes 8/24. Similarly, halving 1/2 gives 2/4, 4/8, 8/16. On the Fraction Chart, 1/2 aligns vertically with 2/4, 3/6, 4/8, and 5/10.',
                'options' => [
                    ['Halving folds split each part into 2 equal parts without changing the shaded amount: 1/3=2/6=4/12=8/24 and 1/2=2/4=4/8=8/16; chart shows 1/2=2/4=3/6=4/8=5/10', true],
                    ['Halving folds make the shaded part disappear', false],
                    ['1/3 equals 3/6 and 1/2 equals 3/4', false],
                    ['Equivalent fractions have different shaded areas', false],
                ],
            ],
            [
                'name' => 'Q35. Write the fraction of coloured/blue parts in all 6 pictures on page 79 (Q3 and Q4), and explain how you counted the equal parts in each.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Q3: (1) 9 of 18 triangles = 1/2; (2) 3 of 9 squares = 1/3; (3) 3 of 18 triangles = 1/6. Q4: (1) 4 of 6 hexagons = 4/6 (2/3); (2) 4 of 8 triangles = 4/8 (1/2); (3) 6 of 9 chevron tiles = 6/9 (2/3).',
                'options' => [
                    ['Q3: 1/2, 1/3, 1/6; Q4: 4/6 (2/3), 4/8 (1/2), 6/9 (2/3)', true],
                    ['Q3: 1/3, 1/2, 1/4; Q4: 2/6, 4/8, 3/9', false],
                    ['Q3: 1/2, 1/4, 1/8; Q4: 4/6, 1/4, 6/9', false],
                    ['All 6 pictures show 1/4', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Karan\'s Dosa Shop): A customer orders a special 8-slice dosa with 1/8 Tangy tomato, 3/8 Classic potato, and 4/8 Spicy onion (page 73). Answer: (i) How many slices out of 8 have Classic potato? (ii) Which topping covers half (1/2) of the dosa? (iii) What is the sum of 1/8 + 3/8 + 4/8?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 3 slices. (ii) Spicy onion (4/8 = 1/2). (iii) 8/8 = 1 whole dosa.',
                'options' => [
                    ['(i) 3 slices, (ii) Spicy onion (4/8 = 1/2), (iii) 8/8 (1 whole)', true],
                    ['(i) 1 slice, (ii) Classic potato, (iii) 7/8', false],
                    ['(i) 4 slices, (ii) Tangy tomato, (iii) 8/8', false],
                    ['(i) 3 slices, (ii) Classic potato, (iii) 4/8', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Sharing Dhokla): Sumedha\'s mother makes 1 round dhokla. First 2 children share it, then 3, then 4, then 5. Later, both Idha and Vinayak give their 1/5 shares to Sumedha. Answer: (i) What was each child\'s share when 4 children shared it? (ii) When 5 children shared it, what was each child\'s share? (iii) After Idha and Vinayak give their shares to Sumedha, what fraction does Sumedha have?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 1/4. (ii) 1/5. (iii) 1/5 + 1/5 + 1/5 = 3/5.',
                'options' => [
                    ['(i) 1/4, (ii) 1/5, (iii) 3/5', true],
                    ['(i) 1/3, (ii) 1/4, (iii) 2/5', false],
                    ['(i) 1/4, (ii) 1/6, (iii) 4/5', false],
                    ['(i) 1/2, (ii) 1/5, (iii) 3/5', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Meena\'s Diyas & Ribbon): Meena has 8 diyas and colours 1/4 of them red. Mohan\'s ribbon is 1/4 as long as Rohan\'s ribbon. Answer: (i) How many diyas are red? (ii) How many diyas are NOT red? (iii) If Rohan\'s ribbon is 20 cm long, how long is Mohan\'s ribbon?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 8 ÷ 4 = 2 diyas. (ii) 8 − 2 = 6 diyas. (iii) 20 ÷ 4 = 5 cm.',
                'options' => [
                    ['(i) 2 diyas, (ii) 6 diyas, (iii) 5 cm', true],
                    ['(i) 4 diyas, (ii) 4 diyas, (iii) 10 cm', false],
                    ['(i) 2 diyas, (ii) 6 diyas, (iii) 80 cm', false],
                    ['(i) 1 diya, (ii) 7 diyas, (iii) 4 cm', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Sharing and Measuring, Board Set-3', $questions);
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
