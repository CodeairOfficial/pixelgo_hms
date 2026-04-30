# Release Notes - v3.7.0

We are excited to announce the release of **System Update v3.7.0**! This update introduces a highly requested App Launcher system for both Super Admin and Owner panels, along with comprehensive multi-business theming.

## 🚀 What's New

- **Multi-Business Theming**: We've introduced 5 distinct, comprehensive themes for different business models: Hotel, Restaurant, Bar, Banquet, and Resort.
- **Admin App Launcher**: A brand-new app launcher system for the Super Admin panel. Navigate between modules (Dashboard, Users, Finance, Settings, Support) more easily than ever.
- **Owner App Launcher Improvements**: Enhanced the owner panel with a centralized app launcher and applied the modern system-wide header design.
- **Dynamic Contextual Sidebars**: The Super Admin sidebar now dynamically filters its menu options based on the active app context selected in the launcher.
- **System-Wide UI Consistency**: Applied the clean `system-header` design across all owner panel pages while preserving specific sidebar layouts.

## 🐛 Bug Fixes

- Fixed a `RouteNotFoundException` for `owner.hotels.index` that prevented owners from accessing the hotels listing.
- Fixed an `Undefined variable $sidenav` error in the Super Admin top navigation.
- Fixed an alignment issue where the App Launcher home icon was not perfectly centered within its circular button in both the owner and super admin topnav.

## 🛠 Improvements

- **Session-Based Context Switching**: Improved state management for the Super Admin panel, ensuring smooth transitions between different application modules.
- **Responsive UI Design**: Optimized the app launchers and module selection screens for all device sizes.
- **Fallback File Reading**: Added robust fallback mechanisms for missing navigation variables to prevent rendering errors.

---
*Thank you for your continued feedback and support! Please run `php artisan optimize:clear` after updating.*