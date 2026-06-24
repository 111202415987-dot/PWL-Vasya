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
      </tr>
      <tr class="text-danger" id="diskon_row">
          <td colspan="2"></td>
          <td>Diskon (<?= $diskon_persen ?>%)</td>
          <td>-<?php echo number_to_currency($diskon, 'IDR') ?></td>
      </tr>
      <tr>
          <td colspan="2"></td>
          <td>Total</td>
          <td><span id="total"><?php echo number_to_currency($total - $diskon, 'IDR') ?></span></td>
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
    let diskon = <?php echo $diskon ?>;
    hitungTotal();

    function hitungTotal() {
        let total = subtotal - diskon + ongkir;

        $("#ongkir").val(ongkir);
        $("#total").text(`IDR ${total.toLocaleString('id-ID')}`);
        $("#total_harga").val(total);
    }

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