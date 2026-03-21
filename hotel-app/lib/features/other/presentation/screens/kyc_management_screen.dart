import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:go_router/go_router.dart';
import 'package:hotel_app/core/theme/app_theme.dart';
import 'package:hotel_app/core/network/api_client.dart';
import 'package:hotel_app/core/utils/error_message_utils.dart';
import 'package:image_picker/image_picker.dart';
import 'dart:io';
import 'package:dio/dio.dart';
import 'package:hotel_app/features/auth/presentation/providers/auth_provider.dart';

class KycManagementScreen extends ConsumerStatefulWidget {
  const KycManagementScreen({super.key});

  @override
  ConsumerState<KycManagementScreen> createState() => _KycManagementScreenState();
}

class _KycManagementScreenState extends ConsumerState<KycManagementScreen> {
  final _formKey = GlobalKey<FormState>();
  bool _isLoading = false;
  
  String? _documentType;
  String? _documentNumber;
  File? _frontImage;
  File? _backImage;
  
  final ImagePicker _picker = ImagePicker();

  Future<void> _pickImage(bool isFront) async {
    final XFile? pickedFile = await _picker.pickImage(source: ImageSource.gallery);
    if (pickedFile != null) {
      setState(() {
        if (isFront) {
          _frontImage = File(pickedFile.path);
        } else {
          _backImage = File(pickedFile.path);
        }
      });
    }
  }

  Future<void> _submit() async {
    if (!_formKey.currentState!.validate()) return;
    _formKey.currentState!.save();
    
    if (_frontImage == null) {
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Please upload front image')));
      return;
    }

    setState(() => _isLoading = true);

    try {
      final client = ref.read(apiClientProvider);
      
      final formData = FormData.fromMap({
        'document_type': _documentType,
        'document_number': _documentNumber,
        'front_image': await MultipartFile.fromFile(_frontImage!.path, filename: 'front.jpg'),
      });
      
      if (_backImage != null) {
        formData.files.add(MapEntry(
          'back_image',
          await MultipartFile.fromFile(_backImage!.path, filename: 'back.jpg'),
        ));
      }

      await client.dio.post('owner/other/kyc', data: formData);
      
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('KYC Submitted Successfully')));
        // Ideally reload or show success state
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
      appBar: AppBar(title: const Text('KYC Management')),
      body: SingleChildScrollView(
        padding: EdgeInsets.all(16.w),
        child: Form(
          key: _formKey,
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text(
                'Submit your Identity Verification',
                style: TextStyle(fontSize: 18.sp, fontWeight: FontWeight.bold),
              ),
              SizedBox(height: 8.h),
              Text(
                'Please upload a valid government issued ID.',
                style: TextStyle(fontSize: 14.sp, color: Colors.grey),
              ),
              SizedBox(height: 24.h),
              
              DropdownButtonFormField<String>(
                value: _documentType,
                decoration: _inputDecoration('Document Type'),
                items: const [
                  DropdownMenuItem(value: 'passport', child: Text('Passport')),
                  DropdownMenuItem(value: 'driving_license', child: Text('Driving License')),
                  DropdownMenuItem(value: 'national_id', child: Text('National ID')),
                ],
                onChanged: (v) => setState(() => _documentType = v),
                validator: (v) => v == null ? 'Required' : null,
              ),
              SizedBox(height: 16.h),
              
              TextFormField(
                decoration: _inputDecoration('Document Number'),
                onSaved: (v) => _documentNumber = v,
                validator: (v) => v?.isEmpty == true ? 'Required' : null,
              ),
              SizedBox(height: 24.h),
              
              Row(
                children: [
                  Expanded(
                    child: _buildImageUpload('Front Side', _frontImage, () => _pickImage(true)),
                  ),
                  SizedBox(width: 16.w),
                  Expanded(
                    child: _buildImageUpload('Back Side', _backImage, () => _pickImage(false)),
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
                      : const Text('Submit KYC', style: TextStyle(color: Colors.white, fontSize: 16, fontWeight: FontWeight.bold)),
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

  Widget _buildImageUpload(String label, File? file, VoidCallback onTap) {
    return GestureDetector(
      onTap: onTap,
      child: Column(
        children: [
          Container(
            height: 120.h,
            decoration: BoxDecoration(
              color: Colors.grey.shade100,
              borderRadius: BorderRadius.circular(12.r),
              border: Border.all(color: Colors.grey.shade300),
              image: file != null ? DecorationImage(image: FileImage(file), fit: BoxFit.cover) : null,
            ),
            child: file == null
                ? Center(child: Icon(Icons.camera_alt, color: Colors.grey, size: 32.sp))
                : null,
          ),
          SizedBox(height: 8.h),
          Text(label, style: TextStyle(fontSize: 14.sp, fontWeight: FontWeight.w500)),
        ],
      ),
    );
  }
}
