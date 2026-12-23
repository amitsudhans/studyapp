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

class Class4MathsChapter13TheTransportMuseumBoardSet2Seeder extends Seeder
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
                'name' => 'Q1. What is 2 × 10 equal to?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 × 10 = 2 Tens = 20.',
                'options' => [
                    ['20', true],
                    ['12', false],
                    ['200', false],
                    ['10', false],
                ],
            ],
            [
                'name' => 'Q2. In the Times-15 table (page 186), what is 7 × 15?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(7 × 10) + (7 × 5) = 70 + 35 = 105.',
                'options' => [
                    ['105', true],
                    ['95', false],
                    ['115', false],
                    ['90', false],
                ],
            ],
            [
                'name' => 'Q3. What is 3 × 14 (using 3 × 7 and doubling on page 187)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 × 7 = 21, and double of 21 is 42.',
                'options' => [
                    ['42', true],
                    ['21', false],
                    ['34', false],
                    ['48', false],
                ],
            ],
            [
                'name' => 'Q4. What is 16 × 20 (page 188)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '16 × 2 Tens = 32 Tens = 320.',
                'options' => [
                    ['320', true],
                    ['160', false],
                    ['360', false],
                    ['220', false],
                ],
            ],
            [
                'name' => 'Q5. What is 43 × 60 (page 190)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '43 × 6 = 258, so 43 × 60 = 2580.',
                'options' => [
                    ['2580', true],
                    ['2480', false],
                    ['258', false],
                    ['2680', false],
                ],
            ],
            [
                'name' => 'Q6. What is 70 × 80?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '7 × 8 = 56, so 70 × 80 = 5600.',
                'options' => [
                    ['5600', true],
                    ['560', false],
                    ['56,000', false],
                    ['1500', false],
                ],
            ],
            [
                'name' => 'Q7. What is 39 × 13?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(39 × 10) + (39 × 3) = 390 + 117 = 507.',
                'options' => [
                    ['507', true],
                    ['497', false],
                    ['517', false],
                    ['407', false],
                ],
            ],
            [
                'name' => 'Q8. What is 440 ÷ 22?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '22 × 20 = 440, so 440 ÷ 22 = 20.',
                'options' => [
                    ['20', true],
                    ['2', false],
                    ['22', false],
                    ['40', false],
                ],
            ],
            [
                'name' => 'Q9. What is 27 × 100?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '27 × 100 = 2700.',
                'options' => [
                    ['2700', true],
                    ['270', false],
                    ['27,000', false],
                    ['127', false],
                ],
            ],
            [
                'name' => 'Q10. Given 80 × 50 = 4000, what is 40 × 50 (page 193)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '40 is half of 80, so 40 × 50 = 2000.',
                'options' => [
                    ['2000', true],
                    ['4000', false],
                    ['1000', false],
                    ['200', false],
                ],
            ],
            [
                'name' => 'Q11. What is 14 × 300?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '14 × 3 = 42, so 14 × 300 = 4200.',
                'options' => [
                    ['4200', true],
                    ['420', false],
                    ['3400', false],
                    ['4500', false],
                ],
            ],
            [
                'name' => 'Q12. What is 14 × 500?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '14 × 5 = 70, so 14 × 500 = 7000.',
                'options' => [
                    ['7000', true],
                    ['700', false],
                    ['3500', false],
                    ['1450', false],
                ],
            ],
            [
                'name' => 'Q13. What is 600 ÷ 10?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '600 ÷ 10 = 60.',
                'options' => [
                    ['60', true],
                    ['6', false],
                    ['600', false],
                    ['10', false],
                ],
            ],
            [
                'name' => 'Q14. What is 400 ÷ 200?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 × 200 = 400, so 400 ÷ 200 = 2.',
                'options' => [
                    ['2', true],
                    ['20', false],
                    ['200', false],
                    ['4', false],
                ],
            ],
            [
                'name' => 'Q15. What is 900 ÷ 15?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '15 × 60 = 900, so 900 ÷ 15 = 60.',
                'options' => [
                    ['60', true],
                    ['50', false],
                    ['45', false],
                    ['70', false],
                ],
            ],
            [
                'name' => 'Q16. What is 704 × 11?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '704 × 10 + 704 × 1 = 7040 + 704 = 7744.',
                'options' => [
                    ['7744', true],
                    ['7044', false],
                    ['7704', false],
                    ['7444', false],
                ],
            ],
            [
                'name' => 'Q17. If 1 Car carries 4 people, how many people can travel in 103 Cars (page 202)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '103 × 4 = 412 people.',
                'options' => [
                    ['412', true],
                    ['400', false],
                    ['156', false],
                    ['864', false],
                ],
            ],
            [
                'name' => 'Q18. In the sentence grid on page 200, what is 250 × 4?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '250 × 4 = 1000.',
                'options' => [
                    ['1000', true],
                    ['500', false],
                    ['2500', false],
                    ['100', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 16 × 100 is equal to 4 × 400. Reason (R): Dividing 16 by 4 gives 4, and multiplying 100 by 4 gives 400, so the product stays 1600.',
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
                'name' => 'Q20. Assertion (A): In 324 ÷ 14 = 23 with remainder 2, 23 coaches are enough for all 324 children. Reason (R): 23 coaches seat 322 children, leaving 2 children without seats.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (24 coaches would be needed so the remaining 2 children also get seats), while R is true.',
                'options' => [
                    ['A is false, but R is true', true],
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                ],
            ],

            // Section B: Very Short Answer (Q21–Q25)
            [
                'name' => 'Q21. Solve: (a) 15 × 10 and (b) 19 × 10.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 150; (b) 190.',
                'options' => [
                    ['(a) 150, (b) 190', true],
                    ['(a) 15, (b) 19', false],
                    ['(a) 1500, (b) 1900', false],
                    ['(a) 25, (b) 29', false],
                ],
            ],
            [
                'name' => 'Q22. Solve: (a) 13 × 30 and (b) 70 × 100.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 390; (b) 7000.',
                'options' => [
                    ['(a) 390, (b) 7000', true],
                    ['(a) 39, (b) 700', false],
                    ['(a) 390, (b) 700', false],
                    ['(a) 330, (b) 7000', false],
                ],
            ],
            [
                'name' => 'Q23. Solve: (a) 400 ÷ 2 and (b) 400 ÷ 20.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 200; (b) 20.',
                'options' => [
                    ['(a) 200, (b) 20', true],
                    ['(a) 20, (b) 2', false],
                    ['(a) 200, (b) 2', false],
                    ['(a) 100, (b) 20', false],
                ],
            ],
            [
                'name' => 'Q24. Find: (a) 525 ÷ 5 and (b) 50 × 20.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 105; (b) 1000.',
                'options' => [
                    ['(a) 105, (b) 1000', true],
                    ['(a) 15, (b) 100', false],
                    ['(a) 105, (b) 100', false],
                    ['(a) 115, (b) 1000', false],
                ],
            ],
            [
                'name' => 'Q25. How many ₹5 coins does Chinnu need to pay ₹750 for an amusement park ticket?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '750 ÷ 5 = 150 coins.',
                'options' => [
                    ['150 coins', true],
                    ['15 coins', false],
                    ['375 coins', false],
                    ['75 coins', false],
                ],
            ],

            // Section C: Short Answer (Q26–Q31)
            [
                'name' => 'Q26. Write the Times-15 table from 4 × 15 to 9 × 15.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '60, 75, 90, 105, 120, 135.',
                'options' => [
                    ['60, 75, 90, 105, 120, 135', true],
                    ['60, 70, 85, 100, 115, 130', false],
                    ['55, 75, 95, 105, 125, 135', false],
                    ['60, 75, 90, 115, 125, 140', false],
                ],
            ],
            [
                'name' => 'Q27. Solve: (a) 15 × 14 (toy train seats), (b) 25 × 34, and (c) 68 × 12.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 210; (b) 850; (c) 816.',
                'options' => [
                    ['(a) 210, (b) 850, (c) 816', true],
                    ['(a) 200, (b) 850, (c) 816', false],
                    ['(a) 210, (b) 840, (c) 806', false],
                    ['(a) 224, (b) 750, (c) 816', false],
                ],
            ],
            [
                'name' => 'Q28. Divide and identify the remainder: (a) 508 ÷ 18 and (b) 864 ÷ 26.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 508 ÷ 18 = 28 R 4; (b) 864 ÷ 26 = 33 R 6.',
                'options' => [
                    ['(a) 28 R 4, (b) 33 R 6', true],
                    ['(a) 27 R 22, (b) 33 R 6', false],
                    ['(a) 28 R 4, (b) 32 R 32', false],
                    ['(a) 28 R 2, (b) 33 R 4', false],
                ],
            ],
            [
                'name' => 'Q29. Solve using patterns (page 195): (a) 7 × 500, (b) 7 × 250, and (c) 15 × 200.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 3500; (b) 1750; (c) 3000.',
                'options' => [
                    ['(a) 3500, (b) 1750, (c) 3000', true],
                    ['(a) 3500, (b) 1650, (c) 3000', false],
                    ['(a) 350, (b) 175, (c) 300', false],
                    ['(a) 3000, (b) 1750, (c) 3500', false],
                ],
            ],
            [
                'name' => 'Q30. Solve: (a) 55 × 23 and (b) 66 × 22.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 1265; (b) 1452.',
                'options' => [
                    ['(a) 1265, (b) 1452', true],
                    ['(a) 1255, (b) 1452', false],
                    ['(a) 1265, (b) 1442', false],
                    ['(a) 1165, (b) 1352', false],
                ],
            ],
            [
                'name' => 'Q31. A farmer has 600 kg of rice. How many sacks does he need if each sack holds: (a) 10 kg and (b) 100 kg?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 600 ÷ 10 = 60 sacks; (b) 600 ÷ 100 = 6 sacks.',
                'options' => [
                    ['(a) 60 sacks, (b) 6 sacks', true],
                    ['(a) 6 sacks, (b) 60 sacks', false],
                    ['(a) 600 sacks, (b) 6 sacks', false],
                    ['(a) 30 sacks, (b) 6 sacks', false],
                ],
            ],

            // Section D: Long Answer (Q32–Q35)
            [
                'name' => 'Q32. Calculate 64 × 152 (Vande Bharat Mission, page 196) by splitting 64 into 60 + 4 and 152 into 100 + 50 + 2.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '60×100=6000, 60×50=3000, 60×2=120, 4×100=400, 4×50=200, 4×2=8. Total = 6400 + 3200 + 128 = 9728.',
                'options' => [
                    ['6400 + 3200 + 128 = 9728', true],
                    ['6000 + 3200 + 128 = 9328', false],
                    ['6400 + 3000 + 128 = 9528', false],
                    ['6400 + 3200 + 108 = 9708', false],
                ],
            ],
            [
                'name' => 'Q33. Solve: (a) 267 × 38, (b) 345 × 17, (c) 304 ÷ 12 (with remainder), and (d) 670 ÷ 9 (with remainder).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 10146; (b) 5865; (c) 25 R 4; (d) 74 R 4.',
                'options' => [
                    ['(a) 10146, (b) 5865, (c) 25 R 4, (d) 74 R 4', true],
                    ['(a) 10146, (b) 5865, (c) 24 R 16, (d) 74 R 4', false],
                    ['(a) 10046, (b) 5765, (c) 25 R 4, (d) 73 R 13', false],
                    ['(a) 10146, (b) 5855, (c) 25 R 6, (d) 74 R 2', false],
                ],
            ],
            [
                'name' => 'Q34. Solve: (a) 389 × 57, (b) 692 ÷ 33 (with remainder), (c) 584 ÷ 25 (with remainder), and (d) 974 ÷ 9 (with remainder).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 22173; (b) 20 R 32; (c) 23 R 9; (d) 108 R 2.',
                'options' => [
                    ['(a) 22173, (b) 20 R 32, (c) 23 R 9, (d) 108 R 2', true],
                    ['(a) 22173, (b) 21 R 1, (c) 23 R 9, (d) 108 R 2', false],
                    ['(a) 22073, (b) 20 R 32, (c) 22 R 34, (d) 108 R 2', false],
                    ['(a) 22173, (b) 20 R 32, (c) 23 R 4, (d) 107 R 11', false],
                ],
            ],
            [
                'name' => 'Q35. Match these vehicles with their total passenger capacities (page 202): (a) 75 Cycles, (b) 52 Autos, (c) 103 Cars, (d) 20 Minibuses, (e) 30 Aeroplanes.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 75 Cycles = 75; (b) 52 Autos = 156; (c) 103 Cars = 412; (d) 20 Minibuses = 400; (e) 30 Aeroplanes = 4560.',
                'options' => [
                    ['Cycles: 75, Autos: 156, Cars: 412, Minibuses: 400, Aeroplanes: 4560', true],
                    ['Cycles: 156, Autos: 75, Cars: 400, Minibuses: 412, Aeroplanes: 4560', false],
                    ['Cycles: 75, Autos: 412, Cars: 156, Minibuses: 400, Aeroplanes: 864', false],
                    ['Cycles: 75, Autos: 156, Cars: 412, Minibuses: 864, Aeroplanes: 4560', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Punjab Mail Train): The Punjab Mail first ran on 12 October 1912 with 3 passenger coaches carrying 96 people in total. Today it has 24 coaches carrying 72 passengers each (page 198). Answer: (i) How many passengers travelled per coach in 1912? (ii) How many people can travel in the 24-coach train today? (iii) How many more people can travel today than in 1912?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 96 ÷ 3 = 32. (ii) 24 × 72 = 1728. (iii) 1728 − 96 = 1632.',
                'options' => [
                    ['(i) 32, (ii) 1728, (iii) 1632', true],
                    ['(i) 32, (ii) 1728, (iii) 1696', false],
                    ['(i) 24, (ii) 1628, (iii) 1532', false],
                    ['(i) 32, (ii) 1440, (iii) 1344', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Brick Kiln & Chilika Trip): Kedar\'s kiln makes 125 bricks per day and sells each brick for ₹9. Separately, 8 friends go to Chilika lake spending ₹60 each for a bus ticket and ₹1200 total for a boat ride (page 199). Answer: (i) Bricks made in 30 days? (ii) Monthly earnings from bricks? (iii) Cost per person for the Chilika trip?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 125 × 30 = 3750. (ii) 3750 × 9 = ₹33,750. (iii) 60 + (1200 ÷ 8) = 60 + 150 = ₹210.',
                'options' => [
                    ['(i) 3750, (ii) ₹33,750, (iii) ₹210', true],
                    ['(i) 3750, (ii) ₹33,250, (iii) ₹210', false],
                    ['(i) 3650, (ii) ₹32,850, (iii) ₹150', false],
                    ['(i) 3750, (ii) ₹33,750, (iii) ₹1260', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Constructing Tables): Students arrange pebbles in 5 rows of 15 (split into 10 + 5) and wheels in 6 rows of 14 (split into 7 + 7) on pages 185–188. Answer: (i) Total pebbles in 5 × 15? (ii) Total wheels in 6 × 14? (iii) What is 10 × 15?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 50 + 25 = 75. (ii) 42 + 42 = 84. (iii) 10 × 15 = 150.',
                'options' => [
                    ['(i) 75, (ii) 84, (iii) 150', true],
                    ['(i) 65, (ii) 84, (iii) 150', false],
                    ['(i) 75, (ii) 74, (iii) 150', false],
                    ['(i) 75, (ii) 84, (iii) 105', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'The Transport Museum, Board Set-2', $questions);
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
