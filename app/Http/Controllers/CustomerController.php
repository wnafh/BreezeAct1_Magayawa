<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    public function customerView()
    {
        $user = Auth::user();
        $customer = Customer::where('user_id', $user->id)->first();
        
        if (!$customer) {
            $customer = Customer::create([
                'user_id' => $user->id,
                'first_name' => $user->name,
                'last_name' => '',
                'email' => $user->email,
                'member_since' => now()
            ]);
        }
        
        $stats = [
            'total_bookings' => Booking::where('user_id', $user->id)->count(),
            'completed' => Booking::where('user_id', $user->id)->where('status', 'confirmed')->count(),
            'cancelled' => Booking::where('user_id', $user->id)->where('status', 'cancelled')->count(),
            'upcoming' => Booking::where('user_id', $user->id)
                ->where('status', 'confirmed')
                ->where('check_in_date', '>=', now())
                ->count(),
            'total_spent' => Booking::where('user_id', $user->id)
                ->where('status', 'confirmed')
                ->sum('total_price')
        ];
        
        return view('customerView', compact('customer', 'stats'));
    }
    
    public function update(Request $request)
    {
        $customer = Customer::where('user_id', Auth::id())->first();
        
        if ($customer) {
            $customer->update([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address
            ]);
        } else {
            Customer::create([
                'user_id' => Auth::id(),
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,
                'member_since' => now()
            ]);
        }
        
        return redirect()->route('customerView')->with('success', 'Profile updated successfully!');
    }
}