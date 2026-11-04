<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Note: All seeded testimonials have names prefixed with "Sample:"
     * so they are clearly identifiable as placeholders until real client reviews are added.
     */
    public function run(): void
    {
        $testimonials = [
            [
                'name' => 'Sample: Ali Raza (Latifabad Unit 7)',
                'message' => 'I needed emergency medicines at 10 pm and the pharmacy was 6 km away. HDS Hyderabad picked them up and arrived within 30 minutes. Exceptional service for families!',
                'is_active' => true,
            ],
            [
                'name' => 'Sample: Dr. Sara Memon (Qasimabad)',
                'message' => 'Got Bombay Bakery coffee cake delivered fresh for my guest without stepping out of the house in the evening traffic. Truly the most dependable delivery in Hyderabad.',
                'is_active' => true,
            ],
            [
                'name' => 'Sample: Farhan Qureshi (Auto Bhan Road)',
                'message' => 'We use HDS Hyderabad for our boutique customer deliveries every weekend. Fast pickups, polite riders, and reasonable delivery charges. Highly recommended for local businesses.',
                'is_active' => true,
            ],
            [
                'name' => 'Sample: Zubaida Tariq (Citizen Colony)',
                'message' => 'Ordered my complete weekly grocery list from Imtiaz Super Market through WhatsApp. The rider verified each brand before billing and handed me the original shop receipt.',
                'is_active' => true,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::updateOrCreate(
                ['name' => $testimonial['name']],
                $testimonial
            );
        }
    }
}
