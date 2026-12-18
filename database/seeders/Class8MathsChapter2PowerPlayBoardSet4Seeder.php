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

class Class8MathsChapter2PowerPlayBoardSet4Seeder extends Seeder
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
                'name' => '[Board S4] Q1. A 0.001 cm thick sheet is folded 17 times. What is its approximate thickness?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['≈ 131 cm', true],
                    ['≈ 13.1 cm', false],
                    ['≈ 1.31 cm', false],
                    ['≈ 1310 cm', false],
                ],
                'solution' => "Step 1: 2^17 = 131,072.\nStep 2: 0.001 × 131,072 = 131.072 cm ≈ 131 cm.\nAnswer: ≈ 131 cm",
            ],
            [
                'name' => '[Board S4] Q2. What is the exponential form of 2 × 2 × a × a?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2^2 × a^2', true],
                    ['2a^4', false],
                    ['4a', false],
                    ['2^4 × a^2', false],
                ],
                'solution' => "Step 1: 2 appears 2 times -> 2^2.\nStep 2: a appears 2 times -> a^2.\nStep 3: Product = 2^2 × a^2.\nAnswer: 2^2 × a^2",
            ],
            [
                'name' => '[Board S4] Q3. Which of the following has a negative value?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['(−1)^5', true],
                    ['(−1)^56', false],
                    ['(−2)^4', false],
                    ['(−3)^2', false],
                ],
                'solution' => "Step 1: An odd exponent on a negative base yields a negative value.\nStep 2: (−1)^5 = −1, whereas (−1)^56 = 1, (−2)^4 = 16, and (−3)^2 = 9.\nAnswer: (−1)^5",
            ],
            [
                'name' => '[Board S4] Q4. What is the value of (1.2)^2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1.44', true],
                    ['14.4', false],
                    ['0.144', false],
                    ['2.4', false],
                ],
                'solution' => "Step 1: 12^2 = 144.\nStep 2: With 1 decimal place in 1.2, (1.2)^2 has 2 decimal places: 1.44.\nAnswer: 1.44",
            ],
            [
                'name' => '[Board S4] Q5. Which of the following equals 1 / (−7)^2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['(−7)^(−2)', true],
                    ['(−7)^2', false],
                    ['−7^2', false],
                    ['7^(−1)', false],
                ],
                'solution' => "Step 1: By the negative exponent rule, 1 / n^a = n^(−a).\nStep 2: Thus, 1 / (−7)^2 = (−7)^(−2).\nAnswer: (−7)^(−2)",
            ],
            [
                'name' => '[Board S4] Q6. What is the value of 4^2 ÷ 4^(−2)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4^4 (or 256)', true],
                    ['4^0 (or 1)', false],
                    ['4^(−4)', false],
                    ['16', false],
                ],
                'solution' => "Step 1: Subtract exponents: 2 − (−2) = 4.\nStep 2: 4^4 = 256.\nAnswer: 4^4 (or 256)",
            ],
            [
                'name' => '[Board S4] Q7. In the Indian system, 1 neel equals which power of 10?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10^13', true],
                    ['10^11', false],
                    ['10^15', false],
                    ['10^9', false],
                ],
                'solution' => "Step 1: 1 arab = 10^9, 1 kharab = 10^11, 1 neel = 10^13.\nAnswer: 10^13",
            ],
            [
                'name' => '[Board S4] Q8. In the International system, 1 quadrillion equals which power of 10?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10^15', true],
                    ['10^12', false],
                    ['10^18', false],
                    ['10^21', false],
                ],
                'solution' => "Step 1: Million = 10^6, Billion = 10^9, Trillion = 10^12, Quadrillion = 10^15.\nAnswer: 10^15",
            ],
            [
                'name' => '[Board S4] Q9. Which ancient text lists names for powers of 10 up to 10^96 (dasha-ananta)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Amalasiddhi', true],
                    ['Ganitasarasangraha', false],
                    ['Lilavati', false],
                    ['Sulba Sutra', false],
                ],
                'solution' => "Step 1: The Amalasiddhi lists powers of 10 up to dasha-ananta = 10^96.\nAnswer: Amalasiddhi",
            ],
            [
                'name' => '[Board S4] Q10. What is the simplified form of 10^(−2) × 10^(−5)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10^(−7)', true],
                    ['10^10', false],
                    ['10^3', false],
                    ['10^(−3)', false],
                ],
                'solution' => "Step 1: Add exponents: −2 + (−5) = −7.\nStep 2: Result = 10^(−7).\nAnswer: 10^(−7)",
            ],
            [
                'name' => '[Board S4] Q11. Simplify: 9^(−7) ÷ 9^4.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9^(−11)', true],
                    ['9^(−3)', false],
                    ['9^3', false],
                    ['9^11', false],
                ],
                'solution' => "Step 1: Subtract exponents: −7 − 4 = −11.\nStep 2: Result = 9^(−11).\nAnswer: 9^(−11)",
            ],
            [
                'name' => '[Board S4] Q12. What is the standard form of 120^2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1.44 × 10^4', true],
                    ['14.4 × 10^3', false],
                    ['1.44 × 10^3', false],
                    ['1.44 × 10^5', false],
                ],
                'solution' => "Step 1: 120^2 = 14,400.\nStep 2: In standard form: 1.44 × 10^4.\nAnswer: 1.44 × 10^4",
            ],
            [
                'name' => '[Board S4] Q13. A farm has 10^9 sheep and 10^9 goats. What is the total number of animals?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 × 10^9', true],
                    ['10^18', false],
                    ['2 × 10^18', false],
                    ['10^9', false],
                ],
                'solution' => "Step 1: Total = 10^9 + 10^9 = 2 × 10^9.\nAnswer: 2 × 10^9",
            ],
            [
                'name' => '[Board S4] Q14. A number that is both a perfect square and a perfect cube is always of what form?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['n^6', true],
                    ['n^5', false],
                    ['n^4', false],
                    ['n^9', false],
                ],
                'solution' => "Step 1: The LCM of 2 and 3 is 6.\nStep 2: Hence, any number that is both a square and a cube is a 6th power, n^6 = (n^3)^2 = (n^2)^3.\nAnswer: n^6",
            ],
            [
                'name' => '[Board S4] Q15. Which of the following is equal to 3^2 × 10^4?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['90,000', true],
                    ['9,000', false],
                    ['60,000', false],
                    ['9,00,000', false],
                ],
                'solution' => "Step 1: 3^2 = 9 and 10^4 = 10,000.\nStep 2: 9 × 10,000 = 90,000.\nAnswer: 90,000",
            ],
            [
                'name' => '[Board S4] Q16. On the power line for 7, what is 16807 ÷ 49?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7^3 (or 343)', true],
                    ['7^2 (or 49)', false],
                    ['7^4', false],
                    ['7^(−3)', false],
                ],
                'solution' => "Step 1: 16807 = 7^5 and 49 = 7^2.\nStep 2: 7^5 ÷ 7^2 = 7^3 = 343.\nAnswer: 7^3 (or 343)",
            ],
            [
                'name' => '[Board S4] Q17. Approximately how many days are in 1 million (10^6) seconds?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['About 12 days', true],
                    ['About 115 days', false],
                    ['About 31.7 years', false],
                    ['About 2 days', false],
                ],
                'solution' => "Step 1: 1 day = 86,400 seconds.\nStep 2: 1,000,000 ÷ 86,400 ≈ 11.57 days ≈ 12 days.\nAnswer: About 12 days",
            ],
            [
                'name' => '[Board S4] Q18. What is the value of (−5)^(−3)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['−1 / 125', true],
                    ['1 / 125', false],
                    ['−125', false],
                    ['125', false],
                ],
                'solution' => "Step 1: (−5)^(−3) = 1 / (−5)^3.\nStep 2: (−5)^3 = −125, so the value is −1 / 125.\nAnswer: −1 / 125",
            ],
            [
                'name' => '[Board S4] Q19. Assertion (A): 1 arab in the Indian system equals 1 billion in the International system. Reason (R): Both 1 arab and 1 billion equal 10^9.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', true],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is true but Reason (R) is false.', false],
                    ['Assertion (A) is false but Reason (R) is true.', false],
                ],
                'solution' => "Step 1: 1 arab = 100 crore = 10^2 × 10^7 = 10^9.\nStep 2: 1 billion = 1,000 million = 10^3 × 10^6 = 10^9.\nStep 3: Both A and R are true and R explains A.\nAnswer: Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).",
            ],
            [
                'name' => '[Board S4] Q20. Assertion (A): A 46th power is always both a 4th power and a 6th power. Reason (R): 46 is divisible by both 4 and 6.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', false],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is false and Reason (R) is false.', true],
                    ['Assertion (A) is false but Reason (R) is true.', false],
                ],
                'solution' => "Step 1: 46 ÷ 4 = 11 remainder 2, and 46 ÷ 6 = 7 remainder 4, so 46 is not divisible by 4 or 6.\nStep 2: Thus both Assertion (A) and Reason (R) are false.\nAnswer: Assertion (A) is false and Reason (R) is false.",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S4] Q21. Write 2^2 × a^2 and a^3 × c^4 × d in product form without exponents.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['2×2×a×a and a×a×a×c×c×c×c×d', true],
                    ['2×a×2×a×2 and a×c×d', false],
                    ['4×a and 3a×4c×d', false],
                    ['2×2×a and a×a×c×c×d', false],
                ],
                'solution' => "Step 1: 2^2 × a^2 = 2 × 2 × a × a.\nStep 2: a^3 × c^4 × d = a × a × a × c × c × c × c × d.\nAnswer: 2×2×a×a and a×a×a×c×c×c×c×d",
            ],
            [
                'name' => '[Board S4] Q22. Find the value of (a) 2^0 + 3^0 + 4^0 and (b) 2^0 × 3^0 × 4^0.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 3, (b) 1', true],
                    ['(a) 0, (b) 0', false],
                    ['(a) 9, (b) 24', false],
                    ['(a) 1, (b) 1', false],
                ],
                'solution' => "Step 1: Any non-zero number raised to 0 equals 1, so 2^0 = 1, 3^0 = 1, 4^0 = 1.\nStep 2: (a) 1 + 1 + 1 = 3.\nStep 3: (b) 1 × 1 × 1 = 1.\nAnswer: (a) 3, (b) 1",
            ],
            [
                'name' => '[Board S4] Q23. Simplify: (16807 / 823543) as a power of 7.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['7^(−2)', true],
                    ['7^2', false],
                    ['7^(−3)', false],
                    ['7^(−1)', false],
                ],
                'solution' => "Step 1: 16807 = 7^5 and 823543 = 7^7.\nStep 2: 7^5 ÷ 7^7 = 7^(5−7) = 7^(−2).\nAnswer: 7^(−2)",
            ],
            [
                'name' => '[Board S4] Q24. Express 0.0144 and 14,400 in standard form.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['1.44 × 10^(−2) and 1.44 × 10^4', true],
                    ['1.44 × 10^(−3) and 1.44 × 10^3', false],
                    ['14.4 × 10^(−3) and 1.44 × 10^4', false],
                    ['1.44 × 10^2 and 1.44 × 10^4', false],
                ],
                'solution' => "Step 1: 0.0144 = 1.44 × 10^(−2).\nStep 2: 14,400 = 1.44 × 10^4.\nAnswer: 1.44 × 10^(−2) and 1.44 × 10^4",
            ],
            [
                'name' => '[Board S4] Q25. How many 6-letter uppercase lock codes (A–Z) are possible if letters can repeat?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['26^6', true],
                    ['6^26', false],
                    ['26 × 6', false],
                    ['26^5', false],
                ],
                'solution' => "Step 1: Each of the 6 positions has 26 choices (A through Z).\nStep 2: Total codes = 26^6.\nAnswer: 26^6",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S4] Q26. Write the prime factorisation of (a) 3600 and (b) 32400 in exponential form.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 2^4 × 3^2 × 5^2, (b) 2^4 × 3^4 × 5^2', true],
                    ['(a) 2^3 × 3^2 × 5^2, (b) 2^4 × 3^3 × 5^2', false],
                    ['(a) 2^4 × 3^2 × 5^2, (b) 2^2 × 3^4 × 5^4', false],
                    ['(a) 2^2 × 3^4 × 5^2, (b) 2^4 × 3^4 × 5^2', false],
                ],
                'solution' => "Step 1: 3600 = 36 × 100 = (2^2×3^2) × (2^2×5^2) = 2^4 × 3^2 × 5^2.\nStep 2: 32400 = 9 × 3600 = 3^2 × (2^4×3^2×5^2) = 2^4 × 3^4 × 5^2.\nAnswer: (a) 2^4 × 3^2 × 5^2, (b) 2^4 × 3^4 × 5^2",
            ],
            [
                'name' => '[Board S4] Q27. Simplify: (a) 2401 × 49 in base 7, (b) 49^3 in base 7, (c) 343 × 2401 in base 7.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 7^6, (b) 7^6, (c) 7^7', true],
                    ['(a) 7^5, (b) 7^6, (c) 7^7', false],
                    ['(a) 7^6, (b) 7^5, (c) 7^8', false],
                    ['(a) 7^7, (b) 7^6, (c) 7^6', false],
                ],
                'solution' => "Step 1: (a) 7^4 × 7^2 = 7^6.\nStep 2: (b) (7^2)^3 = 7^6.\nStep 3: (c) 7^3 × 7^4 = 7^7.\nAnswer: (a) 7^6, (b) 7^6, (c) 7^7",
            ],
            [
                'name' => '[Board S4] Q28. Write 561.903 and 2045.08 in expanded form using powers of 10.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['5×10^2+6×10^1+1×10^0+9×10^(−1)+3×10^(−3) and 2×10^3+4×10^1+5×10^0+8×10^(−2)', true],
                    ['5×10^2+6×10^1+1×10^0+9×10^(−1)+3×10^(−2) and 2×10^3+4×10^1+5×10^0+8×10^(−1)', false],
                    ['5×10^3+6×10^2+1×10^1+9×10^(−1)+3×10^(−3) and 2×10^3+4×10^2+5×10^0+8×10^(−2)', false],
                    ['5×10^2+6×10^1+1×10^0+9×10^(−2)+3×10^(−3) and 2×10^3+4×10^1+5×10^0+8×10^(−3)', false],
                ],
                'solution' => "Step 1: 561.903 = 5×10^2 + 6×10^1 + 1×10^0 + 9×10^(−1) + 0×10^(−2) + 3×10^(−3).\nStep 2: 2045.08 = 2×10^3 + 0×10^2 + 4×10^1 + 5×10^0 + 0×10^(−1) + 8×10^(−2).\nAnswer: 5×10^2+6×10^1+1×10^0+9×10^(−1)+3×10^(−3) and 2×10^3+4×10^1+5×10^0+8×10^(−2)",
            ],
            [
                'name' => '[Board S4] Q29. Determine which is greater in each pair: (a) 3^4 or 4^3, (b) 2^8 or 8^2, (c) 2^100 or 100^2.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 3^4, (b) 2^8, (c) 2^100', true],
                    ['(a) 4^3, (b) 2^8, (c) 2^100', false],
                    ['(a) 3^4, (b) 8^2, (c) 100^2', false],
                    ['(a) 3^4, (b) 2^8, (c) 100^2', false],
                ],
                'solution' => "Step 1: (a) 3^4 = 81 > 4^3 = 64.\nStep 2: (b) 2^8 = 256 > 8^2 = 64.\nStep 3: (c) 2^100 > 2^14 = 16384 > 10000 = 100^2.\nAnswer: (a) 3^4, (b) 2^8, (c) 2^100",
            ],
            [
                'name' => '[Board S4] Q30. A magical pond doubles its lotus coverage daily and is completely covered on Day 30. What fraction of the pond was covered on (i) Day 29, (ii) Day 28, and (iii) Day 27?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) 1/2, (ii) 1/4, (iii) 1/8', true],
                    ['(i) 1/2, (ii) 1/3, (iii) 1/4', false],
                    ['(i) 29/30, (ii) 28/30, (iii) 27/30', false],
                    ['(i) 1/4, (ii) 1/8, (iii) 1/16', false],
                ],
                'solution' => "Step 1: Going backward one day halves the covered fraction.\nStep 2: Day 29 = 1/2.\nStep 3: Day 28 = 1/4.\nStep 4: Day 27 = 1/8.\nAnswer: (i) 1/2, (ii) 1/4, (iii) 1/8",
            ],
            [
                'name' => '[Board S4] Q31. Simplify: (a) 8^p × 8^q, (b) m^5 n^12 (mn)^9, (c) (13^(−2))^(−3).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 8^(p+q), (b) m^14 n^21, (c) 13^6', true],
                    ['(a) 8^(pq), (b) m^14 n^21, (c) 13^(−6)', false],
                    ['(a) 8^(p+q), (b) m^45 n^108, (c) 13^6', false],
                    ['(a) 64^(p+q), (b) m^14 n^21, (c) 13^5', false],
                ],
                'solution' => "Step 1: (a) 8^p × 8^q = 8^(p+q).\nStep 2: (b) m^5 n^12 m^9 n^9 = m^14 n^21.\nStep 3: (c) (13^(−2))^(−3) = 13^6.\nAnswer: (a) 8^(p+q), (b) m^14 n^21, (c) 13^6",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S4] Q32. Compare Indian and International place-value systems by matching: 1 lakh, 1 crore, 1 arab, 1 padma, 1 shankh to their powers of 10 and International equivalents where applicable.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['lakh=10^5, crore=10^7, arab=10^9 (1 billion), padma=10^15 (1 quadrillion), shankh=10^17', true],
                    ['lakh=10^5, crore=10^6 (1 million), arab=10^9, padma=10^12 (1 trillion), shankh=10^15', false],
                    ['lakh=10^4, crore=10^7, arab=10^9 (1 billion), padma=10^13, shankh=10^17', false],
                    ['lakh=10^5, crore=10^7, arab=10^10, padma=10^15 (1 quadrillion), shankh=10^19', false],
                ],
                'solution' => "Step 1: 1 lakh = 10^5 (100 thousand).\nStep 2: 1 crore = 10^7 (10 million).\nStep 3: 1 arab = 10^9 = 1 billion.\nStep 4: 1 padma = 10^15 = 1 quadrillion.\nStep 5: 1 shankh = 10^17 (100 quadrillion).\nAnswer: lakh=10^5, crore=10^7, arab=10^9 (1 billion), padma=10^15 (1 quadrillion), shankh=10^17",
            ],
            [
                'name' => '[Board S4] Q33. Solve the following: (a) 2 × 10^16 ants live among 8 × 10^9 humans; find ants per human. (b) 1.3 × 10^9 starlings form flocks of 10^4; find number of flocks. (c) 3 × 10^12 trees each have 10^4 leaves; find total leaves.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 2.5 × 10^6, (b) 1.3 × 10^5, (c) 3 × 10^16', true],
                    ['(a) 2.5 × 10^7, (b) 1.3 × 10^5, (c) 3 × 10^16', false],
                    ['(a) 2.5 × 10^6, (b) 1.3 × 10^13, (c) 3 × 10^16', false],
                    ['(a) 4 × 10^6, (b) 1.3 × 10^5, (c) 3 × 10^8', false],
                ],
                'solution' => "Step 1: (a) (2×10^16) ÷ (8×10^9) = 0.25 × 10^7 = 2.5 × 10^6.\nStep 2: (b) (1.3×10^9) ÷ 10^4 = 1.3 × 10^5.\nStep 3: (c) (3×10^12) × 10^4 = 3 × 10^16.\nAnswer: (a) 2.5 × 10^6, (b) 1.3 × 10^5, (c) 3 × 10^16",
            ],
            [
                'name' => '[Board S4] Q34. Evaluate: (a) 7^2 × 2^3, (b) 3 × 4^4, (c) (−3)^2 × (−5)^2, (d) (−2)^5 × (−10)^6.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 392, (b) 768, (c) 225, (d) −32000000', true],
                    ['(a) 392, (b) 768, (c) −225, (d) 32000000', false],
                    ['(a) 196, (b) 192, (c) 225, (d) −32000000', false],
                    ['(a) 392, (b) 768, (c) 225, (d) 32000000', false],
                ],
                'solution' => "Step 1: (a) 49 × 8 = 392.\nStep 2: (b) 3 × 256 = 768.\nStep 3: (c) 9 × 25 = 225.\nStep 4: (d) (−32) × 1000000 = −32000000.\nAnswer: (a) 392, (b) 768, (c) 225, (d) −32000000",
            ],
            [
                'name' => '[Board S4] Q35. Explain why n^0 = 1 for n ≠ 0, and find the units digit of 2^224 ÷ 4^32 with full steps.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['n^0 = n^a ÷ n^a = 1 (for n≠0); 2^224 ÷ 4^32 = 2^160 has units digit 6', true],
                    ['n^0 = 0; 2^224 ÷ 4^32 = 2^160 has units digit 4', false],
                    ['n^0 = n^a ÷ n^a = 1 (for n≠0); 2^224 ÷ 4^32 = 2^192 has units digit 2', false],
                    ['n^0 = 1 even for n=0; 2^224 ÷ 4^32 = 2^160 has units digit 8', false],
                ],
                'solution' => "Step 1: For n ≠ 0, n^0 = n^(a−a) = n^a ÷ n^a = 1 (while n = 0 gives 0/0 which is undefined).\nStep 2: Write 4^32 = (2^2)^32 = 2^64.\nStep 3: 2^224 ÷ 2^64 = 2^160.\nStep 4: Units digits of 2^k repeat every 4 terms (2, 4, 8, 6). Since 160 = 4 × 40, the units digit is 6.\nAnswer: n^0 = n^a ÷ n^a = 1 (for n≠0); 2^224 ÷ 4^32 = 2^160 has units digit 6",
            ],

            // Section E: 3 Case Study Questions (4 marks each)
            [
                'name' => '[Board S4] Q36. Case Study — Paper Folding Milestones: Starting with 0.001 cm thick paper, after 20 folds it is ≈ 10.4 m, after 26 folds ≈ 670 m, and after 30 folds ≈ 10.7 km. If you fold it 31 times instead of 30, what happens to the thickness?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['It doubles to ≈ 21.4 km (nearly twice the Mariana Trench depth)', true],
                    ['It increases by 0.001 cm', false],
                    ['It becomes 10 times thicker (≈ 107 km)', false],
                    ['It halves to ≈ 5.35 km', false],
                ],
                'solution' => "Step 1: Each single fold doubles the current thickness.\nStep 2: At 30 folds, thickness ≈ 10.7 km.\nStep 3: At 31 folds, thickness ≈ 2 × 10.7 km = 21.4 km.\nAnswer: It doubles to ≈ 21.4 km (nearly twice the Mariana Trench depth)",
            ],
            [
                'name' => '[Board S4] Q37. Case Study — Global Estimates: Using standard form, compute (a) total clothes owned by 8.2 × 10^9 people at 30 items each, and (b) total bees in 10^8 hives with 50,000 bees per hive.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) 2.46 × 10^11 clothes, (b) 5.0 × 10^12 bees', true],
                    ['(a) 2.46 × 10^10 clothes, (b) 5.0 × 10^11 bees', false],
                    ['(a) 2.46 × 10^12 clothes, (b) 5.0 × 10^12 bees', false],
                    ['(a) 2.46 × 10^11 clothes, (b) 5.0 × 10^13 bees', false],
                ],
                'solution' => "Step 1: (a) 8.2 × 10^9 × 30 = 246 × 10^9 = 2.46 × 10^11.\nStep 2: (b) 10^8 × 5 × 10^4 = 5.0 × 10^12.\nAnswer: (a) 2.46 × 10^11 clothes, (b) 5.0 × 10^12 bees",
            ],
            [
                'name' => '[Board S4] Q38. Case Study — Password Strength: A website lets users choose either a 5-digit numeric PIN (0–9) or a 5-character alphanumeric code (A–Z, 0–9). How many times more combinations does the alphanumeric code have?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(36 / 10)^5 = 3.6^5 (≈ 60.47 times)', true],
                    ['26^5 times', false],
                    ['3.6 times', false],
                    ['(36 − 10)^5 times', false],
                ],
                'solution' => "Step 1: Numeric PINs = 10^5; Alphanumeric codes = 36^5.\nStep 2: Ratio = 36^5 ÷ 10^5 = (36 / 10)^5 = 3.6^5 ≈ 60.47 times.\nAnswer: (36 / 10)^5 = 3.6^5 (≈ 60.47 times)",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Power Play, Board Set-4',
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
