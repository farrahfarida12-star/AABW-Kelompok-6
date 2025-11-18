<?php

namespace App\Controllers;

use App\Models\ModelAccount2;
use App\Models\ModelAccount3;
use CodeIgniter\RESTful\ResourceController;

class Account3 extends ResourceController
{
    protected $objAccount2;
    protected $objAccount3;
    protected $db;
    //inisialisasi object data

    function __construct()
    {
        $this->objAccount2 = new ModelAccount2();
        $this->objAccount3 = new ModelAccount3();
        $this->db = \Config\Database::connect();
    }
    /**
     * Return an array of resource objects, themselves in array format.
     *
     * @return ResponseInterface
     */
    public function index()
    {
        //$data['dtakun2'] = $this->objAccount3->findAll();
        $data['dtakun3'] = $this->objAccount3->ambilrelasi();
        return view('Account3/index', $data);
    }

    /**
     * Return the properties of a resource object.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function show($id = null)
    {
        //
    }

    /**
     * Return a new resource object, with default properties.
     *
     * @return ResponseInterface
     */
    public function new()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('Account1s');
        $query = $builder->get();

        $data['dtakun2'] = $this->objAccount2->findAll();
        $data['dtakun1'] = $query->getResult();
        return view('Account3/new', $data);
    }

    /**
     * Create a new resource object, from "posted" parameters.
     *
     * @return ResponseInterface
     */
    public function create()
    {
        /** @var \CodeIgniter\HTTP\IncomingRequest $request */
        $request = \Config\Services::request();
        $data = $request->getPost();
        /** @var \CodeIgniter\HTTP\IncomingRequest $request */
        $request = \Config\Services::request();
        $data = [
            'KODE_Account3' => $request->getVar('KODE_Account3'),
            'NAMA_Account3' => $request->getVar('NAMA_Account3'),
            'KODE_Account2' => $request->getVar('KODE_Account2'),
            'KODE_Account1' => $request->getVar('KODE_Account1'),
        ];

        $db = \Config\Database::connect();
        $db->table('Account3s')->insert($data);
        return redirect()->to(site_url('Account3'))->with('success', 'Data Berhasil Disimpan');
    }

    /**
     * Return the editable properties of a resource object.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function edit($id = null)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('Account1s');
        $query = $builder->get();

        $Account2 = $this->objAccount2->findAll();
        $Account3 = $this->objAccount3->find($id);
        if (is_object($Account3)) {
            $data['dtakun3'] = $Account3;
            $data['dtakun2'] = $Account2;
            $data['dtakun1'] = $query->getResult();
            return view('Account3/edit', $data);
        } else {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
    }

    /**
     * Add or update a model resource, from "posted" properties.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function update($id = null)
    {
        /** @var \CodeIgniter\HTTP\IncomingRequest $request */
        $request = \Config\Services::request();
        $data = $request->getPost();
        /** @var \CodeIgniter\HTTP\IncomingRequest $request */
        $request = \Config\Services::request();
        $data = [
            'KODE_Account3' => $request->getVar('KODE_Account3'),
            'NAMA_Account3' => $request->getVar('NAMA_Account3'),
            'KODE_Account2' => $request->getVar('KODE_Account2'),
            'KODE_Account1' => $request->getVar('KODE_Account1'),
        ];
        $db = \Config\Database::connect();
        $db->table('Account3s')->where(['ID_Account3' => $id])->update($data);
        return redirect()->to(site_url('Account3'))->with('success', 'Data Berhasil Diupdate');
    }

    /**
     * Delete the designated resource object from the model.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function delete($id = null)
    {
        $this->db->table('Account3s')->where(['ID_Account3' => $id])->delete();
        return redirect()->to(site_url('Account3'))->with('success', 'Data Berhasil Dihapus');
    }
}
