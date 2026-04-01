# 🎓 Sri Utama Student Portal

> A secure, role-based academic management system designed for students and administrative staff.

## 🎯 The Problem
Academic institutions require a streamlined way to separate student-facing information (like grades and timetables) from backend administrative tasks. Mixing these permissions or relying on manual record-keeping leads to data vulnerabilities and disorganized scheduling.

## 💡 The Solution
The Sri Utama Student Portal is a custom-built web application that provides a centralized, secure environment for both students and faculty. By utilizing a robust PHP backend and a relational SQL database, the system automatically routes users to their specific dashboards based on their authentication role.

### 📸 Application Preview
> *(Note to recruiter: Insert a screenshot of your website's home page or dashboard here!)*
> ![Dashboard Preview](screenshot1.png)

---

## ✨ Key Features

*   **Role-Based Access Control (RBAC):** Distinct login routing for Students vs. Staff (e.g., `alicia123`), ensuring data privacy.
*   **Student Dashboard:** Allows active students to securely view their timetables, academic programs, and personal information.
*   **Administrative Control Panel:** Empowers staff to manage the student roster, including the ability to securely add or remove student records.
*   **Automated Audit Logging:** When an administrator deletes a student profile from the active database, the backend automatically triggers an `INSERT INTO` SQL command to archive the removal in a separate `Record` history table.
*   **Responsive UI/UX:** Clean frontend design featuring interactive elements like a custom-built image carousel.

---

## 🛠️ Tech Stack

*   **Frontend:** HTML5, CSS3, JavaScript (DOM Manipulation)
*   **Backend:** PHP (Session Management & Routing)
*   **Database:** MySQL (Relational Mapping, Auto-incrementing IDs, Data Archiving)
