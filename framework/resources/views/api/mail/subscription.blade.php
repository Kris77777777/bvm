@extends('mail.layout')

@section('content')

    <h2>Email Subscription</h2>

    <p>Dear {{ $name }}, </p>
    <p>Thanks for your email subscription!</p>
    <br/>
    <p>Best Regards,</p>

@endsection