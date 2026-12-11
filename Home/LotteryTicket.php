<?php 
include('../db.php');


$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Form se data lena
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $state = trim($_POST['state'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $amount = trim($_POST['amount'] ?? '');
    
    // Tickets ko string me convert karna
    $tickets = '';
    if (isset($_POST['tickets'])) {
        $tickets = is_array($_POST['tickets']) ? implode(', ', $_POST['tickets']) : $_POST['tickets'];
    }

    // Ticket count ke liye number nikalna (agar array hai toh count, warna commas ki ginti)
    if (isset($_POST['tickets']) && is_array($_POST['tickets'])) {
        $ticket_count = count($_POST['tickets']);
    } else {
        $ticket_count = !empty($_POST['tickets']) ? count(explode(',', $_POST['tickets'])) : 0;
    }

    if (!empty($name) && !empty($phone) && !empty($tickets)) {
        // INSERT QUERY
        $sql = "INSERT INTO bookings (name, email, city, state, phone, ticket, ticket_count, amount, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())";
        
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            // Yahan type definition "ssssssis" hai kyunki ticket_count ek integer (number) hai
            $stmt->bind_param("ssssssis", $name, $email, $city, $state, $phone, $tickets, $ticket_count, $amount);
            
            if ($stmt->execute()) {
                // Success hone par qr.php par redirect
                header("Location: qr.php?status=success");
                exit();
            } else {
                $message = "Error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $message = "Query preparation failed: " . $conn->error;
        }
    } else {
        $message = "Please fill in all required fields and select at least one ticket.";
    }
}
$conn->close();
?>


<!DOCTYPE html>
<html>

<!-- Mirrored from https://keralastatelotteries.site/Home/LotteryTicket.php by HTTrack Website Copier/3.x [XR&CO], Mon, 26 Oct 2026 18:22:24 GMT -->
<!-- Added by HTTrack --><meta http-equiv="content-type" content="text/html;charset=UTF-8" /><!-- /Added by HTTrack -->
<head>
<title>Kerala Lottery Booking</title>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" href="../../cdn.jsdelivr.net/npm/bootstrap%404.6.2/dist/css/bootstrap.min.css">
<script src="../../ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>

<style>
body{background:#1f2029;color:#fff}

.ticket-wrapper{
    max-height:250px;
    overflow-y:auto;
    border:1px solid #ccc;
    padding:8px;
    border-radius:6px;
    background:#f8f9fa;
}

.ticket-box{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:6px;
}

.ticket-box label{
    background:#353746;
    color:#fff;
    padding:6px 4px;
    border-radius:5px;
    cursor:pointer;
    font-size:13px;
    text-align:center;
    margin:0;
}

@media (min-width:768px){
    .ticket-box{
        grid-template-columns:repeat(6,1fr);
    }
}
</style>
</head>

<body>

<div class="container py-5">
<div class="card bg-light text-dark">
<div class="card-body">

<h4 class="text-center mb-3">🎟️ Kerala Lottery Ticket Booking</h4>

<form method="post">

<div class="form-row">
  <div class="form-group col-md-6">
    <label>Name</label>
    <input type="text" name="name" class="form-control" required>
  </div>
  <div class="form-group col-md-6">
    <label>Email</label>
    <input type="email" name="email" class="form-control" required>
  </div>
</div>

<div class="form-row">
  <div class="form-group col-md-4">
    <label>City</label>
    <input type="text" name="city" class="form-control" required>
  </div>
  <div class="form-group col-md-4">
    <label>State</label>
    <input type="text" name="state" class="form-control" required>
  </div>
  <div class="form-group col-md-4">
    <label>Phone</label>
    <input type="text" name="phone" class="form-control" required>
  </div>
</div>

<hr>
<h6>Select Tickets (₹50 each)</h6>

<div class="ticket-wrapper mb-3">
   <div id="randomTickets" class="ticket-box"></div>
</div>

<div class="form-row">
  <div class="form-group col-md-6">
    <label>Count</label>
    <input type="text" name="count" id="count" class="form-control" readonly>
  </div>
  <div class="form-group col-md-6">
    <label>Amount</label>
    <input type="text" name="amount" id="amount" class="form-control" readonly>
  </div>
</div>

<input type="hidden" name="tickets" id="tickets">

<div class="form-group">
  <label>
    <input type="checkbox" name="terms" value="yes" required>
    I accept terms & conditions
  </label>
</div>

<button type="submit" name="submit" class="btn btn-success btn-block">
Submit Booking
</button>

</form>

</div>
</div>
</div>

<script>
const price = 50;
let ticketsArr = [];

function generateTickets(){
  let nums = [];
  while(nums.length < 100){
    let n = Math.floor(590000 + Math.random()*100);
    let ticket = "KL" + n;
    if(!nums.includes(ticket)){
      nums.push(ticket);
    }
  }
  return nums;
}

function renderTickets(){
  const list = generateTickets();
  let html = "";
  list.forEach((t)=>{
    html += `<label>
      <input type="checkbox" class="ticketCheck" value="${t}"> ${t}
    </label>`;
  });
  document.getElementById("randomTickets").innerHTML = html;
}

renderTickets();

$(document).on("change",".ticketCheck",function(){
  ticketsArr = [];
  $(".ticketCheck:checked").each(function(){
    ticketsArr.push($(this).val());
  });

  let count = ticketsArr.length;
  let amount = count * price;

  $("#count").val(count);
  $("#amount").val(amount);
  $("#tickets").val(ticketsArr.join(", "));
});
</script>

</body>

<!-- Mirrored from https://keralastatelotteries.site/Home/LotteryTicket.php by HTTrack Website Copier/3.x [XR&CO], Mon, 26 Oct 2026 18:22:25 GMT -->
</html>