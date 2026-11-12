<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.testimonials.index') }}" class="text-xs font-extrabold text-brand-sky-deep hover:underline">
                ← Back to Testimonials
            </a>
            <span class="text-sky-200">|</span>
            <h1 class="font-heading font-extrabold text-2xl text-slate-900">
                Edit Testimonial #{{ $testimonial->id }}
            </h1>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl p-6 sm:p-8 border-2 border-sky-100 shadow-sm">
                <form action="{{ route('admin.testimonials.update', $testimonial) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Customer Name -->
                    <div>
                        <label for="name" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1.5">
                            Customer Name <span class="text-brand-red">*</span>
                        </label>
                        <input type="text" name="name" id="name" value="{{ old('name', $testimonial->name) }}" required
                               class="w-full px-4 py-3 rounded-xl border border-sky-200 text-slate-900 text-sm focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25 transition">
                        @error('name')
                            <p class="text-brand-red text-xs font-bold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Customer Role / Area -->
                    <div>
                        <label for="role" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1.5">
                            Customer Area or Role <span class="text-slate-400 font-normal">(Optional)</span>
                        </label>
                        <input type="text" name="role" id="role" value="{{ old('role', $testimonial->role) }}"
                               placeholder="e.g. Resident, Qasimabad OR Local Bakery Owner"
                               class="w-full px-4 py-3 rounded-xl border border-sky-200 text-slate-900 text-sm focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25 transition">
                        @error('role')
                            <p class="text-brand-red text-xs font-bold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Star Rating (1-5 Selector per rule 10) -->
                    <div>
                        <label for="rating" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1.5">
                            Star Rating <span class="text-brand-red">*</span>
                        </label>
                        <select name="rating" id="rating" required
                                class="w-full px-4 py-3 rounded-xl border border-sky-200 text-slate-900 text-sm focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25 transition">
                            @for ($r = 5; $r >= 1; $r--)
                                <option value="{{ $r }}" {{ old('rating', $testimonial->rating) == $r ? 'selected' : '' }}>
                                    {{ $r }} Star{{ $r > 1 ? 's' : '' }} ({{ str_repeat('★', $r) }})
                                </option>
                            @endfor
                        </select>
                        @error('rating')
                            <p class="text-brand-red text-xs font-bold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Message Body -->
                    <div>
                        <label for="message" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1.5">
                            Review / Testimonial Message <span class="text-brand-red">*</span>
                        </label>
                        <textarea name="message" id="message" rows="4" required
                                  class="w-full px-4 py-3 rounded-xl border border-sky-200 text-slate-900 text-sm focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25 transition">{{ old('message', $testimonial->message) }}</textarea>
                        @error('message')
                            <p class="text-brand-red text-xs font-bold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Is Active Toggle -->
                    <div class="flex items-center gap-3 pt-2">
                        <input type="checkbox" name="is_active" id="is_active" value="1"
                               {{ old('is_active', $testimonial->is_active) ? 'checked' : '' }}
                               class="rounded border-sky-300 text-brand-sky-deep shadow-xs focus:ring-brand-sky">
                        <label for="is_active" class="font-heading font-bold text-sm text-slate-800">
                            Show this testimonial publicly on the home page
                        </label>
                    </div>

                    <!-- Form Action Buttons -->
                    <div class="pt-4 border-t border-sky-100 flex items-center justify-end gap-3">
                        <a href="{{ route('admin.testimonials.index') }}"
                           class="px-5 py-2.5 rounded-xl text-xs font-heading font-bold text-slate-600 hover:bg-sky-50 hover:text-slate-900 transition">
                            Cancel
                        </a>
                        <button type="submit"
                                class="px-6 py-2.5 rounded-xl font-heading font-extrabold text-xs uppercase tracking-wider bg-brand-yellow text-slate-900 hover:bg-brand-yellow-hover shadow-sm transition">
                            Update Testimonial
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

