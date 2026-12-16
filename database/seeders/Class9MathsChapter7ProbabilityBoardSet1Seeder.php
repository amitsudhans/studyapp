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

class Class9MathsChapter7ProbabilityBoardSet1Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 1 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 7: The Mathematics of Maybe: Introduction to Probability.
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
                'name' => 'Chapter 7: The Mathematics of Maybe: Introduction to Probability',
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
                'name' => '[Board S1] Probability is measured on a scale from:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 7.1.2 & Chapter Summary: 0 ≤ P(E) ≤ 1.',
                'options' => [
                    ['0 to 1', true],
                    ['−1 to 1', false],
                    ['0 to 10', false],
                    ['1 to 100', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the probability of an impossible event (End-of-Chapter Ex Q1i)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Chapter Summary: P(impossible event) = 0.',
                'options' => [
                    ['0', true],
                    ['1', false],
                    ['0.5', false],
                    ['−1', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the probability of an event that is certain to happen (End-of-Chapter Ex Q1iii)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Chapter Summary: P(certain event) = 1.',
                'options' => [
                    ['1', true],
                    ['0', false],
                    ['0.5', false],
                    ['100', false],
                ],
            ],
            [
                'name' => '[Board S1] The set of all possible outcomes of a random experiment is called the (End-of-Chapter Ex Q1ii):',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 7.2.1 & 7.3.1: Sample space (denoted by S).',
                'options' => [
                    ['Sample space', true],
                    ['Event', false],
                    ['Relative frequency', false],
                    ['Trial', false],
                ],
            ],
            [
                'name' => '[Board S1] Tossing a fair coin once has a probability of _____ for getting heads (End-of-Chapter Ex Q1iv).',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/2 = 0.5 = 50%.',
                'options' => [
                    ['1/2 (or 0.5)', true],
                    ['1/4 (or 0.25)', false],
                    ['1', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S1] When a single fair 6-sided die is rolled, what is the sample size n(S) (Ex Set 7.3 Q1)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'S = {1, 2, 3, 4, 5, 6}, so n(S) = 6.',
                'options' => [
                    ['6', true],
                    ['5', false],
                    ['12', false],
                    ['3', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the theoretical probability of rolling a 4 on a standard 6-sided die (Example 3)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/6 ≈ 0.167 or 16.7%.',
                'options' => [
                    ['1/6', true],
                    ['4/6', false],
                    ['1/4', false],
                    ['1/2', false],
                ],
            ],
            [
                'name' => '[Board S1] You roll a die 50 times and it lands on 4 exactly 8 times (Example 2). What is the experimental probability of rolling a 4?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8/50 = 0.16 or 16%.',
                'options' => [
                    ['8/50 = 0.16', true],
                    ['1/6 ≈ 0.167', false],
                    ['4/50 = 0.08', false],
                    ['8/6', false],
                ],
            ],
            [
                'name' => '[Board S1] Which ancient Indian dice game was the precursor to modern Snakes and Ladders (p. 161)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Did you know? (p. 161): Jñān-Chaupaḍ.',
                'options' => [
                    ['Jñān-Chaupaḍ', true],
                    ['Chess', false],
                    ['Ludo', false],
                    ['Carrom', false],
                ],
            ],
            [
                'name' => '[Board S1] A letter is picked at random from the word "PROBABILITY" (Example 4). What is the probability of picking the letter B?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'There are 2 Bs out of 11 letters ⇒ 2/11 ≈ 0.182.',
                'options' => [
                    ['2/11', true],
                    ['1/11', false],
                    ['2/9', false],
                    ['3/11', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the probability of getting an even number when rolling a fair 6-sided die (Ex Set 7.2 Q5)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Even numbers: {2, 4, 6} → 3/6 = 1/2.',
                'options' => [
                    ['1/2', true],
                    ['1/3', false],
                    ['2/3', false],
                    ['1/6', false],
                ],
            ],
            [
                'name' => '[Board S1] The tendency of experimental probability to get closer to theoretical probability as the number of trials increases is called:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 7.2.3 (p. 163): Law of Large Numbers.',
                'options' => [
                    ['Law of Large Numbers', true],
                    ['Gambler’s Fallacy', false],
                    ['Sample Space Rule', false],
                    ['Subjective Probability', false],
                ],
            ],
            [
                'name' => '[Board S1] Thinking that after getting heads six times in a row, tails is now "due" on the next flip of a fair coin is called:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 7.2.3 (p. 164): Gambler’s Fallacy.',
                'options' => [
                    ['Gambler’s Fallacy', true],
                    ['Law of Large Numbers', false],
                    ['Random Sampling', false],
                    ['Equal Likelihood', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the sample size when two fair coins are tossed simultaneously (p. 166)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'S = {HH, HT, TH, TT} ⇒ n(S) = 4.',
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['3', false],
                    ['8', false],
                ],
            ],
            [
                'name' => '[Board S1] A bag has 3 candies: strawberry, lemon, and mint. One is picked at random (End-of-Chapter Ex Q5). What is P(strawberry)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 favourable outcome out of 3 ⇒ 1/3.',
                'options' => [
                    ['1/3', true],
                    ['1/2', false],
                    ['2/3', false],
                    ['1/6', false],
                ],
            ],
            [
                'name' => '[Board S1] In a survey of 50 students, 15 liked football (End-of-Chapter Ex Q2). The relative frequency is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '15/50 = 3/10 = 0.3.',
                'options' => [
                    ['15/50 = 0.3', true],
                    ['15', false],
                    ['35/50 = 0.7', false],
                    ['50/15', false],
                ],
            ],
            [
                'name' => '[Board S1] An event is always a _____ of the sample space S (Section 7.3.2).',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 7.3.2: An event is a subset of a sample space.',
                'options' => [
                    ['Subset', true],
                    ['Superset', false],
                    ['Complement only', false],
                    ['Duplicate list', false],
                ],
            ],
            [
                'name' => '[Board S1] Three coins are tossed and the number of heads is recorded (End-of-Chapter Ex Q15). Which list is a valid sample space?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'You can get 0, 1, 2, or 3 heads ⇒ S = {0, 1, 2, 3}.',
                'options' => [
                    ['{0, 1, 2, 3}', true],
                    ['{1, 2, 3}', false],
                    ['{0, 1, 2}', false],
                    ['{0, 1, 2, 3, 4}', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): Rolling a 7 on a standard 6-sided die has probability 0. Reason (R): A standard 6-sided die only has faces numbered 1 through 6.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains A (p. 158).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S1] Assertion (A): After rolling three 6s in a row on a fair die, the probability of rolling a 6 on the fourth roll becomes much smaller than 1/6. Reason (R): Each roll of a fair die is an independent event with no memory of past rolls.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (that is Gambler’s Fallacy; P(6) is always 1/6). R is true (Example 6).',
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
                'name' => '[Board S1] Two coins are tossed at the same time. What is the probability of getting at least one head (End-of-Chapter Ex Q4i)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'S = {HH, HT, TH, TT}. Favourable = {HH, HT, TH} (3 outcomes) ⇒ P = 3/4.',
                'options' => [
                    ['3/4', true],
                    ['1/2', false],
                    ['1/4', false],
                    ['2/3', false],
                ],
            ],
            [
                'name' => '[Board S1] Ten identical cards numbered 1 to 10 are in a box. One card is drawn at random. Find P(even number) (End-of-Chapter Ex Q4ii).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Even numbers: {2, 4, 6, 8, 10} → 5/10 = 1/2.',
                'options' => [
                    ['1/2', true],
                    ['2/5', false],
                    ['3/5', false],
                    ['1/5', false],
                ],
            ],
            [
                'name' => '[Board S1] A die is rolled once. Find the probability of getting a number greater than 4 (End-of-Chapter Ex Q4iii).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Favourable: {5, 6} → 2/6 = 1/3.',
                'options' => [
                    ['1/3', true],
                    ['1/2', false],
                    ['2/3', false],
                    ['1/6', false],
                ],
            ],
            [
                'name' => '[Board S1] A bag contains 3 red, 2 blue, and 1 green ball. One ball is picked at random. Find P(not red) (End-of-Chapter Ex Q4iv).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Not red = 2 + 1 = 3 balls out of 6 ⇒ 3/6 = 1/2.',
                'options' => [
                    ['1/2', true],
                    ['1/3', false],
                    ['2/3', false],
                    ['1/6', false],
                ],
            ],
            [
                'name' => '[Board S1] The letters of the word "PEACE" are placed on cards. Find: (i) P(P, E, or C), and (ii) P(not E) (End-of-Chapter Ex Q8).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '5 cards: P, E, A, C, E. (i) P, E, E, C = 4/5. (ii) P, A, C = 3/5.',
                'options' => [
                    ['4/5 and 3/5', true],
                    ['3/5 and 4/5', false],
                    ['3/5 and 2/5', false],
                    ['4/5 and 2/5', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S1] A teacher selects a random sample of 30 sweets: 10 red, 8 green, 7 yellow, 5 blue (Ex Set 7.2 Q1). Find P(green) and estimate the number of yellow sweets in a bag of 600 sweets.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'P(green) = 8/30 = 4/15. Estimated yellow = (7/30) × 600 = 140.',
                'options' => [
                    ['4/15 and 140 yellow sweets', true],
                    ['4/15 and 160 yellow sweets', false],
                    ['7/30 and 140 yellow sweets', false],
                    ['1/3 and 200 yellow sweets', false],
                ],
            ],
            [
                'name' => '[Board S1] A random sample of 40 students chooses clubs: 14 Science, 11 Arts, 9 Sports, 6 Debate (Ex Set 7.2 Q2). Find P(Arts Club) and estimate how many of 800 students prefer Sports Club.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'P(Arts) = 11/40. Estimated Sports = (9/40) × 800 = 180 students.',
                'options' => [
                    ['11/40 and 180 students', true],
                    ['11/40 and 220 students', false],
                    ['9/40 and 180 students', false],
                    ['7/20 and 180 students', false],
                ],
            ],
            [
                'name' => '[Board S1] Three coins are tossed simultaneously. Find the probability of getting exactly two heads (End-of-Chapter Ex Q4v).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Sample size = 8. Favourable = {HHT, HTH, THH} (3 outcomes) ⇒ P = 3/8.',
                'options' => [
                    ['3/8', true],
                    ['1/2', false],
                    ['1/4', false],
                    ['5/8', false],
                ],
            ],
            [
                'name' => '[Board S1] A fair die is rolled 12 times and a "3" appears 3 times (Ex Set 7.2 Q6). Find the experimental probability and the theoretical probability of rolling a "3".',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Experimental = 3/12 = 1/4 = 0.25. Theoretical = 1/6 ≈ 0.167.',
                'options' => [
                    ['1/4 (experimental) and 1/6 (theoretical)', true],
                    ['1/6 (experimental) and 1/4 (theoretical)', false],
                    ['1/3 and 1/6', false],
                    ['3/6 and 1/6', false],
                ],
            ],
            [
                'name' => '[Board S1] Basket A has 1 apple and 2 oranges; Basket B has 1 banana and 1 mango (Ex Set 7.4 Q1). One fruit is picked randomly from each basket. What is the sample size and P(one apple and one banana)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Sample size = 3 × 2 = 6 pairs. Favourable = {(Apple, Banana)} (1 pair) ⇒ P = 1/6.',
                'options' => [
                    ['n(S) = 6 and P = 1/6', true],
                    ['n(S) = 5 and P = 1/5', false],
                    ['n(S) = 6 and P = 1/3', false],
                    ['n(S) = 4 and P = 1/4', false],
                ],
            ],
            [
                'name' => '[Board S1] A spinning arrow (Fig. 7.7, Ex Q9) lands equally likely on 1, 2, 3, 4, 5, 6, 7, 8. Find P(odd number) and P(multiple of 3).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Odd = {1, 3, 5, 7} → 4/8 = 1/2. Multiple of 3 = {3, 6} → 2/8 = 1/4.',
                'options' => [
                    ['1/2 and 1/4', true],
                    ['1/2 and 3/8', false],
                    ['3/8 and 1/4', false],
                    ['1/4 and 1/2', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S1] A tyre company records distances before replacement for 1000 tyres (End-of-Chapter Ex Q7): <4000 km: 20, 4001–9000 km: 210, 9001–14000 km: 325, >14000 km: 445. Find P(less than 4000 km), P(between 4000 and 14000 km), and P(more than 14000 km).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(i) 20/1000 = 0.02. (ii) (210 + 325)/1000 = 535/1000 = 0.535. (iii) 445/1000 = 0.445.',
                'options' => [
                    ['0.02, 0.535, 0.445', true],
                    ['0.02, 0.210, 0.445', false],
                    ['0.20, 0.535, 0.445', false],
                    ['0.02, 0.325, 0.445', false],
                ],
            ],
            [
                'name' => '[Board S1] A basket contains 4 red balls and 5 blue balls. One ball is drawn and laid aside, and a second ball is drawn (End-of-Chapter Ex Q10). Find P(red then blue) and P(2 blue balls).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Total = 9. (i) P(R then B) = (4/9) × (5/8) = 20/72 = 5/18. (ii) P(B then B) = (5/9) × (4/8) = 20/72 = 5/18.',
                'options' => [
                    ['5/18 and 5/18', true],
                    ['20/81 and 25/81', false],
                    ['5/18 and 4/18', false],
                    ['1/2 and 1/2', false],
                ],
            ],
            [
                'name' => '[Board S1] Two fair 6-sided dice are rolled (End-of-Chapter Ex Q12i). What is the probability that the sum is a prime number greater than 5?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Prime sums > 5 are 7 and 11. Sum 7: 6 pairs; Sum 11: 2 pairs. Total = 8/36 = 2/9.',
                'options' => [
                    ['2/9', true],
                    ['1/6', false],
                    ['1/4', false],
                    ['5/18', false],
                ],
            ],
            [
                'name' => '[Board S1] A bag contains 4 red, 3 green, and 2 blue balls. Two balls are drawn without replacement (End-of-Chapter Ex Q12ii). Find the probability that both are of different colours.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Total pairs = 9×8 = 72. Same colour = 4×3 + 3×2 + 2×1 = 12 + 6 + 2 = 20. Different colours = 72 − 20 = 52 ⇒ 52/72 = 13/18.',
                'options' => [
                    ['13/18', true],
                    ['5/18', false],
                    ['2/3', false],
                    ['7/9', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S1] Case Study 1 (Favourite Fruit Survey, Example 5): In a class sample of 50 students: 20 like mango, 15 like apples, 10 like bananas, and 5 like grapes. Estimate how many students out of a school of 1500 are likely to prefer mangoes.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'P(mango) = 20/50 = 0.4 = 40%. Expected mangoes = 40% of 1500 = 600.',
                'options' => [
                    ['600 students', true],
                    ['450 students', false],
                    ['300 students', false],
                    ['750 students', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 2 (Dropping a Dye on a Rectangle, Fig. 7.8 Ex Q16): A dye drop lands at random on a 3 m × 2 m rectangular sheet containing a circle of diameter 1 m. What is the probability it lands inside the circle?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Circle radius = 0.5 m ⇒ Area = π(0.5)² = π/4 m². Rectangle area = 3 × 2 = 6 m². P = (π/4) / 6 = π/24.',
                'options' => [
                    ['π / 24', true],
                    ['π / 6', false],
                    ['π / 12', false],
                    ['π / 4', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 3 (Multiple-Choice Guessing, End-of-Chapter Ex Q12v): A student guesses all 3 questions of an MCQ test where each question has 4 options (1 correct). What is the probability of getting exactly 2 correct?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Total outcomes = 4³ = 64. Choose which 2 questions are correct (3 ways) and the wrong option for the other (3 ways) = 9 favourable outcomes ⇒ P = 9/64.',
                'options' => [
                    ['9/64', true],
                    ['3/64', false],
                    ['27/64', false],
                    ['1/4', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'The Mathematics of Maybe: Introduction to Probability, Board Set-1', $questionsData);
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
