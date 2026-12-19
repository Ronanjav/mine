<?php

namespace App\Enums;

class StudentEnums
{
    public static function getGenderOptions(): array
    {
        return [
            'Male' => 'Male',
            'Female' => 'Female',
            'Other' => 'Other',
        ];
    }

    public static function getYearLevelOptions(): array
    {
        return [
            '1st Year' => '1st Year',
            '2nd Year' => '2nd Year',
            '3rd Year' => '3rd Year',
            '4th Year' => '4th Year',
        ];
    }

    public static function getCourseOptions(): array
    {
        return [
            'BS Computer Science' => 'BS Computer Science',
            'BS Information Technology' => 'BS Information Technology',
            'BS Information Systems' => 'BS Information Systems',
            'BS Software Engineering' => 'BS Software Engineering',
        ];
    }

    public static function getSubjectOptions(): array
    {
        return [
            'Mathematics' => 'Mathematics',
            'Science' => 'Science',
            'English' => 'English',
            'History' => 'History',
            'Computer Science' => 'Computer Science',
            'Information Technology' => 'Information Technology',
            'Information Systems' => 'Information Systems',
        ];
    }
}
