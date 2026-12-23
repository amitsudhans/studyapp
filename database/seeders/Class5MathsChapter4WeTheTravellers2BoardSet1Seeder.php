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

class Class5MathsChapter4WeTheTravellers2BoardSet1Seeder extends Seeder
{
    public function run(): void
    {
        $admin = User::whereHas('profile', fn ($q) => $q->where('type', 3))->first()
            ?? User::find(2);
        $syllabus = Syllabus::firstOrCreate(['name' => 'CBSE/NCERT']);
        $standard = Standard::firstOrCreate(
            ['name' => 'Class 5', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Chapter 4: We the Travellers — II', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
            ['syllabus_id' => $syllabus->id]
        );

        $secA = 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)';
        $secB = 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)';
        $secC = 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)';
        $secD = 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)';
        $secE = 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)';

        $questions = [
            // Section A: 18 MCQs + 2 Assertion–Reason (1 mark each)
            [
                'name' => '[Board S1] Q1. Group 1 has (1, 2, 7, 9) with sum 19, and Group 2 has (3, 4, 5, 9) with sum 21. Which single swap makes both sums equal to 20?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Swap 2 and 5', false],
                    ['Swap 2 and 3', true],
                    ['Swap 7 and 9', false],
                    ['Swap 1 and 9', false],
                ],
                'solution' => "Step 1: Swapping 2 (Group 1) with 3 (Group 2) adds 1 to Group 1 (20) and subtracts 1 from Group 2 (20).\nAnswer: Swap 2 and 3",
            ],
            [
                'name' => '[Board S1] Q2. A lorry has 28 litres of fuel and 75 litres more is filled. What is the total fuel in the lorry?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['93 litres', false],
                    ['103 litres', true],
                    ['113 litres', false],
                    ['105 litres', false],
                ],
                'solution' => "Step 1: 28 + 75 = 103 litres.\nAnswer: 103 litres",
            ],
            [
                'name' => '[Board S1] Q3. What is the sum of 46 + 99?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['135', false],
                    ['145', true],
                    ['146', false],
                    ['155', false],
                ],
                'solution' => "Step 1: 46 + 100 − 1 = 145.\nAnswer: 145",
            ],
            [
                'name' => '[Board S1] Q4. If 46 + 21 = 67, then 67 − 21 equals:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['21', false],
                    ['46', true],
                    ['67', false],
                    ['88', false],
                ],
                'solution' => "Step 1: Subtraction is the inverse of addition: 67 − 21 = 46.\nAnswer: 46",
            ],
            [
                'name' => '[Board S1] Q5. A minibus has 18 litres of fuel left. After refuelling, the meter shows 65 litres. How much fuel was filled?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['43 litres', false],
                    ['47 litres', true],
                    ['57 litres', false],
                    ['83 litres', false],
                ],
                'solution' => "Step 1: 65 − 18 = 47 litres.\nAnswer: 47 litres",
            ],
            [
                'name' => '[Board S1] Q6. What is the difference between 82 and 37?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['35', false],
                    ['45', true],
                    ['55', false],
                    ['49', false],
                ],
                'solution' => "Step 1: 82 − 37 = 45.\nAnswer: 45",
            ],
            [
                'name' => '[Board S1] Q7. The sum of any 2 consecutive counting numbers (like 1+2, 2+3, 3+4) is always:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Even', false],
                    ['Odd', true],
                    ['A multiple of 4', false],
                    ['Zero', false],
                ],
                'solution' => "Step 1: One is even and the other is odd; Even + Odd = Odd.\nAnswer: Odd",
            ],
            [
                'name' => '[Board S1] Q8. What is the sum of 48 + 49 + 50 + 51 + 52 using the consecutive-numbers pattern?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['200', false],
                    ['250', true],
                    ['255', false],
                    ['300', false],
                ],
                'solution' => "Step 1: 5 × middle number 50 = 250.\nAnswer: 250",
            ],
            [
                'name' => '[Board S1] Q9. In 2019, one place on India’s North–South Corridor was 1,855 km from Srinagar and 1,862 km from Kanniyakumari. What was the total length of the corridor?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3,617 km', false],
                    ['3,717 km', true],
                    ['3,817 km', false],
                    ['2,717 km', false],
                ],
                'solution' => "Step 1: 1,855 + 1,862 = 3,717 km.\nAnswer: 3,717 km",
            ],
            [
                'name' => '[Board S1] Q10. The place where people board ships is called a:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Bus station', false],
                    ['Railway station', false],
                    ['Port', true],
                    ['Airport', false],
                ],
                'solution' => "Step 1: Ships dock at a port.\nAnswer: Port",
            ],
            [
                'name' => '[Board S1] Q11. A ship travelling 2,700 km from Mumbai Port to Chennai Port reaches Cochin Port after 1,083 km. How much distance remains?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1,517 km', false],
                    ['1,617 km', true],
                    ['1,627 km', false],
                    ['1,717 km', false],
                ],
                'solution' => "Step 1: 2,700 − 1,083 = 1,617 km.\nAnswer: 1,617 km",
            ],
            [
                'name' => '[Board S1] Q12. Find the missing number: 877 + ___ = 1,000.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['113', false],
                    ['123', true],
                    ['133', false],
                    ['223', false],
                ],
                'solution' => "Step 1: 1,000 − 877 = 123.\nAnswer: 123",
            ],
            [
                'name' => '[Board S1] Q13. Quickly find: 763 − 99.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['664', true],
                    ['663', false],
                    ['674', false],
                    ['654', false],
                ],
                'solution' => "Step 1: 763 − 100 + 1 = 664.\nAnswer: 664",
            ],
            [
                'name' => '[Board S1] Q14. Which of the following is a palindrome number?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['123', false],
                    ['8,558', true],
                    ['456', false],
                    ['1,023', false],
                ],
                'solution' => "Step 1: 8,558 reads the same forwards and backwards.\nAnswer: 8,558",
            ],
            [
                'name' => '[Board S1] Q15. Which of these numbers is EVEN?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['297', false],
                    ['199', false],
                    ['724', true],
                    ['6,893', false],
                ],
                'solution' => "Step 1: 724 ends in 4, so it is even.\nAnswer: 724",
            ],
            [
                'name' => '[Board S1] Q16. Raghu presses his grandfather’s torch switch: 1st press = ON, 2nd = OFF, 3rd = ON, and so on. What is the state after the 23rd press?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['ON', true],
                    ['OFF', false],
                    ['Broken', false],
                    ['Cannot be determined', false],
                ],
                'solution' => "Step 1: Odd presses turn ON; even presses turn OFF. 23 is odd → ON.\nAnswer: ON",
            ],
            [
                'name' => '[Board S1] Q17. Which is the highest mountain peak climbed by Priyanka Mohite in the table on page 55?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Mount Kanchenjunga (8,586 m)', false],
                    ['Mount Everest (8,848 m)', true],
                    ['Mount Lhotse (8,516 m)', false],
                    ['Mount Makalu (8,485 m)', false],
                ],
                'solution' => "Step 1: Mount Everest at 8,848 m is the highest.\nAnswer: Mount Everest (8,848 m)",
            ],
            [
                'name' => '[Board S1] Q18. Virat Kohli scored 27,599 runs, which is 6,758 runs less than Sachin Tendulkar. How many runs has Sachin Tendulkar scored?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['20,841', false],
                    ['34,357', true],
                    ['33,357', false],
                    ['34,257', false],
                ],
                'solution' => "Step 1: 27,599 + 6,758 = 34,357 runs.\nAnswer: 34,357",
            ],
            [
                'name' => '[Board S1] Q19. Assertion (A): The sum of two odd numbers is always an even number.\nReason (R): In a paired arrangement, each odd number has 1 unpaired dot, and combining two odd numbers pairs those two leftover dots together.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Two leftover dots form a new pair, leaving zero unpaired dots (even).\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => '[Board S1] Q20. Assertion (A): 180 + 820 = 1,000.\nReason (R): Adding 180 and 820 gives 10 hundreds, which equals 1,000.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 180 + 820 = 1,000.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S1] Q21. Find the sums: (a) 49 + 89; and (b) 76 + 28.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 138; (b) 104', true],
                    ['(a) 128; (b) 94', false],
                    ['(a) 138; (b) 114', false],
                    ['(a) 148; (b) 104', false],
                ],
                'solution' => "Step 1: 49 + 89 = 138; 76 + 28 = 104.\nAnswer: (a) 138; (b) 104",
            ],
            [
                'name' => '[Board S1] Q22. Fill in the blanks using the addition–subtraction relationship: If 198 − 98 = 100, then 100 + ___ = 198 and 198 − ___ = 98.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['98 and 100', true],
                    ['100 and 98', false],
                    ['198 and 100', false],
                    ['98 and 198', false],
                ],
                'solution' => "Step 1: 100 + 98 = 198 and 198 − 100 = 98.\nAnswer: 98 and 100",
            ],
            [
                'name' => '[Board S1] Q23. Find the difference between two successive sums for: (a) 5 consecutive numbers; and (b) 6 consecutive numbers.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 5; (b) 6', true],
                    ['(a) 4; (b) 5', false],
                    ['(a) 10; (b) 12', false],
                    ['(a) 2; (b) 3', false],
                ],
                'solution' => "Step 1: Moving one step forward increases each of the k consecutive numbers by 1, so the sum increases by k.\nAnswer: (a) 5; (b) 6",
            ],
            [
                'name' => '[Board S1] Q24. Subtract: (a) 5,423 − 423; and (b) 77,777 − 777.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 5,000; (b) 77,000', true],
                    ['(a) 5,400; (b) 77,700', false],
                    ['(a) 4,000; (b) 70,000', false],
                    ['(a) 5,000; (b) 70,000', false],
                ],
                'solution' => "Step 1: 5,423 − 423 = 5,000; 77,777 − 777 = 77,000.\nAnswer: (a) 5,000; (b) 77,000",
            ],
            [
                'name' => '[Board S1] Q25. A factory produces 54,000 nuts and bolts in a day. An order is placed for 85,300 nuts and bolts. How many more must it produce?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['31,300', true],
                    ['31,000', false],
                    ['30,300', false],
                    ['21,300', false],
                ],
                'solution' => "Step 1: 85,300 − 54,000 = 31,300.\nAnswer: 31,300",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S1] Q26. Mahesh drives from Srinagar to Kanniyakumari. He spends ₹21,880 on fuel and toll tax, and ₹38,900 on other expenses. How much did he spend in total?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['₹60,780', true],
                    ['₹59,780', false],
                    ['₹60,680', false],
                    ['₹61,780', false],
                ],
                'solution' => "Step 1: 21,880 + 38,900 = ₹60,780.\nAnswer: ₹60,780",
            ],
            [
                'name' => '[Board S1] Q27. The longest road route (Talon to Sagres) is 15,150 km and Africa’s longest highway (Cairo to Cape Town) is 10,228 km. How much longer is the Talon–Sagres route?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['4,922 km', true],
                    ['4,822 km', false],
                    ['5,922 km', false],
                    ['4,932 km', false],
                ],
                'solution' => "Step 1: 15,150 − 10,228 = 4,922 km.\nAnswer: 4,922 km",
            ],
            [
                'name' => '[Board S1] Q28. Use Piku’s method (page 52) to fill the blanks: (a) 59 + ___ = 100; (b) 4,103 + ___ = 10,000; (c) 5,555 + ___ = 10,000.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 41; (b) 5,897; (c) 4,445', true],
                    ['(a) 41; (b) 5,896; (c) 4,444', false],
                    ['(a) 51; (b) 5,997; (c) 4,555', false],
                    ['(a) 41; (b) 6,897; (c) 4,445', false],
                ],
                'solution' => "Step 1: Make 99/9,999 then add 1: 59+40+1=100; 4103+5896+1=10000; 5555+4444+1=10000.\nAnswer: (a) 41; (b) 5,897; (c) 4,445",
            ],
            [
                'name' => '[Board S1] Q29. List ALL palindrome numbers between 100 and 200.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['101, 111, 121, 131, 141, 151, 161, 171, 181, 191 (10 numbers)', true],
                    ['111, 121, 131, 141, 151 (5 numbers)', false],
                    ['101, 121, 141, 161, 181 (5 numbers)', false],
                    ['101, 111, 122, 133, 144, 155', false],
                ],
                'solution' => "Step 1: 3-digit palindromes starting with 1 have form 1d1 for d = 0..9.\nAnswer: 101, 111, 121, 131, 141, 151, 161, 171, 181, 191 (10 numbers)",
            ],
            [
                'name' => '[Board S1] Q30. A truck can carry 8,250 kg. A factory loads 3,675 kg of cement and 2,850 kg of steel. Find: (a) total weight loaded; and (b) remaining capacity.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 6,525 kg; (b) 1,725 kg', true],
                    ['(a) 6,425 kg; (b) 1,825 kg', false],
                    ['(a) 6,525 kg; (b) 2,725 kg', false],
                    ['(a) 5,525 kg; (b) 2,725 kg', false],
                ],
                'solution' => "Step 1: 3,675 + 2,850 = 6,525 kg.\nStep 2: 8,250 − 6,525 = 1,725 kg.\nAnswer: (a) 6,525 kg; (b) 1,725 kg",
            ],
            [
                'name' => '[Board S1] Q31. Find the missing numbers so Namita gets 9 or 99: (a) 32 − ___ = 9; (b) 56 − ___ = 9; (c) 877 − ___ = 99.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 23; (b) 47; (c) 778', true],
                    ['(a) 22; (b) 46; (c) 777', false],
                    ['(a) 23; (b) 47; (c) 779', false],
                    ['(a) 21; (b) 45; (c) 776', false],
                ],
                'solution' => "Step 1: 32 − 9 = 23; 56 − 9 = 47; 877 − 99 = 778.\nAnswer: (a) 23; (b) 47; (c) 778",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S1] Q32. Mary starts a train journey from Kolkata with ₹12,540. She spends ₹3,275 on food/expenses to Varanasi, receives a ₹4,900 gift from her uncle, spends ₹2,645 on a train ticket to Delhi, and ₹1,275 on souvenirs in Delhi. How much money is she left with?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['₹10,245', true],
                    ['₹9,245', false],
                    ['₹10,345', false],
                    ['₹11,245', false],
                ],
                'solution' => "Step 1: Total money = 12,540 + 4,900 = ₹17,440.\nStep 2: Total spent = 3,275 + 2,645 + 1,275 = ₹7,195.\nStep 3: Left = 17,440 − 7,195 = ₹10,245.\nAnswer: ₹10,245",
            ],
            [
                'name' => '[Board S1] Q33. A school council raised ₹70,500. They plan to buy Maths Lab games/models (₹39,785), library books (₹9,545), and sports equipment (₹19,548). Find the total cost, whether ₹70,500 is enough, and how much remains.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Total cost = ₹68,878; Yes, enough; ₹1,622 remains', true],
                    ['Total cost = ₹69,878; Yes, enough; ₹622 remains', false],
                    ['Total cost = ₹71,878; Not enough; ₹1,378 short', false],
                    ['Total cost = ₹68,878; Yes, enough; ₹2,622 remains', false],
                ],
                'solution' => "Step 1: 39,785 + 9,545 + 19,548 = ₹68,878.\nStep 2: 70,500 − 68,878 = ₹1,622 left.\nAnswer: Total cost = ₹68,878; Yes, enough; ₹1,622 remains",
            ],
            [
                'name' => '[Board S1] Q34. From Priyanka Mohite’s mountain climbing table (page 55): (a) find the difference between the highest peak (Everest 8,848 m) and lowest peak (Elbrus 5,642 m); (b) difference between Kanchenjunga (8,586 m) and Elbrus (5,642 m); and (c) her birth year if she was 20 in 2013.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 3,206 m; (b) 2,944 m; (c) 1993', true],
                    ['(a) 3,206 m; (b) 2,844 m; (c) 1992', false],
                    ['(a) 3,106 m; (b) 2,944 m; (c) 1993', false],
                    ['(a) 2,953 m; (b) 2,944 m; (c) 1994', false],
                ],
                'solution' => "Step 1: 8,848 − 5,642 = 3,206 m; 8,586 − 5,642 = 2,944 m; 2013 − 20 = 1993.\nAnswer: (a) 3,206 m; (b) 2,944 m; (c) 1993",
            ],
            [
                'name' => '[Board S1] Q35. Ambrish saved ₹92,375 over a year. He buys a cow for ₹26,000, a goat for ₹17,000, and a milking machine for ₹19,873. Find his total spending and how much money he has left.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Total spending = ₹62,873; Yes, he has ₹29,502 more than he needs', true],
                    ['Total spending = ₹63,873; He has ₹28,502 left', false],
                    ['Total spending = ₹62,873; He is short by ₹29,502', false],
                    ['Total spending = ₹61,873; He has ₹30,502 left', false],
                ],
                'solution' => "Step 1: 26,000 + 17,000 + 19,873 = ₹62,873.\nStep 2: 92,375 − 62,873 = ₹29,502.\nAnswer: Total spending = ₹62,873; Yes, he has ₹29,502 more than he needs",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S1] Q36. Case Study 1 — Math Metric Mela (Page 56):\nCertificates printed vs students attended:\n• Chittoor, A.P.: 18,225 printed, 18,104 attended\n• Jaunpur, U.P.: 19,043 printed, 19,265 attended\n• Raigad, Maharashtra: 20,863 printed, 19,974 attended\n(i) Which district fell short of certificates, and by how many?\n(ii) How many excess certificates were there in Chittoor and Raigad?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Jaunpur fell short by 222; (ii) Chittoor 121 excess, Raigad 889 excess', true],
                    ['(i) Chittoor fell short by 121; (ii) Jaunpur 222 excess', false],
                    ['(i) Jaunpur fell short by 212; (ii) Chittoor 111 excess, Raigad 889 excess', false],
                    ['(i) Raigad fell short by 889; (ii) Jaunpur 222 excess', false],
                ],
                'solution' => "Step 1: 19,265 − 19,043 = 222 short in Jaunpur.\nStep 2: 18,225 − 18,104 = 121 excess in Chittoor; 20,863 − 19,974 = 889 excess in Raigad.\nAnswer: (i) Jaunpur fell short by 222; (ii) Chittoor 121 excess, Raigad 889 excess",
            ],
            [
                'name' => "[Board S1] Q37. Case Study 2 — The Great Indian Road Trip (Page 48):\nNazrana and her friends drive across India: Delhi → Mumbai (1,600 km) → Goa (590 km) → Hyderabad (670 km) → Puri (1,055 km).\n(i) What is the distance from Mumbai to Hyderabad via Goa?\n(ii) What is the total distance travelled for the entire trip?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 1,260 km; (ii) 3,915 km', true],
                    ['(i) 1,160 km; (ii) 3,815 km', false],
                    ['(i) 1,260 km; (ii) 3,925 km', false],
                    ['(i) 2,190 km; (ii) 4,015 km', false],
                ],
                'solution' => "Step 1: 590 + 670 = 1,260 km.\nStep 2: 1,600 + 1,260 + 1,055 = 3,915 km.\nAnswer: (i) 1,260 km; (ii) 3,915 km",
            ],
            [
                'name' => "[Board S1] Q38. Case Study 3 — Jincy’s Piggy Bank (Page 54):\nJincy has 8 coins of ₹1, 9 coins of ₹2, and 5 coins of ₹5. She wants to pay exactly ₹38 for stickers.\n(i) What is the maximum value of all her ₹5 coins together?\n(ii) Give one valid combination of coins that adds up to ₹38.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) ₹25; (ii) Five ₹5 coins + six ₹2 coins + one ₹1 coin (= ₹38)', true],
                    ['(i) ₹30; (ii) Six ₹5 coins + four ₹2 coins', false],
                    ['(i) ₹25; (ii) Five ₹5 coins + seven ₹2 coins', false],
                    ['(i) ₹18; (ii) Four ₹5 coins + ten ₹2 coins', false],
                ],
                'solution' => "Step 1: 5 × ₹5 = ₹25.\nStep 2: 25 + 6×2 + 1 = 25 + 12 + 1 = ₹38.\nAnswer: (i) ₹25; (ii) Five ₹5 coins + six ₹2 coins + one ₹1 coin (= ₹38)",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'We the Travellers — II, Board Set-1',
            $questions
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
