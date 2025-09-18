<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Canis Boutique</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body>
    <x-navbar />
    
    <main>
        <section class="relative bg-cover bg-center h-[80vh]" style="background-image: url('/images/hero-dog-1.jpg');">
            <div class="absolute inset-0 bg-black/40"></div>
            <div class="relative z-10 flex items-center justify-center h-full text-center text-white px-6">
                <div>
                    <span class="bg-pink-600 text-white px-3 py-1 rounded-full text-sm">❤️ Cuidado profesional para tu mejor amigo</span>

                    <h1 class="mt-6 text-4xl md:text-6xl font-bold">
                        Bienvenido a <span class="text-pink-500">Canis Boutique</span>
                    </h1>

                    <p class="mt-4 max-w-2xl mx-auto text-lg">
                        Tu tienda de confianza donde encontrarás los mejores productos para tu mascota y servicios de peluquería profesional con todo el amor y cuidado que se merece.
                    </p>

                    <div class="mt-8 flex justify-center gap-4">
                        <a href="#peluqueria" class="bg-pink-600 hover:bg-pink-700 text-white px-6 py-3 rounded-lg shadow transition duration-300">
                            Reservar Peluquería
                        </a>
                        <a href="#productos" class="bg-white text-pink-600 hover:bg-gray-100 px-6 py-3 rounded-lg shadow transition duration-300">
                            Ver Productos
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <x-footer />

</body>
</html>






