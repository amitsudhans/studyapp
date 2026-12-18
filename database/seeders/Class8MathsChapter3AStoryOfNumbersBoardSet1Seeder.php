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

class Class8MathsChapter3AStoryOfNumbersBoardSet1Seeder extends Seeder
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
            ['name' => 'Chapter 3: A Story of Numbers', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => '[Board S1] Q1. Which ancient Indian manuscript contains the earliest known written instance of ten digits including 0 (notated as a dot)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Bakhshali manuscript (c. 3rd century CE)', true],
                    ['Yajurveda Samhita', false],
                    ['Brāhmasphuṭasiddhānta', false],
                    ['Āryabhaṭīya', false],
                ],
                'solution' => "Step 1: The Bakhshali manuscript (c. 3rd century CE) is the oldest known written evidence of numbers using ten digits with 0 shown as a dot.\nStep 2: Yajurveda Samhita had oral names, while Aryabhata (499 CE) and Brahmagupta (628 CE) came later.\nAnswer: Bakhshali manuscript (c. 3rd century CE)",
            ],
            [
                'name' => '[Board S1] Q2. Who was the Persian mathematician after whom the word "algorithm" is named and who wrote On the Calculation with Hindu Numerals (c. 825)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Al-Khwārizmī', true],
                    ['Al-Kindi', false],
                    ['Fibonacci', false],
                    ['Pierre-Simon Laplace', false],
                ],
                'solution' => "Step 1: Al-Khwārizmī popularised Indian numerals in the Arab world through On the Calculation with Hindu Numerals (c. 825).\nStep 2: The word 'algorithm' is derived from his name.\nAnswer: Al-Khwārizmī",
            ],
            [
                'name' => '[Board S1] Q3. Associating each cow in a herd with a unique stick so that no two cows share a stick is called:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['One-to-one mapping', true],
                    ['Place value notation', false],
                    ['Sexagesimal grouping', false],
                    ['Additive landmarking', false],
                ],
                'solution' => "Step 1: Pairing each object in one collection with a distinct object in another collection is called a one-to-one mapping.\nAnswer: One-to-one mapping",
            ],
            [
                'name' => '[Board S1] Q4. What are the symbols occurring in a written number system called?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Numerals', true],
                    ['Landmarks', false],
                    ['Placeholders', false],
                    ['Algorithms', false],
                ],
                'solution' => "Step 1: By definition, the written symbols representing numbers in a number system are called numerals.\nAnswer: Numerals",
            ],
            [
                'name' => '[Board S1] Q5. Which tally bone, discovered in South Africa with 29 notches and dated to around 44,000 years ago, is considered one of the oldest mathematical artefacts?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Lebombo bone', true],
                    ['Ishango bone', false],
                    ['Mesopotamian tablet', false],
                    ['Bakhshali bone', false],
                ],
                'solution' => "Step 1: The Lebombo bone (South Africa) has 29 notches and is ~44,000 years old.\nStep 2: The Ishango bone (DR Congo) is younger (20,000–35,000 years old).\nAnswer: Lebombo bone",
            ],
            [
                'name' => '[Board S1] Q6. In the Gumulgal number system of Australia (urapon = 1, ukasar = 2), how is the number 5 represented?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['ukasar-ukasar-urapon', true],
                    ['ukasar-ukasar-ukasar', false],
                    ['ukasar-urapon', false],
                    ['ras', false],
                ],
                'solution' => "Step 1: Gumulgal numbers count in 2s.\nStep 2: 5 = 2 + 2 + 1 = ukasar-ukasar-urapon.\nAnswer: ukasar-ukasar-urapon",
            ],
            [
                'name' => '[Board S1] Q7. Most humans find it difficult to immediately count a group of objects in a single glance when the group has:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5 or more objects', true],
                    ['2 or more objects', false],
                    ['100 or more objects', false],
                    ['Only 1 object', false],
                ],
                'solution' => "Step 1: Human subitising (instant perception) limit is around 4 objects; 5 or more objects usually require counting or grouping.\nAnswer: 5 or more objects",
            ],
            [
                'name' => '[Board S1] Q8. What is the Roman numeral for 1222?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['MCCXXII', true],
                    ['MDCCXXII', false],
                    ['MCCXII', false],
                    ['CMXXII', false],
                ],
                'solution' => "Step 1: Break 1222 into landmark numbers: 1000 + 100 + 100 + 10 + 10 + 1 + 1.\nStep 2: Replace with Roman symbols: M + CC + XX + II = MCCXXII.\nAnswer: MCCXXII",
            ],
            [
                'name' => '[Board S1] Q9. In Roman numerals, what is the product V × L?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['CCL', true],
                    ['CCCL', false],
                    ['MMD', false],
                    ['LXIII', false],
                ],
                'solution' => "Step 1: V = 5 and L = 50.\nStep 2: 5 × 50 = 250 = 100 + 100 + 50 = CCL.\nAnswer: CCL",
            ],
            [
                'name' => '[Board S1] Q10. The Egyptian number system (c. 3000 BCE) is a:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Base-10 system without place value', true],
                    ['Base-60 place value system', false],
                    ['Base-5 system', false],
                    ['Base-20 place value system', false],
                ],
                'solution' => "Step 1: Egyptian landmark numbers are powers of 10 (1, 10, 100, ..., 10^7), making it a base-10 system.\nStep 2: It repeats symbols additively rather than using positions (place value).\nAnswer: Base-10 system without place value",
            ],
            [
                'name' => '[Board S1] Q11. What are the landmark numbers of a base-7 number system?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1, 7, 49, 343, ...', true],
                    ['1, 5, 25, 125, ...', false],
                    ['7, 14, 21, 28, ...', false],
                    ['1, 10, 70, 700, ...', false],
                ],
                'solution' => "Step 1: In a base-n system, landmark numbers are powers of n starting from n^0 = 1.\nStep 2: For n = 7: 7^0 = 1, 7^1 = 7, 7^2 = 49, 7^3 = 343, ...\nAnswer: 1, 7, 49, 343, ...",
            ],
            [
                'name' => '[Board S1] Q12. In the base-5 system (without a symbol for 0) using symbols for 1, 5, 25, 125, 625, which number cannot be represented?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0', true],
                    ['50', false],
                    ['137', false],
                    ['651', false],
                ],
                'solution' => "Step 1: Any positive integer can be formed by summing powers of 5.\nStep 2: Zero (0) cannot be represented because there is no symbol for it.\nAnswer: 0",
            ],
            [
                'name' => '[Board S1] Q13. The Mesopotamian (Babylonian) number system in its later form used which base?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Base-60 (sexagesimal)', true],
                    ['Base-10 (decimal)', false],
                    ['Base-20 (vigesimal)', false],
                    ['Base-2 (binary)', false],
                ],
                'solution' => "Step 1: The Mesopotamian system became a base-60 (sexagesimal) system, whose influence survives in 1 hour = 60 minutes and 1 minute = 60 seconds.\nAnswer: Base-60 (sexagesimal)",
            ],
            [
                'name' => '[Board S1] Q14. What were the first three landmark numbers of the Mayan number system?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1, 20, 360', true],
                    ['1, 20, 400', false],
                    ['1, 10, 100', false],
                    ['1, 60, 3600', false],
                ],
                'solution' => "Step 1: Mayan landmark numbers were 1, 20, 20 × 18 = 360, 20^2 × 18 = 7200, ...\nStep 2: Because the third landmark was 360 instead of 400, it was 'almost' a base-20 system.\nAnswer: 1, 20, 360",
            ],
            [
                'name' => '[Board S1] Q15. In the Chinese rod-numeral system, why did they alternate between Zong (vertical) and Heng (horizontal) symbols?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['To distinguish adjacent place values and avoid ambiguity', true],
                    ['To represent negative numbers', false],
                    ['Because they used base-60', false],
                    ['To avoid using the number 5', false],
                ],
                'solution' => "Step 1: Alternating between vertical (Zong) and horizontal (Heng) rods clearly separates adjacent powers of 10.\nStep 2: Without alternation, e.g. 41 in Zong-only could be misread as 23, 32, or 122.\nAnswer: To distinguish adjacent place values and avoid ambiguity",
            ],
            [
                'name' => '[Board S1] Q16. Who codified the arithmetic rules for 0 as a number (along with negative numbers) in Brāhmasphuṭasiddhānta (628 CE)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Brahmagupta', true],
                    ['Aryabhata', false],
                    ['Al-Khwārizmī', false],
                    ['Fibonacci', false],
                ],
                'solution' => "Step 1: Brahmagupta codified 0 as a number on par with other numbers and gave rules for +, −, ×, ÷ in Brāhmasphuṭasiddhānta (628 CE).\nAnswer: Brahmagupta",
            ],
            [
                'name' => '[Board S1] Q17. What is the base-8 representation of the base-10 number 25?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['31', true],
                    ['100', false],
                    ['25', false],
                    ['11001', false],
                ],
                'solution' => "Step 1: Divide 25 by 8: 25 = 3 × 8^1 + 1 × 8^0.\nStep 2: Read the coefficients from left to right: 31 in base-8.\nAnswer: 31",
            ],
            [
                'name' => '[Board S1] Q18. What is the base-2 (binary) representation of the base-10 number 25?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['11001', true],
                    ['10011', false],
                    ['11101', false],
                    ['10101', false],
                ],
                'solution' => "Step 1: Write 25 as a sum of powers of 2: 25 = 16 + 8 + 1 = 1×2^4 + 1×2^3 + 0×2^2 + 0×2^1 + 1×2^0.\nStep 2: Reading the coefficients gives 11001.\nAnswer: 11001",
            ],
            [
                'name' => '[Board S1] Q19. Assertion (A): The Hindu number system avoids ambiguity when reading or writing any number. Reason (R): It is a base-10 place value system that uses 0 as a positional digit and uses a single digit in each position.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', true],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is true but Reason (R) is false.', false],
                    ['Assertion (A) is false but Reason (R) is true.', false],
                ],
                'solution' => "Step 1: Unlike Mesopotamian or Chinese rod systems that left blank spaces, the Hindu system uses 0 in empty places and one digit (0–9) per place.\nStep 2: This eliminates ambiguity, so both A and R are true and R explains A.\nAnswer: Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).",
            ],
            [
                'name' => '[Board S1] Q20. Assertion (A): Multiplication is easy in Roman numerals without converting to Hindu numerals. Reason (R): Roman landmark numbers (I, V, X, L, C, D, M) are all powers of a single base.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', false],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is false and Reason (R) is false.', true],
                    ['Assertion (A) is false but Reason (R) is true.', false],
                ],
                'solution' => "Step 1: Roman multiplication is cumbersome (requiring memorised products or an abacus), so Assertion (A) is false.\nStep 2: Roman landmarks alternate ×5 and ×2 (1, 5, 10, 50, 100, 500, 1000) rather than being powers of a single base, so Reason (R) is also false.\nAnswer: Assertion (A) is false and Reason (R) is false.",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S1] Q21. Write 2999 and 715 in Roman numerals.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['MMCMXCIX and DCCXV', true],
                    ['MMMCMXCIX and DCCXV', false],
                    ['MMCMXCIX and DCXV', false],
                    ['MMIM and DCCXV', false],
                ],
                'solution' => "Step 1: 2999 = 2000 (MM) + 900 (CM) + 90 (XC) + 9 (IX) = MMCMXCIX.\nStep 2: 715 = 500 (D) + 200 (CC) + 10 (X) + 5 (V) = DCCXV.\nAnswer: MMCMXCIX and DCCXV",
            ],
            [
                'name' => '[Board S1] Q22. Convert the base-10 number 25 into (a) base-8 and (b) base-5.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 31 (base-8), (b) 100 (base-5)', true],
                    ['(a) 13 (base-8), (b) 100 (base-5)', false],
                    ['(a) 31 (base-8), (b) 50 (base-5)', false],
                    ['(a) 25 (base-8), (b) 100 (base-5)', false],
                ],
                'solution' => "Step 1: In base-8, 25 = 3 × 8^1 + 1 × 8^0 -> 31.\nStep 2: In base-5, 25 = 1 × 5^2 + 0 × 5^1 + 0 × 5^0 -> 100.\nAnswer: (a) 31 (base-8), (b) 100 (base-5)",
            ],
            [
                'name' => '[Board S1] Q23. In the Mesopotamian base-60 system, write the groupings (coefficients of powers of 60) for (i) 63 and (ii) 200.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(i) 1×60 + 3, (ii) 3×60 + 20', true],
                    ['(i) 3×60 + 1, (ii) 2×60 + 80', false],
                    ['(i) 1×60 + 3, (ii) 4×60 − 40', false],
                    ['(i) 1×60 + 6, (ii) 3×60 + 10', false],
                ],
                'solution' => "Step 1: Divide 63 by 60: quotient = 1, remainder = 3 -> 63 = 1 × 60 + 3.\nStep 2: Divide 200 by 60: quotient = 3, remainder = 20 -> 200 = 3 × 60 + 20.\nAnswer: (i) 1×60 + 3, (ii) 3×60 + 20",
            ],
            [
                'name' => '[Board S1] Q24. Evaluate the Mayan numeral that has 4 dots in the 360s place, 2 bars and 1 dot in the 20s place, and a seashell in the 1s place.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['1660', true],
                    ['1820', false],
                    ['1440', false],
                    ['1670', false],
                ],
                'solution' => "Step 1: 360s place = 4 dots = 4; 20s place = 2(5) + 1 = 11; 1s place = seashell = 0.\nStep 2: Value = 4 × 360 + 11 × 20 + 0 × 1 = 1440 + 220 + 0 = 1660.\nAnswer: 1660",
            ],
            [
                'name' => '[Board S1] Q25. Can an Egyptian numeral representation have any symbol occurring 10 or more times? Explain briefly.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['No, because 10 of any landmark symbol regroup into 1 of the next landmark symbol.', true],
                    ['Yes, because there is no symbol for 10^8.', false],
                    ['Yes, up to 59 times is allowed.', false],
                    ['No, because symbols can appear at most 5 times.', false],
                ],
                'solution' => "Step 1: Each Egyptian landmark number is 10 times the previous one.\nStep 2: Whenever a symbol reaches 10 occurrences, it is replaced by 1 symbol of the next higher power of 10 (up to 10^7).\nAnswer: No, because 10 of any landmark symbol regroup into 1 of the next landmark symbol.",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S1] Q26. Add the Roman numerals CCXXXII + CCCCXIII without converting to Hindu numerals, and write the final Roman numeral.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['DCXLV', true],
                    ['DCXVL', false],
                    ['DCLXV', false],
                    ['CCCCCCXXXXV', false],
                ],
                'solution' => "Step 1: Collect symbols: 6 Cs, 4 Xs, 5 Is.\nStep 2: Group 5 Cs = D (leaving 1 C -> DC).\nStep 3: 4 Xs = XL, and 5 Is = V.\nStep 4: Combine: DC + XL + V = DCXLV (645).\nAnswer: DCXLV",
            ],
            [
                'name' => '[Board S1] Q27. In the Gumulgal extension (urapon = 1, ukasar = 2), evaluate: (i) (ukasar-ukasar-ukasar-ukasar-urapon) − (ukasar-ukasar-ukasar) and (ii) (8×ukasar) ÷ (ukasar-ukasar).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) ukasar-urapon, (ii) ukasar-ukasar', true],
                    ['(i) ukasar-ukasar, (ii) ukasar-urapon', false],
                    ['(i) ukasar-ukasar-urapon, (ii) ukasar', false],
                    ['(i) urapon, (ii) ukasar-ukasar', false],
                ],
                'solution' => "Step 1: (i) Cancel 3 ukasars from 4 ukasars and 1 urapon -> 1 ukasar and 1 urapon = ukasar-urapon (9 − 6 = 3).\nStep 2: (ii) 8 ukasars (16) divided into groups of 2 ukasars (4) gives 4 = 2 ukasars = ukasar-ukasar.\nAnswer: (i) ukasar-urapon, (ii) ukasar-ukasar",
            ],
            [
                'name' => '[Board S1] Q28. Express the numbers 77 and 361 in the Mayan number system by stating the value in each vertical position (from top to bottom).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['77: (3 in 20s, 17 in 1s); 361: (1 in 360s, 0 in 20s, 1 in 1s)', true],
                    ['77: (4 in 20s, 3 in 1s); 361: (1 in 360s, 1 in 1s)', false],
                    ['77: (3 in 20s, 17 in 1s); 361: (18 in 20s, 1 in 1s)', false],
                    ['77: (17 in 20s, 3 in 1s); 361: (1 in 360s, 0 in 20s, 1 in 1s)', false],
                ],
                'solution' => "Step 1: 77 = 3 × 20 + 17 × 1 -> 20s place has 3 (3 dots), 1s place has 17 (3 bars + 2 dots).\nStep 2: 361 = 1 × 360 + 0 × 20 + 1 × 1 -> 360s place has 1 (dot), 20s place has 0 (seashell), 1s place has 1 (dot).\nAnswer: 77: (3 in 20s, 17 in 1s); 361: (1 in 360s, 0 in 20s, 1 in 1s)",
            ],
            [
                'name' => '[Board S1] Q29. Decompose the following numbers into Egyptian landmark groups (powers of 10): (a) 10,458 and (b) 70,707.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 1×10^4 + 4×10^2 + 5×10 + 8×1; (b) 7×10^4 + 7×10^2 + 7×1', true],
                    ['(a) 1×10^5 + 4×10^2 + 5×10 + 8×1; (b) 7×10^4 + 7×10^3 + 7×1', false],
                    ['(a) 10×10^3 + 4×10^2 + 58×1; (b) 7×10^4 + 7×10^2 + 7×10', false],
                    ['(a) 1×10^4 + 4×10^3 + 5×10 + 8×1; (b) 7×10^3 + 7×10^2 + 7×1', false],
                ],
                'solution' => "Step 1: 10,458 = 10,000 + 400 + 50 + 8 = 1×10^4 + 4×10^2 + 5×10 + 8×1.\nStep 2: 70,707 = 70,000 + 700 + 7 = 7×10^4 + 7×10^2 + 7×1.\nAnswer: (a) 1×10^4 + 4×10^2 + 5×10 + 8×1; (b) 7×10^4 + 7×10^2 + 7×1",
            ],
            [
                'name' => '[Board S1] Q30. Write 137 and 293 in the base-5 system (using landmark values 125, 25, 5, 1).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['137 = 1×125 + 2×5 + 2×1; 293 = 2×125 + 1×25 + 3×5 + 3×1', true],
                    ['137 = 1×125 + 1×25 + 2×1; 293 = 2×125 + 2×25 + 3×1', false],
                    ['137 = 5×25 + 2×5 + 2×1; 293 = 2×125 + 1×25 + 4×5', false],
                    ['137 = 1×125 + 2×5 + 2×1; 293 = 2×125 + 1×25 + 2×5 + 8×1', false],
                ],
                'solution' => "Step 1: 137 − 125 = 12; 12 = 2×5 + 2×1 -> 137 = 1×125 + 2×5 + 2×1.\nStep 2: 293 − 2×125 = 43; 43 − 25 = 18; 18 = 3×5 + 3×1 -> 293 = 2×125 + 1×25 + 3×5 + 3×1.\nAnswer: 137 = 1×125 + 2×5 + 2×1; 293 = 2×125 + 1×25 + 3×5 + 3×1",
            ],
            [
                'name' => '[Board S1] Q31. Why is the Mesopotamian place value system not considered a fully developed place value system? Explain with an example.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Blank spaces for missing powers of 60 and lack of a trailing zero made numbers like 1, 60, and 3600 look identical.', true],
                    ['It had too many symbols (60 distinct digits) that could not fit on tablets.', false],
                    ['It used base-10 instead of base-60.', false],
                    ['It could not represent numbers larger than 59.', false],
                ],
                'solution' => "Step 1: Initially, Mesopotamians left a blank space for an absent power of 60, and inconsistent spacing caused reading ambiguities (e.g., 12, 602, 36002).\nStep 2: Even after introducing a middle placeholder symbol, they did not use it at the end, so 1, 60, and 3600 still looked identical.\nAnswer: Blank spaces for missing powers of 60 and lack of a trailing zero made numbers like 1, 60, and 3600 look identical.",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S1] Q32. Trace the five major evolutionary stages in number representation summarised in Chapter 3, from counting in groups of a single number to the Hindu number system.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(1) Groups of one size; (2) Landmark numbers; (3) Powers of a base as landmarks; (4) Place value positions; (5) Zero as digit and number.', true],
                    ['(1) Zero as digit; (2) Place value; (3) Roman numerals; (4) Tally marks; (5) Base-60.', false],
                    ['(1) Roman numerals; (2) Body counting; (3) Mayan calendar; (4) Base-5; (5) Sticks.', false],
                    ['(1) Groups of 10; (2) Sticks; (3) Abacus; (4) Letters a–z; (5) Binary.', false],
                ],
                'solution' => "Step 1: Stage 1 — Counting in groups of a single number (e.g., Gumulgal counting in 2s: ukasar-ukasar-urapon).\nStep 2: Stage 2 — Grouping using landmark numbers (e.g., Roman I, V, X, L, C, D, M).\nStep 3: Stage 3 — Choosing powers of a fixed base as landmark numbers (e.g., Egyptian base-10: 1, 10, 10^2, ...).\nStep 4: Stage 4 — Using positions to denote landmark numbers (place value system, e.g., Mesopotamian, Mayan, Chinese, Indian).\nStep 5: Stage 5 — Using 0 both as a positional digit and as a number in its own right (Hindu number system).\nAnswer: (1) Groups of one size; (2) Landmark numbers; (3) Powers of a base as landmarks; (4) Place value positions; (5) Zero as digit and number.",
            ],
            [
                'name' => '[Board S1] Q33. Compare the Hindu number system and the Roman numeral system on three key features: (i) place value vs fixed value, (ii) concept of zero, and (iii) ease of arithmetic calculation.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Hindu: place value, has 0 as digit & number, easy +,−,×,÷; Roman: fixed symbol values, no 0, arithmetic is difficult.', true],
                    ['Hindu: fixed values, no 0; Roman: place value, has 0, easy multiplication.', false],
                    ['Both systems use place value and zero equally well.', false],
                    ['Hindu: base-60; Roman: base-10 with 0.', false],
                ],
                'solution' => "Step 1: Place value — Hindu numerals depend on position (base-10), whereas Roman symbols (I, V, X, L, C, D, M) have fixed values.\nStep 2: Zero — Hindu system has 0 as both placeholder and number; Roman system has no symbol for 0.\nStep 3: Calculations — +, −, ×, ÷ are systematic and easy in the Hindu system, but cumbersome in Roman numerals (requiring an abacus for larger operations).\nAnswer: Hindu: place value, has 0 as digit & number, easy +,−,×,÷; Roman: fixed symbol values, no 0, arithmetic is difficult.",
            ],
            [
                'name' => '[Board S1] Q34. Explain how the 11th-century decimal abacus worked, and illustrate how 3426 was represented on its horizontal lines (1, 10, 100, 1000).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Lines represent 1, 10, 100, 1000; 3 on 1000, 4 on 100, 2 on 10, and 1 above + 1 on the 1s line (5+1=6).', true],
                    ['Lines represent 1, 5, 25, 125; 6 counters on 1000s line.', false],
                    ['Each counter above a line equals 10, so 3426 puts 34 counters on 100.', false],
                    ['Abacus only worked for Roman subtraction, not decimal grouping.', false],
                ],
                'solution' => "Step 1: The board has horizontal lines for powers of 10: 1, 10, 100, 1000, etc.\nStep 2: Counters on a line count occurrences of that power of 10, while a counter placed just above a line contributes 5.\nStep 3: For 3426 = 3×1000 + 4×100 + 2×10 + 6×1: place 3 counters on 1000, 4 on 100, 2 on 10, and 1 counter above the 1s line (5) plus 1 counter on the 1s line (1) to make 6.\nAnswer: Lines represent 1, 10, 100, 1000; 3 on 1000, 4 on 100, 2 on 10, and 1 above + 1 on the 1s line (5+1=6).",
            ],
            [
                'name' => '[Board S1] Q35. Convert the following into the requested systems: (a) 132 and 3605 into Mesopotamian base-60 groupings; (b) 100 and 721 into Mayan vertical place-value positions.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['132 = 2×60+12; 3605 = 1×3600+5; 100 = 5×20+0×1; 721 = 2×360+0×20+1×1', true],
                    ['132 = 2×60+12; 3605 = 60×60+5; 100 = 5×20+1×1; 721 = 2×360+1×20+0×1', false],
                    ['132 = 1×60+72; 3605 = 1×3600+5; 100 = 4×20+20×1; 721 = 1×360+361×1', false],
                    ['132 = 2×60+12; 3605 = 1×3600+0×60+5; 100 = 1×360; 721 = 2×400+1', false],
                ],
                'solution' => "Step 1: 132 = 2 × 60 + 12 (two 60s and twelve 1s).\nStep 2: 3605 = 1 × 3600 + 5 (one 60^2, blank for 60s, five 1s).\nStep 3: Mayan 100 = 5 × 20 + 0 × 1 (bar for 5 in 20s, seashell for 0 in 1s).\nStep 4: Mayan 721 = 2 × 360 + 0 × 20 + 1 × 1 (2 dots in 360s, seashell in 20s, 1 dot in 1s).\nAnswer: 132 = 2×60+12; 3605 = 1×3600+5; 100 = 5×20+0×1; 721 = 2×360+0×20+1×1",
            ],

            // Section E: 3 Case Study Questions (4 marks each)
            [
                'name' => '[Board S1] Q36. Case Study — Journey of the Indian Numerals: The Indian decimal system travelled to the Arab world (~800 CE) and then to Europe (~1100 CE), where Fibonacci (1200 CE) promoted it before Europe adopted it by the 17th century. Why are these numerals still sometimes called "Arabic numerals" in Europe, and what are the more accurate modern terms?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Europeans learned them from the Arab world; accurate modern terms are Hindu numerals, Indian numerals, or Hindu-Arabic numerals.', true],
                    ['They were invented in Arabia in 1200 CE; accurate term is Roman-Arabic numerals.', false],
                    ['Fibonacci invented them in Italy; accurate term is European numerals.', false],
                    ['Mesopotamians named them Arabic numerals in 3000 BCE.', false],
                ],
                'solution' => "Step 1: European scholars received the system via Arab scholars (like Al-Khwārizmī and Al-Kindi, who themselves called them 'Hindu numerals'), so Europeans named them 'Arabic numerals'.\nStep 2: Today, textbooks increasingly use 'Hindu numerals', 'Indian numerals', or 'Hindu-Arabic numerals' to reflect their Indian origin.\nAnswer: Europeans learned them from the Arab world; accurate modern terms are Hindu numerals, Indian numerals, or Hindu-Arabic numerals.",
            ],
            [
                'name' => '[Board S1] Q37. Case Study — Chinese Rod Numerals: In the Chinese decimal rod system, Zongs represent 10^0, 10^2, 10^4... and Hengs represent 10^1, 10^3, 10^5... Read the rod numeral: 2(Heng), 6(Zong), 3(Heng), 4(Zong), and explain why 41 in Zong-only rods could be misread.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['2634; Zong-only 41 (|||| |) without clear spacing could be misread as 23, 32, or 122.', true],
                    ['4362; Zong-only 41 could be misread as 14 only.', false],
                    ['2634; Zong-only 41 cannot be misread at all.', false],
                    ['2643; Heng-only 41 equals 5.', false],
                ],
                'solution' => "Step 1: Evaluate positions: 2×10^3 + 6×10^2 + 3×10 + 4×1 = 2634.\nStep 2: If only vertical Zong strokes were used for 41 (|||| |) without wide spacing, the 5 vertical strokes could be grouped as 2+3 (23), 3+2 (32), or 1+2+2 (122).\nAnswer: 2634; Zong-only 41 (|||| |) without clear spacing could be misread as 23, 32, or 122.",
            ],
            [
                'name' => '[Board S1] Q38. Case Study — Gumulgal Counting in Twos: Three geographically separated groups—Gumulgal (Australia), Bakairi (South America), and Bushmen (South Africa)—all counted in 2s. Using the Gumulgal system (urapon = 1, ukasar = 2), what is (ukasar-ukasar-ukasar-ukasar-urapon) × (ukasar-ukasar)?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['ukasar repeated 18 times (value 36)', true],
                    ['ukasar repeated 13 times (value 26)', false],
                    ['ukasar repeated 9 times (value 18)', false],
                    ['ukasar repeated 8 times and urapon (value 17)', false],
                ],
                'solution' => "Step 1: ukasar-ukasar-ukasar-ukasar-urapon = 2 + 2 + 2 + 2 + 1 = 9.\nStep 2: ukasar-ukasar = 2 + 2 = 4.\nStep 3: 9 × 4 = 36, which is 18 twos = ukasar repeated 18 times.\nAnswer: ukasar repeated 18 times (value 36)",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'A Story of Numbers, Board Set-1',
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
