<?php
	session_start();
	header("Pragma: no-cache");
	header("Cache-Control: no-cache");
	header("Expires: 0");
	require_once("./lib/config_paytm.php");
	require_once("./lib/encdec_paytm.php");
	if (!isset($_SESSION['payment_order'])) {
		die("Invalid access. Payment session not found.");
	}
	$orderData = $_SESSION['payment_order'];
	if (empty($orderData['ORDER_ID'])) {
		$orderData['ORDER_ID'] = 'ORD' . rand(10000, 99999999);
		$_SESSION['payment_order']['ORDER_ID'] = $orderData['ORDER_ID']; // Save back to session
	}
	$checkSum = "";
	$paramList = array();
	$paramList["MID"] = PAYTM_MERCHANT_MID;
	$paramList["ORDER_ID"] = $orderData['ORDER_ID'];
	$paramList["CUST_ID"] = $orderData['CUST_ID'];
	$paramList["INDUSTRY_TYPE_ID"] = "Retail";
	$paramList["CHANNEL_ID"] = "WEB";
	$paramList["TXN_AMOUNT"] = $orderData['TXN_AMOUNT'];
	$paramList["WEBSITE"] = PAYTM_MERCHANT_WEBSITE;
	$paramList["CALLBACK_URL"] = "http://localhost/PHP Projects/VerseSphere/store/PaytmKit/pgResponse.php";
	$paramList["MSISDN"] = $orderData['number'];
	$paramList["EMAIL"] = $orderData['email']; 
	$paramList["VERIFIED_BY"] = "EMAIL";
	$paramList["IS_USER_VERIFIED"] = "YES";
	$checkSum = getChecksumFromArray($paramList, PAYTM_MERCHANT_KEY);
?>
<html>
<head>
<title>Redirecting to Paytm...</title>
</head>
<body>
    <center><h1>Please do not refresh this page...</h1></center>
    <form method="post" action="<?php echo PAYTM_TXN_URL ?>" name="paytm_form">
        <?php
        foreach($paramList as $name => $value) {
            echo '<input type="hidden" name="' . htmlspecialchars($name) . '" value="' . htmlspecialchars($value) . '">';
        }
        ?>
        <input type="hidden" name="CHECKSUMHASH" value="<?php echo htmlspecialchars($checkSum); ?>">
    </form>
    <script type="text/javascript">
        document.paytm_form.submit();
    </script>
</body>
</html>