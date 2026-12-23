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

class Class5MathsChapter13AnimalJumpsBoardSet5Seeder extends Seeder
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
                'name' => 'Q1. On p. 164, 28, 36, 48, and 72 are multiples of:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '28, 36, 48, and 72 are all multiples of 1, 2, and 4.',
                'options' => [
                    ['1, 2, and 4', true],
                    ['3, 6, and 9', false],
                    ['5 and 10', false],
                    ['7 and 8', false],
                ],
            ],
            [
                'name' => 'Q2. Which of the following is NOT a factor of 20?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Factors of 20 are 1, 2, 4, 5, 10, 20. 6 is not a factor.',
                'options' => [
                    ['6', true],
                    ['4', false],
                    ['5', false],
                    ['10', false],
                ],
            ],
            [
                'name' => 'Q3. How many factors does 54 have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Factors of 54: 1, 2, 3, 6, 9, 18, 27, 54 — 8 factors.',
                'options' => [
                    ['8', true],
                    ['6', false],
                    ['4', false],
                    ['10', false],
                ],
            ],
            [
                'name' => 'Q4. What is the first common multiple of 3 and 6?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6 is a multiple of both 3 and 6.',
                'options' => [
                    ['6', true],
                    ['3', false],
                    ['12', false],
                    ['18', false],
                ],
            ],
            [
                'name' => 'Q5. What is the first common multiple of 6 and 8?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '24 is the first common multiple of 6 and 8.',
                'options' => [
                    ['24', true],
                    ['12', false],
                    ['48', false],
                    ['16', false],
                ],
            ],
            [
                'name' => 'Q6. What is the second common multiple of 5 and 8?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Common multiples of 5 and 8 are 40, 80, 120, ... So the second is 80.',
                'options' => [
                    ['80', true],
                    ['40', false],
                    ['120', false],
                    ['20', false],
                ],
            ],
            [
                'name' => 'Q7. On Mowgli’s trail (p. 167), which animal is at position 39?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The deer is at position 39 (multiple of 3).',
                'options' => [
                    ['Deer', true],
                    ['Monkey', false],
                    ['Bear', false],
                    ['Rabbit', false],
                ],
            ],
            [
                'name' => 'Q8. On p. 168, 5 is a common factor of which two marked animal positions?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '30 (bear) and 50 (rabbit) are multiples of 5 (and 25 is Sher Khan, 35 is Akela).',
                'options' => [
                    ['30 and 50', true],
                    ['9 and 21', false],
                    ['4 and 14', false],
                    ['12 and 26', false],
                ],
            ],
            [
                'name' => 'Q9. What are all the common factors of 24 and 36?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1, 2, 3, 4, 6, and 12.',
                'options' => [
                    ['1, 2, 3, 4, 6, 12', true],
                    ['1, 2, 4, 8, 12', false],
                    ['1, 3, 6, 9, 12', false],
                    ['2, 3, 4, 6, 12', false],
                ],
            ],
            [
                'name' => 'Q10. What are the common factors of 12 and 15?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 and 3.',
                'options' => [
                    ['1 and 3', true],
                    ['1 and 5', false],
                    ['1, 3, and 5', false],
                    ['3 and 5', false],
                ],
            ],
            [
                'name' => 'Q11. What is the only common factor of 3 and 5?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1.',
                'options' => [
                    ['1', true],
                    ['3', false],
                    ['5', false],
                    ['15', false],
                ],
            ],
            [
                'name' => 'Q12. Which of the following numbers is NOT reached by jumps of 4 steps from 0?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '27 is odd and not divisible by 4.',
                'options' => [
                    ['27', true],
                    ['16', false],
                    ['36', false],
                    ['48', false],
                ],
            ],
            [
                'name' => 'Q13. Which of the following statements is True?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The only common factor of any two consecutive numbers is 1.',
                'options' => [
                    ['The only common factor of any two consecutive numbers is 1', true],
                    ['0 is a factor of every number', false],
                    ['Factors of even numbers must be even', false],
                    ['Multiples of odd numbers cannot be even', false],
                ],
            ],
            [
                'name' => 'Q14. Kaa is at 21 and Akela is at 35. Which number is a common factor (>1) of 21 and 35?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '7.',
                'options' => [
                    ['7', true],
                    ['3', false],
                    ['5', false],
                    ['6', false],
                ],
            ],
            [
                'name' => 'Q15. From p. 170, which number is divisible by 2 only (not 5 or 10)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '84 is even and does not end in 0 or 5.',
                'options' => [
                    ['84', true],
                    ['90', false],
                    ['55', false],
                    ['25', false],
                ],
            ],
            [
                'name' => 'Q16. From p. 170, which number is divisible by 5 only (not 2 or 10)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '45 ends in 5, so it is divisible by 5 only.',
                'options' => [
                    ['45', true],
                    ['30', false],
                    ['40', false],
                    ['62', false],
                ],
            ],
            [
                'name' => 'Q17. How many numbers on p. 170 are divisible by 10 only (and not 2 or 5)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '0 (none), because any multiple of 10 is also divisible by 2 and 5.',
                'options' => [
                    ['0 (none)', true],
                    ['3', false],
                    ['5', false],
                    ['7', false],
                ],
            ],
            [
                'name' => 'Q18. On p. 167 Q2, how many jumps of 4 steps does Robby take to land on 64?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '64 ÷ 4 = 16 jumps.',
                'options' => [
                    ['16 jumps', true],
                    ['12 jumps', false],
                    ['15 jumps', false],
                    ['18 jumps', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 18 is a common multiple of 6 and 9. Reason (R): 6 × 3 = 18 and 9 × 2 = 18.',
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
                'name' => 'Q20. Assertion (A): 2 is a common factor of 2, 9, and 12. Reason (R): 9 is an odd number and cannot have 2 as a factor.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (2 does not divide 9), and R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', true],
                ],
            ],

            // Section B: Very Short Answer (VSA) (Q21-Q25)
            [
                'name' => 'Q21. Define a common factor of two or more numbers (p. 168).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'A common factor of two or more numbers is a number that exactly divides each of those numbers.',
                'options' => [
                    ['A number that exactly divides each of the given numbers', true],
                    ['A number obtained by adding the given numbers', false],
                    ['Always 0 for any two numbers', false],
                    ['A number larger than both given numbers', false],
                ],
            ],
            [
                'name' => 'Q22. Find the first 5 common multiples of 2 and 4.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '4, 8, 12, 16, 20.',
                'options' => [
                    ['4, 8, 12, 16, 20', true],
                    ['2, 4, 6, 8, 10', false],
                    ['8, 16, 24, 32, 40', false],
                    ['4, 6, 8, 10, 12', false],
                ],
            ],
            [
                'name' => 'Q23. Find the common factors of 6 and 27.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '1 and 3.',
                'options' => [
                    ['1 and 3', true],
                    ['1 and 9', false],
                    ['3 and 6', false],
                    ['1, 2, 3', false],
                ],
            ],
            [
                'name' => 'Q24. Sher Khan hunts every 3rd day and Bagheera every 5th day. On which days in the first 30 days will they hunt together?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Day 15 and Day 30.',
                'options' => [
                    ['Day 15 and Day 30', true],
                    ['Day 8 and Day 16', false],
                    ['Day 10 and Day 20', false],
                    ['Day 15 only', false],
                ],
            ],
            [
                'name' => 'Q25. Give two examples of prime numbers from p. 165.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '13 and 37.',
                'options' => [
                    ['13 and 37', true],
                    ['14 and 20', false],
                    ['25 and 32', false],
                    ['46 and 54', false],
                ],
            ],

            // Section C: Short Answer (SA) (Q26-Q31)
            [
                'name' => 'Q26. List all factors of 10, 14, and 20.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '10: 1,2,5,10; 14: 1,2,7,14; 20: 1,2,4,5,10,20.',
                'options' => [
                    ['10: 1,2,5,10; 14: 1,2,7,14; 20: 1,2,4,5,10,20', true],
                    ['10: 1,2,5; 14: 1,2,7; 20: 1,2,4,5,10', false],
                    ['10: 2,5,10; 14: 2,7,14; 20: 2,4,5,10,20', false],
                    ['10: 1,5,10; 14: 1,7,14; 20: 1,4,5,20', false],
                ],
            ],
            [
                'name' => 'Q27. Find the first 5 common multiples of 9 and 12, and of 8 and 12.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '9 & 12: 36, 72, 108, 144, 180. 8 & 12: 24, 48, 72, 96, 120.',
                'options' => [
                    ['9&12: 36,72,108,144,180; 8&12: 24,48,72,96,120', true],
                    ['9&12: 18,36,54,72,90; 8&12: 24,48,72,96,120', false],
                    ['9&12: 36,72,108,144,180; 8&12: 12,24,36,48,60', false],
                    ['9&12: 12,24,36,48,60; 8&12: 16,32,48,64,80', false],
                ],
            ],
            [
                'name' => 'Q28. Find the common factors of: (a) 12 and 16, (b) 4 and 16, (c) 9 and 21.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 1, 2, 4; (b) 1, 2, 4; (c) 1, 3.',
                'options' => [
                    ['(a) 1,2,4; (b) 1,2,4; (c) 1,3', true],
                    ['(a) 1,2,4,8; (b) 1,2,4; (c) 1,3,9', false],
                    ['(a) 2,4; (b) 2,4; (c) 3', false],
                    ['(a) 1,2,4; (b) 1,4; (c) 1,7', false],
                ],
            ],
            [
                'name' => 'Q29. On Mowgli’s trail (p. 168), which animal friends does Mowgli meet if he jumps by 3 steps from 0?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Spider (9), frog (12), snake (21), bear (30), deer (39), and monkey (57).',
                'options' => [
                    ['9, 12, 21, 30, 39, 57', true],
                    ['4, 12, 14, 26, 30, 50', false],
                    ['9, 21, 39, 50, 57', false],
                    ['12, 21, 30, 39, 50', false],
                ],
            ],
            [
                'name' => 'Q30. Which jump lengths reach Baloo at 30 while avoiding Sher Khan at 25? And which jump > 1 reaches both Kaa (21) and Akela (35)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'To reach 30 avoiding 25: 2, 3, 6, 10, 15, or 30 steps. To reach 21 and 35: 7 steps.',
                'options' => [
                    ['2, 3, 6, 10, 15, or 30 steps; and 7 steps', true],
                    ['1 and 5 steps; and 7 steps', false],
                    ['2 and 3 steps; and 5 steps', false],
                    ['5 and 10 steps; and 3 steps', false],
                ],
            ],
            [
                'name' => 'Q31. From p. 170, list the 3 numbers divisible by 2, 5, and 10, and the 5 numbers divisible by 5 only.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'By 2, 5, 10: 90, 30, 40. By 5 only: 75, 45, 25, 95, 55.',
                'options' => [
                    ['By 2,5,10: 90,30,40; By 5 only: 75,45,25,95,55', true],
                    ['By 2,5,10: 75,45,25; By 5 only: 90,30,40', false],
                    ['By 2,5,10: 90,30,40; By 5 only: 22,38,66,78,62', false],
                    ['By 2,5,10: 90,30,40,75; By 5 only: 45,25,95,55', false],
                ],
            ],

            // Section D: Long Answer (LA) (Q32-Q35)
            [
                'name' => 'Q32. Find all factors of 24, 36, 32, and 54, and list all 6 common factors of 24 and 36.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '24: 1,2,3,4,6,8,12,24; 36: 1,2,3,4,6,9,12,18,36; 32: 1,2,4,8,16,32; 54: 1,2,3,6,9,18,27,54. Common factors of 24 & 36: 1, 2, 3, 4, 6, 12.',
                'options' => [
                    ['Common factors of 24 & 36: 1,2,3,4,6,12; 32 has 6 factors; 54 has 8 factors', true],
                    ['Common factors of 24 & 36: 1,2,4,8; 32 has 5 factors; 54 has 6 factors', false],
                    ['Common factors of 24 & 36: 1,2,3,4,6; 32 has 4 factors', false],
                    ['Common factors of 24 & 36: 1,3,6,9,12', false],
                ],
            ],
            [
                'name' => 'Q33. Find the first 5 common multiples of: (a) 2 and 3, (b) 5 and 8, (c) 3 and 9, (d) 6 and 9.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 6,12,18,24,30; (b) 40,80,120,160,200; (c) 9,18,27,36,45; (d) 18,36,54,72,90.',
                'options' => [
                    ['2&3:6..30; 5&8:40..200; 3&9:9..45; 6&9:18..90', true],
                    ['2&3:2..10; 5&8:8..40; 3&9:3..15; 6&9:9..45', false],
                    ['2&3:6..30; 5&8:20..100; 3&9:9..45; 6&9:12..60', false],
                    ['2&3:6..30; 5&8:40..200; 3&9:18..54; 6&9:18..90', false],
                ],
            ],
            [
                'name' => 'Q34. State True (T) or False (F) for all 6 statements on p. 169 Q8 and justify (a) and (b).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) F (e.g., 3 is an odd factor of 6), (b) F (e.g., 3×2=6 is an even multiple of 3), (c) T, (d) T, (e) T, (f) T.',
                'options' => [
                    ['(a) F, (b) F, (c) T, (d) T, (e) T, (f) T', true],
                    ['(a) T, (b) T, (c) T, (d) T, (e) T, (f) T', false],
                    ['(a) F, (b) F, (c) F, (d) T, (e) F, (f) T', false],
                    ['(a) T, (b) F, (c) T, (d) F, (e) T, (f) T', false],
                ],
            ],
            [
                'name' => 'Q35. Sort all 15 numbers on p. 170 into: (a) divisible by 2 only, (b) divisible by 5 only, (c) divisible by 10 only, (d) divisible by 2, 5, and 10.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 22, 38, 66, 78, 62, 84, 56; (b) 75, 45, 25, 95, 55; (c) None; (d) 90, 30, 40.',
                'options' => [
                    ['(a) 22,38,66,78,62,84,56; (b) 75,45,25,95,55; (c) None; (d) 90,30,40', true],
                    ['(a) 22,38,66,78,62,84,56; (b) 75,45,25,95,55; (c) 90,30,40; (d) None', false],
                    ['(a) 22,38,66,78; (b) 75,45,25; (c) None; (d) 90,30,40,62,84,56,95,55', false],
                    ['(a) 90,30,40; (b) 75,45,25,95,55; (c) None; (d) 22,38,66,78,62,84,56', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36-Q38)
            [
                'name' => 'Q36. Case Study 1 (Multiplier Box): Numbers 28, 36, 48, 72 come out of a multiplier box (p. 164). Answer: (i) What are the three possible multipliers? (ii) If the multiplier is 4, what are the 4 input numbers? (iii) Which input number is prime when the multiplier is 4?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 1, 2, 4; (ii) 7, 9, 12, 18; (iii) 7 (has only 2 factors: 1 and 7).',
                'options' => [
                    ['(i) 1, 2, 4; (ii) 7, 9, 12, 18; (iii) 7', true],
                    ['(i) 1, 2, 4; (ii) 7, 9, 12, 18; (iii) 9', false],
                    ['(i) 2, 4, 8; (ii) 14, 18, 24, 36; (iii) 7', false],
                    ['(i) 1, 2, 4; (ii) 7, 9, 12, 16; (iii) 12', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Animal Jumps on Number Line): A rabbit jumps by 4 and a frog jumps by 3 from 0 (p. 165). Later, a spider jumps by 3 and a grasshopper by 6 (p. 166). Answer: (i) First 2 common landings of rabbit & frog, (ii) First 2 common landings of spider & grasshopper, (iii) What is the relationship between 3 and 6?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 12 and 24; (ii) 6 and 12; (iii) 3 is a factor of 6 (and 6 is a multiple of 3), so every landing of the grasshopper is also a landing of the spider.',
                'options' => [
                    ['(i) 12 & 24; (ii) 6 & 12; (iii) 3 is a factor of 6', true],
                    ['(i) 6 & 12; (ii) 12 & 24; (iii) 6 is a factor of 3', false],
                    ['(i) 12 & 24; (ii) 3 & 6; (iii) They share no multiples', false],
                    ['(i) 8 & 16; (ii) 6 & 12; (iii) Both are prime', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Stepping Stones of 4): On p. 169 Q6, Mowgli tests which of 0, 10, 16, 27, 36, 48 can be reached by 4-step jumps. Answer: (i) List the 3 non-zero numbers reached by 4-step jumps. (ii) Which two numbers are skipped? (iii) How many jumps of 4 steps reach 48?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 16, 36, 48; (ii) 10 and 27; (iii) 48 ÷ 4 = 12 jumps.',
                'options' => [
                    ['(i) 16, 36, 48; (ii) 10 & 27; (iii) 12 jumps', true],
                    ['(i) 10, 16, 36; (ii) 27 & 48; (iii) 12 jumps', false],
                    ['(i) 16, 36, 48; (ii) 10 & 27; (iii) 9 jumps', false],
                    ['(i) 16, 27, 48; (ii) 10 & 36; (iii) 12 jumps', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Animal Jumps, Board Set-5', $questions);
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
