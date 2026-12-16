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

class Class10MathsChapter14ProbabilityBoardSet4Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 4 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 14: Probability.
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
                'name' => '[Board S4] If P(A) = 0.68, then P(not A) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 − 0.68 = 0.32.',
                'options' => [
                    ['0.32', true],
                    ['0.42', false],
                    ['0.22', false],
                    ['0.68', false],
                ],
            ],
            [
                'name' => '[Board S4] A card is drawn from a well-shuffled deck of 52 cards. The probability of drawing a diamond is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '13/52 = 1/4.',
                'options' => [
                    ['1/4', true],
                    ['1/2', false],
                    ['1/13', false],
                    ['3/4', false],
                ],
            ],
            [
                'name' => '[Board S4] A fair die is thrown once. The probability of getting a number divisible by 3 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '{3, 6} → 2/6 = 1/3.',
                'options' => [
                    ['1/3', true],
                    ['1/6', false],
                    ['1/2', false],
                    ['2/3', false],
                ],
            ],
            [
                'name' => '[Board S4] Which of the following values can represent the probability of an event?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Only 0.4 lies in [0, 1].',
                'options' => [
                    ['0.4', true],
                    ['−0.4', false],
                    ['1.4', false],
                    ['4/3', false],
                ],
            ],
            [
                'name' => '[Board S4] A bag contains 8 red balls and 12 blue balls. The probability of drawing a blue ball is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '12/20 = 3/5.',
                'options' => [
                    ['3/5', true],
                    ['2/5', false],
                    ['1/2', false],
                    ['3/4', false],
                ],
            ],
            [
                'name' => '[Board S4] The probability of getting 53 Saturdays in a leap year is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 extra days out of 7 pairs → 2/7.',
                'options' => [
                    ['2/7', true],
                    ['1/7', false],
                    ['3/7', false],
                    ['5/7', false],
                ],
            ],
            [
                'name' => '[Board S4] A number is selected at random from 1 to 30. The probability that it is divisible by 6 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '{6, 12, 18, 24, 30} → 5/30 = 1/6.',
                'options' => [
                    ['1/6', true],
                    ['1/5', false],
                    ['1/3', false],
                    ['1/10', false],
                ],
            ],
            [
                'name' => '[Board S4] A coin is tossed 3 times. How many total equally likely outcomes are there?',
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
                'name' => '[Board S4] One card is drawn from a well-shuffled deck of 52 cards. The probability of getting a non-face card is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(52 − 12)/52 = 40/52 = 10/13.',
                'options' => [
                    ['10/13', true],
                    ['3/13', false],
                    ['9/13', false],
                    ['11/13', false],
                ],
            ],
            [
                'name' => '[Board S4] A letter is selected at random from the word GEOMETRY. The probability that it is E is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 Es out of 8 letters → 2/8 = 1/4.',
                'options' => [
                    ['1/4', true],
                    ['1/8', false],
                    ['3/8', false],
                    ['1/2', false],
                ],
            ],
            [
                'name' => '[Board S4] If P(E) = 0.001, then P(Ē) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 − 0.001 = 0.999.',
                'options' => [
                    ['0.999', true],
                    ['0.99', false],
                    ['0.099', false],
                    ['0.9', false],
                ],
            ],
            [
                'name' => '[Board S4] In a lottery of 100 tickets, there are 5 prizes. The probability of winning a prize is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5/100 = 1/20.',
                'options' => [
                    ['1/20', true],
                    ['1/25', false],
                    ['1/10', false],
                    ['19/20', false],
                ],
            ],
            [
                'name' => '[Board S4] Two dice are thrown. The probability of getting a sum of 12 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Only (6, 6) → 1/36.',
                'options' => [
                    ['1/36', true],
                    ['1/18', false],
                    ['1/12', false],
                    ['1/6', false],
                ],
            ],
            [
                'name' => '[Board S4] The probability of drawing a green ball from a bag containing 7 red and 3 white balls is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'No green balls → 0.',
                'options' => [
                    ['0', true],
                    ['1/10', false],
                    ['3/10', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S4] If a month is selected at random from a year, the probability that it has 31 days is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '7 months have 31 days → 7/12.',
                'options' => [
                    ['7/12', true],
                    ['1/2', false],
                    ['5/12', false],
                    ['2/3', false],
                ],
            ],
            [
                'name' => '[Board S4] A fair die is rolled. The probability of getting a number at least 5 is:',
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
                'name' => '[Board S4] The probability of drawing a numbered card (2 to 10) from a standard deck of 52 cards is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '9 × 4 = 36 cards → 36/52 = 9/13.',
                'options' => [
                    ['9/13', true],
                    ['10/13', false],
                    ['4/13', false],
                    ['8/13', false],
                ],
            ],
            [
                'name' => '[Board S4] If the probability of losing a match is 0.35, the probability of not losing is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 − 0.35 = 0.65.',
                'options' => [
                    ['0.65', true],
                    ['0.35', false],
                    ['0.55', false],
                    ['0.75', false],
                ],
            ],
            [
                'name' => '[Board S4] Assertion (A): The probability of a sure event is 1. Reason (R): In a sure event, the number of favourable outcomes equals the total number of possible outcomes.',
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
                'name' => '[Board S4] Assertion (A): If P(E) = 2/3, then P(not E) = 1/2. Reason (R): For any event E, P(E) + P(not E) = 1.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (P(not E) = 1 − 2/3 = 1/3). R is true.',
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
                'name' => '[Board S4] A bag contains 5 red, 6 blue, and 9 green balls. Find P(red) and P(not blue).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Total = 20. P(red) = 5/20 = 1/4; P(not blue) = 14/20 = 7/10.',
                'options' => [
                    ['1/4 and 7/10', true],
                    ['1/4 and 3/10', false],
                    ['1/5 and 7/10', false],
                    ['1/4 and 9/20', false],
                ],
            ],
            [
                'name' => '[Board S4] A card is drawn from a deck of 52 cards. Find P(red ace) and P(black king).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2/52 = 1/26 and 2/52 = 1/26.',
                'options' => [
                    ['1/26 and 1/26', true],
                    ['1/13 and 1/26', false],
                    ['1/52 and 1/26', false],
                    ['1/13 and 1/13', false],
                ],
            ],
            [
                'name' => '[Board S4] A die is thrown once. Find P(even number) and P(number > 5).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Even: {2,4,6} → 1/2. > 5: {6} → 1/6.',
                'options' => [
                    ['1/2 and 1/6', true],
                    ['1/2 and 1/3', false],
                    ['1/3 and 1/6', false],
                    ['2/3 and 1/6', false],
                ],
            ],
            [
                'name' => '[Board S4] Cards numbered 1 to 20 are shuffled. One card is drawn. Find P(multiple of 4) and P(odd number).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Multiples of 4: {4,8,12,16,20} → 5/20 = 1/4. Odd: 10/20 = 1/2.',
                'options' => [
                    ['1/4 and 1/2', true],
                    ['1/5 and 1/2', false],
                    ['1/4 and 2/5', false],
                    ['3/10 and 1/2', false],
                ],
            ],
            [
                'name' => '[Board S4] If P(A) = 5/12, find P(Ā) and verify P(A) + P(Ā) = 1.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'P(Ā) = 1 − 5/12 = 7/12.',
                'options' => [
                    ['7/12', true],
                    ['5/12', false],
                    ['1/2', false],
                    ['11/12', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S4] Two coins are tossed simultaneously. Find: (i) P(two heads), (ii) P(no head), (iii) P(at most one head).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(i) {HH} → 1/4. (ii) {TT} → 1/4. (iii) {HT, TH, TT} → 3/4.',
                'options' => [
                    ['1/4, 1/4, 3/4', true],
                    ['1/4, 1/2, 3/4', false],
                    ['1/2, 1/4, 3/4', false],
                    ['1/4, 1/4, 1/2', false],
                ],
            ],
            [
                'name' => '[Board S4] A box contains 15 good oranges and 5 rotten oranges. One orange is taken at random. Find P(good) and P(rotten).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Total = 20. P(good) = 15/20 = 3/4; P(rotten) = 5/20 = 1/4.',
                'options' => [
                    ['3/4 and 1/4', true],
                    ['2/3 and 1/3', false],
                    ['4/5 and 1/5', false],
                    ['1/4 and 3/4', false],
                ],
            ],
            [
                'name' => '[Board S4] Two dice are rolled. Find: (i) P(sum = 6), (ii) P(sum = 11), (iii) P(sum < 4).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Sum 6: 5/36. Sum 11: {(5,6),(6,5)} → 2/36 = 1/18. Sum < 4: {(1,1),(1,2),(2,1)} → 3/36 = 1/12.',
                'options' => [
                    ['5/36, 1/18, 1/12', true],
                    ['1/6, 1/18, 1/12', false],
                    ['5/36, 1/12, 1/18', false],
                    ['5/36, 1/18, 1/9', false],
                ],
            ],
            [
                'name' => '[Board S4] A bag has 30 balls: 10 red, 12 white, and 8 black. Find P(red or black), P(neither red nor black), and P(not white).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(10+8)/30 = 3/5; 12/30 = 2/5; 18/30 = 3/5.',
                'options' => [
                    ['3/5, 2/5, 3/5', true],
                    ['3/5, 1/5, 3/5', false],
                    ['2/5, 3/5, 2/5', false],
                    ['3/5, 2/5, 4/5', false],
                ],
            ],
            [
                'name' => '[Board S4] Cards marked 11 to 60 are placed in a box. One card is drawn. Find P(perfect square) and P(divisible by 5).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Total = 50. Squares: 16, 25, 36, 49 (4) → 4/50 = 2/25. Multiples of 5: 15,20,...,60 (10) → 10/50 = 1/5.',
                'options' => [
                    ['2/25 and 1/5', true],
                    ['1/10 and 1/5', false],
                    ['2/25 and 9/50', false],
                    ['3/25 and 1/5', false],
                ],
            ],
            [
                'name' => '[Board S4] One card is drawn from a well-shuffled deck of 52 cards. Find P(black card or ace), P(red queen), and P(jack).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Black (26) + red aces (2) = 28/52 = 7/13. Red queen: 2/52 = 1/26. Jack: 4/52 = 1/13.',
                'options' => [
                    ['7/13, 1/26, 1/13', true],
                    ['15/26, 1/26, 1/13', false],
                    ['7/13, 1/13, 1/26', false],
                    ['1/2, 1/26, 1/13', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S4] All queens and jacks are removed from a deck of 52 cards. One card is drawn from the remaining 44 cards. Find P(a king), P(a red card), P(a face card), P(a club).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Kings: 4/44 = 1/11. Red: (26−4)/44 = 22/44 = 1/2. Face: 4 kings → 1/11. Club: (13−2)/44 = 11/44 = 1/4.',
                'options' => [
                    ['1/11, 1/2, 1/11, 1/4', true],
                    ['1/11, 1/2, 3/11, 1/4', false],
                    ['1/13, 1/2, 1/11, 1/4', false],
                    ['1/11, 13/22, 1/11, 1/4', false],
                ],
            ],
            [
                'name' => '[Board S4] Two dice are rolled simultaneously. Find: (i) P(sum is a prime number), (ii) P(sum is a multiple of 3), (iii) P(both numbers are odd).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Prime sums {2,3,5,7,11}: 1+2+4+6+2 = 15/36 = 5/12. Multiple of 3 {3,6,9,12}: 2+5+4+1 = 12/36 = 1/3. Both odd: 3×3 = 9/36 = 1/4.',
                'options' => [
                    ['5/12, 1/3, 1/4', true],
                    ['5/12, 1/4, 1/3', false],
                    ['1/2, 1/3, 1/4', false],
                    ['13/36, 1/3, 1/4', false],
                ],
            ],
            [
                'name' => '[Board S4] Three fair coins are tossed simultaneously. Find: (i) P(3 tails), (ii) P(exactly 1 tail), (iii) P(at least 1 head), (iv) P(at most 2 heads).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Total = 8. (i) 1/8, (ii) 3/8, (iii) 7/8, (iv) 7/8.',
                'options' => [
                    ['1/8, 3/8, 7/8, 7/8', true],
                    ['1/8, 3/8, 3/4, 7/8', false],
                    ['1/8, 1/2, 7/8, 7/8', false],
                    ['1/8, 3/8, 7/8, 3/4', false],
                ],
            ],
            [
                'name' => '[Board S4] A bag contains 15 white balls and x black balls. If the probability of drawing a black ball is thrice that of drawing a white ball, find x.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'x/(15+x) = 3 × 15/(15+x) → x = 45.',
                'options' => [
                    ['45', true],
                    ['30', false],
                    ['60', false],
                    ['25', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S4] Case Study 1 (School Sports Day): A box has 18 footballs, 12 basketballs, and 10 volleyballs. One ball is picked at random. Find: (i) total balls, (ii) P(basketball), (iii) P(not volleyball).',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 40. (ii) 12/40 = 3/10. (iii) 30/40 = 3/4.',
                'options' => [
                    ['40, 3/10, 3/4', true],
                    ['40, 3/10, 1/4', false],
                    ['40, 9/20, 3/4', false],
                    ['38, 3/10, 3/4', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 2 (Quality Check): A factory produces 250 shirts: 220 good, 20 minor defects, 10 major defects. Find: (i) P(good shirt), (ii) P(has any defect), (iii) P(no major defect).',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 220/250 = 0.88. (ii) 30/250 = 0.12. (iii) 240/250 = 0.96.',
                'options' => [
                    ['0.88, 0.12, 0.96', true],
                    ['0.88, 0.08, 0.96', false],
                    ['0.88, 0.12, 0.92', false],
                    ['0.84, 0.16, 0.96', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 3 (Number Wheel): A wheel has 12 equal sectors numbered 1 to 12. Find: (i) P(multiple of 4), (ii) P(number ≤ 6), (iii) P(prime number).',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) {4,8,12} → 3/12 = 1/4. (ii) 6/12 = 1/2. (iii) {2,3,5,7,11} → 5/12.',
                'options' => [
                    ['1/4, 1/2, 5/12', true],
                    ['1/3, 1/2, 5/12', false],
                    ['1/4, 1/2, 1/2', false],
                    ['1/4, 7/12, 5/12', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Probability, Board Set-4', $questionsData);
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
