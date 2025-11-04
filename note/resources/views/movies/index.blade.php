@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100 flex flex-col">

    {{-- Navigation Bar --}}
    <nav class="bg-white shadow-md sticky top-0 z-20">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                🎬 <span>MovieVerse</span>
            </h1>
            <div class="flex items-center gap-4">
                <a href="{{ route('movies.create') }}" 
                   class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition">➕ Add Movie</a>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-6 py-10 flex flex-col lg:flex-row gap-8">
        
        {{-- Sidebar Filters --}}
        <aside class="lg:w-1/4 bg-white border border-gray-200 rounded-xl shadow-sm p-5 h-fit">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">🎯 Filters</h2>
            <form method="GET" action="{{ route('movies.index') }}" class="flex flex-col gap-4">

                <input type="text" name="search" placeholder="🔍 Search title..."
                       value="{{ request('search') }}"
                       class="border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600 transition">

                <select name="genre"
                        class="border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600 transition">
                    <option value="">🎭 All Genres</option>
                    @foreach($genres as $genre)
                        <option value="{{ $genre }}" {{ request('genre') == $genre ? 'selected' : '' }}>
                            {{ ucfirst($genre) }}
                        </option>
                    @endforeach
                </select>

                <select name="sort"
                        class="border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600 transition">
                    <option value="">↕️ Sort By</option>
                    <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest</option>
                    <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest</option>
                    <option value="highest" {{ request('sort') == 'highest' ? 'selected' : '' }}>Highest Rated</option>
                    <option value="lowest" {{ request('sort') == 'lowest' ? 'selected' : '' }}>Lowest Rated</option>
                </select>

                <button class="bg-blue-600 text-white py-2 rounded-md font-semibold hover:bg-blue-700 transition">
                    Apply Filters
                </button>
            </form>
        </aside>

        {{-- Main Content --}}
        <main class="flex-1">
            {{-- Hero Banner --}}
            <div class="relative bg-gradient-to-r from-blue-700 via-indigo-800 to-gray-900 rounded-xl overflow-hidden mb-10 text-white shadow-lg">
                <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1524985069026-dd778a71c7b4?fit=crop&w=1920&q=80')] bg-cover bg-center opacity-30"></div>
                <div class="relative z-10 py-14 px-8 text-center">
                    <h2 class="text-4xl font-extrabold mb-3">Explore & Review Movies</h2>
                    <p class="text-gray-200 max-w-2xl mx-auto">Rate, critique, and keep track of all your favorite films in one place. Your movie universe awaits!</p>
                </div>
            </div>

            {{-- Movie Grid --}}
            @if($movies->count() > 0)
                <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    @foreach($movies as $movie)
                    <div class="group bg-white rounded-xl overflow-hidden shadow-lg hover:shadow-2xl transition duration-300 relative">

                        {{-- Poster --}}
                        @if($movie->poster)
                            <img src="{{ $movie->poster }}" alt="{{ $movie->title }}" 
                                 class="w-full h-64 object-cover group-hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="w-full h-64 bg-gray-300 flex items-center justify-center text-gray-600 text-lg">
                                🎞️ No Poster
                            </div>
                        @endif

                        {{-- Movie Info --}}
                        <div class="p-5">
                            <h3 class="text-xl font-bold text-gray-800 truncate">{{ $movie->title }}</h3>
                            <p class="text-sm text-gray-500 mb-2">{{ ucfirst($movie->genre ?? 'Unknown') }} • {{ $movie->release_year ?? 'N/A' }}</p>

                            {{-- Rating --}}
                            <div class="flex items-center text-yellow-400 mb-2">
                                @for ($i = 1; $i <= 5; $i++)
                                    {!! $i <= $movie->rating ? '★' : '<span class="text-gray-300">★</span>' !!}
                                @endfor
                                <span class="text-gray-500 text-xs ml-2">({{ $movie->rating }}/5)</span>
                            </div>

                            {{-- Review Snippet --}}
                            <p class="text-gray-700 text-sm line-clamp-3">{{ Str::limit($movie->review, 100, '...') }}</p>

                            {{-- Buttons --}}
                            <div class="mt-4 flex gap-2">
                                <a href="{{ route('movies.show', $movie->id) }}" 
                                   class="flex-1 bg-blue-600 text-white py-2 rounded-md text-center hover:bg-blue-700 transition">View</a>
                                <a href="{{ route('movies.edit', $movie->id) }}" 
                                   class="flex-1 bg-yellow-500 text-white py-2 rounded-md text-center hover:bg-yellow-600 transition">Edit</a>
                                <form action="{{ route('movies.destroy', $movie->id) }}" method="POST" 
                                      onsubmit="return confirm('Are you sure you want to delete this movie?')" class="flex-1">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="w-full bg-red-600 text-white py-2 rounded-md hover:bg-red-700 transition">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                {{-- Empty State --}}
                <div class="text-center py-20 bg-white border border-gray-200 rounded-xl shadow-sm">
                    <p class="text-gray-600 text-lg mb-2">🎥 No movies found</p>
                    <p class="text-gray-500">Try adjusting filters or 
                        <a href="{{ route('movies.create') }}" class="text-blue-600 hover:underline font-medium">add a new one</a>.
                    </p>
                </div>
            @endif
        </main>
    </div>
</div>
@endsection
