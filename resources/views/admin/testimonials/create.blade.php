<x-admin-layout>
    <x-slot name="title">Add Client Story / Testimonial</x-slot>

    <div class="max-w-3xl mx-auto space-y-6">
        <!-- Header -->
        <div class="flex items-center space-x-2 text-sm text-gray-500 dark:text-zinc-400">
            <a href="{{ route('admin.testimonials.index') }}" class="hover:underline">Client Stories</a>
            <span>/</span>
            <span class="text-gray-900 dark:text-white font-semibold">New Story</span>
        </div>

        <div>
            <h1 class="text-3xl font-bold tracking-tight text-gray-900 dark:text-white">Create Client Story</h1>
            <p class="text-sm text-gray-500 dark:text-zinc-400">Add a client video review, endorsement, or testimonial quote to feature on the homepage.</p>
        </div>

        @if ($errors->any())
            <div class="p-4 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-900 text-rose-700 dark:text-rose-300 text-sm">
                <p class="font-semibold mb-1">Please fix the following issues:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Card -->
        <div class="bg-white dark:bg-zinc-900 rounded-2xl border border-gray-200 dark:border-zinc-800 shadow-sm p-6 lg:p-8">
            <form method="POST" action="{{ route('admin.testimonials.store') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- Basic Client Information -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- Client Name -->
                    <div class="space-y-2">
                        <label for="client_name" class="text-sm font-semibold text-gray-700 dark:text-zinc-300">
                            Client Name <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="client_name" id="client_name" value="{{ old('client_name') }}" placeholder="e.g. Rajesh Sen" required
                               class="w-full bg-gray-50 dark:bg-zinc-800 border border-gray-300 dark:border-zinc-700 rounded-xl px-4 py-2.5 text-sm focus:ring-[#FF6A00] focus:border-[#FF6A00]">
                    </div>

                    <!-- Company / Brand -->
                    <div class="space-y-2">
                        <label for="client_company" class="text-sm font-semibold text-gray-700 dark:text-zinc-300">
                            Company / Brand Name
                        </label>
                        <input type="text" name="client_company" id="client_company" value="{{ old('client_company') }}" placeholder="e.g. Himalayan Leisure Resorts"
                               class="w-full bg-gray-50 dark:bg-zinc-800 border border-gray-300 dark:border-zinc-700 rounded-xl px-4 py-2.5 text-sm focus:ring-[#FF6A00] focus:border-[#FF6A00]">
                    </div>

                    <!-- Client Role / Designation -->
                    <div class="space-y-2">
                        <label for="client_role" class="text-sm font-semibold text-gray-700 dark:text-zinc-300">
                            Designation / Role
                        </label>
                        <input type="text" name="client_role" id="client_role" value="{{ old('client_role') }}" placeholder="e.g. Managing Director & Founder"
                               class="w-full bg-gray-50 dark:bg-zinc-800 border border-gray-300 dark:border-zinc-700 rounded-xl px-4 py-2.5 text-sm focus:ring-[#FF6A00] focus:border-[#FF6A00]">
                    </div>

                    <!-- Rating -->
                    <div class="space-y-2">
                        <label for="rating" class="text-sm font-semibold text-gray-700 dark:text-zinc-300">
                            Rating <span class="text-rose-500">*</span>
                        </label>
                        <select name="rating" id="rating" required
                                class="w-full bg-gray-50 dark:bg-zinc-800 border border-gray-300 dark:border-zinc-700 rounded-xl px-4 py-2.5 text-sm focus:ring-[#FF6A00] focus:border-[#FF6A00]">
                            <option value="5" {{ old('rating', 5) == 5 ? 'selected' : '' }}>⭐⭐⭐⭐⭐ 5 Stars (Exceptional)</option>
                            <option value="4" {{ old('rating') == 4 ? 'selected' : '' }}>⭐⭐⭐⭐ 4 Stars (Very Good)</option>
                            <option value="3" {{ old('rating') == 3 ? 'selected' : '' }}>⭐⭐⭐ 3 Stars (Good)</option>
                            <option value="2" {{ old('rating') == 2 ? 'selected' : '' }}>⭐⭐ 2 Stars</option>
                            <option value="1" {{ old('rating') == 1 ? 'selected' : '' }}>⭐ 1 Star</option>
                        </select>
                    </div>
                </div>

                <!-- Feedback / Review Quote -->
                <div class="space-y-2">
                    <label for="feedback" class="text-sm font-semibold text-gray-700 dark:text-zinc-300">
                        Feedback / Testimonial Quote <span class="text-rose-500">*</span>
                    </label>
                    <textarea name="feedback" id="feedback" rows="4" placeholder="Share what the client said about KKSB Studios' creative production, communication, or results..." required
                              class="w-full bg-gray-50 dark:bg-zinc-800 border border-gray-300 dark:border-zinc-700 rounded-xl px-4 py-2 text-sm focus:ring-[#FF6A00] focus:border-[#FF6A00]">{{ old('feedback') }}</textarea>
                </div>

                <!-- Client Avatar -->
                <div class="space-y-2">
                    <label for="client_avatar" class="text-sm font-semibold text-gray-700 dark:text-zinc-300">
                        Client Avatar / Profile Photo
                    </label>
                    <input type="file" name="client_avatar" id="client_avatar" accept="image/*"
                           class="w-full bg-gray-50 dark:bg-zinc-800 border border-gray-300 dark:border-zinc-700 rounded-xl px-4 py-2 text-sm text-gray-500 dark:text-zinc-400 file:mr-4 file:py-1 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-zinc-900 file:text-white dark:file:bg-zinc-700">
                    <p class="text-xs text-gray-500 dark:text-zinc-500">JPG, PNG, or WebP up to 5MB. Will be automatically optimized.</p>
                </div>

                <!-- VIDEO SECTION -->
                <div class="p-5 rounded-2xl bg-[#FAFAFA] dark:bg-zinc-800/40 border border-gray-200 dark:border-zinc-800 space-y-4">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-[#FF6A00]/10 text-[#FF6A00] flex items-center justify-center">
                            <i data-lucide="video" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-gray-900 dark:text-white">Video Testimonial (Optional)</h3>
                            <p class="text-xs text-gray-500 dark:text-zinc-400">Upload a video clip (.mov, .mp4, etc.) or provide an external video link.</p>
                        </div>
                    </div>

                    <!-- Video File Upload (MOV, MP4, etc.) -->
                    <div class="space-y-2">
                        <label for="video_file" class="text-sm font-semibold text-gray-700 dark:text-zinc-300">
                            Upload Video File <span class="text-xs font-normal text-emerald-600 dark:text-emerald-400 font-mono">(MOV, MP4, WebM, AVI, MKV)</span>
                        </label>
                        <input type="file" name="video_file" id="video_file" accept="video/quicktime,video/mp4,video/webm,video/x-msvideo,video/x-matroska,.mov,.mp4,.webm,.avi,.mkv"
                               class="w-full bg-white dark:bg-zinc-800 border border-gray-300 dark:border-zinc-700 rounded-xl px-4 py-2.5 text-sm text-gray-500 dark:text-zinc-400 file:mr-4 file:py-1.5 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#FF6A00] file:text-white hover:file:bg-[#e65f00] file:cursor-pointer">
                        <p class="text-xs text-gray-500 dark:text-zinc-400">
                            Allows Apple QuickTime (.mov), MP4, or any standard video format (up to 200MB).
                        </p>
                    </div>

                    <!-- Video Poster / Thumbnail -->
                    <div class="space-y-2">
                        <label for="thumbnail" class="text-sm font-semibold text-gray-700 dark:text-zinc-300">
                            Custom Video Poster / Thumbnail (Optional)
                        </label>
                        <input type="file" name="thumbnail" id="thumbnail" accept="image/*"
                               class="w-full bg-white dark:bg-zinc-800 border border-gray-300 dark:border-zinc-700 rounded-xl px-4 py-2 text-sm text-gray-500 dark:text-zinc-400 file:mr-4 file:py-1 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-zinc-900 file:text-white dark:file:bg-zinc-700">
                        <p class="text-xs text-gray-500 dark:text-zinc-400">Cover image displayed before the video is played. If left blank, client avatar or a studio gradient will be used.</p>
                    </div>

                    <!-- External Video URL (Alternative) -->
                    <div class="space-y-2 pt-2 border-t border-gray-200 dark:border-zinc-700">
                        <label for="video_url" class="text-sm font-semibold text-gray-700 dark:text-zinc-300">
                            Or External Video Link (YouTube / Vimeo / Web Stream)
                        </label>
                        <input type="url" name="video_url" id="video_url" value="{{ old('video_url') }}" placeholder="https://www.youtube.com/watch?v=... or https://vimeo.com/..."
                               class="w-full bg-white dark:bg-zinc-800 border border-gray-300 dark:border-zinc-700 rounded-xl px-4 py-2.5 text-sm focus:ring-[#FF6A00] focus:border-[#FF6A00]">
                    </div>
                </div>

                <!-- Toggles -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                    <label class="flex items-center space-x-3 p-3.5 rounded-xl border border-gray-200 dark:border-zinc-800 bg-gray-50/50 dark:bg-zinc-800/30 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-[#FF6A00] focus:ring-[#FF6A00] h-4 w-4">
                        <div>
                            <span class="text-sm font-semibold text-gray-800 dark:text-zinc-200 block">Active Status</span>
                            <span class="text-xs text-gray-500 dark:text-zinc-400">Visible on the public homepage</span>
                        </div>
                    </label>

                    <label class="flex items-center space-x-3 p-3.5 rounded-xl border border-gray-200 dark:border-zinc-800 bg-gray-50/50 dark:bg-zinc-800/30 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}
                               class="rounded border-gray-300 text-[#FF6A00] focus:ring-[#FF6A00] h-4 w-4">
                        <div>
                            <span class="text-sm font-semibold text-gray-800 dark:text-zinc-200 block">Featured Highlight</span>
                            <span class="text-xs text-gray-500 dark:text-zinc-400">Showcase with featured badge and spotlight priority</span>
                        </div>
                    </label>
                </div>

                <!-- Form Buttons -->
                <div class="flex items-center justify-end space-x-3 pt-6 border-t border-gray-100 dark:border-zinc-800">
                    <a href="{{ route('admin.testimonials.index') }}" class="px-5 py-2.5 border border-gray-300 dark:border-zinc-700 hover:bg-gray-100 dark:hover:bg-zinc-800 rounded-xl text-sm font-medium transition text-gray-700 dark:text-zinc-300">
                        Cancel
                    </a>
                    <button type="submit" class="bg-[#FF6A00] hover:bg-[#e65f00] text-white font-semibold text-sm px-6 py-2.5 rounded-xl transition shadow-sm flex items-center gap-2">
                        <i data-lucide="check" class="w-4 h-4"></i>
                        <span>Save Client Story</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
