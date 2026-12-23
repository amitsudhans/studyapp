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

class Class4MathsChapter13TheTransportMuseumBoardSet4Seeder extends Seeder
{
    public function run(): void
    {
        $admin = User::whereHas('profile', fn ($q) => $q->where('type', 3))->first()
            ?? User::find(2);

        $syllabus = Syllabus::firstOrCreate(['name' => 'CBSE/NCERT']);
        $standard = Standard::firstOrCreate(
            ['name' => 'Class 4', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Chapter 13: The Transport Museum', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
            ['syllabus_id' => $syllabus->id]
        );

        $secA = 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)';
        $secB = 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)';
        $secC = 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)';
        $secD = 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)';
        $secE = 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)';

        $questions = [
            // Section A: MCQs (Q1–Q18) & Assertion–Reason (Q19–Q20)
            [
                'name' => 'Q1. What is 5 × 10 equal to?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5 × 10 = 5 Tens = 50.',
                'options' => [
                    ['50', true],
                    ['15', false],
                    ['500', false],
                    ['25', false],
                ],
            ],
            [
                'name' => 'Q2. What is 6 × 15 in the Times-15 table?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(6 × 10) + (6 × 5) = 60 + 30 = 90.',
                'options' => [
                    ['90', true],
                    ['75', false],
                    ['105', false],
                    ['85', false],
                ],
            ],
            [
                'name' => 'Q3. What is 20 × 10?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '20 × 10 = 200.',
                'options' => [
                    ['200', true],
                    ['20', false],
                    ['2000', false],
                    ['100', false],
                ],
            ],
            [
                'name' => 'Q4. What is 38 × 10?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '38 × 10 = 380.',
                'options' => [
                    ['380', true],
                    ['38', false],
                    ['308', false],
                    ['3800', false],
                ],
            ],
            [
                'name' => 'Q5. What is 53 × 10?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '53 × 10 = 530.',
                'options' => [
                    ['530', true],
                    ['53', false],
                    ['503', false],
                    ['5300', false],
                ],
            ],
            [
                'name' => 'Q6. What is 50 × 60?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5 × 6 = 30, so 50 × 60 = 3000.',
                'options' => [
                    ['3000', true],
                    ['300', false],
                    ['110', false],
                    ['30,000', false],
                ],
            ],
            [
                'name' => 'Q7. What is 13 × 30?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '13 × 3 = 39, so 13 × 30 = 390.',
                'options' => [
                    ['390', true],
                    ['39', false],
                    ['330', false],
                    ['430', false],
                ],
            ],
            [
                'name' => 'Q8. What is 24 × 100?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '24 × 100 = 2400.',
                'options' => [
                    ['2400', true],
                    ['240', false],
                    ['2040', false],
                    ['24,000', false],
                ],
            ],
            [
                'name' => 'Q9. What is 19 × 100?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '19 × 100 = 1900.',
                'options' => [
                    ['1900', true],
                    ['190', false],
                    ['1090', false],
                    ['19,000', false],
                ],
            ],
            [
                'name' => 'Q10. What is 15 × 200?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '15 × 2 = 30, so 15 × 200 = 3000.',
                'options' => [
                    ['3000', true],
                    ['300', false],
                    ['1500', false],
                    ['3500', false],
                ],
            ],
            [
                'name' => 'Q11. What is 14 × 100?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '14 × 100 = 1400.',
                'options' => [
                    ['1400', true],
                    ['140', false],
                    ['14,000', false],
                    ['1040', false],
                ],
            ],
            [
                'name' => 'Q12. What is 44 × 10?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '44 × 10 = 440.',
                'options' => [
                    ['440', true],
                    ['44', false],
                    ['4400', false],
                    ['404', false],
                ],
            ],
            [
                'name' => 'Q13. In which Indian state is the Vallam kali (snake-boat race) held (page 196)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 196 mentions the famous snake boat from Kerala (Vallam kali).',
                'options' => [
                    ['Kerala', true],
                    ['Punjab', false],
                    ['Gujarat', false],
                    ['Goa', false],
                ],
            ],
            [
                'name' => 'Q14. What is 600 ÷ 100?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '600 ÷ 100 = 6.',
                'options' => [
                    ['6', true],
                    ['60', false],
                    ['600', false],
                    ['10', false],
                ],
            ],
            [
                'name' => 'Q15. What is 774 ÷ 18?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '18 × 43 = 774, so 774 ÷ 18 = 43.',
                'options' => [
                    ['43', true],
                    ['42', false],
                    ['44', false],
                    ['33', false],
                ],
            ],
            [
                'name' => 'Q16. What is 66 × 22?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '66 × 20 + 66 × 2 = 1320 + 132 = 1452.',
                'options' => [
                    ['1452', true],
                    ['1442', false],
                    ['1352', false],
                    ['1462', false],
                ],
            ],
            [
                'name' => 'Q17. Chilika lake in Odisha is famous for:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 199 states: "It is famous for the Irrawaddy dolphins."',
                'options' => [
                    ['Irrawaddy dolphins', true],
                    ['Snow leopards', false],
                    ['Toy trains', false],
                    ['Brick kilns', false],
                ],
            ],
            [
                'name' => 'Q18. If 1 Aeroplane carries 152 people, how many people can travel in 30 Aeroplanes (page 202)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '30 × 152 = 4560.',
                'options' => [
                    ['4560', true],
                    ['456', false],
                    ['3040', false],
                    ['4120', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 400 ÷ 20 = 20 and 400 ÷ 200 = 2. Reason (R): Dividing by a number 10 times larger makes the quotient 10 times smaller.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true and R is the correct explanation of A.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
            ],
            [
                'name' => 'Q20. Assertion (A): 6 × 14 is half of 6 × 7. Reason (R): 14 is double of 7, so 6 × 14 is double of 6 × 7.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (6 × 14 is double, not half, of 6 × 7), while R is true.',
                'options' => [
                    ['A is false, but R is true', true],
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                ],
            ],

            // Section B: Very Short Answer (Q21–Q25)
            [
                'name' => 'Q21. Solve: (a) 30 × 10 and (b) 80 × 10.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 300; (b) 800.',
                'options' => [
                    ['(a) 300, (b) 800', true],
                    ['(a) 30, (b) 80', false],
                    ['(a) 3000, (b) 8000', false],
                    ['(a) 40, (b) 90', false],
                ],
            ],
            [
                'name' => 'Q22. Solve: (a) 12 × 100 and (b) 22 × 100.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 1200; (b) 2200.',
                'options' => [
                    ['(a) 1200, (b) 2200', true],
                    ['(a) 120, (b) 220', false],
                    ['(a) 1200, (b) 4400', false],
                    ['(a) 1020, (b) 2020', false],
                ],
            ],
            [
                'name' => 'Q23. Solve: (a) 40 ÷ 10 and (b) 400 ÷ 200.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 4; (b) 2.',
                'options' => [
                    ['(a) 4, (b) 2', true],
                    ['(a) 40, (b) 20', false],
                    ['(a) 4, (b) 20', false],
                    ['(a) 40, (b) 2', false],
                ],
            ],
            [
                'name' => 'Q24. Find: (a) 11 × 12 and (b) 13 × 13 (page 201).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 132; (b) 169.',
                'options' => [
                    ['(a) 132, (b) 169', true],
                    ['(a) 122, (b) 169', false],
                    ['(a) 132, (b) 156', false],
                    ['(a) 142, (b) 179', false],
                ],
            ],
            [
                'name' => 'Q25. How many bricks can Kedar\'s kiln make in a 30-day month if it makes 125 bricks per day?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '125 × 30 = 3750 bricks.',
                'options' => [
                    ['3750 bricks', true],
                    ['3650 bricks', false],
                    ['375 bricks', false],
                    ['3250 bricks', false],
                ],
            ],

            // Section C: Short Answer (Q26–Q31)
            [
                'name' => 'Q26. Solve: (a) 39 × 13, (b) 140 × 16, and (c) 89 × 42.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 507; (b) 2240; (c) 3738.',
                'options' => [
                    ['(a) 507, (b) 2240, (c) 3738', true],
                    ['(a) 497, (b) 2240, (c) 3738', false],
                    ['(a) 507, (b) 2140, (c) 3638', false],
                    ['(a) 517, (b) 2240, (c) 3728', false],
                ],
            ],
            [
                'name' => 'Q27. Divide and state quotient and remainder: (a) 807 ÷ 24 and (b) 692 ÷ 33.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 33 R 15; (b) 20 R 32.',
                'options' => [
                    ['(a) 33 R 15, (b) 20 R 32', true],
                    ['(a) 32 R 39, (b) 20 R 32', false],
                    ['(a) 33 R 15, (b) 21 R 1', false],
                    ['(a) 33 R 5, (b) 20 R 22', false],
                ],
            ],
            [
                'name' => 'Q28. Solve: (a) 30 × 100, (b) 50 × 100, and (c) 40 × 50.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 3000; (b) 5000; (c) 2000.',
                'options' => [
                    ['(a) 3000, (b) 5000, (c) 2000', true],
                    ['(a) 300, (b) 500, (c) 200', false],
                    ['(a) 3000, (b) 5000, (c) 4000', false],
                    ['(a) 3000, (b) 4000, (c) 2000', false],
                ],
            ],
            [
                'name' => 'Q29. Solve: (a) 22 × 20, (b) 16 × 100, and (c) 4 × 400 (page 195).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 440; (b) 1600; (c) 1600.',
                'options' => [
                    ['(a) 440, (b) 1600, (c) 1600', true],
                    ['(a) 440, (b) 160, (c) 1600', false],
                    ['(a) 400, (b) 1600, (c) 1200', false],
                    ['(a) 220, (b) 1600, (c) 1600', false],
                ],
            ],
            [
                'name' => 'Q30. Solve: (a) 319 × 26 and (b) 900 ÷ 15.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 8294; (b) 60.',
                'options' => [
                    ['(a) 8294, (b) 60', true],
                    ['(a) 8194, (b) 60', false],
                    ['(a) 8294, (b) 50', false],
                    ['(a) 8284, (b) 45', false],
                ],
            ],
            [
                'name' => 'Q31. Eight people go to Chilika lake. Bus tickets cost ₹60 per person and a 2-hour boat ride for 8 people costs ₹1200. Find: (a) boat cost per person and (b) total cost per person.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 1200 ÷ 8 = ₹150; (b) 60 + 150 = ₹210.',
                'options' => [
                    ['(a) ₹150, (b) ₹210', true],
                    ['(a) ₹120, (b) ₹180', false],
                    ['(a) ₹150, (b) ₹1260', false],
                    ['(a) ₹160, (b) ₹220', false],
                ],
            ],

            // Section D: Long Answer (Q32–Q35)
            [
                'name' => 'Q32. Solve: (a) 237 × 28, (b) 389 × 57, (c) 267 × 38, and (d) 345 × 17.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 6636; (b) 22173; (c) 10146; (d) 5865.',
                'options' => [
                    ['(a) 6636, (b) 22173, (c) 10146, (d) 5865', true],
                    ['(a) 6536, (b) 22173, (c) 10146, (d) 5865', false],
                    ['(a) 6636, (b) 22073, (c) 10046, (d) 5765', false],
                    ['(a) 6636, (b) 22173, (c) 10146, (d) 5855', false],
                ],
            ],
            [
                'name' => 'Q33. Solve: (a) 996 ÷ 45, (b) 304 ÷ 12, (c) 670 ÷ 9, and (d) 658 ÷ 32 (state quotient and remainder for each).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 22 R 6; (b) 25 R 4; (c) 74 R 4; (d) 20 R 18.',
                'options' => [
                    ['(a) 22 R 6, (b) 25 R 4, (c) 74 R 4, (d) 20 R 18', true],
                    ['(a) 22 R 6, (b) 25 R 4, (c) 73 R 13, (d) 20 R 18', false],
                    ['(a) 21 R 51, (b) 25 R 4, (c) 74 R 4, (d) 20 R 8', false],
                    ['(a) 22 R 6, (b) 24 R 16, (c) 74 R 4, (d) 21 R 14', false],
                ],
            ],
            [
                'name' => 'Q34. Construct the complete Times-15 table from 1 × 15 to 10 × 15, and subtract the Times-5 table from it to show the resulting Times-10 table (page 186).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Times-15: 15, 30, 45, 60, 75, 90, 105, 120, 135, 150. Subtracting Times-5 (5, 10, 15, ..., 50) gives Times-10: 10, 20, 30, 40, 50, 60, 70, 80, 90, 100.',
                'options' => [
                    ['Times-15: 15, 30, ..., 150; Difference = Times-10: 10, 20, ..., 100', true],
                    ['Times-15: 15, 25, ..., 105; Difference = Times-5: 5, 10, ..., 50', false],
                    ['Times-15: 15, 30, ..., 150; Difference = Times-20: 20, 40, ..., 200', false],
                    ['Times-15: 10, 25, ..., 145; Difference = Times-10: 10, 20, ..., 100', false],
                ],
            ],
            [
                'name' => 'Q35. Use the partial quotient method (page 191) to divide 324 ÷ 14 (finding toy train coaches for 324 children, 14 per coach). Show the steps and state what should be done with the remainder.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '10 coaches = 140 (184 left); 10 coaches = 140 (44 left); 1 coach = 14 (30 left); 2 coaches = 28 (2 left). Total = 23 full coaches, remainder = 2 children (1 more coach, i.e., 24 coaches needed to seat everyone).',
                'options' => [
                    ['10+10+1+2 = 23 coaches, remainder 2 children (24 coaches needed for all)', true],
                    ['10+10+2 = 22 coaches, remainder 16 children', false],
                    ['10+10+3 = 23 coaches, remainder 0 children', false],
                    ['10+5+5 = 20 coaches, remainder 44 children', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Equal Groups & Multiples of 100): Students find 11 × 100, 11 × 200, 22 × 100, and 22 × 200 (page 194). Answer: (i) What is 11 × 200? (ii) What is 22 × 100? (iii) What is 22 × 200?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 2200. (ii) 2200. (iii) 4400.',
                'options' => [
                    ['(i) 2200, (ii) 2200, (iii) 4400', true],
                    ['(i) 2200, (ii) 1100, (iii) 4400', false],
                    ['(i) 1200, (ii) 2200, (iii) 4400', false],
                    ['(i) 2200, (ii) 2200, (iii) 2200', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Dividing by 10 and 100): A farmer has 600 kg of rice, Manku sees 870 bananas (10 per bunch), and Rukhma Bi shares ₹1000 among 10 grandchildren (pages 197–198). Answer: (i) How many 10 kg sacks hold 600 kg of rice? (ii) How many bunches of 10 bananas does Manku see? (iii) How much does each grandchild get?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 600 ÷ 10 = 60 sacks. (ii) 870 ÷ 10 = 87 bunches. (iii) 1000 ÷ 10 = ₹100.',
                'options' => [
                    ['(i) 60 sacks, (ii) 87 bunches, (iii) ₹100', true],
                    ['(i) 6 sacks, (ii) 87 bunches, (iii) ₹100', false],
                    ['(i) 60 sacks, (ii) 870 bunches, (iii) ₹10', false],
                    ['(i) 60 sacks, (ii) 87 bunches, (iii) ₹10', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (School Trip & Punjab Mail): On a Goa trip, 36 children buy tickets at ₹359 each and 6 teachers buy tickets at ₹899 each. On the Punjab Mail, 24 coaches carry 72 passengers each (pages 198–199). Answer: (i) Total cost of children\'s tickets? (ii) Total cost of teachers\' tickets? (iii) Total passengers on the 24-coach Punjab Mail?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 36 × 359 = ₹12,924. (ii) 6 × 899 = ₹5394. (iii) 24 × 72 = 1728.',
                'options' => [
                    ['(i) ₹12,924, (ii) ₹5394, (iii) 1728', true],
                    ['(i) ₹12,565, (ii) ₹5394, (iii) 1728', false],
                    ['(i) ₹12,924, (ii) ₹5400, (iii) 1628', false],
                    ['(i) ₹12,924, (ii) ₹5394, (iii) 1440', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'The Transport Museum, Board Set-4', $questions);
    }

    private function seedExam(
        Syllabus $syllabus,
        Standard $standard,
        Subject $subject,
        Chapter $chapter,
        User $admin,
        string $examName,
        array $questionsData
    ): void {
        DB::transaction(function () use ($syllabus, $standard, $subject, $chapter, $admin, $examName, $questionsData): void {
            $exam = Exam::updateOrCreate(
                ['name' => $examName, 'subject_id' => $subject->id, 'chapter_id' => $chapter->id],
                ['syllabus_id' => $syllabus->id, 'standard_id' => $standard->id, 'type' => 1, 'duration' => 180, 'status' => 1, 'created_by' => $admin->id, 'total_mark' => 80]
            );

            $questionSync = [];
            foreach ($questionsData as $qData) {
                $question = Question::updateOrCreate(
                    ['name' => $qData['name'], 'standard_id' => $standard->id, 'subject_id' => $subject->id, 'chapter_id' => $chapter->id],
                    ['description' => $qData['description'], 'type' => 1, 'marks' => $qData['marks'], 'status' => 1, 'created_by' => $admin->id, 'solution' => $qData['solution']]
                );

                $options = $qData['options'];
                if (empty($qData['preserve_order'])) {
                    shuffle($options);
                }

                $question->answers()->delete();
                foreach ($options as [$optText, $isCorrect]) {
                    Answer::create(['question_id' => $question->id, 'name' => $optText, 'is_correct' => $isCorrect ? 1 : 0, 'status' => 1]);
                }

                $questionSync[$question->id] = ['status' => 1];
            }

            $exam->questions()->sync($questionSync);
            $exam->standards()->sync([$standard->id => ['status' => 1]]);
            $exam->recalculateTotalMarks();
        });
    }
}
