@extends('errors.layout')

@section('code', (string) $exception->getStatusCode())
@section('title', 'Terjadi Gangguan')
@section('message', 'Maaf, terjadi kesalahan pada server kami. Silakan coba lagi nanti.')
