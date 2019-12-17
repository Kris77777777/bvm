@extends('mail.layout')

@section('content')

    <h2>Verify Code</h2>

    <p>Dear {{ $name }}, </p>
    <p>Here verify Code: {{ $code }}</p>
    <br/>
    <p>Best Regards,</p>

@endsection