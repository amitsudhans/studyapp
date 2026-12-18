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

class Class6MathsChapter3NumberPlayBoardSet5Seeder extends Seeder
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
            ['name' => 'Class 6', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Chapter 3: Number Play', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => '[Board S5] Q1. In Section 3.1, if a child says "1", what does it mean?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['There is only one taller child standing next to them', true],
                    ['Both neighbours are taller', false],
                    ['Neither neighbour is taller', false],
                    ['They are standing at the very end and taller than everyone', false],
                ],
                'solution' => "Step 1: '1' means exactly one adjacent neighbour is taller.\nAnswer: There is only one taller child standing next to them",
            ],
            [
                'name' => '[Board S5] Q2. In a 1-row supercell table of 5 cells (no repetition), what is the maximum number of supercells?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3', true],
                    ['2', false],
                    ['4', false],
                    ['5', false],
                ],
                'solution' => "Step 1: For odd n = 5, (5 + 1)/2 = 3.\nAnswer: 3",
            ],
            [
                'name' => '[Board S5] Q3. In a supercell table without repeating numbers, which cell is ALWAYS guaranteed to be a supercell?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['The cell containing the largest number', true],
                    ['The cell containing the smallest number', false],
                    ['The middle cell', false],
                    ['The top-left corner cell', false],
                ],
                'solution' => "Step 1: The largest number is strictly greater than all its neighbours.\nAnswer: The cell containing the largest number",
            ],
            [
                'name' => '[Board S5] Q4. On the number line (page 59, Q(a)), 2010 is at the 5th mark and 2020 is at the 7th mark. What is the step size between consecutive marks?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5', true],
                    ['1', false],
                    ['10', false],
                    ['2', false],
                ],
                'solution' => "Step 1: (2020 − 2010) ÷ 2 = 5.\nAnswer: 5",
            ],
            [
                'name' => '[Board S5] Q5. How many 1-digit counting numbers are there (from 1 to 9)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9', true],
                    ['10', false],
                    ['8', false],
                    ['90', false],
                ],
                'solution' => "Step 1: 1, 2, 3, 4, 5, 6, 7, 8, 9 → 9 numbers.\nAnswer: 9",
            ],
            [
                'name' => '[Board S5] Q6. Which of the following numbers has a digit sum equal to 14?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['545', true],
                    ['544', false],
                    ['123', false],
                    ['951', false],
                ],
                'solution' => "Step 1: 5 + 4 + 5 = 14.\nAnswer: 545",
            ],
            [
                'name' => '[Board S5] Q7. What is the digit sum of the 3-digit consecutive-digit number 789?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['24', true],
                    ['21', false],
                    ['27', false],
                    ['18', false],
                ],
                'solution' => "Step 1: 7 + 8 + 9 = 24.\nAnswer: 24",
            ],
            [
                'name' => '[Board S5] Q8. What is the digit sum of 123?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6', true],
                    ['5', false],
                    ['9', false],
                    ['12', false],
                ],
                'solution' => "Step 1: 1 + 2 + 3 = 6.\nAnswer: 6",
            ],
            [
                'name' => '[Board S5] Q9. Which of the following is a 3-digit palindrome formed using only the digits 1, 2, 3?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['313', true],
                    ['312', false],
                    ['123', false],
                    ['231', false],
                ],
                'solution' => "Step 1: 313 reads the same from left to right and right to left.\nAnswer: 313",
            ],
            [
                'name' => '[Board S5] Q10. After 10:01 on a 12-hour clock, what is the SECOND palindromic time that occurs?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12:21 (140 minutes after 10:01)', true],
                    ['11:11 (70 minutes after 10:01)', false],
                    ['12:12', false],
                    ['01:10', false],
                ],
                'solution' => "Step 1: First after 10:01 is 11:11 (+70 min); second is 12:21 (+140 min).\nAnswer: 12:21 (140 minutes after 10:01)",
            ],
            [
                'name' => '[Board S5] Q11. In what year did D.R. Kaprekar discover the Kaprekar constant 6174?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1949', true],
                    ['1937', false],
                    ['2011', false],
                    ['1980', false],
                ],
                'solution' => "Step 1: Page 62 states D.R. Kaprekar discovered it in 1949.\nAnswer: 1949",
            ],
            [
                'name' => '[Board S5] Q12. What is the smallest 4-digit number Pratibha can form using the digits 4, 7, 3, 2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2,347', true],
                    ['2,437', false],
                    ['3,247', false],
                    ['7,432', false],
                ],
                'solution' => "Step 1: Arrange digits in ascending order: 2, 3, 4, 7 → 2,347.\nAnswer: 2,347",
            ],
            [
                'name' => '[Board S5] Q13. If 2 leap years are included in a 5-year span, after how many years does a calendar repeat?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5 years', true],
                    ['6 years', false],
                    ['1 year', false],
                    ['2 years', false],
                ],
                'solution' => "Step 1: Solution [8] notes: 5 years if 2 leap years are included.\nAnswer: 5 years",
            ],
            [
                'name' => '[Board S5] Q14. Which statement is "Only sometimes true"?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5-digit number + 5-digit number gives a 5-digit number', true],
                    ['4-digit number + 2-digit number gives a 6-digit number', false],
                    ['5-digit number − 2-digit number gives a 3-digit number', false],
                    ['4-digit number + 4-digit number gives a 6-digit number', false],
                ],
                'solution' => "Step 1: 10,000 + 20,000 = 30,000 (5 digits), while 20,000 + 80,000 = 1,00,000 (6 digits), so it is only sometimes true.\nAnswer: 5-digit number + 5-digit number gives a 5-digit number",
            ],
            [
                'name' => '[Board S5] Q15. What is the smallest possible difference when subtracting a 2-digit number from a 5-digit number?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9,901 (10,000 − 99)', true],
                    ['9,999', false],
                    ['901', false],
                    ['100', false],
                ],
                'solution' => "Step 1: Smallest 5-digit (10,000) minus largest 2-digit (99) = 9,901.\nAnswer: 9,901 (10,000 − 99)",
            ],
            [
                'name' => '[Board S5] Q16. In the Collatz sequence starting at 12, how many terms are there from 12 down to 1 (inclusive)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10 terms (12, 6, 3, 10, 5, 16, 8, 4, 2, 1)', true],
                    ['8 terms', false],
                    ['12 terms', false],
                    ['6 terms', false],
                ],
                'solution' => "Step 1: Count the terms: 12, 6, 3, 10, 5, 16, 8, 4, 2, 1 → 10 terms.\nAnswer: 10 terms (12, 6, 3, 10, 5, 16, 8, 4, 2, 1)",
            ],
            [
                'name' => '[Board S5] Q17. In the 5-digit odd-digit group between 35,000 and 75,000 (with repeating digits allowed), which number is closest to 50,000?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['51,111', true],
                    ['49,999', false],
                    ['51,379', false],
                    ['55,555', false],
                ],
                'solution' => "Step 1: 49,999 contains even digit 4; closest valid number with all odd digits is 51,111.\nAnswer: 51,111",
            ],
            [
                'name' => '[Board S5] Q18. In Game #1 (first to 21 by adding 1, 2, or 3), if Player 1 starts with 1 and Player 2 adds 3 to reach 4, what should Player 1 say next?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5 (add 1)', true],
                    ['6 (add 2)', false],
                    ['7 (add 3)', false],
                    ['8', false],
                ],
                'solution' => "Step 1: Winning milestones are 1, 5, 9, 13, 17, 21; from 4, Player 1 adds 1 to hit 5.\nAnswer: 5 (add 1)",
            ],
            [
                'name' => "[Board S5] Q19. Assertion (A): In the 3-digit consecutive-digit pattern (123, 234, ..., 789), all digit sums are multiples of 3.\nReason (R): The sum of three consecutive whole numbers (d−1) + d + (d+1) equals 3d.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', true],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', false],
                ],
                'solution' => "Step 1: (d−1)+d+(d+1) = 3d, which is always divisible by 3.\nAnswer: (a) Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S5] Q20. Assertion (A): The smallest number in a multi-cell supercell table (without repetition) can sometimes be a supercell.\nReason (R): Every adjacent neighbour of the smallest number is strictly greater than it.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', false],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', true],
                ],
                'solution' => "Step 1: Since every neighbour is greater than the smallest number, it can never be a supercell (A is false, R is true).\nAnswer: (d) A is false, but R is true",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S5] Q21. Write the supercells in the row: 43 | 79 | 75 | 63 | 10 | 29 | 28 | 34 (page 57).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['79, 29, and 34', true],
                    ['79 and 34 only', false],
                    ['75, 29, and 34', false],
                    ['43, 79, and 29', false],
                ],
                'solution' => "Step 1: 79 > 43 & 75; 29 > 10 & 28; 34 > 28.\nAnswer: 79, 29, and 34",
            ],
            [
                'name' => '[Board S5] Q22. Write the supercells in the second row of page 57: 200 | 577 | 626 | 345 | 790 | 694 | 109 | 198.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['626, 790, and 198', true],
                    ['577, 790, and 198', false],
                    ['626 and 790 only', false],
                    ['200, 626, and 790', false],
                ],
                'solution' => "Step 1: 626 > 577 & 345; 790 > 345 & 694; 198 > 109.\nAnswer: 626, 790, and 198",
            ],
            [
                'name' => '[Board S5] Q23. Starting from 198, apply Kaprekar\'s 3-digit process until you reach 495.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['981−189 = 792; 972−279 = 693; 963−369 = 594; 954−459 = 495', true],
                    ['981−189 = 792; 972−279 = 495', false],
                    ['891−189 = 702; 720−027 = 693', false],
                    ['198 + 891 = 1089', false],
                ],
                'solution' => "Step 1: 981−189=792 → 972−279=693 → 963−369=594 → 954−459=495.\nAnswer: 981−189 = 792; 972−279 = 693; 963−369 = 594; 954−459 = 495",
            ],
            [
                'name' => '[Board S5] Q24. Give two examples of numbers around you that are (a) a few thousand in number, and (b) more than ten thousand in number (Solution [11]).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) Car registration numbers, 4-digit PINs; (b) Monthly salaries, mobile phone numbers', true],
                    ['(a) Fingers on one hand; (b) Months in a year', false],
                    ['(a) 1-digit numbers; (b) 2-digit numbers', false],
                    ['(a) Pages in a 10-page leaflet; (b) Days in a week', false],
                ],
                'solution' => "Step 1: Car numbers/4-digit PINs are in the thousands; salaries/mobile numbers exceed ten thousand.\nAnswer: (a) Car registration numbers, 4-digit PINs; (b) Monthly salaries, mobile phone numbers",
            ],
            [
                'name' => '[Board S5] Q25. Write one example of: (a) 5-digit + 5-digit > 90,250, and (b) 5-digit − 5-digit < 56,503.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 45,000 + 45,400 = 90,400; (b) 80,000 − 50,000 = 30,000', true],
                    ['(a) 40,000 + 40,000 = 80,000; (b) 90,000 − 10,000 = 80,000', false],
                    ['(a) 10,000 + 10,000 = 20,000; (b) 99,999 − 10,000 = 89,999', false],
                    ['Neither is possible', false],
                ],
                'solution' => "Step 1: 90,400 > 90,250; 30,000 < 56,503.\nAnswer: (a) 45,000 + 45,400 = 90,400; (b) 80,000 − 50,000 = 30,000",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S5] Q26. Place the numbers 1050, 1500, 2180, 2754, 3050, 3600, 5030, 5300, 8400, 9590, 9950 between their nearest consecutive thousands on the number line (page 59).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1000–2000: 1050, 1500; 2000–3000: 2180, 2754; 3000–4000: 3050, 3600; 5000–6000: 5030, 5300; 8000–9000: 8400; 9000–10000: 9590, 9950', true],
                    ['1000–2000: 2180; 2000–3000: 1500', false],
                    ['8000–9000: 9590, 9950; 9000–10000: 8400', false],
                    ['All 11 numbers lie between 5000 and 6000', false],
                ],
                'solution' => "Step 1: Group each number by its thousands digit.\nAnswer: 1000–2000: 1050, 1500; 2000–3000: 2180, 2754; 3000–4000: 3050, 3600; 5000–6000: 5030, 5300; 8000–9000: 8400; 9000–10000: 9590, 9950",
            ],
            [
                'name' => '[Board S5] Q27. Describe the digit-sum pattern for numbers from 40 to 70 (Section 3.4, Q2): how do the digit sums change within each ten (40–49, 50–59, 60–69) and at the boundary 49→50?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Within each ten, digit sums increase by +1 each step (4..13 for 40–49; 5..14 for 50–59; 6..15 for 60–69); from 49 to 50, the sum drops by 8 (13 to 5)', true],
                    ['Digit sums stay constant at 10 from 40 to 70', false],
                    ['Digit sums increase by +10 at every step', false],
                    ['Digit sums decrease within each ten', false],
                ],
                'solution' => "Step 1: 40→4, ..., 49→13; then 50→5, ..., 59→14; then 60→6, ..., 69→15; 70→7.\nAnswer: Within each ten, digit sums increase by +1 each step (4..13 for 40–49; 5..14 for 50–59; 6..15 for 60–69); from 49 to 50, the sum drops by 8 (13 to 5)",
            ],
            [
                'name' => '[Board S5] Q28. Explain why "4-digit + 2-digit = 4-digit" is "Only sometimes true" while "4-digit + 2-digit = 6-digit" is "Never true".',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1,000 + 10 = 1,010 (4-digit) whereas 9,999 + 99 = 10,098 (5-digit), so 4-digit sum is sometimes true; max sum is 10,098, so 6-digit is never true', true],
                    ['Both are always true', false],
                    ['Both are never true', false],
                    ['9,999 + 99 = 1,00,098 (6-digit)', false],
                ],
                'solution' => "Step 1: 1,000+10=1,010 (4 digits), 9,999+99=10,098 (5 digits, never 6 digits).\nAnswer: 1,000 + 10 = 1,010 (4-digit) whereas 9,999 + 99 = 10,098 (5-digit), so 4-digit sum is sometimes true; max sum is 10,098, so 6-digit is never true",
            ],
            [
                'name' => '[Board S5] Q29. Write the Collatz sequence starting at 19 and state why Lothar Collatz\'s 1937 conjecture is famous.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['19, 58, 29, 88, 44, 22, 11, 34, 17, 52, 26, 13, 40, 20, 10, 5, 16, 8, 4, 2, 1; famous because it is easy to state yet remains unsolved since 1937', true],
                    ['19, 58, 29, 88, 44, 22, 11, 1; famous because it was solved in 1949', false],
                    ['19, 38, 19, 38; famous because it never reaches 1', false],
                    ['19, 9, 28, 14, 7, 1', false],
                ],
                'solution' => "Step 1: Sequence reaches 1 in 20 steps.\nStep 2: Despite its simple rule, it remains one of mathematics' most famous unsolved problems.\nAnswer: 19, 58, 29, 88, 44, 22, 11, 34, 17, 52, 26, 13, 40, 20, 10, 5, 16, 8, 4, 2, 1; famous because it is easy to state yet remains unsolved since 1937",
            ],
            [
                'name' => '[Board S5] Q30. In the 3×3 supercell grid on page 72, after swapping 6 and 1 in 62,871 to get 12,876, verify why 39,344 and 50,319 become supercells.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['39,344 > its neighbours 16,200, 29,765, and 12,876; 50,319 > its neighbours 19,381, 38,408, and 12,876', true],
                    ['39,344 < 62,871 still', false],
                    ['50,319 > 62,871 originally', false],
                    ['Only 12,876 is a supercell after the swap', false],
                ],
                'solution' => "Step 1: Before the swap, 62,871 blocked both 39,344 and 50,319; once it drops to 12,876, both exceed all their neighbours.\nAnswer: 39,344 > its neighbours 16,200, 29,765, and 12,876; 50,319 > its neighbours 19,381, 38,408, and 12,876",
            ],
            [
                'name' => '[Board S5] Q31. Explain why "computational thinking" is highlighted in the Chapter 3 Summary.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Thinking about and formulating set procedures (like Kaprekar\'s routine, Collatz\'s rule, or winning game strategies) helps solve puzzles, discover patterns, and win games', true],
                    ['It means only using a pocket calculator for 1+1', false],
                    ['It means memorizing all 5-digit numbers', false],
                    ['It applies only to drawing triangles', false],
                ],
                'solution' => "Step 1: Computational thinking is designing step-by-step procedures to explore and solve problems with numbers.\nAnswer: Thinking about and formulating set procedures (like Kaprekar's routine, Collatz's rule, or winning game strategies) helps solve puzzles, discover patterns, and win games",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S5] Q32. Solve the 5-digit odd-digit puzzle (page 72, Q3) for numbers between 35,000 and 75,000 with ALL odd digits (1, 3, 5, 7, 9), giving answers both (a) WITH repeating digits and (b) WITHOUT repeating digits: Largest, Smallest, and Closest to 50,000.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['With repeat: Largest 73,999, Smallest 35,111, Closest 51,111; Without repeat: Largest 73,951, Smallest 35,179, Closest 51,379', true],
                    ['With repeat: Largest 75,999, Smallest 35,000, Closest 49,999', false],
                    ['Without repeat: Largest 75,931, Smallest 13,579, Closest 51,111', false],
                    ['All six answers are 55,555', false],
                ],
                'solution' => "Step 1: Match the exact Solution [12] table for both repeating and non-repeating odd-digit numbers.\nAnswer: With repeat: Largest 73,999, Smallest 35,111, Closest 51,111; Without repeat: Largest 73,951, Smallest 35,179, Closest 51,379",
            ],
            [
                'name' => '[Board S5] Q33. Explain how Pratibha\'s 4-digit sum/difference activity works (digits 4, 7, 3, 2 → 2,347 and 7,432), and give 4-digit choices that make: (a) difference > 5,085, (b) difference < 5,085, (c) sum > 9,779, and (d) sum < 9,779.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 7431−1347=6084; (b) 7433−3347=4086; (c) 7433+3347=10,780; (d) 7431+1347=8,778', true],
                    ['(a) 7432−2347=5085; (b) 7432+2347=9779', false],
                    ['Only (a) and (c) are possible', false],
                    ['Sum and difference cannot both change', false],
                ],
                'solution' => "Step 1: Use Solution [8] examples: (a) 1,3,4,7 → diff 6084; (b) 3,3,4,7 → diff 4086; (c) 3,3,4,7 → sum 10780; (d) 1,3,4,7 → sum 8778.\nAnswer: (a) 7431−1347=6084; (b) 7433−3347=4086; (c) 7433+3347=10,780; (d) 7431+1347=8,778",
            ],
            [
                'name' => '[Board S5] Q34. Compare Kaprekar\'s 4-digit constant (6174) and 3-digit constant (495), showing one full example of each from the chapter.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['4-digit (6382): 8632−2368=6264, 6642−2466=4176, 7641−1467=6174; 3-digit (321): 321−123=198, 981−189=792, 972−279=693, 963−369=594, 954−459=495', true],
                    ['4-digit reaches 495 and 3-digit reaches 6174', false],
                    ['Both reach 1000', false],
                    ['6382 reaches 6174 in 1 step', false],
                ],
                'solution' => "Step 1: 4-digit numbers converge to 6174 (e.g., 6382 in 3 rounds); 3-digit numbers converge to 495 (e.g., 321 in 5 rounds).\nAnswer: 4-digit (6382): 8632−2368=6264, 6642−2466=4176, 7641−1467=6174; 3-digit (321): 321−123=198, 981−189=792, 972−279=693, 963−369=594, 954−459=495",
            ],
            [
                'name' => '[Board S5] Q35. Explain how to find quick sums for number-grid patterns using grouping and multiplication, illustrating with Fig. (a) (twelve 40s, ten 50s), Fig. (c) (thirty-two 32s, sixteen 64s), and Fig. (f) (one 1000, four 500s, eight 250s, sixteen 125s).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 12×40 + 10×50 = 980; (c) 32×32 + 16×64 = 2,048; (f) 1000 + 4×500 + 8×250 + 16×125 = 7,000', true],
                    ['(a) 900; (c) 1,024; (f) 4,000', false],
                    ['(a) 980; (c) 2,048; (f) 6,000', false],
                    ['Grouping cannot be used on circular patterns like Fig. (f)', false],
                ],
                'solution' => "Step 1: Count equal values by symmetry/rows/rings and multiply before adding.\nAnswer: (a) 12×40 + 10×50 = 980; (c) 32×32 + 16×64 = 2,048; (f) 1000 + 4×500 + 8×250 + 16×125 = 7,000",
            ],

            // Section E: 3 Case Study-Based Questions (4 marks each)
            [
                'name' => "[Board S5] Q36. Case Study 1 — Reverse-and-Add Palindromes:\nA student starts with 2-digit numbers, reverses the digits, and adds repeatedly until a palindrome appears.\n(i) Find the palindrome obtained from 48 and from 76.\n(ii) Does every 2-digit number eventually give a palindrome, and which 3-digit number is suspected never to yield one?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 48→132→363 and 76→143→484; (ii) Yes, every 2-digit number gives a palindrome, while 196 is suspected never to yield one', true],
                    ['(i) 48→132 and 76→143; (ii) No 2-digit number gives a palindrome', false],
                    ['(i) 363 and 484; (ii) 121 is suspected never to yield one', false],
                    ['(i) 77 and 121; (ii) 495 never yields a palindrome', false],
                ],
                'solution' => "Step 1: 48+84=132, 132+231=363; 76+67=143, 143+341=484.\nStep 2: All 2-digit numbers reach a palindrome; 196 (3-digit) is suspected not to.\nAnswer: (i) 48→132→363 and 76→143→484; (ii) Yes, every 2-digit number gives a palindrome, while 196 is suspected never to yield one",
            ],
            [
                'name' => "[Board S5] Q37. Case Study 2 — Supercell Strategy:\nIn a 1-row table of cells filled with distinct numbers:\n(i) What is the maximum number of supercells in a 6-cell row and in a 9-cell row?\n(ii) Explain why the largest number in the row is always a supercell.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 3 supercells in a 6-cell row and 5 in a 9-cell row; (ii) Because it is greater than all other numbers in the row, including its adjacent neighbours', true],
                    ['(i) 6 and 9; (ii) Because it is in the middle', false],
                    ['(i) 2 and 4; (ii) Because it is an even number', false],
                    ['(i) 3 and 4; (ii) Only if it is at the end', false],
                ],
                'solution' => "Step 1: Even n=6 → 6/2=3; Odd n=9 → (9+1)/2=5.\nStep 2: Greatest number beats all neighbours.\nAnswer: (i) 3 supercells in a 6-cell row and 5 in a 9-cell row; (ii) Because it is greater than all other numbers in the row, including its adjacent neighbours",
            ],
            [
                'name' => "[Board S5] Q38. Case Study 3 — Counting 5-Digit Numbers & Digit Sums:\nA student explores 5-digit numbers and digit sums.\n(i) How many 5-digit numbers exist in all?\n(ii) What is the largest 5-digit number whose digit sum is 14, and what is the smallest counting number with digit sum 14?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 90,000; (ii) Largest 5-digit: 95,000, Smallest counting number: 59', true],
                    ['(i) 9,000; (ii) Largest 5-digit: 99,000, Smallest: 14', false],
                    ['(i) 90,000; (ii) Largest 5-digit: 94,100, Smallest: 68', false],
                    ['(i) 1,00,000; (ii) Largest 5-digit: 95,000, Smallest: 59', false],
                ],
                'solution' => "Step 1: 99,999 − 9,999 = 90,000.\nStep 2: 9+5+0+0+0 = 14 (95,000); 5+9 = 14 (59).\nAnswer: (i) 90,000; (ii) Largest 5-digit: 95,000, Smallest counting number: 59",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Number Play, Board Set-5',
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
