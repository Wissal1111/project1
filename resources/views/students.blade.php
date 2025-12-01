<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>students</title>
</head>
<body>
    <table border="1" >
    <tr>
        <th>ID</th>
        <th>nom</th>
        <th>age</th>
    </tr>

    @foreach ($e as $student)
        <tr>
            <td>{{ $student->id }}</td>
            <td>{{ $student->nom }}</td>
            <td>{{ $student->age }}</td>
        </tr>
    @endforeach
</table>

</body>
</html>