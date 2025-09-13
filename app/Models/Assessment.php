<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Assessment extends Model
{
    use HasFactory;

    protected $primaryKey = 'assessment_id';
    
    protected $fillable = [
        'title',
        'description',
        'subject_id',
        'class_id',
        'teacher_id',
        'academic_year_id',
        'type',
        'max_marks',
        'weightage',
        'assessment_date',
        'due_date',
        'status',
        'instructions',
        'is_active'
    ];

    protected $casts = [
        'assessment_date' => 'date',
        'due_date' => 'date',
        'max_marks' => 'decimal:2',
        'weightage' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id', 'subject_id');
    }

    public function class()
    {
        return $this->belongsTo(Classes::class, 'class_id', 'class_id');
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id', 'teacher_id');
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class, 'academic_year_id', 'academic_year_id');
    }

    public function grades()
    {
        return $this->hasMany(Grade::class, 'assessment_id', 'assessment_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByTeacher($query, $teacherId)
    {
        return $query->where('teacher_id', $teacherId);
    }

    public function scopeByClass($query, $classId)
    {
        return $query->where('class_id', $classId);
    }

    public function scopeBySubject($query, $subjectId)
    {
        return $query->where('subject_id', $subjectId);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    // Accessors
    public function getFormattedAssessmentDateAttribute()
    {
        return $this->assessment_date ? $this->assessment_date->format('M d, Y') : null;
    }

    public function getFormattedDueDateAttribute()
    {
        return $this->due_date ? $this->due_date->format('M d, Y') : null;
    }

    public function getIsOverdueAttribute()
    {
        return $this->due_date && $this->due_date->isPast() && $this->status !== 'completed';
    }

    public function getTypeDisplayAttribute()
    {
        return match($this->type) {
            'CA1' => 'Continuous Assessment 1',
            'CA2' => 'Continuous Assessment 2', 
            'CA3' => 'Continuous Assessment 3',
            'assignment' => 'Assignment',
            'quiz' => 'Quiz',
            'project' => 'Project',
            'test' => 'Test',
            'other' => 'Other',
            default => ucfirst($this->type)
        };
    }

    // Methods
    public function getStudentsCount()
    {
        return $this->class->students()->count();
    }

    public function getGradedCount()
    {
        return $this->grades()->where('status', 'graded')->count();
    }

    public function getPendingCount()
    {
        return $this->getStudentsCount() - $this->getGradedCount();
    }

    public function getAverageMarks()
    {
        return $this->grades()->where('status', 'graded')->avg('marks_obtained');
    }

    public function getHighestMarks()
    {
        return $this->grades()->where('status', 'graded')->max('marks_obtained');
    }

    public function getLowestMarks()
    {
        return $this->grades()->where('status', 'graded')->min('marks_obtained');
    }

    public function canBeEdited()
    {
        return in_array($this->status, ['draft', 'published']);
    }

    public function canBeDeleted()
    {
        return $this->status === 'draft' || $this->grades()->count() === 0;
    }
}
