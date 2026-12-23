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

class Class5MathsChapter2FractionsBoardSet3Seeder extends Seeder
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
            ['name' => 'Chapter 2: Fractions', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => '[Board S3] Q1. If a fraction strip shows 1/3 shaded and each third is split into 2 equal parts, what fraction of the strip is shaded?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/6', false],
                    ['2/6', true],
                    ['3/6', false],
                    ['2/3', false],
                ],
                'solution' => "Step 1: Splitting each of 3 parts into 2 gives 6 parts total, with 2 shaded = 2/6.\nAnswer: 2/6",
            ],
            [
                'name' => '[Board S3] Q2. Which of these pairs represents equivalent fractions?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/2 and 2/4', true],
                    ['1/2 and 1/4', false],
                    ['1/3 and 1/6', false],
                    ['2/3 and 3/4', false],
                ],
                'solution' => "Step 1: 1/2 = (1×2)/(2×2) = 2/4.\nAnswer: 1/2 and 2/4",
            ],
            [
                'name' => '[Board S3] Q3. How many 1/12 pieces make 1/2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', false],
                    ['3', false],
                    ['4', false],
                    ['6', true],
                ],
                'solution' => "Step 1: 6/12 = 1/2.\nAnswer: 6",
            ],
            [
                'name' => '[Board S3] Q4. How many 1/8 pieces make 1/4?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1', false],
                    ['2', true],
                    ['4', false],
                    ['8', false],
                ],
                'solution' => "Step 1: 2/8 = 1/4.\nAnswer: 2",
            ],
            [
                'name' => '[Board S3] Q5. Fill in the missing denominator: 4/7 = 8/___.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10', false],
                    ['12', false],
                    ['14', true],
                    ['21', false],
                ],
                'solution' => "Step 1: 4 × 2 = 8, so 7 × 2 = 14.\nAnswer: 14",
            ],
            [
                'name' => '[Board S3] Q6. Which fraction is equivalent to 2/5?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4/10', true],
                    ['4/5', false],
                    ['2/10', false],
                    ['5/10', false],
                ],
                'solution' => "Step 1: (2×2)/(5×2) = 4/10.\nAnswer: 4/10",
            ],
            [
                'name' => '[Board S3] Q7. Compare 3/5 and 4/5.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3/5 > 4/5', false],
                    ['3/5 < 4/5', true],
                    ['3/5 = 4/5', false],
                    ['3/5 > 1', false],
                ],
                'solution' => "Step 1: With equal denominators, 3 < 4 so 3/5 < 4/5.\nAnswer: 3/5 < 4/5",
            ],
            [
                'name' => '[Board S3] Q8. Compare 6/9 and 6/10.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6/9 < 6/10', false],
                    ['6/9 > 6/10', true],
                    ['6/9 = 6/10', false],
                    ['Both are greater than 1', false],
                ],
                'solution' => "Step 1: Same numerator 6; ninths are bigger than tenths, so 6/9 > 6/10.\nAnswer: 6/9 > 6/10",
            ],
            [
                'name' => '[Board S3] Q9. On a number line, 6/2 equals:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', false],
                    ['3', true],
                    ['4', false],
                    ['6', false],
                ],
                'solution' => "Step 1: 6 ÷ 2 = 3.\nAnswer: 3",
            ],
            [
                'name' => '[Board S3] Q10. Radhika ate 6 pieces of 1/4 paratha. How many parathas did she eat?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 1/4', false],
                    ['1 1/2 (or 1 2/4)', true],
                    ['2', false],
                    ['2 1/2', false],
                ],
                'solution' => "Step 1: 6/4 = 1 + 2/4 = 1 1/2.\nAnswer: 1 1/2 (or 1 2/4)",
            ],
            [
                'name' => '[Board S3] Q11. Maa ate 8 pieces of 1/4 paratha. How many whole parathas did she eat?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1', false],
                    ['2', true],
                    ['3', false],
                    ['4', false],
                ],
                'solution' => "Step 1: 8/4 = 2 whole parathas.\nAnswer: 2",
            ],
            [
                'name' => '[Board S3] Q12. Which of these fractions is greater than 1?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3/9', false],
                    ['5/7', false],
                    ['13/11', true],
                    ['4/9', false],
                ],
                'solution' => "Step 1: 13 > 11, so 13/11 > 1.\nAnswer: 13/11",
            ],
            [
                'name' => '[Board S3] Q13. Compare 7/6 and 8/8 using 1 as a reference.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7/6 < 8/8', false],
                    ['7/6 > 8/8', true],
                    ['7/6 = 8/8', false],
                    ['Both are less than 1', false],
                ],
                'solution' => "Step 1: 7/6 > 1 while 8/8 = 1, so 7/6 > 8/8.\nAnswer: 7/6 > 8/8",
            ],
            [
                'name' => '[Board S3] Q14. Which fraction is equal to 1/2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5/10', true],
                    ['5/9', false],
                    ['3/5', false],
                    ['6/8', false],
                ],
                'solution' => "Step 1: 5 is half of 10, so 5/10 = 1/2.\nAnswer: 5/10",
            ],
            [
                'name' => '[Board S3] Q15. Which fraction is LESS than 1/2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['11/12', false],
                    ['12/15', false],
                    ['6/18', true],
                    ['8/15', false],
                ],
                'solution' => "Step 1: Half of 18 is 9, and 6 < 9, so 6/18 < 1/2.\nAnswer: 6/18",
            ],
            [
                'name' => '[Board S3] Q16. Compare 11/14 and 7/20 using 1/2 as a reference.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['11/14 < 7/20', false],
                    ['11/14 > 7/20', true],
                    ['11/14 = 7/20', false],
                    ['Cannot compare', false],
                ],
                'solution' => "Step 1: 11/14 > 7/14 = 1/2 and 7/20 < 10/20 = 1/2.\nAnswer: 11/14 > 7/20",
            ],
            [
                'name' => '[Board S3] Q17. In a 48-square grid (6×8), how many squares represent 1/12 of the grid?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3', false],
                    ['4', true],
                    ['6', false],
                    ['8', false],
                ],
                'solution' => "Step 1: 48 ÷ 12 = 4 squares.\nAnswer: 4",
            ],
            [
                'name' => '[Board S3] Q18. What is the mixed number form of 9/4?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 1/4', true],
                    ['1 3/4', false],
                    ['2 3/4', false],
                    ['3 1/4', false],
                ],
                'solution' => "Step 1: 9/4 = 8/4 + 1/4 = 2 1/4.\nAnswer: 2 1/4",
            ],
            [
                'name' => '[Board S3] Q19. Assertion (A): 6/6 is less than 19/12.\nReason (R): 6/6 equals 1, whereas 19/12 is greater than 1.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 6/6 = 1 < 19/12.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => '[Board S3] Q20. Assertion (A): 4/6 is smaller than 4/5.\nReason (R): When numerators are equal, a larger denominator means each piece is smaller.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 1/6 < 1/5, so 4 pieces of 1/6 are less than 4 pieces of 1/5.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S3] Q21. Write two equivalent fractions each for: (a) 2/3; and (b) 3/4.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 4/6, 6/9; (b) 6/8, 9/12', true],
                    ['(a) 3/4, 4/5; (b) 4/5, 5/6', false],
                    ['(a) 2/6, 2/9; (b) 3/8, 3/12', false],
                    ['(a) 4/6, 8/9; (b) 6/8, 12/12', false],
                ],
                'solution' => "Step 1: Multiply numerator and denominator by 2 and 3.\nAnswer: (a) 4/6, 6/9; (b) 6/8, 9/12",
            ],
            [
                'name' => '[Board S3] Q22. How many 1/12 pieces make: (a) 1/3; and (b) 1/6?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 4; (b) 2', true],
                    ['(a) 3; (b) 6', false],
                    ['(a) 6; (b) 4', false],
                    ['(a) 2; (b) 4', false],
                ],
                'solution' => "Step 1: 4/12 = 1/3 and 2/12 = 1/6.\nAnswer: (a) 4; (b) 2",
            ],
            [
                'name' => '[Board S3] Q23. Compare using < or >: (a) 2/6 ___ 1/6; (b) 7/9 ___ 7/11.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) > ; (b) >', true],
                    ['(a) < ; (b) <', false],
                    ['(a) > ; (b) <', false],
                    ['(a) < ; (b) >', false],
                ],
                'solution' => "Step 1: 2/6 > 1/6 (same denominator); 7/9 > 7/11 (same numerator, 1/9 > 1/11).\nAnswer: (a) > ; (b) >",
            ],
            [
                'name' => '[Board S3] Q24. Dadiji ate 10 pieces of 1/4 paratha. Write this as a mixed number.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['2 2/4 (or 2 1/2)', true],
                    ['2 1/4', false],
                    ['3 1/4', false],
                    ['1 3/4', false],
                ],
                'solution' => "Step 1: 10/4 = 8/4 + 2/4 = 2 2/4 = 2 1/2.\nAnswer: 2 2/4 (or 2 1/2)",
            ],
            [
                'name' => '[Board S3] Q25. Compare 5/7 and 3/9 using 1/2 as a reference.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['5/7 > 3/9 (since 5/7 > 1/2 and 3/9 < 1/2)', true],
                    ['5/7 < 3/9 (since 7 < 9)', false],
                    ['5/7 = 3/9', false],
                    ['3/9 > 5/7', false],
                ],
                'solution' => "Step 1: 5/7 > 3.5/7 = 1/2; 3/9 < 4.5/9 = 1/2.\nAnswer: 5/7 > 3/9 (since 5/7 > 1/2 and 3/9 < 1/2)",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S3] Q26. Write three fractions equivalent to 1/4 and three fractions equivalent to 1/5.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1/4 = 2/8 = 3/12 = 4/16; 1/5 = 2/10 = 3/15 = 4/20', true],
                    ['1/4 = 2/4 = 3/4 = 4/4; 1/5 = 2/5 = 3/5 = 4/5', false],
                    ['1/4 = 1/8 = 1/12 = 1/16; 1/5 = 1/10 = 1/15 = 1/20', false],
                    ['1/4 = 2/8 = 3/16 = 4/32; 1/5 = 2/10 = 3/20 = 4/40', false],
                ],
                'solution' => "Step 1: Multiply numerator and denominator by 2, 3, and 4.\nAnswer: 1/4 = 2/8 = 3/12 = 4/16; 1/5 = 2/10 = 3/15 = 4/20",
            ],
            [
                'name' => '[Board S3] Q27. Find the missing numbers: (a) 1/3 = ___/24; (b) 1/3 = ___/36; (c) 2/5 = ___/50.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 8; (b) 12; (c) 20', true],
                    ['(a) 6; (b) 9; (c) 10', false],
                    ['(a) 8; (b) 18; (c) 25', false],
                    ['(a) 12; (b) 12; (c) 20', false],
                ],
                'solution' => "Step 1: 8/24 = 1/3; 12/36 = 1/3; 20/50 = 2/5.\nAnswer: (a) 8; (b) 12; (c) 20",
            ],
            [
                'name' => '[Board S3] Q28. Show on a number line logic how 5/3 and 9/8 are greater than 1: express both as mixed numbers.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['5/3 = 1 2/3 and 9/8 = 1 1/8 (both lie past 1)', true],
                    ['5/3 = 1 1/3 and 9/8 = 1 3/8', false],
                    ['5/3 = 2 1/3 and 9/8 = 2 1/8', false],
                    ['5/3 = 1 2/3 and 9/8 = 8/9', false],
                ],
                'solution' => "Step 1: 5/3 = 3/3 + 2/3 = 1 2/3; 9/8 = 8/8 + 1/8 = 1 1/8.\nAnswer: 5/3 = 1 2/3 and 9/8 = 1 1/8 (both lie past 1)",
            ],
            [
                'name' => '[Board S3] Q29. Circle/select all fractions from [2/4, 3/5, 5/7, 7/14, 5/10, 8/16, 5/9, 6/12, 10/20, 6/8] that are equal to 1/2.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['2/4, 7/14, 5/10, 8/16, 6/12, 10/20', true],
                    ['2/4, 3/5, 7/14, 5/10, 6/8', false],
                    ['2/4, 5/9, 6/12, 10/20', false],
                    ['3/5, 5/7, 5/9, 6/8', false],
                ],
                'solution' => "Step 1: A fraction equals 1/2 when denominator = 2 × numerator.\nAnswer: 2/4, 7/14, 5/10, 8/16, 6/12, 10/20",
            ],
            [
                'name' => '[Board S3] Q30. Compare using < or >: (a) 6/7 ___ 4/10; (b) 7/12 ___ 3/11; (c) 3/9 ___ 4/7.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) > ; (b) > ; (c) <', true],
                    ['(a) < ; (b) > ; (c) <', false],
                    ['(a) > ; (b) < ; (c) >', false],
                    ['(a) < ; (b) < ; (c) >', false],
                ],
                'solution' => "Step 1: Compare each pair with 1/2: 6/7 > 1/2 > 4/10; 7/12 > 1/2 > 3/11; 3/9 < 1/2 < 4/7.\nAnswer: (a) > ; (b) > ; (c) <",
            ],
            [
                'name' => '[Board S3] Q31. In a 48-square grid (6×8), if 1/8 is shaded red, 1/6 blue, and 1/12 yellow, how many squares are shaded in total (if non-overlapping) and how many remain unshaded?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['18 squares shaded; 30 squares unshaded', true],
                    ['16 squares shaded; 32 squares unshaded', false],
                    ['20 squares shaded; 28 squares unshaded', false],
                    ['12 squares shaded; 36 squares unshaded', false],
                ],
                'solution' => "Step 1: 6 + 8 + 4 = 18 squares shaded.\nStep 2: 48 − 18 = 30 squares unshaded.\nAnswer: 18 squares shaded; 30 squares unshaded",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S3] Q32. Using your fraction kit, explain: (a) how many 1/6s make 1/3; (b) how many 1/8s make 1/4 and 1/2; and (c) how many 1/12s make 1/2, 1/3, 1/4, and 1/6.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 2; (b) 2 and 4; (c) 6, 4, 3, and 2', true],
                    ['(a) 3; (b) 4 and 2; (c) 2, 3, 4, and 6', false],
                    ['(a) 2; (b) 2 and 4; (c) 12, 6, 4, and 2', false],
                    ['(a) 2; (b) 4 and 8; (c) 6, 4, 3, and 2', false],
                ],
                'solution' => "Step 1: Divide equivalent denominators: 1/3=2/6; 1/4=2/8, 1/2=4/8; 1/2=6/12, 1/3=4/12, 1/4=3/12, 1/6=2/12.\nAnswer: (a) 2; (b) 2 and 4; (c) 6, 4, 3, and 2",
            ],
            [
                'name' => '[Board S3] Q33. Compare all 6 same-denominator pairs (page 23): (a) 1/4 ___ 3/4; (b) 3/5 ___ 4/5; (c) 5/7 ___ 2/7; (d) 7/8 ___ 3/8; (e) 5/10 ___ 6/10; (f) 2/6 ___ 1/6, and state the rule.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) <, (b) <, (c) >, (d) >, (e) <, (f) >; Rule: With the same denominator, the larger numerator gives the larger fraction', true],
                    ['(a) >, (b) >, (c) <, (d) <, (e) >, (f) <; Rule: Smaller numerator is larger', false],
                    ['(a) <, (b) <, (c) <, (d) <, (e) <, (f) <; Rule: Compare denominators', false],
                    ['(a) >, (b) <, (c) >, (d) <, (e) <, (f) >; Rule: Larger denominator is larger', false],
                ],
                'solution' => "Step 1: Same denominator means equal-sized pieces, so more pieces = larger fraction.\nAnswer: (a) <, (b) <, (c) >, (d) >, (e) <, (f) >; Rule: With the same denominator, the larger numerator gives the larger fraction",
            ],
            [
                'name' => '[Board S3] Q34. Explain why 1/3 of one chocolate can be bigger than 1/2 of another chocolate, and give an example with actual square counts from page 17.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Wholes must be the same to compare fractions directly; e.g., 1/3 of a 12-square chocolate (4 squares) > 1/2 of a 4-square chocolate (2 squares)', true],
                    ['1/3 is always greater than 1/2 regardless of size', false],
                    ['1/2 of 12 squares is 4 squares and 1/3 of 4 squares is 2 squares', false],
                    ['Fractions can never be compared at all', false],
                ],
                'solution' => "Step 1: 1/3 of 12 = 4 squares; 1/2 of 4 = 2 squares.\nStep 2: Direct fraction comparison requires the same whole.\nAnswer: Wholes must be the same to compare fractions directly; e.g., 1/3 of a 12-square chocolate (4 squares) > 1/2 of a 4-square chocolate (2 squares)",
            ],
            [
                'name' => '[Board S3] Q35. Compare all 8 pairs from page 31: (a) 2/9 vs 4/7; (b) 11/14 vs 7/20; (c) 5/7 vs 3/9; (d) 6/7 vs 4/10; (e) 9/17 vs 3/15; (f) 7/12 vs 3/11; (g) 1/3 vs 5/9; (h) 3/9 vs 4/7.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) <, (b) >, (c) >, (d) >, (e) >, (f) >, (g) <, (h) <', true],
                    ['(a) >, (b) >, (c) >, (d) >, (e) >, (f) >, (g) <, (h) <', false],
                    ['(a) <, (b) <, (c) >, (d) >, (e) <, (f) >, (g) <, (h) >', false],
                    ['(a) <, (b) >, (c) <, (d) <, (e) >, (f) <, (g) >, (h) <', false],
                ],
                'solution' => "Step 1: Using 1/2 as benchmark: in every pair, one fraction is < 1/2 and the other is > 1/2.\nAnswer: (a) <, (b) >, (c) >, (d) >, (e) >, (f) >, (g) <, (h) <",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S3] Q36. Case Study 1 — Quarter Parathas (Pages 26–27):\nRaman’s father cuts parathas into quarters (1/4). Dadaji eats 9 pieces, Raman eats 7 pieces, and Maa eats 8 pieces.\n(i) How many parathas did Dadaji eat?\n(ii) How many parathas did Raman and Maa eat together?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 2 1/4 parathas; (ii) 3 3/4 parathas', true],
                    ['(i) 2 1/2 parathas; (ii) 3 1/2 parathas', false],
                    ['(i) 9 parathas; (ii) 15 parathas', false],
                    ['(i) 2 1/4 parathas; (ii) 4 parathas', false],
                ],
                'solution' => "Step 1: Dadaji = 9/4 = 2 1/4.\nStep 2: Raman + Maa = (7+8)/4 = 15/4 = 3 3/4.\nAnswer: (i) 2 1/4 parathas; (ii) 3 3/4 parathas",
            ],
            [
                'name' => "[Board S3] Q37. Case Study 2 — Ants on a Number Line (Page 31):\nEach ant is 1/4 cm long. Ants line up nose-to-tail starting from 0 on a centimetre scale.\n(i) What is the total length of 12 ants?\n(ii) What is the total length of 16 ants?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 3 cm; (ii) 4 cm', true],
                    ['(i) 4 cm; (ii) 5 cm', false],
                    ['(i) 3 cm; (ii) 6 cm', false],
                    ['(i) 2 cm; (ii) 4 cm', false],
                ],
                'solution' => "Step 1: 12 × 1/4 = 3 cm; 16 × 1/4 = 4 cm.\nAnswer: (i) 3 cm; (ii) 4 cm",
            ],
            [
                'name' => "[Board S3] Q38. Case Study 3 — Equivalent Strip Puzzle (Pages 18 & 21):\nA rectangle is divided into 5 equal horizontal strips, with 2 strips shaded (2/5).\n(i) If a vertical line cuts every strip into 2 equal parts, what new fraction represents the shaded region?\n(ii) What if the whole is divided into 100 equal parts with the same shaded region?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 4/10; (ii) 40/100', true],
                    ['(i) 2/10; (ii) 20/100', false],
                    ['(i) 4/10; (ii) 50/100', false],
                    ['(i) 6/15; (ii) 40/100', false],
                ],
                'solution' => "Step 1: 2/5 = 4/10 = 40/100.\nAnswer: (i) 4/10; (ii) 40/100",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Fractions, Board Set-3',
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
