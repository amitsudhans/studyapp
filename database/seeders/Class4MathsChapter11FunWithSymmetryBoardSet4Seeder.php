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

class Class4MathsChapter11FunWithSymmetryBoardSet4Seeder extends Seeder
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
                'name' => 'Q1. In the Ink Design activity (page 164), what do you do after sprinkling drops of water colours on the centre fold?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Step 3 states: "Press it to spread the colour evenly."',
                'options' => [
                    ['Fold and press it to spread the colour evenly', true],
                    ['Cut the paper into 4 pieces', false],
                    ['Wash the paper under a tap', false],
                    ['Roll the paper into a cylinder', false],
                ],
            ],
            [
                'name' => 'Q2. How many lines of symmetry does an asymmetrical paper airplane have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'An asymmetrical plane has 0 lines of symmetry.',
                'options' => [
                    ['0', true],
                    ['1', false],
                    ['2', false],
                    ['4', false],
                ],
            ],
            [
                'name' => 'Q3. Mini folds a square sheet of paper and cuts it to create a symmetrical flower design (page 166). Folding and cutting creates:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Folding and cutting creates matching symmetrical patterns on all folded parts.',
                'options' => [
                    ['Symmetrical patterns', true],
                    ['Completely random unsymmetrical holes', false],
                    ['Only 1 hole in 1 corner', false],
                    ['No cuts at all', false],
                ],
            ],
            [
                'name' => 'Q4. Which of the following shapes on page 167 has a vertical line of symmetry?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The upward arrow (as well as the envelope, kite, and arrowhead) has a vertical line of symmetry.',
                'options' => [
                    ['Upward arrow', true],
                    ['A scalene triangle', false],
                    ['The letter R', false],
                    ['The digit 7', false],
                ],
            ],
            [
                'name' => 'Q5. In Shape A (1 × 2 rectangle on page 168), where do you place a mirror to get Shape 3 (an L-shaped 3-square tromino)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Place the mirror diagonally at 45° across one of the two squares of Shape A.',
                'options' => [
                    ['Diagonally across one square of Shape A', true],
                    ['Horizontally along the bottom edge', false],
                    ['Vertically in the middle', false],
                    ['Vertically at the outer edge', false],
                ],
            ],
            [
                'name' => 'Q6. Which of these digits does NOT have the same image in a vertical mirror?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5 flips left-to-right in a vertical mirror, whereas 0, 1, and 8 remain the same.',
                'options' => [
                    ['5', true],
                    ['0', false],
                    ['1', false],
                    ['8', false],
                ],
            ],
            [
                'name' => 'Q7. Which 4-digit number looks the same in a vertical mirror placed down its centre?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8008 uses 8 and 0 (vertically symmetric) and reads the same forwards and backwards.',
                'options' => [
                    ['8008', true],
                    ['8080', false],
                    ['1818', false],
                    ['6006', false],
                ],
            ],
            [
                'name' => 'Q8. On page 169, "TAP" is written backwards from right to left. Where should you place a mirror to read it as "TAP"?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Place a vertical mirror on the left or right side.',
                'options' => [
                    ['Vertically on the left or right side', true],
                    ['Horizontally at the top', false],
                    ['Horizontally at the bottom', false],
                    ['Behind the paper', false],
                ],
            ],
            [
                'name' => 'Q9. Which shape has 4 lines of symmetry?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A square has 4 lines of symmetry.',
                'options' => [
                    ['Square', true],
                    ['Non-square rectangle', false],
                    ['Equilateral triangle', false],
                    ['Isosceles trapezium', false],
                ],
            ],
            [
                'name' => 'Q10. Which shape has 2 lines of symmetry?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A non-square rectangle (and a non-square rhombus) has 2 lines of symmetry.',
                'options' => [
                    ['Non-square rectangle', true],
                    ['Square', false],
                    ['Equilateral triangle', false],
                    ['Scalene triangle', false],
                ],
            ],
            [
                'name' => 'Q11. Which of these shapes has 6 lines of symmetry?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A regular hexagon has 6 lines of symmetry.',
                'options' => [
                    ['Regular hexagon', true],
                    ['Square', false],
                    ['Rectangle', false],
                    ['Isosceles triangle', false],
                ],
            ],
            [
                'name' => 'Q12. In "Tiling the Tiles" (page 170), what shapes are used in the green and blue pattern?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 170 uses rectangles arranged in standing and sleeping orientations.',
                'options' => [
                    ['Rectangles', true],
                    ['Circles', false],
                    ['Pentagons', false],
                    ['Stars', false],
                ],
            ],
            [
                'name' => 'Q13. Who makes the decorative tiles shown at the top of page 171?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 171 states: "Bablu Chacha makes beautiful tiles of the kinds shown below."',
                'options' => [
                    ['Bablu Chacha', true],
                    ['Gulabo', false],
                    ['Magician Anvi', false],
                    ['Raju', false],
                ],
            ],
            [
                'name' => 'Q14. In "Making a catty wall!" (page 173), after sliding the cut top piece to the bottom, what do you use to join them?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Step 3 states: "Tape the pieces together."',
                'options' => [
                    ['Tape (or paste)', true],
                    ['Nails and hammer', false],
                    ['Scissors', false],
                    ['Water colours', false],
                ],
            ],
            [
                'name' => 'Q15. What happens if tiles overlap when making a floor pattern?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A proper tessellation/floor pattern (page 172) must have no overlaps and no gaps.',
                'options' => [
                    ['It breaks the tiling rule of no overlaps and no gaps', true],
                    ['It makes the pattern symmetrical', false],
                    ['It reduces the number of tiles to zero', false],
                    ['It is required by the rule', false],
                ],
            ],
            [
                'name' => 'Q16. In the Nature Walk (page 174), students categorise fallen leaves into:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 174 says: "Categorise the leaves into symmetrical and non-symmetrical."',
                'options' => [
                    ['Symmetrical and non-symmetrical', true],
                    ['Heavy and light', false],
                    ['Litres and millilitres', false],
                    ['Even and odd', false],
                ],
            ],
            [
                'name' => 'Q17. Which of these letters has a vertical line of symmetry?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Among A, F, G, J, only A has a vertical line of symmetry.',
                'options' => [
                    ['A', true],
                    ['F', false],
                    ['G', false],
                    ['J', false],
                ],
            ],
            [
                'name' => 'Q18. Which of these letters has BOTH a vertical and a horizontal line of symmetry?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'H (and O) has both a vertical and a horizontal line of symmetry.',
                'options' => [
                    ['H', true],
                    ['T', false],
                    ['A', false],
                    ['V', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): A non-square rectangle has 2 lines of symmetry. Reason (R): Folding a non-square rectangle along its vertical or horizontal midlines makes both halves match exactly.',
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
                'name' => 'Q20. Assertion (A): Folding a paper twice creates 2 layers. Reason (R): Each fold doubles the number of layers.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (folding twice creates 4 layers, not 2), while R is true.',
                'options' => [
                    ['A is false, but R is true', true],
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                ],
            ],

            // Section B: Very Short Answer (Q21–Q25)
            [
                'name' => 'Q21. State the number of lines of symmetry of: (a) Letter A and (b) Letter H.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) Letter A: 1 (vertical); (b) Letter H: 2 (vertical and horizontal).',
                'options' => [
                    ['(a) 1, (b) 2', true],
                    ['(a) 2, (b) 1', false],
                    ['(a) 1, (b) 1', false],
                    ['(a) 0, (b) 2', false],
                ],
            ],
            [
                'name' => 'Q22. When you fold a square sheet of paper twice, how many layers are formed? How many cuts at the folded centre corner make a square hole in the centre?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '4 layers are formed; 2 perpendicular cuts make a square hole in the centre.',
                'options' => [
                    ['4 layers; 2 cuts', true],
                    ['2 layers; 4 cuts', false],
                    ['4 layers; 1 cut', false],
                    ['8 layers; 2 cuts', false],
                ],
            ],
            [
                'name' => 'Q23. Name two natural things shown on page 174 that show symmetry.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Leaves and butterflies.',
                'options' => [
                    ['Leaves and butterflies', true],
                    ['Stones and clouds', false],
                    ['Puddles and sand', false],
                    ['Bricks and tyres', false],
                ],
            ],
            [
                'name' => 'Q24. Write two 3-digit numbers made from 0, 1, and 8 whose vertical mirror image is the same number.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '101 and 181 (or 808, 818, 111, 888).',
                'options' => [
                    ['101 and 181 (or 808, 818)', true],
                    ['123 and 456', false],
                    ['686 and 989', false],
                    ['180 and 810', false],
                ],
            ],
            [
                'name' => 'Q25. In "Tiling the Tiles" (page 170), name two terms used to describe how the rectangles are placed.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Standing and sleeping (or sliding, flipping, rotating).',
                'options' => [
                    ['Standing and sleeping (or sliding, flipping, rotating)', true],
                    ['Heavy and light', false],
                    ['Adding and subtracting', false],
                    ['Boiling and freezing', false],
                ],
            ],

            // Section C: Short Answer (Q26–Q31)
            [
                'name' => 'Q26. Explain how to make a symmetrical Ink Design (page 164) and why the fold line is called the line of symmetry.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Fold paper in half, sprinkle paint on the centre fold, press closed, and open. The fold line divides the design into two equal, matching halves, so it is the line of symmetry.',
                'options' => [
                    ['Fold, sprinkle paint on fold, press, open; fold divides design into two matching halves', true],
                    ['Paint only one corner without folding', false],
                    ['Cut the paper into 4 pieces and glue them', false],
                    ['Draw a line on only one side of the paper', false],
                ],
            ],
            [
                'name' => 'Q27. State the number of lines of symmetry of: (a) a square, (b) an equilateral triangle, and (c) a regular hexagon.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) Square: 4; (b) Equilateral triangle: 3; (c) Regular hexagon: 6.',
                'options' => [
                    ['(a) 4, (b) 3, (c) 6', true],
                    ['(a) 2, (b) 3, (c) 6', false],
                    ['(a) 4, (b) 1, (c) 4', false],
                    ['(a) 4, (b) 3, (c) 3', false],
                ],
            ],
            [
                'name' => 'Q28. Look at the words on page 169: TAP, CAN, WOW, HEN. Which of them needs a horizontal mirror, and which can be read with a vertical mirror?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'CAN (flipped top-to-bottom) needs a horizontal mirror; TAP, HEN, and WOW can be read with a vertical mirror.',
                'options' => [
                    ['CAN needs a horizontal mirror; TAP, HEN, WOW work with a vertical mirror', true],
                    ['TAP needs a horizontal mirror; CAN, HEN, WOW work with a vertical mirror', false],
                    ['All four need a horizontal mirror', false],
                    ['All four need a vertical mirror', false],
                ],
            ],
            [
                'name' => 'Q29. Explain how the "catty wall" tile on page 173 is made from a square piece of paper.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Mark the cat\'s head and ears at the top of a square, cut along the outline, slide the cut piece down to the bottom edge, and tape it together.',
                'options' => [
                    ['Mark cat head/ears at top, cut, slide to bottom edge, and tape', true],
                    ['Fold the square 4 times and cut the centre corner', false],
                    ['Glue two triangles onto a circle', false],
                    ['Cut off the corners and throw them away', false],
                ],
            ],
            [
                'name' => 'Q30. In "Games with a Mirror" (page 168), how can you get Shape 5 (2 × 2 square) and Shape 6 (1 × 4 rectangle) from Shape A (1 × 2 rectangle)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Shape 5: place mirror horizontally along the long edge of A. Shape 6: place mirror vertically along the outer short edge of A.',
                'options' => [
                    ['Shape 5: horizontal mirror on long edge; Shape 6: vertical mirror on outer short edge', true],
                    ['Shape 5: vertical mirror in middle; Shape 6: horizontal mirror on long edge', false],
                    ['Shape 5: diagonal mirror; Shape 6: middle vertical mirror', false],
                    ['Both require a diagonal mirror', false],
                ],
            ],
            [
                'name' => 'Q31. What happens when you fly a symmetrical paper airplane vs an asymmetrical paper airplane (page 165)? Explain why.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'The symmetrical airplane flies smoothly and for a longer time because its two wings are equal and balanced; the asymmetrical plane is unbalanced and turns or falls quickly.',
                'options' => [
                    ['Symmetrical plane flies longer because equal wings keep it balanced', true],
                    ['Asymmetrical plane flies longer because it is heavier on one side', false],
                    ['Both planes fly the exact same distance', false],
                    ['Neither plane can fly', false],
                ],
            ],

            // Section D: Long Answer (Q32–Q35)
            [
                'name' => 'Q32. Explain what symmetry means in shapes. Give the number of lines of symmetry for: (a) Square, (b) Rectangle, (c) Rhombus, (d) Equilateral triangle, (e) Scalene triangle.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'A shape is symmetrical if a line divides it into two matching halves. (a) Square: 4, (b) Rectangle: 2, (c) Rhombus: 2, (d) Equilateral triangle: 3, (e) Scalene triangle: 0.',
                'options' => [
                    ['(a) 4, (b) 2, (c) 2, (d) 3, (e) 0', true],
                    ['(a) 4, (b) 4, (c) 2, (d) 3, (e) 1', false],
                    ['(a) 2, (b) 2, (c) 4, (d) 3, (e) 0', false],
                    ['(a) 4, (b) 2, (c) 1, (d) 1, (e) 0', false],
                ],
            ],
            [
                'name' => 'Q33. Describe Rani\'s paper-cutting activity (page 166) and Challenge 2 & Challenge 3: (a) How many layers does folding once vs twice create? (b) In Challenge 2 (folded once, 2 cuts on fold), how many sides does the opened hole have? (c) In Challenge 3 (folded twice), where and how do you cut to make a square hole in the centre?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Once = 2 layers, twice = 4 layers. (b) 4 sides. (c) Cut at the folded centre corner with 2 perpendicular straight cuts.',
                'options' => [
                    ['(a) 2 and 4 layers, (b) 4 sides, (c) Folded centre corner with 2 perpendicular cuts', true],
                    ['(a) 2 and 8 layers, (b) 2 sides, (c) Outer corner with 4 cuts', false],
                    ['(a) 4 and 8 layers, (b) 4 sides, (c) Folded centre corner with 1 cut', false],
                    ['(a) 2 and 4 layers, (b) 3 sides, (c) Outer edge with 2 cuts', false],
                ],
            ],
            [
                'name' => 'Q34. Explain why AMBULANCE is written in reverse on ambulances (page 169). Also explain which digits from 0 to 9 stay the same in a vertical mirror, and check whether 181, 686, 808, and 1881 stay the same in a vertical mirror.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'AMBULANCE is reversed so drivers read it properly in rear-view mirrors. Digits 0, 1, 8 stay the same in a vertical mirror. 181, 808, and 1881 stay the same; 686 does not (6 flips horizontally).',
                'options' => [
                    ['Rear-view mirror reading; digits 0, 1, 8; 181, 808, 1881 stay same (686 does not)', true],
                    ['Decoration; digits 0, 1, 6, 8; all four stay same', false],
                    ['Rear-view mirror reading; digits 1, 8; only 181 stays same', false],
                    ['Rear-view mirror reading; digits 0, 1, 2, 8; 686 stays same', false],
                ],
            ],
            [
                'name' => 'Q35. Explain how to design a floor or wall tiling pattern (pages 170–173) using: (a) repeating rectangles (page 170), (b) rangometry shapes (page 171), and (c) cut-slide-paste tiles (page 173). State the golden rule for all tiling patterns.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Alternate standing/sleeping rectangles; (b) Combine triangles, rhombuses, squares in hexagons/squares; (c) Cut a shape from one side of a square, slide to the opposite side, and tape. Golden rule: no overlaps and no gaps.',
                'options' => [
                    ['(a) Standing/sleeping rectangles, (b) Rangometry shapes, (c) Cut-slide-paste; Rule: no overlaps, no gaps', true],
                    ['(a) Only circles, (b) Random lines, (c) Fold and tear; Rule: leave 1 cm gaps', false],
                    ['(a) Standing rectangles only, (b) Cubes, (c) Cut and discard; Rule: overlap edges', false],
                    ['(a) Triangles only, (b) Circles, (c) Cut-slide-paste; Rule: no two tiles touch', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Mirror Games): A student tests numbers 181, 686, and 818 with a vertical mirror placed in the middle, and words WOW and HEN (reversed on page 169). Answer: (i) Which of 181 and 686 looks the same in a vertical mirror? (ii) Does 818 look the same in a vertical mirror? (iii) Which word among WOW and HEN looks the same even without reversing?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 181. (ii) Yes, 818 looks the same. (iii) WOW.',
                'options' => [
                    ['(i) 181, (ii) Yes, (iii) WOW', true],
                    ['(i) 686, (ii) No, (iii) HEN', false],
                    ['(i) 181, (ii) No, (iii) WOW', false],
                    ['(i) Both, (ii) Yes, (iii) Both', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Dot Grid Symmetry): Students draw a kite, an envelope, an upward arrow, and an arrowhead on a dot grid (page 167). Answer: (i) Are these four shapes symmetrical? (ii) How many lines of symmetry does the upward arrow have? (iii) What do we call the line that divides each shape into two matching halves?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Yes, all four are symmetrical. (ii) 1 vertical line of symmetry. (iii) Line of symmetry.',
                'options' => [
                    ['(i) Yes, (ii) 1 line, (iii) Line of symmetry', true],
                    ['(i) No, (ii) 4 lines, (iii) Diagonal line', false],
                    ['(i) Yes, (ii) 2 lines, (iii) Boundary line', false],
                    ['(i) Only the kite, (ii) 1 line, (iii) Line of symmetry', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Nature Walk File): For her Nature Walk project (page 174), Meera collects 12 fallen leaves and 2 dried butterflies. She finds that 8 leaves are symmetrical and 4 leaves are non-symmetrical. Answer: (i) How many leaves are non-symmetrical? (ii) Are butterflies symmetrical? (iii) Name one way Meera can use the leaves in her project file.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 4 leaves. (ii) Yes, butterflies are symmetrical. (iii) Make a greeting card using leaf imprints or create animal designs/patterns.',
                'options' => [
                    ['(i) 4 leaves, (ii) Yes, (iii) Greeting card using leaf imprints / designs', true],
                    ['(i) 8 leaves, (ii) No, (iii) Weigh them on a balance', false],
                    ['(i) 4 leaves, (ii) No, (iii) Greeting card using leaf imprints', false],
                    ['(i) 12 leaves, (ii) Yes, (iii) Pour water on them', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Fun with Symmetry, Board Set-4', $questions);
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
