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
            <div class="card bg-base-100 image-full w-96 shadow-xl p-6">
                <figure>
                    <img
                        src="https://img.daisyui.com/images/stock/photo-1606107557195-0e29a4b5b4aa.webp"
                        alt="Shoes" />
                </figure>

                <div class="card-body">
                    <h2 class="card-title">Te has logeado correctamente</h2>
                    <p>
                        Estás en la página de gestion de instituto
                    </p>
                </div>
            </div>
    @endguest
</x-layouts.layout>
