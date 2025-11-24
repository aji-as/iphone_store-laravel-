# Login Information

## User Credentials

### Admin User
- **Username**: `admin`
- **Password**: `admin123`

### Regular User
- **Username**: `testuser`
- **Password**: `password`

## Login Options

You can now login using either:
1. **Email** (e.g., admin@iphonestore.com)
2. **Username** (e.g., admin)

The application has been modified to support both username and email login functionality.

## How to Login

1. Go to `/login` page
2. Enter either your username or email in the first field
3. Enter your password
4. Click "Login"

## Changes Made

1. Added `username` column to `users` table
2. Modified `User` model to allow username in mass assignment
3. Updated `LoginController` to handle both username and email authentication
4. Created admin user with username 'admin' and password 'admin123'