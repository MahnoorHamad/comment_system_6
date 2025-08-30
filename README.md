Absolutely! Here’s the complete **README.md** file you can include in your project folder:

---

```markdown
# Comment System API

## Project Overview

This is a **Comment Management System** for blog posts built with **PHP and MySQL**.  
It allows users to:

- Create, Read, Update, Delete (CRUD) comments.  
- Enforce **role-based permissions**:
  - **User** → can manage their own comments.  
  - **Editor** → can edit/delete any comment.  
  - **Admin** → full control, including moderation.  

---

## Technologies Used

- PHP 7.x+  
- MySQL / MariaDB  
- PDO for database operations  
- JSON API for client communication  

---

## Project Structure

```

comment-system/
│
├── config.php          # Database configuration
├── db.php              # Database connection
├── auth.php            # Authentication / Authorization helper
├── register.php        # User registration
├── login.php           # User login & token generation
├── README.md           # This file
│
└── comments/
├── create.php      # Create comment
├── read.php        # Read all comments for a post
├── update.php      # Update comment (if allowed)
└── delete.php      # Delete comment (if allowed)

````

---

## Database Setup

1. Create the database:

```sql
CREATE DATABASE IF NOT EXISTS comment_system;
USE comment_system;
````

2. Create tables:

```sql
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('User','Editor','Admin') DEFAULT 'User',
    api_token VARCHAR(255) DEFAULT NULL
);

CREATE TABLE IF NOT EXISTS posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    content TEXT NOT NULL,
    postId INT NOT NULL,
    userId INT NOT NULL,
    createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (postId) REFERENCES posts(id) ON DELETE CASCADE,
    FOREIGN KEY (userId) REFERENCES users(id) ON DELETE CASCADE
);
```

3. Insert sample data:

```sql
INSERT INTO users (name,email,password,role) VALUES
('Regular User','user@test.com','$2y$10$CkQqz8K6BxZtQFXf3Qgm6uO4K6xP56KplX5VY5DqTdzDCL3k2h3uq','User'),
('Editor User','editor@test.com','$2y$10$CkQqz8K6BxZtQFXf3Qgm6uO4K6xP56KplX5VY5DqTdzDCL3k2h3uq','Editor'),
('Admin User','admin@test.com','$2y$10$CkQqz8K6BxZtQFXf3Qgm6uO4K6xP56KplX5VY5DqTdzDCL3k2h3uq','Admin');

INSERT INTO posts (title, content) VALUES
('Sample Post', 'This is a sample post for testing the comment system.');

INSERT INTO comments (content, postId, userId) VALUES
('This is a test comment.',1,1),
('Editor comment sample.',1,2),
('Admin comment sample.',1,3);
```

> Password for all users: `123456`

---

## Setup Instructions

1. Place the `comment-system` folder in your web server directory (e.g., XAMPP `htdocs`).
2. Import the SQL file to create the database and sample data.
3. Update `config.php` with your MySQL credentials.
4. Start your server:

```bash
php -S localhost:8000
```

5. Access the API at:

```
http://localhost/comment-system
```

---

## API Endpoints

### 1. Register User

* **URL:** `/register.php`
* **Method:** POST
* **Body:**

```json
{
  "name":"Test User",
  "email":"user@test.com",
  "password":"123456"
}
```

---

### 2. Login User

* **URL:** `/login.php`
* **Method:** POST
* **Body:**

```json
{
  "email":"user@test.com",
  "password":"123456"
}
```

* **Response:** Returns `token` for Authorization.

---

### 3. Get Comments

* **URL:** `/comments/read.php?postId=1`
* **Method:** GET
* **Headers:** Optional Authorization
* **Response:** Array of comments.

---

### 4. Create Comment

* **URL:** `/comments/create.php?postId=1`
* **Method:** POST
* **Headers:**

```
Authorization: Bearer <token>
Content-Type: application/json
```

* **Body:**

```json
{
  "content":"This is a new comment."
}
```

---

### 5. Update Comment

* **URL:** `/comments/update.php?id=1`
* **Method:** PUT
* **Headers:** Authorization required
* **Body:**

```json
{
  "content":"Updated comment content."
}
```

* **Permissions:** Users can edit own comments; Editor/Admin can edit any.

---

### 6. Delete Comment

* **URL:** `/comments/delete.php?id=1`
* **Method:** DELETE
* **Headers:** Authorization required
* **Permissions:** Users can delete own comments; Editor/Admin can delete any.

---

## Sample Users

| Role   | Email                                     | Password |
| ------ | ----------------------------------------- | -------- |
| User   | [user@test.com](mailto:user@test.com)     | 123456   |
| Editor | [editor@test.com](mailto:editor@test.com) | 123456   |
| Admin  | [admin@test.com](mailto:admin@test.com)   | 123456   |

---

## Notes

* Comments must have minimum 3 characters.
* Role-based permissions enforced via `auth.php`.
* API returns proper HTTP status codes:

  * `400` → Bad Request
  * `401` → Unauthorized
  * `403` → Forbidden
  * `404` → Not Found

---

## Postman Testing

* Import `Postman_CommentSystem.json`.
* Run **Login** first → token is stored automatically.
* Test **Create / Update / Delete comments** using token.
* **Get Comments** works for all posts.

```

