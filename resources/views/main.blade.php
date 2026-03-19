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
                        <p class="mb-5">{{ date("H:i:s") }}</p>
                        <h2>Número generado <span class="text-3xl text-red-100">{{$numero}}</span></h2>
                        <button class="btn btn-primary">Empieza</button>
                    </div>
                </div>
            </div>
        </div>
    @endguest

    @auth
        <div class="container mx-auto px-6 py-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach(config("resources") as $resource => $data)
                    <x-card
                        :label="'Ver ' . $resource"
                        :img="asset('/images/' . $resource . '.jpeg')"
                        :title="'Gestión de ' . $resource"
                        :description="'Vamos a ver un Crud de los ' . $resource"
                        :ref='route("crud.index", ["resource" => $resource])'
                    />
                @endforeach
            </div>
        </div>
    @endauth
</x-layouts.layout>
