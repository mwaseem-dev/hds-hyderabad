<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.products.index') }}" class="text-xs font-bold text-teal-accent hover:underline">
                ← Back to Products
            </a>
            <span class="text-gray-300">|</span>
            <h1 class="font-heading font-extrabold text-2xl text-charcoal">
                Edit Product: {{ $product->name }}
            </h1>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl p-6 sm:p-8 border border-gray-200 shadow-xs">
                <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PATCH')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <!-- Category Select -->
                        <div>
                            <label for="category_id" class="block font-heading font-bold text-xs uppercase tracking-wider text-charcoal mb-1.5">
                                Category <span class="text-rose-500">*</span>
                            </label>
                            <select name="category_id" id="category_id" required
                                    class="w-full px-3 py-2.5 rounded-xl border border-gray-300 text-charcoal text-sm font-semibold focus:border-teal-accent focus:ring-2 focus:ring-teal-accent/20">
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ (string) old('category_id', $product->category_id) === (string) $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Price -->
                        <div>
                            <label for="price" class="block font-heading font-bold text-xs uppercase tracking-wider text-charcoal mb-1.5">
                                Price in PKR (Optional)
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400 text-xs font-bold">
                                    Rs.
                                </span>
                                <input type="number" step="0.01" min="0" max="99999999.99" name="price" id="price"
                                       value="{{ old('price', $product->price) }}"
                                       placeholder="Leave empty for 'Price on request'"
                                       class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-300 text-charcoal text-sm font-bold focus:border-teal-accent focus:ring-2 focus:ring-teal-accent/20">
                            </div>
                            <span class="text-[11px] text-gray-400 mt-1 block">Leave empty to display "Price on request".</span>
                            @error('price')
                                <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Name -->
                    <div>
                        <label for="name" class="block font-heading font-bold text-xs uppercase tracking-wider text-charcoal mb-1.5">
                            Product Name <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" required
                               class="w-full px-4 py-3 rounded-xl border border-gray-300 text-charcoal text-sm focus:border-teal-accent focus:ring-2 focus:ring-teal-accent/20">
                        @error('name')
                            <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Slug -->
                    <div>
                        <label for="slug" class="block font-heading font-bold text-xs uppercase tracking-wider text-charcoal mb-1.5">
                            URL Slug
                        </label>
                        <input type="text" name="slug" id="slug" value="{{ old('slug', $product->slug) }}"
                               class="w-full px-4 py-3 rounded-xl border border-gray-300 text-charcoal text-sm font-mono focus:border-teal-accent focus:ring-2 focus:ring-teal-accent/20">
                        <span class="text-[11px] text-gray-400 mt-1 block">Public URL: /shop/{slug}</span>
                        @error('slug')
                            <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block font-heading font-bold text-xs uppercase tracking-wider text-charcoal mb-1.5">
                            Product Description (Optional)
                        </label>
                        <textarea name="description" id="description" rows="4"
                                  class="w-full px-4 py-3 rounded-xl border border-gray-300 text-charcoal text-sm focus:border-teal-accent focus:ring-2 focus:ring-teal-accent/20">{{ old('description', $product->description) }}</textarea>
                        @error('description')
                            <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Image with preview -->
                    <div>
                        <label class="block font-heading font-bold text-xs uppercase tracking-wider text-charcoal mb-1.5">
                            Product Image
                        </label>
                        @if ($product->imageUrl())
                            <div class="mb-3 flex items-center gap-3 p-3 bg-gray-50 rounded-xl border border-gray-200">
                                <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="w-16 h-16 rounded-lg object-cover">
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

                    <!-- Toggles: In Stock & Is Active -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-gray-100">
                        <label class="inline-flex items-center cursor-pointer p-3 rounded-xl bg-gray-50 border border-gray-100">
                            <input type="checkbox" name="in_stock" value="1" {{ old('in_stock', $product->in_stock) ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-emerald-600 shadow-xs focus:ring-emerald-500">
                            <div class="ms-3">
                                <span class="text-sm font-bold text-charcoal block">In Stock</span>
                                <span class="text-[11px] text-gray-500">Enables the WhatsApp order button</span>
                            </div>
                        </label>

                        <label class="inline-flex items-center cursor-pointer p-3 rounded-xl bg-gray-50 border border-gray-100">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-teal-accent shadow-xs focus:ring-teal-accent">
                            <div class="ms-3">
                                <span class="text-sm font-bold text-charcoal block">Visible to Public</span>
                                <span class="text-[11px] text-gray-500">Shows on public shop and category pages</span>
                            </div>
                        </label>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
                        <a href="{{ route('admin.products.index') }}" class="px-5 py-2.5 rounded-xl text-xs font-bold text-gray-600 hover:bg-gray-100 transition">
                            Cancel
                        </a>
                        <button type="submit" class="px-6 py-2.5 rounded-xl font-heading font-extrabold text-xs uppercase tracking-wider bg-brand-yellow text-charcoal hover:bg-brand-yellow-hover shadow-xs transition">
                            Update Product
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

