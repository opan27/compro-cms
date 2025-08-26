<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PromoModel;

class Promo extends BaseController
{
    protected $promoModel;

    public function __construct()
    {
        $this->promoModel = new PromoModel();
    }

    public function index()
    {
        $data['promos'] = $this->promoModel->findAll();
        return view('admin/promo/index', $data);
    }

    public function create()
    {
        return view('admin/promo/create');
    }

    public function store()
{
    $file = $this->request->getFile('image'); // ⚠️ sesuaikan dengan name di form
    if ($file && $file->isValid() && !$file->hasMoved()) {
        $newName = $file->getRandomName();
        $file->move('uploads/promo', $newName);
    } else {
        $newName = null;
    }

    $this->promoModel->save([
        'title'        => $this->request->getPost('title'),
        'subtitle'     => $this->request->getPost('subtitle'),
        'description'  => $this->request->getPost('description'),
        'highlight'    => $this->request->getPost('highlight'),
        'button_text'  => $this->request->getPost('button_text'),
        'button_link'  => $this->request->getPost('button_link'),
        'image'        => $newName
    ]);

    return redirect()->to('/admin/promo')->with('success', 'Promo berhasil ditambahkan');
}



    public function edit($id)
    {
        $data['promo'] = $this->promoModel->find($id);
        return view('admin/promo/edit', $data);
    }

    public function update($id)
    {
        $this->promoModel->update($id, $this->request->getPost());
        return redirect()->to('/admin/promo')->with('success', 'Promo berhasil diupdate');
    }

    public function delete($id)
    {
        $this->promoModel->delete($id);
        return redirect()->to('/admin/promo')->with('success', 'Promo berhasil dihapus');
    }
}
