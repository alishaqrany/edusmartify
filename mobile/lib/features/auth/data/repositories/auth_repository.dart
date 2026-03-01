import 'package:dio/dio.dart';
import '../../../../core/network/api_client.dart';
import '../models/user_model.dart';

class AuthResult {
  final UserModel user;
  final String? token;

  AuthResult({required this.user, this.token});
}

class AuthRepository {
  final ApiClient _apiClient;

  AuthRepository(this._apiClient);

  Future<AuthResult> login({
    required String email,
    required String password,
  }) async {
    final response = await _apiClient.dio.post(
      '/auth/login',
      data: {'email': email, 'password': password, 'device_name': 'mobile_app'},
    );
    final data = response.data['data'];
    return AuthResult(
      user: UserModel.fromJson(data['user']),
      token: data['token'],
    );
  }

  Future<AuthResult> register({
    required String firstName,
    required String lastName,
    required String email,
    required String password,
    required String passwordConfirmation,
    required String role,
    String? phone,
  }) async {
    final response = await _apiClient.dio.post(
      '/auth/register',
      data: {
        'first_name': firstName,
        'last_name': lastName,
        'email': email,
        'password': password,
        'password_confirmation': passwordConfirmation,
        'role': role,
        if (phone != null && phone.isNotEmpty) 'phone': phone,
        'device_name': 'mobile_app',
      },
    );
    final data = response.data['data'];
    return AuthResult(
      user: UserModel.fromJson(data['user']),
      token: data['token'],
    );
  }

  Future<void> logout() async {
    try {
      await _apiClient.dio.post('/auth/logout');
    } catch (_) {
      // Ignore errors during logout
    }
  }

  Future<UserModel> me() async {
    final response = await _apiClient.dio.get('/auth/me');
    return UserModel.fromJson(response.data['data']);
  }

  Future<String> forgotPassword(String email) async {
    final response = await _apiClient.dio.post(
      '/auth/forgot-password',
      data: {'email': email},
    );
    return response.data['message'] ?? 'تم إرسال رابط الاستعادة';
  }

  Future<void> updateProfile({
    String? firstName,
    String? lastName,
    String? phone,
    String? bio,
  }) async {
    await _apiClient.dio.put(
      '/profile',
      data: {
        if (firstName != null) 'first_name': firstName,
        if (lastName != null) 'last_name': lastName,
        if (phone != null) 'phone': phone,
        if (bio != null) 'bio': bio,
      },
    );
  }

  Future<void> changePassword({
    required String currentPassword,
    required String password,
    required String passwordConfirmation,
  }) async {
    await _apiClient.dio.put(
      '/profile/password',
      data: {
        'current_password': currentPassword,
        'password': password,
        'password_confirmation': passwordConfirmation,
      },
    );
  }

  /// Extract validation errors from DioException
  static Map<String, List<String>> extractErrors(DioException e) {
    if (e.response?.statusCode == 422) {
      final errors = e.response?.data['errors'];
      if (errors is Map) {
        return errors.map(
          (key, value) => MapEntry(
            key.toString(),
            (value as List).map((e) => e.toString()).toList(),
          ),
        );
      }
    }
    return {};
  }

  static String extractMessage(DioException e) {
    return e.response?.data?['message']?.toString() ?? 'حدث خطأ غير متوقع';
  }
}
