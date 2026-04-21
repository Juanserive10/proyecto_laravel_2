<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Document</title>
</head>
<body>
    <form action="{{route("instructors.store")}}" method="post">
        @csrf
        <label for="a1">Ingrese el Nombre del instructor</label>
        <input type="text" name="nombre" id="a1">
        <br>
        <label for="a2">Ingrese la especialidad</label>
        <input type="text" name="especialidad" id="a2">
        <br>
        <label for="a3">Ingrese el email</label>
        <input type="email" name="email" id="a3">
        <br>
        <label for="a4">Ingrese el telefono </label>
        <input type="number" name="telefono" id="a4">
        <br>
        <button type="submit">Guardar Instructor</button>
    </form>
    <h1>Listado de Instructores</h1>
    <table class = "table">
        <thead>
            <tr>
                <th>Id</th>
                <th>Nombre</th>
                <th>Especialidad</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Opciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($instructors as $instructor)
                <tr>
                    <td>{{$instructor->id}}</td>
                    <td>{{$instructor->name}}</td>
                    <td>{{$instructor->specialty}}</td>
                    <td>{{$instructor->email}}</td>
                    <td>{{$instructor->phone}}</td>
                    <td>
                        <a href="{{route("instructors.edit", $instructor->id)}}" class = "btn btn-warning">Editar</a>
                        <form action="{{route("instructors.destroy", $instructor->id)}}" method="post">
                            @csrf
                            @method("delete")
                            <button type="submit" class = "btn btn-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>