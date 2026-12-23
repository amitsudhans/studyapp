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

class Class5MathsChapter4WeTheTravellers2BoardSet4Seeder extends Seeder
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
                'name' => '[Board S4] Q1. Typical fuel tank capacity of cars mentioned on page 43 is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5 to 15 litres', false],
                    ['15 to 50 litres', true],
                    ['150 to 500 litres', false],
                    ['5,000 litres', false],
                ],
                'solution' => "Step 1: Cars hold 15 to 50 litres.\nAnswer: 15 to 50 litres",
            ],
            [
                'name' => '[Board S4] Q2. Find the sum: 28 + 75.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['93', false],
                    ['103', true],
                    ['113', false],
                    ['105', false],
                ],
                'solution' => "Step 1: 28 + 75 = 103.\nAnswer: 103",
            ],
            [
                'name' => '[Board S4] Q3. If 46 + 21 = 67, then 67 − 46 equals:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['21', true],
                    ['46', false],
                    ['67', false],
                    ['25', false],
                ],
                'solution' => "Step 1: 67 − 46 = 21.\nAnswer: 21",
            ],
            [
                'name' => '[Board S4] Q4. Find: 65 − 18.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['43', false],
                    ['47', true],
                    ['53', false],
                    ['57', false],
                ],
                'solution' => "Step 1: 65 − 18 = 47.\nAnswer: 47",
            ],
            [
                'name' => '[Board S4] Q5. What is the difference between two successive sums of 4 consecutive numbers (like 1+2+3+4 = 10 and 2+3+4+5 = 14)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', false],
                    ['3', false],
                    ['4', true],
                    ['5', false],
                ],
                'solution' => "Step 1: 14 − 10 = 4 (and 18 − 14 = 4).\nAnswer: 4",
            ],
            [
                'name' => '[Board S4] Q6. Find 24 + 25 + 26 + 27 without direct column addition.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['92', false],
                    ['102', true],
                    ['104', false],
                    ['98', false],
                ],
                'solution' => "Step 1: (25 + 26) × 2 = 51 × 2 = 102.\nAnswer: 102",
            ],
            [
                'name' => '[Board S4] Q7. Add: 46,120 + 12,890.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['58,010', false],
                    ['59,010', true],
                    ['59,110', false],
                    ['58,910', false],
                ],
                'solution' => "Step 1: 46,120 + 12,890 = 59,010.\nAnswer: 59,010",
            ],
            [
                'name' => '[Board S4] Q8. What is the total distance of the road trip Delhi → Mumbai (1,600 km) → Goa (590 km) → Hyderabad (670 km) → Puri (1,055 km)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3,815 km', false],
                    ['3,915 km', true],
                    ['3,925 km', false],
                    ['4,015 km', false],
                ],
                'solution' => "Step 1: 1,600 + 590 + 670 + 1,055 = 3,915 km.\nAnswer: 3,915 km",
            ],
            [
                'name' => '[Board S4] Q9. Which two numbers from [5,205; 6,220; 7,095; 8,455; 4,840] have a sum closest to 16,000?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7,095 and 8,455 (= 15,550)', true],
                    ['6,220 and 8,455 (= 14,675)', false],
                    ['5,205 and 8,455', false],
                    ['4,840 and 8,455', false],
                ],
                'solution' => "Step 1: 7,095 + 8,455 = 15,550 is the largest possible pair sum and closest to 16,000.\nAnswer: 7,095 and 8,455 (= 15,550)",
            ],
            [
                'name' => '[Board S4] Q10. Subtract: 77,777 − 777.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['77,000', true],
                    ['70,000', false],
                    ['77,700', false],
                    ['76,000', false],
                ],
                'solution' => "Step 1: 77,777 − 777 = 77,000.\nAnswer: 77,000",
            ],
            [
                'name' => '[Board S4] Q11. Fill in the blank: 4,103 + ___ = 10,000.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5,896', false],
                    ['5,897', true],
                    ['5,997', false],
                    ['6,897', false],
                ],
                'solution' => "Step 1: 10,000 − 4,103 = 5,897.\nAnswer: 5,897",
            ],
            [
                'name' => '[Board S4] Q12. Quickly compute: 247 − 99.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['147', false],
                    ['148', true],
                    ['149', false],
                    ['158', false],
                ],
                'solution' => "Step 1: 247 − 100 + 1 = 148.\nAnswer: 148",
            ],
            [
                'name' => '[Board S4] Q13. Which of the following is a palindrome number between 900 and 1,200?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['990', false],
                    ['1,001', true],
                    ['1,100', false],
                    ['1,010', false],
                ],
                'solution' => "Step 1: 1,001 reads the same backwards and forwards.\nAnswer: 1,001",
            ],
            [
                'name' => '[Board S4] Q14. In a 3×3 grid using 1–9 once each with every row and column in DECREASING order (page 53), which number must be at the top-left corner?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1', false],
                    ['5', false],
                    ['9', true],
                    ['3', false],
                ],
                'solution' => "Step 1: Decreasing left-to-right and top-to-bottom forces the largest number (9) at top-left.\nAnswer: 9",
            ],
            [
                'name' => '[Board S4] Q15. Which of these sums is ODD?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12 + 6', false],
                    ['13 + 9', false],
                    ['7 + 12', true],
                    ['18 + 2', false],
                ],
                'solution' => "Step 1: Odd + Even = Odd (7 + 12 = 19).\nAnswer: 7 + 12",
            ],
            [
                'name' => '[Board S4] Q16. Add: 26,444 + 71,111.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['97,555', true],
                    ['96,555', false],
                    ['97,455', false],
                    ['98,555', false],
                ],
                'solution' => "Step 1: 26,444 + 71,111 = 97,555.\nAnswer: 97,555",
            ],
            [
                'name' => '[Board S4] Q17. Subtract: 7,777 − 4,449.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3,328', true],
                    ['3,338', false],
                    ['3,228', false],
                    ['3,318', false],
                ],
                'solution' => "Step 1: 7,777 − 4,449 = 3,328.\nAnswer: 3,328",
            ],
            [
                'name' => '[Board S4] Q18. In the Math Metric Mela (page 56), Chittoor printed 18,225 certificates and 18,104 students attended. How many certificates were in excess?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['111', false],
                    ['121', true],
                    ['221', false],
                    ['131', false],
                ],
                'solution' => "Step 1: 18,225 − 18,104 = 121.\nAnswer: 121",
            ],
            [
                'name' => '[Board S4] Q19. Assertion (A): 1,234 + 12,345 = 13,579.\nReason (R): Aligning Ones under Ones, Tens under Tens, and so on adds corresponding place values without regrouping here.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 01,234 + 12,345 = 13,579.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => '[Board S4] Q20. Assertion (A): In Group 1 (1, 2, 7, 9) and Group 2 (3, 4, 5, 9), swapping 2 and 5 does NOT make the sums equal.\nReason (R): Swapping 2 and 5 changes Group 1 from 19 to 22 and Group 2 from 21 to 18.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 19 + 3 = 22 and 21 − 3 = 18, which are not equal.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S4] Q21. Add: (a) 46 + 99; and (b) 76 + 28.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 145; (b) 104', true],
                    ['(a) 135; (b) 94', false],
                    ['(a) 145; (b) 114', false],
                    ['(a) 146; (b) 104', false],
                ],
                'solution' => "Step 1: 46 + 99 = 145; 76 + 28 = 104.\nAnswer: (a) 145; (b) 104",
            ],
            [
                'name' => '[Board S4] Q22. Fill in the blanks: If 189 + 98 = 287, then 287 − 98 = ___ and 287 − 189 = ___.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['189 and 98', true],
                    ['98 and 189', false],
                    ['287 and 98', false],
                    ['100 and 89', false],
                ],
                'solution' => "Step 1: 287 − 98 = 189; 287 − 189 = 98.\nAnswer: 189 and 98",
            ],
            [
                'name' => '[Board S4] Q23. Subtract: (a) 56 − 18; and (b) 93 − 35.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 38; (b) 58', true],
                    ['(a) 48; (b) 68', false],
                    ['(a) 38; (b) 68', false],
                    ['(a) 36; (b) 58', false],
                ],
                'solution' => "Step 1: 56 − 18 = 38; 93 − 35 = 58.\nAnswer: (a) 38; (b) 58",
            ],
            [
                'name' => '[Board S4] Q24. Find: (a) 5,555 + ___ = 10,000; and (b) 763 − 99 = ___.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 4,445; (b) 664', true],
                    ['(a) 4,444; (b) 663', false],
                    ['(a) 5,445; (b) 664', false],
                    ['(a) 4,445; (b) 674', false],
                ],
                'solution' => "Step 1: 10,000 − 5,555 = 4,445; 763 − 99 = 664.\nAnswer: (a) 4,445; (b) 664",
            ],
            [
                'name' => '[Board S4] Q25. Add: (a) 777 + 888; and (b) 1,234 + 1,234.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 1,665; (b) 2,468', true],
                    ['(a) 1,565; (b) 2,468', false],
                    ['(a) 1,665; (b) 2,458', false],
                    ['(a) 1,655; (b) 2,368', false],
                ],
                'solution' => "Step 1: 777 + 888 = 1,665; 1,234 + 1,234 = 2,468.\nAnswer: (a) 1,665; (b) 2,468",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S4] Q26. Find: (a) 1,855 + 1,862; (b) 21,880 + 38,900; and (c) 50,050 + 55,000.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 3,717; (b) 60,780; (c) 1,05,050', true],
                    ['(a) 3,617; (b) 60,780; (c) 1,05,050', false],
                    ['(a) 3,717; (b) 59,780; (c) 1,00,050', false],
                    ['(a) 3,717; (b) 60,680; (c) 1,05,500', false],
                ],
                'solution' => "Step 1: 3,717; 60,780; 1,05,050.\nAnswer: (a) 3,717; (b) 60,780; (c) 1,05,050",
            ],
            [
                'name' => '[Board S4] Q27. Subtract: (a) 2,700 − 1,083; (b) 15,150 − 10,228; and (c) 15,324 − 11,780.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 1,617; (b) 4,922; (c) 3,544', true],
                    ['(a) 1,617; (b) 4,822; (c) 3,544', false],
                    ['(a) 1,517; (b) 4,922; (c) 3,644', false],
                    ['(a) 1,627; (b) 4,922; (c) 3,554', false],
                ],
                'solution' => "Step 1: 1,617; 4,922; 3,544.\nAnswer: (a) 1,617; (b) 4,922; (c) 3,544",
            ],
            [
                'name' => '[Board S4] Q28. Using the consecutive-numbers shortcut, find: (a) 67 + 68 + 69; (b) 48 + 49 + 50 + 51 + 52; and (c) 24 + 25 + 26 + 27.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 204; (b) 250; (c) 102', true],
                    ['(a) 201; (b) 245; (c) 100', false],
                    ['(a) 204; (b) 255; (c) 104', false],
                    ['(a) 194; (b) 250; (c) 102', false],
                ],
                'solution' => "Step 1: 3×68 = 204; 5×50 = 250; 2×(25+26) = 102.\nAnswer: (a) 204; (b) 250; (c) 102",
            ],
            [
                'name' => '[Board S4] Q29. Solve Namita’s subtraction problems: (a) 67 − 9; (b) 144 − 9; and (c) 877 − ___ = 99.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 58; (b) 135; (c) 778', true],
                    ['(a) 57; (b) 134; (c) 777', false],
                    ['(a) 58; (b) 135; (c) 777', false],
                    ['(a) 59; (b) 136; (c) 778', false],
                ],
                'solution' => "Step 1: 67−9=58; 144−9=135; 877−99=778.\nAnswer: (a) 58; (b) 135; (c) 778",
            ],
            [
                'name' => '[Board S4] Q30. Explain what happens when you add 2 to an even number (18) and when you add 2 to an odd number (23) using paired dots.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Adding 2 adds one full pair, so 18 stays even (20, 0 unpaired) and 23 stays odd (25, 1 unpaired)', true],
                    ['Adding 2 turns an odd number into an even number', false],
                    ['Adding 2 turns an even number into an odd number', false],
                    ['Both become multiples of 10', false],
                ],
                'solution' => "Step 1: Adding 2 adds one complete pair without changing whether 0 or 1 dot is left over.\nAnswer: Adding 2 adds one full pair, so 18 stays even (20, 0 unpaired) and 23 stays odd (25, 1 unpaired)",
            ],
            [
                'name' => '[Board S4] Q31. From the mountain table on page 55, list the 5 Himalayan peaks above 8,000 m that Priyanka Mohite climbed, from highest to lowest.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Everest (8,848 m) > Kanchenjunga (8,586 m) > Lhotse (8,516 m) > Makalu (8,485 m) > Annapurna I (8,091 m)', true],
                    ['Everest > Lhotse > Kanchenjunga > Makalu > Annapurna I', false],
                    ['Kanchenjunga > Everest > Makalu > Lhotse > Annapurna I', false],
                    ['Everest > Kanchenjunga > Makalu > Lhotse > Kilimanjaro', false],
                ],
                'solution' => "Step 1: Order the 5 peaks > 8,000 m: 8,848 > 8,586 > 8,516 > 8,485 > 8,091.\nAnswer: Everest (8,848 m) > Kanchenjunga (8,586 m) > Lhotse (8,516 m) > Makalu (8,485 m) > Annapurna I (8,091 m)",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S4] Q32. Mary starts from Kolkata with ₹12,540, spends ₹3,275 on food/expenses, receives ₹4,900 from her uncle, spends ₹2,645 on her train ticket, and ₹1,275 on souvenirs. Show step-by-step how much money she is left with.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Total money = ₹17,440; Total spent = ₹7,195; Left = ₹10,245', true],
                    ['Total money = ₹17,440; Total spent = ₹6,195; Left = ₹11,245', false],
                    ['Total money = ₹16,440; Total spent = ₹7,195; Left = ₹9,245', false],
                    ['Total money = ₹17,440; Total spent = ₹7,295; Left = ₹10,145', false],
                ],
                'solution' => "Step 1: 12,540 + 4,900 = ₹17,440.\nStep 2: 3,275 + 2,645 + 1,275 = ₹7,195.\nStep 3: 17,440 − 7,195 = ₹10,245.\nAnswer: Total money = ₹17,440; Total spent = ₹7,195; Left = ₹10,245",
            ],
            [
                'name' => '[Board S4] Q33. A school council raised ₹70,500 and plans to spend ₹39,785 (Maths Lab), ₹9,545 (library books), and ₹19,548 (sports equipment). Estimate first, then compute the exact total and remaining balance.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Estimate ≈ 40,000+10,000+20,000 = ₹70,000 (enough); Exact total = ₹68,878; Balance = ₹1,622', true],
                    ['Estimate ≈ ₹75,000 (not enough); Exact total = ₹69,878; Balance = ₹622', false],
                    ['Exact total = ₹68,878; Short by ₹1,622', false],
                    ['Exact total = ₹67,878; Balance = ₹2,622', false],
                ],
                'solution' => "Step 1: Rounding to nearest 1,000 gives 40k+10k+20k = ₹70,000 < ₹70,500.\nStep 2: Exact = ₹68,878; 70,500 − 68,878 = ₹1,622.\nAnswer: Estimate ≈ 40,000+10,000+20,000 = ₹70,000 (enough); Exact total = ₹68,878; Balance = ₹1,622",
            ],
            [
                'name' => '[Board S4] Q34. For the 4 pairs of numbers among [5,205; 6,220; 7,095; 8,455; 4,840] closest to (a) 10,000, (b) 15,000, (c) 13,000, and (d) 16,000 (page 48 Q3), state the best pair and its sum for each.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 5,205+4,840=10,045; (b) 6,220+8,455=14,675; (c) 4,840+8,455=13,295; (d) 7,095+8,455=15,550', true],
                    ['(a) 5,205+6,220=11,425; (b) 7,095+8,455=15,550; (c) 5,205+7,095=12,300; (d) 6,220+8,455=14,675', false],
                    ['(a) 5,205+4,840=10,045; (b) 7,095+8,455=15,550; (c) 6,220+7,095=13,315; (d) 7,095+8,455=15,550', false],
                    ['(a) 4,840+6,220=11,060; (b) 6,220+8,455=14,675; (c) 4,840+8,455=13,295; (d) 8,455+5,205=13,660', false],
                ],
                'solution' => "Step 1: Compare distances from each target: 10,045 (45 away), 14,675 (325 away), 13,295 (295 away), 15,550 (450 away).\nAnswer: (a) 5,205+4,840=10,045; (b) 6,220+8,455=14,675; (c) 4,840+8,455=13,295; (d) 7,095+8,455=15,550",
            ],
            [
                'name' => '[Board S4] Q35. Solve all 5 word/number problems from page 56: (a) 5,922 + 9,221; (b) 4,321 + 8,765; (c) 50,050 + 55,000; (d) 65,447 − 47,299; and (e) Sachin Tendulkar’s runs if Virat Kohli (27,599) has 6,758 less.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 15,143; (b) 13,086; (c) 1,05,050; (d) 18,148; (e) 34,357 runs', true],
                    ['(a) 15,143; (b) 13,086; (c) 1,05,050; (d) 18,248; (e) 20,841 runs', false],
                    ['(a) 14,143; (b) 12,086; (c) 1,00,050; (d) 18,148; (e) 34,357 runs', false],
                    ['(a) 15,133; (b) 13,186; (c) 1,05,050; (d) 17,148; (e) 33,357 runs', false],
                ],
                'solution' => "Step 1: Compute each sum/difference and add 27,599 + 6,758 = 34,357.\nAnswer: (a) 15,143; (b) 13,086; (c) 1,05,050; (d) 18,148; (e) 34,357 runs",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S4] Q36. Case Study 1 — Ambrish’s Dairy Purchases (Page 56):\nAmbrish saved ₹92,375 over a year. He buys a cow (₹26,000), a goat (₹17,000), and a milking machine (₹19,873).\n(i) What is the total cost of the three items?\n(ii) How much money does he still have left?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) ₹62,873; (ii) ₹29,502', true],
                    ['(i) ₹63,873; (ii) ₹28,502', false],
                    ['(i) ₹62,873; (ii) ₹30,502', false],
                    ['(i) ₹61,873; (ii) ₹29,502', false],
                ],
                'solution' => "Step 1: 26,000 + 17,000 + 19,873 = ₹62,873.\nStep 2: 92,375 − 62,873 = ₹29,502.\nAnswer: (i) ₹62,873; (ii) ₹29,502",
            ],
            [
                'name' => "[Board S4] Q37. Case Study 2 — Fuel & Minibus (Pages 43–44):\nA lorry with 28 litres of fuel gets 75 litres more. A minibus with 18 litres left is refuelled until its meter reads 65 litres.\n(i) What is the lorry’s total fuel?\n(ii) How much fuel was filled in the minibus?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 103 litres; (ii) 47 litres', true],
                    ['(i) 93 litres; (ii) 47 litres', false],
                    ['(i) 103 litres; (ii) 57 litres', false],
                    ['(i) 113 litres; (ii) 43 litres', false],
                ],
                'solution' => "Step 1: 28 + 75 = 103 litres.\nStep 2: 65 − 18 = 47 litres.\nAnswer: (i) 103 litres; (ii) 47 litres",
            ],
            [
                'name' => "[Board S4] Q38. Case Study 3 — Palindromes (Page 53):\nNitin studies palindrome numbers like 22, 363, 404, and 8,558.\n(i) What is the smallest 3-digit palindrome number?\n(ii) How many palindrome numbers are there between 900 and 1,200?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 101; (ii) 12 numbers (909 to 999, plus 1001 and 1111)', true],
                    ['(i) 111; (ii) 10 numbers', false],
                    ['(i) 100; (ii) 12 numbers', false],
                    ['(i) 101; (ii) 11 numbers', false],
                ],
                'solution' => "Step 1: Smallest 3-digit palindrome = 101.\nStep 2: 909..999 (10) + 1001 + 1111 = 12.\nAnswer: (i) 101; (ii) 12 numbers (909 to 999, plus 1001 and 1111)",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'We the Travellers — II, Board Set-4',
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
