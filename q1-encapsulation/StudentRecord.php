<?php
// Name: Pinto Clifford Tetteh
// ID: 22439653
// Question: 1

class StudentRecord {
    private array $scores = [];

    public function __construct(public readonly string $studentId, private string $name) {
        if (strlen($studentId) != 8 || !ctype_digit($studentId)) {
            throw new InvalidArgumentException("Student ID must be exactly 8 digits");
        }
    }

    public function setName(string $name) {
        $name = trim($name);
        if ($name == "") {
            throw new InvalidArgumentException("Name cannot be empty");
        }
        $this->name = $name;
    }

    public function getName() {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool {
        if (strlen($courseCode) != 8) {
            return false;
        }
        if (!ctype_upper(substr($courseCode, 0, 4))) {
            return false;
        }
        if ($courseCode[4] != " ") {
            return false;
        }
        if (!ctype_digit(substr($courseCode, 5, 3))) {
            return false;
        }
        if ($score < 0 || $score > 100) {
            return false;
        }
        if (isset($this->scores[$courseCode])) {
            return false;
        }
        $this->scores[$courseCode] = $score;
        return true;
    }

    public function getScore(string $courseCode) {
        if (!isset($this->scores[$courseCode])) {
            return null;
        }
        return $this->scores[$courseCode];
    }

    public function getCourseCount() {
        return count($this->scores);
    }

    public function getAverage() {
        if (count($this->scores) == 0) {
            return 0;
        }
        $total = 0;
        foreach ($this->scores as $score) {
            $total = $total + $score;
        }
        return round($total / count($this->scores), 2);
    }

    public function getGrade(string $courseCode): string {
        if (!isset($this->scores[$courseCode])) {
            return "N/A";
        }
        $score = $this->scores[$courseCode];
        return match (true) {
            $score >= 80 => "A",
            $score >= 75 => "B+",
            $score >= 70 => "B",
            $score >= 65 => "C+",
            $score >= 60 => "C",
            $score >= 55 => "D+",
            $score >= 50 => "D",
            $score >= 45 => "E",
            default => "F",
        };
    }
}