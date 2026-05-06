# Library Management System

A complete full-stack Library Management System built with PHP, MySQL, and Bootstrap 5. This system is admin-focused, designed for librarians to manage books, students, and book circulation efficiently.

## Features

- **Admin Authentication**: Secure login system with session management
- **Dashboard**: Real-time statistics showing total books, students, issued/returned books
- **Book Management**: Add, edit, delete, search, and manage book inventory
- **Student Management**: Add, delete, and manage student records
- **Book Issue System**: Issue books to students with due dates
- **Book Return System**: Process book returns and update inventory
- **Reports**: View issued books, returned books, and overdue books
- **Responsive Design**: Mobile-friendly UI using Bootstrap 5
- **Security**: Prepared statements for SQL injection prevention

## Technology Stack

- **Backend**: PHP (Core PHP, no frameworks)
- **Database**: MySQL
- **Frontend**: HTML, CSS, Bootstrap 5
- **Icons**: Bootstrap Icons

## Project Structure

```
library/
├── admin/
│   ├── login.php          # Admin login page
│   ├── logout.php         # Logout script
│   ├── dashboard.php      # Admin dashboard with statistics
│   ├── add_book.php       # Add new book
│   ├── manage_books.php   # View and manage books
│   ├── edit_book.php      # Edit existing book
│   ├── add_student.php    # Add new student
│   ├── manage_students.php # View and manage students
│   ├── issue_book.php     # Issue book to student
│   ├── return_book.php    # Return book
│   └── reports.php        # View reports (issued, returned, overdue)
├── assets/
│   └── style.css          # Custom CSS styles
├── includes/
│   ├── db.php             # Database connection file
│   ├── header.php         # Reusable header with navigation
│   └── footer.php         # Reusable footer
├── database/
│   └── library_db.sql     # SQL database schema
└── README.md              # This file
```

## Database Schema

### Tables

1. **admins**
   - id, name, email, password, created_at

2. **books**
   - id, title, author, category, isbn, quantity, available_quantity, added_date

3. **students**
   - id, name, email, phone, created_at

4. **issued_books**
   - id, book_id, student_id, issue_date, return_date, status

## Installation Instructions (XAMPP)

### Prerequisites
- XAMPP installed on your system
- Web browser (Chrome, Firefox, etc.)

### Step-by-Step Setup

1. **Start XAMPP Servers**
   - Open XAMPP Control Panel
   - Start Apache server
   - Start MySQL server

2. **Create Database**
   - Open your web browser
   - Go to `http://localhost/phpmyadmin`
   - Click on "New" to create a new database
   - Name the database: `library_db`
   - Click "Create"

3. **Import SQL File**
   - Select the `library_db` database
   - Click on "Import" tab
   - Click "Choose File" and select `database/library_db.sql`
   - Click "Go" at the bottom
   - This will create all required tables and insert default admin user

4. **Place Project Files**
   - Copy the entire `library` folder to:
     - Windows: `C:\xampp\htdocs\library\`
     - Mac: `/Applications/XAMPP/htdocs/library/`
     - Linux: `/opt/lampp/htdocs/library/`

5. **Configure Database Connection** (if needed)
   - Open `includes/db.php`
   - Verify the database credentials:
     ```php
     $host = 'localhost';
     $username = 'root';
     $password = '';
     $database = 'library_db';
     ```
   - Update if your MySQL credentials are different

6. **Access the Application**
   - Open your web browser
   - Go to: `http://localhost/library/admin/login.php`

## Default Admin Credentials

- **Email**: admin@library.com
- **Password**: admin123

**Note**: Please change the default password after first login for security.

## Usage Guide

### 1. Login
- Navigate to `http://localhost/library/admin/login.php`
- Enter admin credentials
- Click "Login"

### 2. Dashboard
- View statistics: total books, students, issued/returned books
- See recently issued and returned books

### 3. Manage Books
- **Add Book**: Click "Add Book" from sidebar, fill book details
- **View Books**: Click "Manage Books" to see all books
- **Edit Book**: Click "Edit" button next to any book
- **Delete Book**: Click "Delete" button (only if not currently issued)
- **Search**: Use search box to find books by title, author, or ISBN

### 4. Manage Students
- **Add Student**: Click "Add Student", fill student details
- **View Students**: Click "Manage Students" to see all students
- **Delete Student**: Click "Delete" (only if no books currently issued)

### 5. Issue Book
- Click "Issue Book" from sidebar
- Select student from dropdown
- Select book from dropdown (only available books shown)
- Set issue date and expected return date
- Click "Issue Book"
- Available quantity automatically decreases

### 6. Return Book
- Click "Return Book" from sidebar
- Select issued book from dropdown
- Set actual return date
- Click "Return Book"
- Available quantity automatically increases

### 7. View Reports
- Click "Reports" from sidebar
- View three tabs:
  - **Issued Books**: All currently issued books
  - **Returned Books**: History of returned books
  - **Overdue Books**: Books past their due date

### 8. Logout
- Click "Logout" from top navigation
- You will be redirected to login page

## Security Features

- **Prepared Statements**: All database queries use prepared statements to prevent SQL injection
- **Session Management**: Secure session-based authentication
- **Password Hashing**: Admin passwords are hashed using PHP's password_hash()
- **Input Validation**: All user inputs are validated and sanitized
- **XSS Prevention**: Output is escaped using htmlspecialchars()

## Customization

### Change Admin Password
1. Login to phpMyAdmin
2. Go to `library_db` database
3. Select `admins` table
4. Edit the admin record
5. Generate new password hash using:
   ```php
   echo password_hash('your_new_password', PASSWORD_DEFAULT);
   ```
6. Replace the password hash in the database

### Add More Categories
Edit the category dropdown in `add_book.php` and `edit_book.php`:
```php
<option value="Your Category">Your Category</option>
```

## Troubleshooting

### Database Connection Error
- Verify MySQL server is running in XAMPP
- Check database credentials in `includes/db.php`
- Ensure database `library_db` exists

### Session Not Working
- Check if PHP session is enabled in php.ini
- Verify session.save_path is writable

### Page Not Found (404)
- Ensure project is in correct htdocs folder
- Check URL: `http://localhost/library/admin/login.php`

### CSS/Styles Not Loading
- Verify `assets/style.css` file exists
- Check file path in header.php

## Browser Compatibility

- Chrome (recommended)
- Firefox
- Safari
- Edge
- Opera

## Mobile Responsiveness

The system is fully responsive and works on:
- Desktop computers
- Tablets
- Mobile phones

## License

This project is open source and available for educational purposes.

## Support

For issues or questions, please check:
- XAMPP documentation: https://www.apachefriends.org/
- PHP documentation: https://www.php.net/docs.php
- MySQL documentation: https://dev.mysql.com/doc/

## Credits

- Bootstrap 5: https://getbootstrap.com/
- Bootstrap Icons: https://icons.getbootstrap.com/
- PHP: https://www.php.net/
- MySQL: https://www.mysql.com/

---

**Note**: This is a basic library management system suitable for small libraries, educational institutions, or as a learning project. For production use, consider adding additional security measures, error logging, and backup systems.
