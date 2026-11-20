@extends('layouts.master')

@section('content')
<div>
	<p>Selamat datang!</p>
    <p>Perkenalkan saya {{ $nama }} dengan NIM {{ $nim }}.</p>
    <p>Kelas {{ $kelas }}</p>
</div>

@endsection
