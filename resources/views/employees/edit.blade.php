@extends('layouts.app')

@section('title', 'Edit Karyawan')

@section('content')

<h2>Edit Karyawan</h2>

<form action="{{ route('employees.update', $employee->id) }}" method="POST">
    @csrf
    @method('PUT')

    <p>
        Nama:<br>
        <input type="text" name="name" value="{{ $employee->name }}">
    </p>

    <p>
        Tanggal Lahir:<br>
        <input type="date" name="birth_date" value="{{ $employee->birth_date }}">
    </p>

    <p>
        Jabatan:<br>
        <select name="position_id">
            @foreach($positions as $position)
                <option value="{{ $position->id }}"
                    {{ $employee->position_id == $position->id ? 'selected' : '' }}>
                    {{ $position->position_name }}
                </option>
            @endforeach
        </select>
    </p>

    <p>
        Kota:<br>
        <select name="city_id">
            @foreach($cities as $city)
                <option value="{{ $city->id }}"
                    {{ $employee->city_id == $city->id ? 'selected' : '' }}>
                    {{ $city->city_name }}
                </option>
            @endforeach
        </select>
    </p>

    <button type="submit" class="btn">Update</button>
</form>

@endsection
