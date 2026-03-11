<x-layouts.layout>
    <x-resource-table
        :resource="'students'"
        :campos="['name'=>'Nombre','email'=>'Email','year'=>'Año','dni'=>'DNI']"
        :filas="$students"
    />
</x-layouts.layout>
