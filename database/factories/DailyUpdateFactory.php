<?php

namespace Database\Factories;

use App\Models\Activity;
use App\Models\DailyUpdate;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class DailyUpdateFactory extends Factory
{
    protected $model = DailyUpdate::class;

    public function definition(): array
    {
        $status = fake()->randomElement(['done', 'pending']);

        $remarks = [
            'done'    => [
                'SMS logs reconciled successfully with no discrepancies found.',
                'Backup completed and verified against manifest.',
                'Server health check passed — all metrics within normal range.',
                'API response times within SLA thresholds. No errors detected.',
                'Database replication lag at 0ms. Status normal.',
                'Payment gateway endpoints responding correctly.',
                'Queue processed all pending jobs. Zero failures.',
                'Disk usage at 67% across all volumes. No alerts triggered.',
                'Error logs reviewed — 3 minor warnings escalated to dev team.',
                'SSL certificates valid. Next expiry in 90 days.',
            ],
            'pending' => [
                'Pending due to delayed vendor report. Following up.',
                'Awaiting confirmation from database team before verification.',
                'Server intermittently unresponsive. Infrastructure team notified.',
                'API returning 502 errors — vendor incident raised.',
                'Replication lag detected — DBA team investigating.',
                'Payment gateway timeout — vendor contacted. Monitoring.',
                'Queue backlog of 450 jobs. Additional workers spun up.',
                'Disk alert on /var/log partition. Cleanup in progress.',
                'Error spike detected — 45 critical errors in last hour.',
                'Certificate renewal process initiated. Pending verification.',
            ],
        ];

        return [
            'activity_id' => Activity::factory(),
            'updated_by'  => User::factory(),
            'status'      => $status,
            'remark'      => fake()->randomElement($remarks[$status]),
            'update_date' => fake()->dateTimeBetween('-7 days', 'today')->format('Y-m-d'),
        ];
    }
}
