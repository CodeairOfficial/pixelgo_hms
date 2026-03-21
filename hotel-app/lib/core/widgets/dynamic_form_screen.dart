import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:go_router/go_router.dart';
import 'package:hotel_app/core/theme/app_theme.dart';
import 'package:hotel_app/core/data/generic_repository.dart';
import 'package:hotel_app/core/network/api_client.dart';
import 'package:hotel_app/features/auth/presentation/providers/auth_provider.dart';
import 'package:hotel_app/core/utils/error_message_utils.dart';

/// A dynamic form screen that introspects API response fields and renders
/// appropriate form widgets for each field type. Replaces GenericFormScreen
/// which only showed Name/Description/Code fields.
class DynamicFormScreen extends ConsumerStatefulWidget {
  final String title;
  final String resourcePath;
  final String? id;
  final Map<String, dynamic>? initialData;

  const DynamicFormScreen({
    super.key,
    required this.title,
    required this.resourcePath,
    this.id,
    this.initialData,
  });

  @override
  ConsumerState<DynamicFormScreen> createState() => _DynamicFormScreenState();
}

class _DynamicFormScreenState extends ConsumerState<DynamicFormScreen> {
  final _formKey = GlobalKey<FormState>();
  Map<String, dynamic> _formData = {};
  bool _isLoading = true;
  bool _isSaving = false;
  String? _error;
  Map<String, dynamic>? _fetchedData;

  // Fields to hide from the form (internal/system fields)
  static const _hiddenFields = {
    'id', 'created_at', 'updated_at', 'deleted_at',
    'owner_id', 'hotel_id', 'parent_id',
    'remember_token', 'email_verified_at',
    'password', 'two_factor_secret', 'two_factor_recovery_codes',
  };

  // Fields that should be read-only
  static const _readOnlyFields = {
    'booking_number', 'total_amount', 'paid_amount',
  };

  bool get _isEditing => widget.id != null;

  @override
  void initState() {
    super.initState();
    _loadData();
  }

  Future<void> _loadData() async {
    setState(() {
      _isLoading = true;
      _error = null;
    });

    try {
      if (widget.initialData != null) {
        _fetchedData = Map<String, dynamic>.from(widget.initialData!);
        _formData = Map<String, dynamic>.from(widget.initialData!);
      } else if (_isEditing) {
        final client = ref.read(apiClientProvider);
        final response = await client.dio.get('owner/${widget.resourcePath}/${widget.id}');
        final responseData = response.data;
        if (responseData is Map<String, dynamic> && responseData['data'] != null) {
          final data = responseData['data'];
          Map<String, dynamic>? itemData;
          if (data is Map<String, dynamic>) {
            // Check if data contains a named wrapper (e.g. {room_type: {...}})
            // or is the item itself
            if (data.containsKey('id')) {
              itemData = data;
            } else {
              // Find the first nested Map that has an 'id' field
              for (var v in data.values) {
                if (v is Map<String, dynamic> && v.containsKey('id')) {
                  itemData = v;
                  break;
                }
              }
              itemData ??= data; // fallback to data itself
            }
          }
          if (itemData != null) {
            _fetchedData = Map<String, dynamic>.from(itemData);
            _formData = Map<String, dynamic>.from(itemData);
          }
        }
      } else {
        // For create mode, try to fetch the list schema (get one item to know the fields)
        try {
          final client = ref.read(apiClientProvider);
          final response = await client.dio.get('owner/${widget.resourcePath}', queryParameters: {'page': 1});
          final responseData = response.data;
          if (responseData is Map<String, dynamic>) {
            List<dynamic>? items;
            final data = responseData['data'];
            if (data is List) {
              items = data;
            } else if (data is Map<String, dynamic>) {
              // responseSuccess format: {data: {key: {data: [...]}}} or {data: {key: [...]}}
              for (var v in data.values) {
                if (v is List && v.isNotEmpty) {
                  items = v;
                  break;
                } else if (v is Map<String, dynamic> && v['data'] is List) {
                  items = v['data'] as List;
                  break;
                }
              }
            }
            if (items != null && items.isNotEmpty && items.first is Map) {
              final schema = Map<String, dynamic>.from(items.first);
              _fetchedData = {};
              for (var key in schema.keys) {
                if (!_hiddenFields.contains(key)) {
                  _formData[key] = null;
                }
              }
            }
          }
        } catch (_) {
          // Silently fail — we'll show a basic form
        }
      }
    } catch (e) {
      _error = e.toString();
    } finally {
      setState(() => _isLoading = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.background,
      appBar: AppBar(
        title: Text(widget.title),
        actions: [
          if (!_isLoading && _error == null)
            TextButton.icon(
              onPressed: _isSaving ? null : _saveForm,
              icon: _isSaving
                  ? SizedBox(width: 16.w, height: 16.w, child: const CircularProgressIndicator(strokeWidth: 2, color: Colors.white))
                  : const Icon(Icons.save, color: Colors.white),
              label: Text(_isSaving ? 'Saving...' : 'Save', style: const TextStyle(color: Colors.white)),
            ),
        ],
      ),
      body: _buildBody(),
    );
  }

  Widget _buildBody() {
    if (_isLoading) {
      return const Center(child: CircularProgressIndicator());
    }

    if (_error != null) {
      return Center(
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            Icon(Icons.error_outline, size: 48.sp, color: Colors.red),
            SizedBox(height: 16.h),
            Text('Error loading data', style: TextStyle(fontSize: 16.sp, color: Colors.red)),
            SizedBox(height: 8.h),
            Text(_error!, style: TextStyle(fontSize: 12.sp, color: Colors.grey), textAlign: TextAlign.center),
            SizedBox(height: 16.h),
            ElevatedButton(onPressed: _loadData, child: const Text('Retry')),
          ],
        ),
      );
    }

    // Get visible fields
    final fields = _formData.keys.where((k) => !_hiddenFields.contains(k)).toList();

    if (fields.isEmpty) {
      return Center(
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            Icon(Icons.info_outline, size: 48.sp, color: Colors.grey),
            SizedBox(height: 16.h),
            Text('No fields available', style: TextStyle(fontSize: 16.sp)),
          ],
        ),
      );
    }

    return Form(
      key: _formKey,
      child: ListView(
        padding: EdgeInsets.all(16.w),
        children: [
          // Info card
          Container(
            padding: EdgeInsets.all(12.w),
            margin: EdgeInsets.only(bottom: 16.h),
            decoration: BoxDecoration(
              color: AppColors.primary.withOpacity(0.05),
              borderRadius: BorderRadius.circular(8.r),
              border: Border.all(color: AppColors.primary.withOpacity(0.2)),
            ),
            child: Row(
              children: [
                Icon(_isEditing ? Icons.edit : Icons.add_circle, color: AppColors.primary, size: 20.sp),
                SizedBox(width: 8.w),
                Expanded(
                  child: Text(
                    _isEditing ? 'Editing ${widget.title}' : 'Create New ${widget.title}',
                    style: TextStyle(fontSize: 14.sp, color: AppColors.primary, fontWeight: FontWeight.w500),
                  ),
                ),
              ],
            ),
          ),
          
          // Form fields
          ...fields.map((field) => Padding(
            padding: EdgeInsets.only(bottom: 16.h),
            child: _buildField(field, _formData[field]),
          )),
          
          SizedBox(height: 16.h),
          
          // Save button at bottom
          SizedBox(
            width: double.infinity,
            height: 50.h,
            child: ElevatedButton(
              onPressed: _isSaving ? null : _saveForm,
              style: ElevatedButton.styleFrom(
                backgroundColor: AppColors.primary,
                shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(8.r)),
              ),
              child: _isSaving
                  ? const CircularProgressIndicator(color: Colors.white)
                  : Text(
                      _isEditing ? 'Update' : 'Create',
                      style: TextStyle(color: Colors.white, fontSize: 16.sp),
                    ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildField(String fieldName, dynamic value) {
    final label = _formatLabel(fieldName);
    final isReadOnly = _readOnlyFields.contains(fieldName);

    // Detect field type from value and name
    if (_isBooleanField(fieldName, value)) {
      return _buildToggleField(fieldName, label, value);
    }

    if (_isStatusField(fieldName)) {
      return _buildStatusDropdown(fieldName, label, value);
    }

    if (_isTextField(fieldName)) {
      return _buildTextArea(fieldName, label, value, isReadOnly);
    }

    if (_isNumberField(fieldName, value)) {
      return _buildNumberField(fieldName, label, value, isReadOnly);
    }

    if (_isDateField(fieldName)) {
      return _buildDateField(fieldName, label, value);
    }

    if (_isColorField(fieldName)) {
      return _buildTextField(fieldName, label, value?.toString(), isReadOnly, hint: '#RRGGBB');
    }

    // Default: text input
    return _buildTextField(fieldName, label, value?.toString(), isReadOnly);
  }

  // --- Field type detection ---

  bool _isBooleanField(String name, dynamic value) {
    if (value is bool) return true;
    final n = name.toLowerCase();
    return n.startsWith('is_') || n.startsWith('has_') || n.startsWith('enable') || n.startsWith('allow_') ||
           n == 'active' || n == 'verified' || n == 'featured';
  }

  bool _isStatusField(String name) {
    return name == 'status' || name == 'type' || name == 'priority' || name == 'booking_type';
  }

  bool _isTextField(String name) {
    final n = name.toLowerCase();
    return n.contains('description') || n.contains('content') || n.contains('body') ||
           n.contains('message') || n.contains('notes') || n.contains('address') ||
           n.contains('bio') || n.contains('about') || n.contains('remarks');
  }

  bool _isNumberField(String name, dynamic value) {
    if (value is num) return true;
    final n = name.toLowerCase();
    return n.contains('price') || n.contains('amount') || n.contains('fare') ||
           n.contains('cost') || n.contains('charge') || n.contains('fee') ||
           n.contains('rate') || n.contains('total') || n.contains('count') ||
           n.contains('quantity') || n.contains('capacity') || n.contains('discount') ||
           n.contains('percentage') || n.contains('number') || n.contains('limit') ||
           n.contains('_id') && !name.endsWith('_id'); // Don't match foreign keys
  }

  bool _isDateField(String name) {
    final n = name.toLowerCase();
    return n.contains('date') || n.contains('_at') || n.contains('time') ||
           n == 'check_in' || n == 'check_out' || n.contains('expir');
  }

  bool _isColorField(String name) {
    return name.toLowerCase().contains('color');
  }

  // --- Field builders ---

  Widget _buildToggleField(String fieldName, String label, dynamic value) {
    final isOn = value == true || value == 1 || value == '1' || value == 'active' || value == 'enable';
    return SwitchListTile(
      title: Text(label, style: TextStyle(fontSize: 14.sp)),
      value: isOn,
      activeColor: AppColors.primary,
      contentPadding: EdgeInsets.symmetric(horizontal: 12.w),
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(8.r),
        side: BorderSide(color: Colors.grey.shade300),
      ),
      tileColor: Colors.white,
      onChanged: (v) => setState(() => _formData[fieldName] = v ? 1 : 0),
    );
  }

  Widget _buildStatusDropdown(String fieldName, String label, dynamic value) {
    final items = <String>[];
    if (fieldName == 'status') {
      items.addAll(['0', '1']);
    } else if (fieldName == 'booking_type') {
      items.addAll(['daily', 'hourly', 'monthly']);
    } else if (fieldName == 'type') {
      items.addAll(['general', 'special', 'custom']);
    } else if (fieldName == 'priority') {
      items.addAll(['low', 'medium', 'high', 'urgent']);
    }

    return DropdownButtonFormField<String>(
      value: items.contains(value?.toString()) ? value?.toString() : null,
      decoration: _inputDecoration(label),
      items: items.map((item) {
        String displayName = item;
        if (fieldName == 'status') {
          displayName = item == '1' ? 'Active' : 'Inactive';
        } else {
          displayName = item[0].toUpperCase() + item.substring(1);
        }
        return DropdownMenuItem(value: item, child: Text(displayName));
      }).toList(),
      onChanged: (v) => setState(() => _formData[fieldName] = v),
    );
  }

  Widget _buildTextArea(String fieldName, String label, dynamic value, bool readOnly) {
    return TextFormField(
      initialValue: value?.toString() ?? '',
      decoration: _inputDecoration(label),
      maxLines: 4,
      readOnly: readOnly,
      onChanged: (v) => _formData[fieldName] = v,
    );
  }

  Widget _buildNumberField(String fieldName, String label, dynamic value, bool readOnly) {
    return TextFormField(
      initialValue: value?.toString() ?? '',
      decoration: _inputDecoration(label),
      keyboardType: const TextInputType.numberWithOptions(decimal: true),
      readOnly: readOnly,
      onChanged: (v) => _formData[fieldName] = num.tryParse(v) ?? v,
    );
  }

  Widget _buildDateField(String fieldName, String label, dynamic value) {
    String displayText = value?.toString() ?? 'Select date';
    if (displayText.length > 10) {
      displayText = displayText.substring(0, 10); // Show just date part
    }

    return InkWell(
      onTap: () async {
        final picked = await showDatePicker(
          context: context,
          initialDate: DateTime.tryParse(value?.toString() ?? '') ?? DateTime.now(),
          firstDate: DateTime(2020),
          lastDate: DateTime(2030),
        );
        if (picked != null) {
          setState(() => _formData[fieldName] = picked.toIso8601String().substring(0, 10));
        }
      },
      child: InputDecorator(
        decoration: _inputDecoration(label),
        child: Text(displayText, style: TextStyle(fontSize: 14.sp)),
      ),
    );
  }

  Widget _buildTextField(String fieldName, String label, String? value, bool readOnly, {String? hint}) {
    return TextFormField(
      initialValue: value ?? '',
      decoration: _inputDecoration(label).copyWith(hintText: hint),
      readOnly: readOnly,
      onChanged: (v) => _formData[fieldName] = v,
    );
  }

  InputDecoration _inputDecoration(String label) {
    return InputDecoration(
      labelText: label,
      border: OutlineInputBorder(borderRadius: BorderRadius.circular(8.r)),
      filled: true,
      fillColor: Colors.white,
      contentPadding: EdgeInsets.symmetric(horizontal: 12.w, vertical: 12.h),
    );
  }

  String _formatLabel(String fieldName) {
    // Convert snake_case to Title Case
    return fieldName
        .split('_')
        .where((w) => w.isNotEmpty)
        .map((w) => w[0].toUpperCase() + w.substring(1))
        .join(' ');
  }

  // --- Save ---

  Future<void> _saveForm() async {
    if (!_formKey.currentState!.validate()) return;

    setState(() => _isSaving = true);

    try {
      final client = ref.read(apiClientProvider);
      // Remove hidden fields from submission
      final submitData = Map<String, dynamic>.from(_formData);
      for (var field in _hiddenFields) {
        submitData.remove(field);
      }
      for (var field in _readOnlyFields) {
        submitData.remove(field);
      }

      if (_isEditing) {
        await client.dio.put('owner/${widget.resourcePath}/${widget.id}', data: submitData);
      } else {
        await client.dio.post('owner/${widget.resourcePath}', data: submitData);
      }

      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(_isEditing ? 'Updated successfully' : 'Created successfully')),
        );
        context.pop();
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Error: ${ErrorMessageUtils.generate(e)}')),
        );
      }
    } finally {
      if (mounted) setState(() => _isSaving = false);
    }
  }
}
