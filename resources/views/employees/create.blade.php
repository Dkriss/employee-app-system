@extends('layouts.app')

@section('title', 'Tambah Karyawan')

@section('content')

<h2>Tambah Karyawan</h2>

<form action="{{ route('employees.store') }}" method="POST">
    @csrf

    <p>
        Nama:<br>
        <input type="text" name="name">
    </p>

    <p>
        Tanggal Lahir:<br>
        <input type="date" name="birth_date">
    </p>

    <p>
        Jabatan:<br>
        <select name="position_id">
            @foreach($positions as $position)
                <option value="{{ $position->id }}">
                    {{ $position->position_name }}
                </option>
            @endforeach
        </select>
    </p>

    <p>
        Kota:<br>
        <select name="city_id">
            @foreach($cities as $city)
                <option value="{{ $city->id }}">
                    {{ $city->city_name }}
                </option>
            @endforeach
        </select>
    </p>

    <button type="submit" class="btn">Simpan</button>
</form>

@endsection
