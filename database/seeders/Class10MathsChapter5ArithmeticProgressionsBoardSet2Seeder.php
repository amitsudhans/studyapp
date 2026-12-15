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

class Class10MathsChapter5ArithmeticProgressionsBoardSet2Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 2 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 5: Arithmetic Progressions.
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
                'name' => 'Chapter 5: Arithmetic Progressions',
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
                'name' => '[Board S2] For the AP −5, −1, 3, 7, ..., the first term and common difference are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a = −5 and d = −1 − (−5) = 4.',
                'options' => [
                    ['a = −5, d = 4', true],
                    ['a = −5, d = −4', false],
                    ['a = 5, d = 4', false],
                    ['a = −5, d = 6', false],
                ],
            ],
            [
                'name' => '[Board S2] Which of the following is NOT an Arithmetic Progression?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'In 1, 3, 9, 27, ..., the differences are 2, 6, 18 (not constant). All others have constant common differences.',
                'options' => [
                    ['1, 3, 9, 27, ...', true],
                    ['−3, −3, −3, −3, ...', false],
                    ['10, 7, 4, 1, ...', false],
                    ['a, 2a, 3a, 4a, ...', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the common difference of the AP 3, 3 + √2, 3 + 2√2, 3 + 3√2, ...?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'd = (3 + √2) − 3 = √2.',
                'options' => [
                    ['√2', true],
                    ['3', false],
                    ['2√2', false],
                    ['3 + √2', false],
                ],
            ],
            [
                'name' => '[Board S2] If a, b, c are in AP, then the arithmetic mean b of a and c is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'b − a = c − b → 2b = a + c → b = (a + c)/2.',
                'options' => [
                    ['(a + c)/2', true],
                    ['√(ac)', false],
                    ['(a − c)/2', false],
                    ['a + c', false],
                ],
            ],
            [
                'name' => '[Board S2] Which term of the AP 21, 18, 15, ... is 0? (Example 4)',
                'description' => $secA,
                'marks' => 1,
                'solution' => '0 = 21 + (n − 1)(−3) → 3(n − 1) = 21 → n − 1 = 7 → n = 8.',
                'options' => [
                    ['8th term', true],
                    ['7th term', false],
                    ['9th term', false],
                    ['10th term', false],
                ],
            ],
            [
                'name' => '[Board S2] If the first term of an AP is −1 and the common difference is 1/2, the first four terms are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '−1, −1 + 1/2 = −1/2, 0, 1/2.',
                'options' => [
                    ['−1, −1/2, 0, 1/2', true],
                    ['−1, 1/2, 1, 3/2', false],
                    ['−1, −3/2, −2, −5/2', false],
                    ['1, 1/2, 0, −1/2', false],
                ],
            ],
            [
                'name' => '[Board S2] In an AP, if d = −4, n = 7, and aₙ = 4, then a is (Ex 5.2, Q1):',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 = a + (7 − 1)(−4) = a − 24 → a = 28.',
                'options' => [
                    ['28', true],
                    ['20', false],
                    ['24', false],
                    ['−20', false],
                ],
            ],
            [
                'name' => '[Board S2] How many terms are there in the AP 18, 15½, 13, ..., −47? (Ex 5.2, Q5(ii))',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a = 18, d = −5/2. −47 = 18 + (n − 1)(−5/2) → −65 = (−5/2)(n − 1) → n − 1 = 26 → n = 27.',
                'options' => [
                    ['27', true],
                    ['26', false],
                    ['28', false],
                    ['25', false],
                ],
            ],
            [
                'name' => '[Board S2] If k + 2, 2k, and 2k + 3 are three consecutive terms of an AP, then k is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2(2k) = (k + 2) + (2k + 3) → 4k = 3k + 5 → k = 5.',
                'options' => [
                    ['5', true],
                    ['3', false],
                    ['4', false],
                    ['6', false],
                ],
            ],
            [
                'name' => '[Board S2] The nth term of the AP 3, 5, 7, 9, ... is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'aₙ = 3 + (n − 1)(2) = 2n + 1.',
                'options' => [
                    ['2n + 1', true],
                    ['2n − 1', false],
                    ['3n + 1', false],
                    ['n + 2', false],
                ],
            ],
            [
                'name' => '[Board S2] The sum of the first 12 terms of the AP −37, −33, −29, ... (Ex 5.3, Q1(ii)) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a = −37, d = 4. S₁₂ = 6[2(−37) + 11(4)] = 6(−74 + 44) = 6(−30) = −180.',
                'options' => [
                    ['−180', true],
                    ['180', false],
                    ['−168', false],
                    ['−192', false],
                ],
            ],
            [
                'name' => '[Board S2] How many three-digit numbers are divisible by 7? (Ex 5.2, Q13)',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'AP: 105, 112, ..., 994. 994 = 105 + (n − 1)(7) → 889 = 7(n − 1) → n − 1 = 127 → n = 128.',
                'options' => [
                    ['128', true],
                    ['127', false],
                    ['129', false],
                    ['130', false],
                ],
            ],
            [
                'name' => '[Board S2] The formula for the sum of the first n terms of a finite AP with first term a and last term l is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Sₙ = (n/2)(a + l).',
                'options' => [
                    ['(n/2)(a + l)', true],
                    ['n(a + l)', false],
                    ['(n/2)(l − a)', false],
                    ['(n/2)(2a + l)', false],
                ],
            ],
            [
                'name' => '[Board S2] The sum of the first 1000 positive integers (Example 14) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'S₁₀₀₀ = 1000 × 1001 / 2 = 500500.',
                'options' => [
                    ['500500', true],
                    ['500000', false],
                    ['501000', false],
                    ['505000', false],
                ],
            ],
            [
                'name' => '[Board S2] In the AP 5, ___, ___, 9½ (Ex 5.2, Q3(iii)), the common difference is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a₄ = a + 3d = 19/2 → 5 + 3d = 19/2 → 3d = 9/2 → d = 3/2.',
                'options' => [
                    ['3/2', true],
                    ['1', false],
                    ['2', false],
                    ['5/2', false],
                ],
            ],
            [
                'name' => '[Board S2] The sum 34 + 32 + 30 + ... + 10 (Ex 5.3, Q2(ii)) equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 = 34 + (n − 1)(−2) → n = 13. S₁₃ = (13/2)(34 + 10) = 13 × 22 = 286.',
                'options' => [
                    ['286', true],
                    ['264', false],
                    ['308', false],
                    ['276', false],
                ],
            ],
            [
                'name' => '[Board S2] If the 2nd term of an AP is 13 and the 5th term is 25, what is the 7th term?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3d = 25 − 13 = 12 → d = 4. a₇ = a₅ + 2d = 25 + 8 = 33.',
                'options' => [
                    ['33', true],
                    ['29', false],
                    ['37', false],
                    ['31', false],
                ],
            ],
            [
                'name' => '[Board S2] How many multiples of 4 lie between 10 and 250? (Ex 5.2, Q14)',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'AP: 12, 16, ..., 248. 248 = 12 + (n − 1)(4) → 236 = 4(n − 1) → n − 1 = 59 → n = 60.',
                'options' => [
                    ['60', true],
                    ['59', false],
                    ['61', false],
                    ['62', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): −150 is NOT a term of the AP 11, 8, 5, 2, ... Reason (R): Solving −150 = 11 + (n − 1)(−3) gives n = 164/3, which is not a natural number.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains A (Ex 5.2, Q6).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S2] Assertion (A): The sum of the first n odd natural numbers is n². Reason (R): The AP 1, 3, 5, ..., (2n − 1) has first term a = 1 and common difference d = 2.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and substituting a = 1, d = 2 into Sₙ = (n/2)[2a + (n − 1)d] gives (n/2)(2n) = n².',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S2] Find the sum of the first 100 terms of the AP 0.6, 1.7, 2.8, ... (Ex 5.3, Q1(iii))',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'a = 0.6, d = 1.1. S₁₀₀ = 50[1.2 + 99(1.1)] = 50(1.2 + 108.9) = 50 × 110.1 = 5505.',
                'options' => [
                    ['5505', true],
                    ['5550', false],
                    ['5455', false],
                    ['5605', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the sum of the first 11 terms of the AP 1/15, 1/12, 1/10, ... (Ex 5.3, Q1(iv))',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'a = 1/15, d = 1/12 − 1/15 = 1/60. S₁₁ = (11/2)[2/15 + 10/60] = (11/2)(8/60 + 10/60) = (11/2)(3/10) = 33/20.',
                'options' => [
                    ['33/20', true],
                    ['33/10', false],
                    ['11/20', false],
                    ['3/20', false],
                ],
            ],
            [
                'name' => '[Board S2] If the 3rd and 9th terms of an AP are 4 and −8 respectively, which term of this AP is zero? (Ex 5.2, Q9)',
                'description' => $secB,
                'marks' => 2,
                'solution' => '6d = −8 − 4 = −12 → d = −2, a = 8. 0 = 8 + (n − 1)(−2) → n = 5 (5th term).',
                'options' => [
                    ['5th term', true],
                    ['6th term', false],
                    ['4th term', false],
                    ['7th term', false],
                ],
            ],
            [
                'name' => '[Board S2] For what value of n are the nth terms of two APs 63, 65, 67, ... and 3, 10, 17, ... equal? (Ex 5.2, Q15)',
                'description' => $secB,
                'marks' => 2,
                'solution' => '63 + (n − 1)(2) = 3 + (n − 1)(7) → 60 = 5(n − 1) → n − 1 = 12 → n = 13.',
                'options' => [
                    ['13', true],
                    ['12', false],
                    ['14', false],
                    ['11', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the 20th term from the last term of the AP 3, 8, 13, ..., 253. (Ex 5.2, Q17)',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Reversing: first term 253, common difference −5. 20th term from end = 253 + 19(−5) = 253 − 95 = 158.',
                'options' => [
                    ['158', true],
                    ['163', false],
                    ['153', false],
                    ['148', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S2] An AP consists of 50 terms of which the 3rd term is 12 and the last term is 106. Find the 29th term. (Ex 5.2, Q8)',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'a + 2d = 12 and a + 49d = 106 → 47d = 94 → d = 2, a = 8. a₂₉ = 8 + 28(2) = 64.',
                'options' => [
                    ['64', true],
                    ['62', false],
                    ['66', false],
                    ['60', false],
                ],
            ],
            [
                'name' => '[Board S2] Which term of the AP 3, 15, 27, 39, ... will be 132 more than its 54th term? (Ex 5.2, Q11)',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'd = 12. 132 / 12 = 11 terms ahead. So n = 54 + 11 = 65 (65th term).',
                'options' => [
                    ['65th term', true],
                    ['64th term', false],
                    ['66th term', false],
                    ['63rd term', false],
                ],
            ],
            [
                'name' => '[Board S2] Determine the AP whose 3rd term is 16 and the 7th term exceeds the 5th term by 12. (Ex 5.2, Q16)',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'a₇ − a₅ = 2d = 12 → d = 6. a + 2(6) = 16 → a = 4. AP is 4, 10, 16, 22, ...',
                'options' => [
                    ['4, 10, 16, 22, ...', true],
                    ['4, 8, 12, 16, ...', false],
                    ['2, 8, 14, 20, ...', false],
                    ['6, 12, 18, 24, ...', false],
                ],
            ],
            [
                'name' => '[Board S2] The first term of an AP is 5, the last term is 45, and the sum is 400. Find the number of terms n and the common difference d. (Ex 5.3, Q5)',
                'description' => $secC,
                'marks' => 3,
                'solution' => '400 = (n/2)(5 + 45) = 25n → n = 16. 45 = 5 + 15d → 15d = 40 → d = 8/3.',
                'options' => [
                    ['n = 16, d = 8/3', true],
                    ['n = 16, d = 3/8', false],
                    ['n = 15, d = 8/3', false],
                    ['n = 16, d = 2', false],
                ],
            ],
            [
                'name' => '[Board S2] The first and last terms of an AP are 17 and 350 respectively. If the common difference is 9, how many terms are there and what is their sum? (Ex 5.3, Q6)',
                'description' => $secC,
                'marks' => 3,
                'solution' => '350 = 17 + (n − 1)(9) → 333 = 9(n − 1) → n − 1 = 37 → n = 38. S₃₈ = 19(17 + 350) = 19 × 367 = 6973.',
                'options' => [
                    ['n = 38, S = 6973', true],
                    ['n = 37, S = 6789', false],
                    ['n = 38, S = 6873', false],
                    ['n = 39, S = 7150', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the sum of the first 22 terms of an AP in which d = 7 and the 22nd term is 149. (Ex 5.3, Q7)',
                'description' => $secC,
                'marks' => 3,
                'solution' => '149 = a + 21(7) = a + 147 → a = 2. S₂₂ = 11(2 + 149) = 11 × 151 = 1661.',
                'options' => [
                    ['1661', true],
                    ['1650', false],
                    ['1672', false],
                    ['1649', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S2] How many terms of the AP 9, 17, 25, ... must be taken to give a sum of 636? (Ex 5.3, Q4)',
                'description' => $secD,
                'marks' => 5,
                'solution' => '636 = (n/2)[18 + 8(n − 1)] = n(4n + 5) → 4n² + 5n − 636 = 0 → (n − 12)(4n + 53) = 0 → n = 12 (since n must be a natural number).',
                'options' => [
                    ['12', true],
                    ['11', false],
                    ['13', false],
                    ['14', false],
                ],
            ],
            [
                'name' => '[Board S2] If the sum of the first 7 terms of an AP is 49 and that of 17 terms is 289, find the sum of the first n terms. (Ex 5.3, Q9)',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'S₇ = 7(a + 3d) = 49 → a + 3d = 7. S₁₇ = 17(a + 8d) = 289 → a + 8d = 17. Subtracting: 5d = 10 → d = 2, a = 1. Thus Sₙ = (n/2)[2 + 2(n − 1)] = n².',
                'options' => [
                    ['n²', true],
                    ['2n²', false],
                    ['n(n + 1)', false],
                    ['n² + n', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the sum of the first 51 terms of an AP whose second and third terms are 14 and 18 respectively. (Ex 5.3, Q8)',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'd = 18 − 14 = 4, a = 14 − 4 = 10. S₅₁ = (51/2)[2(10) + 50(4)] = (51/2)(220) = 51 × 110 = 5610.',
                'options' => [
                    ['5610', true],
                    ['5510', false],
                    ['5710', false],
                    ['5410', false],
                ],
            ],
            [
                'name' => '[Board S2] A sum of ₹1000 is invested at 8% simple interest per year. Calculate the interest at the end of each year (Example 9). Find: (i) whether it forms an AP and its d, (ii) the interest at the end of 30 years.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'SI = (1000 × 8 × t)/100 = 80t. Sequence: 80, 160, 240, ... (AP with a = 80, d = 80). a₃₀ = 80 + 29(80) = 30 × 80 = ₹2400.',
                'options' => [
                    ['(i) Yes, AP with d = ₹80; (ii) ₹2400', true],
                    ['(i) Yes, AP with d = ₹80; (ii) ₹2320', false],
                    ['(i) Yes, AP with d = ₹100; (ii) ₹3000', false],
                    ['(i) No, not an AP; (ii) ₹2400', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S2] Case Study 1 (Construction Penalty): A contract specifies a penalty for delay of ₹200 for the first day, ₹250 for the second day, ₹300 for the third day, etc. (Ex 5.3, Q15). Find: (i) penalty on the 10th day, (ii) total penalty for a 30-day delay.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'a = 200, d = 50. (i) a₁₀ = 200 + 9(50) = ₹650. (ii) S₃₀ = 15[400 + 29(50)] = 15 × 1850 = ₹27,750.',
                'options' => [
                    ['(i) ₹650, (ii) ₹27,750', true],
                    ['(i) ₹700, (ii) ₹27,750', false],
                    ['(i) ₹650, (ii) ₹28,500', false],
                    ['(i) ₹600, (ii) ₹26,250', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 2 (Tree Plantation): Students plant trees in classes I to XII. Each section of a class plants the same number of trees as the class number (1 for Class I, 2 for Class II, ..., 12 for Class XII). There are 3 sections of each class (Ex 5.3, Q17). Find: (i) trees planted by Class XII, (ii) total trees planted by the school.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'AP: 3, 6, 9, ..., 36 (12 terms). (i) a₁₂ = 3 × 12 = 36 trees. (ii) S₁₂ = 6(3 + 36) = 6 × 39 = 234 trees.',
                'options' => [
                    ['(i) 36 trees, (ii) 234 trees', true],
                    ['(i) 36 trees, (ii) 222 trees', false],
                    ['(i) 12 trees, (ii) 78 trees', false],
                    ['(i) 33 trees, (ii) 198 trees', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 3 (Annual Salary): Subba Rao started work in 1995 at an annual salary of ₹5000 and received an increment of ₹200 each year (Ex 5.2, Q19). Find: (i) the nth year when his income reached ₹7000, (ii) the calendar year, and (iii) his salary in the 15th year.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 7000 = 5000 + (n − 1)(200) → 2000 = 200(n − 1) → n = 11 (11th year). (ii) 1995 + 10 = 2005. (iii) a₁₅ = 5000 + 14(200) = ₹7800.',
                'options' => [
                    ['(i) 11th year, (ii) 2005, (iii) ₹7800', true],
                    ['(i) 10th year, (ii) 2004, (iii) ₹7800', false],
                    ['(i) 11th year, (ii) 2006, (iii) ₹8000', false],
                    ['(i) 11th year, (ii) 2005, (iii) ₹8000', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Arithmetic Progressions, Board Set-2', $questionsData);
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
