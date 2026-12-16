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

class Class8MathsChapter8FractionsBoardSet3Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 3 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 8 -> Mathematics -> Chapter 8: Working with Fractions.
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
                'name' => '[Board S3] Aaron walks 3 km in 1 hour. How far can he walk in 1/5 hour?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Distance = (1/5) × 3 = 3/5 km.\nAnswer: 3/5 km.",
                'options' => [
                    ['3/5 km', true],
                    ['5/3 km', false],
                    ['1/15 km', false],
                    ['3 1/5 km', false],
                ],
            ],
            [
                'name' => '[Board S3] Multiply 9/7 × 6 and express as a mixed fraction.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 9/7 × 6 = 54/7 = 7 5/7.\nAnswer: 7 5/7.",
                'options' => [
                    ['7 5/7', true],
                    ['6 5/7', false],
                    ['7 4/7', false],
                    ['8 1/7', false],
                ],
            ],
            [
                'name' => '[Board S3] What is 1/4 × 1/3?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: (1 × 1)/(4 × 3) = 1/12.\nAnswer: 1/12.",
                'options' => [
                    ['1/12', true],
                    ['1/7', false],
                    ['2/7', false],
                    ['3/4', false],
                ],
            ],
            [
                'name' => '[Board S3] What is 1/5 × 1/2?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: (1 × 1)/(5 × 2) = 1/10.\nAnswer: 1/10.",
                'options' => [
                    ['1/10', true],
                    ['1/7', false],
                    ['2/7', false],
                    ['2/5', false],
                ],
            ],
            [
                'name' => '[Board S3] What is 1/6 × 1/5?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: (1 × 1)/(6 × 5) = 1/30.\nAnswer: 1/30.",
                'options' => [
                    ['1/30', true],
                    ['1/11', false],
                    ['2/11', false],
                    ['5/6', false],
                ],
            ],
            [
                'name' => '[Board S3] What is 2/3 × 4/5?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: (2 × 4)/(3 × 5) = 8/15.\nAnswer: 8/15.",
                'options' => [
                    ['8/15', true],
                    ['6/8', false],
                    ['10/12', false],
                    ['8/8', false],
                ],
            ],
            [
                'name' => '[Board S3] When two numbers greater than 1 are multiplied (e.g., 4 × 4/3 = 16/3), how does the product compare with both numbers?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Since both factors are > 1, the product (16/3 = 5 1/3) is greater than both 4 and 4/3.\nAnswer: Greater than both numbers.",
                'options' => [
                    ['Greater than both numbers', true],
                    ['Less than both numbers', false],
                    ['Between the two numbers', false],
                    ['Equal to 1', false],
                ],
            ],
            [
                'name' => '[Board S3] Evaluate: 1 ÷ 2/3.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 1 ÷ 2/3 = 1 × 3/2 = 3/2.\nAnswer: 3/2.",
                'options' => [
                    ['3/2', true],
                    ['2/3', false],
                    ['1/3', false],
                    ['3', false],
                ],
            ],
            [
                'name' => '[Board S3] Evaluate: 3 ÷ 2/3.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 3 ÷ 2/3 = 3 × 3/2 = 9/2.\nAnswer: 9/2.",
                'options' => [
                    ['9/2', true],
                    ['2', false],
                    ['2/9', false],
                    ['6/3', false],
                ],
            ],
            [
                'name' => '[Board S3] Evaluate: 1/5 ÷ 1/2.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: (1/5) × (2/1) = 2/5.\nAnswer: 2/5.",
                'options' => [
                    ['2/5', true],
                    ['1/10', false],
                    ['5/2', false],
                    ['1/7', false],
                ],
            ],
            [
                'name' => '[Board S3] Evaluate: 1/8 ÷ 1/4.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: (1/8) × (4/1) = 4/8 = 1/2.\nAnswer: 1/2.",
                'options' => [
                    ['1/2', true],
                    ['1/32', false],
                    ['2', false],
                    ['1/4', false],
                ],
            ],
            [
                'name' => '[Board S3] When a positive dividend is divided by a divisor greater than 1 (e.g., 6 ÷ 3 = 2), how does the quotient compare with the dividend?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Dividing by a number greater than 1 yields a quotient less than the dividend.\nAnswer: Less than the dividend.",
                'options' => [
                    ['Less than the dividend', true],
                    ['Greater than the dividend', false],
                    ['Equal to the dividend', false],
                    ['Always 1', false],
                ],
            ],
            [
                'name' => '[Board S3] In Bhāskara II’s Līlāvatī (1150 CE), division of one fraction by another is described as multiplying the first fraction by the ______ of the second.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Bhāskara II explained division as multiplying the first fraction by the reciprocal of the second.\nAnswer: Reciprocal.",
                'options' => [
                    ['Reciprocal', true],
                    ['Square', false],
                    ['Opposite (negative)', false],
                    ['Denominator only', false],
                ],
            ],
            [
                'name' => '[Board S3] How many bags did Maria decorate if she used 1/4 m of lace per bag out of 8 m of lace?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 8 ÷ 1/4 = 8 × 4 = 32 bags.\nAnswer: 32.",
                'options' => [
                    ['32', true],
                    ['2', false],
                    ['16', false],
                    ['24', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the length of ribbon used for each badge if 1/2 m of ribbon makes 8 badges?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 1/2 ÷ 8 = 1/2 × 1/8 = 1/16 m.\nAnswer: 1/16 m.",
                'options' => [
                    ['1/16 m', true],
                    ['4 m', false],
                    ['16 m', false],
                    ['1/4 m', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the fraction of the whole square shaded in Fig. 8.4 (3/4 of a half-quarter triangle)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: (3/4) × (1/2) × (1/4) = 3/32.\nAnswer: 3/32.",
                'options' => [
                    ['3/32', true],
                    ['3/16', false],
                    ['1/32', false],
                    ['3/8', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the product (1 − 1/2) × (1 − 1/3) × ... × (1 − 1/10)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: (1/2) × (2/3) × ... × (9/10) = 1/10.\nAnswer: 1/10.",
                'options' => [
                    ['1/10', true],
                    ['9/10', false],
                    ['1/2', false],
                    ['1/100', false],
                ],
            ],
            [
                'name' => '[Board S3] Which of the following is the reciprocal of 11/12?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Swap numerator and denominator of 11/12 to get 12/11.\nAnswer: 12/11.",
                'options' => [
                    ['12/11', true],
                    ['11/12', false],
                    ['1/12', false],
                    ['1/11', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): Cancelling common factors before multiplying fractions (e.g., 12/7 × 5/24 = 5/14) gives the product directly in lowest form. Reason (R): Dividing both numerator and denominator by the same non-zero common factor keeps the value of the fraction unchanged.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): Cancelling common factors produces the simplified lowest-form product. Thus A is true.\nStep 2: Check Reason (R): Dividing numerator and denominator by a common factor preserves equivalence. Thus R is true and explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): In 3/4 × 2/5 = 6/20 = 3/10, the product 3/10 is greater than 2/5. Reason (R): 2/5 = 4/10, and 3/10 < 4/10.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): 3/10 < 4/10 = 2/5, so 3/10 is less than 2/5, NOT greater. Thus A is false.\nStep 2: Check Reason (R): 2/5 = 4/10 and 3/10 < 4/10 is true.\nAnswer: A is false, but R is true.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 Very Short Answer Questions (2 Marks each = 10 Marks)
            [
                'name' => '[Board S3] Multiply and convert into mixed fractions: (a) 7 × 3/5, and (b) 13/11 × 6.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: (a) 21/5 = 4 1/5.\nStep 2: (b) 78/11 = 7 1/11.\nAnswer: 4 1/5 and 7 1/11.",
                'options' => [
                    ['4 1/5 and 7 1/11', true],
                    ['4 3/5 and 7 1/11', false],
                    ['4 1/5 and 6 1/11', false],
                    ['3 1/5 and 7 2/11', false],
                ],
            ],
            [
                'name' => '[Board S3] Evaluate: (a) 1/3 × 1/5, and (b) 4/6 × 3/5 (in lowest form).',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: (a) 1/15.\nStep 2: (b) 12/30 = 2/5.\nAnswer: 1/15 and 2/5.",
                'options' => [
                    ['1/15 and 2/5', true],
                    ['1/8 and 2/5', false],
                    ['1/15 and 4/5', false],
                    ['2/15 and 2/5', false],
                ],
            ],
            [
                'name' => '[Board S3] Evaluate: (a) 14/4 ÷ 2, and (b) 14/6 ÷ 7/3.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: (a) 14/4 × 1/2 = 7/4.\nStep 2: (b) 14/6 × 3/7 = 42/42 = 1.\nAnswer: 7/4 and 1.",
                'options' => [
                    ['7/4 and 1', true],
                    ['7 and 1', false],
                    ['7/4 and 2', false],
                    ['7/8 and 1', false],
                ],
            ],
            [
                'name' => '[Board S3] A tortoise walks 2/5 km in 1 hour. How far will it walk in 3/4 of an hour?',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Distance = (3/4) × (2/5) = 6/20 = 3/10 km.\nAnswer: 3/10 km.",
                'options' => [
                    ['3/10 km', true],
                    ['5/9 km', false],
                    ['8/15 km', false],
                    ['3/5 km', false],
                ],
            ],
            [
                'name' => '[Board S3] If 1/4 kg of flour makes 12 rotis, how much flour is needed for 6 rotis, and how many rotis can be made with 1 kg of flour?',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: For 6 rotis (half of 12): (1/4) ÷ 2 = 1/8 kg.\nStep 2: For 1 kg (4 times 1/4 kg): 4 × 12 = 48 rotis.\nAnswer: 1/8 kg; 48 rotis.",
                'options' => [
                    ['1/8 kg; 48 rotis', true],
                    ['1/8 kg; 24 rotis', false],
                    ['1/2 kg; 48 rotis', false],
                    ['1/6 kg; 36 rotis', false],
                ],
            ],

            // Section C: 6 Short Answer Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S3] Evaluate using cancellation of common factors: (a) 12/7 × 5/24, and (b) 14/15 × 25/42.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: (a) Cancel 12 with 24: (1 × 5)/(7 × 2) = 5/14.\nStep 2: (b) Cancel 14 with 42 (1 and 3) and 25 with 15 (5 and 3): (1 × 5)/(3 × 3) = 5/9.\nAnswer: 5/14 and 5/9.",
                'options' => [
                    ['5/14 and 5/9', true],
                    ['5/14 and 5/6', false],
                    ['5/28 and 5/9', false],
                    ['10/14 and 5/9', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the area of a rectangle of sides 3 3/4 ft and 9 3/5 ft, and verify that reversing the order of multiplication gives the same area.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: (15/4) × (48/5) = 3 × 12 = 36 sq. ft.\nStep 2: (48/5) × (15/4) = 12 × 3 = 36 sq. ft.\nAnswer: 36 sq. ft in both orders.",
                'options' => [
                    ['36 sq. ft in both orders', true],
                    ['32 sq. ft in both orders', false],
                    ['36 sq. ft and 40 sq. ft', false],
                    ['27 sq. ft in both orders', false],
                ],
            ],
            [
                'name' => '[Board S3] Evaluate: (a) 3 ÷ 7/9, (b) 4/3 ÷ 3/4, and (c) 7/4 ÷ 1/7.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: (a) 3 × 9/7 = 27/7.\nStep 2: (b) 4/3 × 4/3 = 16/9.\nStep 3: (c) 7/4 × 7/1 = 49/4.\nAnswer: (a) 27/7, (b) 16/9, (c) 49/4.",
                'options' => [
                    ['(a) 27/7, (b) 16/9, (c) 49/4', true],
                    ['(a) 7/27, (b) 1, (c) 1/4', false],
                    ['(a) 27/7, (b) 16/9, (c) 1/4', false],
                    ['(a) 21/9, (b) 16/9, (c) 49/4', false],
                ],
            ],
            [
                'name' => '[Board S3] Mira reads 1/5 of a 400-page book yesterday and 3/10 of it today. What fraction of the book has she read in total, and how many pages remain?',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Total fraction read = 1/5 + 3/10 = 2/10 + 3/10 = 5/10 = 1/2.\nStep 2: Remaining fraction = 1 − 1/2 = 1/2.\nStep 3: Remaining pages = 1/2 × 400 = 200 pages.\nAnswer: 1/2 read; 200 pages remain.",
                'options' => [
                    ['1/2 read; 200 pages remain', true],
                    ['2/5 read; 240 pages remain', false],
                    ['3/5 read; 160 pages remain', false],
                    ['1/2 read; 100 pages remain', false],
                ],
            ],
            [
                'name' => '[Board S3] A car runs 16 km on 1 litre of petrol. How far will it go on 2 3/4 litres, and how far on 3 1/2 litres?',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: On 2 3/4 L: 16 × 11/4 = 44 km.\nStep 2: On 3 1/2 L: 16 × 7/2 = 56 km.\nAnswer: 44 km and 56 km.",
                'options' => [
                    ['44 km and 56 km', true],
                    ['44 km and 48 km', false],
                    ['36 km and 56 km', false],
                    ['40 km and 52 km', false],
                ],
            ],
            [
                'name' => '[Board S3] Amritpal takes 5 1/6 hours by train and 1/2 hour by plane. How many hours does the plane save, and what is the ratio/quotient of train time to plane time?',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Time saved = 5 1/6 − 1/2 = 31/6 − 3/6 = 28/6 = 4 2/3 hours.\nStep 2: Train time ÷ Plane time = (31/6) ÷ (1/2) = (31/6) × 2 = 31/3 (10 1/3 times).\nAnswer: 4 2/3 hours saved; 31/3 times.",
                'options' => [
                    ['4 2/3 hours saved; 31/3 times', true],
                    ['4 1/3 hours saved; 31/3 times', false],
                    ['4 2/3 hours saved; 31/12 times', false],
                    ['5 hours saved; 10 times', false],
                ],
            ],

            // Section D: 4 Long Answer Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S3] Evaluate all five divisions: (a) 2/3 ÷ 3/5, (b) 1/6 ÷ 11/12, (c) 8/2 ÷ 4/15, (d) 3 2/3 ÷ 1 3/8, and (e) 14/6 ÷ 7/3.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: (a) 2/3 × 5/3 = 10/9.\nStep 2: (b) 1/6 × 12/11 = 2/11.\nStep 3: (c) 4 × 15/4 = 15.\nStep 4: (d) 11/3 × 8/11 = 8/3.\nStep 5: (e) 14/6 × 3/7 = 1.\nAnswer: (a) 10/9, (b) 2/11, (c) 15, (d) 8/3, (e) 1.",
                'options' => [
                    ['(a) 10/9, (b) 2/11, (c) 15, (d) 8/3, (e) 1', true],
                    ['(a) 10/9, (b) 11/72, (c) 15, (d) 8/3, (e) 1', false],
                    ['(a) 6/15, (b) 2/11, (c) 15, (d) 8/3, (e) 2', false],
                    ['(a) 10/9, (b) 2/11, (c) 30, (d) 3/8, (e) 1', false],
                ],
            ],
            [
                'name' => '[Board S3] A tap fills 7/10 of a tank in 1 hour. Find: (a) how much is filled in 2/3 hour, (b) how much is filled in 7/10 hour, (c) how long to fill the whole tank, and (d) how much remains empty after 3/4 hour.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: (a) 2/3 × 7/10 = 14/30 = 7/15.\nStep 2: (b) 7/10 × 7/10 = 49/100.\nStep 3: (c) 1 ÷ 7/10 = 10/7 hours.\nStep 4: (d) Filled in 3/4 hr = 21/40, so remaining empty = 1 − 21/40 = 19/40.\nAnswer: (a) 7/15, (b) 49/100, (c) 10/7 hours, (d) 19/40.",
                'options' => [
                    ['(a) 7/15, (b) 49/100, (c) 10/7 hours, (d) 19/40', true],
                    ['(a) 7/15, (b) 49/100, (c) 7/10 hours, (d) 21/40', false],
                    ['(a) 7/30, (b) 49/100, (c) 10/7 hours, (d) 19/40', false],
                    ['(a) 7/15, (b) 14/20, (c) 10/7 hours, (d) 19/40', false],
                ],
            ],
            [
                'name' => '[Board S3] Somu lost 1/6 of her land to a road, gave 1/2 of the remainder to Krishna and 1/3 of the remainder to Bora, and kept the rest. If Somu’s original land was 36 acres, find the exact acreage for: (a) the road, (b) Krishna, (c) Bora, and (d) Somu herself.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Road = 1/6 × 36 = 6 acres (remaining = 30 acres).\nStep 2: Krishna = 1/2 × 30 = 15 acres (5/12 of 36).\nStep 3: Bora = 1/3 × 30 = 10 acres (5/18 of 36).\nStep 4: Somu = 36 − (6 + 15 + 10) = 5 acres (5/36 of 36).\nAnswer: Road = 6 acres, Krishna = 15 acres, Bora = 10 acres, Somu = 5 acres.",
                'options' => [
                    ['Road = 6 acres, Krishna = 15 acres, Bora = 10 acres, Somu = 5 acres', true],
                    ['Road = 6 acres, Krishna = 18 acres, Bora = 12 acres, Somu = 0 acres', false],
                    ['Road = 6 acres, Krishna = 12 acres, Bora = 10 acres, Somu = 8 acres', false],
                    ['Road = 5 acres, Krishna = 15 acres, Bora = 10 acres, Somu = 6 acres', false],
                ],
            ],
            [
                'name' => '[Board S3] Solve Śhrīdharāchārya’s problem from Pāṭīgaṇita (1 ÷ 1/6 + 1 ÷ 1/10 + 1 ÷ 1/13 + 1 ÷ 1/9 + 1 ÷ 1/2) and also solve Chaturveda Pṛithūdakasvāmī’s 4-fountain problem (times 1, 1/2, 1/4, 1/5 day).',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Pāṭīgaṇita sum = 6 + 10 + 13 + 9 + 2 = 40.\nStep 2: Four fountains fill 1 + 2 + 4 + 5 = 12 times in a day, so together they take 1/12 day.\nAnswer: Pāṭīgaṇita sum = 40; four fountains take 1/12 day.",
                'options' => [
                    ['Pāṭīgaṇita sum = 40; four fountains take 1/12 day', true],
                    ['Pāṭīgaṇita sum = 40; four fountains take 12 days', false],
                    ['Pāṭīgaṇita sum = 38; four fountains take 1/12 day', false],
                    ['Pāṭīgaṇita sum = 1/40; four fountains take 1/10 day', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S3] Case Study 1 (Unit Square Area Model): Using a unit square of side 1 unit, we divide it into 5 rows and 4 columns to multiply 3/4 × 2/5. How many total equal small rectangles are formed, and how many of them are shaded for the product?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Total equal parts = 5 × 4 = 20.\nStep 2: Shaded parts = 3 × 2 = 6.\nStep 3: Fraction = 6/20 = 3/10.\nAnswer: 20 equal parts, 6 shaded (3/10).",
                'options' => [
                    ['20 equal parts, 6 shaded (3/10)', true],
                    ['20 equal parts, 5 shaded (1/4)', false],
                    ['9 equal parts, 6 shaded (2/3)', false],
                    ['20 equal parts, 8 shaded (2/5)', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 2 (Miser’s Donation in Līlāvatī): In Bhāskara II’s problem, 1 dramma = 1280 cowrie shells. If the miser had instead given 1/4 of 1/16 of 1/5 of 3/4 of 2/3 of a dramma (without the extra 1/2), how many cowrie shells would the beggar have received?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Without the factor 1/2, the fraction is twice 1/1280, which is 2/1280 = 1/640 of a dramma.\nStep 2: (1/640) × 1280 = 2 cowrie shells.\nAnswer: 2 cowrie shells.",
                'options' => [
                    ['2 cowrie shells', true],
                    ['1 cowrie shell', false],
                    ['4 cowrie shells', false],
                    ['8 cowrie shells', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 3 (Bakery & Ribbon Workshop): A workshop has 5 kg of flour (1/6 kg per loaf) and 1/2 m of ribbon (split equally for 8 gift tags). How many loaves can be baked, and what length of ribbon goes on each tag?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Loaves = 5 ÷ 1/6 = 30 loaves.\nStep 2: Ribbon per tag = 1/2 ÷ 8 = 1/16 m.\nAnswer: 30 loaves; 1/16 m per tag.",
                'options' => [
                    ['30 loaves; 1/16 m per tag', true],
                    ['30 loaves; 1/4 m per tag', false],
                    ['25 loaves; 1/16 m per tag', false],
                    ['30 loaves; 4 m per tag', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Working with Fractions, Board Set-3', $questionsData);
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
