import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:hotel_app/core/theme/app_theme.dart';
import 'package:hotel_app/features/auth/presentation/providers/auth_provider.dart';
import 'package:hotel_app/core/utils/error_message_utils.dart';

/// Column definition for the data table.
class CrudColumn {
  final String key;
  final String label;
  final double flex;
  final Widget Function(dynamic value, Map<String, dynamic> item)? builder;

  const CrudColumn({
    required this.key,
    required this.label,
    this.flex = 1,
    this.builder,
  });
}

/// Field definition for add/edit forms.
class CrudField {
  final String key;
  final String label;
  final CrudFieldType type;
  final bool required;
  final List<CrudOption>? options;
  final int maxLines;
  final String? hint;
  final dynamic defaultValue;

  const CrudField({
    required this.key,
    required this.label,
    this.type = CrudFieldType.text,
    this.required = false,
    this.options,
    this.maxLines = 1,
    this.hint,
    this.defaultValue,
  });
}

enum CrudFieldType { text, number, textarea, dropdown, toggle, date, color, email, phone }

class CrudOption {
  final String value;
  final String label;
  const CrudOption({required this.value, required this.label});
}

/// A powerful, reusable CRUD list screen that matches the Laravel admin pattern:
/// - Data table with configurable columns
/// - Add/Edit bottom sheets with configurable form fields
/// - Delete confirmation dialog
/// - Pull-to-refresh, pagination, search
class CrudListScreen extends ConsumerStatefulWidget {
  final String title;
  final String apiPath; // e.g. 'owner/hrm/departments'
  final String itemLabel; // e.g. 'Department'
  final List<CrudColumn> columns;
  final List<CrudField> formFields;
  final String? dataKey; // Key in response data, e.g. 'departments'. If null, auto-detect.
  final bool showStatusBadge;
  final String nameKey; // Key for item name in the data
  final bool canAdd;
  final bool canEdit;
  final bool canDelete;
  final Widget Function(Map<String, dynamic> item)? customRowBuilder;

  const CrudListScreen({
    super.key,
    required this.title,
    required this.apiPath,
    required this.itemLabel,
    required this.columns,
    required this.formFields,
    this.dataKey,
    this.showStatusBadge = true,
    this.nameKey = 'name',
    this.canAdd = true,
    this.canEdit = true,
    this.canDelete = true,
    this.customRowBuilder,
  });

  @override
  ConsumerState<CrudListScreen> createState() => _CrudListScreenState();
}

class _CrudListScreenState extends ConsumerState<CrudListScreen> {
  List<Map<String, dynamic>> _items = [];
  bool _isLoading = true;
  bool _isSaving = false;
  String? _error;
  int _page = 1;
  int _lastPage = 1;
  String _search = '';
  final _searchController = TextEditingController();

  @override
  void initState() {
    super.initState();
    _loadData();
  }

  @override
  void dispose() {
    _searchController.dispose();
    super.dispose();
  }

  Future<void> _loadData({bool reset = true}) async {
    if (reset) {
      setState(() {
        _isLoading = true;
        _error = null;
        _page = 1;
      });
    }

    try {
      final client = ref.read(apiClientProvider);
      final queryParams = <String, dynamic>{'page': _page};
      if (_search.isNotEmpty) queryParams['search'] = _search;

      final response = await client.dio.get(widget.apiPath, queryParameters: queryParams);
      final responseData = response.data;

      List<dynamic> items = [];

      if (responseData is Map<String, dynamic>) {
        final data = responseData['data'];
        if (data is List) {
          items = data;
        } else if (data is Map<String, dynamic>) {
          // responseSuccess format: try dataKey first, then find first list
          if (widget.dataKey != null && data[widget.dataKey] != null) {
            final nested = data[widget.dataKey];
            if (nested is List) {
              items = nested;
            } else if (nested is Map && nested['data'] is List) {
              items = nested['data'];
              _lastPage = nested['last_page'] ?? 1;
            }
          } else {
            for (var v in data.values) {
              if (v is List) {
                items = v;
                break;
              } else if (v is Map<String, dynamic> && v['data'] is List) {
                items = v['data'];
                _lastPage = v['last_page'] ?? 1;
                break;
              }
            }
          }
        }
        // Check for meta pagination
        if (responseData['meta'] != null) {
          _lastPage = responseData['meta']['last_page'] ?? 1;
        }
      }

      setState(() {
        _items = items.map((e) => Map<String, dynamic>.from(e as Map)).toList();
        _isLoading = false;
      });
    } catch (e) {
      setState(() {
        _error = ErrorMessageUtils.generate(e);
        _isLoading = false;
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.background,
      appBar: AppBar(
        title: Text(widget.title),
        actions: [
          if (widget.canAdd)
            IconButton(
              icon: const Icon(Icons.add, color: Colors.white),
              onPressed: () => _showFormSheet(null),
            ),
        ],
      ),
      body: Column(
        children: [
          // Search bar
          Padding(
            padding: EdgeInsets.all(12.w),
            child: TextField(
              controller: _searchController,
              decoration: InputDecoration(
                hintText: 'Search ${widget.title}...',
                prefixIcon: const Icon(Icons.search),
                suffixIcon: _search.isNotEmpty
                    ? IconButton(
                        icon: const Icon(Icons.clear),
                        onPressed: () {
                          _searchController.clear();
                          setState(() => _search = '');
                          _loadData();
                        },
                      )
                    : null,
                border: OutlineInputBorder(borderRadius: BorderRadius.circular(10.r)),
                filled: true,
                fillColor: Colors.white,
                contentPadding: EdgeInsets.symmetric(horizontal: 16.w, vertical: 12.h),
              ),
              onSubmitted: (v) {
                setState(() => _search = v);
                _loadData();
              },
            ),
          ),
          // Content
          Expanded(child: _buildContent()),
        ],
      ),
    );
  }

  Widget _buildContent() {
    if (_isLoading) {
      return const Center(child: CircularProgressIndicator());
    }

    if (_error != null) {
      return Center(
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            Icon(Icons.error_outline, size: 48.sp, color: Colors.red),
            SizedBox(height: 12.h),
            Text('Error loading data', style: TextStyle(fontSize: 16.sp, fontWeight: FontWeight.w600)),
            SizedBox(height: 8.h),
            Padding(
              padding: EdgeInsets.symmetric(horizontal: 32.w),
              child: Text(_error!, style: TextStyle(fontSize: 13.sp, color: Colors.grey), textAlign: TextAlign.center),
            ),
            SizedBox(height: 16.h),
            ElevatedButton.icon(
              onPressed: _loadData,
              icon: const Icon(Icons.refresh),
              label: const Text('Retry'),
            ),
          ],
        ),
      );
    }

    if (_items.isEmpty) {
      return Center(
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            Icon(Icons.inbox_outlined, size: 64.sp, color: Colors.grey.shade400),
            SizedBox(height: 16.h),
            Text(
              'No ${widget.title.toLowerCase()} found',
              style: TextStyle(fontSize: 16.sp, color: Colors.grey.shade600),
            ),
            if (widget.canAdd) ...[
              SizedBox(height: 16.h),
              ElevatedButton.icon(
                onPressed: () => _showFormSheet(null),
                icon: const Icon(Icons.add),
                label: Text('Add ${widget.itemLabel}'),
                style: ElevatedButton.styleFrom(backgroundColor: AppColors.primary),
              ),
            ],
          ],
        ),
      );
    }

    return RefreshIndicator(
      onRefresh: () => _loadData(),
      child: Column(
        children: [
          // Item count header
          Container(
            padding: EdgeInsets.symmetric(horizontal: 16.w, vertical: 8.h),
            child: Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Text(
                  '${_items.length} ${_items.length == 1 ? widget.itemLabel : '${widget.itemLabel}s'}',
                  style: TextStyle(fontSize: 13.sp, color: Colors.grey.shade600, fontWeight: FontWeight.w500),
                ),
                if (_lastPage > 1)
                  Text('Page $_page of $_lastPage', style: TextStyle(fontSize: 12.sp, color: Colors.grey)),
              ],
            ),
          ),
          // List
          Expanded(
            child: ListView.builder(
              padding: EdgeInsets.symmetric(horizontal: 12.w),
              itemCount: _items.length,
              itemBuilder: (context, index) {
                final item = _items[index];
                return _buildItemCard(item);
              },
            ),
          ),
          // Pagination
          if (_lastPage > 1)
            Container(
              padding: EdgeInsets.symmetric(vertical: 8.h),
              child: Row(
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  IconButton(
                    icon: const Icon(Icons.chevron_left),
                    onPressed: _page > 1
                        ? () {
                            _page--;
                            _loadData(reset: false);
                          }
                        : null,
                  ),
                  Text('$_page / $_lastPage', style: TextStyle(fontSize: 14.sp, fontWeight: FontWeight.w500)),
                  IconButton(
                    icon: const Icon(Icons.chevron_right),
                    onPressed: _page < _lastPage
                        ? () {
                            _page++;
                            _loadData(reset: false);
                          }
                        : null,
                  ),
                ],
              ),
            ),
        ],
      ),
    );
  }

  Widget _buildItemCard(Map<String, dynamic> item) {
    if (widget.customRowBuilder != null) {
      return widget.customRowBuilder!(item);
    }

    final name = item[widget.nameKey]?.toString() ?? item['department_name']?.toString() ?? 'Unnamed';
    final status = item['status'];
    final bool isActive = status == 1 || status == '1' || status == true || status == 'active';

    return Card(
      margin: EdgeInsets.only(bottom: 8.h),
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10.r)),
      elevation: 1,
      child: InkWell(
        onTap: widget.canEdit ? () => _showFormSheet(item) : null,
        borderRadius: BorderRadius.circular(10.r),
        child: Padding(
          padding: EdgeInsets.all(14.w),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              // Header row: name + status
              Row(
                children: [
                  Expanded(
                    child: Text(
                      name,
                      style: TextStyle(fontSize: 15.sp, fontWeight: FontWeight.w600, color: AppColors.textPrimary),
                    ),
                  ),
                  if (widget.showStatusBadge && status != null)
                    Container(
                      padding: EdgeInsets.symmetric(horizontal: 10.w, vertical: 4.h),
                      decoration: BoxDecoration(
                        color: isActive ? Colors.green.shade50 : Colors.red.shade50,
                        borderRadius: BorderRadius.circular(20.r),
                        border: Border.all(color: isActive ? Colors.green.shade300 : Colors.red.shade300),
                      ),
                      child: Text(
                        isActive ? 'Active' : 'Inactive',
                        style: TextStyle(
                          fontSize: 11.sp,
                          fontWeight: FontWeight.w600,
                          color: isActive ? Colors.green.shade700 : Colors.red.shade700,
                        ),
                      ),
                    ),
                ],
              ),
              // Extra column values
              ...widget.columns.where((c) => c.key != widget.nameKey && c.key != 'status' && c.key != 'action').map((col) {
                final value = item[col.key];
                if (value == null || value.toString().isEmpty) return const SizedBox.shrink();
                return Padding(
                  padding: EdgeInsets.only(top: 6.h),
                  child: col.builder != null
                      ? col.builder!(value, item)
                      : Row(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            SizedBox(
                              width: 100.w,
                              child: Text(
                                col.label,
                                style: TextStyle(fontSize: 12.sp, color: Colors.grey.shade600),
                              ),
                            ),
                            Expanded(
                              child: Text(
                                value.toString(),
                                style: TextStyle(fontSize: 13.sp, color: AppColors.textPrimary),
                                maxLines: 2,
                                overflow: TextOverflow.ellipsis,
                              ),
                            ),
                          ],
                        ),
                );
              }),
              // Action buttons
              if (widget.canEdit || widget.canDelete)
                Padding(
                  padding: EdgeInsets.only(top: 10.h),
                  child: Row(
                    mainAxisAlignment: MainAxisAlignment.end,
                    children: [
                      if (widget.canEdit)
                        TextButton.icon(
                          onPressed: () => _showFormSheet(item),
                          icon: Icon(Icons.edit_outlined, size: 16.sp, color: AppColors.primary),
                          label: Text('Edit', style: TextStyle(fontSize: 12.sp, color: AppColors.primary)),
                          style: TextButton.styleFrom(
                            padding: EdgeInsets.symmetric(horizontal: 12.w, vertical: 4.h),
                          ),
                        ),
                      if (widget.canDelete) ...[
                        SizedBox(width: 8.w),
                        TextButton.icon(
                          onPressed: () => _showDeleteDialog(item),
                          icon: Icon(Icons.delete_outline, size: 16.sp, color: Colors.red),
                          label: Text('Delete', style: TextStyle(fontSize: 12.sp, color: Colors.red)),
                          style: TextButton.styleFrom(
                            padding: EdgeInsets.symmetric(horizontal: 12.w, vertical: 4.h),
                          ),
                        ),
                      ],
                    ],
                  ),
                ),
            ],
          ),
        ),
      ),
    );
  }

  void _showFormSheet(Map<String, dynamic>? item) {
    final isEditing = item != null;
    final formData = <String, dynamic>{};

    // Initialize form data
    for (var field in widget.formFields) {
      if (isEditing) {
        formData[field.key] = item[field.key] ?? field.defaultValue;
      } else {
        formData[field.key] = field.defaultValue;
      }
    }

    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: Colors.transparent,
      builder: (context) => StatefulBuilder(
        builder: (context, setSheetState) {
          return Container(
            constraints: BoxConstraints(maxHeight: MediaQuery.of(context).size.height * 0.85),
            decoration: BoxDecoration(
              color: Colors.white,
              borderRadius: BorderRadius.vertical(top: Radius.circular(20.r)),
            ),
            child: Column(
              mainAxisSize: MainAxisSize.min,
              children: [
                // Handle bar
                Container(
                  margin: EdgeInsets.only(top: 12.h),
                  width: 40.w,
                  height: 4.h,
                  decoration: BoxDecoration(color: Colors.grey.shade300, borderRadius: BorderRadius.circular(2.r)),
                ),
                // Title
                Padding(
                  padding: EdgeInsets.all(16.w),
                  child: Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      Text(
                        isEditing ? 'Edit ${widget.itemLabel}' : 'Add ${widget.itemLabel}',
                        style: TextStyle(fontSize: 18.sp, fontWeight: FontWeight.bold),
                      ),
                      IconButton(icon: const Icon(Icons.close), onPressed: () => Navigator.pop(context)),
                    ],
                  ),
                ),
                const Divider(height: 1),
                // Form fields
                Flexible(
                  child: SingleChildScrollView(
                    padding: EdgeInsets.all(16.w),
                    child: Column(
                      children: widget.formFields.map((field) {
                        return Padding(
                          padding: EdgeInsets.only(bottom: 16.h),
                          child: _buildFormField(field, formData, setSheetState),
                        );
                      }).toList(),
                    ),
                  ),
                ),
                // Submit button
                Padding(
                  padding: EdgeInsets.fromLTRB(16.w, 8.h, 16.w, MediaQuery.of(context).viewInsets.bottom + 16.h),
                  child: SizedBox(
                    width: double.infinity,
                    height: 48.h,
                    child: ElevatedButton(
                      onPressed: _isSaving ? null : () => _submitForm(item, formData, setSheetState),
                      style: ElevatedButton.styleFrom(
                        backgroundColor: AppColors.primary,
                        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10.r)),
                      ),
                      child: _isSaving
                          ? SizedBox(width: 20.w, height: 20.w, child: const CircularProgressIndicator(color: Colors.white, strokeWidth: 2))
                          : Text(
                              isEditing ? 'Update' : 'Submit',
                              style: TextStyle(fontSize: 16.sp, color: Colors.white, fontWeight: FontWeight.w600),
                            ),
                    ),
                  ),
                ),
              ],
            ),
          );
        },
      ),
    );
  }

  Widget _buildFormField(CrudField field, Map<String, dynamic> formData, StateSetter setSheetState) {
    switch (field.type) {
      case CrudFieldType.textarea:
        return TextFormField(
          initialValue: formData[field.key]?.toString() ?? '',
          decoration: _inputDecoration(field.label, field.required),
          maxLines: field.maxLines > 1 ? field.maxLines : 3,
          onChanged: (v) => formData[field.key] = v,
        );
      case CrudFieldType.number:
        return TextFormField(
          initialValue: formData[field.key]?.toString() ?? '',
          decoration: _inputDecoration(field.label, field.required),
          keyboardType: const TextInputType.numberWithOptions(decimal: true),
          onChanged: (v) => formData[field.key] = num.tryParse(v) ?? v,
        );
      case CrudFieldType.email:
        return TextFormField(
          initialValue: formData[field.key]?.toString() ?? '',
          decoration: _inputDecoration(field.label, field.required),
          keyboardType: TextInputType.emailAddress,
          onChanged: (v) => formData[field.key] = v,
        );
      case CrudFieldType.phone:
        return TextFormField(
          initialValue: formData[field.key]?.toString() ?? '',
          decoration: _inputDecoration(field.label, field.required),
          keyboardType: TextInputType.phone,
          onChanged: (v) => formData[field.key] = v,
        );
      case CrudFieldType.dropdown:
        final currentVal = formData[field.key]?.toString();
        final validValues = field.options?.map((o) => o.value).toList() ?? [];
        return DropdownButtonFormField<String>(
          initialValue: validValues.contains(currentVal) ? currentVal : null,
          decoration: _inputDecoration(field.label, field.required),
          items: field.options?.map((o) => DropdownMenuItem(value: o.value, child: Text(o.label))).toList(),
          onChanged: (v) {
            setSheetState(() => formData[field.key] = v);
          },
        );
      case CrudFieldType.toggle:
        final isOn = formData[field.key] == true || formData[field.key] == 1 || formData[field.key] == '1';
        return SwitchListTile(
          title: Text(field.label, style: TextStyle(fontSize: 14.sp)),
          value: isOn,
          activeThumbColor: AppColors.primary,
          contentPadding: EdgeInsets.symmetric(horizontal: 12.w),
          shape: RoundedRectangleBorder(
            borderRadius: BorderRadius.circular(8.r),
            side: BorderSide(color: Colors.grey.shade300),
          ),
          tileColor: Colors.white,
          onChanged: (v) {
            setSheetState(() => formData[field.key] = v ? 1 : 0);
          },
        );
      case CrudFieldType.date:
        final displayText = formData[field.key]?.toString() ?? 'Select date';
        return InkWell(
          onTap: () async {
            final picked = await showDatePicker(
              context: context,
              initialDate: DateTime.tryParse(formData[field.key]?.toString() ?? '') ?? DateTime.now(),
              firstDate: DateTime(2020),
              lastDate: DateTime(2030),
            );
            if (picked != null) {
              setSheetState(() => formData[field.key] = picked.toIso8601String().substring(0, 10));
            }
          },
          child: InputDecorator(
            decoration: _inputDecoration(field.label, field.required),
            child: Text(displayText, style: TextStyle(fontSize: 14.sp)),
          ),
        );
      case CrudFieldType.color:
        return TextFormField(
          initialValue: formData[field.key]?.toString() ?? '#000000',
          decoration: _inputDecoration(field.label, field.required).copyWith(hintText: '#RRGGBB'),
          onChanged: (v) => formData[field.key] = v,
        );
      default:
        return TextFormField(
          initialValue: formData[field.key]?.toString() ?? '',
          decoration: _inputDecoration(field.label, field.required).copyWith(hintText: field.hint),
          onChanged: (v) => formData[field.key] = v,
        );
    }
  }

  InputDecoration _inputDecoration(String label, bool required) {
    return InputDecoration(
      labelText: required ? '$label *' : label,
      border: OutlineInputBorder(borderRadius: BorderRadius.circular(8.r)),
      filled: true,
      fillColor: Colors.grey.shade50,
      contentPadding: EdgeInsets.symmetric(horizontal: 14.w, vertical: 12.h),
    );
  }

  Future<void> _submitForm(Map<String, dynamic>? existingItem, Map<String, dynamic> formData, StateSetter setSheetState) async {
    setSheetState(() => _isSaving = true);
    setState(() => _isSaving = true);

    try {
      final client = ref.read(apiClientProvider);
      if (existingItem != null) {
        await client.dio.put('${widget.apiPath}/${existingItem['id']}', data: formData);
      } else {
        await client.dio.post(widget.apiPath, data: formData);
      }

      if (mounted) {
        Navigator.pop(context);
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text(existingItem != null ? '${widget.itemLabel} updated' : '${widget.itemLabel} created'),
            backgroundColor: Colors.green,
          ),
        );
        _loadData();
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Error: ${ErrorMessageUtils.generate(e)}'), backgroundColor: Colors.red),
        );
      }
    } finally {
      setSheetState(() => _isSaving = false);
      if (mounted) setState(() => _isSaving = false);
    }
  }

  void _showDeleteDialog(Map<String, dynamic> item) {
    final name = item[widget.nameKey]?.toString() ?? item['department_name']?.toString() ?? widget.itemLabel;
    showDialog(
      context: context,
      builder: (context) => AlertDialog(
        title: Text('Delete ${widget.itemLabel}'),
        content: Text('Are you sure you want to delete "$name"?'),
        actions: [
          TextButton(onPressed: () => Navigator.pop(context), child: const Text('Cancel')),
          ElevatedButton(
            onPressed: () {
              Navigator.pop(context);
              _deleteItem(item);
            },
            style: ElevatedButton.styleFrom(backgroundColor: Colors.red),
            child: const Text('Delete', style: TextStyle(color: Colors.white)),
          ),
        ],
      ),
    );
  }

  Future<void> _deleteItem(Map<String, dynamic> item) async {
    try {
      final client = ref.read(apiClientProvider);
      await client.dio.delete('${widget.apiPath}/${item['id']}');
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('${widget.itemLabel} deleted'), backgroundColor: Colors.green),
        );
        _loadData();
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Error: ${ErrorMessageUtils.generate(e)}'), backgroundColor: Colors.red),
        );
      }
    }
  }
}
