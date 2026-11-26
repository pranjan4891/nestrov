<?php

namespace App\Http\Controllers;
use App\Models\Hero;
use App\Models\AboutUs;
use App\Models\Milestone;
use App\Models\ChooseUsItem;
use App\Models\About;
use App\Models\Leadership;
use App\Models\Partner;
use App\Models\TeamSection;
use App\Models\TeamMember;
use App\Models\Review;
use App\Models\ServiceTitle;
use App\Models\Property;
use App\Models\PropertyType;
use App\Models\Trending;
use App\Models\Enquiry;
use App\Models\Location;
use App\Models\Service;
use App\Models\ContactPage;
use App\Models\AboutPage;
use App\Models\Blog;
use App\Models\BlogBanner;
use App\Models\PropertyBanner;
use App\Models\PropertyFeature;
use App\Models\Culture;
use App\Models\Country;


use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
         $heroes = Hero::where('status', 1)->get();
          $about = AboutUs::first();
          $milestone = Milestone::first();
          $chooseUsItems = ChooseUsItem::all();
          $reviews = Review::latest()->get();
          $propertyTypes = PropertyType::where('status', 1)
    ->with([
        'properties' => function ($q) {
            $q->where('is_active', 1)
              ->with('primaryImage');
        }
    ])
    ->get();



    $trending = Trending::with(['property.location', 'property.features', 'property.images'])->first();
        return view('web.index', compact('heroes','about','milestone','chooseUsItems','reviews','propertyTypes','trending')); 
    }

    public function about()
    {

       $about = About::first();
        $leadership = Leadership::first();
        $partners = Partner::where('is_active', 1)->get();

         $section = \App\Models\TeamSection::first();
        $members = \App\Models\TeamMember::all();
         $about_banner = AboutPage::first();
         $cultures = Culture::latest()->get();
        return view('web.about', compact('about','leadership','partners','section','members','about_banner','cultures')); 
    }

    public function careerpage()
    {
         return view('web.careerpage'); 
    }
     public function contact()
    {
            $contact = ContactPage::first();
         return view('web.contact', compact('contact')); 
    }

    public function bloglist()
    {
            $blogs = Blog::latest()->paginate(9);
            $banner = BlogBanner::first();
         return view('web.bloglist',compact('blogs','banner')); 
    }
     public function blogpage($slug)
    {
        $blog = Blog::where('slug', $slug)->firstOrFail();
       $related_blogs = Blog::where('id', '!=', $blog->id)
                             ->latest()
                             ->take(3)
                             ->get();
         return view('web.blogpage', compact('blog', 'related_blogs')); 
    }


public function service()
    {
        $serviceTitle = ServiceTitle::first();
        $reviews = Review::latest()->get();
        $services = Service::where('status', 1)->latest()->get();
        $service_banner = \App\Models\ServiceBanner::first();
        return view('web.service', compact('serviceTitle','reviews','services','service_banner')); 
    }


// public function property(Request $request)
// {
//     $locations = Location::latest()->get();
//     $propertyTypes = PropertyType::where('status', 1)->get();
//     $countries = Country::where('is_active', 1)->get();

//     // Start the query with relationships
//     $query = Property::with([
//         'images' => function ($q) {
//             $q->where('is_featured', 1);
//         },
//         'type',
//         'location'
//     ]);

//     $query->when($request->country_id, function ($q) use ($request) {
//         return $q->where('country_id', $request->country_id);
//     });

//     $query->when($request->state_id, function ($q) use ($request) {
//         return $q->where('state_id', $request->state_id);
//     });

//     // Filter by Location
//     $query->when($request->location_id, function ($q) use ($request) {
//         return $q->where('location_id', $request->location_id);
//     });

//     // Filter by Property Type
//     $query->when($request->type, function ($q) use ($request) {
//         return $q->where('property_type_id', $request->type);
//     });

//     // Filter by Bedrooms
//     $query->when($request->bedrooms, function ($q) use ($request) {
//         if ($request->bedrooms == '3+') {
//             return $q->where('bedrooms', '>=', 3);
//         }
//         return $q->where('bedrooms', $request->bedrooms);
//     });

//     // Filter by Bathrooms 
//     $query->when($request->bathrooms, function ($q) use ($request) {
//         if ($request->bathrooms == '3+') {
//             return $q->where('bathrooms', '>=', 3);
//         }
//         return $q->where('bathrooms', $request->bathrooms);
//     });
    

//     // Filter by Price Range (for Desktop Dropdown)
//     // $query->when($request->price_range, function ($q) use ($request) {
//     //     $ranges = [
//     //         '0-1' => [0, 1000000],
//     //         '1-2' => [1000001, 2000000],
//     //         '2-5' => [2000001, 5000000],
//     //     ];
//     //     if (isset($ranges[$request->price_range])) {
//     //         return $q->whereBetween('price', $ranges[$request->price_range]);
//     //     }
//     // });

//     $query->when($request->filled('min_price'), function ($q) use ($request) {
//     return $q->where('price', '>=', $request->min_price);
//     })
//     ->when($request->filled('max_price'), function ($q) use ($request) {
//         return $q->where('price', '<=', $request->max_price);
//     });



//     // Filter by Mobile Price Slider
//     $query->when($request->max_price, function ($q) use ($request) {
//         return $q->where('price', '<=', $request->max_price);
//     });

//     // Filter by Mobile Text Search
//    $query->when($request->filled('search'), function ($q) use ($request) {
//     $searchTerm = trim($request->search);
//     return $q->where('title', 'LIKE', '%' . $searchTerm . '%');
// });

//     // Filter by Listing Status for Mobile
//     $query->when($request->purpose, function ($q) use ($request) {
//     return $q->where('listing_status', $request->purpose);           
//     });

//     // 6. AMENITIES FILTER (Fixed & Optimized)
// $query->when($request->filled('amenities'), function ($q) use ($request) {
//     $amenityIds = (array) $request->amenities;

//     // Is loop se confirm hoga ki property mein SAARI selected amenities hain (AND logic)
//     foreach ($amenityIds as $id) {
//         $q->whereHas('features', function ($sq) use ($id) {
//             $sq->where('property_features.id', $id);
//         });
//     }
// });
// // return $query->toSql(); // SQL check karne ke liye
// // dd($request->amenities); // Data check karne ke liye
    

//     // Execute query with pagination and keep query strings in links
//     $properties = $query->latest()->paginate(9)->withQueryString();

//     $property_banner = PropertyBanner::first();
//     $amenities = PropertyFeature::orderBy('name')->get();
//     return view('web.property', compact('properties', 'locations', 'propertyTypes','property_banner','amenities','countries'));
// }


public function property(Request $request)
    {
        $locations = Location::latest()->get();
        $propertyTypes = PropertyType::where('status', 1)->get();
        $countries = Country::where('is_active', 1)
            ->whereIn('name', ['United Arab Emirates', 'India', 'Saudi Arabia'])
            ->get();

        $query = Property::where('is_active', 1)->with([
            'images' => function ($q) {
                $q->where('is_featured', 1);
            },
            'type',
            'location.country',
            'country'
        ]);

        $query->when($request->country_id, function ($q) use ($request) {
            return $q->where('country_id', $request->country_id);
        });

        $query->when($request->state_id, function ($q) use ($request) {
            return $q->where('state_id', $request->state_id);
        });

        $query->when($request->location_id, function ($q) use ($request) {
            return $q->where('location_id', $request->location_id);
        });

        $query->when($request->type, function ($q) use ($request) {
            return $q->where('property_type_id', $request->type);
        });

        $query->when($request->bedrooms, function ($q) use ($request) {
            if ($request->bedrooms == '3+') {
                return $q->where('bedrooms', '>=', 3);
            }
            return $q->where('bedrooms', $request->bedrooms);
        });

        $query->when($request->bathrooms, function ($q) use ($request) {
            if ($request->bathrooms == '3+') {
                return $q->where('bathrooms', '>=', 3);
            }
            return $q->where('bathrooms', $request->bathrooms);
        });
        
        $query->when($request->filled('min_price'), function ($q) use ($request) {
            return $q->where('price', '>=', $request->min_price);
        });

        $query->when($request->filled('max_price'), function ($q) use ($request) {
            // Remove upper limit for max slider values
            if ($request->purpose == 'for-sale' && $request->max_price >= 100000000) {
                return $q; 
            } 
            elseif ($request->purpose == 'for-rent' && $request->max_price >= 50000000) {
                return $q; 
            }
            return $q->where('price', '<=', $request->max_price);
        });

        $query->when($request->filled('search'), function ($q) use ($request) {
            $searchTerm = trim($request->search);
            return $q->where('title', 'LIKE', '%' . $searchTerm . '%');
        });

        $query->when($request->purpose, function ($q) use ($request) {
            return $q->where('listing_status', $request->purpose);           
        });

        $query->when($request->filled('amenities'), function ($q) use ($request) {
            $amenityIds = (array) $request->amenities;
            foreach ($amenityIds as $id) {
                $q->whereHas('features', function ($sq) use ($id) {
                    $sq->where('property_features.id', $id);
                });
            }
        });

        $properties = $query->latest()->paginate(9)->withQueryString();

        $property_banner = PropertyBanner::first();
        $amenities = PropertyFeature::orderBy('name')->get();
        
        return view('web.property', compact('properties', 'locations', 'propertyTypes','property_banner','amenities','countries'));
    }


    public function storeEnquiry(Request $request) {
        $data = $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'email' => 'required|email',
        ]);

        // 1. Save in Database
        $enquiry = Enquiry::create($data);

        // 2. Dispatch Job to Background
        dispatch(new \App\Jobs\SendEnquiryEmails($data));

        return response()->json(['status' => 'success', 'message' => 'Thank you! We will contact you soon.']);
    }


    public function storeContact(Request $request) {
        $request->validate([
            'first_name' => 'required',
            'last_name'  => 'required',
            'email'      => 'required|email',
            'message'    => 'required',
        ]);

        $data = $request->all();
        
        // Database mein save karein
        \App\Models\Contact::create($data);

        // Background Job ko queue mein daalein
        dispatch(new \App\Jobs\SendContactMailJob($data));

        return response()->json(['success' => true, 'message' => 'Message sent successfully!']);
    }

    public function getSuggestions(Request $request)
{
    $search = $request->search;
    if (strlen($search) < 2) {
        return response()->json([]);
    }

    $suggestions = Property::where('title', 'LIKE', '%' . $search . '%')
        ->select('id', 'title') // Sirf zaroori data lein
        ->limit(5)
        ->get();

    return response()->json($suggestions);
}

}
