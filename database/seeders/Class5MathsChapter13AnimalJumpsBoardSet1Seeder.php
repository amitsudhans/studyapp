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

class Class5MathsChapter13AnimalJumpsBoardSet1Seeder extends Seeder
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
                'name' => 'Q1. On p. 164, the numbers 28, 36, 48, and 72 come out of the multiplier box. Which of these is a common factor of all four numbers?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1, 2, and 4 divide 28, 36, 48, and 72 completely, so 4 is a common factor.',
                'options' => [
                    ['4', true],
                    ['6', false],
                    ['8', false],
                    ['9', false],
                ],
            ],
            [
                'name' => 'Q2. In 3 × 5 = 15, the numbers 3 and 5 are called _____ of 15.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 and 5 are factors of 15, and 15 is a multiple of 3 and 5.',
                'options' => [
                    ['Factors', true],
                    ['Multiples', false],
                    ['Remainders', false],
                    ['Prime numbers', false],
                ],
            ],
            [
                'name' => 'Q3. Which of the following is NOT a factor of 12?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Factors of 12 are 1, 2, 3, 4, 6, and 12. 5 does not divide 12 completely.',
                'options' => [
                    ['5', true],
                    ['3', false],
                    ['4', false],
                    ['6', false],
                ],
            ],
            [
                'name' => 'Q4. Which of the following is a prime number (having only 1 and itself as factors)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '13 has only two factors: 1 and 13, so it is a prime number.',
                'options' => [
                    ['13', true],
                    ['14', false],
                    ['20', false],
                    ['25', false],
                ],
            ],
            [
                'name' => 'Q5. A rabbit takes jumps of 4 and a frog takes jumps of 3 starting from 0. What is the first number they will both touch?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The first common multiple of 3 and 4 is 12.',
                'options' => [
                    ['12', true],
                    ['6', false],
                    ['8', false],
                    ['24', false],
                ],
            ],
            [
                'name' => 'Q6. What are the first two common multiples of 3 and 6?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Spider (3) and grasshopper (6) both touch 6 and 12 first.',
                'options' => [
                    ['6 and 12', true],
                    ['3 and 6', false],
                    ['12 and 24', false],
                    ['9 and 18', false],
                ],
            ],
            [
                'name' => 'Q7. What is the first common multiple of 5 and 8?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5 × 8 = 40 is the first common multiple of 5 and 8.',
                'options' => [
                    ['40', true],
                    ['16', false],
                    ['20', false],
                    ['80', false],
                ],
            ],
            [
                'name' => 'Q8. On the cobbled road (p. 167), food is at 64. Robby jumps by 4 and Deeku jumps by 6 from 0. Who lands exactly on 64?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 × 16 = 64, so Robby lands on 64, whereas Deeku lands on 60 and then 66 (skipping 64).',
                'options' => [
                    ['Robby only', true],
                    ['Deeku only', false],
                    ['Both Robby and Deeku', false],
                    ['Neither of them', false],
                ],
            ],
            [
                'name' => 'Q9. On Mowgli’s trail (p. 168), 3 is a common factor of which group of animal positions?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 divides 9, 21, 39, and 57 completely.',
                'options' => [
                    ['9, 21, 39, and 57', true],
                    ['4, 12, 14, and 50', false],
                    ['10, 20, 30, and 50', false],
                    ['16, 27, 36, and 48', false],
                ],
            ],
            [
                'name' => 'Q10. How many common factors do 24 and 36 have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The common factors of 24 and 36 are 1, 2, 3, 4, 6, and 12 — 6 common factors.',
                'options' => [
                    ['6', true],
                    ['4', false],
                    ['3', false],
                    ['8', false],
                ],
            ],
            [
                'name' => 'Q11. What is the only common factor of 12 and 13?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '12 and 13 are consecutive numbers, so their only common factor is 1.',
                'options' => [
                    ['1', true],
                    ['2', false],
                    ['12', false],
                    ['0', false],
                ],
            ],
            [
                'name' => 'Q12. Which numbers from 0, 10, 16, 27, 36, 48 can be reached by jumps of 4 steps starting from 0?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 divides 16, 36, and 48 completely (not 10 or 27).',
                'options' => [
                    ['16, 36, and 48', true],
                    ['10, 16, and 36', false],
                    ['16, 27, and 48', false],
                    ['10, 27, and 36', false],
                ],
            ],
            [
                'name' => 'Q13. What are the common factors of 12 and 16?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Factors of 12: 1,2,3,4,6,12; Factors of 16: 1,2,4,8,16. Common factors: 1, 2, 4.',
                'options' => [
                    ['1, 2, and 4', true],
                    ['1, 2, and 3', false],
                    ['2, 4, and 8', false],
                    ['1, 4, and 6', false],
                ],
            ],
            [
                'name' => 'Q14. Which of the following statements is True?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '0 cannot be a factor of any number (you cannot divide a number by 0).',
                'options' => [
                    ['0 cannot be a factor of any number', true],
                    ['Factors of even numbers must be even', false],
                    ['Multiples of odd numbers cannot be even', false],
                    ['The common factor of consecutive numbers is 2', false],
                ],
            ],
            [
                'name' => 'Q15. Sher Khan hunts every 3rd day and Bagheera hunts every 5th day. Starting on the same day, on which days will they hunt together?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Common multiples of 3 and 5: 15th, 30th, 45th, ... days.',
                'options' => [
                    ['15th, 30th, 45th, ... days', true],
                    ['8th, 16th, 24th, ... days', false],
                    ['3rd, 5th, 10th, ... days', false],
                    ['10th, 20th, 30th, ... days', false],
                ],
            ],
            [
                'name' => 'Q16. Mowgli wants to reach Baloo at 30 while avoiding Sher Khan at 25. Which jump length works?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 steps reaches 30 (3 × 10 = 30) and skips 25 (25 is not a multiple of 3). 1 and 5 would land on 25.',
                'options' => [
                    ['3 steps', true],
                    ['5 steps', false],
                    ['1 step', false],
                    ['4 steps', false],
                ],
            ],
            [
                'name' => 'Q17. Which number from the sorting cards (p. 170) is divisible by 2, 5, and 10?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Numbers ending in 0 (90, 30, 40) are divisible by 2, 5, and 10.',
                'options' => [
                    ['90', true],
                    ['75', false],
                    ['66', false],
                    ['55', false],
                ],
            ],
            [
                'name' => 'Q18. Which number from the sorting cards (p. 170) is divisible by 5 only (and not 2 or 10)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Numbers ending in 5 (75, 45, 25, 95, 55) are divisible by 5 only.',
                'options' => [
                    ['75', true],
                    ['40', false],
                    ['30', false],
                    ['78', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): The only common factor of 12 and 13 is 1. Reason (R): Any two consecutive numbers have 1 as their only common factor.',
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
                'name' => 'Q20. Assertion (A): Factors of even numbers must always be even. Reason (R): 3 is a factor of 6, and 1 is a factor of every even number.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (even numbers can have odd factors like 1 and 3), and R is true as a counterexample.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', true],
                ],
            ],

            // Section B: Very Short Answer (VSA) (Q21-Q25)
            [
                'name' => 'Q21. List all the factors of 10 and 14.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Factors of 10: 1, 2, 5, 10. Factors of 14: 1, 2, 7, 14.',
                'options' => [
                    ['10: 1, 2, 5, 10; 14: 1, 2, 7, 14', true],
                    ['10: 2, 5; 14: 2, 7', false],
                    ['10: 1, 2, 5; 14: 1, 2, 7', false],
                    ['10: 1, 5, 10; 14: 1, 7, 14', false],
                ],
            ],
            [
                'name' => 'Q22. Why are 13 and 37 called prime numbers?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Each has only two factors: 1 and the number itself (only a single 1×N array can be made).',
                'options' => [
                    ['They have only two factors: 1 and the number itself', true],
                    ['They are divisible by 2 and 3', false],
                    ['They have more than 4 factors', false],
                    ['They are multiples of 5', false],
                ],
            ],
            [
                'name' => 'Q23. Find the first 5 common multiples of 2 and 3.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '6, 12, 18, 24, 30.',
                'options' => [
                    ['6, 12, 18, 24, 30', true],
                    ['2, 3, 6, 9, 12', false],
                    ['6, 10, 12, 18, 24', false],
                    ['3, 6, 9, 12, 15', false],
                ],
            ],
            [
                'name' => 'Q24. Find the common factors of 12 and 15, and of 9 and 21.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Common factors of 12 and 15: 1, 3. Common factors of 9 and 21: 1, 3.',
                'options' => [
                    ['1, 3 and 1, 3', true],
                    ['1, 5 and 1, 7', false],
                    ['3 only and 3 only', false],
                    ['1, 2, 3 and 1, 3, 9', false],
                ],
            ],
            [
                'name' => 'Q25. What jump length (greater than 1) can Mowgli choose to meet both Kaa at 21 and Akela at 35?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Common factors of 21 and 35 are 1 and 7, so 7 steps.',
                'options' => [
                    ['7 steps', true],
                    ['5 steps', false],
                    ['3 steps', false],
                    ['10 steps', false],
                ],
            ],

            // Section C: Short Answer (SA) (Q26-Q31)
            [
                'name' => 'Q26. Write all factors of 20 and 25.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Factors of 20: 1, 2, 4, 5, 10, 20. Factors of 25: 1, 5, 25.',
                'options' => [
                    ['20: 1, 2, 4, 5, 10, 20; 25: 1, 5, 25', true],
                    ['20: 1, 2, 5, 10, 20; 25: 1, 5', false],
                    ['20: 2, 4, 5, 10; 25: 5, 25', false],
                    ['20: 1, 4, 5, 20; 25: 1, 5, 15, 25', false],
                ],
            ],
            [
                'name' => 'Q27. Find the first 5 common multiples of: (a) 3 and 9, (b) 5 and 10.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 9, 18, 27, 36, 45; (b) 10, 20, 30, 40, 50.',
                'options' => [
                    ['(a) 9, 18, 27, 36, 45; (b) 10, 20, 30, 40, 50', true],
                    ['(a) 3, 6, 9, 12, 15; (b) 5, 10, 15, 20, 25', false],
                    ['(a) 9, 12, 18, 27, 36; (b) 10, 15, 20, 30, 40', false],
                    ['(a) 18, 27, 36, 45, 54; (b) 20, 30, 40, 50, 60', false],
                ],
            ],
            [
                'name' => 'Q28. List all common factors of 24 and 36.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Factors of 24: 1, 2, 3, 4, 6, 8, 12, 24. Factors of 36: 1, 2, 3, 4, 6, 9, 12, 18, 36. Common factors: 1, 2, 3, 4, 6, 12.',
                'options' => [
                    ['1, 2, 3, 4, 6, 12', true],
                    ['1, 2, 3, 4, 6', false],
                    ['2, 3, 4, 6, 12', false],
                    ['1, 2, 4, 6, 8, 12', false],
                ],
            ],
            [
                'name' => 'Q29. Find the common factors of: (a) 8 and 12, (b) 4 and 16, (c) 20 and 5.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 1, 2, 4; (b) 1, 2, 4; (c) 1, 5.',
                'options' => [
                    ['(a) 1, 2, 4; (b) 1, 2, 4; (c) 1, 5', true],
                    ['(a) 1, 2, 4, 8; (b) 1, 2, 4; (c) 1, 5', false],
                    ['(a) 2, 4; (b) 2, 4; (c) 5', false],
                    ['(a) 1, 2; (b) 1, 4; (c) 1, 2, 5', false],
                ],
            ],
            [
                'name' => 'Q30. Which of Mowgli’s animal friends (at 4, 9, 12, 14, 21, 26, 30, 39, 50, 57) will he meet if he jumps by 2 steps from 0?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Even positions are multiples of 2: 4 (ant), 12 (frog), 14 (bird), 26 (tiger), 30 (bear), and 50 (rabbit).',
                'options' => [
                    ['4, 12, 14, 26, 30, 50', true],
                    ['9, 21, 39, 57', false],
                    ['4, 12, 14, 30, 39, 50', false],
                    ['4, 9, 12, 14, 26, 50', false],
                ],
            ],
            [
                'name' => 'Q31. From the 15 cards on p. 170 (90, 22, 38, 30, 75, 45, 66, 78, 62, 40, 84, 56, 25, 95, 55), how many numbers are divisible by 10 only (and not 2 or 5)? Explain.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Zero (none), because every number divisible by 10 is also divisible by 2 and 5.',
                'options' => [
                    ['None (0), because every multiple of 10 is also divisible by 2 and 5', true],
                    ['3 numbers (90, 30, 40)', false],
                    ['5 numbers (75, 45, 25, 95, 55)', false],
                    ['7 numbers (22, 38, 66, 78, 62, 84, 56)', false],
                ],
            ],

            // Section D: Long Answer (LA) (Q32-Q35)
            [
                'name' => 'Q32. Find all factors of 32, 46, and 54 (p. 165).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '32: 1, 2, 4, 8, 16, 32. 46: 1, 2, 23, 46. 54: 1, 2, 3, 6, 9, 18, 27, 54.',
                'options' => [
                    ['32: 1,2,4,8,16,32; 46: 1,2,23,46; 54: 1,2,3,6,9,18,27,54', true],
                    ['32: 1,2,4,8,16; 46: 1,2,23; 54: 1,2,3,6,9,18,27', false],
                    ['32: 1,2,4,6,8,16,32; 46: 1,2,13,46; 54: 1,2,3,9,18,54', false],
                    ['32: 2,4,8,16,32; 46: 2,23,46; 54: 2,3,6,9,18,27,54', false],
                ],
            ],
            [
                'name' => 'Q33. Find the first 5 common multiples of: (a) 8 and 12, (b) 6 and 8, (c) 6 and 9.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 24, 48, 72, 96, 120; (b) 24, 48, 72, 96, 120; (c) 18, 36, 54, 72, 90.',
                'options' => [
                    ['(a) 24,48,72,96,120; (b) 24,48,72,96,120; (c) 18,36,54,72,90', true],
                    ['(a) 12,24,36,48,60; (b) 16,24,48,72,96; (c) 9,18,27,36,45', false],
                    ['(a) 24,48,72,96,120; (b) 12,24,36,48,60; (c) 18,36,54,72,90', false],
                    ['(a) 16,32,48,64,80; (b) 24,48,72,96,120; (c) 12,24,36,48,60', false],
                ],
            ],
            [
                'name' => 'Q34. State True (T) or False (F) for p. 169 Q8: (a) Factors of even numbers must be even; (b) Multiples of odd numbers cannot be even; (c) Factors of odd numbers cannot be even; (d) One common multiple of two consecutive numbers is their product; (e) The only common factor of consecutive numbers is 1; (f) 0 cannot be a factor of any number.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) F, (b) F, (c) T, (d) T, (e) T, (f) T.',
                'options' => [
                    ['(a) F, (b) F, (c) T, (d) T, (e) T, (f) T', true],
                    ['(a) T, (b) F, (c) T, (d) T, (e) T, (f) T', false],
                    ['(a) F, (b) T, (c) T, (d) T, (e) F, (f) T', false],
                    ['(a) F, (b) F, (c) F, (d) T, (e) T, (f) F', false],
                ],
            ],
            [
                'name' => 'Q35. Sort all 15 numbers on p. 170 (90, 22, 38, 30, 75, 45, 66, 78, 62, 40, 84, 56, 25, 95, 55) into: (a) divisible by 2 only, (b) divisible by 5 only, (c) divisible by 10 only, (d) divisible by 2, 5, and 10.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 22, 38, 66, 78, 62, 84, 56; (b) 75, 45, 25, 95, 55; (c) None; (d) 90, 30, 40.',
                'options' => [
                    ['(a) 22,38,66,78,62,84,56; (b) 75,45,25,95,55; (c) None; (d) 90,30,40', true],
                    ['(a) 22,38,66,78,62,84,56; (b) 75,45,25,95,55; (c) 90,30,40; (d) None', false],
                    ['(a) 22,38,66,78,84,56; (b) 75,45,25,95,55,62; (c) None; (d) 90,30,40', false],
                    ['(a) 90,30,40; (b) 22,38,66; (c) None; (d) 75,45,25,95,55', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36-Q38)
            [
                'name' => 'Q36. Case Study 1 (Hidden Numbers Box): Numbers 28, 36, 48, and 72 come out of a multiplier box (p. 164). Answer: (i) List all common factors of 28, 36, 48, and 72. (ii) If the multiplier was 4, what 4 numbers were put inside the box? (iii) If the multiplier was 2, what 4 numbers were put inside?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 1, 2, 4; (ii) 7, 9, 12, 18; (iii) 14, 18, 24, 36.',
                'options' => [
                    ['(i) 1, 2, 4; (ii) 7, 9, 12, 18; (iii) 14, 18, 24, 36', true],
                    ['(i) 2, 4, 8; (ii) 7, 9, 12, 18; (iii) 14, 16, 24, 36', false],
                    ['(i) 1, 2, 4; (ii) 6, 9, 12, 18; (iii) 14, 18, 22, 36', false],
                    ['(i) 1, 2, 3, 4; (ii) 7, 9, 12, 16; (iii) 14, 18, 24, 36', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Jungle Trail Jumps): On Mowgli’s trail (pp. 167–169), Baloo is at 30, Sher Khan at 25, Kaa at 21, and Akela at 35. Answer: (i) Which jump lengths (among 2, 3, 5) reach Baloo (30) without landing on Sher Khan (25)? (ii) Which animal positions are multiples of 10? (iii) Which jump > 1 meets both Kaa (21) and Akela (35)?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 2 and 3 steps (5 lands on 25); (ii) 30 (Baloo) and 50 (rabbit); (iii) 7 steps.',
                'options' => [
                    ['(i) 2 and 3 steps; (ii) 30 and 50; (iii) 7 steps', true],
                    ['(i) 5 steps; (ii) 25 and 30; (iii) 7 steps', false],
                    ['(i) 2 and 3 steps; (ii) 20 and 30; (iii) 3 steps', false],
                    ['(i) 1 and 5 steps; (ii) 30 and 50; (iii) 5 steps', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Hunting Days): Sher Khan hunts every 3rd day and Bagheera hunts every 5th day, starting on the same day. Answer: (i) First day they hunt together, (ii) Next two days they hunt together, (iii) How many times do they hunt together in 45 days?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Day 15; (ii) Day 30 and Day 45; (iii) 3 times (Days 15, 30, 45).',
                'options' => [
                    ['(i) Day 15, (ii) Days 30 & 45, (iii) 3 times', true],
                    ['(i) Day 8, (ii) Days 16 & 24, (iii) 5 times', false],
                    ['(i) Day 15, (ii) Days 25 & 35, (iii) 3 times', false],
                    ['(i) Day 30, (ii) Days 45 & 60, (iii) 2 times', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Animal Jumps, Board Set-1', $questions);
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
