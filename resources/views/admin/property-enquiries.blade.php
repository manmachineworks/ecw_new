@extends('layouts.admin-panel')
@section('admin_panel_content')
<div class="container py-4"><h1>Property enquiries</h1><p>Submitted for review, not approved properties.</p>
@forelse($enquiries as $enquiry)
<article class="card p-4 mb-3"><h2 class="h4">#{{ $enquiry->id }} — {{ $enquiry->name }} {{ $enquiry->last_name }}</h2><dl class="row">
@foreach(['phone','email','city_state','pin_code','address','landmark','property_type','area','frontage','authority','rent','message'] as $field)<dt class="col-md-3">{{ ucwords(str_replace('_',' ',$field)) }}</dt><dd class="col-md-9" style="overflow-wrap:anywhere;white-space:pre-wrap">{{ $enquiry->$field ?? 'Not supplied' }}</dd>@endforeach
<dt class="col-md-3">Car wash use</dt><dd class="col-md-9">{{ $enquiry->can_use_for_car_wash ? 'Yes' : 'No' }}</dd><dt class="col-md-3">Contact consent</dt><dd class="col-md-9">{{ $enquiry->contact_consent ? 'Accepted' : 'Not accepted' }} — submitted {{ $enquiry->created_at }}</dd></dl></article>
@empty<p>No property enquiries yet.</p>@endforelse
{{ $enquiries->links() }}</div>
@endsection
