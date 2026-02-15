<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MainController extends Controller
{
    public $array = 
    [
        [
            'id' => 1,
            'title' => 'морская свинка',
            'price' => 500,
            'path' => 'morskaya-svinka.png'
        ],
        [
            'id' => 2,
            'title' => 'хомячок',
            'price' => 650,
            'path' => 'jungarik.png'
        ],
        [
            'id' => 3,
            'title' => 'крыса',
            'price' => 800,
            'path' => 'rat.jpg'
        ],
        [
            'id' => 4,
            'title' => 'кудрявая мышь',
            'price' => 987,
            'path' => 'curly.jpg'
        ],
        [
            'id' => 5,
            'title' => 'пушистая шиншилла',
            'price' => 1500,
            'path' => 'chinchilla.png'
        ],
        [
            'id' => 6,
            'title' => 'кролик',
            'price' => 1200,
            'path' => 'rabbit.png'
        ],
        [
            'id' => 7,
            'title' => 'серый кролик',
            'price' => 1199,
            'path' => 'grey.png'
        ],
        [
            'id' => 8,
            'title' => 'мышь',
            'price' => 450,
            'path' => 'mouse.png'
        ]
    ];

    public function showArray(){
        $array = $this->array;
        return view('array', compact('array'));
    }

    public function shuffleArray(){
        $array = $this->array;
        shuffle($array);
        return view('array', compact('array'));
    }
    public function sortByPrice(){
        $array = $this->array;
        usort($array, function($a, $b) {
            return $a['price'] <=> $b['price'];
        });
        return view('array', compact('array'));
    }
    public function filterByPrice(){
        $array = $this->array;
        $filteredArray = array_filter($array, function($item) {
            return $item['price'] > 1000;
        });
        return view('array', ['array' => $filteredArray]);
    }
    public function showIndex()
    {
        return view('home');
    }


}
