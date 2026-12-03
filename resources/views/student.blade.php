<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Student</title>
</head>
<body>
    <main>
        <section>
            @forelse ($students as $student)
                @isset($student->name)
                    {{ $studen->name }}
                @endisset

                @empty
                    <p>Student not found</p>

            @endforelse
        </section>
    </main>
</body>
</html>