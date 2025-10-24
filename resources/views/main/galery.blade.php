@extends('layout')
@section('content')
    <img
        src="{{URL::asset('/images/'.$image)}}"
        class="img-fluid rounded-top"
        alt=""
    />
    
@endsection