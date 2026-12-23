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

class Class4MathsChapter5SharingAndMeasuringBoardSet5Seeder extends Seeder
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
                'name' => 'Q1. Which of these is equal to one half (1/2)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2/4 = 1/2.',
                'options' => [
                    ['2/4', true],
                    ['1/4', false],
                    ['3/4', false],
                    ['2/5', false],
                ],
            ],
            [
                'name' => 'Q2. On page 63 (Q1), which figure with a vertical dashed line is divided into two equal halves?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The house (pentagon) and the clover/spade are divided vertically into equal halves.',
                'options' => [
                    ['House shape (pentagon) divided vertically', true],
                    ['Heart divided horizontally', false],
                    ['A random unequal cut', false],
                    ['None of them', false],
                ],
            ],
            [
                'name' => 'Q3. How many thirds (1/3) make 1 complete whole?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 pieces of 1/3 make 3/3 = 1 whole.',
                'options' => [
                    ['3', true],
                    ['2', false],
                    ['4', false],
                    ['6', false],
                ],
            ],
            [
                'name' => 'Q4. Sumedha\'s share of a dhokla when shared equally among 6 people is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Each person gets 1/6.',
                'options' => [
                    ['1/6', true],
                    ['1/5', false],
                    ['1/8', false],
                    ['6/1', false],
                ],
            ],
            [
                'name' => 'Q5. Which share is SMALLER: 1/9 or 1/11?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/11 < 1/9 because dividing into 11 parts gives smaller pieces than dividing into 9 parts.',
                'options' => [
                    ['1/11', true],
                    ['1/9', false],
                    ['Both are equal', false],
                    ['Cannot say', false],
                ],
            ],
            [
                'name' => 'Q6. Which sign correctly compares 1/6 and 1/8?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/6 > 1/8.',
                'options' => [
                    ['1/6 > 1/8', true],
                    ['1/6 < 1/8', false],
                    ['1/6 = 1/8', false],
                    ['1/8 > 1/6', false],
                ],
            ],
            [
                'name' => 'Q7. In Idha\'s 7-part flower garden (page 71), Lily is in 3/7, Marigold in 2/7, and Periwinkle in the rest. What fraction is Periwinkle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '7/7 − (3/7 + 2/7) = 2/7.',
                'options' => [
                    ['2/7', true],
                    ['3/7', false],
                    ['1/7', false],
                    ['4/7', false],
                ],
            ],
            [
                'name' => 'Q8. On page 73, a dosa has 5 slices of Chilli paneer out of 8 equal slices. What fraction is Chilli paneer?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5 out of 8 = 5/8.',
                'options' => [
                    ['5/8', true],
                    ['3/8', false],
                    ['5/6', false],
                    ['1/8', false],
                ],
            ],
            [
                'name' => 'Q9. Meena has 8 diyas and colours 1/4 of them red. How many diyas remain uncoloured?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/4 of 8 = 2 red diyas, so 8 − 2 = 6 diyas remain uncoloured.',
                'options' => [
                    ['6 diyas', true],
                    ['2 diyas', false],
                    ['4 diyas', false],
                    ['7 diyas', false],
                ],
            ],
            [
                'name' => 'Q10. There are 12 cookies shared equally among 3 children. What fraction of the cookies does each child get?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Each child gets 1/3 of the cookies.',
                'options' => [
                    ['1/3', true],
                    ['1/4', false],
                    ['1/6', false],
                    ['1/2', false],
                ],
            ],
            [
                'name' => 'Q11. There are 15 flower pots. If flowers are drawn in 1/3 of the pots, how many pots have flowers?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '15 ÷ 3 = 5 pots.',
                'options' => [
                    ['5 pots', true],
                    ['3 pots', false],
                    ['10 pots', false],
                    ['1 pot', false],
                ],
            ],
            [
                'name' => 'Q12. There are 16 barfis in a box. How many barfis are in 2/4 (half) of the box?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2/4 = 1/2 of 16 = 8 barfis.',
                'options' => [
                    ['8 barfis', true],
                    ['4 barfis', false],
                    ['12 barfis', false],
                    ['16 barfis', false],
                ],
            ],
            [
                'name' => 'Q13. Which fraction is equivalent to 1/2?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8/16 = 1/2.',
                'options' => [
                    ['8/16', true],
                    ['7/16', false],
                    ['3/8', false],
                    ['5/12', false],
                ],
            ],
            [
                'name' => 'Q14. Using the Fraction Chart (page 77), 1/2 is equal to how many pieces of 1/8?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 pieces of 1/8 = 4/8 = 1/2.',
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['8', false],
                    ['3', false],
                ],
            ],
            [
                'name' => 'Q15. On page 78 (Q1), how many of Bablu\'s 4 squares are cut into equal-sized parts?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Only 2 squares (the 1st wavy-strip square and the 4th diagonal square) are cut into equal parts.',
                'options' => [
                    ['2 squares (1st and 4th)', true],
                    ['All 4 squares', false],
                    ['Only 1 square', false],
                    ['3 squares', false],
                ],
            ],
            [
                'name' => 'Q16. On page 79 (Q4), a square has 4 blue triangles and 4 orange triangles. What fraction is orange?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4/8 = 1/2.',
                'options' => [
                    ['4/8 (or 1/2)', true],
                    ['1/4', false],
                    ['3/8', false],
                    ['5/8', false],
                ],
            ],
            [
                'name' => 'Q17. If you shade 2/3 of a rectangle, how many out of 3 equal parts are unshaded?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3/3 − 2/3 = 1/3 (1 part is unshaded).',
                'options' => [
                    ['1 part (1/3)', true],
                    ['2 parts (2/3)', false],
                    ['3 parts (3/3)', false],
                    ['0 parts', false],
                ],
            ],
            [
                'name' => 'Q18. On page 79 (Q5), if a plus-cross shape is divided into 4 quarters, how do you also show 1/8?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Divide each quarter into 2 equal parts (making 8 equal parts) and shade 1 part.',
                'options' => [
                    ['Split each of the 4 quarters into 2 equal parts to get 8 eighths, then shade 1', true],
                    ['Divide into 4 parts and shade 2', false],
                    ['Divide into 3 parts and shade 1', false],
                    ['It is impossible to show 1/8', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 1/3 = 2/6 = 4/12 = 8/24. Reason (R): Folding a 1/3 shaded strip in half repeatedly doubles both the shaded parts and the total equal parts.',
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
                'name' => 'Q20. Assertion (A): When 12 cookies are shared equally among 4 children, each child gets 4 cookies. Reason (R): 12 ÷ 4 = 3 cookies per child (1/4 of 12).',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Assertion A is false (each gets 3 cookies, not 4), while Reason R is true.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', false],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', true],
                ],
            ],

            // Section B: VSA (Q21–Q25)
            [
                'name' => 'Q21. State whether 1/2 and 2/4 are equal, and explain using a paper sheet.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Yes, 1/2 = 2/4. Folding a sheet into 2 halves, then folding one half in half gives 2 quarters that cover the same area as 1 half.',
                'options' => [
                    ['Yes, 1/2 = 2/4 because two quarters cover the exact same area as one half', true],
                    ['No, 2/4 is bigger than 1/2', false],
                    ['No, 1/2 is bigger than 2/4', false],
                    ['2/4 equals 1 whole', false],
                ],
            ],
            [
                'name' => 'Q22. In Sumedha\'s dhokla story, which share is bigger: sharing among 9 people or 11 people? Why?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Sharing among 9 people (1/9 > 1/11) because dividing into fewer equal parts makes each piece bigger.',
                'options' => [
                    ['9 people (1/9 > 1/11), because fewer people means bigger pieces', true],
                    ['11 people (1/11 > 1/9), because 11 > 9', false],
                    ['Both shares are equal', false],
                    ['Sharing among 20 people gives the biggest share', false],
                ],
            ],
            [
                'name' => 'Q23. Find: (a) 1/4 of 16 barfis, (b) 1/3 of 12 cookies.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 4 barfis, (b) 4 cookies.',
                'options' => [
                    ['(a) 4 barfis, (b) 4 cookies', true],
                    ['(a) 8 barfis, (b) 3 cookies', false],
                    ['(a) 4 barfis, (b) 6 cookies', false],
                    ['(a) 2 barfis, (b) 4 cookies', false],
                ],
            ],
            [
                'name' => 'Q24. Write the fraction of blue parts in: (a) 4 blue + 4 orange triangles, (b) 6 blue + 3 green tiles (page 79 Q4).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 4/8 (or 1/2); (b) 6/9 (or 2/3).',
                'options' => [
                    ['(a) 4/8 (1/2), (b) 6/9 (2/3)', true],
                    ['(a) 4/4, (b) 6/3', false],
                    ['(a) 1/4, (b) 1/3', false],
                    ['(a) 3/8, (b) 5/9', false],
                ],
            ],
            [
                'name' => 'Q25. How many pieces of 1/4 make 1/2, and how many pieces of 1/8 make 1/4?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2 pieces of 1/4 make 1/2, and 2 pieces of 1/8 make 1/4.',
                'options' => [
                    ['2 pieces of 1/4 make 1/2; 2 pieces of 1/8 make 1/4', true],
                    ['4 pieces of 1/4 make 1/2; 4 pieces of 1/8 make 1/4', false],
                    ['2 pieces of 1/4 make 1/2; 4 pieces of 1/8 make 1/4', false],
                    ['1 piece of 1/4 make 1/2; 2 pieces of 1/8 make 1/4', false],
                ],
            ],

            // Section C: SA (Q26–Q31)
            [
                'name' => 'Q26. On page 63 (Q1), explain why the heart with a horizontal line is NOT divided into halves, while the vertical house and clover ARE divided into halves.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'A half requires 2 equal parts of the same size/shape. The vertical line on the house and clover creates two matching equal halves, whereas the horizontal line on the heart makes a wider top part and a narrow pointed bottom part.',
                'options' => [
                    ['Halves must be equal in size: vertical lines on house & clover give equal halves, while horizontal line on heart gives unequal top and bottom', true],
                    ['Because hearts cannot be divided in half', false],
                    ['All 5 figures on page 63 are divided into equal halves', false],
                    ['Horizontal lines never make equal halves on any shape', false],
                ],
            ],
            [
                'name' => 'Q27. Write the fractions for Karan\'s 4-topping dosa (page 72) and the two custom dosas on page 73: (a) 2/3 Spicy onion + 1/3 Classic potato, and (b) 3/8 Classic potato + 1/8 Chilly paneer + 4/8 Tangy tomato.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '4-topping dosa: 1/4 each. Custom dosa (a): 2/3 + 1/3 = 3/3 (1 whole). Custom dosa (b): 3/8 + 1/8 + 4/8 = 8/8 (1 whole).',
                'options' => [
                    ['4-topping: 1/4 each; (a) 2/3+1/3=1 whole; (b) 3/8+1/8+4/8=1 whole', true],
                    ['4-topping: 1/2 each; (a) 2/3+2/3; (b) 3/8+2/8+4/8', false],
                    ['Custom dosa (b) has 9/8 total', false],
                    ['Custom dosa (a) has 4 equal slices', false],
                ],
            ],
            [
                'name' => 'Q28. Compare using <, =, or >: (a) 1/9 ___ 1/6; (b) 2/3 ___ 1/2; (c) 1/2 ___ 4/8.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 1/9 < 1/6; (b) 2/3 > 1/2; (c) 1/2 = 4/8.',
                'options' => [
                    ['(a) <, (b) >, (c) =', true],
                    ['(a) >, (b) <, (c) =', false],
                    ['(a) <, (b) <, (c) >', false],
                    ['(a) =, (b) >, (c) <', false],
                ],
            ],
            [
                'name' => 'Q29. Find the number of items in each case: (a) 1/4 of 8 diyas, (b) 1/3 of 9 friends, (c) 1/5 of 15 pots, (d) 1/4 of 16 barfis.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 2 diyas, (b) 3 friends, (c) 3 pots, (d) 4 barfis.',
                'options' => [
                    ['(a) 2, (b) 3, (c) 3, (d) 4', true],
                    ['(a) 4, (b) 3, (c) 5, (d) 4', false],
                    ['(a) 2, (b) 6, (c) 3, (d) 8', false],
                    ['(a) 2, (b) 3, (c) 5, (d) 8', false],
                ],
            ],
            [
                'name' => 'Q30. Look at the 3×3 grids on page 79 (Q3). Explain how to find the fraction for each of the 3 pictures: 1/2, 1/3, and 1/6.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '1st grid: 9 out of 18 equal triangles = 9/18 = 1/2. 2nd grid: 3 out of 9 equal squares = 3/9 = 1/3. 3rd grid: 3 out of 18 equal triangles = 3/18 = 1/6.',
                'options' => [
                    ['9/18 = 1/2; 3/9 = 1/3; 3/18 = 1/6', true],
                    ['4/9 = 1/2; 3/9 = 1/3; 2/9 = 1/6', false],
                    ['9/18 = 1/3; 3/9 = 1/2; 3/18 = 1/6', false],
                    ['1/4, 1/3, 1/8', false],
                ],
            ],
            [
                'name' => 'Q31. Rohan\'s ribbon is 4 times as long as Mohan\'s ribbon (Mohan\'s is 1/4 of Rohan\'s). If Mohan\'s ribbon is 7 cm, how long is Rohan\'s? What if Rohan\'s ribbon is 24 cm — how long is Mohan\'s?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'If Mohan = 7 cm, Rohan = 4 × 7 = 28 cm. If Rohan = 24 cm, Mohan = 24 ÷ 4 = 6 cm.',
                'options' => [
                    ['Rohan = 28 cm; Mohan = 6 cm', true],
                    ['Rohan = 14 cm; Mohan = 12 cm', false],
                    ['Rohan = 21 cm; Mohan = 8 cm', false],
                    ['Rohan = 28 cm; Mohan = 8 cm', false],
                ],
            ],

            // Section D: LA (Q32–Q35)
            [
                'name' => 'Q32. Trace the full Dhokla Sharing story (pages 66–69): (a) shares for 2, 3, 4, 5, 6, 8, 9 people; (b) Sumedha\'s total if Idha and Vinayak both give their 1/5 shares to her; (c) why 5 pieces of 1/5 make 1 whole and 6 pieces of 1/6 make 1 whole.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 1/2, 1/3, 1/4, 1/5, 1/6, 1/8, 1/9. (b) 1/5 + 1/5 + 1/5 = 3/5. (c) Joining all n equal parts of size 1/n reconstructs the complete whole (5/5 = 1, 6/6 = 1).',
                'options' => [
                    ['(a) 1/2, 1/3, 1/4, 1/5, 1/6, 1/8, 1/9; (b) 3/5; (c) Joining all n equal 1/n parts makes 1 whole (5/5 = 1, 6/6 = 1)', true],
                    ['(a) 1/2 to 1/9; (b) 2/5; (c) 5 pieces of 1/5 make 1/2', false],
                    ['(a) 2, 3, 4, 5, 6, 8, 9; (b) 1/5', false],
                    ['More people sharing gives each person a larger fraction', false],
                ],
            ],
            [
                'name' => 'Q33. Design and explain the Flower Garden activities (pages 70–72): (1) 5-part garden as Rose replaces other flowers (1/5 → 2/5 → 3/5 → 4/5 → 5/5), and (2) 7-part gardens (a) 1/7+3/7+3/7, (b) 3/7+2/7+2/7, (c) 5/7+2/7.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'In the 5-part garden, each section is 1/5; replacing other flowers adds 1/5 each time up to 5/5 (whole). In the 7-part gardens, each section is 1/7, and the fractions in (a), (b), and (c) each sum to 7/7 = 1 whole.',
                'options' => [
                    ['5-part: 1/5 steps from 1/5 to 5/5; 7-part: each part is 1/7, and (a), (b), (c) each total 7/7 = 1 whole', true],
                    ['5-part totals 4/5; 7-part totals 6/7', false],
                    ['Each part in a 7-part garden is 1/5', false],
                    ['5/5 means 5 whole gardens', false],
                ],
            ],
            [
                'name' => 'Q34. Use the Fraction Chart (page 77) to answer all 5 questions and list 3 sets of equivalent fractions: (1) 1/4s in 1/2, (2) 2/3 vs 1/2, (3) ten 1/10s = 1 whole?, (4) three 1/6s = two 1/8s?, (5) 1/8s in 1/4.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(1) 2; (2) 2/3 > 1/2; (3) True; (4) False (1/2 ≠ 1/4); (5) 2. Equivalent sets: 1/2 = 2/4 = 3/6 = 4/8 = 5/10; 1/3 = 2/6 = 3/9; 1/4 = 2/8.',
                'options' => [
                    ['(1) 2, (2) 2/3 > 1/2, (3) True, (4) False, (5) 2; Sets: 1/2=2/4=3/6=4/8=5/10, 1/3=2/6=3/9, 1/4=2/8', true],
                    ['(1) 4, (2) 2/3 < 1/2, (3) False, (4) True, (5) 4', false],
                    ['(1) 2, (2) 2/3 > 1/2, (3) True, (4) True, (5) 2', false],
                    ['1/3 = 2/4 = 3/6', false],
                ],
            ],
            [
                'name' => 'Q35. Explain how to test whether a shape is divided into equal parts using Bablu\'s 4 squares and the 3 children\'s-claim figures on page 78, and state which fractions are valid.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Parts must have equal area (size), not just look similar in count. Bablu\'s 1st and 4th squares have 4 equal parts (1/4 each); 2nd and 3rd do not. On Q2: Kishore (1/4 on diamond) and Gita (1/4 on triangle) are valid; the circle\'s horizontal strips have unequal areas so Perry (1/6) and Kunj (1/3) are both invalid.',
                'options' => [
                    ['Equal area is required: Bablu 1st & 4th (1/4) valid; Q2: Kishore (1/4) & Gita (1/4) valid; circle horizontal strips are unequal', true],
                    ['Counting parts alone is enough even if areas differ', false],
                    ['Bablu 2nd & 3rd squares are 1/5 and 1/4', false],
                    ['Perry (1/6) is valid on the horizontally sliced circle', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Equal Sharing of Paper & Dhokla): Ikra divides a sheet into 1/2 and two 1/4s for Samina. Meanwhile, Sumedha shares 1 dhokla among 4 friends. Answer: (i) Does 2/4 equal 1/2? (ii) How many quarters make 1 whole sheet? (iii) What fraction of dhokla does each of the 4 friends get?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Yes, 2/4 = 1/2. (ii) 4 quarters. (iii) 1/4.',
                'options' => [
                    ['(i) Yes, (ii) 4 quarters, (iii) 1/4', true],
                    ['(i) No, (ii) 2 quarters, (iii) 1/3', false],
                    ['(i) Yes, (ii) 8 quarters, (iii) 1/5', false],
                    ['(i) No, (ii) 4 quarters, (iii) 1/2', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Do It Yourself Dosa): Look at the 8-slice dosa (page 73 top-right): 2 slices Tangy tomato, 3 slices Classic potato, 3 slices Spicy onion. Answer: (i) Write the fraction for Tangy tomato. (ii) Write the fraction for Classic potato. (iii) Which two toppings have the same fraction?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 2/8 (or 1/4). (ii) 3/8. (iii) Classic potato and Spicy onion (3/8 each).',
                'options' => [
                    ['(i) 2/8 (1/4), (ii) 3/8, (iii) Classic potato & Spicy onion', true],
                    ['(i) 1/8, (ii) 3/8, (iii) Tangy tomato & Classic potato', false],
                    ['(i) 3/8, (ii) 2/8, (iii) Tangy tomato & Spicy onion', false],
                    ['(i) 2/8, (ii) 4/8, (iii) None', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Coloured Grid & Hexagons): On page 79, a 3×3 square grid has 3 green squares out of 9; another 6-hexagon cluster has 4 blue and 2 orange hexagons. Answer: (i) Write the green fraction in the 3×3 grid. (ii) Write the orange fraction in the hexagon cluster. (iii) Which is greater: 4/6 or 3/9?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 3/9 (or 1/3). (ii) 2/6 (or 1/3). (iii) 4/6 (2/3) > 3/9 (1/3).',
                'options' => [
                    ['(i) 3/9 (1/3), (ii) 2/6 (1/3), (iii) 4/6', true],
                    ['(i) 6/9, (ii) 4/6, (iii) 3/9', false],
                    ['(i) 1/2, (ii) 1/2, (iii) Both equal', false],
                    ['(i) 3/9, (ii) 4/6, (iii) 3/9', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Sharing and Measuring, Board Set-5', $questions);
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
