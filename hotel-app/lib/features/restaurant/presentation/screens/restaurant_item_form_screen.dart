import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:go_router/go_router.dart';
import 'package:hotel_app/core/theme/app_theme.dart';
import 'package:hotel_app/core/data/generic_repository.dart';
import 'package:hotel_app/core/utils/error_message_utils.dart';
import 'package:image_picker/image_picker.dart';
import 'dart:io';
import 'package:dio/dio.dart'; // For MultipartFile

class RestaurantItemFormScreen extends ConsumerStatefulWidget {
  final Map<String, dynamic>? initialData;
  final String? id;

  const RestaurantItemFormScreen({
    super.key,
    this.initialData,
    this.id,
  });

  @override
  ConsumerState<RestaurantItemFormScreen> createState() => _RestaurantItemFormScreenState();
}

class _RestaurantItemFormScreenState extends ConsumerState<RestaurantItemFormScreen> {
  final _formKey = GlobalKey<FormState>();
  late Map<String, dynamic> _formData;
  bool _isLoading = false;
  File? _imageFile;
  final ImagePicker _picker = ImagePicker();

  @override
  void initState() {
    super.initState();
    _formData = widget.initialData != null ? Map.from(widget.initialData!) : {};
    
    // Ensure numeric values are properly initialized
    if (_formData['price'] != null) _formData['price'] = _formData['price'].toString();
    if (_formData['tax'] != null) _formData['tax'] = _formData['tax'].toString();
    if (_formData['discount'] != null) _formData['discount'] = _formData['discount'].toString();
  }

  Future<void> _pickImage() async {
    final XFile? pickedFile = await _picker.pickImage(source: ImageSource.gallery);
    if (pickedFile != null) {
      setState(() {
        _imageFile = File(pickedFile.path);
      });
    }
  }

  Future<void> _submit() async {
    if (!_formKey.currentState!.validate()) return;
    _formKey.currentState!.save();

    setState(() => _isLoading = true);

    try {
      final repository = ref.read(genericRepositoryProvider('restaurant/items'));
      
      // Convert to FormData for file upload
      final data = Map<String, dynamic>.from(_formData);
      
      // Handle Image
      if (_imageFile != null) {
        data['image'] = await MultipartFile.fromFile(_imageFile!.path, filename: 'item_image.jpg');
      }

      if (widget.id != null) {
        await repository.update(widget.id!, data);
      } else {
        await repository.create(data);
      }
      
      ref.invalidate(genericListProvider('restaurant/items'));
      
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Item saved successfully')),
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
    final categoriesAsync = ref.watch(genericListProvider('restaurant/categories'));

    return Scaffold(
      backgroundColor: AppColors.background,
      appBar: AppBar(title: Text(widget.id != null ? 'Edit Item' : 'Add Item')),
      body: SingleChildScrollView(
        padding: EdgeInsets.all(16.w),
        child: Form(
          key: _formKey,
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              _buildImagePicker(),
              SizedBox(height: 24.h),
              
              _buildTextField(
                label: 'Item Name',
                initialValue: _formData['name'],
                onSaved: (v) => _formData['name'] = v,
                validator: (v) => v?.isEmpty == true ? 'Required' : null,
              ),
              SizedBox(height: 16.h),
              
              Row(
                children: [
                  Expanded(
                    child: _buildTextField(
                      label: 'Price',
                      initialValue: _formData['price'],
                      onSaved: (v) => _formData['price'] = v,
                      keyboardType: const TextInputType.numberWithOptions(decimal: true),
                      validator: (v) => v?.isEmpty == true ? 'Required' : null,
                    ),
                  ),
                  SizedBox(width: 16.w),
                  Expanded(
                    child: _buildTextField(
                      label: 'Tax (%)',
                      initialValue: _formData['tax'],
                      onSaved: (v) => _formData['tax'] = v,
                      keyboardType: const TextInputType.numberWithOptions(decimal: true),
                    ),
                  ),
                ],
              ),
              SizedBox(height: 16.h),
              
              categoriesAsync.when(
                data: (categories) => DropdownButtonFormField<String>(
                  value: _formData['category_id']?.toString() ?? _formData['restaurant_category_id']?.toString(),
                  decoration: _inputDecoration('Category'),
                  items: categories.map<DropdownMenuItem<String>>((c) {
                    return DropdownMenuItem(value: c['id'].toString(), child: Text(c['name'] ?? 'Unknown'));
                  }).toList(),
                  onChanged: (v) => setState(() => _formData['category_id'] = v),
                  validator: (v) => v == null ? 'Required' : null,
                ),
                loading: () => const LinearProgressIndicator(),
                error: (e, s) => const Text('Error loading categories'),
              ),
              SizedBox(height: 16.h),

              _buildTextField(
                label: 'Description',
                initialValue: _formData['description'],
                onSaved: (v) => _formData['description'] = v,
                maxLines: 3,
              ),
              SizedBox(height: 16.h),

              Row(
                children: [
                  Expanded(
                    child: DropdownButtonFormField<String>(
                      value: _formData['type'] ?? 'veg',
                      decoration: _inputDecoration('Type'),
                      items: const [
                        DropdownMenuItem(value: 'veg', child: Text('Veg')),
                        DropdownMenuItem(value: 'non_veg', child: Text('Non-Veg')),
                      ],
                      onChanged: (v) => setState(() => _formData['type'] = v),
                    ),
                  ),
                  SizedBox(width: 16.w),
                  Expanded(
                    child: DropdownButtonFormField<String>(
                      value: _formData['status']?.toString() ?? '1',
                      decoration: _inputDecoration('Status'),
                      items: const [
                        DropdownMenuItem(value: '1', child: Text('Active')),
                        DropdownMenuItem(value: '0', child: Text('Inactive')),
                      ],
                      onChanged: (v) => setState(() => _formData['status'] = v),
                    ),
                  ),
                ],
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
                      : const Text('Save Item', style: TextStyle(color: Colors.white, fontSize: 16, fontWeight: FontWeight.bold)),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildImagePicker() {
    return Center(
      child: GestureDetector(
        onTap: _pickImage,
        child: Container(
          width: 120.w,
          height: 120.w,
          decoration: BoxDecoration(
            color: Colors.grey.shade100,
            borderRadius: BorderRadius.circular(12.r),
            border: Border.all(color: Colors.grey.shade300),
            image: _imageFile != null
                ? DecorationImage(image: FileImage(_imageFile!), fit: BoxFit.cover)
                : (_formData['image_url'] != null 
                    ? DecorationImage(image: NetworkImage(_formData['image_url']), fit: BoxFit.cover)
                    : null),
          ),
          child: _imageFile == null && _formData['image_url'] == null
              ? Icon(Icons.camera_alt, size: 40.sp, color: Colors.grey)
              : null,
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
    TextInputType? keyboardType,
    int maxLines = 1,
  }) {
    return TextFormField(
      initialValue: initialValue,
      decoration: _inputDecoration(label),
      validator: validator,
      onSaved: onSaved,
      keyboardType: keyboardType,
      maxLines: maxLines,
    );
  }
}
