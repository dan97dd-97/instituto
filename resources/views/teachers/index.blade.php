<x-layouts.layout>
    <x-crud
        resource="teachers"
        :rows="$teachers"
        :fields="$fields"
        :table="$table"
    />
    @if(session('success'))
        <div id="flash-message"
             class="fixed top-5 left-1/2 transform -translate-x-1/2 bg-green-500 text-white px-6 py-3 rounded-xl shadow-lg z-50">
            {{ session('success') }}
        </div>

        <script>
            setTimeout(() => {
                document.getElementById('flash-message').style.display = 'none';
            }, 3000); // desaparece a los 3 segundos
        </script>
    @endif
</x-layouts.layout>
