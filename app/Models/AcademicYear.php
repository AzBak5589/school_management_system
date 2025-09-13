<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcademicYear extends Model
{
    public $timestamps = false;

    protected $table = 'academic_years';
    protected $primaryKey = 'academic_year_id';
    
    protected $fillable = [
        'year_name',
        'start_date',
        'end_date',
        'is_current',
    ];
    
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_current' => 'boolean',
    ];
    
    public function classes()
    {
        return $this->hasMany(Classes::class, 'academic_year_id');
    }
    
    public function assessments()
    {
        return $this->hasMany(Assessment::class, 'academic_year_id');
    }
    
    /**
     * Get the current academic year.
     */
    public static function current()
    {
        return static::where('is_current', true)->first();
    }
}