/// Staff identity as returned by GET /api/staff/me (Group 8).
///
/// Everything here comes from the backend: the role name and permission
/// codes from the Group 4 RBAC role, the authorised outlets from the
/// staff_outlets pivot, and `device_linked` from the stored device
/// fingerprint. Nothing is invented locally; the old SIM-hash fields
/// are gone (Group 8 dropped the SIM hash per roadmap §5 #11).
class StaffUserModel {
  final int id;
  final String name;
  final String email;
  final String? phone;
  final String role; // RBAC role name, e.g. 'Front Desk', 'Housekeeper'
  final List<String> permissions; // RBAC permission codes
  final int primaryOutletId;
  final int activeOutletId;
  final List<OutletModel> authorizedOutlets;
  final bool isDeviceLinked;

  StaffUserModel({
    required this.id,
    required this.name,
    required this.email,
    this.phone,
    required this.role,
    this.permissions = const [],
    required this.primaryOutletId,
    required this.activeOutletId,
    required this.authorizedOutlets,
    this.isDeviceLinked = false,
  });

  factory StaffUserModel.fromJson(Map<String, dynamic> json) {
    var outletsList = (json['authorized_outlets'] as List?)
            ?.map((e) => OutletModel.fromJson(e as Map<String, dynamic>))
            .toList() ??
        [];
    final permissions = (json['permissions'] as List?)
            ?.map((e) => e.toString())
            .toList() ??
        [];
    final primaryId = (json['outlet_id'] as num?)?.toInt() ??
        (outletsList.isNotEmpty ? outletsList.first.id : 0);

    return StaffUserModel(
      id: (json['id'] as num?)?.toInt() ?? 0,
      name: json['name']?.toString() ?? 'Staff Member',
      email: json['email']?.toString() ?? '',
      phone: json['phone']?.toString(),
      role: json['role']?.toString() ?? 'staff',
      permissions: permissions,
      primaryOutletId: primaryId,
      activeOutletId:
          (json['active_outlet_id'] as num?)?.toInt() ?? primaryId,
      authorizedOutlets: outletsList,
      isDeviceLinked: json['device_linked'] == true,
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'name': name,
      'email': email,
      'phone': phone,
      'role': role,
      'permissions': permissions,
      'outlet_id': primaryOutletId,
      'active_outlet_id': activeOutletId,
      'authorized_outlets': authorizedOutlets.map((e) => e.toJson()).toList(),
      'device_linked': isDeviceLinked,
    };
  }
}

class OutletModel {
  final int id;
  final String name;
  final String type; // hotel, resort, restaurant, bar, banquet
  final String address;

  OutletModel({
    required this.id,
    required this.name,
    required this.type,
    required this.address,
  });

  factory OutletModel.fromJson(Map<String, dynamic> json) {
    return OutletModel(
      id: (json['id'] as num?)?.toInt() ?? 0,
      name: json['name'] ?? 'Main Outlet',
      // BusinessOutlet serializes the vertical as `module`
      // (hotel/resort/restaurant/banquet/bar); older payloads use `type`.
      type: json['type']?.toString() ?? json['module']?.toString() ?? 'hotel',
      address: json['address'] ?? '',
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'name': name,
      'type': type,
      'address': address,
    };
  }
}
