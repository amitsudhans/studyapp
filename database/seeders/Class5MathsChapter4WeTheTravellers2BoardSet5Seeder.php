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

class Class5MathsChapter4WeTheTravellers2BoardSet5Seeder extends Seeder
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
                'name' => '[Board S5] Q1. Which vehicle typically has a fuel tank capacity of 150 to 500 litres (page 43)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Motorbike', false],
                    ['Car', false],
                    ['Lorry / Truck', true],
                    ['Train', false],
                ],
                'solution' => "Step 1: Lorries and trucks hold 150 to 500 litres.\nAnswer: Lorry / Truck",
            ],
            [
                'name' => '[Board S5] Q2. Add: 49 + 89.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['128', false],
                    ['138', true],
                    ['148', false],
                    ['139', false],
                ],
                'solution' => "Step 1: 49 + 89 = 138.\nAnswer: 138",
            ],
            [
                'name' => '[Board S5] Q3. If 921 − 137 = 784, then 784 + 137 equals:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['784', false],
                    ['921', true],
                    ['1,058', false],
                    ['137', false],
                ],
                'solution' => "Step 1: 784 + 137 = 921.\nAnswer: 921",
            ],
            [
                'name' => '[Board S5] Q4. Subtract: 70 − 43.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['27', true],
                    ['37', false],
                    ['33', false],
                    ['23', false],
                ],
                'solution' => "Step 1: 70 − 43 = 27.\nAnswer: 27",
            ],
            [
                'name' => '[Board S5] Q5. What is the difference between two successive sums of 2 consecutive numbers (e.g., 1+2 = 3 and 2+3 = 5)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1', false],
                    ['2', true],
                    ['3', false],
                    ['4', false],
                ],
                'solution' => "Step 1: 5 − 3 = 2, 7 − 5 = 2, 9 − 7 = 2.\nAnswer: 2",
            ],
            [
                'name' => '[Board S5] Q6. What is the longest distance one can travel by road (between Talon in Russia and Sagres in Portugal)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3,717 km', false],
                    ['10,228 km', false],
                    ['15,150 km', true],
                    ['2,700 km', false],
                ],
                'solution' => "Step 1: Page 46 states 15,150 km.\nAnswer: 15,150 km",
            ],
            [
                'name' => '[Board S5] Q7. Add: 1,749 + 17,490.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['18,239', false],
                    ['19,239', true],
                    ['19,139', false],
                    ['19,339', false],
                ],
                'solution' => "Step 1: 1,749 + 17,490 = 19,239.\nAnswer: 19,239",
            ],
            [
                'name' => '[Board S5] Q8. Add: 5,922 + 9,221.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['14,143', false],
                    ['15,143', true],
                    ['15,043', false],
                    ['15,243', false],
                ],
                'solution' => "Step 1: 5,922 + 9,221 = 15,143.\nAnswer: 15,143",
            ],
            [
                'name' => '[Board S5] Q9. Ships sailing from Mumbai Port to Chennai Port pass by which important port on the way (page 49)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Kolkata Port', false],
                    ['Cochin Port', true],
                    ['Delhi', false],
                    ['Varanasi', false],
                ],
                'solution' => "Step 1: Page 49 mentions Cochin Port.\nAnswer: Cochin Port",
            ],
            [
                'name' => '[Board S5] Q10. Subtract: 56,789 − 56.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['56,733', true],
                    ['56,723', false],
                    ['56,743', false],
                    ['56,845', false],
                ],
                'solution' => "Step 1: 56,789 − 56 = 56,733.\nAnswer: 56,733",
            ],
            [
                'name' => '[Board S5] Q11. Fill in the blank: 32 + ___ = 100.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['67', false],
                    ['68', true],
                    ['78', false],
                    ['58', false],
                ],
                'solution' => "Step 1: 100 − 32 = 68.\nAnswer: 68",
            ],
            [
                'name' => '[Board S5] Q12. Find the missing number: 56 − ___ = 9.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['46', false],
                    ['47', true],
                    ['48', false],
                    ['65', false],
                ],
                'solution' => "Step 1: 56 − 9 = 47.\nAnswer: 47",
            ],
            [
                'name' => '[Board S5] Q13. Which number is a 5-digit palindrome between 25,000 and 27,000?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['25,252', false],
                    ['25,352', true],
                    ['25,005', false],
                    ['26,620', false],
                ],
                'solution' => "Step 1: 25,352 reads the same forwards and backwards.\nAnswer: 25,352",
            ],
            [
                'name' => '[Board S5] Q14. What is the sum of two EVEN numbers (like 12 + 6) always?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Even', true],
                    ['Odd', false],
                    ['Prime', false],
                    ['Zero', false],
                ],
                'solution' => "Step 1: Even + Even = Even.\nAnswer: Even",
            ],
            [
                'name' => '[Board S5] Q15. In the Math Metric Mela (page 56), Raigad printed 20,863 certificates and 19,974 students attended. How many certificates were extra?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['889', true],
                    ['899', false],
                    ['789', false],
                    ['989', false],
                ],
                'solution' => "Step 1: 20,863 − 19,974 = 889.\nAnswer: 889",
            ],
            [
                'name' => '[Board S5] Q16. Add: 4,321 + 8,765.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12,086', false],
                    ['13,086', true],
                    ['13,186', false],
                    ['12,986', false],
                ],
                'solution' => "Step 1: 4,321 + 8,765 = 13,086.\nAnswer: 13,086",
            ],
            [
                'name' => '[Board S5] Q17. Which award did Priyanka Mohite receive in 2020 (page 55)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Bharat Ratna', false],
                    ['Tenzing Norgay National Adventure Award', true],
                    ['Nobel Prize', false],
                    ['Padma Vibhushan', false],
                ],
                'solution' => "Step 1: Page 55 notes the Tenzing Norgay National Adventure Award (formerly National Adventure Award).\nAnswer: Tenzing Norgay National Adventure Award",
            ],
            [
                'name' => '[Board S5] Q18. Subtract: 87,326 − 11,111.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['76,215', true],
                    ['76,225', false],
                    ['75,215', false],
                    ['76,115', false],
                ],
                'solution' => "Step 1: 87,326 − 11,111 = 76,215.\nAnswer: 76,215",
            ],
            [
                'name' => '[Board S5] Q19. Assertion (A): 4,578 − 2,222 = 2,356.\nReason (R): Subtracting each digit in its aligned place (8−2=6, 7−2=5, 5−2=3, 4−2=2) gives 2,356.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Place-by-place subtraction gives 2,356.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => '[Board S5] Q20. Assertion (A): The sum of 3 consecutive numbers can be either even or odd.\nReason (R): Starting with an odd number (1+2+3=6) gives an even sum, while starting with an even number (2+3+4=9) gives an odd sum.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Odd+Even+Odd = Even; Even+Odd+Even = Odd.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S5] Q21. Add: (a) 38 + 35; and (b) 15 + 79.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 73; (b) 94', true],
                    ['(a) 63; (b) 84', false],
                    ['(a) 73; (b) 84', false],
                    ['(a) 74; (b) 95', false],
                ],
                'solution' => "Step 1: 38 + 35 = 73; 15 + 79 = 94.\nAnswer: (a) 73; (b) 94",
            ],
            [
                'name' => '[Board S5] Q22. Subtract: (a) 82 − 37; and (b) 65 − 47.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 45; (b) 18', true],
                    ['(a) 55; (b) 28', false],
                    ['(a) 45; (b) 28', false],
                    ['(a) 35; (b) 18', false],
                ],
                'solution' => "Step 1: 82 − 37 = 45; 65 − 47 = 18.\nAnswer: (a) 45; (b) 18",
            ],
            [
                'name' => '[Board S5] Q23. Fill in the blanks: (a) 877 + ___ = 1,000; and (b) 666 + ___ = 1,000.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 123; (b) 334', true],
                    ['(a) 122; (b) 333', false],
                    ['(a) 133; (b) 344', false],
                    ['(a) 223; (b) 334', false],
                ],
                'solution' => "Step 1: 1,000 − 877 = 123; 1,000 − 666 = 334.\nAnswer: (a) 123; (b) 334",
            ],
            [
                'name' => '[Board S5] Q24. Find: (a) 777 + 77,777; and (b) 56 + 56,789.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 78,554; (b) 56,845', true],
                    ['(a) 78,454; (b) 56,835', false],
                    ['(a) 78,554; (b) 56,745', false],
                    ['(a) 77,554; (b) 56,845', false],
                ],
                'solution' => "Step 1: 777 + 77,777 = 78,554; 56 + 56,789 = 56,845.\nAnswer: (a) 78,554; (b) 56,845",
            ],
            [
                'name' => '[Board S5] Q25. Write one addition sentence and one subtraction sentence that follow from 824 − 234 = 590.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['590 + 234 = 824 and 824 − 590 = 234', true],
                    ['824 + 234 = 1,058 and 590 − 234 = 356', false],
                    ['590 + 234 = 814 and 824 − 590 = 244', false],
                    ['234 − 590 = 824', false],
                ],
                'solution' => "Step 1: 590 + 234 = 824; 824 − 590 = 234.\nAnswer: 590 + 234 = 824 and 824 − 590 = 234",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S5] Q26. Find: (a) 238 + 367; (b) 878 + 8,789; and (c) 2,009 + 7,388.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 605; (b) 9,667; (c) 9,397', true],
                    ['(a) 595; (b) 9,667; (c) 9,387', false],
                    ['(a) 605; (b) 9,567; (c) 9,397', false],
                    ['(a) 605; (b) 9,667; (c) 9,497', false],
                ],
                'solution' => "Step 1: 238+367=605; 878+8789=9667; 2009+7388=9397.\nAnswer: (a) 605; (b) 9,667; (c) 9,397",
            ],
            [
                'name' => '[Board S5] Q27. Subtract: (a) 458 − 226; (b) 65,447 − 47,299; and (c) 826 − 752.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 232; (b) 18,148; (c) 74', true],
                    ['(a) 232; (b) 18,248; (c) 84', false],
                    ['(a) 222; (b) 18,148; (c) 74', false],
                    ['(a) 232; (b) 17,148; (c) 64', false],
                ],
                'solution' => "Step 1: 458−226=232; 65447−47299=18148; 826−752=74.\nAnswer: (a) 232; (b) 18,148; (c) 74",
            ],
            [
                'name' => '[Board S5] Q28. Use the consecutive-number pattern to find: (a) 67 + 68 + 69; and (b) 237 + 238 + 239 + 240 + 241 + 242.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 204; (b) 1,437', true],
                    ['(a) 201; (b) 1,434', false],
                    ['(a) 204; (b) 1,440', false],
                    ['(a) 214; (b) 1,427', false],
                ],
                'solution' => "Step 1: 3×68 = 204; 3×(239+240) = 1,437.\nAnswer: (a) 204; (b) 1,437",
            ],
            [
                'name' => '[Board S5] Q29. Quickly subtract 9 or 99: (a) 67 − 9; (b) 187 − 99; and (c) 763 − 99.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 58; (b) 88; (c) 664', true],
                    ['(a) 57; (b) 87; (c) 663', false],
                    ['(a) 58; (b) 89; (c) 664', false],
                    ['(a) 59; (b) 88; (c) 665', false],
                ],
                'solution' => "Step 1: Subtract 10 or 100 and add 1.\nAnswer: (a) 58; (b) 88; (c) 664",
            ],
            [
                'name' => '[Board S5] Q30. In "Making Sums Equal" (page 42), Group 1 has (1, 2, 7, 9) and Group 2 has (3, 4, 5, 9). Find the initial sums and show why swapping 2 and 3 equalises them.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Initial sums: 19 and 21; swapping 2 and 3 adds 1 to 19 (= 20) and subtracts 1 from 21 (= 20)', true],
                    ['Initial sums: 18 and 22; swapping 2 and 3 makes both 21', false],
                    ['Initial sums: 19 and 21; swapping 2 and 5 makes both 20', false],
                    ['Initial sums: 20 and 20 already', false],
                ],
                'solution' => "Step 1: 1+2+7+9=19; 3+4+5+9=21. Swapping 2 and 3 gives 20 and 20.\nAnswer: Initial sums: 19 and 21; swapping 2 and 3 adds 1 to 19 (= 20) and subtracts 1 from 21 (= 20)",
            ],
            [
                'name' => '[Board S5] Q31. Answer Raghu’s torch puzzle (pages 54–55): (a) state after 23rd press; (b) for what press numbers is it ON; and (c) for what press numbers is it OFF?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) ON; (b) Odd presses (1, 3, 5, ...); (c) Even presses (2, 4, 6, ...)', true],
                    ['(a) OFF; (b) Even presses; (c) Odd presses', false],
                    ['(a) ON; (b) Even presses; (c) Odd presses', false],
                    ['(a) OFF; (b) Multiples of 3; (c) All others', false],
                ],
                'solution' => "Step 1: Starts OFF → 1st (odd) = ON, 2nd (even) = OFF.\nAnswer: (a) ON; (b) Odd presses (1, 3, 5, ...); (c) Even presses (2, 4, 6, ...)",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S5] Q32. Solve all 3 problems from page 51: (a) Truck capacity 8,250 kg with 3,675 kg cement and 2,850 kg steel — find remaining capacity; (b) School council with ₹70,500 spending ₹39,785 + ₹9,545 + ₹19,548 — find balance; (c) Mary’s final balance from ₹12,540 + ₹4,900 − (₹3,275 + ₹2,645 + ₹1,275).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 1,725 kg; (b) ₹1,622; (c) ₹10,245', true],
                    ['(a) 1,825 kg; (b) ₹622; (c) ₹9,245', false],
                    ['(a) 1,725 kg; (b) ₹2,622; (c) ₹10,345', false],
                    ['(a) 2,725 kg; (b) ₹1,622; (c) ₹11,245', false],
                ],
                'solution' => "Step 1: 8250−6525=1725; 70500−68878=1622; 17440−7195=10245.\nAnswer: (a) 1,725 kg; (b) ₹1,622; (c) ₹10,245",
            ],
            [
                'name' => '[Board S5] Q33. Solve the Math Metric Mela table (page 56) for Chittoor (18,225 printed, 18,104 attended), Jaunpur (19,043 printed, 19,265 attended), and Raigad (20,863 printed, 19,974 attended), and find the total certificates printed across all 3 districts.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Chittoor: 121 excess; Jaunpur: 222 short; Raigad: 889 excess; Total printed = 58,131', true],
                    ['Chittoor: 121 excess; Jaunpur: 222 short; Raigad: 889 excess; Total printed = 57,131', false],
                    ['Chittoor: 121 short; Jaunpur: 222 excess; Raigad: 889 excess; Total printed = 58,131', false],
                    ['Chittoor: 111 excess; Jaunpur: 212 short; Raigad: 899 excess; Total printed = 58,231', false],
                ],
                'solution' => "Step 1: Excess/short: +121, −222, +889.\nStep 2: 18,225 + 19,043 + 20,863 = 58,131.\nAnswer: Chittoor: 121 excess; Jaunpur: 222 short; Raigad: 889 excess; Total printed = 58,131",
            ],
            [
                'name' => '[Board S5] Q34. Using Priyanka Mohite’s table (page 55): (a) identify the highest and lowest peaks; (b) find the height difference between Everest (8,848 m) and Elbrus (5,642 m); (c) find the height difference between Kanchenjunga (8,586 m) and Elbrus (5,642 m); and (d) find her birth year if she was 20 in 2013.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) Everest and Elbrus; (b) 3,206 m; (c) 2,944 m; (d) 1993', true],
                    ['(a) Everest and Kilimanjaro; (b) 2,953 m; (c) 2,944 m; (d) 1992', false],
                    ['(a) Kanchenjunga and Elbrus; (b) 3,206 m; (c) 2,844 m; (d) 1993', false],
                    ['(a) Everest and Elbrus; (b) 3,106 m; (c) 2,944 m; (d) 1994', false],
                ],
                'solution' => "Step 1: Everest 8,848 m (highest), Elbrus 5,642 m (lowest).\nStep 2: 8848−5642=3206; 8586−5642=2944; 2013−20=1993.\nAnswer: (a) Everest and Elbrus; (b) 3,206 m; (c) 2,944 m; (d) 1993",
            ],
            [
                'name' => '[Board S5] Q35. Solve all 5 large-number operations: (a) 1,234 + 12,345; (b) 26,444 + 71,111; (c) 50,050 + 55,000; (d) 15,324 − 11,780; and (e) 12,345 − 1,234.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 13,579; (b) 97,555; (c) 1,05,050; (d) 3,544; (e) 11,111', true],
                    ['(a) 13,579; (b) 97,555; (c) 1,00,050; (d) 3,544; (e) 11,111', false],
                    ['(a) 13,479; (b) 96,555; (c) 1,05,050; (d) 3,644; (e) 11,101', false],
                    ['(a) 13,579; (b) 97,555; (c) 1,05,500; (d) 3,544; (e) 10,111', false],
                ],
                'solution' => "Step 1: Compute each 4-digit/5-digit sum and difference.\nAnswer: (a) 13,579; (b) 97,555; (c) 1,05,050; (d) 3,544; (e) 11,111",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S5] Q36. Case Study 1 — Cricket Runs & Factory Order (Page 56):\nVirat Kohli has scored 27,599 runs (6,758 runs less than Sachin Tendulkar). A factory produces 54,000 nuts and bolts per day and receives an order for 85,300.\n(i) How many runs has Sachin Tendulkar scored?\n(ii) How many more nuts and bolts must the factory produce?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 34,357 runs; (ii) 31,300 nuts and bolts', true],
                    ['(i) 20,841 runs; (ii) 31,300 nuts and bolts', false],
                    ['(i) 34,357 runs; (ii) 30,300 nuts and bolts', false],
                    ['(i) 33,357 runs; (ii) 21,300 nuts and bolts', false],
                ],
                'solution' => "Step 1: 27,599 + 6,758 = 34,357.\nStep 2: 85,300 − 54,000 = 31,300.\nAnswer: (i) 34,357 runs; (ii) 31,300 nuts and bolts",
            ],
            [
                'name' => "[Board S5] Q37. Case Study 2 — India’s North–South Corridor & Sea Route (Pages 46 & 49):\nIndia’s North–South Corridor (2019) connects Srinagar to Kanniyakumari (1,855 km + 1,862 km). The Mumbai–Chennai sea route is 2,700 km, with Cochin Port at 1,083 km from Mumbai.\n(i) What was the length of the North–South Corridor?\n(ii) How far is Chennai Port from Cochin Port by sea?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 3,717 km; (ii) 1,617 km', true],
                    ['(i) 3,617 km; (ii) 1,617 km', false],
                    ['(i) 3,717 km; (ii) 1,517 km', false],
                    ['(i) 3,817 km; (ii) 1,717 km', false],
                ],
                'solution' => "Step 1: 1,855 + 1,862 = 3,717 km.\nStep 2: 2,700 − 1,083 = 1,617 km.\nAnswer: (i) 3,717 km; (ii) 1,617 km",
            ],
            [
                'name' => "[Board S5] Q38. Case Study 3 — Consecutive Number Sums (Pages 45–46):\nStudents study sums of 2, 3, and 4 consecutive numbers.\n(i) Is the sum of 4 consecutive numbers always even or always odd?\n(ii) Find 48 + 49 + 50 + 51 + 52 without direct column addition.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Always even; (ii) 250', true],
                    ['(i) Always odd; (ii) 250', false],
                    ['(i) Always even; (ii) 245', false],
                    ['(i) Alternates even and odd; (ii) 255', false],
                ],
                'solution' => "Step 1: 4 consecutive numbers contain 2 even and 2 odd numbers → sum is always even.\nStep 2: 5 × 50 = 250.\nAnswer: (i) Always even; (ii) 250",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'We the Travellers — II, Board Set-5',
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
