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

class Class5MathsChapter4WeTheTravellers2BoardSet3Seeder extends Seeder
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
                'name' => '[Board S3] Q1. Group 1 has (77, 78, 79, 80) with sum 314, and Group 2 has (81, 82, 83, 84) with sum 330. What is the minimum number of swaps needed to make their sums equal to 322?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 swap', false],
                    ['2 swaps (e.g., 77↔81 and 78↔82)', true],
                    ['3 swaps', false],
                    ['4 swaps', false],
                ],
                'solution' => "Step 1: Maximum single swap adds only 7, whereas +8 is needed, so 2 swaps of +4 each (77↔81 and 78↔82) are required.\nAnswer: 2 swaps (e.g., 77↔81 and 78↔82)",
            ],
            [
                'name' => '[Board S3] Q2. Why should we save fuel and consider electric vehicles (page 43)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Fuel is a limited resource and saving it cuts down pollution', true],
                    ['Fuel is unlimited and never pollutes', false],
                    ['Electric vehicles use more petrol', false],
                    ['Trains do not carry passengers', false],
                ],
                'solution' => "Step 1: Fuel is limited and reducing its use helps conserve resources and reduce pollution.\nAnswer: Fuel is a limited resource and saving it cuts down pollution",
            ],
            [
                'name' => '[Board S3] Q3. Add: 5 + 89.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['93', false],
                    ['94', true],
                    ['95', false],
                    ['84', false],
                ],
                'solution' => "Step 1: 5 + 89 = 94.\nAnswer: 94",
            ],
            [
                'name' => '[Board S3] Q4. If 872 − 672 = 200, then 200 + ___ = 872.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['200', false],
                    ['672', true],
                    ['872', false],
                    ['472', false],
                ],
                'solution' => "Step 1: 200 + 672 = 872.\nAnswer: 672",
            ],
            [
                'name' => '[Board S3] Q5. Subtract: 57 − 11.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['45', false],
                    ['46', true],
                    ['47', false],
                    ['68', false],
                ],
                'solution' => "Step 1: 57 − 11 = 46.\nAnswer: 46",
            ],
            [
                'name' => '[Board S3] Q6. Which of these is a list of consecutive numbers?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2, 4, 6, 8', false],
                    ['29, 30, 31, 32', true],
                    ['10, 20, 30, 40', false],
                    ['1, 3, 5, 7', false],
                ],
                'solution' => "Step 1: Consecutive numbers follow in order without skipping any number.\nAnswer: 29, 30, 31, 32",
            ],
            [
                'name' => '[Board S3] Q7. What is the difference between two successive sums of 3 consecutive numbers (like 1+2+3 = 6 and 2+3+4 = 9)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', false],
                    ['3', true],
                    ['4', false],
                    ['6', false],
                ],
                'solution' => "Step 1: 9 − 6 = 3 (and 12 − 9 = 3).\nAnswer: 3",
            ],
            [
                'name' => '[Board S3] Q8. Add: 878 + 8,789.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9,567', false],
                    ['9,667', true],
                    ['9,657', false],
                    ['8,667', false],
                ],
                'solution' => "Step 1: 878 + 8,789 = 9,667.\nAnswer: 9,667",
            ],
            [
                'name' => '[Board S3] Q9. Which two numbers among [5,205; 6,220; 7,095; 8,455; 4,840] have a sum closest to 13,000?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4,840 and 8,455 (= 13,295)', true],
                    ['5,205 and 7,095 (= 12,300)', false],
                    ['5,205 and 6,220', false],
                    ['6,220 and 8,455', false],
                ],
                'solution' => "Step 1: 4,840 + 8,455 = 13,295 (295 away vs 315 away for 6,220 + 7,095 = 13,315).\nAnswer: 4,840 and 8,455 (= 13,295)",
            ],
            [
                'name' => '[Board S3] Q10. Subtract: 613 − 154.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['449', false],
                    ['459', true],
                    ['469', false],
                    ['559', false],
                ],
                'solution' => "Step 1: 613 − 154 = 459.\nAnswer: 459",
            ],
            [
                'name' => '[Board S3] Q11. Fill in the blank: 400 + ___ = 1,000.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['500', false],
                    ['600', true],
                    ['700', false],
                    ['400', false],
                ],
                'solution' => "Step 1: 1,000 − 400 = 600.\nAnswer: 600",
            ],
            [
                'name' => '[Board S3] Q12. Quickly compute: 67 − 9.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['57', false],
                    ['58', true],
                    ['59', false],
                    ['68', false],
                ],
                'solution' => "Step 1: 67 − 10 + 1 = 58.\nAnswer: 58",
            ],
            [
                'name' => '[Board S3] Q13. How many palindrome numbers exist strictly between 100 and 200?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9', false],
                    ['10', true],
                    ['11', false],
                    ['12', false],
                ],
                'solution' => "Step 1: 101, 111, 121, 131, 141, 151, 161, 171, 181, 191 → 10 numbers.\nAnswer: 10",
            ],
            [
                'name' => '[Board S3] Q14. Adding 2 to an even number like 18 gives:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['An odd number', false],
                    ['An even number (20)', true],
                    ['Zero', false],
                    ['A prime number', false],
                ],
                'solution' => "Step 1: Even + 2 = Even.\nAnswer: An even number (20)",
            ],
            [
                'name' => '[Board S3] Q15. Which of the following numbers is ODD?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['498', false],
                    ['846', false],
                    ['222', false],
                    ['1,023', true],
                ],
                'solution' => "Step 1: 1,023 ends in 3, so it is odd.\nAnswer: 1,023",
            ],
            [
                'name' => '[Board S3] Q16. Subtract: 878 − 52.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['816', false],
                    ['826', true],
                    ['836', false],
                    ['726', false],
                ],
                'solution' => "Step 1: 878 − 52 = 826.\nAnswer: 826",
            ],
            [
                'name' => '[Board S3] Q17. Subtract: 749 − 222.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['517', false],
                    ['527', true],
                    ['537', false],
                    ['427', false],
                ],
                'solution' => "Step 1: 749 − 222 = 527.\nAnswer: 527",
            ],
            [
                'name' => '[Board S3] Q18. Add: 12 + 123.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['125', false],
                    ['135', true],
                    ['145', false],
                    ['243', false],
                ],
                'solution' => "Step 1: 12 + 123 = 135.\nAnswer: 135",
            ],
            [
                'name' => '[Board S3] Q19. Assertion (A): 29, 30, 31, 32 are consecutive numbers.\nReason (R): They follow one another in order without skipping any number.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Consecutive numbers increase by 1 each step.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => '[Board S3] Q20. Assertion (A): 5,423 − 423 = 5,000.\nReason (R): Subtracting the hundreds, tens, and ones digits (423) leaves 5 thousands (5,000).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 5,423 = 5,000 + 423, so subtracting 423 leaves 5,000.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S3] Q21. Find: (a) 23 − 19; and (b) 49 − 21.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 4; (b) 28', true],
                    ['(a) 5; (b) 28', false],
                    ['(a) 4; (b) 18', false],
                    ['(a) 6; (b) 27', false],
                ],
                'solution' => "Step 1: 23 − 19 = 4; 49 − 21 = 28.\nAnswer: (a) 4; (b) 28",
            ],
            [
                'name' => '[Board S3] Q22. Find: (a) 84 − 23; and (b) 65 − 47.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 61; (b) 18', true],
                    ['(a) 61; (b) 28', false],
                    ['(a) 51; (b) 18', false],
                    ['(a) 62; (b) 19', false],
                ],
                'solution' => "Step 1: 84 − 23 = 61; 65 − 47 = 18.\nAnswer: (a) 61; (b) 18",
            ],
            [
                'name' => '[Board S3] Q23. Fill in the blanks: (a) 83 − 9 = ___; and (b) 666 − ___ = 99.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 74; (b) 567', true],
                    ['(a) 75; (b) 566', false],
                    ['(a) 74; (b) 577', false],
                    ['(a) 73; (b) 567', false],
                ],
                'solution' => "Step 1: 83 − 9 = 74; 666 − 99 = 567.\nAnswer: (a) 74; (b) 567",
            ],
            [
                'name' => '[Board S3] Q24. What is the difference in height between Mount Kanchenjunga (8,586 m) and Mount Elbrus (5,642 m)?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['2,944 m', true],
                    ['2,844 m', false],
                    ['3,944 m', false],
                    ['2,954 m', false],
                ],
                'solution' => "Step 1: 8,586 − 5,642 = 2,944 m.\nAnswer: 2,944 m",
            ],
            [
                'name' => '[Board S3] Q25. Name the two missing numbers in: 180 + ___ = 1,000 and 760 + ___ = 1,000.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['820 and 240', true],
                    ['810 and 230', false],
                    ['720 and 340', false],
                    ['820 and 340', false],
                ],
                'solution' => "Step 1: 1,000 − 180 = 820; 1,000 − 760 = 240.\nAnswer: 820 and 240",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S3] Q26. Find the sums: (a) 15 + 79; (b) 46 + 99; and (c) 76 + 28.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 94; (b) 145; (c) 104', true],
                    ['(a) 94; (b) 135; (c) 104', false],
                    ['(a) 84; (b) 145; (c) 94', false],
                    ['(a) 95; (b) 145; (c) 105', false],
                ],
                'solution' => "Step 1: 15+79=94; 46+99=145; 76+28=104.\nAnswer: (a) 94; (b) 145; (c) 104",
            ],
            [
                'name' => '[Board S3] Q27. Subtract: (a) 1,234 − 123; (b) 12,345 − 1,234; and (c) 87,326 − 11,111.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 1,111; (b) 11,111; (c) 76,215', true],
                    ['(a) 1,111; (b) 11,111; (c) 76,225', false],
                    ['(a) 1,101; (b) 11,011; (c) 76,215', false],
                    ['(a) 1,111; (b) 10,111; (c) 75,215', false],
                ],
                'solution' => "Step 1: 1234−123=1111; 12345−1234=11111; 87326−11111=76215.\nAnswer: (a) 1,111; (b) 11,111; (c) 76,215",
            ],
            [
                'name' => '[Board S3] Q28. Explain Piku’s method to solve 59 + ___ = 100 and check whether it works when the units digit is 0 (like 180 + ___ = 1,000).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['59 + 40 = 99, then add 1 to get 41; for trailing 0 (180), subtracting from 999 gives 819 and +1 = 820 (or directly make hundreds: 180+20=200, +800=1,000)', true],
                    ['59 + 50 = 100; it never works for any number', false],
                    ['59 + 41 = 99', false],
                    ['180 + 720 = 1,000', false],
                ],
                'solution' => "Step 1: Making 99 or 999 works for every number, and for trailing zeros you can also round to the next hundred first.\nAnswer: 59 + 40 = 99, then add 1 to get 41; for trailing 0 (180), subtracting from 999 gives 819 and +1 = 820 (or directly make hundreds: 180+20=200, +800=1,000)",
            ],
            [
                'name' => '[Board S3] Q29. List ALL palindrome numbers between 25,000 and 27,000 (count and pattern).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['25052, 25152, ..., 25952 and 26062, 26162, ..., 26962 (20 numbers total)', true],
                    ['25052, 25552, 26062, 26662 (4 numbers total)', false],
                    ['25005, 25115, ..., 26996 (20 numbers)', false],
                    ['Only 25252 and 26262 (2 numbers)', false],
                ],
                'solution' => "Step 1: 5-digit palindromes starting with 25 end in 52 (25d52, 10 numbers), and starting with 26 end in 62 (26d62, 10 numbers).\nAnswer: 25052, 25152, ..., 25952 and 26062, 26162, ..., 26962 (20 numbers total)",
            ],
            [
                'name' => '[Board S3] Q30. In a 3×3 grid using digits 1–9 once each, where every row and column is in INCREASING order (page 53), which digits must go in the top-left and bottom-right corners?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Top-left must be 1; bottom-right must be 9', true],
                    ['Top-left must be 9; bottom-right must be 1', false],
                    ['Top-left must be 5; bottom-right must be 5', false],
                    ['Any digit can go in either corner', false],
                ],
                'solution' => "Step 1: Increasing left-to-right and top-to-bottom forces the smallest digit (1) at top-left and largest (9) at bottom-right.\nAnswer: Top-left must be 1; bottom-right must be 9",
            ],
            [
                'name' => '[Board S3] Q31. Separate the 12 numbers from page 54 Q1 into EVEN and ODD: [297, 498, 724, 100, 199, 789, 49, 6893, 846, 111, 222, 1023].',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Even: 498, 724, 100, 846, 222; Odd: 297, 199, 789, 49, 6893, 111, 1023', true],
                    ['Even: 297, 498, 724, 100; Odd: all others', false],
                    ['Even: 498, 724, 100, 846, 222, 1023; Odd: 297, 199, 789, 49, 6893, 111', false],
                    ['Even: 100, 222; Odd: all others', false],
                ],
                'solution' => "Step 1: Check units digit: 0, 2, 4, 6, 8 → even; 1, 3, 5, 7, 9 → odd.\nAnswer: Even: 498, 724, 100, 846, 222; Odd: 297, 199, 789, 49, 6893, 111, 1023",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S3] Q32. For the Math Metric Mela (page 56), evaluate all three districts: Chittoor (18,225 printed, 18,104 attended), Jaunpur (19,043 printed, 19,265 attended), and Raigad (20,863 printed, 19,974 attended). State whether sufficient and find excess/shortage.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Chittoor: sufficient (121 excess); Jaunpur: insufficient (222 short); Raigad: sufficient (889 excess)', true],
                    ['Chittoor: insufficient (121 short); Jaunpur: sufficient (222 excess); Raigad: sufficient (889 excess)', false],
                    ['Chittoor: sufficient (111 excess); Jaunpur: insufficient (212 short); Raigad: sufficient (899 excess)', false],
                    ['All three districts had excess certificates', false],
                ],
                'solution' => "Step 1: 18,225 − 18,104 = 121; 19,265 − 19,043 = 222; 20,863 − 19,974 = 889.\nAnswer: Chittoor: sufficient (121 excess); Jaunpur: insufficient (222 short); Raigad: sufficient (889 excess)",
            ],
            [
                'name' => '[Board S3] Q33. Solve all 4 "Making Sums Equal" puzzles (page 42) by stating a valid swap (or swaps) and the equalised sum for each: (a) (1,2,7,9) & (3,4,5,9); (b) (5,7,12,15) & (9,11,13,14); (c) (11,15,19,23) & (13,17,21,25); (d) (77,78,79,80) & (81,82,83,84).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 2↔3 (sum 20); (b) 5↔9 (sum 43); (c) 11↔13 & 15↔17 (sum 72); (d) 77↔81 & 78↔82 (sum 322)', true],
                    ['(a) 2↔5 (sum 20); (b) 5↔14 (sum 43); (c) 11↔25 (sum 72); (d) 77↔84 (sum 322)', false],
                    ['All four can be solved in 1 swap', false],
                    ['(a) sum 21; (b) sum 47; (c) sum 76; (d) sum 330', false],
                ],
                'solution' => "Step 1: Equalised sum is the average of the two group sums.\nAnswer: (a) 2↔3 (sum 20); (b) 5↔9 (sum 43); (c) 11↔13 & 15↔17 (sum 72); (d) 77↔81 & 78↔82 (sum 322)",
            ],
            [
                'name' => '[Board S3] Q34. Solve the consecutive-number questions (pages 45–46): (i) explain why sums of 2 consecutive numbers are odd and sums of 4 consecutive numbers are even; (ii) find the difference between successive sums for 5 and 6 consecutive numbers; and (iii) compute 48+49+50+51+52.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) 2 consecutive = Even+Odd = Odd, 4 consecutive = 2 Even + 2 Odd = Even; (ii) 5 and 6; (iii) 250', true],
                    ['(i) Both are always even; (ii) 2 and 3; (iii) 240', false],
                    ['(i) Both are always odd; (ii) 5 and 6; (iii) 255', false],
                    ['(i) 2 consecutive = Even, 4 consecutive = Odd; (ii) 4 and 5; (iii) 250', false],
                ],
                'solution' => "Step 1: Even+Odd=Odd; 2 Odd=Even. Successive sum difference = count of numbers. 5×50 = 250.\nAnswer: (i) 2 consecutive = Even+Odd = Odd, 4 consecutive = 2 Even + 2 Odd = Even; (ii) 5 and 6; (iii) 250",
            ],
            [
                'name' => '[Board S3] Q35. Solve these 5 mixed problems: (a) 238 + 367; (b) 46,120 + 12,890; (c) 2,700 − 1,083; (d) 15,150 − 10,228; and (e) 65,447 − 47,299.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 605; (b) 59,010; (c) 1,617; (d) 4,922; (e) 18,148', true],
                    ['(a) 605; (b) 58,010; (c) 1,617; (d) 4,922; (e) 18,248', false],
                    ['(a) 595; (b) 59,010; (c) 1,517; (d) 4,822; (e) 18,148', false],
                    ['(a) 605; (b) 59,010; (c) 1,627; (d) 4,932; (e) 17,148', false],
                ],
                'solution' => "Step 1: Compute each sum and difference accurately.\nAnswer: (a) 605; (b) 59,010; (c) 1,617; (d) 4,922; (e) 18,148",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S3] Q36. Case Study 1 — Mary’s Train Journey (Page 51):\nMary starts from Kolkata with ₹12,540. She spends ₹3,275 on food/expenses, receives ₹4,900 from her uncle in Varanasi, then spends ₹2,645 on a Delhi train ticket and ₹1,275 on souvenirs.\n(i) How much total money did Mary spend?\n(ii) How much money is she left with at the end?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) ₹7,195; (ii) ₹10,245', true],
                    ['(i) ₹7,095; (ii) ₹10,345', false],
                    ['(i) ₹6,195; (ii) ₹11,245', false],
                    ['(i) ₹7,195; (ii) ₹5,345', false],
                ],
                'solution' => "Step 1: Spent = 3,275 + 2,645 + 1,275 = ₹7,195.\nStep 2: Left = 12,540 + 4,900 − 7,195 = ₹10,245.\nAnswer: (i) ₹7,195; (ii) ₹10,245",
            ],
            [
                'name' => "[Board S3] Q37. Case Study 2 — Truck Load Capacity (Page 51):\nA truck has a maximum capacity of 8,250 kg. A factory loads 3,675 kg of cement and 2,850 kg of steel onto it.\n(i) What is the total weight loaded?\n(ii) How much more weight can it carry?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 6,525 kg; (ii) 1,725 kg', true],
                    ['(i) 6,425 kg; (ii) 1,825 kg', false],
                    ['(i) 6,525 kg; (ii) 2,725 kg', false],
                    ['(i) 5,525 kg; (ii) 1,725 kg', false],
                ],
                'solution' => "Step 1: 3,675 + 2,850 = 6,525 kg.\nStep 2: 8,250 − 6,525 = 1,725 kg.\nAnswer: (i) 6,525 kg; (ii) 1,725 kg",
            ],
            [
                'name' => "[Board S3] Q38. Case Study 3 — Priyanka Mohite’s Climbs (Page 55):\nPriyanka Mohite climbed Mount Everest (8,848 m, in 2013), Mount Kanchenjunga (8,586 m, in 2022), and Mount Elbrus (5,642 m, in 2017).\n(i) What is the height difference between Everest and Elbrus?\n(ii) If she was 20 years old in 2013, in which year was she born?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 3,206 m; (ii) 1993', true],
                    ['(i) 3,106 m; (ii) 1992', false],
                    ['(i) 3,206 m; (ii) 1994', false],
                    ['(i) 2,944 m; (ii) 1993', false],
                ],
                'solution' => "Step 1: 8,848 − 5,642 = 3,206 m.\nStep 2: 2013 − 20 = 1993.\nAnswer: (i) 3,206 m; (ii) 1993",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'We the Travellers — II, Board Set-3',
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
