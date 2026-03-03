<?php include "header.php";

?>
 <div class="card signup">
        <a href="qrcodelist.php">Back to list</a>
        <br/>
        <form action="" method="post" name="qrcode">
           
    
            <label for="mainurl" class="label-singup">Mainurl</label>
            <br/>
            <input type="text" name="mainurl" id="mainurl" />
            <br/>
            <input type="submit" name="save_qrcode" id="save_qrcode" value="Save" />
            <br/>
        </form>
    </div>
<?php 
include "includes/config.php";
if (isset($_POST["save_qrcode"])) {
 //   $url = $_POST["url"];
    $mainurl = $_POST["mainurl"];

$n = 6;

function getRandomString($n) {
    return bin2hex(random_bytes($n / 2));
}

$randcode  =  getRandomString($n);
 
$url= 'https://veteranminds.in/qr/qrcoderedirect.php?code='.$randcode;
if ($mainurl=='profile' ){
   $mainurl= 'https://profile.veteranminds.in?code='.$randcode;
} 

    $retqrcode = mysqli_query(
        $con,
        "insert into tbl_qrcode (url,mainurl,code) values('$url','$mainurl','$randcode')"
    );



    
//load the ar library
include 'phpqrcode/qrlib.php';

//data to be stored in qr
$item =$url;
  
//file path
$file = "images/qr1.png";
  
//other parameters
$ecc = 'H';
$pixel_size = 20;
$frame_size = 5;
  
// Generates QR Code and Save as PNG
QRcode::png($item, $file, $ecc, $pixel_size, $frame_size);
  
// Displaying the stored QR code if you want
echo "<div><h3>Generated QR Code for {".$mainurl."} </h3><br><img src='".$file."' width='150'></div>";



    // echo "<script>alert(\"qrcode has been added.\")</script>";
    // echo "<script>window.location.href =\"registerqrcode.php\"</script>";
}
?>
   
    <?php include "footer.php"; ?>