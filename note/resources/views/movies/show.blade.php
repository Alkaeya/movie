@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100 py-12 px-6 flex justify-center items-center">
    <div class="w-full max-w-5xl bg-white rounded-2xl shadow-xl overflow-hidden flex flex-col">

        {{-- Hero Section --}}
        <div class="relative bg-gradient-to-b from-gray-900 via-gray-800 to-black text-white py-12 px-8 text-center">
            <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1517602302552-471fe67acf66?fit=crop&w=1600&q=80')] bg-cover bg-center opacity-30"></div>
            <div class="relative z-10">
                <h1 class="text-4xl font-extrabold mb-2">{{ $movie->title }}</h1>
                @if($movie->genre)
                    <p class="text-gray-300 italic text-lg">
                        {{ ucfirst($movie->genre) }} • {{ $movie->release_year ?? 'Unknown Year' }}
                    </p>
                @endif
            </div>
        </div>

        {{-- Movie Details Card --}}
        <div class="p-10 bg-gray-50 flex flex-col lg:flex-row gap-10">
            
            {{-- Poster --}}
            <div class="flex-shrink-0 mx-auto lg:mx-0">
                @if($movie->poster)
                    <img src="{{ $movie->poster }}" 
                         alt="{{ $movie->title }} Poster" 
                         class="w-56 h-80 object-cover rounded-xl border border-gray-300 shadow-md">
                @else
                    <div class="w-56 h-80 flex items-center justify-center bg-gray-200 text-gray-500 border border-gray-300 rounded-xl">
                        🎬 No Poster
                    </div>
                @endif
            </div>

            {{-- Details --}}
            <div class="flex-1 flex flex-col justify-between">
                <div class="space-y-6">

                    {{-- Rating --}}
                    <div>
                        <p class="font-semibold text-gray-700 mb-1">⭐ Rating</p>
                        <div class="text-yellow-500 text-xl">
                            @for ($i = 1; $i <= 5; $i++)
                                {!! $i <= $movie->rating ? '★' : '<span class="text-gray-300">★</span>' !!}
                            @endfor
                            <span class="text-gray-600 text-sm ml-2">({{ $movie->rating }}/5)</span>
                        </div>
                    </div>

                    {{-- Review --}}
                    <div>
                        <p class="font-semibold text-gray-700 mb-1">💬 Review</p>
                        <div class="bg-white border border-gray-200 rounded-md p-4 shadow-sm text-gray-800 leading-relaxed">
                            {{ $movie->review }}
                        </div>
                    </div>

                    {{-- Metadata --}}
                    <div class="text-sm text-gray-600 border-t border-gray-200 pt-3">
                        <p>📅 Created: {{ $movie->created_at->format('M d, Y') }}</p>
                        @if($movie->updated_at != $movie->created_at)
                            <p>✏️ Updated: {{ $movie->updated_at->format('M d, Y') }}</p>
                        @endif
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="mt-8 flex flex-col sm:flex-row gap-3">
                    <a href="{{ route('movies.index') }}" 
                       class="flex-1 text-center bg-gray-200 text-gray-800 px-6 py-3 rounded-md font-semibold hover:bg-gray-300 transition">
                        ← Back to List
                    </a>
                    <a href="{{ route('movies.edit', $movie->id) }}" 
                       class="flex-1 text-center bg-blue-600 text-white px-6 py-3 rounded-md font-semibold hover:bg-blue-700 transition">
                        ✏️ Edit Movie
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
