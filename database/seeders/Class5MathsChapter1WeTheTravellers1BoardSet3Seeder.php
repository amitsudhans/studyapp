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

class Class5MathsChapter1WeTheTravellers1BoardSet3Seeder extends Seeder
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
                'name' => '[Board S3] Q1. How many Hundreds make 1 Thousand (1,000)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10 Hundreds', true],
                    ['100 Hundreds', false],
                    ['1,000 Hundreds', false],
                    ['5 Hundreds', false],
                ],
                'solution' => "Step 1: 10 Hundreds = 10 × 100 = 1,000.\nAnswer: 10 Hundreds",
            ],
            [
                'name' => '[Board S3] Q2. Which number equals 9 Thousands + 1 Hundred + 2 Tens + 3 Ones (page 2)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9,123', true],
                    ['9,213', false],
                    ['91,023', false],
                    ['1,923', false],
                ],
                'solution' => "Step 1: 9,000 + 100 + 20 + 3 = 9,123.\nAnswer: 9,123",
            ],
            [
                'name' => '[Board S3] Q3. Write "Ten thousand ten" in figures.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10,010', true],
                    ['10,100', false],
                    ['1,010', false],
                    ['10,001', false],
                ],
                'solution' => "Step 1: 10,000 + 10 = 10,010.\nAnswer: 10,010",
            ],
            [
                'name' => '[Board S3] Q4. Complete the pattern (page 5, d): 10,100 → 10,200 → 10,300 → ___',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10,400', true],
                    ['10,310', false],
                    ['11,300', false],
                    ['10,500', false],
                ],
                'solution' => "Step 1: Each step adds 100: 10,300 + 100 = 10,400.\nAnswer: 10,400",
            ],
            [
                'name' => '[Board S3] Q5. Complete the pattern (page 5, h): 73,005 → 72,004 → ___',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['71,003', true],
                    ['71,004', false],
                    ['71,005', false],
                    ['74,006', false],
                ],
                'solution' => "Step 1: Subtract 1,001 each step: 72,004 − 1,001 = 71,003.\nAnswer: 71,003",
            ],
            [
                'name' => '[Board S3] Q6. Which number is between 38,125 and 38,600 (page 13, Q2)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['38,450', true],
                    ['38,100', false],
                    ['38,650', false],
                    ['37,999', false],
                ],
                'solution' => "Step 1: 38,125 < 38,450 < 38,600.\nAnswer: 38,450",
            ],
            [
                'name' => '[Board S3] Q7. What is 2,346 rounded to the nearest THOUSAND (page 8)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2,000', true],
                    ['3,000', false],
                    ['2,300', false],
                    ['2,350', false],
                ],
                'solution' => "Step 1: 2,346 is 346 away from 2,000 and 654 away from 3,000, so nearest thousand is 2,000.\nAnswer: 2,000",
            ],
            [
                'name' => '[Board S3] Q8. Which pair of numbers has the SAME nearest ten (20)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['19 and 21', true],
                    ['14 and 26', false],
                    ['10 and 30', false],
                    ['24 and 26', false],
                ],
                'solution' => "Step 1: Page 9 gives the example: 19 and 21 both round to 20.\nAnswer: 19 and 21",
            ],
            [
                'name' => '[Board S3] Q9. Which vehicle is used to go deep under water (page 9)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Submarine', true],
                    ['Spacecraft', false],
                    ['Aeroplane', false],
                    ['Motorbike', false],
                ],
                'solution' => "Step 1: Page 9 states submarines are used to go deep under water.\nAnswer: Submarine",
            ],
            [
                'name' => '[Board S3] Q10. How many metres are equal to 1 kilometre (page 10)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1,000 m', true],
                    ['100 m', false],
                    ['10,000 m', false],
                    ['10 m', false],
                ],
                'solution' => "Step 1: 1 km = 1,000 m.\nAnswer: 1,000 m",
            ],
            [
                'name' => '[Board S3] Q11. A school has 900 students. How many boats (capacity 20 people per boat) are needed for all of them?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['45 boats', true],
                    ['36 boats', false],
                    ['90 boats', false],
                    ['20 boats', false],
                ],
                'solution' => "Step 1: 900 ÷ 20 = 45 boats.\nAnswer: 45 boats",
            ],
            [
                'name' => '[Board S3] Q12. In the River Crossing Puzzle (page 11), what is the MINIMUM number of trips needed to ferry the lion, sheep, and grass safely across?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7 trips', true],
                    ['3 trips', false],
                    ['5 trips', false],
                    ['9 trips', false],
                ],
                'solution' => "Step 1: Minimum 7 crossings are required (sheep goes first, returns later when lion is taken).\nAnswer: 7 trips",
            ],
            [
                'name' => '[Board S3] Q13. In Mira’s table (page 13), if the digits are 4 and 5, what is 54 – 45?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9', true],
                    ['18', false],
                    ['27', false],
                    ['1', false],
                ],
                'solution' => "Step 1: 54 − 45 = 9.\nAnswer: 9",
            ],
            [
                'name' => '[Board S3] Q14. Write 23,004 in expanded form.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['20,000 + 3,000 + 4', true],
                    ['20,000 + 300 + 4', false],
                    ['2,000 + 300 + 4', false],
                    ['20,000 + 3,000 + 40', false],
                ],
                'solution' => "Step 1: 20,000 + 3,000 + 4.\nAnswer: 20,000 + 3,000 + 4",
            ],
            [
                'name' => '[Board S3] Q15. Fill in the blank: 43,001 = 3 Ten Thousand + ___ Thousand + 0 Hundreds + 1 One.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['13', true],
                    ['3', false],
                    ['4', false],
                    ['43', false],
                ],
                'solution' => "Step 1: 30,000 + 13,000 + 1 = 43,001.\nAnswer: 13",
            ],
            [
                'name' => '[Board S3] Q16. How many ₹10 notes are there in ₹65,342?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6,534', true],
                    ['653', false],
                    ['65', false],
                    ['6,530', false],
                ],
                'solution' => "Step 1: 65,340 ÷ 10 = 6,534 notes of ₹10.\nAnswer: 6,534",
            ],
            [
                'name' => '[Board S3] Q17. Which of the following numbers between 42,750 and 53,500 has 0 in its ones, tens, and hundreds places?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['48,000', true],
                    ['42,000', false],
                    ['54,000', false],
                    ['48,500', false],
                ],
                'solution' => "Step 1: 48,000 ends in 000 and lies between 42,750 and 53,500.\nAnswer: 48,000",
            ],
            [
                'name' => '[Board S3] Q18. In the "King’s Horses" puzzle, when 18 horses are arranged with 5 on each of the 4 sides, how many horses are counted twice (at the corners)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 horses', true],
                    ['1 horse', false],
                    ['4 horses', false],
                    ['0 horses', false],
                ],
                'solution' => "Step 1: 20 − 18 = 2 horses in the corners.\nAnswer: 2 horses",
            ],
            [
                'name' => "[Board S3] Q19. Assertion (A): 7,030 gives 7,000 when rounded to the nearest hundred and also 7,000 when rounded to the nearest thousand.\nReason (R): 7,030 is closer to 7,000 than to 7,100 or 8,000.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 7,030 is 30 away from 7,000, so both nearest hundred and nearest thousand are 7,000.\nAnswer: Both A and R are true, and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S3] Q20. Assertion (A): In the King’s Horses puzzle, 5 horses on each of 4 sides ALWAYS means there are 20 horses in the stable.\nReason (R): Horses placed in corner rooms belong to two sides at once and get counted twice.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'solution' => "Step 1: Double-counting corners allows 19 or 18 horses to still have 5 per side (A is false, R is true).\nAnswer: A is false, but R is true",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S3] Q21. Write the number names for: (a) 10,743 (check—write 39,593) and (b) 45,045.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) Thirty-nine thousand five hundred ninety-three; (b) Forty-five thousand forty-five', true],
                    ['(a) Thirty-nine thousand five hundred thirty-nine; (b) Forty-five thousand four hundred five', false],
                    ['(a) Three thousand five hundred ninety-three; (b) Four thousand forty-five', false],
                    ['(a) Ninety-three thousand five hundred ninety-three; (b) Fifty-four thousand forty-five', false],
                ],
                'solution' => "Step 1: 39,593 = Thirty-nine thousand five hundred ninety-three; 45,045 = Forty-five thousand forty-five.\nAnswer: (a) Thirty-nine thousand five hundred ninety-three; (b) Forty-five thousand forty-five",
            ],
            [
                'name' => '[Board S3] Q22. Round 5,789 to the nearest: (a) Ten, (b) Hundred, and (c) Thousand.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 5,790, (b) 5,800, (c) 6,000', true],
                    ['(a) 5,780, (b) 5,700, (c) 5,000', false],
                    ['(a) 5,790, (b) 5,700, (c) 6,000', false],
                    ['(a) 5,800, (b) 5,800, (c) 5,000', false],
                ],
                'solution' => "Step 1: Nearest ten = 5,790; nearest hundred = 5,800; nearest thousand = 6,000.\nAnswer: (a) 5,790, (b) 5,800, (c) 6,000",
            ],
            [
                'name' => '[Board S3] Q23. Write the expanded form of: (a) 8,062 and (b) 9,980.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 8,000 + 60 + 2; (b) 9,000 + 900 + 80', true],
                    ['(a) 800 + 60 + 2; (b) 9,000 + 90 + 8', false],
                    ['(a) 8,000 + 600 + 2; (b) 9,000 + 900 + 8', false],
                    ['(a) 8,000 + 6 + 2; (b) 900 + 90 + 8', false],
                ],
                'solution' => "Step 1: 8,062 = 8,000 + 60 + 2; 9,980 = 9,000 + 900 + 80.\nAnswer: (a) 8,000 + 60 + 2; (b) 9,000 + 900 + 80",
            ],
            [
                'name' => '[Board S3] Q24. Find how many: (a) ₹100 notes are in ₹65,342; and (b) ₹500 notes are in ₹7,934.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 653; (b) 15', true],
                    ['(a) 65; (b) 14', false],
                    ['(a) 6,534; (b) 15', false],
                    ['(a) 653; (b) 79', false],
                ],
                'solution' => "Step 1: 65,300 ÷ 100 = 653; 7,500 ÷ 500 = 15.\nAnswer: (a) 653; (b) 15",
            ],
            [
                'name' => '[Board S3] Q25. Write 5 numbers between 23,568 and 24,234 (page 13, Q1) in increasing order.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['e.g. 23,600, 23,700, 23,800, 24,000, 24,200 (any 5 integers strictly between 23,568 and 24,234)', true],
                    ['23,500, 23,550, 23,600, 24,300, 24,400', false],
                    ['24,250, 24,300, 24,400, 24,500, 24,600', false],
                    ['23,100, 23,200, 23,300, 23,400, 23,500', false],
                ],
                'solution' => "Step 1: Any five numbers > 23,568 and < 24,234 are valid (e.g. 23,600 to 24,200).\nAnswer: e.g. 23,600, 23,700, 23,800, 24,000, 24,200 (any 5 integers strictly between 23,568 and 24,234)",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S3] Q26. Complete the sequences (page 5): (a) 5,501, 6,401, 7,301, ___, ___, ___; (b) 10,794, 10,796, 10,798, ___, ___.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 8,201, 9,101, 10,001; (b) 10,800, 10,802', true],
                    ['(a) 8,301, 9,301, 10,301; (b) 10,800, 10,802', false],
                    ['(a) 8,201, 9,101, 10,001; (b) 10,799, 10,800', false],
                    ['(a) 8,101, 9,001, 9,901; (b) 10,800, 10,804', false],
                ],
                'solution' => "Step 1: (a) +900 each step: 8,201, 9,101, 10,001. (b) +2 each step: 10,800, 10,802.\nAnswer: (a) 8,201, 9,101, 10,001; (b) 10,800, 10,802",
            ],
            [
                'name' => '[Board S3] Q27. Digit Swap (page 7, Q5): Using 10,593, interchange two digits to make: (i) a number between 11,000 and 15,000; (ii) a number > 35,000; and using 48,247, make (iii) the smallest possible number.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) 13,590; (ii) 90,513 (or 50,193); (iii) 28,447', true],
                    ['(i) 15,093; (ii) 30,591; (iii) 42,847', false],
                    ['(i) 13,590; (ii) 19,503; (iii) 84,247', false],
                    ['(i) 10,953; (ii) 50,193; (iii) 47,248', false],
                ],
                'solution' => "Step 1: 10,593 → swap 0 & 3 (13,590); swap 1 & 9 (90,513). 48,247 → swap 4 & 2 (28,447).\nAnswer: (i) 13,590; (ii) 90,513 (or 50,193); (iii) 28,447",
            ],
            [
                'name' => '[Board S3] Q28. Fill in the regrouping blanks (page 14–15, Q8): (a) 68 = ___ Tens + 18 Ones; (b) 607 = 4 Hundreds + ___ Ones; (c) 5,621 = 4 Thousand + ___ Hundreds + 2 Tens + ___ Ones.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 5; (b) 207; (c) 16 Hundreds and 1 One', true],
                    ['(a) 6; (b) 7; (c) 6 Hundreds and 1 One', false],
                    ['(a) 5; (b) 207; (c) 6 Hundreds and 21 Ones', false],
                    ['(a) 4; (b) 207; (c) 16 Hundreds and 1 One', false],
                ],
                'solution' => "Step 1: 50+18=68; 400+207=607; 4000+1600+20+1=5,621.\nAnswer: (a) 5; (b) 207; (c) 16 Hundreds and 1 One",
            ],
            [
                'name' => '[Board S3] Q29. A school has 900 students going on a trip. Find the number of vehicles needed for: (a) Bicycle (2), (b) Car (4), and (c) Big car (6) (page 10, Q2).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 450 bicycles; (b) 225 cars; (c) 150 big cars', true],
                    ['(a) 450 bicycles; (b) 300 cars; (c) 150 big cars', false],
                    ['(a) 300 bicycles; (b) 225 cars; (c) 180 big cars', false],
                    ['(a) 450 bicycles; (b) 225 cars; (c) 90 big cars', false],
                ],
                'solution' => "Step 1: 900÷2 = 450; 900÷4 = 225; 900÷6 = 150.\nAnswer: (a) 450 bicycles; (b) 225 cars; (c) 150 big cars",
            ],
            [
                'name' => '[Board S3] Q30. In Mira’s 2-digit subtraction puzzle (page 13), list pairs of digits that give a 1-digit number in the 1st step, and find a pair that gives a difference of 27.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1st-step 9: consecutive digits like (4,5), (1,2), (7,8); Difference 27: digits differing by 3 like (4,1) or (5,2)', true],
                    ['1st-step 9: (1,9); Difference 27: (3,7)', false],
                    ['1st-step 9: (2,8); Difference 27: (4,5)', false],
                    ['No pair gives 9 in the 1st step', false],
                ],
                'solution' => "Step 1: |a − b| = 1 ⇒ 9(1) = 9 in step 1. |a − b| = 3 ⇒ 9(3) = 27.\nAnswer: 1st-step 9: consecutive digits like (4,5), (1,2), (7,8); Difference 27: digits differing by 3 like (4,1) or (5,2)",
            ],
            [
                'name' => '[Board S3] Q31. Compare the two numbers 9,990 and 49,014 using the place value chart (TTh, Th, H, T, O, page 7), and also check 7,835 rounded to nearest hundred vs nearest thousand.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['49,014 > 9,990 (4 TTh vs 0 TTh); 7,835 rounds to 7,800 (nearest hundred) and 8,000 (nearest thousand)', true],
                    ['9,990 > 49,014; 7,835 rounds to 7,800 and 7,000', false],
                    ['49,014 > 9,990; 7,835 rounds to 7,900 and 8,000', false],
                    ['49,014 > 9,990; 7,835 rounds to 8,000 for both', false],
                ],
                'solution' => "Step 1: 49,014 has 4 in TTh while 9,990 has 0 in TTh.\nStep 2: 7,835 → 7,800 (hundreds) and 8,000 (thousands).\nAnswer: 49,014 > 9,990 (4 TTh vs 0 TTh); 7,835 rounds to 7,800 (nearest hundred) and 8,000 (nearest thousand)",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S3] Q32. Write the number and number name for each token/place-value row (pages 3–4): (a) 1 TTh, 0 Th, 0 H, 3 T, 3 O; (b) 1 TTh, 0 Th, 4 H, 5 T, 8 O; (c) 1 TTh, 1 Th, 2 H, 1 T, 4 O; (d) 13,520; (e) 45,867.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 10,033 (Ten thousand thirty-three); (b) 10,458 (Ten thousand four hundred fifty-eight); (c) 11,214 (Eleven thousand two hundred fourteen); (d) Thirteen thousand five hundred twenty; (e) Forty-five thousand eight hundred sixty-seven', true],
                    ['(a) 10,330; (b) 10,458; (c) 11,214; (d) Thirteen thousand five hundred two; (e) Forty-five thousand eight hundred sixty-seven', false],
                    ['(a) 1,033; (b) 1,458; (c) 1,214; (d) Thirteen thousand five hundred twenty; (e) Forty-five thousand six hundred eighty-seven', false],
                    ['(a) 10,033; (b) 10,548; (c) 12,114; (d) Thirteen thousand twenty; (e) Fifty-four thousand eight hundred sixty-seven', false],
                ],
                'solution' => "Step 1: Match each place value TTh, Th, H, T, O to its figure and word form.\nAnswer: (a) 10,033 (Ten thousand thirty-three); (b) 10,458 (Ten thousand four hundred fifty-eight); (c) 11,214 (Eleven thousand two hundred fourteen); (d) Thirteen thousand five hundred twenty; (e) Forty-five thousand eight hundred sixty-seven",
            ],
            [
                'name' => '[Board S3] Q33. Solve all parts of Q8 (regrouping, page 14–15): (b) 68 = _T + 18O; (c) 607 = 4H + _O; (d) 5,621 = 4Th + _H + 2T + _O; (e) 7,069 = _Th + 20H + _O; (f) 37,608 = _TTh + 17Th + _H + 8O; (g) 43,001 = 3TTh + _Th + _H + 1O.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(b) 5; (c) 207; (d) 16, 1; (e) 5, 69; (f) 2, 6; (g) 13, 0', true],
                    ['(b) 6; (c) 7; (d) 6, 1; (e) 7, 69; (f) 3, 6; (g) 3, 0', false],
                    ['(b) 5; (c) 207; (d) 16, 1; (e) 7, 69; (f) 2, 6; (g) 10, 30', false],
                    ['(b) 5; (c) 27; (d) 16, 1; (e) 5, 609; (f) 2, 6; (g) 13, 0', false],
                ],
                'solution' => "Step 1: Verify sums: 50+18=68; 400+207=607; 4000+1600+20+1=5621; 5000+2000+69=7069; 20000+17000+600+8=37608; 30000+13000+0+1=43001.\nAnswer: (b) 5; (c) 207; (d) 16, 1; (e) 5, 69; (f) 2, 6; (g) 13, 0",
            ],
            [
                'name' => '[Board S3] Q34. In Mira’s 2-digit subtraction puzzle (page 12–13), explain: (i) why the difference is always a multiple of 9; (ii) find pairs of digits that reach 9 in the 3rd subtraction; and (iii) give the maximum number of subtractions possible.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) (10a+b)–(10b+a) = 9(a–b); (ii) e.g. (1,4) or (1,9) (3 steps to reach 9); (iii) Maximum is 5 steps (e.g. (0,9): 81→63→27→45→9)', true],
                    ['(i) Multiple of 10; (ii) (4,5); (iii) Maximum 1 step', false],
                    ['(i) Always 36; (ii) (3,7); (iii) Infinite steps', false],
                    ['(i) Multiple of 5; (ii) (2,8); (iii) Maximum 2 steps', false],
                ],
                'solution' => "Step 1: Every difference is 9|a−b|. Pairs like (1,4) or (1,9) take 3 steps to reach 9.\nStep 2: Maximum is 5 steps (e.g. (0,9): 90−09=81 → 81−18=63 → 63−36=27 → 72−27=45 → 54−45=9).\nAnswer: (i) (10a+b)–(10b+a) = 9(a–b); (ii) e.g. (1,4) or (1,9) (3 steps to reach 9); (iii) Maximum is 5 steps (e.g. (0,9): 81→63→27→45→9)",
            ],
            [
                'name' => '[Board S3] Q35. Arrange BOTH sets in order: (a) electric bike prices in ascending order (page 13, Q4); and (b) town populations in descending order (page 14, Q5).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) ₹39,999 < ₹49,900 < ₹89,999 < ₹90,000 < ₹93,743 < ₹94,983; (b) 66,540 > 65,232 > 56,380 > 53,231 > 51,336 > 45,858', true],
                    ['(a) ₹39,999 < ₹49,900 < ₹90,000 < ₹89,999 < ₹93,743 < ₹94,983; (b) 66,540 > 65,232 > 56,380 > 53,231 > 51,336 > 45,858', false],
                    ['(a) ₹94,983 > ₹93,743 > ₹90,000; (b) 45,858 < 51,336 < 53,231', false],
                    ['(a) ₹39,999 < ₹89,999 < ₹49,900; (b) 65,232 > 66,540 > 56,380', false],
                ],
                'solution' => "Step 1: Ascending prices from ₹39,999 to ₹94,983.\nStep 2: Descending populations from 66,540 to 45,858.\nAnswer: (a) ₹39,999 < ₹49,900 < ₹89,999 < ₹90,000 < ₹93,743 < ₹94,983; (b) 66,540 > 65,232 > 56,380 > 53,231 > 51,336 > 45,858",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S3] Q36. Case Study 1 — School Trip Vehicles (Page 10):\n461 girls and 439 boys from a school are going on a trip.\n(i) How many autorickshaws (3 people each) are needed?\n(ii) How many aeroplanes (180 people each) are needed?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 300 autorickshaws; (ii) 5 aeroplanes', true],
                    ['(i) 225 autorickshaws; (ii) 10 aeroplanes', false],
                    ['(i) 300 autorickshaws; (ii) 36 aeroplanes', false],
                    ['(i) 450 autorickshaws; (ii) 5 aeroplanes', false],
                ],
                'solution' => "Step 1: Total = 461 + 439 = 900.\nStep 2: 900 ÷ 3 = 300 autorickshaws; 900 ÷ 180 = 5 aeroplanes.\nAnswer: (i) 300 autorickshaws; (ii) 5 aeroplanes",
            ],
            [
                'name' => "[Board S3] Q37. Case Study 2 — Currency Notes Counter (Page 15, Q9):\nA cashier counts ₹7,934 and ₹65,342 in different denominations.\n(i) How many ₹100 notes can be made from ₹7,934?\n(ii) How many ₹500 notes can be made from ₹65,342?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 79 notes of ₹100; (ii) 130 notes of ₹500', true],
                    ['(i) 793 notes of ₹100; (ii) 130 notes of ₹500', false],
                    ['(i) 79 notes of ₹100; (ii) 65 notes of ₹500', false],
                    ['(i) 7 notes of ₹100; (ii) 653 notes of ₹500', false],
                ],
                'solution' => "Step 1: 7,900 ÷ 100 = 79.\nStep 2: 65,000 ÷ 500 = 130.\nAnswer: (i) 79 notes of ₹100; (ii) 130 notes of ₹500",
            ],
            [
                'name' => "[Board S3] Q38. Case Study 3 — Hungry Rabbit Rounding (Page 7–8):\nA rabbit is at 2,346 on a number line, with food kept at neighbouring tens, hundreds, or thousands.\n(i) How many jumps does the rabbit take to reach its nearest ten (2,350)?\n(ii) How many jumps does it take to reach its nearest hundred (2,300) vs nearest thousand (2,000)?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 4 jumps to 2,350; (ii) 46 jumps to 2,300 and 346 jumps to 2,000', true],
                    ['(i) 6 jumps to 2,340; (ii) 54 jumps to 2,400 and 654 jumps to 3,000', false],
                    ['(i) 4 jumps to 2,350; (ii) 54 jumps to 2,400 and 346 jumps to 2,000', false],
                    ['(i) 46 jumps; (ii) 346 jumps', false],
                ],
                'solution' => "Step 1: 2,350 − 2,346 = 4 jumps.\nStep 2: 2,346 − 2,300 = 46 jumps; 2,346 − 2,000 = 346 jumps.\nAnswer: (i) 4 jumps to 2,350; (ii) 46 jumps to 2,300 and 346 jumps to 2,000",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'We the Travellers — I, Board Set-3',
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
