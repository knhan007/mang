<?php
// Biến lưu thông tin để hiển thị
$fullname = '';
$email = '';
$address = '';
$hasInfo = false;

// 1. Khi người dùng nhấn nút Submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $address  = trim($_POST['address'] ?? '');

    if ($fullname !== '' && $email !== '' && $address !== '') {
        // Lưu cookie trong 1 giờ (3600 giây)
        $expire = time() + 3600;
        setcookie('fullname', $fullname, $expire, '/');
        setcookie('email', $email, $expire, '/');
        setcookie('address', $address, $expire, '/');

        $hasInfo = true;
    }
} 
// 2. Nếu chưa submit nhưng trình duyệt đã lưu sẵn Cookie từ trước
elseif (isset($_COOKIE['fullname'], $_COOKIE['email'], $_COOKIE['address'])) {
    $fullname = $_COOKIE['fullname'];
    $email    = $_COOKIE['email'];
    $address  = $_COOKIE['address'];
    $hasInfo  = true;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Information Login - Cookie</title>
    <style>
        body {
            background-color: #ccf7ff;
            font-family: "Times New Roman", Times, serif;
            margin: 0;
            padding: 20px;
        }
        .container {
            width: 650px;
            margin: 0 auto;
        }
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 2px;
        }
        .header-row th {
            background-color: #8b005d;
            color: #ffffff;
            font-size: 20px;
            padding: 6px;
            text-align: center;
        }
        .form-row td {
            background-color: #ffcc66;
            padding: 4px 8px;
        }
        .label-col {
            width: 35%;
            color: #0000cc;
            font-weight: bold;
            font-size: 18px;
        }
        .input-col input {
            width: 98%;
            background-color: #cce8e0;
            border: 2px inset #999;
            padding: 4px;
            font-size: 16px;
            font-family: "Times New Roman", Times, serif;
        }
        .submit-row td {
            background-color: #ffcc66;
            text-align: center;
            padding: 5px;
        }
        .submit-btn {
            padding: 3px 14px;
            font-size: 16px;
            cursor: pointer;
        }
        .result-box {
            margin-top: 15px;
            background-color: #00b0f0;
            border: 2px solid #0070c0;
            color: #ffffff;
            text-align: center;
            padding: 10px;
            font-size: 18px;
            line-height: 1.5;
        }
        .result-box a {
            color: #000080;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    <form action="" method="POST">
        <table>
            <tr class="header-row">
                <th colspan="2">INFORMATION LOGIN</th>
            </tr>
            <tr class="form-row">
                <td class="label-col">Fullname:</td>
                <td class="input-col">
                    <input type="text" name="fullname" value="<?= htmlspecialchars($fullname, ENT_QUOTES, 'UTF-8') ?>" required>
                </td>
            </tr>
            <tr class="form-row">
                <td class="label-col">Email:</td>
                <td class="input-col">
                    <input type="email" name="email" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" required>
                </td>
            </tr>
            <tr class="form-row">
                <td class="label-col">Address</td>
                <td class="input-col">
                    <input type="text" name="address" value="<?= htmlspecialchars($address, ENT_QUOTES, 'UTF-8') ?>" required>
                </td>
            </tr>
            <tr class="submit-row">
                <td colspan="2">
                    <button type="submit" class="submit-btn">Submit</button>
                </td>
            </tr>
        </table>
    </form>

    <?php if ($hasInfo): ?>
        <div class="result-box">
            <div>Thông tin khách hàng:</div>
            <div>
                <?= htmlspecialchars($fullname, ENT_QUOTES, 'UTF-8') ?> - 
                <?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?> - 
                <?= htmlspecialchars($address, ENT_QUOTES, 'UTF-8') ?>
            </div>
            <div>
                <a href="cookie.php">Click here!</a>
            </div>
        </div>
    <?php endif; ?>
</div>

</body>
</html>