<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $wisata->nama }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    {{-- Gambar Full Width --}}
    <div class="w-screen h-[300px] md:h-[400px] overflow-hidden">
        <img src="{{ $wisata->gambar }}" alt="{{ $wisata->nama }}" class="w-full h-full object-cover">
    </div>

    <main class="min-h-screen bg-fuchsia-50 flex items-center justify-center">
        <section class="container mx-auto px-6 py-5 md:py-10">
            <div class="flex flex-col items-center gap-8">

                <div class="flex flex-col gap-5 items-center px-20 py-10">
                    <h1 class=" text-3xl font-bold ">

                        {{ $wisata->nama }}
                    </h1>
                    <p class="text-md">
                        {{ $wisata->deskripsi }}
                    </p>
                </div>
                @php
                    $youtubeEmbed = str_replace('watch?v=', 'embed/', $wisata->embed);
                @endphp

                <div class="w-full max-w-lg aspect-video rounded-xl overflow-hidden">
                    <iframe src="{{ $youtubeEmbed }}" width="100%" height="100%" frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen>
                    </iframe>
                </div>


                <div class="flex flex-col w-full h-auto gap-5 items-center px-6 md:px-20">
                    <h2 class="text-xl">Segera pesan Tiket Menuju {{ $wisata->nama }}</h2>
                    <a href="{{ route('pesanan.create', $wisata->id) }}"
                        class="flex items-center justify-center font-bold mt-4 bg-purple-400  cursor-pointer   hover:bg-purple-500 text-white py-2 px-8 rounded-lg transition-colors">
                        Pesan Tiket
                    </a>
                </div>
            </div>
        </section>
    </main>
</body>

</html>
