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

class Class5MathsChapter10SymmetricalDesignsBoardSet4Seeder extends Seeder
{
    public function run(): void
    {
        $admin = User::whereHas('profile', fn ($q) => $q->where('type', 3))->first()
            ?? User::find(2);

        $syllabus = Syllabus::firstOrCreate(['name' => 'CBSE/NCERT']);
        $standard = Standard::firstOrCreate(
            ['name' => 'Class 5', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Chapter 10: Symmetrical Designs', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
            ['syllabus_id' => $syllabus->id]
        );

        $secA = 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)';
        $secB = 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)';
        $secC = 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)';
        $secD = 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)';
        $secE = 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)';

        $questions = [
            // Section A: MCQs (Q1-Q18) & Assertion-Reason (Q19-Q20)
            [
                'name' => 'Q1. Which of these letters has BOTH a vertical and a horizontal line of symmetry?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The letter O (like X and H) has both vertical and horizontal lines of symmetry.',
                'options' => [
                    ['O', true],
                    ['E', false],
                    ['T', false],
                    ['N', false],
                ],
            ],
            [
                'name' => 'Q2. Which letter from E, N, X, T, K, V, O has NO line of symmetry?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The letter N has neither a vertical nor a horizontal line of symmetry.',
                'options' => [
                    ['N', true],
                    ['K', false],
                    ['V', false],
                    ['X', false],
                ],
            ],
            [
                'name' => 'Q3. To make a paper cutout of a diya or paper boat (p. 136), you fold the paper along its:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A diya and a paper boat each have a vertical line of symmetry, so you fold the paper along the vertical centre line.',
                'options' => [
                    ['Vertical line of symmetry', true],
                    ['Diagonal corner twice', false],
                    ['Top edge only', false],
                    ['Four random folds', false],
                ],
            ],
            [
                'name' => 'Q4. In making a windmill firki, how many corners of the square are folded towards the centre?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Out of the 8 half-corners created by cutting along the X, every other corner (4 corners) is folded to the centre.',
                'options' => [
                    ['4 corners (every other corner)', true],
                    ['All 8 corners', false],
                    ['2 corners', false],
                    ['1 corner', false],
                ],
            ],
            [
                'name' => 'Q5. A windmill firki has rotational symmetry because it looks the same after:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A firki looks the same after 1/4, 1/2, and 3/4 turns.',
                'options' => [
                    ['1/4, 1/2, and 3/4 turns', true],
                    ['Only 1/2 turn', false],
                    ['Only full turn', false],
                    ['Folding in half', false],
                ],
            ],
            [
                'name' => 'Q6. Which letter looks the same ONLY after a 1/2 turn and a full turn (not 1/4 turn)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both H and I look the same at 1/2 turn and full turn, but not at 1/4 turn.',
                'options' => [
                    ['H', true],
                    ['X', false],
                    ['Y', false],
                    ['A', false],
                ],
            ],
            [
                'name' => 'Q7. Which letter in the table on p. 138 has "No" written in the Rotational symmetry column?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The letter Y does not have rotational symmetry.',
                'options' => [
                    ['Y', true],
                    ['H', false],
                    ['I', false],
                    ['X', false],
                ],
            ],
            [
                'name' => 'Q8. Which digit has BOTH vertical and horizontal lines of reflection symmetry as well as rotational symmetry?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The digit 0 (and 8) has both vertical and horizontal lines of symmetry and 1/2 turn rotational symmetry.',
                'options' => [
                    ['0', true],
                    ['3', false],
                    ['6', false],
                    ['9', false],
                ],
            ],
            [
                'name' => 'Q9. Which 4-digit number has rotational symmetry at a 1/2 turn?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1881 looks identical when rotated by a 1/2 turn.',
                'options' => [
                    ['1881', true],
                    ['1234', false],
                    ['2025', false],
                    ['1357', false],
                ],
            ],
            [
                'name' => 'Q10. How many times does the 2×2 green-and-pink square on p. 139 look the same during one full turn?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'It looks the same at 1/2 turn and at full turn, so 2 times.',
                'options' => [
                    ['2 times', true],
                    ['4 times', false],
                    ['1 time', false],
                    ['8 times', false],
                ],
            ],
            [
                'name' => 'Q11. To make the 8-triangle square on p. 139 look the same after every 1/4 turn using two colours, how many triangles should be in each colour?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 triangles of each colour, alternating around the centre.',
                'options' => [
                    ['4 triangles of each colour', true],
                    ['6 and 2 triangles', false],
                    ['5 and 3 triangles', false],
                    ['7 and 1 triangles', false],
                ],
            ],
            [
                'name' => 'Q12. The 2×2 blue squares + 4 tan triangles design (p. 140) has rotational symmetry at:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Rotating by 1/2 turn maps the design onto itself.',
                'options' => [
                    ['1/2 turn', true],
                    ['1/4 turn', false],
                    ['1/3 turn', false],
                    ['No rotational symmetry', false],
                ],
            ],
            [
                'name' => 'Q13. In the wooden block matching activity (p. 140), the fan-shaped block (iv) matches with:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Block (iv) is already matched in the book to the red half-fan print (e).',
                'options' => [
                    ['Print (e)', true],
                    ['Print (a)', false],
                    ['Print (b)', false],
                    ['Print (c)', false],
                ],
            ],
            [
                'name' => 'Q14. What craft is Rajasthan famous for in "Let Us Explore" (p. 140)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Block printing on fabric using carved wooden blocks.',
                'options' => [
                    ['Block printing on fabric', true],
                    ['Glass blowing', false],
                    ['Ice sculpting', false],
                    ['Origami boats', false],
                ],
            ],
            [
                'name' => 'Q15. How many times does Design A (p. 141) look the same during a full turn?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Design A looks the same every 1/4 turn, so 4 times in a full turn.',
                'options' => [
                    ['4 times', true],
                    ['2 times', false],
                    ['1 time', false],
                    ['3 times', false],
                ],
            ],
            [
                'name' => 'Q16. Which shape on the border of p. 141 has rotational symmetry?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A 6-pointed star (and square, regular hexagon, pinwheel) has rotational symmetry.',
                'options' => [
                    ['6-pointed star', true],
                    ['Scalene triangle', false],
                    ['Irregular quadrilateral', false],
                    ['Letter F', false],
                ],
            ],
            [
                'name' => 'Q17. Which letter has a vertical line of symmetry: E, K, T, or N?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The letter T has a vertical line of symmetry.',
                'options' => [
                    ['T', true],
                    ['E', false],
                    ['K', false],
                    ['N', false],
                ],
            ],
            [
                'name' => 'Q18. Which vegetable block on p. 141 is stamped in alternating horizontal and vertical stripe orientations?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The carved potato halves in part (b) are stamped with alternating horizontal and vertical stripes.',
                'options' => [
                    ['Potato', true],
                    ['Lady’s finger (okra)', false],
                    ['Apple', false],
                    ['Tomato', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): The number 1001 has both reflection symmetry and rotational symmetry. Reason (R): It looks the same when folded vertically or horizontally, and also when rotated by a 1/2 turn.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R correctly explains A.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', false],
                ],
            ],
            [
                'name' => 'Q20. Assertion (A): Every letter of the English alphabet has at least one line of symmetry. Reason (R): The letter N has no line of symmetry.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (not every letter has a line of symmetry), and R is true as a counterexample.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', true],
                ],
            ],

            // Section B: Very Short Answer (VSA) (Q21-Q25)
            [
                'name' => 'Q21. Why can the letter A be cut out by drawing only half of it along a fold?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Because the letter A has a vertical line of symmetry, so its left and right halves are mirror images.',
                'options' => [
                    ['Because A has a vertical line of symmetry', true],
                    ['Because A has no symmetry', false],
                    ['Because A has 4 lines of symmetry', false],
                    ['Because A is a circle', false],
                ],
            ],
            [
                'name' => 'Q22. Name two letters from E, N, X, T, K, V, O that have a horizontal line of symmetry but NO vertical line of symmetry.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'E and K have a horizontal line of symmetry and no vertical line of symmetry.',
                'options' => [
                    ['E and K', true],
                    ['T and V', false],
                    ['X and O', false],
                    ['N and V', false],
                ],
            ],
            [
                'name' => 'Q23. At which turns does a windmill firki look the same as its initial position?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'At 1/4 turn, 1/2 turn, 3/4 turn, and full turn.',
                'options' => [
                    ['1/4, 1/2, 3/4, and full turn', true],
                    ['Only 1/2 and full turn', false],
                    ['Only full turn', false],
                    ['1/3 and 2/3 turn', false],
                ],
            ],
            [
                'name' => 'Q24. Give two examples of 3-digit numbers that have both reflection and rotational symmetry.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Examples: 101 and 808 (also 111, 888, 181, 818).',
                'options' => [
                    ['101 and 808', true],
                    ['123 and 456', false],
                    ['102 and 304', false],
                    ['609 and 906', false],
                ],
            ],
            [
                'name' => 'Q25. Which two half-prints on p. 140 match the paisley block (i) and the lotus block (ii)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Paisley block (i) matches Print (c), and lotus block (ii) matches Print (d).',
                'options' => [
                    ['(i) matches (c); (ii) matches (d)', true],
                    ['(i) matches (a); (ii) matches (b)', false],
                    ['(i) matches (d); (ii) matches (c)', false],
                    ['(i) matches (e); (ii) matches (a)', false],
                ],
            ],

            // Section C: Short Answer (SA) (Q26-Q31)
            [
                'name' => 'Q26. Explain how to cut out the letter H using two folds and why it saves effort.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Fold the paper once vertically and once horizontally into one-fourth. Draw one-fourth of H along the fold, cut, and open. It saves effort because you only draw and cut 1/4 of the letter.',
                'options' => [
                    ['Fold vertically & horizontally into 1/4, draw 1/4 of H, cut, open', true],
                    ['Fold diagonally, draw full H, cut, open', false],
                    ['Draw full H on unfolded paper and cut 4 times', false],
                    ['Fold once vertically and cut only half of H', false],
                ],
            ],
            [
                'name' => 'Q27. Check rotational symmetry for the digits 3, 6, 8, and 0. Which ones have rotational symmetry and which do not?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '8 and 0 have rotational symmetry (at 1/2 turn). 3 and 6 do not look like themselves after a 1/2 turn.',
                'options' => [
                    ['8 and 0 have rotational symmetry; 3 and 6 do not', true],
                    ['3 and 6 have rotational symmetry; 8 and 0 do not', false],
                    ['All four digits have rotational symmetry', false],
                    ['None of the four digits have rotational symmetry', false],
                ],
            ],
            [
                'name' => 'Q28. Look at the 2×2 green-and-pink design on p. 139. Why does it have rotational symmetry at 1/2 turn but not at 1/4 turn?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'At a 1/2 turn (180°), opposite diagonal squares swap places (green onto green, pink onto pink). At a 1/4 turn (90°), green squares land on pink squares, changing the design.',
                'options' => [
                    ['1/2 turn maps opposite same-colour squares; 1/4 turn swaps green and pink', true],
                    ['1/4 turn maps opposite same-colour squares; 1/2 turn swaps colours', false],
                    ['It has 4 identical squares of the same colour', false],
                    ['It has no lines of symmetry at all', false],
                ],
            ],
            [
                'name' => 'Q29. How can you modify the top design on p. 139 (3 triangles + 1 circle) so that it looks the same after a 1/4 turn?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Make all 4 directions around the central circle identical (for example, place a matching triangle and circle on all 4 sides, or 4 identical triangles on all 4 sides).',
                'options' => [
                    ['Make all 4 sides around the centre identical', true],
                    ['Add 1 circle on the left side only', false],
                    ['Remove 1 triangle only', false],
                    ['Shift the centre circle to the right', false],
                ],
            ],
            [
                'name' => 'Q30. What is the difference between Design A and Design B on p. 141 in terms of how they are formed and their symmetry?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Design A is formed by stamping 1 leaf block 4 times at 1/4 turns; Design B has 4 fuller floral motifs arranged at 1/4 turns. Both look the same every 1/4 turn and have both rotational and reflection symmetry.',
                'options' => [
                    ['Both repeat every 1/4 turn and have rotational & reflection symmetry', true],
                    ['Design A has no symmetry; Design B has only reflection', false],
                    ['Design A repeats every 1/2 turn; Design B repeats every 1/3 turn', false],
                    ['Neither design has rotational symmetry', false],
                ],
            ],
            [
                'name' => 'Q31. Explain how vegetable blocks (lady’s finger and potato) are used in Project Work (p. 141) to create symmetrical patterns.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Cut lady’s finger across to get a pentagonal stamp or carve parallel stripes into potato halves, dip in paint, and stamp in repeating symmetrical arrangements.',
                'options' => [
                    ['Cut okra/carve potato, dip in paint, stamp in repeating symmetrical grids', true],
                    ['Boil vegetables and paste them on wall', false],
                    ['Draw vegetables without stamping', false],
                    ['Fold potato slices in half', false],
                ],
            ],

            // Section D: Long Answer (LA) (Q32-Q35)
            [
                'name' => 'Q32. Classify all 7 letters E, N, X, T, K, V, O by their lines of symmetry: (a) vertical only, (b) horizontal only, (c) both vertical and horizontal, (d) neither.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Vertical only: T, V; (b) Horizontal only: E, K; (c) Both: X, O; (d) Neither: N.',
                'options' => [
                    ['(a) T, V; (b) E, K; (c) X, O; (d) N', true],
                    ['(a) E, K; (b) T, V; (c) X, O; (d) N', false],
                    ['(a) T, V; (b) E, N; (c) K, O; (d) X', false],
                    ['(a) X, T; (b) E, K; (c) V, O; (d) N', false],
                ],
            ],
            [
                'name' => 'Q33. Write the 9 steps from p. 137 (summarised into key stages) to make a windmill firki, and explain what happens to its dot during 1/4, 1/2, 3/4, and full turns.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Take a square paper, fold diagonally both ways to form an X, cut halfway along the 4 lines toward the centre, fold every other corner to the centre without pressing flat, and pin through the centre onto a stick/straw. The firki looks the same at 1/4, 1/2, 3/4, and full turns while the dot moves around by quarter turns.',
                'options' => [
                    ['Square → X folds → cut halfway → fold alternate corners → pin; matches at 1/4, 1/2, 3/4, full turn', true],
                    ['Rectangle → 1 fold → cut edges → glue all corners; matches at 1/2 turn only', false],
                    ['Circle → cut cross → tape flat; matches at full turn only', false],
                    ['Square → fold in half → cut one corner; no rotational symmetry', false],
                ],
            ],
            [
                'name' => 'Q34. Explain the rotational symmetry of H, I, X, Y (p. 138) and the numbers 11, 1001, 69, 808. Which ones have ONLY rotational symmetry, and which have BOTH rotational and reflection symmetry?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'H and I have rotational symmetry at 1/2 turn (and reflection symmetry). X has rotational symmetry at 1/4 turn (and reflection symmetry). Y has reflection symmetry only (no rotational symmetry). 69 has ONLY rotational symmetry (1/2 turn). 11, 808, and 1001 have BOTH symmetries.',
                'options' => [
                    ['Only rotational: 69; Both: H, I, X, 11, 808, 1001; Reflection only: Y', true],
                    ['Only rotational: H, I; Both: Y, 69; Reflection only: 1001', false],
                    ['Only rotational: 11, 1001; Both: 69; Reflection only: X', false],
                    ['All of them have both symmetries', false],
                ],
            ],
            [
                'name' => 'Q35. A student designs a square tile divided into 8 triangles (p. 139) and another design made of 4 blue squares + 4 tan triangles (p. 140). Compare their rotational symmetries (turns and number of matches in 1 full turn) and reflection symmetries.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'The 8-triangle square (alternating 2 colours) has 1/4 turn rotational symmetry (matches 4 times in a full turn). The 4-square + 4-triangle design has 1/2 turn rotational symmetry (matches 2 times in a full turn) and 2 lines of reflection symmetry (vertical & horizontal).',
                'options' => [
                    ['8-triangle: 1/4 turn (4 times); 4-square+4-triangle: 1/2 turn (2 times) & 2 reflection lines', true],
                    ['8-triangle: 1/2 turn (2 times); 4-square+4-triangle: 1/4 turn (4 times)', false],
                    ['Both have 1/4 turn symmetry and 0 reflection lines', false],
                    ['Neither has rotational symmetry', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36-Q38)
            [
                'name' => 'Q36. Case Study 1 (Alphabet Cutouts): Prem and Manu want to cut out letters A, H, E, T, N for a banner. Answer: (i) Which letter needs 2 folds (into quarters)? (ii) Which letters need 1 fold (in half)? (iii) Which letter cannot be cut by folding?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) H; (ii) A, E, T; (iii) N.',
                'options' => [
                    ['(i) H; (ii) A, E, T; (iii) N', true],
                    ['(i) A; (ii) H, E, T; (iii) N', false],
                    ['(i) H; (ii) N, E, T; (iii) A', false],
                    ['(i) E; (ii) A, H; (iii) T', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Wooden Block Craft): Five wooden blocks (i) Paisley, (ii) Lotus, (iii) Rosette, (iv) Fan, (v) Stem are printed on cloth. Answer: (i) Which print matches (i)? (ii) Which print matches (v)? (iii) If a block is stamped 4 times at 1/4 turns, what symmetry does the final pattern have?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Print (c); (ii) Print (b); (iii) Rotational symmetry at every 1/4 turn.',
                'options' => [
                    ['(i) Print (c), (ii) Print (b), (iii) Rotational symmetry every 1/4 turn', true],
                    ['(i) Print (a), (ii) Print (d), (iii) Only reflection symmetry', false],
                    ['(i) Print (c), (ii) Print (e), (iii) No symmetry', false],
                    ['(i) Print (b), (ii) Print (c), (iii) Rotational symmetry every 1/2 turn', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Symmetrical Numbers): Students explore 2-, 3-, and 4-digit numbers made from 0, 1, 6, 8, 9. Answer: (i) Give a 2-digit number with both symmetries. (ii) Give a 2-digit number with rotational symmetry only. (iii) Give a 4-digit number with both symmetries.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 11 or 88; (ii) 69 or 96; (iii) 1001 or 8008 or 1881.',
                'options' => [
                    ['(i) 11, (ii) 69, (iii) 1001', true],
                    ['(i) 69, (ii) 11, (iii) 1234', false],
                    ['(i) 16, (ii) 88, (iii) 8008', false],
                    ['(i) 11, (ii) 88, (iii) 6009', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Symmetrical Designs, Board Set-4', $questions);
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
