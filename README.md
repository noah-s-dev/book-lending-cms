# 📚 Book Lending CMS

A comprehensive Content Management System for managing book lending operations, built with modern web technologies and best practices.

## 🚀 Technologies Used

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Security**: CSRF protection, password hashing, input sanitization
- **Architecture**: MVC pattern with PDO database abstraction
- **Styling**: Custom CSS with responsive design
- **Server**: Apache/Nginx compatible

## 📋 Project Overview

The Book Lending CMS is a robust web application designed to streamline and manage book lending operations. It provides an intuitive interface for librarians, administrators, and staff to track books, manage borrowers, and monitor lending activities efficiently.

## ✨ Key Features

- **User Management**: Secure authentication and role-based access control
- **Book Records**: Comprehensive tracking of book lending and returns
- **Borrower Management**: Store and manage borrower information
- **Due Date Tracking**: Automated overdue notifications and status updates
- **Search & Filter**: Advanced search capabilities across all records
- **Responsive Design**: Mobile-friendly interface for all devices
- **Data Export**: Generate reports and export data
- **Audit Trail**: Complete history of all lending activities

## 👥 User Roles

### Admin User
- Full system access and user management
- Can create, edit, and delete all records
- Access to system configuration and reports

### Regular User
- Create and manage lending records
- View and edit their own records
- Basic reporting capabilities

### Test User
- Limited access for testing purposes
- Can view sample data and test functionality

## 🏗️ Project Structure

```
book-lending-cms/
├── assets/                 # Static assets (CSS, JS, images)
│   ├── css/               # Stylesheets
│   ├── js/                # JavaScript files
│   └── images/            # Image assets
├── config/                 # Configuration files
│   ├── config.php         # Main configuration
│   └── database.php       # Database connection
├── includes/               # PHP includes and classes
│   ├── header.php         # Common header
│   ├── footer.php         # Common footer
│   ├── User.php           # User model class
│   └── LendingRecord.php  # Lending record model
├── sql/                    # Database setup
│   └── database_setup.sql # Database schema and sample data
├── index.php               # Entry point
├── login.php               # Authentication page
├── dashboard.php           # Main dashboard
├── records.php             # Records management
├── add_record.php          # Add new records
├── edit_record.php         # Edit existing records
├── delete_record.php       # Delete records
├── return_book.php         # Book return processing
├── profile.php             # User profile management
├── register.php            # User registration
└── logout.php              # Logout functionality
```

## 🛠️ Setup Instructions

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx)
- Composer (optional, for dependency management)

### Installation Steps

1. **Clone or Download the Project**
   ```bash
   git clone https://github.com/noah-s-dev/book-lending-cms.git
   cd book-lending-cms
   ```

2. **Configure Database**
   - Create a new MySQL database
   - Update `config/database.php` with your database credentials
   - Import the database schema: `sql/database_setup.sql`

3. **Configure Web Server**
   - Point your web server to the project directory
   - Ensure PHP has write permissions for session management
   - The application will automatically detect the project folder name and configure URLs accordingly
   - If using Apache, the included `.htaccess` file will handle URL rewriting automatically

4. **Access the Application**
   - Navigate to `http://localhost/book-lending-cms` (or your project folder name) in a web browser
   - The application automatically detects the correct base URL and handles redirects properly
   - **Note**: The application is configured to work with `http://localhost/project_name` format (without port numbers)
   - Use the default credentials:
     - **Admin**: username `admin`, password `admin123`
     - **Regular User**: username `regular`, password `user123`
     - **Test User**: username `test`, password `test123`

### Demo User Details

For testing and demonstration purposes, the following user accounts are pre-configured:

| Username | Password | Role | Access Level |
|----------|----------|------|--------------|
| `admin` | `admin123` | Administrator | Full system access |
| `regular` | `user123` | Regular User | Create and manage records |
| `test` | `test123` | Test User | Limited access for testing |

**Note**: These are demo accounts for testing purposes only. Change passwords in production environments.

### Configuration Options
- Modify `config/config.php` for application settings
- Adjust session timeout and security parameters
- Customize email settings if needed

## 📖 Usage

### Getting Started
1. Log in with your credentials
2. Navigate to the Dashboard for an overview
3. Use the navigation menu to access different features

### Managing Records
- **Add Records**: Use the "Add Record" page to create new lending entries
- **View Records**: Browse all records with search and filter options
- **Edit Records**: Modify existing records as needed
- **Delete Records**: Remove records with confirmation prompts

### User Management
- **Profile Settings**: Update personal information and change passwords
- **User Registration**: Create new user accounts (if enabled)
- **Logout**: Securely end your session

## 🎯 Intended Use

This Book Lending CMS is designed for:

- **Libraries**: Public and private library systems
- **Educational Institutions**: Schools, colleges, and universities
- **Book Clubs**: Community book sharing programs
- **Corporate Libraries**: Company resource management
- **Personal Collections**: Individual book lending tracking

### Use Cases
- Track book loans and returns
- Manage borrower information
- Monitor overdue books
- Generate lending reports
- Maintain lending history
- User access management

## 🔒 Security Features

- **Password Hashing**: Bcrypt encryption for all passwords
- **CSRF Protection**: Cross-site request forgery prevention
- **Input Sanitization**: Protection against XSS attacks
- **Session Management**: Secure session handling
- **SQL Injection Prevention**: Prepared statements and parameter binding

## 📱 Responsive Design

The application is fully responsive and works on:
- Desktop computers
- Tablets
- Mobile phones
- All modern web browsers

## 🚀 Performance Features

- **Optimized Queries**: Efficient database operations
- **Caching**: Session-based caching for better performance
- **Minimal Dependencies**: Lightweight and fast loading
- **Clean Code**: Optimized PHP code for better performance

---

# 📄 License

**License for RiverTheme**

RiverTheme makes this project available for demo, instructional, and personal use. You can ask for or buy a license from [RiverTheme.com](https://RiverTheme.com) if you want a pro website, sophisticated features, or expert setup and assistance. A Pro license is needed for production deployments, customizations, and commercial use.

**Disclaimer**

The free version is offered "as is" with no warranty and might not function on all devices or browsers. It might also have some coding or security flaws. For additional information or to get a Pro license, please get in touch with [RiverTheme.com](https://RiverTheme.com).

---