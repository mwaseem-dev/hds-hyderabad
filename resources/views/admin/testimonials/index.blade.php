<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="font-heading font-extrabold text-2xl text-charcoal">
                    Customer Testimonials
                </h1>
                <p class="text-xs text-gray-500 mt-1">
                    Manage client feedback, ratings, and testimonials shown on the public site
                </p>
            </div>

            <a href="{{ route('admin.testimonials.create') }}"
               class="inline-flex items-center px-4 py-2.5 rounded-xl font-heading font-extrabold text-xs uppercase tracking-wider bg-brand-yellow text-charcoal hover:bg-brand-yellow-hover shadow-xs transition">
                + Add New Testimonial
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-xl text-emerald-800 text-sm font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-2xl border border-gray-200 shadow-xs overflow-hidden">
                @if ($testimonials->isEmpty())
                    <div class="p-12 text-center text-gray-500">
                        <p class="font-heading font-bold text-base text-gray-700">No testimonials added yet</p>
                        <p class="text-xs text-gray-400 mt-1">Click "Add New Testimonial" above to add verified customer reviews.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-left text-sm">
                            <thead class="bg-gray-50 text-gray-600 text-xs uppercase font-heading font-bold tracking-wider">
                                <tr>
                                    <th class="px-6 py-4">Customer</th>
                                    <th class="px-6 py-4">Role / Area</th>
                                    <th class="px-6 py-4">Rating</th>
                                    <th class="px-6 py-4">Review Message</th>
                                    <th class="px-6 py-4">Status</th>
                                    <th class="px-6 py-4 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($testimonials as $testimonial)
                                    <tr class="hover:bg-gray-50/80 transition">
                                        <td class="px-6 py-4 font-heading font-bold text-charcoal">
                                            {{ $testimonial->name }}
                                        </td>
                                        <td class="px-6 py-4 text-gray-600 text-xs">
                                            {{ $testimonial->role ?: '—' }}
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center text-amber-400 text-xs gap-0.5">
                                                @for ($i = 0; $i < $testimonial->rating; $i++)
                                                    <span>★</span>
                                                @endfor
                                                @for ($i = $testimonial->rating; $i < 5; $i++)
                                                    <span class="text-gray-300">★</span>
                                                @endfor
                                                <span class="ml-1 text-gray-600 font-bold text-[11px]">({{ $testimonial->rating }}/5)</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-gray-600 max-w-sm text-xs leading-relaxed truncate">
                                            “{{ $testimonial->message }}”
                                        </td>
                                        <td class="px-6 py-4">
                                            @if ($testimonial->is_active)
                                                <span class="inline-block px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                                    Active
                                                </span>
                                            @else
                                                <span class="inline-block px-2.5 py-1 rounded-full text-xs font-bold bg-gray-100 text-gray-600 border border-gray-300">
                                                    Hidden
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-right space-x-3">
                                            <a href="{{ route('admin.testimonials.edit', $testimonial) }}"
                                               class="text-xs font-bold text-teal-accent hover:underline">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.testimonials.destroy', $testimonial) }}" method="POST" class="inline-block"
                                                  onsubmit="return confirm('Are you sure you want to delete this testimonial?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs font-bold text-rose-600 hover:underline">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if ($testimonials->hasPages())
                        <div class="p-6 border-t border-gray-100">
                            {{ $testimonials->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</x-app-layout>

