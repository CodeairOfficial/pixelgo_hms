import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:go_router/go_router.dart';
import 'package:hotel_app/core/theme/app_theme.dart';
import 'package:hotel_app/core/widgets/custom_text_field.dart';
import 'package:hotel_app/core/widgets/primary_button.dart';
import 'package:hotel_app/features/rooms/domain/entities/room.dart';
import 'package:hotel_app/features/rooms/presentation/providers/room_provider.dart';

class RoomFormScreen extends ConsumerStatefulWidget {
  final Room? room;

  const RoomFormScreen({super.key, this.room});

  @override
  ConsumerState<RoomFormScreen> createState() => _RoomFormScreenState();
}

class _RoomFormScreenState extends ConsumerState<RoomFormScreen> {
  final _formKey = GlobalKey<FormState>();
  late TextEditingController _roomNumberController;
  int? _selectedRoomTypeId;
  int _status = 1; // 1: Enable, 0: Disable
  bool _isLoading = false;

  @override
  void initState() {
    super.initState();
    _roomNumberController = TextEditingController(text: widget.room?.roomNumber);
    _selectedRoomTypeId = widget.room?.roomType?.id;
    _status = widget.room?.status ?? 1;
  }

  @override
  void dispose() {
    _roomNumberController.dispose();
    super.dispose();
  }

  Future<void> _submit() async {
    if (!_formKey.currentState!.validate()) return;
    if (_selectedRoomTypeId == null) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Please select a room type')),
      );
      return;
    }

    setState(() => _isLoading = true);

    final params = {
      'room_number': _roomNumberController.text,
      'room_type_id': _selectedRoomTypeId,
      'status': _status,
    };

    try {
      if (widget.room != null) {
        await ref.read(roomsNotifierProvider.notifier).updateRoom(widget.room!.id, params);
      } else {
        await ref.read(roomsNotifierProvider.notifier).addRoom(params);
      }
      
      if (mounted) {
        context.pop();
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(widget.room != null ? 'Room updated' : 'Room created')),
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
    final roomTypesState = ref.watch(roomTypesNotifierProvider);

    return Scaffold(
      backgroundColor: AppColors.background,
      appBar: AppBar(
        title: Text(widget.room != null ? 'Edit Room' : 'Add Room'),
      ),
      body: SingleChildScrollView(
        padding: EdgeInsets.all(16.w),
        child: Form(
          key: _formKey,
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              CustomTextField(
                controller: _roomNumberController,
                label: 'Room Number',
                hint: 'Enter room number (e.g. 101)',
                validator: (value) {
                  if (value == null || value.isEmpty) {
                    return 'Please enter room number';
                  }
                  return null;
                },
              ),
              SizedBox(height: 16.h),
              Text(
                'Room Type',
                style: TextStyle(
                  fontSize: 14.sp,
                  fontWeight: FontWeight.w500,
                  color: AppColors.textPrimary,
                ),
              ),
              SizedBox(height: 8.h),
              roomTypesState.when(
                data: (roomTypes) {
                  if (roomTypes.isEmpty) {
                     return const Text('No room types available. Please create a room type first.');
                  }
                  return DropdownButtonFormField<int>(
                    initialValue: _selectedRoomTypeId,
                    decoration: InputDecoration(
                      border: OutlineInputBorder(
                        borderRadius: BorderRadius.circular(8.r),
                        borderSide: BorderSide(color: Colors.grey.shade300),
                      ),
                      enabledBorder: OutlineInputBorder(
                        borderRadius: BorderRadius.circular(8.r),
                        borderSide: BorderSide(color: Colors.grey.shade300),
                      ),
                      contentPadding: EdgeInsets.symmetric(horizontal: 12.w, vertical: 12.h),
                    ),
                    hint: const Text('Select Room Type'),
                    items: roomTypes.map((type) {
                      return DropdownMenuItem<int>(
                        value: type.id,
                        child: Text(type.name),
                      );
                    }).toList(),
                    onChanged: (value) {
                      setState(() {
                        _selectedRoomTypeId = value;
                      });
                    },
                  );
                },
                loading: () => const CircularProgressIndicator(),
                error: (e, s) => Text('Error loading room types: $e'),
              ),
              SizedBox(height: 16.h),
              Row(
                children: [
                  Text(
                    'Status',
                    style: TextStyle(
                      fontSize: 14.sp,
                      fontWeight: FontWeight.w500,
                      color: AppColors.textPrimary,
                    ),
                  ),
                  const Spacer(),
                  Switch(
                    value: _status == 1,
                    activeTrackColor: AppColors.primary,
                    onChanged: (value) {
                      setState(() {
                        _status = value ? 1 : 0;
                      });
                    },
                  ),
                  SizedBox(width: 8.w),
                  Text(
                    _status == 1 ? 'Active' : 'Inactive',
                    style: TextStyle(
                      fontSize: 14.sp,
                      color: _status == 1 ? Colors.green : Colors.red,
                    ),
                  ),
                ],
              ),
              SizedBox(height: 24.h),
              PrimaryButton(
                text: widget.room != null ? 'Update Room' : 'Create Room',
                onPressed: _isLoading ? null : _submit,
                isLoading: _isLoading,
              ),
            ],
          ),
        ),
      ),
    );
  }
}
