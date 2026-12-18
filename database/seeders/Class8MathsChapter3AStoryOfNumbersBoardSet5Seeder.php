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

class Class8MathsChapter3AStoryOfNumbersBoardSet5Seeder extends Seeder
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
                'name' => '[Board S5] Q1. In the Yajurveda Samhita, what were the oral names for 1, 10, 100, and 1000?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['eka, dasha, shata, sahasra', true],
                    ['urapon, ukasar, ras, eka', false],
                    ['zong, heng, dasha, shata', false],
                    ['eka, āyuta, shata, dasha', false],
                ],
                'solution' => "Step 1: Ancient Indian texts listed powers of 10: eka (1), dasha (10), shata (100), sahasra (1000), āyuta (10,000), up to 10^12 and beyond.\nAnswer: eka, dasha, shata, sahasra",
            ],
            [
                'name' => '[Board S5] Q2. Around which year was the Indian number system transmitted to the Arab world?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['800 CE', true],
                    ['1500 CE', false],
                    ['200 BCE', false],
                    ['1700 CE', false],
                ],
                'solution' => "Step 1: The Indian number system was transmitted to the Arab world around 800 CE, and then to Europe around 1100 CE.\nAnswer: 800 CE",
            ],
            [
                'name' => '[Board S5] Q3. In the Bakhshali manuscript (c. 3rd century CE), how was the digit 0 notated?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['As a dot', true],
                    ['As a seashell', false],
                    ['As a horizontal bar', false],
                    ['As a triangle', false],
                ],
                'solution' => "Step 1: In the Bakhshali manuscript, 0 was written as a dot (bindu).\nAnswer: As a dot",
            ],
            [
                'name' => '[Board S5] Q4. What is a standard sequence of objects, names, or written symbols with a fixed order used for counting called?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A number system', true],
                    ['A ring', false],
                    ['A placeholder', false],
                    ['A tally bone', false],
                ],
                'solution' => "Step 1: Counting works by making a one-to-one mapping with a standard ordered sequence called a number system.\nAnswer: A number system",
            ],
            [
                'name' => '[Board S5] Q5. In the Bushmen (South Africa) number system (1 = xa, 2 = t’oa), how is 6 written?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['t’oa-t’oa-t’oa', true],
                    ['t’oa-t’oa-t’a', false],
                    ['ukasar-ukasar-ukasar', false],
                    ['ahage ahage ahage', false],
                ],
                'solution' => "Step 1: From p. 56: Bushmen counted in 2s, so 6 = 2 + 2 + 2 = t'oa-t'oa-t'oa.\nAnswer: t’oa-t’oa-t’oa",
            ],
            [
                'name' => '[Board S5] Q6. Which Roman numeral represents 715?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['DCCXV', true],
                    ['DCXV', false],
                    ['DCCV', false],
                    ['MCCXV', false],
                ],
                'solution' => "Step 1: 715 = 500 (D) + 200 (CC) + 10 (X) + 5 (V) = DCCXV.\nAnswer: DCCXV",
            ],
            [
                'name' => '[Board S5] Q7. What is the Roman numeral product VII × IX?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['LXIII', true],
                    ['XLIII', false],
                    ['LXXIII', false],
                    ['CCL', false],
                ],
                'solution' => "Step 1: VII = 7 and IX = 9.\nStep 2: 7 × 9 = 63 = 50 (L) + 10 (X) + 3 (III) = LXIII.\nAnswer: LXIII",
            ],
            [
                'name' => '[Board S5] Q8. On the 11th-century decimal abacus, how is the number 3426 represented on the 1s line (which needs 6 ones)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 counter above the 1s line (value 5) and 1 counter on the 1s line (value 1)', true],
                    ['6 counters above the 1s line', false],
                    ['1 counter on the 10s line', false],
                    ['2 counters above the 1s line', false],
                ],
                'solution' => "Step 1: A counter above a line equals 5, and a counter on the line equals 1.\nStep 2: 5 + 1 = 6 ones.\nAnswer: 1 counter above the 1s line (value 5) and 1 counter on the 1s line (value 1)",
            ],
            [
                'name' => '[Board S5] Q9. Which Egyptian symbol represents 10^3 (1000)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Lotus flower', true],
                    ['Coil of rope', false],
                    ['Heel bone', false],
                    ['Pointing finger', false],
                ],
                'solution' => "Step 1: Egyptian symbols: 1 = stroke, 10 = heel bone, 100 = coil of rope, 1000 = lotus flower, 10,000 = finger.\nAnswer: Lotus flower",
            ],
            [
                'name' => '[Board S5] Q10. What are the landmark numbers of a base-5 system?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1, 5, 25, 125, 625, ...', true],
                    ['1, 5, 10, 15, 20, ...', false],
                    ['5, 25, 125, 625, ...', false],
                    ['1, 4, 16, 64, ...', false],
                ],
                'solution' => "Step 1: Powers of 5 starting from 5^0 = 1: 1, 5, 25, 125, 625, 3125, ...\nAnswer: 1, 5, 25, 125, 625, ...",
            ],
            [
                'name' => '[Board S5] Q11. In the base-5 system (circle = 125, hexagon = 25, square = 5, triangle = 1), what is 293?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 circles, 1 hexagon, 3 squares, 3 triangles', true],
                    ['2 circles, 2 hexagons, 3 triangles', false],
                    ['1 circle, 6 hexagons, 3 squares, 3 triangles', false],
                    ['2 circles, 1 hexagon, 4 squares', false],
                ],
                'solution' => "Step 1: 293 = 2×125 + 1×25 + 3×5 + 3×1 = 250 + 25 + 15 + 3 = 293.\nAnswer: 2 circles, 1 hexagon, 3 squares, 3 triangles",
            ],
            [
                'name' => '[Board S5] Q12. A number system with a base that uses the position of each symbol to determine its landmark number is called a:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Positional (or place value) number system', true],
                    ['Additive tally system', false],
                    ['Fixed-value Roman system', false],
                    ['Body-part counting system', false],
                ],
                'solution' => "Step 1: Using position to indicate which power of the base a symbol multiplies defines a positional or place value system.\nAnswer: Positional (or place value) number system",
            ],
            [
                'name' => '[Board S5] Q13. In the Mesopotamian system, what is 132 written as a base-60 grouping?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 × 60 + 12', true],
                    ['1 × 60 + 72', false],
                    ['2 × 60 + 22', false],
                    ['3 × 60 − 48', false],
                ],
                'solution' => "Step 1: 132 = 2 × 60 + 12 (two 60s and twelve 1s).\nAnswer: 2 × 60 + 12",
            ],
            [
                'name' => '[Board S5] Q14. In the Mayan system, what is the value of the 4th landmark number (20^2 × 18)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7200', true],
                    ['8000', false],
                    ['360', false],
                    ['144000', false],
                ],
                'solution' => "Step 1: Mayan landmarks: 1, 20, 20×18 = 360, 20^2×18 = 400×18 = 7200.\nAnswer: 7200",
            ],
            [
                'name' => '[Board S5] Q15. In Chinese rod numerals, which places are represented by Hengs (horizontal rods)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Tens, thousands, hundreds of thousands (odd powers of 10)', true],
                    ['Units, hundreds, tens of thousands (even powers of 10)', false],
                    ['Only units and tens', false],
                    ['Powers of 20', false],
                ],
                'solution' => "Step 1: Hengs represent 10^1, 10^3, 10^5, ... (tens, thousands, hundred-thousands).\nAnswer: Tens, thousands, hundreds of thousands (odd powers of 10)",
            ],
            [
                'name' => '[Board S5] Q16. When were Chinese rod numerals developed and used?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['At least by 3rd century AD until 17th century', true],
                    ['3000 BCE to 1000 BCE', false],
                    ['18th century to 20th century', false],
                    ['Only in the 12th century', false],
                ],
                'solution' => "Step 1: As stated on p. 76, Chinese rod numerals developed by at least the 3rd century AD and were used until the 17th century.\nAnswer: At least by 3rd century AD until 17th century",
            ],
            [
                'name' => '[Board S5] Q17. What is the base-10 value of the Mayan numeral with 5 in the 20s place and 0 (seashell) in the 1s place?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['100', true],
                    ['50', false],
                    ['25', false],
                    ['105', false],
                ],
                'solution' => "Step 1: 5 × 20 + 0 × 1 = 100.\nAnswer: 100",
            ],
            [
                'name' => '[Board S5] Q18. What is the base-2 representation of the base-10 number 13?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1101', true],
                    ['1011', false],
                    ['1110', false],
                    ['1001', false],
                ],
                'solution' => "Step 1: 13 = 8 + 4 + 1 = 1×2^3 + 1×2^2 + 0×2^1 + 1×2^0.\nStep 2: In base-2, this is 1101.\nAnswer: 1101",
            ],
            [
                'name' => '[Board S5] Q19. Assertion (A): In the Egyptian system, multiplying any number by 10 simply replaces every landmark symbol with the next higher landmark symbol. Reason (R): Every landmark in a base-10 system is a power of 10, so multiplying by 10 increases each exponent by 1.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', true],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is true but Reason (R) is false.', false],
                    ['Assertion (A) is false but Reason (R) is true.', false],
                ],
                'solution' => "Step 1: By the distributive law, multiplying a sum of powers of 10 by 10 multiplies each term by 10, shifting 10^k to 10^(k+1).\nStep 2: Both A and R are true and R explains A.\nAnswer: Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).",
            ],
            [
                'name' => '[Board S5] Q20. Assertion (A): The Gumulgal, Bakairi, and Bushmen lived near each other and copied each other’s counting-in-twos systems. Reason (R): All three groups used counting in 2s.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', false],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is true but Reason (R) is false.', false],
                    ['Assertion (A) is false but Reason (R) is true.', true],
                ],
                'solution' => "Step 1: Gumulgal (Australia), Bakairi (South America), and Bushmen (South Africa) were separated by oceans with no trace of contact (one theory suggests common ancient ancestors before migration), so Assertion (A) is false.\nStep 2: All three indeed counted in 2s, so Reason (R) is true.\nAnswer: Assertion (A) is false but Reason (R) is true.",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S5] Q21. Write the Roman numerals for 27 and 2999.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['XXVII and MMCMXCIX', true],
                    ['XXVII and MMIC', false],
                    ['XVII and MMCMXCIX', false],
                    ['XXIIV and MMCMXCIX', false],
                ],
                'solution' => "Step 1: 27 = 10 + 10 + 5 + 1 + 1 = XXVII.\nStep 2: 2999 = 2000 + 900 + 90 + 9 = MMCMXCIX.\nAnswer: XXVII and MMCMXCIX",
            ],
            [
                'name' => '[Board S5] Q22. Convert the base-10 number 25 to (a) base-2 and (b) base-8.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 11001 (base-2), (b) 31 (base-8)', true],
                    ['(a) 10011 (base-2), (b) 31 (base-8)', false],
                    ['(a) 11001 (base-2), (b) 13 (base-8)', false],
                    ['(a) 11101 (base-2), (b) 25 (base-8)', false],
                ],
                'solution' => "Step 1: Base-2: 25 = 16 + 8 + 1 -> 11001.\nStep 2: Base-8: 25 = 3 × 8 + 1 -> 31.\nAnswer: (a) 11001 (base-2), (b) 31 (base-8)",
            ],
            [
                'name' => '[Board S5] Q23. Write the Mesopotamian base-60 groupings for 200 and 3605.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['200 = 3×60 + 20; 3605 = 1×3600 + 5', true],
                    ['200 = 2×60 + 80; 3605 = 1×3600 + 5', false],
                    ['200 = 3×60 + 20; 3605 = 60×60 + 5', false],
                    ['200 = 3×60 + 2; 3605 = 1×3600 + 50', false],
                ],
                'solution' => "Step 1: 200 = 3 × 60 + 20.\nStep 2: 3605 = 1 × 60^2 + 5.\nAnswer: 200 = 3×60 + 20; 3605 = 1×3600 + 5",
            ],
            [
                'name' => '[Board S5] Q24. What are the landmark numbers of (a) a base-7 system and (b) a base-4 system?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 1, 7, 49, 343, ...; (b) 1, 4, 16, 64, ...', true],
                    ['(a) 7, 14, 21, ...; (b) 4, 8, 12, ...', false],
                    ['(a) 1, 7, 14, 21, ...; (b) 1, 4, 8, 16, ...', false],
                    ['(a) 1, 5, 25, ...; (b) 1, 2, 4, ...', false],
                ],
                'solution' => "Step 1: Base-7 landmarks are powers of 7: 7^0 = 1, 7^1 = 7, 7^2 = 49, 7^3 = 343, ...\nStep 2: Base-4 landmarks are powers of 4: 4^0 = 1, 4^1 = 4, 4^2 = 16, 4^3 = 64, ...\nAnswer: (a) 1, 7, 49, 343, ...; (b) 1, 4, 16, 64, ...",
            ],
            [
                'name' => '[Board S5] Q25. Name the two ancient tally bones discussed in Chapter 3 and their approximate ages.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Lebombo bone (~44,000 years old) and Ishango bone (20,000–35,000 years old)', true],
                    ['Lebombo bone (~4,000 years old) and Bakhshali bone (~2,000 years old)', false],
                    ['Ishango bone (~44,000 years old) and Mayan bone (~500 years old)', false],
                    ['Mesopotamian bone and Roman bone', false],
                ],
                'solution' => "Step 1: Lebombo bone (South Africa, 29 notches): ~44,000 years old.\nStep 2: Ishango bone (DR Congo): 20,000 to 35,000 years old.\nAnswer: Lebombo bone (~44,000 years old) and Ishango bone (20,000–35,000 years old)",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S5] Q26. Evaluate the Mayan numerals with vertical positions (top to bottom): (i) (3 in 20s, 17 in 1s), (ii) (1 in 360s, 0 in 20s, 1 in 1s), (iii) (4 in 360s, 11 in 20s, 0 in 1s).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) 77, (ii) 361, (iii) 1660', true],
                    ['(i) 77, (ii) 401, (iii) 1660', false],
                    ['(i) 57, (ii) 361, (iii) 1670', false],
                    ['(i) 77, (ii) 361, (iii) 1820', false],
                ],
                'solution' => "Step 1: (i) 3×20 + 17×1 = 77.\nStep 2: (ii) 1×360 + 0×20 + 1×1 = 361.\nStep 3: (iii) 4×360 + 11×20 + 0×1 = 1440 + 220 = 1660.\nAnswer: (i) 77, (ii) 361, (iii) 1660",
            ],
            [
                'name' => '[Board S5] Q27. Add the Egyptian numerals 9608 + 507 and 1080 + 46, giving both final sums.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['10,115 and 1126', true],
                    ['10,105 and 1126', false],
                    ['10,115 and 1026', false],
                    ['9,115 and 1126', false],
                ],
                'solution' => "Step 1: 9608 + 507 = 10,115 (regrouping 15 ones and 11 hundreds and 10 thousands).\nStep 2: 1080 + 46 = 1126 (regrouping 12 tens into 1 hundred + 2 tens).\nAnswer: 10,115 and 1126",
            ],
            [
                'name' => '[Board S5] Q28. In the Gumulgal extension (urapon = 1, ukasar = 2), compute: (i) (4×ukasar+urapon) + (3×ukasar+urapon), (ii) (4×ukasar+urapon) − (3×ukasar), (iii) (8×ukasar) ÷ (2×ukasar).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) 8 ukasars (16), (ii) ukasar-urapon (3), (iii) ukasar-ukasar (4)', true],
                    ['(i) 7 ukasars (14), (ii) ukasar-urapon (3), (iii) ukasar-ukasar (4)', false],
                    ['(i) 8 ukasars (16), (ii) ukasar (2), (iii) ukasar-ukasar (4)', false],
                    ['(i) 8 ukasars (16), (ii) ukasar-urapon (3), (iii) urapon (1)', false],
                ],
                'solution' => "Step 1: (i) 9 + 7 = 16 = 8 ukasars.\nStep 2: (ii) 9 − 6 = 3 = ukasar-urapon.\nStep 3: (iii) 16 ÷ 4 = 4 = ukasar-ukasar.\nAnswer: (i) 8 ukasars (16), (ii) ukasar-urapon (3), (iii) ukasar-ukasar (4)",
            ],
            [
                'name' => '[Board S5] Q29. Write the following numbers in the base-5 system (circle=125, hexagon=25, square=5, triangle=1): 15, 50, 137.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['15 = 3 squares; 50 = 2 hexagons; 137 = 1 circle + 2 squares + 2 triangles', true],
                    ['15 = 1 hexagon; 50 = 2 hexagons; 137 = 1 circle + 2 squares + 2 triangles', false],
                    ['15 = 3 squares; 50 = 10 squares; 137 = 1 circle + 1 hexagon + 2 triangles', false],
                    ['15 = 3 squares; 50 = 2 hexagons; 137 = 5 hexagons + 2 squares + 2 triangles', false],
                ],
                'solution' => "Step 1: 15 = 3 × 5 (3 squares).\nStep 2: 50 = 2 × 25 (2 hexagons).\nStep 3: 137 = 125 + 2×5 + 2×1 (1 circle, 2 squares, 2 triangles).\nAnswer: 15 = 3 squares; 50 = 2 hexagons; 137 = 1 circle + 2 squares + 2 triangles",
            ],
            [
                'name' => '[Board S5] Q30. Explain the two main reasons why the Roman numeral system is less efficient for arithmetic than the Hindu number system.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Roman numerals lack a uniform base/place-value structure and have no symbol for 0, making multiplication and division very difficult.', true],
                    ['Roman numerals use base-60 and have too many zero symbols.', false],
                    ['Roman numerals cannot represent numbers above 20.', false],
                    ['Roman numerals alternate between Zongs and Hengs.', false],
                ],
                'solution' => "Step 1: Roman landmark numbers (1, 5, 10, 50, 100, 500, 1000) are not powers of a single base and do not use place value.\nStep 2: There is no symbol for 0, so standard positional arithmetic algorithms do not work.\nAnswer: Roman numerals lack a uniform base/place-value structure and have no symbol for 0, making multiplication and division very difficult.",
            ],
            [
                'name' => '[Board S5] Q31. Convert the base-10 number 25 into base-8, base-5, and base-2, and verify each conversion.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Base-8: 31 (3×8+1); Base-5: 100 (1×25); Base-2: 11001 (16+8+1)', true],
                    ['Base-8: 31 (3×8+1); Base-5: 50 (5×5); Base-2: 11001 (16+8+1)', false],
                    ['Base-8: 13 (1×8+3); Base-5: 100 (1×25); Base-2: 10011', false],
                    ['Base-8: 31 (3×8+1); Base-5: 100 (1×25); Base-2: 11101', false],
                ],
                'solution' => "Step 1: Base-8: 3×8^1 + 1×8^0 = 24 + 1 = 25 -> 31.\nStep 2: Base-5: 1×5^2 + 0×5^1 + 0×5^0 = 25 -> 100.\nStep 3: Base-2: 1×16 + 1×8 + 0×4 + 0×2 + 1×1 = 25 -> 11001.\nAnswer: Base-8: 31 (3×8+1); Base-5: 100 (1×25); Base-2: 11001 (16+8+1)",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S5] Q32. Write a complete summary of the Indian contributions to our modern number system: (i) oral powers of 10, (ii) Bakhshali manuscript, (iii) Aryabhata, (iv) Brahmagupta, and (v) transmission via Arab scholars and Fibonacci.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Yajurveda Samhita (oral powers of 10); Bakhshali (c.3rd c. CE, 0 as dot); Aryabhata (499 CE); Brahmagupta (628 CE, 0 & negatives form a ring); Al-Khwārizmī/Al-Kindi (~800 CE) -> Fibonacci (~1200 CE).', true],
                    ['Roman numerals came first, then India adopted them in 1700 CE from Fibonacci.', false],
                    ['Bakhshali manuscript was written in Mesopotamia in 3000 BCE.', false],
                    ['Aryabhata invented Roman numerals and Brahmagupta invented Mayan seashells.', false],
                ],
                'solution' => "Step 1: Oral powers of 10 (eka, dasha, shata, sahasra, āyuta...) appear in ancient texts like the Yajurveda Samhita.\nStep 2: The Bakhshali manuscript (c. 3rd century CE) shows the earliest written 10-digit system with 0 as a dot.\nStep 3: Aryabhata (499 CE) used 0 and the 10-symbol system for scientific calculations; Brahmagupta (628 CE) codified arithmetic with 0 and negative numbers (a ring).\nStep 4: Transmitted to the Arab world ~800 CE (Al-Khwārizmī, Al-Kindi) and to Europe ~1100 CE (Fibonacci ~1200 CE).\nAnswer: Yajurveda Samhita (oral powers of 10); Bakhshali (c.3rd c. CE, 0 as dot); Aryabhata (499 CE); Brahmagupta (628 CE, 0 & negatives form a ring); Al-Khwārizmī/Al-Kindi (~800 CE) -> Fibonacci (~1200 CE).",
            ],
            [
                'name' => '[Board S5] Q33. Using the Egyptian system, compute: (a) 10 × 10^5, (b) 10^2 × 10^3, (c) 10^3 × 10^3, (d) 10^4 × 10^6, and (e) 522 × 10.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 10^6, (b) 10^5, (c) 10^6, (d) 10^10, (e) 5220', true],
                    ['(a) 10^5, (b) 10^6, (c) 10^9, (d) 10^24, (e) 522', false],
                    ['(a) 10^6, (b) 10^5, (c) 10^6, (d) 10^10, (e) 52200', false],
                    ['(a) 10^7, (b) 10^5, (c) 10^6, (d) 10^10, (e) 5220', false],
                ],
                'solution' => "Step 1: (a) 10^1 × 10^5 = 10^6.\nStep 2: (b) 10^2 × 10^3 = 10^5.\nStep 3: (c) 10^3 × 10^3 = 10^6.\nStep 4: (d) 10^4 × 10^6 = 10^10.\nStep 5: (e) 522 × 10 = 5220.\nAnswer: (a) 10^6, (b) 10^5, (c) 10^6, (d) 10^10, (e) 5220",
            ],
            [
                'name' => '[Board S5] Q34. Explain the Chinese rod-numeral system: (a) base, (b) difference between Zongs and Hengs, (c) reading 2634, and (d) why it is not yet a fully developed place value system compared to the Hindu system.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Base-10; Zongs=even powers (1,100...), Hengs=odd powers (10,1000...); 2(Heng)6(Zong)3(Heng)4(Zong)=2634; lacked a symbol for 0 (used blanks).', true],
                    ['Base-60; Zongs and Hengs are identical; lacked a symbol for 5.', false],
                    ['Base-10; had a symbol for 0 but no place value.', false],
                    ['Base-20; 2634 is read from bottom to top.', false],
                ],
                'solution' => "Step 1: Base-10 (decimal) system used from at least 3rd century AD to 17th century.\nStep 2: Zongs (vertical) represent 10^0, 10^2, 10^4...; Hengs (horizontal) represent 10^1, 10^3, 10^5...\nStep 3: 2(Heng)×10^3 + 6(Zong)×10^2 + 3(Heng)×10 + 4(Zong)×1 = 2634.\nStep 4: Because it used blank spaces instead of a symbol for 0, it lacked the full unambiguity of the Hindu system.\nAnswer: Base-10; Zongs=even powers (1,100...), Hengs=odd powers (10,1000...); 2(Heng)6(Zong)3(Heng)4(Zong)=2634; lacked a symbol for 0 (used blanks).",
            ],
            [
                'name' => '[Board S5] Q35. Evaluate the following in Roman numerals: (i) 1222, (ii) 2999, (iii) 302, (iv) 715, and (v) CCXXXII + CCCCXIII.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) MCCXXII, (ii) MMCMXCIX, (iii) CCCII, (iv) DCCXV, (v) DCXLV', true],
                    ['(i) MCCXXII, (ii) MMCMXCIX, (iii) CCCII, (iv) DCCXV, (v) DCLXV', false],
                    ['(i) MDCCXXII, (ii) MMIC, (iii) CCCII, (iv) DCCXV, (v) DCXLV', false],
                    ['(i) MCCXXII, (ii) MMCMXCIX, (iii) CCXII, (iv) DCXV, (v) DCXLV', false],
                ],
                'solution' => "Step 1: 1222 = MCCXXII.\nStep 2: 2999 = MMCMXCIX.\nStep 3: 302 = CCCII.\nStep 4: 715 = DCCXV.\nStep 5: CCXXXII (232) + CCCCXIII (413) = DCXLV (645).\nAnswer: (i) MCCXXII, (ii) MMCMXCIX, (iii) CCCII, (iv) DCCXV, (v) DCXLV",
            ],

            // Section E: 3 Case Study Questions (4 marks each)
            [
                'name' => '[Board S5] Q36. Case Study — One-to-One Mapping in the Stone Age: A herder keeps one stick for each cow. If 3 cows are missing when the herd returns, how does the herder detect this without knowing number names, and how can he compare his herd with a neighbour’s?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Match returning cows 1-to-1 with sticks (3 sticks remain unmatched); match his sticks 1-to-1 with neighbour’s sticks to see who has more and by how many.', true],
                    ['He cannot detect missing cows without Roman numerals.', false],
                    ['He writes the number in base-60 on a clay tablet.', false],
                    ['He counts using the 26 English letters.', false],
                ],
                'solution' => "Step 1: Pair each returning cow with one stick; 3 leftover sticks show 3 cows are missing.\nStep 2: Pair the herder's sticks 1-to-1 with the neighbour's sticks; whoever has unmatched sticks has more cows, and the unmatched sticks show how many more are needed to match.\nAnswer: Match returning cows 1-to-1 with sticks (3 sticks remain unmatched); match his sticks 1-to-1 with neighbour’s sticks to see who has more and by how many.",
            ],
            [
                'name' => '[Board S5] Q37. Case Study — Base-5 vs Hindu System: In our base-5 symbol system (wave=625, circle=125, hexagon=25, square=5, triangle=1), add (2 circles, 1 hexagon, 1 square, 2 triangles) and (3 circles, 1 hexagon, 2 squares, 2 triangles), and give the Hindu-Arabic value.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['1 wave, 2 hexagons, 3 squares, 4 triangles = 694', true],
                    ['5 circles, 2 hexagons, 3 squares, 4 triangles = 694', false],
                    ['1 wave, 2 hexagons, 3 squares, 4 triangles = 669', false],
                    ['1 wave, 1 hexagon, 3 squares, 4 triangles = 644', false],
                ],
                'solution' => "Step 1: First number = 2×125 + 25 + 5 + 2 = 282; second = 3×125 + 25 + 10 + 2 = 412.\nStep 2: Sum = 5 circles (regrouped to 1 wave = 625) + 2 hexagons (50) + 3 squares (15) + 4 triangles (4) = 694.\nAnswer: 1 wave, 2 hexagons, 3 squares, 4 triangles = 694",
            ],
            [
                'name' => '[Board S5] Q38. Case Study — Base-2 Place Value vs Gumulgal: Using 0 = urapon (ur) and 1 = ukasar (uk) in a base-2 place value system, how is the number 7 written in Base-2 vs in the Gumulgal system?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Base-2: uk uk uk (1×4 + 1×2 + 1×1); Gumulgal: uk-uk-uk-ur (2+2+2+1)', true],
                    ['Base-2: uk-uk-uk-ur; Gumulgal: uk uk uk', false],
                    ['Base-2: uk ur ur (100); Gumulgal: ras', false],
                    ['Base-2: uk uk ur (110); Gumulgal: uk-uk-uk', false],
                ],
                'solution' => "Step 1: In Base-2 (ur=0, uk=1), 7 = 1×2^2 + 1×2^1 + 1×2^0 = uk uk uk (111).\nStep 2: In the Gumulgal additive extension by 2s, 7 = 2 + 2 + 2 + 1 = uk-uk-uk-ur.\nAnswer: Base-2: uk uk uk (1×4 + 1×2 + 1×1); Gumulgal: uk-uk-uk-ur (2+2+2+1)",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'A Story of Numbers, Board Set-5',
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
