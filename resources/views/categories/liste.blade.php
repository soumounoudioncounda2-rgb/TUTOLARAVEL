<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>liste des categories</title>
</head>
<body>
    <h1>Liste des categories</h1>
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prix</th>
                <th>Description</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($categories as $valeur)
            <tr>
                <td>{{$valeur->name}}</td>
                <td>{{$valeur->price}}</td>
                <td>{{$valeur->description}}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <p>L'heure et la date actuelle :{{$date->format('d-m-Y h:i:s')}}</p>
</body>
</html>