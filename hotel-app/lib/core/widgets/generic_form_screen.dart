import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:go_router/go_router.dart';
import 'package:hotel_app/core/theme/app_theme.dart';
import 'package:hotel_app/core/data/generic_repository.dart';
import 'package:hotel_app/core/utils/error_message_utils.dart';

class GenericFormScreen extends ConsumerStatefulWidget {
  final String title;
  final String resourcePath;
  final Map<String, dynamic>? initialData;
  final String? id; // If editing

  const GenericFormScreen({
    super.key,
    required this.title,
    required this.resourcePath,
    this.initialData,
    this.id,
  });

  @override
  ConsumerState<GenericFormScreen> createState() => _GenericFormScreenState();
}

class _GenericFormScreenState extends ConsumerState<GenericFormScreen> {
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
      final repository = ref.read(genericRepositoryProvider(widget.resourcePath));
      if (widget.id != null) {
        await repository.update(widget.id!, _formData);
      } else {
        await repository.create(_formData);
      }
      
      // Invalidate list provider to refresh data
      ref.invalidate(genericListProvider(widget.resourcePath));
      
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('${widget.title} saved successfully')),
        );
        if (context.canPop()) {
          context.pop();
        } else {
          // Fallback for deep links or if stack is empty (shouldn't happen often in ShellRoute)
          context.go('/dashboard'); 
        }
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
      // AppBar removed to avoid duplication
      body: SingleChildScrollView(
        padding: EdgeInsets.all(16.w),
        child: Form(
          key: _formKey,
          child: Column(
            children: [
              // Generic fields - in a real app we'd need a schema
              // For now, we'll provide a generic Name/Title and Description
              _buildTextField(
                label: 'Name',
                initialValue: _formData['name'] ?? _formData['title'],
                onSaved: (v) => _formData['name'] = v,
                validator: (v) => v?.isEmpty == true ? 'Required' : null,
              ),
              SizedBox(height: 16.h),
              _buildTextField(
                label: 'Description',
                initialValue: _formData['description'],
                onSaved: (v) => _formData['description'] = v,
                maxLines: 3,
              ),
              SizedBox(height: 16.h),
              _buildTextField(
                label: 'Code/Status',
                initialValue: _formData['code'] ?? _formData['status']?.toString(),
                onSaved: (v) => _formData['code'] = v,
              ),
              SizedBox(height: 32.h),
              SizedBox(
                width: double.infinity,
                child: ElevatedButton(
                  onPressed: _isLoading ? null : _submit,
                  style: ElevatedButton.styleFrom(
                    padding: EdgeInsets.symmetric(vertical: 16.h),
                    backgroundColor: AppColors.primary,
                  ),
                  child: _isLoading 
                      ? const CircularProgressIndicator(color: Colors.white)
                      : const Text('Save', style: TextStyle(color: Colors.white, fontWeight: FontWeight.bold)),
                ),
              ),
            ],
          ),
        ),
      ),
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
      decoration: InputDecoration(
        labelText: label,
        border: OutlineInputBorder(borderRadius: BorderRadius.circular(8.r)),
        filled: true,
        fillColor: Colors.white,
      ),
      maxLines: maxLines,
      validator: validator,
      onSaved: onSaved,
    );
  }
}
