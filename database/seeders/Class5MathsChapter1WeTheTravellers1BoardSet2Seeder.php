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

class Class5MathsChapter1WeTheTravellers1BoardSet2Seeder extends Seeder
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
                'name' => '[Board S2] Q1. 10 Hundreds = 1 Thousand (1,000). What is 10 Thousands equal to?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10,000 (Ten Thousand)', true],
                    ['1,000', false],
                    ['100', false],
                    ['1,00,000', false],
                ],
                'solution' => "Step 1: 10 Thousands = Ten Thousand = 10,000.\nAnswer: 10,000 (Ten Thousand)",
            ],
            [
                'name' => '[Board S2] Q2. Which number is formed by 1 TTh + 1 Th + 2 H + 1 T + 4 O (page 4)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['11,214', true],
                    ['12,114', false],
                    ['11,124', false],
                    ['1,214', false],
                ],
                'solution' => "Step 1: 10,000 + 1,000 + 200 + 10 + 4 = 11,214.\nAnswer: 11,214",
            ],
            [
                'name' => '[Board S2] Q3. Write "Thirty-six thousand one" in figures (with comma).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['36,001', true],
                    ['36,010', false],
                    ['36,100', false],
                    ['3,601', false],
                ],
                'solution' => "Step 1: 36 thousands + 0 hundreds + 0 tens + 1 one = 36,001.\nAnswer: 36,001",
            ],
            [
                'name' => '[Board S2] Q4. Complete the sequence (page 5, f): 10,992 → 10,993 → ___ → ___ (what is the 8th number after 10,993, i.e. 7 steps after 10,993)? Wait—what number comes immediately after 10,999?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['11,000', true],
                    ['10,100', false],
                    ['12,000', false],
                    ['10,990', false],
                ],
                'solution' => "Step 1: 10,999 + 1 = 11,000.\nAnswer: 11,000",
            ],
            [
                'name' => '[Board S2] Q5. Complete the pattern (page 5, g): 10,794 → 10,796 → 10,798 → ___',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10,800', true],
                    ['10,799', false],
                    ['10,802', false],
                    ['11,000', false],
                ],
                'solution' => "Step 1: Each step adds 2: 10,798 + 2 = 10,800.\nAnswer: 10,800",
            ],
            [
                'name' => '[Board S2] Q6. Which of the following is the LARGEST number among: 40,347; 40,473; 47,340; 73,404; 74,430?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['74,430', true],
                    ['73,404', false],
                    ['47,340', false],
                    ['40,473', false],
                ],
                'solution' => "Step 1: 74,430 > 73,404 > 47,340 > 40,473 > 40,347.\nAnswer: 74,430",
            ],
            [
                'name' => '[Board S2] Q7. What is 2,346 rounded to the nearest HUNDRED (page 8)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2,300 (46 jumps)', true],
                    ['2,400 (54 jumps)', false],
                    ['2,350', false],
                    ['2,000', false],
                ],
                'solution' => "Step 1: 2,346 is 46 away from 2,300 and 54 away from 2,400, so nearest hundred is 2,300.\nAnswer: 2,300 (46 jumps)",
            ],
            [
                'name' => '[Board S2] Q8. What is 4,017 rounded to the nearest HUNDRED and nearest THOUSAND?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4,000 and 4,000', true],
                    ['4,100 and 4,000', false],
                    ['4,020 and 4,000', false],
                    ['4,000 and 5,000', false],
                ],
                'solution' => "Step 1: 4,017 is closest to 4,000 for both nearest hundred and nearest thousand.\nAnswer: 4,000 and 4,000",
            ],
            [
                'name' => '[Board S2] Q9. Which animals have been used for travelling in deserts, and which in hilly/snow-covered regions (page 9)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Deserts: camels; Hilly/snowy: yaks, dogs, and reindeers', true],
                    ['Deserts: yaks; Hilly/snowy: camels', false],
                    ['Deserts: submarines; Snowy: elephants', false],
                    ['Deserts: ships; Snowy: bullocks only', false],
                ],
                'solution' => "Step 1: Page 9 states camels in deserts, and yaks, dogs, and reindeers in hilly/snowy regions.\nAnswer: Deserts: camels; Hilly/snowy: yaks, dogs, and reindeers",
            ],
            [
                'name' => '[Board S2] Q10. Which mode of transport covers the GREATEST distance in an hour (minimum 28,000 km/hr, page 10)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Spacecraft', true],
                    ['Aircraft (750–920 km)', false],
                    ['Train (40–160 km)', false],
                    ['Ship (25–45 km)', false],
                ],
                'solution' => "Step 1: Spacecraft travels minimum 28,000 km in an hour.\nAnswer: Spacecraft",
            ],
            [
                'name' => '[Board S2] Q11. A school has 900 students going on a trip. How many minibuses (capacity 25) are needed?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['36', true],
                    ['45', false],
                    ['25', false],
                    ['90', false],
                ],
                'solution' => "Step 1: 900 ÷ 25 = 36 minibuses.\nAnswer: 36",
            ],
            [
                'name' => '[Board S2] Q12. In Mira’s table (page 13), if the two digits are 2 and 8, what is 82 – 28?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['54 (which is 9 × (8 – 2) = 9 × 6)', true],
                    ['64', false],
                    ['45', false],
                    ['36', false],
                ],
                'solution' => "Step 1: 82 − 28 = 54 = 9 × 6.\nAnswer: 54 (which is 9 × (8 – 2) = 9 × 6)",
            ],
            [
                'name' => '[Board S2] Q13. Which two digits give a difference of 27 between the two 2-digit numbers formed by them (page 13)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Any pair differing by 3 (e.g. 4 and 1: 41 – 14 = 27)', true],
                    ['Any pair differing by 4 (e.g. 3 and 7)', false],
                    ['Any pair differing by 1 (e.g. 4 and 5)', false],
                    ['Any pair differing by 8 (e.g. 1 and 9)', false],
                ],
                'solution' => "Step 1: 9 × (difference of digits) = 27 ⇒ difference of digits = 3.\nAnswer: Any pair differing by 3 (e.g. 4 and 1: 41 – 14 = 27)",
            ],
            [
                'name' => '[Board S2] Q14. Write 70,405 in expanded form.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['70,000 + 400 + 5', true],
                    ['7,000 + 400 + 5', false],
                    ['70,000 + 40 + 5', false],
                    ['70,000 + 4,000 + 5', false],
                ],
                'solution' => "Step 1: 7 in TTh (70,000), 4 in H (400), 5 in O (5) ⇒ 70,000 + 400 + 5.\nAnswer: 70,000 + 400 + 5",
            ],
            [
                'name' => '[Board S2] Q15. Fill in the blank: 37,608 = ___ Ten Thousand + 17 Thousand + ___ Hundreds + 8 Ones.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 Ten Thousand and 6 Hundreds', true],
                    ['3 Ten Thousand and 6 Hundreds', false],
                    ['2 Ten Thousand and 60 Hundreds', false],
                    ['3 Ten Thousand and 7 Hundreds', false],
                ],
                'solution' => "Step 1: 20,000 + 17,000 = 37,000, plus 600 + 8 = 37,608.\nAnswer: 2 Ten Thousand and 6 Hundreds",
            ],
            [
                'name' => '[Board S2] Q16. How many ₹100 notes are there in ₹7,934?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['79', true],
                    ['793', false],
                    ['7', false],
                    ['70', false],
                ],
                'solution' => "Step 1: 7,900 ÷ 100 = 79 notes of ₹100.\nAnswer: 79",
            ],
            [
                'name' => '[Board S2] Q17. How many ₹500 notes are there in ₹7,934?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['15', true],
                    ['7', false],
                    ['14', false],
                    ['16', false],
                ],
                'solution' => "Step 1: 15 × 500 = 7,500 (7,934 ÷ 500 = 15 with remainder 434).\nAnswer: 15",
            ],
            [
                'name' => '[Board S2] Q18. Why do we use commas when writing large numbers like 45,867?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['To help us read large numbers easily by separating place-value periods', true],
                    ['To add the digits together', false],
                    ['To round the number to the nearest ten', false],
                    ['To make the number smaller', false],
                ],
                'solution' => "Step 1: Page 2 notes: 'We use a comma to help us read large numbers easily.'\nAnswer: To help us read large numbers easily by separating place-value periods",
            ],
            [
                'name' => "[Board S2] Q19. Assertion (A): 6,999 gives 7,000 both when rounded to the nearest hundred and when rounded to the nearest thousand.\nReason (R): 6,999 is only 1 away from 7,000, which is both a multiple of 100 and a multiple of 1,000.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 7,000 is the closest hundred and closest thousand to 6,999.\nAnswer: Both A and R are true, and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S2] Q20. Assertion (A): In Mira’s 2-digit subtraction puzzle, 91 – 19 = 72, and 72 is NOT a multiple of 9.\nReason (R): The difference between any 2-digit number and its digit-reversed number is always 9 times the difference of its digits.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'solution' => "Step 1: 72 = 9 × 8 IS a multiple of 9, so A is false and R is true.\nAnswer: A is false, but R is true",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S2] Q21. Write the number names for: (a) 13,579 and (b) 81,200.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) Thirteen thousand five hundred seventy-nine; (b) Eighty-one thousand two hundred', true],
                    ['(a) Thirteen thousand five hundred ninety-seven; (b) Eighty-one thousand twenty', false],
                    ['(a) Thirty-one thousand five hundred seventy-nine; (b) Eighteen thousand two hundred', false],
                    ['(a) One thousand three hundred seventy-nine; (b) Eight thousand two hundred', false],
                ],
                'solution' => "Step 1: 13,579 = Thirteen thousand five hundred seventy-nine; 81,200 = Eighty-one thousand two hundred.\nAnswer: (a) Thirteen thousand five hundred seventy-nine; (b) Eighty-one thousand two hundred",
            ],
            [
                'name' => '[Board S2] Q22. Round 8,203 to the nearest: (a) Ten, (b) Hundred, and (c) Thousand.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 8,200, (b) 8,200, (c) 8,000', true],
                    ['(a) 8,210, (b) 8,300, (c) 9,000', false],
                    ['(a) 8,200, (b) 8,300, (c) 8,000', false],
                    ['(a) 8,203, (b) 8,200, (c) 8,000', false],
                ],
                'solution' => "Step 1: Nearest ten = 8,200; nearest hundred = 8,200; nearest thousand = 8,000.\nAnswer: (a) 8,200, (b) 8,200, (c) 8,000",
            ],
            [
                'name' => '[Board S2] Q23. Fill in the blanks: (a) 5,621 = 4 Thousand + ___ Hundreds + 2 Tens + ___ Ones; (b) 43,001 = 3 Ten Thousand + ___ Thousand + ___ Hundreds + 1 Ones.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 16 Hundreds, 1 One; (b) 13 Thousand, 0 Hundreds', true],
                    ['(a) 6 Hundreds, 1 One; (b) 3 Thousand, 0 Hundreds', false],
                    ['(a) 16 Hundreds, 21 Ones; (b) 13 Thousand, 1 Hundred', false],
                    ['(a) 12 Hundreds, 1 One; (b) 10 Thousand, 3 Hundreds', false],
                ],
                'solution' => "Step 1: 5,621 = 4,000 + 1,600 + 20 + 1; 43,001 = 30,000 + 13,000 + 0 + 1.\nAnswer: (a) 16 Hundreds, 1 One; (b) 13 Thousand, 0 Hundreds",
            ],
            [
                'name' => '[Board S2] Q24. Find how many: (a) thousands are in 7,934; and (b) thousands are in 65,342.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 7 thousands; (b) 65 thousands', true],
                    ['(a) 79 thousands; (b) 6 thousands', false],
                    ['(a) 9 thousands; (b) 5 thousands', false],
                    ['(a) 793 thousands; (b) 653 thousands', false],
                ],
                'solution' => "Step 1: 7,934 has 7 thousands; 65,342 has 65 thousands.\nAnswer: (a) 7 thousands; (b) 65 thousands",
            ],
            [
                'name' => '[Board S2] Q25. Explain why 9,990 is LESS than 49,014 even though 9 > 4 (page 7, Q4).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Because 49,014 has 4 in the Ten Thousands place (40,000), while 9,990 has 0 in the Ten Thousands place', true],
                    ['Because 9 is smaller than 4', false],
                    ['Because 9,990 has 5 digits', false],
                    ['Because 0 is in the tens place of 49,014', false],
                ],
                'solution' => "Step 1: Place value determines size: 4 Ten Thousands (40,000) > 0 Ten Thousands.\nAnswer: Because 49,014 has 4 in the Ten Thousands place (40,000), while 9,990 has 0 in the Ten Thousands place",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S2] Q26. Complete the patterns (page 5): (a) 456, 567, 678, ___, ___; (b) 10,105, 10,125, ___, ___; (c) 82,350, 83,350, ___, ___.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 789, 900; (b) 10,145, 10,165; (c) 84,350, 85,350', true],
                    ['(a) 789, 890; (b) 10,135, 10,145; (c) 84,350, 85,350', false],
                    ['(a) 789, 900; (b) 10,145, 10,165; (c) 83,450, 83,550', false],
                    ['(a) 779, 889; (b) 10,225, 10,325; (c) 84,350, 85,350', false],
                ],
                'solution' => "Step 1: (a) +111 each step: 789, 900. (b) +20 each step: 10,145, 10,165. (c) +1,000 each step: 84,350, 85,350.\nAnswer: (a) 789, 900; (b) 10,145, 10,165; (c) 84,350, 85,350",
            ],
            [
                'name' => '[Board S2] Q27. Arrange these numbers in increasing order (page 6, Q3): 40,347; 34,407; 40,473; 34,740; 73,404; 74,430; 47,340; 18,926.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['18,926 < 34,407 < 34,740 < 40,347 < 40,473 < 47,340 < 73,404 < 74,430', true],
                    ['18,926 < 34,740 < 34,407 < 40,347 < 40,473 < 47,340 < 73,404 < 74,430', false],
                    ['18,926 < 34,407 < 34,740 < 40,473 < 40,347 < 47,340 < 74,430 < 73,404', false],
                    ['34,407 < 18,926 < 34,740 < 40,347 < 40,473 < 47,340 < 73,404 < 74,430', false],
                ],
                'solution' => "Step 1: Compare TTh, then Th, then H, then T, then O.\nAnswer: 18,926 < 34,407 < 34,740 < 40,347 < 40,473 < 47,340 < 73,404 < 74,430",
            ],
            [
                'name' => '[Board S2] Q28. Digit Swap (page 7, Q5b & c): (i) Swap two digits of 10,593 to make a number > 35,000; (ii) Swap two digits of 48,247 to make a number as big as possible.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) 90,513 (or 50,193); (ii) 84,247', true],
                    ['(i) 19,503; (ii) 48,742', false],
                    ['(i) 30,591; (ii) 28,447', false],
                    ['(i) 90,513; (ii) 78,244', false],
                ],
                'solution' => "Step 1: For > 35,000, put 9 or 5 in TTh place (90,513 or 50,193). For biggest in 48,247, swap 4 and 8 → 84,247.\nAnswer: (i) 90,513 (or 50,193); (ii) 84,247",
            ],
            [
                'name' => '[Board S2] Q29. Give two examples each of numbers having the same: (a) nearest ten and nearest hundred; (b) nearest hundred and nearest thousand (page 9, Q3).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) e.g. 8,203 and 2,304 (nearest 10 & 100 are 8,200 and 2,300); (b) e.g. 4,017 and 7,030 (nearest 100 & 1,000 are 4,000 and 7,000)', true],
                    ['(a) 2,346 and 3,176; (b) 5,789 and 7,835', false],
                    ['(a) 19 and 21; (b) 7,126 and 7,835', false],
                    ['No numbers have this property', false],
                ],
                'solution' => "Step 1: Any number within ±4 of a multiple of 100 works for (a); within ±49 of a multiple of 1,000 works for (b).\nAnswer: (a) e.g. 8,203 and 2,304 (nearest 10 & 100 are 8,200 and 2,300); (b) e.g. 4,017 and 7,030 (nearest 100 & 1,000 are 4,000 and 7,000)",
            ],
            [
                'name' => '[Board S2] Q30. Extend Mira’s 2-digit subtraction table (page 13) by choosing digit pairs whose differences are 2, 3, 5, and 7, and find the resulting 2-digit subtraction difference for each.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Diff 2 (e.g. 1,3 → 31–13=18); Diff 3 (e.g. 1,4 → 41–14=27); Diff 5 (e.g. 2,7 → 72–27=45); Diff 7 (e.g. 1,8 → 81–18=63)', true],
                    ['Diff 2 → 20; Diff 3 → 30; Diff 5 → 50; Diff 7 → 70', false],
                    ['Diff 2 → 9; Diff 3 → 18; Diff 5 → 36; Diff 7 → 54', false],
                    ['Diff 2 → 18; Diff 3 → 27; Diff 5 → 36; Diff 7 → 45', false],
                ],
                'solution' => "Step 1: Difference of reversed 2-digit numbers = 9 × (difference of digits): 9×2=18, 9×3=27, 9×5=45, 9×7=63.\nAnswer: Diff 2 (e.g. 1,3 → 31–13=18); Diff 3 (e.g. 1,4 → 41–14=27); Diff 5 (e.g. 2,7 → 72–27=45); Diff 7 (e.g. 1,8 → 81–18=63)",
            ],
            [
                'name' => '[Board S2] Q31. Answer for ₹7,934 (page 15, Q9a–d): (i) ₹10 notes, (ii) ₹100 notes, (iii) thousands, and (iv) ₹500 notes.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) 793; (ii) 79; (iii) 7; (iv) 15', true],
                    ['(i) 79; (ii) 7; (iii) 793; (iv) 14', false],
                    ['(i) 793; (ii) 79; (iii) 7; (iv) 7', false],
                    ['(i) 790; (ii) 79; (iii) 8; (iv) 16', false],
                ],
                'solution' => "Step 1: 793 tens, 79 hundreds, 7 thousands, and 15 × 500 = 7,500.\nAnswer: (i) 793; (ii) 79; (iii) 7; (iv) 15",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S2] Q32. Complete the Number & Number Name table (page 6, Q2) for: (a) 10,599, (b) Ten thousand seven hundred forty-three, (c) 45,045, (d) 26,050, and (e) Ninety thousand nine.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) Ten thousand five hundred ninety-nine; (b) 10,743; (c) Forty-five thousand forty-five; (d) Twenty-six thousand fifty; (e) 90,009', true],
                    ['(a) Ten thousand five hundred ninety; (b) 10,734; (c) Forty-five thousand four hundred five; (d) Twenty-six thousand five; (e) 90,090', false],
                    ['(a) One thousand five hundred ninety-nine; (b) 10,743; (c) Forty-five thousand forty-five; (d) Twenty-six thousand fifty; (e) 9,009', false],
                    ['(a) Ten thousand five hundred ninety-nine; (b) 17,043; (c) Forty-five thousand forty-five; (d) Twenty-six thousand fifty; (e) 90,009', false],
                ],
                'solution' => "Step 1: Read and write each 5-digit number carefully using TTh, Th, H, T, O places.\nAnswer: (a) Ten thousand five hundred ninety-nine; (b) 10,743; (c) Forty-five thousand forty-five; (d) Twenty-six thousand fifty; (e) 90,009",
            ],
            [
                'name' => '[Board S2] Q33. A school has 461 girls and 439 boys going on a trip (page 10, Q2). Find the total students and the number of vehicles needed for ALL eight modes: Bicycle (2), Autorickshaw (3), Car (4), Big car (6), Tempo (10), Boat (20), Minibus (25), Aeroplane (180).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Total = 900; 450, 300, 225, 150, 90, 45, 36, 5', true],
                    ['Total = 900; 450, 300, 225, 150, 90, 45, 35, 5', false],
                    ['Total = 900; 450, 300, 220, 150, 90, 45, 36, 6', false],
                    ['Total = 800; 400, 267, 200, 134, 80, 40, 32, 5', false],
                ],
                'solution' => "Step 1: 461 + 439 = 900; divide 900 by 2, 3, 4, 6, 10, 20, 25, 180.\nAnswer: Total = 900; 450, 300, 225, 150, 90, 45, 36, 5",
            ],
            [
                'name' => '[Board S2] Q34. In Mira’s 2-digit subtraction puzzle (page 12–13), explain: (i) what the difference between the two digits indicates; (ii) which pairs of digits give a 1-digit number in the 1st step; and (iii) how the chain 73 – 37 = 36 → 63 – 36 = 27 → 72 – 27 = 45 → 54 – 45 = 9 works.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) Multiplying digit difference by 9 gives the number difference; (ii) Consecutive digits (difference 1, e.g. 4 & 5); (iii) Each step yields a multiple of 9 until digit difference becomes 1, giving 9', true],
                    ['(i) Digit difference equals the final answer; (ii) 1 and 9; (iii) Differences are multiples of 10', false],
                    ['(i) Digit sum multiplied by 9; (ii) 3 and 7; (iii) Ends at 0', false],
                    ['No pattern exists in the differences', false],
                ],
                'solution' => "Step 1: (10a+b) − (10b+a) = 9(a − b). When a − b = 1, the difference is 9.\nAnswer: (i) Multiplying digit difference by 9 gives the number difference; (ii) Consecutive digits (difference 1, e.g. 4 & 5); (iii) Each step yields a multiple of 9 until digit difference becomes 1, giving 9",
            ],
            [
                'name' => '[Board S2] Q35. Explain the "King’s Horses" puzzle (page 15–16): (i) how the caretaker arranged 19 horses so each side of the square stable had 5 horses; (ii) how 18 horses can also be arranged with 5 on each side; and (iii) what mistake the king made in 4 × 5 = 20.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) 1 horse in one corner (counted twice: 19 + 1 = 20); (ii) 2 horses total in corners (18 + 2 = 20); (iii) The king counted corner horses twice instead of once', true],
                    ['(i) 4 horses in each corner; (ii) 5 horses in each middle room; (iii) King forgot to count corners', false],
                    ['(i) Impossible with 19 horses; (ii) Impossible with 18 horses', false],
                    ['(i) 5 horses in every room; (ii) 4 horses in every room', false],
                ],
                'solution' => "Step 1: Sum of 4 sides = Total horses + Sum of 4 corner rooms = 20.\nStep 2: 19 horses ⇒ 1 in corners; 18 horses ⇒ 2 in corners.\nAnswer: (i) 1 horse in one corner (counted twice: 19 + 1 = 20); (ii) 2 horses total in corners (18 + 2 = 20); (iii) The king counted corner horses twice instead of once",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S2] Q36. Case Study 1 — Tokens & Place Value (Page 3–4):\nA student builds numbers using 10,000, 1,000, 100, 10, and 1 tokens.\n(i) How many of each token are needed for 13,520?\n(ii) What number is represented by four 10,000 tokens, five 1,000 tokens, eight 100 tokens, six 10 tokens, and seven 1 tokens?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) One 10,000, three 1,000, five 100, two 10; (ii) 45,867', true],
                    ['(i) Thirteen 10,000, five 100, two 1; (ii) 45,687', false],
                    ['(i) One 10,000, three 1,000, two 100, five 10; (ii) 54,867', false],
                    ['(i) One 1,000, three 100, five 10, two 1; (ii) 4,586', false],
                ],
                'solution' => "Step 1: 13,520 = 1×10,000 + 3×1,000 + 5×100 + 2×10.\nStep 2: 40,000 + 5,000 + 800 + 60 + 7 = 45,867.\nAnswer: (i) One 10,000, three 1,000, five 100, two 10; (ii) 45,867",
            ],
            [
                'name' => "[Board S2] Q37. Case Study 2 — Travel Speeds & Distances (Page 10):\nIn one hour, a person travels 3–5 km on foot, 12–20 km by cycle, 40–60 km by motorbike, and 750–920 km by aircraft.\n(i) Using 1 km = 1,000 m, how many metres are in 15 km?\n(ii) If a train travels at 120 km per hour, how far does it go in 3 hours?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 15,000 m; (ii) 360 km', true],
                    ['(i) 1,500 m; (ii) 360 km', false],
                    ['(i) 15,000 m; (ii) 240 km', false],
                    ['(i) 1,50,000 m; (ii) 123 km', false],
                ],
                'solution' => "Step 1: 15 × 1,000 = 15,000 m.\nStep 2: 120 × 3 = 360 km.\nAnswer: (i) 15,000 m; (ii) 360 km",
            ],
            [
                'name' => "[Board S2] Q38. Case Study 3 — Car Odometer & Electric Bikes (Page 13):\nRavi’s car has travelled 56,987 km and Sheetal’s car has travelled 67,543 km.\n(i) How many more kilometres has Sheetal’s car travelled than Ravi’s car?\n(ii) Round both distances to the nearest thousand.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 10,556 km; (ii) Ravi: 57,000 km, Sheetal: 68,000 km', true],
                    ['(i) 11,556 km; (ii) Ravi: 56,000 km, Sheetal: 67,000 km', false],
                    ['(i) 10,556 km; (ii) Ravi: 57,000 km, Sheetal: 67,000 km', false],
                    ['(i) 10,456 km; (ii) Ravi: 56,990 km, Sheetal: 67,540 km', false],
                ],
                'solution' => "Step 1: 67,543 − 56,987 = 10,556 km.\nStep 2: 56,987 → 57,000; 67,543 → 68,000.\nAnswer: (i) 10,556 km; (ii) Ravi: 57,000 km, Sheetal: 68,000 km",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'We the Travellers — I, Board Set-2',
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
