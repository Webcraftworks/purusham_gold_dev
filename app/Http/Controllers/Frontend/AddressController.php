<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\City;
use App\Models\Country;
use App\Models\State;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AddressController extends Controller
{
    public function index()
    {
        $addresses = Auth::user()
            ->addresses()
            ->latest()
            ->get();

        $countries = Country::query()
            ->where('status', true)
            ->orderBy('name')
            ->get(['id', 'name', 'iso', 'phonecode']);

        $states = State::query()
            ->where('status', true)
            ->orderBy('state_name')
            ->get(['id', 'state_name']);

        $cities = City::query()
            ->where('status', true)
            ->orderBy('city_name')
            ->get(['id', 'state_id', 'city_name']);

        return view('frontend.account.addresses', compact(
            'addresses',
            'countries',
            'states',
            'cities'
        ));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
            ],

            'country_code' => [
                'required',
                'string',
                'regex:/^\+\d{1,4}$/',
            ],

            'country' => [
                'required',
                'string',
                'max:255',
            ],

            'mobile' => [
                'required',
                'string',
                'regex:/^[0-9]{7,15}$/',
            ],

            'address' => [
                'required',
                'string',
                'max:500',
            ],

            'landmark' => [
                'nullable',
                'string',
                'max:150',
            ],

            'city' => [
                'required',
                'string',
                'max:100',
            ],

            'state' => [
                'required',
                'string',
                'max:100',
            ],

            'pincode' => [
                'required',
                'string',
                'regex:/^[1-9][0-9]{5}$/',
            ],
        ]);

        $user = Auth::user();

        $cleanMobile = preg_replace('/\D+/', '', $validated['mobile']);
        $normalizedMobile = trim($validated['country_code']) . $cleanMobile;

        $hasAddress = $user->addresses()->exists();

        $address = $user->addresses()->create([
            'name' => $validated['name'],
            'mobile' => $normalizedMobile,
            'address' => $validated['address'],
            'landmark' => $validated['landmark'] ?? null,
            'city' => $validated['city'],
            'state' => $validated['state'],
            'pincode' => $validated['pincode'],
            'country' => $validated['country'],
            'is_default' => !$hasAddress,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Address added successfully.',
            'address' => $address,
        ]);
    }

    public function destroy(Address $address): JsonResponse
    {
        abort_unless(
            $address->user_id === Auth::id(),
            403
        );

        $address->delete();

        return response()->json([
            'success' => true,
            'message' => 'Address removed successfully.',
        ]);
    }

    public function setDefault(Address $address): JsonResponse
    {
        abort_unless(
            $address->user_id === Auth::id(),
            403
        );

        $user = Auth::user();

        $user->addresses()->update([
            'is_default' => false,
        ]);

        $address->update([
            'is_default' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Default address updated.',
        ]);
    }
}
