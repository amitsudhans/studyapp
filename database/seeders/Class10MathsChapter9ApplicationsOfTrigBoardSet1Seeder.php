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

class Class10MathsChapter9ApplicationsOfTrigBoardSet1Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 1 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 9: Some Applications of Trigonometry.
     */
    public function run(): void
    {
        $admin = User::whereHas('profile', fn ($q) => $q->where('type', 3))->first()
            ?? User::find(2);

        if (! $admin) {
            return;
        }

        $syllabus = Syllabus::firstOrCreate(['name' => 'CBSE/NCERT']);
        $standard = Standard::firstOrCreate(
            ['name' => 'Class 10', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(
            ['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]
        );
        $chapter = Chapter::firstOrCreate(
            [
                'name' => 'Chapter 9: Some Applications of Trigonometry',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $secA = 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)';
        $secB = 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)';
        $secC = 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)';
        $secD = 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)';
        $secE = 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)';

        $questionsData = [
            // Section A: 18 MCQs + 2 Assertion–Reason (1 Mark each = 20 Marks)
            [
                'name' => '[Board S1] The line drawn from the eye of an observer to the point in the object viewed by the observer is called the: (Section 9.1)',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 9.1: This line is called the line of sight.',
                'options' => [
                    ['line of sight', true],
                    ['horizontal line', false],
                    ['angle of elevation', false],
                    ['altitude', false],
                ],
            ],
            [
                'name' => '[Board S1] When the point being viewed is above the horizontal level (we raise our head), the angle between the line of sight and the horizontal is called the:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 9.1 (Fig. 9.2): angle of elevation.',
                'options' => [
                    ['angle of elevation', true],
                    ['angle of depression', false],
                    ['right angle', false],
                    ['reflex angle', false],
                ],
            ],
            [
                'name' => '[Board S1] When the point being viewed is below the horizontal level (we lower our head), the angle between the line of sight and the horizontal is called the:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 9.1 (Fig. 9.3): angle of depression.',
                'options' => [
                    ['angle of depression', true],
                    ['angle of elevation', false],
                    ['obtuse angle', false],
                    ['complementary angle', false],
                ],
            ],
            [
                'name' => '[Board S1] From a point 15 m away from the foot of a vertical tower, the angle of elevation of its top is 60° (Example 1). The height of the tower is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'h = 15 tan 60° = 15√3 m.',
                'options' => [
                    ['15√3 m', true],
                    ['15 m', false],
                    ['5√3 m', false],
                    ['30 m', false],
                ],
            ],
            [
                'name' => '[Board S1] A circus artist climbs a 20 m long rope tied from the top of a vertical pole to the ground at 30° (Ex 9.1, Q1). The height of the pole is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'h = 20 sin 30° = 20 × (1/2) = 10 m.',
                'options' => [
                    ['10 m', true],
                    ['10√3 m', false],
                    ['20√3 m', false],
                    ['15 m', false],
                ],
            ],
            [
                'name' => '[Board S1] The angle of elevation of the top of a tower from a point 30 m away from its foot is 30° (Ex 9.1, Q4). The height of the tower is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'h = 30 tan 30° = 30/√3 = 10√3 m.',
                'options' => [
                    ['10√3 m', true],
                    ['30√3 m', false],
                    ['15 m', false],
                    ['10 m', false],
                ],
            ],
            [
                'name' => '[Board S1] A kite is flying at a height of 60 m above the ground with its string inclined at 60° (Ex 9.1, Q5). The length of the string is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'L = 60 / sin 60° = 120/√3 = 40√3 m.',
                'options' => [
                    ['40√3 m', true],
                    ['60√3 m', false],
                    ['30√3 m', false],
                    ['120 m', false],
                ],
            ],
            [
                'name' => '[Board S1] The angle of elevation of the Sun when the shadow of a vertical pole equals its height is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'tan θ = h/h = 1 → θ = 45°.',
                'options' => [
                    ['45°', true],
                    ['30°', false],
                    ['60°', false],
                    ['90°', false],
                ],
            ],
            [
                'name' => '[Board S1] If the shadow of a vertical pole is √3 times its height, the Sun\'s angle of elevation is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'tan θ = h/(h√3) = 1/√3 → θ = 30°.',
                'options' => [
                    ['30°', true],
                    ['60°', false],
                    ['45°', false],
                    ['15°', false],
                ],
            ],
            [
                'name' => '[Board S1] If a tower\'s height is √3 times the length of its shadow, the Sun\'s altitude is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'tan θ = (s√3)/s = √3 → θ = 60°.',
                'options' => [
                    ['60°', true],
                    ['30°', false],
                    ['45°', false],
                    ['75°', false],
                ],
            ],
            [
                'name' => '[Board S1] Which trigonometric ratio connects the opposite side and adjacent side of an acute angle when finding the height of a tower from its distance?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 9.1: tan A = BC/AB or cot A = AB/BC.',
                'options' => [
                    ['tan (or cot)', true],
                    ['sin (or cosec)', false],
                    ['cos (or sec)', false],
                    ['sin only', false],
                ],
            ],
            [
                'name' => '[Board S1] An angle of depression measured from a higher point equals the corresponding angle of elevation from the lower point because they are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The horizontal lines are parallel and the line of sight is a transversal, forming alternate interior angles (Example 6).',
                'options' => [
                    ['alternate interior angles', true],
                    ['vertically opposite angles', false],
                    ['supplementary angles', false],
                    ['corresponding angles', false],
                ],
            ],
            [
                'name' => '[Board S1] As an observer walks closer to the foot of a vertical tower on level ground, the angle of elevation of the top of the tower:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'tan θ = h/d increases as d decreases, so θ increases.',
                'options' => [
                    ['increases', true],
                    ['decreases', false],
                    ['remains constant', false],
                    ['becomes 0°', false],
                ],
            ],
            [
                'name' => '[Board S1] As the Sun\'s altitude increases from 30° to 60°, the length of the shadow of a vertical pole on level ground:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 's = h/tan θ decreases as θ increases.',
                'options' => [
                    ['decreases', true],
                    ['increases', false],
                    ['remains unchanged', false],
                    ['doubles', false],
                ],
            ],
            [
                'name' => '[Board S1] A slide for children below 5 years has top height 1.5 m and is inclined at 30° to the ground (Ex 9.1, Q3). The length of the slide is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'L = 1.5 / sin 30° = 1.5 × 2 = 3 m.',
                'options' => [
                    ['3 m', true],
                    ['2√3 m', false],
                    ['1.5√3 m', false],
                    ['4.5 m', false],
                ],
            ],
            [
                'name' => '[Board S1] A steep slide for elder children has top height 3 m and is inclined at 60° to the ground (Ex 9.1, Q3). The length of this slide is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'L = 3 / sin 60° = 6/√3 = 2√3 m.',
                'options' => [
                    ['2√3 m', true],
                    ['3√3 m', false],
                    ['6 m', false],
                    ['√3 m', false],
                ],
            ],
            [
                'name' => '[Board S1] If a 1.5 m tall observer is 28.5 m away from a chimney and the angle of elevation of the top from her eyes is 45° (Example 3), the height of the chimney is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'AE = 28.5 tan 45° = 28.5 m. Total height = 28.5 + 1.5 = 30 m.',
                'options' => [
                    ['30 m', true],
                    ['28.5 m', false],
                    ['27 m', false],
                    ['31.5 m', false],
                ],
            ],
            [
                'name' => '[Board S1] When finding the height of a tower using an observer of height h₀ standing at distance d with eye-level elevation angle θ, the tower\'s total height is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Total height = d tan θ + h₀ (Section 9.1).',
                'options' => [
                    ['d tan θ + h₀', true],
                    ['d tan θ − h₀', false],
                    ['d sin θ + h₀', false],
                    ['d cot θ + h₀', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): The angle of depression from the top of a tower to a car on the ground equals the angle of elevation of the top from the car. Reason (R): The horizontal through the observer\'s eye and the ground are parallel lines cut by the line of sight.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains A (alternate interior angles).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S1] Assertion (A): If the shadow of a tower is 40 m longer when the Sun\'s altitude is 30° than at 60°, the tower\'s height is 40 m. Reason (R): In right triangles, tan 60° = √3 and tan 30° = 1/√3.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (Example 5: height is 20√3 m, not 40 m). R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'preserve_order' => true,
            ],

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S1] A tree breaks due to storm and the top touches the ground at 30° at a distance of 8 m from its foot (Ex 9.1, Q2). Find the original height of the tree.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Standing part = 8 tan 30° = 8/√3 m. Broken part = 8 / cos 30° = 16/√3 m. Total = 24/√3 = 8√3 m.',
                'options' => [
                    ['8√3 m', true],
                    ['8 m', false],
                    ['16/√3 m', false],
                    ['12√3 m', false],
                ],
            ],
            [
                'name' => '[Board S1] From a point on the ground, the angles of elevation of the bottom and top of a transmission tower fixed on a 20 m high building are 45° and 60° respectively (Ex 9.1, Q7). Find the height of the tower.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Distance = 20 / tan 45° = 20 m. Total height = 20 tan 60° = 20√3 m. Tower height = 20√3 − 20 = 20(√3 − 1) m.',
                'options' => [
                    ['20(√3 − 1) m', true],
                    ['20(√3 + 1) m', false],
                    ['20√3 m', false],
                    ['10(√3 − 1) m', false],
                ],
            ],
            [
                'name' => '[Board S1] A statue 1.6 m tall stands on the top of a pedestal. From a point on the ground, the angle of elevation of the top of the statue is 60° and that of the top of the pedestal is 45° (Ex 9.1, Q8). Find the height of the pedestal.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Let pedestal = h = distance. h + 1.6 = h√3 → h(√3 − 1) = 1.6 → h = 1.6/(√3 − 1) = 0.8(√3 + 1) m.',
                'options' => [
                    ['0.8(√3 + 1) m', true],
                    ['0.8(√3 − 1) m', false],
                    ['1.6(√3 + 1) m', false],
                    ['1.6(√3 − 1) m', false],
                ],
            ],
            [
                'name' => '[Board S1] From a point on a bridge 3 m above the river banks, the angles of depression of opposite banks are 30° and 45° (Example 7). Find the width of the river.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'AD = 3 / tan 30° = 3√3 m; BD = 3 / tan 45° = 3 m. Width = 3(√3 + 1) m.',
                'options' => [
                    ['3(√3 + 1) m', true],
                    ['3(√3 − 1) m', false],
                    ['6 m', false],
                    ['6√3 m', false],
                ],
            ],
            [
                'name' => '[Board S1] A 15 m ladder leans against a vertical wall making an angle of 60° with the ground. How high up the wall does the ladder reach?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'h = 15 sin 60° = 7.5√3 m.',
                'options' => [
                    ['7.5√3 m', true],
                    ['7.5 m', false],
                    ['15√3 m', false],
                    ['10√3 m', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S1] From a point P on the ground, the angle of elevation of the top of a 10 m tall building is 30° and that of the top of a flagstaff on it is 45° (Example 4). Find the flagstaff length and distance PA (take √3 = 1.732).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'PA = 10 / tan 30° = 10√3 = 17.32 m. Flagstaff = 10√3 − 10 = 10(√3 − 1) = 7.32 m.',
                'options' => [
                    ['Flagstaff = 7.32 m, PA = 17.32 m', true],
                    ['Flagstaff = 10 m, PA = 17.32 m', false],
                    ['Flagstaff = 7.32 m, PA = 10 m', false],
                    ['Flagstaff = 5.77 m, PA = 17.32 m', false],
                ],
            ],
            [
                'name' => '[Board S1] The shadow of a tower on level ground is 40 m longer when the Sun\'s altitude is 30° than when it is 60° (Example 5). Find the height of the tower.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'h = x√3 and h = (x + 40)/√3 → 3x = x + 40 → x = 20 m → h = 20√3 m.',
                'options' => [
                    ['20√3 m', true],
                    ['40√3 m', false],
                    ['20 m', false],
                    ['40/√3 m', false],
                ],
            ],
            [
                'name' => '[Board S1] The angle of elevation of the top of a building from the foot of a tower is 30° and that of the top of the tower from the foot of the building is 60°. If the tower is 50 m high (Ex 9.1, Q9), find the height of the building.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Distance d = 50 / tan 60° = 50/√3 m. Building height = d tan 30° = (50/√3)(1/√3) = 50/3 = 16⅔ m.',
                'options' => [
                    ['50/3 m (16⅔ m)', true],
                    ['25 m', false],
                    ['50√3 m', false],
                    ['100/3 m', false],
                ],
            ],
            [
                'name' => '[Board S1] A TV tower stands on a bank of a canal. From a point directly opposite, the elevation is 60°; from a point 20 m further back, it is 30° (Ex 9.1, Q11). Find the tower height and canal width.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'h = x√3 and h = (x + 20)/√3 → 3x = x + 20 → width x = 10 m, height h = 10√3 m.',
                'options' => [
                    ['Height = 10√3 m, width = 10 m', true],
                    ['Height = 20√3 m, width = 20 m', false],
                    ['Height = 10 m, width = 10√3 m', false],
                    ['Height = 15√3 m, width = 15 m', false],
                ],
            ],
            [
                'name' => '[Board S1] From the top of a 7 m high building, the angle of elevation of the top of a cable tower is 60° and the angle of depression of its foot is 45° (Ex 9.1, Q12). Find the height of the tower.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Distance = 7 / tan 45° = 7 m. Upper part = 7 tan 60° = 7√3 m. Total height = 7(√3 + 1) m.',
                'options' => [
                    ['7(√3 + 1) m', true],
                    ['7(√3 − 1) m', false],
                    ['7√3 m', false],
                    ['14 m', false],
                ],
            ],
            [
                'name' => '[Board S1] From the top of a 75 m high lighthouse, the angles of depression of two ships (one behind the other on the same side) are 30° and 45° (Ex 9.1, Q13). Find the distance between the two ships.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'd₁ = 75 m, d₂ = 75√3 m. Distance between ships = 75√3 − 75 = 75(√3 − 1) m.',
                'options' => [
                    ['75(√3 − 1) m', true],
                    ['75(√3 + 1) m', false],
                    ['75√3 m', false],
                    ['150 m', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S1] The angles of depression of the top and bottom of an 8 m tall building from the top of a multi-storeyed building are 30° and 45° respectively (Example 6). Find the height of the multi-storeyed building and the distance between them.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Let PD = h − 8, BD = h. PD/BD = tan 30° → (h − 8)/h = 1/√3 → h(√3 − 1) = 8√3 → h = 4(3 + √3) m, and distance = 4(3 + √3) m.',
                'options' => [
                    ['Both equal 4(3 + √3) m', true],
                    ['Both equal 4(3 − √3) m', false],
                    ['Height 8(3 + √3) m, distance 4(3 + √3) m', false],
                    ['Height 12 m, distance 8√3 m', false],
                ],
            ],
            [
                'name' => '[Board S1] Two poles of equal heights stand opposite each other across an 80 m wide road. From a point between them, the angles of elevation of their tops are 60° and 30° (Ex 9.1, Q10). Find the height of the poles and distances from the point.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'h = x√3 = (80 − x)/√3 → 3x = 80 − x → x = 20 m (other = 60 m). Height h = 20√3 m.',
                'options' => [
                    ['Height = 20√3 m; distances = 20 m and 60 m', true],
                    ['Height = 40√3 m; distances = 40 m and 40 m', false],
                    ['Height = 20 m; distances = 20 m and 60 m', false],
                    ['Height = 25√3 m; distances = 25 m and 55 m', false],
                ],
            ],
            [
                'name' => '[Board S1] A 1.5 m tall boy stands at some distance from a 30 m tall building. As he walks towards it, the angle of elevation from his eyes increases from 30° to 60° (Ex 9.1, Q6). Find the distance he walked.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Effective height = 30 − 1.5 = 28.5 m. Walked distance = 28.5(cot 30° − cot 60°) = 28.5(√3 − 1/√3) = 28.5 × (2/√3) = 19√3 m.',
                'options' => [
                    ['19√3 m', true],
                    ['28.5√3 m', false],
                    ['19 m', false],
                    ['9.5√3 m', false],
                ],
            ],
            [
                'name' => '[Board S1] A straight highway leads to the foot of a tower. A man on top sees a car at an angle of depression of 30° approaching at uniform speed. Six seconds later, the angle of depression is 60° (Ex 9.1, Q15). Find the time taken by the car to reach the foot from this point.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Distance from 60° point to foot = x; from 30° point = 3x. So car travelled 2x in 6 seconds → 1x takes 3 seconds.',
                'options' => [
                    ['3 seconds', true],
                    ['6 seconds', false],
                    ['4 seconds', false],
                    ['9 seconds', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S1] Case Study 1 (Electrician\'s Ladder, Example 2): An electrician must repair a fault 1.3 m below the top of a 5 m pole using a ladder inclined at 60° to the horizontal (take √3 = 1.73). Find: (i) height BD to reach, (ii) length of ladder BC, and (iii) distance DC from foot of pole.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) BD = 5 − 1.3 = 3.7 m. (ii) BC = 3.7 / sin 60° = 7.4/1.73 ≈ 4.28 m. (iii) DC = 3.7 / tan 60° ≈ 2.14 m.',
                'options' => [
                    ['(i) 3.7 m, (ii) 4.28 m, (iii) 2.14 m', true],
                    ['(i) 3.7 m, (ii) 2.14 m, (iii) 4.28 m', false],
                    ['(i) 5.0 m, (ii) 5.77 m, (iii) 2.89 m', false],
                    ['(i) 3.7 m, (ii) 4.50 m, (iii) 2.50 m', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 2 (Moving Balloon, Ex 9.1, Q14 — Fig. 9.13): A 1.2 m tall girl spots a balloon moving horizontally at a height of 88.2 m from the ground. The angle of elevation drops from 60° to 30°. Find: (i) vertical height above eye level, (ii) horizontal distance travelled by the balloon.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) h = 88.2 − 1.2 = 87 m. (ii) Distance = 87(√3 − 1/√3) = 87 × (2/√3) = 58√3 m.',
                'options' => [
                    ['(i) 87 m, (ii) 58√3 m', true],
                    ['(i) 87 m, (ii) 87√3 m', false],
                    ['(i) 88.2 m, (ii) 58√3 m', false],
                    ['(i) 87 m, (ii) 29√3 m', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 3 (Observation Tower): From a ground point 24 m away from a tower, the angle of elevation of the top is 45°. If a 6 m flagstaff is added on top of the tower, find: (i) height of the tower, (ii) total height with flagstaff.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Tower height = 24 tan 45° = 24 m. (ii) Total height = 24 + 6 = 30 m.',
                'options' => [
                    ['(i) 24 m, (ii) 30 m', true],
                    ['(i) 24√3 m, (ii) 30 m', false],
                    ['(i) 12 m, (ii) 18 m', false],
                    ['(i) 24 m, (ii) 28 m', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Some Applications of Trigonometry, Board Set-1', $questionsData);
    }

    /**
     * Persist the exam and questions with shuffled MCQ options.
     *
     * @param  array<int, array<string, mixed>>  $questionsData
     */
    private function seedExam(User $admin, Syllabus $syllabus, Standard $standard, Subject $subject, Chapter $chapter, string $examName, array $questionsData): void
    {
        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $examName, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => $examName,
                    'standard_id' => $standard->id,
                    'subject_id' => $subject->id,
                    'chapter_id' => $chapter->id,
                ],
                [
                    'syllabus_id' => $syllabus->id,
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
