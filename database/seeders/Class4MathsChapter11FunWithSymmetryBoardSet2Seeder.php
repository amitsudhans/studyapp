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

class Class4MathsChapter11FunWithSymmetryBoardSet2Seeder extends Seeder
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
            ['name' => 'Chapter 11: Fun with Symmetry', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => 'Q1. In the Ink Design activity (page 164), where do you sprinkle drops of water colours?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Step 2 states: "Open it and sprinkle some drops of water colours in the centre of the fold."',
                'options' => [
                    ['In the centre of the fold', true],
                    ['Only on the outer corners', false],
                    ['On the back of the paper', false],
                    ['On the table', false],
                ],
            ],
            [
                'name' => 'Q2. In Making a Paper Airplane (page 165), if you place a mirror along the centre line of Fig. 8, what does the reflection of the right half look like?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Because Fig. 8 is symmetrical, the reflection of the right half looks the same as the left half.',
                'options' => [
                    ['The same as the left half', true],
                    ['Completely different from the left half', false],
                    ['A blank circle', false],
                    ['Twice as big as the left half', false],
                ],
            ],
            [
                'name' => 'Q3. When you fold a square piece of paper once, how many layers of paper do you have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Folding a sheet once creates 2 layers.',
                'options' => [
                    ['2 layers', true],
                    ['4 layers', false],
                    ['3 layers', false],
                    ['8 layers', false],
                ],
            ],
            [
                'name' => 'Q4. In Shape A (1 × 2 rectangle on page 168), where do you place a mirror to get Shape 1 (a single 1 × 1 square)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Place the mirror vertically in the middle of Shape A so only 1 square is visible in front of and inside the mirror.',
                'options' => [
                    ['Vertically along the middle dividing line of Shape A', true],
                    ['Horizontally along the bottom edge of Shape A', false],
                    ['Vertically at the outer right edge of Shape A', false],
                    ['Outside Shape A', false],
                ],
            ],
            [
                'name' => 'Q5. Which of the following 3-digit numbers does NOT have the same image in a vertical mirror through the middle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'In 686, the digit 6 flips horizontally and does not look like 6, whereas 101, 181, and 808 are symmetric.',
                'options' => [
                    ['686', true],
                    ['181', false],
                    ['101', false],
                    ['808', false],
                ],
            ],
            [
                'name' => 'Q6. Which of the following digits from 0 to 9 looks the same in a vertical mirror?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Among 0 to 9, 0, 1, and 8 have vertical symmetry.',
                'options' => [
                    ['8', true],
                    ['2', false],
                    ['5', false],
                    ['9', false],
                ],
            ],
            [
                'name' => 'Q7. The girl on page 169 holds a card showing "CAT" upside down (flipped top-to-bottom). Where did she keep the mirror?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'She kept the mirror horizontally along the top or bottom edge of the word.',
                'options' => [
                    ['Horizontally along the top or bottom edge', true],
                    ['Vertically on the left side', false],
                    ['Vertically on the right side', false],
                    ['Diagonally across the letter A', false],
                ],
            ],
            [
                'name' => 'Q8. On page 169, the word "HEN" is shown written backwards from right to left. Where should you place a mirror to read "HEN" correctly?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Placing a vertical mirror on the left or right side flips it left-to-right so it reads HEN.',
                'options' => [
                    ['Vertically on the left or right side', true],
                    ['Horizontally above the word', false],
                    ['Horizontally below the word', false],
                    ['No mirror can read it', false],
                ],
            ],
            [
                'name' => 'Q9. How many lines of symmetry does an isosceles triangle (2 equal sides, 1 unequal side) have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'An isosceles triangle has 1 line of symmetry.',
                'options' => [
                    ['1', true],
                    ['3', false],
                    ['2', false],
                    ['0', false],
                ],
            ],
            [
                'name' => 'Q10. How many lines of symmetry does a rhombus (that is not a square) have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A rhombus has 2 lines of symmetry (its two diagonals).',
                'options' => [
                    ['2', true],
                    ['4', false],
                    ['1', false],
                    ['0', false],
                ],
            ],
            [
                'name' => 'Q11. How many lines of symmetry does an isosceles trapezium (page 170) have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'An isosceles trapezium has 1 vertical line of symmetry.',
                'options' => [
                    ['1', true],
                    ['2', false],
                    ['4', false],
                    ['0', false],
                ],
            ],
            [
                'name' => 'Q12. In "Tiling the Tiles" (page 170), a group of how many rectangles is suggested as a repeating unit in the teacher\'s note?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The note on page 170 states: "Students may also see a group of 8 rectangles as a repeating unit."',
                'options' => [
                    ['8 rectangles', true],
                    ['3 rectangles', false],
                    ['5 rectangles', false],
                    ['100 rectangles', false],
                ],
            ],
            [
                'name' => 'Q13. In "Tiles at the Tile Shop" (page 171), what two grid outlines are provided for designing tiles?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 171 shows 2 regular hexagons and 2 squares.',
                'options' => [
                    ['Hexagons and squares', true],
                    ['Circles and ovals', false],
                    ['Pentagons and stars', false],
                    ['Only triangles', false],
                ],
            ],
            [
                'name' => 'Q14. Which action is used in Step 2 of "Making a catty wall!" (page 173) after cutting out the cat\'s head and ears?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'You slide the cut top piece down to the bottom edge (cut, slide, and paste).',
                'options' => [
                    ['Slide', true],
                    ['Crumple', false],
                    ['Fold in thirds', false],
                    ['Erase', false],
                ],
            ],
            [
                'name' => 'Q15. Which of the following is NOT symmetrical?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A scalene triangle has all three sides unequal and has no line of symmetry.',
                'options' => [
                    ['A scalene triangle (all sides unequal)', true],
                    ['A square', false],
                    ['A butterfly', false],
                    ['A kite shape (page 167)', false],
                ],
            ],
            [
                'name' => 'Q16. Which letter of the word "WOW" has a vertical line of symmetry?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both W and O have a vertical line of symmetry.',
                'options' => [
                    ['Both W and O', true],
                    ['Only W', false],
                    ['Only O', false],
                    ['Neither W nor O', false],
                ],
            ],
            [
                'name' => 'Q17. In Shape A (1 × 2 rectangle on page 168), how do you get Shape 6 (a 1 × 4 rectangle)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Place the mirror vertically along the outer short edge of the 1 × 2 rectangle so 2 squares reflect to make 4 squares in a row.',
                'options' => [
                    ['Place a vertical mirror at the outer right/left short edge of A', true],
                    ['Place a horizontal mirror at the bottom edge of A', false],
                    ['Place a vertical mirror in the middle of A', false],
                    ['Fold Shape A in half', false],
                ],
            ],
            [
                'name' => 'Q18. What should you collect during the Nature Walk on page 174?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 174 instructs: "Collect leaves, petals, and flowers that have fallen on the ground."',
                'options' => [
                    ['Fallen leaves, petals, and flowers', true],
                    ['Pluck fresh branches from trees', false],
                    ['Plastic bottles', false],
                    ['Glass pieces', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): A butterfly is symmetrical. Reason (R): A central line divides the butterfly into two matching left and right halves.',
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
                'name' => 'Q20. Assertion (A): Every rectangle has 4 lines of symmetry. Reason (R): A non-square rectangle has only 2 lines of symmetry (vertical and horizontal).',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (only a square has 4 lines of symmetry; a non-square rectangle has 2), while R is true.',
                'options' => [
                    ['A is false, but R is true', true],
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                ],
            ],

            // Section B: Very Short Answer (Q21–Q25)
            [
                'name' => 'Q21. State two properties that a floor tile pattern must satisfy (page 172).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'There should be no overlaps and no gaps.',
                'options' => [
                    ['No overlaps and no gaps', true],
                    ['Must have large gaps and overlaps', false],
                    ['Must use only 1 colour and 1 circle', false],
                    ['Must be asymmetrical', false],
                ],
            ],
            [
                'name' => 'Q22. How many lines of symmetry do the following shapes on page 167 have: (a) Kite and (b) Envelope?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) Kite: 1 line of symmetry; (b) Envelope: 1 vertical line of symmetry.',
                'options' => [
                    ['(a) 1, (b) 1', true],
                    ['(a) 4, (b) 4', false],
                    ['(a) 0, (b) 2', false],
                    ['(a) 2, (b) 1', false],
                ],
            ],
            [
                'name' => 'Q23. What is another name for a "mirror line"? Give one 3-digit number that looks the same in a vertical mirror.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Line of reflection; example 3-digit number: 181 (or 101, 808).',
                'options' => [
                    ['Line of reflection; e.g., 181 (or 101)', true],
                    ['Line of rotation; e.g., 686', false],
                    ['Diagonal line; e.g., 123', false],
                    ['Sliding line; e.g., 456', false],
                ],
            ],
            [
                'name' => 'Q24. How many lines of symmetry does an equilateral triangle have, and how many does an isosceles triangle have?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Equilateral triangle: 3 lines; Isosceles triangle: 1 line.',
                'options' => [
                    ['Equilateral: 3, Isosceles: 1', true],
                    ['Equilateral: 1, Isosceles: 3', false],
                    ['Equilateral: 3, Isosceles: 2', false],
                    ['Equilateral: 4, Isosceles: 1', false],
                ],
            ],
            [
                'name' => 'Q25. List two activities from your Nature Walk project file (page 174).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Categorising leaves into symmetrical and non-symmetrical, and making a greeting card using imprints of leaves or dry flowers.',
                'options' => [
                    ['Categorising leaves (symmetrical/non-symmetrical) and making a leaf greeting card', true],
                    ['Drawing multiplication tables and weighing fruits', false],
                    ['Cutting plastic bottles and pouring water', false],
                    ['Playing NIM game on a number track', false],
                ],
            ],

            // Section C: Short Answer (Q26–Q31)
            [
                'name' => 'Q26. Explain why the word AMBULANCE is written in reverse on the front of an ambulance, and identify the mirrored words: (a) qAT (flipped left-right) and (b) IEN (H-E-N flipped left-right).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'It is written in reverse so drivers ahead read "AMBULANCE" properly in their rear-view mirror. The two words are (a) TAP and (b) HEN.',
                'options' => [
                    ['For rear-view mirror reading; (a) TAP, (b) HEN', true],
                    ['For decoration; (a) PAT, (b) NEH', false],
                    ['For rear-view mirror reading; (a) CAT, (b) WOW', false],
                    ['For rear-view mirror reading; (a) CAN, (b) TAP', false],
                ],
            ],
            [
                'name' => 'Q27. State the number of lines of symmetry of: (a) a square, (b) a rectangle (non-square), and (c) a rhombus (non-square).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) Square: 4; (b) Rectangle: 2; (c) Rhombus: 2.',
                'options' => [
                    ['(a) 4, (b) 2, (c) 2', true],
                    ['(a) 4, (b) 4, (c) 2', false],
                    ['(a) 2, (b) 2, (c) 1', false],
                    ['(a) 4, (b) 2, (c) 4', false],
                ],
            ],
            [
                'name' => 'Q28. In Shape A (1 × 2 rectangle on page 168), explain how to place a mirror to get: (a) Shape 2 (a 1 × 2 rectangle), (b) Shape 3 (an L-shaped 3-square tromino), and (c) Shape 4 (a 1 × 3 rectangle).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) Vertically on the middle line of A (1 square reflects to 1×2); (b) Diagonally at 45° across one square; (c) Vertically across the middle of the second square (1.5 squares reflect to 3 squares).',
                'options' => [
                    ['(a) Middle vertical line, (b) 45° diagonal across one square, (c) Vertical line at 1.5 squares', true],
                    ['(a) Bottom edge, (b) Outer edge, (c) Middle vertical line', false],
                    ['(a) 45° diagonal, (b) Bottom edge, (c) Outer edge', false],
                    ['(a) Outer edge, (b) Middle vertical line, (c) Bottom edge', false],
                ],
            ],
            [
                'name' => 'Q29. In Challenge 3 (page 166), you fold a square paper twice. Where must you cut to make a square hole in the centre of the opened paper, and how many cuts are needed?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Cut at the folded centre corner (where the two fold lines meet) using 2 perpendicular straight cuts.',
                'options' => [
                    ['At the folded centre corner; 2 perpendicular cuts', true],
                    ['At the outer open corner; 4 cuts', false],
                    ['Along the outer edge; 1 cut', false],
                    ['At the folded centre corner; 1 curved cut', false],
                ],
            ],
            [
                'name' => 'Q30. Describe how to make a symmetrical paper airplane and explain why it flies longer than an asymmetrical plane (page 165).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Fold the rectangular paper in half along the middle, fold both top corners symmetrically to the centre line, and fold the wings equally on both sides. Because both sides are balanced, it flies straight and for a longer time.',
                'options' => [
                    ['Fold symmetrically along centre line; equal balanced wings help it fly longer', true],
                    ['Fold one wing bigger than the other; uneven wings make it fly longer', false],
                    ['Fold randomly without a centre line; both fly the same', false],
                    ['Cut off one wing so it spins faster', false],
                ],
            ],
            [
                'name' => 'Q31. Look at the two tile designs on page 172 (pink vs pink-green-blue). How are the shapes arranged, and would the design look the same if only one colour is used?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Rhombuses are arranged in groups of 3 to look like cubes/hexagons with no gaps or overlaps. If only one colour is used, the 3D cube/colour pattern disappears and it looks like a plain uniform grid.',
                'options' => [
                    ['Rhombuses fit with no gaps/overlaps; using one colour hides the 3D/colour pattern', true],
                    ['Circles overlap with gaps; using one colour looks identical', false],
                    ['Squares have large gaps; using one colour makes it larger', false],
                    ['Only triangles are used; using one colour changes the number of sides', false],
                ],
            ],

            // Section D: Long Answer (Q32–Q35)
            [
                'name' => 'Q32. Explain what a "line of symmetry" is. Classify these shapes as Symmetrical or Non-symmetrical and state their number of lines of symmetry: (a) Square, (b) Scalene triangle, (c) Equilateral triangle, (d) Isosceles trapezium.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'A line of symmetry divides a shape into two identical halves. (a) Square: Symmetrical, 4 lines; (b) Scalene triangle: Non-symmetrical, 0 lines; (c) Equilateral triangle: Symmetrical, 3 lines; (d) Isosceles trapezium: Symmetrical, 1 line.',
                'options' => [
                    ['(a) Symmetrical (4), (b) Non-symmetrical (0), (c) Symmetrical (3), (d) Symmetrical (1)', true],
                    ['(a) Symmetrical (2), (b) Symmetrical (1), (c) Symmetrical (3), (d) Non-symmetrical (0)', false],
                    ['(a) Symmetrical (4), (b) Non-symmetrical (0), (c) Symmetrical (1), (d) Symmetrical (2)', false],
                    ['(a) Symmetrical (4), (b) Symmetrical (3), (c) Symmetrical (3), (d) Symmetrical (4)', false],
                ],
            ],
            [
                'name' => 'Q33. Describe the "cut, slide, and paste" method used in "Making a catty wall!" (page 173). Why can any square tile modified this way cover a wall with no gaps and no overlaps?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Mark a shape (cat\'s head and ears) at the top of a square, cut it out, slide it straight down to the bottom edge, and tape it. Because the bump added at the bottom is the exact shape removed from the top, adjacent tiles lock together with no gaps or overlaps.',
                'options' => [
                    ['Cut top outline, slide to bottom, tape; the added bottom matches the removed top exactly', true],
                    ['Fold the square 4 times and cut all corners; tiles overlap each other', false],
                    ['Cut a shape from the left and throw it away; tiles leave gaps', false],
                    ['Rotate the square 45° and glue randomly', false],
                ],
            ],
            [
                'name' => 'Q34. In "Games with a Mirror" (page 168), list all digits from 0 to 9 that have vertical symmetry. Then write four 3-digit numbers and four 4-digit numbers that read the same in a vertical mirror placed at the centre.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Vertically symmetric digits: 0, 1, 8. 3-digit examples: 101, 111, 181, 808. 4-digit examples: 1001, 1881, 8008, 8118.',
                'options' => [
                    ['Digits: 0, 1, 8; 3-digit: 101, 111, 181, 808; 4-digit: 1001, 1881, 8008, 8118', true],
                    ['Digits: 0, 1, 6, 8; 3-digit: 686, 181, 606, 808; 4-digit: 6006, 1881, 8008, 6116', false],
                    ['Digits: 0, 1, 2, 8; 3-digit: 121, 202, 181, 808; 4-digit: 1221, 1881, 2002, 8008', false],
                    ['Digits: 1, 3, 8; 3-digit: 131, 303, 181, 838; 4-digit: 1331, 3003, 1881, 8338', false],
                ],
            ],
            [
                'name' => 'Q35. Explain how to complete symmetrical shapes on a dot grid (pages 167 and 169): (a) If a line goes 2 dots right and 1 dot up on the left of a vertical line of symmetry, how must it be drawn on the right? (b) How can you check your completed shape using a mirror or paper folding?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) On the right of the vertical line of symmetry, it must mirror in the opposite horizontal direction: 2 dots left and 1 dot up (equal distance from the line of symmetry). (b) Place a mirror on the line of symmetry or fold along it to verify both halves match.',
                'options' => [
                    ['(a) Mirror 2 dots left and 1 dot up at equal distance; (b) Check by mirror or folding along the line', true],
                    ['(a) Draw 2 dots right and 1 dot down; (b) Weigh the dot grid', false],
                    ['(a) Draw 4 dots left and 2 dots up; (b) Cannot be checked', false],
                    ['(a) Draw 1 dot right and 2 dots up; (b) Cut out the dots', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Ink Design & Paper Airplane): A student makes an Ink Design by folding paper in half, sprinkling paint on the fold, and pressing it. Next, she folds a paper airplane (Fig. 8). Answer: (i) Why are both sides of the Ink Design identical? (ii) How many lines of symmetry does Fig. 8 of the paper airplane have? (iii) Which plane flies longer: symmetrical or asymmetrical?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Pressing the folded paper spreads the paint equally on both halves across the fold (line of symmetry). (ii) 1 line of symmetry. (iii) Symmetrical plane.',
                'options' => [
                    ['(i) Paint spreads equally across the fold, (ii) 1 line, (iii) Symmetrical plane', true],
                    ['(i) Paint dries on one side only, (ii) 4 lines, (iii) Asymmetrical plane', false],
                    ['(i) Paint spreads equally across the fold, (ii) 0 lines, (iii) Asymmetrical plane', false],
                    ['(i) Paint spreads equally across the fold, (ii) 2 lines, (iii) Both fly equally', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Bablu Chacha\'s Tile Shop): Bablu Chacha creates hexagonal and square tiles using triangles, rhombuses, and squares (page 171), and Mini lays a floor pattern (page 172). Answer: (i) What two conditions must Mini\'s floor pattern follow? (ii) Name two shapes used in Bablu Chacha\'s tiles. (iii) How many lines of symmetry does a regular hexagon have?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) No overlaps and no gaps. (ii) Triangles, rhombuses, squares (any two). (iii) 6 lines of symmetry.',
                'options' => [
                    ['(i) No overlaps and no gaps, (ii) Triangles and rhombuses, (iii) 6 lines', true],
                    ['(i) Many gaps, (ii) Circles and ovals, (iii) 4 lines', false],
                    ['(i) No overlaps and no gaps, (ii) Triangles and rhombuses, (iii) 2 lines', false],
                    ['(i) Overlaps allowed, (ii) Cubes and cones, (iii) 6 lines', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Catty Wall Tessellation): Students make a "catty wall" (page 173) by cutting a cat\'s head and ears from the top of a square and sliding the piece to the bottom. Answer: (i) What transformation moves the cut top piece to the bottom? (ii) Do the resulting tiles leave any gaps? (iii) Name the three steps summarised at the bottom of page 173.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Sliding (translation). (ii) No, they fit perfectly without any gaps or overlaps. (iii) "Just cut, slide, and paste."',
                'options' => [
                    ['(i) Sliding, (ii) No gaps or overlaps, (iii) Cut, slide, and paste', true],
                    ['(i) Folding, (ii) Large gaps, (iii) Fold, tear, and throw', false],
                    ['(i) Sliding, (ii) Many overlaps, (iii) Cut, flip, and fold', false],
                    ['(i) Rotating, (ii) No gaps or overlaps, (iii) Draw, erase, and colour', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Fun with Symmetry, Board Set-2', $questions);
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
