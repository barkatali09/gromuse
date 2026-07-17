<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Address;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    /**
     * Display user's addresses.
     */
    public function index()
    {
        $addresses = auth()->user()
            ->addresses()
            ->latest()
            ->get();

        return view(
            'frontend.addresses.index',
            compact('addresses')
        );
    }

    /**
     * Show create form.
     */
    public function create()
    {
        return view('frontend.addresses.create');
    }

    /**
     * Store new address.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'full_name'   => 'required|string|max:255',

            'phone'       => 'required|string|max:20',

            'country'     => 'required|string|max:100',

            'city'        => 'required|string|max:100',

            'postal_code' => 'nullable|string|max:20',

            'address'     => 'required|string',

            'is_default'  => 'nullable|boolean',

        ]);

        // If first address, make it default automatically
        if (auth()->user()->addresses()->count() == 0) {
            $validated['is_default'] = true;
        }

        // If selected as default, remove previous default
        if (!empty($validated['is_default'])) {

            auth()->user()
                ->addresses()
                ->update([
                    'is_default' => false
                ]);
        }

        auth()->user()
            ->addresses()
            ->create($validated);

        return redirect()
            ->route('addresses.index')
            ->with(
                'success',
                'Address added successfully.'
            );
    }

    /**
     * Edit form.
     */
    public function edit(Address $address)
    {
        abort_if(
            $address->user_id != auth()->id(),
            403
        );

        return view(
            'frontend.addresses.edit',
            compact('address')
        );
    }

    /**
     * Update address.
     */
    public function update(Request $request, Address $address)
    {
        abort_if(
            $address->user_id != auth()->id(),
            403
        );

        $validated = $request->validate([

            'full_name'   => 'required|string|max:255',

            'phone'       => 'required|string|max:20',

            'country'     => 'required|string|max:100',

            'city'        => 'required|string|max:100',

            'postal_code' => 'nullable|string|max:20',

            'address'     => 'required|string',

            'is_default'  => 'nullable|boolean',

        ]);

        if (!empty($validated['is_default'])) {

            auth()->user()
                ->addresses()
                ->update([
                    'is_default' => false
                ]);
        }

        $address->update($validated);

        return redirect()
            ->route('addresses.index')
            ->with(
                'success',
                'Address updated successfully.'
            );
    }

    /**
     * Delete address.
     */
    public function destroy(Address $address)
    {
        abort_if(
            $address->user_id != auth()->id(),
            403
        );

        $wasDefault = $address->is_default;

        $address->delete();

        // Assign a new default if needed
        if ($wasDefault) {

            $next = auth()->user()
                ->addresses()
                ->first();

            if ($next) {

                $next->update([
                    'is_default' => true
                ]);
            }
        }

        return back()->with(
            'success',
            'Address deleted successfully.'
        );
    }

    /**
     * Set default address.
     */
    public function makeDefault(Address $address)
    {
        abort_if(
            $address->user_id != auth()->id(),
            403
        );

        auth()->user()
            ->addresses()
            ->update([
                'is_default' => false
            ]);

        $address->update([
            'is_default' => true
        ]);

        return back()->with(
            'success',
            'Default address updated.'
        );
    }
}
