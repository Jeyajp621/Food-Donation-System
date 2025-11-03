# 🍱 Food Donation System

A full-stack web application built using **HTML, CSS, JavaScript, Bootstrap, PHP, and MySQL** to reduce food wastage and help donors and receivers connect easily.

---

## 🚀 Features

### 👥 User Roles

* **Donor:** Register, log in, and post available food donations.
* **Receiver:** Register, log in, and request available food.
* **Admin (optional):** Monitor users and food transactions.

### 📦 Core Functionalities

* User authentication (Register/Login)
* Food donation submission
* Food request system
* Donor can view and approve food requests
* Notification alerts for actions (e.g., request approved)
* Fully responsive UI with modern design
* Secure password hashing using PHP’s `password_hash()`

---

## 🗂️ Folder Structure

```
food-donation/
│
├── assets/
│   └── images/                # Backgrounds and visuals
│
├── database/
│   └── db.php                 # Database connection file
│
├── donate_food.php            # Donor food submission page
├── request_food.php           # Receiver food request page
├── requests_received.php      # Donor view for requests
├── login.php                  # Login page
├── register.php               # Register page
├── logout.php                 # Logout logic
├── dashboard.php              # Main dashboard (role-based)
├── admin_login.php (optional) # Admin authentication
├── README.md                  # Project documentation
└── food_donation.sql          # Database export file
```

---

## ⚙️ Installation Steps

### 1️⃣ Clone the Repository

```bash
git clone https://github.com/Jeyajp621/food-donation.git
cd food-donation
```

### 2️⃣ Import the Database

* Open **phpMyAdmin**
* Create a new database named `food_donation`
* Import the file `food_donation.sql` included in the project

### 3️⃣ Configure Database Connection

Edit `/database/db.php` and set your credentials:

```php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "food_donation";
```

### 4️⃣ Run the Project

* Start **XAMPP** or any local server
* Place the folder in `htdocs`
* Visit in browser:
  👉 `http://localhost/food-donation`

---

## 💡 Technologies Used

| Technology         | Purpose                    |
| ------------------ | -------------------------- |
| HTML5              | Structure                  |
| CSS3 + Bootstrap 5 | Styling and responsiveness |
| JavaScript         | Front-end interactivity    |
| PHP                | Server-side scripting      |
| MySQL              | Database management        |

---



## 🤝 Contributing

Pull requests are welcome! For major changes, please open an issue first to discuss what you’d like to modify.

---

## 🧑‍💻 Author

**Jeyapriya A**
🎓 BCA Graduate | Web Developer
📧 [jeyapriyajp621@gmail.com](mailto:jeyapriyajp621@gmail.com)
🌐 [LinkedIn](https://www.linkedin.com/in/jeyapriya621)

---

