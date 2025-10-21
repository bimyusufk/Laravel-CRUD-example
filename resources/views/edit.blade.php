@extends('layouts.app')

@section('content')
    <h1>Edit Customer</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ url('/update/' . $customer->id) }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="first_name">Nama Depan</label>
            <input type="text" name="first_name" id="first_name" value="{{ old('first_name', $customer->first_name) }}" required>
        </div>
        <div class="form-group">
            <label for="last_name">Nama Belakang</label>
            <input type="text" name="last_name" id="last_name" value="{{ old('last_name', $customer->last_name) }}">
        </div>
        <button type="submit" class="btn">Update</button>
        <a href="{{ route('customer.index') }}" style="margin-left: 10px;">Batal</a>
    </form>
@endsection
