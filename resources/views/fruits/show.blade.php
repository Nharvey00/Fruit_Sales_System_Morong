<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Fruit Details
        </h2>
    </x-slot>

    <div style="padding: 20px">

        <p><strong>Name:</strong> {{ $fruit->name }}</p>
        <p><strong>Category:</strong> {{ $fruit->category }}</p>
        <p><strong>Price/kg:</strong> ₱{{ $fruit->price_per_kilo }}</p>
        <p><strong>Stock:</strong> {{ $fruit->stock }}</p>
        <p><strong>Description:</strong> {{ $fruit->description }}</p>
        <p><strong>Availability:</strong> {{ $fruit->availability ? 'Available' : 'Not Available' }}</p>

        <br>
        <a href="{{ route('fruits.edit', $fruit) }}">Edit</a> |
        <a href="{{ route('fruits.index') }}">Back</a>

    </div>
</x-app-layout>