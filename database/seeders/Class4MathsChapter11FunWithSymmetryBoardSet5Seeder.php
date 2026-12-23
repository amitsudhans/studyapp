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

class Class4MathsChapter11FunWithSymmetryBoardSet5Seeder extends Seeder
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
                'name' => 'Q1. What divides a symmetrical design into two equal halves (page 164)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The line of symmetry divides a symmetrical design into two equal halves.',
                'options' => [
                    ['Line of symmetry', true],
                    ['Circle', false],
                    ['Corner', false],
                    ['Overlap', false],
                ],
            ],
            [
                'name' => 'Q2. In Making a Paper Airplane (page 165), where do you place a mirror on Fig. 8 to see the reflection of the right half?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Place the mirror along the vertical centre line of symmetry of Fig. 8.',
                'options' => [
                    ['Along the vertical centre line of Fig. 8', true],
                    ['Along the bottom horizontal edge', false],
                    ['Along the top horizontal edge', false],
                    ['Diagonally across one corner', false],
                ],
            ],
            [
                'name' => 'Q3. How many layers of paper do you get when you fold a square sheet twice?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Folding once gives 2 layers; folding twice gives 4 layers.',
                'options' => [
                    ['4 layers', true],
                    ['2 layers', false],
                    ['3 layers', false],
                    ['6 layers', false],
                ],
            ],
            [
                'name' => 'Q4. To make a square hole in the centre of a twice-folded square paper (Challenge 3, page 166), you cut at the folded centre corner using:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Two perpendicular straight cuts at the folded centre corner open into a square hole.',
                'options' => [
                    ['2 perpendicular straight cuts', true],
                    ['1 curved cut', false],
                    ['4 cuts on the outer edge', false],
                    ['No cuts', false],
                ],
            ],
            [
                'name' => 'Q5. Which of these shapes has 1 line of symmetry?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A kite (and an isosceles triangle or isosceles trapezium) has 1 line of symmetry.',
                'options' => [
                    ['Kite', true],
                    ['Square', false],
                    ['Rectangle', false],
                    ['Regular hexagon', false],
                ],
            ],
            [
                'name' => 'Q6. What is another name for a mirror line (page 168)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Line of reflection.',
                'options' => [
                    ['Line of reflection', true],
                    ['Line of addition', false],
                    ['Line of capacity', false],
                    ['Line of weight', false],
                ],
            ],
            [
                'name' => 'Q7. In Shape A (1 × 2 rectangle on page 168), placing a mirror horizontally along the bottom edge gives:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A 1 × 2 rectangle reflected across its long edge forms a 2 × 2 square (Shape 5).',
                'options' => [
                    ['Shape 5 (a 2 × 2 square)', true],
                    ['Shape 1 (a 1 × 1 square)', false],
                    ['Shape 4 (a 1 × 3 rectangle)', false],
                    ['Shape 6 (a 1 × 4 rectangle)', false],
                ],
            ],
            [
                'name' => 'Q8. Which 3-digit number has the SAME image in a vertical mirror placed at the middle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '101 has vertically symmetric digits 1 and 0 and reads the same in a vertical mirror.',
                'options' => [
                    ['101', true],
                    ['121', false],
                    ['686', false],
                    ['353', false],
                ],
            ],
            [
                'name' => 'Q9. Why is AMBULANCE written in reverse on ambulances (page 169)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'So drivers can read it correctly in their rear-view mirror.',
                'options' => [
                    ['So drivers read it correctly in their rear-view mirror', true],
                    ['Because it is shorter to write', false],
                    ['To confuse pedestrians', false],
                    ['Because the letters are upside down', false],
                ],
            ],
            [
                'name' => 'Q10. On page 169, which word is written so that it reads the same forwards, backwards, and in a vertical mirror?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'WOW.',
                'options' => [
                    ['WOW', true],
                    ['TAP', false],
                    ['CAN', false],
                    ['HEN', false],
                ],
            ],
            [
                'name' => 'Q11. How many lines of symmetry does an equilateral triangle have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'An equilateral triangle has 3 lines of symmetry.',
                'options' => [
                    ['3', true],
                    ['1', false],
                    ['2', false],
                    ['4', false],
                ],
            ],
            [
                'name' => 'Q12. How many lines of symmetry does a square have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A square has 4 lines of symmetry.',
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['1', false],
                    ['8', false],
                ],
            ],
            [
                'name' => 'Q13. In "Tiling the Tiles" (page 170), what does changing the position (standing/sleeping) and colour of rectangles create?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 170 notes: "just by changing the position and colour, different tiles can be created."',
                'options' => [
                    ['Different tile patterns', true],
                    ['Only circular patterns', false],
                    ['Gaps between every tile', false],
                    ['Asymmetrical holes', false],
                ],
            ],
            [
                'name' => 'Q14. In "Tiles at the Tile Shop" (page 171), what kit can be used to design creative tiles?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 171 states: "You may use a rangometry kit or shape cutouts."',
                'options' => [
                    ['Rangometry kit or shape cutouts', true],
                    ['Weighing balance', false],
                    ['10 ml dosing cup', false],
                    ['1 ml dropper', false],
                ],
            ],
            [
                'name' => 'Q15. In "Making a catty wall!" (page 173), what happens when you trace the cat-shaped tile repeatedly?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The tiles fit together perfectly without any gaps or overlaps.',
                'options' => [
                    ['The tiles fit perfectly without any gaps or overlaps', true],
                    ['Large gaps appear between every two cats', false],
                    ['The cats overlap each other', false],
                    ['Only 1 cat can be drawn', false],
                ],
            ],
            [
                'name' => 'Q16. Which letter among B, C, M, and E has a vertical line of symmetry?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'M has a vertical line of symmetry (B, C, E have horizontal symmetry).',
                'options' => [
                    ['M', true],
                    ['B', false],
                    ['C', false],
                    ['E', false],
                ],
            ],
            [
                'name' => 'Q17. Which of these has 2 lines of symmetry?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A rhombus (non-square) has 2 lines of symmetry.',
                'options' => [
                    ['Rhombus (non-square)', true],
                    ['Square', false],
                    ['Equilateral triangle', false],
                    ['Scalene triangle', false],
                ],
            ],
            [
                'name' => 'Q18. In the Nature Walk (page 174), leaves and butterflies are observed for:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Students observe patterns, designs, and symmetry in nature.',
                'options' => [
                    ['Patterns, designs, and symmetry', true],
                    ['Multiplication tables', false],
                    ['Weight in kilograms', false],
                    ['Capacity in litres', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): A regular hexagon has 6 lines of symmetry. Reason (R): It has 6 equal sides and 6 equal angles, allowing 3 folds through opposite vertices and 3 folds through midpoints of opposite sides.',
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
                'name' => 'Q20. Assertion (A): An asymmetrical paper airplane flies longer than a symmetrical one. Reason (R): Symmetrical wings keep the plane balanced in the air.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (a symmetrical plane flies longer), while R is true.',
                'options' => [
                    ['A is false, but R is true', true],
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                ],
            ],

            // Section B: Very Short Answer (Q21–Q25)
            [
                'name' => 'Q21. Define "line of symmetry" and "line of reflection".',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'A line of symmetry divides a shape into two equal matching halves; a mirror line is also called a line of reflection.',
                'options' => [
                    ['Line dividing a shape into two equal halves; mirror line is line of reflection', true],
                    ['A line that divides a shape unequally; mirror line is line of rotation', false],
                    ['Boundary of a circle; mirror line is a curved edge', false],
                    ['A diagonal of any triangle; mirror line is a corner', false],
                ],
            ],
            [
                'name' => 'Q22. How many lines of symmetry do: (a) a kite and (b) a regular hexagon have?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) Kite: 1; (b) Regular hexagon: 6.',
                'options' => [
                    ['(a) 1, (b) 6', true],
                    ['(a) 2, (b) 6', false],
                    ['(a) 1, (b) 3', false],
                    ['(a) 4, (b) 6', false],
                ],
            ],
            [
                'name' => 'Q23. Which digits from 0 to 9 look the same in a vertical mirror?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '0, 1, and 8.',
                'options' => [
                    ['0, 1, 8', true],
                    ['0, 1, 6, 8', false],
                    ['1, 3, 8', false],
                    ['2, 5, 8', false],
                ],
            ],
            [
                'name' => 'Q24. State the two rules a floor tiling pattern must follow (page 172).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'No overlaps and no gaps.',
                'options' => [
                    ['No overlaps and no gaps', true],
                    ['Only one colour and big gaps', false],
                    ['Overlaps allowed but no gaps', false],
                    ['Gaps allowed but no overlaps', false],
                ],
            ],
            [
                'name' => 'Q25. Name two letters of the English alphabet that have BOTH vertical and horizontal lines of symmetry.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'H and O (also I and X).',
                'options' => [
                    ['H and O (or I, X)', true],
                    ['A and T', false],
                    ['B and C', false],
                    ['F and G', false],
                ],
            ],

            // Section C: Short Answer (Q26–Q31)
            [
                'name' => 'Q26. Explain the four steps of the Ink Design activity (page 164).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Fold paper in half, open and sprinkle water colour drops on the centre fold, press closed to spread evenly, and open to see the symmetrical design.',
                'options' => [
                    ['Fold in half, sprinkle colour on centre fold, press closed, open to see symmetry', true],
                    ['Sprinkle paint on unfolded paper and leave it', false],
                    ['Cut paper into squares and glue them', false],
                    ['Fold paper 4 times and cut corners', false],
                ],
            ],
            [
                'name' => 'Q27. State the number of lines of symmetry of: (a) Square, (b) Non-square rectangle, and (c) Scalene triangle.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 4, (b) 2, (c) 0.',
                'options' => [
                    ['(a) 4, (b) 2, (c) 0', true],
                    ['(a) 4, (b) 4, (c) 0', false],
                    ['(a) 2, (b) 2, (c) 1', false],
                    ['(a) 4, (b) 1, (c) 0', false],
                ],
            ],
            [
                'name' => 'Q28. Explain how Rani\'s paper-folding and cutting activity (page 166) creates a symmetrical pattern when opened.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Folding twice puts 4 layers together, so any cut made through the folded layers is repeated symmetrically across both fold lines when opened.',
                'options' => [
                    ['Folding twice stacks 4 layers, so cuts repeat symmetrically across both fold lines when opened', true],
                    ['Folding creates only 1 layer so cuts appear on one side', false],
                    ['Cuts disappear when the paper is opened', false],
                    ['Each layer gets a completely different random shape', false],
                ],
            ],
            [
                'name' => 'Q29. In "Games with a Mirror" (page 168), how do you get Shape 1 (1 × 1 square), Shape 2 (1 × 2 rectangle), and Shape 4 (1 × 3 rectangle) from Shape A (1 × 2 rectangle)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Shape 1 & Shape 2: place mirror vertically along the middle line of A; Shape 4: place mirror vertically across the middle of the second square (at 1.5 squares).',
                'options' => [
                    ['Shape 1 & 2: middle vertical line; Shape 4: vertical line at 1.5 squares', true],
                    ['Shape 1: bottom edge; Shape 2: outer edge; Shape 4: diagonal', false],
                    ['Shape 1: diagonal; Shape 2: bottom edge; Shape 4: middle vertical line', false],
                    ['All three use a horizontal mirror on the bottom edge', false],
                ],
            ],
            [
                'name' => 'Q30. Why is AMBULANCE written in reverse on the front of an ambulance, and how is "CAT" on the girl\'s card (page 169) read using a mirror?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'AMBULANCE is reversed left-to-right so drivers read it in rear-view mirrors. CAT on the card is flipped top-to-bottom, so placing a horizontal mirror at the top/bottom lets you read CAT.',
                'options' => [
                    ['AMBULANCE is for rear-view mirror; CAT needs a horizontal mirror at top/bottom', true],
                    ['AMBULANCE is for decoration; CAT needs a vertical mirror', false],
                    ['Both need a 45° diagonal mirror', false],
                    ['AMBULANCE is upside down; CAT is left-to-right reversed', false],
                ],
            ],
            [
                'name' => 'Q31. Explain how the "catty wall" tile (page 173) is made and why it tiles without gaps.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Cut the cat\'s head/ears from the top of a square, slide it down to the bottom edge, and tape it. Because the added bottom matches the removed top, the tiles interlock with no gaps or overlaps.',
                'options' => [
                    ['Cut top, slide to bottom, tape; interlocking top and bottom leave no gaps', true],
                    ['Fold twice and cut corners; leaves small gaps', false],
                    ['Cut a circle and paste it on a triangle', false],
                    ['Only works if tiles overlap', false],
                ],
            ],

            // Section D: Long Answer (Q32–Q35)
            [
                'name' => 'Q32. Classify each of the following as Symmetrical or Non-symmetrical and write the number of lines of symmetry: (a) Butterfly, (b) Kite (page 167), (c) Scalene triangle, (d) Square, (e) Regular hexagon.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Butterfly: Symmetrical (1); (b) Kite: Symmetrical (1); (c) Scalene triangle: Non-symmetrical (0); (d) Square: Symmetrical (4); (e) Regular hexagon: Symmetrical (6).',
                'options' => [
                    ['(a) Sym (1), (b) Sym (1), (c) Non-sym (0), (d) Sym (4), (e) Sym (6)', true],
                    ['(a) Sym (2), (b) Sym (2), (c) Non-sym (0), (d) Sym (2), (e) Sym (3)', false],
                    ['(a) Sym (1), (b) Non-sym (0), (c) Non-sym (0), (d) Sym (4), (e) Sym (6)', false],
                    ['(a) Sym (1), (b) Sym (1), (c) Sym (1), (d) Sym (4), (e) Sym (4)', false],
                ],
            ],
            [
                'name' => 'Q33. Explain the Paper Airplane activity (page 165): (a) How many lines of symmetry do Fig. 3, Fig. 4, Fig. 5, and Fig. 8 have? (b) Where do you place a mirror on Fig. 8 to see the left half? (c) Compare the flight of a symmetrical plane and an asymmetrical plane.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Each has 1 vertical line of symmetry. (b) Along the centre vertical line. (c) The symmetrical plane is balanced and flies longer; the asymmetrical plane tilts and falls sooner.',
                'options' => [
                    ['(a) 1 vertical line each, (b) Along centre vertical line, (c) Symmetrical flies longer', true],
                    ['(a) 4 lines each, (b) Along bottom edge, (c) Asymmetrical flies longer', false],
                    ['(a) 0 lines each, (b) Diagonally, (c) Both fly the same', false],
                    ['(a) 2 lines each, (b) Along centre vertical line, (c) Neither flies', false],
                ],
            ],
            [
                'name' => 'Q34. Solve these mirror puzzles from pages 168–169: (a) Which digits from 0–9 have vertical symmetry? (b) Form three 3-digit numbers and three 4-digit numbers that look the same in a vertical mirror. (c) Identify the four mirrored words on page 169.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 0, 1, 8. (b) 3-digit: 101, 181, 808; 4-digit: 1001, 1881, 8008. (c) TAP, CAN, WOW, HEN.',
                'options' => [
                    ['(a) 0, 1, 8; (b) 101, 181, 808 & 1001, 1881, 8008; (c) TAP, CAN, WOW, HEN', true],
                    ['(a) 0, 1, 6, 8; (b) 686, 181, 808 & 6006, 1881, 8008; (c) TAP, CAN, WOW, HEN', false],
                    ['(a) 0, 1, 8; (b) 121, 181, 808 & 1221, 1881, 8008; (c) CAT, CAN, WOW, HEN', false],
                    ['(a) 1, 8; (b) 111, 888, 181 & 1111, 8888, 1881; (c) PAT, NAC, WOW, NEH', false],
                ],
            ],
            [
                'name' => 'Q35. Describe the Nature Walk project (page 174): (a) What items do students collect? (b) How are leaves categorised? (c) Name three creative items students make in their project file.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Fallen leaves, petals, and flowers. (b) Symmetrical and non-symmetrical. (c) Designs/patterns with leaves and flowers, a greeting card using leaf/dry-flower imprints, and animal designs using leaves and flowers.',
                'options' => [
                    ['(a) Fallen leaves, petals, flowers; (b) Symmetrical & non-symmetrical; (c) Patterns, greeting card, animal designs', true],
                    ['(a) Stones and twigs; (b) Heavy & light; (c) Charts and balances', false],
                    ['(a) Fallen leaves only; (b) Green & yellow; (c) Paper airplanes', false],
                    ['(a) Freshly plucked flowers; (b) Symmetrical & non-symmetrical; (c) Tiling grids', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Paper Folding & Cutting): A student folds a square paper twice and cuts out a straight corner cut (Challenge 1) and in another square folds once and makes 2 straight cuts on the fold (Challenge 2, page 166). Answer: (i) How many layers does folding twice make? (ii) Where does the corner cut appear when opened? (iii) How many sides does the opened hole in Challenge 2 have?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 4 layers. (ii) In the centre of the paper. (iii) 4 sides.',
                'options' => [
                    ['(i) 4 layers, (ii) In the centre, (iii) 4 sides', true],
                    ['(i) 2 layers, (ii) At one corner, (iii) 2 sides', false],
                    ['(i) 4 layers, (ii) At the outer edge, (iii) 3 sides', false],
                    ['(i) 8 layers, (ii) In the centre, (iii) 8 sides', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Symmetry in Shapes): Students inspect a square, a non-square rectangle, an equilateral triangle, and an isosceles triangle (page 170). Answer: (i) Which shape has 4 lines of symmetry? (ii) Which shape has 3 lines of symmetry? (iii) Which two shapes have 2 and 1 lines of symmetry respectively?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Square. (ii) Equilateral triangle. (iii) Non-square rectangle (2) and isosceles triangle (1).',
                'options' => [
                    ['(i) Square, (ii) Equilateral triangle, (iii) Rectangle (2) and Isosceles triangle (1)', true],
                    ['(i) Rectangle, (ii) Isosceles triangle, (iii) Square (2) and Equilateral triangle (1)', false],
                    ['(i) Square, (ii) Isosceles triangle, (iii) Rectangle (2) and Equilateral triangle (1)', false],
                    ['(i) Equilateral triangle, (ii) Square, (iii) Rectangle (2) and Isosceles triangle (1)', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Creative Wall Tiles): Bablu Chacha makes hexagonal and square tiles (page 171) and students make a "catty wall" (page 173). Answer: (i) Which kit does page 171 suggest for making tiles? (ii) What are the three action steps for the catty wall? (iii) Why must floor/wall tiles have no gaps and no overlaps?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Rangometry kit (or shape cutouts). (ii) Cut, slide, and paste. (iii) So the tiles fit together seamlessly to cover the whole surface.',
                'options' => [
                    ['(i) Rangometry kit, (ii) Cut, slide, and paste, (iii) To cover the surface seamlessly', true],
                    ['(i) Weighing balance, (ii) Fold, tear, and throw, (iii) To leave spaces for air', false],
                    ['(i) Rangometry kit, (ii) Fold, cut, and open, (iii) To overlap edges', false],
                    ['(i) Measuring cans, (ii) Cut, slide, and paste, (iii) To make gaps', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Fun with Symmetry, Board Set-5', $questions);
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
