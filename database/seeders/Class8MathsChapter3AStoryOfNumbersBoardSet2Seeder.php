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

class Class8MathsChapter3AStoryOfNumbersBoardSet2Seeder extends Seeder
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
                'name' => '[Board S2] Q1. Which ancient Indian text listed oral names for powers of 10 such as eka, dasha, shata, sahasra, and āyuta up to 10^12 and beyond?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Yajurveda Samhita', true],
                    ['Bakhshali manuscript', false],
                    ['Brāhmasphuṭasiddhānta', false],
                    ['On the Use of the Hindu Numerals', false],
                ],
                'solution' => "Step 1: Ancient Indian texts like the Yajurveda Samhita named powers of 10: eka (1), dasha (10), shata (100), sahasra (1000), āyuta (10,000), up to 10^12 and beyond.\nAnswer: Yajurveda Samhita",
            ],
            [
                'name' => '[Board S2] Q2. Who was the first mathematician to fully explain and perform elaborate scientific computations with the Indian system of 10 symbols (c. 499 CE)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Aryabhata', true],
                    ['Brahmagupta', false],
                    ['Al-Kindi', false],
                    ['Fibonacci', false],
                ],
                'solution' => "Step 1: In his Āryabhaṭīya (499 CE), Aryabhata explicitly used the arithmetic properties of 0 and the Indian 10-symbol system for scientific computations.\nAnswer: Aryabhata",
            ],
            [
                'name' => '[Board S2] Q3. Which Italian mathematician around 1200 CE strongly advocated for Europe to adopt the Indian numerals?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Fibonacci', true],
                    ['Laplace', false],
                    ['Al-Khwārizmī', false],
                    ['Dürer', false],
                ],
                'solution' => "Step 1: Fibonacci (~1200 CE) made the strongest case for Europe to adopt Indian numerals, though Roman numerals persisted for a few more centuries.\nAnswer: Fibonacci",
            ],
            [
                'name' => '[Board S2] Q4. What is the main limitation of using the 26 English letters a to z (one letter per object) as a number system?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['It cannot represent collections with more than 26 objects', true],
                    ['It cannot represent the number 1', false],
                    ['Letters do not have a fixed order', false],
                    ['It requires a base-60 table', false],
                ],
                'solution' => "Step 1: With 26 single letters a–z, at most 26 objects can be counted unless multi-letter strings (like aa, bb) are introduced.\nAnswer: It cannot represent collections with more than 26 objects",
            ],
            [
                'name' => '[Board S2] Q5. The Ishango bone, dated 20,000 to 35,000 years old with tally notches arranged in columns, was discovered in:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Democratic Republic of Congo', true],
                    ['South Africa', false],
                    ['Iraq (Mesopotamia)', false],
                    ['Papua New Guinea', false],
                ],
                'solution' => "Step 1: The Ishango bone was found in the Democratic Republic of Congo, whereas the Lebombo bone was found in South Africa.\nAnswer: Democratic Republic of Congo",
            ],
            [
                'name' => '[Board S2] Q6. In the Gumulgal number system, any number greater than 6 was called:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['ras', true],
                    ['urapon', false],
                    ['ukasar', false],
                    ['ahage', false],
                ],
                'solution' => "Step 1: Gumulgal had specific combinations up to 6 (ukasar-ukasar-ukasar) and called any number greater than 6 'ras'.\nAnswer: ras",
            ],
            [
                'name' => '[Board S2] Q7. What is the Roman numeral for 302?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['CCCII', true],
                    ['CCII', false],
                    ['DCCII', false],
                    ['CCCXII', false],
                ],
                'solution' => "Step 1: 302 = 100 + 100 + 100 + 1 + 1.\nStep 2: In Roman numerals, 300 = CCC and 2 = II, so 302 = CCCII.\nAnswer: CCCII",
            ],
            [
                'name' => '[Board S2] Q8. In Roman numerals, what is the product V × D?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['MMD', true],
                    ['CCL', false],
                    ['LXIII', false],
                    ['MM', false],
                ],
                'solution' => "Step 1: V = 5 and D = 500.\nStep 2: 5 × 500 = 2500 = 1000 + 1000 + 500 = MMD.\nAnswer: MMD",
            ],
            [
                'name' => '[Board S2] Q9. If an Egyptian numeral has 2 coils of rope (100s), 7 heel bones (10s), and 6 strokes (1s), what number does it represent?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['276', true],
                    ['672', false],
                    ['267', false],
                    ['726', false],
                ],
                'solution' => "Step 1: 2 × 100 + 7 × 10 + 6 × 1 = 200 + 70 + 6 = 276.\nAnswer: 276",
            ],
            [
                'name' => '[Board S2] Q10. What is the sum of 15 tens and 15 ones in the Egyptian system after regrouping?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 hundred, 6 tens, and 5 ones (165)', true],
                    ['1 hundred, 5 tens, and 5 ones (155)', false],
                    ['2 hundreds and 5 ones (205)', false],
                    ['1 hundred, 6 tens, and 0 ones (160)', false],
                ],
                'solution' => "Step 1: 15 ones = 1 ten + 5 ones.\nStep 2: Total tens = 15 + 1 = 16 tens = 1 hundred + 6 tens.\nStep 3: Total = 1 hundred + 6 tens + 5 ones = 165.\nAnswer: 1 hundred, 6 tens, and 5 ones (165)",
            ],
            [
                'name' => '[Board S2] Q11. In the base-5 system (landmark numbers 1, 5, 25, 125, 625), how is 50 represented?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Two 25s (two hexagons)', true],
                    ['Ten 5s (ten squares)', false],
                    ['One 125 (one circle)', false],
                    ['One 25 and five 5s', false],
                ],
                'solution' => "Step 1: 50 = 25 + 25 = 2 × 5^2.\nStep 2: Since 25 is represented by a hexagon, 50 is two hexagons.\nAnswer: Two 25s (two hexagons)",
            ],
            [
                'name' => '[Board S2] Q12. What are the first three landmark numbers of a base-4 system?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1, 4, 16', true],
                    ['1, 4, 8', false],
                    ['4, 8, 12', false],
                    ['1, 2, 4', false],
                ],
                'solution' => "Step 1: Powers of 4 starting from 4^0: 4^0 = 1, 4^1 = 4, 4^2 = 16.\nAnswer: 1, 4, 16",
            ],
            [
                'name' => '[Board S2] Q13. In the Mesopotamian system, what is 7530 written in terms of powers of 60?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['(2) × 3600 + (5) × 60 + 30', true],
                    ['(2) × 3600 + (30) × 60 + 5', false],
                    ['(1) × 3600 + (65) × 60 + 30', false],
                    ['(3) × 3600 + (5) × 60 + 30', false],
                ],
                'solution' => "Step 1: 2 × 3600 = 7200; remainder = 7530 − 7200 = 330.\nStep 2: 330 = 5 × 60 + 30.\nStep 3: 7530 = (2) × 3600 + (5) × 60 + 30.\nAnswer: (2) × 3600 + (5) × 60 + 30",
            ],
            [
                'name' => '[Board S2] Q14. In the Mayan number system, what symbol was used as a placeholder for 0?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A seashell', true],
                    ['A dot', false],
                    ['A bar', false],
                    ['A vertical wedge', false],
                ],
                'solution' => "Step 1: In the Mayan system, a dot = 1, a bar = 5, and a seashell = 0.\nAnswer: A seashell",
            ],
            [
                'name' => '[Board S2] Q15. In the Mayan system, what number is represented by (2) in the 360s place, (0) in the 20s place, and (1) in the 1s place?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['721', true],
                    ['361', false],
                    ['741', false],
                    ['401', false],
                ],
                'solution' => "Step 1: 2 × 360 + 0 × 20 + 1 × 1 = 720 + 0 + 1 = 721.\nAnswer: 721",
            ],
            [
                'name' => '[Board S2] Q16. By introducing 0 and negative numbers, Brahmagupta created a set of numbers closed under +, −, and ×. In modern mathematics, this structure is called a:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Ring', true],
                    ['Landmark', false],
                    ['Sexagesimal', false],
                    ['Tally', false],
                ],
                'solution' => "Step 1: A set of numbers closed under addition, subtraction, and multiplication is called a ring.\nAnswer: Ring",
            ],
            [
                'name' => '[Board S2] Q17. What is the base-5 representation of the base-10 number 25?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['100', true],
                    ['31', false],
                    ['50', false],
                    ['101', false],
                ],
                'solution' => "Step 1: 25 = 1 × 5^2 + 0 × 5^1 + 0 × 5^0.\nStep 2: In base-5 positional notation, this is 100.\nAnswer: 100",
            ],
            [
                'name' => '[Board S2] Q18. What is the Egyptian product of a coil of rope (10^2) and a lotus flower (10^3)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10^5 (tadpole/frog)', true],
                    ['10^6 (astonished man)', false],
                    ['10^4 (finger)', false],
                    ['10^7 (sun)', false],
                ],
                'solution' => "Step 1: 10^2 × 10^3 = 10^(2+3) = 10^5.\nStep 2: In Egyptian numerals, 10^5 is represented by the tadpole/frog symbol.\nAnswer: 10^5 (tadpole/frog)",
            ],
            [
                'name' => '[Board S2] Q19. Assertion (A): In any base-n number system, the product of two landmark numbers is always another landmark number. Reason (R): Landmark numbers are powers of n, and n^a × n^b = n^(a+b).',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', true],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is true but Reason (R) is false.', false],
                    ['Assertion (A) is false but Reason (R) is true.', false],
                ],
                'solution' => "Step 1: Landmark numbers in a base-n system are n^0, n^1, n^2, ...\nStep 2: Multiplying n^a × n^b gives n^(a+b), which is again a power of n (a landmark number).\nStep 3: Both A and R are true and R explains A.\nAnswer: Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).",
            ],
            [
                'name' => '[Board S2] Q20. Assertion (A): The Mayan system is a pure base-20 number system. Reason (R): The third landmark number in the Mayan system is 360 rather than 400.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', false],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is true but Reason (R) is false.', false],
                    ['Assertion (A) is false but Reason (R) is true.', true],
                ],
                'solution' => "Step 1: Because the third landmark number is 360 (= 20 × 18) instead of 20^2 = 400, the Mayan system is NOT a pure base-20 system.\nStep 2: Therefore Assertion (A) is false and Reason (R) is true.\nAnswer: Assertion (A) is false but Reason (R) is true.",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S2] Q21. Add the Roman numerals LXXXVII + LXXVIII without converting to Hindu numerals.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['CLXV', true],
                    ['CLXVI', false],
                    ['CXLV', false],
                    ['CCLXV', false],
                ],
                'solution' => "Step 1: Collect symbols: 2 Ls (= C), 5 Xs (= L), 2 Vs (= X), 5 Is (= V).\nStep 2: Combine: C + L + X + V = CLXV (87 + 78 = 165).\nAnswer: CLXV",
            ],
            [
                'name' => '[Board S2] Q22. Find the Roman numeral products: (i) VII × IX and (ii) V × D.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(i) LXIII, (ii) MMD', true],
                    ['(i) LXIII, (ii) CCL', false],
                    ['(i) XLIII, (ii) MMD', false],
                    ['(i) LXII, (ii) MMDD', false],
                ],
                'solution' => "Step 1: (i) VII × IX = 7 × 9 = 63 = LXIII.\nStep 2: (ii) V × D = 5 × 500 = 2500 = MMD.\nAnswer: (i) LXIII, (ii) MMD",
            ],
            [
                'name' => '[Board S2] Q23. In the Egyptian system, what numbers do (i) 4 lotuses (1000s), 3 coils (100s), 2 heel bones (10s), 2 strokes (1s) and (ii) 2 coils, 7 heel bones, 6 strokes represent?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(i) 4322, (ii) 276', true],
                    ['(i) 4232, (ii) 276', false],
                    ['(i) 4322, (ii) 267', false],
                    ['(i) 3422, (ii) 276', false],
                ],
                'solution' => "Step 1: (i) 4×1000 + 3×100 + 2×10 + 2×1 = 4322.\nStep 2: (ii) 2×100 + 7×10 + 6×1 = 276.\nAnswer: (i) 4322, (ii) 276",
            ],
            [
                'name' => '[Board S2] Q24. Give a simple rule to multiply any given number by 5 in our base-5 symbol system.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Replace every landmark symbol with the next higher landmark symbol (5^k becomes 5^(k+1)).', true],
                    ['Repeat every symbol 5 times and leave it ungrouped.', false],
                    ['Add one triangle (1) to the right end.', false],
                    ['Replace every symbol with the previous landmark symbol.', false],
                ],
                'solution' => "Step 1: Each landmark in base-5 is a power of 5.\nStep 2: Multiplying by 5 increases the exponent by 1, turning each symbol into the next landmark symbol.\nAnswer: Replace every landmark symbol with the next higher landmark symbol (5^k becomes 5^(k+1)).",
            ],
            [
                'name' => '[Board S2] Q25. Why did the Mesopotamian representation of 1, 60, and 3600 look identical?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Because they had no trailing zero placeholder at the end of a number.', true],
                    ['Because 1, 60, and 3600 had different base values.', false],
                    ['Because they used Roman numerals.', false],
                    ['Because they only wrote numbers up to 59.', false],
                ],
                'solution' => "Step 1: In Mesopotamian base-60, 1 = 1×1, 60 = 1×60 + 0×1, and 3600 = 1×3600 + 0×60 + 0×1.\nStep 2: Since they did not place a placeholder symbol at the end of a number, all three were written with a single wedge for 1.\nAnswer: Because they had no trailing zero placeholder at the end of a number.",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S2] Q26. Add the Egyptian numerals: 9608 + 507, showing how regrouping by 10s gives the final result.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['10,115 (1×10^4 + 1×10^2 + 1×10 + 5×1)', true],
                    ['10,105 (1×10^4 + 1×10^2 + 5×1)', false],
                    ['9,115 (9×10^3 + 1×10^2 + 1×10 + 5×1)', false],
                    ['10,215 (1×10^4 + 2×10^2 + 1×10 + 5×1)', false],
                ],
                'solution' => "Step 1: Combine symbols: 9 lotuses (1000s), 11 coils (100s), 0 heel bones, 15 strokes (1s).\nStep 2: Regroup 15 ones = 1 ten + 5 ones; regroup 10 hundreds = 1 thousand (giving 10 thousands).\nStep 3: Regroup 10 thousands = 1 ten-thousand (finger).\nStep 4: Final sum = 10,115.\nAnswer: 10,115 (1×10^4 + 1×10^2 + 1×10 + 5×1)",
            ],
            [
                'name' => '[Board S2] Q27. In the base-5 system (circle=125, hexagon=25, square=5, triangle=1), add: (2 circles, 1 hexagon, 1 square, 2 triangles) + (3 circles, 1 hexagon, 2 squares, 2 triangles).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1 wave (625), 2 hexagons (50), 3 squares (15), 4 triangles (4) = 694', true],
                    ['5 circles, 2 hexagons, 3 squares, 4 triangles = 694', false],
                    ['1 wave (625), 1 hexagon (25), 3 squares (15), 4 triangles (4) = 669', false],
                    ['1 wave (625), 2 hexagons (50), 4 squares (20), 4 triangles (4) = 699', false],
                ],
                'solution' => "Step 1: Combine counts: 5 circles (125s), 2 hexagons (25s), 3 squares (5s), 4 triangles (1s).\nStep 2: Since 5 × 125 = 625, regroup 5 circles into 1 wave (625).\nStep 3: Total = 625 + 50 + 15 + 4 = 694.\nAnswer: 1 wave (625), 2 hexagons (50), 3 squares (15), 4 triangles (4) = 694",
            ],
            [
                'name' => '[Board S2] Q28. Find the Egyptian products: (i) 10 × 10^5, (ii) 10^2 × 10^3, (iii) 10^3 × 10^3, (iv) 10^4 × 10^6.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) 10^6, (ii) 10^5, (iii) 10^6, (iv) 10^10', true],
                    ['(i) 10^5, (ii) 10^6, (iii) 10^9, (iv) 10^24', false],
                    ['(i) 10^6, (ii) 10^6, (iii) 10^6, (iv) 10^10', false],
                    ['(i) 10^7, (ii) 10^5, (iii) 10^6, (iv) 10^10', false],
                ],
                'solution' => "Step 1: (i) 10^1 × 10^5 = 10^6.\nStep 2: (ii) 10^2 × 10^3 = 10^5.\nStep 3: (iii) 10^3 × 10^3 = 10^6.\nStep 4: (iv) 10^4 × 10^6 = 10^10.\nAnswer: (i) 10^6, (ii) 10^5, (iii) 10^6, (iv) 10^10",
            ],
            [
                'name' => '[Board S2] Q29. Represent 1023, 2660, and 1111 as sums of Egyptian landmark powers of 10.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1023 = 1000+20+3; 2660 = 2000+600+60; 1111 = 1000+100+10+1', true],
                    ['1023 = 1000+200+3; 2660 = 2000+600+60; 1111 = 1000+100+10+1', false],
                    ['1023 = 1000+20+3; 2660 = 2000+60+6; 1111 = 1000+100+11', false],
                    ['1023 = 100+20+3; 2660 = 2000+600+60; 1111 = 1000+100+10+1', false],
                ],
                'solution' => "Step 1: 1023 = 1×1000 + 2×10 + 3×1.\nStep 2: 2660 = 2×1000 + 6×100 + 6×10.\nStep 3: 1111 = 1×1000 + 1×100 + 1×10 + 1×1.\nAnswer: 1023 = 1000+20+3; 2660 = 2000+600+60; 1111 = 1000+100+10+1",
            ],
            [
                'name' => '[Board S2] Q30. Compare a base-2 place value system (using urapon = 0, ukasar = 1) with the Gumulgal system for numbers 1 to 4.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Base-2: 1=uk, 2=uk ur, 3=uk uk, 4=uk ur ur; Gumulgal: 1=ur, 2=uk, 3=uk-ur, 4=uk-uk', true],
                    ['Base-2: 1=ur, 2=uk, 3=uk-ur, 4=uk-uk; Gumulgal: 1=uk, 2=uk ur, 3=uk uk, 4=uk ur ur', false],
                    ['Both systems write 4 as uk-uk.', false],
                    ['Base-2 needs 4 landmark symbols for numbers 1 to 4.', false],
                ],
                'solution' => "Step 1: In Base-2 (ur=0, uk=1): 1 = 1×2^0 (uk), 2 = 1×2^1+0×2^0 (uk ur), 3 = 1×2^1+1×2^0 (uk uk), 4 = 1×2^2+0×2^1+0×2^0 (uk ur ur).\nStep 2: In Gumulgal (additive by 2s): 1 = ur, 2 = uk, 3 = uk-ur, 4 = uk-uk.\nAnswer: Base-2: 1=uk, 2=uk ur, 3=uk uk, 4=uk ur ur; Gumulgal: 1=ur, 2=uk, 3=uk-ur, 4=uk-uk",
            ],
            [
                'name' => '[Board S2] Q31. Using the distributive law in Egyptian numerals, show how (5 coils + 2 heel bones + 2 strokes) × 10 = 522 × 10 is evaluated.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['5 lotuses (1000s) + 2 coils (100s) + 2 heel bones (10s) = 5220', true],
                    ['5 fingers (10,000s) + 2 lotuses (1000s) + 2 coils (100s) = 52,200', false],
                    ['5 coils + 2 heel bones + 2 strokes + 1 heel bone = 532', false],
                    ['5 lotuses + 2 heel bones + 2 strokes = 5022', false],
                ],
                'solution' => "Step 1: Apply distributivity: (5×100 + 2×10 + 2×1) × 10 = 5×(100×10) + 2×(10×10) + 2×(1×10).\nStep 2: Each landmark advances one power of 10: 5 lotuses (1000s) + 2 coils (100s) + 2 heel bones (10s) = 5220.\nAnswer: 5 lotuses (1000s) + 2 coils (100s) + 2 heel bones (10s) = 5220",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S2] Q32. Using stick collections (Method 1) without Hindu number names or numerals, explain how to perform (i) addition, (ii) subtraction, (iii) multiplication, and (iv) division.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Add: combine both piles; Subtract: remove sticks matching second pile; Multiply: make equal copies; Divide: partition into equal groups.', true],
                    ['Add: remove sticks; Subtract: combine piles; Multiply: partition into groups; Divide: double the pile.', false],
                    ['It is impossible to do arithmetic with sticks without Hindu numerals.', false],
                    ['Stick arithmetic only works up to 26 sticks.', false],
                ],
                'solution' => "Step 1: Addition — Put both collections of sticks together into one pile.\nStep 2: Subtraction — Match sticks one-to-one from the smaller collection and remove them from the larger collection; the remaining sticks give the difference.\nStep 3: Multiplication — For each stick in the first collection, lay down a copy of the second collection and combine all sticks.\nStep 4: Division — Repeatedly form groups equal in size to the divisor collection; the number of groups formed (one stick per group) is the quotient, with any leftover sticks as remainder.\nAnswer: Add: combine both piles; Subtract: remove sticks matching second pile; Multiply: make equal copies; Divide: partition into equal groups.",
            ],
            [
                'name' => '[Board S2] Q33. Trace the transmission of the Indian number system from India to the Arab world and Europe, naming key scholars and texts.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['India (Bakhshali c.3rd c., Aryabhata 499 CE, Brahmagupta 628 CE) -> Arab world ~800 CE (Al-Khwārizmī, Al-Kindi) -> Europe ~1100 CE (Fibonacci ~1200 CE, widespread by 17th c.).', true],
                    ['Rome (8th c. BCE) -> Egypt (3000 BCE) -> India (17th c.) -> Arab world.', false],
                    ['Mayan (3rd c.) -> China -> India -> Europe.', false],
                    ['Mesopotamia -> Greece -> India (1200 CE) -> Arab world.', false],
                ],
                'solution' => "Step 1: Originated in India (~2000 years ago; Bakhshali manuscript c. 3rd c. CE; Aryabhata 499 CE; Brahmagupta 628 CE).\nStep 2: Transmitted to the Arab world by ~800 CE; popularised by Al-Khwārizmī (c. 825) and Al-Kindi (c. 830).\nStep 3: Reached Europe and parts of Africa by ~1100 CE; championed by Fibonacci (~1200 CE) and adopted widely by the 17th century.\nAnswer: India (Bakhshali c.3rd c., Aryabhata 499 CE, Brahmagupta 628 CE) -> Arab world ~800 CE (Al-Khwārizmī, Al-Kindi) -> Europe ~1100 CE (Fibonacci ~1200 CE, widespread by 17th c.).",
            ],
            [
                'name' => '[Board S2] Q34. Explain the significance of 0 in the Hindu number system: (a) as a placeholder digit, and (b) as a number in its own right (with Aryabhata and Brahmagupta’s contributions).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Placeholder removes ambiguity in place value; as a number (Aryabhata 499 CE, Brahmagupta 628 CE), arithmetic rules like a+0=a, a×0=0 and negative numbers form a ring.', true],
                    ['0 was only a decoration and had no arithmetic rules until Fibonacci.', false],
                    ['0 could only be placed in the middle of numbers, never at the end.', false],
                    ['Brahmagupta banned 0 from subtraction and multiplication.', false],
                ],
                'solution' => "Step 1: As a placeholder (at least as early as 200 BCE), 0 marks empty powers of 10 so numbers like 1, 10, 100, and 1002 are never confused.\nStep 2: As a number, Aryabhata (499 CE) explicitly used 0 + a = a and 0 × a = 0 in scientific computations.\nStep 3: Brahmagupta (628 CE) codified arithmetic operations on 0 and negative numbers, creating a set closed under +, −, × (a ring).\nAnswer: Placeholder removes ambiguity in place value; as a number (Aryabhata 499 CE, Brahmagupta 628 CE), arithmetic rules like a+0=a, a×0=0 and negative numbers form a ring.",
            ],
            [
                'name' => '[Board S2] Q35. Design a base-4 number system with symbols ∟ = 1, Δ = 4, □ = 16, and show the representation of 6, 11, 15, and 16.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['6 = Δ∟∟, 11 = ΔΔ∟∟∟, 15 = ΔΔΔ∟∟∟, 16 = □', true],
                    ['6 = Δ∟, 11 = ΔΔ∟, 15 = □∟, 16 = ΔΔΔΔ', false],
                    ['6 = ∟∟∟∟∟∟, 11 = ΔΔ∟∟∟, 15 = ΔΔΔ∟∟∟, 16 = □', false],
                    ['6 = Δ∟∟, 11 = ΔΔΔ, 15 = ΔΔΔ∟∟, 16 = □', false],
                ],
                'solution' => "Step 1: 6 = 4 + 1 + 1 = Δ∟∟.\nStep 2: 11 = 4 + 4 + 1 + 1 + 1 = ΔΔ∟∟∟.\nStep 3: 15 = 4 + 4 + 4 + 1 + 1 + 1 = ΔΔΔ∟∟∟.\nStep 4: 16 = 4^2 = □.\nAnswer: 6 = Δ∟∟, 11 = ΔΔ∟∟∟, 15 = ΔΔΔ∟∟∟, 16 = □",
            ],

            // Section E: 3 Case Study Questions (4 marks each)
            [
                'name' => '[Board S2] Q36. Case Study — Roman Abacus Addition: An 11th-century merchant adds 2907 + 43 on a decimal abacus board with lines 1, 10, 100, 1000. After combining the 7 ones and 3 ones on the 1s line, what carry-over occurs and what is the final sum?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['10 ones regroup into 1 counter on the 10s line, giving 2950 (2 on 1000, 9 on 100, 5 on 10, 0 on 1).', true],
                    ['10 ones stay on the 1s line, giving 2940.', false],
                    ['10 ones regroup to the 100s line, giving 3040.', false],
                    ['Final sum is 2957.', false],
                ],
                'solution' => "Step 1: Combine ones: 7 + 3 = 10 ones.\nStep 2: Replace 10 counters on the 1s line with 1 counter on the 10s line.\nStep 3: Total on 10s line = 4 + 1 = 5 (one counter above the 10s line).\nStep 4: Final result = 2950.\nAnswer: 10 ones regroup into 1 counter on the 10s line, giving 2950 (2 on 1000, 9 on 100, 5 on 10, 0 on 1).",
            ],
            [
                'name' => '[Board S2] Q37. Case Study — Mesopotamian Regrouping: In base-60, a scribe obtains (1)×3600 + (70)×60 + 2. Since 70 ≥ 60, how is this simplified to a valid base-60 representation?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(2) × 60^2 + (10) × 60 + 2', true],
                    ['(1) × 60^2 + (10) × 60 + 2', false],
                    ['(2) × 60^2 + (70) × 60 + 2', false],
                    ['(71) × 60 + 2', false],
                ],
                'solution' => "Step 1: Split 70 × 60 = (60 + 10) × 60 = 60^2 + 10 × 60.\nStep 2: Add 60^2 to the existing 1 × 60^2 to get 2 × 60^2.\nStep 3: Valid form = (2) × 60^2 + (10) × 60 + 2.\nAnswer: (2) × 60^2 + (10) × 60 + 2",
            ],
            [
                'name' => '[Board S2] Q38. Case Study — Counting with 8 Fingers: If humans had 8 fingers instead of 10, we would likely use a base-8 number system with digits 0 to 7. How would the base-10 number 65 be written in base-8?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['101', true],
                    ['81', false],
                    ['110', false],
                    ['79', false],
                ],
                'solution' => "Step 1: Expand 65 in powers of 8: 65 = 64 + 1 = 1 × 8^2 + 0 × 8^1 + 1 × 8^0.\nStep 2: Reading the digits gives 101 in base-8.\nAnswer: 101",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'A Story of Numbers, Board Set-2',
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
