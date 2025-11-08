# 🎓 YCapstone System

YCapstone is a **web-based academic sports and event management system** that allows administrators, teachers, and students to efficiently manage and participate in school events.

---

## 🧩 Key Features
- **Event Planning Module** – Create, edit, and manage school events.
- **Automated Game Bracketing** – Generate match pairings automatically.
- **Player Registration & Management** – Register students for events securely.
- **Performance Tracking** – Record and evaluate player or team results.
- **Report Generation** – Produce summaries and analytics reports.
- **User Management (RBAC)** – Admin, Teacher, and Student access levels.
- **Notification System** – Real-time updates and messages.

---

## 🗄️ Database
Database Name: `ycapstone`

Core tables:
- `users`
- `events`
- `participants`
- `brackets`
- `performances`
- `notifications`

---

## ⚙️ Installation Guide
1. Install **XAMPP** or any PHP/MySQL server.
2. Place the `ycapstone` folder inside `htdocs`.
3. Create a database named **`ycapstone`** in phpMyAdmin.
4. Import your provided SQL structure.
5. Start **Apache** and **MySQL** in XAMPP.
6. Access the system via:  
   👉 `http://localhost/ycapstone`

---

## 👥 Roles and Permissions
| Role | Access |
|------|---------|
| Admin | Manage users, events, reports |
| Teacher | Track performance, view schedules |
| Student | Register for events, view results |

---

## 🧠 Developers
- **System Developer:** Kristina Dela Cruz  
- **Adviser:** [Your Teacher’s Name]  
- **Institution:** ITB  
- **Year:** 2025  

---

## 📞 Support
For issues or feature requests, contact the development team or create an issue in this repository.
