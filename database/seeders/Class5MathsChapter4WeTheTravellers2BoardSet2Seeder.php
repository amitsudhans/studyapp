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

class Class5MathsChapter4WeTheTravellers2BoardSet2Seeder extends Seeder
{
    public function run(): void
    {
        $admin = User::whereHas('profile', fn ($q) => $q->where('type', 3))->first()
            ?? User::find(2);
        $syllabus = Syllabus::firstOrCreate(['name' => 'CBSE/NCERT']);
        $standard = Standard::firstOrCreate(
            ['name' => 'Class 5', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Chapter 4: We the Travellers — II', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
            ['syllabus_id' => $syllabus->id]
        );

        $secA = 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)';
        $secB = 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)';
        $secC = 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)';
        $secD = 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)';
        $secE = 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)';

        $questions = [
            // Section A: 18 MCQs + 2 Assertion–Reason (1 mark each)
            [
                'name' => '[Board S2] Q1. Group 1 has (5, 7, 12, 15) with sum 39, and Group 2 has (9, 11, 13, 14) with sum 47. Which swap makes both sums equal to 43?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Swap 5 and 9 (or 7 and 11)', true],
                    ['Swap 5 and 14', false],
                    ['Swap 12 and 13', false],
                    ['Swap 15 and 9', false],
                ],
                'solution' => "Step 1: Difference is 8, so we need +4 in Group 1 and −4 in Group 2: 9 − 5 = 4.\nAnswer: Swap 5 and 9 (or 7 and 11)",
            ],
            [
                'name' => '[Board S2] Q2. Which vehicle typically carries the largest fuel tank capacity (about 5,000 litres)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Motorbike', false],
                    ['Car', false],
                    ['Lorry', false],
                    ['Train', true],
                ],
                'solution' => "Step 1: Page 43 states 5,000 litres for a train.\nAnswer: Train",
            ],
            [
                'name' => '[Board S2] Q3. Find the sum: 15 + 79.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['84', false],
                    ['94', true],
                    ['95', false],
                    ['104', false],
                ],
                'solution' => "Step 1: 15 + 80 − 1 = 94.\nAnswer: 94",
            ],
            [
                'name' => '[Board S2] Q4. If 189 + 98 = 287, then 287 − 189 equals:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['89', false],
                    ['98', true],
                    ['189', false],
                    ['100', false],
                ],
                'solution' => "Step 1: 287 − 189 = 98.\nAnswer: 98",
            ],
            [
                'name' => '[Board S2] Q5. Find 93 − 35.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['58', true],
                    ['68', false],
                    ['52', false],
                    ['48', false],
                ],
                'solution' => "Step 1: 93 − 35 = 58.\nAnswer: 58",
            ],
            [
                'name' => '[Board S2] Q6. The sum of any 4 consecutive numbers (like 1+2+3+4 = 10) is always:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Odd', false],
                    ['Even', true],
                    ['A multiple of 4', false],
                    ['Prime', false],
                ],
                'solution' => "Step 1: Two odd + two even = even.\nAnswer: Even",
            ],
            [
                'name' => '[Board S2] Q7. Find 67 + 68 + 69 without direct column addition.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['194', false],
                    ['204', true],
                    ['201', false],
                    ['214', false],
                ],
                'solution' => "Step 1: 3 × 68 = 204.\nAnswer: 204",
            ],
            [
                'name' => '[Board S2] Q8. Add 238 + 367.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['595', false],
                    ['605', true],
                    ['615', false],
                    ['505', false],
                ],
                'solution' => "Step 1: 238 + 367 = 605.\nAnswer: 605",
            ],
            [
                'name' => '[Board S2] Q9. Which two numbers from [5,205; 6,220; 7,095; 8,455; 4,840] have a sum closest to 10,000?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5,205 and 4,840 (= 10,045)', true],
                    ['5,205 and 6,220', false],
                    ['4,840 and 6,220', false],
                    ['7,095 and 4,840', false],
                ],
                'solution' => "Step 1: 5,205 + 4,840 = 10,045 (only 45 away from 10,000).\nAnswer: 5,205 and 4,840 (= 10,045)",
            ],
            [
                'name' => '[Board S2] Q10. Subtract: 15,324 − 11,780.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3,544', true],
                    ['3,644', false],
                    ['4,544', false],
                    ['3,554', false],
                ],
                'solution' => "Step 1: 15,324 − 11,780 = 3,544.\nAnswer: 3,544",
            ],
            [
                'name' => '[Board S2] Q11. Fill in the blank: 666 + ___ = 1,000.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['333', false],
                    ['334', true],
                    ['444', false],
                    ['344', false],
                ],
                'solution' => "Step 1: 1,000 − 666 = 334.\nAnswer: 334",
            ],
            [
                'name' => '[Board S2] Q12. Quickly compute: 144 − 9.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['134', false],
                    ['135', true],
                    ['136', false],
                    ['145', false],
                ],
                'solution' => "Step 1: 144 − 10 + 1 = 135.\nAnswer: 135",
            ],
            [
                'name' => '[Board S2] Q13. Which of these is NOT a palindrome number?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['363', false],
                    ['404', false],
                    ['1,001', false],
                    ['1,200', true],
                ],
                'solution' => "Step 1: 1,200 reversed is 0021 (21) != 1200.\nAnswer: 1,200",
            ],
            [
                'name' => '[Board S2] Q14. Adding 2 to an odd number like 23 gives:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['An even number', false],
                    ['Another odd number (25)', true],
                    ['Zero', false],
                    ['A multiple of 10', false],
                ],
                'solution' => "Step 1: Odd + 2 leaves the 1 unpaired dot unchanged, so it stays odd.\nAnswer: Another odd number (25)",
            ],
            [
                'name' => '[Board S2] Q15. How many numbers in [297, 498, 724, 100, 199, 789, 49, 6893, 846, 111, 222, 1023] are EVEN?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4', false],
                    ['5', true],
                    ['6', false],
                    ['7', false],
                ],
                'solution' => "Step 1: 498, 724, 100, 846, 222 are even (5 numbers).\nAnswer: 5",
            ],
            [
                'name' => '[Board S2] Q16. Add: 50,050 + 55,000.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1,05,050', true],
                    ['1,00,050', false],
                    ['1,05,500', false],
                    ['95,050', false],
                ],
                'solution' => "Step 1: 50,050 + 55,000 = 1,05,050.\nAnswer: 1,05,050",
            ],
            [
                'name' => '[Board S2] Q17. Subtract: 65,447 − 47,299.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['18,148', true],
                    ['18,248', false],
                    ['17,148', false],
                    ['19,148', false],
                ],
                'solution' => "Step 1: 65,447 − 47,299 = 18,148.\nAnswer: 18,148",
            ],
            [
                'name' => '[Board S2] Q18. What is the total of 777 + 77,777?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['78,454', false],
                    ['78,554', true],
                    ['78,544', false],
                    ['77,554', false],
                ],
                'solution' => "Step 1: 77,777 + 777 = 78,554.\nAnswer: 78,554",
            ],
            [
                'name' => '[Board S2] Q19. Assertion (A): The sum of an odd number and an even number is always odd.\nReason (R): An even number has all dots paired, while an odd number has 1 unpaired dot that remains unpaired when combined.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: The single leftover dot from the odd number stays unpaired.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => '[Board S2] Q20. Assertion (A): Switching on a torch 23 times (starting from OFF) leaves it ON.\nReason (R): Odd-numbered presses (1st, 3rd, 5th, ..., 23rd) turn the torch ON.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 23 is odd, so the torch is ON.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S2] Q21. Add: (a) 38 + 35; and (b) 69 + 20.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 73; (b) 89', true],
                    ['(a) 72; (b) 89', false],
                    ['(a) 73; (b) 79', false],
                    ['(a) 63; (b) 89', false],
                ],
                'solution' => "Step 1: 38 + 35 = 73; 69 + 20 = 89.\nAnswer: (a) 73; (b) 89",
            ],
            [
                'name' => '[Board S2] Q22. Write the two subtraction sentences that follow from 78 + 164 = 242.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['242 − 78 = 164 and 242 − 164 = 78', true],
                    ['164 − 78 = 86 and 242 + 78 = 320', false],
                    ['242 − 78 = 154 and 242 − 164 = 88', false],
                    ['78 − 164 = 242 and 164 − 78 = 242', false],
                ],
                'solution' => "Step 1: Subtract either addend from the sum.\nAnswer: 242 − 78 = 164 and 242 − 164 = 78",
            ],
            [
                'name' => '[Board S2] Q23. Subtract: (a) 56 − 18; and (b) 70 − 43.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 38; (b) 27', true],
                    ['(a) 48; (b) 37', false],
                    ['(a) 38; (b) 33', false],
                    ['(a) 32; (b) 27', false],
                ],
                'solution' => "Step 1: 56 − 18 = 38; 70 − 43 = 27.\nAnswer: (a) 38; (b) 27",
            ],
            [
                'name' => '[Board S2] Q24. Find: (a) 187 − 99; and (b) 247 − 99.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 88; (b) 148', true],
                    ['(a) 89; (b) 149', false],
                    ['(a) 87; (b) 147', false],
                    ['(a) 98; (b) 158', false],
                ],
                'solution' => "Step 1: Subtract 100 and add 1: 88 and 148.\nAnswer: (a) 88; (b) 148",
            ],
            [
                'name' => '[Board S2] Q25. Add: (a) 2,009 + 7,388; and (b) 56 + 56,789.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 9,397; (b) 56,845', true],
                    ['(a) 9,387; (b) 56,835', false],
                    ['(a) 9,497; (b) 56,845', false],
                    ['(a) 9,397; (b) 56,745', false],
                ],
                'solution' => "Step 1: 2,009 + 7,388 = 9,397; 56 + 56,789 = 56,845.\nAnswer: (a) 9,397; (b) 56,845",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S2] Q26. Find the sums: (a) 1,234 + 12,345; (b) 46,120 + 12,890; and (c) 1,749 + 17,490.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 13,579; (b) 59,010; (c) 19,239', true],
                    ['(a) 13,579; (b) 58,010; (c) 19,239', false],
                    ['(a) 13,479; (b) 59,010; (c) 18,239', false],
                    ['(a) 13,579; (b) 59,000; (c) 19,139', false],
                ],
                'solution' => "Step 1: Align digits by place value and add.\nAnswer: (a) 13,579; (b) 59,010; (c) 19,239",
            ],
            [
                'name' => '[Board S2] Q27. Find 2 numbers among [5,205; 6,220; 7,095; 8,455; 4,840] whose sum is closest to: (a) 15,000; and (b) 16,000.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 6,220 + 8,455 (= 14,675); (b) 7,095 + 8,455 (= 15,550)', true],
                    ['(a) 7,095 + 8,455; (b) 6,220 + 8,455', false],
                    ['(a) 5,205 + 8,455; (b) 5,205 + 7,095', false],
                    ['(a) 6,220 + 7,095; (b) 4,840 + 8,455', false],
                ],
                'solution' => "Step 1: 6,220 + 8,455 = 14,675 (325 away from 15,000 vs 550 for 7,095+8,455).\nStep 2: 7,095 + 8,455 = 15,550 (closest to 16,000).\nAnswer: (a) 6,220 + 8,455 (= 14,675); (b) 7,095 + 8,455 (= 15,550)",
            ],
            [
                'name' => '[Board S2] Q28. Subtract: (a) 4,578 − 2,222; (b) 123 − 12; and (c) 826 − 752.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 2,356; (b) 111; (c) 74', true],
                    ['(a) 2,346; (b) 111; (c) 84', false],
                    ['(a) 2,356; (b) 101; (c) 74', false],
                    ['(a) 2,256; (b) 111; (c) 64', false],
                ],
                'solution' => "Step 1: 4,578 − 2,222 = 2,356; 123 − 12 = 111; 826 − 752 = 74.\nAnswer: (a) 2,356; (b) 111; (c) 74",
            ],
            [
                'name' => '[Board S2] Q29. Use the consecutive-number pattern to find: (a) 24 + 25 + 26 + 27; and (b) 237 + 238 + 239 + 240 + 241 + 242.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 102; (b) 1,437', true],
                    ['(a) 100; (b) 1,434', false],
                    ['(a) 104; (b) 1,440', false],
                    ['(a) 102; (b) 1,427', false],
                ],
                'solution' => "Step 1: (25+26)×2 = 102.\nStep 2: (239+240)×3 = 479×3 = 1,437.\nAnswer: (a) 102; (b) 1,437",
            ],
            [
                'name' => '[Board S2] Q30. List ALL palindrome numbers between 900 and 1,200.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['909, 919, 929, 939, 949, 959, 969, 979, 989, 999, 1001, 1111 (12 numbers)', true],
                    ['909, 919, 929, 999, 1001 (5 numbers)', false],
                    ['909, 919, 929, 939, 949, 959, 969, 979, 989, 999 (10 numbers)', false],
                    ['1001, 1111, 1221 (3 numbers)', false],
                ],
                'solution' => "Step 1: 9d9 (10 numbers) plus 4-digit palindromes 1001 and 1111.\nAnswer: 909, 919, 929, 939, 949, 959, 969, 979, 989, 999, 1001, 1111 (12 numbers)",
            ],
            [
                'name' => '[Board S2] Q31. Why does Group 1 (11, 15, 19, 23; sum 68) and Group 2 (13, 17, 21, 25; sum 76) require TWO swaps instead of one to make their sums equal?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Difference is 8 (need +4 in Group 1), but every swap between the groups changes Group 1 by 2, 6, or 10 (never 4); two +2 swaps (e.g. 11↔13 and 15↔17) give 72 each', true],
                    ['Because 68 and 76 are odd numbers', false],
                    ['One swap of 11 and 15 already makes both sums 72', false],
                    ['Because the sums can never be made equal', false],
                ],
                'solution' => "Step 1: All numbers in Group 1 are 2 less than corresponding numbers in Group 2, so two +2 swaps give +4.\nAnswer: Difference is 8 (need +4 in Group 1), but every swap between the groups changes Group 1 by 2, 6, or 10 (never 4); two +2 swaps (e.g. 11↔13 and 15↔17) give 72 each",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S2] Q32. Write the subtraction and addition sentences that follow from each: (a) 462 + 839 = 1,301; (b) 921 − 137 = 784; and (c) 824 − 234 = 590.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 1301−462=839, 1301−839=462; (b) 784+137=921, 921−784=137; (c) 590+234=824, 824−590=234', true],
                    ['(a) 839−462=377; (b) 921+137=1058; (c) 824+234=1058', false],
                    ['(a) 1301−462=849; (b) 784+137=911; (c) 590+234=814', false],
                    ['Only addition sentences exist for (b) and (c)', false],
                ],
                'solution' => "Step 1: Each addition gives two subtraction facts; each subtraction gives one addition and one subtraction fact.\nAnswer: (a) 1301−462=839, 1301−839=462; (b) 784+137=921, 921−784=137; (c) 590+234=824, 824−590=234",
            ],
            [
                'name' => '[Board S2] Q33. Solve all 5 additions from page 56: (a) 26,444 + 71,111; (b) 777 + 888; (c) 1,234 + 1,234; (d) 5,922 + 9,221; and (e) 4,321 + 8,765.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 97,555; (b) 1,665; (c) 2,468; (d) 15,143; (e) 13,086', true],
                    ['(a) 97,555; (b) 1,565; (c) 2,468; (d) 15,143; (e) 12,086', false],
                    ['(a) 96,555; (b) 1,665; (c) 2,458; (d) 14,143; (e) 13,086', false],
                    ['(a) 97,555; (b) 1,665; (c) 2,468; (d) 15,043; (e) 13,186', false],
                ],
                'solution' => "Step 1: Compute each sum with regrouping where needed.\nAnswer: (a) 97,555; (b) 1,665; (c) 2,468; (d) 15,143; (e) 13,086",
            ],
            [
                'name' => '[Board S2] Q34. Solve all 5 subtractions from page 56: (a) 458 − 226; (b) 7,777 − 4,449; (c) 12,345 − 1,234; (d) 56,789 − 56; and (e) 87,326 − 11,111.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 232; (b) 3,328; (c) 11,111; (d) 56,733; (e) 76,215', true],
                    ['(a) 232; (b) 3,338; (c) 11,111; (d) 56,733; (e) 76,215', false],
                    ['(a) 222; (b) 3,328; (c) 11,101; (d) 56,723; (e) 76,215', false],
                    ['(a) 232; (b) 3,328; (c) 11,111; (d) 56,743; (e) 75,215', false],
                ],
                'solution' => "Step 1: Compute each difference by aligning place values.\nAnswer: (a) 232; (b) 3,328; (c) 11,111; (d) 56,733; (e) 76,215",
            ],
            [
                'name' => '[Board S2] Q35. Explain the parity rules for addition using paired arrangements (page 54): (i) Even + Even; (ii) Odd + Odd; and (iii) Odd + Even.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) Even + Even = Even (no unpaired dots); (ii) Odd + Odd = Even (two single dots pair up); (iii) Odd + Even = Odd (1 dot stays unpaired)', true],
                    ['(i) Even + Even = Odd; (ii) Odd + Odd = Odd; (iii) Odd + Even = Even', false],
                    ['All three sums are always even', false],
                    ['All three sums are always odd', false],
                ],
                'solution' => "Step 1: Pairing dots shows why Odd + Odd = Even while Odd + Even = Odd.\nAnswer: (i) Even + Even = Even (no unpaired dots); (ii) Odd + Odd = Even (two single dots pair up); (iii) Odd + Even = Odd (1 dot stays unpaired)",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S2] Q36. Case Study 1 — Longest Roads & Sea Routes (Pages 46–50):\nThe Talon–Sagres road is 15,150 km, Cairo–Cape Town highway is 10,228 km, and Mumbai–Chennai sea route is 2,700 km.\n(i) How much longer is Talon–Sagres than Cairo–Cape Town?\n(ii) If a ship from Mumbai has travelled 1,083 km to Cochin, how far is Chennai?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 4,922 km; (ii) 1,617 km', true],
                    ['(i) 4,822 km; (ii) 1,617 km', false],
                    ['(i) 4,922 km; (ii) 1,517 km', false],
                    ['(i) 5,922 km; (ii) 1,627 km', false],
                ],
                'solution' => "Step 1: 15,150 − 10,228 = 4,922 km.\nStep 2: 2,700 − 1,083 = 1,617 km.\nAnswer: (i) 4,922 km; (ii) 1,617 km",
            ],
            [
                'name' => "[Board S2] Q37. Case Study 2 — Raghu’s Torch (Pages 54–55):\nRaghu starts with his grandfather’s torch OFF. He presses the switch once (ON), twice (OFF), three times (ON), and so on.\n(i) Will the torch be ON or OFF after the 23rd press?\n(ii) For which press numbers is the torch OFF?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) ON; (ii) Even number of presses (2, 4, 6, ...)', true],
                    ['(i) OFF; (ii) Odd number of presses', false],
                    ['(i) ON; (ii) Multiples of 5 only', false],
                    ['(i) OFF; (ii) Even number of presses', false],
                ],
                'solution' => "Step 1: Odd presses → ON; Even presses → OFF.\nAnswer: (i) ON; (ii) Even number of presses (2, 4, 6, ...)",
            ],
            [
                'name' => "[Board S2] Q38. Case Study 3 — Piku’s 100 & 1,000 Trick (Pages 51–52):\nSukanta learns to complement numbers to 100 or 1,000 by first making 99 or 999 and adding 1.\n(i) What number added to 32 gives 100?\n(ii) What numbers added to 180 and 760 give 1,000?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 68; (ii) 820 and 240', true],
                    ['(i) 67; (ii) 819 and 239', false],
                    ['(i) 68; (ii) 720 and 340', false],
                    ['(i) 78; (ii) 820 and 240', false],
                ],
                'solution' => "Step 1: 32 + 68 = 100; 180 + 820 = 1,000; 760 + 240 = 1,000.\nAnswer: (i) 68; (ii) 820 and 240",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'We the Travellers — II, Board Set-2',
            $questions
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
