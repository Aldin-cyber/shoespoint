<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;

class Categories extends BaseController
{
    public function index()
    {
        if ($this->request->is('post')) {
            $name = trim((string) $this->request->getPost('name'));
            if ($name === '') {
                return redirect()->back()->with('error', 'Nama kategori wajib diisi.');
            }
            (new CategoryModel())->insert(['name' => $name]);
            return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil ditambahkan.');
        }

        return view('admin/categories', ['categories' => (new CategoryModel())->orderBy('name')->findAll()]);
    }

    public function delete(int $id)
    {
        (new CategoryModel())->delete($id);
        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil dihapus.');
    }
}