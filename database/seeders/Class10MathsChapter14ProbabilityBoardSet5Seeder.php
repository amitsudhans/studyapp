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

class Class10MathsChapter14ProbabilityBoardSet5Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 5 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 14: Probability.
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
                'name' => '[Board S5] If P(E) = 4/9, then P(not E) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 − 4/9 = 5/9.',
                'options' => [
                    ['5/9', true],
                    ['4/9', false],
                    ['1/9', false],
                    ['9/5', false],
                ],
            ],
            [
                'name' => '[Board S5] A bag has 4 red, 5 blue, and 1 white ball. The probability of drawing a white ball is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 / 10.',
                'options' => [
                    ['1/10', true],
                    ['1/5', false],
                    ['2/5', false],
                    ['9/10', false],
                ],
            ],
            [
                'name' => '[Board S5] A fair die is rolled once. The probability of getting a number less than 3 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '{1, 2} → 2/6 = 1/3.',
                'options' => [
                    ['1/3', true],
                    ['1/2', false],
                    ['1/6', false],
                    ['2/3', false],
                ],
            ],
            [
                'name' => '[Board S5] One card is drawn from a deck of 52 cards. The probability of drawing a red queen is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2/52 = 1/26.',
                'options' => [
                    ['1/26', true],
                    ['1/13', false],
                    ['1/52', false],
                    ['1/4', false],
                ],
            ],
            [
                'name' => '[Board S5] Two coins are tossed once. The probability of getting at least one tail is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '{HT, TH, TT} → 3/4.',
                'options' => [
                    ['3/4', true],
                    ['1/4', false],
                    ['1/2', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S5] The probability of getting a multiple of 4 on a single throw of a fair die is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Only {4} → 1/6.',
                'options' => [
                    ['1/6', true],
                    ['1/3', false],
                    ['1/2', false],
                    ['2/3', false],
                ],
            ],
            [
                'name' => '[Board S5] A day of the week is chosen at random. The probability that it starts with the letter S is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Saturday, Sunday → 2/7.',
                'options' => [
                    ['2/7', true],
                    ['1/7', false],
                    ['3/7', false],
                    ['5/7', false],
                ],
            ],
            [
                'name' => '[Board S5] If the probability of rain tomorrow is 0.72, the probability of no rain is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 − 0.72 = 0.28.',
                'options' => [
                    ['0.28', true],
                    ['0.38', false],
                    ['0.18', false],
                    ['0.72', false],
                ],
            ],
            [
                'name' => '[Board S5] A card is drawn from a standard deck of 52 cards. The probability of drawing a spade is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '13/52 = 1/4.',
                'options' => [
                    ['1/4', true],
                    ['1/13', false],
                    ['1/2', false],
                    ['3/4', false],
                ],
            ],
            [
                'name' => '[Board S5] Which of the following CANNOT be the probability of an event?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '101% > 100% (1.01 > 1).',
                'options' => [
                    ['101%', true],
                    ['0%', false],
                    ['100%', false],
                    ['25%', false],
                ],
            ],
            [
                'name' => '[Board S5] A box has 20 pens of which 4 are defective. The probability of drawing a non-defective pen is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '16/20 = 4/5.',
                'options' => [
                    ['4/5', true],
                    ['1/5', false],
                    ['3/4', false],
                    ['1/4', false],
                ],
            ],
            [
                'name' => '[Board S5] A number is chosen from 1 to 15. The probability that it is prime is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '{2,3,5,7,11,13} → 6/15 = 2/5.',
                'options' => [
                    ['2/5', true],
                    ['1/3', false],
                    ['7/15', false],
                    ['1/5', false],
                ],
            ],
            [
                'name' => '[Board S5] In a single throw of two dice, the probability of getting a sum of 14 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Impossible (max sum = 12) → 0.',
                'options' => [
                    ['0', true],
                    ['1/36', false],
                    ['1/18', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S5] A letter is picked at random from the word SCHOOL. The probability that it is O is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 Os out of 6 letters → 2/6 = 1/3.',
                'options' => [
                    ['1/3', true],
                    ['1/6', false],
                    ['1/2', false],
                    ['2/3', false],
                ],
            ],
            [
                'name' => '[Board S5] How many black cards are in a standard deck of 52 playing cards?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '13 spades + 13 clubs = 26.',
                'options' => [
                    ['26', true],
                    ['13', false],
                    ['12', false],
                    ['39', false],
                ],
            ],
            [
                'name' => '[Board S5] The sum of probabilities of two complementary events E and Ē is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'P(E) + P(Ē) = 1.',
                'options' => [
                    ['1', true],
                    ['0', false],
                    ['2', false],
                    ['0.5', false],
                ],
            ],
            [
                'name' => '[Board S5] A fair die is rolled once. The probability of getting a number other than 6 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 − 1/6 = 5/6.',
                'options' => [
                    ['5/6', true],
                    ['1/6', false],
                    ['1/2', false],
                    ['2/3', false],
                ],
            ],
            [
                'name' => '[Board S5] Two coins are tossed. The probability of getting no tail is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Only {HH} → 1/4.',
                'options' => [
                    ['1/4', true],
                    ['1/2', false],
                    ['3/4', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S5] Assertion (A): In a standard deck, P(drawing a king) = 1/13. Reason (R): There are 4 kings among 52 equally likely cards.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains A (4/52 = 1/13).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S5] Assertion (A): The probability of getting an even sum when two dice are thrown is 1/3. Reason (R): Exactly 18 out of 36 ordered pairs have an even sum.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (18/36 = 1/2). R is true.',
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
                'name' => '[Board S5] A bag contains 8 red, 7 blue, and 5 white marbles. Find P(white) and P(not blue).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Total = 20. P(white) = 5/20 = 1/4; P(not blue) = 13/20.',
                'options' => [
                    ['1/4 and 13/20', true],
                    ['1/4 and 7/20', false],
                    ['1/5 and 13/20', false],
                    ['1/4 and 3/4', false],
                ],
            ],
            [
                'name' => '[Board S5] If P(winning) = x/8 and P(losing) = 5/8, find x.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'x/8 = 1 − 5/8 = 3/8 → x = 3.',
                'options' => [
                    ['3', true],
                    ['5', false],
                    ['4', false],
                    ['2', false],
                ],
            ],
            [
                'name' => '[Board S5] A die is thrown once. Find P(number ≥ 3) and P(prime number).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '{3,4,5,6} → 4/6 = 2/3. {2,3,5} → 3/6 = 1/2.',
                'options' => [
                    ['2/3 and 1/2', true],
                    ['1/2 and 1/2', false],
                    ['2/3 and 1/3', false],
                    ['1/3 and 1/2', false],
                ],
            ],
            [
                'name' => '[Board S5] Two unbiased coins are tossed. Find P(both heads) and P(both tails).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '1/4 and 1/4.',
                'options' => [
                    ['1/4 and 1/4', true],
                    ['1/2 and 1/2', false],
                    ['1/4 and 1/2', false],
                    ['1/3 and 1/3', false],
                ],
            ],
            [
                'name' => '[Board S5] A card is drawn from a well-shuffled deck of 52 cards. Find P(face card) and P(black queen).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '12/52 = 3/13 and 2/52 = 1/26.',
                'options' => [
                    ['3/13 and 1/26', true],
                    ['3/13 and 1/13', false],
                    ['4/13 and 1/26', false],
                    ['3/26 and 1/26', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S5] A bag has 100 tokens numbered 1 to 100. One token is drawn at random. Find P(divisible by 10), P(perfect cube), and P(less than 21).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Div by 10: 10/100 = 1/10. Cubes: {1,8,27,64} → 4/100 = 1/25. < 21: 20/100 = 1/5.',
                'options' => [
                    ['1/10, 1/25, 1/5', true],
                    ['1/10, 3/100, 1/5', false],
                    ['1/10, 1/25, 21/100', false],
                    ['1/9, 1/25, 1/5', false],
                ],
            ],
            [
                'name' => '[Board S5] Two dice are rolled simultaneously. Find P(sum = 5), P(sum = 10), and P(difference = 0).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Sum 5: 4/36 = 1/9. Sum 10: 3/36 = 1/12. Diff 0 (doublets): 6/36 = 1/6.',
                'options' => [
                    ['1/9, 1/12, 1/6', true],
                    ['1/9, 1/6, 1/12', false],
                    ['5/36, 1/12, 1/6', false],
                    ['1/12, 1/9, 1/6', false],
                ],
            ],
            [
                'name' => '[Board S5] From a standard deck of 52 cards, all diamonds are removed. From the remaining 39 cards, find P(a heart), P(a black king), and P(a face card).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Heart: 13/39 = 1/3. Black king: 2/39. Face: 9/39 = 3/13.',
                'options' => [
                    ['1/3, 2/39, 3/13', true],
                    ['1/4, 2/39, 3/13', false],
                    ['1/3, 1/13, 3/13', false],
                    ['1/3, 2/39, 4/13', false],
                ],
            ],
            [
                'name' => '[Board S5] Three coins are tossed simultaneously. Find P(exactly two tails), P(at least two tails), and P(no tail).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Total = 8. Exactly 2 tails: 3/8. At least 2 tails: 4/8 = 1/2. No tail: 1/8.',
                'options' => [
                    ['3/8, 1/2, 1/8', true],
                    ['3/8, 3/8, 1/8', false],
                    ['1/2, 3/8, 1/8', false],
                    ['3/8, 1/2, 1/4', false],
                ],
            ],
            [
                'name' => '[Board S5] A lot of 60 calculators has 12 defective ones. Find P(defective) and P(good). If 1 good calculator is sold, find P(next is good).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'P(def) = 12/60 = 1/5. P(good) = 48/60 = 4/5. Next good: 47/59.',
                'options' => [
                    ['1/5, 4/5, 47/59', true],
                    ['1/5, 4/5, 48/59', false],
                    ['1/4, 3/4, 47/59', false],
                    ['1/5, 4/5, 4/5', false],
                ],
            ],
            [
                'name' => '[Board S5] A jar has 32 marbles (red and blue). If P(red) = 3/8, find the number of red and blue marbles.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Red = (3/8)×32 = 12. Blue = 32 − 12 = 20.',
                'options' => [
                    ['12 red and 20 blue', true],
                    ['20 red and 12 blue', false],
                    ['10 red and 22 blue', false],
                    ['14 red and 18 blue', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S5] From a deck of 52 cards, all aces and all black face cards are removed. One card is drawn from the remaining 42 cards. Find P(red card), P(face card), P(spade), P(numbered card 2–10).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Removed 4A + 6 black face = 10 → 42 left. Red: (26−2)/42 = 24/42 = 4/7. Face: 6/42 = 1/7. Spade: 9/42 = 3/14. Numbered: 36/42 = 6/7.',
                'options' => [
                    ['4/7, 1/7, 3/14, 6/7', true],
                    ['13/21, 1/7, 3/14, 6/7', false],
                    ['4/7, 2/7, 3/14, 6/7', false],
                    ['4/7, 1/7, 1/4, 6/7', false],
                ],
            ],
            [
                'name' => '[Board S5] Two dice are rolled simultaneously. Find: (i) P(sum = 8), (ii) P(both even), (iii) P(sum ≥ 10), (iv) P(product is odd).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(i) 5/36. (ii) 3×3 = 9/36 = 1/4. (iii) Sum 10,11,12: 3+2+1 = 6/36 = 1/6. (iv) Both odd: 9/36 = 1/4.',
                'options' => [
                    ['5/36, 1/4, 1/6, 1/4', true],
                    ['5/36, 1/2, 1/6, 1/4', false],
                    ['1/6, 1/4, 1/6, 1/4', false],
                    ['5/36, 1/4, 1/9, 1/4', false],
                ],
            ],
            [
                'name' => '[Board S5] A box contains 24 balls out of which x are white. If 8 more white balls are added, the probability of drawing a white ball increases by 1/12. Find x.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(x+8)/32 − x/24 = 1/12 → [3(x+8) − 4x]/96 = 8/96 → 24 − x = 8 → x = 16.',
                'options' => [
                    ['16', true],
                    ['12', false],
                    ['14', false],
                    ['18', false],
                ],
            ],
            [
                'name' => '[Board S5] Cards numbered 1 to 60 are shuffled. One card is drawn. Find P(divisible by 2 and 3), P(perfect square), P(multiple of 7), P(prime < 15).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Div by 6: 10/60 = 1/6. Squares {1,4,9,16,25,36,49}: 7/60. Multiples of 7: {7,14,21,28,35,42,49,56} (8) → 2/15. Primes < 15 {2,3,5,7,11,13}: 6/60 = 1/10.',
                'options' => [
                    ['1/6, 7/60, 2/15, 1/10', true],
                    ['1/6, 8/60, 2/15, 1/10', false],
                    ['1/5, 7/60, 2/15, 1/10', false],
                    ['1/6, 7/60, 1/7, 1/10', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S5] Case Study 1 (Bookshop Lucky Draw): A shelf has 20 novels, 15 comics, and 15 science books. One book is selected at random. Find: (i) total books, (ii) P(comic), (iii) P(not a novel).',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 50. (ii) 15/50 = 3/10. (iii) 30/50 = 3/5.',
                'options' => [
                    ['50, 3/10, 3/5', true],
                    ['50, 2/5, 3/5', false],
                    ['50, 3/10, 2/5', false],
                    ['45, 1/3, 3/5', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 2 (Ticket Raffle): A raffle box has 100 tickets numbered 1 to 100. Find: (i) P(ticket is a multiple of 25), (ii) P(ticket has 0 as last digit), (iii) P(ticket > 80).',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) {25,50,75,100} → 4/100 = 1/25. (ii) 10/100 = 1/10. (iii) 20/100 = 1/5.',
                'options' => [
                    ['1/25, 1/10, 1/5', true],
                    ['1/20, 1/10, 1/5', false],
                    ['1/25, 1/10, 1/4', false],
                    ['1/25, 9/100, 1/5', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 3 (Colour Spinner): A spinner has 8 equal sectors: 3 red, 2 blue, 2 green, 1 yellow. Find: (i) P(red), (ii) P(blue or green), (iii) P(not yellow).',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 3/8. (ii) 4/8 = 1/2. (iii) 7/8.',
                'options' => [
                    ['3/8, 1/2, 7/8', true],
                    ['3/8, 3/8, 7/8', false],
                    ['1/4, 1/2, 7/8', false],
                    ['3/8, 1/2, 5/8', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Probability, Board Set-5', $questionsData);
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
