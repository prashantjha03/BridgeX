# Quick Start Guide - Registration & Approval System

## For End Users

### How to Register as a Startup
1. Visit the home page at `/`
2. Click "Register as Startup" button
3. Fill out the registration form:
   - Startup Name
   - Founder Name
   - Email Address
   - Industry (select from dropdown)
   - Funding Stage (select from dropdown)
   - Description (optional)
   - Password
   - Confirm Password
4. Click "Create Startup Account"
5. You'll be automatically logged in and redirected to your dashboard
6. Wait for admin approval to access full features

### How to Register as a Corporate
1. Visit the home page at `/`
2. Click "Register as Corporate" button
3. Fill out the registration form:
   - Company Name
   - Representative Name
   - Email Address
   - Industry (select from dropdown)
   - Collaboration Interest (optional)
   - Password
   - Confirm Password
4. Click "Create Corporate Account"
5. You'll be automatically logged in and redirected to your dashboard
6. Wait for admin approval to access full features

### Alternative Registration Paths
- From login page: Click registration buttons below the login form
- Direct URLs:
  - Startup: `/register/startup`
  - Corporate: `/register/corporate`

---

## For Admins

### How to Approve Accounts

#### Approve a Startup
1. Log in to admin dashboard at `/admin/dashboard`
2. Scroll to "Pending startup approvals" section
3. Review the startup information
4. Click "Approve" button
5. Account is immediately approved

#### Approve a Corporate
1. Log in to admin dashboard at `/admin/dashboard`
2. Scroll to "Pending corporate approvals" section
3. Review the corporate information
4. Click "Approve" button
5. Account is immediately approved

### How to Reject Accounts

#### Reject a Startup
1. Log in to admin dashboard at `/admin/dashboard`
2. Scroll to "Pending startup approvals" section
3. Review the startup information
4. Click "Reject" button
5. Modal opens with rejection form
6. Enter rejection reason (optional, max 500 characters)
7. Click "Reject" button in modal
8. Account is rejected with remark saved

#### Reject a Corporate
1. Log in to admin dashboard at `/admin/dashboard`
2. Scroll to "Pending corporate approvals" section
3. Review the corporate information
4. Click "Reject" button
5. Modal opens with rejection form
6. Enter rejection reason (optional, max 500 characters)
7. Click "Reject" button in modal
8. Account is rejected with remark saved

### Rejection Modal Tips
- Press ESC to close modal without rejecting
- Click outside modal to close without rejecting
- Rejection remark is optional but recommended
- Maximum 500 characters for rejection remark
- Remark is saved in database for reference

---

## URLs Reference

### Public Pages
- Home: `/`
- Login: `/login`
- Startup Registration: `/register/startup`
- Corporate Registration: `/register/corporate`

### Admin Pages
- Admin Login: `/admin/login`
- Admin Dashboard: `/admin/dashboard`
- User Management: `/admin/users`

### API Endpoints
- POST `/register/startup` - Process startup registration
- POST `/register/corporate` - Process corporate registration
- PATCH `/admin/startups/{id}/approve` - Approve startup
- PATCH `/admin/startups/{id}/reject` - Reject startup
- PATCH `/admin/corporates/{id}/approve` - Approve corporate
- PATCH `/admin/corporates/{id}/reject` - Reject corporate

---

## Account Statuses

### Pending
- Default status for new registrations
- User can log in and access dashboard
- Limited functionality
- Visible in admin approval queue

### Approved
- Full platform access
- Can participate in collaborations
- Visible in discovery/search
- All features unlocked

### Rejected
- Account remains accessible
- Limited functionality
- Rejection remark visible to user
- Can contact admin for reconsideration

---

## Common Questions

### Q: Can users register without admin approval?
A: Yes, users can register and access their dashboard immediately, but full features require admin approval.

### Q: What happens after registration?
A: Users are automatically logged in and redirected to their dashboard with a pending status message.

### Q: Can rejected users re-register?
A: No, the email is already in use. They should contact admin for reconsideration.

### Q: Is the rejection remark required?
A: No, it's optional but recommended to provide feedback to the user.

### Q: Who can approve/reject accounts?
A: Only users with Admin or Super Admin roles.

### Q: Can users see their rejection remark?
A: The system stores it, but you'll need to implement a view for users to see it.

### Q: What if a user forgets their password?
A: You'll need to implement password reset functionality (not included in this implementation).

---

## Troubleshooting

### Registration Issues

**Problem**: Email already exists error
- **Solution**: User should use login instead of registration

**Problem**: Password confirmation doesn't match
- **Solution**: Ensure both password fields have identical values

**Problem**: Form validation errors
- **Solution**: Check all required fields are filled correctly

**Problem**: Registration fails with generic error
- **Solution**: Check database connection and logs

### Approval Issues

**Problem**: Pending accounts not showing in admin dashboard
- **Solution**: Check account status is "pending" in database

**Problem**: Approve/Reject buttons not working
- **Solution**: Check user has admin or super_admin role

**Problem**: Rejection modal not opening
- **Solution**: Check JavaScript console for errors

**Problem**: Rejection remark not saving
- **Solution**: Check database field exists and form validation

---

## Best Practices

### For Admins
1. Review accounts promptly to improve user experience
2. Always provide rejection remarks for transparency
3. Check for duplicate or spam registrations
4. Monitor pending approval queue regularly
5. Keep rejection remarks professional and constructive

### For Users
1. Provide accurate information during registration
2. Use a valid email address
3. Choose appropriate industry and funding stage
4. Write clear descriptions to help approval process
5. Wait for approval before expecting full access

---

## Security Notes

- All passwords are hashed using bcrypt
- CSRF protection is enabled on all forms
- Email addresses must be unique
- Only admins can approve/reject accounts
- Sessions are regenerated after registration
- Guest middleware prevents logged-in users from registering

---

## Support

For issues or questions:
1. Check this guide first
2. Review the detailed documentation:
   - `REGISTRATION_SYSTEM.md`
   - `APPROVAL_SYSTEM_CHANGES.md`
   - `IMPLEMENTATION_SUMMARY.md`
3. Check application logs
4. Contact system administrator

---

## Quick Commands

### Check Pending Accounts (MongoDB)
```javascript
// In MongoDB shell
db.startups.find({ status: "pending" })
db.corporates.find({ status: "pending" })
```

### Count Pending Accounts
```javascript
db.startups.countDocuments({ status: "pending" })
db.corporates.countDocuments({ status: "pending" })
```

### Find Rejected Accounts
```javascript
db.startups.find({ status: "rejected" })
db.corporates.find({ status: "rejected" })
```

### View Rejection Remarks
```javascript
db.startups.find({ 
  status: "rejected", 
  rejection_remark: { $exists: true, $ne: null } 
})
```

---

## Version Information

- **Implementation Date**: May 10, 2026
- **Laravel Version**: Compatible with Laravel 10+
- **Database**: MongoDB
- **Features**: Registration + Approval System
- **Status**: Production Ready

---

## Next Steps

After implementing these features, consider:
1. Adding email notifications
2. Implementing password reset
3. Adding email verification
4. Creating user profile completion wizard
5. Adding analytics dashboard
6. Implementing bulk approval
7. Adding approval history/audit log
