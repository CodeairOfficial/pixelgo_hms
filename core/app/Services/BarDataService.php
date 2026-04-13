<?php

namespace App\Services;

class BarDataService {
    public static function getCategories() {
        return ['Beer', 'Whiskey', 'Single Malt', 'Vodka', 'Rum', 'Gin', 'Wine', 'Cocktails', 'Mocktails', 'Soft Drinks', 'Bar Snacks', 'Cigarettes'];
    }

    public static function getItems() {
        return [
            'Beer' => [
                'Kingfisher Premium' => 200,
                'Kingfisher Ultra' => 250,
                'Bira 91 White' => 300,
                'Bira 91 Blonde' => 300,
                'Budweiser Magnum' => 350,
                'Corona Extra' => 450,
                'Tuborg Green' => 180,
                'Heineken' => 250,
                'Carlsberg' => 220,
                'Hoegaarden' => 350,
            ],
            'Whiskey' => [
                'Blenders Pride' => 150,
                'Royal Stag' => 120,
                'Antiquity Blue' => 180,
                'Signature' => 160,
                '100 Pipers' => 200,
                'Vat 69' => 200,
                'Black Dog' => 220,
                'Teachers Highland Cream' => 250,
                'Johnnie Walker Red Label' => 300,
                'Johnnie Walker Black Label' => 450,
                'Chivas Regal 12 YO' => 500,
                'Jack Daniels' => 450,
                'Jameson' => 400,
                'Jim Beam' => 350,
            ],
            'Single Malt' => [
                'Glenfiddich 12 YO' => 600,
                'The Glenlivet 12 YO' => 600,
                'Amrut Fusion' => 550,
                'Paul John Brilliance' => 500,
                'Talisker 10 YO' => 650,
                'Laphroaig 10 YO' => 700,
                'Glenmorangie 10 YO' => 600,
            ],
            'Vodka' => [
                'Magic Moments' => 100,
                'Smirnoff' => 150,
                'Absolut' => 250,
                'Grey Goose' => 450,
                'Belvedere' => 500,
                'Ketel One' => 400,
                'Ciroc' => 450,
            ],
            'Rum' => [
                'Old Monk' => 80,
                'Bacardi Carta Blanca' => 150,
                'Bacardi Black' => 150,
                'Captain Morgan' => 150,
                'Malibu' => 250,
            ],
            'Gin' => [
                'Blue Riband' => 100,
                'Greater Than' => 200,
                'Bombay Sapphire' => 350,
                'Gordon\'s' => 300,
                'Tanqueray' => 350,
                'Hendrick\'s' => 450,
            ],
            'Wine' => [
                'Sula Chenin Blanc' => 1500,
                'Sula Satori Merlot' => 1600,
                'Grover Zampa La Reserve' => 2000,
                'Fratelli Classic Shiraz' => 1800,
                'Jacob\'s Creek Classic Shiraz' => 2500,
            ],
            'Cocktails' => [
                'Long Island Iced Tea (LIIT)' => 499,
                'Margarita' => 399,
                'Mojito' => 349,
                'Old Fashioned' => 449,
                'Whiskey Sour' => 399,
                'Cosmopolitan' => 399,
                'Bloody Mary' => 399,
                'Pina Colada' => 399,
            ],
            'Mocktails' => [
                'Virgin Mojito' => 199,
                'Fruit Punch' => 249,
                'Blue Lagoon' => 199,
                'Shirley Temple' => 249,
            ],
            'Soft Drinks' => [
                'Coca Cola (330ml)' => 60,
                'Sprite (330ml)' => 60,
                'Thums Up (330ml)' => 60,
                'Diet Coke (330ml)' => 80,
                'Red Bull' => 150,
                'Soda Water' => 40,
                'Tonic Water' => 60,
                'Ginger Ale' => 80,
                'Packaged Drinking Water' => 40,
            ],
            'Bar Snacks' => [
                'Peanut Masala' => 120,
                'Roasted Papad' => 40,
                'Masala Papad' => 60,
                'French Fries' => 150,
                'Chilly Chicken' => 350,
                'Chicken Tikka' => 380,
                'Paneer Tikka' => 300,
                'Crispy Corn' => 180,
                'Cheese Garlic Bread' => 200,
                'Nachos with Salsa' => 250,
            ],
            'Cigarettes' => [
                'Marlboro Red' => 400,
                'Marlboro Gold' => 400,
                'Classic Milds' => 350,
                'Classic Regular' => 350,
                'Gold Flake Kings' => 350,
            ]
        ];
    }

    public static function getVariantRules() {
        return [
            'Beer' => [
                'Pint (330ml)' => 1.0,
                'Pitcher (1500ml)' => 4.0,
                'Tower (3000ml)' => 7.5,
            ],
            'Whiskey' => [
                '30ml' => 1.0,
                '60ml' => 1.9,
                '90ml' => 2.8,
                'Quarter (180ml)' => 5.0,
                'Half (375ml)' => 10.0,
                'Bottle (750ml)' => 18.0,
            ],
            'Single Malt' => [
                '30ml' => 1.0,
                '60ml' => 1.9,
                '90ml' => 2.8,
                'Bottle (750ml)' => 18.0,
            ],
            'Vodka' => [
                '30ml' => 1.0,
                '60ml' => 1.9,
                '90ml' => 2.8,
                'Quarter (180ml)' => 5.0,
                'Half (375ml)' => 10.0,
                'Bottle (750ml)' => 18.0,
            ],
            'Rum' => [
                '30ml' => 1.0,
                '60ml' => 1.9,
                '90ml' => 2.8,
                'Quarter (180ml)' => 5.0,
                'Half (375ml)' => 10.0,
                'Bottle (750ml)' => 18.0,
            ],
            'Gin' => [
                '30ml' => 1.0,
                '60ml' => 1.9,
                '90ml' => 2.8,
                'Bottle (750ml)' => 18.0,
            ],
            'Wine' => [
                'Glass (150ml)' => 0.25,
                'Bottle (750ml)' => 1.0,
            ]
        ];
    }
}