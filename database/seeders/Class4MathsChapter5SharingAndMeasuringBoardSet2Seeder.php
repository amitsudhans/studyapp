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

class Class4MathsChapter5SharingAndMeasuringBoardSet2Seeder extends Seeder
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
                'name' => 'Q1. How many quarters make one half (1/2)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 quarters (2/4) make 1/2.',
                'options' => [
                    ['2 quarters', true],
                    ['1 quarter', false],
                    ['3 quarters', false],
                    ['4 quarters', false],
                ],
            ],
            [
                'name' => 'Q2. On page 63 (Q1), which of these figures is NOT divided into equal halves?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The heart divided by a horizontal dashed line has unequal top and bottom parts.',
                'options' => [
                    ['Heart divided horizontally', true],
                    ['Clover divided vertically', false],
                    ['House shape divided vertically', false],
                    ['Star divided symmetrically', false],
                ],
            ],
            [
                'name' => 'Q3. How many halves make 1 whole dhokla?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 halves (1/2 + 1/2) make 1 whole.',
                'options' => [
                    ['2', true],
                    ['3', false],
                    ['4', false],
                    ['5', false],
                ],
            ],
            [
                'name' => 'Q4. When 4 children (Sumedha, Vinayak, Kumar, Paridhi) share 1 dhokla equally, each gets:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Each gets one-fourth (1/4).',
                'options' => [
                    ['1/4', true],
                    ['1/3', false],
                    ['1/5', false],
                    ['1/2', false],
                ],
            ],
            [
                'name' => 'Q5. When Idha joins to make 5 people sharing 1 dhokla equally, each gets:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Each gets 1/5.',
                'options' => [
                    ['1/5', true],
                    ['1/4', false],
                    ['1/6', false],
                    ['5/1', false],
                ],
            ],
            [
                'name' => 'Q6. If Idha gives her 1/5 share of dhokla to Sumedha (who also has 1/5), how much dhokla does Sumedha have now?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/5 + 1/5 = 2/5.',
                'options' => [
                    ['2/5', true],
                    ['1/5', false],
                    ['3/5', false],
                    ['2/10', false],
                ],
            ],
            [
                'name' => 'Q7. Which fraction is GREATER: 1/6 or 1/9?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/6 > 1/9.',
                'options' => [
                    ['1/6', true],
                    ['1/9', false],
                    ['Both are equal', false],
                    ['Cannot say', false],
                ],
            ],
            [
                'name' => 'Q8. In Idha\'s 5-part flower garden (page 71), if Rose is planted in 4 parts and Marigold in 1 part, what fraction is Rose?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 parts out of 5 = 4/5.',
                'options' => [
                    ['4/5', true],
                    ['1/5', false],
                    ['3/5', false],
                    ['5/5', false],
                ],
            ],
            [
                'name' => 'Q9. If Rose is planted in all 5 parts of a 5-part garden (5/5), this equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5/5 is the complete garden (1 whole).',
                'options' => [
                    ['The complete garden (1 whole)', true],
                    ['Half the garden', false],
                    ['One-fifth of the garden', false],
                    ['Zero', false],
                ],
            ],
            [
                'name' => 'Q10. On page 73, a dosa is divided into 8 equal slices: 3 slices of Classic potato, 1 slice of Chilly paneer, and 4 slices of Tangy tomato. What fraction is Tangy tomato?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 out of 8 slices = 4/8 (or 1/2).',
                'options' => [
                    ['4/8 (or 1/2)', true],
                    ['3/8', false],
                    ['1/8', false],
                    ['5/8', false],
                ],
            ],
            [
                'name' => 'Q11. There are 12 cookies. If 6 children share them equally, what fraction of the cookies does each child get?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Each child gets 1/6 of the 12 cookies (2 cookies).',
                'options' => [
                    ['1/6', true],
                    ['1/3', false],
                    ['1/2', false],
                    ['1/4', false],
                ],
            ],
            [
                'name' => 'Q12. There are 15 flower pots (page 74). What is 1/5 of 15 pots?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '15 ÷ 5 = 3 pots.',
                'options' => [
                    ['3 pots', true],
                    ['5 pots', false],
                    ['1 pot', false],
                    ['10 pots', false],
                ],
            ],
            [
                'name' => 'Q13. Which fraction is equivalent to 1/2 on page 77?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/2 = 2/4 = 4/8 = 8/16.',
                'options' => [
                    ['4/8', true],
                    ['3/8', false],
                    ['2/6', false],
                    ['1/4', false],
                ],
            ],
            [
                'name' => 'Q14. How many pieces of 1/8 make 1/4?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 pieces of 1/8 make 2/8 = 1/4.',
                'options' => [
                    ['2', true],
                    ['4', false],
                    ['8', false],
                    ['1', false],
                ],
            ],
            [
                'name' => 'Q15. On page 78 (Q1), Bablu cuts a square using two diagonals into 4 equal triangles and shades 1 triangle. What fraction is shaded?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 equal triangle out of 4 = 1/4.',
                'options' => [
                    ['1/4', true],
                    ['1/2', false],
                    ['1/3', false],
                    ['3/4', false],
                ],
            ],
            [
                'name' => 'Q16. On page 79 (Q4), a honeycomb picture has 4 blue hexagons and 2 orange hexagons. What fraction is blue?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 out of 6 hexagons are blue = 4/6 (or 2/3).',
                'options' => [
                    ['4/6 (or 2/3)', true],
                    ['2/6', false],
                    ['1/2', false],
                    ['4/5', false],
                ],
            ],
            [
                'name' => 'Q17. On page 79 (Q4), a square design has 4 blue triangles in the middle and 4 orange triangles at the corners. What fraction is blue?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 out of 8 equal triangles = 4/8 (or 1/2).',
                'options' => [
                    ['4/8 (or 1/2)', true],
                    ['1/4', false],
                    ['3/8', false],
                    ['5/8', false],
                ],
            ],
            [
                'name' => 'Q18. If you shade 3/4 of a shape, how many out of 4 equal parts are shaded?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3/4 means 3 out of 4 equal parts are shaded.',
                'options' => [
                    ['3 out of 4 equal parts', true],
                    ['1 out of 4 equal parts', false],
                    ['4 out of 3 equal parts', false],
                    ['2 out of 4 equal parts', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 1/6 is greater than 1/8. Reason (R): When the same whole is divided into fewer equal parts (6 instead of 8), each part is larger.',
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
                'name' => 'Q20. Assertion (A): Dividing a circle into horizontal strips of equal width always gives equal-sized fractions. Reason (R): In a circle, the top and bottom curved strips have smaller area than the middle strips.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Assertion A is false (horizontal strips of a circle do not have equal area), while Reason R is true.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', false],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', true],
                ],
            ],

            // Section B: VSA (Q21–Q25)
            [
                'name' => 'Q21. Define "half" and "quarter" in fractions.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Half (1/2) is 1 part when a whole is divided into 2 equal parts; Quarter (1/4) is 1 part when a whole is divided into 4 equal parts.',
                'options' => [
                    ['Half = 1 of 2 equal parts (1/2); Quarter = 1 of 4 equal parts (1/4)', true],
                    ['Half = 1/4; Quarter = 1/2', false],
                    ['Half = 2/1; Quarter = 4/1', false],
                    ['Both mean 1 of 5 equal parts', false],
                ],
            ],
            [
                'name' => 'Q22. Write the missing equivalent fractions: 1/2 = 2/4 = ___ = ___.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '4/8 and 8/16.',
                'options' => [
                    ['4/8 and 8/16', true],
                    ['3/4 and 4/4', false],
                    ['3/6 and 5/8', false],
                    ['2/8 and 4/16', false],
                ],
            ],
            [
                'name' => 'Q23. Find: (a) 1/4 of 8 diyas, (b) 1/3 of 9 friends.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 8 ÷ 4 = 2 diyas; (b) 9 ÷ 3 = 3 friends.',
                'options' => [
                    ['(a) 2 diyas, (b) 3 friends', true],
                    ['(a) 4 diyas, (b) 3 friends', false],
                    ['(a) 2 diyas, (b) 6 friends', false],
                    ['(a) 1 diya, (b) 1 friend', false],
                ],
            ],
            [
                'name' => 'Q24. Using the fraction chart (page 77), state whether each is True or False: (a) Ten pieces of 1/10 make 1 whole; (b) 2/3 is less than 1/2.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) True; (b) False (2/3 is greater than 1/2).',
                'options' => [
                    ['(a) True, (b) False', true],
                    ['(a) False, (b) True', false],
                    ['(a) True, (b) True', false],
                    ['(a) False, (b) False', false],
                ],
            ],
            [
                'name' => 'Q25. If Mohan\'s ribbon is 1/4 as long as Rohan\'s ribbon, how many times longer is Rohan\'s ribbon than Mohan\'s?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '4 times as long.',
                'options' => [
                    ['4 times as long', true],
                    ['2 times as long', false],
                    ['Half as long', false],
                    ['3 times as long', false],
                ],
            ],

            // Section C: SA (Q26–Q31)
            [
                'name' => 'Q26. On page 65 (Q3), match each shaded part to its whole: (a) Hourglass (2 opposite triangles) = 1/2 of ___, (b) Right triangle = 1/2 of ___, (c) Semicircle = 1/2 of ___, (d) Thin strip = 1/4 of ___.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) Square; (b) Rectangle; (c) Circle; (d) Long rectangle.',
                'options' => [
                    ['(a) Square, (b) Rectangle, (c) Circle, (d) Long rectangle', true],
                    ['(a) Circle, (b) Square, (c) Rectangle, (d) Triangle', false],
                    ['(a) Triangle, (b) Circle, (c) Square, (d) Pentagon', false],
                    ['All four match to a circle', false],
                ],
            ],
            [
                'name' => 'Q27. In Sumedha\'s dhokla story, write her share when shared equally among 2, 3, 4, 5, 8, and 9 people, and arrange the shares from largest to smallest.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '1/2 > 1/3 > 1/4 > 1/5 > 1/8 > 1/9.',
                'options' => [
                    ['1/2 > 1/3 > 1/4 > 1/5 > 1/8 > 1/9', true],
                    ['1/9 > 1/8 > 1/5 > 1/4 > 1/3 > 1/2', false],
                    ['1/2 = 1/3 = 1/4 = 1/5', false],
                    ['1/3 > 1/2 > 1/5 > 1/4 > 1/9 > 1/8', false],
                ],
            ],
            [
                'name' => 'Q28. Look at the 7-part flower gardens on pages 71–72: (a) Marigold 1/7 + Rose 3/7 + Hibiscus 3/7; (b) Lily 3/7 + Marigold 2/7 + Periwinkle 2/7; (c) Mogra 5/7 + Hibiscus 2/7. Check if each garden totals 1 whole.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 1+3+3 = 7/7 = 1; (b) 3+2+2 = 7/7 = 1; (c) 5+2 = 7/7 = 1. All three total 1 complete garden.',
                'options' => [
                    ['Yes, all three add up to 7/7 = 1 whole garden', true],
                    ['Only (a) adds up to 7/7', false],
                    ['(c) adds up to 6/7', false],
                    ['None of them equals 1 whole', false],
                ],
            ],
            [
                'name' => 'Q29. For 12 cookies (page 74), state both the fraction and the exact number of cookies each child gets when shared among: (a) 2 children, (b) 3 children, (c) 4 children, (d) 6 children.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 1/2 (6 cookies); (b) 1/3 (4 cookies); (c) 1/4 (3 cookies); (d) 1/6 (2 cookies).',
                'options' => [
                    ['(a) 1/2 (6), (b) 1/3 (4), (c) 1/4 (3), (d) 1/6 (2)', true],
                    ['(a) 1/2 (4), (b) 1/3 (6), (c) 1/4 (2), (d) 1/6 (3)', false],
                    ['(a) 1/6 (2), (b) 1/4 (3), (c) 1/3 (4), (d) 1/2 (6)', false],
                    ['Each child gets 3 cookies in all cases', false],
                ],
            ],
            [
                'name' => 'Q30. Look at the 3×3 grids on page 79 (Q3). Write the shaded fraction for each of the three pictures.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '1st picture: 9 of 18 triangles = 1/2; 2nd picture: 3 of 9 squares = 1/3; 3rd picture: 3 of 18 triangles = 1/6.',
                'options' => [
                    ['1/2, 1/3, 1/6', true],
                    ['1/4, 1/3, 1/8', false],
                    ['2/3, 1/2, 1/3', false],
                    ['1/2, 1/4, 1/6', false],
                ],
            ],
            [
                'name' => 'Q31. Explain why Bablu\'s 2nd square (a central plus-shape surrounded by 4 L-shaped corners) and 3rd square (1 tall strip + 3 smaller strips) on page 78 are NOT cut into equal parts.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'In the 2nd square, the central cross has a different size/shape from the 4 L-corners. In the 3rd square, the left tall strip is larger than the right strips. Fractions require equal-sized parts.',
                'options' => [
                    ['The pieces do not have the same area/size, and fractions require equal-sized parts', true],
                    ['Because they are squares instead of circles', false],
                    ['All 4 squares on page 78 have equal parts', false],
                    ['Because only triangles can have equal parts', false],
                ],
            ],

            // Section D: LA (Q32–Q35)
            [
                'name' => 'Q32. Write the fractions for all 4 "Do It Yourself" 8-slice dosas on page 73: (1) Top-left (Chilli paneer = 5 slices, Classic potato = 3); (2) Top-right (Tangy tomato = 2, Classic potato = 3, Spicy onion = 3); (3) Bottom-left (Spicy onion = 4, Tangy tomato = 4); (4) Bottom-right (Tangy tomato = 1, Classic potato = 3, Spicy onion = 4).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(1) 5/8, 3/8; (2) 2/8 (1/4), 3/8, 3/8; (3) 4/8 (1/2), 4/8 (1/2); (4) 1/8, 3/8, 4/8 (1/2).',
                'options' => [
                    ['(1) 5/8, 3/8; (2) 2/8, 3/8, 3/8; (3) 4/8, 4/8; (4) 1/8, 3/8, 4/8', true],
                    ['(1) 3/8, 5/8; (2) 1/8, 3/8, 4/8; (3) 2/8, 6/8; (4) 2/8, 3/8, 3/8', false],
                    ['All four dosas are divided into quarters (1/4)', false],
                    ['(1) 5/6, 1/6; (2) 2/6, 2/6, 2/6; (3) 1/2, 1/2; (4) 1/8, 2/8, 5/8', false],
                ],
            ],
            [
                'name' => 'Q33. Explain how paper folding demonstrates equivalent fractions: (a) starting from 1/3 and folding in half repeatedly (1/3 = 2/6 = 4/12 = 8/24), and (b) starting from 1/2 and halving repeatedly (1/2 = 2/4 = 4/8 = 8/16 = 16/32).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Folding the paper into smaller equal parts doubles both the total number of parts (denominator) and the number of shaded parts (numerator), while the actual shaded area stays the same.',
                'options' => [
                    ['Each fold doubles both numerator and denominator while keeping the shaded area unchanged: 1/3=2/6=4/12=8/24 and 1/2=2/4=4/8=8/16=16/32', true],
                    ['Each fold changes the shaded area to make it larger', false],
                    ['1/3 = 3/6 = 6/12', false],
                    ['1/2 = 2/6 = 4/12', false],
                ],
            ],
            [
                'name' => 'Q34. Solve these daily-life fraction problems from pages 73–75: (a) 1/4 of 8 diyas, (b) 1/3 of 9 friends, (c) 1/5 of 15 pots, (d) 1/4 of 16 barfis, and (e) Rohan\'s ribbon if Mohan\'s 1/4-length ribbon is 6 cm.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 2 diyas; (b) 3 friends; (c) 3 pots; (d) 4 barfis; (e) 4 × 6 = 24 cm.',
                'options' => [
                    ['(a) 2 diyas, (b) 3 friends, (c) 3 pots, (d) 4 barfis, (e) 24 cm', true],
                    ['(a) 4 diyas, (b) 3 friends, (c) 5 pots, (d) 4 barfis, (e) 12 cm', false],
                    ['(a) 2 diyas, (b) 6 friends, (c) 3 pots, (d) 8 barfis, (e) 24 cm', false],
                    ['(a) 1 diya, (b) 3 friends, (c) 3 pots, (d) 4 barfis, (e) 18 cm', false],
                ],
            ],
            [
                'name' => 'Q35. Explain how to divide and shade the four shapes on page 79 (Q5): (a) Rectangle: shade 2/3, (b) Circle: shade 4/6, (c) Plus-cross: shade 1/4 (and how to show 1/8), (d) U-shape: shade 3/4.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Divide rectangle into 3 equal strips and shade 2. (b) Divide circle into 6 equal sectors and shade 4. (c) Divide plus-cross into 4 equal arms/squares around centre (or 4 equal quarters) and shade 1; splitting each quarter in half gives 8 eighths so 1/8 can be shaded. (d) Divide the symmetric U-shape (8 unit squares total) into 4 equal 2-square parts and shade 3 parts (6 squares).',
                'options' => [
                    ['(a) 2 of 3 equal strips; (b) 4 of 6 equal sectors; (c) 1 of 4 equal parts (split each in half for 1/8); (d) 3 of 4 equal parts', true],
                    ['(a) 3 of 2 parts; (b) 6 of 4 parts; (c) 4 of 1 part', false],
                    ['Shade all parts in every shape', false],
                    ['None of the shapes can be divided equally', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Idha\'s Flower Garden): Idha starts with 5 equal parts (Rose, Mogra, Lily, Marigold, Jasmine = 1/5 each). Since she has few Lily seeds, she replaces Lily with Rose (now Rose = 2/5). Later she replaces Mogra with Rose (Rose = 3/5), then Jasmine with Rose (Rose = 4/5). Answer: (i) When Rose is 3/5, which two flowers are in the remaining parts? (ii) When Rose is 4/5, what fraction is Marigold? (iii) What is 4/5 + 1/5?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Mogra and Marigold (1/5 each). (ii) 1/5. (iii) 5/5 = 1 whole garden.',
                'options' => [
                    ['(i) Mogra & Marigold, (ii) 1/5, (iii) 5/5 (1 whole)', true],
                    ['(i) Lily & Jasmine, (ii) 2/5, (iii) 4/5', false],
                    ['(i) Mogra & Jasmine, (ii) 1/5, (iii) 1/5', false],
                    ['(i) Rose & Lily, (ii) 4/5, (iii) 5/10', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Fraction Kit Comparison): Using the Fraction Chart (page 77), students compare pieces. Answer: (i) How many 1/6 pieces make 1/2? (ii) How many 1/10 pieces make 1/2? (iii) Which is bigger: 1/3 or 1/5?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 3 pieces of 1/6 = 3/6 = 1/2. (ii) 5 pieces of 1/10 = 5/10 = 1/2. (iii) 1/3 is bigger than 1/5.',
                'options' => [
                    ['(i) 3, (ii) 5, (iii) 1/3', true],
                    ['(i) 2, (ii) 4, (iii) 1/5', false],
                    ['(i) 6, (ii) 10, (iii) 1/3', false],
                    ['(i) 3, (ii) 2, (iii) Both equal', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Blue Pattern Tiles): On page 79 (Q4), a honeycomb has 4 blue and 2 orange hexagons; a square has 4 blue and 4 orange triangles; a chevron grid has 6 blue and 3 green tiles. Answer: (i) Write the blue fraction for the honeycomb. (ii) Write the blue fraction for the square. (iii) Write the blue fraction for the chevron grid.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 4/6 (or 2/3). (ii) 4/8 (or 1/2). (iii) 6/9 (or 2/3).',
                'options' => [
                    ['(i) 4/6 (2/3), (ii) 4/8 (1/2), (iii) 6/9 (2/3)', true],
                    ['(i) 2/6, (ii) 2/8, (iii) 3/9', false],
                    ['(i) 4/5, (ii) 4/4, (iii) 6/8', false],
                    ['(i) 1/2, (ii) 1/4, (iii) 1/3', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Sharing and Measuring, Board Set-2', $questions);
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
