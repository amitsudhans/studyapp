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

class Class8MathsChapter8FractionsBoardSet5Seeder extends Seeder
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
            ['name' => 'Class 8', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Chapter 8: Working with Fractions', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => '[Board S5] Q1. Multiply and express as a mixed fraction: 4 × (1/3)',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 1/3', true],
                    ['4/12', false],
                    ['1 2/3', false],
                    ['3/4', false],
                ],
                'solution' => "Step 1: Multiply the whole number 4 by the numerator 1: 4 × 1 = 4.\nStep 2: Keep the denominator 3, giving the improper fraction 4/3.\nStep 3: Divide 4 by 3: 4 = 1 × 3 + 1, so 4/3 = 1 1/3.\nAnswer: 1 1/3",
            ],
            [
                'name' => '[Board S5] Q2. Aaron walks at a speed of 3 km/hr. How far does he walk in 2/5 of an hour?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6/5 km', true],
                    ['3/10 km', false],
                    ['15/2 km', false],
                    ['5/6 km', false],
                ],
                'solution' => "Step 1: Distance = Speed × Time.\nStep 2: Substitute Speed = 3 km/hr and Time = 2/5 hour.\nStep 3: Distance = 3 × (2/5) = (3 × 2) / 5 = 6/5 km (1 1/5 km).\nAnswer: 6/5 km",
            ],
            [
                'name' => '[Board S5] Q3. Evaluate: (1/12) × (1/18)',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/216', true],
                    ['1/30', false],
                    ['1/108', false],
                    ['1/144', false],
                ],
                'solution' => "Step 1: Multiply the numerators: 1 × 1 = 1.\nStep 2: Multiply the denominators: 12 × 18 = 216.\nStep 3: Combine to get 1/216.\nAnswer: 1/216",
            ],
            [
                'name' => '[Board S5] Q4. What is the value of 3 ÷ (7/9)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['27/7', true],
                    ['7/27', false],
                    ['21/9', false],
                    ['7/3', false],
                ],
                'solution' => "Step 1: To divide by 7/9, multiply by its reciprocal 9/7.\nStep 2: Compute 3 × (9/7) = (3 × 9) / 7 = 27/7.\nAnswer: 27/7",
            ],
            [
                'name' => '[Board S5] Q5. Find the quotient: (14/4) ÷ 2',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7/4', true],
                    ['7', false],
                    ['28/4', false],
                    ['7/8', false],
                ],
                'solution' => "Step 1: Write 2 as 2/1; its reciprocal is 1/2.\nStep 2: Multiply: (14/4) × (1/2) = 14/8.\nStep 3: Divide numerator and denominator by 2 to get 7/4.\nAnswer: 7/4",
            ],
            [
                'name' => '[Board S5] Q6. Which expression is equal to (2/3) ÷ (2/3)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1', true],
                    ['4/9', false],
                    ['9/4', false],
                    ['0', false],
                ],
                'solution' => "Step 1: Any non-zero number divided by itself equals 1.\nStep 2: Using reciprocals: (2/3) × (3/2) = 6/6 = 1.\nAnswer: 1",
            ],
            [
                'name' => '[Board S5] Q7. Evaluate: (7/4) ÷ (1/7)',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['49/4', true],
                    ['1/4', false],
                    ['4/49', false],
                    ['7/28', false],
                ],
                'solution' => "Step 1: Multiply 7/4 by the reciprocal of 1/7, which is 7/1 = 7.\nStep 2: (7/4) × 7 = (7 × 7) / 4 = 49/4.\nAnswer: 49/4",
            ],
            [
                'name' => '[Board S5] Q8. A baker needs 1/6 kg of flour for one loaf of bread. How many loaves can be baked with 5 kg of flour?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['30 loaves', true],
                    ['5/6 loaves', false],
                    ['6/5 loaves', false],
                    ['25 loaves', false],
                ],
                'solution' => "Step 1: Number of loaves = Total flour ÷ Flour per loaf.\nStep 2: Compute 5 ÷ (1/6) = 5 × 6 = 30 loaves.\nAnswer: 30 loaves",
            ],
            [
                'name' => '[Board S5] Q9. If a fraction greater than 1 is multiplied by a fraction between 0 and 1, the product is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Strictly between the two fractions', true],
                    ['Greater than both fractions', false],
                    ['Less than both fractions', false],
                    ['Always equal to 1', false],
                ],
                'solution' => "Step 1: Let a > 1 and 0 < b < 1.\nStep 2: Since b < 1, multiplying a by b gives a × b < a.\nStep 3: Since a > 1, multiplying b by a gives a × b > b.\nStep 4: Therefore, b < a × b < a, meaning the product lies strictly between the two fractions.\nAnswer: Strictly between the two fractions",
            ],
            [
                'name' => '[Board S5] Q10. Evaluate: (8/2) ÷ (4/15)',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['15', true],
                    ['16/15', false],
                    ['1/15', false],
                    ['30', false],
                ],
                'solution' => "Step 1: Simplify 8/2 = 4.\nStep 2: Divide 4 by 4/15 by multiplying by its reciprocal 15/4.\nStep 3: 4 × (15/4) = 15.\nAnswer: 15",
            ],
            [
                'name' => '[Board S5] Q11. Find the value of (1/5) ÷ (1/9).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9/5', true],
                    ['5/9', false],
                    ['1/45', false],
                    ['45', false],
                ],
                'solution' => "Step 1: Multiply 1/5 by the reciprocal of 1/9, which is 9.\nStep 2: (1/5) × 9 = 9/5.\nAnswer: 9/5",
            ],
            [
                'name' => '[Board S5] Q12. A farmer ploughs 2/3 acre in 1 hour. How many acres can he plough in 5 hours?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10/3 acres', true],
                    ['2/15 acres', false],
                    ['7/3 acres', false],
                    ['3 2/3 acres', false],
                ],
                'solution' => "Step 1: Area ploughed in 5 hours = 5 × (Area ploughed in 1 hour).\nStep 2: Compute 5 × (2/3) = 10/3 acres (3 1/3 acres).\nAnswer: 10/3 acres",
            ],
            [
                'name' => '[Board S5] Q13. If an internet connection costs ₹8 per hour, how much does 1 1/4 hours of browsing cost?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['₹10', true],
                    ['₹9', false],
                    ['₹12', false],
                    ['₹8.25', false],
                ],
                'solution' => "Step 1: Convert 1 1/4 hours to an improper fraction: 5/4 hours.\nStep 2: Total cost = (5/4) × ₹8.\nStep 3: Divide 8 by 4 to get 2, then multiply: 5 × 2 = ₹10.\nAnswer: ₹10",
            ],
            [
                'name' => '[Board S5] Q14. Evaluate: (4/6) × (3/5)',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2/5', true],
                    ['12/11', false],
                    ['7/30', false],
                    ['3/10', false],
                ],
                'solution' => "Step 1: Simplify 4/6 by dividing numerator and denominator by 2 to get 2/3.\nStep 2: Multiply (2/3) × (3/5).\nStep 3: Cancel 3 from numerator and denominator to get 2/5.\nAnswer: 2/5",
            ],
            [
                'name' => '[Board S5] Q15. Which ancient Indian scholar wrote about cancellation (apavartana) when multiplying fractions around 150 CE?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Umasvati', true],
                    ['Bhāskara II', false],
                    ['Pṛithūdakasvāmī', false],
                    ['Baudhāyana', false],
                ],
                'solution' => "Step 1: Review the historical notes in Chapter 8.\nStep 2: The Jaina scholar Umasvati (c. 150 CE) discussed reducing fractions by dividing out common factors (apavartana).\nAnswer: Umasvati",
            ],
            [
                'name' => '[Board S5] Q16. What is the product (9/7) × 6 written as a mixed fraction?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7 5/7', true],
                    ['6 5/7', false],
                    ['7 4/7', false],
                    ['8 1/7', false],
                ],
                'solution' => "Step 1: Multiply: (9 × 6) / 7 = 54/7.\nStep 2: Divide 54 by 7: 7 × 7 = 49, remainder = 54 − 49 = 5.\nStep 3: Write as a mixed fraction: 7 5/7.\nAnswer: 7 5/7",
            ],
            [
                'name' => '[Board S5] Q17. Evaluate: (2/3) ÷ (3/5)',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10/9', true],
                    ['2/5', false],
                    ['9/10', false],
                    ['6/15', false],
                ],
                'solution' => "Step 1: Multiply 2/3 by the reciprocal of 3/5, which is 5/3.\nStep 2: (2 × 5) / (3 × 3) = 10/9.\nAnswer: 10/9",
            ],
            [
                'name' => '[Board S5] Q18. What is the product (13/11) × 6 as a mixed fraction?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7 1/11', true],
                    ['6 1/11', false],
                    ['7 2/11', false],
                    ['8 1/11', false],
                ],
                'solution' => "Step 1: Multiply: (13 × 6) / 11 = 78/11.\nStep 2: Divide 78 by 11: 11 × 7 = 77, remainder = 78 − 77 = 1.\nStep 3: Write as a mixed fraction: 7 1/11.\nAnswer: 7 1/11",
            ],
            [
                'name' => '[Board S5] Q19. Assertion (A): Dividing 12 by 2/3 gives 18, which is greater than 12. Reason (R): Dividing a positive number by a fraction strictly between 0 and 1 always gives a quotient greater than the dividend.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
                'solution' => "Step 1: Check Assertion (A): 12 ÷ (2/3) = 12 × (3/2) = 18, and 18 > 12. So A is true.\nStep 2: Check Reason (R): When the divisor d satisfies 0 < d < 1, its reciprocal 1/d > 1, so multiplying the dividend by 1/d increases it. Thus R is true.\nStep 3: R explains why 12 ÷ (2/3) > 12.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
            ],
            [
                'name' => '[Board S5] Q20. Assertion (A): The reciprocal of 0 is 0. Reason (R): The product of a number and its reciprocal is always 1.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
                'solution' => "Step 1: Check Reason (R): By definition, two numbers are reciprocals if their product is 1. So R is true.\nStep 2: Check Assertion (A): 0 × 0 = 0, not 1 (and 1/0 is undefined), so 0 has no reciprocal. Thus A is false.\nAnswer: A is false, but R is true.",
            ],

            // Section B: 5 VSA (2 marks each = 10 marks)
            [
                'name' => '[Board S5] Q21. Find the area of the shaded region if a unit square is divided into 4 equal columns and 2 equal rows, and 1 cell is shaded; then compare it with a 4 × 5 grid having 6 cells shaded.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['1/8 < 3/10', true],
                    ['1/8 > 3/10', false],
                    ['1/6 < 6/20', false],
                    ['1/8 = 3/10', false],
                ],
                'solution' => "Step 1: In a 4-column by 2-row unit square, there are 4 × 2 = 8 equal cells, so 1 cell has area (1/4) × (1/2) = 1/8.\nStep 2: In a 4 × 5 grid, there are 20 equal cells, so 6 cells have area 6/20 = 3/10.\nStep 3: Compare 1/8 and 3/10 using common denominator 40: 1/8 = 5/40 and 3/10 = 12/40.\nStep 4: Since 5/40 < 12/40, we have 1/8 < 3/10.\nAnswer: 1/8 < 3/10",
            ],
            [
                'name' => '[Board S5] Q22. Evaluate: (1/5) ÷ (1/2) and (2/3) × (4/5)',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['2/5 and 8/15', true],
                    ['1/10 and 8/15', false],
                    ['2/5 and 6/8', false],
                    ['5/2 and 8/15', false],
                ],
                'solution' => "Step 1: For (1/5) ÷ (1/2), multiply by the reciprocal of 1/2 (which is 2): (1/5) × 2 = 2/5.\nStep 2: For (2/3) × (4/5), multiply numerators and denominators: (2 × 4) / (3 × 5) = 8/15.\nAnswer: 2/5 and 8/15",
            ],
            [
                'name' => '[Board S5] Q23. Calculate the product using cancellation: (15/28) × (21/25)',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['9/20', true],
                    ['3/4', false],
                    ['9/10', false],
                    ['3/20', false],
                ],
                'solution' => "Step 1: Write as (15 × 21) / (28 × 25).\nStep 2: Divide 15 and 25 by 5 to get 3 and 5.\nStep 3: Divide 21 and 28 by 7 to get 3 and 4.\nStep 4: Multiply the simplified factors: (3 × 3) / (4 × 5) = 9/20.\nAnswer: 9/20",
            ],
            [
                'name' => '[Board S5] Q24. Find the value of (3 ÷ 2/3) − (1 ÷ 2/3).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['3', true],
                    ['2', false],
                    ['9/2', false],
                    ['4/3', false],
                ],
                'solution' => "Step 1: Compute 3 ÷ (2/3) = 3 × (3/2) = 9/2.\nStep 2: Compute 1 ÷ (2/3) = 1 × (3/2) = 3/2.\nStep 3: Subtract: 9/2 − 3/2 = 6/2 = 3.\nAnswer: 3",
            ],
            [
                'name' => '[Board S5] Q25. A cyclist travels at 12 1/2 km/hr. How much distance does the cyclist cover in 2 2/5 hours?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['30 km', true],
                    ['25 km', false],
                    ['24 1/5 km', false],
                    ['32 km', false],
                ],
                'solution' => "Step 1: Convert mixed fractions to improper fractions: 12 1/2 = 25/2 km/hr and 2 2/5 = 12/5 hours.\nStep 2: Distance = Speed × Time = (25/2) × (12/5).\nStep 3: Cancel common factors: 25 ÷ 5 = 5 and 12 ÷ 2 = 6.\nStep 4: Multiply: 5 × 6 = 30 km.\nAnswer: 30 km",
            ],

            // Section C: 6 SA (3 marks each = 18 marks)
            [
                'name' => '[Board S5] Q26. Evaluate: (1/3 × 1/5) + (1/4 × 1/3) + (1/5 × 1/2)',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1/4', true],
                    ['3/10', false],
                    ['1/5', false],
                    ['7/30', false],
                ],
                'solution' => "Step 1: Compute each product: 1/3 × 1/5 = 1/15, 1/4 × 1/3 = 1/12, and 1/5 × 1/2 = 1/10.\nStep 2: Find the LCM of 15, 12, and 10, which is 60.\nStep 3: Convert each fraction to denominator 60: 1/15 = 4/60, 1/12 = 5/60, 1/10 = 6/60.\nStep 4: Add: (4 + 5 + 6)/60 = 15/60 = 1/4.\nAnswer: 1/4",
            ],
            [
                'name' => '[Board S5] Q27. A tap fills 7/10 of a tank in 1 hour. Compare the tank filled in 2/3 hour and 7/10 hour.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['7/15 in 2/3 hr < 49/100 in 7/10 hr', true],
                    ['7/15 in 2/3 hr > 49/100 in 7/10 hr', false],
                    ['14/30 in 2/3 hr = 49/100 in 7/10 hr', false],
                    ['7/30 in 2/3 hr < 49/100 in 7/10 hr', false],
                ],
                'solution' => "Step 1: Part filled in 2/3 hr = (7/10) × (2/3) = 14/30 = 7/15.\nStep 2: Part filled in 7/10 hr = (7/10) × (7/10) = 49/100.\nStep 3: Compare 7/15 and 49/100 with common denominator 300: 7/15 = 140/300 and 49/100 = 147/300.\nStep 4: Since 140/300 < 147/300, 7/15 < 49/100.\nAnswer: 7/15 in 2/3 hr < 49/100 in 7/10 hr",
            ],
            [
                'name' => '[Board S5] Q28. In a 10 × 10 unit square grid, how many small squares represent 3/8 of the whole? If 1/16 of the whole is shaded instead, how many small squares are shaded?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['37.5 squares for 3/8; 6.25 squares for 1/16', true],
                    ['38 squares for 3/8; 6 squares for 1/16', false],
                    ['32 squares for 3/8; 16 squares for 1/16', false],
                    ['30 squares for 3/8; 5 squares for 1/16', false],
                ],
                'solution' => "Step 1: Total small squares in a 10 × 10 grid = 100.\nStep 2: Number of squares for 3/8 = (3/8) × 100 = 300/8 = 75/2 = 37.5 squares.\nStep 3: Number of squares for 1/16 = (1/16) × 100 = 100/16 = 25/4 = 6.25 squares.\nAnswer: 37.5 squares for 3/8; 6.25 squares for 1/16",
            ],
            [
                'name' => '[Board S5] Q29. A rope of length 15/2 m is cut into pieces each of length 3/4 m. How many pieces are obtained?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['10 pieces', true],
                    ['8 pieces', false],
                    ['12 pieces', false],
                    ['9 pieces', false],
                ],
                'solution' => "Step 1: Number of pieces = Total length ÷ Length of one piece.\nStep 2: Compute (15/2) ÷ (3/4) = (15/2) × (4/3).\nStep 3: Cancel common factors: 15 ÷ 3 = 5 and 4 ÷ 2 = 2.\nStep 4: Multiply: 5 × 2 = 10 pieces.\nAnswer: 10 pieces",
            ],
            [
                'name' => '[Board S5] Q30. Solve: [(3/4) × (2/5)] ÷ [(1/4) × (2/3)]',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['9/5', true],
                    ['1/20', false],
                    ['5/9', false],
                    ['3/5', false],
                ],
                'solution' => "Step 1: Simplify the first bracket: (3/4) × (2/5) = 6/20 = 3/10.\nStep 2: Simplify the second bracket: (1/4) × (2/3) = 2/12 = 1/6.\nStep 3: Divide 3/10 by 1/6: (3/10) × (6/1) = 18/10 = 9/5.\nAnswer: 9/5",
            ],
            [
                'name' => '[Board S5] Q31. A shopkeeper had 24 kg of sugar. He sold 3/8 of it in the morning and 1/3 of the remaining in the afternoon. How much sugar is left?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['10 kg', true],
                    ['15 kg', false],
                    ['9 kg', false],
                    ['7 kg', false],
                ],
                'solution' => "Step 1: Sugar sold in the morning = (3/8) × 24 = 9 kg.\nStep 2: Remaining sugar = 24 − 9 = 15 kg.\nStep 3: Sugar sold in the afternoon = (1/3) × 15 = 5 kg.\nStep 4: Sugar left = 15 − 5 = 10 kg.\nAnswer: 10 kg",
            ],

            // Section D: 4 LA (5 marks each = 20 marks)
            [
                'name' => '[Board S5] Q32. A problem from Bhāskara II’s Līlāvatī (1150 CE): A miser gave a beggar 1/4 of 1/16 of 1/5 of 3/4 of 2/3 of 1/2 of a dramma. (a) What fraction of a dramma did he give? (b) If 1 dramma = 1280 cowrie shells, how many cowrie shells did the beggar receive?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['1/1280 of a dramma; 1 cowrie shell', true],
                    ['1/640 of a dramma; 2 cowrie shells', false],
                    ['3/1280 of a dramma; 3 cowrie shells', false],
                    ['1/320 of a dramma; 4 cowrie shells', false],
                ],
                'solution' => "Step 1: Multiply all the given fractions in order: (1/4) × (1/16) × (1/5) × (3/4) × (2/3) × (1/2).\nStep 2: Cancel the common factor 3 from 3/4 and 2/3, and cancel the common factor 2 from 2/3 and 1/2.\nStep 3: Remaining numerator = 1; remaining denominator = 4 × 16 × 5 × 4 = 1280.\nStep 4: So the beggar received 1/1280 of a dramma.\nStep 5: Since 1 dramma = 1280 cowrie shells, (1/1280) × 1280 = 1 cowrie shell.\nAnswer: 1/1280 of a dramma; 1 cowrie shell",
            ],
            [
                'name' => '[Board S5] Q33. A problem from Śhrīdharāchārya’s Pāṭīgaṇita (9th century): A traveller had some money. He spent 1/4 on food, 1/5 on lodging, and 1/10 on charity, and was left with ₹18. Alternatively, if 6 + 10 + 13 + 9 + 2 = 40 represents a fractional sum of 1/4 + 1/5 + ... check how much total money the traveller originally had.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['₹40', true],
                    ['₹36', false],
                    ['₹45', false],
                    ['₹60', false],
                ],
                'solution' => "Step 1: Add the fractions of money spent: 1/4 + 1/5 + 1/10.\nStep 2: LCM of 4, 5, and 10 is 20.\nStep 3: Convert to denominator 20: 5/20 + 4/20 + 2/20 = 11/20.\nStep 4: Fraction of money remaining = 1 − 11/20 = 9/20.\nStep 5: Since 9/20 of the total money is ₹18, Total money = 18 ÷ (9/20) = 18 × (20/9) = ₹40.\nAnswer: ₹40",
            ],
            [
                'name' => '[Board S5] Q34. Evaluate the telescoping product: (1 − 1/2) × (1 − 1/3) × (1 − 1/4) × ... × (1 − 1/10). Also compute (1 + 1/2) × (1 + 1/3) × (1 + 1/4) × (1 + 1/5).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['1/10 and 3', true],
                    ['1/9 and 3', false],
                    ['1/10 and 6/5', false],
                    ['9/10 and 5/2', false],
                ],
                'solution' => "Step 1: For the first product, write each factor: (1/2) × (2/3) × (3/4) × ... × (9/10).\nStep 2: Cancel 2, 3, 4, ..., 9 diagonally; only 1/10 remains.\nStep 3: For the second product, write each factor: (3/2) × (4/3) × (5/4) × (6/5).\nStep 4: Cancel 3, 4, and 5 diagonally; only 6/2 = 3 remains.\nAnswer: 1/10 and 3",
            ],
            [
                'name' => '[Board S5] Q35. A rectangular garden has length 10 1/2 m and breadth 6 2/3 m. (a) Find its area. (b) If 3/5 of the garden is planted with flowers and the rest with grass, find the area planted with grass.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 70 sq. m, (b) 28 sq. m', true],
                    ['(a) 70 sq. m, (b) 42 sq. m', false],
                    ['(a) 63 sq. m, (b) 25.2 sq. m', false],
                    ['(a) 75 sq. m, (b) 30 sq. m', false],
                ],
                'solution' => "Step 1: Convert dimensions to improper fractions: Length = 10 1/2 = 21/2 m, Breadth = 6 2/3 = 20/3 m.\nStep 2: (a) Area = (21/2) × (20/3) = (21 ÷ 3) × (20 ÷ 2) = 7 × 10 = 70 sq. m.\nStep 3: Fraction planted with grass = 1 − 3/5 = 2/5.\nStep 4: (b) Area planted with grass = (2/5) × 70 = 2 × 14 = 28 sq. m.\nAnswer: (a) 70 sq. m, (b) 28 sq. m",
            ],

            // Section E: 3 Case Study-Based (4 marks each = 12 marks)
            [
                'name' => '[Board S5] Q36. Case Study (Geometric Multiplication Model): Bhāskara I (629 CE) explained fraction multiplication using a unit square. To represent (3/4) × (2/5), a unit square is divided into 4 vertical strips and 5 horizontal strips. (a) How many small rectangles form the unit square? (b) How many small rectangles are double-shaded? (c) What simplified fraction represents the area?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) 20, (b) 6, (c) 3/10', true],
                    ['(a) 9, (b) 6, (c) 6/9', false],
                    ['(a) 20, (b) 5, (c) 1/4', false],
                    ['(a) 16, (b) 6, (c) 3/8', false],
                ],
                'solution' => "Step 1: (a) Dividing a unit square into 4 columns and 5 rows creates 4 × 5 = 20 congruent small rectangles.\nStep 2: (b) Shading 3 columns and 2 rows overlaps in 3 × 2 = 6 small rectangles.\nStep 3: (c) The shaded fraction is 6/20, which simplifies (dividing by 2) to 3/10.\nAnswer: (a) 20, (b) 6, (c) 3/10",
            ],
            [
                'name' => '[Board S5] Q37. Case Study (Ancient Coinage System): In ancient India, 1 gold dinar = 12 drammas, 1 dramma = 4 panas, and 1 pana = 30 cowries. (a) How many cowries equal 1 gold dinar? (b) What fraction of a dinar is 1 cowrie? (c) What fraction of a dramma is 15 cowries?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) 1440, (b) 1/1440, (c) 1/8', true],
                    ['(a) 1280, (b) 1/1280, (c) 1/4', false],
                    ['(a) 1440, (b) 1/1440, (c) 1/4', false],
                    ['(a) 720, (b) 1/720, (c) 1/8', false],
                ],
                'solution' => "Step 1: (a) 1 dinar = 12 drammas = 12 × 4 panas = 48 panas = 48 × 30 cowries = 1440 cowries.\nStep 2: (b) Since 1440 cowries = 1 dinar, 1 cowrie = 1/1440 of a dinar.\nStep 3: (c) 1 dramma = 4 × 30 = 120 cowries, so 15 cowries = 15/120 = 1/8 of a dramma.\nAnswer: (a) 1440, (b) 1/1440, (c) 1/8",
            ],
            [
                'name' => '[Board S5] Q38. Case Study (Community Water Sharing): A tank holds 45 litres of drinking water. It is distributed equally into cans of capacity 3/4 litre each. (a) How many cans are filled? (b) If 12 cans are distributed to one block, what fraction of the total water is given to that block?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) 60 cans, (b) 1/5', true],
                    ['(a) 45 cans, (b) 1/4', false],
                    ['(a) 60 cans, (b) 1/4', false],
                    ['(a) 54 cans, (b) 2/9', false],
                ],
                'solution' => "Step 1: (a) Number of cans = 45 ÷ (3/4) = 45 × (4/3) = 15 × 4 = 60 cans.\nStep 2: (b) Water in 12 cans = 12 × (3/4) = 9 litres.\nStep 3: Fraction of total water = 9/45 = 1/5 (or 12/60 = 1/5).\nAnswer: (a) 60 cans, (b) 1/5",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Working with Fractions, Board Set-5',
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
