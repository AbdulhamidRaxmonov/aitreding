import 'dart:convert';
import 'package:dio/dio.dart';
import 'package:flutter/material.dart';
import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import 'package:shared_preferences/shared_preferences.dart';
import '../core/constants/app_constants.dart';
import '../core/network/api_client.dart';
import '../models/user_model.dart';

enum AuthStatus { unknown, authenticated, unauthenticated }

class AuthProvider extends ChangeNotifier {
  AuthStatus _status = AuthStatus.unknown;
  UserModel?  _user;
  String?     _error;
  bool        _loading = false;

  AuthStatus  get status  => _status;
  UserModel?  get user    => _user;
  String?     get error   => _error;
  bool        get loading => _loading;
  bool        get isAuthenticated => _status == AuthStatus.authenticated;
  bool        get isPremium => _user?.isPremium ?? false;

  final _api     = ApiClient.instance.dio;
  final _storage = const FlutterSecureStorage();

  Future<void> init() async {
    final token = await ApiClient.instance.getToken();
    if (token == null) {
      _status = AuthStatus.unauthenticated;
      notifyListeners();
      return;
    }
    await _loadUserFromCache();
    await refreshUser();
  }

  Future<bool> login({required String email, required String password}) async {
    _setLoading(true);
    try {
      final resp = await _api.post('/auth/login', data: {
        'email':    email,
        'password': password,
      });
      final data = resp.data['data'];
      await ApiClient.instance.setToken(data['token']);
      _user   = UserModel.fromJson(data['user']);
      _status = AuthStatus.authenticated;
      await _cacheUser();
      _error  = null;
      return true;
    } on DioException catch (e) {
      _error = ApiException.fromDio(e).message;
      return false;
    } finally {
      _setLoading(false);
    }
  }

  Future<bool> register({
    required String name,
    required String email,
    required String password,
    required String passwordConfirmation,
  }) async {
    _setLoading(true);
    try {
      final resp = await _api.post('/auth/register', data: {
        'name':                  name,
        'email':                 email,
        'password':              password,
        'password_confirmation': passwordConfirmation,
      });
      final data = resp.data['data'];
      await ApiClient.instance.setToken(data['token']);
      _user   = UserModel.fromJson(data['user']);
      _status = AuthStatus.authenticated;
      await _cacheUser();
      _error  = null;
      return true;
    } on DioException catch (e) {
      _error = ApiException.fromDio(e).message;
      return false;
    } finally {
      _setLoading(false);
    }
  }

  Future<void> logout() async {
    try {
      await _api.post('/auth/logout');
    } catch (_) {}
    await ApiClient.instance.clearToken();
    final prefs = await SharedPreferences.getInstance();
    await prefs.remove(AppConstants.userKey);
    _user   = null;
    _status = AuthStatus.unauthenticated;
    notifyListeners();
  }

  Future<void> refreshUser() async {
    try {
      final resp = await _api.get('/auth/me');
      _user   = UserModel.fromJson(resp.data['data']);
      _status = AuthStatus.authenticated;
      await _cacheUser();
    } on DioException catch (e) {
      if (e.response?.statusCode == 401) {
        await ApiClient.instance.clearToken();
        _status = AuthStatus.unauthenticated;
        _user   = null;
      }
    }
    notifyListeners();
  }

  Future<bool> updateProfile({String? name, String? phone}) async {
    _setLoading(true);
    try {
      final resp = await _api.put('/auth/profile', data: {
        if (name  != null) 'name':  name,
        if (phone != null) 'phone': phone,
      });
      _user = UserModel.fromJson(resp.data['data']);
      await _cacheUser();
      return true;
    } on DioException catch (e) {
      _error = ApiException.fromDio(e).message;
      return false;
    } finally {
      _setLoading(false);
    }
  }

  Future<bool> changePassword({
    required String current,
    required String newPass,
    required String confirm,
  }) async {
    _setLoading(true);
    try {
      await _api.put('/auth/change-password', data: {
        'current_password':      current,
        'password':              newPass,
        'password_confirmation': confirm,
      });
      return true;
    } on DioException catch (e) {
      _error = ApiException.fromDio(e).message;
      return false;
    } finally {
      _setLoading(false);
    }
  }

  void clearError() {
    _error = null;
    notifyListeners();
  }

  void _setLoading(bool v) {
    _loading = v;
    notifyListeners();
  }

  Future<void> _cacheUser() async {
    if (_user == null) return;
    final prefs = await SharedPreferences.getInstance();
    await prefs.setString(AppConstants.userKey, jsonEncode({
      'id': _user!.id, 'name': _user!.name, 'email': _user!.email,
      'is_premium': _user!.isPremium, 'remaining_free_analyses': _user!.remainingFreeAnalyses,
      'avatar_url': _user!.avatarUrl, 'role': _user!.role, 'status': _user!.status,
      'language': _user!.language,
    }));
  }

  Future<void> _loadUserFromCache() async {
    final prefs = await SharedPreferences.getInstance();
    final raw   = prefs.getString(AppConstants.userKey);
    if (raw != null) {
      _user   = UserModel.fromJson(jsonDecode(raw));
      _status = AuthStatus.authenticated;
      notifyListeners();
    }
  }
}
