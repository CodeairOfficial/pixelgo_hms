class StaffUserModel {
  final int id;
  final String name;
  final String email;
  final String? phone;
  final String role; // front_desk, waiter, kitchen, housekeeping, maintenance, bar
  final int primaryOutletId;
  final int activeOutletId;
  final List<OutletModel> authorizedOutlets;
  final String? simHash;
  final String? deviceFingerprint;
  final bool isSimLinked;

  StaffUserModel({
    required this.id,
    required this.name,
    required this.email,
    this.phone,
    required this.role,
    required this.primaryOutletId,
    required this.activeOutletId,
    required this.authorizedOutlets,
    this.simHash,
    this.deviceFingerprint,
    this.isSimLinked = false,
  });

  factory StaffUserModel.fromJson(Map<String, dynamic> json) {
    var outletsList = (json['authorized_outlets'] as List?)
            ?.map((e) => OutletModel.fromJson(e))
            .toList() ??
        [];

    return StaffUserModel(
      id: json['id'] ?? 0,
      name: json['name'] ?? 'Staff Member',
      email: json['email'] ?? '',
      phone: json['phone'],
      role: json['role'] ?? 'staff',
      primaryOutletId: json['outlet_id'] ?? 0,
      activeOutletId: json['active_outlet_id'] ?? json['outlet_id'] ?? 0,
      authorizedOutlets: outletsList,
      simHash: json['sim_hash'],
      deviceFingerprint: json['device_fingerprint'],
      isSimLinked: json['is_sim_linked'] ?? false,
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'name': name,
      'email': email,
      'phone': phone,
      'role': role,
      'outlet_id': primaryOutletId,
      'active_outlet_id': activeOutletId,
      'authorized_outlets': authorizedOutlets.map((e) => e.toJson()).toList(),
      'sim_hash': simHash,
      'device_fingerprint': deviceFingerprint,
      'is_sim_linked': isSimLinked,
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
      id: json['id'] ?? 0,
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
