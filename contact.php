<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Dazire Immigration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }
        .contact-container {
            max-width: 700px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
        }
        .btn-send {
            background: #667eea;
            color: white;
            padding: 15px;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="contact-container">
        <div class="text-center mb-4">
            <h1><i class="fa fa-envelope"></i> Contact Us</h1>
            <p class="text-muted">Send us your inquiry</p>
        </div>

        <form id="contactForm">
            <div class="mb-3">
                <label class="form-label">Your Name *</label>
                <input type="text" class="form-control" name="name" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email *</label>
                <input type="email" class="form-control" name="email" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Phone</label>
                <input type="tel" class="form-control" name="phone">
            </div>

            <div class="mb-3">
                <label class="form-label">Subject *</label>
                <input type="text" class="form-control" name="subject" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Message *</label>
                <textarea class="form-control" name="message" rows="5" required></textarea>
            </div>

            <div id="alertBox"></div>

            <button type="submit" class="btn btn-send w-100">
                <i class="fa fa-paper-plane"></i> Send Message
            </button>
        </form>

        <div class="mt-4 pt-4 border-top">
            <h6>Contact Information</h6>
            <p><i class="fa fa-map-marker-alt"></i> 2 Erica Street, Tea Tree Gully, SA-5091</p>
            <p><i class="fa fa-phone"></i> +61 430 320 381</p>
            <p><i class="fa fa-envelope"></i> info@dazireimmigration.com.au</p>
        </div>
    </div>

    <script>
    document.getElementById('contactForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const data = Object.fromEntries(formData);

        try {
            const response = await fetch('/api/inquiries.php?action=create', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify(data)
            });

            const result = await response.json();
            
            if (result.success) {
                document.getElementById('alertBox').innerHTML = `
                    <div class="alert alert-success">
                        <strong>Success!</strong> Your message has been sent. We'll respond within 24 hours.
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
