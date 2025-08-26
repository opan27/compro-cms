<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TestimonialModel;

class Testimonial extends BaseController
{
    protected $testimonialModel;

    public function __construct()
    {
        $this->testimonialModel = new TestimonialModel();
    }

    // List testimonial
    public function index()
    {
        $testimonialModel = new TestimonialModel();
        $data['testimonials'] = $testimonialModel->findAll();

        return view('admin/testimonial/index', $data);
    }

    // Form tambah
    public function create()
    {
        return view('admin/testimonial/create');
    }

    // Simpan data
    public function store()
    {
        $file = $this->request->getFile('photo');
        $fileName = null;

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $fileName = $file->getRandomName();
            $file->move('uploads/testimonials/', $fileName);
        }

        $this->testimonialModel->insert([
            'name'    => $this->request->getPost('name'),
            'role'    => $this->request->getPost('role'),
            'message' => $this->request->getPost('message'),
            'photo'   => $fileName,
        ]);

        return redirect()->to('/admin/testimonial')->with('success', 'Testimonial berhasil ditambahkan');
    }

    // Form edit
    public function edit($id)
    {
        $data['testimonial'] = $this->testimonialModel->find($id);
        return view('admin/testimonial/edit', $data);
    }

    // Update data
    public function update($id)
    {
        $testimonial = $this->testimonialModel->find($id);
        $file = $this->request->getFile('photo');
        $fileName = $testimonial['photo'];

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $fileName = $file->getRandomName();
            $file->move('uploads/testimonials/', $fileName);

            // hapus foto lama
            if ($testimonial['photo'] && file_exists('uploads/testimonials/' . $testimonial['photo'])) {
                unlink('uploads/testimonials/' . $testimonial['photo']);
            }
        }

        $this->testimonialModel->update($id, [
            'name'    => $this->request->getPost('name'),
            'role'    => $this->request->getPost('role'),
            'message' => $this->request->getPost('message'),
            'photo'   => $fileName,
        ]);

        return redirect()->to('/admin/testimonial')->with('success', 'Testimonial berhasil diperbarui');
    }

    // Hapus data
    public function delete($id)
    {
        $testimonial = $this->testimonialModel->find($id);

        if ($testimonial['photo'] && file_exists('uploads/testimonials/' . $testimonial['photo'])) {
            unlink('uploads/testimonials/' . $testimonial['photo']);
        }

        $this->testimonialModel->delete($id);

        return redirect()->to('/admin/testimonial')->with('success', 'Testimonial berhasil dihapus');
    }
}
