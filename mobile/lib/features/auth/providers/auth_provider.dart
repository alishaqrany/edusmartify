import 'package:dio/dio.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../core/network/api_client.dart';
import '../data/models/user_model.dart';
import '../data/repositories/auth_repository.dart';

// Singleton API client
final apiClientProvider = Provider<ApiClient>((ref) {
  return ApiClient();
});

// Auth repository
final authRepositoryProvider = Provider<AuthRepository>((ref) {
  final apiClient = ref.watch(apiClientProvider);
  return AuthRepository(apiClient);
});

// Auth state
class AuthState {
  final UserModel? user;
  final bool isLoading;
  final String? error;
  final Map<String, List<String>> validationErrors;

  const AuthState({
    this.user,
    this.isLoading = false,
    this.error,
    this.validationErrors = const {},
  });

  bool get isAuthenticated => user != null;

  AuthState copyWith({
    UserModel? user,
    bool? isLoading,
    String? error,
    Map<String, List<String>>? validationErrors,
    bool clearUser = false,
    bool clearError = false,
  }) {
    return AuthState(
      user: clearUser ? null : (user ?? this.user),
      isLoading: isLoading ?? this.isLoading,
      error: clearError ? null : (error ?? this.error),
      validationErrors: validationErrors ?? this.validationErrors,
    );
  }
}

// Auth notifier
class AuthNotifier extends StateNotifier<AuthState> {
  final AuthRepository _repository;
  final ApiClient _apiClient;

  AuthNotifier(this._repository, this._apiClient) : super(const AuthState());

  Future<bool> login({required String email, required String password}) async {
    state = state.copyWith(
      isLoading: true,
      clearError: true,
      validationErrors: {},
    );
    try {
      final result = await _repository.login(email: email, password: password);
      if (result.token != null) {
        await _apiClient.setToken(result.token!);
      }
      state = state.copyWith(user: result.user, isLoading: false);
      return true;
    } on Exception catch (e) {
      _handleError(e);
      return false;
    }
  }

  Future<bool> register({
    required String firstName,
    required String lastName,
    required String email,
    required String password,
    required String passwordConfirmation,
    required String role,
    String? phone,
  }) async {
    state = state.copyWith(
      isLoading: true,
      clearError: true,
      validationErrors: {},
    );
    try {
      final result = await _repository.register(
        firstName: firstName,
        lastName: lastName,
        email: email,
        password: password,
        passwordConfirmation: passwordConfirmation,
        role: role,
        phone: phone,
      );
      if (result.token != null) {
        await _apiClient.setToken(result.token!);
      }
      state = state.copyWith(user: result.user, isLoading: false);
      return true;
    } on Exception catch (e) {
      _handleError(e);
      return false;
    }
  }

  Future<void> logout() async {
    await _repository.logout();
    await _apiClient.clearToken();
    state = const AuthState();
  }

  Future<bool> checkAuth() async {
    final token = await _apiClient.getToken();
    if (token == null) return false;

    try {
      final user = await _repository.me();
      state = state.copyWith(user: user);
      return true;
    } catch (_) {
      await _apiClient.clearToken();
      state = const AuthState();
      return false;
    }
  }

  void clearError() {
    state = state.copyWith(clearError: true, validationErrors: {});
  }

  void _handleError(Exception e) {
    if (e is DioException) {
      final errors = AuthRepository.extractErrors(e as dynamic);
      final message = AuthRepository.extractMessage(e as dynamic);
      state = state.copyWith(
        isLoading: false,
        error: message,
        validationErrors: errors,
      );
    } else {
      state = state.copyWith(isLoading: false, error: 'حدث خطأ غير متوقع');
    }
  }
}

// Auth provider
final authProvider = StateNotifierProvider<AuthNotifier, AuthState>((ref) {
  final repository = ref.watch(authRepositoryProvider);
  final apiClient = ref.watch(apiClientProvider);
  return AuthNotifier(repository, apiClient);
});
