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

class Class9MathsChapter7ProbabilityBoardSet2Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 2 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 7: The Mathematics of Maybe: Introduction to Probability.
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
                'name' => '[Board S2] Predicting rainfall based on personal interpretation of weather ("it is sunny so it will not rain") is an example of (p. 155):',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 7.1: Subjective probability.',
                'options' => [
                    ['Subjective probability', true],
                    ['Theoretical probability', false],
                    ['Sample space', false],
                    ['Law of Large Numbers', false],
                ],
            ],
            [
                'name' => '[Board S2] On the probability scale (Ex Set 7.1 Q1i), how would you label "The next Monday will come after Sunday"?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Monday always follows Sunday ⇒ Certain (probability 1).',
                'options' => [
                    ['Certain (1)', true],
                    ['Impossible (0)', false],
                    ['Even chance (0.5)', false],
                    ['Less likely', false],
                ],
            ],
            [
                'name' => '[Board S2] On the probability scale (Ex Set 7.1 Q1ii), how would you label "It will snow in Mumbai in July"?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Mumbai has a tropical monsoon climate in July ⇒ Impossible (0).',
                'options' => [
                    ['Impossible (0)', true],
                    ['Certain (1)', false],
                    ['More likely', false],
                    ['Even chance (0.5)', false],
                ],
            ],
            [
                'name' => '[Board S2] In a standard deck of 52 cards, how many cards have numbers from 2 to 10 (p. 159)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '9 numbers × 4 suits = 36 cards (More likely).',
                'options' => [
                    ['36', true],
                    ['40', false],
                    ['32', false],
                    ['26', false],
                ],
            ],
            [
                'name' => '[Board S2] If the probability of winning a hockey match is 0.75, it is (Section 7.1.2):',
                'description' => $secA,
                'marks' => 1,
                'solution' => '0.75 = 75% > 50% ⇒ more likely than not.',
                'options' => [
                    ['More likely (75% chance)', true],
                    ['Even chance (50% chance)', false],
                    ['Less likely', false],
                    ['Certain (100% chance)', false],
                ],
            ],
            [
                'name' => '[Board S2] Choosing a red sweet from a bag containing only red sweets is (p. 159):',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'All sweets are red ⇒ Certain (probability 1).',
                'options' => [
                    ['Certain (1)', true],
                    ['Impossible (0)', false],
                    ['Even chance (0.5)', false],
                    ['Less likely', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the formula for Experimental Probability (Section 7.2.1)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Number of times the event occurred ÷ Total number of trials.',
                'options' => [
                    ['Number of times the event occurred / Total number of trials', true],
                    ['Total number of trials / Number of times the event occurred', false],
                    ['Number of possible outcomes / Number of favourable outcomes', false],
                    ['Total trials × Frequency', false],
                ],
            ],
            [
                'name' => '[Board S2] What is another name for experimental probability based on observed data (p. 160)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 7.2.1: Relative frequency.',
                'options' => [
                    ['Relative frequency', true],
                    ['Sample size', false],
                    ['Subjective estimate', false],
                    ['Tree diagram', false],
                ],
            ],
            [
                'name' => '[Board S2] Which of the following experiments has EQUALLY LIKELY outcomes (End-of-Chapter Ex Q3)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Tossing a fair coin once (and rolling a fair die, or boy/girl).',
                'options' => [
                    ['Tossing a fair coin once', true],
                    ['A driver attempts to start a car', false],
                    ['Picking from 3 red and 7 blue marbles', false],
                    ['Snowing in Mumbai in July', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the sample size for the match outcome space S = {Win, Lose, Draw} (p. 166)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'n(S) = 3.',
                'options' => [
                    ['3', true],
                    ['2', false],
                    ['1', false],
                    ['6', false],
                ],
            ],
            [
                'name' => '[Board S2] For tossing two coins, the event "At least one coin shows Head" is (p. 167):',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'E = {HH, HT, TH}.',
                'options' => [
                    ['{HH, HT, TH}', true],
                    ['{HT, TH}', false],
                    ['{HH}', false],
                    ['{HH, HT, TH, TT}', false],
                ],
            ],
            [
                'name' => '[Board S2] In a village fair (Ex Set 7.3 Q3), there are 3 snacks (Samosa, Pakora, Bhaji) and 2 drinks (Chai, Lassi). How many snack-drink combinations are in S?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 × 2 = 6 combinations.',
                'options' => [
                    ['6', true],
                    ['5', false],
                    ['3', false],
                    ['9', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the sample size when choosing a random integer between −5 and +5 inclusive (Ex Set 7.3 Q2ii)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '{−5, −4, −3, −2, −1, 0, 1, 2, 3, 4, 5} → 11 integers (or 9 strictly between).',
                'options' => [
                    ['11 (inclusive) / 9 (strictly between)', true],
                    ['10', false],
                    ['5', false],
                    ['6', false],
                ],
            ],
            [
                'name' => '[Board S2] In a tree diagram for tossing a fair coin twice (Fig. 7.6), what is the probability of outcome HH?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(1/2) × (1/2) = 1/4 = 0.25.',
                'options' => [
                    ['1/4 (0.25)', true],
                    ['1/2 (0.5)', false],
                    ['3/4 (0.75)', false],
                    ['1/8 (0.125)', false],
                ],
            ],
            [
                'name' => '[Board S2] When tossing a coin and rolling a die together (Ex Set 7.3 Q2i), what is the sample size n(S)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 × 6 = 12 outcomes.',
                'options' => [
                    ['12', true],
                    ['8', false],
                    ['6', false],
                    ['36', false],
                ],
            ],
            [
                'name' => '[Board S2] What does "unbiased" mean for a coin (p. 164)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Symmetrical, with no reason to land on one side more often than the other.',
                'options' => [
                    ['Symmetrical and equally likely to show heads or tails', true],
                    ['Always lands on heads', false],
                    ['Always alternates H, T, H, T', false],
                    ['Made of plastic', false],
                ],
            ],
            [
                'name' => '[Board S2] On the spinning arrow (Fig. 7.7, Ex Q9), numbers 1 to 8 are equally likely. What is P(a number less than 9)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'All 8 numbers are less than 9 ⇒ 8/8 = 1 (certain event).',
                'options' => [
                    ['1', true],
                    ['7/8', false],
                    ['0', false],
                    ['1/8', false],
                ],
            ],
            [
                'name' => '[Board S2] Which of the following CANNOT be the probability of an event?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Probability must lie in [0, 1]. 1.2 > 1 is impossible.',
                'options' => [
                    ['1.2', true],
                    ['0', false],
                    ['0.75', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): Collecting evidence from a large, representative sample gives a more reliable probability estimate than a very small sample. Reason (R): As sample size increases, experimental results better reflect the whole population.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains A (Section 7.2.3).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S2] Assertion (A): A sample space is allowed to list the same outcome twice if it is more likely to happen. Reason (R): Every outcome in a sample space must be listed exactly once.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (no outcome should be listed more than once). R is true (Section 7.3.1).',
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
                'name' => '[Board S2] Calculate the probability of getting one head and one tail when a fair coin is tossed twice (Think and Reflect p. 169).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Favourable: {HT, TH} out of {HH, HT, TH, TT} ⇒ 2/4 = 1/2 = 0.5.',
                'options' => [
                    ['1/2 (0.5)', true],
                    ['1/4 (0.25)', false],
                    ['3/4 (0.75)', false],
                    ['1/3', false],
                ],
            ],
            [
                'name' => '[Board S2] A child has 2 shirts (red, blue) and 3 pants (jeans, khakis, shorts) (End-of-Chapter Ex Q6). How many outfits are possible?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2 × 3 = 6 combinations.',
                'options' => [
                    ['6 outfits', true],
                    ['5 outfits', false],
                    ['8 outfits', false],
                    ['9 outfits', false],
                ],
            ],
            [
                'name' => '[Board S2] A box contains 5 green and 7 red balls. One ball is drawn at random. Find P(green).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '5 / (5 + 7) = 5/12.',
                'options' => [
                    ['5/12', true],
                    ['7/12', false],
                    ['5/7', false],
                    ['1/2', false],
                ],
            ],
            [
                'name' => '[Board S2] On the spinning arrow (Fig. 7.7, Ex Q9), find P(8) and P(number greater than 2).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'P(8) = 1/8. Numbers > 2: {3, 4, 5, 6, 7, 8} → 6/8 = 3/4.',
                'options' => [
                    ['1/8 and 3/4', true],
                    ['1/8 and 1/2', false],
                    ['1/4 and 3/4', false],
                    ['1/8 and 5/8', false],
                ],
            ],
            [
                'name' => '[Board S2] A coin is tossed and a card is drawn from 6 cards numbered 1 to 6 (End-of-Chapter Ex Q14). What is the sample size n(S)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2 × 6 = 12 outcomes: {H1..H6, T1..T6}.',
                'options' => [
                    ['12', true],
                    ['8', false],
                    ['6', false],
                    ['36', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S2] Three coins are tossed (End-of-Chapter Ex Q12iii). What is the probability that the first coin shows heads AND exactly two heads occur in total?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Total outcomes = 8. Favourable = {HHT, HTH} (2 outcomes) ⇒ 2/8 = 1/4.',
                'options' => [
                    ['1/4', true],
                    ['3/8', false],
                    ['1/2', false],
                    ['1/8', false],
                ],
            ],
            [
                'name' => '[Board S2] A four-digit number is formed using digits 1, 2, 3, 4 with no repetition (End-of-Chapter Ex Q12iv). What is the probability that the number is even?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Last digit can be 1, 2, 3, or 4 (equally likely). Even last digits are 2 and 4 ⇒ 2/4 = 1/2.',
                'options' => [
                    ['1/2', true],
                    ['1/4', false],
                    ['1/3', false],
                    ['3/4', false],
                ],
            ],
            [
                'name' => '[Board S2] A box has 4 balls numbered 1 to 4 (End-of-Chapter Ex Q13). Find the sample sizes when two balls are drawn: (i) with replacement, and (ii) without replacement.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(i) With replacement: 4 × 4 = 16. (ii) Without replacement: 4 × 3 = 12.',
                'options' => [
                    ['16 (with replacement) and 12 (without replacement)', true],
                    ['12 and 16', false],
                    ['16 and 8', false],
                    ['8 and 6', false],
                ],
            ],
            [
                'name' => '[Board S2] In a village fair (Ex Set 7.3 Q3), there are 3 snacks (Samosa, Pakora, Bhaji) and 2 drinks (Chai, Lassi). What is P(selecting Samosa as a snack)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Favourable = {(Samosa, Chai), (Samosa, Lassi)} = 2 out of 6 ⇒ 2/6 = 1/3.',
                'options' => [
                    ['1/3', true],
                    ['1/6', false],
                    ['1/2', false],
                    ['2/5', false],
                ],
            ],
            [
                'name' => '[Board S2] When tossing a coin 20 times, you get 12 heads and 8 tails (Ex Set 7.2 Q3). Find the experimental probability of heads and the theoretical probability of tails on the next toss.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Experimental P(H) = 12/20 = 0.6. Theoretical P(T) on the next toss = 1/2 = 0.5.',
                'options' => [
                    ['0.6 (experimental H) and 0.5 (theoretical T)', true],
                    ['0.6 and 0.4', false],
                    ['0.5 and 0.5', false],
                    ['0.4 and 0.6', false],
                ],
            ],
            [
                'name' => '[Board S2] A bag contains 3 red marbles and 7 blue marbles. One marble is chosen at random. Find P(red) and P(blue).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'P(red) = 3/10 = 0.3; P(blue) = 7/10 = 0.7.',
                'options' => [
                    ['3/10 and 7/10', true],
                    ['1/2 and 1/2', false],
                    ['3/7 and 4/7', false],
                    ['3/10 and 1/2', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S2] A box contains 3 red pens, 4 black pens, and 2 green pens (Ex Set 7.4 Q2). You pick a pen, put it back, and your friend does the same. What is the probability that both pick pens of the SAME colour?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Total = 9. P(same) = (3/9)² + (4/9)² + (2/9)² = (9 + 16 + 4)/81 = 29/81.',
                'options' => [
                    ['29/81', true],
                    ['20/72', false],
                    ['1/3', false],
                    ['52/81', false],
                ],
            ],
            [
                'name' => '[Board S2] When two fair 6-sided dice are thrown, which pair of events has probability 0 and probability 1 respectively (End-of-Chapter Ex Q11)?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Minimum sum is 2 and maximum sum is 12. So "sum equals 13" has probability 0, and "sum is between 2 and 12 inclusive" has probability 1.',
                'options' => [
                    ['P(sum = 13) = 0 and P(2 ≤ sum ≤ 12) = 1', true],
                    ['P(sum = 7) = 0 and P(sum = 12) = 1', false],
                    ['P(sum = 2) = 0 and P(sum = 6) = 1', false],
                    ['P(sum = 12) = 0 and P(sum = 1) = 1', false],
                ],
            ],
            [
                'name' => '[Board S2] In a single roll of two fair 6-sided dice, find the probability of getting a doublet (both dice showing the same number) and the probability of getting a sum of 7.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Doublets: {(1,1),(2,2),(3,3),(4,4),(5,5),(6,6)} = 6/36 = 1/6. Sum 7: {(1,6),(2,5),(3,4),(4,3),(5,2),(6,1)} = 6/36 = 1/6.',
                'options' => [
                    ['1/6 and 1/6', true],
                    ['1/6 and 1/9', false],
                    ['1/12 and 1/6', false],
                    ['1/3 and 1/6', false],
                ],
            ],
            [
                'name' => '[Board S2] A bag contains 4 red, 3 green, and 2 blue balls. Two balls are drawn WITH replacement. Find P(both same colour) and P(both different colours).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'P(same) = (4² + 3² + 2²)/9² = (16 + 9 + 4)/81 = 29/81. P(different) = 1 − 29/81 = 52/81.',
                'options' => [
                    ['29/81 and 52/81', true],
                    ['20/72 and 52/72', false],
                    ['1/3 and 2/3', false],
                    ['29/72 and 43/72', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S2] Case Study 1 (Paper Cup Toss Experiment, Ex Set 7.2 Q4 Fig. 7.5): A student tosses a paper cup 100 times: it lands on its bottom 12 times, on its top 8 times, and on its side 80 times. What are the experimental probabilities of all three outcomes?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Bottom = 12/100 = 0.12; Top = 8/100 = 0.08; Side = 80/100 = 0.80 (sum = 1.00).',
                'options' => [
                    ['0.12, 0.08, and 0.80', true],
                    ['1/3, 1/3, and 1/3', false],
                    ['0.12, 0.80, and 0.08', false],
                    ['0.20, 0.10, and 0.70', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 2 (Cricket Coin Toss Fairness, Think and Reflect p. 156): Why is tossing a fair coin considered a fair way to decide which team bats first?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Both heads and tails are equally likely (each has probability 1/2), and neither team can predict or influence the outcome.',
                'options' => [
                    ['Both outcomes are equally likely (probability 1/2) and unpredictable', true],
                    ['Heads always appears more often than tails', false],
                    ['The coin remembers who won last time', false],
                    ['One team always gets to choose first', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 3 (Standard Deck of 52 Cards): One card is drawn at random from a well-shuffled deck of 52 playing cards. Find P(drawing a card numbered 2 to 10) (p. 159).',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'There are 36 cards numbered 2 to 10 ⇒ 36/52 = 9/13.',
                'options' => [
                    ['36/52 = 9/13', true],
                    ['40/52 = 10/13', false],
                    ['9/52', false],
                    ['26/52 = 1/2', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'The Mathematics of Maybe: Introduction to Probability, Board Set-2', $questionsData);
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
