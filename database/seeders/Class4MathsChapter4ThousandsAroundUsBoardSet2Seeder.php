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

class Class4MathsChapter4ThousandsAroundUsBoardSet2Seeder extends Seeder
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
            ['name' => 'Chapter 4: Thousands Around Us', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => 'Q1. In the langar donations table (page 39), what is 100 − 7 (number of pumpkins)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '100 − 7 = 93.',
                'options' => [
                    ['93', true],
                    ['97', false],
                    ['83', false],
                    ['107', false],
                ],
            ],
            [
                'name' => 'Q2. On page 40, what number is shown by "10 + 10 + 10 + 10 + 10" for salt packets?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Five 10s = 50.',
                'options' => [
                    ['50', true],
                    ['40', false],
                    ['60', false],
                    ['15', false],
                ],
            ],
            [
                'name' => 'Q3. On the number line between 60 and 70 (page 40), what number is at the halfway mark (?) for sugar?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Halfway between 60 and 70 is 65.',
                'options' => [
                    ['65', true],
                    ['62', false],
                    ['68', false],
                    ['75', false],
                ],
            ],
            [
                'name' => 'Q4. How many digits/symbols does the Indian number system use to write all numbers?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'It uses ten symbols: 0, 1, 2, 3, 4, 5, 6, 7, 8, and 9.',
                'options' => [
                    ['10 symbols (0 to 9)', true],
                    ['9 symbols (1 to 9)', false],
                    ['100 symbols', false],
                    ['5 symbols', false],
                ],
            ],
            [
                'name' => 'Q5. Who developed the Dienes blocks used to visualise 1, 10, 100, and 1000?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Zoltán Pál Dienes, a Hungarian mathematician and educator.',
                'options' => [
                    ['Zoltán Pál Dienes', true],
                    ['Devaraya Wadiyar', false],
                    ['Jaspreet', false],
                    ['Newton', false],
                ],
            ],
            [
                'name' => 'Q6. In the 1000-breakup activity (page 47), 670 + ___ = 1000. What is the missing number?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1000 − 670 = 330.',
                'options' => [
                    ['330', true],
                    ['430', false],
                    ['230', false],
                    ['370', false],
                ],
            ],
            [
                'name' => 'Q7. What number is equal to "23 Ones"?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '23 Ones = 2 Tens + 3 Ones = 23.',
                'options' => [
                    ['23', true],
                    ['203', false],
                    ['32', false],
                    ['230', false],
                ],
            ],
            [
                'name' => 'Q8. What number is equal to "15 Tens and 23 Ones"?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '150 + 23 = 173.',
                'options' => [
                    ['173', true],
                    ['1523', false],
                    ['163', false],
                    ['38', false],
                ],
            ],
            [
                'name' => 'Q9. What number is equal to "19 Tens and 10 Ones"?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '190 + 10 = 200.',
                'options' => [
                    ['200', true],
                    ['1910', false],
                    ['190', false],
                    ['210', false],
                ],
            ],
            [
                'name' => 'Q10. Which number comes next in the sequence: 1027, 1028, ___?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1028 + 1 = 1029.',
                'options' => [
                    ['1029', true],
                    ['1030', false],
                    ['1026', false],
                    ['1128', false],
                ],
            ],
            [
                'name' => 'Q11. Which number comes just BEFORE 2008 in the sequence ___, 2008, 2009?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2008 − 1 = 2007.',
                'options' => [
                    ['2007', true],
                    ['2006', false],
                    ['2010', false],
                    ['1999', false],
                ],
            ],
            [
                'name' => 'Q12. On the place value slider (page 54), if you decrease 3369 by 2, what number do you get?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3369 − 2 = 3367.',
                'options' => [
                    ['3367', true],
                    ['3371', false],
                    ['3349', false],
                    ['3169', false],
                ],
            ],
            [
                'name' => 'Q13. What number is formed by combining the arrow cards 3000, 400, 50, and 2?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3000 + 400 + 50 + 2 = 3452.',
                'options' => [
                    ['3452', true],
                    ['3425', false],
                    ['3542', false],
                    ['34502', false],
                ],
            ],
            [
                'name' => 'Q14. Which is the BIGGER number: 6000 or 600?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6000 (6 Thousands) is bigger than 600 (6 Hundreds).',
                'options' => [
                    ['6000', true],
                    ['600', false],
                    ['Both are equal', false],
                    ['Cannot say', false],
                ],
            ],
            [
                'name' => 'Q15. What is the correct sign between 7087 and 7088?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '7087 is 1 less than 7088, so 7087 < 7088.',
                'options' => [
                    ['7087 < 7088', true],
                    ['7087 > 7088', false],
                    ['7087 = 7088', false],
                    ['7088 < 7087', false],
                ],
            ],
            [
                'name' => 'Q16. Which is the correct sign between "15 Ones + 9 Tens + 3 Hundreds" and "1593"?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '15 + 90 + 300 = 405, and 405 < 1593.',
                'options' => [
                    ['< (405 < 1593)', true],
                    ['= (1593 = 1593)', false],
                    ['> (405 > 1593)', false],
                    ['None of these', false],
                ],
            ],
            [
                'name' => 'Q17. Which mountain peak is the HIGHEST in the table on page 60?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'K2 is 8611 metres, which is higher than Kangchenjunga (8586 m) and all others in the table.',
                'options' => [
                    ['K2 (8611 m)', true],
                    ['Kangchenjunga (8586 m)', false],
                    ['Nanda Devi (7816 m)', false],
                    ['Chaukhamba I (7138 m)', false],
                ],
            ],
            [
                'name' => 'Q18. How many different 4-digit numbers can be made using the digits 2, 3, 4, 7 without repetition?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'As stated on page 61, there are 24 different 4-digit numbers possible.',
                'options' => [
                    ['24', true],
                    ['12', false],
                    ['16', false],
                    ['4', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 10 Hundreds equal 1 Thousand (1000). Reason (R): In the base-10 system, 10 units of any place value make 1 unit of the next higher place value.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R correctly explains A.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', true],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', false],
                ],
            ],
            [
                'name' => 'Q20. Assertion (A): There are 1000 numbers strictly between 7000 and 8000 (excluding 7000 and 8000). Reason (R): Excluding both endpoints 7000 and 8000 leaves 7001 to 7999, which is 999 numbers.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Assertion A is false (there are 999 numbers, not 1000), while Reason R is true.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', false],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', true],
                ],
            ],

            // Section B: VSA (Q21–Q25)
            [
                'name' => 'Q21. Write the numbers for: (a) 10+10+10+10+10, (b) Ten more than three hundred twelve.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 50, (b) 322.',
                'options' => [
                    ['(a) 50, (b) 322', true],
                    ['(a) 40, (b) 302', false],
                    ['(a) 50, (b) 312', false],
                    ['(a) 60, (b) 322', false],
                ],
            ],
            [
                'name' => 'Q22. Fill in the blanks to make 1000: (a) 900 + ___ = 1000, (b) 830 + ___ = 1000.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 100, (b) 170.',
                'options' => [
                    ['(a) 100, (b) 170', true],
                    ['(a) 100, (b) 270', false],
                    ['(a) 10, (b) 170', false],
                    ['(a) 200, (b) 70', false],
                ],
            ],
            [
                'name' => 'Q23. Write the number for: (a) 86 Tens, (b) 2 Hundreds, 13 Tens, and 7 Ones.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 860, (b) 200 + 130 + 7 = 337.',
                'options' => [
                    ['(a) 860, (b) 337', true],
                    ['(a) 86, (b) 2137', false],
                    ['(a) 860, (b) 237', false],
                    ['(a) 806, (b) 337', false],
                ],
            ],
            [
                'name' => 'Q24. Richa wrote "5 Thousand 6 Hundreds 0 Tens 3 Ones" as 563. State whether she is correct and write the right number.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'No, she is incorrect; the correct number is 5603.',
                'options' => [
                    ['No; 5603', true],
                    ['Yes; 563', false],
                    ['No; 5063', false],
                    ['No; 5630', false],
                ],
            ],
            [
                'name' => 'Q25. Compare using < or >: (a) 1009 ___ 9001, (b) 7087 ___ 7088.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 1009 < 9001, (b) 7087 < 7088.',
                'options' => [
                    ['(a) <, (b) <', true],
                    ['(a) >, (b) >', false],
                    ['(a) <, (b) >', false],
                    ['(a) >, (b) <', false],
                ],
            ],

            // Section C: SA (Q26–Q31)
            [
                'name' => 'Q26. Write the numbers in the sequences: (a) ___, ___, 4892, 4893; (b) ___, ___, 8002, 8003; (c) 338, 348, ___, ___.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 4890, 4891; (b) 8000, 8001; (c) 358, 368.',
                'options' => [
                    ['(a) 4890, 4891; (b) 8000, 8001; (c) 358, 368', true],
                    ['(a) 4894, 4895; (b) 8004, 8005; (c) 358, 368', false],
                    ['(a) 4880, 4881; (b) 7999, 8000; (c) 349, 350', false],
                    ['(a) 4890, 4891; (b) 8001, 8002; (c) 358, 458', false],
                ],
            ],
            [
                'name' => 'Q27. Use the place value slider rules (page 54) to find: (a) 2785 increased by 10, (b) 3369 decreased by 2, (c) 6487 increased by 20.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 2795, (b) 3367, (c) 6507.',
                'options' => [
                    ['(a) 2795, (b) 3367, (c) 6507', true],
                    ['(a) 2786, (b) 3349, (c) 6489', false],
                    ['(a) 2885, (b) 3367, (c) 6687', false],
                    ['(a) 2795, (b) 3371, (c) 6467', false],
                ],
            ],
            [
                'name' => 'Q28. Identify the number, expanded form, and number name for: (a) 1 Token of 1000 + 1 Token of 100; (b) 3 Tokens of 1000 + 1 Token of 10 + 9 Tokens of 1.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 1100 = 1000 + 100 (One thousand one hundred); (b) 3019 = 3000 + 0 + 10 + 9 (Three thousand nineteen).',
                'options' => [
                    ['(a) 1100, 1000+100, One thousand one hundred; (b) 3019, 3000+0+10+9, Three thousand nineteen', true],
                    ['(a) 1010, 1000+10; (b) 3109, 3000+100+9', false],
                    ['(a) 1100; (b) 3190, Three thousand one hundred ninety', false],
                    ['(a) 1001; (b) 3019, Three hundred nineteen', false],
                ],
            ],
            [
                'name' => 'Q29. Circle the bigger number in each pair (2A, page 57): (a) 30 or 300, (b) 6000 or 600, (c) 6000 or 3000.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 300, (b) 6000, (c) 6000.',
                'options' => [
                    ['(a) 300, (b) 6000, (c) 6000', true],
                    ['(a) 30, (b) 600, (c) 3000', false],
                    ['(a) 300, (b) 600, (c) 6000', false],
                    ['(a) 30, (b) 6000, (c) 3000', false],
                ],
            ],
            [
                'name' => 'Q30. Compare using <, =, or >: (a) 2 Tens + 4 Thousands + 3 Hundreds ___ 4320; (b) 15 Ones + 9 Tens + 3 Hundreds ___ 1593; (c) 5000 + 300 + 4 ___ 5340.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 4320 = 4320; (b) 405 < 1593; (c) 5304 < 5340.',
                'options' => [
                    ['(a) =, (b) <, (c) <', true],
                    ['(a) >, (b) >, (c) =', false],
                    ['(a) =, (b) >, (c) >', false],
                    ['(a) <, (b) <, (c) =', false],
                ],
            ],
            [
                'name' => 'Q31. Make 6 different 3-digit numbers using digits 3, 5, 0, 8 (repetition allowed) such that all are LESS than 550.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Any 6 valid 3-digit numbers < 550 using 3, 5, 0, 8, e.g. 300, 305, 350, 380, 503, 530.',
                'options' => [
                    ['300, 305, 350, 380, 503, 530', true],
                    ['558, 580, 800, 803, 835, 850', false],
                    ['035, 053, 083, 583, 805, 853', false],
                    ['35, 50, 80, 30, 53, 83', false],
                ],
            ],

            // Section D: LA (Q32–Q35)
            [
                'name' => 'Q32. Group and regroup the following into Hundreds, Tens, and Ones (page 57): (a) 6 Tens and 22 Ones, (b) 4 Tens and 12 Ones, (c) 3 Hundreds, 14 Tens, and 8 Ones, (d) 12 Hundreds, 18 Tens, and 2 Ones, (e) 1 Thousand, 5 Hundreds, 10 Tens, and 17 Ones.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 82, (b) 52, (c) 448, (d) 1382, (e) 1617.',
                'options' => [
                    ['(a) 82, (b) 52, (c) 448, (d) 1382, (e) 1617', true],
                    ['(a) 622, (b) 412, (c) 3148, (d) 12182, (e) 151017', false],
                    ['(a) 82, (b) 52, (c) 438, (d) 1382, (e) 1517', false],
                    ['(a) 72, (b) 52, (c) 448, (d) 1282, (e) 1607', false],
                ],
            ],
            [
                'name' => 'Q33. Find all 6 parts of the "Find Me!" grid clues (page 56): (1) A 4-digit number with all digits the same, (2) Smallest 4-digit number in the grid, (3) Largest 4-digit number in the grid, (4) A number between 5000 and 5200, (5) A number between 5600 and 6300.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'From the grid (rows/cols): (1) 2222 (row 4, cols 5–8) or 1111 (cols 6–8); (2) 1011 (row 5, cols 4–7) or 1012 (col 3/5); (3) 9483 (row 7, cols 1–4); (4) 5010 (row 5, cols 2–5); (5) 5720 (row 2, cols 1–4).',
                'options' => [
                    ['All digits same: 2222; Smallest: 1011 (or 1012); Largest: 9483; 5000–5200: 5010; 5600–6300: 5720', true],
                    ['All digits same: 9999; Largest: 5720; Smallest: 3782', false],
                    ['5000–5200: 5720; 5600–6300: 5010', false],
                    ['No 4-digit numbers exist in the grid', false],
                ],
            ],
            [
                'name' => 'Q34. Classify these everyday situations by the most suitable number range (page 44): (a) Number of teachers in your school, (b) Number of pages in your math textbook, (c) Number of books in your library, (d) Number of ants in an anthill, (e) Number of tables in your classroom.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Teachers: 10 to 50; (b) Pages in math textbook: 100 to 200; (c) Books in library: 500 to 1000 (or More than 1000); (d) Ants in an anthill: More than 1000; (e) Tables in classroom: 10 to 50.',
                'options' => [
                    ['(a) 10 to 50, (b) 100 to 200, (c) 500 to 1000 / More than 1000, (d) More than 1000, (e) 10 to 50', true],
                    ['(a) More than 1000, (b) 2 to 5, (c) Only 1, (d) 10 to 50, (e) 500 to 1000', false],
                    ['All five situations are Only 1', false],
                    ['(d) Ants in an anthill is 2 to 5', false],
                ],
            ],
            [
                'name' => 'Q35. Complete all 7 addition facts leading to 1000 on the orange wheel (page 47): 670 + ___, 830 + ___, 500 + ___, 980 + ___, 775 + ___, 895 + ___, 497 + ___.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '330, 170, 500, 20, 225, 105, 503.',
                'options' => [
                    ['330, 170, 500, 20, 225, 105, 503', true],
                    ['330, 270, 500, 20, 225, 115, 503', false],
                    ['430, 170, 400, 120, 325, 105, 403', false],
                    ['330, 170, 500, 20, 235, 105, 513', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Mountain Heights): Look at the mountain heights (page 60): K2 (8611 m), Kangchenjunga (8586 m), Nanda Devi (7816 m), Chaukhamba I (7138 m). Answer: (i) Which mountain is higher: K2 or Kangchenjunga? (ii) By how many metres is K2 higher than Kangchenjunga? (iii) Which of the four is the lowest?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) K2. (ii) 8611 − 8586 = 25 m. (iii) Chaukhamba I (7138 m).',
                'options' => [
                    ['(i) K2, (ii) 25 m, (iii) Chaukhamba I', true],
                    ['(i) Kangchenjunga, (ii) 35 m, (iii) Nanda Devi', false],
                    ['(i) K2, (ii) 125 m, (iii) Nanda Devi', false],
                    ['(i) K2, (ii) 25 m, (iii) Kangchenjunga', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (India Facts — 1000s Around Us): From page 45: India has 788 districts, over 7500 km of coastline, history over 5000 years, and more than 1000 festivals. Karnataka\'s Thousand Pillars Temple (Saavira Kambada Basadi) was built in the 1500s. Answer: (i) Write 7500 in words. (ii) Which is greater: 5000 or 7500? (iii) How many districts does India have?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Seven thousand five hundred. (ii) 7500. (iii) 788 districts.',
                'options' => [
                    ['(i) Seven thousand five hundred, (ii) 7500, (iii) 788', true],
                    ['(i) Seventy-five hundred only, (ii) 5000, (iii) 1500', false],
                    ['(i) Seven hundred fifty, (ii) 7500, (iii) 1000', false],
                    ['(i) Seven thousand five, (ii) 5000, (iii) 788', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Tokens & Place Value): A teacher gives tokens of 1000, 100, 10, and 1. Students pick: 10 tokens of 100 and 1 token of 1 (page 51). Answer: (i) What single token can replace 10 tokens of 100? (ii) What is the total number formed? (iii) Write this number in words.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) One 1000 token. (ii) 1001. (iii) One thousand one.',
                'options' => [
                    ['(i) One 1000 token, (ii) 1001, (iii) One thousand one', true],
                    ['(i) One 100 token, (ii) 110, (iii) One hundred ten', false],
                    ['(i) One 1000 token, (ii) 1010, (iii) One thousand ten', false],
                    ['(i) Ten 10 tokens, (ii) 1001, (iii) One thousand one hundred', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Thousands Around Us, Board Set-2', $questions);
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
