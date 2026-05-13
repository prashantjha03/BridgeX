# Sidebar Navigation - Quick Reference Card

## 🚀 Quick Add Menu Item

```blade
<x-nav-link 
    :href="route('your.route')" 
    :active="request()->routeIs('your.route')" 
    icon="iconname">
    Menu Label
</x-nav-link>
```

---

## 📋 Available Icons

| Icon | Code | Icon | Code |
|------|------|------|------|
| 🏠 | `home` | 👤 | `user` |
| 👥 | `users` | 📊 | `chart` |
| 💼 | `briefcase` | 📄 | `document` |
| 🔔 | `bell` | 🔍 | `search` |
| 🔖 | `bookmark` | 🤝 | `handshake` |
| ✉️ | `mail` | 🏢 | `building` |
| ✅ | `check` | 🚀 | `rocket` |
| ⚙️ | `cog` | 🛡️ | `shield` |
| 💾 | `database` | ❓ | `help` |

---

## 📂 File Locations

| File | Path |
|------|------|
| Layout | `resources/views/layouts/app.blade.php` |
| Nav Component | `resources/views/components/nav-link.blade.php` |
| Routes | `routes/web.php` |

---

## 🎯 Menu Items by Role

| Role | Items | Sections |
|------|-------|----------|
| Startup | 8 | Startup, Account |
| Corporate | 10 | Corporate, Account |
| Admin | 11 | Administration, Account |
| Super Admin | 15 | Administration, System, Account |
| Employee | 7 | Employee, Account |

---

## 🎨 Quick Styling Reference

### Active State
```
bg-teal-50 text-teal-700
```

### Inactive State
```
text-stone-600 hover:bg-stone-100 hover:text-stone-950
```

### Section Header
```blade
<div class="mt-4 mb-2">
    <p class="px-3 text-xs font-semibold uppercase tracking-wider text-stone-400">
        SECTION NAME
    </p>
</div>
```

---

## 🔧 Common Tasks

### Add New Section
```blade
<div class="mt-4 mb-2">
    <p class="px-3 text-xs font-semibold uppercase tracking-wider text-stone-400">
        NEW SECTION
    </p>
</div>
<x-nav-link :href="route('route')" :active="false" icon="icon">
    Item 1
</x-nav-link>
```

### Add New Icon
```blade
@case('newicon')
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="..." />
    </svg>
    @break
```

### Check Active Route
```blade
:active="request()->routeIs('route.name')"
:active="request()->routeIs('route.*')"  // Wildcard
```

---

## 📱 Responsive Classes

```
lg:grid lg:grid-cols-[17rem_1fr]  // Desktop layout
lg:sticky lg:top-0                 // Sticky sidebar
lg:h-screen lg:overflow-y-auto    // Scrollable
```

---

## 🎯 Role Checks

```blade
@if (auth()->user()->hasRole('startup'))
    <!-- Startup items -->
@endif

@if (auth()->user()->hasRole('corporate'))
    <!-- Corporate items -->
@endif

@if (auth()->user()->hasRole('admin', 'super_admin'))
    <!-- Admin items -->
@endif

@if (auth()->user()->hasRole('super_admin'))
    <!-- Super admin only -->
@endif

@if (auth()->user()->hasRole('employee'))
    <!-- Employee items -->
@endif
```

---

## 🐛 Troubleshooting

| Issue | Solution |
|-------|----------|
| Icon not showing | Check icon name in switch |
| Active state broken | Verify route name |
| Sidebar not sticky | Check `lg:sticky lg:top-0` |
| Items overlapping | Check flex/grid classes |

---

## 📚 Documentation

- **Full Guide**: `SIDEBAR_NAVIGATION.md`
- **Visual Guide**: `SIDEBAR_VISUAL_GUIDE.md`
- **Summary**: `SIDEBAR_IMPLEMENTATION_SUMMARY.md`
- **This Card**: `SIDEBAR_QUICK_REFERENCE.md`

---

## ✅ Pre-Deployment Checklist

- [ ] All menu items have correct routes
- [ ] Icons render properly
- [ ] Active states work
- [ ] Responsive on mobile
- [ ] Tested all roles
- [ ] Documentation updated

---

**Version**: 1.0.0 | **Date**: May 10, 2026 | **Status**: Production Ready
