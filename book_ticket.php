<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'config/ensure_razorpay_columns.php';

if (!isLoggedIn()) {
    $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI']; 
    redirect('login.php');
}

$showtime_id = isset($_GET['showtime_id']) ? (int)$_GET['showtime_id'] : 0;

// Fetch Showtime details
$sql = "SELECT st.*, m.title as movie_title, t.name as theatre_name, s.screen_name, s.total_seats, s.id as screen_id
        FROM showtimes st 
        JOIN movies m ON st.movie_id = m.id 
        JOIN screens s ON st.screen_id = s.id 
        JOIN theatres t ON s.theatre_id = t.id 
        WHERE st.id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$showtime_id]);
$showtime = $stmt->fetch();

if (!$showtime) {
    die("Invalid Showtime");
}

// Fetch Already Booked Seats
$booked_sql = "SELECT bs.seat_number 
               FROM booking_seats bs 
               JOIN bookings b ON bs.booking_id = b.id 
               WHERE b.showtime_id = ? AND b.status = 'confirmed'";
$booked_stmt = $pdo->prepare($booked_sql);
$booked_stmt->execute([$showtime_id]);
$booked_seats = $booked_stmt->fetchAll(PDO::FETCH_COLUMN);

require_once 'includes/header.php'; 
?>

<div class="container mt-4">
    <h2>Book Tickets: <?php echo htmlspecialchars($showtime['movie_title']); ?></h2>
    <p class="lead">
        <?php echo htmlspecialchars($showtime['theatre_name']); ?> | 
        <?php echo htmlspecialchars($showtime['screen_name']); ?> | 
        <?php echo date('D, d M Y h:i A', strtotime($showtime['show_date'] . ' ' . $showtime['show_time'])); ?>
    </p>

    <div class="row">
        <div class="col-md-8">
            <div class="card border-0 shadow">
                <div class="card-body text-center p-5">
                    <div class="screen-display">SCREEN</div>
                    
                    <div class="seats-container mt-5">
                        <?php 
                        $total_seats = $showtime['total_seats'];
                        // Assume 10 seats per row for layout
                        $seats_per_row = 10;
                        $rows = ceil($total_seats / $seats_per_row);
                        
                        echo '<form id="booking-form" action="process_booking.php" method="POST">';
                        echo '<input type="hidden" name="showtime_id" value="' . $showtime_id . '">';
                        echo '<input type="hidden" name="ticket_price" id="ticket-price" value="' . $showtime['ticket_price'] . '">';
                        
                        for ($r = 1; $r <= $rows; $r++) {
                            echo '<div class="seat-row mb-2">';
                            // Row Label (A, B, C...)
                            echo '<span class="me-2 fw-bold" style="width: 20px; display:inline-block;">' . chr(64 + $r) . '</span>';
                            
                            for ($c = 1; $c <= $seats_per_row; $c++) {
                                $seat_num = chr(64 + $r) . $c; // e.g. A1, A2
                                $seat_index = ($r - 1) * $seats_per_row + $c;
                                
                                if ($seat_index > $total_seats) break;
                                
                                $is_booked = in_array($seat_num, $booked_seats);
                                $class = $is_booked ? 'seat occupied' : 'seat available';
                                $disabled = $is_booked ? 'disabled' : '';
                                $onclick = $is_booked ? '' : 'onclick="toggleSeat(this, \'' . $seat_num . '\')"';
                                
                                echo "<div class='$class' data-seat='$seat_num' $onclick>$c</div>";
                            }
                            echo '</div>';
                        }
                        
                        // Hidden input to store selected seats
                        echo '<input type="hidden" name="selected_seats" id="selected-seats-input">';
                        echo '</form>';
                        ?>
                    </div>
                    
                    <div class="mt-4 d-flex justify-content-center gap-4">
                        <div class="legend-item"><div class="seat available"></div> Available</div>
                        <div class="legend-item"><div class="seat selected"></div> Selected</div>
                        <div class="legend-item"><div class="seat occupied"></div> Occupied</div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card shadow border-0">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0">Booking Summary</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted d-block">Movie</small>
                        <h5 class="fw-bold"><?php echo htmlspecialchars($showtime['movie_title']); ?></h5>
                    </div>
                    <p><strong>Theatre:</strong> <?php echo htmlspecialchars($showtime['theatre_name']); ?></p>
                    <p><strong>Showtime:</strong> <?php echo date('h:i A', strtotime($showtime['show_time'])); ?></p>
                    <hr>
                    <p><strong>Selected Seats:</strong> <span id="selected-seats-display">None</span></p>
                    <p><strong>Price per Ticket:</strong> ₹<?php echo number_format($showtime['ticket_price'], 2); ?></p>
                    <h4 class="mt-3">Total: ₹<span id="total-price">0.00</span></h4>
                    
                    <!-- Hidden inputs for Razorpay submission -->
                    <form id="razorpay-form" action="process_booking.php" method="POST">
                        <input type="hidden" name="showtime_id" value="<?php echo $showtime_id; ?>">
                        <input type="hidden" name="selected_seats" id="hidden-selected-seats">
                        <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
                        <input type="hidden" name="razorpay_order_id" id="razorpay_order_id">
                        <input type="hidden" name="razorpay_signature" id="razorpay_signature">
                    </form>

                    <button class="btn btn-success w-100 mt-3" onclick="startPayment()" id="book-btn" disabled>Pay & Confirm Booking</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    const selectedSeats = [];
    const ticketPrice = <?php echo $showtime['ticket_price']; ?>;

    function toggleSeat(element, seatNum) {
        if (element.classList.contains('occupied')) return;
        
        if (element.classList.contains('selected')) {
            element.classList.remove('selected');
            const index = selectedSeats.indexOf(seatNum);
            if (index > -1) selectedSeats.splice(index, 1);
        } else {
            element.classList.add('selected');
            selectedSeats.push(seatNum);
        }
        
        updateSummary();
    }

    function updateSummary() {
        const seatsDisplay = document.getElementById('selected-seats-display');
        const priceDisplay = document.getElementById('total-price');
        const hiddenInput = document.getElementById('hidden-selected-seats');
        const btn = document.getElementById('book-btn');
        
        if (selectedSeats.length > 0) {
            seatsDisplay.textContent = selectedSeats.join(', ');
            priceDisplay.textContent = (selectedSeats.length * ticketPrice).toFixed(2);
            hiddenInput.value = selectedSeats.join(',');
            btn.disabled = false;
        } else {
            seatsDisplay.textContent = 'None';
            priceDisplay.textContent = '0.00';
            hiddenInput.value = '';
            btn.disabled = true;
        }
    }

    function startPayment() {
        const btn = document.getElementById('book-btn');
        btn.disabled = true;
        btn.innerText = "Processing...";

        // Create Order via AJAX
        fetch('create_razorpay_order.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                showtime_id: <?php echo $showtime_id; ?>,
                selected_seats: document.getElementById('hidden-selected-seats').value
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                alert(data.error);
                btn.disabled = false;
                btn.innerText = "Pay & Confirm Booking";
                return;
            }

            var options = {
                "key": "<?php echo 'rzp_live_SJeCqE8D6s8tuQ'; ?>", 
                "amount": data.amount,
                "currency": "INR",
                "name": "CinemaBooking",
                "description": "Ticket Booking",
                "order_id": data.order_id, 
                "handler": function (response){
                    document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
                    document.getElementById('razorpay_order_id').value = response.razorpay_order_id;
                    document.getElementById('razorpay_signature').value = response.razorpay_signature;
                    document.getElementById('razorpay-form').submit();
                },
                "prefill": {
                    "name": "<?php echo $_SESSION['user_name']; ?>",
                    "email": "user@example.com"
                },
                "theme": {
                    "color": "#e50914"
                }
            };
            var rzp1 = new Razorpay(options);
            rzp1.on('payment.failed', function (response){
                alert("Payment Failed: " + response.error.description);
                btn.disabled = false;
                btn.innerText = "Pay & Confirm Booking";
            });
            rzp1.open();
        })
        .catch(error => {
            console.error('Error:', error);
            btn.disabled = false;
            btn.innerText = "Pay & Confirm Booking";
            alert("Something went wrong. Please try again.");
        });
    }
</script>

<?php require_once 'includes/footer.php'; ?>