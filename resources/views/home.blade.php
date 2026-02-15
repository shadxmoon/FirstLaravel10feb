<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/images'])
</head>
<body>
    <header>
    <div class="container header-inner">
        <a class="logo">
            <span class="logo-badge">✧</span>
            <span>Все о грызунах</span>
        </a>

        <nav>
            <a href='/'>
                Главная
            </a>
            <a href='/array'>
                Массивы
            </a>
        </nav>
    </div>
</header>

<main class="container">
    <div class="card">
        <div class="hero">
             <img src="{{ Vite::asset('resources/images/morskaya-svinka.png') }}" alt="">
             <div>
                <h1 style="margin:0 0 10px 0; font-weight: bold;">Морская свинка </h1>
                <p style="margin:0; line-height:1.6;">
                    Морская свинка — вид одомашненных грызунов из рода свинок семейства свинковых. Несмотря на название, не связаны с семейством свиней и не являются морскими животными. Были одомашнены инками и использовались в качестве источника ценного мяса, а также в декоративных целях
                </p>
            </div>
        </div> 
    </div>
    <div class="card">
        <div class="hero">
             <img src="{{ Vite::asset('resources/images/jungarik.png') }}" alt="">
             <div>
                <h1 style="margin:0 0 10px 0; font-weight: bold;">Хомяк</h1>
                <p style="margin:0; line-height:1.6;">
                    Хомяки — подсемейство грызунов семейства хомяковых. Включает 19 видов, относящихся к семи родам. Являются популярными домашними питомцами. Самым известным видом хомяка является золотой или сирийский хомячок, который чаще всего используется в качестве домашнего животного.
        </div> 
    </div>
    <div class="card">
        <div class="hero">
             <img src="{{ Vite::asset('resources/images/rat.jpg') }}" alt="">
             <div>
                <h1 style="margin:0 0 10px 0; font-weight: bold;">Крыса</h1>
                <p style="margin:0; line-height:1.6;">
                    Кры́сы — род грызунов семейства мышиных, включающий не менее 64 видов.
                </p>
            </div>
        </div> 
    </div>
</main>

<footer>
    <div class="container footer-inner">
        <div>© {{ date('Y') }} Все права защищены</div>
        <div>Кадырбаева Диана Евгеньевна — {{ date('Y') }}</div>
    </div>
</footer>
</body>
</html>