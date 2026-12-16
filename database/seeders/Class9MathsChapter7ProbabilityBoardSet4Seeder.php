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

class Class9MathsChapter7ProbabilityBoardSet4Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 4 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 7: The Mathematics of Maybe: Introduction to Probability.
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
                'name' => '[Board S4] A bag has 10 balls all coloured blue. What is P(drawing a blue ball)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10/10 = 1 (certain event).',
                'options' => [
                    ['1', true],
                    ['0', false],
                    ['0.5', false],
                    ['0.1', false],
                ],
            ],
            [
                'name' => '[Board S4] A bag has 10 balls all coloured blue. What is P(drawing a red ball)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '0/10 = 0 (impossible event).',
                'options' => [
                    ['0', true],
                    ['1', false],
                    ['0.1', false],
                    ['0.5', false],
                ],
            ],
            [
                'name' => '[Board S4] If P(rain tomorrow) = 0.25, what is P(no rain tomorrow)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 − 0.25 = 0.75.',
                'options' => [
                    ['0.75', true],
                    ['0.25', false],
                    ['0.5', false],
                    ['1.25', false],
                ],
            ],
            [
                'name' => '[Board S4] The sum of the probabilities of all elementary outcomes in a sample space is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Always equal to 1.',
                'options' => [
                    ['1', true],
                    ['0', false],
                    ['0.5', false],
                    ['Depends on n(S)', false],
                ],
            ],
            [
                'name' => '[Board S4] A single card is drawn from a well-shuffled deck of 52 cards. What is P(Ace)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 Aces out of 52 ⇒ 4/52 = 1/13.',
                'options' => [
                    ['1/13', true],
                    ['1/4', false],
                    ['1/52', false],
                    ['2/13', false],
                ],
            ],
            [
                'name' => '[Board S4] A single card is drawn from a standard deck of 52 cards. What is P(Spade)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '13 Spades out of 52 ⇒ 13/52 = 1/4.',
                'options' => [
                    ['1/4', true],
                    ['1/13', false],
                    ['1/2', false],
                    ['1/52', false],
                ],
            ],
            [
                'name' => '[Board S4] Which of the following events is the MOST likely?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Compare: 0.85 > 0.5 > 0.25 > 0.05.',
                'options' => [
                    ['P(E) = 0.85', true],
                    ['P(E) = 0.50', false],
                    ['P(E) = 0.25', false],
                    ['P(E) = 0.05', false],
                ],
            ],
            [
                'name' => '[Board S4] Which of the following numbers represents a 25% chance?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '25/100 = 1/4 = 0.25.',
                'options' => [
                    ['0.25 (or 1/4)', true],
                    ['0.025', false],
                    ['2.5', false],
                    ['0.75', false],
                ],
            ],
            [
                'name' => '[Board S4] A day of the week is chosen at random. What is P(day starts with S)?',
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
                'name' => '[Board S4] A month of the year is chosen at random. What is P(month starts with J)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'January, June, July → 3/12 = 1/4.',
                'options' => [
                    ['1/4', true],
                    ['1/6', false],
                    ['1/3', false],
                    ['1/12', false],
                ],
            ],
            [
                'name' => '[Board S4] A fair die is rolled once. What is P(a number less than 1)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'No face is less than 1 ⇒ 0.',
                'options' => [
                    ['0', true],
                    ['1/6', false],
                    ['1', false],
                    ['5/6', false],
                ],
            ],
            [
                'name' => '[Board S4] A fair die is rolled once. What is P(a number less than or equal to 6)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'All 6 faces satisfy this ⇒ 6/6 = 1.',
                'options' => [
                    ['1', true],
                    ['5/6', false],
                    ['1/6', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S4] In a class of 30 students, 18 are girls and 12 are boys. One student is chosen at random. What is P(girl)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '18/30 = 3/5 = 0.6.',
                'options' => [
                    ['3/5 (0.6)', true],
                    ['2/5 (0.4)', false],
                    ['1/2 (0.5)', false],
                    ['2/3', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the probability of choosing a random letter from "INDIA" that is a vowel?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Vowels: I, I, A → 3/5.',
                'options' => [
                    ['3/5', true],
                    ['2/5', false],
                    ['1/5', false],
                    ['4/5', false],
                ],
            ],
            [
                'name' => '[Board S4] When a fair coin is tossed twice, what is P(no heads)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Only {TT} out of 4 ⇒ 1/4.',
                'options' => [
                    ['1/4', true],
                    ['1/2', false],
                    ['3/4', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S4] When rolling two dice, how many outcomes are in the sample space S?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6 × 6 = 36.',
                'options' => [
                    ['36', true],
                    ['12', false],
                    ['18', false],
                    ['6', false],
                ],
            ],
            [
                'name' => '[Board S4] When two dice are rolled, what is the probability of getting a sum of 12?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Only {(6,6)} out of 36 ⇒ 1/36.',
                'options' => [
                    ['1/36', true],
                    ['1/18', false],
                    ['1/12', false],
                    ['1/6', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the probability that an event happens if its odds are "even chance"?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Even chance = 0.5 (50%).',
                'options' => [
                    ['0.5 (50%)', true],
                    ['0.25 (25%)', false],
                    ['0.75 (75%)', false],
                    ['1 (100%)', false],
                ],
            ],
            [
                'name' => '[Board S4] Assertion (A): In a single toss of a fair coin, heads and tails are equally likely. Reason (R): A fair coin is unbiased and symmetrical with P(H) = P(T) = 1/2.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains A (p. 164).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S4] Assertion (A): Drawing a ball from a box of 5 green and 7 red balls gives equally likely colour outcomes. Reason (R): There are more red balls than green balls in the box.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (P(G) = 5/12 ≠ P(R) = 7/12). R is true.',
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
                'name' => '[Board S4] A bag contains 5 red, 8 white, and 7 green marbles. One is drawn at random. Find P(white) and P(not green).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Total = 20. P(white) = 8/20 = 2/5. P(not green) = 13/20.',
                'options' => [
                    ['2/5 and 13/20', true],
                    ['2/5 and 7/20', false],
                    ['1/4 and 13/20', false],
                    ['8/20 and 12/20', false],
                ],
            ],
            [
                'name' => '[Board S4] A card is drawn from a well-shuffled 52-card deck. Find P(King of Hearts) and P(Queen).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'P(King of Hearts) = 1/52. P(Queen) = 4/52 = 1/13.',
                'options' => [
                    ['1/52 and 1/13', true],
                    ['1/13 and 1/52', false],
                    ['1/26 and 1/13', false],
                    ['1/52 and 1/4', false],
                ],
            ],
            [
                'name' => '[Board S4] A fair die is rolled once. Find P(factor of 6).',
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
            [
                'name' => '[Board S4] Two coins are tossed simultaneously. Find P(at most one tail).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Favourable: {HH, HT, TH} → 3/4.',
                'options' => [
                    ['3/4', true],
                    ['1/2', false],
                    ['1/4', false],
                    ['2/3', false],
                ],
            ],
            [
                'name' => '[Board S4] In a box of 100 bulbs, 8 are defective. One bulb is picked at random. Find P(non-defective).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Non-defective = 92/100 = 0.92.',
                'options' => [
                    ['0.92', true],
                    ['0.08', false],
                    ['0.82', false],
                    ['0.90', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S4] A box contains discs numbered 1 to 90. One disc is drawn at random. Find P(two-digit number) and P(number divisible by 10).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Two-digit numbers: 10 to 90 (81 discs) ⇒ 81/90 = 9/10. Divisible by 10: 9 discs ⇒ 9/90 = 1/10.',
                'options' => [
                    ['9/10 and 1/10', true],
                    ['8/9 and 1/10', false],
                    ['9/10 and 1/9', false],
                    ['4/5 and 1/10', false],
                ],
            ],
            [
                'name' => '[Board S4] A fair die is thrown 200 times with frequencies: 1(32), 2(36), 3(28), 4(34), 5(40), 6(30). Find experimental P(even) and P(greater than 4).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Even = 36 + 34 + 30 = 100/200 = 0.5. Greater than 4 = 40 + 30 = 70/200 = 0.35.',
                'options' => [
                    ['0.5 and 0.35', true],
                    ['0.5 and 0.30', false],
                    ['0.45 and 0.35', false],
                    ['0.5 and 0.20', false],
                ],
            ],
            [
                'name' => '[Board S4] A coin is tossed 3 times. Find P(exactly 1 head) and P(at least 1 tail).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Exactly 1 H: {HTT, THT, TTH} = 3/8. At least 1 T = 1 − P(HHH) = 1 − 1/8 = 7/8.',
                'options' => [
                    ['3/8 and 7/8', true],
                    ['1/2 and 7/8', false],
                    ['3/8 and 3/4', false],
                    ['1/4 and 7/8', false],
                ],
            ],
            [
                'name' => '[Board S4] Two fair dice are rolled. Find P(sum = 9) and P(product = 12).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Sum 9: {(3,6),(4,5),(5,4),(6,3)} = 4/36 = 1/9. Product 12: {(2,6),(3,4),(4,3),(6,2)} = 4/36 = 1/9.',
                'options' => [
                    ['1/9 and 1/9', true],
                    ['1/9 and 1/12', false],
                    ['1/6 and 1/9', false],
                    ['1/12 and 1/12', false],
                ],
            ],
            [
                'name' => '[Board S4] In a 52-card deck, one card is drawn at random. Find P(red king) and P(neither heart nor spade).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Red kings = 2/52 = 1/26. Neither heart nor spade = diamonds + clubs = 26/52 = 1/2.',
                'options' => [
                    ['1/26 and 1/2', true],
                    ['1/13 and 1/2', false],
                    ['1/26 and 1/4', false],
                    ['1/52 and 1/2', false],
                ],
            ],
            [
                'name' => '[Board S4] A bag contains 12 balls, x of which are black. If P(black) = 1/4, find x.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'x/12 = 1/4 ⇒ x = 3.',
                'options' => [
                    ['3', true],
                    ['4', false],
                    ['6', false],
                    ['2', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S4] A bag contains 12 balls, x of which are white. If 6 more white balls are added, the probability of drawing a white ball doubles. Find x.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(x + 6)/18 = 2 × (x/12) = x/6 ⇒ x + 6 = 3x ⇒ 2x = 6 ⇒ x = 3.',
                'options' => [
                    ['x = 3', true],
                    ['x = 4', false],
                    ['x = 6', false],
                    ['x = 2', false],
                ],
            ],
            [
                'name' => '[Board S4] Two fair dice are rolled. Find P(difference between numbers is 2) and P(both numbers are odd).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Diff 2: (1,3),(2,4),(3,5),(4,6) and reverses = 8/36 = 2/9. Both odd: 3×3 = 9/36 = 1/4.',
                'options' => [
                    ['2/9 and 1/4', true],
                    ['1/9 and 1/4', false],
                    ['2/9 and 1/2', false],
                    ['1/6 and 1/4', false],
                ],
            ],
            [
                'name' => '[Board S4] A carton contains 144 ball pens of which 20 are defective. Nuri buys a pen if it is good. Find P(she buys it) and P(she does not buy it).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Good = 124/144 = 31/36. Defective = 20/144 = 5/36.',
                'options' => [
                    ['31/36 and 5/36', true],
                    ['29/36 and 7/36', false],
                    ['5/36 and 31/36', false],
                    ['31/36 and 1/6', false],
                ],
            ],
            [
                'name' => '[Board S4] A box contains 5 red, 3 blue, and 2 green balls. Two balls are drawn WITHOUT replacement. Find P(both green) and P(first blue, second red).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Total = 10. P(G,G) = (2/10)(1/9) = 2/90 = 1/45. P(B,R) = (3/10)(5/9) = 15/90 = 1/6.',
                'options' => [
                    ['1/45 and 1/6', true],
                    ['1/25 and 3/20', false],
                    ['1/45 and 3/20', false],
                    ['2/45 and 1/6', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S4] Case Study 1 (School Cafeteria Survey): Out of 100 students surveyed, 45 prefer Idli, 35 prefer Dosa, and 20 prefer Upma. Estimate how many of 600 students prefer Dosa.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'P(Dosa) = 35/100 = 0.35. Estimate = 0.35 × 600 = 210 students.',
                'options' => [
                    ['210 students', true],
                    ['270 students', false],
                    ['120 students', false],
                    ['180 students', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 2 (Target Dartboard): A circular target of radius 7 cm sits inside a square board of side 20 cm. A dart hits the board at random. Find P(it hits inside the circle, π = 22/7).',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Circle area = (22/7)×49 = 154 cm². Square area = 400 cm². P = 154/400 = 77/200 = 0.385.',
                'options' => [
                    ['77/200 (0.385)', true],
                    ['154/200 (0.77)', false],
                    ['49/400', false],
                    ['1/2', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 3 (Two-Step Outfit Choice): A student chooses 1 of 4 T-shirts and 1 of 3 caps at random. How many total outfits are in the sample space?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '4 × 3 = 12 outfits.',
                'options' => [
                    ['12', true],
                    ['7', false],
                    ['16', false],
                    ['9', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'The Mathematics of Maybe: Introduction to Probability, Board Set-4', $questionsData);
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
