<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment - Dazire Immigration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }
        .booking-container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .visa-card {
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .visa-card:hover {
            border-color: #667eea;
            background: #f8f9ff;
        }
        .visa-card.selected {
            border-color: #667eea;
            background: #e7eaff;
        }
        .btn-book {
            background: #667eea;
            color: white;
            padding: 15px;
            font-weight: 600;
        }
        .btn-book:hover {
            background: #5a6fd8;
        }
        .calendar-day {
            padding: 10px;
            border: 1px solid #ddd;
            cursor: pointer;
            text-align: center;
        }
        .calendar-day.available {
            background: #e8f5e9;
        }
        .calendar-day.unavailable {
            background: #ffebee;
            cursor: not-allowed;
        }
        .calendar-day.selected {
            background: #667eea;
            color: white;
        }
        .time-slot {
            padding: 10px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            margin: 5px;
            cursor: pointer;
            display: inline-block;
        }
        .time-slot:hover {
            border-color: #667eea;
        }
        .time-slot.selected {
            background: #667eea;
            color: white;
        }
    </style>
</head>
<body>
    <div class="booking-container">
        <div class="header">
            <h1><i class="fas fa-calendar-check"></i> Book Your Consultation</h1>
            <p class="text-muted">Schedule with Malvinder Singh (MARN: 2518769)</p>
        </div>

        <form id="bookingForm">
            <div class="mb-4">
                <h5>Select Visa Type</h5>
                <div class="visa-card" onclick="selectVisa('Student Visa (500)')">
                    <h6><i class="fa fa-graduation-cap"></i> Student Visa (500)</h6>
                </div>
                <div class="visa-card" onclick="selectVisa('Partner Visa (820/801)')">
                    <h6><i class="fa fa-heart"></i> Partner Visa (820/801)</h6>
                </div>
                <div class="visa-card" onclick="selectVisa('Skilled Migration (189/190)')">
                    <h6><i class="fa fa-briefcase"></i> Skilled Migration (189/190)</h6>
                </div>
                <div class="visa-card" onclick="selectVisa('Visitor Visa (600)')">
                    <h6><i class="fa fa-plane"></i> Visitor Visa (600)</h6>
                </div>
                <input type="hidden" id="visa_type" name="visa_type" required>
            </div>

            <div class="mb-4">
                <h5>Select Date & Time</h5>
                <input type="date" class="form-control mb-3" id="appointment_date" name="appointment_date" required>
                
                <div id="timeSlots" class="mt-3"></div>
                <input type="hidden" id="appointment_time" name="appointment_time" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Full Name *</label>
                <input type="text" class="form-control" name="client_name" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email *</label>
                <input type="email" class="form-control" name="client_email" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Phone *</label>
                <input type="tel" class="form-control" name="client_phone" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Additional Notes</label>
                <textarea class="form-control" name="notes" rows="3"></textarea>
            </div>

            <div id="alertBox"></div>

            <button type="submit" class="btn btn-book w-100">
                <i class="fa fa-paper-plane"></i> Submit Booking Request
            </button>
        </form>
    </div>

    <script>
    function selectVisa(visa) {
        document.querySelectorAll('.visa-card').forEach(card => card.classList.remove('selected'));
        event.target.closest('.visa-card').classList.add('selected');
        document.getElementById('visa_type').value = visa;
    }

    // Generate time slots
    document.getElementById('appointment_date').addEventListener('change', function() {
        const timeSlots = document.getElementById('timeSlots');
        timeSlots.innerHTML = '<h6>Available Times:</h6>';
        
        const times = ['09:00', '10:00', '11:00', '12:00', '14:00', '15:00', '16:00', '17:00'];
        times.forEach(time => {
            const slot = document.createElement('div');
            slot.className = 'time-slot';
            slot.textContent = time;
            slot.onclick = function() {
                document.querySelectorAll('.time-slot').forEach(s => s.classList.remove('selected'));
                this.classList.add('selected');
                document.getElementById('appointment_time').value = time;
            };
            timeSlots.appendChild(slot);
        });
    });

    document.getElementById('bookingForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const data = Object.fromEntries(formData);
        data.payment_amount = 0;

        try {
            const response = await fetch('/api/appointments.php?action=create', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify(data)
            });

            const result = await response.json();
            
            if (result.success) {
                document.getElementById('alertBox').innerHTML = `
                    <div class="alert alert-success">
                        <strong>Success!</strong> Your appointment request has been submitted. 
                        Admin will review and send you confirmation email with meeting link.
                    </div>`;
                this.reset();
            } else {
                throw new Error(result.message);
            }
        } catch (error) {
            document.getElementById('alertBox').innerHTML = `
                <div class="alert alert-danger">
                    <strong>Error:</strong> ${error.message}
                </div>`;
        }
    });
    </script>
</body>
</html>
