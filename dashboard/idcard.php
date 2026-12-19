<?php
include('session-check.php');
include('db_conn.php');
check_access(array('Super Admin'));

$row = array();
if(isset($_REQUEST['uin'])){
    $uin = trim($_REQUEST['uin']);
    $stmt = mysqli_prepare($conn, "SELECT * FROM admintable WHERE uin = ? LIMIT 1");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $uin);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_array($res);
        mysqli_stmt_close($stmt);
    }

    $phone = isset($row['phone']) ? $row['phone'] : '';
    $weblink = "https://wa.me/234";
    $newwhatsapp = $weblink . $phone;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $row['fullname']; ?> | ID CARD SLIP</title>
    <link rel="stylesheet" href="assets/css/idcard.css">
</head>
<body bgcolor="black">
    <div class="id-card">
        <div class="infopassport">
            <p><img src="farmers/" height="85px" style="border-radius:5px 5px 0px 0px"></p>
        </div>
       
       
        <div class="info">
            <p>Fullname: <b><?php echo $row['fullname']; ?></b></p>
            <p>Email: <b><?php echo $row['email']; ?></b></p>
            
            <p>Phone: <b><?php echo $row['phone']; ?></b></p>
            <p>Role: <b><?php echo $row['role']; ?></b></p> 
        </div>
        <div class="infopassport2">
            <p><img src="farmers/" height="50px" style="border-radius:5px 5px 0px 0px"></p>
        </div>

        <div class="info3">
            <p>ISSUED: <br> <b><?php //echo date('Y', strtotime($row['date'])); ?></b><br>
            S/N: <b><?php echo $row['id']; ?></b></p>
        </div>

       

        <div class="infobarcode">
        <p><?php //echo "<center><img height='65px' alt='barcode' src='barcode.php?codetype=Code39&size=50&text=".$row['uin']."&print=true'/></center>" ?></p>
        </div>

        <div class="infoqrcode">
        <p><center><img height='65px' alt='QR Code' src="generate_qr.php?data=<?php echo urlencode($newwhatsapp); ?>" /></center></p>
        </div>
        
    </div>
</body>
</html>
<!-- <script type="text/javascript">
        window.print();
    </script> -->