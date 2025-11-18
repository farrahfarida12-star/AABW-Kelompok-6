                        <?= $this->extend('layout/backend') ?>


                        <?= $this->section('content') ?>

                        <section class="section">
                            <div class="section-header">
                                <!--<h1>Blank Page</h1>-->
                                <a href="<?= site_url('Account3') ?>" class="btn btn-primary"> Back</a>
                            </div>

                            <div class="section-body">
                                <!-- dinamis -->
                                <div class="card">
                                    <div class="card-header">
                                        <h4>Tambah Data Akun 3</h4>
                                    </div>
                                    <div class="card-body p-4">

                                        <form method="post" action="<?= site_url('Account3') ?> ">
                                            <?= csrf_field() ?>
                                            <div class="form-group">
                                                <label>Kode Akun 1</label>
                                                <select class="form-control" name="KODE_Account1">
                                                    <?php foreach ($dtakun1 as $key => $value) : ?>
                                                        <option value="<?= $value->KODE_Account1 ?>"><?= $value->NAMA_Account1 ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label>Kode Akun 2</label>
                                                <select class="form-control" name="KODE_Account2">
                                                    <?php foreach ($dtakun2 as $key => $value) : ?>
                                                        <option value="<?= $value->KODE_Account2 ?>"><?= $value->NAMA_Account2 ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>

                                            <div class="form-group">
                                                <label>Kode Akun 3</label>
                                                <input type="text" class="form-control" name="KODE_Account3" placeholder="Kode Akun 3" required>
                                            </div>
                                            <div class=" form-group">
                                                <label>Nama Akun 3</label>
                                                <input type="text" class="form-control" name="NAMA_Account3" placeholder="Nama Akun 3" required>
                                            </div>
                                            <div class=" form-group">
                                                <button type="submit" class="btn btn-success"><i class="fas fa-paper-plane"></i> Save</button>
                                                <button type="reset" class="btn btn-secondary"> Reset</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                        </section>

                        <?= $this->endSection(); ?>