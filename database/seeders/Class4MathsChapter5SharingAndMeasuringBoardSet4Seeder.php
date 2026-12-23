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

class Class4MathsChapter5SharingAndMeasuringBoardSet4Seeder extends Seeder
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
                'name' => 'Q1. Ikra and Samina share 1 drawing sheet equally. If Ikra gets 1/2 and Samina gets 2/4, who gets the larger piece?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Neither gets a larger piece; 1/2 and 2/4 are equal.',
                'options' => [
                    ['Neither — both get equal shares', true],
                    ['Samina gets more', false],
                    ['Ikra gets more', false],
                    ['Ikra gets 3/4', false],
                ],
            ],
            [
                'name' => 'Q2. On page 63 (Q2), if you draw a line dividing a 6-pointed star into two equal halves, each half is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Each of the 2 equal parts is 1/2.',
                'options' => [
                    ['1/2', true],
                    ['1/4', false],
                    ['1/6', false],
                    ['1/3', false],
                ],
            ],
            [
                'name' => 'Q3. On page 64 (Q3), dividing a diamond (rhombus) or rectangle into 4 equal parts gives four:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Four quarters (1/4 each).',
                'options' => [
                    ['Quarters (1/4 each)', true],
                    ['Halves (1/2 each)', false],
                    ['Fifths (1/5 each)', false],
                    ['Thirds (1/3 each)', false],
                ],
            ],
            [
                'name' => 'Q4. Sumedha says, "When I join 5 pieces of 1/5, it makes a whole dhokla." Is this true?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Yes, 5 pieces of 1/5 = 5/5 = 1 whole.',
                'options' => [
                    ['Yes, 5/5 = 1 whole', true],
                    ['No, it makes 1/5', false],
                    ['No, it makes 5 wholes', false],
                    ['Only 4 pieces make 1 whole', false],
                ],
            ],
            [
                'name' => 'Q5. When 1 dhokla is shared equally among 9 people, each person gets:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Each gets 1/9.',
                'options' => [
                    ['1/9', true],
                    ['1/8', false],
                    ['1/5', false],
                    ['9/1', false],
                ],
            ],
            [
                'name' => 'Q6. What happens to each person\'s share when a whole dhokla is shared among a LARGER number of people?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Each share gets smaller as the number of people increases.',
                'options' => [
                    ['Each share gets smaller', true],
                    ['Each share gets larger', false],
                    ['Each share stays the same', false],
                    ['Everyone gets 1 whole', false],
                ],
            ],
            [
                'name' => 'Q7. In Idha\'s 5-part flower garden, Mogra is 1/5, Marigold is 1/5, and Rose is in the rest. What fraction is Rose?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5/5 − 2/5 = 3/5.',
                'options' => [
                    ['3/5', true],
                    ['2/5', false],
                    ['4/5', false],
                    ['1/5', false],
                ],
            ],
            [
                'name' => 'Q8. On page 73, a dosa is divided into 8 equal slices: 4 slices of Spicy onion and 4 slices of Tangy tomato. What fraction is Spicy onion?',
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
                'name' => 'Q9. There are 12 cookies shared equally between 2 children. How many cookies does each child get?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '12 ÷ 2 = 6 cookies (1/2 of 12).',
                'options' => [
                    ['6 cookies', true],
                    ['4 cookies', false],
                    ['3 cookies', false],
                    ['2 cookies', false],
                ],
            ],
            [
                'name' => 'Q10. There are 12 cookies. If each child gets 2 cookies, how many children shared the cookies?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '12 ÷ 2 = 6 children (each gets 1/6).',
                'options' => [
                    ['6 children', true],
                    ['3 children', false],
                    ['4 children', false],
                    ['2 children', false],
                ],
            ],
            [
                'name' => 'Q11. Simran gives hairbands to 1/3 of her 9 friends. How many friends do NOT get a hairband?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 friends get hairbands, so 9 − 3 = 6 friends do not.',
                'options' => [
                    ['6 friends', true],
                    ['3 friends', false],
                    ['5 friends', false],
                    ['9 friends', false],
                ],
            ],
            [
                'name' => 'Q12. If 1/4 of a box of barfis is 4 barfis, how many barfis are in the whole box?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 × 4 = 16 barfis.',
                'options' => [
                    ['16 barfis', true],
                    ['8 barfis', false],
                    ['12 barfis', false],
                    ['20 barfis', false],
                ],
            ],
            [
                'name' => 'Q13. Which fraction is equivalent to 1/3 on page 76?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/3 = 2/6 = 4/12 = 8/24.',
                'options' => [
                    ['4/12', true],
                    ['3/12', false],
                    ['2/12', false],
                    ['1/12', false],
                ],
            ],
            [
                'name' => 'Q14. How many pieces of 1/6 make 1/2 on the Fraction Chart (page 77)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 pieces of 1/6 = 3/6 = 1/2.',
                'options' => [
                    ['3', true],
                    ['2', false],
                    ['4', false],
                    ['6', false],
                ],
            ],
            [
                'name' => 'Q15. How many pieces of 1/10 make 1/2 on the Fraction Chart (page 77)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5 pieces of 1/10 = 5/10 = 1/2.',
                'options' => [
                    ['5', true],
                    ['2', false],
                    ['10', false],
                    ['4', false],
                ],
            ],
            [
                'name' => 'Q16. On page 78 (Q2), Gita says the shaded triangle inside the large triangle is 1/4 while Balu says 1/5. Who is correct?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Gita (1/4) is correct.',
                'options' => [
                    ['Gita (1/4)', true],
                    ['Balu (1/5)', false],
                    ['Both are correct', false],
                    ['Neither is correct', false],
                ],
            ],
            [
                'name' => 'Q17. On page 79 (Q3), in the first 3×3 grid, half of the grid (9 of 18 triangles) is shaded green. What fraction is shaded?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '9/18 = 1/2.',
                'options' => [
                    ['1/2', true],
                    ['1/3', false],
                    ['1/4', false],
                    ['1/6', false],
                ],
            ],
            [
                'name' => 'Q18. On page 79 (Q3), in the third 3×3 grid, 3 out of 18 equal triangles are shaded green. What fraction is shaded?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3/18 = 1/6.',
                'options' => [
                    ['1/6 (or 3/18)', true],
                    ['1/3', false],
                    ['1/2', false],
                    ['1/4', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): Two pieces of 1/8 make 1/4. Reason (R): 2/8 simplifies to 1/4 because each quarter splits into 2 eighths.',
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
                'name' => 'Q20. Assertion (A): 1/9 is greater than 1/6 because 9 is greater than 6. Reason (R): When a whole is cut into 9 equal parts, each part is smaller than when cut into 6 equal parts.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Assertion A is false (1/9 < 1/6), while Reason R is true.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', false],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', true],
                ],
            ],

            // Section B: VSA (Q21–Q25)
            [
                'name' => 'Q21. Which is greater: (a) 1/2 or 2/4? (b) 1/4 or 1/5?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) Both are equal (1/2 = 2/4). (b) 1/4 is greater than 1/5.',
                'options' => [
                    ['(a) Both are equal; (b) 1/4 is greater', true],
                    ['(a) 2/4 is greater; (b) 1/5 is greater', false],
                    ['(a) 1/2 is greater; (b) 1/4 is greater', false],
                    ['(a) Both are equal; (b) 1/5 is greater', false],
                ],
            ],
            [
                'name' => 'Q22. Write the fraction of each person\'s share when 1 dhokla is shared equally among: (a) 3 people, (b) 6 people.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 1/3, (b) 1/6.',
                'options' => [
                    ['(a) 1/3, (b) 1/6', true],
                    ['(a) 3, (b) 6', false],
                    ['(a) 1/2, (b) 1/4', false],
                    ['(a) 1/4, (b) 1/8', false],
                ],
            ],
            [
                'name' => 'Q23. If a dosa has 3/8 Classic potato, 1/8 Chilly paneer, and the rest Tangy tomato, what fraction is Tangy tomato?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '8/8 − (3/8 + 1/8) = 4/8 (or 1/2).',
                'options' => [
                    ['4/8 (or 1/2)', true],
                    ['3/8', false],
                    ['2/8', false],
                    ['5/8', false],
                ],
            ],
            [
                'name' => 'Q24. Find: (a) 1/2 of 12 cookies, (b) 1/6 of 12 cookies.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 6 cookies, (b) 2 cookies.',
                'options' => [
                    ['(a) 6 cookies, (b) 2 cookies', true],
                    ['(a) 4 cookies, (b) 3 cookies', false],
                    ['(a) 2 cookies, (b) 6 cookies', false],
                    ['(a) 6 cookies, (b) 3 cookies', false],
                ],
            ],
            [
                'name' => 'Q25. On page 79 (Q4), write the fraction of blue hexagons in the 6-hexagon cluster (4 blue, 2 orange).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '4/6 (or 2/3).',
                'options' => [
                    ['4/6 (or 2/3)', true],
                    ['2/6 (or 1/3)', false],
                    ['4/5', false],
                    ['1/2', false],
                ],
            ],

            // Section C: SA (Q26–Q31)
            [
                'name' => 'Q26. Describe 3 different ways to fold/cut a rectangular paper into 2 equal parts (halves).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(1) Fold vertically down the middle; (2) Fold horizontally across the middle; (3) Cut diagonally from one corner to the opposite corner (or slanted line through the centre).',
                'options' => [
                    ['Vertical midline, horizontal midline, and diagonal from corner to opposite corner', true],
                    ['Cut off only one corner', false],
                    ['Fold into 4 parts and take 1', false],
                    ['Only 1 way exists for a rectangle', false],
                ],
            ],
            [
                'name' => 'Q27. Compare using <, =, or >: (a) 1/4 ___ 1/5; (b) 2/3 ___ 1/2; (c) 3/6 ___ 2/8.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 1/4 > 1/5; (b) 2/3 > 1/2; (c) 3/6 (1/2) > 2/8 (1/4).',
                'options' => [
                    ['(a) >, (b) >, (c) >', true],
                    ['(a) <, (b) >, (c) =', false],
                    ['(a) >, (b) <, (c) =', false],
                    ['(a) <, (b) <, (c) <', false],
                ],
            ],
            [
                'name' => 'Q28. Look at the 7-part flower gardens (pages 71–72): (a) Marigold 1/7, Rose 3/7, Hibiscus 3/7; (b) Lily 3/7, Marigold 2/7, Periwinkle 2/7. In (a), which two flowers share equal parts? In (b), which flower has the largest part?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'In (a), Rose and Hibiscus both have 3/7 (equal parts). In (b), Lily has the largest part (3/7).',
                'options' => [
                    ['In (a): Rose & Hibiscus (3/7 each); In (b): Lily (3/7)', true],
                    ['In (a): Marigold & Rose; In (b): Periwinkle', false],
                    ['In (a): Marigold & Hibiscus; In (b): Marigold', false],
                    ['All flowers have 1/7', false],
                ],
            ],
            [
                'name' => 'Q29. Find: (a) 1/4 of 8 diyas, (b) 1/3 of 9 friends, (c) 1/5 of 15 pots. Explain how division helps find a unit fraction of a collection.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 2, (b) 3, (c) 3. Dividing the total number of items by the denominator gives the number of items in 1 equal part.',
                'options' => [
                    ['(a) 2, (b) 3, (c) 3; divide total items by the denominator', true],
                    ['(a) 4, (b) 3, (c) 5; multiply by the denominator', false],
                    ['(a) 2, (b) 6, (c) 3; subtract the denominator', false],
                    ['(a) 8, (b) 9, (c) 15', false],
                ],
            ],
            [
                'name' => 'Q30. Complete the equivalent fraction chains: (a) 1/3 = 2/6 = ___ = ___, and (b) 1/2 = 2/4 = ___ = ___ = ___.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 4/12, 8/24; (b) 4/8, 8/16, 16/32.',
                'options' => [
                    ['(a) 4/12, 8/24; (b) 4/8, 8/16, 16/32', true],
                    ['(a) 3/9, 4/12; (b) 3/6, 5/10, 6/12', false],
                    ['(a) 4/6, 8/6; (b) 4/4, 8/4, 16/4', false],
                    ['(a) 2/12, 4/24; (b) 2/8, 4/16, 8/32', false],
                ],
            ],
            [
                'name' => 'Q31. Why is 1/2 of 16 barfis (8 barfis) twice as many as 1/4 of 16 barfis (4 barfis)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Because 1/2 is equal to 2/4 (two quarters), so 1/2 of 16 is 2 × 4 = 8 barfis.',
                'options' => [
                    ['Because 1/2 = 2/4, so 1/2 of 16 is 2 × 4 = 8 barfis', true],
                    ['Because 1/2 is smaller than 1/4', false],
                    ['Because 16 ÷ 2 = 4', false],
                    ['Because 1/4 of 16 is 8 barfis', false],
                ],
            ],

            // Section D: LA (Q32–Q35)
            [
                'name' => 'Q32. Explain the "Parts and Wholes" story of Ikra & Samina (1/2 vs 2/4) and Sumedha\'s dhokla sharing (among 2, 3, 4, 5, 6, 8, 9 people), and show why sharing among fewer people gives a bigger piece.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '1/2 and 2/4 are equal parts of the same whole. In Sumedha\'s dhokla story, shares are 1/2, 1/3, 1/4, 1/5, 1/6, 1/8, 1/9. Dividing the same whole into fewer parts gives larger pieces, so 1/6 > 1/8 and 1/9 > 1/11.',
                'options' => [
                    ['1/2 = 2/4; dhokla shares 1/2, 1/3, 1/4, 1/5, 1/6, 1/8, 1/9; fewer people = larger pieces (1/6 > 1/8)', true],
                    ['2/4 > 1/2; more people = larger pieces (1/11 > 1/9)', false],
                    ['All unit fractions are equal', false],
                    ['1/9 > 1/6', false],
                ],
            ],
            [
                'name' => 'Q33. Solve all 4 "Do It Yourself" dosa problems (page 73) and check that the fractions in each dosa add up to 8/8 = 1 whole.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Dosa 1: 5/8 + 3/8 = 8/8. Dosa 2: 2/8 + 3/8 + 3/8 = 8/8. Dosa 3: 4/8 + 4/8 = 8/8. Dosa 4: 1/8 + 3/8 + 4/8 = 8/8.',
                'options' => [
                    ['(1) 5/8+3/8=8/8; (2) 2/8+3/8+3/8=8/8; (3) 4/8+4/8=8/8; (4) 1/8+3/8+4/8=8/8', true],
                    ['(1) 4/8+4/8; (2) 1/8+3/8+4/8; (3) 5/8+3/8; (4) 2/8+3/8+3/8', false],
                    ['None of them add up to 8/8', false],
                    ['Each dosa has 6 slices', false],
                ],
            ],
            [
                'name' => 'Q34. On page 78 (Q1 & Q2), identify which of Bablu\'s 4 squares have equal parts (and their shaded fractions) and which of the 6 children\'s claims (Ameena, Kishore, Perry, Kunj, Balu, Gita) are correct.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Bablu\'s squares: 1st square (equal, 1/4) and 4th square (equal, 1/4); 2nd and 3rd squares have unequal parts. Children\'s claims: Kishore (1/4) and Gita (1/4) are correct; Ameena (1/3), Perry (1/6), Kunj (1/3), and Balu (1/5) are incorrect.',
                'options' => [
                    ['Bablu: 1st & 4th squares equal (1/4 each), 2nd & 3rd unequal; Claims: Kishore (1/4) & Gita (1/4) correct', true],
                    ['Bablu: all 4 squares equal; Claims: Ameena, Perry, Balu correct', false],
                    ['Bablu: only 2nd square equal; Claims: only Perry correct', false],
                    ['None of Bablu\'s squares have equal parts', false],
                ],
            ],
            [
                'name' => 'Q35. Use the Fraction Chart (page 77) to find at least 4 pairs/sets of equivalent fractions that make 1/2, 1/3, 1/4, and 1 whole, and explain how to combine smaller pieces to make a bigger piece.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '1/2 = 2/4 = 3/6 = 4/8 = 5/10; 1/3 = 2/6 = 3/9; 1/4 = 2/8; 1 whole = 2/2 = 3/3 = 4/4 = 5/5 = 10/10. Putting smaller equal pieces side by side on the chart matches the exact length of a larger piece.',
                'options' => [
                    ['1/2 = 2/4 = 3/6 = 4/8 = 5/10; 1/3 = 2/6 = 3/9; 1/4 = 2/8; 1 = 10/10; smaller pieces placed together match the length of a bigger piece', true],
                    ['1/2 = 1/4 + 1/8; 1/3 = 1/4', false],
                    ['1/4 = 4/8; 1/3 = 1/6', false],
                    ['Smaller pieces cannot combine to make bigger pieces', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Cookie Sharing): There are 12 chocolate-chip cookies on a tray (page 74). Answer: (i) If 3 children share them equally, how many cookies does each get? (ii) If 4 children share them equally, what fraction does each get? (iii) If 6 children share them equally, how many cookies does each get?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 4 cookies. (ii) 1/4. (iii) 2 cookies.',
                'options' => [
                    ['(i) 4 cookies, (ii) 1/4, (iii) 2 cookies', true],
                    ['(i) 3 cookies, (ii) 1/3, (iii) 6 cookies', false],
                    ['(i) 6 cookies, (ii) 1/4, (iii) 3 cookies', false],
                    ['(i) 4 cookies, (ii) 1/6, (iii) 2 cookies', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Paper Folding Equivalence): A student folds a rectangular sheet into 3 equal parts and shades 1 part (1/3). Then she folds it in half (making 6 parts) and in half again (making 12 parts). Answer: (i) How many parts out of 6 are shaded? (ii) How many parts out of 12 are shaded? (iii) Did the actual shaded area change?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 2 parts (2/6). (ii) 4 parts (4/12). (iii) No, the shaded area stayed the same.',
                'options' => [
                    ['(i) 2 parts (2/6), (ii) 4 parts (4/12), (iii) No', true],
                    ['(i) 1 part (1/6), (ii) 1 part (1/12), (iii) Yes', false],
                    ['(i) 3 parts (3/6), (ii) 6 parts (6/12), (iii) No', false],
                    ['(i) 2 parts (2/6), (ii) 3 parts (3/12), (iii) Yes', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Pots & Friends): Simran has 9 friends at her birthday party and gives hairbands to 1/3 of them. On the same page (74), there are 15 flower pots and flowers are drawn in 1/5 of them. Answer: (i) How many friends receive hairbands? (ii) How many pots have flowers? (iii) Which is greater: 1/3 or 1/5?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 3 friends. (ii) 3 pots. (iii) 1/3 > 1/5.',
                'options' => [
                    ['(i) 3 friends, (ii) 3 pots, (iii) 1/3', true],
                    ['(i) 6 friends, (ii) 5 pots, (iii) 1/5', false],
                    ['(i) 3 friends, (ii) 5 pots, (iii) 1/3', false],
                    ['(i) 9 friends, (ii) 3 pots, (iii) Both equal', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Sharing and Measuring, Board Set-4', $questions);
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
