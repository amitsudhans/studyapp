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

class Class10MathsChapter5ArithmeticProgressionsBoardSet5Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 5 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 5: Arithmetic Progressions.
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
            ['name' => 'Class 10', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(
            ['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]
        );
        $chapter = Chapter::firstOrCreate(
            [
                'name' => 'Chapter 5: Arithmetic Progressions',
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
                'name' => '[Board S5] For the AP −10, −6, −2, 2, ..., the common difference d is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'd = −6 − (−10) = 4.',
                'options' => [
                    ['4', true],
                    ['−4', false],
                    ['6', false],
                    ['−16', false],
                ],
            ],
            [
                'name' => '[Board S5] The 25th term of the AP 7, 13, 19, ... is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a₂₅ = 7 + 24(6) = 7 + 144 = 151.',
                'options' => [
                    ['151', true],
                    ['157', false],
                    ['145', false],
                    ['149', false],
                ],
            ],
            [
                'name' => '[Board S5] If the 1st term of an AP is 10 and the common difference is 10, the 5th term is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a₅ = 10 + 4(10) = 50.',
                'options' => [
                    ['50', true],
                    ['40', false],
                    ['60', false],
                    ['45', false],
                ],
            ],
            [
                'name' => '[Board S5] The next term of the AP √7, √28, √63, ... is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'AP is √7, 2√7, 3√7, ... → next term is 4√7 = √112.',
                'options' => [
                    ['√112', true],
                    ['√98', false],
                    ['√126', false],
                    ['√91', false],
                ],
            ],
            [
                'name' => '[Board S5] Which term of the AP 9, 13, 17, 21, ... is 81?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '81 = 9 + (n − 1)(4) → 72 = 4(n − 1) → n − 1 = 18 → n = 19.',
                'options' => [
                    ['19th term', true],
                    ['18th term', false],
                    ['20th term', false],
                    ['17th term', false],
                ],
            ],
            [
                'name' => '[Board S5] If the nth term of an AP is 4n − 1, then its first term and common difference are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a₁ = 4(1) − 1 = 3, a₂ = 7 → d = 4.',
                'options' => [
                    ['a = 3, d = 4', true],
                    ['a = 4, d = 3', false],
                    ['a = −1, d = 4', false],
                    ['a = 3, d = −1', false],
                ],
            ],
            [
                'name' => '[Board S5] If k − 1, k + 3, and 3k − 1 are in AP, then the value of k is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2(k + 3) = (k − 1) + (3k − 1) → 2k + 6 = 4k − 2 → 2k = 8 → k = 4.',
                'options' => [
                    ['4', true],
                    ['3', false],
                    ['5', false],
                    ['6', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the sum of the first 25 odd natural numbers?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Sum of first n odd natural numbers = n² = 25² = 625.',
                'options' => [
                    ['625', true],
                    ['600', false],
                    ['650', false],
                    ['576', false],
                ],
            ],
            [
                'name' => '[Board S5] The sum of the first 10 terms of the AP 5, 10, 15, ... is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'S₁₀ = 5(5 + 50) = 5 × 55 = 275.',
                'options' => [
                    ['275', true],
                    ['250', false],
                    ['300', false],
                    ['265', false],
                ],
            ],
            [
                'name' => '[Board S5] The sum of the first 20 terms of the AP 1, 4, 7, 10, ... is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'S₂₀ = 10[2 + 19(3)] = 10(59) = 590.',
                'options' => [
                    ['590', true],
                    ['600', false],
                    ['580', false],
                    ['610', false],
                ],
            ],
            [
                'name' => '[Board S5] How many two-digit numbers are divisible by 7?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'AP: 14, 21, ..., 98. 98 = 14 + (n − 1)(7) → 84 = 7(n − 1) → n − 1 = 12 → n = 13.',
                'options' => [
                    ['13', true],
                    ['12', false],
                    ['14', false],
                    ['15', false],
                ],
            ],
            [
                'name' => '[Board S5] If a₂₀ − a₁₅ = 35 for an AP, then its common difference d is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5d = 35 → d = 7.',
                'options' => [
                    ['7', true],
                    ['5', false],
                    ['−7', false],
                    ['6', false],
                ],
            ],
            [
                'name' => '[Board S5] The 8th term from the end of the AP 7, 10, 13, ..., 184 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'l = 184, d = 3. 8th term from end = 184 − 7(3) = 184 − 21 = 163.',
                'options' => [
                    ['163', true],
                    ['160', false],
                    ['166', false],
                    ['157', false],
                ],
            ],
            [
                'name' => '[Board S5] In an AP, if a = −7.2, d = 3.6, and aₙ = 7.2, then n is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '7.2 = −7.2 + (n − 1)(3.6) → 14.4 = 3.6(n − 1) → n − 1 = 4 → n = 5.',
                'options' => [
                    ['5', true],
                    ['4', false],
                    ['6', false],
                    ['3', false],
                ],
            ],
            [
                'name' => '[Board S5] If the sum of the first n even natural numbers is 240, then n is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'n(n + 1) = 240 = 15 × 16 → n = 15.',
                'options' => [
                    ['15', true],
                    ['14', false],
                    ['16', false],
                    ['12', false],
                ],
            ],
            [
                'name' => '[Board S5] The sum of the first 100 natural numbers minus the sum of the first 50 natural numbers is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5050 − 1275 = 3775.',
                'options' => [
                    ['3775', true],
                    ['3750', false],
                    ['3800', false],
                    ['3725', false],
                ],
            ],
            [
                'name' => '[Board S5] In the AP ___, 26, ___, 38, the missing first term is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2d = 38 − 26 = 12 → d = 6 → a₁ = 26 − 6 = 20.',
                'options' => [
                    ['20', true],
                    ['18', false],
                    ['22', false],
                    ['14', false],
                ],
            ],
            [
                'name' => '[Board S5] If aₙ = 3n + 7, what is the value of a₁₀ − a₅?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'd = 3, so a₁₀ − a₅ = 5d = 15.',
                'options' => [
                    ['15', true],
                    ['10', false],
                    ['18', false],
                    ['12', false],
                ],
            ],
            [
                'name' => '[Board S5] Assertion (A): The sum of the first 20 positive integers is 210. Reason (R): The sum of the first n positive integers is n(n + 1)/2.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and 20 × 21 / 2 = 210.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S5] Assertion (A): For an AP, the common difference d must always be a positive number. Reason (R): The sequence 10, 7, 4, 1, ... is an AP with common difference d = −3.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (d can be positive, negative, or zero). R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'preserve_order' => true,
            ],

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S5] Find the number of terms in the AP 4, 10, 16, ..., 160.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '160 = 4 + (n − 1)(6) → 156 = 6(n − 1) → n − 1 = 26 → n = 27.',
                'options' => [
                    ['27', true],
                    ['26', false],
                    ['28', false],
                    ['25', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the sum of the first 18 terms of the AP 12, 9, 6, ...',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'a = 12, d = −3. S₁₈ = 9[24 + 17(−3)] = 9(24 − 51) = 9(−27) = −243.',
                'options' => [
                    ['−243', true],
                    ['−234', false],
                    ['−252', false],
                    ['243', false],
                ],
            ],
            [
                'name' => '[Board S5] Which term of the AP 100, 96, 92, ... is 0?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '0 = 100 + (n − 1)(−4) → 4(n − 1) = 100 → n − 1 = 25 → n = 26.',
                'options' => [
                    ['26th term', true],
                    ['25th term', false],
                    ['27th term', false],
                    ['24th term', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the sum of the first 30 positive integers divisible by 5.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'AP: 5, 10, ..., 150. S₃₀ = 15(5 + 150) = 15 × 155 = 2325.',
                'options' => [
                    ['2325', true],
                    ['2300', false],
                    ['2350', false],
                    ['2275', false],
                ],
            ],
            [
                'name' => '[Board S5] If the 5th term of an AP is 22 and the 9th term is 38, find its first term a.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '4d = 38 − 22 = 16 → d = 4. a = 22 − 4(4) = 6.',
                'options' => [
                    ['6', true],
                    ['4', false],
                    ['8', false],
                    ['2', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S5] How many terms of the AP 27, 24, 21, ... must be taken so that their sum is 105?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '105 = (n/2)[54 − 3(n − 1)] → 210 = n(57 − 3n) → n² − 19n + 70 = 0 → (n − 5)(n − 14) = 0 → n = 5 or 14.',
                'options' => [
                    ['5 or 14', true],
                    ['5 only', false],
                    ['14 only', false],
                    ['6 or 13', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the sum of all integers from 100 to 300 (inclusive) that are divisible by 9.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Smallest: 108 (9×12). Largest: 297 (9×33). n = 33 − 12 + 1 = 22. S₂₂ = 11(108 + 297) = 11 × 405 = 4455.',
                'options' => [
                    ['4455', true],
                    ['4400', false],
                    ['4500', false],
                    ['4355', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the AP whose 4th term is 13 and 10th term is 31.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '6d = 31 − 13 = 18 → d = 3. a = 13 − 3(3) = 4. AP is 4, 7, 10, 13, ...',
                'options' => [
                    ['4, 7, 10, 13, ...', true],
                    ['4, 8, 12, 16, ...', false],
                    ['3, 6, 9, 12, ...', false],
                    ['1, 4, 7, 10, ...', false],
                ],
            ],
            [
                'name' => '[Board S5] If the sum of the first 12 terms of an AP is 312 and the common difference is 4, find the first term and the 15th term.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '312 = 6[2a + 11(4)] → 52 = 2a + 44 → 2a = 8 → a = 4. a₁₅ = 4 + 14(4) = 60.',
                'options' => [
                    ['a = 4, a₁₅ = 60', true],
                    ['a = 4, a₁₅ = 56', false],
                    ['a = 6, a₁₅ = 62', false],
                    ['a = 2, a₁₅ = 58', false],
                ],
            ],
            [
                'name' => '[Board S5] For what value of n are the nth terms of the two APs 15, 19, 23, ... and 45, 43, 41, ... equal?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '15 + 4(n − 1) = 45 − 2(n − 1) → 6(n − 1) = 30 → n − 1 = 5 → n = 6.',
                'options' => [
                    ['6', true],
                    ['5', false],
                    ['7', false],
                    ['8', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the sum of the first 25 terms of an AP in which the 3rd term is 7 and the 7th term is 2 more than thrice its 3rd term.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'a₃ = 7, a₇ = 3(7) + 2 = 23 → 4d = 16 → d = 4, a = 7 − 8 = −1. S₂₅ = (25/2)[−2 + 24(4)] = (25/2)(94) = 25 × 47 = 1175.',
                'options' => [
                    ['1175', true],
                    ['1150', false],
                    ['1200', false],
                    ['1125', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S5] The angles of a triangle are in AP. The greatest angle is twice the least. Find all three angles of the triangle.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Angles: a − d, a, a + d. Sum = 3a = 180° → a = 60°. Given 60° + d = 2(60° − d) → 3d = 60° → d = 20°. Angles: 40°, 60°, 80°.',
                'options' => [
                    ['40°, 60°, 80°', true],
                    ['30°, 60°, 90°', false],
                    ['45°, 60°, 75°', false],
                    ['50°, 60°, 70°', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the sum of all three-digit natural numbers which are multiples of 11.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Smallest: 110 (11×10). Largest: 990 (11×90). n = 90 − 10 + 1 = 81. S₈₁ = (81/2)(110 + 990) = 81 × 550 = 44,550.',
                'options' => [
                    ['44,550', true],
                    ['44,000', false],
                    ['45,100', false],
                    ['43,450', false],
                ],
            ],
            [
                'name' => '[Board S5] If the sum of the first p terms of an AP is q and the sum of the first q terms is p (p ≠ q), find the sum of the first (p + q) terms.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Solving Sₚ = q and S_q = p yields 2a + (p + q − 1)d = −2. Therefore Sₚ₊_q = ((p + q)/2)[2a + (p + q − 1)d] = −(p + q).',
                'options' => [
                    ['−(p + q)', true],
                    ['p + q', false],
                    ['0', false],
                    ['pq', false],
                ],
            ],
            [
                'name' => '[Board S5] A thief runs with a uniform speed of 100 m/min. After 1 minute, a policeman runs after him to catch him. He runs 100 m/min in the first minute and increases his speed by 10 m/min every succeeding minute. After how many minutes will the policeman catch the thief?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Let the policeman catch him in n minutes. Thief distance = 100(n + 1). Policeman distance = (n/2)[200 + 10(n − 1)] = n(95 + 5n). Equating: 5n² + 95n = 100n + 100 → 5n² − 5n − 100 = 0 → n² − n − 20 = 0 → (n − 5)(n + 4) = 0 → n = 5 minutes.',
                'options' => [
                    ['5 minutes', true],
                    ['4 minutes', false],
                    ['6 minutes', false],
                    ['7 minutes', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S5] Case Study 1 (Library Books): A school library had 450 books in Year 1 and adds 35 new books every year. Find: (i) books in the library in Year 8, (ii) total new books added during Years 2 to 8.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'a = 450, d = 35. (i) a₈ = 450 + 7(35) = 450 + 245 = 695 books. (ii) New books added over 7 years = 7 × 35 = 245 books.',
                'options' => [
                    ['(i) 695 books, (ii) 245 books', true],
                    ['(i) 730 books, (ii) 280 books', false],
                    ['(i) 695 books, (ii) 280 books', false],
                    ['(i) 660 books, (ii) 210 books', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 2 (Savings Plan): Anita deposits ₹2000 in Month 1 and increases her monthly deposit by ₹250 each subsequent month for 12 months. Find: (i) her deposit in Month 12, (ii) total amount deposited over the year.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'a = 2000, d = 250, n = 12. (i) a₁₂ = 2000 + 11(250) = ₹4750. (ii) S₁₂ = 6(2000 + 4750) = 6 × 6750 = ₹40,500.',
                'options' => [
                    ['(i) ₹4750, (ii) ₹40,500', true],
                    ['(i) ₹5000, (ii) ₹42,000', false],
                    ['(i) ₹4750, (ii) ₹39,500', false],
                    ['(i) ₹4500, (ii) ₹39,000', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 3 (Fitness Running): Rohan runs 1.5 km on Day 1 and increases his daily run by 0.5 km every day for 14 days. Find: (i) distance run on Day 14, (ii) total distance run in 14 days.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'a = 1.5, d = 0.5, n = 14. (i) a₁₄ = 1.5 + 13(0.5) = 8 km. (ii) S₁₄ = 7(1.5 + 8) = 7 × 9.5 = 66.5 km.',
                'options' => [
                    ['(i) 8 km, (ii) 66.5 km', true],
                    ['(i) 8.5 km, (ii) 70 km', false],
                    ['(i) 8 km, (ii) 63 km', false],
                    ['(i) 7.5 km, (ii) 63 km', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Arithmetic Progressions, Board Set-5', $questionsData);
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
