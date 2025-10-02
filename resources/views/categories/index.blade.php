<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
     <h1>formulaire des categories</h1>    
    <form action="{{route('store')}" method="POST">
        <label for="name">Nom</label>
        <input type="text" name="name" value="{{old('name')}}"><br>
        @error('name')
            <div style="color:red">{{message}}</div>
        @enderror
        <label for="price">le prix</label>
        <input type="text" name="price" value="{{old('price')}}"><br>
        @error('price')
            <div style="color:red">{{message}}</div>
        @enderror
        <label for="description">Description</label>
        <textarea name="description">{{old('description')}}</textarea><br>
        @error('description')
            <div style="color:red">{{ $message}}</div>
        @enderror
        <button type="submit">Envoyer</button>
    </form>
</body>
</html>