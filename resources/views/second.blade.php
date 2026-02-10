<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вторая страница</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="container-md bg-white mx-3 my-3 rounded-2xl text-center py-3">
    <h2>Вторая страничка</h2>
    <p>{{$a}}</p>
    <p>{{$b}}</p>
    <p>сумма: {{$a + $b}}</p>
    <div class="container mx-auto">
        @for ($i = 0; $i < count($products); $i++)
            <p class="border-b-1">
                {{$products[$i]}}
            </p>
        @endfor

        @foreach ($products as $product)
            <p class="border-b-1">
                {{$product}}
            </p>
        @endforeach
    </div>
    </div>
</body>
</html>