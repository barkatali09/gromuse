<div class="row">

    <div class="col-md-6 mb-3">
        <label>Coupon Code</label>
        <input type="text" name="code" class="form-control" value="{{ old('code', $coupon->code ?? '') }}">
    </div>

    <div class="col-md-6 mb-3">
        <label>Type</label>
        <select name="type" class="form-select">
            <option value="fixed" @selected(old('type', $coupon->type ?? '')=='fixed')>
                Fixed
            </option>

            <option value="percentage" @selected(old('type', $coupon->type ?? '')=='percentage')>
                Percentage
            </option>
        </select>
    </div>

    <div class="col-md-6 mb-3">
        <label>Value</label>
        <input type="number" step="0.01" name="value" class="form-control"
            value="{{ old('value', $coupon->value ?? '') }}">
    </div>

    <div class="col-md-6 mb-3">
        <label>Minimum Amount</label>
        <input type="number" step="0.01" name="minimum_amount" class="form-control"
            value="{{ old('minimum_amount', $coupon->minimum_amount ?? 0) }}">
    </div>

    <div class="col-md-6 mb-3">
        <label>Maximum Discount</label>
        <input type="number" step="0.01" name="maximum_discount" class="form-control"
            value="{{ old('maximum_discount', $coupon->maximum_discount ?? '') }}">
    </div>

    <div class="col-md-6 mb-3">
        <label>Usage Limit</label>
        <input type="number" name="usage_limit" class="form-control"
            value="{{ old('usage_limit', $coupon->usage_limit ?? '') }}">
    </div>

    <div class="col-md-6 mb-3">
        <label>Start Date</label>
        <input type="date" name="start_date" class="form-control"
            value="{{ old('start_date', isset($coupon) ? $coupon->start_date->format('Y-m-d') : '') }}">
    </div>

    <div class="col-md-6 mb-3">
        <label>End Date</label>
        <input type="date" name="end_date" class="form-control"
            value="{{ old('end_date', isset($coupon) ? $coupon->end_date->format('Y-m-d') : '') }}">
    </div>

    <div class="col-md-6 mb-3">
        <label>Status</label>
        <select name="status" class="form-select">
            <option value="1" @selected(old('status', $coupon->status ?? 1))>
                Active
            </option>

            <option value="0" @selected(!old('status', $coupon->status ?? 1))>
                Inactive
            </option>
        </select>
    </div>

</div>