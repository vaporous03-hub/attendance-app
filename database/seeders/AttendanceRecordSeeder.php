<?php

namespace Database\Seeders;

use App\Models\AttendanceRecord;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class AttendanceRecordSeeder extends Seeder
{
    public function run(): void
    {
        $user1 = User::where('email', 'user1@example.com')->first();
        $user2 = User::where('email', 'user2@example.com')->first();

        if ($user1) {
            $this->seedUser1($user1);
        }

        if ($user2) {
            $this->seedUser2($user2);
        }
    }

    private function seedUser1(User $user): void
    {
        for ($m = 5; $m >= 1; $m--) {
            $month = Carbon::today()->startOfMonth()->subMonths($m);
            $weekdays = $this->getWeekdays($month, 15);

            foreach ($weekdays as $date) {
                $this->createRecordWithBreak($user, $date, '09:00:00', '18:00:00', '通常勤務', [
                    ['break_in' => '12:00:00', 'break_out' => '13:00:00'],
                ]);
            }
        }

        $currentMonth = Carbon::today()->startOfMonth();
        $currentDates = $this->getWeekdays($currentMonth, 17);

        $patterns = array_merge(
            array_fill(0, 10, ['in' => '09:00:00', 'out' => '18:00:00', 'comment' => '通常勤務']),
            array_fill(0, 3, ['in' => '09:00:00', 'out' => '20:00:00', 'comment' => '残業']),
            array_fill(0, 2, ['in' => '09:30:00', 'out' => '18:00:00', 'comment' => '遅刻']),
            [['in' => '09:00:00', 'out' => '17:00:00', 'comment' => '早退']],
            [['in' => '08:00:00', 'out' => '21:00:00', 'comment' => '長時間労働']]
        );

        foreach ($currentDates as $index => $date) {
            $p = $patterns[$index];
            $this->createRecordWithBreak($user, $date, $p['in'], $p['out'], $p['comment'], [
                ['break_in' => '12:00:00', 'break_out' => '13:00:00'],
            ]);
        }
    }

    private function seedUser2(User $user): void
    {
        for ($i = 5; $i >= 1; $i--) {
            $date = Carbon::today()->subDays($i)->toDateString();
            $breaks = $i === 1
                ? [
                    ['break_in' => '12:00:00', 'break_out' => '12:45:00'],
                    ['break_in' => '15:00:00', 'break_out' => '15:15:00'],
                ]
                : [
                    ['break_in' => '12:00:00', 'break_out' => '13:00:00'],
                ];

            $this->createRecordWithBreak($user, $date, '09:00:00', '18:00:00', '通常勤務', $breaks);
        }
    }

    private function createRecordWithBreak(
        User $user,
        string $date,
        string $clockIn,
        string $clockOut,
        string $comment,
        array $breaks
    ): void {
        $record = AttendanceRecord::firstOrCreate(
            ['user_id' => $user->id, 'date' => $date],
            ['clock_in' => $clockIn, 'clock_out' => $clockOut, 'comment' => $comment]
        );

        if ($record->breaks()->count() === 0) {
            foreach ($breaks as $break) {
                $record->breaks()->create($break);
            }
        }

        $record->recalculateTotals();
    }

    private function getWeekdays(Carbon $monthStart, int $limit): array
    {
        $dates = [];
        $cursor = $monthStart->copy();
        $monthEnd = $monthStart->copy()->endOfMonth();

        while (count($dates) < $limit && $cursor->lte($monthEnd)) {
            if (! $cursor->isWeekend()) {
                $dates[] = $cursor->toDateString();
            }
            $cursor->addDay();
        }

        return $dates;
    }
}