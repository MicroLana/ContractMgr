<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>How to Style HTML Tables with CSS</title>
    <style>
        * {
            /* Change your font family */
            font-family: sans-serif;
        }

        body {
            align-content: center;
            align-items: center;
        }

        .content-table {
            border-collapse: collapse;
            margin: 25px 0;
            font-size: 0.7em;
            width: 100%;
            border-radius: 5px 5px 0 0;
            overflow: hidden;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.15);
        }

        .content-table thead tr {
            background-color: #6c757d;
            color: #ffffff;
            text-align: left;
            font-weight: bold;
        }

        .content-table th
        {
            padding: 16px 12px;
        }
        .content-table td {
            padding: 12px;
        }

        .content-table tbody tr {
            border-bottom: 1px solid #dddddd;
            text-align: center;
        }

        .content-table tbody tr:nth-of-type(even) {
            background-color: #f3f3f3;
        }

        .content-table tbody tr:last-of-type {
            border-bottom: 2px solid #009879;
        }

        .content-table tbody tr.active-row {
            font-weight: bold;
            color: #009879;
        }

        .badge-danger {
            background-color: #bd2130;
            color: white;
            padding: 4px 6px;
            font-size: 0.6rem;
            text-align: center;
            border-radius: 5px;
        }

        .badge-primary {
            background-color: #3ad29f;
            color: white;
            padding: 4px 6px;
            font-size: 0.6rem;
            text-align: center;
            border-radius: 5px;
        }

        .badge-secondary {
            background-color: #fcb828;
            color: white;
            padding: 4px 6px;
            font-size: 0.6rem;
            text-align: center;
            border-radius: 5px;
        }
    </style>
</head>
<body>
<h4>Contracts Lists</h4>
<table class="content-table">
    <thead>
        <tr>
            <th>#</th>
            <th>Contract Title</th>
            <th>Contract Type</th>
            <th>Contract Value</th>
            <th>Company</th>
            <th>Active</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>Days Left</th>
        </tr>
    </thead>
    <tbody>
    @foreach($contracts as $contract)
    <tr>
        <td>{{ $contract->id }}</td>
        <td>{{ $contract->title }}</td>
        <td>{{ $contract->category->title }}</td>
        <td>{{ $contract->value }}</td>
        <td>{{ $contract->company->name }}</td>
        <td>
            @if($contract->active)
                <span class="badge-primary">ACTIVE</span>
            @else
                <span class="badge-danger">IN-ACTIVE</span>
            @endif
        </td>
        <td>{{ $contract->start_date }}</td>
        <td>{{ $contract->end_date }}</td>
        <td>
            @if(\Carbon\Carbon::parse($contract->end_date)->isBefore(now()))
                <span class="badge-danger">Expired</span>
            @else
                @if(now()->diffInDays(\Carbon\Carbon::parse($contract->end_date)) < 90 && now()->diffInDays(\Carbon\Carbon::parse($contract->end_date)) >= 30)
                    <span class="badge-secondary">{{ now()->diffInDays(\Carbon\Carbon::parse($contract->end_date)) }} days.</span>
                @elseif(now()->diffInDays(\Carbon\Carbon::parse($contract->end_date)) < 30)
                    <span class="badge-danger"> {{ now()->diffInDays(\Carbon\Carbon::parse($contract->end_date)) }} days.</span>
                @else
                    <span class="badge-primary">{{ now()->diffInDays(\Carbon\Carbon::parse($contract->end_date)) }} days.</span>
                @endif
            @endif
        </td>
    </tr>
    @endforeach
    </tbody>
</table>
</body>
</html>
