<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Site Settings Definition
    |--------------------------------------------------------------------------
    |
    | Define every manageable setting key, its initial default value, and its
    | validation rules in one central configuration. Only keys defined here
    | can be saved through the Settings management module.
    |
    */

    'keys' => [
        // Business & Contact Info
        'site_name' => [
            'default' => 'HDS Hyderabad',
            'rules' => ['required', 'string', 'max:100'],
        ],
        'site_tagline' => [
            'default' => 'Home Delivery Services',
            'rules' => ['nullable', 'string', 'max:150'],
        ],
        'phone' => [
            'default' => '+92 300 1234567',
            'rules' => ['required', 'string', 'max:30', 'regex:/^[0-9+\s\-()]+$/'],
        ],
        'whatsapp' => [
            'default' => '923001234567',
            'rules' => ['required', 'string', 'regex:/^\d{11,15}$/'],
        ],
        'email' => [
            'default' => 'info@hdshyderabad.com',
            'rules' => ['nullable', 'email', 'max:100'],
        ],
        'address' => [
            'default' => 'Hyderabad, Sindh, Pakistan',
            'rules' => ['nullable', 'string', 'max:255'],
        ],
        'facebook_url' => [
            'default' => 'https://www.facebook.com/homedeliveryserviceshyderabad',
            'rules' => ['nullable', 'url', 'starts_with:https://', 'max:255'],
        ],
        'logo_image' => [
            'default' => null,
            'rules' => ['nullable', 'string', 'max:255'],
        ],

        // Operating Hours
        'hours_daily' => [
            'default' => '9:00 AM – 10:30 PM',
            'rules' => ['nullable', 'string', 'max:100'],
        ],
        'hours_friday' => [
            'default' => '9:00 AM – 12:30 PM, 2:30 PM – 10:30 PM',
            'rules' => ['nullable', 'string', 'max:100'],
        ],
        'hours_friday_note' => [
            'default' => 'Midday break on Fridays for prayer (confirm exact hours with client)',
            'rules' => ['nullable', 'string', 'max:255'],
        ],

        // Homepage Content & Highlights
        'announcement_text' => [
            'default' => '📍 Serving All Hyderabad & Surrounding Areas',
            'rules' => ['nullable', 'string', 'max:255'],
        ],
        'hero_badge' => [
            'default' => "🏍️ Hyderabad's On-Demand City Delivery Service",
            'rules' => ['nullable', 'string', 'max:100'],
        ],
        'hero_headline' => [
            'default' => 'Anything from any shop, delivered to your door.',
            'rules' => ['nullable', 'string', 'max:200'],
        ],
        'hero_subheadline' => [
            'default' => 'Need groceries, bakery treats, medicine, or have an urgent parcel to send across town? Our riders purchase, pick up, and deliver anywhere in Hyderabad within minutes.',
            'rules' => ['nullable', 'string', 'max:500'],
        ],
        'hero_payment_note' => [
            'default' => 'Cash on Delivery',
            'rules' => ['nullable', 'string', 'max:100'],
        ],
        'show_completed_orders_stat' => [
            'default' => '0',
            'rules' => ['nullable', 'in:0,1'],
        ],
        'coverage_areas' => [
            // Neutral placeholder per rule 11
            'default' => 'Serving Hyderabad city areas including Saddar, Latifabad, Qasimabad, and surrounding neighborhoods.',
            'rules' => ['nullable', 'string', 'max:500'],
        ],

        // How It Works Steps
        'step_1_title' => [
            'default' => '1. Tell Us What You Need',
            'rules' => ['nullable', 'string', 'max:100'],
        ],
        'step_1_desc' => [
            'default' => 'Fill out our quick delivery slip or send a message via WhatsApp detailing the shop name and items you require.',
            'rules' => ['nullable', 'string', 'max:300'],
        ],
        'step_2_title' => [
            'default' => '2. Rider Purchases & Picks Up',
            'rules' => ['nullable', 'string', 'max:100'],
        ],
        'step_2_desc' => [
            'default' => 'Our rider heads straight to the designated store or pickup address, inspects the items, and obtains the receipt.',
            'rules' => ['nullable', 'string', 'max:300'],
        ],
        'step_3_title' => [
            'default' => '3. Doorstep Handover',
            'rules' => ['nullable', 'string', 'max:100'],
        ],
        'step_3_desc' => [
            'default' => 'Your delivery arrives at your door. Inspect your items, verify the original store bill, and settle the payment in cash.',
            'rules' => ['nullable', 'string', 'max:300'],
        ],

        // About Page Content & Company Promises
        'about_headline' => [
            'default' => 'About HDS Hyderabad',
            'rules' => ['nullable', 'string', 'max:100'],
        ],
        'about_subheadline' => [
            'default' => 'Connecting Hyderabad residents with any shop, bakery, supermarket, or pharmacy across the city through trusted, rapid, on-demand doorstep delivery.',
            'rules' => ['nullable', 'string', 'max:300'],
        ],
        'about_story_title' => [
            'default' => "Built for Hyderabad's Daily Life",
            'rules' => ['nullable', 'string', 'max:150'],
        ],
        'about_story_body' => [
            'default' => "Home Delivery Services Hyderabad (HDS) was founded with a straightforward goal: make city living simpler and stress-free. Whether you are at work and need lunch delivered, stuck at home taking care of a family member needing medicine, or a shop owner needing to send goods across town, our local delivery team is at your command.\n\nUnlike traditional courier companies that take 24–48 hours, we focus on immediate, intra-city runs. We visit the exact shop you specify, buy or pick up your items, keep the original bill, and bring everything right to your door.",
            'rules' => ['nullable', 'string', 'max:2000'],
        ],
        'about_promise_1_title' => [
            'default' => 'Same-Day Speed',
            'rules' => ['nullable', 'string', 'max:100'],
        ],
        'about_promise_1_desc' => [
            'default' => 'Most city runs completed within 30 to 60 minutes from shop confirmation.',
            'rules' => ['nullable', 'string', 'max:300'],
        ],
        'about_promise_2_title' => [
            'default' => 'Original Receipts',
            'rules' => ['nullable', 'string', 'max:100'],
        ],
        'about_promise_2_desc' => [
            'default' => 'Complete transparency: riders provide original shop invoices with zero hidden item markups.',
            'rules' => ['nullable', 'string', 'max:300'],
        ],
        'about_promise_3_title' => [
            'default' => 'City-Wide Coverage',
            'rules' => ['nullable', 'string', 'max:100'],
        ],
        'about_promise_3_desc' => [
            'default' => 'Active across Latifabad, Qasimabad, Saddar, Auto Bhan, Thandi Sarak, and surrounding areas.',
            'rules' => ['nullable', 'string', 'max:300'],
        ],
        'about_promise_4_title' => [
            'default' => 'Cash on Delivery',
            'rules' => ['nullable', 'string', 'max:100'],
        ],
        'about_promise_4_desc' => [
            'default' => 'Pay safely upon handover once you have inspected your items.',
            'rules' => ['nullable', 'string', 'max:300'],
        ],

        // Services & Pricing Notice
        'pricing_explanation' => [
            'default' => 'Delivery charges depend on the pickup location and drop-off distance within Hyderabad. Our dispatch desk confirms the exact fair delivery charge with you before our rider begins the trip. You pay the store\'s exact receipt amount plus the agreed delivery charge upon arrival.',
            'rules' => ['nullable', 'string', 'max:500'],
        ],

        // Footer & SEO
        'price_range' => [
            'default' => null,
            'rules' => ['nullable', 'string', 'max:50'],
        ],
        'publish_business_details' => [
            'default' => '0',
            'rules' => ['nullable', 'in:0,1'],
        ],
        'meta_title' => [
            'default' => 'HDS Hyderabad — Home Delivery Services Hyderabad',
            'rules' => ['nullable', 'string', 'max:60'],
        ],
        'meta_description' => [
            'default' => 'Doorstep delivery service in Hyderabad for items from local shops, marts, and bakeries.',
            'rules' => ['nullable', 'string', 'max:160'],
        ],
        'footer_about' => [
            'default' => 'Hyderabad\'s trusted local delivery service. Ask for anything from any shop, mart, bakery, or pharmacy, or dispatch urgent parcels across town. Our riders deliver straight to your door.',
            'rules' => ['nullable', 'string', 'max:500'],
        ],
        'footer_copyright' => [
            'default' => '© {year} {site_name}. All rights reserved.',
            'rules' => ['nullable', 'string', 'max:200'],
        ],
        'footer_tagline' => [
            'default' => 'Fast, local, doorstep convenience across Hyderabad, Sindh.',
            'rules' => ['nullable', 'string', 'max:200'],
        ],
    ],
];
