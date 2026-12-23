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

class Class5MathsChapter10SymmetricalDesignsBoardSet3Seeder extends Seeder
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
                'name' => 'Q1. Which letter from E, N, X, T, K, V, O has ONLY a horizontal line of symmetry and NOT a vertical one?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both E and K have only a horizontal line of symmetry (among the options, K is the correct choice).',
                'options' => [
                    ['K', true],
                    ['T', false],
                    ['V', false],
                    ['N', false],
                ],
            ],
            [
                'name' => 'Q2. How many folds are needed to cut out the letter A by drawing half of it?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'One fold (folding the paper in half) along the vertical line of symmetry.',
                'options' => [
                    ['1 fold (in half)', true],
                    ['2 folds (into quarters)', false],
                    ['3 folds', false],
                    ['0 folds', false],
                ],
            ],
            [
                'name' => 'Q3. Which of these letters has 2 lines of symmetry?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The letter H (like X and O) has 2 lines of symmetry: vertical and horizontal.',
                'options' => [
                    ['H', true],
                    ['A', false],
                    ['V', false],
                    ['N', false],
                ],
            ],
            [
                'name' => 'Q4. To make a firki, what shape must the starting paper be?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Step 1 of "Let Us Make a Windmill Firki" starts with a square paper.',
                'options' => [
                    ['Square', true],
                    ['Circle', false],
                    ['Pentagon', false],
                    ['Long strip', false],
                ],
            ],
            [
                'name' => 'Q5. What is pushed through the folded corners and centre of the firki into a stick or straw?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Step 8–9: A pin is pushed through the folded corners and centre into a stick or straw.',
                'options' => [
                    ['A pin', true],
                    ['A wooden block', false],
                    ['A ruler', false],
                    ['A rubber band', false],
                ],
            ],
            [
                'name' => 'Q6. Which of the following turns gives the firki its original appearance?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A firki looks the same at 1/4, 1/2, 3/4, and full turns.',
                'options' => [
                    ['3/4 turn', true],
                    ['1/3 turn', false],
                    ['1/5 turn', false],
                    ['1/6 turn', false],
                ],
            ],
            [
                'name' => 'Q7. How many times does the letter H look the same during one full turn?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The letter H looks the same at 1/2 turn and at full turn, i.e., 2 times.',
                'options' => [
                    ['2 times', true],
                    ['4 times', false],
                    ['1 time', false],
                    ['3 times', false],
                ],
            ],
            [
                'name' => 'Q8. How many times does the four-way cross X look the same during one full turn?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'It looks the same at 1/4, 1/2, 3/4, and full turn — 4 times.',
                'options' => [
                    ['4 times', true],
                    ['2 times', false],
                    ['1 time', false],
                    ['8 times', false],
                ],
            ],
            [
                'name' => 'Q9. Which digit from 0 to 9 has NO line of reflection symmetry?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Digits 2, 4, 5, 6, 7, 9 have no line of reflection symmetry.',
                'options' => [
                    ['7', true],
                    ['0', false],
                    ['8', false],
                    ['3', false],
                ],
            ],
            [
                'name' => 'Q10. Which number has BOTH rotational symmetry and reflection symmetry?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1001 looks the same when reflected and when rotated by 1/2 turn.',
                'options' => [
                    ['1001', true],
                    ['1002', false],
                    ['1234', false],
                    ['6009', false],
                ],
            ],
            [
                'name' => 'Q11. Does the 2×2 green-and-pink square (p. 139) look the same after a 1/4 turn?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'No, after a 1/4 turn, the green squares move to the pink positions and vice versa.',
                'options' => [
                    ['No', true],
                    ['Yes', false],
                    ['Only if rotated clockwise', false],
                    ['Only if rotated anticlockwise', false],
                ],
            ],
            [
                'name' => 'Q12. Does the top design on p. 139 (3 triangles + 1 circle on right) have rotational symmetry?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'No, because the circle is only on one side.',
                'options' => [
                    ['No', true],
                    ['Yes, at 1/2 turn', false],
                    ['Yes, at 1/4 turn', false],
                    ['Yes, at 1/3 turn', false],
                ],
            ],
            [
                'name' => 'Q13. In the wooden block matching activity (p. 140), the round rosette block (iii) matches with:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The round rosette block (iii) matches the blue half-rosette print (a).',
                'options' => [
                    ['Print (a)', true],
                    ['Print (b)', false],
                    ['Print (c)', false],
                    ['Print (d)', false],
                ],
            ],
            [
                'name' => 'Q14. In Print A (p. 141), each stamp of the wooden block is rotated by:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The block is stamped 4 times around a centre, rotating by 1/4 turn each time.',
                'options' => [
                    ['1/4 turn', true],
                    ['1/2 turn', false],
                    ['1/3 turn', false],
                    ['1/6 turn', false],
                ],
            ],
            [
                'name' => 'Q15. Which of these border shapes on p. 141 has BOTH reflection and rotational symmetry?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A regular hexagon has 6 lines of reflection symmetry and rotational symmetry.',
                'options' => [
                    ['Regular hexagon', true],
                    ['Letter N', false],
                    ['Digit 4', false],
                    ['Letter Y', false],
                ],
            ],
            [
                'name' => 'Q16. Which vegetable cross-section on p. 141 creates flower-like pentagonal prints?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Lady’s finger (okra) cut across creates pentagonal flower-like block prints.',
                'options' => [
                    ['Lady’s finger (okra)', true],
                    ['Potato', false],
                    ['Onion peel', false],
                    ['Ginger', false],
                ],
            ],
            [
                'name' => 'Q17. Which letter has reflection symmetry along a vertical line: E, K, V, or N?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The letter V has a vertical line of symmetry.',
                'options' => [
                    ['V', true],
                    ['E', false],
                    ['K', false],
                    ['N', false],
                ],
            ],
            [
                'name' => 'Q18. Which of the following 3-digit numbers has rotational symmetry at a 1/2 turn?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '609 rotated by 1/2 turn becomes 609 again.',
                'options' => [
                    ['609', true],
                    ['123', false],
                    ['305', false],
                    ['407', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): Design B on p. 141 has both rotational and reflection symmetry. Reason (R): It looks the same after every 1/4 turn and can also be folded symmetrically across vertical, horizontal, and diagonal lines.',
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
                'name' => 'Q20. Assertion (A): The 2×2 green-and-pink square on p. 139 looks the same after a 1/4 turn. Reason (R): After a 1/4 turn, the green squares move to the positions of the pink squares.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (it does NOT look the same after 1/4 turn because the colours swap), and R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', true],
                ],
            ],

            // Section B: Very Short Answer (VSA) (Q21-Q25)
            [
                'name' => 'Q21. State the number of lines of symmetry for the letters A, H, and N.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'A has 1 line, H has 2 lines, and N has 0 lines of symmetry.',
                'options' => [
                    ['A: 1, H: 2, N: 0', true],
                    ['A: 2, H: 1, N: 1', false],
                    ['A: 1, H: 4, N: 2', false],
                    ['A: 0, H: 2, N: 1', false],
                ],
            ],
            [
                'name' => 'Q22. Why should the pin on a windmill firki not be pushed too tight?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'If the pin is not too tight, the firki can spin freely when the wind blows.',
                'options' => [
                    ['So the windmill spins freely in the wind', true],
                    ['So the paper tears easily', false],
                    ['So the firki stops rotating', false],
                    ['So it loses rotational symmetry', false],
                ],
            ],
            [
                'name' => 'Q23. Give two examples of 2-digit numbers that look the same after a 1/2 turn.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Examples: 11, 69, 96, 88, 00.',
                'options' => [
                    ['11 and 69', true],
                    ['12 and 34', false],
                    ['25 and 47', false],
                    ['10 and 20', false],
                ],
            ],
            [
                'name' => 'Q24. Which two vegetables are shown on p. 141 for making block prints?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Lady’s finger (okra) and potato.',
                'options' => [
                    ['Lady’s finger (okra) and potato', true],
                    ['Tomato and onion', false],
                    ['Carrot and radish', false],
                    ['Peas and cabbage', false],
                ],
            ],
            [
                'name' => 'Q25. Does the letter Y have reflection symmetry? Does it have rotational symmetry?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Y has reflection symmetry (1 vertical line), but does NOT have rotational symmetry.',
                'options' => [
                    ['Reflection: Yes; Rotational: No', true],
                    ['Reflection: No; Rotational: Yes', false],
                    ['Reflection: Yes; Rotational: Yes', false],
                    ['Reflection: No; Rotational: No', false],
                ],
            ],

            // Section C: Short Answer (SA) (Q26-Q31)
            [
                'name' => 'Q26. Sort the letters E, N, X, T, K, V, O into: (i) horizontal symmetry only, (ii) vertical symmetry only, (iii) both.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(i) Horizontal only: E, K; (ii) Vertical only: T, V; (iii) Both: X, O (N has neither).',
                'options' => [
                    ['(i) E, K; (ii) T, V; (iii) X, O', true],
                    ['(i) T, V; (ii) E, K; (iii) N, O', false],
                    ['(i) E, N; (ii) K, V; (iii) T, X', false],
                    ['(i) E, K; (ii) T, N; (iii) V, O', false],
                ],
            ],
            [
                'name' => 'Q27. Explain what rotational symmetry means using the letter H and a windmill firki as examples.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'A shape has rotational symmetry if it looks the same after being turned by less than a full turn. H looks the same at a 1/2 turn, and a firki looks the same at 1/4, 1/2, and 3/4 turns.',
                'options' => [
                    ['Looks same after < 1 full turn: H at 1/2 turn; firki at 1/4, 1/2, 3/4 turns', true],
                    ['Looks same only after folding in half', false],
                    ['Looks same only after 1 full turn', false],
                    ['Changes shape every 1/4 turn', false],
                ],
            ],
            [
                'name' => 'Q28. Look at the 8-triangle square on p. 139. If you colour it with two alternating colours so it looks the same every 1/4 turn, how many triangles have each colour and how many times does it match in a full turn?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '4 triangles of each colour; it looks the same 4 times during a full turn.',
                'options' => [
                    ['4 triangles of each colour; matches 4 times in a full turn', true],
                    ['2 triangles of each colour; matches 2 times', false],
                    ['4 triangles of each colour; matches 2 times', false],
                    ['8 triangles of one colour; matches 1 time', false],
                ],
            ],
            [
                'name' => 'Q29. Explain how Rajasthan artisans use carved wooden blocks to create Print A on p. 141.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'They stamp the carved leaf-shaped wooden block 4 times around a central point, rotating it by 1/4 turn each time so the final print looks the same every 1/4 turn.',
                'options' => [
                    ['Stamp the block 4 times around a centre, rotating 1/4 turn each time', true],
                    ['Stamp the block once and fold the cloth', false],
                    ['Stamp the block 2 times side by side', false],
                    ['Draw freehand without any block', false],
                ],
            ],
            [
                'name' => 'Q30. Identify which of the numbers 11, 69, 808, 1001 have: (i) only rotational symmetry, (ii) both rotational and reflection symmetry.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(i) Only rotational symmetry: 69; (ii) Both symmetries: 11, 808, 1001.',
                'options' => [
                    ['(i) 69; (ii) 11, 808, 1001', true],
                    ['(i) 11; (ii) 69, 808, 1001', false],
                    ['(i) 808; (ii) 11, 69, 1001', false],
                    ['(i) 1001; (ii) 11, 69, 808', false],
                ],
            ],
            [
                'name' => 'Q31. Look at the border shapes on p. 141 (such as square, regular hexagon, 6-pointed star, and pinwheel). Which ones have reflection symmetry, and which have rotational symmetry?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Square, regular hexagon, and 6-pointed star have both reflection and rotational symmetry; a pinwheel has rotational symmetry without reflection symmetry.',
                'options' => [
                    ['Square, hexagon, 6-pointed star have both; pinwheel has rotational only', true],
                    ['Pinwheel has reflection only; square has neither', false],
                    ['Hexagon has rotational only; star has neither', false],
                    ['None of the border shapes have rotational symmetry', false],
                ],
            ],

            // Section D: Long Answer (LA) (Q32-Q35)
            [
                'name' => 'Q32. Explain the difference between reflection symmetry and rotational symmetry with two examples of each from Chapter 10 (letters, digits, or designs).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Reflection symmetry means folding along a line makes two halves match (e.g., A, T, V, digit 3). Rotational symmetry means rotating by less than a full turn makes the shape look the same (e.g., firki at 1/4 turn, 69 at 1/2 turn). Shapes like H, X, O, 8, 1001 have both.',
                'options' => [
                    ['Reflection: halves match on folding (A, 3); Rotational: matches on turning < 1 turn (firki, 69)', true],
                    ['Reflection means turning 360°; Rotational means folding twice', false],
                    ['Reflection only applies to numbers; Rotational only to letters', false],
                    ['Both mean cutting paper without folding or turning', false],
                ],
            ],
            [
                'name' => 'Q33. Write the step-by-step instructions to cut out the letter H by folding paper into one-fourth, and compare it with cutting out the letter A.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'For A (1 vertical line of symmetry): fold in half, draw half of A along fold, cut, open. For H (2 lines of symmetry): fold vertically and horizontally into one-fourth, draw one-fourth of H along the fold, cut, open.',
                'options' => [
                    ['A uses 1 fold (1/2); H uses 2 folds (1/4) because H has both vertical and horizontal symmetry', true],
                    ['A uses 2 folds (1/4); H uses 1 fold (1/2)', false],
                    ['Both A and H use 4 folds', false],
                    ['Neither A nor H can be cut by folding', false],
                ],
            ],
            [
                'name' => 'Q34. For the 2×2 coloured square on p. 139 (green top-left & bottom-right, pink top-right & bottom-left): (a) Does it look the same after 1/2 turn? (b) Does it look the same after 1/4 turn? (c) Does it have reflection symmetry, and where are its lines of symmetry?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Yes, after 1/2 turn. (b) No, after 1/4 turn the colours swap. (c) Yes, it has 2 diagonal lines of reflection symmetry.',
                'options' => [
                    ['(a) Yes; (b) No; (c) Yes, 2 diagonal lines of symmetry', true],
                    ['(a) No; (b) Yes; (c) Yes, 4 lines of symmetry', false],
                    ['(a) Yes; (b) Yes; (c) No lines of symmetry', false],
                    ['(a) No; (b) No; (c) Yes, vertical and horizontal lines', false],
                ],
            ],
            [
                'name' => 'Q35. Describe the traditional Rajasthani block printing activity on pp. 140–141: list the 5 block-to-print matches and explain Design A and Design B’s rotational and reflection symmetries.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Matches: (i)-(c), (ii)-(d), (iii)-(a), (iv)-(e), (v)-(b). Design A (block stamped 4 times) looks the same every 1/4 turn. Design B also looks the same every 1/4 turn and has both rotational and reflection symmetry.',
                'options' => [
                    ['(i)-(c),(ii)-(d),(iii)-(a),(iv)-(e),(v)-(b); A & B repeat every 1/4 turn; B has both symmetries', true],
                    ['(i)-(a),(ii)-(b),(iii)-(c),(iv)-(d),(v)-(e); A repeats every 1/2 turn; B has no symmetry', false],
                    ['(i)-(c),(ii)-(d),(iii)-(b),(iv)-(e),(v)-(a); A stamped 2 times; B has only reflection', false],
                    ['(i)-(e),(ii)-(d),(iii)-(c),(iv)-(b),(v)-(a); neither A nor B repeats', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36-Q38)
            [
                'name' => 'Q36. Case Study 1 (Making Designs with Squares & Triangles): A student arranges 4 blue squares in a 2×2 block and places 2 tan triangles on the left and 2 on the right (p. 140). Answer: (i) How many lines of reflection symmetry does it have? (ii) At what turn does it have rotational symmetry? (iii) Which of the 3 sorting categories does it belong to?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 2 lines (vertical and horizontal); (ii) 1/2 turn; (iii) Designs with both rotational and reflection symmetry.',
                'options' => [
                    ['(i) 2 lines, (ii) 1/2 turn, (iii) Both rotational and reflection symmetry', true],
                    ['(i) 4 lines, (ii) 1/4 turn, (iii) Only rotational symmetry', false],
                    ['(i) 1 line, (ii) No rotational symmetry, (iii) Only reflection symmetry', false],
                    ['(i) 0 lines, (ii) 1/2 turn, (iii) Only rotational symmetry', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Letter Rotation Lab): A class tests H, I, X, and Y by pinning their centres with dots. Answer: (i) Which letter looks the same every 1/4 turn? (ii) Which two letters look the same at 1/2 turn only? (iii) Which letter needs a full turn to look the same?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) X; (ii) H and I; (iii) Y.',
                'options' => [
                    ['(i) X, (ii) H and I, (iii) Y', true],
                    ['(i) H, (ii) X and Y, (iii) I', false],
                    ['(i) I, (ii) H and X, (iii) Y', false],
                    ['(i) X, (ii) I and Y, (iii) H', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Vegetable Block Art): Students cut lady’s finger (okra) and potato halves to stamp repeating patterns on chart paper (p. 141). Answer: (i) Which vegetable gives a pentagonal star-like print? (ii) Which vegetable is carved with parallel stripes? (iii) How can potato prints be arranged to show rotational symmetry?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Lady’s finger (okra); (ii) Potato; (iii) By rotating the striped potato stamp by 1/4 or 1/2 turns in a repeating grid.',
                'options' => [
                    ['(i) Lady’s finger, (ii) Potato, (iii) Rotate stamps by 1/4 or 1/2 turns', true],
                    ['(i) Potato, (ii) Lady’s finger, (iii) Stamp without any rotation', false],
                    ['(i) Lady’s finger, (ii) Carrot, (iii) Fold the potato in half', false],
                    ['(i) Onion, (ii) Potato, (iii) Erase half of every print', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Symmetrical Designs, Board Set-3', $questions);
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
