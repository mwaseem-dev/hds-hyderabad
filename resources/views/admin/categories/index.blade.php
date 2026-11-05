<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="font-heading font-extrabold text-2xl text-charcoal">
                    Product Categories
                </h1>
                <p class="text-xs text-gray-500 mt-1">
                    Manage catalog categories and their ordering on the public shop
                </p>
            </div>

            <a href="{{ route('admin.categories.create') }}"
               class="inline-flex items-center px-4 py-2.5 rounded-xl font-heading font-extrabold text-xs uppercase tracking-wider bg-brand-yellow text-charcoal hover:bg-brand-yellow-hover shadow-xs transition">
                + Add New Category
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <!-- Flash Success Message -->
            @if (session('success'))
                <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-xl text-emerald-800 text-sm font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Flash Error Message (e.g. Category has products guard) -->
            @if (session('error'))
                <div class="bg-rose-50 border-l-4 border-rose-500 p-4 rounded-xl text-rose-800 text-sm font-semibold">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white rounded-2xl border border-gray-200 shadow-xs overflow-hidden">
                @if ($categories->isEmpty())
                    <div class="p-12 text-center text-gray-500">
                        <p class="font-heading font-bold text-base text-gray-700">No categories created yet</p>
                        <p class="text-xs text-gray-400 mt-1">Click "+ Add New Category" above to organize your catalog.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-left text-sm">
                            <thead class="bg-gray-50 text-gray-600 text-xs uppercase font-heading font-bold tracking-wider">
                                <tr>
                                    <th class="px-6 py-4">Sort</th>
                                    <th class="px-6 py-4">Category</th>
                                    <th class="px-6 py-4">Slug</th>
                                    <th class="px-6 py-4">Products</th>
                                    <th class="px-6 py-4">Visibility</th>
                                    <th class="px-6 py-4 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($categories as $category)
                                    <tr class="hover:bg-gray-50/80 transition">
                                        <td class="px-6 py-4 font-mono font-bold text-gray-500">
                                            {{ $category->sort_order }}
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                @if ($category->imageUrl())
                                                    <img src="{{ $category->imageUrl() }}" alt="{{ $category->name }}" class="w-10 h-10 rounded-lg object-cover border border-gray-200">
                                                @else
                                                    <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center text-gray-400 text-base">
                                                        📁
                                                    </div>
                                                @endif
                                                <span class="font-heading font-bold text-charcoal">
                                                    {{ $category->name }}
                                                </span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 font-mono text-xs text-gray-500">
                                            {{ $category->slug }}
                                        </td>
                                        <td class="px-6 py-4 font-semibold text-charcoal">
                                            <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold bg-gray-100 text-gray-700">
                                                {{ $category->products_count }} {{ Str::plural('item', $category->products_count) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            @if ($category->is_active)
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
                                            <a href="{{ route('admin.categories.edit', $category) }}"
                                               class="text-xs font-bold text-teal-accent hover:underline">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline-block"
                                                  onsubmit="return confirm('Are you sure you want to delete category \'{{ $category->name }}\'?');">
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

