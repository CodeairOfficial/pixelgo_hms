import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:go_router/go_router.dart';
import 'package:hotel_app/core/theme/app_theme.dart';
import 'package:hotel_app/core/widgets/custom_text_field.dart';
import 'package:hotel_app/core/widgets/primary_button.dart';
import 'package:hotel_app/features/rooms/domain/entities/room_type.dart';
import 'package:hotel_app/features/rooms/presentation/providers/room_provider.dart';

class RoomTypeFormScreen extends ConsumerStatefulWidget {
  final RoomType? roomType;

  const RoomTypeFormScreen({super.key, this.roomType});

  @override
  ConsumerState<RoomTypeFormScreen> createState() => _RoomTypeFormScreenState();
}

class _RoomTypeFormScreenState extends ConsumerState<RoomTypeFormScreen> {
  final _formKey = GlobalKey<FormState>();
  late TextEditingController _nameController;
  late TextEditingController _priceController;
  late TextEditingController _adultsController;
  late TextEditingController _childrenController;
  late TextEditingController _descriptionController;

  List<String> _beds = [];
  List<int> _selectedAmenities = [];
  List<int> _selectedFacilities = [];
  bool _isLoading = false;

  @override
  void initState() {
    super.initState();
    _nameController = TextEditingController(text: widget.roomType?.name);
    _priceController = TextEditingController(text: widget.roomType?.dailyPrice.toString());
    _adultsController = TextEditingController(text: widget.roomType?.totalAdult.toString());
    _childrenController = TextEditingController(text: widget.roomType?.totalChild.toString());
    _descriptionController = TextEditingController(text: widget.roomType?.description);

    if (widget.roomType != null) {
      _beds = List.from(widget.roomType!.beds);
      _selectedAmenities = widget.roomType!.amenities.map((e) => e.id).toList();
      _selectedFacilities = widget.roomType!.facilities.map((e) => e.id).toList();
    }
  }

  @override
  void dispose() {
    _nameController.dispose();
    _priceController.dispose();
    _adultsController.dispose();
    _childrenController.dispose();
    _descriptionController.dispose();
    super.dispose();
  }

  Future<void> _submit() async {
    if (!_formKey.currentState!.validate()) return;

    setState(() => _isLoading = true);

    final params = {
      'name': _nameController.text,
      'daily_price': double.tryParse(_priceController.text) ?? 0,
      'total_adult': int.tryParse(_adultsController.text) ?? 0,
      'total_child': int.tryParse(_childrenController.text) ?? 0,
      'description': _descriptionController.text,
      'beds': _beds,
      'amenities': _selectedAmenities,
      'facilities': _selectedFacilities,
    };

    try {
      if (widget.roomType != null) {
        await ref.read(roomTypesNotifierProvider.notifier).updateRoomType(widget.roomType!.id, params);
      } else {
        await ref.read(roomTypesNotifierProvider.notifier).addRoomType(params);
      }
      
      if (mounted) {
        context.pop();
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(widget.roomType != null ? 'Room type updated' : 'Room type created')),
        );
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(e.toString())),
        );
      }
    } finally {
      if (mounted) {
        setState(() => _isLoading = false);
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    final amenitiesAsync = ref.watch(amenitiesProvider);
    final facilitiesAsync = ref.watch(facilitiesProvider);

    return Scaffold(
      appBar: AppBar(
        title: Text(widget.roomType != null ? 'Edit Room Type' : 'Add Room Type'),
      ),
      body: SingleChildScrollView(
        padding: EdgeInsets.all(16.w),
        child: Form(
          key: _formKey,
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              CustomTextField(
                label: 'Name',
                controller: _nameController,
                validator: (v) => v?.isEmpty ?? true ? 'Required' : null,
              ),
              SizedBox(height: 16.h),
              Row(
                children: [
                  Expanded(
                    child: CustomTextField(
                      label: 'Price / Night',
                      controller: _priceController,
                      keyboardType: TextInputType.number,
                      validator: (v) => v?.isEmpty ?? true ? 'Required' : null,
                    ),
                  ),
                  SizedBox(width: 16.w),
                  Expanded(
                    child: CustomTextField(
                      label: 'Adults',
                      controller: _adultsController,
                      keyboardType: TextInputType.number,
                      validator: (v) => v?.isEmpty ?? true ? 'Required' : null,
                    ),
                  ),
                  SizedBox(width: 16.w),
                  Expanded(
                    child: CustomTextField(
                      label: 'Children',
                      controller: _childrenController,
                      keyboardType: TextInputType.number,
                      validator: (v) => v?.isEmpty ?? true ? 'Required' : null,
                    ),
                  ),
                ],
              ),
              SizedBox(height: 16.h),
              CustomTextField(
                label: 'Description',
                controller: _descriptionController,
                textInputAction: TextInputAction.newline,
                keyboardType: TextInputType.multiline,
              ),
              SizedBox(height: 24.h),
              
              // Beds Section
              _buildSectionHeader('Beds'),
              ..._beds.asMap().entries.map((entry) => Padding(
                padding: EdgeInsets.only(bottom: 8.h),
                child: Row(
                  children: [
                    Expanded(
                      child: Text(entry.value),
                    ),
                    IconButton(
                      icon: const Icon(Icons.delete, color: Colors.red),
                      onPressed: () {
                        setState(() {
                          _beds.removeAt(entry.key);
                        });
                      },
                    ),
                  ],
                ),
              )),
              OutlinedButton.icon(
                onPressed: () async {
                  final result = await showDialog<String>(
                    context: context,
                    builder: (context) => _AddBedDialog(),
                  );
                  if (result != null && result.isNotEmpty) {
                    setState(() {
                      _beds.add(result);
                    });
                  }
                },
                icon: const Icon(Icons.add),
                label: const Text('Add Bed'),
              ),
              
              SizedBox(height: 24.h),

              // Amenities Section
              _buildSectionHeader('Amenities'),
              amenitiesAsync.when(
                data: (amenities) => Wrap(
                  spacing: 8.w,
                  children: amenities.map((amenity) {
                    final isSelected = _selectedAmenities.contains(amenity.id);
                    return FilterChip(
                      label: Text(amenity.name),
                      selected: isSelected,
                      onSelected: (selected) {
                        setState(() {
                          if (selected) {
                            _selectedAmenities.add(amenity.id);
                          } else {
                            _selectedAmenities.remove(amenity.id);
                          }
                        });
                      },
                    );
                  }).toList(),
                ),
                loading: () => const CircularProgressIndicator(),
                error: (e, _) => Text('Error: $e'),
              ),

              SizedBox(height: 24.h),

              // Facilities Section
              _buildSectionHeader('Facilities'),
              facilitiesAsync.when(
                data: (facilities) => Wrap(
                  spacing: 8.w,
                  children: facilities.map((facility) {
                    final isSelected = _selectedFacilities.contains(facility.id);
                    return FilterChip(
                      label: Text(facility.name),
                      selected: isSelected,
                      onSelected: (selected) {
                        setState(() {
                          if (selected) {
                            _selectedFacilities.add(facility.id);
                          } else {
                            _selectedFacilities.remove(facility.id);
                          }
                        });
                      },
                    );
                  }).toList(),
                ),
                loading: () => const CircularProgressIndicator(),
                error: (e, _) => Text('Error: $e'),
              ),

              SizedBox(height: 32.h),
              PrimaryButton(
                text: widget.roomType != null ? 'Update Room Type' : 'Create Room Type',
                onPressed: _submit,
                isLoading: _isLoading,
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildSectionHeader(String title) {
    return Padding(
      padding: EdgeInsets.only(bottom: 8.h),
      child: Text(
        title,
        style: Theme.of(context).textTheme.titleMedium?.copyWith(
          fontWeight: FontWeight.bold,
          color: AppColors.textPrimary,
        ),
      ),
    );
  }
}

class _AddBedDialog extends StatefulWidget {
  @override
  State<_AddBedDialog> createState() => _AddBedDialogState();
}

class _AddBedDialogState extends State<_AddBedDialog> {
  final _controller = TextEditingController();

  @override
  Widget build(BuildContext context) {
    return AlertDialog(
      title: const Text('Add Bed'),
      content: TextField(
        controller: _controller,
        decoration: const InputDecoration(hintText: 'e.g. 1 King Bed'),
        autofocus: true,
      ),
      actions: [
        TextButton(
          onPressed: () => Navigator.pop(context),
          child: const Text('Cancel'),
        ),
        TextButton(
          onPressed: () => Navigator.pop(context, _controller.text),
          child: const Text('Add'),
        ),
      ],
    );
  }
}
