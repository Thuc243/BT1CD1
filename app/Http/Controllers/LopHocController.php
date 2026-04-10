<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LopHoc;

class LopHocController extends Controller
{
    // Danh sách + phân trang
    public function index()
    {
        $lopHocs = LopHoc::paginate(5);
        return view('lophoc.index', compact('lopHocs'));
    }

    // Form thêm
    public function create()
    {
        return view('lophoc.create');
    }

    // Lưu
    public function store(Request $request)
    {
        $request->validate([
            'ten_lop' => 'required',
            'ma_lop' => 'required|unique:lop_hocs',
            'giao_vien' => 'required'
        ]);

        LopHoc::create($request->all());

        return redirect('/lophoc')->with('success', 'Thêm thành công');
    }

    // Form sửa
    public function edit($id)
    {
        $lop = LopHoc::findOrFail($id);
        return view('lophoc.edit', compact('lop'));
    }

    // Update
    public function update(Request $request, $id)
    {
        $lop = LopHoc::findOrFail($id);

        $request->validate([
            'ten_lop' => 'required',
            'ma_lop' => 'required|unique:lop_hocs,ma_lop,' . $id,
            'giao_vien' => 'required'
        ]);

        $lop->update($request->all());

        return redirect('/lophoc')->with('success', 'Cập nhật thành công');
    }

    // Xóa
    public function destroy($id)
    {
        LopHoc::destroy($id);
        return redirect('/lophoc')->with('success', 'Xóa thành công');
    }
}