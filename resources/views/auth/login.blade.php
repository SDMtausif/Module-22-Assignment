@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-5">
            <h1 class="h3">Login</h1>
            <form method="POST" action="{{ route('otp.send') }}" class="card card-body">
                @csrf
                <label for="email" class="form-label">Email address</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control mb-3" required autofocus>
                <button class="btn btn-primary">Send OTP</button>
            </form>
        </div>
    </div>
@endsection
