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

class Class5MathsChapter10SymmetricalDesignsBoardSet5Seeder extends Seeder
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
                'name' => 'Q1. Which of the following letters has a vertical line of symmetry?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The letter A has a vertical line of symmetry.',
                'options' => [
                    ['A', true],
                    ['E', false],
                    ['K', false],
                    ['N', false],
                ],
            ],
            [
                'name' => 'Q2. How many lines of symmetry does the letter X have (among vertical and horizontal)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The letter X has both vertical and horizontal lines of symmetry (2 lines).',
                'options' => [
                    ['2 (vertical and horizontal)', true],
                    ['1 (vertical only)', false],
                    ['1 (horizontal only)', false],
                    ['0', false],
                ],
            ],
            [
                'name' => 'Q3. Which border design on p. 136 can be cut out by folding paper in half?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A butterfly (like diya, boat, kite, umbrella) has a vertical line of symmetry.',
                'options' => [
                    ['Butterfly', true],
                    ['Digit 6', false],
                    ['Letter N', false],
                    ['Digit 2', false],
                ],
            ],
            [
                'name' => 'Q4. In making a windmill firki, after folding the square diagonally both ways, you cut along the "X":',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'You stop cutting about halfway to the centre.',
                'options' => [
                    ['About halfway to the centre', true],
                    ['Completely across the paper', false],
                    ['Along the outer square edge', false],
                    ['Only along one line', false],
                ],
            ],
            [
                'name' => 'Q5. If a firki looks the same after a 1/4 turn, how many quarter turns make one full turn?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 quarter turns (1/4 + 1/4 + 1/4 + 1/4 = 1) make a full turn.',
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['3', false],
                    ['8', false],
                ],
            ],
            [
                'name' => 'Q6. Which letter looks the same after a 1/2 turn: H, Y, A, or T?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'H looks the same after a 1/2 turn; Y, A, and T look upside down.',
                'options' => [
                    ['H', true],
                    ['Y', false],
                    ['A', false],
                    ['T', false],
                ],
            ],
            [
                'name' => 'Q7. Which letter looks the same after a 1/4 turn?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The four-way cross X looks the same after every 1/4 turn.',
                'options' => [
                    ['X', true],
                    ['H', false],
                    ['I', false],
                    ['Y', false],
                ],
            ],
            [
                'name' => 'Q8. Which digit from 0 to 9 has ONLY a horizontal line of symmetry (in the textbook’s digit strip)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The digit 3 has only a horizontal line of symmetry.',
                'options' => [
                    ['3', true],
                    ['8', false],
                    ['0', false],
                    ['5', false],
                ],
            ],
            [
                'name' => 'Q9. Which 2-digit number has rotational symmetry at a 1/2 turn AND reflection symmetry?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '88 (and 11) has both vertical/horizontal reflection symmetry and 1/2 turn rotational symmetry.',
                'options' => [
                    ['88', true],
                    ['69', false],
                    ['96', false],
                    ['12', false],
                ],
            ],
            [
                'name' => 'Q10. Which 3-digit number has rotational symmetry at a 1/2 turn WITHOUT reflection symmetry?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '906 rotated by 1/2 turn gives 906, and it has no line of reflection symmetry.',
                'options' => [
                    ['906', true],
                    ['808', false],
                    ['101', false],
                    ['123', false],
                ],
            ],
            [
                'name' => 'Q11. The 2×2 green-and-pink square (p. 139) looks the same after a:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'It looks the same after a 1/2 turn, not after a 1/4 turn.',
                'options' => [
                    ['1/2 turn', true],
                    ['1/4 turn', false],
                    ['1/8 turn', false],
                    ['1/3 turn', false],
                ],
            ],
            [
                'name' => 'Q12. In the design on p. 140 (4 blue squares + 4 tan triangles), how many lines of reflection symmetry are there?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'It has 2 lines of reflection symmetry: one vertical and one horizontal.',
                'options' => [
                    ['2', true],
                    ['4', false],
                    ['1', false],
                    ['0', false],
                ],
            ],
            [
                'name' => 'Q13. Wooden block printing is a traditional textile art of:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Rajasthan is famous for traditional wooden block printing.',
                'options' => [
                    ['Rajasthan', true],
                    ['Goa', false],
                    ['Sikkim', false],
                    ['Nagaland', false],
                ],
            ],
            [
                'name' => 'Q14. Which half-print on p. 140 matches the tall leafy stem wooden block (v)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Block (v) matches the green stem half-print (b).',
                'options' => [
                    ['Print (b)', true],
                    ['Print (a)', false],
                    ['Print (d)', false],
                    ['Print (e)', false],
                ],
            ],
            [
                'name' => 'Q15. In Design A (p. 141), the wooden block is used how many times to make the final print?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The wooden block is stamped 4 times.',
                'options' => [
                    ['4 times', true],
                    ['2 times', false],
                    ['3 times', false],
                    ['5 times', false],
                ],
            ],
            [
                'name' => 'Q16. In Design B (p. 141), the design looks the same after every 1/4 turn. What symmetries does it have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Design B has both rotational symmetry and reflection symmetry.',
                'options' => [
                    ['Both rotational and reflection symmetry', true],
                    ['Only rotational symmetry', false],
                    ['Only reflection symmetry', false],
                    ['No symmetry', false],
                ],
            ],
            [
                'name' => 'Q17. Which border shape on p. 141 has 4 lines of reflection symmetry and 1/4 turn rotational symmetry?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A square has 4 lines of reflection symmetry and looks the same every 1/4 turn.',
                'options' => [
                    ['Square', true],
                    ['Pinwheel', false],
                    ['Scalene triangle', false],
                    ['Letter N', false],
                ],
            ],
            [
                'name' => 'Q18. Which two vegetables are used in Project Work (p. 141) to make symmetrical block prints?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Lady’s finger (okra) and potato.',
                'options' => [
                    ['Lady’s finger and potato', true],
                    ['Spinach and peas', false],
                    ['Mango and banana', false],
                    ['Radish and beetroot', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): A four-way cross X has rotational symmetry at a 1/4 turn. Reason (R): All four arms of X are identical and spaced 90° apart.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R explains A.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', false],
                ],
            ],
            [
                'name' => 'Q20. Assertion (A): The letter Y has rotational symmetry at a 1/2 turn. Reason (R): Turning Y by a 1/2 turn makes it point downward instead of upward.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (Y does not look the same at 1/2 turn), and R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', true],
                ],
            ],

            // Section B: Very Short Answer (VSA) (Q21-Q25)
            [
                'name' => 'Q21. Which letters among E, N, X, T, K, V, O have a vertical line of symmetry?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'X, T, V, and O.',
                'options' => [
                    ['X, T, V, O', true],
                    ['E, K, O', false],
                    ['N, T, V', false],
                    ['E, N, X', false],
                ],
            ],
            [
                'name' => 'Q22. What do you observe when you fold a square paper diagonally both ways and open it?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'You see an "X" shape formed by the two diagonal creases.',
                'options' => [
                    ['An "X" shape on the paper', true],
                    ['A circle', false],
                    ['Three parallel lines', false],
                    ['A pentagon', false],
                ],
            ],
            [
                'name' => 'Q23. Does 11 (written as ||) have rotational symmetry, reflection symmetry, or both?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'It has both rotational symmetry (at 1/2 turn) and reflection symmetry.',
                'options' => [
                    ['Both rotational and reflection symmetry', true],
                    ['Only rotational symmetry', false],
                    ['Only reflection symmetry', false],
                    ['Neither symmetry', false],
                ],
            ],
            [
                'name' => 'Q24. How many times does a 1/4-turn symmetrical design look the same in one full turn?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '4 times (at 1/4, 1/2, 3/4, and full turn).',
                'options' => [
                    ['4 times', true],
                    ['2 times', false],
                    ['3 times', false],
                    ['1 time', false],
                ],
            ],
            [
                'name' => 'Q25. Which print on p. 140 matches the round flower rosette block (iii)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Print (a) matches the round flower rosette block (iii).',
                'options' => [
                    ['Print (a)', true],
                    ['Print (b)', false],
                    ['Print (c)', false],
                    ['Print (e)', false],
                ],
            ],

            // Section C: Short Answer (SA) (Q26-Q31)
            [
                'name' => 'Q26. Explain why folding a paper into one-fourth works for cutting out H, while folding in half works for A.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'A has 1 line of symmetry (vertical), so folding in half gives 2 matching halves. H has 2 lines of symmetry (vertical and horizontal), so folding into one-fourth gives 4 matching quarters.',
                'options' => [
                    ['A has 1 line of symmetry (1/2 fold); H has 2 lines (1/4 fold)', true],
                    ['A has 2 lines of symmetry; H has 1 line', false],
                    ['Both A and H have 4 lines of symmetry', false],
                    ['Neither A nor H has a vertical line of symmetry', false],
                ],
            ],
            [
                'name' => 'Q27. Why do H and I look the same after a 1/2 turn, whereas X looks the same after a 1/4 turn?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'H and I have top-bottom and left-right balance only (different width vs height), so they match every 1/2 turn. X has 4 identical arms 90° apart, so it matches every 1/4 turn.',
                'options' => [
                    ['H & I match every 180° (1/2 turn); X has 4 identical arms 90° apart (1/4 turn)', true],
                    ['H & I have 4 identical arms; X has 2 arms', false],
                    ['X only matches at full turn', false],
                    ['H & I match every 1/4 turn too', false],
                ],
            ],
            [
                'name' => 'Q28. Identify the digits from 1, 2, 3, 4, 5, 6, 7, 8, 9, 0 that have reflection symmetry.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'The digits 1 (vertical bar), 3 (horizontal line), 8 (vertical & horizontal), and 0 (vertical & horizontal) have reflection symmetry.',
                'options' => [
                    ['1, 3, 8, 0', true],
                    ['2, 4, 6, 8', false],
                    ['1, 5, 7, 9', false],
                    ['3, 6, 9, 0', false],
                ],
            ],
            [
                'name' => 'Q29. For the 8-triangle square on p. 139, what happens if you colour 4 adjacent triangles in one colour and 4 in the other? Does it look the same every 1/4 turn?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'No, colouring 4 adjacent triangles (one half) in one colour and the other half in the other colour does NOT look the same after a 1/4 or 1/2 turn. You must alternate the two colours around the 8 triangles.',
                'options' => [
                    ['No; you must alternate the two colours around the 8 triangles', true],
                    ['Yes; it looks the same every 1/4 turn', false],
                    ['Yes; it looks the same every 1/2 turn', false],
                    ['No; you must use 8 different colours', false],
                ],
            ],
            [
                'name' => 'Q30. Describe the reflection and rotational symmetry of the 4-square + 4-triangle shape on p. 140.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'It has 2 lines of reflection symmetry (vertical and horizontal) and rotational symmetry at a 1/2 turn.',
                'options' => [
                    ['2 lines of reflection symmetry; rotational symmetry at 1/2 turn', true],
                    ['4 lines of reflection symmetry; rotational symmetry at 1/4 turn', false],
                    ['1 line of reflection symmetry; no rotational symmetry', false],
                    ['No reflection symmetry; rotational symmetry at 1/2 turn', false],
                ],
            ],
            [
                'name' => 'Q31. Look at Design A on p. 141. How many times is the wooden block stamped, and at what turn does Design A repeat?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'The wooden block is stamped 4 times, and Design A looks the same after every 1/4 turn.',
                'options' => [
                    ['Stamped 4 times; looks the same every 1/4 turn', true],
                    ['Stamped 2 times; looks the same every 1/2 turn', false],
                    ['Stamped 8 times; looks the same every 1/8 turn', false],
                    ['Stamped 4 times; only looks the same at full turn', false],
                ],
            ],

            // Section D: Long Answer (LA) (Q32-Q35)
            [
                'name' => 'Q32. Explain how Prem and Manu use lines of symmetry to make "Happy Birthday" letter cutouts, and classify E, N, X, T, K, V, O by horizontal, vertical, and both symmetries.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'They fold paper along a line of symmetry, draw half (or one-fourth for 2 lines), cut, and open. Horizontal: E, X, K, O; Vertical: X, T, V, O; Both: X, O; Neither: N.',
                'options' => [
                    ['Horizontal: E, X, K, O; Vertical: X, T, V, O; Both: X, O; Neither: N', true],
                    ['Horizontal: T, V; Vertical: E, K; Both: N, O', false],
                    ['Horizontal: E, N, K; Vertical: T, V, O; Both: X', false],
                    ['All letters have both horizontal and vertical symmetry', false],
                ],
            ],
            [
                'name' => 'Q33. Describe how to test rotational symmetry of H, I, X, Y and a windmill firki using dots, and summarise which turns preserve each shape.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Mark a dot to track orientation and rotate around the centre. H and I match at 1/2 and full turn; X and the firki match at 1/4, 1/2, 3/4, and full turn; Y matches only at full turn (no rotational symmetry).',
                'options' => [
                    ['H & I: 1/2 & full; X & firki: 1/4, 1/2, 3/4, full; Y: full turn only (No)', true],
                    ['H & I: 1/4 turn; X & firki: 1/2 turn; Y: 1/2 turn', false],
                    ['All of them match at 1/4 turn', false],
                    ['Only Y has rotational symmetry', false],
                ],
            ],
            [
                'name' => 'Q34. For the 2×2 green-and-pink square (p. 139) and the 8-triangle square (p. 139): compare their turns of rotational symmetry, how many times each matches in a full turn, and their reflection symmetry.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'The 2×2 green-pink square matches at 1/2 turn (2 times per full turn) and has 2 diagonal lines of reflection symmetry. The alternating 8-triangle square matches every 1/4 turn (4 times per full turn).',
                'options' => [
                    ['2×2 square: 1/2 turn (2 times), 2 diagonal lines; 8-triangle: 1/4 turn (4 times)', true],
                    ['2×2 square: 1/4 turn (4 times); 8-triangle: 1/2 turn (2 times)', false],
                    ['Both match 2 times in a full turn and have 0 reflection lines', false],
                    ['Neither has rotational symmetry', false],
                ],
            ],
            [
                'name' => 'Q35. Explain how wooden block printing (pp. 140–141) and vegetable block printing (p. 141) demonstrate both reflection and rotational symmetry.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Carved wooden blocks (paisley, lotus, rosette, fan, stem) match symmetric half-prints; stamping a block 4 times at 1/4 turns creates Design A and Design B with both rotational and reflection symmetry. Similarly, okra (pentagonal) and striped potato blocks create repeating symmetrical patterns.',
                'options' => [
                    ['Blocks match symmetric prints; 1/4-turn stamping gives Design A/B; okra & potato form repeating symmetrical patterns', true],
                    ['Block printing only uses random shapes with no symmetry', false],
                    ['Vegetable blocks cannot be rotated', false],
                    ['Wooden blocks are only used once and never rotated', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36-Q38)
            [
                'name' => 'Q36. Case Study 1 (Firki Craft Workshop): Students make windmill firkis from square sheets. Answer: (i) What shape do the two diagonal folds form? (ii) How far along each diagonal do you cut? (iii) After which turns does the firki look the same?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) An "X" shape; (ii) About halfway to the centre; (iii) 1/4, 1/2, 3/4, and full turn.',
                'options' => [
                    ['(i) "X" shape, (ii) Halfway to centre, (iii) 1/4, 1/2, 3/4, full turn', true],
                    ['(i) "+" shape, (ii) All the way to centre, (iii) 1/2 turn only', false],
                    ['(i) Circle, (ii) Quarter way, (iii) Full turn only', false],
                    ['(i) "X" shape, (ii) Along outer edge, (iii) 1/3 turn', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Sorting Symmetrical Designs): Students sort designs into 3 groups (p. 140): Only Rotational, Only Reflection, and Both. Answer: (i) Where does letter A go? (ii) Where does number 69 go? (iii) Where does Design B (p. 141) go?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) A → Only Reflection; (ii) 69 → Only Rotational; (iii) Design B → Both.',
                'options' => [
                    ['(i) Only Reflection, (ii) Only Rotational, (iii) Both', true],
                    ['(i) Only Rotational, (ii) Only Reflection, (iii) Both', false],
                    ['(i) Both, (ii) Only Reflection, (iii) Only Rotational', false],
                    ['(i) Only Reflection, (ii) Both, (iii) Only Rotational', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Border Symmetry Check): On p. 141, students put a tick (✓) for reflection symmetry and a star (*) for rotational symmetry on border shapes. Answer: (i) Does a square get ✓, *, or both? (ii) Does a regular hexagon get ✓, *, or both? (iii) Which shape gets * without ✓?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Both ✓ and *; (ii) Both ✓ and *; (iii) A pinwheel / 3-blade swirl shape.',
                'options' => [
                    ['(i) Both, (ii) Both, (iii) Pinwheel / swirl shape', true],
                    ['(i) Only ✓, (ii) Only *, (iii) Square', false],
                    ['(i) Only *, (ii) Both, (iii) Regular hexagon', false],
                    ['(i) Both, (ii) Only ✓, (iii) Letter T', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Symmetrical Designs, Board Set-5', $questions);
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
