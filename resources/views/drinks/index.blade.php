<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DrinkCards</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
    }

    h1 {
      font-family: 'Playfair Display', serif;
    }
  </style>
</head>

<body class="bg-amber-50">
  <div class="container mx-auto px-4 py-12 max-w-6xl">
    <div class="text-center mb-12">
      <h1 class="text-6xl font-bold text-orange-800 mb-3">
        DrinkCards
      </h1>
      <p class="text-orange-600 text-lg">Descubre tu cóctel perfecto</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
      @foreach ($drinks as $drink)
      <div class="rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-1" style="background-color: #FFF4E6;">
        <img src="{{ $drink['image'] }}"
          alt="{{ $drink['name'] }}"
          class="w-full h-56 object-cover">

        <div class="p-6">
          <h2 class="text-2xl font-bold text-gray-800 mb-4 border-b-2 border-orange-400 pb-2">
            {{ $drink['name'] }}
          </h2>

          <div class="space-y-2 mb-5">
            <div class="flex items-center text-sm">
              <span class="w-24 text-orange-700 font-semibold">Categoría:</span>
              <span class="text-gray-700">{{ $drink['category'] }}</span>
            </div>
            <div class="flex items-center text-sm">
              <span class="w-24 text-orange-700 font-semibold">Alcohol:</span>
              <span class="text-gray-700">{{ $drink['alcoholic'] }}</span>
            </div>
            <div class="flex items-center text-sm">
              <span class="w-24 text-orange-700 font-semibold">Vaso:</span>
              <span class="text-gray-700">{{ $drink['glass'] }}</span>
            </div>
          </div>

          <div class="mb-5">
            <h3 class="font-bold text-orange-800 mb-2 text-sm uppercase tracking-wide">
              Ingredientes
            </h3>
            <ul class="space-y-1">
              @foreach ($drink['ingredients'] as $ing)
              <li class="text-sm text-gray-700 flex items-start">
                <span class="text-orange-500 mr-2 mt-1">▪</span>
                <span>{{ $ing }}</span>
              </li>
              @endforeach
            </ul>
          </div>

          <div>
            <h3 class="font-bold text-orange-800 mb-2 text-sm uppercase tracking-wide">
              Preparación
            </h3>
            <p class="text-sm text-gray-600 leading-relaxed">
              {{ $drink['instructions'] }}
            </p>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</body>

</html>