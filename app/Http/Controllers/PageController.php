<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\View\View;

class PageController extends Controller
{
    /**
     * Display the public home page with all primary sections.
     */
    public function home(): View
    {
        $services = Service::active()->get();
        $testimonials = Testimonial::active()->get();
        $completedDeliveriesCount = Order::where('status', OrderStatus::Delivered)->count();

        return view('pages.home', compact('services', 'testimonials', 'completedDeliveriesCount'));
    }

    /**
     * Display the About page.
     */
    public function about(): View
    {
        return view('pages.about');
    }

    /**
     * Display the Services page.
     */
    public function services(): View
    {
        $services = Service::active()->get();

        return view('pages.services', compact('services'));
    }

    /**
     * Display the Contact and Hours page.
     */
    public function contact(): View
    {
        return view('pages.contact');
    }
}
