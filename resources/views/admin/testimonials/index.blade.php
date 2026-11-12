<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="inline-block text-[10px] font-extrabold uppercase tracking-widest bg-brand-sky-tint text-brand-sky-deep px-2.5 py-0.5 rounded-full mb-1">
                    HDS Social Proof
                </span>
                <h1 class="font-heading font-extrabold text-2xl text-slate-900">
                    Customer Testimonials
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    Manage client feedback, ratings, and testimonials shown on the public site
                </p>
            </div>

            <a href="{{ route('admin.testimonials.create') }}"
               class="inline-flex items-center px-5 py-2.5 rounded-xl font-heading font-extrabold text-xs uppercase tracking-wider bg-brand-yellow text-slate-900 hover:bg-brand-yellow-hover shadow-sm transition">
                + Add New Testimonial
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-xl text-emerald-800 text-sm font-bold shadow-xs">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-2xl border-2 border-sky-100 shadow-sm overflow-hidden">
                @if ($testimonials->isEmpty())
                    <div class="p-12 text-center text-slate-500">
                        <p class="font-heading font-extrabold text-base text-slate-700">No testimonials added yet</p>
                        <p class="text-xs text-slate-400 mt-1">Click "Add New Testimonial" above to add verified customer reviews.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-sky-100 text-left text-sm">
                            <thead class="bg-brand-sky-light text-brand-sky-deep text-xs uppercase font-heading font-extrabold tracking-wider">
                                <tr>
                                    <th class="px-6 py-4">Customer</th>
                                    <th class="px-6 py-4">Role / Area</th>
                                    <th class="px-6 py-4">Rating</th>
                                    <th class="px-6 py-4">Review Message</th>
                                    <th class="px-6 py-4">Status</th>
                                    <th class="px-6 py-4 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-sky-50">
                                @foreach ($testimonials as $testimonial)
                                    <tr class="hover:bg-sky-50/40 transition">
                                        <td class="px-6 py-4 font-heading font-extrabold text-slate-900">
                                            {{ $testimonial->name }}
                                        </td>
                                        <td class="px-6 py-4 text-slate-600 text-xs">
                                            {{ $testimonial->role ?: '—' }}
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center text-brand-yellow text-xs gap-0.5">
                                                @for ($i = 0; $i < $testimonial->rating; $i++)
                                                    <span>★</span>
                                                @endfor
                                                @for ($i = $testimonial->rating; $i < 5; $i++)
                                                    <span class="text-slate-200">★</span>
                                                @endfor
                                                <span class="ml-1 text-slate-600 font-bold text-[11px]">({{ $testimonial->rating }}/5)</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-slate-600 max-w-sm text-xs leading-relaxed truncate">
                                            “{{ $testimonial->message }}”
                                        </td>
                                        <td class="px-6 py-4">
                                            @if ($testimonial->is_active)
                                                <span class="inline-block px-2.5 py-1 rounded-full text-xs font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    Active
                                                </span>
                                            @else
                                                <span class="inline-block px-2.5 py-1 rounded-full text-xs font-extrabold bg-slate-100 text-slate-600 border border-slate-200">
                                                    Hidden
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-right space-x-2">
                                            <a href="{{ route('admin.testimonials.edit', $testimonial) }}"
                                               class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-extrabold bg-brand-sky-tint text-brand-sky-deep hover:bg-sky-200 transition">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.testimonials.destroy', $testimonial) }}" method="POST" class="inline-block"
                                                  onsubmit="return confirm('Are you sure you want to delete this testimonial?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-extrabold bg-brand-red-light text-brand-red hover:bg-red-100 border border-brand-red/20 transition">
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
                        <div class="p-6 border-t border-sky-100 bg-brand-sky-light/50">
                            {{ $testimonials->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</x-app-layout>

