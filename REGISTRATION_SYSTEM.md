# Registration System for Startups and Corporates

## Overview
Added a complete registration system that allows startups and corporates to create their own accounts. All new accounts are created with a "pending" status and require admin approval before gaining full access to the platform.

## Features

### 1. Startup Registration
- **Route**: `/register/startup`
- **Fields Required**:
  - Startup Name *
  - Founder Name *
  - Email Address *
  - Industry * (dropdown)
  - Funding Stage * (dropdown)
  - Description (optional)
  - Password *
  - Confirm Password *

### 2. Corporate Registration
- **Route**: `/register/corporate`
- **Fields Required**:
  - Company Name *
  - Representative Name *
  - Email Address *
  - Industry * (dropdown)
  - Collaboration Interest (optional)
  - Password *
  - Confirm Password *

## New Files Created

### Controllers
- **`app/Http/Controllers/Auth/RegisterController.php`**
  - `showStartupForm()` - Display startup registration form
  - `showCorporateForm()` - Display corporate registration form
  - `registerStartup()` - Process startup registration
  - `registerCorporate()` - Process corporate registration
  - `generateKeywords()` - Helper to generate search keywords

### Request Validators
- **`app/Http/Requests/Auth/RegisterStartupRequest.php`**
  - Validates startup registration data
  - Custom error messages
  - Password confirmation validation
  - Email uniqueness check

- **`app/Http/Requests/Auth/RegisterCorporateRequest.php`**
  - Validates corporate registration data
  - Custom error messages
  - Password confirmation validation
  - Email uniqueness check

### Views
- **`resources/views/auth/register-startup.blade.php`**
  - Startup registration form
  - Industry dropdown (11 options)
  - Funding stage dropdown (6 options)
  - Responsive design
  - Links to corporate registration and login

- **`resources/views/auth/register-corporate.blade.php`**
  - Corporate registration form
  - Industry dropdown (13 options)
  - Responsive design
  - Links to startup registration and login

## Modified Files

### Routes (`routes/web.php`)
Added new routes:
```php
Route::get('/register/startup', [RegisterController::class, 'showStartupForm'])->name('register.startup');
Route::post('/register/startup', [RegisterController::class, 'registerStartup'])->name('register.startup.store');
Route::get('/register/corporate', [RegisterController::class, 'showCorporateForm'])->name('register.corporate');
Route::post('/register/corporate', [RegisterController::class, 'registerCorporate'])->name('register.corporate.store');
```

### Views
- **`resources/views/auth/login.blade.php`**
  - Added registration buttons for both startup and corporate
  - Improved layout with call-to-action

- **`resources/views/public/home.blade.php`**
  - Added "Register as Startup" button
  - Added "Register as Corporate" button
  - Replaced "View projects" with registration CTAs

## Registration Flow

### For Startups:
1. User visits `/register/startup`
2. Fills out registration form
3. System creates:
   - User account with role "startup"
   - Startup profile with status "pending"
   - Search keywords for discovery
4. User is automatically logged in
5. Redirected to startup dashboard with pending status message
6. Admin must approve account for full access

### For Corporates:
1. User visits `/register/corporate`
2. Fills out registration form
3. System creates:
   - User account with role "corporate"
   - Corporate profile with status "pending"
   - Search keywords for discovery
4. User is automatically logged in
5. Redirected to corporate dashboard with pending status message
6. Admin must approve account for full access

## Account Status

### Pending Status
- New accounts are created with `status: 'pending'`
- Users can log in and access their dashboard
- Limited functionality until approved
- Visible in admin dashboard for approval

### Approved Status
- Admin approves the account
- Full platform access granted
- Can participate in collaborations
- Visible in discovery/search

### Rejected Status
- Admin rejects the account with optional remark
- User can see rejection reason
- Account remains accessible but limited

## Industry Options

### Startup Industries:
- Technology
- Healthcare
- Finance
- Education
- E-commerce
- Manufacturing
- Energy
- Agriculture
- Real Estate
- Transportation
- Other

### Corporate Industries:
(Same as startup + additional options)
- Retail
- Telecommunications

### Funding Stages (Startups):
- Pre-seed
- Seed
- Series A
- Series B
- Series C+
- Bootstrapped

## Validation Rules

### Common Rules:
- Email must be unique across all users
- Password must meet Laravel's default requirements
- Password confirmation must match
- All required fields must be filled

### Startup Specific:
- Startup name: max 255 characters
- Founder name: max 255 characters
- Description: max 1000 characters (optional)

### Corporate Specific:
- Company name: max 255 characters
- Representative name: max 255 characters
- Collaboration interest: max 1000 characters (optional)

## Security Features

1. **Password Hashing**: All passwords are hashed using Laravel's Hash facade
2. **Email Uniqueness**: Prevents duplicate accounts
3. **CSRF Protection**: All forms include CSRF tokens
4. **Guest Middleware**: Registration routes only accessible to guests
5. **Auto-login**: Users are logged in after successful registration
6. **Session Regeneration**: Session is regenerated after registration

## User Experience

### Success Flow:
1. User fills form correctly
2. Account created successfully
3. Auto-logged in
4. Redirected to dashboard
5. Success message: "Registration successful! Your account is pending admin approval."

### Error Flow:
1. Validation errors displayed inline
2. Form data preserved (except passwords)
3. Clear error messages
4. User can correct and resubmit

## Admin Integration

### Admin Dashboard:
- Pending startups appear in "Pending startup approvals" section
- Pending corporates appear in "Pending corporate approvals" section
- Admin can approve or reject with remarks
- Approval count includes both startups and corporates

## Navigation Links

### Login Page:
- "Register as Startup" button
- "Register as Corporate" button

### Registration Pages:
- Link to login page
- Link to alternate registration (startup ↔ corporate)

### Home Page:
- "Register as Startup" button in hero section
- "Register as Corporate" button in hero section
- "Enter the network" (login) button

## Database Fields

### User Table:
- `name` - User's name
- `email` - Unique email address
- `password` - Hashed password
- `role` - startup/corporate
- `status` - active
- `email_verified_at` - Set to current timestamp
- `last_login_at` - Updated on login

### Startup Profile:
- All existing fields
- `status` - pending (on registration)
- `search_keywords` - Auto-generated

### Corporate Profile:
- All existing fields
- `status` - pending (on registration)
- `search_keywords` - Auto-generated

## Testing Checklist

- [ ] Startup registration with valid data
- [ ] Corporate registration with valid data
- [ ] Email uniqueness validation
- [ ] Password confirmation validation
- [ ] Required field validation
- [ ] Auto-login after registration
- [ ] Redirect to correct dashboard
- [ ] Pending status in admin dashboard
- [ ] Admin approval workflow
- [ ] Admin rejection with remark
- [ ] Navigation links work correctly
- [ ] Form data persistence on error
- [ ] Responsive design on mobile

## Future Enhancements

1. **Email Verification**: Send verification email before activation
2. **Email Notifications**: Notify admins of new registrations
3. **Approval Notifications**: Email users when approved/rejected
4. **Social Login**: Add OAuth providers (Google, LinkedIn)
5. **Profile Completion**: Guide users to complete profile after registration
6. **Captcha**: Add reCAPTCHA to prevent spam registrations
7. **Terms & Conditions**: Add T&C acceptance checkbox
8. **Multi-step Form**: Break registration into multiple steps
9. **Profile Preview**: Show preview before submission
10. **Bulk Registration**: Allow CSV import for corporate teams

## API Endpoints

### GET Routes:
- `GET /register/startup` - Show startup registration form
- `GET /register/corporate` - Show corporate registration form

### POST Routes:
- `POST /register/startup` - Process startup registration
- `POST /register/corporate` - Process corporate registration

## Error Handling

### Common Errors:
- **Email already exists**: "This email is already registered."
- **Password mismatch**: "Password confirmation does not match."
- **Validation failure**: Field-specific error messages
- **Database error**: "Registration failed. Please try again."

### Error Display:
- Inline field errors below each input
- Red text with clear messaging
- Form data preserved for correction
- CSRF token automatically included

## Notes

- Registration is only available to guest users (not logged in)
- All new accounts start with "pending" status
- Users can access dashboard immediately but with limited features
- Admin approval is required for full platform access
- Search keywords are automatically generated from profile data
- Passwords are hashed using bcrypt
- Sessions are regenerated after registration for security
