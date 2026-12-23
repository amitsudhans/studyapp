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

class Class6MathsChapter7FractionsBoardSet1Seeder extends Seeder
{
    public function run(): void
    {
        $admin = User::whereHas('profile', fn ($q) => $q->where('type', 3))->first()
            ?? User::find(2);

        if (! $admin) {
            return;
        }

        $syllabus = Syllabus::firstOrCreate(['name' => 'CBSE/NCERT']);
        $standard = Standard::firstOrCreate(
            ['name' => 'Class 6', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Chapter 7: Fractions', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
            ['syllabus_id' => $syllabus->id]
        );

        $secA = 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)';
        $secB = 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)';
        $secC = 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)';
        $secD = 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)';
        $secE = 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)';

        $questionsData = [
            // Section A: 18 MCQs + 2 Assertion-Reason
            [
                'name' => '[Board S1] Q1. Which of the following is greater: 1/5 or 1/9?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/5', true],
                    ['1/9', false],
                    ['Both are equal', false],
                    ['Cannot be compared', false],
                ],
                'solution' => "Step 1: Sharing 1 roti among 5 children gives a larger share than sharing among 9 children.\nAnswer: 1/5",
            ],
            [
                'name' => '[Board S1] Q2. Three guavas together weigh 1 kg. If they are roughly the same size, each guava weighs:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/3 kg', true],
                    ['3 kg', false],
                    ['1/4 kg', false],
                    ['2/3 kg', false],
                ],
                'solution' => "Step 1: 1 kg divided equally among 3 guavas = 1 ÷ 3 = 1/3 kg.\nAnswer: 1/3 kg",
            ],
            [
                'name' => '[Board S1] Q3. Four friends ordered 3 glasses of sugarcane juice and shared it equally. Each one drank:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3/4 glass', true],
                    ['4/3 glass', false],
                    ['1/4 glass', false],
                    ['1/3 glass', false],
                ],
                'solution' => "Step 1: 3 glasses divided among 4 friends = 3 ÷ 4 = 3/4 glass.\nAnswer: 3/4 glass",
            ],
            [
                'name' => '[Board S1] Q4. In the fraction 5/6, what is 5 called and what is 6 called?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5 is numerator, 6 is denominator', true],
                    ['5 is denominator, 6 is numerator', false],
                    ['5 is whole part, 6 is unit', false],
                    ['Both are numerators', false],
                ],
                'solution' => "Step 1: The top number (5) is the numerator and the bottom number (6) is the denominator.\nAnswer: 5 is numerator, 6 is denominator",
            ],
            [
                'name' => '[Board S1] Q5. On a number line, 1 unit is divided into 3 equal parts. A segment covering 2 such parts has length:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2/3 unit', true],
                    ['1/3 unit', false],
                    ['3/2 units', false],
                    ['2/5 unit', false],
                ],
                'solution' => "Step 1: Each part is 1/3, so 2 parts = 2 × 1/3 = 2/3 unit.\nAnswer: 2/3 unit",
            ],
            [
                'name' => '[Board S1] Q6. How many fractions lie between 0 and 1 on the number line?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Uncountably many (infinite) fractions', true],
                    ['Only 10 fractions', false],
                    ['Only 2 fractions', false],
                    ['Zero fractions', false],
                ],
                'solution' => "Step 1: We can divide 1 unit into any number of equal parts, so infinitely many fractions lie between 0 and 1.\nAnswer: Uncountably many (infinite) fractions",
            ],
            [
                'name' => '[Board S1] Q7. How many whole units are there in the fraction 7/2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3 whole units', true],
                    ['2 whole units', false],
                    ['4 whole units', false],
                    ['7 whole units', false],
                ],
                'solution' => "Step 1: 7/2 = 3 + 1/2 = 3 1/2, which contains 3 whole units.\nAnswer: 3 whole units",
            ],
            [
                'name' => '[Board S1] Q8. Express 8/3 as a mixed fraction.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 2/3', true],
                    ['3 2/3', false],
                    ['2 1/3', false],
                    ['1 5/3', false],
                ],
                'solution' => "Step 1: 8 ÷ 3 = 2 remainder 2, so 8/3 = 2 + 2/3 = 2 2/3.\nAnswer: 2 2/3",
            ],
            [
                'name' => '[Board S1] Q9. Write the mixed number 3 3/4 as a regular (improper) fraction.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['15/4', true],
                    ['12/4', false],
                    ['9/4', false],
                    ['13/4', false],
                ],
                'solution' => "Step 1: 3 3/4 = 3 + 3/4 = 12/4 + 3/4 = 15/4.\nAnswer: 15/4",
            ],
            [
                'name' => '[Board S1] Q10. How many pieces of length 1/6 will make a length of 1/2 on the fraction wall?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3 pieces', true],
                    ['2 pieces', false],
                    ['4 pieces', false],
                    ['6 pieces', false],
                ],
                'solution' => "Step 1: 1/2 = 3/6 = 3 × (1/6), so 3 pieces are needed.\nAnswer: 3 pieces",
            ],
            [
                'name' => '[Board S1] Q11. What is the simplest form of 4/6 and 6/9?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2/3', true],
                    ['1/3', false],
                    ['3/4', false],
                    ['4/9', false],
                ],
                'solution' => "Step 1: 4÷2 / 6÷2 = 2/3 and 6÷3 / 9÷3 = 2/3.\nAnswer: 2/3",
            ],
            [
                'name' => '[Board S1] Q12. Express 16/20 in lowest terms.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4/5', true],
                    ['8/10', false],
                    ['2/5', false],
                    ['3/4', false],
                ],
                'solution' => "Step 1: Divide numerator and denominator by HCF 4: 16÷4 / 20÷4 = 4/5.\nAnswer: 4/5",
            ],
            [
                'name' => '[Board S1] Q13. Which is greater: 4/5 or 7/9?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4/5', true],
                    ['7/9', false],
                    ['Both are equal', false],
                    ['Cannot be determined', false],
                ],
                'solution' => "Step 1: 4/5 = 36/45 and 7/9 = 35/45.\nStep 2: 36/45 > 35/45, so 4/5 > 7/9.\nAnswer: 4/5",
            ],
            [
                'name' => '[Board S1] Q14. Find the sum of 2/5 and 1/5.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3/5', true],
                    ['3/10', false],
                    ['1/5', false],
                    ['2/25', false],
                ],
                'solution' => "Step 1: Same denominator 5: (2 + 1)/5 = 3/5.\nAnswer: 3/5",
            ],
            [
                'name' => '[Board S1] Q15. Using Brahmagupta’s method, find 1/4 + 1/3.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7/12', true],
                    ['2/7', false],
                    ['5/12', false],
                    ['1/12', false],
                ],
                'solution' => "Step 1: 1/4 = 3/12 and 1/3 = 4/12.\nStep 2: 3/12 + 4/12 = 7/12.\nAnswer: 7/12",
            ],
            [
                'name' => '[Board S1] Q16. Subtract 4/7 from 6/7.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2/7', true],
                    ['10/7', false],
                    ['2/14', false],
                    ['1/7', false],
                ],
                'solution' => "Step 1: 6/7 − 4/7 = (6 − 4)/7 = 2/7.\nAnswer: 2/7",
            ],
            [
                'name' => '[Board S1] Q17. In ancient India (Sanskrit), what was a fraction called, meaning "broken"?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Bhinna', true],
                    ['Tri-pada', false],
                    ['Sutra', false],
                    ['Ganita', false],
                ],
                'solution' => "Step 1: In Sanskrit, a fraction was called 'bhinna' (meaning broken), as well as bhaga or ansha.\nAnswer: Bhinna",
            ],
            [
                'name' => '[Board S1] Q18. Find the unique set of three different fractional units (unit fractions) that add up to 1.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/2, 1/3, and 1/6', true],
                    ['1/2, 1/4, and 1/6', false],
                    ['1/3, 1/4, and 1/5', false],
                    ['1/2, 1/3, and 1/4', false],
                ],
                'solution' => "Step 1: 1/2 + 1/3 + 1/6 = 3/6 + 2/6 + 1/6 = 6/6 = 1.\nAnswer: 1/2, 1/3, and 1/6",
            ],
            [
                'name' => "[Board S1] Q19. Assertion (A): 1/100 is greater than 1/200.\nReason (R): When 1 whole is divided into more equal parts, each share becomes smaller.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 100 equal parts give larger shares than 200 equal parts, so 1/100 > 1/200.\nAnswer: Both A and R are true, and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S1] Q20. Assertion (A): It is possible for two different fractional units (unit fractions) to add up to 1.\nReason (R): 1/2 is the largest fractional unit, and 1/2 + 1/2 = 1.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'solution' => "Step 1: Replacing one 1/2 with any smaller unit fraction makes the sum less than 1, so A is false and R is true.\nAnswer: A is false, but R is true",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S1] Q21. The big fish weighs 1/2 kg and the small fish weighs 1/4 kg. What is their combined weight?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['3/4 kg', true],
                    ['2/6 kg', false],
                    ['1/4 kg', false],
                    ['1/2 kg', false],
                ],
                'solution' => "Step 1: 1/2 + 1/4 = 2/4 + 1/4 = 3/4 kg.\nAnswer: 3/4 kg",
            ],
            [
                'name' => '[Board S1] Q22. Express 36/60 in lowest terms.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['3/5', true],
                    ['9/15', false],
                    ['18/30', false],
                    ['6/10', false],
                ],
                'solution' => "Step 1: Divide numerator and denominator by 12: 36÷12 / 60÷12 = 3/5.\nAnswer: 3/5",
            ],
            [
                'name' => '[Board S1] Q23. Find the missing numerator: 5 glasses of juice shared among 4 friends is the same as ___ glasses shared among 8 friends (5/4 = ?/8).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['10', true],
                    ['8', false],
                    ['12', false],
                    ['15', false],
                ],
                'solution' => "Step 1: Multiply numerator and denominator by 2: (5×2)/(4×2) = 10/8.\nAnswer: 10",
            ],
            [
                'name' => '[Board S1] Q24. Find 3/4 − 2/3 using Brahmagupta’s method.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['1/12', true],
                    ['1/7', false],
                    ['5/12', false],
                    ['1/6', false],
                ],
                'solution' => "Step 1: 3/4 = 9/12 and 2/3 = 8/12.\nStep 2: 9/12 − 8/12 = 1/12.\nAnswer: 1/12",
            ],
            [
                'name' => '[Board S1] Q25. Write 47/9 as a mixed fraction.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['5 2/9', true],
                    ['4 11/9', false],
                    ['5 3/9', false],
                    ['6 2/9', false],
                ],
                'solution' => "Step 1: 47 ÷ 9 = 5 with remainder 2, so 47/9 = 5 2/9.\nAnswer: 5 2/9",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S1] Q26. Arrange these fraction words in ascending order (smallest to biggest): One and a half, three quarters, one and a quarter, half, quarter, two and a half.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1/4, 1/2, 3/4, 1 1/4, 1 1/2, 2 1/2', true],
                    ['1/2, 1/4, 3/4, 1 1/4, 1 1/2, 2 1/2', false],
                    ['1/4, 3/4, 1/2, 1 1/2, 1 1/4, 2 1/2', false],
                    ['2 1/2, 1 1/2, 1 1/4, 3/4, 1/2, 1/4', false],
                ],
                'solution' => "Step 1: Quarter (1/4) < half (1/2) < three quarters (3/4) < one and a quarter (1 1/4) < one and a half (1 1/2) < two and a half (2 1/2).\nAnswer: 1/4, 1/2, 3/4, 1 1/4, 1 1/2, 2 1/2",
            ],
            [
                'name' => '[Board S1] Q27. Three rotis are shared equally by four children. Write the share of each child, the division fact, the addition fact, and the multiplication fact.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Share: 3/4; Div: 3÷4=3/4; Add: 3=3/4+3/4+3/4+3/4; Mul: 3=4×3/4', true],
                    ['Share: 4/3; Div: 4÷3=4/3; Add: 4=4/3+4/3+4/3; Mul: 4=3×4/3', false],
                    ['Share: 1/4; Div: 1÷4=1/4; Add: 1=1/4+1/4+1/4+1/4; Mul: 1=4×1/4', false],
                    ['Share: 3/4; Div: 3÷4=3/4; Add: 3=3/4+3/4; Mul: 3=2×3/4', false],
                ],
                'solution' => "Step 1: Each gets 3/4 roti.\nStep 2: 3 ÷ 4 = 3/4; 3 = 3/4 + 3/4 + 3/4 + 3/4; 3 = 4 × (3/4).\nAnswer: Share: 3/4; Div: 3÷4=3/4; Add: 3=3/4+3/4+3/4+3/4; Mul: 3=4×3/4",
            ],
            [
                'name' => '[Board S1] Q28. Express the following fractions in lowest terms: (a) 17/51, (b) 64/144, (c) 126/147.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 1/3, (b) 4/9, (c) 6/7', true],
                    ['(a) 1/3, (b) 8/18, (c) 6/7', false],
                    ['(a) 1/4, (b) 4/9, (c) 3/7', false],
                    ['(a) 1/3, (b) 4/9, (c) 18/21', false],
                ],
                'solution' => "Step 1: 17/51 = 1/3 (÷17); 64/144 = 4/9 (÷16); 126/147 = 6/7 (÷21).\nAnswer: (a) 1/3, (b) 4/9, (c) 6/7",
            ],
            [
                'name' => '[Board S1] Q29. Write the fractions 7/10, 11/15, and 2/5 in ascending order.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['2/5 < 7/10 < 11/15', true],
                    ['7/10 < 2/5 < 11/15', false],
                    ['11/15 < 7/10 < 2/5', false],
                    ['2/5 < 11/15 < 7/10', false],
                ],
                'solution' => "Step 1: Common denominator 30: 2/5 = 12/30, 7/10 = 21/30, 11/15 = 22/30.\nStep 2: 12/30 < 21/30 < 22/30.\nAnswer: 2/5 < 7/10 < 11/15",
            ],
            [
                'name' => '[Board S1] Q30. Rahim mixes 2/3 litres of yellow paint with 3/4 litres of blue paint to make green paint. What is the volume of green paint he has made?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1 5/12 litres (17/12 litres)', true],
                    ['5/7 litres', false],
                    ['1 1/12 litres', false],
                    ['1 7/12 litres', false],
                ],
                'solution' => "Step 1: 2/3 + 3/4 = 8/12 + 9/12 = 17/12 = 1 5/12 litres.\nAnswer: 1 5/12 litres (17/12 litres)",
            ],
            [
                'name' => '[Board S1] Q31. Jaya’s school is 7/10 km from her home. She takes an auto for 1/2 km and walks the remaining distance. How much does she walk daily?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1/5 km', true],
                    ['2/5 km', false],
                    ['1/10 km', false],
                    ['3/10 km', false],
                ],
                'solution' => "Step 1: 7/10 − 1/2 = 7/10 − 5/10 = 2/10 = 1/5 km.\nAnswer: 1/5 km",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S1] Q32. Compare 3/4 and 7/10 using equivalent fractions with the same denominator (two ways: denominator 40 and denominator 20), and state which group gets a larger share: 3 glasses of juice among 4 children or 7 glasses among 10 children.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['3/4 = 30/40 = 15/20 and 7/10 = 28/40 = 14/20; Group 1 (3/4) gets a larger share', true],
                    ['3/4 = 28/40 and 7/10 = 30/40; Group 2 (7/10) gets a larger share', false],
                    ['Both groups get the exact same share', false],
                    ['3/4 = 12/20 and 7/10 = 14/20; Group 2 gets a larger share', false],
                ],
                'solution' => "Step 1: 3/4 = 30/40 = 15/20; 7/10 = 28/40 = 14/20.\nStep 2: 30/40 > 28/40, so Group 1 (3/4) gets more.\nAnswer: 3/4 = 30/40 = 15/20 and 7/10 = 28/40 = 14/20; Group 1 (3/4) gets a larger share",
            ],
            [
                'name' => '[Board S1] Q33. Add the following fractions using Brahmagupta’s method: (a) 3/4 + 1/3 + 1/5, and (b) 2/3 + 4/5 + 3/7.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 77/60 (1 17/60); (b) 199/105 (1 94/105)', true],
                    ['(a) 5/12; (b) 9/15', false],
                    ['(a) 73/60; (b) 189/105', false],
                    ['(a) 77/60; (b) 191/105', false],
                ],
                'solution' => "Step 1: (a) 45/60 + 20/60 + 12/60 = 77/60.\nStep 2: (b) 70/105 + 84/105 + 45/105 = 199/105.\nAnswer: (a) 77/60 (1 17/60); (b) 199/105 (1 94/105)",
            ],
            [
                'name' => '[Board S1] Q34. Write the fractions 25/16, 7/8, 13/4, and 17/32 in descending order by converting them to a common denominator.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['13/4 > 25/16 > 7/8 > 17/32', true],
                    ['25/16 > 13/4 > 7/8 > 17/32', false],
                    ['13/4 > 7/8 > 25/16 > 17/32', false],
                    ['17/32 > 7/8 > 25/16 > 13/4', false],
                ],
                'solution' => "Step 1: Convert to denominator 32: 13/4 = 104/32, 25/16 = 50/32, 7/8 = 28/32, 17/32 = 17/32.\nStep 2: 104/32 > 50/32 > 28/32 > 17/32.\nAnswer: 13/4 > 25/16 > 7/8 > 17/32",
            ],
            [
                'name' => '[Board S1] Q35. Geeta bought 2/5 m of lace and Shamim bought 3/4 m of the same lace for a tablecloth border of perimeter 1 m. Find the total length of lace bought, whether it is sufficient, and how much extra lace remains (if any).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Total = 23/20 m (1 3/20 m); Yes, sufficient; 3/20 m extra remains', true],
                    ['Total = 5/9 m; No, not sufficient', false],
                    ['Total = 19/20 m; No, 1/20 m short', false],
                    ['Total = 1 1/20 m; Yes, 1/20 m extra remains', false],
                ],
                'solution' => "Step 1: 2/5 + 3/4 = 8/20 + 15/20 = 23/20 = 1 3/20 m.\nStep 2: Since 1 3/20 m > 1 m, it is sufficient with 3/20 m extra.\nAnswer: Total = 23/20 m (1 3/20 m); Yes, sufficient; 3/20 m extra remains",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S1] Q36. Case Study 1 — Chikki Sharing (Page 175):\nMeena’s father made some chikki. Meena ate 1/2 of it and her younger brother ate 1/4 of it.\n(i) How much of the total chikki did Meena and her brother eat together?\n(ii) How much of the total chikki is remaining?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 3/4 eaten; (ii) 1/4 remaining', true],
                    ['(i) 2/6 eaten; (ii) 4/6 remaining', false],
                    ['(i) 1/4 eaten; (ii) 3/4 remaining', false],
                    ['(i) 3/4 eaten; (ii) 1/2 remaining', false],
                ],
                'solution' => "Step 1: Eaten = 1/2 + 1/4 = 2/4 + 1/4 = 3/4.\nStep 2: Remaining = 1 − 3/4 = 1/4.\nAnswer: (i) 3/4 eaten; (ii) 1/4 remaining",
            ],
            [
                'name' => "[Board S1] Q37. Case Study 2 — Park Running Time (Page 182, Q3b):\nJeevika takes 10/3 minutes to complete a round of the park, and her friend Namit takes 13/4 minutes to do the same.\n(i) Convert both times to a common denominator 12.\n(ii) Who takes less time and by how much?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Jeevika: 40/12 min, Namit: 39/12 min; (ii) Namit takes less time by 1/12 minute', true],
                    ['(i) Jeevika: 39/12 min, Namit: 40/12 min; (ii) Jeevika takes less time by 1/12 minute', false],
                    ['(i) Jeevika: 30/12 min, Namit: 39/12 min; (ii) Jeevika takes less time by 9/12 minute', false],
                    ['Both take the exact same time', false],
                ],
                'solution' => "Step 1: 10/3 = 40/12; 13/4 = 39/12.\nStep 2: 40/12 − 39/12 = 1/12 min.\nAnswer: (i) Jeevika: 40/12 min, Namit: 39/12 min; (ii) Namit takes less time by 1/12 minute",
            ],
            [
                'name' => "[Board S1] Q38. Case Study 3 — Cake Sharing Groups (Page 166–167):\nAnil was in Group 1 where 2 cakes were divided equally among 5 children. Another Group 2 has 4 cakes divided equally among 10 children.\n(i) How much cake does Anil get?\n(ii) Are the shares in Group 1 and Group 2 equal? What are such fractions called?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 2/5 cake; (ii) Yes (2/5 = 4/10), called equivalent fractions', true],
                    ['(i) 5/2 cake; (ii) No, Group 2 gets more', false],
                    ['(i) 2/5 cake; (ii) No, 4/10 is larger than 2/5', false],
                    ['(i) 1/5 cake; (ii) Yes, called unit fractions', false],
                ],
                'solution' => "Step 1: Anil gets 2 ÷ 5 = 2/5 cake.\nStep 2: Group 2 share = 4/10 = 2/5, so both shares are equal (equivalent fractions).\nAnswer: (i) 2/5 cake; (ii) Yes (2/5 = 4/10), called equivalent fractions",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Fractions, Board Set-1',
            $questionsData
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
