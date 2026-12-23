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

class Class4MathsChapter7TheCleanestVillageBoardSet5Seeder extends Seeder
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
            ['name' => 'Chapter 7: The Cleanest Village', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => 'Q1. In which state is Asia\'s Cleanest Village, Mawlynnong, located (page 95)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Mawlynnong is in East Khasi Hills, Meghalaya.',
                'options' => [
                    ['Meghalaya', true],
                    ['Assam', false],
                    ['Karnataka', false],
                    ['Delhi', false],
                ],
            ],
            [
                'name' => 'Q2. Using Sapan Dada\'s price list (page 96), what is the cost of 1 kg of radish (₹23) and 1 kg of yam (₹45)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '23 + 45 = ₹68.',
                'options' => [
                    ['₹68', true],
                    ['₹69', false],
                    ['₹58', false],
                    ['₹78', false],
                ],
            ],
            [
                'name' => 'Q3. What is the cost of 1 kg of onion (₹32) and 1 kg of potato (₹37)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '32 + 37 = ₹69.',
                'options' => [
                    ['₹69', true],
                    ['₹68', false],
                    ['₹59', false],
                    ['₹79', false],
                ],
            ],
            [
                'name' => 'Q4. At Udaya Didi\'s store (page 98), if the cost is ₹149 and Paid = ₹500, what is the balance?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '500 − 149 = ₹351.',
                'options' => [
                    ['₹351', true],
                    ['₹361', false],
                    ['₹341', false],
                    ['₹451', false],
                ],
            ],
            [
                'name' => 'Q5. In "A Strange Puzzle!" (page 99), how much do 2 oranges cost at ₹21 each?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 × 21 = ₹42.',
                'options' => [
                    ['₹42', true],
                    ['₹21', false],
                    ['₹63', false],
                    ['₹40', false],
                ],
            ],
            [
                'name' => 'Q6. In the triangle puzzle using 1–6 (page 100), if each side sums to 9 and 5 and 6 are on two midpoints, which number goes in the third midpoint?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The corners are 1, 2, 3 and the midpoints are 4, 5, 6.',
                'options' => [
                    ['4', true],
                    ['3', false],
                    ['2', false],
                    ['1', false],
                ],
            ],
            [
                'name' => 'Q7. What is 24 + 28 (page 101)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '24 + 28 = 52.',
                'options' => [
                    ['52', true],
                    ['42', false],
                    ['54', false],
                    ['62', false],
                ],
            ],
            [
                'name' => 'Q8. What is 438 + 476 (page 102)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '438 + 476 = 914.',
                'options' => [
                    ['914', true],
                    ['814', false],
                    ['904', false],
                    ['924', false],
                ],
            ],
            [
                'name' => 'Q9. What is 38 + 16 (page 103)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '38 + 16 = 54.',
                'options' => [
                    ['54', true],
                    ['44', false],
                    ['64', false],
                    ['52', false],
                ],
            ],
            [
                'name' => 'Q10. What is 185 + 125 (page 104)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '185 + 125 = 310.',
                'options' => [
                    ['310', true],
                    ['300', false],
                    ['210', false],
                    ['320', false],
                ],
            ],
            [
                'name' => 'Q11. What is 438 − 215 (page 106)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '438 − 215 = 223.',
                'options' => [
                    ['223', true],
                    ['233', false],
                    ['213', false],
                    ['243', false],
                ],
            ],
            [
                'name' => 'Q12. What is 310 − 179 (page 107)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '310 − 179 = 131.',
                'options' => [
                    ['131', true],
                    ['141', false],
                    ['231', false],
                    ['121', false],
                ],
            ],
            [
                'name' => 'Q13. In the Wakanda library (page 109), Sumi read 23 pages of Adventures of Feluda (128 pages). How many pages are left?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '128 − 23 = 105 pages.',
                'options' => [
                    ['105', true],
                    ['115', false],
                    ['95', false],
                    ['151', false],
                ],
            ],
            [
                'name' => 'Q14. On the Delhi–Aligarh train (page 110), how many passengers are on the train when it leaves Dadri?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '894 + 158 − 23 + 67 − 75 = 1021.',
                'options' => [
                    ['1021', true],
                    ['1029', false],
                    ['1031', false],
                    ['946', false],
                ],
            ],
            [
                'name' => 'Q15. What is 945 − 19 (page 111c)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '945 − 19 = 926.',
                'options' => [
                    ['926', true],
                    ['924', false],
                    ['936', false],
                    ['916', false],
                ],
            ],
            [
                'name' => 'Q16. In the Number Pair Hunt grid (page 112), what is the SMALLEST difference between two adjacent numbers?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '68 and 54 are vertically adjacent and have difference 68 − 54 = 14.',
                'options' => [
                    ['14 (between 68 and 54)', true],
                    ['23 (between 190 and 167)', false],
                    ['35 (between 225 and 190)', false],
                    ['9 (between 63 and 54 — not adjacent)', false],
                ],
            ],
            [
                'name' => 'Q17. What is 706 − 209 (page 114)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '706 − 209 = 497.',
                'options' => [
                    ['497', true],
                    ['507', false],
                    ['487', false],
                    ['517', false],
                ],
            ],
            [
                'name' => 'Q18. What is 546 − 538 (page 114)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '546 − 538 = 8.',
                'options' => [
                    ['8', true],
                    ['18', false],
                    ['12', false],
                    ['6', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 302 + 588 = 890. Reason (R): 2+8 = 10 Ones (0 Ones, 1 Ten); 0+8+1 = 9 Tens; 3+5 = 8 Hundreds.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R correctly explains A.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', true],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', false],
                ],
            ],
            [
                'name' => 'Q20. Assertion (A): More people were on the train at New Delhi (894) than at Aligarh (1021). Reason (R): 1021 is greater than 894 by 127.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Assertion A is false (Aligarh had more people, 1021 > 894), while Reason R is true.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', false],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', true],
                ],
            ],

            // Section B: VSA (Q21–Q25)
            [
                'name' => 'Q21. Find the cost of: (a) 2 kg onion (₹32/kg) + 2 kg potato (₹37/kg), (b) 1 kg custard apple (₹45) + 1 kg sapota (₹70).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) ₹138, (b) ₹115.',
                'options' => [
                    ['(a) ₹138, (b) ₹115', true],
                    ['(a) ₹69, (b) ₹115', false],
                    ['(a) ₹138, (b) ₹105', false],
                    ['(a) ₹128, (b) ₹125', false],
                ],
            ],
            [
                'name' => 'Q22. Solve: (a) 38 + 16, (b) 83 − 46.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 54, (b) 37.',
                'options' => [
                    ['(a) 54, (b) 37', true],
                    ['(a) 44, (b) 47', false],
                    ['(a) 54, (b) 47', false],
                    ['(a) 64, (b) 37', false],
                ],
            ],
            [
                'name' => 'Q23. Solve: (a) 527 − 264, (b) 639 − 531 (page 108).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 263, (b) 108.',
                'options' => [
                    ['(a) 263, (b) 108', true],
                    ['(a) 253, (b) 118', false],
                    ['(a) 263, (b) 118', false],
                    ['(a) 363, (b) 108', false],
                ],
            ],
            [
                'name' => 'Q24. Solve: (a) 811 + 99, (b) 204 − 10 (page 111c).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 910, (b) 194.',
                'options' => [
                    ['(a) 910, (b) 194', true],
                    ['(a) 900, (b) 194', false],
                    ['(a) 910, (b) 184', false],
                    ['(a) 911, (b) 196', false],
                ],
            ],
            [
                'name' => 'Q25. Solve from page 114: (a) 333 + 666, (b) 842 − 387.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 999, (b) 455.',
                'options' => [
                    ['(a) 999, (b) 455', true],
                    ['(a) 990, (b) 465', false],
                    ['(a) 999, (b) 445', false],
                    ['(a) 1000, (b) 455', false],
                ],
            ],

            // Section C: SA (Q26–Q31)
            [
                'name' => 'Q26. Complete Udaya Didi\'s store entries (page 98): (a) Cost ₹113, Paid ₹150 → Balance ___; (b) Cost ₹435, Paid ₹500 → Balance ___; (c) Paid ₹200, Balance ₹75 → Cost ___.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) ₹37, (b) ₹65, (c) ₹125.',
                'options' => [
                    ['(a) ₹37, (b) ₹65, (c) ₹125', true],
                    ['(a) ₹27, (b) ₹75, (c) ₹135', false],
                    ['(a) ₹37, (b) ₹55, (c) ₹275', false],
                    ['(a) ₹47, (b) ₹65, (c) ₹125', false],
                ],
            ],
            [
                'name' => 'Q27. Solve from page 105: (a) 654 + 95, (b) 476 + 324, (c) 423 + 178.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 749, (b) 800, (c) 601.',
                'options' => [
                    ['(a) 749, (b) 800, (c) 601', true],
                    ['(a) 739, (b) 790, (c) 591', false],
                    ['(a) 749, (b) 810, (c) 611', false],
                    ['(a) 759, (b) 800, (c) 601', false],
                ],
            ],
            [
                'name' => 'Q28. Solve from page 109 (Q5): (a) 763 − 437, (b) 803 − 350, (c) 900 − 328.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 326, (b) 453, (c) 572.',
                'options' => [
                    ['(a) 326, (b) 453, (c) 572', true],
                    ['(a) 336, (b) 553, (c) 672', false],
                    ['(a) 326, (b) 453, (c) 582', false],
                    ['(a) 316, (b) 443, (c) 572', false],
                ],
            ],
            [
                'name' => 'Q29. Solve from page 111d: (a) 435 + 462, (b) 764 − 657, (c) 518 − 209.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 897, (b) 107, (c) 309.',
                'options' => [
                    ['(a) 897, (b) 107, (c) 309', true],
                    ['(a) 887, (b) 117, (c) 319', false],
                    ['(a) 897, (b) 207, (c) 299', false],
                    ['(a) 907, (b) 107, (c) 309', false],
                ],
            ],
            [
                'name' => 'Q30. In the 1–6 triangle puzzle (page 100), show how to place 1, 2, 3, 4, 5, 6 so each side sums to 12, and explain why 13 is not possible.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Put 4, 5, 6 at the corners and 3, 1, 2 in the midpoints: 4+3+5 = 12, 5+1+6 = 12, 6+2+4 = 12. Even using the three largest numbers (4, 5, 6) at the corners only gives a sum of 12 per side, so 13 is impossible.',
                'options' => [
                    ['Corners 4, 5, 6 and mids 3, 1, 2 give 12 per side; 13 is impossible since max corner sum gives 12', true],
                    ['Corners 1, 2, 3 give 13 per side', false],
                    ['Corners 3, 5, 6 give 13 per side', false],
                    ['12 is impossible using 1–6', false],
                ],
            ],
            [
                'name' => 'Q31. Solve from page 114: (a) 105 + 295, (b) 826 + 268, (c) 300 − 45.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 400, (b) 1094, (c) 255.',
                'options' => [
                    ['(a) 400, (b) 1094, (c) 255', true],
                    ['(a) 390, (b) 1084, (c) 265', false],
                    ['(a) 400, (b) 994, (c) 255', false],
                    ['(a) 410, (b) 1094, (c) 245', false],
                ],
            ],

            // Section D: LA (Q32–Q35)
            [
                'name' => 'Q32. Solve all 6 shopping items on page 97 from Sapan Dada\'s cart (page 96): (a) 2 kg beans, (b) 1 kg custard apple + 1 kg sapota, (c) 1 kg onion + 1 kg potato, (d) 1 kg radish + 1 kg yam, (e) 2 kg radish + 2 kg papaya, (f) 2 kg onion + 2 kg potato.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) ₹190, (b) ₹115, (c) ₹69, (d) ₹68, (e) ₹176, (f) ₹138.',
                'options' => [
                    ['₹190, ₹115, ₹69, ₹68, ₹176, ₹138', true],
                    ['₹180, ₹105, ₹59, ₹68, ₹166, ₹118', false],
                    ['₹190, ₹115, ₹69, ₹78, ₹176, ₹128', false],
                    ['₹195, ₹115, ₹69, ₹68, ₹186, ₹138', false],
                ],
            ],
            [
                'name' => 'Q33. Solve all 6 quick-strategy problems on page 111c: (1) 326 + 25, (2) 675 + 5, (3) 410 − 12, (4) 204 − 10, (5) 811 + 99, (6) 945 − 19.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(1) 351, (2) 680, (3) 398, (4) 194, (5) 910, (6) 926.',
                'options' => [
                    ['351, 680, 398, 194, 910, 926', true],
                    ['341, 670, 402, 196, 900, 924', false],
                    ['351, 680, 388, 194, 910, 936', false],
                    ['361, 685, 398, 184, 911, 926', false],
                ],
            ],
            [
                'name' => 'Q34. Solve all 4 Number Pair Hunt questions (pages 112–113) and state how many total adjacent pairs are in the 4×4 grid: (a) total pairs, (b) greatest sum, (c) smallest sum, (d) greatest difference, (e) smallest difference.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 24 pairs; (b) 225 + 190 = 415; (c) 68 + 54 = 122; (d) 321 − 48 = 273; (e) 68 − 54 = 14.',
                'options' => [
                    ['24 pairs; Max sum 415 (225,190); Min sum 122 (68,54); Max diff 273 (321,48); Min diff 14 (68,54)', true],
                    ['16 pairs; Max sum 411; Min sum 135; Max diff 252; Min diff 23', false],
                    ['24 pairs; Max sum 384; Min sum 117; Max diff 273; Min diff 14', false],
                    ['12 pairs; Max sum 415; Min sum 122; Max diff 252; Min diff 35', false],
                ],
            ],
            [
                'name' => 'Q35. Solve all 3 Wakanda Village Library problems (pages 109–110): (a) Rami vs Kesu, (b) Sumi\'s remaining pages in Feluda, and (c) Jaggu\'s remaining pages across all 6 books.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Rami (236) read 20 more pages than Kesu (96+30+90 = 216). (b) Sumi has 128 − 23 = 105 pages left. (c) Total pages = 759; Jaggu read 179 + 96 + 50 = 325, so 759 − 325 = 434 pages left.',
                'options' => [
                    ['(a) Rami by 20 pages; (b) 105 pages left; (c) 434 pages left', true],
                    ['(a) Kesu by 20 pages; (b) 105 pages left; (c) 434 pages left', false],
                    ['(a) Rami by 20 pages; (b) 115 pages left; (c) 424 pages left', false],
                    ['(a) Rami by 30 pages; (b) 95 pages left; (c) 334 pages left', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Strange Puzzle Oranges): Four kids (Krishna ₹50, Sudama ₹100, Mala ₹200, Neela ₹500) buy 2 oranges each at ₹21 per orange (page 99). Answer: (i) How much does each child spend? (ii) How much do all 4 children spend together? (iii) What balance does Mala get from ₹200?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) ₹42 each. (ii) 4 × 42 = ₹168. (iii) 200 − 42 = ₹158.',
                'options' => [
                    ['(i) ₹42, (ii) ₹168, (iii) ₹158', true],
                    ['(i) ₹21, (ii) ₹84, (iii) ₹179', false],
                    ['(i) ₹42, (ii) ₹168, (iii) ₹148', false],
                    ['(i) ₹42, (ii) ₹126, (iii) ₹158', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (School Trip Bus & People): 24 teachers and 438 children from Daisy\'s school join 28 teachers and 476 children from another school for Mawlynnong (pages 101–102). Answer: (i) Total teachers? (ii) Total children? (iii) Total people (teachers + children) going on the trip?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 24 + 28 = 52 teachers. (ii) 438 + 476 = 914 children. (iii) 914 + 52 = 966 people.',
                'options' => [
                    ['(i) 52 teachers, (ii) 914 children, (iii) 966 people', true],
                    ['(i) 52 teachers, (ii) 814 children, (iii) 866 people', false],
                    ['(i) 50 teachers, (ii) 914 children, (iii) 964 people', false],
                    ['(i) 52 teachers, (ii) 914 children, (iii) 956 people', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Delhi–Aligarh Train): 894 passengers board at New Delhi, 158 board & 23 alight at Ghaziabad, 67 board & 75 alight at Dadri, and 1021 alight at Aligarh (pages 110–111). Answer: (i) Were there more passengers in New Delhi or Aligarh? (ii) By how many? (iii) Total passengers who boarded across all stations?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Aligarh (1021 > 894). (ii) 1021 − 894 = 127. (iii) 894 + 158 + 67 = 1119.',
                'options' => [
                    ['(i) Aligarh, (ii) 127, (iii) 1119', true],
                    ['(i) New Delhi, (ii) 127, (iii) 1119', false],
                    ['(i) Aligarh, (ii) 137, (iii) 1021', false],
                    ['(i) Aligarh, (ii) 127, (iii) 1052', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'The Cleanest Village, Board Set-5', $questions);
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
