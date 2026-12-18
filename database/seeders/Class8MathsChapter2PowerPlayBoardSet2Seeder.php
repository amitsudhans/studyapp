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

class Class8MathsChapter2PowerPlayBoardSet2Seeder extends Seeder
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
                'name' => '[Board S2] Q1. If a paper of initial thickness v is folded in half 10 times, what is its new thickness?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2^10 × v', true],
                    ['10 × v', false],
                    ['v^10', false],
                    ['20 × v', false],
                ],
                'solution' => "Step 1: Each fold multiplies the thickness by 2.\nStep 2: Folding 10 times multiplies v by 2^10.\nStep 3: New thickness = 2^10 × v.\nAnswer: 2^10 × v",
            ],
            [
                'name' => '[Board S2] Q2. Write a × a × a × c × c × c × c × d in exponential form.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['a^3 × c^4 × d', true],
                    ['a^4 × c^3 × d', false],
                    ['(acd)^8', false],
                    ['3a × 4c × d', false],
                ],
                'solution' => "Step 1: Count repeated factors: a appears 3 times, c appears 4 times, d appears 1 time.\nStep 2: Write in exponential notation: a^3 × c^4 × d.\nAnswer: a^3 × c^4 × d",
            ],
            [
                'name' => '[Board S2] Q3. What is the value of (−1)^5?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['−1', true],
                    ['1', false],
                    ['−5', false],
                    ['5', false],
                ],
                'solution' => "Step 1: A negative base (−1) raised to an odd exponent gives a negative result.\nStep 2: Since 5 is odd, (−1)^5 = −1.\nAnswer: −1",
            ],
            [
                'name' => '[Board S2] Q4. Express 405 as a product of powers of prime factors.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3^4 × 5', true],
                    ['3^3 × 5^2', false],
                    ['3^5 × 5', false],
                    ['9^2 × 5', false],
                ],
                'solution' => "Step 1: Divide 405 by 5: 405 = 5 × 81.\nStep 2: Factorise 81 = 3 × 3 × 3 × 3 = 3^4.\nStep 3: Thus, 405 = 3^4 × 5.\nAnswer: 3^4 × 5",
            ],
            [
                'name' => '[Board S2] Q5. Evaluate: 3 × 4^4.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['768', true],
                    ['192', false],
                    ['1728', false],
                    ['48', false],
                ],
                'solution' => "Step 1: Compute 4^4 = 4 × 4 × 4 × 4 = 256.\nStep 2: Multiply by 3: 3 × 256 = 768.\nAnswer: 768",
            ],
            [
                'name' => '[Board S2] Q6. Which expression is equal to (n^a)^b?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['n^(a × b)', true],
                    ['n^(a + b)', false],
                    ['n^(a − b)', false],
                    ['(n × a)^b', false],
                ],
                'solution' => "Step 1: By the power-of-a-power law, (n^a)^b multiplies the exponents.\nStep 2: Therefore, (n^a)^b = n^(a × b).\nAnswer: n^(a × b)",
            ],
            [
                'name' => '[Board S2] Q7. Simplify: 10^4 ÷ 5^4.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2^4 (or 16)', true],
                    ['5^4', false],
                    ['2^0', false],
                    ['50^4', false],
                ],
                'solution' => "Step 1: Use the law m^a ÷ n^a = (m ÷ n)^a.\nStep 2: 10^4 ÷ 5^4 = (10 ÷ 5)^4 = 2^4 = 16.\nAnswer: 2^4 (or 16)",
            ],
            [
                'name' => '[Board S2] Q8. Roxie has 7 shirts, 2 pairs of pants, and 3 pairs of shoes. In how many ways can she dress up?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['42 ways', true],
                    ['12 ways', false],
                    ['21 ways', false],
                    ['49 ways', false],
                ],
                'solution' => "Step 1: Multiply the number of choices for each item.\nStep 2: 7 × 2 × 3 = 42 ways.\nAnswer: 42 ways",
            ],
            [
                'name' => '[Board S2] Q9. Simplify: 2^100 ÷ 2^25.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2^75', true],
                    ['2^4', false],
                    ['2^125', false],
                    ['1^75', false],
                ],
                'solution' => "Step 1: Use the quotient law n^a ÷ n^b = n^(a − b).\nStep 2: 2^100 ÷ 2^25 = 2^(100 − 25) = 2^75.\nAnswer: 2^75",
            ],
            [
                'name' => '[Board S2] Q10. What is the value of 2^4 ÷ 2^10?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2^(−6) (or 1/64)', true],
                    ['2^6 (or 64)', false],
                    ['2^14', false],
                    ['2^(−14)', false],
                ],
                'solution' => "Step 1: Subtract the exponents: 4 − 10 = −6.\nStep 2: 2^4 ÷ 2^10 = 2^(−6) = 1 / 2^6 = 1/64.\nAnswer: 2^(−6) (or 1/64)",
            ],
            [
                'name' => '[Board S2] Q11. Simplify: p^3 × p^(−10).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['p^(−7)', true],
                    ['p^7', false],
                    ['p^(−30)', false],
                    ['p^13', false],
                ],
                'solution' => "Step 1: Add the exponents since the base p is the same.\nStep 2: 3 + (−10) = −7.\nStep 3: Thus, p^3 × p^(−10) = p^(−7).\nAnswer: p^(−7)",
            ],
            [
                'name' => '[Board S2] Q12. Express 65,950 in standard form.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6.595 × 10^4', true],
                    ['65.95 × 10^3', false],
                    ['6.595 × 10^5', false],
                    ['0.6595 × 10^5', false],
                ],
                'solution' => "Step 1: Shift the decimal point 4 places left to get 6.595 (between 1 and 10).\nStep 2: Multiply by 10^4: 65,950 = 6.595 × 10^4.\nAnswer: 6.595 × 10^4",
            ],
            [
                'name' => '[Board S2] Q13. In the Indian numbering system, 1 padma equals which power of 10?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10^15', true],
                    ['10^13', false],
                    ['10^17', false],
                    ['10^11', false],
                ],
                'solution' => "Step 1: Recall the Indian scale: 1 arab = 10^9, 1 kharab = 10^11, 1 neel = 10^13, 1 padma = 10^15.\nStep 2: 1 padma also equals 1 quadrillion in the International system.\nAnswer: 10^15",
            ],
            [
                'name' => '[Board S2] Q14. What is the value of (0.12)^2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0.0144', true],
                    ['0.144', false],
                    ['1.44', false],
                    ['0.00144', false],
                ],
                'solution' => "Step 1: Note that 12^2 = 144.\nStep 2: Since 0.12 has 2 decimal places, (0.12)^2 has 2 × 2 = 4 decimal places.\nStep 3: Therefore, (0.12)^2 = 0.0144.\nAnswer: 0.0144",
            ],
            [
                'name' => '[Board S2] Q15. How many alphanumeric passwords of length 5 can be made using 26 uppercase letters and 10 digits (36 characters total) if repetition is allowed?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['36^5', true],
                    ['5^36', false],
                    ['26^5 + 10^5', false],
                    ['36 × 5', false],
                ],
                'solution' => "Step 1: There are 26 + 10 = 36 choices for each of the 5 positions.\nStep 2: Total passwords = 36 × 36 × 36 × 36 × 36 = 36^5.\nAnswer: 36^5",
            ],
            [
                'name' => '[Board S2] Q16. What is the sum 10^9 + 10^9 expressed in standard form?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 × 10^9', true],
                    ['10^18', false],
                    ['20^9', false],
                    ['2 × 10^18', false],
                ],
                'solution' => "Step 1: Factor out the common power 10^9: 10^9 + 10^9 = (1 + 1) × 10^9.\nStep 2: Simplify: 2 × 10^9.\nAnswer: 2 × 10^9",
            ],
            [
                'name' => '[Board S2] Q17. Which is greater: 2^100 or 100^2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2^100', true],
                    ['100^2', false],
                    ['Both are equal', false],
                    ['Cannot be determined', false],
                ],
                'solution' => "Step 1: 100^2 = 10,000.\nStep 2: Already 2^14 = 16,384 > 10,000, so 2^100 is vastly larger than 100^2.\nAnswer: 2^100",
            ],
            [
                'name' => '[Board S2] Q18. A 10-digit number is needed to assign a unique ID to each of 8.5 billion packets. What is the minimum number of digits required in base 10?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10 digits', true],
                    ['9 digits', false],
                    ['8 digits', false],
                    ['12 digits', false],
                ],
                'solution' => "Step 1: 8.5 billion = 8.5 × 10^9.\nStep 2: 9 digits give at most 10^9 = 1 billion IDs, which is insufficient.\nStep 3: 10 digits give 10^10 = 10 billion IDs, which covers 8.5 billion.\nAnswer: 10 digits",
            ],
            [
                'name' => '[Board S2] Q19. Assertion (A): 2^4 × 3^6, 6^4 × 3^2, and 18^2 × 6^2 all represent the same numerical value. Reason (R): All three expressions simplify to 2^4 × 3^6 = 11,664.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', true],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is true but Reason (R) is false.', false],
                    ['Assertion (A) is false but Reason (R) is true.', false],
                ],
                'solution' => "Step 1: 6^4 × 3^2 = (2×3)^4 × 3^2 = 2^4 × 3^4 × 3^2 = 2^4 × 3^6.\nStep 2: 18^2 × 6^2 = (2×3^2)^2 × (2×3)^2 = 2^2 × 3^4 × 2^2 × 3^2 = 2^4 × 3^6.\nStep 3: 2^4 × 3^6 = 16 × 729 = 11,664, so both Assertion (A) and Reason (R) are true and R explains A.\nAnswer: Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).",
            ],
            [
                'name' => '[Board S2] Q20. Assertion (A): 10^9 + 10^9 = 10^18. Reason (R): When adding two powers with the same base, we add their exponents.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', false],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is false and Reason (R) is false.', true],
                    ['Assertion (A) is false but Reason (R) is true.', false],
                ],
                'solution' => "Step 1: 10^9 + 10^9 = 2 × 10^9 ≠ 10^18, so Assertion (A) is false.\nStep 2: We add exponents when multiplying powers with the same base, not when adding them, so Reason (R) is also false.\nAnswer: Assertion (A) is false and Reason (R) is false.",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S2] Q21. Express 540 as a product of powers of prime factors.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['2^2 × 3^3 × 5', true],
                    ['2^3 × 3^2 × 5', false],
                    ['2^2 × 3^2 × 5^2', false],
                    ['2 × 3^3 × 5^2', false],
                ],
                'solution' => "Step 1: Factorise 540 = 54 × 10.\nStep 2: 54 = 2 × 27 = 2 × 3^3, and 10 = 2 × 5.\nStep 3: Combine: 540 = 2^2 × 3^3 × 5.\nAnswer: 2^2 × 3^3 × 5",
            ],
            [
                'name' => '[Board S2] Q22. Simplify: 10^(−2) × 10^(−5).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['10^(−7)', true],
                    ['10^10', false],
                    ['10^(−3)', false],
                    ['10^7', false],
                ],
                'solution' => "Step 1: Both factors share the base 10.\nStep 2: Add exponents: −2 + (−5) = −7.\nStep 3: 10^(−2) × 10^(−5) = 10^(−7).\nAnswer: 10^(−7)",
            ],
            [
                'name' => '[Board S2] Q23. Write (−7)^(−2) and (−5)^(−3) with positive exponents.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['1 / (−7)^2 and 1 / (−5)^3', true],
                    ['(−7)^2 and (−5)^3', false],
                    ['−1 / 7^2 and 1 / 5^3', false],
                    ['1 / 7^(−2) and 1 / 5^(−3)', false],
                ],
                'solution' => "Step 1: Apply n^(−a) = 1 / n^a.\nStep 2: (−7)^(−2) = 1 / (−7)^2.\nStep 3: (−5)^(−3) = 1 / (−5)^3.\nAnswer: 1 / (−7)^2 and 1 / (−5)^3",
            ],
            [
                'name' => '[Board S2] Q24. Express 34,30,000 in standard form.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['3.43 × 10^6', true],
                    ['34.3 × 10^5', false],
                    ['3.43 × 10^5', false],
                    ['0.343 × 10^7', false],
                ],
                'solution' => "Step 1: Move the decimal point 6 places to the left to obtain 3.43.\nStep 2: Multiply by 10^6: 34,30,000 = 3.43 × 10^6.\nAnswer: 3.43 × 10^6",
            ],
            [
                'name' => '[Board S2] Q25. Simplify: 5^7 ÷ 5^4 and 9^(−7) ÷ 9^4.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['5^3 and 9^(−11)', true],
                    ['5^3 and 9^(−3)', false],
                    ['5^11 and 9^(−11)', false],
                    ['5^3 and 9^11', false],
                ],
                'solution' => "Step 1: 5^7 ÷ 5^4 = 5^(7 − 4) = 5^3.\nStep 2: 9^(−7) ÷ 9^4 = 9^(−7 − 4) = 9^(−11).\nAnswer: 5^3 and 9^(−11)",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S2] Q26. Evaluate: (a) 3^2 × 10^4 and (b) (−2)^5 × (−10)^6.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 90,000, (b) −3,20,00,000', true],
                    ['(a) 9,000, (b) 3,20,00,000', false],
                    ['(a) 90,000, (b) 3,20,00,000', false],
                    ['(a) 60,000, (b) −3,20,00,000', false],
                ],
                'solution' => "Step 1: For (a), 3^2 = 9 and 10^4 = 10,000, so 9 × 10,000 = 90,000.\nStep 2: For (b), (−2)^5 = −32 and (−10)^6 = 10,00,000.\nStep 3: (−32) × 10,00,000 = −3,20,00,000.\nAnswer: (a) 90,000, (b) −3,20,00,000",
            ],
            [
                'name' => '[Board S2] Q27. Using the power line for 7, express in the form 7^k: (i) 49^3, (ii) 343 × 2401, (iii) 16807 / 49.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) 7^6, (ii) 7^7, (iii) 7^3', true],
                    ['(i) 7^5, (ii) 7^7, (iii) 7^2', false],
                    ['(i) 7^6, (ii) 7^6, (iii) 7^3', false],
                    ['(i) 7^8, (ii) 7^7, (iii) 7^4', false],
                ],
                'solution' => "Step 1: (i) 49^3 = (7^2)^3 = 7^(2×3) = 7^6.\nStep 2: (ii) 343 × 2401 = 7^3 × 7^4 = 7^7.\nStep 3: (iii) 16807 / 49 = 7^5 ÷ 7^2 = 7^3.\nAnswer: (i) 7^6, (ii) 7^7, (iii) 7^3",
            ],
            [
                'name' => '[Board S2] Q28. Simplify: 8^p × 8^q and 2^4 × 3^4.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['8^(p+q) and 6^4', true],
                    ['8^(pq) and 6^8', false],
                    ['64^(p+q) and 5^4', false],
                    ['8^(p+q) and 6^16', false],
                ],
                'solution' => "Step 1: For 8^p × 8^q, bases are equal, so add exponents: 8^(p+q).\nStep 2: For 2^4 × 3^4, exponents are equal, so multiply bases: (2 × 3)^4 = 6^4.\nAnswer: 8^(p+q) and 6^4",
            ],
            [
                'name' => '[Board S2] Q29. Express 70,04,00,00,000 in standard form and also name it in the Indian place-value system.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['7.004 × 10^10 (70 arab 4 crore)', true],
                    ['7.004 × 10^9 (7 arab 4 lakh)', false],
                    ['70.04 × 10^9 (700 crore 4 lakh)', false],
                    ['7.004 × 10^11 (7 kharab 4 crore)', false],
                ],
                'solution' => "Step 1: Count digits after the leading 7: there are 10 digits.\nStep 2: Standard form = 7.004 × 10^10.\nStep 3: Since 10^9 is 1 arab and 10^7 is 1 crore, 70,04,00,00,000 is 70 arab 4 crore.\nAnswer: 7.004 × 10^10 (70 arab 4 crore)",
            ],
            [
                'name' => '[Board S2] Q30. List the first four positive integers that are both perfect squares and perfect cubes. What general power form do they have?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1, 64, 729, 4096; form n^6', true],
                    ['1, 16, 81, 256; form n^4', false],
                    ['1, 64, 512, 4096; form n^3', false],
                    ['1, 36, 1296, 7776; form n^6', false],
                ],
                'solution' => "Step 1: A number that is both a square and a cube must be a 6th power n^6.\nStep 2: Substitute n = 1, 2, 3, 4: 1^6 = 1, 2^6 = 64, 3^6 = 729, 4^6 = 4096.\nAnswer: 1, 64, 729, 4096; form n^6",
            ],
            [
                'name' => '[Board S2] Q31. There are 1.3 × 10^9 starlings in the world, and they fly in flocks of 10^4 birds each. How many flocks are there?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1.3 × 10^5 flocks', true],
                    ['1.3 × 10^13 flocks', false],
                    ['1.3 × 10^4 flocks', false],
                    ['13 × 10^5 flocks', false],
                ],
                'solution' => "Step 1: Number of flocks = (total starlings) ÷ (birds per flock).\nStep 2: (1.3 × 10^9) ÷ 10^4 = 1.3 × 10^(9 − 4) = 1.3 × 10^5.\nAnswer: 1.3 × 10^5 flocks",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S2] Q32. A king performs a Tulābhāra ceremony by weighing jaggery at ₹70 per kg against 45 kg, and wheat at ₹50 per kg against 50 kg. Express the total cost in standard form, and verify which is costlier.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Jaggery ₹3150, Wheat ₹2500; Total ₹5650 = 5.65 × 10^3; Jaggery is costlier', true],
                    ['Jaggery ₹2500, Wheat ₹3150; Total ₹5650 = 5.65 × 10^3; Wheat is costlier', false],
                    ['Jaggery ₹3150, Wheat ₹2500; Total ₹5650 = 5.65 × 10^4; Jaggery is costlier', false],
                    ['Jaggery ₹3500, Wheat ₹2500; Total ₹6000 = 6 × 10^3; Jaggery is costlier', false],
                ],
                'solution' => "Step 1: Cost of jaggery = 45 × ₹70 = ₹3150.\nStep 2: Cost of wheat = 50 × ₹50 = ₹2500.\nStep 3: Total cost = ₹3150 + ₹2500 = ₹5650 = 5.65 × 10^3.\nStep 4: Since ₹3150 > ₹2500, jaggery is costlier.\nAnswer: Jaggery ₹3150, Wheat ₹2500; Total ₹5650 = 5.65 × 10^3; Jaggery is costlier",
            ],
            [
                'name' => '[Board S2] Q33. Using the values 1.2^2 = 1.44, find: (i) (0.12)^2, (ii) (0.012)^2, (iii) 120^2, and write 120^2 in standard form.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) 0.0144, (ii) 0.000144, (iii) 14400 = 1.44 × 10^4', true],
                    ['(i) 0.144, (ii) 0.00144, (iii) 1440 = 1.44 × 10^3', false],
                    ['(i) 0.0144, (ii) 0.00144, (iii) 14400 = 1.44 × 10^4', false],
                    ['(i) 0.0144, (ii) 0.000144, (iii) 144000 = 1.44 × 10^5', false],
                ],
                'solution' => "Step 1: (i) 0.12 = 1.2 × 10^(−1), so (0.12)^2 = 1.44 × 10^(−2) = 0.0144.\nStep 2: (ii) 0.012 = 1.2 × 10^(−2), so (0.012)^2 = 1.44 × 10^(−4) = 0.000144.\nStep 3: (iii) 120 = 1.2 × 10^2, so 120^2 = 1.44 × 10^4 = 14400.\nAnswer: (i) 0.0144, (ii) 0.000144, (iii) 14400 = 1.44 × 10^4",
            ],
            [
                'name' => '[Board S2] Q34. Calculate in standard form: (a) There are 8.2 × 10^9 people on Earth and each owns 30 items of clothing on average. Find the total items of clothing. (b) There are 10^8 beehives with 50,000 bees each. Find the total number of bees.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 2.46 × 10^11 items, (b) 5.0 × 10^12 bees', true],
                    ['(a) 2.46 × 10^10 items, (b) 5.0 × 10^11 bees', false],
                    ['(a) 24.6 × 10^10 items, (b) 5.0 × 10^13 bees', false],
                    ['(a) 2.46 × 10^11 items, (b) 5.0 × 10^10 bees', false],
                ],
                'solution' => "Step 1: (a) Total clothing = (8.2 × 10^9) × 30 = 246 × 10^9 = 2.46 × 10^11.\nStep 2: (b) Total bees = 10^8 × (5 × 10^4) = 5.0 × 10^(8+4) = 5.0 × 10^12.\nAnswer: (a) 2.46 × 10^11 items, (b) 5.0 × 10^12 bees",
            ],
            [
                'name' => '[Board S2] Q35. Evaluate the following power-line expressions for base 7 in the form 7^k: (i) 117649 × (1 / 343), (ii) (1 / 343) × (1 / 343), (iii) 7^0 × 49^(−1).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) 7^3, (ii) 7^(−6), (iii) 7^(−2)', true],
                    ['(i) 7^2, (ii) 7^(−6), (iii) 7^(−2)', false],
                    ['(i) 7^3, (ii) 7^(−5), (iii) 7^(−1)', false],
                    ['(i) 7^4, (ii) 7^(−6), (iii) 7^2', false],
                ],
                'solution' => "Step 1: Note 117649 = 7^6 and 343 = 7^3.\nStep 2: (i) 7^6 × 7^(−3) = 7^(6−3) = 7^3.\nStep 3: (ii) 7^(−3) × 7^(−3) = 7^(−6).\nStep 4: (iii) 7^0 × (7^2)^(−1) = 1 × 7^(−2) = 7^(−2).\nAnswer: (i) 7^3, (ii) 7^(−6), (iii) 7^(−2)",
            ],

            // Section E: 3 Case Study Questions (4 marks each)
            [
                'name' => '[Board S2] Q36. Case Study — Ancient Indian Large Numbers: Classical Indian texts named vast powers of 10. The Lalitavistara lists odd powers up to tallakshana (10^53), and Kāccāyana defines asaṅkhyeya as 10^140. How many times larger is asaṅkhyeya than tallakshana?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['10^87 times', true],
                    ['10^193 times', false],
                    ['87 times', false],
                    ['10^53 times', false],
                ],
                'solution' => "Step 1: Divide asaṅkhyeya by tallakshana: 10^140 ÷ 10^53.\nStep 2: Subtract exponents: 140 − 53 = 87.\nStep 3: Thus, asaṅkhyeya is 10^87 times larger.\nAnswer: 10^87 times",
            ],
            [
                'name' => '[Board S2] Q37. Case Study — Hyperinflation Banknotes: Hungary printed a 1 sextillion pengő note (10^21, unissued in 1946), while Zimbabwe issued a 100 trillion dollar note (10^14 in 2009). Express the ratio of Hungary’s note to Zimbabwe’s note in exponential form.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['10^7', true],
                    ['10^35', false],
                    ['10^6', false],
                    ['10^14', false],
                ],
                'solution' => "Step 1: Ratio = 10^21 ÷ 10^14.\nStep 2: Subtract exponents: 21 − 14 = 7.\nStep 3: Ratio = 10^7 (1 crore).\nAnswer: 10^7",
            ],
            [
                'name' => '[Board S2] Q38. Case Study — Time & Oceans: (a) Approximately how many years are in 1 billion (10^9) seconds? (b) If an ocean holds 2 × 10^25 water drops, 16 drops make 1 mL, and a giant drinks 200 mL every 10 seconds, how many seconds will it take him to drink the ocean?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) ≈ 31.7 years, (b) 6.25 × 10^22 seconds', true],
                    ['(a) ≈ 12 years, (b) 6.25 × 10^21 seconds', false],
                    ['(a) ≈ 31.7 years, (b) 3.2 × 10^23 seconds', false],
                    ['(a) ≈ 317 years, (b) 6.25 × 10^22 seconds', false],
                ],
                'solution' => "Step 1: (a) 10^9 seconds ÷ 86,400 s/day ≈ 11,574 days ÷ 365 ≈ 31.7 years.\nStep 2: (b) Drops per mL = 16, so 200 mL = 3200 drops in 10 s, i.e., 320 drops/s.\nStep 3: Time = (2 × 10^25) ÷ 320 = (2000 × 10^22) ÷ 320 = 6.25 × 10^22 seconds.\nAnswer: (a) ≈ 31.7 years, (b) 6.25 × 10^22 seconds",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Power Play, Board Set-2',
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
