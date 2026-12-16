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

class Class9MathsChapter7ProbabilityBoardSet3Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 3 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 7: The Mathematics of Maybe: Introduction to Probability.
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
                'name' => '[Board S3] If P(E) = 0.5, the event E is described as:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 7.1.2: Even chance / equally likely.',
                'options' => [
                    ['Equally likely (even chance)', true],
                    ['Impossible', false],
                    ['Certain', false],
                    ['Less likely', false],
                ],
            ],
            [
                'name' => '[Board S3] On the probability scale (Fig. 7.1), rolling a 3 on a standard die is labelled as:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Table p. 158: Less likely (probability 1/6 ≈ 0.167).',
                'options' => [
                    ['Less likely', true],
                    ['Impossible', false],
                    ['Even chance', false],
                    ['Certain', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the probability of getting a number greater than 6 on a standard 6-sided die?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Table p. 158: 0 (impossible).',
                'options' => [
                    ['0', true],
                    ['1/6', false],
                    ['1', false],
                    ['6', false],
                ],
            ],
            [
                'name' => '[Board S3] Which of the following is the formula for Theoretical Probability P(A)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 7.2.2: Number of favourable outcomes ÷ Number of possible outcomes.',
                'options' => [
                    ['Number of favourable outcomes / Number of possible outcomes', true],
                    ['Number of possible outcomes / Number of favourable outcomes', false],
                    ['Favourable outcomes × Possible outcomes', false],
                    ['Possible outcomes − Favourable outcomes', false],
                ],
            ],
            [
                'name' => '[Board S3] A visual representation used to list all possible outcomes of a multi-step experiment is a:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 7.4: Tree diagram.',
                'options' => [
                    ['Tree diagram', true],
                    ['Pie chart', false],
                    ['Bar graph', false],
                    ['Histogram', false],
                ],
            ],
            [
                'name' => '[Board S3] In a survey, 10 students are asked instead of 100. Which gives a more reliable estimate of the population?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 7.2.3: Larger representative sample (100 students).',
                'options' => [
                    ['100 students', true],
                    ['10 students', false],
                    ['Both are identical', false],
                    ['Neither', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the probability of picking a vowel from the word "PEACE"?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Vowels: E, A, E (3 out of 5 letters) ⇒ 3/5.',
                'options' => [
                    ['3/5', true],
                    ['2/5', false],
                    ['1/5', false],
                    ['4/5', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the probability of picking a consonant from the word "PEACE"?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Consonants: P, C (2 out of 5 letters) ⇒ 2/5.',
                'options' => [
                    ['2/5', true],
                    ['3/5', false],
                    ['1/5', false],
                    ['4/5', false],
                ],
            ],
            [
                'name' => '[Board S3] A fair die is rolled once. What is the probability of getting a prime number?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Prime numbers on a die: {2, 3, 5} → 3/6 = 1/2.',
                'options' => [
                    ['1/2', true],
                    ['2/3', false],
                    ['1/3', false],
                    ['1/6', false],
                ],
            ],
            [
                'name' => '[Board S3] A fair die is rolled once. What is the probability of getting a composite number?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Composite numbers on a die: {4, 6} → 2/6 = 1/3.',
                'options' => [
                    ['1/3', true],
                    ['1/2', false],
                    ['2/3', false],
                    ['1/6', false],
                ],
            ],
            [
                'name' => '[Board S3] If P(E) = 0.35, what is P(not E)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 − 0.35 = 0.65.',
                'options' => [
                    ['0.65', true],
                    ['0.35', false],
                    ['0.75', false],
                    ['−0.35', false],
                ],
            ],
            [
                'name' => '[Board S3] In a random experiment of picking a fruit from {Apple, Banana, Orange} (p. 167), the event "Picking a yellow fruit" is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 167: E = {Banana}.',
                'options' => [
                    ['{Banana}', true],
                    ['{Apple}', false],
                    ['{Orange}', false],
                    ['{Apple, Orange}', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the sample size when tossing 3 fair coins simultaneously?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2³ = 8.',
                'options' => [
                    ['8', true],
                    ['6', false],
                    ['4', false],
                    ['9', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the probability of getting all tails when 3 fair coins are tossed?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Only {TTT} out of 8 ⇒ 1/8.',
                'options' => [
                    ['1/8', true],
                    ['3/8', false],
                    ['1/4', false],
                    ['1/2', false],
                ],
            ],
            [
                'name' => '[Board S3] Which of the following is NOT a valid probability value?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Probability cannot be negative.',
                'options' => [
                    ['−0.2', true],
                    ['0', false],
                    ['0.5', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S3] In a deck of 6 cards containing 0 purple cards and 6 green cards (Fig. 7.1), P(purple card) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '0/6 = 0 (impossible).',
                'options' => [
                    ['0 (impossible)', true],
                    ['1 (certain)', false],
                    ['1/6', false],
                    ['1/2', false],
                ],
            ],
            [
                'name' => '[Board S3] In a deck of 6 cards containing 3 purple and 3 green cards (Fig. 7.1), P(purple card) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3/6 = 0.5 (even chance).',
                'options' => [
                    ['0.5 (even chance)', true],
                    ['0 (impossible)', false],
                    ['1 (certain)', false],
                    ['1/3', false],
                ],
            ],
            [
                'name' => '[Board S3] A letter is picked at random from "MATHEMATICS". What is P(M)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 Ms out of 11 letters ⇒ 2/11.',
                'options' => [
                    ['2/11', true],
                    ['1/11', false],
                    ['3/11', false],
                    ['2/9', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): Probability of an event E always satisfies 0 ≤ P(E) ≤ 1. Reason (R): The number of favourable outcomes is always between 0 and the total number of possible outcomes.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains A (Chapter Summary).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S3] Assertion (A): Experimental probability always equals theoretical probability even after just 6 tosses of a coin. Reason (R): Experimental probability is based on actual observed trials.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (with small trials, experimental and theoretical probabilities often differ). R is true (Section 7.2.3).',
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
                'name' => '[Board S3] A letter is chosen at random from "PROBABILITY". Find P(I) and P(vowel).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '11 letters: P,R,O,B,A,B,I,L,I,T,Y. Two Is ⇒ P(I) = 2/11. Vowels: O, A, I, I (4) ⇒ P(vowel) = 4/11.',
                'options' => [
                    ['2/11 and 4/11', true],
                    ['1/11 and 4/11', false],
                    ['2/11 and 3/11', false],
                    ['2/11 and 5/11', false],
                ],
            ],
            [
                'name' => '[Board S3] A bag contains 4 white, 6 black, and 5 red balls. One ball is drawn at random. Find P(black) and P(not red).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Total = 15. P(black) = 6/15 = 2/5. P(not red) = 10/15 = 2/3.',
                'options' => [
                    ['2/5 and 2/3', true],
                    ['2/5 and 1/3', false],
                    ['3/5 and 2/3', false],
                    ['1/3 and 2/5', false],
                ],
            ],
            [
                'name' => '[Board S3] A die is rolled once. Find P(multiple of 2 or 3).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Favourable: {2, 3, 4, 6} → 4/6 = 2/3.',
                'options' => [
                    ['2/3', true],
                    ['1/2', false],
                    ['5/6', false],
                    ['1/3', false],
                ],
            ],
            [
                'name' => '[Board S3] A number is chosen at random from 1 to 20. Find P(multiple of 5).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Multiples of 5: {5, 10, 15, 20} → 4/20 = 1/5.',
                'options' => [
                    ['1/5', true],
                    ['1/4', false],
                    ['1/10', false],
                    ['3/20', false],
                ],
            ],
            [
                'name' => '[Board S3] A coin is tossed 100 times and lands on tails 43 times. Find the experimental probability of getting heads.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Heads = 100 − 43 = 57 ⇒ 57/100 = 0.57.',
                'options' => [
                    ['0.57', true],
                    ['0.43', false],
                    ['0.50', false],
                    ['0.67', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S3] Two fair dice are rolled. Find the probability of getting a sum of 8.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Favourable: {(2,6),(3,5),(4,4),(5,3),(6,2)} → 5/36.',
                'options' => [
                    ['5/36', true],
                    ['1/6', false],
                    ['1/9', false],
                    ['7/36', false],
                ],
            ],
            [
                'name' => '[Board S3] Two fair dice are rolled. Find the probability of getting a sum less than 5.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Sum 2: (1,1); Sum 3: (1,2),(2,1); Sum 4: (1,3),(2,2),(3,1) → 6/36 = 1/6.',
                'options' => [
                    ['1/6', true],
                    ['1/9', false],
                    ['5/36', false],
                    ['1/4', false],
                ],
            ],
            [
                'name' => '[Board S3] Three coins are tossed. Find the probability of getting at least two heads.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Favourable: {HHT, HTH, THH, HHH} → 4/8 = 1/2.',
                'options' => [
                    ['1/2', true],
                    ['3/8', false],
                    ['5/8', false],
                    ['3/4', false],
                ],
            ],
            [
                'name' => '[Board S3] A box has 20 cards numbered 1 to 20. One card is drawn at random. Find P(perfect square).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Perfect squares: {1, 4, 9, 16} → 4/20 = 1/5.',
                'options' => [
                    ['1/5', true],
                    ['1/4', false],
                    ['3/20', false],
                    ['1/10', false],
                ],
            ],
            [
                'name' => '[Board S3] Out of 500 students, 125 walk to school, 200 take the bus, and 175 come by bicycle. Find P(bus) and P(not walking).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'P(bus) = 200/500 = 0.4. P(not walking) = 375/500 = 0.75.',
                'options' => [
                    ['0.4 and 0.75', true],
                    ['0.4 and 0.25', false],
                    ['0.35 and 0.75', false],
                    ['0.5 and 0.75', false],
                ],
            ],
            [
                'name' => '[Board S3] A fair card is drawn from a standard 52-card deck. Find P(face card: J, Q, or K) and P(red card).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Face cards = 12/52 = 3/13. Red cards = 26/52 = 1/2.',
                'options' => [
                    ['3/13 and 1/2', true],
                    ['3/13 and 1/4', false],
                    ['1/13 and 1/2', false],
                    ['4/13 and 1/2', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S3] Two fair dice are rolled simultaneously. Find: (i) P(sum is 10 or more), and (ii) P(sum is divisible by 3).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(i) Sum 10(3), 11(2), 12(1) → 6/36 = 1/6. (ii) Sums 3(2), 6(5), 9(4), 12(1) → 12/36 = 1/3.',
                'options' => [
                    ['1/6 and 1/3', true],
                    ['1/6 and 1/4', false],
                    ['1/9 and 1/3', false],
                    ['5/36 and 1/3', false],
                ],
            ],
            [
                'name' => '[Board S3] A spinner has 8 equal sectors numbered 1 to 8 (Fig. 7.7). Find: (i) P(prime number), and (ii) P(number divisible by 2 or 3).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Primes: {2,3,5,7} → 4/8 = 1/2. Divisible by 2 or 3: {2,3,4,6,8} → 5/8.',
                'options' => [
                    ['1/2 and 5/8', true],
                    ['1/2 and 3/4', false],
                    ['3/8 and 5/8', false],
                    ['1/2 and 1/2', false],
                ],
            ],
            [
                'name' => '[Board S3] A jar contains 6 red, 4 blue, and 2 yellow marbles. Two marbles are drawn WITHOUT replacement. Find P(both red) and P(first red, second yellow).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Total = 12. P(R,R) = (6/12)(5/11) = 30/132 = 5/22. P(R,Y) = (6/12)(2/11) = 12/132 = 1/11.',
                'options' => [
                    ['5/22 and 1/11', true],
                    ['1/4 and 1/12', false],
                    ['5/22 and 1/22', false],
                    ['1/3 and 1/6', false],
                ],
            ],
            [
                'name' => '[Board S3] In a survey of 200 families, the number of cars owned is: 0 cars (40), 1 car (110), 2 cars (40), 3+ cars (10). Find P(at least 1 car) and P(at most 1 car).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'At least 1 car = 160/200 = 0.8. At most 1 car = 150/200 = 0.75.',
                'options' => [
                    ['0.8 and 0.75', true],
                    ['0.2 and 0.75', false],
                    ['0.8 and 0.55', false],
                    ['0.75 and 0.8', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S3] Case Study 1 (Monthly Lucky Draw, p. 155): A school has 450 students whose names are on identical slips in a box. If Class 9 has 90 students, what is the probability that a randomly selected slip belongs to a Class 9 student?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '90/450 = 1/5 = 0.2 (20%).',
                'options' => [
                    ['1/5 (0.2 or 20%)', true],
                    ['1/4 (0.25 or 25%)', false],
                    ['1/6', false],
                    ['1/9', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 2 (Sample Space Expansion, Think and Reflect p. 167): A weather app originally uses S = {Rain, No Rain}, then expands it to S = {No Rain, Drizzle, Light Rain, Heavy Rain}. How does the sample size change?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'From n(S) = 2 to n(S) = 4, increasing by 2 to capture more detail.',
                'options' => [
                    ['From 2 to 4 (more detailed sample space)', true],
                    ['From 2 to 3', false],
                    ['Remains 2', false],
                    ['From 4 to 2', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 3 (Snakes and Ladders & Gambler’s Fallacy, Example 6): You roll a fair 6-sided die 8 times and get a 4 every single time. What is the probability of rolling a 4 on the 9th roll?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Think and Reflect p. 163: Each roll is independent, so P(4) is still 1/6 ≈ 0.167.',
                'options' => [
                    ['1/6 (≈ 0.167)', true],
                    ['0 (impossible)', false],
                    ['5/6 (much higher chance of non-4)', false],
                    ['1/54', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'The Mathematics of Maybe: Introduction to Probability, Board Set-3', $questionsData);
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
