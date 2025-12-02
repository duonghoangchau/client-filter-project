<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách Client</title>
    <style>
        form { margin-bottom: 20px; }
        label { display: block; margin-top: 10px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; }
    </style>
</head>
<body>
    <h1>Danh sách Client</h1>

    <!-- Form bộ lọc (multichoice với checkbox) -->
    <form method="GET" action="{{ route('clients.index') }}">
        @foreach ($filters as $field => $filter)
            <label>{{ ucfirst($field) }}</label>
            @foreach ($filter['values'] as $value)
                <input type="checkbox" name="{{ $field }}[]" value="{{ $value }}"
                    @if (request()->input($field) && in_array($value, request()->input($field))) checked @endif>
                {{ $value }}<br>
            @endforeach
        @endforeach
        <button type="submit">Lọc</button>
    </form>

    <!-- Danh sách client -->
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Ticket Type</th>
                <th>Events</th>
                <th>Gender</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($clients as $client)
                <tr>
                    <td>{{ $client->id }}</td>
                    <td>{{ $client->name }}</td>
                    <td>{{ $client->ticket_type }}</td>
                    <td>{{ implode(', ', json_decode($client->events ?? '[]')) }}</td>
                    <td>{{ $client->gender }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>