
     <?php
     // veteranminds.in/qr/qrcoderedirect.php?id=3
 if(isset($_GET['code'])){

 $code= $_GET['code'];

include "includes/config.php";


$retqrcode = mysqli_query(
        $con,
        "select tbl_qrcode.url,tbl_qrcode.mainurl,tbl_qrcode.id from tbl_qrcode where code='".$code."'"
    );
?>
        
                    <?php
$i = 1;
while (
    $rowqrcode = mysqli_fetch_array($retqrcode)
) { 
//echo $rowqrcode["mainurl"];die;
header("Location: ".$rowqrcode["mainurl"]);

                      }   }

?>
