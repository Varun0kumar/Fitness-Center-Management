# Fitness Center Management System

## 📋 Overview
The **Fitness Center Management System** is a web-based DBMS project developed using **PHP, MySQL, HTML, and CSS**.  
It helps manage gym-related operations such as user registration, login authentication, bookings, payments, trainer management, and dashboard monitoring — all through a centralized interface.

The project is designed for educational and professional demonstration purposes, following modular design practices and clean, maintainable code.

---

## 🧠 Objectives
- Provide a **secure and responsive authentication system** (login and registration).
- Offer a **user-friendly dashboard** for clients and administrators.
- Manage bookings, payments, and trainer data efficiently.
- Serve as a foundational DBMS model for scalable fitness management software.

---

## 🏗️ Project Structure
fitness-center/
│
├── admin/ → Admin panel and management modules
├── booking/ → Booking-related PHP pages
├── Database/ → Exported MySQL database file (fitness_db.sql)
├── payment/ → Payment gateway and records
├── trainers/ → Trainer login, dashboard, and management
├── uploads/ → User-uploaded files (images, docs)
│
├── dashboard.php → User/admin dashboard
├── index.html → Login page (entry point)
├── register.html → Registration page
├── login_handler.php → Handles user login
├── register_handler.php → Handles new user registration
├── logout.php → Logout script
│
├── .gitignore → Ignored files list for GitHub
└── README.md → Project documentation

yaml
Copy code

---

## ⚙️ Technology Stack
| Layer | Technology |
|-------|-------------|
| **Frontend** | HTML5, CSS3 |
| **Backend** | PHP (Core) |
| **Database** | MySQL (XAMPP / phpMyAdmin) |
| **Server** | Apache (via XAMPP) |
| **IDE** | Visual Studio Code / Sublime Text |
| **Version Control** | Git & GitHub |

---

## 🧩 Installation & Setup

### 🔹 Prerequisites
Make sure you have these installed:
- [XAMPP](https://www.apachefriends.org/) (Apache + MySQL)
- A web browser (Chrome, Edge, Firefox)
- Visual Studio Code (optional)
- Git (for pushing to GitHub)

---

### 🔹 Steps to Run Locally

1. **Start XAMPP**  
   Open XAMPP Control Panel → Start **Apache** and **MySQL**.

2. **Move the project**  
   Place this folder inside your XAMPP `htdocs` directory:  
C:\xampp\htdocs\fitness-center

yaml
Copy code

3. **Import the Database**
- Open your browser → `http://localhost/phpmyadmin`
- Click **Import**
- Select the file:  
  `fitness-center/Database/fitness_db.sql`
- Click **Go**

4. **Run the Project**
- Visit:  
  ```
  http://localhost/fitness-center/
  ```
- Use the login/registration pages to test.

---

## 📁 Database Details
**Database Name:** `fitness_center_db`

**Main Tables (example):**
- `users` – Stores user login details
- `trainers` – Trainer information
- `bookings` – User booking details
- `payments` – Payment transactions
- `admin` – Admin login and control data

---

## 🔒 Security & Validation
- Secure login and registration (with PHP backend validation)
- Session management for user authentication
- XAMPP-based local database for data integrity
- Protected admin access for management actions

---

## 🚀 Future Enhancements
- Password recovery using email verification   
- Membership subscription plans  
- Analytics dashboard for user progress  
- Mobile-friendly responsive design  
- highlight videos and photos of fitness programs.

---

## 🧑‍💻 Developed By - Varun Kumar

**Department of MCA**  
Bangalore Institute of Technology (BIT)  

---

## 📜 License
© 2025 Department of MCA, BIT  
This project is developed for educational and institutional purposes. All rights reserved.