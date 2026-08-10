import 'package:flutter/foundation.dart';
import '../models/staff_user_model.dart';

enum StaffRole {
  frontDesk,
  waiterPOS,
  kitchenKDS,
  housekeeping,
  laundry,
  maintenance,
  barOperator,
}

class StaffAuthProvider extends ChangeNotifier {
  StaffUserModel? _currentStaff;
  OutletModel? _activeOutlet;
  bool _isLoading = false;
  String? _errorMessage;

  StaffUserModel? get currentStaff => _currentStaff;
  OutletModel? get activeOutlet => _activeOutlet;
  bool get isLoading => _isLoading;
  String? get errorMessage => _errorMessage;

  StaffRole get currentStaffRole {
    if (_currentStaff == null) return StaffRole.frontDesk;
    switch (_currentStaff!.role.toLowerCase()) {
      case 'waiter':
      case 'pos':
        return StaffRole.waiterPOS;
      case 'chef':
      case 'kitchen':
        return StaffRole.kitchenKDS;
      case 'housekeeping':
      case 'cleaner':
        return StaffRole.housekeeping;
      case 'laundry':
        return StaffRole.laundry;
      case 'maintenance':
      case 'engineer':
        return StaffRole.maintenance;
      case 'bar':
        return StaffRole.barOperator;
      case 'front_desk':
      default:
        return StaffRole.frontDesk;
    }
  }

  void setDummyStaffForTesting() {
    _currentStaff = StaffUserModel(
      id: 101,
      name: 'Rahul Sharma (Operations)',
      email: 'rahul.staff@pixelgo.in',
      phone: '+91 9876543210',
      role: 'waiter',
      primaryOutletId: 1,
      activeOutletId: 1,
      isSimLinked: true,
      simHash: 'SIM_HASH_89914022',
      deviceFingerprint: 'DEV_FINGERPRINT_9921',
      authorizedOutlets: [
        OutletModel(id: 1, name: 'Royal Palace Hotel & Resort', type: 'hotel', address: 'Jaipur Rd'),
        OutletModel(id: 2, name: 'Saffron Fine Dine & Bar', type: 'restaurant', address: 'Ground Floor'),
        OutletModel(id: 3, name: 'Skydeck Bar & Lounge', type: 'bar', address: 'Rooftop'),
      ],
    );
    _activeOutlet = _currentStaff!.authorizedOutlets.first;
    notifyListeners();
  }

  Future<bool> verifySimAndLinkDevice(String simHash, String deviceFingerprint) async {
    _isLoading = true;
    notifyListeners();
    await Future.delayed(const Duration(milliseconds: 600));

    if (_currentStaff != null) {
      _currentStaff = StaffUserModel(
        id: _currentStaff!.id,
        name: _currentStaff!.name,
        email: _currentStaff!.email,
        phone: _currentStaff!.phone,
        role: _currentStaff!.role,
        primaryOutletId: _currentStaff!.primaryOutletId,
        activeOutletId: _currentStaff!.activeOutletId,
        authorizedOutlets: _currentStaff!.authorizedOutlets,
        simHash: simHash,
        deviceFingerprint: deviceFingerprint,
        isSimLinked: true,
      );
    }
    _isLoading = false;
    notifyListeners();
    return true;
  }

  Future<void> switchOutlet(OutletModel newOutlet) async {
    _isLoading = true;
    notifyListeners();
    await Future.delayed(const Duration(milliseconds: 400));
    _activeOutlet = newOutlet;
    _isLoading = false;
    notifyListeners();
  }
}
