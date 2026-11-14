<x-public-layout title="Privacy Policy">
    <div class="bg-gradient-to-b from-brand-sky-light/40 to-white py-12 sm:py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumbs -->
            <nav class="flex items-center gap-2 text-xs text-slate-500 mb-6">
                <a href="{{ route('home') }}" class="hover:text-brand-sky-deep">Home</a>
                <span>/</span>
                <span class="text-slate-800 font-bold">Privacy Policy</span>
            </nav>

            <!-- Disclaimer Notice Box -->
            <div class="mb-8 p-4 sm:p-5 rounded-2xl bg-amber-50 border-2 border-amber-200 text-amber-900 text-xs sm:text-sm leading-relaxed">
                <span class="font-bold uppercase tracking-wider block mb-1">Notice to Business Client and Users:</span>
                This Privacy Policy is a preliminary draft provided for operational transparency. It does not constitute formal legal advice. Please review with qualified legal counsel to adapt to your specific corporate and provincial requirements.
            </div>

            <div class="bg-white rounded-3xl border-2 border-sky-100 p-6 sm:p-10 shadow-sm space-y-8 text-slate-700 leading-relaxed text-sm sm:text-base">
                <div>
                    <h1 class="font-heading font-extrabold text-3xl sm:text-4xl text-slate-900 mb-3">
                        Privacy Policy
                    </h1>
                    <p class="text-xs text-slate-500">
                        Last Updated: {{ date('F Y') }} &bull; Effective for Home Delivery Services Hyderabad (HDS)
                    </p>
                </div>

                <section class="space-y-3">
                    <h2 class="font-heading font-bold text-xl text-slate-900">1. Information We Collect</h2>
                    <p>
                        When you submit a delivery request or order slip through HDS Hyderabad, we collect only the personal information required to safely fulfill and coordinate your doorstep delivery:
                    </p>
                    <ul class="list-disc pl-5 space-y-1.5 text-slate-600">
                        <li><strong>Recipient Name:</strong> To identify the customer upon rider arrival.</li>
                        <li><strong>Phone Number:</strong> To contact you for order confirmations, rider updates, and delivery confirmations.</li>
                        <li><strong>Pickup Shop / Store Name:</strong> To instruct our rider where to collect your items.</li>
                        <li><strong>Order Item Description:</strong> Details of the items you require purchased or collected.</li>
                        <li><strong>Delivery Address:</strong> House number, street, area, and nearby landmark in Hyderabad, Sindh.</li>
                    </ul>
                </section>

                <section class="space-y-3">
                    <h2 class="font-heading font-bold text-xl text-slate-900">2. How We Use Your Information</h2>
                    <p>
                        Your details are used strictly for order fulfillment operations:
                    </p>
                    <ul class="list-disc pl-5 space-y-1.5 text-slate-600">
                        <li>Dispatching your order details to an assigned delivery rider.</li>
                        <li>Opening pre-filled order coordination chats via official WhatsApp communication channels.</li>
                        <li>Logging operational dispatch slips in our administrative desk to track delivery status.</li>
                        <li>Resolving any dispute, missing item inquiry, or delivery charge verification.</li>
                    </ul>
                    <p>
                        We do <strong>not</strong> sell, rent, or trade your personal contact details to any third-party marketing companies.
                    </p>
                </section>

                <section class="space-y-3">
                    <h2 class="font-heading font-bold text-xl text-slate-900">3. Data Retention & Security</h2>
                    <p>
                        Order records are retained in our secure database for operational tracking and customer support reference. Access is restricted to authorized HDS dispatch coordinators. While no internet-based transmission is guaranteed 100% secure, we apply industry-standard validation, encryption, and administrative authentication.
                    </p>
                </section>

                <section class="space-y-3">
                    <h2 class="font-heading font-bold text-xl text-slate-900">4. Your Rights</h2>
                    <p>
                        You have the right to request access to the order details we have stored about you or ask for your contact information to be updated or removed from past dispatch logs. To exercise this, contact our support desk directly via WhatsApp or phone.
                    </p>
                </section>

                <section class="space-y-3 pt-4 border-t border-sky-100">
                    <h2 class="font-heading font-bold text-xl text-slate-900">5. Contact Our Privacy Officer</h2>
                    <p>
                        For any questions regarding this policy or your personal data, reach out to HDS Hyderabad:
                    </p>
                    <div class="p-4 rounded-2xl bg-brand-sky-light/50 border border-sky-100 text-sm space-y-1">
                        <div><strong>Business Name:</strong> {{ setting('site_name', config('app.name', 'HDS Hyderabad')) }}</div>
                        <div><strong>Helpline:</strong> {{ setting('phone', config('hds.phone')) }}</div>
                        <div><strong>WhatsApp:</strong> +{{ setting('whatsapp', config('hds.whatsapp')) }}</div>
                        <div><strong>Coverage Area:</strong> {{ setting('address', config('hds.address', 'Hyderabad, Sindh, Pakistan')) }}</div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-public-layout>
