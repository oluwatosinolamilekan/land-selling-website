@csrf
<div class="row g-3">
    <div class="col-md-6"><label class="form-label">Title</label><input name="title" class="form-control" required value="{{ old('title', $land->title ?? '') }}"></div>
    <div class="col-md-3"><label class="form-label">Price Total</label><input name="price_total" type="number" step="0.01" class="form-control" required value="{{ old('price_total', $land->price_total ?? '') }}"></div>
    <div class="col-md-3"><label class="form-label">Price Per Unit</label><input name="price_per_unit" type="number" step="0.01" class="form-control" value="{{ old('price_per_unit', $land->price_per_unit ?? '') }}"></div>
    <div class="col-md-3"><label class="form-label">Price Type</label><select name="price_type" class="form-select"><option value="fixed" @selected(old('price_type', $land->price_type ?? 'fixed')==='fixed')>Fixed</option><option value="negotiable" @selected(old('price_type', $land->price_type ?? '')==='negotiable')>Negotiable</option></select></div>
    <div class="col-md-3"><label class="form-label">Land Size</label><input name="land_size" class="form-control" required value="{{ old('land_size', $land->land_size ?? '') }}"></div>
    <div class="col-md-3"><label class="form-label">Status</label><select name="status" class="form-select"><option value="available" @selected(old('status', $land->status ?? 'available')==='available')>Available</option><option value="sold" @selected(old('status', $land->status ?? '')==='sold')>Sold</option></select></div>
    <div class="col-md-3"><label class="form-label">State</label><select name="state_id" id="adminStateSelect" class="form-select" required><option value="">Select state</option>@foreach($states as $state)<option value="{{ $state->id }}" @selected((string)old('state_id', $land->state_id ?? '')===(string)$state->id)>{{ $state->name }}</option>@endforeach</select></div>
    <div class="col-md-3"><label class="form-label">District</label><select name="district_id" id="adminDistrictSelect" class="form-select" required><option value="">Select district</option>@foreach($districts ?? [] as $district)<option value="{{ $district->id }}" @selected((string)old('district_id', $land->district_id ?? '')===(string)$district->id)>{{ $district->name }}</option>@endforeach</select></div>
    <div class="col-md-6"><label class="form-label">Area / Address</label><input name="area_address" class="form-control" required value="{{ old('area_address', $land->area_address ?? '') }}"></div>
    <div class="col-md-6"><label class="form-label">Google Map Link</label><input name="map_link" class="form-control" value="{{ old('map_link', $land->map_link ?? '') }}"></div>
    <div class="col-md-3"><label class="form-label">Latitude</label><input name="latitude" type="number" step="0.0000001" class="form-control" value="{{ old('latitude', $land->latitude ?? '') }}"></div>
    <div class="col-md-3"><label class="form-label">Longitude</label><input name="longitude" type="number" step="0.0000001" class="form-control" value="{{ old('longitude', $land->longitude ?? '') }}"></div>
    <div class="col-12"><label class="form-label">Description</label><textarea name="description" rows="4" class="form-control" required>{{ old('description', $land->description ?? '') }}</textarea></div>
    <div class="col-12"><label class="form-label">Images</label><input name="images[]" type="file" multiple class="form-control"></div>
</div>
<button class="btn btn-primary mt-3">Save</button>
