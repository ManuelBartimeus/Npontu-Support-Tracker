<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Activity Report</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 11px; color: #1e293b; background: #fff; }
        .header { background: linear-gradient(135deg, #4f46e5, #7c3aed); color: white; padding: 24px 30px; }
        .header h1 { font-size: 20px; font-weight: 800; margin-bottom: 4px; }
        .header p { opacity: 0.8; font-size: 11px; }
        .meta { display: flex; gap: 20px; margin-top: 12px; font-size: 10px; opacity: 0.9; }
        .summary { display: flex; gap: 12px; padding: 16px 30px; border-bottom: 1px solid #e2e8f0; }
        .stat-card { flex: 1; padding: 12px; border-radius: 8px; border: 1px solid #e2e8f0; text-align: center; }
        .stat-card .num { font-size: 22px; font-weight: 800; margin-bottom: 2px; }
        .stat-card .lbl { font-size: 9px; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; }
        .done-card { background: #f0fdf4; border-color: #bbf7d0; }
        .done-card .num { color: #16a34a; }
        .pending-card { background: #fffbeb; border-color: #fde68a; }
        .pending-card .num { color: #d97706; }
        .rate-card { background: #eef2ff; border-color: #c7d2fe; }
        .rate-card .num { color: #4f46e5; }
        table { width: 100%; border-collapse: collapse; margin: 0; }
        thead tr { background: #4f46e5; color: white; }
        thead th { padding: 8px 12px; text-align: left; font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; }
        tbody tr:nth-child(even) { background: #f8fafc; }
        tbody tr:hover { background: #f1f5f9; }
        tbody td { padding: 7px 12px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 9999px; font-size: 9px; font-weight: 700; text-transform: uppercase; }
        .badge-done { background: #dcfce7; color: #166534; }
        .badge-pending { background: #fef3c7; color: #92400e; }
        .footer { margin-top: 20px; padding: 12px 30px; border-top: 1px solid #e2e8f0; text-align: center; font-size: 9px; color: #94a3b8; }
        .table-wrap { padding: 0 30px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Activity Report — Support Tracker</h1>
        <p>Daily Applications Support Activity Tracking System</p>
        <div class="meta">
            @if(!empty($filters['start_date'])) <span>From: {{ $filters['start_date'] }}</span> @endif
            @if(!empty($filters['end_date'])) <span>To: {{ $filters['end_date'] }}</span> @endif
            <span>Generated: {{ now()->format('M j, Y H:i') }}</span>
        </div>
    </div>

    <div class="summary">
        <div class="stat-card">
            <div class="num">{{ $summary['total'] }}</div>
            <div class="lbl">Total Updates</div>
        </div>
        <div class="stat-card done-card">
            <div class="num">{{ $summary['done'] }}</div>
            <div class="lbl">Done</div>
        </div>
        <div class="stat-card pending-card">
            <div class="num">{{ $summary['pending'] }}</div>
            <div class="lbl">Pending</div>
        </div>
        <div class="stat-card rate-card">
            <div class="num">{{ $summary['rate'] }}%</div>
            <div class="lbl">Completion Rate</div>
        </div>
    </div>

    <div class="table-wrap" style="margin-top: 16px;">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Date</th>
                    <th>Activity</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Personnel</th>
                    <th>Remark</th>
                    <th>Time</th>
                </tr>
            </thead>
            <tbody>
                @foreach($updates as $i => $update)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $update->update_date->format('M j, Y') }}</td>
                    <td>{{ Str::limit($update->activity->title ?? '—', 30) }}</td>
                    <td>{{ $update->activity->category ?? '—' }}</td>
                    <td><span class="badge {{ $update->isDone() ? 'badge-done' : 'badge-pending' }}">{{ $update->getStatusLabel() }}</span></td>
                    <td>{{ $update->updater->name ?? '—' }}</td>
                    <td>{{ Str::limit($update->remark, 50) }}</td>
                    <td>{{ $update->created_at->format('H:i') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="footer">
        Support Tracker — Npontu Technologies · Confidential · Generated {{ now()->format('l, F j, Y \a\t H:i') }}
    </div>
</body>
</html>
