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

class Class9MathsChapter7ProbabilityBoardSet5Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 5 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 7: The Mathematics of Maybe: Introduction to Probability.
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
                'name' => '[Board S5] Which phrase describes an event with probability 0.1?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '0.1 is close to 0 ⇒ less likely (unlikely).',
                'options' => [
                    ['Less likely', true],
                    ['Certain', false],
                    ['Impossible', false],
                    ['More likely', false],
                ],
            ],
            [
                'name' => '[Board S5] Which phrase describes an event with probability 0.9?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '0.9 is close to 1 ⇒ more likely (very likely).',
                'options' => [
                    ['More likely', true],
                    ['Impossible', false],
                    ['Less likely', false],
                    ['Even chance', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the probability of an event E if it is known that P(not E) = 0.42?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 − 0.42 = 0.58.',
                'options' => [
                    ['0.58', true],
                    ['0.42', false],
                    ['0.52', false],
                    ['0.68', false],
                ],
            ],
            [
                'name' => '[Board S5] In a fair die roll, what is P(getting a 1 or a 6)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2/6 = 1/3.',
                'options' => [
                    ['1/3', true],
                    ['1/6', false],
                    ['1/2', false],
                    ['2/3', false],
                ],
            ],
            [
                'name' => '[Board S5] A number is picked at random from {1, 2, 3, 4, 5, 6, 7, 8, 9, 10}. What is P(odd)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5 odd numbers out of 10 ⇒ 1/2.',
                'options' => [
                    ['1/2', true],
                    ['2/5', false],
                    ['3/5', false],
                    ['1/5', false],
                ],
            ],
            [
                'name' => '[Board S5] A fair coin is tossed once. What is the sample space S?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'S = {H, T}.',
                'options' => [
                    ['{H, T}', true],
                    ['{HH, TT}', false],
                    ['{H}', false],
                    ['{1, 2}', false],
                ],
            ],
            [
                'name' => '[Board S5] A fair coin is tossed twice. What is P(exactly two tails)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '{TT} out of 4 ⇒ 1/4.',
                'options' => [
                    ['1/4', true],
                    ['1/2', false],
                    ['3/4', false],
                    ['1/8', false],
                ],
            ],
            [
                'name' => '[Board S5] A single card is drawn from a standard 52-card deck. What is P(black card)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '26 black cards out of 52 ⇒ 1/2.',
                'options' => [
                    ['1/2', true],
                    ['1/4', false],
                    ['1/13', false],
                    ['3/4', false],
                ],
            ],
            [
                'name' => '[Board S5] A single card is drawn from a standard 52-card deck. What is P(Diamond)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '13 diamonds out of 52 ⇒ 1/4.',
                'options' => [
                    ['1/4', true],
                    ['1/2', false],
                    ['1/13', false],
                    ['1/52', false],
                ],
            ],
            [
                'name' => '[Board S5] A card is drawn from 26 English alphabet cards. What is P(vowel)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A, E, I, O, U → 5/26.',
                'options' => [
                    ['5/26', true],
                    ['21/26', false],
                    ['4/26', false],
                    ['1/5', false],
                ],
            ],
            [
                'name' => '[Board S5] If a batsman hits a boundary 6 times out of 30 balls, what is the experimental probability that he hits a boundary?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6/30 = 1/5 = 0.2.',
                'options' => [
                    ['1/5 (0.2)', true],
                    ['4/5 (0.8)', false],
                    ['1/6', false],
                    ['1/3', false],
                ],
            ],
            [
                'name' => '[Board S5] In the batsman problem above (6 boundaries in 30 balls), what is P(does not hit a boundary)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '24/30 = 4/5 = 0.8.',
                'options' => [
                    ['4/5 (0.8)', true],
                    ['1/5 (0.2)', false],
                    ['3/5 (0.6)', false],
                    ['2/3', false],
                ],
            ],
            [
                'name' => '[Board S5] Which of the following is an example of a random experiment?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Rolling a fair die has known possible outcomes but an unpredictable result.',
                'options' => [
                    ['Rolling a fair 6-sided die', true],
                    ['Calculating 2 + 2', false],
                    ['Checking what day follows Sunday', false],
                    ['Measuring the side of a fixed square', false],
                ],
            ],
            [
                'name' => '[Board S5] If you toss a coin 1000 times, which outcome is most consistent with the Law of Large Numbers?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Relative frequency approaches 0.5 (close to 500 heads).',
                'options' => [
                    ['Close to 500 heads (≈ 0.5)', true],
                    ['Exactly 1000 heads', false],
                    ['Exactly 0 heads', false],
                    ['Close to 100 heads', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the probability of rolling a number divisible by 7 on a standard 6-sided die?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'None of {1, 2, 3, 4, 5, 6} is divisible by 7 ⇒ 0.',
                'options' => [
                    ['0', true],
                    ['1/6', false],
                    ['1/7', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S5] A bag contains 10 equal-sized slips numbered 1 to 10. One slip is drawn. What is P(number > 7)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '{8, 9, 10} → 3/10.',
                'options' => [
                    ['3/10', true],
                    ['7/10', false],
                    ['1/5', false],
                    ['2/5', false],
                ],
            ],
            [
                'name' => '[Board S5] A fair die is rolled once. What is P(not a 5)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5/6.',
                'options' => [
                    ['5/6', true],
                    ['1/6', false],
                    ['2/3', false],
                    ['1/2', false],
                ],
            ],
            [
                'name' => '[Board S5] In a random experiment, the entire group from which a sample is drawn (e.g., all 1500 students in a school) is called the:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 7.2.3: Population.',
                'options' => [
                    ['Population', true],
                    ['Sample', false],
                    ['Event', false],
                    ['Relative frequency', false],
                ],
            ],
            [
                'name' => '[Board S5] Assertion (A): An event is a subset of the sample space S. Reason (R): Every event consists of one or more outcomes selected from all possible outcomes of the experiment.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains A (Section 7.3.2).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S5] Assertion (A): The probability of drawing an Ace from a 52-card deck is 1/4. Reason (R): There are 4 Aces in a standard deck of 52 cards.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (4/52 = 1/13, not 1/4). R is true.',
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
                'name' => '[Board S5] A bag has 3 red, 4 blue, and 5 green balls. One ball is drawn. Find P(red) and P(not blue).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Total = 12. P(red) = 3/12 = 1/4. P(not blue) = 8/12 = 2/3.',
                'options' => [
                    ['1/4 and 2/3', true],
                    ['1/4 and 1/3', false],
                    ['1/3 and 2/3', false],
                    ['5/12 and 2/3', false],
                ],
            ],
            [
                'name' => '[Board S5] A number is chosen at random from 1 to 15. Find P(multiple of 3).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '{3, 6, 9, 12, 15} → 5/15 = 1/3.',
                'options' => [
                    ['1/3', true],
                    ['1/5', false],
                    ['2/5', false],
                    ['4/15', false],
                ],
            ],
            [
                'name' => '[Board S5] A fair coin is tossed 500 times and heads appears 260 times. Find the experimental probability of tails.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Tails = 240/500 = 0.48.',
                'options' => [
                    ['0.48', true],
                    ['0.52', false],
                    ['0.50', false],
                    ['0.46', false],
                ],
            ],
            [
                'name' => '[Board S5] A single die is rolled. Find P(even prime number).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Only {2} is both even and prime ⇒ 1/6.',
                'options' => [
                    ['1/6', true],
                    ['1/2', false],
                    ['1/3', false],
                    ['2/6', false],
                ],
            ],
            [
                'name' => '[Board S5] A spinner has 5 equal sectors labelled A, B, C, D, and E. Find the probability that it lands on a vowel.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Vowels: {A, E} → 2/5 = 0.4.',
                'options' => [
                    ['2/5 (0.4)', true],
                    ['1/5 (0.2)', false],
                    ['3/5 (0.6)', false],
                    ['4/5 (0.8)', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S5] Two fair dice are rolled. Find P(sum = 6) and P(sum = 11).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Sum 6: 5 outcomes → 5/36. Sum 11: {(5,6),(6,5)} → 2/36 = 1/18.',
                'options' => [
                    ['5/36 and 1/18', true],
                    ['1/6 and 1/18', false],
                    ['5/36 and 1/12', false],
                    ['1/9 and 1/18', false],
                ],
            ],
            [
                'name' => '[Board S5] Three coins are tossed simultaneously. Find P(at least 1 head) and P(at most 1 head).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'At least 1 H = 1 − P(TTT) = 7/8. At most 1 H = {TTT, HTT, THT, TTH} = 4/8 = 1/2.',
                'options' => [
                    ['7/8 and 1/2', true],
                    ['7/8 and 3/8', false],
                    ['3/4 and 1/2', false],
                    ['7/8 and 5/8', false],
                ],
            ],
            [
                'name' => '[Board S5] From a well-shuffled deck of 52 cards, find P(black queen) and P(card is a 7 or 8).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Black queens = 2/52 = 1/26. 7s or 8s = 8/52 = 2/13.',
                'options' => [
                    ['1/26 and 2/13', true],
                    ['1/13 and 2/13', false],
                    ['1/26 and 1/13', false],
                    ['1/52 and 2/13', false],
                ],
            ],
            [
                'name' => '[Board S5] A survey of 120 students records favourite sport: Cricket (54), Football (30), Badminton (24), Hockey (12). Find P(Cricket) and P(not Football).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'P(Cricket) = 54/120 = 9/20 = 0.45. P(not Football) = 90/120 = 3/4 = 0.75.',
                'options' => [
                    ['0.45 and 0.75', true],
                    ['0.45 and 0.25', false],
                    ['0.50 and 0.75', false],
                    ['0.40 and 0.75', false],
                ],
            ],
            [
                'name' => '[Board S5] A box has 25 tickets numbered 1 to 25. One ticket is drawn. Find P(prime number).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Primes ≤ 25: {2,3,5,7,11,13,17,19,23} → 9/25.',
                'options' => [
                    ['9/25', true],
                    ['8/25', false],
                    ['10/25', false],
                    ['11/25', false],
                ],
            ],
            [
                'name' => '[Board S5] A coin is tossed and a die is rolled simultaneously. Find P(Head and an even number).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Total = 12. Favourable: {H2, H4, H6} → 3/12 = 1/4.',
                'options' => [
                    ['1/4', true],
                    ['1/2', false],
                    ['1/6', false],
                    ['1/3', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S5] A two-digit number is chosen at random from 10 to 99. Find P(divisible by 5) and P(perfect square).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Total = 90. Multiples of 5: 18/90 = 1/5. Perfect squares: {16,25,36,49,64,81} → 6/90 = 1/15.',
                'options' => [
                    ['1/5 and 1/15', true],
                    ['1/5 and 1/10', false],
                    ['1/9 and 1/15', false],
                    ['1/5 and 7/90', false],
                ],
            ],
            [
                'name' => '[Board S5] Two fair dice are rolled. Find P(both dice show even numbers) and P(sum is a multiple of 4).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Both even: 3×3 = 9/36 = 1/4. Sums 4(3), 8(5), 12(1) = 9/36 = 1/4.',
                'options' => [
                    ['1/4 and 1/4', true],
                    ['1/2 and 1/4', false],
                    ['1/4 and 1/3', false],
                    ['1/6 and 1/4', false],
                ],
            ],
            [
                'name' => '[Board S5] A jar has 3 red, 5 white, and 2 blue balls. Two balls are drawn WITHOUT replacement. Find P(both white) and P(one red and one blue).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Total = 10. P(W,W) = (5/10)(4/9) = 20/90 = 2/9. P(R and B) = (3×2 + 2×3)/90 = 12/90 = 2/15.',
                'options' => [
                    ['2/9 and 2/15', true],
                    ['1/4 and 3/25', false],
                    ['2/9 and 1/15', false],
                    ['5/18 and 2/15', false],
                ],
            ],
            [
                'name' => '[Board S5] A blood-type survey of 200 donors found: O(80), A(60), B(40), AB(20). Find P(type O or A) and estimate how many of 1000 donors have type AB.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'P(O or A) = (80 + 60)/200 = 140/200 = 0.7. Expected AB in 1000 = (20/200) × 1000 = 100.',
                'options' => [
                    ['0.7 and 100 donors', true],
                    ['0.7 and 200 donors', false],
                    ['0.4 and 100 donors', false],
                    ['0.5 and 100 donors', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S5] Case Study 1 (Quality Check in a Factory): In a sample of 250 bulbs, 15 are defective. Estimate how many defective bulbs are expected in a batch of 5000 bulbs.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'P(defective) = 15/250 = 0.06. Expected = 0.06 × 5000 = 300 bulbs.',
                'options' => [
                    ['300 bulbs', true],
                    ['150 bulbs', false],
                    ['250 bulbs', false],
                    ['600 bulbs', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 2 (School Assembly Lucky Draw): A class has 24 girls and 16 boys. One student is chosen at random to lead the assembly. Find P(boy) and P(girl).',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Total = 40. P(boy) = 16/40 = 0.4; P(girl) = 24/40 = 0.6.',
                'options' => [
                    ['0.4 and 0.6', true],
                    ['0.6 and 0.4', false],
                    ['0.5 and 0.5', false],
                    ['0.3 and 0.7', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 3 (Tree Diagram Paths): If a fair coin is tossed 3 times in a row, how many paths appear in the complete tree diagram?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Each step branches into 2 outcomes: 2 × 2 × 2 = 8 paths.',
                'options' => [
                    ['8 paths', true],
                    ['6 paths', false],
                    ['4 paths', false],
                    ['12 paths', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'The Mathematics of Maybe: Introduction to Probability, Board Set-5', $questionsData);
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
