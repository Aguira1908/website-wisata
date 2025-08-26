<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <main>
        <section id="popular-destinations" class="py-16 bg-white">
            <div class="container mx-auto px-4">
                <div class="text-center mb-12">
                    <h2 class="text-4xl font-bold text-gray-800 mb-4">
                        Destinasi Populer
                    </h2>
                    <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                        Jelajahi tempat-tempat menakjubkan yang paling diminati
                        wisatawan di seluruh Indonesia
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ($wisatas as $wisata)
                        <div key={idx}
                            class="card-hover flex flex-col justify-around bg-white rounded-2xl shadow-lg overflow-hidden">

                            <div class="relative h-48">
                                <img class="w-full h-full object-cover" src={{ $wisata->gambar }}
                                    alt={{ $wisata->nama }} {{-- // alt={dest.name} --}} />
                                <div
                                    class="absolute top-4 right-4 bg-white rounded-full px-3 py-1 text-sm font-semibold text-[#f093fb]">
                                    {{ $wisata->rating }}⭐
                                </div>
                            </div>


                            <div class="p-6 ">
                                <h3 class="text-xl font-bold text-gray-800 mb-2">
                                    {{ $wisata->nama }}
                                </h3>
                                <p class="text-gray-600 text-sm mb-3  line-clamp-3">
                                    {{ $wisata->deskripsi }}
                                </p>

                                <div class="flex items-center justify-between">
                                    <span class="text-2xl font-bold text-purple-400">
                                        Rp {{ number_format($wisata->harga, 0, ',', '.') }}
                                    </span>
                                    <span class="text-sm text-gray-500">
                                        /orang
                                    </span>
                                </div>

                                <div class="flex flex-col">
                                    <a class="py-2 mt-2 font-bold hover:text-blue-500"
                                        href="{{ route('wisata.detail', $wisata->id) }}">
                                        Lihat Detail
                                    </a>

                                    <a href="{{ route('pesanan.create', $wisata->id) }}"
                                        class="w-full flex items-center justify-center font-bold mt-4 bg-purple-400  cursor-pointer   hover:bg-purple-500 text-white py-2 rounded-lg transition-colors">
                                        Pesan Tiket
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach



                </div>
            </div>

        </section>
    </main>
</body>

</html>
