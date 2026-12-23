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

class Class4MathsChapter5SharingAndMeasuringBoardSet1Seeder extends Seeder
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
                'name' => 'Q1. Ikra offers Samina either one half (1/2) or two quarters (2/4) of a drawing sheet. How do these two shares compare?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'One half (1/2) and two quarters (2/4) are equal parts of the same sheet.',
                'options' => [
                    ['Both are equal (1/2 = 2/4)', true],
                    ['Two quarters is bigger than one half', false],
                    ['One half is bigger than two quarters', false],
                    ['Two quarters is the whole sheet', false],
                ],
            ],
            [
                'name' => 'Q2. When an object is divided into 2 equal parts, each part is written as:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Each of 2 equal parts is called a half, written as 1/2.',
                'options' => [
                    ['1/2', true],
                    ['1/4', false],
                    ['2/1', false],
                    ['1/5', false],
                ],
            ],
            [
                'name' => 'Q3. When an object is divided into 4 equal parts, each part is called a quarter and written as:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A quarter is written as 1/4.',
                'options' => [
                    ['1/4', true],
                    ['1/2', false],
                    ['4/1', false],
                    ['1/3', false],
                ],
            ],
            [
                'name' => 'Q4. If an object is divided into 5 equal parts, what fraction represents each part?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'One part out of 5 equal parts is written as 1/5.',
                'options' => [
                    ['1/5', true],
                    ['5/1', false],
                    ['1/4', false],
                    ['2/5', false],
                ],
            ],
            [
                'name' => 'Q5. When Sumedha\'s dhokla is shared equally among 3 children (Sumedha, Vinayak, Kumar), what fraction does each get?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 whole divided into 3 equal parts gives 1/3 each.',
                'options' => [
                    ['1/3', true],
                    ['1/2', false],
                    ['1/4', false],
                    ['3/1', false],
                ],
            ],
            [
                'name' => 'Q6. How many pieces of 1/6 make a complete dhokla?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6 equal pieces of 1/6 make 6/6 = 1 whole.',
                'options' => [
                    ['6 pieces', true],
                    ['3 pieces', false],
                    ['5 pieces', false],
                    ['8 pieces', false],
                ],
            ],
            [
                'name' => 'Q7. In which situation will Sumedha get a BIGGER piece of dhokla?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Sharing among fewer people gives a larger piece, so 1/9 > 1/11.',
                'options' => [
                    ['When shared among 9 people', true],
                    ['When shared among 11 people', false],
                    ['Both give the exact same size', false],
                    ['When shared among 20 people', false],
                ],
            ],
            [
                'name' => 'Q8. Which fraction is GREATER: 1/4 or 1/5?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/4 > 1/5 because dividing into 4 parts gives larger pieces than dividing into 5 parts.',
                'options' => [
                    ['1/4', true],
                    ['1/5', false],
                    ['Both are equal', false],
                    ['Cannot be compared', false],
                ],
            ],
            [
                'name' => 'Q9. Idha plants Roses in 2 out of 5 equal parts of her flower garden. Which fraction represents the Rose part?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/5 + 1/5 = 2/5.',
                'options' => [
                    ['2/5', true],
                    ['1/5', false],
                    ['3/5', false],
                    ['5/2', false],
                ],
            ],
            [
                'name' => 'Q10. Karan makes a dosa with 4 equal quarters: Classic potato, Spicy onion, Chilly paneer, and Tangy tomato. What fraction is each topping?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Each of the 4 equal toppings is 1/4 of the dosa.',
                'options' => [
                    ['1/4', true],
                    ['1/2', false],
                    ['1/3', false],
                    ['4/4', false],
                ],
            ],
            [
                'name' => 'Q11. Meena has 8 diyas and colours 1/4 of them red. How many diyas does she colour red?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8 ÷ 4 = 2 diyas.',
                'options' => [
                    ['2 diyas', true],
                    ['4 diyas', false],
                    ['1 diya', false],
                    ['6 diyas', false],
                ],
            ],
            [
                'name' => 'Q12. There are 12 cookies shared equally among 3 children. How many cookies does each child get?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/3 of 12 = 12 ÷ 3 = 4 cookies.',
                'options' => [
                    ['4 cookies', true],
                    ['3 cookies', false],
                    ['6 cookies', false],
                    ['2 cookies', false],
                ],
            ],
            [
                'name' => 'Q13. Simran calls 9 school friends to her birthday party and gives hairbands to 1/3 of them. How many friends get a hairband?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/3 of 9 = 9 ÷ 3 = 3 friends.',
                'options' => [
                    ['3 friends', true],
                    ['1 friend', false],
                    ['6 friends', false],
                    ['9 friends', false],
                ],
            ],
            [
                'name' => 'Q14. There are 16 barfis in a box divided into 4 equal parts. How many barfis are in 1/4 of the box?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '16 ÷ 4 = 4 barfis.',
                'options' => [
                    ['4 barfis', true],
                    ['8 barfis', false],
                    ['2 barfis', false],
                    ['12 barfis', false],
                ],
            ],
            [
                'name' => 'Q15. Mohan\'s ribbon is 1/4 as long as Rohan\'s ribbon. How does Rohan\'s ribbon compare to Mohan\'s?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Rohan\'s ribbon is 4 times as long as Mohan\'s ribbon.',
                'options' => [
                    ['4 times as long as Mohan\'s ribbon', true],
                    ['Half as long as Mohan\'s ribbon', false],
                    ['Equal to Mohan\'s ribbon', false],
                    ['2 times as long as Mohan\'s ribbon', false],
                ],
            ],
            [
                'name' => 'Q16. On page 76, folding a 1/3 shaded strip in half shows that 1/3 is equal to:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/3 = 2/6.',
                'options' => [
                    ['2/6', true],
                    ['1/6', false],
                    ['3/6', false],
                    ['2/3', false],
                ],
            ],
            [
                'name' => 'Q17. Using the fraction chart (page 77), how many pieces of 1/4 are equal to 1/2?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 pieces of 1/4 make 2/4 = 1/2.',
                'options' => [
                    ['2', true],
                    ['4', false],
                    ['1', false],
                    ['3', false],
                ],
            ],
            [
                'name' => 'Q18. On page 77, is 2/3 less than or greater than 1/2?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'On the fraction chart, 2/3 is longer than 1/2, so 2/3 is greater than 1/2.',
                'options' => [
                    ['Greater than 1/2', true],
                    ['Less than 1/2', false],
                    ['Equal to 1/2', false],
                    ['Equal to 1/3', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): Ten pieces of 1/10 make one complete whole. Reason (R): 10 × (1/10) = 10/10 = 1 whole.',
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
                'name' => 'Q20. Assertion (A): Three pieces of 1/6 are equal to two pieces of 1/8. Reason (R): Three pieces of 1/6 equal 1/2, whereas two pieces of 1/8 equal 1/4.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Assertion A is false (1/2 ≠ 1/4), while Reason R is true.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', false],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', true],
                ],
            ],

            // Section B: VSA (Q21–Q25)
            [
                'name' => 'Q21. Why did Samina choose two quarters instead of one half, and were both shares actually equal?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Samina thought "two quarters" sounded bigger than "one half", but both 1/2 and 2/4 are equal shares of the sheet.',
                'options' => [
                    ['She thought two quarters sounded larger, but 1/2 and 2/4 are equal', true],
                    ['Two quarters is double of one half', false],
                    ['One half is bigger than two quarters', false],
                    ['She wanted 3/4 of the sheet', false],
                ],
            ],
            [
                'name' => 'Q22. When 5 friends share a dhokla equally, what fraction does each get? If Idha gives her share to Sumedha, how much does Sumedha have?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Each gets 1/5. With Idha\'s share, Sumedha gets 1/5 + 1/5 = 2/5.',
                'options' => [
                    ['Each gets 1/5; Sumedha gets 2/5', true],
                    ['Each gets 1/4; Sumedha gets 2/4', false],
                    ['Each gets 1/5; Sumedha gets 3/5', false],
                    ['Each gets 1/6; Sumedha gets 2/6', false],
                ],
            ],
            [
                'name' => 'Q23. Compare using < or >: (a) 1/6 ___ 1/8, (b) 1/9 ___ 1/6.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 1/6 > 1/8; (b) 1/9 < 1/6.',
                'options' => [
                    ['(a) 1/6 > 1/8, (b) 1/9 < 1/6', true],
                    ['(a) 1/6 < 1/8, (b) 1/9 > 1/6', false],
                    ['(a) 1/6 > 1/8, (b) 1/9 > 1/6', false],
                    ['(a) 1/6 = 1/8, (b) 1/9 = 1/6', false],
                ],
            ],
            [
                'name' => 'Q24. How many pieces of 1/8 make 1/4, and how many pieces of 1/4 make 1 whole?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2 pieces of 1/8 make 1/4, and 4 pieces of 1/4 make 1 whole.',
                'options' => [
                    ['2 pieces of 1/8 make 1/4; 4 pieces of 1/4 make 1 whole', true],
                    ['4 pieces of 1/8 make 1/4; 2 pieces of 1/4 make 1 whole', false],
                    ['8 pieces of 1/8 make 1/4; 4 pieces of 1/4 make 1 whole', false],
                    ['2 pieces of 1/8 make 1/4; 8 pieces of 1/4 make 1 whole', false],
                ],
            ],
            [
                'name' => 'Q25. There are 15 flower pots on page 74. How many pots will have flowers if you draw flowers in 1/5 of the pots?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '15 ÷ 5 = 3 pots.',
                'options' => [
                    ['3 pots', true],
                    ['5 pots', false],
                    ['1 pot', false],
                    ['10 pots', false],
                ],
            ],

            // Section C: SA (Q26–Q31)
            [
                'name' => 'Q26. What would Sumedha\'s share of the dhokla be if: (a) 6 people share it equally, (b) 8 people share it equally, and (c) who gets bigger pieces (6 people or 8 people)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 1/6 each; (b) 1/8 each; (c) 6 people get bigger pieces because 1/6 > 1/8.',
                'options' => [
                    ['(a) 1/6, (b) 1/8, (c) 6 people get bigger pieces', true],
                    ['(a) 1/6, (b) 1/8, (c) 8 people get bigger pieces', false],
                    ['(a) 1/8, (b) 1/6, (c) Both get equal pieces', false],
                    ['(a) 6, (b) 8, (c) 8 people', false],
                ],
            ],
            [
                'name' => 'Q27. In Idha\'s 5-part flower garden (page 70), write the fractions for Mogra, Marigold, Jasmine, and Rose in her revised plan where Rose takes 2 parts (where Lily was).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Mogra = 1/5, Marigold = 1/5, Jasmine = 1/5, Rose = 1/5 + 1/5 = 2/5.',
                'options' => [
                    ['Mogra: 1/5, Marigold: 1/5, Jasmine: 1/5, Rose: 2/5', true],
                    ['Mogra: 2/5, Marigold: 1/5, Jasmine: 1/5, Rose: 1/5', false],
                    ['Mogra: 1/4, Marigold: 1/4, Jasmine: 1/4, Rose: 1/4', false],
                    ['Rose: 3/5, Mogra: 1/5, Marigold: 1/5', false],
                ],
            ],
            [
                'name' => 'Q28. Find the fraction of 12 cookies each child gets when shared equally among: (a) 3 children, (b) 6 children, (c) 2 children, (d) 4 children.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 1/3 (4 cookies), (b) 1/6 (2 cookies), (c) 1/2 (6 cookies), (d) 1/4 (3 cookies).',
                'options' => [
                    ['(a) 1/3 (4 cookies), (b) 1/6 (2 cookies), (c) 1/2 (6 cookies), (d) 1/4 (3 cookies)', true],
                    ['(a) 1/4, (b) 1/2, (c) 1/6, (d) 1/3', false],
                    ['(a) 3/12, (b) 6/12, (c) 2/12, (d) 4/12', false],
                    ['Every child gets 1/12', false],
                ],
            ],
            [
                'name' => 'Q29. Complete the equivalent fractions from paper folding (pages 76–77): (a) 1/3 = 2/6 = ___ = ___, and (b) 1/2 = 2/4 = ___ = ___.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 1/3 = 2/6 = 4/12 = 8/24 (halving each time). (b) 1/2 = 2/4 = 4/8 = 8/16.',
                'options' => [
                    ['(a) 4/12, 8/24; (b) 4/8, 8/16', true],
                    ['(a) 3/6, 4/6; (b) 3/4, 4/4', false],
                    ['(a) 2/3, 4/3; (b) 2/2, 4/2', false],
                    ['(a) 3/12, 6/24; (b) 3/8, 6/16', false],
                ],
            ],
            [
                'name' => 'Q30. Check the three children\'s claims on page 78: (1) Diamond: Ameena says 1/3, Kishore says 1/4; (2) Circle with horizontal strips: Perry says 1/6, Kunj says 1/3; (3) Triangle: Balu says 1/5, Gita says 1/4. Who is correct?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(1) Kishore (1/4) is correct; (2) Neither Perry nor Kunj is correct because the horizontal strips have unequal areas; (3) Gita (1/4) is correct.',
                'options' => [
                    ['Kishore (1/4) and Gita (1/4) are correct; in the circle, strips are unequal so neither is right', true],
                    ['Ameena (1/3), Perry (1/6), and Balu (1/5) are all correct', false],
                    ['Only Perry (1/6) is correct', false],
                    ['All six children are correct', false],
                ],
            ],
            [
                'name' => 'Q31. Look at the 8-slice dosas on page 73 ("Do It Yourself"). In the top-left dosa (5 slices marked 1 for Chilli paneer, 3 slices marked 2 for Classic potato) and bottom-right dosa (1 slice marked 1 for Tangy tomato, 3 marked 2 for Classic potato, 4 marked 3 for Spicy onion), write the fractions.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Top-left: Chilli paneer = 5/8, Classic potato = 3/8. Bottom-right: Tangy tomato = 1/8, Classic potato = 3/8, Spicy onion = 4/8 (or 1/2).',
                'options' => [
                    ['Top-left: 5/8, 3/8; Bottom-right: 1/8, 3/8, 4/8 (1/2)', true],
                    ['Top-left: 1/2, 1/2; Bottom-right: 1/3, 1/3, 1/3', false],
                    ['Top-left: 3/8, 5/8; Bottom-right: 2/8, 3/8, 3/8', false],
                    ['Top-left: 5/6, 1/6; Bottom-right: 1/4, 1/4, 2/4', false],
                ],
            ],

            // Section D: LA (Q32–Q35)
            [
                'name' => 'Q32. Explain what Sumedha noticed as guests kept arriving for dhokla (2, 3, 4, 5 people): write her share in each case, calculate her share if both Idha and Vinayak give their 1/5 shares to her, and explain why fractions get smaller when the denominator increases.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Shares: 1/2 (2 people), 1/3 (3 people), 1/4 (4 people), 1/5 (5 people). If Idha and Vinayak both give their 1/5 shares to Sumedha, she gets 1/5 + 1/5 + 1/5 = 3/5. When a whole is divided into more equal parts, each single part becomes smaller.',
                'options' => [
                    ['Shares: 1/2, 1/3, 1/4, 1/5; Sumedha gets 3/5; dividing a whole into more equal parts makes each part smaller', true],
                    ['Shares: 1/2, 1/3, 1/4, 1/5; Sumedha gets 2/5; more parts make each part bigger', false],
                    ['Shares: 2/1, 3/1, 4/1, 5/1; Sumedha gets 1/5', false],
                    ['Each guest gets 1/2 regardless of how many people share', false],
                ],
            ],
            [
                'name' => 'Q33. Identify the fraction of the coloured/blue parts in Question 3 and Question 4 on page 79: (a) Q3 first grid (half of 3×3 squares), (b) Q3 second grid (3 of 9 squares), (c) Q3 third grid (3 of 18 triangles), (d) Q4 hexagons (4 blue of 6), (e) Q4 square-triangles (4 blue of 8) and chevrons (6 blue of 9).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Q3: (a) 1/2 (9/18), (b) 1/3 (6/18), (c) 1/6 (3/18). Q4: hexagons = 4/6 (2/3), square-triangles = 4/8 (1/2), chevrons = 6/9 (2/3).',
                'options' => [
                    ['Q3: 1/2, 1/3, 1/6; Q4: 4/6 (2/3), 4/8 (1/2), 6/9 (2/3)', true],
                    ['Q3: 1/4, 1/3, 1/2; Q4: 2/6, 2/8, 3/9', false],
                    ['Q3: 1/3, 1/2, 1/4; Q4: 5/6, 6/8, 7/9', false],
                    ['All six pictures represent 1/2', false],
                ],
            ],
            [
                'name' => 'Q34. Describe 5 different ways to fold/cut a rectangular paper into 4 equal parts (1/4 or quarters) and explain how to check that the 4 parts are truly equal even if they have different shapes.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Five ways: (1) 4 vertical strips, (2) 4 horizontal strips, (3) 2×2 grid (1 vertical + 1 horizontal fold), (4) 2 diagonals making 4 triangles, (5) vertical fold in half then diagonal fold on each half. All parts are equal if each covers the same area (1/4 of the sheet).',
                'options' => [
                    ['4 vertical strips, 4 horizontal strips, 2×2 grid, 2 diagonals (4 triangles), half + diagonals; equal if each has 1/4 of the area', true],
                    ['Only 1 way exists to divide a rectangle into quarters', false],
                    ['Cut 4 random unequal pieces', false],
                    ['Fold into 3 parts and call each 1/4', false],
                ],
            ],
            [
                'name' => 'Q35. Use the Fraction Chart on page 77 to answer all 5 questions: (1) How many 1/4s equal 1/2? (2) Is 2/3 < or > 1/2? (3) Do ten 1/10s make 1 whole? (4) Does 3 × (1/6) equal 2 × (1/8)? (5) How many 1/8s make 1/4?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(1) 2; (2) Greater than 1/2; (3) True; (4) False (3/6 = 1/2 ≠ 2/8 = 1/4); (5) 2.',
                'options' => [
                    ['(1) 2, (2) Greater than 1/2, (3) True, (4) False, (5) 2', true],
                    ['(1) 4, (2) Less than 1/2, (3) True, (4) True, (5) 4', false],
                    ['(1) 2, (2) Less than 1/2, (3) False, (4) False, (5) 2', false],
                    ['(1) 3, (2) Greater than 1/2, (3) True, (4) True, (5) 3', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Flower Garden in Sevenths): Students design a 7-part flower garden (page 71): (a) Marigold 1/7, Rose 3/7, Hibiscus 3/7; (b) Lily 3/7, Marigold 2/7, Periwinkle 2/7; (c) Mogra 5/7, Hibiscus 2/7. Answer: (i) In (a), what is the sum of all three fractions? (ii) In (b), which flower covers the largest part? (iii) In (c), how many of the 7 parts have Mogra?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 1/7 + 3/7 + 3/7 = 7/7 = 1 whole. (ii) Lily (3/7). (iii) 5 parts out of 7.',
                'options' => [
                    ['(i) 7/7 (1 whole), (ii) Lily (3/7), (iii) 5 parts', true],
                    ['(i) 6/7, (ii) Marigold (2/7), (iii) 2 parts', false],
                    ['(i) 7/7 (1 whole), (ii) Periwinkle (2/7), (iii) 7 parts', false],
                    ['(i) 5/7, (ii) Lily (3/7), (iii) 3 parts', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Birthday Cookies & Hairbands): At Simran\'s birthday (page 74), there are 12 cookies and 9 school friends. 1/3 of her friends get hairbands. Answer: (i) How many friends get hairbands? (ii) If all 12 cookies are shared equally among 4 children, how many cookies does each get? (iii) If shared among 6 children, how many cookies does each get?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 1/3 of 9 = 3 friends. (ii) 12 ÷ 4 = 3 cookies. (iii) 12 ÷ 6 = 2 cookies.',
                'options' => [
                    ['(i) 3 friends, (ii) 3 cookies, (iii) 2 cookies', true],
                    ['(i) 4 friends, (ii) 4 cookies, (iii) 3 cookies', false],
                    ['(i) 3 friends, (ii) 6 cookies, (iii) 4 cookies', false],
                    ['(i) 6 friends, (ii) 3 cookies, (iii) 2 cookies', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Barfis & Ribbons): Kadamba\'s mother divides 16 barfis into 4 equal parts (page 75). Also, Mohan\'s ribbon is 1/4 as long as Rohan\'s ribbon. Answer: (i) How many barfis are in 1/4 of the box? (ii) How many barfis are in 3/4 of the box? (iii) If Mohan\'s ribbon is 5 cm long, how long is Rohan\'s ribbon?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 16 ÷ 4 = 4 barfis. (ii) 3 × 4 = 12 barfis. (iii) 4 × 5 cm = 20 cm.',
                'options' => [
                    ['(i) 4 barfis, (ii) 12 barfis, (iii) 20 cm', true],
                    ['(i) 4 barfis, (ii) 8 barfis, (iii) 10 cm', false],
                    ['(i) 8 barfis, (ii) 12 barfis, (iii) 20 cm', false],
                    ['(i) 4 barfis, (ii) 12 barfis, (iii) 15 cm', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Sharing and Measuring, Board Set-1', $questions);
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
