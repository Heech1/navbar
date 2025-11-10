@extends('layouts.main')

@section('content')
<div class="container mt-4">
    <h2 class="text-center mb-4">Data Pengunjung</h2>

    <table class="table table-striped table-hover shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Pesan</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>Putra Adiansyah</td>
                <td>putra@example.com</td>
                <td>Halo! Saya suka tampilan website ini.</td>
            </tr>
            <tr>
                <td>2</td>
                <td>Fathan</td>
                <td>fathan@example.com</td>
                <td>Belajar Laravel itu seru banget!</td>
            </tr>
        </tbody>
    </table>
</div>
@endsection
