<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas Form PBO</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Membuat Form Sederhana</h2>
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
    class Pengguna {
        public $firstName;
        public $lastName;
        public $phone;
        public $address;

        public function __construct($firstName, $lastName, $phone, $address) {
            $this->firstName = $firstName;
            $this->lastName = $lastName;
            $this->phone = $phone;
            $this->address = $address;
        }

        public function tampilkanData() {
            echo "<div class='result'>";
            echo "<p>Hi, my name is <strong>" . htmlspecialchars($this->firstName) . " " . htmlspecialchars($this->lastName) . "</strong></p>";
            echo "<p>Phone Number : " . htmlspecialchars($this->phone) . "</p>";
            echo "<p>Address : " . nl2br(htmlspecialchars($this->address)) . "</p>";
            echo "</div>";
        }
    }

    if (isset($_POST['submit'])) {
        $fName = $_POST['firstName'];
        $lName = $_POST['lastName'];
        $telp = $_POST['phone'];
        $alamat = $_POST['address'];

        $user1 = new Pengguna($fName, $lName, $telp, $alamat);
        $user1->tampilkanData();
    }
    ?>
</div>
</body>
</html>