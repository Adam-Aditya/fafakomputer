@extends('errors.layout')

@section('code', (string) $exception->getStatusCode())
@section('title', 'Permintaan Tidak Dapat Diproses')
@section('message', 'Permintaan Anda tidak dapat diproses.')
