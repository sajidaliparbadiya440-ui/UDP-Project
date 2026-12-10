<?php
/**
 * Ticket Booking Form and Processing with Cinema Seat Selection & Tier Pricing
 * Ticket Booking System - College Project
 */

require_once '../config/database.php';
require_once '../config/session.php';
require_once '../includes/functions.php';

// Access guard
requireLogin();

$eventId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($eventId <= 0) {
    setFlashMessage('error', 'Select an event to book tickets.');
    header('Location: ' . SITE_URL . '/user/events.php');
    exit();
}

// Fetch event details
$query = "SELECT e.*, v.name as venue_name, v.location as venue_location 
          FROM events e 
          LEFT JOIN venues v ON e.venue_id = v.id 
          WHERE e.id = ? AND e.status = 'active' LIMIT 1";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $eventId);
$stmt->execute();
$eventResult = $stmt->get_result();

if ($eventResult->num_rows === 0) {
    setFlashMessage('error', 'Event is unavailable for booking.');
    header('Location: ' . SITE_URL . '/user/events.php');
    exit();
}

$event = $eventResult->fetch_assoc();
$availableSeats = (int)$event['available_seats'];

if ($availableSeats <= 0) {
    setFlashMessage('error', 'Sorry, tickets for this event are sold out.');
    header('Location: event_detail.php?id=' . $eventId);
    exit();
}

$userId = getCurrentUserId();
$maxTicketsAllowed = min(8, $availableSeats);

// Calculate tiered prices based on event's base price
$basePrice = (float)$event['price'];
$vipPrice = round($basePrice * 1.4);          // VIP Recliner: +40%
$primePrice = round($basePrice);              // Prime: Base Price
$classicPrice = max(50, round($basePrice * 0.8)); // Classic: 20% discount (min Rs 50)

// Helper function to identify tier from seat code
function getSeatInfo($seatCode, $vipPrice, $primePrice, $classicPrice) {
    $row = strtoupper(substr(trim($seatCode), 0, 1));
    if (in_array($row, ['A', 'B'])) {
        return ['tier' => 'VIP Recliner', 'price' => $vipPrice, 'code' => 'vip'];
    } elseif (in_array($row, ['C', 'D', 'E', 'F'])) {
        return ['tier' => 'Prime', 'price' => $primePrice, 'code' => 'prime'];
    } elseif (in_array($row, ['G', 'H'])) {
        return ['tier' => 'Classic', 'price' => $classicPrice, 'code' => 'classic'];
    }
    return null;
}

// Process booking post form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF Check
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        setFlashMessage('error', 'Security check failed. Please try again.');
        header('Location: book_ticket.php?id=' . $eventId);
        exit();
    }

    $rawSeats = isset($_POST['selected_seats']) ? trim($_POST['selected_seats']) : '';
    if (empty($rawSeats)) {
        setFlashMessage('error', 'Please click on the interactive seat map to select your seats.');
        header('Location: book_ticket.php?id=' . $eventId);
        exit();
    }

    $seatsArray = array_map('trim', explode(',', $rawSeats));
    $validSeats = [];
    foreach ($seatsArray as $seat) {
        if (preg_match('/^[A-H]([1-9]|10)$/i', $seat)) {
            $validSeats[] = strtoupper($seat);
        }
    }
    $validSeats = array_values(array_unique($validSeats));
    $numTickets = count($validSeats);

    if ($numTickets < 1) {
        setFlashMessage('error', 'No valid seats selected. Please choose your seats.');
        header('Location: book_ticket.php?id=' . $eventId);
        exit();
    }

    if ($numTickets > $maxTicketsAllowed) {
        setFlashMessage('error', "You can select a maximum of {$maxTicketsAllowed} tickets at a time.");
        header('Location: book_ticket.php?id=' . $eventId);
        exit();
    }

    $paymentMethod = isset($_POST['payment_method']) ? sanitize($_POST['payment_method']) : '';
    if (empty($paymentMethod) || !in_array($paymentMethod, ['card', 'upi', 'netbanking'])) {
        setFlashMessage('error', 'Please choose a valid simulated payment method.');
        header('Location: book_ticket.php?id=' . $eventId);
        exit();
    }

    // Authoritative server-side price calculation
    $totalAmount = 0.0;
    foreach ($validSeats as $seat) {
        $info = getSeatInfo($seat, $vipPrice, $primePrice, $classicPrice);
        if ($info) {
            $totalAmount += (float)$info['price'];
        } else {
            $totalAmount += $basePrice;
        }
    }

    // Begin atomic database transaction
    $conn->begin_transaction();

    try {
        // Double check seat availability and lock event row
        $lockQuery = "SELECT available_seats FROM events WHERE id = ? FOR UPDATE";
        $lockStmt = $conn->prepare($lockQuery);
        $lockStmt->bind_param("i", $eventId);
        $lockStmt->execute();
        $freshSeats = (int)$lockStmt->get_result()->fetch_assoc()['available_seats'];

        if ($freshSeats < $numTickets) {
            throw new Exception("Insufficient tickets available. Only {$freshSeats} left.");
        }

        // Verify none of the selected seats have already been booked
        $occupiedQuery = "SELECT seats FROM bookings WHERE event_id = ? AND status = 'confirmed' AND seats IS NOT NULL FOR UPDATE";
        $occStmt = $conn->prepare($occupiedQuery);
        $occStmt->bind_param("i", $eventId);
        $occStmt->execute();
        $occResult = $occStmt->get_result();
        
        $alreadyBooked = [];
        while ($occRow = $occResult->fetch_assoc()) {
            foreach (explode(',', $occRow['seats']) as $s) {
                $trimmed = trim(strtoupper($s));
                if ($trimmed !== '') {
                    $alreadyBooked[] = $trimmed;
                }
            }
        }

        $collision = array_intersect($validSeats, $alreadyBooked);
        if (!empty($collision)) {
            throw new Exception("Seat(s) " . implode(', ', $collision) . " were just reserved by another user. Please choose other seats.");
        }

        // Deduct ticket capacity
        $updateQuery = "UPDATE events SET available_seats = available_seats - ? WHERE id = ?";
        $updateStmt = $conn->prepare($updateQuery);
        $updateStmt->bind_param("ii", $numTickets, $eventId);
        $updateStmt->execute();

        // Save booking with seat numbers
        $bookingRef = generateBookingRef();
        $bookingStatus = 'confirmed';
        $seatsString = implode(', ', $validSeats);
        
        $bookingQuery = "INSERT INTO bookings (booking_ref, user_id, event_id, num_tickets, seats, total_amount, status) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $bookingStmt = $conn->prepare($bookingQuery);
        $bookingStmt->bind_param("siiisds", $bookingRef, $userId, $eventId, $numTickets, $seatsString, $totalAmount, $bookingStatus);
        $bookingStmt->execute();
        $bookingId = $conn->insert_id;

        // Create simulated payment record
        $paymentStatus = 'success';
        $transactionId = generateTransactionId($paymentMethod);
        
        $paymentQuery = "INSERT INTO payments (booking_id, amount, method, status, transaction_id) VALUES (?, ?, ?, ?, ?)";
        $paymentStmt = $conn->prepare($paymentQuery);
        $paymentStmt->bind_param("idsss", $bookingId, $totalAmount, $paymentMethod, $paymentStatus, $transactionId);
        $paymentStmt->execute();

        // Commit transaction
        $conn->commit();

        setFlashMessage('success', 'Seats booked successfully! Your e-ticket is ready.');
        header('Location: booking_confirm.php?ref=' . $bookingRef);
        exit();

    } catch (Exception $e) {
        $conn->rollback();
        setFlashMessage('error', 'Booking failed: ' . $e->getMessage());
        header('Location: book_ticket.php?id=' . $eventId);
        exit();
    }
}

// Fetch occupied seats for display
$occupiedSeats = [];
$seatStmt = $conn->prepare("SELECT seats FROM bookings WHERE event_id = ? AND status = 'confirmed' AND seats IS NOT NULL AND seats != ''");
$seatStmt->bind_param("i", $eventId);
$seatStmt->execute();
$seatRes = $seatStmt->get_result();
while ($row = $seatRes->fetch_assoc()) {
    $parts = explode(',', $row['seats']);
    foreach ($parts as $p) {
        $p = trim(strtoupper($p));
        if ($p !== '') {
            $occupiedSeats[] = $p;
        }
    }
}
$occupiedSeats = array_values(array_unique($occupiedSeats));

$pageTitle = 'Select Movie Seats - ' . $event['title'];
require_once '../includes/header.php';
?>

<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <div class="page-header-content animate-fadeIn">
            <h1>Select Seats & Book</h1>
            <div class="breadcrumb">
                <a href="<?php echo SITE_URL; ?>">Home</a>
                <i class="fas fa-chevron-right"></i>
                <a href="events.php">Movies & Shows</a>
                <i class="fas fa-chevron-right"></i>
                <span>Seat Selection</span>
            </div>
        </div>
    </div>
</div>

<section class="booking-section">
    <div class="container">
        <!-- Step indicators -->
        <div class="booking-steps animate-fadeInUp">
            <div class="booking-step active">
                <span class="booking-step-number">1</span>
                <span>Select Seats & Tier</span>
            </div>
            <div class="booking-step">
                <span class="booking-step-number">2</span>
                <span>Simulated Payment</span>
            </div>
            <div class="booking-step">
                <span class="booking-step-number">3</span>
                <span>E-Ticket</span>
            </div>
        </div>

        <div class="seat-booking-layout">
            <!-- Left Side: Interactive Cinema Seat Grid -->
            <div class="seat-map-card animate-fadeInUp">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px; flex-wrap: wrap; gap: 10px;">
                    <div>
                        <h2 style="font-size: 1.4rem; margin-bottom: 4px; display: flex; align-items: center; gap: 10px;">
                            <i class="fas fa-couch" style="color: var(--primary-light);"></i>
                            Cinema Seat Layout
                        </h2>
                        <p style="color: var(--text-secondary); font-size: 0.85rem;">Click on available seats to select. Max <?php echo $maxTicketsAllowed; ?> seats per transaction.</p>
                    </div>
                    <div style="text-align: right;">
                        <span class="badge badge-success"><i class="fas fa-door-open"></i> Hall Active</span>
                    </div>
                </div>

                <!-- Cinema Curved Screen -->
                <div class="cinema-screen-container">
                    <div class="cinema-screen"></div>
                    <div class="screen-text"><i class="fas fa-tv"></i> ALL EYES THIS WAY (CINEMA SCREEN)</div>
                </div>

                <!-- Legend Bar -->
                <div class="seat-legend">
                    <div class="legend-item">
                        <span class="legend-sample available-vip"></span>
                        <span>VIP (<?php echo formatCurrency($vipPrice); ?>)</span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-sample available-prime"></span>
                        <span>Prime (<?php echo formatCurrency($primePrice); ?>)</span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-sample available-classic"></span>
                        <span>Classic (<?php echo formatCurrency($classicPrice); ?>)</span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-sample selected"></span>
                        <span>Selected</span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-sample occupied"></span>
                        <span>Sold / Occupied</span>
                    </div>
                </div>

                <!-- Seat Map Container -->
                <div class="seat-grid-container">
                    <?php
                    // Define Cinema Tiers and Rows
                    $tiers = [
                        [
                            'name' => 'VIP Recliner Tier',
                            'class' => 'tier-vip',
                            'seatClass' => 'seat-vip',
                            'price' => $vipPrice,
                            'description' => 'Plush Luxury Recliners (Extra Legroom & Recline)',
                            'rows' => ['A', 'B']
                        ],
                        [
                            'name' => 'Prime / Executive Tier',
                            'class' => 'tier-prime',
                            'seatClass' => 'seat-prime',
                            'price' => $primePrice,
                            'description' => 'Optimal Audio & Center Screen Angle',
                            'rows' => ['C', 'D', 'E', 'F']
                        ],
                        [
                            'name' => 'Classic / Value Tier',
                            'class' => 'tier-classic',
                            'seatClass' => 'seat-classic',
                            'price' => $classicPrice,
                            'description' => 'Standard Front Theatre Rows',
                            'rows' => ['G', 'H']
                        ]
                    ];

                    foreach ($tiers as $tier):
                    ?>
                        <div class="tier-section <?php echo $tier['class']; ?>">
                            <div class="tier-section-header">
                                <div>
                                    <strong><?php echo $tier['name']; ?></strong>
                                    <span style="font-size: 0.72rem; opacity: 0.8; margin-left: 8px;">(<?php echo $tier['description']; ?>)</span>
                                </div>
                                <div style="font-size: 0.9rem; font-weight: 700;">
                                    <?php echo formatCurrency($tier['price']); ?>
                                </div>
                            </div>

                            <div class="tier-rows">
                                <?php foreach ($tier['rows'] as $rowLetter): ?>
                                    <div class="seat-row">
                                        <span class="row-label"><?php echo $rowLetter; ?></span>

                                        <!-- Left Aisle (Seats 1-5) -->
                                        <div class="seat-cluster">
                                            <?php for ($num = 1; $num <= 5; $num++): 
                                                $seatId = $rowLetter . $num;
                                                $isOccupied = in_array($seatId, $occupiedSeats);
                                            ?>
                                                <button type="button" 
                                                        class="seat-btn <?php echo $tier['seatClass']; ?> <?php echo $isOccupied ? 'occupied' : 'available'; ?>"
                                                        data-seat="<?php echo $seatId; ?>"
                                                        data-row="<?php echo $rowLetter; ?>"
                                                        data-num="<?php echo $num; ?>"
                                                        data-tier="<?php echo $tier['name']; ?>"
                                                        data-price="<?php echo $tier['price']; ?>"
                                                        <?php echo $isOccupied ? 'disabled title="Seat ' . $seatId . ' is already booked"' : 'title="Row ' . $rowLetter . ' Seat ' . $num . ' - ' . formatCurrency($tier['price']) . '"'; ?>>
                                                    <?php echo $num; ?>
                                                </button>
                                            <?php endfor; ?>
                                        </div>

                                        <!-- Center Walkway -->
                                        <span class="aisle-walkway"><i class="fas fa-chevron-down"></i></span>

                                        <!-- Right Aisle (Seats 6-10) -->
                                        <div class="seat-cluster">
                                            <?php for ($num = 6; $num <= 10; $num++): 
                                                $seatId = $rowLetter . $num;
                                                $isOccupied = in_array($seatId, $occupiedSeats);
                                            ?>
                                                <button type="button" 
                                                        class="seat-btn <?php echo $tier['seatClass']; ?> <?php echo $isOccupied ? 'occupied' : 'available'; ?>"
                                                        data-seat="<?php echo $seatId; ?>"
                                                        data-row="<?php echo $rowLetter; ?>"
                                                        data-num="<?php echo $num; ?>"
                                                        data-tier="<?php echo $tier['name']; ?>"
                                                        data-price="<?php echo $tier['price']; ?>"
                                                        <?php echo $isOccupied ? 'disabled title="Seat ' . $seatId . ' is already booked"' : 'title="Row ' . $rowLetter . ' Seat ' . $num . ' - ' . formatCurrency($tier['price']) . '"'; ?>>
                                                    <?php echo $num; ?>
                                                </button>
                                            <?php endfor; ?>
                                        </div>

                                        <span class="row-label"><?php echo $rowLetter; ?></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Right Side: Booking Summary & Payment Form -->
            <div class="booking-card animate-fadeInUp" style="animation-delay: 0.1s;">
                <h3 style="font-size: 1.2rem; margin-bottom: 6px; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-film" style="color: var(--primary-light);"></i>
                    <?php echo htmlspecialchars($event['title']); ?>
                </h3>
                <p style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 20px;">
                    <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($event['venue_name']); ?> | 
                    <i class="fas fa-calendar-day"></i> <?php echo formatDate($event['event_date']); ?> | 
                    <i class="fas fa-clock"></i> <?php echo formatTime($event['event_time']); ?>
                </p>

                <form action="" method="POST" id="seatBookingForm">
                    <?php echo csrfField(); ?>

                    <!-- Selected Seats Display Box -->
                    <div class="form-group" style="margin-bottom: 18px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                            <label class="form-label" style="margin-bottom: 0;">Selected Seats (<span id="seatCountBadge">0</span>)</label>
                            <span id="seatLimitText" style="font-size: 0.75rem; color: var(--text-muted);">Max <?php echo $maxTicketsAllowed; ?></span>
                        </div>
                        <div class="selected-chips-box" id="selectedChipsContainer">
                            <span style="font-size: 0.8rem; color: var(--text-muted);" id="noSeatsNotice">No seats chosen yet. Click seats on the map.</span>
                        </div>
                    </div>

                    <!-- Hidden inputs submitted with the form -->
                    <input type="hidden" name="selected_seats" id="selectedSeatsInput" value="">
                    <input type="hidden" name="num_tickets" id="numTicketsInput" value="0">
                    <input type="hidden" name="total_amount" id="totalAmountHidden" value="0">

                    <!-- Tier Price Summary Table -->
                    <div class="order-summary" style="margin-top: 15px; margin-bottom: 22px;">
                        <div class="summary-row" id="vipSummaryRow" style="display: none;">
                            <span>VIP Recliner (<span id="vipCount">0</span>x)</span>
                            <span id="vipSum">₹0.00</span>
                        </div>
                        <div class="summary-row" id="primeSummaryRow" style="display: none;">
                            <span>Prime (<span id="primeCount">0</span>x)</span>
                            <span id="primeSum">₹0.00</span>
                        </div>
                        <div class="summary-row" id="classicSummaryRow" style="display: none;">
                            <span>Classic (<span id="classicCount">0</span>x)</span>
                            <span id="classicSum">₹0.00</span>
                        </div>
                        <div class="summary-row">
                            <span>Convenience Fee</span>
                            <span style="color: var(--accent-green);">FREE (College Project)</span>
                        </div>
                        <div class="summary-row total">
                            <span>Total Payable Amount</span>
                            <span class="amount" id="finalTotalDisplay">₹0.00</span>
                        </div>
                    </div>

                    <!-- Simulated Payment Selection -->
                    <div class="form-group" style="border-top: 1px solid var(--border-light); padding-top: 18px;">
                        <label class="form-label" style="font-size: 0.95rem; margin-bottom: 6px;">Simulated Payment Mode</label>
                        <p style="font-size: 0.8rem; color: var(--text-muted); margin-bottom: 12px;">Select payment mode for instant verification.</p>
                        
                        <div class="payment-methods">
                            <div class="payment-method selected">
                                <input type="radio" name="payment_method" id="payCard" value="card" checked required>
                                <i class="fas fa-credit-card"></i>
                                <span>Card</span>
                            </div>
                            
                            <div class="payment-method">
                                <input type="radio" name="payment_method" id="payUPI" value="upi" required>
                                <i class="fas fa-mobile-alt"></i>
                                <span>UPI</span>
                            </div>

                            <div class="payment-method">
                                <input type="radio" name="payment_method" id="payNet" value="netbanking" required>
                                <i class="fas fa-university"></i>
                                <span>NetBank</span>
                            </div>
                        </div>
                    </div>

                    <!-- Submit action -->
                    <button type="submit" id="bookSubmitBtn" class="btn btn-primary btn-block btn-lg" style="margin-top: 25px;" disabled>
                        <i class="fas fa-lock"></i> Select Seats to Proceed
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Loading simulation overlay -->
<div class="loading-overlay" id="loadingOverlay">
    <div class="spinner"></div>
    <div class="loading-text">Reserving your seats & generating e-ticket...</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const maxAllowed = <?php echo $maxTicketsAllowed; ?>;
    const selectedSeats = new Map(); // seatCode -> { tier, price }
    
    const seatButtons = document.querySelectorAll('.seat-btn:not(.occupied)');
    const selectedChipsContainer = document.getElementById('selectedChipsContainer');
    const noSeatsNotice = document.getElementById('noSeatsNotice');
    const seatCountBadge = document.getElementById('seatCountBadge');
    const selectedSeatsInput = document.getElementById('selectedSeatsInput');
    const numTicketsInput = document.getElementById('numTicketsInput');
    const totalAmountHidden = document.getElementById('totalAmountHidden');
    const finalTotalDisplay = document.getElementById('finalTotalDisplay');
    const bookSubmitBtn = document.getElementById('bookSubmitBtn');

    // Tier summary elements
    const vipRow = document.getElementById('vipSummaryRow');
    const vipCount = document.getElementById('vipCount');
    const vipSum = document.getElementById('vipSum');

    const primeRow = document.getElementById('primeSummaryRow');
    const primeCount = document.getElementById('primeCount');
    const primeSum = document.getElementById('primeSum');

    const classicRow = document.getElementById('classicSummaryRow');
    const classicCount = document.getElementById('classicCount');
    const classicSum = document.getElementById('classicSum');

    function updateSeatUI() {
        const count = selectedSeats.size;
        seatCountBadge.textContent = count;
        numTicketsInput.value = count;

        if (count === 0) {
            noSeatsNotice.style.display = 'inline';
            selectedChipsContainer.querySelectorAll('.selected-seat-chip').forEach(el => el.remove());
            selectedSeatsInput.value = '';
            totalAmountHidden.value = '0';
            finalTotalDisplay.textContent = '₹0.00';
            
            vipRow.style.display = 'none';
            primeRow.style.display = 'none';
            classicRow.style.display = 'none';

            bookSubmitBtn.disabled = true;
            bookSubmitBtn.innerHTML = '<i class="fas fa-lock"></i> Select Seats to Proceed';
            return;
        }

        noSeatsNotice.style.display = 'none';
        
        // Render chips
        selectedChipsContainer.querySelectorAll('.selected-seat-chip').forEach(el => el.remove());
        const seatKeys = Array.from(selectedSeats.keys()).sort();
        selectedSeatsInput.value = seatKeys.join(', ');

        let total = 0;
        let vCount = 0, vTotal = 0;
        let pCount = 0, pTotal = 0;
        let cCount = 0, cTotal = 0;

        seatKeys.forEach(code => {
            const data = selectedSeats.get(code);
            total += data.price;

            const row = code.charAt(0);
            if (row === 'A' || row === 'B') {
                vCount++;
                vTotal += data.price;
            } else if (row === 'C' || row === 'D' || row === 'E' || row === 'F') {
                pCount++;
                pTotal += data.price;
            } else {
                cCount++;
                cTotal += data.price;
            }

            const chip = document.createElement('span');
            chip.className = 'selected-seat-chip';
            chip.innerHTML = `<strong>${code}</strong> <span class="chip-tier">(${data.tier.split(' ')[0]} - ₹${data.price})</span> <i class="fas fa-times chip-remove" title="Remove seat"></i>`;
            
            chip.querySelector('.chip-remove').addEventListener('click', (e) => {
                e.stopPropagation();
                toggleSeat(code);
            });

            selectedChipsContainer.appendChild(chip);
        });

        // Update Tier breakdown
        if (vCount > 0) {
            vipRow.style.display = 'flex';
            vipCount.textContent = vCount;
            vipSum.textContent = '₹' + vTotal.toFixed(2);
        } else {
            vipRow.style.display = 'none';
        }

        if (pCount > 0) {
            primeRow.style.display = 'flex';
            primeCount.textContent = pCount;
            primeSum.textContent = '₹' + pTotal.toFixed(2);
        } else {
            primeRow.style.display = 'none';
        }

        if (cCount > 0) {
            classicRow.style.display = 'flex';
            classicCount.textContent = cCount;
            classicSum.textContent = '₹' + cTotal.toFixed(2);
        } else {
            classicRow.style.display = 'none';
        }

        totalAmountHidden.value = total.toFixed(2);
        finalTotalDisplay.textContent = '₹' + total.toFixed(2);

        bookSubmitBtn.disabled = false;
        bookSubmitBtn.innerHTML = `<i class="fas fa-lock"></i> Authorize & Book ${count} Ticket(s) (₹${total.toFixed(2)})`;
    }

    function toggleSeat(seatCode) {
        const btn = document.querySelector(`.seat-btn[data-seat="${seatCode}"]`);
        if (!btn || btn.classList.contains('occupied')) return;

        if (selectedSeats.has(seatCode)) {
            selectedSeats.delete(seatCode);
            btn.classList.remove('selected');
        } else {
            if (selectedSeats.size >= maxAllowed) {
                alert(`You can select a maximum of ${maxAllowed} seats per booking.`);
                return;
            }
            const price = parseFloat(btn.getAttribute('data-price') || 0);
            const tier = btn.getAttribute('data-tier') || '';
            selectedSeats.set(seatCode, { tier, price });
            btn.classList.add('selected');
        }

        updateSeatUI();
    }

    // Attach click listeners to all available seat buttons
    seatButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const seatCode = this.getAttribute('data-seat');
            toggleSeat(seatCode);
        });
    });

    // Payment methods radio styling
    const paymentMethods = document.querySelectorAll('.payment-method');
    paymentMethods.forEach(method => {
        method.addEventListener('click', () => {
            paymentMethods.forEach(m => m.classList.remove('selected'));
            method.classList.add('selected');
            const radio = method.querySelector('input[type="radio"]');
            if (radio) radio.checked = true;
        });
    });

    // Form submit check
    const seatBookingForm = document.getElementById('seatBookingForm');
    const loadingOverlay = document.getElementById('loadingOverlay');

    if (seatBookingForm) {
        seatBookingForm.addEventListener('submit', function(e) {
            if (selectedSeats.size === 0) {
                e.preventDefault();
                alert('Please click and select at least one seat from the cinema seat map.');
                return false;
            }

            const paymentSelected = document.querySelector('input[name="payment_method"]:checked');
            if (!paymentSelected) {
                e.preventDefault();
                alert('Please select a simulated payment method.');
                return false;
            }

            if (loadingOverlay) {
                loadingOverlay.classList.add('show');
            }
        });
    }
});
</script>

<?php require_once '../includes/footer.php'; ?>
