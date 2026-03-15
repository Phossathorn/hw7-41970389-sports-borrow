# System Architecture

## Database Design

### users

```sql
CREATE TABLE users (
id INT AUTO_INCREMENT PRIMARY KEY,
username VARCHAR(50) UNIQUE NOT NULL,
password VARCHAR(255) NOT NULL,
fullname VARCHAR(100),
role ENUM('admin','staff','student') DEFAULT 'student',
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### equipments

```sql
CREATE TABLE equipments (
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100) NOT NULL,
category VARCHAR(100),
total_qty INT DEFAULT 0,
available_qty INT DEFAULT 0,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### borrow_records

```sql
CREATE TABLE borrow_records (
id INT AUTO_INCREMENT PRIMARY KEY,
user_id INT,
equipment_id INT,
borrow_date DATE,
return_date DATE,
status ENUM('borrowed','returned') DEFAULT 'borrowed',

FOREIGN KEY (user_id) REFERENCES users(id),
FOREIGN KEY (equipment_id) REFERENCES equipments(id)
);
```

---

# Folder Structure

```
src
│
├── config
│   └── database.php
│
├── auth
│   ├── login.php
│   ├── logout.php
│
├── equipment
│   ├── index.php
│   ├── create.php
│   ├── update.php
│   ├── delete.php
│
├── borrow
│   ├── borrow.php
│   ├── return.php
│
├── api
│   ├── equipment_api.php
│   ├── borrow_api.php
│
├── assets
│   ├── css
│   ├── js
│
└── index.php
```

---

## Data Flow

User → AJAX Request → PHP API → PDO → MySQL → Response JSON → UI Update
