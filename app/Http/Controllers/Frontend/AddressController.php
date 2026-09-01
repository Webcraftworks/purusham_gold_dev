<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Address;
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

        return view(
            'frontend.account.addresses',
            compact('addresses')
        );
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
            ],

            'mobile' => [
                'required',
                'string',
                'max:20',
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
                'max:10',
            ],
        ]);

        $user = Auth::user();

        $hasAddress = $user->addresses()->exists();

        $address = $user->addresses()->create([
            ...$validated,
            'country' => 'India',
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