<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Fruit
        </h2>
    </x-slot>

    <div style="padding: 20px">

        @if($errors->any())
            @foreach($errors->all() as $error)
                <p style="color: red">{{ $error }}</p>
            @endforeach
        @endif

        <form action="{{ route('fruits.update', $fruit) }}" method="POST">
            @csrf
            @method('PUT')

            Name: <input type="text" name="name" value="{{ old('name', $fruit->name) }}"><br><br>

            Category: <input type="text" name="category" value="{{ old('category', $fruit->category) }}"><br><br>

            Price/kg: <input type="number" step="0.01" name="price_per_kilo" value="{{ old('price_per_kilo', $fruit->price_per_kilo) }}"><br><br>

            Stock: <input type="number" name="stock" value="{{ old('stock', $fruit->stock) }}"><br><br>

            Description: <textarea name="description">{{ old('description', $fruit->description) }}</textarea><br><br>

            Availability:
            <select name="availability">
                <option value="1" {{ old('availability', $fruit->availability) == '1' ? 'selected' : '' }}>Available</option>
                <option value="0" {{ old('availability', $fruit->availability) == '0' ? 'selected' : '' }}>Not Available</option>
            </select><br><br>

            <button type="submit">Update</button>
            <a href="{{ route('fruits.index') }}">Cancel</a>
        </form>

    </div>
</x-app-layout>