<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $event->title }} Records</title>
    <style>
        /* Bootstrap-inspired system font */
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            font-size: 12px;
            color: #212529;
            margin: 0 30px;
        }

        h1, h2, h3 {
            margin: 0 0 15px 0;
            font-weight: 600;
        }

        h1 {
            text-align: center;
            font-size: 18px;
        }

        h3 {
            margin-top: 30px;
            font-size: 14px;
            border-bottom: 1px solid #dee2e6;
            padding-bottom: 5px;
        }

        p {
            margin: 5px 0;
        }

        /* Table styles inspired by Bootstrap */
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .table th, .table td {
            border: 1px solid #dee2e6;
            padding: 6px 8px;
            text-align: left;
        }

        .table th {
            background-color: #a01f1f;
            color: #fff;
            font-weight: 600;
        }

        .table-striped tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        /* Footer */
        .footer {
            position: fixed;
            bottom: 10px;
            width: 100%;
            text-align: right;
            font-size: 10px;
            font-style: italic;
            color: #6c757d;
        }
    </style>
</head>
<body>
<table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
    <tr>
        <td style="text-align: left; vertical-align: middle;">
            <h1 style="margin: 0; font-size: 18px;">
                {{ $event->title }} - Volunteer Records
            </h1>
        </td>
        <td style="text-align: right; vertical-align: middle; width: 100px;">
            @php
                $path = public_path('../public_html/images/redcross_logo.png'); 
                $type = pathinfo($path, PATHINFO_EXTENSION);
                $data = file_get_contents($path);
                $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
            @endphp
            <img src="{{ $base64 }}" alt="Red Cross Logo" style="height:50px;">
        </td>
    </tr>
</table>

    <p><strong>Service Type:</strong> {{ $event->service }}</p>
    <p>
        <strong>Scheduled on:</strong> 
        {{ \Carbon\Carbon::parse($event->start_date)->format('M d, Y') }}
        {{ $event->end_date && $event->end_date != $event->start_date ? '– ' . \Carbon\Carbon::parse($event->end_date)->format('M d, Y') : '' }}
    </p>

    <h3>Attended ({{ $attended->count() }})</h3>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Volunteer Name</th>
                <th>Service</th>
            </tr>
        </thead>
        <tbody>
            @foreach($attended as $index => $vol)
                <tr>
                    <td>{{ $vol->first_name }} {{ $vol->last_name }}</td>
                    <td>{{ $vol->service }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h3>Absent ({{ $absent->count() }})</h3>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Volunteer Name</th>
                <th>Service</th>
            </tr>
        </thead>
        <tbody>
            @foreach($absent as $index => $vol)
                <tr>
                    <td>{{ $vol->first_name }} {{ $vol->last_name }}</td>
                    <td>{{ $vol->service }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Requested on: {{ \Carbon\Carbon::now()->format('F d, Y') }}
        by {{ $requestedBy->first_name ?? 'Admin' }} {{ $requestedBy->last_name ?? '' }}
    </div>
</body>
</html>
