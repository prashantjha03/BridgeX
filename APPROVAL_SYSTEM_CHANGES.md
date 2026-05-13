# Admin Approval System Implementation

## Overview
Added a comprehensive approval system for both Corporate and Startup accounts in the admin dashboard. Admins can now approve or reject accounts, with the ability to provide rejection remarks.

## Changes Made

### 1. New Files Created

#### `app/Enums/CorporateStatus.php`
- Created enum for corporate account statuses: PENDING, APPROVED, REJECTED
- Mirrors the existing StartupStatus enum

#### `app/Http/Requests/Admin/RejectAccountRequest.php`
- Form request validation for rejection with optional remark
- Validates rejection_remark field (max 500 characters)

#### `database/migrations/2026_05_10_002111_add_approval_fields_to_corporates_and_startups.php`
- Migration documentation for MongoDB schema changes
- Documents new fields for approval tracking

### 2. Modified Files

#### `app/Models/Corporate.php`
- Added fields: `status`, `approved_at`, `rejected_at`, `reviewed_by`, `rejection_remark`
- Added datetime casts for `approved_at` and `rejected_at`

#### `app/Models/Startup.php`
- Added field: `rejection_remark`
- Existing approval fields already present

#### `app/Repositories/CorporateRepository.php`
- Added `pending()` - Get pending corporates for approval
- Added `pendingCount()` - Count pending corporates
- Added `approvedCount()` - Count approved corporates
- Added `approve()` - Approve a corporate account
- Added `reject()` - Reject a corporate account with optional remark

#### `app/Repositories/StartupRepository.php`
- Added `rejectWithRemark()` - Reject startup with optional remark
- Existing `reject()` method updated to clear rejection_remark

#### `app/Policies/CorporatePolicy.php`
- Added `approve()` - Authorization for approving corporates
- Added `reject()` - Authorization for rejecting corporates
- Only ADMIN and SUPER_ADMIN roles can approve/reject

#### `app/Http/Controllers/Dashboard/AdminDashboardController.php`
- Updated `reject()` - Now accepts rejection remark for startups
- Added `approveCorporate()` - Approve corporate accounts
- Added `rejectCorporate()` - Reject corporate accounts with remark
- Uses RejectAccountRequest for validation

#### `app/Services/DashboardService.php`
- Updated `admin()` method to include:
  - `pendingCorporates` - List of pending corporate accounts
  - Updated `pendingApprovals` count to include both startups and corporates

#### `routes/web.php`
- Added route: `PATCH /admin/corporates/{corporate}/approve`
- Added route: `PATCH /admin/corporates/{corporate}/reject`

#### `resources/views/admin/dashboard.blade.php`
- Added new section for "Pending corporate approvals"
- Updated startup rejection to use modal with remark field
- Added rejection modal with:
  - Textarea for rejection remark (max 500 characters)
  - Cancel and Reject buttons
  - Dynamic form action based on entity type
- Added JavaScript for modal functionality
- Improved UI with better spacing and organization

## Features

### Approval Workflow
1. **Startup Approval**
   - Admin can approve startups with one click
   - Admin can reject startups with optional remark
   - Rejection remark is stored in database

2. **Corporate Approval**
   - Admin can approve corporate accounts with one click
   - Admin can reject corporate accounts with optional remark
   - Rejection remark is stored in database

3. **Rejection Modal**
   - Clean modal interface for rejection
   - Optional remark field (max 500 characters)
   - Character count indicator
   - Keyboard shortcuts (ESC to close)
   - Click outside to close

### Database Fields

#### Corporates Collection
- `status` - pending/approved/rejected
- `approved_at` - timestamp of approval
- `rejected_at` - timestamp of rejection
- `reviewed_by` - user_id of admin who reviewed
- `rejection_remark` - reason for rejection

#### Startups Collection
- `rejection_remark` - reason for rejection (new)
- Other approval fields already existed

## Authorization
- Only users with ADMIN or SUPER_ADMIN roles can approve/reject accounts
- Authorization is enforced through policies

## UI/UX Improvements
- Separate sections for startup and corporate approvals
- Consistent button styling
- Modal-based rejection for better UX
- Clear visual feedback with status messages
- Responsive design for mobile and desktop

## Usage

### For Admins
1. Navigate to Admin Dashboard
2. View pending startups and corporates
3. Click "Approve" to approve an account
4. Click "Reject" to open rejection modal
5. Optionally enter rejection reason
6. Confirm rejection

### Status Messages
- Success: "{Entity Name} approved."
- Success: "{Entity Name} rejected."

## Next Steps (Optional Enhancements)
1. Add email notifications for approval/rejection
2. Display rejection remarks to rejected users
3. Add bulk approval functionality
4. Add filtering and search for pending accounts
5. Add approval history/audit log
6. Add ability to revert rejections
