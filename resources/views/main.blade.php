<x-layouts.layout>
    @guest
        <div
            class="hero min-h-full"
            style="background-image: url(https://img.daisyui.com/images/stock/photo-1507358522600-9f71e620c44e.webp);"
        >
            <div class="hero-overlay"></div>
            <div class="glass">
            <div class="hero-content text-neutral-content text-center">
                <div class="max-w-md">
                    <h1 class="mb-5 text-5xl font-bold">Hola</h1>
                    <p class="mb-5">
                        {{date("H:m:s")}}</p>
                    <h2>Número generado <span class="text-3xl text-red-100  ">{{$numero}}</h2>

                    <button class="btn btn-primary">Empieza</button>
                </div>
                </div>
            </div>
        </div>
    @endguest
    @auth
            <div class="card w-96 rounded-xl shadow-lg bg-blue-100 border border-blue-300">
                <div class="card-body">
                    <h2 class="card-title text-blue-800 font-bold">Te has logeado correctamente</h2>
                    <p class="text-blue-700">Estás en la página de gestión de instituto</p>
                    <div class="card-actions justify-end">
                        <!-- Aquí puedes poner botones si quieres -->
                    </div>
                </div>
            </div>
    @endguest
</x-layouts.layout>
