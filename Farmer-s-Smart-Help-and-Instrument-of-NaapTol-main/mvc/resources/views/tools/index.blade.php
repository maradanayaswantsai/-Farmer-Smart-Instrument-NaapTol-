@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4">
    <!-- Colorful Hero Section -->
    <div class="mb-8 rounded-lg shadow-lg bg-gradient-to-r from-pink-400 via-yellow-300 to-green-400 flex items-center justify-between p-8">
        <div>
            <h1 class="text-4xl font-extrabold text-white drop-shadow mb-2">Welcome to AgriMyntra!</h1>
            <p class="text-lg text-white/90 font-semibold">Shop the best agricultural tools & products</p>
        </div>
        <img src="https://img.freepik.com/free-vector/flat-design-farming-background_23-2149329823.jpg" alt="Farming Banner" class="h-40 rounded-lg shadow-lg hidden md:block">
    </div>

    <!-- Colorful Category Buttons Only (no cards/lists) -->
    <div class="flex gap-6 mb-16 overflow-x-auto hide-scrollbar justify-center">
        @php
            $categoryIcons = [
                'Seeds' => 'https://cdn-icons-png.flaticon.com/512/2909/2909767.png',
                'Fertilizer' => 'https://cdn-icons-png.flaticon.com/512/2909/2909769.png',
                'Saplings' => 'https://img.icons8.com/color/96/000000/sprout.png',
                'Equipment' => 'https://img.icons8.com/color/96/000000/watering-can.png',
                'Heavy Machinery' => 'https://img.icons8.com/color/96/000000/bulldozer.png',
            ];
            $categoryOrder = ['Seeds', 'Fertilizer', 'Saplings', 'Equipment', 'Heavy Machinery'];
            $toolImages = [
    'Hand Trowel' => 'https://cdn.pixabay.com/photo/2018/02/07/17/17/shovel-3137508_640.jpg',
    'Fruit Sapling' => 'https://images.pexels.com/photos/7944396/pexels-photo-7944396.jpeg?auto=compress&cs=tinysrgb&w=600',
    'Irrigation Pump' => 'https://cdn.pixabay.com/photo/2014/05/02/21/50/irrigation-336618_1280.jpg',
    'Harvester' => 'https://images.pexels.com/photos/1595108/pexels-photo-1595108.jpeg?auto=compress&cs=tinysrgb&w=600',
    'Mango Sapling' => 'https://images.pexels.com/photos/7944396/pexels-photo-7944396.jpeg?auto=compress&cs=tinysrgb&w=600',
    'Neem Sapling' => 'https://images.pexels.com/photos/1214405/pexels-photo-1214405.jpeg?auto=compress&cs=tinysrgb&w=600',
    'NPK Fertilizer' => 'https://images.pexels.com/photos/21773935/pexels-photo-21773935.jpeg?auto=compress&cs=tinysrgb&w=600',
    'Organic Compost' => 'https://images.pexels.com/photos/5503336/pexels-photo-5503336.jpeg?auto=compress&cs=tinysrgb&w=600',
    'Rice Seeds' => 'https://images.pexels.com/photos/4187615/pexels-photo-4187615.jpeg?auto=compress&cs=tinysrgb&w=600',
    'Tractor' => 'https://images.pexels.com/photos/21711160/pexels-photo-21711160.jpeg?auto=compress&cs=tinysrgb&w=600',
    'Vegetable Seeds' => 'https://images.pexels.com/photos/4871089/pexels-photo-4871089.jpeg?auto=compress&cs=tinysrgb&w=600',
    'Watering Can' => 'https://images.pexels.com/photos/347729/pexels-photo-347729.jpeg?auto=compress&cs=tinysrgb&w=600',
    'Wheat Seeds' => 'https://images.pexels.com/photos/5538161/pexels-photo-5538161.jpeg?auto=compress&cs=tinysrgb&w=600',
    'Oil Seeds' => 'https://th.bing.com/th/id/OIP.SvpEwPohQOfgboUqoH5psQHaEw?rs=1&pid=ImgDetMain',
    'Modern Tractor' => 'https://thumbs.dreamstime.com/b/left-side-mahindra-tractor-yuvo-hp-white-background-wd-four-wheel-drive-front-exhost-air-filter-weights-208875766.jpg',
    'Smart Harvester' => 'https://www.claas.tw/blueprint/servlet/resource/image/2816440/buehne_text/820/460/37cae78119a8e2b31ba8e28941361961/LU/smart-farming_stage.jpg',
    'Precision Planter' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS0CWNjFvpd1smCmyGvLc_xUpPLRsdrx6SUKQ&s',
    'Seed Drill' => 'https://5.imimg.com/data5/SELLER/Default/2023/12/367520477/YP/SG/PW/2497808/seed-drills-9-tyne.jpg',
    'Sprayer' => 'https://5.imimg.com/data5/FZ/EZ/XM/SELLER-13173602/agricultural-sprayer-machine.jpg',
];
            $imageFiles = scandir(public_path('images/tools'));
            $imageFiles = array_filter($imageFiles, function($file) {
                return strpos($file, '.') !== 0;
            });
        @endphp
        @foreach($categoryOrder as $category)
            <a href="{{ route('tools.category', $category) }}" class="inline-block">
                <button type="button" class="flex flex-col items-center min-w-[90px] focus:outline-none hover:scale-110 transition-transform">
                    <img src="{{ $categoryIcons[$category] ?? 'https://img.icons8.com/color/96/000000/tools.png' }}" class="w-16 h-16 rounded-full border-4 mb-1 bg-white {{
                        $category === 'Seeds' ? 'border-yellow-400' :
                        ($category === 'Fertilizer' ? 'border-blue-400' :
                        ($category === 'Saplings' ? 'border-pink-400' :
                        ($category === 'Equipment' ? 'border-purple-400' :
                        ($category === 'Heavy Machinery' ? 'border-orange-400' : 'border-gray-400'))))
                    }}" alt="{{ $category }}">
                    <span class="text-sm font-bold {{
                        $category === 'Seeds' ? 'text-yellow-700' :
                        ($category === 'Fertilizer' ? 'text-blue-700' :
                        ($category === 'Saplings' ? 'text-pink-700' :
                        ($category === 'Equipment' ? 'text-purple-700' :
                        ($category === 'Heavy Machinery' ? 'text-orange-700' : 'text-gray-700'))))
                    }}">
                        {{ $category }}
                        <span class="ml-1 text-xs font-semibold">({{ $tools->where('category', $category)->count() }})</span>
                    </span>
                </button>
            </a>
        @endforeach
    </div>

    <!-- Colorful Product Grid -->
    <h2 class="text-2xl font-bold mb-6 text-center text-green-700">Recommended For You</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
        {{-- Show 1 unique tool from each main category: Seeds, Fertilizer, Saplings, Equipment, Heavy Machinery --}}
        @php
            $mainCategories = ['Seeds', 'Fertilizer', 'Saplings', 'Equipment', 'Heavy Machinery'];
        @endphp
        @foreach($mainCategories as $cat)
            @php
                $tool = $tools->where('category', $cat)->unique('name')->first();
            @endphp
            @if($tool)
                <div class="card rounded-xl shadow-xl p-4 tool-card bg-gradient-to-br from-green-100 via-white to-yellow-100 border-2 border-green-200 hover:scale-105 transition-transform">
                    <img src="{{ $toolImages[$tool->name] ?? asset('images/tools/default.png') }}"
                         alt="{{ $tool->name }}"
                         class="w-full h-40 object-cover rounded-lg mb-3 border-2 border-green-300 shadow"
                         onerror="this.onerror=null;this.src='https://via.placeholder.com/300x160?text=No+Image';">
                    <h3 class="text-xl font-bold mb-1 text-green-900">{{ $tool->name }}</h3>
                    <p class="text-gray-700 mb-3">{{ $tool->description }}</p>
                    <div class="flex justify-between items-center mb-3">
                        <span class="text-lg font-bold text-green-600">₹ {{ number_format($tool->price, 2) }}</span>
                        <span class="text-sm {{ $tool->stock > 0 ? 'text-green-500' : 'text-red-500' }}">
                            {{ $tool->stock > 0 ? 'In Stock' : 'Out of Stock' }}
                        </span>
                    </div>
                    @if($tool->stock > 0)
                        <form action="{{ route('tools.addToCart', $tool) }}" method="POST">
                            @csrf
                            <div class="flex space-x-2">
                                <input type="number" name="quantity" value="1" min="1" max="{{ $tool->stock }}"
                                    class="w-20 p-2 rounded bg-white border border-green-400 quantity-input">
                                <button type="submit" class="flex-1 bg-gradient-to-r from-green-400 to-green-600 text-white font-bold py-2 px-4 rounded add-to-cart-btn hover:from-green-600 hover:to-green-400 transition-colors">
                                    Add to Cart
                                </button>
                            </div>
                        </form>
                    @else
                        <button class="w-full py-2 px-4 rounded bg-gray-200 text-gray-400 cursor-not-allowed" disabled>
                            Out of Stock
                        </button>
                    @endif
                </div>
            @endif
        @endforeach
    </div>
</div>
@endsection
