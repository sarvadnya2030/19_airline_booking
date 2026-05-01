<?php
$message = "";
$selectedSeats = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $selectedSeats = $_POST['seats'] ?? [];
    $name = $_POST['name'];
    $email = $_POST['email'];
    
    if (empty($selectedSeats)) {
        $message = "Please select at least one seat!";
    } else {
        $message = "Booking confirmed for " . count($selectedSeats) . " seat(s): " . implode(", ", $selectedSeats);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Airline Seat Booking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); min-height: 100vh; padding: 20px; }
        .main-card { background: white; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); max-width: 800px; margin: 0 auto; }
        .card-header-custom { background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); color: white; padding: 20px; border-radius: 15px 15px 0 0; }
        .seat { width: 40px; height: 40px; margin: 5px; border-radius: 5px; display: inline-block; cursor: pointer; text-align: center; line-height: 40px; font-weight: bold; }
        .seat-available { background: #28a745; color: white; }
        .seat-selected { background: #ffc107; color: black; }
        .seat-occupied { background: #dc3545; color: white; cursor: not-allowed; }
        .aisle { width: 30px; display: inline-block; }
    </style>
</head>
<body>
    <div class="main-card">
        <div class="card-header-custom">
            <h3 class="mb-1">✈️ Airline Seat Booking</h3>
            <p class="mb-0">Select your seats</p>
        </div>
        
        <div class="card-body">
            <?php if ($message): ?>
            <div class="alert alert-info"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="mb-4">
                    <h5>Select Seats (Click to select)</h5>
                    <div class="text-center mb-3">
                        <div class="badge bg-secondary p-2">Pilot</div>
                    </div>
                    
                    <?php
                    $rows = 5;
                    $cols = 6;
                    $seats = ['A', 'B', 'C', 'D', 'E', 'F'];
                    
                    for ($r = 1; $r <= $r; $r++) {
                        echo "<div class='text-center mb-2'>";
                        echo "<span class='badge bg-dark me-2'>Row $r</span>";
                        for ($c = 0; $c < $cols; $c++) {
                            $seatNum = $r . $seats[$c];
                            $occupied = (rand(1, 10) > 7); // Randomly occupy some seats
                            $class = $occupied ? 'seat-occupied' : 'seat-available';
                            echo "<input type='checkbox' name='seats[]' value='$seatNum' id='$seatNum' class='seat-input' style='display:none;'>";
                            echo "<label for='$seatNum' class='seat $class' onclick=\"toggleSeat(this)\">$seatNum</label>";
                            if ($c == 2) echo "<div class='aisle'></div>";
                        }
                        echo "</div>";
                    }
                    ?>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <input type="text" name="name" class="form-control" placeholder="Passenger Name" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <input type="email" name="email" class="form-control" placeholder="Email" required>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary w-100">Book Selected Seats</button>
            </form>
            
            <div class="mt-3">
                <span class="badge bg-success me-2">Available</span>
                <span class="badge bg-warning me-2">Selected</span>
                <span class="badge bg-danger me-2">Occupied</span>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSeat(element) {
            if (element.classList.contains('seat-occupied')) return;
            
            if (element.classList.contains('seat-available')) {
                element.classList.remove('seat-available');
                element.classList.add('seat-selected');
            } else if (element.classList.contains('seat-selected')) {
                element.classList.remove('seat-selected');
                element.classList.add('seat-available');
            }
        }
    </script>
</body>
</html>