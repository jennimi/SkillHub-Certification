# SkillHub

SkillHub is a small web application for managing **participants**, **courses**, and **course enrollments**.
The project was built to demonstrate clean structure, proper CRUD implementation, and database usage.

---

## **Features**

### **Participants**

* Add new participants
* Edit participant info
* Delete participants
* View detailed profile
* See all courses joined by each participant

### **Courses**

* Create courses
* Edit course information
* Delete courses
* View course details
* See all participants enrolled in each course

### **Enrollments**

* Assign a participant to a course
* Remove an enrollment
* Enrollment is automatically timestamped
* Accessible from both course and participant pages

---

## **How to Access the System**

A ready-to-use admin account is provided:

```
Email: admin@gmail.com
Password: password123
```

---

## **How to Run the Project**

1. Install dependencies
2. Set up your database
3. Run migrations
4. Start the server
5. Login using the admin account above

---

## **Testing**

The project includes basic feature tests for:

* Participant CRUD
* Course CRUD
* Enrollment flow

Run:

```
php artisan test
```

---

## **Database**

The exported MySQL database (`.sql`) is included for import via phpMyAdmin.
It contains the necessary tables for participants, courses, enrollments, and authentication.

---

## **Purpose**

This project was created as part of an assessment to demonstrate:

* clean coding
* structured logic
* object-oriented design
* database access
* proper documentation
* debugging and testing