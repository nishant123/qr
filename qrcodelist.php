<?php include "header.php";
include "includes/config.php";
if (isset($_GET["del"])) {

    $deleteid = $_GET["del"];
    $retdelqrcode = mysqli_query(
        $con,
        "delete from tbl_qrcode where id=" . $deleteid
    );
    ?>
    <script>
        alert("qrcode has been deleted.")
    </script>
    <script>
        window.location.href ="qrcodelist.php"
    </script>
    <?php
}
if (isset($_POST["search"])) {
    $deleteid = $_GET["del"];
    $retqrcode = mysqli_query(
        $con,
        "select tbl_qrcode.url,tbl_qrcode.mainurl,tbl_qrcode.id from tbl_qrcode "
    );
}
$retqrcode = mysqli_query(
        $con,
        "select tbl_qrcode.url,tbl_qrcode.mainurl,tbl_qrcode.id from tbl_qrcode "
    );
?>
        <form method="post" action="" name="frm1">
            <input type="text" placeholder="search" name="search" id="search" value="" />
            <input type="submit" value="Search" placeholder="search" name="searchbtn" />
        </form>
        <form method="post" action="qrcodelist.php" name="frm1">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <td><a href="registerqrcode.php">Add</a></td>
                    </tr>
                    <tr class="tblcls">
                        <th scope="col">Select</th>
                        <th scope="col">#</th>
                        <th scope="col">Url</th>
                        <th scope="col">Mainurl</th>
                        <th scope="col"></th>
                        <th scope="col"></th>
                        <th scope='col'>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
$i = 1;
while (
    $rowqrcode = mysqli_fetch_array($retqrcode)
) { ?>
                        <tr>
                            <td scope="row">
                                <input type="checkbox" value="<?php echo $rowqrcode["id"]; ?>" name="qrcodechk[]" id="qrcodechk[]" />
                            </td>
                            <td scope="row">
                                <?php echo $i; ?>
                            </td>
                            <td>
                                <?php echo $rowqrcode[
    "url"
]; ?>
                            </td>
                            <td>
                                <?php echo $rowqrcode[
    "mainurl"
]; ?>
                            </td>
                            <td>
                                <?php echo $rowqrcode["id"]; ?>
                            </td>
                           
                            <td><a href="?del=<?php echo $rowqrcode["id"]; ?>">Delete</a> | <a href="viewqrcode.php?id=<?php echo $rowqrcode["id"]; ?>">View</a></td>
                        </tr>
                        <?php $i = $i + 1;}
?>


                </tbody>
            </table>
        </form>
        <?php include "footer.php"; ?>