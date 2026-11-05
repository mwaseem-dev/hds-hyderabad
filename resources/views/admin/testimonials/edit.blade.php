<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.testimonials.index') }}" class="text-xs font-bold text-teal-accent hover:underline">
                ← Back to Testimonials
            </a>
            <span class="text-gray-300">|</span>
            <h1 class="font-heading font-extrabold text-2xl text-charcoal">
                Edit Testimonial #{{ $testimonial->id }}
            </h1>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl p-6 sm:p-8 border border-gray-200 shadow-xs">
                <form action="{{ route('admin.testimonials.update', $testimonial) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Customer Name -->
                    <div>
                        <label for="name" class="block font-heading font-bold text-xs uppercase tracking-wider text-charcoal mb-1.5">
                            Customer Name <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="name" id="name" value="{{ old('name', $testimonial->name) }}" required
                               class="w-full px-4 py-3 rounded-xl border border-gray-300 text-charcoal text-sm focus:border-teal-accent focus:ring-2 focus:ring-teal-accent/20 transition">
                        @error('name')
                            <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Customer Role / Area -->
                    <div>
                        <label for="role" class="block font-heading font-bold text-xs uppercase tracking-wider text-charcoal mb-1.5">
                            Customer Area or Role <span class="text-gray-400 font-normal">(Optional)</span>
                        </label>
                        <input type="text" name="role" id="role" value="{{ old('role', $testimonial->role) }}"
                               placeholder="e.g. Resident, Qasimabad OR Local Bakery Owner"
                               class="w-full px-4 py-3 rounded-xl border border-gray-300 text-charcoal text-sm focus:border-teal-accent focus:ring-2 focus:ring-teal-accent/20 transition">
                        @error('role')
                            <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Star Rating (1-5 Selector per rule 10) -->
                    <div>
                        <label for="rating" class="block font-heading font-bold text-xs uppercase tracking-wider text-charcoal mb-1.5">
                            Star Rating <span class="text-rose-500">*</span>
                        </label>
                        <select name="rating" id="rating" required
                                class="w-full px-4 py-3 rounded-xl border border-gray-300 text-charcoal text-sm focus:border-teal-accent focus:ring-2 focus:ring-teal-accent/20 transition">
                            @for ($r = 5; $r >= 1; $r--)
                                <option value="{{ $r }}" {{ old('rating', $testimonial->rating) == $r ? 'selected' : '' }}>
                                    {{ $r }} Star{{ $r > 1 ? 's' : '' }} ({{ str_repeat('★', $r) }})
                                </option>
                            @endfor
                        </select>
                        @error('rating')
                            <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Message Body -->
                    <div>
                        <label for="message" class="block font-heading font-bold text-xs uppercase tracking-wider text-charcoal mb-1.5">
                            Review / Testimonial Message <span class="text-rose-500">*</span>
                        </label>
                        <textarea name="message" id="message" rows="4" required
                                  class="w-full px-4 py-3 rounded-xl border border-gray-300 text-charcoal text-sm focus:border-teal-accent focus:ring-2 focus:ring-teal-accent/20 transition">{{ old('message', $testimonial->message) }}</textarea>
                        @error('message')
                            <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Is Active Toggle -->
                    <div class="flex items-center gap-3 pt-2">
                        <input type="checkbox" name="is_active" id="is_active" value="1"
                               {{ old('is_active', $testimonial->is_active) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-teal-accent shadow-xs focus:ring-teal-accent">
                        <label for="is_active" class="font-heading font-bold text-sm text-charcoal">
                            Show this testimonial publicly on the home page
                        </label>
                    </div>

                    <!-- Form Action Buttons -->
                    <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
                        <a href="{{ route('admin.testimonials.index') }}"
                           class="px-5 py-2.5 rounded-xl text-xs font-heading font-bold text-gray-600 hover:text-charcoal transition">
                            Cancel
                        </a>
                        <button type="submit"
                                class="px-6 py-2.5 rounded-xl font-heading font-extrabold text-xs uppercase tracking-wider bg-brand-yellow text-charcoal hover:bg-brand-yellow-hover shadow-xs transition">
                            Update Testimonial
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

