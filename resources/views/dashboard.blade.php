<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Welcome Section --}}
            <div class="bg-white shadow-lg rounded-lg p-6 border-l-4 border-orange-500">
                <h1 class="text-2xl font-bold text-gray-800 mb-2">
                    Welcome to the Student System!
                </h1>
                <p class="text-gray-600">
                    Manage student records and monitor system activities efficiently.
                </p>
            </div>

            {{-- Role Section --}}
            @if(auth()->user()->role === 'admin' || auth()->user()->role === 'teacher')
                <div class="bg-white shadow-lg rounded-lg p-6 border-l-4 border-orange-500">
                    <p class="text-gray-700">
                        You are logged in as <strong class="text-orange-600">{{ auth()->user()->role }}</strong>.
                    </p>

                    <a href="{{ route('students.index') }}"
                       class="mt-4 inline-block bg-orange-600 hover:bg-orange-500 text-white font-semibold py-2 px-5 rounded-lg shadow-lg shadow-orange-300/50 transition duration-200 ease-in-out">
                        View Students
                    </a>
                </div>
            @else
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg shadow-sm">
                    <strong>Access Denied</strong> — Student dashboard restricted.
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
