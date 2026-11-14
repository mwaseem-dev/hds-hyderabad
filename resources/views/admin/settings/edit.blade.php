<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="inline-block text-[10px] font-extrabold uppercase tracking-widest bg-brand-sky-tint text-brand-sky-deep px-2.5 py-0.5 rounded-full mb-1">
                    Global Configuration
                </span>
                <h1 class="font-heading font-extrabold text-2xl text-slate-900">
                    Site Settings &amp; Content
                </h1>
                <p class="text-xs text-gray-500 mt-1">
                    Manage business identity, contact channels, operating hours, SEO and page copy
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-8" x-data="{ currentTab: 'business' }">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-xl text-emerald-800 text-sm font-bold flex items-center justify-between shadow-xs">
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-brand-red-light border-l-4 border-brand-red p-4 rounded-xl text-brand-red text-sm font-bold space-y-1 shadow-xs">
                    <p class="font-extrabold">Please correct the errors below:</p>
                    <ul class="list-disc list-inside text-xs font-normal">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Navigation Tabs -->
            <div class="flex flex-wrap gap-2 border-b-2 border-sky-100 pb-3">
                <button type="button" @click="currentTab = 'business'"
                        :class="currentTab === 'business' ? 'bg-brand-sky-deep text-white shadow-sm' : 'bg-white text-slate-700 hover:border-brand-sky border-2 border-sky-100'"
                        class="px-4 py-2 rounded-xl text-xs font-heading font-extrabold transition">
                    🏢 Business &amp; Contact
                </button>
                <button type="button" @click="currentTab = 'hours'"
                        :class="currentTab === 'hours' ? 'bg-brand-sky-deep text-white shadow-sm' : 'bg-white text-slate-700 hover:border-brand-sky border-2 border-sky-100'"
                        class="px-4 py-2 rounded-xl text-xs font-heading font-extrabold transition">
                    🕒 Operating Hours
                </button>
                <button type="button" @click="currentTab = 'homepage'"
                        :class="currentTab === 'homepage' ? 'bg-brand-sky-deep text-white shadow-sm' : 'bg-white text-slate-700 hover:border-brand-sky border-2 border-sky-100'"
                        class="px-4 py-2 rounded-xl text-xs font-heading font-extrabold transition">
                    🏠 Home Page
                </button>
                <button type="button" @click="currentTab = 'howitworks'"
                        :class="currentTab === 'howitworks' ? 'bg-brand-sky-deep text-white shadow-sm' : 'bg-white text-slate-700 hover:border-brand-sky border-2 border-sky-100'"
                        class="px-4 py-2 rounded-xl text-xs font-heading font-extrabold transition">
                    ⚡ How It Works
                </button>
                <button type="button" @click="currentTab = 'about'"
                        :class="currentTab === 'about' ? 'bg-brand-sky-deep text-white shadow-sm' : 'bg-white text-slate-700 hover:border-brand-sky border-2 border-sky-100'"
                        class="px-4 py-2 rounded-xl text-xs font-heading font-extrabold transition">
                    📖 About Page
                </button>
                <button type="button" @click="currentTab = 'pricing'"
                        :class="currentTab === 'pricing' ? 'bg-brand-sky-deep text-white shadow-sm' : 'bg-white text-slate-700 hover:border-brand-sky border-2 border-sky-100'"
                        class="px-4 py-2 rounded-xl text-xs font-heading font-extrabold transition">
                    💡 Pricing Notice
                </button>
                <button type="button" @click="currentTab = 'seo'"
                        :class="currentTab === 'seo' ? 'bg-brand-sky-deep text-white shadow-sm' : 'bg-white text-slate-700 hover:border-brand-sky border-2 border-sky-100'"
                        class="px-4 py-2 rounded-xl text-xs font-heading font-extrabold transition">
                    🔍 Footer &amp; SEO
                </button>
            </div>

            <!-- Settings Form -->
            <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- TAB 1: BUSINESS & CONTACT INFO -->
                <div x-show="currentTab === 'business'" class="bg-white rounded-2xl p-6 sm:p-8 border-2 border-sky-100 shadow-sm space-y-6">
                    <div class="border-b border-sky-100 pb-4">
                        <h2 class="font-heading font-extrabold text-lg text-slate-900">Business Details &amp; Contact Info</h2>
                        <p class="text-xs text-gray-500">Official brand name, contact helplines, location, and logo</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label for="site_name" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1.5">
                                Site / Business Name <span class="text-brand-red">*</span>
                            </label>
                            <input type="text" name="site_name" id="site_name" value="{{ old('site_name', $settings['site_name'] ?? '') }}" required
                                   class="w-full px-4 py-3 rounded-xl border border-sky-200 text-slate-900 text-sm focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25 transition">
                            @error('site_name') <p class="text-brand-red text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="site_tagline" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1.5">
                                Brand Subtitle / Tagline
                            </label>
                            <input type="text" name="site_tagline" id="site_tagline" value="{{ old('site_tagline', $settings['site_tagline'] ?? '') }}"
                                   class="w-full px-4 py-3 rounded-xl border border-sky-200 text-slate-900 text-sm focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25 transition">
                            @error('site_tagline') <p class="text-brand-red text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label for="phone" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1.5">
                                Phone Helpline <span class="text-brand-red">*</span>
                            </label>
                            <input type="text" name="phone" id="phone" value="{{ old('phone', $settings['phone'] ?? '') }}" required
                                   placeholder="e.g. +92 300 1234567"
                                   class="w-full px-4 py-3 rounded-xl border border-sky-200 text-slate-900 text-sm focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25 transition">
                            @error('phone') <p class="text-brand-red text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="whatsapp" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1.5">
                                WhatsApp Number <span class="text-brand-red">*</span>
                            </label>
                            <input type="text" name="whatsapp" id="whatsapp" value="{{ old('whatsapp', $settings['whatsapp'] ?? '') }}" required
                                   placeholder="e.g. 03001234567 or 923001234567"
                                   class="w-full px-4 py-3 rounded-xl border border-sky-200 text-slate-900 text-sm focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25 transition">
                            <p class="text-[11px] text-gray-400 mt-1">Accepts local (0300...) or international format; automatically stored in wa.me format without +</p>
                            @error('whatsapp') <p class="text-brand-red text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label for="email" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1.5">
                                Support Email
                            </label>
                            <input type="email" name="email" id="email" value="{{ old('email', $settings['email'] ?? '') }}"
                                   placeholder="info@hdshyderabad.com"
                                   class="w-full px-4 py-3 rounded-xl border border-sky-200 text-slate-900 text-sm focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25 transition">
                            @error('email') <p class="text-brand-red text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="facebook_url" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1.5">
                                Facebook Page URL
                            </label>
                            <input type="url" name="facebook_url" id="facebook_url" value="{{ old('facebook_url', $settings['facebook_url'] ?? '') }}"
                                   placeholder="https://www.facebook.com/..."
                                   class="w-full px-4 py-3 rounded-xl border border-sky-200 text-slate-900 text-sm focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25 transition">
                            @error('facebook_url') <p class="text-brand-red text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="address" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1.5">
                            Office / Headquarter Address
                        </label>
                        <input type="text" name="address" id="address" value="{{ old('address', $settings['address'] ?? '') }}"
                               placeholder="e.g. Hyderabad, Sindh, Pakistan"
                               class="w-full px-4 py-3 rounded-xl border border-sky-200 text-slate-900 text-sm focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25 transition">
                        @error('address') <p class="text-brand-red text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Logo Upload -->
                    <div class="pt-4 border-t border-sky-100">
                        <label class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-2">
                            Brand Logo Image <span class="text-gray-400 font-normal">(Optional)</span>
                        </label>

                        @if (! empty($settings['logo_image']))
                            <div class="flex items-center gap-4 mb-4 p-3.5 bg-brand-sky-light rounded-xl border border-sky-200">
                                <img src="{{ asset('storage/' . $settings['logo_image']) }}" alt="Current Logo" class="h-12 w-auto object-contain bg-brand-sky-deep p-1.5 rounded-lg">
                                <div class="text-xs text-gray-600">
                                    <p class="font-extrabold text-slate-900">Current Custom Logo Uploaded</p>
                                    <label class="inline-flex items-center gap-1.5 text-brand-red font-bold cursor-pointer mt-1">
                                        <input type="checkbox" name="remove_logo" value="1" class="rounded text-brand-red">
                                        <span>Remove custom logo &amp; revert to default text monogram badge</span>
                                    </label>
                                </div>
                            </div>
                        @endif

                        <input type="file" name="logo" id="logo" accept="image/jpeg,image/png,image/webp"
                               class="block w-full text-xs text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-heading file:font-extrabold file:bg-brand-sky-tint file:text-brand-sky-deep hover:file:bg-sky-200 cursor-pointer">
                        <p class="text-[11px] text-gray-400 mt-1">Max 2 MB. Allowed formats: JPG, PNG, WEBP. If empty, uses the clean default monogram.</p>
                        @error('logo') <p class="text-brand-red text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <!-- TAB 2: OPERATING HOURS -->
                <div x-show="currentTab === 'hours'" x-cloak class="bg-white rounded-2xl p-6 sm:p-8 border-2 border-sky-100 shadow-sm space-y-6">
                    <div class="border-b border-sky-100 pb-4">
                        <h2 class="font-heading font-extrabold text-lg text-slate-900">Operating Hours</h2>
                        <p class="text-xs text-gray-500">Plain text fields displayed on header, footer, home, and contact pages</p>
                    </div>

                    <div>
                        <label for="hours_daily" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1.5">
                            Standard Daily Hours (Saturday — Thursday)
                        </label>
                        <input type="text" name="hours_daily" id="hours_daily" value="{{ old('hours_daily', $settings['hours_daily'] ?? '') }}"
                               placeholder="e.g. 9:00 AM – 10:30 PM"
                               class="w-full px-4 py-3 rounded-xl border border-sky-200 text-slate-900 text-sm focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25 transition">
                        @error('hours_daily') <p class="text-brand-red text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="hours_friday" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1.5">
                            Friday Hours
                        </label>
                        <input type="text" name="hours_friday" id="hours_friday" value="{{ old('hours_friday', $settings['hours_friday'] ?? '') }}"
                               placeholder="e.g. 9:00 AM – 12:30 PM, 2:30 PM – 10:30 PM"
                               class="w-full px-4 py-3 rounded-xl border border-sky-200 text-slate-900 text-sm focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25 transition">
                        @error('hours_friday') <p class="text-brand-red text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="hours_friday_note" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1.5">
                            Friday Prayer Break Note
                        </label>
                        <input type="text" name="hours_friday_note" id="hours_friday_note" value="{{ old('hours_friday_note', $settings['hours_friday_note'] ?? '') }}"
                               placeholder="e.g. Midday break on Fridays for prayer (confirm exact hours with client)"
                               class="w-full px-4 py-3 rounded-xl border border-sky-200 text-slate-900 text-sm focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25 transition">
                        @error('hours_friday_note') <p class="text-brand-red text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <!-- TAB 3: HOMEPAGE CONTENT -->
                <div x-show="currentTab === 'homepage'" x-cloak class="bg-white rounded-2xl p-6 sm:p-8 border-2 border-sky-100 shadow-sm space-y-6">
                    <div class="border-b border-sky-100 pb-4">
                        <h2 class="font-heading font-extrabold text-lg text-slate-900">Home Page Content &amp; Badges</h2>
                        <p class="text-xs text-gray-500">Customize the hero headline, subheadline, announcement bar, and real stats display</p>
                    </div>

                    <div>
                        <label for="announcement_text" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1.5">
                            Top Announcement Bar Text
                        </label>
                        <input type="text" name="announcement_text" id="announcement_text" value="{{ old('announcement_text', $settings['announcement_text'] ?? '') }}"
                               placeholder="📍 Serving All Hyderabad & Surrounding Areas"
                               class="w-full px-4 py-3 rounded-xl border border-sky-200 text-slate-900 text-sm focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25 transition">
                        <p class="text-[11px] text-gray-400 mt-1">Leave empty to hide this notice.</p>
                        @error('announcement_text') <p class="text-brand-red text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label for="hero_badge" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1.5">
                                Hero Pill Badge
                            </label>
                            <input type="text" name="hero_badge" id="hero_badge" value="{{ old('hero_badge', $settings['hero_badge'] ?? '') }}"
                                   placeholder="🏍️ Hyderabad's On-Demand City Delivery Service"
                                   class="w-full px-4 py-3 rounded-xl border border-sky-200 text-slate-900 text-sm focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25 transition">
                            @error('hero_badge') <p class="text-brand-red text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="hero_payment_note" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1.5">
                                Payment Method Badge
                            </label>
                            <input type="text" name="hero_payment_note" id="hero_payment_note" value="{{ old('hero_payment_note', $settings['hero_payment_note'] ?? '') }}"
                                   placeholder="Cash on Delivery"
                                   class="w-full px-4 py-3 rounded-xl border border-sky-200 text-slate-900 text-sm focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25 transition">
                            @error('hero_payment_note') <p class="text-brand-red text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="hero_headline" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1.5">
                            Hero Main Headline
                        </label>
                        <input type="text" name="hero_headline" id="hero_headline" value="{{ old('hero_headline', $settings['hero_headline'] ?? '') }}"
                               class="w-full px-4 py-3 rounded-xl border border-sky-200 text-slate-900 text-sm focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25 transition">
                        @error('hero_headline') <p class="text-brand-red text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="hero_subheadline" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1.5">
                            Hero Subheadline / Bio
                        </label>
                        <textarea name="hero_subheadline" id="hero_subheadline" rows="3"
                                  class="w-full px-4 py-3 rounded-xl border border-sky-200 text-slate-900 text-sm focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25 transition">{{ old('hero_subheadline', $settings['hero_subheadline'] ?? '') }}</textarea>
                        @error('hero_subheadline') <p class="text-brand-red text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Real Deliveries Statistic Toggle (Rule 9) -->
                    <div class="p-4 bg-brand-yellow-light rounded-xl border border-brand-yellow/60 space-y-2">
                        <div class="flex items-center gap-3">
                            <input type="checkbox" name="show_completed_orders_stat" id="show_completed_orders_stat" value="1"
                                   {{ old('show_completed_orders_stat', ($settings['show_completed_orders_stat'] ?? '0') === '1') ? 'checked' : '' }}
                                   class="rounded border-sky-300 text-brand-sky-deep shadow-xs focus:ring-brand-sky">
                            <label for="show_completed_orders_stat" class="font-heading font-extrabold text-sm text-slate-900">
                                Display real fulfilled deliveries count in the Hero highlights row
                            </label>
                        </div>
                        <p class="text-xs text-amber-900 pl-6 leading-relaxed">
                            When enabled, displays <strong>"X deliveries completed"</strong> on the home page using a real database query. If the completed count is 0 or this toggle is disabled, this block is completely hidden. Never shows fake or invented numbers.
                        </p>
                    </div>

                    <div>
                        <label for="coverage_areas" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1.5">
                            Local Hyderabad Coverage Localities
                        </label>
                        <textarea name="coverage_areas" id="coverage_areas" rows="2"
                                  class="w-full px-4 py-3 rounded-xl border border-sky-200 text-slate-900 text-sm focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25 transition">{{ old('coverage_areas', $settings['coverage_areas'] ?? '') }}</textarea>
                        @error('coverage_areas') <p class="text-brand-red text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <!-- TAB 4: HOW IT WORKS (3 STEPS) -->
                <div x-show="currentTab === 'howitworks'" x-cloak class="bg-white rounded-2xl p-6 sm:p-8 border-2 border-sky-100 shadow-sm space-y-6">
                    <div class="border-b border-sky-100 pb-4">
                        <h2 class="font-heading font-extrabold text-lg text-slate-900">How It Works (3 Steps)</h2>
                        <p class="text-xs text-gray-500">Configure the 3-step walkthrough shown to customers</p>
                    </div>

                    <!-- Step 1 -->
                    <div class="p-5 bg-brand-sky-light/50 rounded-xl border border-sky-100 space-y-4">
                        <span class="inline-block bg-brand-sky-deep text-white px-3 py-0.5 rounded-full text-xs font-extrabold">Step 01</span>
                        <div>
                            <label for="step_1_title" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1">
                                Step 1 Title
                            </label>
                            <input type="text" name="step_1_title" id="step_1_title" value="{{ old('step_1_title', $settings['step_1_title'] ?? '') }}"
                                   class="w-full px-4 py-2.5 rounded-xl border border-sky-200 text-slate-900 text-sm focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25">
                        </div>
                        <div>
                            <label for="step_1_desc" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1">
                                Step 1 Description
                            </label>
                            <textarea name="step_1_desc" id="step_1_desc" rows="2"
                                      class="w-full px-4 py-2.5 rounded-xl border border-sky-200 text-slate-900 text-sm focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25">{{ old('step_1_desc', $settings['step_1_desc'] ?? '') }}</textarea>
                        </div>
                    </div>

                    <!-- Step 2 -->
                    <div class="p-5 bg-brand-sky-light/50 rounded-xl border border-sky-100 space-y-4">
                        <span class="inline-block bg-brand-sky-deep text-white px-3 py-0.5 rounded-full text-xs font-extrabold">Step 02</span>
                        <div>
                            <label for="step_2_title" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1">
                                Step 2 Title
                            </label>
                            <input type="text" name="step_2_title" id="step_2_title" value="{{ old('step_2_title', $settings['step_2_title'] ?? '') }}"
                                   class="w-full px-4 py-2.5 rounded-xl border border-sky-200 text-slate-900 text-sm focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25">
                        </div>
                        <div>
                            <label for="step_2_desc" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1">
                                Step 2 Description
                            </label>
                            <textarea name="step_2_desc" id="step_2_desc" rows="2"
                                      class="w-full px-4 py-2.5 rounded-xl border border-sky-200 text-slate-900 text-sm focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25">{{ old('step_2_desc', $settings['step_2_desc'] ?? '') }}</textarea>
                        </div>
                    </div>

                    <!-- Step 3 -->
                    <div class="p-5 bg-brand-sky-light/50 rounded-xl border border-sky-100 space-y-4">
                        <span class="inline-block bg-brand-sky-deep text-white px-3 py-0.5 rounded-full text-xs font-extrabold">Step 03</span>
                        <div>
                            <label for="step_3_title" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1">
                                Step 3 Title
                            </label>
                            <input type="text" name="step_3_title" id="step_3_title" value="{{ old('step_3_title', $settings['step_3_title'] ?? '') }}"
                                   class="w-full px-4 py-2.5 rounded-xl border border-sky-200 text-slate-900 text-sm focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25">
                        </div>
                        <div>
                            <label for="step_3_desc" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1">
                                Step 3 Description
                            </label>
                            <textarea name="step_3_desc" id="step_3_desc" rows="2"
                                      class="w-full px-4 py-2.5 rounded-xl border border-sky-200 text-slate-900 text-sm focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25">{{ old('step_3_desc', $settings['step_3_desc'] ?? '') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- TAB 5: ABOUT PAGE -->
                <div x-show="currentTab === 'about'" x-cloak class="bg-white rounded-2xl p-6 sm:p-8 border-2 border-sky-100 shadow-sm space-y-6">
                    <div class="border-b border-sky-100 pb-4">
                        <h2 class="font-heading font-extrabold text-lg text-slate-900">About Us Page Narrative &amp; Values</h2>
                        <p class="text-xs text-gray-500">Edit the story narrative and 4 company guarantee cards</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label for="about_headline" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1.5">
                                Header Title
                            </label>
                            <input type="text" name="about_headline" id="about_headline" value="{{ old('about_headline', $settings['about_headline'] ?? '') }}"
                                   class="w-full px-4 py-3 rounded-xl border border-sky-200 text-slate-900 text-sm focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25">
                        </div>

                        <div>
                            <label for="about_story_title" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1.5">
                                Story Section Heading
                            </label>
                            <input type="text" name="about_story_title" id="about_story_title" value="{{ old('about_story_title', $settings['about_story_title'] ?? '') }}"
                                   class="w-full px-4 py-3 rounded-xl border border-sky-200 text-slate-900 text-sm focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25">
                        </div>
                    </div>

                    <div>
                        <label for="about_subheadline" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1.5">
                            Header Subtitle / Lead Paragraph
                        </label>
                        <input type="text" name="about_subheadline" id="about_subheadline" value="{{ old('about_subheadline', $settings['about_subheadline'] ?? '') }}"
                               class="w-full px-4 py-3 rounded-xl border border-sky-200 text-slate-900 text-sm focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25">
                    </div>

                    <div>
                        <label for="about_story_body" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1.5">
                            Story Narrative (Paragraphs separated by blank lines)
                        </label>
                        <textarea name="about_story_body" id="about_story_body" rows="6"
                                  class="w-full px-4 py-3 rounded-xl border border-sky-200 text-slate-900 text-sm focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25 leading-relaxed">{{ old('about_story_body', $settings['about_story_body'] ?? '') }}</textarea>
                    </div>

                    <!-- 4 Promise Cards -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-4 border-t border-sky-100">
                        <div class="p-4 bg-brand-sky-light/50 rounded-xl border border-sky-100 space-y-3">
                            <span class="text-xs font-extrabold text-brand-sky-deep">Promise Card 1</span>
                            <input type="text" name="about_promise_1_title" value="{{ old('about_promise_1_title', $settings['about_promise_1_title'] ?? '') }}" placeholder="Title" class="w-full px-3 py-2 rounded-lg border border-sky-200 text-xs font-bold">
                            <textarea name="about_promise_1_desc" rows="2" placeholder="Description" class="w-full px-3 py-2 rounded-lg border border-sky-200 text-xs">{{ old('about_promise_1_desc', $settings['about_promise_1_desc'] ?? '') }}</textarea>
                        </div>
                        <div class="p-4 bg-brand-sky-light/50 rounded-xl border border-sky-100 space-y-3">
                            <span class="text-xs font-extrabold text-brand-sky-deep">Promise Card 2</span>
                            <input type="text" name="about_promise_2_title" value="{{ old('about_promise_2_title', $settings['about_promise_2_title'] ?? '') }}" placeholder="Title" class="w-full px-3 py-2 rounded-lg border border-sky-200 text-xs font-bold">
                            <textarea name="about_promise_2_desc" rows="2" placeholder="Description" class="w-full px-3 py-2 rounded-lg border border-sky-200 text-xs">{{ old('about_promise_2_desc', $settings['about_promise_2_desc'] ?? '') }}</textarea>
                        </div>
                        <div class="p-4 bg-brand-sky-light/50 rounded-xl border border-sky-100 space-y-3">
                            <span class="text-xs font-extrabold text-brand-sky-deep">Promise Card 3</span>
                            <input type="text" name="about_promise_3_title" value="{{ old('about_promise_3_title', $settings['about_promise_3_title'] ?? '') }}" placeholder="Title" class="w-full px-3 py-2 rounded-lg border border-sky-200 text-xs font-bold">
                            <textarea name="about_promise_3_desc" rows="2" placeholder="Description" class="w-full px-3 py-2 rounded-lg border border-sky-200 text-xs">{{ old('about_promise_3_desc', $settings['about_promise_3_desc'] ?? '') }}</textarea>
                        </div>
                        <div class="p-4 bg-brand-sky-light/50 rounded-xl border border-sky-100 space-y-3">
                            <span class="text-xs font-extrabold text-brand-sky-deep">Promise Card 4</span>
                            <input type="text" name="about_promise_4_title" value="{{ old('about_promise_4_title', $settings['about_promise_4_title'] ?? '') }}" placeholder="Title" class="w-full px-3 py-2 rounded-lg border border-sky-200 text-xs font-bold">
                            <textarea name="about_promise_4_desc" rows="2" placeholder="Description" class="w-full px-3 py-2 rounded-lg border border-sky-200 text-xs">{{ old('about_promise_4_desc', $settings['about_promise_4_desc'] ?? '') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- TAB 6: SERVICES & PRICING -->
                <div x-show="currentTab === 'pricing'" x-cloak class="bg-white rounded-2xl p-6 sm:p-8 border-2 border-sky-100 shadow-sm space-y-6">
                    <div class="border-b border-sky-100 pb-4">
                        <h2 class="font-heading font-extrabold text-lg text-slate-900">Delivery Pricing Explanation</h2>
                        <p class="text-xs text-gray-500">Notice displayed below services explaining how distance charges are confirmed</p>
                    </div>

                    <div>
                        <label for="pricing_explanation" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1.5">
                            How Delivery Charges Are Calculated Notice
                        </label>
                        <textarea name="pricing_explanation" id="pricing_explanation" rows="4"
                                  class="w-full px-4 py-3 rounded-xl border border-sky-200 text-slate-900 text-sm focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25 leading-relaxed">{{ old('pricing_explanation', $settings['pricing_explanation'] ?? '') }}</textarea>
                        @error('pricing_explanation') <p class="text-brand-red text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <!-- TAB 7: FOOTER & SEO -->
                <div x-show="currentTab === 'seo'" x-cloak class="bg-white rounded-2xl p-6 sm:p-8 border-2 border-sky-100 shadow-sm space-y-6">
                    <div class="border-b border-sky-100 pb-4">
                        <h2 class="font-heading font-extrabold text-lg text-slate-900">Footer Copy &amp; SEO Meta Tags</h2>
                        <p class="text-xs text-gray-500">Search engine meta titles, descriptions, and footer legal text</p>
                    </div>

                    <div class="p-4 rounded-xl bg-brand-sky-light/60 border border-sky-100">
                        <label class="inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="publish_business_details" value="1" {{ old('publish_business_details', $settings['publish_business_details'] ?? '0') === '1' ? 'checked' : '' }}
                                   class="rounded border-sky-300 text-brand-sky-deep shadow-xs focus:ring-brand-sky">
                            <span class="ms-3 text-sm font-heading font-bold text-slate-900">Publish business details to search engines (Structured Data &amp; Social Previews)</span>
                        </label>
                        <p class="text-xs text-slate-500 mt-1 ms-7">When enabled and real business details (phone, street address, site name) are provided, structured LocalBusiness JSON-LD is output for search engines.</p>
                    </div>

                    <div>
                        <label for="price_range" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1.5">
                            Search Engine Price Range Indicator <span class="text-gray-400 font-normal">(Optional, e.g. Rs. 200 - Rs. 500)</span>
                        </label>
                        <input type="text" name="price_range" id="price_range" value="{{ old('price_range', $settings['price_range'] ?? '') }}"
                               placeholder="e.g. Rs. 200 - Rs. 500"
                               class="w-full px-4 py-3 rounded-xl border border-sky-200 text-slate-900 text-sm focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25">
                        <p class="text-[11px] text-gray-400 mt-1">If blank, priceRange will not be included in search engine structured data.</p>
                        @error('price_range') <p class="text-brand-red text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="meta_title" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1.5">
                            Default SEO Meta Title <span class="text-gray-400 font-normal">(Max 60 chars)</span>
                        </label>
                        <input type="text" name="meta_title" id="meta_title" maxlength="60" value="{{ old('meta_title', $settings['meta_title'] ?? '') }}"
                               class="w-full px-4 py-3 rounded-xl border border-sky-200 text-slate-900 text-sm focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25">
                        @error('meta_title') <p class="text-brand-red text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="meta_description" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1.5">
                            Default SEO Meta Description <span class="text-gray-400 font-normal">(Max 160 chars)</span>
                        </label>
                        <textarea name="meta_description" id="meta_description" rows="2" maxlength="160"
                                  class="w-full px-4 py-3 rounded-xl border border-sky-200 text-slate-900 text-sm focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25">{{ old('meta_description', $settings['meta_description'] ?? '') }}</textarea>
                        @error('meta_description') <p class="text-brand-red text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="footer_about" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1.5">
                            Footer Company Bio
                        </label>
                        <textarea name="footer_about" id="footer_about" rows="3"
                                  class="w-full px-4 py-3 rounded-xl border border-sky-200 text-slate-900 text-sm focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25">{{ old('footer_about', $settings['footer_about'] ?? '') }}</textarea>
                        @error('footer_about') <p class="text-brand-red text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label for="footer_copyright" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1.5">
                                Copyright Text Template
                            </label>
                            <input type="text" name="footer_copyright" id="footer_copyright" value="{{ old('footer_copyright', $settings['footer_copyright'] ?? '') }}"
                                   placeholder="© {year} {site_name}. All rights reserved."
                                   class="w-full px-4 py-3 rounded-xl border border-sky-200 text-slate-900 text-sm focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25">
                            <p class="text-[11px] text-gray-400 mt-1">Use <code>{year}</code> and <code>{site_name}</code> placeholders.</p>
                            @error('footer_copyright') <p class="text-brand-red text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="footer_tagline" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1.5">
                                Footer Bottom Tagline
                            </label>
                            <input type="text" name="footer_tagline" id="footer_tagline" value="{{ old('footer_tagline', $settings['footer_tagline'] ?? '') }}"
                                   placeholder="Fast, local, doorstep convenience across Hyderabad, Sindh."
                                   class="w-full px-4 py-3 rounded-xl border border-sky-200 text-slate-900 text-sm focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25">
                            @error('footer_tagline') <p class="text-brand-red text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <!-- Submit Button Bar -->
                <div class="bg-white rounded-2xl p-4 border-2 border-sky-100 shadow-sm flex items-center justify-between">
                    <span class="text-xs text-gray-500 font-medium">Changes apply immediately across the entire site</span>
                    <button type="submit"
                            class="px-8 py-3 rounded-xl font-heading font-extrabold text-xs uppercase tracking-wider bg-brand-yellow text-slate-900 hover:bg-brand-yellow-hover shadow-md hover:shadow-lg transition">
                        Save All Settings
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
