                        <?= $this->extend('layout/backend') ?>


                        <?= $this->section('content') ?>

                        <section class="section">
                            <div class="section-header">
                                <!--<h1>Blank Page</h1>-->
                                <a href="<?= site_url('Account2') ?>" class="btn btn-primary"> Back</a>
                            </div>

                            <div class="section-body">
                                <!-- dinamis -->
                                <div class="card">
                                    <div class="card-header">
                                        <h4>Edit Data Akun 2</h4>
                                    </div>
                                    <div class="card-body p-4">

                                        <form method="post" action="<?= site_url('Account2/' . $dtakun2->ID_Account2) ?> ">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="_method" value="PUT">
                                            <div class="form-group">
                                                <label>Kode Akun 1</label>
                                                <select class="form-control" name="KODE_Account1">
                                                    <?php foreach ($dtakun1 as $key => $value) : ?>
                                                        <option value="<?= $value->KODE_Account1 ?>" <?= $dtakun2->KODE_Account1 == $value->KODE_Account1 ? 'selected' : null ?>><?= $value->NAMA_Account1 ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>

                                            <div class="form-group">
                                                <label>Kode Akun 2</label>
                                                <input type="text" class="form-control" name="KODE_Account2" placeholder="Kode Akun" required value="<?= $dtakun2->KODE_Account2 ?>">
                                            </div>
                                            <div class=" form-group">
                                                <label>Nama Akun 2</label>
                                                <input type="text" class="form-control" name="NAMA_Account2" placeholder="Nama Akun" required value="<?= $dtakun2->NAMA_Account2 ?>">
                                            </div>
                                            <div class=" form-group">
                                                <button type="submit" class="btn btn-success"><i class="fas fa-paper-plane"></i> Update</button>
                                                <button type="reset" class="btn btn-secondary"> Reset</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                        </section>

                        <?= $this->endSection(); ?>