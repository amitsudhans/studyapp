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

class Class6MathsChapter9SymmetryBoardSet3Seeder extends Seeder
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
                'name' => '[Board S3] Q1. When parts of a figure repeat in a definite pattern, we say the figure has:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Symmetry', true],
                    ['Randomness', false],
                    ['No pattern', false],
                    ['Only curved edges', false],
                ],
                'solution' => "Step 1: Symmetry refers to parts of a figure repeating in a definite pattern.\nAnswer: Symmetry",
            ],
            [
                'name' => '[Board S3] Q2. How many lines of symmetry does the Pinwheel at the start of Chapter 9 (page 217) have?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0 lines of symmetry (only rotational symmetry)', true],
                    ['6 lines of symmetry', false],
                    ['4 lines of symmetry', false],
                    ['1 line of symmetry', false],
                ],
                'solution' => "Step 1: Solutions page 1 confirms the pinwheel has no line of symmetry.\nAnswer: 0 lines of symmetry (only rotational symmetry)",
            ],
            [
                'name' => '[Board S3] Q3. Which of these shapes has 4 lines of symmetry?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A square', true],
                    ['A non-square rectangle', false],
                    ['An equilateral triangle', false],
                    ['A regular pentagon', false],
                ],
                'solution' => "Step 1: A square has 4 lines of symmetry (vertical, horizontal, and 2 diagonals).\nAnswer: A square",
            ],
            [
                'name' => '[Board S3] Q4. On page 219 (Q2), how many lines of symmetry does the kite-like quadrilateral (2nd figure) have?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 line of symmetry', true],
                    ['2 lines of symmetry', false],
                    ['4 lines of symmetry', false],
                    ['0 lines of symmetry', false],
                ],
                'solution' => "Step 1: Solutions page 1 shows 1 vertical line of symmetry through the opposite vertices.\nAnswer: 1 line of symmetry",
            ],
            [
                'name' => '[Board S3] Q5. On page 219 (Q2), how many lines of symmetry does the scalene-looking right-most triangle have?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0 lines of symmetry', true],
                    ['1 line of symmetry', false],
                    ['2 lines of symmetry', false],
                    ['3 lines of symmetry', false],
                ],
                'solution' => "Step 1: All three sides are unequal, so it has 0 lines of symmetry.\nAnswer: 0 lines of symmetry",
            ],
            [
                'name' => '[Board S3] Q6. How many lines of symmetry does the 8-pointed star in Q6a (page 226) have?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8', true],
                    ['4', false],
                    ['6', false],
                    ['16', false],
                ],
                'solution' => "Step 1: Solutions page 4 shows 8 lines of symmetry.\nAnswer: 8",
            ],
            [
                'name' => '[Board S3] Q7. How many lines of symmetry does the kolam in Q8 (page 228) have?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4 (vertical, horizontal, and two diagonals)', true],
                    ['1', false],
                    ['2', false],
                    ['0', false],
                ],
                'solution' => "Step 1: Solutions page 5 shows 4 lines of symmetry on the kolam.\nAnswer: 4 (vertical, horizontal, and two diagonals)",
            ],
            [
                'name' => '[Board S3] Q8. A triangle with only ONE line of symmetry is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['An isosceles triangle', true],
                    ['An equilateral triangle', false],
                    ['A scalene triangle', false],
                    ['Impossible to draw', false],
                ],
                'solution' => "Step 1: An isosceles triangle (two equal sides, not all three) has exactly 1 line of symmetry.\nAnswer: An isosceles triangle",
            ],
            [
                'name' => '[Board S3] Q9. When reflecting a figure across a diagonal line of symmetry on squared paper (page 228, Q11c & Q11f), what helps check the reflection easily?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Rotating the book so the diagonal line of symmetry appears vertical or horizontal', true],
                    ['Erasing the grid', false],
                    ['Doubling all lengths', false],
                    ['Ignoring the blue line', false],
                ],
                'solution' => "Step 1: Page 229 Hint suggests rotating the book for diagonal lines (c) and (f).\nAnswer: Rotating the book so the diagonal line of symmetry appears vertical or horizontal",
            ],
            [
                'name' => '[Board S3] Q10. What is the smallest angle of rotational symmetry of a square?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['90°', true],
                    ['45°', false],
                    ['180°', false],
                    ['60°', false],
                ],
                'solution' => "Step 1: A quarter turn (90°) maps a square onto itself.\nAnswer: 90°",
            ],
            [
                'name' => '[Board S3] Q11. What is the order of rotational symmetry of the H-like figure in Q1c (page 235)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 (180° and 360°)', true],
                    ['4 (90°, 180°, 270°, 360°)', false],
                    ['1 (360° only)', false],
                    ['3 (120°, 240°, 360°)', false],
                ],
                'solution' => "Step 1: Solutions page 10 gives angles 180° and 360° (order 2).\nAnswer: 2 (180° and 360°)",
            ],
            [
                'name' => '[Board S3] Q12. What is the order of rotational symmetry of the 4-arm plus figure in Q3e (page 236)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['3', false],
                    ['8', false],
                ],
                'solution' => "Step 1: Solutions page 11 gives order = 4.\nAnswer: 4",
            ],
            [
                'name' => '[Board S3] Q13. In Q2 on page 235, which figure has ONLY ONE angle of symmetry (360°)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['The B-like figure with two unequal/same-side loops', true],
                    ['The 4-sector circle', false],
                    ['The 3-sector circle', false],
                    ['The 5-pointed star', false],
                ],
                'solution' => "Step 1: The B-shaped figure on the bottom right has a vertical/horizontal line of symmetry? It has 1 horizontal line of symmetry and NO rotational symmetry (only 360°).\nAnswer: The B-like figure with two unequal/same-side loops",
            ],
            [
                'name' => '[Board S3] Q14. True or False: Every figure has 360° as an angle of symmetry.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['True', true],
                    ['False', false],
                    ['True only for regular polygons', false],
                    ['False for circles', false],
                ],
                'solution' => "Step 1: Rotating any figure by 360° returns it to its exact starting position.\nAnswer: True",
            ],
            [
                'name' => '[Board S3] Q15. If a figure has rotational symmetry with smallest angle 45°, how many angles of symmetry does it have in total?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8 (45°, 90°, 135°, 180°, 225°, 270°, 315°, 360°)', true],
                    ['4', false],
                    ['6', false],
                    ['12', false],
                ],
                'solution' => "Step 1: 360° ÷ 45° = 8 angles of symmetry.\nAnswer: 8 (45°, 90°, 135°, 180°, 225°, 270°, 315°, 360°)",
            ],
            [
                'name' => '[Board S3] Q16. A quadrilateral with rotational symmetry (180°, 360°) but NO reflection symmetry is a:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Parallelogram (non-rectangle, non-rhombus)', true],
                    ['Square', false],
                    ['Rectangle', false],
                    ['Isosceles trapezium', false],
                ],
                'solution' => "Step 1: Solutions page 13 shows a parallelogram has 2 angles (180°, 360°) and 0 lines of symmetry.\nAnswer: Parallelogram (non-rectangle, non-rhombus)",
            ],
            [
                'name' => '[Board S3] Q17. What are the angles of rotational symmetry of the new Parliament Building’s outer boundary (page 239, Q7)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['120°, 240°, 360°', true],
                    ['90°, 180°, 270°, 360°', false],
                    ['60°, 120°, 180°, 240°, 300°, 360°', false],
                    ['360° only', false],
                ],
                'solution' => "Step 1: Solutions page 14 gives 120°, 240°, 360°.\nAnswer: 120°, 240°, 360°",
            ],
            [
                'name' => '[Board S3] Q18. How many lines of symmetry does a regular octagon (8 equal sides and angles) have?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8', true],
                    ['4', false],
                    ['6', false],
                    ['10', false],
                ],
                'solution' => "Step 1: Solutions page 15 table gives 8 lines of symmetry for a regular octagon.\nAnswer: 8",
            ],
            [
                'name' => "[Board S3] Q19. Assertion (A): An equilateral triangle has 3 lines of symmetry and 3 angles of rotational symmetry.\nReason (R): All three sides and all three angles of an equilateral triangle are equal.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Equal sides and equal 60° angles give 3 reflection lines and 120° rotational symmetry (order 3).\nAnswer: Both A and R are true, and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S3] Q20. Assertion (A): A figure can have 17° as its smallest angle of rotational symmetry.\nReason (R): Every natural-number smallest angle of symmetry in degrees must be a factor of 360.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'solution' => "Step 1: 17 is not a factor of 360, so A is false and R is true.\nAnswer: A is false, but R is true",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S3] Q21. State the number of lines of symmetry of the five figures at the start of Chapter 9: Flower, Butterfly, Rangoli, Pinwheel, and Clouds.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Flower: 6, Butterfly: 1, Rangoli: 4, Pinwheel: 0, Clouds: 0', true],
                    ['Flower: 4, Butterfly: 2, Rangoli: 6, Pinwheel: 4, Clouds: 1', false],
                    ['Flower: 6, Butterfly: 1, Rangoli: 4, Pinwheel: 6, Clouds: 0', false],
                    ['All five have 1 line of symmetry', false],
                ],
                'solution' => "Step 1: From Solutions page 1: Flower = 6, Rangoli = 4, Butterfly = 1, Pinwheel = 0, Clouds = 0.\nAnswer: Flower: 6, Butterfly: 1, Rangoli: 4, Pinwheel: 0, Clouds: 0",
            ],
            [
                'name' => '[Board S3] Q22. Why is a square’s diagonal a line of symmetry, whereas a non-square rectangle’s diagonal is NOT?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['In a square all 4 sides are equal so folding along a diagonal makes the halves overlap; in a non-square rectangle adjacent sides are unequal so corners do not match', true],
                    ['Because a rectangle has no 90° angles', false],
                    ['Because a square has 2 diagonals and a rectangle has 1', false],
                    ['Both have diagonals as lines of symmetry', false],
                ],
                'solution' => "Step 1: Folding along a diagonal maps one adjacent side onto the other; this overlaps only when adjacent sides are equal (a square).\nAnswer: In a square all 4 sides are equal so folding along a diagonal makes the halves overlap; in a non-square rectangle adjacent sides are unequal so corners do not match",
            ],
            [
                'name' => '[Board S3] Q23. Find the smallest angle of symmetry for a 5-arm radial figure and a 7-arm radial figure (page 235).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['5-arm: 72°; 7-arm: 51 3/7°', true],
                    ['5-arm: 60°; 7-arm: 50°', false],
                    ['5-arm: 72°; 7-arm: 52°', false],
                    ['5-arm: 90°; 7-arm: 45°', false],
                ],
                'solution' => "Step 1: 360° ÷ 5 = 72°; 360° ÷ 7 = 51 3/7°.\nAnswer: 5-arm: 72°; 7-arm: 51 3/7°",
            ],
            [
                'name' => '[Board S3] Q24. Give the order of rotational symmetry of a regular hexagon and a regular pentagon.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Regular hexagon: 6; Regular pentagon: 5', true],
                    ['Regular hexagon: 3; Regular pentagon: 5', false],
                    ['Regular hexagon: 6; Regular pentagon: 10', false],
                    ['Both have order 4', false],
                ],
                'solution' => "Step 1: Regular hexagon = 6 (60° each); Regular pentagon = 5 (72° each).\nAnswer: Regular hexagon: 6; Regular pentagon: 5",
            ],
            [
                'name' => '[Board S3] Q25. In a figure, 60° is the smallest angle of symmetry. List all its angles of symmetry.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['60°, 120°, 180°, 240°, 300°, 360°', true],
                    ['60°, 180°, 360°', false],
                    ['30°, 60°, 120°, 240°, 360°', false],
                    ['60°, 120°, 240°, 360°', false],
                ],
                'solution' => "Step 1: Multiples of 60° up to 360° are 60°, 120°, 180°, 240°, 300°, 360°.\nAnswer: 60°, 120°, 180°, 240°, 300°, 360°",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S3] Q26. Describe the reflection symmetry of the 5 figures in Q2 on page 219 (Solutions page 1): (1) chevron/arrow, (2) kite, (3) right trapezium, (4) L-shape, (5) scalene triangle.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(1) 1 line (horizontal/slanted axis); (2) 1 line (vertical); (3) 0 lines; (4) 1 line (diagonal); (5) 0 lines', true],
                    ['All 5 have 1 line of symmetry', false],
                    ['(1) 0, (2) 2, (3) 1, (4) 0, (5) 1', false],
                    ['(1) 1, (2) 4, (3) 0, (4) 2, (5) 3', false],
                ],
                'solution' => "Step 1: Solutions page 1 shows lines of symmetry for figures 1, 2, and 4, and none for 3 and 5.\nAnswer: (1) 1 line (horizontal/slanted axis); (2) 1 line (vertical); (3) 0 lines; (4) 1 line (diagonal); (5) 0 lines",
            ],
            [
                'name' => '[Board S3] Q27. Explain how to find the angles of symmetry for the radial-arm figures on page 232–234: (a) 4 arms at 90°, (b) 4 arms modified to have 2 angles, (c) 3 arms at 120°.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 90°, 180°, 270°, 360°; (b) 180°, 360°; (c) 120°, 240°, 360°', true],
                    ['(a) 180°, 360°; (b) 90°, 180°; (c) 360° only', false],
                    ['(a) 90°, 180°, 270°, 360°; (b) 360° only; (c) 60°, 120°, 180°', false],
                    ['All three have 4 angles', false],
                ],
                'solution' => "Step 1: 4 symmetric arms → 90° multiples; 2-fold modified arms → 180° multiples; 3 arms at 120° → 120° multiples.\nAnswer: (a) 90°, 180°, 270°, 360°; (b) 180°, 360°; (c) 120°, 240°, 360°",
            ],
            [
                'name' => '[Board S3] Q28. Explain why a triangle can have 0, 1, or 3 lines of symmetry, but NEVER exactly 2 lines of symmetry.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['If a triangle has 2 lines of symmetry, reflecting one symmetry line across the other forces all 3 sides to be equal (making it equilateral with 3 lines)', true],
                    ['Because a triangle has 2 vertices only', false],
                    ['Because all triangles have 3 lines of symmetry', false],
                    ['Because 2 is an even number', false],
                ],
                'solution' => "Step 1: Each line of symmetry forces two sides equal; 2 lines force a=b and b=c, so a=b=c (equilateral, 3 lines).\nAnswer: If a triangle has 2 lines of symmetry, reflecting one symmetry line across the other forces all 3 sides to be equal (making it equilateral with 3 lines)",
            ],
            [
                'name' => '[Board S3] Q29. On a 12-sector circle (page 238, Q1), explain what possible numbers of angles of symmetry you can obtain by colouring sectors in different ways.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Any factor of 12: 1, 2, 3, 4, 6, or 12 angles of symmetry', true],
                    ['Only 3 and 4 angles', false],
                    ['Any number from 1 to 12 including 5, 7, 11', false],
                    ['Only 12 angles', false],
                ],
                'solution' => "Step 1: Since there are 12 equal sectors, any repeating pattern of period dividing 12 gives 1, 2, 3, 4, 6, or 12 angles of symmetry.\nAnswer: Any factor of 12: 1, 2, 3, 4, 6, or 12 angles of symmetry",
            ],
            [
                'name' => '[Board S3] Q30. Explain the symmetry of the Ashoka Chakra (page 239, Q11) and compare it with a regular 24-sided polygon.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Both have 24 lines of reflection symmetry and 24 angles of rotational symmetry (multiples of 15°)', true],
                    ['Ashoka Chakra has 12 lines while 24-gon has 24', false],
                    ['Ashoka Chakra has no rotational symmetry', false],
                    ['Both have 48 lines of symmetry', false],
                ],
                'solution' => "Step 1: 24 evenly spaced spokes match the 24-fold symmetry of a regular 24-gon.\nAnswer: Both have 24 lines of reflection symmetry and 24 angles of rotational symmetry (multiples of 15°)",
            ],
            [
                'name' => '[Board S3] Q31. In Q12 on page 229, figures are completed so that TWO perpendicular blue lines are both lines of symmetry. If a red shape lies in one quadrant, how many total copies appear in the completed figure?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['4 symmetric copies (one in each of the 4 quadrants)', true],
                    ['2 copies only', false],
                    ['3 copies', false],
                    ['8 copies', false],
                ],
                'solution' => "Step 1: Reflecting across two perpendicular axes fills all 4 quadrants symmetrically.\nAnswer: 4 symmetric copies (one in each of the 4 quadrants)",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S3] Q32. Write a complete explanation of "Reflection Symmetry" vs "Rotational Symmetry" using examples from Chapter 9: (a) both symmetries, (b) only reflection symmetry, (c) only rotational symmetry, and (d) neither.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) Square, circle, equilateral triangle, rangoli; (b) Butterfly, isosceles triangle; (c) Paper windmill, non-rectangular parallelogram; (d) Clouds, scalene triangle', true],
                    ['(a) Butterfly; (b) Windmill; (c) Square; (d) Circle', false],
                    ['(a) Clouds; (b) Square; (c) Circle; (d) Rangoli', false],
                    ['Every figure has both symmetries', false],
                ],
                'solution' => "Step 1: Reflection = mirror halves across a line; Rotational = looks identical after rotation < 360°.\nStep 2: Examples match all four categories.\nAnswer: (a) Square, circle, equilateral triangle, rangoli; (b) Butterfly, isosceles triangle; (c) Paper windmill, non-rectangular parallelogram; (d) Clouds, scalene triangle",
            ],
            [
                'name' => '[Board S3] Q33. Using the dot-grid completion exercises (Q13, page 230, Solutions page 8) and squared-paper exercises (Q11, page 228–229), explain how to reflect a polygon vertex-by-vertex across a given line of symmetry.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['For each vertex, count its perpendicular grid distance to the line of symmetry, mark the reflected vertex at the exact same perpendicular distance on the opposite side, and join reflected vertices in order', true],
                    ['Shift every vertex 2 units to the right', false],
                    ['Copy the figure without flipping it', false],
                    ['Connect only the endpoints on the line', false],
                ],
                'solution' => "Step 1: Measure perpendicular distance from each vertex to the mirror line.\nStep 2: Plot the image at equal distance on the other side and connect segments.\nAnswer: For each vertex, count its perpendicular grid distance to the line of symmetry, mark the reflected vertex at the exact same perpendicular distance on the opposite side, and join reflected vertices in order",
            ],
            [
                'name' => '[Board S3] Q34. Answer all parts for the shapes in Chapter 1 Table 3 referenced on page 239 (Q8, Q9, Q10): (i) Regular Polygons (triangle to decagon) lines of symmetry; (ii) Regular Polygons angles of symmetry; (iii) Koch Snowflake sequence lines and angles.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) 3, 4, 5, 6, 7, 8, 9, 10; (ii) 3, 4, 5, 6, 7, 8, 9, 10; (iii) 3, 6, 6, 6, 6 lines and 3, 6, 6, 6, 6 angles', true],
                    ['(i) 3, 4, 5; (ii) 1, 2, 3; (iii) 3, 9, 27', false],
                    ['(i) 3, 6, 9, 12; (ii) 3, 6, 9, 12; (iii) 6, 6, 6', false],
                    ['(i) 1, 2, 3, 4; (ii) 4, 4, 4, 4; (iii) 3, 3, 3', false],
                ],
                'solution' => "Step 1: From Solutions page 15: Regular Polygons give counting numbers 3–10 for both lines and angles; Koch Snowflake gives 3, 6, 6, 6, 6 for both.\nAnswer: (i) 3, 4, 5, 6, 7, 8, 9, 10; (ii) 3, 4, 5, 6, 7, 8, 9, 10; (iii) 3, 6, 6, 6, 6 lines and 3, 6, 6, 6, 6 angles",
            ],
            [
                'name' => '[Board S3] Q35. Explain how to find all angles of symmetry when: (a) smallest angle is 60° (Q4, p. 238); (b) 60° is an angle of symmetry with 2 smaller angles (Q5, p. 238); (c) smallest angle is 45° vs 17° (Q6, p. 238).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 60°, 120°, 180°, 240°, 300°, 360°; (b) Smallest angle = 20°; (c) 45° is possible (8×45=360), 17° is impossible (17∤360)', true],
                    ['(a) 60°, 180°, 360°; (b) 30°; (c) Both possible', false],
                    ['(a) 120°, 240°, 360°; (b) 15°; (c) 17° is possible', false],
                    ['(a) 60° only; (b) 40°; (c) Neither is possible', false],
                ],
                'solution' => "Step 1: Solutions page 14 verifies (a) multiples of 60°, (b) 60÷3 = 20°, (c) 45° divides 360° while 17° does not.\nAnswer: (a) 60°, 120°, 180°, 240°, 300°, 360°; (b) Smallest angle = 20°; (c) 45° is possible (8×45=360), 17° is impossible (17∤360)",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S3] Q36. Case Study 1 — Punching Game (Page 223–224):\nA student folds a square sheet of paper and punches holes.\n(i) If the sheet is folded vertically once and 1 hole is punched, how many holes appear when unfolded?\n(ii) If the sheet is folded vertically and then horizontally, and 1 hole is punched, how many holes appear when unfolded?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 2 holes; (ii) 4 holes', true],
                    ['(i) 1 hole; (ii) 2 holes', false],
                    ['(i) 4 holes; (ii) 8 holes', false],
                    ['(i) 2 holes; (ii) 6 holes', false],
                ],
                'solution' => "Step 1: 1 fold = 2 layers ⇒ 2 holes. 2 folds = 4 layers ⇒ 4 holes.\nAnswer: (i) 2 holes; (ii) 4 holes",
            ],
            [
                'name' => "[Board S3] Q37. Case Study 2 — Radial Arms & Angles (Page 235):\nAn engineer designs rotating fan blades using radial arms.\n(i) If the fan has 5 identical equally spaced blades, what is the angle between adjacent blades?\n(ii) If a wheel has 6 identical spokes, list all its angles of rotational symmetry.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 72°; (ii) 60°, 120°, 180°, 240°, 300°, 360°', true],
                    ['(i) 60°; (ii) 72°, 144°, 216°, 288°, 360°', false],
                    ['(i) 90°; (ii) 90°, 180°, 270°, 360°', false],
                    ['(i) 72°; (ii) 60°, 180°, 360°', false],
                ],
                'solution' => "Step 1: 360° ÷ 5 = 72°.\nStep 2: 360° ÷ 6 = 60°, multiples up to 360°.\nAnswer: (i) 72°; (ii) 60°, 120°, 180°, 240°, 300°, 360°",
            ],
            [
                'name' => "[Board S3] Q38. Case Study 3 — Symmetries of a Circle (Page 237):\nA bicycle wheel is modelled as a circle with its axle at the centre.\n(i) When the circle is rotated by 37° or 125° about its centre, does it coincide with itself?\n(ii) How many lines of reflection symmetry does the circle have?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Yes, every angle is an angle of symmetry for a circle; (ii) Infinitely many (every diameter is a line of symmetry)', true],
                    ['(i) No, only multiples of 90° work; (ii) 4 lines', false],
                    ['(i) Only 360° works; (ii) 2 lines', false],
                    ['(i) Yes; (ii) 24 lines', false],
                ],
                'solution' => "Step 1: A circle is rotationally symmetric for every angle.\nStep 2: Every diameter is a line of reflection symmetry (infinitely many).\nAnswer: (i) Yes, every angle is an angle of symmetry for a circle; (ii) Infinitely many (every diameter is a line of symmetry)",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Symmetry, Board Set-3',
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
