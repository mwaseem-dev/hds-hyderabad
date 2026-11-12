<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="inline-block text-[10px] font-extrabold uppercase tracking-widest bg-brand-sky-tint text-brand-sky-deep px-2.5 py-0.5 rounded-full mb-1">
                    HDS Services
                </span>
                <h1 class="font-heading font-extrabold text-2xl text-slate-900">
                    Delivery Services
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    Manage service offerings displayed on the public HDS Hyderabad website
                </p>
            </div>

            <a href="{{ route('admin.services.create') }}"
               class="inline-flex items-center px-5 py-2.5 rounded-xl font-heading font-extrabold text-xs uppercase tracking-wider bg-brand-yellow text-slate-900 hover:bg-brand-yellow-hover shadow-sm transition">
                + Add New Service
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
                @if ($services->isEmpty())
                    <div class="p-12 text-center text-slate-500">
                        <p class="font-heading font-extrabold text-base text-slate-700">No services configured yet</p>
                        <p class="text-xs text-slate-400 mt-1">Click "Add New Service" above to add your first delivery offering.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-sky-100 text-left text-sm">
                            <thead class="bg-brand-sky-light text-brand-sky-deep text-xs uppercase font-heading font-extrabold tracking-wider">
                                <tr>
                                    <th class="px-6 py-4">Sort</th>
                                    <th class="px-6 py-4">Service Title</th>
                                    <th class="px-6 py-4">Description Excerpt</th>
                                    <th class="px-6 py-4">Visibility</th>
                                    <th class="px-6 py-4 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-sky-50">
                                @foreach ($services as $service)
                                    <tr class="hover:bg-sky-50/40 transition">
                                        <td class="px-6 py-4 font-mono font-bold text-slate-500">
                                            {{ $service->sort_order }}
                                        </td>
                                        <td class="px-6 py-4 font-heading font-extrabold text-slate-900">
                                            {{ $service->title }}
                                        </td>
                                        <td class="px-6 py-4 text-slate-600 max-w-md text-xs leading-relaxed">
                                            {{ Str::limit($service->description, 100) }}
                                        </td>
                                        <td class="px-6 py-4">
                                            @if ($service->is_active)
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
                                            <a href="{{ route('admin.services.edit', $service) }}"
                                               class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-extrabold bg-brand-sky-tint text-brand-sky-deep hover:bg-sky-200 transition">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="inline-block"
                                                  onsubmit="return confirm('Are you sure you want to delete this service?');">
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
                @endif
            </div>
        </div>
    </div>
</x-app-layout>

