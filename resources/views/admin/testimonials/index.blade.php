<x-admin-layout>
    <x-slot name="title">Manage Client Stories & Testimonials</x-slot>

    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold tracking-tight text-gray-900 dark:text-white">Client Stories & Testimonials</h1>
                <p class="text-sm text-gray-500 dark:text-zinc-400">Manage video testimonials, client reviews, ratings, and endorsements featured on the main page.</p>
            </div>
            <a href="{{ route('admin.testimonials.create') }}" class="inline-flex items-center justify-center space-x-2 bg-[#FF6A00] hover:bg-[#e65f00] text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition shadow-sm">
                <i data-lucide="plus-circle" class="w-4 h-4"></i>
                <span>Add Client Story</span>
            </a>
        </div>

        <!-- List Table -->
        <div class="bg-white dark:bg-zinc-900 rounded-2xl border border-gray-200 dark:border-zinc-800 shadow-sm overflow-hidden">
            <form action="{{ route('admin.testimonials.reorder') }}" method="POST">
                @csrf
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-gray-700 dark:text-zinc-300">
                        <thead class="text-xs font-bold text-gray-500 uppercase bg-gray-50 dark:bg-zinc-800/50">
                            <tr>
                                <th class="px-6 py-4 w-12 text-center">Sort</th>
                                <th class="px-6 py-4">Client / Brand</th>
                                <th class="px-6 py-4">Format / Media</th>
                                <th class="px-6 py-4">Rating</th>
                                <th class="px-6 py-4">Feedback Preview</th>
                                <th class="px-6 py-4 text-center">Status</th>
                                <th class="px-6 py-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-zinc-800">
                            @forelse($testimonials as $testimonial)
                                <tr class="hover:bg-gray-50/50 dark:hover:bg-zinc-850/30">
                                    <td class="px-6 py-4 text-center">
                                        <input type="hidden" name="orders[]" value="{{ $testimonial->id }}">
                                        <div class="text-gray-400 cursor-row-resize hover:text-gray-600 dark:hover:text-zinc-300">
                                            <i data-lucide="grip-vertical" class="w-4 h-4 mx-auto"></i>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center space-x-3">
                                            @if($testimonial->client_avatar)
                                                <img src="{{ asset($testimonial->client_avatar) }}" class="w-10 h-10 rounded-full object-cover border border-gray-200 dark:border-zinc-700" alt="" loading="lazy">
                                            @else
                                                <div class="w-10 h-10 rounded-full bg-[#FF6A00]/10 text-[#FF6A00] flex items-center justify-center font-bold text-xs uppercase">
                                                    {{ substr($testimonial->client_name, 0, 2) }}
                                                </div>
                                            @endif
                                            <div>
                                                <div class="font-semibold text-gray-900 dark:text-white flex items-center gap-1.5">
                                                    {{ $testimonial->client_name }}
                                                    @if($testimonial->is_featured)
                                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-amber-100 dark:bg-amber-950/60 text-amber-700 dark:text-amber-400">Featured</span>
                                                    @endif
                                                </div>
                                                <div class="text-xs text-gray-500 dark:text-zinc-400">
                                                    {{ $testimonial->client_role ? $testimonial->client_role . ' • ' : '' }}{{ $testimonial->client_company ?? 'Client' }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($testimonial->video_path)
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-medium bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800">
                                                <i data-lucide="video" class="w-3.5 h-3.5"></i>
                                                {{ strtoupper(pathinfo($testimonial->video_path, PATHINFO_EXTENSION)) ?: 'VIDEO' }} File
                                            </span>
                                        @elseif($testimonial->video_url)
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-medium bg-purple-50 dark:bg-purple-950/40 text-purple-700 dark:text-purple-400 border border-purple-200 dark:border-purple-800">
                                                <i data-lucide="play-circle" class="w-3.5 h-3.5"></i>
                                                {{ ucfirst($testimonial->video_platform ?? 'Link') }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-medium bg-gray-100 dark:bg-zinc-800 text-gray-600 dark:text-zinc-400">
                                                <i data-lucide="quote" class="w-3 h-3"></i>
                                                Quote Only
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex text-amber-400">
                                            @for($i=1; $i<=5; $i++)
                                                <i data-lucide="star" class="w-3.5 h-3.5 {{ $i <= $testimonial->rating ? 'fill-current' : 'text-gray-200 dark:text-zinc-800' }}"></i>
                                            @endfor
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-gray-500 dark:text-zinc-400 max-w-xs truncate" title="{{ $testimonial->feedback }}">
                                        {{ $testimonial->feedback }}
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @if($testimonial->is_active ?? true)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 dark:bg-green-900/40 text-green-700 dark:text-green-300">Active</span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 dark:bg-zinc-800 text-gray-600 dark:text-zinc-400">Hidden</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end space-x-3">
                                            <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="p-1.5 text-gray-500 hover:text-emerald-600 dark:text-zinc-400 dark:hover:text-emerald-400 transition rounded-lg hover:bg-gray-100 dark:hover:bg-zinc-800" title="Edit">
                                                <i data-lucide="edit-3" class="w-4 h-4"></i>
                                            </a>
                                            <button type="button" onclick="event.preventDefault(); if(confirm('Are you sure you want to delete this testimonial?')) { const f = document.getElementById('global-delete-form'); f.action = '{{ route('admin.testimonials.destroy', $testimonial) }}'; f.submit(); }" class="p-1.5 text-gray-500 hover:text-rose-600 transition rounded-lg hover:bg-gray-100 dark:hover:bg-zinc-800" title="Delete">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center text-gray-500 dark:text-zinc-550">
                                        <i data-lucide="message-square" class="w-12 h-12 mx-auto text-gray-300 dark:text-zinc-700 mb-3"></i>
                                        <p class="font-medium text-base">No client stories or testimonials found</p>
                                        <p class="text-xs text-gray-400 mt-1">Click "Add Client Story" to create your first video review or quote.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($testimonials->isNotEmpty())
                    <div class="px-6 py-4 bg-gray-50 dark:bg-zinc-800/20 border-t border-gray-100 dark:border-zinc-850 flex items-center justify-between">
                        <p class="text-xs text-gray-500 dark:text-zinc-400">Drag or rearrange items to update their display sequence on the homepage.</p>
                        <button type="submit" class="bg-zinc-900 hover:bg-zinc-850 text-white dark:bg-white dark:hover:bg-zinc-100 dark:text-zinc-900 text-xs font-semibold px-4 py-2 rounded-lg transition shadow-sm">
                            Save Sort Order
                        </button>
                    </div>
                @endif
            </form>
        </div>
    </div>

    <!-- Hidden global form for delete actions to prevent nested forms -->
    <form id="global-delete-form" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>
</x-admin-layout>
