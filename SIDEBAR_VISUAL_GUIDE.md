# Sidebar Navigation - Visual Guide

## Complete Sidebar Structure by Role

---

## 🚀 Startup Dashboard Sidebar

```
┌─────────────────────────────────┐
│  [BX] BridgeX                   │
│       Startup                   │
├─────────────────────────────────┤
│                                 │
│  🏠 Dashboard                   │
│                                 │
│  ─── STARTUP ───                │
│  👤 My Profile                  │
│  📊 Analytics                   │
│  💼 Collaboration Requests      │
│  📄 Projects & Portfolio        │
│  🔔 Notifications               │
│                                 │
│  ─── ACCOUNT ───                │
│  👤 Account Settings            │
│  ❓ Help & Support              │
│                                 │
├─────────────────────────────────┤
│  [↪️ Logout]                    │
└─────────────────────────────────┘
```

**Total Items**: 9 menu items

---

## 🏢 Corporate Dashboard Sidebar

```
┌─────────────────────────────────┐
│  [BX] BridgeX                   │
│       Corporate                 │
├─────────────────────────────────┤
│                                 │
│  🏠 Dashboard                   │
│                                 │
│  ─── CORPORATE ───              │
│  🔍 Discover Startups           │
│  🔖 Saved Startups              │
│  🤝 Active Collaborations       │
│  ✉️  Sent Requests              │
│  🏢 Company Profile             │
│  📊 Analytics                   │
│  🔔 Notifications               │
│                                 │
│  ─── ACCOUNT ───                │
│  👤 Account Settings            │
│  ❓ Help & Support              │
│                                 │
├─────────────────────────────────┤
│  [↪️ Logout]                    │
└─────────────────────────────────┘
```

**Total Items**: 11 menu items

---

## 👨‍💼 Admin Dashboard Sidebar

```
┌─────────────────────────────────┐
│  [BX] BridgeX                   │
│       Admin                     │
├─────────────────────────────────┤
│                                 │
│  🏠 Dashboard                   │
│                                 │
│  ─── ADMINISTRATION ───         │
│  📊 Overview                    │
│  👥 User Management             │
│  ✅ Pending Approvals           │
│  🚀 Startups                    │
│  🏢 Corporates                  │
│  🤝 Collaborations              │
│  📄 Reports                     │
│  🔔 Activity Log                │
│                                 │
│  ─── ACCOUNT ───                │
│  👤 Account Settings            │
│  ❓ Help & Support              │
│                                 │
├─────────────────────────────────┤
│  [↪️ Logout]                    │
└─────────────────────────────────┘
```

**Total Items**: 12 menu items

---

## 🔐 Super Admin Dashboard Sidebar

```
┌─────────────────────────────────┐
│  [BX] BridgeX                   │
│       Super Admin               │
├─────────────────────────────────┤
│                                 │
│  🏠 Dashboard                   │
│                                 │
│  ─── ADMINISTRATION ───         │
│  📊 Overview                    │
│  👥 User Management             │
│  ✅ Pending Approvals           │
│  🚀 Startups                    │
│  🏢 Corporates                  │
│  🤝 Collaborations              │
│  📄 Reports                     │
│  🔔 Activity Log                │
│                                 │
│  ─── SYSTEM ───                 │
│  ⚙️  System Settings            │
│  🛡️  Security                   │
│  💾 Database                    │
│  ✉️  Email Templates            │
│                                 │
│  ─── ACCOUNT ───                │
│  👤 Account Settings            │
│  ❓ Help & Support              │
│                                 │
├─────────────────────────────────┤
│  [↪️ Logout]                    │
└─────────────────────────────────┘
```

**Total Items**: 16 menu items

---

## 👔 Employee Dashboard Sidebar

```
┌─────────────────────────────────┐
│  [BX] BridgeX                   │
│       Employee                  │
├─────────────────────────────────┤
│                                 │
│  🏠 Dashboard                   │
│                                 │
│  ─── EMPLOYEE ───               │
│  💼 My Tasks                    │
│  🚀 Startups                    │
│  🤝 Collaborations              │
│  📄 Reports                     │
│                                 │
│  ─── ACCOUNT ───                │
│  👤 Account Settings            │
│  ❓ Help & Support              │
│                                 │
├─────────────────────────────────┤
│  [↪️ Logout]                    │
└─────────────────────────────────┘
```

**Total Items**: 8 menu items

---

## 📊 Menu Items Comparison

| Role         | Dashboard | Role-Specific | System | Account | Total |
|--------------|-----------|---------------|--------|---------|-------|
| Startup      | 1         | 5             | 0      | 2       | 8     |
| Corporate    | 1         | 7             | 0      | 2       | 10    |
| Admin        | 1         | 8             | 0      | 2       | 11    |
| Super Admin  | 1         | 8             | 4      | 2       | 15    |
| Employee     | 1         | 4             | 0      | 2       | 7     |

---

## 🎨 Visual States

### Active State
```
┌─────────────────────────────────┐
│  [🏠 Dashboard]                 │  ← Light teal background
│   ▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔  │     Teal text
└─────────────────────────────────┘
```

### Inactive State
```
┌─────────────────────────────────┐
│   🏠 Dashboard                  │  ← White/transparent background
│                                 │     Gray text
└─────────────────────────────────┘
```

### Hover State
```
┌─────────────────────────────────┐
│  [🏠 Dashboard]                 │  ← Light gray background
│   ▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔  │     Dark text
└─────────────────────────────────┘
```

### Section Header
```
┌─────────────────────────────────┐
│   ─── ADMINISTRATION ───        │  ← Uppercase, small text
│                                 │     Light gray color
└─────────────────────────────────┘
```

---

## 📱 Responsive Behavior

### Desktop View (≥ 1024px)
```
┌──────────────┬────────────────────────────┐
│              │                            │
│   Sidebar    │      Main Content          │
│   (Fixed)    │      (Scrollable)          │
│   17rem      │                            │
│              │                            │
│   [Sticky]   │                            │
│   [Scroll]   │                            │
│              │                            │
└──────────────┴────────────────────────────┘
```

### Mobile View (< 1024px)
```
┌────────────────────────────────────────┐
│  [BX] BridgeX  [Menu Items Wrap]      │
├────────────────────────────────────────┤
│                                        │
│         Main Content                   │
│         (Full Width)                   │
│                                        │
└────────────────────────────────────────┘
```

---

## 🎯 Icon Reference

### Navigation Icons

```
🏠  home        - Dashboard/Home
👤  user        - Profile/Account
👥  users       - User Management
📊  chart       - Analytics/Statistics
💼  briefcase   - Business/Tasks
📄  document    - Documents/Files
🔔  bell        - Notifications/Alerts
🔍  search      - Search/Discovery
🔖  bookmark    - Saved/Favorites
🤝  handshake   - Collaboration/Partnership
✉️   mail        - Messages/Email
🏢  building    - Company/Corporate
✅  check       - Approval/Verification
🚀  rocket      - Startup/Launch
⚙️   cog         - Settings/Configuration
🛡️   shield      - Security/Protection
💾  database    - Database/Storage
❓  help        - Help/Support
↪️   logout      - Sign Out
```

---

## 🔄 User Flow Examples

### Startup User Journey
```
Login → Dashboard → My Profile → Edit Info → Save
                 ↓
                 Analytics → View Metrics
                 ↓
                 Collaboration Requests → Accept/Decline
                 ↓
                 Projects & Portfolio → Add Project
```

### Corporate User Journey
```
Login → Dashboard → Discover Startups → Search/Filter
                 ↓
                 View Startup → Save Startup
                 ↓
                 Saved Startups → Send Request
                 ↓
                 Sent Requests → Track Status
                 ↓
                 Active Collaborations → Manage
```

### Admin User Journey
```
Login → Dashboard → Pending Approvals → Review
                 ↓
                 Approve/Reject → Add Remark
                 ↓
                 User Management → View All Users
                 ↓
                 Reports → Generate Report
                 ↓
                 Activity Log → Monitor Activity
```

---

## 💡 Design Principles

### 1. Clarity
- Clear labels
- Recognizable icons
- Logical grouping

### 2. Consistency
- Uniform spacing
- Consistent styling
- Predictable behavior

### 3. Efficiency
- Quick access to common tasks
- Minimal clicks required
- Keyboard shortcuts ready

### 4. Flexibility
- Role-based content
- Expandable structure
- Easy to customize

### 5. Accessibility
- Screen reader friendly
- Keyboard navigable
- High contrast

---

## 🎨 Color Palette

### Active State
- Background: `#F0FDFA` (teal-50)
- Text: `#0F766E` (teal-700)

### Inactive State
- Text: `#57534E` (stone-600)
- Hover Background: `#F5F5F4` (stone-100)
- Hover Text: `#0C0A09` (stone-950)

### Section Headers
- Text: `#A8A29E` (stone-400)

### Borders
- Color: `#E7E5E4` (stone-200)

---

## 📐 Spacing & Sizing

### Sidebar
- Width: `17rem` (272px)
- Padding: `1rem` (16px)

### Menu Items
- Padding: `0.75rem` (12px) horizontal
- Padding: `0.5rem` (8px) vertical
- Gap: `0.75rem` (12px) between icon and text

### Icons
- Size: `1.25rem` (20px)
- Stroke Width: `2px`

### Section Headers
- Margin Top: `1rem` (16px)
- Margin Bottom: `0.5rem` (8px)
- Font Size: `0.75rem` (12px)

---

## 🚀 Quick Start

### For Developers

1. **Sidebar is in**: `resources/views/layouts/app.blade.php`
2. **Nav component**: `resources/views/components/nav-link.blade.php`
3. **Add new item**:
   ```blade
   <x-nav-link :href="route('your.route')" :active="false" icon="iconname">
       Menu Label
   </x-nav-link>
   ```

### For Designers

1. **Icons**: Use Heroicons style SVG
2. **Colors**: Follow Tailwind stone/teal palette
3. **Spacing**: Use Tailwind spacing scale
4. **Typography**: Use existing font classes

---

## 📝 Notes

- All menu items are functional links
- Icons enhance visual recognition
- Section headers improve organization
- Logout button always at bottom
- Responsive design for all devices
- Sticky sidebar on desktop
- Scrollable for long menus

---

## 🎓 Best Practices

1. **Keep menu items concise** (2-3 words max)
2. **Use descriptive icons** that match function
3. **Group related items** under sections
4. **Maintain consistent ordering** across roles
5. **Test on multiple devices** before deployment
6. **Gather user feedback** regularly
7. **Update documentation** when changing structure

---

**Last Updated**: May 10, 2026  
**Version**: 1.0.0  
**Status**: Production Ready
