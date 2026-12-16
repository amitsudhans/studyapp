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

class Class10MathsChapter14ProbabilityBoardSet1Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 1 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 14: Probability.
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
                'name' => 'Chapter 14: Probability',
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
                'name' => '[Board S1] Which of the following cannot be the probability of an event (Ex 14.1 Q4)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Since 0 ≤ P(E) ≤ 1, −1.5 cannot be the probability of an event.',
                'options' => [
                    ['−1.5', true],
                    ['2/3', false],
                    ['15%', false],
                    ['0.7', false],
                ],
            ],
            [
                'name' => '[Board S1] For any event E, P(E) + P(not E) is always equal to:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 14.1: E and Ē are complementary events, so P(E) + P(Ē) = 1.',
                'options' => [
                    ['1', true],
                    ['0', false],
                    ['0.5', false],
                    ['2', false],
                ],
            ],
            [
                'name' => '[Board S1] The probability of an impossible event is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 14.1: An event that cannot happen has probability 0.',
                'options' => [
                    ['0', true],
                    ['1', false],
                    ['−1', false],
                    ['0.5', false],
                ],
            ],
            [
                'name' => '[Board S1] The probability of a sure (certain) event is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 14.1: A sure event always occurs, so P(E) = 1.',
                'options' => [
                    ['1', true],
                    ['0', false],
                    ['1/2', false],
                    ['2', false],
                ],
            ],
            [
                'name' => '[Board S1] The sum of the probabilities of all the elementary events of an experiment is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 14.1 Remark: The sum of probabilities of all elementary events is 1.',
                'options' => [
                    ['1', true],
                    ['0', false],
                    ['n', false],
                    ['1/n', false],
                ],
            ],
            [
                'name' => '[Board S1] If P(E) = 0.05, what is the probability of "not E" (Ex 14.1 Q5)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'P(not E) = 1 − 0.05 = 0.95.',
                'options' => [
                    ['0.95', true],
                    ['0.05', false],
                    ['0.85', false],
                    ['0.50', false],
                ],
            ],
            [
                'name' => '[Board S1] In a group of 3 students, the probability of 2 students not having the same birthday is 0.992. The probability that they have the same birthday (Ex 14.1 Q7) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 − 0.992 = 0.008.',
                'options' => [
                    ['0.008', true],
                    ['0.08', false],
                    ['0.992', false],
                    ['0.002', false],
                ],
            ],
            [
                'name' => '[Board S1] The probability of getting a head when a fair coin is tossed once (Example 1) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Favourable = 1, Total = 2 → P(H) = 1/2.',
                'options' => [
                    ['1/2', true],
                    ['1/4', false],
                    ['1', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S1] A bag contains lemon-flavoured candies only. The probability of taking out an orange-flavoured candy (Ex 14.1 Q6) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Impossible event → probability = 0.',
                'options' => [
                    ['0', true],
                    ['1', false],
                    ['1/2', false],
                    ['1/3', false],
                ],
            ],
            [
                'name' => '[Board S1] A die is thrown once. The probability of getting a number 8 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'No face is marked 8 → 0/6 = 0.',
                'options' => [
                    ['0', true],
                    ['1/6', false],
                    ['1', false],
                    ['8/6', false],
                ],
            ],
            [
                'name' => '[Board S1] A die is thrown once. The probability of getting a number less than 7 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'All 6 faces are less than 7 → 6/6 = 1.',
                'options' => [
                    ['1', true],
                    ['5/6', false],
                    ['0', false],
                    ['1/6', false],
                ],
            ],
            [
                'name' => '[Board S1] Who gave the classical (theoretical) definition of probability in 1795?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 14.1: Pierre Simon Laplace.',
                'options' => [
                    ['Pierre Simon Laplace', true],
                    ['Blaise Pascal', false],
                    ['Isaac Newton', false],
                    ['Euclid', false],
                ],
            ],
            [
                'name' => '[Board S1] How many face cards are there in a standard deck of 52 playing cards?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 kings + 4 queens + 4 jacks = 12 face cards.',
                'options' => [
                    ['12', true],
                    ['16', false],
                    ['4', false],
                    ['26', false],
                ],
            ],
            [
                'name' => '[Board S1] One card is drawn from a well-shuffled deck of 52 cards. The probability that it is an ace (Example 4) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4/52 = 1/13.',
                'options' => [
                    ['1/13', true],
                    ['1/4', false],
                    ['1/52', false],
                    ['4/13', false],
                ],
            ],
            [
                'name' => '[Board S1] In a tank containing 5 male fish and 8 female fish, the probability of selecting a male fish at random (Ex 14.1 Q11) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5 / (5 + 8) = 5/13.',
                'options' => [
                    ['5/13', true],
                    ['8/13', false],
                    ['5/8', false],
                    ['1/13', false],
                ],
            ],
            [
                'name' => '[Board S1] Which of the following experiments has equally likely outcomes (Ex 14.1 Q2)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Answering a true-false question (right/wrong) or birth of a baby (boy/girl) are equally likely.',
                'options' => [
                    ['A baby is born: boy or girl', true],
                    ['A driver attempts to start a car', false],
                    ['A player attempts to shoot a basketball', false],
                    ['Drawing from 4 red and 1 blue ball (colour outcome)', false],
                ],
            ],
            [
                'name' => '[Board S1] A bag contains 3 red balls and 5 black balls. The probability of drawing a red ball (Ex 14.1 Q8) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 / (3 + 5) = 3/8.',
                'options' => [
                    ['3/8', true],
                    ['5/8', false],
                    ['3/5', false],
                    ['1/8', false],
                ],
            ],
            [
                'name' => '[Board S1] For any event E, the probability P(E) always satisfies:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 14.1: 0 ≤ P(E) ≤ 1.',
                'options' => [
                    ['0 ≤ P(E) ≤ 1', true],
                    ['−1 ≤ P(E) ≤ 1', false],
                    ['0 < P(E) < 1', false],
                    ['1 ≤ P(E) ≤ 2', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): The probability of getting a number greater than 6 on a fair die is 0. Reason (R): No face of a standard die carries a number greater than 6, making it an impossible event.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains A.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S1] Assertion (A): In a single toss of two fair coins, the probability of getting one head and one tail is 1/3. Reason (R): The equally likely outcomes are (H, H), (H, T), (T, H), and (T, T).',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (P(one H and one T) = 2/4 = 1/2). R is true.',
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
                'name' => '[Board S1] Two players, Sangeeta and Reshma, play a tennis match. If P(Sangeeta wins) = 0.62 (Example 5), find P(Reshma wins).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'P(Reshma wins) = 1 − 0.62 = 0.38.',
                'options' => [
                    ['0.38', true],
                    ['0.48', false],
                    ['0.28', false],
                    ['0.62', false],
                ],
            ],
            [
                'name' => '[Board S1] A bag contains 1 red, 1 blue, and 1 yellow ball of the same size (Example 2). Find P(yellow) and P(not yellow).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'P(Y) = 1/3, P(not Y) = 1 − 1/3 = 2/3.',
                'options' => [
                    ['1/3 and 2/3', true],
                    ['1/2 and 1/2', false],
                    ['1/3 and 1/3', false],
                    ['2/3 and 1/3', false],
                ],
            ],
            [
                'name' => '[Board S1] A die is thrown once (Example 3). Find the probability of getting: (i) a number > 4, (ii) a number ≤ 4.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(i) {5, 6} → 2/6 = 1/3. (ii) {1, 2, 3, 4} → 4/6 = 2/3.',
                'options' => [
                    ['1/3 and 2/3', true],
                    ['1/2 and 1/2', false],
                    ['2/3 and 1/3', false],
                    ['1/6 and 5/6', false],
                ],
            ],
            [
                'name' => '[Board S1] One card is drawn from a well-shuffled deck of 52 cards (Example 4). Find the probability that it is not an ace.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '1 − 4/52 = 48/52 = 12/13.',
                'options' => [
                    ['12/13', true],
                    ['1/13', false],
                    ['3/4', false],
                    ['11/13', false],
                ],
            ],
            [
                'name' => '[Board S1] A child has a die whose 6 faces show A, B, C, D, E, A (Ex 14.1 Q19). Find P(A) and P(D).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'P(A) = 2/6 = 1/3; P(D) = 1/6.',
                'options' => [
                    ['1/3 and 1/6', true],
                    ['1/6 and 1/3', false],
                    ['1/2 and 1/6', false],
                    ['1/3 and 1/3', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S1] Savita and Hamida are friends (Example 6). Ignoring leap years, find the probability that both have: (i) different birthdays, (ii) the same birthday.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(i) 364/365. (ii) 1 − 364/365 = 1/365.',
                'options' => [
                    ['364/365 and 1/365', true],
                    ['365/366 and 1/366', false],
                    ['1/365 and 364/365', false],
                    ['363/365 and 2/365', false],
                ],
            ],
            [
                'name' => '[Board S1] A box contains 5 red, 8 white, and 4 green marbles (Ex 14.1 Q9). Find the probability that a marble drawn at random is: (i) red, (ii) white, (iii) not green.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Total = 17. (i) 5/17, (ii) 8/17, (iii) (5 + 8)/17 = 13/17.',
                'options' => [
                    ['5/17, 8/17, 13/17', true],
                    ['5/17, 8/17, 4/17', false],
                    ['5/13, 8/13, 13/17', false],
                    ['4/17, 8/17, 12/17', false],
                ],
            ],
            [
                'name' => '[Board S1] 12 defective pens are accidentally mixed with 132 good ones (Ex 14.1 Q16). Find the probability that a pen drawn at random is good.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Total = 144. P(good) = 132/144 = 11/12.',
                'options' => [
                    ['11/12', true],
                    ['1/12', false],
                    ['11/13', false],
                    ['12/13', false],
                ],
            ],
            [
                'name' => '[Board S1] A lot of 144 ball pens contains 20 defective pens (Ex 14.1 Q21). Nuri buys a pen only if it is good. Find P(she buys) and P(she does not buy).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Good = 124. P(buy) = 124/144 = 31/36. P(not buy) = 20/144 = 5/36.',
                'options' => [
                    ['31/36 and 5/36', true],
                    ['5/36 and 31/36', false],
                    ['11/12 and 1/12', false],
                    ['29/36 and 7/36', false],
                ],
            ],
            [
                'name' => '[Board S1] A die is thrown once (Ex 14.1 Q13). Find the probability of getting: (i) a prime number, (ii) a number between 2 and 6, (iii) an odd number.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(i) {2, 3, 5} → 1/2. (ii) {3, 4, 5} → 1/2. (iii) {1, 3, 5} → 1/2.',
                'options' => [
                    ['1/2, 1/2, 1/2', true],
                    ['1/2, 2/3, 1/2', false],
                    ['1/3, 1/2, 1/2', false],
                    ['1/2, 1/3, 2/3', false],
                ],
            ],
            [
                'name' => '[Board S1] Two fair coins are tossed simultaneously (Example 9). Find the probability of getting at least one head.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Outcomes: HH, HT, TH, TT. Favourable: HH, HT, TH → 3/4.',
                'options' => [
                    ['3/4', true],
                    ['1/2', false],
                    ['1/4', false],
                    ['2/3', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S1] A carton has 100 shirts: 88 good, 8 minor defects, 4 major defects (Example 12). Jimmy accepts only good shirts; Sujatha rejects only major defects. Find P(acceptable to Jimmy) and P(acceptable to Sujatha).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Jimmy: 88/100 = 0.88. Sujatha: (88 + 8)/100 = 96/100 = 0.96.',
                'options' => [
                    ['0.88 and 0.96', true],
                    ['0.88 and 0.92', false],
                    ['0.96 and 0.88', false],
                    ['0.80 and 0.96', false],
                ],
            ],
            [
                'name' => '[Board S1] A box contains 90 discs numbered 1 to 90 (Ex 14.1 Q18). Find the probability that a disc drawn at random bears: (i) a two-digit number, (ii) a perfect square, (iii) a number divisible by 5.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(i) 81/90 = 9/10. (ii) Squares 1..81 (9 discs) → 9/90 = 1/10. (iii) Multiples of 5 (18 discs) → 18/90 = 1/5.',
                'options' => [
                    ['9/10, 1/10, 1/5', true],
                    ['8/9, 1/10, 1/5', false],
                    ['9/10, 1/9, 1/5', false],
                    ['9/10, 1/10, 1/6', false],
                ],
            ],
            [
                'name' => '[Board S1] One card is drawn from a well-shuffled deck of 52 cards (Ex 14.1 Q14). Find P(king of red colour), P(face card), P(red face card), P(spade).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '2/52 = 1/26; 12/52 = 3/13; 6/52 = 3/26; 13/52 = 1/4.',
                'options' => [
                    ['1/26, 3/13, 3/26, 1/4', true],
                    ['1/13, 3/13, 3/26, 1/4', false],
                    ['1/26, 4/13, 3/26, 1/4', false],
                    ['1/26, 3/13, 1/13, 1/2', false],
                ],
            ],
            [
                'name' => '[Board S1] A die is thrown twice (Ex 14.1 Q24). Find the probability that: (i) 5 will not come up either time, (ii) 5 will come up at least once.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Total outcomes = 36. (i) Not 5 on either: 5 × 5 = 25 → 25/36. (ii) At least one 5: 1 − 25/36 = 11/36.',
                'options' => [
                    ['25/36 and 11/36', true],
                    ['24/36 and 12/36', false],
                    ['1/36 and 35/36', false],
                    ['11/36 and 25/36', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S1] Case Study 1 (Two Dice Sum, Example 13): Two fair dice (one blue, one grey) are thrown simultaneously. Find: (i) P(sum is 8), (ii) P(sum is 13), (iii) P(sum ≤ 12).',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) {(2,6),(3,5),(4,4),(5,3),(6,2)} → 5/36. (ii) 0. (iii) 1.',
                'options' => [
                    ['5/36, 0, 1', true],
                    ['1/6, 0, 1', false],
                    ['5/36, 1/36, 1', false],
                    ['4/36, 0, 1', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 2 (Piggy Bank Coins, Ex 14.1 Q10): A piggy bank has 100 fifty-paise coins, 50 ₹1 coins, 20 ₹2 coins, and 10 ₹5 coins. Find: (i) P(50p coin), (ii) P(not a ₹5 coin).',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Total = 180. (i) 100/180 = 5/9. (ii) 170/180 = 17/18.',
                'options' => [
                    ['5/9 and 17/18', true],
                    ['5/9 and 1/18', false],
                    ['1/2 and 17/18', false],
                    ['5/18 and 17/18', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 3 (Three Coin Toss Game, Ex 14.1 Q23): Hanif tosses a ₹1 coin 3 times. He wins if all tosses give the same result (HHH or TTT) and loses otherwise. Find: (i) total outcomes, (ii) P(Hanif loses).',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Total outcomes = 2³ = 8. (ii) Winning outcomes = 2 (HHH, TTT), so P(loses) = 6/8 = 3/4.',
                'options' => [
                    ['8 and 3/4', true],
                    ['8 and 1/4', false],
                    ['6 and 3/4', false],
                    ['8 and 1/2', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Probability, Board Set-1', $questionsData);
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
