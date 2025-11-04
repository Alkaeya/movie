@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100 py-12 px-6 flex justify-center items-center">
    <div class="w-full max-w-5xl bg-white rounded-2xl shadow-xl overflow-hidden flex flex-col lg:flex-row">

        {{-- Left Section: Dark Cinematic Banner --}}
        <div class="lg:w-1/2 relative bg-gradient-to-b from-gray-900 via-gray-800 to-black text-white p-10 flex flex-col justify-center">
            <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1505685296765-3a2736de412f?fit=crop&w=1600&q=80')] bg-cover bg-center opacity-40"></div>
            <div class="relative z-10">
                <h1 class="text-4xl font-extrabold mb-4 leading-tight">✏️ Edit Movie Review</h1>
                <p class="text-gray-200 text-lg mb-6">Update your thoughts, adjust the rating, or refresh your movie details anytime.</p>
                <a href="{{ route('movies.index') }}" 
                   class="inline-block bg-white text-gray-900 font-semibold px-6 py-3 rounded-md hover:bg-gray-200 transition">
                   ← Back to Movie List
                </a>
            </div>
        </div>

        {{-- Right Section: Edit Form --}}
        <div class="lg:w-1/2 p-10">
            <h2 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-2">🎞️ Update Details</h2>

            <form action="{{ route('movies.update', $movie->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                {{-- Title --}}
                <div>
                    <label for="title" class="block mb-1 font-semibold text-gray-700">
                        Movie Title <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="title" id="title"
                           value="{{ old('title', $movie->title) }}"
                           maxlength="255"
                           class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-blue-600 focus:outline-none transition"
                           placeholder="Enter movie title" required>
                    @error('title')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Genre (readonly) --}}
                @if(!empty($movie->genre))
                <div>
                    <label class="block mb-1 font-semibold text-gray-700">Genre</label>
                    <input type="text" value="{{ ucfirst($movie->genre) }}"
                           class="w-full border border-gray-200 bg-gray-50 rounded-md px-4 py-2 text-gray-600 cursor-not-allowed"
                           readonly>
                </div>
                @endif

                {{-- Rating --}}
                <div>
                    <label for="rating" class="block mb-1 font-semibold text-gray-700">
                        Rating (1–5) <span class="text-red-500">*</span>
                    </label>
                    <select name="rating" id="rating"
                            class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-blue-600 focus:outline-none transition"
                            required>
                        @for ($i = 1; $i <= 5; $i++)
                            <option value="{{ $i }}" {{ old('rating', $movie->rating) == $i ? 'selected' : '' }}>
                                {{ $i }} Star{{ $i > 1 ? 's' : '' }}
                            </option>
                        @endfor
                    </select>
                    @error('rating')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Review --}}
                <div>
                    <label for="review" class="block mb-1 font-semibold text-gray-700">
                        Review <span class="text-red-500">*</span>
                    </label>
                    <textarea name="review" id="review" rows="5" maxlength="500"
                              class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-blue-600 focus:outline-none transition resize-none"
                              required>{{ old('review', $movie->review) }}</textarea>
                    <div class="flex justify-between text-sm text-gray-500 mt-1">
                        <span id="charCount">0 / 500</span>
                        <span id="charFeedback" class="hidden text-red-500 font-medium">Character limit reached!</span>
                    </div>
                    @error('review')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Poster Preview --}}
                @if($movie->poster)
                <div class="text-center">
                    <p class="text-sm text-gray-600 mb-2">Current Poster:</p>
                    <img src="{{ $movie->poster }}" alt="Poster"
                         class="w-40 h-60 object-cover rounded-md border border-gray-300 mx-auto shadow-sm">
                </div>
                @endif

                {{-- Buttons --}}
                <div class="flex flex-col sm:flex-row gap-3 pt-4">
                    <a href="{{ route('movies.index') }}"
                       class="flex-1 text-center bg-gray-200 text-gray-800 px-6 py-3 rounded-md font-semibold hover:bg-gray-300 transition">
                        ← Cancel
                    </a>
                    <button type="submit"
                            class="flex-1 bg-blue-600 text-white px-6 py-3 rounded-md font-semibold hover:bg-blue-700 transition">
                        💾 Update Review
                    </button>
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

function updateCharCount() {
    const len = review.value.length;
    charCount.textContent = `${len} / 500`;
    if (len >= 500) {
        charCount.classList.add('text-red-500');
        charFeedback.classList.remove('hidden');
    } else {
        charCount.classList.remove('text-red-500');
        charFeedback.classList.add('hidden');
    }
}
review.addEventListener('input', updateCharCount);
updateCharCount();
</script>
@endsection
