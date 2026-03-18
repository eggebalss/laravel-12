@extends('layouts.app')

@section('title', 'Prodi Sistem informasi - UNJA')
@section('content')
    <p>
        Ini bagian body, nama : {{ $data['name'] }}, email : {{ $data['email'] }}
    </p>
@endsection