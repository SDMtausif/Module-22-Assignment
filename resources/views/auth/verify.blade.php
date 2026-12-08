@extends('layouts.app')

@section('title', 'Verify OTP')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-5">
            <h1 class="h3">Verify OTP</h1>
            <form method="POST" action="{{ route('otp.verify') }}" class="card card-body">
                @csrf
                <label for="code" class="form-label">6-digit OTP sent to {{ $email }}</label>
                <input type="text" id="code" name="code" inputmode="numeric" maxlength="6" class="form-control mb-3" required autofocus>
                <button class="btn btn-primary">Verify & Login</button>
            </form>
            <a href="{{ route('login') }}" class="d-block text-center mt-3">Use another email or resend</a>
        </div>
    </div>
@endsection
