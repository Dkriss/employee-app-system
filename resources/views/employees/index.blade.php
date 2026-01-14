@extends('layouts.app')

@section('title', 'Data Karyawan')

@section('content')

<h2 class="page-title">Data Karyawan</h2>

<a href="{{ route('employees.create') }}" class="btn">Tambah Karyawan</a>

<br><br>

<div class="table-wrapper">
    <table>
        <tr>
            <th>Nama</th>
            <th>Tanggal Lahir</th>
            <th>Jabatan</th>
            <th>Kota</th>
            <th>Aksi</th>
        </tr>

        @foreach($employees as $employee)
        <tr>
            <td>{{ $employee->name }}</td>
            <td>{{ $employee->birth_date }}</td>
            <td>{{ $employee->position->position_name }}</td>
            <td>{{ $employee->city->city_name }}</td>
            <td>
                <a href="{{ route('employees.edit', $employee->id) }}" class="btn">
                    Edit
                </a>
            </td>
        </tr>
        @endforeach
    </table>
</div>

@endsection
