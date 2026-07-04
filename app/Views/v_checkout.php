<?php echo $this->extend('layout') ?>
<?php echo $this->section('content') ?>
<div class="row">
    <div class="col-lg-6">
        <?php echo form_open('buy', 'class="row g-3"') ?>

<?php echo form_hidden('username', session()->get('username')) ?>

<?php echo form_input([
    'type' => 'hidden',
    'name' => 'total_harga',
    'id'   => 'total_harga']) ?>

<div class="col-12">
    <?php echo form_label('Nama', 'nama', ['class' => 'form-label']) ?>
    <?php echo form_input([
            'name'     => 'nama',
            'id'       => 'nama',
            'class'    => 'form-control',
            'value'    => session()->get('username'),
        'readonly' => true]) ?>
</div>
<div class="col-12">
    <?php echo form_label('Alamat', 'alamat', ['class' => 'form-label']) ?>
    <?php echo form_input([
            'name'  => 'alamat',
            'id'    => 'alamat',
        'class' => 'form-control']) ?>
</div>
<div class="col-12">
    <?php echo form_label('Kelurahan', 'kelurahan', ['class' => 'form-label']) ?>
    <?php echo form_dropdown('kelurahan', [], '', ['id' => 'kelurahan', 'class' => 'form-control']) ?>
</div>
<div class="col-12">
    <?php echo form_label('Layanan', 'layanan', ['class' => 'form-label']) ?>
    <?php echo form_dropdown('layanan', [], '', ['id' => 'layanan', 'class' => 'form-control']) ?>
</div>
<div class="col-12">
    <?php echo form_label('Ongkir', 'ongkir', ['class' => 'form-label']) ?>
    <?php echo form_input([
            'name'     => 'ongkir',
            'id'       => 'ongkir',
            'class'    => 'form-control',
        'readonly' => true]) ?>
</div>
<div class="col-12">
    <?php echo form_label('Kode Kupon', 'kupon_code', ['class' => 'form-label']) ?>
    <?php echo form_input([
            'name'        => 'kupon_code',
            'id'          => 'kupon_code',
            'class'       => 'form-control',
            'placeholder' => 'Masukkan kode kupon jika ada'
    ]) ?>
    <small class="text-muted">Tersedia: HEMAT (15%), SUPER (20%)</small>
</div>
<div class="col-12">
    <?php echo form_submit(
            'submit',
            'Buat Pesanan',
        ['class' => 'btn btn-primary']) ?>
</div>

<?php echo form_close() ?>
    </div>
    <div class="col-lg-6">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Nama</th>
                    <th scope="col">Harga</th>
                    <th scope="col">Jumlah</th>
                    <th scope="col">Sub Total</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    if (! empty($items)):
                        foreach ($items as $index => $item):
                ?>
              <tr>
                  <td><?php echo $item['name'] ?></td>
                  <td><?php echo number_to_currency($item['price'], 'IDR') ?></td>
                  <td><?php echo $item['qty'] ?></td>
                  <td><?php echo number_to_currency($item['price'] * $item['qty'], 'IDR') ?></td>
              </tr>
      <?php
              endforeach;
          endif;
      ?>
      <tr>
          <td colspan="2"></td>
          <td>Subtotal</td>
          <td><?php echo number_to_currency($total, 'IDR') ?></td>
<<<<<<< Updated upstream
      </tr>
      <tr>
          <td colspan="2"></td>
          <td>Total</td>
          <td><span id="total"><?php echo number_to_currency($total, 'IDR') ?></span></td>
=======
       </tr>
      <tr class="text-danger" id="diskon_kupon_row">
          <td colspan="2"></td>
          <td>Diskon Kupon</td>
          <td><span id="diskon_kupon_val">-<?php echo number_to_currency($diskon_kupon, 'IDR') ?> (0%)</span></td>
      </tr>
      <tr id="biaya_admin_row">
          <td colspan="2"></td>
          <td>Biaya Admin</td>
          <td><span id="biaya_admin_val"><?php echo number_to_currency($biaya_admin, 'IDR') ?></span></td>
      </tr>
      <tr class="text-success" id="cashback_row">
          <td colspan="2"></td>
          <td>Cashback</td>
          <td><span id="cashback_val"><?php echo number_to_currency($cashback, 'IDR') ?></span></td>
      </tr>
      <tr class="text-info" id="subtotal_adjusted_row">
          <td colspan="2"></td>
          <td>Subtotal (+Admin-Kupon)</td>
          <td><span id="subtotal_adjusted_val"><?php echo number_to_currency($total - $diskon_kupon + $biaya_admin, 'IDR') ?></span></td>
      </tr>
      <tr>
          <td colspan="2"></td>
          <td><strong>Grand Total (incl. Ongkir)</strong></td>
          <td><strong><span id="total"><?php echo number_to_currency($total - $diskon_kupon + $biaya_admin, 'IDR') ?></span></strong></td>
>>>>>>> Stashed changes
      </tr>
  </tbody>
</table>
    </div>
</div>
<?php echo $this->endSection() ?>
<?php echo $this->section('script') ?>
<script>
$(document).ready(function() {
    let ongkir = 0;
    let subtotal = <?php echo $total ?>;
    hitungTotal();

    function formatRupiah(value) {
        return `IDR ${Math.round(value).toLocaleString('id-ID')}`;
    }

    function hitungTotal() {
<<<<<<< Updated upstream
        let total = subtotal + ongkir;
=======
        let couponInput = $("#kupon_code").val().trim().toUpperCase();
        let couponPercent = 0;
        if (couponInput === 'HEMAT') {
            couponPercent = 15;
        } else if (couponInput === 'SUPER') {
            couponPercent = 20;
        }

        let diskon_kupon = subtotal * (couponPercent / 100);
        let biaya_admin = subtotal * (subtotal <= 20000000 ? 0.005 : 0.0075);
        let cashback = subtotal > 10000000 ? subtotal * 0.02 : 0;
        let subtotal_adjusted = subtotal - diskon_kupon + biaya_admin;
        let total = subtotal_adjusted + ongkir;

        $("#diskon_kupon_val").text(`-${formatRupiah(diskon_kupon)} (${couponPercent}%)`);
        $("#biaya_admin_val").text(formatRupiah(biaya_admin));
        $("#cashback_val").text(formatRupiah(cashback));
        $("#subtotal_adjusted_val").text(formatRupiah(subtotal_adjusted));
        $("#total").text(formatRupiah(total));
>>>>>>> Stashed changes

        $("#ongkir").val(ongkir);
        $("#total_harga").val(total);
    }

    $("#kupon_code").on('input', function() {
        hitungTotal();
    });

	$('#kelurahan').select2({
	    placeholder: 'Cari daerah tujuan',
	    minimumInputLength: 3,
        ajax: {
            url: '<?php echo site_url('ajax/destinations') ?>',
            dataType: 'json',
            delay: 300,
            data: function(params) {
                return {
                    q: params.term
                };
            },
            processResults: function(data) {
                return data;
            },
            cache: true
        }
	});

    $("#kelurahan").on('change', function () {
        let id_kelurahan = $(this).val();

        $("#layanan").empty();
        ongkir = 0;
        hitungTotal();

        $.ajax({
            url: "<?php echo site_url('ajax/costs') ?>",
            dataType: "json",
            data: {
                destination: id_kelurahan
            },
            success: function (data) {
                data.forEach(function (item) {
                    $("#layanan").append(
                        $('<option>', {
                            value: item.cost,
                            text: `${item.description} (${item.service}) : estimasi ${item.etd}`
                        })
                    );
                });
            }
        });
    });

    $("#layanan").on('change', function() {
        ongkir = parseInt($(this).val());
        hitungTotal();
    });
});
</script>
<?php echo $this->endSection() ?>