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

class Class5MathsChapter13AnimalJumpsBoardSet3Seeder extends Seeder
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
                'name' => 'Q1. On p. 164, if the box multiplies numbers by 4 to give 28, 36, 48, and 72, what numbers were put inside?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '28÷4=7, 36÷4=9, 48÷4=12, 72÷4=18.',
                'options' => [
                    ['7, 9, 12, 18', true],
                    ['14, 18, 24, 36', false],
                    ['4, 6, 12, 18', false],
                    ['7, 8, 12, 16', false],
                ],
            ],
            [
                'name' => 'Q2. How many factors does 15 have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Factors of 15 are 1, 3, 5, and 15 — 4 factors.',
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['3', false],
                    ['5', false],
                ],
            ],
            [
                'name' => 'Q3. Which number is a factor of 46?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '46 = 2 × 23, so 23 is a factor of 46.',
                'options' => [
                    ['23', true],
                    ['12', false],
                    ['16', false],
                    ['4', false],
                ],
            ],
            [
                'name' => 'Q4. How many factors does a prime number have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A prime number has exactly 2 factors: 1 and itself.',
                'options' => [
                    ['Exactly 2', true],
                    ['Only 1', false],
                    ['At least 4', false],
                    ['0', false],
                ],
            ],
            [
                'name' => 'Q5. Which is the third common multiple of 3 and 4?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Common multiples of 3 and 4 are 12, 24, 36, ... So the third is 36.',
                'options' => [
                    ['36', true],
                    ['24', false],
                    ['48', false],
                    ['18', false],
                ],
            ],
            [
                'name' => 'Q6. What is the first common multiple of 8 and 12?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '24 is a multiple of both 8 (8×3) and 12 (12×2).',
                'options' => [
                    ['24', true],
                    ['12', false],
                    ['48', false],
                    ['96', false],
                ],
            ],
            [
                'name' => 'Q7. What is the first common multiple of 6 and 9?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '18 is a multiple of both 6 (6×3) and 9 (9×2).',
                'options' => [
                    ['18', true],
                    ['27', false],
                    ['36', false],
                    ['54', false],
                ],
            ],
            [
                'name' => 'Q8. On p. 167, which animal on Mowgli’s trail is at position 30?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Baloo the bear is at position 30.',
                'options' => [
                    ['Bear (Baloo)', true],
                    ['Tiger (Sher Khan)', false],
                    ['Snake (Kaa)', false],
                    ['Wolf (Akela)', false],
                ],
            ],
            [
                'name' => 'Q9. What is the largest common factor of 24 and 36?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Common factors of 24 and 36 are 1, 2, 3, 4, 6, 12; the largest is 12.',
                'options' => [
                    ['12', true],
                    ['6', false],
                    ['4', false],
                    ['24', false],
                ],
            ],
            [
                'name' => 'Q10. Which of these is NOT a common factor of 24 and 36?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8 divides 24, but 8 does not divide 36.',
                'options' => [
                    ['8', true],
                    ['6', false],
                    ['4', false],
                    ['3', false],
                ],
            ],
            [
                'name' => 'Q11. What are the common factors of 4 and 16?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1, 2, and 4.',
                'options' => [
                    ['1, 2, and 4', true],
                    ['1, 4, and 8', false],
                    ['2, 4, and 16', false],
                    ['1 and 16', false],
                ],
            ],
            [
                'name' => 'Q12. What are the common factors of 9 and 21?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Factors of 9: 1, 3, 9; Factors of 21: 1, 3, 7, 21. Common: 1 and 3.',
                'options' => [
                    ['1 and 3', true],
                    ['1 and 7', false],
                    ['1 and 9', false],
                    ['3 and 7', false],
                ],
            ],
            [
                'name' => 'Q13. Which statement is True?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'One of the common multiples of two consecutive numbers is their product (e.g., 5 × 6 = 30).',
                'options' => [
                    ['One common multiple of two consecutive numbers is their product', true],
                    ['0 is a factor of every number', false],
                    ['Factors of even numbers must be even', false],
                    ['Multiples of odd numbers cannot be even', false],
                ],
            ],
            [
                'name' => 'Q14. Sher Khan hunts every 3rd day and Bagheera every 5th day. What is the first day they hunt together?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '15th day.',
                'options' => [
                    ['15th day', true],
                    ['8th day', false],
                    ['10th day', false],
                    ['12th day', false],
                ],
            ],
            [
                'name' => 'Q15. From the cards on p. 170, which number is divisible by 2 only?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '78 is even and does not end in 0 or 5, so it is divisible by 2 only.',
                'options' => [
                    ['78', true],
                    ['90', false],
                    ['75', false],
                    ['45', false],
                ],
            ],
            [
                'name' => 'Q16. From the cards on p. 170, how many numbers are divisible by 5 only?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5 numbers: 75, 45, 25, 95, 55.',
                'options' => [
                    ['5', true],
                    ['3', false],
                    ['7', false],
                    ['8', false],
                ],
            ],
            [
                'name' => 'Q17. Which number from 10, 16, 27, 36, 48 is divisible by 4?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '16, 36, and 48 are divisible by 4 (only 36 is among the options here).',
                'options' => [
                    ['36', true],
                    ['10', false],
                    ['27', false],
                    ['Both 10 and 27', false],
                ],
            ],
            [
                'name' => 'Q18. Which of these is a factor of 54?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '54 = 2 × 27, so 27 is a factor of 54.',
                'options' => [
                    ['27', true],
                    ['12', false],
                    ['8', false],
                    ['16', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): Every number divisible by 10 is also divisible by 2 and 5. Reason (R): 10 = 2 × 5, so any multiple of 10 is a multiple of both 2 and 5.',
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
                'name' => 'Q20. Assertion (A): 13 and 37 have 4 factors each. Reason (R): Prime numbers have only two factors: 1 and the number itself.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (13 and 37 have only 2 factors each), and R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', true],
                ],
            ],

            // Section B: Very Short Answer (VSA) (Q21-Q25)
            [
                'name' => 'Q21. Write two different arrays (multiplication facts) for 15.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '3 × 5 = 15 and 1 × 15 = 15 (factors: 1, 3, 5, 15).',
                'options' => [
                    ['3 × 5 = 15 and 1 × 15 = 15', true],
                    ['2 × 7 = 15 and 3 × 5 = 15', false],
                    ['4 × 4 = 15 and 1 × 15 = 15', false],
                    ['3 × 6 = 15 and 5 × 3 = 15', false],
                ],
            ],
            [
                'name' => 'Q22. Find the first 5 common multiples of 3 and 9.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '9, 18, 27, 36, 45.',
                'options' => [
                    ['9, 18, 27, 36, 45', true],
                    ['3, 6, 9, 12, 15', false],
                    ['18, 27, 36, 45, 54', false],
                    ['9, 12, 18, 27, 36', false],
                ],
            ],
            [
                'name' => 'Q23. Find the common factors of 2 and 9, and of 3 and 5.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '1 is the only common factor for both pairs.',
                'options' => [
                    ['1 for both pairs', true],
                    ['2 and 3', false],
                    ['0 for both pairs', false],
                    ['18 and 15', false],
                ],
            ],
            [
                'name' => 'Q24. Which numbers from 0, 10, 16, 27, 36, 48 have 4 as a common factor?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '16, 36, and 48.',
                'options' => [
                    ['16, 36, and 48', true],
                    ['10, 16, and 36', false],
                    ['16 and 27', false],
                    ['10 and 48', false],
                ],
            ],
            [
                'name' => 'Q25. List the 3 numbers from p. 170 that are divisible by 2, 5, and 10.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '90, 30, and 40.',
                'options' => [
                    ['90, 30, and 40', true],
                    ['75, 45, and 25', false],
                    ['22, 38, and 66', false],
                    ['90, 75, and 40', false],
                ],
            ],

            // Section C: Short Answer (SA) (Q26-Q31)
            [
                'name' => 'Q26. List all factors of 14, 25, and 46.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '14: 1, 2, 7, 14; 25: 1, 5, 25; 46: 1, 2, 23, 46.',
                'options' => [
                    ['14: 1,2,7,14; 25: 1,5,25; 46: 1,2,23,46', true],
                    ['14: 1,2,7; 25: 1,5; 46: 1,2,23', false],
                    ['14: 2,7,14; 25: 5,25; 46: 2,23,46', false],
                    ['14: 1,2,7,14; 25: 1,5,15,25; 46: 1,2,13,46', false],
                ],
            ],
            [
                'name' => 'Q27. Find the first 5 common multiples of 5 and 10, and of 8 and 12.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '5 & 10: 10, 20, 30, 40, 50. 8 & 12: 24, 48, 72, 96, 120.',
                'options' => [
                    ['5&10: 10,20,30,40,50; 8&12: 24,48,72,96,120', true],
                    ['5&10: 5,10,15,20,25; 8&12: 12,24,36,48,60', false],
                    ['5&10: 10,20,30,40,50; 8&12: 16,32,48,64,80', false],
                    ['5&10: 20,30,40,50,60; 8&12: 24,48,72,96,120', false],
                ],
            ],
            [
                'name' => 'Q28. Find the common factors of: (a) 12 and 16, (b) 8 and 12, (c) 20 and 5.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 1, 2, 4; (b) 1, 2, 4; (c) 1, 5.',
                'options' => [
                    ['(a) 1,2,4; (b) 1,2,4; (c) 1,5', true],
                    ['(a) 1,2,4,8; (b) 1,2,4; (c) 1,5', false],
                    ['(a) 2,4; (b) 2,4; (c) 5', false],
                    ['(a) 1,2,3; (b) 1,2,4; (c) 1,2,5', false],
                ],
            ],
            [
                'name' => 'Q29. On Mowgli’s trail (p. 168), 3 is a common factor of 9, 21, 39, and 57. Which other two marked animal positions on the trail are also multiples of 3?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '12 (frog) and 30 (bear) are also multiples of 3.',
                'options' => [
                    ['12 (frog) and 30 (bear)', true],
                    ['4 (ant) and 14 (bird)', false],
                    ['26 (tiger) and 50 (rabbit)', false],
                    ['14 (bird) and 50 (rabbit)', false],
                ],
            ],
            [
                'name' => 'Q30. Mowgli wants to visit Baloo (30) without landing on Sher Khan (25). Give three jump lengths he can use, and explain why 5 cannot be used.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'He can use 2, 3, or 6 (also 10, 15, 30). He cannot use 5 because 5 × 5 = 25 lands on Sher Khan’s house.',
                'options' => [
                    ['2, 3, or 6 steps; 5 lands on 25 (5×5=25)', true],
                    ['1, 4, or 5 steps; 2 lands on 25', false],
                    ['5, 10, or 15 steps; 3 lands on 25', false],
                    ['Only 30 steps; 2 and 3 land on 25', false],
                ],
            ],
            [
                'name' => 'Q31. List all 7 numbers from p. 170 that are divisible by 2 only.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '22, 38, 66, 78, 62, 84, 56.',
                'options' => [
                    ['22, 38, 66, 78, 62, 84, 56', true],
                    ['22, 38, 66, 78, 90, 30, 40', false],
                    ['22, 38, 66, 78, 62, 84, 75', false],
                    ['90, 30, 40, 22, 38, 66, 78', false],
                ],
            ],

            // Section D: Long Answer (LA) (Q32-Q35)
            [
                'name' => 'Q32. Find all factors of 10, 14, 20, 32, and 54 (p. 165).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '10: 1,2,5,10; 14: 1,2,7,14; 20: 1,2,4,5,10,20; 32: 1,2,4,8,16,32; 54: 1,2,3,6,9,18,27,54.',
                'options' => [
                    ['10:1,2,5,10; 14:1,2,7,14; 20:1,2,4,5,10,20; 32:1,2,4,8,16,32; 54:1,2,3,6,9,18,27,54', true],
                    ['10:2,5; 14:2,7; 20:2,4,5,10; 32:2,4,8,16; 54:2,3,6,9,18,27', false],
                    ['10:1,2,5,10; 14:1,2,7,14; 20:1,4,5,20; 32:1,4,8,32; 54:1,3,9,54', false],
                    ['All five numbers have the same factors', false],
                ],
            ],
            [
                'name' => 'Q33. Find the first 5 common multiples of: (a) 2 and 4, (b) 9 and 12, (c) 6 and 8.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 4, 8, 12, 16, 20; (b) 36, 72, 108, 144, 180; (c) 24, 48, 72, 96, 120.',
                'options' => [
                    ['2&4: 4..20; 9&12: 36..180; 6&8: 24..120', true],
                    ['2&4: 2..10; 9&12: 18..90; 6&8: 12..60', false],
                    ['2&4: 8..40; 9&12: 36..180; 6&8: 16..80', false],
                    ['2&4: 4..20; 9&12: 12..60; 6&8: 24..120', false],
                ],
            ],
            [
                'name' => 'Q34. Answer all 6 parts of p. 168 Q4 for 24 and 36: (a) jump by 2, (b) jump by 3, (c) jump by 4, (d) other jumps, (e) list all 6 common factors, (f) jump by 1.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Yes, 2 is a common factor; (b) Yes, 3 is a common factor; (c) Yes, 4 is a common factor; (d) 1, 6, 12; (e) 1, 2, 3, 4, 6, 12 (6 common factors); (f) Yes, 1 is always a common factor.',
                'options' => [
                    ['2, 3, 4 all work; other jumps 1, 6, 12; 6 common factors: 1,2,3,4,6,12', true],
                    ['Only 2 and 4 work; 3 common factors: 1, 2, 4', false],
                    ['2, 3, 4, 8 work; 5 common factors', false],
                    ['1 does not reach 24 and 36', false],
                ],
            ],
            [
                'name' => 'Q35. Evaluate each statement as True or False with an example: (a) Factors of even numbers must be even; (b) Multiples of odd numbers cannot be even; (c) Factors of odd numbers cannot be even; (d) 0 cannot be a factor of any number.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) False (3 is a factor of 6); (b) False (3×2=6 is even); (c) True; (d) True.',
                'options' => [
                    ['(a) False (e.g. 3|6), (b) False (e.g. 3×2=6), (c) True, (d) True', true],
                    ['(a) True, (b) False, (c) True, (d) False', false],
                    ['(a) False, (b) True, (c) False, (d) True', false],
                    ['(a) True, (b) True, (c) True, (d) True', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36-Q38)
            [
                'name' => 'Q36. Case Study 1 (Cobbled Road to Food): Robby jumps 4 steps at a time and Deeku jumps 6 steps at a time from 0 towards food at 64 (p. 167). Answer: (i) How many jumps does Robby take to land on 64? (ii) What are Deeku’s landings near 64? (iii) List the common landings of Robby and Deeku before 40.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 64 ÷ 4 = 16 jumps; (ii) 60 and 66; (iii) 12, 24, 36.',
                'options' => [
                    ['(i) 16 jumps, (ii) 60 & 66, (iii) 12, 24, 36', true],
                    ['(i) 14 jumps, (ii) 60 & 64, (iii) 12, 24', false],
                    ['(i) 16 jumps, (ii) 54 & 60, (iii) 6, 12, 18', false],
                    ['(i) 12 jumps, (ii) 60 & 66, (iii) 12, 24, 36', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Mowgli’s Friends): On the trail (p. 167), Mowgli’s friends are at 4, 9, 12, 14, 21, 26, 30, 39, 50, 57. Answer: (i) Friends visited by 2-step jumps, (ii) Friends visited by 3-step jumps, (iii) Friends visited by BOTH 2-step and 3-step jumps.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 4, 12, 14, 26, 30, 50; (ii) 9, 12, 21, 30, 39, 57; (iii) 12 and 30 (multiples of 6).',
                'options' => [
                    ['(i) 4,12,14,26,30,50; (ii) 9,12,21,30,39,57; (iii) 12 and 30', true],
                    ['(i) 4,12,14,30; (ii) 9,21,39,57; (iii) None', false],
                    ['(i) 9,21,39,57; (ii) 4,12,14,26,30,50; (iii) 12 and 30', false],
                    ['(i) 4,12,14,26,30,50; (ii) 9,12,21,30,39,57; (iii) 14 and 50', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Venn Diagram Sorting): On p. 170, cards 90, 22, 38, 30, 75, 45, 66, 78, 62, 40, 84, 56, 25, 95, 55 are sorted into 3 circles (by 2 only, by 5 only, by 10 only) with centre "by 2, 5, and 10". Answer: (i) Count in "by 2 only", (ii) Count in "by 5 only", (iii) Count in "by 2, 5, and 10".',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 7 numbers; (ii) 5 numbers; (iii) 3 numbers (7 + 5 + 3 = 15 total).',
                'options' => [
                    ['(i) 7, (ii) 5, (iii) 3', true],
                    ['(i) 5, (ii) 7, (iii) 3', false],
                    ['(i) 8, (ii) 4, (iii) 3', false],
                    ['(i) 7, (ii) 5, (iii) 0', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Animal Jumps, Board Set-3', $questions);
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
