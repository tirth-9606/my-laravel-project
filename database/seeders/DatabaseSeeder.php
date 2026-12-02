<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\CompanyPosition;
use App\Models\JobApplication;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $companiesData = [
            ['name' => 'Tata Consultancy Services (TCS)', 'location' => 'Mumbai / Gandhinagar', 'industry' => 'IT Services & Consulting', 'hr_user' => 'hr_tcs', 'hr_name' => 'HR Manager - TCS'],
            ['name' => 'Infosys Limited', 'location' => 'Bengaluru / Ahmedabad', 'industry' => 'Enterprise Software & AI', 'hr_user' => 'hr_infosys', 'hr_name' => 'HR Manager - Infosys'],
            ['name' => 'Wipro Limited', 'location' => 'Bengaluru / Vadodara', 'industry' => 'Cloud & Digital Engineering', 'hr_user' => 'hr_wipro', 'hr_name' => 'HR Manager - Wipro'],
            ['name' => 'HCL Technologies (HCLTech)', 'location' => 'Noida / Chennai', 'industry' => 'Engineering & R&D Services', 'hr_user' => 'hr_hcl', 'hr_name' => 'HR Manager - HCLTech'],
            ['name' => 'Tech Mahindra', 'location' => 'Pune / Surat', 'industry' => 'Telecom & Digital Transformation', 'hr_user' => 'hr_techm', 'hr_name' => 'HR Manager - Tech Mahindra'],
            ['name' => 'LTIMindtree', 'location' => 'Mumbai / Pune', 'industry' => 'Cloud & Data Analytics', 'hr_user' => 'hr_lti', 'hr_name' => 'HR Manager - LTIMindtree'],
            ['name' => 'Cognizant Technology Solutions', 'location' => 'Chennai / Pune', 'industry' => 'Digital Business & IT', 'hr_user' => 'hr_cognizant', 'hr_name' => 'HR Manager - Cognizant'],
            ['name' => 'Accenture India', 'location' => 'Mumbai / Bengaluru', 'industry' => 'Strategy & Cloud Consulting', 'hr_user' => 'hr_accenture', 'hr_name' => 'HR Manager - Accenture'],
            ['name' => 'Capgemini India', 'location' => 'Mumbai / Hyderabad', 'industry' => 'Application & Cloud Services', 'hr_user' => 'hr_capgemini', 'hr_name' => 'HR Manager - Capgemini'],
            ['name' => 'IBM India', 'location' => 'Bengaluru / Delhi NCR', 'industry' => 'Hybrid Cloud & AI Solutions', 'hr_user' => 'hr_ibm', 'hr_name' => 'HR Manager - IBM India'],
        ];

        $positionsList = [
            ['title' => 'Full Stack Developer', 'skills' => 'HTML, CSS, JavaScript, Angular, PHP, Laravel, MySQL', 'salary' => 650000, 'vacancies' => 8],
            ['title' => 'Software Developer', 'skills' => 'Java, Python, Data Structures, OOP, SQL, Git', 'salary' => 600000, 'vacancies' => 12],
            ['title' => 'Frontend Developer', 'skills' => 'HTML5, CSS3, JavaScript, Angular, TypeScript, Bootstrap', 'salary' => 500000, 'vacancies' => 5],
            ['title' => 'Backend Developer', 'skills' => 'PHP, Laravel, Node.js, REST API, MySQL, Redis', 'salary' => 580000, 'vacancies' => 6],
            ['title' => 'Java Developer', 'skills' => 'Core Java, Spring Boot, Hibernate, Microservices, MySQL', 'salary' => 620000, 'vacancies' => 10],
            ['title' => 'Python Developer', 'skills' => 'Python, Django, Flask, FastAPI, PostgreSQL, Pandas', 'salary' => 600000, 'vacancies' => 7],
            ['title' => 'QA / Automation Engineer (SDET)', 'skills' => 'Manual Testing, Selenium, Playwright, Java, JavaScript, Postman', 'salary' => 550000, 'vacancies' => 9],
            ['title' => 'DevOps & Cloud Engineer', 'skills' => 'Linux, Docker, Kubernetes, AWS, CI/CD, GitHub Actions', 'salary' => 750000, 'vacancies' => 4],
            ['title' => 'Data Analyst', 'skills' => 'Python, R, SQL, Excel, Power BI, Statistics', 'salary' => 540000, 'vacancies' => 5],
            ['title' => 'UI / UX Designer', 'skills' => 'Figma, Adobe XD, Wireframing, HTML, CSS, Responsive Design', 'salary' => 480000, 'vacancies' => 3],
        ];

        $companies = [];
        foreach ($companiesData as $cIdx => $cData) {
            $company = Company::create([
                'name' => $cData['name'],
                'location' => $cData['location'],
                'industry' => $cData['industry'],
            ]);
            $companies[] = $company;

            User::create([
                'name' => $cData['hr_name'],
                'full_name' => $cData['hr_name'],
                'username' => $cData['hr_user'],
                'email' => $cData['hr_user'] . '@gmcaportal.com',
                'password' => Hash::make('password123'),
                'role' => 'hr_manager',
                'company_id' => $company->id,
            ]);

            foreach ($positionsList as $pos) {
                CompanyPosition::create([
                    'company_id' => $company->id,
                    'title' => $pos['title'],
                    'vacancies' => $pos['vacancies'] + ($cIdx % 4),
                    'required_skills' => $pos['skills'],
                ]);
            }
        }

        $studentsProfiles = [
            [
                'name' => 'Abhay Kanani',
                'full_name' => 'Abhay D Kanani',
                'username' => 'abhay_111',
                'email' => 'abhaykanani07@gmail.com',
                'dob' => '2005-05-14',
                'mobile' => '7211173956',
                'city' => 'Ahmedabad',
                'address' => 'B.K. Zalavadiya Boys Hostel, Ahmedabad, Gujarat',
                'college' => 'Kamani Science College, Amreli / GMCA Maninagar',
                'percentage' => 66.40,
                'resume' => 'uploads/resumes/abhay_resume.pdf',
            ],
            [
                'name' => 'Tirth Patel',
                'full_name' => 'Patel Tirthkumar Hiteshbhai',
                'username' => 'tirth_111',
                'email' => 'tirthpatel635297@gmail.com',
                'dob' => '2006-06-09',
                'mobile' => '6352978272',
                'city' => 'Ahmedabad',
                'address' => 'Samaras Boys Hostel, Near Gujarat University, Ahmedabad',
                'college' => 'N. V. Patel Science College, Anand / GMCA Maninagar',
                'percentage' => 82.00,
                'resume' => 'uploads/resumes/tirth_resume.pdf',
            ],
            [
                'name' => 'Vishvjitsinh Gohil',
                'full_name' => 'Vishvjitsinh Gohil',
                'username' => 'vishvjitsinh_111',
                'email' => 'gohilvishvjitsinh02@gmail.com',
                'dob' => '2005-08-22',
                'mobile' => '9023939835',
                'city' => 'Bhavnagar',
                'address' => 'At: Rupavati, Ta: Gariyadhar, Dist: Bhavnagar - 364505',
                'college' => 'V.S. Lakhani College of Computer Science / GMCA Maninagar',
                'percentage' => 72.50,
                'resume' => 'uploads/resumes/vishvjitsinh_resume.pdf',
            ],
        ];

        $statuses = ['Submitted', 'Under Review', 'Shortlisted for Interview', 'Selected', 'Rejected'];

        foreach ($studentsProfiles as $profile) {
            $user = User::create([
                'name' => $profile['name'],
                'full_name' => $profile['full_name'],
                'username' => $profile['username'],
                'email' => $profile['email'],
                'password' => Hash::make('password123'),
                'role' => 'applicant',
            ]);

            foreach ($companies as $cIdx => $company) {
                foreach ($positionsList as $pIdx => $pos) {
                    JobApplication::create([
                        'user_id' => $user->id,
                        'company_id' => $company->id,
                        'full_name' => $profile['full_name'],
                        'dob' => $profile['dob'],
                        'gender' => 'male',
                        'email' => $profile['email'],
                        'mobile' => $profile['mobile'],
                        'city' => $profile['city'],
                        'address' => $profile['address'],
                        'qualification' => 'mca',
                        'passing_year' => 2026,
                        'college' => $profile['college'],
                        'percentage' => $profile['percentage'],
                        'position' => $pos['title'],
                        'experience' => 1.0,
                        'expected_salary' => $pos['salary'],
                        'skills' => $pos['skills'],
                        'cover_letter' => "I am {$profile['full_name']}, currently pursuing MCA at Government MCA College, Maninagar. I am applying for the {$pos['title']} position at {$company->name} with strong hands-on skills in {$pos['skills']}.",
                        'resume_path' => $profile['resume'],
                        'status' => $statuses[($cIdx + $pIdx) % count($statuses)],
                    ]);
                }
            }
        }
    }
}