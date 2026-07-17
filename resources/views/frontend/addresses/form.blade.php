<div class="row">

    <div class="col-md-6 mb-3">

        <label class="form-label">Full Name</label>

        <input type="text" name="full_name" class="form-control"
            value="{{ old('full_name', $address->full_name ?? auth()->user()->name) }}" required>

    </div>

    <div class="col-md-6 mb-3">

        <label class="form-label">Phone</label>

        <input type="text" name="phone" class="form-control" value="{{ old('phone', $address->phone ?? '') }}" required>

    </div>

</div>

<div class="row">

    <div class="col-md-6 mb-3">

        <label class="form-label">Country</label>

        <input type="text" name="country" class="form-control"
            value="{{ old('country', $address->country ?? 'Pakistan') }}" required>

    </div>

    <div class="col-md-6 mb-3">

        <label class="form-label">City</label>

        <input type="text" name="city" class="form-control" value="{{ old('city', $address->city ?? '') }}" required>

    </div>

</div>

<div class="row">

    <div class="col-md-6 mb-3">

        <label class="form-label">Postal Code</label>

        <input type="text" name="postal_code" class="form-control"
            value="{{ old('postal_code', $address->postal_code ?? '') }}">

    </div>

</div>

<div class="mb-3">

    <label class="form-label">Full Address</label>

    <textarea name="address" rows="4" class="form-control"
        required>{{ old('address', $address->address ?? '') }}</textarea>

</div>

<div class="form-check mb-4">

    <input class="form-check-input" type="checkbox" name="is_default" value="1" id="defaultAddress" {{ old('is_default',
        $address->is_default ?? false) ? 'checked' : '' }}>

    <label class="form-check-label" for="defaultAddress">

        Make this my default address

    </label>

</div>

<button class="btn btn-success">

    <i class="fa fa-save me-2"></i>

    Save Address

</button>

<a href="{{ route('addresses.index') }}" class="btn btn-secondary">

    Cancel

</a>