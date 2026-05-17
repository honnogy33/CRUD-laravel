<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Details</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-slate-50 via-blue-50 to-slate-50 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-2xl mx-auto">
            <!-- Header with Breadcrumb -->
            <div class="mb-8">
                <div class="flex items-center text-sm text-gray-600 mb-4">
                    <a href="{{ route('students.index') }}" class="text-blue-600 hover:text-blue-800 transition-colors">Students</a>
                    <svg class="w-4 h-4 mx-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                    <span class="text-gray-900 font-medium">{{ $student->name }}</span>
                </div>
                <h1 class="text-4xl font-bold text-gray-900">Student Details</h1>
                <p class="text-gray-600 text-sm mt-1">View and manage student information</p>
            </div>
            
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
                <div class="space-y-6">
                    <!-- ID -->
                    <div class="pb-6 border-b border-gray-100 last:border-0 last:pb-0">
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">ID</label>
                        <p class="text-lg text-gray-900 font-medium">#{{ $student->id }}</p>
                    </div>
                    
                    <!-- Name -->
                    <div class="pb-6 border-b border-gray-100 last:border-0 last:pb-0">
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Full Name</label>
                        <p class="text-lg text-gray-900 font-medium">{{ $student->name }}</p>
                    </div>
                    
                    <!-- Email -->
                    <div class="pb-6 border-b border-gray-100 last:border-0 last:pb-0">
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Email Address</label>
                        <a href="mailto:{{ $student->email }}" class="text-lg text-blue-600 hover:text-blue-800 font-medium transition-colors break-all">{{ $student->email }}</a>
                    </div>
                    
                    <!-- Age -->
                    <div class="pb-6 border-b border-gray-100 last:border-0 last:pb-0">
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Age</label>
                        <p class="text-lg text-gray-900 font-medium">{{ $student->age }} years</p>
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="mt-8 pt-8 border-t border-gray-200 flex flex-col sm:flex-row gap-3">
                    <a href="{{ route('students.edit', $student->id) }}" class="flex-1 inline-flex items-center justify-center gap-2 bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-semibold py-3 px-6 rounded-lg transition-all duration-200 shadow-md hover:shadow-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        Edit Student
                    </a>
                    <a href="{{ route('students.index') }}" class="flex-1 inline-flex items-center justify-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-800 font-semibold py-3 px-6 rounded-lg transition-all duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Back to List
                    </a>
                    <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="flex-1" data-form-confirm="Delete {{ $student->name }} permanently? This action cannot be undone.">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white font-semibold py-3 px-6 rounded-lg transition-all duration-200 shadow-md hover:shadow-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
