import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:hotel_app/core/theme/app_theme.dart';
import 'package:hotel_app/features/auth/presentation/providers/auth_provider.dart';
import 'package:hotel_app/core/utils/error_message_utils.dart';

/// Website Settings screen with tabs - matches owner/website/settings.blade.php
/// Has 4 tabs: General, Theme, SEO, Analytics
class WebsiteSettingsScreen extends ConsumerStatefulWidget {
  const WebsiteSettingsScreen({super.key});

  @override
  ConsumerState<WebsiteSettingsScreen> createState() => _WebsiteSettingsScreenState();
}

class _WebsiteSettingsScreenState extends ConsumerState<WebsiteSettingsScreen> with SingleTickerProviderStateMixin {
  late TabController _tabController;
  bool _isLoading = true;
  bool _isSaving = false;
  String? _error;

  // General tab
  bool _isActive = false;
  String _primaryColor = '#000000';
  String _secondaryColor = '#ffffff';

  // SEO tab
  final _seoTitleController = TextEditingController();
  final _seoDescController = TextEditingController();
  final _seoKeywordsController = TextEditingController();

  // Analytics tab
  final _gaIdController = TextEditingController();
  final _fbPixelController = TextEditingController();

  @override
  void initState() {
    super.initState();
    _tabController = TabController(length: 4, vsync: this);
    _loadSettings();
  }

  @override
  void dispose() {
    _tabController.dispose();
    _seoTitleController.dispose();
    _seoDescController.dispose();
    _seoKeywordsController.dispose();
    _gaIdController.dispose();
    _fbPixelController.dispose();
    super.dispose();
  }

  Future<void> _loadSettings() async {
    setState(() { _isLoading = true; _error = null; });
    try {
      final client = ref.read(apiClientProvider);
      final response = await client.dio.get('owner/website/settings');
      final data = response.data;
      if (data is Map<String, dynamic>) {
        final settings = data['data'] ?? data;
        if (settings is Map<String, dynamic>) {
          // Unwrap nested key if present
          Map<String, dynamic> s = settings;
          if (!s.containsKey('is_active') && s.length == 1) {
            final first = s.values.first;
            if (first is Map<String, dynamic>) s = first;
          }
          _isActive = s['is_active'] == true || s['is_active'] == 1;
          _primaryColor = s['primary_color']?.toString() ?? '#000000';
          _secondaryColor = s['secondary_color']?.toString() ?? '#ffffff';
          _seoTitleController.text = s['seo_title']?.toString() ?? '';
          _seoDescController.text = s['seo_description']?.toString() ?? '';
          _seoKeywordsController.text = s['seo_keywords']?.toString() ?? '';
          _gaIdController.text = s['google_analytics_id']?.toString() ?? '';
          _fbPixelController.text = s['facebook_pixel_id']?.toString() ?? '';
        }
      }
    } catch (e) {
      _error = ErrorMessageUtils.generate(e);
    }
    setState(() => _isLoading = false);
  }

  Future<void> _saveSettings() async {
    setState(() => _isSaving = true);
    try {
      final client = ref.read(apiClientProvider);
      await client.dio.post('owner/website/settings', data: {
        'is_active': _isActive ? 1 : 0,
        'primary_color': _primaryColor,
        'secondary_color': _secondaryColor,
        'seo_title': _seoTitleController.text,
        'seo_description': _seoDescController.text,
        'seo_keywords': _seoKeywordsController.text,
        'google_analytics_id': _gaIdController.text,
        'facebook_pixel_id': _fbPixelController.text,
      });
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Settings saved successfully'), backgroundColor: Colors.green),
        );
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Error: ${ErrorMessageUtils.generate(e)}'), backgroundColor: Colors.red),
        );
      }
    }
    if (mounted) setState(() => _isSaving = false);
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.background,
      appBar: AppBar(
        title: const Text('Website Settings'),
        bottom: TabBar(
          controller: _tabController,
          isScrollable: true,
          indicatorColor: Colors.white,
          labelColor: Colors.white,
          unselectedLabelColor: Colors.white70,
          tabs: const [
            Tab(icon: Icon(Icons.settings, size: 18), text: 'General'),
            Tab(icon: Icon(Icons.palette, size: 18), text: 'Theme'),
            Tab(icon: Icon(Icons.search, size: 18), text: 'SEO'),
            Tab(icon: Icon(Icons.bar_chart, size: 18), text: 'Analytics'),
          ],
        ),
        actions: [
          if (!_isLoading && _error == null)
            TextButton.icon(
              onPressed: _isSaving ? null : _saveSettings,
              icon: _isSaving
                  ? SizedBox(width: 16.w, height: 16.w, child: const CircularProgressIndicator(strokeWidth: 2, color: Colors.white))
                  : const Icon(Icons.save, color: Colors.white),
              label: Text(_isSaving ? 'Saving...' : 'Save', style: const TextStyle(color: Colors.white)),
            ),
        ],
      ),
      body: _isLoading
          ? const Center(child: CircularProgressIndicator())
          : _error != null
              ? Center(
                  child: Column(
                    mainAxisAlignment: MainAxisAlignment.center,
                    children: [
                      Icon(Icons.error_outline, size: 48.sp, color: Colors.red),
                      SizedBox(height: 12.h),
                      Text(_error!, style: TextStyle(fontSize: 14.sp, color: Colors.grey)),
                      SizedBox(height: 16.h),
                      ElevatedButton(onPressed: _loadSettings, child: const Text('Retry')),
                    ],
                  ),
                )
              : TabBarView(
                  controller: _tabController,
                  children: [
                    _buildGeneralTab(),
                    _buildThemeTab(),
                    _buildSeoTab(),
                    _buildAnalyticsTab(),
                  ],
                ),
    );
  }

  Widget _buildGeneralTab() {
    return ListView(
      padding: EdgeInsets.all(16.w),
      children: [
        // Website Status
        Card(
          child: SwitchListTile(
            title: Text('Website Status', style: TextStyle(fontSize: 15.sp, fontWeight: FontWeight.w600)),
            subtitle: Text(_isActive ? 'Active' : 'Inactive'),
            value: _isActive,
            activeThumbColor: AppColors.primary,
            onChanged: (v) => setState(() => _isActive = v),
          ),
        ),
        SizedBox(height: 16.h),
        // Logo upload note
        Card(
          child: Padding(
            padding: EdgeInsets.all(16.w),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text('Website Logo', style: TextStyle(fontSize: 15.sp, fontWeight: FontWeight.w600)),
                SizedBox(height: 8.h),
                Text('Logo upload is available on the web dashboard.\nSupported: .png, .jpg, .jpeg. Size: 350x75px',
                    style: TextStyle(fontSize: 13.sp, color: Colors.grey)),
              ],
            ),
          ),
        ),
        SizedBox(height: 16.h),
        Card(
          child: Padding(
            padding: EdgeInsets.all(16.w),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text('Favicon', style: TextStyle(fontSize: 15.sp, fontWeight: FontWeight.w600)),
                SizedBox(height: 8.h),
                Text('Favicon upload is available on the web dashboard.\nSupported: .png, .ico. Size: 64x64px',
                    style: TextStyle(fontSize: 13.sp, color: Colors.grey)),
              ],
            ),
          ),
        ),
      ],
    );
  }

  Widget _buildThemeTab() {
    return ListView(
      padding: EdgeInsets.all(16.w),
      children: [
        // Primary Color
        Card(
          child: Padding(
            padding: EdgeInsets.all(16.w),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text('Primary Color', style: TextStyle(fontSize: 15.sp, fontWeight: FontWeight.w600)),
                SizedBox(height: 8.h),
                Row(
                  children: [
                    Container(
                      width: 40.w, height: 40.w,
                      decoration: BoxDecoration(
                        color: _parseColor(_primaryColor),
                        borderRadius: BorderRadius.circular(8.r),
                        border: Border.all(color: Colors.grey.shade300),
                      ),
                    ),
                    SizedBox(width: 12.w),
                    Expanded(
                      child: TextFormField(
                        initialValue: _primaryColor,
                        decoration: const InputDecoration(border: OutlineInputBorder(), hintText: '#000000'),
                        onChanged: (v) => setState(() => _primaryColor = v),
                      ),
                    ),
                  ],
                ),
              ],
            ),
          ),
        ),
        SizedBox(height: 12.h),
        // Secondary Color
        Card(
          child: Padding(
            padding: EdgeInsets.all(16.w),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text('Secondary Color', style: TextStyle(fontSize: 15.sp, fontWeight: FontWeight.w600)),
                SizedBox(height: 8.h),
                Row(
                  children: [
                    Container(
                      width: 40.w, height: 40.w,
                      decoration: BoxDecoration(
                        color: _parseColor(_secondaryColor),
                        borderRadius: BorderRadius.circular(8.r),
                        border: Border.all(color: Colors.grey.shade300),
                      ),
                    ),
                    SizedBox(width: 12.w),
                    Expanded(
                      child: TextFormField(
                        initialValue: _secondaryColor,
                        decoration: const InputDecoration(border: OutlineInputBorder(), hintText: '#ffffff'),
                        onChanged: (v) => setState(() => _secondaryColor = v),
                      ),
                    ),
                  ],
                ),
              ],
            ),
          ),
        ),
        SizedBox(height: 16.h),
        // Template selection note
        Card(
          child: Padding(
            padding: EdgeInsets.all(16.w),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text('Theme Selection', style: TextStyle(fontSize: 15.sp, fontWeight: FontWeight.w600)),
                SizedBox(height: 8.h),
                Text('Template selection with preview is available on the web dashboard.',
                    style: TextStyle(fontSize: 13.sp, color: Colors.grey)),
              ],
            ),
          ),
        ),
      ],
    );
  }

  Widget _buildSeoTab() {
    return ListView(
      padding: EdgeInsets.all(16.w),
      children: [
        _buildTextField('SEO Title', _seoTitleController),
        SizedBox(height: 16.h),
        _buildTextField('SEO Description', _seoDescController, maxLines: 3),
        SizedBox(height: 16.h),
        _buildTextField('SEO Keywords', _seoKeywordsController, hint: 'keyword1, keyword2, keyword3'),
      ],
    );
  }

  Widget _buildAnalyticsTab() {
    return ListView(
      padding: EdgeInsets.all(16.w),
      children: [
        _buildTextField('Google Analytics ID', _gaIdController, hint: 'UA-XXXXX-Y'),
        SizedBox(height: 16.h),
        _buildTextField('Facebook Pixel ID', _fbPixelController),
      ],
    );
  }

  Widget _buildTextField(String label, TextEditingController controller, {int maxLines = 1, String? hint}) {
    return Card(
      child: Padding(
        padding: EdgeInsets.all(16.w),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(label, style: TextStyle(fontSize: 15.sp, fontWeight: FontWeight.w600)),
            SizedBox(height: 8.h),
            TextFormField(
              controller: controller,
              maxLines: maxLines,
              decoration: InputDecoration(
                border: const OutlineInputBorder(),
                hintText: hint,
                filled: true,
                fillColor: Colors.grey.shade50,
              ),
            ),
          ],
        ),
      ),
    );
  }

  Color _parseColor(String hex) {
    try {
      return Color(int.parse(hex.replaceFirst('#', 'FF'), radix: 16));
    } catch (_) {
      return Colors.grey;
    }
  }
}
