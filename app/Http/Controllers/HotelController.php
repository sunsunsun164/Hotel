<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use Illuminate\Http\Request;

class HotelController extends Controller
{ 
    
    public function index(Request $request)
    {
        $hotels = Hotel::query()
            ->when($request->filled('city'), fn($q) => $q->where('city', 'like', '%' . $request->city . '%'))
            ->when($request->filled('stars'), fn($q) => $q->where('stars', $request->stars))
            ->when($request->filled('price_from'), fn($q) => $q->where('price_per_night', '>=', $request->price_from))
            ->when($request->filled('price_to'), fn($q) => $q->where('price_per_night', '<=', $request->price_to))
            ->when($request->get('sort') === 'price_asc', fn($q) => $q->orderBy('price_per_night', 'asc'))
            ->when($request->get('sort') === 'price_desc', fn($q) => $q->orderBy('price_per_night', 'desc'))
            ->when($request->get('sort') === 'stars_desc', fn($q) => $q->orderBy('stars', 'desc'))
            ->when($request->get('sort') === 'name_asc', fn($q) => $q->orderBy('name', 'asc'))
            ->when($request->get('sort', 'id') === 'id', fn($q) => $q->orderBy('id', 'desc'))
            ->paginate(12)
            ->withQueryString();
        
        $cities = Hotel::select('city')->distinct()->pluck('city');
        
        return view('hotels.index', compact('hotels', 'cities'));
    }

    public function show($id)
    {
        $hotel = Hotel::with('rooms', 'reviews.user')->findOrFail($id);
        
        $userReview = null;
        if (auth()->check()) {
            $userReview = \App\Models\Review::where('user_id', auth()->id())
                ->where('hotel_id', $id)
                ->first();
        }
        
        return view('hotels.show', compact('hotel', 'userReview'));
    }
}