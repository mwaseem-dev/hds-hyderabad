<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="font-heading font-extrabold text-2xl text-charcoal">
                    Product Catalog
                </h1>
                <p class="text-xs text-gray-500 mt-1">
                    Manage catalog items, pricing, stock availability, and images
                </p>
            </div>

            <a href="{{ route('admin.products.create') }}"
               class="inline-flex items-center px-4 py-2.5 rounded-xl font-heading font-extrabold text-xs uppercase tracking-wider bg-brand-yellow text-charcoal hover:bg-brand-yellow-hover shadow-xs transition">
                + Add New Product
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <!-- Flash Message -->
            @if (session('success'))
                <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-xl text-emerald-800 text-sm font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            <!-- FILTER & SEARCH BAR -->
            <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-xs">
                <form method="GET" action="{{ route('admin.products.index') }}" class="flex flex-col sm:flex-row items-center gap-4">
                    <!-- Search Input -->
                    <div class="flex-grow w-full sm:w-auto relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400">
                            🔍
                        </span>
                        <input type="text" name="search" value="{{ $searchQuery }}"
                               placeholder="Search product name or description..."
                               class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-300 text-charcoal text-sm focus:border-teal-accent focus:ring-2 focus:ring-teal-accent/20">
                    </div>

                    <!-- Category Filter Dropdown -->
                    <div class="w-full sm:w-64">
                        <select name="category_id"
                                class="w-full px-3 py-2.5 rounded-xl border border-gray-300 text-charcoal text-sm font-medium focus:border-teal-accent focus:ring-2 focus:ring-teal-accent/20">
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
                                class="px-5 py-2.5 rounded-xl font-heading font-bold text-xs uppercase tracking-wider bg-charcoal text-white hover:bg-charcoal-700 transition">
                            Filter
                        </button>

                        @if ($selectedCategory || $searchQuery)
                            <a href="{{ route('admin.products.index') }}"
                               class="px-4 py-2.5 rounded-xl text-xs font-bold text-gray-500 hover:text-gray-800 hover:bg-gray-100 transition">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- PRODUCTS TABLE -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-xs overflow-hidden">
                @if ($products->isEmpty())
                    <div class="p-12 text-center text-gray-500">
                        <span class="text-3xl block mb-2">📦</span>
                        <p class="font-heading font-bold text-base text-gray-700">No products found</p>
                        <p class="text-xs text-gray-400 mt-1">Try adjusting your search or category filter, or add a new product above.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-left text-sm">
                            <thead class="bg-gray-50 text-gray-600 text-xs uppercase font-heading font-bold tracking-wider">
                                <tr>
                                    <th class="px-6 py-4">Product</th>
                                    <th class="px-6 py-4">Category</th>
                                    <th class="px-6 py-4">Price</th>
                                    <th class="px-6 py-4">Stock</th>
                                    <th class="px-6 py-4">Visibility</th>
                                    <th class="px-6 py-4 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($products as $product)
                                    <tr class="hover:bg-gray-50/80 transition">
                                        <!-- Thumbnail + Name -->
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                @if ($product->imageUrl())
                                                    <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="w-12 h-12 rounded-lg object-cover border border-gray-200 shrink-0">
                                                @else
                                                    <div class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center text-gray-400 text-lg shrink-0">
                                                        📦
                                                    </div>
                                                @endif
                                                <div>
                                                    <span class="font-heading font-bold text-charcoal block">
                                                        {{ $product->name }}
                                                    </span>
                                                    <span class="font-mono text-[11px] text-gray-400 block truncate max-w-xs">
                                                        {{ $product->slug }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Category -->
                                        <td class="px-6 py-4">
                                            <span class="inline-block px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">
                                                {{ $product->category->name }}
                                            </span>
                                        </td>

                                        <!-- Price -->
                                        <td class="px-6 py-4 font-heading font-extrabold text-charcoal">
                                            {{ $product->formattedPrice() }}
                                        </td>

                                        <!-- Stock Status -->
                                        <td class="px-6 py-4">
                                            @if ($product->in_stock)
                                                <span class="inline-block px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                                    In Stock
                                                </span>
                                            @else
                                                <span class="inline-block px-2.5 py-1 rounded-full text-xs font-bold bg-gray-200 text-gray-700 border border-gray-300">
                                                    Out of stock
                                                </span>
                                            @endif
                                        </td>

                                        <!-- Visibility -->
                                        <td class="px-6 py-4">
                                            @if ($product->is_active)
                                                <span class="inline-block px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                                    Active
                                                </span>
                                            @else
                                                <span class="inline-block px-2.5 py-1 rounded-full text-xs font-bold bg-gray-100 text-gray-600 border border-gray-300">
                                                    Hidden
                                                </span>
                                            @endif
                                        </td>

                                        <!-- Actions -->
                                        <td class="px-6 py-4 text-right space-x-3 whitespace-nowrap">
                                            @if ($product->is_active && $product->category->is_active)
                                                <a href="{{ route('shop.show', $product) }}" target="_blank"
                                                   class="text-xs font-bold text-gray-400 hover:text-teal-accent hover:underline">
                                                    View
                                                </a>
                                            @endif

                                            <a href="{{ route('admin.products.edit', $product) }}"
                                               class="text-xs font-bold text-teal-accent hover:underline">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline-block"
                                                  onsubmit="return confirm('Are you sure you want to delete \'{{ $product->name }}\'?');">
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

                    <!-- PAGINATION LINKS -->
                    @if ($products->hasPages())
                        <div class="p-6 border-t border-gray-100 bg-gray-50">
                            {{ $products->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</x-app-layout>

