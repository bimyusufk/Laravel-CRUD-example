@extends('layouts.app')

@section('content')
    <h1>Daftar Customer</h1>
    <a href="{{ route('customer.create') }}" class="btn btn-create">Tambah Customer Baru</a>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Depan</th>
                <th>Nama Belakang</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($customers as $customer)
                <tr>
                    <td>{{ $customer->id }}</td>
                    <td>{{ $customer->first_name }}</td>
                    <td>{{ $customer->last_name }}</td>
                    <td>
                        <a href="{{ url('/edit/' . $customer->id) }}" class="btn btn-edit">Edit</a>
                        <form action="{{ url('/delete/' . $customer->id) }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-delete" onclick="return confirm('Yakin ingin menghapus data ini?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Tidak ada data customer.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
