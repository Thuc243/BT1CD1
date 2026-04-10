@extends('layouts.app')

@section('content')

<h2>Danh sách lớp học</h2>

<a href="/lophoc/create">+ Thêm lớp</a>

<table border="1">
<tr>
    <th>ID</th>
    <th>Tên lớp</th>
    <th>Mã lớp</th>
    <th>Giáo viên</th>
    <th>Hành động</th>
</tr>

@foreach($lopHocs as $lop)
<tr>
    <td>{{ $lop->id }}</td>
    <td>{{ $lop->ten_lop }}</td>
    <td>{{ $lop->ma_lop }}</td>
    <td>{{ $lop->giao_vien }}</td>
    <td>
        <a href="/lophoc/{{ $lop->id }}/edit">Sửa</a>

        <form action="/lophoc/{{ $lop->id }}" method="POST" style="display:inline">
            @csrf
            @method('DELETE')
            <button onclick="return confirm('Xóa?')">Xóa</button>
        </form>
    </td>
</tr>
@endforeach

</table>

{{ $lopHocs->links() }}

@endsection