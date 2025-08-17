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
{{--<img src="{{ public_path('/assets/logo.png') }}">--}}
<h4>Employee Contracts</h4>
<table class="content-table">
    <thead>
    <tr>
        <th>#</th>
        <th>Employee Code</th>
        <th>Employee Name</th>
        <th>Phone</th>
        <th>Department</th>
        <th>Position</th>
        @role('human_resources')
            <th>Contract Value</th>
        @else
            <th>Contract Type</th>
        @endrole
        <th>Active</th>
        <th>Start Date</th>
        <th>End Date</th>
    </tr>
    </thead>
    <tbody>
    @foreach($employees as $employee)
        <tr>
            <td>{{ $employee->id }}</td>
            <td>{{ $employee->person->employee_code }}</td>
            <td>{{ $employee->person->firstname . ' ' . $employee->person->lastname }}</td>
            <td>{{ $employee->person->mobile }}</td>
            <td>{{ $employee->person->department }}</td>
            <td>{{ $employee->position }}</td>
            @role('human_resources')
            <td>{{ $employee->value }}</td>
            @else
            <td>{{ $employee->category }}</td>
            @endrole
            <td>
                @if($employee->active)
                    <span class="badge-primary">Active</span>
                @else
                    <span class="badge-danger">Inactive</span>
                @endif
            </td>
            <td>{{ $employee->start_date }}</td>
            <td>{{ $employee->end_date }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
</body>
</html>
