<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\HeroModel;

class HeroController extends BaseController
{
    protected $heroModel;

    public function __construct()
    {
        $this->heroModel = new HeroModel();
    }

    public function index()
    {
        $data['heroes'] = $this->heroModel->findAll();
        return view('admin/hero/index', $data);
    }

    public function create()
    {
        return view('admin/hero/create');
    }

    public function store()
    {
        $file = $this->request->getFile('image');
        $filename = null;

        if($file && $file->isValid()){
            $filename = $file->getRandomName();
            $file->move('uploads', $filename); // simpan di public/uploads
        }

        $this->heroModel->save([
            'title' => $this->request->getPost('title'),
            'subtitle' => $this->request->getPost('subtitle'),
            'button_text' => $this->request->getPost('button_text'),
            'button_link' => $this->request->getPost('button_link'),
            'image' => $filename,
        ]);

        return redirect()->to('/admin/hero')->with('success', 'Hero berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data['hero'] = $this->heroModel->find($id);
        return view('admin/hero/edit', $data);
    }

    public function update($id)
    {
        $file = $this->request->getFile('image');
        $data = [
            'title' => $this->request->getPost('title'),
            'subtitle' => $this->request->getPost('subtitle'),
            'button_text' => $this->request->getPost('button_text'),
            'button_link' => $this->request->getPost('button_link'),
        ];

        if($file && $file->isValid()){
            $filename = $file->getRandomName();
            $file->move('uploads', $filename);
            $data['image'] = $filename;
        }

        $this->heroModel->update($id, $data);
        return redirect()->to('/admin/hero')->with('success', 'Hero berhasil diupdate');
    }

    public function delete($id)
    {
        $this->heroModel->delete($id);
        return redirect()->to('/admin/hero')->with('success', 'Hero berhasil dihapus');
    }
}
