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

class Class8MathsChapter2PowerPlayBoardSet3Seeder extends Seeder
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
            ['name' => 'Chapter 2: Power Play', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => '[Board S3] Q1. Approximately how many folds of a 0.001 cm thick paper sheet are needed to exceed the Earth–Moon distance (3,84,400 km)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['46 folds', true],
                    ['30 folds', false],
                    ['100 folds', false],
                    ['20 folds', false],
                ],
                'solution' => "Step 1: Every 10 folds multiply thickness by 1024.\nStep 2: 30 folds give ≈ 10.7 km, 40 folds give ≈ 10,995 km, and 46 folds give > 7,00,000 km.\nStep 3: Thus, 46 folds exceed 3,84,400 km.\nAnswer: 46 folds",
            ],
            [
                'name' => '[Board S3] Q2. Express 5 × 5 × 7 × 7 × 7 in exponential form.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5^2 × 7^3', true],
                    ['5^3 × 7^2', false],
                    ['35^5', false],
                    ['10 × 21', false],
                ],
                'solution' => "Step 1: 5 is multiplied 2 times -> 5^2.\nStep 2: 7 is multiplied 3 times -> 7^3.\nStep 3: Product = 5^2 × 7^3.\nAnswer: 5^2 × 7^3",
            ],
            [
                'name' => '[Board S3] Q3. What is the value of (−2)^4?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['16', true],
                    ['−16', false],
                    ['8', false],
                    ['−8', false],
                ],
                'solution' => "Step 1: (−2)^4 = (−2) × (−2) × (−2) × (−2).\nStep 2: Since the exponent 4 is even, the result is positive: 16.\nAnswer: 16",
            ],
            [
                'name' => '[Board S3] Q4. Express 32,400 as a product of powers of prime factors.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2^4 × 3^4 × 5^2', true],
                    ['2^4 × 3^2 × 5^2', false],
                    ['2^3 × 3^4 × 5^3', false],
                    ['2^2 × 3^4 × 5^4', false],
                ],
                'solution' => "Step 1: 32,400 = 324 × 100 = 18^2 × 10^2.\nStep 2: 18 = 2 × 3^2 so 18^2 = 2^2 × 3^4; 10^2 = 2^2 × 5^2.\nStep 3: Combine: 2^4 × 3^4 × 5^2.\nAnswer: 2^4 × 3^4 × 5^2",
            ],
            [
                'name' => '[Board S3] Q5. What is the value of 2^4 × 3^4?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6^4', true],
                    ['6^8', false],
                    ['5^4', false],
                    ['24^2', false],
                ],
                'solution' => "Step 1: Use m^a × n^a = (m × n)^a.\nStep 2: 2^4 × 3^4 = (2 × 3)^4 = 6^4.\nAnswer: 6^4",
            ],
            [
                'name' => '[Board S3] Q6. What is the value of 2^4 ÷ 2^5?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2^(−1) (or 1/2)', true],
                    ['2', false],
                    ['−2', false],
                    ['1/4', false],
                ],
                'solution' => "Step 1: Subtract exponents: 4 − 5 = −1.\nStep 2: 2^(−1) = 1/2.\nAnswer: 2^(−1) (or 1/2)",
            ],
            [
                'name' => '[Board S3] Q7. Which of the following equals 1 / 2^4?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2^(−4)', true],
                    ['(−2)^4', false],
                    ['4^(−2) × 2', false],
                    ['−2^4', false],
                ],
                'solution' => "Step 1: By definition, 1 / n^a = n^(−a).\nStep 2: Therefore, 1 / 2^4 = 2^(−4).\nAnswer: 2^(−4)",
            ],
            [
                'name' => '[Board S3] Q8. On the power line for 7, what is 7 / 343 in exponential form?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7^(−2)', true],
                    ['7^2', false],
                    ['7^(−3)', false],
                    ['7^4', false],
                ],
                'solution' => "Step 1: Since 343 = 7^3, 7 / 343 = 7^1 ÷ 7^3.\nStep 2: Subtract exponents: 1 − 3 = −2, giving 7^(−2).\nAnswer: 7^(−2)",
            ],
            [
                'name' => '[Board S3] Q9. In the International system, 1 trillion equals which power of 10?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10^12', true],
                    ['10^9', false],
                    ['10^15', false],
                    ['10^6', false],
                ],
                'solution' => "Step 1: Million = 10^6, Billion = 10^9.\nStep 2: Trillion = 10^12.\nAnswer: 10^12",
            ],
            [
                'name' => '[Board S3] Q10. What is 1 kharab in the Indian numbering system?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10^11', true],
                    ['10^9', false],
                    ['10^13', false],
                    ['10^7', false],
                ],
                'solution' => "Step 1: 1 arab = 10^9.\nStep 2: 1 kharab = 100 arab = 10^2 × 10^9 = 10^11.\nAnswer: 10^11",
            ],
            [
                'name' => '[Board S3] Q11. A lotus pond doubles daily and is 1/4 covered on Day 28. On which day is it completely covered?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Day 30', true],
                    ['Day 29', false],
                    ['Day 32', false],
                    ['Day 112', false],
                ],
                'solution' => "Step 1: Day 28 = 1/4 covered.\nStep 2: Day 29 = 2 × (1/4) = 1/2 covered.\nStep 3: Day 30 = 2 × (1/2) = 1 (completely covered).\nAnswer: Day 30",
            ],
            [
                'name' => '[Board S3] Q12. Which is larger: 2^8 or 8^2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2^8', true],
                    ['8^2', false],
                    ['They are equal', false],
                    ['Cannot be determined', false],
                ],
                'solution' => "Step 1: 2^8 = 256.\nStep 2: 8^2 = 64.\nStep 3: 256 > 64, so 2^8 is larger.\nAnswer: 2^8",
            ],
            [
                'name' => '[Board S3] Q13. In Mahaviracharya’s Ganitasarasangraha, how many place-value terms up to 10^23 are listed?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['24 terms', true],
                    ['10 terms', false],
                    ['53 terms', false],
                    ['100 terms', false],
                ],
                'solution' => "Step 1: Starting from 10^0 (eka) up to 10^23 (mahā-kṣobha), there are 23 − 0 + 1 = 24 terms.\nAnswer: 24 terms",
            ],
            [
                'name' => '[Board S3] Q14. What is the standard form of 0.000144?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1.44 × 10^(−4)', true],
                    ['1.44 × 10^(−3)', false],
                    ['14.4 × 10^(−5)', false],
                    ['1.44 × 10^4', false],
                ],
                'solution' => "Step 1: Shift the decimal point 4 places to the right to get 1.44.\nStep 2: Multiply by 10^(−4): 0.000144 = 1.44 × 10^(−4).\nAnswer: 1.44 × 10^(−4)",
            ],
            [
                'name' => '[Board S3] Q15. How many paper sheets of thickness 0.001 cm stacked together reach 3,84,400 km?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3.844 × 10^13 sheets', true],
                    ['3.844 × 10^10 sheets', false],
                    ['3.844 × 10^7 sheets', false],
                    ['46 sheets', false],
                ],
                'solution' => "Step 1: 3,84,400 km = 3.844 × 10^5 km = 3.844 × 10^10 cm.\nStep 2: Divide by 0.001 cm = 10^(−3) cm: (3.844 × 10^10) ÷ 10^(−3) = 3.844 × 10^13 sheets.\nAnswer: 3.844 × 10^13 sheets",
            ],
            [
                'name' => '[Board S3] Q16. What is the simplified form of (2 × a)^2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2^2 × a^2 (or 4a^2)', true],
                    ['2 × a^2', false],
                    ['4 × a', false],
                    ['2^2 + a^2', false],
                ],
                'solution' => "Step 1: Use (m × n)^a = m^a × n^a.\nStep 2: (2 × a)^2 = 2^2 × a^2 = 4a^2.\nAnswer: 2^2 × a^2 (or 4a^2)",
            ],
            [
                'name' => '[Board S3] Q17. Which of the following is equal to 1 googolplex?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10^(10^100)', true],
                    ['10^100', false],
                    ['100^100', false],
                    ['10^1000', false],
                ],
                'solution' => "Step 1: 1 googol = 10^100.\nStep 2: 1 googolplex = 10^googol = 10^(10^100).\nAnswer: 10^(10^100)",
            ],
            [
                'name' => '[Board S3] Q18. What is the value of (−3)^2 × (−5)^2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['225', true],
                    ['−225', false],
                    ['15', false],
                    ['−15', false],
                ],
                'solution' => "Step 1: (−3)^2 × (−5)^2 = ((−3) × (−5))^2 = 15^2.\nStep 2: 15^2 = 225.\nAnswer: 225",
            ],
            [
                'name' => '[Board S3] Q19. Assertion (A): Every 10 folds of a sheet of paper multiply its thickness by 1024. Reason (R): Folding in half doubles the thickness each time, and 2^10 = 1024.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', true],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is true but Reason (R) is false.', false],
                    ['Assertion (A) is false but Reason (R) is true.', false],
                ],
                'solution' => "Step 1: Doubling 10 times multiplies thickness by 2^10.\nStep 2: 2^10 = 1024.\nStep 3: Both Assertion (A) and Reason (R) are true and Reason (R) explains Assertion (A).\nAnswer: Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).",
            ],
            [
                'name' => '[Board S3] Q20. Assertion (A): 3^4 > 4^3. Reason (R): Whenever a < b for positive integers a and b, a^b is always greater than b^a.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', false],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is true but Reason (R) is false.', true],
                    ['Assertion (A) is false but Reason (R) is true.', false],
                ],
                'solution' => "Step 1: 3^4 = 81 and 4^3 = 64, so Assertion (A) is true.\nStep 2: Counterexample to Reason (R): for a = 1, b = 2, 1^2 = 1 < 2^1 = 2; also for a = 2, b = 3, 2^3 = 8 < 3^2 = 9. Thus Reason (R) is false.\nAnswer: Assertion (A) is true but Reason (R) is false.",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S3] Q21. Write the following in exponential form: (a) y × y, (b) b × b × b × b.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) y^2, (b) b^4', true],
                    ['(a) 2y, (b) 4b', false],
                    ['(a) y^2, (b) b^3', false],
                    ['(a) y, (b) b^4', false],
                ],
                'solution' => "Step 1: y multiplied 2 times is y^2.\nStep 2: b multiplied 4 times is b^4.\nAnswer: (a) y^2, (b) b^4",
            ],
            [
                'name' => '[Board S3] Q22. Simplify: 2^4 × 3^4 and 2^5 × 5^5.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['6^4 and 10^5', true],
                    ['6^8 and 10^10', false],
                    ['5^4 and 7^5', false],
                    ['6^4 and 10^25', false],
                ],
                'solution' => "Step 1: Use m^a × n^a = (mn)^a.\nStep 2: 2^4 × 3^4 = (2×3)^4 = 6^4.\nStep 3: 2^5 × 5^5 = (2×5)^5 = 10^5.\nAnswer: 6^4 and 10^5",
            ],
            [
                'name' => '[Board S3] Q23. Write the expanded form of 40.072 using powers of 10.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['4×10^1 + 0×10^0 + 0×10^(−1) + 7×10^(−2) + 2×10^(−3)', true],
                    ['4×10^2 + 7×10^(−1) + 2×10^(−2)', false],
                    ['4×10^1 + 7×10^(−1) + 2×10^(−2)', false],
                    ['4×10^1 + 7×10^(−2) + 2×10^(−4)', false],
                ],
                'solution' => "Step 1: 4 is in tens place (10^1), 0 in ones (10^0).\nStep 2: 0 in tenths (10^(−1)), 7 in hundredths (10^(−2)), 2 in thousandths (10^(−3)).\nStep 3: Expanded form = 4×10^1 + 0×10^0 + 0×10^(−1) + 7×10^(−2) + 2×10^(−3).\nAnswer: 4×10^1 + 0×10^0 + 0×10^(−1) + 7×10^(−2) + 2×10^(−3)",
            ],
            [
                'name' => '[Board S3] Q24. Find the value of (10^4 ÷ 5^4) × 2^0.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['16', true],
                    ['0', false],
                    ['32', false],
                    ['8', false],
                ],
                'solution' => "Step 1: 10^4 ÷ 5^4 = (10 ÷ 5)^4 = 2^4 = 16.\nStep 2: 2^0 = 1.\nStep 3: 16 × 1 = 16.\nAnswer: 16",
            ],
            [
                'name' => '[Board S3] Q25. Compare 10^15 (1 padma) and 10^12 (1 trillion): which is larger and by what factor?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['1 padma is 10^3 (1000) times larger', true],
                    ['1 trillion is 10^3 times larger', false],
                    ['1 padma is 10^27 times larger', false],
                    ['Both are equal', false],
                ],
                'solution' => "Step 1: 1 padma = 10^15 and 1 trillion = 10^12.\nStep 2: Ratio = 10^15 ÷ 10^12 = 10^(15−12) = 10^3 = 1000.\nAnswer: 1 padma is 10^3 (1000) times larger",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S3] Q26. Find the prime factorisation in exponential form of (a) 648 and (b) 405.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 2^3 × 3^4, (b) 3^4 × 5', true],
                    ['(a) 2^4 × 3^3, (b) 3^4 × 5', false],
                    ['(a) 2^3 × 3^4, (b) 3^3 × 5^2', false],
                    ['(a) 2^2 × 3^5, (b) 3^4 × 5', false],
                ],
                'solution' => "Step 1: 648 = 8 × 81 = 2^3 × 3^4.\nStep 2: 405 = 5 × 81 = 3^4 × 5.\nAnswer: (a) 2^3 × 3^4, (b) 3^4 × 5",
            ],
            [
                'name' => '[Board S3] Q27. Simplify using exponent laws: (a) 2^(−4) × 2^7, (b) p^3 × p^(−10), (c) (13^(−2))^(−3).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 2^3, (b) p^(−7), (c) 13^6', true],
                    ['(a) 2^11, (b) p^(−7), (c) 13^(−6)', false],
                    ['(a) 2^3, (b) p^7, (c) 13^6', false],
                    ['(a) 2^(−3), (b) p^(−7), (c) 13^5', false],
                ],
                'solution' => "Step 1: (a) 2^(−4+7) = 2^3.\nStep 2: (b) p^(3−10) = p^(−7).\nStep 3: (c) 13^((−2)×(−3)) = 13^6.\nAnswer: (a) 2^3, (b) p^(−7), (c) 13^6",
            ],
            [
                'name' => '[Board S3] Q28. Show that 2^4 × 3^6, 6^4 × 3^2, and 18^2 × 6^2 are equal by expressing each in prime-power form.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['All simplify to 2^4 × 3^6 = 11,664', true],
                    ['All simplify to 2^6 × 3^4 = 5,184', false],
                    ['All simplify to 2^4 × 3^4 = 1,296', false],
                    ['They have different prime factorisations', false],
                ],
                'solution' => "Step 1: First is already 2^4 × 3^6.\nStep 2: 6^4 × 3^2 = (2×3)^4 × 3^2 = 2^4 × 3^6.\nStep 3: 18^2 × 6^2 = (2×3^2)^2 × (2×3)^2 = 2^4 × 3^6 = 16 × 729 = 11,664.\nAnswer: All simplify to 2^4 × 3^6 = 11,664",
            ],
            [
                'name' => '[Board S3] Q29. A human body hosts about 38 × 10^12 bacteria, and Earth has 8.2 × 10^9 humans. Estimate the total number of bacteria on all humans in standard form.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['3.116 × 10^23 bacteria', true],
                    ['31.16 × 10^22 bacteria', false],
                    ['3.116 × 10^21 bacteria', false],
                    ['3.116 × 10^24 bacteria', false],
                ],
                'solution' => "Step 1: Multiply (38 × 10^12) × (8.2 × 10^9).\nStep 2: 38 × 8.2 = 311.6, and 10^12 × 10^9 = 10^21.\nStep 3: Convert to standard form: 311.6 × 10^21 = 3.116 × 10^23.\nAnswer: 3.116 × 10^23 bacteria",
            ],
            [
                'name' => '[Board S3] Q30. If a person spends 1 hour (3600 s) eating every day for 70 years (365 days/year), express the total eating time in seconds using standard form.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['9.198 × 10^7 seconds', true],
                    ['9.198 × 10^6 seconds', false],
                    ['9.198 × 10^8 seconds', false],
                    ['2.555 × 10^4 seconds', false],
                ],
                'solution' => "Step 1: Total days = 365 × 70 = 25,550 days.\nStep 2: Total seconds = 25,550 × 3600 = 91,980,000 s.\nStep 3: Standard form = 9.198 × 10^7 seconds.\nAnswer: 9.198 × 10^7 seconds",
            ],
            [
                'name' => '[Board S3] Q31. Express each in the form 7^k: (i) 2401 × 49, (ii) 117649 ÷ 343, (iii) (1/343) × (1/343).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) 7^6, (ii) 7^3, (iii) 7^(−6)', true],
                    ['(i) 7^5, (ii) 7^3, (iii) 7^(−5)', false],
                    ['(i) 7^6, (ii) 7^4, (iii) 7^(−6)', false],
                    ['(i) 7^6, (ii) 7^3, (iii) 7^6', false],
                ],
                'solution' => "Step 1: (i) 7^4 × 7^2 = 7^6.\nStep 2: (ii) 7^6 ÷ 7^3 = 7^3.\nStep 3: (iii) 7^(−3) × 7^(−3) = 7^(−6).\nAnswer: (i) 7^6, (ii) 7^3, (iii) 7^(−6)",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S3] Q32. A Pādayātra covers 400 km on foot. If each step is 80 cm, how many steps are taken? Also compare this linear progress with folding a 0.001 cm sheet 26 times (≈ 670 m) and 27 times (≈ 1.3 km).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['5 × 10^5 steps; 26 folds ≈ 670 m and 27 folds ≈ 1.3 km', true],
                    ['5 × 10^4 steps; 26 folds ≈ 67 m and 27 folds ≈ 130 m', false],
                    ['5 × 10^6 steps; 26 folds ≈ 670 m and 27 folds ≈ 1.3 km', false],
                    ['5 × 10^5 steps; 26 folds ≈ 6.7 km and 27 folds ≈ 13 km', false],
                ],
                'solution' => "Step 1: 400 km = 400 × 100,000 cm = 4 × 10^7 cm.\nStep 2: Steps = (4 × 10^7) ÷ 80 = 5 × 10^5 steps.\nStep 3: For 0.001 cm paper, 2^26 × 0.001 cm ≈ 67,109 cm ≈ 670 m, and 27 folds double that to ≈ 1.3 km.\nAnswer: 5 × 10^5 steps; 26 folds ≈ 670 m and 27 folds ≈ 1.3 km",
            ],
            [
                'name' => '[Board S3] Q33. State and verify with one numerical example each: (a) Product of powers with same base, (b) Quotient of powers with same base, (c) Power of a power, (d) Product of powers with same exponent.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['n^a×n^b = n^(a+b); n^a÷n^b = n^(a−b); (n^a)^b = n^(ab); m^a×n^a = (mn)^a', true],
                    ['n^a×n^b = n^(ab); n^a÷n^b = n^(a/b); (n^a)^b = n^(a+b); m^a×n^a = (mn)^(2a)', false],
                    ['n^a×n^b = n^(a+b); n^a÷n^b = n^(b−a); (n^a)^b = n^(ab); m^a×n^a = (m+n)^a', false],
                    ['n^a×n^b = n^(a+b); n^a÷n^b = n^(a−b); (n^a)^b = n^(a+b); m^a×n^a = (mn)^a', false],
                ],
                'solution' => "Step 1: Product law: n^a × n^b = n^(a+b), e.g., 2^2 × 2^3 = 4 × 8 = 32 = 2^5.\nStep 2: Quotient law: n^a ÷ n^b = n^(a−b) (n≠0), e.g., 2^5 ÷ 2^2 = 32 ÷ 4 = 8 = 2^3.\nStep 3: Power of a power: (n^a)^b = n^(ab), e.g., (2^2)^3 = 4^3 = 64 = 2^6.\nStep 4: Same exponent: m^a × n^a = (mn)^a, e.g., 2^2 × 3^2 = 4 × 9 = 36 = 6^2.\nAnswer: n^a×n^b = n^(a+b); n^a÷n^b = n^(a−b); (n^a)^b = n^(ab); m^a×n^a = (mn)^a",
            ],
            [
                'name' => '[Board S3] Q34. Evaluate: (a) 2^224 ÷ 4^32 (find units digit), (b) 4^2 ÷ 4^(−2), (c) m^5 n^12 (mn)^9.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) units digit 6, (b) 256, (c) m^14 n^21', true],
                    ['(a) units digit 4, (b) 16, (c) m^14 n^21', false],
                    ['(a) units digit 6, (b) 1, (c) m^45 n^108', false],
                    ['(a) units digit 2, (b) 256, (c) m^14 n^21', false],
                ],
                'solution' => "Step 1: (a) 2^224 ÷ (2^2)^32 = 2^(224−64) = 2^160. Cycle of units digits of 2^k is (2,4,8,6); 160 mod 4 = 0, so units digit is 6.\nStep 2: (b) 4^2 ÷ 4^(−2) = 4^(2−(−2)) = 4^4 = 256.\nStep 3: (c) m^5 n^12 m^9 n^9 = m^14 n^21.\nAnswer: (a) units digit 6, (b) 256, (c) m^14 n^21",
            ],
            [
                'name' => '[Board S3] Q35. Convert each number to standard form and arrange in descending order: 59,853; 65,950; 34,30,000; 70,04,00,00,000.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['7.004×10^10 > 3.43×10^6 > 6.595×10^4 > 5.9853×10^4', true],
                    ['7.004×10^10 > 3.43×10^6 > 5.9853×10^4 > 6.595×10^4', false],
                    ['3.43×10^6 > 7.004×10^10 > 6.595×10^4 > 5.9853×10^4', false],
                    ['7.004×10^11 > 3.43×10^6 > 6.595×10^4 > 5.9853×10^4', false],
                ],
                'solution' => "Step 1: Standard forms: 59,853 = 5.9853×10^4; 65,950 = 6.595×10^4; 34,30,000 = 3.43×10^6; 70,04,00,00,000 = 7.004×10^10.\nStep 2: Order by powers of 10 first: 10^10 > 10^6 > 10^4.\nStep 3: Between 10^4 terms, 6.595 > 5.9853.\nStep 4: Descending order: 7.004×10^10 > 3.43×10^6 > 6.595×10^4 > 5.9853×10^4.\nAnswer: 7.004×10^10 > 3.43×10^6 > 6.595×10^4 > 5.9853×10^4",
            ],

            // Section E: 3 Case Study Questions (4 marks each)
            [
                'name' => '[Board S3] Q36. Case Study — The Stones that Shine: A king builds palaces where each level multiplies by 3. Level 4 has 3^4 = 81 rooms, and Level 7 has 3^7 diamonds. How many more diamonds are at Level 7 than rooms at Level 4?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['2106', true],
                    ['2187', false],
                    ['81', false],
                    ['729', false],
                ],
                'solution' => "Step 1: Level 4 rooms = 3^4 = 81.\nStep 2: Level 7 diamonds = 3^7 = 2187.\nStep 3: Difference = 2187 − 81 = 2106.\nAnswer: 2106",
            ],
            [
                'name' => '[Board S3] Q37. Case Study — Planetary Scales: The Sun–Earth distance is 1.496 × 10^11 m and Sun–Saturn is 1.4335 × 10^12 m. Approximately how many times farther is Saturn from the Sun than Earth is?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['About 9.58 times', true],
                    ['About 100 times', false],
                    ['About 1.04 times', false],
                    ['About 0.96 times', false],
                ],
                'solution' => "Step 1: Ratio = (1.4335 × 10^12) ÷ (1.496 × 10^11).\nStep 2: Rewrite 1.4335 × 10^12 = 14.335 × 10^11.\nStep 3: 14.335 ÷ 1.496 ≈ 9.58 times.\nAnswer: About 9.58 times",
            ],
            [
                'name' => '[Board S3] Q38. Case Study — Packet Addressing: A logistics company tracks 8.5 × 10^9 packets per year and wants each packet to have a unique numeric ID of fixed length n digits (0–9). What is the smallest n that works, and how many unused IDs remain?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['n = 10 digits; 1.5 × 10^9 unused IDs', true],
                    ['n = 9 digits; 1.5 × 10^8 unused IDs', false],
                    ['n = 10 digits; 8.5 × 10^9 unused IDs', false],
                    ['n = 11 digits; 1.5 × 10^10 unused IDs', false],
                ],
                'solution' => "Step 1: 10^9 = 1 billion < 8.5 billion, while 10^10 = 10 billion ≥ 8.5 billion, so n = 10 digits.\nStep 2: Unused IDs = 10 × 10^9 − 8.5 × 10^9 = 1.5 × 10^9.\nAnswer: n = 10 digits; 1.5 × 10^9 unused IDs",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Power Play, Board Set-3',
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
