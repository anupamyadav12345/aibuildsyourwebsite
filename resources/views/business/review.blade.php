@extends('layout.app')

@section('title','AI builds your website')

@section('content')

<h1>Review Your Business Information</h1>

<p>Check the information you submitted.</p>
{{-- 
<h3>Business Name</h3>
<p>{{ $business['business_name'] ?? 'Not provided' }}</p>

<h3>Category</h3>
<p>{{ $business['category'] ?? 'Not provided' }}</p>

<h3>City</h3>
<p>{{ $business['city'] ?? 'Not provided' }}</p>

<h3>Email</h3>
<p>{{ $business['contact_email'] ?? 'Not provided' }}</p>

<p>
    <strong>Price List: </strong>
    {{ isset($filePaths['price_list']) ? 'Uploaded successfully' : 'Not provided' }}
    <br>
    <strong>Business Document: </strong>
    {{isset($filePaths['business_pdf']) ? 'Uploaded successfully' : 'Not provided'}}
    <br>
    @php
        $photos = isset($filePaths['photos']) ? count($filePaths['photos']) . ' Photos uploaded succesfully' : 'No Photos Uploded';
    @endphp
    <strong>Photos: </strong>
    {{$photos}}
</p> --}}



<h1>Review Your Business Information</h1>

<h2>{{ $business->business_name }}</h2>

<p>City: {{ $business->city }}</p>

<h3>Uploaded Files</h3>

@foreach($business->files as $file)

    <div>
        <p>file name</p>
        <p>{{$file->original_name}}</p>
        <p>{{$file->file_type}}</p>
                @if ($file->expected_text)
                    <p>{{$file->expected_text}}</p>
                    
                @endif
    </div>
    @endforeach
@endsection