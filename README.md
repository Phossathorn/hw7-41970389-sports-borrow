# Sports Borrowing System 🏀

ระบบยืม-คืนอุปกรณ์กีฬา (Sports Borrowing System) เป็นเว็บแอปพลิเคชันสำหรับจัดการการยืมและคืนอุปกรณ์กีฬา โดยออกแบบมาให้ใช้งานง่ายสำหรับบุคลากรและนักศึกษา

ระบบนี้พัฒนาด้วยเทคโนโลยีดังนี้

* PHP (PDO) สำหรับ Backend
* MySQL สำหรับ Database
* AJAX สำหรับการส่งข้อมูลแบบไม่รีโหลดหน้า
* jQuery + jQuery Confirm สำหรับการแจ้งเตือน
* Tailwind CSS สำหรับการออกแบบ UI
* Docker สำหรับจำลอง Server Environment

---

## ✨ Features

* ระบบ Login
* จัดการข้อมูลอุปกรณ์กีฬา (CRUD)
* ระบบยืมอุปกรณ์
* ระบบคืนอุปกรณ์
* แจ้งเตือนด้วย jQuery Confirm
* หน้าเว็บลื่นไหลด้วย AJAX

---

## 🐳 Run Project with Docker

### 1. Clone Project

```
git clone https://github.com/your-repo/sports-borrow-system.git
cd sports-borrow-system
```

### 2. Run Docker

```
docker compose up -d
```

### 3. เข้าใช้งานระบบ

Web Application

```
http://localhost
```

phpMyAdmin

```
http://localhost:8080
```

---

## 📁 Project Structure

```
sports-borrow-system
│
├── src/
│   ├── config/
│   ├── auth/
│   ├── equipment/
│   ├── borrow/
│   ├── assets/
│
├── docker-compose.yml
├── README.md
├── architecture.md
├── task.md
└── CONTRIBUTING.md
```

---

## 🔐 Security

* ใช้ PDO Prepared Statements
* ป้องกัน SQL Injection
* ใช้ AJAX Validation
* Session Authentication
