@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100 py-12 px-6 flex justify-center items-center">
    <div class="w-full max-w-5xl bg-white rounded-2xl shadow-xl overflow-hidden flex flex-col lg:flex-row">

        {{-- Left Section: Cinematic Poster Banner --}}
        <div class="lg:w-1/2 relative bg-gradient-to-b from-black via-gray-900 to-gray-800 text-white p-10 flex flex-col justify-center">
            <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1497032205916-ac775f0649ae?fit=crop&w=1600&q=80')] bg-cover bg-center opacity-40"></div>
            <div class="relative z-10">
                <h1 class="text-4xl font-extrabold mb-4 leading-tight">🎥 Add Your Favorite Movie</h1>
                <p class="text-gray-200 text-lg mb-6">Submit your movie review, rate it, and help others discover hidden gems and classics alike.</p>
                <a href="{{ route('movies.index') }}" 
                   class="inline-block bg-white text-gray-900 font-semibold px-6 py-3 rounded-md hover:bg-gray-200 transition">
                   ← Back to Movie List
                </a>
            </div>
        </div>

        {{-- Right Section: Movie Form --}}
        <div class="lg:w-1/2 p-10">
            <h2 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-2">📝 Movie Details</h2>

            <form action="{{ route('movies.store') }}" method="POST" autocomplete="off" class="space-y-5">
                @csrf

                {{-- Title --}}
                <div>
                    <label class="block mb-1 font-semibold text-gray-700">Title <span class="text-red-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title') }}"
                           class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-blue-600 focus:outline-none transition"
                           placeholder="Enter movie title" required>
                    @error('title')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Genre --}}
                <div>
                    <label class="block mb-1 font-semibold text-gray-700">Genre</label>
                    <select name="genre"
                            class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-blue-600 focus:outline-none transition">
                        <option value="">Select Genre</option>
                        <option>Action</option>
                        <option>Drama</option>
                        <option>Comedy</option>
                        <option>Romance</option>
                        <option>Thriller</option>
                        <option>Horror</option>
                        <option>Science Fiction</option>
                    </select>
                    @error('genre')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Release Year --}}
                <div>
                    <label class="block mb-1 font-semibold text-gray-700">Release Year</label>
                    <input type="number" name="release_year" min="1880" max="{{ date('Y') }}"
                           value="{{ old('release_year') }}"
                           class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-blue-600 focus:outline-none transition"
                           placeholder="e.g., 2024">
                    @error('release_year')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Poster URL --}}
                <div>
                    <label class="block mb-1 font-semibold text-gray-700">Poster URL</label>
                    <input type="url" name="poster" value="{{ old('poster') }}"
                           class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-blue-600 focus:outline-none transition"
                           placeholder="https://example.com/poster.jpg">
                    @error('poster')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Rating --}}
                <div>
                    <label class="block mb-1 font-semibold text-gray-700">Rating (1–5) <span class="text-red-500">*</span></label>
                    <input type="number" name="rating" min="1" max="5" value="{{ old('rating') }}"
                           class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-blue-600 focus:outline-none transition"
                           placeholder="e.g., 4" required>
                    @error('rating')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Review --}}
                <div>
                    <label class="block mb-1 font-semibold text-gray-700">Review <span class="text-red-500">*</span></label>
                    <textarea name="review" id="review" rows="4" maxlength="500" required
                              class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-blue-600 focus:outline-none transition"
                              placeholder="Write your review here...">{{ old('review') }}</textarea>
                    <div class="flex justify-between items-center mt-1 text-sm text-gray-500">
                        <span id="charCount">0 / 500</span>
                        <span id="charFeedback" class="hidden text-red-500 font-medium">Character limit reached!</span>
                    </div>
                    @error('review')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Buttons --}}
                <div class="pt-4 flex gap-3">
                    <button type="submit"
                            class="flex-1 bg-blue-600 text-white px-6 py-3 rounded-md font-semibold hover:bg-blue-700 transition">
                        💾 Save Movie
                    </button>
                    <a href="{{ route('movies.index') }}"
                       class="flex-1 text-center bg-gray-200 text-gray-800 px-6 py-3 rounded-md font-semibold hover:bg-gray-300 transition">
                        ← Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Character Counter Script --}}
<script>
const review = document.getElementById('review');
const charCount = document.getElementById('charCount');
const charFeedback = document.getElementById('charFeedback');

review.addEventListener('input', () => {
    const length = review.value.length;
    charCount.textContent = `${length} / 500`;
    if (length >= 500) {
        charCount.classList.add('text-red-500');
        charFeedback.classList.remove('hidden');
    } else {
        charCount.classList.remove('text-red-500');
        charFeedback.classList.add('hidden');
    }
});
</script>
@endsection
