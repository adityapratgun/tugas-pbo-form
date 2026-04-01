<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas Form PBO</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 50px; }
        .container { width: 400px; margin: 0 auto; border: 1px solid #ccc; padding: 20px; border-radius: 8px; }
        .form-group { margin-bottom: 15px; }
        .form-group input, .form-group textarea { width: 100%; padding: 8px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background-color: #007BFF; color: white; border: none; border-radius: 5px; cursor: pointer; }
        .result { margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee; }
    </style>
</head>
<body>

<div class="container">
    <h2 style="text-align: center; color: #4A90E2;">Membuat Form Sederhana</h2>
    
    <form method="POST" action="">
        <div class="form-group">
            <input type="text" name="firstName" placeholder="First Name" required>
        </div>
        <div class="form-group">
            <input type="text" name="lastName" placeholder="Last Name" required>
        </div>
        <div class="form-group">
            <input type="text" name="phone" placeholder="Phone Number" required>
        </div>
        <div class="form-group">
            <textarea name="address" placeholder="Address" rows="3" required></textarea>
        </div>
        <button type="submit" name="submit">Submit</button>
    </form>

    <?php
    // LOGIC PHP MENGGUNAKAN CLASS DAN OBJECT (NILAI TAMBAH)
    class Pengguna {
        // Properties
        public $firstName;
        public $lastName;
        public $phone;
        public $address;

        // Constructor untuk menginisialisasi data
        public function __construct($firstName, $lastName, $phone, $address) {
            $this->firstName = $firstName;
            $this->lastName = $lastName;
            $this->phone = $phone;
            $this->address = $address;
        }

        // Method untuk menampilkan hasil
        public function tampilkanData() {
            echo "<div class='result'>";
            echo "<p>Hi, my name is <strong>" . htmlspecialchars($this->firstName) . " " . htmlspecialchars($this->lastName) . "</strong></p>";
            echo "<p>Phone Number : " . htmlspecialchars($this->phone) . "</p>";
            echo "<p>Address : " . nl2br(htmlspecialchars($this->address)) . "</p>";
            echo "</div>";
        }
    }

    // Mengecek apakah tombol submit sudah ditekan
    if (isset($_POST['submit'])) {
        // Mengambil data dari form
        $fName = $_POST['firstName'];
        $lName = $_POST['lastName'];
        $telp = $_POST['phone'];
        $alamat = $_POST['address'];

        // Membuat Object baru dari Class Pengguna
        $user1 = new Pengguna($fName, $lName, $telp, $alamat);

        // Memanggil method untuk menampilkan hasil di layar
        $user1->tampilkanData();
    }
    ?>
</div>

</body>
</html>