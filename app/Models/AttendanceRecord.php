<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AttendanceRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'date',
        'clock_in',
        'clock_out',
        'comment',
        'total_time',
        'total_break_time',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function breaks(): HasMany
    {
        return $this->hasMany(AttendanceBreak::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function recalculateTotals(): void
    {
        $this->load('breaks');

        $breakSeconds = 0;
        foreach ($this->breaks as $break) {
            if ($break->break_in && $break->break_out) {
                $in = Carbon::parse($break->break_in);
                $out = Carbon::parse($break->break_out);
                $breakSeconds += max(0, $out->diffInSeconds($in, false));
            }
        }

        $this->total_break_time = $this->formatSeconds($breakSeconds);

        if ($this->clock_in && $this->clock_out) {
            $clockIn = Carbon::parse($this->clock_in);
            $clockOut = Carbon::parse($this->clock_out);
            $grossSeconds = max(0, $clockOut->diffInSeconds($clockIn, false));
            $workSeconds = max(0, $grossSeconds - $breakSeconds);
            $this->total_time = $this->formatSeconds($workSeconds);
        } else {
            $this->total_time = null;
        }

        $this->save();
    }

    private function formatSeconds(int $seconds): string
    {
        $hours = intdiv($seconds, 3600);
        $minutes = intdiv($seconds % 3600, 60);

        return sprintf('%d:%02d', $hours, $minutes);
    }
}