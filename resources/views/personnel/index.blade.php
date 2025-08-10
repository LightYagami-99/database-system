@extends('layouts.app')

@section('content')
<a href="{{ route('personnel.export.excel') }}" class="btn btn-success">Export to Excel</a>
<a href="{{ route('personnel.export.excel') }}" class="btn btn-success">📊 Export to Excel</a>
<a href="{{ route('personnel.export.pdf') }}" class="btn btn-danger">📝 Export to PDF</a>
<div class="max-w-7xl mx-auto p-6 bg-white rounded-lg shadow">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-bold">Personnel List</h1>
        <div class="space-x-2">
            <a href="{{ route('personnel.create') }}" class="bg-green-600 text-white px-3 py-2 rounded hover:bg-green-700">Add Personnel</a>
            <a href="{{ route('personnel.exportExcel') }}" class="bg-blue-600 text-white px-3 py-2 rounded hover:bg-blue-700">Export to Excel</a>
            <a href="{{ route('personnel.exportPDF') }}" class="bg-red-600 text-white px-3 py-2 rounded hover:bg-red-700">Export to PDF</a>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4 text-green-600 font-medium">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border border-gray-300">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border px-4 py-2">Photo</th>
                    <th class="border px-4 py-2">AFP No</th>
                    <th class="border px-4 py-2">Name</th>
                    <th class="border px-4 py-2">Rank</th>
                    <th class="border px-4 py-2">Sex</th>
                    <th class="border px-4 py-2">DOB</th>
                    <th class="border px-4 py-2">Contact</th>
                    <th class="border px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($personnel as $p)
                <a href="{{ route('personnel.exportCsv') }}" class="bg-green-600 text-white px-3 py-2 rounded hover:bg-green-700">
    Export to CSV
</a>
<a href="{{ route('personnel.exportPdf') }}" class="bg-red-600 text-white px-3 py-2 rounded hover:bg-red-700">
    Export to PDF
</a>
                <tr class="text-sm text-gray-800 hover:bg-gray-50">
                    <td class="border px-2 py-2 text-center">
                        @if($p->photo)
                            <img src="{{ asset('storage/photos/' . $p->photo) }}" alt="Photo" class="w-16 h-16 object-cover rounded mx-auto">
                        @else
                            <span class="text-gray-400 italic">No Photo</span>
                        @endif
                    </td>
                    <td class="border px-4 py-2">{{ $p->afp_no }}</td>
                    <td class="border px-4 py-2">{{ $p->last_name }}, {{ $p->first_name }} {{ $p->middle_name }}</td>
                    <td class="border px-4 py-2">{{ $p->rank }}</td>
                    <td class="border px-4 py-2">{{ $p->sex }}</td>
                    <td class="border px-4 py-2">{{ $p->birth_date }}</td>
                    <td class="border px-4 py-2">{{ $p->contact }}</td>
                    <td class="border px-4 py-2 space-x-1 text-center">
                        <a href="{{ route('personnel.edit', $p->id) }}" class="bg-yellow-500 text-white px-2 py-1 rounded text-xs">Edit</a>
                        <form action="{{ route('personnel.destroy', $p->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Delete this record?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-600 text-white px-2 py-1 rounded text-xs">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-gray-500 py-4">No personnel records found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
