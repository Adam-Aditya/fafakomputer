@extends('errors.layout')

@php
    // Hanya pesan yang sengaja ditulis untuk pengguna (abort(403, '...')) yang ditampilkan.
    $message = $exception->getMessage();
    if (in_array($message, ['', 'Forbidden', 'This action is unauthorized.'], true)) {
        $message = 'Anda tidak memiliki izin untuk membuka halaman ini.';
    }
@endphp

@section('code', '403')
@section('title', 'Akses Ditolak')
@section('message', $message)
