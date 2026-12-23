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

class Class6MathsChapter9SymmetryBoardSet5Seeder extends Seeder
{
    public function run(): void
    {
        $admin = User::whereHas('profile', fn ($q) => $q->where('type', 3))->first()
            ?? User::find(2);

        if (! $admin) {
            return;
        }

        $syllabus = Syllabus::firstOrCreate(['name' => 'CBSE/NCERT']);
        $standard = Standard::firstOrCreate(
            ['name' => 'Class 6', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Chapter 9: Symmetry', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
            ['syllabus_id' => $syllabus->id]
        );

        $secA = 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)';
        $secB = 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)';
        $secC = 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)';
        $secD = 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)';
        $secE = 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)';

        $questionsData = [
            // Section A: 18 MCQs + 2 Assertion-Reason
            [
                'name' => '[Board S5] Q1. Which of these figures at the start of Chapter 9 has 4 lines of symmetry?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Rangoli', true],
                    ['Butterfly', false],
                    ['Clouds', false],
                    ['Pinwheel', false],
                ],
                'solution' => "Step 1: Solutions page 1 states Rangoli has 4 lines of symmetry.\nAnswer: Rangoli",
            ],
            [
                'name' => '[Board S5] Q2. Another name for a line of symmetry is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Axis of symmetry', true],
                    ['Centre of rotation', false],
                    ['Diameter of a square', false],
                    ['Perimeter', false],
                ],
                'solution' => "Step 1: Summary page 241 defines a line of symmetry or axis of symmetry.\nAnswer: Axis of symmetry",
            ],
            [
                'name' => '[Board S5] Q3. How many times must you fold a square paper to find all 4 of its lines of symmetry (page 220–221)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4 different folds (vertical, horizontal, and 2 diagonals)', true],
                    ['1 fold only', false],
                    ['2 folds only', false],
                    ['8 folds', false],
                ],
                'solution' => "Step 1: Four distinct folds produce the 4 lines of symmetry of a square.\nAnswer: 4 different folds (vertical, horizontal, and 2 diagonals)",
            ],
            [
                'name' => '[Board S5] Q4. On page 219 (Q2), how many lines of symmetry does the L-shaped figure (4th figure) have?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 diagonal line of symmetry', true],
                    ['2 lines of symmetry', false],
                    ['4 lines of symmetry', false],
                    ['0 lines of symmetry', false],
                ],
                'solution' => "Step 1: Solutions page 1 shows 1 diagonal line bisecting the symmetric L-shape.\nAnswer: 1 diagonal line of symmetry",
            ],
            [
                'name' => '[Board S5] Q5. Which of the following shapes has NO line of symmetry?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A paper windmill (page 230)', true],
                    ['An equilateral triangle', false],
                    ['A regular hexagon', false],
                    ['A square', false],
                ],
                'solution' => "Step 1: The paper windmill has rotational symmetry (order 4) but 0 lines of reflection symmetry.\nAnswer: A paper windmill (page 230)",
            ],
            [
                'name' => '[Board S5] Q6. On page 227 (Q7), how many lines of symmetry does the triple-diamond row have?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 (vertical and horizontal)', true],
                    ['1', false],
                    ['4', false],
                    ['6', false],
                ],
                'solution' => "Step 1: Solutions page 5 shows 2 lines of symmetry (vertical through middle diamond, horizontal through all three).\nAnswer: 2 (vertical and horizontal)",
            ],
            [
                'name' => '[Board S5] Q7. A figure has 60° as an angle of symmetry and NO smaller angle of symmetry. What is its order of rotational symmetry?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6', true],
                    ['3', false],
                    ['4', false],
                    ['12', false],
                ],
                'solution' => "Step 1: 360° ÷ 60° = 6.\nAnswer: 6",
            ],
            [
                'name' => '[Board S5] Q8. When square ABCD (page 231) is rotated by 270° clockwise about its centre, vertex A moves to the position of:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['D', true],
                    ['B', false],
                    ['C', false],
                    ['A', false],
                ],
                'solution' => "Step 1: Clockwise turns: 90°→B, 180°→C, 270°→D, 360°→A.\nAnswer: D",
            ],
            [
                'name' => '[Board S5] Q9. If a strip (trapezium, page 232) comes back to its original position ONLY after a 360° rotation, then it:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Does not have rotational symmetry', true],
                    ['Has rotational symmetry of order 2', false],
                    ['Has rotational symmetry of order 4', false],
                    ['Has infinite angles of symmetry', false],
                ],
                'solution' => "Step 1: Rotational symmetry requires an angle strictly between 0° and 360°.\nAnswer: Does not have rotational symmetry",
            ],
            [
                'name' => '[Board S5] Q10. What is the order of rotational symmetry of the F-like modified 4-arm figure on page 233?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 (180° and 360°)', true],
                    ['4', false],
                    ['1', false],
                    ['3', false],
                ],
                'solution' => "Step 1: Bending opposite arms gives 2 angles of symmetry (180° and 360°).\nAnswer: 2 (180° and 360°)",
            ],
            [
                'name' => '[Board S5] Q11. In Q1b on page 235 (Solutions page 10), the C-like cornered figure has angle of symmetry:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['360° only (no rotational symmetry)', true],
                    ['180°, 360°', false],
                    ['90°, 180°, 270°, 360°', false],
                    ['120°, 240°, 360°', false],
                ],
                'solution' => "Step 1: Solutions page 10 gives only 360° for Q1b.\nAnswer: 360° only (no rotational symmetry)",
            ],
            [
                'name' => '[Board S5] Q12. What is the smallest angle of rotational symmetry of a figure with 5 equally spaced radial arms?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['72°', true],
                    ['60°', false],
                    ['90°', false],
                    ['45°', false],
                ],
                'solution' => "Step 1: 360° ÷ 5 = 72°.\nAnswer: 72°",
            ],
            [
                'name' => '[Board S5] Q13. In Q3c on page 236, the 6-pointed star has order of rotational symmetry 6. What is its smallest angle of symmetry?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['60°', true],
                    ['30°', false],
                    ['90°', false],
                    ['120°', false],
                ],
                'solution' => "Step 1: 360° ÷ 6 = 60°.\nAnswer: 60°",
            ],
            [
                'name' => '[Board S5] Q14. Which of the following CANNOT be the smallest angle of symmetry of a figure?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['23°', true],
                    ['36°', false],
                    ['45°', false],
                    ['90°', false],
                ],
                'solution' => "Step 1: 36°, 45°, and 90° divide 360°, whereas 23° does not.\nAnswer: 23°",
            ],
            [
                'name' => '[Board S5] Q15. How many lines of symmetry does a regular nonagon (9 equal sides and angles) have?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9', true],
                    ['3', false],
                    ['6', false],
                    ['18', false],
                ],
                'solution' => "Step 1: Solutions page 15 table gives 9 lines of symmetry for a regular nonagon.\nAnswer: 9",
            ],
            [
                'name' => '[Board S5] Q16. A triangle with 1 line of symmetry and NO rotational symmetry is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['An isosceles triangle (not equilateral)', true],
                    ['An equilateral triangle', false],
                    ['A scalene triangle', false],
                    ['Impossible', false],
                ],
                'solution' => "Step 1: Solutions page 13 shows an isosceles triangle has 1 line of symmetry and no rotational symmetry.\nAnswer: An isosceles triangle (not equilateral)",
            ],
            [
                'name' => '[Board S5] Q17. In the Koch Snowflake sequence (page 239, Q10), after Step 0 (3 lines/angles), how many lines and angles of symmetry do Steps 1, 2, 3, and 4 each have?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6 lines and 6 angles each', true],
                    ['3 lines and 3 angles each', false],
                    ['12 lines and 12 angles each', false],
                    ['4 lines and 4 angles each', false],
                ],
                'solution' => "Step 1: Solutions page 15 gives 3, 6, 6, 6, 6 for both lines and angles.\nAnswer: 6 lines and 6 angles each",
            ],
            [
                'name' => '[Board S5] Q18. What is the angle between adjacent spokes of the Ashoka Chakra (24 spokes)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['15°', true],
                    ['12°', false],
                    ['24°', false],
                    ['30°', false],
                ],
                'solution' => "Step 1: 360° ÷ 24 = 15°.\nAnswer: 15°",
            ],
            [
                'name' => "[Board S5] Q19. Assertion (A): All angles of rotational symmetry of a figure (other than a circle) are multiples of its smallest angle of symmetry.\nReason (R): Repeating the smallest rotation step by step always brings the figure back onto itself.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Both statements are true and R explains why multiples of the smallest angle are symmetry angles.\nAnswer: Both A and R are true, and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S5] Q20. Assertion (A): A figure with rotational symmetry MUST also have at least one line of reflection symmetry.\nReason (R): The paper windmill has 4 angles of rotational symmetry and 0 lines of reflection symmetry.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'solution' => "Step 1: The windmill (and parallelogram) prove that rotational symmetry does NOT require reflection symmetry, so A is false and R is true.\nAnswer: A is false, but R is true",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S5] Q21. Define "line of symmetry" and "mirror halves".',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['A line of symmetry cuts a figure into two parts that overlap exactly when folded; those two parts are mirror halves', true],
                    ['A line of symmetry is any diagonal; mirror halves never overlap', false],
                    ['A line of symmetry is the outer border; mirror halves have different sizes', false],
                    ['Both terms mean rotational symmetry', false],
                ],
                'solution' => "Step 1: Folding along the line of symmetry produces two exact overlapping mirror halves.\nAnswer: A line of symmetry cuts a figure into two parts that overlap exactly when folded; those two parts are mirror halves",
            ],
            [
                'name' => '[Board S5] Q22. How many lines of symmetry does (a) a non-square rectangle have, and (b) a square have?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 2 lines of symmetry; (b) 4 lines of symmetry', true],
                    ['(a) 4 lines; (b) 4 lines', false],
                    ['(a) 1 line; (b) 2 lines', false],
                    ['(a) 2 lines; (b) 8 lines', false],
                ],
                'solution' => "Step 1: Rectangle (non-square) = 2 (vertical, horizontal); Square = 4 (vertical, horizontal, 2 diagonals).\nAnswer: (a) 2 lines of symmetry; (b) 4 lines of symmetry",
            ],
            [
                'name' => '[Board S5] Q23. In Q3 on page 236, state the order of rotational symmetry of (c) the 6-pointed star, (d) the 3-legged figure, and (f) the regular pentagon.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(c) 6, (d) 3, (f) 5', true],
                    ['(c) 3, (d) 3, (f) 5', false],
                    ['(c) 6, (d) 4, (f) 5', false],
                    ['(c) 12, (d) 3, (f) 10', false],
                ],
                'solution' => "Step 1: Solutions page 11 gives: (c) 6, (d) 3, (f) 5.\nAnswer: (c) 6, (d) 3, (f) 5",
            ],
            [
                'name' => '[Board S5] Q24. Give one example of a quadrilateral with: (a) rotational symmetry but no reflection symmetry, and (b) reflection symmetry but no rotational symmetry.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) Parallelogram (non-rectangle/rhombus); (b) Isosceles trapezium (or kite)', true],
                    ['(a) Square; (b) Rectangle', false],
                    ['(a) Isosceles trapezium; (b) Parallelogram', false],
                    ['(a) Rhombus; (b) Square', false],
                ],
                'solution' => "Step 1: Solutions page 13–14 gives parallelogram for (a) and isosceles trapezium for (b).\nAnswer: (a) Parallelogram (non-rectangle/rhombus); (b) Isosceles trapezium (or kite)",
            ],
            [
                'name' => '[Board S5] Q25. List all angles of symmetry of a 6-arm radial figure and state its order of rotational symmetry.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['60°, 120°, 180°, 240°, 300°, 360°; Order = 6', true],
                    ['72°, 144°, 216°, 288°, 360°; Order = 5', false],
                    ['90°, 180°, 270°, 360°; Order = 4', false],
                    ['60°, 180°, 360°; Order = 3', false],
                ],
                'solution' => "Step 1: 360° ÷ 6 = 60°, so 6 angles: 60°, 120°, 180°, 240°, 300°, 360° (order 6).\nAnswer: 60°, 120°, 180°, 240°, 300°, 360°; Order = 6",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S5] Q26. Explain how paper folding and cutting (page 223–225) guarantees that the resulting cut-out has at least one line of symmetry.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['When paper is folded along a line, cutting both layers together creates identical mirror-image cuts on each side of the fold crease, making the crease a line of symmetry', true],
                    ['Because scissors always cut circles', false],
                    ['Because paper unfolds into a triangle', false],
                    ['Only if 4 folds are made', false],
                ],
                'solution' => "Step 1: Every cut through folded layers produces symmetric mirror parts across the fold line.\nAnswer: When paper is folded along a line, cutting both layers together creates identical mirror-image cuts on each side of the fold crease, making the crease a line of symmetry",
            ],
            [
                'name' => '[Board S5] Q27. In Q12 on page 229, figures are completed so BOTH the vertical and horizontal blue lines (or two diagonals in a, b) are lines of symmetry. Explain the two-step reflection method to complete such a drawing.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['First reflect the given drawing across the first blue line of symmetry; then reflect the combined drawing across the second blue line of symmetry', true],
                    ['Reflect across one blue line only and stop', false],
                    ['Shift the drawing down by 2 squares', false],
                    ['Erase one of the blue lines', false],
                ],
                'solution' => "Step 1: Reflect across Line 1, then reflect the result across Line 2 so both axes act as lines of symmetry.\nAnswer: First reflect the given drawing across the first blue line of symmetry; then reflect the combined drawing across the second blue line of symmetry",
            ],
            [
                'name' => '[Board S5] Q28. Explain why a 3-arm radial figure (page 233–234) only has 3 angles of symmetry when the angles between arms are 120°, 120°, 120°.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['For rotated arms to overlap the original, all three angles ∠A, ∠B, ∠C between arms must be equal; since ∠A+∠B+∠C = 360°, each must be 360° ÷ 3 = 120°', true],
                    ['Because 90° + 90° + 180° = 360°', false],
                    ['Because 3 arms always have 4 angles of symmetry', false],
                    ['Because 120° + 120° = 360°', false],
                ],
                'solution' => "Step 1: Overlap requires ∠A = ∠B = ∠C and their sum is 360°, so each = 120°.\nAnswer: For rotated arms to overlap the original, all three angles ∠A, ∠B, ∠C between arms must be equal; since ∠A+∠B+∠C = 360°, each must be 360° ÷ 3 = 120°",
            ],
            [
                'name' => '[Board S5] Q29. Determine whether 45°, 17°, and 36° can be the smallest angle of rotational symmetry of a figure, and justify each.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['45°: Yes (360÷45 = 8); 17°: No (17 does not divide 360); 36°: Yes (360÷36 = 10)', true],
                    ['45°: Yes; 17°: Yes; 36°: No', false],
                    ['All three are possible', false],
                    ['Only 45° is possible', false],
                ],
                'solution' => "Step 1: 45 divides 360 (8), 36 divides 360 (10), 17 does not divide 360.\nAnswer: 45°: Yes (360÷45 = 8); 17°: No (17 does not divide 360); 36°: Yes (360÷36 = 10)",
            ],
            [
                'name' => '[Board S5] Q30. Describe the symmetry of the 4-arm plus figure on page 232 and explain how it is modified on page 233 to have only 2 angles of symmetry.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['The 4-arm plus has 90° between arms giving 4 angles (90°, 180°, 270°, 360°); adding matching bent ends on opposite pairs (breaking 90° overlap while keeping 180° overlap) reduces it to 180° and 360°', true],
                    ['Removing all 4 arms gives 2 angles', false],
                    ['Changing 90° to 120° gives 2 angles', false],
                    ['The 4-arm plus already has only 2 angles', false],
                ],
                'solution' => "Step 1: Bending two opposite arms differently from the other two breaks 90° symmetry while preserving 180° half-turn symmetry.\nAnswer: The 4-arm plus has 90° between arms giving 4 angles (90°, 180°, 270°, 360°); adding matching bent ends on opposite pairs (breaking 90° overlap while keeping 180° overlap) reduces it to 180° and 360°",
            ],
            [
                'name' => '[Board S5] Q31. On page 239 (Q8 & Q9), how do the number of lines of symmetry and the number of angles of symmetry compare for every Regular Polygon from triangle to decagon?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['They are equal for every regular polygon: an n-sided regular polygon has n lines of symmetry and n angles of symmetry (sequence: 3, 4, 5, 6, 7, 8, 9, 10)', true],
                    ['Angles of symmetry are always double the lines of symmetry', false],
                    ['Lines of symmetry are always 4', false],
                    ['Regular polygons have no rotational symmetry', false],
                ],
                'solution' => "Step 1: Regular n-gon has n lines of symmetry and n angles of rotational symmetry (3 to 10).\nAnswer: They are equal for every regular polygon: an n-sided regular polygon has n lines of symmetry and n angles of symmetry (sequence: 3, 4, 5, 6, 7, 8, 9, 10)",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S5] Q32. In square ABCD (A top-left, B top-right, C bottom-right, D bottom-left), track the positions of all four vertices A, B, C, D under: (i) reflection across the vertical line of symmetry, (ii) reflection across the horizontal line of symmetry, (iii) reflection across diagonal AC, and (iv) 90° clockwise rotation about the centre.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) A↔B, D↔C; (ii) A↔D, B↔C; (iii) B↔D (A,C fixed); (iv) A→B, B→C, C→D, D→A', true],
                    ['(i) A↔D, B↔C; (ii) A↔B, D↔C; (iii) A↔C; (iv) A→D', false],
                    ['All four transformations leave A, B, C, D fixed', false],
                    ['(i) A↔C; (ii) B↔D; (iii) A↔B; (iv) A→C', false],
                ],
                'solution' => "Step 1: Vertical swaps left/right; Horizontal swaps top/bottom; Diagonal AC swaps B/D; 90° CW cycles A→B→C→D→A.\nAnswer: (i) A↔B, D↔C; (ii) A↔D, B↔C; (iii) B↔D (A,C fixed); (iv) A→B, B→C, C→D, D→A",
            ],
            [
                'name' => '[Board S5] Q33. Classify the following figures by (1) number of lines of symmetry and (2) order of rotational symmetry: (a) Square, (b) Equilateral triangle, (c) Regular hexagon, (d) Paper windmill, (e) Ashoka Chakra.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 4, 4; (b) 3, 3; (c) 6, 6; (d) 0, 4; (e) 24, 24', true],
                    ['(a) 4, 2; (b) 3, 1; (c) 6, 3; (d) 4, 4; (e) 24, 12', false],
                    ['(a) 2, 4; (b) 3, 6; (c) 6, 6; (d) 0, 2; (e) 12, 24', false],
                    ['(a) 4, 4; (b) 1, 3; (c) 6, 6; (d) 2, 4; (e) 48, 24', false],
                ],
                'solution' => "Step 1: Square (4,4), Equilateral triangle (3,3), Regular hexagon (6,6), Windmill (0,4), Ashoka Chakra (24,24).\nAnswer: (a) 4, 4; (b) 3, 3; (c) 6, 6; (d) 0, 4; (e) 24, 24",
            ],
            [
                'name' => '[Board S5] Q34. Explain the Punching Game & Paper Cutting results (pages 223–226): (i) how 1 punch in a twice-folded square gives 4 holes (Q1d); (ii) how the fold line is found from unfolded holes (Q1a–c); (iii) how to cut a centred square hole with 2 folds and a straight cut (Q5).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) Vertical + horizontal folds create 4 layers so 1 punch makes 4 corner-symmetric holes; (ii) Draw the perpendicular bisector / midline between symmetric hole pairs; (iii) Fold horizontally then vertically and cut at the all-closed corner', true],
                    ['(i) 1 fold makes 4 holes; (ii) Fold along any edge; (iii) Cut at the open corner', false],
                    ['(i) 4 folds make 2 holes; (ii) No fold line exists; (iii) Draw a circle', false],
                    ['Both (i) and (iii) require unfolding before cutting', false],
                ],
                'solution' => "Step 1: Two perpendicular folds = 4 layers (4 holes from 1 punch).\nStep 2: Fold line is the mirror line midway between matching holes.\nStep 3: Cutting at the all-closed corner creates a centred hole.\nAnswer: (i) Vertical + horizontal folds create 4 layers so 1 punch makes 4 corner-symmetric holes; (ii) Draw the perpendicular bisector / midline between symmetric hole pairs; (iii) Fold horizontally then vertically and cut at the all-closed corner",
            ],
            [
                'name' => '[Board S5] Q35. Solve all three rotational-symmetry problems from page 238–239: (a) 60° is the smallest angle—find all others (Q4); (b) 60° is an angle with two smaller angles—find the smallest angle (Q5); (c) New Parliament Building outer boundary—state lines and angles of symmetry (Q7).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 120°, 180°, 240°, 300°, 360°; (b) 20°; (c) 3 lines of symmetry and angles 120°, 240°, 360°', true],
                    ['(a) 120°, 240°, 360°; (b) 30°; (c) 6 lines and 60°', false],
                    ['(a) 90°, 180°, 270°, 360°; (b) 15°; (c) 1 line and 360°', false],
                    ['(a) 120°, 180°, 240°, 300°, 360°; (b) 40°; (c) 4 lines', false],
                ],
                'solution' => "Step 1: (a) Multiples of 60°: 120°, 180°, 240°, 300°, 360°.\nStep 2: (b) 60° ÷ 3 = 20°.\nStep 3: (c) 3 lines of symmetry; 120°, 240°, 360°.\nAnswer: (a) 120°, 180°, 240°, 300°, 360°; (b) 20°; (c) 3 lines of symmetry and angles 120°, 240°, 360°",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S5] Q36. Case Study 1 — Tiles with Two Lines of Symmetry (Page 239–240):\nA student has 16 square tiles with diagonal blue-and-yellow halves and wants to build a 6×6 (or 4×4) symmetrical design.\n(i) If the top-left quadrant is filled and reflected across the vertical red line and then the horizontal red line, how many lines of symmetry does the completed figure have?\n(ii) What happens if the top-left quadrant is instead copied (translated) without flipping?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) At least 2 lines of symmetry (vertical and horizontal red lines); (ii) It will NOT have reflection symmetry across those red lines', true],
                    ['(i) 0 lines of symmetry; (ii) It will have 4 lines of symmetry', false],
                    ['(i) 1 line of symmetry; (ii) It will have 2 lines of symmetry', false],
                    ['(i) 8 lines of symmetry; (ii) Both methods give the same result', false],
                ],
                'solution' => "Step 1: Reflecting across both perpendicular axes guarantees both axes are lines of symmetry.\nStep 2: Translating without flipping breaks mirror symmetry.\nAnswer: (i) At least 2 lines of symmetry (vertical and horizontal red lines); (ii) It will NOT have reflection symmetry across those red lines",
            ],
            [
                'name' => "[Board S5] Q37. Case Study 2 — Koch Snowflake Sequence (Page 239, Q10):\nIn the Koch Snowflake sequence, Step 0 is an equilateral triangle and each subsequent step adds equilateral bumps on every side.\n(i) How many lines of symmetry does Step 0 have, and how many does Step 1 have?\n(ii) How many angles of rotational symmetry does Step 2 have?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Step 0 has 3 lines, Step 1 has 6 lines; (ii) 6 angles of rotational symmetry (multiples of 60°)', true],
                    ['(i) Step 0 has 3, Step 1 has 3; (ii) 3 angles', false],
                    ['(i) Step 0 has 6, Step 1 has 12; (ii) 12 angles', false],
                    ['(i) Step 0 has 1, Step 1 has 4; (ii) 4 angles', false],
                ],
                'solution' => "Step 1: Solutions page 15 gives 3, 6, 6, 6, 6 for both lines of symmetry and angles of symmetry.\nAnswer: (i) Step 0 has 3 lines, Step 1 has 6 lines; (ii) 6 angles of rotational symmetry (multiples of 60°)",
            ],
            [
                'name' => "[Board S5] Q38. Case Study 3 — Triangle & Quadrilateral Symmetry Sketches (Page 238, Q3):\nA student sketches shapes satisfying given symmetry conditions.\n(i) Which triangle has only 1 line of symmetry and NO rotational symmetry?\n(ii) Which quadrilateral has rotational symmetry (180°, 360°) but NO reflection symmetry?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) An isosceles triangle (non-equilateral); (ii) A parallelogram (non-rectangle, non-rhombus)', true],
                    ['(i) An equilateral triangle; (ii) A square', false],
                    ['(i) A scalene triangle; (ii) An isosceles trapezium', false],
                    ['(i) An isosceles triangle; (ii) A rectangle', false],
                ],
                'solution' => "Step 1: Isosceles triangle = 1 line, 0 rotational.\nStep 2: Parallelogram = 0 lines, 2 rotational angles (180°, 360°).\nAnswer: (i) An isosceles triangle (non-equilateral); (ii) A parallelogram (non-rectangle, non-rhombus)",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Symmetry, Board Set-5',
            $questionsData
        );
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
                [
                    'name' => $examName,
                    'subject_id' => $subject->id,
                    'chapter_id' => $chapter->id,
                ],
                [
                    'syllabus_id' => $syllabus->id,
                    'standard_id' => $standard->id,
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
