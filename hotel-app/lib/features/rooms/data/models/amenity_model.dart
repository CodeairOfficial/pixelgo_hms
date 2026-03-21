import 'package:hotel_app/features/rooms/domain/entities/amenity.dart';

class AmenityModel extends Amenity {
  const AmenityModel({
    required super.id,
    required super.name,
    super.imageUrl,
  });

  factory AmenityModel.fromJson(Map<String, dynamic> json) {
    return AmenityModel(
      id: json['id'],
      name: json['name'] ?? '',
      imageUrl: json['image_url'],
    );
  }
}
