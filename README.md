# Multi-Vendor E-Commerce System

A complete **Multi-Vendor E-Commerce System** developed using core PHP and modern frontend libraries.  
This project is built as a **portfolio showcase** to demonstrate backend logic, role-based access, and dashboard-driven applications.

---

## 🚀 Project Overview

This system supports three main roles:
- **Admin**
- **Vendor**
- **User**

Each role has its own dashboard and permissions.  
The project focuses on real-world e-commerce workflows such as order tracking, profile management, and system administration.

The application is designed for local development and portfolio presentation.

---

## 👥 User Roles & Features

### 👤 User
- User authentication
- Browse products
- Place orders
- Track order status
- User profile management
- Order history page

### 🛍️ Vendor
- Vendor authentication
- Vendor dashboard
- Add, edit, and manage products
- View vendor-related orders
- Vendor profile management

### 🛠️ Admin
- Dedicated admin dashboard
- Manage users and vendors
- Monitor orders and platform activity
- Full system control

> 🔒 For security reasons, admin dashboard access is demonstrated through a video demo.

---

## 🎥 Video Demo

A complete video walkthrough is included in the portfolio, demonstrating:
- User view
- Vendor dashboard
- Admin dashboard

This video explains the full system workflow and features.

---

## 🧰 Technologies & Libraries Used

### Backend
- PHP (Core PHP)
- MySQL

### Frontend
- HTML5
- CSS3
- JavaScript

### Libraries & Plugins
- Bootstrap
- Chart.js
- SweetAlert
- AOS (Animate On Scroll)

---

## 📁 Project Structure

fashion-store/
│
├── admin/
│ ├── css/
│ ├── js/
│ ├── pages/
│ └── admin dashboard files
│
├── vendor/
│ └── vendor dashboard files
│
├── css/
│ └── shared styles (user & vendor)
│
├── js/
│ └── shared scripts (user & vendor)
│
├── assets/
│
├── index.php
..........

### 📌 Structure Notes
- Admin has **separate CSS & JS files**
- Vendor shares the **main CSS & JS files**
- User-facing pages are handled from the main project structure
- The project is **not based on MVC or any framework**, but follows a clean and practical file organization

---

## ⚙️ Running the Project

- Runs on **Localhost**
- Tested using **XAMPP**
- Uses a MySQL database
- Database file is **not included**

This repository is intended for **portfolio demonstration purposes**.

---

## 📌 Important Notes

- Database configuration is local only
- No production credentials are included
- Admin dashboard access is restricted and explained in the demo video

---

## 👨‍💻 Author

**Ahmed Mahmoud Helal**

---

## ⭐ Portfolio Purpose

This project demonstrates:
- Multi-role authentication systems
- Dashboard-based architecture
- E-commerce workflows
- Backend logic using core PHP
- Clean separation between Admin, Vendor, and User roles
