@extends('layouts.app')

@section('content')
    <h2>Dashboard</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    
    <p>Halo, <strong>{{ Auth::user()->email }}</strong>! Anda berhasil login.</p>

    <form action="{{ route('auth.logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-delete">Logout</button>
    </form>
@endsection
