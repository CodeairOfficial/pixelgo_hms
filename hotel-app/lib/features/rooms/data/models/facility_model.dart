import 'package:hotel_app/features/rooms/domain/entities/facility.dart';

class FacilityModel extends Facility {
  const FacilityModel({
    required super.id,
    required super.name,
    super.imageUrl,
  });

  factory FacilityModel.fromJson(Map<String, dynamic> json) {
    return FacilityModel(
      id: json['id'],
      name: json['name'] ?? '',
      imageUrl: json['image_url'],
    );
  }
}
