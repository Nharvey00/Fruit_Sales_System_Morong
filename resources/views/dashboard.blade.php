<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div style="padding: 20px">
        <h3>Welcome! Choose a module:</h3>
        <br>
        <a href="{{ route('fruits.index') }}">Fruits</a> |
        <a href="{{ route('reports.index') }}">Reports</a>
    </div>
</x-app-layout>