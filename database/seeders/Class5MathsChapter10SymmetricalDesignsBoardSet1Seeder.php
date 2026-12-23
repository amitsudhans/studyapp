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

class Class5MathsChapter10SymmetricalDesignsBoardSet1Seeder extends Seeder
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
                'name' => 'Q1. How many lines of symmetry does the letter A have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The letter A has 1 vertical line of symmetry.',
                'options' => [
                    ['1 vertical line of symmetry', true],
                    ['1 horizontal line of symmetry', false],
                    ['2 lines of symmetry', false],
                    ['0 lines of symmetry', false],
                ],
            ],
            [
                'name' => 'Q2. To cut out the letter H easily, Prem and Manu fold the paper into one-fourth because H has:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The letter H has 2 lines of symmetry (one vertical and one horizontal), so folding into one-fourth allows cutting a quarter of H.',
                'options' => [
                    ['2 lines of symmetry (vertical and horizontal)', true],
                    ['Only 1 vertical line of symmetry', false],
                    ['Only 1 horizontal line of symmetry', false],
                    ['4 lines of symmetry', false],
                ],
            ],
            [
                'name' => 'Q3. Which of the following letters CANNOT be cut out by drawing just half or a quarter of the letter along a fold?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The letter N has no line of reflection symmetry, so it cannot be made by folding in half or a quarter.',
                'options' => [
                    ['N', true],
                    ['E', false],
                    ['T', false],
                    ['V', false],
                ],
            ],
            [
                'name' => 'Q4. Which of the following letters has BOTH vertical and horizontal lines of symmetry?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both X and O have both vertical and horizontal lines of symmetry.',
                'options' => [
                    ['X', true],
                    ['E', false],
                    ['T', false],
                    ['V', false],
                ],
            ],
            [
                'name' => 'Q5. Which letter has a horizontal line of symmetry but NOT a vertical line of symmetry?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The letter E has a horizontal line of symmetry through its middle bar, but no vertical line of symmetry.',
                'options' => [
                    ['E', true],
                    ['T', false],
                    ['V', false],
                    ['O', false],
                ],
            ],
            [
                'name' => 'Q6. When making a windmill firki from a square paper, you cut along the four lines of the "X" shape and fold:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Every other (alternate) corner is folded towards the centre and pinned.',
                'options' => [
                    ['Every other corner towards the centre', true],
                    ['All 8 corners outward', false],
                    ['Only 1 corner to the centre', false],
                    ['Two adjacent corners to one edge', false],
                ],
            ],
            [
                'name' => 'Q7. A windmill firki looks the same after which turns?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A 4-blade firki looks the same after 1/4, 1/2, 3/4, and a full turn.',
                'options' => [
                    ['1/4, 1/2, 3/4, and full turn', true],
                    ['Only at full turn', false],
                    ['Only at 1/2 and full turn', false],
                    ['Only at 1/3 and 2/3 turn', false],
                ],
            ],
            [
                'name' => 'Q8. At what turn does the letter H first look the same when rotated?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The letter H has rotational symmetry at a 1/2 turn (half turn).',
                'options' => [
                    ['1/2 turn', true],
                    ['1/4 turn', false],
                    ['1/3 turn', false],
                    ['Only at full turn', false],
                ],
            ],
            [
                'name' => 'Q9. Which of the following letters does NOT have rotational symmetry before a full turn?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The letter Y looks the same only after a full turn, so it does not have rotational symmetry.',
                'options' => [
                    ['Y', true],
                    ['H', false],
                    ['I', false],
                    ['X', false],
                ],
            ],
            [
                'name' => 'Q10. Which digit among 3, 4, 7, 8 has both rotational symmetry and reflection symmetry?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The digit 8 has both reflection symmetry (vertical & horizontal) and rotational symmetry (1/2 turn).',
                'options' => [
                    ['8', true],
                    ['3', false],
                    ['4', false],
                    ['7', false],
                ],
            ],
            [
                'name' => 'Q11. The numbers 11 and 1001 (written with straight vertical 1s) have:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both 11 and 1001 have both rotational symmetry (1/2 turn) and reflection symmetry.',
                'options' => [
                    ['Both rotational and reflection symmetry', true],
                    ['Only rotational symmetry', false],
                    ['Only reflection symmetry', false],
                    ['Neither symmetry', false],
                ],
            ],
            [
                'name' => 'Q12. A 2×2 square design with green top-left & bottom-right and pink top-right & bottom-left looks the same after:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'After a 1/2 turn, green stays on green and pink stays on pink; after a 1/4 turn, the colours swap.',
                'options' => [
                    ['1/2 turn, but not 1/4 turn', true],
                    ['1/4 turn, but not 1/2 turn', false],
                    ['Every 1/4 turn', false],
                    ['Neither 1/4 nor 1/2 turn', false],
                ],
            ],
            [
                'name' => 'Q13. How many times does a design with 1/4 turn rotational symmetry look the same during one full turn?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'It looks the same at 1/4, 2/4 (1/2), 3/4, and 4/4 (full turn) — 4 times in total.',
                'options' => [
                    ['4 times', true],
                    ['2 times', false],
                    ['3 times', false],
                    ['8 times', false],
                ],
            ],
            [
                'name' => 'Q14. Block printing with carved wooden blocks on fabric is a famous traditional craft of which Indian state?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'As described in "Let Us Explore", block printing is a traditional craft of Rajasthan.',
                'options' => [
                    ['Rajasthan', true],
                    ['Kerala', false],
                    ['Assam', false],
                    ['Himachal Pradesh', false],
                ],
            ],
            [
                'name' => 'Q15. In the wooden block matching activity (p. 140), the paisley block (i) matches with which half-print?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The paisley wooden block (i) matches the teal half-paisley print (c).',
                'options' => [
                    ['Print (c)', true],
                    ['Print (a)', false],
                    ['Print (b)', false],
                    ['Print (d)', false],
                ],
            ],
            [
                'name' => 'Q16. In Print A (p. 141), a single leaf-like wooden block is stamped 4 times around a centre. After what turn does Design A look the same?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Design A looks the same after every 1/4 turn.',
                'options' => [
                    ['Every 1/4 turn', true],
                    ['Only 1/2 turn', false],
                    ['Only full turn', false],
                    ['Every 1/3 turn', false],
                ],
            ],
            [
                'name' => 'Q17. Which vegetables are shown in the Project Work (p. 141) to make symmetrical block prints?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Lady’s finger (okra) and potato are shown for vegetable block printing.',
                'options' => [
                    ['Lady’s finger (okra) and potato', true],
                    ['Carrot and cucumber', false],
                    ['Tomato and brinjal', false],
                    ['Cabbage and spinach', false],
                ],
            ],
            [
                'name' => 'Q18. Which of these shapes from the border of p. 136 has a vertical line of symmetry?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The diya, paper boat, tree, kite, and umbrella each have a vertical line of symmetry.',
                'options' => [
                    ['Paper boat', true],
                    ['Digit 2', false],
                    ['Letter N', false],
                    ['Letter J', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): The letter O has both reflection symmetry and rotational symmetry. Reason (R): O looks the same when folded along a vertical or horizontal line, and also when rotated by 1/2 turn.',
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
                'name' => 'Q20. Assertion (A): A windmill firki has rotational symmetry only at a 1/2 turn. Reason (R): A firki has 4 identical blades arranged evenly around the centre pin.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (a firki looks the same at 1/4, 1/2, and 3/4 turns, not only 1/2 turn), and R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', true],
                ],
            ],

            // Section B: Very Short Answer (VSA) (Q21-Q25)
            [
                'name' => 'Q21. Among the letters E, N, X, T, K, V, O, list the letters that have a vertical line of symmetry.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'The letters with a vertical line of symmetry are X, T, V, and O.',
                'options' => [
                    ['X, T, V, O', true],
                    ['E, N, K, O', false],
                    ['E, X, K, O', false],
                    ['N, T, K, V', false],
                ],
            ],
            [
                'name' => 'Q22. Among the letters E, N, X, T, K, V, O, list the letters that have a horizontal line of symmetry.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'The letters with a horizontal line of symmetry are E, X, K, and O.',
                'options' => [
                    ['E, X, K, O', true],
                    ['X, T, V, O', false],
                    ['E, N, T, V', false],
                    ['E, K, T, V', false],
                ],
            ],
            [
                'name' => 'Q23. Which two letters from E, N, X, T, K, V, O have both vertical and horizontal lines of symmetry?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'X and O have both vertical and horizontal lines of symmetry.',
                'options' => [
                    ['X and O', true],
                    ['E and K', false],
                    ['T and V', false],
                    ['N and X', false],
                ],
            ],
            [
                'name' => 'Q24. Does the four-way cross X (from p. 138) have rotational symmetry? At which turns does it look the same?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Yes, it has rotational symmetry and looks the same at 1/4, 1/2, 3/4, and full turn.',
                'options' => [
                    ['Yes, at 1/4, 1/2, 3/4, and full turn', true],
                    ['No, only at full turn', false],
                    ['Yes, only at 1/2 turn', false],
                    ['Yes, only at 1/3 turn', false],
                ],
            ],
            [
                'name' => 'Q25. Which digit among 0 to 9 has a horizontal line of symmetry (and not a vertical one) in the chapter’s digit strip?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'The digit 3 has a horizontal line of symmetry, whereas 0 and 8 have both vertical and horizontal.',
                'options' => [
                    ['3', true],
                    ['6', false],
                    ['9', false],
                    ['4', false],
                ],
            ],

            // Section C: Short Answer (SA) (Q26-Q31)
            [
                'name' => 'Q26. Describe the four steps used to cut out the letter A using reflection symmetry.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '1. Fold a paper in half. 2. Draw half of the letter A along the fold. 3. Cut along the outline. 4. Open the paper to see the full letter A.',
                'options' => [
                    ['Fold in half, draw half of A along fold, cut outline, open paper', true],
                    ['Fold into one-fourth, draw full A, cut outline, open paper', false],
                    ['Fold diagonally, cut X, pin the centre, open paper', false],
                    ['Draw full A without folding, cut half, fold twice', false],
                ],
            ],
            [
                'name' => 'Q27. Explain why the letter H is folded into one-fourth instead of one-half when making a paper cutout.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'The letter H has two lines of symmetry (one vertical and one horizontal), so folding once vertically and once horizontally lets you draw just one-fourth of H and cut it out.',
                'options' => [
                    ['H has 2 lines of symmetry (vertical and horizontal), so 1/4 suffices', true],
                    ['H has no line of symmetry, so it needs 4 folds', false],
                    ['H has 4 lines of symmetry like a circle', false],
                    ['H only has a diagonal line of symmetry', false],
                ],
            ],
            [
                'name' => 'Q28. Check rotational symmetry for the four shapes on p. 138: H, I (vertical bar), X (cross), and Y.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'H: Yes, at 1/2 turn; I: Yes, at 1/2 turn; X: Yes, at 1/4 turn; Y: No (only full turn).',
                'options' => [
                    ['H (Yes, 1/2), I (Yes, 1/2), X (Yes, 1/4), Y (No)', true],
                    ['H (Yes, 1/4), I (Yes, 1/4), X (Yes, 1/2), Y (Yes, 1/2)', false],
                    ['H (No), I (Yes, 1/2), X (Yes, 1/4), Y (Yes, 1/3)', false],
                    ['H (Yes, 1/2), I (No), X (Yes, 1/2), Y (No)', false],
                ],
            ],
            [
                'name' => 'Q29. Give one example each of a 2-digit, 3-digit, and 4-digit number that has both rotational and reflection symmetry.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Examples: 11 or 88 (2-digit), 808 or 101 (3-digit), and 1001 or 8008 (4-digit).',
                'options' => [
                    ['11 (2-digit), 808 (3-digit), 1001 (4-digit)', true],
                    ['12 (2-digit), 123 (3-digit), 1234 (4-digit)', false],
                    ['69 (2-digit), 609 (3-digit), 6009 (4-digit)', false],
                    ['25 (2-digit), 305 (3-digit), 4005 (4-digit)', false],
                ],
            ],
            [
                'name' => 'Q30. Look at the design on p. 140 made of a 2×2 blue square grid with two tan triangles on the left and two on the right. Does it have reflection symmetry, rotational symmetry, or both?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'It has both: vertical and horizontal lines of reflection symmetry, and rotational symmetry at a 1/2 turn.',
                'options' => [
                    ['Both reflection symmetry (2 lines) and rotational symmetry (1/2 turn)', true],
                    ['Only reflection symmetry, no rotational symmetry', false],
                    ['Only rotational symmetry at 1/4 turn', false],
                    ['Neither reflection nor rotational symmetry', false],
                ],
            ],
            [
                'name' => 'Q31. Match the wooden blocks (p. 140) to their half-prints: (i) Paisley, (ii) Lotus, (iii) Round rosette, (v) Leafy stem.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(i) → (c), (ii) → (d), (iii) → (a), (v) → (b).',
                'options' => [
                    ['(i)-(c), (ii)-(d), (iii)-(a), (v)-(b)', true],
                    ['(i)-(a), (ii)-(b), (iii)-(c), (v)-(d)', false],
                    ['(i)-(d), (ii)-(c), (iii)-(b), (v)-(a)', false],
                    ['(i)-(c), (ii)-(a), (iii)-(d), (v)-(b)', false],
                ],
            ],

            // Section D: Long Answer (LA) (Q32-Q35)
            [
                'name' => 'Q32. Explain how to make a windmill firki from a square sheet of paper and describe what happens to the dot on the firki after 1/4, 1/2, 3/4, and full turns.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Fold the square diagonally both ways to make an X, cut halfway along the 4 lines toward the centre, fold every other corner gently to the centre, and pin it to a stick. After 1/4, 1/2, 3/4, and full turns, the firki looks the same (only the dot moves 90° each quarter turn).',
                'options' => [
                    ['Fold diagonals for X, cut halfway, fold alternate corners & pin; looks same at 1/4, 1/2, 3/4, full turn', true],
                    ['Fold into quarters, cut edges, glue all 4 corners flat; looks same only at 1/2 turn', false],
                    ['Cut circle, fold in half, pin edge; looks same only at full turn', false],
                    ['Fold diagonals, cut all the way through, tape corners; has no rotational symmetry', false],
                ],
            ],
            [
                'name' => 'Q33. For the design at the top of p. 139 (3 triangles pointing out and 1 circle on the right around a central circle): (a) Does it have rotational symmetry? (b) How can you modify it to look the same after 1/2 turn? (c) How can you modify it to look the same after 1/4 turn?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) No, it does not have rotational symmetry. (b) Add a matching circle on the left side (opposite the right circle) so it has 1/2 turn symmetry. (c) Replace/add matching circles and triangles on all 4 sides equally so it looks the same every 1/4 turn.',
                'options' => [
                    ['(a) No; (b) Add matching circle on the left; (c) Make all 4 sides identical', true],
                    ['(a) Yes, at 1/4 turn; (b) Remove all triangles; (c) Keep only 1 circle', false],
                    ['(a) Yes, at 1/2 turn; (b) Add 1 triangle on top; (c) Remove centre circle', false],
                    ['(a) No; (b) Remove all circles; (c) Add 2 circles on the right', false],
                ],
            ],
            [
                'name' => 'Q34. Study the 8-triangle square on p. 139. How should you colour it with two colours so that it looks the same after every 1/4 turn? How many times does it look the same in a full turn, and does it have reflection symmetry?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Colour the 8 triangles alternately with the two colours (4 of colour 1, 4 of colour 2, alternating around the centre). It looks the same 4 times during a full turn (every 1/4 turn). If coloured with mirror pairs, it can also have 4 lines of reflection symmetry (or 0 if pinwheel-alternating).',
                'options' => [
                    ['Alternate the two colours around the 8 triangles; looks same 4 times in a full turn', true],
                    ['Colour top 4 one colour and bottom 4 the other; looks same 4 times', false],
                    ['Colour all 8 triangles the same; looks same 2 times', false],
                    ['Colour 1 triangle only; looks same 4 times', false],
                ],
            ],
            [
                'name' => 'Q35. Compare Design A and Design B on p. 141 made with wooden blocks: how many times is the block stamped for A, at what turn do A and B look the same, and what symmetries does B have?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'For Design A, the wooden block is stamped 4 times. Both Design A and Design B look the same after every 1/4 turn. Design B has both rotational symmetry and reflection symmetry.',
                'options' => [
                    ['A stamped 4 times; both look same every 1/4 turn; B has both symmetries', true],
                    ['A stamped 2 times; A looks same every 1/2 turn; B has only reflection symmetry', false],
                    ['A stamped 8 times; B looks same every 1/2 turn; B has no reflection symmetry', false],
                    ['A stamped 4 times; neither has rotational symmetry', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36-Q38)
            [
                'name' => 'Q36. Case Study 1 (Birthday Wall Cutouts): Prem and Manu cut out letters from E, N, X, T, K, V, O for Lali’s birthday. Answer: (i) Which letters can be cut by folding once vertically? (ii) Which letters can be cut by folding into quarters? (iii) Which letter cannot be cut using any fold?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) X, T, V, O; (ii) X, O (both vertical and horizontal symmetry); (iii) N.',
                'options' => [
                    ['(i) X, T, V, O; (ii) X, O; (iii) N', true],
                    ['(i) E, K, O; (ii) X, T; (iii) V', false],
                    ['(i) T, V; (ii) E, K; (iii) O', false],
                    ['(i) N, X, T; (ii) O; (iii) E', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Symmetry in Digits): Look at the digits 1, 2, 3, 4, 5, 6, 7, 8, 9, 0 in the chapter. Answer: (i) Name two digits with both reflection and rotational symmetry. (ii) Does 1001 have reflection symmetry, rotational symmetry, or both? (iii) Does 69 have rotational symmetry at 1/2 turn?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 8 and 0 (also 1 as a straight bar); (ii) Both; (iii) Yes, rotating 69 by 1/2 turn gives 69 (rotational symmetry without reflection symmetry).',
                'options' => [
                    ['(i) 8 and 0; (ii) Both; (iii) Yes, at 1/2 turn', true],
                    ['(i) 3 and 4; (ii) Only reflection; (iii) No', false],
                    ['(i) 8 and 0; (ii) Only rotational; (iii) No', false],
                    ['(i) 2 and 5; (ii) Neither; (iii) Yes, at 1/4 turn', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Rajasthan Block Printing): An artisan uses carved wooden blocks to stamp symmetrical patterns on cloth. Answer: (i) Which print matches the lotus block (ii)? (ii) Which print matches the rosette block (iii)? (iii) Why are carved blocks useful for symmetrical textile designs?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Print (d); (ii) Print (a); (iii) Stamping a symmetrical block or rotating a block by 1/4 turns repeats the exact motif cleanly and quickly.',
                'options' => [
                    ['(i) Print (d); (ii) Print (a); (iii) Repeats identical motifs cleanly across fabric', true],
                    ['(i) Print (b); (ii) Print (c); (iii) Removes all symmetry', false],
                    ['(i) Print (e); (ii) Print (d); (iii) Only works on paper, not fabric', false],
                    ['(i) Print (d); (ii) Print (c); (iii) Creates random non-repeating shapes', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Symmetrical Designs, Board Set-1', $questions);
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
