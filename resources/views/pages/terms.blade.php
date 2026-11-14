<x-public-layout title="Terms of Service">
    <div class="bg-gradient-to-b from-brand-sky-light/40 to-white py-12 sm:py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumbs -->
            <nav class="flex items-center gap-2 text-xs text-slate-500 mb-6">
                <a href="{{ route('home') }}" class="hover:text-brand-sky-deep">Home</a>
                <span>/</span>
                <span class="text-slate-800 font-bold">Terms of Service</span>
            </nav>

            <!-- Disclaimer Notice Box -->
            <div class="mb-8 p-4 sm:p-5 rounded-2xl bg-amber-50 border-2 border-amber-200 text-amber-900 text-xs sm:text-sm leading-relaxed">
                <span class="font-bold uppercase tracking-wider block mb-1">Notice to Business Client and Users:</span>
                These Terms of Service are a preliminary operational draft for customer clarity. They do not constitute formal legal advice. Please have qualified legal counsel review before finalizing commercial deployment.
            </div>

            <div class="bg-white rounded-3xl border-2 border-sky-100 p-6 sm:p-10 shadow-sm space-y-8 text-slate-700 leading-relaxed text-sm sm:text-base">
                <div>
                    <h1 class="font-heading font-extrabold text-3xl sm:text-4xl text-slate-900 mb-3">
                        Terms of Service
                    </h1>
                    <p class="text-xs text-slate-500">
                        Last Updated: {{ date('F Y') }} &bull; Effective for Home Delivery Services Hyderabad (HDS)
                    </p>
                </div>

                <section class="space-y-3">
                    <h2 class="font-heading font-bold text-xl text-slate-900">1. Service Scope</h2>
                    <p>
                        Home Delivery Services Hyderabad (HDS) operates as an on-demand local procurement and courier service. We collect items, food, groceries, baked goods, medicines, and packages from designated merchants in Hyderabad and deliver them directly to your specified address.
                    </p>
                </section>

                <section class="space-y-3">
                    <h2 class="font-heading font-bold text-xl text-slate-900">2. Ordering, Dispatch & Payment</h2>
                    <ul class="list-disc pl-5 space-y-1.5 text-slate-600">
                        <li><strong>Cash on Delivery (COD):</strong> Unless explicitly arranged otherwise, all product purchase costs and delivery fees are payable in cash to the rider upon parcel handover.</li>
                        <li><strong>Receipts & Invoices:</strong> Riders provide the original store receipt or bill for collected items whenever issued by the vendor.</li>
                        <li><strong>Delivery Charges:</strong> Delivery charges vary based on distance, time of dispatch, and weather conditions. Base charges start as indicated on our website and are confirmed with the customer before rider departure.</li>
                    </ul>
                </section>

                <section class="space-y-3">
                    <h2 class="font-heading font-bold text-xl text-slate-900">3. Prohibited & Restricted Items</h2>
                    <p>
                        HDS strictly prohibits the transport or purchase of unlawful goods, including unlicensed weapons, illicit substances, stolen items, or hazardous chemicals under Pakistani law. We reserve the immediate right to cancel any delivery request that violates local regulations.
                    </p>
                </section>

                <section class="space-y-3">
                    <h2 class="font-heading font-bold text-xl text-slate-900">4. Cancellations & Return Policy</h2>
                    <p>
                        Once a rider has purchased perishable food, bakery goods, or customized merchandise from a store on your behalf, the order cannot be cancelled without paying the incurred merchant bill. If an item is unavailable or out of stock at the requested shop, our dispatcher will contact you immediately to suggest alternatives.
                    </p>
                </section>

                <section class="space-y-3">
                    <h2 class="font-heading font-bold text-xl text-slate-900">5. Limitation of Liability</h2>
                    <p>
                        HDS is an intermediary courier and delivery agent. We do not manufacture third-party products. Any manufacturing defect, expiration date issue from sealed merchant packaging, or warranty claim is the responsibility of the vendor where the goods were purchased.
                    </p>
                </section>

                <section class="space-y-3 pt-4 border-t border-sky-100">
                    <h2 class="font-heading font-bold text-xl text-slate-900">6. Customer Support</h2>
                    <p>
                        If you encounter an issue with your delivery or wish to provide rider feedback, contact our operations desk:
                    </p>
                    <div class="p-4 rounded-2xl bg-brand-sky-light/50 border border-sky-100 text-sm space-y-1">
                        <div><strong>Operations Helpline:</strong> {{ setting('phone', config('hds.phone')) }}</div>
                        <div><strong>WhatsApp Support:</strong> +{{ setting('whatsapp', config('hds.whatsapp')) }}</div>
                        <div><strong>Daily Operating Hours:</strong> {{ setting('hours_daily', config('hds.hours.daily')) }}</div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-public-layout>
