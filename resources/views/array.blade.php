<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/images'])
</head>
<body style="background-color: #e5e7eb; padding: 15px;">
    <div class='items-section'>
    <div>
        <div class="options" style="margin-top: 15px;">
            <a href="/shuffle" class="optns">Перемешать карточки</a>
            <a href="/cheap-first" class="optns">Сначала дешевые</a>
            <a href="/over-1000" class="optns">Дороже 1000</a>
        </div>
        <div class="grid-container" style="margin-top: 25px;">
            @foreach($array as $item)
            <div class="card product-card">
                <div class="hero">
                    <img src="{{ Vite::asset('resources/images/' . $item['path'])}}" alt="{{$item['title']}}">
                    <div class="product-info">
                        <h3 style="font-weight: bold; font-size: 28px;">{{$item['title']}}</h3>
                        <p>{{$item['price']}} &#8381;</p>                        
                    </div>

                </div>
            </div>
            @endforeach
        </div>

    </div>
    <div style="text-align: center; margin-top: 55px; margin-bottom: 25px;">
        <a href="/" class="to-main" style="cursor: pointer; border-radius: 8px; padding: 8px 12px; font-size: 18px; box-shadow: 0 6px 20px rgba(0,0,0,.04);">На главную</a>
    </div>        
    </div>
</body>
</html>