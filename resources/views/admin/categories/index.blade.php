<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="inline-block text-[10px] font-extrabold uppercase tracking-widest bg-brand-purple-tint text-brand-purple-deep px-2.5 py-0.5 rounded-full mb-1">
                    HDS Catalog
                </span>
                <h1 class="font-heading font-extrabold text-2xl text-slate-900">
                    Product Categories
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    Manage catalog categories and their ordering on the public shop
                </p>
            </div>

            <a href="{{ route('admin.categories.create') }}"
               class="inline-flex items-center px-5 py-2.5 rounded-xl font-heading font-extrabold text-xs uppercase tracking-wider bg-brand-yellow text-slate-900 hover:bg-brand-yellow-hover shadow-sm transition">
                + Add New Category
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <!-- Flash Success Message -->
            @if (session('success'))
                <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-xl text-emerald-800 text-sm font-bold shadow-xs">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Flash Error Message (e.g. Category has products guard) -->
            @if (session('error'))
                <div class="bg-brand-red-light border-l-4 border-brand-red p-4 rounded-xl text-brand-red text-sm font-bold shadow-xs">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white rounded-2xl border-2 border-sky-100 shadow-sm overflow-hidden">
                @if ($categories->isEmpty())
                    <div class="p-12 text-center text-slate-500">
                        <p class="font-heading font-extrabold text-base text-slate-700">No categories created yet</p>
                        <p class="text-xs text-slate-400 mt-1">Click "+ Add New Category" above to organize your catalog.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-sky-100 text-left text-sm">
                            <thead class="bg-brand-sky-light text-brand-sky-deep text-xs uppercase font-heading font-extrabold tracking-wider">
                                <tr>
                                    <th class="px-6 py-4">Sort</th>
                                    <th class="px-6 py-4">Category</th>
                                    <th class="px-6 py-4">Slug</th>
                                    <th class="px-6 py-4">Products</th>
                                    <th class="px-6 py-4">Visibility</th>
                                    <th class="px-6 py-4 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-sky-50">
                                @foreach ($categories as $category)
                                    <tr class="hover:bg-sky-50/40 transition">
                                        <td class="px-6 py-4 font-mono font-bold text-slate-500">
                                            {{ $category->sort_order }}
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                @if ($category->imageUrl())
                                                    <img src="{{ $category->imageUrl() }}" alt="{{ $category->name }}" class="w-10 h-10 rounded-lg object-cover border-2 border-sky-100">
                                                @else
                                                    <div class="w-10 h-10 rounded-lg bg-brand-sky-light border border-sky-100 flex items-center justify-center text-brand-sky-deep text-base">
                                                        📁
                                                    </div>
                                                @endif
                                                <span class="font-heading font-extrabold text-slate-900">
                                                    {{ $category->name }}
                                                </span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 font-mono text-xs text-slate-500">
                                            {{ $category->slug }}
                                        </td>
                                        <td class="px-6 py-4 font-semibold text-slate-900">
                                            <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-extrabold bg-brand-purple-tint text-brand-purple-deep">
                                                {{ $category->products_count }} {{ Str::plural('item', $category->products_count) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            @if ($category->is_active)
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
                                            <a href="{{ route('admin.categories.edit', $category) }}"
                                               class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-extrabold bg-brand-sky-tint text-brand-sky-deep hover:bg-sky-200 transition">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline-block"
                                                  onsubmit="return confirm('Are you sure you want to delete category \'{{ $category->name }}\'?');">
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

