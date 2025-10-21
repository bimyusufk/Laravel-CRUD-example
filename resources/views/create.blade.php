@extends('layouts.app')

@section('content')
    <h1>Tambah Customer Baru</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('customer.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="first_name">Nama Depan</label>
            <input type="text" name="first_name" id="first_name" value="{{ old('first_name') }}" required>
        </div>
        <div class="form-group">
            <label for="last_name">Nama Belakang</label>
            <input type="text" name="last_name" id="last_name" value="{{ old('last_name') }}">
        </div>
        <button type="submit" class="btn">Simpan</button>
        <a href="{{ route('customer.index') }}" style="margin-left: 10px;">Batal</a>
    </form>
@endsection
