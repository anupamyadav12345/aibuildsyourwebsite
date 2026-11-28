@extends('layout.app')

@section('title','AI builds your website')

@section('content')

<h1>Review Your Business Information</h1>

<p>Check the information you submitted.</p>

<h3>Business Name</h3>
<p>{{ $business['business_name'] ?? 'Not provided' }}</p>

<h3>Category</h3>
<p>{{ $business['category'] ?? 'Not provided' }}</p>

<h3>City</h3>
<p>{{ $business['city'] ?? 'Not provided' }}</p>

<h3>Description</h3>
<p>{{ $business['description'] ?? 'Not provided' }}</p>

<h3>Contact Number</h3>
<p>{{ $business['phone'] ?? 'Not provided' }}</p>

<h3>Email</h3>
<p>{{ $business['contact_email'] ?? 'Not provided' }}</p>

<p>
    <strong>Price List:</strong>
    {{ isset($filePaths['price_list']) ? 'Uploaded successfully' : 'Not provided' }}
</p>

@endsection