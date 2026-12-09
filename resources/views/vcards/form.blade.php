@extends('/layout/master')
@section('content')
@php($editing = $contact->exists)
<div class="page-wrapper"><div class="page-content"><div class="d-flex justify-content-between mb-3"><h4>{{ $editing ? 'Edit vCard' : 'Create New vCard' }}</h4><a class="btn btn-light" href="{{ route('vcards.index') }}">Cancel</a></div>
<form class="card" method="POST" enctype="multipart/form-data" action="{{ $editing ? route('vcards.update',$contact->id) : route('vcards.store') }}">@csrf @if($editing) @method('PUT') @endif <div class="card-body"><div class="row g-3">
@php($groups = ['Personal Information'=>['first_name'=>'Full Name','designation'=>'Job Title / Designation'], 'Company Information'=>['company_name'=>'Company Name','company_website'=>'Company Website'], 'Contact Information'=>['mobile_numbers'=>'Mobile Number','emails'=>'Email'], 'Address Information'=>['address_line_1'=>'Address'], 'Additional Information'=>['linkedin_url'=>'LinkedIn Profile URL','facebook_url'=>'Facebook URL','instagram_url'=>'Instagram URL','notes'=>'Notes / Description']])
@php($requiredFields = ['first_name'])
@foreach($groups as $heading => $fields)
<div class="col-12"><h6 class="text-uppercase text-primary mt-2">{{ $heading }}</h6></div>
@foreach($fields as $field => $label)
<div class="col-md-6"><label class="form-label" for="{{ $field }}">{{ $label }} @if(in_array($field, $requiredFields))<span class="text-danger">*</span>@endif</label>
@if(in_array($field, ['profile_photo', 'company_logo']))
<input class="form-control {{ $errors->has($field) ? 'is-invalid' : '' }}" type="file" name="{{ $field }}" id="{{ $field }}" accept="image/png,image/jpeg,image/webp">
@elseif(in_array($field, ['mobile_numbers', 'emails']))
@php($legacy = $field === 'mobile_numbers' ? [$contact->mobile_number, $contact->alternate_mobile] : [$contact->primary_email, $contact->secondary_email, $contact->additional_email])
@php($values = array_values(array_filter((array) old($field, is_array($contact->$field) ? $contact->$field : $legacy), 'filled')) ?: [''])
<div class="multi-input" data-name="{{ $field }}[]" data-type="{{ $field === 'emails' ? 'email' : 'tel' }}">
@foreach($values as $i => $value)
<div class="input-group mb-2"><input class="form-control {{ $errors->has($field.'.'.$i) ? 'is-invalid' : '' }}" type="{{ $field === 'emails' ? 'email' : 'tel' }}" name="{{ $field }}[]" @if($i === 0) id="{{ $field }}" @endif value="{{ $value }}"><button class="btn btn-outline-danger remove-input" type="button">&times;</button>@error($field.'.'.$i)<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
@endforeach
</div>
<button class="btn btn-sm btn-outline-primary add-input" type="button">+ Add More</button>
@elseif($field === 'notes')
<textarea class="form-control {{ $errors->has($field) ? 'is-invalid' : '' }}" name="{{ $field }}" id="{{ $field }}" rows="3">{{ old($field, $contact->$field) }}</textarea>
@else
@php($type = str_contains($field,'email') ? 'email' : (str_contains($field,'url') || $field === 'company_website' ? 'url' : (str_contains($field,'telephone') || str_contains($field,'mobile') || $field === 'fax_number' || $field === 'whatsapp_number' ? 'tel' : 'text')))
<input class="form-control {{ $errors->has($field) ? 'is-invalid' : '' }}" type="{{ $type }}" name="{{ $field }}" id="{{ $field }}" value="{{ old($field, $contact->$field) }}" @if($field === 'company_website') placeholder="https://www.example.com" @endif>
@endif
@error($field)
<div class="invalid-feedback">{{ $message }}</div>
@enderror
</div>
@endforeach
@endforeach
<div class="col-md-6"><label class="form-label">Status</label><div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="status" value="1" {{ old('status',$contact->exists ? $contact->status : true) ? 'checked':'' }}><label class="form-check-label">Active</label></div></div>
</div></div><div class="card-footer d-flex gap-2"><button class="btn btn-primary" type="submit">Save</button><button class="btn btn-success" type="submit" name="generate_qr" value="1">Save & Generate QR</button><button class="btn btn-light" type="reset">Reset</button></div></form></div></div>
@endsection
@push('scripts')
<script>
document.addEventListener('click', function (e) {
    if (e.target.closest('.add-input')) {
        var list = e.target.closest('.add-input').previousElementSibling;
        var row = document.createElement('div');
        row.className = 'input-group mb-2';
        row.innerHTML = '<input class="form-control" type="' + list.dataset.type + '" name="' + list.dataset.name + '"><button class="btn btn-outline-danger remove-input" type="button">&times;</button>';
        list.appendChild(row);
        row.querySelector('input').focus();
    } else if (e.target.closest('.remove-input')) {
        var group = e.target.closest('.input-group'), container = group.parentElement;
        if (container.children.length > 1) group.remove(); else group.querySelector('input').value = '';
    }
});
</script>
@endpush
