# User Management System

A comprehensive CRUD (Create, Read, Update, Delete) system for managing users with file uploads, search, pagination, sorting, and export functionality.

## Features

### ✅ Core CRUD Operations
- **Create**: Add new users with profile information and file uploads
- **Read**: View all users with detailed information
- **Update**: Edit existing user information and files
- **Delete**: Remove users and associated files

### ✅ File Upload Support
- **Profile Pictures**: Upload and manage user profile images
  - Supported formats: JPEG, PNG, JPG, GIF
  - Maximum file size: 2MB
- **Resume Documents**: Upload and manage user resumes
  - Supported formats: PDF, DOC, DOCX
  - Maximum file size: 10MB

### ✅ Advanced Features
- **Search Functionality**: Search users by name, email, or phone number
- **Pagination**: Navigate through large user lists (10 users per page)
- **Sorting**: Sort users by name, email, phone, or creation date (ascending/descending)
- **Export Options**: Export user data in multiple formats
  - CSV Export: Download user data as CSV file
  - PDF Export: Generate and download PDF report

### ✅ User Interface
- **Responsive Design**: Works on desktop and mobile devices
- **Modern UI**: Clean, professional interface using Tailwind CSS
- **Interactive Elements**: Hover effects, loading states, and smooth transitions
- **File Management**: Easy file upload, preview, and download

## Technical Implementation

### Database Schema
The system extends the default Laravel users table with additional fields:
- `phone`: User's phone number (nullable)
- `profile_pic`: Path to profile picture file (nullable)
- `resume`: Path to resume file (nullable)

### File Storage
- Files are stored in `storage/app/public/` directory
- Profile pictures: `storage/app/public/profile_pics/`
- Resumes: `storage/app/public/resumes/`
- Public access via symbolic link: `public/storage/`

### Security Features
- **File Validation**: Strict file type and size validation
- **Authentication**: All routes protected by authentication middleware
- **CSRF Protection**: All forms protected against CSRF attacks
- **File Security**: Secure file upload and storage

## Usage

### Accessing the System
1. Navigate to the dashboard after logging in
2. Click on "User Management" button
3. Or directly visit `/users` route

### Managing Users

#### Creating a New User
1. Click "Add User" button
2. Fill in the required information:
   - Name (required)
   - Email (required, must be unique)
   - Phone (optional)
   - Password (required)
   - Profile Picture (optional)
   - Resume (optional)
3. Click "Create User"

#### Viewing Users
- **List View**: See all users in a table format with search and sorting
- **Detail View**: Click on a user to see complete information
- **File Downloads**: Download profile pictures and resumes directly

#### Editing Users
1. Click the edit icon next to any user
2. Modify the information as needed
3. Upload new files to replace existing ones
4. Click "Update User"

#### Deleting Users
1. Click the delete icon next to any user
2. Confirm the deletion
3. User and associated files will be permanently removed

### Search and Filter
- Use the search box to find users by name, email, or phone
- Sort by any column (name, email, phone, creation date)
- Choose ascending or descending order
- Clear filters to reset the view

### Exporting Data
- **CSV Export**: Click "Export CSV" to download user data
- **PDF Export**: Click "Export PDF" to generate a formatted report
- Exports include all user information and file status

## File Structure

```
app/
├── Http/Controllers/
│   └── UserController.php          # Main controller with all CRUD operations
├── Models/
│   └── User.php                    # User model with file fields

resources/views/users/
├── layout.blade.php                # Main layout template
├── index.blade.php                 # User listing with search/sort
├── create.blade.php                # Create user form
├── edit.blade.php                  # Edit user form
├── show.blade.php                  # User detail view
└── pdf.blade.php                   # PDF export template

database/migrations/
└── 2025_10_29_160103_add_file_fields_to_users_table.php

routes/
└── web.php                         # All user management routes
```

## Routes

| Method | URI | Action | Description |
|--------|-----|--------|-------------|
| GET | /users | index | List all users |
| GET | /users/create | create | Show create form |
| POST | /users | store | Store new user |
| GET | /users/{user} | show | Show user details |
| GET | /users/{user}/edit | edit | Show edit form |
| PUT | /users/{user} | update | Update user |
| DELETE | /users/{user} | destroy | Delete user |
| GET | /users/export/csv | exportCsv | Export CSV |
| GET | /users/export/pdf | exportPdf | Export PDF |
| GET | /users/{user}/download/resume | downloadResume | Download resume |
| GET | /users/{user}/download/profile-pic | downloadProfilePic | Download profile pic |

## Dependencies

- **Laravel 11**: PHP framework
- **Tailwind CSS**: Styling framework
- **Font Awesome**: Icons
- **DomPDF**: PDF generation
- **Laravel Breeze**: Authentication scaffolding

## Installation & Setup

1. **Install Dependencies**:
   ```bash
   composer install
   npm install
   ```

2. **Environment Setup**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Database Setup**:
   ```bash
   php artisan migrate
   php artisan db:seed --class=UserSeeder
   ```

4. **Storage Setup**:
   ```bash
   php artisan storage:link
   ```

5. **Start Development Server**:
   ```bash
   php artisan serve
   ```

## Testing

The system includes test users seeded by default:
- john@example.com
- jane@example.com
- bob@example.com
- alice@example.com
- charlie@example.com

All test users have the password: `password`

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)

## Future Enhancements

- Bulk operations (bulk delete, bulk export)
- Advanced filtering options
- User roles and permissions
- File preview functionality
- Email notifications
- Audit logging
- API endpoints for mobile apps

---

**Note**: This system is designed for authenticated users only. Make sure you're logged in before accessing the user management features.
