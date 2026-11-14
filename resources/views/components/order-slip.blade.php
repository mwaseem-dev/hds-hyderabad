<div class="relative bg-white rounded-3xl p-6 sm:p-10 border-2 border-dashed border-brand-sky shadow-xl shadow-sky-100/70 max-w-3xl mx-auto overflow-hidden">
    <!-- Top Delivery Slip Header Banner -->
    <div class="border-b-2 border-sky-100 pb-6 mb-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-1.5 bg-brand-sky-deep text-white font-heading font-extrabold text-xs tracking-widest uppercase px-3.5 py-1 rounded-full mb-2 shadow-xs">
                <span class="w-2 h-2 rounded-full bg-brand-yellow"></span>
                Official Dispatch Slip
            </div>
            <h3 class="font-heading font-extrabold text-2xl text-slate-900">
                Delivery Order Form
            </h3>
            <p class="text-xs text-gray-500 mt-1">
                Fill out the slip below. Our dispatch desk will assign a rider immediately.
            </p>
        </div>

        <div class="text-left sm:text-right bg-brand-sky-light px-4 py-2.5 rounded-2xl border border-sky-100">
            <span class="block text-[11px] uppercase tracking-wider text-brand-sky-deep font-bold">Standard Hours</span>
            <span class="block text-sm font-extrabold text-slate-900">{{ setting('hours_daily', config('hds.hours.daily')) }}</span>
        </div>
    </div>

    <!-- Order Submission Form -->
    <form action="{{ route('order.store') }}" method="POST" class="space-y-6">
        @csrf

        {{-- Honeypot field for bot/spam prevention (invisible to humans) --}}
        <div class="hidden" aria-hidden="true">
            <label for="website">Leave this field blank</label>
            <input type="text" name="website" id="website" tabindex="-1" autocomplete="off" value="">
        </div>

        <!-- Name & Phone Row -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="name" class="block font-heading font-bold text-xs uppercase tracking-wider text-slate-800 mb-1.5">
                    Your Full Name <span class="text-brand-red">*</span>
                </label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required
                       placeholder="e.g. Ali Khan"
                       class="w-full px-4 py-3 rounded-xl border border-sky-200 text-slate-900 placeholder-gray-400 focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25 transition text-sm">
                @error('name')
                    <p class="text-brand-red text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="phone" class="block font-heading font-bold text-xs uppercase tracking-wider text-slate-800 mb-1.5">
                    Phone / Mobile Number <span class="text-brand-red">*</span>
                </label>
                <input type="text" name="phone" id="phone" value="{{ old('phone') }}" required
                       placeholder="e.g. 0300-1234567"
                       class="w-full px-4 py-3 rounded-xl border border-sky-200 text-slate-900 placeholder-gray-400 focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25 transition text-sm">
                @error('phone')
                    <p class="text-brand-red text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Pickup Shop / Mart / Area -->
        <div>
            <label for="pickup_shop" class="block font-heading font-bold text-xs uppercase tracking-wider text-slate-800 mb-1.5">
                Pickup Shop / Store Name & Area <span class="text-brand-red">*</span>
            </label>
            <input type="text" name="pickup_shop" id="pickup_shop" value="{{ old('pickup_shop') }}" required
                   placeholder="e.g. Imtiaz Super Market (Auto Bhan) OR Bombay Bakery (Saddar)"
                   class="w-full px-4 py-3 rounded-xl border border-sky-200 text-slate-900 placeholder-gray-400 focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25 transition text-sm">
            @error('pickup_shop')
                <p class="text-brand-red text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Items Description -->
        <div>
            <label for="items" class="block font-heading font-bold text-xs uppercase tracking-wider text-slate-800 mb-1.5">
                Items to Buy or Pick Up (List details & quantity) <span class="text-brand-red">*</span>
            </label>
            <textarea name="items" id="items" rows="3" required
                      placeholder="e.g. 1 Coffee Cake, 2 boxes Panadol Extra, 1L Olpers Milk, etc."
                      class="w-full px-4 py-3 rounded-xl border border-sky-200 text-slate-900 placeholder-gray-400 focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25 transition text-sm">{{ old('items') }}</textarea>
            @error('items')
                <p class="text-brand-red text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Delivery Address -->
        <div>
            <label for="address" class="block font-heading font-bold text-xs uppercase tracking-wider text-slate-800 mb-1.5">
                Your Delivery Drop-off Address in Hyderabad <span class="text-brand-red">*</span>
            </label>
            <textarea name="address" id="address" rows="2" required
                      placeholder="e.g. House 42, Block C, Latifabad Unit 7, near City Gate"
                      class="w-full px-4 py-3 rounded-xl border border-sky-200 text-slate-900 placeholder-gray-400 focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25 transition text-sm">{{ old('address') }}</textarea>
            @error('address')
                <p class="text-brand-red text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Consent Checkbox -->
        <div class="pt-1">
            <label class="flex items-start gap-3 cursor-pointer select-none">
                <input type="checkbox" name="consent" value="1" {{ old('consent') ? 'checked' : '' }} required
                       class="mt-1 rounded border-sky-300 text-brand-sky-deep shadow-xs focus:ring-brand-sky">
                <span class="text-xs text-slate-600 leading-relaxed">
                    I agree to the <a href="{{ route('terms') }}" target="_blank" class="text-brand-sky-deep font-bold underline hover:text-slate-900">Terms of Service</a> and consent to HDS storing my delivery details in accordance with the <a href="{{ route('privacy') }}" target="_blank" class="text-brand-sky-deep font-bold underline hover:text-slate-900">Privacy Policy</a>.
                </span>
            </label>
            @error('consent')
                <p class="text-brand-red text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
            <button type="submit" class="w-full py-4 px-6 rounded-xl font-heading font-extrabold text-base bg-brand-yellow text-slate-900 shadow-md hover:bg-brand-yellow-hover hover:shadow-lg transition transform active:scale-[0.99] flex items-center justify-center gap-2">
                <span>Dispatch Delivery Order</span>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </button>
        </div>

        <!-- Bottom Notice -->
        <div class="text-center pt-2">
            <p class="text-xs text-gray-500">
                Prefer to order on WhatsApp?
                <a href="https://wa.me/{{ setting('whatsapp', config('hds.whatsapp')) }}" target="_blank" rel="noopener" class="text-brand-sky-deep hover:underline font-bold">
                    Click here to chat with our rider coordinator directly
                </a>
            </p>
        </div>
    </form>
</div>
