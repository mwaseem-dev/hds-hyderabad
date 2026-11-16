<div class="relative bg-white rounded-[22px] p-6 sm:p-9 border-2 border-hds-sun shadow-[0_12px_30px_rgba(15,42,71,0.12)] max-w-3xl mx-auto overflow-hidden">
    <!-- Top Delivery Slip Header Banner -->
    <div class="border-b border-hds-line pb-5 mb-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
        <div>
            <div class="inline-flex items-center gap-1.5 bg-hds-sky2 text-hds-navy font-heading font-extrabold text-xs tracking-wider uppercase px-3 py-1 rounded-full mb-1.5">
                <span class="w-2 h-2 rounded-full bg-hds-red"></span>
                Official Dispatch Slip
            </div>
            <h3 class="font-heading font-extrabold text-2xl text-hds-ink">
                Delivery Order Form
            </h3>
            <p class="text-xs text-hds-muted mt-0.5">
                Fill out the slip below. Our dispatch desk will assign a rider immediately.
            </p>
        </div>

        <div class="text-left sm:text-right bg-hds-bg px-3.5 py-2 rounded-xl border border-hds-line">
            <span class="block text-[11px] uppercase tracking-wider text-hds-muted font-bold">Standard Hours</span>
            <span class="block text-sm font-extrabold text-hds-ink">{{ setting('hours_daily', config('hds.hours.daily')) }}</span>
        </div>
    </div>

    <!-- Order Submission Form -->
    <form action="{{ route('order.store') }}" method="POST" class="space-y-5">
        @csrf

        {{-- Honeypot field for bot/spam prevention (invisible to humans) --}}
        <div class="hidden" aria-hidden="true">
            <label for="website">Leave this field blank</label>
            <input type="text" name="website" id="website" tabindex="-1" autocomplete="off" value="">
        </div>

        <!-- Name & Phone Row -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="name" class="block font-heading font-bold text-xs uppercase tracking-wider text-hds-ink mb-1">
                    Your Full Name <span class="text-hds-red">*</span>
                </label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required
                       placeholder="e.g. Ali Khan"
                       class="w-full px-4 py-3 rounded-xl border-2 border-hds-line bg-hds-bg text-hds-ink placeholder-slate-400 focus:border-hds-red focus:ring-0 focus:outline-none transition text-sm">
                @error('name')
                    <p class="text-hds-red text-xs mt-1 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="phone" class="block font-heading font-bold text-xs uppercase tracking-wider text-hds-ink mb-1">
                    Phone / Mobile Number <span class="text-hds-red">*</span>
                </label>
                <input type="text" name="phone" id="phone" value="{{ old('phone') }}" required
                       placeholder="e.g. 0300-1234567"
                       class="w-full px-4 py-3 rounded-xl border-2 border-hds-line bg-hds-bg text-hds-ink placeholder-slate-400 focus:border-hds-red focus:ring-0 focus:outline-none transition text-sm">
                @error('phone')
                    <p class="text-hds-red text-xs mt-1 font-semibold">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Pickup Shop / Mart / Area -->
        <div>
            <label for="pickup_shop" class="block font-heading font-bold text-xs uppercase tracking-wider text-hds-ink mb-1">
                Pickup Shop / Store Name & Area <span class="text-hds-red">*</span>
            </label>
            <input type="text" name="pickup_shop" id="pickup_shop" value="{{ old('pickup_shop') }}" required
                   placeholder="e.g. Supermarket (Auto Bhan) or Local Bakery (Saddar)"
                   class="w-full px-4 py-3 rounded-xl border-2 border-hds-line bg-hds-bg text-hds-ink placeholder-slate-400 focus:border-hds-red focus:ring-0 focus:outline-none transition text-sm">
            @error('pickup_shop')
                <p class="text-hds-red text-xs mt-1 font-semibold">{{ $message }}</p>
            @enderror
        </div>

        <!-- Items Description -->
        <div>
            <label for="items" class="block font-heading font-bold text-xs uppercase tracking-wider text-hds-ink mb-1">
                Items to Buy or Pick Up (List details & quantity) <span class="text-hds-red">*</span>
            </label>
            <textarea name="items" id="items" rows="3" required
                      placeholder="e.g. 1 Coffee Cake, 2 boxes Panadol Extra, 1L Olpers Milk, etc."
                      class="w-full px-4 py-3 rounded-xl border-2 border-hds-line bg-hds-bg text-hds-ink placeholder-slate-400 focus:border-hds-red focus:ring-0 focus:outline-none transition text-sm">{{ old('items') }}</textarea>
            @error('items')
                <p class="text-hds-red text-xs mt-1 font-semibold">{{ $message }}</p>
            @enderror
        </div>

        <!-- Delivery Address -->
        <div>
            <label for="address" class="block font-heading font-bold text-xs uppercase tracking-wider text-hds-ink mb-1">
                Your Delivery Drop-off Address in Hyderabad <span class="text-hds-red">*</span>
            </label>
            <textarea name="address" id="address" rows="2" required
                      placeholder="e.g. House 42, Block C, Latifabad Unit 7, near City Gate"
                      class="w-full px-4 py-3 rounded-xl border-2 border-hds-line bg-hds-bg text-hds-ink placeholder-slate-400 focus:border-hds-red focus:ring-0 focus:outline-none transition text-sm">{{ old('address') }}</textarea>
            @error('address')
                <p class="text-hds-red text-xs mt-1 font-semibold">{{ $message }}</p>
            @enderror
        </div>

        <!-- Consent Checkbox -->
        <div class="pt-1">
            <label class="flex items-start gap-2.5 cursor-pointer select-none">
                <input type="checkbox" name="consent" value="1" {{ old('consent') ? 'checked' : '' }} required
                       class="mt-1 rounded border-2 border-hds-line text-hds-wa shadow-xs focus:ring-hds-wa">
                <span class="text-xs text-hds-muted leading-relaxed">
                    I agree to the <a href="{{ route('terms') }}" target="_blank" class="text-hds-navy font-bold underline hover:text-hds-red">Terms of Service</a> and consent to HDS storing my delivery details in accordance with the <a href="{{ route('privacy') }}" target="_blank" class="text-hds-navy font-bold underline hover:text-hds-red">Privacy Policy</a>.
                </span>
            </label>
            @error('consent')
                <p class="text-hds-red text-xs mt-1 font-semibold">{{ $message }}</p>
            @enderror
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
            <button type="submit" class="w-full hds-btn hds-btn-wa py-4 text-base font-bold shadow-md flex items-center justify-center gap-2">
                <span>Dispatch Delivery Order</span>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </button>
        </div>

        <!-- WhatsApp Alternative -->
        @php
            $waNum = setting('whatsapp', config('hds.whatsapp'));
        @endphp
        @if ($waNum)
            <div class="text-center pt-2">
                <p class="text-xs text-hds-muted">
                    Prefer to order on WhatsApp?
                    <a href="https://wa.me/{{ preg_replace('/\D+/', '', $waNum) }}" target="_blank" rel="noopener" class="text-hds-wa hover:underline font-bold">
                        Click here to message our rider desk directly
                    </a>
                </p>
                <p class="text-[11px] text-hds-muted/80 mt-1.5">
                    Motorbike limit: 15 kg max &bull; Fair distance charges confirmed before dispatch &bull; <a href="{{ route('home') }}#how" class="underline hover:text-hds-red font-semibold">View Ordering Guidelines</a>
                </p>
            </div>
        @endif
    </form>
</div>
