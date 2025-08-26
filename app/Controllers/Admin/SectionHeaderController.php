<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SectionHeaderModel;

class SectionHeaderController extends BaseController
{
    protected $sectionHeaderModel;

    public function __construct()
    {
        $this->sectionHeaderModel = new SectionHeaderModel();
    }

    public function index()
    {
        $data['sections'] = $this->sectionHeaderModel->findAll();
        return view('admin/sections/index', $data);
    }

    public function create()
    {
        return view('admin/sections/create');
    }

    public function store()
    {
        $this->sectionHeaderModel->save([
            'section'     => $this->request->getPost('section'),
            'title'       => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
        ]);

        return redirect()->to('/admin/sections')->with('success', 'Section berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data['section'] = $this->sectionHeaderModel->find($id);
        return view('admin/sections/edit', $data);
    }

    public function update($id)
    {
        $this->sectionHeaderModel->update($id, [
            'section'     => $this->request->getPost('section'),
            'title'       => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
        ]);

        return redirect()->to('/admin/sections')->with('success', 'Section berhasil diperbarui');
    }

    public function delete($id)
    {
        $this->sectionHeaderModel->delete($id);
        return redirect()->to('/admin/sections')->with('success', 'Section berhasil dihapus');
    }
}
