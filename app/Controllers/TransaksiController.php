<?php
namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\TransactionDetailModel;
use App\Models\TransactionModel;
use App\Services\RajaOngkirService;

class TransaksiController extends BaseController
{
    protected $cart;
    protected $transactionModel;
    protected $transactionDetailModel;

    public function __construct()
    {
<<<<<<< Updated upstream
        helper(['number', 'form']);
=======
        helper(['number', 'form', 'DiskonHelper', 'TransaksiHelper']);
>>>>>>> Stashed changes
        $this->cart                   = service('cart');
        $this->transactionModel       = new TransactionModel();
        $this->transactionDetailModel = new TransactionDetailModel();
    }

    public function index()
    {
        $data = [
            'items' => $this->cart->contents(),
            'total' => $this->cart->total(),
        ];

        return view('v_keranjang', $data);
    }

    public function cart_add()
    {
        $this->cart->insert([
            'id'      => $this->request->getPost('id'),
            'qty'     => 1,
            'price'   => $this->request->getPost('harga'),
            'name'    => $this->request->getPost('nama'),
            'options' => [
                'foto' => $this->request->getPost('foto'),
            ],
        ]);

        session()->setFlashdata(
            'success',
            'Produk berhasil ditambahkan ke keranjang.
	        <a href="' . base_url('keranjang') . '">Lihat</a>'
        );

        return redirect()->to(base_url('/'));
    }

    public function cart_edit()
    {
        $i = 1;

        foreach ($this->cart->contents() as $item) {

            $qty = $this->request->getPost('qty' . $i++);

            $this->cart->update([
                'rowid' => $item['rowid'],
                'qty'   => $qty,
            ]);
        }

        session()->setFlashdata(
            'success',
            'Keranjang berhasil diperbarui'
        );

        return redirect()->to(base_url('keranjang'));
    }

    public function cart_delete($rowid)
    {
        $this->cart->remove($rowid);

        session()->setFlashdata(
            'success',
            'Produk berhasil dihapus dari keranjang'
        );

        return redirect()->to(base_url('keranjang'));
    }

    public function cart_clear()
    {
        $this->cart->destroy();

        session()->setFlashdata(
            'success',
            'Keranjang berhasil dikosongkan'
        );

        return redirect()->to(base_url('keranjang'));
    }

    public function checkout()
    {
<<<<<<< Updated upstream
        $data = [
            'items' => $this->cart->contents(),
            'total' => $this->cart->total(),
=======
        $total = $this->cart->total();
        $biaya_admin = hitung_biaya_admin($total);
        $diskon_kupon = 0; // default coupon code is empty
        $cashback = hitung_cashback($total);

        $data = [
            'items'         => $this->cart->contents(),
            'total'         => $total,
            'biaya_admin'  => $biaya_admin,
            'diskon_kupon' => $diskon_kupon,
            'cashback'     => $cashback,
>>>>>>> Stashed changes
        ];

        return view('v_checkout', $data);
    }

    public function destinations()
    {
        $search = $this->request->getGet('q');

        if (empty($search)) {
            return $this->response->setJSON([
                'results' => [],
            ]);
        }

        $service  = new RajaOngkirService();
        $response = $service->getDestination($search);

        $results = [];
        $data    = $response['data'] ?? [];

        foreach ($data as $item) {
            $results[] = [
                'id'   => $item['id'],
                'text' => $item['label'],
            ];
        }

        return $this->response->setJSON([
            'results' => $results,
        ]);
    }

    public function costs()
    {
        $origin      = '64999';
        $destination = $this->request->getGet('destination');
        $weight      = '1000';
        $courier     = 'jne';

        $service  = new RajaOngkirService();
        $response = $service->getCost($origin, $destination, $weight, $courier);

        $results = [];
        $data    = $response['data'] ?? [];

        foreach ($data as $item) {
            $results[] = [
                'service'     => $item['service'],
                'description' => $item['description'],
                'cost'        => $item['cost'],
                'etd'         => $item['etd'],
            ];
        }

        return $this->response->setJSON($results);
    }

    public function buy()
    {
        $cartItems = $this->cart->contents();

        if (empty($cartItems)) {
            return redirect()->back();
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $subtotal = 0;
        foreach ($cartItems as $item) {
            $subtotal += $item['qty'] * $item['price'];
        }

        $ongkir = (int) $this->request->getPost('ongkir');
<<<<<<< Updated upstream

        $transaction = [
            'username'    => $this->request->getPost('username'),
            'alamat'      => $this->request->getPost('alamat'),
            'ongkir'      => $ongkir,
            'total_harga' => $subtotal + $ongkir,
            'status'      => 0,
=======
        $kupon_code = $this->request->getPost('kupon_code');

        $biaya_admin = hitung_biaya_admin($subtotal);
        $diskon_kupon = hitung_diskon_kupon($subtotal, $kupon_code);
        $cashback = hitung_cashback($subtotal);

        $transaction = [
            'username'     => $this->request->getPost('username'),
            'alamat'       => $this->request->getPost('alamat'),
            'ongkir'       => $ongkir,
            'biaya_admin'  => $biaya_admin,
            'kupon_code'   => empty($kupon_code) ? null : $kupon_code,
            'diskon_kupon' => $diskon_kupon,
            'cashback'     => $cashback,
            'total_harga'  => $subtotal - $diskon_kupon + $biaya_admin + $ongkir,
            'status'       => 0,
>>>>>>> Stashed changes
        ];

        // insert transaction
        if (! $this->transactionModel->insert($transaction)) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Gagal membuat transaksi');
        }

        $transactionId = $this->transactionModel->getInsertID();

        // insert transaction detail
        foreach ($cartItems as $item) {
            $this->transactionDetailModel->insert([
                'transaction_id' => $transactionId,
                'product_id'     => $item['id'],
                'jumlah'         => $item['qty'],
                'diskon'         => 0,
                'subtotal_harga' => $item['qty'] * $item['price'],
            ]);
        }

        $db->transComplete();

        if (! $db->transStatus()) {
            return redirect()->back()->with('error', 'Gagal membuat transaksi');
        }

        //hapus session keranjang belanja
        $this->cart->destroy();
        return redirect()->to(base_url());
    }

    public function history()
    {
    $username = session()->get('username'); 
 
    $transactions = $this->transactionModel->where('username', $username)->findAll();
    $transactionIds = array_column($transactions, 'id');

    $products = $this->transactionDetailModel->getProductsByTransactionIds($transactionIds);

    $data = [
        'username'      => $username,
        'transactions'  => $transactions,
        'products'      => $products
    ]; 

    return view('v_history', $data);
    }
}
