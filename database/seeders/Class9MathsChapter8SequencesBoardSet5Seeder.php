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

class Class9MathsChapter8SequencesBoardSet5Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 5 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 8: Predicting What Comes Next: Exploring Sequences and Progressions.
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
                'name' => '[Board S5] What is the 6th triangular number t₆?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 't₆ = 6 × 7 / 2 = 21.',
                'options' => [
                    ['21', true],
                    ['15', false],
                    ['28', false],
                    ['18', false],
                ],
            ],
            [
                'name' => '[Board S5] Which of the following is the sequence of even natural numbers?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Even natural numbers follow tₙ = 2n: 2, 4, 6, 8, 10, …',
                'options' => [
                    ['2, 4, 6, 8, 10, …', true],
                    ['1, 3, 5, 7, 9, …', false],
                    ['2, 4, 8, 16, 32, …', false],
                    ['1, 4, 9, 16, 25, …', false],
                ],
            ],
            [
                'name' => '[Board S5] For the sequence tₙ = 7n − 5, what is the 1st term t₁?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 't₁ = 7(1) − 5 = 2.',
                'options' => [
                    ['2', true],
                    ['−5', false],
                    ['7', false],
                    ['12', false],
                ],
            ],
            [
                'name' => '[Board S5] For the sequence tₙ = 2n + 9, what is t₁₅?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 't₁₅ = 2(15) + 9 = 39.',
                'options' => [
                    ['39', true],
                    ['37', false],
                    ['41', false],
                    ['35', false],
                ],
            ],
            [
                'name' => '[Board S5] Which term of the sequence uₙ = 2n − 1 is 199?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2n − 1 = 199 ⇒ 2n = 200 ⇒ n = 100.',
                'options' => [
                    ['100th term', true],
                    ['99th term', false],
                    ['101st term', false],
                    ['98th term', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the 8th term of the Virahānka–Fibonacci sequence V₁ = 1, V₂ = 2, Vₙ = Vₙ₋₁ + Vₙ₋₂?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1, 2, 3, 5, 8, 13, 21, 34 ⇒ V₈ = 34.',
                'options' => [
                    ['34', true],
                    ['21', false],
                    ['55', false],
                    ['29', false],
                ],
            ],
            [
                'name' => '[Board S5] In a sequence defined by a recursive rule, what is always required in addition to the rule linking tₙ to earlier terms?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'One or more initial/starting terms (base cases) must be specified.',
                'options' => [
                    ['Initial (starting) term(s)', true],
                    ['The last term', false],
                    ['The sum of all terms', false],
                    ['A graph of the sequence', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the common difference of the AP 100, 93, 86, 79, …?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'd = 93 − 100 = −7.',
                'options' => [
                    ['−7', true],
                    ['7', false],
                    ['−6', false],
                    ['6', false],
                ],
            ],
            [
                'name' => '[Board S5] If the explicit formula of a sequence is linear, tₙ = pn + q (p ≠ 0), what type of sequence is it?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Every linear explicit formula tₙ = pn + q defines an Arithmetic Progression with common difference d = p.',
                'options' => [
                    ['Arithmetic Progression (AP)', true],
                    ['Geometric Progression (GP)', false],
                    ['Tribonacci sequence', false],
                    ['Constant sequence', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the 12th term of the AP 4, 9, 14, 19, …?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 't₁₂ = 4 + 11(5) = 59.',
                'options' => [
                    ['59', true],
                    ['64', false],
                    ['54', false],
                    ['60', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the sum of the first 30 natural numbers, S₃₀?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'S₃₀ = 30 × 31 / 2 = 15 × 31 = 465.',
                'options' => [
                    ['465', true],
                    ['450', false],
                    ['480', false],
                    ['435', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the common ratio of the GP 64, 32, 16, 8, …?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'r = 32 / 64 = 1/2.',
                'options' => [
                    ['1/2', true],
                    ['2', false],
                    ['−1/2', false],
                    ['1/4', false],
                ],
            ],
            [
                'name' => '[Board S5] In the GP 1, −2, 4, −8, 16, …, what is the 7th term?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a = 1, r = −2 ⇒ t₇ = 1 × (−2)⁶ = 64.',
                'options' => [
                    ['64', true],
                    ['−64', false],
                    ['32', false],
                    ['−32', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the explicit formula for the GP 7, 14, 28, 56, …?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a = 7, r = 2 ⇒ tₙ = 7 × 2ⁿ⁻¹.',
                'options' => [
                    ['tₙ = 7 × 2ⁿ⁻¹', true],
                    ['tₙ = 2 × 7ⁿ⁻¹', false],
                    ['tₙ = 7 × 2ⁿ', false],
                    ['tₙ = 7 + 7(n − 1)', false],
                ],
            ],
            [
                'name' => '[Board S5] For the Sierpiński square carpet (Ex Set 8.3 Q7), how many red squares are present at stage 5?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8⁵ = 32768 red squares.',
                'options' => [
                    ['32768', true],
                    ['4096', false],
                    ['16384', false],
                    ['65536', false],
                ],
            ],
            [
                'name' => '[Board S5] Which of the following sequences has terms that alternate in sign?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A GP with a negative common ratio (r = −1/2) alternates in sign.',
                'options' => [
                    ['3, −3/2, 3/4, −3/8, …', true],
                    ['3, 3/2, 3/4, 3/8, …', false],
                    ['11, 7, 3, −1, −5, …', false],
                    ['2, 10, 50, 250, …', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the 1st term of an AP whose common difference is 6 and 4th term is 25?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a + 3(6) = 25 ⇒ a = 7.',
                'options' => [
                    ['7', true],
                    ['1', false],
                    ['13', false],
                    ['19', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the 8th term of the GP 1/8, 1/4, 1/2, 1, …?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a = 1/8 = 2⁻³, r = 2 ⇒ t₈ = 2⁻³ × 2⁷ = 2⁴ = 16.',
                'options' => [
                    ['16', true],
                    ['8', false],
                    ['32', false],
                    ['4', false],
                ],
            ],
            [
                'name' => '[Board S5] Assertion (A): In an AP, if the common difference d is negative, the terms strictly decrease as n increases. Reason (R): Each term is obtained by adding d to the previous term.',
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
            [
                'name' => '[Board S5] Assertion (A): The sequence 2, 6, 18, 54, … is an AP. Reason (R): Each term is obtained by multiplying the previous term by 3.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (it is a GP, not an AP). R is true.',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S5] Find the 1st and 10th terms of the sequence tₙ = n² + n.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 't₁ = 1 + 1 = 2; t₁₀ = 100 + 10 = 110.',
                'options' => [
                    ['t₁ = 2 and t₁₀ = 110', true],
                    ['t₁ = 1 and t₁₀ = 100', false],
                    ['t₁ = 2 and t₁₀ = 100', false],
                    ['t₁ = 3 and t₁₀ = 110', false],
                ],
            ],
            [
                'name' => '[Board S5] Given the recursive rule a₁ = 4, aₙ = 3aₙ₋₁ − 2, find a₃.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'a₁ = 4, a₂ = 3(4) − 2 = 10, a₃ = 3(10) − 2 = 28.',
                'options' => [
                    ['28', true],
                    ['26', false],
                    ['30', false],
                    ['10', false],
                ],
            ],
            [
                'name' => '[Board S5] How many terms are in the finite AP 7, 13, 19, …, 205?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '7 + (n − 1)(6) = 205 ⇒ 6(n − 1) = 198 ⇒ n − 1 = 33 ⇒ n = 34.',
                'options' => [
                    ['34', true],
                    ['33', false],
                    ['35', false],
                    ['32', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the 6th term of the GP 4, 8/3, 16/9, 32/27, …',
                'description' => $secB,
                'marks' => 2,
                'solution' => 't₆ = 4 × (2/3)⁵ = 4 × 32/243 = 128/243.',
                'options' => [
                    ['128/243', true],
                    ['64/243', false],
                    ['128/81', false],
                    ['32/243', false],
                ],
            ],
            [
                'name' => '[Board S5] Check whether 256 is a term of the GP 1, 2, 4, 8, …, and find its position if it is.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'tₙ = 2ⁿ⁻¹ = 256 = 2⁸ ⇒ n − 1 = 8 ⇒ n = 9.',
                'options' => [
                    ['Yes, 9th term', true],
                    ['Yes, 8th term', false],
                    ['Yes, 10th term', false],
                    ['No, not a term', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S5] Find the sum of the natural numbers from 51 to 100 inclusive.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'S₁₀₀ − S₅₀ = 5050 − 1275 = 3775.',
                'options' => [
                    ['3775', true],
                    ['3825', false],
                    ['3725', false],
                    ['3750', false],
                ],
            ],
            [
                'name' => '[Board S5] Which term of the AP 3, 15, 27, 39, … will be 132 more than its 54th term?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'd = 12. Extra steps = 132 / 12 = 11. So n = 54 + 11 = 65th term.',
                'options' => [
                    ['65th term', true],
                    ['64th term', false],
                    ['66th term', false],
                    ['62nd term', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the 11th term from the last (towards the first term) of the AP 10, 7, 4, …, −62.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Reversing the AP: first term = −62, d = +3. t₁₁ = −62 + 10(3) = −32.',
                'options' => [
                    ['−32', true],
                    ['−29', false],
                    ['−35', false],
                    ['−20', false],
                ],
            ],
            [
                'name' => '[Board S5] Insert two geometric means between 3 and 81 so that 3, x, y, 81 form a GP.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 't₄ = 3r³ = 81 ⇒ r³ = 27 ⇒ r = 3. So x = 9 and y = 27.',
                'options' => [
                    ['9 and 27', true],
                    ['29 and 55', false],
                    ['12 and 36', false],
                    ['6 and 18', false],
                ],
            ],
            [
                'name' => '[Board S5] In a GP, t₂ = 6 and t₅ = 48. Find the explicit rule tₙ.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'r³ = 48/6 = 8 ⇒ r = 2. Then a·2 = 6 ⇒ a = 3. Explicit rule: tₙ = 3 × 2ⁿ⁻¹.',
                'options' => [
                    ['tₙ = 3 × 2ⁿ⁻¹', true],
                    ['tₙ = 6 × 2ⁿ⁻¹', false],
                    ['tₙ = 2 × 3ⁿ⁻¹', false],
                    ['tₙ = 3 × 2ⁿ', false],
                ],
            ],
            [
                'name' => '[Board S5] Determine the explicit formula for the AP 100, 96, 92, 88, …, and find the first negative term.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'tₙ = 100 − 4(n − 1) = 104 − 4n. 104 − 4n < 0 ⇒ n > 26 ⇒ n = 27, giving t₂₇ = −4.',
                'options' => [
                    ['tₙ = 104 − 4n; first negative term is t₂₇ = −4', true],
                    ['tₙ = 104 − 4n; first negative term is t₂₆ = −4', false],
                    ['tₙ = 100 − 4n; first negative term is t₂₆ = −4', false],
                    ['tₙ = 104 − 4n; first negative term is t₂₈ = −8', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S5] If 7 times the 7th term of an AP is equal to 11 times its 11th term, what is its 18th term?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '7(a + 6d) = 11(a + 10d) ⇒ 7a + 42d = 11a + 110d ⇒ 4a + 68d = 0 ⇒ a + 17d = 0 ⇒ t₁₈ = 0.',
                'options' => [
                    ['0', true],
                    ['18', false],
                    ['−1', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S5] A sum of ₹1600 is used to give 4 cash prizes in an AP such that each prize is ₹80 less than its preceding prize. Find the values of all 4 prizes.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Let prizes be a, a−80, a−160, a−240. Sum = 4a − 480 = 1600 ⇒ 4a = 2080 ⇒ a = 520. Prizes: ₹520, ₹440, ₹360, ₹280.',
                'options' => [
                    ['₹520, ₹440, ₹360, ₹280', true],
                    ['₹500, ₹420, ₹340, ₹260', false],
                    ['₹540, ₹460, ₹380, ₹300', false],
                    ['₹480, ₹400, ₹320, ₹240', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the sum of the first 5 terms of the GP whose 1st term is 3 and common ratio is 2, and compare it with 3(2⁵ − 1).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Terms: 3, 6, 12, 24, 48. Sum = 3 + 6 + 12 + 24 + 48 = 93. Also 3(2⁵ − 1) = 3 × 31 = 93 (equal).',
                'options' => [
                    ['Both equal 93', true],
                    ['Sum = 93, formula = 96', false],
                    ['Both equal 96', false],
                    ['Sum = 90, formula = 93', false],
                ],
            ],
            [
                'name' => '[Board S5] Three consecutive terms of an AP are (k + 2), (2k − 1), and (2k + 7). Find the value of k and the three terms.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '2(2k − 1) = (k + 2) + (2k + 7) ⇒ 4k − 2 = 3k + 9 ⇒ k = 11. Terms: 13, 21, 29 (d = 8).',
                'options' => [
                    ['k = 11; terms are 13, 21, 29', true],
                    ['k = 9; terms are 11, 17, 25', false],
                    ['k = 11; terms are 13, 22, 31', false],
                    ['k = 7; terms are 9, 13, 21', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S5] Case Study 1 (Monthly Savings Plan): Riya saves ₹500 in January, ₹650 in February, ₹800 in March, and continues increasing her monthly savings by ₹150 each month. How much will she save in December (the 12th month)?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'a = 500, d = 150 ⇒ t₁₂ = 500 + 11(150) = 500 + 1650 = ₹2150.',
                'options' => [
                    ['₹2150', true],
                    ['₹2300', false],
                    ['₹2000', false],
                    ['₹1850', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 2 (Plant Growth): A sapling is 12 cm tall at the end of week 1, and each week its height increases by a factor of 1.5 (i.e., 50% taller). What is its height at the end of week 5?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 't₅ = 12 × (1.5)⁴ = 12 × (3/2)⁴ = 12 × 81/16 = 243/4 = 60.75 cm.',
                'options' => [
                    ['60.75 cm', true],
                    ['40.5 cm', false],
                    ['91.125 cm', false],
                    ['54 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 3 (Triangular Log Stack): Wooden logs are stacked in a triangle with 1 log in the top row, 2 in the second row, 3 in the third row, and so on. If there are 20 rows in total, how many logs are in the stack?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Total logs = 1 + 2 + 3 + … + 20 = 20 × 21 / 2 = 210 logs.',
                'options' => [
                    ['210 logs', true],
                    ['200 logs', false],
                    ['190 logs', false],
                    ['220 logs', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Predicting What Comes Next: Exploring Sequences and Progressions, Board Set-5', $questionsData);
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
