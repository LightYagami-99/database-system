@extends('layouts.app')

@section('content')
<img src="{{ asset('images/' . $personnel->photo) }}" width="100">
<div class="max-w-5xl mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-4">Edit Personnel Record</h2>

    <form action="{{ route('personnel.update', $personnel->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Example Fields (Add more from your screenshot as needed) -->
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block">Name</label>
                <input type="text" name="name" value="{{ $personnel->name }}" class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block">Rank</label>
                <input type="text" name="rank" value="{{ $personnel->rank }}" class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block">Sex</label>
                <select name="sex" class="w-full border rounded p-2">
                    <option value="Male" {{ $personnel->sex === 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ $personnel->sex === 'Female' ? 'selected' : '' }}>Female</option>
                </select>
            </div>

            <div>
                <label class="block">Date of Birth</label>
                <input type="date" name="birthdate" value="{{ $personnel->birthdate }}" class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block">Image (Leave blank to keep current)</label>
                <input type="file" name="image" class="w-full border rounded p-2">
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Update Record</button>
            <a href="{{ route('personnel.index') }}" class="ml-4 text-gray-600 hover:underline">Back</a>
        </div>
    </form>
</div>
@endsection
