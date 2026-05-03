<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Admin — All Users</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <table class="w-full text-sm text-left border rounded shadow">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2">Name</th>
                        <th class="px-4 py-2">Email</th>
                        <th class="px-4 py-2">Registered</th>
                        <th class="px-4 py-2">Total Events</th>
                        <th class="px-4 py-2">University Event</th>
                        <th class="px-4 py-2">Competition</th>
                        <th class="px-4 py-2">Workshops</th>
                        <th class="px-4 py-2">Talk</th>
                        <th class="px-4 py-2">Conference</th>
                        <th class="px-4 py-2">Seminar</th>
                        <th class="px-4 py-2">Other</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                    <tr class="border-t hover:bg-gray-50">
                        <td class="px-4 py-2">{{ $user['name'] }}</td>
                        <td class="px-4 py-2">{{ $user['email'] }}</td>
                        <td class="px-4 py-2">{{ $user['registered'] }}</td>
                        <td class="px-4 py-2 font-bold">{{ $user['total_events'] }}</td>
                        <td class="px-4 py-2">{{ $user['university_events'] }}</td>
                        <td class="px-4 py-2">{{ $user['competitions'] }}</td>
                        <td class="px-4 py-2">{{ $user['workshops'] }}</td>
                        <td class="px-4 py-2">{{ $user['talks'] }}</td>
                        <td class="px-4 py-2">{{ $user['conferences'] }}</td>
                        <td class="px-4 py-2">{{ $user['seminars'] }}</td>
                        <td class="px-4 py-2">{{ $user['others'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>