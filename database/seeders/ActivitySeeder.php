<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\DailyUpdate;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class ActivitySeeder extends Seeder
{
    /**
     * 15 predefined real-world support activities.
     */
    private array $activities = [
        [
            'title'       => 'Daily SMS Count vs Logs Reconciliation',
            'description' => 'Compare SMS delivery count from gateway logs with system records to identify discrepancies.',
            'category'    => 'Verification',
            'priority'    => 'high',
        ],
        [
            'title'       => 'Backup Verification',
            'description' => 'Verify that all scheduled database and file backups completed successfully and test restore integrity.',
            'category'    => 'Backup',
            'priority'    => 'critical',
        ],
        [
            'title'       => 'Server Health Check',
            'description' => 'Monitor CPU, memory, disk usage, and system uptime across all production servers.',
            'category'    => 'Infrastructure',
            'priority'    => 'high',
        ],
        [
            'title'       => 'API Response Validation',
            'description' => 'Test all public and internal API endpoints for correct responses and acceptable latency (< 500ms).',
            'category'    => 'Application',
            'priority'    => 'high',
        ],
        [
            'title'       => 'Database Replication Status',
            'description' => 'Check master-slave replication lag and verify data consistency between primary and replica databases.',
            'category'    => 'Database',
            'priority'    => 'critical',
        ],
        [
            'title'       => 'Payment Gateway Monitoring',
            'description' => 'Monitor transaction success rates, timeouts, and connectivity to all payment processor endpoints.',
            'category'    => 'Monitoring',
            'priority'    => 'critical',
        ],
        [
            'title'       => 'Queue Monitoring',
            'description' => 'Review job queue lengths, failed job counts, and worker process health across all queues.',
            'category'    => 'Application',
            'priority'    => 'high',
        ],
        [
            'title'       => 'Disk Usage Monitoring',
            'description' => 'Check disk utilization across all server volumes and alert if any partition exceeds 80% capacity.',
            'category'    => 'Infrastructure',
            'priority'    => 'medium',
        ],
        [
            'title'       => 'Error Log Review',
            'description' => 'Review application and system error logs for critical errors, warnings, and unusual patterns.',
            'category'    => 'Monitoring',
            'priority'    => 'high',
        ],
        [
            'title'       => 'Certificate Expiry Check',
            'description' => 'Verify SSL/TLS certificate expiry dates for all domains and trigger renewal for certs expiring within 30 days.',
            'category'    => 'Security',
            'priority'    => 'high',
        ],
        [
            'title'       => 'Firewall Rules Audit',
            'description' => 'Review active firewall rules and ensure no unauthorized inbound/outbound rules have been added.',
            'category'    => 'Security',
            'priority'    => 'medium',
        ],
        [
            'title'       => 'Application Performance Report',
            'description' => 'Generate daily application performance metrics including response times, throughput, and error rates.',
            'category'    => 'Reporting',
            'priority'    => 'medium',
        ],
        [
            'title'       => 'Network Connectivity Test',
            'description' => 'Test connectivity between all critical network segments: DMZ, internal, and external endpoints.',
            'category'    => 'Infrastructure',
            'priority'    => 'medium',
        ],
        [
            'title'       => 'User Access Review',
            'description' => 'Verify that user accounts and access permissions are up-to-date and flag any suspicious activity.',
            'category'    => 'Security',
            'priority'    => 'low',
        ],
        [
            'title'       => 'Scheduled Jobs Verification',
            'description' => 'Confirm all cron jobs and scheduled tasks ran at expected times and completed without errors.',
            'category'    => 'Application',
            'priority'    => 'medium',
        ],
    ];

    /**
     * Sample realistic remarks keyed by status.
     */
    private array $remarks = [
        'done' => [
            'SMS logs reconciled successfully with no discrepancies found.',
            'Backup completed and verified against manifest. Restore test passed.',
            'Server health check passed — all metrics within normal range.',
            'API response times within SLA thresholds. No errors detected.',
            'Database replication lag at 0ms. Status normal.',
            'Payment gateway endpoints responding correctly. Success rate 99.8%.',
            'Queue processed all pending jobs. Zero failures recorded.',
            'Disk usage at 67% across all volumes. No alerts triggered.',
            'Error logs reviewed — 3 minor warnings escalated to dev team.',
            'SSL certificates valid. Next expiry in 90 days.',
            'Firewall rules match baseline. No anomalies detected.',
            'Performance report generated and distributed to stakeholders.',
            'Network connectivity confirmed across all segments.',
            'User access review completed. 2 inactive accounts disabled.',
            'All 15 scheduled jobs ran on time. No failures.',
        ],
        'pending' => [
            'Pending due to delayed vendor report. Following up with vendor.',
            'Awaiting confirmation from DBA team before verification can proceed.',
            'Server intermittently unresponsive. Infrastructure team notified.',
            'API returning 502 errors — vendor incident raised. ETA 2 hours.',
            'Replication lag of 45s detected — DBA team investigating root cause.',
            'Payment gateway timeout since 09:15 AM — vendor contacted.',
            'Queue backlog of 450 jobs. Additional workers spun up. Monitoring.',
            'Disk alert on /var/log partition at 91%. Cleanup in progress.',
            'Error spike detected — 45 critical errors logged. Dev team alerted.',
            'Certificate renewal initiated. Awaiting DNS propagation confirmation.',
            'Firewall change window pending approval from CISO.',
            'Report delayed — waiting on data export from ERP system.',
            'VPN link to DR site intermittent. Network team investigating.',
            'Access review in progress — awaiting HR off-boarding list.',
            'Cron job #7 (nightly-sync) failed — investigating cause.',
        ],
    ];

    public function run(): void
    {
        $admin = User::where('email', 'admin@example.com')->first();
        $support1 = User::where('email', 'support1@example.com')->first();
        $support2 = User::where('email', 'support2@example.com')->first();
        $support3 = User::where('email', 'support3@example.com')->first();

        $supportUsers = [$support1, $support2, $support3];

        // Create the 15 activities
        $createdActivities = [];
        foreach ($this->activities as $data) {
            $activity = Activity::firstOrCreate(
                ['title' => $data['title']],
                array_merge($data, ['created_by' => $admin->id, 'active' => true])
            );
            $createdActivities[] = $activity;
        }

        // Seed daily updates for the past 7 days to populate charts
        foreach ($createdActivities as $index => $activity) {
            for ($daysAgo = 7; $daysAgo >= 0; $daysAgo--) {
                $date = Carbon::today()->subDays($daysAgo)->toDateString();

                // Assign updates to different support personnel
                foreach ($supportUsers as $i => $user) {
                    // Not every user updates every activity every day (realistic)
                    if (($index + $i + $daysAgo) % 3 === 0) {
                        continue; // Skip this combination to simulate gaps
                    }

                    $statusOptions = array_fill(0, 8, 'done'); // 80% done
                    $statusOptions[] = 'pending';
                    $statusOptions[] = 'pending';
                    $status = $statusOptions[array_rand($statusOptions)];

                    // Avoid duplicate key errors
                    $exists = DailyUpdate::where('activity_id', $activity->id)
                        ->where('updated_by', $user->id)
                        ->where('update_date', $date)
                        ->exists();

                    if (! $exists) {
                        DailyUpdate::create([
                            'activity_id' => $activity->id,
                            'updated_by'  => $user->id,
                            'status'      => $status,
                            'remark'      => $this->remarks[$status][array_rand($this->remarks[$status])],
                            'update_date' => $date,
                        ]);
                    }
                }
            }
        }
    }
}
