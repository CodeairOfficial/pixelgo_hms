import 'package:equatable/equatable.dart';

class User extends Equatable {
  final int id;
  final String? firstname;
  final String? lastname;
  final String? username;
  final String? email;
  final String? mobile;
  final String? role; // Added role field

  const User({
    required this.id,
    this.firstname,
    this.lastname,
    this.username,
    this.email,
    this.mobile,
    this.role,
  });

  @override
  List<Object?> get props => [id, firstname, lastname, username, email, mobile, role];
}
