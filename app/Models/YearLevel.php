<?php

namespace App\Models;

use Database\Factories\YearLevelFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class YearLevel extends Model
{
    /** @use HasFactory<YearLevelFactory> */
    use HasFactory;

    /**
     * @var array<int, string>
     */
    protected $fillable = ['name', 'sort_order'];

    /**
     * @return HasMany<Student, $this>
     */
    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }
}
