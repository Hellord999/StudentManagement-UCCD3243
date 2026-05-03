@extends('layouts.app')
@section('title', 'Add Merit Record')
@section('content')
<div class="page-header">
    <div class="container">
        <h1>Add Merit Record</h1>
        <p class="subtitle">Enter activity details and manual merit points</p>
    </div>
</div>
<div class="container pb-5" style="max-width:900px">
    @include('merits.form')
</div>
@endsection