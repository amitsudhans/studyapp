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

class Class5MathsChapter13AnimalJumpsBoardSet4Seeder extends Seeder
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
            ['name' => 'Chapter 13: Animal Jumps', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
            ['syllabus_id' => $syllabus->id]
        );

        $secA = 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)';
        $secB = 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)';
        $secC = 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)';
        $secD = 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)';
        $secE = 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)';

        $questions = [
            // Section A: MCQs (Q1-Q18) & Assertion-Reason (Q19-Q20)
            [
                'name' => 'Q1. Which of these is a factor of every non-zero number?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 is a factor of every number.',
                'options' => [
                    ['1', true],
                    ['0', false],
                    ['2', false],
                    ['5', false],
                ],
            ],
            [
                'name' => 'Q2. A number is always a _____ of itself.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'As noted on p. 165, "The number itself is always a multiple of itself" (since N × 1 = N).',
                'options' => [
                    ['Multiple (and also a factor)', true],
                    ['Prime', false],
                    ['Remainder', false],
                    ['Zero', false],
                ],
            ],
            [
                'name' => 'Q3. How many factors does 14 have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Factors of 14 are 1, 2, 7, and 14 — 4 factors.',
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['3', false],
                    ['6', false],
                ],
            ],
            [
                'name' => 'Q4. Which of the following is NOT a prime number?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 has 4 factors (1, 2, 5, 10), whereas 13 and 37 are prime.',
                'options' => [
                    ['10', true],
                    ['13', false],
                    ['37', false],
                    ['Both 13 and 37', false],
                ],
            ],
            [
                'name' => 'Q5. A rabbit jumps by 4 and a frog jumps by 3 starting from 0. Which of these is a common multiple of 3 and 4?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Common multiples of 3 and 4 are 12, 24, 36, ...',
                'options' => [
                    ['24', true],
                    ['16', false],
                    ['18', false],
                    ['21', false],
                ],
            ],
            [
                'name' => 'Q6. Which of these is the 5th common multiple of 2 and 3?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6, 12, 18, 24, 30. The 5th is 30.',
                'options' => [
                    ['30', true],
                    ['24', false],
                    ['18', false],
                    ['36', false],
                ],
            ],
            [
                'name' => 'Q7. What is the first common multiple of 5 and 10?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 is a multiple of both 5 and 10.',
                'options' => [
                    ['10', true],
                    ['5', false],
                    ['50', false],
                    ['20', false],
                ],
            ],
            [
                'name' => 'Q8. On Mowgli’s trail (p. 167), which animal is at position 12?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The frog is at position 12.',
                'options' => [
                    ['Frog', true],
                    ['Ant', false],
                    ['Spider', false],
                    ['Bird', false],
                ],
            ],
            [
                'name' => 'Q9. On p. 168, 10 is a common factor of which two marked animal positions on the trail?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '30 (bear) and 50 (rabbit) are divisible by 10.',
                'options' => [
                    ['30 and 50', true],
                    ['12 and 14', false],
                    ['21 and 39', false],
                    ['4 and 26', false],
                ],
            ],
            [
                'name' => 'Q10. Which of these is a common factor of 24 and 36?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Common factors of 24 and 36 are 1, 2, 3, 4, 6, 12.',
                'options' => [
                    ['6', true],
                    ['9', false],
                    ['8', false],
                    ['18', false],
                ],
            ],
            [
                'name' => 'Q11. What are the common factors of 20 and 5?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 and 5.',
                'options' => [
                    ['1 and 5', true],
                    ['1, 2, and 5', false],
                    ['5 and 10', false],
                    ['1 and 20', false],
                ],
            ],
            [
                'name' => 'Q12. What is the only common factor of 2 and 9?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 has factors 1, 2; 9 has factors 1, 3, 9. Only 1 is common.',
                'options' => [
                    ['1', true],
                    ['2', false],
                    ['3', false],
                    ['18', false],
                ],
            ],
            [
                'name' => 'Q13. Which statement is False?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Factors of even numbers do NOT have to be even (e.g., 3 is a factor of 6).',
                'options' => [
                    ['Factors of even numbers must be even', true],
                    ['Factors of odd numbers cannot be even', false],
                    ['0 cannot be a factor of any number', false],
                    ['The only common factor of consecutive numbers is 1', false],
                ],
            ],
            [
                'name' => 'Q14. Sher Khan hunts every 3rd day and Bagheera every 5th day. On which of these days will they hunt together?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Day 30 is a multiple of both 3 and 5.',
                'options' => [
                    ['Day 30', true],
                    ['Day 25', false],
                    ['Day 18', false],
                    ['Day 20', false],
                ],
            ],
            [
                'name' => 'Q15. Mowgli wants to meet Baloo at 30 without landing on Sher Khan at 25. Which jump length should he AVOID?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5 steps will land on 25 (5 × 5 = 25), so he must avoid 5 (and 1).',
                'options' => [
                    ['5 steps', true],
                    ['2 steps', false],
                    ['3 steps', false],
                    ['6 steps', false],
                ],
            ],
            [
                'name' => 'Q16. From the cards on p. 170, which number is divisible by 5 only?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '95 ends in 5, so it is divisible by 5 only (not 2 or 10).',
                'options' => [
                    ['95', true],
                    ['90', false],
                    ['84', false],
                    ['40', false],
                ],
            ],
            [
                'name' => 'Q17. From the cards on p. 170, which number is divisible by 2, 5, and 10?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '40 ends in 0, so it is divisible by 2, 5, and 10.',
                'options' => [
                    ['40', true],
                    ['25', false],
                    ['56', false],
                    ['55', false],
                ],
            ],
            [
                'name' => 'Q18. Which number is a factor of 20?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Factors of 20: 1, 2, 4, 5, 10, 20.',
                'options' => [
                    ['4', true],
                    ['3', false],
                    ['6', false],
                    ['8', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 16, 36, and 48 can all be reached by jumps of 4 steps from 0. Reason (R): 4 is a common factor of 16, 36, and 48.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R explains A.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', false],
                ],
            ],
            [
                'name' => 'Q20. Assertion (A): Multiples of odd numbers can never be even. Reason (R): Multiplying an odd number by 2 gives an even multiple.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (e.g., 3 × 2 = 6 is even), and R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', true],
                ],
            ],

            // Section B: Very Short Answer (VSA) (Q21-Q25)
            [
                'name' => 'Q21. Find all factors of 13 and 37.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '13: 1, 13; 37: 1, 37 (both are prime numbers).',
                'options' => [
                    ['13: 1, 13; 37: 1, 37', true],
                    ['13: 1, 3, 13; 37: 1, 3, 37', false],
                    ['13: 13 only; 37: 37 only', false],
                    ['13: 1, 2, 13; 37: 1, 37', false],
                ],
            ],
            [
                'name' => 'Q22. Find the first 5 common multiples of 5 and 8.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '40, 80, 120, 160, 200.',
                'options' => [
                    ['40, 80, 120, 160, 200', true],
                    ['5, 10, 15, 20, 25', false],
                    ['8, 16, 24, 32, 40', false],
                    ['20, 40, 60, 80, 100', false],
                ],
            ],
            [
                'name' => 'Q23. Find the common factors of 8 and 12, and of 12 and 13.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '8 and 12: 1, 2, 4. 12 and 13: 1.',
                'options' => [
                    ['1, 2, 4 and 1', true],
                    ['2, 4 and 1', false],
                    ['1, 2, 4 and 0', false],
                    ['1, 4 and 1, 12', false],
                ],
            ],
            [
                'name' => 'Q24. On p. 169 Q10(b), Kaa is at 21 and Akela is at 35. What jump > 1 lets Mowgli meet both?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '7 steps (since 7 is a common factor of 21 and 35).',
                'options' => [
                    ['7 steps', true],
                    ['3 steps', false],
                    ['5 steps', false],
                    ['14 steps', false],
                ],
            ],
            [
                'name' => 'Q25. Which 3 numbers from 90, 22, 38, 30, 75, 45, 40 are divisible by 2, 5, and 10?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '90, 30, and 40.',
                'options' => [
                    ['90, 30, and 40', true],
                    ['75, 45, and 40', false],
                    ['22, 38, and 90', false],
                    ['90, 75, and 30', false],
                ],
            ],

            // Section C: Short Answer (SA) (Q26-Q31)
            [
                'name' => 'Q26. On p. 164, 28, 36, 48, and 72 come out of the multiplier box. Find the possible multipliers (common factors) and the inputs if the multiplier is 4.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Possible multipliers: 1, 2, 4. With multiplier 4, inputs are 7, 9, 12, 18.',
                'options' => [
                    ['Multipliers: 1, 2, 4; Inputs for 4: 7, 9, 12, 18', true],
                    ['Multipliers: 2, 4, 8; Inputs for 4: 7, 9, 12, 18', false],
                    ['Multipliers: 1, 2, 4; Inputs for 4: 14, 18, 24, 36', false],
                    ['Multipliers: 1, 3, 4; Inputs for 4: 7, 9, 12, 16', false],
                ],
            ],
            [
                'name' => 'Q27. List all factors of 25, 32, and 46.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '25: 1, 5, 25; 32: 1, 2, 4, 8, 16, 32; 46: 1, 2, 23, 46.',
                'options' => [
                    ['25: 1,5,25; 32: 1,2,4,8,16,32; 46: 1,2,23,46', true],
                    ['25: 1,5; 32: 1,2,4,8,16; 46: 1,2,23', false],
                    ['25: 5,25; 32: 2,4,8,16,32; 46: 2,23,46', false],
                    ['25: 1,5,25; 32: 1,2,4,6,8,16,32; 46: 1,2,13,46', false],
                ],
            ],
            [
                'name' => 'Q28. Find the first 5 common multiples of 6 and 8, and of 6 and 9.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '6 & 8: 24, 48, 72, 96, 120. 6 & 9: 18, 36, 54, 72, 90.',
                'options' => [
                    ['6&8: 24,48,72,96,120; 6&9: 18,36,54,72,90', true],
                    ['6&8: 12,24,36,48,60; 6&9: 18,36,54,72,90', false],
                    ['6&8: 24,48,72,96,120; 6&9: 9,18,27,36,45', false],
                    ['6&8: 16,32,48,64,80; 6&9: 12,24,36,48,60', false],
                ],
            ],
            [
                'name' => 'Q29. Find the common factors of: (a) 4 and 16, (b) 3 and 5, (c) 6 and 27.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 1, 2, 4; (b) 1; (c) 1, 3.',
                'options' => [
                    ['(a) 1, 2, 4; (b) 1; (c) 1, 3', true],
                    ['(a) 1, 4; (b) 1, 3; (c) 1, 9', false],
                    ['(a) 2, 4; (b) 0; (c) 3', false],
                    ['(a) 1, 2, 4, 8; (b) 1; (c) 1, 3', false],
                ],
            ],
            [
                'name' => 'Q30. On p. 169 Q6, check which numbers among 0, 10, 16, 27, 36, 48 can be reached by 4-step jumps from 0.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '16 (4×4), 36 (4×9), and 48 (4×12) can be reached (4 is a common factor of 16, 36, 48). 10 and 27 cannot.',
                'options' => [
                    ['16, 36, and 48 (10 and 27 cannot)', true],
                    ['10, 16, and 36', false],
                    ['16, 27, and 48', false],
                    ['All of them can be reached', false],
                ],
            ],
            [
                'name' => 'Q31. Sort 90, 22, 75, 45, 66, 30, 56, 25, 40 into: (a) divisible by 2 only, (b) divisible by 5 only, (c) divisible by 2, 5, and 10.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 22, 66, 56; (b) 75, 45, 25; (c) 90, 30, 40.',
                'options' => [
                    ['(a) 22,66,56; (b) 75,45,25; (c) 90,30,40', true],
                    ['(a) 22,66,90; (b) 75,45,25; (c) 30,40,56', false],
                    ['(a) 22,66,56; (b) 75,45,30; (c) 90,25,40', false],
                    ['(a) 75,45,25; (b) 22,66,56; (c) 90,30,40', false],
                ],
            ],

            // Section D: Long Answer (LA) (Q32-Q35)
            [
                'name' => 'Q32. Find all factors of 10, 13, 20, 25, and 37 (p. 165), and classify which ones are prime numbers and why.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '10: 1,2,5,10; 13: 1,13 (prime); 20: 1,2,4,5,10,20; 25: 1,5,25; 37: 1,37 (prime). 13 and 37 are prime because each has only two factors: 1 and itself.',
                'options' => [
                    ['13 (1,13) & 37 (1,37) are prime (only 2 factors); 10, 20, 25 have >2 factors', true],
                    ['13, 25, and 37 are prime', false],
                    ['10 and 20 are prime', false],
                    ['None of them are prime', false],
                ],
            ],
            [
                'name' => 'Q33. On p. 167 Q2, food is at 64. Robby jumps by 4 and Deeku by 6 from 0. Show who lands on 64, and list the first 5 common multiples of 4 and 6.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Robby (4×16=64) lands on 64; Deeku (6×10=60, 6×11=66) misses 64. First 5 common multiples of 4 and 6: 12, 24, 36, 48, 60.',
                'options' => [
                    ['Robby lands on 64 (Deeku misses); common multiples: 12, 24, 36, 48, 60', true],
                    ['Deeku lands on 64; common multiples: 12, 24, 36, 48, 60', false],
                    ['Robby lands on 64; common multiples: 6, 12, 18, 24, 30', false],
                    ['Both land on 64; common multiples: 24, 48, 72, 96, 120', false],
                ],
            ],
            [
                'name' => 'Q34. Find all common factors of: (a) 24 and 36, (b) 12 and 16, (c) 9 and 21, (d) 12 and 15.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 1, 2, 3, 4, 6, 12; (b) 1, 2, 4; (c) 1, 3; (d) 1, 3.',
                'options' => [
                    ['(a) 1,2,3,4,6,12; (b) 1,2,4; (c) 1,3; (d) 1,3', true],
                    ['(a) 1,2,4,6; (b) 1,2,4,8; (c) 1,3; (d) 1,5', false],
                    ['(a) 1,2,3,4,6,12; (b) 1,4; (c) 1,9; (d) 1,3', false],
                    ['(a) 2,4,6,12; (b) 2,4; (c) 3; (d) 3', false],
                ],
            ],
            [
                'name' => 'Q35. Solve: (a) Sher Khan hunts every 3rd day and Bagheera every 5th day — find their first 3 joint hunting days; (b) Mowgli wants to visit Baloo (30) avoiding Sher Khan (25) — list valid jump lengths; (c) Mowgli wants to visit Kaa (21) and Akela (35) — find his jump > 1.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Days 15, 30, 45; (b) 2, 3, 6, 10, 15, or 30 steps; (c) 7 steps.',
                'options' => [
                    ['(a) 15, 30, 45; (b) 2,3,6,10,15,30; (c) 7 steps', true],
                    ['(a) 8, 16, 24; (b) 1, 5; (c) 3 steps', false],
                    ['(a) 15, 30, 45; (b) 5, 10, 15; (c) 5 steps', false],
                    ['(a) 10, 20, 30; (b) 2, 3, 6; (c) 7 steps', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36-Q38)
            [
                'name' => 'Q36. Case Study 1 (Arrays & Factors): A student arranges 12 tiles into rectangular arrays (p. 164): 3×4, 2×6, and 1×12. Answer: (i) List all 6 factors of 12. (ii) Which array(s) can be made for 13 tiles? (iii) Why is 13 called a prime number?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 1, 2, 3, 4, 6, 12; (ii) Only 1×13 (or 13×1); (iii) Because 13 has only 2 factors: 1 and itself.',
                'options' => [
                    ['(i) 1,2,3,4,6,12; (ii) Only 1×13; (iii) Only 2 factors (1 and 13)', true],
                    ['(i) 2,3,4,6; (ii) 2×6; (iii) Has 4 factors', false],
                    ['(i) 1,2,3,4,6,12; (ii) 3×4; (iii) Divisible by 2', false],
                    ['(i) 1,3,4,12; (ii) Only 1×13; (iii) Has 1 factor', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (True/False Exploration): Students test statements from p. 169 Q8. Answer: (i) Is "Factors of odd numbers cannot be even" True or False? (ii) Is "0 cannot be a factor of any number" True or False? (iii) Give a counterexample to "Factors of even numbers must be even".',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) True; (ii) True; (iii) 3 is an odd factor of 6 (or 1 is a factor of every even number).',
                'options' => [
                    ['(i) True, (ii) True, (iii) 3 is an odd factor of 6', true],
                    ['(i) False, (ii) True, (iii) 2 is a factor of 6', false],
                    ['(i) True, (ii) False, (iii) 4 is a factor of 8', false],
                    ['(i) False, (ii) False, (iii) 0 is a factor of 6', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Divisibility Rules): From p. 170, numbers 90, 30, 40 are divisible by 2, 5, and 10; 75, 45, 25, 95, 55 by 5 only; and 22, 38, 66, 78, 62, 84, 56 by 2 only. Answer: (i) What Ones digit do numbers divisible by 2, 5, and 10 have? (ii) What Ones digit do numbers divisible by 5 only have? (iii) Why are none divisible by 10 only?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 0; (ii) 5; (iii) Because every multiple of 10 is also divisible by 2 and 5.',
                'options' => [
                    ['(i) 0, (ii) 5, (iii) Every multiple of 10 is also divisible by 2 and 5', true],
                    ['(i) 5, (ii) 0, (iii) 10 is not a factor of 90', false],
                    ['(i) 0, (ii) 2, (iii) Multiples of 10 are odd', false],
                    ['(i) 2, (ii) 5, (iii) None end in 0', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Animal Jumps, Board Set-4', $questions);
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
                ['name' => $examName, 'subject_id' => $subject->id, 'chapter_id' => $chapter->id],
                ['syllabus_id' => $syllabus->id, 'standard_id' => $standard->id, 'type' => 1, 'duration' => 180, 'status' => 1, 'created_by' => $admin->id, 'total_mark' => 80]
            );

            $questionSync = [];
            foreach ($questionsData as $qData) {
                $question = Question::updateOrCreate(
                    ['name' => $qData['name'], 'standard_id' => $standard->id, 'subject_id' => $subject->id, 'chapter_id' => $chapter->id],
                    ['description' => $qData['description'], 'type' => 1, 'marks' => $qData['marks'], 'status' => 1, 'created_by' => $admin->id, 'solution' => $qData['solution']]
                );

                $options = $qData['options'];
                if (empty($qData['preserve_order'])) {
                    shuffle($options);
                }

                $question->answers()->delete();
                foreach ($options as [$optText, $isCorrect]) {
                    Answer::create(['question_id' => $question->id, 'name' => $optText, 'is_correct' => $isCorrect ? 1 : 0, 'status' => 1]);
                }

                $questionSync[$question->id] = ['status' => 1];
            }

            $exam->questions()->sync($questionSync);
            $exam->standards()->sync([$standard->id => ['status' => 1]]);
            $exam->recalculateTotalMarks();
        });
    }
}
