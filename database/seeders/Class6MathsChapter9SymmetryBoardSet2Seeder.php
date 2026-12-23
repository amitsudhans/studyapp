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

class Class6MathsChapter9SymmetryBoardSet2Seeder extends Seeder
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
                'name' => '[Board S2] Q1. Which of the following pictures at the start of Chapter 9 is NOT symmetrical?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Clouds', true],
                    ['Flower', false],
                    ['Butterfly', false],
                    ['Rangoli', false],
                ],
                'solution' => "Step 1: Clouds have no repeating pattern or line/rotational symmetry.\nAnswer: Clouds",
            ],
            [
                'name' => '[Board S2] Q2. A figure that has one or more lines of symmetry is also said to have:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Reflection symmetry', true],
                    ['No symmetry', false],
                    ['Only 180° rotational symmetry', false],
                    ['Zero mirror halves', false],
                ],
                'solution' => "Step 1: Line symmetry is also called reflection symmetry because one half reflects onto the other.\nAnswer: Reflection symmetry",
            ],
            [
                'name' => '[Board S2] Q3. In square ABCD (A top-left, B top-right, C bottom-right, D bottom-left), if we reflect along the vertical line of symmetry, which point occupies the position of A?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Point B', true],
                    ['Point C', false],
                    ['Point D', false],
                    ['Point A stays fixed', false],
                ],
                'solution' => "Step 1: Vertical reflection swaps A ↔ B and D ↔ C.\nAnswer: Point B",
            ],
            [
                'name' => '[Board S2] Q4. How many lines of symmetry does a non-square rectangle have?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', true],
                    ['4', false],
                    ['1', false],
                    ['0', false],
                ],
                'solution' => "Step 1: A non-square rectangle has 1 vertical and 1 horizontal line of symmetry (diagonals are not lines of symmetry).\nAnswer: 2",
            ],
            [
                'name' => '[Board S2] Q5. When you fold a paper in half, spill a drop of ink on one half, press together and open (Ink Blot Devils), what is the line of symmetry?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['The crease (fold line) of the paper', true],
                    ['The outer edges only', false],
                    ['A diagonal of the ink drop', false],
                    ['There is no line of symmetry', false],
                ],
                'solution' => "Step 1: Pressing the folded halves together creates a mirror image across the fold line.\nAnswer: The crease (fold line) of the paper",
            ],
            [
                'name' => '[Board S2] Q6. In the Punching Game (page 224, Q1a), two holes appear horizontally opposite near the left and right edges. Along which line was the square paper folded?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['The vertical line of symmetry in the middle', true],
                    ['The horizontal line of symmetry', false],
                    ['A diagonal', false],
                    ['Both diagonals', false],
                ],
                'solution' => "Step 1: Left-right symmetric holes come from folding along the vertical midline.\nAnswer: The vertical line of symmetry in the middle",
            ],
            [
                'name' => '[Board S2] Q7. Which triangle has NO line of symmetry?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Scalene triangle (all sides different)', true],
                    ['Isosceles triangle', false],
                    ['Equilateral triangle', false],
                    ['Right-angled isosceles triangle', false],
                ],
                'solution' => "Step 1: A scalene triangle has all three sides unequal and therefore 0 lines of symmetry.\nAnswer: Scalene triangle (all sides different)",
            ],
            [
                'name' => '[Board S2] Q8. What is the order of rotational symmetry of an equilateral triangle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3 (120°, 240°, 360°)', true],
                    ['1', false],
                    ['2', false],
                    ['6', false],
                ],
                'solution' => "Step 1: Rotating an equilateral triangle by 120°, 240°, and 360° maps it onto itself.\nAnswer: 3 (120°, 240°, 360°)",
            ],
            [
                'name' => '[Board S2] Q9. If a figure has rotational symmetry, it MUST have an angle of symmetry strictly between:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0° and 360°', true],
                    ['0° and 90°', false],
                    ['90° and 180°', false],
                    ['180° and 360°', false],
                ],
                'solution' => "Step 1: Every figure maps onto itself at 360°, so rotational symmetry requires at least one angle strictly between 0° and 360°.\nAnswer: 0° and 360°",
            ],
            [
                'name' => '[Board S2] Q10. When square ABCD is rotated clockwise by 90° about its centre (page 231), where does vertex A move?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['To the position of B', true],
                    ['To the position of C', false],
                    ['To the position of D', false],
                    ['It stays at A', false],
                ],
                'solution' => "Step 1: A 90° clockwise turn shifts A → B, B → C, C → D, D → A.\nAnswer: To the position of B",
            ],
            [
                'name' => '[Board S2] Q11. What are the angles of symmetry for a figure with 6 equally spaced radial arms?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['60°, 120°, 180°, 240°, 300°, 360°', true],
                    ['72°, 144°, 216°, 288°, 360°', false],
                    ['90°, 180°, 270°, 360°', false],
                    ['120°, 240°, 360°', false],
                ],
                'solution' => "Step 1: 360° ÷ 6 = 60°, so multiples are 60°, 120°, 180°, 240°, 300°, 360°.\nAnswer: 60°, 120°, 180°, 240°, 300°, 360°",
            ],
            [
                'name' => '[Board S2] Q12. What is the order of rotational symmetry of the 6-pointed star in Q3c (page 236)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6', true],
                    ['3', false],
                    ['4', false],
                    ['12', false],
                ],
                'solution' => "Step 1: Rotating the 6-pointed star by 60° maps it onto itself, giving order 6.\nAnswer: 6",
            ],
            [
                'name' => '[Board S2] Q13. In Q3d (page 236), a 3-legged triskelion-like figure has order of rotational symmetry:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3', true],
                    ['2', false],
                    ['4', false],
                    ['6', false],
                ],
                'solution' => "Step 1: Three identical legs spaced 120° apart give rotational symmetry of order 3.\nAnswer: 3",
            ],
            [
                'name' => '[Board S2] Q14. True or False: If the smallest angle of symmetry of a figure is a natural number in degrees, then it is a factor of 360.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['True', true],
                    ['False', false],
                    ['True only for triangles', false],
                    ['True only for circles', false],
                ],
                'solution' => "Step 1: Since 360° is a multiple of the smallest angle of symmetry, the smallest angle must be a factor of 360.\nAnswer: True",
            ],
            [
                'name' => '[Board S2] Q15. Which angle CANNOT be the smallest angle of symmetry of a figure?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['17°', true],
                    ['45°', false],
                    ['60°', false],
                    ['72°', false],
                ],
                'solution' => "Step 1: 45°, 60°, and 72° divide 360° evenly, whereas 17° does not.\nAnswer: 17°",
            ],
            [
                'name' => '[Board S2] Q16. How many lines of symmetry does the outer boundary of the new Parliament Building in Delhi have (page 239, Q7)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3 lines of symmetry', true],
                    ['6 lines of symmetry', false],
                    ['1 line of symmetry', false],
                    ['4 lines of symmetry', false],
                ],
                'solution' => "Step 1: The outer hexagonal/triangular boundary has 3 lines of reflection symmetry.\nAnswer: 3 lines of symmetry",
            ],
            [
                'name' => '[Board S2] Q17. In the Koch Snowflake sequence (page 239, Q10), what is the sequence of the number of lines of symmetry?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3, 6, 6, 6, 6', true],
                    ['3, 4, 5, 6, 7', false],
                    ['1, 2, 3, 4, 5', false],
                    ['6, 6, 6, 6, 6', false],
                ],
                'solution' => "Step 1: Step 0 is an equilateral triangle (3 lines); Steps 1 onward have 6-fold symmetry (6, 6, 6, 6).\nAnswer: 3, 6, 6, 6, 6",
            ],
            [
                'name' => '[Board S2] Q18. What is the smallest angle of rotational symmetry of the Ashoka Chakra (24 spokes)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['15° (360° ÷ 24)', true],
                    ['24°', false],
                    ['30°', false],
                    ['45°', false],
                ],
                'solution' => "Step 1: 360° ÷ 24 = 15°.\nAnswer: 15° (360° ÷ 24)",
            ],
            [
                'name' => "[Board S2] Q19. Assertion (A): A circle has infinitely many lines of symmetry.\nReason (R): Every diameter of a circle divides it into two exact mirror halves.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Since there are infinitely many diameters and each is a line of symmetry, A and R are both true and R explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S2] Q20. Assertion (A): Folding a non-square rectangle along its diagonal produces two overlapping mirror halves.\nReason (R): A non-square rectangle has only 2 lines of symmetry (vertical and horizontal).",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'solution' => "Step 1: A non-square rectangle's diagonal is NOT a line of symmetry (A is false), while it does have 2 lines of symmetry (R is true).\nAnswer: A is false, but R is true",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S2] Q21. Define "centre of rotation" and "angle of rotational symmetry".',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Centre of rotation is the fixed point about which a figure is rotated; angle of symmetry is the angle through which rotation makes the figure look identical', true],
                    ['Centre is any corner; angle is always 90°', false],
                    ['Centre is outside the page; angle is 17°', false],
                    ['Centre is the fold line; angle is 0°', false],
                ],
                'solution' => "Step 1: Fixed rotation point = centre of rotation; rotation angle mapping figure onto itself = angle of symmetry.\nAnswer: Centre of rotation is the fixed point about which a figure is rotated; angle of symmetry is the angle through which rotation makes the figure look identical",
            ],
            [
                'name' => '[Board S2] Q22. In the Punching Game (page 224, Q1b & Q1c), identify the fold line for: (b) two holes near the top-right corner, and (c) two holes vertically aligned near the right edge.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(b) Diagonal line of symmetry (top-right to bottom-left); (c) Horizontal line of symmetry in the middle', true],
                    ['(b) Vertical midline; (c) Diagonal', false],
                    ['(b) Horizontal midline; (c) Vertical midline', false],
                    ['Both are folded diagonally', false],
                ],
                'solution' => "Step 1: From Solutions page 2: (b) diagonal through top-right/bottom-left; (c) horizontal midline.\nAnswer: (b) Diagonal line of symmetry (top-right to bottom-left); (c) Horizontal line of symmetry in the middle",
            ],
            [
                'name' => '[Board S2] Q23. Find the order of rotational symmetry of: (a) a square, and (b) a two-flag segment (page 236, Q3a).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 4; (b) 2', true],
                    ['(a) 2; (b) 4', false],
                    ['(a) 4; (b) 1', false],
                    ['(a) 8; (b) 2', false],
                ],
                'solution' => "Step 1: Square has 4 (90°, 180°, 270°, 360°); two-flag segment has 2 (180°, 360°).\nAnswer: (a) 4; (b) 2",
            ],
            [
                'name' => '[Board S2] Q24. If 60° is an angle of symmetry and a figure has two angles of symmetry smaller than 60°, list all angles of symmetry up to 180°.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['20°, 40°, 60°, 80°, 100°, 120°, 140°, 160°, 180°', true],
                    ['30°, 60°, 90°, 120°, 150°, 180°', false],
                    ['15°, 30°, 45°, 60°, 120°, 180°', false],
                    ['20°, 60°, 180° only', false],
                ],
                'solution' => "Step 1: Smallest angle = 60° ÷ 3 = 20°, so angles are multiples of 20°.\nAnswer: 20°, 40°, 60°, 80°, 100°, 120°, 140°, 160°, 180°",
            ],
            [
                'name' => '[Board S2] Q25. Name one figure that has: (a) reflection symmetry but no rotational symmetry, and (b) rotational symmetry but no reflection symmetry.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) Isosceles triangle (or butterfly); (b) Paper windmill (or parallelogram)', true],
                    ['(a) Circle; (b) Square', false],
                    ['(a) Paper windmill; (b) Butterfly', false],
                    ['(a) Scalene triangle; (b) Clouds', false],
                ],
                'solution' => "Step 1: Isosceles triangle/butterfly has 1 line of symmetry and no rotational symmetry; windmill/parallelogram has rotational symmetry and 0 lines of symmetry.\nAnswer: (a) Isosceles triangle (or butterfly); (b) Paper windmill (or parallelogram)",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S2] Q26. Describe the reflection of vertices A, B, C, D of square ABCD across: (i) vertical line of symmetry, (ii) horizontal line of symmetry, and (iii) diagonal AC (page 221–222).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) A↔B, D↔C; (ii) A↔D, B↔C; (iii) B↔D while A and C stay fixed', true],
                    ['(i) A↔D, B↔C; (ii) A↔B, D↔C; (iii) A↔C', false],
                    ['All three leave all vertices fixed', false],
                    ['(i) A↔C; (ii) B↔D; (iii) A↔B', false],
                ],
                'solution' => "Step 1: Vertical swaps left-right (A↔B, D↔C); Horizontal swaps top-bottom (A↔D, B↔C); Diagonal AC swaps B↔D.\nAnswer: (i) A↔B, D↔C; (ii) A↔D, B↔C; (iii) B↔D while A and C stay fixed",
            ],
            [
                'name' => '[Board S2] Q27. In Q2 on page 224 (given the line of symmetry and one punched hole, find the other hole), explain the rule for locating the missing hole(s).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Each missing hole is the mirror reflection of the given hole at the exact same perpendicular distance on the opposite side of the line of symmetry', true],
                    ['Place the second hole at any corner of the paper', false],
                    ['Place the second hole on the line of symmetry itself', false],
                    ['Double the distance from the edge', false],
                ],
                'solution' => "Step 1: Reflection preserves perpendicular distance from the line of symmetry on the opposite side.\nAnswer: Each missing hole is the mirror reflection of the given hole at the exact same perpendicular distance on the opposite side of the line of symmetry",
            ],
            [
                'name' => '[Board S2] Q28. Explain why a 3-arm radial figure with unequal angles between arms has NO rotational symmetry, and what angle change gives it 3 angles of symmetry (page 233–234).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Unequal angles prevent arms from overlapping until 360°; setting all three angles equal to 360° ÷ 3 = 120° gives rotational symmetry at 120°, 240°, 360°', true],
                    ['Setting angles to 90°, 90°, 180° gives 3 angles of symmetry', false],
                    ['3-arm figures can never have rotational symmetry', false],
                    ['Setting angles to 60° gives 3 angles of symmetry', false],
                ],
                'solution' => "Step 1: Overlap requires ∠A = ∠B = ∠C = 360° ÷ 3 = 120°.\nAnswer: Unequal angles prevent arms from overlapping until 360°; setting all three angles equal to 360° ÷ 3 = 120° gives rotational symmetry at 120°, 240°, 360°",
            ],
            [
                'name' => '[Board S2] Q29. What happens when you rotate a square ABCD by 90°, 180°, 270°, and 360° about its centre (page 231)? Track where vertex A moves in each case.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['90°: A→B; 180°: A→C; 270°: A→D; 360°: A→A (back to initial position)', true],
                    ['90°: A→D; 180°: A→C; 270°: A→B; 360°: A→A', false],
                    ['90°: A→C; 180°: A→B; 270°: A→D; 360°: A→A', false],
                    ['A stays at A for all four rotations', false],
                ],
                'solution' => "Step 1: Clockwise quarter turns move A sequentially around the corners: B (90°), C (180°), D (270°), A (360°).\nAnswer: 90°: A→B; 180°: A→C; 270°: A→D; 360°: A→A (back to initial position)",
            ],
            [
                'name' => '[Board S2] Q30. Explain the two True/False statements on page 236–237: (1) "Every figure will have 360° as an angle of symmetry", and (2) "If the smallest angle of symmetry is a natural number in degrees, then it is a factor of 360."',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Both are True: 360° is a full turn returning any figure to itself, and all angles of symmetry are multiples of the smallest angle so 360° must be a multiple of it', true],
                    ['Both are False', false],
                    ['(1) is True, (2) is False', false],
                    ['(1) is False, (2) is True', false],
                ],
                'solution' => "Step 1: Full turn (360°) always maps a figure to itself.\nStep 2: Since 360° is a multiple of the smallest angle, that smallest angle divides 360°.\nAnswer: Both are True: 360° is a full turn returning any figure to itself, and all angles of symmetry are multiples of the smallest angle so 360° must be a multiple of it",
            ],
            [
                'name' => '[Board S2] Q31. Describe how to draw figures with at least one curved boundary having: (a) 1 line of symmetry, (b) 2 lines of symmetry, and (c) 4 lines of symmetry (page 228, Q10).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) Semicircle or single-arch dome; (b) Oval/capsule or 2-lobe figure; (c) 4-petal clover/flower with 4 equal rounded lobes', true],
                    ['(a) Square; (b) Rectangle; (c) Triangle', false],
                    ['(a) Circle; (b) Circle; (c) Circle', false],
                    ['Curved figures cannot have 2 or 4 lines of symmetry', false],
                ],
                'solution' => "Step 1: Solutions page 6 illustrates curved-boundary figures with 1, 2, and 4 lines of symmetry.\nAnswer: (a) Semicircle or single-arch dome; (b) Oval/capsule or 2-lobe figure; (c) 4-petal clover/flower with 4 equal rounded lobes",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S2] Q32. Compare the reflection and rotational symmetries of: (a) Square, (b) Non-square Rectangle, (c) Equilateral Triangle, (d) Isosceles Triangle, and (e) Circle.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 4 lines, 4 angles (90°,180°,270°,360°); (b) 2 lines, 2 angles (180°,360°); (c) 3 lines, 3 angles (120°,240°,360°); (d) 1 line, no rotational; (e) Infinite lines (diameters), every angle', true],
                    ['(a) 4,4; (b) 4,2; (c) 3,3; (d) 1,1; (e) 24,24', false],
                    ['(a) 2,4; (b) 2,2; (c) 3,6; (d) 0,0; (e) 1,360', false],
                    ['All five have 4 lines and 4 angles', false],
                ],
                'solution' => "Step 1: Square (4,4), Rectangle (2,2), Equilateral Triangle (3,3), Isosceles Triangle (1, 0 rotational), Circle (all diameters, all angles).\nAnswer: (a) 4 lines, 4 angles (90°,180°,270°,360°); (b) 2 lines, 2 angles (180°,360°); (c) 3 lines, 3 angles (120°,240°,360°); (d) 1 line, no rotational; (e) Infinite lines (diameters), every angle",
            ],
            [
                'name' => '[Board S2] Q33. In Q7 on page 227 (Solutions page 5), state the number of lines of symmetry for: (i) double-diamond, (ii) triple-diamond row, (iii) 2×2 diamond grid, (iv) nested red squares on grid, (v) 4-pointed star on grid.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) 1 vertical line; (ii) 2 lines (vertical, horizontal); (iii) 2 lines; (iv) 4 lines; (v) 4 lines', true],
                    ['(i) 2 lines; (ii) 4 lines; (iii) 4 lines; (iv) 2 lines; (v) 2 lines', false],
                    ['All five have 4 lines of symmetry', false],
                    ['(i) 0 lines; (ii) 1 line; (iii) 1 line; (iv) 4 lines; (v) 8 lines', false],
                ],
                'solution' => "Step 1: Solutions page 5 shows: double-diamond (1), triple-diamond (2), 2×2 diamond grid (2), nested squares (4), 4-pointed star (4).\nAnswer: (i) 1 vertical line; (ii) 2 lines (vertical, horizontal); (iii) 2 lines; (iv) 4 lines; (v) 4 lines",
            ],
            [
                'name' => '[Board S2] Q34. Explain the "Playing with Tiles" activity (page 239–240): given a 3×3 block of blue-and-yellow diagonal tiles in the top-left quadrant of a 6×6 grid, how do you fill the remaining three quadrants so the whole 6×6 design has BOTH the vertical and horizontal red lines as lines of symmetry?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Reflect the top-left 3×3 block across the vertical red line into the top-right quadrant, then reflect the entire top half across the horizontal red line into the bottom half (or reflect into bottom-left and then bottom-right)', true],
                    ['Copy the top-left block without flipping into all three quadrants', false],
                    ['Rotate each tile by 45° randomly', false],
                    ['Leave the bottom half blank', false],
                ],
                'solution' => "Step 1: Reflecting across the vertical red axis creates left-right symmetry; reflecting across the horizontal red axis creates top-bottom symmetry.\nAnswer: Reflect the top-left 3×3 block across the vertical red line into the top-right quadrant, then reflect the entire top half across the horizontal red line into the bottom half (or reflect into bottom-left and then bottom-right)",
            ],
            [
                'name' => '[Board S2] Q35. Explain how to construct a 7-arm radial figure (page 235) and calculate its smallest angle of symmetry. Why is it not a whole number of degrees? Also find the smallest angles for 5-arm and 6-arm figures.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Space 7 arms equally at 360° ÷ 7 = 51 3/7° (not whole because 7 does not divide 360); 5-arm = 72°; 6-arm = 60°', true],
                    ['7-arm = 50°; 5-arm = 70°; 6-arm = 60°', false],
                    ['7-arm = 52°; 5-arm = 72°; 6-arm = 60°', false],
                    ['7-arm = 51 1/7°; 5-arm = 75°; 6-arm = 65°', false],
                ],
                'solution' => "Step 1: 360 ÷ 7 = 51 remainder 3 ⇒ 51 3/7° (7 is not a factor of 360).\nStep 2: 360 ÷ 5 = 72°; 360 ÷ 6 = 60°.\nAnswer: Space 7 arms equally at 360° ÷ 7 = 51 3/7° (not whole because 7 does not divide 360); 5-arm = 72°; 6-arm = 60°",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S2] Q36. Case Study 1 — Paper Folding & Cutting (Page 225, Q4):\nA sheet of paper is folded vertically (or twice) and cut along dotted lines as in Q4a–d.\n(i) When a single vertical fold is made and a shape is cut along the folded edge, how many lines of symmetry is the unfolded cut guaranteed to have?\n(ii) In Q4d, a paper is folded vertically and two rectangular notches are cut—one on the fold edge and one on the open edge. How many holes/notches appear in total?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) At least 1 line of symmetry (the fold crease); (ii) 1 central square hole plus 2 edge notches (one on left, one on right)', true],
                    ['(i) 0 lines of symmetry; (ii) 4 central holes', false],
                    ['(i) 4 lines of symmetry; (ii) 1 notch only', false],
                    ['(i) 2 lines; (ii) 2 central holes', false],
                ],
                'solution' => "Step 1: Every fold acts as a line of symmetry.\nStep 2: From Solutions page 3 (Q4d), the cut on the fold opens into 1 central square hole, and the cut on the open edge appears on both left and right edges.\nAnswer: (i) At least 1 line of symmetry (the fold crease); (ii) 1 central square hole plus 2 edge notches (one on left, one on right)",
            ],
            [
                'name' => "[Board S2] Q37. Case Study 2 — New Parliament Building Symmetry (Page 239, Q7):\nThe outer boundary of the new Parliament Building in Delhi has a regular 3-fold symmetrical shape.\n(i) How many lines of reflection symmetry does its outer boundary have?\n(ii) List all its angles of rotational symmetry.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 3 lines of symmetry; (ii) 120°, 240°, 360°', true],
                    ['(i) 6 lines of symmetry; (ii) 60°, 120°, 180°, 240°, 300°, 360°', false],
                    ['(i) 1 line of symmetry; (ii) 360° only', false],
                    ['(i) 4 lines of symmetry; (ii) 90°, 180°, 270°, 360°', false],
                ],
                'solution' => "Step 1: Outer boundary has 3 lines of symmetry.\nStep 2: Rotational symmetry angles are 120°, 240°, 360°.\nAnswer: (i) 3 lines of symmetry; (ii) 120°, 240°, 360°",
            ],
            [
                'name' => "[Board S2] Q38. Case Study 3 — Ashoka Chakra (Page 239, Q11):\nThe Ashoka Chakra on India’s national flag has 24 evenly spaced spokes.\n(i) How many lines of reflection symmetry does it have?\n(ii) What is its smallest angle of rotational symmetry?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 24 lines of symmetry; (ii) 15°', true],
                    ['(i) 12 lines of symmetry; (ii) 30°', false],
                    ['(i) 24 lines of symmetry; (ii) 24°', false],
                    ['(i) 48 lines of symmetry; (ii) 7.5°', false],
                ],
                'solution' => "Step 1: 24 spokes give 24 lines of symmetry and 24 angles of symmetry.\nStep 2: Smallest angle = 360° ÷ 24 = 15°.\nAnswer: (i) 24 lines of symmetry; (ii) 15°",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Symmetry, Board Set-2',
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
