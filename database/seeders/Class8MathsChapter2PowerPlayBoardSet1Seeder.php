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

class Class8MathsChapter2PowerPlayBoardSet1Seeder extends Seeder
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
                'name' => '[Board S1] Q1. A sheet of paper is 0.001 cm thick. If it is folded in half 10 times, what will be its approximate thickness?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1.024 cm', true],
                    ['0.01 cm', false],
                    ['10.24 cm', false],
                    ['0.1024 cm', false],
                ],
                'solution' => "Step 1: Each fold doubles the thickness of the paper.\nStep 2: After 10 folds, thickness = 0.001 × 2^10 cm = 0.001 × 1024 cm.\nStep 3: 0.001 × 1024 = 1.024 cm.\nAnswer: 1.024 cm",
            ],
            [
                'name' => '[Board S1] Q2. What is the exponential form of 6 × 6 × 6 × 6?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6^4', true],
                    ['4^6', false],
                    ['6 × 4', false],
                    ['24^1', false],
                ],
                'solution' => "Step 1: Count how many times the base 6 is multiplied by itself.\nStep 2: 6 appears 4 times as a factor.\nStep 3: Therefore, 6 × 6 × 6 × 6 = 6^4.\nAnswer: 6^4",
            ],
            [
                'name' => '[Board S1] Q3. What is the value of (−1)^56?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1', true],
                    ['−1', false],
                    ['56', false],
                    ['−56', false],
                ],
                'solution' => "Step 1: A negative base (−1) raised to an even exponent gives a positive result.\nStep 2: Since 56 is an even integer, (−1)^56 = +1.\nAnswer: 1",
            ],
            [
                'name' => '[Board S1] Q4. Express 648 as a product of powers of prime factors.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2^3 × 3^4', true],
                    ['2^4 × 3^3', false],
                    ['2^2 × 3^5', false],
                    ['2^3 × 3^3', false],
                ],
                'solution' => "Step 1: Factorise 648 = 8 × 81.\nStep 2: Write 8 = 2^3 and 81 = 3^4.\nStep 3: Thus, 648 = 2^3 × 3^4.\nAnswer: 2^3 × 3^4",
            ],
            [
                'name' => '[Board S1] Q5. What is the value of 2 × 10^3?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2000', true],
                    ['200', false],
                    ['8000', false],
                    ['60', false],
                ],
                'solution' => "Step 1: Compute 10^3 = 10 × 10 × 10 = 1000.\nStep 2: Multiply by 2: 2 × 1000 = 2000.\nAnswer: 2000",
            ],
            [
                'name' => '[Board S1] Q6. Which law of exponents states that n^a × n^b = n^(a+b)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Product of powers with the same base', true],
                    ['Quotient of powers with the same base', false],
                    ['Power of a power', false],
                    ['Product of powers with the same exponent', false],
                ],
                'solution' => "Step 1: When multiplying two powers that share the same base n, we add their exponents: n^a × n^b = n^(a+b).\nStep 2: This is the product law for powers with the same base.\nAnswer: Product of powers with the same base",
            ],
            [
                'name' => '[Board S1] Q7. A magical pond doubles its lotus area every day and is completely covered on Day 30. On which day was it half covered?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Day 29', true],
                    ['Day 15', false],
                    ['Day 28', false],
                    ['Day 20', false],
                ],
                'solution' => "Step 1: The area covered doubles every day.\nStep 2: Since it is 100% covered on Day 30, one day earlier it must have been half of that.\nStep 3: Thus, it was half covered on Day 29.\nAnswer: Day 29",
            ],
            [
                'name' => '[Board S1] Q8. What is the simplified form of 2^5 × 5^5?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10^5 (or 100000)', true],
                    ['7^5', false],
                    ['10^10', false],
                    ['25^5', false],
                ],
                'solution' => "Step 1: Use the law m^a × n^a = (m × n)^a.\nStep 2: 2^5 × 5^5 = (2 × 5)^5 = 10^5 = 100000.\nAnswer: 10^5 (or 100000)",
            ],
            [
                'name' => '[Board S1] Q9. How many 5-digit PINs can be formed using the digits 0 to 9 if repetition of digits is allowed?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10^5', true],
                    ['5^10', false],
                    ['10 × 5', false],
                    ['9^5', false],
                ],
                'solution' => "Step 1: Each of the 5 positions has 10 choices (digits 0 through 9).\nStep 2: By the multiplication principle, total PINs = 10 × 10 × 10 × 10 × 10 = 10^5.\nAnswer: 10^5",
            ],
            [
                'name' => '[Board S1] Q10. For any non-zero number n, what is the value of n^0?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1', true],
                    ['0', false],
                    ['n', false],
                    ['Undefined', false],
                ],
                'solution' => "Step 1: By the quotient law, n^a ÷ n^a = n^(a−a) = n^0 for n ≠ 0.\nStep 2: Also, any non-zero number divided by itself equals 1.\nStep 3: Therefore, n^0 = 1.\nAnswer: 1",
            ],
            [
                'name' => '[Board S1] Q11. What is the value of 2^(−4) written with a positive exponent?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 / 2^4', true],
                    ['−2^4', false],
                    ['2^4', false],
                    ['1 / 4^2', false],
                ],
                'solution' => "Step 1: Use the negative exponent definition: n^(−a) = 1 / n^a.\nStep 2: Replacing n = 2 and a = 4 gives 2^(−4) = 1 / 2^4.\nAnswer: 1 / 2^4",
            ],
            [
                'name' => '[Board S1] Q12. Simplify: 2^(−4) × 2^7',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2^3', true],
                    ['2^11', false],
                    ['2^(−3)', false],
                    ['2^(−28)', false],
                ],
                'solution' => "Step 1: Add the exponents because the base is 2 in both factors.\nStep 2: 2^(−4) × 2^7 = 2^(−4 + 7) = 2^3.\nAnswer: 2^3",
            ],
            [
                'name' => '[Board S1] Q13. How many times larger is 4^2 than 4^(−2)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['256 times', true],
                    ['16 times', false],
                    ['64 times', false],
                    ['4 times', false],
                ],
                'solution' => "Step 1: Divide 4^2 by 4^(−2): 4^2 ÷ 4^(−2) = 4^(2 − (−2)) = 4^4.\nStep 2: Compute 4^4 = 4 × 4 × 4 × 4 = 256.\nAnswer: 256 times",
            ],
            [
                'name' => '[Board S1] Q14. Express 59,853 in standard (scientific) form x × 10^y where 1 ≤ x < 10.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5.9853 × 10^4', true],
                    ['59.853 × 10^3', false],
                    ['0.59853 × 10^5', false],
                    ['5.9853 × 10^5', false],
                ],
                'solution' => "Step 1: Move the decimal point 4 places to the left so the leading factor lies between 1 and 10: 5.9853.\nStep 2: Multiply by 10^4 to keep the value unchanged.\nStep 3: 59,853 = 5.9853 × 10^4.\nAnswer: 5.9853 × 10^4",
            ],
            [
                'name' => '[Board S1] Q15. In the Indian place-value system, 1 arab equals which power of 10?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10^9', true],
                    ['10^7', false],
                    ['10^11', false],
                    ['10^12', false],
                ],
                'solution' => "Step 1: 1 lakh = 10^5 and 1 crore = 10^7.\nStep 2: 1 arab = 100 crore = 10^2 × 10^7 = 10^9 (which equals 1 billion).\nAnswer: 10^9",
            ],
            [
                'name' => '[Board S1] Q16. What is the units digit of 2^224 ÷ 4^32?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6', true],
                    ['2', false],
                    ['4', false],
                    ['8', false],
                ],
                'solution' => "Step 1: Write 4^32 = (2^2)^32 = 2^64.\nStep 2: Divide: 2^224 ÷ 2^64 = 2^(224−64) = 2^160.\nStep 3: The units digits of powers of 2 repeat in cycles of 4: 2, 4, 8, 6.\nStep 4: Since 160 is divisible by 4, the units digit of 2^160 is 6.\nAnswer: 6",
            ],
            [
                'name' => '[Board S1] Q17. Which of the following is greater: 3^4 or 4^3?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3^4', true],
                    ['4^3', false],
                    ['Both are equal', false],
                    ['Cannot be compared', false],
                ],
                'solution' => "Step 1: Compute 3^4 = 3 × 3 × 3 × 3 = 81.\nStep 2: Compute 4^3 = 4 × 4 × 4 = 64.\nStep 3: Since 81 > 64, 3^4 is greater.\nAnswer: 3^4",
            ],
            [
                'name' => '[Board S1] Q18. What is the value of a googol?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10^100', true],
                    ['10^10', false],
                    ['100^10', false],
                    ['10^1000', false],
                ],
                'solution' => "Step 1: By definition in large-number nomenclature, 1 googol is 1 followed by 100 zeros.\nStep 2: In exponential form, this is 10^100.\nAnswer: 10^100",
            ],
            [
                'name' => '[Board S1] Q19. Assertion (A): (−2)^5 × (−10)^6 = −32000000. Reason (R): A negative base raised to an odd exponent is negative, whereas a negative base raised to an even exponent is positive.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', true],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is true but Reason (R) is false.', false],
                    ['Assertion (A) is false but Reason (R) is true.', false],
                ],
                'solution' => "Step 1: Evaluate (−2)^5 = −32 (negative, since exponent 5 is odd).\nStep 2: Evaluate (−10)^6 = 1000000 (positive, since exponent 6 is even).\nStep 3: Product = (−32) × 1000000 = −32000000, so Assertion (A) is true.\nStep 4: Reason (R) correctly states the sign rule that explains the result.\nAnswer: Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).",
            ],
            [
                'name' => '[Board S1] Q20. Assertion (A): n^0 = 1 holds even when n = 0. Reason (R): For any non-zero number n, n^0 = n^a ÷ n^a = 1.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', false],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is true but Reason (R) is false.', false],
                    ['Assertion (A) is false but Reason (R) is true.', true],
                ],
                'solution' => "Step 1: Using n^a ÷ n^a with n = 0 gives 0 ÷ 0, which is undefined, so 0^0 is not defined as 1 in this rule.\nStep 2: Therefore, Assertion (A) is false.\nStep 3: For any non-zero n, n^0 = n^a ÷ n^a = 1 is true, so Reason (R) is true.\nAnswer: Assertion (A) is false but Reason (R) is true.",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S1] Q21. Write the prime factorisation of 3600 in exponential form.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['2^4 × 3^2 × 5^2', true],
                    ['2^3 × 3^2 × 5^2', false],
                    ['2^4 × 3^3 × 5^2', false],
                    ['2^2 × 3^4 × 5^2', false],
                ],
                'solution' => "Step 1: Split 3600 = 36 × 100.\nStep 2: Factorise 36 = 4 × 9 = 2^2 × 3^2.\nStep 3: Factorise 100 = 4 × 25 = 2^2 × 5^2.\nStep 4: Combine like bases: 3600 = 2^(2+2) × 3^2 × 5^2 = 2^4 × 3^2 × 5^2.\nAnswer: 2^4 × 3^2 × 5^2",
            ],
            [
                'name' => '[Board S1] Q22. Simplify and express with a single exponent: 3^2 × 3^(−5) × 3^6.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['3^3', true],
                    ['3^13', false],
                    ['3^(−3)', false],
                    ['3^1', false],
                ],
                'solution' => "Step 1: All three terms have the same base 3.\nStep 2: Apply n^a × n^b × n^c = n^(a+b+c).\nStep 3: Add the exponents: 2 + (−5) + 6 = 3.\nStep 4: Thus, 3^2 × 3^(−5) × 3^6 = 3^3.\nAnswer: 3^3",
            ],
            [
                'name' => '[Board S1] Q23. Write 561.903 in expanded form using powers of 10.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['5×10^2 + 6×10^1 + 1×10^0 + 9×10^(−1) + 0×10^(−2) + 3×10^(−3)', true],
                    ['5×10^3 + 6×10^2 + 1×10^1 + 9×10^(−1) + 3×10^(−2)', false],
                    ['5×10^2 + 6×10^1 + 1×10^0 + 9×10^(−2) + 3×10^(−3)', false],
                    ['5×10^2 + 6×10^1 + 1×10^0 + 9×10^(−1) + 3×10^(−2)', false],
                ],
                'solution' => "Step 1: Identify place values before the decimal point: 5 hundreds (10^2), 6 tens (10^1), 1 one (10^0).\nStep 2: Identify place values after the decimal point: 9 tenths (10^(−1)), 0 hundredths (10^(−2)), 3 thousandths (10^(−3)).\nStep 3: Combine: 5×10^2 + 6×10^1 + 1×10^0 + 9×10^(−1) + 0×10^(−2) + 3×10^(−3).\nAnswer: 5×10^2 + 6×10^1 + 1×10^0 + 9×10^(−1) + 0×10^(−2) + 3×10^(−3)",
            ],
            [
                'name' => '[Board S1] Q24. Simplify: (13^(−2))^(−3).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['13^6', true],
                    ['13^(−5)', false],
                    ['13^(−6)', false],
                    ['13^5', false],
                ],
                'solution' => "Step 1: Use the power of a power rule: (n^a)^b = n^(a × b).\nStep 2: Multiply the exponents: (−2) × (−3) = 6.\nStep 3: Therefore, (13^(−2))^(−3) = 13^6.\nAnswer: 13^6",
            ],
            [
                'name' => '[Board S1] Q25. A factory produces 5 bottles per second for 40 seconds. Express the total number of bottles produced in standard form.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['2 × 10^2', true],
                    ['20 × 10^1', false],
                    ['2 × 10^3', false],
                    ['0.2 × 10^3', false],
                ],
                'solution' => "Step 1: Total bottles = 5 × 40 = 200.\nStep 2: Write 200 in standard form x × 10^y with 1 ≤ x < 10.\nStep 3: 200 = 2 × 10^2.\nAnswer: 2 × 10^2",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S1] Q26. Evaluate: (a) 7^2 × 2^3 and (b) (−3)^2 × (−5)^2.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 392, (b) 225', true],
                    ['(a) 196, (b) −225', false],
                    ['(a) 392, (b) −225', false],
                    ['(a) 294, (b) 225', false],
                ],
                'solution' => "Step 1: For (a), 7^2 = 49 and 2^3 = 8, so 49 × 8 = 392.\nStep 2: For (b), (−3)^2 = 9 and (−5)^2 = 25.\nStep 3: Multiply: 9 × 25 = 225.\nAnswer: (a) 392, (b) 225",
            ],
            [
                'name' => '[Board S1] Q27. In the story "The Stones that Shine", a king has 3 daughters; each daughter has 3 palaces, each palace has 3 floors, each floor has 3 rooms, and so on up to 7 levels (3^7). How many diamonds are there in total?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['2187', true],
                    ['729', false],
                    ['243', false],
                    ['6561', false],
                ],
                'solution' => "Step 1: Total diamonds = 3^7.\nStep 2: Split 3^7 = 3^4 × 3^3.\nStep 3: Compute 3^4 = 81 and 3^3 = 27.\nStep 4: Multiply 81 × 27 = 2187.\nAnswer: 2187",
            ],
            [
                'name' => '[Board S1] Q28. Simplify using laws of exponents: 2^4 × (−4)^(−2).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1', true],
                    ['−1', false],
                    ['16', false],
                    ['1 / 16', false],
                ],
                'solution' => "Step 1: Rewrite (−4)^(−2) = 1 / (−4)^2 = 1 / 16.\nStep 2: Compute 2^4 = 16.\nStep 3: Multiply: 16 × (1 / 16) = 1.\nAnswer: 1",
            ],
            [
                'name' => '[Board S1] Q29. Using the power line for base 7, express each in the form 7^k: (i) 2401 × 49, (ii) 7 / 343, (iii) 16807 / 823543.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) 7^6, (ii) 7^(−2), (iii) 7^(−2)', true],
                    ['(i) 7^5, (ii) 7^(−2), (iii) 7^(−3)', false],
                    ['(i) 7^6, (ii) 7^2, (iii) 7^2', false],
                    ['(i) 7^7, (ii) 7^(−3), (iii) 7^(−2)', false],
                ],
                'solution' => "Step 1: Recall powers of 7: 7^1=7, 7^2=49, 7^3=343, 7^4=2401, 7^5=16807, 7^7=823543.\nStep 2: (i) 2401 × 49 = 7^4 × 7^2 = 7^6.\nStep 3: (ii) 7 / 343 = 7^1 ÷ 7^3 = 7^(−2).\nStep 4: (iii) 16807 / 823543 = 7^5 ÷ 7^7 = 7^(−2).\nAnswer: (i) 7^6, (ii) 7^(−2), (iii) 7^(−2)",
            ],
            [
                'name' => '[Board S1] Q30. Arrange the following astronomical distances in ascending order: Sun–Earth = 1.496 × 10^11 m, Sun–Saturn = 1.4335 × 10^12 m, Saturn–Uranus = 1.439 × 10^12 m.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Sun–Earth < Sun–Saturn < Saturn–Uranus', true],
                    ['Sun–Saturn < Saturn–Uranus < Sun–Earth', false],
                    ['Saturn–Uranus < Sun–Saturn < Sun–Earth', false],
                    ['Sun–Earth < Saturn–Uranus < Sun–Saturn', false],
                ],
                'solution' => "Step 1: Compare exponents of 10 first: 10^11 < 10^12, so Sun–Earth (1.496 × 10^11 m) is the smallest.\nStep 2: Compare the remaining two with exponent 10^12: 1.4335 < 1.439.\nStep 3: Therefore, Sun–Earth < Sun–Saturn < Saturn–Uranus.\nAnswer: Sun–Earth < Sun–Saturn < Saturn–Uranus",
            ],
            [
                'name' => '[Board S1] Q31. Simplify: m^5 n^12 (mn)^9.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['m^14 n^21', true],
                    ['m^45 n^108', false],
                    ['m^14 n^12', false],
                    ['m^9 n^21', false],
                ],
                'solution' => "Step 1: Expand (mn)^9 = m^9 n^9 using (mn)^a = m^a n^a.\nStep 2: Multiply powers of m: m^5 × m^9 = m^(5+9) = m^14.\nStep 3: Multiply powers of n: n^12 × n^9 = n^(12+9) = n^21.\nStep 4: Result = m^14 n^21.\nAnswer: m^14 n^21",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S1] Q32. A sheet of paper of thickness 0.001 cm is folded repeatedly. If every 10 folds multiply the thickness by 1024 (≈ 10^3), find the thickness after: (i) 10 folds in cm, (ii) 20 folds in metres (approx.), (iii) 30 folds in km (approx.), and compare it with the Mariana Trench (11 km).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['10 folds: 1.024 cm; 20 folds: ≈10.4 m; 30 folds: ≈10.7 km (just under 11 km Mariana Trench)', true],
                    ['10 folds: 10.24 cm; 20 folds: ≈104 m; 30 folds: ≈107 km (10 times Mariana Trench)', false],
                    ['10 folds: 0.1024 cm; 20 folds: ≈1.04 m; 30 folds: ≈1.07 km', false],
                    ['10 folds: 1.024 cm; 20 folds: ≈100 m; 30 folds: ≈1000 km', false],
                ],
                'solution' => "Step 1: After 10 folds, thickness = 0.001 × 2^10 = 0.001 × 1024 = 1.024 cm.\nStep 2: After 20 folds, thickness = 1.024 × 1024 ≈ 1048.6 cm ≈ 10.4 m.\nStep 3: After 30 folds, thickness = 10.486 m × 1024 ≈ 10737 m ≈ 10.7 km.\nStep 4: Comparing 10.7 km with the Mariana Trench (11 km), 30 folds almost reach its depth.\nAnswer: 10 folds: 1.024 cm; 20 folds: ≈10.4 m; 30 folds: ≈10.7 km (just under 11 km Mariana Trench)",
            ],
            [
                'name' => '[Board S1] Q33. Classify each statement as Always True, Only Sometimes True, or Never True: (i) A 6th power n^6 is both a square and a cube; (ii) If m^2 = n^2 then m = n or m = −n; (iii) 2^a × 2^b = 2^(a+b); (iv) 46th power is both a 4th power and a 6th power.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) Always True, (ii) Always True, (iii) Always True, (iv) Never True', true],
                    ['(i) Only Sometimes True, (ii) Always True, (iii) Always True, (iv) Never True', false],
                    ['(i) Always True, (ii) Only Sometimes True, (iii) Always True, (iv) Only Sometimes True', false],
                    ['(i) Always True, (ii) Always True, (iii) Only Sometimes True, (iv) Never True', false],
                ],
                'solution' => "Step 1: (i) n^6 = (n^3)^2 = (n^2)^3, so it is Always True for any integer n.\nStep 2: (ii) m^2 = n^2 implies m = ±n, which is Always True.\nStep 3: (iii) By the product law of exponents, 2^a × 2^b = 2^(a+b) is Always True.\nStep 4: (iv) Since 46 is not divisible by 4 or 6, a 46th power cannot in general be both a 4th and 6th power (Never True as a general identity).\nAnswer: (i) Always True, (ii) Always True, (iii) Always True, (iv) Never True",
            ],
            [
                'name' => '[Board S1] Q34. Perform the following scientific calculations in standard form: (a) There are 2 × 10^16 ants and 8 × 10^9 humans on Earth. How many ants are there per human? (b) There are 3 × 10^12 trees on Earth, each with 10^4 leaves. Find the total number of leaves.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 2.5 × 10^6 ants/human, (b) 3 × 10^16 leaves', true],
                    ['(a) 2.5 × 10^7 ants/human, (b) 3 × 10^16 leaves', false],
                    ['(a) 4 × 10^6 ants/human, (b) 3 × 10^15 leaves', false],
                    ['(a) 2.5 × 10^6 ants/human, (b) 3 × 10^8 leaves', false],
                ],
                'solution' => "Step 1: For (a), ants per human = (2 × 10^16) ÷ (8 × 10^9).\nStep 2: (2 / 8) × 10^(16−9) = 0.25 × 10^7 = 2.5 × 10^6 ants per human.\nStep 3: For (b), total leaves = (3 × 10^12) × 10^4 = 3 × 10^(12+4) = 3 × 10^16 leaves.\nAnswer: (a) 2.5 × 10^6 ants/human, (b) 3 × 10^16 leaves",
            ],
            [
                'name' => '[Board S1] Q35. Compare the following pairs using exponents and state which is greater: (a) 2^8 vs 8^2, (b) 2^100 vs 100^2, (c) (1.2)^2 vs (0.12)^2.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 2^8 > 8^2, (b) 2^100 > 100^2, (c) (1.2)^2 > (0.12)^2', true],
                    ['(a) 8^2 > 2^8, (b) 2^100 > 100^2, (c) (1.2)^2 > (0.12)^2', false],
                    ['(a) 2^8 > 8^2, (b) 100^2 > 2^100, (c) (1.2)^2 > (0.12)^2', false],
                    ['(a) 2^8 = 8^2, (b) 2^100 > 100^2, (c) (0.12)^2 > (1.2)^2', false],
                ],
                'solution' => "Step 1: (a) 2^8 = 256 and 8^2 = 64, so 2^8 > 8^2.\nStep 2: (b) 100^2 = 10000 < 2^14 = 16384 < 2^100, so 2^100 > 100^2.\nStep 3: (c) (1.2)^2 = 1.44 and (0.12)^2 = 0.0144, so (1.2)^2 > (0.12)^2.\nAnswer: (a) 2^8 > 8^2, (b) 2^100 > 100^2, (c) (1.2)^2 > (0.12)^2",
            ],

            // Section E: 3 Case Study Questions (4 marks each)
            [
                'name' => '[Board S1] Q36. Case Study — Journey to the Moon: The Moon is 3,84,400 km from Earth. An engineer considers two methods: (A) climbing a ladder with 20 cm steps, and (B) folding a 0.001 cm thick paper sheet repeatedly. Which statement accurately compares both methods?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Ladder needs 1,92,20,00,000 steps (linear growth), whereas paper folding needs only 46 folds (exponential growth).', true],
                    ['Ladder needs 1,92,20,000 steps, whereas paper folding needs 460 folds.', false],
                    ['Ladder needs 3,84,400 steps, whereas paper folding needs 30 folds.', false],
                    ['Both linear and exponential growth reach the Moon in about 46 steps.', false],
                ],
                'solution' => "Step 1: Convert distance to cm: 3,84,400 km = 3,84,400 × 100,000 cm = 3.844 × 10^10 cm.\nStep 2: Divide by 20 cm per step: (3.844 × 10^10) / 20 = 1,92,20,00,000 steps (linear/additive growth).\nStep 3: With paper folding (0.001 cm doubling each fold), 46 folds give > 7,00,000 km > 3,84,400 km (exponential/multiplicative growth).\nAnswer: Ladder needs 1,92,20,00,000 steps (linear growth), whereas paper folding needs only 46 folds (exponential growth).",
            ],
            [
                'name' => '[Board S1] Q37. Case Study — Digital Security & Combinatorics: A smartphone uses a 5-digit numeric PIN (digits 0–9), while a vault uses a 6-letter uppercase code (letters A–Z) with repetition allowed. How many total combinations exist for each?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['PIN: 10^5 = 1,00,000; Vault: 26^6', true],
                    ['PIN: 5^10; Vault: 6^26', false],
                    ['PIN: 10^5 = 1,00,000; Vault: 26 × 6', false],
                    ['PIN: 9^5; Vault: 26^5', false],
                ],
                'solution' => "Step 1: For the 5-digit PIN, each of the 5 slots has 10 choices (0–9), giving 10^5 = 1,00,000 combinations.\nStep 2: For the 6-letter vault code, each of the 6 slots has 26 choices (A–Z), giving 26^6 combinations.\nAnswer: PIN: 10^5 = 1,00,000; Vault: 26^6",
            ],
            [
                'name' => '[Board S1] Q38. Case Study — Counting Seconds & Stars: A student estimates that there are 2 × 10^23 stars in the observable universe. If a supercomputer counts 1 star per second, how long will it take? Also, approximately how many days are in 1 million (10^6) seconds?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['2 × 10^23 seconds for the stars; ≈ 12 days for 1 million seconds', true],
                    ['2 × 10^20 seconds for the stars; ≈ 120 days for 1 million seconds', false],
                    ['2 × 10^23 seconds for the stars; ≈ 31.7 years for 1 million seconds', false],
                    ['1 × 10^23 seconds for the stars; ≈ 12 days for 1 million seconds', false],
                ],
                'solution' => "Step 1: At 1 star per second, counting 2 × 10^23 stars takes 2 × 10^23 seconds.\nStep 2: 1 day = 24 × 60 × 60 = 86,400 seconds.\nStep 3: 10^6 ÷ 86,400 ≈ 11.57 days ≈ 12 days.\nAnswer: 2 × 10^23 seconds for the stars; ≈ 12 days for 1 million seconds",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Power Play, Board Set-1',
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
