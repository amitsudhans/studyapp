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

class Class8MathsChapter4LetterNumbersBoardSet3Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 3 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 8 -> Mathematics -> Chapter 4: Expressions Using Letter-Numbers.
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
                'name' => '[Board S3] If Aftab’s age is 23 and Shabnam’s age is a + 3 where a is Aftab’s age, what is Shabnam’s age?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Substitute a = 23 into a + 3.\nStep 2: 23 + 3 = 26 years.\nAnswer: 26 years.",
                'options' => [
                    ['26 years', true],
                    ['20 years', false],
                    ['29 years', false],
                    ['23 years', false],
                ],
            ],
            [
                'name' => '[Board S3] How many matchsticks are needed to make 45 Ls if each L requires 2 matchsticks?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Use the formula 2n with n = 45.\nStep 2: 2 × 45 = 90 matchsticks.\nAnswer: 90.",
                'options' => [
                    ['90', true],
                    ['47', false],
                    ['45', false],
                    ['88', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the perimeter of a square whose side length is 7 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Perimeter = 4q with q = 7 cm.\nStep 2: 4 × 7 = 28 cm.\nAnswer: 28 cm.",
                'options' => [
                    ['28 cm', true],
                    ['14 cm', false],
                    ['49 cm', false],
                    ['11 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] Which algebraic expression represents "4 less than a number d"?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Start with the number d.\nStep 2: 4 less than d is d − 4.\nAnswer: d − 4.",
                'options' => [
                    ['d − 4', true],
                    ['4 − d', false],
                    ['4d', false],
                    ['d + 4', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the value of 3d when d = 6?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 3d means 3 × d.\nStep 2: 3 × 6 = 18.\nAnswer: 18.",
                'options' => [
                    ['18', true],
                    ['36', false],
                    ['9', false],
                    ['12', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the value of 3s − 2 when s = 7?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Substitute s = 7: 3 × 7 − 2.\nStep 2: 21 − 2 = 19.\nAnswer: 19.",
                'options' => [
                    ['19', true],
                    ['15', false],
                    ['21', false],
                    ['23', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the value of 2r + 1 when r = 8?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Substitute r = 8: 2 × 8 + 1.\nStep 2: 16 + 1 = 17.\nAnswer: 17.",
                'options' => [
                    ['17', true],
                    ['29', false],
                    ['18', false],
                    ['15', false],
                ],
            ],
            [
                'name' => '[Board S3] Simplify: p + p + p + q.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Add the three p terms: p + p + p = 3p.\nStep 2: q is unlike, so leave as + q.\nStep 3: Result = 3p + q.\nAnswer: 3p + q.",
                'options' => [
                    ['3p + q', true],
                    ['4pq', false],
                    ['4p', false],
                    ['p + 3q', false],
                ],
            ],
            [
                'name' => '[Board S3] Simplify: p − q + p − q.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Group like terms: (p + p) + (−q − q).\nStep 2: 2p − 2q.\nAnswer: 2p − 2q.",
                'options' => [
                    ['2p − 2q', true],
                    ['0', false],
                    ['2p + 2q', false],
                    ['2p', false],
                ],
            ],
            [
                'name' => '[Board S3] Simplify: 2d − d − d − d.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Combine coefficients: (2 − 1 − 1 − 1)d.\nStep 2: −1 × d = −d.\nAnswer: −d.",
                'options' => [
                    ['−d', true],
                    ['d', false],
                    ['0', false],
                    ['−2d', false],
                ],
            ],
            [
                'name' => '[Board S3] Simplify: 8h − (5 + 7h) + 9.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Open the bracket: 8h − 5 − 7h + 9.\nStep 2: Combine like terms: (8h − 7h) + (−5 + 9) = h + 4.\nAnswer: h + 4.",
                'options' => [
                    ['h + 4', true],
                    ['h + 14', false],
                    ['15h + 4', false],
                    ['h − 4', false],
                ],
            ],
            [
                'name' => '[Board S3] Subtract 8g + 4h − 10 from 7h − 8g + 20.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: (7h − 8g + 20) − (8g + 4h − 10) = 7h − 8g + 20 − 8g − 4h + 10.\nStep 2: Combine: 3h − 16g + 30.\nAnswer: 3h − 16g + 30.",
                'options' => [
                    ['3h − 16g + 30', true],
                    ['3h + 10', false],
                    ['11h − 16g + 10', false],
                    ['3h − 16g + 10', false],
                ],
            ],
            [
                'name' => '[Board S3] A shopkeeper sells mangoes at ₹8 each and bananas at ₹3 each. Which expression gives the total cost of x mangoes and y bananas?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Cost of x mangoes = 8x.\nStep 2: Cost of y bananas = 3y.\nStep 3: Total cost = 8x + 3y.\nAnswer: 8x + 3y.",
                'options' => [
                    ['8x + 3y', true],
                    ['11(x + y)', false],
                    ['3x + 8y', false],
                    ['8x − 3y', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the simplified form of −26m + 24n + 26m − 24n?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: (−26m + 26m) + (24n − 24n) = 0 + 0 = 0.\nAnswer: 0.",
                'options' => [
                    ['0', true],
                    ['52m − 48n', false],
                    ['2m − 2n', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S3] In a traffic signal cycle Red (1), Yellow (2), Green (3), Yellow (4), ..., which expression represents all positions of the Green light?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Green appears at positions 3, 7, 11, 15, ...\nStep 2: Each position is 1 less than a multiple of 4: 4n − 1.\nAnswer: 4n − 1.",
                'options' => [
                    ['4n − 1', true],
                    ['4n − 3', false],
                    ['2n', false],
                    ['4n', false],
                ],
            ],
            [
                'name' => '[Board S3] In an endless 4-column grid (Row 1: 1, 2, 3, 4; ...), all numbers in Column 4 are multiples of:',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Column 4 has 4, 8, 12, 16, ...\nStep 2: Every number in Column 4 is a multiple of 4.\nAnswer: 4.",
                'options' => [
                    ['4', true],
                    ['3', false],
                    ['5', false],
                    ['6', false],
                ],
            ],
            [
                'name' => '[Board S3] If a rope is folded 10 times and cut once across, how many pieces are formed?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Number of pieces for r folds = r + 2.\nStep 2: For r = 10, pieces = 10 + 2 = 12.\nAnswer: 12.",
                'options' => [
                    ['12', true],
                    ['11', false],
                    ['20', false],
                    ['10', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the value of 4v + 3v when v = 5?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Simplify 4v + 3v = 7v.\nStep 2: Substitute v = 5: 7 × 5 = 35.\nAnswer: 35.",
                'options' => [
                    ['35', true],
                    ['12', false],
                    ['23', false],
                    ['60', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): In the expression 3j + 6k + 9h + 12, the simplest form has 4 terms and 3 letter-numbers. Reason (R): When brackets are removed and like terms are combined, the number of letter-numbers is always less than or equal to the number of terms.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): 3j, 6k, 9h, and 12 are 4 unlike terms with 3 letter-numbers (j, k, h). Thus A is true.\nStep 2: Check Reason (R): In simplified form, each letter-number appears in at least one term (if present), so number of letters ≤ number of terms. Thus R is true and explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): When y = 0, the expressions 10y − 3 and 10(y − 3) have the same value. Reason (R): Substituting y = 0 gives −3 in 10y − 3 and −30 in 10(y − 3).',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): At y = 0, 10(0) − 3 = −3 and 10(0 − 3) = −30, which are not equal. Thus A is false.\nStep 2: Check Reason (R): The values are indeed −3 and −30. Thus R is true.\nAnswer: A is false, but R is true.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 Very Short Answer Questions (2 Marks each = 10 Marks)
            [
                'name' => '[Board S3] Find the total cost of 7 coconuts at ₹35 each and 4 kg jaggery at ₹60 per kg using the formula 35c + 60j.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Substitute c = 7 and j = 4 into 35c + 60j.\nStep 2: 35(7) + 60(4) = 245 + 240 = ₹485.\nAnswer: ₹485.",
                'options' => [
                    ['₹485', true],
                    ['₹455', false],
                    ['₹525', false],
                    ['₹495', false],
                ],
            ],
            [
                'name' => '[Board S3] Compare the values of 5u and 5 + u when u = 8 and u = 11.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: For u = 8: 5u = 5 × 8 = 40, while 5 + u = 5 + 8 = 13.\nStep 2: For u = 11: 5u = 5 × 11 = 55, while 5 + u = 5 + 11 = 16.\nAnswer: At u=8: 40 and 13; at u=11: 55 and 16.",
                'options' => [
                    ['At u=8: 40 and 13; at u=11: 55 and 16', true],
                    ['At u=8: 13 and 40; at u=11: 16 and 55', false],
                    ['At u=8: 40 and 40; at u=11: 55 and 55', false],
                    ['At u=8: 35 and 13; at u=11: 50 and 16', false],
                ],
            ],
            [
                'name' => '[Board S3] Simplify: (a) p + q − p + q, and (b) p − q − p − q.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: (a) (p − p) + (q + q) = 0 + 2q = 2q.\nStep 2: (b) (p − p) + (−q − q) = 0 − 2q = −2q.\nAnswer: 2q and −2q.",
                'options' => [
                    ['2q and −2q', true],
                    ['2p and −2p', false],
                    ['0 and −2q', false],
                    ['2q and 0', false],
                ],
            ],
            [
                'name' => '[Board S3] Starting from w + 2, find the result along the path: first + 3, then × 4.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Add 3 to w + 2: (w + 2) + 3 = w + 5.\nStep 2: Multiply by 4: 4(w + 5) = 4w + 20.\nAnswer: 4w + 20.",
                'options' => [
                    ['4w + 20', true],
                    ['4w + 5', false],
                    ['4w + 8', false],
                    ['4w + 11', false],
                ],
            ],
            [
                'name' => '[Board S3] In an endless 4-column grid, find the row and column in which 201 appears.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Divide 201 by 4: 201 = 4 × 50 + 1.\nStep 2: Comparing with 4(r − 1) + c gives r − 1 = 50 ⇒ r = 51, and c = 1.\nAnswer: Row 51, Column 1.",
                'options' => [
                    ['Row 51, Column 1', true],
                    ['Row 50, Column 1', false],
                    ['Row 51, Column 2', false],
                    ['Row 50, Column 4', false],
                ],
            ],

            // Section C: 6 Short Answer Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S3] Evaluate: (a) 23 − 10 × 2, (b) 34 − 14 + 20, and (c) 7 × 4 + 9 × 6.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: (a) 23 − 20 = 3.\nStep 2: (b) (34 − 14) + 20 = 20 + 20 = 40.\nStep 3: (c) 28 + 54 = 82.\nAnswer: (a) 3, (b) 40, (c) 82.",
                'options' => [
                    ['(a) 3, (b) 40, (c) 82', true],
                    ['(a) 26, (b) 40, (c) 82', false],
                    ['(a) 3, (b) 0, (c) 82', false],
                    ['(a) 3, (b) 40, (c) 72', false],
                ],
            ],
            [
                'name' => '[Board S3] Add the numbers in the grid containing 3, 3, 3, 3 in top row; r, s in second row; r, s in third row; 3, 3, 3, 3 in bottom row, using two different methods and show both give the same simplified expression.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Method 1 (row-wise): (4 × 3) + (r + s) + (r + s) + (4 × 3) = 12 + 2r + 2s + 12 = 2r + 2s + 24.\nStep 2: Method 2 (like terms): (8 × 3) + (r + r) + (s + s) = 24 + 2r + 2s.\nAnswer: 2r + 2s + 24.",
                'options' => [
                    ['2r + 2s + 24', true],
                    ['r + s + 24', false],
                    ['2r + 2s + 12', false],
                    ['4r + 4s + 24', false],
                ],
            ],
            [
                'name' => '[Board S3] Subtract 9a − 6b + 14 from 6a + 9b − 18, and subtract 10x + 2 + 10y from −3y + 8 − 3x.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: (6a + 9b − 18) − (9a − 6b + 14) = −3a + 15b − 32.\nStep 2: (−3y + 8 − 3x) − (10x + 2 + 10y) = −13y − 13x + 6.\nAnswer: −3a + 15b − 32 and −13y − 13x + 6.",
                'options' => [
                    ['−3a + 15b − 32 and −13y − 13x + 6', true],
                    ['3a − 15b + 32 and −13y − 13x + 6', false],
                    ['−3a + 15b − 32 and 7y + 7x + 6', false],
                    ['−3a + 3b − 4 and −13y − 13x + 6', false],
                ],
            ],
            [
                'name' => '[Board S3] Starting from w + 2, find the result along the path: first − 8, then − 4. Compare it with the path: first − 4, then × 3.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Path 1: (w + 2) − 8 = w − 6; then (w − 6) − 4 = w − 10.\nStep 2: Path 2: (w + 2) − 4 = w − 2; then 3(w − 2) = 3w − 6.\nAnswer: w − 10 and 3w − 6.",
                'options' => [
                    ['w − 10 and 3w − 6', true],
                    ['w − 6 and 3w − 6', false],
                    ['w − 10 and 3w − 2', false],
                    ['w − 12 and 3w − 6', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the formula for the number of matchsticks to make w connected squares (where 1 square uses 4, 2 squares use 7, 3 squares use 10) and calculate for w = 15.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: First square uses 4 matchsticks, each additional square adds 3.\nStep 2: Formula = 4 + 3(w − 1) = 3w + 1.\nStep 3: For w = 15: 3(15) + 1 = 45 + 1 = 46.\nAnswer: 4 + 3(w − 1) (or 3w + 1); 46 matchsticks.",
                'options' => [
                    ['4 + 3(w − 1) (or 3w + 1); 46 matchsticks', true],
                    ['4w; 60 matchsticks', false],
                    ['3w; 45 matchsticks', false],
                    ['4 + 3w; 49 matchsticks', false],
                ],
            ],
            [
                'name' => '[Board S3] A factory makes 15 chairs every day for j days, but 2 chairs break daily for k days. Write the expression for remaining good chairs and find its value if j = 10 and k = 4.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Chairs made in j days = 15j.\nStep 2: Chairs broken in k days = 2k.\nStep 3: Good chairs remaining = 15j − 2k.\nStep 4: For j = 10, k = 4: 15(10) − 2(4) = 150 − 8 = 142.\nAnswer: 15j − 2k; 142 chairs.",
                'options' => [
                    ['15j − 2k; 142 chairs', true],
                    ['15j + 2k; 158 chairs', false],
                    ['13j; 130 chairs', false],
                    ['15j − 2k; 146 chairs', false],
                ],
            ],

            // Section D: 4 Long Answer Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S3] Find the sum of all numbers in the 4-column irregular shape: Col 1 has (2p, 3q); Col 2 has (3q, 2p); Col 3 has (−2, 3, 2p, 3q); Col 4 has (3, −2, 3q, 2p). Show the steps by grouping like terms.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Count 2p: appears 4 times → 4 × 2p = 8p.\nStep 2: Count 3q: appears 4 times → 4 × 3q = 12q.\nStep 3: Sum of constants: −2 + 3 + 3 + (−2) = 2.\nStep 4: Total sum = 8p + 12q + 2.\nAnswer: 8p + 12q + 2.",
                'options' => [
                    ['8p + 12q + 2', true],
                    ['8p + 12q − 2', false],
                    ['4p + 6q + 2', false],
                    ['8p + 12q + 10', false],
                ],
            ],
            [
                'name' => '[Board S3] Verify whether the two expressions 10y − 3 and 10(y − 3) are equal by evaluating both at y = 2, y = 0, y = 7, and y = 10.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: At y = 2: 10(2) − 3 = 17, 10(2 − 3) = −10.\nStep 2: At y = 0: 10(0) − 3 = −3, 10(0 − 3) = −30.\nStep 3: At y = 7: 10(7) − 3 = 67, 10(7 − 3) = 40.\nStep 4: At y = 10: 10(10) − 3 = 97, 10(10 − 3) = 70.\nStep 5: Since the values differ at every tested value, the expressions are not equal.\nAnswer: Not equal; values are (17, −3, 67, 97) vs (−10, −30, 40, 70).",
                'options' => [
                    ['Not equal; values are (17, −3, 67, 97) vs (−10, −30, 40, 70)', true],
                    ['Equal; both give (17, −3, 67, 97)', false],
                    ['Not equal; values are (17, 3, 67, 97) vs (−10, 30, 40, 70)', false],
                    ['Equal only at y = 0', false],
                ],
            ],
            [
                'name' => '[Board S3] In a 4-column endless grid (Row 1: 1, 2, 3, 4; ...): (a) write the expressions for Columns 1, 2, 3, and 4 in terms of row r, and (b) describe the repeating pattern of column numbers in which multiples of 3 appear.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Column 1 = 4(r − 1) + 1; Column 2 = 4(r − 1) + 2; Column 3 = 4(r − 1) + 3; Column 4 = 4(r − 1) + 4.\nStep 2: List the first few multiples of 3: 3 (Col 3), 6 (Col 2), 9 (Col 1), 12 (Col 4), 15 (Col 3), ...\nStep 3: The column numbers repeat in the cycle 3, 2, 1, 4, 3, 2, 1, 4, ...\nAnswer: 4(r − 1) + c for c = 1..4; multiples of 3 repeat in columns 3, 2, 1, 4.",
                'options' => [
                    ['4(r − 1) + c for c = 1..4; multiples of 3 repeat in columns 3, 2, 1, 4', true],
                    ['4r + c for c = 1..4; multiples of 3 repeat in columns 1, 2, 3, 4', false],
                    ['4(r − 1) + c for c = 1..4; multiples of 3 only appear in column 3', false],
                    ['4(r − 1) + c for c = 1..4; multiples of 3 repeat in columns 4, 3, 2, 1', false],
                ],
            ],
            [
                'name' => '[Board S3] Simplify and find the number of terms and number of letter-numbers in the simplest form of: (a) 6(p + 2), (b) (4x + 3y) − (3x + 4y), and (c) 5(2w + 3x + 4w).',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: (a) 6p + 12 → 2 terms, 1 letter-number (p).\nStep 2: (b) x − y → 2 terms, 2 letter-numbers (x, y).\nStep 3: (c) 5(6w + 3x) = 30w + 15x → 2 terms, 2 letter-numbers (w, x).\nAnswer: (a) 6p + 12 (2 terms, 1 letter), (b) x − y (2 terms, 2 letters), (c) 30w + 15x (2 terms, 2 letters).",
                'options' => [
                    ['(a) 6p + 12 (2 terms, 1 letter), (b) x − y (2 terms, 2 letters), (c) 30w + 15x (2 terms, 2 letters)', true],
                    ['(a) 6p + 8 (2 terms, 1 letter), (b) x + y (2 terms, 2 letters), (c) 10w + 15x + 20w (3 terms, 2 letters)', false],
                    ['(a) 6p + 12 (1 term, 1 letter), (b) x − y (2 terms, 2 letters), (c) 30w + 15x (2 terms, 2 letters)', false],
                    ['(a) 6p + 12 (2 terms, 1 letter), (b) x − y (2 terms, 1 letter), (c) 30w + 15x (3 terms, 2 letters)', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S3] Case Study 1 (Charu’s Quiz Rounds): In a quiz, each correct answer gives p = 4 marks and each wrong answer has penalty q = 1 mark. Charu’s scores in Rounds 1, 2, and 3 are 7p − 3q, 8p − 4q, and 6p − 2q. Find her score in each round and her total score.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Round 1 = 7(4) − 3(1) = 28 − 3 = 25.\nStep 2: Round 2 = 8(4) − 4(1) = 32 − 4 = 28.\nStep 3: Round 3 = 6(4) − 2(1) = 24 − 2 = 22.\nStep 4: Total = 25 + 28 + 22 = 75 (or 21(4) − 9(1) = 84 − 9 = 75).\nAnswer: Rounds: 25, 28, 22; total = 75.",
                'options' => [
                    ['Rounds: 25, 28, 22; total = 75', true],
                    ['Rounds: 25, 28, 20; total = 73', false],
                    ['Rounds: 28, 32, 24; total = 84', false],
                    ['Rounds: 25, 26, 22; total = 73', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 2 (Rectangle Perimeter Equivalence): A rectangle has length l and breadth b. Its perimeter is written as l + b + l + b and simplified to 2l + 2b. Verify that both expressions give the same result for l = 3, b = 4 and for l = 10, b = 6.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: For l = 3, b = 4: 3 + 4 + 3 + 4 = 14, and 2(3) + 2(4) = 6 + 8 = 14.\nStep 2: For l = 10, b = 6: 10 + 6 + 10 + 6 = 32, and 2(10) + 2(6) = 20 + 12 = 32.\nAnswer: 14 and 32 in both expressions.",
                'options' => [
                    ['14 and 32 in both expressions', true],
                    ['14 and 26 in both expressions', false],
                    ['12 and 32 in both expressions', false],
                    ['14 and 60 in both expressions', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 3 (Splitting a Rectangle for Distributive Property): A rectangle of height v and total width (4 + 3) is split into two smaller rectangles of widths 4 and 3. Write the areas of the two smaller rectangles and the total area in two ways.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Areas of smaller rectangles = 4v and 3v.\nStep 2: Way 1 (sum of parts) = 4v + 3v.\nStep 3: Way 2 (total width × height) = v(4 + 3) = 7v.\nAnswer: Smaller areas: 4v and 3v; total area = 4v + 3v = 7v.",
                'options' => [
                    ['Smaller areas: 4v and 3v; total area = 4v + 3v = 7v', true],
                    ['Smaller areas: 4 + v and 3 + v; total area = 7 + 2v', false],
                    ['Smaller areas: 4v and 3v; total area = 12v', false],
                    ['Smaller areas: 4v and 3v; total area = 7 + v', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Expressions Using Letter-Numbers, Board Set-3', $questionsData);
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
