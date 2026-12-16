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

class Class10MathsChapter14ProbabilityBoardSet2Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 2 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 14: Probability.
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
                'name' => '[Board S2] An event having only one outcome of an experiment is called:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 14.1 Remark: An elementary event.',
                'options' => [
                    ['An elementary event', true],
                    ['A compound event', false],
                    ['An impossible event', false],
                    ['A sure event', false],
                ],
            ],
            [
                'name' => '[Board S2] If P(E) = 3/7, then P(Ē) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 − 3/7 = 4/7.',
                'options' => [
                    ['4/7', true],
                    ['3/7', false],
                    ['7/3', false],
                    ['1/7', false],
                ],
            ],
            [
                'name' => '[Board S2] Which of the following CANNOT be the probability of an event?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1.05 > 1, so it cannot be a probability.',
                'options' => [
                    ['1.05', true],
                    ['0', false],
                    ['1', false],
                    ['0.99', false],
                ],
            ],
            [
                'name' => '[Board S2] In a spinning arrow game numbered 1 to 8 (Ex 14.1 Q12), the probability of pointing at 8 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/8.',
                'options' => [
                    ['1/8', true],
                    ['1/4', false],
                    ['7/8', false],
                    ['1/2', false],
                ],
            ],
            [
                'name' => '[Board S2] In a spinning arrow game numbered 1 to 8, the probability of pointing at a number less than 9 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Sure event → 8/8 = 1.',
                'options' => [
                    ['1', true],
                    ['7/8', false],
                    ['0', false],
                    ['1/8', false],
                ],
            ],
            [
                'name' => '[Board S2] In a class of 40 students with 25 girls and 15 boys (Example 7), the probability of selecting a girl as class representative is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '25/40 = 5/8.',
                'options' => [
                    ['5/8', true],
                    ['3/8', false],
                    ['5/3', false],
                    ['2/5', false],
                ],
            ],
            [
                'name' => '[Board S2] A card is drawn from a well-shuffled deck of 52 cards. The probability of drawing a black card is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '26/52 = 1/2.',
                'options' => [
                    ['1/2', true],
                    ['1/4', false],
                    ['1/13', false],
                    ['3/4', false],
                ],
            ],
            [
                'name' => '[Board S2] One card is drawn from a well-shuffled deck of 52 cards. The probability of getting the jack of hearts is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Only 1 jack of hearts → 1/52.',
                'options' => [
                    ['1/52', true],
                    ['4/52', false],
                    ['1/13', false],
                    ['1/26', false],
                ],
            ],
            [
                'name' => '[Board S2] One card is drawn from a well-shuffled deck of 52 cards. The probability of getting the queen of diamonds is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/52.',
                'options' => [
                    ['1/52', true],
                    ['1/13', false],
                    ['1/26', false],
                    ['1/4', false],
                ],
            ],
            [
                'name' => '[Board S2] A die is thrown once. The probability of getting an even prime number is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Only 2 is an even prime → 1/6.',
                'options' => [
                    ['1/6', true],
                    ['1/2', false],
                    ['1/3', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S2] If two fair coins are tossed simultaneously, the probability of getting two tails is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'TT out of {HH, HT, TH, TT} → 1/4.',
                'options' => [
                    ['1/4', true],
                    ['1/2', false],
                    ['3/4', false],
                    ['1/3', false],
                ],
            ],
            [
                'name' => '[Board S2] A box contains 3 blue, 2 white, and 4 red marbles (Example 8). The probability of drawing a white marble is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 / (3 + 2 + 4) = 2/9.',
                'options' => [
                    ['2/9', true],
                    ['1/3', false],
                    ['4/9', false],
                    ['7/9', false],
                ],
            ],
            [
                'name' => '[Board S2] The first book on probability theory, "The Book on Games of Chance", was written by:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 204: J. Cardan (Italian physician and mathematician).',
                'options' => [
                    ['J. Cardan', true],
                    ['Pierre Simon Laplace', false],
                    ['James Bernoulli', false],
                    ['A. de Moivre', false],
                ],
            ],
            [
                'name' => '[Board S2] In a single throw of a pair of dice, the total number of equally likely outcomes is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6 × 6 = 36.',
                'options' => [
                    ['36', true],
                    ['12', false],
                    ['6', false],
                    ['11', false],
                ],
            ],
            [
                'name' => '[Board S2] In a single throw of two dice, the probability of getting a doublet (both dice showing the same number) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6 doublets: (1,1)...(6,6) → 6/36 = 1/6.',
                'options' => [
                    ['1/6', true],
                    ['1/36', false],
                    ['1/12', false],
                    ['5/6', false],
                ],
            ],
            [
                'name' => '[Board S2] A letter is chosen at random from the word MATHEMATICS. The probability that it is a vowel is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Vowels: A, E, A, I (4). Total letters = 11 → 4/11.',
                'options' => [
                    ['4/11', true],
                    ['3/11', false],
                    ['5/11', false],
                    ['7/11', false],
                ],
            ],
            [
                'name' => '[Board S2] A number is selected at random from 1 to 10. The probability that it is a multiple of 3 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '{3, 6, 9} → 3/10.',
                'options' => [
                    ['3/10', true],
                    ['1/3', false],
                    ['2/5', false],
                    ['1/5', false],
                ],
            ],
            [
                'name' => '[Board S2] Which of the following suits in a deck of playing cards are red in colour?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Hearts and diamonds are red.',
                'options' => [
                    ['Hearts and diamonds', true],
                    ['Spades and clubs', false],
                    ['Hearts and spades', false],
                    ['Diamonds and clubs', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): When two dice are thrown, the probability of getting a sum of 1 is 0. Reason (R): The minimum possible sum of two standard dice is 1 + 1 = 2.',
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
                'name' => '[Board S2] Assertion (A): The outcomes (1, 4) and (4, 1) when throwing a blue die and a grey die are the same outcome. Reason (R): The order specifies which number appears on each distinct die.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false ((1, 4) ≠ (4, 1)). R is true.',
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
                'name' => '[Board S2] A bag contains 3 red and 5 black balls (Ex 14.1 Q8). Find P(red) and P(not red).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'P(red) = 3/8; P(not red) = 5/8.',
                'options' => [
                    ['3/8 and 5/8', true],
                    ['5/8 and 3/8', false],
                    ['3/5 and 2/5', false],
                    ['1/2 and 1/2', false],
                ],
            ],
            [
                'name' => '[Board S2] A box contains 3 blue, 2 white, and 4 red marbles (Example 8). Find P(blue) and P(red).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'P(blue) = 3/9 = 1/3; P(red) = 4/9.',
                'options' => [
                    ['1/3 and 4/9', true],
                    ['2/9 and 4/9', false],
                    ['1/3 and 2/3', false],
                    ['3/8 and 4/8', false],
                ],
            ],
            [
                'name' => '[Board S2] A card is drawn from a well-shuffled deck of 52 cards. Find P(a king) and P(not a king).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '4/52 = 1/13 and 12/13.',
                'options' => [
                    ['1/13 and 12/13', true],
                    ['1/26 and 25/26', false],
                    ['1/4 and 3/4', false],
                    ['2/13 and 11/13', false],
                ],
            ],
            [
                'name' => '[Board S2] A bag contains 6 red and 9 green balls. One ball is drawn at random. Find P(green) and P(not green).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Total = 15. P(green) = 9/15 = 3/5; P(not green) = 2/5.',
                'options' => [
                    ['3/5 and 2/5', true],
                    ['2/5 and 3/5', false],
                    ['3/4 and 1/4', false],
                    ['9/15 and 5/15', false],
                ],
            ],
            [
                'name' => '[Board S2] A fair die is thrown once. Find the probability of getting a composite number.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Composite numbers on a die: {4, 6} → 2/6 = 1/3.',
                'options' => [
                    ['1/3', true],
                    ['1/2', false],
                    ['2/3', false],
                    ['1/6', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S2] Five cards — 10, jack, queen, king, and ace of diamonds — are shuffled (Ex 14.1 Q15). (i) Find P(queen). (ii) If queen is put aside, find P(ace) and P(queen) on the second draw.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(i) 1/5. (ii) Remaining = 4 cards without queen → P(ace) = 1/4, P(queen) = 0.',
                'options' => [
                    ['1/5, 1/4, 0', true],
                    ['1/5, 1/5, 0', false],
                    ['1/5, 1/4, 1/4', false],
                    ['1/4, 1/4, 0', false],
                ],
            ],
            [
                'name' => '[Board S2] A lot of 20 bulbs contains 4 defective ones (Ex 14.1 Q17). (i) Find P(defective). (ii) If a non-defective bulb is drawn and not replaced, find P(next bulb is not defective).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(i) 4/20 = 1/5. (ii) Remaining = 19 bulbs (15 good) → 15/19.',
                'options' => [
                    ['1/5 and 15/19', true],
                    ['1/5 and 16/19', false],
                    ['1/5 and 4/5', false],
                    ['1/4 and 15/19', false],
                ],
            ],
            [
                'name' => '[Board S2] Spinning arrow numbered 1 to 8 (Ex 14.1 Q12). Find: (i) P(odd number), (ii) P(number > 2), (iii) P(number ≤ 8).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(i) {1,3,5,7} → 4/8 = 1/2. (ii) {3,4,5,6,7,8} → 6/8 = 3/4. (iii) 8/8 = 1.',
                'options' => [
                    ['1/2, 3/4, 1', true],
                    ['1/2, 5/8, 1', false],
                    ['3/8, 3/4, 1', false],
                    ['1/2, 3/4, 7/8', false],
                ],
            ],
            [
                'name' => '[Board S2] Cards marked with numbers 2 to 101 are placed in a box. One card is drawn at random. Find P(an even number) and P(a perfect square).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Total = 100 cards. Even: 50 → 1/2. Squares: 4,9,16,25,36,49,64,81,100 (9 cards) → 9/100.',
                'options' => [
                    ['1/2 and 9/100', true],
                    ['1/2 and 1/10', false],
                    ['49/100 and 9/100', false],
                    ['1/2 and 8/100', false],
                ],
            ],
            [
                'name' => '[Board S2] A jar contains 24 marbles, some green and others blue. If P(green) = 2/3, find the number of blue marbles.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Green = (2/3)×24 = 16. Blue = 24 − 16 = 8.',
                'options' => [
                    ['8', true],
                    ['16', false],
                    ['6', false],
                    ['12', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the probability that a leap year selected at random will contain 53 Sundays?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '366 days = 52 weeks + 2 extra days (7 pairs, 2 contain Sunday) → 2/7.',
                'options' => [
                    ['2/7', true],
                    ['1/7', false],
                    ['3/7', false],
                    ['5/7', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S2] All kings, queens, and aces are removed from a deck of 52 cards. One card is drawn from the remaining cards. Find P(a black face card) and P(a red card).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Removed 12 cards (4K+4Q+4A), remaining = 40 cards. Black face cards left = 2 black jacks → 2/40 = 1/20. Red cards left = 26 − 6 = 20 → 20/40 = 1/2.',
                'options' => [
                    ['1/20 and 1/2', true],
                    ['1/10 and 1/2', false],
                    ['1/20 and 13/20', false],
                    ['3/20 and 1/2', false],
                ],
            ],
            [
                'name' => '[Board S2] Two dice are thrown simultaneously. Find the probability of getting: (i) sum equal to 7, (ii) sum equal to 10, (iii) product equal to 12.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Sum 7: 6/36 = 1/6. Sum 10: {(4,6),(5,5),(6,4)} → 3/36 = 1/12. Product 12: {(2,6),(3,4),(4,3),(6,2)} → 4/36 = 1/9.',
                'options' => [
                    ['1/6, 1/12, 1/9', true],
                    ['1/6, 1/9, 1/12', false],
                    ['5/36, 1/12, 1/9', false],
                    ['1/6, 1/12, 1/6', false],
                ],
            ],
            [
                'name' => '[Board S2] Three fair coins are tossed simultaneously. Find the probability of getting: (i) exactly two heads, (ii) at least two heads, (iii) at most one head.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Total = 8. (i) {HHT, HTH, THH} → 3/8. (ii) {HHH, HHT, HTH, THH} → 4/8 = 1/2. (iii) {TTT, HTT, THT, TTH} → 4/8 = 1/2.',
                'options' => [
                    ['3/8, 1/2, 1/2', true],
                    ['3/8, 3/8, 1/2', false],
                    ['1/2, 1/2, 3/8', false],
                    ['3/8, 5/8, 3/8', false],
                ],
            ],
            [
                'name' => '[Board S2] A box contains 12 balls out of which x are black. If 6 more black balls are put in, the probability of drawing a black ball doubles. Find x.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(x + 6)/18 = 2(x/12) = x/6 → x + 6 = 3x → 2x = 6 → x = 3.',
                'options' => [
                    ['3', true],
                    ['4', false],
                    ['2', false],
                    ['6', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S2] Case Study 1 (Sum on Two Dice Table, Ex 14.1 Q22): From the sum table for two dice, find: (i) P(sum = 3), (ii) P(sum = 7), (iii) P(sum = 10).',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 2/36 = 1/18. (ii) 6/36 = 1/6. (iii) 3/36 = 1/12.',
                'options' => [
                    ['1/18, 1/6, 1/12', true],
                    ['1/12, 1/6, 1/18', false],
                    ['1/18, 5/36, 1/12', false],
                    ['1/18, 1/6, 1/9', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 2 (Red Cards Removal): From a deck of 52 cards, all red face cards are removed. From the remaining cards, one card is drawn. Find: (i) remaining cards, (ii) P(a black card), (iii) P(a face card).',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Removed 6 red face cards → (i) 46 cards remain. (ii) 26/46 = 13/23. (iii) 6/46 = 3/23.',
                'options' => [
                    ['46, 13/23, 3/23', true],
                    ['46, 1/2, 3/23', false],
                    ['46, 13/23, 6/23', false],
                    ['40, 13/20, 3/20', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 3 (Ticket Numbered 1 to 20): Tickets numbered 1 to 20 are mixed up and one is drawn. Find: (i) P(multiple of 3 or 5), (ii) P(prime number).',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Multiples of 3 or 5: {3,5,6,9,10,12,15,18,20} (9) → 9/20. (ii) Primes: {2,3,5,7,11,13,17,19} (8) → 8/20 = 2/5.',
                'options' => [
                    ['9/20 and 2/5', true],
                    ['10/20 and 2/5', false],
                    ['9/20 and 9/20', false],
                    ['2/5 and 9/20', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Probability, Board Set-2', $questionsData);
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
