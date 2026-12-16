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

class Class8MathsChapter8FractionsBoardSet2Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 2 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 8 -> Mathematics -> Chapter 8: Working with Fractions.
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
                'name' => 'Chapter 8: Working with Fractions',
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
                'name' => '[Board S2] A farmer gave 2/3 acre of land to each of her 5 grandchildren. How much land in all did she give?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Total land = 5 × (2/3) = 10/3 acres (3 1/3 acres).\nAnswer: 10/3 acres.",
                'options' => [
                    ['10/3 acres', true],
                    ['7/3 acres', false],
                    ['2/15 acre', false],
                    ['5/3 acres', false],
                ],
            ],
            [
                'name' => '[Board S2] Multiply 4 × 1/3 and convert into a mixed fraction.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 4 × 1/3 = 4/3 = 1 1/3.\nAnswer: 1 1/3.",
                'options' => [
                    ['1 1/3', true],
                    ['1 1/4', false],
                    ['4 1/3', false],
                    ['2 1/3', false],
                ],
            ],
            [
                'name' => '[Board S2] What is 1/2 × 1/4?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: (1 × 1)/(2 × 4) = 1/8.\nAnswer: 1/8.",
                'options' => [
                    ['1/8', true],
                    ['1/6', false],
                    ['2/6', false],
                    ['1/2', false],
                ],
            ],
            [
                'name' => '[Board S2] What is 5/4 × 3/2?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: (5 × 3)/(4 × 2) = 15/8.\nAnswer: 15/8.",
                'options' => [
                    ['15/8', true],
                    ['8/6', false],
                    ['15/6', false],
                    ['5/6', false],
                ],
            ],
            [
                'name' => '[Board S2] What is 1/3 × 1/5?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: (1 × 1)/(3 × 5) = 1/15.\nAnswer: 1/15.",
                'options' => [
                    ['1/15', true],
                    ['1/8', false],
                    ['2/15', false],
                    ['3/5', false],
                ],
            ],
            [
                'name' => '[Board S2] What is 4/6 × 3/5 in lowest form?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: (4 × 3)/(6 × 5) = 12/30.\nStep 2: Divide numerator and denominator by 6: 2/5.\nAnswer: 2/5.",
                'options' => [
                    ['2/5', true],
                    ['12/11', false],
                    ['4/10', false],
                    ['3/5', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the ancient Indian term for reducing a fraction to its lowest terms (mentioned by Jaina scholar Umasvati around 150 CE)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: The process of reducing a fraction to its lowest terms is known as apavartana.\nAnswer: Apavartana.",
                'options' => [
                    ['Apavartana', true],
                    ['Līlāvatī', false],
                    ['Śhulbasūtra', false],
                    ['Parity', false],
                ],
            ],
            [
                'name' => '[Board S2] When one number is between 0 and 1 and the other is greater than 1 (e.g., 3/4 × 5 = 15/4), where does the product lie?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 3/4 = 0.75, 15/4 = 3.75, and 5 = 5.0.\nStep 2: Thus 3/4 < 15/4 < 5, so the product lies between the two numbers.\nAnswer: Between the two numbers.",
                'options' => [
                    ['Between the two numbers', true],
                    ['Greater than both numbers', false],
                    ['Less than both numbers', false],
                    ['Equal to 1', false],
                ],
            ],
            [
                'name' => '[Board S2] Evaluate: 3 ÷ 7/9.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 3 ÷ 7/9 = 3 × 9/7 = 27/7.\nAnswer: 27/7.",
                'options' => [
                    ['27/7', true],
                    ['7/27', false],
                    ['21/9', false],
                    ['9/21', false],
                ],
            ],
            [
                'name' => '[Board S2] Evaluate: 14/4 ÷ 2.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 14/4 ÷ 2 = 14/4 × 1/2 = 7/4.\nAnswer: 7/4.",
                'options' => [
                    ['7/4', true],
                    ['28/4', false],
                    ['14/2', false],
                    ['4/7', false],
                ],
            ],
            [
                'name' => '[Board S2] Evaluate: 1/6 ÷ 11/12.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: (1/6) × (12/11) = 12/66 = 2/11.\nAnswer: 2/11.",
                'options' => [
                    ['2/11', true],
                    ['11/72', false],
                    ['11/2', false],
                    ['1/22', false],
                ],
            ],
            [
                'name' => '[Board S2] 1/2 metre of ribbon is used to make 8 badges. Which expression gives the length of ribbon used for each badge?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Length per badge = Total ribbon ÷ Number of badges = 1/2 ÷ 8 = 1/16 m.\nAnswer: 1/2 ÷ 8.",
                'options' => [
                    ['1/2 ÷ 8', true],
                    ['8 ÷ 1/2', false],
                    ['8 × 1/2', false],
                    ['1/2 × 1/8', false],
                ],
            ],
            [
                'name' => '[Board S2] A baker needs 1/6 kg of flour for one loaf of bread. How many loaves can he make with 5 kg of flour?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Number of loaves = 5 ÷ 1/6 = 5 × 6 = 30 loaves.\nAnswer: 30.",
                'options' => [
                    ['30', true],
                    ['5/6', false],
                    ['6/5', false],
                    ['25', false],
                ],
            ],
            [
                'name' => '[Board S2] Amritpal’s journey takes 5 1/6 hours by train and 1/2 hour by plane. How many hours does the plane save?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 5 1/6 − 1/2 = 31/6 − 3/6 = 28/6 = 14/3 = 4 2/3 hours.\nAnswer: 4 2/3 hours.",
                'options' => [
                    ['4 2/3 hours', true],
                    ['4 1/3 hours', false],
                    ['5 hours', false],
                    ['4 1/2 hours', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the product of any non-zero fraction a/b and its reciprocal b/a?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: (a/b) × (b/a) = (a × b)/(b × a) = 1.\nAnswer: 1.",
                'options' => [
                    ['1', true],
                    ['0', false],
                    ['a/b', false],
                    ['2', false],
                ],
            ],
            [
                'name' => '[Board S2] If 1 gold dinar = 12 silver drammas and 1 silver dramma = 4 copper panas, how many gold dinars is 1 copper pana?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 1 gold dinar = 12 × 4 = 48 copper panas.\nStep 2: Thus 1 copper pana = 1/48 gold dinar.\nAnswer: 1/48 gold dinar.",
                'options' => [
                    ['1/48 gold dinar', true],
                    ['1/16 gold dinar', false],
                    ['1/12 gold dinar', false],
                    ['1/4 gold dinar', false],
                ],
            ],
            [
                'name' => '[Board S2] What is (1 − 1/2) × (1 − 1/3)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: (1/2) × (2/3) = 1/3.\nAnswer: 1/3.",
                'options' => [
                    ['1/3', true],
                    ['1/6', false],
                    ['2/3', false],
                    ['1/2', false],
                ],
            ],
            [
                'name' => '[Board S2] Which Indian mathematician (629 CE) gave the geometric interpretation of fraction multiplication using a unit square divided into rows and columns?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Bhāskara I in his 629 CE commentary Āryabhaṭīyabhāṣhya gave this geometric square-division interpretation.\nAnswer: Bhāskara I.",
                'options' => [
                    ['Bhāskara I', true],
                    ['Euclid', false],
                    ['Fibonacci', false],
                    ['Al-Hassâr', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): The order of multiplication of two fractions does not change the product (a/b × c/d = c/d × a/b). Reason (R): The area of a rectangle remains the same even when its length and breadth are interchanged.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): Fraction multiplication is commutative. Thus A is true.\nStep 2: Check Reason (R): Interchanging length and breadth of a rectangle keeps its area unchanged. Thus R is true and explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): When dividing 6 by 1/4, the quotient is less than 6. Reason (R): Dividing by a number between 0 and 1 yields a quotient greater than the dividend.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): 6 ÷ 1/4 = 24, which is greater than 6, NOT less. Thus A is false.\nStep 2: Check Reason (R): Dividing by a number in (0, 1) gives a larger quotient. Thus R is true.\nAnswer: A is false, but R is true.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 Very Short Answer Questions (2 Marks each = 10 Marks)
            [
                'name' => '[Board S2] A team of workers makes 1 km of a water canal in 8 days. How much can they make in 1 day, and how much in a 5-day workweek?',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: In 1 day, they make 1 ÷ 8 = 1/8 km.\nStep 2: In 5 days, they make 5 × (1/8) = 5/8 km.\nAnswer: 1/8 km in 1 day; 5/8 km in 5 days.",
                'options' => [
                    ['1/8 km in 1 day; 5/8 km in 5 days', true],
                    ['1/8 km in 1 day; 8/5 km in 5 days', false],
                    ['8 km in 1 day; 40 km in 5 days', false],
                    ['1/5 km in 1 day; 5/8 km in 5 days', false],
                ],
            ],
            [
                'name' => '[Board S2] Multiply and convert into mixed fractions: (a) 9/7 × 6, and (b) 13/11 × 6.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: (a) 54/7 = 7 5/7.\nStep 2: (b) 78/11 = 7 1/11.\nAnswer: 7 5/7 and 7 1/11.",
                'options' => [
                    ['7 5/7 and 7 1/11', true],
                    ['7 4/7 and 7 1/11', false],
                    ['6 5/7 and 7 2/11', false],
                    ['7 5/7 and 6 1/11', false],
                ],
            ],
            [
                'name' => '[Board S2] Evaluate: (a) 1/4 × 2/3, and (b) 3/5 × 1/2.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: (a) 2/12 = 1/6.\nStep 2: (b) 3/10.\nAnswer: 1/6 and 3/10.",
                'options' => [
                    ['1/6 and 3/10', true],
                    ['2/7 and 3/10', false],
                    ['1/6 and 4/7', false],
                    ['1/12 and 3/10', false],
                ],
            ],
            [
                'name' => '[Board S2] Evaluate: (a) 7/4 ÷ 1/7, and (b) 8/2 ÷ 4/15.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: (a) (7/4) × 7 = 49/4.\nStep 2: (b) (8/2) × (15/4) = 4 × (15/4) = 15.\nAnswer: 49/4 and 15.",
                'options' => [
                    ['49/4 and 15', true],
                    ['1/4 and 15', false],
                    ['49/4 and 16/15', false],
                    ['49/4 and 30', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the value of 5/12 × 7/18?',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Multiply numerators: 5 × 7 = 35.\nStep 2: Multiply denominators: 12 × 18 = 216.\nStep 3: Result = 35/216.\nAnswer: 35/216.",
                'options' => [
                    ['35/216', true],
                    ['12/30', false],
                    ['35/96', false],
                    ['12/216', false],
                ],
            ],

            // Section C: 6 Short Answer Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S2] Safia saw the Moon setting on Monday at 10 pm. Every day it sets 5/6 hour later than the previous day. How many hours after 10 pm will it set on Thursday (3 days later), and at what time?',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: From Monday to Thursday is 3 days.\nStep 2: Total delay = 3 × (5/6) = 15/6 = 2 1/2 hours (2 hours 30 minutes).\nStep 3: 2 hours 30 minutes after 10:00 pm is 12:30 am.\nAnswer: 2 1/2 hours later; 12:30 am.",
                'options' => [
                    ['2 1/2 hours later; 12:30 am', true],
                    ['5/6 hour later; 10:50 pm', false],
                    ['3 1/2 hours later; 1:30 am', false],
                    ['2 hours later; 12:00 am', false],
                ],
            ],
            [
                'name' => '[Board S2] Tsewang plants 4 saplings in a row with a distance of 3/4 m between any two adjacent saplings. Find the distance between the first and last sapling.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: With 4 saplings in a row, there are 3 equal gaps between the first and fourth sapling.\nStep 2: Total distance = 3 × (3/4) = 9/4 = 2 1/4 m.\nAnswer: 2 1/4 m.",
                'options' => [
                    ['2 1/4 m', true],
                    ['3 m', false],
                    ['1 1/2 m', false],
                    ['2 3/4 m', false],
                ],
            ],
            [
                'name' => '[Board S2] Evaluate: (a) 2/3 ÷ 2/3, (b) 1/5 ÷ 1/9, and (c) 14/6 ÷ 7/3.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: (a) (2/3) × (3/2) = 1.\nStep 2: (b) (1/5) × 9 = 9/5.\nStep 3: (c) (14/6) × (3/7) = (7/3) × (3/7) = 1.\nAnswer: (a) 1, (b) 9/5, (c) 1.",
                'options' => [
                    ['(a) 1, (b) 9/5, (c) 1', true],
                    ['(a) 4/9, (b) 9/5, (c) 1', false],
                    ['(a) 1, (b) 5/9, (c) 2', false],
                    ['(a) 1, (b) 9/5, (c) 49/9', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the area of a rectangle with sides 2/3 unit and 4/5 unit, and also a rectangle with sides 3/4 unit and 2/5 unit.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Area 1 = (2/3) × (4/5) = 8/15 sq. unit.\nStep 2: Area 2 = (3/4) × (2/5) = 6/20 = 3/10 sq. unit.\nAnswer: 8/15 sq. unit and 3/10 sq. unit.",
                'options' => [
                    ['8/15 sq. unit and 3/10 sq. unit', true],
                    ['6/8 sq. unit and 3/10 sq. unit', false],
                    ['8/15 sq. unit and 5/9 sq. unit', false],
                    ['10/12 sq. unit and 3/10 sq. unit', false],
                ],
            ],
            [
                'name' => '[Board S2] If 1 silver dramma = 4 copper panas and 1 pana = 30 cowrie shells (and 1 gold dinar = 12 drammas), express: (a) 1 cowrie shell in copper panas, and (b) 1 cowrie shell in gold dinars.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Since 1 pana = 30 cowrie shells, 1 cowrie shell = 1/30 copper pana.\nStep 2: Since 1 gold dinar = 12 × 4 = 48 panas = 48 × 30 = 1440 cowrie shells, 1 cowrie shell = 1/1440 gold dinar.\nAnswer: (a) 1/30 copper pana, (b) 1/1440 gold dinar.",
                'options' => [
                    ['(a) 1/30 copper pana, (b) 1/1440 gold dinar', true],
                    ['(a) 1/30 copper pana, (b) 1/48 gold dinar', false],
                    ['(a) 1/4 copper pana, (b) 1/120 gold dinar', false],
                    ['(a) 1/30 copper pana, (b) 1/360 gold dinar', false],
                ],
            ],
            [
                'name' => '[Board S2] State the three cases comparing the product of two positive numbers (neither equal to 1) with the numbers multiplied, with one example each.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Both > 1 (e.g., 4 × 4/3 = 16/3): product > both numbers.\nStep 2: Both in (0, 1) (e.g., 3/4 × 2/5 = 3/10): product < both numbers.\nStep 3: One in (0, 1) and one > 1 (e.g., 3/4 × 5 = 15/4): product lies between the two numbers.\nAnswer: Both >1 → greater; both in (0,1) → smaller; one each → in between.",
                'options' => [
                    ['Both >1 → greater; both in (0,1) → smaller; one each → in between', true],
                    ['Both in (0,1) → greater; both >1 → smaller', false],
                    ['Product is always greater than both numbers', false],
                    ['Product is always smaller than both numbers', false],
                ],
            ],

            // Section D: 4 Long Answer Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S2] A tap fills 7/10 of a tank in 1 hour. Find the fraction of the tank filled in: (a) 1/3 hour, (b) 2/3 hour, (c) 3/4 hour, (d) 7/10 hour, and (e) the time needed to fill the tank completely.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: (a) 1/3 × 7/10 = 7/30.\nStep 2: (b) 2/3 × 7/10 = 14/30 = 7/15.\nStep 3: (c) 3/4 × 7/10 = 21/40.\nStep 4: (d) 7/10 × 7/10 = 49/100.\nStep 5: (e) 1 ÷ 7/10 = 10/7 hours.\nAnswer: (a) 7/30, (b) 7/15, (c) 21/40, (d) 49/100, (e) 10/7 hours.",
                'options' => [
                    ['(a) 7/30, (b) 7/15, (c) 21/40, (d) 49/100, (e) 10/7 hours', true],
                    ['(a) 7/30, (b) 7/15, (c) 21/40, (d) 49/100, (e) 7/10 hour', false],
                    ['(a) 7/13, (b) 14/13, (c) 21/40, (d) 49/100, (e) 10/7 hours', false],
                    ['(a) 7/30, (b) 7/15, (c) 21/14, (d) 14/20, (e) 10/7 hours', false],
                ],
            ],
            [
                'name' => '[Board S2] Evaluate: (a) 12/7 × 5/24, (b) 14/15 × 25/42, (c) 3 ÷ 7/9, (d) 4/3 ÷ 3/4, and (e) 3 2/3 ÷ 1 3/8.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: (a) 12/7 × 5/24 = 5/14.\nStep 2: (b) 14/15 × 25/42 = 5/9.\nStep 3: (c) 3 × 9/7 = 27/7.\nStep 4: (d) 4/3 × 4/3 = 16/9.\nStep 5: (e) 11/3 × 8/11 = 8/3.\nAnswer: (a) 5/14, (b) 5/9, (c) 27/7, (d) 16/9, (e) 8/3.",
                'options' => [
                    ['(a) 5/14, (b) 5/9, (c) 27/7, (d) 16/9, (e) 8/3', true],
                    ['(a) 5/14, (b) 5/9, (c) 27/7, (d) 1, (e) 8/3', false],
                    ['(a) 5/28, (b) 5/9, (c) 7/27, (d) 16/9, (e) 8/3', false],
                    ['(a) 5/14, (b) 7/9, (c) 27/7, (d) 16/9, (e) 3/8', false],
                ],
            ],
            [
                'name' => '[Board S2] Describe the three word problems (p.196) and solve each: (a) 8 m lace with 1/4 m per bag, (b) 1/2 m ribbon for 8 badges, (c) 5 kg flour with 1/6 kg per loaf.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: (a) 8 ÷ 1/4 = 8 × 4 = 32 bags.\nStep 2: (b) 1/2 ÷ 8 = 1/2 × 1/8 = 1/16 m per badge.\nStep 3: (c) 5 ÷ 1/6 = 5 × 6 = 30 loaves.\nAnswer: (a) 32 bags, (b) 1/16 m, (c) 30 loaves.",
                'options' => [
                    ['(a) 32 bags, (b) 1/16 m, (c) 30 loaves', true],
                    ['(a) 2 bags, (b) 16 m, (c) 5/6 loaf', false],
                    ['(a) 32 bags, (b) 1/4 m, (c) 30 loaves', false],
                    ['(a) 16 bags, (b) 1/16 m, (c) 25 loaves', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the shaded fraction of the whole square in Fig. (a) (3/8) and Fig. (b) (1/16) from p.193, and also evaluate 3/8 + 1/16 and 3/8 ÷ 1/16.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Shaded fractions are 3/8 and 1/16.\nStep 2: Sum = 3/8 + 1/16 = 6/16 + 1/16 = 7/16.\nStep 3: Quotient = 3/8 ÷ 1/16 = 3/8 × 16 = 6.\nAnswer: Sum = 7/16; quotient = 6.",
                'options' => [
                    ['Sum = 7/16; quotient = 6', true],
                    ['Sum = 4/24; quotient = 6', false],
                    ['Sum = 7/16; quotient = 3/128', false],
                    ['Sum = 5/16; quotient = 4', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S2] Case Study 1 (Somu’s Land Division): The government took 1/6 of Somu’s land. She gave 1/2 of the remaining land to Krishna and 1/3 of the remaining land to Bora. Who received a larger share of the original land — Krishna or Bora — and by what fraction of the original land?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Remaining land = 5/6.\nStep 2: Krishna = 1/2 × 5/6 = 5/12 = 15/36.\nStep 3: Bora = 1/3 × 5/6 = 5/18 = 10/36.\nStep 4: Krishna received more by 15/36 − 10/36 = 5/36 of the original land.\nAnswer: Krishna received more by 5/36.",
                'options' => [
                    ['Krishna received more by 5/36', true],
                    ['Bora received more by 5/36', false],
                    ['Both received equal shares', false],
                    ['Krishna received more by 1/6', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 2 (Road Trip Fuel & Distance): A car travels 16 km per litre of petrol. If the tank holds 2 3/4 litres, how far can it travel, and if it needs to cover 60 km, how many litres of petrol are needed?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Distance on 2 3/4 L = 16 × 11/4 = 44 km.\nStep 2: Petrol needed for 60 km = 60 ÷ 16 = 15/4 = 3 3/4 litres.\nAnswer: 44 km; 3 3/4 litres needed for 60 km.",
                'options' => [
                    ['44 km; 3 3/4 litres needed for 60 km', true],
                    ['44 km; 4 litres needed for 60 km', false],
                    ['40 km; 3 3/4 litres needed for 60 km', false],
                    ['48 km; 3 1/2 litres needed for 60 km', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 3 (Telescoping Product Pattern, p.198): Evaluate (1 − 1/2)(1 − 1/3)(1 − 1/4)(1 − 1/5) and find the smallest n for which (1 − 1/2)(1 − 1/3)...(1 − 1/n) = 1/20.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: (1 − 1/2)(1 − 1/3)(1 − 1/4)(1 − 1/5) = 1/5.\nStep 2: Since the general product up to (1 − 1/n) equals 1/n, setting 1/n = 1/20 gives n = 20.\nAnswer: 1/5; n = 20.",
                'options' => [
                    ['1/5; n = 20', true],
                    ['1/4; n = 20', false],
                    ['1/5; n = 19', false],
                    ['1/120; n = 20', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Working with Fractions, Board Set-2', $questionsData);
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
