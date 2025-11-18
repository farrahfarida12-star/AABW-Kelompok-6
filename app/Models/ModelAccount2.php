<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelAccount2 extends Model
{
    protected $table            = 'Account2s';
    protected $primaryKey       = 'ID_Account2';
    protected $returnType       = 'object';
    protected $allowedFields    = ['KODE_Account2', 'NAMA_Account2', 'KODE_Account1'];
    //protected $useAutoIncrement = true;
    //protected $insertID         = 0;
    //protected $useSoftDeletes   = false;
    //protected $protectFields    = true;

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    // protected $useTimestamps = false;
    // protected $dateFormat    = 'datetime';
    // protected $createdField  = 'created_at';
    // protected $updatedField  = 'updated_at';
    // protected $deletedField  = 'deleted_at';

    // Validation
    // protected $validationRules      = [];
    // protected $validationMessages   = [];
    // protected $skipValidation       = false;
    // protected $cleanValidationRules = true;

    // Callbacks
    // protected $allowCallbacks = true;
    // protected $beforeInsert   = [];
    // protected $afterInsert    = [];
    // protected $beforeUpdate   = [];
    // protected $afterUpdate    = [];
    // protected $beforeFind     = [];
    // protected $afterFind      = [];
    // protected $beforeDelete   = [];
    // protected $afterDelete    = [];

    function ambilrelasi()
    {
        $builder = $this->db->table('Account2s');
        $builder->join('Account1s', 'Account1s.KODE_Account1 = Account2s.KODE_Account1');
        $query = $builder->get();
        return $query->getResult();
    }
}
