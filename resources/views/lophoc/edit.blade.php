@extends('layouts.app')

@section('content')

<h2>Sửa lớp</h2>

<form method="POST" action="/lophoc/{{ $lop->id }}">
    @csrf
    @method('PUT')

    <input type="text" name="ten_lop" value="{{ $lop->ten_lop }}"><br><br>
    <input type="text" name="ma_lop" value="{{ $lop->ma_lop }}"><br><br>
    <input type="text" name="giao_vien" value="{{ $lop->giao_vien }}"><br><br>

    <button type="submit">Cập nhật</button>
</form>

@endsection