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

class Class8MathsChapter4LetterNumbersBoardSet1Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 1 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 8 -> Mathematics -> Chapter 4: Expressions Using Letter-Numbers.
     */
    public function run(): void
    {
        $admin = User::whereHas('profile', fn ($q) => $q->where('type', 3))->first()
            ?? User::find(2);

        if (! $admin) {
            return;
        }

        $syllabus = Syllabus::firstOrCreate(['name' => 'CBSE/NCERT']);
        $standard = Standard::firstOrCreate(
            ['name' => 'Class 8', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(
            ['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]
        );
        $chapter = Chapter::firstOrCreate(
            [
                'name' => 'Chapter 4: Expressions Using Letter-Numbers',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $secA = 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)';
        $secB = 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)';
        $secC = 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)';
        $secD = 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)';
        $secE = 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)';

        $questionsData = [
            // Section A: 18 MCQs + 2 Assertion–Reason (1 Mark each = 20 Marks)
            [
                'name' => '[Board S1] Shabnam is 3 years older than Aftab. If Aftab’s age is denoted by a, which algebraic expression represents Shabnam’s age?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Aftab’s age is given as a.\nStep 2: Shabnam is 3 years older than Aftab, so we add 3 to a.\nStep 3: Shabnam’s age = a + 3.\nAnswer: a + 3.",
                'options' => [
                    ['a + 3', true],
                    ['a − 3', false],
                    ['3a', false],
                    ['a ÷ 3', false],
                ],
            ],
            [
                'name' => '[Board S1] Parthiv makes Ls using matchsticks, where each L needs 2 matchsticks. How many matchsticks are needed to make n Ls?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Each L requires 2 matchsticks.\nStep 2: For n Ls, total matchsticks = 2 × n = 2n.\nAnswer: 2n.",
                'options' => [
                    ['2n', true],
                    ['n + 2', false],
                    ['2 + n', false],
                    ['n − 2', false],
                ],
            ],
            [
                'name' => '[Board S1] One coconut costs ₹35 and 1 kg jaggery costs ₹60. What is the total cost of c coconuts and j kg jaggery?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Cost of c coconuts = 35c.\nStep 2: Cost of j kg jaggery = 60j.\nStep 3: Total cost = 35c + 60j.\nAnswer: 35c + 60j.",
                'options' => [
                    ['35c + 60j', true],
                    ['60c + 35j', false],
                    ['(35 + 60)(c + j)', false],
                    ['35c − 60j', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the perimeter of a square of side length q units?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: A square has 4 equal sides, each of length q.\nStep 2: Perimeter = q + q + q + q = 4q.\nAnswer: 4q.",
                'options' => [
                    ['4q', true],
                    ['q + 4', false],
                    ['2q', false],
                    ['q × q', false],
                ],
            ],
            [
                'name' => '[Board S1] Munirathna has a 20 m long pipe and joins another pipe of length k metres to it. What is the combined length of the pipe?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Original pipe length = 20 m.\nStep 2: Joined pipe length = k m.\nStep 3: Combined length = (20 + k) metres.\nAnswer: (20 + k) m.",
                'options' => [
                    ['(20 + k) m', true],
                    ['20k m', false],
                    ['(20 − k) m', false],
                    ['(k − 20) m', false],
                ],
            ],
            [
                'name' => '[Board S1] Venkatalakshmi’s flour mill takes 10 seconds to start running and then 8 seconds per kg to grind grain. Which expression gives the total time (in seconds) to grind y kg of grain from off state?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Startup time = 10 seconds.\nStep 2: Grinding time for y kg at 8 seconds/kg = 8 × y.\nStep 3: Total time = 10 + 8 × y.\nAnswer: 10 + 8 × y.",
                'options' => [
                    ['10 + 8 × y', true],
                    ['(10 + 8) × y', false],
                    ['10 × 8 × y', false],
                    ['10 × y + 8', false],
                ],
            ],
            [
                'name' => '[Board S1] Which algebraic expression represents "2 less than 13 times a number d"?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 13 times a number d is 13d.\nStep 2: 2 less than 13d is 13d − 2.\nAnswer: 13d − 2.",
                'options' => [
                    ['13d − 2', true],
                    ['2 − 13d', false],
                    ['13(d − 2)', false],
                    ['2d − 13', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the value of the expression 5m + 3 when m = 2?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Substitute m = 2 into 5m + 3.\nStep 2: 5 × 2 + 3 = 10 + 3 = 13.\nAnswer: 13.",
                'options' => [
                    ['13', true],
                    ['10', false],
                    ['25', false],
                    ['8', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the value of 10 − a when a = −4?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Substitute a = −4 into 10 − a.\nStep 2: 10 − (−4) = 10 + 4 = 14.\nAnswer: 14.",
                'options' => [
                    ['14', true],
                    ['6', false],
                    ['−14', false],
                    ['−6', false],
                ],
            ],
            [
                'name' => '[Board S1] Which of the following pairs consists of like terms?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Like terms contain the exact same letter-number(s).\nStep 2: 12n and −4n both contain the letter-number n, so they are like terms.\nStep 3: 18c and 11d, 3a and 2b, 5x and 5y have different letter-numbers.\nAnswer: 12n and −4n.",
                'options' => [
                    ['12n and −4n', true],
                    ['18c and 11d', false],
                    ['3a and 2b', false],
                    ['5x and 5y', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the simplified form of 5c + 3c + 10c?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Use the distributive property to combine like terms.\nStep 2: (5 + 3 + 10) × c = 18c.\nAnswer: 18c.",
                'options' => [
                    ['18c', true],
                    ['18 + c', false],
                    ['15c', false],
                    ['8c + 10', false],
                ],
            ],
            [
                'name' => '[Board S1] Simplify the expression 4(x + y) − y.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Expand 4(x + y) using the distributive property: 4x + 4y.\nStep 2: Subtract y: 4x + 4y − y = 4x + 3y.\nAnswer: 4x + 3y.",
                'options' => [
                    ['4x + 3y', true],
                    ['4x + y', false],
                    ['4x − 3y', false],
                    ['3x + 4y', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the simplified form of 6(p + 2)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Multiply 6 by both terms inside the bracket.\nStep 2: 6 × p + 6 × 2 = 6p + 12.\nAnswer: 6p + 12.",
                'options' => [
                    ['6p + 12', true],
                    ['6p + 8', false],
                    ['6p + 2', false],
                    ['p + 12', false],
                ],
            ],
            [
                'name' => '[Board S1] Simplify: 5 − (2 − 6z).',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Open the bracket with a negative sign outside: 5 − 2 + 6z.\nStep 2: Combine constants: 5 − 2 = 3.\nStep 3: Simplified expression = 3 + 6z.\nAnswer: 3 + 6z.",
                'options' => [
                    ['3 + 6z', true],
                    ['3 − 6z', false],
                    ['7 − 6z', false],
                    ['7 + 6z', false],
                ],
            ],
            [
                'name' => '[Board S1] One plate of Jowar roti costs ₹30 and one plate of Pulao costs ₹20. Which expression gives the total cost for x plates of Jowar roti and y plates of Pulao?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Cost of x plates of Jowar roti = 30x.\nStep 2: Cost of y plates of Pulao = 20y.\nStep 3: Total cost = 30x + 20y.\nAnswer: 30x + 20y.",
                'options' => [
                    ['30x + 20y', true],
                    ['(30 + 20) × (x + y)', false],
                    ['20x + 30y', false],
                    ['30x − 20y', false],
                ],
            ],
            [
                'name' => '[Board S1] Pushpita sold champak only to p customers, marigold only to q customers, and both to r customers. She gave one flag to every customer. How many flags did she give away?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: The three groups (only champak = p, only marigold = q, both = r) are disjoint.\nStep 2: Total number of customers = p + q + r.\nStep 3: Total flags = p + q + r.\nAnswer: p + q + r.",
                'options' => [
                    ['p + q + r', true],
                    ['p + q + 2r', false],
                    ['2(p + q + r)', false],
                    ['2(p + q)', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the nth term of the sequence 4, 8, 12, 16, 20, ...?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: The sequence consists of multiples of 4: 4×1, 4×2, 4×3, ...\nStep 2: Thus, the nth term is 4n.\nAnswer: 4n.",
                'options' => [
                    ['4n', true],
                    ['n + 4', false],
                    ['4n − 1', false],
                    ['2n + 2', false],
                ],
            ],
            [
                'name' => '[Board S1] If a rope is folded r times and cut once across, how many pieces are obtained?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: With 0 folds (straight rope) and 1 cut, we get 2 pieces (0 + 2).\nStep 2: With 1 fold and 1 cut, we get 3 pieces (1 + 2).\nStep 3: With r folds and 1 cut, we get r + 2 pieces.\nAnswer: r + 2.",
                'options' => [
                    ['r + 2', true],
                    ['2r', false],
                    ['r + 1', false],
                    ['2r + 1', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): The expression l + b + l + b simplifies to 2l + 2b. Reason (R): Like terms involving the same letter-number can be grouped and added together.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): l + b + l + b = (l + l) + (b + b) = 2l + 2b. Thus A is true.\nStep 2: Check Reason (R): Grouping and adding like terms is the valid algebraic rule used here. Thus R is true and explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): The expressions 5u and 5 + u are equal for all values of u. Reason (R): Multiplication (5 × u) and addition (5 + u) are different operations.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): For u = 2, 5u = 10 while 5 + u = 7. Since 10 ≠ 7, A is false.\nStep 2: Check Reason (R): 5u means 5 times u and 5 + u means 5 more than u, which are different operations. Thus R is true.\nAnswer: A is false, but R is true.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 Very Short Answer Questions (2 Marks each = 10 Marks)
            [
                'name' => '[Board S1] Write algebraic formulas for the perimeters of: (a) an equilateral triangle of side a, and (b) a regular hexagon of side a.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: An equilateral triangle has 3 equal sides of length a, so perimeter = 3a.\nStep 2: A regular hexagon has 6 equal sides of length a, so perimeter = 6a.\nAnswer: 3a and 6a.",
                'options' => [
                    ['3a and 6a', true],
                    ['3a and 5a', false],
                    ['a + 3 and a + 6', false],
                    ['4a and 6a', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the values of 10y − 3 and 10(y − 3) when y = 7.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Substitute y = 7 into 10y − 3: 10 × 7 − 3 = 70 − 3 = 67.\nStep 2: Substitute y = 7 into 10(y − 3): 10 × (7 − 3) = 10 × 4 = 40.\nAnswer: 67 and 40.",
                'options' => [
                    ['67 and 40', true],
                    ['67 and 67', false],
                    ['40 and 67', false],
                    ['73 and 40', false],
                ],
            ],
            [
                'name' => '[Board S1] Simplify: (a) 3a + 9b − 6 + 8a − 4b − 7a + 16.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Group like terms: (3a + 8a − 7a) + (9b − 4b) + (−6 + 16).\nStep 2: Simplify each group: 4a + 5b + 10.\nAnswer: 4a + 5b + 10.",
                'options' => [
                    ['4a + 5b + 10', true],
                    ['4a + 13b + 10', false],
                    ['18a + 5b + 10', false],
                    ['4a + 5b − 10', false],
                ],
            ],
            [
                'name' => '[Board S1] Add the expressions 4d − 7c + 9 and 8c − 11 + 9d.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Group like terms: (4d + 9d) + (−7c + 8c) + (9 − 11).\nStep 2: Simplify: 13d + c − 2.\nAnswer: 13d + c − 2.",
                'options' => [
                    ['13d + c − 2', true],
                    ['13d − c − 2', false],
                    ['13d + 15c − 2', false],
                    ['5d + c − 2', false],
                ],
            ],
            [
                'name' => '[Board S1] Subtract 9a − 6b + 14 from 6a + 9b − 18.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Write as (6a + 9b − 18) − (9a − 6b + 14).\nStep 2: Open brackets: 6a + 9b − 18 − 9a + 6b − 14.\nStep 3: Group like terms: (6a − 9a) + (9b + 6b) + (−18 − 14) = −3a + 15b − 32.\nAnswer: −3a + 15b − 32.",
                'options' => [
                    ['−3a + 15b − 32', true],
                    ['3a − 15b + 32', false],
                    ['−3a + 3b − 4', false],
                    ['15a + 15b − 32', false],
                ],
            ],

            // Section C: 6 Short Answer Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S1] A shop rents out chairs and tables. Initial payment is ₹40 per chair and ₹75 per table. On return, ₹6 per chair and ₹10 per table are refunded. Write and simplify the expression for the net amount paid for x chairs and y tables.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Initial payment = 40x + 75y.\nStep 2: Refunded amount = 6x + 10y.\nStep 3: Net amount paid = (40x + 75y) − (6x + 10y).\nStep 4: Open brackets and group like terms: (40 − 6)x + (75 − 10)y = 34x + 65y.\nAnswer: 34x + 65y.",
                'options' => [
                    ['34x + 65y', true],
                    ['46x + 85y', false],
                    ['34x − 65y', false],
                    ['65x + 34y', false],
                ],
            ],
            [
                'name' => '[Board S1] Charu’s scores in three rounds of a quiz are 7p − 3q, 8p − 4q, and 6p − 2q. Find her total score after three rounds, and if Krishita’s total score is 23p − 7q, find how much more Krishita scored than Charu.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Charu’s total = (7p − 3q) + (8p − 4q) + (6p − 2q) = (7 + 8 + 6)p − (3 + 4 + 2)q = 21p − 9q.\nStep 2: Difference = (23p − 7q) − (21p − 9q) = 23p − 7q − 21p + 9q.\nStep 3: Simplify: (23 − 21)p + (−7 + 9)q = 2p + 2q.\nAnswer: Charu’s total = 21p − 9q; difference = 2p + 2q.",
                'options' => [
                    ['Charu’s total = 21p − 9q; difference = 2p + 2q', true],
                    ['Charu’s total = 21p − 9q; difference = 2p − 2q', false],
                    ['Charu’s total = 21p − 5q; difference = 2p − 2q', false],
                    ['Charu’s total = 20p − 9q; difference = 3p + 2q', false],
                ],
            ],
            [
                'name' => '[Board S1] Simplify the following expressions: (a) 3(3a − 3b) − 8a − 4b − 16, and (b) 23 + 4(6m − 3n) − 8n − 3m − 18.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: For (a), expand 3(3a − 3b) = 9a − 9b.\nStep 2: Combine: (9a − 8a) + (−9b − 4b) − 16 = a − 13b − 16.\nStep 3: For (b), expand 4(6m − 3n) = 24m − 12n.\nStep 4: Combine: (23 − 18) + (24m − 3m) + (−12n − 8n) = 5 + 21m − 20n.\nAnswer: (a) a − 13b − 16, (b) 5 + 21m − 20n.",
                'options' => [
                    ['(a) a − 13b − 16, (b) 5 + 21m − 20n', true],
                    ['(a) a − 5b − 16, (b) 5 + 21m − 20n', false],
                    ['(a) a − 13b − 16, (b) 5 + 21m − 4n', false],
                    ['(a) 17a − 13b − 16, (b) 5 + 27m − 20n', false],
                ],
            ],
            [
                'name' => '[Board S1] Radha cycles 5 km every day in the first week and increases her daily distance by z km every week. How many kilometres will she have cycled in total after 3 weeks?',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Week 1 (7 days): 7 × 5 = 35 km.\nStep 2: Week 2 (7 days): 7 × (5 + z) = 35 + 7z km.\nStep 3: Week 3 (7 days): 7 × (5 + 2z) = 35 + 14z km.\nStep 4: Total distance = 35 + (35 + 7z) + (35 + 14z) = 105 + 21z km.\nAnswer: 105 + 21z km.",
                'options' => [
                    ['105 + 21z km', true],
                    ['105 + 14z km', false],
                    ['15 + 3z km', false],
                    ['105 + 7z km', false],
                ],
            ],
            [
                'name' => '[Board S1] A snail climbs u cm during the day and slips down d cm during the night for 10 days and 10 nights. Write an expression for how far away it is from the start, and explain what happens if d > u.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Net climb in 1 day and 1 night = (u − d) cm.\nStep 2: In 10 days and 10 nights, net distance = 10(u − d) cm.\nStep 3: If d > u, the snail slips down more than it climbs, so it will never reach the top.\nAnswer: 10(u − d) cm; it slips down more than it climbs and never reaches the top.",
                'options' => [
                    ['10(u − d) cm; it slips down more than it climbs and never reaches the top', true],
                    ['10(u + d) cm; it reaches faster', false],
                    ['10u − d cm; it stays at the same spot', false],
                    ['10(d − u) cm; it reaches the top in 10 days', false],
                ],
            ],
            [
                'name' => '[Board S1] Identify the mistake in the simplification 5(2w + 3x + 4w) = 10w + 15x + 20w, and write the correct simplest form.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: 10w + 15x + 20w is not in simplest form because 10w and 20w are like terms that were not combined.\nStep 2: Combine 10w + 20w = 30w.\nStep 3: Correct simplest form = 30w + 15x.\nAnswer: Like terms 10w and 20w were not added; correct form is 30w + 15x.",
                'options' => [
                    ['Like terms 10w and 20w were not added; correct form is 30w + 15x', true],
                    ['The 5 should only multiply 2w; correct form is 10w + 3x + 4w', false],
                    ['It is already in simplest form', false],
                    ['Correct form is 45wx', false],
                ],
            ],

            // Section D: 4 Long Answer Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S1] In a matchstick pattern of connected triangles, Step 1 has 3 matchsticks, Step 2 has 5, Step 3 has 7, and so on. Find: (a) the number of matchsticks in Step 33, Step 84, and Step 108, and (b) the general algebraic expression for Step y.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Each new triangle adds 2 matchsticks, starting from 3 in Step 1.\nStep 2: General formula for Step y = 3 + 2(y − 1) = 2y + 1.\nStep 3: Step 33 = 2(33) + 1 = 67.\nStep 4: Step 84 = 2(84) + 1 = 169.\nStep 5: Step 108 = 2(108) + 1 = 217.\nAnswer: Step 33 = 67, Step 84 = 169, Step 108 = 217; formula = 2y + 1.",
                'options' => [
                    ['Step 33 = 67, Step 84 = 169, Step 108 = 217; formula = 2y + 1', true],
                    ['Step 33 = 66, Step 84 = 168, Step 108 = 216; formula = 2y', false],
                    ['Step 33 = 68, Step 84 = 170, Step 108 = 218; formula = 2y + 2', false],
                    ['Step 33 = 69, Step 84 = 171, Step 108 = 219; formula = 2y + 3', false],
                ],
            ],
            [
                'name' => '[Board S1] A local train from Yahapur to Vahapur stops at 3 intermediate stations at equal distances. Travel time between consecutive stations is t minutes, and it stops for 2 minutes at each of the 3 stations. Find: (a) the algebraic expression for total travel time, and (b) the total time when t = 4 minutes.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: With 3 intermediate stations, there are 4 equal travel segments.\nStep 2: Total travelling time = 4 × t = 4t minutes.\nStep 3: Total halt time at 3 stations = 3 × 2 = 6 minutes.\nStep 4: Total time expression = 4t + 6 minutes.\nStep 5: When t = 4, total time = 4(4) + 6 = 16 + 6 = 22 minutes.\nAnswer: Expression = 4t + 6 minutes; for t = 4, time = 22 minutes.",
                'options' => [
                    ['Expression = 4t + 6 minutes; for t = 4, time = 22 minutes', true],
                    ['Expression = 3t + 6 minutes; for t = 4, time = 18 minutes', false],
                    ['Expression = 4t + 2 minutes; for t = 4, time = 18 minutes', false],
                    ['Expression = 3t + 2 minutes; for t = 4, time = 14 minutes', false],
                ],
            ],
            [
                'name' => '[Board S1] Subtract the following expressions: (a) −15x + 13 − 9y from 7y − 10 + 3x, and (b) 17g + 9 − 7h from 11 − 10g + 3h.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: For (a), (7y − 10 + 3x) − (−15x + 13 − 9y) = 7y − 10 + 3x + 15x − 13 + 9y.\nStep 2: Group like terms: (7y + 9y) + (3x + 15x) + (−10 − 13) = 16y + 18x − 23.\nStep 3: For (b), (11 − 10g + 3h) − (17g + 9 − 7h) = 11 − 10g + 3h − 17g − 9 + 7h.\nStep 4: Group like terms: (3h + 7h) + (−10g − 17g) + (11 − 9) = 10h − 27g + 2.\nAnswer: (a) 16y + 18x − 23, (b) 10h − 27g + 2.",
                'options' => [
                    ['(a) 16y + 18x − 23, (b) 10h − 27g + 2', true],
                    ['(a) −2y − 12x + 3, (b) −4h + 7g + 20', false],
                    ['(a) 16y + 18x + 3, (b) 10h − 27g + 20', false],
                    ['(a) 16y − 12x − 23, (b) −4h − 27g + 2', false],
                ],
            ],
            [
                'name' => '[Board S1] In an endless 4-column number grid (Row 1: 1, 2, 3, 4; Row 2: 5, 6, 7, 8; ...), find: (a) the formula for the number in row r and column c, and (b) the row and column of 124 and 147.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Each full row has 4 numbers, so before row r there are 4(r − 1) numbers.\nStep 2: In column c of row r, the number is 4(r − 1) + c.\nStep 3: For 124: 124 ÷ 4 = 31 with remainder 0, so 124 = 4(30) + 4 → Row 31, Column 4.\nStep 4: For 147: 147 = 4(36) + 3 → Row 37, Column 3.\nAnswer: Formula = 4(r − 1) + c; 124 at (Row 31, Col 4); 147 at (Row 37, Col 3).",
                'options' => [
                    ['Formula = 4(r − 1) + c; 124 at (Row 31, Col 4); 147 at (Row 37, Col 3)', true],
                    ['Formula = 4r + c; 124 at (Row 31, Col 4); 147 at (Row 36, Col 3)', false],
                    ['Formula = 4(r − 1) + c; 124 at (Row 30, Col 4); 147 at (Row 37, Col 3)', false],
                    ['Formula = 4(r − 1) + c; 124 at (Row 31, Col 1); 147 at (Row 37, Col 2)', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S1] Case Study 1 (Stationery Shop Earnings): A shopkeeper sells pencils at ₹c each and erasers at ₹d each. Over 3 days he sells 5, 3, and 10 pencils, and 4, 6, and 1 erasers. Write the simplified expression for total earnings, and calculate the total if c = ₹50 and d = ₹10.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Total pencils = 5 + 3 + 10 = 18 → earnings = 18c.\nStep 2: Total erasers = 4 + 6 + 1 = 11 → earnings = 11d.\nStep 3: Total expression = 18c + 11d.\nStep 4: Substitute c = 50, d = 10: 18(50) + 11(10) = 900 + 110 = ₹1010.\nAnswer: 18c + 11d; ₹1010.",
                'options' => [
                    ['18c + 11d; ₹1010', true],
                    ['18c + 11d; ₹910', false],
                    ['29cd; ₹1010', false],
                    ['18c + 10d; ₹1000', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 2 (Calendar 2×2 Square Property): In a calendar extended endlessly, any 2×2 square has top-left date a, top-right a + 1, bottom-left a + 7, and bottom-right a + 8. Find both diagonal sums in terms of a, and verify whether they are always equal.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: First diagonal sum = a + (a + 8) = 2a + 8.\nStep 2: Second diagonal sum = (a + 1) + (a + 7) = 2a + 8.\nStep 3: Both equal 2a + 8 for every value of a, so diagonal sums are always equal.\nAnswer: Both diagonal sums equal 2a + 8; yes, always equal.",
                'options' => [
                    ['Both diagonal sums equal 2a + 8; yes, always equal', true],
                    ['Diagonal sums are 2a + 8 and 2a + 7; not equal', false],
                    ['Both diagonal sums equal a + 8; yes, always equal', false],
                    ['Diagonal sums are 2a + 9 and 2a + 8; not equal', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 3 (Saree Border Pattern): Somjit observes a repeating 3-design saree border: A, B, C, A, B, C, ... Design C occurs at 3n, Design B at 3n − 1, and Design A at 3n − 2. Which designs appear at positions 99, 122, and 148?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Divide 99 by 3: remainder is 0 (multiple of 3) → Design C.\nStep 2: Divide 122 by 3: 122 = 3 × 40 + 2 (remainder 2, i.e., 1 less than 123) → Design B.\nStep 3: Divide 148 by 3: 148 = 3 × 49 + 1 (remainder 1, i.e., 2 less than 150) → Design A.\nAnswer: 99 → Design C, 122 → Design B, 148 → Design A.",
                'options' => [
                    ['99 → Design C, 122 → Design B, 148 → Design A', true],
                    ['99 → Design C, 122 → Design A, 148 → Design B', false],
                    ['99 → Design A, 122 → Design B, 148 → Design C', false],
                    ['99 → Design B, 122 → Design C, 148 → Design A', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Expressions Using Letter-Numbers, Board Set-1', $questionsData);
    }

    /**
     * Persist exam, questions, answers, and pivots atomically.
     */
    private function seedExam(
        User $admin,
        Syllabus $syllabus,
        Standard $standard,
        Subject $subject,
        Chapter $chapter,
        string $examName,
        array $questionsData
    ): void {
        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $examName, $questionsData): void {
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
