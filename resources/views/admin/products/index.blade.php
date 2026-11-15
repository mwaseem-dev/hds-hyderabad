<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="inline-block text-[10px] font-extrabold uppercase tracking-widest bg-brand-purple-tint text-brand-purple-deep px-2.5 py-0.5 rounded-full mb-1">
                    HDS Inventory
                </span>
                <h1 class="font-heading font-extrabold text-2xl text-slate-900">
                    Product Catalog
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    Manage catalog items, pricing, stock availability, and images
                </p>
            </div>

            <a href="{{ route('admin.products.create') }}"
               class="inline-flex items-center px-5 py-2.5 rounded-xl font-heading font-extrabold text-xs uppercase tracking-wider bg-brand-yellow text-slate-900 hover:bg-brand-yellow-hover shadow-sm transition">
                + Add New Product
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <!-- Flash Message -->
            @if (session('success'))
                <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-xl text-emerald-800 text-sm font-bold shadow-xs">
                    {{ session('success') }}
                </div>
            @endif

            <!-- FILTER & SEARCH BAR -->
            <div class="bg-white rounded-2xl p-5 border-2 border-sky-100 shadow-sm">
                <form method="GET" action="{{ route('admin.products.index') }}" class="flex flex-col sm:flex-row items-center gap-4">
                    <!-- Search Input -->
                    <div class="flex-grow w-full sm:w-auto relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-brand-sky-deep">
                            🔍
                        </span>
                        <input type="text" name="search" value="{{ $searchQuery }}"
                               placeholder="Search product name or description..."
                               class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-sky-200 text-slate-900 text-sm focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25">
                    </div>

                    <!-- Category Filter Dropdown -->
                    <div class="w-full sm:w-64">
                        <select name="category_id"
                                class="w-full px-3 py-2.5 rounded-xl border border-sky-200 text-slate-900 text-sm font-semibold focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25">
                            <option value="">All Categories</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" {{ (string) $selectedCategory === (string) $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Submit & Reset Buttons -->
                    <div class="flex items-center gap-2 w-full sm:w-auto justify-end">
                        <button type="submit"
                                class="px-5 py-2.5 rounded-xl font-heading font-extrabold text-xs uppercase tracking-wider bg-brand-sky-deep text-white hover:bg-brand-sky-dark shadow-xs transition">
                            Filter
                        </button>

                        @if ($selectedCategory || $searchQuery)
                            <a href="{{ route('admin.products.index') }}"
                               class="px-4 py-2.5 rounded-xl text-xs font-bold text-slate-500 hover:text-slate-900 hover:bg-sky-50 transition">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- PRODUCTS TABLE -->
            <div class="bg-white rounded-2xl border-2 border-sky-100 shadow-sm overflow-hidden">
                @if ($products->isEmpty())
                    <div class="p-12 text-center text-slate-500">
                        <span class="text-3xl block mb-2">📦</span>
                        <p class="font-heading font-extrabold text-base text-slate-700">No products found</p>
                        <p class="text-xs text-slate-400 mt-1">Try adjusting your search or category filter, or add a new product above.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-sky-100 text-left text-sm">
                            <thead class="bg-brand-sky-light text-brand-sky-deep text-xs uppercase font-heading font-extrabold tracking-wider">
                                <tr>
                                    <th class="px-6 py-4">Product</th>
                                    <th class="px-6 py-4">Category</th>
                                    <th class="px-6 py-4">Price</th>
                                    <th class="px-6 py-4">Stock</th>
                                    <th class="px-6 py-4">Visibility</th>
                                    <th class="px-6 py-4 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-sky-50">
                                @foreach ($products as $product)
                                    <tr class="hover:bg-sky-50/40 transition">
                                        <!-- Thumbnail + Name -->
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                @if ($product->imageUrl())
                                                    <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="w-12 h-12 aspect-square rounded-lg object-cover border-2 border-sky-100 shrink-0">
                                                @else
                                                    <div class="w-12 h-12 aspect-square rounded-lg bg-brand-sky-light border border-sky-100 flex items-center justify-center text-brand-sky-deep text-lg shrink-0">
                                                        📦
                                                    </div>
                                                @endif
                                                <div>
                                                    <span class="font-heading font-extrabold text-slate-900 block">
                                                        {{ $product->name }}
                                                    </span>
                                                    <span class="font-mono text-[11px] text-slate-400 block truncate max-w-xs">
                                                        {{ $product->slug }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Category -->
                                        <td class="px-6 py-4">
                                            <span class="inline-block px-2.5 py-1 rounded-full text-xs font-extrabold bg-brand-purple-tint text-brand-purple-deep">
                                                {{ $product->category->name }}
                                            </span>
                                        </td>

                                        <!-- Price -->
                                        <td class="px-6 py-4 font-heading font-extrabold text-slate-900">
                                            {{ $product->formattedPrice() }}
                                        </td>

                                        <!-- Stock Status -->
                                        <td class="px-6 py-4">
                                            @if ($product->in_stock)
                                                <span class="inline-block px-2.5 py-1 rounded-full text-xs font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    In Stock
                                                </span>
                                            @else
                                                <span class="inline-block px-2.5 py-1 rounded-full text-xs font-extrabold bg-brand-red-light text-brand-red border border-brand-red/20">
                                                    Out of stock
                                                </span>
                                            @endif
                                        </td>

                                        <!-- Visibility -->
                                        <td class="px-6 py-4">
                                            @if ($product->is_active)
                                                <span class="inline-block px-2.5 py-1 rounded-full text-xs font-extrabold bg-brand-sky-tint text-brand-sky-deep border border-sky-200">
                                                    Active
                                                </span>
                                            @else
                                                <span class="inline-block px-2.5 py-1 rounded-full text-xs font-extrabold bg-slate-100 text-slate-600 border border-slate-200">
                                                    Hidden
                                                </span>
                                            @endif
                                        </td>

                                        <!-- Actions -->
                                        <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                                            @if ($product->is_active && $product->category->is_active)
                                                <a href="{{ route('shop.show', $product) }}" target="_blank"
                                                   class="inline-flex items-center px-2.5 py-1.5 rounded-lg text-xs font-bold text-slate-500 hover:bg-sky-50 hover:text-brand-sky-deep transition">
                                                    View
                                                </a>
                                            @endif

                                            <a href="{{ route('admin.products.edit', $product) }}"
                                               class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-extrabold bg-brand-sky-tint text-brand-sky-deep hover:bg-sky-200 transition">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline-block"
                                                  onsubmit="return confirm('Are you sure you want to delete \'{{ $product->name }}\'?');">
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

                    <!-- PAGINATION LINKS -->
                    @if ($products->hasPages())
                        <div class="p-6 border-t border-sky-100 bg-brand-sky-light/50">
                            {{ $products->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</x-app-layout>

