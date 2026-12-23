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

class Class4MathsChapter11FunWithSymmetryBoardSet3Seeder extends Seeder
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
                'name' => 'Q1. In Grade 3 and Grade 4, where have we explored symmetry (page 164)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 164 mentions rangolis, masks, bead strings, and buildings.',
                'options' => [
                    ['Rangolis, masks, bead strings, and buildings', true],
                    ['Only in addition tables', false],
                    ['Only in weighing balances', false],
                    ['Only in dripping taps', false],
                ],
            ],
            [
                'name' => 'Q2. In Making a Paper Airplane (page 165), Fig. 3, Fig. 4, and Fig. 5 all have:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'They all have a vertical line of symmetry down the centre.',
                'options' => [
                    ['A vertical line of symmetry down the centre', true],
                    ['No line of symmetry', false],
                    ['4 lines of symmetry', false],
                    ['Only a diagonal line of symmetry', false],
                ],
            ],
            [
                'name' => 'Q3. When a square paper is folded twice, it is folded into:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Folding a square in half and then in half again divides it into 4 quarters (4 layers).',
                'options' => [
                    ['4 quarters (4 layers)', true],
                    ['2 halves (2 layers)', false],
                    ['3 thirds (3 layers)', false],
                    ['6 sixths (6 layers)', false],
                ],
            ],
            [
                'name' => 'Q4. In Challenge 2 (page 166), a paper is folded once and 2 cuts are made in the middle of the fold. How many sides does the resulting hole/cutout have when opened?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The 2 cuts on the fold double when opened to form a 4-sided shape.',
                'options' => [
                    ['4 sides', true],
                    ['2 sides', false],
                    ['3 sides', false],
                    ['8 sides', false],
                ],
            ],
            [
                'name' => 'Q5. Which of the following shapes on page 167 has ONLY 1 line of symmetry?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A kite (shown on page 167) has 1 line of symmetry.',
                'options' => [
                    ['A kite', true],
                    ['A square', false],
                    ['A regular hexagon', false],
                    ['A circle', false],
                ],
            ],
            [
                'name' => 'Q6. In Shape A (1 × 2 rectangle on page 168), how do you get Shape 2 (a 1 × 2 rectangle)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Place the mirror vertically in the middle of Shape A so 1 square reflects onto 1 square, forming a 1 × 2 rectangle.',
                'options' => [
                    ['Place a vertical mirror along the middle line of Shape A', true],
                    ['Place a horizontal mirror along the bottom edge of Shape A', false],
                    ['Place a vertical mirror at the right edge of Shape A', false],
                    ['Place a mirror behind the page', false],
                ],
            ],
            [
                'name' => 'Q7. Which 4-digit number has the SAME mirror image in a vertical mirror placed at the centre?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1881 has digits 1 and 8 which are vertically symmetric, and it reads the same backwards and forwards.',
                'options' => [
                    ['1881', true],
                    ['1234', false],
                    ['6886', false],
                    ['1021', false],
                ],
            ],
            [
                'name' => 'Q8. On page 169, which word is shown flipped top-to-bottom (so a horizontal mirror is needed to read it)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'CAN (and the girl\'s card CAT) is flipped top-to-bottom.',
                'options' => [
                    ['CAN', true],
                    ['TAP', false],
                    ['HEN', false],
                    ['WOW', false],
                ],
            ],
            [
                'name' => 'Q9. How many lines of symmetry does a regular hexagon have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A regular hexagon has 6 lines of symmetry.',
                'options' => [
                    ['6', true],
                    ['3', false],
                    ['4', false],
                    ['2', false],
                ],
            ],
            [
                'name' => 'Q10. Which shape has MORE lines of symmetry: a square or a non-square rectangle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A square has 4 lines of symmetry, whereas a non-square rectangle has 2.',
                'options' => [
                    ['A square (4 vs 2)', true],
                    ['A non-square rectangle (4 vs 2)', false],
                    ['Both have 2 lines', false],
                    ['Both have 4 lines', false],
                ],
            ],
            [
                'name' => 'Q11. In "Tiling the Tiles" (page 170), what colours are the rectangular tiles?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The rectangular tiles on page 170 are green and blue.',
                'options' => [
                    ['Green and blue', true],
                    ['Red and yellow', false],
                    ['Black and white', false],
                    ['Orange and purple', false],
                ],
            ],
            [
                'name' => 'Q12. What is the main rule when making floor patterns with tiles (page 172)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'No overlaps and no gaps.',
                'options' => [
                    ['There should be no overlaps and no gaps', true],
                    ['Tiles should overlap by half', false],
                    ['Leave 2 cm gaps between tiles', false],
                    ['Use only circular tiles', false],
                ],
            ],
            [
                'name' => 'Q13. In "Making a catty wall!" (page 173), what shape is the starting piece of paper?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Step 1 says: "Take a square piece of paper."',
                'options' => [
                    ['A square', true],
                    ['A circle', false],
                    ['A triangle', false],
                    ['A pentagon', false],
                ],
            ],
            [
                'name' => 'Q14. Why do the cat-shaped tiles fit perfectly without gaps or overlaps on page 173?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Because the piece cut from the top is slid straight down to the bottom, so the top cutout matches the bottom shape.',
                'options' => [
                    ['The piece cut from the top is slid to the bottom', true],
                    ['The tiles are stretched to fit', false],
                    ['The gaps are filled with tape', false],
                    ['Only half a tile is used', false],
                ],
            ],
            [
                'name' => 'Q15. Which of these has NO line of symmetry?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A scalene triangle has 0 lines of symmetry.',
                'options' => [
                    ['A scalene triangle', true],
                    ['An equilateral triangle', false],
                    ['A square', false],
                    ['A butterfly', false],
                ],
            ],
            [
                'name' => 'Q16. In the Nature Walk (page 174), students make a greeting card using:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 174 says: "Make a greeting card using imprints of leaves or dry flowers."',
                'options' => [
                    ['Imprints of leaves or dry flowers', true],
                    ['Plastic straws', false],
                    ['Bricks and stones', false],
                    ['Measuring cans', false],
                ],
            ],
            [
                'name' => 'Q17. If you fold a symmetrical leaf along its central line of symmetry, the two halves will:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The two halves match each other completely.',
                'options' => [
                    ['Match each other exactly', true],
                    ['Not touch each other', false],
                    ['Have different shapes', false],
                    ['Form a square', false],
                ],
            ],
            [
                'name' => 'Q18. Which of these 3-digit numbers is symmetric in a vertical mirror?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '808 is symmetric in a vertical mirror (8, 0, 8 all have vertical symmetry).',
                'options' => [
                    ['808', true],
                    ['606', false],
                    ['707', false],
                    ['909', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): An equilateral triangle has 3 lines of symmetry. Reason (R): All three sides and all three angles of an equilateral triangle are equal.',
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
                'name' => 'Q20. Assertion (A): 686 looks the same in a vertical mirror placed down its middle. Reason (R): In a vertical mirror, the digit 6 flips horizontally and does not look like 6.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (686 does not look the same), while R is true.',
                'options' => [
                    ['A is false, but R is true', true],
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                ],
            ],

            // Section B: Very Short Answer (Q21–Q25)
            [
                'name' => 'Q21. Give two examples of symmetry seen around you (from page 164 or 174).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Rangolis, masks, butterflies, and leaves (any two).',
                'options' => [
                    ['Butterfly and leaves (or rangolis and masks)', true],
                    ['A broken rock and a crooked stick', false],
                    ['A scalene triangle and random paint splashes', false],
                    ['Numbers 6 and 9', false],
                ],
            ],
            [
                'name' => 'Q22. How many lines of symmetry do these shapes have: (a) an equilateral triangle and (b) a scalene triangle?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) Equilateral triangle: 3; (b) Scalene triangle: 0.',
                'options' => [
                    ['(a) 3, (b) 0', true],
                    ['(a) 1, (b) 0', false],
                    ['(a) 3, (b) 1', false],
                    ['(a) 2, (b) 0', false],
                ],
            ],
            [
                'name' => 'Q23. Name two words from page 169 that require a vertical mirror (left/right) to be read correctly.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'TAP and HEN (and AMBULANCE on the ambulance).',
                'options' => [
                    ['TAP and HEN (or AMBULANCE)', true],
                    ['CAT and CAN only', false],
                    ['Only WOW', false],
                    ['DOG and RAT', false],
                ],
            ],
            [
                'name' => 'Q24. In "Making a catty wall!" (page 173), what are the three action words used to make the tile?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Cut, slide, and paste (tape).',
                'options' => [
                    ['Cut, slide, and paste', true],
                    ['Fold, crumple, and throw', false],
                    ['Weigh, pour, and measure', false],
                    ['Add, subtract, and multiply', false],
                ],
            ],
            [
                'name' => 'Q25. Write two 4-digit numbers made from 0, 1, and 8 that stay the same in a vertical mirror.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '1001 and 1881 (or 8008, 8118).',
                'options' => [
                    ['1001 and 1881 (or 8008, 8118)', true],
                    ['1234 and 5678', false],
                    ['6886 and 9009', false],
                    ['1010 and 8080', false],
                ],
            ],

            // Section C: Short Answer (Q26–Q31)
            [
                'name' => 'Q26. Explain how to test whether a paper cutout or leaf is symmetrical by folding.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Fold the cutout or leaf along a line; if one half covers the other half completely without any part sticking out, it is symmetrical and the fold is a line of symmetry.',
                'options' => [
                    ['Fold along a line; if both halves match completely, it is symmetrical', true],
                    ['Cut it into 4 pieces and weigh them', false],
                    ['Place it in water to see if it floats', false],
                    ['Trace only one edge of the leaf', false],
                ],
            ],
            [
                'name' => 'Q27. State the number of lines of symmetry of: (a) an isosceles triangle, (b) a rhombus (non-square), and (c) an isosceles trapezium.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 1, (b) 2, (c) 1.',
                'options' => [
                    ['(a) 1, (b) 2, (c) 1', true],
                    ['(a) 3, (b) 4, (c) 2', false],
                    ['(a) 1, (b) 4, (c) 2', false],
                    ['(a) 0, (b) 2, (c) 1', false],
                ],
            ],
            [
                'name' => 'Q28. In Shape A (1 × 2 rectangle on page 168), explain where to place a mirror to get: (a) Shape 3 (L-shape of 3 squares), (b) Shape 5 (2 × 2 square), and (c) Shape 6 (1 × 4 rectangle).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) Diagonally across one square of A; (b) Horizontally along the bottom/top edge of A; (c) Vertically at the outer short edge of A.',
                'options' => [
                    ['(a) 45° diagonal across one square, (b) Bottom/top horizontal edge, (c) Outer vertical short edge', true],
                    ['(a) Middle vertical line, (b) Outer vertical edge, (c) Bottom horizontal edge', false],
                    ['(a) Bottom edge, (b) 45° diagonal, (c) Middle vertical line', false],
                    ['(a) Outer vertical edge, (b) Middle vertical line, (c) 45° diagonal', false],
                ],
            ],
            [
                'name' => 'Q29. Explain why "WOW" looks the same in a vertical mirror, while "CAN" (written upside down on page 169) needs a horizontal mirror.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'W and O have vertical symmetry and WOW is palindromic, so a vertical mirror keeps it unchanged. CAN on page 169 is flipped top-to-bottom, so a horizontal mirror flips it back upright.',
                'options' => [
                    ['WOW is vertically symmetric & palindromic; CAN is flipped top-to-bottom so needs horizontal mirror', true],
                    ['WOW has no symmetry; CAN needs a vertical mirror', false],
                    ['Both WOW and CAN need a 45° diagonal mirror', false],
                    ['Neither word can be read in a mirror', false],
                ],
            ],
            [
                'name' => 'Q30. Describe how Mini makes a floor pattern (page 172) and how Bablu Chacha designs tiles (page 171).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Bablu Chacha arranges shapes like triangles, rhombuses, and squares inside hexagons/squares. Mini repeats tiles side by side to cover the floor with no overlaps and no gaps.',
                'options' => [
                    ['Bablu Chacha uses triangles/rhombuses/squares in hexagons/squares; Mini tiles with no gaps/overlaps', true],
                    ['Bablu Chacha uses only circles; Mini leaves large gaps between tiles', false],
                    ['Both use only crumpled paper', false],
                    ['Mini overlaps tiles so half of each tile is hidden', false],
                ],
            ],
            [
                'name' => 'Q31. In Challenge 1 (page 166), Rani folds a square paper twice, cuts a straight line at the folded centre corner, and cuts two squares on two sides. What appears when she opens the paper?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'A symmetrical hole in the centre (from the corner cut) and symmetrical square cutouts along the edges/sides.',
                'options' => [
                    ['A hole in the centre and symmetrical square cutouts on the sides', true],
                    ['Only one square cutout on one side', false],
                    ['A single circle in one corner', false],
                    ['No holes or cutouts appear', false],
                ],
            ],

            // Section D: Long Answer (Q32–Q35)
            [
                'name' => 'Q32. Explain the Ink Design activity (page 164) and the Paper Airplane activity (page 165). Why is symmetry important in both?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'In Ink Design, folding in half and pressing spreads paint equally across the fold (line of symmetry) to form a balanced pattern. In Paper Airplane, folding both wings symmetrically across the centre line balances the plane so it flies straight and longer.',
                'options' => [
                    ['Ink Design spreads paint equally across fold; Paper Airplane balances wings to fly longer', true],
                    ['Ink Design uses no fold; Paper Airplane flies longer when asymmetrical', false],
                    ['Both activities avoid lines of symmetry', false],
                    ['Ink Design is for weighing; Paper Airplane is for capacity', false],
                ],
            ],
            [
                'name' => 'Q33. Compare these 5 shapes by writing their number of sides and number of lines of symmetry: (a) Equilateral triangle, (b) Isosceles triangle, (c) Rectangle, (d) Square, (e) Regular hexagon.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 3 sides, 3 lines; (b) 3 sides, 1 line; (c) 4 sides, 2 lines; (d) 4 sides, 4 lines; (e) 6 sides, 6 lines.',
                'options' => [
                    ['(a) 3,3; (b) 3,1; (c) 4,2; (d) 4,4; (e) 6,6', true],
                    ['(a) 3,1; (b) 3,0; (c) 4,4; (d) 4,4; (e) 6,3', false],
                    ['(a) 3,3; (b) 3,1; (c) 4,4; (d) 4,2; (e) 6,6', false],
                    ['(a) 3,3; (b) 3,3; (c) 4,2; (d) 4,4; (e) 6,4', false],
                ],
            ],
            [
                'name' => 'Q34. Describe the four steps of "Making a catty wall!" (page 173). How can you create other creative wall patterns using the same idea?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '1. Take a square and mark the cat\'s head/ears at the top. 2. Cut it out and slide it straight down to the bottom edge. 3. Tape the pieces together. 4. Trace repeatedly and draw faces. Other wavy or geometric outlines can also be cut from one side, slid to the opposite side, and taped to make gap-free tiles.',
                'options' => [
                    ['Mark top, cut & slide to bottom, tape, trace; same cut-slide-paste works for wavy/geometric tiles', true],
                    ['Fold twice, cut corners, open; works only for circles', false],
                    ['Cut random pieces and discard them; leaves gaps on the wall', false],
                    ['Only rectangles can tile a wall', false],
                ],
            ],
            [
                'name' => 'Q35. A student tests the numbers 181, 686, 101, and 808 with a vertical mirror placed down the middle. (a) Which numbers look the same? (b) Which number does NOT look the same and why? (c) Which digits from 0 to 9 have vertical symmetry?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 181, 101, and 808 look the same. (b) 686 does not look the same because 6 flips left-to-right. (c) 0, 1, and 8.',
                'options' => [
                    ['(a) 181, 101, 808; (b) 686 (6 flips); (c) 0, 1, 8', true],
                    ['(a) 181, 686; (b) 101; (c) 0, 1, 6, 8', false],
                    ['(a) 808 only; (b) 181, 686; (c) 1, 8', false],
                    ['(a) All four; (b) None; (c) 0, 1, 2, 8', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Mirror Shapes on a Grid): Using Shape A (a 1 × 2 rectangle of two squares) on page 168, a student places a mirror in different positions. Answer: (i) Which position gives a 1 × 1 square? (ii) Which position gives a 2 × 2 square? (iii) Which position gives a 1 × 4 rectangle?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Vertical mirror on the middle line of A. (ii) Horizontal mirror along the bottom/top edge of A. (iii) Vertical mirror on the outer short edge of A.',
                'options' => [
                    ['(i) Middle vertical line, (ii) Bottom/top horizontal edge, (iii) Outer short vertical edge', true],
                    ['(i) Outer short edge, (ii) Middle vertical line, (iii) Bottom horizontal edge', false],
                    ['(i) 45° diagonal, (ii) Outer short edge, (iii) Middle vertical line', false],
                    ['(i) Bottom horizontal edge, (ii) 45° diagonal, (iii) Outer short edge', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Symmetry in Traffic & Words): On the road, an ambulance has AMBULANCE written in reverse. In class, students study TAP, CAN, WOW, and HEN (page 169). Answer: (i) Why is AMBULANCE written in reverse? (ii) Which of the four class words is symmetric left-to-right? (iii) What is another name for a mirror line?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) To be read correctly in a rear-view mirror. (ii) WOW. (iii) Line of reflection.',
                'options' => [
                    ['(i) For rear-view mirror reading, (ii) WOW, (iii) Line of reflection', true],
                    ['(i) For decoration, (ii) TAP, (iii) Line of rotation', false],
                    ['(i) For rear-view mirror reading, (ii) CAN, (iii) Line of reflection', false],
                    ['(i) For rear-view mirror reading, (ii) HEN, (iii) Diagonal line', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Tiling Patterns): Students observe the green-and-blue rectangular tile pattern on page 170 and Mini\'s floor pattern on page 172. Answer: (i) What must be avoided when laying floor tiles? (ii) Name two movement words used to describe tile arrangements (page 170). (iii) How many rectangles form the repeating unit mentioned in the note on page 170?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Overlaps and gaps. (ii) Sliding, flipping, rotating (any two). (iii) 8 rectangles.',
                'options' => [
                    ['(i) Overlaps and gaps, (ii) Sliding and flipping (or rotating), (iii) 8 rectangles', true],
                    ['(i) Colours, (ii) Adding and subtracting, (iii) 3 rectangles', false],
                    ['(i) Overlaps and gaps, (ii) Weighing and pouring, (iii) 12 rectangles', false],
                    ['(i) Straight lines, (ii) Sliding and flipping, (iii) 2 rectangles', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Fun with Symmetry, Board Set-3', $questions);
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
