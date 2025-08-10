@extends('layouts.app')

@section('content')
<img src="{{ asset('images/' . $personnel->photo) }}" width="100">

<div class="max-w-7xl mx-auto p-6 bg-white rounded-lg shadow-md">
    <h1 class="text-2xl font-bold mb-4">Add Personnel</h1>

    <form method="POST" action="{{ route('personnel.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- AFP No and Rank -->
            <div>
                <label for="afp_no" class="block font-medium">AFP No</label>
                <input type="text" name="afp_no" class="w-full border px-3 py-1 rounded" required>
            </div>
            <div>
                <label for="rank" class="block font-medium">Rank</label>
                <input type="text" name="rank" class="w-full border px-3 py-1 rounded">
            </div>

            <!-- Names -->
            <div>
                <label for="first_name" class="block font-medium">First Name</label>
                <input type="text" name="first_name" class="w-full border px-3 py-1 rounded" required>
            </div>
            <div>
                <label for="middle_name" class="block font-medium">Middle Name</label>
                <input type="text" name="middle_name" class="w-full border px-3 py-1 rounded">
            </div>
            <div>
                <label for="last_name" class="block font-medium">Last Name</label>
                <input type="text" name="last_name" class="w-full border px-3 py-1 rounded" required>
            </div>
            <div>
                <label for="suffix" class="block font-medium">Suffix</label>
                <input type="text" name="suffix" class="w-full border px-3 py-1 rounded">
            </div>

            <!-- Gender and DOB -->
            <div>
                <label for="sex" class="block font-medium">Sex</label>
                <select name="sex" class="w-full border px-3 py-1 rounded">
                    <option>Male</option>
                    <option>Female</option>
                </select>
            </div>
            <div>
                <label for="birth_date" class="block font-medium">Birth Date</label>
                <input type="date" name="birth_date" class="w-full border px-3 py-1 rounded">
            </div>

            <!-- Others -->
            <div>
                <label for="age" class="block font-medium">Age</label>
                <input type="number" name="age" class="w-full border px-3 py-1 rounded">
            </div>
            <div>
                <label for="contact" class="block font-medium">Contact</label>
                <input type="text" name="contact" class="w-full border px-3 py-1 rounded">
            </div>
            <div>
                <label for="marital_status" class="block font-medium">Marital Status</label>
                <input type="text" name="marital_status" class="w-full border px-3 py-1 rounded">
            </div>
            <div>
                <label for="ethnic_group" class="block font-medium">Ethnic Group</label>
                <input type="text" name="ethnic_group" class="w-full border px-3 py-1 rounded">
            </div>
            <div>
                <label for="religion" class="block font-medium">Religion</label>
                <input type="text" name="religion" class="w-full border px-3 py-1 rounded">
            </div>
            <div>
                <label for="blood_type" class="block font-medium">Blood Type</label>
                <input type="text" name="blood_type" class="w-full border px-3 py-1 rounded">
            </div>

            <!-- Image Upload -->
            <div>
                <label for="photo" class="block font-medium">Upload Photo</label>
                <input type="file" name="photo" id="photo" onchange="previewPhoto(this)" class="w-full border px-3 py-1 rounded">
                <img id="photoPreview" class="mt-2 w-32 h-32 object-cover rounded border hidden" />
            </div>
        </div>

        <div class="mt-6">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Save</button>
        </div>
    </form>
</div>

<script>
    function previewPhoto(input) {
        const preview = document.getElementById('photoPreview');
        const file = input.files[0];
        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('hidden');
        }
    }
</script>
@endsection
