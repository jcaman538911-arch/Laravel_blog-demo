<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit Blog Post</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f7fafc; /* A soft, light gray */
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen">
    <div class="container mx-auto p-8 md:p-12 max-w-lg bg-white rounded-2xl shadow-2xl border border-gray-200">
        <h1 class="text-4xl font-extrabold mb-8 text-center text-gray-900">Edit Blog Post</h1>

        {{-- The form action points to the blogs.update route and uses the PATCH method. --}}
        <form action="{{ route('blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('PATCH')

            <div>
                <label for="title" class="block text-base font-semibold text-gray-800 mb-2">Title</label>
                <input type="text" id="title" name="title" value="{{ old('title', $blog->title) }}" required class="mt-1 block w-full px-5 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-base transition-colors duration-200">
            </div>

            <div>
                <label for="content" class="block text-base font-semibold text-gray-800 mb-2">Content</label>
                <textarea id="content" name="content" rows="8" required class="mt-1 block w-full px-5 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-base transition-colors duration-200">{{ old('content', $blog->content) }}</textarea>
            </div>

            <div class="space-y-6">
                <label class="block text-base font-semibold text-gray-800">Current Image</label>
                @if($blog->image)
                    <img src="{{ asset('uploads/' . $blog->image) }}" alt="Blog Image" class="w-full h-auto rounded-lg shadow-md border border-gray-300">
                @else
                    <p class="text-gray-500">No Image</p>
                @endif
                <label for="image" class="block text-base font-semibold text-gray-800">Change Image</label>
                <input type="file" id="image" name="image" class="block w-full text-sm text-gray-600
                    file:mr-4 file:py-2 file:px-4
                    file:rounded-full file:border-0
                    file:text-sm file:font-semibold
                    file:bg-blue-50 file:text-blue-700
                    hover:file:bg-blue-100 transition-colors duration-200">
            </div>

            <button type="submit" class="w-full flex justify-center py-3 px-6 border border-transparent rounded-lg shadow-md text-base font-semibold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                Update Blog
            </button>
        </form>

        <div class="mt-8 text-center">
            <a href="{{ route('blogs.index') }}" class="text-base text-gray-600 hover:text-blue-500 font-medium transition-colors duration-200">Back to Blog List</a>
        </div>
    </div>
</body>
</html>
