@extends('layouts.app')
@section('title', 'Edit Merit Record')
@section('content')
<div class="page-header">
    <div class="container">
        <h1>Edit Record</h1>
        <p class="subtitle">Update details for {{ $merit->activity_name }}</p>
    </div>
</div>
<div class="container pb-5" style="max-width:900px">
    @include('merits.form', ['merit' => $merit])
</div>
@endsection