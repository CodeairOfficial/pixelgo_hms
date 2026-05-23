import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';
import 'package:provider/provider.dart';
import '../../../auth/providers/auth_provider.dart';
import '../../users/screens/admin_users_screen.dart';
import '../../kyc/screens/admin_kyc_screen.dart';
import '../../tickets/screens/admin_support_tickets_screen.dart';
import '../../settings/screens/admin_general_settings_screen.dart';
import '../../settings/screens/admin_system_configuration_screen.dart';
import '../../settings/screens/admin_logo_icon_screen.dart';
import '../../settings/screens/admin_social_credential_screen.dart';
import '../../settings/screens/admin_cookie_screen.dart';
import '../../settings/screens/admin_custom_css_screen.dart';
import '../../settings/screens/admin_maintenance_screen.dart';
import '../../settings/screens/admin_robots_screen.dart';
import '../../settings/screens/admin_sitemap_screen.dart';
import '../../settings/screens/admin_seo_screen.dart';
import '../../settings/screens/admin_cloudflare_screen.dart';
import '../../settings/screens/admin_newsletter_settings_screen.dart';
import '../../themes/screens/admin_themes_screen.dart';
import '../../plans/screens/admin_plans_screen.dart';
import '../../language/screens/admin_language_screen.dart';
import '../../domains/screens/admin_domains_screen.dart';
import '../../locations/screens/admin_countries_screen.dart';
import '../../locations/screens/admin_cities_screen.dart';
import '../../locations/screens/admin_locations_screen.dart';
import '../../system/screens/admin_system_info_screen.dart';
import '../../system/screens/admin_server_info_screen.dart';
import '../../system/screens/admin_cache_screen.dart';
import '../../system/screens/admin_request_report_screen.dart';
import '../../vendors/screens/admin_vendors_screen.dart';
import '../../vendors/screens/admin_vendor_requests_screen.dart';
import '../../reports/screens/admin_reports_screen.dart';
import '../../system/screens/admin_system_update_screen.dart';
import '../../system/screens/admin_update_log_screen.dart';
import '../../changelog/screens/admin_changelog_screen.dart';
import '../../gateways/screens/admin_gateways_screen.dart';
import '../../payments/screens/admin_deposits_screen.dart';
import '../../payments/screens/admin_withdrawals_screen.dart';
import '../../ads/screens/admin_ads_screen.dart';
import '../../attributes/screens/admin_amenities_screen.dart';
import '../../attributes/screens/admin_bed_types_screen.dart';
import '../../attributes/screens/admin_facilities_screen.dart';
import '../../extensions/screens/admin_extensions_screen.dart';
import '../../frontend/screens/admin_manage_pages_screen.dart';
import '../../frontend/screens/admin_frontend_sections_screen.dart';
import '../../cron/screens/admin_cron_jobs_screen.dart';
import '../../cron/screens/admin_cron_logs_screen.dart';
import '../../notification/screens/admin_global_email_screen.dart';
import '../../notification/screens/admin_notification_templates_screen.dart';
import '../../notification/screens/admin_email_setting_screen.dart';
import '../../notification/screens/admin_sms_setting_screen.dart';
import '../../notification/screens/admin_push_setting_screen.dart';

class AdminDashboardScreen extends StatefulWidget {
  const AdminDashboardScreen({super.key});

  @override
  State<AdminDashboardScreen> createState() => _AdminDashboardScreenState();
}

class _AdminDashboardScreenState extends State<AdminDashboardScreen> {
  String _currentRoute = '/admin/dashboard';
  bool _isDrawerOpen = true;

  @override
  Widget build(BuildContext context) {
    final isDesktop = MediaQuery.of(context).size.width > 800;

    Widget bodyContent;

    if (_currentRoute == 'Manage Users|All Users') {
      bodyContent = const AdminUsersScreen(status: 'all');
    } else if (_currentRoute == 'Manage Users|Active Users') {
      bodyContent = const AdminUsersScreen(status: 'active');
    } else if (_currentRoute == 'Manage Users|Banned Users') {
      bodyContent = const AdminUsersScreen(status: 'banned');
    } else if (_currentRoute == 'Manage Users|Email Unverified') {
      bodyContent = const AdminUsersScreen(status: 'email-unverified');
    } else if (_currentRoute == 'Manage Users|Mobile Unverified') {
      bodyContent = const AdminUsersScreen(status: 'mobile-unverified');
    } else if (_currentRoute == 'Vendors / Owners|Active Vendors') {
      bodyContent = const AdminVendorsScreen(status: 'active');
    } else if (_currentRoute == 'Vendors / Owners|Banned Vendors') {
      bodyContent = const AdminVendorsScreen(status: 'banned');
    } else if (_currentRoute == 'Vendors / Owners|All Vendors') {
      bodyContent = const AdminVendorsScreen(status: 'all');
    } else if (_currentRoute == 'Vendor Requests') {
      bodyContent = const AdminVendorRequestsScreen();
    } else if (_currentRoute == 'KYC Management|Pending KYC') {
      bodyContent = const AdminKycScreen(status: 'pending');
    } else if (_currentRoute == 'KYC Management|Approved KYC') {
      bodyContent = const AdminKycScreen(status: 'approved');
    } else if (_currentRoute == 'KYC Management|Rejected KYC') {
      bodyContent = const AdminKycScreen(status: 'rejected');
    } else if (_currentRoute == 'Support Tickets|All Tickets') {
      bodyContent = const AdminSupportTicketsScreen(status: 'all');
    } else if (_currentRoute == 'Support Tickets|Pending Tickets') {
      bodyContent = const AdminSupportTicketsScreen(status: 'pending');
    } else if (_currentRoute == 'Support Tickets|Answered Tickets') {
      bodyContent = const AdminSupportTicketsScreen(status: 'answered');
    } else if (_currentRoute == 'Support Tickets|Closed Tickets') {
      bodyContent = const AdminSupportTicketsScreen(status: 'closed');
    } else if (_currentRoute == 'Payment Gateways|Automatic') {
      bodyContent = const AdminGatewaysScreen(type: 'automatic');
    } else if (_currentRoute == 'Payment Gateways|Manual') {
      bodyContent = const AdminGatewaysScreen(type: 'manual');
    } else if (_currentRoute == 'Payments|Pending Payments') {
      bodyContent = const AdminDepositsScreen(status: 'pending');
    } else if (_currentRoute == 'Payments|Approved Payments') {
      bodyContent = const AdminDepositsScreen(status: 'approved');
    } else if (_currentRoute == 'Payments|Successful Payments') {
      bodyContent = const AdminDepositsScreen(status: 'successful');
    } else if (_currentRoute == 'Payments|Rejected Payments') {
      bodyContent = const AdminDepositsScreen(status: 'rejected');
    } else if (_currentRoute == 'Payments|All Payments') {
      bodyContent = const AdminDepositsScreen(status: 'all');
    } else if (_currentRoute == 'Withdrawals|Pending Withdrawals') {
      bodyContent = const AdminWithdrawalsScreen(status: 'pending');
    } else if (_currentRoute == 'Withdrawals|Approved Withdrawals') {
      bodyContent = const AdminWithdrawalsScreen(status: 'approved');
    } else if (_currentRoute == 'Withdrawals|Rejected Withdrawals') {
      bodyContent = const AdminWithdrawalsScreen(status: 'rejected');
    } else if (_currentRoute == 'Withdrawals|All Withdrawals') {
      bodyContent = const AdminWithdrawalsScreen(status: 'all');
    } else if (_currentRoute == 'Manage Ads') {
      bodyContent = const AdminAdsScreen();
    } else if (_currentRoute == 'Global Attributes|Amenities') {
      bodyContent = const AdminAmenitiesScreen();
    } else if (_currentRoute == 'Global Attributes|Facilities') {
      bodyContent = const AdminFacilitiesScreen();
    } else if (_currentRoute == 'Global Attributes|Bed Types') {
      bodyContent = const AdminBedTypesScreen();
    } else if (_currentRoute == 'Theme Management|Themes') {
      bodyContent = const AdminThemesScreen();
    } else if (_currentRoute == 'Plan Management|Subscription Plans') {
      bodyContent = const AdminPlansScreen();
    } else if (_currentRoute == 'Language Management|Languages') {
      bodyContent = const AdminLanguageScreen();
    } else if (_currentRoute == 'Reports|Transaction Logs') {
      bodyContent = const AdminReportsScreen(reportType: 'transaction', title: 'Transaction Logs');
    } else if (_currentRoute == 'Reports|User Login History') {
      bodyContent = const AdminReportsScreen(reportType: 'login/history', title: 'User Login History');
    } else if (_currentRoute == 'Reports|Vendors Login History') {
      bodyContent = const AdminReportsScreen(reportType: 'login/owner/history', title: 'Vendors Login History');
    } else if (_currentRoute == 'Reports|Notification History') {
      bodyContent = const AdminReportsScreen(reportType: 'notification/history', title: 'Notification History');
    } else if (_currentRoute == 'Notification Settings|Global Email Template') {
      bodyContent = const AdminGlobalEmailScreen();
    } else if (_currentRoute == 'Notification Settings|Notification Templates') {
      bodyContent = const AdminNotificationTemplatesScreen();
    } else if (_currentRoute == 'Notification Settings|Email Settings') {
      bodyContent = const AdminEmailSettingScreen();
    } else if (_currentRoute == 'Notification Settings|SMS Settings') {
      bodyContent = const AdminSmsSettingScreen();
    } else if (_currentRoute == 'Notification Settings|Push Settings') {
      bodyContent = const AdminPushSettingScreen();
    } else if (_currentRoute == 'System Settings|General Settings') {
      bodyContent = const AdminGeneralSettingsScreen();
    } else if (_currentRoute == 'System Settings|System Configuration') {
      bodyContent = const AdminSystemConfigurationScreen();
    } else if (_currentRoute == 'System Settings|Logo & Icon') {
      bodyContent = const AdminLogoIconScreen();
    } else if (_currentRoute == 'System Settings|Social Credentials') {
      bodyContent = const AdminSocialCredentialsScreen();
    } else if (_currentRoute == 'System Settings|Cookie Policy') {
      bodyContent = const AdminCookieScreen();
    } else if (_currentRoute == 'System Settings|Custom CSS') {
      bodyContent = const AdminCustomCssScreen();
    } else if (_currentRoute == 'System Settings|Maintenance Mode') {
      bodyContent = const AdminMaintenanceScreen();
    } else if (_currentRoute == 'System Settings|Robots.txt') {
      bodyContent = const AdminRobotsScreen();
    } else if (_currentRoute == 'System Settings|Sitemap XML') {
      bodyContent = const AdminSitemapScreen();
    } else if (_currentRoute == 'System Settings|SEO Configuration') {
      bodyContent = const AdminSeoScreen();
    } else if (_currentRoute == 'System Settings|Extensions') {
      bodyContent = const AdminExtensionsScreen();
    } else if (_currentRoute == 'System Settings|Manage Pages') {
      bodyContent = const AdminManagePagesScreen();
    } else if (_currentRoute == 'System Settings|Frontend Sections') {
      bodyContent = const AdminFrontendSectionsScreen(sectionKey: 'banner'); // Defaulting to banner as example
    } else if (_currentRoute == 'System Settings|Cron Jobs') {
      bodyContent = const AdminCronJobsScreen();
    } else if (_currentRoute == 'System Settings|Custom Domains') {
      bodyContent = const AdminDomainsScreen();
    } else if (_currentRoute == 'System Settings|Cloudflare') {
      bodyContent = const AdminCloudflareScreen();
    } else if (_currentRoute == 'System Settings|Newsletter Settings') {
      bodyContent = const AdminNewsletterSettingsScreen();
    } else if (_currentRoute == 'Manage Locations|Countries') {
      bodyContent = const AdminCountriesScreen();
    } else if (_currentRoute == 'Manage Locations|Cities') {
      bodyContent = const AdminCitiesScreen();
    } else if (_currentRoute == 'Manage Locations|Locations') {
      bodyContent = const AdminLocationsScreen();
    } else if (_currentRoute == 'Extra|Application') {
      bodyContent = const AdminSystemInfoScreen();
    } else if (_currentRoute == 'Extra|Server') {
      bodyContent = const AdminServerInfoScreen();
    } else if (_currentRoute == 'Extra|Cache') {
      bodyContent = const AdminCacheScreen();
    } else if (_currentRoute == 'Extra|System Update') {
      bodyContent = const AdminSystemUpdateScreen();
    } else if (_currentRoute == 'Extra|Update Log') {
      bodyContent = const AdminUpdateLogScreen();
    } else if (_currentRoute == 'Report & Request') {
      bodyContent = const AdminRequestReportScreen();
    } else if (_currentRoute == 'Changelog Management|Logs') {
      bodyContent = const AdminChangelogScreen();
    } else {
      bodyContent = const Center(child: Text('Admin Dashboard Overview'));
    }

    if (isDesktop) {
      return Scaffold(
        body: Row(
          children: [
            SizedBox(
              width: 280,
              child: _buildSidebar(),
            ),
            Expanded(child: bodyContent),
          ],
        ),
      );
    }

    return Scaffold(
      appBar: AppBar(
        title: Text(_currentRoute.split('|').last),
        actions: [
          IconButton(icon: const Icon(Icons.logout), onPressed: () => _logout(context)),
        ],
      ),
      drawer: Drawer(child: _buildSidebar()),
      body: bodyContent,
    );
  }

  Widget _buildSidebar() {
    return Container(
      color: Colors.blueGrey.shade900,
      child: ListView(
        padding: EdgeInsets.zero,
        children: [
          const DrawerHeader(
            decoration: BoxDecoration(color: Colors.blueGrey),
            child: Text('PixelGo Admin', style: TextStyle(color: Colors.white, fontSize: 24)),
          ),
          _buildNavItem(Icons.dashboard, 'Dashboard'),
          _buildGroup('Manage Users', Icons.group, [
            'All Users',
            'Active Users',
            'Banned Users',
            'Email Unverified',
            'Mobile Unverified',
            'Send Notification',
          ]),
          _buildNavItem(Icons.handshake, 'Vendor Requests'),
          _buildGroup('Vendors / Owners', Icons.hotel, [
            'Active Vendors',
            'Banned Vendors',
            'All Vendors',
            'Send Notification',
          ]),
          _buildGroup('KYC Management', Icons.badge, [
            'Pending KYC',
            'Approved KYC',
            'Rejected KYC',
          ]),
          _buildGroup('Plan Management', Icons.card_membership, [
            'Subscription Plans',
          ]),
          _buildNavItem(Icons.ad_units, 'Manage Ads'),
          _buildGroup('Global Attributes', Icons.build, [
            'Amenities',
            'Facilities',
            'Bed Types',
          ]),
          _buildGroup('Payment Gateways', Icons.payment, [
            'Automatic',
            'Manual',
          ]),
          _buildGroup('Payments', Icons.account_balance_wallet, [
            'Pending Payments',
            'Approved Payments',
            'Successful Payments',
            'Rejected Payments',
            'All Payments',
          ]),
          _buildGroup('Withdrawals', Icons.money_off, [
            'Pending Withdrawals',
            'Approved Withdrawals',
            'Rejected Withdrawals',
            'All Withdrawals',
          ]),
          _buildGroup('Support Tickets', Icons.support_agent, [
            'All Tickets',
            'Pending Tickets',
            'Answered Tickets',
            'Closed Tickets',
          ]),
          _buildGroup('Theme Management', Icons.brush, [
            'Themes',
          ]),
          _buildGroup('Manage Locations', Icons.public, [
            'Countries',
            'Cities',
            'Locations',
          ]),
          _buildGroup('Language Management', Icons.language, [
            'Languages',
          ]),
          _buildGroup('Reports', Icons.bar_chart, [
            'Transaction Logs',
            'User Login History',
            'Vendors Login History',
            'Notification History',
          ]),
          _buildGroup('Notification Settings', Icons.notifications, [
            'Global Email Template',
            'Notification Templates',
            'Email Settings',
            'SMS Settings',
            'Push Settings',
          ]),
          _buildGroup('System Settings', Icons.settings, [
            'General Settings',
            'Newsletter Settings',
            'System Configuration',
            'Logo & Icon',
            'Social Credentials',
            'Cookie Policy',
            'Custom CSS',
            'Maintenance Mode',
            'Robots.txt',
            'Sitemap XML',
            'SEO Configuration',
            'Extensions',
            'Manage Pages',
            'Frontend Sections',
            'Cron Jobs',
            'Custom Domains',
            'Cloudflare',
          ]),
          _buildGroup('Changelog Management', Icons.history, [
            'Logs',
          ]),
          _buildGroup('Extra', Icons.storage, [
            'Application',
            'Server',
            'Cache',
            'System Update',
            'Update Log',
          ]),
          _buildNavItem(Icons.bug_report, 'Report & Request'),
          const Divider(color: Colors.white24),
          ListTile(
            leading: const Icon(Icons.logout, color: Colors.white70),
            title: const Text('Logout', style: TextStyle(color: Colors.white70)),
            onTap: () => _logout(context),
          ),
        ],
      ),
    );
  }

  Widget _buildNavItem(IconData icon, String title) {
    final isSelected = _currentRoute == title;
    return ListTile(
      leading: Icon(icon, color: isSelected ? Colors.white : Colors.white70),
      title: Text(title, style: TextStyle(color: isSelected ? Colors.white : Colors.white70)),
      selected: isSelected,
      selectedTileColor: Colors.blue.withOpacity(0.2),
      onTap: () {
        setState(() => _currentRoute = title);
        if (MediaQuery.of(context).size.width <= 800) Navigator.pop(context);
      },
    );
  }

  Widget _buildGroup(String title, IconData icon, List<String> children) {
    final isExpanded = _currentRoute.startsWith('$title|');
    return ExpansionTile(
      initiallyExpanded: isExpanded,
      leading: Icon(icon, color: Colors.white70),
      title: Text(title, style: const TextStyle(color: Colors.white70)),
      iconColor: Colors.white,
      collapsedIconColor: Colors.white70,
      children: children.map((child) {
        final fullRoute = '$title|$child';
        final isSelected = _currentRoute == fullRoute;
        return ListTile(
          contentPadding: const EdgeInsets.only(left: 50, right: 16),
          title: Text(child, style: TextStyle(color: isSelected ? Colors.white : Colors.white54, fontSize: 14)),
          selected: isSelected,
          selectedTileColor: Colors.blue.withOpacity(0.2),
          onTap: () {
            setState(() => _currentRoute = fullRoute);
            if (MediaQuery.of(context).size.width <= 800) Navigator.pop(context);
          },
        );
      }).toList(),
    );
  }

  Future<void> _logout(BuildContext context) async {
    await context.read<AuthProvider>().logout();
    if (context.mounted) {
      context.go('/login');
    }
  }
}
