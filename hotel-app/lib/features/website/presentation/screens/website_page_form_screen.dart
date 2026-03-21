import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:go_router/go_router.dart';
import 'package:hotel_app/core/theme/app_theme.dart';
import 'package:hotel_app/core/network/api_client.dart';
import 'package:hotel_app/core/utils/error_message_utils.dart';
import 'package:hotel_app/core/data/generic_repository.dart';
import 'package:hotel_app/features/auth/presentation/providers/auth_provider.dart';

class WebsitePageFormScreen extends ConsumerStatefulWidget {
  final Map<String, dynamic>? initialData;
  final String? id;

  const WebsitePageFormScreen({
    super.key,
    this.initialData,
    this.id,
  });

  @override
  ConsumerState<WebsitePageFormScreen> createState() => _WebsitePageFormScreenState();
}

class _WebsitePageFormScreenState extends ConsumerState<WebsitePageFormScreen> {
  final _formKey = GlobalKey<FormState>();
  late Map<String, dynamic> _formData;
  bool _isLoading = false;

  @override
  void initState() {
    super.initState();
    _formData = widget.initialData != null ? Map.from(widget.initialData!) : {};
  }

  Future<void> _submit() async {
    if (!_formKey.currentState!.validate()) return;
    _formKey.currentState!.save();

    setState(() => _isLoading = true);

    try {
      final client = ref.read(apiClientProvider);
      final path = 'owner/website/pages';
      
      if (widget.id != null) {
        await client.dio.post('$path/${widget.id}/update', data: _formData);
      } else {
        await client.dio.post(path, data: _formData);
      }
      
      ref.invalidate(genericListProvider('website/pages'));
      
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Page saved successfully')),
        );
        context.pop();
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(ErrorMessageUtils.generate(e)), backgroundColor: Colors.red),
        );
      }
    } finally {
      if (mounted) setState(() => _isLoading = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.background,
      appBar: AppBar(title: Text(widget.id != null ? 'Edit Page' : 'Add Page')),
      body: SingleChildScrollView(
        padding: EdgeInsets.all(16.w),
        child: Form(
          key: _formKey,
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              _buildTextField(
                label: 'Page Title',
                initialValue: _formData['title'],
                onSaved: (v) => _formData['title'] = v,
                validator: (v) => v?.isEmpty == true ? 'Required' : null,
              ),
              SizedBox(height: 16.h),
              
              _buildTextField(
                label: 'Slug (URL Path)',
                initialValue: _formData['slug'],
                onSaved: (v) => _formData['slug'] = v,
              ),
              SizedBox(height: 16.h),

              _buildTextField(
                label: 'Content (HTML)',
                initialValue: _formData['content'],
                onSaved: (v) => _formData['content'] = v,
                maxLines: 10,
                validator: (v) => v?.isEmpty == true ? 'Required' : null,
              ),
              SizedBox(height: 16.h),

              DropdownButtonFormField<String>(
                value: _formData['status']?.toString() ?? '1',
                decoration: _inputDecoration('Status'),
                items: const [
                  DropdownMenuItem(value: '1', child: Text('Published')),
                  DropdownMenuItem(value: '0', child: Text('Draft')),
                ],
                onChanged: (v) => setState(() => _formData['status'] = v),
              ),
              
              SizedBox(height: 32.h),
              SizedBox(
                width: double.infinity,
                child: ElevatedButton(
                  onPressed: _isLoading ? null : _submit,
                  style: ElevatedButton.styleFrom(
                    padding: EdgeInsets.symmetric(vertical: 16.h),
                    backgroundColor: AppColors.primary,
                    shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(8.r)),
                  ),
                  child: _isLoading 
                      ? const CircularProgressIndicator(color: Colors.white)
                      : const Text('Save Page', style: TextStyle(color: Colors.white, fontSize: 16, fontWeight: FontWeight.bold)),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  InputDecoration _inputDecoration(String label) {
    return InputDecoration(
      labelText: label,
      border: OutlineInputBorder(borderRadius: BorderRadius.circular(8.r)),
      filled: true,
      fillColor: Colors.white,
      contentPadding: EdgeInsets.symmetric(horizontal: 16.w, vertical: 16.h),
    );
  }

  Widget _buildTextField({
    required String label,
    String? initialValue,
    required Function(String?) onSaved,
    String? Function(String?)? validator,
    int maxLines = 1,
  }) {
    return TextFormField(
      initialValue: initialValue,
      decoration: _inputDecoration(label),
      validator: validator,
      onSaved: onSaved,
      maxLines: maxLines,
    );
  }
}
