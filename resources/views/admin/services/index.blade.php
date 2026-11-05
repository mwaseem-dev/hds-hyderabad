<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="font-heading font-extrabold text-2xl text-charcoal">
                    Delivery Services
                </h1>
                <p class="text-xs text-gray-500 mt-1">
                    Manage service offerings displayed on the public HDS Hyderabad website
                </p>
            </div>

            <a href="{{ route('admin.services.create') }}"
               class="inline-flex items-center px-4 py-2.5 rounded-xl font-heading font-extrabold text-xs uppercase tracking-wider bg-brand-yellow text-charcoal hover:bg-brand-yellow-hover shadow-xs transition">
                + Add New Service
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
                @if ($services->isEmpty())
                    <div class="p-12 text-center text-gray-500">
                        <p class="font-heading font-bold text-base text-gray-700">No services configured yet</p>
                        <p class="text-xs text-gray-400 mt-1">Click "Add New Service" above to add your first delivery offering.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-left text-sm">
                            <thead class="bg-gray-50 text-gray-600 text-xs uppercase font-heading font-bold tracking-wider">
                                <tr>
                                    <th class="px-6 py-4">Sort</th>
                                    <th class="px-6 py-4">Service Title</th>
                                    <th class="px-6 py-4">Description Excerpt</th>
                                    <th class="px-6 py-4">Visibility</th>
                                    <th class="px-6 py-4 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($services as $service)
                                    <tr class="hover:bg-gray-50/80 transition">
                                        <td class="px-6 py-4 font-mono font-bold text-gray-500">
                                            {{ $service->sort_order }}
                                        </td>
                                        <td class="px-6 py-4 font-heading font-bold text-charcoal">
                                            {{ $service->title }}
                                        </td>
                                        <td class="px-6 py-4 text-gray-600 max-w-md text-xs leading-relaxed">
                                            {{ Str::limit($service->description, 100) }}
                                        </td>
                                        <td class="px-6 py-4">
                                            @if ($service->is_active)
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
                                            <a href="{{ route('admin.services.edit', $service) }}"
                                               class="text-xs font-bold text-teal-accent hover:underline">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="inline-block"
                                                  onsubmit="return confirm('Are you sure you want to delete this service?');">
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
                @endif
            </div>
        </div>
    </div>
</x-app-layout>

