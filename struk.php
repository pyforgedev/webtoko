<?php
require 'vendor/autoload.php';
include 'service/database.php';
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use TCPDF;

if (!isset($_SESSION['is_login']) || empty($_SESSION['cart'])) {
    exit("Belum login atau keranjang kosong.");
}

// Ambil username user
$username = $_SESSION['username'];
$query_user = $db->query("SELECT * FROM users WHERE username = '$username'");
$user = $query_user->fetch_assoc();
$email_user = $user['email'];

// (Opsional) ambil admin
$query_admin = $db->query("SELECT * FROM admin LIMIT 1");
$admin = $query_admin->fetch_assoc();
$email_admin = $admin['email_admin'];

$total = 0;
$purchases = [];

foreach ($_SESSION['cart'] as $id_produk => $quantity) {
    $sql = "SELECT nama_produk, harga FROM produk WHERE id_produk = '$id_produk'";
    $result = $db->query($sql);
    $product = $result->fetch_assoc();
    $subtotal = $product['harga'] * $quantity;
    $total += $subtotal;

    $purchases[] = [
        'name' => $product['nama_produk'],
        'price' => $product['harga'],
        'quantity' => $quantity,
        'subtotal' => $subtotal
    ];
}

// === Generate PDF ===
$pdf = new TCPDF();
$pdf->AddPage();
$pdf->SetFont('helvetica', '', 12);

// Konten PDF
$html = "<h2>Toko Alat Kesehatan</h2>";
$html .= "<h4>Struk Pembelian</h4>";
$html .= "<p><strong>Nama:</strong> {$user['username']}<br>";
$html .= "<strong>Email:</strong> {$user['email']}<br>";
$html .= "<strong>Alamat:</strong> {$user['address']}<br>";
$html .= "<strong>Kota:</strong> {$user['city']}<br></p>";

$html .= "<table border='1' cellpadding='5'>
<thead>
<tr><th>No</th><th>Produk</th><th>Qty</th><th>Harga</th><th>Subtotal</th></tr>
</thead><tbody>";
foreach ($purchases as $i => $item) {
    $html .= "<tr>
        <td>" . ($i + 1) . "</td>
        <td>{$item['name']}</td>
        <td>{$item['quantity']}</td>
        <td>Rp " . number_format($item['price'], 0, ',', '.') . "</td>
        <td>Rp " . number_format($item['subtotal'], 0, ',', '.') . "</td>
    </tr>";
}
$html .= "</tbody></table><br>";
$html .= "<p><strong>Total: Rp " . number_format($total, 0, ',', '.') . "</strong></p>";

$pdf->writeHTML($html, true, false, true, false, '');
$pdf_content = $pdf->Output('struk.pdf', 'S'); // return string (bukan download)

// === Kirim Email dengan PHPMailer ===
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'ujikomalvin@gmail.com'; // Ganti
    $mail->Password   = 'tonuysczuoczovkj';       // Ganti dengan app password
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    $mail->setFrom('ujikomalvin@gmail.com', 'Toko Alkes');
    $mail->addAddress($email_user, $user['username']);
    $mail->addCC($email_admin, 'Admin');

    $mail->isHTML(true);
    $mail->Subject = 'Struk Pembelian Anda';
    $mail->Body    = 'Terima kasih telah berbelanja. Struk pembelian terlampir.';

    // Lampirkan PDF
    $mail->addStringAttachment($pdf_content, 'struk_pembelian.pdf');

    $mail->send();
    echo "<script>alert('PDF telah dikirim ke email.');window.location='index.php';</script>";
} catch (Exception $e) {
    echo "Gagal mengirim email: {$mail->ErrorInfo}";
}
?>
<?php
// Proses checkout
if (isset($_POST['checkout'])) {
    if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
        // Simpan transaksi ke database
        $total = 0;
        $date = date('Y-m-d H:i:s');
        
        // Kurangi stok produk
        foreach ($_SESSION['cart'] as $id_produk => $quantity) {
            $sql = "UPDATE produk SET jumlah = jumlah - $quantity WHERE id_produk = '$id_produk'";
            $db->query($sql);
            
            // Hitung total
            $sql = "SELECT nama_produk, harga FROM produk WHERE id_produk = '$id_produk'";
            $result = $db->query($sql);
            $product = $result->fetch_assoc();
            $subtotal = $product['harga'] * $quantity;
            $total += $subtotal;

            // Simpan data pembelian
            $purchases[] = [
                'name' => $product['nama_produk'],
                'price' => $product['harga'],
                'quantity' => $quantity,
                'subtotal' => $subtotal
            ];
        }
        
        // Kosongkan keranjang
        unset($_SESSION['cart']);
        $success = "Pembelian berhasil! Total: Rp " . number_format($total, 0, ',', '.');
    } else {
        $error = "Keranjang belanja kosong!";
    }
}

// READ: Ambil semua produk dari database
$sql = "SELECT * FROM produk ORDER BY id_produk DESC";
$products = $db->query($sql);
?>
