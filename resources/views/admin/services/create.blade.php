<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.services.index') }}" class="text-xs font-bold text-teal-accent hover:underline">
                ← Back to Services
            </a>
            <span class="text-gray-300">|</span>
            <h1 class="font-heading font-extrabold text-2xl text-charcoal">
                Create Delivery Service
            </h1>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl p-6 sm:p-8 border border-gray-200 shadow-xs">
                <form action="{{ route('admin.services.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <div>
                        <label for="title" class="block font-heading font-bold text-xs uppercase tracking-wider text-charcoal mb-1.5">
                            Service Title <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="title" id="title" value="{{ old('title') }}" required
                               placeholder="e.g. Midnight Medicine Express"
                               class="w-full px-4 py-3 rounded-xl border border-gray-300 text-charcoal text-sm focus:border-teal-accent focus:ring-2 focus:ring-teal-accent/20">
                        @error('title')
                            <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="description" class="block font-heading font-bold text-xs uppercase tracking-wider text-charcoal mb-1.5">
                            Detailed Description <span class="text-rose-500">*</span>
                        </label>
                        <textarea name="description" id="description" rows="4" required
                                  placeholder="Describe how the service works and what customers can expect..."
                                  class="w-full px-4 py-3 rounded-xl border border-gray-300 text-charcoal text-sm focus:border-teal-accent focus:ring-2 focus:ring-teal-accent/20">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 items-center">
                        <div>
                            <label for="sort_order" class="block font-heading font-bold text-xs uppercase tracking-wider text-charcoal mb-1.5">
                                Display Sort Order <span class="text-rose-500">*</span>
                            </label>
                            <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', 1) }}" min="0" required
                                   class="w-full px-4 py-3 rounded-xl border border-gray-300 text-charcoal text-sm focus:border-teal-accent focus:ring-2 focus:ring-teal-accent/20">
                            @error('sort_order')
                                <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:pt-6">
                            <label class="inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-teal-accent shadow-xs focus:ring-teal-accent">
                                <span class="ms-2 text-sm font-bold text-charcoal">Show on public website</span>
                            </label>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
                        <a href="{{ route('admin.services.index') }}" class="px-5 py-2.5 rounded-xl text-xs font-bold text-gray-600 hover:bg-gray-100 transition">
                            Cancel
                        </a>
                        <button type="submit" class="px-6 py-2.5 rounded-xl font-heading font-extrabold text-xs uppercase tracking-wider bg-brand-yellow text-charcoal hover:bg-brand-yellow-hover shadow-xs transition">
                            Create Service
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

