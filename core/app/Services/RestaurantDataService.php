<?php

namespace App\Services;

class RestaurantDataService
{
    public static function getAreas()
    {
        return [
            'Terrace', 'Garden', 'Main Hall', 'AC Room', 'Non-AC Room', 'Poolside', 'Rooftop', 'Private Cabin', 'Balcony', 'Lounge'
        ];
    }

    public static function getCategories()
    {
        return [
            'North Indian', 'South Indian', 'Chinese', 'Italian', 'Continental', 'Mexican', 'Thai', 'Beverages', 'Desserts', 'Starters', 'Soups', 'Salads', 'Breads', 'Rice & Biryani', 'Tandoor', 'Street Food', 'Breakfast', 'Fast Food', 'Seafood', 'Jain Special'
        ];
    }

    public static function getGroups()
    {
        return [
            'Veg', 'Non-Veg', 'Egg', 'Vegan', 'Jain'
        ];
    }

    public static function getVariants()
    {
        return [
            'Full', 'Half', 'Quarter', 'Regular', 'Large', 'Small', 'Medium', 'Plate', 'Piece', 'Single', 'Double', 'Family Pack', 'Bucket', 'Glass', 'Pitcher', 'Bottle', 'Scoop', 'Cup', 'Bowl'
        ];
    }

    public static function getVariantRules()
    {
        return [
            'North Indian' => ['Half' => 0.6, 'Full' => 1.0],
            'Chinese' => ['Half' => 0.6, 'Full' => 1.0],
            'Rice' => ['Half' => 0.6, 'Full' => 1.0],
            'Rice & Biryani' => ['Half' => 0.6, 'Full' => 1.0],
            'Starters' => ['Half' => 0.6, 'Full' => 1.0],
            'South Indian' => ['Plate' => 1.0],
            'Continental' => ['Plate' => 1.0],
            'Italian' => ['Regular' => 1.0], // Pasta/Pizza
            'Mexican' => ['Plate' => 1.0],
            'Thai' => ['Half' => 0.6, 'Full' => 1.0],
            'Breads' => [], // No variants for breads usually (count based)
            'Desserts' => ['Plate' => 1.0],
            'Beverages' => ['Glass' => 1.0],
            'Soups' => ['Bowl' => 1.0],
            'Salads' => ['Plate' => 1.0],
            'Street Food' => ['Plate' => 1.0],
            'Breakfast' => ['Plate' => 1.0],
            'Fast Food' => ['Regular' => 1.0],
            'Seafood' => ['Plate' => 1.0], // Or size based
            'Jain Special' => ['Half' => 0.6, 'Full' => 1.0],
        ];
    }

    public static function getItems()
    {
        // Prices in INR
        return [
            'North Indian' => [
                'Veg' => [
                    'Paneer Butter Masala' => 280, 'Shahi Paneer' => 290, 'Kadai Paneer' => 270, 'Matar Paneer' => 250, 'Palak Paneer' => 260, 'Malai Kofta' => 300, 'Dal Makhani' => 220, 'Dal Tadka' => 180, 'Dal Fry' => 170, 'Chana Masala' => 200, 'Aloo Gobi' => 180, 'Bhindi Masala' => 190, 'Mix Veg' => 210, 'Dum Aloo' => 230, 'Jeera Aloo' => 160, 'Baingan Bharta' => 190, 'Navratan Korma' => 280, 'Mushroom Masala' => 260, 'Veg Kolhapuri' => 240, 'Veg Jalfrezi' => 230, 'Paneer Tikka Masala' => 290, 'Methi Malai Matar' => 270, 'Corn Palak' => 250, 'Rajma Masala' => 190, 'Kadhi Pakora' => 180, 'Sarson Ka Saag' => 250, 'Pindi Chole' => 210, 'Aloo Matar' => 170, 'Gobi Masala' => 180, 'Veg Kofta' => 220
                ],
                'Non-Veg' => [
                    'Butter Chicken' => 350, 'Chicken Curry' => 320, 'Chicken Tikka Masala' => 340, 'Kadai Chicken' => 330, 'Chicken Do Pyaza' => 320, 'Chicken Korma' => 360, 'Chicken Lababdar' => 350, 'Chicken Handi' => 330, 'Chicken Bharta' => 340, 'Chicken Changezi' => 360, 'Mutton Rogan Josh' => 450, 'Mutton Curry' => 420, 'Mutton Korma' => 460, 'Bhuna Gosht' => 440, 'Keema Matar' => 380, 'Fish Curry' => 350, 'Fish Masala' => 360, 'Egg Curry' => 180, 'Egg Bhurji' => 150, 'Chicken Saagwala' => 330, 'Chicken Vindaloo' => 350, 'Mutton Rarrah' => 470, 'Laal Maas' => 480, 'Nihari' => 490, 'Chicken Chettinad' => 340
                ]
            ],
            'South Indian' => [
                'Veg' => [
                    'Plain Dosa' => 80, 'Masala Dosa' => 100, 'Mysore Masala Dosa' => 120, 'Rava Dosa' => 110, 'Onion Rava Dosa' => 120, 'Paper Dosa' => 130, 'Set Dosa' => 90, 'Idli' => 60, 'Sambar Idli' => 70, 'Fried Idli' => 90, 'Medu Vada' => 70, 'Sambar Vada' => 80, 'Dahi Vada' => 90, 'Uttapam' => 100, 'Onion Uttapam' => 110, 'Tomato Uttapam' => 110, 'Mix Veg Uttapam' => 130, 'Upma' => 60, 'Pongal' => 70, 'Lemon Rice' => 90, 'Curd Rice' => 80, 'Tamarind Rice' => 90, 'Coconut Rice' => 100, 'Bisi Bele Bath' => 120, 'Appam' => 50, 'Puttu' => 60, 'Idiyappam' => 60
                ],
                'Non-Veg' => [
                    'Chicken Chettinad' => 320, 'Chicken 65' => 280, 'Mutton Pepper Fry' => 380, 'Fish Fry' => 250, 'Prawn Roast' => 400, 'Chicken Biryani (Hyderabadi)' => 300, 'Egg Dosa' => 120, 'Chicken Dosa' => 180, 'Mutton Dosa' => 220, 'Keema Dosa' => 200, 'Fish Curry (Kerala Style)' => 350, 'Prawn Curry' => 380, 'Crab Masala' => 450
                ]
            ],
            'Chinese' => [
                'Veg' => [
                    'Veg Hakka Noodles' => 180, 'Veg Fried Rice' => 180, 'Schezwan Fried Rice' => 200, 'Chilli Paneer' => 240, 'Veg Manchurian' => 200, 'Gobi Manchurian' => 190, 'Honey Chilli Potato' => 210, 'Spring Rolls' => 180, 'Veg Momos' => 120, 'Corn Salt & Pepper' => 220, 'Crispy Corn' => 200, 'Veg Manchow Soup' => 140, 'Veg Hot & Sour Soup' => 140, 'Sweet Corn Soup' => 130
                ],
                'Non-Veg' => [
                    'Chicken Hakka Noodles' => 220, 'Chicken Fried Rice' => 220, 'Chicken Schezwan Rice' => 240, 'Chilli Chicken' => 280, 'Chicken Manchurian' => 260, 'Chicken Lollipop' => 280, 'Drums of Heaven' => 300, 'Chicken Spring Rolls' => 220, 'Chicken Momos' => 160, 'Chicken Manchow Soup' => 160, 'Chicken Hot & Sour Soup' => 160, 'Dragon Chicken' => 300, 'Kung Pao Chicken' => 320, 'Lemon Chicken' => 290
                ],
                'Egg' => [
                    'Egg Fried Rice' => 200, 'Egg Hakka Noodles' => 200, 'Egg Drop Soup' => 140
                ]
            ],
            'Breads' => [
                'Veg' => [
                    'Tandoori Roti' => 20, 'Butter Roti' => 25, 'Plain Naan' => 40, 'Butter Naan' => 50, 'Garlic Naan' => 60, 'Cheese Naan' => 80, 'Stuffed Kulcha' => 70, 'Aloo Paratha' => 60, 'Paneer Paratha' => 80, 'Lachha Paratha' => 50, 'Missi Roti' => 40, 'Roomali Roti' => 40, 'Bhatura' => 60, 'Poori' => 30
                ]
            ],
            'Rice & Biryani' => [
                'Veg' => [
                    'Steamed Rice' => 120, 'Jeera Rice' => 140, 'Veg Pulao' => 180, 'Peas Pulao' => 160, 'Veg Biryani' => 220, 'Hyderabadi Veg Biryani' => 240, 'Paneer Biryani' => 260, 'Kashmiri Pulao' => 280
                ],
                'Non-Veg' => [
                    'Chicken Biryani' => 300, 'Mutton Biryani' => 400, 'Egg Biryani' => 200, 'Fish Biryani' => 350, 'Prawn Biryani' => 420, 'Hyderabadi Chicken Biryani' => 320, 'Lucknowi Biryani' => 350
                ]
            ],
            'Starters' => [
                'Veg' => [
                    'Paneer Tikka' => 260, 'Malai Paneer Tikka' => 280, 'Achari Paneer Tikka' => 270, 'Hariyali Paneer Tikka' => 270, 'Mushroom Tikka' => 250, 'Tandoori Aloo' => 220, 'Hara Bhara Kabab' => 240, 'Veg Seekh Kabab' => 230, 'Dahi Ke Sholay' => 250, 'Corn Tikki' => 200, 'Cheese Balls' => 240
                ],
                'Non-Veg' => [
                    'Chicken Tikka' => 320, 'Malai Chicken Tikka' => 340, 'Tandoori Chicken' => 350, 'Chicken Seekh Kabab' => 330, 'Mutton Seekh Kabab' => 380, 'Tangri Kabab' => 340, 'Fish Tikka' => 380, 'Amritsari Fish' => 360, 'Galouti Kabab' => 400, 'Reshmi Kabab' => 350
                ]
            ],
            'Desserts' => [
                'Veg' => [
                    'Gulab Jamun' => 80, 'Rasgulla' => 70, 'Rasmalai' => 100, 'Gajar Ka Halwa' => 120, 'Moong Dal Halwa' => 110, 'Kheer' => 90, 'Phirni' => 90, 'Shahi Tukda' => 110, 'Jalebi' => 60, 'Rabri' => 100, 'Ice Cream (Vanilla)' => 80, 'Ice Cream (Chocolate)' => 90, 'Ice Cream (Strawberry)' => 90, 'Kulfi' => 80, 'Falooda' => 120, 'Brownie with Ice Cream' => 150, 'Fruit Salad' => 100
                ]
            ],
            'Beverages' => [
                'Veg' => [
                    'Masala Chai' => 30, 'Coffee' => 40, 'Lassi (Sweet)' => 80, 'Lassi (Salted)' => 70, 'Mango Lassi' => 100, 'Buttermilk (Chaas)' => 50, 'Fresh Lime Soda' => 60, 'Lemonade' => 50, 'Cold Coffee' => 120, 'Milkshake (Vanilla)' => 140, 'Milkshake (Chocolate)' => 150, 'Milkshake (Strawberry)' => 150, 'Mojito' => 120, 'Mineral Water' => 30, 'Soft Drink' => 40, 'Badam Milk' => 100, 'Thandai' => 120
                ]
            ]
        ];
    }
}
