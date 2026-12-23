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

class Class5MathsChapter13AnimalJumpsBoardSet2Seeder extends Seeder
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
                'name' => 'Q1. What is the product of two or more factors called?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The product of two or more factors gives a multiple.',
                'options' => [
                    ['A multiple', true],
                    ['A prime', false],
                    ['A remainder', false],
                    ['Zero', false],
                ],
            ],
            [
                'name' => 'Q2. Which two numbers are always factors of any non-zero number?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 and the number itself are always factors of any number.',
                'options' => [
                    ['1 and the number itself', true],
                    ['0 and 1', false],
                    ['2 and 5', false],
                    ['1 and 10', false],
                ],
            ],
            [
                'name' => 'Q3. Which of the following is a prime number from p. 165?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '37 has only two factors (1 and 37), so it is prime.',
                'options' => [
                    ['37', true],
                    ['32', false],
                    ['46', false],
                    ['54', false],
                ],
            ],
            [
                'name' => 'Q4. How many factors does 25 have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Factors of 25 are 1, 5, and 25 — 3 factors.',
                'options' => [
                    ['3', true],
                    ['2', false],
                    ['4', false],
                    ['5', false],
                ],
            ],
            [
                'name' => 'Q5. Which is the second common multiple of 3 and 4?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Common multiples of 3 and 4 are 12, 24, 36, ... So the second is 24.',
                'options' => [
                    ['24', true],
                    ['12', false],
                    ['18', false],
                    ['36', false],
                ],
            ],
            [
                'name' => 'Q6. What is the first common multiple of 4 and 6?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '12 is the first common multiple of 4 and 6.',
                'options' => [
                    ['12', true],
                    ['24', false],
                    ['6', false],
                    ['18', false],
                ],
            ],
            [
                'name' => 'Q7. What is the first common multiple of 9 and 12?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Multiples of 12: 12, 24, 36 (9 × 4 = 36). So 36.',
                'options' => [
                    ['36', true],
                    ['18', false],
                    ['72', false],
                    ['108', false],
                ],
            ],
            [
                'name' => 'Q8. On Mowgli’s trail (p. 167), which animal is at position 50?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The rabbit is at position 50 (divisible by 2, 5, and 10).',
                'options' => [
                    ['Rabbit', true],
                    ['Ant', false],
                    ['Frog', false],
                    ['Monkey', false],
                ],
            ],
            [
                'name' => 'Q9. On p. 168, 2 is a common factor of which positions on Mowgli’s trail?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4, 12, 14, and 50 are all divisible by 2.',
                'options' => [
                    ['4, 12, 14, and 50', true],
                    ['9, 21, 39, and 57', false],
                    ['10, 15, 25, and 35', false],
                    ['13, 27, 37, and 45', false],
                ],
            ],
            [
                'name' => 'Q10. Which of these is a common factor of 24 and 36?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Common factors of 24 and 36 are 1, 2, 3, 4, 6, 12.',
                'options' => [
                    ['12', true],
                    ['8', false],
                    ['9', false],
                    ['18', false],
                ],
            ],
            [
                'name' => 'Q11. What are the common factors of 8 and 12?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Common factors of 8 and 12 are 1, 2, and 4.',
                'options' => [
                    ['1, 2, and 4', true],
                    ['1, 2, and 3', false],
                    ['1, 4, and 8', false],
                    ['2, 4, and 6', false],
                ],
            ],
            [
                'name' => 'Q12. What is the only common factor of 3 and 5?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 and 5 are prime numbers with only 1 as a common factor.',
                'options' => [
                    ['1', true],
                    ['3', false],
                    ['5', false],
                    ['15', false],
                ],
            ],
            [
                'name' => 'Q13. What are the common factors of 6 and 27?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Factors of 6: 1, 2, 3, 6; Factors of 27: 1, 3, 9, 27. Common factors: 1 and 3.',
                'options' => [
                    ['1 and 3', true],
                    ['1 and 2', false],
                    ['1 and 9', false],
                    ['3 and 6', false],
                ],
            ],
            [
                'name' => 'Q14. Which statement is False?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Multiples of odd numbers CAN be even (e.g., 3 × 2 = 6).',
                'options' => [
                    ['Multiples of odd numbers cannot be even', true],
                    ['Factors of odd numbers cannot be even', false],
                    ['The only common factor of consecutive numbers is 1', false],
                    ['0 cannot be a factor of any number', false],
                ],
            ],
            [
                'name' => 'Q15. Kaa is at 21 and Akela is at 35. Which jump length (greater than 1) lets Mowgli visit both?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '7 is a common factor of 21 and 35 (21 = 7×3, 35 = 7×5).',
                'options' => [
                    ['7 steps', true],
                    ['3 steps', false],
                    ['5 steps', false],
                    ['6 steps', false],
                ],
            ],
            [
                'name' => 'Q16. From the cards on p. 170, which number is divisible by 2 only (and not 5 or 10)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '22 (along with 38, 66, 78, 62, 84, 56) is divisible by 2 only.',
                'options' => [
                    ['22', true],
                    ['30', false],
                    ['45', false],
                    ['40', false],
                ],
            ],
            [
                'name' => 'Q17. From the cards on p. 170, how many numbers are divisible by 2, 5, and 10?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Three numbers end in 0: 90, 30, and 40.',
                'options' => [
                    ['3 (90, 30, 40)', true],
                    ['5 (75, 45, 25, 95, 55)', false],
                    ['7', false],
                    ['2', false],
                ],
            ],
            [
                'name' => 'Q18. Which of the following is NOT a factor of 32?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Factors of 32 are 1, 2, 4, 8, 16, 32. 6 is not a factor of 32.',
                'options' => [
                    ['6', true],
                    ['8', false],
                    ['16', false],
                    ['4', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): Factors of odd numbers cannot be even. Reason (R): Any number with an even factor is a multiple of 2, so it must be even.',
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
                'name' => 'Q20. Assertion (A): 0 is a factor of 10. Reason (R): We cannot divide 10 by 0.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (0 cannot be a factor of any number), and R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', true],
                ],
            ],

            // Section B: Very Short Answer (VSA) (Q21-Q25)
            [
                'name' => 'Q21. Write all arrays/factor pairs for 12 (p. 164) and list all 6 factors of 12.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '1×12, 2×6, 3×4; factors of 12 are 1, 2, 3, 4, 6, 12.',
                'options' => [
                    ['1×12, 2×6, 3×4; factors: 1, 2, 3, 4, 6, 12', true],
                    ['2×6, 3×4 only; factors: 2, 3, 4, 6', false],
                    ['1×12, 3×5; factors: 1, 3, 5, 12', false],
                    ['1×12, 2×6, 3×4; factors: 1, 2, 3, 4, 5, 6, 12', false],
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
                'name' => 'Q23. Find the common factors of 20 and 5, and of 2 and 9.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '20 and 5: 1, 5. 2 and 9: 1.',
                'options' => [
                    ['1, 5 and 1', true],
                    ['5 only and 1', false],
                    ['1, 2, 5 and 1, 3', false],
                    ['1, 5 and 2', false],
                ],
            ],
            [
                'name' => 'Q24. Which numbers from 0, 10, 16, 27, 36, 48 are NOT reached by jumps of 4 steps?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '10 and 27 are not divisible by 4.',
                'options' => [
                    ['10 and 27', true],
                    ['16 and 36', false],
                    ['36 and 48', false],
                    ['10 and 48', false],
                ],
            ],
            [
                'name' => 'Q25. List all 5 numbers from p. 170 that are divisible by 5 only.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '75, 45, 25, 95, 55.',
                'options' => [
                    ['75, 45, 25, 95, 55', true],
                    ['90, 30, 40, 75, 45', false],
                    ['25, 35, 45, 55, 65', false],
                    ['75, 45, 25, 90, 30', false],
                ],
            ],

            // Section C: Short Answer (SA) (Q26-Q31)
            [
                'name' => 'Q26. Find all factors of 13, 20, and 37, and identify which ones are prime.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '13: 1, 13 (prime); 20: 1, 2, 4, 5, 10, 20 (not prime); 37: 1, 37 (prime).',
                'options' => [
                    ['13 (1,13) & 37 (1,37) are prime; 20 (1,2,4,5,10,20) is not', true],
                    ['13 and 20 are prime; 37 is not', false],
                    ['All three are prime', false],
                    ['None of them are prime', false],
                ],
            ],
            [
                'name' => 'Q27. Find the first 5 common multiples of 5 and 8, and of 6 and 9.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '5 & 8: 40, 80, 120, 160, 200. 6 & 9: 18, 36, 54, 72, 90.',
                'options' => [
                    ['5&8: 40,80,120,160,200; 6&9: 18,36,54,72,90', true],
                    ['5&8: 8,16,24,32,40; 6&9: 6,12,18,24,30', false],
                    ['5&8: 40,80,120,160,200; 6&9: 9,18,27,36,45', false],
                    ['5&8: 20,40,60,80,100; 6&9: 18,36,54,72,90', false],
                ],
            ],
            [
                'name' => 'Q28. On Mowgli’s trail (p. 168), which animal positions will he touch if he jumps by 5 steps, and which if he jumps by 10 steps?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'By 5 steps: multiples of 5 (5,10,...,30,...,50), meeting bear (30) and rabbit (50). By 10 steps: multiples of 10 (10,20,30,40,50), meeting bear (30) and rabbit (50).',
                'options' => [
                    ['Both 5-step and 10-step jumps meet bear (30) and rabbit (50)', true],
                    ['5-step meets 25 and 35; 10-step meets 40 only', false],
                    ['5-step meets 9 and 21; 10-step meets 12 and 14', false],
                    ['Neither 5-step nor 10-step meets any animal', false],
                ],
            ],
            [
                'name' => 'Q29. Find the common factors of: (a) 4 and 16, (b) 12 and 15, (c) 6 and 27.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 1, 2, 4; (b) 1, 3; (c) 1, 3.',
                'options' => [
                    ['(a) 1, 2, 4; (b) 1, 3; (c) 1, 3', true],
                    ['(a) 1, 4; (b) 1, 3, 5; (c) 1, 3, 9', false],
                    ['(a) 2, 4; (b) 3; (c) 3', false],
                    ['(a) 1, 2, 4; (b) 1, 5; (c) 1, 6', false],
                ],
            ],
            [
                'name' => 'Q30. Explain why "Multiples of odd numbers cannot be even" is False, while "One common multiple of two consecutive numbers is their product" is True.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Odd × even = even (e.g., 3 × 2 = 6), so odd numbers have even multiples. Two consecutive numbers have no common factor other than 1, so their product (e.g., 4 × 5 = 20) is a common multiple.',
                'options' => [
                    ['Odd×even is even (e.g. 3×2=6); product of consecutive numbers is a common multiple (e.g. 4×5=20)', true],
                    ['Odd numbers only have odd multiples; consecutive numbers have product 0', false],
                    ['Both statements are false', false],
                    ['Both statements are true', false],
                ],
            ],
            [
                'name' => 'Q31. Sher Khan’s house is at 25 and Baloo’s is at 30. List all jump lengths that reach 30, and explain which ones avoid 25.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Factors of 30 are 1, 2, 3, 5, 6, 10, 15, 30. Since 1 and 5 are also factors of 25, Mowgli must avoid 1 and 5 and choose 2, 3, 6, 10, 15, or 30.',
                'options' => [
                    ['Factors of 30 are 1,2,3,5,6,10,15,30; avoid 1 & 5, use 2,3,6,10,15,30', true],
                    ['Use 1 and 5 only', false],
                    ['Only 10 avoids 25', false],
                    ['Use 4, 8, or 12', false],
                ],
            ],

            // Section D: Long Answer (LA) (Q32-Q35)
            [
                'name' => 'Q32. Find all common factors of 24 and 36 using jumps from 0 (p. 168 Q4): test jumps of 2, 3, 4, and list all 6 common factors.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Jumps of 2, 3, and 4 all reach both 24 and 36. Other jumps are 1, 6, and 12. All 6 common factors of 24 and 36 are 1, 2, 3, 4, 6, 12.',
                'options' => [
                    ['2, 3, 4 all work; all 6 common factors are 1, 2, 3, 4, 6, 12', true],
                    ['Only 2 and 4 work; common factors are 1, 2, 4', false],
                    ['2, 3, 4, 8 work; common factors are 1, 2, 3, 4, 8', false],
                    ['1, 2, 3, 4, 6, 9, 12', false],
                ],
            ],
            [
                'name' => 'Q33. On p. 167 Q2, food is at 64. Robby jumps by 4 and Deeku jumps by 6 starting from 0. List their landing numbers up to 66, and explain who lands on 64 and who misses it.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Robby (4s): 4, 8, 12, ..., 60, 64 (16 jumps — lands exactly on 64). Deeku (6s): 6, 12, 18, ..., 60, 66 (misses 64). Robby reaches the food at 64.',
                'options' => [
                    ['Robby lands on 64 in 16 jumps; Deeku jumps 60 then 66, missing 64', true],
                    ['Deeku lands on 64 in 11 jumps; Robby misses 64', false],
                    ['Both land on 64 together', false],
                    ['Neither reaches 64', false],
                ],
            ],
            [
                'name' => 'Q34. Find the first 5 common multiples of: (a) 2 and 3, (b) 3 and 9, (c) 5 and 10, (d) 9 and 12.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 6, 12, 18, 24, 30; (b) 9, 18, 27, 36, 45; (c) 10, 20, 30, 40, 50; (d) 36, 72, 108, 144, 180.',
                'options' => [
                    ['2&3: 6..30; 3&9: 9..45; 5&10: 10..50; 9&12: 36..180', true],
                    ['2&3: 2..10; 3&9: 3..15; 5&10: 5..25; 9&12: 12..60', false],
                    ['2&3: 6..30; 3&9: 18..54; 5&10: 10..50; 9&12: 18..90', false],
                    ['2&3: 6..30; 3&9: 9..45; 5&10: 15..75; 9&12: 36..180', false],
                ],
            ],
            [
                'name' => 'Q35. Classify the 15 numbers on p. 170 into: (i) divisible by 2 only, (ii) divisible by 5 only, (iii) divisible by 2, 5, and 10, and explain why the "divisible by 10 only" circle is empty.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(i) 22, 38, 66, 78, 62, 84, 56 (7 numbers); (ii) 75, 45, 25, 95, 55 (5 numbers); (iii) 90, 30, 40 (3 numbers). "Divisible by 10 only" is empty because 10 = 2 × 5, so any multiple of 10 is also divisible by 2 and 5.',
                'options' => [
                    ['By 2 only: 7 nums; By 5 only: 5 nums; By 2,5,10: 90,30,40; 10-only is empty', true],
                    ['By 2 only: 5 nums; By 5 only: 7 nums; By 10 only: 90,30,40', false],
                    ['By 2 only: 7 nums; By 5 only: 5 nums; By 10 only: 90,30,40', false],
                    ['All 15 numbers are divisible by 2, 5, and 10', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36-Q38)
            [
                'name' => 'Q36. Case Study 1 (Number Line Jumps): A rabbit jumps by 4 and a frog jumps by 3 from 0 (p. 165). Later, a spider jumps by 3 and a grasshopper jumps by 6 (p. 166). Answer: (i) First common landing for rabbit & frog, (ii) First two common landings for spider & grasshopper, (iii) Next common landing for spider & grasshopper after 12.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 12; (ii) 6 and 12; (iii) 18.',
                'options' => [
                    ['(i) 12, (ii) 6 and 12, (iii) 18', true],
                    ['(i) 24, (ii) 3 and 6, (iii) 15', false],
                    ['(i) 12, (ii) 12 and 24, (iii) 30', false],
                    ['(i) 6, (ii) 6 and 12, (iii) 18', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Common Factors Exploration): Students test pairs of numbers from p. 169 Q7: (12, 16), (2, 9), (9, 21), and (12, 13). Answer: (i) Common factors of 12 and 16, (ii) Common factors of 9 and 21, (iii) Common factors of 2 and 9, and of 12 and 13.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 1, 2, 4; (ii) 1, 3; (iii) 1 only for both pairs.',
                'options' => [
                    ['(i) 1, 2, 4; (ii) 1, 3; (iii) 1 only', true],
                    ['(i) 1, 2, 4; (ii) 1, 9; (iii) 2 and 1', false],
                    ['(i) 2, 4; (ii) 3; (iii) 0', false],
                    ['(i) 1, 2, 4, 8; (ii) 1, 3; (iii) 1 only', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Divisibility Cards): From the cards 90, 22, 38, 30, 75, 45, 66, 78, 62, 40, 84, 56, 25, 95, 55 (p. 170): Answer: (i) List the numbers divisible by 2, 5, and 10. (ii) Which digit is in the Ones place of numbers divisible by 5 only? (iii) How many numbers are divisible by 2 only?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 90, 30, 40; (ii) 5; (iii) 7 numbers (22, 38, 66, 78, 62, 84, 56).',
                'options' => [
                    ['(i) 90, 30, 40; (ii) 5; (iii) 7 numbers', true],
                    ['(i) 90, 30, 40; (ii) 0; (iii) 5 numbers', false],
                    ['(i) 75, 45, 25; (ii) 5; (iii) 7 numbers', false],
                    ['(i) 90, 30, 40; (ii) 5; (iii) 8 numbers', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Animal Jumps, Board Set-2', $questions);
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
