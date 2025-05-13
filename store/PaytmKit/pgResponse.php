<?php
	header("Pragma: no-cache");
	header("Cache-Control: no-cache");
	header("Expires: 0");
	require_once("./lib/config_paytm.php");
	require_once("./lib/encdec_paytm.php");
	$paytmChecksum = "";
	$paramList = array();
	$isValidChecksum = "FALSE";
	$paramList = $_POST;
	$paytmChecksum = isset($_POST["CHECKSUMHASH"]) ? $_POST["CHECKSUMHASH"] : "";
	$isValidChecksum = verifychecksum_e($paramList, PAYTM_MERCHANT_KEY, $paytmChecksum); // Will return "TRUE" or "FALSE"
	if ($isValidChecksum == "TRUE") {
		echo "<b>Checksum matched. Transaction details are below:</b><br/><br/>";
		$orderId = $_POST["ORDERID"];
		$txnId = $_POST["TXNID"];
		$txnAmount = $_POST["TXNAMOUNT"];
		$txnStatus = $_POST["STATUS"];
		if ($txnStatus == "TXN_SUCCESS") {
			echo "<b>Transaction Status: Success ✅</b><br/>";
			$conn = mysqli_connect("localhost", "root", " ", "versesphere_db");
			if ($conn) {
				$orderIdSafe = mysqli_real_escape_string($conn, $orderId);
				$txnIdSafe = mysqli_real_escape_string($conn, $txnId);
				$txnAmountSafe = mysqli_real_escape_string($conn, $txnAmount);
				$result = mysqli_query($conn, "SELECT * FROM orders WHERE payment_order_id='$orderIdSafe'");
				if (mysqli_num_rows($result) > 0) {
					$row = mysqli_fetch_assoc($result);
					if ($row['amount'] == $txnAmountSafe) {
						mysqli_query($conn, "UPDATE orders SET payment_status='Paid', txn_id='$txnIdSafe' WHERE payment_order_id='$orderIdSafe'");
						echo "<br/>Order marked as paid in your database.";
					} else {
						echo "<br/>Amount mismatch. Please verify manually!";
					}
				} else {
					echo "<br/>Order ID not found in your database!";
				}
				mysqli_close($conn);
			} else {
				echo "<br/>Database connection failed!";
			}
		}
		else {
			echo "<b>Transaction Status: Failure ❌</b><br/>";
		}
		if (!empty($_POST)) {
			echo "<br/><b>All Received Parameters:</b><br/>";
			foreach ($_POST as $paramName => $paramValue) {
				echo "<br/>" . htmlspecialchars($paramName) . " = " . htmlspecialchars($paramValue);
			}
		}
	}
	else {
		echo "<b>Checksum mismatched ❌. Transaction is suspicious!</b>";
	}
?>