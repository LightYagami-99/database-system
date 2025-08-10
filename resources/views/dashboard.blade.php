<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
        {{ __('Dashboard') }}
    </h2>
  </x-slot>

  <div class="p-6 max-w-7xl mx-auto">

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
      <div class="bg-blue-600 text-white p-4 rounded-2xl shadow">
        <h2 class="text-lg">Total Personnel</h2>
        <p class="text-3xl font-bold mt-2">{{ $totalPersonnel }}</p>
      </div>
      <div class="bg-green-600 text-white p-4 rounded-2xl shadow">
        <h2 class="text-lg">Units</h2>
        <p class="text-3xl font-bold mt-2">{{ $totalUnits }}</p>
      </div>
      <div class="bg-yellow-500 text-white p-4 rounded-2xl shadow">
        <h2 class="text-lg">Today's Uploads</h2>
        <p class="text-3xl font-bold mt-2">{{ $recentUploads }}</p>
      </div>
      <div class="bg-red-600 text-white p-4 rounded-2xl shadow">
        <h2 class="text-lg">Pending Updates</h2>
        <p class="text-3xl font-bold mt-2">{{ $pendingUpdates }}</p>
      </div>
    </div>

    {{-- Recent Personnel Table --}}
    <div class="bg-white shadow rounded-lg overflow-hidden">
      <div class="px-6 py-4 border-b bg-gray-100 text-lg font-semibold">Recent Entries</div>
      <table class="min-w-full">
        <thead class="bg-gray-200 text-gray-600">
          <tr>
            <th class="py-2 px-4 text-left">Name</th>
            <th class="py-2 px-4 text-left">Rank</th>
            <th class="py-2 px-4 text-left">Date Assigned</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($recentPersonnel as $person)
          <tr class="border-t">
            <td class="py-2 px-4">{{ $person->name }}</td>
            <td class="py-2 px-4">{{ $person->rank }}</td>
            <td class="py-2 px-4">{{ $person->date_of_assignment }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>

  </div>
</x-app-layout>
