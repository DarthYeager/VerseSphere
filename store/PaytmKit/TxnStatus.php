<?php
header("Pragma: no-cache");
header("Cache-Control: no-cache");
header("Expires: 0");
require_once("./lib/config_paytm.php");
require_once("./lib/encdec_paytm.php");
$ORDER_ID = "";
$requestParamList = array();
$responseParamList = array();
if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST["ORDER_ID"])) {
    $ORDER_ID = htmlspecialchars(trim($_POST["ORDER_ID"]));
    $requestParamList = array(
        "MID" => PAYTM_MERCHANT_MID,
        "ORDERID" => $ORDER_ID
    );
    $StatusCheckSum = getChecksumFromArray($requestParamList, PAYTM_MERCHANT_KEY);
    $requestParamList['CHECKSUMHASH'] = $StatusCheckSum;
    $responseParamList = getTxnStatusNew($requestParamList);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Transaction Status Query</title>
    <meta charset="UTF-8">
</head>
<body>
    <h2>Transaction Status Query</h2>
    <form method="post" action="">
        <table border="1" cellpadding="5" cellspacing="0">
            <tr>
                <td><label for="ORDER_ID">ORDER_ID: *</label></td>
                <td><input id="ORDER_ID" name="ORDER_ID" maxlength="30" size="30" autocomplete="off" value="<?php echo htmlspecialchars($ORDER_ID); ?>" required></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="Check Status"></td>
            </tr>
        </table>
    </form>

    <?php if (!empty($responseParamList)): ?>
        <h2>Response of Status Query:</h2>
        <table border="1" cellpadding="5" cellspacing="0">
            <tbody>
                <?php foreach ($responseParamList as $paramName => $paramValue): ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($paramName); ?></strong></td>
                    <td><?php echo htmlspecialchars($paramValue); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>