<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    use HasFactory;

    protected $primaryKey = 'grade_id';
    
    protected $fillable = [
        'assessment_id',
        'student_id',
        'marks_obtained',
        'percentage',
        'letter_grade',
        'grade_points',
        'remarks',
        'status',
        'submitted_at',
        'graded_at',
        'graded_by'
    ];

    protected $casts = [
        'marks_obtained' => 'decimal:2',
        'percentage' => 'decimal:2',
        'grade_points' => 'decimal:2',
        'submitted_at' => 'datetime',
        'graded_at' => 'datetime',
    ];

    // Relationships
    public function assessment()
    {
        return $this->belongsTo(Assessment::class, 'assessment_id', 'assessment_id');
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id', 'student_id');
    }

    public function gradedBy()
    {
        return $this->belongsTo(User::class, 'graded_by', 'id');
    }

    // Scopes
    public function scopeGraded($query)
    {
        return $query->where('status', 'graded');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeByStudent($query, $studentId)
    {
        return $query->where('student_id', $studentId);
    }

    public function scopeByAssessment($query, $assessmentId)
    {
        return $query->where('assessment_id', $assessmentId);
    }

    // Accessors
    public function getFormattedMarksAttribute()
    {
        return number_format($this->marks_obtained, 1) . '/' . number_format($this->assessment->max_marks, 1);
    }

    public function getFormattedPercentageAttribute()
    {
        return $this->percentage ? number_format($this->percentage, 1) . '%' : null;
    }

    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'graded' => '<span class="badge badge-success">Graded</span>',
            'submitted' => '<span class="badge badge-info">Submitted</span>',
            'pending' => '<span class="badge badge-warning">Pending</span>',
            'absent' => '<span class="badge badge-danger">Absent</span>',
            default => '<span class="badge badge-secondary">Unknown</span>'
        };
    }

    // Methods
    public function calculatePercentage()
    {
        if ($this->assessment && $this->assessment->max_marks > 0) {
            return ($this->marks_obtained / $this->assessment->max_marks) * 100;
        }
        return 0;
    }

    public function calculateLetterGrade()
    {
        $percentage = $this->percentage ?? $this->calculatePercentage();
        
        return match(true) {
            $percentage >= 90 => 'A+',
            $percentage >= 80 => 'A',
            $percentage >= 75 => 'B+',
            $percentage >= 70 => 'B',
            $percentage >= 65 => 'C+',
            $percentage >= 60 => 'C',
            $percentage >= 50 => 'D',
            default => 'F'
        };
    }

    public function calculateGradePoints()
    {
        $percentage = $this->percentage ?? $this->calculatePercentage();
        
        return match(true) {
            $percentage >= 90 => 4.0,
            $percentage >= 80 => 3.7,
            $percentage >= 75 => 3.3,
            $percentage >= 70 => 3.0,
            $percentage >= 65 => 2.7,
            $percentage >= 60 => 2.3,
            $percentage >= 50 => 2.0,
            default => 0.0
        };
    }

    public function updateCalculatedFields()
    {
        $this->percentage = $this->calculatePercentage();
        $this->letter_grade = $this->calculateLetterGrade();
        $this->grade_points = $this->calculateGradePoints();
        $this->save();
    }

    public function markAsGraded($gradedBy = null)
    {
        $this->status = 'graded';
        $this->graded_at = now();
        $this->graded_by = $gradedBy ?? auth()->id();
        $this->updateCalculatedFields();
    }

    public function isPassingGrade()
    {
        return $this->percentage >= 50;
    }

    public function getGradeColor()
    {
        return match($this->letter_grade) {
            'A+', 'A' => 'success',
            'B+', 'B' => 'info',
            'C+', 'C' => 'warning',
            'D' => 'secondary',
            'F' => 'danger',
            default => 'light'
        };
    }

    // Static methods
    public static function getGradeScale()
    {
        return [
            'A+' => ['min' => 90, 'points' => 4.0],
            'A' => ['min' => 80, 'points' => 3.7],
            'B+' => ['min' => 75, 'points' => 3.3],
            'B' => ['min' => 70, 'points' => 3.0],
            'C+' => ['min' => 65, 'points' => 2.7],
            'C' => ['min' => 60, 'points' => 2.3],
            'D' => ['min' => 50, 'points' => 2.0],
            'F' => ['min' => 0, 'points' => 0.0],
        ];
    }

    public static function calculateClassAverage($assessmentId)
    {
        return self::where('assessment_id', $assessmentId)
                   ->where('status', 'graded')
                   ->avg('marks_obtained');
    }
}
