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

class Class10MathsChapter14ProbabilityBoardSet3Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 3 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 14: Probability.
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
                'name' => '[Board S3] If P(E) = 0.27, what is the probability of "not E"?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'P(not E) = 1 − 0.27 = 0.73.',
                'options' => [
                    ['0.73', true],
                    ['0.27', false],
                    ['0.63', false],
                    ['1.27', false],
                ],
            ],
            [
                'name' => '[Board S3] A fair die is rolled once. The probability of getting a composite number is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Composite numbers on a die: {4, 6} → 2/6 = 1/3.',
                'options' => [
                    ['1/3', true],
                    ['1/6', false],
                    ['1/2', false],
                    ['2/3', false],
                ],
            ],
            [
                'name' => '[Board S3] One card is drawn at random from a deck of 52 cards. The probability of getting a black queen is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 black queens (spades & clubs) → 2/52 = 1/26.',
                'options' => [
                    ['1/26', true],
                    ['1/13', false],
                    ['1/52', false],
                    ['3/26', false],
                ],
            ],
            [
                'name' => '[Board S3] A bag contains 6 green marbles and 9 yellow marbles. One marble is drawn at random. The probability that it is yellow is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '9 / 15 = 3/5.',
                'options' => [
                    ['3/5', true],
                    ['2/5', false],
                    ['1/3', false],
                    ['2/3', false],
                ],
            ],
            [
                'name' => '[Board S3] Two unbiased coins are tossed simultaneously. What is the probability of getting exactly one tail?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Favourable: {HT, TH} out of 4 → 2/4 = 1/2.',
                'options' => [
                    ['1/2', true],
                    ['1/4', false],
                    ['3/4', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S3] A number is chosen at random from 1 to 25. The probability that it is a multiple of 5 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '{5, 10, 15, 20, 25} → 5/25 = 1/5.',
                'options' => [
                    ['1/5', true],
                    ['4/25', false],
                    ['6/25', false],
                    ['1/4', false],
                ],
            ],
            [
                'name' => '[Board S3] In a non-leap year, what is the probability that two friends, Rohan and Kabir, share the same birthday?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/365.',
                'options' => [
                    ['1/365', true],
                    ['364/365', false],
                    ['2/365', false],
                    ['1/366', false],
                ],
            ],
            [
                'name' => '[Board S3] A letter is chosen at random from the word PROBABILITY. What is the probability that it is a vowel?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Vowels: O, A, I, I (4). Total letters = 11 → 4/11.',
                'options' => [
                    ['4/11', true],
                    ['3/11', false],
                    ['5/11', false],
                    ['2/11', false],
                ],
            ],
            [
                'name' => '[Board S3] A box has 40 bulbs of which 6 are fused. One bulb is picked at random. The probability that it is working is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(40 − 6)/40 = 34/40 = 17/20.',
                'options' => [
                    ['17/20', true],
                    ['3/20', false],
                    ['7/20', false],
                    ['13/20', false],
                ],
            ],
            [
                'name' => '[Board S3] If the probability of winning a game is x/12 and the probability of losing it is 2/3, then x equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x/12 = 1 − 2/3 = 1/3 → x = 4.',
                'options' => [
                    ['4', true],
                    ['3', false],
                    ['6', false],
                    ['8', false],
                ],
            ],
            [
                'name' => '[Board S3] A spinner has 6 equal sectors numbered 1 to 6. The probability that the pointer stops on a number greater than 4 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '{5, 6} → 2/6 = 1/3.',
                'options' => [
                    ['1/3', true],
                    ['1/6', false],
                    ['1/2', false],
                    ['2/3', false],
                ],
            ],
            [
                'name' => '[Board S3] From a standard deck of 52 cards, all kings and queens are removed. One card is drawn from the remaining cards. The probability of drawing a face card is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Remaining = 44 cards; remaining face cards = 4 jacks → 4/44 = 1/11.',
                'options' => [
                    ['1/11', true],
                    ['3/13', false],
                    ['2/11', false],
                    ['1/13', false],
                ],
            ],
            [
                'name' => '[Board S3] A jar contains only blue candies. If one candy is taken out without looking, the probability of getting a red candy is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Impossible event → 0.',
                'options' => [
                    ['0', true],
                    ['1', false],
                    ['1/2', false],
                    ['0.1', false],
                ],
            ],
            [
                'name' => '[Board S3] If P(E) = 15%, then P(not E) as a decimal is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 − 0.15 = 0.85.',
                'options' => [
                    ['0.85', true],
                    ['0.15', false],
                    ['0.75', false],
                    ['0.95', false],
                ],
            ],
            [
                'name' => '[Board S3] A single letter is chosen from the English alphabet. The probability that it is a consonant is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '21 consonants out of 26 letters → 21/26.',
                'options' => [
                    ['21/26', true],
                    ['5/26', false],
                    ['1/2', false],
                    ['20/26', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the probability that a non-leap year has 53 Mondays?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '365 days = 52 weeks + 1 day → 1/7.',
                'options' => [
                    ['1/7', true],
                    ['2/7', false],
                    ['1/365', false],
                    ['53/365', false],
                ],
            ],
            [
                'name' => '[Board S3] Two dice are thrown. The probability that the sum of the numbers is 2 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Only (1, 1) → 1/36.',
                'options' => [
                    ['1/36', true],
                    ['1/18', false],
                    ['1/12', false],
                    ['1/6', false],
                ],
            ],
            [
                'name' => '[Board S3] A card is drawn from a well-shuffled deck of 52 cards. The probability that it is a spade or a heart is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(13 + 13)/52 = 26/52 = 1/2.',
                'options' => [
                    ['1/2', true],
                    ['1/4', false],
                    ['3/4', false],
                    ['1/13', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): If a bag has 5 red balls and 2 white balls, drawing a red ball and drawing a white ball are equally likely outcomes. Reason (R): Outcomes of an experiment are equally likely if each outcome has the same chance of occurring.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (red is more likely: 5/7 vs 2/7). R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S3] Assertion (A): The probability of getting a head when tossing an unbiased coin is 1/2. Reason (R): A fair coin has two equally likely outcomes, Head and Tail.',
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

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S3] Two players, Ananya and Diya, play a badminton match. If P(Ananya wins) = 0.58, find P(Diya wins).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '1 − 0.58 = 0.42.',
                'options' => [
                    ['0.42', true],
                    ['0.52', false],
                    ['0.38', false],
                    ['0.48', false],
                ],
            ],
            [
                'name' => '[Board S3] A bag contains 4 white, 7 black, and 5 red tokens. One token is drawn at random. Find P(black) and P(not red).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Total = 16. P(black) = 7/16; P(not red) = 11/16.',
                'options' => [
                    ['7/16 and 11/16', true],
                    ['7/16 and 5/16', false],
                    ['4/16 and 11/16', false],
                    ['7/15 and 11/15', false],
                ],
            ],
            [
                'name' => '[Board S3] A coin is tossed twice. Find the probability of getting at least one tail.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Favourable: {HT, TH, TT} out of 4 → 3/4.',
                'options' => [
                    ['3/4', true],
                    ['1/2', false],
                    ['1/4', false],
                    ['2/3', false],
                ],
            ],
            [
                'name' => '[Board S3] A box contains 50 cards numbered 1 to 50. Find P(perfect square) and P(divisible by 10).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Squares: 1,4,9,16,25,36,49 (7) → 7/50. Multiples of 10: 10,20,30,40,50 (5) → 5/50 = 1/10.',
                'options' => [
                    ['7/50 and 1/10', true],
                    ['6/50 and 1/10', false],
                    ['7/50 and 1/5', false],
                    ['8/50 and 1/10', false],
                ],
            ],
            [
                'name' => '[Board S3] A die is thrown once. Find the probability of getting a factor of 6.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Factors of 6: {1, 2, 3, 6} → 4/6 = 2/3.',
                'options' => [
                    ['2/3', true],
                    ['1/2', false],
                    ['1/3', false],
                    ['5/6', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S3] A piggy bank holds eighty ₹1 coins, forty ₹2 coins, twenty ₹5 coins, and ten ₹10 coins. Find P(₹2 coin), P(not ₹10 coin), and P(at least ₹5).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Total = 150. P(₹2) = 40/150 = 4/15; P(not ₹10) = 140/150 = 14/15; P(≥ ₹5) = 30/150 = 1/5.',
                'options' => [
                    ['4/15, 14/15, 1/5', true],
                    ['4/15, 1/15, 1/5', false],
                    ['2/15, 14/15, 1/5', false],
                    ['4/15, 14/15, 2/15', false],
                ],
            ],
            [
                'name' => '[Board S3] One card is drawn from a deck of 52 cards. Find P(red king), P(club), and P(neither heart nor spade).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '2/52 = 1/26; 13/52 = 1/4; (13+13)/52 = 1/2.',
                'options' => [
                    ['1/26, 1/4, 1/2', true],
                    ['1/13, 1/4, 1/2', false],
                    ['1/26, 1/2, 1/4', false],
                    ['1/26, 1/4, 3/4', false],
                ],
            ],
            [
                'name' => '[Board S3] A carton of 120 mobile chargers has 102 good, 12 minor scratches, and 6 major faults. Trader A accepts only good; Trader B rejects only major faults. Find P(acceptable to A) and P(acceptable to B).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Trader A: 102/120 = 0.85. Trader B: 114/120 = 0.95.',
                'options' => [
                    ['0.85 and 0.95', true],
                    ['0.85 and 0.90', false],
                    ['0.80 and 0.95', false],
                    ['0.95 and 0.85', false],
                ],
            ],
            [
                'name' => '[Board S3] Two dice—one white and one blue—are thrown simultaneously. Find P(sum = 9), P(even sum), and P(sum > 10).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Sum 9: {(3,6),(4,5),(5,4),(6,3)} → 4/36 = 1/9. Even sum: 18/36 = 1/2. Sum > 10: {(5,6),(6,5),(6,6)} → 3/36 = 1/12.',
                'options' => [
                    ['1/9, 1/2, 1/12', true],
                    ['1/9, 1/2, 1/6', false],
                    ['1/6, 1/2, 1/12', false],
                    ['1/12, 1/2, 1/9', false],
                ],
            ],
            [
                'name' => '[Board S3] Six cards — 9, 10, jack, queen, king, and ace of hearts — are shuffled. (i) Find P(king). (ii) If king is put aside, find P(ace) and P(king) on the next draw.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(i) 1/6. (ii) Remaining 5 cards: P(ace) = 1/5, P(king) = 0.',
                'options' => [
                    ['1/6, 1/5, 0', true],
                    ['1/6, 1/6, 0', false],
                    ['1/6, 1/5, 1/5', false],
                    ['1/5, 1/4, 0', false],
                ],
            ],
            [
                'name' => '[Board S3] A game involves tossing a coin 3 times. Aarav wins if all tosses give the same result and loses otherwise. Find P(Aarav loses).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Win: HHH, TTT (2/8). Lose: 6/8 = 3/4.',
                'options' => [
                    ['3/4', true],
                    ['1/4', false],
                    ['1/2', false],
                    ['5/8', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S3] Two fair dice are rolled simultaneously. Find: (i) P(doublet), (ii) P(sum = 7), (iii) P(product = 12), (iv) P(4 on at least one die), (v) P(4 on neither die).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(i) 6/36 = 1/6, (ii) 6/36 = 1/6, (iii) 4/36 = 1/9, (iv) 11/36, (v) 25/36.',
                'options' => [
                    ['1/6, 1/6, 1/9, 11/36, 25/36', true],
                    ['1/6, 1/6, 1/12, 11/36, 25/36', false],
                    ['1/6, 5/36, 1/9, 11/36, 25/36', false],
                    ['1/6, 1/6, 1/9, 12/36, 24/36', false],
                ],
            ],
            [
                'name' => '[Board S3] From a deck of 52 cards, all red face cards and all black aces are removed. One card is drawn from the remaining 44 cards. Find P(face card), P(red card), P(black queen), P(numbered card 2–10).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Removed 6 red face + 2 black aces = 8 → 44 left. Face: 6/44 = 3/22. Red: 20/44 = 5/11. Black Q: 2/44 = 1/22. Numbered: 36/44 = 9/11.',
                'options' => [
                    ['3/22, 5/11, 1/22, 9/11', true],
                    ['3/22, 13/22, 1/22, 9/11', false],
                    ['6/44, 5/11, 2/22, 9/11', false],
                    ['3/22, 5/11, 1/22, 8/11', false],
                ],
            ],
            [
                'name' => '[Board S3] A box contains 100 discs numbered 1 to 100. Find P(single-digit), P(two-digit), P(prime < 20), P(multiple of both 3 and 5), P(> 75).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(i) 9/100, (ii) 90/100 = 9/10, (iii) {2,3,5,7,11,13,17,19} → 8/100 = 2/25, (iv) multiples of 15 (6) → 3/50, (v) 25/100 = 1/4.',
                'options' => [
                    ['9/100, 9/10, 2/25, 3/50, 1/4', true],
                    ['9/100, 9/10, 7/100, 3/50, 1/4', false],
                    ['1/10, 9/10, 2/25, 3/50, 1/4', false],
                    ['9/100, 9/10, 2/25, 6/100, 1/5', false],
                ],
            ],
            [
                'name' => '[Board S3] A bag contains x red balls, 12 blue balls, and 8 green balls. If P(blue) = 2/5, find: (i) x, (ii) P(red), (iii) new P(not blue) after adding 5 more green balls.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(i) 12/(x + 20) = 2/5 → x + 20 = 30 → x = 10. (ii) P(red) = 10/30 = 1/3. (iii) New total = 35, non-blue = 23 → 23/35.',
                'options' => [
                    ['x = 10, P(red) = 1/3, new P(not blue) = 23/35', true],
                    ['x = 10, P(red) = 1/3, new P(not blue) = 20/35', false],
                    ['x = 12, P(red) = 3/8, new P(not blue) = 23/35', false],
                    ['x = 10, P(red) = 2/5, new P(not blue) = 23/35', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S3] Case Study 1 (Aquarium Selection): A tank contains 9 goldfish, 6 guppies, and 5 angelfish. One fish is netted at random. Find: (i) total fish, (ii) P(guppy), (iii) P(not angelfish).',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 20. (ii) 6/20 = 3/10. (iii) 15/20 = 3/4.',
                'options' => [
                    ['20, 3/10, 3/4', true],
                    ['20, 3/10, 1/4', false],
                    ['20, 9/20, 3/4', false],
                    ['18, 1/3, 3/4', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 2 (Carnival Spinning Wheel): A wheel has 10 equal sectors numbered 1 to 10. Find: (i) P(7), (ii) P(prime number), (iii) P(number > 4 and < 10).',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 1/10. (ii) {2,3,5,7} → 4/10 = 2/5. (iii) {5,6,7,8,9} → 5/10 = 1/2.',
                'options' => [
                    ['1/10, 2/5, 1/2', true],
                    ['1/10, 1/2, 1/2', false],
                    ['1/10, 2/5, 3/5', false],
                    ['1/10, 3/10, 1/2', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 3 (Class Representative Draw): Class X-B has 45 students (27 girls, 18 boys). Find: (i) P(girl), (ii) P(boy), (iii) new P(boy) if 3 girls and 2 boys are absent.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 27/45 = 3/5. (ii) 18/45 = 2/5. (iii) Remaining = 40 (16 boys) → 16/40 = 2/5.',
                'options' => [
                    ['3/5, 2/5, 2/5', true],
                    ['3/5, 2/5, 3/8', false],
                    ['2/5, 3/5, 2/5', false],
                    ['3/5, 2/5, 1/2', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Probability, Board Set-3', $questionsData);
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
