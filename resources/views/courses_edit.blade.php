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
    <form action="{{route("courses.update", $course->id)}}" method="post">
        @csrf
        @method("put")
        <label for="a1">Ingrese el Titulo</label>
        <input type="text" name="titulo" id="a1" value = "{{$course->title}}">
        <br>
        <label for="a2">Ingrese la descripcion</label>
        <input type="text" name="descripcion" id="a2" value = "{{$course->description}}">
        <br>
        <label for="a3">Ingrese la duracion</label>
        <input type="number" name="duracion" id="a3" value = "{{$course->duration_hours}}">
        <br>
        <label for="a4">Ingrese la capacidad </label>
        <input type="number" name="capacidad" id="a4" value = "{{$course->capacity}}">
        <br>
        <select name="instructores" id="">
            @foreach($instructors as $instructor)
                <option value="{{$instructor->id}}" {{$instructor->id == $course->instructor_id ? 'selected': ''}}>{{$instructor->name}}</option>
            @endforeach
        </select>
        <br>
        <button type="submit">Guardar Curso</button>
    </form>
</body>
</html>