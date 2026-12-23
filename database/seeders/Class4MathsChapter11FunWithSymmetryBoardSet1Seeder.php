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

class Class4MathsChapter11FunWithSymmetryBoardSet1Seeder extends Seeder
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
                'name' => 'Q1. In the Ink Design activity (page 164), what is the fold line that divides the design into two equal halves called?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The line that divides a symmetrical design into two equal halves is called the line of symmetry.',
                'options' => [
                    ['Line of symmetry', true],
                    ['Diagonal line', false],
                    ['Boundary line', false],
                    ['Curved line', false],
                ],
            ],
            [
                'name' => 'Q2. How many lines of symmetry can you see in the unfolded paper airplane sheet (Fig. 8 on page 165)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Fig. 8 has 1 vertical line of symmetry down the middle.',
                'options' => [
                    ['1', true],
                    ['0', false],
                    ['4', false],
                    ['8', false],
                ],
            ],
            [
                'name' => 'Q3. Which paper airplane flies better and for a longer time (page 165)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A symmetrical paper airplane has balanced wings and flies for a longer time than an asymmetrical one.',
                'options' => [
                    ['A symmetrical plane', true],
                    ['An asymmetrical plane', false],
                    ['A plane with no wings', false],
                    ['A torn plane', false],
                ],
            ],
            [
                'name' => 'Q4. Rani folds a square sheet of paper twice and makes a straight cut at the folded centre corner (page 166). When she opens the paper, where does the hole appear?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Cutting the folded centre corner creates a hole right in the centre of the opened paper.',
                'options' => [
                    ['In the centre of the paper', true],
                    ['Only at one outer corner', false],
                    ['Outside the paper', false],
                    ['No hole appears', false],
                ],
            ],
            [
                'name' => 'Q5. In Challenge 3 (page 166), after folding a square paper twice, how many straight cuts are required at the folded centre corner to make a square hole in the centre?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Two perpendicular straight cuts (an L-shaped cut) at the folded corner open up into a square hole in the centre.',
                'options' => [
                    ['2 cuts', true],
                    ['1 cut', false],
                    ['4 cuts', false],
                    ['8 cuts', false],
                ],
            ],
            [
                'name' => 'Q6. Which of the following shapes shown on page 167 is symmetrical?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'All four shapes on page 167 (kite, envelope, upward arrow, and symmetric arrowhead triangle) are symmetrical.',
                'options' => [
                    ['All of them (kite, envelope, arrow, arrowhead)', true],
                    ['Only the kite', false],
                    ['None of them', false],
                    ['Only the envelope', false],
                ],
            ],
            [
                'name' => 'Q7. What is another name for a mirror line (page 168)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 168 states: "I will call this line a mirror line or line of reflection."',
                'options' => [
                    ['Line of reflection', true],
                    ['Line of rotation', false],
                    ['Number line', false],
                    ['Sliding line', false],
                ],
            ],
            [
                'name' => 'Q8. In Shape A (a 1 × 2 rectangle of two squares on page 168), where should you place a mirror to get Shape 5 (a 2 × 2 square of four squares)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Placing the mirror horizontally along the bottom (or top) edge of Shape A reflects the 1 × 2 rectangle into a 2 × 2 square.',
                'options' => [
                    ['Horizontally along the bottom or top long edge of Shape A', true],
                    ['Vertically in the middle of Shape A', false],
                    ['Vertically along the right short edge of Shape A', false],
                    ['Diagonally across one corner', false],
                ],
            ],
            [
                'name' => 'Q9. Which 3-digit number has the SAME mirror image when a vertical mirror is placed through its middle digit (page 168)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'In 181, the digits 1 and 8 are vertically symmetric, so 181 looks the same in a vertical mirror.',
                'options' => [
                    ['181', true],
                    ['686', false],
                    ['123', false],
                    ['456', false],
                ],
            ],
            [
                'name' => 'Q10. Why is the word AMBULANCE written in reverse on the front of an ambulance (page 169)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'So that drivers looking in their rear-view mirror see the mirror image and read "AMBULANCE" correctly.',
                'options' => [
                    ['So drivers can read it correctly in their rear-view mirror', true],
                    ['Because the painter made a spelling mistake', false],
                    ['To make the letters look colourful', false],
                    ['Because ambulances drive backwards', false],
                ],
            ],
            [
                'name' => 'Q11. Which word on page 169 reads the same even after left-right mirror reflection?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'W, O, and W are all vertically symmetric, so WOW reads WOW in a vertical mirror.',
                'options' => [
                    ['WOW', true],
                    ['TAP', false],
                    ['CAN', false],
                    ['HEN', false],
                ],
            ],
            [
                'name' => 'Q12. How many lines of symmetry does a square have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A square has 4 lines of symmetry (1 vertical, 1 horizontal, and 2 diagonals).',
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['1', false],
                    ['0', false],
                ],
            ],
            [
                'name' => 'Q13. How many lines of symmetry does a rectangle (that is not a square) have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A rectangle has 2 lines of symmetry (1 vertical and 1 horizontal).',
                'options' => [
                    ['2', true],
                    ['4', false],
                    ['1', false],
                    ['3', false],
                ],
            ],
            [
                'name' => 'Q14. When making a floor or tile pattern (pages 170–172), what two rules must the tiles follow?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 172 states: "Remember there should be no overlaps and no gaps."',
                'options' => [
                    ['No overlaps and no gaps', true],
                    ['Large gaps and many overlaps', false],
                    ['Only circular tiles can be used', false],
                    ['All tiles must be different sizes', false],
                ],
            ],
            [
                'name' => 'Q15. In the "Making a catty wall!" activity (page 173), after cutting the cat\'s head and ears from the top of a square, what do you do with the cut piece?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Step 2 says: "slide the top piece down to align with the larger piece" and tape them together.',
                'options' => [
                    ['Slide it down to the bottom edge and tape it', true],
                    ['Throw it away', false],
                    ['Fold it into an airplane', false],
                    ['Cut it into 10 tiny pieces', false],
                ],
            ],
            [
                'name' => 'Q16. In the nature walk activity (page 174), which natural object is specifically pointed out as being symmetrical?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The children say: "Look at these leaves, they too look symmetrical" and "Look! That butterfly is so symmetrical."',
                'options' => [
                    ['A butterfly and leaves', true],
                    ['A broken stone', false],
                    ['A crooked branch', false],
                    ['A pile of sand', false],
                ],
            ],
            [
                'name' => 'Q17. How many lines of symmetry does an equilateral triangle (all 3 sides equal) have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'An equilateral triangle has 3 lines of symmetry.',
                'options' => [
                    ['3', true],
                    ['1', false],
                    ['2', false],
                    ['0', false],
                ],
            ],
            [
                'name' => 'Q18. Which movement terms are used when creating tile patterns (page 170)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 170 mentions sliding, flipping, rotating, standing, and sleeping.',
                'options' => [
                    ['Sliding, flipping, and rotating', true],
                    ['Adding and subtracting only', false],
                    ['Weighing and pouring', false],
                    ['Crumpling and tearing', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): A scalene triangle (all three sides different) has 0 lines of symmetry. Reason (R): No fold can make two unequal sides match each other exactly.',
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
                'name' => 'Q20. Assertion (A): The catty wall tiles on page 173 leave gaps when placed side by side. Reason (R): What is cut from the top of the square is slid to the bottom, keeping the tile area and fit exact.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (the tiles fit perfectly without any gaps or overlaps), while R is true.',
                'options' => [
                    ['A is false, but R is true', true],
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                ],
            ],

            // Section B: Very Short Answer (Q21–Q25)
            [
                'name' => 'Q21. What is a line of symmetry? Give one example from everyday life mentioned on page 164.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'A line of symmetry divides a shape or design into two identical halves; examples include rangolis, masks, bead strings, and buildings.',
                'options' => [
                    ['A line dividing a design into two equal halves; e.g., rangolis or masks', true],
                    ['A line that cuts a paper into unequal pieces; e.g., a broken stick', false],
                    ['A curved boundary around a circle', false],
                    ['A line that only exists on numbers', false],
                ],
            ],
            [
                'name' => 'Q22. Which single digits from 0 to 9 look the same in a vertical mirror?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '0, 1, and 8 look the same in a vertical mirror.',
                'options' => [
                    ['0, 1, and 8', true],
                    ['2, 5, and 7', false],
                    ['4, 6, and 9', false],
                    ['1, 2, and 3', false],
                ],
            ],
            [
                'name' => 'Q23. State the number of lines of symmetry of: (a) a square and (b) a rectangle.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) Square: 4 lines of symmetry; (b) Rectangle: 2 lines of symmetry.',
                'options' => [
                    ['(a) 4, (b) 2', true],
                    ['(a) 2, (b) 4', false],
                    ['(a) 4, (b) 4', false],
                    ['(a) 1, (b) 2', false],
                ],
            ],
            [
                'name' => 'Q24. Name two shapes used by Bablu Chacha to make his decorative tiles on page 171.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Triangles, rhombuses, squares, and hexagons (any two).',
                'options' => [
                    ['Triangles and rhombuses (or squares / hexagons)', true],
                    ['Circles and ovals only', false],
                    ['Spheres and cones', false],
                    ['Cylinders and cubes', false],
                ],
            ],
            [
                'name' => 'Q25. On page 169, four mirrored words are shown. Identify the first two words: (a) mirrored TAP and (b) mirrored CAN.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'The mirrored words are (a) TAP and (b) CAN.',
                'options' => [
                    ['(a) TAP, (b) CAN', true],
                    ['(a) PAT, (b) NAC', false],
                    ['(a) WOW, (b) HEN', false],
                    ['(a) CAT, (b) BAT', false],
                ],
            ],

            // Section C: Short Answer (Q26–Q31)
            [
                'name' => 'Q26. Describe the four steps to make a symmetrical Ink Design (page 164).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Step 1: Fold a sheet of paper in half. Step 2: Open it and sprinkle drops of water colours in the centre of the fold. Step 3: Fold and press to spread the colour evenly. Step 4: Open to see the symmetrical pattern.',
                'options' => [
                    ['Fold in half, open & sprinkle colour on the fold, press closed, open to see symmetry', true],
                    ['Sprinkle colour on an unfolded sheet and let it dry without folding', false],
                    ['Cut the paper into 4 squares and glue them randomly', false],
                    ['Draw a circle and colour only one side', false],
                ],
            ],
            [
                'name' => 'Q27. In Games with a Mirror (page 168), Shape A is a 1 × 2 rectangle. Explain where to place the mirror on Shape A to obtain: (a) Shape 1 (a 1 × 1 square), (b) Shape 5 (a 2 × 2 square), and (c) Shape 6 (a 1 × 4 rectangle).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) Vertically along the middle line of Shape A (covering half); (b) Horizontally along the bottom/top long edge; (c) Vertically along the outer right/left short edge.',
                'options' => [
                    ['(a) Middle vertical line, (b) Bottom/top horizontal edge, (c) Outer vertical short edge', true],
                    ['(a) Outer vertical edge, (b) Middle vertical line, (c) Bottom horizontal edge', false],
                    ['(a) Diagonally, (b) Outer vertical edge, (c) Middle horizontal line', false],
                    ['(a) Bottom horizontal edge, (b) Diagonally, (c) Middle vertical line', false],
                ],
            ],
            [
                'name' => 'Q28. Identify the four mirrored words on page 169 and state whether a vertical (left/right) or horizontal (top/bottom) mirror is needed to read "CAN" (shown upside down).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'The four words are TAP, CAN, WOW, HEN. For "CAN" (flipped top-to-bottom), a horizontal mirror is placed along the top or bottom.',
                'options' => [
                    ['Words: TAP, CAN, WOW, HEN; CAN needs a horizontal mirror', true],
                    ['Words: TAP, CAN, WOW, HEN; CAN needs a vertical mirror', false],
                    ['Words: CAT, WOW, HEN, BAT; CAN needs a horizontal mirror', false],
                    ['Words: PAT, NAC, WOW, NEH; CAN needs a vertical mirror', false],
                ],
            ],
            [
                'name' => 'Q29. State the number of sides and lines of symmetry for: (a) an equilateral triangle, (b) a square, and (c) a regular hexagon.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 3 sides, 3 lines of symmetry; (b) 4 sides, 4 lines of symmetry; (c) 6 sides, 6 lines of symmetry.',
                'options' => [
                    ['(a) 3 sides, 3 lines; (b) 4 sides, 4 lines; (c) 6 sides, 6 lines', true],
                    ['(a) 3 sides, 1 line; (b) 4 sides, 2 lines; (c) 6 sides, 3 lines', false],
                    ['(a) 3 sides, 3 lines; (b) 4 sides, 2 lines; (c) 6 sides, 4 lines', false],
                    ['(a) 3 sides, 0 lines; (b) 4 sides, 4 lines; (c) 6 sides, 6 lines', false],
                ],
            ],
            [
                'name' => 'Q30. In "Tiling the Tiles" (page 170), how are the green and blue rectangular tiles arranged to cover the grid without gaps or overlaps?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'The rectangles alternate in standing (vertical) and sleeping (horizontal) positions and in colour (green and blue), repeating a unit (such as 8 rectangles) with no gaps or overlaps.',
                'options' => [
                    ['Alternating standing and sleeping rectangles in green and blue with no gaps/overlaps', true],
                    ['All rectangles placed vertically with large gaps between them', false],
                    ['Only blue triangles overlapping each other', false],
                    ['Circular tiles placed randomly', false],
                ],
            ],
            [
                'name' => 'Q31. In Challenge 2 (page 166), a piece of paper is folded once and two straight cuts are made in the middle of the folded edge (forming a V-notch). What happens when you open the folded paper?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Because the paper was folded in half, the 2 cuts on the fold mirror onto the other half, forming a 4-sided diamond-shaped hole in the middle when opened.',
                'options' => [
                    ['It opens into a 4-sided diamond-shaped hole in the middle', true],
                    ['It disappears completely', false],
                    ['It forms a 3-sided triangle on only one side', false],
                    ['It cuts the paper into 4 separate pieces', false],
                ],
            ],

            // Section D: Long Answer (Q32–Q35)
            [
                'name' => 'Q32. Explain the four steps of "Making a catty wall!" (page 173) and why the cat-shaped tiles fit together without any gaps or overlaps.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Step 1: Mark the cat\'s head and ears on the top of a square. Step 2: Cut along the outline and slide the top piece straight down to the bottom edge. Step 3: Tape the pieces together. Step 4: Trace the tile repeatedly and draw faces. They fit with no gaps or overlaps because the shape cut from the top matches the piece added at the bottom.',
                'options' => [
                    ['Mark top, cut & slide to bottom, tape, trace; fits because cut top matches added bottom', true],
                    ['Fold twice, cut corners, open, and leave gaps between tiles', false],
                    ['Cut a circle from the middle and throw away the rest', false],
                    ['Draw random cats of different sizes so they overlap', false],
                ],
            ],
            [
                'name' => 'Q33. Using the digits 0, 1, and 8 (which stay the same in a vertical mirror), form four 4-digit numbers whose vertical mirror image is the same number. Where must the mirror be kept?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'The mirror is kept vertically in the centre of the 4-digit number (between the 2nd and 3rd digits). Palindromic numbers using 0, 1, 8 like 1001, 1881, 8008, 8118 look the same.',
                'options' => [
                    ['1001, 1881, 8008, 8118; vertical mirror placed in the middle', true],
                    ['1234, 5678, 1020, 8090; horizontal mirror placed at the bottom', false],
                    ['1001, 1881, 6886, 9009; vertical mirror placed in the middle', false],
                    ['1111, 2222, 3333, 4444; vertical mirror placed in the middle', false],
                ],
            ],
            [
                'name' => 'Q34. Compare the symmetry of four shapes: (a) an equilateral triangle, (b) an isosceles triangle (two sides equal), (c) a square, and (d) a rectangle. State the number of lines of symmetry for each.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Equilateral triangle: 3 lines; (b) Isosceles triangle: 1 line; (c) Square: 4 lines; (d) Rectangle: 2 lines.',
                'options' => [
                    ['(a) 3, (b) 1, (c) 4, (d) 2', true],
                    ['(a) 1, (b) 1, (c) 2, (d) 2', false],
                    ['(a) 3, (b) 2, (c) 4, (d) 4', false],
                    ['(a) 3, (b) 0, (c) 4, (d) 2', false],
                ],
            ],
            [
                'name' => 'Q35. Explain how to make a symmetrical paper airplane (page 165) and answer: (a) How many lines of symmetry does Fig. 8 have? (b) Where do you place a mirror on Fig. 8 to see the left half? (c) What happens if you make an asymmetrical paper airplane and fly both?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Fig. 8 has 1 vertical line of symmetry. (b) Place the mirror along the centre vertical fold line. (c) The symmetrical plane flies smoothly and for a longer time, while the asymmetrical plane tilts or falls quickly.',
                'options' => [
                    ['(a) 1 line, (b) Along the centre vertical line, (c) Symmetrical plane flies longer', true],
                    ['(a) 4 lines, (b) Along the bottom edge, (c) Asymmetrical plane flies longer', false],
                    ['(a) 0 lines, (b) Anywhere on the paper, (c) Both fly identically', false],
                    ['(a) 2 lines, (b) Diagonally, (c) Neither plane can fly', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Rani\'s Paper Folding & Cutting): Rani takes a square sheet of paper, folds it twice into quarters, and makes a straight cut at the folded centre corner and two square cuts on two sides (page 166). Answer: (i) How many layers of paper are formed after folding twice? (ii) Where does the corner cut appear when opened? (iii) How many cuts at the folded corner make a square hole in the centre?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Folding once gives 2 layers; folding twice gives 4 layers. (ii) In the centre of the opened paper. (iii) 2 perpendicular cuts.',
                'options' => [
                    ['(i) 4 layers, (ii) In the centre, (iii) 2 cuts', true],
                    ['(i) 2 layers, (ii) At one corner, (iii) 4 cuts', false],
                    ['(i) 4 layers, (ii) At the outer edge, (iii) 1 cut', false],
                    ['(i) 8 layers, (ii) In the centre, (iii) 2 cuts', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Mirror Words & Numbers): A teacher shows the words "AMBULANCE" (reversed on an ambulance) and "WOW", and the number "181". Answer: (i) Why is AMBULANCE written in reverse on the front of the vehicle? (ii) Which of WOW and HEN looks the same in a vertical mirror without reversing? (iii) Which digits among 1, 8, and 6 look the same in a vertical mirror?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) So drivers read it correctly in their rear-view mirror. (ii) WOW. (iii) 1 and 8 (not 6).',
                'options' => [
                    ['(i) For rear-view mirror reading, (ii) WOW, (iii) 1 and 8', true],
                    ['(i) For rear-view mirror reading, (ii) HEN, (iii) 1, 8, and 6', false],
                    ['(i) For decoration, (ii) WOW, (iii) 6 only', false],
                    ['(i) For rear-view mirror reading, (ii) Both WOW and HEN, (iii) 8 only', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Nature Walk Project): During a nature walk (page 174), students collect fallen leaves and flowers and observe a butterfly. Answer: (i) Is a butterfly symmetrical or non-symmetrical? (ii) How should students check if a collected leaf is symmetrical? (iii) In their project file, how are the leaves categorised?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Symmetrical. (ii) By folding the leaf along its central vein or using a mirror to see if both halves match. (iii) Into symmetrical and non-symmetrical leaves.',
                'options' => [
                    ['(i) Symmetrical, (ii) Fold along centre vein / use mirror, (iii) Symmetrical and non-symmetrical', true],
                    ['(i) Non-symmetrical, (ii) Weigh it on a balance, (iii) Green and brown only', false],
                    ['(i) Symmetrical, (ii) Measure its capacity in ml, (iii) Big and small only', false],
                    ['(i) Non-symmetrical, (ii) Fold along centre vein, (iii) Symmetrical and non-symmetrical', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Fun with Symmetry, Board Set-1', $questions);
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
