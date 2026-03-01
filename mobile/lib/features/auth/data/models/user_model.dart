class UserModel {
  final String uuid;
  final String firstName;
  final String lastName;
  final String fullName;
  final String email;
  final String? phone;
  final String? avatar;
  final String? bio;
  final String locale;
  final String timezone;
  final bool isActive;
  final String role;
  final List<String> roles;
  final String? emailVerifiedAt;
  final String? lastLoginAt;
  final String createdAt;

  UserModel({
    required this.uuid,
    required this.firstName,
    required this.lastName,
    required this.fullName,
    required this.email,
    this.phone,
    this.avatar,
    this.bio,
    this.locale = 'ar',
    this.timezone = 'Asia/Riyadh',
    this.isActive = true,
    required this.role,
    required this.roles,
    this.emailVerifiedAt,
    this.lastLoginAt,
    required this.createdAt,
  });

  factory UserModel.fromJson(Map<String, dynamic> json) {
    return UserModel(
      uuid: json['uuid'] ?? '',
      firstName: json['first_name'] ?? '',
      lastName: json['last_name'] ?? '',
      fullName: json['full_name'] ?? '',
      email: json['email'] ?? '',
      phone: json['phone'],
      avatar: json['avatar'],
      bio: json['bio'],
      locale: json['locale'] ?? 'ar',
      timezone: json['timezone'] ?? 'Asia/Riyadh',
      isActive: json['is_active'] ?? true,
      role: json['role'] ?? '',
      roles: List<String>.from(json['roles'] ?? []),
      emailVerifiedAt: json['email_verified_at'],
      lastLoginAt: json['last_login_at'],
      createdAt: json['created_at'] ?? '',
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'uuid': uuid,
      'first_name': firstName,
      'last_name': lastName,
      'full_name': fullName,
      'email': email,
      'phone': phone,
      'avatar': avatar,
      'bio': bio,
      'locale': locale,
      'timezone': timezone,
      'is_active': isActive,
      'role': role,
      'roles': roles,
      'email_verified_at': emailVerifiedAt,
      'last_login_at': lastLoginAt,
      'created_at': createdAt,
    };
  }

  String get initials {
    final f = firstName.isNotEmpty ? firstName[0] : '';
    final l = lastName.isNotEmpty ? lastName[0] : '';
    return '$f$l'.toUpperCase();
  }

  bool get isSuperAdmin => roles.contains('super_admin');
  bool get isAdmin => roles.contains('admin') || isSuperAdmin;
  bool get isTeacher => roles.contains('teacher');
  bool get isStudent => roles.contains('student');
  bool get isParent => roles.contains('parent');
}
