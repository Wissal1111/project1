<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
</head>
<body>
    <h1>Add Student</h1>
    <form method="POST" action="/addStudent">
        @csrf
        <label>Nom:</label>
        <input type="text" name="nom" required/>

        <label>Age:</label>
        <input type="number" name="age" required/>

        <input type="submit" value="Add"/>
    </form>
</body>
</html>
