# Contributing Guidelines

เพื่อให้โค้ดของโปรเจกต์มีมาตรฐานเดียวกัน นักพัฒนาทุกคนต้องปฏิบัติตามกฎดังต่อไปนี้

---

## Variable Naming

ใช้รูปแบบ **camelCase**

ตัวอย่าง

```
$userId
$equipmentName
$borrowDate
```

ห้ามใช้

```
$u
$data1
$tmp
```

---

## File Naming

ใช้ **snake_case**

ตัวอย่าง

```
borrow_api.php
equipment_list.php
database_config.php
```

---

## Database Naming

ตารางใช้ **plural**

```
users
equipments
borrow_records
```

---

## Git Commit Format

ใช้รูปแบบ

```
type(scope): message
```

ตัวอย่าง

```
feat(auth): add login system
fix(database): fix PDO connection
ui(equipment): improve equipment card layout
```

---

## Commit Types

```
feat  → เพิ่ม feature ใหม่
fix   → แก้ bug
refactor → ปรับปรุงโค้ด
docs  → แก้ documentation
style → ปรับ UI/CSS
```

---

## Pull Request Rules

* อธิบายสิ่งที่แก้ไข
* ต้องผ่านการทดสอบก่อน merge
* ห้าม commit โค้ดที่มี error
