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

class Class8MathsChapter2PowerPlayBoardSet5Seeder extends Seeder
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
                'name' => '[Board S5] Q1. After 20 folds of a 0.001 cm thick paper sheet, its thickness is approximately:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10.4 m', true],
                    ['1.024 cm', false],
                    ['10.7 km', false],
                    ['670 m', false],
                ],
                'solution' => "Step 1: After 20 folds, thickness = 0.001 × 2^20 cm = 0.001 × 1,048,576 cm.\nStep 2: 1,048.576 cm ≈ 10.4 m.\nAnswer: 10.4 m",
            ],
            [
                'name' => '[Board S5] Q2. What is the prime factorisation of 648 in exponential form?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2^3 × 3^4', true],
                    ['2^2 × 3^5', false],
                    ['2^4 × 3^3', false],
                    ['2^3 × 3^3', false],
                ],
                'solution' => "Step 1: 648 = 8 × 81.\nStep 2: 8 = 2^3 and 81 = 3^4, so 648 = 2^3 × 3^4.\nAnswer: 2^3 × 3^4",
            ],
            [
                'name' => '[Board S5] Q3. Evaluate: (−1)^99 × (−1)^100.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['−1', true],
                    ['1', false],
                    ['0', false],
                    ['−199', false],
                ],
                'solution' => "Step 1: (−1)^99 = −1 (odd exponent) and (−1)^100 = 1 (even exponent).\nStep 2: (−1) × 1 = −1.\nAnswer: −1",
            ],
            [
                'name' => '[Board S5] Q4. Which of the following is equal to (n^a)^b?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['(n^b)^a', true],
                    ['n^(a+b)', false],
                    ['n^a + n^b', false],
                    ['(nb)^a', false],
                ],
                'solution' => "Step 1: (n^a)^b = n^(ab) = n^(ba) = (n^b)^a.\nAnswer: (n^b)^a",
            ],
            [
                'name' => '[Board S5] Q5. What is 2^4 × (−4)^(−2) equal to?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1', true],
                    ['−1', false],
                    ['4', false],
                    ['1/4', false],
                ],
                'solution' => "Step 1: 2^4 = 16 and (−4)^(−2) = 1 / (−4)^2 = 1 / 16.\nStep 2: 16 × (1/16) = 1.\nAnswer: 1",
            ],
            [
                'name' => '[Board S5] Q6. Express 117,649 × (1 / 343) as a power of 7.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7^3', true],
                    ['7^2', false],
                    ['7^9', false],
                    ['7^(−3)', false],
                ],
                'solution' => "Step 1: 117,649 = 7^6 and 343 = 7^3.\nStep 2: 7^6 × 7^(−3) = 7^3.\nAnswer: 7^3",
            ],
            [
                'name' => '[Board S5] Q7. Which astronomical distance is the smallest among: Sun–Earth (1.496×10^11 m), Sun–Saturn (1.4335×10^12 m), Saturn–Uranus (1.439×10^12 m)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Sun–Earth', true],
                    ['Sun–Saturn', false],
                    ['Saturn–Uranus', false],
                    ['All are equal', false],
                ],
                'solution' => "Step 1: 10^11 < 10^12, so 1.496 × 10^11 m (Sun–Earth) is the smallest.\nAnswer: Sun–Earth",
            ],
            [
                'name' => '[Board S5] Q8. In the Indian system, 1 maha shankh equals which power of 10?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10^19', true],
                    ['10^17', false],
                    ['10^15', false],
                    ['10^21', false],
                ],
                'solution' => "Step 1: 1 shankh = 10^17.\nStep 2: 1 maha shankh = 100 shankh = 10^19.\nAnswer: 10^19",
            ],
            [
                'name' => '[Board S5] Q9. In the International system, 1 decillion equals which power of 10?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10^33', true],
                    ['10^21', false],
                    ['10^12', false],
                    ['10^100', false],
                ],
                'solution' => "Step 1: Standard International short-scale powers: million 10^6, billion 10^9, ..., decillion 10^(3×10 + 3) = 10^33.\nAnswer: 10^33",
            ],
            [
                'name' => '[Board S5] Q10. What is the value of (0.012)^2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0.000144', true],
                    ['0.00144', false],
                    ['0.0144', false],
                    ['0.0000144', false],
                ],
                'solution' => "Step 1: 12^2 = 144.\nStep 2: 0.012 has 3 decimal places, so (0.012)^2 has 3 × 2 = 6 decimal places: 0.000144.\nAnswer: 0.000144",
            ],
            [
                'name' => '[Board S5] Q11. What is the simplified form of 5^7 ÷ 5^4?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5^3 (or 125)', true],
                    ['5^11', false],
                    ['5^(−3)', false],
                    ['1^3', false],
                ],
                'solution' => "Step 1: Subtract exponents: 7 − 4 = 3.\nStep 2: 5^3 = 125.\nAnswer: 5^3 (or 125)",
            ],
            [
                'name' => '[Board S5] Q12. Which of the following is NOT both a square and a cube?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['16', true],
                    ['1', false],
                    ['64', false],
                    ['729', false],
                ],
                'solution' => "Step 1: 1 = 1^6, 64 = 2^6, and 729 = 3^6 are all 6th powers (both squares and cubes).\nStep 2: 16 = 4^2 is a square, but not a perfect cube.\nAnswer: 16",
            ],
            [
                'name' => '[Board S5] Q13. In the Lalitavistara, what is the largest power of 10 named (tallakshana)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10^53', true],
                    ['10^23', false],
                    ['10^96', false],
                    ['10^140', false],
                ],
                'solution' => "Step 1: The Lalitavistara lists odd powers of 10 up to tallakshana = 10^53.\nAnswer: 10^53",
            ],
            [
                'name' => '[Board S5] Q14. What is the value of 8^p × 8^q?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8^(p+q)', true],
                    ['8^(pq)', false],
                    ['64^(p+q)', false],
                    ['8^(p−q)', false],
                ],
                'solution' => "Step 1: Same base 8: add the exponents to get 8^(p+q).\nAnswer: 8^(p+q)",
            ],
            [
                'name' => '[Board S5] Q15. Which is smaller: 4^3 or 3^4?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4^3', true],
                    ['3^4', false],
                    ['Both are equal', false],
                    ['Cannot be determined', false],
                ],
                'solution' => "Step 1: 4^3 = 64 and 3^4 = 81.\nStep 2: 64 < 81, so 4^3 is smaller.\nAnswer: 4^3",
            ],
            [
                'name' => '[Board S5] Q16. Express 70,04,00,00,000 in standard form.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7.004 × 10^10', true],
                    ['7.004 × 10^9', false],
                    ['70.04 × 10^9', false],
                    ['7.004 × 10^11', false],
                ],
                'solution' => "Step 1: Move the decimal point 10 places left to get 7.004.\nStep 2: Multiply by 10^10: 7.004 × 10^10.\nAnswer: 7.004 × 10^10",
            ],
            [
                'name' => '[Board S5] Q17. What is the value of (1/343) × (1/343) as a power of 7?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7^(−6)', true],
                    ['7^6', false],
                    ['7^(−9)', false],
                    ['7^(−5)', false],
                ],
                'solution' => "Step 1: 1/343 = 7^(−3).\nStep 2: 7^(−3) × 7^(−3) = 7^(−6).\nAnswer: 7^(−6)",
            ],
            [
                'name' => '[Board S5] Q18. A factory makes 5 bottles per second. How many bottles does it make in 40 seconds (in standard form)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 × 10^2', true],
                    ['2 × 10^3', false],
                    ['20 × 10^1', false],
                    ['4 × 10^2', false],
                ],
                'solution' => "Step 1: 5 × 40 = 200.\nStep 2: Standard form of 200 = 2 × 10^2.\nAnswer: 2 × 10^2",
            ],
            [
                'name' => '[Board S5] Q19. Assertion (A): 2^100 is greater than 100^2. Reason (R): 100^2 = 10,000, whereas already 2^14 = 16,384 > 10,000.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', true],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is true but Reason (R) is false.', false],
                    ['Assertion (A) is false but Reason (R) is true.', false],
                ],
                'solution' => "Step 1: 100^2 = 10,000.\nStep 2: 2^14 = 16,384 > 10,000, and 2^100 is much larger than 2^14.\nStep 3: Both A and R are true and R explains A.\nAnswer: Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).",
            ],
            [
                'name' => '[Board S5] Q20. Assertion (A): Linear growth eventually overtakes exponential doubling for the same starting value. Reason (R): Exponential growth multiplies by a constant factor at every step, whereas linear growth adds a constant amount.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', false],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is true but Reason (R) is false.', false],
                    ['Assertion (A) is false but Reason (R) is true.', true],
                ],
                'solution' => "Step 1: Exponential doubling always overtakes linear growth, not the other way around, so Assertion (A) is false.\nStep 2: Reason (R) accurately describes exponential vs linear growth, so Reason (R) is true.\nAnswer: Assertion (A) is false but Reason (R) is true.",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S5] Q21. Write the following in standard form: (a) 59,853, (b) 65,950.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 5.9853 × 10^4, (b) 6.595 × 10^4', true],
                    ['(a) 59.853 × 10^3, (b) 65.95 × 10^3', false],
                    ['(a) 5.9853 × 10^5, (b) 6.595 × 10^5', false],
                    ['(a) 5.9853 × 10^3, (b) 6.595 × 10^3', false],
                ],
                'solution' => "Step 1: 59,853 = 5.9853 × 10^4.\nStep 2: 65,950 = 6.595 × 10^4.\nAnswer: (a) 5.9853 × 10^4, (b) 6.595 × 10^4",
            ],
            [
                'name' => '[Board S5] Q22. Simplify: (a) 2^4 ÷ 2^5, (b) 2^4 ÷ 2^10.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 2^(−1), (b) 2^(−6)', true],
                    ['(a) 2^1, (b) 2^6', false],
                    ['(a) 2^9, (b) 2^14', false],
                    ['(a) 2^(−1), (b) 2^6', false],
                ],
                'solution' => "Step 1: (a) 2^(4−5) = 2^(−1).\nStep 2: (b) 2^(4−10) = 2^(−6).\nAnswer: (a) 2^(−1), (b) 2^(−6)",
            ],
            [
                'name' => '[Board S5] Q23. Find the value of (a) (−1)^5 and (b) (−2)^4.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) −1, (b) 16', true],
                    ['(a) 1, (b) −16', false],
                    ['(a) −1, (b) −16', false],
                    ['(a) −5, (b) 8', false],
                ],
                'solution' => "Step 1: (a) (−1)^5 = −1 (odd power).\nStep 2: (b) (−2)^4 = 16 (even power).\nAnswer: (a) −1, (b) 16",
            ],
            [
                'name' => '[Board S5] Q24. Write 1 googol and 1 sextillion as powers of 10.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['10^100 and 10^21', true],
                    ['10^10 and 10^18', false],
                    ['10^100 and 10^33', false],
                    ['10^50 and 10^21', false],
                ],
                'solution' => "Step 1: 1 googol = 10^100.\nStep 2: 1 sextillion = 10^21.\nAnswer: 10^100 and 10^21",
            ],
            [
                'name' => '[Board S5] Q25. Simplify: 3^2 × 3^(−5) × 3^6 and leave the answer in exponential form.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['3^3', true],
                    ['3^13', false],
                    ['3^(−3)', false],
                    ['3^4', false],
                ],
                'solution' => "Step 1: Add exponents: 2 + (−5) + 6 = 3.\nStep 2: Result = 3^3.\nAnswer: 3^3",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S5] Q26. Evaluate: (a) 2 × 10^3, (b) 7^2 × 2^3, (c) 3 × 4^4.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 2000, (b) 392, (c) 768', true],
                    ['(a) 200, (b) 392, (c) 192', false],
                    ['(a) 2000, (b) 196, (c) 768', false],
                    ['(a) 2000, (b) 392, (c) 1728', false],
                ],
                'solution' => "Step 1: (a) 2 × 1000 = 2000.\nStep 2: (b) 49 × 8 = 392.\nStep 3: (c) 3 × 256 = 768.\nAnswer: (a) 2000, (b) 392, (c) 768",
            ],
            [
                'name' => '[Board S5] Q27. Using laws of exponents, simplify: (a) 2^4 × 3^4, (b) 2^5 × 5^5, (c) 10^4 ÷ 5^4.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 6^4, (b) 10^5, (c) 2^4', true],
                    ['(a) 6^8, (b) 10^10, (c) 2^0', false],
                    ['(a) 5^4, (b) 7^5, (c) 5^4', false],
                    ['(a) 6^4, (b) 10^5, (c) 50^4', false],
                ],
                'solution' => "Step 1: (a) (2×3)^4 = 6^4.\nStep 2: (b) (2×5)^5 = 10^5.\nStep 3: (c) (10÷5)^4 = 2^4.\nAnswer: (a) 6^4, (b) 10^5, (c) 2^4",
            ],
            [
                'name' => '[Board S5] Q28. Express in standard form: (a) 34,30,000, (b) 70,04,00,00,000, (c) 0.000144.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 3.43×10^6, (b) 7.004×10^10, (c) 1.44×10^(−4)', true],
                    ['(a) 3.43×10^5, (b) 7.004×10^10, (c) 1.44×10^(−3)', false],
                    ['(a) 3.43×10^6, (b) 7.004×10^9, (c) 1.44×10^(−4)', false],
                    ['(a) 34.3×10^5, (b) 7.004×10^10, (c) 1.44×10^(−5)', false],
                ],
                'solution' => "Step 1: 34,30,000 = 3.43 × 10^6.\nStep 2: 70,04,00,00,000 = 7.004 × 10^10.\nStep 3: 0.000144 = 1.44 × 10^(−4).\nAnswer: (a) 3.43×10^6, (b) 7.004×10^10, (c) 1.44×10^(−4)",
            ],
            [
                'name' => '[Board S5] Q29. A sheet of thickness 0.001 cm is folded 10 times, then another 10 times (20 folds total). Find its thickness after 10 folds and after 20 folds using 2^10 = 1024.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1.024 cm after 10 folds; ≈ 10.4 m after 20 folds', true],
                    ['10.24 cm after 10 folds; ≈ 104 m after 20 folds', false],
                    ['0.1024 cm after 10 folds; ≈ 1.04 m after 20 folds', false],
                    ['1.024 cm after 10 folds; ≈ 10.7 km after 20 folds', false],
                ],
                'solution' => "Step 1: After 10 folds: 0.001 × 1024 = 1.024 cm.\nStep 2: After 20 folds: 1.024 × 1024 = 1048.576 cm ≈ 10.4 m.\nAnswer: 1.024 cm after 10 folds; ≈ 10.4 m after 20 folds",
            ],
            [
                'name' => '[Board S5] Q30. In a combinatorics lock puzzle, how many combinations exist for: (a) a 5-digit PIN (0–9), (b) a 6-letter uppercase code (A–Z), (c) a 5-character alphanumeric code (A–Z, 0–9)?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 10^5, (b) 26^6, (c) 36^5', true],
                    ['(a) 5^10, (b) 6^26, (c) 5^36', false],
                    ['(a) 10^5, (b) 26^5, (c) 36^6', false],
                    ['(a) 9^5, (b) 26^6, (c) 35^5', false],
                ],
                'solution' => "Step 1: 5-digit PIN: 10 choices per digit -> 10^5.\nStep 2: 6-letter code: 26 choices per letter -> 26^6.\nStep 3: 5-character alphanumeric: 26+10 = 36 choices per slot -> 36^5.\nAnswer: (a) 10^5, (b) 26^6, (c) 36^5",
            ],
            [
                'name' => '[Board S5] Q31. Simplify: (a) 10^(−2) × 10^(−5), (b) 9^(−7) ÷ 9^4, (c) p^3 × p^(−10).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 10^(−7), (b) 9^(−11), (c) p^(−7)', true],
                    ['(a) 10^(−7), (b) 9^(−3), (c) p^(−7)', false],
                    ['(a) 10^10, (b) 9^(−11), (c) p^13', false],
                    ['(a) 10^(−3), (b) 9^(−11), (c) p^(−30)', false],
                ],
                'solution' => "Step 1: (a) 10^(−2+(−5)) = 10^(−7).\nStep 2: (b) 9^(−7−4) = 9^(−11).\nStep 3: (c) p^(3−10) = p^(−7).\nAnswer: (a) 10^(−7), (b) 9^(−11), (c) p^(−7)",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S5] Q32. An ocean has 2 × 10^25 drops of water. If 16 drops make 1 mL and a giant drinks 200 mL every 10 seconds, calculate how many drops he drinks per second and the total seconds required to empty the ocean (in standard form).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['320 drops/s; 6.25 × 10^22 seconds', true],
                    ['3200 drops/s; 6.25 × 10^21 seconds', false],
                    ['160 drops/s; 1.25 × 10^23 seconds', false],
                    ['320 drops/s; 6.25 × 10^23 seconds', false],
                ],
                'solution' => "Step 1: 200 mL = 200 × 16 = 3200 drops in 10 seconds.\nStep 2: Rate = 3200 ÷ 10 = 320 drops/second.\nStep 3: Time = (2 × 10^25) ÷ 320 = (2000 × 10^22) ÷ 320 = 6.25 × 10^22 seconds.\nAnswer: 320 drops/s; 6.25 × 10^22 seconds",
            ],
            [
                'name' => '[Board S5] Q33. Find the prime factorisation in exponential form of: (a) 405, (b) 540, (c) 648, (d) 3600.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 3^4×5, (b) 2^2×3^3×5, (c) 2^3×3^4, (d) 2^4×3^2×5^2', true],
                    ['(a) 3^3×5^2, (b) 2^2×3^3×5, (c) 2^3×3^4, (d) 2^4×3^2×5^2', false],
                    ['(a) 3^4×5, (b) 2^3×3^2×5, (c) 2^4×3^3, (d) 2^4×3^2×5^2', false],
                    ['(a) 3^4×5, (b) 2^2×3^3×5, (c) 2^3×3^4, (d) 2^2×3^4×5^2', false],
                ],
                'solution' => "Step 1: 405 = 3^4 × 5.\nStep 2: 540 = 2^2 × 3^3 × 5.\nStep 3: 648 = 2^3 × 3^4.\nStep 4: 3600 = 2^4 × 3^2 × 5^2.\nAnswer: (a) 3^4×5, (b) 2^2×3^3×5, (c) 2^3×3^4, (d) 2^4×3^2×5^2",
            ],
            [
                'name' => '[Board S5] Q34. Verify whether the following three expressions are equal by simplifying each: (i) 2^4 × 3^6, (ii) 6^4 × 3^2, (iii) 18^2 × 6^2, and also find their common numerical value.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Yes, all equal 2^4 × 3^6 = 11,664', true],
                    ['No, 18^2 × 6^2 is larger than 6^4 × 3^2', false],
                    ['Yes, all equal 2^4 × 3^6 = 5,184', false],
                    ['Yes, all equal 2^6 × 3^4 = 11,664', false],
                ],
                'solution' => "Step 1: (i) 2^4 × 3^6 = 16 × 729 = 11,664.\nStep 2: (ii) 6^4 × 3^2 = (2×3)^4 × 3^2 = 2^4 × 3^6 = 11,664.\nStep 3: (iii) 18^2 × 6^2 = (2×3^2)^2 × (2×3)^2 = 2^4 × 3^6 = 11,664.\nAnswer: Yes, all equal 2^4 × 3^6 = 11,664",
            ],
            [
                'name' => '[Board S5] Q35. Using the power line for 7, simplify each into 7^k: (i) 49^3, (ii) 343 × 2401, (iii) 16807 ÷ 49, (iv) 7 ÷ 343, (v) 117649 × (1/343).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) 7^6, (ii) 7^7, (iii) 7^3, (iv) 7^(−2), (v) 7^3', true],
                    ['(i) 7^5, (ii) 7^7, (iii) 7^3, (iv) 7^(−2), (v) 7^3', false],
                    ['(i) 7^6, (ii) 7^6, (iii) 7^3, (iv) 7^2, (v) 7^3', false],
                    ['(i) 7^6, (ii) 7^7, (iii) 7^2, (iv) 7^(−2), (v) 7^4', false],
                ],
                'solution' => "Step 1: (i) (7^2)^3 = 7^6.\nStep 2: (ii) 7^3 × 7^4 = 7^7.\nStep 3: (iii) 7^5 ÷ 7^2 = 7^3.\nStep 4: (iv) 7^1 ÷ 7^3 = 7^(−2).\nStep 5: (v) 7^6 × 7^(−3) = 7^3.\nAnswer: (i) 7^6, (ii) 7^7, (iii) 7^3, (iv) 7^(−2), (v) 7^3",
            ],

            // Section E: 3 Case Study Questions (4 marks each)
            [
                'name' => '[Board S5] Q36. Case Study — Historical Indian Scales: Compare Mahaviracharya’s largest term (10^23), Lalitavistara’s tallakshana (10^53), Amalasiddhi’s dasha-ananta (10^96), and Kāccāyana’s asaṅkhyeya (10^140). What is the ratio of dasha-ananta to Mahaviracharya’s largest term?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['10^73', true],
                    ['10^119', false],
                    ['10^43', false],
                    ['10^44', false],
                ],
                'solution' => "Step 1: Ratio = 10^96 ÷ 10^23.\nStep 2: Subtract exponents: 96 − 23 = 73.\nStep 3: Ratio = 10^73.\nAnswer: 10^73",
            ],
            [
                'name' => '[Board S5] Q37. Case Study — Earth’s Ants & Trees: Scientists estimate 2 × 10^16 ants and 3 × 10^12 trees on Earth. If there are 8 × 10^9 humans, compare the number of ants per human with the number of trees per human.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['2.5 × 10^6 ants/human vs 3.75 × 10^2 trees/human', true],
                    ['2.5 × 10^5 ants/human vs 3.75 × 10^3 trees/human', false],
                    ['4 × 10^6 ants/human vs 3.75 × 10^2 trees/human', false],
                    ['2.5 × 10^6 ants/human vs 3.75 × 10^4 trees/human', false],
                ],
                'solution' => "Step 1: Ants per human = (2 × 10^16) ÷ (8 × 10^9) = 2.5 × 10^6.\nStep 2: Trees per human = (3 × 10^12) ÷ (8 × 10^9) = 0.375 × 10^3 = 3.75 × 10^2 (375 trees/human).\nAnswer: 2.5 × 10^6 ants/human vs 3.75 × 10^2 trees/human",
            ],
            [
                'name' => '[Board S5] Q38. Case Study — Lifetime Eating Time & Million Seconds: A person spends 1 hour (3600 s) eating per day for 70 years (365 days/year). Express this total time in seconds in standard form, and find how many 10^6-second intervals it contains.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['9.198 × 10^7 seconds; 91.98 intervals of 10^6 s', true],
                    ['9.198 × 10^6 seconds; 9.198 intervals of 10^6 s', false],
                    ['9.198 × 10^7 seconds; 919.8 intervals of 10^6 s', false],
                    ['9.198 × 10^8 seconds; 919.8 intervals of 10^6 s', false],
                ],
                'solution' => "Step 1: Total seconds = 3600 × 365 × 70 = 91,980,000 = 9.198 × 10^7 s.\nStep 2: Divide by 10^6: (9.198 × 10^7) ÷ 10^6 = 91.98 intervals.\nAnswer: 9.198 × 10^7 seconds; 91.98 intervals of 10^6 s",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Power Play, Board Set-5',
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
