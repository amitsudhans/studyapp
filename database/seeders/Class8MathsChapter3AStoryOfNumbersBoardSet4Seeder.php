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

class Class8MathsChapter3AStoryOfNumbersBoardSet4Seeder extends Seeder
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
                'name' => '[Board S4] Q1. Around 2000 years ago, in which country did the modern written decimal digits 0 through 9 originate?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['India', true],
                    ['Rome', false],
                    ['Egypt', false],
                    ['Mesopotamia', false],
                ],
                'solution' => "Step 1: The digits 0 through 9 and the decimal place-value system originated in India around 2000 years ago.\nAnswer: India",
            ],
            [
                'name' => '[Board S4] Q2. Which mathematician-astronomer praised the Indian system of ten symbols as placing "arithmetic foremost among useful inventions"?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Pierre-Simon Laplace', true],
                    ['Al-Khwārizmī', false],
                    ['Fibonacci', false],
                    ['Aryabhata', false],
                ],
                'solution' => "Step 1: Pierre-Simon Laplace (1749–1827) is quoted on p. 50 praising India's ten-symbol place-value invention.\nAnswer: Pierre-Simon Laplace",
            ],
            [
                'name' => '[Board S4] Q3. By which century did the Indian numerals finally become indispensable and widely adopted across Europe?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['17th century', true],
                    ['8th century', false],
                    ['3rd century', false],
                    ['11th century', false],
                ],
                'solution' => "Step 1: After Fibonacci's advocacy (~1200 CE), Roman numerals resisted for centuries until the European Renaissance and 17th century.\nAnswer: 17th century",
            ],
            [
                'name' => '[Board S4] Q4. What are reference numbers like I, V, X, L, C, D, M in the Roman system called in Chapter 3?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Landmark numbers', true],
                    ['Placeholders', false],
                    ['Sexagesimal digits', false],
                    ['Tally notches', false],
                ],
                'solution' => "Step 1: Numbers that serve as anchor/reference points with their own symbol or name are called landmark numbers.\nAnswer: Landmark numbers",
            ],
            [
                'name' => '[Board S4] Q5. In the Bakairi (South America) counting-in-twos system (1 = tokale, 2 = ahage), how is 5 represented?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['ahage ahage ahage', true],
                    ['ahage ahage tokale', false],
                    ['ukasar-ukasar-urapon', false],
                    ['t\'oa-t\'oa-t\'a', false],
                ],
                'solution' => "Step 1: From the map on p. 56: Bakairi uses 1 = tokale, 2 = ahage, 3 = ahage tokale, 4 = ahage ahage tokale, 5 = ahage ahage ahage.\nAnswer: ahage ahage ahage",
            ],
            [
                'name' => '[Board S4] Q6. Which earlier number system did the Roman numeral system evolve out of around the 8th century BCE?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Ancient Greek number system', true],
                    ['Mayan number system', false],
                    ['Chinese rod system', false],
                    ['Hindu number system', false],
                ],
                'solution' => "Step 1: As noted on p. 59, the Roman system evolved out of the ancient Greek number system around the 8th century BCE.\nAnswer: Ancient Greek number system",
            ],
            [
                'name' => '[Board S4] Q7. What is the Hindu-Arabic value of the Roman numeral MMCMXCIX?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2999', true],
                    ['2499', false],
                    ['3001', false],
                    ['1999', false],
                ],
                'solution' => "Step 1: MM = 2000, CM = 900, XC = 90, IX = 9.\nStep 2: 2000 + 900 + 90 + 9 = 2999.\nAnswer: 2999",
            ],
            [
                'name' => '[Board S4] Q8. On the 11th-century decimal abacus, what value did a single counter placed ABOVE a horizontal line contribute?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5 times that line’s power of 10', true],
                    ['10 times that line’s power of 10', false],
                    ['2 times that line’s power of 10', false],
                    ['0', false],
                ],
                'solution' => "Step 1: A counter above a line contributed 5 units of that line (e.g., 5 above the 1s line + 1 on the 1s line = 6).\nAnswer: 5 times that line’s power of 10",
            ],
            [
                'name' => '[Board S4] Q9. In the Egyptian system, what is 324 written as a sum of landmark numbers?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['100 + 100 + 100 + 10 + 10 + 4', true],
                    ['300 + 20 + 4', false],
                    ['1000 + 100 + 10 + 4', false],
                    ['3 × 60 + 24', false],
                ],
                'solution' => "Step 1: Egyptian numerals group by 100s, 10s, and 1s: 324 = 100 + 100 + 100 + 10 + 10 + 1 + 1 + 1 + 1 (3 coils, 2 heel bones, 4 strokes).\nAnswer: 100 + 100 + 100 + 10 + 10 + 4",
            ],
            [
                'name' => '[Board S4] Q10. What is the general form of the landmark numbers of any base-n number system?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['n^0 = 1, n, n^2, n^3, ...', true],
                    ['n, 2n, 3n, 4n, ...', false],
                    ['1, 5, 10, 50, 100, ...', false],
                    ['0, n, 2n, ...', false],
                ],
                'solution' => "Step 1: By definition, the first landmark is 1 = n^0, and each next landmark is n times the previous: n^0, n^1, n^2, n^3, ...\nAnswer: n^0 = 1, n, n^2, n^3, ...",
            ],
            [
                'name' => '[Board S4] Q11. In the base-5 system (circle = 125, hexagon = 25, square = 5, triangle = 1), what is 137?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 circle, 2 squares, 2 triangles', true],
                    ['1 circle, 1 hexagon, 2 triangles', false],
                    ['2 circles, 2 squares, 2 triangles', false],
                    ['5 hexagons, 2 squares, 2 triangles', false],
                ],
                'solution' => "Step 1: 137 = 125 + 5 + 5 + 1 + 1 = 1 circle + 2 squares + 2 triangles.\nAnswer: 1 circle, 2 squares, 2 triangles",
            ],
            [
                'name' => '[Board S4] Q12. Which everyday measurement still reflects the Mesopotamian base-60 (sexagesimal) system?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 hour = 60 minutes and 1 minute = 60 seconds', true],
                    ['1 metre = 100 centimetres', false],
                    ['1 week = 7 days', false],
                    ['1 dozen = 12 items', false],
                ],
                'solution' => "Step 1: Our time units (60 minutes per hour, 60 seconds per minute) are a direct legacy of Mesopotamian base-60.\nAnswer: 1 hour = 60 minutes and 1 minute = 60 seconds",
            ],
            [
                'name' => '[Board S4] Q13. In the Mesopotamian system, what is the maximum number of times any power of 60 can occur before regrouping to the next power?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['59', true],
                    ['60', false],
                    ['9', false],
                    ['19', false],
                ],
                'solution' => "Step 1: In base-60, symbols 1–59 are used; 60 of any power regroup into 1 of the next higher power of 60.\nAnswer: 59",
            ],
            [
                'name' => '[Board S4] Q14. In the Mayan system, why did scholars think the third landmark number was 360 instead of 400?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['It may have been linked to their calendars (~360 days)', true],
                    ['Because 20 × 20 = 360', false],
                    ['Because they did not know how to multiply by 20', false],
                    ['Because they copied Roman numerals', false],
                ],
                'solution' => "Step 1: As noted on p. 76, scholars think 360 (= 20 × 18) was chosen because of its closeness to the solar calendar.\nAnswer: It may have been linked to their calendars (~360 days)",
            ],
            [
                'name' => '[Board S4] Q15. In Chinese rod numerals, which places are represented by Zongs (vertical rods)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Units, hundreds, tens of thousands (even powers of 10)', true],
                    ['Tens, thousands, hundreds of thousands (odd powers of 10)', false],
                    ['Only units', false],
                    ['Powers of 60', false],
                ],
                'solution' => "Step 1: Zongs represent 10^0, 10^2, 10^4, ... (units, hundreds, ten-thousands), while Hengs represent 10^1, 10^3, 10^5, ...\nAnswer: Units, hundreds, tens of thousands (even powers of 10)",
            ],
            [
                'name' => '[Board S4] Q16. What is the Hindu-Arabic value of the Mayan numeral with 1 in 360s, 0 (seashell) in 20s, and 1 in 1s?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['361', true],
                    ['401', false],
                    ['21', false],
                    ['381', false],
                ],
                'solution' => "Step 1: 1 × 360 + 0 × 20 + 1 × 1 = 361.\nAnswer: 361",
            ],
            [
                'name' => '[Board S4] Q17. Why did ancient Indians most likely choose base 10 for the Hindu number system?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Because humans have 10 fingers for counting', true],
                    ['Because a year has 10 days', false],
                    ['Because Roman numerals had 10 symbols', false],
                    ['Because 10 is the largest prime number', false],
                ],
                'solution' => "Step 1: Humans have 10 fingers, making base-10 natural for finger counting.\nAnswer: Because humans have 10 fingers for counting",
            ],
            [
                'name' => '[Board S4] Q18. What is the base-10 value of the base-5 numeral 100?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['25', true],
                    ['100', false],
                    ['10', false],
                    ['5', false],
                ],
                'solution' => "Step 1: 100 in base-5 = 1 × 5^2 + 0 × 5^1 + 0 × 5^0 = 25.\nAnswer: 25",
            ],
            [
                'name' => '[Board S4] Q19. Assertion (A): A place value system can represent infinitely many numbers using only finitely many symbols. Reason (R): The position of each symbol determines which power of the base it multiplies.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', true],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is true but Reason (R) is false.', false],
                    ['Assertion (A) is false but Reason (R) is true.', false],
                ],
                'solution' => "Step 1: Unlike the Egyptian system that needed new symbols for each power of 10, a positional system reuses a finite set of digits by letting position encode the power of the base.\nStep 2: Both A and R are true and R explains A.\nAnswer: Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).",
            ],
            [
                'name' => '[Board S4] Q20. Assertion (A): In Chinese rod numerals, there was a dedicated symbol for 0 just like in the Hindu system. Reason (R): Chinese rod numerals alternated between Zongs and Hengs.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', false],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is true but Reason (R) is false.', false],
                    ['Assertion (A) is false but Reason (R) is true.', true],
                ],
                'solution' => "Step 1: Chinese rod numerals left a blank space for zero rather than using a symbol for 0, so Assertion (A) is false.\nStep 2: They did alternate between Zongs and Hengs, so Reason (R) is true.\nAnswer: Assertion (A) is false but Reason (R) is true.",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S4] Q21. Write the Roman numerals for (a) 302 and (b) 1222.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) CCCII, (b) MCCXXII', true],
                    ['(a) CCXII, (b) MCCXXII', false],
                    ['(a) CCCII, (b) MDCCXXII', false],
                    ['(a) CCCII, (b) MCCXII', false],
                ],
                'solution' => "Step 1: 302 = 300 + 2 = CCCII.\nStep 2: 1222 = 1000 + 200 + 20 + 2 = MCCXXII.\nAnswer: (a) CCCII, (b) MCCXXII",
            ],
            [
                'name' => '[Board S4] Q22. In the Mayan system, what is the value of (3) in the 20s place and (17) in the 1s place?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['77', true],
                    ['57', false],
                    ['37', false],
                    ['317', false],
                ],
                'solution' => "Step 1: 3 × 20 + 17 × 1 = 60 + 17 = 77.\nAnswer: 77",
            ],
            [
                'name' => '[Board S4] Q23. Write the Egyptian landmark decompositions for 1111 and 2660.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['1111 = 1000+100+10+1; 2660 = 2×1000+6×100+6×10', true],
                    ['1111 = 1000+111; 2660 = 26×100+60', false],
                    ['1111 = 1000+100+10+1; 2660 = 2×1000+6×100+6×1', false],
                    ['1111 = 1×100+1×10+1; 2660 = 2×1000+6×100+6×10', false],
                ],
                'solution' => "Step 1: 1111 = 1000 + 100 + 10 + 1.\nStep 2: 2660 = 2×1000 + 6×100 + 6×10.\nAnswer: 1111 = 1000+100+10+1; 2660 = 2×1000+6×100+6×10",
            ],
            [
                'name' => '[Board S4] Q24. Convert the base-10 number 19 into (a) base-8 and (b) base-5.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 23 (base-8), (b) 34 (base-5)', true],
                    ['(a) 32 (base-8), (b) 43 (base-5)', false],
                    ['(a) 23 (base-8), (b) 14 (base-5)', false],
                    ['(a) 19 (base-8), (b) 34 (base-5)', false],
                ],
                'solution' => "Step 1: Base-8: 19 = 2 × 8 + 3 -> 23.\nStep 2: Base-5: 19 = 3 × 5 + 4 -> 34.\nAnswer: (a) 23 (base-8), (b) 34 (base-5)",
            ],
            [
                'name' => '[Board S4] Q25. Give two reasons why the term "Arabic numerals" is historically inaccurate for the digits 0–9.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['They originated in India (~2000 years ago), and Arab scholars like Al-Khwārizmī themselves called them "Hindu numerals".', true],
                    ['They originated in Rome and were banned in Arabia.', false],
                    ['Fibonacci invented them in Italy.', false],
                    ['They were created in 19th-century Europe.', false],
                ],
                'solution' => "Step 1: The decimal digits 0–9 originated and developed in India.\nStep 2: Arab scholars (Al-Khwārizmī, Al-Kindi) called them 'Hindu numerals'; Europeans only called them 'Arabic' because they learned them via Arab texts.\nAnswer: They originated in India (~2000 years ago), and Arab scholars like Al-Khwārizmī themselves called them \"Hindu numerals\".",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S4] Q26. Represent 50, 293, and 651 in the base-5 system using landmark values 625, 125, 25, 5, 1.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['50 = 2×25; 293 = 2×125+1×25+3×5+3×1; 651 = 1×625+1×25+1×1', true],
                    ['50 = 1×25+5×5; 293 = 2×125+1×25+3×5+3×1; 651 = 1×625+1×25+1×1', false],
                    ['50 = 2×25; 293 = 2×125+2×25; 651 = 1×625+5×5+1×1', false],
                    ['50 = 2×25; 293 = 2×125+1×25+3×5+3×1; 651 = 5×125+26×1', false],
                ],
                'solution' => "Step 1: 50 = 2 × 25.\nStep 2: 293 = 2×125 + 1×25 + 3×5 + 3×1.\nStep 3: 651 = 1×625 + 1×25 + 1×1.\nAnswer: 50 = 2×25; 293 = 2×125+1×25+3×5+3×1; 651 = 1×625+1×25+1×1",
            ],
            [
                'name' => '[Board S4] Q27. Using the Mesopotamian base-60 groupings, express: (i) 200, (ii) 640, and (iii) 7530.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) 3×60+20, (ii) 10×60+40, (iii) 2×3600+5×60+30', true],
                    ['(i) 3×60+20, (ii) 10×60+40, (iii) 2×3600+30×60+5', false],
                    ['(i) 2×60+80, (ii) 10×60+40, (iii) 2×3600+5×60+30', false],
                    ['(i) 3×60+20, (ii) 1×360+40, (iii) 2×3600+5×60+30', false],
                ],
                'solution' => "Step 1: 200 = 3×60 + 20.\nStep 2: 640 = 10×60 + 40.\nStep 3: 7530 = 2×3600 + 5×60 + 30.\nAnswer: (i) 3×60+20, (ii) 10×60+40, (iii) 2×3600+5×60+30",
            ],
            [
                'name' => '[Board S4] Q28. Add CCXXXII + CCCCXIII and LXXXVII + LXXVIII in Roman numerals without converting to Hindu numerals.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['DCXLV and CLXV', true],
                    ['DCXLV and CLXVI', false],
                    ['DCLXV and CLXV', false],
                    ['DCXVL and CXLV', false],
                ],
                'solution' => "Step 1: CCXXXII + CCCCXIII -> 6 Cs (D+C), 4 Xs (XL), 5 Is (V) = DCXLV.\nStep 2: LXXXVII + LXXVIII -> 2 Ls (C), 5 Xs (L), 2 Vs (X), 5 Is (V) = CLXV.\nAnswer: DCXLV and CLXV",
            ],
            [
                'name' => '[Board S4] Q29. Write the Egyptian products: (i) 10 × 10^2, (ii) 10^2 × 10^2, (iii) 10^3 × 10^2.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) 10^3 (lotus), (ii) 10^4 (finger), (iii) 10^5 (tadpole/frog)', true],
                    ['(i) 10^2, (ii) 10^4, (iii) 10^6', false],
                    ['(i) 10^3, (ii) 10^3, (iii) 10^5', false],
                    ['(i) 10^4, (ii) 10^5, (iii) 10^6', false],
                ],
                'solution' => "Step 1: (i) 10^1 × 10^2 = 10^3 (lotus).\nStep 2: (ii) 10^2 × 10^2 = 10^4 (finger).\nStep 3: (iii) 10^3 × 10^2 = 10^5 (tadpole/frog).\nAnswer: (i) 10^3 (lotus), (ii) 10^4 (finger), (iii) 10^5 (tadpole/frog)",
            ],
            [
                'name' => '[Board S4] Q30. In the Gumulgal system (urapon = 1, ukasar = 2), represent numbers 1 to 6 and state what any number > 6 is called.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1: urapon, 2: ukasar, 3: ukasar-urapon, 4: ukasar-ukasar, 5: ukasar-ukasar-urapon, 6: ukasar-ukasar-ukasar; >6: ras', true],
                    ['1: ukasar, 2: urapon, 3: urapon-ukasar, 4: urapon-urapon, 5: ras, 6: ras-urapon', false],
                    ['1: xa, 2: t\'oa, 3: \'quo, 4: t\'oa-t\'oa, 5: t\'oa-t\'oa-t\'a, 6: t\'oa-t\'oa-t\'oa; >6: ras', false],
                    ['1: tokale, 2: ahage, 3: ahage tokale, 4: ahage ahage, 5: ahage ahage tokale, 6: ras', false],
                ],
                'solution' => "Step 1: Gumulgal counts in 2s using ukasar (2) and urapon (1).\nStep 2: 1=urapon, 2=ukasar, 3=ukasar-urapon, 4=ukasar-ukasar, 5=ukasar-ukasar-urapon, 6=ukasar-ukasar-ukasar.\nStep 3: Any number greater than 6 is called ras.\nAnswer: 1: urapon, 2: ukasar, 3: ukasar-urapon, 4: ukasar-ukasar, 5: ukasar-ukasar-urapon, 6: ukasar-ukasar-ukasar; >6: ras",
            ],
            [
                'name' => '[Board S4] Q31. Why is it useful in daily life and professions (science, computing, accounting) to have the Hindu number system with 0?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['It enables unambiguous writing of arbitrarily large numbers and fast, uniform arithmetic and computation.', true],
                    ['It limits numbers to 10^7 like the Egyptian system.', false],
                    ['It avoids using place value.', false],
                    ['It requires a different symbol for every power of 10.', false],
                ],
                'solution' => "Step 1: With only 10 digits (0–9) and place value, any quantity can be written clearly without ambiguity.\nStep 2: Standard algorithms for +, −, ×, ÷ power commerce, accounting, engineering, science, and modern computing.\nAnswer: It enables unambiguous writing of arbitrarily large numbers and fast, uniform arithmetic and computation.",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S4] Q32. Compare the three early counting methods from Section 3.1: (a) sticks/pebbles, (b) English letters a–z, and (c) Roman numerals I–XX, discussing whether each is unending and convenient for large collections.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Sticks: unending but inconvenient for large collections; Letters a–z: convenient to count but stops at 26; Roman: uses landmarks, efficient up to a point, needs more symbols for huge numbers.', true],
                    ['All three are unending and equally convenient for millions of objects.', false],
                    ['Letters a–z can count infinitely without combining letters.', false],
                    ['Sticks are the most compact way to write 1,000,000.', false],
                ],
                'solution' => "Step 1: Method 1 (sticks) is unending, as you can always add another stick, but impractical for large collections.\nStep 2: Method 2 (letters a–z) is easy to recite verbally, but stops at 26 unless strings are extended.\nStep 3: Method 3 (Roman numerals) introduces landmark symbols (I, V, X, L, C, D, M), much more compact than sticks, yet still cannot represent arbitrarily large numbers without inventing new symbols.\nAnswer: Sticks: unending but inconvenient for large collections; Letters a–z: convenient to count but stops at 26; Roman: uses landmarks, efficient up to a point, needs more symbols for huge numbers.",
            ],
            [
                'name' => '[Board S4] Q33. Explain the Mayan number system: (i) its landmark numbers, (ii) its three symbols, (iii) how numbers are arranged vertically, and (iv) convert 77, 100, and 361 into Mayan positions.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Landmarks: 1, 20, 360, 7200...; Symbols: seashell=0, dot=1, bar=5; Vertical bottom-to-top; 77=(3,17), 100=(5,0), 361=(1,0,1).', true],
                    ['Landmarks: 1, 10, 100; Symbols: wedge=1, corner=10; Horizontal; 77=(7,7), 100=(1,0,0).', false],
                    ['Landmarks: 1, 20, 400; No symbol for 0; 100 cannot be written.', false],
                    ['Landmarks: 1, 60, 3600; Vertical; 361=(6,1).', false],
                ],
                'solution' => "Step 1: Landmarks: 1, 20, 360 (20×18), 7200 (20^2×18), ...\nStep 2: Symbols: seashell = 0, dot = 1, bar = 5 (for 1–19).\nStep 3: Arranged vertically from bottom (1s) to top (higher landmarks).\nStep 4: 77 = 3×20 + 17×1; 100 = 5×20 + 0×1; 361 = 1×360 + 0×20 + 1×1.\nAnswer: Landmarks: 1, 20, 360, 7200...; Symbols: seashell=0, dot=1, bar=5; Vertical bottom-to-top; 77=(3,17), 100=(5,0), 361=(1,0,1).",
            ],
            [
                'name' => '[Board S4] Q34. Perform the Egyptian addition 9608 + 507 and explain why no Egyptian numeral ever needs 10 or more copies of a single symbol.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Sum = 10,115 (1 finger, 1 coil, 1 heel bone, 5 strokes); whenever 10 of a symbol appear, they regroup into 1 of the next landmark.', true],
                    ['Sum = 9,115; up to 20 copies of a symbol are allowed.', false],
                    ['Sum = 10,115; 10 ones regroup into 1 hundred.', false],
                    ['Sum = 10,015; symbols never regroup.', false],
                ],
                'solution' => "Step 1: 9608 + 507 gives 9 thousands, 11 hundreds, 0 tens, 15 ones.\nStep 2: Regroup 15 ones = 1 ten + 5 ones.\nStep 3: Regroup 11 hundreds = 1 thousand + 1 hundred, making 10 thousands = 1 ten-thousand (finger).\nStep 4: Final result = 10,115. No symbol reaches 10 copies because 10 of any landmark equals 1 of the next landmark.\nAnswer: Sum = 10,115 (1 finger, 1 coil, 1 heel bone, 5 strokes); whenever 10 of a symbol appear, they regroup into 1 of the next landmark.",
            ],
            [
                'name' => '[Board S4] Q35. Convert the base-10 number 100 into (a) base-8, (b) base-5, (c) base-4, and (d) base-2.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 144 (base-8), (b) 400 (base-5), (c) 1210 (base-4), (d) 1100100 (base-2)', true],
                    ['(a) 144 (base-8), (b) 400 (base-5), (c) 1210 (base-4), (d) 110010 (base-2)', false],
                    ['(a) 124 (base-8), (b) 400 (base-5), (c) 1210 (base-4), (d) 1100100 (base-2)', false],
                    ['(a) 144 (base-8), (b) 200 (base-5), (c) 1220 (base-4), (d) 1100100 (base-2)', false],
                ],
                'solution' => "Step 1: Base-8: 100 = 1×64 + 4×8 + 4×1 -> 144.\nStep 2: Base-5: 100 = 4×25 + 0×5 + 0×1 -> 400.\nStep 3: Base-4: 100 = 1×64 + 2×16 + 1×4 + 0×1 -> 1210.\nStep 4: Base-2: 100 = 64 + 32 + 4 -> 1100100.\nAnswer: (a) 144 (base-8), (b) 400 (base-5), (c) 1210 (base-4), (d) 1100100 (base-2)",
            ],

            // Section E: 3 Case Study Questions (4 marks each)
            [
                'name' => '[Board S4] Q36. Case Study — Mesopotamian Ambiguity: In a tablet without a zero placeholder, the same symbol for 12 (one 10-wedge + two 1-wedges) could represent 12, 602, or 36,002. Explain why!',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['12 = 12×1; 602 = 10×60 + 2×1; 36,002 = 10×3600 + 0×60 + 2×1 — without clear spacing or 0, all show a 10-wedge followed by two 1-wedges.', true],
                    ['Because 12, 602, and 36,002 are numerically equal in base-60.', false],
                    ['Because Mesopotamians had no symbol for 10.', false],
                    ['Because 60^2 equals 600 in Mesopotamian math.', false],
                ],
                'solution' => "Step 1: 12 has 10 + 2 in the 1s place.\nStep 2: 602 = 10 × 60 + 2 has 10 in the 60s place and 2 in the 1s place.\nStep 3: 36,002 = 10 × 3600 + 0 × 60 + 2 has 10 in the 3600s place, an empty 60s place, and 2 in the 1s place.\nStep 4: Without uniform spacing or a zero symbol, all three look like a 10-wedge next to two 1-wedges.\nAnswer: 12 = 12×1; 602 = 10×60 + 2×1; 36,002 = 10×3600 + 0×60 + 2×1 — without clear spacing or 0, all show a 10-wedge followed by two 1-wedges.",
            ],
            [
                'name' => '[Board S4] Q37. Case Study — Roman Daredevil Contest: Suppose a Roman contestant is asked to multiply V × L and L × D without converting to Hindu numerals. What are the two products?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['V × L = CCL (250) and L × D = 25 Ms (25,000)', true],
                    ['V × L = CL (150) and L × D = MMD (2500)', false],
                    ['V × L = CCL (250) and L × D = MMD (2500)', false],
                    ['V × L = LV (55) and L × D = LD (550)', false],
                ],
                'solution' => "Step 1: V × L = 5 × 50 = 250 = CCL.\nStep 2: L × D = 50 × 500 = 25,000 = M repeated 25 times.\nAnswer: V × L = CCL (250) and L × D = 25 Ms (25,000)",
            ],
            [
                'name' => '[Board S4] Q38. Case Study — Base-4 Number System: A student creates a base-4 system with ∟ = 1, Δ = 4, □ = 16. Write 12, 13, 14, and 16 in this system.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['12 = ΔΔΔ, 13 = ΔΔΔ∟, 14 = ΔΔΔ∟∟, 16 = □', true],
                    ['12 = □, 13 = □∟, 14 = □∟∟, 16 = ΔΔΔΔ', false],
                    ['12 = ΔΔΔ, 13 = ΔΔΔ∟, 14 = ΔΔΔ∟∟, 16 = ΔΔΔΔ', false],
                    ['12 = ΔΔ∟∟, 13 = ΔΔΔ, 14 = ΔΔΔ∟, 16 = □', false],
                ],
                'solution' => "Step 1: 12 = 3 × 4 = ΔΔΔ.\nStep 2: 13 = 3 × 4 + 1 = ΔΔΔ∟.\nStep 3: 14 = 3 × 4 + 2 = ΔΔΔ∟∟.\nStep 4: 16 = 4^2 = □.\nAnswer: 12 = ΔΔΔ, 13 = ΔΔΔ∟, 14 = ΔΔΔ∟∟, 16 = □",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'A Story of Numbers, Board Set-4',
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
