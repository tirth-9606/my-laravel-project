<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class JobApplicationFactory extends Factory
{
    public function definition(): array
    {
        $positions = ['Web Developer', 'Software Developer', 'Frontend Developer', 'Backend Developer', 'Full Stack Developer', 'UI / UX Designer', 'Data Analyst'];
        $qualifications = ['bca', 'mca', 'btech', 'bsc', 'diploma'];
        $skillsPool = ['HTML, CSS, JavaScript', 'PHP, Laravel, SQL', 'Java, Python, SQL', 'HTML, Angular, JavaScript'];

        return [
            'full_name' => fake()->name(),
            'dob' => fake()->date('Y-m-d', '2004-01-01'),
            'gender' => fake()->randomElement(['male', 'female']),
            'email' => fake()->unique()->safeEmail(),
            'mobile' => '9' . fake()->numerify('#########'),
            'city' => fake()->randomElement(['Ahmedabad', 'Gandhinagar', 'Surat', 'Vadodara', 'Rajkot']),
            'address' => fake()->address(),
            'qualification' => fake()->randomElement($qualifications),
            'passing_year' => fake()->numberBetween(2022, 2026),
            'college' => 'Government MCA College, Maninagar',
            'percentage' => fake()->randomFloat(2, 60, 95),
            'position' => fake()->randomElement($positions),
            'experience' => fake()->randomFloat(1, 0, 5),
            'expected_salary' => fake()->numberBetween(300000, 1200000),
            'skills' => fake()->randomElement($skillsPool),
            'cover_letter' => fake()->paragraph(3),
            'resume_path' => 'uploads/resumes/sample_resume.pdf',
            'status' => fake()->randomElement(['Submitted', 'Shortlisted', 'Under Review']),
        ];
    }
}