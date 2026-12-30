<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\AttendanceRecord;
use Illuminate\Database\Seeder;

class ApplicationSeeder extends Seeder
{
    public function run(): void
    {
        $record = AttendanceRecord::first();

        if (! $record) {
            return;
        }

        $application = Application::firstOrCreate(
            [
                'attendance_record_id' => $record->id,
                'user_id' => $record->user_id,
                'application_date' => now()->toDateString(),
            ],
            [
                'approval_status' => '承認待ち',
                'new_date' => $record->date,
                'new_clock_in' => '09:30:00',
                'new_clock_out' => '18:30:00',
                'comment' => '電車遅延のため出退勤時刻を修正申請します。',
            ]
        );

        if ($application->proposalBreaks()->count() === 0) {
            $application->proposalBreaks()->create([
                'break_in' => '12:00:00',
                'break_out' => '13:00:00',
            ]);
        }
    }
}