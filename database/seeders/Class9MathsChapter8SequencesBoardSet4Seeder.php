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

class Class9MathsChapter8SequencesBoardSet4Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 4 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 8: Predicting What Comes Next: Exploring Sequences and Progressions.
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
            ['name' => 'Class 9', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(
            ['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]
        );
        $chapter = Chapter::firstOrCreate(
            [
                'name' => 'Chapter 8: Predicting What Comes Next: Exploring Sequences and Progressions',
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
                'name' => '[Board S4] What is the 6th square number?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6² = 36.',
                'options' => [
                    ['36', true],
                    ['25', false],
                    ['49', false],
                    ['30', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the 5th triangular number t₅?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 't₅ = 5 × 6 / 2 = 15.',
                'options' => [
                    ['15', true],
                    ['10', false],
                    ['21', false],
                    ['12', false],
                ],
            ],
            [
                'name' => '[Board S4] For the sequence 1, 4, 7, 10, 13, …, what is the 9th term?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a = 1, d = 3 ⇒ t₉ = 1 + 8(3) = 25.',
                'options' => [
                    ['25', true],
                    ['22', false],
                    ['28', false],
                    ['27', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the 2nd term of the sequence tₙ = 3n − 7?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 't₂ = 3(2) − 7 = −1.',
                'options' => [
                    ['−1', true],
                    ['−4', false],
                    ['2', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S4] For the sequence sₙ = 4n + 3, what is s₁₂?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 's₁₂ = 4(12) + 3 = 51.',
                'options' => [
                    ['51', true],
                    ['48', false],
                    ['55', false],
                    ['45', false],
                ],
            ],
            [
                'name' => '[Board S4] Which term follows 34 in the Virahānka–Fibonacci sequence 1, 2, 3, 5, 8, 13, 21, 34, …?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '21 + 34 = 55.',
                'options' => [
                    ['55', true],
                    ['47', false],
                    ['68', false],
                    ['54', false],
                ],
            ],
            [
                'name' => '[Board S4] Who wrote about the Virahānka–Fibonacci numbers in India around 1150 CE, about 50 years before Fibonacci?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 8.3 mentions Hemachandra (c. 1150 CE), preceded by Gopāla (c. 1135 CE) and Virahānka (7th c. CE).',
                'options' => [
                    ['Hemachandra', true],
                    ['Bhāskarāchārya I', false],
                    ['Brahmagupta', false],
                    ['Varāhamihira', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the common difference of an AP if t₁ = 9 and t₅ = 29?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4d = 29 − 9 = 20 ⇒ d = 5.',
                'options' => [
                    ['5', true],
                    ['4', false],
                    ['6', false],
                    ['20', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the recursive definition of the growing squares AP 1, 5, 9, 13, 17, … (Fig. 8.3)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Starts at 1 and adds 4 each time: t₁ = 1, tₙ = tₙ₋₁ + 4.',
                'options' => [
                    ['t₁ = 1, tₙ = tₙ₋₁ + 4', true],
                    ['t₁ = 1, tₙ = 4tₙ₋₁', false],
                    ['t₁ = 4, tₙ = tₙ₋₁ + 1', false],
                    ['t₁ = 1, tₙ = tₙ₋₁ + 5', false],
                ],
            ],
            [
                'name' => '[Board S4] If an AP has first term a = 7 and common difference d = −2, what is its 6th term?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 't₆ = 7 + 5(−2) = −3.',
                'options' => [
                    ['−3', true],
                    ['−5', false],
                    ['−1', false],
                    ['17', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the 10th triangular number t₁₀ (Section 8.5)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 't₁₀ = 10 × 11 / 2 = 55.',
                'options' => [
                    ['55', true],
                    ['45', false],
                    ['66', false],
                    ['50', false],
                ],
            ],
            [
                'name' => '[Board S4] Which of the following sequences is a Geometric Progression?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3, 9, 27, 81 has a constant common ratio r = 3.',
                'options' => [
                    ['3, 9, 27, 81', true],
                    ['3, 6, 9, 12', false],
                    ['1, 4, 9, 16', false],
                    ['1, 2, 3, 5, 8', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the 5th term of the GP 1, 3, 9, 27, … (Example 7)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 't₅ = 1 × 3⁴ = 81.',
                'options' => [
                    ['81', true],
                    ['27', false],
                    ['243', false],
                    ['15', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the 6th term of the GP 1, 2, 4, 8, 16, … (Example 6)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 't₆ = 1 × 2⁵ = 32.',
                'options' => [
                    ['32', true],
                    ['64', false],
                    ['24', false],
                    ['30', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the recursive formula for the GP 3, 6, 12, 24, 48, …?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 't₁ = 3, and each term is double the previous: tₙ = 2tₙ₋₁.',
                'options' => [
                    ['t₁ = 3, tₙ = 2tₙ₋₁', true],
                    ['t₁ = 2, tₙ = 3tₙ₋₁', false],
                    ['t₁ = 3, tₙ = tₙ₋₁ + 3', false],
                    ['t₁ = 3, tₙ = tₙ₋₁ + 6', false],
                ],
            ],
            [
                'name' => '[Board S4] In the Sierpiński triangle, how many black triangles are present at stage 4?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3⁴ = 81 black triangles.',
                'options' => [
                    ['81', true],
                    ['27', false],
                    ['243', false],
                    ['64', false],
                ],
            ],
            [
                'name' => '[Board S4] In the Sierpiński square carpet (Fig. 8.12), how many red squares are there at stage 2?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8² = 64 red squares.',
                'options' => [
                    ['64', true],
                    ['8', false],
                    ['512', false],
                    ['81', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the sum of the first 15 odd natural numbers?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The sum of the first n odd natural numbers is n². For n = 15: 15² = 225.',
                'options' => [
                    ['225', true],
                    ['210', false],
                    ['240', false],
                    ['196', false],
                ],
            ],
            [
                'name' => '[Board S4] Assertion (A): The sequence 1, 4, 9, 16, 25, … is neither an AP nor a GP. Reason (R): Neither the difference nor the ratio of consecutive terms is constant.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Differences are 3, 5, 7, 9 (not constant); ratios are 4, 9/4, 16/9 (not constant). Both A and R are true, and R explains A.',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S4] Assertion (A): A GP with first term 2 and common ratio 1/2 decreases forever but never reaches 0. Reason (R): Multiplying a positive number by 1/2 always gives a positive number.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R correctly explains A.',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S4] Write the first 4 terms of the sequence u₁ = 1, uₙ = 2uₙ₋₁ + 3 (Example 3).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'u₁=1, u₂=2(1)+3=5, u₃=2(5)+3=13, u₄=2(13)+3=29.',
                'options' => [
                    ['1, 5, 13, 29', true],
                    ['1, 4, 11, 25', false],
                    ['1, 5, 11, 25', false],
                    ['1, 3, 9, 21', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the first 3 terms of the sequence tₙ = 3n − 7 and state whether it is an AP.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 't₁ = −4, t₂ = −1, t₃ = 2. Common difference is constant (d = 3), so it is an AP.',
                'options' => [
                    ['−4, −1, 2; Yes, it is an AP', true],
                    ['−4, −1, 2; No, not an AP', false],
                    ['−1, 2, 5; Yes, it is an AP', false],
                    ['−4, 0, 4; Yes, it is an AP', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the 7th term of the AP −5, −1, 3, 7, …',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'a = −5, d = 4 ⇒ t₇ = −5 + 6(4) = 19.',
                'options' => [
                    ['19', true],
                    ['23', false],
                    ['15', false],
                    ['21', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the 6th term of the GP 2, 10, 50, 250, …',
                'description' => $secB,
                'marks' => 2,
                'solution' => 't₆ = 2 × 5⁵ = 2 × 3125 = 6250.',
                'options' => [
                    ['6250', true],
                    ['1250', false],
                    ['3125', false],
                    ['15625', false],
                ],
            ],
            [
                'name' => '[Board S4] Evaluate the sum 31 + 32 + 33 + … + 50.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'S₅₀ − S₃₀ = (50×51)/2 − (30×31)/2 = 1275 − 465 = 810.',
                'options' => [
                    ['810', true],
                    ['800', false],
                    ['825', false],
                    ['790', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S4] Find the 15th term of the AP 1/2, 5/2, 9/2, 13/2, …',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'a = 1/2, d = 2 ⇒ t₁₅ = 1/2 + 14(2) = 28.5 = 57/2.',
                'options' => [
                    ['57/2 (28.5)', true],
                    ['55/2 (27.5)', false],
                    ['59/2 (29.5)', false],
                    ['53/2 (26.5)', false],
                ],
            ],
            [
                'name' => '[Board S4] Check whether 142 is a term of the sequence tₙ = 5n − 3. If not, find the nearest term below it.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '5n − 3 = 142 ⇒ 5n = 145 ⇒ n = 29. So 142 IS the 29th term.',
                'options' => [
                    ['Yes, 142 is the 29th term', true],
                    ['No; nearest below is 137', false],
                    ['Yes, 142 is the 28th term', false],
                    ['No; nearest below is 140', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the common ratio and the 4th term of a GP if t₁ = 16 and t₅ = 1.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '16r⁴ = 1 ⇒ r⁴ = 1/16 ⇒ r = ±1/2. For r = 1/2: t₄ = 16(1/8) = 2. For r = −1/2: t₄ = −2.',
                'options' => [
                    ['r = ±1/2; t₄ = ±2', true],
                    ['r = 1/2; t₄ = 4', false],
                    ['r = 1/4; t₄ = 1', false],
                    ['r = ±1/2; t₄ = ±4', false],
                ],
            ],
            [
                'name' => '[Board S4] In an AP, t₅ = 19 and t₉ = 35. Find the first term a and the 12th term t₁₂.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '4d = 35 − 19 = 16 ⇒ d = 4. a = 19 − 4(4) = 3. t₁₂ = 3 + 11(4) = 47.',
                'options' => [
                    ['a = 3, t₁₂ = 47', true],
                    ['a = 3, t₁₂ = 51', false],
                    ['a = 4, t₁₂ = 48', false],
                    ['a = 7, t₁₂ = 47', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the sum of the first 40 positive multiples of 1: 1 + 2 + 3 + … + 40, and subtract the sum of the first 20 odd numbers.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'S₄₀ = 40×41/2 = 820. Sum of first 20 odd numbers = 20² = 400. Difference = 820 − 400 = 420.',
                'options' => [
                    ['420', true],
                    ['400', false],
                    ['440', false],
                    ['380', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the 7th term of the Virahānka–Fibonacci sequence starting with V₁ = 1, V₂ = 2, and compare it with the 7th triangular number t₇.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'V₁=1, V₂=2, V₃=3, V₄=5, V₅=8, V₆=13, V₇=21. t₇ = 7×8/2 = 28. Difference: 28 − 21 = 7.',
                'options' => [
                    ['V₇ = 21, t₇ = 28 (t₇ is greater by 7)', true],
                    ['V₇ = 13, t₇ = 28 (t₇ is greater by 15)', false],
                    ['V₇ = 21, t₇ = 21 (equal)', false],
                    ['V₇ = 34, t₇ = 28 (V₇ is greater by 6)', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S4] How many two-digit numbers are divisible by 5, and what is their sum?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'AP: 10, 15, 20, …, 95. Number of terms n = (95 − 10)/5 + 1 = 18. Sum = 18 × (10 + 95)/2 = 9 × 105 = 945.',
                'options' => [
                    ['18 numbers; sum = 945', true],
                    ['17 numbers; sum = 895', false],
                    ['18 numbers; sum = 955', false],
                    ['19 numbers; sum = 1045', false],
                ],
            ],
            [
                'name' => '[Board S4] In a GP, the 3rd term is 24 and the 6th term is 192. Find the 1st term a, common ratio r, and the 10th term t₁₀.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 't₆/t₃ = r³ = 192/24 = 8 ⇒ r = 2. Then a·2² = 24 ⇒ a = 6. So t₁₀ = 6 × 2⁹ = 6 × 512 = 3072.',
                'options' => [
                    ['a = 6, r = 2, t₁₀ = 3072', true],
                    ['a = 6, r = 2, t₁₀ = 1536', false],
                    ['a = 3, r = 2, t₁₀ = 1536', false],
                    ['a = 6, r = 3, t₁₀ = 3072', false],
                ],
            ],
            [
                'name' => '[Board S4] An AP has 25 terms. The middle (13th) term is 40 and the common difference is 3. Find the first term, the last term, and the sum of the first and last terms.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'a = 40 − 12(3) = 4. Last term t₂₅ = 40 + 12(3) = 76. Sum of first and last = 4 + 76 = 80.',
                'options' => [
                    ['a = 4, t₂₅ = 76, sum = 80', true],
                    ['a = 7, t₂₅ = 79, sum = 86', false],
                    ['a = 4, t₂₅ = 79, sum = 83', false],
                    ['a = 1, t₂₅ = 73, sum = 74', false],
                ],
            ],
            [
                'name' => '[Board S4] Show that the sum of consecutive triangular numbers tₙ₋₁ + tₙ is always a square number. Compute t₉ + t₁₀.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'tₙ₋₁ + tₙ = (n−1)n/2 + n(n+1)/2 = n[(n−1)+(n+1)]/2 = n². For n = 10: t₉ + t₁₀ = 45 + 55 = 100 = 10².',
                'options' => [
                    ['Always n²; t₉ + t₁₀ = 100', true],
                    ['Always (n+1)²; t₉ + t₁₀ = 121', false],
                    ['Always n²; t₉ + t₁₀ = 90', false],
                    ['Always 2n²; t₉ + t₁₀ = 200', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S4] Case Study 1 (Stadium Seating): A stadium row 1 has 20 seats, row 2 has 24 seats, row 3 has 28 seats, and so on in an AP. How many seats are in the 15th row?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'a = 20, d = 4 ⇒ t₁₅ = 20 + 14(4) = 20 + 56 = 76 seats.',
                'options' => [
                    ['76 seats', true],
                    ['80 seats', false],
                    ['72 seats', false],
                    ['60 seats', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 2 (Paper Folding): A sheet of paper of thickness 0.1 mm is folded in half repeatedly, doubling its thickness each time. What is its thickness after 10 folds?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Thickness = 0.1 × 2¹⁰ = 0.1 × 1024 = 102.4 mm.',
                'options' => [
                    ['102.4 mm', true],
                    ['51.2 mm', false],
                    ['204.8 mm', false],
                    ['100 mm', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 3 (Sierpiński Triangle Area): An equilateral triangle has area 64 cm². At each stage of creating a Sierpiński triangle, the middle inverted triangle is removed (leaving 3/4 of the area). What is the remaining shaded area after stage 3?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Remaining area = 64 × (3/4)³ = 64 × 27/64 = 27 cm².',
                'options' => [
                    ['27 cm²', true],
                    ['36 cm²', false],
                    ['48 cm²', false],
                    ['16 cm²', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Predicting What Comes Next: Exploring Sequences and Progressions, Board Set-4', $questionsData);
    }

    /**
     * Persist the exam and questions with shuffled MCQ options.
     *
     * @param  array<int, array<string, mixed>>  $questionsData
     */
    private function seedExam(User $admin, Syllabus $syllabus, Standard $standard, Subject $subject, Chapter $chapter, string $examName, array $questionsData): void
    {
        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $examName, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => $examName,
                    'standard_id' => $standard->id,
                    'subject_id' => $subject->id,
                    'chapter_id' => $chapter->id,
                ],
                [
                    'syllabus_id' => $syllabus->id,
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
