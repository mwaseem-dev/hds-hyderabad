<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.categories.index') }}" class="text-xs font-extrabold text-brand-sky-deep hover:underline">
                ← Back to Categories
            </a>
            <span class="text-sky-200">|</span>
            <h1 class="font-heading font-extrabold text-2xl text-slate-900">
                Edit Category: {{ $category->name }}
            </h1>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl p-6 sm:p-8 border-2 border-sky-100 shadow-sm">
                <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="name" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1.5">
                            Category Name <span class="text-brand-red">*</span>
                        </label>
                        <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}" required
                               class="w-full px-4 py-3 rounded-xl border border-sky-200 text-slate-900 text-sm focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25">
                        @error('name')
                            <p class="text-brand-red text-xs font-bold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="slug" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1.5">
                            URL Slug
                        </label>
                        <input type="text" name="slug" id="slug" value="{{ old('slug', $category->slug) }}"
                               class="w-full px-4 py-3 rounded-xl border border-sky-200 text-slate-900 text-sm font-mono focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25">
                        <span class="text-[11px] text-slate-400 mt-1 block">Used in public category URL: /shop/category/{slug}</span>
                        @error('slug')
                            <p class="text-brand-red text-xs font-bold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1.5">
                            Category Banner / Thumbnail
                        </label>
                        @if ($category->imageUrl())
                            <div class="mb-3 flex items-center gap-3 p-3 bg-brand-sky-light/50 rounded-xl border border-sky-100">
                                <img src="{{ $category->imageUrl() }}" alt="{{ $category->name }}" class="w-16 h-16 rounded-lg object-cover border border-sky-100">
                                <div class="text-xs text-slate-500">
                                    <span class="font-bold text-slate-900 block">Current file uploaded</span>
                                    <span>Upload a new image below to replace it.</span>
                                </div>
                            </div>
                        @endif
                        <input type="file" name="image" id="image" accept="image/jpeg,image/png,image/webp"
                               class="w-full px-3 py-2 rounded-xl border border-sky-200 text-slate-900 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-heading file:font-extrabold file:bg-brand-sky-tint file:text-brand-sky-deep hover:file:bg-sky-200">
                        <span class="text-[11px] text-slate-400 mt-1 block">Allowed formats: JPG, PNG, WEBP (Max 2 MB).</span>
                        @error('image')
                            <p class="text-brand-red text-xs font-bold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 items-center">
                        <div>
                            <label for="sort_order" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1.5">
                                Display Sort Order <span class="text-brand-red">*</span>
                            </label>
                            <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $category->sort_order) }}" min="0" required
                                   class="w-full px-4 py-3 rounded-xl border border-sky-200 text-slate-900 text-sm focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25">
                            @error('sort_order')
                                <p class="text-brand-red text-xs font-bold mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:pt-6">
                            <label class="inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }}
                                       class="rounded border-sky-300 text-brand-sky-deep shadow-xs focus:ring-brand-sky">
                                <span class="ms-2 text-sm font-bold text-slate-800">Visible on public shop</span>
                            </label>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-sky-100 flex items-center justify-end gap-3">
                        <a href="{{ route('admin.categories.index') }}" class="px-5 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:bg-sky-50 transition">
                            Cancel
                        </a>
                        <button type="submit" class="px-6 py-2.5 rounded-xl font-heading font-extrabold text-xs uppercase tracking-wider bg-brand-yellow text-slate-900 hover:bg-brand-yellow-hover shadow-sm transition">
                            Update Category
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

