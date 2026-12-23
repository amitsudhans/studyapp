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

class Class5MathsChapter1WeTheTravellers1BoardSet1Seeder extends Seeder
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
            ['name' => 'Class 5', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Chapter 1: We the Travellers — I', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => '[Board S1] Q1. What number do we get when we add 1,000 to 9,000?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10,000 (Ten thousand)', true],
                    ['9,100', false],
                    ['1,00,000', false],
                    ['1,900', false],
                ],
                'solution' => "Step 1: 9,000 + 1,000 = 10,000 (Ten thousand).\nAnswer: 10,000 (Ten thousand)",
            ],
            [
                'name' => '[Board S1] Q2. In the Indian place value chart on page 2, what does "TTh" stand for?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Ten Thousand', true],
                    ['Two Thousand', false],
                    ['Ten Hundred', false],
                    ['Thousand Tens', false],
                ],
                'solution' => "Step 1: TTh stands for Ten Thousand (10 Thousands = 10,000).\nAnswer: Ten Thousand",
            ],
            [
                'name' => '[Board S1] Q3. How is "Ten thousand thirty-three" written in figures?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10,033', true],
                    ['10,330', false],
                    ['1,033', false],
                    ['10,303', false],
                ],
                'solution' => "Step 1: 1 Ten Thousand + 0 Th + 0 H + 3 T + 3 O = 10,033.\nAnswer: 10,033",
            ],
            [
                'name' => '[Board S1] Q4. What is the number name for 56,491?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Fifty-six thousand four hundred ninety-one', true],
                    ['Fifty-six thousand nine hundred forty-one', false],
                    ['Five thousand six hundred ninety-one', false],
                    ['Sixty-five thousand four hundred ninety-one', false],
                ],
                'solution' => "Step 1: 56,491 = Fifty-six thousand four hundred ninety-one.\nAnswer: Fifty-six thousand four hundred ninety-one",
            ],
            [
                'name' => '[Board S1] Q5. Complete the pattern (page 5, c): 5,501 → 6,401 → 7,301 → ___',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8,201', true],
                    ['8,301', false],
                    ['8,101', false],
                    ['7,401', false],
                ],
                'solution' => "Step 1: Each step adds 900: 7,301 + 900 = 8,201.\nAnswer: 8,201",
            ],
            [
                'name' => '[Board S1] Q6. Which of the following is the SMALLEST number among: 40,347; 34,407; 34,740; 18,926?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['18,926', true],
                    ['34,407', false],
                    ['34,740', false],
                    ['40,347', false],
                ],
                'solution' => "Step 1: Comparing the Ten Thousands digits, 1 is smallest, so 18,926 is the smallest.\nAnswer: 18,926",
            ],
            [
                'name' => '[Board S1] Q7. A hungry rabbit is at 2,346 (page 7). Which nearest ten should it jump to for the least number of steps?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2,350 (4 jumps)', true],
                    ['2,340 (6 jumps)', false],
                    ['2,300 (46 jumps)', false],
                    ['2,400 (54 jumps)', false],
                ],
                'solution' => "Step 1: 2,346 is 4 steps from 2,350 and 6 steps from 2,340, so 2,350 is the nearest ten.\nAnswer: 2,350 (4 jumps)",
            ],
            [
                'name' => '[Board S1] Q8. What is 5,789 rounded to the nearest THOUSAND?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6,000', true],
                    ['5,000', false],
                    ['5,800', false],
                    ['5,790', false],
                ],
                'solution' => "Step 1: 5,789 is 211 away from 6,000 and 789 away from 5,000, so nearest thousand is 6,000.\nAnswer: 6,000",
            ],
            [
                'name' => '[Board S1] Q9. According to page 1, what was probably the FIRST form of transport invented by humans (much before bullock carts)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Boats', true],
                    ['Motorbikes', false],
                    ['Trains', false],
                    ['Aeroplanes', false],
                ],
                'solution' => "Step 1: Page 1 states boats were probably the first form of transport invented by humans.\nAnswer: Boats",
            ],
            [
                'name' => '[Board S1] Q10. A cyclist covers 15 km in 1 hour. How much distance will she cover in 4 hours at the same speed?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['60 km', true],
                    ['45 km', false],
                    ['30 km', false],
                    ['19 km', false],
                ],
                'solution' => "Step 1: 15 km/hour × 4 hours = 60 km.\nAnswer: 60 km",
            ],
            [
                'name' => '[Board S1] Q11. A book has 200 pages and each page has about 50 words. Approximately how many words are in the book?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10,000 words', true],
                    ['1,000 words', false],
                    ['250 words', false],
                    ['1,00,000 words', false],
                ],
                'solution' => "Step 1: 200 × 50 = 10,000 words.\nAnswer: 10,000 words",
            ],
            [
                'name' => '[Board S1] Q12. In Mira’s 2-digit subtraction puzzle (e.g. 73 – 37 = 36, 63 – 36 = 27, 72 – 27 = 45, 54 – 45 = 9), what 1-digit number do you ALWAYS get at the end?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9', true],
                    ['0', false],
                    ['1', false],
                    ['5', false],
                ],
                'solution' => "Step 1: Every difference is a multiple of 9, and the process always ends at 9.\nAnswer: 9",
            ],
            [
                'name' => '[Board S1] Q13. Ravi’s car has been driven for 56,987 km and Sheetal’s car for 67,543 km. Whose car has been driven more?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Sheetal’s car', true],
                    ['Ravi’s car', false],
                    ['Both equally', false],
                    ['Cannot be compared', false],
                ],
                'solution' => "Step 1: 67,543 > 56,987, so Sheetal's car has been driven more.\nAnswer: Sheetal’s car",
            ],
            [
                'name' => '[Board S1] Q14. Write 10,304 in expanded form.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10,000 + 300 + 4', true],
                    ['1,000 + 300 + 4', false],
                    ['10,000 + 30 + 4', false],
                    ['10,000 + 3,000 + 4', false],
                ],
                'solution' => "Step 1: 1 in TTh (10,000), 3 in H (300), 4 in O (4) ⇒ 10,000 + 300 + 4.\nAnswer: 10,000 + 300 + 4",
            ],
            [
                'name' => '[Board S1] Q15. Fill in the blank: 68 = ___ Tens + 18 Ones.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5', true],
                    ['6', false],
                    ['50', false],
                    ['8', false],
                ],
                'solution' => "Step 1: 68 − 18 = 50 = 5 Tens.\nAnswer: 5",
            ],
            [
                'name' => '[Board S1] Q16. How many ₹10 notes are there in ₹7,934?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['793', true],
                    ['79', false],
                    ['7,934', false],
                    ['7', false],
                ],
                'solution' => "Step 1: 7,930 ÷ 10 = 793 notes of ₹10 (with ₹4 remaining).\nAnswer: 793",
            ],
            [
                'name' => '[Board S1] Q17. How many ₹500 notes are there in ₹65,342?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['130', true],
                    ['65', false],
                    ['653', false],
                    ['13', false],
                ],
                'solution' => "Step 1: 65,000 ÷ 500 = 130 notes of ₹500.\nAnswer: 130",
            ],
            [
                'name' => '[Board S1] Q18. In the "King’s Horses" puzzle (page 15–16), why did the king still count 5 horses along each side of the square stable even after 1 horse was stolen (leaving 19 horses)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Because the corner horses were counted twice (once for each adjacent side)', true],
                    ['Because 4 × 5 = 19', false],
                    ['Because the king forgot to count one side', false],
                    ['Because horses stood outside the stable', false],
                ],
                'solution' => "Step 1: Placing horses in the corners lets each corner horse be counted on two sides.\nAnswer: Because the corner horses were counted twice (once for each adjacent side)",
            ],
            [
                'name' => "[Board S1] Q19. Assertion (A): 49,014 is greater than 9,990.\nReason (R): 49,014 is a 5-digit number with 4 in the Ten Thousands place, whereas 9,990 is a 4-digit number with 0 in the Ten Thousands place.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Comparing place values from left to right shows 49,014 > 9,990.\nAnswer: Both A and R are true, and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S1] Q20. Assertion (A): 7,126 rounded to the nearest hundred gives the same result as 7,126 rounded to the nearest thousand.\nReason (R): 7,126 rounds to 7,100 (nearest hundred) and 7,000 (nearest thousand).",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'solution' => "Step 1: 7,100 ≠ 7,000, so A is false and R is true.\nAnswer: A is false, but R is true",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S1] Q21. Write the number names for: (a) 7,209 and (b) 50,005.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) Seven thousand two hundred nine; (b) Fifty thousand five', true],
                    ['(a) Seven thousand twenty-nine; (b) Five thousand five', false],
                    ['(a) Seventy-two hundred nine; (b) Fifty thousand fifty', false],
                    ['(a) Seven thousand two hundred ninety; (b) Five lakh five', false],
                ],
                'solution' => "Step 1: 7,209 = Seven thousand two hundred nine; 50,005 = Fifty thousand five.\nAnswer: (a) Seven thousand two hundred nine; (b) Fifty thousand five",
            ],
            [
                'name' => '[Board S1] Q22. Write the numbers for: (a) Ninety thousand nine and (b) Twenty-three thousand two hundred thirty.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 90,009; (b) 23,230', true],
                    ['(a) 9,009; (b) 23,203', false],
                    ['(a) 90,090; (b) 23,320', false],
                    ['(a) 90,900; (b) 2,323', false],
                ],
                'solution' => "Step 1: Ninety thousand nine = 90,009; Twenty-three thousand two hundred thirty = 23,230.\nAnswer: (a) 90,009; (b) 23,230",
            ],
            [
                'name' => '[Board S1] Q23. Round 3,176 to the nearest: (a) Ten, (b) Hundred, and (c) Thousand.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 3,180, (b) 3,200, (c) 3,000', true],
                    ['(a) 3,170, (b) 3,100, (c) 3,000', false],
                    ['(a) 3,180, (b) 3,100, (c) 4,000', false],
                    ['(a) 3,180, (b) 3,200, (c) 4,000', false],
                ],
                'solution' => "Step 1: Nearest ten = 3,180; nearest hundred = 3,200; nearest thousand = 3,000.\nAnswer: (a) 3,180, (b) 3,200, (c) 3,000",
            ],
            [
                'name' => '[Board S1] Q24. Arrange the electric bike prices in ascending order (page 13, Q4): ₹90,000, ₹89,999, ₹94,983, ₹49,900, ₹93,743, ₹39,999.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['₹39,999 < ₹49,900 < ₹89,999 < ₹90,000 < ₹93,743 < ₹94,983', true],
                    ['₹39,999 < ₹49,900 < ₹90,000 < ₹89,999 < ₹93,743 < ₹94,983', false],
                    ['₹94,983 > ₹93,743 > ₹90,000 > ₹89,999 > ₹49,900 > ₹39,999', false],
                    ['₹49,900 < ₹39,999 < ₹89,999 < ₹90,000 < ₹93,743 < ₹94,983', false],
                ],
                'solution' => "Step 1: Smallest to largest: ₹39,999 < ₹49,900 < ₹89,999 < ₹90,000 < ₹93,743 < ₹94,983.\nAnswer: ₹39,999 < ₹49,900 < ₹89,999 < ₹90,000 < ₹93,743 < ₹94,983",
            ],
            [
                'name' => '[Board S1] Q25. Fill in the blanks: (a) 607 = 4 Hundreds + ___ Ones; (b) 7,069 = ___ Thousand + 20 Hundreds + ___ Ones.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 207 Ones; (b) 5 Thousand and 69 Ones', true],
                    ['(a) 7 Ones; (b) 7 Thousand and 69 Ones', false],
                    ['(a) 207 Ones; (b) 7 Thousand and 69 Ones', false],
                    ['(a) 27 Ones; (b) 5 Thousand and 609 Ones', false],
                ],
                'solution' => "Step 1: 607 − 400 = 207 Ones.\nStep 2: 20 Hundreds = 2,000, so 7,069 − 2,000 = 5,069 = 5 Thousand + 69 Ones.\nAnswer: (a) 207 Ones; (b) 5 Thousand and 69 Ones",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S1] Q26. Complete the sequences (page 5): (a) 1,050, ___, 3,150, 4,200, ___, ___; (b) 73,005, 72,004, ___, ___.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 2,100; 5,250; 6,300; (b) 71,003; 70,002', true],
                    ['(a) 2,050; 5,200; 6,250; (b) 71,004; 70,004', false],
                    ['(a) 2,100; 5,250; 6,300; (b) 71,005; 70,005', false],
                    ['(a) 2,000; 5,000; 6,000; (b) 71,003; 70,003', false],
                ],
                'solution' => "Step 1: (a) Add 1,050 each step: 2,100, 5,250, 6,300.\nStep 2: (b) Subtract 1,001 each step: 71,003, 70,002.\nAnswer: (a) 2,100; 5,250; 6,300; (b) 71,003; 70,002",
            ],
            [
                'name' => '[Board S1] Q27. Digit Swap (page 7, Q5): (a) Interchange two digits of 1,478 to make a number > 5,500; (b) Interchange two digits of 10,593 to make a number between 11,000 and 15,000; (c) Interchange two digits of 48,247 to make the smallest possible number.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 7,418 (or 8,471); (b) 13,590; (c) 28,447', true],
                    ['(a) 4,178; (b) 15,093; (c) 42,847', false],
                    ['(a) 7,418; (b) 19,503; (c) 47,248', false],
                    ['(a) 1,874; (b) 13,590; (c) 84,247', false],
                ],
                'solution' => "Step 1: (a) Swap 1 and 7 → 7,418 (> 5,500). (b) Swap 0 and 3 → 13,590. (c) Swap 4 (TTh) and 2 → 28,447.\nAnswer: (a) 7,418 (or 8,471); (b) 13,590; (c) 28,447",
            ],
            [
                'name' => '[Board S1] Q28. Vijay rounded a number to the nearest hundred and Suma rounded the same number to the nearest thousand, and both got the same result. Which of 7,126, 7,835, 7,030, and 6,999 could they have used (page 8)?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['7,030 and 6,999 (both round to 7,000 in both methods)', true],
                    ['7,126 and 7,835', false],
                    ['Only 6,999', false],
                    ['All four numbers', false],
                ],
                'solution' => "Step 1: 7,030 → 7,000 (100s) and 7,000 (1000s); 6,999 → 7,000 (100s) and 7,000 (1000s).\nAnswer: 7,030 and 6,999 (both round to 7,000 in both methods)",
            ],
            [
                'name' => '[Board S1] Q29. Arrange the town populations (page 14, Q5) in descending order: Town 1 (65,232), Town 2 (53,231), Town 3 (56,380), Town 4 (51,336), Town 5 (45,858), Town 6 (66,540).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['66,540 > 65,232 > 56,380 > 53,231 > 51,336 > 45,858', true],
                    ['65,232 > 66,540 > 56,380 > 53,231 > 51,336 > 45,858', false],
                    ['66,540 > 65,232 > 53,231 > 56,380 > 51,336 > 45,858', false],
                    ['45,858 < 51,336 < 53,231 < 56,380 < 65,232 < 66,540', false],
                ],
                'solution' => "Step 1: Compare TTh then Th digits: Town 6 (66,540) > Town 1 (65,232) > Town 3 (56,380) > Town 2 (53,231) > Town 4 (51,336) > Town 5 (45,858).\nAnswer: 66,540 > 65,232 > 56,380 > 53,231 > 51,336 > 45,858",
            ],
            [
                'name' => '[Board S1] Q30. List all numbers between 42,750 and 53,500 such that the ones, tens, and hundreds digits are all 0 (page 14, Q6). How many such numbers are there?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['11 numbers: 43,000, 44,000, 45,000, 46,000, 47,000, 48,000, 49,000, 50,000, 51,000, 52,000, 53,000', true],
                    ['10 numbers: 43,000 to 52,000', false],
                    ['12 numbers: 42,000 to 53,000', false],
                    ['9 numbers: 43,000 to 51,000', false],
                ],
                'solution' => "Step 1: Ending in 000 means multiples of 1,000 between 42,750 and 53,500: 43,000 through 53,000 (11 numbers).\nAnswer: 11 numbers: 43,000, 44,000, 45,000, 46,000, 47,000, 48,000, 49,000, 50,000, 51,000, 52,000, 53,000",
            ],
            [
                'name' => '[Board S1] Q31. Answer for ₹65,342 (page 15, Q9e–h): (i) how many ₹10 notes, (ii) how many ₹100 notes, (iii) how many thousands, and (iv) how many ₹500 notes?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) 6,534; (ii) 653; (iii) 65; (iv) 130', true],
                    ['(i) 653; (ii) 65; (iii) 6; (iv) 130', false],
                    ['(i) 6,534; (ii) 653; (iii) 65; (iv) 65', false],
                    ['(i) 6,530; (ii) 650; (iii) 65; (iv) 131', false],
                ],
                'solution' => "Step 1: 6,534 × 10 = 65,340; 653 × 100 = 65,300; 65 thousands; 130 × 500 = 65,000.\nAnswer: (i) 6,534; (ii) 653; (iii) 65; (iv) 130",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S1] Q32. A school has 461 girls and 439 boys going on a trip (page 10, Q2). Find the total number of students and calculate how many vehicles are needed if they travel by: (a) Bicycle (2), (b) Autorickshaw (3), (c) Car (4), (d) Tempo traveller (10), (e) Minibus (25), (f) Aeroplane (180).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Total = 900 students; (a) 450, (b) 300, (c) 225, (d) 90, (e) 36, (f) 5', true],
                    ['Total = 890 students; (a) 445, (b) 297, (c) 223, (d) 89, (e) 36, (f) 5', false],
                    ['Total = 900 students; (a) 450, (b) 300, (c) 225, (d) 90, (e) 45, (f) 6', false],
                    ['Total = 900 students; (a) 450, (b) 225, (c) 300, (d) 90, (e) 36, (f) 5', false],
                ],
                'solution' => "Step 1: 461 + 439 = 900 students.\nStep 2: 900÷2=450; 900÷3=300; 900÷4=225; 900÷10=90; 900÷25=36; 900÷180=5.\nAnswer: Total = 900 students; (a) 450, (b) 300, (c) 225, (d) 90, (e) 36, (f) 5",
            ],
            [
                'name' => '[Board S1] Q33. Solve the River Crossing Puzzle (page 11): A boatman must ferry a lion, a sheep, and a bundle of grass across a river, taking only ONE at a time, without leaving the lion with the sheep or the sheep with the grass. State the minimum number of trips and the sequence.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['7 trips: (1) Take sheep; (2) Return empty; (3) Take lion; (4) Bring sheep back; (5) Take grass; (6) Return empty; (7) Take sheep', true],
                    ['5 trips: (1) Take lion; (2) Return; (3) Take sheep; (4) Return; (5) Take grass', false],
                    ['3 trips: take one each trip without returning', false],
                    ['6 trips: take grass first', false],
                ],
                'solution' => "Step 1: Sheep cannot be left with lion or grass, so sheep goes first, then lion goes and sheep comes back, then grass goes, then sheep goes last (7 crossings).\nAnswer: 7 trips: (1) Take sheep; (2) Return empty; (3) Take lion; (4) Bring sheep back; (5) Take grass; (6) Return empty; (7) Take sheep",
            ],
            [
                'name' => '[Board S1] Q34. Complete the rounding table (page 8) for all four numbers—3,176; 4,017; 5,789; and 8,203—to the Nearest Tens, Nearest Hundreds, and Nearest Thousands.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['3,176: (3,180, 3,200, 3,000); 4,017: (4,020, 4,000, 4,000); 5,789: (5,790, 5,800, 6,000); 8,203: (8,200, 8,200, 8,000)', true],
                    ['3,176: (3,170, 3,100, 3,000); 4,017: (4,010, 4,000, 4,000); 5,789: (5,780, 5,700, 5,000); 8,203: (8,200, 8,200, 8,000)', false],
                    ['All four round to 4,000 at nearest thousand', false],
                    ['8,203 rounds to 8,210 at nearest ten', false],
                ],
                'solution' => "Step 1: 3,176→3,180/3,200/3,000; 4,017→4,020/4,000/4,000; 5,789→5,790/5,800/6,000; 8,203→8,200/8,200/8,000.\nAnswer: 3,176: (3,180, 3,200, 3,000); 4,017: (4,020, 4,000, 4,000); 5,789: (5,790, 5,800, 6,000); 8,203: (8,200, 8,200, 8,000)",
            ],
            [
                'name' => '[Board S1] Q35. Write the expanded form of: (a) 8,062, (b) 9,980, (c) 10,304, (d) 23,004, and (e) 70,405 (page 14, Q7).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 8,000+60+2; (b) 9,000+900+80; (c) 10,000+300+4; (d) 20,000+3,000+4; (e) 70,000+400+5', true],
                    ['(a) 800+60+2; (b) 9,000+90+8; (c) 1,000+300+4; (d) 20,000+300+4; (e) 7,000+400+5', false],
                    ['(a) 8,000+600+2; (b) 9,000+980; (c) 10,000+30+4; (d) 23,000+4; (e) 70,000+40+5', false],
                    ['All five have zero in the thousands place', false],
                ],
                'solution' => "Step 1: Expand each non-zero digit by its place value.\nAnswer: (a) 8,000+60+2; (b) 9,000+900+80; (c) 10,000+300+4; (d) 20,000+3,000+4; (e) 70,000+400+5",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S1] Q36. Case Study 1 — Mira’s 2-Digit Subtraction Puzzle (Page 12–13):\nMira takes two digits (3 and 7), forms 73 and 37, and subtracts: 73 – 37 = 36. She repeats with 3 and 6 → 63 – 36 = 27 → 72 – 27 = 45 → 54 – 45 = 9.\n(i) Notice the differences 36, 27, 45, 9: what number are ALL of them multiples of?\n(ii) Which pair of digits gives a 1-digit number (9) in the very FIRST subtraction?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Multiples of 9 (difference = 9 × difference of digits); (ii) Consecutive digits differing by 1 (e.g. 4 and 5: 54 – 45 = 9)', true],
                    ['(i) Multiples of 10; (ii) 1 and 9', false],
                    ['(i) Multiples of 5; (ii) 3 and 7', false],
                    ['(i) Multiples of 9; (ii) 2 and 8', false],
                ],
                'solution' => "Step 1: 36, 27, 45, 9 are all multiples of 9 (9 × |a − b|).\nStep 2: When |a − b| = 1 (consecutive digits like 4 and 5), 54 − 45 = 9 in 1 step.\nAnswer: (i) Multiples of 9 (difference = 9 × difference of digits); (ii) Consecutive digits differing by 1 (e.g. 4 and 5: 54 – 45 = 9)",
            ],
            [
                'name' => "[Board S1] Q37. Case Study 2 — King’s Horses (Page 15–16):\nA king had 20 horses in a square stable (4 corners + 4 middle rooms). A thief stole 1 horse (leaving 19), and later stole another (leaving 18), yet the caretaker still arranged them so each of the 4 sides had 5 horses.\n(i) Why did multiplying 4 sides × 5 horses = 20 fool the king?\n(ii) If 18 horses are arranged with 5 on each of the 4 sides, how many horses total are placed in the 4 corner rooms?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Each corner horse is counted on 2 sides; (ii) 2 horses total in the corners (since 20 – 18 = 2)', true],
                    ['(i) The king miscounted 4 × 5; (ii) 4 horses in the corners', false],
                    ['(i) Middle rooms are counted twice; (ii) 0 horses in the corners', false],
                    ['(i) Each corner horse is counted 4 times; (ii) 5 horses in each corner', false],
                ],
                'solution' => "Step 1: Sum of 4 sides = Total horses + Corner horses = 20.\nStep 2: With 18 horses, Corner horses = 20 − 18 = 2.\nAnswer: (i) Each corner horse is counted on 2 sides; (ii) 2 horses total in the corners (since 20 – 18 = 2)",
            ],
            [
                'name' => "[Board S1] Q38. Case Study 3 — Pile of Pebbles Game (Page 12):\nSanju and Mira play with two piles of 7 pebbles each. Each player can pick any number of pebbles from ONE of the piles, and the player who picks the last pebble wins.\n(i) If there was only 1 pebble in each pile, who would win if both play smartly?\n(ii) What is the winning strategy for the second player when both piles start equal (7 and 7)?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Second player wins; (ii) Mirror the first player’s move by taking the exact same number of pebbles from the other pile', true],
                    ['(i) First player wins; (ii) Take all 7 pebbles from both piles at once', false],
                    ['(i) First player wins; (ii) Always take 1 pebble', false],
                    ['(i) It always ends in a draw; (ii) Take 2 pebbles', false],
                ],
                'solution' => "Step 1: Mirroring the first player's move keeps both piles equal after every turn of the second player, guaranteeing the second player takes the last pebble.\nAnswer: (i) Second player wins; (ii) Mirror the first player’s move by taking the exact same number of pebbles from the other pile",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'We the Travellers — I, Board Set-1',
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
