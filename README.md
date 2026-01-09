# rfid2.github.io
# 🚪 Smart Entry–Exit Record System (RFID Based)

A **Smart College Gate Entry & Exit Management System** built using **ESP32 + RFID + PHP + MySQL**, designed to automatically track student entry and exit records in real time with a web-based dashboard.

---

## Project Overview

This system automates college/hostel gate management using **RFID cards**.  
Each student scans their RFID card at the gate, and the system:

- Validates the card
- Records **Entry / Exit time**
- Updates **Inside / Outside status**
- Stores data in a **MySQL database**
- Displays live data on a **web dashboard**

---

## 🔧 Technologies Used

### Hardware
- ESP32
- RFID Reader (MFRC522)
- RFID Cards
- LCD Display (16x2)
- Buzzer
- Microphone (for exit reason – optional)

### Software
- Arduino IDE
- PHP
- MySQL
- HTML / CSS
- JavaScript
- XAMPP (Apache + MySQL)
- GitHub

---

## ✨ Features

- ✅ RFID-based student identification  
- ✅ Automatic entry & exit detection  
- ✅ Real-time database update  
- ✅ Inside / Outside status tracking  
- ✅ Card validity check (Valid / Blocked)  
- ✅ Admin login system  
- ✅ Web dashboard for monitoring  
- ✅ Excel export of records  
- ✅ Multi-gate support  
- ✅ Buzzer & LCD feedback  

---

## 🗂️ Project Structure
rfid2/
│
├── dashboard.php # Admin dashboard
├── login.php # Admin login
├── logout.php # Logout
├── db.php # Database connection
├── rfid.php # API endpoint for ESP32
├── add_card.html # Student registration form
├── add_card.php # Save student details
├── export_excel.php # Export data to Excel
├── style.css # Frontend styling
│
├── code/
│ ├── code.ino # ESP32 RFID code
│ └── code2.ino # Additional ESP32 logic
│
└── README.md

