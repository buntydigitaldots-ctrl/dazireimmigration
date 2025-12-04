# पूरा सिस्टम गाइड - Dazire Immigration Admin Panel

## 🎯 आपका सवाल: Bunty aur Malvinder वाला Scenario

### स्थिति (Scenario):
- **Bunty** = Client/User (जो appointment book करना चाहता है)
- **Malvinder** = Consultant/Admin (जो appointments लेता है)

### सवाल: Agar Bunty 25 December 2025 ko book kare aur Malvinder unavailable ho to kya hoga?

---

## ✅ ANSWER - Complete System Kaise Kaam Karta Hai

### **Step 1: Malvinder Availability Set Karta Hai (Admin Panel mein)**

Malvinder admin panel (`admin-dashboard.php`) mein login karke:

1. **Calendar Section** mein jata hai
2. **25 December 2025** ko click karke **"Mark as Unavailable"** kar sakta hai
3. System database mein save kar leta hai:
   ```
   Date: 2025-12-25
   is_available: false
   ```

### **Step 2: Bunty Booking Karne Jata Hai**

Jab Bunty contact page pe jata hai aur booking try karta hai:

1. **Calendar dikhai dega** - FullCalendar use karke
2. **25 December RED/PINK color mein dikhega** (unavailable)
3. **Green dates** available honge
4. **Agar Bunty 25 Dec ko click karega:**
   ```
   ⚠️ Alert dikhe ga: "Sorry! Malvinder is not available on 25-12-2025. 
   This day is marked as unavailable. Please choose another date."
   ```

### **Step 3: System Automatically Block Kar Dega**

- Bunty us date pe **click kar sakta hai** but time slots **show nahi honge**
- Form submit **nahi hoga**
- Database mein **entry nahi jayegi**
- Email **nahi jayega**

### Result:
**❌ Bunty 25 December ko book NAHI kar sakta agar Malvinder ne us din ko unavailable mark kiya hai!**

---

## 📅 Complete Calendar System - Kaise Kaam Karta Hai

### Admin Side (Malvinder):

```
Admin Dashboard → Calendar Tab → Click on any date
Options:
✅ Mark as Available
❌ Mark as Unavailable  
⏰ Set Working Hours (9 AM - 5 PM, etc.)
📝 Add Notes (e.g., "Public Holiday", "On Leave")
```

**Database mein save hota hai:**
```sql
INSERT INTO availability (date, is_available, working_hours_start, working_hours_end)
VALUES ('2025-12-25', false, '09:00', '17:00');
```

### Client Side (Bunty):

**Visual Calendar:**
- 🟢 **Green dates** = Available (Malvinder free hai)
- 🔴 **Red dates** = Unavailable (Malvinder busy/leave pe hai)
- ⚪ **Gray dates** = Past dates (book nahi kar sakte)

**Time Slots:**
- Working hours ke according show hote hain
- Example: 9:00 AM se 5:00 PM tak
- 30-minute intervals (9:00, 9:30, 10:00, etc.)
- Already booked slots **disabled** dikhte hain

---

## 📧 Email System - Kon Kon Se Emails Jayenge

### 1️⃣ **Jab Bunty Booking Karta Hai (New Booking)**

**Email #1 - Bunty ko (Client):**
```
TO: bunty@email.com
FROM: info@dazireimmigration.com.au
SUBJECT: Booking Confirmation - Dazire Immigration

Dear Bunty,

Your consultation booking has been received!

Details:
- Visa Type: Student Visa
- Date: 25 January 2026
- Time: 10:00 AM
- Status: Pending Approval

Malvinder will review your booking and send you a confirmation with 
Google Meet link within 24 hours.

Thank you!
```

**Email #2 - Malvinder ko (Admin):**
```
TO: info@dazireimmigration.com.au
SUBJECT: 🔔 New Appointment Request

New booking received!

Client: Bunty
Email: bunty@email.com
Phone: +61 xxx xxx xxx
Visa Type: Student Visa
Date: 25 January 2026
Time: 10:00 AM

Login to admin panel to approve: http://yourdomain.com/admin-dashboard.php
```

### 2️⃣ **Jab Malvinder Approve Karta Hai**

**Email #3 - Bunty ko (With Google Meet Link):**
```
TO: bunty@email.com
FROM: info@dazireimmigration.com.au
SUBJECT: ✅ Appointment Approved - Google Meet Link Inside

Dear Bunty,

Great news! Your consultation has been approved.

Meeting Details:
- Date: 25 January 2026
- Time: 10:00 AM Australian Time
- Duration: 30 minutes
- Google Meet Link: https://meet.google.com/abc-defg-hij

🔗 Click the link above to join at the scheduled time.
💡 You'll receive a reminder 24 hours before.

See you soon!
Malvinder Singh, MARN: 2518769
```

### 3️⃣ **24 घंटे पहले Reminder (Cron Job)**

**Email #4 - Bunty ko:**
```
TO: bunty@email.com
SUBJECT: ⏰ Reminder: Your Appointment Tomorrow

Hi Bunty,

This is a friendly reminder about your consultation tomorrow!

When: 25 January 2026 at 10:00 AM
Google Meet: https://meet.google.com/abc-defg-hij

See you there!
```

**Email #5 - Malvinder ko:**
```
TO: info@dazireimmigration.com.au  
SUBJECT: 📅 Tomorrow's Appointments

You have 1 appointment tomorrow:

1. Bunty - Student Visa - 10:00 AM
   Meet Link: https://meet.google.com/abc-defg-hij

View all: http://yourdomain.com/admin-dashboard.php
```

### 4️⃣ **Agar Malvinder Reject Karta Hai**

**Email #6 - Bunty ko:**
```
TO: bunty@email.com
SUBJECT: Appointment Update

Dear Bunty,

Unfortunately, we cannot accommodate your requested time slot.

Reason: Not available at that time

Please book another slot: http://yourdomain.com/page-contact.html

We apologize for the inconvenience.
```

---

## 🎥 Google Meet/Zoom Links - Kaise Generate Honge

### 🔵 **Option 1: Google Meet (Recommended)**

#### **Setup Steps (30-40 minutes)**

**Step 1: Google Cloud Console**
1. Jao: https://console.cloud.google.com
2. **Create New Project** - "Dazire Immigration"
3. **Enable API**: Google Calendar API search karke enable karo

**Step 2: Create Credentials**
```
APIs & Services → Credentials → Create Credentials → OAuth 2.0 Client ID
Application type: Web application
Authorized redirect URIs: http://yourdomain.com/oauth/callback
```

**Download karo:** `credentials.json` file

**Step 3: Server Pe Upload Karo**
```
Upload credentials.json to: /config/credentials.json
```

**Step 4: Install Google Client Library**

Agar aapke paas composer hai:
```bash
composer require google/apiclient:^2.0
```

**Step 5: Update Code**

File: `utils/google_meet.php` ko edit karo:

```php
<?php
require_once __DIR__ . '/../vendor/autoload.php';

class GoogleMeetGenerator {
    private $client;
    private $service;
    
    public function __construct() {
        $this->client = new Google_Client();
        $this->client->setApplicationName('Dazire Immigration');
        $this->client->setScopes(Google_Service_Calendar::CALENDAR);
        $this->client->setAuthConfig(__DIR__ . '/../config/credentials.json');
        $this->client->setAccessType('offline');
        
        // Load saved token
        $tokenPath = __DIR__ . '/../config/token.json';
        if (file_exists($tokenPath)) {
            $accessToken = json_decode(file_get_contents($tokenPath), true);
            $this->client->setAccessToken($accessToken);
        }
        
        // Refresh if expired
        if ($this->client->isAccessTokenExpired()) {
            if ($this->client->getRefreshToken()) {
                $this->client->fetchAccessTokenWithRefreshToken($this->client->getRefreshToken());
                file_put_contents($tokenPath, json_encode($this->client->getAccessToken()));
            }
        }
        
        $this->service = new Google_Service_Calendar($this->client);
    }
    
    public function createMeetingLink($appointmentData) {
        $event = new Google_Service_Calendar_Event([
            'summary' => 'Visa Consultation - ' . $appointmentData['visa_type'],
            'description' => 'Client: ' . $appointmentData['client_name'] . '\nEmail: ' . $appointmentData['client_email'],
            'start' => [
                'dateTime' => $appointmentData['appointment_date'] . 'T' . $appointmentData['appointment_time'],
                'timeZone' => 'Australia/Adelaide',
            ],
            'end' => [
                'dateTime' => $appointmentData['appointment_date'] . 'T' . $this->addMinutes($appointmentData['appointment_time'], 30),
                'timeZone' => 'Australia/Adelaide',
            ],
            'conferenceData' => [
                'createRequest' => [
                    'requestId' => uniqid(),
                    'conferenceSolutionKey' => ['type' => 'hangoutsMeet']
                ]
            ],
            'attendees' => [
                ['email' => $appointmentData['client_email']],
                ['email' => 'info@dazireimmigration.com.au']
            ]
        ]);
        
        $calendarId = 'primary';
        $event = $this->service->events->insert($calendarId, $event, [
            'conferenceDataVersion' => 1
        ]);
        
        // Return Google Meet link
        return $event->getHangoutLink();
    }
    
    private function addMinutes($time, $minutes) {
        $timestamp = strtotime($time);
        $newTime = $timestamp + ($minutes * 60);
        return date('H:i:s', $newTime);
    }
}
```

**Step 6: First Time OAuth**

Pehli baar run karne pe:
1. Browser mein OAuth URL open hoga
2. Google account select karo (info@dazireimmigration.com.au)
3. Permission do
4. Token save ho jayega `config/token.json` mein

**Step 7: Update Approval Code**

File: `api/appointments.php` mein jahan approve ho raha hai:

```php
if ($data['status'] === 'approved') {
    require_once __DIR__ . '/../utils/google_meet.php';
    
    $meetGenerator = new GoogleMeetGenerator();
    $meetLink = $meetGenerator->createMeetingLink([
        'visa_type' => $appointment['visa_type'],
        'client_name' => $appointment['client_name'],
        'client_email' => $appointment['client_email'],
        'appointment_date' => $appointment['appointment_date'],
        'appointment_time' => $appointment['appointment_time']
    ]);
    
    // Save link in database
    $data['google_meet_link'] = $meetLink;
}
```

### Result:
✅ **Real Google Meet link automatically generate hogi!**
Example: `https://meet.google.com/abc-defg-hij`

---

### 🟦 **Option 2: Zoom (Alternative)**

**Step 1: Zoom Account**
1. Zoom Pro account banao: https://zoom.us
2. JWT/OAuth credentials nikalo

**Step 2: Install Zoom SDK**
```bash
composer require firebase/php-jwt
```

**Step 3: Zoom API Use Karo**
```php
// Create meeting via Zoom API
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://api.zoom.us/v2/users/me/meetings");
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . $zoomToken,
    'Content-Type: application/json'
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
    'topic' => 'Visa Consultation',
    'type' => 2,
    'start_time' => $appointmentDate . 'T' . $appointmentTime,
    'duration' => 30,
    'timezone' => 'Australia/Adelaide'
]));

$response = curl_exec($ch);
$meeting = json_decode($response, true);
$zoomLink = $meeting['join_url'];
```

---

### 🟩 **Option 3: Calendly (Sabse Aasan!)**

Agar Google Meet/Zoom setup complex lag raha hai:

**Step 1:**
```
1. Calendly.com pe account banao
2. Event type create karo (30-min consultation)
3. Calendly link copy karo
```

**Step 2:**
```
Booking button mein direct Calendly link lagao:
<a href="https://calendly.com/dazire/30min">Book Now</a>
```

**Benefit:**
- ✅ Automatic Google Meet links
- ✅ Calendar sync
- ✅ Reminders automatic
- ✅ No coding needed!

**Drawback:**
- Limited customization
- Calendly branding

---

## ⏰ Cron Job - Reminder System

### **Kya Hai Cron Job?**

Cron job ek **automatic task** hai jo **daily run** hota hai aur **24 hours before reminder emails** bhejta hai.

### **Setup on Hostinger:**

**Step 1: cPanel Login**
```
Hostinger cPanel → Advanced → Cron Jobs
```

**Step 2: Add Cron Job**
```
Minute: 0
Hour: 9
Day: *
Month: *
Weekday: *
Command: /usr/bin/php /home/username/public_html/cron/send_reminders.php
```

**Explanation:**
- Run hoga **daily 9:00 AM** pe
- Check karega: "Kal koi appointment hai kya?"
- Agar hai to **reminder email** bhejega

**Step 3: Test Manually**
```bash
php /path/to/cron/send_reminders.php
```

### **Reminder Logic:**

File: `cron/send_reminders.php`

```php
// Find appointments for tomorrow
$tomorrow = date('Y-m-d', strtotime('+1 day'));

$query = "SELECT * FROM appointments 
          WHERE appointment_date = '$tomorrow'
          AND status = 'approved'
          AND reminder_sent = false";

// Send emails to each client
foreach ($appointments as $apt) {
    sendReminderEmail($apt);
    
    // Mark as sent
    updateDatabase($apt['id'], 'reminder_sent', true);
}
```

---

## 📊 Admin Panel - Kya Kya Dikhe ga

### **Login:**
```
URL: http://yourdomain.com/admin-login.php
Username: Dazire
Password: Dazireimmigration@123
```

### **Dashboard Sections:**

**1. Statistics (Top Cards)**
```
┌─────────────┬─────────────┬─────────────┬─────────────┐
│ Pending: 5  │ Approved: 12│ Completed: 8│ Today: 2    │
└─────────────┴─────────────┴─────────────┴─────────────┘
```

**2. Pending Approvals**
```
Client: Bunty
Visa: Student Visa
Date: 25 Jan 2026, 10:00 AM
[Approve] [Reject]
```

**3. Calendar View**
```
- Set availability
- Mark holidays
- View booked slots
- See all appointments
```

**4. All Appointments**
```
Filter by:
- Pending
- Approved
- Completed
- Rejected

Actions:
- View details
- Send Google Meet link
- Mark as completed
- Delete
```

**5. Inquiries**
```
Contact form submissions
- Name, Email, Message
- Reply
- Mark as responded
```

**6. Testimonials**
```
Client reviews
- Approve/Reject
- Mark as Featured
- Edit
```

---

## 🔄 Complete Booking Flow - Start to End

### **Bunty Side (Client):**

```
1. Visit: http://yourdomain.com/page-contact.html
   └─→ Booking section dikhega

2. Step 1: Select Visa Type
   └─→ Click on "Student Visa"
   
3. Step 2: Choose Date
   └─→ Calendar dikhega (Green = available, Red = not available)
   └─→ Click Dec 25
   └─→ ❌ Alert: "Malvinder not available"
   └─→ Click Jan 25 instead (Green)
   └─→ Time slots dikhe ge: 9:00, 9:30, 10:00...
   └─→ Select 10:00 AM

4. Step 3: Enter Details
   └─→ Name: Bunty
   └─→ Email: bunty@email.com
   └─→ Phone: +61 xxx xxx xxx
   └─→ Notes: "I want to study in Australia"
   
5. Submit
   └─→ ✅ Success message
   └─→ Email confirmation received
```

### **Malvinder Side (Admin):**

```
1. Email Notification
   └─→ "New booking from Bunty"
   
2. Login to Admin Panel
   └─→ admin-dashboard.php
   
3. See Pending Appointment
   └─→ Client: Bunty
   └─→ Details visible
   
4. Click "Approve"
   └─→ Google Meet link automatically generates
   └─→ Link saves in database
   └─→ Email sent to Bunty with link
   └─→ Email sent to Malvinder too
   
5. Next Day (24 hours before)
   └─→ Cron job runs
   └─→ Reminder email to Bunty
   └─→ Reminder email to Malvinder
   
6. Meeting Day
   └─→ Both join Google Meet
   └─→ After meeting, mark as "Completed"
```

---

## 📁 Files Structure

```
project/
├── page-contact.html          ← NEW! Contact + Booking combined
├── admin-dashboard.php        ← Malvinder ka panel
├── admin-login.php            ← Login page
├── api/
│   ├── appointments.php       ← Booking API
│   ├── availability.php       ← Calendar API
│   ├── inquiries.php          ← Contact form API
│   └── testimonials.php       ← Reviews API
├── config/
│   ├── database.php           ← Database connection
│   ├── auth.php               ← Login system
│   ├── credentials.json       ← Google OAuth (you add this)
│   └── token.json             ← Auto-generated
├── utils/
│   ├── email.php              ← Email sender
│   └── google_meet.php        ← Meet link generator
├── cron/
│   └── send_reminders.php     ← Daily reminder job
└── COMPLETE_SYSTEM_GUIDE_HINDI.md ← This file!
```

---

## 🎬 Video Tutorial Links (Setup ke liye)

### Google Calendar API Setup:
1. https://www.youtube.com/watch?v=zrLf4KMs71E (Hindi)
2. https://developers.google.com/calendar/api/quickstart/php (Official Docs)

### Zoom API Setup:
1. https://marketplace.zoom.us/docs/api-reference/zoom-api/methods/#overview
2. https://www.youtube.com/watch?v=7NI4j9q7yp8

### Hostinger Cron Job:
1. https://www.youtube.com/watch?v=m8E5dSsYW1E (Hindi)
2. Hostinger Help: https://support.hostinger.com/en/articles/1583457-how-to-set-up-cron-jobs

---

## ❓ Common Questions (FAQ)

### Q1: Agar Bunty time pe nahi aaya?
**A:** Admin panel mein "No Show" mark kar sakte ho. Ek "No Show" button add kar sakte hain.

### Q2: Kya Bunty reschedule kar sakta hai?
**A:** Right now nahi. But aap ek feature add kar sakte ho jisme Bunty email mein link click karke reschedule kar sake.

### Q3: Multiple consultants hain (Malvinder + Bunty both)?
**A:** Database mein `consultant_id` column add karo. Alag-alag calendars dikha sakte ho.

### Q4: Payment kaise lenge?
**A:** Stripe integration karo (INTEGRATION_STATUS.md mein guide hai). Online payment accept kar sakte ho.

### Q5: Kya system mobile pe kaam karega?
**A:** Haan! Bootstrap use kiya hai, fully responsive hai. Phone, tablet, laptop sab pe perfect dikhega.

---

## 🎯 Summary - Sabse Important Points

1. ✅ **Availability System**: Malvinder koi bhi din unavailable mark kar sakta hai, Bunty us din book nahi kar payega
2. ✅ **Email Notifications**: Har step pe emails jayengi (booking, approval, reminder)
3. ✅ **Google Meet**: Real links generate hogi jab Malvinder approve karega
4. ✅ **Reminder System**: Cron job daily check karega aur 24 hours pehle reminder bhejega
5. ✅ **Admin Panel**: Malvinder ko complete control - approve, reject, calendar manage
6. ✅ **Contact Form**: Saath mein contact form bhi hai page pe

---

## 🚀 Next Steps

### To Deploy Everything:

1. **Upload Files** to Hostinger
2. **Setup Database** (MySQL)
3. **Configure Email** (info@dazireimmigration.com.au)
4. **Setup Google Meet** (Follow steps above)
5. **Add Cron Job** (For reminders)
6. **Test Complete Flow**

### Testing Checklist:

- [ ] Book an appointment (as Bunty)
- [ ] Receive email confirmation
- [ ] Login as Malvinder
- [ ] Approve appointment
- [ ] Google Meet link generated
- [ ] Reminder email received (24h before)
- [ ] Try booking unavailable date (should fail)

---

**Koi doubt hai to poochho! Main sab kuch explain kar dunga! 😊**

---

**Version:** 1.0  
**Created:** October 2025  
**For:** Dazire Immigration & Education Consultants
