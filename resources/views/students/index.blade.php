<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            @if (auth()->user()->role === 'admin')
                <a href="{{ route('students.create') }}"
                   class="bg-orange-600 hover:bg-orange-500 text-white font-semibold py-2 px-4 rounded-lg shadow-lg shadow-orange-300/50 transition duration-200 ease-in-out">
                    Add New Student
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-lg rounded-lg p-6 border-l-4 border-orange-500">
                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-200 rounded-lg">
                        <thead class="bg-orange-100 text-gray-700">
                            <tr>
                                <th class="px-4 py-2 text-left">ID</th>
                                <th class="px-4 py-2 text-left">Name</th>
                                <th class="px-4 py-2 text-left">Email</th>
                                <th class="px-4 py-2 text-left">Age</th>
                                <th class="px-4 py-2 text-left">Address</th>
                                <th class="px-4 py-2 text-left">Course</th>
                                <th class="px-4 py-2 text-left">Status</th>
                                @if(auth()->user()->role === 'admin')
                                    <th class="px-4 py-2 text-left">Actions</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="text-gray-600">
                            @forelse ($students as $student)
                                <tr class="hover:bg-orange-50 transition">
                                    <td class="py-2 px-4 border-b">{{ $student->id }}</td>
                                    <td class="py-2 px-4 border-b">{{ $student->name }}</td>
                                    <td class="py-2 px-4 border-b">{{ $student->email }}</td>
                                    <td class="py-2 px-4 border-b">{{ $student->age }}</td>
                                    <td class="py-2 px-4 border-b">{{ $student->address ?? 'N/A' }}</td>
                                    <td class="py-2 px-4 border-b">{{ $student->course ?? 'N/A' }}</td>
                                    <td class="py-2 px-4 border-b">
                                        <span class="px-2 py-1 rounded text-xs {{ $student->status ? 'bg-green-200 text-green-800' : 'bg-red-200 text-red-800' }}">
                                            {{ $student->status ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    @if(auth()->user()->role === 'admin')
                                        <td class="py-2 px-4 border-b">
                                            <a href="{{ route('students.edit', $student) }}"
                                               class="bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-1 px-3 rounded mr-2 transition duration-150 ease-in-out">
                                                Edit
                                            </a>
                                            <form action="{{ route('students.destroy', $student) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="bg-red-500 hover:bg-red-600 text-white font-semibold py-1 px-3 rounded transition duration-150 ease-in-out">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="py-6 text-center text-gray-500 italic">
                                        No students found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
