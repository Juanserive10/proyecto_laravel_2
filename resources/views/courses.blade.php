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
    <form action="{{route("courses.store")}}" method="post">
        @csrf
        <label for="a1">Ingrese el Titulo</label>
        <input type="text" name="titulo" id="a1">
        <br>
        <label for="a2">Ingrese la descripcion</label>
        <input type="text" name="descripcion" id="a2">
        <br>
        <label for="a3">Ingrese la duracion</label>
        <input type="number" name="duracion" id="a3">
        <br>
        <label for="a4">Ingrese la capacidad </label>
        <input type="number" name="capacidad" id="a4">
        <br>
        <select name="instructores" id="">
            @foreach($instructors as $instructor)
                <option value="{{$instructor->id}}">{{$instructor->name}}</option>
            @endforeach
        </select>
        <br>
        <button type="submit">Guardar Curso</button>
    </form>
    <h1>Listado de Instructores</h1>
    <table class = "table">
        <thead>
            <tr>
                <th>Id</th>
                <th>Titulo</th>
                <th>Descripcion</th>
                <th>Duracion Horas</th>
                <th>Capacidad</th>
                <th>Instructor</th>
                <th>Opciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($courses as $course)
                <tr>
                    <td>{{$course->id}}</td>
                    <td>{{$course->title}}</td>
                    <td>{{$course->description}}</td>
                    <td>{{$course->duration_hours}}</td>
                    <td>{{$course->capacity}}</td>
                    <td>{{$course->instructor->name}}</td>
                    <td>
                        <a href="{{route("courses.edit", $course->id)}}" class = "btn btn-warning">Editar</a>
                        <form action="{{route("courses.destroy", $course->id)}}" method="post">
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