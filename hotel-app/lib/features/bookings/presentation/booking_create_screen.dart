import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:go_router/go_router.dart';
import 'package:hotel_app/core/theme/app_theme.dart';
import 'package:hotel_app/core/data/generic_repository.dart';
import 'package:hotel_app/core/network/api_client.dart';
import 'package:intl/intl.dart';
import 'package:dio/dio.dart';
import 'package:image_picker/image_picker.dart';
import 'dart:io';

import 'package:hotel_app/features/auth/presentation/providers/auth_provider.dart';
import 'package:hotel_app/features/rooms/presentation/providers/room_provider.dart';
import 'package:hotel_app/features/rooms/domain/entities/room_type.dart';

class BookingCreateScreen extends ConsumerStatefulWidget {
  const BookingCreateScreen({super.key});

  @override
  ConsumerState<BookingCreateScreen> createState() => _BookingCreateScreenState();
}

class _BookingCreateScreenState extends ConsumerState<BookingCreateScreen> {
  final _formKey = GlobalKey<FormState>();
  
  // Search State
  DateTime _checkInDate = DateTime.now();
  DateTime _checkOutDate = DateTime.now().add(const Duration(days: 1));
  TimeOfDay _checkInTime = const TimeOfDay(hour: 12, minute: 0);
  TimeOfDay _checkOutTime = const TimeOfDay(hour: 11, minute: 0);
  String? _selectedRoomTypeId;
  int _roomCount = 1;
  bool _isSearching = false;
  List<dynamic> _availableRooms = [];
  Map<String, dynamic>? _pricingInfo;
  String _bookingType = 'daily'; // daily, monthly, hourly

  // Selection State
  final Set<String> _selectedRoomIds = {};

  // Guest & Payment State
  int _guestType = 1; // 1: Walk-in, 2: Existing
  String? _guestName;
  String? _guestEmail;
  String? _guestPhone;
  String? _guestAddress;
  int _totalAdult = 1;
  int _totalChild = 0;
  String? _selectedPaymentSystemId;
  double _paidAmount = 0;

  // ID Proof State
  String? _idProofType;
  String? _idProofNumber;
  File? _idProofFront;
  File? _idProofBack;

  int _currentStep = 0;
  final ImagePicker _picker = ImagePicker();

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.background,
      appBar: AppBar(
        title: const Text('Book Room'),
        leading: IconButton(
          icon: const Icon(Icons.arrow_back),
          onPressed: () {
            if (_currentStep > 0) {
              setState(() => _currentStep--);
            } else {
              context.pop();
            }
          },
        ),
      ),
      body: Column(
        children: [
          _buildStepper(),
          Expanded(
            child: SingleChildScrollView(
              padding: EdgeInsets.all(16.w),
              child: _buildCurrentStep(),
            ),
          ),
          _buildBottomBar(),
        ],
      ),
    );
  }

  Widget _buildStepper() {
    return Container(
      color: Colors.white,
      padding: EdgeInsets.symmetric(vertical: 16.h),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceEvenly,
        children: [
          _buildStepIndicator(0, 'Search'),
          _buildStepLine(),
          _buildStepIndicator(1, 'Select Room'),
          _buildStepLine(),
          _buildStepIndicator(2, 'Guest Info'),
        ],
      ),
    );
  }

  Widget _buildStepIndicator(int step, String label) {
    final isActive = _currentStep >= step;
    return Column(
      children: [
        CircleAvatar(
          radius: 12.r,
          backgroundColor: isActive ? AppColors.primary : Colors.grey.shade300,
          child: isActive
              ? Icon(Icons.check, size: 16.sp, color: Colors.white)
              : Text('${step + 1}', style: TextStyle(fontSize: 12.sp, color: Colors.grey.shade600)),
        ),
        SizedBox(height: 4.h),
        Text(
          label,
          style: TextStyle(
            fontSize: 12.sp,
            color: isActive ? AppColors.primary : Colors.grey,
            fontWeight: isActive ? FontWeight.bold : FontWeight.normal,
          ),
        ),
      ],
    );
  }

  Widget _buildStepLine() {
    return Container(width: 40.w, height: 1.h, color: Colors.grey.shade300);
  }

  Widget _buildCurrentStep() {
    switch (_currentStep) {
      case 0:
        return _buildSearchStep();
      case 1:
        return _buildRoomSelectionStep();
      case 2:
        return _buildGuestInfoStep();
      default:
        return const SizedBox.shrink();
    }
  }

  // ---------------- STEP 0: SEARCH ----------------
  Widget _buildSearchStep() {
    final roomTypesAsync = ref.watch(roomTypesNotifierProvider);

    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text('Booking Type', style: TextStyle(fontSize: 16.sp, fontWeight: FontWeight.bold)),
        SizedBox(height: 8.h),
        DropdownButtonFormField<String>(
          value: _bookingType,
          decoration: _inputDecoration('Type'),
          items: const [
            DropdownMenuItem(value: 'daily', child: Text('Daily Booking')),
            DropdownMenuItem(value: 'monthly', child: Text('Monthly Booking')),
            DropdownMenuItem(value: 'hourly', child: Text('Hourly Booking')),
          ],
          onChanged: (v) => setState(() => _bookingType = v!),
        ),

        SizedBox(height: 16.h),
        Text('Booking Dates', style: TextStyle(fontSize: 16.sp, fontWeight: FontWeight.bold)),
        SizedBox(height: 8.h),
        
        // Date Pickers
        Row(
          children: [
            Expanded(
              child: _buildDatePicker(
                label: 'Check In Date',
                selectedDate: _checkInDate,
                onTap: () => _pickDate(true),
              ),
            ),
            SizedBox(width: 12.w),
            Expanded(
              child: _buildDatePicker(
                label: 'Check Out Date',
                selectedDate: _checkOutDate,
                onTap: () => _pickDate(false),
              ),
            ),
          ],
        ),
        
        // Time Pickers (Only for Hourly)
        if (_bookingType == 'hourly') ...[
          SizedBox(height: 12.h),
          Row(
            children: [
              Expanded(
                child: _buildTimePicker(
                  label: 'Check In Time',
                  selectedTime: _checkInTime,
                  onTap: () => _pickTime(true),
                ),
              ),
              SizedBox(width: 12.w),
              Expanded(
                child: _buildTimePicker(
                  label: 'Check Out Time',
                  selectedTime: _checkOutTime,
                  onTap: () => _pickTime(false),
                ),
              ),
            ],
          ),
        ],
        
        SizedBox(height: 24.h),
        Text('Room Details', style: TextStyle(fontSize: 16.sp, fontWeight: FontWeight.bold)),
        SizedBox(height: 8.h),
        
        roomTypesAsync.when(
          data: (types) {
             if (types.isEmpty) {
               return Row(
                 children: [
                   const Expanded(child: Text('No room types available.')),
                   TextButton.icon(
                     onPressed: () => ref.refresh(roomTypesNotifierProvider),
                     icon: const Icon(Icons.refresh),
                     label: const Text('Refresh'),
                   ),
                 ],
               );
             }
             // Ensure selected ID is valid
             if (_selectedRoomTypeId != null && !types.any((t) => t.id.toString() == _selectedRoomTypeId)) {
               _selectedRoomTypeId = null;
             }
             return DropdownButtonFormField<String>(
              value: _selectedRoomTypeId,
              hint: const Text('Select Room Type'),
              decoration: _inputDecoration('Room Type'),
              items: types.map<DropdownMenuItem<String>>((t) {
                return DropdownMenuItem(value: t.id.toString(), child: Text(t.name));
              }).toList(),
              onChanged: (v) => setState(() => _selectedRoomTypeId = v),
            );
          },
          loading: () => const LinearProgressIndicator(),
          error: (e, s) => Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text('Error: $e', style: TextStyle(color: Colors.red)),
              TextButton(
                onPressed: () => ref.refresh(roomTypesNotifierProvider),
                child: const Text('Retry'),
              ),
            ],
          ),
        ),
        
        SizedBox(height: 16.h),
        
        Row(
          children: [
            Expanded(
              child: DropdownButtonFormField<int>(
                value: _roomCount,
                decoration: _inputDecoration('Number of Rooms'),
                items: List.generate(10, (index) => index + 1)
                    .map((e) => DropdownMenuItem(value: e, child: Text('$e Room(s)')))
                    .toList(),
                onChanged: (v) => setState(() => _roomCount = v!),
              ),
            ),
          ],
        ),

        SizedBox(height: 32.h),
        
        SizedBox(
          width: double.infinity,
          height: 50.h,
          child: ElevatedButton(
            onPressed: _searchRooms,
            style: ElevatedButton.styleFrom(
              backgroundColor: AppColors.primary,
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(8.r)),
            ),
            child: _isSearching 
              ? const CircularProgressIndicator(color: Colors.white) 
              : const Text('Search Availability', style: TextStyle(color: Colors.white, fontSize: 16)),
          ),
        ),
      ],
    );
  }

  // ---------------- STEP 1: ROOM SELECTION ----------------
  Widget _buildRoomSelectionStep() {
    if (_availableRooms.isEmpty) {
      return Center(
        child: Column(
          children: [
            Icon(Icons.hotel_class, size: 64.sp, color: Colors.grey),
            SizedBox(height: 16.h),
            Text('No rooms available for these dates.', style: TextStyle(fontSize: 16.sp)),
            TextButton(onPressed: () => setState(() => _currentStep = 0), child: const Text('Modify Search'))
          ],
        ),
      );
    }

    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          'Select $_roomCount Room(s)',
          style: TextStyle(fontSize: 16.sp, fontWeight: FontWeight.bold),
        ),
        SizedBox(height: 4.h),
        Text(
          'Available: ${_availableRooms.length}',
          style: TextStyle(fontSize: 14.sp, color: Colors.grey),
        ),
        SizedBox(height: 16.h),
        
        GridView.builder(
          shrinkWrap: true,
          physics: const NeverScrollableScrollPhysics(),
          gridDelegate: SliverGridDelegateWithFixedCrossAxisCount(
            crossAxisCount: 4,
            crossAxisSpacing: 10.w,
            mainAxisSpacing: 10.h,
            childAspectRatio: 1.2,
          ),
          itemCount: _availableRooms.length,
          itemBuilder: (context, index) {
            final room = _availableRooms[index];
            final id = room['id'].toString();
            final isSelected = _selectedRoomIds.contains(id);
            
            return InkWell(
              onTap: () {
                setState(() {
                  if (isSelected) {
                    _selectedRoomIds.remove(id);
                  } else {
                    if (_selectedRoomIds.length < _roomCount) {
                      _selectedRoomIds.add(id);
                    } else {
                       ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('You can only select $_roomCount rooms')));
                    }
                  }
                });
              },
              child: Container(
                decoration: BoxDecoration(
                  color: isSelected ? AppColors.primary : Colors.white,
                  border: Border.all(color: isSelected ? AppColors.primary : Colors.grey.shade300),
                  borderRadius: BorderRadius.circular(8.r),
                ),
                alignment: Alignment.center,
                child: Text(
                  room['room_number'] ?? 'N/A',
                  style: TextStyle(
                    color: isSelected ? Colors.white : Colors.black87,
                    fontWeight: FontWeight.bold,
                  ),
                ),
              ),
            );
          },
        ),
      ],
    );
  }

  // ---------------- STEP 2: GUEST INFO ----------------
  Widget _buildGuestInfoStep() {
    final paymentSystemsAsync = ref.watch(genericListProvider('hotel/payment-systems'));

    return Form(
      key: _formKey,
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text('Guest Details', style: TextStyle(fontSize: 16.sp, fontWeight: FontWeight.bold)),
          SizedBox(height: 12.h),
          
          DropdownButtonFormField<int>(
            value: _guestType,
            decoration: _inputDecoration('Guest Type'),
            items: const [
              DropdownMenuItem(value: 1, child: Text('Walk-in Guest')),
              DropdownMenuItem(value: 2, child: Text('Existing Guest')),
            ],
            onChanged: (v) => setState(() => _guestType = v!),
          ),
          SizedBox(height: 12.h),
          
          if (_guestType == 1) ...[
            _buildTextField(label: 'Full Name', onSaved: (v) => _guestName = v, validator: (v) => v!.isEmpty ? 'Required' : null),
            SizedBox(height: 12.h),
            _buildTextField(label: 'Email', onSaved: (v) => _guestEmail = v),
            SizedBox(height: 12.h),
            _buildTextField(label: 'Phone', onSaved: (v) => _guestPhone = v, validator: (v) => v!.isEmpty ? 'Required' : null),
            SizedBox(height: 12.h),
            _buildTextField(label: 'Address', onSaved: (v) => _guestAddress = v),
          ] else ...[
             _buildTextField(label: 'Search by Email/Mobile', onSaved: (v) => _guestEmail = v),
          ],

          SizedBox(height: 24.h),
          Text('Occupancy', style: TextStyle(fontSize: 16.sp, fontWeight: FontWeight.bold)),
          SizedBox(height: 12.h),
          Row(
            children: [
              Expanded(
                child: _buildTextField(
                  label: 'Adults', 
                  initialValue: '1',
                  onSaved: (v) => _totalAdult = int.tryParse(v ?? '1') ?? 1,
                  keyboardType: TextInputType.number,
                ),
              ),
              SizedBox(width: 12.w),
              Expanded(
                child: _buildTextField(
                  label: 'Children', 
                  initialValue: '0',
                  onSaved: (v) => _totalChild = int.tryParse(v ?? '0') ?? 0,
                  keyboardType: TextInputType.number,
                ),
              ),
            ],
          ),

          SizedBox(height: 24.h),
          Text('ID Proof Scanner', style: TextStyle(fontSize: 16.sp, fontWeight: FontWeight.bold)),
          SizedBox(height: 12.h),
          Row(
            children: [
              Expanded(
                child: DropdownButtonFormField<String>(
                  value: _idProofType,
                  decoration: _inputDecoration('ID Proof Type'),
                  items: const [
                    DropdownMenuItem(value: 'passport', child: Text('Passport')),
                    DropdownMenuItem(value: 'driving_license', child: Text('Driving License')),
                    DropdownMenuItem(value: 'national_id', child: Text('National ID')),
                    DropdownMenuItem(value: 'voter_id', child: Text('Voter ID')),
                    DropdownMenuItem(value: 'other', child: Text('Other')),
                  ],
                  onChanged: (v) => setState(() => _idProofType = v),
                ),
              ),
              SizedBox(width: 12.w),
              Expanded(
                child: _buildTextField(label: 'ID Number', onSaved: (v) => _idProofNumber = v),
              ),
            ],
          ),
          SizedBox(height: 12.h),
          Row(
            children: [
              Expanded(child: _buildImagePicker('Front Side', _idProofFront, (f) => setState(() => _idProofFront = f))),
              SizedBox(width: 12.w),
              Expanded(child: _buildImagePicker('Back Side', _idProofBack, (f) => setState(() => _idProofBack = f))),
            ],
          ),


          SizedBox(height: 24.h),
          Text('Payment', style: TextStyle(fontSize: 16.sp, fontWeight: FontWeight.bold)),
          SizedBox(height: 12.h),
          
          paymentSystemsAsync.when(
            data: (systems) => DropdownButtonFormField<String>(
              value: _selectedPaymentSystemId,
              decoration: _inputDecoration('Payment Method'),
              items: systems.map<DropdownMenuItem<String>>((s) {
                return DropdownMenuItem(value: s['id'].toString(), child: Text(s['name'] ?? 'Unknown'));
              }).toList(),
              onChanged: (v) => setState(() => _selectedPaymentSystemId = v),
            ),
            loading: () => const LinearProgressIndicator(),
            error: (e, s) => const SizedBox.shrink(),
          ),
          SizedBox(height: 12.h),
          
          _buildTextField(
            label: 'Paid Amount', 
            initialValue: '0',
            onSaved: (v) => _paidAmount = double.tryParse(v ?? '0') ?? 0,
            keyboardType: TextInputType.number,
          ),
        ],
      ),
    );
  }

  Widget _buildImagePicker(String label, File? image, Function(File?) onPick) {
    return InkWell(
      onTap: () async {
        final XFile? pickedFile = await _picker.pickImage(source: ImageSource.gallery);
        if (pickedFile != null) {
          onPick(File(pickedFile.path));
        }
      },
      child: Container(
        height: 100.h,
        decoration: BoxDecoration(
          color: Colors.grey.shade100,
          border: Border.all(color: Colors.grey.shade300),
          borderRadius: BorderRadius.circular(8.r),
        ),
        child: image != null
            ? ClipRRect(
                borderRadius: BorderRadius.circular(8.r),
                child: Image.file(image, fit: BoxFit.cover),
              )
            : Column(
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  Icon(Icons.camera_alt, color: Colors.grey),
                  SizedBox(height: 4.h),
                  Text(label, style: TextStyle(fontSize: 12.sp, color: Colors.grey)),
                ],
              ),
      ),
    );
  }

  Widget _buildBottomBar() {
    if (_currentStep == 0) return const SizedBox.shrink();

    return Container(
      padding: EdgeInsets.all(16.w),
      decoration: BoxDecoration(
        color: Colors.white,
        boxShadow: [BoxShadow(color: Colors.black12, blurRadius: 4, offset: const Offset(0, -2))],
      ),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text(
                'Total: \$${_calculateTotal().toStringAsFixed(2)}',
                style: TextStyle(fontSize: 18.sp, fontWeight: FontWeight.bold, color: AppColors.primary),
              ),
              if (_currentStep == 1)
                Text(
                  '${_selectedRoomIds.length}/$_roomCount selected',
                  style: TextStyle(fontSize: 12.sp, color: Colors.grey),
                ),
            ],
          ),
          ElevatedButton(
            onPressed: _currentStep == 1 ? (_selectedRoomIds.length == _roomCount ? () => setState(() => _currentStep = 2) : null) : _submitBooking,
            style: ElevatedButton.styleFrom(
              backgroundColor: AppColors.primary,
              padding: EdgeInsets.symmetric(horizontal: 24.w, vertical: 12.h),
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(8.r)),
            ),
            child: Text(
              _currentStep == 1 ? 'Next' : 'Confirm Booking',
              style: const TextStyle(color: Colors.white),
            ),
          ),
        ],
      ),
    );
  }

  // ---------------- HELPERS ----------------

  InputDecoration _inputDecoration(String label) {
    return InputDecoration(
      labelText: label,
      border: OutlineInputBorder(borderRadius: BorderRadius.circular(8.r)),
      filled: true,
      fillColor: Colors.white,
      contentPadding: EdgeInsets.symmetric(horizontal: 12.w, vertical: 12.h),
    );
  }

  Widget _buildTextField({required String label, String? initialValue, required Function(String?) onSaved, String? Function(String?)? validator, TextInputType? keyboardType}) {
    return TextFormField(
      initialValue: initialValue,
      decoration: _inputDecoration(label),
      validator: validator,
      onSaved: onSaved,
      keyboardType: keyboardType,
    );
  }

  Widget _buildDatePicker({required String label, DateTime? selectedDate, required VoidCallback onTap}) {
    return InkWell(
      onTap: onTap,
      child: InputDecorator(
        decoration: _inputDecoration(label),
        child: Text(
          selectedDate != null ? DateFormat('yyyy-MM-dd').format(selectedDate) : 'Select Date',
          style: TextStyle(color: selectedDate != null ? Colors.black : Colors.grey),
        ),
      ),
    );
  }

  Widget _buildTimePicker({required String label, TimeOfDay? selectedTime, required VoidCallback onTap}) {
    return InkWell(
      onTap: onTap,
      child: InputDecorator(
        decoration: _inputDecoration(label),
        child: Text(
          selectedTime != null ? selectedTime.format(context) : 'Select Time',
          style: TextStyle(color: selectedTime != null ? Colors.black : Colors.grey),
        ),
      ),
    );
  }

  Future<void> _pickDate(bool isCheckIn) async {
    final picked = await showDatePicker(
      context: context,
      initialDate: DateTime.now(),
      firstDate: DateTime.now(),
      lastDate: DateTime.now().add(const Duration(days: 365)),
    );
    if (picked != null) {
      setState(() {
        if (isCheckIn) {
          _checkInDate = picked;
        } else {
          _checkOutDate = picked;
        }
      });
    }
  }

  Future<void> _pickTime(bool isCheckIn) async {
    final picked = await showTimePicker(
      context: context,
      initialTime: TimeOfDay.now(),
    );
    if (picked != null) {
      setState(() {
        if (isCheckIn) {
          _checkInTime = picked;
        } else {
          _checkOutTime = picked;
        }
      });
    }
  }

  double _calculateTotal() {
    if (_pricingInfo == null) return 0;
    final totalPerRoom = double.tryParse(_pricingInfo!['total_per_room'].toString()) ?? 0;
    return totalPerRoom * _selectedRoomIds.length;
  }

  // ---------------- API CALLS ----------------

  String _formatDateTime(DateTime date, TimeOfDay? time) {
    if (_bookingType == 'hourly' && time != null) {
      final dt = DateTime(date.year, date.month, date.day, time.hour, time.minute);
      return DateFormat('yyyy-MM-dd HH:mm:ss').format(dt);
    }
    return DateFormat('yyyy-MM-dd').format(date);
  }

  Future<void> _searchRooms() async {
    if (_selectedRoomTypeId == null) {
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Please select a room type')));
      return;
    }

    setState(() => _isSearching = true);
    
    try {
      final client = ref.read(apiClientProvider);
      final response = await client.dio.get('owner/bookings/search-rooms', queryParameters: {
        'booking_type': _bookingType,
        'room_type_id': _selectedRoomTypeId,
        'check_in': _formatDateTime(_checkInDate, _bookingType == 'hourly' ? _checkInTime : null),
        'check_out': _formatDateTime(_checkOutDate, _bookingType == 'hourly' ? _checkOutTime : null),
        'rooms_count': _roomCount,
      });

      final responseData = response.data;
      if (responseData['status'] == 'success') {
        final List<dynamic> rooms = responseData['data'] ?? [];
        final Map<String, dynamic>? pricing = responseData['pricing'] != null
            ? Map<String, dynamic>.from(responseData['pricing'])
            : null;

        setState(() {
          _availableRooms = rooms;
          _pricingInfo = pricing;
          _selectedRoomIds.clear();
          if (rooms.isNotEmpty) {
            _currentStep = 1;
          } else {
            ScaffoldMessenger.of(context).showSnackBar(
              const SnackBar(content: Text('No rooms available for the selected dates')),
            );
          }
        });
      } else {
        final message = responseData['message'] ?? 'Search failed';
        final errors = responseData['errors'];
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(errors != null ? errors.join(', ') : message)),
        );
      }
    } catch (e) {
      String errorMsg = 'Search Failed';
      if (e is DioException && e.response?.data != null) {
        final data = e.response!.data;
        if (data is Map) {
          errorMsg = data['message']?.toString() ?? 
                     (data['errors'] is List ? (data['errors'] as List).join(', ') : e.toString());
        }
      } else {
        errorMsg = e.toString();
      }
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(errorMsg)));
      }
    } finally {
      setState(() => _isSearching = false);
    }
  }

  Future<void> _submitBooking() async {
    if (!_formKey.currentState!.validate()) return;
    _formKey.currentState!.save();

    // Build form data map
    final Map<String, dynamic> formMap = {
      'booking_type': _bookingType,
      'guest_type': _guestType,
      'check_in': _formatDateTime(_checkInDate, _bookingType == 'hourly' ? _checkInTime : null),
      'check_out': _formatDateTime(_checkOutDate, _bookingType == 'hourly' ? _checkOutTime : null),
      'total_adult': _totalAdult,
      'total_child': _totalChild,
      'paid_amount': _paidAmount,
    };

    // Guest info
    if (_guestType == 1) {
      formMap['name'] = _guestName;
      formMap['email'] = _guestEmail;
      formMap['mobile'] = _guestPhone;
      formMap['address'] = _guestAddress;
    } else {
      formMap['email'] = _guestEmail;
    }

    if (_selectedPaymentSystemId != null) {
      formMap['payment_system_id'] = _selectedPaymentSystemId;
    }
    if (_idProofType != null) formMap['id_proof_type'] = _idProofType;
    if (_idProofNumber != null) formMap['id_proof_number'] = _idProofNumber;

    // Prepare FormData for file uploads
    final formData = FormData.fromMap(formMap);

    // Add room IDs as array
    for (var roomId in _selectedRoomIds) {
      formData.fields.add(MapEntry('room_ids[]', roomId));
    }

    if (_idProofFront != null) {
      formData.files.add(MapEntry(
        'id_proof_front',
        await MultipartFile.fromFile(_idProofFront!.path, filename: 'front.jpg'),
      ));
    }

    if (_idProofBack != null) {
      formData.files.add(MapEntry(
        'id_proof_back',
        await MultipartFile.fromFile(_idProofBack!.path, filename: 'back.jpg'),
      ));
    }

    try {
      final client = ref.read(apiClientProvider);
      final response = await client.dio.post('owner/bookings', data: formData);
      
      if (mounted) {
        final data = response.data;
        final bookingNumber = data['data']?['booking_number'] ?? '';
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Booking #$bookingNumber created successfully!')),
        );
        context.go('/bookings/active');
      }
    } catch (e) {
      String errorMsg = 'Booking Failed';
      if (e is DioException && e.response?.data != null) {
        final data = e.response!.data;
        if (data is Map) {
          errorMsg = data['message']?.toString() ?? 
                     (data['errors'] is List ? (data['errors'] as List).join(', ') : e.toString());
        }
      } else {
        errorMsg = e.toString();
      }
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(errorMsg)));
      }
    }
  }
}
