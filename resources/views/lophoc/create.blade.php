@extends('layouts.app')

@section('content')

<h2>Thêm lớp</h2>

<form method="POST" action="/lophoc">
    @csrf

    <input type="text" name="ten_lop" placeholder="Tên lớp"><br><br>
    <input type="text" name="ma_lop" placeholder="Mã lớp"><br><br>
    <input type="text" name="giao_vien" placeholder="Giáo viên"><br><br>

    <button type="submit">Lưu</button>
</form>

@endsection