<?php

namespace App\Http\Controllers;

use App\Models\BusinessSetting;
use App\Models\Category;
use App\Models\Gallery;
use App\Models\Product;
use App\Models\Snack;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::with('category')
            ->where('is_active', true)
            ->where('is_available', true)
            ->latest()
            ->take(4)
            ->get();

        $featuredSnacks = Snack::with('category')
            ->where('is_active', true)
            ->where('is_available', true)
            ->latest()
            ->take(4)
            ->get();

        $categoriesHandmade = Category::where('type', 'handmade')->withCount('products')->get();
        $categoriesSnack = Category::where('type', 'snack')->withCount('snacks')->get();

        $testimonials = Testimonial::where('is_approved', true)
            ->where('is_featured', true)
            ->latest()
            ->take(3)
            ->get();

        $galleries = Gallery::where('is_active', true)->latest()->take(6)->get();

        $businessPhone = BusinessSetting::get('business_phone', '085866824857');
        $businessAddress = BusinessSetting::get('business_address', 'Jl. Lamper Mijen No.334a, Lamper Tengah, Kec. Semarang Sel., Kota Semarang, Jawa Tengah 50248');
        $businessName = BusinessSetting::get('business_name', 'SY Handmade');

        return view('frontend.home', compact(
            'featuredProducts',
            'featuredSnacks',
            'categoriesHandmade',
            'categoriesSnack',
            'testimonials',
            'galleries',
            'businessPhone',
            'businessAddress',
            'businessName'
        ));
    }

    public function about()
    {
        $businessName = BusinessSetting::get('business_name', 'SY Handmade & Snack Catering');
        $businessOwner = BusinessSetting::get('business_owner', 'Bu Endang');
        $businessAddress = BusinessSetting::get('business_address', 'Jl. Lamper Mijen No.334a, Lamper Tengah, Kec. Semarang Sel., Kota Semarang, Jawa Tengah 50248');
        $businessPhone = BusinessSetting::get('business_phone', '085866824857');

        return view('frontend.about', compact('businessName', 'businessOwner', 'businessAddress', 'businessPhone'));
    }

    public function gallery(Request $request)
    {
        $type = $request->query('type');
        $query = Gallery::where('is_active', true);
        if ($type && in_array($type, ['handmade', 'snack', 'event'], true)) {
            $query->where('category_type', $type);
        }
        $galleries = $query->latest()->paginate(12);

        return view('frontend.gallery', compact('galleries', 'type'));
    }

    public function testimonials()
    {
        $testimonials = Testimonial::where('is_approved', true)->latest()->paginate(9);
        return view('frontend.testimonials', compact('testimonials'));
    }

    public function contact()
    {
        $businessName = BusinessSetting::get('business_name', 'SY Handmade & Snack Catering');
        $businessOwner = BusinessSetting::get('business_owner', 'Bu Endang');
        $businessAddress = BusinessSetting::get('business_address', 'Jl. Lamper Mijen No.334a, Lamper Tengah, Kec. Semarang Sel., Kota Semarang, Jawa Tengah 50248');
        $businessPhone = BusinessSetting::get('business_phone', '085866824857');
        $businessEmail = BusinessSetting::get('business_email', 'halo@syhandmade.com');
        $pickupInstructions = BusinessSetting::get('pickup_instructions', 'Pengambilan langsung di rumah produksi Bu Endang, Jl. Lamper Mijen No.334a, Semarang.');

        return view('frontend.contact', compact(
            'businessName',
            'businessOwner',
            'businessAddress',
            'businessPhone',
            'businessEmail',
            'pickupInstructions'
        ));
    }
}

