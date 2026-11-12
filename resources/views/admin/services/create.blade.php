<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.services.index') }}" class="text-xs font-extrabold text-brand-sky-deep hover:underline">
                ← Back to Services
            </a>
            <span class="text-sky-200">|</span>
            <h1 class="font-heading font-extrabold text-2xl text-slate-900">
                Create Delivery Service
            </h1>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl p-6 sm:p-8 border-2 border-sky-100 shadow-sm">
                <form action="{{ route('admin.services.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <div>
                        <label for="title" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1.5">
                            Service Title <span class="text-brand-red">*</span>
                        </label>
                        <input type="text" name="title" id="title" value="{{ old('title') }}" required
                               placeholder="e.g. Midnight Medicine Express"
                               class="w-full px-4 py-3 rounded-xl border border-sky-200 text-slate-900 text-sm focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25">
                        @error('title')
                            <p class="text-brand-red text-xs font-bold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="description" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1.5">
                            Detailed Description <span class="text-brand-red">*</span>
                        </label>
                        <textarea name="description" id="description" rows="4" required
                                  placeholder="Describe how the service works and what customers can expect..."
                                  class="w-full px-4 py-3 rounded-xl border border-sky-200 text-slate-900 text-sm focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-brand-red text-xs font-bold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 items-center">
                        <div>
                            <label for="sort_order" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1.5">
                                Display Sort Order <span class="text-brand-red">*</span>
                            </label>
                            <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', 1) }}" min="0" required
                                   class="w-full px-4 py-3 rounded-xl border border-sky-200 text-slate-900 text-sm focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25">
                            @error('sort_order')
                                <p class="text-brand-red text-xs font-bold mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:pt-6">
                            <label class="inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                                       class="rounded border-sky-300 text-brand-sky-deep shadow-xs focus:ring-brand-sky">
                                <span class="ms-2 text-sm font-bold text-slate-800">Show on public website</span>
                            </label>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-sky-100 flex items-center justify-end gap-3">
                        <a href="{{ route('admin.services.index') }}" class="px-5 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:bg-sky-50 transition">
                            Cancel
                        </a>
                        <button type="submit" class="px-6 py-2.5 rounded-xl font-heading font-extrabold text-xs uppercase tracking-wider bg-brand-yellow text-slate-900 hover:bg-brand-yellow-hover shadow-sm transition">
                            Create Service
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

