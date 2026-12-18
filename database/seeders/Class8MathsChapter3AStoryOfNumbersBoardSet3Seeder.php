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

class Class8MathsChapter3AStoryOfNumbersBoardSet3Seeder extends Seeder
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
                'name' => '[Board S3] Q1. Around 4000 years ago, which civilisation in western Asia (present-day Iraq) wrote numbers using wedge-shaped symbols?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Mesopotamia', true],
                    ['Mayan', false],
                    ['Chinese', false],
                    ['Roman', false],
                ],
                'solution' => "Step 1: Mesopotamian civilisation flourished ~4000 years ago in western Asia (present-day Iraq and neighbouring countries) and used cuneiform wedges for numbers.\nAnswer: Mesopotamia",
            ],
            [
                'name' => '[Board S3] Q2. Which Arab philosopher wrote On the Use of the Hindu Numerals (c. 830 CE)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Al-Kindi', true],
                    ['Al-Khwārizmī', false],
                    ['Fibonacci', false],
                    ['Laplace', false],
                ],
                'solution' => "Step 1: Al-Kindi wrote On the Use of the Hindu Numerals around 830 CE, shortly after Al-Khwārizmī's treatise (c. 825).\nAnswer: Al-Kindi",
            ],
            [
                'name' => '[Board S3] Q3. In the Stone Age, why did humans count even before modern number symbols existed?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['To track food, livestock, trades, rituals, and lunar/seasonal days', true],
                    ['Only to build Roman abacuses', false],
                    ['Only to write algebraic equations', false],
                    ['To measure distances in kilometres', false],
                ],
                'solution' => "Step 1: Early humans counted to track food quantities, livestock, trade goods, ritual offerings, and passing days for moon phases and seasons.\nAnswer: To track food, livestock, trades, rituals, and lunar/seasonal days",
            ],
            [
                'name' => '[Board S3] Q4. Which early counting method uses notches cut onto a bone or cave wall?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Tally marks', true],
                    ['Rod numerals', false],
                    ['Abacus', false],
                    ['Body-part counting', false],
                ],
                'solution' => "Step 1: Making notches or marks on a surface such as bone or stone is called tally marks.\nAnswer: Tally marks",
            ],
            [
                'name' => '[Board S3] Q5. In Papua New Guinea, a group of people traditionally counted up to 27 using:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Body parts (fingers, arms, shoulders, head)', true],
                    ['Roman numerals', false],
                    ['Base-60 clay tablets', false],
                    ['Bamboo rods', false],
                ],
                'solution' => "Step 1: As illustrated in Section 3.2, they mapped numbers 1 to 27 sequentially across fingers, arm, shoulder, neck, ear, eye, nose, and down the other side.\nAnswer: Body parts (fingers, arms, shoulders, head)",
            ],
            [
                'name' => '[Board S3] Q6. Which pair of indigenous peoples, along with the Gumulgal of Australia, independently used a counting-in-twos number system?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Bakairi (South America) and Bushmen (South Africa)', true],
                    ['Mayans and Egyptians', false],
                    ['Romans and Greeks', false],
                    ['Chinese and Mesopotamians', false],
                ],
                'solution' => "Step 1: Despite vast geographical separation, Bakairi (South America), Bushmen (South Africa), and Gumulgal (Australia) all used counting-in-2s systems.\nAnswer: Bakairi (South America) and Bushmen (South Africa)",
            ],
            [
                'name' => '[Board S3] Q7. In Roman numerals, what number does the landmark symbol D represent?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['500', true],
                    ['50', false],
                    ['100', false],
                    ['1000', false],
                ],
                'solution' => "Step 1: Roman landmarks: I=1, V=5, X=10, L=50, C=100, D=500, M=1000.\nAnswer: 500",
            ],
            [
                'name' => '[Board S3] Q8. What is the Roman numeral for 27?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['XXVII', true],
                    ['XXIIV', false],
                    ['XVII', false],
                    ['XXXIII', false],
                ],
                'solution' => "Step 1: 27 = 10 + 10 + 5 + 1 + 1 = XXVII.\nAnswer: XXVII",
            ],
            [
                'name' => '[Board S3] Q9. In the Egyptian number system, how many times larger is each landmark number than the previous one?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10 times', true],
                    ['5 times', false],
                    ['2 times', false],
                    ['60 times', false],
                ],
                'solution' => "Step 1: Egyptian landmark numbers are powers of 10 (1, 10, 10^2, ..., 10^7), so each is 10 times the previous.\nAnswer: 10 times",
            ],
            [
                'name' => '[Board S3] Q10. What is the largest landmark number shown in the Egyptian system (represented by a sun symbol)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10^7 (1 crore)', true],
                    ['10^5 (1 lakh)', false],
                    ['10^6 (10 lakh)', false],
                    ['10^9 (1 arab)', false],
                ],
                'solution' => "Step 1: The Egyptian symbols shown run from 1 (10^0) up to 10^7 (sun symbol).\nAnswer: 10^7 (1 crore)",
            ],
            [
                'name' => '[Board S3] Q11. In the base-5 system (circle=125, hexagon=25, square=5, triangle=1), what number is represented by 1 circle, 3 squares, and 3 triangles?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['143', true],
                    ['133', false],
                    ['168', false],
                    ['158', false],
                ],
                'solution' => "Step 1: 1×125 + 3×5 + 3×1 = 125 + 15 + 3 = 143.\nAnswer: 143",
            ],
            [
                'name' => '[Board S3] Q12. What is the main shortcoming of the Egyptian number system for representing arbitrarily large numbers?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['It requires inventing an unending sequence of new symbols for higher powers of 10', true],
                    ['It has no symbol for 10', false],
                    ['It cannot add numbers', false],
                    ['It uses base-2', false],
                ],
                'solution' => "Step 1: Without place value, each new power of 10 beyond 10^7 needs a brand new symbol.\nAnswer: It requires inventing an unending sequence of new symbols for higher powers of 10",
            ],
            [
                'name' => '[Board S3] Q13. In the Mesopotamian system, what is 640 written in terms of powers of 60?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['(10) × 60 + 40', true],
                    ['(40) × 60 + 10', false],
                    ['(1) × 3600 + 40', false],
                    ['(6) × 60 + 40', false],
                ],
                'solution' => "Step 1: 10 × 60 = 600, and 640 − 600 = 40.\nStep 2: Thus 640 = (10) × 60 + 40.\nAnswer: (10) × 60 + 40",
            ],
            [
                'name' => '[Board S3] Q14. What number is represented by 1×60^2 + 5 in the Mesopotamian system?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3605', true],
                    ['365', false],
                    ['65', false],
                    ['3900', false],
                ],
                'solution' => "Step 1: 60^2 = 3600.\nStep 2: 1 × 3600 + 5 = 3605.\nAnswer: 3605",
            ],
            [
                'name' => '[Board S3] Q15. In the Mayan system, how is the number 17 represented in a single vertical position?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3 bars and 2 dots', true],
                    ['2 bars and 7 dots', false],
                    ['1 bar and 12 dots', false],
                    ['3 bars and 1 seashell', false],
                ],
                'solution' => "Step 1: Each bar = 5 and each dot = 1.\nStep 2: 17 = 3×5 + 2×1 = 3 bars and 2 dots.\nAnswer: 3 bars and 2 dots",
            ],
            [
                'name' => '[Board S3] Q16. What base did the Chinese rod-numeral system use?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Base-10 (decimal)', true],
                    ['Base-60 (sexagesimal)', false],
                    ['Base-20 (vigesimal)', false],
                    ['Base-5', false],
                ],
                'solution' => "Step 1: Chinese rod numerals were a base-10 (decimal) place value system using Zongs and Hengs.\nAnswer: Base-10 (decimal)",
            ],
            [
                'name' => '[Board S3] Q17. When did the Hindu number system already have a symbol for 0, at least as early as?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['200 BCE', true],
                    ['1200 CE', false],
                    ['1600 CE', false],
                    ['800 CE', false],
                ],
                'solution' => "Step 1: As stated in Section 3.4 (p. 78), the Hindu number system had a symbol for 0 at least as early as 200 BCE.\nAnswer: 200 BCE",
            ],
            [
                'name' => '[Board S3] Q18. What is the base-10 value of the base-8 numeral 31?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['25', true],
                    ['31', false],
                    ['11', false],
                    ['24', false],
                ],
                'solution' => "Step 1: 31 in base-8 = 3 × 8^1 + 1 × 8^0 = 24 + 1 = 25.\nAnswer: 25",
            ],
            [
                'name' => '[Board S3] Q19. Assertion (A): The Mayan system used a seashell symbol for 0 in its vertical place-value notation. Reason (R): Using a placeholder for zero prevents ambiguity when a landmark position is empty.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', true],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is true but Reason (R) is false.', false],
                    ['Assertion (A) is false but Reason (R) is true.', false],
                ],
                'solution' => "Step 1: Mayans used a seashell for 0 (e.g., in 100 = 5×20 + 0×1 and 361 = 1×360 + 0×20 + 1×1).\nStep 2: Both A and R are true, and R explains why a zero placeholder is needed.\nAnswer: Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).",
            ],
            [
                'name' => '[Board S3] Q20. Assertion (A): The Roman numeral for 40 was always written exclusively as XL by everyone in Rome. Reason (R): Roman numerals used landmark numbers I, V, X, L, C, D, M.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', false],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is true but Reason (R) is false.', false],
                    ['Assertion (A) is false but Reason (R) is true.', true],
                ],
                'solution' => "Step 1: As noted on p. 58, Romans were not always consistent and sometimes wrote 40 as XXXX instead of XL, so Assertion (A) is false.\nStep 2: Reason (R) is true.\nAnswer: Assertion (A) is false but Reason (R) is true.",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S3] Q21. Write 15 and 651 in our base-5 symbol system (wave = 625, circle = 125, hexagon = 25, square = 5, triangle = 1).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['15 = 3 squares; 651 = 1 wave + 1 hexagon + 1 triangle', true],
                    ['15 = 1 hexagon; 651 = 1 wave + 1 square + 1 triangle', false],
                    ['15 = 3 squares; 651 = 5 circles + 1 hexagon + 1 triangle', false],
                    ['15 = 2 squares + 5 triangles; 651 = 1 wave + 1 hexagon', false],
                ],
                'solution' => "Step 1: 15 = 5 + 5 + 5 = 3 squares.\nStep 2: 651 = 625 + 25 + 1 = 1 wave + 1 hexagon + 1 triangle.\nAnswer: 15 = 3 squares; 651 = 1 wave + 1 hexagon + 1 triangle",
            ],
            [
                'name' => '[Board S3] Q22. Represent 784 and 10,458 in Egyptian landmark powers of 10.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['784 = 7×100 + 8×10 + 4×1; 10458 = 1×10000 + 4×100 + 5×10 + 8×1', true],
                    ['784 = 7×100 + 84×1; 10458 = 10×1000 + 458×1', false],
                    ['784 = 7×100 + 8×10 + 4×1; 10458 = 1×1000 + 4×100 + 5×10 + 8×1', false],
                    ['784 = 8×100 + 7×10 + 4×1; 10458 = 1×10000 + 4×100 + 5×10 + 8×1', false],
                ],
                'solution' => "Step 1: 784 = 700 + 80 + 4 (7 coils, 8 heel bones, 4 strokes).\nStep 2: 10,458 = 10,000 + 400 + 50 + 8 (1 finger, 4 coils, 5 heel bones, 8 strokes).\nAnswer: 784 = 7×100 + 8×10 + 4×1; 10458 = 1×10000 + 4×100 + 5×10 + 8×1",
            ],
            [
                'name' => '[Board S3] Q23. In the Mesopotamian system, write 60 and 132 in terms of powers of 60.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['60 = 1×60; 132 = 2×60 + 12', true],
                    ['60 = 60×1; 132 = 2×60 + 12', false],
                    ['60 = 1×60; 132 = 1×60 + 72', false],
                    ['60 = 1×3600; 132 = 2×60 + 12', false],
                ],
                'solution' => "Step 1: 60 = 1 × 60.\nStep 2: 132 = 2 × 60 + 12 (i.e. 2×60 + 10 + 2).\nAnswer: 60 = 1×60; 132 = 2×60 + 12",
            ],
            [
                'name' => '[Board S3] Q24. Write the Mayan vertical positions for 100 and 721.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['100: (5 in 20s, 0 in 1s); 721: (2 in 360s, 0 in 20s, 1 in 1s)', true],
                    ['100: (5 in 20s, 1 in 1s); 721: (2 in 360s, 1 in 20s, 0 in 1s)', false],
                    ['100: (10 in 10s, 0 in 1s); 721: (2 in 360s, 0 in 20s, 1 in 1s)', false],
                    ['100: (5 in 20s, 0 in 1s); 721: (1 in 360s, 18 in 20s, 1 in 1s)', false],
                ],
                'solution' => "Step 1: 100 = 5 × 20 + 0 × 1.\nStep 2: 721 = 2 × 360 + 0 × 20 + 1 × 1.\nAnswer: 100: (5 in 20s, 0 in 1s); 721: (2 in 360s, 0 in 20s, 1 in 1s)",
            ],
            [
                'name' => '[Board S3] Q25. What is the difference between a numeral and a number?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['A number is the mathematical idea/quantity, while a numeral is the written symbol representing it.', true],
                    ['A numeral is only for Roman symbols, while a number is only for Hindu symbols.', false],
                    ['A number is always larger than a numeral.', false],
                    ['There is no difference; both mean tally sticks.', false],
                ],
                'solution' => "Step 1: A number represents a count or quantity (e.g., five), which stays the same across civilisations.\nStep 2: A numeral is the written symbol used to denote that number (e.g., 5, V, |||||).\nAnswer: A number is the mathematical idea/quantity, while a numeral is the written symbol representing it.",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S3] Q26. Evaluate the Gumulgal expressions (urapon=1, ukasar=2): (i) (ukasar-ukasar-ukasar-ukasar-urapon) + (ukasar-ukasar-ukasar-urapon) and (ii) (4×ukasar + urapon) × (2×ukasar).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) 8 ukasars (16), (ii) 18 ukasars (36)', true],
                    ['(i) 7 ukasars (14), (ii) 18 ukasars (36)', false],
                    ['(i) 8 ukasars (16), (ii) 9 ukasars (18)', false],
                    ['(i) 7 ukasars + urapon (15), (ii) 16 ukasars (32)', false],
                ],
                'solution' => "Step 1: (i) (4 ukasars + 1 urapon) + (3 ukasars + 1 urapon) = 7 ukasars + 2 urapons = 8 ukasars (9 + 7 = 16).\nStep 2: (ii) 9 × 4 = 36 = 18 ukasars.\nAnswer: (i) 8 ukasars (16), (ii) 18 ukasars (36)",
            ],
            [
                'name' => '[Board S3] Q27. Find the Roman numeral products: (i) V × L, (ii) L × D, (iii) VII × IX.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) CCL, (ii) 25 Ms (25,000), (iii) LXIII', true],
                    ['(i) CCL, (ii) XXV, (iii) LXIII', false],
                    ['(i) CL, (ii) 25 Ms, (iii) XLIII', false],
                    ['(i) CCL, (ii) MMD, (iii) LXIII', false],
                ],
                'solution' => "Step 1: (i) V × L = 5 × 50 = 250 = CCL.\nStep 2: (ii) L × D = 50 × 500 = 25,000 = M repeated 25 times.\nStep 3: (iii) VII × IX = 7 × 9 = 63 = LXIII.\nAnswer: (i) CCL, (ii) 25 Ms (25,000), (iii) LXIII",
            ],
            [
                'name' => '[Board S3] Q28. Add the Egyptian numerals 1080 + 46 by grouping tens and ones.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1126 (1 lotus, 1 coil, 2 heel bones, 6 strokes)', true],
                    ['1116 (1 lotus, 1 coil, 1 heel bone, 6 strokes)', false],
                    ['1026 (1 lotus, 2 heel bones, 6 strokes)', false],
                    ['1226 (1 lotus, 2 coils, 2 heel bones, 6 strokes)', false],
                ],
                'solution' => "Step 1: 1080 has 1 lotus (1000) and 8 heel bones (80); 46 has 4 heel bones (40) and 6 strokes (6).\nStep 2: Total heel bones = 8 + 4 = 12 -> regroup 10 heel bones into 1 coil (100), leaving 2 heel bones.\nStep 3: Result = 1 lotus + 1 coil + 2 heel bones + 6 strokes = 1126.\nAnswer: 1126 (1 lotus, 1 coil, 2 heel bones, 6 strokes)",
            ],
            [
                'name' => '[Board S3] Q29. Write the base-10 number 42 in (a) base-8, (b) base-5, and (c) base-2.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 52, (b) 132, (c) 101010', true],
                    ['(a) 52, (b) 123, (c) 101010', false],
                    ['(a) 25, (b) 132, (c) 101100', false],
                    ['(a) 52, (b) 132, (c) 110100', false],
                ],
                'solution' => "Step 1: Base-8: 42 = 5 × 8 + 2 -> 52.\nStep 2: Base-5: 42 = 1 × 25 + 3 × 5 + 2 × 1 -> 132.\nStep 3: Base-2: 42 = 32 + 8 + 2 -> 101010.\nAnswer: (a) 52, (b) 132, (c) 101010",
            ],
            [
                'name' => '[Board S3] Q30. Explain how the Hindu numeral system represents 375 using landmark positions, and contrast this with how Chinese rod numerals represent 2634.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['375 = 3×10^2+7×10+5×1 (uses digits 0–9); 2634 = 2(Heng)×10^3+6(Zong)×10^2+3(Heng)×10+4(Zong)×1 (alternates Zongs/Hengs, blank for 0).', true],
                    ['Both systems use Zong and Heng strokes for every digit.', false],
                    ['375 uses base-20 and 2634 uses base-60.', false],
                    ['Chinese rod numerals had a dedicated round digit 0.', false],
                ],
                'solution' => "Step 1: Hindu 375 = 3×10^2 + 7×10 + 5×1 using single digits 0–9.\nStep 2: Chinese 2634 = 2(Heng)×10^3 + 6(Zong)×10^2 + 3(Heng)×10 + 4(Zong)×1, alternating Hengs and Zongs and leaving blanks for 0.\nAnswer: 375 = 3×10^2+7×10+5×1 (uses digits 0–9); 2634 = 2(Heng)×10^3+6(Zong)×10^2+3(Heng)×10+4(Zong)×1 (alternates Zongs/Hengs, blank for 0).",
            ],
            [
                'name' => '[Board S3] Q31. How can Method 2 (using English letters a to z for 1 to 26) be extended to represent numbers beyond 26? Give two valid ways.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Use repeated pairs aa, bb, ..., zz (or 2-letter combinations aa, ab, ..., zz) and then 3-letter strings.', true],
                    ['Stop counting at 26 because letters cannot be combined.', false],
                    ['Use only uppercase Z for all numbers > 26.', false],
                    ['Replace letters with sticks.', false],
                ],
                'solution' => "Step 1: Method A (NCERT answer): After a–z (1–26), use aa, bb, ..., zz (27–52), then aaa, bbb, ..., zzz, etc.\nStep 2: Method B: Use all 2-letter strings aa, ab, ..., az, ba, ..., zz, then 3-letter strings.\nAnswer: Use repeated pairs aa, bb, ..., zz (or 2-letter combinations aa, ab, ..., zz) and then 3-letter strings.",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S3] Q32. What makes a base-n number system much more efficient for addition and multiplication than the Roman numeral system?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Consistent grouping by n for carries in addition, and landmark×landmark = landmark (n^a × n^b = n^(a+b)) for multiplication.', true],
                    ['Base-n systems do not use landmark numbers at all.', false],
                    ['Roman numerals have too many zero symbols.', false],
                    ['Base-n systems only work for numbers less than 60.', false],
                ],
                'solution' => "Step 1: In a base-n system, every landmark is n times the previous one, so carries in addition always regroup at the exact same group size n (unlike Roman, which alternates ×5 and ×2).\nStep 2: For multiplication, the product of any two powers of n is another power of n (n^a × n^b = n^(a+b)), which combines with the distributive law.\nStep 3: In Roman numerals, products like V × L or L × D do not follow a single uniform base-power shift.\nAnswer: Consistent grouping by n for carries in addition, and landmark×landmark = landmark (n^a × n^b = n^(a+b)) for multiplication.",
            ],
            [
                'name' => '[Board S3] Q33. Write the following numbers in Roman numerals: (i) 1222, (ii) 2999, (iii) 302, (iv) 715, (v) 27.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) MCCXXII, (ii) MMCMXCIX, (iii) CCCII, (iv) DCCXV, (v) XXVII', true],
                    ['(i) MCCXXII, (ii) MMIC, (iii) CCCII, (iv) DCCXV, (v) XXVII', false],
                    ['(i) MDCCXXII, (ii) MMCMXCIX, (iii) CCCII, (iv) DCXV, (v) XXVII', false],
                    ['(i) MCCXXII, (ii) MMCMXCIX, (iii) CCXII, (iv) DCCXV, (v) XVII', false],
                ],
                'solution' => "Step 1: (i) 1222 = 1000+200+20+2 = MCCXXII.\nStep 2: (ii) 2999 = 2000+900+90+9 = MMCMXCIX.\nStep 3: (iii) 302 = 300+2 = CCCII.\nStep 4: (iv) 715 = 500+200+10+5 = DCCXV.\nStep 5: (v) 27 = 20+5+2 = XXVII.\nAnswer: (i) MCCXXII, (ii) MMCMXCIX, (iii) CCCII, (iv) DCCXV, (v) XXVII",
            ],
            [
                'name' => '[Board S3] Q34. Compare the Mesopotamian (base-60), Mayan (almost base-20), Chinese rod (base-10), and Hindu (base-10) place value systems with respect to: (a) base, (b) landmark numbers, and (c) handling of zero.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Mesopotamian: base-60, middle placeholder only; Mayan: 1,20,360, seashell 0; Chinese: base-10, blank space; Hindu: base-10, 0 as full digit & number.', true],
                    ['All four systems used base-10 and the same dot symbol for 0.', false],
                    ['Only Mesopotamian and Roman systems used place value.', false],
                    ['Chinese rod system used 0 as a circle, while Hindu used a blank space.', false],
                ],
                'solution' => "Step 1: Mesopotamian — base-60 (1, 60, 3600...); blanks initially, later a middle placeholder (not at the end).\nStep 2: Mayan — almost base-20 (1, 20, 360, 7200...); seashell placeholder for 0.\nStep 3: Chinese rod — base-10 (1, 10, 100...); alternating Zongs and Hengs with blank space for 0.\nStep 4: Hindu — base-10 (1, 10, 100...); 0 used both as a positional digit everywhere and as a number.\nAnswer: Mesopotamian: base-60, middle placeholder only; Mayan: 1,20,360, seashell 0; Chinese: base-10, blank space; Hindu: base-10, 0 as full digit & number.",
            ],
            [
                'name' => '[Board S3] Q35. Show step-by-step how to convert the base-10 number 25 into (a) base-8, (b) base-5, (c) base-4, and (d) base-2.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 31 (base-8), (b) 100 (base-5), (c) 121 (base-4), (d) 11001 (base-2)', true],
                    ['(a) 31 (base-8), (b) 100 (base-5), (c) 112 (base-4), (d) 10011 (base-2)', false],
                    ['(a) 13 (base-8), (b) 100 (base-5), (c) 121 (base-4), (d) 11001 (base-2)', false],
                    ['(a) 31 (base-8), (b) 50 (base-5), (c) 121 (base-4), (d) 11011 (base-2)', false],
                ],
                'solution' => "Step 1: Base-8: 25 = 3×8^1 + 1×8^0 -> 31.\nStep 2: Base-5: 25 = 1×5^2 + 0×5^1 + 0×5^0 -> 100.\nStep 3: Base-4: 25 = 1×16 + 2×4 + 1×1 -> 121.\nStep 4: Base-2: 25 = 16 + 8 + 1 -> 11001.\nAnswer: (a) 31 (base-8), (b) 100 (base-5), (c) 121 (base-4), (d) 11001 (base-2)",
            ],

            // Section E: 3 Case Study Questions (4 marks each)
            [
                'name' => '[Board S3] Q36. Case Study — Ancient Tally Bones: Archaeologists found the Lebombo bone (29 notches, ~44,000 years old) in South Africa and the Ishango bone (20,000–35,000 years old) in DR Congo. Why do scientists think the Lebombo bone may have served as a lunar calendar?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Because it has 29 notches, matching the ~29.5-day lunar month cycle.', true],
                    ['Because it is written in Mesopotamian base-60 numerals.', false],
                    ['Because 29 is the Roman landmark number.', false],
                    ['Because it has 365 notches.', false],
                ],
                'solution' => "Step 1: Early humans tracked passing days to predict new moon and full moon events.\nStep 2: A lunar cycle lasts about 29 days, matching the 29 notches on the Lebombo bone.\nAnswer: Because it has 29 notches, matching the ~29.5-day lunar month cycle.",
            ],
            [
                'name' => '[Board S3] Q37. Case Study — Evolution of Digits: Chapter 3 shows a chart of how the shapes of digits 0–9 evolved over centuries. Which sequence correctly traces the historical path of our digit shapes?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Brahmi -> Hindu (Gwalior) -> Sanskrit-Devanagari -> West/East Arabic -> 11th c. Apices -> 15th/16th c. modern shapes', true],
                    ['Roman -> Greek -> Brahmi -> Mesopotamian -> Modern shapes', false],
                    ['Mayan -> Chinese -> Roman -> Modern shapes', false],
                    ['16th c. Dürer -> Brahmi -> Arabic -> Devanagari', false],
                ],
                'solution' => "Step 1: According to the evolution chart on p. 50, digits progressed from Brahmi to Hindu (Gwalior), then Sanskrit-Devanagari, then West/East Arabic, 11th-century Apices, and 15th/16th-century European print forms.\nAnswer: Brahmi -> Hindu (Gwalior) -> Sanskrit-Devanagari -> West/East Arabic -> 11th c. Apices -> 15th/16th c. modern shapes",
            ],
            [
                'name' => '[Board S3] Q38. Case Study — Base-10 Egyptian Multiplication: An Egyptian scribe wants to multiply (3 coils + 2 coils + 2 heel bones + 2 strokes = 522) by 10, and also multiply (1 lotus + 1 heel bone = 1010) by 10. What are the two results?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['5220 and 10,100 (1 finger + 1 coil)', true],
                    ['522 and 1010', false],
                    ['5220 and 1100', false],
                    ['52,200 and 101,000', false],
                ],
                'solution' => "Step 1: 522 × 10 = 5220 (each landmark shifts up one power of 10).\nStep 2: (10^3 + 10) × 10 = 10^4 + 10^2 = 10,100 (1 finger + 1 coil).\nAnswer: 5220 and 10,100 (1 finger + 1 coil)",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'A Story of Numbers, Board Set-3',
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
