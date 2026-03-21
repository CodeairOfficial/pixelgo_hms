import 'package:equatable/equatable.dart';

class Amenity extends Equatable {
  final int id;
  final String name;
  final String? imageUrl;

  const Amenity({
    required this.id,
    required this.name,
    this.imageUrl,
  });

  @override
  List<Object?> get props => [id, name, imageUrl];
}
