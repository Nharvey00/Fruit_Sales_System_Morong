<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Fruit Products
        </h2>
    </x-slot>

    <div style="padding: 20px">

        @if(session('success'))
            <p style="color: green">{{ session('success') }}</p>
        @endif

        <a href="{{ route('fruits.create') }}">+ Add New Fruit</a>

        <table border="1" cellpadding="8" width="100%">
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price/kg</th>
                <th>Stock</th>
                <th>Available</th>
                <th>Actions</th>
            </tr>
            @foreach($fruits as $fruit)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $fruit->name }}</td>
                <td>{{ $fruit->category }}</td>
                <td>₱{{ $fruit->price_per_kilo }}</td>
                <td>{{ $fruit->stock }}</td>
                <td>{{ $fruit->availability ? 'Yes' : 'No' }}</td>
                <td>
                    <a href="{{ route('fruits.show', $fruit) }}">View</a>
                    <a href="{{ route('fruits.edit', $fruit) }}">Edit</a>
                    <form action="{{ route('fruits.destroy', $fruit) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Delete?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </table>

    </div>
</x-app-layout>