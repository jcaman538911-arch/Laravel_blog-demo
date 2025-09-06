<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Blog List</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body {
            font-family: 'Inter', sans-serif;
            background-color: #e5e7eb; /* A darker gray for the background */
        }
    </style>
</head>
<body>
    <div class="container mx-auto p-6 md:p-12">
        <div class="flex flex-col md:flex-row justify-between items-center mb-10">
            <h1 class="text-4xl font-extrabold text-gray-900 mb-4 md:mb-0">Blog Posts</h1>
            <a href="{{ route('blogs.create') }}" class="inline-block px-6 py-3 text-base font-semibold text-white bg-blue-600 rounded-lg shadow-md hover:bg-blue-700 transition-colors duration-200">
                Create New Blog
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative mb-6" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($blogs as $blog)
                <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-shadow duration-300 overflow-hidden">
                    @if($blog->image)
                        <img src="{{ asset('uploads/' . $blog->image) }}" alt="{{ $blog->title }} image" class="w-full h-48 object-cover">
                    @endif
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $blog->title }}</h3>
                        <p class="text-gray-600 mb-4 text-sm">{{ Str::limit($blog->content, 100) }}</p>
                        <div class="flex justify-end space-x-2">
                            <a href="{{ route('blogs.edit', $blog->id) }}" class="inline-block px-4 py-2 text-sm font-medium text-blue-700 bg-blue-100 rounded-lg hover:bg-blue-200 transition-colors duration-200">
                                Edit
                            </a>
                            <form action="{{ route('blogs.destroy', $blog->id) }}" method="POST" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-block px-4 py-2 text-sm font-medium text-red-700 bg-red-100 rounded-lg hover:bg-red-200 transition-colors duration-200">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>
