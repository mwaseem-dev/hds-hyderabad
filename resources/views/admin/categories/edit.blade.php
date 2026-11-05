<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.categories.index') }}" class="text-xs font-bold text-teal-accent hover:underline">
                ← Back to Categories
            </a>
            <span class="text-gray-300">|</span>
            <h1 class="font-heading font-extrabold text-2xl text-charcoal">
                Edit Category: {{ $category->name }}
            </h1>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl p-6 sm:p-8 border border-gray-200 shadow-xs">
                <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="name" class="block font-heading font-bold text-xs uppercase tracking-wider text-charcoal mb-1.5">
                            Category Name <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}" required
                               class="w-full px-4 py-3 rounded-xl border border-gray-300 text-charcoal text-sm focus:border-teal-accent focus:ring-2 focus:ring-teal-accent/20">
                        @error('name')
                            <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="slug" class="block font-heading font-bold text-xs uppercase tracking-wider text-charcoal mb-1.5">
                            URL Slug
                        </label>
                        <input type="text" name="slug" id="slug" value="{{ old('slug', $category->slug) }}"
                               class="w-full px-4 py-3 rounded-xl border border-gray-300 text-charcoal text-sm font-mono focus:border-teal-accent focus:ring-2 focus:ring-teal-accent/20">
                        <span class="text-[11px] text-gray-400 mt-1 block">Used in public category URL: /shop/category/{slug}</span>
                        @error('slug')
                            <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block font-heading font-bold text-xs uppercase tracking-wider text-charcoal mb-1.5">
                            Category Banner / Thumbnail
                        </label>
                        @if ($category->imageUrl())
                            <div class="mb-3 flex items-center gap-3 p-3 bg-gray-50 rounded-xl border border-gray-200">
                                <img src="{{ $category->imageUrl() }}" alt="{{ $category->name }}" class="w-16 h-16 rounded-lg object-cover">
                                <div class="text-xs text-gray-500">
                                    <span class="font-bold text-charcoal block">Current file uploaded</span>
                                    <span>Upload a new image below to replace it.</span>
                                </div>
                            </div>
                        @endif
                        <input type="file" name="image" id="image" accept="image/jpeg,image/png,image/webp"
                               class="w-full px-3 py-2 rounded-xl border border-gray-300 text-charcoal text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-gray-100 file:text-charcoal hover:file:bg-gray-200">
                        <span class="text-[11px] text-gray-400 mt-1 block">Allowed formats: JPG, PNG, WEBP (Max 2 MB).</span>
                        @error('image')
                            <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 items-center">
                        <div>
                            <label for="sort_order" class="block font-heading font-bold text-xs uppercase tracking-wider text-charcoal mb-1.5">
                                Display Sort Order <span class="text-rose-500">*</span>
                            </label>
                            <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $category->sort_order) }}" min="0" required
                                   class="w-full px-4 py-3 rounded-xl border border-gray-300 text-charcoal text-sm focus:border-teal-accent focus:ring-2 focus:ring-teal-accent/20">
                            @error('sort_order')
                                <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:pt-6">
                            <label class="inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-teal-accent shadow-xs focus:ring-teal-accent">
                                <span class="ms-2 text-sm font-bold text-charcoal">Visible on public shop</span>
                            </label>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
                        <a href="{{ route('admin.categories.index') }}" class="px-5 py-2.5 rounded-xl text-xs font-bold text-gray-600 hover:bg-gray-100 transition">
                            Cancel
                        </a>
                        <button type="submit" class="px-6 py-2.5 rounded-xl font-heading font-extrabold text-xs uppercase tracking-wider bg-brand-yellow text-charcoal hover:bg-brand-yellow-hover shadow-xs transition">
                            Update Category
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

