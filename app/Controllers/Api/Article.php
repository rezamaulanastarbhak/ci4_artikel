<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Models\ArticleModel;

class Article extends ResourceController
{
    protected $modelName = 'App\Models\ArticleModel';
    protected $format    = 'json';

    // GET: api/articles
    public function index()
    {
        $data = $this->model->findAll();

        return $this->respond($data);
    }

    // GET: api/articles/1
    public function show($id = null)
    {
        $data = $this->model->find($id);

        if (!$data) {
            return $this->failNotFound('Data tidak ditemukan');
        }

        return $this->respond($data);
    }

    // POST: api/articles
    public function create()
    {
        $rules = [
            'title' => 'required',
            'content' => 'required',
            'category_id' => 'required'
        ];

        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }

        $this->model->save([
            'title' => $this->request->getVar('title'),
            'content' => $this->request->getVar('content'),
            'category_id' => $this->request->getVar('category_id'),
        ]);

        return $this->respondCreated([
            'message' => 'Artikel berhasil ditambahkan'
        ]);
    }

    // PUT: api/articles/1
    public function update($id = null)
    {
        $data = $this->model->find($id);

        if (!$data) {
            return $this->failNotFound('Data tidak ditemukan');
        }

        $this->model->update($id, [
            'title' => $this->request->getVar('title'),
            'content' => $this->request->getVar('content'),
            'category_id' => $this->request->getVar('category_id'),
        ]);

        return $this->respond([
            'message' => 'Artikel berhasil diupdate'
        ]);
    }

    // DELETE: api/articles/1
    public function delete($id = null)
    {
        $data = $this->model->find($id);

        if (!$data) {
            return $this->failNotFound('Data tidak ditemukan');
        }

        $this->model->delete($id);

        return $this->respondDeleted([
            'message' => 'Artikel berhasil dihapus'
        ]);
    }
}