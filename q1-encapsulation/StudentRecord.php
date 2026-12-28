<?php
declare(strict_types=1);

// Name: Elsie Awotwe
// Student ID: 22483177
// Question 1: Encapsulation - StudentRecord class

class StudentRecord
{
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        if (strlen($studentId) !== 8 || !ctype_digit($studentId)) {
            throw new InvalidArgumentException('The student ID must have exactly 8 digits.');
        }
        $this->setName($name);
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $cleanName = trim($name);
        if ($cleanName === '') {
            throw new InvalidArgumentException('The name must not be empty.');
        }
        $this->name = $cleanName;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        $validCode = preg_match('/^[A-Z]{4} \d{3}\z/', $courseCode) === 1;
        $validScore = $score >= 0 && $score <= 100;
        $alreadyAdded = array_key_exists($courseCode, $this->scores);

        if (!$validCode || !$validScore || $alreadyAdded) {
            return false;
        }

        $this->scores[$courseCode] = $score;
        return true;
    }

    public function getScore(string $courseCode): ?float
    {
        return $this->scores[$courseCode] ?? null;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        if ($this->scores === []) {
            return 0.0;
        }
        $total = array_sum($this->scores);
        return round($total / count($this->scores), 2);
    }

    public function getGrade(string $courseCode): string
    {
        $score = $this->getScore($courseCode);
        if ($score === null) {
            return 'N/A';
        }

        return match (true) {
            $score >= 80 => 'A',
            $score >= 75 => 'B+',
            $score >= 70 => 'B',
            $score >= 65 => 'C+',
            $score >= 60 => 'C',
            $score >= 55 => 'D+',
            $score >= 50 => 'D',
            $score >= 45 => 'E',
            default => 'F',
        };
    }
}
