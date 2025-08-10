<!DOCTYPE html>
<html>
<head>
    <style>
        table {
            width: 100%;
            font-size: 12px;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #444;
            padding: 4px;
            text-align: left;
        }
        img {
            width: 60px;
            height: auto;
        }
    </style>
</head>
<body>
    <h2>Personnel Export - {{ now()->format('F d, Y') }}</h2>
    <table>
        <thead>
            <tr>
                <th>Photo</th>
                <th>Name</th>
                <th>Rank</th>
                <th>Assignment Date</th>
                <th>Unit</th>
                <th>Position</th>
                <th>CODENAME</th>
                <th>Sex</th>
                <th>Birthday</th>
            </tr>
        </thead>
        <tbody>
            @foreach($personnels as $p)
            <tr>
                <td>
                    @if($p->photo)
                        <img src="{{ public_path('storage/photos/' . $p->photo) }}" alt="Photo">
                    @endif
                </td>
                <td>{{ $p->name }}</td>
                <td>{{ $p->rank }}</td>
                <td>{{ $p->assignment_date }}</td>
                <td>{{ $p->unit }}</td>
                <td>{{ $p->position }}</td>
                <td>{{ $p->codename }}</td>
                <td>{{ $p->sex }}</td>
                <td>{{ $p->birthday }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
