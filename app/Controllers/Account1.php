<?php

namespace App\Controllers;

class Account1 extends BaseController
{
    public function index()
    {

        $builder = $this->db->table('Account1s');
        $query = $builder->get();

        $query = $this->db->query("SELECT * FROM Account1s");
        $data['dtakun1'] = $query->getResult();
        return view('Account1/index', $data);

        // dd($query->getResult());
        // dd($query);


    }

    public function new()
    {
        return view('Account1/new');
    }

    public function store()
    {
        $data = $this->request->getPost();
        $data = [
            'KODE_Account1' => $this->request->getVar('KODE_Account1'),
            'NAMA_Account1' => $this->request->getVar('NAMA_Account1'),
        ];
        $this->db->table('Account1s')->insert($data);
        return redirect()->to(site_url('Account1'))->with('success', 'Data Berhasil Disimpan');
    }

    public function edit($id = null)
    {
        $query = $this->db->table('Account1s')->getWhere(['ID_Account1' => $id]);
        $data['dtakun1'] = $query->getRow();
        return view('Account1/edit', $data);
        // dd($data);

        // if ($id != null) {
        // $query = $this->db->table('Account1s')->getWhere(['ID_Account1' => $id]);
        //     if ($query->resultID->num_rows > 0) {
        //         $data['dtakun1'] = $query->getRow();
        //         return view('Account1/edit', $data);
        //     } else {
        //         throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        //     }
        // } else {
        //     throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        // }

    }

    public function update($id)
    {
        $data = [
            'KODE_Account1' => $this->request->getVar('KODE_Account1'),
            'NAMA_Account1' => $this->request->getVar('NAMA_Account1'),
        ];
        $this->db->table('Account1s')->where(['ID_Account1' => $id])->update($data);
        return redirect()->to(site_url('Account1'))->with('success', 'Data Berhasil Diupdate');
    }

    public function destroy($id)
    {
        $this->db->table('Account1s')->where(['ID_Account1' => $id])->delete();
        return redirect()->to(site_url('Account1'))->with('success', 'Data Berhasil Dihapus');
    }
}
