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

class Class8MathsChapter1ASquareAndACubeBoardSet3Seeder extends Seeder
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
            ['name' => 'Class 8', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Chapter 1: A Square and A Cube', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => '[Board S3] Q1. How many factors does the number 9 have?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3 factors (1, 3, 9) — odd', true],
                    ['2 factors (1, 9) — even', false],
                    ['4 factors (1, 3, 6, 9) — even', false],
                    ['1 factor (9) — odd', false],
                ],
                'solution' => "Step 1: 9 = 1 × 9 = 3 × 3, so its factors are 1, 3, and 9 (3 factors).\nAnswer: 3 factors (1, 3, 9) — odd",
            ],
            [
                'name' => '[Board S3] Q2. If a number ends in 6, which of the following statements is true?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['It may or may not be a perfect square (e.g., 16 is a square, 26 is not).', true],
                    ['It is always a perfect square.', false],
                    ['It is never a perfect square.', false],
                    ['It is always a cube.', false],
                ],
                'solution' => "Step 1: 16 = 4² and 36 = 6² are squares ending in 6, while 26 is not a square.\nAnswer: It may or may not be a perfect square (e.g., 16 is a square, 26 is not).",
            ],
            [
                'name' => '[Board S3] Q3. What is 19²?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['361', true],
                    ['324', false],
                    ['400', false],
                    ['289', false],
                ],
                'solution' => "Step 1: 19 × 19 = 361.\nAnswer: 361",
            ],
            [
                'name' => '[Board S3] Q4. What is 17³?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4913', true],
                    ['2744', false],
                    ['5832', false],
                    ['6859', false],
                ],
                'solution' => "Step 1: 17³ = 17 × 17 × 17 = 289 × 17 = 4913.\nAnswer: 4913",
            ],
            [
                'name' => '[Board S3] Q5. What is ∛64?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4', true],
                    ['8', false],
                    ['2', false],
                    ['16', false],
                ],
                'solution' => "Step 1: 4 × 4 × 4 = 64, so ∛64 = 4.\nAnswer: 4",
            ],
            [
                'name' => '[Board S3] Q6. Which of the following numbers is a perfect cube?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2197', true],
                    ['2500', false],
                    ['100', false],
                    ['900', false],
                ],
                'solution' => "Step 1: 2197 = 13 × 13 × 13 = 13³.\nAnswer: 2197",
            ],
            [
                'name' => '[Board S3] Q7. What is the units digit of 18³?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', true],
                    ['8', false],
                    ['4', false],
                    ['6', false],
                ],
                'solution' => "Step 1: 8³ = 512, which ends in 2 (18³ = 5832).\nAnswer: 2",
            ],
            [
                'name' => '[Board S3] Q8. What is the units digit of 19³?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9', true],
                    ['1', false],
                    ['7', false],
                    ['3', false],
                ],
                'solution' => "Step 1: 9³ = 729, which ends in 9 (19³ = 6859).\nAnswer: 9",
            ],
            [
                'name' => '[Board S3] Q9. How many 1-digit perfect cubes exist among natural numbers (1³, 2³, ...)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 (1 and 8)', true],
                    ['3 (1, 8, 9)', false],
                    ['1 (1 only)', false],
                    ['4 (1, 4, 8, 9)', false],
                ],
                'solution' => "Step 1: 1³ = 1, 2³ = 8, 3³ = 27 (2 digits).\nStep 2: Thus there are 2 one-digit perfect cubes: 1 and 8.\nAnswer: 2 (1 and 8)",
            ],
            [
                'name' => '[Board S3] Q10. How many 2-digit perfect cubes exist among natural numbers?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 (27 and 64)', true],
                    ['3 (27, 64, 81)', false],
                    ['1 (27 only)', false],
                    ['4', false],
                ],
                'solution' => "Step 1: 3³ = 27, 4³ = 64, 5³ = 125 (3 digits).\nStep 2: Thus there are 2 two-digit perfect cubes: 27 and 64.\nAnswer: 2 (27 and 64)",
            ],
            [
                'name' => '[Board S3] Q11. What is the value of √(4 × 4 × 9 × 9)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['36', true],
                    ['13', false],
                    ['72', false],
                    ['18', false],
                ],
                'solution' => "Step 1: √(4² × 9²) = 4 × 9 = 36.\nAnswer: 36",
            ],
            [
                'name' => '[Board S3] Q12. Which of the following pairs of consecutive triangular numbers sums to 36 = 6²?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['15 and 21', true],
                    ['10 and 15', false],
                    ['6 and 10', false],
                    ['21 and 28', false],
                ],
                'solution' => "Step 1: The 5th and 6th triangular numbers are 15 and 21.\nStep 2: 15 + 21 = 36 = 6².\nAnswer: 15 and 21",
            ],
            [
                'name' => '[Board S3] Q13. If 45² = 2025, what is 44²?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1936 (2025 − 89)', true],
                    ['1980 (2025 − 45)', false],
                    ['1935 (2025 − 90)', false],
                    ['1944', false],
                ],
                'solution' => "Step 1: 45² − 44² = 45 + 44 = 89.\nStep 2: 44² = 2025 − 89 = 1936.\nAnswer: 1936 (2025 − 89)",
            ],
            [
                'name' => '[Board S3] Q14. What is the smallest number by which 72 must be multiplied to make it a perfect square?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', true],
                    ['3', false],
                    ['6', false],
                    ['4', false],
                ],
                'solution' => "Step 1: 72 = 2 × 2 × 2 × 3 × 3 = 2² × 3² × 2.\nStep 2: Multiply by 2 to get 144 = 12².\nAnswer: 2",
            ],
            [
                'name' => '[Board S3] Q15. What is the smallest number by which 72 must be multiplied to make it a perfect cube?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3', true],
                    ['2', false],
                    ['6', false],
                    ['9', false],
                ],
                'solution' => "Step 1: 72 = 2³ × 3².\nStep 2: Multiply by 3 to get 2³ × 3³ = 216 = 6³.\nAnswer: 3",
            ],
            [
                'name' => '[Board S3] Q16. Who remarked "Every positive integer was one of his [Ramanujan’s] personal friends"?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['John Littlewood', true],
                    ['G. H. Hardy', false],
                    ['David Mumford', false],
                    ['Brahmagupta', false],
                ],
                'solution' => "Step 1: Ramanujan's colleague John Littlewood made this famous remark (page 13).\nAnswer: John Littlewood",
            ],
            [
                'name' => '[Board S3] Q17. What is the cube of 0.3?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0.027', true],
                    ['0.27', false],
                    ['0.0027', false],
                    ['0.09', false],
                ],
                'solution' => "Step 1: 0.3 × 0.3 × 0.3 = 0.027.\nAnswer: 0.027",
            ],
            [
                'name' => '[Board S3] Q18. What is the value of 1 + 3 + 5 + 7 + 9 + 11?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['36 (6²)', true],
                    ['25 (5²)', false],
                    ['49 (7²)', false],
                    ['30', false],
                ],
                'solution' => "Step 1: Sum of the first 6 odd numbers = 6² = 36.\nAnswer: 36 (6²)",
            ],
            [
                'name' => '[Board S3] Q19. Assertion (A): All 10 digits 0, 1, 2, 3, 4, 5, 6, 7, 8, 9 can appear as the units digit of a perfect cube. Reason (R): The cubes of 0 to 9 end in 0, 1, 8, 7, 4, 5, 6, 3, 2, 9 respectively.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A.', true],
                    ['Both A and R are true but R is not the correct explanation of A.', false],
                    ['A is true but R is false.', false],
                    ['A is false but R is true.', false],
                ],
                'solution' => "Step 1: 0³=0, 1³=1, 2³=8, 3³=27, 4³=64, 5³=125, 6³=216, 7³=343, 8³=512, 9³=729 cover all 10 digits.\nAnswer: Both A and R are true and R is the correct explanation of A.",
            ],
            [
                'name' => '[Board S3] Q20. Assertion (A): In the 100-locker puzzle, locker #23 is closed at the end. Reason (R): 23 is a prime number, so it has only 2 factors (1 and 23) and is toggled an even number of times.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A.', true],
                    ['Both A and R are true but R is not the correct explanation of A.', false],
                    ['A is true but R is false.', false],
                    ['A is false but R is true.', false],
                ],
                'solution' => "Step 1: Person 1 opens locker #23 and Person 23 closes it; no other person toggles it.\nStep 2: Both A and R are true and R explains A.\nAnswer: Both A and R are true and R is the correct explanation of A.",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S3] Q21. Write the squares of: 13, 14, 16, 17, 18.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['169, 196, 256, 289, 324', true],
                    ['169, 196, 246, 289, 324', false],
                    ['169, 196, 256, 279, 324', false],
                    ['144, 196, 256, 289, 361', false],
                ],
                'solution' => "Step 1: 13² = 169, 14² = 196, 16² = 256, 17² = 289, 18² = 324.\nAnswer: 169, 196, 256, 289, 324",
            ],
            [
                'name' => '[Board S3] Q22. Find the cubes of: 6, 7, 8, 9.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['216, 343, 512, 729', true],
                    ['216, 343, 512, 719', false],
                    ['216, 349, 512, 729', false],
                    ['196, 343, 512, 729', false],
                ],
                'solution' => "Step 1: 6³ = 216, 7³ = 343, 8³ = 512, 9³ = 729.\nAnswer: 216, 343, 512, 729",
            ],
            [
                'name' => '[Board S3] Q23. Find how many 3-digit perfect cubes exist among natural numbers, and list them.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['5 cubes: 125 (5³), 216 (6³), 343 (7³), 512 (8³), 729 (9³).', true],
                    ['4 cubes: 125, 216, 343, 512.', false],
                    ['6 cubes: 125, 216, 343, 512, 729, 1000.', false],
                    ['3 cubes: 125, 216, 343.', false],
                ],
                'solution' => "Step 1: 4³ = 64 (2 digits) and 10³ = 1000 (4 digits).\nStep 2: Thus the 3-digit cubes are 5³ = 125, 6³ = 216, 7³ = 343, 8³ = 512, 9³ = 729 (5 cubes).\nAnswer: 5 cubes: 125, 216, 343, 512, 729.",
            ],
            [
                'name' => '[Board S3] Q24. Find the value of √(4900) and ∛(8000).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['√4900 = 70 and ∛8000 = 20', true],
                    ['√4900 = 700 and ∛8000 = 200', false],
                    ['√4900 = 70 and ∛8000 = 200', false],
                    ['√4900 = 49 and ∛8000 = 80', false],
                ],
                'solution' => "Step 1: 4900 = 7² × 10² = 70² -> √4900 = 70.\nStep 2: 8000 = 2³ × 10³ = 20³ -> ∛8000 = 20.\nAnswer: √4900 = 70 and ∛8000 = 20",
            ],
            [
                'name' => '[Board S3] Q25. Give 5 examples of numbers that you can immediately say are NOT perfect squares just by looking at their units digit.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Any 5 numbers ending in 2, 3, 7, or 8 (e.g., 12, 23, 37, 48, 2032).', true],
                    ['Any 5 numbers ending in 1, 4, 5, 6, or 9.', false],
                    ['16, 25, 36, 49, 64.', false],
                    ['100, 400, 900, 1600, 2500.', false],
                ],
                'solution' => "Step 1: No perfect square ends in 2, 3, 7, or 8.\nStep 2: Examples: 12, 23, 37, 48, 2032.\nAnswer: Any 5 numbers ending in 2, 3, 7, or 8.",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S3] Q26. Find the square root of 2025 by prime factorisation, and check by expanding (40 + 5)².',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['√2025 = 45 (2025 = 3⁴ × 5² = (3² × 5)²; (40 + 5)² = 1600 + 400 + 25 = 2025).', true],
                    ['√2025 = 35', false],
                    ['√2025 = 55', false],
                    ['√2025 = 44', false],
                ],
                'solution' => "Step 1: 2025 = 3 × 3 × 3 × 3 × 5 × 5 = (3 × 3 × 5)² = 45² -> √2025 = 45.\nStep 2: Check: (40 + 5)² = 40² + 2 × 40 × 5 + 5² = 1600 + 400 + 25 = 2025.\nAnswer: √2025 = 45",
            ],
            [
                'name' => '[Board S3] Q27. Find the smallest number by which 675 must be multiplied to obtain a perfect cube, and find the cube root of the product.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Multiply by 5; product = 3375; cube root = 15.', true],
                    ['Multiply by 3; product = 2025; cube root = 45.', false],
                    ['Multiply by 25; product = 16875; cube root = 25.', false],
                    ['Multiply by 15; product = 10125; cube root = 25.', false],
                ],
                'solution' => "Step 1: Prime factorise 675: 675 = 3 × 3 × 3 × 5 × 5 = 3³ × 5².\nStep 2: Multiply by 5 to complete the triplet for 5.\nStep 3: 675 × 5 = 3375 = 3³ × 5³ = 15³ -> Cube root = 15.\nAnswer: Multiply by 5; cube root = 15.",
            ],
            [
                'name' => '[Board S3] Q28. Aribam has a square garden of area 784 m². Find the length of one side and the total length of fencing required around all 4 sides.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Side = 28 m; Fencing (perimeter) = 112 m.', true],
                    ['Side = 26 m; Fencing = 104 m.', false],
                    ['Side = 24 m; Fencing = 96 m.', false],
                    ['Side = 32 m; Fencing = 128 m.', false],
                ],
                'solution' => "Step 1: 784 = 2⁴ × 7² = (2² × 7)² = 28², so Side = √784 = 28 m.\nStep 2: Perimeter = 4 × 28 = 112 m.\nAnswer: Side = 28 m; Fencing = 112 m.",
            ],
            [
                'name' => '[Board S3] Q29. Determine whether 392 is a perfect cube. If not, find the smallest natural number by which 392 must be multiplied so that the product is a perfect cube.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Not a perfect cube (2³ × 7²); multiply by 7 to get 2744 = 14³.', true],
                    ['It is already a perfect cube (14³).', false],
                    ['Not a perfect cube; multiply by 2.', false],
                    ['Not a perfect cube; multiply by 49.', false],
                ],
                'solution' => "Step 1: 392 = 2 × 2 × 2 × 7 × 7 = 2³ × 7².\nStep 2: 7 appears only twice, so 392 is not a perfect cube.\nStep 3: Multiply by 7 -> 392 × 7 = 2744 = 2³ × 7³ = 14³.\nAnswer: Not a perfect cube; multiply by 7 to get 2744 = 14³.",
            ],
            [
                'name' => '[Board S3] Q30. Write the consecutive odd-number sum for 8³ = 512, and verify that 1 + 3 + 5 + ... + 29 = 225.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['8³ = 57 + 59 + 61 + 63 + 65 + 67 + 69 + 71; 1 + 3 + ... + 29 has 15 odd terms so sum = 15² = 225.', true],
                    ['8³ = 43 + 45 + ... + 55; 1 + 3 + ... + 29 = 14² = 196.', false],
                    ['8³ = 61 + 63 + 65 + 67 + 69 + 71 + 73 + 75; sum = 225.', false],
                    ['8³ = 55 + 57 + 59 + 61 + 63 + 65 + 67 + 69.', false],
                ],
                'solution' => "Step 1: 7³ ends at 55, so 8³ starts at 57 (8 odd terms): 57 + 59 + 61 + 63 + 65 + 67 + 69 + 71 = 512.\nStep 2: In 1 + 3 + ... + 29, 2n − 1 = 29 -> 2n = 30 -> n = 15 terms -> Sum = 15² = 225.\nAnswer: 8³ = 57+59+61+63+65+67+69+71; 15 terms -> 15² = 225.",
            ],
            [
                'name' => '[Board S3] Q31. Find the value of √(1089) + ∛(1331) − √(169).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['31', true],
                    ['33', false],
                    ['29', false],
                    ['27', false],
                ],
                'solution' => "Step 1: √1089 = 33, ∛1331 = 11, √169 = 13.\nStep 2: 33 + 11 − 13 = 31.\nAnswer: 31",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S3] Q32. A school auditorium has as many rows as the number of chairs in each row. If the total seating capacity is 2304, find the number of rows. Also find if 2500 students can sit in a square arrangement and how many extra chairs are needed.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['48 rows (48² = 2304); 2500 students need 50 × 50, so 196 extra chairs are needed.', true],
                    ['46 rows; 196 extra chairs needed.', false],
                    ['48 rows; 100 extra chairs needed.', false],
                    ['52 rows; no extra chairs needed.', false],
                ],
                'solution' => "Step 1: Let rows = chairs per row = r, so r² = 2304.\nStep 2: 2304 = 2⁸ × 3² = (2⁴ × 3)² = 48², so r = 48 rows.\nStep 3: For 2500 students: 2500 = 50² (50 rows × 50 chairs).\nStep 4: Extra chairs needed = 2500 − 2304 = 196 chairs.\nAnswer: 48 rows; 196 extra chairs needed for 2500 students.",
            ],
            [
                'name' => '[Board S3] Q33. Find the cube root of 15625 and 46656 using prime factorisation.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['∛15625 = 25 and ∛46656 = 36', true],
                    ['∛15625 = 15 and ∛46656 = 36', false],
                    ['∛15625 = 25 and ∛46656 = 26', false],
                    ['∛15625 = 35 and ∛46656 = 46', false],
                ],
                'solution' => "Step 1: 15625 = 5⁶ = (5²)³ = 25³ -> ∛15625 = 25.\nStep 2: 46656 = 2⁶ × 3⁶ = (2² × 3²)³ = 36³ -> ∛46656 = 36.\nAnswer: ∛15625 = 25 and ∛46656 = 36",
            ],
            [
                'name' => '[Board S3] Q34. Find the smallest square number divisible by 8, 12, and 15, and also find the smallest cube number divisible by 8, 12, and 15.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Smallest square = 3600 (60²); Smallest cube = 27000 (30³).', true],
                    ['Smallest square = 900; Smallest cube = 27000.', false],
                    ['Smallest square = 3600; Smallest cube = 8000.', false],
                    ['Smallest square = 1800; Smallest cube = 216000.', false],
                ],
                'solution' => "Step 1: LCM(8, 12, 15): 8 = 2³, 12 = 2²×3, 15 = 3×5 -> LCM = 2³ × 3 × 5 = 120.\nStep 2: For smallest square: 120 has unpaired 2, 3, 5 -> multiply by 2 × 3 × 5 = 30 -> 120 × 30 = 3600 = 60².\nStep 3: For smallest cube: 120 = 2³ × 3 × 5 -> need 3² × 5² = 225 -> 120 × 225 = 27000 = 30³.\nAnswer: Smallest square = 3600; Smallest cube = 27000.",
            ],
            [
                'name' => '[Board S3] Q35. Explain why 67³ − 66³ is greater than 43³ − 42³, 67² − 66², and 43² − 42², by computing or comparing their algebraic expressions.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['67³ − 66³ = 13267, 43³ − 42³ = 5419, 67² − 66² = 133, 43² − 42² = 85; hence 67³ − 66³ is the greatest.', true],
                    ['67² − 66² is greatest because squares grow faster.', false],
                    ['43³ − 42³ is greatest because 43 is smaller.', false],
                    ['67³ − 66³ = 133.', false],
                ],
                'solution' => "Step 1: 43² − 42² = 43 + 42 = 85.\nStep 2: 67² − 66² = 67 + 66 = 133.\nStep 3: 43³ − 42³ = 79507 − 74088 = 5419.\nStep 4: 67³ − 66³ = 300763 − 287496 = 13267.\nStep 5: Clearly 13267 is the greatest.\nAnswer: 67³ − 66³ (= 13267) is the greatest.",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => '[Board S3] Q36. Case Study (Khoisnam’s Will Puzzle): In a variation of Queen Ratnamanjuri’s puzzle with 50 lockers and 50 people, which lockers remain open at the end, and how many lockers are toggled exactly twice?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['7 open lockers (1, 4, 9, 16, 25, 36, 49); 15 prime-numbered lockers toggled exactly twice.', true],
                    ['7 open lockers; 10 prime-numbered lockers toggled twice.', false],
                    ['10 open lockers; 15 lockers toggled twice.', false],
                    ['25 open lockers; 25 lockers toggled twice.', false],
                ],
                'solution' => "Step 1: Open lockers are perfect squares ≤ 50: 1, 4, 9, 16, 25, 36, 49 (7 lockers).\nStep 2: Lockers toggled twice are primes ≤ 50: 2, 3, 5, 7, 11, 13, 17, 19, 23, 29, 31, 37, 41, 43, 47 (15 lockers).\nAnswer: 7 open lockers; 15 lockers toggled twice.",
            ],
            [
                'name' => '[Board S3] Q37. Case Study (Volume of a Cube): A cubical water tank has a volume of 4096 cubic units. Find the length of its edge, and find how many unit cubes are in one square layer of this cube.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Edge = 16 units; one square layer has 256 unit cubes (16 × 16).', true],
                    ['Edge = 14 units; one layer has 196 unit cubes.', false],
                    ['Edge = 18 units; one layer has 324 unit cubes.', false],
                    ['Edge = 12 units; one layer has 144 unit cubes.', false],
                ],
                'solution' => "Step 1: 4096 = 16 × 16 × 16 = 16³, so edge = ∛4096 = 16 units.\nStep 2: One square layer = 16 × 16 = 256 unit cubes.\nAnswer: Edge = 16 units; 256 unit cubes per layer.",
            ],
            [
                'name' => '[Board S3] Q38. Case Study (Cube Root Estimation): A student knows 20³ = 8000 and 30³ = 27000, and is told that 12167 is a perfect cube. How can the student deduce ∛12167 without prime factorisation?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Since 8000 < 12167 < 27000, the root is between 20 and 30; since 12167 ends in 7 and 3³ = 27 ends in 7, the cube root must be 23.', true],
                    ['Since 12167 ends in 7, the cube root must be 27.', false],
                    ['Since 12167 is closer to 8000, the cube root is 21.', false],
                    ['It must be 17.', false],
                ],
                'solution' => "Step 1: 20³ = 8000 < 12167 < 27000 = 30³, so 20 < ∛12167 < 30.\nStep 2: Check units digits of cubes: only 3³ = 27 ends in 7.\nStep 3: Thus the units digit of the cube root is 3, giving 23.\nAnswer: ∛12167 = 23.",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'A Square and A Cube, Board Set-3',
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
