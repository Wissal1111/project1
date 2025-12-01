<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>students</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        .archived {
            color: red;
            text-decoration: line-through;
        }
    </style>
</head>
<body>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Age</th>
        <th>Situation Familial</th>
        <th>Archive</th>
    </tr>

    @foreach ($e as $employe)
        <tr class="{{ $employe->archive == 'oui' ? 'archived' : '' }}">
            <td>{{ $employe->id }}</td>
            <td>{{ $employe->nom }}</td>
            <td>{{ $employe->age }}</td>
            <td>{{ $employe->situation }}</td>
            <td>
               <form action="{{ url('archive') }}" method="post">
    @csrf
    <input type="hidden" name="employe_id" value="{{ $employe->id }}">
    <input type="checkbox" name="archive" class="archive-checkbox" {{ $employe->archive == 'oui' ? 'checked' : '' }}>
</form>

               </form>
        </tr>
    @endforeach
</table>

<script>
$(document).ready(function() {
    $('.archive-checkbox').on('change', function() {
        var row = $(this).closest('tr');
        if ($(this).is(':checked')) {
            row.addClass('archived');   
        } else {
            row.removeClass('archived'); 
        }
        $(this).closest('form').submit();
    });
});
</script>

</body>
</html>
