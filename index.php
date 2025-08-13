<?php
$loanamount = isset($_REQUEST['la']) ? $_REQUEST['la'] :0;
$reate_of_interest_start = isset($_REQUEST['rois']) ? $_REQUEST['rois'] :0;
$reate_of_interest_end = isset($_REQUEST['roie']) ? $_REQUEST['roie'] :0;
$tenure_start = isset($_REQUEST['ts']) ? $_REQUEST['ts'] :0; //years
$tenure_end = isset($_REQUEST['te']) ? $_REQUEST['te'] :0; //years

$table ="
<style>
table {
  font-family: arial, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

td, th {
  border: 1px solid #dddddd;
  text-align: left;
  padding: 8px;
}

tr:nth-child(even) {
  background-color: #dddddd;
}
</style>
<table>
	<tr>
		<th>S.No</th>
		<th>Loan Amount</th>
		<th>Loan Tenure (Years)</th>
		<th>Loan Interest Rate</th>
		<th>EMI</th>
		<th>Total Payment</th>
		<th>Total Interest Payment</th>
	</tr>";
$i=1;
for($tenure_i = $tenure_start;$tenure_i<=$tenure_end;$tenure_i++){
	for($reate_of_interest_tmp = $reate_of_interest_end ; $reate_of_interest_tmp >= $reate_of_interest_start ; $reate_of_interest_tmp=$reate_of_interest_tmp-0.1){
		$rate = (($reate_of_interest_tmp/100)/12); // Monthly interest rate
		$term = $tenure_i*12; // Term in months
		$emi = ceil($loanamount * $rate * (pow(1 + $rate, $term) / (pow(1 + $rate, $term) - 1)));
		$TotalPayment = $emi*12*$tenure_i;
		$TotalInterestPayment = $TotalPayment-$loanamount;
		$table.="
			<tr>
				<td>".$i."</td>
				<td>".$loanamount."</td>
				<td>".$tenure_i."</td>
				<td>".$reate_of_interest_tmp."</td>
				<td>".$emi."</td>
				<td>".$TotalPayment."</td>
				<td>".$TotalInterestPayment."</td>
			</tr>";
		$i++;
	}
}
$table.="</table>";
echo $table;
